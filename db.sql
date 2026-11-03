/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.7.2-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: salimapps
-- ------------------------------------------------------
-- Server version	10.6.23-MariaDB-log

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
-- Table structure for table `sws_activity_logs`
--

DROP TABLE IF EXISTS `sws_activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_activity_logs` (
  `log_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `module` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`log_id`),
  KEY `sws_activity_logs_user_id_index` (`user_id`),
  KEY `sws_activity_logs_username_index` (`username`),
  KEY `sws_activity_logs_action_index` (`action`),
  KEY `sws_activity_logs_module_index` (`module`)
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_activity_logs`
--

LOCK TABLES `sws_activity_logs` WRITE;
/*!40000 ALTER TABLE `sws_activity_logs` DISABLE KEYS */;
INSERT INTO `sws_activity_logs` VALUES
(1,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":81}','127.0.0.1','Symfony','2026-11-02 22:13:07','2026-11-02 22:13:07'),
(2,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":53}','127.0.0.1','Symfony','2026-11-02 22:13:08','2026-11-02 22:13:08'),
(3,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 53',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:08','2026-11-02 22:13:08'),
(4,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:08','2026-11-02 22:13:08'),
(5,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:09','2026-11-02 22:13:09'),
(6,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":83}','127.0.0.1','Symfony','2026-11-02 22:13:10','2026-11-02 22:13:10'),
(7,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":54}','127.0.0.1','Symfony','2026-11-02 22:13:10','2026-11-02 22:13:10'),
(8,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 18 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:10','2026-11-02 22:13:10'),
(9,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 18',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:10','2026-11-02 22:13:10'),
(10,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:11','2026-11-02 22:13:11'),
(11,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:46','2026-11-02 22:13:46'),
(12,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":84}','127.0.0.1','Symfony','2026-11-02 22:13:46','2026-11-02 22:13:46'),
(13,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":55}','127.0.0.1','Symfony','2026-11-02 22:13:47','2026-11-02 22:13:47'),
(14,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 55',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:47','2026-11-02 22:13:47'),
(15,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:47','2026-11-02 22:13:47'),
(16,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:48','2026-11-02 22:13:48'),
(17,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:48','2026-11-02 22:13:48'),
(18,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:48','2026-11-02 22:13:48'),
(19,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:49','2026-11-02 22:13:49'),
(20,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":86}','127.0.0.1','Symfony','2026-11-02 22:13:49','2026-11-02 22:13:49'),
(21,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":56}','127.0.0.1','Symfony','2026-11-02 22:13:49','2026-11-02 22:13:49'),
(22,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 20 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:50','2026-11-02 22:13:50'),
(23,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 20',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:50','2026-11-02 22:13:50'),
(24,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:51','2026-11-02 22:13:51'),
(25,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:51','2026-11-02 22:13:51'),
(26,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:13:51','2026-11-02 22:13:51'),
(27,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:43','2026-11-02 22:14:43'),
(28,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":87}','127.0.0.1','Symfony','2026-11-02 22:14:43','2026-11-02 22:14:43'),
(29,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":57}','127.0.0.1','Symfony','2026-11-02 22:14:43','2026-11-02 22:14:43'),
(30,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 57',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:43','2026-11-02 22:14:43'),
(31,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:43','2026-11-02 22:14:43'),
(32,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:44','2026-11-02 22:14:44'),
(33,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:44','2026-11-02 22:14:44'),
(34,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:44','2026-11-02 22:14:44'),
(35,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:46','2026-11-02 22:14:46'),
(36,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":89}','127.0.0.1','Symfony','2026-11-02 22:14:46','2026-11-02 22:14:46'),
(37,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":58}','127.0.0.1','Symfony','2026-11-02 22:14:46','2026-11-02 22:14:46'),
(38,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 22 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:47','2026-11-02 22:14:47'),
(39,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 22',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:47','2026-11-02 22:14:47'),
(40,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:47','2026-11-02 22:14:47'),
(41,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:48','2026-11-02 22:14:48'),
(42,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:48','2026-11-02 22:14:48'),
(43,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 22:14:48','2026-11-02 22:14:48'),
(45,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:47','2026-11-02 23:18:47'),
(46,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":90}','127.0.0.1','Symfony','2026-11-02 23:18:48','2026-11-02 23:18:48'),
(47,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":59}','127.0.0.1','Symfony','2026-11-02 23:18:48','2026-11-02 23:18:48'),
(48,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 59',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:48','2026-11-02 23:18:48'),
(49,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:48','2026-11-02 23:18:48'),
(50,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:49','2026-11-02 23:18:49'),
(51,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:49','2026-11-02 23:18:49'),
(52,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:49','2026-11-02 23:18:49'),
(53,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:51','2026-11-02 23:18:51'),
(54,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":92}','127.0.0.1','Symfony','2026-11-02 23:18:51','2026-11-02 23:18:51'),
(55,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":60}','127.0.0.1','Symfony','2026-11-02 23:18:52','2026-11-02 23:18:52'),
(56,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 24 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:53','2026-11-02 23:18:53'),
(57,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 24',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:53','2026-11-02 23:18:53'),
(58,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:53','2026-11-02 23:18:53'),
(59,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:54','2026-11-02 23:18:54'),
(60,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:54','2026-11-02 23:18:54'),
(61,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:18:55','2026-11-02 23:18:55'),
(62,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:26','2026-11-02 23:19:26'),
(63,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":93}','127.0.0.1','Symfony','2026-11-02 23:19:26','2026-11-02 23:19:26'),
(64,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":61}','127.0.0.1','Symfony','2026-11-02 23:19:26','2026-11-02 23:19:26'),
(65,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 61',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:26','2026-11-02 23:19:26'),
(66,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:26','2026-11-02 23:19:26'),
(67,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:27','2026-11-02 23:19:27'),
(68,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:27','2026-11-02 23:19:27'),
(69,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:27','2026-11-02 23:19:27'),
(70,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:29','2026-11-02 23:19:29'),
(71,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":95}','127.0.0.1','Symfony','2026-11-02 23:19:29','2026-11-02 23:19:29'),
(72,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":62}','127.0.0.1','Symfony','2026-11-02 23:19:30','2026-11-02 23:19:30'),
(73,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 26 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:30','2026-11-02 23:19:30'),
(74,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 26',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:30','2026-11-02 23:19:30'),
(75,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:31','2026-11-02 23:19:31'),
(76,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:31','2026-11-02 23:19:31'),
(77,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:31','2026-11-02 23:19:31'),
(78,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:19:32','2026-11-02 23:19:32'),
(80,1,'salimwaresolution@gmail.com','delete','page','Menghapus permanen halaman ID: 96',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-02 23:47:09','2026-11-02 23:47:09'),
(81,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:36','2026-11-02 23:48:36'),
(82,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":97}','127.0.0.1','Symfony','2026-11-02 23:48:37','2026-11-02 23:48:37'),
(83,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":63}','127.0.0.1','Symfony','2026-11-02 23:48:37','2026-11-02 23:48:37'),
(84,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 63',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:37','2026-11-02 23:48:37'),
(85,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:37','2026-11-02 23:48:37'),
(86,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:38','2026-11-02 23:48:38'),
(87,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:38','2026-11-02 23:48:38'),
(88,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:38','2026-11-02 23:48:38'),
(89,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:39','2026-11-02 23:48:39'),
(90,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":99}','127.0.0.1','Symfony','2026-11-02 23:48:40','2026-11-02 23:48:40'),
(91,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":64}','127.0.0.1','Symfony','2026-11-02 23:48:40','2026-11-02 23:48:40'),
(92,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 28 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:40','2026-11-02 23:48:40'),
(93,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 28',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:40','2026-11-02 23:48:40'),
(94,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:41','2026-11-02 23:48:41'),
(95,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:41','2026-11-02 23:48:41'),
(96,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:41','2026-11-02 23:48:41'),
(97,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:42','2026-11-02 23:48:42'),
(99,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (15) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-02 23:48:43','2026-11-02 23:48:43'),
(100,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:53','2026-11-03 00:54:53'),
(101,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":100}','127.0.0.1','Symfony','2026-11-03 00:54:54','2026-11-03 00:54:54'),
(102,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":65}','127.0.0.1','Symfony','2026-11-03 00:54:54','2026-11-03 00:54:54'),
(103,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 65',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:54','2026-11-03 00:54:54'),
(104,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:54','2026-11-03 00:54:54'),
(105,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:55','2026-11-03 00:54:55'),
(106,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:55','2026-11-03 00:54:55'),
(107,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:55','2026-11-03 00:54:55'),
(108,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:57','2026-11-03 00:54:57'),
(109,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":102}','127.0.0.1','Symfony','2026-11-03 00:54:57','2026-11-03 00:54:57'),
(110,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":66}','127.0.0.1','Symfony','2026-11-03 00:54:57','2026-11-03 00:54:57'),
(111,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 31 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:58','2026-11-03 00:54:58'),
(112,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 31',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:58','2026-11-03 00:54:58'),
(113,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:58','2026-11-03 00:54:58'),
(114,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:58','2026-11-03 00:54:58'),
(115,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:58','2026-11-03 00:54:58'),
(116,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:54:59','2026-11-03 00:54:59'),
(118,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 00:55:01','2026-11-03 00:55:01'),
(119,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:29','2026-11-03 01:29:29'),
(120,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":103}','127.0.0.1','Symfony','2026-11-03 01:29:29','2026-11-03 01:29:29'),
(121,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":67}','127.0.0.1','Symfony','2026-11-03 01:29:29','2026-11-03 01:29:29'),
(122,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 67',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:29','2026-11-03 01:29:29'),
(123,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:30','2026-11-03 01:29:30'),
(124,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:30','2026-11-03 01:29:30'),
(125,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:30','2026-11-03 01:29:30'),
(126,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:30','2026-11-03 01:29:30'),
(127,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:32','2026-11-03 01:29:32'),
(128,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":105}','127.0.0.1','Symfony','2026-11-03 01:29:32','2026-11-03 01:29:32'),
(129,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":68}','127.0.0.1','Symfony','2026-11-03 01:29:32','2026-11-03 01:29:32'),
(130,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 34 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:33','2026-11-03 01:29:33'),
(131,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 34',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:33','2026-11-03 01:29:33'),
(132,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:34','2026-11-03 01:29:34'),
(133,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:34','2026-11-03 01:29:34'),
(134,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:34','2026-11-03 01:29:34'),
(135,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:34','2026-11-03 01:29:34'),
(137,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:29:35','2026-11-03 01:29:35'),
(138,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:53','2026-11-03 01:39:53'),
(139,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":106}','127.0.0.1','Symfony','2026-11-03 01:39:53','2026-11-03 01:39:53'),
(140,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":69}','127.0.0.1','Symfony','2026-11-03 01:39:53','2026-11-03 01:39:53'),
(141,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 69',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:53','2026-11-03 01:39:53'),
(142,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:53','2026-11-03 01:39:53'),
(143,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:54','2026-11-03 01:39:54'),
(144,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:54','2026-11-03 01:39:54'),
(145,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:54','2026-11-03 01:39:54'),
(146,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:56','2026-11-03 01:39:56'),
(147,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":108}','127.0.0.1','Symfony','2026-11-03 01:39:56','2026-11-03 01:39:56'),
(148,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":70}','127.0.0.1','Symfony','2026-11-03 01:39:57','2026-11-03 01:39:57'),
(149,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 37 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:57','2026-11-03 01:39:57'),
(150,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 37',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:57','2026-11-03 01:39:57'),
(151,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:58','2026-11-03 01:39:58'),
(152,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:58','2026-11-03 01:39:58'),
(153,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:58','2026-11-03 01:39:58'),
(154,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:39:59','2026-11-03 01:39:59'),
(156,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 01:40:00','2026-11-03 01:40:00'),
(157,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:38','2026-11-03 02:18:38'),
(158,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":109}','127.0.0.1','Symfony','2026-11-03 02:18:38','2026-11-03 02:18:38'),
(159,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":71}','127.0.0.1','Symfony','2026-11-03 02:18:38','2026-11-03 02:18:38'),
(160,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 71',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:38','2026-11-03 02:18:38'),
(161,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:39','2026-11-03 02:18:39'),
(162,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:40','2026-11-03 02:18:40'),
(163,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:40','2026-11-03 02:18:40'),
(164,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:40','2026-11-03 02:18:40'),
(165,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:42','2026-11-03 02:18:42'),
(166,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":111}','127.0.0.1','Symfony','2026-11-03 02:18:44','2026-11-03 02:18:44'),
(167,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":72}','127.0.0.1','Symfony','2026-11-03 02:18:44','2026-11-03 02:18:44'),
(168,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 40 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:45','2026-11-03 02:18:45'),
(169,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 40',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:45','2026-11-03 02:18:45'),
(170,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:45','2026-11-03 02:18:45'),
(171,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:45','2026-11-03 02:18:45'),
(172,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:45','2026-11-03 02:18:45'),
(173,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:46','2026-11-03 02:18:46'),
(175,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:18:47','2026-11-03 02:18:47'),
(176,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 02:23:50','2026-11-03 02:23:50');
/*!40000 ALTER TABLE `sws_activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_configs`
--

DROP TABLE IF EXISTS `sws_configs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_configs` (
  `code` varchar(191) NOT NULL,
  `key` varchar(191) NOT NULL,
  `value` text DEFAULT NULL,
  `serialized` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `sws_configs_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_configs`
--

LOCK TABLES `sws_configs` WRITE;
/*!40000 ALTER TABLE `sws_configs` DISABLE KEYS */;
INSERT INTO `sws_configs` VALUES
('config','config_address','Jakarta, Indonesia',0,'2026-11-02 00:53:49','2026-11-02 00:53:49'),
('config','config_announcement_bg','#ee4b1c',0,'2026-11-02 19:06:46','2026-11-02 20:17:52'),
('config','config_announcement_color','#ffffff',0,'2026-11-02 19:06:46','2026-11-02 19:06:46'),
('config','config_announcement_link','/contact',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_announcement_link_text','Klaim Sekarang',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_announcement_status','1',0,'2026-11-02 18:58:11','2026-11-02 20:17:52'),
('config','config_announcement_text','Diskon Spesial 50% Khusus Hari Ini',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_company','SalimApps Priority 3 Corp',0,'2026-11-02 00:53:49','2026-11-03 02:18:46'),
('config','config_cookie_consent_btn','Saya Setuju',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_cookie_consent_policy_text','Kebijakan Privasi',0,'2026-11-02 19:06:46','2026-11-02 19:06:46'),
('config','config_cookie_consent_policy_url','',0,'2026-11-02 19:06:46','2026-11-02 19:06:46'),
('config','config_cookie_consent_status','1',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_cookie_consent_text','Situs ini menggunakan cookie untuk pengalaman optimal.',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_custom_body','',0,'2026-11-02 22:14:48','2026-11-03 02:18:46'),
('config','config_custom_head','',0,'2026-11-02 22:14:48','2026-11-03 02:18:46'),
('config','config_description','Platform Aplikasi SalimApps',0,'2026-11-02 00:53:49','2026-11-02 00:53:49'),
('config','config_email','admin@salimapps.com',0,'2026-11-02 00:53:49','2026-11-02 00:53:49'),
('config','config_email_address','',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_email_encryption','',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_email_engine','smpt',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_email_host','',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_email_password','',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_email_port','',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_email_sender','',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_email_username','',0,'2026-11-02 01:30:39','2026-11-02 01:30:39'),
('config','config_favicon','',0,'2026-11-02 01:26:36','2026-11-02 02:08:36'),
('config','config_ga_id','',0,'2026-11-02 22:14:48','2026-11-03 02:18:46'),
('config','config_image','',0,'2026-11-02 01:26:36','2026-11-02 02:08:36'),
('config','config_phone','',0,'2026-11-02 00:53:49','2026-11-02 01:26:36'),
('config','config_turnstile_secret_key','secret_valid_key',0,'2026-11-02 19:29:57','2026-11-03 02:18:45'),
('config','config_turnstile_site_key','0x4AAAAAAtestkey123',0,'2026-11-02 19:29:57','2026-11-02 19:29:57'),
('config','config_turnstile_status','0',0,'2026-11-02 19:29:57','2026-11-03 02:18:45'),
('config','config_whatsapp_description','Halo pengunjung!',0,'2026-11-02 00:54:39','2026-11-03 02:18:39'),
('config','config_whatsapp_message','Tanya produk',0,'2026-11-02 00:54:39','2026-11-03 02:18:39'),
('config','config_whatsapp_phone','628999888777',0,'2026-11-02 00:54:39','2026-11-03 02:18:39'),
('config','config_whatsapp_position','right',0,'2026-11-02 00:54:39','2026-11-02 00:54:39'),
('config','config_whatsapp_status','1',0,'2026-11-02 00:42:46','2026-11-03 02:23:50'),
('config','config_whatsapp_title','Support Bot',0,'2026-11-02 00:54:39','2026-11-03 02:18:39'),
('design','design_client','1',0,'2025-03-26 23:52:44','2025-03-26 23:52:44'),
('design','design_footer','[{\"page_id\":\"4\"},{\"page_id\":\"4\"},{\"page_id\":\"4\"}]',1,'2025-03-26 23:52:44','2026-11-02 21:49:48'),
('design','design_interval','5000',0,'2025-03-26 23:52:44','2025-03-26 23:52:44'),
('design','design_menu','[{\"text\":\"Home\",\"href\":\"/\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Tentang Kami\",\"href\":\"/page/tentang-kami\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Layanan\",\"href\":\"/#services\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Portofolio\",\"href\":\"#\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Mitra\",\"href\":\"#\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Artikel\",\"href\":\"#\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Kontak\",\"href\":\"/contact\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"}]',0,'2025-03-26 23:52:44','2026-11-02 21:34:56'),
('design','design_share','0',0,'2025-03-26 23:52:44','2026-11-02 21:49:48'),
('design','design_slider','[{\"image\":\"uploads\\/images\\/default\\/sliders\\/hero-carousel-1.jpg\",\"title\":\"Bangun Aplikasi Website, Desktop dan Mobile\",\"description\":\"Butuh aplikasi untuk kebutuhan bisnis Anda. Kami menyediakan jasa pembuatan aplikasi berbasis Website, Desktop dan Mobile. Mulai kesuksesan bisnis Anda melalui layanan aplikasi dari kami.\",\"url\":\"#\"},{\"image\":\"uploads\\/images\\/default\\/sliders\\/hero-carousel-2.jpg\",\"title\":\"Aplikasi Mobile Berbasis Android\",\"description\":\"Kini zamannya dimana transaksi bisa dilakukan kapanpun dan dimanapun. Kenalkan bisnis anda dengan Platform Aplikasi Mobile.\",\"url\":\"#\"},{\"image\":\"uploads\\/images\\/default\\/sliders\\/hero-carousel-3.jpg\",\"title\":\"Website Design & Development\",\"description\":\"Kembangkan bisnis anda melalui promosi dengan website anda sendiri. Tersedia dengan berbagai macam jenis website mulai dari Ecommerce, Portal Berita, Sekolah, Perusahaan, Profile Pribadi dll.\",\"url\":\"#\"}]',1,'2025-03-26 23:52:44','2025-03-26 23:52:44'),
('design','design_socmed','[{\"title\":\"Facebook\",\"icon\":\"fa-brands fa-facebook\",\"url\":\"https:\\/\\/facebook.com\\/salimwaresolution\\/\"},{\"title\":\"Instagram\",\"icon\":\"fa-brands fa-instagram\",\"url\":\"https:\\/\\/www.instagram.com\\/iqbalsoftware\"},{\"title\":\"Twiter\",\"icon\":\"fa-brands fa-twitter\",\"url\":\"https:\\/\\/twitter.com\\/salimwareapps\"},{\"title\":\"Tiktok\",\"icon\":\"fa-brands fa-tiktok\",\"url\":\"#\"},{\"title\":\"Youtube\",\"icon\":\"fa-brands fa-youtube\",\"url\":\"https:\\/\\/www.youtube.com\\/channel\\/UCVNUkPhvoZu5-CNj2Ndr92w\"},{\"title\":\"Whatsapp\",\"icon\":\"fa-brands fa-whatsapp\",\"url\":\"https:\\/\\/wa.me\\/628984599966?text=Hai Admin, saya mau tanya terkait Aplikasi!\"},{\"title\":\"Lindked In\",\"icon\":\"fa-brands fa-linkedin\",\"url\":\"https:\\/\\/www.linkedin.com\\/in\\/salimware-solution\\/\"}]',1,'2025-03-26 23:52:44','2025-03-26 23:52:44');
/*!40000 ALTER TABLE `sws_configs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_contacts`
--

DROP TABLE IF EXISTS `sws_contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_contacts` (
  `contact_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0: unread, 1: read, 2: replied',
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`contact_id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_contacts`
--

LOCK TABLES `sws_contacts` WRITE;
/*!40000 ALTER TABLE `sws_contacts` DISABLE KEYS */;
INSERT INTO `sws_contacts` VALUES
(3,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 19:30:21','2026-11-02 23:48:43'),
(5,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 19:30:33','2026-11-02 23:48:43'),
(8,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 20:37:03','2026-11-02 23:48:43'),
(10,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 20:57:41','2026-11-02 23:48:43'),
(11,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:12:52','2026-11-02 23:48:43'),
(13,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:13:24','2026-11-02 23:48:43'),
(15,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:16:45','2026-11-02 23:48:43'),
(17,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:52:32','2026-11-02 23:48:43'),
(19,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 22:13:11','2026-11-02 23:48:43'),
(21,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 22:13:51','2026-11-02 23:48:43'),
(23,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 22:14:47','2026-11-02 23:48:43'),
(25,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 23:18:54','2026-11-02 23:48:43'),
(27,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 23:19:31','2026-11-02 23:48:43'),
(29,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 23:48:41','2026-11-02 23:48:43'),
(32,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 00:54:58','2026-11-03 00:55:01'),
(35,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 01:29:34','2026-11-03 01:29:35'),
(38,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 01:39:58','2026-11-03 01:40:00'),
(41,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 02:18:45','2026-11-03 02:18:47');
/*!40000 ALTER TABLE `sws_contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_customers`
--

DROP TABLE IF EXISTS `sws_customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_customers` (
  `customer_id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(90) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `status` int(1) DEFAULT 1,
  `user_id` int(5) DEFAULT NULL,
  KEY `customer_id` (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_customers`
--

LOCK TABLES `sws_customers` WRITE;
/*!40000 ALTER TABLE `sws_customers` DISABLE KEYS */;
INSERT INTO `sws_customers` VALUES
(1,'Salimware Solution','Medan','uploads/images/default/general/salimware.png','0988878787','salimwaresolution@gmail.com','2025-04-05 20:49:25','2026-02-18 09:55:14',1,1),
(3,'Iqbal',NULL,NULL,'-','mhd.iqbal.hsb@gmail.com','2026-02-18 12:26:58','2026-02-18 12:26:58',1,1);
/*!40000 ALTER TABLE `sws_customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_failed_jobs`
--

DROP TABLE IF EXISTS `sws_failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sws_failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_failed_jobs`
--

LOCK TABLES `sws_failed_jobs` WRITE;
/*!40000 ALTER TABLE `sws_failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `sws_failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_mail_template`
--

DROP TABLE IF EXISTS `sws_mail_template`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_mail_template` (
  `template_id` int(11) NOT NULL AUTO_INCREMENT,
  `template_name` varchar(100) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`template_id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_mail_template`
--

LOCK TABLES `sws_mail_template` WRITE;
/*!40000 ALTER TABLE `sws_mail_template` DISABLE KEYS */;
INSERT INTO `sws_mail_template` VALUES
(1,'Template 1','<div style=\"background:#f2f2f2;margin:0px;padding:0px;font-family:arial,sans-serif\">\r\n\r\n<div style=\"width:90%;max-width:600px;margin:0px auto;padding-top:24px;padding-bottom:24px\">\r\n\r\n    <div style=\"background:#323232;padding:16px 24px;border-radius:4px 4px 0 0;border:1px solid #323232\">\r\n        <table cellspacing=\"0\" cellpadding=\"4\" width=\"100%\">\r\n            <tbody><tr>\r\n                <td align=\"left\" valign=\"middle\">\r\n                    <img alt=\"GoTagihan\" width=\"124\" src=\"https://ci3.googleusercontent.com/meips/ADKq_NaxWCBzO6YLldZpo5oIGLs1CEmlfMuL0cATj9jIlSZV4uqvqOjxLPPMmtl6OFQmIv5WdyDnfdPMtpYT3EdmbFbV8F4rpznAy7yO__vXuQ1DQa78NAY8bojbBUEvD_0DdEDNoj1vBwBcfk_XsBR0kjpwfXwkgBVjsjZdw6pMDahODKH2Dd6LZfhm=s0-d-e1-ft#https://i.gojekapi.com/darkroom/gopay-id/v2/images/public/05290052-45f7-4631-acb4-85c19c8d822f_white_gopay_logo.png\" class=\"CToWUd\" data-bit=\"iit\">\r\n                </td>\r\n            </tr>\r\n        </tbody></table>\r\n    </div>\r\n    <div style=\"background:#fff;padding:24px;border:1px solid #e8e8e8;border-top:0px;border-bottom:0px\">\r\n        <span style=\"font-size:17px\">Hai Iqbal Hasibuan,</span>\r\n        <p style=\"margin-top:15px;font-size:15px\">Makasih udah bayar BPJS Kesehatan di GoPay. Kalau butuh bayar tagihan lagi, kami buka 24 jam, kok! Sekalian eksplor tagihan lain dan cek-cek kalau ada promo juga boleh.</p>\r\n        <hr style=\"border:none;border-bottom:1px solid #e6e7eb;margin:24px 0\">\r\n        <table cellspacing=\"0\" cellpadding=\"0\" width=\"100%\">\r\n            <tbody><tr>\r\n                <td align=\"left\" valign=\"top\">\r\n                    <strong style=\"color:#39b351;font-size:13px\">BERHASIL</strong>\r\n                </td>\r\n                <td id=\"m_3437162185219732915create_date\" align=\"right\" valign=\"top\">\r\n                    <small style=\"color:#777;font-size:11px\">06 Jan 2026, 08:13</small>\r\n                </td>\r\n            </tr>\r\n        </tbody></table>\r\n        <small id=\"m_3437162185219732915payment_id\" style=\"font-weight:700;color:#999;font-size:10px\">ID Pembayaran - 1294055132-855985-GOBILLS</small>\r\n        <table cellspacing=\"0\" cellpadding=\"0\" width=\"100%\" style=\"margin-top:16px\">\r\n            <tbody><tr>\r\n                <td width=\"40px\" valign=\"middle\"><img id=\"m_3437162185219732915product_image\" src=\"https://ci3.googleusercontent.com/meips/ADKq_NZAv6rnihcs3sc8vNAno9drw0Ns6ScPfuqO-Wvi1QIxGgVPL2igCsvdgDRZ7VZxGlnTCGpYQSskcNqGGwyet_P1_Y58BUJe6Jz8_z60mUPiWfqjkOKmV2QAN3D2XwXy4PRk3BXpqrpiaqLwl9dtF66HCwINXvrIfMH82vFf=s0-d-e1-ft#https://i.gojekapi.com/darkroom/gopay-id/v2/images/public/fb2fbd2c-68fa-48a8-b6e0-9c7b44494eb1_bpjs.png\" width=\"36px\" height=\"36px\" class=\"CToWUd\" data-bit=\"iit\"></td>\r\n                <td><span style=\"font-size:16px\" valign=\"middle\">BPJS Kesehatan</span></td>\r\n                <td id=\"m_3437162185219732915total_amount_top\" align=\"right\" valign=\"middle\"><strong style=\"display:inline-block;font-size:14px;white-space:nowrap\">Rp37.500</strong></td>\r\n            </tr>\r\n        </tbody></table>        <p style=\"margin-top:24px\"><strong style=\"font-size:13px;text-transform:uppercase\">Struk Pembayaran BPJS Kesehatan</strong></p>\r\n        <hr style=\"border:none;border-bottom:1px solid #e6e7eb;margin:24px 0\">\r\n        <strong style=\"font-size:13px;text-transform:uppercase\">DETAIL PEMBAYARAN</strong>\r\n        <hr style=\"border:none;border-bottom:1px solid #e6e7eb;margin:24px 0\">        <table cellspacing=\"0\" cellpadding=\"0\" width=\"100%\">\r\n            <tbody><tr>\r\n                <td style=\"font-size:12px;color:#777777;padding-bottom:18px\">Metode pembayaran</td>\r\n                <td id=\"m_3437162185219732915payment_method_section\" align=\"right\">\r\n                        <img id=\"m_3437162185219732915gopay_wallet_image\" src=\"https://ci3.googleusercontent.com/meips/ADKq_NaOTUWbmri494swQTmHSptgYbimbuHQz2Ich8R6nnwu476jJP_TKkolpXgY96iR24TXD7Bt4BWfFFwDqhL5CPE-02cfnGDBN3s2r7vWAj_4F-XbPBE005gaPGgpTjpLXmp0UGYh2tcfey5q6O-ho-6qEgu8TvxY61t2n6RlOPxTpf5_VcrzDMO3aKUOvA=s0-d-e1-ft#https://i.gojekapi.com/darkroom/gopay-id/v2/images/public/83f09974-579c-4e68-bb36-ca12d9ce21c7_ic_go_pay_gopay_logo.png\" height=\"22px\" width=\"auto\" class=\"CToWUd\" data-bit=\"iit\">\r\n    </td>\r\n            </tr>        </tbody></table>\r\n\r\n        <table cellspacing=\"0\" cellpadding=\"0\" width=\"100%\">\r\n            \r\n            <tbody><tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">No Ref</span>\r\n                </td>\r\n                <td align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\">B55F6FB57D128874</span>\r\n                </td>\r\n            </tr>\r\n            \r\n            <tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Nomor VA</span>\r\n                </td>\r\n                <td align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\">0000003504721252</span>\r\n                </td>\r\n            </tr>\r\n            \r\n            <tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Nama</span>\r\n                </td>\r\n                <td align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\">MISRI***</span>\r\n                </td>\r\n            </tr>\r\n            \r\n            <tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Id Transaksi</span>\r\n                </td>\r\n                <td align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\"></span>\r\n                </td>\r\n            </tr>\r\n            \r\n            <tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Total peserta</span>\r\n                </td>\r\n                <td align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\">1 orang</span>\r\n                </td>\r\n            </tr>\r\n            \r\n            <tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Jumlah Bulan</span>\r\n                </td>\r\n                <td align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\">1</span>\r\n                </td>\r\n            </tr>\r\n            \r\n            <tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Registrasi BPJS Autodebet</span>\r\n                </td>\r\n                <td align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\"></span>\r\n                </td>\r\n            </tr>\r\n            \r\n        </tbody></table>\r\n\r\n        <table cellspacing=\"0\" cellpadding=\"0\" width=\"100%\">\r\n            <tbody><tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Admin Bank</span>\r\n                </td>\r\n                <td id=\"m_3437162185219732915admin_fee\" align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Rp2.500</span>\r\n                </td>\r\n            </tr>\r\n            <tr>\r\n                <td align=\"left\"><span style=\"font-size:12px;color:#777;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Total Bayar</span>\r\n                </td>\r\n                <td id=\"m_3437162185219732915total_amount\" align=\"right\"><span style=\"font-size:12px;color:#333;text-transform:uppercase;margin-bottom:18px;display:inline-block\">Rp35.000</span>\r\n                </td>\r\n            </tr>        </tbody></table>\r\n        <hr style=\"border:none;border-bottom:1px solid #e6e7eb;margin:24px 0;margin-top:6px\">\r\n        <table cellspacing=\"0\" cellpadding=\"0\" width=\"100%\">\r\n            <tbody><tr>\r\n                <td align=\"left\" valign=\"middle\"><strong style=\"font-size:18px\">Total</strong></td>\r\n                <td id=\"m_3437162185219732915total_amount_bottom\" align=\"right\" valign=\"middle\"><strong style=\"font-size:16px\">Rp37.500</strong>\r\n                </td>\r\n            </tr>\r\n            <tr>\r\n                <td align=\"left\" valign=\"middle\"><strong style=\"font-size:18px\"></strong></td>\r\n                <td id=\"m_3437162185219732915m_-2076033016482033201total_amount_bottom\" align=\"right\" valign=\"middle\"><span style=\"font-size:11px;color:#777777;margin-bottom:18px;display:inline-block\">Harga tercantum sudah termasuk Pajak Pertambahan Nilai (PPN)</span>\r\n                </td>\r\n            </tr>\r\n        </tbody></table>    </div>\r\n\r\n    <div id=\"m_3437162185219732915infoText\" style=\"background:#e8e8e8;padding:24px;font-size:12px;border-radius:0 0 4px 4px;color:#939598\">\r\n        Bayar Iuran JKN melalui Autodebit: Mudah, Cepat, Pasti. Segera daftarkan diri Anda! #info lebih lanjut hubungi Care Center 1500400\r\n    </div>\r\n\r\n    <div style=\"color:#999;font-size:11px;text-align:center;margin-top:16px\">Butuh bantuan? Kunjungi <a style=\"color:#999;display:inline-block\">halaman Bantuan</a> di aplikasi Gopay\r\n    </div>\r\n</div>\r\n<div style=\"background:#e8e8e8;padding:24px;color:#999;text-align:center;margin-top:24px\">\r\n    <h2 style=\"text-align:center;margin:0;padding:10px 0 3px 0\"><img alt=\"GOPAY\" width=\"124\" src=\"https://ci3.googleusercontent.com/meips/ADKq_NYO_amMwdVXXKCs1Syasz-fFxZ-n1n4mdlwiV8DcZIugCtckZbTrcnSvlAhzm33-8dS0T6tSSKoqyYzjXoa7H5v2LxkWFY0ykBD5BIWhyLhwQiCrQkZsHp5rKq5g_AQEXToLrmAxxzMRcvb7zJcdv-aYBWIAvZsD7mHuNvlUxZ1jLjYaCjWuMA=s0-d-e1-ft#https://i.gojekapi.com/darkroom/gopay-id/v2/images/public/0805a29e-881e-416a-8e23-f8677e46b2bf_grey_gopay_logo.png\" class=\"CToWUd\" data-bit=\"iit\"></h2>\r\n    <p style=\"font-size:11px;margin-top:16px;margin-bottom:26px\">Pasaraya Blok M. GD.B, 7th Floor, Kebayoran Baru, DKI\r\n        Jakarta, Indonesia, 12160</p>\r\n    <a href=\"http://email.gojek.com/c/eJwcz8FyrCAQheGnkZ0WtEwLCxZ3M69xC-hGO4OYKEleP-Wsz6mv6s9VuPX_QoFklR7rKC3X70uOpigshVIBqziYBRdE0AbUFrKeY_Q6OkCvC5tUvCHyxpZk2TxASQANqI1Gbcw8w5Qe1iFGdpii11wGq9fjg19TPnZVw9b75zXM_wZ4DvDsv9I7n_c2wPP9k0ZH40uiOsO-0SRfKdZpu9IN7VHqG-pnzC9p653D4JZH8TQiEY42JjO6YtyIBN5lSpYR1E-AvwAAAP__HrVPqQ\" style=\"margin:0 2px\" target=\"_blank\" data-saferedirecturl=\"https://www.google.com/url?q=http://email.gojek.com/c/eJwcz8FyrCAQheGnkZ0WtEwLCxZ3M69xC-hGO4OYKEleP-Wsz6mv6s9VuPX_QoFklR7rKC3X70uOpigshVIBqziYBRdE0AbUFrKeY_Q6OkCvC5tUvCHyxpZk2TxASQANqI1Gbcw8w5Qe1iFGdpii11wGq9fjg19TPnZVw9b75zXM_wZ4DvDsv9I7n_c2wPP9k0ZH40uiOsO-0SRfKdZpu9IN7VHqG-pnzC9p653D4JZH8TQiEY42JjO6YtyIBN5lSpYR1E-AvwAAAP__HrVPqQ&amp;source=gmail&amp;ust=1771478908763000&amp;usg=AOvVaw0tBi2qLuJH7bZImLuPfs5n\"><img src=\"https://ci3.googleusercontent.com/meips/ADKq_NbnOGkh1b5HlaVbhkXzuLkDXFs_oSBC3sOgUP7ofdoK-TBX2QL7dZL0zLGUJ25CQr3_5-XvZSYldnN2Qm8YDqFwih6FLl-kNcuH8MaBFtlPIvEJdytUwaybOA=s0-d-e1-ft#https://lelogama.go-jek.com/gojek/media/images/gobills-social-tw.png\" height=\"38px\" width=\"38px\" class=\"CToWUd\" data-bit=\"iit\"></a>\r\n    <a href=\"http://email.gojek.com/c/eJwczzFuxCAQQNHTQIcFYxjjgiKNrxEBA-vJYkjWTs4frfuvJ_3cuPTrkykQP_iKTXHP7ffk0SWFpVKqYGUJZsEFEbQBuQfnICdK62ws2ALOEGCNqJEWl-2cJQfQgNpo1MbMM0zJWY8Yi8cUV12qsPoxvspzyuOQLezX9X2K-UPAJmBjUkxTjbmkMe5EwHbn3Gn0cnIUsMlXOHaa-CfFNu1nepNH5HaT1yvmJ_fHe6yAX1xdSSERKhuTUb4ar5Bg9ZmSLQjyL8B_AAAA___N01IB\" style=\"margin:0 2px\" target=\"_blank\" data-saferedirecturl=\"https://www.google.com/url?q=http://email.gojek.com/c/eJwczzFuxCAQQNHTQIcFYxjjgiKNrxEBA-vJYkjWTs4frfuvJ_3cuPTrkykQP_iKTXHP7ffk0SWFpVKqYGUJZsEFEbQBuQfnICdK62ws2ALOEGCNqJEWl-2cJQfQgNpo1MbMM0zJWY8Yi8cUV12qsPoxvspzyuOQLezX9X2K-UPAJmBjUkxTjbmkMe5EwHbn3Gn0cnIUsMlXOHaa-CfFNu1nepNH5HaT1yvmJ_fHe6yAX1xdSSERKhuTUb4ar5Bg9ZmSLQjyL8B_AAAA___N01IB&amp;source=gmail&amp;ust=1771478908763000&amp;usg=AOvVaw2rHODuwoMrT6WI4BjCHaj9\"><img src=\"https://ci3.googleusercontent.com/meips/ADKq_NbprDwHaGGXPSir4ioh3IRPF2a-s-monbQg6bKrRB2K6hsD3HX6gC2xR97CnxRBFONtOJyLZIkO6isZI9wH-cMsPifx8kslsYOqIrc0nTPuwSRaFHOvYXEytA=s0-d-e1-ft#https://lelogama.go-jek.com/gojek/media/images/gobills-social-fb.png\" height=\"38px\" width=\"38px\" class=\"CToWUd\" data-bit=\"iit\"></a>\r\n    <a href=\"http://email.gojek.com/c/eJwcz8FuhCAQgOGnkRsGRhzxwKEXX6MBZ9BZEber7aZv39j7ny_55yJcr0-hQLLIFYuWOpfvU46qKAyZUganONgBB0QwFtQaPGfrx5H7ZN2Ye0PYpR6yRQOuIzZKAhhAYw0aa7sO2tQ7jxjZY4qj4dw4sxwP3tr52FUJ63U9z6b7aGBqYHq_322RujFJvYMGpvnYn7H-NjA9L62XQz9401LpqHxKVK-wr9TKV4qlXc9063uU8q9frzhvUpf7kcEPfR5JIxFqF5PVPluvkWD0MyXHCOonwF8AAAD__6CIViM\" style=\"margin:0 2px\" target=\"_blank\" data-saferedirecturl=\"https://www.google.com/url?q=http://email.gojek.com/c/eJwcz8FuhCAQgOGnkRsGRhzxwKEXX6MBZ9BZEber7aZv39j7ny_55yJcr0-hQLLIFYuWOpfvU46qKAyZUganONgBB0QwFtQaPGfrx5H7ZN2Ye0PYpR6yRQOuIzZKAhhAYw0aa7sO2tQ7jxjZY4qj4dw4sxwP3tr52FUJ63U9z6b7aGBqYHq_322RujFJvYMGpvnYn7H-NjA9L62XQz9401LpqHxKVK-wr9TKV4qlXc9063uU8q9frzhvUpf7kcEPfR5JIxFqF5PVPluvkWD0MyXHCOonwF8AAAD__6CIViM&amp;source=gmail&amp;ust=1771478908763000&amp;usg=AOvVaw0CCKCwdnbl-pygMaKTPYfB\"><img src=\"https://ci3.googleusercontent.com/meips/ADKq_NbWz-ZY2dI-iUP0RRsBGQ9EJY3zGiQWYPDV-AYq6eFm5rfRCwjVO8dsA99YRs6M3NhzrsC4rNxGxyYWxzKG0i-fw5j6_TcUg0Us2-v4aIGDRZ9iuPfGqNgIJA=s0-d-e1-ft#https://lelogama.go-jek.com/gojek/media/images/gobills-social-in.png\" height=\"38px\" width=\"38px\" class=\"CToWUd\" data-bit=\"iit\"></a>\r\n    <a href=\"http://email.gojek.com/c/eJwcz0FurDAMgOHTkB3IMWDCIosnPXGNyokDuBNCO6Sd61fM_tMv_TFrKvVDxYtuWjm3WmL-ufQsRvy0SlhxMMnbiSYiBItm91OUER0gJBCkUYACOBuFw4wzUzDqEZDAAoG1fY9dGAdHxMlR4BnS2gywnZ_p0cXzMNnvtX5dTf-vwaXB5fV6dVquytuTj1s0uLy1FjlLupRv1y97bvr_qZinP3bp9Dtw7vYr3O2DNb_b9cnxoWW7DxO6aVxnaUmE2oGDbd1qXUuCs4sShkRofj3-BQAA__8CZ1U2\" style=\"margin:0 2px\" target=\"_blank\" data-saferedirecturl=\"https://www.google.com/url?q=http://email.gojek.com/c/eJwcz0FurDAMgOHTkB3IMWDCIosnPXGNyokDuBNCO6Sd61fM_tMv_TFrKvVDxYtuWjm3WmL-ufQsRvy0SlhxMMnbiSYiBItm91OUER0gJBCkUYACOBuFw4wzUzDqEZDAAoG1fY9dGAdHxMlR4BnS2gywnZ_p0cXzMNnvtX5dTf-vwaXB5fV6dVquytuTj1s0uLy1FjlLupRv1y97bvr_qZinP3bp9Dtw7vYr3O2DNb_b9cnxoWW7DxO6aVxnaUmE2oGDbd1qXUuCs4sShkRofj3-BQAA__8CZ1U2&amp;source=gmail&amp;ust=1771478908763000&amp;usg=AOvVaw0GzhcLIClNYlAA6BxZpdG8\"><img src=\"https://ci3.googleusercontent.com/meips/ADKq_Nb6f9xT8wwnUfhjdjxrSaeWWlCfkd3ouY-pK8FFRsGS_iE6Sd6Zt2y8r0mHyxbHJsRXpXCHAb8HM5xqu6i9yFVch5zaN8Vh9I0gBNa-AjkkdnZlMFE0EfkoGg=s0-d-e1-ft#https://lelogama.go-jek.com/gojek/media/images/gobills-social-ig.png\" height=\"38px\" width=\"38px\" class=\"CToWUd\" data-bit=\"iit\"></a>\r\n    <a href=\"http://email.gojek.com/c/eJwcz7FOwzAQgOGnibdE9sW5OIMHQGTpABJCjNXZZzemjgOtS8TbozL_w6ff5xRKPSa2nE6pUm5T8fl2TVsRbMfILoIWwaoRR0SQCsRiCYwPTho59kxyGCcGxS7qniRNUYNIFiSgVBKlUn0PnRu0QaRg0NEkQ2y0PG2f4dz5bRXZLrV-XZv-oYG5gXnf9-53u9WbC_fewOwXKiXkBub3pzUf3g7y5VCOj_32uj_nD12GXVzsunCXvh3lbrm6O7BSyv9AvZA_p3K6bwYw4xAnbpEZW01OtSYq0yLDZDw7HRDEj4W_AAAA___EdlbO\" style=\"margin:0 2px\" target=\"_blank\" data-saferedirecturl=\"https://www.google.com/url?q=http://email.gojek.com/c/eJwcz7FOwzAQgOGnibdE9sW5OIMHQGTpABJCjNXZZzemjgOtS8TbozL_w6ff5xRKPSa2nE6pUm5T8fl2TVsRbMfILoIWwaoRR0SQCsRiCYwPTho59kxyGCcGxS7qniRNUYNIFiSgVBKlUn0PnRu0QaRg0NEkQ2y0PG2f4dz5bRXZLrV-XZv-oYG5gXnf9-53u9WbC_fewOwXKiXkBub3pzUf3g7y5VCOj_32uj_nD12GXVzsunCXvh3lbrm6O7BSyv9AvZA_p3K6bwYw4xAnbpEZW01OtSYq0yLDZDw7HRDEj4W_AAAA___EdlbO&amp;source=gmail&amp;ust=1771478908763000&amp;usg=AOvVaw0vimvnZQc8ao4N8cmgP_zS\"><img src=\"https://ci3.googleusercontent.com/meips/ADKq_Natu0a4jXjL4GpcLraKqp3DnUaZFFxpH4B-07vfR59Xmto8jXsZuWnEK9otqHr3xrMC5JBMPse8eAbhte434N_U24wazzY7AiD_NidayyyfTcJ0hXE351yfEg=s0-d-e1-ft#https://lelogama.go-jek.com/gojek/media/images/gobills-social-yt.png\" height=\"38px\" width=\"38px\" class=\"CToWUd\" data-bit=\"iit\"></a>\r\n</div><img width=\"1\" height=\"1\" alt=\"\" src=\"https://ci3.googleusercontent.com/meips/ADKq_NYCVcwA_2GXQT68yXJPwEGs-kxlAQmDKG2cCYDibe7nLW0Fuvbk24sGT5a0oZ7o_UsA1AjlsWPYqiaf7EVIcgwEb1Ej780Y0jZWpupvJ4yndezpZJZE-Gqy2fATtqGC83L0j0ixb03UMHsnhHyaRpU4kb3h7FBT7QJWxbyud8wk5kDuE9d5T0CHVVP5suUlOw8BMFQMxQ3IG4FIy00ySsahGAiXPaZKRKaIPCnYQVESYWWH40-nNiWpePGPDLmUuf4op0LPr1wLgpMfjvGrk3-xrA4KdiAekdZNUzrEEwdts4gjm-W9TifpAtaMSQFt1GQLg6843z0-gxMLlDl-_iOc2yZ4dNfqlIWnmRP3Tm6VJhMDebgS7g=s0-d-e1-ft#http://email.gojek.com/o/eJwczsFyhCAMANCvKTcdEiHCgW_pEBI0XdTpru33d7bnd3ltmJ73p0kR2-yuY7KzjZ-XXaeTsnbhjsFpgZVWIvSAbi8xZOidF21JY0zBQ45UM0dYF6nKzgp6JA-ePMCy4MwxJKKqibhmr_0j-O360sfcrsM9y7HLbN9cx7y_-G1HtfFv97O2h53be6iY1tizTCRCU6gMU-qQJhLMqQkHJXS_Bf8CAAD___LnP9E\" class=\"CToWUd\" data-bit=\"iit\"></div>',1,'2026-02-16 14:55:32','2026-02-18 14:46:51'),
(2,'Template 2','<h3>Halo {customer_name}</h3>\r\n\r\n<p>Kami ingin menginformasikan promo terbaru.</p>\r\n\r\n<p>Email kamu terdaftar sebagai: {email}</p>',1,'2026-02-18 11:15:17','2026-02-18 14:47:02'),
(3,'Template 3','<div style=\"margin:0;padding:0;font-family:Segoe UI,sans-serif;background-color:#f4f4f4\">\r\n<table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" border=\"0\" style=\"background-color:#f4f4f4\">\r\n<tbody><tr>\r\n<td align=\"center\">\r\n<table width=\"600\" cellpadding=\"0\" cellspacing=\"0\" border=\"0\" style=\"background-color:#ffffff;border-radius:8px\">\r\n<tbody><tr>\r\n<td style=\"background-color:#c8102e;color:#ffffff;padding:20px;text-align:center\">\r\n<h2 style=\"margin:0;font-size:20px\">Informasi Penerimaan Dana BIFAST</h2>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td style=\"padding:30px;color:#333333\">\r\n<h4 style=\"margin:0 0 10px 0;color:#000000\">Kepada Yth.</h4>\r\n<h4 style=\"margin:0 0 20px 0;color:#000000\">MUHAMMAD IQBAL HASIBUAN</h4>\r\n<p style=\"margin:0 0 20px 0\">Dengan hormat, kami informasikan bahwa telah terjadi penerimaan dana melalui layanan BIFAST dengan detail sebagai berikut:</p>\r\n<table width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" border=\"0\" style=\"margin-top:10px\">\r\n<tbody><tr>\r\n<td style=\"font-weight:bold;width:160px;color:#555555;padding:8px 0\">Tanggal Transaksi</td>\r\n<td style=\"padding:8px 0\">27/01/2026</td>\r\n</tr>\r\n<tr>\r\n<td style=\"font-weight:bold;color:#555555;padding:8px 0\">Nama Penerima</td>\r\n<td style=\"padding:8px 0\">MUHAMMAD IQBAL HASIBUAN</td>\r\n</tr>\r\n<tr>\r\n<td style=\"font-weight:bold;color:#555555;padding:8px 0\">No Rekening Penerima</td>\r\n<td style=\"padding:8px 0\">703664148600</td>\r\n</tr>\r\n<tr>\r\n<td style=\"font-weight:bold;color:#555555;padding:8px 0\">Nominal</td>\r\n<td style=\"padding:8px 0\">Rp. 1.000.000,00</td>\r\n</tr>\r\n<tr>\r\n<td style=\"font-weight:bold;color:#555555;padding:8px 0\">Nama Pengirim</td>\r\n<td style=\"padding:8px 0\">GOOD ELECTRONICS</td>\r\n</tr>\r\n<tr>\r\n<td style=\"font-weight:bold;color:#555555;padding:8px 0\">Bank Pengirim</td>\r\n<td style=\"padding:8px 0\">PT. BANK MANDIRI (PERSERO), TBK</td>\r\n</tr>\r\n</tbody></table>\r\n<p style=\"margin-top:20px\">Apabila transaksi di atas tidak Anda kenali, mohon segera menghubungi Layanan CIMB Niaga di <strong>14041</strong>.</p>\r\n<p>Demikian informasi ini kami sampaikan. Terima kasih atas perhatian Anda.</p>\r\n<p>Hormat kami,<br><strong>PT Bank CIMB Niaga, Tbk</strong></p>\r\n</td>\r\n</tr>\r\n<tr>\r\n<td style=\"background-color:#f0f0f0;padding:20px;font-size:12px;color:#777777;text-align:center\">\r\n              Email ini dikirim secara otomatis. Mohon tidak membalas langsung ke alamat ini.<br>\r\n© 2025 CIMB Niaga. Semua hak dilindungi.\r\n</td>\r\n</tr>\r\n</tbody></table>\r\n</td>\r\n</tr>\r\n</tbody></table><div class=\"yj6qo\"></div><div class=\"adL\">\r\n</div></div>',1,'2026-02-18 14:46:37','2026-02-18 14:46:37');
/*!40000 ALTER TABLE `sws_mail_template` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_migrations`
--

DROP TABLE IF EXISTS `sws_migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_migrations`
--

LOCK TABLES `sws_migrations` WRITE;
/*!40000 ALTER TABLE `sws_migrations` DISABLE KEYS */;
INSERT INTO `sws_migrations` VALUES
(16,'2014_10_12_000000_create_users_table',1),
(17,'2014_10_12_100000_create_password_resets_table',1),
(18,'2019_08_19_000000_create_failed_jobs_table',1),
(19,'2019_12_14_000001_create_personal_access_tokens_table',1),
(20,'2024_11_29_064321_create_user_groups_table',1),
(21,'2025_02_06_082603_create_configs_table',2),
(22,'2025_03_20_011935_create_pages_table',2),
(23,'2025_03_21_000000_create_post_category_table',2),
(24,'2025_03_22_002440_create_posts_table',2),
(25,'2025_03_22_002500_create_post_tags_table',2),
(26,'2025_03_25_000000_create_sections_table',2),
(27,'2025_04_01_000000_create_customers_table',2),
(28,'2026_02_16_071334_create_emails_table',2),
(29,'2026_11_02_000000_make_configs_value_nullable',3),
(30,'2026_11_02_000001_add_section_type_to_sections_table',4),
(31,'2026_11_03_000001_add_seo_fields_to_pages_and_posts_tables',5),
(32,'2026_11_03_000002_create_contacts_table',6),
(33,'2026_11_03_000003_add_contact_permission_to_admin_groups',7),
(34,'2026_11_03_000004_create_activity_logs_table',8),
(35,'2026_11_03_000005_add_activity_log_permission_to_admin_groups',8);
/*!40000 ALTER TABLE `sws_migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_pages`
--

DROP TABLE IF EXISTS `sws_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_pages` (
  `page_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_image` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `is_page` int(1) DEFAULT 1,
  `status` int(1) DEFAULT 1,
  KEY `page_id` (`page_id`)
) ENGINE=InnoDB AUTO_INCREMENT=112 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_pages`
--

LOCK TABLES `sws_pages` WRITE;
/*!40000 ALTER TABLE `sws_pages` DISABLE KEYS */;
INSERT INTO `sws_pages` VALUES
(1,'Aplikasi Web','aplikasi-web',NULL,NULL,NULL,NULL,'<p>When using button classes on <code>&lt;a&gt;</code> elements that are \r\nused to trigger in-page functionality (like collapsing content), rather \r\nthan linking to new pages or sections within the current page, these \r\nlinks should be given a <code>role=\"button\"</code> to appropriately convey their purpose to assistive technologies such as screen readers.</p><p><img style=\"width: 100%;\" src=\"/storage/uploads/images/default/sliders/hero-carousel-3.jpg\"><br></p>','uploads/images/default/sliders/hero-carousel-1.jpg','2025-03-21 09:38:28',9,'2025-10-31 09:21:10',1,1),
(2,'Aplikasi Desktop','aplikasi-desktop',NULL,NULL,NULL,NULL,'<p>When using button classes on <code>&lt;a&gt;</code> elements that are \r\nused to trigger in-page functionality (like collapsing content), rather \r\nthan linking to new pages or sections within the current page, these \r\nlinks should be given a <code>role=\"button\"</code> to appropriately convey their purpose to assistive technologies such as screen readers.</p><p><img style=\"width: 100%;\" src=\"/storage/uploads/images/default/sliders/hero-carousel-3.jpg\"><br></p>','uploads/images/default/sliders/hero-carousel-1.jpg','2025-03-21 11:13:17',1,'2025-04-05 14:13:27',1,1),
(4,'Aplikasi Mobile','aplikasi-mobile',NULL,NULL,NULL,NULL,'<p>When using button classes on <code>&lt;a&gt;</code> elements that are \r\nused to trigger in-page functionality (like collapsing content), rather \r\nthan linking to new pages or sections within the current page, these \r\nlinks should be given a <code>role=\"button\"</code> to appropriately convey their purpose to assistive technologies such as screen readers.</p><p><img style=\"width: 100%;\" src=\"/storage/uploads/images/default/sliders/hero-carousel-3.jpg\"><br></p>','uploads/images/default/sliders/hero-carousel-1.jpg','2025-03-22 07:22:51',1,'2025-04-05 14:13:27',1,1),
(5,'Tentang Kami','tentang-kami',NULL,NULL,NULL,NULL,'<p>Kami adalah perusahaan yang bergerak dibidang IT</p>','uploads/images/default/general/sws-logo.png','2025-03-22 07:44:17',1,'2025-04-05 14:13:27',1,1),
(6,'Visi dan Misi Kami','visi-dan-misi-kami',NULL,NULL,NULL,NULL,NULL,NULL,'2025-03-22 07:49:05',1,'2025-04-05 14:13:27',1,1);
/*!40000 ALTER TABLE `sws_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_password_resets`
--

DROP TABLE IF EXISTS `sws_password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_password_resets` (
  `email` varchar(191) NOT NULL,
  `token` varchar(191) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `sws_password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_password_resets`
--

LOCK TABLES `sws_password_resets` WRITE;
/*!40000 ALTER TABLE `sws_password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `sws_password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_personal_access_tokens`
--

DROP TABLE IF EXISTS `sws_personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(191) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sws_personal_access_tokens_token_unique` (`token`),
  KEY `sws_personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_personal_access_tokens`
--

LOCK TABLES `sws_personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `sws_personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `sws_personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_post_category`
--

DROP TABLE IF EXISTS `sws_post_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_post_category` (
  `post_category_id` int(5) NOT NULL AUTO_INCREMENT,
  `post_category_title` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `user_id` int(5) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  KEY `post_category_id` (`post_category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_post_category`
--

LOCK TABLES `sws_post_category` WRITE;
/*!40000 ALTER TABLE `sws_post_category` DISABLE KEYS */;
INSERT INTO `sws_post_category` VALUES
(1,'Programming','programming',1,'2025-03-24 09:15:01'),
(2,'Bisnis','bisnis',1,'2025-03-25 13:21:08'),
(3,'Digital Marketing','digital-marketing',1,'2025-03-25 13:32:52'),
(4,'Kecedasan Buatan','kecedasan-buatan',1,'2025-03-25 13:33:55'),
(5,'Desain Grafis','desain-grafis',1,'2025-03-25 13:44:31'),
(6,'Ekonomi','ekonomi',1,'2025-03-27 09:21:21');
/*!40000 ALTER TABLE `sws_post_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_post_tags`
--

DROP TABLE IF EXISTS `sws_post_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_post_tags` (
  `post_id` int(11) DEFAULT NULL,
  `post_category_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_post_tags`
--

LOCK TABLES `sws_post_tags` WRITE;
/*!40000 ALTER TABLE `sws_post_tags` DISABLE KEYS */;
INSERT INTO `sws_post_tags` VALUES
(1,1),
(1,2),
(4,1),
(4,2),
(4,3),
(4,6),
(2,1),
(2,2),
(2,3),
(2,6);
/*!40000 ALTER TABLE `sws_post_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_posts`
--

DROP TABLE IF EXISTS `sws_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_posts` (
  `post_id` int(11) NOT NULL AUTO_INCREMENT,
  `title` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `og_image` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `user_id` int(5) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `status` int(1) DEFAULT 2,
  KEY `post_id` (`post_id`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_posts`
--

LOCK TABLES `sws_posts` WRITE;
/*!40000 ALTER TABLE `sws_posts` DISABLE KEYS */;
INSERT INTO `sws_posts` VALUES
(1,'Trik Membuat Alarm dengan Visual Basic Net','trik-membuat-alarm-dengan-visual-basic-net_1',NULL,NULL,NULL,NULL,'<p>Di Laravel, jika ingin menyisipkan data ke dalam tabel lain berdasarkan hasil SELECT dari tabel lain (INSERT INTO ... SELECT dalam SQL), bisa menggunakan DB::insert() dengan DB::raw() atau langsung menggunakan Query Builder. Berikut beberapa cara yang bisa digunakan:</p>','uploads/images/default/sliders/hero-carousel-3.jpg',1,0,'2025-03-22 07:41:58','2026-02-18 07:33:10',1),
(2,'Merakit Komputer dengan Cepat','merakit-komputer-dengan-cepat',NULL,NULL,NULL,NULL,'<p>Merakit komputer adalah proses menyatukan berbagai komponen hardware menjadi satu kesatuan yang berfungsi, dimulai dari persiapan, pemasangan CPU, RAM, motherboard, hingga pemasangan casing dan koneksi kabel, dan terakhir instalasi sistem operasi. <br>Berikut adalah langkah-langkah umum dalam merakit komputer:<br>1. Persiapan:<br><br>&nbsp;&nbsp;&nbsp; Ruang Kerja:<br>&nbsp;&nbsp;&nbsp; Siapkan area kerja yang bersih dan luas, serta permukaan yang tidak berkarpet untuk mencegah statis. <br><br>Alat:<br>Siapkan obeng (Philips #2 dan #0), flash drive USB (8GB atau lebih), dan jika perlu, sarung tangan anti-statis. <br>Komponen:<br>Pastikan semua komponen (CPU, motherboard, RAM, GPU, storage, power supply, casing) sudah tersedia dan kompatibel. <br>Manual:<br>Baca manual komponen untuk memastikan pemasangan yang benar. <br><br>2. Pemasangan Komponen:<br><br>&nbsp;&nbsp;&nbsp; CPU: Pasang CPU ke soket motherboard dengan hati-hati, pastikan posisinya sesuai. <br><br>RAM: Pasang RAM ke slot motherboard yang sesuai, perhatikan orientasi dan kencangkan. <br>Motherboard: Pasang motherboard ke casing, pastikan baut terpasang dengan benar. <br>Pendingin CPU (Heatsink): Pasang heatsink dan pastikan thermal paste teroles dengan benar. <br>GPU: Pasang kartu grafis ke slot PCI-e motherboard. <br>Storage (SSD/HDD): Pasang SSD/HDD ke slot yang sesuai di casing. <br>Power Supply: Pasang power supply ke casing dan kencangkan. <br>Casing: Pasang panel depan dan koneksi panel depan ke motherboard <br><br>3. Koneksi Kabel:<br><br>&nbsp;&nbsp;&nbsp; Kabel SATA/Molex: Hubungkan kabel SATA/Molex dari power supply ke storage.<br>&nbsp;&nbsp;&nbsp; Kabel ATX: Sambungkan kabel ATX dari power supply ke motherboard.<br>&nbsp;&nbsp;&nbsp; Kabel Panel Depan: Hubungkan kabel panel depan (power, reset, USB, audio) ke motherboard.<br>&nbsp;&nbsp;&nbsp; Manajemen Kabel: Tata kabel dengan rapi untuk menjaga sirkulasi udara. <br><br>4. Instalasi Sistem Operasi:<br><br>&nbsp;&nbsp;&nbsp; Boot dari Flash Drive: Masukkan flash drive berisi ISO sistem operasi dan boot dari flash drive. <br><br>Instalasi: Ikuti petunjuk instalasi sistem operasi. <br><br>5. Pengujian:<br><br>&nbsp;&nbsp;&nbsp; Tes Boot: Setelah instalasi, nyalakan komputer dan periksa apakah sistem berjalan dengan baik.<br>&nbsp;&nbsp;&nbsp; Tes Komponen: Periksa kinerja setiap komponen (CPU, GPU, RAM, storage). <br><br></p>',NULL,1,0,'2025-03-22 07:50:00','2026-02-18 07:33:10',1),
(3,'Ini cuma conoth','ini-cuma-conoth',NULL,NULL,NULL,NULL,'<p>ini cuma contoh</p>','uploads/images/default/general/sws-logo.png',1,0,'2025-03-22 07:52:07','2026-02-18 07:33:10',1),
(4,'Belajar Membuat Aplikasi dengan Laravel','belajar-membuat-aplikasi-dengan-laravel',NULL,NULL,NULL,NULL,'<p>Di Laravel, jika ingin menyisipkan data ke dalam tabel lain berdasarkan hasil SELECT dari tabel lain (INSERT INTO ... SELECT dalam SQL), bisa menggunakan DB::insert() dengan DB::raw() atau langsung menggunakan Query Builder. Berikut beberapa cara yang bisa digunakan:</p>','uploads/images/default/sliders/hero-carousel-2.jpg',1,0,'2025-03-23 10:43:27','2026-02-18 07:33:10',1);
/*!40000 ALTER TABLE `sws_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_sections`
--

DROP TABLE IF EXISTS `sws_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_sections` (
  `section_id` int(11) NOT NULL AUTO_INCREMENT,
  `section_name` varchar(90) DEFAULT NULL,
  `section_type` varchar(30) NOT NULL DEFAULT 'html',
  `content` text DEFAULT NULL,
  `date_added` datetime DEFAULT NULL,
  `sort_order` int(3) DEFAULT 0,
  `user_id` int(11) DEFAULT NULL,
  KEY `section_id` (`section_id`)
) ENGINE=InnoDB AUTO_INCREMENT=171 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_sections`
--

LOCK TABLES `sws_sections` WRITE;
/*!40000 ALTER TABLE `sws_sections` DISABLE KEYS */;
INSERT INTO `sws_sections` VALUES
(1,'Section About','html','<section id=\"about\" class=\"onfocus section dark-background mt-5\">\r\n  <div class=\"container-fluid p-0\" data-aos=\"fade-up\">\r\n    <div class=\"row g-0\">\r\n      <div class=\"col-lg-6 video-play position-relative\" style=\"background-image: url(/storage/uploads/images/default/sliders/hero-carousel-2.jpg)\">\r\n        <a href=\"https://www.youtube.com/watch?v=Y7f98aduVJ8\" class=\"glightbox pulsating-play-btn\"></a>\r\n      </div>\r\n      <div class=\"col-lg-6\">\r\n        <div class=\"content d-flex flex-column justify-content-center h-100\">\r\n          <h3>Transformasi Digital dengan Solusi Aplikasi Terbaik</h3>\r\n          <p class=\"fst-italic\">\r\n            Kami adalah tim profesional yang siap membantu Anda mengembangkan aplikasi web, mobile, dan desktop yang inovatif, cepat, dan sesuai kebutuhan bisnis Anda.\r\n          </p>\r\n          <ul>\r\n            <li><i class=\"bi bi-check-circle\"></i> Pengembangan aplikasi berbasis web modern dan responsif</li>\r\n            <li><i class=\"bi bi-check-circle\"></i> Aplikasi mobile Android &amp; iOS dengan performa tinggi</li>\r\n            <li><i class=\"bi bi-check-circle\"></i> Aplikasi desktop untuk kebutuhan bisnis dan industri</li>\r\n          </ul>\r\n          <a href=\"#\" class=\"read-more align-self-start\"><span>Read More</span><i class=\"bi bi-arrow-right\"></i></a>\r\n        </div>\r\n      </div>\r\n    </div>\r\n  </div>\r\n</section>','2025-03-18 07:18:07',3,1),
(2,'Section Service','html','<section id=\"services\" class=\"services\">\r\n    <div class=\"container\">\r\n\r\n	    <div class=\"section-title\" data-aos=\"fade-up\">\r\n	        <h2>Layanan Kami</h2>\r\n	        <p>Butuh aplikasi untuk kebutuhan bisnis Anda. Kami menyediakan jasa pembuatan aplikasi berbasis Website, Desktop dan Mobile. Mulai kesuksesan bisnis Anda melalui layanan aplikasi dari kami.</p>\r\n	    </div>\r\n\r\n	    <div class=\"row\">\r\n	    	    	\r\n	    	<div class=\"col-lg-4 col-md-6\" data-aos=\"fade-up\">\r\n	            <div class=\"icon-box\">\r\n	              <div class=\"icon\"><i class=\"bi bi-megaphone\"></i></div>\r\n	              <h4 class=\"title\"><a href=\"https://salimwaresolution.com/aplikasi-mobile\">Aplikasi Mobile</a></h4>\r\n	              <p class=\"description\">Kini zamannya dimana transaksi bisa dilakukan kapanpun dan dimanapun. Kenalkan bisnis anda dengan Platform Aplikasi Mobile.</p>\r\n	              <div class=\"text-center pricing\">\r\n                    <a href=\"https://salimwaresolution.com/aplikasi-mobile\" class=\"btn-buy\">Read More</a>\r\n                  </div>\r\n	            </div>\r\n	        </div>\r\n\r\n	    	    	\r\n	    	<div class=\"col-lg-4 col-md-6\" data-aos=\"fade-up\">\r\n	            <div class=\"icon-box\">\r\n	              <div class=\"icon\"><i class=\"bi bi-globe\"></i></div>\r\n	              <h4 class=\"title\"><a href=\"https://salimwaresolution.com/aplikasi-web\">Aplikasi Web</a></h4>\r\n	              <p class=\"description\">Kembangkan bisnis anda melalui promosi dengan website anda sendiri. Tersedia dengan berbagai macam jenis website mulai dari Ecommerce, Portal Berita, Sekolah, Perusahaan, Profile Pribadi dll.</p>\r\n	              <div class=\"text-center pricing\">\r\n                    <a href=\"https://salimwaresolution.com/aplikasi-web\" class=\"btn-buy\">Read More</a>\r\n                  </div>\r\n	            </div>\r\n	        </div>\r\n\r\n	    	    	\r\n	    	<div class=\"col-lg-4 col-md-6\" data-aos=\"fade-up\">\r\n	            <div class=\"icon-box\">\r\n	              <div class=\"icon\"><i class=\"bi bi-display\"></i></div>\r\n	              <h4 class=\"title\"><a href=\"https://salimwaresolution.com/aplikasi-desktop\">Aplikasi Desktop</a></h4>\r\n	              <p class=\"description\">Aplikasi berbasis Desktop masih menjadi primadona untuk mencatat setiap transaksi di jenis usaha Retail, Restoran, Cafe, Toko Kelontong dll.</p>\r\n	              <div class=\"text-center pricing\">\r\n                    <a href=\"https://salimwaresolution.com/aplikasi-desktop\" class=\"btn-buy\">Read More</a>\r\n                  </div>\r\n	            </div>\r\n	        </div>\r\n\r\n	    		</div>\r\n		    \r\n	</div>\r\n</section>','2025-03-18 07:20:37',4,1),
(105,'Testimoni Customer','testimonials','{\"subtitle\":null,\"items\":[{\"name\":\"Budi Santoso\",\"role\":\"CEO, PT Maju Bersama\",\"rating\":5,\"quote\":\"SalimApps sangat membantu mempercepat transformasi digital sistem perusahaan kami.\"},{\"name\":\"Siti Rahma\",\"role\":\"Founder, Kreasi Digital\",\"rating\":5,\"quote\":\"Tampilan responsif, modern, dan didukung tim support yang sangat responsif.\"}]}','2026-11-03 04:34:46',5,1),
(106,'Hubungi Sekarang','cta','{\"subtitle\":\"Mulai transformasi digital bisnis Anda bersama solusi terbaik kami.\",\"button_text\":\"Mulai Sekarang\",\"button_url\":\"#\",\"bg_color\":\"primary\"}','2026-11-03 04:49:37',6,1),
(113,'Artikel Terbaru','latest_posts','{\"subtitle\":\"Temukan kabar terbaru, wawasan, dan panduan praktis dari kami\",\"post_count\":3}','2026-11-03 04:54:18',7,1),
(166,'Promo Spesial SalimApps','cta','{\"subtitle\":\"Diskon 50% untuk langganan pertama Anda!\",\"button_text\":\"Klaim Promo\",\"button_url\":\"https:\\/\\/salimapps.com\\/promo\",\"bg_color\":\"success\"}','2026-11-03 09:18:40',1,1),
(169,'Pertanyaan yang Sering Diajukan','faq','{\"subtitle\":\"Jawaban cepat seputar layanan kami\",\"items\":[{\"question\":\"Apakah ada garansi layanan?\",\"answer\":\"Ya, kami memberikan garansi pemeliharaan 3 bulan.\"},{\"question\":\"Bagaimana skema pembayaran?\",\"answer\":\"Pembayaran bertahap sesuai milestone proyek.\"}]}','2026-11-03 09:18:45',2,1);
/*!40000 ALTER TABLE `sws_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_user_groups`
--

DROP TABLE IF EXISTS `sws_user_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_user_groups` (
  `user_group_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_group_name` varchar(191) NOT NULL,
  `permissions` text NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_group_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_user_groups`
--

LOCK TABLES `sws_user_groups` WRITE;
/*!40000 ALTER TABLE `sws_user_groups` DISABLE KEYS */;
INSERT INTO `sws_user_groups` VALUES
(1,'Administrator','[\"menu-dashboard\",\"menu-info\",\"menu-page\",\"menu-post\",\"menu-general\",\"menu-catalog\",\"menu-product\",\"menu-unit\",\"menu-customer\",\"menu-management\",\"menu-user\",\"menu-usergroup\",\"menu-setting\",\"menu-config\",\"menu-design\",\"menu-update\",\"menu-promotion\",\"menu-email\",\"menu-mailtemplate\",\"menu-mailbroadcast\",\"menu-contact\",\"menu-activity-log\"]','2026-02-16 02:46:44',NULL),
(5,'Supervisor','[\"menu-dashboard\",\"menu-general\",\"menu-catalog\",\"menu-product\",\"menu-unit\",\"menu-customer\",\"menu-setting\",\"menu-promotion\",\"menu-email\",\"menu-mailtemplate\"]','2026-02-16 01:16:28','2025-10-31 00:20:49'),
(6,'Author','[\"menu-dashboard\",\"menu-info\",\"menu-page\",\"menu-post\"]','2025-10-31 02:20:02','2025-10-31 02:20:02');
/*!40000 ALTER TABLE `sws_user_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sws_users`
--

DROP TABLE IF EXISTS `sws_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_users` (
  `user_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_name` varchar(191) NOT NULL,
  `full_name` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `phone` varchar(191) DEFAULT NULL,
  `password` varchar(1500) DEFAULT NULL,
  `user_group_id` int(11) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `status` int(1) DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `sws_users_email_unique` (`email`),
  UNIQUE KEY `sws_users_phone_unique` (`phone`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_users`
--

LOCK TABLES `sws_users` WRITE;
/*!40000 ALTER TABLE `sws_users` DISABLE KEYS */;
INSERT INTO `sws_users` VALUES
(1,'salimware99','Salimware Solution','salimwaresolution@gmail.com','08984599966','$2y$10$48qiwOwyIOVzPMC4g8WuteckEXcW7FijFtO1aRxkdmBvqMrwzGTSW',1,'admin','uploads/images/default/general/owner.jpg',1,'mQemi5u8KVMj5nwFbvkpyFXNSYUrH6r79EUEw8Ry0jErlPDV5BzVGrfwhTCH','2025-01-19 02:40:23','2026-02-16 00:03:44'),
(7,'super99','Supervisor Kita','supervisor@mail.com',NULL,'$2y$10$F.sqAgMhMlBcigY6K8gsFugIWBIxAhByW8vNoxr4U61ZO8MxELI.2',5,'admin','uploads/images/default/general/wa.png',1,'JkChwxL9lv7JNJMOAZT8UL0TSsTt4HsHCwa4ZqYdXp8XpXGCDAs3GN51salV','2025-10-31 00:44:47','2025-10-31 01:24:42'),
(8,'fitrah01','fa','fa@mail.com',NULL,'$2y$10$iGvsdEkJ4.CDjJLs/xyyOeyhGCXAwjWp8KRTlcxBehPVHmEUOEv7u',5,'admin','uploads/images/default/general/hot-tea.jpg',1,NULL,'2025-10-31 02:17:08','2026-02-16 01:20:57'),
(9,'gani80','ga','ga@mail.com',NULL,'$2y$10$d574r8bC4y3YonGT8oXxFu2AvkH1ADH5wmU2MdkebwTkgc9x9iCji',6,'admin',NULL,1,'2ncoc9d6DiOXeIZtFGoBcv8hPWfm3fPXvNnKPnJaCehgIzfZexV3wWvdUfET','2025-10-31 02:18:23','2026-02-16 01:20:42');
/*!40000 ALTER TABLE `sws_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'salimapps'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-11-03 16:24:54
