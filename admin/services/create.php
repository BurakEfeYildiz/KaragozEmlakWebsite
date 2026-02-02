<?php
/**
 * Admin Panel - Yeni Hizmet Ekle
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Yeni Hizmet Ekle';
$current_page = 'service-create';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $position = intval($_POST['position'] ?? 0);
    
    // Doğrulama
    if (empty($title)) {
        $error = 'Başlık gereklidir';
    } elseif (empty($slug)) {
        $error = 'Slug gereklidir';
    } elseif (empty($description)) {
        $error = 'Açıklama gereklidir';
    } else {
        // Slug benzersizlik kontrolü
        $check = $conn->query("SELECT COUNT(*) as count FROM services WHERE slug = '$slug'");
        $result = $check->fetch_assoc();
        
        if ($result['count'] > 0) {
            $error = 'Bu slug zaten kullanılmaktadır';
        } else {
            $sql = "INSERT INTO services (title, slug, description, short_description, position) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $title, $slug, $description, $short_description, $position);
            
            if ($stmt->execute()) {
                $serviceId = $conn->insert_id;
                $success = 'Hizmet başarıyla eklendi';
                
                // Resim yükle (assets/img/services/ klasöründe)
                if (!empty($_FILES['image'])) {
                    $uploadDir = PROJECT_ROOT . 'assets/img/services/';
                    
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0777, true);
                    }
                    
                    // Klasör yazılabilir mi kontrol et
                    if (!is_writable($uploadDir)) {
                        @chmod($uploadDir, 0777);
                        if (!is_writable($uploadDir)) {
                            $error = 'Upload klasörüne yazma izni yok.';
                        }
                    }

                    if (empty($error)) {
                        $file = $_FILES['image'];
                        
                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                        $mimeType = finfo_file($finfo, $file['tmp_name']);
                        finfo_close($finfo);

                        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                        
                        if (in_array($mimeType, $allowedTypes) && $file['size'] <= MAX_FILE_SIZE) {
                            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                            $filename = 'service_' . $serviceId . '_' . time() . '.' . $ext;
                            $filepath = $uploadDir . $filename;

                            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                                @chmod($filepath, 0644);
                                // Veritabanına sadece dosya adı kaydet
                                $stmt = $conn->prepare("UPDATE services SET overview_image = ? WHERE id = ?");
                                $stmt->bind_param("si", $filename, $serviceId);
                                $stmt->execute();
                                $success .= ' ve resim yüklendi';
                            }
                        }
                    }
                }
                
                header("Refresh: 2; url=" . ADMIN_URL . "services/");
            } else {
                $error = 'Hizmet eklenemedi: ' . $stmt->error;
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
            <i class="fas fa-plus me-2"></i>Yeni Hizmet Ekle
        </h1>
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
                        <input type="text" class="form-control" id="title" name="title" placeholder="Örn: Emlak Danışmanlığı" required>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" placeholder="Otomatik oluşturulur" required>
                        <small class="text-muted">URL'de kullanılacak kısa ad</small>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Kısa Açıklama</label>
                        <textarea class="form-control" id="short_description" name="short_description" rows="2" placeholder="Ana sayfada gösterilecek kısa açıklama"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Detaylı Açıklama <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="6" placeholder="Hizmet hakkında detaylı bilgi" required></textarea>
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
                    <div id="features-container"></div>
                </div>
            </div>
        </div>

        <!-- Sağ Kolon -->
        <div class="col-lg-4">
            <!-- Resim -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-image me-2"></i>Resim</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="image" class="form-label">Hizmet Resmi</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF (Max: 5MB)</small>
                    </div>
                    <div id="image-preview-container">
                        <img id="image-preview" style="display:none; max-width: 100%; border-radius: 8px;">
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
                    <input type="number" class="form-control" id="position" name="position" value="0" min="0">
                    <small class="text-muted">Ana sayfada gösterilme sırası (küçük = önce)</small>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Hizmet Ekle
                    </button>
                    <a href="<?php echo ADMIN_URL; ?>services/" class="btn btn-secondary w-100">
                        <i class="fas fa-times me-2"></i>İptal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
let featureCount = 0;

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

// Resim önizlemesi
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

// Özellik ekle
function addFeature() {
    featureCount++;
    const container = document.getElementById('features-container');
    
    const featureHtml = `
        <div class="feature-item mb-3 p-3 bg-light rounded" id="feature-${featureCount}">
            <div class="row">
                <div class="col-md-10">
                    <input type="text" class="form-control form-control-sm" name="features[${featureCount}]" placeholder="Özellik adı (Örn: Ücretsiz Danışma)">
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

// İlk olarak bir boş özellik alanı ekle
window.addEventListener('load', function() {
    addFeature();
});
</script>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
