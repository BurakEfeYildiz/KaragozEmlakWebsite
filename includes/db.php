<?php
// Yerel ayarlar varsa config.local.php'den al
if (file_exists(__DIR__ . '/../config.local.php')) {
    require_once __DIR__ . '/../config.local.php';
}
$servername = "localhost";
$username = defined('DB_USER') ? DB_USER : 'root';
$password = defined('DB_PASS') ? DB_PASS : '';
$dbname = "robolznp_karagoz";

// Bağlantı Oluştur
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı Kontrol Et
if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $conn->connect_error);
}

// Karakter Setini Ayarla (UTF-8)
$conn->set_charset("utf8");
?>