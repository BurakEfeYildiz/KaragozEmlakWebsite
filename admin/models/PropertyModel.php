<?php
/**
 * Property Model - Emlak/Gayrimenkul Yönetimi
 */

class PropertyModel extends Model
{
    protected $table = 'properties';

    /**
     * Tüm gayrimenkuller (ilişkilerle birlikte)
     */
    public function getAllWithRelations($limit = null, $offset = 0)
    {
        $sql = "SELECT p.*, 
                pt.name as property_type_name,
                c.name as city_name,
                d.name as district_name,
                n.name as neighborhood_name
                FROM {$this->table} p
                LEFT JOIN property_types pt ON p.property_type_id = pt.id
                LEFT JOIN cities c ON p.city_id = c.id
                LEFT JOIN districts d ON p.district_id = d.id
                LEFT JOIN neighborhoods n ON p.neighborhood_id = n.id
                ORDER BY p.updated_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT {$offset}, {$limit}";
        }

        $result = $this->conn->query($sql);
        
        if (!$result) {
            return [];
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        return $data;
    }

    /**
     * Gayrimenkul detayını getir (ilişkilerle birlikte)
     */
    public function getByIdWithRelations($id)
    {
        $sql = "SELECT p.*, 
                pt.name as property_type_name,
                c.name as city_name,
                d.name as district_name,
                n.name as neighborhood_name
                FROM {$this->table} p
                LEFT JOIN property_types pt ON p.property_type_id = pt.id
                LEFT JOIN cities c ON p.city_id = c.id
                LEFT JOIN districts d ON p.district_id = d.id
                LEFT JOIN neighborhoods n ON p.neighborhood_id = n.id
                WHERE p.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Gayrimenkul özelliklerini getir
     */
    public function getFeatures($propertyId)
    {
        $sql = "SELECT f.id, f.name FROM features f
                INNER JOIN property_features pf ON f.id = pf.feature_id
                WHERE pf.property_id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $propertyId);
        $stmt->execute();
        $result = $stmt->get_result();

        $features = [];
        while ($row = $result->fetch_assoc()) {
            $features[] = $row;
        }

        return $features;
    }

    /**
     * Gayrimenkul özelliği ekle
     */
    public function addFeature($propertyId, $featureId)
    {
        $sql = "INSERT INTO property_features (property_id, feature_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $propertyId, $featureId);
        
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Gayrimenkul özelliği sil
     */
    public function deleteFeature($propertyId, $featureId)
    {
        $sql = "DELETE FROM property_features WHERE property_id = ? AND feature_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $propertyId, $featureId);
        
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Tüm özellikleri sil (gayrimenkul silindiğinde)
     */
    public function deleteAllFeatures($propertyId)
    {
        $sql = "DELETE FROM property_features WHERE property_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $propertyId);
        
        return $stmt->execute();
    }

    /**
     * Slug'a göre kontrol et (benzersizlik)
     */
    public function checkSlugExists($slug, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE slug = ?";
        
        if ($excludeId) {
            $sql .= " AND id != ?";
        }

        $stmt = $this->conn->prepare($sql);
        
        if ($excludeId) {
            $stmt->bind_param("si", $slug, $excludeId);
        } else {
            $stmt->bind_param("s", $slug);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['count'] > 0;
    }

    /**
     * Duruma göre gayrimenkuller
     */
    public function getByStatus($status, $limit = null, $offset = 0)
    {
        return $this->getWhere("status = '{$status}'", $limit, $offset, 'updated_at DESC');
    }

    /**
     * Tipe göre gayrimenkuller
     */
    public function getByType($typeId, $limit = null, $offset = 0)
    {
        return $this->getWhere("property_type_id = {$typeId}", $limit, $offset, 'updated_at DESC');
    }

    /**
     * Gayrimenkulün resimlerini getir
     */
    public function getImages($propertyId)
    {
        $sql = "SELECT * FROM property_images WHERE property_id = ? ORDER BY position ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $propertyId);
        $stmt->execute();
        $result = $stmt->get_result();

        $images = [];
        while ($row = $result->fetch_assoc()) {
            $images[] = $row;
        }

        return $images;
    }

    /**
     * Resim ekle
     */
    public function addImage($propertyId, $imagePath, $altText = '', $isFeatured = 0, $position = 0)
    {
        $sql = "INSERT INTO property_images (property_id, image_path, alt_text, is_featured, position) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issii", $propertyId, $imagePath, $altText, $isFeatured, $position);
        
        if ($stmt->execute()) {
            return ['success' => true, 'id' => $this->conn->insert_id];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Resmi sil
     */
    public function deleteImage($imageId)
    {
        $sql = "DELETE FROM property_images WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $imageId);
        
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Öne çıkan resim ayarla
     */
    public function setFeaturedImage($propertyId, $imageId)
    {
        // Önce tüm resimlerin featured'ını kaldır
        $sql1 = "UPDATE property_images SET is_featured = 0 WHERE property_id = ?";
        $stmt1 = $this->conn->prepare($sql1);
        $stmt1->bind_param("i", $propertyId);
        $stmt1->execute();

        // Seçili resmi featured yap
        $sql2 = "UPDATE property_images SET is_featured = 1 WHERE id = ? AND property_id = ?";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bind_param("ii", $imageId, $propertyId);
        
        if ($stmt2->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt2->error];
        }
    }

    /**
     * Resimleri sırala
     */
    public function reorderImages($orders)
    {
        foreach ($orders as $id => $position) {
            $sql = "UPDATE property_images SET position = ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $position, $id);
            $stmt->execute();
        }
        return ['success' => true];
    }
}
?>
