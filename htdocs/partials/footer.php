</main>
<footer class="footer mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="<?= asset('assets/img/logo.svg') ?>" alt="SVU Events" class="brand-logo">
                    <h5 class="mb-0" data-i18n="brand">دليل فعاليات الجامعة الافتراضية</h5>
                </div>
                <p class="text-muted mb-0" data-i18n="footer_desc">منصة طلابية لعرض فعاليات الجامعة الافتراضية وإدارتها بسهولة.</p>
            </div>
            <div class="col-md-4">
                <h6 data-i18n="footer_contact">معلومات التواصل</h6>
                <p class="mb-1">events@svuonline.org</p>
                <p class="mb-1">Facebook / Instagram / LinkedIn</p>
            </div>
            <div class="col-md-3">
                <h6 data-i18n="footer_links">روابط سريعة</h6>
                <a href="<?= url('events.php') ?>" class="footer-link" data-i18n="nav_events">الفعاليات</a>
                <a href="<?= url('contact.php') ?>" class="footer-link" data-i18n="nav_contact">اتصل بنا</a>
            </div>
        </div>
        <hr>
        <p class="small text-center mb-0">© <?= date('Y') ?> SVU Events Guide. <span data-i18n="footer_rights">جميع الحقوق محفوظة.</span></p>
    </div>
</footer>
<button id="scrollTopBtn" class="scroll-top" type="button" aria-label="Scroll to top">↑</button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= asset('assets/js/main.js') ?>"></script>
</body>
</html>
