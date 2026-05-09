<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
$pageTitle = $pageTitle ?? 'دليل فعاليات الجامعة الافتراضية';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="ar" dir="rtl" id="appRoot">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <link rel="icon" href="<?= asset('assets/img/logo.svg') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/styles.css') ?>">
</head>
<body>
<header class="site-header shadow-sm sticky-top">
    <nav class="navbar navbar-expand-lg navbar-dark container py-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= url('index.php') ?>">
            <img src="<?= asset('assets/img/logo.svg') ?>" alt="SVU Events" class="brand-logo">
            <span data-i18n="brand">دليل فعاليات الجامعة الافتراضية</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= url('index.php') ?>" data-i18n="nav_home">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'events.php' ? 'active' : '' ?>" href="<?= url('events.php') ?>" data-i18n="nav_events">الفعاليات</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'about.php' ? 'active' : '' ?>" href="<?= url('about.php') ?>" data-i18n="nav_about">عن الدليل</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentPage === 'contact.php' ? 'active' : '' ?>" href="<?= url('contact.php') ?>" data-i18n="nav_contact">اتصل بنا</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= url('admin/login.php') ?>" data-i18n="nav_admin">لوحة التحكم</a></li>
            </ul>
            <div class="d-flex gap-2 flex-wrap">
                <button class="btn btn-outline-light btn-sm" type="button" id="languageToggle" data-i18n="btn_lang">English</button>
                <button class="btn btn-warning btn-sm" type="button" id="themeToggle" data-i18n="btn_theme">الوضع الليلي</button>
            </div>
        </div>
    </nav>
</header>
<main>
