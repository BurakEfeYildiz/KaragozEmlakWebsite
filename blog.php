<?php
/**
 * Blog Sayfası - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

// Sayfa bilgileri
$page_title = "Blog | Karagöz Emlak & Dekorasyon";
$current_page = "blog";

// Header'ı dahil et
require_once 'includes/header.php';

// Arama, kategori ve sayfalama parametrelerini al
$search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
$category = isset($_GET['category']) ? trim((string) $_GET['category']) : '';
$archive = isset($_GET['archive']) ? trim((string) $_GET['archive']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;

// Sayfalama için gerekli değişkenler
$results_per_page = 6;

// SQL sorgusu oluştur (Hazırlıklı İfade ile - SQL Injection Koruması)
$base_sql = "FROM blog_posts bp
             LEFT JOIN blog_categories bc ON bp.category_id = bc.id
             WHERE bp.is_published = 1";

$params = [];
$param_types = "";

if (!empty($search)) {
$base_sql .= " AND (bp.title LIKE ? OR bp.content LIKE ? OR bp.tags LIKE ?)";
    $search_param = "%" . $search . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $param_types .= "sss";
}
if (!empty($category)) {
    // Kategori ID'si olabilir veya slug olabilir - iki şekilde de çalışsın
    if (is_numeric($category)) {
        $base_sql .= " AND bp.category_id = ?";
        $params[] = intval($category);
        $param_types .= "i";
    } else {
        // Slug ile de arama yap (eski sistemle uyumlu)
        $base_sql .= " AND bp.category_id IN (SELECT id FROM blog_categories WHERE slug = ?)";
        $params[] = $category;
        $param_types .= "s";
    }
}
if (preg_match('/^\d{4}-\d{2}$/', $archive)) {
    $base_sql .= " AND DATE_FORMAT(bp.date, '%Y-%m') = ?";
    $params[] = $archive;
    $param_types .= "s";
}

// Önce toplam sonuç sayısını al (sayfa sınırlaması için)
$total_sql = "SELECT COUNT(*) AS total " . $base_sql;

$total_stmt = $conn->prepare($total_sql);
if (!empty($params)) {
    $total_bind_args = array_merge([$param_types], $params);
    $total_refs = [];
    foreach ($total_bind_args as $key => $value) {
        $total_refs[$key] = &$total_bind_args[$key];
    }
    call_user_func_array([$total_stmt, 'bind_param'], $total_refs);
}
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_results_row = $total_result->fetch_assoc();
$total_results = (int) ($total_results_row['total'] ?? 0);

// Toplam sayfa sayısını hesapla ve sayfa numarasını sınırla
$total_pages = max(1, (int) ceil($total_results / $results_per_page));
$page = max(1, min($page, $total_pages));
$start_index = ($page - 1) * $results_per_page;

// Sayfalama için LIMIT ifadesini ekle
$sql_with_limit = "SELECT bp.*, bc.name AS category_name, bc.id AS category_id " . $base_sql . " ORDER BY bp.date DESC, bp.created_at DESC LIMIT ?, ?";

// Sorguyu çalıştır (hazırlıklı ifade ile)
$stmt = $conn->prepare($sql_with_limit);
if (!empty($params)) {
    $params_with_limit = $params;
    $params_with_limit[] = $start_index;
    $params_with_limit[] = $results_per_page;
    $bind_args = array_merge([$param_types . "ii"], $params_with_limit);
    $refs = [];
    foreach ($bind_args as $key => $value) {
        $refs[$key] = &$bind_args[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $refs);
} else {
    $stmt->bind_param("ii", $start_index, $results_per_page);
}
$stmt->execute();
$result = $stmt->get_result();

$base_query_params = [];
if ($search !== '') {
    $base_query_params['search'] = $search;
}
if ($category !== '') {
    $base_query_params['category'] = $category;
}
if ($archive !== '') {
    $base_query_params['archive'] = $archive;
}

function build_page_link(int $page_num, array $base_query_params): string {
    $query = $base_query_params;
    $query['page'] = $page_num;
    return '?' . http_build_query($query);
}

// Kategorileri al
$categories_sql = "SELECT id, name FROM blog_categories ORDER BY name ASC";
$categories_result = $conn->query($categories_sql);
$categories = [];
if ($categories_result->num_rows > 0) {
    while($row = $categories_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

?>

<!-- Page Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3">Blog</h1>
                    <p class="lead mb-4">Emlak ve Dekorasyon Hakkında Bilgiler</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Blog</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="blog-section py-5">
    <div class="container">
        <div class="row">
            <!-- Blog Yazıları -->
            <div class="col-lg-8">
                <!-- Arama Formu -->
                <form action="" method="get" class="mb-4">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Blogda ara..." name="search" value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-primary" type="submit">Ara</button>
                    </div>
                </form>

                <div class="row g-4">
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Resim yolu (assets/img/blog/ klasöründen)
                            if (!empty($row["image"])) {
                                if (strpos($row["image"], 'assets/img/') === 0) {
                                    $image_path = htmlspecialchars($row["image"]);
                                } else {
                                    $image_path = 'assets/img/blog/' . htmlspecialchars($row["image"]);
                                }
                            } else {
                                $image_path = 'assets/img/placeholder.svg';
                            }
                            
                            echo '<div class="col-md-6">';
                            echo '<div class="blog-card h-100">';
                            echo '<div class="blog-img position-relative">';
                            echo '<img src="'. $image_path .'" alt="'. htmlspecialchars($row["title"]) .'" class="img-fluid">';
                            echo '<span class="blog-category badge bg-primary">' . htmlspecialchars($row["category_name"] ?? 'N/A') . '</span>';
                            echo '</div>';
                            echo '<div class="blog-content p-4">';
                            echo '<h3 class="fs-5 fw-bold mb-2">' . htmlspecialchars($row["title"]) . '</h3>';
                            $raw_excerpt = strip_tags((string) ($row["short_content"] ?: $row["content"] ?: ''));
                            $excerpt = function_exists('mb_substr') ? mb_substr($raw_excerpt, 0, 100) : substr($raw_excerpt, 0, 100);
                            echo '<p class="text-muted mb-3">' . htmlspecialchars($excerpt) . '...</p>';
                            echo '<div class="blog-meta d-flex justify-content-between align-items-center">';
                            echo '<span class="text-muted"><i class="fas fa-calendar-alt me-2"></i>' . date("d.m.Y", strtotime($row["date"] ?? $row["created_at"] ?? 'now')) . '</span>';
                            echo '<a href="blog-detay.php?id='. htmlspecialchars($row["id"]) .'" class="btn btn-sm btn-primary">Devamını Oku</a>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                            echo '</div>';
                        }
                    } else {
                        echo "<p class='text-center'>Eşleşen blog yazısı bulunamadı.</p>";
                    }
                    ?>
                </div>

                <!-- Sayfalama -->
                <nav aria-label="Page navigation" class="mt-5">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php if($page == 1) echo 'disabled'; ?>">
                            <a class="page-link" href="<?php echo $page == 1 ? '#' : build_page_link($page - 1, $base_query_params); ?>" tabindex="-1" aria-disabled="<?php echo $page == 1 ? 'true' : 'false'; ?>">Önceki</a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php if($i == $page) echo 'active'; ?>"><a class="page-link" href="<?php echo build_page_link($i, $base_query_params); ?>"><?php echo $i; ?></a></li>
                        <?php endfor; ?>
                        <li class="page-item <?php if($page == $total_pages) echo 'disabled'; ?>">
                            <a class="page-link" href="<?php echo $page == $total_pages ? '#' : build_page_link($page + 1, $base_query_params); ?>" aria-disabled="<?php echo $page == $total_pages ? 'true' : 'false'; ?>">Sonraki</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Kategoriler -->
<div class="card mb-4">
    <div class="card-header fw-bold">Kategoriler</div>
    <div class="card-body">
        <ul class="list-unstyled mb-0">
            <li><a href="?" class="text-decoration-none">Tüm Kategoriler</a></li>
            <?php foreach ($categories as $blog_category): ?>
                <li><a href="?category=<?php echo $blog_category['id']; ?>" class="text-decoration-none"><?php echo htmlspecialchars($blog_category['name']); ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

                <!-- Popüler Yazılar (Örnek) -->
                <div class="card mb-4">
                    <div class="card-header fw-bold">Popüler Yazılar</div>
                    <div class="card-body">
                        <!-- Popüler yazılar buraya eklenecek (veritabanından çekilebilir) -->
                        <p class="text-muted">Henüz popüler bir yazı yok.</p>
                    </div>
                </div>

                <!-- Etiketler (Örnek) -->
                <div class="card mb-4">
                    <div class="card-header fw-bold">Etiketler</div>
                    <div class="card-body">
                        <!-- Etiketler buraya eklenecek (veritabanından çekilebilir) -->
                        <p class="text-muted">Henüz etiket eklenmedi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Footer'ı dahil et
require_once 'includes/footer.php';
?>
