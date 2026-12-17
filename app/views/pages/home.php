<?php
/**
 * Homepage.
 *
 * @var string $content is injected by the layout; this file returns the body.
 */

use App\Core\Settings;

/** @var list<array<string,mixed>> $stats */
$stats = $stats ?? [];
?>
<?php // ================= HERO ================= ?>
<section class="hero" aria-labelledby="hero-title">
    <div class="hero-figure" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 700" preserveAspectRatio="xMidYMid slice" focusable="false">
            <defs>
                <pattern id="hero-iso" width="34" height="34" patternUnits="userSpaceOnUse" patternTransform="rotate(30)">
                    <path d="M0 0v34M0 0h34" fill="none" stroke="rgba(255,255,255,0.5)" stroke-width="0.7"/>
                </pattern>
                <linearGradient id="hero-fade" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0" stop-color="#fff" stop-opacity="0.9"/>
                    <stop offset="0.55" stop-color="#fff" stop-opacity="0.35"/>
                    <stop offset="1" stop-color="#fff" stop-opacity="0.05"/>
                </linearGradient>
                <mask id="hero-mask">
                    <rect width="1200" height="700" fill="url(#hero-fade)"/>
                </mask>
            </defs>
            <rect width="1200" height="700" fill="url(#hero-iso)" mask="url(#hero-mask)" opacity="0.35"/>
            <g fill="none" stroke="rgba(255,255,255,0.55)" stroke-width="0.9" opacity="0.5">
                <circle cx="90" cy="640" r="70"/>
                <circle cx="90" cy="640" r="115"/>
                <circle cx="90" cy="640" r="160"/>
                <circle cx="90" cy="640" r="205"/>
            </g>
        </svg>
    </div>
    <div class="container hero-inner">
        <div>
            <h1 id="hero-title"><?= e($heroTitle) ?></h1>
            <p class="hero-text"><?= e($heroText) ?></p>
            <div class="hero-ctas">
                <a class="btn btn-primary" href="<?= e(url('services')) ?>">آشنایی با خدمات مرکز</a>
                <a class="btn btn-secondary" href="<?= e(url('donation')) ?>">حمایت از ما</a>
            </div>
        </div>
        <div class="hero-media">
            <?php if ($heroImage !== ''): ?>
                <img src="<?= e(media_url((string) $heroImage)) ?>" alt="مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان" width="640" height="480" fetchpriority="high">
            <?php else: ?>
                <?php echo \App\Core\View::partial('partials/placeholder', [
                    'label' => 'تصویر شاخص مرکز',
                    'sub' => 'عکس واقعی فعالیت‌های مرکز اینجا قرار می‌گیرد؛ از پنل مدیریت بارگذاری کنید.',
                    'dark' => true,
                ]); ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php // ================= STATS ================= ?>
<?php if ($stats !== []): ?>
<section class="stats" aria-label="آمار مرکز">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ($stats as $stat): ?>
                <div class="stat">
                    <?php if (!empty($stat['prefix'])): ?>
                        <span class="stat-prefix"><?= e((string) $stat['prefix']) ?></span>
                    <?php endif; ?>
                    <span class="stat-value"><?= e((string) $stat['value']) ?></span>
                    <span class="stat-label"><?= e((string) $stat['label']) ?></span>
                    <?php if (!empty($stat['note'])): ?>
                        <span class="stat-note"><?= e((string) $stat['note']) ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php // ================= ABOUT ================= ?>
<section class="section" aria-labelledby="about-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="about-title">درباره مرکز عاطفه رفسنجان</h2>
                <p class="section-sub"><?= e($aboutIntro) ?></p>
            </div>
            <a class="section-link" href="<?= e(url('about')) ?>">درباره مرکز بیشتر بدانید ←</a>
        </div>
        <div class="grid grid-3">
            <div class="donation-item">
                <h3 style="border-color: var(--c-blue)">مأموریت ما</h3>
                <p class="mb-0 text-muted" style="font-size:var(--fs-sm)"><?= e((string) Settings::get('about_mission', '')) ?></p>
            </div>
            <div class="donation-item">
                <h3 style="border-color: var(--c-green)">چشم‌انداز ما</h3>
                <p class="mb-0 text-muted" style="font-size:var(--fs-sm)"><?= e((string) Settings::get('about_vision', '')) ?></p>
            </div>
            <div class="donation-item">
                <h3 style="border-color: var(--c-orange)">همراهی خانواده‌ها</h3>
                <p class="mb-0 text-muted" style="font-size:var(--fs-sm)">خدمات تخصصی در کنار آموزش و حمایت از خانواده‌ها، تا رشد کودک در خانه و جامعه ادامه یابد.</p>
            </div>
        </div>
    </div>
</section>

