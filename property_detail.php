<?php
/**
 * Blog Detay Sayfası (Property Detail Equivalent) - Updated for your table schema
 */

// Veritabanı bağlantısı (includes/db.php)
require_once 'includes/db.php';

// Property ID'sini al (URL'den veya GET isteğinden)
$property_id = isset($_GET['id']) && is_numeric($_GET['id']) ? intval($_GET['id']) : 0;

// Geçersiz property ID'si durumu
if ($property_id <= 0) {
    $page_title = "Geçersiz Emlak ID'si | Karagöz Emlak & Dekorasyon";
    $current_page = "emlak";
    require_once 'includes/header.php';
    echo "<p class='text-center my-5'>Geçersiz emlak ID'si.</p>";
    require_once 'includes/footer.php';
    exit();
}

// Property'yi veritabanından çek (admin panel yapısı ile - ilişkili tablolarla birlikte)
$property_sql = "SELECT p.*, 
                        pt.name as property_type_name,
                        c.name as city_name,
                        d.name as district_name,
                        n.name as neighborhood_name
                 FROM properties p
                 LEFT JOIN property_types pt ON p.property_type_id = pt.id
                 LEFT JOIN cities c ON p.city_id = c.id
                 LEFT JOIN districts d ON p.district_id = d.id
                 LEFT JOIN neighborhoods n ON p.neighborhood_id = n.id
                 WHERE p.id = ?";
$property_stmt = $conn->prepare($property_sql);
$property_stmt->bind_param("i", $property_id);
$property_stmt->execute();
$property_result = $property_stmt->get_result();

// Property bulunamadıysa
if ($property_result->num_rows === 0) {
    $page_title = "Emlak Bulunamadı | Karagöz Emlak & Dekorasyon";
    $current_page = "emlak";
    require_once 'includes/header.php';
    echo "<p class='text-center my-5'>Emlak bulunamadı.</p>";
    require_once 'includes/footer.php';
    exit();
}

$property = $property_result->fetch_assoc();

// Property Images'ı getir (image_path alanını kullan)
$images_sql = "SELECT image_path FROM property_images WHERE property_id = ? ORDER BY position ASC";
$images_stmt = $conn->prepare($images_sql);
$images_stmt->bind_param("i", $property_id);
$images_stmt->execute();
$images_result = $images_stmt->get_result();
$property_images = [];
while ($img = $images_result->fetch_assoc()) {
    $property_images[] = $img['image_path'];
}

// Property Features'ı getir (İlişkili tablolardan)
$features_sql = "SELECT f.id, f.name FROM features f
                 INNER JOIN property_features pf ON f.id = pf.feature_id
                 WHERE pf.property_id = ?
                 ORDER BY f.name ASC";
$features_stmt = $conn->prepare($features_sql);
$features_stmt->bind_param("i", $property_id);
$features_stmt->execute();
$features_result = $features_stmt->get_result();
$property_features = [];
while ($feat = $features_result->fetch_assoc()) {
    $property_features[] = $feat;
}

// Sayfa bilgileri
$page_title = htmlspecialchars($property["title"]) . " | Karagöz Emlak & Dekorasyon";
$current_page = "emlak"; // or "emlak-detay"

// Header'ı dahil et
require_once 'includes/header.php';

?>

