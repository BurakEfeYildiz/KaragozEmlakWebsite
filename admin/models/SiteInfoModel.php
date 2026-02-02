<?php
/**
 * Site Info Model - Site Bilgileri Yönetimi
 */

class SiteInfoModel extends Model
{
    protected $table = 'site_info';

    /**
     * En son site bilgisini getir
     */
    public function getLatest()
    {
        $result = $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC LIMIT 1");
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }

        return null;
    }

    /**
     * Sosyal medya bağlantılarını getir
     */
    public function getSocialLinks()
    {
        $sql = "SELECT * FROM site_social_links ORDER BY position ASC";
        $result = $this->conn->query($sql);

        $links = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $links[] = $row;
            }
        }

        return $links;
    }

    /**
     * Aktif sosyal medya bağlantılarını getir
     */
    public function getActiveSocialLinks()
    {
        $sql = "SELECT * FROM site_social_links WHERE is_active = 1 ORDER BY position ASC";
        $result = $this->conn->query($sql);

        $links = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $links[] = $row;
            }
        }

        return $links;
    }

    /**
     * Sosyal medya bağlantısı ekle
     */
    public function addSocialLink($data)
    {
        $sql = "INSERT INTO site_social_links (platform, url, icon_class, position, is_active) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $data['platform'], $data['url'], $data['icon_class'], 
                         $data['position'], $data['is_active']);
        
        if ($stmt->execute()) {
            return ['success' => true, 'id' => $this->conn->insert_id];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Sosyal medya bağlantısı güncelle
     */
    public function updateSocialLink($id, $data)
    {
        $sql = "UPDATE site_social_links SET platform = ?, url = ?, icon_class = ?, 
                position = ?, is_active = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiii", $data['platform'], $data['url'], $data['icon_class'], 
                         $data['position'], $data['is_active'], $id);
        
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Sosyal medya bağlantısı sil
     */
    public function deleteSocialLink($id)
    {
        $sql = "DELETE FROM site_social_links WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }
}
?>
