<?php
/**
 * API - Emlak Sil
 */

session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../loader.php';
require_once __DIR__ . '/../../controllers/PropertyController.php';

// Kimlik kontrolü
if (!isset($_SESSION['admin_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Yetkisiz erişim']);
    exit();
}

// İstek yöntemi kontrolü
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Sadece POST isteği kabul edilir']);
    exit();
}

// JSON veya POST data'yı al
$data = null;
if ($_SERVER['CONTENT_TYPE'] === 'application/json') {
    $data = json_decode(file_get_contents('php://input'), true);
} else {
    $data = $_POST;
}

// ID kontrolü
if (empty($data['id'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'ID gereklidir']);
    exit();
}

$id = intval($data['id']);

// Veritabanı bağlantısı
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Veritabanı hatası']);
    exit();
}
$conn->set_charset('utf8');

// Controller başlat
$propertyController = new PropertyController($conn);
$result = $propertyController->delete($id);

// Sonuç dön
http_response_code($result['success'] ? 200 : 400);
echo json_encode($result);

$conn->close();
?>
