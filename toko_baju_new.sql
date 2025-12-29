-- MySQL dump 10.13  Distrib 9.5.0, for macos15.7 (arm64)
--
-- Host: localhost    Database: toko_baju_new
-- ------------------------------------------------------
-- Server version	9.5.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Alamat Utama',
  `recipient_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `detail` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `district` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,1,'Alamat Utama','Clement Hermawan','081234567890','Jl. Mawar No. 12, Jakarta Selatan','DKI Jakarta','Jakarta Selatan','Kebayoran Baru','12190',1,'2025-11-01 06:04:37','2025-11-01 06:04:37'),(2,1,'Alamat Baru',NULL,NULL,'Jl.Inviyaco',NULL,NULL,NULL,NULL,0,'2025-11-09 05:36:59','2025-11-09 05:36:59'),(3,5,'Alamat Baru',NULL,NULL,'JL.Ikan Hiu',NULL,NULL,NULL,NULL,0,'2025-11-15 09:22:57','2025-11-15 09:22:57'),(4,5,'Alamat Baru',NULL,NULL,'JL CAHAYA BERLIAN',NULL,NULL,NULL,NULL,0,'2025-11-15 13:17:24','2025-11-15 13:17:24'),(5,5,'Alamat Baru',NULL,NULL,'JL ASMARA CINTYAH',NULL,NULL,NULL,NULL,0,'2025-11-17 05:30:03','2025-11-17 05:30:03'),(6,6,'Alamat Baru',NULL,NULL,'JL Plaju',NULL,NULL,NULL,NULL,0,'2025-11-19 22:50:47','2025-11-19 22:50:47'),(7,7,'Alamat Baru',NULL,NULL,'anton',NULL,NULL,NULL,NULL,0,'2025-12-16 23:57:17','2025-12-16 23:57:17');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_11_01_055011_create_products_table',1),(5,'2025_11_01_055012_create_orders_table',1),(6,'2025_11_01_082555_add_payment_fields_to_orders_table',2),(7,'2025_11_01_082850_add_user_id_to_orders_table',3),(8,'2025_11_01_140311_create_addresses_table',4),(9,'2025_11_01_140411_add_alamat_id_to_orders_table',5),(10,'2025_11_01_143230_add_catatan_to_orders_table',6),(11,'2025_11_01_145759_add_tipe_pengiriman_to_orders_table',7),(12,'2025_11_02_045655_add_delivery_option_to_orders_table',8),(13,'2025_11_02_045924_add_payment_method_to_orders_table',9),(14,'2025_11_02_051525_add_invoice_and_shipping_to_orders_table',10),(15,'2025_11_02_052830_add_admin_fields_to_orders_table',11),(16,'2025_11_02_144109_create_order_groups_table',12),(17,'2025_11_02_151814_add_order_group_id_to_orders_table',13),(18,'2025_11_02_163536_make_product_id_nullable_in_orders_table',14),(19,'2025_11_03_020250_add_price_to_orders_table',15),(20,'2025_11_15_041540_add_tracking_number_to_orders_table',16),(21,'2025_12_18_064006_add_menunggu_harga_status_to_order_groups',17),(22,'2025_12_18_072233_change_bahan_to_string_in_orders_table',18),(23,'2025_12_18_073500_add_shipped_at_to_order_groups_table',19),(24,'2025_12_19_151435_add_shipped_at_to_order_groups_table',19),(25,'2025_12_22_082359_change_pickup_date_to_datetime_in_order_groups_table',20),(26,'2025_12_26_162506_add_estimated_shipping_date_to_orders_table',21);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_groups`
--

