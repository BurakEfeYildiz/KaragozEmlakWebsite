<?php
/**
 * Admin Panel - Blog Yazıları Listesi
 */

session_start();
require_once __DIR__ . '/../loader.php';
require_once __DIR__ . '/../controllers/BlogController.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Blog Yönetimi';
$current_page = 'blog';

// Sayfa numarasını al
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// BlogController başlat
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$blogController = new BlogController($conn);
$result = $blogController->index($page, ITEMS_PER_PAGE);

$posts = $result['posts'];
$total = $result['total'];
$totalPages = $result['totalPages'];

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-newspaper me-2"></i>Blog Yönetimi
        </h1>
        <p class="text-muted">Toplam <?php echo $total; ?> blog yazısı</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?php echo ADMIN_URL; ?>blog/create.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Yeni Yazı Ekle
        </a>
    </div>
</div>

<!-- Alert Messages -->
<div id="alert-container"></div>

<?php if (empty($posts)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Henüz blog yazısı eklenmemiştir</h5>
            <p class="text-muted mb-3">Yeni yazı eklemek için aşağıdaki butona tıklayın</p>
            <a href="<?php echo ADMIN_URL; ?>blog/create.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>İlk Yazı'yı Ekle
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th>Başlık</th>
                        <th>Kategori</th>
                        <th>Yorum</th>
                        <th>Tarih</th>
                        <th>Durum</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars(substr($post['title'], 0, 40)); ?></strong>
                                <?php if (strlen($post['title']) > 40): ?>
                                    ...
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo htmlspecialchars($post['category_name'] ?? 'Diğer'); ?>
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">
                                    <i class="fas fa-comments me-1"></i>
                                    <?php 
                                    $commentCount = $conn->query("SELECT COUNT(*) as count FROM testimonials_blog WHERE blog_id = {$post['id']} AND is_active = 1")->fetch_assoc();
                                    echo $commentCount['count'];
                                    ?>
                                </small>
                            </td>
                            <td>
                                <small><?php echo date('d.m.Y', strtotime($post['date'])); ?></small>
                            </td>
                            <td>
                                <?php if ($post['is_published']): ?>
                                    <span class="badge bg-success">Yayında</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Taslak</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo ADMIN_URL; ?>blog/edit.php?id=<?php echo $post['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary" title="Düzenle">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo ADMIN_URL; ?>blog/show.php?id=<?php echo $post['id']; ?>" 
                                       class="btn btn-sm btn-outline-info" title="Detay">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="javascript:void(0)" onclick="deleteBlog(<?php echo $post['id']; ?>)" 
                                       class="btn btn-sm btn-outline-danger" title="Sil">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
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

<script>
function deleteBlog(id) {
    if (confirm('Bu yazıyı silmek istediğinizden emin misiniz?')) {
        // Silme işlemini AJAX ile gönder
        fetch('<?php echo ADMIN_URL; ?>api/blog/delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessAlert('Blog yazısı başarıyla silindi');
                setTimeout(() => location.reload(), 1500);
            } else {
                showErrorAlert(data.error || 'Blog yazısı silinemedi');
            }
        });
    }
}
</script>

<?php
require_once __DIR__ . '/../views/layouts/footer.php';
?>
