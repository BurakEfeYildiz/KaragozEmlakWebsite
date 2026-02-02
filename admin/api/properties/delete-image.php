<?php
/**
 * API - Emlak Resmi Sil
 */

// Hata output buffering
ob_start();

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../loader.php';
require_once __DIR__ . '/../../models/Model.php';
require_once __DIR__ . '/../../models/PropertyModel.php';

// Error reporting kapalı (hata output etmesin)
error_reporting(0);
ini_set('display_errors', 0);

// Kimlik kontrolü
if (!isset($_SESSION['admin_id'])) {
    ob_end_clean();
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Yetkisiz erişim']);
    exit();
}

// İstek yöntemi kontrolü
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_end_clean();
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
    ob_end_clean();
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'ID gereklidir']);
    exit();
}

$imageId = intval($data['id']);

// Veritabanı bağlantısı
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Veritabanı hatası: ' . $conn->connect_error]);
    exit();
}
$conn->set_charset('utf8');

// Resim bilgisini al
$sql = "SELECT image_path, property_id FROM property_images WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $imageId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'Resim bulunamadı']);
    exit();
}

$image = $result->fetch_assoc();

// Dosyayı sil (assets/img/properties klasöründen)
$filePath = PROJECT_ROOT . 'assets/img/properties/' . $image['image_path'];
if (file_exists($filePath)) {
    @unlink($filePath);
}

// Veritabanından sil
$propertyModel = new PropertyModel($conn);
$deleteResult = $propertyModel->deleteImage($imageId);

// Sonuç dön
ob_end_clean();
http_response_code($deleteResult['success'] ? 200 : 400);
echo json_encode($deleteResult);

$conn->close();
?>
