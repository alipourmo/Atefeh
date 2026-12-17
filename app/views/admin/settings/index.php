<?php
/**
 * Site settings — tabbed screens.
 *
 * @var array<string,mixed> $settings
 */

use App\Core\Settings;
$s = $settings;
?>
<div class="tabs" role="tablist" aria-label="تنظیمات">
    <?php foreach ($tabs as $key => $label): ?>
        <a href="<?= e(url('admin/settings?tab=' . $key)) ?>"
           role="tab" aria-selected="<?= $tab === $key ? 'true' : 'false' ?>"
           class="<?= $tab === $key ? 'is-active' : '' ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div>

<form method="post" action="<?= e(url('admin/settings')) ?>" enctype="multipart/form-data" class="admin-form">
    <?= \App\Core\Csrf::field() ?>
    <input type="hidden" name="tab" value="<?= e($tab) ?>">

    <?php // ===================================================== SITE ?>
    <?php if ($tab === 'site'): ?>
        <div class="panel">
            <h2>اطلاعات عمومی وب‌سایت</h2>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="s-name">نام کامل مرکز</label>
                    <input class="form-control" id="s-name" name="site_name" value="<?= e((string) $s['site_name']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="s-short">نام کوتاه (هدر)</label>
                    <input class="form-control" id="s-short" name="site_short_name" value="<?= e((string) $s['site_short_name']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="s-tagline">شعار / توضیح کوتاه</label>
                <input class="form-control" id="s-tagline" name="site_tagline" value="<?= e((string) $s['site_tagline']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="s-footer">متن فوتر</label>
                <textarea class="form-control" id="s-footer" name="footer_text" rows="3"><?= e((string) $s['footer_text']) ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="s-ig">اینستاگرام (نمایشی)</label>
                    <input class="form-control" id="s-ig" name="site_instagram" dir="ltr" value="<?= e((string) $s['site_instagram']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="s-igu">لینک اینستاگرام</label>
                    <input class="form-control" id="s-igu" name="site_instagram_url" dir="ltr" value="<?= e((string) $s['site_instagram_url']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="s-mail">ایمیل عمومی</label>
                    <input class="form-control" id="s-mail" name="site_email" dir="ltr" value="<?= e((string) $s['site_email']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="s-notify">ایمیل اطلاع‌رسانی فرم‌ها</label>
                    <input class="form-control" id="s-notify" name="notify_email" dir="ltr" value="<?= e((string) $s['notify_email']) ?>">
                    <span class="form-hint">درخواست عضویت و پیام‌های تماس به این ایمیل اطلاع داده می‌شود.</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="s-logo">لوگو (جایگزین لوگوی پیش‌فرض)</label>
                <?php if (!empty($s['site_logo'])): ?>
                    <img class="image-preview" src="<?= e(media_url((string) $s['site_logo'])) ?>" alt="لوگوی فعلی">
                <?php endif; ?>
                <input type="file" id="s-logo" name="site_logo" accept="image/*" style="font-size:var(--fs-sm)">
                <span class="field-note">لوگوی رسمی دست چاپی (کف قرمز و انگشتان رنگی) را اینجا بارگذاری کنید؛ نسبت مربعی توصیه می‌شود.</span>
            </div>

            <hr>
            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" id="s-maint" name="maintenance" value="1" <?= !empty($s['maintenance']) ? 'checked' : '' ?>>
                    <label for="s-maint">حالت تعمیرات (بازدیدکنندگان پیام تعمیر ببینند؛ مدیران می‌توانند وارد شوند)</label>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="s-maintmsg">پیام تعمیرات</label>
                <input class="form-control" id="s-maintmsg" name="maintenance_message" value="<?= e((string) $s['maintenance_message']) ?>">
            </div>
        </div>

    <?php // ================================================== CONTACT ?>
    <?php elseif ($tab === 'contact'): ?>
        <div class="panel">
            <h2>اطلاعات تماس (صفحه تماس با ما و فوتر)</h2>
            <div class="form-group">
                <label class="form-label" for="c-name">نام رسمی مرکز</label>
                <input class="form-control" id="c-name" name="contact_name" value="<?= e((string) $s['contact_name']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="c-addr">آدرس</label>
                <input class="form-control" id="c-addr" name="contact_address" value="<?= e((string) $s['contact_address']) ?>">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="c-p1">تلفن ۱</label>
                    <input class="form-control" id="c-p1" name="contact_phone1" dir="ltr" value="<?= e((string) $s['contact_phone1']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="c-p2">تلفن ۲</label>
                    <input class="form-control" id="c-p2" name="contact_phone2" dir="ltr" value="<?= e((string) $s['contact_phone2']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="c-mail">ایمیل</label>
                    <input class="form-control" id="c-mail" name="contact_email" dir="ltr" value="<?= e((string) $s['contact_email']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="c-igh">اینستاگرام (نمایشی)</label>
                    <input class="form-control" id="c-igh" name="contact_instagram" dir="ltr" value="<?= e((string) $s['contact_instagram']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="c-igu">لینک اینستاگرام</label>
                <input class="form-control" id="c-igu" name="contact_instagram_url" dir="ltr" value="<?= e((string) $s['contact_instagram_url']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="c-map">عبارت جست‌وجوی نقشه</label>
                <input class="form-control" id="c-map" name="contact_map_query" value="<?= e((string) $s['contact_map_query']) ?>">
                <span class="field-note">برای نمایش نقشه و لینک مسیریابی استفاده می‌شود. مختصات دقیق نیازی نیست؛ مثلاً: «رفسنجان، میدان ۹ دی، خیابان رجایی»</span>
            </div>
        </div>

    <?php // ===================================================== HOME ?>
    <?php elseif ($tab === 'home'): ?>
        <div class="panel">
            <h2>بنر اصلی (Hero)</h2>
            <div class="form-group">
                <label class="form-label" for="h-title">عنوان اصلی</label>
                <input class="form-control" id="h-title" name="hero_title" value="<?= e((string) $s['hero_title']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="h-text">متن معرفی</label>
                <textarea class="form-control" id="h-text" name="hero_text" rows="3"><?= e((string) $s['hero_text']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="h-img">تصویر شاخص</label>
                <?php if (!empty($s['hero_image'])): ?>
                    <img class="image-preview" src="<?= e(media_url((string) $s['hero_image'])) ?>" alt="تصویر فعلی بنر">
                    <div class="form-check" style="margin-top:var(--sp-2)">
                        <input type="checkbox" id="h-img-rm" name="hero_image_remove" value="1">
                        <label for="h-img-rm">حذف تصویر فعلی</label>
                    </div>
                <?php endif; ?>
                <input type="file" id="h-img" name="hero_image" accept="image/*" style="font-size:var(--fs-sm)">
                <span class="field-note">عکس واقعی فعالیت‌های مرکز توصیه می‌شود (حداکثر عرض ۱۹۲۰ پیکسل).</span>
            </div>
            <div class="form-group">
                <label class="form-label" for="h-video">ویدیوی شاخص (اختیاری)</label>
                <input class="form-control" id="h-video" name="hero_video" dir="ltr"
                       placeholder="https://example.com/video.mp4"
                       value="<?= e((string) ($s['hero_video'] ?? '')) ?>">
                <span class="field-note">آدرس مستقیم فایل mp4 یا لینک ویدیو؛ دکمهٔ پخش روی بنر هدر می‌آید و در پنجرهٔ بازشو پخش می‌شود. خالی بگذارید تا حذف شود.</span>
            </div>

            <h2 style="margin-top:var(--sp-6)">بخش‌های فعال صفحه اصلی</h2>
            <div class="checkbox-grid">
                <div class="form-check"><input type="checkbox" id="hp" name="home_products_enabled" value="1" <?= !empty($s['home_products_enabled']) ? 'checked' : '' ?>><label for="hp">محصولات</label></div>
                <div class="form-check"><input type="checkbox" id="hg" name="home_gallery_enabled" value="1" <?= !empty($s['home_gallery_enabled']) ? 'checked' : '' ?>><label for="hg">گالری</label></div>
                <div class="form-check"><input type="checkbox" id="hn" name="home_news_enabled" value="1" <?= !empty($s['home_news_enabled']) ? 'checked' : '' ?>><label for="hn">اخبار و رویدادها</label></div>
                <div class="form-check"><input type="checkbox" id="ha" name="home_articles_enabled" value="1" <?= !empty($s['home_articles_enabled']) ? 'checked' : '' ?>><label for="ha">مقالات</label></div>
            </div>
        </div>

    <?php // ===================================================== STATS ?>
    <?php elseif ($tab === 'stats'): ?>
        <div class="panel">
            <h2>آمار صفحه اصلی و درباره مرکز</h2>
            <div class="alert alert-warning">
                <i data-lucide="triangle-alert" aria-hidden="true"></i> آمارهای «بیش از ۵۰ نفر از خدمات» و «بیش از ۵۰ کودک راه‌یافته به مدارس» دو دستاورد <strong>متفاوت</strong> هستند؛
                هرگز آن‌ها را ادغام نکنید. عدد جدید بدون پشتوانه واقعی اضافه نکنید.
            </div>

            <div id="stats-list">
                <?php foreach (($s['_stats'] ?? []) as $i => $stat): ?>
                    <div class="stats-editor-row" data-row>
                        <div class="form-group" style="margin:0">
                            <label class="form-label">مقدار</label>
                            <input class="form-control" name="stats[<?= e((string) $i) ?>][value]" value="<?= e((string) ($stat['value'] ?? '')) ?>" placeholder="۵۰+">
                        </div>
                        <div class="form-group" style="margin:0">
                            <label class="form-label">برچسب</label>
                            <input class="form-control" name="stats[<?= e((string) $i) ?>][label]" value="<?= e((string) ($stat['label'] ?? '')) ?>">
                        </div>
                        <div class="form-group" style="margin:0">
                            <label class="form-label">پیشوند / یادداشت</label>
                            <input class="form-control" name="stats[<?= e((string) $i) ?>][prefix]" value="<?= e((string) ($stat['prefix'] ?? '')) ?>" placeholder="بیش از">
                            <input class="form-control" style="margin-top:4px" name="stats[<?= e((string) $i) ?>][note]" value="<?= e((string) ($stat['note'] ?? '')) ?>" placeholder="یادداشت اختیاری">
                        </div>
                        <button class="btn btn-secondary btn-sm" type="button" data-remove-row style="grid-column:1/-1;justify-self:start">حذف ردیف</button>
                    </div>
                <?php endforeach; ?>
            </div>

            <template id="stats-row-tpl">
                <div class="stats-editor-row" data-row>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">مقدار</label>
                        <input class="form-control" name="stats[__INDEX__][value]" placeholder="۵۰+">
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">برچسب</label>
                        <input class="form-control" name="stats[__INDEX__][label]">
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">پیشوند / یادداشت</label>
                        <input class="form-control" name="stats[__INDEX__][prefix]" placeholder="بیش از">
                        <input class="form-control" style="margin-top:4px" name="stats[__INDEX__][note]" placeholder="یادداشت اختیاری">
                    </div>
                    <button class="btn btn-secondary btn-sm" type="button" data-remove-row style="grid-column:1/-1;justify-self:start">حذف ردیف</button>
                </div>
            </template>

            <button class="btn btn-secondary btn-sm" type="button" data-add-row="stats-row-tpl" data-add-row-list="stats-list">＋ افزودن آمار</button>
            <p class="form-hint">مقدار و برچسب با ارقام فارسی بنویسید تا نمایش یکدست باشد.</p>
        </div>

    <?php // ===================================================== ABOUT ?>
    <?php elseif ($tab === 'about'): ?>
        <div class="panel">
            <h2>محتوای صفحه درباره مرکز</h2>
            <div class="form-group">
                <label class="form-label" for="a-intro">معرفی رسمی</label>
                <textarea class="form-control" id="a-intro" name="about_intro" rows="4"><?= e((string) $s['about_intro']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="a-hist">تاریخچه</label>
                <textarea class="form-control" id="a-hist" name="about_history" rows="5"><?= e((string) $s['about_history']) ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="a-mission">مأموریت</label>
                    <textarea class="form-control" id="a-mission" name="about_mission" rows="3"><?= e((string) $s['about_mission']) ?></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="a-vision">چشم‌انداز</label>
                    <textarea class="form-control" id="a-vision" name="about_vision" rows="3"><?= e((string) $s['about_vision']) ?></textarea>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="a-goals">اهداف (هر هدف در یک خط)</label>
                <textarea class="form-control" id="a-goals" name="about_goals_text" rows="6"><?= e(implode("\n", $s['_goals'] ?? [])) ?></textarea>
            </div>

            <hr>
            <h3>ادعای «ده مرکز برتر»</h3>
            <div class="field-note warn">
                این ادعا تاکنون به‌صورت مستقل راستی‌آزمایی نشده است؛ فقط با مستندات قابل اثبات فعالش کنید.
            </div>
            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" id="a-claim-on" name="about_claim_top10_enabled" value="1" <?= !empty($s['about_claim_top10_enabled']) ? 'checked' : '' ?>>
                    <label for="a-claim-on">نمایش این ادعا در صفحه درباره</label>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="a-claim">متن ادعا</label>
                <input class="form-control" id="a-claim" name="about_claim_top10" value="<?= e((string) $s['about_claim_top10']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="a-claim-d">توضیح/قيد راستی‌آزمایی</label>
                <input class="form-control" id="a-claim-d" name="about_claim_top10_disclaimer" value="<?= e((string) $s['about_claim_top10_disclaimer']) ?>">
            </div>
        </div>

    <?php // ================================================= ASSOCIATION ?>
    <?php elseif ($tab === 'association'): ?>
        <div class="panel">
            <h2>محتوای صفحه انجمن اتیسم رفسنجان</h2>
            <div class="form-group">
                <label class="form-label" for="as1">پاراگراف معرفی ۱</label>
                <textarea class="form-control" id="as1" name="association_intro1" rows="3"><?= e((string) $s['association_intro1']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="as2">پاراگراف معرفی ۲</label>
                <textarea class="form-control" id="as2" name="association_intro2" rows="3"><?= e((string) $s['association_intro2']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="as-fields">زمینه‌های فعالیت (هر مورد در یک خط)</label>
                <textarea class="form-control" id="as-fields" name="association_fields_text" rows="7"><?= e(implode("\n", $s['_assoc_fields'] ?? [])) ?></textarea>
            </div>

            <h3>فعالیت‌های انجمن</h3>
            <div class="field-note warn">
                موارد بدون تأیید با برچسب «در انتظار تأیید» نمایش داده می‌شوند؛ پیش از انتشار نهایی با انجمن بررسی کنید.
            </div>
            <div id="activities-list">
                <?php foreach (($s['_assoc_activities'] ?? []) as $i => $act): ?>
                    <div class="stats-editor-row" data-row style="grid-template-columns:1fr 160px auto">
                        <div class="form-group" style="margin:0">
                            <label class="form-label">متن فعالیت</label>
                            <input class="form-control" name="activities[<?= e((string) $i) ?>][text]" value="<?= e((string) ($act['text'] ?? '')) ?>">
                        </div>
                        <div class="form-group" style="margin:0">
                            <label class="form-label">تأیید شده</label>
                            <div class="form-check" style="margin-top:8px">
                                <input type="checkbox" id="act-c-<?= e((string) $i) ?>" name="activities[<?= e((string) $i) ?>][confirmed]" value="1" <?= !empty($act['confirmed']) ? 'checked' : '' ?>>
                                <label for="act-c-<?= e((string) $i) ?>">تأیید نهایی</label>
                            </div>
                        </div>
                        <button class="btn btn-secondary btn-sm" type="button" data-remove-row>حذف</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <template id="act-row-tpl">
                <div class="stats-editor-row" data-row style="grid-template-columns:1fr 160px auto">
                    <div class="form-group" style="margin:0">
                        <label class="form-label">متن فعالیت</label>
                        <input class="form-control" name="activities[__INDEX__][text]">
                    </div>
                    <div class="form-group" style="margin:0">
                        <label class="form-label">تأیید شده</label>
                        <div class="form-check" style="margin-top:8px">
                            <input type="checkbox" id="act-c-__INDEX__" name="activities[__INDEX__][confirmed]" value="1">
                            <label for="act-c-__INDEX__">تأیید نهایی</label>
                        </div>
                    </div>
                    <button class="btn btn-secondary btn-sm" type="button" data-remove-row>حذف</button>
                </div>
            </template>
            <button class="btn btn-secondary btn-sm" type="button" data-add-row="act-row-tpl">＋ افزودن فعالیت</button>
        </div>

    <?php // =================================================== DONATION ?>
    <?php elseif ($tab === 'donation'): ?>
        <div class="panel">
            <h2>اطلاعات کمک نقدی</h2>
            <div class="alert alert-warning">
                <i data-lucide="triangle-alert" aria-hidden="true"></i> شماره کارت و مشخصات حساب واقعی هنوز دریافت نشده و مقدار فعلی موقتی است.
                پس از دریافت اطلاعات رسمی از مرکز، آن‌ها را اینجا جایگزین کنید.
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="d-bank">نام بانک</label>
                    <input class="form-control" id="d-bank" name="donation_bank" value="<?= e((string) $s['donation_bank']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="d-card">شماره کارت</label>
                    <input class="form-control" id="d-card" name="donation_card_number" dir="ltr" value="<?= e((string) $s['donation_card_number']) ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="d-holder">نام صاحب حساب</label>
                    <input class="form-control" id="d-holder" name="donation_card_holder" value="<?= e((string) $s['donation_card_holder']) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="d-acc">شماره حساب / شبا</label>
                    <input class="form-control" id="d-acc" name="donation_account" dir="ltr" value="<?= e((string) $s['donation_account']) ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="d-note">یادداشت زیر جدول بانکی</label>
                <textarea class="form-control" id="d-note" name="donation_note" rows="3"><?= e((string) $s['donation_note']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="d-intro">مقدمه صفحه حمایت</label>
                <textarea class="form-control" id="d-intro" name="donation_intro" rows="3"><?= e((string) $s['donation_intro']) ?></textarea>
            </div>

            <hr>
            <h2>اعلام نیازهای غیرنقدی</h2>
            <div class="form-group">
                <label class="form-label" for="d-notice">هشدار هماهنگی (بالای فهرست اقلام)</label>
                <textarea class="form-control" id="d-notice" name="donation_coordination_notice" rows="3"><?= e((string) $s['donation_coordination_notice']) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="d-intronotice">توضیح «دسته‌ها پیشنهادی‌اند»</label>
                <input class="form-control" id="d-intronotice" name="donation_intro_notice" value="<?= e((string) $s['donation_intro_notice']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="d-visit">یادداشت بازدید حضوری</label>
                <input class="form-control" id="d-visit" name="donation_visit_note" value="<?= e((string) $s['donation_visit_note']) ?>">
            </div>

            <h3>دسته‌های اقلام غیرنقدی</h3>
            <div id="items-list">
                <?php foreach (($s['_donation_items'] ?? []) as $i => $group): ?>
                    <div class="panel" data-row style="background:var(--c-ivory);margin-bottom:var(--sp-4)">
                        <div class="form-group">
                            <label class="form-label">عنوان دسته</label>
                            <input class="form-control" name="items[<?= e((string) $i) ?>][title]" value="<?= e((string) ($group['title'] ?? '')) ?>">
                        </div>
                        <div class="form-group" style="margin-bottom:var(--sp-2)">
                            <label class="form-label">اقلام (هر مورد در یک خط)</label>
                            <textarea class="form-control" name="items[<?= e((string) $i) ?>][items]" rows="5"><?= e(implode("\n", (array) ($group['items'] ?? []))) ?></textarea>
                        </div>
                        <button class="btn btn-secondary btn-sm" type="button" data-remove-row>حذف این دسته</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <template id="item-row-tpl">
                <div class="panel" data-row style="background:var(--c-ivory);margin-bottom:var(--sp-4)">
                    <div class="form-group">
                        <label class="form-label">عنوان دسته</label>
                        <input class="form-control" name="items[__INDEX__][title]">
                    </div>
                    <div class="form-group" style="margin-bottom:var(--sp-2)">
                        <label class="form-label">اقلام (هر مورد در یک خط)</label>
                        <textarea class="form-control" name="items[__INDEX__][items]" rows="5"></textarea>
                    </div>
                    <button class="btn btn-secondary btn-sm" type="button" data-remove-row>حذف این دسته</button>
                </div>
            </template>
            <button class="btn btn-secondary btn-sm" type="button" data-add-row="item-row-tpl">＋ افزودن دسته</button>
        </div>

    <?php // =================================================== PRIVACY ?>
    <?php elseif ($tab === 'privacy'): ?>
        <div class="panel">
            <h2>سیاست حریم خصوصی</h2>
            <p class="field-note">این متن در صفحه privacy و در پیوندهای فرم‌ها نمایش داده می‌شود.</p>
            <div class="form-group">
                <label class="form-label" for="pv-body">متن سیاست (HTML مجاز)</label>
                <textarea class="form-control rich" id="pv-body" name="privacy_body" rows="16"><?= e($s['_privacy_body']) ?></textarea>
            </div>
        </div>

    <?php // ======================================================== SEO ?>
    <?php elseif ($tab === 'seo'): ?>
        <div class="panel">
            <h2>تنظیمات سئو</h2>
            <div class="form-group">
                <label class="form-label" for="seo-suffix">پسوند عنوان صفحات</label>
                <input class="form-control" id="seo-suffix" name="seo_title_suffix" value="<?= e((string) $s['seo_title_suffix']) ?>">
                <span class="form-hint">به عنوان همه صفحات اضافه می‌شود؛ مثلاً « | مرکز عاطفه رفسنجان».</span>
            </div>
            <div class="form-group">
                <label class="form-label" for="seo-desc">توضیح پیش‌فرض سئو</label>
                <textarea class="form-control" id="seo-desc" name="seo_default_description" rows="3"><?= e((string) $s['seo_default_description']) ?></textarea>
                <span class="form-hint">وقتی صفحه‌ای توضیح اختصاصی نداشته باشد استفاده می‌شود.</span>
            </div>
            <div class="field-note">
                برای هر خبر/مقاله/محصول می‌توانید عنوان و توضیح سئوی اختصاصی هنگام ویرایش همان محتوا ثبت کنید.
                نقشه سایت (sitemap.xml) و خوراک (feed.xml) به‌صورت خودکار تولید می‌شوند.
            </div>
        </div>
    <?php endif; ?>

    <div class="form-actions" style="position:sticky;bottom:var(--sp-4);background:var(--c-white);border:1px solid var(--c-border);border-radius:var(--r-md);padding:var(--sp-4)">
        <button class="btn btn-primary" type="submit">ذخیره تنظیمات این برگه</button>
        <a class="btn btn-secondary" href="<?= e(url('admin/settings')) ?>">انصراف</a>
        <span class="form-hint" style="margin-inline-start:auto">فقط تنظیمات همین برگه ذخیره می‌شود؛ پس از ذخیره، تب دیگری را باز کنید.</span>
    </div>
</form>
