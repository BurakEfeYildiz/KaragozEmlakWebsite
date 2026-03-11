<?php
/**
 * İletişim Sayfası - Karagöz Emlak & Dekorasyon
 * Bootstrap 5 versiyonu
 */

// Sayfa bilgileri
$page_title = "İletişim | Karagöz Emlak & Dekorasyon";
$current_page = "contact";

// Header'ı dahil et
require_once 'includes/header.php';

if (!isset($site_info) || !is_array($site_info)) {
    $site_info = [];
}

// Form gönderimi kontrolü
$success_message = "";
$error_message = "";
$form_data = array(
    'name' => '',
    'email' => '',
    'phone' => '',
    'subject' => '',
    'message' => '',
    'privacy' => false
);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Form verilerini al
    $form_data['name'] = trim((string) ($_POST["name"] ?? ''));
    $form_data['email'] = trim((string) ($_POST["email"] ?? ''));
    $form_data['phone'] = trim((string) ($_POST["phone"] ?? ''));
    $form_data['subject'] = trim((string) ($_POST["subject"] ?? ''));
    $form_data['message'] = trim((string) ($_POST["message"] ?? ''));
    $form_data['privacy'] = isset($_POST["privacy"]);

    // Verileri doğrula
    if (empty($form_data['name']) || empty($form_data['email']) || empty($form_data['phone']) || empty($form_data['subject']) || empty($form_data['message']) || !$form_data['privacy']) {
        $error_message = "Lütfen tüm alanları doldurun ve gizlilik politikasını kabul edin.";
    } else if (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
        $error_message = "Lütfen geçerli bir e-posta adresi girin.";
    } else {
        // Mesajı önce veritabanına kaydet
        $insert_stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("sssss", $form_data['name'], $form_data['email'], $form_data['phone'], $form_data['subject'], $form_data['message']);
        $saved = $insert_stmt->execute();

        if (!$saved) {
            $error_message = "Mesajınız kaydedilemedi. Lütfen tekrar deneyin.";
        }
    }

    if (empty($error_message)) {
        // Form verilerini e-posta ile gönder
        $to = $site_info['email_primary'] ?? "info@karagozemlak.com";
        $email_subject = "Web Sitesi İletişim Formu: " . $form_data['subject'];
        $email_body = "Adı Soyadı: " . $form_data['name'] . "\n";
        $email_body .= "E-posta: " . $form_data['email'] . "\n";
        $email_body .= "Telefon: " . $form_data['phone'] . "\n";
        $email_body .= "Konu: " . $form_data['subject'] . "\n";
        $email_body .= "Mesaj:\n" . $form_data['message'];

        $headers = "From: " . $form_data['email'] . "\r\n";
        $headers .= "Reply-To: " . $form_data['email'] . "\r\n";

        $mail_sent = @mail($to, $email_subject, $email_body, $headers);
        $success_message = $mail_sent
            ? "Mesajınız başarıyla gönderildi. En kısa sürede sizinle iletişime geçeceğiz."
            : "Mesajınız alındı. E-posta bildirimi gönderilemedi ancak talebiniz kaydedildi.";

        // Form verilerini temizle
        $form_data = array(
            'name' => '',
            'email' => '',
            'phone' => '',
            'subject' => '',
            'message' => '',
            'privacy' => false
        );
    }
}

$newsletter_status = isset($_GET['newsletter']) ? (string) $_GET['newsletter'] : '';
$newsletter_message = '';
$newsletter_alert_class = '';
if ($newsletter_status === 'success') {
    $newsletter_message = 'Bültene başarıyla abone oldunuz.';
    $newsletter_alert_class = 'alert-success';
} elseif ($newsletter_status === 'exists') {
    $newsletter_message = 'Bu e-posta adresi zaten kayıtlı.';
    $newsletter_alert_class = 'alert-info';
}

?>

