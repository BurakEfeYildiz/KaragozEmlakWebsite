-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost
-- Üretim Zamanı: 24 Oca 2026, 11:16:29
-- Sunucu sürümü: 10.4.28-MariaDB
-- PHP Sürümü: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `robolznp_karagoz`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` enum('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$yfxIySN/esfipkHnV1yrYeIkF70Isr7w1ix.Qu/Ctzotg61wyBtWK', 'Administrator', 'admin', 1, '2026-01-24 10:23:17', '2026-01-24 10:11:14', '2026-01-24 11:06:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `blog_categories`
--

CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `blog_categories`
--

INSERT INTO `blog_categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Emlak Tavsiyeleri', 'emlak-tavsiyeleri', 'Ev alırken nelere dikkat edilmeli', '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(2, 'Dekorasyon İpuçları', 'dekorasyon-İpuçları', 'İç tasarım ve dekorasyon önerileri', '2026-01-24 07:01:19', '2026-01-24 07:46:22'),
(3, 'Yatırım Rehberi', 'yatirim-rehberi', 'Gayrimenkul yatırımı hakkında bilgiler', '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(4, 'Emlak Haberleri', 'emlak-haberleri', 'Emlak piyasası haberleri', '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(5, 'SIFIRDAN EV İMALATI', 'sifirdan-ev-İmalati', '', '2026-01-24 07:46:37', '2026-01-24 07:46:37');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `short_content` text NOT NULL,
  `content` longtext NOT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `author` varchar(100) DEFAULT NULL,
  `date` date NOT NULL,
  `views` int(11) DEFAULT 0,
  `is_published` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `category_id`, `title`, `slug`, `image`, `short_content`, `content`, `tags`, `author`, `date`, `views`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, 'Ev Satın Alırken Dikkat Edilmesi Gereken 10 Husus', 'ev-satin-alirken-dikkat-edilmesi-gereken-10-husus', 'blog_1_1769245841.jpg', 'Ev satın almak hayatınızın en önemli kararlarından biridir.', 'Ev satın almak hayatınızın en önemli kararlarından biridir. Konum, bütçe ve tapu süreci gibi başlıklarda detaylı bir değerlendirme yapılmalıdır.', 'emlak,ev,satinalma', 'Karagöz Emlak', '2024-01-15', 245, 1, '2026-01-24 07:01:19', '2026-01-24 09:10:41'),
