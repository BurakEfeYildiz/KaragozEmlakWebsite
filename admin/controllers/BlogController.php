<?php
/**
 * Blog Controller - Blog Yazıları Yönetimi
 */

class BlogController
{
    private $blogModel;
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
        require_once __DIR__ . '/../models/Model.php';
        require_once __DIR__ . '/../models/BlogModel.php';
        $this->blogModel = new BlogModel($conn);
    }

    /**
     * Tüm blog yazıları listesi
     */
    public function index($page = 1, $limit = ITEMS_PER_PAGE)
    {
        $offset = ($page - 1) * $limit;
        
        // Toplam sayı
        $total = $this->blogModel->count();
        $totalPages = ceil($total / $limit);

        // Verileri getir
        $posts = $this->blogModel->getAllWithCategory($limit, $offset);

        return [
            'success' => true,
            'posts' => $posts,
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages
        ];
    }

    /**
     * Blog yazısı oluştur
     */
    public function create($data)
    {
        // Doğrulama
        $validation = $this->validate($data);
        if (!$validation['success']) {
            return $validation;
        }

        // Slug kontrol et
        if ($this->blogModel->checkSlugExists($data['slug'])) {
            return ['success' => false, 'error' => 'Bu slug zaten kullanılmaktadır'];
        }

        // Verileri hazırla
        $preparedData = [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'content' => $data['content'],
            'short_content' => substr($data['content'], 0, 100),
            'category_id' => !empty($data['category_id']) ? intval($data['category_id']) : null,
            'image' => $data['image'] ?? null,
            'tags' => $data['tags'] ?? '',
            'date' => date('Y-m-d H:i:s'),
            'is_published' => isset($data['is_published']) ? 1 : 0,
        ];

        $result = $this->blogModel->create($preparedData);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'Blog yazısı oluşturulamadı'];
        }

        return ['success' => true, 'id' => $result['id'], 'message' => 'Blog yazısı başarıyla oluşturuldu'];
    }

    /**
     * Blog yazısı güncelle
     */
    public function update($id, $data)
    {
        // Yazıyı kontrol et
        $post = $this->blogModel->getById($id);
        if (!$post) {
            return ['success' => false, 'error' => 'Blog yazısı bulunamadı'];
        }

        // Doğrulama
        $validation = $this->validate($data);
        if (!$validation['success']) {
            return $validation;
        }

        // Slug kontrol et
        if ($data['slug'] !== $post['slug'] && $this->blogModel->checkSlugExists($data['slug'], $id)) {
            return ['success' => false, 'error' => 'Bu slug zaten kullanılmaktadır'];
        }

        // Verileri hazırla
        $preparedData = [
            'title' => $data['title'],
            'slug' => $data['slug'],
            'content' => $data['content'],
            'category_id' => !empty($data['category_id']) ? intval($data['category_id']) : null,
            'tags' => $data['tags'] ?? '',
            'is_published' => isset($data['is_published']) ? 1 : 0,
        ];

        // Resim güncellemesi
        if (isset($data['image']) && !empty($data['image'])) {
            $preparedData['image'] = $data['image'];
        }

        $result = $this->blogModel->update($id, $preparedData);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'Blog yazısı güncellenemedi'];
        }

        return ['success' => true, 'message' => 'Blog yazısı başarıyla güncellendi'];
    }

    /**
     * Blog yazısı sil
     */
    public function delete($id)
    {
        // Yazıyı kontrol et
        $post = $this->blogModel->getById($id);
        if (!$post) {
            return ['success' => false, 'error' => 'Blog yazısı bulunamadı'];
        }

        // Yorumları sil
        $this->conn->query("DELETE FROM testimonials_blog WHERE blog_id = {$id}");

        // Yazıyı sil
        $result = $this->blogModel->delete($id);

        if (!$result['success']) {
            return ['success' => false, 'error' => $result['error'] ?? 'Blog yazısı silinemedi'];
        }

        return ['success' => true, 'message' => 'Blog yazısı başarıyla silindi'];
    }

    /**
     * Blog yazısı detayı getir
     */
    public function show($id)
    {
        $post = $this->blogModel->getByIdWithCategory($id);

        if (!$post) {
            return ['success' => false, 'error' => 'Blog yazısı bulunamadı'];
        }

        // Yorumları getir
        $post['comments'] = $this->blogModel->getComments($id);
        $post['comment_count'] = $this->blogModel->getCommentCount($id);

        return ['success' => true, 'post' => $post];
    }

    /**
     * Veri doğrulama
     */
    private function validate($data)
    {
        if (empty($data['title'] ?? '')) {
            return ['success' => false, 'error' => 'Başlık gereklidir'];
        }

        if (empty($data['slug'] ?? '')) {
            return ['success' => false, 'error' => 'Slug gereklidir'];
        }

        if (empty($data['content'] ?? '')) {
            return ['success' => false, 'error' => 'İçerik gereklidir'];
        }

        return ['success' => true];
    }
}
?>
