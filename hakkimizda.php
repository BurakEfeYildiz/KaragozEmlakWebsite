<?php
/**
 * Hakkımızda Sayfası - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

// Sayfa bilgileri
$page_title = "Hakkımızda | Karagöz Emlak & Dekorasyon";
$current_page = "about";

// Header'ı dahil et
require_once 'includes/header.php';

// Ekip üyelerini veritabanından çek
$team_sql = "SELECT * FROM team_members ORDER BY position ASC";
$team_result = $conn->query($team_sql);

?>

<!-- Page Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3">Hakkımızda</h1>
                    <p class="lead mb-4">İzmir'in En Güvenilir Emlak ve Dekorasyon Firması</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Hakkımızda</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-page-section py-5 py-md-6">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-img position-relative">
                    <img src="assets/img/about/about-main.jpg" alt="Karagöz Emlak & Dekorasyon" class="img-fluid rounded shadow" style="border-radius: 15px;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-content ps-lg-4">
                    <div class="mb-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">BİZ KİMİZ?</span>
                    </div>
                    <h2 class="display-5 fw-bold mb-4">İzmir'in Güvenilir Emlak ve Dekorasyon Firması</h2>
                    <p class="lead text-muted mb-4">Karagöz Emlak & Dekorasyon; tadilat, dekorasyon, inşaat ve gayrimenkul alanlarında faaliyet gösteren, müşteri memnuniyetini esas alan bir hizmet firmasıdır. Her projede kalite, güven ve sürdürülebilir çözümleri ön planda tutarız.</p>

                    <div class="row stats g-4 mb-4">
                        <div class="col-sm-4 col-6">
                            <div class="stat-item text-center">
                                <h3 class="counter fw-bold mb-2" data-count="500" style="font-size: 2.5rem; color: var(--primary-color);">0</h3>
                                <p class="mb-0 fw-medium text-muted">Tamamlanan Satış</p>
                            </div>
                        </div>
                        <div class="col-sm-4 col-6">
                            <div class="stat-item text-center">
                                <h3 class="counter fw-bold mb-2" data-count="300" style="font-size: 2.5rem; color: var(--primary-color);">0</h3>
                                <p class="mb-0 fw-medium text-muted">Dekorasyon Projesi</p>
                            </div>
                        </div>
                        <div class="col-sm-4 col-6">
                            <div class="stat-item text-center">
                                <h3 class="counter fw-bold mb-2" data-count="98" style="font-size: 2.5rem; color: var(--primary-color);">0</h3>
                                <p class="mb-0 fw-medium text-muted">Müşteri Memnuniyeti %</p>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="iletisim.php" class="btn btn-primary px-4">
                            <i class="fas fa-arrow-right me-2"></i>İletişime Geçin
                        </a>
                        <a href="hizmetler.php" class="btn btn-outline-primary px-4">
                            <i class="fas fa-star me-2"></i>Hizmetlerimiz
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Vision & Mission -->
<section class="vision-mission-section py-5 py-md-6 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="mb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">VİZYONUMUZ & MİSYONUMUZ</span>
            </div>
            <h2 class="display-4 fw-bold mb-3">Hedeflerimiz ve Değerlerimiz</h2>
            <p class="lead text-muted">Biz, müşterilerimiz için en iyi hizmeti sunmaya ve sektörde yenilikçi olmaya kararlıyız.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="vision-mission-card bg-white h-100 p-4 rounded shadow-sm">
                    <div class="card-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-4 d-inline-block">
                        <i class="fas fa-eye fs-3"></i>
                    </div>
                    <h3 class="fs-4 fw-bold mb-3">Vizyonumuz</h3>
                    <p class="text-muted mb-0">İzmir ve çevresinde emlak ve dekorasyon sektörünün lider firması olmak, yenilikçi ve müşteri odaklı yaklaşımımızla sektöre yön vermek. Müşterilerimizin hayallerindeki yaşam alanlarını yaratmak için sürekli kendimizi geliştirerek, güvenilir ve kaliteli hizmet anlayışımızla referans noktası olmayı hedefliyoruz.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="vision-mission-card bg-white h-100 p-4 rounded shadow-sm">
                    <div class="card-icon bg-primary bg-opacity-10 text-primary rounded-circle p-3 mb-4 d-inline-block">
                        <i class="fas fa-bullseye fs-3"></i>
                    </div>
                    <h3 class="fs-4 fw-bold mb-3">Misyonumuz</h3>
                    <p class="text-muted mb-0">Müşterilerimizin ihtiyaç ve beklentilerini en üst düzeyde karşılayarak, gayrimenkul alım-satım ve dekorasyon süreçlerini güvenli, şeffaf ve profesyonel şekilde yönetmek. Uzman kadromuz ve kalite standartlarımızla müşteri memnuniyetini her zaman ön planda tutarak, yaşam alanlarını değer katan hizmetler sunmak.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="why-choose-section py-5 py-md-6">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2 mb-4 mb-lg-0">
                <div class="why-choose-content ps-lg-4">
                    <div class="mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">NEDEN KARAGÖZ EMLAK & DEKORASYON?</span>
                    </div>
                    <h2 class="display-5 fw-bold mb-4">Fark Yaratan Hizmet Anlayışımız</h2>
                    <p class="lead text-muted mb-4">Karagöz Emlak & Dekorasyon olarak, müşterilerimize sunduğumuz hizmetlerde fark yaratıyoruz. İşte bizi tercih etmeniz için sebepler:</p>

                    <div class="why-choose-features mb-4">
                        <div class="feature-item d-flex mb-4 align-items-center">
                            <div class="feature-icon me-3">
                                <img src="assets/img/icons/check.svg" alt="Check Icon" width="32" height="32">
                            </div>
                            <div class="feature-content">
                                <h4 class="fs-5 fw-bold mb-2">Tek elden A’dan Z’ye hizmet</h4>
                                <p class="text-muted mb-0">Emlak danışmanlığından dekorasyona, tadilattan inşaata kadar tüm ihtiyaçlarınızı tek elden karşılıyoruz. Sürecin her aşamasında yanınızdayız.</p>
                            </div>
                        </div>
                        <div class="feature-item d-flex mb-4 align-items-center">
                            <div class="feature-icon me-3">
                                <img src="assets/img/icons/check.svg" alt="Check Icon" width="32" height="32">
                            </div>
                            <div class="feature-content">
                                <h4 class="fs-5 fw-bold mb-2">Zamanında teslim garantisi</h4>
                                <p class="text-muted mb-0">Projelerinizi belirlenen süre içinde tamamlama garantisi veriyoruz. Zamanında teslim, müşteri memnuniyetimizin temel taşlarından biridir.</p>
                            </div>
                        </div>
                        <div class="feature-item d-flex mb-4 align-items-center">
                            <div class="feature-icon me-3">
                                <img src="assets/img/icons/check.svg" alt="Check Icon" width="32" height="32">
                            </div>
                            <div class="feature-content">
                                <h4 class="fs-5 fw-bold mb-2">Kaliteli malzeme ve temiz işçilik</h4>
                                <p class="text-muted mb-0">En kaliteli malzemeleri kullanıyor, titiz ve profesyonel işçilikle projelerinizi hayata geçiriyoruz. Her detayda mükemmellik hedefliyoruz.</p>
                            </div>
                        </div>
                        <div class="feature-item d-flex mb-4 align-items-center">
                            <div class="feature-icon me-3">
                                <img src="assets/img/icons/check.svg" alt="Check Icon" width="32" height="32">
                            </div>
                            <div class="feature-content">
                                <h4 class="fs-5 fw-bold mb-2">Şeffaf fiyatlandırma</h4>
                                <p class="text-muted mb-0">Tüm fiyatlandırmalarımız şeffaf ve önceden belirlenmiştir. Gizli maliyet yoktur. Size en uygun çözümü sunmak için detaylı teklif hazırlıyoruz.</p>
                            </div>
                        </div>
                        <div class="feature-item d-flex align-items-center">
                            <div class="feature-icon me-3">
                                <img src="assets/img/icons/check.svg" alt="Check Icon" width="32" height="32">
                            </div>
                            <div class="feature-content">
                                <h4 class="fs-5 fw-bold mb-2">Satış sonrası destek</h4>
                                <p class="text-muted mb-0">Hizmetlerimiz teslimattan sonra bitmez. Satış sonrası destek ve bakım hizmetlerimizle her zaman yanınızdayız.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <div class="why-choose-img position-relative">
                    <img src="assets/img/about/why-choose-us.jpg" alt="Neden Bizi Seçmelisiniz" class="img-fluid rounded shadow">

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Certificates Section -->
<section class="certificates-section py-5 py-md-6 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="mb-3">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">BELGELERİMİZ</span>
            </div>
            <h2 class="display-5 fw-bold mb-3">Güvenilir Hizmet Belgeleri</h2>
            <p class="lead text-muted mb-0">Karagöz Emlak & Dekorasyon olarak hizmet kalitemizi belgeleyen platform üyelik ve başarı rozetlerimizi şeffaf şekilde paylaşıyoruz.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="certificate-card h-100">
                    <img src="assets/img/about/armut-hizmet-belgesi.jpg" alt="Armut 2026 Hizmet Veren Belgesi" class="img-fluid">
                    <div class="certificate-content">
                        <h3 class="fs-5 fw-bold mb-1">Armut 2026 Hizmet Veren Belgesi</h3>
                        <p class="text-muted mb-0">Hizmet puanı ve müşteri memnuniyeti odaklı değerlendirme belgesi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-5">
                <div class="certificate-card h-100">
                    <img src="assets/img/about/armut-uyelik-badgesi.jpg" alt="Armut.com Üyelik Rozeti 2026" class="img-fluid">
                    <div class="certificate-content">
                        <h3 class="fs-5 fw-bold mb-1">Armut.com Üyelik Rozeti 2026</h3>
                        <p class="text-muted mb-0">Platform üyeliğimizi ve aktif hizmet sağlayıcı profilimizi gösterir.</p>
                    </div>
                </div>
            </div>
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


<?php
// Footer'ı dahil et
require_once 'includes/footer.php';
?>

<script>
    // Sayaç Animasyonu - hakkımızda sayfası için
    document.addEventListener('DOMContentLoaded', function() {
        function animateCounter(element, endValue, duration = 2000) {
            let startValue = 0;
            const increment = Math.trunc(endValue / (duration / 16)); // 60 FPS

            function updateCounter() {
                startValue += increment;
                element.textContent = startValue;

                if (startValue < endValue) {
                    requestAnimationFrame(updateCounter);
                } else {
                    element.textContent = endValue;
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

<style>
/* Ek CSS stilleri (isteğe bağlı) */
@media (max-width: 768px) {
    .page-banner {
        min-height: 250px; /* Mobil cihazlarda daha küçük bir yükseklik */
    }
    .page-banner-content h1 {
        font-size: 2.2rem; /* Mobil cihazlarda daha küçük bir başlık boyutu */
    }
}
</style>
