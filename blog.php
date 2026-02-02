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

// Veritabanı bağlantısı (includes/db.php)
require_once 'includes/db.php';

// Arama, kategori ve sayfalama parametrelerini al
$search = isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '';
$category = isset($_GET['category']) ? htmlspecialchars($_GET['category']) : '';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;

// Sayfalama için gerekli değişkenler
$results_per_page = 6;
$start_index = ($page - 1) * $results_per_page;

// SQL sorgusu oluştur (Hazırlıklı İfade ile - SQL Injection Koruması)
$sql = "SELECT bp.*, bc.name AS category_name, bc.id AS category_id
        FROM blog_posts bp
        LEFT JOIN blog_categories bc ON bp.category_id = bc.id
        WHERE 1=1";

$params = [];
$param_types = "";

if (!empty($search)) {
    $sql .= " AND (bp.title LIKE ? OR bp.content LIKE ? OR bp.tags LIKE ?)";
    $search_param = "%" . $search . "%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $param_types .= "sss";
}
if (!empty($category)) {
    // Kategori ID'si olabilir veya slug olabilir - iki şekilde de çalışsın
    if (is_numeric($category)) {
        $sql .= " AND bp.category_id = ?";
        $params[] = intval($category);
        $param_types .= "i";
    } else {
        // Slug ile de arama yap (eski sistemle uyumlu)
        $sql .= " AND bp.category_id IN (SELECT id FROM blog_categories WHERE slug = ?)";
        $params[] = $category;
        $param_types .= "s";
    }
}

// Sayfalama için LIMIT ifadesini ekle
$sql_with_limit = $sql . " ORDER BY bp.created_at DESC LIMIT ?, ?";

// Sorguyu çalıştır (hazırlıklı ifade ile)
$stmt = $conn->prepare($sql_with_limit);
if (!empty($params)) {
    // Parametreleri bind et
    $params[] = $start_index;
    $params[] = $results_per_page;
    $param_types .= "ii";
    call_user_func_array(array($stmt, 'bind_param'), array_merge([$param_types], $params));
} else {
    $stmt->bind_param("ii", $start_index, $results_per_page);
}
$stmt->execute();
$result = $stmt->get_result();

// Toplam sonuç sayısını al
$total_sql = "SELECT COUNT(*) AS total FROM blog_posts bp LEFT JOIN blog_categories bc ON bp.category_id = bc.id WHERE 1=1";
$total_params = [];
$total_param_types = "";

if (!empty($search)) {
    $total_sql .= " AND (bp.title LIKE ? OR bp.content LIKE ? OR bp.tags LIKE ?)";
    $search_param = "%" . $search . "%";
    $total_params[] = $search_param;
    $total_params[] = $search_param;
    $total_params[] = $search_param;
    $total_param_types .= "sss";
}
if (!empty($category)) {
    // Kategori ID'si olabilir veya slug olabilir - iki şekilde de çalışsın
    if (is_numeric($category)) {
        $total_sql .= " AND bp.category_id = ?";
        $total_params[] = intval($category);
        $total_param_types .= "i";
    } else {
        // Slug ile de arama yap (eski sistemle uyumlu)
        $total_sql .= " AND bp.category_id IN (SELECT id FROM blog_categories WHERE slug = ?)";
        $total_params[] = $category;
        $total_param_types .= "s";
    }
}

$total_stmt = $conn->prepare($total_sql);
if (!empty($total_params)) {
    call_user_func_array(array($total_stmt, 'bind_param'), array_merge([$total_param_types], $total_params));
}
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_results_row = $total_result->fetch_assoc();
$total_results = $total_results_row['total'];

// Toplam sayfa sayısını hesapla
$total_pages = ceil($total_results / $results_per_page);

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
                                $image_path = 'assets/img/placeholder.jpg';
                            }
                            
                            echo '<div class="col-md-6">';
                            echo '<div class="blog-card h-100">';
                            echo '<div class="blog-img position-relative">';
                            echo '<img src="'. $image_path .'" alt="'. htmlspecialchars($row["title"]) .'" class="img-fluid">';
                            echo '<span class="blog-category badge bg-primary">' . htmlspecialchars($row["category_name"] ?? 'N/A') . '</span>';
                            echo '</div>';
                            echo '<div class="blog-content p-4">';
                            echo '<h3 class="fs-5 fw-bold mb-2">' . htmlspecialchars($row["title"]) . '</h3>';
                            echo '<p class="text-muted mb-3">' . htmlspecialchars(substr($row["content"] ?? '', 0, 100)) . '...</p>';
                            echo '<div class="blog-meta d-flex justify-content-between align-items-center">';
                            echo '<span class="text-muted"><i class="fas fa-calendar-alt me-2"></i>' . date("d.m.Y", strtotime($row["created_at"] ?? 'now')) . '</span>';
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
                            <a class="page-link" href="?page=<?php echo $page - 1; ?><?php if(!empty($search)) echo '&search=' . htmlspecialchars($search); ?><?php if(!empty($category)) echo '&category=' . htmlspecialchars($category); ?>" tabindex="-1" aria-disabled="true">Önceki</a>
                        </li>
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php if($i == $page) echo 'active'; ?>"><a class="page-link" href="?page=<?php echo $i; ?><?php if(!empty($search)) echo '&search=' . htmlspecialchars($search); ?><?php if(!empty($category)) echo '&category=' . htmlspecialchars($category); ?>"><?php echo $i; ?></a></li>
                        <?php endfor; ?>
                        <li class="page-item <?php if($page == $total_pages) echo 'disabled'; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?><?php if(!empty($search)) echo '&search=' . htmlspecialchars($search); ?><?php if(!empty($category)) echo '&category=' . htmlspecialchars($category); ?>">Sonraki</a>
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