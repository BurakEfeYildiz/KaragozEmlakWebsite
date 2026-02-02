<?php
header('Content-Type: application/json; charset=utf-8');

// Admin loader'ı kullan
require_once __DIR__ . '/../../admin/loader.php';

// GET veya POST'tan city_id al
$city_id = isset($_GET['city_id']) ? intval($_GET['city_id']) : (isset($_POST['city_id']) ? intval($_POST['city_id']) : 0);

if ($city_id <= 0) {
    echo json_encode([]);
    exit();
}

// Veritabanı bağlantısı
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Veritabanı hatası']);
    exit();
}
$conn->set_charset('utf8');

$sql = "SELECT id, name FROM districts WHERE city_id = ? ORDER BY name ASC";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['error' => $conn->error]);
    exit();
}

$stmt->bind_param("i", $city_id);
$stmt->execute();
$result = $stmt->get_result();

$districts = [];
while ($row = $result->fetch_assoc()) {
    $districts[] = $row;
}

echo json_encode($districts);
$conn->close();
?>
