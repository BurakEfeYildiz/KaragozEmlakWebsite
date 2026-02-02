<?php
/**
 * Admin Panel - Şehir, İlçe, Mahalle Yönetimi
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Konum Yönetimi';
$current_page = 'locations';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$error = '';
$success = '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'cities';

// ===== ŞEHİR İŞLEMLERİ =====
if ($tab === 'cities') {
    // Şehir ekle
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_city') {
        $name = trim($_POST['city_name'] ?? '');
        
        if (empty($name)) {
            $error = 'Şehir adı gereklidir';
        } else {
            // Slug oluştur
            $slug = strtolower(str_replace(' ', '-', $name));
            
            $sql = "INSERT INTO cities (name, slug) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $name, $slug);
            
            if ($stmt->execute()) {
                $success = 'Şehir başarıyla eklendi';
            } else {
                $error = 'Şehir eklenemedi: ' . $stmt->error;
            }
        }
    }
    
    // Şehir sil
    if (isset($_GET['delete_city'])) {
        $city_id = intval($_GET['delete_city']);
        
        // İlçe ve mahalleleri kontrol et
        $check = $conn->query("SELECT COUNT(*) as count FROM districts WHERE city_id = $city_id");
        $result = $check->fetch_assoc();
        
        if ($result['count'] > 0) {
            $error = 'Bu şehirde ilçeler var, önce ilçeleri silin';
        } else {
            $sql = "DELETE FROM cities WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $city_id);
            
            if ($stmt->execute()) {
                $success = 'Şehir başarıyla silindi';
            } else {
                $error = 'Şehir silinemedi';
            }
        }
    }
    
    $cities = $conn->query("SELECT * FROM cities ORDER BY name ASC");
}

// ===== İLÇE İŞLEMLERİ =====
elseif ($tab === 'districts') {
    // İlçe ekle
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_district') {
        $city_id = intval($_POST['city_id'] ?? 0);
        $name = trim($_POST['district_name'] ?? '');
        
        if ($city_id <= 0) {
            $error = 'Şehir seçimi gereklidir';
        } elseif (empty($name)) {
            $error = 'İlçe adı gereklidir';
        } else {
            // Slug oluştur
            $slug = strtolower(str_replace(' ', '-', $name));
            
            $sql = "INSERT INTO districts (city_id, name, slug) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iss", $city_id, $name, $slug);
            
            if ($stmt->execute()) {
                $success = 'İlçe başarıyla eklendi';
            } else {
                $error = 'İlçe eklenemedi: ' . $stmt->error;
            }
        }
    }
    
    // İlçe sil
    if (isset($_GET['delete_district'])) {
        $district_id = intval($_GET['delete_district']);
        
        // Mahalle ve gayrimenkul kontrol et
        $check = $conn->query("SELECT COUNT(*) as count FROM neighborhoods WHERE district_id = $district_id");
        $result = $check->fetch_assoc();
        
        if ($result['count'] > 0) {
            $error = 'Bu ilçede mahalleler var, önce mahalleleri silin';
        } else {
            $check_properties = $conn->query("SELECT COUNT(*) as count FROM properties WHERE district_id = $district_id");
            $result_properties = $check_properties->fetch_assoc();
            
            if ($result_properties['count'] > 0) {
                $error = 'Bu ilçede gayrimenkuller var, silemezsiniz';
            } else {
                $sql = "DELETE FROM districts WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("i", $district_id);
                
                if ($stmt->execute()) {
                    $success = 'İlçe başarıyla silindi';
                } else {
                    $error = 'İlçe silinemedi';
                }
            }
        }
    }
    
    $cities_list = $conn->query("SELECT * FROM cities ORDER BY name ASC");
    $districts = $conn->query("SELECT d.*, c.name as city_name FROM districts d LEFT JOIN cities c ON d.city_id = c.id ORDER BY c.name ASC, d.name ASC");
}

// ===== MAHALLE İŞLEMLERİ =====
elseif ($tab === 'neighborhoods') {
    // Mahalle ekle
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_neighborhood') {
        $district_id = intval($_POST['district_id'] ?? 0);
        $name = trim($_POST['neighborhood_name'] ?? '');
        
        if ($district_id <= 0) {
            $error = 'İlçe seçimi gereklidir';
        } elseif (empty($name)) {
            $error = 'Mahalle adı gereklidir';
        } else {
            // Slug oluştur
            $slug = strtolower(str_replace(' ', '-', $name));
            
            $sql = "INSERT INTO neighborhoods (district_id, name, slug) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iss", $district_id, $name, $slug);
            
            if ($stmt->execute()) {
                $success = 'Mahalle başarıyla eklendi';
            } else {
                $error = 'Mahalle eklenemedi: ' . $stmt->error;
            }
        }
    }
    
    // Mahalle sil
    if (isset($_GET['delete_neighborhood'])) {
        $neighborhood_id = intval($_GET['delete_neighborhood']);
        
        // Gayrimenkul kontrol et
        $check = $conn->query("SELECT COUNT(*) as count FROM properties WHERE neighborhood_id = $neighborhood_id");
        $result = $check->fetch_assoc();
        
        if ($result['count'] > 0) {
            $error = 'Bu mahallede gayrimenkuller var, silemezsiniz';
        } else {
            $sql = "DELETE FROM neighborhoods WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $neighborhood_id);
            
            if ($stmt->execute()) {
                $success = 'Mahalle başarıyla silindi';
            } else {
                $error = 'Mahalle silinemedi';
            }
        }
    }
    
    $districts_list = $conn->query("SELECT * FROM districts ORDER BY name ASC");
    $neighborhoods = $conn->query("SELECT n.*, d.name as district_name, c.name as city_name FROM neighborhoods n LEFT JOIN districts d ON n.district_id = d.id LEFT JOIN cities c ON d.city_id = c.id ORDER BY c.name ASC, d.name ASC, n.name ASC");
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-map-marker-alt me-2"></i>Konum Yönetimi
        </h1>
        <p class="text-muted">Şehir, İlçe ve Mahalle yönetimi</p>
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

<!-- Tabs -->
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item">
        <a class="nav-link <?php echo ($tab === 'cities') ? 'active' : ''; ?>" href="?tab=cities">
            <i class="fas fa-city me-1"></i>Şehirler
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($tab === 'districts') ? 'active' : ''; ?>" href="?tab=districts">
            <i class="fas fa-map me-1"></i>İlçeler
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php echo ($tab === 'neighborhoods') ? 'active' : ''; ?>" href="?tab=neighborhoods">
            <i class="fas fa-home me-1"></i>Mahalleler
        </a>
    </li>
</ul>

<!-- ===== ŞEHİRLER SEKMESI ===== -->
<?php if ($tab === 'cities'): ?>
<div class="row g-4">
    <!-- Şehir Ekle Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Yeni Şehir Ekle</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add_city">
                    
                    <div class="mb-3">
                        <label for="city_name" class="form-label">Şehir Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="city_name" name="city_name" placeholder="Örn: İzmir" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Ekle
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Şehirler Listesi -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Şehirler</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Şehir Adı</th>
                                <th>İlçe Sayısı</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($city = $cities->fetch_assoc()): ?>
                                <?php 
                                $district_count = $conn->query("SELECT COUNT(*) as count FROM districts WHERE city_id = {$city['id']}")->fetch_assoc();
                                ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($city['name']); ?></strong></td>
                                    <td><span class="badge bg-secondary"><?php echo $district_count['count']; ?></span></td>
                                    <td>
                                        <a href="?tab=cities&delete_city=<?php echo $city['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Silmek istediğinizden emin misiniz?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== İLÇELER SEKMESI ===== -->
<?php elseif ($tab === 'districts'): ?>
<div class="row g-4">
    <!-- İlçe Ekle Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Yeni İlçe Ekle</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add_district">
                    
                    <div class="mb-3">
                        <label for="city_id" class="form-label">Şehir <span class="text-danger">*</span></label>
                        <select class="form-select" id="city_id" name="city_id" required>
                            <option value="">Şehir Seçin</option>
                            <?php 
                            $cities_list->data_seek(0);
                            while ($city = $cities_list->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $city['id']; ?>"><?php echo htmlspecialchars($city['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="district_name" class="form-label">İlçe Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="district_name" name="district_name" placeholder="Örn: Alsancak" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Ekle
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- İlçeler Listesi -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>İlçeler</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Şehir</th>
                                <th>İlçe Adı</th>
                                <th>Mahalle Sayısı</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($district = $districts->fetch_assoc()): ?>
                                <?php 
                                $neighborhood_count = $conn->query("SELECT COUNT(*) as count FROM neighborhoods WHERE district_id = {$district['id']}")->fetch_assoc();
                                ?>
                                <tr>
                                    <td><small><?php echo htmlspecialchars($district['city_name']); ?></small></td>
                                    <td><strong><?php echo htmlspecialchars($district['name']); ?></strong></td>
                                    <td><span class="badge bg-secondary"><?php echo $neighborhood_count['count']; ?></span></td>
                                    <td>
                                        <a href="?tab=districts&delete_district=<?php echo $district['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Silmek istediğinizden emin misiniz?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<!-- ===== MAHALLELER SEKMESI ===== -->
<?php elseif ($tab === 'neighborhoods'): ?>
<div class="row g-4">
    <!-- Mahalle Ekle Form -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-plus me-2"></i>Yeni Mahalle Ekle</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="action" value="add_neighborhood">
                    
                    <div class="mb-3">
                        <label for="district_id" class="form-label">İlçe <span class="text-danger">*</span></label>
                        <select class="form-select" id="district_id" name="district_id" required>
                            <option value="">İlçe Seçin</option>
                            <?php 
                            $districts_list->data_seek(0);
                            while ($district = $districts_list->fetch_assoc()): 
                            ?>
                                <option value="<?php echo $district['id']; ?>"><?php echo htmlspecialchars($district['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="neighborhood_name" class="form-label">Mahalle Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="neighborhood_name" name="neighborhood_name" placeholder="Örn: Alsancak Mahallesi" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Ekle
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Mahalleler Listesi -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Mahalleler</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Şehir</th>
                                <th>İlçe</th>
                                <th>Mahalle Adı</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($neighborhood = $neighborhoods->fetch_assoc()): ?>
                                <tr>
                                    <td><small><?php echo htmlspecialchars($neighborhood['city_name']); ?></small></td>
                                    <td><small><?php echo htmlspecialchars($neighborhood['district_name']); ?></small></td>
                                    <td><strong><?php echo htmlspecialchars($neighborhood['name']); ?></strong></td>
                                    <td>
                                        <a href="?tab=neighborhoods&delete_neighborhood=<?php echo $neighborhood['id']; ?>" 
                                           class="btn btn-sm btn-outline-danger" 
                                           onclick="return confirm('Silmek istediğinizden emin misiniz?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
