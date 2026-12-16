<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Db;
use App\Core\Meta;
use App\Core\Request;
use App\Core\Response;

/** Contact-form messages inbox. */
final class MessagesController extends AdminController
{
    private const PER_PAGE = 20;
    private const STATUSES = ['new' => 'جدید', 'read' => 'خوانده‌شده', 'archived' => 'بایگانی'];

    public function index(Request $request): Response
    {
        $this->requireLogin($request);
        $page = max(1, (int) ($request->query('page') ?? 1));
        $status = (string) ($request->query('status') ?? '');

        $where = ['1=1'];
        $params = [];
        if ($status !== '' && isset(self::STATUSES[$status])) {
            $where[] = 'status = :st';
            $params['st'] = $status;
        }
        $whereSql = implode(' AND ', $where);

        $total = (int) Db::scalar('SELECT COUNT(*) FROM contact_messages WHERE ' . $whereSql, $params);
        $rows = Db::all(
            'SELECT * FROM contact_messages WHERE ' . $whereSql . ' ORDER BY id DESC LIMIT '
            . self::PER_PAGE . ' OFFSET ' . (($page - 1) * self::PER_PAGE),
            $params
        );

        $body = $this->view('admin/messages/index', [
            'meta' => Meta::bare('پیام‌های تماس'),
            'rows' => $rows,
            'page' => $page,
            'pages' => (int) ceil($total / self::PER_PAGE),
            'total' => $total,
            'status' => $status,
            'statuses' => self::STATUSES,
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
        ], 'layouts/admin');

        return Response::html($body);
    }

    public function show(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        $id = (int) ($params['id'] ?? 0);
        $row = Db::one('SELECT * FROM contact_messages WHERE id = :id', ['id' => $id]);
        if ($row === null) {
            $this->notFound();
        }
        if ($row['status'] === 'new') {
            Db::update('contact_messages', $id, ['status' => 'read', 'updated_at' => date('Y-m-d H:i:s')]);
            $row['status'] = 'read';
        }

        $body = $this->view('admin/messages/show', [
            'meta' => Meta::bare('پیام'),
            'row' => $row,
            'statuses' => self::STATUSES,
            'counts' => $this->navCounts(),
            'user' => Auth::user(),
            'flashSuccess' => flash('success'),
            'flashError' => flash('error'),
        ], 'layouts/admin');

        return Response::html($body);
    }

    public function update(Request $request, array $params): Response
    {
        $this->requireLogin($request);
        Csrf::check($request);
        $id = (int) ($params['id'] ?? 0);
        $row = Db::one('SELECT * FROM contact_messages WHERE id = :id', ['id' => $id]);
        if ($row === null) {
            $this->notFound();
        }

        $status = $request->str('status');
        if (!isset(self::STATUSES[$status])) {
            return $this->adminRedirect(url('admin/messages/' . $id), 'error', 'وضعیت نامعتبر است.');
        }
        Db::update('contact_messages', $id, ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);

        return $this->adminRedirect(url('admin/messages/' . $id), 'success', 'وضعیت پیام به‌روزرسانی شد.');
    }
}
