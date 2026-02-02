<?php
/**
 * Admin Paneli - Dashboard
 */

session_start();

require_once __DIR__ . '/loader.php';

// Veritabanı bağlantısı
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('Veritabanı bağlantısı başarısız: ' . $conn->connect_error);
}

$conn->set_charset('utf8');

// AuthController kontrol et
require_once __DIR__ . '/controllers/AuthController.php';

if (!AuthController::isLoggedIn()) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

// Sayfa bilgileri
$page_title = 'Dashboard';
$current_page = 'dashboard';

// İstatistikleri getir
$stats = [];

// Gayrimenkul sayısı
$result = $conn->query("SELECT COUNT(*) as count FROM properties");
$stats['properties'] = $result->fetch_assoc()['count'];

// Blog yazı sayısı
$result = $conn->query("SELECT COUNT(*) as count FROM blog_posts");
$stats['blog_posts'] = $result->fetch_assoc()['count'];

// Proje sayısı
$result = $conn->query("SELECT COUNT(*) as count FROM projects");
$stats['projects'] = $result->fetch_assoc()['count'];

// Hizmet sayısı
$result = $conn->query("SELECT COUNT(*) as count FROM services");
$stats['services'] = $result->fetch_assoc()['count'];

// Onay bekleyen yorumlar
$result = $conn->query("SELECT COUNT(*) as count FROM testimonials_blog WHERE is_active = 0");
$stats['pending_comments'] = $result->fetch_assoc()['count'];

// Newsletter abone sayısı
$result = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers");
$stats['newsletter_subscribers'] = $result->fetch_assoc()['count'];

// Son eklenen gayrimenkuller
$result = $conn->query("SELECT p.*, pt.name as property_type_name FROM properties p 
                        LEFT JOIN property_types pt ON p.property_type_id = pt.id 
                        ORDER BY p.created_at DESC LIMIT 5");
$recent_properties = [];
while ($row = $result->fetch_assoc()) {
    $recent_properties[] = $row;
}

// Son eklenen blog yazıları
$result = $conn->query("SELECT bp.*, bc.name as category_name FROM blog_posts bp 
                        LEFT JOIN blog_categories bc ON bp.category_id = bc.id 
                        ORDER BY bp.date DESC LIMIT 5");
$recent_posts = [];
while ($row = $result->fetch_assoc()) {
    $recent_posts[] = $row;
}

// Header dahil et
require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- Page Header -->
<div class="content-header">
    <div>
        <h1 class="mb-1">
            <i class="fas fa-chart-line me-2"></i>Dashboard
        </h1>
        <p class="text-muted mb-0">Yönetim panelinde hoş geldiniz</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-5">
    <!-- Gayrimenkuller -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card primary">
            <div class="stat-card-label">Gayrimenkuller</div>
            <div class="stat-card-value"><?php echo $stats['properties']; ?></div>
            <a href="<?php echo ADMIN_URL; ?>properties/" class="btn btn-sm btn-primary mt-2 w-100">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Blog Yazıları -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card success">
            <div class="stat-card-label">Blog Yazıları</div>
            <div class="stat-card-value"><?php echo $stats['blog_posts']; ?></div>
            <a href="<?php echo ADMIN_URL; ?>blog/" class="btn btn-sm btn-success mt-2 w-100">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Projeler -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card" style="border-left-color: #06b6d4;">
            <div class="stat-card-label">Projeler</div>
            <div class="stat-card-value"><?php echo $stats['projects']; ?></div>
            <a href="<?php echo ADMIN_URL; ?>projects/" class="btn btn-sm mt-2 w-100" style="background-color: #06b6d4; color: white; border: none;">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Hizmetler -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card warning">
            <div class="stat-card-label">Hizmetler</div>
            <div class="stat-card-value"><?php echo $stats['services']; ?></div>
            <a href="<?php echo ADMIN_URL; ?>services/" class="btn btn-sm btn-warning mt-2 w-100">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Onay Bekleyen Yorumlar -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card danger">
            <div class="stat-card-label">Onay Beklemede</div>
            <div class="stat-card-value"><?php echo $stats['pending_comments']; ?></div>
            <a href="<?php echo ADMIN_URL; ?>testimonials/" class="btn btn-sm btn-danger mt-2 w-100">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>

    <!-- Newsletter -->
    <div class="col-6 col-md-4 col-lg-2">
        <div class="stat-card" style="border-left-color: #8b5cf6;">
            <div class="stat-card-label">Newsletter</div>
            <div class="stat-card-value"><?php echo $stats['newsletter_subscribers']; ?></div>
            <a href="<?php echo ADMIN_URL; ?>newsletter/" class="btn btn-sm mt-2 w-100" style="background-color: #8b5cf6; color: white; border: none;">
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Son Gayrimenkuller -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-building me-2"></i>Son Eklenen Gayrimenkuller
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Başlık</th>
                                <th>Tip</th>
                                <th>Durum</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_properties)): ?>
                                <?php foreach ($recent_properties as $property): ?>
                                    <tr>
                                        <td>
                                            <small><?php echo htmlspecialchars(substr($property['title'], 0, 30)); ?>...</small>
                                        </td>
                                        <td>
                                            <small class="badge bg-info"><?php echo htmlspecialchars($property['property_type_name']); ?></small>
                                        </td>
                                        <td>
                                            <small>
                                                <?php if ($property['status'] == 'satılık'): ?>
                                                    <span class="badge bg-success">Satılık</span>
                                                <?php elseif ($property['status'] == 'kiralık'): ?>
                                                    <span class="badge bg-warning">Kiralık</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary"><?php echo $property['status']; ?></span>
                                                <?php endif; ?>
                                            </small>
                                        </td>
                                        <td>
                                            <a href="<?php echo ADMIN_URL; ?>properties/edit.php?id=<?php echo $property['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Düzenle">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Henüz gayrimenkul eklenmemiştir</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Son Blog Yazıları -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-newspaper me-2"></i>Son Eklenen Blog Yazıları
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Başlık</th>
                                <th>Kategori</th>
                                <th>Tarih</th>
                                <th>İşlem</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_posts)): ?>
                                <?php foreach ($recent_posts as $post): ?>
                                    <tr>
                                        <td>
                                            <small><?php echo htmlspecialchars(substr($post['title'], 0, 30)); ?>...</small>
                                        </td>
                                        <td>
                                            <small class="badge bg-info"><?php echo htmlspecialchars($post['category_name'] ?? 'Diğer'); ?></small>
                                        </td>
                                        <td>
                                            <small><?php echo date('d.m.Y', strtotime($post['date'])); ?></small>
                                        </td>
                                        <td>
                                            <a href="<?php echo ADMIN_URL; ?>blog/edit.php?id=<?php echo $post['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Düzenle">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Henüz blog yazısı eklenmemiştir</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Footer dahil et
require_once __DIR__ . '/views/layouts/footer.php';
?>
