-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: localhost    Database: myfin
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Gaji','income','2025-12-19 21:13:43','2025-12-19 21:13:43'),(3,'Bonus','income','2025-12-19 21:14:35','2025-12-19 21:14:35'),(4,'Makan','expense','2025-12-19 22:11:47','2025-12-19 22:11:47'),(5,'Transport','expense','2025-12-19 22:12:00','2025-12-19 22:12:00'),(6,'Belanja','expense','2025-12-19 22:12:13','2025-12-19 22:12:13'),(8,'Tabungan','expense','2026-01-07 22:05:50','2026-01-08 22:02:54'),(9,'Tagihan','expense','2026-01-07 22:22:40','2026-01-07 22:22:40'),(10,'Dana Darurat','expense','2026-01-07 22:23:46','2026-01-07 22:23:46');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `expenses`
--

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` VALUES (2,1,6,200000.00,'skincare','2025-12-05',NULL,'2025-12-25 23:24:49','2025-12-25 23:25:24'),(3,1,5,50000.00,'bus','2025-12-10',NULL,'2025-12-25 23:28:32','2026-01-07 22:25:12'),(4,1,8,500000.00,'wajib','2025-12-10',NULL,'2026-01-07 22:06:52','2026-01-07 22:24:49'),(5,1,4,10000.00,'Bakso','2026-01-15',NULL,'2026-01-07 22:25:33','2026-01-08 21:19:28'),(6,1,10,15000.00,'tambal ban','2025-12-17',NULL,'2026-01-07 22:26:12','2026-01-07 22:26:12'),(7,1,9,300000.00,'Token','2025-12-09',NULL,'2026-01-07 22:26:44','2026-01-07 22:26:44'),(8,1,8,300000.00,'Mobil','2025-12-16',NULL,'2026-01-07 23:06:58','2026-01-07 23:08:46'),(9,1,9,800000.00,'Cicilan Kereta','2025-12-17',NULL,'2026-01-07 23:07:40','2026-01-07 23:07:40'),(10,1,9,200000.00,'Token','2026-01-09',NULL,'2026-01-08 21:06:36','2026-01-08 22:03:07'),(11,1,6,300000.00,'Skincare','2026-01-07',NULL,'2026-01-08 21:12:41','2026-01-08 21:12:41'),(12,1,5,10000.00,'Gojek','2026-01-08',NULL,'2026-01-08 21:19:52','2026-01-08 21:19:52');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `incomes`
--

LOCK TABLES `incomes` WRITE;
/*!40000 ALTER TABLE `incomes` DISABLE KEYS */;
INSERT INTO `incomes` VALUES (5,1,3,200000.00,'Lemburr','2025-12-26',NULL,'2025-12-25 23:26:22','2026-01-07 23:05:42'),(6,1,1,2000000.00,'pokok','2025-12-05',NULL,'2025-12-25 23:27:31','2026-01-07 22:09:06'),(7,1,1,2000000.00,'Pokok','2026-01-02',NULL,'2026-01-08 21:05:46','2026-01-08 22:03:18');
/*!40000 ALTER TABLE `incomes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_09_02_075243_add_two_factor_columns_to_users_table',1),(5,'2025_12_18_093344_create_categories_table',1),(6,'2025_12_18_093402_create_incomes_table',1),(7,'2025_12_18_093440_create_expenses_table',1),(8,'2025_12_26_060818_add_description_to_incomes_table',2),(9,'2025_12_26_061004_add_description_to_expenses_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES ('annurfaraa@gmail.com','$2y$12$9BUM9jVKHZ0xGijpttqf/OQphXNiRd76i71csZZEKmjvPN40lRcpy','2025-12-26 04:26:16');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('xkGdlX6SoYG7M9RZ0JIaCa21xIUFORhz29rtI4nM',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiY0d6bGRBZUhHdnowR0hkQmx3blRnNmpOc3lQZXMycFFGMXJFT0YyZSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly9teWZpbi50ZXN0L2V4cGVuc2VzP21vbnRoPTEyJnllYXI9MjAyNSI7czo1OiJyb3V0ZSI7czoxNDoiZXhwZW5zZXMuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=',1767956322);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'farra','annurfaraa@gmail.com',NULL,'$2y$12$uURqQBdsvsyJDSCk1cQZreQID8PamWptKaI5vOdgrIz/sFn1M9LJO',NULL,NULL,NULL,NULL,'2025-12-18 03:18:49','2025-12-18 03:18:49');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-09 18:04:41
