# Siteyi Yerelde Çalıştırma

## 1. Gereksinimler
- **PHP** 7.4+ (tercihen 8.x)
- **MySQL** veya **MariaDB** (XAMPP, MAMP veya Homebrew ile)

## 2. Veritabanı Kurulumu

MySQL/MariaDB çalışıyorsa:

```bash
# Veritabanı oluştur
mysql -u root -e "CREATE DATABASE IF NOT EXISTS robolznp_karagoz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# SQL dosyasını import et (proje kökünden)
mysql -u root robolznp_karagoz < "robolznp_karagoz (1).sql"
```

**MySQL root şifreniz varsa:** Proje kökündeki `config.local.php` dosyasını açın ve şifrenizi yazın:

```php
define('DB_PASS', 'buraya_mysql_sifreniz');
```

Şifre yoksa `''` bırakın. Bu dosya hem ön yüz hem admin paneli için kullanılır.

## 3. Sunucuyu Başlatma

Proje klasöründe:

```bash
php -S localhost:8000
```

## 4. Adresler

| Sayfa        | URL |
|-------------|-----|
| Ana sayfa   | http://localhost:8000/ |
| Emlak       | http://localhost:8000/emlak.php |
| Blog        | http://localhost:8000/blog.php |
| İletişim    | http://localhost:8000/iletisim.php |
| Admin panel | http://localhost:8000/admin/ |

**Admin giriş:** `admin` / `admin` (veya veritabanındaki kullanıcıya göre)

## 5. Sorun Giderme

- **"Veritabanı bağlantısı başarısız"**  
  MySQL/MariaDB’nin çalıştığından ve `robolznp_karagoz` veritabanının oluşturulup import edildiğinden emin olun.  
  XAMPP/MAMP kullanıyorsanız MySQL’i panelden başlatın.

- **Mac’te MySQL socket hatası**  
  XAMPP kullanmıyorsanız `admin/config/config.php` içindeki socket satırı zaten atlanıyor.  
  Homebrew MySQL kullanıyorsanız: `brew services start mysql`

- **Port 8000 meşgul**  
  Farklı port deneyin: `php -S localhost:8080`  
  Sonra `admin/config/config.php` içinde `$local_base = 'http://localhost:8080';` yapın.
