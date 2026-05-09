<?php
$pageTitle = 'عن الدليل - دليل فعاليات الجامعة الافتراضية';
require_once __DIR__ . '/partials/header.php';
?>
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h1 class="section-title" data-i18n="nav_about">عن الدليل</h1>
                <p class="lead text-muted">يهدف دليل فعاليات الجامعة الافتراضية إلى جمع الفعاليات الطلابية والأكاديمية في مكان واحد، بحيث يستطيع الطالب معرفة التفاصيل، البحث حسب التصنيف أو التاريخ، ومشاركة الفعالية بسهولة.</p>
                <div class="card p-4">
                    <h4>رؤية المشروع</h4>
                    <p class="mb-0">بناء واجهة بسيطة ومتجاوبة مدعومة بقاعدة بيانات ولوحة تحكم، مع إمكانية رفع صور الفعاليات وتخزينها مباشرة على الاستضافة.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80" class="w-100 detail-img shadow-sm" alt="team work">
            </div>
        </div>

        <div class="mt-5">
            <h2 class="section-title" data-i18n="team">فريق العمل</h2>
            <div class="row g-4">
                <?php foreach (team_members() as $member): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card team-card p-4 h-100 text-center">
                        <img class="mx-auto" src="https://ui-avatars.com/api/?name=<?= urlencode($member['name']) ?>&background=0EA5E9&color=fff&size=160" alt="<?= h($member['name']) ?>">
                        <h5 class="mt-3 mb-1"><?= h($member['name']) ?></h5>
                        <p class="text-muted mb-1"><?= h($member['handle']) ?></p>
                        <span class="badge text-bg-primary">ID: <?= h($member['id']) ?> - <?= h($member['group']) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="mt-5 card p-4">
            <h2 class="section-title">سياسات تقديم الفعاليات</h2>
            <ul class="mb-0">
                <li>يجب أن تكون الفعالية مناسبة للبيئة الجامعية.</li>
                <li>يجب إدخال عنوان واضح، وصف مفيد، تاريخ، مكان، وتصنيف.</li>
                <li>يمكن استخدام رابط صورة من الإنترنت أو رفع صورة من الحاسوب لتخزينها في مجلد الاستضافة <code>assets/img/uploads</code>.</li>
                <li>تتم إدارة الإضافة والتعديل والحذف من خلال لوحة التحكم.</li>
            </ul>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
