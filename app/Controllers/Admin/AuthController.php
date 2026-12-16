<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Meta;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Response;
use App\Core\View;

final class AuthController extends AdminController
{
    public function loginForm(Request $request): Response
    {
        if (Auth::check()) {
            return Response::redirect(url('admin'));
        }
        $body = View::render('admin/auth/login', [
            'meta' => Meta::bare('ورود مدیر'),
            'error' => flash('error'),
            'username' => (string) ($request->query('username') ?? ''),
        ], null);
        return Response::html($body);
    }

    public function login(Request $request): Response
    {
        Csrf::check($request);

        $username = $request->str('username');
        $password = (string) ($request->post['password'] ?? '');

        $remaining = RateLimiter::attempt(
            'login',
            $request->ip(),
            (int) Config::get('security.login_max_attempts', 8),
            (int) Config::get('security.login_window_minutes', 15)
        );
        if ($remaining !== null && $remaining < 1) {
            flash('error', 'تعداد تلاش‌های ورود بیش از حد مجاز است؛ لطفاً کمی بعد دوباره تلاش کنید.');
            return Response::redirect(url('admin/login'));
        }

        if ($username === '' || $password === '') {
            flash('error', 'نام کاربری و رمز عبور را وارد کنید.');
            return Response::redirect(url('admin/login'));
        }

        if (!Auth::attempt($username, $password)) {
            flash('error', 'نام کاربری یا رمز عبور نادرست است.');
            return Response::redirect(url('admin/login'));
        }

        RateLimiter::clear('login', $request->ip());
        flash('success', 'خوش آمدید؛ ورود موفقیت‌آمیز بود.');
        return Response::redirect(url('admin'));
    }

    public function logout(Request $request): Response
    {
        Csrf::check($request);
        Auth::logout();
        return Response::redirect(url('admin/login'));
    }
}
