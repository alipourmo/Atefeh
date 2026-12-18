# وب‌سایت مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان

سایت کامل و فارسی (RTL) برای مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان:
نسخه عمومی + پنل مدیریت محتوا، بدون هیچ وابستگی به سرور Node در محیط اجرا؛
قابل استقرار روی هاستینگ اشتراکی معمولی (PHP 8.1+ و MySQL یا SQLite).

## ساختار پروژه

```
index.php            → کنترل‌کننده ورودی (front controller)
.htaccess            → بازنویسی Apache + امنیت پوشه‌ها
router.php           → روتر برای سرور توسعه PHP
app/Core/            → هسته: مسیریابی، دیتابیس، نشست/CSRF، اعتبارسنجی،
                       تنظیمات، تقویم جلالی، آپلود، ایمیل، سئو، CRUD پیکربندی‌محور
app/Controllers/     → کنترلرهای عمومی و پنل مدیریت
app/views/           → قالب‌ها (عمومی + مدیریت)
assets/              → CSS/JS، fallback محلی Vazirmatn، لوگوی SVG، OG
database/            → اسکیمای MySQL/SQLite، seed محتوا، ۳ مقاله
config/              → config.example.php (کپی در نصب ساخته می‌شود)
tools/               → تست تقویم جلالی + پل توسعه Node (فقط توسعه)
docs/                → مستندات فارسی (نصب، استقرار، پشتیبان، راهنمای مدیر، QA)
```

## شروع سریع (توسعه)

```bash
# ۱) نصب (یک بار)
php bin/install.php --db=sqlite --admin-user=admin --admin-pass='STRONG_PASS' \
  --admin-email=you@example.com

# ۲) اجرا
php -S localhost:8000 router.php
# یا در محیط بدون PHP بومی: node tools/server.mjs   (پل php-wasm)
```

نصب از مرورگر: کافی است سایت را بدون `config/config.php` باز کنید؛ به
`/install` هدایت می‌شوید.

## مستندات فارسی

| سند | موضوع |
|---|---|
| [docs/install-fa.md](docs/install-fa.md) | نصب و راه‌اندازی گام‌به‌گام |
| [docs/deploy-fa.md](docs/deploy-fa.md) | استقرار روی هاستینگ اشتراکی و به‌روزرسانی |
| [docs/backup-fa.md](docs/backup-fa.md) | پشتیبان‌گیری و بازیابی |
| [docs/admin-guide-fa.md](docs/admin-guide-fa.md) | راهنمای مدیر محتوا |
| [docs/qa-report.md](docs/qa-report.md) | گزارش کنترل کیفیت |
| [docs/acceptance-checklist.md](docs/acceptance-checklist.md) | چک‌لیست معیارهای پذیرش |

## نکات کلیدی

- **پرداخت آنلاین فعال نیست** (تا تأیید حقوقی)؛ سفارش‌ها به پیام‌های پنل
  می‌رسند و معماری برای افزودن درگاه/WooCommerce آماده است.
- اطلاعات مالی، آماری و تاریخی فقط از تنظیمات پنل ویرایش می‌شوند؛
  مقادیر ناموجود به‌صورت جای‌گذار برچسب‌دار هستند.
- دو آمار «بیش از ۵۰» مجزا هستند و نباید ادغام شوند.
- محتوای «نمونه» در پنل فقط **پیش‌نویس** است و در سایت دیده نمی‌شود.

## تست

```bash
php tools/tests/test_jalali.php        # ۱۹۹۲ بردار تقویم جلالی
find . -name '*.php' | xargs -n1 php -l
```

جزئیات کامل در `docs/qa-report.md`.
