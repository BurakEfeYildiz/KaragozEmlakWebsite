<?php
/**
 * User Model - Kullanıcı Yönetimi
 */

class UserModel extends Model
{
    protected $table = 'admin_users';

    /**
     * Email'e göre kullanıcı getir
     */
    public function getByEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    /**
     * Username'e göre kullanıcı getir
     */
    public function getByUsername($username)
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
    }

    /**
     * Kullanıcı oluştur
     */
    public function createUser($data)
    {
        // Şifreyi hash et
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->create($data);
    }

    /**
     * Şifreyi doğrula
     */
    public function verifyPassword($id, $password)
    {
        $user = $this->getById($id);
        
        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password']);
    }

    /**
     * Şifreyi güncelle
     */
    public function updatePassword($id, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        return $this->updateField($id, 'password', $hashedPassword);
    }

    /**
     * Email benzersiz mi kontrol et
     */
    public function emailExists($email, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = ?";
        
        if ($excludeId) {
            $sql .= " AND id != ?";
        }

        $stmt = $this->conn->prepare($sql);
        
        if ($excludeId) {
            $stmt->bind_param("si", $email, $excludeId);
        } else {
            $stmt->bind_param("s", $email);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['count'] > 0;
    }

    /**
     * Username benzersiz mi kontrol et
     */
    public function usernameExists($username, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE username = ?";
        
        if ($excludeId) {
            $sql .= " AND id != ?";
        }

        $stmt = $this->conn->prepare($sql);
        
        if ($excludeId) {
            $stmt->bind_param("si", $username, $excludeId);
        } else {
            $stmt->bind_param("s", $username);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['count'] > 0;
    }

    /**
     * Aktif kullanıcıları getir
     */
    public function getActive($limit = null, $offset = 0)
    {
        return $this->getWhere("is_active = 1", $limit, $offset, 'created_at DESC');
    }
}
?>
