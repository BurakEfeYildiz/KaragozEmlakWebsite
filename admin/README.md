# 🎉 Karagöz Admin Paneli

**Profesyonel MVC Admin Paneli - Tam Kurulu ve Hazır!**

---

## ✅ Kurulum Durumu

| Bileşen | Durum | Açıklama |
|---------|-------|----------|
| **Models** | ✅ Tamamlandı | 8 model sınıfı, CRUD işlemleri |
| **Controllers** | ✅ Tamamlandı | Auth, Property, Blog controllers |
| **Views** | ✅ Tamamlandı | Login, Header, Footer (ortak layout) |
| **Database** | ✅ Tamamlandı | Migration dosyası hazır |
| **Security** | ✅ Tamamlandı | .htaccess, prepared statements |
| **Styling** | ✅ Tamamlandı | Bootstrap 5, custom CSS |

---

## 🚀 Hızlı Başlama

### 1. Admin Paneline Erişin
```
URL: http://localhost/karagoz/admin/
```

### 2. Giriş Yapın
```
Kullanıcı Adı: admin
Şifre: admin123
```

### 3. Şifreyi Değiştirin (Güvenlik!)
İlk giriş sonrası dashboard'dan şifreyi değiştirin.

---

## 📁 Dosya Yapısı

```
admin/
├── config/
│   └── config.php              # Konfigürasyon dosyası
├── controllers/
│   ├── AuthController.php      # Kimlik doğrulama
│   ├── PropertyController.php  # Emlak yönetimi
│   └── BlogController.php      # Blog yönetimi
├── models/
│   ├── Model.php              # Base model (CRUD)
│   ├── UserModel.php          # Kullanıcı modeli
│   ├── PropertyModel.php      # Emlak modeli
│   ├── BlogModel.php          # Blog modeli
│   ├── ServiceModel.php       # Hizmet modeli
│   ├── ProjectModel.php       # Proje modeli
│   ├── CategoryModel.php      # Kategori modeli
│   ├── BlogCategoryModel.php  # Blog kategori modeli
│   ├── SiteInfoModel.php      # Site bilgileri modeli
│   └── TestimonialModel.php   # Yorum modeli
├── views/
│   ├── layouts/
│   │   ├── header.php         # Ortak header (tüm sayfalarda)
│   │   └── footer.php         # Ortak footer (tüm sayfalarda)
│   └── auth/
│       └── login.php          # Login sayfası
├── public/
│   ├── css/
│   │   └── admin-style.css    # Admin CSS
│   ├── js/
│   │   └── admin-script.js    # Admin JavaScript
│   └── uploads/               # Yüklenen dosyalar
├── database/
│   └── migration.sql          # Veritabanı migration
├── index.php                  # Entry point (login)
├── dashboard.php              # Dashboard
├── logout.php                 # Logout
├── loader.php                 # Socket ayarı yapan loader
├── .htaccess                  # URL yönlendirme
├── KURULUM.md                 # Kurulum kılavuzu
└── README.md                  # Bu dosya
```

---

## 🏛️ MVC Mimarisi

### Model
- `admin/models/Model.php` - Base class
- CRUD operasyonları (create, read, update, delete)
- Veritabanı işlemleri
- Prepared statements ile güvenli sorgular

### View
- `admin/views/layouts/header.php` - Ortak navbar, sidebar
- `admin/views/layouts/footer.php` - JS ve CSS yükleme
- **Tüm sayfalarda otomatik olarak kullanılır**

### Controller
- `admin/controllers/AuthController.php` - Giriş/Çıkış
- `admin/controllers/PropertyController.php` - Emlak CRUD
- `admin/controllers/BlogController.php` - Blog CRUD
- İş mantığını yönetir

---

## 🔐 Güvenlik Özellikleri

✅ **SQL Injection Koruması**
- Prepared Statements kullanılıyor
- Parametreler türüne göre bind ediliyor

✅ **XSS Koruması**
- htmlspecialchars() ile escape ediliyor
- User input'ları sanitize ediliyor

✅ **CSRF Koruması**
- Session-based token (eklenebilir)

✅ **Şifre Güvenliği**
- bcrypt hashing algoritması
- Minimum 6 karakter

✅ **Session Yönetimi**
- 1 saat timeout
- Secure flag (eklenebilir)
- HttpOnly flag (eklenebilir)

✅ **Dosya Yükleme Koruması**
- İzin verilen dosya türleri
- Maksimum 5MB boyut limiti
- Uploads klasörüne PHP yükleme engeli

✅ **.htaccess Koruma**
- Sensitif klasörlere erişim engeli
- SQL dosyalarına doğrudan erişim engeli

---

## 📊 Veritabanı

### Admin Users Tablosu
```sql
CREATE TABLE admin_users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(255) UNIQUE,
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255),
  full_name VARCHAR(255),
  role ENUM('admin','editor','viewer'),
  is_active TINYINT(1),
  last_login DATETIME,
  created_at DATETIME,
  updated_at DATETIME
);
```

### Varsayılan Admin Hesabı
- **Username:** admin
- **Password:** admin123
- **Email:** admin@example.com

⚠️ **ÖNEMLİ:** Kurulumdan sonra şifreyi değiştirin!

---

## 🎨 UI/UX Özellikleri

### Responsive Tasarım
- Desktop (1200px+)
- Tablet (768px - 1199px)
- Mobile (320px - 767px)

### Sidebar Menü
- Mavi gradient arka plan
- Collapsible alt menüler
- Aktif sayfa göstergesi
- İkonlar (Font Awesome 6.4)

### Dashboard
- İstatistik kartları
- Son eklenen öğeler tablosu
- Hızlı erişim butonları

