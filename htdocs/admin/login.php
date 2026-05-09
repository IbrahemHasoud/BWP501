<?php
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../functions.php';
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = :username LIMIT 1');
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();
    $ok = false;
    if ($user) {
        $stored = $user['password'];
        $ok = password_verify($password, $stored) || hash_equals($stored, $password);
    }
    if ($ok) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
}
?>
<!doctype html>
<html lang="ar" dir="rtl" id="appRoot">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل دخول المشرف</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('assets/css/styles.css') ?>">
</head>
<body>
<section class="min-vh-100 d-flex align-items-center py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card p-4 shadow-sm">
                    <div class="text-center mb-4">
                        <img src="<?= asset('assets/img/logo.svg') ?>" class="brand-logo" alt="logo">
                        <h3 class="mt-3">تسجيل دخول المشرف</h3>
                        <p class="text-muted mb-0">user: admin / password: admin</p>
                    </div>
                    <?php if ($error): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">اسم المستخدم</label>
                            <input type="text" name="username" class="form-control" required value="admin">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">كلمة المرور</label>
                            <input type="password" name="password" class="form-control" required value="admin">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">دخول</button>
                        <a href="<?= url('index.php') ?>" class="btn btn-link w-100 mt-2">العودة للموقع</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="<?= asset('assets/js/main.js') ?>"></script>
</body>
</html>
