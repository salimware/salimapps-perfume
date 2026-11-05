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
) ENGINE=InnoDB AUTO_INCREMENT=1317 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
(176,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 02:23:50','2026-11-03 02:23:50'),
(177,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:35','2026-11-03 02:41:35'),
(178,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":112}','127.0.0.1','Symfony','2026-11-03 02:41:36','2026-11-03 02:41:36'),
(179,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":73}','127.0.0.1','Symfony','2026-11-03 02:41:36','2026-11-03 02:41:36'),
(180,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 73',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:36','2026-11-03 02:41:36'),
(181,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:36','2026-11-03 02:41:36'),
(182,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:37','2026-11-03 02:41:37'),
(183,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:37','2026-11-03 02:41:37'),
(184,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:37','2026-11-03 02:41:37'),
(185,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:39','2026-11-03 02:41:39'),
(186,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":114}','127.0.0.1','Symfony','2026-11-03 02:41:39','2026-11-03 02:41:39'),
(187,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":74}','127.0.0.1','Symfony','2026-11-03 02:41:39','2026-11-03 02:41:39'),
(188,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 43 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:40','2026-11-03 02:41:40'),
(189,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 43',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:40','2026-11-03 02:41:40'),
(190,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:41','2026-11-03 02:41:41'),
(191,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:41','2026-11-03 02:41:41'),
(192,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:41','2026-11-03 02:41:41'),
(193,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:42','2026-11-03 02:41:42'),
(195,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:41:42','2026-11-03 02:41:42'),
(196,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:31','2026-11-03 02:42:31'),
(197,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":115}','127.0.0.1','Symfony','2026-11-03 02:42:31','2026-11-03 02:42:31'),
(198,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":75}','127.0.0.1','Symfony','2026-11-03 02:42:31','2026-11-03 02:42:31'),
(199,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 75',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:31','2026-11-03 02:42:31'),
(200,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:31','2026-11-03 02:42:31'),
(201,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:32','2026-11-03 02:42:32'),
(202,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:32','2026-11-03 02:42:32'),
(203,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:32','2026-11-03 02:42:32'),
(204,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:34','2026-11-03 02:42:34'),
(205,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":117}','127.0.0.1','Symfony','2026-11-03 02:42:35','2026-11-03 02:42:35'),
(206,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":76}','127.0.0.1','Symfony','2026-11-03 02:42:35','2026-11-03 02:42:35'),
(207,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 46 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:35','2026-11-03 02:42:35'),
(208,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 46',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:35','2026-11-03 02:42:35'),
(209,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:36','2026-11-03 02:42:36'),
(210,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:36','2026-11-03 02:42:36'),
(211,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:36','2026-11-03 02:42:36'),
(212,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:37','2026-11-03 02:42:37'),
(214,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:42:38','2026-11-03 02:42:38'),
(215,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:55:57','2026-11-03 02:55:57'),
(216,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:55:57','2026-11-03 02:55:57'),
(217,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:09','2026-11-03 02:56:09'),
(218,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":118}','127.0.0.1','Symfony','2026-11-03 02:56:10','2026-11-03 02:56:10'),
(219,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":77}','127.0.0.1','Symfony','2026-11-03 02:56:10','2026-11-03 02:56:10'),
(220,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 77',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:10','2026-11-03 02:56:10'),
(221,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:10','2026-11-03 02:56:10'),
(222,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:11','2026-11-03 02:56:11'),
(223,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:11','2026-11-03 02:56:11'),
(224,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:11','2026-11-03 02:56:11'),
(225,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:13','2026-11-03 02:56:13'),
(226,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":120}','127.0.0.1','Symfony','2026-11-03 02:56:14','2026-11-03 02:56:14'),
(227,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":78}','127.0.0.1','Symfony','2026-11-03 02:56:14','2026-11-03 02:56:14'),
(228,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 49 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:15','2026-11-03 02:56:15'),
(229,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 49',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:16','2026-11-03 02:56:16'),
(230,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:16','2026-11-03 02:56:16'),
(231,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:16','2026-11-03 02:56:16'),
(232,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:16','2026-11-03 02:56:16'),
(233,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:17','2026-11-03 02:56:17'),
(235,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (4) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:18','2026-11-03 02:56:18'),
(236,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:18','2026-11-03 02:56:18'),
(237,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 02:56:18','2026-11-03 02:56:18'),
(238,1,'salimwaresolution@gmail.com','logout','auth','Pengguna \"salimware99\" melakukan logout.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 18:18:49','2026-11-03 18:18:49'),
(239,1,'salimwaresolution@gmail.com','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 18:21:00','2026-11-03 18:21:00'),
(240,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:31','2026-11-03 18:38:31'),
(241,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:31','2026-11-03 18:38:31'),
(242,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:41','2026-11-03 18:38:41'),
(243,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":121}','127.0.0.1','Symfony','2026-11-03 18:38:41','2026-11-03 18:38:41'),
(244,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":79}','127.0.0.1','Symfony','2026-11-03 18:38:41','2026-11-03 18:38:41'),
(245,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 79',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:41','2026-11-03 18:38:41'),
(246,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:41','2026-11-03 18:38:41'),
(247,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:42','2026-11-03 18:38:42'),
(248,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:42','2026-11-03 18:38:42'),
(249,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:42','2026-11-03 18:38:42'),
(250,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:44','2026-11-03 18:38:44'),
(251,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":123}','127.0.0.1','Symfony','2026-11-03 18:38:44','2026-11-03 18:38:44'),
(252,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":80}','127.0.0.1','Symfony','2026-11-03 18:38:44','2026-11-03 18:38:44'),
(253,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 52 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:45','2026-11-03 18:38:45'),
(254,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 52',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:45','2026-11-03 18:38:45'),
(255,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:45','2026-11-03 18:38:45'),
(256,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:46','2026-11-03 18:38:46'),
(257,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:46','2026-11-03 18:38:46'),
(258,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:46','2026-11-03 18:38:46'),
(260,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:47','2026-11-03 18:38:47'),
(261,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:48','2026-11-03 18:38:48'),
(262,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 18:38:48','2026-11-03 18:38:48'),
(263,1,'salimwaresolution@gmail.com','logout','auth','Pengguna \"salimware99\" melakukan logout.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 18:45:06','2026-11-03 18:45:06'),
(264,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:42','2026-11-03 19:07:42'),
(265,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":124}','127.0.0.1','Symfony','2026-11-03 19:07:42','2026-11-03 19:07:42'),
(266,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":81}','127.0.0.1','Symfony','2026-11-03 19:07:43','2026-11-03 19:07:43'),
(267,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 81',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:43','2026-11-03 19:07:43'),
(268,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:43','2026-11-03 19:07:43'),
(269,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:44','2026-11-03 19:07:44'),
(270,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:44','2026-11-03 19:07:44'),
(271,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:44','2026-11-03 19:07:44'),
(272,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:45','2026-11-03 19:07:45'),
(273,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":126}','127.0.0.1','Symfony','2026-11-03 19:07:46','2026-11-03 19:07:46'),
(274,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":82}','127.0.0.1','Symfony','2026-11-03 19:07:46','2026-11-03 19:07:46'),
(275,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 55 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:46','2026-11-03 19:07:46'),
(276,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 55',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:46','2026-11-03 19:07:46'),
(277,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:47','2026-11-03 19:07:47'),
(278,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:47','2026-11-03 19:07:47'),
(279,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:47','2026-11-03 19:07:47'),
(280,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:47','2026-11-03 19:07:47'),
(282,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:48','2026-11-03 19:07:48'),
(283,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:49','2026-11-03 19:07:49'),
(284,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:07:49','2026-11-03 19:07:49'),
(285,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:47','2026-11-03 19:18:47'),
(286,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":127}','127.0.0.1','Symfony','2026-11-03 19:18:47','2026-11-03 19:18:47'),
(287,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":83}','127.0.0.1','Symfony','2026-11-03 19:18:47','2026-11-03 19:18:47'),
(288,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 83',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:47','2026-11-03 19:18:47'),
(289,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:47','2026-11-03 19:18:47'),
(290,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:48','2026-11-03 19:18:48'),
(291,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:48','2026-11-03 19:18:48'),
(292,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:48','2026-11-03 19:18:48'),
(293,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:50','2026-11-03 19:18:50'),
(294,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":129}','127.0.0.1','Symfony','2026-11-03 19:18:50','2026-11-03 19:18:50'),
(295,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":84}','127.0.0.1','Symfony','2026-11-03 19:18:50','2026-11-03 19:18:50'),
(296,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 58 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:52','2026-11-03 19:18:52'),
(297,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 58',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:52','2026-11-03 19:18:52'),
(298,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:52','2026-11-03 19:18:52'),
(299,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:52','2026-11-03 19:18:52'),
(300,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:52','2026-11-03 19:18:52'),
(301,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:53','2026-11-03 19:18:53'),
(303,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:54','2026-11-03 19:18:54'),
(304,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:54','2026-11-03 19:18:54'),
(305,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 19:18:54','2026-11-03 19:18:54'),
(306,1,'salimwaresolution@gmail.com','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 19:24:54','2026-11-03 19:24:54'),
(307,1,'salimwaresolution@gmail.com','logout','auth','Pengguna \"salimware99\" melakukan logout.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 19:25:40','2026-11-03 19:25:40'),
(308,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:16','2026-11-03 20:25:16'),
(309,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":130}','127.0.0.1','Symfony','2026-11-03 20:25:16','2026-11-03 20:25:16'),
(310,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":85}','127.0.0.1','Symfony','2026-11-03 20:25:16','2026-11-03 20:25:16'),
(311,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 85',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:16','2026-11-03 20:25:16'),
(312,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:16','2026-11-03 20:25:16'),
(313,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:17','2026-11-03 20:25:17'),
(314,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:17','2026-11-03 20:25:17'),
(315,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:17','2026-11-03 20:25:17'),
(316,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:19','2026-11-03 20:25:19'),
(317,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":132}','127.0.0.1','Symfony','2026-11-03 20:25:19','2026-11-03 20:25:19'),
(318,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":86}','127.0.0.1','Symfony','2026-11-03 20:25:20','2026-11-03 20:25:20'),
(319,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 61 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:20','2026-11-03 20:25:20'),
(320,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 61',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:20','2026-11-03 20:25:20'),
(321,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:20','2026-11-03 20:25:20'),
(322,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:21','2026-11-03 20:25:21'),
(323,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:21','2026-11-03 20:25:21'),
(324,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:21','2026-11-03 20:25:21'),
(326,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:22','2026-11-03 20:25:22'),
(327,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:23','2026-11-03 20:25:23'),
(328,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 20:25:23','2026-11-03 20:25:23'),
(329,1,'salimwaresolution@gmail.com','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 20:45:22','2026-11-03 20:45:22'),
(330,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 20:45:39','2026-11-03 20:45:39'),
(331,1,'salimwaresolution@gmail.com','logout','auth','Pengguna \"salimware99\" melakukan logout.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 20:45:48','2026-11-03 20:45:48'),
(332,1,'salimwaresolution@gmail.com','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 20:45:54','2026-11-03 20:45:54'),
(333,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:03','2026-11-03 21:03:03'),
(334,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:15','2026-11-03 21:03:15'),
(335,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":133}','127.0.0.1','Symfony','2026-11-03 21:03:15','2026-11-03 21:03:15'),
(336,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":87}','127.0.0.1','Symfony','2026-11-03 21:03:15','2026-11-03 21:03:15'),
(337,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 87',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:15','2026-11-03 21:03:15'),
(338,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:16','2026-11-03 21:03:16'),
(339,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:17','2026-11-03 21:03:17'),
(340,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:17','2026-11-03 21:03:17'),
(341,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:17','2026-11-03 21:03:17'),
(342,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:18','2026-11-03 21:03:18'),
(343,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":135}','127.0.0.1','Symfony','2026-11-03 21:03:19','2026-11-03 21:03:19'),
(344,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":88}','127.0.0.1','Symfony','2026-11-03 21:03:19','2026-11-03 21:03:19'),
(345,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 64 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:20','2026-11-03 21:03:20'),
(346,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 64',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:20','2026-11-03 21:03:20'),
(347,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:21','2026-11-03 21:03:21'),
(348,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:21','2026-11-03 21:03:21'),
(349,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:21','2026-11-03 21:03:21'),
(350,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:22','2026-11-03 21:03:22'),
(352,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:23','2026-11-03 21:03:23'),
(353,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:23','2026-11-03 21:03:23'),
(354,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:23','2026-11-03 21:03:23'),
(355,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:03:24','2026-11-03 21:03:24'),
(356,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:37','2026-11-03 21:19:37'),
(357,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":136}','127.0.0.1','Symfony','2026-11-03 21:19:37','2026-11-03 21:19:37'),
(358,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":89}','127.0.0.1','Symfony','2026-11-03 21:19:37','2026-11-03 21:19:37'),
(359,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 89',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:37','2026-11-03 21:19:37'),
(360,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:37','2026-11-03 21:19:37'),
(361,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:38','2026-11-03 21:19:38'),
(362,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:38','2026-11-03 21:19:38'),
(363,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:38','2026-11-03 21:19:38'),
(364,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:41','2026-11-03 21:19:41'),
(365,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":138}','127.0.0.1','Symfony','2026-11-03 21:19:42','2026-11-03 21:19:42'),
(366,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":90}','127.0.0.1','Symfony','2026-11-03 21:19:42','2026-11-03 21:19:42'),
(367,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 67 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:43','2026-11-03 21:19:43'),
(368,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 67',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:43','2026-11-03 21:19:43'),
(369,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:43','2026-11-03 21:19:43'),
(370,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:44','2026-11-03 21:19:44'),
(371,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:44','2026-11-03 21:19:44'),
(372,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:44','2026-11-03 21:19:44'),
(374,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:45','2026-11-03 21:19:45'),
(375,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:45','2026-11-03 21:19:45'),
(376,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:45','2026-11-03 21:19:45'),
(377,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:19:46','2026-11-03 21:19:46'),
(378,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 21:24:36','2026-11-03 21:24:36'),
(379,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:51','2026-11-03 21:55:51'),
(380,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":139}','127.0.0.1','Symfony','2026-11-03 21:55:51','2026-11-03 21:55:51'),
(381,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":91}','127.0.0.1','Symfony','2026-11-03 21:55:51','2026-11-03 21:55:51'),
(382,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 91',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:51','2026-11-03 21:55:51'),
(383,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:51','2026-11-03 21:55:51'),
(384,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:52','2026-11-03 21:55:52'),
(385,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:52','2026-11-03 21:55:52'),
(386,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:52','2026-11-03 21:55:52'),
(387,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:54','2026-11-03 21:55:54'),
(388,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":141}','127.0.0.1','Symfony','2026-11-03 21:55:55','2026-11-03 21:55:55'),
(389,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":92}','127.0.0.1','Symfony','2026-11-03 21:55:55','2026-11-03 21:55:55'),
(390,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 70 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:55','2026-11-03 21:55:55'),
(391,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 70',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:55','2026-11-03 21:55:55'),
(392,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:56','2026-11-03 21:55:56'),
(393,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:56','2026-11-03 21:55:56'),
(394,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:56','2026-11-03 21:55:56'),
(395,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:56','2026-11-03 21:55:56'),
(397,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:58','2026-11-03 21:55:58'),
(398,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:58','2026-11-03 21:55:58'),
(399,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:58','2026-11-03 21:55:58'),
(400,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 21:55:59','2026-11-03 21:55:59'),
(401,1,'salimwaresolution@gmail.com','logout','auth','Pengguna \"salimware99\" melakukan logout.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 23:11:48','2026-11-03 23:11:48'),
(402,1,'salimwaresolution@gmail.com','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 23:12:01','2026-11-03 23:12:01'),
(403,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:40','2026-11-03 23:13:40'),
(404,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":142}','127.0.0.1','Symfony','2026-11-03 23:13:40','2026-11-03 23:13:40'),
(405,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":93}','127.0.0.1','Symfony','2026-11-03 23:13:41','2026-11-03 23:13:41'),
(406,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 93',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:41','2026-11-03 23:13:41'),
(407,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:41','2026-11-03 23:13:41'),
(408,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:42','2026-11-03 23:13:42'),
(409,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:42','2026-11-03 23:13:42'),
(410,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:42','2026-11-03 23:13:42'),
(411,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:43','2026-11-03 23:13:43'),
(412,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":144}','127.0.0.1','Symfony','2026-11-03 23:13:44','2026-11-03 23:13:44'),
(413,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":94}','127.0.0.1','Symfony','2026-11-03 23:13:45','2026-11-03 23:13:45'),
(414,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 73 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:45','2026-11-03 23:13:45'),
(415,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 73',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:45','2026-11-03 23:13:45'),
(416,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:46','2026-11-03 23:13:46'),
(417,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:46','2026-11-03 23:13:46'),
(418,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:46','2026-11-03 23:13:46'),
(419,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:47','2026-11-03 23:13:47'),
(421,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:48','2026-11-03 23:13:48'),
(422,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:48','2026-11-03 23:13:48'),
(423,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:48','2026-11-03 23:13:48'),
(424,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:13:50','2026-11-03 23:13:50'),
(425,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-03 23:23:14','2026-11-03 23:23:14'),
(426,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:06','2026-11-03 23:39:06'),
(427,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":145}','127.0.0.1','Symfony','2026-11-03 23:39:06','2026-11-03 23:39:06'),
(428,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":95}','127.0.0.1','Symfony','2026-11-03 23:39:07','2026-11-03 23:39:07'),
(429,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 95',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:07','2026-11-03 23:39:07'),
(430,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:07','2026-11-03 23:39:07'),
(431,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:08','2026-11-03 23:39:08'),
(432,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:08','2026-11-03 23:39:08'),
(433,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:08','2026-11-03 23:39:08'),
(434,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:10','2026-11-03 23:39:10'),
(435,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":147}','127.0.0.1','Symfony','2026-11-03 23:39:11','2026-11-03 23:39:11'),
(436,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":96}','127.0.0.1','Symfony','2026-11-03 23:39:11','2026-11-03 23:39:11'),
(437,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 76 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:12','2026-11-03 23:39:12'),
(438,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 76',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:12','2026-11-03 23:39:12'),
(439,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:13','2026-11-03 23:39:13'),
(440,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:13','2026-11-03 23:39:13'),
(441,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:13','2026-11-03 23:39:13'),
(442,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:13','2026-11-03 23:39:13'),
(444,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:15','2026-11-03 23:39:15'),
(445,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:16','2026-11-03 23:39:16'),
(446,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:16','2026-11-03 23:39:16'),
(447,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-03 23:39:17','2026-11-03 23:39:17'),
(448,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 00:05:30','2026-11-04 00:05:30'),
(449,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:20','2026-11-04 00:25:20'),
(450,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":148}','127.0.0.1','Symfony','2026-11-04 00:25:20','2026-11-04 00:25:20'),
(451,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":97}','127.0.0.1','Symfony','2026-11-04 00:25:21','2026-11-04 00:25:21'),
(452,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 97',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:21','2026-11-04 00:25:21'),
(453,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:21','2026-11-04 00:25:21'),
(454,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:22','2026-11-04 00:25:22'),
(455,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:22','2026-11-04 00:25:22'),
(456,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:22','2026-11-04 00:25:22'),
(457,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:25','2026-11-04 00:25:25'),
(458,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":150}','127.0.0.1','Symfony','2026-11-04 00:25:26','2026-11-04 00:25:26'),
(459,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":98}','127.0.0.1','Symfony','2026-11-04 00:25:26','2026-11-04 00:25:26'),
(460,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 79 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:27','2026-11-04 00:25:27'),
(461,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 79',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:27','2026-11-04 00:25:27'),
(462,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:27','2026-11-04 00:25:27'),
(463,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:27','2026-11-04 00:25:27'),
(464,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:27','2026-11-04 00:25:27'),
(465,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:28','2026-11-04 00:25:28'),
(467,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:29','2026-11-04 00:25:29'),
(468,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:30','2026-11-04 00:25:30'),
(469,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:30','2026-11-04 00:25:30'),
(470,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:25:31','2026-11-04 00:25:31'),
(471,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 00:36:13','2026-11-04 00:36:13'),
(472,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:27','2026-11-04 00:48:27'),
(473,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":151}','127.0.0.1','Symfony','2026-11-04 00:48:27','2026-11-04 00:48:27'),
(474,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":99}','127.0.0.1','Symfony','2026-11-04 00:48:27','2026-11-04 00:48:27'),
(475,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 99',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:27','2026-11-04 00:48:27'),
(476,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:28','2026-11-04 00:48:28'),
(477,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:29','2026-11-04 00:48:29'),
(478,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:29','2026-11-04 00:48:29'),
(479,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:29','2026-11-04 00:48:29'),
(480,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:31','2026-11-04 00:48:31'),
(481,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":153}','127.0.0.1','Symfony','2026-11-04 00:48:32','2026-11-04 00:48:32'),
(482,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":100}','127.0.0.1','Symfony','2026-11-04 00:48:32','2026-11-04 00:48:32'),
(483,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 82 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:33','2026-11-04 00:48:33'),
(484,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 82',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:33','2026-11-04 00:48:33'),
(485,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:33','2026-11-04 00:48:33'),
(486,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:33','2026-11-04 00:48:33'),
(487,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:34','2026-11-04 00:48:34'),
(488,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:34','2026-11-04 00:48:34'),
(490,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:35','2026-11-04 00:48:35'),
(491,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:36','2026-11-04 00:48:36'),
(492,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:36','2026-11-04 00:48:36'),
(493,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 00:48:36','2026-11-04 00:48:36'),
(494,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:39','2026-11-04 01:03:39'),
(495,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":154}','127.0.0.1','Symfony','2026-11-04 01:03:39','2026-11-04 01:03:39'),
(496,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":101}','127.0.0.1','Symfony','2026-11-04 01:03:39','2026-11-04 01:03:39'),
(497,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 101',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:39','2026-11-04 01:03:39'),
(498,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:39','2026-11-04 01:03:39'),
(499,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:40','2026-11-04 01:03:40'),
(500,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:40','2026-11-04 01:03:40'),
(501,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:40','2026-11-04 01:03:40'),
(502,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:43','2026-11-04 01:03:43'),
(503,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":156}','127.0.0.1','Symfony','2026-11-04 01:03:44','2026-11-04 01:03:44'),
(504,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":102}','127.0.0.1','Symfony','2026-11-04 01:03:44','2026-11-04 01:03:44'),
(505,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 85 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:45','2026-11-04 01:03:45'),
(506,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 85',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:45','2026-11-04 01:03:45'),
(507,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:45','2026-11-04 01:03:45'),
(508,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:45','2026-11-04 01:03:45'),
(509,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:45','2026-11-04 01:03:45'),
(510,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:46','2026-11-04 01:03:46'),
(512,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:47','2026-11-04 01:03:47'),
(513,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:47','2026-11-04 01:03:47'),
(514,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:47','2026-11-04 01:03:47'),
(515,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:03:48','2026-11-04 01:03:48'),
(516,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:42','2026-11-04 01:31:42'),
(517,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":157}','127.0.0.1','Symfony','2026-11-04 01:31:42','2026-11-04 01:31:42'),
(518,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":103}','127.0.0.1','Symfony','2026-11-04 01:31:42','2026-11-04 01:31:42'),
(519,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 103',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:42','2026-11-04 01:31:42'),
(520,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:43','2026-11-04 01:31:43'),
(521,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:44','2026-11-04 01:31:44'),
(522,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:44','2026-11-04 01:31:44'),
(523,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:44','2026-11-04 01:31:44'),
(524,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:47','2026-11-04 01:31:47'),
(525,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":159}','127.0.0.1','Symfony','2026-11-04 01:31:48','2026-11-04 01:31:48'),
(526,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":104}','127.0.0.1','Symfony','2026-11-04 01:31:48','2026-11-04 01:31:48'),
(527,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 88 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:50','2026-11-04 01:31:50'),
(528,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 88',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:50','2026-11-04 01:31:50'),
(529,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:50','2026-11-04 01:31:50'),
(530,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:51','2026-11-04 01:31:51'),
(531,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:51','2026-11-04 01:31:51'),
(532,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:53','2026-11-04 01:31:53'),
(534,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:54','2026-11-04 01:31:54'),
(535,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:54','2026-11-04 01:31:54'),
(536,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:54','2026-11-04 01:31:54'),
(537,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:31:55','2026-11-04 01:31:55'),
(538,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 01:32:36','2026-11-04 01:32:36'),
(539,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:18','2026-11-04 01:45:18'),
(540,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":160}','127.0.0.1','Symfony','2026-11-04 01:45:18','2026-11-04 01:45:18'),
(541,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":105}','127.0.0.1','Symfony','2026-11-04 01:45:18','2026-11-04 01:45:18'),
(542,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 105',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:18','2026-11-04 01:45:18'),
(543,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:19','2026-11-04 01:45:19'),
(544,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:21','2026-11-04 01:45:21'),
(545,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:21','2026-11-04 01:45:21'),
(546,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:21','2026-11-04 01:45:21'),
(547,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:25','2026-11-04 01:45:25'),
(548,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":162}','127.0.0.1','Symfony','2026-11-04 01:45:27','2026-11-04 01:45:27'),
(549,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":106}','127.0.0.1','Symfony','2026-11-04 01:45:27','2026-11-04 01:45:27'),
(550,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 91 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:28','2026-11-04 01:45:28'),
(551,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 91',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:28','2026-11-04 01:45:28'),
(552,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:30','2026-11-04 01:45:30'),
(553,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:31','2026-11-04 01:45:31'),
(554,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:31','2026-11-04 01:45:31'),
(555,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:31','2026-11-04 01:45:31'),
(557,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:35','2026-11-04 01:45:35'),
(558,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:36','2026-11-04 01:45:36'),
(559,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:36','2026-11-04 01:45:36'),
(560,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 01:45:37','2026-11-04 01:45:37'),
(561,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 02:26:56','2026-11-04 02:26:56'),
(562,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 02:27:28','2026-11-04 02:27:28'),
(563,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Ini cuma conoth\"',NULL,'{\"title\":\"Ini cuma conoth\",\"id\":\"3\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 02:36:12','2026-11-04 02:36:12'),
(564,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Merakit Komputer dengan Cepat\"',NULL,'{\"title\":\"Merakit Komputer dengan Cepat\",\"id\":\"2\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 02:36:58','2026-11-04 02:36:58'),
(565,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Merakit Komputer dengan Cepat\"',NULL,'{\"title\":\"Merakit Komputer dengan Cepat\",\"id\":\"2\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 02:39:35','2026-11-04 02:39:35'),
(566,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 02:40:15','2026-11-04 02:40:15'),
(567,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:00','2026-11-04 02:54:00'),
(568,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":163}','127.0.0.1','Symfony','2026-11-04 02:54:01','2026-11-04 02:54:01'),
(569,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":107}','127.0.0.1','Symfony','2026-11-04 02:54:01','2026-11-04 02:54:01'),
(570,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 107',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:01','2026-11-04 02:54:01'),
(571,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:01','2026-11-04 02:54:01'),
(572,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:04','2026-11-04 02:54:04'),
(573,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:04','2026-11-04 02:54:04'),
(574,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:04','2026-11-04 02:54:04'),
(575,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:07','2026-11-04 02:54:07'),
(576,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":165}','127.0.0.1','Symfony','2026-11-04 02:54:07','2026-11-04 02:54:07'),
(577,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":108}','127.0.0.1','Symfony','2026-11-04 02:54:08','2026-11-04 02:54:08'),
(578,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 94 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:10','2026-11-04 02:54:10'),
(579,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 94',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:10','2026-11-04 02:54:10'),
(580,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:11','2026-11-04 02:54:11'),
(581,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:11','2026-11-04 02:54:11'),
(582,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:11','2026-11-04 02:54:11'),
(583,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:12','2026-11-04 02:54:12'),
(585,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (7) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:13','2026-11-04 02:54:13'),
(586,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:15','2026-11-04 02:54:15'),
(587,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:15','2026-11-04 02:54:15'),
(588,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:54:17','2026-11-04 02:54:17'),
(589,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:44','2026-11-04 02:55:44'),
(590,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":166}','127.0.0.1','Symfony','2026-11-04 02:55:44','2026-11-04 02:55:44'),
(591,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":109}','127.0.0.1','Symfony','2026-11-04 02:55:44','2026-11-04 02:55:44'),
(592,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 109',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:44','2026-11-04 02:55:44'),
(593,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:45','2026-11-04 02:55:45'),
(594,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:48','2026-11-04 02:55:48'),
(595,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:48','2026-11-04 02:55:48'),
(596,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:48','2026-11-04 02:55:48'),
(597,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:51','2026-11-04 02:55:51'),
(598,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":168}','127.0.0.1','Symfony','2026-11-04 02:55:51','2026-11-04 02:55:51'),
(599,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":110}','127.0.0.1','Symfony','2026-11-04 02:55:52','2026-11-04 02:55:52'),
(600,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 97 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:53','2026-11-04 02:55:53'),
(601,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 97',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:53','2026-11-04 02:55:53'),
(602,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:54','2026-11-04 02:55:54'),
(603,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:54','2026-11-04 02:55:54'),
(604,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:54','2026-11-04 02:55:54'),
(605,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:55','2026-11-04 02:55:55'),
(607,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:58','2026-11-04 02:55:58'),
(608,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:58','2026-11-04 02:55:58'),
(609,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:55:58','2026-11-04 02:55:58'),
(610,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 02:56:00','2026-11-04 02:56:00'),
(611,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 18:39:38','2026-11-04 18:39:38'),
(612,1,'salimwaresolution@gmail.com','update','section','Memperbarui section beranda \"Promo Spesial SalimApps\" (ID: 280, Tipe: cta)',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 18:40:04','2026-11-04 18:40:04'),
(613,1,'salimwaresolution@gmail.com','delete','section','Menghapus section beranda ID: 280',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 18:40:32','2026-11-04 18:40:32'),
(614,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 18:40:39','2026-11-04 18:40:39'),
(615,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:17','2026-11-04 18:58:17'),
(616,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":169}','127.0.0.1','Symfony','2026-11-04 18:58:17','2026-11-04 18:58:17'),
(617,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":112}','127.0.0.1','Symfony','2026-11-04 18:58:17','2026-11-04 18:58:17'),
(618,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 112',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:17','2026-11-04 18:58:17'),
(619,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:18','2026-11-04 18:58:18'),
(620,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:18','2026-11-04 18:58:18'),
(621,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:18','2026-11-04 18:58:18'),
(622,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:18','2026-11-04 18:58:18'),
(623,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:20','2026-11-04 18:58:20'),
(624,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":171}','127.0.0.1','Symfony','2026-11-04 18:58:21','2026-11-04 18:58:21'),
(625,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":113}','127.0.0.1','Symfony','2026-11-04 18:58:21','2026-11-04 18:58:21'),
(626,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 100 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:22','2026-11-04 18:58:22'),
(627,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 100',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:22','2026-11-04 18:58:22'),
(628,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:22','2026-11-04 18:58:22'),
(629,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:23','2026-11-04 18:58:23'),
(630,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:23','2026-11-04 18:58:23'),
(631,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:23','2026-11-04 18:58:23'),
(633,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:24','2026-11-04 18:58:24'),
(634,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:25','2026-11-04 18:58:25'),
(635,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:25','2026-11-04 18:58:25'),
(636,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 18:58:25','2026-11-04 18:58:25'),
(637,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 19:15:39','2026-11-04 19:15:39'),
(638,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:01','2026-11-04 19:17:01'),
(639,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":172}','127.0.0.1','Symfony','2026-11-04 19:17:01','2026-11-04 19:17:01'),
(640,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":114}','127.0.0.1','Symfony','2026-11-04 19:17:01','2026-11-04 19:17:01'),
(641,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 114',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:01','2026-11-04 19:17:01'),
(642,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:02','2026-11-04 19:17:02'),
(643,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:03','2026-11-04 19:17:03'),
(644,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:03','2026-11-04 19:17:03'),
(645,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:03','2026-11-04 19:17:03'),
(646,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:05','2026-11-04 19:17:05'),
(647,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":174}','127.0.0.1','Symfony','2026-11-04 19:17:06','2026-11-04 19:17:06'),
(648,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":115}','127.0.0.1','Symfony','2026-11-04 19:17:06','2026-11-04 19:17:06'),
(649,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 103 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:07','2026-11-04 19:17:07'),
(650,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 103',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:07','2026-11-04 19:17:07'),
(651,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:08','2026-11-04 19:17:08'),
(652,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:08','2026-11-04 19:17:08'),
(653,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:08','2026-11-04 19:17:08'),
(654,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:09','2026-11-04 19:17:09'),
(656,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:11','2026-11-04 19:17:11'),
(657,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:12','2026-11-04 19:17:12'),
(658,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:12','2026-11-04 19:17:12'),
(659,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:17:12','2026-11-04 19:17:12'),
(660,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:42','2026-11-04 19:30:42'),
(661,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":175}','127.0.0.1','Symfony','2026-11-04 19:30:43','2026-11-04 19:30:43'),
(662,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":116}','127.0.0.1','Symfony','2026-11-04 19:30:43','2026-11-04 19:30:43'),
(663,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 116',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:43','2026-11-04 19:30:43'),
(664,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:43','2026-11-04 19:30:43'),
(665,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:44','2026-11-04 19:30:44'),
(666,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:44','2026-11-04 19:30:44'),
(667,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:44','2026-11-04 19:30:44'),
(668,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:46','2026-11-04 19:30:46'),
(669,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":177}','127.0.0.1','Symfony','2026-11-04 19:30:46','2026-11-04 19:30:46'),
(670,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":117}','127.0.0.1','Symfony','2026-11-04 19:30:46','2026-11-04 19:30:46'),
(671,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 106 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:47','2026-11-04 19:30:47'),
(672,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 106',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:47','2026-11-04 19:30:47'),
(673,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:47','2026-11-04 19:30:47'),
(674,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:48','2026-11-04 19:30:48'),
(675,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:48','2026-11-04 19:30:48'),
(676,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:49','2026-11-04 19:30:49'),
(678,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:49','2026-11-04 19:30:49'),
(679,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:50','2026-11-04 19:30:50'),
(680,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:50','2026-11-04 19:30:50'),
(681,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:30:51','2026-11-04 19:30:51'),
(682,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:39','2026-11-04 19:38:39'),
(683,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":178}','127.0.0.1','Symfony','2026-11-04 19:38:39','2026-11-04 19:38:39'),
(684,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":118}','127.0.0.1','Symfony','2026-11-04 19:38:39','2026-11-04 19:38:39'),
(685,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 118',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:39','2026-11-04 19:38:39'),
(686,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:40','2026-11-04 19:38:40'),
(687,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:42','2026-11-04 19:38:42'),
(688,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:42','2026-11-04 19:38:42'),
(689,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:42','2026-11-04 19:38:42'),
(690,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:45','2026-11-04 19:38:45'),
(691,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":180}','127.0.0.1','Symfony','2026-11-04 19:38:46','2026-11-04 19:38:46'),
(692,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":119}','127.0.0.1','Symfony','2026-11-04 19:38:46','2026-11-04 19:38:46'),
(693,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 109 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:47','2026-11-04 19:38:47'),
(694,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 109',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:47','2026-11-04 19:38:47'),
(695,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:48','2026-11-04 19:38:48'),
(696,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:48','2026-11-04 19:38:48'),
(697,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:48','2026-11-04 19:38:48'),
(698,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:50','2026-11-04 19:38:50'),
(700,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:52','2026-11-04 19:38:52'),
(701,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:53','2026-11-04 19:38:53'),
(702,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:53','2026-11-04 19:38:53'),
(703,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 19:38:53','2026-11-04 19:38:53'),
(704,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:53:58','2026-11-04 20:53:58'),
(705,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:12','2026-11-04 20:54:12'),
(706,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":181}','127.0.0.1','Symfony','2026-11-04 20:54:12','2026-11-04 20:54:12'),
(707,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":120}','127.0.0.1','Symfony','2026-11-04 20:54:13','2026-11-04 20:54:13'),
(708,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 120',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:13','2026-11-04 20:54:13'),
(709,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:13','2026-11-04 20:54:13'),
(710,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:14','2026-11-04 20:54:14'),
(711,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:14','2026-11-04 20:54:14'),
(712,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:14','2026-11-04 20:54:14'),
(713,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:16','2026-11-04 20:54:16'),
(714,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":183}','127.0.0.1','Symfony','2026-11-04 20:54:16','2026-11-04 20:54:16'),
(715,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":121}','127.0.0.1','Symfony','2026-11-04 20:54:16','2026-11-04 20:54:16'),
(716,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 112 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:17','2026-11-04 20:54:17'),
(717,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 112',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:17','2026-11-04 20:54:17'),
(718,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:17','2026-11-04 20:54:17'),
(719,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:18','2026-11-04 20:54:18'),
(720,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:18','2026-11-04 20:54:18'),
(721,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:18','2026-11-04 20:54:18'),
(722,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:19','2026-11-04 20:54:19'),
(724,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:20','2026-11-04 20:54:20'),
(725,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:20','2026-11-04 20:54:20'),
(726,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:20','2026-11-04 20:54:20'),
(727,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 20:54:21','2026-11-04 20:54:21'),
(728,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:02:45','2026-11-04 21:02:45'),
(729,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Mitra\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:04:34','2026-11-04 21:04:34'),
(730,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:04:47','2026-11-04 21:04:47'),
(731,1,'salimwaresolution@gmail.com','update','section','Memperbarui section beranda \"Klien & Mitra\" (ID: 317, Tipe: clients)',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:05:51','2026-11-04 21:05:51'),
(732,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:36','2026-11-04 21:09:36'),
(733,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:50','2026-11-04 21:09:50'),
(734,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":184}','127.0.0.1','Symfony','2026-11-04 21:09:50','2026-11-04 21:09:50'),
(735,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":122}','127.0.0.1','Symfony','2026-11-04 21:09:51','2026-11-04 21:09:51'),
(736,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 122',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:51','2026-11-04 21:09:51'),
(737,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:51','2026-11-04 21:09:51'),
(738,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:52','2026-11-04 21:09:52'),
(739,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:52','2026-11-04 21:09:52'),
(740,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:52','2026-11-04 21:09:52'),
(741,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:53','2026-11-04 21:09:53'),
(742,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":186}','127.0.0.1','Symfony','2026-11-04 21:09:54','2026-11-04 21:09:54'),
(743,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":123}','127.0.0.1','Symfony','2026-11-04 21:09:54','2026-11-04 21:09:54'),
(744,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 115 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:55','2026-11-04 21:09:55'),
(745,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 115',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:55','2026-11-04 21:09:55'),
(746,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:55','2026-11-04 21:09:55'),
(747,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:55','2026-11-04 21:09:55'),
(748,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:55','2026-11-04 21:09:55'),
(749,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:56','2026-11-04 21:09:56'),
(750,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:57','2026-11-04 21:09:57'),
(752,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:58','2026-11-04 21:09:58'),
(753,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:58','2026-11-04 21:09:58'),
(754,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:58','2026-11-04 21:09:58'),
(755,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 21:09:59','2026-11-04 21:09:59'),
(756,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:52:58','2026-11-04 21:52:58'),
(757,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:55:11','2026-11-04 21:55:11'),
(758,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:56:00','2026-11-04 21:56:00'),
(759,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 21:56:30','2026-11-04 21:56:30'),
(760,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:36','2026-11-04 22:07:36'),
(761,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":187}','127.0.0.1','Symfony','2026-11-04 22:07:37','2026-11-04 22:07:37'),
(762,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":124}','127.0.0.1','Symfony','2026-11-04 22:07:37','2026-11-04 22:07:37'),
(763,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 124',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:37','2026-11-04 22:07:37'),
(764,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:37','2026-11-04 22:07:37'),
(765,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:38','2026-11-04 22:07:38'),
(766,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:38','2026-11-04 22:07:38'),
(767,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:38','2026-11-04 22:07:38'),
(768,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:40','2026-11-04 22:07:40'),
(769,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":189}','127.0.0.1','Symfony','2026-11-04 22:07:41','2026-11-04 22:07:41'),
(770,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":125}','127.0.0.1','Symfony','2026-11-04 22:07:41','2026-11-04 22:07:41'),
(771,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 118 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:42','2026-11-04 22:07:42'),
(772,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 118',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:42','2026-11-04 22:07:42'),
(773,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:42','2026-11-04 22:07:42'),
(774,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:42','2026-11-04 22:07:42'),
(775,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:42','2026-11-04 22:07:42'),
(776,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:43','2026-11-04 22:07:43'),
(777,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:43','2026-11-04 22:07:43'),
(779,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:44','2026-11-04 22:07:44'),
(780,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:45','2026-11-04 22:07:45'),
(781,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:45','2026-11-04 22:07:45'),
(782,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:07:45','2026-11-04 22:07:45'),
(783,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:07','2026-11-04 22:14:07'),
(784,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":190}','127.0.0.1','Symfony','2026-11-04 22:14:08','2026-11-04 22:14:08'),
(785,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":126}','127.0.0.1','Symfony','2026-11-04 22:14:08','2026-11-04 22:14:08'),
(786,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 126',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:08','2026-11-04 22:14:08'),
(787,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:08','2026-11-04 22:14:08'),
(788,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:09','2026-11-04 22:14:09'),
(789,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:09','2026-11-04 22:14:09'),
(790,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:09','2026-11-04 22:14:09'),
(791,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:10','2026-11-04 22:14:10'),
(792,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":192}','127.0.0.1','Symfony','2026-11-04 22:14:11','2026-11-04 22:14:11'),
(793,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":127}','127.0.0.1','Symfony','2026-11-04 22:14:11','2026-11-04 22:14:11'),
(794,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 121 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:12','2026-11-04 22:14:12'),
(795,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 121',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:12','2026-11-04 22:14:12'),
(796,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:12','2026-11-04 22:14:12'),
(797,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:12','2026-11-04 22:14:12'),
(798,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:12','2026-11-04 22:14:12'),
(799,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:13','2026-11-04 22:14:13'),
(800,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:13','2026-11-04 22:14:13'),
(802,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:14','2026-11-04 22:14:14'),
(803,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:15','2026-11-04 22:14:15'),
(804,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:15','2026-11-04 22:14:15'),
(805,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:14:15','2026-11-04 22:14:15'),
(806,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 22:14:17','2026-11-04 22:14:17'),
(807,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 22:14:17','2026-11-04 22:14:17'),
(808,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 22:15:24','2026-11-04 22:15:24'),
(809,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 22:15:24','2026-11-04 22:15:24'),
(810,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:35','2026-11-04 22:15:35'),
(811,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":193}','127.0.0.1','Symfony','2026-11-04 22:15:35','2026-11-04 22:15:35'),
(812,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":128}','127.0.0.1','Symfony','2026-11-04 22:15:35','2026-11-04 22:15:35'),
(813,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 128',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:35','2026-11-04 22:15:35'),
(814,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:36','2026-11-04 22:15:36'),
(815,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:37','2026-11-04 22:15:37'),
(816,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:37','2026-11-04 22:15:37'),
(817,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:37','2026-11-04 22:15:37'),
(818,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:38','2026-11-04 22:15:38'),
(819,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":195}','127.0.0.1','Symfony','2026-11-04 22:15:39','2026-11-04 22:15:39'),
(820,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":129}','127.0.0.1','Symfony','2026-11-04 22:15:39','2026-11-04 22:15:39'),
(821,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 124 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:40','2026-11-04 22:15:40'),
(822,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 124',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:40','2026-11-04 22:15:40'),
(823,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:40','2026-11-04 22:15:40'),
(824,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:41','2026-11-04 22:15:41'),
(825,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:41','2026-11-04 22:15:41'),
(826,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:41','2026-11-04 22:15:41'),
(827,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:42','2026-11-04 22:15:42'),
(829,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:43','2026-11-04 22:15:43'),
(830,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:43','2026-11-04 22:15:43'),
(831,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:43','2026-11-04 22:15:43'),
(832,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:15:44','2026-11-04 22:15:44'),
(833,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 22:15:45','2026-11-04 22:15:45'),
(834,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 22:15:45','2026-11-04 22:15:45'),
(835,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":130}','127.0.0.1','Symfony','2026-11-04 22:32:50','2026-11-04 22:32:50'),
(836,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:02','2026-11-04 22:33:02'),
(837,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":196}','127.0.0.1','Symfony','2026-11-04 22:33:03','2026-11-04 22:33:03'),
(838,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":132}','127.0.0.1','Symfony','2026-11-04 22:33:03','2026-11-04 22:33:03'),
(839,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 132',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:03','2026-11-04 22:33:03'),
(840,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:03','2026-11-04 22:33:03'),
(841,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:04','2026-11-04 22:33:04'),
(842,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:04','2026-11-04 22:33:04'),
(843,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:04','2026-11-04 22:33:04'),
(844,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:05','2026-11-04 22:33:05'),
(845,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":198}','127.0.0.1','Symfony','2026-11-04 22:33:06','2026-11-04 22:33:06'),
(846,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":133}','127.0.0.1','Symfony','2026-11-04 22:33:06','2026-11-04 22:33:06'),
(847,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 127 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:07','2026-11-04 22:33:07'),
(848,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 127',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:07','2026-11-04 22:33:07'),
(849,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:07','2026-11-04 22:33:07'),
(850,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:07','2026-11-04 22:33:07'),
(851,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:07','2026-11-04 22:33:07'),
(852,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:08','2026-11-04 22:33:08'),
(853,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:09','2026-11-04 22:33:09'),
(855,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:10','2026-11-04 22:33:10'),
(856,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:10','2026-11-04 22:33:10'),
(857,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:10','2026-11-04 22:33:10'),
(858,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 22:33:11','2026-11-04 22:33:11'),
(859,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 22:33:12','2026-11-04 22:33:12'),
(860,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 22:33:12','2026-11-04 22:33:12'),
(861,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":134}','127.0.0.1','Symfony','2026-11-04 22:33:13','2026-11-04 22:33:13'),
(862,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":136}','127.0.0.1','Symfony','2026-11-04 23:13:27','2026-11-04 23:13:27'),
(863,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":199}','127.0.0.1','Symfony','2026-11-04 23:13:38','2026-11-04 23:13:38'),
(864,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":138}','127.0.0.1','Symfony','2026-11-04 23:13:38','2026-11-04 23:13:38'),
(865,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":139}','127.0.0.1','Symfony','2026-11-04 23:13:49','2026-11-04 23:13:49'),
(866,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 139',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:13:49','2026-11-04 23:13:49'),
(867,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:03','2026-11-04 23:14:03'),
(868,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":200}','127.0.0.1','Symfony','2026-11-04 23:14:03','2026-11-04 23:14:03'),
(869,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":140}','127.0.0.1','Symfony','2026-11-04 23:14:04','2026-11-04 23:14:04'),
(870,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 140',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:04','2026-11-04 23:14:04'),
(871,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:04','2026-11-04 23:14:04'),
(872,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:05','2026-11-04 23:14:05'),
(873,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:05','2026-11-04 23:14:05'),
(874,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:05','2026-11-04 23:14:05'),
(875,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:06','2026-11-04 23:14:06'),
(876,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":202}','127.0.0.1','Symfony','2026-11-04 23:14:07','2026-11-04 23:14:07'),
(877,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":141}','127.0.0.1','Symfony','2026-11-04 23:14:07','2026-11-04 23:14:07'),
(878,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 130 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:08','2026-11-04 23:14:08'),
(879,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 130',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:08','2026-11-04 23:14:08'),
(880,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:08','2026-11-04 23:14:08'),
(881,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:09','2026-11-04 23:14:09'),
(882,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:09','2026-11-04 23:14:09'),
(883,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:09','2026-11-04 23:14:09'),
(884,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:10','2026-11-04 23:14:10'),
(886,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:11','2026-11-04 23:14:11'),
(887,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:11','2026-11-04 23:14:11'),
(888,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:11','2026-11-04 23:14:11'),
(889,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:14:12','2026-11-04 23:14:12'),
(890,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 23:14:14','2026-11-04 23:14:14'),
(891,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 23:14:14','2026-11-04 23:14:14'),
(892,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":142}','127.0.0.1','Symfony','2026-11-04 23:14:14','2026-11-04 23:14:14'),
(893,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":144}','127.0.0.1','Symfony','2026-11-04 23:19:16','2026-11-04 23:19:16'),
(894,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:29','2026-11-04 23:19:29'),
(895,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":203}','127.0.0.1','Symfony','2026-11-04 23:19:29','2026-11-04 23:19:29'),
(896,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":146}','127.0.0.1','Symfony','2026-11-04 23:19:29','2026-11-04 23:19:29'),
(897,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 146',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:29','2026-11-04 23:19:29'),
(898,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:29','2026-11-04 23:19:29'),
(899,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:30','2026-11-04 23:19:30'),
(900,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:30','2026-11-04 23:19:30'),
(901,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:30','2026-11-04 23:19:30'),
(902,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:33','2026-11-04 23:19:33'),
(903,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":205}','127.0.0.1','Symfony','2026-11-04 23:19:33','2026-11-04 23:19:33'),
(904,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":147}','127.0.0.1','Symfony','2026-11-04 23:19:33','2026-11-04 23:19:33'),
(905,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 133 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:34','2026-11-04 23:19:34'),
(906,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 133',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:34','2026-11-04 23:19:34'),
(907,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:35','2026-11-04 23:19:35'),
(908,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:35','2026-11-04 23:19:35'),
(909,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:35','2026-11-04 23:19:35'),
(910,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:35','2026-11-04 23:19:35'),
(911,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:36','2026-11-04 23:19:36'),
(913,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:37','2026-11-04 23:19:37'),
(914,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:38','2026-11-04 23:19:38'),
(915,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:38','2026-11-04 23:19:38'),
(916,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:19:38','2026-11-04 23:19:38'),
(917,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 23:19:40','2026-11-04 23:19:40'),
(918,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 23:19:40','2026-11-04 23:19:40'),
(919,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":148}','127.0.0.1','Symfony','2026-11-04 23:19:41','2026-11-04 23:19:41'),
(920,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":150}','127.0.0.1','Symfony','2026-11-04 23:28:35','2026-11-04 23:28:35'),
(921,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:46','2026-11-04 23:28:46'),
(922,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":206}','127.0.0.1','Symfony','2026-11-04 23:28:46','2026-11-04 23:28:46'),
(923,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":152}','127.0.0.1','Symfony','2026-11-04 23:28:46','2026-11-04 23:28:46'),
(924,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 152',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:46','2026-11-04 23:28:46'),
(925,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:46','2026-11-04 23:28:46'),
(926,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:47','2026-11-04 23:28:47'),
(927,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:47','2026-11-04 23:28:47'),
(928,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:47','2026-11-04 23:28:47'),
(929,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:49','2026-11-04 23:28:49'),
(930,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":208}','127.0.0.1','Symfony','2026-11-04 23:28:50','2026-11-04 23:28:50'),
(931,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":153}','127.0.0.1','Symfony','2026-11-04 23:28:50','2026-11-04 23:28:50'),
(932,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 136 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:50','2026-11-04 23:28:50'),
(933,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 136',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:50','2026-11-04 23:28:50'),
(934,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:51','2026-11-04 23:28:51'),
(935,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:51','2026-11-04 23:28:51'),
(936,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:51','2026-11-04 23:28:51'),
(937,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:51','2026-11-04 23:28:51'),
(938,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:52','2026-11-04 23:28:52'),
(940,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:53','2026-11-04 23:28:53'),
(941,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:53','2026-11-04 23:28:53'),
(942,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:53','2026-11-04 23:28:53'),
(943,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:28:54','2026-11-04 23:28:54'),
(944,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 23:28:56','2026-11-04 23:28:56'),
(945,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 23:28:56','2026-11-04 23:28:56'),
(946,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":154}','127.0.0.1','Symfony','2026-11-04 23:28:56','2026-11-04 23:28:56'),
(947,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":156}','127.0.0.1','Symfony','2026-11-04 23:36:09','2026-11-04 23:36:09'),
(948,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":158}','127.0.0.1','Symfony','2026-11-04 23:47:37','2026-11-04 23:47:37'),
(949,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:04','2026-11-04 23:49:04'),
(950,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":209}','127.0.0.1','Symfony','2026-11-04 23:49:04','2026-11-04 23:49:04'),
(951,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":160}','127.0.0.1','Symfony','2026-11-04 23:49:04','2026-11-04 23:49:04'),
(952,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 160',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:04','2026-11-04 23:49:04'),
(953,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:05','2026-11-04 23:49:05'),
(954,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:06','2026-11-04 23:49:06'),
(955,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:06','2026-11-04 23:49:06'),
(956,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:06','2026-11-04 23:49:06'),
(957,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:08','2026-11-04 23:49:08'),
(958,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":211}','127.0.0.1','Symfony','2026-11-04 23:49:08','2026-11-04 23:49:08'),
(959,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":161}','127.0.0.1','Symfony','2026-11-04 23:49:09','2026-11-04 23:49:09'),
(960,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 139 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:10','2026-11-04 23:49:10'),
(961,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 139',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:10','2026-11-04 23:49:10'),
(962,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:10','2026-11-04 23:49:10'),
(963,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:11','2026-11-04 23:49:11'),
(964,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:11','2026-11-04 23:49:11'),
(965,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:11','2026-11-04 23:49:11'),
(966,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:12','2026-11-04 23:49:12'),
(968,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:13','2026-11-04 23:49:13'),
(969,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:14','2026-11-04 23:49:14'),
(970,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:14','2026-11-04 23:49:14'),
(971,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-04 23:49:14','2026-11-04 23:49:14'),
(972,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-04 23:49:17','2026-11-04 23:49:17'),
(973,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-04 23:49:17','2026-11-04 23:49:17'),
(974,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":162}','127.0.0.1','Symfony','2026-11-04 23:49:17','2026-11-04 23:49:17'),
(975,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":164}','127.0.0.1','Symfony','2026-11-04 23:55:28','2026-11-04 23:55:28'),
(976,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Artikel Uji Coba Publikasi\"',NULL,'{\"title\":\"Artikel Uji Coba Publikasi\",\"id\":\"111\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-04 23:59:58','2026-11-04 23:59:58'),
(977,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":166}','127.0.0.1','Symfony','2026-11-05 00:07:22','2026-11-05 00:07:22'),
(978,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:37','2026-11-05 00:07:37'),
(979,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":212}','127.0.0.1','Symfony','2026-11-05 00:07:38','2026-11-05 00:07:38'),
(980,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":168}','127.0.0.1','Symfony','2026-11-05 00:07:38','2026-11-05 00:07:38'),
(981,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 168',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:38','2026-11-05 00:07:38'),
(982,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:38','2026-11-05 00:07:38'),
(983,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:39','2026-11-05 00:07:39'),
(984,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:39','2026-11-05 00:07:39'),
(985,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:39','2026-11-05 00:07:39'),
(986,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:41','2026-11-05 00:07:41'),
(987,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":214}','127.0.0.1','Symfony','2026-11-05 00:07:42','2026-11-05 00:07:42'),
(988,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":169}','127.0.0.1','Symfony','2026-11-05 00:07:42','2026-11-05 00:07:42'),
(989,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 142 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:43','2026-11-05 00:07:43'),
(990,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 142',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:43','2026-11-05 00:07:43'),
(991,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:43','2026-11-05 00:07:43'),
(992,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:44','2026-11-05 00:07:44'),
(993,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:44','2026-11-05 00:07:44'),
(994,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:44','2026-11-05 00:07:44'),
(995,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:45','2026-11-05 00:07:45'),
(997,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:46','2026-11-05 00:07:46'),
(998,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:46','2026-11-05 00:07:46'),
(999,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:46','2026-11-05 00:07:46'),
(1000,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:07:47','2026-11-05 00:07:47'),
(1001,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 00:07:48','2026-11-05 00:07:48'),
(1002,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 00:07:48','2026-11-05 00:07:48'),
(1003,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":170}','127.0.0.1','Symfony','2026-11-05 00:07:49','2026-11-05 00:07:49'),
(1004,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Artikel Uji Coba Publikasi\"',NULL,'{\"title\":\"Artikel Uji Coba Publikasi\",\"id\":\"111\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-05 00:17:45','2026-11-05 00:17:45'),
(1005,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\"',NULL,'{\"title\":\"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\",\"id\":172}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-05 00:21:43','2026-11-05 00:21:43'),
(1006,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\"',NULL,'{\"title\":\"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\",\"id\":\"172\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-05 00:22:16','2026-11-05 00:22:16'),
(1007,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\"',NULL,'{\"title\":\"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\",\"id\":\"172\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-05 00:22:58','2026-11-05 00:22:58'),
(1008,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\"',NULL,'{\"title\":\"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\",\"id\":\"172\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-05 00:23:49','2026-11-05 00:23:49'),
(1009,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":173}','127.0.0.1','Symfony','2026-11-05 00:28:45','2026-11-05 00:28:45'),
(1010,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":175}','127.0.0.1','Symfony','2026-11-05 00:32:07','2026-11-05 00:32:07'),
(1011,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:18','2026-11-05 00:32:18'),
(1012,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":215}','127.0.0.1','Symfony','2026-11-05 00:32:19','2026-11-05 00:32:19'),
(1013,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":177}','127.0.0.1','Symfony','2026-11-05 00:32:19','2026-11-05 00:32:19'),
(1014,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 177',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:19','2026-11-05 00:32:19'),
(1015,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:19','2026-11-05 00:32:19'),
(1016,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:20','2026-11-05 00:32:20'),
(1017,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:20','2026-11-05 00:32:20'),
(1018,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:20','2026-11-05 00:32:20'),
(1019,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:22','2026-11-05 00:32:22'),
(1020,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":217}','127.0.0.1','Symfony','2026-11-05 00:32:22','2026-11-05 00:32:22'),
(1021,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":178}','127.0.0.1','Symfony','2026-11-05 00:32:23','2026-11-05 00:32:23'),
(1022,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 145 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:23','2026-11-05 00:32:23'),
(1023,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 145',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:23','2026-11-05 00:32:23'),
(1024,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:24','2026-11-05 00:32:24'),
(1025,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:24','2026-11-05 00:32:24'),
(1026,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:24','2026-11-05 00:32:24'),
(1027,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:25','2026-11-05 00:32:25'),
(1028,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:26','2026-11-05 00:32:26'),
(1030,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:27','2026-11-05 00:32:27'),
(1031,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:27','2026-11-05 00:32:27'),
(1032,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:27','2026-11-05 00:32:27'),
(1033,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:32:28','2026-11-05 00:32:28'),
(1034,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 00:32:29','2026-11-05 00:32:29'),
(1035,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 00:32:29','2026-11-05 00:32:29'),
(1036,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":179}','127.0.0.1','Symfony','2026-11-05 00:32:30','2026-11-05 00:32:30'),
(1037,1,'salimwaresolution@gmail.com','update','post','Memperbarui artikel \"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\"',NULL,'{\"title\":\"Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum\",\"id\":\"172\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-05 00:34:28','2026-11-05 00:34:28'),
(1038,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":218}','127.0.0.1','Symfony','2026-11-05 00:50:11','2026-11-05 00:50:11'),
(1039,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":181}','127.0.0.1','Symfony','2026-11-05 00:50:11','2026-11-05 00:50:11'),
(1040,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 00:50:21','2026-11-05 00:50:21'),
(1041,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 00:50:22','2026-11-05 00:50:22'),
(1042,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":182}','127.0.0.1','Symfony','2026-11-05 00:50:31','2026-11-05 00:50:31'),
(1043,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:42','2026-11-05 00:50:42'),
(1044,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":219}','127.0.0.1','Symfony','2026-11-05 00:50:42','2026-11-05 00:50:42'),
(1045,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":184}','127.0.0.1','Symfony','2026-11-05 00:50:42','2026-11-05 00:50:42'),
(1046,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 184',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:42','2026-11-05 00:50:42'),
(1047,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:43','2026-11-05 00:50:43'),
(1048,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:43','2026-11-05 00:50:43'),
(1049,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:43','2026-11-05 00:50:43'),
(1050,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:43','2026-11-05 00:50:43'),
(1051,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:45','2026-11-05 00:50:45'),
(1052,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":221}','127.0.0.1','Symfony','2026-11-05 00:50:46','2026-11-05 00:50:46'),
(1053,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":185}','127.0.0.1','Symfony','2026-11-05 00:50:46','2026-11-05 00:50:46'),
(1054,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 148 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:47','2026-11-05 00:50:47'),
(1055,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 148',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:47','2026-11-05 00:50:47'),
(1056,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:47','2026-11-05 00:50:47'),
(1057,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:47','2026-11-05 00:50:47'),
(1058,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:47','2026-11-05 00:50:47'),
(1059,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:48','2026-11-05 00:50:48'),
(1060,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:48','2026-11-05 00:50:48'),
(1062,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:49','2026-11-05 00:50:49'),
(1063,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:50','2026-11-05 00:50:50'),
(1064,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:50','2026-11-05 00:50:50'),
(1065,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 00:50:50','2026-11-05 00:50:50'),
(1066,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 00:50:52','2026-11-05 00:50:52'),
(1067,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 00:50:52','2026-11-05 00:50:52'),
(1068,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":186}','127.0.0.1','Symfony','2026-11-05 00:50:52','2026-11-05 00:50:52'),
(1069,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":222}','127.0.0.1','Symfony','2026-11-05 01:09:23','2026-11-05 01:09:23'),
(1070,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":224}','127.0.0.1','Symfony','2026-11-05 01:10:30','2026-11-05 01:10:30'),
(1071,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"224\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:10:30','2026-11-05 01:10:30'),
(1072,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"224\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:10:30','2026-11-05 01:10:30'),
(1073,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:10:56','2026-11-05 01:10:56'),
(1074,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":225}','127.0.0.1','Symfony','2026-11-05 01:10:57','2026-11-05 01:10:57'),
(1075,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":188}','127.0.0.1','Symfony','2026-11-05 01:10:57','2026-11-05 01:10:57'),
(1076,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 188',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:10:57','2026-11-05 01:10:57'),
(1077,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:10:57','2026-11-05 01:10:57'),
(1078,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:10:58','2026-11-05 01:10:58'),
(1079,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:10:58','2026-11-05 01:10:58'),
(1080,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:10:58','2026-11-05 01:10:58'),
(1081,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:00','2026-11-05 01:11:00'),
(1082,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":227}','127.0.0.1','Symfony','2026-11-05 01:11:01','2026-11-05 01:11:01'),
(1083,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":189}','127.0.0.1','Symfony','2026-11-05 01:11:01','2026-11-05 01:11:01'),
(1084,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 151 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:02','2026-11-05 01:11:02'),
(1085,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 151',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:02','2026-11-05 01:11:02'),
(1086,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:02','2026-11-05 01:11:02'),
(1087,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:03','2026-11-05 01:11:03'),
(1088,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:03','2026-11-05 01:11:03'),
(1089,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:03','2026-11-05 01:11:03'),
(1090,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:04','2026-11-05 01:11:04'),
(1092,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:05','2026-11-05 01:11:05'),
(1093,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:06','2026-11-05 01:11:06'),
(1094,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:06','2026-11-05 01:11:06'),
(1095,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:11:06','2026-11-05 01:11:06'),
(1096,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:11:08','2026-11-05 01:11:08'),
(1097,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:11:08','2026-11-05 01:11:08'),
(1098,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":190}','127.0.0.1','Symfony','2026-11-05 01:11:08','2026-11-05 01:11:08'),
(1099,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":228}','127.0.0.1','Symfony','2026-11-05 01:11:09','2026-11-05 01:11:09'),
(1100,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"228\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:11:09','2026-11-05 01:11:09'),
(1101,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"228\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:11:09','2026-11-05 01:11:09'),
(1102,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:15','2026-11-05 01:13:15'),
(1103,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":229}','127.0.0.1','Symfony','2026-11-05 01:13:15','2026-11-05 01:13:15'),
(1104,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":192}','127.0.0.1','Symfony','2026-11-05 01:13:16','2026-11-05 01:13:16'),
(1105,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 192',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:16','2026-11-05 01:13:16'),
(1106,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:16','2026-11-05 01:13:16'),
(1107,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:17','2026-11-05 01:13:17'),
(1108,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:17','2026-11-05 01:13:17'),
(1109,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:17','2026-11-05 01:13:17'),
(1110,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:19','2026-11-05 01:13:19'),
(1111,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":231}','127.0.0.1','Symfony','2026-11-05 01:13:19','2026-11-05 01:13:19'),
(1112,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":193}','127.0.0.1','Symfony','2026-11-05 01:13:20','2026-11-05 01:13:20'),
(1113,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 154 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:21','2026-11-05 01:13:21'),
(1114,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 154',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:21','2026-11-05 01:13:21'),
(1115,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:22','2026-11-05 01:13:22'),
(1116,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:22','2026-11-05 01:13:22'),
(1117,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:22','2026-11-05 01:13:22'),
(1118,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:22','2026-11-05 01:13:22'),
(1119,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:23','2026-11-05 01:13:23'),
(1121,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:24','2026-11-05 01:13:24'),
(1122,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:25','2026-11-05 01:13:25'),
(1123,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:25','2026-11-05 01:13:25'),
(1124,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:13:26','2026-11-05 01:13:26'),
(1125,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:13:27','2026-11-05 01:13:27'),
(1126,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:13:27','2026-11-05 01:13:27'),
(1127,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":194}','127.0.0.1','Symfony','2026-11-05 01:13:28','2026-11-05 01:13:28'),
(1128,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":232}','127.0.0.1','Symfony','2026-11-05 01:13:29','2026-11-05 01:13:29'),
(1129,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"232\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:13:29','2026-11-05 01:13:29'),
(1130,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"232\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:13:29','2026-11-05 01:13:29'),
(1131,1,'salimwaresolution@gmail.com','update','page','Memperbarui halaman \"Visi dan Misi Kami\"',NULL,'{\"title\":\"Visi dan Misi Kami\",\"id\":\"6\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','2026-11-05 01:15:34','2026-11-05 01:15:34'),
(1132,1,'salimwaresolution@gmail.com','create','category','Membuat kategori artikel baru \"Cyber Security & Privacy\"',NULL,'{\"id\":8,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 01:30:53','2026-11-05 01:30:53'),
(1133,1,'salimwaresolution@gmail.com','update','category','Memperbarui kategori artikel \"Cyber Security Modern\"',NULL,'{\"id\":8,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 01:30:53','2026-11-05 01:30:53'),
(1134,1,'salimwaresolution@gmail.com','delete','category','Menghapus kategori artikel ID: 8',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:30:53','2026-11-05 01:30:53'),
(1135,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:07','2026-11-05 01:31:07'),
(1136,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":233}','127.0.0.1','Symfony','2026-11-05 01:31:07','2026-11-05 01:31:07'),
(1137,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":196}','127.0.0.1','Symfony','2026-11-05 01:31:07','2026-11-05 01:31:07'),
(1138,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 196',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:07','2026-11-05 01:31:07'),
(1139,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:08','2026-11-05 01:31:08'),
(1140,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:09','2026-11-05 01:31:09'),
(1141,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:09','2026-11-05 01:31:09'),
(1142,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:09','2026-11-05 01:31:09'),
(1143,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:11','2026-11-05 01:31:11'),
(1144,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":235}','127.0.0.1','Symfony','2026-11-05 01:31:11','2026-11-05 01:31:11'),
(1145,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":197}','127.0.0.1','Symfony','2026-11-05 01:31:11','2026-11-05 01:31:11'),
(1146,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 157 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:13','2026-11-05 01:31:13'),
(1147,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 157',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:13','2026-11-05 01:31:13'),
(1148,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:13','2026-11-05 01:31:13'),
(1149,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:14','2026-11-05 01:31:14'),
(1150,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:14','2026-11-05 01:31:14'),
(1151,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:14','2026-11-05 01:31:14'),
(1152,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:15','2026-11-05 01:31:15'),
(1154,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:16','2026-11-05 01:31:16'),
(1155,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:16','2026-11-05 01:31:16'),
(1156,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:16','2026-11-05 01:31:16'),
(1157,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:17','2026-11-05 01:31:17'),
(1158,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:31:19','2026-11-05 01:31:19'),
(1159,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:31:19','2026-11-05 01:31:19'),
(1160,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":198}','127.0.0.1','Symfony','2026-11-05 01:31:19','2026-11-05 01:31:19'),
(1161,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":236}','127.0.0.1','Symfony','2026-11-05 01:31:20','2026-11-05 01:31:20'),
(1162,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"236\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:31:20','2026-11-05 01:31:20'),
(1163,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"236\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:31:20','2026-11-05 01:31:20'),
(1164,1,'salimwaresolution@gmail.com','create','category','Membuat kategori artikel baru \"Cyber Security & Privacy\"',NULL,'{\"id\":9,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 01:31:21','2026-11-05 01:31:21'),
(1165,1,'salimwaresolution@gmail.com','update','category','Memperbarui kategori artikel \"Cyber Security Modern\"',NULL,'{\"id\":9,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 01:31:21','2026-11-05 01:31:21'),
(1166,1,'salimwaresolution@gmail.com','delete','category','Menghapus kategori artikel ID: 9',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:31:21','2026-11-05 01:31:21'),
(1167,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 58 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:04','2026-11-05 01:39:04'),
(1168,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 58 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:04','2026-11-05 01:39:04'),
(1169,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:16','2026-11-05 01:39:16'),
(1170,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":237}','127.0.0.1','Symfony','2026-11-05 01:39:17','2026-11-05 01:39:17'),
(1171,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":200}','127.0.0.1','Symfony','2026-11-05 01:39:17','2026-11-05 01:39:17'),
(1172,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 200',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:17','2026-11-05 01:39:17'),
(1173,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:17','2026-11-05 01:39:17'),
(1174,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:18','2026-11-05 01:39:18'),
(1175,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:18','2026-11-05 01:39:18'),
(1176,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:18','2026-11-05 01:39:18'),
(1177,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:20','2026-11-05 01:39:20'),
(1178,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":239}','127.0.0.1','Symfony','2026-11-05 01:39:20','2026-11-05 01:39:20'),
(1179,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":201}','127.0.0.1','Symfony','2026-11-05 01:39:20','2026-11-05 01:39:20'),
(1180,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 161 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:21','2026-11-05 01:39:21'),
(1181,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 161',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:21','2026-11-05 01:39:21'),
(1182,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:21','2026-11-05 01:39:21'),
(1183,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:22','2026-11-05 01:39:22'),
(1184,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:22','2026-11-05 01:39:22'),
(1185,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:22','2026-11-05 01:39:22'),
(1186,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:23','2026-11-05 01:39:23'),
(1188,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:24','2026-11-05 01:39:24'),
(1189,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:24','2026-11-05 01:39:24'),
(1190,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:24','2026-11-05 01:39:24'),
(1191,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:25','2026-11-05 01:39:25'),
(1192,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:39:27','2026-11-05 01:39:27'),
(1193,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:39:27','2026-11-05 01:39:27'),
(1194,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":202}','127.0.0.1','Symfony','2026-11-05 01:39:27','2026-11-05 01:39:27'),
(1195,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":240}','127.0.0.1','Symfony','2026-11-05 01:39:28','2026-11-05 01:39:28'),
(1196,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"240\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 01:39:28','2026-11-05 01:39:28'),
(1197,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"240\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 01:39:28','2026-11-05 01:39:28'),
(1198,1,'salimwaresolution@gmail.com','create','category','Membuat kategori artikel baru \"Cyber Security & Privacy\"',NULL,'{\"id\":10,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 01:39:29','2026-11-05 01:39:29'),
(1199,1,'salimwaresolution@gmail.com','update','category','Memperbarui kategori artikel \"Cyber Security Modern\"',NULL,'{\"id\":10,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 01:39:29','2026-11-05 01:39:29'),
(1200,1,'salimwaresolution@gmail.com','delete','category','Menghapus kategori artikel ID: 10',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:29','2026-11-05 01:39:29'),
(1201,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 59 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:29','2026-11-05 01:39:29'),
(1202,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 59 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 01:39:29','2026-11-05 01:39:29'),
(1203,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:06:58','2026-11-05 02:06:58'),
(1204,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":241}','127.0.0.1','Symfony','2026-11-05 02:06:59','2026-11-05 02:06:59'),
(1205,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":204}','127.0.0.1','Symfony','2026-11-05 02:06:59','2026-11-05 02:06:59'),
(1206,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 204',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:06:59','2026-11-05 02:06:59'),
(1207,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:06:59','2026-11-05 02:06:59'),
(1208,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:00','2026-11-05 02:07:00'),
(1209,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:00','2026-11-05 02:07:00'),
(1210,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:00','2026-11-05 02:07:00'),
(1211,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:02','2026-11-05 02:07:02'),
(1212,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":243}','127.0.0.1','Symfony','2026-11-05 02:07:03','2026-11-05 02:07:03'),
(1213,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":205}','127.0.0.1','Symfony','2026-11-05 02:07:03','2026-11-05 02:07:03'),
(1214,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 165 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:04','2026-11-05 02:07:04'),
(1215,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 165',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:04','2026-11-05 02:07:04'),
(1216,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:04','2026-11-05 02:07:04'),
(1217,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:05','2026-11-05 02:07:05'),
(1218,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:05','2026-11-05 02:07:05'),
(1219,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:05','2026-11-05 02:07:05'),
(1220,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:06','2026-11-05 02:07:06'),
(1222,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:07','2026-11-05 02:07:07'),
(1223,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:07','2026-11-05 02:07:07'),
(1224,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:07','2026-11-05 02:07:07'),
(1225,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:08','2026-11-05 02:07:08'),
(1226,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 02:07:10','2026-11-05 02:07:10'),
(1227,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:07:10','2026-11-05 02:07:10'),
(1228,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":206}','127.0.0.1','Symfony','2026-11-05 02:07:11','2026-11-05 02:07:11'),
(1229,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":244}','127.0.0.1','Symfony','2026-11-05 02:07:12','2026-11-05 02:07:12'),
(1230,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"244\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 02:07:12','2026-11-05 02:07:12'),
(1231,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"244\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:07:12','2026-11-05 02:07:12'),
(1232,1,'salimwaresolution@gmail.com','create','category','Membuat kategori artikel baru \"Cyber Security & Privacy\"',NULL,'{\"id\":11,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 02:07:12','2026-11-05 02:07:12'),
(1233,1,'salimwaresolution@gmail.com','update','category','Memperbarui kategori artikel \"Cyber Security Modern\"',NULL,'{\"id\":11,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 02:07:12','2026-11-05 02:07:12'),
(1234,1,'salimwaresolution@gmail.com','delete','category','Menghapus kategori artikel ID: 11',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:12','2026-11-05 02:07:12'),
(1235,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 60 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:13','2026-11-05 02:07:13'),
(1236,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 60 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:07:13','2026-11-05 02:07:13'),
(1237,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:46','2026-11-05 02:20:46'),
(1238,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":245}','127.0.0.1','Symfony','2026-11-05 02:20:47','2026-11-05 02:20:47'),
(1239,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":208}','127.0.0.1','Symfony','2026-11-05 02:20:47','2026-11-05 02:20:47'),
(1240,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 208',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:47','2026-11-05 02:20:47'),
(1241,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:48','2026-11-05 02:20:48'),
(1242,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:49','2026-11-05 02:20:49'),
(1243,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:49','2026-11-05 02:20:49'),
(1244,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:49','2026-11-05 02:20:49'),
(1245,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:51','2026-11-05 02:20:51'),
(1246,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":247}','127.0.0.1','Symfony','2026-11-05 02:20:52','2026-11-05 02:20:52'),
(1247,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":209}','127.0.0.1','Symfony','2026-11-05 02:20:52','2026-11-05 02:20:52'),
(1248,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 169 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:53','2026-11-05 02:20:53'),
(1249,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 169',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:53','2026-11-05 02:20:53'),
(1250,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:53','2026-11-05 02:20:53'),
(1251,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:54','2026-11-05 02:20:54'),
(1252,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:54','2026-11-05 02:20:54'),
(1253,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:54','2026-11-05 02:20:54'),
(1254,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:55','2026-11-05 02:20:55'),
(1256,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:56','2026-11-05 02:20:56'),
(1257,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:56','2026-11-05 02:20:56'),
(1258,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:56','2026-11-05 02:20:56'),
(1259,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:20:57','2026-11-05 02:20:57'),
(1260,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 02:20:59','2026-11-05 02:20:59'),
(1261,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:20:59','2026-11-05 02:20:59'),
(1262,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":210}','127.0.0.1','Symfony','2026-11-05 02:21:00','2026-11-05 02:21:00'),
(1263,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":248}','127.0.0.1','Symfony','2026-11-05 02:21:01','2026-11-05 02:21:01'),
(1264,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"248\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 02:21:01','2026-11-05 02:21:01'),
(1265,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"248\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:21:01','2026-11-05 02:21:01'),
(1266,1,'salimwaresolution@gmail.com','create','category','Membuat kategori artikel baru \"Cyber Security & Privacy\"',NULL,'{\"id\":12,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 02:21:01','2026-11-05 02:21:01'),
(1267,1,'salimwaresolution@gmail.com','update','category','Memperbarui kategori artikel \"Cyber Security Modern\"',NULL,'{\"id\":12,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 02:21:01','2026-11-05 02:21:01'),
(1268,1,'salimwaresolution@gmail.com','delete','category','Menghapus kategori artikel ID: 12',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:21:01','2026-11-05 02:21:01'),
(1269,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 61 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:21:02','2026-11-05 02:21:02'),
(1270,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 61 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:21:02','2026-11-05 02:21:02'),
(1271,1,'salimwaresolution@gmail.com','status_change','customer','Mengubah status pelanggan \"Budi Santoso Test\" menjadi Nonaktif',NULL,'{\"id\":4,\"status\":0}','127.0.0.1','Symfony','2026-11-05 02:44:35','2026-11-05 02:44:35'),
(1272,1,'salimwaresolution@gmail.com','status_change','customer','Mengubah status pelanggan \"Budi Santoso Test\" menjadi Aktif',NULL,'{\"id\":4,\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:44:35','2026-11-05 02:44:35'),
(1273,1,'salimwaresolution@gmail.com','update','customer','Memperbarui data pelanggan \"Budi Santoso Updated\"',NULL,'{\"id\":\"4\"}','127.0.0.1','Symfony','2026-11-05 02:44:36','2026-11-05 02:44:36'),
(1274,1,'salimwaresolution@gmail.com','export','customer','Mengekspor 3 data pelanggan ke CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:36','2026-11-05 02:44:36'),
(1275,1,'salimwaresolution@gmail.com','export','customer','Mengekspor 3 data pelanggan ke CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:36','2026-11-05 02:44:36'),
(1276,1,'salimwaresolution@gmail.com','delete','customer','Menghapus pelanggan ID: 4',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:36','2026-11-05 02:44:36'),
(1277,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Ramadhan\" (Tipe: html)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:47','2026-11-05 02:44:47'),
(1278,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Security Audit Page\"',NULL,'{\"title\":\"Security Audit Page\",\"id\":249}','127.0.0.1','Symfony','2026-11-05 02:44:47','2026-11-05 02:44:47'),
(1279,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Blog Security Review\"',NULL,'{\"title\":\"Blog Security Review\",\"id\":212}','127.0.0.1','Symfony','2026-11-05 02:44:47','2026-11-05 02:44:47'),
(1280,1,'salimwaresolution@gmail.com','delete','post','Menghapus permanen artikel ID: 212',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:47','2026-11-05 02:44:47'),
(1281,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:48','2026-11-05 02:44:48'),
(1282,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Promo Spesial SalimApps\" (Tipe: cta)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:49','2026-11-05 02:44:49'),
(1283,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Fitur Unggulan SalimApps\" (Tipe: features)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:49','2026-11-05 02:44:49'),
(1284,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Wawasan Terkini\" (Tipe: latest_posts)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:49','2026-11-05 02:44:49'),
(1285,1,'salimwaresolution@gmail.com','update','design','Memperbarui konfigurasi desain tema dan widget frontend (WhatsApp, Pengumuman, Cookie).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:50','2026-11-05 02:44:50'),
(1286,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Tentang Kami SEO Test\"',NULL,'{\"title\":\"Tentang Kami SEO Test\",\"id\":251}','127.0.0.1','Symfony','2026-11-05 02:44:51','2026-11-05 02:44:51'),
(1287,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Artikel SEO Modern 2026\"',NULL,'{\"title\":\"Artikel SEO Modern 2026\",\"id\":213}','127.0.0.1','Symfony','2026-11-05 02:44:51','2026-11-05 02:44:51'),
(1288,1,'salimwaresolution@gmail.com','status_change','contact','Mengubah status pesan kontak ID 173 (Ahmad Salim) menjadi status 2',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:52','2026-11-05 02:44:52'),
(1289,1,'salimwaresolution@gmail.com','delete','contact','Menghapus pesan kontak ID: 173',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:52','2026-11-05 02:44:52'),
(1290,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:53','2026-11-05 02:44:53'),
(1291,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Pertanyaan yang Sering Diajukan\" (Tipe: faq)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:53','2026-11-05 02:44:53'),
(1292,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Ulasan Klien Kami\" (Tipe: testimonials)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:53','2026-11-05 02:44:53'),
(1293,1,'salimwaresolution@gmail.com','create','section','Membuat section beranda baru \"Klien & Partner Unggulan\" (Tipe: clients)',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:54','2026-11-05 02:44:54'),
(1294,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:54','2026-11-05 02:44:54'),
(1296,1,'salimwaresolution@gmail.com','status_change','contact','Menandai semua (2) pesan kontak sebagai sudah dibaca.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:55','2026-11-05 02:44:55'),
(1297,NULL,'System','login','auth','Percobaan login gagal untuk akun \"nonexistent_tester@example.com\" (User account not found).',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:56','2026-11-05 02:44:56'),
(1298,NULL,'System','login','auth','Pengguna \"salimware99\" berhasil login.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:56','2026-11-05 02:44:56'),
(1299,1,'salimwaresolution@gmail.com','config_change','config','Memperbarui konfigurasi sistem website.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:44:57','2026-11-05 02:44:57'),
(1300,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Draft',NULL,'{\"post_id\":111,\"status\":2}','127.0.0.1','Symfony','2026-11-05 02:44:59','2026-11-05 02:44:59'),
(1301,1,'salimwaresolution@gmail.com','update','post','Mengubah status artikel \"Artikel Uji Coba Publikasi\" menjadi Published',NULL,'{\"post_id\":111,\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:44:59','2026-11-05 02:44:59'),
(1302,1,'salimwaresolution@gmail.com','create','post','Membuat artikel baru \"Panduan Arsitektur Modern\"',NULL,'{\"title\":\"Panduan Arsitektur Modern\",\"id\":214}','127.0.0.1','Symfony','2026-11-05 02:44:59','2026-11-05 02:44:59'),
(1303,1,'salimwaresolution@gmail.com','create','page','Membuat halaman baru \"Kebijakan Privasi Modern\"',NULL,'{\"title\":\"Kebijakan Privasi Modern\",\"id\":252}','127.0.0.1','Symfony','2026-11-05 02:45:00','2026-11-05 02:45:00'),
(1304,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Draft',NULL,'{\"page_id\":\"252\",\"status\":2}','127.0.0.1','Symfony','2026-11-05 02:45:00','2026-11-05 02:45:00'),
(1305,1,'salimwaresolution@gmail.com','update','page','Mengubah status halaman \"Kebijakan Privasi Modern\" menjadi Published',NULL,'{\"page_id\":\"252\",\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:45:00','2026-11-05 02:45:00'),
(1306,1,'salimwaresolution@gmail.com','create','category','Membuat kategori artikel baru \"Cyber Security & Privacy\"',NULL,'{\"id\":13,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 02:45:01','2026-11-05 02:45:01'),
(1307,1,'salimwaresolution@gmail.com','update','category','Memperbarui kategori artikel \"Cyber Security Modern\"',NULL,'{\"id\":13,\"slug\":\"cyber-sec-priv\"}','127.0.0.1','Symfony','2026-11-05 02:45:01','2026-11-05 02:45:01'),
(1308,1,'salimwaresolution@gmail.com','delete','category','Menghapus kategori artikel ID: 13',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:45:01','2026-11-05 02:45:01'),
(1309,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 62 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:45:01','2026-11-05 02:45:01'),
(1310,1,'salimwaresolution@gmail.com','export','contact','Mengekspor 62 pesan kontak ke format CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:45:01','2026-11-05 02:45:01'),
(1311,1,'salimwaresolution@gmail.com','status_change','customer','Mengubah status pelanggan \"Budi Santoso Test\" menjadi Nonaktif',NULL,'{\"id\":5,\"status\":0}','127.0.0.1','Symfony','2026-11-05 02:45:03','2026-11-05 02:45:03'),
(1312,1,'salimwaresolution@gmail.com','status_change','customer','Mengubah status pelanggan \"Budi Santoso Test\" menjadi Aktif',NULL,'{\"id\":5,\"status\":1}','127.0.0.1','Symfony','2026-11-05 02:45:03','2026-11-05 02:45:03'),
(1313,1,'salimwaresolution@gmail.com','update','customer','Memperbarui data pelanggan \"Budi Santoso Updated\"',NULL,'{\"id\":\"5\"}','127.0.0.1','Symfony','2026-11-05 02:45:04','2026-11-05 02:45:04'),
(1314,1,'salimwaresolution@gmail.com','export','customer','Mengekspor 3 data pelanggan ke CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:45:04','2026-11-05 02:45:04'),
(1315,1,'salimwaresolution@gmail.com','export','customer','Mengekspor 3 data pelanggan ke CSV.',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:45:04','2026-11-05 02:45:04'),
(1316,1,'salimwaresolution@gmail.com','delete','customer','Menghapus pelanggan ID: 5',NULL,NULL,'127.0.0.1','Symfony','2026-11-05 02:45:04','2026-11-05 02:45:04');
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
('config','config_announcement_status','0',0,'2026-11-02 18:58:11','2026-11-05 02:44:50'),
('config','config_announcement_text','Diskon Spesial 50% Khusus Hari Ini',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_company','SalimApps',0,'2026-11-02 00:53:49','2026-11-05 02:44:57'),
('config','config_cookie_consent_btn','Saya Setuju',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_cookie_consent_policy_text','Kebijakan Privasi',0,'2026-11-02 19:06:46','2026-11-02 19:06:46'),
('config','config_cookie_consent_policy_url','',0,'2026-11-02 19:06:46','2026-11-02 19:06:46'),
('config','config_cookie_consent_status','1',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_cookie_consent_text','Situs ini menggunakan cookie untuk pengalaman optimal.',0,'2026-11-02 18:58:11','2026-11-02 18:58:11'),
('config','config_custom_body','',0,'2026-11-02 22:14:48','2026-11-05 02:44:54'),
('config','config_custom_head','',0,'2026-11-02 22:14:48','2026-11-05 02:44:54'),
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
('config','config_favicon','uploads/images/default/general/sws-logo.png',0,'2026-11-02 01:26:36','2026-11-03 20:45:39'),
('config','config_ga_id','',0,'2026-11-02 22:14:48','2026-11-05 02:44:54'),
('config','config_image','uploads/images/default/general/sws-logo.png',0,'2026-11-02 01:26:36','2026-11-04 02:40:15'),
('config','config_navbar_logo','uploads/images/default/general/sws-logo_1793766264.png',0,'2026-11-03 20:59:54','2026-11-05 02:44:57'),
('config','config_phone','',0,'2026-11-02 00:53:49','2026-11-02 01:26:36'),
('config','config_turnstile_secret_key','secret_valid_key',0,'2026-11-02 19:29:57','2026-11-05 02:44:53'),
('config','config_turnstile_site_key','0x4AAAAAAtestkey123',0,'2026-11-02 19:29:57','2026-11-02 19:29:57'),
('config','config_turnstile_status','0',0,'2026-11-02 19:29:57','2026-11-05 02:44:53'),
('config','config_whatsapp_description','Halo pengunjung!',0,'2026-11-02 00:54:39','2026-11-05 02:44:48'),
('config','config_whatsapp_message','Tanya produk',0,'2026-11-02 00:54:39','2026-11-05 02:44:48'),
('config','config_whatsapp_phone','628999888777',0,'2026-11-02 00:54:39','2026-11-05 02:44:48'),
('config','config_whatsapp_position','right',0,'2026-11-02 00:54:39','2026-11-02 00:54:39'),
('config','config_whatsapp_status','0',0,'2026-11-02 00:42:46','2026-11-05 02:44:48'),
('config','config_whatsapp_title','Support Bot',0,'2026-11-02 00:54:39','2026-11-05 02:44:48'),
('design','design_client','1',0,'2025-03-26 23:52:44','2025-03-26 23:52:44'),
('design','design_footer','[{\"page_id\":\"4\"},{\"page_id\":\"4\"},{\"page_id\":\"4\"}]',1,'2025-03-26 23:52:44','2026-11-04 21:04:47'),
('design','design_interval','5000',0,'2025-03-26 23:52:44','2025-03-26 23:52:44'),
('design','design_menu','[{\"text\":\"Home\",\"href\":\"/\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Tentang Kami\",\"href\":\"/page/tentang-kami\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Layanan\",\"href\":\"/#services\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Portofolio\",\"href\":\"#\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Mitra\",\"href\":\"/#clients-317\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Artikel\",\"href\":\"/posts\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"},{\"text\":\"Kontak\",\"href\":\"/contact\",\"icon\":\"fas fa-solid fa-layer-group\",\"target\":\"_self\",\"title\":\"\"}]',0,'2025-03-26 23:52:44','2026-11-04 21:56:00'),
('design','design_share','1',0,'2025-03-26 23:52:44','2026-11-04 21:04:47'),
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
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_contacts`
--

LOCK TABLES `sws_contacts` WRITE;
/*!40000 ALTER TABLE `sws_contacts` DISABLE KEYS */;
INSERT INTO `sws_contacts` VALUES
(3,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 19:30:21','2026-11-04 02:54:13'),
(5,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 19:30:33','2026-11-02 23:48:43'),
(8,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 20:37:03','2026-11-03 02:56:18'),
(10,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 20:57:41','2026-11-02 23:48:43'),
(11,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:12:52','2026-11-02 23:48:43'),
(13,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:13:24','2026-11-02 23:48:43'),
(15,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:16:45','2026-11-02 23:48:43'),
(17,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 21:52:32','2026-11-04 02:54:13'),
(19,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 22:13:11','2026-11-02 23:48:43'),
(21,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 22:13:51','2026-11-04 02:54:13'),
(23,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 22:14:47','2026-11-02 23:48:43'),
(25,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 23:18:54','2026-11-04 02:54:13'),
(27,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 23:19:31','2026-11-02 23:48:43'),
(29,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-02 23:48:41','2026-11-02 23:48:43'),
(32,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 00:54:58','2026-11-04 02:54:13'),
(35,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 01:29:34','2026-11-03 01:29:35'),
(38,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 01:39:58','2026-11-03 01:40:00'),
(41,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 02:18:45','2026-11-03 02:18:47'),
(44,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 02:41:41','2026-11-03 02:41:42'),
(47,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 02:42:36','2026-11-03 02:42:38'),
(50,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 02:56:16','2026-11-03 02:56:18'),
(53,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 18:38:46','2026-11-03 18:38:47'),
(56,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 19:07:47','2026-11-03 19:07:48'),
(59,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 19:18:52','2026-11-03 19:18:53'),
(62,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 20:25:21','2026-11-03 20:25:22'),
(65,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 21:03:21','2026-11-03 21:03:23'),
(68,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 21:19:44','2026-11-03 21:19:45'),
(71,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 21:55:56','2026-11-03 21:55:58'),
(74,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 23:13:46','2026-11-03 23:13:48'),
(77,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-03 23:39:13','2026-11-03 23:39:15'),
(80,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 00:25:27','2026-11-04 00:25:29'),
(83,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 00:48:33','2026-11-04 00:48:35'),
(86,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 01:03:45','2026-11-04 01:03:47'),
(89,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 01:31:50','2026-11-04 01:31:54'),
(92,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 01:45:30','2026-11-04 01:45:35'),
(95,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 02:54:11','2026-11-04 02:54:13'),
(98,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 02:55:54','2026-11-04 02:55:58'),
(101,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 18:58:23','2026-11-04 18:58:24'),
(104,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 19:17:08','2026-11-04 19:17:11'),
(107,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 19:30:48','2026-11-04 19:30:49'),
(110,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 19:38:48','2026-11-04 19:38:52'),
(113,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 20:54:18','2026-11-04 20:54:20'),
(116,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 21:09:55','2026-11-04 21:09:58'),
(119,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 22:07:42','2026-11-04 22:07:44'),
(122,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 22:14:12','2026-11-04 22:14:14'),
(125,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 22:15:41','2026-11-04 22:15:43'),
(128,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 22:33:07','2026-11-04 22:33:10'),
(131,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 23:14:08','2026-11-04 23:14:11'),
(134,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 23:19:35','2026-11-04 23:19:37'),
(137,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 23:28:51','2026-11-04 23:28:53'),
(140,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-04 23:49:11','2026-11-04 23:49:13'),
(143,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 00:07:44','2026-11-05 00:07:46'),
(146,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 00:32:24','2026-11-05 00:32:27'),
(149,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 00:50:47','2026-11-05 00:50:49'),
(152,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 01:11:03','2026-11-05 01:11:05'),
(155,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 01:13:22','2026-11-05 01:13:24'),
(158,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 01:31:14','2026-11-05 01:31:16'),
(162,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 01:39:22','2026-11-05 01:39:24'),
(166,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 02:07:05','2026-11-05 02:07:07'),
(170,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 02:20:53','2026-11-05 02:20:56'),
(174,'Siti Rahma','siti@example.com','081299887766','Pertanyaan Layanan','Halo admin, pesan ini terverifikasi captcha.',1,'127.0.0.1','2026-11-05 02:44:53','2026-11-05 02:44:55');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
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
-- Table structure for table `sws_login_logs`
--

DROP TABLE IF EXISTS `sws_login_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `sws_login_logs` (
  `log_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `status` varchar(20) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `platform` varchar(100) DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `device` varchar(50) DEFAULT NULL,
  `message` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`log_id`),
  KEY `sws_login_logs_user_id_index` (`user_id`),
  KEY `sws_login_logs_username_index` (`username`),
  KEY `sws_login_logs_status_index` (`status`),
  KEY `sws_login_logs_ip_address_index` (`ip_address`)
) ENGINE=InnoDB AUTO_INCREMENT=97 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_login_logs`
--

LOCK TABLES `sws_login_logs` WRITE;
/*!40000 ALTER TABLE `sws_login_logs` DISABLE KEYS */;
INSERT INTO `sws_login_logs` VALUES
(5,1,'salimware99','logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','User logged out','2026-11-03 18:18:49','2026-11-03 18:18:49'),
(6,1,'salimware99','success','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','Login successful','2026-11-03 18:21:00','2026-11-03 18:21:00'),
(11,1,'salimware99','logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','User logged out','2026-11-03 18:45:06','2026-11-03 18:45:06'),
(16,1,'salimware99','success','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','Login successful','2026-11-03 19:24:54','2026-11-03 19:24:54'),
(17,1,'salimware99','logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','User logged out','2026-11-03 19:25:40','2026-11-03 19:25:40'),
(20,1,'salimware99','success','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','Login successful','2026-11-03 20:45:22','2026-11-03 20:45:22'),
(21,1,'salimware99','logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','User logged out','2026-11-03 20:45:48','2026-11-03 20:45:48'),
(22,1,'salimware99','success','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','Login successful','2026-11-03 20:45:54','2026-11-03 20:45:54'),
(29,1,'salimware99','logout','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','User logged out','2026-11-03 23:11:48','2026-11-03 23:11:48'),
(30,1,'salimware99','success','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:160.0) Gecko/20100101 Firefox/160.0','Windows 10/11','Mozilla Firefox','Desktop','Login successful','2026-11-03 23:12:01','2026-11-03 23:12:01');
/*!40000 ALTER TABLE `sws_login_logs` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=90 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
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
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
(35,'2026_11_03_000005_add_activity_log_permission_to_admin_groups',8),
(36,'2026_11_03_000006_create_login_logs_table',9),
(37,'2026_11_03_000007_add_login_history_permission_to_admin_groups',9),
(38,'2026_11_04_000001_add_config_navbar_logo_to_configs',10),
(39,'2026_11_04_000002_add_menu_logs_permission_to_admin_groups',11),
(40,'2026_11_05_000001_update_design_menu_article_link',12),
(41,'2026_11_05_000002_add_excerpt_and_featured_to_posts_table',13);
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
) ENGINE=InnoDB AUTO_INCREMENT=253 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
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
(6,'Visi dan Misi Kami','visi-dan-misi-kami',NULL,NULL,NULL,NULL,'<p><br></p>',NULL,'2025-03-22 07:49:05',1,'2026-11-05 08:15:34',1,1);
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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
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
(6,'Ekonomi','ekonomi',1,'2025-03-27 09:21:21'),
(7,'Sistem Operasi','sistem-operasi',1,'2026-11-05 07:22:01');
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
(3,1),
(3,2),
(2,1),
(2,2),
(2,3),
(2,6),
(111,1),
(172,7);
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
  `excerpt` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `user_id` int(5) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `status` int(1) DEFAULT 2,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  KEY `post_id` (`post_id`)
) ENGINE=InnoDB AUTO_INCREMENT=216 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_posts`
--

LOCK TABLES `sws_posts` WRITE;
/*!40000 ALTER TABLE `sws_posts` DISABLE KEYS */;
INSERT INTO `sws_posts` VALUES
(1,'Trik Membuat Alarm dengan Visual Basic Net','trik-membuat-alarm-dengan-visual-basic-net_1',NULL,NULL,NULL,NULL,'<p>Di Laravel, jika ingin menyisipkan data ke dalam tabel lain berdasarkan hasil SELECT dari tabel lain (INSERT INTO ... SELECT dalam SQL), bisa menggunakan DB::insert() dengan DB::raw() atau langsung menggunakan Query Builder. Berikut beberapa cara yang bisa digunakan:</p>',NULL,'uploads/images/default/sliders/hero-carousel-3.jpg',1,0,'2025-03-22 07:41:58','2026-11-05 07:49:29',1,0),
(2,'Merakit Komputer dengan Cepat','merakit-komputer-dengan-cepat',NULL,NULL,NULL,'uploads/images/default/sliders/hero-carousel-1.jpg','<p>Merakit komputer adalah proses menyatukan berbagai komponen hardware menjadi satu kesatuan yang berfungsi, dimulai dari persiapan, pemasangan CPU, RAM, motherboard, hingga pemasangan casing dan koneksi kabel, dan terakhir instalasi sistem operasi. <br>Berikut adalah langkah-langkah umum dalam merakit komputer:<br>1. Persiapan:<br><br>    Ruang Kerja:<br>    Siapkan area kerja yang bersih dan luas, serta permukaan yang tidak berkarpet untuk mencegah statis. <br><br>Alat:<br>Siapkan obeng (Philips #2 dan #0), flash drive USB (8GB atau lebih), dan jika perlu, sarung tangan anti-statis. <br>Komponen:<br>Pastikan semua komponen (CPU, motherboard, RAM, GPU, storage, power supply, casing) sudah tersedia dan kompatibel. <br>Manual:<br>Baca manual komponen untuk memastikan pemasangan yang benar. <br><br>2. Pemasangan Komponen:<br><br>    CPU: Pasang CPU ke soket motherboard dengan hati-hati, pastikan posisinya sesuai. <br><br>RAM: Pasang RAM ke slot motherboard yang sesuai, perhatikan orientasi dan kencangkan. <br>Motherboard: Pasang motherboard ke casing, pastikan baut terpasang dengan benar. <br>Pendingin CPU (Heatsink): Pasang heatsink dan pastikan thermal paste teroles dengan benar. <br>GPU: Pasang kartu grafis ke slot PCI-e motherboard. <br>Storage (SSD/HDD): Pasang SSD/HDD ke slot yang sesuai di casing. <br>Power Supply: Pasang power supply ke casing dan kencangkan. <br>Casing: Pasang panel depan dan koneksi panel depan ke motherboard <br><br>3. Koneksi Kabel:<br><br>    Kabel SATA/Molex: Hubungkan kabel SATA/Molex dari power supply ke storage.<br>    Kabel ATX: Sambungkan kabel ATX dari power supply ke motherboard.<br>    Kabel Panel Depan: Hubungkan kabel panel depan (power, reset, USB, audio) ke motherboard.<br>    Manajemen Kabel: Tata kabel dengan rapi untuk menjaga sirkulasi udara. <br><br>4. Instalasi Sistem Operasi:<br><br>    Boot dari Flash Drive: Masukkan flash drive berisi ISO sistem operasi dan boot dari flash drive. <br><br>Instalasi: Ikuti petunjuk instalasi sistem operasi. <br><br>5. Pengujian:<br><br>    Tes Boot: Setelah instalasi, nyalakan komputer dan periksa apakah sistem berjalan dengan baik.<br>    Tes Komponen: Periksa kinerja setiap komponen (CPU, GPU, RAM, storage). <br><br></p>',NULL,'uploads/images/default/sliders/hero-carousel-1.jpg',1,0,'2025-03-22 07:50:00','2026-11-05 05:21:11',1,0),
(3,'Ini cuma conoth','ini-cuma-conoth',NULL,NULL,NULL,'uploads/images/default/sliders/hero-carousel-3.jpg','<p>ini cuma contoh</p>',NULL,'uploads/images/default/sliders/hero-carousel-3.jpg',1,0,'2025-03-22 07:52:07','2026-11-05 05:21:11',1,0),
(4,'Belajar Membuat Aplikasi dengan Laravel','belajar-membuat-aplikasi-dengan-laravel',NULL,NULL,NULL,NULL,'<p>Di Laravel, jika ingin menyisipkan data ke dalam tabel lain berdasarkan hasil SELECT dari tabel lain (INSERT INTO ... SELECT dalam SQL), bisa menggunakan DB::insert() dengan DB::raw() atau langsung menggunakan Query Builder. Berikut beberapa cara yang bisa digunakan:</p>',NULL,'uploads/images/default/sliders/hero-carousel-2.jpg',1,1,'2025-03-23 10:43:27','2026-11-05 05:21:11',1,0),
(111,'Artikel Uji Coba Publikasi','artikel-uji-coba-publikasi',NULL,NULL,NULL,NULL,'<p>Konten artikel untuk pengujian tautan semua artikel di frontend.</p>',NULL,'uploads/images/default/sliders/hero-carousel-1.jpg',1,0,'2026-11-05 01:58:04','2026-11-05 09:44:59',1,0),
(172,'Memahami Kelebihan dan Kekurangan Linux untuk Penggunaan Umum','memahami-kelebihan-dan-kekurangan-linux-untuk-penggunaan-umum',NULL,NULL,NULL,NULL,'<p><img style=\"width: 100%;\" src=\"/storage/uploads/images/default/artikel/linux_1793863289.png\"><br></p><p>Linux merupakan salah satu sistem operasi open-source dan gratis yang paling populer saat ini. Hal ini dikarenakan Linux memiliki berbagai keunggulan yang tidak dimiliki oleh sistem lain, misalnya Windows.<br><br>Salah satunya, Linux mudah dikembangkan untuk berbagai perangkat. Tidak hanya untuk komputer, sistem operasi ini juga bisa mendukung smartphone, server VPS, bahkan smart TV.<br><br>Namun, ada juga beberapa kekurangan Linux yang perlu Anda pertimbangkan. Nah, di artikel ini, kami akan membahas kelebihan dan kekurangan Linux untuk membantu Anda menentukan pilihan. Baca selengkapnya yuk!<br>Kelebihan dan Kekurangan Linux<br><br>Linux memiliki banyak kelebihan yang membuatnya lebih unggul dari sistem operasi lainnya. Namun, ada juga beberapa kekurangan yang perlu dipertimbangkan apabila Anda ingin beralih ke sistem operasi ini.<br>Kelebihan Linux<br><br>Beberapa kelebihan sistem operasi Linux adalah sebagai berikut:<br>1. Sepenuhnya Gratis<br><br>Seperti yang tadi disebutkan, Anda bisa menggunakan sistem operasi Linux secara gratis, baik untuk penggunaan pribadi maupun bisnis. Linux bisa diinstal di komputer, serta di server tanpa perlu membeli lisensi.<br><br>Selain itu, sebagian besar aplikasi di distro Linux juga tersedia gratis. Apabila Anda membutuhkan aplikasi yang belum disertakan dalam distribusi Linux yang digunakan, Anda bisa mendownloadnya tanpa biaya tambahan.<br>2. Mudah Digunakan<br><br>Dulu, Linux dianggap sebagai sistem operasi yang rumit, terutama bagi pemula. Namun, sekarang sudah banyak distro Linux user-friendly yang tidak membutuhkan pembelajaran ekstensif, seperti Ubuntu.<br><br>Sistem operasi ini terus dikembangkan agar lebih mudah digunakan, misalnya dengan antarmuka berbasis tampilan atau GUI (Graphical User Interface). Melalui antarmuka ini, Anda tidak perlu lagi mengetikkan perintah menggunakan Terminal.<br><br>Namun, apabila ingin menggunakan perintah Linux, Anda tetap bisa melakukannya melalui Terminal. Hal ini menjadikan Linux sebagai sistem operasi yang tidak hanya mudah, tapi juga fleksibel untuk kontrol yang sistem yang lebih menyeluruh.<br>3. Aman dari Serangan<br><br>Linux terkenal sebagai sistem operasi yang aman dari serangan hacker dan virus. Mengingat jumlah pengguna Linux yang belum terlalu banyak, sistem operasi ini jarang menjadi target serangan hacker dan penyebaran malware.<br><br>Sistem operasi ini juga tidak memberikan hak akses administrator kepada penggunanya secara default. Anda harus menggunakan perintah khusus dan memasukkan password untuk mendapatkan hak akses admin di Linux.<br><br>Virus pun sulit masuk ke sistem operasi ini untuk mengubah pengaturan sistem secara diam-diam. Kalau pun berhasil, dampaknya biasanya tidak parah karena Linux memiliki berbagai lapisan keamanan yang membatasi hak akses aplikasi atau proses tertentu.<br><br>Bahkan, meskipun akses root dibobol malware, Linux akan meminimalkan kerusakan yang ditimbulkan dengan membatasi interaksi antara program dan komponen penting lainnya. Hal ini menjadikan Linux lebih tahan terhadap dampak negatif dari serangan, meskipun tidak sepenuhnya kebal.<br>4. Performa Cepat<br><br>Kalau sudah pernah mencoba Linux, Anda mungkin menyadari bahwa performa sistem operasi ini cukup cepat. Mulai dari penginstalan, booting, hingga penggunaan aplikasi secara umum, prosesnya tidak membutuhkan waktu lama.<br><br>Sistem ini juga stabil ketika Anda menggunakannya untuk membuka banyak aplikasi secara bersamaan. Setiap aplikasi berjalan sendiri-sendiri tanpa mengganggu sistem secara keseluruhan.<br><br>Selain itu, Linux lebih efisien dalam mengelola resource hardware seperti RAM dan CPU. Kelebihan ini menjadikan Linux ideal untuk perangkat dengan spesifikasi rendah.<br>5. Privasi Lebih Terjaga<br><br>Linux secara umum lebih menjaga privasi penggunanya, karena tidak mengumpulkan data pengguna secara default. Anda tidak perlu mengubah pengaturan atau cemas tentang data pribadi yang dikirimkan tanpa izin.<br><br>Sementara itu, sistem operasi lain seperti Windows mengaktifkan fitur telemetri secara default, meskipun bisa dinonaktifkan. Fitur ini berfungsi untuk mengumpulkan data penggunaan dan performa sistem.<br><br>Namun, beberapa distribusi atau aplikasi tertentu bisa mengumpulkan data untuk tujuan tertentu.<br><br>Misalnya, Ubuntu dulu sempat menyertakan aplikasi Amazon dalam instalan default, yang dikritik karena diduga mengumpulkan data pengguna. Namun, sejak versi 16.04, aplikasi ini sudah dihapus dari instalan default.<br>6. Banyak Pilihan Distro<br><br>Distro atau distribusi Linux adalah varian sistem operasi yang dikembangkan dari kernel Linux dengan berbagai konfigurasi dan software tambahan.<br><br>Sebagai contoh, bagi pengguna pemula, distro seperti Ubuntu menyediakan tampilan grafis yang user-friendly dan mudah dioperasikan. Sementara bagi pengguna teknis, tersedia distro yang menyediakan kontrol penuh untuk pengelolaan sistem.<br><br>Berikut adalah beberapa contoh distro Linux sesuai fungsinya:<br><br>Linux untuk Pengguna Umum: Ubuntu, Fedora, Arch Linux, Gentoo<br>Linux untuk Edukasi: Edubuntu, UberStudent, openSUSE-Edu, Skolelinux, fedoraEDU<br>Linux untuk Server: Ubuntu Server, Red Hat Enterprise Linux (RHEL), SUSE Linux Enterprise Server, CentOS (Community OS) Linux Server, Debian, Oracle Linux<br>Linux untuk Hacking: Kali Linux, BackBOX, Parrot Security OS, BlackArch, Bugtraq, DEFT Linux<br><br>Dengan banyaknya pilihan ini, Anda bisa menyesuaikan sistem operasi dengan kebutuhan Anda, misalnya untuk penggunaan pribadi, server, atau kebutuhan khusus lainnya seperti keamanan dan pengembangan software.<br>Kekurangan Linux<br><br>Di samping berbagai kelebihannya, Linux juga memiliki beberapa kekurangan, seperti:<br>1. Aplikasi Masih Sedikit<br><br>Meskipun Anda bisa menyelesaikan berbagai tugas dengan aplikasi yang ada di Linux, ketersediaannya memang terbatas dibandingkan dengan sistem operasi lain seperti Windows atau macOS.<br><br>Aplikasi populer seperti Adobe Photoshop, Adobe Illustrator, atau Corel Draw tidak memiliki versi resmi untuk Linux.<br><br>Namun, ada beberapa alternatif yang bisa Anda gunakan, seperti GIMP untuk pengeditan gambar atau Inkscape untuk desain grafis. Kalau perlu, Anda juga bisa menggunakan aplikasi seperti Wine atau Proton untuk menjalankan aplikasi Windows di Linux.<br>2. Kendala Dukungan Hardware<br><br>Masalah dukungan hardware masih menjadi kendala ketika menggunakan Linux, terutama untuk hardware yang lebih baru.<br><br>Beberapa perangkat mungkin tidak terdeteksi secara otomatis karena kurangnya dukungan driver resmi dari vendor. Meskipun Anda bisa menginstal driver secara manual untuk beberapa perangkat, prosesnya mungkin cukup merepotkan dan tidak selalu berhasil.<br><br>Namun, seiring berkembangnya komunitas open-source, banyak hardware yang kini mendapatkan dukungan yang lebih baik di Linux.<br>3. Kurang Mendukung Gaming<br><br>Linux mungkin bukan pilihan utama bagi Anda yang suka bermain game. Sebab, jumlah game yang tersedia masih terbatas dibandingkan dengan Windows.<br><br>Selain itu, dukungan driver untuk kartu grafis juga terkadang masih perlu diatur secara manual, terutama untuk perangkat keluaran tahun lama.<br><br>Untungnya, seiring dengan terus dikembangkannya aplikasi game seperti Steam dan Proton, semakin banyak game yang bisa Anda mainkan di Linux.<br><br>Bahkan, beberapa game populer kini memiliki dukungan langsung untuk sistem operasi ini, meskipun pilihan game yang tersedia masih lebih sedikit dibandingkan dengan Windows.</p>','Linux merupakan salah satu sistem operasi open-source dan gratis yang paling populer saat ini. Hal ini dikarenakan Linux memiliki berbagai keunggulan yang tidak dimiliki oleh sistem lain, misalnya Windows.','uploads/images/default/artikel/linux_1793863289.png',1,1,'2026-11-05 07:21:43','2026-11-05 07:35:19',1,0);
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
) ENGINE=InnoDB AUTO_INCREMENT=452 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sws_sections`
--

LOCK TABLES `sws_sections` WRITE;
/*!40000 ALTER TABLE `sws_sections` DISABLE KEYS */;
INSERT INTO `sws_sections` VALUES
(1,'Section About','html','<section id=\"about\" class=\"onfocus section dark-background mt-5\">\r\n  <div class=\"container-fluid p-0\" data-aos=\"fade-up\">\r\n    <div class=\"row g-0\">\r\n      <div class=\"col-lg-6 video-play position-relative\" style=\"background-image: url(/storage/uploads/images/default/sliders/hero-carousel-2.jpg)\">\r\n        <a href=\"https://www.youtube.com/watch?v=Y7f98aduVJ8\" class=\"glightbox pulsating-play-btn\"></a>\r\n      </div>\r\n      <div class=\"col-lg-6\">\r\n        <div class=\"content d-flex flex-column justify-content-center h-100\">\r\n          <h3>Transformasi Digital dengan Solusi Aplikasi Terbaik</h3>\r\n          <p class=\"fst-italic\">\r\n            Kami adalah tim profesional yang siap membantu Anda mengembangkan aplikasi web, mobile, dan desktop yang inovatif, cepat, dan sesuai kebutuhan bisnis Anda.\r\n          </p>\r\n          <ul>\r\n            <li><i class=\"bi bi-check-circle\"></i> Pengembangan aplikasi berbasis web modern dan responsif</li>\r\n            <li><i class=\"bi bi-check-circle\"></i> Aplikasi mobile Android &amp; iOS dengan performa tinggi</li>\r\n            <li><i class=\"bi bi-check-circle\"></i> Aplikasi desktop untuk kebutuhan bisnis dan industri</li>\r\n          </ul>\r\n          <a href=\"#\" class=\"read-more align-self-start\"><span>Read More</span><i class=\"bi bi-arrow-right\"></i></a>\r\n        </div>\r\n      </div>\r\n    </div>\r\n  </div>\r\n</section>','2025-03-18 07:18:07',1,1),
(2,'Section Service','html','<section id=\"services\" class=\"services\">\r\n    <div class=\"container\">\r\n\r\n	    <div class=\"section-title\" data-aos=\"fade-up\">\r\n	        <h2>Layanan Kami</h2>\r\n	        <p>Butuh aplikasi untuk kebutuhan bisnis Anda. Kami menyediakan jasa pembuatan aplikasi berbasis Website, Desktop dan Mobile. Mulai kesuksesan bisnis Anda melalui layanan aplikasi dari kami.</p>\r\n	    </div>\r\n\r\n	    <div class=\"row\">\r\n	    	    	\r\n	    	<div class=\"col-lg-4 col-md-6\" data-aos=\"fade-up\">\r\n	            <div class=\"icon-box\">\r\n	              <div class=\"icon\"><i class=\"bi bi-megaphone\"></i></div>\r\n	              <h4 class=\"title\"><a href=\"https://salimwaresolution.com/aplikasi-mobile\">Aplikasi Mobile</a></h4>\r\n	              <p class=\"description\">Kini zamannya dimana transaksi bisa dilakukan kapanpun dan dimanapun. Kenalkan bisnis anda dengan Platform Aplikasi Mobile.</p>\r\n	              <div class=\"text-center pricing\">\r\n                    <a href=\"https://salimwaresolution.com/aplikasi-mobile\" class=\"btn-buy\">Read More</a>\r\n                  </div>\r\n	            </div>\r\n	        </div>\r\n\r\n	    	    	\r\n	    	<div class=\"col-lg-4 col-md-6\" data-aos=\"fade-up\">\r\n	            <div class=\"icon-box\">\r\n	              <div class=\"icon\"><i class=\"bi bi-globe\"></i></div>\r\n	              <h4 class=\"title\"><a href=\"https://salimwaresolution.com/aplikasi-web\">Aplikasi Web</a></h4>\r\n	              <p class=\"description\">Kembangkan bisnis anda melalui promosi dengan website anda sendiri. Tersedia dengan berbagai macam jenis website mulai dari Ecommerce, Portal Berita, Sekolah, Perusahaan, Profile Pribadi dll.</p>\r\n	              <div class=\"text-center pricing\">\r\n                    <a href=\"https://salimwaresolution.com/aplikasi-web\" class=\"btn-buy\">Read More</a>\r\n                  </div>\r\n	            </div>\r\n	        </div>\r\n\r\n	    	    	\r\n	    	<div class=\"col-lg-4 col-md-6\" data-aos=\"fade-up\">\r\n	            <div class=\"icon-box\">\r\n	              <div class=\"icon\"><i class=\"bi bi-display\"></i></div>\r\n	              <h4 class=\"title\"><a href=\"https://salimwaresolution.com/aplikasi-desktop\">Aplikasi Desktop</a></h4>\r\n	              <p class=\"description\">Aplikasi berbasis Desktop masih menjadi primadona untuk mencatat setiap transaksi di jenis usaha Retail, Restoran, Cafe, Toko Kelontong dll.</p>\r\n	              <div class=\"text-center pricing\">\r\n                    <a href=\"https://salimwaresolution.com/aplikasi-desktop\" class=\"btn-buy\">Read More</a>\r\n                  </div>\r\n	            </div>\r\n	        </div>\r\n\r\n	    		</div>\r\n		    \r\n	</div>\r\n</section>','2025-03-18 07:20:37',2,1),
(105,'Testimoni Customer','testimonials','{\"subtitle\":null,\"items\":[{\"name\":\"Budi Santoso\",\"role\":\"CEO, PT Maju Bersama\",\"rating\":5,\"quote\":\"SalimApps sangat membantu mempercepat transformasi digital sistem perusahaan kami.\"},{\"name\":\"Siti Rahma\",\"role\":\"Founder, Kreasi Digital\",\"rating\":5,\"quote\":\"Tampilan responsif, modern, dan didukung tim support yang sangat responsif.\"}]}','2026-11-03 04:34:46',4,1),
(106,'Hubungi Sekarang','cta','{\"subtitle\":\"Mulai transformasi digital bisnis Anda bersama solusi terbaik kami.\",\"button_text\":\"Mulai Sekarang\",\"button_url\":\"#\",\"bg_color\":\"primary\"}','2026-11-03 04:49:37',5,1),
(113,'Artikel Terbaru','latest_posts','{\"subtitle\":\"Temukan kabar terbaru, wawasan, dan panduan praktis dari kami\",\"post_count\":3}','2026-11-03 04:54:18',7,1),
(317,'Klien & Mitra','clients','{\"subtitle\":\"Dipercaya oleh berbagai perusahaan dan institusi terkemuka\",\"items\":[{\"name\":\"PT Telekomunikasi Indonesia\",\"image\":\"uploads\\/images\\/sections\\/1793851447_abtbhimUjz.jpg\",\"url\":\"#\"},{\"name\":\"Bank Mandiri\",\"image\":\"uploads\\/images\\/sections\\/1793851456_UaRPy29khW.jpg\",\"url\":\"#\"},{\"name\":\"Astra International\",\"image\":\"uploads\\/images\\/sections\\/1793851467_Xg5TBFesLs.png\",\"url\":\"#\"},{\"name\":\"Pertamina\",\"image\":\"uploads\\/images\\/sections\\/1793851471_jLTd0ufqix.png\",\"url\":\"#\"},{\"name\":\"PT. Maju Mundur\",\"image\":\"uploads\\/images\\/sections\\/1793851537_tZHXPzfKHc.jpg\",\"url\":\"#\"},{\"name\":\"PT. Ketar Ketir\",\"image\":\"uploads\\/images\\/sections\\/1793851549_aWZCCK6GCe.jpg\",\"url\":\"#\"}]}','2026-11-05 04:04:34',3,1),
(449,'Pertanyaan yang Sering Diajukan','faq','{\"subtitle\":\"Jawaban cepat seputar layanan kami\",\"items\":[{\"question\":\"Apakah ada garansi layanan?\",\"answer\":\"Ya, kami memberikan garansi pemeliharaan 3 bulan.\"},{\"question\":\"Bagaimana skema pembayaran?\",\"answer\":\"Pembayaran bertahap sesuai milestone proyek.\"}]}','2026-11-05 09:44:53',0,1);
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
(1,'Administrator','[\"menu-dashboard\",\"menu-info\",\"menu-page\",\"menu-post\",\"menu-general\",\"menu-catalog\",\"menu-product\",\"menu-unit\",\"menu-customer\",\"menu-management\",\"menu-user\",\"menu-usergroup\",\"menu-setting\",\"menu-config\",\"menu-design\",\"menu-update\",\"menu-promotion\",\"menu-email\",\"menu-mailtemplate\",\"menu-mailbroadcast\",\"menu-contact\",\"menu-activity-log\",\"menu-login-history\",\"menu-logs\",\"menu-category\"]','2026-02-16 02:46:44',NULL),
(5,'Supervisor','[\"menu-dashboard\",\"menu-general\",\"menu-catalog\",\"menu-product\",\"menu-unit\",\"menu-customer\",\"menu-setting\",\"menu-promotion\",\"menu-email\",\"menu-mailtemplate\"]','2026-02-16 01:16:28','2025-10-31 00:20:49'),
(6,'Author','[\"menu-dashboard\",\"menu-info\",\"menu-page\",\"menu-post\",\"menu-category\"]','2025-10-31 02:20:02','2025-10-31 02:20:02');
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
(1,'salimware99','Salimware Solution','salimwaresolution@gmail.com','08984599966','$2y$10$48qiwOwyIOVzPMC4g8WuteckEXcW7FijFtO1aRxkdmBvqMrwzGTSW',1,'admin','uploads/images/default/general/owner.jpg',1,'BuSHwUWA8Jo52UUBP4MZBpfyfuFtjOkowC0w1NtllTfLtZxI1ujzEvJyiDW8','2025-01-19 02:40:23','2026-02-16 00:03:44'),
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

-- Dump completed on 2026-11-05 16:45:44