<?php // ================= SERVICES ================= ?>
<section class="section section-alt" aria-labelledby="services-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="services-title">خدمات توانبخشی</h2>
                <p class="section-sub">چهار حوزه اصلی خدمات مرکز، متناسب با نیاز فردی هر کودک و با همکاری متخصصان.</p>
            </div>
            <a class="section-link" href="<?= e(url('services')) ?>">مشاهده همه خدمات ←</a>
        </div>
        <div class="grid grid-4">
            <?php foreach ($services as $service): ?>
                <article class="card service-card">
                    <div class="card-media">
                        <i class="service-icon" data-lucide="<?= e(['hand' => 'hand', 'speech' => 'message-circle', 'brain' => 'brain', 'motion' => 'accessibility'][$service['icon'] ?? 'hand'] ?? 'hand') ?>" aria-hidden="true"></i>
                    </div>
                    <div class="card-body">
                        <h3 class="card-title"><a href="<?= e(url('services/' . rawurlencode($service['slug']))) ?>"><?= e($service['title']) ?></a></h3>
                        <p class="card-text"><?= e((string) $service['summary']) ?></p>
                        <a class="section-link" style="margin-top:auto;font-size:var(--fs-sm)" href="<?= e(url('services/' . rawurlencode($service['slug']))) ?>">توضیحات کامل ←</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php // ================= GALLERY ================= ?>
<?php if ($galleryEnabled): ?>
<section class="section" aria-labelledby="gallery-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="gallery-title">گالری مرکز</h2>
                <p class="section-sub">نگاهی به فعالیت‌های آموزشی، جلسات توانبخشی و کارگاه‌های خلاقیت در مرکز عاطفه.</p>
            </div>
            <a class="section-link" href="<?= e(url('gallery')) ?>">مشاهده گالری ←</a>
        </div>
        <?php if ($gallery === []): ?>
            <div class="empty-state">
                <strong>گالری در حال تکمیل است</strong>
                تصاویر و ویدیوهای واقعی مرکز به‌زودی از طریق پنل مدیریت اضافه می‌شوند.
            </div>
        <?php else: ?>
            <div class="gallery-grid">
                <?php foreach ($gallery as $item): ?>
                    <button class="gallery-item" type="button"
                            data-lightbox-src="<?= e(media_url((string) $item['media_url'])) ?>"
                            data-lightbox-type="<?= e((string) $item['type']) ?>"
                            data-lightbox-caption="<?= e((string) ($item['caption'] ?: $item['title'])) ?>">
                        <?php $thumb = $item['thumb_url'] ?: $item['media_url']; ?>
                        <?php if ($thumb): ?>
                            <img src="<?= e(media_url((string) $thumb)) ?>" alt="<?= e((string) $item['title']) ?>" loading="lazy" width="400" height="300">
                        <?php else: ?>
                            <?php echo \App\Core\View::partial('partials/placeholder', ['label' => (string) $item['title'], 'sub' => '']); ?>
                        <?php endif; ?>
                        <?php if ($item['type'] === 'video'): ?>
                            <span class="g-play" aria-hidden="true"><span>▶</span></span>
                        <?php endif; ?>
                        <span class="g-caption"><?= e((string) $item['title']) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php // ================= PRODUCTS ================= ?>
<?php if ($productsEnabled): ?>
<section class="section section-gray" aria-labelledby="products-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="products-title">کسب‌وکارها و محصولات دست‌ساز</h2>
                <p class="section-sub">محصولات و فعالیت‌های خلاقانه‌ای که افراد دارای اتیسم ساخته‌اند؛ دیدن مهارت و استعداد، پیش از هر برچسبی.</p>
            </div>
            <a class="section-link" href="<?= e(url('shop')) ?>">مشاهده همه محصولات ←</a>
        </div>
        <?php if ($products === []): ?>
            <div class="empty-state">
                <strong>محصولات به‌زودی معرفی می‌شوند</strong>
                کسب‌وکارها و محصولات دست‌ساز افراد دارای اتیسم پس از تأیید و ثبت در پنل مدیریت، در این بخش نمایش داده می‌شوند.
                <div class="mt-4" style="margin-top:var(--sp-5)">
                    <a class="btn btn-secondary btn-sm" href="<?= e(url('contact')) ?>">معرفی کسب‌وکار خود به مرکز</a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach ($products as $product): ?>
                    <?php echo \App\Core\View::partial('partials/product-card', ['product' => $product]); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php // ================= ASSOCIATION ================= ?>
<section class="section" aria-labelledby="assoc-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="assoc-title">انجمن اتیسم رفسنجان</h2>
                <p class="section-sub"><?= e($associationIntro1) ?></p>
            </div>
            <a class="section-link" href="<?= e(url('association')) ?>">آشنایی با انجمن ←</a>
        </div>
        <div class="grid grid-3">
            <div class="field-pill"><span class="dot" style="background:var(--c-red)"></span> حمایت از کودکان اتیسم</div>
            <div class="field-pill"><span class="dot" style="background:var(--c-blue)"></span> آگاه‌سازی و آموزش جامعه</div>
            <div class="field-pill"><span class="dot" style="background:var(--c-green)"></span> پشتیبانی از خانواده‌ها</div>
        </div>
    </div>
</section>

