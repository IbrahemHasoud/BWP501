<?php
$adminTitle = 'إضافة فعالية';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
require_admin();
$error = '';
$event = ['title'=>'', 'description'=>'', 'category'=>'ثقافة', 'location'=>'', 'event_date'=>'', 'image'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $event = [
        'title' => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'location' => trim($_POST['location'] ?? ''),
        'event_date' => trim($_POST['event_date'] ?? ''),
        'image' => trim($_POST['image'] ?? ''),
    ];
    try {
        $uploaded = saveUploadedImage('image_file');
        if ($uploaded) {
            $event['image'] = $uploaded;
        }
        if ($event['image'] === '') {
            $event['image'] = 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80';
        }
        if ($event['title'] === '' || $event['description'] === '' || $event['category'] === '' || $event['location'] === '' || $event['event_date'] === '') {
            throw new RuntimeException('جميع الحقول الأساسية مطلوبة.');
        }
        $stmt = $pdo->prepare('INSERT INTO events (title, description, category, location, event_date, image) VALUES (:title, :description, :category, :location, :event_date, :image)');
        $stmt->execute($event);
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
require_once __DIR__ . '/_admin_header.php';
?>
<h1 class="section-title">إضافة فعالية جديدة</h1>
<?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
<?php include __DIR__ . '/event_form.php'; ?>
<?php require_once __DIR__ . '/_admin_footer.php'; ?>
