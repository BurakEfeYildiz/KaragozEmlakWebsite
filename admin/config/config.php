<?php
/**
 * Admin Paneli Konfigürasyon Dosyası
 */

// Temel ayarlar (PHP yerleşik sunucu: php -S localhost:8000)
$local_base = 'http://localhost:9000';
define('ADMIN_URL', $local_base . '/admin/');
define('PROJECT_URL', $local_base . '/');
define('SITE_URL', $local_base . '/');
define('PROJECT_ROOT', dirname(dirname(dirname(__FILE__))) . '/');
define('ADMIN_ROOT', dirname(dirname(__FILE__)) . '/');

// Veritabanı ayarları
// Mac XAMPP kullanıyorsanız socket otomatik ayarlanır (yoksa varsayılan socket kullanılır)
$xampp_socket = '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock';
if (PHP_OS_FAMILY === 'Darwin' && file_exists($xampp_socket)) {
    ini_set('mysqli.default_socket', $xampp_socket);
}

// Veritabanı: config.local.php'de DB_USER ve DB_PASS tanımlıysa oradan kullanılır
if (file_exists(__DIR__ . '/../../config.local.php')) {
    require_once __DIR__ . '/../../config.local.php';
}
define('DB_HOST', 'localhost');
if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}
define('DB_NAME', 'robolznp_karagoz');

// Session (session_start() den sonra çağırılmalı)
// ini_set('session.gc_maxlifetime', 3600);
// session_set_cookie_params(3600);

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Europe/Istanbul');

// Dosya yükleme ayarları
define('UPLOAD_DIR', ADMIN_ROOT . 'public/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

// Sayfalama
define('ITEMS_PER_PAGE', 10);

// Roller
define('ROLE_ADMIN', 'admin');
define('ROLE_EDITOR', 'editor');
define('ROLE_VIEWER', 'viewer');
?>
