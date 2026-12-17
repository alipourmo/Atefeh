<?php

declare(strict_types=1);

namespace App\Core;

/** Application kernel: boots services and dispatches requests. */
final class App
{
    private static ?self $instance = null;

    private Router $router;

    private function __construct()
    {
        $this->router = new Router();
        date_default_timezone_set((string) Config::get('app.timezone', 'Asia/Tehran'));
        mb_internal_encoding('UTF-8');
        Session::start();
        $this->registerRoutes();
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public function router(): Router
    {
        return $this->router;
    }

    public function handle(Request $request): Response
    {
        // First-run: send visitors to the installer until installation completes.
        $isInstall = str_starts_with($request->path, '/install');
        if (!Config::get('app.installed', false) && !$isInstall) {
            return Response::redirect('/install');
        }
        // Installed but the database is incomplete (interrupted/failed install):
        // repair via the installer instead of crashing on "table not found".
        if (Config::get('app.installed', false) && !$isInstall && !Installer::dbReady()) {
            return Response::redirect('/install');
        }

        // Maintenance mode (admins can still access /admin).
        // The admin toggle lives in the settings table; the config file value
        // is a fallback for installs that force it from config.php.
        $maintenance = (bool) Config::get('app.maintenance', false);
        try {
            $maintenance = Settings::get('maintenance', $maintenance ? '1' : '0') === '1';
        } catch (\Throwable) {
            // settings table unavailable — keep the config fallback
        }
        $isInstall = str_starts_with($request->path, '/install');
        $isAdmin = str_starts_with($request->path, '/admin');
        if ($maintenance && !$isInstall && !$isAdmin && !Auth::check()) {
            $body = View::render('errors/maintenance', [
                'meta' => Meta::bare('در دسترس نگه‌داشتن وب‌سایت'),
            ]);
            return Response::html($body, 503)->withHeader('Retry-After', '3600');
        }

        $match = $this->router->match($request->method, $request->path);

        if ($match === null) {
            $body = View::render('errors/404', [
                'meta' => Meta::bare('صفحه پیدا نشد'),
            ]);
            return Response::html($body, 404);
        }

        [$class, $method] = $match['handler'];
        if ($class === \App\Core\Controller::class) {
            // Router marker: path exists but method not allowed.
            $body = View::render('errors/error-page', [
                'meta' => Meta::bare('درخواست نامعتبر'),
                'code' => '405',
                'title' => 'درخواست نامعتبر',
                'message' => 'این عملیات روی این آدرس مجاز نیست.',
            ]);
            return Response::html($body, 405);
        }
        $controller = new $class();

        try {
            $result = $controller->$method($request, $match['params']);
        } catch (HttpException $e) {
            if ($e->getStatus() === 404) {
                $body = View::render('errors/404', ['meta' => Meta::bare('صفحه پیدا نشد')]);
                return Response::html($body, 404);
            }
            if ($e->getStatus() === 403) {
                $body = View::render('errors/403', ['meta' => Meta::bare('دسترسی غیرمجاز')]);
                return Response::html($body, 403);
            }
            if ($e->getStatus() === 401) {
                // Not logged in — send to admin login (safe: only admin routes throw 401)
                return Response::redirect(url('admin/login'));
            }
            if ($e->getStatus() === 419) {
                // CSRF token missing/expired — send the user back instead of a bare error.
                flash('error', 'درخواست نامعتبر یا منقضی شد؛ لطفاً دوباره تلاش کنید.');
                $back = $request->headers['referer'] ?? '';
                if ($back !== '' && str_starts_with($back, 'http')) {
                    return Response::redirect($back);
                }
                return Response::redirect(url('/'));
            }
            throw $e;
        }

        if ($result instanceof Response) {
            return $result;
        }
        if (is_string($result)) {
            return Response::html($result);
        }
        if (is_array($result) && isset($result['redirect'])) {
            return Response::redirect((string) $result['redirect']);
        }

        return Response::html('Unexpected response', 500);
    }

    private function registerRoutes(): void
    {
        $r = $this->router;

        // ---- Installation --------------------------------------------
        $r->get('/install', [\App\Controllers\InstallController::class, 'form']);
        $r->post('/install', [\App\Controllers\InstallController::class, 'run']);

        // ---- Public pages --------------------------------------------
        $r->get('/', [\App\Controllers\HomeController::class, 'index']);
        $r->get('/about', [\App\Controllers\AboutController::class, 'index']);
        $r->get('/services', [\App\Controllers\ServicesController::class, 'index']);
        $r->get('/services/{slug}', [\App\Controllers\ServicesController::class, 'show']);

        $r->get('/shop', [\App\Controllers\ShopController::class, 'index']);
        $r->get('/shop/search', [\App\Controllers\ShopController::class, 'search']);
        $r->get('/shop/category/{slug}', [\App\Controllers\ShopController::class, 'category']);
        $r->get('/shop/business/{slug}', [\App\Controllers\ShopController::class, 'business']);
        $r->get('/shop/product/{slug}', [\App\Controllers\ShopController::class, 'product']);
        $r->post('/shop/product/{slug}/order', [\App\Controllers\ShopController::class, 'order']);

        $r->get('/association', [\App\Controllers\AssociationController::class, 'index']);
        $r->post('/association/membership', [\App\Controllers\AssociationController::class, 'membership']);

        $r->get('/news', [\App\Controllers\NewsController::class, 'index']);
        $r->get('/news/category/{slug}', [\App\Controllers\NewsController::class, 'category']);
        $r->get('/news/{slug}', [\App\Controllers\NewsController::class, 'show']);

        $r->get('/events', [\App\Controllers\NewsController::class, 'events']);
        $r->get('/events/{slug}', [\App\Controllers\NewsController::class, 'event']);

        $r->get('/articles', [\App\Controllers\ArticlesController::class, 'index']);
        $r->get('/articles/{slug}', [\App\Controllers\ArticlesController::class, 'show']);

        $r->get('/gallery', [\App\Controllers\GalleryController::class, 'index']);

        $r->get('/donation', [\App\Controllers\DonationController::class, 'index']);
        $r->get('/contact', [\App\Controllers\ContactController::class, 'index']);
        $r->post('/contact', [\App\Controllers\ContactController::class, 'send']);
        $r->get('/privacy', [\App\Controllers\PageController::class, 'privacy']);
        $r->get('/search', [\App\Controllers\PageController::class, 'search']);

        // Static-ish endpoints
        $r->get('/sitemap.xml', [\App\Controllers\MetaController::class, 'sitemap']);
        $r->get('/robots.txt', [\App\Controllers\MetaController::class, 'robots']);
        $r->get('/feed.xml', [\App\Controllers\MetaController::class, 'feed']);

        // Uploaded images — served by PHP so URLs never depend on the web
        // server granting direct access to uploads/ (some hosts 403 it).
        $r->get('/media/{path...}', [\App\Controllers\MediaController::class, 'show']);

        // Custom pages (slug catch-all — keep AFTER specific routes)
        $r->get('/p/{slug}', [\App\Controllers\PageController::class, 'show']);

        // ---- Admin ----------------------------------------------------
        $r->get('/admin/login', [\App\Controllers\Admin\AuthController::class, 'loginForm']);
        $r->post('/admin/login', [\App\Controllers\Admin\AuthController::class, 'login']);
        $r->post('/admin/logout', [\App\Controllers\Admin\AuthController::class, 'logout']);

        $r->get('/admin', [\App\Controllers\Admin\DashboardController::class, 'index']);

        // Dedicated admin screens — registered BEFORE the generic /admin/{entity}
        // CRUD routes so their patterns win during matching.
        $r->get('/admin/memberships', [\App\Controllers\Admin\MembershipController::class, 'index']);
        $r->get('/admin/memberships/{id}', [\App\Controllers\Admin\MembershipController::class, 'show']);
        $r->post('/admin/memberships/{id}', [\App\Controllers\Admin\MembershipController::class, 'update']);
        $r->get('/admin/messages', [\App\Controllers\Admin\MessagesController::class, 'index']);
        $r->get('/admin/messages/{id}', [\App\Controllers\Admin\MessagesController::class, 'show']);
        $r->post('/admin/messages/{id}', [\App\Controllers\Admin\MessagesController::class, 'update']);

        $r->get('/admin/settings', [\App\Controllers\Admin\SettingsController::class, 'index']);
        $r->post('/admin/settings', [\App\Controllers\Admin\SettingsController::class, 'save']);

        $r->get('/admin/users', [\App\Controllers\Admin\UsersController::class, 'index']);
        $r->get('/admin/users/new', [\App\Controllers\Admin\UsersController::class, 'create']);
        $r->post('/admin/users/new', [\App\Controllers\Admin\UsersController::class, 'store']);
        $r->get('/admin/users/{id}/edit', [\App\Controllers\Admin\UsersController::class, 'edit']);
        $r->post('/admin/users/{id}/edit', [\App\Controllers\Admin\UsersController::class, 'update']);
        $r->post('/admin/users/{id}/delete', [\App\Controllers\Admin\UsersController::class, 'delete']);
        $r->get('/admin/profile', [\App\Controllers\Admin\UsersController::class, 'profile']);
        $r->post('/admin/profile', [\App\Controllers\Admin\UsersController::class, 'updateProfile']);

        // Generic CRUD (entity-config driven) — MUST be registered last so
        // specific /admin/* routes above take precedence.
        $r->get('/admin/{entity}', [\App\Controllers\Admin\CrudController::class, 'index']);
        $r->get('/admin/{entity}/new', [\App\Controllers\Admin\CrudController::class, 'create']);
        $r->post('/admin/{entity}/new', [\App\Controllers\Admin\CrudController::class, 'store']);
        $r->get('/admin/{entity}/{id}/edit', [\App\Controllers\Admin\CrudController::class, 'edit']);
        $r->post('/admin/{entity}/{id}/edit', [\App\Controllers\Admin\CrudController::class, 'update']);
        $r->post('/admin/{entity}/{id}/delete', [\App\Controllers\Admin\CrudController::class, 'delete']);
        $r->post('/admin/{entity}/{id}/toggle', [\App\Controllers\Admin\CrudController::class, 'toggle']);
    }
}
