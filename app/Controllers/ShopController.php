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

/**
 * Businesses & handmade-products showcase (not a payment store —
 * ordering is contact-based until a payment gateway is approved).
 */
final class ShopController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): string
    {
        $page = max(1, (int) ($request->query('page') ?? 1));
        $filters = $this->filtersFromRequest($request);

        [$items, $total] = $this->searchProducts($filters, $page);

        $meta = $this->meta(
            'کسب‌وکارها و محصولات دست‌ساز اتیسم',
            'معرفی کسب‌وکارها، فعالیت‌های خلاقانه و محصولات دست‌ساز افراد دارای اتیسم در رفسنجان؛ فرصتی برای دیده شدن و مشارکت اقتصادی.',
            'shop'
        );

        return $this->view('shop/index', [
            'meta' => $meta,
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'total' => $total,
            'categories' => $this->publishedCategories(),
            'businesses' => $this->publishedBusinesses(),
            'activeCategory' => $filters['category'] ?? null,
            'activeAvailability' => $filters['availability'] ?? null,
            'q' => $filters['q'] ?? '',
            'title' => 'کسب‌وکارها و محصولات',
            'lead' => 'این بخش، عرصه دیده شدن مهارت، خلاقیت و کارآفرینی افراد دارای اتیسم است؛ محصولات را ببینید و از نزدیک حمایت کنید.',
        ]);
    }

    public function search(Request $request): string
    {
        return $this->index($request);
    }

    public function category(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $category = Db::one("SELECT * FROM categories WHERE slug = :s AND status = 'published'", ['s' => $slug]);
        if ($category === null) {
            $this->notFound();
        }

        $page = max(1, (int) ($request->query('page') ?? 1));
        $filters = $this->filtersFromRequest($request);
        $filters['category'] = (int) $category['id'];
        [$items, $total] = $this->searchProducts($filters, $page);

        $meta = $this->meta(
            'دسته‌بندی: ' . $category['title'],
            (string) ($category['description'] ?? ''),
            'shop/category/' . $slug
        );

        return $this->view('shop/index', [
            'meta' => $meta,
            'items' => $items,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'total' => $total,
            'categories' => $this->publishedCategories(),
            'businesses' => $this->publishedBusinesses(),
            'activeCategory' => (int) $category['id'],
            'activeAvailability' => $filters['availability'] ?? null,
            'q' => $filters['q'] ?? '',
            'title' => (string) $category['title'],
            'lead' => (string) ($category['description'] ?? 'محصولات این دسته‌بندی.'),
        ]);
    }

    public function business(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $business = Db::one("SELECT * FROM businesses WHERE slug = :s AND status = 'published'", ['s' => $slug]);
        if ($business === null) {
            $this->notFound();
        }

        $products = Db::all(
            "SELECT p.id, p.title, p.slug, p.summary, p.price, p.main_image, p.images, p.availability, p.featured,
                    c.title AS category_title, b.title AS business_title, b.slug AS business_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN businesses b ON b.id = p.business_id
             WHERE p.status = 'published' AND p.business_id = :id
             ORDER BY p.featured DESC, p.id DESC",
            ['id' => (int) $business['id']]
        );

        $meta = $this->meta(
            (string) $business['title'],
            (string) ($business['summary'] ?? ''),
            'shop/business/' . $slug
        );
        $meta->jsonLd([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => (string) $business['title'],
            'description' => (string) $business['summary'],
            'url' => url('shop/business/' . $slug),
        ]);

        return $this->view('shop/business', [
            'meta' => $meta,
            'business' => $business,
            'products' => $products,
        ]);
    }

    public function product(Request $request, array $params): string
    {
        $slug = (string) ($params['slug'] ?? '');
        $product = Db::one(
            "SELECT p.*, c.title AS category_title, c.slug AS category_slug,
                    b.title AS business_title, b.slug AS business_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN businesses b ON b.id = p.business_id
             WHERE p.slug = :s AND p.status = 'published'",
            ['s' => $slug]
        );
        if ($product === null) {
            $this->notFound();
        }
        Db::run('UPDATE products SET views = views + 1 WHERE id = :id', ['id' => (int) $product['id']]);

        $images = array_filter(array_merge(
            array_filter([(string) ($product['main_image'] ?? '')]),
            json_decode((string) ($product['images'] ?? '[]'), true) ?: []
        ));

        $meta = $this->meta(
            (string) $product['title'],
            (string) ($product['summary'] ?? ''),
            'shop/product/' . $slug
        );
        $meta->type = 'product';
        $ld = [
            '@context' => 'schema.org',
            '@type' => 'Product',
            'name' => (string) $product['title'],
            'description' => (string) ($product['summary'] ?? ''),
            'url' => url('shop/product/' . $slug),
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'IRR',
                'availability' => 'https://schema.org/' . match ((string) $product['availability']) {
                    'available' => 'InStock',
                    'sold_out' => 'OutOfStock',
                    'preorder' => 'PreOrder',
                    default => 'Discontinued',
                },
            ],
        ];
        if (!empty($product['price']) && is_numeric($product['price'])) {
            $ld['offers']['price'] = (string) (float) $product['price'];
        }
        if ($images !== []) {
            $ld['image'] = array_map(static fn (string $p): string => media_url($p), array_values($images));
        }
        $meta->jsonLd($ld);

        return $this->view('shop/product', [
            'meta' => $meta,
            'product' => $product,
            'images' => array_values($images),
            'similar' => $this->similar($product),
            'flashError' => flash('error'),
            'flashSuccess' => flash('success'),
        ]);
    }

    /** Contact-based order request (no online payment in v1). */
    public function order(Request $request, array $params): string|array
    {
        Csrf::check($request);

        $slug = (string) ($params['slug'] ?? '');
        $product = Db::one("SELECT * FROM products WHERE slug = :s AND status = 'published'", ['s' => $slug]);
        if ($product === null) {
            $this->notFound();
        }

        // Honeypot — bots fill hidden fields
        if ($request->str('website') !== '') {
            return $this->redirect(url('shop/product/' . rawurlencode($slug)));
        }

        $remaining = RateLimiter::attempt('order', $request->ip(), (int) config('security.form_max_attempts', 6), (int) config('security.form_window_minutes', 30));
        if ($remaining !== null && $remaining < 1) {
            flash('error', 'تعداد درخواست‌ها بیش از حد مجاز است؛ لطفاً کمی بعد دوباره تلاش کنید یا با مرکز تماس بگیرید.');
            return $this->redirect(url('shop/product/' . rawurlencode($slug)));
        }

        $v = new Validator($request->post);
        if (!$v->validate([
            'name' => 'required|min:3|max:120',
            'phone' => 'required|phone',
            'note' => 'max:1000',
        ])) {
            flash('error', implode(' ', $v->errorList()));
            return $this->redirect(url('shop/product/' . rawurlencode($slug)));
        }

        $now = date('Y-m-d H:i:s');
        Db::insert('contact_messages', [
            'name' => $request->str('name'),
            'phone' => en_num($request->str('phone')),
            'email' => null,
            'subject' => 'سفارش محصول: ' . (string) $product['title'],
            'body' => 'محصول: ' . (string) $product['title'] . "\n"
                . 'لینک: ' . url('shop/product/' . $slug) . "\n"
                . 'پیام: ' . $request->str('note'),
            'status' => 'new',
            'ip' => $request->ip(),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        \App\Core\Mail::notifyAdmin(
            'سفارش جدید محصول: ' . (string) $product['title'],
            '<p>درخواست سفارش/استعلام جدید برای محصول <strong>' . e((string) $product['title']) . '</strong> ثبت شد.</p>'
            . '<p>نام: ' . e($request->str('name')) . '<br>تماس: ' . e($request->str('phone')) . '</p>'
        );

        flash('success', 'درخواست شما ثبت شد؛ همکاران مرکز به‌زودی با شما تماس می‌گیرند.');
        return $this->redirect(url('shop/product/' . rawurlencode($slug)) . '#order');
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    /** @return array{0:list<array<string,mixed>>,1:int} */
    private function searchProducts(array $filters, int $page): array
    {
        $where = ["p.status = 'published'"];
        $params = [];

        if (!empty($filters['category'])) {
            $where[] = 'p.category_id = :cat';
            $params['cat'] = (int) $filters['category'];
        }
        if (!empty($filters['availability'])) {
            $where[] = 'p.availability = :av';
            $params['av'] = (string) $filters['availability'];
        }
        if (!empty($filters['business'])) {
            $where[] = 'p.business_id = :bus';
            $params['bus'] = (int) $filters['business'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(p.title LIKE :q OR p.summary LIKE :q OR p.body LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }

        $whereSql = implode(' AND ', $where);
        $total = (int) Db::scalar("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);

        $offset = ($page - 1) * self::PER_PAGE;
        $items = Db::all(
            "SELECT p.id, p.title, p.slug, p.summary, p.price, p.currency, p.main_image, p.images, p.availability, p.featured,
                    c.title AS category_title, b.title AS business_title, b.slug AS business_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN businesses b ON b.id = p.business_id
             WHERE $whereSql
             ORDER BY p.featured DESC, p.id DESC
             LIMIT " . self::PER_PAGE . " OFFSET " . $offset,
            $params
        );

        return [$items, $total];
    }

    /** @return array<string,mixed> */
    private function filtersFromRequest(Request $request): array
    {
        return [
            'category' => (int) ($request->query('category') ?? 0) ?: null,
            'availability' => in_array((string) $request->query('availability', ''), ['available', 'sold_out', 'preorder'], true)
                ? (string) $request->query('availability') : null,
            'business' => (int) ($request->query('business') ?? 0) ?: null,
            'q' => trim((string) ($request->query('q') ?? '')),
        ];
    }

    /** @return list<array<string,mixed>> */
    private function publishedCategories(): array
    {
        return Db::all("SELECT id, title, slug FROM categories WHERE status = 'published' ORDER BY sort_order ASC, id ASC");
    }

    /** @return list<array<string,mixed>> */
    private function publishedBusinesses(): array
    {
        return Db::all("SELECT id, title, slug FROM businesses WHERE status = 'published' ORDER BY title ASC");
    }

    /** @return list<array<string,mixed>> */
    private function similar(array $product): array
    {
        return Db::all(
            "SELECT p.title, p.slug, p.price, p.main_image, p.images, p.availability
             FROM products p
             WHERE p.status = 'published' AND p.id <> :id
               AND (p.category_id = :cat OR p.business_id = :bus)
             ORDER BY p.id DESC LIMIT 3",
            ['id' => (int) $product['id'], 'cat' => (int) ($product['category_id'] ?? 0), 'bus' => (int) ($product['business_id'] ?? 0)]
        );
    }
}
