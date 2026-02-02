<?php
/**
 * Auth Controller - Kimlik Doğrulama
 */

class AuthController
{
    private $userModel;
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
        require_once __DIR__ . '/../models/Model.php';
        require_once __DIR__ . '/../models/UserModel.php';
        $this->userModel = new UserModel($conn);
    }

    /**
     * Login sayfasını göster
     */
    public function loginPage()
    {
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->login($_POST['username'] ?? '', $_POST['password'] ?? '');
            
            if ($result['success']) {
                header('Location: ' . ADMIN_URL . 'dashboard.php');
                exit();
            } else {
                $error = $result['error'];
            }
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Login işlemi
     */
    public function login($username, $password)
    {
        // Doğrulama
        if (empty($username) || empty($password)) {
            return ['success' => false, 'error' => 'Kullanıcı adı ve şifre gereklidir'];
        }

        // Kullanıcıyı bul
        $user = $this->userModel->getByUsername($username);

        if (!$user) {
            return ['success' => false, 'error' => 'Kullanıcı bulunamadı'];
        }

        // Şifreyi doğrula
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'error' => 'Şifre yanlış'];
        }

        // Aktif kontrol et
        if ($user['is_active'] == 0) {
            return ['success' => false, 'error' => 'Bu hesap deaktif edilmiştir'];
        }

        // Session oluştur
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_name'] = $user['full_name'];
        $_SESSION['admin_email'] = $user['email'];
        $_SESSION['admin_role'] = $user['role'];

        // Son giriş zamanını güncelle
        $this->userModel->updateField($user['id'], 'last_login', date('Y-m-d H:i:s'));

        return ['success' => true];
    }

    /**
     * Logout
     */
    public function logout()
    {
        session_destroy();
        header('Location: ' . ADMIN_URL . 'index.php');
        exit();
    }

    /**
     * Register sayfasını göster
     */
    public function registerPage()
    {
        // Sadece admin'ler kayıt oluşturabilir
        if (!isset($_SESSION['admin_id'])) {
            header('Location: ' . ADMIN_URL . 'index.php');
            exit();
        }

        if ($_SESSION['admin_role'] !== ROLE_ADMIN) {
            die('Bu işlem için yetkiniz yok');
        }

        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = $this->register($_POST);
            
            if ($result['success']) {
                $success = 'Kullanıcı başarıyla oluşturuldu';
            } else {
                $error = $result['error'];
            }
        }

        include __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Register işlemi
     */
    public function register($data)
    {
        // Doğrulama
        if (empty($data['username'] ?? '')) {
            return ['success' => false, 'error' => 'Kullanıcı adı gereklidir'];
        }

        if (empty($data['email'] ?? '')) {
            return ['success' => false, 'error' => 'Email gereklidir'];
        }

        if (empty($data['password'] ?? '')) {
            return ['success' => false, 'error' => 'Şifre gereklidir'];
        }

        if ($data['password'] !== ($data['password_confirm'] ?? '')) {
            return ['success' => false, 'error' => 'Şifreler eşleşmiyor'];
        }

        // Benzersizlik kontrolü
        if ($this->userModel->usernameExists($data['username'])) {
            return ['success' => false, 'error' => 'Bu kullanıcı adı zaten kullanılmaktadır'];
        }

        if ($this->userModel->emailExists($data['email'])) {
            return ['success' => false, 'error' => 'Bu email zaten kullanılmaktadır'];
        }

        // Kullanıcı oluştur
        $userData = [
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => $data['password'],
            'full_name' => $data['full_name'] ?? '',
            'role' => $data['role'] ?? ROLE_VIEWER,
            'is_active' => 1
        ];

        $result = $this->userModel->createUser($userData);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'Kullanıcı oluşturulamadı'];
        }

        return ['success' => true, 'id' => $result['id']];
    }

    /**
     * Şifre değiştir
     */
    public function changePassword($userId, $oldPassword, $newPassword)
    {
        // Eski şifreyi doğrula
        if (!$this->userModel->verifyPassword($userId, $oldPassword)) {
            return ['success' => false, 'error' => 'Eski şifre yanlış'];
        }

        // Yeni şifreyi ayarla
        $result = $this->userModel->updatePassword($userId, $newPassword);

        if ($result['success']) {
            return ['success' => true, 'message' => 'Şifre başarıyla değiştirildi'];
        } else {
            return ['success' => false, 'error' => 'Şifre değiştirilemedi'];
        }
    }

    /**
     * Yönetici oturum açmış mı kontrol et
     */
    public static function isLoggedIn()
    {
        return isset($_SESSION['admin_id']);
    }

    /**
     * Rol kontrol et
     */
    public static function hasRole($role)
    {
        if (!self::isLoggedIn()) {
            return false;
        }

        if ($_SESSION['admin_role'] === ROLE_ADMIN) {
            return true; // Admin her şeyi yapabilir
        }

        return $_SESSION['admin_role'] === $role;
    }

    /**
     * Admin kontrol et
     */
    public static function isAdmin()
    {
        return self::hasRole(ROLE_ADMIN);
    }
}
?>
