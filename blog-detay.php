<?php
/**
 * Blog Detay Sayfası (İyileştirilmiş)
 */

// Veritabanı bağlantısı (includes/db.php)
require_once 'includes/db.php';

// Blog yazısının ID'sini al (URL'den veya GET isteğinden)
$blog_id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;

// Geçersiz blog ID'si durumu
if ($blog_id <= 0) {
    $page_title = "Geçersiz Blog ID'si | Karagöz Emlak & Dekorasyon";
    $current_page = "blog";
    require_once 'includes/header.php';
    echo "<p class='text-center my-5'>Geçersiz blog ID'si.</p>";
    require_once 'includes/footer.php';
    exit();
}

// Blog yazısını veritabanından çek (hazırlıklı ifade ile)
$blog_sql = "SELECT * FROM blog_posts WHERE id = ?";
$blog_stmt = $conn->prepare($blog_sql);
$blog_stmt->bind_param("i", $blog_id);
$blog_stmt->execute();
$blog_result = $blog_stmt->get_result();

// Blog yazısı bulunamadıysa
if ($blog_result->num_rows === 0) {
    $page_title = "Blog Bulunamadı | Karagöz Emlak & Dekorasyon";
    $current_page = "blog";
    require_once 'includes/header.php';
    echo "<p class='text-center my-5'>Blog yazısı bulunamadı.</p>";
    require_once 'includes/footer.php';
    exit();
}

$blog = $blog_result->fetch_assoc();

// Sayfa bilgileri
$page_title = htmlspecialchars($blog["title"]) . " | Karagöz Emlak & Dekorasyon";
$current_page = "blog"; // veya "blog-detay" (duruma göre)

// Header'ı dahil et
require_once 'includes/header.php';

?>

<!-- Blog Detay Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3"><?php echo htmlspecialchars($blog["title"]); ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item"><a href="blog.php" class="text-white-50">Blog</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($blog["title"]); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog Detay İçerik -->
<section class="blog-detail-section py-5 py-md-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="blog-detail-content">
                    <?php 
                    if (!empty($blog["image"])) {
                        if (strpos($blog["image"], 'assets/img/') === 0) {
                            $image_path = htmlspecialchars($blog["image"]);
                        } else {
                            $image_path = 'assets/img/blog/' . htmlspecialchars($blog["image"]);
                        }
                    } else {
                        $image_path = 'assets/img/placeholder.svg';
                    }
                    ?>
                    <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($blog["title"]); ?>" class="img-fluid rounded shadow mb-4">
                    <h2 class="display-6 fw-bold mb-3"><?php echo htmlspecialchars($blog["title"]); ?></h2>
                    <p class="text-muted mb-4">Yayınlanma Tarihi: <?php echo date("d.m.Y", strtotime($blog["created_at"] ?? 'now')); ?></p>
                    <div class="blog-text">
                        <?php echo $blog["content"]; ?>
                    </div>
                </div>

                <!-- Yorumlar Bölümü -->
                <div class="comments-section mt-5">
                    <h3 class="fs-4 fw-bold mb-3">Yorumlar</h3>
                    <?php
                    // Yorumları çek (hazırlıklı ifade ile)
                    $comments_sql = "SELECT * FROM testimonials_blog WHERE blog_id = ? AND is_active = TRUE ORDER BY created_at DESC";
                    $comments_stmt = $conn->prepare($comments_sql);
                    $comments_stmt->bind_param("i", $blog_id);
                    $comments_stmt->execute();
                    $comments_result = $comments_stmt->get_result();

                    if ($comments_result->num_rows > 0) {
                        while($comment = $comments_result->fetch_assoc()) {
                            echo '<div class="comment-item mb-4">';
                            echo '<div class="comment-author d-flex align-items-center mb-2">';
                            $comment_img = !empty($comment["image"]) ? htmlspecialchars($comment["image"]) : 'assets/img/placeholder.svg';
                            echo '<img src="' . $comment_img . '" alt="' . htmlspecialchars($comment["name"]) . '" class="rounded-circle me-3" width="50" height="50" onerror="this.src=\'assets/img/placeholder.svg\'">';
                            echo '<div>';
                            echo '<h6 class="fw-bold mb-0">' . htmlspecialchars($comment["name"]) . '</h6>';
                            echo '<p class="text-muted mb-0">' . htmlspecialchars($comment["location"]) . ' - ' . date("d.m.Y", strtotime($comment["created_at"])) . '</p>';
                            echo '</div>';
                            echo '</div>';
                            echo '<p class="mb-0">' . htmlspecialchars($comment["content"]) . '</p>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p>Bu blog yazısı için henüz yorum bulunmamaktadır. İlk yorumu siz yapın!</p>";
                    }
                    ?>
                </div>

                <!-- Yorum Formu -->
                <div class="comment-form mt-5">
                    <h3 class="fs-4 fw-bold mb-3">Yorum Yap</h3>
                    <form action="yorum-ekle.php" method="POST">
                        <input type="hidden" name="blog_id" value="<?php echo htmlspecialchars($blog_id); ?>">
                        <div class="mb-3">
                            <label for="name" class="form-label">Adınız</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-posta Adresiniz (Yayınlanmayacak)</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Yorumunuz</label>
                            <textarea class="form-control" id="content" name="content" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Yorum Gönder</button>
                    </form>
                </div>

            </div>

            <!-- Kenar Çubuğu (Sidebar) -->
            <div class="col-lg-4">
                <?php include 'includes/blog-sidebar.php'; ?>
            </div>
        </div>
    </div>
</section>

<?php

// Footer'ı dahil et
require_once 'includes/footer.php';
?>
