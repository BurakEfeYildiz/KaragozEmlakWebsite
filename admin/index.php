<?php
/**
 * Admin Paneli - Giriş Sayfası
 */

// Session başlat
session_start();

// Loader kullan (socket ayarı)
require_once __DIR__ . '/loader.php';

// Veritabanı bağlantısı
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('Veritabanı bağlantısı başarısız: ' . $conn->connect_error);
}

$conn->set_charset('utf8');

// AuthController yükle
require_once __DIR__ . '/controllers/AuthController.php';

// Eğer zaten oturum açmışsa dashboard'a yönlendir
if (AuthController::isLoggedIn()) {
    header('Location: ' . ADMIN_URL . 'dashboard.php');
    exit();
}

// Controller başlat
$authController = new AuthController($conn);
$authController->loginPage();
?>
