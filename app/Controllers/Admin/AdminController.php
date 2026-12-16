<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\HttpException;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Response;
use App\Core\Settings;

/** Base controller for the admin area — enforces authentication. */
abstract class AdminController extends Controller
{
    protected function requireLogin(Request $request): array
    {
        if (!Auth::check()) {
            throw new HttpException(401, 'login-required');
        }
        return Auth::user();
    }

    protected function requireAdmin(Request $request): array
    {
        $user = $this->requireLogin($request);
        if ($user['role'] !== Auth::ROLE_ADMIN) {
            throw new HttpException(403, 'admin-required');
        }
        return $user;
    }

    /**
     * Render inside the admin layout.
     *
     * @param array<string,mixed> $data
     */
    protected function adminView(string $template, array $data = []): string
    {
        $data['meta'] = $data['meta'] ?? Meta::bare('پنل مدیریت');
        $data['meta']->noindex = true;
        return $this->view($template, $data, 'layouts/admin');
    }

    protected function adminRedirect(string $to, ?string $type = null, ?string $message = null): Response
    {
        if ($type !== null && $message !== null) {
            flash($type, $message);
        }
        return Response::redirect($to);
    }

    /** @return array<string,mixed> */
    protected function navCounts(): array
    {
        $counts = [];
        try {
            $counts['memberships'] = (int) \App\Core\Db::scalar("SELECT COUNT(*) FROM membership_applications WHERE status = 'new'");
            $counts['messages'] = (int) \App\Core\Db::scalar("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'");
        } catch (\Throwable) {
            // not installed yet
        }
        return $counts;
    }
}
