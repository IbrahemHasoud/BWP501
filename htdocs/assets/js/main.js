const translations = {
    ar: {
        brand: 'دليل فعاليات الجامعة الافتراضية',
        nav_home: 'الرئيسية', nav_events: 'الفعاليات', nav_about: 'عن الدليل', nav_contact: 'اتصل بنا', nav_admin: 'لوحة التحكم',
        btn_lang: 'English', btn_theme: 'الوضع الليلي', btn_theme_light: 'الوضع النهاري',
        hero_badge: 'مشروع BWP501', hero_title: 'اكتشف فعاليات الجامعة الافتراضية بسهولة', hero_desc: 'موقع يعرض أحدث الفعاليات، يتيح البحث والفلترة، ويحتوي على لوحة تحكم لإدارة الفعاليات بالصور والتصنيفات.', hero_cta: 'استعرض الفعاليات', hero_admin: 'دخول المشرف',
        featured: 'فعاليات بارزة هذا الأسبوع', categories: 'تصنيفات سريعة', latest: 'أحدث الفعاليات', team: 'فريق العمل', details: 'التفاصيل', search: 'بحث', all_categories: 'كل التصنيفات', filter: 'فلترة', reset: 'إعادة ضبط', no_events: 'لا توجد فعاليات مطابقة.',
        footer_desc: 'منصة طلابية لعرض فعاليات الجامعة الافتراضية وإدارتها بسهولة.', footer_contact: 'معلومات التواصل', footer_links: 'روابط سريعة', footer_rights: 'جميع الحقوق محفوظة.',
        contact_success: 'تم إرسال الرسالة بنجاح.', contact_error: 'يرجى التحقق من الحقول المطلوبة.', share: 'شارك', calendar: 'أضف للتقويم', related: 'فعاليات ذات صلة'
    },
    en: {
        brand: 'SVU Events Guide',
        nav_home: 'Home', nav_events: 'Events', nav_about: 'About', nav_contact: 'Contact', nav_admin: 'Admin Panel',
        btn_lang: 'العربية', btn_theme: 'Dark Mode', btn_theme_light: 'Light Mode',
        hero_badge: 'BWP501 Project', hero_title: 'Discover Syrian Virtual University events easily', hero_desc: 'A student website for browsing latest events, searching and filtering, with an admin panel to manage events, images, and categories.', hero_cta: 'Browse Events', hero_admin: 'Admin Login',
        featured: 'Featured Events This Week', categories: 'Quick Categories', latest: 'Latest Events', team: 'Team Members', details: 'Details', search: 'Search', all_categories: 'All Categories', filter: 'Filter', reset: 'Reset', no_events: 'No matching events found.',
        footer_desc: 'A student platform for presenting and managing SVU events.', footer_contact: 'Contact Info', footer_links: 'Quick Links', footer_rights: 'All rights reserved.',
        contact_success: 'Message sent successfully.', contact_error: 'Please check the required fields.', share: 'Share', calendar: 'Add to Calendar', related: 'Related Events'
    }
};

function applyLanguage(lang) {
    const root = document.getElementById('appRoot');
    if (!root) return;
    root.lang = lang;
    root.dir = lang === 'ar' ? 'rtl' : 'ltr';
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.dataset.i18n;
        if (translations[lang] && translations[lang][key]) {
            el.textContent = translations[lang][key];
        }
    });
    const themeBtn = document.getElementById('themeToggle');
    if (themeBtn) {
        const isDark = document.body.classList.contains('dark-mode');
        themeBtn.textContent = isDark ? translations[lang].btn_theme_light : translations[lang].btn_theme;
    }
    localStorage.setItem('svu_lang', lang);
}

function applyTheme(theme) {
    const lang = localStorage.getItem('svu_lang') || 'ar';
    document.body.classList.toggle('dark-mode', theme === 'dark');
    const btn = document.getElementById('themeToggle');
    if (btn) btn.textContent = theme === 'dark' ? translations[lang].btn_theme_light : translations[lang].btn_theme;
    localStorage.setItem('svu_theme', theme);
}

document.addEventListener('DOMContentLoaded', () => {
    applyTheme(localStorage.getItem('svu_theme') || 'light');
    applyLanguage(localStorage.getItem('svu_lang') || 'ar');

    document.getElementById('languageToggle')?.addEventListener('click', () => {
        const next = (localStorage.getItem('svu_lang') || 'ar') === 'ar' ? 'en' : 'ar';
        applyLanguage(next);
    });

    document.getElementById('themeToggle')?.addEventListener('click', () => {
        const next = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
        applyTheme(next);
    });

    const scrollBtn = document.getElementById('scrollTopBtn');
    window.addEventListener('scroll', () => {
        if (scrollBtn) scrollBtn.classList.toggle('show', window.scrollY > 350);
    });
    scrollBtn?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    const localFilter = document.getElementById('liveEventFilter');
    if (localFilter) {
        localFilter.addEventListener('input', () => {
            const q = localFilter.value.trim().toLowerCase();
            document.querySelectorAll('.event-card-wrapper').forEach(card => {
                const hay = (card.dataset.search || '').toLowerCase();
                card.style.display = hay.includes(q) ? '' : 'none';
            });
        });
    }

    const contactForm = document.getElementById('contactForm');
    contactForm?.addEventListener('submit', (e) => {
        const name = contactForm.querySelector('[name="name"]');
        const email = contactForm.querySelector('[name="email"]');
        const message = contactForm.querySelector('[name="message"]');
        const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
        if (!name.value.trim() || !emailOk || !message.value.trim()) {
            e.preventDefault();
            contactForm.classList.add('was-validated');
            const alertBox = document.getElementById('clientAlert');
            if (alertBox) {
                alertBox.className = 'alert alert-danger';
                alertBox.textContent = translations[localStorage.getItem('svu_lang') || 'ar'].contact_error;
            }
        }
    });

    document.querySelectorAll('[data-share]').forEach(btn => {
        btn.addEventListener('click', async () => {
            const shareData = { title: document.title, url: window.location.href };
            if (navigator.share) {
                await navigator.share(shareData);
            } else {
                await navigator.clipboard.writeText(window.location.href);
                btn.textContent = '✓';
                setTimeout(() => btn.textContent = translations[localStorage.getItem('svu_lang') || 'ar'].share, 1200);
            }
        });
    });
});
