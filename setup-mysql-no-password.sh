#!/bin/bash
# MySQL'de şifresiz kullanıcı oluşturma scripti
# Kullanım: ./setup-mysql-no-password.sh

echo "MySQL'de şifresiz kullanıcı oluşturuluyor..."
echo ""
echo "Eğer MySQL root şifresi sorarsa, şifrenizi girin."
echo "Şifre yoksa Enter'a basın."
echo ""

# Şifresiz kullanıcı oluştur (veya root şifresini kaldır)
mysql -u root -p << EOF
-- Şifresiz bir kullanıcı oluştur (varsa hata vermez)
CREATE USER IF NOT EXISTS 'karagoz'@'localhost' IDENTIFIED BY '';

-- Veritabanı yetkilerini ver
GRANT ALL PRIVILEGES ON robolznp_karagoz.* TO 'karagoz'@'localhost';

-- Yetkileri uygula
FLUSH PRIVILEGES;

-- Başarı mesajı
SELECT 'Kullanıcı oluşturuldu: karagoz (şifresiz)' AS Sonuc;
EOF

echo ""
echo "✅ Tamamlandı!"
echo ""
echo "Şimdi config.local.php dosyasında DB_USER'ı 'karagoz' yapın:"
echo "  define('DB_USER', 'karagoz');"
echo ""
