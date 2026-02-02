<?php
/**
 * Testimonial Model - Müşteri Yorumları Yönetimi
 */

class TestimonialModel extends Model
{
    protected $table = 'testimonials_blog';

    /**
     * Blog yazısının tüm yorumlarını getir
     */
    public function getByBlogId($blogId, $limit = null, $offset = 0, $onlyActive = true)
    {
        $where = "blog_id = {$blogId}";
        
        if ($onlyActive) {
            $where .= " AND is_active = 1";
        }

        return $this->getWhere($where, $limit, $offset, 'created_at DESC');
    }

    /**
     * Onay bekleyen yorumlar
     */
    public function getPending($limit = null, $offset = 0)
    {
        return $this->getWhere("is_active = 0", $limit, $offset, 'created_at ASC');
    }

    /**
     * Yorum durumunu güncelle
     */
    public function toggleStatus($id)
    {
        $comment = $this->getById($id);
        
        if (!$comment) {
            return ['success' => false, 'error' => 'Yorum bulunamadı'];
        }

        $newStatus = $comment['is_active'] == 1 ? 0 : 1;
        
        return $this->updateField($id, 'is_active', $newStatus);
    }

    /**
     * Onay dur
     */
    public function approve($id)
    {
        return $this->updateField($id, 'is_active', 1);
    }

    /**
     * Reddet
     */
    public function reject($id)
    {
        return $this->updateField($id, 'is_active', 0);
    }

    /**
     * Toplam onay bekleyen yorum sayısı
     */
    public function getPendingCount()
    {
        return $this->count("is_active = 0");
    }
}
?>
