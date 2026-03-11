/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-12.1.2-MariaDB, for osx10.21 (arm64)
--
-- Host: localhost    Database: robolznp_karagoz
-- ------------------------------------------------------
-- Server version	12.1.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `role` enum('admin','editor','viewer') NOT NULL DEFAULT 'viewer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_username` (`username`),
  KEY `idx_email` (`email`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_users`
--

LOCK TABLES `admin_users` WRITE;
/*!40000 ALTER TABLE `admin_users` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `admin_users` VALUES
(1,'admin','admin@example.com','$2y$10$yfxIySN/esfipkHnV1yrYeIkF70Isr7w1ix.Qu/Ctzotg61wyBtWK','Administrator','admin',1,'2026-03-11 12:56:23','2026-01-24 10:11:14','2026-03-11 12:56:23');
/*!40000 ALTER TABLE `admin_users` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `blog_categories`
--

DROP TABLE IF EXISTS `blog_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_categories`
--

LOCK TABLES `blog_categories` WRITE;
/*!40000 ALTER TABLE `blog_categories` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `blog_categories` VALUES
(1,'Emlak Tavsiyeleri','emlak-tavsiyeleri','Ev alırken nelere dikkat edilmeli','2026-01-24 07:01:19','2026-01-24 07:01:19'),
(2,'Dekorasyon İpuçları','dekorasyon-İpuçları','İç tasarım ve dekorasyon önerileri','2026-01-24 07:01:19','2026-01-24 07:46:22'),
(3,'Yatırım Rehberi','yatirim-rehberi','Gayrimenkul yatırımı hakkında bilgiler','2026-01-24 07:01:19','2026-01-24 07:01:19'),
(4,'Emlak Haberleri','emlak-haberleri','Emlak piyasası haberleri','2026-01-24 07:01:19','2026-01-24 07:01:19'),
(5,'SIFIRDAN EV İMALATI','sifirdan-ev-İmalati','','2026-01-24 07:46:37','2026-01-24 07:46:37');
/*!40000 ALTER TABLE `blog_categories` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `blog_posts`
--

DROP TABLE IF EXISTS `blog_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_category` (`category_id`),
  KEY `idx_date` (`date`),
  KEY `idx_published` (`is_published`),
  CONSTRAINT `blog_posts_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_posts`
--

LOCK TABLES `blog_posts` WRITE;
/*!40000 ALTER TABLE `blog_posts` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `blog_posts` VALUES
(1,1,'Ev Satın Alırken Dikkat Edilmesi Gereken 10 Husus','ev-satin-alirken-dikkat-edilmesi-gereken-10-husus','blog_1_1769245841.jpg','Ev satın almak hayatınızın en önemli kararlarından biridir.','Ev satın almak hayatınızın en önemli kararlarından biridir. Konum, bütçe ve tapu süreci gibi başlıklarda detaylı bir değerlendirme yapılmalıdır.','emlak,ev,satinalma','Karagöz Emlak','2024-01-15',245,1,'2026-01-24 07:01:19','2026-01-24 09:10:41'),
(2,2,'Küçük Mutfakları Büyük Göstermek İçin Tasarım İpuçları','kucuk-mutfaklari-buyuk-gostermek-icin-tasarim-ipuclari','blog_2_1769245874.jpg','Küçük mutfakları daha geniş göstermek için ipuçları.','Işık, açık renk paletleri ve akıllı depolama çözümleri ile küçük mutfakları daha ferah göstermek mümkündür.','mutfak,dekorasyon,tasarim','Karagöz Emlak','2024-01-10',312,1,'2026-01-24 07:01:19','2026-01-24 09:11:14'),
(3,3,'Gayrimenkul Yatırımında Altın Kurallar','gayrimenkul-yatiriminda-altin-kurallar','assets/img/blog/blog-3.jpg','Gayrimenkul yatırımı için stratejik kararlar.','Uzun vadeli planlama, doğru lokasyon seçimi ve finansal analiz, yatırımın başarısında kritik rol oynar.','yatirim,emlak,rehber','Karagöz Emlak','2024-01-05',189,1,'2026-01-24 07:01:19','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `blog_posts` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `categories` VALUES
(1,'İç Dekorasyon','İç-dekorasyon','2026-01-24 07:01:19'),
(2,'Tadilat','tadilat','2026-01-24 07:01:19'),
(3,'Proje Yönetimi','proje-yonetimi','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `cities` VALUES
(1,'İzmir','izmir','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` longtext NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_read` (`is_read`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `districts`
--

DROP TABLE IF EXISTS `districts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `districts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `city_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_district` (`city_id`,`slug`),
  KEY `idx_city` (`city_id`),
  CONSTRAINT `districts_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `districts`
--

LOCK TABLES `districts` WRITE;
/*!40000 ALTER TABLE `districts` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `districts` VALUES
(1,1,'Karşıyaka','karsiyaka','2026-01-24 07:01:19'),
(2,1,'Alsancak','alsancak','2026-01-24 07:01:19'),
(3,1,'Bostanlı','bostanli','2026-01-24 07:01:19'),
(4,1,'Konak','konak','2026-01-24 07:01:19'),
(5,1,'Bornova','bornova','2026-01-24 07:01:19'),
(6,1,'Urla','urla','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `districts` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `features`
--

LOCK TABLES `features` WRITE;
/*!40000 ALTER TABLE `features` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `features` VALUES
(1,'Asansör','2026-01-24 07:01:19'),
(2,'Otopark','2026-01-24 07:01:19'),
(3,'Güvenlik','2026-01-24 07:01:19'),
(4,'Yüzme Havuzu','2026-01-24 07:01:19'),
(5,'Depo','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `features` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `neighborhoods`
--

DROP TABLE IF EXISTS `neighborhoods`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `neighborhoods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `district_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_neighborhood` (`district_id`,`slug`),
  KEY `idx_district` (`district_id`),
  CONSTRAINT `neighborhoods_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `neighborhoods`
--

LOCK TABLES `neighborhoods` WRITE;
/*!40000 ALTER TABLE `neighborhoods` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `neighborhoods` VALUES
(1,1,'Mavişehir','mavisehir','2026-01-24 07:01:19'),
(2,2,'Kordon','kordon','2026-01-24 07:01:19'),
(3,3,'Sahil','sahil','2026-01-24 07:01:19'),
(4,4,'Çankaya','cankaya','2026-01-24 07:01:19'),
(5,5,'Erzene','erzene','2026-01-24 07:01:19'),
(6,6,'Merkez','merkez','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `neighborhoods` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext NOT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_category` (`category_id`),
  KEY `idx_date` (`date`),
  CONSTRAINT `projects_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `projects` VALUES
(1,1,'Modern Salon Yenileme','modern-salon-yenileme','project_1_1769245480.jpg','Modern çizgilerle salon yenileme projesi.','Bu projede modern çizgilerle salonun tamamı yeniden tasarlanmıştır.','modern,salon','2024-01-12','2026-01-24 07:01:19','2026-01-24 09:04:40'),
(2,2,'Mutfak Tadilatı','mutfak-tadilati','project_2_1769245507.jpg','Mutfak tadilatı ve yenileme.','Mutfakta dolap, tezgah ve zemin yenilenmiştir.','mutfak,tadilat','2024-01-08','2026-01-24 07:01:19','2026-01-24 09:05:07'),
(3,3,'Ofis Proje Danışmanlığı','ofis-proje-danismanligi','project_3_1769245351.jpg','Ofis için proje yönetimi ve danışmanlık.','Ofis içi yerleşim ve proje yönetimi yapılmıştır.','ofis,danismanlik','2024-01-03','2026-01-24 07:01:19','2026-01-24 09:02:31'),
(4,1,'Menemen Çamaşır Dolabı, Yüklük ve Portmanto Çalışmamız','menemen-camasir-dolabi-yukluk-portmanto-calismamiz','menemen-portmanto-1.jpg','Menemen\'de çamaşır dolabı, yüklük ve portmanto uygulamasını anahtar teslim olarak tamamladık.','Menemen\'de gerçekleştirdiğimiz bu çalışmada çamaşır dolabı, yüklük ve portmanto alanlarını mekâna özel ölçülendirme ile yeniden tasarladık. Kullanışlı depolama, temiz işçilik ve uzun ömürlü malzeme seçimiyle yaşam alanını daha düzenli ve fonksiyonel hale getirdik.','menemen,portmanto,yukluk,camasir-dolabi,dekorasyon','2026-02-13','2026-02-13 13:53:59','2026-02-13 13:53:59');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `properties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `property_type_id` (`property_type_id`),
  KEY `city_id` (`city_id`),
  KEY `district_id` (`district_id`),
  KEY `neighborhood_id` (`neighborhood_id`),
  KEY `idx_status` (`status`),
  KEY `idx_location` (`location`),
  KEY `idx_created` (`created_at`),
  CONSTRAINT `properties_ibfk_1` FOREIGN KEY (`property_type_id`) REFERENCES `property_types` (`id`) ON DELETE SET NULL,
  CONSTRAINT `properties_ibfk_2` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL,
  CONSTRAINT `properties_ibfk_3` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `properties_ibfk_4` FOREIGN KEY (`neighborhood_id`) REFERENCES `neighborhoods` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `properties`
--

LOCK TABLES `properties` WRITE;
/*!40000 ALTER TABLE `properties` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `properties` VALUES
(1,1,1,1,1,'Karşıyaka Deniz Manzaralı Daire','karyaka-deniz-manzaral-daire','Karşıyaka\'da, kaliteli sitede, deniz manzaralı, 2+1 daire.','Deniz manzaralı, mobilyalı, asansörlü binada',750000.00,'satılık','assets/img/properties/property-1.jpg','karsiyaka',2,1,85,5,5,7,'',1,'2+1','Akdeniz Sitesi',250.00,50000.00,0.00,1,1,1,'Kullanılmış',1,'Güney',0,0,'2026-01-24 07:01:19','2026-01-24 07:30:49'),
(2,1,1,2,2,'Alsancak\'ta Modern Yeni Daire','alsancakta-modern-yeni-daire','Alsancak\'ta yeni inşaat, 3+1 daire.','Yeni inşaat, tam donanımlı, asansörlü',1200000.00,'satılık','assets/img/properties/property-2.jpg','alsancak',3,2,120,NULL,6,8,'',1,'3+1','Modern Plaza',400.00,75000.00,0.00,1,0,1,'Sıfır',1,'Doğu',1,0,'2026-01-24 07:01:19','2026-01-24 08:49:13'),
(3,1,1,3,3,'Bostanlı\'da Kiralık Daire','bostanlida-kiralik-daire','Bostanlı merkeze yakın, yeni binanın 2. katında 2+1 daire.','Kiralık, ışıl ışıl, cam balkon',15000.00,'satılık','assets/img/properties/property-3.jpg','bostanli',2,1,95,NULL,2,4,'',0,'2+1','Bostanlı Rezidans',300.00,45000.00,18000.00,0,0,1,'Sıfır',1,'Kuzey',0,0,'2026-01-24 07:01:19','2026-01-24 07:30:21');
/*!40000 ALTER TABLE `properties` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `property_features`
--

DROP TABLE IF EXISTS `property_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_features` (
  `property_id` int(11) NOT NULL,
  `feature_id` int(11) NOT NULL,
  PRIMARY KEY (`property_id`,`feature_id`),
  KEY `feature_id` (`feature_id`),
  CONSTRAINT `property_features_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `property_features_ibfk_2` FOREIGN KEY (`feature_id`) REFERENCES `features` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_features`
--

LOCK TABLES `property_features` WRITE;
/*!40000 ALTER TABLE `property_features` DISABLE KEYS */;
set autocommit=0;
/*!40000 ALTER TABLE `property_features` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `property_images`
--

DROP TABLE IF EXISTS `property_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `property_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `position` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_property` (`property_id`),
  KEY `idx_featured` (`is_featured`),
  CONSTRAINT `property_images_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_images`
--

LOCK TABLES `property_images` WRITE;
/*!40000 ALTER TABLE `property_images` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `property_images` VALUES
(1,1,'property_1_1769244430_6974870e5568f.jpg','',0,0,'2026-01-24 11:47:10'),
(4,2,'property_2_1769244553_69748789d067b.jpg','',0,0,'2026-01-24 11:49:13'),
(8,3,'property_3_1769244617_697487c9750b4.jpg','',0,0,'2026-01-24 11:50:17'),
(9,1,'property_1_1769244710_6974882658a93.jpg','',0,0,'2026-01-24 11:51:50'),
(10,1,'property_1_1769244710_697488265927f.jpg','',0,0,'2026-01-24 11:51:50');
/*!40000 ALTER TABLE `property_images` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `property_types`
--

DROP TABLE IF EXISTS `property_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_types`
--

LOCK TABLES `property_types` WRITE;
/*!40000 ALTER TABLE `property_types` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `property_types` VALUES
(1,'Daire','daire','Apartman dairesi','2026-01-24 07:01:19','2026-01-24 07:01:19'),
(2,'Villa','villa','Müstakil villa','2026-01-24 07:01:19','2026-01-24 07:01:19'),
(3,'Arsa','arsa','Boş arsa','2026-01-24 07:01:19','2026-01-24 07:01:19'),
(4,'İş Yeri','is-yeri','Ticari işletme ve ofis','2026-01-24 07:01:19','2026-01-24 07:01:19'),
(5,'Konut Projesi','konut-projesi','Yeni inşaat projeleri','2026-01-24 07:01:19','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `property_types` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `service_features`
--

DROP TABLE IF EXISTS `service_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `position` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_service` (`service_id`),
  KEY `idx_position` (`position`),
  CONSTRAINT `service_features_ibfk_1` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_features`
--

LOCK TABLES `service_features` WRITE;
/*!40000 ALTER TABLE `service_features` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `service_features` VALUES
(11,3,'Keşif ve Planlama','Yerinde keşif yapılır, ölçüm alınır ve iş planı oluşturulur.','fas fa-ruler-combined',1,'2026-02-13 14:04:35'),
(12,3,'Yıkım ve Hazırlık','Gerekli alanlarda kontrollü yıkım ve moloz tahliyesi yapılır.','fas fa-hammer',2,'2026-02-13 14:04:35'),
(13,3,'Elektrik Tesisatı','Tüm elektrik altyapısı yenilenir ve montajlar yapılır.','fas fa-bolt',3,'2026-02-13 14:04:35'),
(14,3,'Su ve Pis Su Tesisatı','Banyo ve mutfak altyapıları dahil tesisat işleri yapılır.','fas fa-faucet',4,'2026-02-13 14:04:35'),
(15,3,'Alçı, Sıva ve Boya','Duvar ve tavanlarda düzgün ve estetik yüzeyler oluşturulur.','fas fa-paint-roller',5,'2026-02-13 14:04:35'),
(16,3,'Asma Tavan & Kartonpiyer','Alçıpan ve dekoratif tavan uygulamaları yapılır.','fas fa-border-all',6,'2026-02-13 14:04:35'),
(17,3,'Zemin Kaplama','Seramik, fayans ve parke uygulamaları gerçekleştirilir.','fas fa-th-large',7,'2026-02-13 14:04:35'),
(18,3,'Banyo & Mutfak Yenileme','Dolap, tezgah, vitrifiye ve armatür montajları yapılır.','fas fa-sink',8,'2026-02-13 14:04:35'),
(19,3,'Kapı & Doğrama','İç kapı, çelik kapı ve pencere montajları yapılır.','fas fa-door-open',9,'2026-02-13 14:04:35'),
(20,3,'Mobilya Uygulamaları','Özel ölçü dolap ve mobilya montajları gerçekleştirilir.','fas fa-couch',10,'2026-02-13 14:04:35'),
(21,3,'Dış Cephe & İzolasyon','Mantolama, su ve ısı yalıtımı uygulanır.','fas fa-house-user',11,'2026-02-13 14:04:35'),
(22,3,'Temizlik & Teslim','Detaylı temizlik sonrası anahtar teslim yapılır.','fas fa-broom',12,'2026-02-13 14:04:35');
/*!40000 ALTER TABLE `service_features` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_position` (`position`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `services` VALUES
(1,'Emlak Danışmanlığı','emlak-danismanligi','fas fa-home','service_1_1769246785.jpg','İzmir\'in en değerli bölgelerinde alım, satım ve kiralama hizmetleri sunuyoruz.','assets/img/services/emlak-detail.jpg','Profesyonel Emlak Danışmanlığı','Gayrimenkul ihtiyaçlarınız için kapsamlı çözümler.','Karagöz Emlak olarak, İzmir\'in tüm bölgelerinde gayrimenkul danışmanlığı hizmeti sunuyoruz.','İletişime Geçin',1,'2026-01-24 07:01:19','2026-01-24 09:26:25'),
(2,'İç Dekorasyon','ic-dekorasyon','fas fa-paint-roller','service_2_1769246799.jpg','Yaşam alanlarınızı estetik, konfor ve işlevsellikle buluşturuyoruz. Modern, klasik veya özel tasarım dekorasyon uygulamalarıyla mekânlarınıza değer katıyoruz.','detail_2_1769247468.jpg','Modern İç Dekorasyon Çözümleri','Mekanlarınızı hayalinizdeki gibi tasarlayın.','Yaşam alanlarınızı estetik, konfor ve işlevsellikle buluşturuyoruz. Modern, klasik veya özel tasarım dekorasyon uygulamalarıyla mekânlarınıza değer katıyoruz.','Proje Başlat',2,'2026-01-24 07:01:19','2026-02-13 13:25:04'),
(3,'Anahtar Teslim Tadilat','anahtar-teslim-tadilat','fas fa-hammer','service_3_1769246807.jpg','Mevcut yapınızı tamamen yeniliyor, tüm tadilat sürecini tek elden yönetiyoruz. Yıkımdan teslimata kadar zamanında ve sorunsuz anahtar teslim çözümler sunuyoruz.','assets/img/services/tadilat-detail.jpg','Anahtar Teslim Tadilat','Yıkımdan teslimata tüm süreci profesyonel şekilde yönetiyoruz.','Mevcut yapınızı tamamen yeniliyor, tüm tadilat sürecini tek elden yönetiyoruz. Yıkımdan teslimata kadar zamanında ve sorunsuz anahtar teslim çözümler sunuyoruz.','Teklif Al',3,'2026-01-24 07:01:19','2026-02-13 13:26:14'),
(4,'İnşaat & Yapı Uygulamaları','insaat-yapi-uygulamalari','fas fa-drafting-compass','service_4_1769246817.jpg','Alçı, boya, seramik, parke, elektrik ve su tesisatı dâhil inşaatla ilgili tüm işleri A’dan Z’ye profesyonel ekibimizle gerçekleştiriyoruz.','assets/img/services/proje-detail.jpg','İnşaat & Yapı Uygulamaları','A’dan Z’ye profesyonel uygulama çözümleri.','Alçı, boya, seramik, parke, elektrik ve su tesisatı dâhil inşaatla ilgili tüm işleri A’dan Z’ye profesyonel ekibimizle gerçekleştiriyoruz.','Proje Danışmanı Ol',4,'2026-01-24 07:01:19','2026-02-13 13:22:47'),
(5,'Ev & Ofis Yenileme','ev-ofis-yenileme','fas fa-tools','tadilat-renovasyon.jpg','Eskiyen ev ve ofislerinizi güncel ihtiyaçlara uygun şekilde yeniliyoruz.','tadilat-detail.jpg','Ev & Ofis Yenileme Hizmeti','Modern ihtiyaçlara uygun, kalıcı yenileme çözümleri.','Eskiyen ev ve ofislerinizi güncel ihtiyaçlara uygun şekilde yeniliyoruz. Banyo, mutfak, salon ve çalışma alanlarında kalıcı çözümler üretiyoruz.','Teklif Al',5,'2026-02-13 13:22:47','2026-02-13 13:22:47');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `site_info`
--

DROP TABLE IF EXISTS `site_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `address` varchar(255) NOT NULL,
  `phone_primary` varchar(50) NOT NULL,
  `phone_secondary` varchar(50) DEFAULT NULL,
  `email_primary` varchar(150) NOT NULL,
  `email_secondary` varchar(150) DEFAULT NULL,
  `working_hours_weekday` varchar(150) DEFAULT NULL,
  `working_hours_weekend` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_info`
--

LOCK TABLES `site_info` WRITE;
/*!40000 ALTER TABLE `site_info` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `site_info` VALUES
(1,'Menemen, İzmir','+90 507 008 53 00','+90 507 008 53 00','info@karagozemlak.com','satis@karagozemlak.com','09:00-18:00','09:00-16:00','2026-01-24 07:01:19','2026-01-24 10:13:47');
/*!40000 ALTER TABLE `site_info` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `site_social_links`
--

DROP TABLE IF EXISTS `site_social_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_social_links` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `platform` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon_class` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `position` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_position` (`position`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_social_links`
--

LOCK TABLES `site_social_links` WRITE;
/*!40000 ALTER TABLE `site_social_links` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `site_social_links` VALUES
(1,'Facebook','https://facebook.com/karagozemlak','fab fa-facebook-f',1,1,'2026-01-24 07:01:19','2026-01-24 07:59:49'),
(2,'Instagram','https://instagram.com/karagozemlak','fab fa-instagram',1,2,'2026-01-24 07:01:19','2026-01-24 07:01:19'),
(3,'Twitter','https://twitter.com/karagozemlak','fab fa-twitter',1,3,'2026-01-24 07:01:19','2026-01-24 07:01:19'),
(4,'LinkedIn','https://linkedin.com/company/karagoz-emlak','fab fa-linkedin-in',1,4,'2026-01-24 07:01:19','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `site_social_links` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `team_members`
--

DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_active` (`is_active`),
  KEY `idx_position` (`position`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_members`
--

LOCK TABLES `team_members` WRITE;
/*!40000 ALTER TABLE `team_members` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `team_members` VALUES
(1,'Mehmet Karagöz','Kurucu / Emlak Danışmanı','assets/img/testimonials/1.jpg','15+ yıl tecrübe ile İzmir genelinde uzman emlak danışmanlığı.','mehmet@karagozemlak.com','(232) 123 45 67','https://linkedin.com/in/mehmetkaragoz',1,1,'2026-01-24 07:01:19','2026-01-24 07:01:19'),
(2,'Ayşe Demir','İç Mimar','assets/img/testimonials/2.jpg','Modern ve işlevsel yaşam alanları tasarlayan iç mimar.','ayse@karagozemlak.com','(232) 123 45 68','https://linkedin.com/in/aysedemir',1,2,'2026-01-24 07:01:19','2026-01-24 07:01:19'),
(3,'Can Yılmaz','Proje Danışmanı','assets/img/testimonials/3.jpg','Büyük ölçekli tadilat ve proje yönetimi tecrübesi.','can@karagozemlak.com','(232) 123 45 69','https://linkedin.com/in/canyilmaz',1,3,'2026-01-24 07:01:19','2026-01-24 07:01:19');
/*!40000 ALTER TABLE `team_members` ENABLE KEYS */;
UNLOCK TABLES;
commit;

--
-- Table structure for table `testimonials_blog`
--

DROP TABLE IF EXISTS `testimonials_blog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials_blog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_blog` (`blog_id`),
  KEY `idx_active` (`is_active`),
  CONSTRAINT `testimonials_blog_ibfk_1` FOREIGN KEY (`blog_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials_blog`
--

LOCK TABLES `testimonials_blog` WRITE;
/*!40000 ALTER TABLE `testimonials_blog` DISABLE KEYS */;
set autocommit=0;
INSERT INTO `testimonials_blog` VALUES
(1,1,'Ahmet Yılmaz','ahmet@example.com','Karşıyaka','assets/img/testimonials/1.jpg','Bu yazı çok faydalı oldu.',1,'2026-01-24 07:01:19'),
(2,1,'Ayşe Kaya','ayse@example.com','Alsancak','assets/img/testimonials/2.jpg','Detaylı açıklamalar için teşekkür ederim.',1,'2026-01-24 07:01:19');
/*!40000 ALTER TABLE `testimonials_blog` ENABLE KEYS */;
UNLOCK TABLES;
commit;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-03-11 13:04:46
