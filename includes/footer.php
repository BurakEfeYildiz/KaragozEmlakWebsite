</main>

    <!-- Footer -->
    <?php
    $footer_info = $site_info;
    $footer_social_links = $site_social_links;
    ?>
    <footer class="footer bg-dark text-white pt-5">
        <div class="container">
            <div class="row">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
                    <div class="footer-widget">
                        <div class="footer-logo mb-3">
                            <a href="index.php" aria-label="Karagöz Emlak & Dekorasyon Anasayfa">
                                <img src="assets/img/logo-white.png" alt="Karagöz Emlak & Dekorasyon" height="60">
                            </a>
                        </div>
                        <p class="text-white-50 mb-3"><?php echo htmlspecialchars($footer_info['about_summary']); ?></p>
                        <div class="social-links">
                            <?php if (!empty($footer_social_links)):
                                foreach ($footer_social_links as $social): ?>
                                    <a href="<?php echo htmlspecialchars($social['url']); ?>" class="social-link me-2" target="_blank" rel="noopener noreferrer" aria-label="<?php echo htmlspecialchars($social['platform']); ?>">
                                        <i class="<?php echo htmlspecialchars($social['icon_class']); ?>"></i>
                                    </a>
                                <?php endforeach;
                            else: ?>
                                <span class="text-white-50">Sosyal medya bağlantısı eklenmedi.</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <div class="footer-widget">
                        <h4 class="widget-title text-white position-relative pb-2 mb-4">Hızlı Bağlantılar</h4>
                        <ul class="footer-links list-unstyled">
                            <li class="mb-2"><a href="index.php" class="text-white-50 text-decoration-none" aria-label="Ana Sayfa">Ana Sayfa</a></li>
                            <li class="mb-2"><a href="hakkimizda.php" class="text-white-50 text-decoration-none" aria-label="Hakkımızda">Hakkımızda</a></li>
                            <li class="mb-2"><a href="hizmetler.php" class="text-white-50 text-decoration-none" aria-label="Hizmetlerimiz">Hizmetlerimiz</a></li>
                            <li class="mb-2"><a href="emlak.php" class="text-white-50 text-decoration-none" aria-label="Emlak Portföyü">Emlak Portföyü</a></li>
                            <li class="mb-2"><a href="projeler.php" class="text-white-50 text-decoration-none" aria-label="Projelerimiz">Projelerimiz</a></li>
                            <li><a href="iletisim.php" class="text-white-50 text-decoration-none" aria-label="İletişim">İletişim</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Services -->
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <div class="footer-widget">
                        <h4 class="widget-title text-white position-relative pb-2 mb-4">Hizmetlerimiz</h4>
                        <ul class="footer-links list-unstyled">
                            <?php if (!empty($header_services)): ?>
                                <?php foreach (array_slice($header_services, 0, 4) as $footer_service): ?>
                                    <li class="mb-2">
                                        <a href="hizmetler.php#<?php echo htmlspecialchars($footer_service['slug']); ?>" class="text-white-50 text-decoration-none" aria-label="<?php echo htmlspecialchars($footer_service['title']); ?>">
                                            <?php echo htmlspecialchars($footer_service['title']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="mb-2"><a href="hizmetler.php#emlak-danismanligi" class="text-white-50 text-decoration-none" aria-label="Emlak Danışmanlığı">Emlak Danışmanlığı</a></li>
                                <li class="mb-2"><a href="hizmetler.php#ic-dekorasyon" class="text-white-50 text-decoration-none" aria-label="İç Dekorasyon">İç Dekorasyon</a></li>
                                <li class="mb-2"><a href="hizmetler.php#tadilat-renovasyon" class="text-white-50 text-decoration-none" aria-label="Tadilat ve Renovasyon">Tadilat & Renovasyon</a></li>
                                <li class="mb-2"><a href="hizmetler.php#proje-danismanligi" class="text-white-50 text-decoration-none" aria-label="Proje Danışmanlığı">Proje Danışmanlığı</a></li>
                            <?php endif; ?>
                            <li><a href="blog.php" class="text-white-50 text-decoration-none" aria-label="Blog">Blog</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="widget-title text-white position-relative pb-2 mb-4">İletişim Bilgileri</h4>
                        <ul class="contact-info list-unstyled">
                            <li class="d-flex mb-3">
                                <span class="me-3 text-primary"><i class="fas fa-map-marker-alt"></i></span>
                                <span class="text-white-50"><?php echo htmlspecialchars($footer_info['address']); ?></span>
                            </li>
                            <li class="d-flex mb-3">
                                <span class="me-3 text-primary"><i class="fas fa-phone-alt"></i></span>
                                <span class="text-white-50"><a href="tel:<?php echo htmlspecialchars($footer_info['phone_primary']); ?>" class="text-white-50"><?php echo htmlspecialchars($footer_info['phone_primary']); ?></a></span>
                            </li>
                            <li class="d-flex mb-3">
                                <span class="me-3 text-primary"><i class="fas fa-envelope"></i></span>
                                <span class="text-white-50"><a href="mailto:<?php echo htmlspecialchars($footer_info['email_primary']); ?>" class="text-white-50"><?php echo htmlspecialchars($footer_info['email_primary']); ?></a></span>
                            </li>
                            <li class="d-flex">
                                <span class="me-3 text-primary"><i class="fas fa-clock"></i></span>
                                <span class="text-white-50"><?php echo htmlspecialchars($footer_info['working_hours_weekday']); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bottom py-3 mt-5" style="background-color: rgba(0, 0, 0, 0.2);">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0 text-white-50">© <?php echo date('Y'); ?> Karagöz Emlak & Dekorasyon. Tüm Hakları Saklıdır.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="mb-0 text-white-50">Tasarım ve geliştirme:
                            <a href="https://www.instagram.com/efefatihsemercioglu" class="text-white footer-credit-link" target="_blank" rel="noopener noreferrer">SEMERCİOĞLUDESIGN</a>
                            <span class="footer-credit-separator">/</span>
                            <a href="https://burakefeyildiz.com" class="text-white footer-credit-link" target="_blank" rel="noopener noreferrer">Burak Efe Yıldız</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" id="backToTop" aria-label="Sayfanın başına dön"><i class="fas fa-arrow-up"></i></a>

    <!-- jQuery First -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Slick Slider JavaScript from jsdelivr -->
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js" crossorigin="anonymous"></script>

    <!-- Bootstrap Bundle with Popper (after jQuery and other plugins) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>

    <!-- Custom JS (should be loaded last) -->
    <script src="assets/js/main.js"></script>
</body>
</html>
