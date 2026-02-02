<?php
/**
 * Admin Paneli Konfigürasyon Dosyası
 */

// Temel ayarlar
define('ADMIN_URL', 'http://localhost/karagoz/admin/');
define('PROJECT_URL', 'http://localhost/karagoz/');
define('SITE_URL', 'http://localhost/karagoz/');
define('PROJECT_ROOT', dirname(dirname(dirname(__FILE__))) . '/');
define('ADMIN_ROOT', dirname(dirname(__FILE__)) . '/');

// Veritabanı ayarları
// Mac XAMPP için socket ayarı
ini_set('mysqli.default_socket', '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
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
