<?php
session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Newsletter Yönetimi';
$current_page = 'newsletter';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8');

$error = '';
$success = '';

// Abone sil
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM newsletter_subscribers WHERE id = $id")) {
        $success = 'Abone silindi';
    } else {
        $error = 'Abone silinemedi';
    }
}

// CSV dışa aktar
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=newsletter_subscribers.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Email', 'Tarih']);

    $subs = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC");
    while ($row = $subs->fetch_assoc()) {
        fputcsv($output, [$row['id'], $row['email'], $row['created_at']]);
    }

    fclose($output);
    exit();
}

$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * ITEMS_PER_PAGE;

$total_result = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers");
$total = $total_result->fetch_assoc()['count'];
$totalPages = ceil($total / ITEMS_PER_PAGE);

$subscribers = $conn->query("SELECT * FROM newsletter_subscribers ORDER BY created_at DESC LIMIT $offset, " . ITEMS_PER_PAGE);

require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-envelope me-2"></i>Newsletter
        </h1>
        <p class="text-muted">Toplam <?php echo $total; ?> abone</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="?export=csv" class="btn btn-success">
            <i class="fas fa-download me-2"></i>CSV İndir
        </a>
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
                    <th>Email</th>
                    <th>Tarih</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($sub = $subscribers->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($sub['email']); ?></strong></td>
                        <td><small><?php echo date('d.m.Y H:i', strtotime($sub['created_at'])); ?></small></td>
                        <td>
                            <a href="?delete=<?php echo $sub['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bu aboneyi silmek istediğinizden emin misiniz?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($totalPages > 1): ?>
    <nav aria-label="Sayfalama" class="mt-4">
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=1">İlk</a></li>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?>">Önceki</a></li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                    <li class="page-item active"><span class="page-link"><?php echo $i; ?></span></li>
                <?php else: ?>
                    <li class="page-item"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Sonraki</a></li>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $totalPages; ?>">Son</a></li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
