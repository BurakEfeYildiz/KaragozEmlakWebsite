<?php
/**
 * Admin Panel - Ortak Header
 */

// Config'i include et (eğer henüz include edilmemişse)
if (!defined('ADMIN_URL')) {
    require_once __DIR__ . '/../../config/config.php';
}

// Admin'in oturum açıp açmadığını kontrol et
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Karagöz Emlak & Dekorasyon - Admin Paneli">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' | ' : ''; ?>Admin Paneli</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- Admin CSS -->
    <link rel="stylesheet" href="<?php echo ADMIN_URL; ?>public/css/admin-modern.css">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar flex-shrink-0" style="width: 280px; position: fixed; left: 0; top: 0; height: 100vh; overflow-y: auto;">
            <div class="text-center mb-4">
                <h4 class="text-white fw-bold">
                    <i class="fas fa-crown me-2"></i>Karagöz Admin
                </h4>
            </div>

            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a class="nav-link rounded-2 <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>" 
                       href="<?php echo ADMIN_URL; ?>dashboard.php">
                        <i class="fas fa-chart-line me-2"></i>Dashboard
                    </a>
                </li>

                <!-- Emlak Menu -->
                <li class="nav-item section-title">
                    <a class="nav-link" data-bs-toggle="collapse" href="#propertyMenu" style="cursor: pointer;">
                        <i class="fas fa-building me-2"></i>EMLAK YÖNETİMİ
                    </a>
                </li>
                <div class="collapse <?php echo (in_array($current_page, ['properties', 'property-create', 'property-edit'])) ? 'show' : ''; ?>" id="propertyMenu">
                    <ul class="nav flex-column ms-3 gap-2">
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'properties') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>properties/">
                                <i class="fas fa-list me-2"></i>Tüm Gayrimenkuller
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'property-create') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>properties/create.php">
                                <i class="fas fa-plus me-2"></i>Yeni Gayrimenkul
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Blog Menu -->
                <li class="nav-item section-title">
                    <a class="nav-link" data-bs-toggle="collapse" href="#blogMenu" style="cursor: pointer;">
                        <i class="fas fa-newspaper me-2"></i>BLOG YÖNETİMİ
                    </a>
                </li>
                <div class="collapse <?php echo (in_array($current_page, ['blog', 'blog-create', 'blog-edit', 'blog-categories'])) ? 'show' : ''; ?>" id="blogMenu">
                    <ul class="nav flex-column ms-3 gap-2">
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'blog') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>blog/">
                                <i class="fas fa-list me-2"></i>Tüm Yazılar
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'blog-create') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>blog/create.php">
                                <i class="fas fa-plus me-2"></i>Yeni Yazı
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'blog-categories') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>blog-categories/">
                                <i class="fas fa-folder me-2"></i>Kategoriler
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Hizmetler Menu -->
                <li class="nav-item section-title">
                    <a class="nav-link" data-bs-toggle="collapse" href="#servicesMenu" style="cursor: pointer;">
                        <i class="fas fa-wrench me-2"></i>HİZMET YÖNETİMİ
                    </a>
                </li>
                <div class="collapse <?php echo (in_array($current_page, ['services', 'service-create', 'service-edit'])) ? 'show' : ''; ?>" id="servicesMenu">
                    <ul class="nav flex-column ms-3 gap-2">
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'services') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>services/">
                                <i class="fas fa-list me-2"></i>Tüm Hizmetler
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'service-create') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>services/create.php">
                                <i class="fas fa-plus me-2"></i>Yeni Hizmet
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Projeler Menu -->
                <li class="nav-item section-title">
                    <a class="nav-link" data-bs-toggle="collapse" href="#projectsMenu" style="cursor: pointer;">
                        <i class="fas fa-project-diagram me-2"></i>PROJE YÖNETİMİ
                    </a>
                </li>
                <div class="collapse <?php echo (in_array($current_page, ['projects', 'project-create', 'project-edit', 'categories'])) ? 'show' : ''; ?>" id="projectsMenu">
                    <ul class="nav flex-column ms-3 gap-2">
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'projects') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>projects/">
                                <i class="fas fa-list me-2"></i>Tüm Projeler
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'project-create') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>projects/create.php">
                                <i class="fas fa-plus me-2"></i>Yeni Proje
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'categories') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>categories/">
                                <i class="fas fa-folder me-2"></i>Kategoriler
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Konum Yönetimi -->
                <li class="nav-item">
                    <a class="nav-link rounded-2 <?php echo ($current_page == 'locations') ? 'active' : ''; ?>" 
                       href="<?php echo ADMIN_URL; ?>locations/">
                        <i class="fas fa-map-marker-alt me-2"></i>Konum Yönetimi
                    </a>
                </li>

                <!-- Diğer Ayarlar -->
                <li class="nav-item section-title">
                    <a class="nav-link" data-bs-toggle="collapse" href="#settingsMenu" style="cursor: pointer;">
                        <i class="fas fa-cog me-2"></i>AYARLAR
                    </a>
                </li>
                <div class="collapse <?php echo (in_array($current_page, ['site-info', 'users', 'testimonials', 'newsletter'])) ? 'show' : ''; ?>" id="settingsMenu">
                    <ul class="nav flex-column ms-3 gap-2">
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'site-info') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>site-info/">
                                <i class="fas fa-info-circle me-2"></i>Site Bilgileri
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'users') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>users/">
                                <i class="fas fa-users me-2"></i>Kullanıcılar
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'testimonials') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>testimonials/">
                                <i class="fas fa-comments me-2"></i>Yorumlar
                            </a>
                        </li>
                        <li>
                            <a class="nav-link text-white text-opacity-75 <?php echo ($current_page == 'newsletter') ? 'active bg-white bg-opacity-25' : ''; ?>" 
                               href="<?php echo ADMIN_URL; ?>newsletter/">
                                <i class="fas fa-envelope me-2"></i>Newsletter
                            </a>
                        </li>
                    </ul>
                </div>

                <hr class="bg-white bg-opacity-25 my-4">

                <li class="nav-item">
                    <a class="nav-link text-white rounded-2" href="<?php echo PROJECT_URL; ?>" target="_blank">
                        <i class="fas fa-eye me-2"></i>Siteyi Görüntüle
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link text-white rounded-2" href="<?php echo ADMIN_URL; ?>logout.php">
                        <i class="fas fa-sign-out-alt me-2"></i>Çıkış Yap
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-wrapper">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg sticky-top">
                <div class="container-fluid px-4">
                    <span class="navbar-text">
                        <i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($_SESSION['admin_name']); ?>
                    </span>
                    <div class="ms-auto">
                        <span class="text-muted me-3"><?php echo date('d.m.Y H:i'); ?></span>
                        <a href="<?php echo ADMIN_URL; ?>logout.php" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-sign-out-alt me-1"></i>Çıkış
                        </a>
                    </div>
                </div>
            </nav>

            <!-- Content Container -->
            <div class="container-fluid px-4 main-content">
