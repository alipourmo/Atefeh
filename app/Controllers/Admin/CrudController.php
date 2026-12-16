<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\CrudConfig;
use App\Core\Csrf;
use App\Core\Db;
use App\Core\HtmlSanitizer;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Response;
use App\Core\Slug;
use App\Core\Upload;
use App\Core\Validator;

/**
 * Generic, configuration-driven CRUD for all content entities.
 * Editors and admins can create/edit/delete/publish content without code.
 */
final class CrudController extends AdminController
{
    private const PER_PAGE = 20;

    // ------------------------------------------------------------------
    public function index(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        $entity = (string) ($params['entity'] ?? '');
        $config = CrudConfig::get($entity);
        if ($config === null) {
            $this->notFound();
        }

        $page = max(1, (int) ($request->query('page') ?? 1));
        $q = trim((string) $request->query('q', ''));
        $filterField = (string) ($request->query('f') ?? '');
        $filterValue = (string) ($request->query('v') ?? '');

        $where = ['1=1'];
        $queryParams = [];

        if ($q !== '' && !empty($config['search'])) {
            $likes = [];
            foreach ($config['search'] as $col) {
                $likes[] = $col . ' LIKE :q';
            }
            $where[] = '(' . implode(' OR ', $likes) . ')';
            $queryParams['q'] = '%' . $q . '%';
        }
        if ($filterField !== '' && isset($config['fields'][$filterField]) && $filterValue !== '') {
            $where[] = $filterField . ' = :fv';
            $queryParams['fv'] = $filterValue;
        }

        $whereSql = implode(' AND ', $where);
        $total = (int) Db::scalar(sprintf('SELECT COUNT(*) FROM %s WHERE %s', $config['table'], $whereSql), $queryParams);
        $rows = Db::all(
            sprintf(
                'SELECT * FROM %s WHERE %s ORDER BY %s LIMIT %d OFFSET %d',
                $config['table'],
                $whereSql,
                $config['order'] ?? 'id DESC',
                self::PER_PAGE,
                ($page - 1) * self::PER_PAGE
            ),
            $queryParams
        );

        return Response::html($this->adminView('admin/crud/index', [
            'meta' => Meta::bare($config['label']),
            'entity' => $entity,
            'config' => $config,
            'rows' => $rows,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'total' => $total,
            'q' => $q,
            'filterField' => $filterField,
            'filterValue' => $filterValue,
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
        ]));
    }

    // ------------------------------------------------------------------
    public function create(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        $entity = (string) ($params['entity'] ?? '');
        $config = $this->configOrFail($entity);

        return $this->formResponse($config, $entity, [], null, [], flash('error'));
    }

