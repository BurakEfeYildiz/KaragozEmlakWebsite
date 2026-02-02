<?php
/**
 * Blog Model - Blog Yazıları Yönetimi
 */

class BlogModel extends Model
{
    protected $table = 'blog_posts';

    /**
     * Tüm blog yazıları (kategoriler ile)
     */
    public function getAllWithCategory($limit = null, $offset = 0)
    {
        $sql = "SELECT bp.*, bc.name as category_name
                FROM {$this->table} bp
                LEFT JOIN blog_categories bc ON bp.category_id = bc.id
                ORDER BY bp.date DESC";
        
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
     * Blog yazısını detaylı getir
     */
    public function getByIdWithCategory($id)
    {
        $sql = "SELECT bp.*, bc.name as category_name
                FROM {$this->table} bp
                LEFT JOIN blog_categories bc ON bp.category_id = bc.id
                WHERE bp.id = ?";
        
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
     * Kategoriye göre yazılar
     */
    public function getByCategory($categoryId, $limit = null, $offset = 0)
    {
        return $this->getWhere("category_id = {$categoryId}", $limit, $offset, 'date DESC');
    }

    /**
     * Son yazılar
     */
    public function getRecent($limit = 5)
    {
        return $this->getAll($limit, 0, 'date DESC');
    }

    /**
     * Yorum sayısı
     */
    public function getCommentCount($postId)
    {
        $sql = "SELECT COUNT(*) as count FROM testimonials_blog WHERE blog_id = ? AND is_active = 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $postId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        return $row['count'];
    }

    /**
     * Yorumları getir
     */
    public function getComments($postId)
    {
        $sql = "SELECT * FROM testimonials_blog WHERE blog_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $postId);
        $stmt->execute();
        $result = $stmt->get_result();

        $comments = [];
        while ($row = $result->fetch_assoc()) {
            $comments[] = $row;
        }

        return $comments;
    }
}
?>
