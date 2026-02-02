# Karagöz Admin Paneli - Kurulum Kılavuzu

## 📋 İçindekiler
1. [Sistem Gereksinimleri](#sistem-gereksinimleri)
2. [Kurulum Adımları](#kurulum-adımları)
3. [Veritabanı Kurulumu](#veritabanı-kurulumu)
4. [Giriş Bilgileri](#giriş-bilgileri)
5. [Dosya Yapısı](#dosya-yapısı)
6. [Güvenlik Ayarları](#güvenlik-ayarları)

---

## Sistem Gereksinimleri

- **PHP:** 7.4 veya üzeri
- **MySQL:** 5.7 veya üzeri
- **Apache:** mod_rewrite etkin
- **Uzantılar:** MySQLi, JSON, cURL

---

## Kurulum Adımları

### 1. Dosyaları Yükleyin

Admin klasörünün tamamını web sunucusunun root dizinine yükleyin:

```
xampp/htdocs/
├── admin/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   ├── views/
│   ├── public/
│   ├── database/
│   ├── index.php
│   ├── dashboard.php
│   └── .htaccess
```

### 2. Veritabanını Hazırlayın

phpMyAdmin'e girin ve `admin/database/migration.sql` dosyasında bulunan SQL kodlarını çalıştırın:

```sql
-- Admin users tablosu oluşturulacak
-- Varsayılan admin hesabı eklenecek
-- Varolan tablolar güncellenecek
```

**Adımlar:**
1. `http://localhost/phpmyadmin` sayfasına gidin
2. **Import** sekmesine tıklayın
3. `admin/database/migration.sql` dosyasını seçin
4. **Go** butonuna tıklayın

### 3. Dosya İzinlerini Ayarlayın

```bash
# Linux/Mac için
chmod 755 admin/
chmod 755 admin/public/
chmod 755 admin/public/uploads/
chmod 755 admin/config/

# Windows: Özellikler > Güvenlik > İzinleri Düzenle
```

### 4. Config Dosyasını Kontrol Edin

`admin/config/config.php` dosyasında veritabanı ayarlarının doğru olup olmadığını kontrol edin:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'robolznp_karagoz');
```

### 5. Giriş Yapın

Tarayıcınızda `http://localhost/admin/` adresine gidin

---

## Veritabanı Kurulumu

### Migration Dosyasını Çalıştır

```sql
-- admin_users tablosu oluşturulacak
-- Varsayılan admin kullanıcı eklenecek
-- Varolan tablolara yeni alanlar eklenir
-- İndeksler oluşturulur
```

### Varsayılan Admin Hesabı

**Kullanıcı Adı:** `admin`
**Şifre:** `admin123`
**Email:** `admin@example.com`

⚠️ **ÖNEMLİ:** İlk giriş sonrası şifreyi mutlaka değiştirin!

---

## Giriş Bilgileri

### Admin Paneline Erişim

```
URL: http://localhost/admin/
Kullanıcı Adı: admin
Şifre: admin123
```

### Şifreyi Değiştirme

1. Dashboard'a giriş yapın
2. Sağ üst köşedeki adınıza tıklayın
3. "Profil" veya "Şifremi Değiştir" seçeneğini bulun
4. Eski ve yeni şifreyi girin

---

## Dosya Yapısı

```
admin/
├── config/
│   └── config.php              ← Ayarlar
├── controllers/
│   ├── AuthController.php      ← Kimlik doğrulama
│   ├── PropertyController.php  ← Emlak yönetimi
│   ├── BlogController.php      ← Blog yönetimi
│   └── ...
├── models/
│   ├── Model.php              ← Base model
│   ├── PropertyModel.php      ← Emlak modeli
│   ├── BlogModel.php          ← Blog modeli
│   └── ...
├── views/
│   ├── layouts/
│   │   ├── header.php         ← Ortak header
│   │   └── footer.php         ← Ortak footer
│   ├── auth/
│   │   └── login.php          ← Giriş sayfası
│   ├── properties/            ← Emlak sayfaları
│   ├── blog/                  ← Blog sayfaları
│   └── ...
├── public/
│   ├── css/
│   │   └── admin-style.css
│   ├── js/
│   │   └── admin-script.js
│   └── uploads/               ← Yüklenen dosyalar
├── database/
│   └── migration.sql          ← DB Migration
├── index.php                  ← Giriş sayfası
├── dashboard.php              ← Dashboard
├── logout.php                 ← Çıkış
└── .htaccess                 ← URL yönlendirme
```

---

## Güvenlik Ayarları

### 1. Şifre Ayarları

- Admin şifresi hashed (bcrypt) olarak saklanır
- Minimum 6 karakter olmalı
- Kurulumdan sonra varsayılan şifre değiştirilmelidir

### 2. Session Yönetimi

- Session timeout: 1 saat
- Session cookie secure flag ayarlanabilir
- HttpOnly flag etkin

### 3. Dosya Yükleme

- İzin verilen dosya türleri: jpg, jpeg, png, gif, pdf, doc, docx
- Maksimum dosya boyutu: 5MB
- Yüklenen dosyalar: `admin/public/uploads/`

### 4. SQL Injection Koruması

- Tüm veritabanı sorgularında Prepared Statements kullanılır
- Parametreler türüne göre bind edilir

### 5. XSS Koruması

- Tüm çıktılar `htmlspecialchars()` ile escape edilir
- User input'ları sanitize edilir

### 6. CSRF Koruması

- Token-based CSRF koruması (eklenebilir)
- Form gönderişlerinde token doğrulaması

### 7. Dizin Koruması

```apache
# .htaccess ile şu klasörlere doğrudan erişim engellenir:
- /config/
- /models/
- /controllers/
- /database/
```

---

## Modüllerin Detayları

### 📦 Emlak Yönetimi (Properties)
- Gayrimenkul ekleme, düzenleme, silme
- Gayrimenkul özellikleri yönetimi
- Filtreleme ve arama
- Durum yönetimi (Satılık, Kiralık vb.)

### 📝 Blog Yönetimi (Blog)
- Blog yazısı ekleme, düzenleme, silme
- Kategori yönetimi
- Etiket yönetimi
- Yorum moderasyonu

### 🛠️ Hizmet Yönetimi (Services)
- Hizmet ekleme, düzenleme, silme
- Hizmet özellikleri yönetimi
- Sıralama ayarlaması

### 🎯 Proje Yönetimi (Projects)
- Proje ekleme, düzenleme, silme
- Kategori yönetimi
- Proje durumu yönetimi

### 👥 Kullanıcı Yönetimi (Users)
- Admin kullanıcı ekleme, düzenleme, silme
- Rol yönetimi (Admin, Editor, Viewer)
- İzin kontrolleri

### ⚙️ Site Ayarları (Settings)
- Site bilgileri (Adres, telefon, email)
- Sosyal medya bağlantıları
- Logo ve favicon yönetimi

### 💬 Yorum Moderasyonu (Testimonials)
- Gelen yorumları onaylama/reddetme
- Yorum içeriği düzenleme
- Yorum silme

### 📬 Newsletter Yönetimi (Newsletter)
- Abone listesi görüntüleme
- Newsletter gönderme (ileride)
- Abone istatistikleri

---

## Sık Sorulan Sorular

### S: Şifremi unuttum, ne yapmalı?
**C:** Veritabanını doğrudan düzenleyebilir veya `admin/database/migration.sql` dosyasını tekrar çalıştırarak varsayılan şifreyi yeniden ayarlayabilirsiniz.

### S: Yüklenen resimleri nerede görebilirim?
**C:** `admin/public/uploads/` klasöründe saklanırlar.

### S: Başka kullanıcı nasıl eklerim?
**C:** Admin Paneli > Ayarlar > Kullanıcılar > Yeni Kullanıcı

### S: Modüle nasıl kontroller eklenir?
**C:** İlgili Controller dosyasında yeni method oluşturun ve View'da kullanın.

### S: Veritabanını yedeklemek için ne yapmalı?
**C:** phpMyAdmin > Veritabanını seçin > Export

---

## Destek ve Geliştirme

Herhangi bir sorunla karşılaşırsanız:

1. **Hata günlüğünü kontrol edin:** `error_log`
2. **Browser console'u açın:** F12
3. **Veritabanı bağlantısını kontrol edin:** `admin/config/config.php`

---

**Admin Paneli Kurulumu Tamamlandı!** 🎉

Admin panelini kullanmaya başlamak için `http://localhost/admin/` sayfasını ziyaret edin.
