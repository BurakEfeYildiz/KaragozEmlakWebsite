<?php
/**
 * Admin Panel - Kullanıcı Düzenle
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Kullanıcı Düzenle';
$current_page = 'users';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: ' . ADMIN_URL . 'users/');
    exit();
}

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$user = $conn->query("SELECT * FROM admin_users WHERE id = $id");
if ($user->num_rows == 0) {
    header('Location: ' . ADMIN_URL . 'users/');
    exit();
}
$user = $user->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? ROLE_VIEWER;
    $allowed_roles = ['admin', 'editor', 'viewer'];
    if (!in_array($role, $allowed_roles, true)) {
        $role = 'viewer';
    }
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($email)) {
        $error = 'Kullanıcı adı ve email zorunludur';
    } else {
        $check = $conn->query("SELECT COUNT(*) as count FROM admin_users WHERE (username = '$username' OR email = '$email') AND id != $id");
        $exists = $check->fetch_assoc()['count'];

        if ($exists > 0) {
            $error = 'Bu kullanıcı adı veya email zaten kullanılıyor';
        } else {
            if (!empty($password)) {
                $hashed = password_hash($password, PASSWORD_BCRYPT);
                $sql = "UPDATE admin_users SET username = ?, email = ?, password = ?, full_name = ?, role = ?, is_active = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssii", $username, $email, $hashed, $full_name, $role, $is_active, $id);
            } else {
                $sql = "UPDATE admin_users SET username = ?, email = ?, full_name = ?, role = ?, is_active = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssii", $username, $email, $full_name, $role, $is_active, $id);
            }

            if ($stmt->execute()) {
                $success = 'Kullanıcı başarıyla güncellendi';
                $user = $conn->query("SELECT * FROM admin_users WHERE id = $id")->fetch_assoc();
            } else {
                $error = 'Güncelleme başarısız: ' . $stmt->error;
            }
        }
    }
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-user-edit me-2"></i>Kullanıcı Düzenle
        </h1>
        <p class="text-muted">ID: <?php echo $id; ?></p>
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

<form method="POST">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Kullanıcı Bilgileri</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Ad Soyad</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>">
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Kullanıcı Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Yeni Şifre (opsiyonel)</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted">Boş bırakırsanız şifre değişmez</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Yetki</h5>
                </div>
                <div class="card-body">
                    <label for="role" class="form-label">Rol</label>
                    <select class="form-select" id="role" name="role">
                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                        <option value="editor" <?php echo $user['role'] === 'editor' ? 'selected' : ''; ?>>Editor</option>
                        <option value="viewer" <?php echo $user['role'] === 'viewer' ? 'selected' : ''; ?>>Viewer</option>
                    </select>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?php echo $user['is_active'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Güncelle
                    </button>
                    <a href="<?php echo ADMIN_URL; ?>users/" class="btn btn-secondary w-100">
                        <i class="fas fa-arrow-left me-2"></i>Geri Dön
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
