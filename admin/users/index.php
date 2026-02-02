<?php
session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Kullanıcı Yönetimi';
$current_page = 'users';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset('utf8');

$error = '';
$success = '';

// Kullanıcı sil
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    if ($id == $_SESSION['admin_id']) {
        $error = 'Kendinizi silemezsiniz';
    } else {
        if ($conn->query("DELETE FROM admin_users WHERE id = $id")) {
            $success = 'Kullanıcı başarıyla silindi';
        } else {
            $error = 'Kullanıcı silinemedi';
        }
    }
}

$users = $conn->query("SELECT * FROM admin_users ORDER BY created_at DESC");

require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-users me-2"></i>Kullanıcılar
        </h1>
        <p class="text-muted">Toplam <?php echo $users->num_rows; ?> kullanıcı</p>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?php echo ADMIN_URL; ?>users/create.php" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Yeni Kullanıcı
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
                    <th>Ad Soyad</th>
                    <th>Kullanıcı Adı</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Durum</th>
                    <th>Son Giriş</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($user['full_name']); ?></strong></td>
                        <td><small><?php echo htmlspecialchars($user['username']); ?></small></td>
                        <td><small><?php echo htmlspecialchars($user['email']); ?></small></td>
                        <td><span class="badge bg-info"><?php echo ucfirst($user['role']); ?></span></td>
                        <td>
                            <?php if ($user['is_active']): ?>
                                <span class="badge bg-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Pasif</span>
                            <?php endif; ?>
                        </td>
                        <td><small><?php echo $user['last_login'] ? date('d.m.Y H:i', strtotime($user['last_login'])) : '-'; ?></small></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo ADMIN_URL; ?>users/edit.php?id=<?php echo $user['id']; ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($user['id'] != $_SESSION['admin_id']): ?>
                                    <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Bu kullanıcıyı silmek istediğinizden emin misiniz?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