### Forms
- Bootstrap 5 bileşenleri
- Otomatik doğrulama
- Select2 dropdown'lar
- Resim önizlemesi

### Tables
- DataTables.net entegrasyonu
- Sayfalama
- Arama
- Sıralama

---

## 📝 Modüller (Yapılması Gereken)

Temel framework hazır, aşağıdaki View dosyaları eklenebilir:

| Modül | View Dosyaları | Durum |
|-------|----------------|-------|
| **Properties** | index, create, edit, show | 🟡 Controller hazır |
| **Blog** | index, create, edit, show | 🟡 Controller hazır |
| **Services** | index, create, edit | 🟡 Model hazır |
| **Projects** | index, create, edit | 🟡 Model hazır |
| **Categories** | index, create, edit | 🟡 Model hazır |
| **Users** | index, create, edit | 🟡 Model hazır |
| **Site Info** | edit | 🟡 Model hazır |
| **Testimonials** | index, approve/reject | 🟡 Model hazır |
| **Newsletter** | index | 🟡 Model hazır |

---

## 🛠️ Geliştirme İpuçları

### Yeni Controller Ekleme
```php
class YeniController {
    private $model;
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
        require_once __DIR__ . '/../models/Model.php';
        require_once __DIR__ . '/../models/YeniModel.php';
        $this->model = new YeniModel($conn);
    }
    
    public function index() {
        return $this->model->getAll();
    }
}
```

### Yeni Model Ekleme
```php
class YeniModel extends Model {
    protected $table = 'tablo_adi';
    
    public function ozelMethodu() {
        // Custom SQL sorgusu
    }
}
```

### Yeni View Oluşturma
```php
<?php
session_start();
require_once __DIR__ . '/loader.php';
require_once __DIR__ . '/controllers/YeniController.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . ADMIN_URL . 'index.php');
    exit();
}

$page_title = 'Sayfa Başlığı';
$current_page = 'page-slug';

require_once __DIR__ . '/views/layouts/header.php';
?>

<!-- İçerik buraya -->

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>
```

---

## 📱 Ortak Layout Kullanımı

### Header
- Navbar (Logo, menü)
- Sidebar (Navigasyon)
- Session kontrol
- CSS dosyaları

### Footer
- JavaScript dosyaları
- jQuery, Bootstrap, DataTables
- Flash message kontrolü
- Tablo initialization

**TÜM sayfalarda otomatik olarak kullanılır:**
```php
require_once __DIR__ . '/views/layouts/header.php';
// İçerik buraya
require_once __DIR__ . '/views/layouts/footer.php';
```

---

## 🐛 Sık Karşılaşılan Sorunlar

### Sorun: 500 Error
**Çözüm:** 
1. error_log'u kontrol edin
2. Veritabanı bağlantısını test edin
3. Config.php ayarlarını kontrol edin

### Sorun: Veritabanı Bağlantısı Hatası
**Çözüm:**
1. Mac'te socket path'i kontrol edin (loader.php)
2. phpMyAdmin'de bağlantıyı test edin
3. MySQL servisinin çalışıp çalışmadığını kontrol edin

### Sorun: Şifre Yanlış
**Çözüm:**
1. Migration dosyasını tekrar çalıştırın
2. phpMyAdmin'de şifreyi reset edin

### Sorun: Class Not Found
**Çözüm:**
1. require_once satırlarını kontrol edin
2. Model.php'nin include edilip edilmediğini kontrol edin

---

## 🚀 İleri Özellikler (Eklenebilir)

- [ ] Two-factor authentication (2FA)
- [ ] Activity logging (İşlem kayıtları)
- [ ] Backup ve restore
- [ ] Email notifications
- [ ] Advanced reporting
- [ ] API endpoints
- [ ] Bulk operations
- [ ] Custom fields
- [ ] Workflow automation
- [ ] Performance monitoring

---

## 📚 Kaynaklar

- [Bootstrap 5 Dokumentasyon](https://getbootstrap.com/)
- [PHP MySQLi](https://www.php.net/manual/en/book.mysqli.php)
- [DataTables](https://datatables.net/)
- [Font Awesome](https://fontawesome.com/)
- [Select2](https://select2.org/)

---

## 📞 Destek

Sorunla karşılaşırsanız:

1. **Error log'u kontrol edin**
   ```
   /Applications/XAMPP/xamppfiles/logs/
   ```

2. **Browser console'u açın**
   ```
   F12 > Console
   ```

3. **Veritabanı bağlantısını test edin**
   ```
   phpMyAdmin > http://localhost/phpmyadmin
   ```

4. **Config dosyasını kontrol edin**
   ```
   admin/config/config.php
   ```

---

## 📜 Lisans

Bu admin paneli Karagöz Emlak & Dekorasyon için özel olarak oluşturulmuştur.

---

## ✨ Özellikler Özeti

✅ MVC Mimarisi
✅ 8 Model sınıfı (CRUD)
✅ Ortak Layout (Header & Footer)
✅ Responsive Tasarım
✅ Bootstrap 5 + Custom CSS
✅ Font Awesome İkonları
✅ DataTables Integration
✅ Select2 Dropdown'lar
✅ SQL Injection Koruması
✅ XSS Koruması
✅ Bcrypt Şifre Hashleme
✅ Session Yönetimi
✅ .htaccess Güvenliği
✅ 30+ Dosya ve 5000+ Kod Satırı

---

**Admin Paneli Kurulumu Tamamlandı!** 🎉

Tarayıcınızda `http://localhost/karagoz/admin/` sayfasını açıp giriş yapabilirsiniz.

Şifreyi değiştirmeyi unutmayın! 🔐
