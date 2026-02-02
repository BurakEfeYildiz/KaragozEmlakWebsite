<?php
/**
 * Admin Panel - Yeni Proje Ekle
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Yeni Proje Ekle';
$current_page = 'project-create';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

// Kategorileri getir
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    
    // Doğrulama
    if (empty($title)) {
        $error = 'Başlık gereklidir';
    } elseif (empty($slug)) {
        $error = 'Slug gereklidir';
    } elseif (empty($description)) {
        $error = 'Açıklama gereklidir';
    } else {
        // Slug benzersizlik kontrolü
        $check = $conn->query("SELECT COUNT(*) as count FROM projects WHERE slug = '$slug'");
        $result = $check->fetch_assoc();
        
        if ($result['count'] > 0) {
            $error = 'Bu slug zaten kullanılmaktadır';
        } else {
            $sql = "INSERT INTO projects (title, slug, description, category_id) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $title, $slug, $description, $category_id);
            
            if ($stmt->execute()) {
                $projectId = $conn->insert_id;
                $success = 'Proje başarıyla eklendi';
                
                // Resim yükle (assets/img/projects/ klasöründe)
                if (!empty($_FILES['image'])) {
                    $uploadDir = PROJECT_ROOT . 'assets/img/projects/';
                    
                    if (!is_dir($uploadDir)) {
                        @mkdir($uploadDir, 0777, true);
                    }
                    
                    // Klasör yazılabilir mi kontrol et
                    if (!is_writable($uploadDir)) {
                        @chmod($uploadDir, 0777);
                    }

                    $file = $_FILES['image'];
                    
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mimeType = finfo_file($finfo, $file['tmp_name']);
                    finfo_close($finfo);

                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    
                    if (in_array($mimeType, $allowedTypes) && $file['size'] <= MAX_FILE_SIZE) {
                        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                        $filename = 'project_' . $projectId . '_' . time() . '.' . $ext;
                        $filepath = $uploadDir . $filename;

                        if (move_uploaded_file($file['tmp_name'], $filepath)) {
                            @chmod($filepath, 0644);
                            // Veritabanına sadece dosya adı kaydet
                            $stmt = $conn->prepare("UPDATE projects SET image = ? WHERE id = ?");
                            $stmt->bind_param("si", $filename, $projectId);
                            $stmt->execute();
                            $success .= ' ve resim yüklendi';
                        }
                    }
                }
                
                header("Refresh: 2; url=" . ADMIN_URL . "projects/");
            } else {
                $error = 'Proje eklenemedi: ' . $stmt->error;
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
            <i class="fas fa-plus me-2"></i>Yeni Proje Ekle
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

<form method="POST" enctype="multipart/form-data" id="projectForm">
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
                        <label for="title" class="form-label">Proje Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Örn: Kordon Projesi" required>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" placeholder="Otomatik oluşturulur" required>
                        <small class="text-muted">URL'de kullanılacak kısa ad</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Açıklama <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="6" placeholder="Proje hakkında detaylı bilgi" required></textarea>
                    </div>
                </div>
            </div>

            <!-- Kategori -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-folder me-2"></i>Kategori</h5>
                </div>
                <div class="card-body">
                    <label for="category_id" class="form-label">Kategori</label>
                    <select class="form-select select2" id="category_id" name="category_id">
                        <option value="">Kategori Seçin (Opsiyonel)</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Sağ Kolon -->
        <div class="col-lg-4">
            <!-- Resim -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-image me-2"></i>Proje Resmi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="image" class="form-label">Resim Seçin</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF (Max: 5MB)</small>
                    </div>
                    <div id="image-preview-container">
                        <img id="image-preview" style="display:none; max-width: 100%; border-radius: 8px;">
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Proje Ekle
                    </button>
                    <a href="<?php echo ADMIN_URL; ?>projects/" class="btn btn-secondary w-100">
                        <i class="fas fa-times me-2"></i>İptal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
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
</script>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
