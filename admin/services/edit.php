<?php
/**
 * Admin Panel - Hizmet Düzenle
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Hizmet Düzenle';
$current_page = 'service-edit';

// ID kontrolü
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: ' . ADMIN_URL . 'services/');
    exit();
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

// Hizmeti getir
$service = $conn->query("SELECT * FROM services WHERE id = $id");
if ($service->num_rows == 0) {
    header('Location: ' . ADMIN_URL . 'services/');
    exit();
}
$service = $service->fetch_assoc();

// Özelikleri getir
$features = $conn->query("SELECT * FROM service_features WHERE service_id = $id ORDER BY position ASC");
$features_data = [];
while ($feature = $features->fetch_assoc()) {
    $features_data[] = $feature;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');  // overview_description
    $detail_description = trim($_POST['description'] ?? '');       // description → detail_description
    $position = intval($_POST['position'] ?? 0);
    
    // Doğrulama
    if (empty($title)) {
        $error = 'Başlık gereklidir';
    } elseif (empty($slug)) {
        $error = 'Slug gereklidir';
    } elseif (empty($detail_description)) {
        $error = 'Açıklama gereklidir';
    } else {
        // Slug benzersizlik kontrolü
        $check = $conn->prepare("SELECT COUNT(*) as count FROM services WHERE slug = ? AND id != ?");
        $check->bind_param("si", $slug, $id);
        $check->execute();
        $result = $check->get_result()->fetch_assoc();
        
        if ($result['count'] > 0) {
            $error = 'Bu slug zaten kullanılmaktadır';
        } else {
            $sql = "UPDATE services SET title = ?, slug = ?, overview_description = ?, detail_description = ?, position = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            
            if (!$stmt) {
                $error = 'SQL Hatası: ' . $conn->error;
            } else {
                $stmt->bind_param("ssssii", $title, $slug, $short_description, $detail_description, $position, $id);
                
                if ($stmt->execute()) {
                    $success = 'Hizmet başarıyla güncellendi';
                    
                    // Helper function - Resim yükleme
                    $uploadErrorMessages = [
                        UPLOAD_ERR_INI_SIZE => 'Dosya php.ini içinde tanımlanan limit boyutunu aşıyor',
                        UPLOAD_ERR_FORM_SIZE => 'Dosya form içinde tanımlanan limit boyutunu aşıyor',
                        UPLOAD_ERR_PARTIAL => 'Dosya kısmen yüklendi',
                        UPLOAD_ERR_NO_FILE => 'Dosya seçilmedi',
                        UPLOAD_ERR_NO_TMP_DIR => 'Geçici klasör bulunamadı',
                        UPLOAD_ERR_CANT_WRITE => 'Dosya diske yazılamadı',
                        UPLOAD_ERR_EXTENSION => 'Dosya yükleme PHP uzantısı tarafından durduruldu'
                    ];
                    
                    $uploadDir = PROJECT_ROOT . 'assets/img/services/';
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0777, true);
                    }
                    if (!is_writable($uploadDir)) {
                        @chmod($uploadDir, 0777);
                    }
                    
                    // Overview Resmi Yükle
                    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                        $file = $_FILES['image'];
                        
                        if ($file['error'] !== UPLOAD_ERR_OK) {
                            $error = 'Overview resmi yükleme hatası: ' . ($uploadErrorMessages[$file['error']] ?? 'Bilinmeyen hata');
                        } elseif (!is_uploaded_file($file['tmp_name'])) {
                            $error = 'Overview resmi geçerli bir yükleme dosyası değil';
                        } else {
                            if (!is_writable($uploadDir)) {
                                $error = 'Upload klasörüne yazma izni yok.';
                            } else {
                                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                                $mimeType = finfo_file($finfo, $file['tmp_name']);
                                finfo_close($finfo);

                                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                                
                                if (!in_array($mimeType, $allowedTypes)) {
                                    $error = 'Overview resmi desteklenmeyen dosya türü: ' . $mimeType;
                                } elseif ($file['size'] > MAX_FILE_SIZE) {
                                    $error = 'Overview resmi çok büyük (Max: ' . (MAX_FILE_SIZE / 1024 / 1024) . ' MB)';
                                } else {
                                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                                    $filename = 'service_' . $id . '_' . time() . '.' . $ext;
                                    $filepath = $uploadDir . $filename;

                                    if (move_uploaded_file($file['tmp_name'], $filepath)) {
                                        @chmod($filepath, 0644);
                                        $stmt2 = $conn->prepare("UPDATE services SET overview_image = ? WHERE id = ?");
                                        $stmt2->bind_param("si", $filename, $id);
                                        $stmt2->execute();
                                        $success .= ' ve overview resmi güncellendi';
                                    } else {
                                        $error = 'Overview resmi kaydetme başarısız';
                                    }
                                }
                            }
                        }
                    }
                    
                    // Detail Resmi Yükle
                    if (isset($_FILES['detail_image']) && $_FILES['detail_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                        $file = $_FILES['detail_image'];
                        
                        if ($file['error'] !== UPLOAD_ERR_OK) {
                            $error = 'Detail resmi yükleme hatası: ' . ($uploadErrorMessages[$file['error']] ?? 'Bilinmeyen hata');
                        } elseif (!is_uploaded_file($file['tmp_name'])) {
                            $error = 'Detail resmi geçerli bir yükleme dosyası değil';
                        } else {
                            if (!is_writable($uploadDir)) {
                                $error = 'Upload klasörüne yazma izni yok.';
                            } else {
                                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                                $mimeType = finfo_file($finfo, $file['tmp_name']);
                                finfo_close($finfo);

                                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                                
                                if (!in_array($mimeType, $allowedTypes)) {
                                    $error = 'Detail resmi desteklenmeyen dosya türü: ' . $mimeType;
                                } elseif ($file['size'] > MAX_FILE_SIZE) {
                                    $error = 'Detail resmi çok büyük (Max: ' . (MAX_FILE_SIZE / 1024 / 1024) . ' MB)';
                                } else {
                                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                                    $filename = 'detail_' . $id . '_' . time() . '.' . $ext;
                                    $filepath = $uploadDir . $filename;

                                    if (move_uploaded_file($file['tmp_name'], $filepath)) {
                                        @chmod($filepath, 0644);
                                        $stmt2 = $conn->prepare("UPDATE services SET detail_image = ? WHERE id = ?");
                                        $stmt2->bind_param("si", $filename, $id);
                                        $stmt2->execute();
                                        $success .= ' ve detail resmi güncellendi';
                                    } else {
                                        $error = 'Detail resmi kaydetme başarısız';
                                    }
                                }
                            }
                        }
                    }
                    
                    // Özellikleri güncelle
                    $deleteStmt = $conn->prepare("DELETE FROM service_features WHERE service_id = ?");
                    $deleteStmt->bind_param("i", $id);
                    $deleteStmt->execute();
                    
                    if (isset($_POST['features'])) {
                        $position = 0;
                        $insertStmt = $conn->prepare("INSERT INTO service_features (service_id, name, position) VALUES (?, ?, ?)");
                        foreach ($_POST['features'] as $feature_name) {
                            if (!empty(trim($feature_name))) {
                                $feature_name = trim($feature_name);
                                $insertStmt->bind_param("isi", $id, $feature_name, $position);
                                $insertStmt->execute();
                                $position++;
                            }
                        }
                    }
                    
                    // Hizmeti yeniden yükle
                    $service = $conn->query("SELECT * FROM services WHERE id = $id")->fetch_assoc();
                    $features = $conn->query("SELECT * FROM service_features WHERE service_id = $id ORDER BY position ASC");
                    $features_data = [];
                    while ($feature = $features->fetch_assoc()) {
                        $features_data[] = $feature;
                    }
                } else {
                    $error = 'Hizmet güncellenemedi: ' . $stmt->error;
                }
            }
        }
    }
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-edit me-2"></i>Hizmet Düzenle
        </h1>
        <p class="text-muted">ID: <?php echo $id; ?></p>
    </div>
</div>

<!-- Alert Messages -->
<div id="alert-container">
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show alert-permanent" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Hata:</strong> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <strong>Başarılı:</strong> <?php echo htmlspecialchars($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
</div>

<form method="POST" enctype="multipart/form-data" id="serviceForm">
    <div class="row g-4">
        <!-- Sol Kolon -->
        <div class="col-lg-8">
            <!-- Temel Bilgiler -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Temel Bilgiler</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Hizmet Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($service['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" value="<?php echo htmlspecialchars($service['slug']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Kısa Açıklama</label>
                        <textarea class="form-control" id="short_description" name="short_description" rows="2"><?php echo htmlspecialchars($service['overview_description'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Detaylı Açıklama <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="6" required><?php echo htmlspecialchars($service['detail_description'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Özellikler -->
            <div class="card mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-check-square me-2"></i>Hizmet Özellikleri</h5>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addFeature()">
                        <i class="fas fa-plus me-1"></i>Ekle
                    </button>
                </div>
                <div class="card-body">
                    <div id="features-container">
                        <?php foreach ($features_data as $index => $feature): ?>
                            <div class="feature-item mb-3 p-3 bg-light rounded" id="feature-<?php echo $feature['id']; ?>">
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="text" class="form-control form-control-sm" name="features[<?php echo $index; ?>]" value="<?php echo htmlspecialchars($feature['name']); ?>" placeholder="Özellik adı">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeFeature('<?php echo $feature['id']; ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sağ Kolon -->
        <div class="col-lg-4">
            <!-- Resim -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-image me-2"></i>Resimler</h5>
                </div>
                <div class="card-body">
                    <!-- Overview Resmi -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Özet Resmi (Overview)</h6>
                        <?php if (!empty($service['overview_image'])): ?>
                            <div class="mb-3">
                                <img src="<?php echo htmlspecialchars(SITE_URL . 'assets/img/services/' . $service['overview_image']); ?>" style="max-width: 100%; border-radius: 8px;" alt="Özet Resmi">
                            </div>
                        <?php endif; ?>
                        
                        <label for="image" class="form-label">Özet Resmini Değiştir</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF (Max: 5MB)</small>
                        <div id="image-preview-container">
                            <img id="image-preview" style="display:none; max-width: 100%; border-radius: 8px; margin-top: 10px;">
                        </div>
                    </div>

                    <!-- Detail Resmi -->
                    <div class="mb-0">
                        <h6 class="fw-bold mb-2">Detay Resmi (Detail)</h6>
                        <?php if (!empty($service['detail_image'])): ?>
                            <div class="mb-3">
                                <?php
                                $detail_img = '';
                                if (strpos($service['detail_image'], 'assets/img/') === 0) {
                                    $detail_img = $service['detail_image'];
                                } else {
                                    $detail_img = 'assets/img/services/' . $service['detail_image'];
                                }
                                ?>
                                <img src="<?php echo htmlspecialchars(SITE_URL . $detail_img); ?>" style="max-width: 100%; border-radius: 8px;" alt="Detay Resmi">
                            </div>
                        <?php endif; ?>
                        
                        <label for="detail_image" class="form-label">Detay Resmini Değiştir</label>
                        <input type="file" class="form-control" id="detail_image" name="detail_image" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF (Max: 5MB)</small>
                        <div id="detail-image-preview-container">
                            <img id="detail-image-preview" style="display:none; max-width: 100%; border-radius: 8px; margin-top: 10px;">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pozisyon -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-sort me-2"></i>Sıralama</h5>
                </div>
                <div class="card-body">
                    <label for="position" class="form-label">Sıra Numarası</label>
                    <input type="number" class="form-control" id="position" name="position" value="<?php echo $service['position']; ?>" min="0">
                    <small class="text-muted">Ana sayfada gösterilme sırası (küçük = önce)</small>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Güncelle
                    </button>
                    <a href="<?php echo ADMIN_URL; ?>services/" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>Geri Dön
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
let featureCount = <?php echo count($features_data); ?>;

// Slug otomatik oluştur
document.getElementById('title').addEventListener('input', function() {
    const slug = this.value
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '')
        .replace(/[\s_]+/g, '-')
        .replace(/^-+|-+$/g, '');
    document.getElementById('slug').value = slug;
});

// Resim önizlemesi - Overview
document.getElementById('image').addEventListener('change', function(e) {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('image-preview').src = event.target.result;
            document.getElementById('image-preview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Resim önizlemesi - Detail
document.getElementById('detail_image').addEventListener('change', function(e) {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            document.getElementById('detail-image-preview').src = event.target.result;
            document.getElementById('detail-image-preview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Özellik ekle
function addFeature() {
    featureCount++;
    const container = document.getElementById('features-container');
    
    const featureHtml = `
        <div class="feature-item mb-3 p-3 bg-light rounded" id="feature-${featureCount}">
            <div class="row">
                <div class="col-md-10">
                    <input type="text" class="form-control form-control-sm" name="features[${featureCount}]" placeholder="Özellik adı">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeFeature(${featureCount})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', featureHtml);
}

// Özellik sil
function removeFeature(id) {
    document.getElementById(`feature-${id}`).remove();
}
</script>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
