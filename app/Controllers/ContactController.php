<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Db;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Settings;
use App\Core\Validator;

final class ContactController extends Controller
{
    public function index(Request $request): string
    {
        $meta = $this->meta(
            'تماس با ما',
            'آدرس، تلفن‌ها، ایمیل و اینستاگرام مرکز روزانه آموزشی و توانبخشی اتیسم عاطفه رفسنجان.',
            'contact'
        );

        $old = $_SESSION['_old'] ?? [];
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_old'], $_SESSION['_errors']);

        return $this->view('pages/contact', [
            'meta' => $meta,
            'name' => (string) Settings::get('contact_name', ''),
            'address' => (string) Settings::get('contact_address', ''),
            'phone1' => (string) Settings::get('contact_phone1', ''),
            'phone2' => (string) Settings::get('contact_phone2', ''),
            'email' => (string) Settings::get('contact_email', ''),
            'instagram' => (string) Settings::get('contact_instagram', ''),
            'instagramUrl' => (string) Settings::get('contact_instagram_url', ''),
            'mapQuery' => (string) Settings::get('contact_map_query', ''),
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function send(Request $request): string|array
    {
        Csrf::check($request);

        if ($request->str('website') !== '') {
            flash('success', 'پیام شما با موفقیت ثبت شد؛ به‌زودی پاسخ می‌دهیم.');
            return $this->redirect(url('contact'));
        }

        $remaining = RateLimiter::attempt(
            'contact',
            $request->ip(),
            (int) config('security.form_max_attempts', 6),
            (int) config('security.form_window_minutes', 30)
        );
        if ($remaining !== null && $remaining < 1) {
            flash('error', 'تعداد پیام‌ها بیش از حد مجاز است؛ لطفاً کمی بعد دوباره تلاش کنید یا تلفنی تماس بگیرید.');
            return $this->redirect(url('contact'));
        }

        $v = new Validator($request->post);
        if (!$v->validate([
            'name' => 'required|min:3|max:120',
            'phone' => 'phone',
            'email' => 'email|max:190',
            'subject' => 'max:255',
            'body' => 'required|min:10|max:4000',
        ])) {
            $_SESSION['_errors'] = $v->errors();
            $_SESSION['_old'] = array_filter($request->post, static fn ($k) => !in_array($k, ['_token', 'website'], true), ARRAY_FILTER_USE_KEY);
            flash('error', 'لطفاً خطاهای فرم را برطرف کنید.');
            return $this->redirect(url('contact'));
        }

        if ($request->str('phone') === '' && $request->str('email') === '') {
            $_SESSION['_errors'] = ['contact' => 'حداقل یکی از شماره تماس یا ایمیل را وارد کنید تا بتوانیم پاسخ دهیم.'];
            $_SESSION['_old'] = array_filter($request->post, static fn ($k) => !in_array($k, ['_token', 'website'], true), ARRAY_FILTER_USE_KEY);
            flash('error', 'لطفاً خطاهای فرم را برطرف کنید.');
            return $this->redirect(url('contact'));
        }

        $now = date('Y-m-d H:i:s');
        Db::insert('contact_messages', [
            'name' => $request->str('name'),
            'phone' => $request->str('phone') !== '' ? en_num($request->str('phone')) : null,
            'email' => $request->str('email') ?: null,
            'subject' => $request->str('subject') ?: 'پیام از وب‌سایت',
            'body' => $request->str('body'),
            'status' => 'new',
            'ip' => $request->ip(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        \App\Core\Mail::notifyAdmin(
            'پیام جدید از وب‌سایت',
            '<p>پیام جدیدی از فرم تماس دریافت شد.</p>'
            . '<p>نام: ' . e($request->str('name')) . '<br>'
            . 'تماس: ' . e($request->str('phone') ?: $request->str('email')) . '</p>'
            . '<p>' . nl2br(e($request->str('body'))) . '</p>'
        );

        unset($_SESSION['_old'], $_SESSION['_errors']);
        flash('success', 'پیام شما با موفقیت ثبت شد؛ به‌زودی با شما تماس می‌گیریم.');
        return $this->redirect(url('contact'));
    }
}
