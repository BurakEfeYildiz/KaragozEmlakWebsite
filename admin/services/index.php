<?php
session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Hizmet Yönetimi';
$current_page = 'services';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8');

$error = '';
$success = '';

// Hizmet sil
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Özellikleri sil
    $conn->query("DELETE FROM service_features WHERE service_id = $id");
    
    // Hizmeti sil
    if ($conn->query("DELETE FROM services WHERE id = $id")) {
        $success = 'Hizmet başarıyla silindi';
    } else {
        $error = 'Hizmet silinemedi';
    }
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * ITEMS_PER_PAGE;

$total_result = $conn->query("SELECT COUNT(*) as count FROM services");
$total = $total_result->fetch_assoc()['count'];
$totalPages = ceil($total / ITEMS_PER_PAGE);

$services = $conn->query("SELECT s.*, COUNT(sf.id) as feature_count FROM services s LEFT JOIN service_features sf ON s.id = sf.service_id GROUP BY s.id ORDER BY s.position ASC LIMIT $offset, " . ITEMS_PER_PAGE);

require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-wrench me-2"></i>Hizmet Yönetimi
        </h1>
        <p class="text-muted">Toplam <?php echo $total; ?> hizmet</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?php echo ADMIN_URL; ?>services/create.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Yeni Hizmet Ekle
        </a>
    </div>
</div>

<div id="alert-container">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-permanent" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>

<?php if ($services->num_rows == 0): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Henüz hizmet eklenmemiştir</h5>
            <a href="<?php echo ADMIN_URL; ?>services/create.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>İlk Hizmet'i Ekle
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Hizmet Adı</th>
                        <th>Slug</th>
                        <th>Özellikleri</th>
                        <th>Sıra</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($service = $services->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars(substr($service['title'], 0, 40)); ?></strong></td>
                            <td><small><code><?php echo htmlspecialchars($service['slug']); ?></code></small></td>
                            <td><span class="badge bg-info"><?php echo $service['feature_count']; ?></span></td>
                            <td><small><?php echo $service['position']; ?></small></td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?php echo ADMIN_URL; ?>services/edit.php?id=<?php echo $service['id']; ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?php echo $service['id']; ?>" 
                                       class="btn btn-outline-danger" 
                                       onclick="return confirm('Bu hizmeti silmek istediğinizden emin misiniz?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sayfalama -->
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

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
