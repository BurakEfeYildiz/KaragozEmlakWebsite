-- Kalici hizmet guncellemesi (2026-02-13)
-- Bu script:
-- 1) id=4 hizmetini "Insaat & Yapi Uygulamalari" olarak gunceller
-- 2) "Ev & Ofis Yenileme" adli yeni hizmeti ekler (yoksa)

START TRANSACTION;

UPDATE `services`
SET
    `title` = 'İnşaat & Yapı Uygulamaları',
    `slug` = 'insaat-yapi-uygulamalari',
    `icon` = COALESCE(NULLIF(`icon`, ''), 'fas fa-tools'),
    `overview_description` = 'Alçı, boya, seramik, parke, elektrik ve su tesisatı dâhil inşaatla ilgili tüm işleri A’dan Z’ye profesyonel ekibimizle gerçekleştiriyoruz.',
    `detail_title` = 'İnşaat & Yapı Uygulamaları',
    `lead_description` = 'A’dan Z’ye profesyonel uygulama çözümleri.',
    `detail_description` = 'Alçı, boya, seramik, parke, elektrik ve su tesisatı dâhil inşaatla ilgili tüm işleri A’dan Z’ye profesyonel ekibimizle gerçekleştiriyoruz.',
    `cta_text` = COALESCE(NULLIF(`cta_text`, ''), 'Teklif Al')
WHERE `id` = 4;

INSERT INTO `services`
(
    `title`,
    `slug`,
    `icon`,
    `overview_image`,
    `overview_description`,
    `detail_image`,
    `detail_title`,
    `lead_description`,
    `detail_description`,
    `cta_text`,
    `position`
)
SELECT
    'Ev & Ofis Yenileme',
    'ev-ofis-yenileme',
    'fas fa-tools',
    'tadilat-renovasyon.jpg',
    'Eskiyen ev ve ofislerinizi güncel ihtiyaçlara uygun şekilde yeniliyoruz.',
    'tadilat-detail.jpg',
    'Ev & Ofis Yenileme Hizmeti',
    'Modern ihtiyaçlara uygun, kalıcı yenileme çözümleri.',
    'Eskiyen ev ve ofislerinizi güncel ihtiyaçlara uygun şekilde yeniliyoruz. Banyo, mutfak, salon ve çalışma alanlarında kalıcı çözümler üretiyoruz.',
    'Teklif Al',
    COALESCE((SELECT MAX(`position`) + 1 FROM `services`), 1)
WHERE NOT EXISTS (
    SELECT 1 FROM `services` WHERE `slug` = 'ev-ofis-yenileme'
);

COMMIT;
