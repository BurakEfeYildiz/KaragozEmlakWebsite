<?php
/**
 * Header dosyası - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

require_once __DIR__ . '/db.php';

$site_info = [
    'about_summary' => 'Karagöz Emlak & Dekorasyon; tadilat, dekorasyon, inşaat ve gayrimenkul alanlarında faaliyet gösteren, müşteri memnuniyetini esas alan bir hizmet firmasıdır. Her projede kalite, güven ve sürdürülebilir çözümleri ön planda tutarız.',
    'address' => 'Adres bilgisi',
    'phone_primary' => '(000) 000 00 00',
    'phone_secondary' => '',
    'email_primary' => 'info@example.com',
    'email_secondary' => '',
    'working_hours_weekday' => 'Pazartesi-Cumartesi: 09:00 - 18:00',
    'working_hours_weekend' => ''
];
$site_social_links = [];
$header_services = [];

$info_result = $conn->query("SELECT address, phone_primary, phone_secondary, email_primary, email_secondary, working_hours_weekday, working_hours_weekend FROM site_info ORDER BY id DESC LIMIT 1");
if ($info_result && $info_result->num_rows > 0) {
    $site_info = array_merge($site_info, $info_result->fetch_assoc());
}

$social_result = $conn->query("SELECT platform, url, icon_class FROM site_social_links WHERE is_active = 1 ORDER BY position ASC");
if ($social_result) {
    while ($row = $social_result->fetch_assoc()) {
        $site_social_links[] = $row;
    }
}

$services_result = $conn->query("SELECT id, slug, title FROM services ORDER BY position ASC LIMIT 8");
if ($services_result) {
    while ($service_row = $services_result->fetch_assoc()) {
        if (!empty($service_row['slug']) && !empty($service_row['title'])) {
            $header_services[] = $service_row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_description ?? 'Karagöz Emlak & Dekorasyon - İzmir\'de güvenilir emlak ve dekorasyon hizmetleri. Ev alım satım, kiralama ve profesyonel dekorasyon çözümleri.'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords ?? 'emlak, dekorasyon, İzmir emlak, İzmir dekorasyon, ev alım satım, kiralık daire, iç tasarım, ev dekorasyonu'); ?>">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : 'Karagöz Emlak & Dekorasyon | İzmir\'in Güvenilir Emlak ve Dekorasyon Çözümleri'; ?></title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/img/favicon.svg" type="image/x-icon">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/apple-touch-icon.png">

    <!-- CSS Dosyaları -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Slick Carousel CSS from jsdelivr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" crossorigin="anonymous" />

    <!-- Özel CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/animations.css">

    <!-- Stil Tanımlamaları (Mümkünse CSS Dosyasına Taşıyın) -->
    <style>
        /* animasyon stilleri burada */
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar bg-dark text-white py-2 d-none d-md-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <ul class="top-info list-inline mb-0">
                        <li class="list-inline-item me-3"><i class="fas fa-phone-alt me-2"></i><?php echo htmlspecialchars($site_info['phone_primary']); ?></li>
                        <li class="list-inline-item me-3"><i class="fas fa-envelope me-2"></i><a href="mailto:<?php echo htmlspecialchars($site_info['email_primary']); ?>" class="text-white"><?php echo htmlspecialchars($site_info['email_primary']); ?></a></li>
                        <li class="list-inline-item"><i class="fas fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($site_info['address']); ?></li>
                    </ul>
                </div>
                <div class="col-md-4 text-end">
                    <ul class="social-links list-inline mb-0">
                        <?php if (!empty($site_social_links)):
                            foreach ($site_social_links as $social): ?>
                                <li class="list-inline-item">
                                    <a href="<?php echo htmlspecialchars($social['url']); ?>" class="text-white" aria-label="<?php echo htmlspecialchars($social['platform']); ?>">
                                        <i class="<?php echo htmlspecialchars($social['icon_class']); ?>"></i>
                                    </a>
                                </li>
                            <?php endforeach;
                        else: ?>
                            <li class="list-inline-item"><span class="text-white-50">Sosyal medya bağlantısı eklenmedi.</span></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="index.php" aria-label="Karagöz Emlak & Dekorasyon Anasayfa">
                    <img src="assets/img/logo.png" alt="Karagöz Emlak & Dekorasyon">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Menüyü aç/kapat">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'home') ? 'active' : ''; ?>" href="index.php" aria-label="Ana Sayfa">Ana Sayfa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'about') ? 'active' : ''; ?>" href="hakkimizda.php" aria-label="Hakkımızda">Hakkımızda</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo ($current_page == 'services') ? 'active' : ''; ?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Hizmetlerimiz
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <?php if (!empty($header_services)): ?>
                                    <?php foreach ($header_services as $service): ?>
                                        <li>
                                            <a class="dropdown-item" href="hizmetler.php#<?php echo htmlspecialchars($service['slug']); ?>" aria-label="<?php echo htmlspecialchars($service['title']); ?>">
                                                <?php echo htmlspecialchars($service['title']); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="hizmetler.php#emlak-danismanligi" aria-label="Emlak Danışmanlığı">Emlak Danışmanlığı</a></li>
                                    <li><a class="dropdown-item" href="hizmetler.php#ic-dekorasyon" aria-label="İç Dekorasyon">İç Dekorasyon</a></li>
                                    <li><a class="dropdown-item" href="hizmetler.php#tadilat-renovasyon" aria-label="Tadilat ve Renovasyon">Tadilat & Renovasyon</a></li>
                                    <li><a class="dropdown-item" href="hizmetler.php#proje-danismanligi" aria-label="Proje Danışmanlığı">Proje Danışmanlığı</a></li>
                                <?php endif; ?>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'properties') ? 'active' : ''; ?>" href="emlak.php" aria-label="Emlak">Emlak</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'projects') ? 'active' : ''; ?>" href="projeler.php" aria-label="Projelerimiz">Projelerimiz</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'blog') ? 'active' : ''; ?>" href="blog.php" aria-label="Blog">Blog</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?php echo ($current_page == 'contact') ? 'active' : ''; ?>" href="iletisim.php" aria-label="İletişim">İletişim</a>
                        </li>
                    </ul>
                    <div class="ms-lg-3 mt-3 mt-lg-0">
                        <a href="iletisim.php" class="btn btn-primary" aria-label="Ücretsiz Danışmanlık">Ücretsiz Danışmanlık</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/<?php 
        // Telefon numarasını WhatsApp formatına çevir (sadece rakamlar)
        $phone = preg_replace('/[^0-9]/', '', $site_info['phone_primary'] ?? '');
        echo htmlspecialchars($phone); 
    ?>?text=Merhaba,%20Karagöz%20Emlak%20%26%20Dekorasyon'a%20bilgi%20almak%20için%20yazıyorum." 
         class="whatsapp-btn" 
         target="_blank" 
         rel="noopener noreferrer"
         title="WhatsApp ile bize ulaşın">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- WhatsApp Button Styles -->
    <style>
        .whatsapp-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: #25d366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
            transition: all 0.3s ease;
            z-index: 999;
        }

        .whatsapp-btn:hover {
            background-color: #20ba5a;
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(37, 211, 102, 0.6);
            color: #fff;
            text-decoration: none;
        }

        .whatsapp-btn:active {
            transform: scale(0.95);
        }

        @media (max-width: 768px) {
            .whatsapp-btn {
                bottom: 20px;
                right: 20px;
                width: 50px;
                height: 50px;
                font-size: 28px;
            }
        }

        @media (max-width: 576px) {
            .whatsapp-btn {
                bottom: 15px;
                right: 15px;
                width: 45px;
                height: 45px;
                font-size: 24px;
            }
        }
    </style>

    <main>