<?php // ================= NEWS + EVENTS ================= ?>
<?php if ($newsEnabled): ?>
<section class="section section-alt" aria-labelledby="news-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="news-title">اخبار و رویدادها</h2>
                <p class="section-sub">تازه‌ترین اخبار مرکز و رویدادهای پیش‌رو.</p>
            </div>
            <a class="section-link" href="<?= e(url('news')) ?>">همه اخبار ←</a>
        </div>

        <?php if ($news === [] && $events === []): ?>
            <div class="empty-state">
                <strong>اخبار به‌زودی منتشر می‌شود</strong>
                اخبار و رویدادهای مرکز پس از تأیید نهایی در این بخش قرار می‌گیرند.
            </div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach ($news as $item): ?>
                    <article class="card news-card">
                        <div class="card-media">
                            <?php if ($item['image']): ?>
                                <img src="<?= e(media_url((string) $item['image'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy" width="400" height="250">
                            <?php else: ?>
                                <?php echo \App\Core\View::partial('partials/placeholder', ['label' => 'خبر مرکز', 'sub' => '']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div class="card-meta">
                                <span><?= e(to_fa_date((string) $item['published_at'])) ?></span>
                                <?php if ($item['category_title']): ?>
                                    <span class="badge badge-blue"><?= e((string) $item['category_title']) ?></span>
                                <?php endif; ?>
                            </div>
                            <h3 class="card-title"><a href="<?= e(url('news/' . rawurlencode($item['slug']))) ?>"><?= e($item['title']) ?></a></h3>
                            <p class="card-text"><?= e(excerpt_text((string) $item['excerpt'], 110)) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if ($events !== []): ?>
                <div style="margin-top:var(--sp-8)">
                    <h3>رویدادهای پیش‌رو</h3>
                    <div class="grid grid-2">
                        <?php foreach ($events as $event): ?>
                            <a class="editorial-item" href="<?= e(url('events/' . rawurlencode($event['slug']))) ?>"
                               style="text-decoration:none">
                                <div class="card-media">
                                    <?php if ($event['image']): ?>
                                        <img src="<?= e(media_url((string) $event['image'])) ?>" alt="<?= e($event['title']) ?>" loading="lazy" width="400" height="250">
                                    <?php else: ?>
                                        <?php echo \App\Core\View::partial('partials/placeholder', ['label' => 'رویداد', 'sub' => '']); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body">
                                    <div class="card-meta">
                                        <span class="badge badge-red"><?= e(to_fa_date((string) $event['event_date'])) ?></span>
                                        <?php if ($event['event_time']): ?><span><?= e((string) $event['event_time']) ?></span><?php endif; ?>
                                    </div>
                                    <h4 class="card-title"><?= e($event['title']) ?></h4>
                                    <p class="card-text"><?= e(excerpt_text((string) $event['excerpt'], 100)) ?></p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php // ================= ARTICLES ================= ?>
<?php if ($articlesEnabled): ?>
<section class="section" aria-labelledby="articles-title">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 id="articles-title">مقالات آموزشی</h2>
                <p class="section-sub">محتوای علمی و مسئولانه برای آشنایی بهتر خانواده‌ها و جامعه با اتیسم.</p>
            </div>
            <a class="section-link" href="<?= e(url('articles')) ?>">همه مقالات ←</a>
        </div>
        <?php if ($articles === []): ?>
            <div class="empty-state"><strong>مقالات به‌زودی</strong>مقاله‌های آموزشی در این بخش منتشر می‌شوند.</div>
        <?php else: ?>
            <div class="grid grid-3">
                <?php foreach ($articles as $article): ?>
                    <article class="card news-card">
                        <div class="card-media">
                            <?php if ($article['image']): ?>
                                <img src="<?= e(media_url((string) $article['image'])) ?>" alt="<?= e($article['title']) ?>" loading="lazy" width="400" height="250">
                            <?php else: ?>
                                <?php echo \App\Core\View::partial('partials/placeholder', ['label' => 'مقاله آموزشی', 'sub' => '']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div class="card-meta"><span><?= e(to_fa_date((string) $article['published_at'])) ?></span></div>
                            <h3 class="card-title"><a href="<?= e(url('articles/' . rawurlencode($article['slug']))) ?>"><?= e($article['title']) ?></a></h3>
                            <p class="card-text"><?= e(excerpt_text((string) $article['excerpt'], 110)) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php // ================= DONATION CTA ================= ?>
<section class="donation-band" aria-labelledby="donate-title">
    <div class="container">
        <div class="inner">
            <h2 id="donate-title">با همراهی شما، فرصت‌های بیشتری ساخته می‌شود.</h2>
            <p style="font-size:var(--fs-lg);color:var(--c-muted)"><?= e($donationIntro) ?></p>
            <div class="hero-ctas" style="justify-content:center">
                <a class="btn btn-primary" href="<?= e(url('donation')) ?>">راه‌های حمایت از مرکز</a>
                <a class="btn btn-outline" href="<?= e(url('association')) ?>">عضویت در انجمن</a>
            </div>
        </div>
    </div>
</section>
