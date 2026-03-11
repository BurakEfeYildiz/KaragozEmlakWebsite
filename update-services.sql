-- Hizmet açıklamalarını güncelleme scripti
-- Çalıştırmak için: mysql -u root robolznp_karagoz < update-services.sql

-- 1. İç Dekorasyon (id: 2) - overview_description güncelle
UPDATE `services` 
SET `overview_description` = 'Yaşam alanlarınızı estetik, konfor ve işlevsellikle buluşturuyoruz. Modern, klasik veya özel tasarım dekorasyon uygulamalarıyla mekânlarınıza değer katıyoruz.'
WHERE `id` = 2;

-- 2. Tadilat & Renovasyon -> Anahtar Teslim Tadilat (id: 3) - başlık ve açıklama güncelle
UPDATE `services` 
SET `title` = 'Anahtar Teslim Tadilat',
    `slug` = 'anahtar-teslim-tadilat',
    `overview_description` = 'Mevcut yapınızı tamamen yeniliyor, tüm tadilat sürecini tek elden yönetiyoruz. Yıkımdan teslimata kadar zamanında ve sorunsuz anahtar teslim çözümler sunuyoruz.',
    `detail_description` = 'Mevcut yapınızı tamamen yeniliyor, tüm tadilat sürecini tek elden yönetiyoruz. Yıkımdan teslimata kadar zamanında ve sorunsuz anahtar teslim çözümler sunuyoruz.'
WHERE `id` = 3;

-- 3. Proje Danışmanlığı -> İnşaat & Yapı Uygulamaları (id: 4) - başlık ve açıklama güncelle
UPDATE `services` 
SET `title` = 'İnşaat & Yapı Uygulamaları',
    `slug` = 'insaat-yapi-uygulamalari',
    `overview_description` = 'Alçı, boya, seramik, parke, elektrik ve su tesisatı dâhil inşaatla ilgili tüm işleri A\'dan Z\'ye profesyonel ekibimizle gerçekleştiriyoruz.',
    `detail_description` = 'Alçı, boya, seramik, parke, elektrik ve su tesisatı dâhil inşaatla ilgili tüm işleri A\'dan Z\'ye profesyonel ekibimizle gerçekleştiriyoruz.'
WHERE `id` = 4;
