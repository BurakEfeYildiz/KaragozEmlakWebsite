<?php
/**
 * Blog Kenar Çubuğu (Sidebar)
 */

// Mevcut arama ve kategori parametrelerini al
$current_search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
$current_category = isset($_GET['category']) ? trim((string) $_GET['category']) : '';
$current_archive = isset($_GET['archive']) ? trim((string) $_GET['archive']) : '';

?>

<div class="sidebar">

    <!-- Arama Formu -->
    <div class="mb-4">
        <h3 class="fs-5 fw-bold mb-3">Arama</h3>
        <form action="blog.php" method="GET">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Blogda ara..." name="search" value="<?php echo htmlspecialchars($current_search); ?>">
                <button class="btn btn-outline-secondary" type="submit">Ara</button>
            </div>
            <?php if (!empty($current_category)): ?>
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($current_category); ?>">
            <?php endif; ?>
            <?php if (!empty($current_archive)): ?>
                <input type="hidden" name="archive" value="<?php echo htmlspecialchars($current_archive); ?>">
            <?php endif; ?>
        </form>
    </div>

    <!-- Son Yazılar -->
    <div class="mb-4">
        <h3 class="fs-5 fw-bold mb-3">Son Yazılar</h3>
        <ul class="list-unstyled">
            <?php
            // Son yazıları çek (hazırlıklı ifade ile)
            $recent_posts_sql = "SELECT id, title FROM blog_posts WHERE is_published = 1 ORDER BY date DESC, created_at DESC LIMIT 5";
            $recent_posts_result = $conn->query($recent_posts_sql);

            if ($recent_posts_result && $recent_posts_result->num_rows > 0) {
                while($post = $recent_posts_result->fetch_assoc()) {
                    echo '<li><a href="blog-detay.php?id=' . htmlspecialchars($post["id"]) . '">' . htmlspecialchars($post["title"]) . '</a></li>';
                }
            } else {
                echo "<li>Henüz blog yazısı bulunmamaktadır.</li>";
            }
            ?>
        </ul>
    </div>

    <!-- Kategoriler -->
    <div class="mb-4">
        <h3 class="fs-5 fw-bold mb-3">Kategoriler</h3>
        <ul class="list-unstyled">
            <?php
            // Kategorileri çek (slug'ları dahil et)
            $categories_sql = "SELECT id, name, slug FROM blog_categories ORDER BY name ASC";
            $categories_result = $conn->query($categories_sql);

            if ($categories_result && $categories_result->num_rows > 0) {
                while($category = $categories_result->fetch_assoc()) {
                    // Mevcut arama parametresini koruyarak link oluştur
                    $category_url = "blog.php?category=" . urlencode((string) $category["slug"]);
                    if (!empty($current_search)) {
                        $category_url .= "&search=" . urlencode($current_search);
                    }
                    if (!empty($current_archive)) {
                        $category_url .= "&archive=" . urlencode($current_archive);
                    }
                    echo '<li><a href="' . $category_url . '">' . htmlspecialchars($category["name"]) . '</a></li>';
                }
            } else {
                echo "<li>Henüz kategori bulunmamaktadır.</li>";
            }
            ?>
        </ul>
    </div>

    <!-- Etiketler (Tags) -->
    <div class="mb-4">
        <h3 class="fs-5 fw-bold mb-3">Etiketler</h3>
        <div>
            <?php
            // Etiketleri çek (varsayımsal etiket tablosu - bu kısım muhtemelen farklı bir yaklaşımla implemente edilmeli)
            // Etiketler genellikle blog yazılarıyla ilişkilendirilir, bu yüzden doğrudan bir etiket tablosu yerine
            // blog_posts tablosundaki etiketleri ayrıştırıp kullanmak daha doğru olabilir.
            // Şimdilik örnek olarak bırakıyorum, ama veritabanı yapınıza göre düzenlemeniz gerekebilir.
            $tags_sql = "SELECT DISTINCT tags FROM blog_posts WHERE tags IS NOT NULL AND tags != ''";
            $tags_result = $conn->query($tags_sql);

            if ($tags_result && $tags_result->num_rows > 0) {
                $all_tags = [];
                while($row = $tags_result->fetch_assoc()) {
                    // Birden fazla etiketi ayır
                    $tags = explode(',', $row["tags"]);
                    foreach ($tags as $tag) {
                        $tag = trim($tag); // Başlangıç ve sondaki boşlukları temizle
                        if (!empty($tag)) {
                            $all_tags[] = $tag;
                        }
                    }
                }

                // Tekrar eden etiketleri temizle ve sırala
                $all_tags = array_unique($all_tags);
                sort($all_tags);

                foreach ($all_tags as $tag) {
                    // Etiket linki oluştur (arama parametrelerini koruyarak)
                    $tag_url = "blog.php?search=" . urlencode($tag); // Etiketi arama terimi olarak kullan
                    if (!empty($current_category)) {
                        $tag_url .= "&category=" . urlencode($current_category);
                    }
                    if (!empty($current_archive)) {
                        $tag_url .= "&archive=" . urlencode($current_archive);
                    }
                    echo '<a href="' . $tag_url . '" class="btn btn-sm btn-outline-secondary me-1 mb-1">' . htmlspecialchars($tag) . '</a>';
                }

            } else {
                echo "<p>Henüz etiket bulunmamaktadır.</p>";
            }
            ?>
        </div>
    </div>

    <!-- Arşiv -->
    <div class="mb-4">
        <h3 class="fs-5 fw-bold mb-3">Arşiv</h3>
        <ul class="list-unstyled">
            <?php
            // Arşiv verilerini çek (varsayımsal arşivleme)
            $archive_sql = "SELECT DATE_FORMAT(date, '%Y-%m') AS archive_date, COUNT(*) AS post_count FROM blog_posts WHERE is_published = 1 GROUP BY archive_date ORDER BY archive_date DESC LIMIT 12";
            $archive_result = $conn->query($archive_sql);

            if ($archive_result && $archive_result->num_rows > 0) {
                while($archive = $archive_result->fetch_assoc()) {
                     // Arşiv linki oluştur (arama parametrelerini koruyarak)
                    $archive_url = "blog.php?archive=" . urlencode((string) $archive["archive_date"]);
                    if (!empty($current_search)) {
                        $archive_url .= "&search=" . urlencode($current_search);
                    }
                    if (!empty($current_category)) {
                        $archive_url .= "&category=" . urlencode($current_category);
                    }
                    echo '<li><a href="' . $archive_url . '">' . date("F Y", strtotime($archive["archive_date"])) . ' (' . htmlspecialchars($archive["post_count"]) . ')</a></li>';
                }
            } else {
                echo "<li>Henüz arşivlenmiş yazı bulunmamaktadır.</li>";
            }
            ?>
        </ul>
    </div>

    <!-- Sosyal Medya Bağlantıları -->
    <div>
        <h3 class="fs-5 fw-bold mb-3">Bizi Takip Edin</h3>
        <ul class="list-unstyled d-flex">
            <li class="me-3"><a href="#" target="_blank"><i class="fab fa-facebook fa-2x text-primary"></i></a></li>
            <li class="me-3"><a href="#" target="_blank"><i class="fab fa-twitter fa-2x text-info"></i></a></li>
            <li class="me-3"><a href="#" target="_blank"><i class="fab fa-instagram fa-2x text-danger"></i></a></li>
            <li><a href="#" target="_blank"><i class="fab fa-linkedin fa-2x text-primary"></i></a></li>
        </ul>
    </div>

</div>
