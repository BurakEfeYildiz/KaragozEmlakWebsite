<?php
/**
 * Admin Panel - Emlak Detayı
 */

session_start();
require_once __DIR__ . '/../loader.php';
require_once __DIR__ . '/../controllers/PropertyController.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Emlak Detayı';
$current_page = 'property-show';

// ID kontrolü
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: ' . ADMIN_URL . 'properties/');
    exit();
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$propertyController = new PropertyController($conn);
$result = $propertyController->show($id);

if (!$result['success']) {
    header('Location: ' . ADMIN_URL . 'properties/');
    exit();
}

$property = $result['property'];

// Resimleri getir
require_once __DIR__ . '/../models/PropertyModel.php';
$propertyModel = new PropertyModel($conn);
$images = $propertyModel->getImages($id);

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-eye me-2"></i><?php echo htmlspecialchars($property['title']); ?>
        </h1>
        <p class="text-muted">ID: <?php echo $id; ?></p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?php echo ADMIN_URL; ?>properties/edit.php?id=<?php echo $id; ?>" class="btn btn-primary me-2">
            <i class="fas fa-edit me-1"></i>Düzenle
        </a>
        <a href="<?php echo ADMIN_URL; ?>properties/" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Geri
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Sol Kolon - Resim ve Temel Bilgiler -->
    <div class="col-lg-8">
        <!-- Resim Galerisi -->
        <?php if (!empty($images)): ?>
            <div class="card mb-4">
                <div class="card-body p-0">
                    <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach ($images as $index => $img): ?>
                                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>">
                                    <img src="<?php echo PROJECT_URL . 'assets/img/properties/' . htmlspecialchars($img['image_path']); ?>" 
                                         class="d-block w-100" style="max-height: 400px; object-fit: cover;" 
                                         alt="<?php echo htmlspecialchars($property['title']); ?>"
                                         onerror="this.src='<?php echo PROJECT_URL; ?>assets/img/placeholder.jpg'">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($images) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php elseif ($property['image']): ?>
            <div class="card mb-4">
                <div class="card-body p-0">
                    <img src="<?php echo htmlspecialchars($property['image']); ?>" 
                         class="card-img-top" style="max-height: 400px; object-fit: cover;" 
                         alt="<?php echo htmlspecialchars($property['title']); ?>">
                </div>
            </div>
        <?php else: ?>
            <div class="card mb-4">
                <div class="card-body p-0">
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="fas fa-image fa-5x text-muted"></i>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Temel Bilgiler -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Temel Bilgiler</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Başlık:</strong></p>
                        <p><?php echo htmlspecialchars($property['title']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Slug:</strong></p>
                        <p><code><?php echo htmlspecialchars($property['slug']); ?></code></p>
                    </div>
                </div>

                <div class="mb-3">
                    <p><strong>Açıklama:</strong></p>
                    <p><?php echo nl2br(htmlspecialchars($property['description'])); ?></p>
                </div>

                <?php if ($property['short_description']): ?>
                    <div>
                        <p><strong>Kısa Açıklama:</strong></p>
                        <p><?php echo htmlspecialchars($property['short_description']); ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Konum Bilgileri -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Konum Bilgileri</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong>Şehir:</strong></p>
                        <p><?php echo htmlspecialchars($property['city_name']); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>İlçe:</strong></p>
                        <p><?php echo htmlspecialchars($property['district_name'] ?? '-'); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Mahalle:</strong></p>
                        <p><?php echo htmlspecialchars($property['neighborhood_name'] ?? '-'); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Gayrimenkul Tipi:</strong></p>
                        <p><span class="badge bg-info"><?php echo htmlspecialchars($property['property_type_name']); ?></span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fiziksel Özellikler -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-ruler me-2"></i>Fiziksel Özellikler</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong>Oda Sayısı:</strong></p>
                        <p><?php echo $property['bedrooms']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Banyo Sayısı:</strong></p>
                        <p><?php echo $property['bathrooms']; ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Alan:</strong></p>
                        <p><?php echo $property['area']; ?> m²</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Bina Yaşı:</strong></p>
                        <p><?php echo $property['building_age'] ?? '-'; ?> yıl</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Kat:</strong></p>
                        <p><?php echo htmlspecialchars($property['floor_location'] ?? '-'); ?></p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Isıtma Sistemi:</strong></p>
                        <p><?php echo htmlspecialchars($property['heating_type'] ?? '-'); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Mobilyalı:</strong></p>
                        <p><?php echo $property['is_furnished'] ? '<span class="badge bg-success">Evet</span>' : '<span class="badge bg-secondary">Hayır</span>'; ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Balkon:</strong></p>
                        <p><?php echo $property['balcony'] ? '<span class="badge bg-success">Evet</span>' : '<span class="badge bg-secondary">Hayır</span>'; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Fiyat ve Durum -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-tag me-2"></i>Fiyat ve Durum</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <p><strong>Fiyat:</strong></p>
                        <h5 class="text-primary"><?php echo number_format($property['price'], 0, ',', '.'); ?> ₺</h5>
                    </div>
                    <div class="col-md-6 mb-3">
                        <p><strong>Durum:</strong></p>
                        <?php if ($property['status'] == 'satılık'): ?>
                            <span class="badge bg-success fs-6">Satılık</span>
                        <?php elseif ($property['status'] == 'kiralık'): ?>
                            <span class="badge bg-warning fs-6">Kiralık</span>
                        <?php else: ?>
                            <span class="badge bg-secondary fs-6"><?php echo htmlspecialchars($property['status']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Özellikler -->
        <?php if (!empty($property['features'])): ?>
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-check-square me-2"></i>Özellikler</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($property['features'] as $feature): ?>
                            <div class="col-md-6 mb-2">
                                <i class="fas fa-check text-success me-2"></i>
                                <?php echo htmlspecialchars($feature['name']); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sağ Kolon - Bilgiler ve İstatistikler -->
    <div class="col-lg-4">
        <!-- İstatistikler -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>İstatistikler</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="text-muted mb-1"><small>Oluşturma Tarihi</small></p>
                    <p><strong><?php echo date('d.m.Y H:i', strtotime($property['created_at'])); ?></strong></p>
                </div>
                <div class="mb-3">
                    <p class="text-muted mb-1"><small>Son Güncelleme</small></p>
                    <p><strong><?php echo date('d.m.Y H:i', strtotime($property['updated_at'])); ?></strong></p>
                </div>
                <hr>
                <div>
                    <p class="text-muted mb-1"><small>ID</small></p>
                    <p><code><?php echo $id; ?></code></p>
                </div>
            </div>
        </div>

        <!-- İşlemler -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-cog me-2"></i>İşlemler</h5>
            </div>
            <div class="card-body">
                <a href="<?php echo ADMIN_URL; ?>properties/edit.php?id=<?php echo $id; ?>" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-edit me-2"></i>Düzenle
                </a>
                <button class="btn btn-danger w-100" onclick="deleteProperty()">
                    <i class="fas fa-trash me-2"></i>Sil
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function deleteProperty() {
    if (confirm('Bu emlakı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
        fetch('<?php echo ADMIN_URL; ?>api/properties/delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: <?php echo $id; ?> })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessAlert('Emlak başarıyla silindi');
                setTimeout(() => location.href = '<?php echo ADMIN_URL; ?>properties/', 1500);
            } else {
                showErrorAlert(data.error || 'Emlak silinemedi');
            }
        })
        .catch(error => {
            console.error('Hata:', error);
            showErrorAlert('Bir hata oluştu');
        });
    }
}
</script>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
