<?php
/**
 * Admin Panel Loader - Socket sorunu çözmek için
 * Bu dosya config.php öncesinde socket ayarını yapıyor
 */

// Mac XAMPP için socket ayarı
if (PHP_OS_FAMILY === 'Darwin') {
    ini_set('mysqli.default_socket', '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');
}

// Config'i yükle
require_once __DIR__ . '/config/config.php';
?>
