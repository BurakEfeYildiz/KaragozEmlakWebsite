<?php
// Veritabanı Bilgileri
$servername = "localhost"; // Genellikle "localhost"
$username = "root"; // Veritabanı kullanıcı adı
$password = ""; // Veritabanı parolası
$dbname = "robolznp_karagoz"; // Veritabanı adı

// Bağlantı Oluştur
$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantıyı Kontrol Et
if ($conn->connect_error) {
    die("Veritabanı bağlantısı başarısız: " . $conn->connect_error);
}

// Karakter Setini Ayarla (UTF-8)
$conn->set_charset("utf8");
?>