<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
$adminTitle = $adminTitle ?? 'لوحة التحكم';
?>
<!doctype html>
<html lang="ar" dir="rtl" id="appRoot">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($adminTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/styles.css') ?>">
</head>
<body class="admin-shell">
<div class="container-fluid">
    <div class="row min-vh-100">
        <aside class="col-lg-2 admin-sidebar p-3">
            <div class="d-flex align-items-center gap-2 mb-4">
                <img src="<?= asset('assets/img/logo.svg') ?>" class="brand-logo" alt="logo">
                <strong>Admin</strong>
            </div>
            <a href="<?= url('admin/dashboard.php') ?>">قائمة الفعاليات</a>
            <a href="<?= url('admin/add_event.php') ?>">إضافة فعالية</a>
            <a href="<?= url('index.php') ?>" target="_blank">عرض الموقع</a>
            <a href="<?= url('admin/logout.php') ?>">تسجيل خروج</a>
            <div class="mt-4 d-grid gap-2">
                <button class="btn btn-outline-light btn-sm" id="languageToggle" type="button">English</button>
                <button class="btn btn-warning btn-sm" id="themeToggle" type="button">الوضع الليلي</button>
            </div>
        </aside>
        <main class="col-lg-10 p-4">
