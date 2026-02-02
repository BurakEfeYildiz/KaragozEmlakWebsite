<?php
/**
 * Service Model - Hizmet Yönetimi
 */

class ServiceModel extends Model
{
    protected $table = 'services';

    /**
     * Hizmet özelliklerini getir
     */
    public function getFeatures($serviceId)
    {
        $sql = "SELECT * FROM service_features WHERE service_id = ? ORDER BY position ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $serviceId);
        $stmt->execute();
        $result = $stmt->get_result();

        $features = [];
        while ($row = $result->fetch_assoc()) {
            $features[] = $row;
        }

        return $features;
    }

    /**
     * Hizmet özelliği ekle
     */
    public function addFeature($serviceId, $featureName, $position)
    {
        $sql = "INSERT INTO service_features (service_id, name, position) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isi", $serviceId, $featureName, $position);
        
        if ($stmt->execute()) {
            return ['success' => true, 'id' => $this->conn->insert_id];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Hizmet özelliği güncelle
     */
    public function updateFeature($featureId, $featureName, $position)
    {
        $sql = "UPDATE service_features SET name = ?, position = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $featureName, $position, $featureId);
        
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false, 'error' => $stmt->error];
        }
    }

    /**
     * Hizmet özelliği sil
     */
    public function deleteFeature($featureId)
    {
        $sql = "DELETE FROM service_features WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $featureId);
        
        return $stmt->execute();
    }

    /**
     * Slug kontrol et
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
     * Konuma göre sırala
     */
    public function reorder($orders)
    {
        foreach ($orders as $id => $position) {
            $this->updateField($id, 'position', $position);
        }
        return ['success' => true];
    }
}
?>
