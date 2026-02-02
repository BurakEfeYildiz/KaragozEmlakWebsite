<?php
header('Content-Type: application/json; charset=utf-8');

// Admin loader'ı kullan
require_once __DIR__ . '/../../admin/loader.php';

// GET veya POST'tan district_id al
$district_id = isset($_GET['district_id']) ? intval($_GET['district_id']) : (isset($_POST['district_id']) ? intval($_POST['district_id']) : 0);

if ($district_id <= 0) {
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

$sql = "SELECT id, name FROM neighborhoods WHERE district_id = ? ORDER BY name ASC";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['error' => $conn->error]);
    exit();
}

$stmt->bind_param("i", $district_id);
$stmt->execute();
$result = $stmt->get_result();

$neighborhoods = [];
while ($row = $result->fetch_assoc()) {
    $neighborhoods[] = $row;
}

echo json_encode($neighborhoods);
$conn->close();
?>
