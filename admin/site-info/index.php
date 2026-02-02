<?php
/**
 * Admin Panel - Site Bilgileri Yönetimi
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Site Bilgileri';
$current_page = 'site-info';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$error = '';
$success = '';

// Site bilgilerini güncelle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_site_info') {
    $phone_primary = trim($_POST['phone_primary'] ?? '');
    $phone_secondary = trim($_POST['phone_secondary'] ?? '');
    $email_primary = trim($_POST['email_primary'] ?? '');
    $email_secondary = trim($_POST['email_secondary'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $working_hours_weekday = trim($_POST['working_hours_weekday'] ?? '');
    $working_hours_weekend = trim($_POST['working_hours_weekend'] ?? '');
    
    if (empty($phone_primary) || empty($email_primary) || empty($address)) {
        $error = 'Zorunlu alanları doldurunuz';
    } else {
        // Mevcut kaydı kontrol et
        $check = $conn->query("SELECT id FROM site_info LIMIT 1");
        
        if ($check->num_rows > 0) {
            // Güncelle
            $sql = "UPDATE site_info SET phone_primary = ?, phone_secondary = ?, email_primary = ?, 
                    email_secondary = ?, address = ?, working_hours_weekday = ?, working_hours_weekend = ? 
                    WHERE id = (SELECT id FROM site_info LIMIT 1)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $phone_primary, $phone_secondary, $email_primary, $email_secondary, $address, $working_hours_weekday, $working_hours_weekend);
        } else {
            // Yeni ekle
            $sql = "INSERT INTO site_info (phone_primary, phone_secondary, email_primary, email_secondary, address, working_hours_weekday, working_hours_weekend) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $phone_primary, $phone_secondary, $email_primary, $email_secondary, $address, $working_hours_weekday, $working_hours_weekend);
        }
        
        if ($stmt->execute()) {
            $success = 'Site bilgileri başarıyla güncellendi';
        } else {
            $error = 'Güncelleme başarısız: ' . $stmt->error;
        }
    }
}

// Sosyal medya bağlantısı ekle/güncelle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['add_social', 'edit_social'], true)) {
    $platform = trim($_POST['platform'] ?? '');
    $url = trim($_POST['url'] ?? '');
    $icon_class = trim($_POST['icon_class'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $position = intval($_POST['position'] ?? 0);
    $social_id = intval($_POST['social_id'] ?? 0);
    
    if (empty($platform) || empty($url) || empty($icon_class)) {
        $error = 'Tüm alanları doldurunuz';
    } else {
        if ($_POST['action'] === 'edit_social' && $social_id > 0) {
            $sql = "UPDATE site_social_links SET platform = ?, url = ?, icon_class = ?, is_active = ?, position = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssiii", $platform, $url, $icon_class, $is_active, $position, $social_id);
        } else {
            $sql = "INSERT INTO site_social_links (platform, url, icon_class, is_active, position) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssii", $platform, $url, $icon_class, $is_active, $position);
        }
        
        if ($stmt->execute()) {
            $success = $_POST['action'] === 'edit_social' ? 'Sosyal medya bağlantısı güncellendi' : 'Sosyal medya bağlantısı eklendi';
        } else {
            $error = 'İşlem başarısız: ' . $stmt->error;
        }
    }
}

// Sosyal medya bağlantısı sil
if (isset($_GET['delete_social'])) {
    $id = intval($_GET['delete_social']);
    
    if ($conn->query("DELETE FROM site_social_links WHERE id = $id")) {
        $success = 'Sosyal medya bağlantısı silindi';
    } else {
        $error = 'Silme başarısız';
    }
}

// Site bilgilerini getir
$site_info = $conn->query("SELECT * FROM site_info LIMIT 1");
$site_data = $site_info->num_rows > 0 ? $site_info->fetch_assoc() : null;

// Sosyal medya bağlantılarını getir
$social_links = $conn->query("SELECT * FROM site_social_links ORDER BY position ASC");

// Düzenleme için sosyal medya getir
$edit_social = null;
if (isset($_GET['edit_social'])) {
    $edit_id = intval($_GET['edit_social']);
    $result = $conn->query("SELECT * FROM site_social_links WHERE id = $edit_id");
    if ($result && $result->num_rows > 0) {
        $edit_social = $result->fetch_assoc();
    }
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-cog me-2"></i>Site Bilgileri
        </h1>
        <p class="text-muted">Genel site ayarlarını ve sosyal medya bağlantılarını yönetin</p>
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

<!-- Site Bilgileri Formu -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Genel Site Bilgileri</h5>
    </div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="action" value="update_site_info">
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="phone_primary" class="form-label">Birincil Telefon <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="phone_primary" name="phone_primary" 
                           value="<?php echo htmlspecialchars($site_data['phone_primary'] ?? ''); ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="phone_secondary" class="form-label">İkinci Telefon</label>
                    <input type="tel" class="form-control" id="phone_secondary" name="phone_secondary" 
                           value="<?php echo htmlspecialchars($site_data['phone_secondary'] ?? ''); ?>">
                </div>

                <div class="col-md-6">
                    <label for="email_primary" class="form-label">Birincil Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email_primary" name="email_primary" 
                           value="<?php echo htmlspecialchars($site_data['email_primary'] ?? ''); ?>" required>
                </div>

                <div class="col-md-6">
                    <label for="email_secondary" class="form-label">İkinci Email</label>
                    <input type="email" class="form-control" id="email_secondary" name="email_secondary" 
                           value="<?php echo htmlspecialchars($site_data['email_secondary'] ?? ''); ?>">
                </div>

                <div class="col-12">
                    <label for="address" class="form-label">Adres <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="address" name="address" rows="2" required><?php echo htmlspecialchars($site_data['address'] ?? ''); ?></textarea>
                </div>

                <div class="col-md-6">
                    <label for="working_hours_weekday" class="form-label">Hafta İçi Çalışma Saatleri</label>
                    <input type="text" class="form-control" id="working_hours_weekday" name="working_hours_weekday" 
                           value="<?php echo htmlspecialchars($site_data['working_hours_weekday'] ?? ''); ?>" placeholder="Örn: 09:00 - 18:00">
                </div>

                <div class="col-md-6">
                    <label for="working_hours_weekend" class="form-label">Hafta Sonu Çalışma Saatleri</label>
                    <input type="text" class="form-control" id="working_hours_weekend" name="working_hours_weekend" 
                           value="<?php echo htmlspecialchars($site_data['working_hours_weekend'] ?? ''); ?>" placeholder="Örn: 10:00 - 16:00">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Kaydet
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Sosyal Medya Bağlantıları -->
<div class="row g-4" id="social-form">
    <!-- Yeni Bağlantı Formu -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-<?php echo $edit_social ? 'edit' : 'plus'; ?> me-2"></i>
                    <?php echo $edit_social ? 'Sosyal Medya Düzenle' : 'Sosyal Medya Ekle'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="<?php echo $edit_social ? 'edit_social' : 'add_social'; ?>">
                    <?php if ($edit_social): ?>
                        <input type="hidden" name="social_id" value="<?php echo $edit_social['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="platform" class="form-label">Platform <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="platform" name="platform" 
                               value="<?php echo htmlspecialchars($edit_social['platform'] ?? ''); ?>"
                               placeholder="Örn: Facebook, Instagram, Twitter" required>
                    </div>

                    <div class="mb-3">
                        <label for="url" class="form-label">URL <span class="text-danger">*</span></label>
                        <input type="url" class="form-control" id="url" name="url" 
                               value="<?php echo htmlspecialchars($edit_social['url'] ?? ''); ?>"
                               placeholder="https://..." required>
                    </div>

                    <div class="mb-3">
                        <label for="icon_class" class="form-label">İkon Sınıfı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="icon_class" name="icon_class" 
                               value="<?php echo htmlspecialchars($edit_social['icon_class'] ?? ''); ?>"
                               placeholder="Örn: fab fa-facebook-f" required>
                        <small class="text-muted">Font Awesome sınıf adı</small>
                    </div>

                    <div class="mb-3">
                        <label for="position" class="form-label">Sıra</label>
                        <input type="number" class="form-control" id="position" name="position" 
                               value="<?php echo htmlspecialchars($edit_social['position'] ?? 0); ?>" min="0">
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo !empty($edit_social) && !$edit_social['is_active'] ? '' : 'checked'; ?>>
                        <label class="form-check-label" for="is_active">
                            Aktif
                        </label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success flex-grow-1">
                            <i class="fas fa-save me-2"></i><?php echo $edit_social ? 'Güncelle' : 'Ekle'; ?>
                        </button>
                        <?php if ($edit_social): ?>
                            <a href="?" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sosyal Medya Listesi -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-link me-2"></i>Sosyal Medya Bağlantıları (<?php echo $social_links->num_rows; ?>)</h5>
            </div>
            <div class="card-body p-0">
                <?php if ($social_links->num_rows == 0): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Henüz sosyal medya bağlantısı eklenmemiştir</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Platform</th>
                                    <th>URL</th>
                                    <th>İkon</th>
                                    <th>Durum</th>
                                    <th>Sıra</th>
                                    <th>İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($social = $social_links->fetch_assoc()): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($social['platform']); ?></strong></td>
                                        <td>
                                            <small>
                                                <a href="<?php echo htmlspecialchars($social['url']); ?>" target="_blank" class="text-truncate" style="max-width: 150px; display: inline-block;">
                                                    <?php echo htmlspecialchars($social['url']); ?>
                                                </a>
                                            </small>
                                        </td>
                                        <td>
                                            <i class="<?php echo htmlspecialchars($social['icon_class']); ?>"></i>
                                        </td>
                                        <td>
                                            <?php if ($social['is_active']): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Pasif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><small><?php echo $social['position']; ?></small></td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="?edit_social=<?php echo $social['id']; ?>#social-form" 
                                                   class="btn btn-sm btn-outline-primary" title="Düzenle">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="?delete_social=<?php echo $social['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger" title="Sil"
                                                   onclick="return confirm('Bu bağlantıyı silmek istediğinizden emin misiniz?')">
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

<!-- Font Awesome İkon Referansı -->
<div class="card mt-4">
    <div class="card-header bg-light">
        <h5 class="mb-0"><i class="fas fa-question-circle me-2"></i>Font Awesome İkon Örnekleri</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <strong>Sosyal Medya İkonları:</strong>
                <ul class="small">
                    <li><code>fab fa-facebook-f</code> - Facebook</li>
                    <li><code>fab fa-instagram</code> - Instagram</li>
                    <li><code>fab fa-twitter</code> - Twitter</li>
                    <li><code>fab fa-linkedin-in</code> - LinkedIn</li>
                    <li><code>fab fa-youtube</code> - YouTube</li>
                    <li><code>fab fa-tiktok</code> - TikTok</li>
                    <li><code>fab fa-whatsapp</code> - WhatsApp</li>
                </ul>
            </div>
            <div class="col-md-6">
                <strong>İletişim İkonları:</strong>
                <ul class="small">
                    <li><code>fas fa-phone</code> - Telefon</li>
                    <li><code>fas fa-envelope</code> - Email</li>
                    <li><code>fas fa-map-marker-alt</code> - Adres</li>
                    <li><code>fas fa-globe</code> - Web Sitesi</li>
                    <li><code>fas fa-clock</code> - Saat</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