<!-- Page Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.85) 0%, rgba(11, 94, 215, 0.85) 100%);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-banner-content text-center text-white">
                    <h1 class="display-3 fw-bold mb-3">İletişim</h1>
                    <p class="lead mb-4">Bize Ulaşın - Her Zaman Yardımcıyız</p>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Ana Sayfa</a></li>
                            <li class="breadcrumb-item active text-white" aria-current="page">İletişim</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="contact-info-section py-5 py-md-6">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">BİZE ULAŞIN</h6>
            <h2 class="display-5 fw-bold">İletişim Bilgilerimiz</h2>
            <div class="divider mx-auto"></div>
            <p class="mt-4 text-muted">Sorularınız veya talepleriniz için bizimle iletişime geçebilirsiniz. Size en kısa sürede dönüş yapacağız.</p>
        </div>

        <div class="row g-4">
            <!-- Office Address -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-box h-100">
                    <div class="contact-icon mx-auto">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4 class="fs-5 fw-bold mb-3">Ofis Adresimiz</h4>
                    <p class="text-muted mb-0"><?php echo !empty($site_info['address']) ? htmlspecialchars($site_info['address']) : 'Adres bilgisi henüz eklenmemiştir'; ?></p>
                </div>
            </div>

            <!-- Phone Number -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-box h-100">
                    <div class="contact-icon mx-auto">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4 class="fs-5 fw-bold mb-3">Telefon Numaramız</h4>
                    <?php if (!empty($site_info['phone_primary'])): ?>
                        <p class="text-muted mb-2">
                            <a href="tel:<?php echo htmlspecialchars($site_info['phone_primary']); ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($site_info['phone_primary']); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($site_info['phone_secondary'])): ?>
                        <p class="text-muted mb-0">
                            <a href="tel:<?php echo htmlspecialchars($site_info['phone_secondary']); ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($site_info['phone_secondary']); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Email Address -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-box h-100">
                    <div class="contact-icon mx-auto">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4 class="fs-5 fw-bold mb-3">E-posta Adresimiz</h4>
                    <?php if (!empty($site_info['email_primary'])): ?>
                        <p class="text-muted mb-2">
                            <a href="mailto:<?php echo htmlspecialchars($site_info['email_primary']); ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($site_info['email_primary']); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($site_info['email_secondary'])): ?>
                        <p class="text-muted mb-0">
                            <a href="mailto:<?php echo htmlspecialchars($site_info['email_secondary']); ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($site_info['email_secondary']); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Working Hours -->
            <div class="col-lg-3 col-md-6">
                <div class="contact-info-box h-100">
                    <div class="contact-icon mx-auto">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 class="fs-5 fw-bold mb-3">Çalışma Saatlerimiz</h4>
                    <?php if (!empty($site_info['working_hours_weekday'])): ?>
                        <p class="text-muted mb-2">Hafta İçi: <?php echo htmlspecialchars($site_info['working_hours_weekday']); ?></p>
                    <?php endif; ?>
                    <?php if (!empty($site_info['working_hours_weekend'])): ?>
                        <p class="text-muted mb-0">Hafta Sonu: <?php echo htmlspecialchars($site_info['working_hours_weekend']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="contact-form-section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="section-header text-center mb-4">
                            <h6 class="text-primary fw-bold">MESAJ BIRAKIN</h6>
                            <h2 class="display-6 fw-bold">Size En Kısa Sürede Dönelim</h2>
                        </div>

                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo htmlspecialchars($success_message); ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo htmlspecialchars($error_message); ?>
                            </div>
                        <?php endif; ?>

                        <form action="iletisim.php" method="POST" novalidate>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Ad Soyad</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($form_data['name']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">E-posta</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($form_data['email']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="phone">Telefon</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($form_data['phone']); ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="subject">Konu</label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="<?php echo htmlspecialchars($form_data['subject']); ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="message">Mesaj</label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($form_data['message']); ?></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="privacy" name="privacy" <?php echo $form_data['privacy'] ? 'checked' : ''; ?> required>
                                        <label class="form-check-label" for="privacy">
                                            Gizlilik politikasını okudum, kabul ediyorum.
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 d-grid d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-primary px-4">Mesaj Gönder</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- FAQ Section -->
<section class="faq-section py-5 py-md-6">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h6 class="text-primary fw-bold">SIKÇA SORULAN SORULAR</h6>
            <h2 class="display-5 fw-bold">Merak Edilenler</h2>
            <div class="divider mx-auto"></div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion" id="faqAccordion">
                    <!-- Question 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Gayrimenkul satın almak için hangi belgelere ihtiyacım var?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p class="text-muted mb-0">Gayrimenkul satın alırken öncelikle T.C. Kimlik Numaralı nüfus cüzdanınız ve vergi numaranız olmalıdır. Ayrıca, eğer kredi kullanacaksanız, bankanın talep ettiği gelir belgesi, maaş bordrosu gibi evrakları da hazırlamanız gerekecektir. Satın alma sürecinde tapu işlemleri için gerekli tüm belgeler konusunda danışmanlarımız size destek olacaktır.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Emlak komisyon oranları nasıl belirlenir?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p class="text-muted mb-0">Emlak komisyon oranları genellikle satış bedelinin %2-4'ü arasında değişmektedir. Ancak bu oran, gayrimenkulün değeri, türü ve bölgesel faktörlere göre farklılık gösterebilir. Kiralama işlemlerinde ise genellikle bir aylık kira bedeli komisyon olarak alınmaktadır. Her projede komisyon oranımız farklılık gösterebilmektedir, net bilgi için lütfen bizimle iletişime geçiniz.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                İç dekorasyon hizmetiniz hangi aşamaları kapsar?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p class="text-muted mb-0">İç dekorasyon hizmetimiz, ilk konsept tasarımından projenin tamamlanmasına kadar tüm aşamaları kapsamaktadır. Bu süreç içerisinde mekan planlaması, renk ve malzeme seçimleri, mobilya tasarımı ve seçimi, aydınlatma tasarımı, aksesuar seçimi ve yerleşimi gibi hizmetler sunuyoruz. Ayrıca, projenin uygulama aşamasında da kalite kontrolü ve koordinasyon hizmetleri vermekteyiz.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Tadilat projelerinde süreç nasıl işliyor?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p class="text-muted mb-0">Tadilat projelerinde süreç şu şekilde işlemektedir: Öncelikle mevcut alanın keşfi yapılır ve ihtiyaçlarınız detaylı bir şekilde belirlenir. Ardından, istek ve bütçenize uygun bir proje ve teklif hazırlanır. Onayınız sonrasında gerekli izinler alınır ve uygulama takvimi oluşturulur. Tadilat sürecinde düzenli bilgilendirmeler yapılır ve projenin her aşaması kontrol edilir. Son olarak, tadilat tamamlandığında detaylı bir kontrol yapılarak size teslim edilir.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Question 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                İzmir'de hangi bölgelerde hizmet veriyorsunuz?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p class="text-muted mb-0">İzmir'in tüm merkez ilçelerinde (Konak, Karşıyaka, Bornova, Bayraklı, Çiğli, Buca, Balçova, Narlıdere, Güzelbahçe, Gaziemir) ve yakın çevre ilçelerde (Urla, Çeşme, Karaburun, Seferihisar, Menderes, Selçuk) emlak ve dekorasyon hizmetleri sunmaktayız. Ayrıca, talep doğrultusunda İzmir dışındaki projelere de hizmet verebilmekteyiz.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="newsletter-content text-center">
                    <h3 class="fs-4 fw-bold mb-3">Haber Bültenimize Abone Olun</h3>
                    <p class="text-muted mb-4">Emlak piyasasındaki son gelişmeler, dekorasyon trendleri ve özel fırsatlardan haberdar olmak için bültenimize abone olun.</p>

                    <?php if (!empty($newsletter_message)): ?>
                        <div class="alert <?php echo htmlspecialchars($newsletter_alert_class); ?>" role="alert">
                            <?php echo htmlspecialchars($newsletter_message); ?>
                        </div>
                    <?php endif; ?>

                    <form action="newsletter-subscribe.php" method="post" class="newsletter-form">
                        <div class="input-group">
                            <input type="email" name="email" class="form-control" placeholder="E-posta adresinizi girin" required>
                            <button class="btn btn-primary" type="submit">Abone Ol</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Footer'ı dahil et
require_once 'includes/footer.php';
?>
