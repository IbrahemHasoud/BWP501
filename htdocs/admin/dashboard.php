<?php
$adminTitle = 'لوحة التحكم - الفعاليات';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_admin();
$events = $pdo->query('SELECT * FROM events ORDER BY event_date DESC, id DESC')->fetchAll();
require_once __DIR__ . '/_admin_header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h1 class="section-title mb-1">لوحة التحكم</h1>
        <p class="text-muted mb-0">إدارة الفعاليات: عرض، إضافة، تعديل، حذف.</p>
    </div>
    <a href="<?= url('admin/add_event.php') ?>" class="btn btn-primary">إضافة فعالية جديدة</a>
</div>
<div class="card p-3 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>صورة</th><th>العنوان</th><th>التصنيف</th><th>التاريخ</th><th>المكان</th><th>إجراءات</th></tr>
            </thead>
            <tbody>
            <?php foreach ($events as $event): ?>
                <tr>
                    <td><img src="<?= h(image_url($event['image'])) ?>" alt="<?= h($event['title']) ?>"></td>
                    <td><?= h($event['title']) ?></td>
                    <td><span class="badge <?= category_badge_class($event['category']) ?>"><?= h($event['category']) ?></span></td>
                    <td><?= h($event['event_date']) ?></td>
                    <td><?= h($event['location']) ?></td>
                    <td>
                        <a class="btn btn-sm btn-outline-primary" href="<?= url('admin/edit_event.php?id=' . $event['id']) ?>">تعديل</a>
                        <a class="btn btn-sm btn-outline-danger" href="<?= url('admin/delete_event.php?id=' . $event['id']) ?>">حذف</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/_admin_footer.php'; ?>
