<?php
$pageTitle = 'الفعاليات - دليل فعاليات الجامعة الافتراضية';
require_once __DIR__ . '/partials/header.php';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$date = trim($_GET['date'] ?? '');
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(title LIKE :search OR description LIKE :search OR location LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}
if ($category !== '') {
    $where[] = 'category = :category';
    $params[':category'] = $category;
}
if ($date !== '') {
    $where[] = 'event_date = :event_date';
    $params[':event_date'] = $date;
}
$sql = 'SELECT * FROM events';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY event_date ASC, id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$events = $stmt->fetchAll();
?>
<section class="py-5">
    <div class="container">
        <h1 class="section-title" data-i18n="nav_events">الفعاليات</h1>
        <form class="toolbar mb-4" method="get">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" data-i18n="search">بحث</label>
                    <input type="search" name="search" value="<?= h($search) ?>" class="form-control" placeholder="عنوان، مكان، وصف...">
                </div>
                <div class="col-md-3">
                    <label class="form-label" data-i18n="all_categories">كل التصنيفات</label>
                    <select name="category" class="form-select">
                        <option value="" data-i18n="all_categories">كل التصنيفات</option>
                        <?php foreach (categories() as $cat): ?>
                            <option value="<?= h($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= h($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">التاريخ</label>
                    <input type="date" name="date" value="<?= h($date) ?>" class="form-control">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-primary flex-fill" type="submit" data-i18n="filter">فلترة</button>
                    <a class="btn btn-outline-secondary" href="<?= url('events.php') ?>" data-i18n="reset">إعادة ضبط</a>
                </div>
            </div>
        </form>
        <?php if (!$events): ?>
            <div class="alert alert-info" data-i18n="no_events">لا توجد فعاليات مطابقة.</div>
        <?php endif; ?>
        <div class="row g-4">
            <?php foreach ($events as $event): ?>
            <div class="col-md-6 col-lg-4"><?php include __DIR__ . '/partials/event-card.php'; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
