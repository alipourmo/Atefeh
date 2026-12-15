<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Db;
use App\Core\Request;

final class GalleryController extends Controller
{
    private const CATEGORIES = [
        'center' => 'مرکز',
        'activities' => 'فعالیت‌های آموزشی',
        'sessions' => 'جلسات توانبخشی',
        'workshops' => 'کارگاه‌ها',
        'events' => 'رویدادها',
        'video' => 'ویدیوها',
    ];

    public function index(Request $request): string
    {
        $active = (string) $request->query('cat', '');
        $where = ["status = 'published'"];
        $params = [];
        if ($active !== '' && isset(self::CATEGORIES[$active])) {
            $where[] = 'category = :cat';
            $params['cat'] = $active;
        }
        $items = Db::all(
            'SELECT * FROM gallery_items WHERE ' . implode(' AND ', $where) . ' ORDER BY sort_order DESC, id DESC',
            $params
        );

        $meta = $this->meta(
            'گالری مرکز',
            'تصاویر و ویدیوهای فعالیت‌های آموزشی، جلسات توانبخشی و رویدادهای مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان.',
            'gallery'
        );

        return $this->view('pages/gallery', [
            'meta' => $meta,
            'items' => $items,
            'categories' => self::CATEGORIES,
            'active' => $active,
        ]);
    }
}