    public function store(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        Csrf::check($request);
        $entity = (string) ($params['entity'] ?? '');
        $config = $this->configOrFail($entity);

        [$data, $errors, $uploads] = $this->buildData($request, $config, null);
        if ($errors !== []) {
            flash('error', implode(' ', $errors));
            return $this->formResponse($config, $entity, $data, null, [], implode(' ', $errors), 422);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = $data['created_at'];
        if (isset($config['status']) && !isset($data['status'])) {
            $data['status'] = 'draft';
        }

        $id = Db::insert($config['table'], $data);
        $this->recordMedia($uploads);

        return $this->adminRedirect(url('admin/' . $entity), 'success', $config['singular'] . ' با موفقیت ایجاد شد.');
    }

    public function edit(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        $entity = (string) ($params['entity'] ?? '');
        $config = $this->configOrFail($entity);
        $row = $this->rowOrFail($config, (int) ($params['id'] ?? 0));

        return $this->formResponse($config, $entity, $row, (int) $row['id'], [], flash('error'));
    }

    public function update(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        Csrf::check($request);
        $entity = (string) ($params['entity'] ?? '');
        $config = $this->configOrFail($entity);
        $id = (int) ($params['id'] ?? 0);
        $row = $this->rowOrFail($config, $id);

        [$data, $errors, $uploads] = $this->buildData($request, $config, $row);
        if ($errors !== []) {
            return $this->formResponse($config, $entity, $data + $row, $id, [], implode(' ', $errors), 422);
        }

        $data['updated_at'] = date('Y-m-d H:i:s');
        Db::update($config['table'], $id, $data);
        $this->recordMedia($uploads);

        return $this->adminRedirect(url('admin/' . $entity), 'success', $config['singular'] . ' ویرایش شد.');
    }

    public function delete(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        Csrf::check($request);
        $entity = (string) ($params['entity'] ?? '');
        $config = $this->configOrFail($entity);
        $id = (int) ($params['id'] ?? 0);
        $row = $this->rowOrFail($config, $id);

        // Best-effort cleanup of uploaded files owned by this row
        $this->cleanupFiles($config, $row);

        Db::delete($config['table'], $id);
        return $this->adminRedirect(url('admin/' . $entity), 'success', $config['singular'] . ' حذف شد.');
    }

    public function toggle(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        Csrf::check($request);
        $entity = (string) ($params['entity'] ?? '');
        $config = $this->configOrFail($entity);
        $id = (int) ($params['id'] ?? 0);
        $row = $this->rowOrFail($config, $id);

        $new = ($row['status'] ?? 'draft') === 'published' ? 'draft' : 'published';
        Db::update($config['table'], $id, ['status' => $new, 'updated_at' => date('Y-m-d H:i:s')]);

        return $this->adminRedirect(
            url('admin/' . $entity) . '?' . http_build_query(array_filter(['q' => $request->query('q'), 'page' => $request->query('page')])),
            'success',
            $new === 'published' ? 'منتشر شد ✓' : 'به پیش‌نویس منتقل شد.'
        );
    }

    // ------------------------------------------------------------------
    // Internals
    // ------------------------------------------------------------------

    /** @return array<string,mixed> */
    private function configOrFail(string $entity): array
    {
        $config = CrudConfig::get($entity);
        if ($config === null) {
            $this->notFound();
        }
        return $config;
    }

    /** @return array<string,mixed> */
    private function rowOrFail(array $config, int $id): array
    {
        $row = Db::one(sprintf('SELECT * FROM %s WHERE id = :id', $config['table']), ['id' => $id]);
        if ($row === null) {
            $this->notFound();
        }
        return $row;
    }

    /**
     * @param array<string,mixed> $config
     * @param array<string,mixed> $row existing row (edit) or [] (create)
     * @return array{0:array<string,mixed>,1:list<string>,2:list<array<string,string>>}
     */
    private function buildData(Request $request, array $config, ?array $row): array
    {
        $fields = $config['fields'];
        if (!empty($config['seo'])) {
            $fields = $fields + CrudConfig::seoFields();
        }

        $data = [];
        $errors = [];
        $uploads = [];

        $v = new Validator($request->post);

        // --- plain text-ish fields
        foreach ($fields as $name => $field) {
            $type = $field['type'] ?? 'text';
            if (in_array($type, ['note'], true)) {
                continue;
            }

            $raw = $request->post[$name] ?? null;
            if (is_string($raw)) {
                $raw = trim($raw);
            }

            // required check
            $isEmpty = $raw === null || $raw === '' || $raw === [];
            if (!empty($field['required']) && $isEmpty && $type !== 'checkbox') {
                $errors[] = '«' . ($field['label'] ?? $name) . '» الزامی است.';
                continue;
            }
            if ($isEmpty) {
                if (in_array($type, ['relation', 'number', 'date', 'datetime'], true)) {
                    $data[$name] = null;
                    continue;
                }
                if ($type === 'checkbox') {
                    $data[$name] = 0;
                    continue;
                }
                if (!in_array($type, ['image', 'images'], true)) {
                    continue;
                }
                // image/images fall through: their case handles uploads, URL
                // input and preservation of the existing value.
            }

            switch ($type) {
                case 'text':
                case 'slug':
                    $max = (int) ($field['max'] ?? 255);
                    if (mb_strlen((string) $raw) > $max) {
                        $errors[] = '«' . $field['label'] . '» حداکثر ' . fa_num($max) . ' کاراکتر است.';
                    }
                    $data[$name] = (string) $raw;
                    break;

                case 'textarea':
                    $max = (int) ($field['max'] ?? 4000);
                    if (mb_strlen((string) $raw) > $max) {
                        $errors[] = '«' . $field['label'] . '» حداکثر ' . fa_num($max) . ' کاراکتر است.';
                    }
                    $data[$name] = (string) $raw;
                    break;

                case 'rich':
                    $data[$name] = HtmlSanitizer::clean((string) $raw);
                    break;

                case 'json':
                    $decoded = json_decode((string) $raw, true);
                    if (!is_array($decoded)) {
                        $errors[] = '«' . $field['label'] . '» باید JSON معتبر باشد.';
                    } else {
                        $data[$name] = json_encode($decoded, JSON_UNESCAPED_UNICODE);
                    }
                    break;

                case 'number':
                    if (!is_numeric($raw)) {
                        $errors[] = '«' . $field['label'] . '» باید عددی باشد.';
                        break;
                    }
                    $data[$name] = $field['type'] === 'number' && str_contains((string) $raw, '.') ? (float) $raw : (int) $raw;
                    break;

                case 'date':
                    if (strtotime((string) $raw) === false) {
                        $errors[] = 'تاریخ «' . $field['label'] . '» معتبر نیست.';
                        break;
                    }
                    $data[$name] = date('Y-m-d', strtotime((string) $raw));
                    break;

                case 'datetime':
                    // value from <input type="datetime-local">: 2026-12-15T14:30
                    $ts = strtotime(str_replace('T', ' ', (string) $raw));
                    if ($ts === false) {
                        $errors[] = 'تاریخ «' . $field['label'] . '» معتبر نیست.';
                        break;
                    }
                    $data[$name] = date('Y-m-d H:i:s', $ts);
                    break;

                case 'select':
                case 'relation':
                    $allowed = array_map(static fn (array $o): string => (string) $o[0], $field['options'] ?? []);
                    $stringValue = (string) $raw;
                    if ($allowed !== [] && !in_array($stringValue, $allowed, true)) {
                        $errors[] = 'مقدار «' . $field['label'] . '» نامعتبر است.';
                        break;
                    }
                    $data[$name] = $type === 'relation' ? (int) $raw : $stringValue;
                    break;

                case 'checkbox':
                    $data[$name] = !empty($request->post[$name]) ? 1 : 0;
                    break;

                case 'image':
                    try {
                        $file = $request->file($name);
                        $existing = $row[$name] ?? null;
                        if ($file !== null && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                            $stored = Upload::store($file, $config['table']);
                            if ($stored !== null) {
                                if (is_string($existing) && $existing !== '' && str_starts_with($existing, 'uploads/')) {
                                    Upload::delete($existing);
                                }
                                $data[$name] = $stored['path'];
                                $uploads[] = $stored + ['alt' => (string) ($field['label'] ?? '')];
                            } elseif (is_string($existing) && $existing !== '') {
                                $data[$name] = $existing;
                            }
                        } elseif (!empty($field['allow_url']) && is_string($raw) && $raw !== '' && preg_match('#^https?://#', $raw)) {
                            $data[$name] = $raw;
                        } elseif (!empty($field['allow_url']) && is_string($raw) && $raw !== '') {
                            $data[$name] = $raw;
                        } elseif (is_string($existing)) {
                            $data[$name] = $existing;
                        }
                    } catch (\RuntimeException $e) {
                        $errors[] = $e->getMessage();
                    }
                    break;

                case 'images':
                    // multi-upload: keep existing JSON, append new files
                    $existingList = json_decode((string) ($row[$name] ?? '[]'), true) ?: [];
                    $remove = (array) ($request->post[$name . '_remove'] ?? []);
                    $existingList = array_values(array_filter($existingList, static fn (string $p): bool => !in_array($p, $remove, true)));
                    $files = $request->files[$name] ?? null;
                    if (is_array($files) && isset($files['name']) && is_array($files['name'])) {
                        $count = count($files['name']);
                        for ($i = 0; $i < $count; $i++) {
                            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                                continue;
                            }
                            $one = [
                                'name' => $files['name'][$i],
                                'type' => $files['type'][$i],
                                'tmp_name' => $files['tmp_name'][$i],
                                'error' => $files['error'][$i],
                                'size' => $files['size'][$i],
                            ];
                            $stored = Upload::store($one, $config['table']);
                            if ($stored !== null) {
                                $existingList[] = $stored['path'];
                                $uploads[] = $stored + ['alt' => (string) ($field['label'] ?? '')];
                            }
                        }
                    }
                    $data[$name] = json_encode($existingList, JSON_UNESCAPED_UNICODE);
                    break;
            }
        }

        // --- status
        if (!empty($config['status'])) {
            $status = $request->str('status', 'draft');
            $data['status'] = in_array($status, ['published', 'draft'], true) ? $status : 'draft';
        }

        // --- featured flag
        if (!empty($config['featured']) && !isset($data['featured'])) {
            $data['featured'] = !empty($request->post['featured']) ? 1 : 0;
        }

        // --- slug handling
        if (!empty($config['slug'])) {
            $slugRaw = trim((string) ($request->post['slug'] ?? ''));
            if ($slugRaw === '') {
                $title = (string) ($data['title'] ?? ($row['title'] ?? 'item'));
                $slugRaw = Slug::make($title);
            } else {
                $slugRaw = Slug::make($slugRaw);
            }
            $data['slug'] = Slug::unique($slugRaw, $config['table'], 'slug', $row !== null ? (int) $row['id'] : null);
        }

        return [$data, $errors, $uploads];
    }

