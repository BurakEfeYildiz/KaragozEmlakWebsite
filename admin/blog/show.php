<?php
/**
 * Admin Panel - Blog Yazısı Detayı
 */

session_start();
require_once __DIR__ . '/../loader.php';
require_once __DIR__ . '/../controllers/BlogController.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Blog Yazısı Detayı';
$current_page = 'blog-show';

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
$result = $blogController->show($id);

if (!$result['success']) {
    header('Location: ' . ADMIN_URL . 'blog/');
    exit();
}

$post = $result['post'];

require_once __DIR__ . '/../views/layouts/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-eye me-2"></i><?php echo htmlspecialchars($post['title']); ?>
        </h1>
        <p class="text-muted">ID: <?php echo $id; ?></p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?php echo ADMIN_URL; ?>blog/edit.php?id=<?php echo $id; ?>" class="btn btn-primary me-2">
            <i class="fas fa-edit me-1"></i>Düzenle
        </a>
        <a href="<?php echo ADMIN_URL; ?>blog/" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Geri
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Sol Kolon - Resim ve İçerik -->
    <div class="col-lg-8">
        <!-- Resim -->
        <?php if ($post['image']): ?>
            <div class="card mb-4">
                <div class="card-body p-0">
                    <img src="<?php echo htmlspecialchars($post['image']); ?>" 
                         class="card-img-top" style="max-height: 400px; object-fit: cover;" 
                         alt="<?php echo htmlspecialchars($post['title']); ?>">
                </div>
            </div>
        <?php endif; ?>

        <!-- İçerik -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>İçerik</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p><strong>Başlık:</strong></p>
                    <h4><?php echo htmlspecialchars($post['title']); ?></h4>
                </div>

                <div class="mb-3">
                    <p><strong>Slug:</strong></p>
                    <p><code><?php echo htmlspecialchars($post['slug']); ?></code></p>
                </div>

                <hr>

                <div class="mb-3">
                    <p><strong>İçerik:</strong></p>
                    <div style="background-color: #f8f9fa; padding: 15px; border-radius: 8px;">
                        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                    </div>
                </div>

                <?php if ($post['tags']): ?>
                    <div class="mb-3">
                        <p><strong>Etiketler:</strong></p>
                        <div>
                            <?php 
                            $tags = array_filter(array_map('trim', explode(',', $post['tags'])));
                            foreach ($tags as $tag): 
                            ?>
                                <span class="badge bg-secondary me-2 mb-2"><?php echo htmlspecialchars($tag); ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Yorumlar -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-comments me-2"></i>Yorumlar (<?php echo $post['comment_count']; ?>)</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($post['comments'])): ?>
                    <?php foreach ($post['comments'] as $comment): ?>
                        <div class="mb-3 pb-3 border-bottom">
                            <p>
                                <strong><?php echo htmlspecialchars($comment['name']); ?></strong>
                                <br>
                                <small class="text-muted"><?php echo $comment['email']; ?></small>
                                <br>
                                <small class="text-muted"><?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?></small>
                            </p>
                            <p><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                            <small>
                                <?php if ($comment['is_active']): ?>
                                    <span class="badge bg-success">Onaylandı</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Bekleniyor</span>
                                <?php endif; ?>
                            </small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted text-center">Henüz yorum yok</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Sağ Kolon - Bilgiler -->
    <div class="col-lg-4">
        <!-- Kategori -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-folder me-2"></i>Kategori</h5>
            </div>
            <div class="card-body">
                <?php if ($post['category_name']): ?>
                    <p>
                        <span class="badge bg-info fs-6"><?php echo htmlspecialchars($post['category_name']); ?></span>
                    </p>
                <?php else: ?>
                    <p class="text-muted">Kategori seçilmemiş</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Durum -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-status me-2"></i>Durum</h5>
            </div>
            <div class="card-body">
                <?php if ($post['is_published']): ?>
                    <span class="badge bg-success fs-6">Yayında</span>
                <?php else: ?>
                    <span class="badge bg-warning fs-6">Taslak</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- İstatistikler -->
        <div class="card mb-4">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>İstatistikler</h5>
            </div>
            <div class="card-body">
                <p class="mb-2">
                    <small class="text-muted"><strong>Oluşturma Tarihi:</strong></small><br>
                    <small><?php echo date('d.m.Y H:i', strtotime($post['date'])); ?></small>
                </p>
                <p class="mb-2">
                    <small class="text-muted"><strong>Toplam Yorumlar:</strong></small><br>
                    <small><strong class="text-primary"><?php echo $post['comment_count']; ?></strong></small>
                </p>
                <p>
                    <small class="text-muted"><strong>ID:</strong></small><br>
                    <small><code><?php echo $id; ?></code></small>
                </p>
            </div>
        </div>

        <!-- İşlemler -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="fas fa-cog me-2"></i>İşlemler</h5>
            </div>
            <div class="card-body">
                <a href="<?php echo ADMIN_URL; ?>blog/edit.php?id=<?php echo $id; ?>" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-edit me-2"></i>Düzenle
                </a>
                <button class="btn btn-danger w-100" onclick="deleteBlog()">
                    <i class="fas fa-trash me-2"></i>Sil
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function deleteBlog() {
    if (confirm('Bu yazıyı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')) {
        fetch('<?php echo ADMIN_URL; ?>api/blog/delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: <?php echo $id; ?> })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccessAlert('Blog yazısı başarıyla silindi');
                setTimeout(() => location.href = '<?php echo ADMIN_URL; ?>blog/', 1500);
            } else {
                showErrorAlert(data.error || 'Blog yazısı silinemedi');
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
