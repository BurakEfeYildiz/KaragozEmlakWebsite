<?php
/**
 * Project Model - Proje Yönetimi
 */

class ProjectModel extends Model
{
    protected $table = 'projects';

    /**
     * Tüm projeler (kategoriler ile)
     */
    public function getAllWithCategory($limit = null, $offset = 0)
    {
        $sql = "SELECT p.*, c.name as category_name
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.id DESC";
        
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
     * Projeyi kategorisi ile getir
     */
    public function getByIdWithCategory($id)
    {
        $sql = "SELECT p.*, c.name as category_name
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->num_rows > 0 ? $result->fetch_assoc() : null;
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
     * Kategoriye göre projeler
     */
    public function getByCategory($categoryId, $limit = null, $offset = 0)
    {
        return $this->getWhere("category_id = {$categoryId}", $limit, $offset, 'id DESC');
    }
}
?>
