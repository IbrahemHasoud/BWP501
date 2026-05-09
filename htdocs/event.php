<?php
$pageTitle = 'تفاصيل الفعالية - دليل فعاليات الجامعة الافتراضية';
require_once __DIR__ . '/partials/header.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM events WHERE id = :id');
$stmt->execute([':id' => $id]);
$event = $stmt->fetch();
if (!$event) {
    echo '<div class="container py-5"><div class="alert alert-danger">الفعالية غير موجودة.</div></div>';
    require_once __DIR__ . '/partials/footer.php';
    exit;
}
$pageTitle = $event['title'];
$relatedStmt = $pdo->prepare('SELECT * FROM events WHERE category = :category AND id <> :id ORDER BY event_date ASC LIMIT 3');
$relatedStmt->execute([':category' => $event['category'], ':id' => $event['id']]);
$related = $relatedStmt->fetchAll();
$start = date('Ymd', strtotime($event['event_date']));
$calendarUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' . urlencode($event['title']) . '&dates=' . $start . '/' . $start . '&details=' . urlencode(short_text($event['description'], 240)) . '&location=' . urlencode($event['location']);
$gallery = [
    'https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=900&q=80',
    'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=900&q=80'
];
?>
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= url('index.php') ?>" data-i18n="nav_home">الرئيسية</a></li>
                <li class="breadcrumb-item"><a href="<?= url('events.php') ?>" data-i18n="nav_events">الفعاليات</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= h($event['title']) ?></li>
            </ol>
        </nav>
        <div class="row g-4 align-items-start">
            <div class="col-lg-7">
                <img src="<?= h(image_url($event['image'])) ?>" class="w-100 detail-img shadow-sm" alt="<?= h($event['title']) ?>">
            </div>
            <div class="col-lg-5">
                <span class="badge <?= category_badge_class($event['category']) ?> mb-3"><?= h($event['category']) ?></span>
                <h1 class="section-title"><?= h($event['title']) ?></h1>
                <p class="lead text-muted"><?= nl2br(h($event['description'])) ?></p>
                <ul class="list-group list-group-flush mb-4">
                    <li class="list-group-item bg-transparent">📅 <?= h($event['event_date']) ?></li>
                    <li class="list-group-item bg-transparent">📍 <?= h($event['location']) ?></li>
                </ul>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= h($calendarUrl) ?>" target="_blank" class="btn btn-success" data-i18n="calendar">أضف للتقويم</a>
                    <button class="btn btn-outline-primary" type="button" data-share data-i18n="share">شارك</button>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <h2 class="section-title">صور إضافية</h2>
            <div class="row g-3">
                <?php foreach ($gallery as $img): ?>
                <div class="col-md-4"><img src="<?= h($img) ?>" class="w-100 gallery-img" alt="gallery"></div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mt-5">
            <h2 class="section-title" data-i18n="related">فعاليات ذات صلة</h2>
            <div class="row g-4">
                <?php foreach ($related as $event): ?>
                <div class="col-md-4"><?php include __DIR__ . '/partials/event-card.php'; ?></div>
                <?php endforeach; ?>
                <?php if (!$related): ?><p class="text-muted">لا توجد فعاليات ذات صلة حالياً.</p><?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
