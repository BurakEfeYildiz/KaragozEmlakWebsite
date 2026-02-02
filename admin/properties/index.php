<?php
/**
 * Admin Panel - Emlak Listesi
 */

session_start();
require_once __DIR__ . '/../loader.php';
require_once __DIR__ . '/../controllers/PropertyController.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Emlak Yönetimi';
$current_page = 'properties';

// Sayfa numarasını al
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// PropertyController başlat
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$propertyController = new PropertyController($conn);
$result = $propertyController->index($page, ITEMS_PER_PAGE);

$properties = $result['properties'];
$total = $result['total'];
$totalPages = $result['totalPages'];

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-building me-2"></i>Emlak Yönetimi
        </h1>
        <p class="text-muted">Toplam <?php echo $total; ?> gayrimenkul</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?php echo ADMIN_URL; ?>properties/create.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Yeni Emlak Ekle
        </a>
    </div>
</div>

<!-- Alert Messages -->
<div id="alert-container"></div>

<?php if (empty($properties)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Henüz emlak eklenmemiştir</h5>
            <p class="text-muted mb-3">Yeni emlak eklemek için aşağıdaki butona tıklayın</p>
            <a href="<?php echo ADMIN_URL; ?>properties/create.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>İlk Emlak'ı Ekle
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>Başlık</th>
                        <th>Tip</th>
                        <th>Konum</th>
                        <th>Fiyat</th>
                        <th>Durum</th>
                        <th>Tarih</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $property): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars(substr($property['title'], 0, 30)); ?></strong>
                                <?php if (strlen($property['title']) > 30): ?>
                                    ...
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo htmlspecialchars($property['property_type_name']); ?>
                                </span>
                            </td>
                            <td>
                                <small>
                                    <?php echo htmlspecialchars($property['city_name'] ?? 'N/A'); ?>
                                    <?php if ($property['district_name']): ?>
                                        / <?php echo htmlspecialchars($property['district_name']); ?>
                                    <?php endif; ?>
                                </small>
                            </td>
                            <td>
                                <strong><?php echo number_format($property['price'], 0, ',', '.'); ?> ₺</strong>
                            </td>
                            <td>
                                <?php if ($property['status'] == 'satılık'): ?>
                                    <span class="badge bg-success">Satılık</span>
                                <?php elseif ($property['status'] == 'kiralık'): ?>
                                    <span class="badge bg-warning">Kiralık</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?php echo $property['status']; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small><?php echo date('d.m.Y', strtotime($property['updated_at'])); ?></small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo ADMIN_URL; ?>properties/edit.php?id=<?php echo $property['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Düzenle">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo ADMIN_URL; ?>properties/show.php?id=<?php echo $property['id']; ?>" 
                                       class="btn btn-sm btn-outline-info" title="Detay">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="deleteProperty(<?php echo $property['id']; ?>)" 
                                       class="btn btn-sm btn-outline-danger" title="Sil">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Sayfalama" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=1">İlk</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page - 1; ?>">Önceki</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i == $page): ?>
                        <li class="page-item active">
                            <span class="page-link"><?php echo $i; ?></span>
                        </li>
                    <?php else: ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $page + 1; ?>">Sonraki</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?php echo $totalPages; ?>">Son</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<script>
function deleteProperty(id) {
    if (confirm('Bu emlakı silmek istediğinizden emin misiniz?')) {
        // Silme işlemini AJAX ile gönder
        fetch('<?php echo ADMIN_URL; ?>api/properties/delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessAlert('Emlak başarıyla silindi');
                setTimeout(() => location.reload(), 1500);
            } else {
                showErrorAlert(data.error || 'Emlak silinemedi');
            }
        });
    }
}
</script>

<?php
require_once __DIR__ . '/../views/layouts/footer.php';
?>
