<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Meta;
use App\Core\Request;

final class DashboardController extends AdminController
{
    public function index(Request $request): string
    {
        $this->requireLogin($request);

        return $this->adminView('admin/dashboard/index', [
            'meta' => Meta::bare('داشبورد'),
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
        ]);
    }
}
