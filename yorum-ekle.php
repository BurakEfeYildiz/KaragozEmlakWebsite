<?php

/**
 * Yorum Ekleme İşlemi
 */

// Veritabanı bağlantısı (includes/db.php)
require_once 'includes/db.php';

// Formdan gelen verileri al
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $blog_id = isset($_POST['blog_id']) ? intval($_POST['blog_id']) : 0; // Güvenli bir şekilde al ve tamsayıya dönüştür
    $name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
    $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
    $content = isset($_POST['content']) ? trim((string) $_POST['content']) : '';

    // Verileri doğrula (isteğe bağlı)
    if (empty($name) || empty($email) || empty($content) || $blog_id == 0) {
        echo "Lütfen tüm alanları doldurun.";
        exit();
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Lütfen geçerli bir e-posta adresi girin.";
        exit();
    }

    $sql = "INSERT INTO testimonials_blog (blog_id, name, email, content, location, image) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $default_image = 'assets/img/testimonials/2.jpg';
    $location = 'Ziyaretçi';
    $stmt->bind_param("isssss", $blog_id, $name, $email, $content, $location, $default_image);

    if ($stmt->execute()) {
        header("Location: blog-detay.php?id=" . $blog_id);
        exit();
    } else {
        echo "Yorum eklenirken bir hata oluştu: " . $stmt->error;
    }

    // Veritabanı bağlantısını kapat
    $conn->close();
} else {
    // POST isteği değilse
    echo "Bu sayfaya doğrudan erişim yasaktır.";
}

?>