<!-- Property Detay Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3"><?php echo htmlspecialchars($property["title"]); ?></h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item"><a href="emlak.php" class="text-white-50">Emlak</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page"><?php echo htmlspecialchars($property["title"]); ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Property Detay İçerik -->
<section class="property-detail-section py-5 py-md-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="property-detail-content">
                    <!-- Resimler Galerisi (Sahibinden.com Stili) -->
                    <?php if (!empty($property_images)): ?>
                        <div class="property-gallery mb-4">
                            <!-- Ana Resim -->
                            <div class="main-image-container mb-3 position-relative rounded shadow overflow-hidden" style="height: 500px; background: #f5f5f5;">
                                <img id="mainImage" src="<?php echo htmlspecialchars('assets/img/properties/' . $property_images[0]); ?>" alt="<?php echo htmlspecialchars($property["title"]); ?>" class="w-100 h-100" style="object-fit: contain; cursor: zoom-in;" onclick="openImageZoom('<?php echo htmlspecialchars('assets/img/properties/' . $property_images[0]); ?>')">
                            </div>

                            <!-- Minik Resimler (Thumbnail) -->
                            <?php if (count($property_images) > 1): ?>
                                <div class="thumbnail-container" style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 10px;">
                                    <?php foreach ($property_images as $index => $image): ?>
                                        <div class="thumbnail-item" style="flex: 0 0 auto; cursor: pointer; border: 3px solid <?php echo $index === 0 ? '#007bff' : '#ddd'; ?>; border-radius: 6px; overflow: hidden; transition: all 0.3s ease;">
                                            <img src="<?php echo htmlspecialchars('assets/img/properties/' . $image); ?>" 
                                                 alt="Resim <?php echo $index + 1; ?>" 
                                                 class="thumbnail-img" 
                                                 style="width: 80px; height: 80px; object-fit: cover; display: block;"
                                                 onclick="changeMainImage('<?php echo htmlspecialchars('assets/img/properties/' . $image); ?>', this)"
                                                >
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php elseif (!empty($property["image"])): ?>
                        <img src="<?php echo htmlspecialchars($property["image"]); ?>" alt="<?php echo htmlspecialchars($property["title"]); ?>" class="img-fluid rounded shadow mb-4" style="height: 400px; object-fit: cover; width: 100%;">
                    <?php else: ?>
                        <div class="bg-light rounded shadow mb-4 d-flex align-items-center justify-content-center" style="height: 400px;">
                            <div class="text-center">
                                <i class="fas fa-image fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Resim Bulunamadı</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <h2 class="display-6 fw-bold mb-3"><?php echo htmlspecialchars($property["title"]); ?></h2>
                    
                    <!-- Konum Bilgisi -->
                    <?php 
                    $location_display = '';
                    if (!empty($property["city_name"])) {
                        $location_display = htmlspecialchars($property["city_name"]);
                        if (!empty($property["district_name"])) {
                            $location_display .= ' / ' . htmlspecialchars($property["district_name"]);
                        }
                        if (!empty($property["neighborhood_name"])) {
                            $location_display .= ' / ' . htmlspecialchars($property["neighborhood_name"]);
                        }
                    }
                    ?>
                    <p class="text-muted mb-4"><i class="fas fa-map-marker-alt me-2"></i> <?php echo !empty($location_display) ? $location_display : 'Lokasyon bilgisi yok'; ?></p>

                    <div class="property-features d-flex justify-content-around py-3 border-top border-bottom mb-4">
                        <div><i class="fas fa-bed me-2 text-primary"></i><?php echo htmlspecialchars($property["bedrooms"]); ?> Yatak Odası</div>
                        <div><i class="fas fa-bath me-2 text-primary"></i><?php echo htmlspecialchars($property["bathrooms"]); ?> Banyo</div>
                        <div><i class="fas fa-ruler-combined me-2 text-primary"></i><?php echo htmlspecialchars($property["area"]); ?> m²</div>
                    </div>

                    <!-- Özellikler Listesi -->
                    <?php if (!empty($property_features)): ?>
                        <div class="property-features-list mb-4">
                            <h3 class="fs-5 fw-bold mb-3">Özellikler</h3>
                            <div class="row g-2">
                                <?php foreach ($property_features as $feature): ?>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span><?php echo htmlspecialchars($feature['name']); ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="property-description">
                        <h3 class="fs-5 fw-bold mb-3">Açıklama</h3>
                        <p><?php echo htmlspecialchars($property["description"]); ?></p>
                    </div>

                    <?php if (!empty($property["short_description"])): ?>
                        <div class="property-short-description">
                            <h3 class="fs-5 fw-bold mb-3">Kısa Açıklama</h3>
                            <p><?php echo htmlspecialchars($property["short_description"]); ?></p>
                        </div>
                    <?php endif; ?>

                </div>


            </div>

            <!-- Kenar Çubuğu (Sidebar) -->
            <div class="col-lg-4">
                <div class="sidebar">
                    <div class="widget">
                        <h4 class="widget-title">Fiyat</h4>
                        <p class="fs-3 fw-bold text-primary">₺<?php echo number_format($property["price"]); ?></p>
                    </div>

                    <div class="widget">
                        <h4 class="widget-title">İletişim</h4>
                        <p>İlan ile ilgili daha fazla bilgi almak için lütfen iletişime geçin:</p>
                        <p><i class="fas fa-phone me-2"></i> 0555 444 33 22</p>
                        <p><i class="fas fa-envelope me-2"></i> info@karagozEmlak.com</p>
                    </div>

                    <!-- Add other widgets here as needed -->
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Zoom Modal -->
<div id="imageZoomModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; align-items: center; justify-content: center;">
    <div style="position: relative; width: 90%; max-width: 900px; height: 90vh;">
        <img id="zoomImage" src="" style="width: 100%; height: 100%; object-fit: contain;">
        <button onclick="closeImageZoom()" style="position: absolute; top: 10px; right: 10px; background: white; border: none; width: 40px; height: 40px; border-radius: 50%; font-size: 24px; cursor: pointer; display: flex; align-items: center; justify-content: center;">×</button>
        <button onclick="zoomImageIn()" style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.3); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; font-size: 24px; cursor: pointer;">+</button>
        <button onclick="zoomImageOut()" style="position: absolute; top: 50%; right: 10px; transform: translateY(-50%); background: rgba(255,255,255,0.3); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; font-size: 24px; cursor: pointer;">−</button>
    </div>
