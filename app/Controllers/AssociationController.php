<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Db;
use App\Core\Meta;
use App\Core\RateLimiter;
use App\Core\Request;
use App\Core\Settings;
use App\Core\Validator;

final class AssociationController extends Controller
{
    public function index(Request $request): string
    {
        $meta = $this->meta(
            'انجمن اتیسم رفسنجان',
            'انجمن اتیسم رفسنجان با هدف حمایت از کودکان دارای اختلال اتیسم، افزایش آگاهی جامعه و ترویج فعالیت‌های فرهنگی و اجتماعی؛ فرم عضویت آنلاین.',
            'association'
        );
        $meta->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'NGO',
            'name' => 'انجمن اتیسم رفسنجان',
            'description' => (string) Settings::get('association_intro1', ''),
            'url' => url('association'),
        ]);

        $memberTypes = ['عضو داوطلب', 'عضو حامی', 'عضو فعال', 'همکاری تخصصی'];

        // Read (and clear) one-shot validation state from a failed submission
        $old = $_SESSION['_old'] ?? [];
        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_old'], $_SESSION['_errors']);

        return $this->view('pages/association', [
            'meta' => $meta,
            'intro1' => (string) Settings::get('association_intro1', ''),
            'intro2' => (string) Settings::get('association_intro2', ''),
            'fields' => Settings::get('association_fields_json', []) ?: [],
            'activities' => Settings::get('association_activities_json', []) ?: [],
            'memberTypes' => $memberTypes,
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    public function membership(Request $request): string|array
    {
        Csrf::check($request);

        if ($request->str('website') !== '') {
            // honeypot — silently accept
            flash('success', 'درخواست شما با موفقیت ثبت شد.');
            unset($_SESSION['_old'], $_SESSION['_errors']);
            return $this->redirect(url('association') . '#membership');
        }

        $remaining = RateLimiter::attempt(
            'membership',
            $request->ip(),
            (int) config('security.form_max_attempts', 6),
            (int) config('security.form_window_minutes', 30)
        );
        if ($remaining !== null && $remaining < 1) {
            flash('error', 'تعداد درخواست‌ها بیش از حد مجاز است؛ لطفاً کمی بعد دوباره تلاش کنید یا با انجمن تماس بگیرید.');
            return $this->redirect(url('association') . '#membership');
        }

        $memberTypes = ['عضو داوطلب', 'عضو حامی', 'عضو فعال', 'همکاری تخصصی'];

        $v = new Validator($request->post);
        $valid = $v->validate([
            'full_name' => 'required|min:3|max:120',
            'phone' => 'required|phone',
            'email' => 'email|max:190',
            'city' => 'required|max:80',
            'member_type' => 'required|max:60',
            'interests' => 'max:500',
            'skills' => 'max:500',
            'notes' => 'max:3000',
            'consent' => 'required|accepted',
        ]);

        // membership type must be one of the offered types (or custom text from form)
        if ($valid && !in_array($request->str('member_type'), $memberTypes, true)) {
            $valid = false;
            $errors = $v->errors();
            $errors['member_type'] = 'نوع عضویت را از فهرست انتخاب کنید.';
            $_SESSION['_errors'] = $errors;
        }

        if (!$valid) {
            $_SESSION['_errors'] = $v->errors();
            $_SESSION['_old'] = array_filter($request->post, static fn ($k) => $k !== '_token' && $k !== 'website', ARRAY_FILTER_USE_KEY);
            flash('error', 'لطفاً خطاهای فرم را برطرف کنید.');
            return $this->redirect(url('association') . '#membership');
        }

        $now = date('Y-m-d H:i:s');
        Db::insert('membership_applications', [
            'full_name' => $request->str('full_name'),
            'phone' => en_num($request->str('phone')),
            'email' => $request->str('email') ?: null,
            'city' => $request->str('city'),
            'member_type' => $request->str('member_type'),
            'interests' => $request->str('interests') ?: null,
            'skills' => $request->str('skills') ?: null,
            'notes' => $request->str('notes') ?: null,
            'consent' => 1,
            'status' => 'new',
            'ip' => $request->ip(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        \App\Core\Mail::notifyAdmin(
            'درخواست عضویت جدید در انجمن',
            '<p>درخواست عضویت جدید ثبت شد.</p>'
            . '<p>نام: ' . e($request->str('full_name')) . '<br>'
            . 'تماس: ' . e($request->str('phone')) . '<br>'
            . 'نوع: ' . e($request->str('member_type')) . '</p>'
        );

        unset($_SESSION['_old'], $_SESSION['_errors']);
        flash('success', 'درخواست عضویت شما با موفقیت ثبت شد. انجمن پس از بررسی، با شما تماس خواهد گرفت.');
        return $this->redirect(url('association') . '#membership');
    }
}
