<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Db;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Response;
use App\Core\Validator;

/** User management (admin only) + own profile. */
final class UsersController extends AdminController
{
    public function index(Request $request): Response
    {
        $this->requireAdmin($request);
        $rows = Db::all('SELECT id, name, username, email, role, active, last_login, created_at FROM users ORDER BY id ASC');

        return $this->adminResponse('admin/users/index', [
            'meta' => Meta::bare('کاربران'),
            'rows' => $rows,
        ]);
    }

    public function create(Request $request): Response
    {
        $this->requireAdmin($request);
        return $this->adminResponse('admin/users/form', [
            'meta' => Meta::bare('کاربر جدید'),
            'row' => null,
            'error' => flash('error'),
        ]);
    }

    public function store(Request $request): Response
    {
        $this->requireAdmin($request);
        Csrf::check($request);

        $data = [
            'name' => $request->str('name'),
            'username' => $request->str('username'),
            'email' => $request->str('email'),
            'password' => (string) ($request->post['password'] ?? ''),
            'role' => $request->str('role'),
            'active' => !empty($request->post['active']) ? 1 : 0,
        ];

        $v = new Validator($data);
        $valid = $v->validate([
            'name' => 'required|min:3|max:120',
            'username' => 'required|min:3|max:60',
            'email' => 'email|max:190',
            'role' => 'required|in:admin,editor',
        ]);
        $errors = $v->errors();
        if (strlen($data['password']) < 8) {
            $valid = false;
            $errors['password'] = 'رمز عبور باید دست‌کم ۸ کاراکتر باشد.';
        }
        if ($valid) {
            $exists = (int) Db::scalar('SELECT COUNT(*) FROM users WHERE username = :u', ['u' => $data['username']]);
            if ($exists > 0) {
                $errors['username'] = 'این نام کاربری قبلاً ثبت شده است.';
                $valid = false;
            }
        }

        if (!$valid) {
            flash('error', implode(' ', $errors));
            return Response::redirect(url('admin/users/new'));
        }

        $now = date('Y-m-d H:i:s');
        Db::insert('users', [
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?: null,
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
            'active' => $data['active'],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $this->adminRedirect(url('admin/users'), 'success', 'کاربر ایجاد شد.');
    }

    public function edit(Request $request, array $params): Response
    {
        $this->requireAdmin($request);
        $row = $this->rowOrFail((int) ($params['id'] ?? 0));
        return $this->adminResponse('admin/users/form', [
            'meta' => Meta::bare('ویرایش کاربر'),
            'row' => $row,
            'error' => flash('error'),
        ]);
    }

    public function update(Request $request, array $params): Response
    {
        $this->requireAdmin($request);
        Csrf::check($request);
        $id = (int) ($params['id'] ?? 0);
        $row = $this->rowOrFail($id);

        $name = $request->str('name');
        $username = $request->str('username');
        $email = $request->str('email');
        $role = $request->str('role');
        $active = !empty($request->post['active']) ? 1 : 0;
        $password = (string) ($request->post['password'] ?? '');

        $errors = [];
        if (mb_strlen($name) < 3) {
            $errors[] = 'نام باید دست‌کم ۳ کاراکتر باشد.';
        }
        if (!preg_match('/^[a-zA-Z0-9_\-]{3,60}$/', $username)) {
            $errors[] = 'نام کاربری نامعتبر است (حروف انگلیسی، عدد و خط تیره).';
        }
        if (!in_array($role, ['admin', 'editor'], true)) {
            $errors[] = 'نقش نامعتبر است.';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'ایمیل نامعتبر است.';
        }
        if ($password !== '' && strlen($password) < 8) {
            $errors[] = 'رمز عبور جدید باید دست‌کم ۸ کاراکتر باشد.';
        }
        $dup = (int) Db::scalar('SELECT COUNT(*) FROM users WHERE username = :u AND id <> :id', ['u' => $username, 'id' => $id]);
        if ($dup > 0) {
            $errors[] = 'این نام کاربری قبلاً ثبت شده است.';
        }
        // Prevent removing the last active admin
        if (($row['role'] === 'admin') && ($role !== 'admin' || !$active)) {
            $adminCount = (int) Db::scalar("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1");
            if ($adminCount <= 1) {
                $errors[] = 'امکان غیرفعال کردن آخرین مدیر کل وجود ندارد.';
            }
        }

        if ($errors !== []) {
            flash('error', implode(' ', $errors));
            return Response::redirect(url('admin/users/' . $id . '/edit'));
        }

        $data = [
            'name' => $name,
            'username' => $username,
            'email' => $email ?: null,
            'role' => $role,
            'active' => $active,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($password !== '') {
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }
        Db::update('users', $id, $data);

        return $this->adminRedirect(url('admin/users'), 'success', 'کاربر ویرایش شد.');
    }

    public function delete(Request $request, array $params): Response
    {
        $this->requireAdmin($request);
        Csrf::check($request);
        $id = (int) ($params['id'] ?? 0);
        $row = $this->rowOrFail($id);

        $me = Auth::user();
        if ((int) $me['id'] === $id) {
            return $this->adminRedirect(url('admin/users'), 'error', 'امکان حذف حساب خودتان وجود ندارد.');
        }
        if ($row['role'] === 'admin') {
            $adminCount = (int) Db::scalar("SELECT COUNT(*) FROM users WHERE role = 'admin' AND active = 1");
            if ($adminCount <= 1) {
                return $this->adminRedirect(url('admin/users'), 'error', 'امکان حذف آخرین مدیر کل وجود ندارد.');
            }
        }

        Db::delete('users', $id);
        return $this->adminRedirect(url('admin/users'), 'success', 'کاربر حذف شد.');
    }

    // ---- own profile -------------------------------------------------
    public function profile(Request $request): Response
    {
        $this->requireLogin($request);
        $me = Auth::user();
        $row = $this->rowOrFail((int) $me['id']);

        return $this->adminResponse('admin/users/profile', [
            'meta' => Meta::bare('پروفایل من'),
            'row' => $row,
            'error' => flash('error'),
        ]);
    }

    public function updateProfile(Request $request): Response
    {
        $this->requireLogin($request);
        Csrf::check($request);
        $me = Auth::user();
        $id = (int) $me['id'];

        $name = $request->str('name');
        $email = $request->str('email');
        $current = (string) ($request->post['current_password'] ?? '');
        $new = (string) ($request->post['new_password'] ?? '');

        $row = $this->rowOrFail($id);

        if (mb_strlen($name) < 3) {
            flash('error', 'نام باید دست‌کم ۳ کاراکتر باشد.');
            return Response::redirect(url('admin/profile'));
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'ایمیل نامعتبر است.');
            return Response::redirect(url('admin/profile'));
        }

        $data = ['name' => $name, 'email' => $email ?: null, 'updated_at' => date('Y-m-d H:i:s')];

        if ($new !== '') {
            if (!password_verify($current, (string) $row['password_hash'])) {
                flash('error', 'رمز عبور فعلی درست نیست.');
                return Response::redirect(url('admin/profile'));
            }
            if (strlen($new) < 8) {
                flash('error', 'رمز عبور جدید باید دست‌کم ۸ کاراکتر باشد.');
                return Response::redirect(url('admin/profile'));
            }
            $data['password_hash'] = password_hash($new, PASSWORD_DEFAULT);
        }

        Db::update('users', $id, $data);
        $_SESSION['user']['name'] = $name;

        return $this->adminRedirect(url('admin/profile'), 'success', 'پروفایل به‌روزرسانی شد.');
    }

    private function rowOrFail(int $id): array
    {
        $row = Db::one('SELECT * FROM users WHERE id = :id', ['id' => $id]);
        if ($row === null) {
            $this->notFound();
        }
        return $row;
    }

    /** @param array<string,mixed> $data */
    private function adminResponse(string $template, array $data): Response
    {
        $data['counts'] = $this->navCounts();
        $data['user'] = Auth::user();
        $data['flashSuccess'] = $data['flashSuccess'] ?? flash('success');
        $data['flashError'] = $data['flashError'] ?? null;
        $body = $this->view($template, $data, 'layouts/admin');
        return Response::html($body);
    }
}