</div>

<script>
let currentZoom = 1;

// Resim galerisi - minik resimlere tıklandığında ana resim değiş
function changeMainImage(imageSrc, element) {
    // Ana resmi değiştir
    document.getElementById('mainImage').src = imageSrc;
    
    // Tüm thumbnail'ların border'ını sıfırla
    document.querySelectorAll('.thumbnail-item').forEach(item => {
        item.style.borderColor = '#ddd';
    });
    
    // Seçilen thumbnail'ın border'ını mavi yap
    element.closest('.thumbnail-item').style.borderColor = '#007bff';
}

// Zoom Modal Aç
function openImageZoom(imageSrc) {
    const modal = document.getElementById('imageZoomModal');
    const zoomImg = document.getElementById('zoomImage');
    zoomImg.src = imageSrc;
    modal.style.display = 'flex';
    currentZoom = 1;
    zoomImg.style.transform = 'scale(1)';
}

// Zoom Modal Kapat
function closeImageZoom() {
    document.getElementById('imageZoomModal').style.display = 'none';
    currentZoom = 1;
}

// Zoom In
function zoomImageIn() {
    currentZoom += 0.2;
    if (currentZoom > 3) currentZoom = 3;
    document.getElementById('zoomImage').style.transform = `scale(${currentZoom})`;
}

// Zoom Out
function zoomImageOut() {
    currentZoom -= 0.2;
    if (currentZoom < 1) currentZoom = 1;
    document.getElementById('zoomImage').style.transform = `scale(${currentZoom})`;
}

// ESC tuşu ile modal kapat
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageZoom();
    }
});

// Sayfayı yüklendiğinde ilk thumbnail'ı aktif et
document.addEventListener('DOMContentLoaded', function() {
    const firstThumbnail = document.querySelector('.thumbnail-item');
    if (firstThumbnail) {
        firstThumbnail.style.borderColor = '#007bff';
    }
});
</script>

<?php

// Footer'ı dahil et
require_once 'includes/footer.php';

// Veritabanı bağlantısını kapat
$conn->close();
?>