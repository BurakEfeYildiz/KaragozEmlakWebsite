<?php
/**
 * Admin Panel - Proje Kategorileri Yönetimi
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Proje Kategorileri';
$current_page = 'categories';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$error = '';
$success = '';

// Kategori ekle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $name = trim($_POST['name'] ?? '');
    
    if (empty($name)) {
        $error = 'Kategori adı gereklidir';
    } else {
        // Slug oluştur
        $slug = strtolower(str_replace(' ', '-', $name));
        
        $sql = "INSERT INTO categories (name, slug) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $name, $slug);
        
        if ($stmt->execute()) {
            $success = 'Kategori başarıyla eklendi';
        } else {
            $error = 'Kategori eklenemedi: ' . $stmt->error;
        }
    }
}

// Kategori düzenle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = intval($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    
    if ($id <= 0) {
        $error = 'Kategori bulunamadı';
    } elseif (empty($name)) {
        $error = 'Kategori adı gereklidir';
    } else {
        // Slug oluştur
        $slug = strtolower(str_replace(' ', '-', $name));
        
        $sql = "UPDATE categories SET name = ?, slug = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $name, $slug, $id);
        
        if ($stmt->execute()) {
            $success = 'Kategori başarıyla güncellendi';
        } else {
            $error = 'Kategori güncellenemedi: ' . $stmt->error;
        }
    }
}

// Kategori sil
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Proje kontrol et
    $check = $conn->query("SELECT COUNT(*) as count FROM projects WHERE category_id = $id");
    $result = $check->fetch_assoc();
    
    if ($result['count'] > 0) {
        $error = 'Bu kategoriye ait projeler var, silemezsiniz';
    } else {
        $sql = "DELETE FROM categories WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $success = 'Kategori başarıyla silindi';
        } else {
            $error = 'Kategori silinemedi';
        }
    }
}

// Tüm kategorileri getir
$categories = $conn->query("SELECT c.*, COUNT(p.id) as project_count FROM categories c LEFT JOIN projects p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name ASC");

// Düzenleme için kategori getir
$edit_category = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM categories WHERE id = $id");
    if ($result->num_rows > 0) {
        $edit_category = $result->fetch_assoc();
    }
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-folder-open me-2"></i>Proje Kategorileri
        </h1>
        <p class="text-muted">Projeler için kategoriler yönetimi</p>
    </div>
</div>

<!-- Alert Messages -->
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

<div class="row g-4">
    <!-- Form Paneli -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-<?php echo $edit_category ? 'edit' : 'plus'; ?> me-2"></i>
                    <?php echo $edit_category ? 'Kategori Düzenle' : 'Yeni Kategori Ekle'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_category ? 'edit' : 'add'; ?>">
                    <?php if ($edit_category): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_category['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Kategori Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="<?php echo htmlspecialchars($edit_category['name'] ?? ''); ?>" 
                               placeholder="Örn: Konut, Ticari" required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="fas fa-<?php echo $edit_category ? 'save' : 'plus'; ?> me-1"></i>
                            <?php echo $edit_category ? 'Güncelle' : 'Ekle'; ?>
                        </button>
                        <?php if ($edit_category): ?>
                            <a href="?edit=" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kategoriler Listesi -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Kategoriler (<?php echo $categories->num_rows; ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if ($categories->num_rows == 0): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Henüz kategori eklenmemiştir</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kategori Adı</th>
                                    <th>Slug</th>
                                    <th>Proje</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($cat = $categories->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($cat['name']); ?></strong>
                                        </td>
                                        <td>
                                            <small><code><?php echo htmlspecialchars($cat['slug']); ?></code></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo $cat['project_count']; ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="?edit=<?php echo $cat['id']; ?>" class="btn btn-outline-primary" title="Düzenle">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete=<?php echo $cat['id']; ?>" 
                                                   class="btn btn-outline-danger" title="Sil"
                                                   onclick="return confirm('Bu kategoriye ait proje yoksa silebilirsiniz!')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
