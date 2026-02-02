<?php
/**
 * Newsletter Abonelik İşlemi
 */

require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Bu sayfaya doğrudan erişim yasaktır.";
    exit();
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Lütfen geçerli bir e-posta adresi girin.";
    exit();
}

$stmt = $conn->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    header("Location: iletisim.php?newsletter=success");
    exit();
}

if ($conn->errno === 1062) {
    header("Location: iletisim.php?newsletter=exists");
    exit();
}

echo "Abonelik sırasında hata oluştu: " . $conn->error;
