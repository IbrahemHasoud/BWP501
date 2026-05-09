<?php
// Database connection file for SVU Events Guide.
// Local XAMPP defaults: host=localhost, database=events_city, user=root, password empty.
// On InfinityFree, update these constants from your hosting control panel MySQL details.
define('DB_HOST', 'sql202.infinityfree.com');
define('DB_NAME', 'if0_41803336_ddddqqqq');
define('DB_USER', 'if0_41803336');
define('DB_PASS', 'FZR2sH5Q66RLeI');

// Keep empty when the site is uploaded directly inside htdocs.
// If you upload it inside a subfolder, set it like: /myfolder
define('BASE_URL', '');

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        $options
    );
} catch (PDOException $e) {
    die('Database connection failed. Please check db.php settings. Error: ' . htmlspecialchars($e->getMessage()));
}
?>