(2, 2, 'Küçük Mutfakları Büyük Göstermek İçin Tasarım İpuçları', 'kucuk-mutfaklari-buyuk-gostermek-icin-tasarim-ipuclari', 'blog_2_1769245874.jpg', 'Küçük mutfakları daha geniş göstermek için ipuçları.', 'Işık, açık renk paletleri ve akıllı depolama çözümleri ile küçük mutfakları daha ferah göstermek mümkündür.', 'mutfak,dekorasyon,tasarim', 'Karagöz Emlak', '2024-01-10', 312, 1, '2026-01-24 07:01:19', '2026-01-24 09:11:14'),
(3, 3, 'Gayrimenkul Yatırımında Altın Kurallar', 'gayrimenkul-yatiriminda-altin-kurallar', 'assets/img/blog/blog-3.jpg', 'Gayrimenkul yatırımı için stratejik kararlar.', 'Uzun vadeli planlama, doğru lokasyon seçimi ve finansal analiz, yatırımın başarısında kritik rol oynar.', 'yatirim,emlak,rehber', 'Karagöz Emlak', '2024-01-05', 189, 1, '2026-01-24 07:01:19', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'İç Dekorasyon', 'İç-dekorasyon', '2026-01-24 07:01:19'),
(2, 'Tadilat', 'tadilat', '2026-01-24 07:01:19'),
(3, 'Proje Yönetimi', 'proje-yonetimi', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `cities`
--

INSERT INTO `cities` (`id`, `name`, `slug`, `created_at`) VALUES
(1, 'İzmir', 'izmir', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `districts`
--

CREATE TABLE `districts` (
  `id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `districts`
--

INSERT INTO `districts` (`id`, `city_id`, `name`, `slug`, `created_at`) VALUES
(1, 1, 'Karşıyaka', 'karsiyaka', '2026-01-24 07:01:19'),
(2, 1, 'Alsancak', 'alsancak', '2026-01-24 07:01:19'),
(3, 1, 'Bostanlı', 'bostanli', '2026-01-24 07:01:19'),
(4, 1, 'Konak', 'konak', '2026-01-24 07:01:19'),
(5, 1, 'Bornova', 'bornova', '2026-01-24 07:01:19'),
(6, 1, 'Urla', 'urla', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `features`
--

CREATE TABLE `features` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `features`
--

INSERT INTO `features` (`id`, `name`, `created_at`) VALUES
(1, 'Asansör', '2026-01-24 07:01:19'),
(2, 'Otopark', '2026-01-24 07:01:19'),
(3, 'Güvenlik', '2026-01-24 07:01:19'),
(4, 'Yüzme Havuzu', '2026-01-24 07:01:19'),
(5, 'Depo', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `neighborhoods`
--

CREATE TABLE `neighborhoods` (
  `id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `neighborhoods`
--

INSERT INTO `neighborhoods` (`id`, `district_id`, `name`, `slug`, `created_at`) VALUES
(1, 1, 'Mavişehir', 'mavisehir', '2026-01-24 07:01:19'),
(2, 2, 'Kordon', 'kordon', '2026-01-24 07:01:19'),
(3, 3, 'Sahil', 'sahil', '2026-01-24 07:01:19'),
(4, 4, 'Çankaya', 'cankaya', '2026-01-24 07:01:19'),
(5, 5, 'Erzene', 'erzene', '2026-01-24 07:01:19'),
(6, 6, 'Merkez', 'merkez', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `newsletter_subscribers`
--

CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext NOT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `projects`
--

INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `image`, `short_description`, `description`, `tags`, `date`, `created_at`, `updated_at`) VALUES
(1, 1, 'Modern Salon Yenileme', 'modern-salon-yenileme', 'project_1_1769245480.jpg', 'Modern çizgilerle salon yenileme projesi.', 'Bu projede modern çizgilerle salonun tamamı yeniden tasarlanmıştır.', 'modern,salon', '2024-01-12', '2026-01-24 07:01:19', '2026-01-24 09:04:40'),
(2, 2, 'Mutfak Tadilatı', 'mutfak-tadilati', 'project_2_1769245507.jpg', 'Mutfak tadilatı ve yenileme.', 'Mutfakta dolap, tezgah ve zemin yenilenmiştir.', 'mutfak,tadilat', '2024-01-08', '2026-01-24 07:01:19', '2026-01-24 09:05:07'),
(3, 3, 'Ofis Proje Danışmanlığı', 'ofis-proje-danismanligi', 'project_3_1769245351.jpg', 'Ofis için proje yönetimi ve danışmanlık.', 'Ofis içi yerleşim ve proje yönetimi yapılmıştır.', 'ofis,danismanlik', '2024-01-03', '2026-01-24 07:01:19', '2026-01-24 09:02:31');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `property_type_id` int(11) DEFAULT NULL,
  `city_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `neighborhood_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `short_description` text DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'sale',
  `image` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `bedrooms` int(11) DEFAULT 0,
  `bathrooms` float DEFAULT 0,
  `area` int(11) DEFAULT 0,
  `building_age` int(11) DEFAULT 0,
  `floor_location` int(11) DEFAULT 0,
  `number_of_floors` int(11) DEFAULT 0,
  `heating_type` varchar(100) DEFAULT NULL,
  `is_furnished` tinyint(1) DEFAULT 0,
  `room_count` varchar(50) DEFAULT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `dues` decimal(10,2) DEFAULT 0.00,
  `deposit` decimal(15,2) DEFAULT 0.00,
  `rental_income` decimal(10,2) DEFAULT 0.00,
  `available_for_loan` tinyint(1) DEFAULT 0,
  `exchange_possible` tinyint(1) DEFAULT 0,
  `balcony` tinyint(1) DEFAULT 0,
  `using_status` varchar(100) DEFAULT NULL,
  `site_inside` tinyint(1) DEFAULT 0,
  `front` varchar(100) DEFAULT NULL,
  `eligible_for_iskan` tinyint(1) DEFAULT 0,
  `duplex` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `properties`
--

INSERT INTO `properties` (`id`, `property_type_id`, `city_id`, `district_id`, `neighborhood_id`, `title`, `slug`, `description`, `short_description`, `price`, `status`, `image`, `location`, `bedrooms`, `bathrooms`, `area`, `building_age`, `floor_location`, `number_of_floors`, `heating_type`, `is_furnished`, `room_count`, `site_name`, `dues`, `deposit`, `rental_income`, `available_for_loan`, `exchange_possible`, `balcony`, `using_status`, `site_inside`, `front`, `eligible_for_iskan`, `duplex`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 'Karşıyaka Deniz Manzaralı Daire', 'karyaka-deniz-manzaral-daire', 'Karşıyaka\'da, kaliteli sitede, deniz manzaralı, 2+1 daire.', 'Deniz manzaralı, mobilyalı, asansörlü binada', 750000.00, 'satılık', 'assets/img/properties/property-1.jpg', 'karsiyaka', 2, 1, 85, 5, 5, 7, '', 1, '2+1', 'Akdeniz Sitesi', 250.00, 50000.00, 0.00, 1, 1, 1, 'Kullanılmış', 1, 'Güney', 0, 0, '2026-01-24 07:01:19', '2026-01-24 07:30:49'),
(2, 1, 1, 2, 2, 'Alsancak\'ta Modern Yeni Daire', 'alsancakta-modern-yeni-daire', 'Alsancak\'ta yeni inşaat, 3+1 daire.', 'Yeni inşaat, tam donanımlı, asansörlü', 1200000.00, 'satılık', 'assets/img/properties/property-2.jpg', 'alsancak', 3, 2, 120, NULL, 6, 8, '', 1, '3+1', 'Modern Plaza', 400.00, 75000.00, 0.00, 1, 0, 1, 'Sıfır', 1, 'Doğu', 1, 0, '2026-01-24 07:01:19', '2026-01-24 08:49:13'),
(3, 1, 1, 3, 3, 'Bostanlı\'da Kiralık Daire', 'bostanlida-kiralik-daire', 'Bostanlı merkeze yakın, yeni binanın 2. katında 2+1 daire.', 'Kiralık, ışıl ışıl, cam balkon', 15000.00, 'satılık', 'assets/img/properties/property-3.jpg', 'bostanli', 2, 1, 95, NULL, 2, 4, '', 0, '2+1', 'Bostanlı Rezidans', 300.00, 45000.00, 18000.00, 0, 0, 1, 'Sıfır', 1, 'Kuzey', 0, 0, '2026-01-24 07:01:19', '2026-01-24 07:30:21');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `property_features`
--

CREATE TABLE `property_features` (
  `property_id` int(11) NOT NULL,
  `feature_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `property_images`
--

CREATE TABLE `property_images` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `position` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `property_images`
--

INSERT INTO `property_images` (`id`, `property_id`, `image_path`, `alt_text`, `is_featured`, `position`, `created_at`) VALUES
(1, 1, 'property_1_1769244430_6974870e5568f.jpg', '', 0, 0, '2026-01-24 11:47:10'),
(4, 2, 'property_2_1769244553_69748789d067b.jpg', '', 0, 0, '2026-01-24 11:49:13'),
(8, 3, 'property_3_1769244617_697487c9750b4.jpg', '', 0, 0, '2026-01-24 11:50:17'),
(9, 1, 'property_1_1769244710_6974882658a93.jpg', '', 0, 0, '2026-01-24 11:51:50'),
(10, 1, 'property_1_1769244710_697488265927f.jpg', '', 0, 0, '2026-01-24 11:51:50');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `property_types`
--

CREATE TABLE `property_types` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `property_types`
--

INSERT INTO `property_types` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Daire', 'daire', 'Apartman dairesi', '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(2, 'Villa', 'villa', 'Müstakil villa', '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(3, 'Arsa', 'arsa', 'Boş arsa', '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(4, 'İş Yeri', 'is-yeri', 'Ticari işletme ve ofis', '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(5, 'Konut Projesi', 'konut-projesi', 'Yeni inşaat projeleri', '2026-01-24 07:01:19', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `overview_image` varchar(255) DEFAULT NULL,
  `overview_description` text NOT NULL,
  `detail_image` varchar(255) DEFAULT NULL,
  `detail_title` varchar(255) DEFAULT NULL,
  `lead_description` text DEFAULT NULL,
  `detail_description` longtext NOT NULL,
  `cta_text` varchar(100) DEFAULT 'İletişime Geçin',
  `position` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `services`
--

INSERT INTO `services` (`id`, `title`, `slug`, `icon`, `overview_image`, `overview_description`, `detail_image`, `detail_title`, `lead_description`, `detail_description`, `cta_text`, `position`, `created_at`, `updated_at`) VALUES
(1, 'Emlak Danışmanlığı', 'emlak-danismanligi', 'fas fa-home', 'service_1_1769246785.jpg', 'İzmir\'in en değerli bölgelerinde alım, satım ve kiralama hizmetleri sunuyoruz.', 'assets/img/services/emlak-detail.jpg', 'Profesyonel Emlak Danışmanlığı', 'Gayrimenkul ihtiyaçlarınız için kapsamlı çözümler.', 'Karagöz Emlak olarak, İzmir\'in tüm bölgelerinde gayrimenkul danışmanlığı hizmeti sunuyoruz.', 'İletişime Geçin', 1, '2026-01-24 07:01:19', '2026-01-24 09:26:25'),
(2, 'İç Dekorasyon', 'ic-dekorasyon', 'fas fa-paint-roller', 'service_2_1769246799.jpg', 'Yaşam alanlarınızı estetik ve işlevsellikle buluşturuyoruz.', 'detail_2_1769247468.jpg', 'Modern İç Dekorasyon Çözümleri', 'Mekanlarınızı hayalinizdeki gibi tasarlayın.', 'İç dekorasyon projelerimizde en son tasarım trendlerini kullanıyoruz. Mutfak, yaşam odası, yatak odası ve her mekan için özel çözümler sunuyoruz. Renginden mobilyasına her detayı özenle tasarlayarak mekanlarınıza hayat katıyoruz.', 'Proje Başlat', 2, '2026-01-24 07:01:19', '2026-01-24 09:37:48'),
(3, 'Tadilat & Renovasyon', 'tadilat-renovasyon', 'fas fa-hammer', 'service_3_1769246807.jpg', 'Mevcut yaşam alanlarınızı yeniliyor, hayalinizdeki değişimi gerçekleştiriyoruz.', 'assets/img/services/tadilat-detail.jpg', 'Kapsamlı Tadilat ve Renovasyon Hizmetleri', 'Eski evinize yeni hayat kazandırın.', 'Mutfak, banyo ve yaşam alanları için kapsamlı çözümler sunuyoruz.', 'Teklif İste', 3, '2026-01-24 07:01:19', '2026-01-24 09:26:47'),
(4, 'Proje Danışmanlığı', 'proje-danismanligi', 'fas fa-drafting-compass', 'service_4_1769246817.jpg', 'Büyük inşaat ve dekorasyon projelerinde danışman olarak hizmet veriyoruz.', 'assets/img/services/proje-detail.jpg', 'Profesyonel Proje Yönetimi ve Danışmanlık', 'Projelerinizi başarıya taşıyın.', 'Komple proje yönetiminden tasarım danışmanlığına kadar her aşamada yanınızdayız.', 'Proje Danışmanı Ol', 4, '2026-01-24 07:01:19', '2026-01-24 09:26:57');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `service_features`
--

CREATE TABLE `service_features` (
  `id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `position` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `site_info`
--

CREATE TABLE `site_info` (
  `id` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `phone_primary` varchar(50) NOT NULL,
  `phone_secondary` varchar(50) DEFAULT NULL,
  `email_primary` varchar(150) NOT NULL,
  `email_secondary` varchar(150) DEFAULT NULL,
  `working_hours_weekday` varchar(150) DEFAULT NULL,
  `working_hours_weekend` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `site_info`
--

INSERT INTO `site_info` (`id`, `address`, `phone_primary`, `phone_secondary`, `email_primary`, `email_secondary`, `working_hours_weekday`, `working_hours_weekend`, `created_at`, `updated_at`) VALUES
(1, 'Menemen, İzmir', '+90 507 008 53 00', '+90 507 008 53 00', 'info@karagozemlak.com', 'satis@karagozemlak.com', '09:00-18:00', '09:00-16:00', '2026-01-24 07:01:19', '2026-01-24 10:13:47');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `site_social_links`
--

CREATE TABLE `site_social_links` (
  `id` int(11) NOT NULL,
  `platform` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon_class` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `position` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `site_social_links`
--

INSERT INTO `site_social_links` (`id`, `platform`, `url`, `icon_class`, `is_active`, `position`, `created_at`, `updated_at`) VALUES
(1, 'Facebook', 'https://facebook.com/karagozemlak', 'fab fa-facebook-f', 1, 1, '2026-01-24 07:01:19', '2026-01-24 07:59:49'),
(2, 'Instagram', 'https://instagram.com/karagozemlak', 'fab fa-instagram', 1, 2, '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(3, 'Twitter', 'https://twitter.com/karagozemlak', 'fab fa-twitter', 1, 3, '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(4, 'LinkedIn', 'https://linkedin.com/company/karagoz-emlak', 'fab fa-linkedin-in', 1, 4, '2026-01-24 07:01:19', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `team_members`
--

CREATE TABLE `team_members` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `title` varchar(150) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `position` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `team_members`
--

INSERT INTO `team_members` (`id`, `name`, `title`, `image`, `bio`, `email`, `phone`, `linkedin_url`, `is_active`, `position`, `created_at`, `updated_at`) VALUES
(1, 'Mehmet Karagöz', 'Kurucu / Emlak Danışmanı', 'assets/img/testimonials/1.jpg', '15+ yıl tecrübe ile İzmir genelinde uzman emlak danışmanlığı.', 'mehmet@karagozemlak.com', '(232) 123 45 67', 'https://linkedin.com/in/mehmetkaragoz', 1, 1, '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(2, 'Ayşe Demir', 'İç Mimar', 'assets/img/testimonials/2.jpg', 'Modern ve işlevsel yaşam alanları tasarlayan iç mimar.', 'ayse@karagozemlak.com', '(232) 123 45 68', 'https://linkedin.com/in/aysedemir', 1, 2, '2026-01-24 07:01:19', '2026-01-24 07:01:19'),
(3, 'Can Yılmaz', 'Proje Danışmanı', 'assets/img/testimonials/3.jpg', 'Büyük ölçekli tadilat ve proje yönetimi tecrübesi.', 'can@karagozemlak.com', '(232) 123 45 69', 'https://linkedin.com/in/canyilmaz', 1, 3, '2026-01-24 07:01:19', '2026-01-24 07:01:19');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `testimonials_blog`
--

CREATE TABLE `testimonials_blog` (
  `id` int(11) NOT NULL,
  `blog_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `testimonials_blog`
--

INSERT INTO `testimonials_blog` (`id`, `blog_id`, `name`, `email`, `location`, `image`, `content`, `is_active`, `created_at`) VALUES
(1, 1, 'Ahmet Yılmaz', 'ahmet@example.com', 'Karşıyaka', 'assets/img/testimonials/1.jpg', 'Bu yazı çok faydalı oldu.', 1, '2026-01-24 07:01:19'),
(2, 1, 'Ayşe Kaya', 'ayse@example.com', 'Alsancak', 'assets/img/testimonials/2.jpg', 'Detaylı açıklamalar için teşekkür ederim.', 1, '2026-01-24 07:01:19');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Tablo için indeksler `blog_categories`
--
ALTER TABLE `blog_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_date` (`date`),
  ADD KEY `idx_published` (`is_published`);

--
-- Tablo için indeksler `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_read` (`is_read`),
  ADD KEY `idx_created` (`created_at`);

--
-- Tablo için indeksler `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_district` (`city_id`,`slug`),
  ADD KEY `idx_city` (`city_id`);

--
-- Tablo için indeksler `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Tablo için indeksler `neighborhoods`
--
ALTER TABLE `neighborhoods`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_neighborhood` (`district_id`,`slug`),
  ADD KEY `idx_district` (`district_id`);

--
-- Tablo için indeksler `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Tablo için indeksler `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_category` (`category_id`),
  ADD KEY `idx_date` (`date`);

--
-- Tablo için indeksler `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `property_type_id` (`property_type_id`),
  ADD KEY `city_id` (`city_id`),
  ADD KEY `district_id` (`district_id`),
  ADD KEY `neighborhood_id` (`neighborhood_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_location` (`location`),
  ADD KEY `idx_created` (`created_at`);

--
-- Tablo için indeksler `property_features`
--
ALTER TABLE `property_features`
  ADD PRIMARY KEY (`property_id`,`feature_id`),
  ADD KEY `feature_id` (`feature_id`);

--
-- Tablo için indeksler `property_images`
--
ALTER TABLE `property_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_property` (`property_id`),
  ADD KEY `idx_featured` (`is_featured`);

--
-- Tablo için indeksler `property_types`
--
ALTER TABLE `property_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Tablo için indeksler `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_position` (`position`);

--
-- Tablo için indeksler `service_features`
--
ALTER TABLE `service_features`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_service` (`service_id`),
  ADD KEY `idx_position` (`position`);

--
-- Tablo için indeksler `site_info`
--
ALTER TABLE `site_info`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `site_social_links`
--
ALTER TABLE `site_social_links`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_position` (`position`);

--
-- Tablo için indeksler `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_position` (`position`);

--
-- Tablo için indeksler `testimonials_blog`
--
ALTER TABLE `testimonials_blog`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_blog` (`blog_id`),
  ADD KEY `idx_active` (`is_active`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `blog_categories`
--
ALTER TABLE `blog_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Tablo için AUTO_INCREMENT değeri `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `districts`
--
ALTER TABLE `districts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `features`
--
ALTER TABLE `features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `neighborhoods`
--
ALTER TABLE `neighborhoods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `newsletter_subscribers`
--
ALTER TABLE `newsletter_subscribers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `property_images`
--
ALTER TABLE `property_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Tablo için AUTO_INCREMENT değeri `property_types`
--
ALTER TABLE `property_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `service_features`
--
ALTER TABLE `service_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Tablo için AUTO_INCREMENT değeri `site_info`
--
ALTER TABLE `site_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `site_social_links`
--
ALTER TABLE `site_social_links`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Tablo için AUTO_INCREMENT değeri `testimonials_blog`
--
ALTER TABLE `testimonials_blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `districts`
--
ALTER TABLE `districts`
  ADD CONSTRAINT `districts_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `neighborhoods`
--
ALTER TABLE `neighborhoods`
  ADD CONSTRAINT `neighborhoods_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `projects`
--
ALTER TABLE `projects`
  ADD CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `properties_ibfk_1` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `properties_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `properties_ibfk_3` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `properties_ibfk_4` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `property_features`
--
ALTER TABLE `property_features`
  ADD CONSTRAINT `property_features_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `property_features_ibfk_2` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `property_images`
--
ALTER TABLE `property_images`
  ADD CONSTRAINT `property_images_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `service_features`
--
ALTER TABLE `service_features`
  ADD CONSTRAINT `service_features_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `testimonials_blog`
--
ALTER TABLE `testimonials_blog`
  ADD CONSTRAINT `testimonials_blog_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