    /**
     * @param array<string,mixed> $config
     */
    private function formResponse(
        array $config,
        string $entity,
        array $data,
        ?int $id,
        array $extra,
        ?string $error,
        int $status = 200
    ): Response {
        $body = $this->view('admin/crud/form', [
            'meta' => Meta::bare(($id !== null ? 'ویرایش ' : 'ایجاد ') . $config['singular']),
            'entity' => $entity,
            'config' => $config,
            'data' => $data,
            'id' => $id,
            'error' => $error,
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
        ], 'layouts/admin');

        return Response::html($body, $status);
    }

    /** @param list<array<string,string>> $uploads */
    private function recordMedia(array $uploads): void
    {
        foreach ($uploads as $u) {
            try {
                Db::insert('media', [
                    'file_path' => $u['path'],
                    'file_name' => basename($u['path']),
                    'mime' => null,
                    'size_bytes' => null,
                    'alt_text' => $u['alt'] ?? '',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            } catch (\Throwable) {
                // non-critical
            }
        }
    }

    /** @param array<string,mixed> $config @param array<string,mixed> $row */
    private function cleanupFiles(array $config, array $row): void
    {
        foreach ($config['fields'] as $name => $field) {
            $type = $field['type'] ?? '';
            if ($type === 'image') {
                $path = $row[$name] ?? null;
                if (is_string($path)) {
                    if (str_starts_with($path, 'uploads/')) {
                        Upload::delete($path);
                    } elseif (preg_match('#^https?://#', $path) === 0 && $path !== '') {
                        // relative non-upload path — ignore (could be external URL)
                    }
                }
            } elseif ($type === 'images') {
                foreach (json_decode((string) ($row[$name] ?? '[]'), true) ?: [] as $path) {
                    if (is_string($path) && str_starts_with($path, 'uploads/')) {
                        Upload::delete($path);
                    }
                }
            }
        }
    }
}
