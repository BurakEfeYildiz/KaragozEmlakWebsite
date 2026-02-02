<?php
session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Yorum Yönetimi';
$current_page = 'testimonials';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8');

$error = '';
$success = '';

// Yorum onayla
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    if ($conn->query("UPDATE testimonials_blog SET is_active = 1 WHERE id = $id")) {
        $success = 'Yorum onaylandı';
    } else {
        $error = 'Yorum onaylanamadı';
    }
}

// Yorum reddet
if (isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    if ($conn->query("UPDATE testimonials_blog SET is_active = 0 WHERE id = $id")) {
        $success = 'Yorum reddedildi';
    } else {
        $error = 'Yorum reddedilemedi';
    }
}

// Yorum sil
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM testimonials_blog WHERE id = $id")) {
        $success = 'Yorum silindi';
    } else {
        $error = 'Yorum silinemedi';
    }
}

$filter = $_GET['filter'] ?? 'all';
$where = '';
if ($filter === 'pending') {
    $where = 'WHERE tb.is_active = 0';
} elseif ($filter === 'approved') {
    $where = 'WHERE tb.is_active = 1';
}

$comments = $conn->query("SELECT tb.*, bp.title as blog_title FROM testimonials_blog tb LEFT JOIN blog_posts bp ON tb.blog_id = bp.id $where ORDER BY tb.created_at DESC");

require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-comments me-2"></i>Yorumlar
        </h1>
        <p class="text-muted">Toplam <?php echo $comments->num_rows; ?> yorum</p>
    </div>
    <div class="col-md-4 text-end">
        <div class="btn-group">
            <a href="?filter=all" class="btn btn-sm <?php echo $filter === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">Tümü</a>
            <a href="?filter=pending" class="btn btn-sm <?php echo $filter === 'pending' ? 'btn-primary' : 'btn-outline-primary'; ?>">Bekleyen</a>
            <a href="?filter=approved" class="btn btn-sm <?php echo $filter === 'approved' ? 'btn-primary' : 'btn-outline-primary'; ?>">Onaylı</a>
        </div>
    </div>
</div>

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

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Yazan</th>
                    <th>Blog</th>
                    <th>Yorum</th>
                    <th>Tarih</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($comment = $comments->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($comment['name']); ?></strong><br>
                            <small><?php echo htmlspecialchars($comment['email']); ?></small>
                        </td>
                        <td><small><?php echo htmlspecialchars($comment['blog_title'] ?? '-'); ?></small></td>
                        <td><small><?php echo htmlspecialchars(substr($comment['content'], 0, 50)); ?>...</small></td>
                        <td><small><?php echo date('d.m.Y H:i', strtotime($comment['created_at'])); ?></small></td>
                        <td>
                            <?php if ($comment['is_active']): ?>
                                <span class="badge bg-success">Onaylı</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Bekliyor</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <?php if (!$comment['is_active']): ?>
                                    <a href="?approve=<?php echo $comment['id']; ?>" class="btn btn-outline-success" title="Onayla">
                                        <i class="fas fa-check"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="?reject=<?php echo $comment['id']; ?>" class="btn btn-outline-warning" title="Reddet">
                                        <i class="fas fa-ban"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $comment['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Bu yorumu silmek istediğinizden emin misiniz?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
