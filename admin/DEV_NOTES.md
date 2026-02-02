# Dev Notes - Karagöz Admin Panel Çalışması

## Veritabanına Bağlantı
- **Bağlantı dosyası:** `admin/config/config.php`
- **Host/User/DB:** `localhost` / `root` / `robolznp_karagoz`
- **Mac XAMPP socket:** `ini_set('mysqli.default_socket', '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');`
- **Yardımcı loader:** `admin/loader.php` (socket ayarı + config yükler)

## Bugün Yapılanlar (Özet)

### Admin Panel Altyapısı
- MVC yapısı kuruldu.
- Ortak layout: `admin/views/layouts/header.php` ve `footer.php`.
- Login, dashboard, genel CSS/JS ve güvenlik .htaccess ayarları oluşturuldu.

### Properties (Emlak) Modülü
- Tam CRUD:
  - `admin/properties/index.php`
  - `admin/properties/create.php`
  - `admin/properties/edit.php`
  - `admin/properties/show.php`
- Çoklu resim yükleme:
  - `property_images` tablosu eklendi.
  - API: `admin/api/properties/delete.php` ve `admin/api/properties/delete-image.php`
- İl/İlçe/Mahalle dinamik yükleme:
  - `assets/js/get_districts.php` ve `assets/js/get_neighborhoods.php` GET destekli hale getirildi.

### Konum Yönetimi (Tek Sayfa)
- `admin/locations/index.php`:
  - Şehir/İlçe/Mahalle ekleme, listeleme, silme.
  - Slug üretimi eklendi.

### Blog Modülü
- Tam CRUD:
  - `admin/blog/index.php`
  - `admin/blog/create.php`
  - `admin/blog/edit.php`
  - `admin/blog/show.php`
  - `admin/api/blog/delete.php`
- Blog kategorileri:
  - `admin/blog-categories/index.php` (tek sayfa CRUD)

### Services (Hizmetler) Modülü
- Tam CRUD:
  - `admin/services/index.php`
  - `admin/services/create.php`
  - `admin/services/edit.php`
- Hizmet özellikleri (dinamik ekleme/silme).

### Projects (Projeler) Modülü
- Tam CRUD:
  - `admin/projects/index.php`
  - `admin/projects/create.php`
  - `admin/projects/edit.php`

### Categories (Proje Kategorileri)
- `admin/categories/index.php` tek sayfa CRUD.
- `description` alanı olmadığı için sadece `name` + `slug` kullanılıyor.

### Site Info (Site Ayarları)
- `admin/site-info/index.php` tek sayfa:
  - Site bilgileri güncelleme.
  - Sosyal medya ekleme/silme/düzenleme.
- `about_summary` yerine `working_hours_weekday` ve `working_hours_weekend` alanları kullanıldı.
- Sosyal medya düzenle butonu eklendi (form alanı otomatik doluyor).

### Users (Kullanıcılar) Modülü
- Tam CRUD:
  - `admin/users/index.php`
  - `admin/users/create.php`
  - `admin/users/edit.php`
- Role enum hatası düzeltildi (bind_param tipleri string olmalı).

### Testimonials (Yorumlar) Modülü
- `admin/testimonials/index.php`:
  - Listeleme, onaylama, reddetme, silme.
  - Filtreleme (Tümü / Bekleyen / Onaylı).

### Newsletter Modülü
- `admin/newsletter/index.php`:
  - Listeleme, silme, CSV dışa aktar.
  - Tarih alanı `created_at` olarak güncellendi.

## Önemli Hata Fix’leri
- DataTables yeniden başlatma uyarısı: `footer.php` içinde kontrol eklendi.
- .htaccess RewriteBase düzeltildi (`/karagoz/admin/`).
- `Model` sınıfı include edilmediği için controller’lara `Model.php` eklenmesi.
- `role` enum hatası: `bind_param` tipleri düzeltildi.
- `newsletter_subscribers` alanı `subscribed_at` değil `created_at`.

## Yarın Devam İçin Öneriler
- Eksik modül var mı kontrol:
  - Eğer istenirse: raporlar, loglar, erişim izinleri, rol bazlı kısıtlar.
- Görsel optimizasyon:
  - Resim silme işleminde fiziksel dosya temizliği eklenebilir (projects/services/blog).
- Güvenlik:
  - CSRF token ekleme önerilir.

---

İstediğiniz zaman bu dosyadan devam edebiliriz.
