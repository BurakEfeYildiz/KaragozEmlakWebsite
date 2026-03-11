<?php
/**
 * Hizmetler Sayfası - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

// Sayfa bilgileri
$page_title = "Hizmetlerimiz | Karagöz Emlak & Dekorasyon";
$current_page = "services";

// Header'ı dahil et
require_once 'includes/header.php';

// Hizmetleri veritabanından çek
$services = [];
$sql = "SELECT id, slug, title, icon, overview_image, overview_description, detail_title, lead_description, detail_description, detail_image, cta_text
        FROM services
        ORDER BY position ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}

// Hizmet özelliklerini veritabanından çek
$service_features_sql = "SELECT service_id, icon, name, description FROM service_features ORDER BY position ASC";
$service_features_result = $conn->query($service_features_sql);
$service_features = [];
if ($service_features_result && $service_features_result->num_rows > 0) {
    while($row = $service_features_result->fetch_assoc()) {
        $service_features[$row['service_id']][] = $row;
    }
}

?>

<!-- Page Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3">Hizmetlerimiz</h1>
                    <p class="lead mb-4">Profesyonel Emlak ve Dekorasyon Çözümleri</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Hizmetlerimiz</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview -->
<section class="services-overview py-5 py-md-6">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">SUNDUĞUMUZ HİZMETLER</h6>
            <h2 class="display-5 fw-bold">Kaliteli ve Profesyonel Çözümler</h2>
            <div class="divider mx-auto"></div>
            <p class="mt-4 text-muted">Karagöz Emlak & Dekorasyon olarak, İzmir'de uzun yıllara dayanan tecrübemizle müşterilerimize kapsamlı gayrimenkul ve dekorasyon hizmetleri sunuyoruz. İhtiyaçlarınıza özel çözümler üretiyoruz.</p>
        </div>

        <div class="row g-4 mb-5">
            <?php
            if (!empty($services)) {
                foreach ($services as $row) {
                    echo '<div class="col-lg-6">';
                    echo '<div class="service-card h-100">';
                    echo '<div class="service-img">';
                    // Resim yolunu kontrol et (assets/img/services/ klasöründen)
                    $service_image = '';
                    if (!empty($row["overview_image"])) {
                        // Eğer zaten tam yolu içeriyorsa olduğu gibi kullan
                        if (strpos($row["overview_image"], 'assets/img/') === 0) {
                            $service_image = htmlspecialchars($row["overview_image"]);
                        } else {
                            // Sadece dosya adı ise yolu ekle
                            $service_image = 'assets/img/services/' . htmlspecialchars($row["overview_image"]);
                        }
                    } else {
                        $service_image = 'assets/img/placeholder.svg';
                    }
                    echo '<img src="'. $service_image .'" alt="'. htmlspecialchars($row["title"]) .'" class="img-fluid" style="height: 250px; object-fit: cover;">';
                    echo '</div>';
                    echo '<div class="service-content p-4">';
                    if (!empty($row["icon"])) {
                        echo '<div class="service-icon" aria-hidden="true">';
                        echo '<i class="'. htmlspecialchars($row["icon"]) .'"></i>';
                        echo '</div>';
                    }
                    echo '<h3 class="fs-4 fw-bold mb-3">' . htmlspecialchars($row["title"]) . '</h3>';
                    echo '<p class="text-muted mb-4">' . htmlspecialchars($row["overview_description"]) . '</p>';
                    echo '<a href="#' . htmlspecialchars($row["slug"]) . '" class="service-link text-primary fw-bold d-flex align-items-center">';
                    echo 'Detaylı Bilgi <i class="fas fa-arrow-right ms-2"></i>';
                    echo '</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p class='text-center'>Henüz hizmet eklenmedi.</p>";
            }
            ?>
        </div>
    </div>
</section>

<?php
// Hizmetleri sırayla detaylı olarak göster
if (!empty($services)) {
    $i = 0;
    foreach ($services as $row) {
        $i++;
        $is_even = ($i % 2 == 0);
        ?>
        <!-- <?php echo htmlspecialchars($row["title"]); ?> Detail -->
        <section id="<?php echo htmlspecialchars($row["slug"]); ?>" class="service-detail py-5 py-md-6 <?php if ($is_even) echo 'bg-light'; ?>">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 <?php if ($is_even) echo 'order-lg-2'; ?> mb-4 mb-lg-0">
                        <div class="service-detail-img rounded shadow overflow-hidden">
                            <?php
                            // Detail image yolunu belirle
                            $detail_img = '';
                            if (!empty($row["detail_image"])) {
                                // Eğer zaten tam yolu içeriyorsa olduğu gibi kullan
                                if (strpos($row["detail_image"], 'assets/img/') === 0 || strpos($row["detail_image"], 'http') === 0) {
                                    $detail_img = htmlspecialchars($row["detail_image"]);
                                } else {
                                    // Sadece dosya adı ise yolu ekle
                                    $detail_img = 'assets/img/services/' . htmlspecialchars($row["detail_image"]);
                                }
                            } else {
                                $detail_img = 'assets/img/placeholder.svg';
                            }
                            ?>
                            <img src="<?php echo $detail_img; ?>" alt="<?php echo htmlspecialchars($row["title"]); ?>" class="img-fluid" style="height: 400px; object-fit: cover; width: 100%;" onerror="this.src='assets/img/placeholder.svg'">
                        </div>
                    </div>
                    <div class="col-lg-6 <?php if ($is_even) echo 'order-lg-1'; ?>">
                        <div class="service-detail-content <?php if ($is_even) echo 'pe-lg-4'; else echo 'ps-lg-4'; ?>">
                            <h6 class="text-primary fw-bold"><?php echo htmlspecialchars($row["title"]); ?></h6>
                            <h2 class="display-6 fw-bold mb-4"><?php echo htmlspecialchars($row["detail_title"]); ?></h2>
                            <p class="lead mb-3"><?php echo htmlspecialchars($row["lead_description"]); ?></p>
                            <p class="text-muted mb-4"><?php echo htmlspecialchars($row["detail_description"]); ?></p>

                            <div class="row g-4 mb-4">
                                <?php
                                if (isset($service_features[$row['id']])) {
                                    foreach ($service_features[$row['id']] as $feature) {
                                        echo '<div class="col-md-6">';
                                        echo '<div class="service-feature d-flex">';
                                        echo '<div class="feature-icon text-primary me-3">';
                                        echo '<i class="'. htmlspecialchars($feature["icon"]) .' fs-4"></i>';
                                        echo '</div>';
                                        echo '<div class="feature-content">';
                                        echo '<h5 class="fs-5 fw-bold">'. htmlspecialchars($feature["name"]) .'</h5>';
                                        echo '<p class="mb-0 text-muted">'. htmlspecialchars($feature["description"]) .'</p>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                }
                                ?>
                            </div>

                            <a href="iletisim.php" class="btn btn-primary"><?php echo htmlspecialchars($row["cta_text"]); ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
    }
} else {
    echo "<p class='text-center'>Henüz hizmet eklenmedi.</p>";
}
?>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="cta-inner bg-primary text-white p-5 rounded shadow text-center">
                    <h2 class="display-6 fw-bold mb-3">Profesyonel Hizmet için Bize Ulaşın</h2>
                    <p class="lead mb-4">İhtiyaçlarınız doğrultusunda size özel çözümler üretmek için ekibimiz hazır. Hemen iletişime geçin!</p>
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
