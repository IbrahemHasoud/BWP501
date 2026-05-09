<?php
$adminTitle = 'تعديل فعالية';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_admin();
$error = '';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM events WHERE id = :id');
$stmt->execute([':id' => $id]);
$event = $stmt->fetch();
if (!$event) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $updated = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'event_date' => trim($_POST['event_date'] ?? ''),
        'image' => trim($_POST['image'] ?? ''),
        'id' => $id,
    ];
    try {
        $uploaded = saveUploadedImage('image_file');
        if ($uploaded) {
            $updated['image'] = $uploaded;
        }
        if ($updated['image'] === '') {
            $updated['image'] = $event['image'];
        }
        if ($updated['title'] === '' || $updated['description'] === '' || $updated['category'] === '' || $updated['location'] === '' || $updated['event_date'] === '') {
            throw new RuntimeException('جميع الحقول الأساسية مطلوبة.');
        }
        $stmt = $pdo->prepare('UPDATE events SET title=:title, description=:description, category=:category, location=:location, event_date=:event_date, image=:image WHERE id=:id');
        $stmt->execute($updated);
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $event = array_merge($event, $updated);
    }
}
require_once __DIR__ . '/_admin_header.php';
?>
<h1 class="section-title">تعديل فعالية</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
<?php include __DIR__ . '/event_form.php'; ?>
<?php require_once __DIR__ . '/_admin_footer.php'; ?>
