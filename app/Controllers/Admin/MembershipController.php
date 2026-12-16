<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Db;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Response;

/** Membership applications inbox (private — never exposed publicly). */
final class MembershipController extends AdminController
{
    private const PER_PAGE = 20;
    private const STATUSES = ['new' => 'جدید', 'reviewing' => 'در حال بررسی', 'approved' => 'تأیید شده', 'rejected' => 'رد شده'];

    public function index(Request $request): Response
    {
        $this->requireLogin($request);
        $page = max(1, (int) ($request->query('page') ?? 1));
        $status = (string) ($request->query('status') ?? '');
        $q = trim((string) ($request->query('q') ?? ''));

        $where = ['1=1'];
        $params = [];
        if ($status !== '' && isset(self::STATUSES[$status])) {
            $where[] = 'status = :st';
            $params['st'] = $status;
        }
        if ($q !== '') {
            $where[] = '(full_name LIKE :q OR phone LIKE :q OR city LIKE :q)';
            $params['q'] = '%' . $q . '%';
        }
        $whereSql = implode(' AND ', $where);

        $total = (int) Db::scalar('SELECT COUNT(*) FROM membership_applications WHERE ' . $whereSql, $params);
        $rows = Db::all(
            'SELECT * FROM membership_applications WHERE ' . $whereSql . ' ORDER BY id DESC LIMIT '
            . self::PER_PAGE . ' OFFSET ' . (($page - 1) * self::PER_PAGE),
            $params
        );

        $body = $this->view('admin/membership/index', [
            'meta' => Meta::bare('درخواست‌های عضویت'),
            'rows' => $rows,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'total' => $total,
            'status' => $status,
            'q' => $q,
            'statuses' => self::STATUSES,
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
        ], 'layouts/admin');

        return Response::html($body);
    }

    public function show(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        $row = Db::one('SELECT * FROM membership_applications WHERE id = :id', ['id' => (int) ($params['id'] ?? 0)]);
        if ($row === null) {
            $this->notFound();
        }

        $body = $this->view('admin/membership/show', [
            'meta' => Meta::bare('درخواست عضویت'),
            'row' => $row,
            'statuses' => self::STATUSES,
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
        ], 'layouts/admin');

        return Response::html($body);
    }

    public function update(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        Csrf::check($request);
        $id = (int) ($params['id'] ?? 0);
        $row = Db::one('SELECT * FROM membership_applications WHERE id = :id', ['id' => $id]);
        if ($row === null) {
            $this->notFound();
        }

        $status = $request->str('status');
        if (!isset(self::STATUSES[$status])) {
            return $this->adminRedirect(url('admin/memberships/' . $id), 'error', 'وضعیت نامعتبر است.');
        }

        Db::update('membership_applications', $id, [
            'status' => $status,
            'admin_note' => $request->str('admin_note'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->adminRedirect(url('admin/memberships/' . $id), 'success', 'وضعیت درخواست به‌روزرسانی شد.');
    }
}
