<?php
/**
 * Admin Panel - Blog Yazısı Düzenle
 */

session_start();
require_once __DIR__ . '/../loader.php';
require_once __DIR__ . '/../controllers/BlogController.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Blog Yazısı Düzenle';
$current_page = 'blog-edit';

// ID kontrolü
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: ' . ADMIN_URL . 'blog/');
    exit();
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$blogController = new BlogController($conn);
$postResult = $blogController->show($id);

if (!$postResult['success']) {
    header('Location: ' . ADMIN_URL . 'blog/');
    exit();
}

$post = $postResult['post'];

// Kategorileri getir
$categories = $conn->query("SELECT * FROM blog_categories ORDER BY name ASC");

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $blogController->update($id, $_POST);
    
    if ($result['success']) {
        $success = $result['message'];
        
        // Resim yükle (assets/img/blog/ klasöründe)
        if (!empty($_FILES['image'])) {
            $uploadDir = PROJECT_ROOT . 'assets/img/blog/';
            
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
                
                // Dosya doğrulama
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);

                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                
                if (in_array($mimeType, $allowedTypes) && $file['size'] <= MAX_FILE_SIZE) {
                    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = 'blog_' . $id . '_' . time() . '.' . $ext;
                    $filepath = $uploadDir . $filename;

                    if (move_uploaded_file($file['tmp_name'], $filepath)) {
                        @chmod($filepath, 0644);
                        // Veritabanına sadece dosya adı kaydet
                        $stmt = $conn->prepare("UPDATE blog_posts SET image = ? WHERE id = ?");
                        $stmt->bind_param("si", $filename, $id);
                        $stmt->execute();
                        $success .= ' ve resim güncellendi';
                    }
                }
            }
        }
        
        // Yazıyı yeniden yükle
        $postResult = $blogController->show($id);
        if ($postResult['success']) {
            $post = $postResult['post'];
        }
    } else {
        $error = $result['error'];
    }
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-edit me-2"></i>Blog Yazısı Düzenle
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

<form method="POST" enctype="multipart/form-data" id="blogForm">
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
                        <label for="title" class="form-label">Başlık <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($post['title']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="slug" name="slug" 
                               value="<?php echo htmlspecialchars($post['slug']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">İçerik <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="content" name="content" rows="8" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Kategori ve Etiketler -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-tags me-2"></i>Kategori ve Etiketler</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select class="form-select select2" id="category_id" name="category_id">
                            <option value="">Kategori Seçin</option>
                            <?php 
                            $categories->data_seek(0);
                            while ($cat = $categories->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $cat['id']; ?>" <?php echo ($post['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tags" class="form-label">Etiketler</label>
                        <input type="text" class="form-control" id="tags" name="tags" 
                               value="<?php echo htmlspecialchars($post['tags'] ?? ''); ?>" 
                               placeholder="Etiketleri virgülle ayırın">
                        <small class="text-muted">Etiketleri virgülle (,) ayırarak giriniz</small>
                    </div>
                </div>
            </div>

            <!-- Yorum Bilgisi -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Yorum Bilgisi</h5>
                </div>
                <div class="card-body">
                    <p>
                        <small class="text-muted">
                            <strong>Toplam Yorumlar:</strong> 
                            <?php echo $post['comment_count']; ?>
                        </small>
                    </p>
                </div>
            </div>
        </div>

        <!-- Sağ Kolon -->
        <div class="col-lg-4">
            <!-- Resim -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-image me-2"></i>Kapak Resmi</h5>
                </div>
                <div class="card-body">
                    <?php if ($post['image']): ?>
                        <div class="mb-3">
                            <img src="<?php echo PROJECT_URL . 'assets/img/blog/' . htmlspecialchars($post['image']); ?>" 
                                 style="max-width: 100%; border-radius: 8px;" alt="Blog Resmi">
                        </div>
                    <?php else: ?>
                        <div class="mb-3 bg-light p-4 rounded text-center text-muted">
                            <i class="fas fa-image fa-3x mb-3"></i>
                            <p>Henüz resim yüklenmemiştir</p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Resim Değiştir</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">JPG, PNG, GIF (Max: 5MB)</small>
                    </div>
                    <div id="image-preview-container">
                        <img id="image-preview" style="display:none; max-width: 100%; border-radius: 8px;">
                    </div>
                </div>
            </div>

            <!-- Bilgiler -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Bilgiler</h5>
                </div>
                <div class="card-body">
                    <p>
                        <small class="text-muted">
                            <strong>Oluşturma:</strong><br>
                            <?php echo date('d.m.Y H:i', strtotime($post['date'])); ?>
                        </small>
                    </p>
                </div>
            </div>

            <!-- Yayın Ayarları -->
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Yayın Ayarları</h5>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_published" name="is_published" 
                               <?php echo ($post['is_published']) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_published">
                            <strong>Yayınla</strong>
                        </label>
                        <small class="d-block text-muted">İşaretlenirse yazı yayınlanacak</small>
                    </div>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Güncelle
                    </button>
                    <a href="<?php echo ADMIN_URL; ?>blog/" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>Geri Dön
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
