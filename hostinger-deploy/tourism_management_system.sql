-- MySQL dump 10.16  Distrib 10.1.32-MariaDB, for Win32 (AMD64)
--
-- Host: localhost    Database: tourism_management_system
-- ------------------------------------------------------
-- Server version	10.1.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `arrival_records`
--

DROP TABLE IF EXISTS `arrival_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `arrival_records` (
  `arrival_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `actual_visitors` int(10) unsigned NOT NULL,
  `arrival_time` datetime NOT NULL,
  `arrival_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'checked_in',
  `user_id` bigint(20) unsigned NOT NULL,
  `reservation_id` bigint(20) unsigned DEFAULT NULL,
  `destination_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`arrival_id`),
  KEY `arrival_records_user_id_foreign` (`user_id`),
  KEY `arrival_records_reservation_id_foreign` (`reservation_id`),
  KEY `arrival_records_destination_id_foreign` (`destination_id`),
  CONSTRAINT `arrival_records_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE SET NULL,
  CONSTRAINT `arrival_records_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`reservation_id`) ON DELETE SET NULL,
  CONSTRAINT `arrival_records_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `arrival_records`
--

LOCK TABLES `arrival_records` WRITE;
/*!40000 ALTER TABLE `arrival_records` DISABLE KEYS */;
INSERT INTO `arrival_records` VALUES (1,2,'2026-12-08 13:15:00','checked_out',1,4,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,4,'2026-12-11 03:23:00','checked_in',2,3,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,3,'2026-12-11 04:23:00','checked_in',1,1,1,'2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `arrival_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destination_facilities`
--

DROP TABLE IF EXISTS `destination_facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destination_facilities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `destination_id` bigint(20) unsigned NOT NULL,
  `facility_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `destination_facilities_destination_id_foreign` (`destination_id`),
  KEY `destination_facilities_facility_id_foreign` (`facility_id`),
  CONSTRAINT `destination_facilities_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE CASCADE,
  CONSTRAINT `destination_facilities_facility_id_foreign` FOREIGN KEY (`facility_id`) REFERENCES `facilities` (`facility_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destination_facilities`
--

LOCK TABLES `destination_facilities` WRITE;
/*!40000 ALTER TABLE `destination_facilities` DISABLE KEYS */;
INSERT INTO `destination_facilities` VALUES (1,1,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,1,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,1,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(4,1,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(5,2,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(6,2,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(7,2,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(8,2,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(9,3,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(10,3,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(11,3,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(12,3,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(13,4,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(14,4,7,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(15,4,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(16,4,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(17,5,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(18,5,8,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(19,5,7,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(20,5,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(21,5,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(22,6,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(23,6,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(24,6,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(25,6,1,'2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `destination_facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destination_images`
--

DROP TABLE IF EXISTS `destination_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destination_images` (
  `image_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `image_path` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destination_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`image_id`),
  KEY `destination_images_destination_id_foreign` (`destination_id`),
  CONSTRAINT `destination_images_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destination_images`
--

LOCK TABLES `destination_images` WRITE;
/*!40000 ALTER TABLE `destination_images` DISABLE KEYS */;
INSERT INTO `destination_images` VALUES (1,'/images/destinations/emerald-lagoon.jpg',1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,'/images/destinations/emerald-lagoon-2.jpg',1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,'/images/destinations/cloudline-ridge.jpg',2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(4,'/images/destinations/cloudline-ridge-2.jpg',2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(5,'/images/destinations/coral-sanctuary.jpg',3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(6,'/images/destinations/heritage-plaza.jpg',4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(7,'/images/destinations/pine-valley.jpg',5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(8,'/images/destinations/limestone-cove.jpg',6,'2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `destination_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destinations`
--

DROP TABLE IF EXISTS `destinations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destinations` (
  `destination_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `destination_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `capacity` int(10) unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `category` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`destination_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destinations`
--

LOCK TABLES `destinations` WRITE;
/*!40000 ALTER TABLE `destinations` DISABLE KEYS */;
INSERT INTO `destinations` VALUES (1,'Emerald Lagoon Eco-Park','A protected karst-ringed tidal lagoon managed under strict daily eco-loop quotas. Visitors enjoy electric-paddle kayaking, boardwalk mangrove tours, and zero-plastic picnic zones.','El Nido Eco-Corridor, Palawan',450.00,120,'available','Island','2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,'Cloudline Ridge Sanctuary','High-altitude cloud forest and sunrise ridge trails overlooking terraced valleys. Timed entry slots protect fragile mossy habitats and prevent summit bottlenecks.','Sagada Highlands, Mountain Province',320.00,80,'available','Highland','2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,'Coral Garden Marine Reserve','Community-stewarded reef sanctuary featuring marked snorkel corridors, guided marine-life briefings, and shore-based sea-turtle conservation kiosks.','Balicasag Zone, Bohol',550.00,60,'available','Island','2026-12-10 21:23:00','2026-12-10 21:23:00'),(4,'Old Stone Heritage Quarter','Preserved colonial cobblestone district and artisan courtyard showcasing heritage architecture, bamboo weaving demonstrations, and regional culinary stalls.','Vigan Heritage Zone, Ilocos Sur',180.00,180,'available','Heritage','2026-12-10 21:23:00','2026-12-10 21:23:00'),(5,'Whispering Pine Eco-Trail','Low-impact woodland loop shaded by century-old Benguet pines, complete with botanical signage, birdwatching decks, and farm-to-table rest pavilions.','Camp John Eco-Reserve, Benguet',240.00,100,'available','Eco-Park','2026-12-10 21:23:00','2026-12-10 21:23:00'),(6,'Limestone Cove & Tidal Caves','Scenic sea-stack cove accessible via low-tide eco-passages with mandatory ranger escort and real-time swell monitoring.','Caramoan Peninsula, Camarines Sur',390.00,90,'available','Eco-Park','2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `destinations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `facilities`
--

DROP TABLE IF EXISTS `facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facilities` (
  `facility_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `facility_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`facility_id`),
  UNIQUE KEY `facilities_facility_name_unique` (`facility_name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facilities`
--

LOCK TABLES `facilities` WRITE;
/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES (1,'Eco-Restrooms','2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,'Guided Trails','2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,'First Aid Station','2026-12-10 21:23:00','2026-12-10 21:23:00'),(4,'Viewing Deck','2026-12-10 21:23:00','2026-12-10 21:23:00'),(5,'Local Craft Market','2026-12-10 21:23:00','2026-12-10 21:23:00'),(6,'Kayak & Boat Dock','2026-12-10 21:23:00','2026-12-10 21:23:00'),(7,'Parking Area','2026-12-10 21:23:00','2026-12-10 21:23:00'),(8,'Picnic Pavilions','2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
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
-- Table structure for table `feedbacks`
--

DROP TABLE IF EXISTS `feedbacks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedbacks` (
  `feedback_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `destination_id` bigint(20) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`feedback_id`),
  KEY `feedbacks_user_id_foreign` (`user_id`),
  KEY `feedbacks_destination_id_foreign` (`destination_id`),
  CONSTRAINT `feedbacks_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE CASCADE,
  CONSTRAINT `feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedbacks`
--

LOCK TABLES `feedbacks` WRITE;
/*!40000 ALTER TABLE `feedbacks` DISABLE KEYS */;
INSERT INTO `feedbacks` VALUES (1,1,1,5,'Timed slots completely eliminated the usual dock congestion. The boardwalk and local kayak vendors were seamless.','2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,2,2,5,'Seeing real-time capacity before booking helped us pick a quiet morning window. Sunrise from the deck was unforgettable.','2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,1,4,4,'Clean heritage paths, QR-style booking check-in took under 30 seconds, and the weaving guild stall was a highlight.','2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `feedbacks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2019_08_19_000000_create_failed_jobs_table',1),(4,'2026_01_01_000001_create_tourist_profiles_table',1),(5,'2026_01_01_000002_create_destinations_table',1),(6,'2026_01_01_000003_create_destination_images_table',1),(7,'2026_01_01_000004_create_facilities_table',1),(8,'2026_01_01_000005_create_destination_facilities_table',1),(9,'2026_01_01_000006_create_time_slots_table',1),(10,'2026_01_01_000007_create_reservations_table',1),(11,'2026_01_01_000008_create_arrival_records_table',1),(12,'2026_01_01_000009_create_vendors_table',1),(13,'2026_01_01_000010_create_feedbacks_table',1),(14,'2026_01_01_000011_create_safety_alerts_table',1),(15,'2026_01_01_000012_create_tourism_reports_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reservations` (
  `reservation_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `visitor_count` int(10) unsigned NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `reservation_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `booking_date` datetime NOT NULL,
  `booking_reference` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slot_id` bigint(20) unsigned NOT NULL,
  `destination_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`reservation_id`),
  UNIQUE KEY `reservations_booking_reference_unique` (`booking_reference`),
  KEY `reservations_slot_id_foreign` (`slot_id`),
  KEY `reservations_destination_id_foreign` (`destination_id`),
  KEY `reservations_user_id_foreign` (`user_id`),
  CONSTRAINT `reservations_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_slot_id_foreign` FOREIGN KEY (`slot_id`) REFERENCES `time_slots` (`slot_id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES (1,3,1350.00,'confirmed','2026-12-10 05:23:00','ECO-2026-1001',1,1,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,2,640.00,'pending','2026-12-11 00:23:00','ECO-2026-1002',17,2,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,4,2200.00,'confirmed','2026-12-09 05:23:00','ECO-2026-1003',29,3,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(4,2,360.00,'completed','2026-12-07 05:23:00','ECO-2026-1004',44,4,1,'2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `safety_alerts`
--

DROP TABLE IF EXISTS `safety_alerts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `safety_alerts` (
  `alert_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `destination_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `policy_update` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`alert_id`),
  KEY `safety_alerts_user_id_foreign` (`user_id`),
  KEY `safety_alerts_destination_id_foreign` (`destination_id`),
  CONSTRAINT `safety_alerts_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE SET NULL,
  CONSTRAINT `safety_alerts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `safety_alerts`
--

LOCK TABLES `safety_alerts` WRITE;
/*!40000 ALTER TABLE `safety_alerts` DISABLE KEYS */;
INSERT INTO `safety_alerts` VALUES (1,7,3,'Coral Reserve Nearing Daily Eco-Cap (92%)','warning','Morning snorkel windows are at 92% capacity. Visitors without confirmed slot references will be redirected to afternoon windows.','Mandatory reef-safe sunscreen inspection at Boat Dock Gate 1 effective immediately.','active','2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,7,2,'Ridge Trail Morning Mist Advisory','advisory','Light mountain fog expected between 05:30 and 07:30. Guided trail buddies and headlamps are required on Upper Ridge.','Maximum group size per ranger escort capped at 12 hikers.','active','2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,7,NULL,'Municipal Zero-Single-Use-Plastic Eco-Loop Policy','info','All registered destinations and accredited local vendors operate under LGU Ordinance 2026-04 prohibiting single-use plastics.','Refillable hydration stations are active at every eco-park entrance.','active','2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `safety_alerts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `time_slots`
--

DROP TABLE IF EXISTS `time_slots`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `time_slots` (
  `slot_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `slot_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `capacity` int(10) unsigned NOT NULL,
  `available_slots` int(10) unsigned NOT NULL,
  `destination_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`slot_id`),
  KEY `time_slots_destination_id_foreign` (`destination_id`),
  CONSTRAINT `time_slots_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `time_slots`
--

LOCK TABLES `time_slots` WRITE;
/*!40000 ALTER TABLE `time_slots` DISABLE KEYS */;
INSERT INTO `time_slots` VALUES (1,'2026-12-11','08:00:00','12:00:00',60,39,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,'2026-12-11','13:00:00','17:00:00',60,41,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,'2026-12-12','08:00:00','12:00:00',60,45,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(4,'2026-12-12','13:00:00','17:00:00',60,48,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(5,'2026-12-13','08:00:00','12:00:00',60,45,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(6,'2026-12-13','13:00:00','17:00:00',60,48,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(7,'2026-12-14','08:00:00','12:00:00',60,45,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(8,'2026-12-14','13:00:00','17:00:00',60,48,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(9,'2026-12-15','08:00:00','12:00:00',60,45,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(10,'2026-12-15','13:00:00','17:00:00',60,48,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(11,'2026-12-16','08:00:00','12:00:00',60,45,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(12,'2026-12-16','13:00:00','17:00:00',60,48,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(13,'2026-12-17','08:00:00','12:00:00',60,45,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(14,'2026-12-17','13:00:00','17:00:00',60,48,1,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(15,'2026-12-11','08:00:00','12:00:00',40,9,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(16,'2026-12-11','13:00:00','17:00:00',40,12,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(17,'2026-12-12','08:00:00','12:00:00',40,30,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(18,'2026-12-12','13:00:00','17:00:00',40,32,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(19,'2026-12-13','08:00:00','12:00:00',40,30,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(20,'2026-12-13','13:00:00','17:00:00',40,32,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(21,'2026-12-14','08:00:00','12:00:00',40,30,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(22,'2026-12-14','13:00:00','17:00:00',40,32,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(23,'2026-12-15','08:00:00','12:00:00',40,30,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(24,'2026-12-15','13:00:00','17:00:00',40,32,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(25,'2026-12-16','08:00:00','12:00:00',40,30,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(26,'2026-12-16','13:00:00','17:00:00',40,32,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(27,'2026-12-17','08:00:00','12:00:00',40,30,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(28,'2026-12-17','13:00:00','17:00:00',40,32,2,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(29,'2026-12-11','08:00:00','12:00:00',30,2,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(30,'2026-12-11','13:00:00','17:00:00',30,5,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(31,'2026-12-12','08:00:00','12:00:00',30,22,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(32,'2026-12-12','13:00:00','17:00:00',30,24,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(33,'2026-12-13','08:00:00','12:00:00',30,22,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(34,'2026-12-13','13:00:00','17:00:00',30,24,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(35,'2026-12-14','08:00:00','12:00:00',30,22,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(36,'2026-12-14','13:00:00','17:00:00',30,24,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(37,'2026-12-15','08:00:00','12:00:00',30,22,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(38,'2026-12-15','13:00:00','17:00:00',30,24,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(39,'2026-12-16','08:00:00','12:00:00',30,22,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(40,'2026-12-16','13:00:00','17:00:00',30,24,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(41,'2026-12-17','08:00:00','12:00:00',30,22,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(42,'2026-12-17','13:00:00','17:00:00',30,24,3,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(43,'2026-12-11','08:00:00','12:00:00',90,49,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(44,'2026-12-11','13:00:00','17:00:00',90,54,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(45,'2026-12-12','08:00:00','12:00:00',90,67,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(46,'2026-12-12','13:00:00','17:00:00',90,72,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(47,'2026-12-13','08:00:00','12:00:00',90,67,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(48,'2026-12-13','13:00:00','17:00:00',90,72,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(49,'2026-12-14','08:00:00','12:00:00',90,67,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(50,'2026-12-14','13:00:00','17:00:00',90,72,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(51,'2026-12-15','08:00:00','12:00:00',90,67,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(52,'2026-12-15','13:00:00','17:00:00',90,72,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(53,'2026-12-16','08:00:00','12:00:00',90,67,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(54,'2026-12-16','13:00:00','17:00:00',90,72,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(55,'2026-12-17','08:00:00','12:00:00',90,67,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(56,'2026-12-17','13:00:00','17:00:00',90,72,4,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(57,'2026-12-11','08:00:00','12:00:00',50,22,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(58,'2026-12-11','13:00:00','17:00:00',50,25,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(59,'2026-12-12','08:00:00','12:00:00',50,37,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(60,'2026-12-12','13:00:00','17:00:00',50,40,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(61,'2026-12-13','08:00:00','12:00:00',50,37,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(62,'2026-12-13','13:00:00','17:00:00',50,40,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(63,'2026-12-14','08:00:00','12:00:00',50,37,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(64,'2026-12-14','13:00:00','17:00:00',50,40,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(65,'2026-12-15','08:00:00','12:00:00',50,37,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(66,'2026-12-15','13:00:00','17:00:00',50,40,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(67,'2026-12-16','08:00:00','12:00:00',50,37,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(68,'2026-12-16','13:00:00','17:00:00',50,40,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(69,'2026-12-17','08:00:00','12:00:00',50,37,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(70,'2026-12-17','13:00:00','17:00:00',50,40,5,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(71,'2026-12-11','08:00:00','12:00:00',45,13,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(72,'2026-12-11','13:00:00','17:00:00',45,16,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(73,'2026-12-12','08:00:00','12:00:00',45,34,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(74,'2026-12-12','13:00:00','17:00:00',45,36,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(75,'2026-12-13','08:00:00','12:00:00',45,34,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(76,'2026-12-13','13:00:00','17:00:00',45,36,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(77,'2026-12-14','08:00:00','12:00:00',45,34,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(78,'2026-12-14','13:00:00','17:00:00',45,36,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(79,'2026-12-15','08:00:00','12:00:00',45,34,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(80,'2026-12-15','13:00:00','17:00:00',45,36,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(81,'2026-12-16','08:00:00','12:00:00',45,34,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(82,'2026-12-16','13:00:00','17:00:00',45,36,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(83,'2026-12-17','08:00:00','12:00:00',45,34,6,'2026-12-10 21:23:00','2026-12-10 21:23:00'),(84,'2026-12-17','13:00:00','17:00:00',45,36,6,'2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `time_slots` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tourism_reports`
--

DROP TABLE IF EXISTS `tourism_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tourism_reports` (
  `report_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `generated_by` bigint(20) unsigned NOT NULL,
  `report_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `period_start` date NOT NULL,
  `period_end` date NOT NULL,
  `summary_json` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`report_id`),
  KEY `tourism_reports_generated_by_foreign` (`generated_by`),
  CONSTRAINT `tourism_reports_generated_by_foreign` FOREIGN KEY (`generated_by`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tourism_reports`
--

LOCK TABLES `tourism_reports` WRITE;
/*!40000 ALTER TABLE `tourism_reports` DISABLE KEYS */;
INSERT INTO `tourism_reports` VALUES (1,3,'Eco-Loop Capacity & Flow','Weekly Municipal Tourist Flow & Eco-Cap Audit','2026-12-04','2026-12-11','{\"total_reservations\":4,\"confirmed_visitors\":11,\"checked_in_visitors\":9,\"total_revenue\":5620,\"top_destination\":\"Coral Garden Marine Reserve\",\"approved_vendors\":3,\"active_alerts\":3}','Coral Garden Marine Reserve approached 92% morning capacity; afternoon redistribution recommended.','2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,3,'Vendor & Revenue Summary','Monthly Accredited Vendor Integration Report','2026-11-11','2026-12-11','{\"total_reservations\":4,\"confirmed_visitors\":11,\"checked_in_visitors\":9,\"total_revenue\":5620,\"top_destination\":\"Emerald Lagoon Eco-Park\",\"approved_vendors\":3,\"active_alerts\":3}','Three local MSMEs accredited and linked to eco-loop destinations; one marine gear vendor awaiting LGU inspection.','2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `tourism_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tourist_profiles`
--

DROP TABLE IF EXISTS `tourist_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tourist_profiles` (
  `profile_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `contact_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_picture` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`profile_id`),
  KEY `tourist_profiles_user_id_foreign` (`user_id`),
  CONSTRAINT `tourist_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tourist_profiles`
--

LOCK TABLES `tourist_profiles` WRITE;
/*!40000 ALTER TABLE `tourist_profiles` DISABLE KEYS */;
INSERT INTO `tourist_profiles` VALUES (1,'+63 917 555 0142','142 Katipunan Ave, Quezon City',NULL,1,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(2,'+63 918 555 0199','88 Bonifacio High St, Taguig',NULL,2,'2026-12-10 21:22:59','2026-12-10 21:22:59');
/*!40000 ALTER TABLE `tourist_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `user_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tourist',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Elena Santos','tourist@tourism.test','$2y$10$AI0.y3wfeBcDp8//cnm59uPKr..z88I0lZVuFPAf7bscGb0A945Xi','tourist',NULL,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(2,'Marco Villanueva','marco@tourism.test','$2y$10$AI0.y3wfeBcDp8//cnm59uPKr..z88I0lZVuFPAf7bscGb0A945Xi','tourist',NULL,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(3,'Dir. Mateo Reyes','lgu@tourism.test','$2y$10$AI0.y3wfeBcDp8//cnm59uPKr..z88I0lZVuFPAf7bscGb0A945Xi','admin_lgu',NULL,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(4,'Camille Mendoza','manager@tourism.test','$2y$10$AI0.y3wfeBcDp8//cnm59uPKr..z88I0lZVuFPAf7bscGb0A945Xi','destination_manager',NULL,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(5,'Aling Rosa Navarro','vendor@tourism.test','$2y$10$AI0.y3wfeBcDp8//cnm59uPKr..z88I0lZVuFPAf7bscGb0A945Xi','vendor',NULL,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(6,'Kuya Benjie Cruz','vendor2@tourism.test','$2y$10$AI0.y3wfeBcDp8//cnm59uPKr..z88I0lZVuFPAf7bscGb0A945Xi','vendor',NULL,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(7,'Capt. Rafael Bautista','safety@tourism.test','$2y$10$AI0.y3wfeBcDp8//cnm59uPKr..z88I0lZVuFPAf7bscGb0A945Xi','safety_personnel',NULL,'2026-12-10 21:22:59','2026-12-10 21:22:59'),(8,'Jean Robles','roblesjean858@gmail.com','$2y$10$yFiXqqaQ5OBYaeS.ZRZO5ewFo6HkvJ2bpceo54Xa2ExK85k.UWqcW','vendor',NULL,'2026-12-11 05:23:00','2026-12-11 05:23:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendors` (
  `vendor_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `destination_id` bigint(20) unsigned DEFAULT NULL,
  `business_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `products_services` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_number` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`vendor_id`),
  KEY `vendors_user_id_foreign` (`user_id`),
  KEY `vendors_destination_id_foreign` (`destination_id`),
  CONSTRAINT `vendors_destination_id_foreign` FOREIGN KEY (`destination_id`) REFERENCES `destinations` (`destination_id`) ON DELETE SET NULL,
  CONSTRAINT `vendors_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
INSERT INTO `vendors` VALUES (1,5,1,'Lagoon Bamboo & Kayak Outfitters','Eco-Gear & Rentals','Dry bags, reef-safe mineral sunscreen, bamboo water flasks, and guided paddleboard briefings.','+63 917 882 1104','approved','2026-12-10 21:23:00','2026-12-10 21:23:00'),(2,6,2,'Cordillera Harvest Roastery','Local Food & Coffee','Single-origin Sagada Arabica pour-overs, red-rice suman, and zero-waste trail snack packs.','+63 917 882 2208','approved','2026-12-10 21:23:00','2026-12-10 21:23:00'),(3,6,4,'Inabel Loom Artisans Guild','Handicrafts & Souvenirs','Handwoven Abel Iloco scarves, natural-dye pouches, and live heritage weaving workshops.','+63 917 882 3312','approved','2026-12-10 21:23:00','2026-12-10 21:23:00'),(4,5,3,'Reef Safe Snorkel Rentals','Eco-Gear & Rentals','Sanitized panoramic snorkel sets, buoyancy vests, and waterproof fish-ID slates.','+63 917 882 4419','pending','2026-12-10 21:23:00','2026-12-10 21:23:00');
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'tourism_management_system'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11 13:36:34
