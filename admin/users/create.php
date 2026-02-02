<?php
/**
 * Admin Panel - Yeni Kullanıcı Ekle
 */

session_start();
require_once __DIR__ . '/../loader.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Yeni Kullanıcı Ekle';
$current_page = 'users';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die('Veritabanı hatası: ' . $conn->connect_error);
}
$conn->set_charset('utf8');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');
    $role = $_POST['role'] ?? ROLE_VIEWER;
    $allowed_roles = ['admin', 'editor', 'viewer'];
    if (!in_array($role, $allowed_roles, true)) {
        $role = 'viewer';
    }
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Kullanıcı adı, email ve şifre zorunludur';
    } elseif ($password !== $password_confirm) {
        $error = 'Şifreler eşleşmiyor';
    } else {
        $check = $conn->query("SELECT COUNT(*) as count FROM admin_users WHERE username = '$username' OR email = '$email'");
        $exists = $check->fetch_assoc()['count'];

        if ($exists > 0) {
            $error = 'Bu kullanıcı adı veya email zaten kullanılıyor';
        } else {
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            $sql = "INSERT INTO admin_users (username, email, password, full_name, role, is_active) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $username, $email, $hashed, $full_name, $role, $is_active);

            if ($stmt->execute()) {
                $success = 'Kullanıcı başarıyla eklendi';
                header("Refresh: 2; url=" . ADMIN_URL . "users/");
            } else {
                $error = 'Kullanıcı eklenemedi: ' . $stmt->error;
            }
        }
    }
}

require_once __DIR__ . '/../views/layouts/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 text-dark fw-bold">
            <i class="fas fa-user-plus me-2"></i>Yeni Kullanıcı Ekle
        </h1>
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
                        <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Ad Soyad">
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label">Kullanıcı Adı <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Şifre <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirm" class="form-label">Şifre Tekrar <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                        </div>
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
                        <option value="admin">Admin</option>
                        <option value="editor">Editor</option>
                        <option value="viewer" selected>Viewer</option>
                    </select>

                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                        <label class="form-check-label" for="is_active">Aktif</label>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-save me-2"></i>Kullanıcı Ekle
                    </button>
                    <a href="<?php echo ADMIN_URL; ?>users/" class="btn btn-secondary w-100">
                        <i class="fas fa-times me-2"></i>İptal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once __DIR__ . '/../views/layouts/footer.php'; ?>