DROP TABLE IF EXISTS `order_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_groups` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu konfirmasi',
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ongkir` int DEFAULT NULL,
  `pickup_date` datetime DEFAULT NULL,
  `shipped_at` timestamp NULL DEFAULT NULL,
  `delivery_option` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_groups_user_id_foreign` (`user_id`),
  KEY `order_groups_alamat_id_foreign` (`alamat_id`),
  CONSTRAINT `order_groups_alamat_id_foreign` FOREIGN KEY (`alamat_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_groups_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_groups`
--

LOCK TABLES `order_groups` WRITE;
/*!40000 ALTER TABLE `order_groups` DISABLE KEYS */;
INSERT INTO `order_groups` VALUES (5,1,'selesai','transfer_bank','payments/cK7CryVuf4XsDPRKppSXtWOWV39770q1KhpAcsdp.jpg',50000,'2025-11-11 00:00:00',NULL,'ambil_toko',1,'2025-11-02 07:25:13','2025-11-02 08:07:57'),(6,1,'terkonfirmasi','cod',NULL,50000,'2025-11-16 00:00:00',NULL,'ambil_toko',1,'2025-11-02 08:38:12','2025-11-14 13:35:26'),(7,1,'ditolak','qris','payments/b2QvgeEeASEqAOeYegNgpvvoWzNHHdLcy4YlTT8b.jpg',NULL,NULL,NULL,'ambil_toko',1,'2025-11-10 07:21:12','2025-11-14 14:20:21'),(8,1,'selesai','transfer_bank','payments/i16KwVGc9T0zL7vBgnB16bL0oC4y3TU3fq4N8xZX.jpg',50000,'2025-11-16 00:00:00',NULL,'ekspedisi',1,'2025-11-14 13:26:24','2025-11-14 13:27:55'),(9,1,'selesai','transfer_bank','payments/E1PJj08feMSspb58uJKO2frrOKlpTGuuYdlribEc.jpg',50000,'2025-11-15 00:00:00',NULL,'ekspedisi',1,'2025-11-14 13:38:16','2025-11-14 13:45:51'),(10,1,'selesai','transfer_bank','payments/x10DvVvFV7WCp6B9RTZ5kVumhJk6a94RofU0jmvs.jpg',50000,'2025-11-15 00:00:00',NULL,'ekspedisi',1,'2025-11-14 13:51:09','2025-11-14 13:52:05'),(11,1,'selesai','transfer_bank','payments/hZRxgOnwlmN4DvKuS2X6bl62A02fOzZ7GDi9wsVt.jpg',50000,'2025-11-16 00:00:00',NULL,'ekspedisi',1,'2025-11-14 14:00:04','2025-11-14 14:14:36'),(12,1,'selesai','transfer_bank','payments/GDiapBumo41aCzU2j8HO3chSPbvBuNbdTVfYqC0S.jpg',50000,'2025-11-16 00:00:00',NULL,'ekspedisi',1,'2025-11-14 14:26:49','2025-11-14 14:28:02'),(13,1,'selesai','ewallet','payments/GhFt2L9NEyJr7NTQfXEgJuugaqgGVUIvmvj2BzKn.png',50000,'2025-11-16 00:00:00',NULL,'ekspedisi',1,'2025-11-14 20:06:17','2025-11-14 20:36:35'),(14,5,'selesai','ewallet','payments/JiQiy4R9Fp1JHRyLWj1AX3hxvCebGOjMAxQvIsQk.jpg',50000,'2025-11-16 00:00:00',NULL,'ekspedisi',3,'2025-11-15 09:23:24','2025-11-15 09:25:24'),(15,5,'ditolak','transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',3,'2025-11-15 11:25:29','2025-11-15 11:57:56'),(16,5,'dikirim','transfer_bank','payments/DwlUKENU6fTUvaZVSOUrLjJB9benqsnYRWzQv4IB.jpg',25000,'2025-11-24 00:00:00',NULL,'ekspedisi',3,'2025-11-15 11:46:38','2025-11-15 13:14:54'),(17,5,'selesai','transfer_bank','payments/g6752OJdYO6oTXKkymnjrHsRX2WqlD0sXDNuQwek.png',25000,'2025-11-24 00:00:00',NULL,'ambil_toko',3,'2025-11-15 12:16:03','2025-11-15 13:14:00'),(18,5,'menunggu konfirmasi','transfer_bank','payments/cBNTtn7FYVqnKHp3oAM67DjwpeCucGGbi1XMjFTw.jpg',NULL,NULL,NULL,'ekspedisi',4,'2025-11-15 13:19:07','2025-11-15 13:19:07'),(19,5,'menunggu konfirmasi','transfer_bank','payments/CDBs9o1LiGhDRi8Xsunxx5MIFpp6qlia7z1biy2T.jpg',NULL,NULL,NULL,'ekspedisi',4,'2025-11-15 13:19:12','2025-11-15 13:19:12'),(20,5,'menunggu konfirmasi','transfer_bank','payments/1LfOIfBsGDKnnjKa0mUj7F2mzQYljoBfX8cLP0nU.jpg',NULL,NULL,NULL,'ekspedisi',4,'2025-11-15 13:19:13','2025-11-15 13:19:13'),(21,5,'terkonfirmasi','transfer_bank','payments/KAkt8greanngykDYL2ncv3z9kPfn5wZJtGs9zHEb.jpg',NULL,NULL,NULL,'ekspedisi',3,'2025-11-16 23:48:54','2025-11-16 23:50:02'),(22,5,'selesai','transfer_bank','payments/PbLPh7bDkbx83QYJxjtOSUy5lsuqB5LPILsmMJc1.jpg',5000,'2025-11-25 00:00:00',NULL,'ekspedisi',3,'2025-11-16 23:53:04','2025-11-17 00:16:59'),(23,5,'selesai','transfer_bank','payments/aNOur6rYZjVoyZMe7LZN20iTfhsRG0EEjyISCnDs.jpg',NULL,'2025-11-21 00:00:00',NULL,'ambil_toko',3,'2025-11-17 00:11:03','2025-11-17 00:12:49'),(24,6,'selesai','transfer_bank','payments/MRRG1ZBTHriKJuaB1mkKb0KoEsi2etP7U18pVQWj.jpg',20000,'2025-11-25 00:00:00',NULL,'ekspedisi',6,'2025-11-19 22:51:28','2025-11-19 22:57:16'),(25,7,'terkonfirmasi','transfer_bank','payments/w0rPVzj8O36GbPHL6xvsvN9BNx0IXpER8cWNyQAR.png',NULL,NULL,NULL,'ekspedisi',7,'2025-12-16 23:57:46','2025-12-17 09:54:44'),(26,7,'terkonfirmasi','qris','payments/bbpv8qBGYjDvEdQJos2oJeA63qPjowF3vRqLgE8z.jpg',NULL,NULL,NULL,'ekspedisi',7,'2025-12-17 09:54:07','2025-12-17 09:54:47'),(27,7,'dikirim','qris','payments/4tDPp02YUJ4MaDjjoaOMjCW7hE3WKfzekccQbzTS.jpg',NULL,NULL,'2025-12-19 08:16:20','ekspedisi',7,'2025-12-17 10:10:38','2025-12-19 08:16:20'),(28,7,'menunggu konfirmasi','ewallet',NULL,NULL,NULL,NULL,'ekspedisi',7,'2025-12-17 20:17:11','2025-12-17 20:17:11'),(29,7,'siap bayar',NULL,NULL,NULL,'3200-12-21 00:00:00',NULL,'ambil_toko',7,'2025-12-18 00:03:57','2025-12-18 00:36:07'),(30,7,'siap bayar',NULL,NULL,0,'3232-12-20 00:00:00',NULL,'ambil_toko',7,'2025-12-18 00:24:11','2025-12-18 00:36:06'),(31,7,'dikirim','qris','payments/2ZWfEMFGmGWfkIY79KbvwflycDp6EhMBfVep0Zqg.jpg',100000,NULL,NULL,'ekspedisi',7,'2025-12-18 00:38:26','2025-12-19 08:12:53'),(32,7,'terkonfirmasi','ewallet','payments/vckcDu8CdKO0AJOf8fbXA8FUFdRUWLiJdygvpPHS.jpg',0,'1212-12-12 00:00:00',NULL,'ambil_toko',7,'2025-12-18 00:40:42','2025-12-18 00:41:44'),(33,7,'siap bayar',NULL,NULL,0,NULL,NULL,'ambil_toko',7,'2025-12-18 00:43:02','2025-12-18 00:43:14'),(34,7,'siap bayar',NULL,NULL,121212,'1212-12-12 00:00:00',NULL,'ekspedisi',7,'2025-12-18 00:44:07','2025-12-18 00:44:29'),(35,7,'dikirim','qris','payments/JAfB05ZGbOBKz95IAOEC8wSHSVPc5b5ZBnJJrzYc.png',90000,NULL,'2025-12-19 08:19:24','ekspedisi',7,'2025-12-19 08:18:13','2025-12-19 08:19:24'),(36,7,'dikirim','transfer_bank','payments/UaFjgCc49Qh0X6B9joAiECfp6HSvqL3mJlT0kOKM.png',121212,'1212-12-12 00:00:00','2025-12-19 15:26:05','ekspedisi',7,'2025-12-19 15:24:42','2025-12-19 15:26:05'),(37,7,'selesai','transfer_bank','payments/Czs2FqSu0X81vRdQfJkoFlHii0thZss7ttSh0K5R.png',0,NULL,NULL,'ambil_toko',7,'2025-12-20 17:05:30','2025-12-20 17:07:00'),(38,7,'siap bayar','offline',NULL,0,NULL,NULL,'ambil_toko',NULL,'2025-12-21 05:26:02','2025-12-21 05:43:11'),(39,7,'siap bayar',NULL,NULL,0,'2222-12-12 00:00:00',NULL,'ambil_toko',7,'2025-12-22 00:56:57','2025-12-22 00:57:26'),(40,7,'terkonfirmasi','offline',NULL,0,NULL,NULL,'ambil_toko',NULL,'2025-12-22 00:58:09','2025-12-22 00:58:09'),(41,7,'siap bayar',NULL,NULL,0,'1212-12-12 00:00:00',NULL,'ambil_toko',7,'2025-12-22 01:07:15','2025-12-22 01:07:35'),(42,7,'selesai','offline',NULL,0,'1212-12-12 00:00:00',NULL,'ambil_toko',NULL,'2025-12-22 01:08:05','2025-12-22 04:42:15'),(43,7,'terkonfirmasi','offline',NULL,0,'1212-12-12 00:00:00',NULL,'ambil_toko',NULL,'2025-12-22 01:10:28','2025-12-22 01:10:28'),(44,7,'siap bayar',NULL,NULL,0,'1212-12-12 00:00:00',NULL,'ambil_toko',7,'2025-12-22 01:13:39','2025-12-22 01:13:57'),(45,7,'selesai','offline',NULL,0,'1212-12-12 00:00:00',NULL,'ambil_toko',NULL,'2025-12-22 01:14:30','2025-12-22 04:42:07'),(46,7,'terkonfirmasi','offline',NULL,0,'1212-12-12 00:00:00',NULL,'ambil_toko',NULL,'2025-12-22 01:18:25','2025-12-22 01:18:25'),(47,7,'selesai','offline',NULL,0,'2025-12-31 14:30:00',NULL,'ambil_toko',NULL,'2025-12-22 01:21:33','2025-12-22 04:42:02'),(48,7,'selesai','transfer_bank','payments/TunvBISsUp3JxIQ9eH1affK82tiE9I9RTI16OBOD.png',121212,'2121-12-12 00:00:00','2025-12-22 04:45:52','ekspedisi',7,'2025-12-22 04:43:47','2025-12-22 04:46:02'),(49,7,'selesai','qris','payments/6a535Zu2EwUupVDs85kghhFpGsQBR3EYUubfzH8Y.png',2000,NULL,'2025-12-22 04:48:32','ekspedisi',7,'2025-12-22 04:47:15','2025-12-22 04:48:36'),(50,7,'siap bayar',NULL,NULL,121212,'1212-12-12 00:00:00',NULL,'ekspedisi',7,'2025-12-26 09:08:20','2025-12-26 09:10:02');
/*!40000 ALTER TABLE `order_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned DEFAULT NULL,
  `custom_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `warna` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bahan` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lebar_punggung` decimal(5,2) NOT NULL,
  `keliling_badan` decimal(5,2) NOT NULL,
  `panjang_pinggang` decimal(5,2) NOT NULL,
  `keliling_pinggang` decimal(5,2) NOT NULL,
  `keliling_pinggul` decimal(5,2) NOT NULL,
  `panjang_baju` decimal(5,2) NOT NULL,
  `panjang_tangan` decimal(5,2) NOT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `tipe_pengiriman` enum('ambil_toko','ekspedisi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ekspedisi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_proof` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_cost` decimal(10,2) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `invoice_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tracking_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_option` enum('ambil_toko','ekspedisi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ekspedisi',
  `estimated_shipping_date` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum dibayar',
  `ongkir` int DEFAULT NULL,
  `tanggal_ambil` date DEFAULT NULL,
  `total_harga` int DEFAULT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `order_group_id` bigint unsigned DEFAULT NULL,
  `alamat_id` bigint unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_product_id_foreign` (`product_id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_alamat_id_foreign` (`alamat_id`),
  KEY `orders_order_group_id_foreign` (`order_group_id`),
  CONSTRAINT `orders_alamat_id_foreign` FOREIGN KEY (`alamat_id`) REFERENCES `addresses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_order_group_id_foreign` FOREIGN KEY (`order_group_id`) REFERENCES `order_groups` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (6,2,NULL,400000.00,'merah','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'123','ekspedisi','2025-11-02 07:24:39','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,1,5,NULL),(7,1,NULL,350000.00,'ungu','Rayon',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'1234','ekspedisi','2025-11-02 07:24:58','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,1,5,NULL),(8,NULL,'uploads/custom/CaejswzXXyzO5osqGvEhawGVjsvXfJiVwbpLTTPS.jpg',1500000.00,'ungu','Hero',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'sesuai dengan foto ya','ekspedisi','2025-11-02 08:37:30','2025-11-02 18:07:47',NULL,NULL,'cod',NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,1,6,NULL),(9,2,NULL,400000.00,'ungu','Hero',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'Yang mantap ya','ekspedisi','2025-11-03 01:50:03','2025-12-18 00:30:10',NULL,NULL,'qris',NULL,NULL,NULL,NULL,'ambil_toko',NULL,'ditolak',NULL,NULL,NULL,1,7,NULL),(10,2,NULL,400000.00,'ungu','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'123123','ekspedisi','2025-11-14 13:24:56','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,1,8,NULL),(11,2,NULL,400000.00,'Biru','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'123123','ekspedisi','2025-11-14 13:38:02','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,1,9,NULL),(12,2,NULL,400000.00,'Biru','Hero',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'123123','ekspedisi','2025-11-14 13:50:55','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,1,10,NULL),(13,2,NULL,400000.00,'ungu','Rayon',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'123','ekspedisi','2025-11-14 13:59:52','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,1,11,NULL),(14,1,NULL,350000.00,'Biru','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,'123','ekspedisi','2025-11-14 14:26:41','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,1,12,NULL),(15,2,NULL,400000.00,'asdas','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,NULL,'ekspedisi','2025-11-14 20:04:44','2025-12-18 00:30:10',NULL,NULL,'ewallet',NULL,NULL,NULL,'123123','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,1,13,NULL),(16,2,NULL,400000.00,'merah','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,NULL,'ekspedisi','2025-11-14 20:07:33','2025-12-18 00:30:10',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'belum dibayar',NULL,NULL,NULL,1,NULL,NULL),(17,2,NULL,400000.00,'Pink','Rayon',5.00,5.00,5.00,5.00,5.00,5.00,5.00,NULL,'ekspedisi','2025-11-15 09:22:35','2025-12-18 00:30:10',NULL,NULL,'ewallet',NULL,NULL,NULL,'1125083592','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,5,14,NULL),(18,NULL,'uploads/custom/65gXJRXtfBScy1ifRm4gbVes3vjJtfJDgpWZH4LW.jpg',200000.00,'ungu','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,NULL,'ekspedisi','2025-11-15 09:29:07','2025-11-15 13:14:47',NULL,NULL,'transfer_bank',NULL,NULL,NULL,'231410040','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,5,16,NULL),(19,NULL,'uploads/custom/PdEgOGb8tUQXPiitp7Z5hui8jGiqKdBh7rnno2F9.jpg',NULL,'Cokelat','Satin Velvet',5.00,25.00,30.00,30.00,30.00,50.00,25.00,'Pakai payet','ekspedisi','2025-11-15 11:24:28','2025-11-15 11:57:56',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'ditolak',NULL,NULL,NULL,5,15,NULL),(20,2,NULL,400000.00,'Pink','Satin Velvet',5.00,25.00,15.00,10.00,30.00,50.00,25.00,NULL,'ekspedisi','2025-11-15 12:15:33','2025-12-18 00:30:10',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,5,17,NULL),(21,NULL,'uploads/custom/h1EnqBpTVBJyBtb67UZAxNm9E9bFx6x3zhYiHM1J.jpg',NULL,'Cokelat','Rayon',10.00,25.00,25.00,25.00,25.00,50.00,15.00,NULL,'ekspedisi','2025-11-15 13:17:01','2025-11-15 13:19:13',NULL,NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'menunggu konfirmasi',NULL,NULL,NULL,5,20,NULL),(22,NULL,'uploads/custom/3QIXXs3kjjGvEVDltKpiW0pfVAYpAfqqG5whwiex.jpg',90000.00,'Pink','Satin Velvet',10.00,10.00,10.00,10.00,10.00,10.00,10.00,NULL,'ekspedisi','2025-11-16 23:48:32','2025-12-17 09:45:51','JL.Ikan Hiu',NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,5,21,NULL),(23,NULL,'uploads/custom/erIQ2wXo9dnKaYWM2bfrjcMZ5oXYS3kNdNso1WQa.jpg',250000.00,'Pink','Satin Velvet',5.00,5.00,5.00,5.00,5.00,5.00,5.00,NULL,'ekspedisi','2025-11-16 23:52:44','2025-11-17 00:15:32','JL.Ikan Hiu',NULL,'transfer_bank',NULL,NULL,NULL,'1125083592','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,5,22,NULL),(24,3,NULL,550000.00,'Cokelat','Satin Velvet',10.00,10.00,10.00,10.00,10.00,10.00,10.00,NULL,'ekspedisi','2025-11-17 00:10:44','2025-12-18 00:30:10','JL.Ikan Hiu',NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,5,23,NULL),(25,NULL,'uploads/custom/3Gk56eFhEH3WFWv2uwGZwQFGvg0gz25RHQeyACsZ.jpg',NULL,'Ungu','Maxmara',10.00,10.00,10.00,10.00,10.00,10.00,10.00,NULL,'ekspedisi','2025-11-17 05:29:22','2025-11-17 05:29:22',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'belum dibayar',NULL,NULL,NULL,5,NULL,NULL),(26,NULL,'uploads/custom/mDhiPvWkQomB8Ib3lnMMiMEanS4o9elPW4uAZGfQ.jpg',NULL,'Navy','Satin Velvet',10.00,10.00,10.00,10.00,10.00,10.00,10.00,NULL,'ekspedisi','2025-11-17 22:57:14','2025-11-17 22:57:14',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'belum dibayar',NULL,NULL,NULL,5,NULL,NULL),(27,NULL,'uploads/custom/CAcQjYjuOyy0flTWgYDfxGcuxgLN3Ld8OK8TFVVp.jpg',250000.00,'Navy','Satin Velvet',10.00,10.00,10.00,10.00,10.00,10.00,10.00,'Pakai payet di bagian leher','ekspedisi','2025-11-19 22:50:26','2025-11-19 22:55:38','JL Plaju',NULL,'transfer_bank',NULL,NULL,NULL,'1125083592','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,6,24,NULL),(28,NULL,'uploads/custom/IBInmrwMUABTdATRc5nhvQnrxXVMfq8aJWLFUBD7.png',NULL,'12312','Satin Velvet',31.00,21.00,23.00,31.00,32.00,12.00,32.00,'asdasd','ekspedisi','2025-12-16 23:56:52','2025-12-17 09:54:44','anton',NULL,'transfer_bank',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,25,NULL),(29,5,NULL,330000.00,'merah','Rayon',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'gunakan bla bla bla','ekspedisi','2025-12-17 06:58:23','2025-12-18 00:30:10',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'belum dibayar',NULL,NULL,NULL,2,NULL,NULL),(30,2,NULL,80000.00,'merah','Rayon',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-17 09:44:59','2025-12-17 09:53:13',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'belum dibayar',NULL,NULL,NULL,2,NULL,NULL),(31,1,NULL,900000.00,'asda','Satin Velvet',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-17 09:47:50','2025-12-17 09:54:47','anton',NULL,'qris',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,26,NULL),(32,NULL,'uploads/custom/WYP9HcmP4dJLaneZgVCxQgy3khPJnuL67558JFve.jpg',900000.00,'asda','Satin Velvet',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-17 09:48:25','2025-12-17 09:54:47','anton',NULL,'qris',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,26,NULL),(33,5,NULL,90000.00,'asda','Satin Velvet',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-17 10:08:44','2025-12-19 08:17:02','anton',NULL,'qris',NULL,NULL,NULL,'iniresi','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,27,NULL),(34,NULL,'uploads/custom/UB1ISj6vflKSFXlcpUTDwUjTox6XoAuHrLyQTMkr.jpg',900000.00,'asda','Satin Velvet',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-17 10:09:24','2025-12-17 10:10:53','anton',NULL,'qris',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,27,NULL),(35,3,NULL,550000.00,'nads','Rayon',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-17 20:12:31','2025-12-18 00:30:10','anton',NULL,'ewallet',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'menunggu konfirmasi',NULL,NULL,NULL,7,28,NULL),(36,5,NULL,330000.00,'Vero nostrum omnis d','Satin Velvet',21.00,27.00,3.00,12.00,46.00,73.00,74.00,'Duis sint et praesen','ekspedisi','2025-12-17 20:16:37','2025-12-18 00:30:10','anton',NULL,'ewallet',NULL,NULL,NULL,NULL,'ekspedisi',NULL,'menunggu konfirmasi',NULL,NULL,NULL,7,28,NULL),(37,1,NULL,350000.00,'Et tempore non est','Satin Velvet',93.00,33.00,77.00,82.00,32.00,25.00,78.00,'Accusamus aperiam en','ekspedisi','2025-12-18 00:03:36','2025-12-18 00:36:07','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'siap bayar',NULL,NULL,NULL,7,29,NULL),(38,6,NULL,450000.00,'Maiores vel suscipit','Brokat',12.00,12.00,21.00,12.00,12.00,22.00,12.00,NULL,'ekspedisi','2025-12-18 00:24:01','2025-12-18 00:36:06','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'siap bayar',NULL,NULL,NULL,7,30,NULL),(39,6,NULL,450000.00,'asda','Satin Velvet',12.00,12.00,121.00,12.00,2.00,12.00,12.00,NULL,'ekspedisi','2025-12-18 00:37:59','2025-12-18 18:46:13','anton',NULL,NULL,NULL,NULL,NULL,'100000','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,31,NULL),(40,NULL,'uploads/custom/U6Y2fSGKuiRLtIGdL5xaE24bLORLmLZBleRjMqPQ.jpg',909090.00,'asda','Satin Silk',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-18 00:40:29','2025-12-18 00:41:44','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,32,NULL),(41,5,NULL,330000.00,'asda','Satin Roberto Cavalli',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-18 00:42:29','2025-12-18 00:43:02','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'menunggu harga',NULL,NULL,NULL,7,33,NULL),(42,NULL,'uploads/custom/LawOEWaqjK23gEllj1eI2vuAgeopiTEQFAt77ywY.jpg',700000.00,'12','Satin Roberto Cavalli',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-18 00:42:51','2025-12-18 00:43:14','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'menunggu harga',NULL,NULL,NULL,7,33,NULL),(43,5,NULL,330000.00,'asd','Satin Roberto Cavalli',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-18 00:43:32','2025-12-18 00:44:29','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'siap bayar',NULL,NULL,NULL,7,34,NULL),(44,NULL,'uploads/custom/oCoKdXmq9401PAZvhpTtMm1kb7PX9pHDJpSJ9aAZ.jpg',121212.00,'asda','Satin Roberto Cavalli',12.00,12.00,12.00,21.00,12.00,21.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-18 00:43:59','2025-12-18 00:44:29','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'siap bayar',NULL,NULL,NULL,7,34,NULL),(45,5,NULL,330000.00,'asda','Satin Roberto Cavalli',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-19 08:18:07','2025-12-19 08:19:22','anton',NULL,NULL,NULL,NULL,NULL,'218982','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,35,NULL),(46,6,NULL,450000.00,'1','Satin Roberto Cavalli',12.00,12.00,12.00,12.00,12.00,12.00,12.00,NULL,'ekspedisi','2025-12-19 15:23:58','2025-12-19 15:25:56','anton',NULL,NULL,NULL,NULL,NULL,'29776','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,36,NULL),(47,1,NULL,350000.00,'asda','Satin Silk',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'asdasdasda','ekspedisi','2025-12-20 17:03:29','2025-12-20 17:03:29',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'belum dibayar',NULL,NULL,NULL,7,NULL,NULL),(48,NULL,'uploads/custom/0lclnoDw8ljf3McZYzX4JFRGPIFAbbgkLWrWNraI.png',90000.00,'asda','Satin Silk',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-20 17:05:20','2025-12-20 17:06:48','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,37,NULL),(49,NULL,'offline-designs/Nnljj82XYhTwjMZOc9Y4dcdQbUTGZUCnuHkC9QSE.png',0.00,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'🏠 CUSTOM OFFLINE\n\nNama: asdasd\nPhone: 0123812\nEmail: sdasd@dsad.com\nWaktu Kunjungan: 3322-02-13T12:32\n\nCatatan Tambahan:\n123123','ekspedisi','2025-12-21 05:26:02','2025-12-21 05:43:11',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'menunggu harga',NULL,NULL,NULL,7,38,NULL),(50,NULL,'uploads/custom/6DaYZKW3GCILjsiR4KrfF2BUNmjzi7ZUg7hQleeZ.png',23444.00,'asda','Satin Velvet',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-22 00:56:41','2025-12-22 00:57:26','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'menunggu harga',NULL,NULL,NULL,7,39,NULL),(51,NULL,'offline-designs/hSxHOA7jU3tY6kCmjVpLT950fnRYBpuq19bOWNPI.png',232323.00,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'🏠 CUSTOM OFFLINE\n\nNama: asdasd\nPhone: 0123812\nEmail: irfan@irfan.com\nWaktu Kunjungan: 1212-12-12T12:12\n\nCatatan Tambahan:\nsdasdasdas','ekspedisi','2025-12-22 00:58:09','2025-12-22 00:58:43',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,40,NULL),(52,NULL,'uploads/custom/wsrtmWuYwdwNlP5xRlDgFIPls1Y242IiDP48dTDz.png',121212.00,'12','Satin Silk',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-22 01:06:58','2025-12-22 01:07:35','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'menunggu harga',NULL,NULL,NULL,7,41,NULL),(53,NULL,'offline-designs/5Wz2R3eUuLQeeJ0rT9LUgYRn9wSgMy5zOU66OtLW.png',900000.00,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'🏠 CUSTOM OFFLINE\n\nNama: asdasd\nPhone: 0123812\nEmail: admin@mail.com\nWaktu Kunjungan: 1212-12-12T12:12\n\nCatatan Tambahan:\n-','ekspedisi','2025-12-22 01:08:05','2025-12-22 01:09:04',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,42,NULL),(54,NULL,'offline-designs/rzwHAVKOaoe4wczr3QBMyZehXzIHpr63Mef1K2wV.png',NULL,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'🏠 CUSTOM OFFLINE\n\nNama: asdasd\nPhone: 0123812\nEmail: admin@mail.com\nWaktu Kunjungan: 1212-12-12T10:00\n\nCatatan Tambahan:\nasdasdas','ekspedisi','2025-12-22 01:10:28','2025-12-22 01:10:28',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,43,NULL),(55,NULL,'uploads/custom/RXQdh7RHGH7DIDo6PKzqB4oNnZfIrbpakeeh97VW.png',121212.00,'asda','Maxmara',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-22 01:13:27','2025-12-22 01:13:57','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'menunggu harga',NULL,NULL,NULL,7,44,NULL),(56,NULL,'offline-designs/mqSpmNQteLw0AonzI4thNSQFwhlwcoQgZbbjaKR4.png',900000.00,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'🏠 CUSTOM OFFLINE\n\nNama: asdasd\nPhone: 0123812\nEmail: irfan@irfan.com\nWaktu Kunjungan: Wednesday, 12 December 1212 - 10:00\n\nCatatan Tambahan:\n-','ekspedisi','2025-12-22 01:14:30','2025-12-22 01:14:54',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,45,NULL),(57,NULL,'offline-designs/X6Z07c4dOwKBVFZW99anW8OmiZ2DTR9OyTByEsXr.png',NULL,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'🏠 CUSTOM OFFLINE\n\nNama: sdqwdasd\nPhone: 0123812\nEmail: admin@mail.com\nWaktu Kunjungan: Wednesday, 12 December 1212 - 10:00\n\nCatatan Tambahan:\n-','ekspedisi','2025-12-22 01:18:25','2025-12-22 01:18:25',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,46,NULL),(58,NULL,'offline-designs/prapqncWNr9UlPKcW4CsBzksDgt85uyG9MiJnhfa.png',NULL,NULL,NULL,0.00,0.00,0.00,0.00,0.00,0.00,0.00,'🏠 CUSTOM OFFLINE\n\nNama: sdqwdasd\nPhone: 0123812\nEmail: admin@mail.com\nWaktu Kunjungan: Wednesday, 31 December 2025 - 10:00\n\nCatatan Tambahan:\n-','ekspedisi','2025-12-22 01:21:33','2025-12-22 01:21:33',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'ambil_toko',NULL,'terkonfirmasi',NULL,NULL,NULL,7,47,NULL),(59,NULL,'uploads/custom/IIbMFPoFTHfvt0WiCGDSPxvb9kJPmhcY6RaUgTtE.png',121212.00,'wq','Satin Silk',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-22 04:43:32','2025-12-22 04:45:44','anton',NULL,NULL,NULL,NULL,NULL,'123123','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,48,NULL),(60,NULL,'uploads/custom/eerH2D0JQqYNoqMl5jCrkYFyEIRyjLnU5nAsExY8.png',10000.00,'e','Satin Velvet',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-22 04:47:08','2025-12-22 04:48:30','anton',NULL,NULL,NULL,NULL,NULL,'121212','ekspedisi',NULL,'terkonfirmasi',NULL,NULL,NULL,7,49,NULL),(61,NULL,'uploads/custom/jqUGVz5Mv4EOTRl8Y86oTVPNkWnoLHwJ4H1aek71.png',12121.00,'asd','Satin Silk',12.00,12.00,12.00,12.00,12.00,12.00,12.00,'🌐 Custom secara Online','ekspedisi','2025-12-26 09:08:12','2025-12-26 09:10:02','anton',NULL,NULL,NULL,NULL,NULL,NULL,'ekspedisi',NULL,'siap bayar',NULL,NULL,NULL,7,50,NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Kebaya Modern Pearl Elegence','products/rNXikeMUWPdt4UsTXz3xoxoLUIQwox82bOfMXFmg.jpg',350000.00,'Kebaya satin premium dengan detail payet dan mutiara pada bagian dada, lengan, dan sisi rok. Desain high-neck dan lengan panjang memberikan kesan elegan, cocok untuk wisuda, lamaran, dan acara formal lainnya.',NULL,'2025-11-17 21:42:01'),(2,'Kebaya Brokat Mermaid','products/kAUoLHAOscmIdoyMKzwyb8EfZkU8jpTBkSPkNqQN.jpg',400000.00,'Kebaya dengan detail bordir penuh dan aksen payet halus pada bagian dada dan lengan. Dipadukan dengan rok model mermaid yang memberikan siluet anggun dan menawan. Cocok untuk wisuda, lamaran, atau acara formal lainnya.',NULL,'2025-11-17 21:48:16'),(3,'Kebaya Brokat Payet Premium','products/YByXBct5nb5v9lib59SvpETJvztTsONAluWjar9l.jpg',550000.00,'Kebaya brokat dengan payet penuh pada bagian dada, lengan, dan badan. Dipadukan dengan kain bermotif songket yang memberikan kesan formal dan elegan. Cocok untuk kondangan, wisuda, lamaran, atau acara resmi.','2025-11-17 00:01:43','2025-11-17 21:47:32'),(4,'Kebaya Brokat Layer Premium','products/qrfqDA98jEswnF4f1f3LONEjReudb19dXsKWRdbe.jpg',380000.00,'Kebaya brokat dengan detail payet halus dan potongan layer di bagian samping yang memberi kesan anggun. Dilengkapi lengan balon dan kerah tinggi untuk tampilan modern dan rapi. Cocok untuk wisuda, lamaran, atau acara formal.','2025-11-17 21:50:10','2025-11-17 21:50:10'),(5,'Kebaya Tile Layer Asimetris','products/CbkYtb0GfxRbMl5JAAdTP1ESNKhw0ty4beY7xvW7.jpg',330000.00,'Kebaya satin dengan detail tile payet asimetris di bagian depan. Desain simple namun elegan dengan kerah tinggi dan lengan panjang, cocok untuk wisuda, lamaran, atau acara formal.','2025-11-17 21:52:10','2025-11-17 21:52:10'),(6,'Kebaya Modern  Aura Lavender','products/9GOF6l9h0zK2jrPU6i1ZizXiMniOsgQU9mZ39ItE.jpg',450000.00,'Kebaya modern satin lavender dengan detail payet mutiara yang elegan. Nyaman dipakai dan cocok untuk acara formal maupun semi-forma.','2025-11-17 21:57:15','2025-11-17 21:57:15');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('2oDuFXOHT9wKrtvDXuuuPQfHD6T3e2jvWbXSEEPV',2,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:146.0) Gecko/20100101 Firefox/146.0','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVko3dk5DSHVlNjM0WGZaeG12N1BVWmFlWHM0YlZycjV0d3lscWE2ZyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluL29yZGVycy9wYXltZW50cyI7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM3OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYWRtaW4vZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjE1OiJhZG1pbi5kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=',1766888162),('uoGfHJnwNIfApzQdC1pr4cHKKvwj518ZYABbgpM1',NULL,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:146.0) Gecko/20100101 Firefox/146.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM0E2c3BDdnB3Wjl2MU15SnB4OUF2Q0huMzhFZU1xaVczMUcyMUhsVCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyOToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3Blc2FuYW4iO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2xvZ2luIjtzOjU6InJvdXRlIjtzOjU6ImxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1766888161);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Test User','test@example.com','2025-10-31 22:08:55','$2y$12$05wBx6kIr6v0l9YH/sXuWe2BMrICRrytK.o85rvVClH3ZE91CY0Aa','user','OKLRPIF59YzrTat5K1sHcQPBb3s304k5eqlwlg2hjQWQiyIar1vyVDivV4S4','2025-10-31 22:08:56','2025-10-31 22:08:56'),(2,'Admin Utama','admin@kebayamodern.com',NULL,'$2y$12$8aB8j/UGE4T/ht4UJ74/8eABRho58Araz5Uvq7D3dxRGSga9yn81S','admin','SaFiyRv4kZF9SZKtEaGUJbnXTDtsHmrL0OMfXedFcWxyfl835cfKHdUjr1MK','2025-10-31 22:09:31','2025-12-16 20:43:26'),(4,'clement','clementhermawan2021@gmail.com',NULL,'$2y$12$0D2UlYIVtQLg31HV/2y7lehWbU.XQXonW4TmGq0Q8H9wfq64TIci2','user',NULL,'2025-11-03 02:42:45','2025-11-03 02:42:45'),(5,'Hilda Atina','hildaatina9@gmail.com',NULL,'$2y$12$/Mc0ySRBQLjvSykzGhlWY.tZnAnU8cfvqKQB4datqIwjHX5dU.XzK','user',NULL,'2025-11-15 09:22:09','2025-11-15 09:22:09'),(6,'hilda imut','hildaimut8@gmail.com',NULL,'$2y$12$6iCnYGra8dCNfJ/6O2v8iudIrS1ehCKnpjNhlVmAfwQmh.WbfPWAy','user',NULL,'2025-11-19 22:42:28','2025-11-19 22:42:28'),(7,'irfan','irfan@irfan.com',NULL,'$2y$12$yBWQzvuXbUEhihfyZrx.Qu.bxS2hZFi5vBAmRbJEvbkzgGzbGrTOe','user','fucYaAr0hhwhmwyjrO5j9y8kNj8nqvAy5SOmfGVZRLE16ChYZcJo88lPTS7q','2025-12-16 23:54:52','2025-12-16 23:54:52');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-28  9:44:44
