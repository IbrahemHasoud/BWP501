<?php
$pageTitle = 'اتصل بنا - دليل فعاليات الجامعة الافتراضية';
require_once __DIR__ . '/partials/header.php';
$alert = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $message !== '') {
        $alert = ['type' => 'success', 'message' => 'تم إرسال الرسالة بنجاح. شكراً لتواصلك معنا.'];
    } else {
        $alert = ['type' => 'danger', 'message' => 'يرجى إدخال الاسم والبريد الصحيح والرسالة.'];
    }
}
?>
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <h1 class="section-title" data-i18n="nav_contact">اتصل بنا</h1>
                <div id="clientAlert" class="d-none"></div>
                <?php if ($alert): ?>
                    <div class="alert alert-<?= h($alert['type']) ?>"><?= h($alert['message']) ?></div>
                <?php endif; ?>
                <form id="contactForm" method="post" class="card p-4 needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" required>
                        <div class="invalid-feedback">الاسم مطلوب.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                        <div class="invalid-feedback">أدخل بريداً صحيحاً.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الرسالة</label>
                        <textarea name="message" rows="6" class="form-control" required></textarea>
                        <div class="invalid-feedback">الرسالة مطلوبة.</div>
                    </div>
                    <button class="btn btn-primary" type="submit">إرسال</button>
                </form>
            </div>
            <div class="col-lg-5">
                <div class="card p-4 h-100">
                    <h4>معلومات تواصل بديلة</h4>
                    <p class="text-muted">يمكن التواصل عبر البريد العام أو حسابات التواصل الاجتماعي الخاصة بالدليل.</p>
                    <p>📧 events@svuonline.org</p>
                    <p>🌐 facebook.com/svu-events</p>
                    <p>📱 instagram.com/svu-events</p>
                    <hr>
                    <h5>ساعات المتابعة</h5>
                    <p class="mb-0">يومياً من 9 صباحاً حتى 5 مساءً.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/partials/footer.php'; ?>
