<?php
$adminTitle = 'حذف فعالية';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_admin();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM events WHERE id = :id');
$stmt->execute([':id' => $id]);
$event = $stmt->fetch();
if (!$event) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $delete = $pdo->prepare('DELETE FROM events WHERE id = :id');
    $delete->execute([':id' => $id]);
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}
require_once __DIR__ . '/_admin_header.php';
?>
<h1 class="section-title">حذف فعالية</h1>
<div class="card p-4 shadow-sm">
    <p class="lead">هل أنت متأكد من حذف الفعالية التالية؟</p>
    <div class="d-flex align-items-center gap-3 mb-3">
        <img src="<?= h(image_url($event['image'])) ?>" style="width:140px;height:90px;object-fit:cover;border-radius:14px" alt="<?= h($event['title']) ?>">
        <div>
            <h4><?= h($event['title']) ?></h4>
            <p class="text-muted mb-0"><?= h($event['event_date']) ?> - <?= h($event['location']) ?></p>
        </div>
    </div>
    <form method="post" class="d-flex gap-2">
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= h($event['id']) ?>">
        <button class="btn btn-danger" type="submit">تأكيد الحذف</button>
        <a href="<?= url('admin/dashboard.php') ?>" class="btn btn-outline-secondary">إلغاء</a>
    </form>
</div>
<?php require_once __DIR__ . '/_admin_footer.php'; ?>
