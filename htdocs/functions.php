<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url($path = '') {
    $base = trim((string)BASE_URL, '/');
    $path = ltrim($path, '/');

    if ($base !== '') {
        return '/' . $base . '/' . $path;
    }

    return '/' . $path;
}

function asset($path) {
    return url($path);
}

function image_url($image) {
    $image = trim((string)$image);
    if ($image === '') {
        return 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1200&q=80';
    }
    if (preg_match('/^https?:\/\//i', $image)) {
        return $image;
    }
    return asset($image);
}

function short_text($text, $length = 130) {
    $text = trim(strip_tags((string)$text));
    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length, 'UTF-8') . '...';
}

function team_members() {
    return [
        ['name' => 'Silva', 'id' => '244656', 'group' => 'C2', 'handle' => 'silva_244656'],
        ['name' => 'Mayyar', 'id' => '285632', 'group' => 'C3', 'handle' => 'mayyar_285632'],
        ['name' => 'Mohammad', 'id' => '235008', 'group' => 'C2', 'handle' => 'mohammad_235008'],
        ['name' => 'Ghaliah', 'id' => '247467', 'group' => 'C3', 'handle' => 'ghaliah_247467'],
        ['name' => 'Ibrahem', 'id' => '243735', 'group' => 'C3', 'handle' => 'ibrahem_243735'],
    ];
}

function categories() {
    return ['ثقافة', 'رياضة', 'موسيقى', 'عائلي', 'تقني', 'أكاديمي'];
}

function category_badge_class($category) {
    $map = [
        'ثقافة' => 'text-bg-primary',
        'رياضة' => 'text-bg-success',
        'موسيقى' => 'text-bg-danger',
        'عائلي' => 'text-bg-warning',
        'تقني' => 'text-bg-info',
        'أكاديمي' => 'text-bg-secondary',
    ];
    return $map[$category] ?? 'text-bg-dark';
}

function saveUploadedImage($fieldName = 'image_file') {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('حدث خطأ أثناء رفع الصورة.');
    }
    if ($_FILES[$fieldName]['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('حجم الصورة يجب ألا يتجاوز 2MB.');
    }
    $tmp = $_FILES[$fieldName]['tmp_name'];
    $info = @getimagesize($tmp);
    if ($info === false) {
        throw new RuntimeException('الملف المرفوع ليس صورة صالحة.');
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime = $info['mime'] ?? '';
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('الصيغ المسموحة: JPG, PNG, GIF, WEBP.');
    }
    $uploadDir = __DIR__ . '/assets/img/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $filename = 'event_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    $destination = $uploadDir . '/' . $filename;
    if (!move_uploaded_file($tmp, $destination)) {
        throw new RuntimeException('تعذر حفظ الصورة على الاستضافة.');
    }
    return 'assets/img/uploads/' . $filename;
}

function require_admin() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            die('Invalid request token.');
        }
    }
}
?>
