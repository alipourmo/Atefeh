<?php
/** Admin dashboard overview. */

use App\Core\Db;

$tile = static function (string $num, string $label, string $href): string {
    return '<a class="stat-tile" href="' . e($href) . '">'
        . '<span class="num">' . e($num) . '</span>'
        . '<span class="lbl">' . e($label) . '</span></a>';
};

try {
    $counts = [
        'news' => (int) Db::scalar("SELECT COUNT(*) FROM news WHERE status = 'published'"),
        'events' => (int) Db::scalar("SELECT COUNT(*) FROM events WHERE status = 'published'"),
        'articles' => (int) Db::scalar("SELECT COUNT(*) FROM articles WHERE status = 'published'"),
        'products' => (int) Db::scalar("SELECT COUNT(*) FROM products WHERE status = 'published'"),
        'businesses' => (int) Db::scalar("SELECT COUNT(*) FROM businesses WHERE status = 'published'"),
        'gallery' => (int) Db::scalar("SELECT COUNT(*) FROM gallery_items WHERE status = 'published'"),
        'services' => (int) Db::scalar('SELECT COUNT(*) FROM services'),
        'drafts' => (int) Db::scalar("SELECT (SELECT COUNT(*) FROM news WHERE status='draft') + (SELECT COUNT(*) FROM articles WHERE status='draft') + (SELECT COUNT(*) FROM products WHERE status='draft') + (SELECT COUNT(*) FROM events WHERE status='draft')"),
        'memberships' => (int) Db::scalar('SELECT COUNT(*) FROM membership_applications'),
        'newMemberships' => (int) Db::scalar("SELECT COUNT(*) FROM membership_applications WHERE status = 'new'"),
        'messages' => (int) Db::scalar('SELECT COUNT(*) FROM contact_messages'),
        'newMessages' => (int) Db::scalar("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'"),
    ];
    $recentMemberships = Db::all('SELECT full_name, member_type, status, created_at FROM membership_applications ORDER BY id DESC LIMIT 5');
    $recentMessages = Db::all('SELECT name, subject, status, created_at FROM contact_messages ORDER BY id DESC LIMIT 5');
    $recentContent = array_merge(
        array_map(static fn (array $r): array => $r + ['type' => 'خبر', 'href' => url('admin/news/' . $r['id'] . '/edit')],
            Db::all('SELECT id, title, updated_at FROM news ORDER BY updated_at DESC LIMIT 4')),
        array_map(static fn (array $r): array => $r + ['type' => 'مقاله', 'href' => url('admin/articles/' . $r['id'] . '/edit')],
            Db::all('SELECT id, title, updated_at FROM articles ORDER BY updated_at DESC LIMIT 4')),
        array_map(static fn (array $r): array => $r + ['type' => 'محصول', 'href' => url('admin/products/' . $r['id'] . '/edit')],
            Db::all('SELECT id, title, updated_at FROM products ORDER BY updated_at DESC LIMIT 4'))
    );
    usort($recentContent, static fn (array $a, array $b): int => strcmp((string) $b['updated_at'], (string) $a['updated_at']));
    $recentContent = array_slice($recentContent, 0, 6);
} catch (\Throwable $e) {
    $counts = [];
    $recentMemberships = $recentMessages = $recentContent = [];
}
?>
<div class="stat-tiles">
    <?= $tile(fa_num((string) ($counts['news'] ?? 0)), 'خبر منتشرشده', url('admin/news')) ?>
    <?= $tile(fa_num((string) ($counts['articles'] ?? 0)), 'مقاله منتشرشده', url('admin/articles')) ?>
    <?= $tile(fa_num((string) ($counts['products'] ?? 0)), 'محصول منتشرشده', url('admin/products')) ?>
    <?= $tile(fa_num((string) ($counts['gallery'] ?? 0)), 'رسانه گالری', url('admin/gallery')) ?>
    <?= $tile(fa_num((string) ($counts['newMemberships'] ?? 0)), 'درخواست عضویت جدید', url('admin/memberships')) ?>
    <?= $tile(fa_num((string) ($counts['newMessages'] ?? 0)), 'پیام جدید', url('admin/messages')) ?>
</div>

<div class="grid" style="grid-template-columns:1fr 1fr;gap:var(--sp-6)">
    <div class="panel">
        <h2>آخرین درخواست‌های عضویت</h2>
        <?php if ($recentMemberships === []): ?>
            <p class="text-muted" style="font-size:var(--fs-sm)">هنوز درخواستی ثبت نشده است.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>نام</th><th>نوع</th><th>وضعیت</th><th>تاریخ</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentMemberships as $m): ?>
                        <tr>
                            <td><a href="<?= e(url('admin/memberships/' . $m['id'])) ?>"><?= e((string) $m['full_name']) ?></a></td>
                            <td><?= e((string) $m['member_type']) ?></td>
                            <td><span class="chip chip-<?= e((string) $m['status']) ?>"><?= e((string) $m['status']) ?></span></td>
                            <td><?= e(to_fa_date((string) $m['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="panel">
        <h2>آخرین پیام‌های تماس</h2>
        <?php if ($recentMessages === []): ?>
            <p class="text-muted" style="font-size:var(--fs-sm)">هنوز پیامی ثبت نشده است.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>فرستنده</th><th>موضوع</th><th>تاریخ</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentMessages as $m): ?>
                        <tr>
                            <td><a href="<?= e(url('admin/messages/' . $m['id'])) ?>"><?= e((string) $m['name']) ?></a></td>
                            <td><?= e((string) $m['subject']) ?></td>
                            <td><?= e(to_fa_date((string) $m['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="panel">
    <h2>آخرین محتواهای ویرایش‌شده</h2>
    <?php if ($recentContent === []): ?>
        <p class="text-muted" style="font-size:var(--fs-sm)">هنوز محتوایی ثبت نشده است؛ از منوی کناری شروع کنید.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>عنوان</th><th>نوع</th><th>آخرین ویرایش</th></tr></thead>
                <tbody>
                <?php foreach ($recentContent as $c): ?>
                    <tr>
                        <td class="title-cell"><a href="<?= e($c['href']) ?>"><?= e((string) $c['title']) ?></a></td>
                        <td><span class="badge badge-outline"><?= e((string) $c['type']) ?></span></td>
                        <td><?= e(to_fa_date((string) $c['updated_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if (($counts['drafts'] ?? 0) > 0): ?>
    <div class="alert alert-info">
        <strong><?= e(fa_num((string) $counts['drafts'])) ?> پیش‌نویس</strong> منتظر انتشار است؛
        از صفحه مربوطه وضعیت را به «منتشرشده» تغییر دهید.
    </div>
<?php endif; ?>
