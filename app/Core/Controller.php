<?php

declare(strict_types=1);

namespace App\Core;

/** Base controller for public pages. */
abstract class Controller
{
    /**
     * @param array<string,mixed> $data
     */
    protected function view(string $template, array $data = [], ?string $layout = 'layouts/main'): string
    {
        return View::render($template, $data, $layout);
    }

    /** @return array{redirect:string} */
    protected function redirect(string $to): array
    {
        return ['redirect' => $to];
    }

    protected function notFound(): never
    {
        throw new HttpException(404, 'not-found');
    }

    protected function forbidden(): never
    {
        throw new HttpException(403, 'forbidden');
    }

    /** Build a Meta object with defaults from settings. */
    protected function meta(string $title, string $description = '', string $path = ''): Meta
    {
        $m = new Meta();
        $m->title = $title;
        $m->description = $description !== '' ? $description : (string) Settings::get('seo_default_description', '');
        if ($path !== '') {
            $m->canonical($path);
        }
        return $m;
    }

    /** Render a 404 inside the layout (used when a content item is missing). */
    protected function render404(string $message = 'صفحه موردنظر پیدا نشد.'): never
    {
        throw new HttpException(404, $message);
    }
}
