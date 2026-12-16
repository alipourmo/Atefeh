<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Configuration for the generic admin CRUD screens.
 * Each entity declares its table, fields, list columns and behaviour.
 */
final class CrudConfig
{
    /**
     * @return array<string,mixed>|null
     */
    public static function get(string $entity): ?array
    {
        $all = self::all();
        return $all[$entity] ?? null;
    }

    /**
     * @return array<string,array<string,mixed>>
     */
    public static function all(): array
    {
        $categories = Db::all('SELECT id, title FROM categories ORDER BY sort_order, id');
        $businesses = Db::all('SELECT id, title FROM businesses ORDER BY title');
        $newsCats = Db::all('SELECT id, title FROM news_categories ORDER BY sort_order, id');
        $serviceOptions = static fn (): array => array_map(static fn (array $r): array => [(string) $r['id'], (string) $r['title']], Db::all('SELECT id, title FROM services ORDER BY sort_order, id'));

        return [
            // ---------------------------------------------------------- services
            'services' => [
                'table' => 'services',
                'label' => 'خدمات توانبخشی',
                'singular' => 'خدمت',
                'icon' => '🏥',
                'order' => 'sort_order ASC, id ASC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'featured' => false,
                'seo' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان خدمت', 'required' => true, 'max' => 190],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)', 'hint' => 'خالی بگذارید تا از عنوان ساخته شود'],
                    'summary' => ['type' => 'textarea', 'label' => 'خلاصه (نمایش در فهرست)', 'max' => 500, 'rows' => 3],
                    'body' => ['type' => 'rich', 'label' => 'متن کامل (HTML مجاز: p, h2, h3, ul, li, strong, em, a)', 'rows' => 12],
                    'methods' => ['type' => 'text', 'label' => 'متدهای درمانی (برای نمایش کنار متن)', 'max' => 500,
                        'note' => 'ABA، TEACCH، Floortime و CBT رویکردهای مستقل هستند؛ آن‌ها را هم‌دسته معرفی نکنید.'],
                    'icon' => ['type' => 'select', 'label' => 'آیکون', 'options' => [['hand', 'دست'], ['speech', 'گفتار'], ['brain', 'شناختی'], ['motion', 'حرکتی']]],
                    'image' => ['type' => 'image', 'label' => 'تصویر شاخص'],
                    'sort_order' => ['type' => 'number', 'label' => 'ترتیب نمایش', 'default' => 0],
                ],
                'list' => [
                    ['title', 'عنوان'],
                    ['summary', 'خلاصه'],
                    ['sort_order', 'ترتیب'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- categories
            'categories' => [
                'table' => 'categories',
                'label' => 'دسته‌بندی محصولات',
                'singular' => 'دسته‌بندی',
                'icon' => '🗂️',
                'order' => 'sort_order ASC, id ASC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان', 'required' => true, 'max' => 120],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'description' => ['type' => 'textarea', 'label' => 'توضیحات', 'max' => 500, 'rows' => 3],
                    'sort_order' => ['type' => 'number', 'label' => 'ترتیب نمایش', 'default' => 0],
                ],
                'list' => [
                    ['title', 'عنوان'],
                    ['sort_order', 'ترتیب'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- news categories
            'news_categories' => [
                'table' => 'news_categories',
                'label' => 'دسته‌بندی اخبار',
                'singular' => 'دسته‌بندی',
                'icon' => '🏷️',
                'order' => 'sort_order ASC, id ASC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان', 'required' => true, 'max' => 120],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'sort_order' => ['type' => 'number', 'label' => 'ترتیب نمایش', 'default' => 0],
                ],
                'list' => [
                    ['title', 'عنوان'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- businesses
            'businesses' => [
                'table' => 'businesses',
                'label' => 'کسب‌وکارها',
                'singular' => 'کسب‌وکار',
                'icon' => '🏪',
                'order' => 'id DESC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'featured' => true,
                'seo' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'نام کسب‌وکار / سازنده', 'required' => true, 'max' => 190],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'summary' => ['type' => 'textarea', 'label' => 'خلاصه', 'max' => 500, 'rows' => 3],
                    'body' => ['type' => 'rich', 'label' => 'معرفی کامل', 'rows' => 10],
                    'logo' => ['type' => 'image', 'label' => 'لوگو / تصویر نماد'],
                    'image' => ['type' => 'image', 'label' => 'تصویر شاخص'],
                    'contact_name' => ['type' => 'text', 'label' => 'نام مسئول', 'max' => 120],
                    'contact_phone' => ['type' => 'text', 'label' => 'شماره تماس', 'max' => 40],
                    'contact_info' => ['type' => 'textarea', 'label' => 'اطلاعات تماس تکمیلی', 'max' => 500, 'rows' => 3],
                    'instagram' => ['type' => 'text', 'label' => 'اینستاگرام', 'max' => 120],
                    'featured' => ['type' => 'checkbox', 'label' => 'نمایش در صفحه اصلی (ویژه)'],
                ],
                'list' => [
                    ['title', 'نام'],
                    ['contact_phone', 'تماس'],
                    ['featured', 'ویژه'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- products
            'products' => [
                'table' => 'products',
                'label' => 'محصولات',
                'singular' => 'محصول',
                'icon' => '🛍️',
                'order' => 'id DESC',
                'search' => ['title'],
                'filters' => ['status', 'availability'],
                'status' => true,
                'slug' => true,
                'featured' => true,
                'seo' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان محصول', 'required' => true, 'max' => 190],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'category_id' => ['type' => 'relation', 'label' => 'دسته‌بندی',
                        'options' => array_map(static fn (array $r): array => [(string) $r['id'], (string) $r['title']], $categories),
                        'nullable' => true],
                    'business_id' => ['type' => 'relation', 'label' => 'کسب‌وکار / سازنده',
                        'options' => array_map(static fn (array $r): array => [(string) $r['id'], (string) $r['title']], $businesses),
                        'nullable' => true],
                    'price' => ['type' => 'text', 'label' => 'قیمت (متن نمایشی)', 'max' => 40,
                        'note' => 'مثلاً ۳٬۵۰۰٬۰۰۰ یا «توافقی». خالی = بدون قیمت.'],
                    'price_value' => ['type' => 'number', 'label' => 'قیمت عددی (تومان — برای مرتب‌سازی)', 'nullable' => true],
                    'summary' => ['type' => 'textarea', 'label' => 'خلاصه', 'max' => 500, 'rows' => 3],
                    'body' => ['type' => 'rich', 'label' => 'توضیحات کامل', 'rows' => 10],
                    'main_image' => ['type' => 'image', 'label' => 'تصویر اصلی'],
                    'images' => ['type' => 'images', 'label' => 'تصاویر اضافی'],
                    'availability' => ['type' => 'select', 'label' => 'وضعیت موجودی', 'default' => 'available',
                        'options' => [['available', 'موجود'], ['sold_out', 'ناموجود'], ['preorder', 'پیش‌سفارش'], ['unavailable', 'غیرفعال']],
                        'required' => true],
                    'order_instructions' => ['type' => 'textarea', 'label' => 'راهنمای سفارش', 'max' => 1000, 'rows' => 3],
                    'contact_method' => ['type' => 'text', 'label' => 'روش سفارش/تماس', 'max' => 300],
                    'featured' => ['type' => 'checkbox', 'label' => 'نمایش در صفحه اصلی (ویژه)'],
                ],
                'list' => [
                    ['main_image', 'تصویر'],
                    ['title', 'عنوان'],
                    ['price', 'قیمت'],
                    ['availability', 'موجودی'],
                    ['featured', 'ویژه'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- news
            'news' => [
                'table' => 'news',
                'label' => 'اخبار',
                'singular' => 'خبر',
                'icon' => '📰',
                'order' => 'published_at DESC, id DESC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'featured' => true,
                'seo' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان خبر', 'required' => true, 'max' => 255],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'category_id' => ['type' => 'relation', 'label' => 'دسته‌بندی',
                        'options' => array_map(static fn (array $r): array => [(string) $r['id'], (string) $r['title']], $newsCats),
                        'nullable' => true],
                    'excerpt' => ['type' => 'textarea', 'label' => 'خلاصه', 'max' => 600, 'rows' => 3],
                    'body' => ['type' => 'rich', 'label' => 'متن خبر', 'rows' => 14],
                    'image' => ['type' => 'image', 'label' => 'تصویر شاخص'],
                    'published_at' => ['type' => 'datetime', 'label' => 'تاریخ انتشار', 'default_now' => true],
                    'featured' => ['type' => 'checkbox', 'label' => 'ویژه (نمایش در صفحه اصلی)'],
                ],
                'list' => [
                    ['title', 'عنوان'],
                    ['published_at', 'تاریخ انتشار'],
                    ['featured', 'ویژه'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- events
            'events' => [
                'table' => 'events',
                'label' => 'رویدادها',
                'singular' => 'رویداد',
                'icon' => '📅',
                'order' => 'event_date ASC, id ASC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'featured' => true,
                'seo' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان رویداد', 'required' => true, 'max' => 255],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'event_date' => ['type' => 'date', 'label' => 'تاریخ رویداد (میلادی)', 'nullable' => true],
                    'event_time' => ['type' => 'text', 'label' => 'ساعت (متنی)', 'max' => 40],
                    'location' => ['type' => 'text', 'label' => 'مکان', 'max' => 255],
                    'excerpt' => ['type' => 'textarea', 'label' => 'خلاصه', 'max' => 600, 'rows' => 3],
                    'body' => ['type' => 'rich', 'label' => 'توضیحات', 'rows' => 12],
                    'image' => ['type' => 'image', 'label' => 'تصویر شاخص'],
                    'published_at' => ['type' => 'datetime', 'label' => 'تاریخ انتشار', 'default_now' => true],
                    'featured' => ['type' => 'checkbox', 'label' => 'ویژه'],
                ],
                'list' => [
                    ['title', 'عنوان'],
                    ['event_date', 'تاریخ'],
                    ['location', 'مکان'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- articles
            'articles' => [
                'table' => 'articles',
                'label' => 'مقالات آموزشی',
                'singular' => 'مقاله',
                'icon' => '📝',
                'order' => 'published_at DESC, id DESC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'seo' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان مقاله', 'required' => true, 'max' => 255],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'author' => ['type' => 'text', 'label' => 'نویسنده', 'max' => 120],
                    'excerpt' => ['type' => 'textarea', 'label' => 'خلاصه', 'max' => 600, 'rows' => 3],
                    'body' => ['type' => 'rich', 'label' => 'متن مقاله', 'rows' => 20],
                    'image' => ['type' => 'image', 'label' => 'تصویر شاخص'],
                    'sources' => ['type' => 'json', 'label' => 'منابع (JSON)', 'rows' => 5,
                        'note' => 'آرایه‌ای از {"title": "...", "url": "..."}. فقط منابع واقعی و قابل‌استناد ثبت کنید.'],
                    'published_at' => ['type' => 'datetime', 'label' => 'تاریخ انتشار', 'default_now' => true],
                ],
                'list' => [
                    ['title', 'عنوان'],
                    ['author', 'نویسنده'],
                    ['published_at', 'تاریخ انتشار'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- gallery
            'gallery' => [
                'table' => 'gallery_items',
                'label' => 'گالری',
                'singular' => 'رسانه',
                'icon' => '🖼️',
                'order' => 'sort_order DESC, id DESC',
                'search' => ['title'],
                'filters' => ['status', 'category'],
                'status' => true,
                'slug' => false,
                'fields' => [
                    'type' => ['type' => 'select', 'label' => 'نوع', 'default' => 'image', 'required' => true,
                        'options' => [['image', 'تصویر'], ['video', 'ویدیو']]],
                    'title' => ['type' => 'text', 'label' => 'عنوان', 'required' => true, 'max' => 190],
                    'caption' => ['type' => 'text', 'label' => 'زیرنویس', 'max' => 500],
                    'media_url' => ['type' => 'image', 'label' => 'فایل تصویر/ویدیو (یا URL خارجی در فیلد متنی)', 'allow_url' => true],
                    'thumb_url' => ['type' => 'image', 'label' => 'تصویر بندانگشتی (اختیاری)'],
                    'category' => ['type' => 'select', 'label' => 'دسته', 'default' => 'center', 'required' => true,
                        'options' => [
                            ['center', 'مرکز'],
                            ['activities', 'فعالیت‌های آموزشی'],
                            ['sessions', 'جلسات توانبخشی'],
                            ['workshops', 'کارگاه‌ها'],
                            ['events', 'رویدادها'],
                            ['video', 'ویدیوها'],
                        ]],
                    'sort_order' => ['type' => 'number', 'label' => 'ترتیب نمایش', 'default' => 0],
                    'media_note' => ['type' => 'note', 'label' => '',
                        'text' => 'انتشار تصاویر کودکان فقط با رضایت ولی یا سرپرست قانونی انجام شود.'],
                ],
                'list' => [
                    ['media_url', 'پیش‌نمایش'],
                    ['title', 'عنوان'],
                    ['category', 'دسته'],
                    ['type', 'نوع'],
                    ['status', 'وضعیت'],
                ],
            ],

            // ---------------------------------------------------------- pages
            'pages' => [
                'table' => 'pages',
                'label' => 'صفحات',
                'singular' => 'صفحه',
                'icon' => '📄',
                'order' => 'id DESC',
                'search' => ['title'],
                'filters' => ['status'],
                'status' => true,
                'slug' => true,
                'seo' => true,
                'fields' => [
                    'title' => ['type' => 'text', 'label' => 'عنوان صفحه', 'required' => true, 'max' => 255],
                    'slug' => ['type' => 'slug', 'label' => 'نامک (URL)'],
                    'excerpt' => ['type' => 'textarea', 'label' => 'خلاصه', 'max' => 500, 'rows' => 2],
                    'body' => ['type' => 'rich', 'label' => 'محتوا', 'rows' => 16],
                ],
                'list' => [
                    ['title', 'عنوان'],
                    ['status', 'وضعیت'],
                ],
            ],
        ];
    }

    /**
     * Shared SEO fields appended to entities that support them.
     *
     * @return array<string,array<string,mixed>>
     */
    public static function seoFields(): array
    {
        return [
            'seo_title' => ['type' => 'text', 'label' => 'عنوان سئو (Meta title)', 'max' => 255,
                'note' => 'خالی = عنوان صفحه استفاده می‌شود.'],
            'seo_desc' => ['type' => 'textarea', 'label' => 'توضیح سئو (Meta description)', 'max' => 320, 'rows' => 2],
        ];
    }
}
