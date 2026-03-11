<?php
/**
 * Projelerimiz Sayfası - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

// Sayfa bilgileri
$page_title = "Projelerimiz | Karagöz Emlak & Dekorasyon";
$current_page = "projects";

// Header'ı dahil et
require_once 'includes/header.php';

// Projeleri veritabanından çek (admin panel yapısı ile uyumlu)
$sql = "SELECT p.*, c.name as category_name, c.id as category_id
        FROM projects p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC";
$result = $conn->query($sql);

// Filtreler için kategorileri çek
$category_sql = "SELECT id, name FROM categories ORDER BY name ASC";
$category_result = $conn->query($category_sql);

$categories = [];
if ($category_result->num_rows > 0) {
    while($row = $category_result->fetch_assoc()) {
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
                    <h1 class="display-3 fw-bold mb-3">Projelerimiz</h1>
                    <p class="lead mb-4">Tamamlanan Dekorasyon ve Renovasyon Projeleri</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Projelerimiz</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Projects Filter Section -->
<section class="projects-filter-section py-5 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">TAMAMLANAN PROJELERİMİZ</h6>
            <h2 class="display-5 fw-bold">Başarılı Projelerimizden Örnekler</h2>
            <div class="divider mx-auto"></div>
            <p class="mt-4 text-muted">İç dekorasyon, tadilat ve renovasyon projelerimizden öne çıkan örnekleri inceleyebilirsiniz.</p>
        </div>

        <div class="projects-filter text-center mb-4">
            <div class="btn-group flex-wrap" role="group">
                <button class="btn btn-outline-primary active project-filter-btn me-2 mb-2" data-filter="all">Tümü</button>
                <?php foreach($categories as $category): ?>
                    <button class="btn btn-outline-primary project-filter-btn me-2 mb-2" data-filter="cat-<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="project-search-panel mx-auto">
            <div class="input-group">
                <span class="input-group-text bg-white border-0 text-primary"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control border-0" placeholder="Projelerde ara..." id="project-search-input" aria-label="Projelerde ara">
                <button class="btn btn-primary px-4" type="button" id="project-search-button">Ara</button>
            </div>
        </div>
    </div>
</section>

<!-- Projects Gallery Section -->
<section class="projects-gallery-section py-5">
    <div class="container">
        <div class="row g-4" id="project-gallery">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    // Resim yolu (assets/img/projects/ klasöründen)
                    $image_path = !empty($row["image"]) ? 'assets/img/projects/' . htmlspecialchars($row["image"]) : 'assets/img/placeholder.svg';
                    
                    // Kategori slug'ı oluştur (ID'den)
                    $category_class = !empty($row["category_id"]) ? 'cat-' . $row["category_id"] : 'uncategorized';
                    
                    echo '<div class="col-lg-4 col-md-6 project-item ' . $category_class . '" data-category="' . ($row["category_id"] ?? '') . '" data-title="' . htmlspecialchars($row["title"]) . '">';
                    $detail_url = 'proje-detay.php?id=' . (int) $row["id"];
                    echo '<div class="project-card h-100" data-href="' . htmlspecialchars($detail_url) . '" tabindex="0" role="link" aria-label="' . htmlspecialchars($row["title"]) . ' detay sayfası">';
                    echo '<div class="project-img">';
                    echo '<img src="' . $image_path . '" alt="' . htmlspecialchars($row["title"]) . '" class="img-fluid lazyload">';
                    echo '</div>';
                    echo '<div class="project-content p-3">';
                    echo '<div class="project-meta-row mb-3">';
                    echo '<span class="badge bg-primary project-meta-badge">' . htmlspecialchars($row["category_name"] ?? 'N/A') . '</span>';
                    echo '<a href="' . htmlspecialchars($detail_url) . '" class="btn btn-light btn-sm project-meta-btn">Detaylı İncele</a>';
                    echo '</div>';
                    echo '<h4 class="fs-5 fw-bold mb-2">' . htmlspecialchars($row["title"]) . '</h4>';
                    $project_excerpt_src = (string) ($row["short_description"] ?? $row["description"] ?? '');
                    $project_excerpt_src = strip_tags($project_excerpt_src);
                    $project_excerpt = function_exists('mb_substr') ? mb_substr($project_excerpt_src, 0, 95) : substr($project_excerpt_src, 0, 95);
                    echo '<p class="text-muted mb-0">' . htmlspecialchars($project_excerpt) . '...</p>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p class='text-center'>Henüz proje eklenmedi.</p>";
            }
            ?>
        </div>
        <div id="project-empty-state" class="project-empty-state d-none">
            <div class="project-empty-state-box">
                <i class="fas fa-folder-open"></i>
                <h3>Sonuç bulunamadı</h3>
                <p>Arama kelimenizi veya kategori seçiminizi değiştirerek tekrar deneyin.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="cta-inner bg-primary text-white p-5 rounded shadow text-center">
                    <h2 class="display-6 fw-bold mb-3">Hayalinizdeki Projeyi Gerçekleştirelim</h2>
                    <p class="lead mb-4">İç dekorasyon, tadilat veya renovasyon projeleriniz için profesyonel ekibimizle yanınızdayız.</p>
                    <a href="iletisim.php" class="btn btn-light btn-lg">Ücretsiz Danışmanlık <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Footer'ı dahil et
require_once 'includes/footer.php';
?>

<script src="https://cdn.jsdelivr.net/npm/lazyload@2.0.0-rc.2/lazyload.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Lazy Load Aktifleştirme
    var lazyLoadInstance = new LazyLoad({
        elements_selector: ".lazyload"
    });

    // Proje Filtreleme
    const filterButtons = document.querySelectorAll('.project-filter-btn');
    const projectItems = document.querySelectorAll('.project-item');
    const emptyState = document.getElementById('project-empty-state');
    let currentFilter = 'all';

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            currentFilter = button.dataset.filter;

            // Aktif butonu güncelle
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            // LazyLoad'i güncelle (filtreleme sonrası yeni görseller yüklenebilir)
            // Arama kutusunu temizle (filtreleme sonrası aramayı sıfırla)
            document.getElementById('project-search-input').value = '';
            applyProjectVisibility();
        });
    });

    // Proje Arama
    const searchInput = document.getElementById('project-search-input');
    const searchButton = document.getElementById('project-search-button');
    const projectCards = document.querySelectorAll('.project-card[data-href]');

    projectCards.forEach(card => {
        card.style.cursor = 'pointer';
        card.addEventListener('click', (event) => {
            if (event.target.closest('a, button, input, textarea, select, label')) return;
            window.location.href = card.dataset.href;
        });
        card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                window.location.href = card.dataset.href;
            }
        });
    });

    searchButton.addEventListener('click', () => {
        performSearch();
    });

    searchInput.addEventListener('keyup', (event) => {
        if (event.key === 'Enter') {
            performSearch();
        }
    });

    function performSearch() {
        applyProjectVisibility(searchInput.value.toLowerCase());
    }

    function applyProjectVisibility(searchTerm = '') {
        let visibleCount = 0;
        projectItems.forEach(item => {
            const title = item.dataset.title ? item.dataset.title.toLowerCase() : ''; // Başlık data'sından al
            const description = item.querySelector('.project-content p') ? item.querySelector('.project-content p').textContent.toLowerCase() : '';
            const matchesFilter = currentFilter === 'all' || item.classList.contains(currentFilter);
            const matchesSearch = title.includes(searchTerm) || description.includes(searchTerm);

            if (matchesFilter && matchesSearch) {
                item.style.display = 'block';
                visibleCount += 1;
            } else {
                item.style.display = 'none';
            }
        });

        emptyState.classList.toggle('d-none', visibleCount > 0);
        lazyLoadInstance.update();
    }
});
</script>
