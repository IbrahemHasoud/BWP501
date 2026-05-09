<?php
$pageTitle = 'الرئيسية - دليل فعاليات الجامعة الافتراضية';
require_once __DIR__ . '/partials/header.php';

$featured = $pdo->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3")->fetchAll();
if (!$featured) {
    $featured = $pdo->query("SELECT * FROM events ORDER BY event_date DESC LIMIT 3")->fetchAll();
}
$latest = $pdo->query("SELECT * FROM events ORDER BY event_date DESC, id DESC LIMIT 6")->fetchAll();
$cats = categories();
?>
<section class="hero py-5">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <span class="badge text-bg-warning mb-3" data-i18n="hero_badge">مشروع BWP501</span>
                <h1 class="display-5 hero-title" data-i18n="hero_title">اكتشف فعاليات الجامعة الافتراضية بسهولة</h1>
                <p class="lead text-muted" data-i18n="hero_desc">موقع يعرض أحدث الفعاليات، يتيح البحث والفلترة، ويحتوي على لوحة تحكم لإدارة الفعاليات بالصور والتصنيفات.</p>
                <div class="d-flex gap-2 flex-wrap mt-4">
                    <a href="<?= url('events.php') ?>" class="btn btn-primary btn-lg" data-i18n="hero_cta">استعرض الفعاليات</a>
                    <a href="<?= url('admin/login.php') ?>" class="btn btn-outline-primary btn-lg" data-i18n="hero_admin">دخول المشرف</a>
                </div>
            </div>
            <div class="col-lg-6">
                <?php if ($featured): ?>
                <div id="featuredCarousel" class="carousel slide hero-card" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($featured as $i => $event): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <img src="<?= h(image_url($event['image'])) ?>" class="d-block w-100" alt="<?= h($event['title']) ?>">
                            <div class="carousel-caption text-start bg-dark bg-opacity-50 rounded-4 p-3">
                                <span class="badge <?= category_badge_class($event['category']) ?>"><?= h($event['category']) ?></span>
                                <h5 class="mt-2"><?= h($event['title']) ?></h5>
                                <p class="mb-0"><?= h($event['event_date']) ?> - <?= h($event['location']) ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                    <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="section-title" data-i18n="featured">فعاليات بارزة هذا الأسبوع</h2>
        <div class="row g-4">
            <?php foreach ($featured as $event): ?>
                <div class="col-md-4"><?php include __DIR__ . '/partials/event-card.php'; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <h2 class="section-title" data-i18n="categories">تصنيفات سريعة</h2>
        <div class="row g-3">
            <?php foreach ($cats as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a class="card category-card text-decoration-none p-3 h-100" href="<?= url('events.php?category=' . urlencode($cat)) ?>">
                    <div class="fs-2 mb-2"><?= $cat === 'ثقافة' ? '📚' : ($cat === 'رياضة' ? '🏆' : ($cat === 'موسيقى' ? '🎵' : ($cat === 'عائلي' ? '👨‍👩‍👧' : ($cat === 'تقني' ? '💻' : '🎓')))) ?></div>
                    <strong><?= h($cat) ?></strong>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3">
            <h2 class="section-title mb-0" data-i18n="latest">أحدث الفعاليات</h2>
            <input id="liveEventFilter" class="form-control w-auto" type="search" placeholder="بحث سريع...">
        </div>
        <div class="row g-4">
            <?php foreach ($latest as $event): ?>
                <div class="col-md-6 col-lg-4 event-card-wrapper" data-search="<?= h($event['title'] . ' ' . $event['category'] . ' ' . $event['location']) ?>">
                    <?php include __DIR__ . '/partials/event-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="py-5 bg-body-tertiary">
    <div class="container">
        <h2 class="section-title" data-i18n="team">فريق العمل</h2>
        <div class="row g-4">
            <?php foreach (team_members() as $member): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card team-card p-4 h-100 text-center">
                    <img class="mx-auto" src="https://ui-avatars.com/api/?name=<?= urlencode($member['name']) ?>&background=0F4C81&color=fff&size=160" alt="<?= h($member['name']) ?>">
                    <h5 class="mt-3 mb-1"><?= h($member['name']) ?></h5>
                    <p class="text-muted mb-1"><?= h($member['handle']) ?></p>
                    <span class="badge text-bg-primary">ID: <?= h($member['id']) ?> - <?= h($member['group']) ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
