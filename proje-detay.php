<?php
/**
 * Proje Detay Sayfası - Karagöz Emlak & Dekorasyon
 */

require_once 'includes/db.php';

$project_id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;

if ($project_id <= 0) {
    $page_title = "Geçersiz Proje ID'si | Karagöz Emlak & Dekorasyon";
    $current_page = "projects";
    require_once 'includes/header.php';
    echo "<p class='text-center my-5'>Geçersiz proje ID'si.</p>";
    require_once 'includes/footer.php';
    exit();
}

$sql = "SELECT p.*, c.name AS category_name FROM projects p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $project_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $page_title = "Proje Bulunamadı | Karagöz Emlak & Dekorasyon";
    $current_page = "projects";
    require_once 'includes/header.php';
    echo "<p class='text-center my-5'>Proje bulunamadı.</p>";
    require_once 'includes/footer.php';
    exit();
}

$project = $result->fetch_assoc();

$project_gallery_images = [];
$main_image_name = (string) ($project["image"] ?? '');
if ($main_image_name !== '') {
    $gallery_base = $main_image_name;
    if (preg_match('/^(.*)-\d+\.(jpe?g|png|webp)$/i', $main_image_name, $matches)) {
        $gallery_base = $matches[1];
        $pattern = __DIR__ . '/assets/img/projects/' . $gallery_base . '-*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}';
        $gallery_files = glob($pattern, GLOB_BRACE);
        if ($gallery_files !== false) {
            sort($gallery_files, SORT_NATURAL | SORT_FLAG_CASE);
            foreach ($gallery_files as $gallery_file) {
                $project_gallery_images[] = 'assets/img/projects/' . basename($gallery_file);
            }
        }
    }
    if (empty($project_gallery_images)) {
        $project_gallery_images[] = 'assets/img/projects/' . $main_image_name;
    }
}

$page_title = htmlspecialchars($project["title"]) . " | Karagöz Emlak & Dekorasyon";
$current_page = "projects";

require_once 'includes/header.php';
?>

<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3"><?php echo htmlspecialchars($project["title"]); ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item"><a href="projeler.php" class="text-white-50">Projelerimiz</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($project["title"]); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="project-detail-section py-5 py-md-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="project-detail-content">
                    <?php 
                    $image_path = !empty($project["image"]) ? 'assets/img/projects/' . htmlspecialchars($project["image"]) : 'assets/img/placeholder.svg';
                    ?>
                    <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($project["title"]); ?>" class="img-fluid rounded shadow mb-4">
                    <?php if (count($project_gallery_images) > 1): ?>
                        <div class="row g-2 mb-4">
                            <?php foreach ($project_gallery_images as $gallery_image): ?>
                                <div class="col-6 col-md-4">
                                    <a href="<?php echo htmlspecialchars($gallery_image); ?>" target="_blank" rel="noopener noreferrer" class="d-block">
                                        <img src="<?php echo htmlspecialchars($gallery_image); ?>" alt="<?php echo htmlspecialchars($project["title"]); ?>" class="img-fluid rounded border project-gallery-thumb">
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <h2 class="display-6 fw-bold mb-3"><?php echo htmlspecialchars($project["title"]); ?></h2>
                    <p class="text-muted mb-4">Kategori: <?php echo htmlspecialchars($project["category_name"] ?? 'N/A'); ?> | <?php echo date("d.m.Y", strtotime($project["created_at"] ?? 'now')); ?></p>
                    <div class="project-text">
                        <?php echo nl2br(htmlspecialchars($project["description"])); ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="sidebar">
                    <div class="widget">
                        <h4 class="widget-title">Proje Bilgileri</h4>
                        <p><strong>Kategori:</strong> <?php echo htmlspecialchars($project["category_name"] ?? 'N/A'); ?></p>
                        <p><strong>Tarih:</strong> <?php echo date("d.m.Y", strtotime($project["created_at"] ?? 'now')); ?></p>
                    </div>
                    <div class="widget">
                        <h4 class="widget-title">İletişim</h4>
                        <p>Projelerle ilgili detaylı bilgi için iletişime geçin.</p>
                        <p><i class="fas fa-phone me-2"></i> (232) 123 45 67</p>
                        <p><i class="fas fa-envelope me-2"></i> info@karagozemlak.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
