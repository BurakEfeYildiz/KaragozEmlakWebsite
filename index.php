<?php
/**
 * Ana Sayfa - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

// Sayfa bilgileri
$page_title = "Anahtar Teslim Tadilat ve Dekorasyon | Karagöz Emlak";
$page_description = "Karagöz Emlak & Dekorasyon, İzmir'de anahtar teslim tadilat, iç dekorasyon ve gayrimenkul hizmetleri sunar. Ev, ofis ve ticari alanlarda tek muhatapla güvenli çözümler üretir.";
$page_keywords = "anahtar teslim tadilat, iç dekorasyon, izmir tadilat, izmir dekorasyon, gayrimenkul danışmanlığı, ofis yenileme";
$current_page = "home";

// Header'ı dahil et
require_once 'includes/header.php';

// Gayrimenkulleri veritabanından çek
$sql = "SELECT p.id, p.title, p.status, p.price, p.location, p.bedrooms, p.bathrooms, p.area,
               COALESCE(pt.name, 'Emlak') AS property_type_name,
               COALESCE(MIN(pi.image_path), p.image) AS image
        FROM properties p
        LEFT JOIN property_types pt ON pt.id = p.property_type_id
        LEFT JOIN property_images pi ON pi.property_id = p.id
        GROUP BY p.id
        ORDER BY p.updated_at DESC
        LIMIT 3";
$result = $conn->query($sql);

// Ana sayfa hizmetleri (tamamı)
$home_services = [];
$services_result = $conn->query("SELECT id, title, slug, icon, overview_image, overview_description FROM services ORDER BY position ASC");
if ($services_result) {
    while ($row = $services_result->fetch_assoc()) {
        $home_services[] = $row;
    }
}

?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-slider">
        <div class="hero-slide" style="background-image: url('assets/img/hero/slide1.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-md-9">
                        <div class="hero-content hero-panel hero-panel-primary">
                            <span class="hero-eyebrow animate__animated animate__fadeInUp">İZMİR'DE ANAHTAR TESLİM HİZMET</span>
                            <h1 class="display-4 text-white fw-bold mb-4 animate__animated animate__fadeInUp hero-title-primary">Anahtar Teslim Tadilatta Güvenin Adresi</h1>
                            <p class="lead text-white mb-5 animate__animated animate__fadeInUp animate__delay-1s">Karagöz Emlak & Dekorasyon olarak İzmir’de; konut, ofis ve ticari alanlarda A’dan Z’ye tadilat, dekorasyon ve gayrimenkul çözümleri sunuyoruz.</p>
                            <div class="hero-actions animate__animated animate__fadeInUp animate__delay-2s">
                                <a href="iletisim.php" class="hero-glass-btn hero-glass-btn-primary">Ücretsiz Danışmanlık Alın</a>
                                <a href="projeler.php" class="hero-glass-btn hero-glass-btn-outline">Projeleri İnceleyin <i class="fas fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('assets/img/hero/slide2.jpg');">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-md-9">
                        <div class="hero-content hero-panel hero-panel-secondary">
                            <span class="hero-eyebrow animate__animated animate__fadeInUp">İÇ DEKORASYON VE YENİLEME</span>
                            <h1 class="display-4 text-white fw-bold mb-4 animate__animated animate__fadeInUp hero-title-secondary">İç Mekanlarda Estetik ve Fonksiyonellik</h1>
                            <p class="lead text-white mb-5 animate__animated animate__fadeInUp animate__delay-1s">Modern, klasik ve özel ölçü çözümlerle yaşam alanlarınıza daha güçlü bir görünüm ve daha verimli kullanım kazandırıyoruz.</p>
                            <div class="hero-actions animate__animated animate__fadeInUp animate__delay-2s">
                                <a href="hizmetler.php#ic-dekorasyon" class="hero-glass-btn hero-glass-btn-primary">İç Dekorasyonu Keşfedin</a>
                                <a href="hakkimizda.php" class="hero-glass-btn hero-glass-btn-outline">Kurumsal Yapıyı İnceleyin <i class="fas fa-arrow-right ms-2"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="trust-strip-section">
    <div class="container">
        <div class="section-header text-center mb-4">
            <h6 class="text-primary fw-bold">KARAGOZ FARKI</h6>
            <h2 class="display-6 fw-bold">Süreci Düzgün Yöneten Hizmet Yapısı</h2>
        </div>
        <div class="trust-strip">
            <div class="trust-strip-item">
                <div class="trust-strip-icon"><i class="fas fa-layer-group"></i></div>
                <strong>A'dan Z'ye Hizmet</strong>
                <span>Keşif, uygulama ve teslim tek ekipte toplanır.</span>
            </div>
            <div class="trust-strip-item">
                <div class="trust-strip-icon"><i class="fas fa-drafting-compass"></i></div>
                <strong>Estetik + İşlevsellik</strong>
                <span>Yaşam alanlarında görünüm kadar kullanım da önceliklidir.</span>
            </div>
            <div class="trust-strip-item">
                <div class="trust-strip-icon"><i class="fas fa-shield-alt"></i></div>
                <strong>Güven Belgeleri</strong>
                <span>Platform üyelikleri ve müşteri memnuniyeti rozetleriyle desteklenir.</span>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section py-5 py-md-6">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">HİZMETLERİMİZ</h6>
            <h2 class="display-5 fw-bold">Sizin İçin Sunduğumuz Hizmetler</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="row g-4 justify-content-center">
            <?php if (!empty($home_services)):
                foreach ($home_services as $service): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="service-card h-100">
                            <div class="service-img">
                                <?php
                                $service_image = '';
                                if (!empty($service['overview_image'])) {
                                    if (strpos($service['overview_image'], 'assets/img/') === 0) {
                                        $service_image = htmlspecialchars($service['overview_image']);
                                    } else {
                                        $service_image = 'assets/img/services/' . htmlspecialchars($service['overview_image']);
                                    }
                                }
                                ?>
                                <img src="<?php echo $service_image; ?>" alt="<?php echo htmlspecialchars($service['title']); ?>" class="img-fluid">
                            </div>
                            <div class="service-content p-4">
                                <?php if (!empty($service['icon'])): ?>
                                    <div class="service-icon" aria-hidden="true">
                                        <i class="<?php echo htmlspecialchars($service['icon']); ?>"></i>
                                    </div>
                                <?php endif; ?>
                                <h3 class="fs-4 fw-bold mb-3"><?php echo htmlspecialchars($service['title']); ?></h3>
                                <p class="text-muted mb-4"><?php echo htmlspecialchars($service['overview_description']); ?></p>
                                <a href="hizmetler.php#<?php echo htmlspecialchars($service['slug']); ?>" class="service-link text-primary fw-bold d-flex align-items-center">
                                    Detaylı Bilgi <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <p class="text-center">Henüz hizmet eklenmedi.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="home-value-section py-5">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">NEDEN KARAGOZ?</h6>
            <h2 class="display-6 fw-bold">Karar Vermeyi Kolaylaştıran Net Avantajlar</h2>
            <div class="divider mx-auto"></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-layer-group"></i></div>
                    <h3>Tek Elden Organizasyon</h3>
                    <p>Emlak, tadilat ve dekorasyon süreçleri tek yapı içinde koordine edilir.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-tools"></i></div>
                    <h3>Temiz İşçilik</h3>
                    <p>Kaliteli malzeme ve kontrollü uygulama ile kalıcı sonuç hedeflenir.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-stopwatch"></i></div>
                    <h3>Süre Disiplini</h3>
                    <p>İş planı oluşturulur, teslim takvimi baştan netleştirilir.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card h-100">
                    <div class="value-icon"><i class="fas fa-headset"></i></div>
                    <h3>Satış Sonrası Destek</h3>
                    <p>Teslim sonrası ihtiyaçlarda da iletişim ve destek devam eder.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section py-5 py-md-6 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-img position-relative">
                    <img src="assets/img/about/about-main.jpg" alt="Karagöz Emlak & Dekorasyon" class="img-fluid rounded shadow">

                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content ps-lg-4">
                    <h6 class="text-primary fw-bold">HAKKIMIZDA</h6>
                    <h2 class="display-6 fw-bold mb-4">İzmir'in Güvenilir Emlak ve Dekorasyon Firması</h2>
                    <p class="lead mb-4">Karagöz Emlak & Dekorasyon; tadilat, dekorasyon, inşaat ve gayrimenkul alanlarında faaliyet gösteren, müşteri memnuniyetini esas alan bir hizmet firmasıdır. Her projede kalite, güven ve sürdürülebilir çözümleri ön planda tutarız.</p>

                    <div class="row stats g-4 mb-4">
                        <div class="col-sm-4 col-6">
                            <div class="stat-item text-center">
                                <h3 class="counter text-primary fw-bold mb-2" data-count="500">0</h3>
                                <p class="mb-0 fw-medium">Tamamlanan Satış</p>
                            </div>
                        </div>
                        <div class="col-sm-4 col-6">
                            <div class="stat-item text-center">
                                <h3 class="counter text-primary fw-bold mb-2" data-count="300">0</h3>
                                <p class="mb-0 fw-medium">Dekorasyon Projesi</p>
                            </div>
                        </div>
                        <div class="col-sm-4 col-6">
                            <div class="stat-item text-center">
                                <h3 class="counter text-primary fw-bold mb-2" data-count="98">0</h3>
                                <p class="mb-0 fw-medium">Müşteri Memnuniyeti</p>
                            </div>
                        </div>
                    </div>

                    <a href="hakkimizda.php" class="btn btn-primary">Daha Fazla Bilgi</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Properties Section -->
<section class="properties-section py-5 py-md-6">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">GAYRİMENKUL PORTFÖYÜMÜZ</h6>
            <h2 class="display-5 fw-bold">Öne Çıkan Gayrimenkuller</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="row g-4">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="col-lg-4 col-md-6">';
                    echo '<a href="property_detail.php?id=' . htmlspecialchars($row["id"]) . '" class="property-card-link">'; // Added the link here
                    echo '<div class="property-card h-100">';
                    echo '<div class="property-img position-relative">';
                    $property_image = (string) ($row["image"] ?? '');
                    if ($property_image === '') {
                        $property_image = 'assets/img/placeholder.svg';
                    } elseif (strpos($property_image, 'assets/img/') !== 0) {
                        $property_image = 'assets/img/properties/' . $property_image;
                    }
                    echo '<img src="' . htmlspecialchars($property_image) . '" alt="' . htmlspecialchars($row["title"]) . '" class="img-fluid">';
                    echo '<span class="property-badge badge bg-primary">' . htmlspecialchars($row["status"]) . '</span>';
                    echo '<span class="property-type badge bg-dark">' . htmlspecialchars($row["property_type_name"] ?? 'Emlak') . '</span>';
                    echo '</div>';
                    echo '<div class="property-content p-4">';
                    echo '<h3 class="fs-5 fw-bold mb-2">' . htmlspecialchars($row["title"]) . '</h3>';
                    echo '<p class="text-muted location mb-3"><i class="fas fa-map-marker-alt me-2"></i>' . htmlspecialchars($row["location"]) . '</p>';
                    echo '<div class="price-info d-flex justify-content-between align-items-center mb-3">';
                    echo '<span class="price fw-bold fs-4 text-primary">₺' . number_format($row["price"]) . '</span>';
                    echo '</div>';
                    echo '<div class="property-features d-flex justify-content-between pt-3 border-top">';
                    echo '<span><i class="fas fa-bed me-2 text-primary"></i>' . htmlspecialchars($row["bedrooms"]) . ' Yatak Odası</span>';
                    echo '<span><i class="fas fa-bath me-2 text-primary"></i>' . htmlspecialchars($row["bathrooms"]) . ' Banyo</span>';
                    echo '<span><i class="fas fa-ruler-combined me-2 text-primary"></i>' . htmlspecialchars($row["area"]) . ' m²</span>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</a>'; // closing the link
                    echo '</div>';
                }
            } else {
                echo "<p class='text-center'>Henüz gayrimenkul eklenmedi.</p>";
            }
            ?>
        </div>

        <div class="text-center mt-5">
            <a href="emlak.php" class="btn btn-outline-primary">Tüm Gayrimenkuller <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section py-5 py-md-6" style="background: linear-gradient(rgba(13, 110, 253, 0.9), rgba(13, 110, 253, 0.9)), url('assets/img/testimonials-bg.jpg') center/cover no-repeat;">
    <div class="container">
        <div class="section-header text-center mb-5 text-white">
            <h6 class="fw-bold">MÜŞTERİ YORUMLARI</h6>
            <h2 class="display-5 fw-bold">Müşterilerimiz Ne Diyor?</h2>
            <div class="divider bg-white mx-auto"></div>
        </div>

        <div class="testimonial-slider">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="testimonial-carousel">
                        <!-- Testimonial 1 -->
                        <div class="testimonial-item text-center p-4">
                            <div class="testimonial-content bg-white p-4 rounded shadow-sm mb-4 position-relative">
                                <p class="mb-0 text-muted">"Karagöz Emlak ile yeni evimizi bulduk ve dekorasyon hizmetleri ile hayalimizdeki eve kavuştuk. Profesyonel yaklaşımları ve kaliteli hizmetleri için teşekkür ederiz."</p>
                            </div>
                            <div class="testimonial-author">
                                <h5 class="mt-3 mb-0 text-white">Ahmet Yılmaz</h5>
                                <p class="text-white-50 mb-0">Karşıyaka</p>
                            </div>
                        </div>

                        <!-- Testimonial 2 -->
                        <div class="testimonial-item text-center p-4">
                            <div class="testimonial-content bg-white p-4 rounded shadow-sm mb-4 position-relative">
                                <p class="mb-0 text-muted">"Evimizin dekorasyonunda harika işler çıkardılar. Zevkli, kaliteli ve zamanında teslim edilen bir hizmet aldık. Kesinlikle tavsiye ediyorum."</p>
                            </div>
                            <div class="testimonial-author">
                                <h5 class="mt-3 mb-0 text-white">Ayşe Kaya</h5>
                                <p class="text-white-50 mb-0">Alsancak</p>
                            </div>
                        </div>

                        <!-- Testimonial 3 -->
                        <div class="testimonial-item text-center p-4">
                            <div class="testimonial-content bg-white p-4 rounded shadow-sm mb-4 position-relative">
                                <p class="mb-0 text-muted">"İş yerimizin dekorasyonunu onlara emanet ettik ve sonuçtan çok memnun kaldık. Her detayı düşünmüşler. Emlak danışmanlıkları da çok iyi, ikinci yatırımımızı da onlar sayesinde yaptık."</p>
                            </div>
                            <div class="testimonial-author">
                                <h5 class="mt-3 mb-0 text-white">Mehmet Demir</h5>
                                <p class="text-white-50 mb-0">Bornova</p>
                            </div>
                        </div>
                    </div>
                </div>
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
                    <h2 class="display-6 fw-bold mb-3">Hayalinizdeki Ev için İlk Adımı Atın</h2>
                    <p class="lead mb-4">İhtiyaçlarınız doğrultusunda size özel çözümler üretmek için ekibimiz hazır. Hemen iletişime geçin!</p>
                    <a href="iletisim.php" class="btn btn-light btn-lg">Ücretsiz Danışmanlık <i class="fas fa-arrow-right ms-2"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sayaç Animasyonu için gerekli script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sayaç Animasyonu
        function animateCounter(element, endValue, duration = 2000) {
            let startValue = 0;
            const increment = Math.trunc(endValue / (duration / 16)); // 60 FPS

            function updateCounter() {
                startValue += increment;
                element.textContent = startValue;

                if (startValue < endValue) {
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = endValue; // Son değeri garanti et
                }
            }

            updateCounter();
        }

        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const endValue = parseInt(counter.dataset.count);
            animateCounter(counter, endValue);
        });
    });
</script>

<?php
// Footer'ı dahil et
require_once 'includes/footer.php';
?>
