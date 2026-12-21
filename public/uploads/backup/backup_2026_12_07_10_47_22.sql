-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: gsoftwar_pmz
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `activities`
--

DROP TABLE IF EXISTS `activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `type` varchar(20) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time` time DEFAULT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activities`
--

LOCK TABLES `activities` WRITE;
/*!40000 ALTER TABLE `activities` DISABLE KEYS */;
INSERT INTO `activities` VALUES (1,5,'ESTIMATION',1,'s',NULL,NULL,NULL,0,1,'2026-05-03 21:47:15','2026-05-03 22:27:05'),(2,5,'PRODUCT',29,'rtttr',NULL,NULL,NULL,1,1,'2026-05-03 22:24:02','2026-05-03 22:26:57'),(3,2,'PROJECT',2,'bhjhjg','<p>m,m,nn,n,</p>','2026-04-29','18:58:00',0,1,'2026-05-05 07:58:18','2026-05-05 07:58:18');
/*!40000 ALTER TABLE `activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_users`
--

DROP TABLE IF EXISTS `activity_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `activity_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_users`
--

LOCK TABLES `activity_users` WRITE;
/*!40000 ALTER TABLE `activity_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `administrators`
--

DROP TABLE IF EXISTS `administrators`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `administrators` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `login_email` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `password` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `profile_image` varchar(255) NOT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `last_login_ip` varchar(150) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `last_login_time` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `hash_token` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'A - for active , I - for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `administrators`
--

LOCK TABLES `administrators` WRITE;
/*!40000 ALTER TABLE `administrators` DISABLE KEYS */;
INSERT INTO `administrators` VALUES (1,'SYNCORA SUPER ADMIN','pmztesting@yopmail.com','173f9260b1ccdd6644b19a529d3b2d04','1542368762_5beeadfabeb13.jpg','','::1','Mon, July 1, 2024, 3:01 pm','',1,'2025-12-09 08:08:39','2026-07-08 07:06:25'),(2,'RJ Testing','rjtest@yopmail.com','e10adc3949ba59abbe56e057f20f883e','','c909563714571b77ad0d6e12c9531b4d','::1','Mon, July 1, 2024, 3:01 pm','',1,'2025-12-09 08:08:39','2026-08-17 03:52:43');
/*!40000 ALTER TABLE `administrators` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `api`
--

DROP TABLE IF EXISTS `api`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `api` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `header_token` varchar(255) NOT NULL,
  `base_url` text NOT NULL,
  `link` text NOT NULL,
  `parameter` text NOT NULL,
  `parameter_value` varchar(255) NOT NULL,
  `status` tinyint(2) NOT NULL DEFAULT 1,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api`
--

LOCK TABLES `api` WRITE;
/*!40000 ALTER TABLE `api` DISABLE KEYS */;
/*!40000 ALTER TABLE `api` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `birthday_templates`
--

DROP TABLE IF EXISTS `birthday_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `birthday_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  `email_key` varchar(50) DEFAULT NULL,
  `template` int(11) DEFAULT NULL,
  `email_signature` text DEFAULT NULL,
  `email_from` varchar(50) DEFAULT NULL,
  `email_to` varchar(10) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `birthday_templates`
--

LOCK TABLES `birthday_templates` WRITE;
/*!40000 ALTER TABLE `birthday_templates` DISABLE KEYS */;
INSERT INTO `birthday_templates` VALUES (1,'Birthday Mail to Developers','birthday_mail_for_developers',5,NULL,'raajaud@gmail.com','roles6',1);
/*!40000 ALTER TABLE `birthday_templates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_roles`
--

DROP TABLE IF EXISTS `branch_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `name` tinytext DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for active, 0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_roles`
--

LOCK TABLES `branch_roles` WRITE;
/*!40000 ALTER TABLE `branch_roles` DISABLE KEYS */;
INSERT INTO `branch_roles` VALUES (1,2,'BOWNER',0,1,'2026-04-02 08:35:46','2026-04-02 08:35:46');
/*!40000 ALTER TABLE `branch_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branch_social_media_platforms`
--

DROP TABLE IF EXISTS `branch_social_media_platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branch_social_media_platforms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` int(11) NOT NULL,
  `social_media_platform_id` varchar(20) DEFAULT NULL,
  `platform_name` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branch_social_media_platforms`
--

LOCK TABLES `branch_social_media_platforms` WRITE;
/*!40000 ALTER TABLE `branch_social_media_platforms` DISABLE KEYS */;
INSERT INTO `branch_social_media_platforms` VALUES (2,5,'4',NULL,'x.com',1,'2026-09-09 00:56:40','2026-09-09 00:56:40');
/*!40000 ALTER TABLE `branch_social_media_platforms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `branches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` tinytext NOT NULL,
  `email` varchar(150) NOT NULL,
  `alt_email` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `alt_country_id` int(11) DEFAULT NULL,
  `alt_contact` varchar(100) DEFAULT NULL,
  `person_first_name` varchar(100) DEFAULT NULL,
  `person_title` varchar(255) DEFAULT NULL,
  `person_middle_name` varchar(255) DEFAULT NULL,
  `person_last_name` varchar(255) DEFAULT NULL,
  `person_role` varchar(100) DEFAULT NULL,
  `valid_till` date DEFAULT NULL,
  `logo` varchar(150) DEFAULT NULL,
  `p_postal_address` varchar(255) DEFAULT NULL,
  `p_country` int(11) DEFAULT NULL,
  `p_state` int(11) DEFAULT NULL,
  `p_city` varchar(100) DEFAULT NULL,
  `p_zip` varchar(50) DEFAULT NULL,
  `p_nearest_landmark` varchar(255) DEFAULT NULL,
  `same_as` int(1) NOT NULL DEFAULT 0,
  `c_country` int(11) DEFAULT NULL,
  `c_state` int(11) DEFAULT NULL,
  `c_city` int(11) DEFAULT NULL,
  `c_postal_address` varchar(255) DEFAULT NULL,
  `c_zip` varchar(20) DEFAULT NULL,
  `c_nearest_landmark` varchar(255) DEFAULT NULL,
  `pan_card` varchar(50) DEFAULT NULL,
  `gstin_no` varchar(50) DEFAULT NULL,
  `licence_no` varchar(50) DEFAULT NULL,
  `date_of_incorporation` date DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `website` tinytext DEFAULT NULL,
  `password` text DEFAULT NULL,
  `admin_type` enum('SA','A') NOT NULL DEFAULT 'A' COMMENT 'SA for Super Admin, A for Admin',
  `verification_code` varchar(20) DEFAULT NULL,
  `is_verified` tinyint(4) NOT NULL DEFAULT 0,
  `last_login_ip` varchar(150) DEFAULT NULL,
  `last_login_time` varchar(255) DEFAULT NULL,
  `hash_token` varchar(255) DEFAULT NULL,
  `module_access` tinytext DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1 COMMENT '1 for active, 0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `branches`
--

LOCK TABLES `branches` WRITE;
/*!40000 ALTER TABLE `branches` DISABLE KEYS */;
INSERT INTO `branches` VALUES (1,2,'KOLKATA','nextsolutions@yopmail.com','partha@zabingo.com',101,'9239076869',NULL,NULL,'PARTHA','Mr',NULL,'ROY','1',NULL,NULL,'A-25/8 Vip Park , Kolkata -700101',101,41,'1','700101',NULL,1,0,0,0,'','','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'A',NULL,0,NULL,NULL,NULL,NULL,1,'2026-04-02 08:37:06','2026-04-02 08:37:06'),(2,3,'Demo2','ana@yopmail.com',NULL,101,'9876543210',NULL,NULL,'ana','Mr',NULL,'kar',NULL,NULL,NULL,'Kolkata',101,41,'1','700001',NULL,1,0,0,0,'','','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'A',NULL,0,NULL,NULL,NULL,NULL,1,'2026-06-30 00:54:31','2026-06-30 00:54:31'),(3,4,'Test 1','randhir.zabingo@gmail.com',NULL,101,'8240493405',NULL,NULL,'T','Mr',NULL,'1',NULL,NULL,NULL,'kolkata',101,41,'18','700159',NULL,1,0,0,0,'','','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'A',NULL,0,NULL,NULL,NULL,NULL,1,'2026-07-06 01:25:27','2026-07-06 01:31:22'),(4,7,'KOLKATA','partha.roy@gmail.cm',NULL,101,'989898989',NULL,NULL,'PARTHA','Mr',NULL,'ROY','2',NULL,NULL,'599 D D road',101,41,'1','700101',NULL,1,0,0,0,'','','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'A',NULL,0,NULL,NULL,NULL,NULL,1,'2026-07-14 07:50:22','2026-07-14 07:50:35'),(5,9,'HEAD BRANCH','bb@gmail.com',NULL,101,'9889999999',NULL,NULL,'P','Mr',NULL,'R','4',NULL,NULL,'axsaxdasdsad',101,41,'1','890000',NULL,1,0,0,0,'','','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'A',NULL,0,NULL,NULL,NULL,NULL,1,'2026-09-09 00:56:06','2026-09-09 01:03:15');
/*!40000 ALTER TABLE `branches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bugs`
--

DROP TABLE IF EXISTS `bugs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bugs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bugs`
--

LOCK TABLES `bugs` WRITE;
/*!40000 ALTER TABLE `bugs` DISABLE KEYS */;
/*!40000 ALTER TABLE `bugs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_document_categories`
--

DROP TABLE IF EXISTS `business_document_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `business_document_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_document_categories`
--

LOCK TABLES `business_document_categories` WRITE;
/*!40000 ALTER TABLE `business_document_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `business_document_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_documents`
--

DROP TABLE IF EXISTS `business_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `business_documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `category_ids` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_documents`
--

LOCK TABLES `business_documents` WRITE;
/*!40000 ALTER TABLE `business_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `business_documents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `business_types`
--

DROP TABLE IF EXISTS `business_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `business_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `business_types`
--

LOCK TABLES `business_types` WRITE;
/*!40000 ALTER TABLE `business_types` DISABLE KEYS */;
INSERT INTO `business_types` VALUES (1,101,'Sole Proprietorship',1,'2026-04-01 07:21:44','2026-04-01 07:21:44'),(2,101,'Partnership Firm',1,'2026-04-01 07:22:15','2026-04-01 07:22:15'),(3,101,'Limited Liability Partnership (LLP)',1,'2026-04-01 07:23:06','2026-04-01 07:23:06'),(4,101,'Private Limited Company (Pvt Ltd)',1,'2026-04-01 07:23:35','2026-04-01 07:23:35'),(5,101,'Public Limited Company (Ltd)',1,'2026-04-01 07:23:48','2026-04-01 07:23:48'),(6,101,'One Person Company (OPC)',1,'2026-04-01 07:24:00','2026-04-01 07:24:00'),(7,101,'Hindu Undivided Family (HUF)',1,'2026-04-01 07:24:11','2026-04-01 07:24:11'),(8,101,'Section 8 Company (Non-Profit)',1,'2026-04-01 07:24:57','2026-04-01 07:24:57'),(9,101,'Trust',1,'2026-04-01 07:25:06','2026-04-01 07:25:06'),(10,101,'Society',1,'2026-04-01 07:25:28','2026-04-01 07:25:28'),(11,101,'Cooperative Society',1,'2026-04-01 07:25:42','2026-04-01 07:25:42'),(12,101,'Government Organization',1,'2026-04-01 07:25:55','2026-04-01 07:25:55'),(13,101,'Public Sector Undertaking (PSU)',1,'2026-04-01 07:26:06','2026-04-01 07:26:06'),(14,101,'Non-Governmental Organization (NGO)',1,'2026-04-01 07:26:19','2026-04-01 07:26:19'),(15,101,'Joint Venture (JV)',1,'2026-04-01 07:26:30','2026-04-01 07:26:30'),(16,101,'Subsidiary Company',1,'2026-04-01 07:26:48','2026-04-01 07:26:48'),(17,101,'Holding Company',1,'2026-04-01 07:26:59','2026-04-01 07:26:59'),(18,101,'Foreign Company',1,'2026-04-01 07:27:12','2026-04-01 07:27:12'),(19,101,'Franchise Business',1,'2026-04-01 07:27:29','2026-04-01 07:27:29'),(20,101,'Startup (Registered Entity)',1,'2026-04-01 07:27:42','2026-04-01 07:27:42'),(21,101,'Small Business / MSME',1,'2026-04-01 07:27:54','2026-04-01 07:27:54'),(22,101,'Producer Company',1,'2026-04-01 07:28:03','2026-04-01 07:28:03');
/*!40000 ALTER TABLE `business_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `calculation`
--

DROP TABLE IF EXISTS `calculation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `calculation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `v_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `service` varchar(150) NOT NULL,
  `service_cost` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1 for paid , 0 for unpaid',
  `create_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calculation`
--

LOCK TABLES `calculation` WRITE;
/*!40000 ALTER TABLE `calculation` DISABLE KEYS */;
/*!40000 ALTER TABLE `calculation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `check_lists`
--

DROP TABLE IF EXISTS `check_lists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `check_lists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `name` tinytext DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for active, 0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `check_lists`
--

LOCK TABLES `check_lists` WRITE;
/*!40000 ALTER TABLE `check_lists` DISABLE KEYS */;
INSERT INTO `check_lists` VALUES (1,2,'TEST DATA',0,1,'2026-04-17 04:15:45','2026-04-17 04:15:45');
/*!40000 ALTER TABLE `check_lists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `country_id` int(11) NOT NULL DEFAULT 101,
  `state_id` int(11) DEFAULT NULL,
  `district_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=449 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cities`
--

LOCK TABLES `cities` WRITE;
/*!40000 ALTER TABLE `cities` DISABLE KEYS */;
INSERT INTO `cities` VALUES (1,101,41,1,'Kolkata',1,'2020-02-26 13:46:41','2026-07-13 07:56:59'),(2,101,41,1,'Asansol',1,'2020-02-26 13:46:41','2026-07-13 07:57:05'),(3,101,41,1,'Siliguri',1,'2020-02-26 13:46:41','2026-07-13 07:57:07'),(4,101,41,1,'Durgapur',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(5,101,41,1,'Bardhaman',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(6,101,41,1,'English Bazar',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(7,101,41,1,'Baharampur',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(8,101,41,1,'Habra',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(9,101,41,1,'Kharagpur',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(10,101,41,1,'Shantipur',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(11,101,41,1,'Dankuni',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(12,101,41,1,'Dhulian',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(13,101,41,1,'Ranaghat',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(14,101,41,1,'Haldia',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(15,101,41,1,'Raiganj',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(16,101,41,1,'Krishnanagar',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(17,101,41,1,'Nabadwip',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(18,101,41,1,'Medinipur',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(19,101,41,1,'Jalpaiguri',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(20,101,41,1,'Balurghat',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(21,101,41,1,'Basirhat',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(22,101,41,1,'Bankura',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(23,101,41,1,'Chakdaha',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(24,101,41,1,'Darjeeling',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(25,101,41,1,'Alipurduar',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(26,101,41,1,'Purulia',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(27,101,41,1,'Jangipur',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(28,101,41,1,'Bangaon',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(29,101,41,1,'Cooch Behar',1,'2020-02-26 13:46:41','2025-01-15 15:08:46'),(30,101,41,NULL,'Howrah',1,'2025-06-10 09:09:32','2025-06-10 09:09:32'),(31,101,1,NULL,'AdilabadNorth and Middle Andaman',1,'2025-06-19 05:49:24','2026-07-13 08:52:13'),(32,101,1,NULL,'South Andaman',1,'2025-07-01 12:51:20','2026-07-13 08:52:34'),(33,101,1,NULL,'Nicobar',1,'2026-07-01 23:40:37','2026-07-13 08:52:44'),(34,101,2,NULL,'Adilabad',1,'2026-07-13 08:53:07','2026-07-13 08:55:22'),(35,101,2,NULL,'Anantapur',1,'2026-07-13 08:53:10','2026-07-13 08:56:02'),(36,101,2,NULL,'Chittoor',1,'2026-07-13 08:53:19','2026-07-13 08:56:08'),(37,101,2,NULL,'East Godavari',1,'2026-07-13 08:53:07','2026-07-13 08:56:17'),(38,101,2,NULL,'Guntur',1,'2026-07-13 08:53:10','2026-07-13 08:56:21'),(39,101,2,NULL,'Hyderabad',1,'2026-07-13 08:53:19','2026-07-13 08:56:25'),(40,101,2,NULL,'Kadapa',1,'2026-07-13 08:53:07','2026-07-13 08:56:30'),(41,101,2,NULL,'Karimnagar',1,'2026-07-13 08:53:10','2026-07-13 08:56:35'),(42,101,2,NULL,'Khammam',1,'2026-07-13 08:53:19','2026-07-13 08:56:40'),(43,101,2,NULL,'Krishna',1,'2026-07-13 08:53:07','2026-07-13 08:56:45'),(44,101,2,NULL,'Kurnool',1,'2026-07-13 08:53:10','2026-07-13 08:56:49'),(45,101,2,NULL,'Mahbubnagar',1,'2026-07-13 08:53:19','2026-07-13 08:56:54'),(46,101,2,NULL,'Medak',1,'2026-07-13 08:53:07','2026-07-13 08:57:02'),(47,101,2,NULL,'Nalgonda',1,'2026-07-13 08:53:10','2026-07-13 08:57:06'),(48,101,2,NULL,'Nellore',1,'2026-07-13 08:53:19','2026-07-13 08:57:15'),(49,101,2,NULL,'Nizamabad',1,'2026-07-13 08:53:07','2026-07-13 08:57:16'),(50,101,2,NULL,'Prakasam',1,'2026-07-13 08:53:10','2026-07-13 08:57:21'),(51,101,2,NULL,'Rangareddi',1,'2026-07-13 08:53:19','2026-07-13 08:58:05'),(52,101,2,NULL,'Srikakulam',1,'2026-07-13 08:53:07','2026-07-13 08:58:12'),(53,101,2,NULL,'Vishakhapatnam',1,'2026-07-13 08:53:10','2026-07-13 08:58:16'),(54,101,2,NULL,'Vizianagaram',1,'2026-07-13 08:53:19','2026-07-13 08:58:23'),(55,101,2,NULL,'Warangal',1,'2026-07-13 08:53:07','2026-07-13 08:58:34'),(56,101,2,NULL,'West Godavari',1,'2026-07-13 08:53:10','2026-07-13 08:58:39'),(57,101,3,NULL,'Anjaw',1,'2026-07-13 08:53:19','2026-07-13 08:59:19'),(58,101,3,NULL,'Changlang',1,'2026-07-13 08:53:07','2026-07-13 08:59:23'),(59,101,3,NULL,'East Kameng',1,'2026-07-13 08:53:10','2026-07-13 08:59:24'),(60,101,3,NULL,'Lohit',1,'2026-07-13 08:53:19','2026-07-13 08:59:36'),(61,101,3,NULL,'Lower Subansiri',1,'2026-07-13 08:53:07','2026-07-13 08:59:41'),(62,101,3,NULL,'Papum Pare',1,'2026-07-13 08:53:10','2026-07-13 08:59:46'),(63,101,3,NULL,'Tirap',1,'2026-07-13 08:53:19','2026-07-13 09:00:11'),(64,101,3,NULL,'Dibang Valley',1,'2026-07-13 08:53:07','2026-07-13 09:00:13'),(65,101,3,NULL,'Upper Subansiri',1,'2026-07-13 08:53:10','2026-07-13 09:00:15'),(66,101,3,NULL,'West Kameng',1,'2026-07-13 08:53:19','2026-07-13 09:00:17'),(67,101,4,NULL,'Barpeta',1,'2026-07-13 08:53:07','2026-07-13 09:01:11'),(68,101,4,NULL,'Bongaigaon',1,'2026-07-13 08:53:10','2026-07-13 09:01:17'),(69,101,4,NULL,'Cachar',1,'2026-07-13 08:53:19','2026-07-13 09:01:21'),(70,101,4,NULL,'Darrang',1,'2026-07-13 08:53:07','2026-07-13 09:01:27'),(71,101,4,NULL,'Dhemaji',1,'2026-07-13 08:53:10','2026-07-13 09:01:32'),(72,101,4,NULL,'Dhubri',1,'2026-07-13 08:53:19','2026-07-13 09:01:36'),(73,101,4,NULL,'Dibrugarh',1,'2026-07-13 08:53:07','2026-07-13 09:01:40'),(74,101,4,NULL,'Goalpara',1,'2026-07-13 08:53:10','2026-07-13 09:01:45'),(75,101,4,NULL,'Golaghat',1,'2026-07-13 08:53:19','2026-07-13 09:01:50'),(76,101,4,NULL,'Hailakandi',1,'2026-07-13 08:53:07','2026-07-13 09:04:54'),(77,101,4,NULL,'Jorhat',1,'2026-07-13 08:53:10','2026-07-13 09:04:57'),(78,101,4,NULL,'Karbi Anglong',1,'2026-07-13 08:53:19','2026-07-13 09:04:58'),(79,101,4,NULL,'Karimganj',1,'2026-07-13 08:53:07','2026-07-13 09:05:00'),(80,101,4,NULL,'Kokrajhar',1,'2026-07-13 08:53:10','2026-07-13 09:05:01'),(81,101,4,NULL,'Lakhimpur',1,'2026-07-13 08:53:19','2026-07-13 09:05:03'),(82,101,4,NULL,'Marigaon',1,'2026-07-13 08:53:07','2026-07-13 09:05:05'),(83,101,4,NULL,'Nagaon',1,'2026-07-13 08:53:10','2026-07-13 09:05:07'),(84,101,4,NULL,'Nalbari',1,'2026-07-13 08:53:19','2026-07-13 09:05:09'),(85,101,4,NULL,'North Cachar Hills',1,'2026-07-13 08:53:07','2026-07-13 09:05:11'),(86,101,4,NULL,'Sibsagar',1,'2026-07-13 08:53:10','2026-07-13 09:05:13'),(87,101,4,NULL,'Sonitpur',1,'2026-07-13 08:53:19','2026-07-13 09:05:15'),(88,101,4,NULL,'Tinsukia',1,'2026-07-13 08:53:07','2026-07-13 09:05:17'),(89,101,5,NULL,'Araria',1,'2026-07-13 08:53:10','2026-07-13 09:16:06'),(90,101,5,NULL,'Aurangabad',1,'2026-07-13 08:53:19','2026-07-13 09:56:23'),(91,101,5,NULL,'Banka',1,'2026-07-13 08:53:07','2026-07-13 09:56:25'),(92,101,5,NULL,'Begusarai',1,'2026-07-13 08:53:10','2026-07-13 09:56:27'),(93,101,5,NULL,'Bhagalpur',1,'2026-07-13 08:53:19','2026-07-13 09:56:29'),(94,101,5,NULL,'Bhojpur',1,'2026-07-13 08:53:07','2026-07-13 09:56:31'),(95,101,5,NULL,'Buxar',1,'2026-07-13 08:53:10','2026-07-13 09:56:33'),(96,101,5,NULL,'Darbhanga',1,'2026-07-13 08:53:19','2026-07-13 09:56:34'),(97,101,5,NULL,'Purba Champaran',1,'2026-07-13 08:53:07','2026-07-13 09:56:37'),(98,101,5,NULL,'Gaya',1,'2026-07-13 08:53:10','2026-07-13 09:56:36'),(99,101,5,NULL,'Gopalganj',1,'2026-07-13 08:53:19','2026-07-13 09:56:38'),(100,101,5,NULL,'Jamui',1,'2026-07-13 08:53:07','2026-07-13 09:56:40'),(101,101,5,NULL,'Jehanabad',1,'2026-07-13 08:53:10','2026-07-13 09:57:00'),(102,101,5,NULL,'Khagaria',1,'2026-07-13 08:53:19','2026-07-13 10:00:09'),(103,101,5,NULL,'Kishanganj',1,'2026-07-13 08:53:07','2026-07-13 10:00:08'),(104,101,5,NULL,'Kaimur',1,'2026-07-13 08:53:10','2026-07-13 10:00:06'),(105,101,5,NULL,'Katihar',1,'2026-07-13 08:53:19','2026-07-13 10:00:03'),(106,101,5,NULL,'Lakhisarai',1,'2026-07-13 08:53:07','2026-07-13 10:00:01'),(107,101,5,NULL,'Madhubani',1,'2026-07-13 08:53:10','2026-07-13 10:00:00'),(108,101,5,NULL,'Munger',1,'2026-07-13 08:53:19','2026-07-13 09:59:58'),(109,101,5,NULL,'Madhepura',1,'2026-07-13 08:53:07','2026-07-13 09:59:55'),(110,101,5,NULL,'Muzaffarpur',1,'2026-07-13 08:53:10','2026-07-13 09:59:52'),(111,101,5,NULL,'Nalanda',1,'2026-07-13 08:53:19','2026-07-13 09:59:49'),(112,101,5,NULL,'Nawada',1,'2026-07-13 08:53:07','2026-07-13 09:59:48'),(113,101,5,NULL,'Patna',1,'2026-07-13 08:53:10','2026-07-13 09:59:46'),(114,101,5,NULL,'Purnia',1,'2026-07-13 08:53:19','2026-07-13 09:59:45'),(115,101,5,NULL,'Rohtas',1,'2026-07-13 08:53:07','2026-07-13 09:59:44'),(116,101,5,NULL,'Saharsa',1,'2026-07-13 08:53:10','2026-07-13 09:59:35'),(117,101,5,NULL,'Samastipur',1,'2026-07-13 08:53:19','2026-07-13 09:59:33'),(118,101,5,NULL,'Sheohar',1,'2026-07-13 08:53:07','2026-07-13 09:59:31'),(119,101,5,NULL,'Sheikhpura',1,'2026-07-13 08:53:10','2026-07-13 09:59:30'),(120,101,5,NULL,'Saran',1,'2026-07-13 08:53:19','2026-07-13 09:59:28'),(121,101,5,NULL,'Sitamarhi',1,'2026-07-13 08:53:07','2026-07-13 09:59:26'),(122,101,5,NULL,'Supaul',1,'2026-07-13 08:53:10','2026-07-13 09:59:25'),(123,101,5,NULL,'Siwan',1,'2026-07-13 08:53:19','2026-07-13 09:59:24'),(124,101,5,NULL,'Vaishali',1,'2026-07-13 08:53:07','2026-07-13 09:59:22'),(125,101,5,NULL,'Pashchim Champaran',1,'2026-07-13 08:53:10','2026-07-13 09:59:21'),(126,101,6,NULL,'Chandigarh',1,'2026-07-13 08:53:19','2026-07-13 10:01:05'),(127,101,7,NULL,'Raipur',1,'2026-07-13 08:53:07','2026-07-13 10:03:11'),(128,101,7,NULL,'Bhilai & Durg',1,'2026-07-13 08:53:10','2026-07-13 10:03:12'),(129,101,7,NULL,'Bilaspur',1,'2026-07-13 08:53:19','2026-07-13 10:03:14'),(130,101,7,NULL,'Korba',1,'2026-07-13 08:53:07','2026-07-13 10:03:15'),(131,101,7,NULL,'Raigarh',1,'2026-07-13 08:53:10','2026-07-13 10:03:17'),(132,101,8,NULL,'Dadra',1,'2026-07-13 08:53:19','2026-07-13 10:04:35'),(133,101,8,NULL,'Amli',1,'2026-07-13 08:53:07','2026-07-13 10:04:37'),(134,101,8,NULL,'Khanvel',1,'2026-07-13 08:53:10','2026-07-13 10:04:39'),(135,101,8,NULL,'Dudhani',1,'2026-07-13 08:53:19','2026-07-13 10:04:45'),(136,101,8,NULL,'Athal',1,'2026-07-13 08:53:07','2026-07-13 10:04:49'),(137,101,8,NULL,'Vasona',1,'2026-07-13 08:53:10','2026-07-13 10:04:47'),(138,101,9,NULL,'Diu',1,'2026-07-13 08:53:19','2026-07-13 10:05:29'),(139,101,9,NULL,'Daman',1,'2026-07-13 08:53:07','2026-07-13 10:05:31'),(140,101,10,NULL,'Central Delhi',1,'2026-07-13 08:53:10','2026-07-13 10:07:23'),(141,101,10,NULL,'East Delhi',1,'2026-07-13 08:53:19','2026-07-13 10:07:30'),(142,101,10,NULL,'New Delhi',1,'2026-07-13 08:53:07','2026-07-13 10:07:32'),(143,101,10,NULL,'North Delhi',1,'2026-07-13 08:53:10','2026-07-13 10:07:31'),(144,101,10,NULL,'North East Delhi',1,'2026-07-13 08:53:19','2026-07-13 10:07:40'),(145,101,10,NULL,'North West Delhi',1,'2026-07-13 08:53:07','2026-07-13 10:07:38'),(146,101,10,NULL,'South Delhi',1,'2026-07-13 08:53:10','2026-07-13 10:07:42'),(147,101,10,NULL,'South West Delhi',1,'2026-07-13 08:53:19','2026-07-13 10:07:37'),(148,101,10,NULL,'West Delhi',1,'2026-07-13 08:53:07','2026-07-13 10:07:35'),(149,101,11,NULL,'North Goa',1,'2026-07-13 08:53:10','2026-07-13 10:08:10'),(150,101,11,NULL,'South Goa',1,'2026-07-13 08:53:19','2026-07-13 10:08:18'),(151,101,12,NULL,'Ahmedabad',1,'2026-07-13 08:53:07','2026-07-13 10:11:05'),(152,101,12,NULL,'Amreli District',1,'2026-07-13 08:53:10','2026-07-13 10:14:09'),(153,101,12,NULL,'Anand',1,'2026-07-13 08:53:19','2026-07-13 10:14:08'),(154,101,12,NULL,'Banaskantha',1,'2026-07-13 08:53:07','2026-07-13 10:14:06'),(155,101,12,NULL,'Bharuch',1,'2026-07-13 08:53:10','2026-07-13 10:14:06'),(156,101,12,NULL,'Bhavnagar',1,'2026-07-13 08:53:19','2026-07-13 10:14:05'),(157,101,12,NULL,'Dahod',1,'2026-07-13 08:53:07','2026-07-13 10:14:04'),(158,101,12,NULL,'The Dangs',1,'2026-07-13 08:53:10','2026-07-13 10:14:02'),(159,101,12,NULL,'Gandhinagar',1,'2026-07-13 08:53:19','2026-07-13 10:13:59'),(160,101,12,NULL,'Jamnagar',1,'2026-07-13 08:53:07','2026-07-13 10:13:57'),(161,101,12,NULL,'Junagadh',1,'2026-07-13 08:53:10','2026-07-13 10:13:56'),(162,101,12,NULL,'Kutch',1,'2026-07-13 08:53:19','2026-07-13 10:13:55'),(163,101,12,NULL,'Kheda',1,'2026-07-13 08:53:07','2026-07-13 10:13:50'),(164,101,12,NULL,'Mehsana',1,'2026-07-13 08:53:10','2026-07-13 10:13:52'),(165,101,12,NULL,'Narmada',1,'2026-07-13 08:53:19','2026-07-13 10:13:48'),(166,101,12,NULL,'Navsari',1,'2026-07-13 08:53:07','2026-07-13 10:13:47'),(167,101,12,NULL,'Patan',1,'2026-07-13 08:53:10','2026-07-13 10:13:44'),(168,101,12,NULL,'Panchmahal',1,'2026-07-13 08:53:19','2026-07-13 10:13:43'),(169,101,12,NULL,'Porbandar',1,'2026-07-13 08:53:07','2026-07-13 10:13:42'),(170,101,12,NULL,'Rajkot',1,'2026-07-13 08:53:10','2026-07-13 10:13:41'),(171,101,12,NULL,'Sabarkantha',1,'2026-07-13 08:53:19','2026-07-13 10:13:40'),(172,101,12,NULL,'Surendranagar',1,'2026-07-13 08:53:07','2026-07-13 10:13:39'),(173,101,12,NULL,'Surat',1,'2026-07-13 08:53:10','2026-07-13 10:13:38'),(174,101,12,NULL,'Vadodara',1,'2026-07-13 08:53:19','2026-07-13 10:13:38'),(175,101,12,NULL,'Valsad',1,'2026-07-13 08:53:07','2026-07-13 10:13:37'),(176,101,13,NULL,'Ambala',1,'2026-07-13 08:53:10','2026-07-13 10:23:17'),(177,101,13,NULL,'Bhiwani',1,'2026-07-13 08:53:19','2026-07-13 10:23:53'),(178,101,13,NULL,'Faridabad',1,'2026-07-13 08:53:07','2026-07-13 10:23:51'),(179,101,13,NULL,'Fatehabad',1,'2026-07-13 08:53:10','2026-07-13 10:23:49'),(180,101,13,NULL,'Gurgaon',1,'2026-07-13 08:53:19','2026-07-13 10:23:46'),(181,101,13,NULL,'Hissar',1,'2026-07-13 08:53:07','2026-07-13 10:23:44'),(182,101,13,NULL,'Jhajjar',1,'2026-07-13 08:53:10','2026-07-13 10:23:42'),(183,101,13,NULL,'Jind',1,'2026-07-13 08:53:19','2026-07-13 10:23:39'),(184,101,13,NULL,'Karnal',1,'2026-07-13 08:53:10','2026-07-13 10:23:38'),(185,101,13,NULL,'Kaithal',1,'2026-07-13 08:53:19','2026-07-13 10:23:36'),(186,101,13,NULL,'Kurukshetra',1,'2026-07-13 08:53:07','2026-07-13 10:23:34'),(187,101,13,NULL,'Mahendragarh',1,'2026-07-13 08:53:10','2026-07-13 10:23:33'),(188,101,13,NULL,'Mewat',1,'2026-07-13 08:53:19','2026-07-13 10:23:30'),(189,101,13,NULL,'Panchkula',1,'2026-07-13 08:53:07','2026-07-13 10:23:29'),(190,101,13,NULL,'Panipat',1,'2026-07-13 08:53:10','2026-07-13 10:23:32'),(191,101,13,NULL,'Rewari',1,'2026-07-13 08:53:19','2026-07-13 10:23:27'),(192,101,13,NULL,'Rohtak',1,'2026-07-13 08:53:10','2026-07-13 10:23:26'),(193,101,13,NULL,'Sirsa',1,'2026-07-13 08:53:19','2026-07-13 10:23:25'),(194,101,13,NULL,'Sonepat',1,'2026-07-13 08:53:07','2026-07-13 10:23:24'),(195,101,13,NULL,'Yamuna Nagar',1,'2026-07-13 08:53:10','2026-07-13 10:23:24'),(196,101,13,NULL,'Palwal',1,'2026-07-13 08:53:19','2026-07-13 10:23:22'),(197,101,14,NULL,'Bilaspur',1,'2026-07-13 08:53:07','2026-07-13 10:24:51'),(198,101,14,NULL,'Chamba',1,'2026-07-13 08:53:10','2026-07-13 10:25:13'),(199,101,14,NULL,'Hamirpur',1,'2026-07-13 08:53:19','2026-07-13 10:25:16'),(200,101,14,NULL,'Kangra',1,'2026-07-13 08:53:10','2026-07-13 10:25:19'),(201,101,14,NULL,'Kinnaur',1,'2026-07-13 08:53:19','2026-07-13 10:25:30'),(202,101,14,NULL,'Kulu',1,'2026-07-13 08:53:07','2026-07-13 10:26:15'),(203,101,14,NULL,'Lahaul and Spiti',1,'2026-07-13 08:53:10','2026-07-13 10:26:34'),(204,101,14,NULL,'Mandi',1,'2026-07-13 08:53:19','2026-07-13 10:26:32'),(205,101,14,NULL,'Shimla',1,'2026-07-13 08:53:07','2026-07-13 10:26:31'),(206,101,14,NULL,'Sirmaur',1,'2026-07-13 08:53:10','2026-07-13 10:26:30'),(207,101,14,NULL,'Solan',1,'2026-07-13 08:53:19','2026-07-13 10:26:29'),(208,101,14,NULL,'Una',1,'2026-07-13 08:53:10','2026-07-13 10:26:27'),(209,101,15,NULL,'Anantnag',1,'2026-07-13 08:53:19','2026-07-13 10:27:04'),(210,101,15,NULL,'Badgam',1,'2026-07-13 08:53:07','2026-07-13 10:28:37'),(211,101,15,NULL,'Bandipore',1,'2026-07-13 08:53:10','2026-07-13 10:28:35'),(212,101,15,NULL,'Baramula',1,'2026-07-13 08:53:19','2026-07-13 10:28:34'),(213,101,15,NULL,'Doda',1,'2026-07-13 08:53:07','2026-07-13 10:28:33'),(214,101,15,NULL,'Jammu',1,'2026-07-13 08:53:10','2026-07-13 10:28:31'),(215,101,15,NULL,'Kargil',1,'2026-07-13 08:53:19','2026-07-13 10:28:30'),(216,101,15,NULL,'Kathua',1,'2026-07-13 08:53:10','2026-07-13 10:28:28'),(217,101,15,NULL,'Kupwara',1,'2026-07-13 08:53:19','2026-07-13 10:28:27'),(218,101,15,NULL,'Leh',1,'2026-07-13 08:53:07','2026-07-13 10:28:26'),(219,101,15,NULL,'Poonch',1,'2026-07-13 08:53:10','2026-07-13 10:28:25'),(220,101,15,NULL,'Pulwama',1,'2026-07-13 08:53:19','2026-07-13 10:28:24'),(221,101,15,NULL,'Rajauri',1,'2026-07-13 08:53:07','2026-07-13 10:28:22'),(222,101,15,NULL,'Srinagar',1,'2026-07-13 08:53:10','2026-07-13 10:28:21'),(223,101,15,NULL,'Samba',1,'2026-07-13 08:53:19','2026-07-13 10:28:20'),(224,101,15,NULL,'Udhampur',1,'2026-07-13 08:53:10','2026-07-13 10:28:19'),(225,101,16,NULL,'Bokaro',1,'2026-07-13 08:53:19','2026-07-13 10:29:17'),(226,101,16,NULL,'Chatra',1,'2026-07-13 08:53:07','2026-07-13 10:29:33'),(227,101,16,NULL,'Deoghar',1,'2026-07-13 08:53:10','2026-07-13 10:31:47'),(228,101,16,NULL,'Dhanbad',1,'2026-07-13 08:53:19','2026-07-13 10:31:45'),(229,101,16,NULL,'Dumka',1,'2026-07-13 08:53:07','2026-07-13 10:31:43'),(230,101,16,NULL,'Purba Singhbhum',1,'2026-07-13 08:53:10','2026-07-13 10:31:42'),(231,101,16,NULL,'Garhwa',1,'2026-07-13 08:53:19','2026-07-13 10:31:40'),(232,101,16,NULL,'Giridih',1,'2026-07-13 08:53:10','2026-07-13 10:31:37'),(233,101,16,NULL,'Godda',1,'2026-07-13 08:53:19','2026-07-13 10:31:35'),(234,101,16,NULL,'Gumla',1,'2026-07-13 08:53:07','2026-07-13 10:31:33'),(235,101,16,NULL,'Hazaribagh',1,'2026-07-13 08:53:10','2026-07-13 10:31:31'),(236,101,16,NULL,'Koderma',1,'2026-07-13 08:53:19','2026-07-13 10:31:30'),(237,101,16,NULL,'Lohardaga',1,'2026-07-13 08:53:07','2026-07-13 10:31:29'),(238,101,16,NULL,'Pakur',1,'2026-07-13 08:53:10','2026-07-13 10:31:28'),(239,101,16,NULL,'Palamu',1,'2026-07-13 08:53:19','2026-07-13 10:31:26'),(240,101,16,NULL,'Ranchi',1,'2026-07-13 08:53:10','2026-07-13 10:31:25'),(241,101,16,NULL,'Sahibganj',1,'2026-07-13 08:53:19','2026-07-13 10:31:24'),(242,101,16,NULL,'Seraikela and Kharsawan',1,'2026-07-13 08:53:07','2026-07-13 10:31:23'),(243,101,16,NULL,'Pashchim Singhbhum',1,'2026-07-13 08:53:10','2026-07-13 10:31:22'),(244,101,16,NULL,'Ramgarh',1,'2026-07-13 08:53:19','2026-07-13 10:31:21'),(245,101,17,NULL,'Bidar',1,'2026-07-13 08:53:07','2026-07-13 10:38:38'),(246,101,17,NULL,'Belgaum',1,'2026-07-13 08:53:10','2026-07-13 10:39:22'),(247,101,17,NULL,'Bijapur',1,'2026-07-13 08:53:19','2026-07-13 10:39:25'),(248,101,17,NULL,'Bagalkot',1,'2026-07-13 08:53:10','2026-07-13 10:39:27'),(249,101,17,NULL,'Bellary',1,'2026-07-13 08:53:19','2026-07-13 10:39:30'),(250,101,17,NULL,'Bangalore Rural District',1,'2026-07-13 08:53:07','2026-07-13 10:39:32'),(251,101,17,NULL,'Bangalore Urban District',1,'2026-07-13 08:53:10','2026-07-13 10:40:25'),(252,101,17,NULL,'Chamarajnagar',1,'2026-07-13 08:53:19','2026-07-13 10:43:11'),(253,101,17,NULL,'Chikmagalur',1,'2026-07-13 08:53:07','2026-07-13 10:43:09'),(254,101,17,NULL,'Chitradurga',1,'2026-07-13 08:53:10','2026-07-13 10:43:08'),(255,101,17,NULL,'Davanagere',1,'2026-07-13 08:53:19','2026-07-13 10:43:07'),(256,101,17,NULL,'Dharwad',1,'2026-07-13 08:53:10','2026-07-13 10:43:06'),(257,101,17,NULL,'Dakshina Kannada',1,'2026-07-13 08:53:19','2026-07-13 10:43:05'),(258,101,17,NULL,'Gadag',1,'2026-07-13 08:53:07','2026-07-13 10:43:03'),(259,101,17,NULL,'Gulbarga',1,'2026-07-13 08:53:10','2026-07-13 10:43:02'),(260,101,17,NULL,'Hassan',1,'2026-07-13 08:53:19','2026-07-13 10:42:55'),(261,101,17,NULL,'Haveri District',1,'2026-07-13 08:53:07','2026-07-13 10:42:53'),(262,101,17,NULL,'Kodagu',1,'2026-07-13 08:53:10','2026-07-13 10:42:52'),(263,101,17,NULL,'Kolar',1,'2026-07-13 08:53:19','2026-07-13 10:42:50'),(264,101,17,NULL,'Koppal',1,'2026-07-13 08:53:10','2026-07-13 10:42:49'),(265,101,17,NULL,'Mandya',1,'2026-07-13 08:53:19','2026-07-13 10:42:48'),(266,101,17,NULL,'Mysore',1,'2026-07-13 08:53:07','2026-07-13 10:42:47'),(267,101,17,NULL,'Raichur',1,'2026-07-13 08:53:10','2026-07-13 10:42:45'),(268,101,17,NULL,'Shimoga',1,'2026-07-13 08:53:19','2026-07-13 10:42:44'),(269,101,17,NULL,'Tumkur',1,'2026-07-13 08:53:07','2026-07-13 10:42:43'),(270,101,17,NULL,'Udupi',1,'2026-07-13 08:53:10','2026-07-13 10:42:42'),(271,101,17,NULL,'Uttara Kannada',1,'2026-07-13 08:53:19','2026-07-13 10:42:39'),(272,101,17,NULL,'Ramanagara',1,'2026-07-13 08:53:10','2026-07-13 10:42:38'),(273,101,17,NULL,'Chikballapur',1,'2026-07-13 08:53:19','2026-07-13 10:42:37'),(274,101,17,NULL,'Yadagiri',1,'2026-07-13 08:53:07','2026-07-13 10:42:36'),(275,101,19,NULL,'Alappuzha',1,'2026-07-13 08:53:10','2026-07-13 10:44:33'),(276,101,19,NULL,'Ernakulam',1,'2026-07-13 08:53:19','2026-07-13 10:45:05'),(277,101,19,NULL,'Idukki',1,'2026-07-13 08:53:07','2026-07-13 10:47:10'),(278,101,19,NULL,'Kollam',1,'2026-07-13 08:53:10','2026-07-13 10:47:09'),(279,101,19,NULL,'Kannur',1,'2026-07-13 08:53:19','2026-07-13 10:47:08'),(280,101,19,NULL,'Kasaragod',1,'2026-07-13 08:53:10','2026-07-13 10:47:06'),(281,101,19,NULL,'Kottayam',1,'2026-07-13 08:53:19','2026-07-13 10:47:05'),(282,101,19,NULL,'Kozhikode',1,'2026-07-13 08:53:07','2026-07-13 10:47:04'),(283,101,19,NULL,'Malappuram',1,'2026-07-13 08:53:10','2026-07-13 10:47:02'),(284,101,19,NULL,'Palakkad',1,'2026-07-13 08:53:19','2026-07-13 10:47:01'),(285,101,19,NULL,'Pathanamthitta',1,'2026-07-13 08:53:07','2026-07-13 10:47:00'),(286,101,19,NULL,'Thrissur',1,'2026-07-13 08:53:10','2026-07-13 10:46:59'),(287,101,19,NULL,'Thiruvananthapuram',1,'2026-07-13 08:53:19','2026-07-13 10:46:57'),(288,101,19,NULL,'Wayanad',1,'2026-07-13 08:53:10','2026-07-13 10:46:56'),(289,101,20,NULL,'Kavaratti',1,'2026-07-13 08:53:19','2026-07-13 10:51:31'),(290,101,20,NULL,'Agatti',1,'2026-07-13 08:53:07','2026-07-13 10:51:35'),(291,101,20,NULL,'Minicoy',1,'2026-07-13 08:53:10','2026-07-13 10:51:51'),(292,101,20,NULL,'Andrott',1,'2026-07-13 08:53:19','2026-07-13 10:51:50'),(293,101,20,NULL,'Kadmat',1,'2026-07-13 08:53:07','2026-07-13 10:51:47'),(294,101,20,NULL,'Amini',1,'2026-07-13 08:53:10','2026-07-13 10:51:46'),(295,101,20,NULL,'Kalpeni',1,'2026-07-13 08:53:19','2026-07-13 10:51:45'),(296,101,20,NULL,'Kiltan',1,'2026-07-13 08:53:10','2026-07-13 10:51:44'),(297,101,20,NULL,'Chetlat',1,'2026-07-13 08:53:19','2026-07-13 10:51:43'),(298,101,20,NULL,'Bitra',1,'2026-07-13 08:53:07','2026-07-13 10:51:41'),(299,101,21,NULL,'Alirajpur',1,'2026-07-13 08:53:10','2026-07-13 10:52:41'),(300,101,21,NULL,'Anuppur',1,'2026-07-13 08:53:19','2026-07-13 10:52:49'),(301,101,21,NULL,'Ashok Nagar',1,'2026-07-13 08:53:07','2026-07-13 10:54:24'),(302,101,NULL,NULL,'Balaghat',1,'2026-07-13 08:53:10','2026-07-13 10:54:40'),(303,101,NULL,NULL,'Barwani',1,'2026-07-13 08:53:19','2026-07-13 10:54:49'),(304,101,NULL,NULL,'Betul',1,'2026-07-13 08:53:10','2026-07-13 10:54:57'),(305,101,NULL,NULL,'Bhind',1,'2026-07-13 08:53:19','2026-07-13 10:55:02'),(306,101,NULL,NULL,'Bhopal',1,'2026-07-13 08:53:07','2026-07-13 10:55:07'),(307,101,NULL,NULL,'Burhanpur',1,'2026-07-13 08:53:10','2026-07-13 10:55:12'),(308,101,NULL,NULL,'Chhatarpur',1,'2026-07-13 08:53:19','2026-07-13 10:55:17'),(309,101,NULL,NULL,'Chhindwara',1,'2026-07-13 08:53:07','2026-07-13 10:55:24'),(310,101,NULL,NULL,'Damoh',1,'2026-07-13 08:53:10','2026-07-13 10:55:29'),(311,101,NULL,NULL,'Datia',1,'2026-07-13 08:53:19','2026-07-13 10:55:33'),(312,101,NULL,NULL,'Dewas',1,'2026-07-13 08:53:07','2026-07-13 10:55:37'),(313,101,NULL,NULL,'Dhar',1,'2026-07-13 08:53:10','2026-07-13 10:55:41'),(314,101,NULL,NULL,'Dindori',1,'2026-07-13 08:53:19','2026-07-13 10:55:48'),(315,101,NULL,NULL,'Guna',1,'2026-07-13 08:53:10','2026-07-13 10:56:05'),(316,101,NULL,NULL,'Gwalior',1,'2026-07-13 08:53:19','2026-07-13 10:58:48'),(317,101,NULL,NULL,'Harda',1,'2026-07-13 08:53:07','2026-07-13 10:58:56'),(318,101,NULL,NULL,'Hoshangabad',1,'2026-07-13 08:53:10','2026-07-13 10:59:01'),(319,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(320,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(321,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(322,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(323,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(324,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(325,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(326,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(327,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(328,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(329,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(330,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(331,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(332,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(333,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(334,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(335,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(336,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(337,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(338,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(339,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(340,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(341,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(342,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(343,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(344,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(345,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(346,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(347,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(348,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(349,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(350,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(351,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(352,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(353,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(354,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(355,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(356,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(357,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(358,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(359,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(360,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(361,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(362,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(363,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(364,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(365,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(366,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(367,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(368,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(369,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(370,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(371,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(372,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(373,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(374,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(375,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(376,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(377,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(378,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(379,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(380,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(381,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(382,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(383,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(384,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(385,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(386,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(387,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(388,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(389,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(390,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(391,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(392,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(393,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(394,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(395,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(396,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(397,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(398,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(399,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(400,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(401,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(402,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(403,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(404,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(405,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(406,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(407,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(408,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(409,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(410,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(411,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(412,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(413,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(414,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(415,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(416,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(417,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(418,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(419,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(420,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(421,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(422,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(423,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(424,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(425,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(426,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(427,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(428,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(429,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(430,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(431,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(432,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(433,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(434,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(435,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(436,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(437,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(438,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(439,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(440,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(441,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(442,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(443,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(444,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(445,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19'),(446,101,NULL,NULL,NULL,1,'2026-07-13 08:53:07','2026-07-13 08:53:07'),(447,101,NULL,NULL,NULL,1,'2026-07-13 08:53:10','2026-07-13 08:53:10'),(448,101,NULL,NULL,NULL,1,'2026-07-13 08:53:19','2026-07-13 08:53:19');
/*!40000 ALTER TABLE `cities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_messages`
--

DROP TABLE IF EXISTS `client_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_messages` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `message` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_messages`
--

LOCK TABLES `client_messages` WRITE;
/*!40000 ALTER TABLE `client_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `client_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_project_issue_cr`
--

DROP TABLE IF EXISTS `client_project_issue_cr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_project_issue_cr` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) NOT NULL,
  `client_id` bigint(20) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `steps` text NOT NULL,
  `files` varchar(255) NOT NULL,
  `type` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 = issue, 2 = cr',
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_project_issue_cr`
--

LOCK TABLES `client_project_issue_cr` WRITE;
/*!40000 ALTER TABLE `client_project_issue_cr` DISABLE KEYS */;
/*!40000 ALTER TABLE `client_project_issue_cr` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_projects`
--

DROP TABLE IF EXISTS `client_projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_projects` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) NOT NULL,
  `client_id` bigint(20) NOT NULL,
  `created` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_projects`
--

LOCK TABLES `client_projects` WRITE;
/*!40000 ALTER TABLE `client_projects` DISABLE KEYS */;
/*!40000 ALTER TABLE `client_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_time_sheets`
--

DROP TABLE IF EXISTS `client_time_sheets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_time_sheets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `client_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `csv_file` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_time_sheets`
--

LOCK TABLES `client_time_sheets` WRITE;
/*!40000 ALTER TABLE `client_time_sheets` DISABLE KEYS */;
/*!40000 ALTER TABLE `client_time_sheets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `title` varchar(20) DEFAULT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `country_id` int(11) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `qrcode_name` varchar(255) DEFAULT NULL,
  `qrcode_password` varchar(255) DEFAULT NULL,
  `qrcode_password_date` date DEFAULT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,2,NULL,'Mr','ANDREW',NULL,'RAW',38,'andreww',NULL,NULL,NULL,NULL,NULL,NULL,'576c6484c2b0366110bec83c4f7f8113',1,'2026-05-13 02:11:38','2026-05-13 02:11:38'),(2,2,NULL,'Mr','A',NULL,'R',101,NULL,NULL,NULL,NULL,'4dd56336f04e0517f14092ee1549605e.svg','977907',NULL,'94a34da1009aac7d4eac5edfa8a99639',1,'2026-05-20 01:49:06','2026-05-20 01:49:06'),(3,2,NULL,'Mr','Randhir',NULL,'Jha',101,NULL,'randhir.zabingo@gmail.com',NULL,NULL,'a9d2a502d306210d0032d07a5c3928d4.svg','638383',NULL,'cdf899308ebf050dab749fb9ecf978b2',1,'2026-06-02 04:11:11','2026-06-02 04:11:11'),(4,2,NULL,'Mr','Randhir 1',NULL,'Jha',101,NULL,'randhir.zabingo1@gmail.com',NULL,NULL,'162ee417ef3f5418108be33cc3fcddae.png','772762',NULL,'d5e96bfc3d0eea6ddfb2299c7132644a',1,'2026-06-03 05:25:39','2026-06-03 05:25:39'),(5,2,NULL,'Mr','Randhir',NULL,'Jha',101,NULL,'randhir.zabingo2@gmail.com',NULL,NULL,'978124671d070538513e6ec847493558.png','602024',NULL,'93495c93843b5ef6d0f7bba055168b3f',1,'2026-06-03 23:28:22','2026-06-03 23:28:22'),(6,2,NULL,'Mr','Andrew',NULL,'R',38,'ANDREWR',NULL,NULL,'1780919941.png','a808b04faf10c14e53c34998c923296f.png','259625',NULL,'2bce45a7f64cb1654cc893af8d6b3074',1,'2026-06-08 06:29:01','2026-06-08 06:29:02');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `communication_types`
--

DROP TABLE IF EXISTS `communication_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `communication_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `communication_types`
--

LOCK TABLES `communication_types` WRITE;
/*!40000 ALTER TABLE `communication_types` DISABLE KEYS */;
INSERT INTO `communication_types` VALUES (1,2,'Test 1',1,'2026-08-31 00:40:14','2026-08-31 00:40:14'),(2,2,'Test 2',1,'2026-08-31 00:40:32','2026-08-31 00:40:44');
/*!40000 ALTER TABLE `communication_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `communications`
--

DROP TABLE IF EXISTS `communications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `communications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `communication_type_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `flag` varchar(50) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `communications`
--

LOCK TABLES `communications` WRITE;
/*!40000 ALTER TABLE `communications` DISABLE KEYS */;
INSERT INTO `communications` VALUES (2,2,NULL,1,'2024-08-08',1,'dfsd','Green',1,'2026-08-31 00:55:44','2026-08-31 01:03:34');
/*!40000 ALTER TABLE `communications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `alt_email` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `alt_country_id` int(11) DEFAULT NULL,
  `alt_contact` varchar(100) DEFAULT NULL,
  `person_title` varchar(255) DEFAULT NULL,
  `person_first_name` varchar(100) DEFAULT NULL,
  `person_middle_name` varchar(255) DEFAULT NULL,
  `person_last_name` varchar(255) DEFAULT NULL,
  `person_role` varchar(100) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp(),
  `valid_till` date DEFAULT NULL,
  `logo` varchar(150) NOT NULL,
  `p_country` int(11) DEFAULT NULL,
  `p_state` int(11) DEFAULT NULL,
  `p_city` varchar(100) DEFAULT NULL,
  `p_postal_address` varchar(255) DEFAULT NULL,
  `p_zip` varchar(50) DEFAULT NULL,
  `p_nearest_landmark` varchar(255) DEFAULT NULL,
  `same_as` tinyint(4) NOT NULL,
  `c_country` int(11) DEFAULT NULL,
  `c_state` int(11) DEFAULT NULL,
  `c_city` varchar(100) NOT NULL,
  `c_postal_address` varchar(255) NOT NULL,
  `c_zip` varchar(50) NOT NULL,
  `c_nearest_landmark` varchar(255) NOT NULL,
  `business_type_id` varchar(255) NOT NULL,
  `pan_card` varchar(50) NOT NULL,
  `pan_card_file` varchar(255) DEFAULT NULL,
  `gstin_no_file` varchar(255) DEFAULT NULL,
  `licence_no_file` varchar(255) DEFAULT NULL,
  `gstin_no` varchar(50) NOT NULL,
  `licence_no` varchar(50) NOT NULL,
  `date_of_incorporation` date DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `website` tinytext NOT NULL,
  `number_of_employees` int(11) DEFAULT NULL,
  `industry` varchar(255) DEFAULT NULL,
  `password` text NOT NULL,
  `admin_type` enum('SA','A') NOT NULL DEFAULT 'A' COMMENT 'SA for Super Admin, A for Admin',
  `verification_code` varchar(255) NOT NULL,
  `is_verified` tinyint(4) NOT NULL DEFAULT 0,
  `last_login_ip` varchar(150) NOT NULL,
  `last_login_time` varchar(255) NOT NULL,
  `hash_token` varchar(255) NOT NULL,
  `module_access` tinytext NOT NULL,
  `common_company_id` varchar(5) DEFAULT NULL,
  `is_update` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL COMMENT '1 for active, 0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
INSERT INTO `companies` VALUES (1,'ZABINGO SOFTWARES','partha@zabingo.com','yogesh@zabingo.com',101,'9239076869',NULL,NULL,'Mr','Partha',NULL,'Roy','4','2026-04-01 18:32:04','2036-12-31','',NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,'','','','','','',NULL,NULL,NULL,'','',NULL,NULL,NULL,NULL,'',NULL,NULL,'173f9260b1ccdd6644b19a529d3b2d04','A','9dac9ede7751558ad11ac7449122c0ab',0,'','','','',NULL,0,1,'2026-04-01 07:32:04','2026-05-13 06:10:07'),(2,'NEXT SOLUTIONS','nextsolutions@yopmail.com',NULL,101,'9239076869',NULL,NULL,'Mr','Partha',NULL,'Roy','4','2026-04-01 18:36:25','2035-12-31','',101,41,'1','A-25/8 Vip Park , Kolkata -700101','700101',NULL,1,NULL,NULL,'','','','','2','ATTPR56567','6a4eefd8cafb2_1783558104.PNG','69ce79c3426db_1775139267.png','6a2ba19a650c6_1781244314.png','HGGGGGGGGG','','2025-12-01',NULL,NULL,NULL,'',NULL,NULL,'ed52cf7eb971d9eaa4fc16080be400b4','A','aa7c4fc383b7b77df9ba36e45693be87',1,'','','','',NULL,1,1,'2026-04-01 07:36:25','2026-08-17 03:10:47'),(3,'Demo LTD','ana@yopmail.com',NULL,101,'9876543210',NULL,NULL,'Mr','ANa',NULL,'KAr',NULL,'2026-06-30 11:48:41','2026-09-30','',101,41,'1','Kolkata','700001',NULL,1,0,0,'','','','','1','','6a4360a2eb1a5_1782800546.jpg','6a4360a2ebb78_1782800546.jpg','6a4360a2ec134_1782800546.jpg','','','2026-06-01',NULL,NULL,NULL,'',NULL,NULL,'827ccb0eea8a706c4c34a16891f84e7b','A','',0,'','','','',NULL,0,1,'2026-06-30 00:48:41','2026-07-08 10:32:07'),(4,'Test R','randhir.zabingo@yopmail.com','randhir.zabingo@yopmail.com',101,'8240493405',NULL,NULL,'Mr','Test',NULL,'R','1','2026-07-06 11:12:46','2026-10-31','1783316688.png',101,41,'4','kolkata','700159',NULL,1,0,0,'','','','','2','1234567890','6a4b42e98c35a_1783317225.jpg','6a4b42e98cae0_1783317225.jpg',NULL,'111','','2026-07-06',NULL,NULL,NULL,'',NULL,NULL,'e10adc3949ba59abbe56e057f20f883e','A','',1,'','','','',NULL,1,1,'2026-07-06 00:12:46','2026-07-06 01:37:28'),(5,'Mind Riders Tech','mindriderstech@yopmail.com',NULL,101,'900000000000000',NULL,NULL,'Mr','Yogesh',NULL,'Patil','3','2026-07-08 18:10:47','2026-08-31','',NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,'','','','','','',NULL,NULL,NULL,'','',NULL,NULL,NULL,NULL,'',NULL,NULL,'ed52cf7eb971d9eaa4fc16080be400b4','A','',0,'','','','',NULL,0,1,'2026-07-08 07:10:47','2026-07-08 07:23:10'),(6,'Test R','randhir.zabingo12@yopmail.com','randhir.zabingo@gmail.com',101,'8240493405',NULL,NULL,'Mr','Randhir',NULL,'Jha',NULL,'2026-07-14 17:04:24','2026-07-31','',NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,'','','','','','',NULL,NULL,NULL,'','',NULL,NULL,NULL,NULL,'',NULL,NULL,'','A','71a8b8ee8a6bdf72e61fb8124d49bdbe',0,'','','','',NULL,0,1,'2026-07-14 06:04:24','2026-07-14 06:04:24'),(7,'MIND RIDERS TECHNLOGY','mindriderstech.partha@yopmail.com','mindriderstech.partha@yopmail.com',101,'9214565656',NULL,NULL,'Mr','Partha',NULL,'Roy','1','2026-07-14 17:07:25','2035-12-31','',101,41,'1','599','700101',NULL,1,NULL,NULL,'','','','','1','ATTPR','6a56369c9dd07_1784034972.PNG','6a56369c9e7bd_1784034972.jpg',NULL,'AATTPPPPSS','','2026-05-01',NULL,NULL,NULL,'',NULL,NULL,'173f9260b1ccdd6644b19a529d3b2d04','A','36750e181d9fc632b7f0169b683ab29d',0,'','','','',NULL,1,1,'2026-07-14 06:07:25','2026-08-03 02:17:42'),(8,'5g Softwares','5gsoftwares@yopmail.com',NULL,101,'9230000000',101,NULL,'Mr','Partha',NULL,'Roy','4','2026-08-09 15:00:34','2030-12-31','',101,41,'1','5666','700101',NULL,1,NULL,NULL,'','','','','1','',NULL,NULL,NULL,'','','2026-07-31',NULL,NULL,NULL,'',NULL,NULL,'ed52cf7eb971d9eaa4fc16080be400b4','A','',0,'','','','',NULL,0,1,'2026-08-09 04:00:34','2026-08-09 04:19:11'),(9,'NEXT SOLUTIONS NEW','nextsolutions_new@yopmail.com','partha@zabingo.com',101,'9239076869',101,NULL,'Mr','Partha',NULL,'Roy',NULL,'2026-09-09 11:28:25','2027-12-31','1788935394.jpeg',101,41,'1','A-28','700101',NULL,1,NULL,NULL,'','','','','2','xsb asdaddas','6aa0faa00326c_1788934816.jpeg','6aa0faa003907_1788934816.jpeg',NULL,'asdsadsadsad','','2022-12-24',NULL,NULL,NULL,'',NULL,NULL,'ed52cf7eb971d9eaa4fc16080be400b4','A','',1,'','','','',NULL,1,1,'2026-09-09 00:28:25','2026-09-09 01:02:27');
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_account_types`
--

DROP TABLE IF EXISTS `company_account_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_account_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_account_types`
--

LOCK TABLES `company_account_types` WRITE;
/*!40000 ALTER TABLE `company_account_types` DISABLE KEYS */;
INSERT INTO `company_account_types` VALUES (1,0,101,'Savings Account',NULL,1,'2026-04-01 07:15:57','2026-04-01 07:15:57'),(2,0,101,'Current Account',NULL,1,'2026-04-01 07:16:20','2026-04-01 07:16:20'),(3,0,101,'Salary Account',NULL,1,'2026-04-01 07:16:37','2026-04-01 07:16:37'),(4,0,101,'Joint Account',NULL,1,'2026-04-01 07:18:14','2026-04-01 07:18:14'),(5,0,101,'Minor Account',NULL,1,'2026-04-01 07:18:33','2026-04-01 07:18:33'),(6,0,101,'Digital Savings Account',NULL,1,'2026-04-01 07:19:01','2026-04-01 07:19:01'),(7,0,101,'Zero Balance Account',NULL,0,'2026-04-01 07:19:20','2026-08-04 20:11:48');
/*!40000 ALTER TABLE `company_account_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_activities`
--

DROP TABLE IF EXISTS `company_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `sub_type_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_activities`
--

LOCK TABLES `company_activities` WRITE;
/*!40000 ALTER TABLE `company_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `company_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_banks`
--

DROP TABLE IF EXISTS `company_banks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_banks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_banks`
--

LOCK TABLES `company_banks` WRITE;
/*!40000 ALTER TABLE `company_banks` DISABLE KEYS */;
INSERT INTO `company_banks` VALUES (1,NULL,101,'State Bank of India','State Bank of India - largest PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(2,NULL,101,'HDFC Bank','HDFC Bank - leading private bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(3,NULL,101,'ICICI Bank','ICICI Bank - major private sector bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(4,NULL,101,'Punjab National Bank','Punjab National Bank - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(5,NULL,101,'Bank of Baroda','Bank of Baroda - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(6,NULL,101,'Canara Bank','Canara Bank - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(7,NULL,101,'Union Bank of India','Union Bank - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(8,NULL,101,'Axis Bank','Axis Bank - private sector bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(9,NULL,101,'Kotak Mahindra Bank','Kotak Bank - private bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(10,NULL,101,'IndusInd Bank','IndusInd Bank - private bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(11,NULL,101,'Bank of India','Bank of India - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(12,NULL,101,'Indian Bank','Indian Bank - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(13,NULL,101,'Central Bank of India','Central Bank - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(14,NULL,101,'UCO Bank','UCO Bank - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(15,NULL,101,'Bank of Maharashtra','Bank of Maharashtra - PSU bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(16,NULL,101,'IDBI Bank','IDBI Bank - mixed ownership bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(17,NULL,101,'Yes Bank','Yes Bank - private sector bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(18,NULL,101,'Federal Bank','Federal Bank - private bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(19,NULL,101,'South Indian Bank','South Indian Bank - private bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(20,NULL,101,'RBL Bank','RBL Bank - private bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(21,NULL,101,'Bandhan Bank','Bandhan Bank - retail focused bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(22,NULL,101,'IDFC First Bank','IDFC First Bank - private bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(23,NULL,101,'AU Small Finance Bank','AU SFB - small finance bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(24,NULL,101,'Ujjivan Small Finance Bank','Ujjivan SFB - small finance bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(25,NULL,101,'Equitas Small Finance Bank','Equitas SFB - small finance bank',1,'2026-04-01 07:10:21','2026-04-01 07:10:21'),(26,NULL,108,'Test','Teee',1,'2026-12-03 01:01:58','2026-12-03 01:01:58');
/*!40000 ALTER TABLE `company_banks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_communications`
--

DROP TABLE IF EXISTS `company_communications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_communications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_type` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_readed` tinyint(1) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_communications`
--

LOCK TABLES `company_communications` WRITE;
/*!40000 ALTER TABLE `company_communications` DISABLE KEYS */;
INSERT INTO `company_communications` VALUES (1,2,'superadmin','Please send the Updated GSTIN NO',1,1,'2026-04-02 08:42:34','2026-08-04 20:21:13'),(2,2,'superadmin','Please send the Updated GSTIN NO',1,1,'2026-04-02 08:42:49','2026-08-04 20:21:13'),(3,2,'company','Updated',1,1,'2026-04-02 08:44:37','2026-04-07 00:21:19'),(4,2,'company',NULL,1,1,'2026-04-02 08:44:40','2026-04-07 00:21:19'),(5,2,'superadmin','hi',1,1,'2026-04-06 07:17:24','2026-08-04 20:21:13'),(6,2,'superadmin',NULL,1,1,'2026-04-06 07:17:30','2026-08-04 20:21:13'),(7,2,'superadmin',NULL,1,1,'2026-04-06 07:17:43','2026-08-04 20:21:13'),(8,2,'superadmin',NULL,1,1,'2026-04-06 07:18:24','2026-08-04 20:21:13'),(9,2,'superadmin',NULL,1,1,'2026-04-06 07:18:47','2026-08-04 20:21:13'),(10,2,'superadmin',NULL,1,1,'2026-04-06 07:18:50','2026-08-04 20:21:13'),(11,2,'superadmin',NULL,1,1,'2026-04-06 07:18:51','2026-08-04 20:21:13'),(12,2,'superadmin',NULL,1,1,'2026-04-06 07:18:51','2026-08-04 20:21:13'),(13,2,'superadmin',NULL,1,1,'2026-04-06 07:18:51','2026-08-04 20:21:13'),(14,2,'superadmin',NULL,1,1,'2026-04-06 07:18:51','2026-08-04 20:21:13'),(15,2,'superadmin',NULL,1,1,'2026-04-06 07:18:51','2026-08-04 20:21:13'),(16,2,'superadmin',NULL,1,1,'2026-04-06 07:18:51','2026-08-04 20:21:13'),(17,2,'superadmin',NULL,1,1,'2026-04-06 07:19:13','2026-08-04 20:21:13'),(18,2,'superadmin','hi',1,1,'2026-04-07 00:21:19','2026-08-04 20:21:13'),(19,4,'superadmin','Hi',1,1,'2026-07-06 01:36:34','2026-07-06 01:37:49'),(20,4,'company','ok',1,1,'2026-07-06 01:36:59','2026-07-06 01:37:19');
/*!40000 ALTER TABLE `company_communications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_email_footers`
--

DROP TABLE IF EXISTS `company_email_footers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_email_footers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `footer_header` varchar(255) DEFAULT NULL,
  `footer_body` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_email_footers`
--

LOCK TABLES `company_email_footers` WRITE;
/*!40000 ALTER TABLE `company_email_footers` DISABLE KEYS */;
INSERT INTO `company_email_footers` VALUES (1,1,'1767939270.png','hello@zabingo.com','033 4006 8289','A-25/8, VIP Park,Kolkata, West Bengal 700101','FACEBOOK','LINKEDIN','TWITTER','https://www.facebook.com/','https://in.linkedin.com/','https://twitter.com/login','Thanks &  Regards,','PMZ Teams',1,'2026-01-09 05:45:55','2026-04-16 09:09:22');
/*!40000 ALTER TABLE `company_email_footers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_holding_types`
--

DROP TABLE IF EXISTS `company_holding_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_holding_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_holding_types`
--

LOCK TABLES `company_holding_types` WRITE;
/*!40000 ALTER TABLE `company_holding_types` DISABLE KEYS */;
INSERT INTO `company_holding_types` VALUES (1,0,101,'Individual','Single-person account',1,'2026-04-01 07:14:18','2026-04-01 07:14:18'),(2,0,101,'Joint','Account held by two or more individuals',1,'2026-04-01 07:14:55','2026-04-01 07:14:55'),(3,0,101,'Either or Survivor','Joint account with survivor operation',1,'2026-04-01 07:15:58','2026-04-01 07:15:58'),(4,0,101,'Anyone or Survivor','Any holder can operate, survivor gets rights',1,'2026-04-01 07:16:28','2026-04-01 07:16:28'),(5,0,101,'Former or Survivor','Primary holder operates, survivor after death',1,'2026-04-01 07:16:58','2026-04-01 07:16:58'),(6,0,101,'Minor','Account in name of minor',1,'2026-04-01 07:17:18','2026-04-01 07:17:18'),(7,0,101,'Minor with Guardian','Minor account operated by guardian',1,'2026-04-01 07:17:41','2026-04-01 07:17:41'),(8,0,101,'Hindu Undivided Family (HUF)','Account under HUF structure',1,'2026-04-01 07:18:06','2026-04-01 07:18:06'),(9,0,101,'Sole Proprietorship','Business owned by one individual',1,'2026-04-01 07:18:28','2026-04-01 07:18:28'),(10,0,101,'Partnership Firm','Account for partnership business',1,'2026-04-01 07:18:50','2026-04-01 07:18:50'),(11,0,101,'Limited Liability Partnership','LLP business account',1,'2026-04-01 07:19:17','2026-04-01 07:19:17'),(12,0,101,'Private Limited Company','Pvt Ltd company account',1,'2026-04-01 07:19:42','2026-04-01 07:19:42'),(13,0,101,'Public Limited Company','Public company account',1,'2026-04-01 07:21:56','2026-04-01 07:21:56'),(14,0,101,'Trust','Account operated by trustees',1,'2026-04-01 07:22:18','2026-04-01 07:22:18'),(15,0,101,'Society','Registered society account',1,'2026-04-01 07:22:40','2026-04-01 07:22:40'),(16,0,101,'Association of Persons (AOP)','Group of individuals account',1,'2026-04-01 07:23:03','2026-04-01 07:23:03'),(17,0,101,'Body of Individuals (BOI)','Collective individuals account',1,'2026-04-01 07:23:32','2026-04-01 07:23:32'),(18,0,101,'Government','Government department account',1,'2026-04-01 07:23:56','2026-04-01 07:23:56'),(19,0,101,'Non-Resident Individual (NRI)','Account for NRI individuals',1,'2026-04-01 07:24:18','2026-04-01 07:24:18'),(20,0,101,'Foreign Company','Account for foreign entity',1,'2026-04-01 07:24:40','2026-04-01 07:24:40'),(21,0,101,'NGO / Non-Profit','Non-profit organization account',1,'2026-04-01 07:25:02','2026-04-01 07:25:02'),(22,0,101,'Escrow Account','Third-party controlled account',1,'2026-04-01 07:25:57','2026-04-01 07:25:57'),(23,0,101,'Jointly (All must sign)','All holders required for operation',1,'2026-04-01 07:26:25','2026-04-01 07:26:25'),(24,0,101,'Power of Attorney','Operated by authorized person',1,'2026-04-01 07:26:47','2026-04-01 07:26:47');
/*!40000 ALTER TABLE `company_holding_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_roles`
--

DROP TABLE IF EXISTS `company_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_roles`
--

LOCK TABLES `company_roles` WRITE;
/*!40000 ALTER TABLE `company_roles` DISABLE KEYS */;
INSERT INTO `company_roles` VALUES (1,NULL,'Owner',NULL,1,'2026-04-01 07:29:19','2026-04-01 07:29:19'),(2,NULL,'Co-Owner',NULL,1,'2026-04-01 07:29:38','2026-04-01 07:29:38'),(3,NULL,'Proprietor',NULL,1,'2026-04-01 07:30:07','2026-04-01 07:30:07'),(4,NULL,'Partner',NULL,1,'2026-04-01 07:30:37','2026-04-01 07:30:37'),(5,NULL,'Managing Partner',NULL,1,'2026-04-01 07:30:52','2026-04-01 07:30:52'),(6,NULL,'Director',NULL,1,'2026-04-01 07:31:03','2026-04-01 07:31:03'),(7,NULL,'Managing Director (MD)',NULL,1,'2026-04-01 07:31:14','2026-04-01 07:31:14'),(8,NULL,'Whole-Time Director',NULL,1,'2026-04-01 07:31:25','2026-04-01 07:31:25'),(9,NULL,'CEO (Chief Executive Officer)',NULL,1,'2026-04-01 07:31:35','2026-04-01 07:31:35'),(10,NULL,'CFO (Chief Financial Officer)',NULL,1,'2026-04-01 07:31:47','2026-04-01 07:31:47'),(11,NULL,'COO (Chief Operating Officer)',NULL,1,'2026-04-01 07:31:58','2026-04-01 07:31:58'),(12,NULL,'CTO (Chief Technology Officer)',NULL,1,'2026-04-01 07:32:13','2026-04-01 07:32:13'),(13,NULL,'Company Secretary',NULL,1,'2026-04-01 07:32:23','2026-04-01 07:32:23'),(14,NULL,'Authorized Signatory',NULL,1,'2026-04-01 07:32:33','2026-04-01 07:32:33'),(15,NULL,'Authorized Representative',NULL,1,'2026-04-01 07:36:25','2026-04-01 07:36:25'),(16,NULL,'Power of Attorney Holder',NULL,1,'2026-04-01 07:36:35','2026-04-01 07:36:35'),(17,NULL,'Manager',NULL,1,'2026-04-01 07:44:24','2026-04-01 07:44:24'),(18,NULL,'General Manager',NULL,1,'2026-04-01 07:44:35','2026-04-01 07:44:35'),(19,NULL,'Operations Head',NULL,1,'2026-04-01 07:44:44','2026-04-01 07:44:44'),(20,NULL,'Finance Head',NULL,1,'2026-04-01 07:44:54','2026-04-01 07:44:54'),(21,NULL,'Accounts Manager',NULL,1,'2026-04-01 07:45:06','2026-04-01 07:45:06'),(22,NULL,'HR Manager',NULL,1,'2026-04-01 07:45:14','2026-04-01 07:45:14'),(23,NULL,'Compliance Officer',NULL,1,'2026-04-01 07:45:22','2026-04-01 07:45:22'),(24,NULL,'Legal Head',NULL,1,'2026-04-01 07:45:33','2026-04-01 07:45:33'),(25,NULL,'Admin Head',NULL,1,'2026-04-01 07:45:44','2026-04-01 07:45:44'),(26,NULL,'Sales Head',NULL,1,'2026-04-01 07:45:53','2026-04-01 07:45:53'),(27,NULL,'Purchase Manager',NULL,1,'2026-04-01 07:46:04','2026-04-01 07:46:04'),(28,NULL,'Relationship Manager',NULL,1,'2026-04-01 07:46:14','2026-04-01 07:46:14'),(29,NULL,'Branch Manager',NULL,1,'2026-04-01 07:46:22','2026-04-01 07:46:22'),(30,NULL,'Trustee',NULL,1,'2026-04-01 07:46:31','2026-04-01 07:46:31'),(31,NULL,'Settlor (Trust)',NULL,1,'2026-04-01 07:46:39','2026-04-01 07:46:39'),(32,NULL,'Beneficiary Contact',NULL,1,'2026-04-01 07:46:49','2026-04-01 07:46:49'),(33,NULL,'Secretary (Society/Trust)',NULL,1,'2026-04-01 07:46:58','2026-04-01 07:46:58'),(34,NULL,'Treasurer',NULL,1,'2026-04-01 07:47:08','2026-04-01 07:47:08'),(35,NULL,'President / Chairman',NULL,1,'2026-04-01 07:47:17','2026-04-01 07:47:17'),(36,NULL,'Vice Chairman / Vice President',NULL,1,'2026-04-01 07:47:26','2026-04-01 07:47:26'),(37,NULL,'Member Representative',NULL,1,'2026-04-01 07:47:34','2026-04-01 07:47:34');
/*!40000 ALTER TABLE `company_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_settings`
--

DROP TABLE IF EXISTS `company_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `financial_year_id` int(11) DEFAULT NULL,
  `is_sunday_off` tinyint(1) NOT NULL DEFAULT 0,
  `is_monday_off` tinyint(1) NOT NULL DEFAULT 0,
  `is_tuesday_off` tinyint(1) NOT NULL DEFAULT 0,
  `is_wednesday_off` tinyint(1) NOT NULL DEFAULT 0,
  `is_thursday_off` tinyint(1) NOT NULL DEFAULT 0,
  `is_friday_off` tinyint(1) NOT NULL DEFAULT 0,
  `is_saturday_off` tinyint(1) NOT NULL DEFAULT 0,
  `casual_leave` int(11) DEFAULT NULL,
  `sick_leave` int(11) DEFAULT NULL,
  `work_hour` int(11) DEFAULT NULL,
  `lunch_start_time` varchar(50) DEFAULT NULL,
  `lunch_end_time` varchar(50) DEFAULT NULL,
  `tea_start_time` varchar(50) DEFAULT NULL,
  `tea_end_time` varchar(50) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_settings`
--

LOCK TABLES `company_settings` WRITE;
/*!40000 ALTER TABLE `company_settings` DISABLE KEYS */;
INSERT INTO `company_settings` VALUES (1,2,NULL,1,0,0,0,0,0,1,10,10,10,NULL,NULL,NULL,NULL,1,'2026-04-08 00:30:48','2026-04-08 01:25:05'),(2,9,NULL,0,1,1,1,1,1,0,10,10,10,NULL,NULL,NULL,NULL,1,'2026-09-09 01:06:13','2026-09-09 01:06:13');
/*!40000 ALTER TABLE `company_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_social_media_platforms`
--

DROP TABLE IF EXISTS `company_social_media_platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_social_media_platforms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `social_media_platform_id` varchar(20) DEFAULT NULL,
  `platform_name` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_social_media_platforms`
--

LOCK TABLES `company_social_media_platforms` WRITE;
/*!40000 ALTER TABLE `company_social_media_platforms` DISABLE KEYS */;
INSERT INTO `company_social_media_platforms` VALUES (1,8,NULL,NULL,NULL,1,'2026-08-09 04:19:11','2026-08-09 04:19:11'),(6,9,'2',NULL,'https://facebook.com',1,'2026-09-09 01:02:23','2026-09-09 01:02:23'),(7,9,'4',NULL,'https://x.com',1,'2026-09-09 01:02:23','2026-09-09 01:02:23');
/*!40000 ALTER TABLE `company_social_media_platforms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_temp`
--

DROP TABLE IF EXISTS `company_temp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_temp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `logo` varchar(150) NOT NULL,
  `p_postal_address` varchar(255) DEFAULT NULL,
  `p_city` varchar(100) DEFAULT NULL,
  `p_zip` varchar(50) DEFAULT NULL,
  `p_nearest_landmark` varchar(255) DEFAULT NULL,
  `c_postal_address` varchar(255) DEFAULT NULL,
  `c_city` varchar(100) DEFAULT NULL,
  `c_zip` varchar(50) DEFAULT NULL,
  `c_nearest_landmark` varchar(255) DEFAULT NULL,
  `business_type_id` int(11) DEFAULT NULL,
  `pan_card` varchar(50) DEFAULT NULL,
  `gstin_no` varchar(50) DEFAULT NULL,
  `licence_no` varchar(50) DEFAULT NULL,
  `date_of_incorporation` date DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `website` tinytext NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '1 for active, 0 for inactive',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_temp`
--

LOCK TABLES `company_temp` WRITE;
/*!40000 ALTER TABLE `company_temp` DISABLE KEYS */;
/*!40000 ALTER TABLE `company_temp` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_visitors`
--

DROP TABLE IF EXISTS `company_visitors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_visitors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `title` varchar(50) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `company_mobile` varchar(20) NOT NULL,
  `company_email` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `visit_date` date DEFAULT NULL,
  `check_in` varchar(20) DEFAULT NULL,
  `check_out` varchar(20) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `vehicle_number` varchar(50) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_visitors`
--

LOCK TABLES `company_visitors` WRITE;
/*!40000 ALTER TABLE `company_visitors` DISABLE KEYS */;
INSERT INTO `company_visitors` VALUES (1,2,'Mr','Randhir',NULL,'Jha','08240493405','randhir.zabingo@gmail.com','RR','kolkata',NULL,'2026-08-26','10:38','11:38','Test',NULL,1,'2026-08-30 23:38:39','2026-08-30 23:38:39');
/*!40000 ALTER TABLE `company_visitors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `countries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sortname` varchar(3) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phonecode` int(11) NOT NULL,
  `currency_code` varchar(10) DEFAULT NULL,
  `currency_name` varchar(100) DEFAULT NULL,
  `currency_symbol` varchar(10) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=247 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `countries`
--

LOCK TABLES `countries` WRITE;
/*!40000 ALTER TABLE `countries` DISABLE KEYS */;
INSERT INTO `countries` VALUES (1,'AF','Afghanistan',93,'AFN','Afghan Afghani','AFN',1,'2025-06-28 09:40:01','2026-07-08 07:22:21'),(2,'AL','Albania',355,'ALL','Albanian Lek','ALL',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(3,'DZ','Algeria',213,'DZD','Algerian Dinar','DZD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(4,'AS','American Samoa',1684,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(5,'AD','Andorra',376,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(6,'AO','Angola',244,'AOA','Angolan Kwanza','AOA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(7,'AI','Anguilla',1264,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(8,'AQ','Antarctica',0,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(9,'AG','Antigua And Barbuda',1268,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(10,'AR','Argentina',54,'ARS','Argentine Peso','ARS',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(11,'AM','Armenia',374,'AMD','Armenian Dram','AMD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(12,'AW','Aruba',297,'AWG','Aruban Florin','AWG',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(13,'AU','Australia',61,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(14,'AT','Austria',43,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(15,'AZ','Azerbaijan',994,'AZN','Azerbaijani Manat','AZN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(16,'BS','Bahamas The',1242,'BSD','Bahamian Dollar','BSD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(17,'BH','Bahrain',973,'BHD','Bahraini Dinar','BHD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(18,'BD','Bangladesh',880,'BDT','Bangladeshi Taka','BDT',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(19,'BB','Barbados',1246,'BBD','Barbadian Dollar','BBD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(20,'BY','Belarus',375,'BYN','Belarusian Ruble','BYN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(21,'BE','Belgium',32,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(22,'BZ','Belize',501,'BZD','Belize Dollar','BZD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(23,'BJ','Benin',229,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(24,'BM','Bermuda',1441,'BMD','Bermudan Dollar','BMD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(25,'BT','Bhutan',975,'INR','Indian Rupee','₹',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(26,'BO','Bolivia',591,'BOB','Bolivian Boliviano','BOB',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(27,'BA','Bosnia and Herzegovina',387,'BAM','Bosnia-Herzegovina Convertible Mark','BAM',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(28,'BW','Botswana',267,'BWP','Botswanan Pula','BWP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(29,'BV','Bouvet Island',0,'NOK','Norwegian Krone','NOK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(30,'BR','Brazil',55,'BRL','Brazilian Real','R$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(31,'IO','British Indian Ocean Territory',246,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(32,'BN','Brunei',673,'BND','Brunei Dollar','BND',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(33,'BG','Bulgaria',359,'BGN','Bulgarian Lev','BGN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(34,'BF','Burkina Faso',226,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(35,'BI','Burundi',257,'BIF','Burundian Franc','BIF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(36,'KH','Cambodia',855,'KHR','Cambodian Riel','KHR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(37,'CM','Cameroon',237,'XAF','Central African CFA Franc','FCFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(38,'CA','Canada',1,'CAD','Canadian Dollar','CA$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(39,'CV','Cape Verde',238,'CVE','Cape Verdean Escudo','CVE',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(40,'KY','Cayman Islands',1345,'KYD','Cayman Islands Dollar','KYD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(41,'CF','Central African Republic',236,'XAF','Central African CFA Franc','FCFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(42,'TD','Chad',235,'XAF','Central African CFA Franc','FCFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(43,'CL','Chile',56,'CLP','Chilean Peso','CLP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(44,'CN','China',86,'CNY','Chinese Yuan','CN¥',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(45,'CX','Christmas Island',61,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(46,'CC','Cocos (Keeling) Islands',672,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(47,'CO','Colombia',57,'COP','Colombian Peso','COP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(48,'KM','Comoros',269,'KMF','Comorian Franc','KMF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(49,'CG','Republic Of The Congo',242,'XAF','Central African CFA Franc','FCFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(50,'CD','Democratic Republic Of The Congo',242,'CDF','Congolese Franc','CDF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(51,'CK','Cook Islands',682,'NZD','New Zealand Dollar','NZ$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(52,'CR','Costa Rica',506,'CRC','Costa Rican Colón','CRC',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(53,'CI','Cote D\'Ivoire (Ivory Coast)',225,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(54,'HR','Croatia (Hrvatska)',385,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(55,'CU','Cuba',53,'CUP','Cuban Peso','CUP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(56,'CY','Cyprus',357,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(57,'CZ','Czech Republic',420,'CZK','Czech Koruna','CZK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(58,'DK','Denmark',45,'DKK','Danish Krone','DKK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(59,'DJ','Djibouti',253,'DJF','Djiboutian Franc','DJF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(60,'DM','Dominica',1767,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(61,'DO','Dominican Republic',1809,'DOP','Dominican Peso','DOP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(62,'TP','East Timor',670,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(63,'EC','Ecuador',593,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(64,'EG','Egypt',20,'EGP','Egyptian Pound','EGP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(65,'SV','El Salvador',503,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(66,'GQ','Equatorial Guinea',240,'XAF','Central African CFA Franc','FCFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(67,'ER','Eritrea',291,'ERN','Eritrean Nakfa','ERN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(68,'EE','Estonia',372,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(69,'ET','Ethiopia',251,'ETB','Ethiopian Birr','ETB',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(70,'XA','External Territories of Australia',61,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(71,'FK','Falkland Islands',500,'FKP','Falkland Islands Pound','FKP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(72,'FO','Faroe Islands',298,'DKK','Danish Krone','DKK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(73,'FJ','Fiji Islands',679,'FJD','Fijian Dollar','FJD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(74,'FI','Finland',358,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(75,'FR','France',33,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(76,'GF','French Guiana',594,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(77,'PF','French Polynesia',689,'XPF','CFP Franc','CFPF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(78,'TF','French Southern Territories',0,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(79,'GA','Gabon',241,'XAF','Central African CFA Franc','FCFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(80,'GM','Gambia The',220,'GMD','Gambian Dalasi','GMD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(81,'GE','Georgia',995,'GEL','Georgian Lari','GEL',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(82,'DE','Germany',49,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(83,'GH','Ghana',233,'GHS','Ghanaian Cedi','GHS',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(84,'GI','Gibraltar',350,'GIP','Gibraltar Pound','GIP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(85,'GR','Greece',30,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(86,'GL','Greenland',299,'DKK','Danish Krone','DKK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(87,'GD','Grenada',1473,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(88,'GP','Guadeloupe',590,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(89,'GU','Guam',1671,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(90,'GT','Guatemala',502,'GTQ','Guatemalan Quetzal','GTQ',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(91,'XU','Guernsey and Alderney',44,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(92,'GN','Guinea',224,'GNF','Guinean Franc','GNF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(93,'GW','Guinea-Bissau',245,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(94,'GY','Guyana',592,'GYD','Guyanaese Dollar','GYD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(95,'HT','Haiti',509,'HTG','Haitian Gourde','HTG',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(96,'HM','Heard and McDonald Islands',0,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(97,'HN','Honduras',504,'HNL','Honduran Lempira','HNL',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(98,'HK','Hong Kong S.A.R.',852,'HKD','Hong Kong Dollar','HK$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(99,'HU','Hungary',36,'HUF','Hungarian Forint','HUF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(100,'IS','Iceland',354,'ISK','Icelandic Króna','ISK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(101,'IN','India',91,'INR','Indian Rupee','₹',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(102,'ID','Indonesia',62,'IDR','Indonesian Rupiah','IDR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(103,'IR','Iran',98,'IRR','Iranian Rial','IRR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(104,'IQ','Iraq',964,'IQD','Iraqi Dinar','IQD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(105,'IE','Ireland',353,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(106,'IL','Israel',972,'ILS','Israeli New Shekel','₪',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(107,'IT','Italy',39,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(108,'JM','Jamaica',1876,'JMD','Jamaican Dollar','JMD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(109,'JP','Japan',81,'JPY','Japanese Yen','¥',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(110,'XJ','Jersey',44,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(111,'JO','Jordan',962,'JOD','Jordanian Dinar','JOD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(112,'KZ','Kazakhstan',7,'KZT','Kazakhstani Tenge','KZT',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(113,'KE','Kenya',254,'KES','Kenyan Shilling','KES',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(114,'KI','Kiribati',686,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(115,'KP','Korea North',850,'KPW','North Korean Won','KPW',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(116,'KR','Korea South',82,'KRW','South Korean Won','₩',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(117,'KW','Kuwait',965,'KWD','Kuwaiti Dinar','KWD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(118,'KG','Kyrgyzstan',996,'KGS','Kyrgystani Som','KGS',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(119,'LA','Laos',856,'LAK','Laotian Kip','LAK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(120,'LV','Latvia',371,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(121,'LB','Lebanon',961,'LBP','Lebanese Pound','LBP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(122,'LS','Lesotho',266,'ZAR','South African Rand','ZAR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(123,'LR','Liberia',231,'LRD','Liberian Dollar','LRD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(124,'LY','Libya',218,'LYD','Libyan Dinar','LYD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(125,'LI','Liechtenstein',423,'CHF','Swiss Franc','CHF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(126,'LT','Lithuania',370,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(127,'LU','Luxembourg',352,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(128,'MO','Macau S.A.R.',853,'MOP','Macanese Pataca','MOP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(129,'MK','Macedonia',389,'MKD','Macedonian Denar','MKD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(130,'MG','Madagascar',261,'MGA','Malagasy Ariary','MGA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(131,'MW','Malawi',265,'MWK','Malawian Kwacha','MWK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(132,'MY','Malaysia',60,'MYR','Malaysian Ringgit','MYR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(133,'MV','Maldives',960,'MVR','Maldivian Rufiyaa','MVR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(134,'ML','Mali',223,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(135,'MT','Malta',356,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(136,'XM','Man (Isle of)',44,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(137,'MH','Marshall Islands',692,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(138,'MQ','Martinique',596,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(139,'MR','Mauritania',222,'MRU','Mauritanian Ouguiya','MRU',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(140,'MU','Mauritius',230,'MUR','Mauritian Rupee','MUR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(141,'YT','Mayotte',269,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(142,'MX','Mexico',52,'MXN','Mexican Peso','MX$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(143,'FM','Micronesia',691,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(144,'MD','Moldova',373,'MDL','Moldovan Leu','MDL',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(145,'MC','Monaco',377,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(146,'MN','Mongolia',976,'MNT','Mongolian Tugrik','MNT',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(147,'MS','Montserrat',1664,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(148,'MA','Morocco',212,'MAD','Moroccan Dirham','MAD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(149,'MZ','Mozambique',258,'MZN','Mozambican Metical','MZN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(150,'MM','Myanmar',95,'MMK','Myanmar Kyat','MMK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(151,'NA','Namibia',264,'ZAR','South African Rand','ZAR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(152,'NR','Nauru',674,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(153,'NP','Nepal',977,'NPR','Nepalese Rupee','NPR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(154,'AN','Netherlands Antilles',599,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(155,'NL','Netherlands The',31,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(156,'NC','New Caledonia',687,'XPF','CFP Franc','CFPF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(157,'NZ','New Zealand',64,'NZD','New Zealand Dollar','NZ$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(158,'NI','Nicaragua',505,'NIO','Nicaraguan Córdoba','NIO',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(159,'NE','Niger',227,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(160,'NG','Nigeria',234,'NGN','Nigerian Naira','NGN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(161,'NU','Niue',683,'NZD','New Zealand Dollar','NZ$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(162,'NF','Norfolk Island',672,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(163,'MP','Northern Mariana Islands',1670,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(164,'NO','Norway',47,'NOK','Norwegian Krone','NOK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(165,'OM','Oman',968,'OMR','Omani Rial','OMR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(166,'PK','Pakistan',92,'PKR','Pakistani Rupee','PKR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(167,'PW','Palau',680,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(168,'PS','Palestinian Territory Occupied',970,'ILS','Israeli New Shekel','₪',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(169,'PA','Panama',507,'PAB','Panamanian Balboa','PAB',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(170,'PG','Papua new Guinea',675,'PGK','Papua New Guinean Kina','PGK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(171,'PY','Paraguay',595,'PYG','Paraguayan Guarani','PYG',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(172,'PE','Peru',51,'PEN','Peruvian Sol','PEN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(173,'PH','Philippines',63,'PHP','Philippine Peso','₱',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(174,'PN','Pitcairn Island',0,'NZD','New Zealand Dollar','NZ$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(175,'PL','Poland',48,'PLN','Polish Zloty','PLN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(176,'PT','Portugal',351,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(177,'PR','Puerto Rico',1787,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(178,'QA','Qatar',974,'QAR','Qatari Riyal','QAR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(179,'RE','Reunion',262,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(180,'RO','Romania',40,'RON','Romanian Leu','RON',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(181,'RU','Russia',70,'RUB','Russian Ruble','RUB',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(182,'RW','Rwanda',250,'RWF','Rwandan Franc','RWF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(183,'SH','Saint Helena',290,'SHP','St. Helena Pound','SHP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(184,'KN','Saint Kitts And Nevis',1869,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(185,'LC','Saint Lucia',1758,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(186,'PM','Saint Pierre and Miquelon',508,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(187,'VC','Saint Vincent And The Grenadines',1784,'XCD','East Caribbean Dollar','EC$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(188,'WS','Samoa',684,'WST','Samoan Tala','WST',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(189,'SM','San Marino',378,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(190,'ST','Sao Tome and Principe',239,'STN','São Tomé & Príncipe Dobra','STN',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(191,'SA','Saudi Arabia',966,'SAR','Saudi Riyal','SAR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(192,'SN','Senegal',221,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(193,'RS','Serbia',381,'RSD','Serbian Dinar','RSD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(194,'SC','Seychelles',248,'SCR','Seychellois Rupee','SCR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(195,'SL','Sierra Leone',232,'SLE','Sierra Leonean Leone','SLE',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(196,'SG','Singapore',65,'SGD','Singapore Dollar','SGD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(197,'SK','Slovakia',421,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(198,'SI','Slovenia',386,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(199,'XG','Smaller Territories of the UK',44,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(200,'SB','Solomon Islands',677,'SBD','Solomon Islands Dollar','SBD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(201,'SO','Somalia',252,'SOS','Somali Shilling','SOS',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(202,'ZA','South Africa',27,'ZAR','South African Rand','ZAR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(203,'GS','South Georgia',0,'GBP','British Pound','£',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(204,'SS','South Sudan',211,'SSP','South Sudanese Pound','SSP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(205,'ES','Spain',34,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(206,'LK','Sri Lanka',94,'LKR','Sri Lankan Rupee','LKR',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(207,'SD','Sudan',249,'SDG','Sudanese Pound','SDG',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(208,'SR','Suriname',597,'SRD','Surinamese Dollar','SRD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(209,'SJ','Svalbard And Jan Mayen Islands',47,'NOK','Norwegian Krone','NOK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(210,'SZ','Swaziland',268,'SZL','Swazi Lilangeni','SZL',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(211,'SE','Sweden',46,'SEK','Swedish Krona','SEK',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(212,'CH','Switzerland',41,'CHF','Swiss Franc','CHF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(213,'SY','Syria',963,'SYP','Syrian Pound','SYP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(214,'TW','Taiwan',886,'TWD','New Taiwan Dollar','NT$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(215,'TJ','Tajikistan',992,'TJS','Tajikistani Somoni','TJS',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(216,'TZ','Tanzania',255,'TZS','Tanzanian Shilling','TZS',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(217,'TH','Thailand',66,'THB','Thai Baht','THB',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(218,'TG','Togo',228,'XOF','West African CFA Franc','F CFA',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(219,'TK','Tokelau',690,'NZD','New Zealand Dollar','NZ$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(220,'TO','Tonga',676,'TOP','Tongan Paʻanga','TOP',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(221,'TT','Trinidad And Tobago',1868,'TTD','Trinidad & Tobago Dollar','TTD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(222,'TN','Tunisia',216,'TND','Tunisian Dinar','TND',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(223,'TR','Turkey',90,'TRY','Turkish Lira','TRY',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(224,'TM','Turkmenistan',7370,'TMT','Turkmenistani Manat','TMT',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(225,'TC','Turks And Caicos Islands',1649,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(226,'TV','Tuvalu',688,'AUD','Australian Dollar','A$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(227,'UG','Uganda',256,'UGX','Ugandan Shilling','UGX',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(228,'UA','Ukraine',380,'UAH','Ukrainian Hryvnia','UAH',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(229,'AE','United Arab Emirates',971,'AED','United Arab Emirates Dirham','AED',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(230,'GB','United Kingdom',44,'GBP','British Pound','£',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(231,'US','United States',1,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(232,'UM','United States Minor Outlying Islands',1,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(233,'UY','Uruguay',598,'UYU','Uruguayan Peso','UYU',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(234,'UZ','Uzbekistan',998,'UZS','Uzbekistani Som','UZS',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(235,'VU','Vanuatu',678,'VUV','Vanuatu Vatu','VUV',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(236,'VA','Vatican City State (Holy See)',39,'EUR','Euro','€',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(237,'VE','Venezuela',58,'VES','Venezuelan Bolívar','VES',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(238,'VN','Vietnam',84,'VND','Vietnamese Dong','₫',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(239,'VG','Virgin Islands (British)',1284,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(240,'VI','Virgin Islands (US)',1340,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(241,'WF','Wallis And Futuna Islands',681,'XPF','CFP Franc','CFPF',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(242,'EH','Western Sahara',212,'MAD','Moroccan Dirham','MAD',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(243,'YE','Yemen',967,'YER','Yemeni Rial','YER',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(244,'YU','Yugoslavia',38,NULL,NULL,NULL,1,'2025-06-28 09:40:01','2025-06-28 09:40:01'),(245,'ZM','Zambia',260,'ZMW','Zambian Kwacha','ZMW',1,'2025-06-28 09:40:01','2026-06-03 08:26:30'),(246,'ZW','Zimbabwe',263,'USD','US Dollar','$',1,'2025-06-28 09:40:01','2026-06-03 08:26:30');
/*!40000 ALTER TABLE `countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `databasebackups`
--

DROP TABLE IF EXISTS `databasebackups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `databasebackups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `databasebackups`
--

LOCK TABLES `databasebackups` WRITE;
/*!40000 ALTER TABLE `databasebackups` DISABLE KEYS */;
/*!40000 ALTER TABLE `databasebackups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_departments`
--

DROP TABLE IF EXISTS `delivery_departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `delivery_departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_departments`
--

LOCK TABLES `delivery_departments` WRITE;
/*!40000 ALTER TABLE `delivery_departments` DISABLE KEYS */;
/*!40000 ALTER TABLE `delivery_departments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `deployment_targets`
--

DROP TABLE IF EXISTS `deployment_targets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `deployment_targets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `deployment_targets`
--

LOCK TABLES `deployment_targets` WRITE;
/*!40000 ALTER TABLE `deployment_targets` DISABLE KEYS */;
INSERT INTO `deployment_targets` VALUES (1,2,'IOS',1,'2026-04-17 03:51:36','2026-04-17 03:51:36'),(2,2,'ANDROID',1,'2026-04-17 03:51:57','2026-04-17 03:51:57'),(3,2,'WEB',1,'2026-04-17 03:52:09','2026-04-17 03:52:09');
/*!40000 ALTER TABLE `deployment_targets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `divisions`
--

DROP TABLE IF EXISTS `divisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `divisions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branch_id` int(11) NOT NULL,
  `company_id` int(11) DEFAULT NULL,
  `name` tinytext NOT NULL,
  `email` varchar(150) NOT NULL,
  `alt_email` varchar(255) DEFAULT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `alt_contact` varchar(100) DEFAULT NULL,
  `person_name` varchar(100) DEFAULT NULL,
  `person_role` varchar(100) DEFAULT NULL,
  `created_date` datetime DEFAULT current_timestamp(),
  `valid_till` date DEFAULT NULL,
  `logo` varchar(150) NOT NULL,
  `p_postal_address` varchar(255) DEFAULT NULL,
  `p_city` varchar(100) DEFAULT NULL,
  `p_zip` varchar(50) DEFAULT NULL,
  `p_nearest_landmark` varchar(255) DEFAULT NULL,
  `pan_card` varchar(50) NOT NULL,
  `gstin_no` varchar(50) NOT NULL,
  `licence_no` varchar(50) NOT NULL,
  `date_of_incorporation` date DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `website` tinytext NOT NULL,
  `password` text NOT NULL,
  `admin_type` enum('SA','A') NOT NULL DEFAULT 'A' COMMENT 'SA for Super Admin, A for Admin',
  `verification_code` varchar(20) NOT NULL,
  `is_verified` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL COMMENT '1 for active, 0 for inactive',
  `last_login_ip` varchar(150) NOT NULL,
  `last_login_time` varchar(255) NOT NULL,
  `hash_token` varchar(255) NOT NULL,
  `module_access` tinytext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `divisions`
--

LOCK TABLES `divisions` WRITE;
/*!40000 ALTER TABLE `divisions` DISABLE KEYS */;
/*!40000 ALTER TABLE `divisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_contents`
--

DROP TABLE IF EXISTS `email_contents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_contents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `key_name` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_contents`
--

LOCK TABLES `email_contents` WRITE;
/*!40000 ALTER TABLE `email_contents` DISABLE KEYS */;
INSERT INTO `email_contents` VALUES (1,NULL,'project_user','Test 1','Test 1',1,'2026-01-09 05:45:55','2026-04-14 23:09:59'),(2,NULL,'project_role','Test 2','Test 2',1,'2026-01-09 05:45:55','2026-04-15 04:43:04'),(3,NULL,'project_deployment','Test 3','Test 3',1,'2026-01-09 05:45:55','2026-04-15 04:43:09'),(4,NULL,'project_note','Test 4','Test 4',1,'2026-01-09 05:45:55','2026-04-15 04:43:13'),(5,NULL,'project_modules','Test 5','Test 5',1,'2026-01-09 05:45:55','2026-04-15 04:43:17'),(6,NULL,'project_issue_created','Test 6','Test 6',1,'2026-01-09 05:45:55','2026-04-15 04:43:28'),(7,NULL,'project_issue_change_status','Test 7','Test 7',1,'2026-01-09 05:45:55','2026-04-15 04:43:42'),(8,NULL,'project_issue_completed','Test 8','Test 8',1,'2026-01-09 05:45:55','2026-04-15 04:44:04');
/*!40000 ALTER TABLE `email_contents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_footers`
--

DROP TABLE IF EXISTS `email_footers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_footers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `logo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `linkedin_link` varchar(255) DEFAULT NULL,
  `twitter_link` varchar(255) DEFAULT NULL,
  `footer_header` varchar(255) DEFAULT NULL,
  `footer_body` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_footers`
--

LOCK TABLES `email_footers` WRITE;
/*!40000 ALTER TABLE `email_footers` DISABLE KEYS */;
INSERT INTO `email_footers` VALUES (1,'1785893039.jpg','hello@syncoraonline.com',NULL,'A-25/8, VIP Park,Kolkata, West Bengal 700101',NULL,NULL,NULL,NULL,NULL,NULL,'Thanks &  Regards,','SYNCORA Team',1,'2026-01-09 05:45:55','2026-08-04 19:53:59');
/*!40000 ALTER TABLE `email_footers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_management`
--

DROP TABLE IF EXISTS `email_management`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_management` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  `email_key` varchar(50) DEFAULT NULL,
  `template` int(11) DEFAULT NULL,
  `email_signature` text DEFAULT NULL,
  `email_from` varchar(50) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_management`
--

LOCK TABLES `email_management` WRITE;
/*!40000 ALTER TABLE `email_management` DISABLE KEYS */;
INSERT INTO `email_management` VALUES (1,'Company Mail','company_mail',1,'<p>Thanks &amp; Regards,</p><p><b>Zabingo Team</b></p>','admin',1),(2,'Welcome to Zabingo','welcome_to_zabingo',4,'<p>Thanks &amp; Regards,</p><p><b>Zabingo Team</b></p>','admin@zabingo.com',1),(3,'Birthday Mail to Developers','birthday_mail_to_developers',5,'','raajaud@gmail.com',1);
/*!40000 ALTER TABLE `email_management` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_template`
--

DROP TABLE IF EXISTS `email_template`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_template` (
  `email_template_id` int(11) NOT NULL AUTO_INCREMENT,
  `email_template_name` varchar(50) DEFAULT NULL,
  `email_subject` text DEFAULT NULL,
  `email_body` text DEFAULT NULL,
  PRIMARY KEY (`email_template_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_template`
--

LOCK TABLES `email_template` WRITE;
/*!40000 ALTER TABLE `email_template` DISABLE KEYS */;
INSERT INTO `email_template` VALUES (1,'Company Verify Template','Welcome onboard','<p>Hi,</p>\n\n<p>Welcome %NAME% To Our Project Management System .<br />\nWe Are Really Privileged to Have you With Us .<br />\nPlease Verify your Email using the&nbsp;<a href=\"\'.$this-&gt;config-&gt;item(\'base_url\').\'company\">Link</a> and Experience the system .<br />\nThanks for being a part of our Growing Family .</p>\n\n<p>&nbsp;</p>\n\n\n<p>%SIGNATURE%</p>\n\n<p><strong>hello@zabingo.com | 033 4006 8289</strong></p>\n\n<p><strong>A-25/8, VIP Park,Kolkata, West Bengal 700101</strong></p>\n\n<p><a href=\"https://www.facebook.com/\">FACEBOOK</a> <a href=\"https://in.linkedin.com/\">LINKEDIN </a> <a href=\"https://twitter.com/login\">TWITTER</a></p>\n'),(4,'welcome mail','Welcome to Zabingo','<p>Hi&nbsp;%NAME%,</p>\n\n<p>Welcome to Zabingo!</p>\n\n<p>Have a nice day.</p>\n\n<p>Thanks &amp; Regards</p>\n\n<p>%SIGNATURE%</p>\n'),(5,'User Email Template','Happy Birthday','<p>Happy Birthday Dear&nbsp;%FIRST_NAME%</p>\r\n\r\n<p>Enjoy the Day!</p>\r\n');
/*!40000 ALTER TABLE `email_template` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estimation_feature_hours`
--

DROP TABLE IF EXISTS `estimation_feature_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `estimation_feature_hours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estimation_feature_id` int(11) NOT NULL,
  `estimation_type_id` int(11) NOT NULL,
  `hours` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estimation_feature_hours`
--

LOCK TABLES `estimation_feature_hours` WRITE;
/*!40000 ALTER TABLE `estimation_feature_hours` DISABLE KEYS */;
INSERT INTO `estimation_feature_hours` VALUES (1,1,1,1,1,'2026-05-02 05:08:19','2026-05-02 05:08:19'),(2,1,2,2,1,'2026-05-02 05:08:19','2026-05-02 05:08:19'),(3,2,1,11,1,'2026-05-02 05:11:13','2026-05-02 05:11:13'),(4,2,2,21,1,'2026-05-02 05:11:13','2026-05-02 05:11:13');
/*!40000 ALTER TABLE `estimation_feature_hours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estimation_features`
--

DROP TABLE IF EXISTS `estimation_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `estimation_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estimation_id` int(11) NOT NULL,
  `estimation_module_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estimation_features`
--

LOCK TABLES `estimation_features` WRITE;
/*!40000 ALTER TABLE `estimation_features` DISABLE KEYS */;
INSERT INTO `estimation_features` VALUES (1,3,1,'Test 1',1,'2026-05-02 05:08:19','2026-05-02 05:08:19'),(2,3,1,'Test 2',1,'2026-05-02 05:11:13','2026-05-02 05:11:13');
/*!40000 ALTER TABLE `estimation_features` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estimation_modules`
--

DROP TABLE IF EXISTS `estimation_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `estimation_modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estimation_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estimation_modules`
--

LOCK TABLES `estimation_modules` WRITE;
/*!40000 ALTER TABLE `estimation_modules` DISABLE KEYS */;
INSERT INTO `estimation_modules` VALUES (1,3,'Module 1','<p>test</p>',1,'2026-04-29 13:36:12','2026-05-02 05:07:48'),(2,3,'Module 2','<p>dasdas</p>',1,'2026-05-02 05:07:56','2026-05-02 05:07:56');
/*!40000 ALTER TABLE `estimation_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estimation_types`
--

DROP TABLE IF EXISTS `estimation_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `estimation_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estimation_types`
--

LOCK TABLES `estimation_types` WRITE;
/*!40000 ALTER TABLE `estimation_types` DISABLE KEYS */;
INSERT INTO `estimation_types` VALUES (1,5,'Estimation Type 1',NULL,1,'2026-04-24 04:24:57','2026-04-24 04:24:57'),(2,5,'Estimation Type 2',NULL,1,'2026-05-02 04:59:49','2026-05-02 04:59:49');
/*!40000 ALTER TABLE `estimation_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estimations`
--

DROP TABLE IF EXISTS `estimations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `estimations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `testing` int(11) DEFAULT NULL,
  `estimation_type` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estimations`
--

LOCK TABLES `estimations` WRITE;
/*!40000 ALTER TABLE `estimations` DISABLE KEYS */;
INSERT INTO `estimations` VALUES (1,5,'Estimation 1','',0,NULL,1,'2026-04-24 04:23:38','2026-04-24 04:23:38'),(2,5,'Estimation 2','Estimation 2',33,NULL,1,'2026-04-29 02:26:43','2026-04-29 02:27:59'),(3,5,'Estimation 3','Estimation 45',45,'1,2',1,'2026-04-29 02:58:01','2026-05-02 05:00:00');
/*!40000 ALTER TABLE `estimations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `description` text NOT NULL,
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Active | 0=Inactive',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=710 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (536,'Guru Nanak Jayanti','2021-11-19','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(537,'Ambedkar Jayanti','2022-04-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(538,'Janmashtami','2022-08-19','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(539,'Dussehra','2022-10-05','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(540,'Christmas','2022-12-25','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(541,'Lohri','2023-01-14','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(542,'Good Friday','2023-04-07','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(543,'Muharram/Ashura','2023-07-28','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(544,'Milad un-Nabi/Id-e-Milad','2023-09-27','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(545,'Diwali/Deepavali','2023-11-12','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(546,'Christmas','2023-12-25','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(547,'Lohri','2021-01-13','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(548,'Holi','2021-03-29','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(549,'Mahatma Gandhi Jayanti','2021-10-02','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(550,'Holi','2022-03-18','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(551,'Maha Shivaratri/Shivaratri','2023-02-18','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(552,'Mahavir Jayanti','2023-04-04','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(553,'Independence Day','2023-08-15','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(554,'First Day of Sharad Navratri','2023-10-15','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(555,'Dussehra','2023-10-24','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(556,'Maha Shivaratri/Shivaratri','2022-03-01','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(557,'Dolyatra','2022-03-18','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(558,'Dolyatra','2023-03-07','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(559,'Rama Navami','2023-03-30','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(560,'Rama Navami','2021-04-21','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(561,'Independence Day','2021-08-15','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(562,'Janmashtami','2021-08-30','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(563,'Guru Govind Singh Jayanti','2022-01-09','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(564,'Buddha Purnima/Vesak','2022-05-16','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(565,'Republic Day','2023-01-26','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(566,'Ambedkar Jayanti','2023-04-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(567,'Milad un-Nabi/Id-e-Milad','2021-10-19','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(568,'Republic Day','2022-01-26','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(569,'Diwali/Deepavali','2022-10-24','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(570,'Guru Nanak Jayanti','2022-11-08','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(571,'Mahatma Gandhi Jayanti','2023-10-02','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(572,'Muharram/Ashura','2021-08-20','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(573,'Dussehra','2021-10-15','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(574,'Diwali/Deepavali','2021-11-04','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(575,'Ramzan Id/Eid-ul-Fitar','2023-04-22','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(576,'Guru Govind Singh Jayanti','2021-01-20','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(577,'Dolyatra','2021-03-28','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(578,'Christmas','2021-12-25','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(579,'Milad un-Nabi/Id-e-Milad','2022-10-09','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(580,'Buddha Purnima/Vesak','2023-05-05','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(581,'Mahavir Jayanti','2021-04-25','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(582,'Lohri','2022-01-13','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(583,'Holi','2023-03-08','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(584,'Maha Shivaratri/Shivaratri','2021-03-11','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(585,'Ambedkar Jayanti','2021-04-14','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(586,'Mahavir Jayanti','2022-04-14','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(587,'Good Friday','2022-04-15','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(588,'Ramzan Id/Eid-ul-Fitar','2022-05-03','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(589,'Independence Day','2022-08-15','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(590,'First Day of Sharad Navratri','2022-09-26','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(591,'Republic Day','2021-01-26','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(592,'Good Friday','2021-04-02','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(593,'Ramzan Id/Eid-ul-Fitar','2021-05-14','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(594,'Buddha Purnima/Vesak','2021-05-26','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(595,'First Day of Sharad Navratri','2021-10-07','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(596,'Bakr Id/Eid ul-Adha','2022-07-10','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(597,'First Day of Durga Puja Festivities','2022-10-01','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(598,'Guru Govind Singh Jayanti','2022-12-29','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(599,'Bakr Id/Eid ul-Adha','2023-06-29','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(600,'First Day of Durga Puja Festivities','2023-10-20','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(601,'Guru Nanak Jayanti','2023-11-27','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(602,'First Day of Durga Puja Festivities','2021-10-11','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(603,'Mahatma Gandhi Jayanti','2022-10-02','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(604,'Bakr Id/Eid ul-Adha','2021-07-21','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(605,'Janmashtami','2023-09-07','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(606,'Vasant Panchami','2021-02-16','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(607,'Shivaji Jayanti','2021-02-19','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(608,'Holika Dahana','2021-03-28','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(609,'Janmashtami (Smarta)','2021-08-30','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(610,'Maha Saptami','2021-10-12','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(611,'Karaka Chaturthi (Karva Chauth)','2021-10-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(612,'New Year\'s Day','2022-01-01','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(613,'Shivaji Jayanti','2022-02-19','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(614,'Rath Yatra','2022-07-01','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(615,'Ganesh Chaturthi/Vinayaka Chaturthi','2022-08-31','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(616,'Maha Ashtami','2022-10-03','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(617,'Pongal','2023-01-15','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(618,'Vasant Panchami','2023-01-25','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(619,'Chaitra Sukhladi','2023-03-22','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(620,'Gudi Padwa','2023-03-22','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(621,'Christmas Eve','2023-12-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(622,'Mesadi','2021-04-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(623,'Rath Yatra','2021-07-12','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(624,'Naraka Chaturdasi','2021-11-04','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(625,'Chhat Puja (Pratihar Sashthi/Surya Sashthi)','2021-11-10','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(626,'Makar Sankranti','2022-01-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(627,'Hazarat Ali\'s Birthday','2022-02-15','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(628,'Rama Navami','2022-04-10','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(629,'Raksha Bandhan (Rakhi)','2022-08-11','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(630,'Naraka Chaturdasi','2022-10-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(631,'Govardhan Puja','2022-10-25','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(632,'Guru Tegh Bahadur\'s Martyrdom Day','2022-11-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(633,'Shivaji Jayanti','2023-02-19','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(634,'Holika Dahana','2023-03-07','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(635,'Karaka Chaturthi (Karva Chauth)','2023-11-01','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(636,'Maharishi Dayanand Saraswati Jayanti','2021-03-08','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(637,'Gudi Padwa','2021-04-13','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(638,'Chaitra Sukhladi','2021-04-13','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(639,'Ugadi','2021-04-13','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(640,'Vaisakhi','2021-04-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(641,'Jamat Ul-Vida','2021-05-07','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(642,'Maharishi Valmiki Jayanti','2021-10-20','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(643,'Vasant Panchami','2022-02-05','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(644,'Chaitra Sukhladi','2022-04-02','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(645,'Gudi Padwa','2022-04-02','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(646,'Easter Day','2022-04-17','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(647,'Onam','2022-09-08','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(648,'Bhai Duj','2022-10-26','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(649,'Chhat Puja (Pratihar Sashthi/Surya Sashthi)','2022-10-30','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(650,'Christmas Eve','2022-12-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(651,'Maharishi Dayanand Saraswati Jayanti','2023-02-15','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(652,'Easter Day','2023-04-09','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(653,'Jamat Ul-Vida','2023-04-21','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(654,'Ganesh Chaturthi/Vinayaka Chaturthi','2023-09-19','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(655,'Easter Day','2021-04-04','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(656,'Birthday of Ravindranath','2021-05-09','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(657,'Parsi New Year','2021-08-16','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(658,'Maha Navami','2021-10-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(659,'Govardhan Puja','2021-11-05','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(660,'Ugadi','2022-04-02','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(661,'Parsi New Year','2022-08-16','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(662,'Maha Navami','2022-10-04','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(663,'Rath Yatra','2023-06-20','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(664,'Onam','2023-08-29','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(665,'Janmashtami (Smarta)','2023-09-06','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(666,'Maha Saptami','2023-10-21','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(667,'Pongal','2021-01-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(668,'Hazarat Ali\'s Birthday','2021-02-26','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(669,'Bhai Duj','2021-11-06','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(670,'Vaisakhi','2022-04-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(671,'Mesadi / Vaisakhadi','2022-04-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(672,'Jamat Ul-Vida','2022-04-29','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(673,'Birthday of Ravindranath','2022-05-09','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(674,'Janmashtami (Smarta)','2022-08-18','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(675,'Vaisakhi','2023-04-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(676,'Parsi New Year','2023-08-16','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(677,'Maha Ashtami','2023-10-22','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(678,'Maha Navami','2023-10-23','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(679,'Maharishi Valmiki Jayanti','2023-10-28','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(680,'Chhat Puja (Pratihar Sashthi/Surya Sashthi)','2023-11-19','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(681,'Guru Tegh Bahadur\'s Martyrdom Day','2023-11-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(682,'Makar Sankranti','2021-01-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(683,'Bahag Bihu/Vaisakhadi','2021-04-15','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(684,'Maha Ashtami','2021-10-13','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(685,'Christmas Eve','2021-12-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(686,'Guru Ravidas Jayanti','2022-02-16','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(687,'Maharishi Valmiki Jayanti','2022-10-09','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(688,'Makar Sankranti','2023-01-15','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(689,'Guru Ravidas Jayanti','2023-02-05','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(690,'Ugadi','2023-03-22','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(691,'New Year\'s Day','2021-01-01','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(692,'Guru Ravidas Jayanti','2021-02-27','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(693,'Onam','2021-08-21','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(694,'Raksha Bandhan (Rakhi)','2021-08-22','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(695,'Ganesh Chaturthi/Vinayaka Chaturthi','2021-09-10','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(696,'Guru Tegh Bahadur\'s Martyrdom Day','2021-11-24','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(697,'Maharishi Dayanand Saraswati Jayanti','2022-02-26','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(699,'Maha Saptami','2022-10-02','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(700,'New Year\'s Day','2023-01-01','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(701,'Hazarat Ali\'s Birthday','2023-02-04','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(702,'Birthday of Ravindranath','2023-05-09','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(703,'Raksha Bandhan (Rakhi)','2023-08-30','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(704,'Bhai Duj','2023-11-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(705,'Pongal','2022-01-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(706,'Karaka Chaturthi (Karva Chauth)','2022-10-13','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(707,'Naraka Chaturdasi','2023-11-12','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(708,'Govardhan Puja','2023-11-14','Observance','0000-00-00 00:00:00','0000-00-00 00:00:00',1),(709,'Muharram/Ashura','2022-08-09','Public holiday','0000-00-00 00:00:00','0000-00-00 00:00:00',1);
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `experience`
--

DROP TABLE IF EXISTS `experience`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `experience` (
  `exp_id` int(11) NOT NULL AUTO_INCREMENT,
  `expr` varchar(128) NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '1 - for active , 0 - for inactive',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`exp_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `experience`
--

LOCK TABLES `experience` WRITE;
/*!40000 ALTER TABLE `experience` DISABLE KEYS */;
INSERT INTO `experience` VALUES (1,'5yrs',1,'2018-11-11 02:28:15'),(2,'1-5 yrs',1,'2018-11-11 02:28:40'),(3,'7 - 10yrs',1,'2018-11-11 02:29:38');
/*!40000 ALTER TABLE `experience` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `que` text NOT NULL,
  `ans` text NOT NULL,
  `company_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `financial_years`
--

DROP TABLE IF EXISTS `financial_years`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `financial_years` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `financial_years`
--

LOCK TABLES `financial_years` WRITE;
/*!40000 ALTER TABLE `financial_years` DISABLE KEYS */;
INSERT INTO `financial_years` VALUES (1,2,'2026-2027',NULL,'2026-04-01','2027-03-31',1,1,'2026-04-06 07:25:50','2026-09-03 05:08:50'),(2,9,'2026-2027',NULL,'2026-04-01','2027-03-31',1,1,'2026-09-09 01:04:15','2026-09-09 01:04:15');
/*!40000 ALTER TABLE `financial_years` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `goal_assigns`
--

DROP TABLE IF EXISTS `goal_assigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `goal_assigns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `goal_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goal_assigns`
--

LOCK TABLES `goal_assigns` WRITE;
/*!40000 ALTER TABLE `goal_assigns` DISABLE KEYS */;
/*!40000 ALTER TABLE `goal_assigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `goals`
--

DROP TABLE IF EXISTS `goals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `financial_year_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `goals`
--

LOCK TABLES `goals` WRITE;
/*!40000 ALTER TABLE `goals` DISABLE KEYS */;
INSERT INTO `goals` VALUES (1,2,1,'1st Goal',NULL,'2026-04-01','2026-04-30',0,1,'2026-04-06 07:27:54','2026-04-06 07:27:54'),(2,2,1,'2nd Goal',NULL,'2026-04-16','2026-04-30',0,1,'2026-04-06 07:28:32','2026-04-07 00:16:15'),(3,2,1,'Project Data',NULL,'2026-04-01','2027-03-31',0,1,'2026-04-08 01:29:31','2026-04-08 01:29:31'),(4,9,2,'BUSINESS REACH',NULL,'2026-09-02','2026-09-23',0,1,'2026-09-09 01:10:20','2026-09-09 01:10:20');
/*!40000 ALTER TABLE `goals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `holiday_masters`
--

DROP TABLE IF EXISTS `holiday_masters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `holiday_masters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `holiday_masters`
--

LOCK TABLES `holiday_masters` WRITE;
/*!40000 ALTER TABLE `holiday_masters` DISABLE KEYS */;
INSERT INTO `holiday_masters` VALUES (1,NULL,101,'Republic Day','National holiday of India',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(2,NULL,101,'Independence Day','Independence celebration',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(3,NULL,101,'Gandhi Jayanti','Birth anniversary of Mahatma Gandhi',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(4,NULL,101,'Makar Sankranti','Harvest festival',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(5,NULL,101,'Pongal','South Indian harvest festival',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(6,NULL,101,'Basant Panchami','Festival of Saraswati',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(7,NULL,101,'Maha Shivaratri','Hindu festival dedicated to Lord Shiva',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(8,NULL,101,'Holi','Festival of colors',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(9,NULL,101,'Ram Navami','Birth of Lord Rama',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(10,NULL,101,'Good Friday','Christian religious observance',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(11,NULL,101,'Ambedkar Jayanti','Birth anniversary of B.R. Ambedkar',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(12,NULL,101,'Eid al-Fitr','End of Ramadan',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(13,NULL,101,'Eid al-Adha','Festival of sacrifice',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(14,NULL,101,'Muharram','Islamic New Year observance',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(15,NULL,101,'Raksha Bandhan','Bond of brother and sister',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(16,NULL,101,'Janmashtami','Birth of Lord Krishna',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(17,NULL,101,'Ganesh Chaturthi','Festival of Lord Ganesha',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(18,NULL,101,'Dussehra','Victory of good over evil',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(19,NULL,101,'Karva Chauth','Married women fasting festival',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(20,NULL,101,'Diwali','Festival of lights',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(21,NULL,101,'Govardhan Puja','Hindu festival after Diwali',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(22,NULL,101,'Bhai Dooj','Celebration of sibling bond',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(23,NULL,101,'Christmas','Birth of Jesus Christ',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(24,NULL,101,'Onam','Kerala harvest festival',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(25,NULL,101,'Bihu','Assam festival',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(26,NULL,101,'Ugadi','New Year in South India',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(27,NULL,101,'Poila Boishakh','Bengali New Year',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(28,NULL,101,'Chhath Puja','Sun worship festival',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(29,NULL,101,'Durga Puja','Major festival in West Bengal',1,'2026-04-02 08:20:20','2026-04-02 08:20:20'),(30,2,101,'Company Fooundation Day',NULL,1,'2026-04-08 01:25:56','2026-04-08 01:25:56'),(31,NULL,1,'xc','xc',1,'2026-12-03 00:56:36','2026-12-03 00:56:36');
/*!40000 ALTER TABLE `holiday_masters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `holidays`
--

DROP TABLE IF EXISTS `holidays`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `holidays` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `financial_year_id` int(11) DEFAULT NULL,
  `holiday_master_id` int(11) DEFAULT NULL,
  `t_start` date NOT NULL,
  `t_end` date NOT NULL,
  `holiday_image` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `holidays`
--

LOCK TABLES `holidays` WRITE;
/*!40000 ALTER TABLE `holidays` DISABLE KEYS */;
INSERT INTO `holidays` VALUES (1,2,1,2,'2026-08-15','2026-08-15','1775480212.png',NULL,1,'2026-04-06 07:26:53','2026-04-06 07:26:53'),(2,2,1,1,'2026-01-26','2026-01-26',NULL,NULL,1,'2026-04-07 01:02:27','2026-04-08 01:14:35'),(3,2,1,12,'2026-04-08','2026-04-08',NULL,NULL,1,'2026-04-08 00:29:56','2026-04-08 00:29:56'),(4,2,1,30,'2026-11-30','2026-11-30',NULL,NULL,1,'2026-04-08 01:26:19','2026-04-08 01:26:19'),(5,9,2,29,'2026-09-10','2026-09-15',NULL,'xccxcxzczxc',1,'2026-09-09 01:09:39','2026-09-09 01:09:39');
/*!40000 ALTER TABLE `holidays` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hostings`
--

DROP TABLE IF EXISTS `hostings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hostings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hostings`
--

LOCK TABLES `hostings` WRITE;
/*!40000 ALTER TABLE `hostings` DISABLE KEYS */;
INSERT INTO `hostings` VALUES (1,2,'ZABINGO.COM',NULL,NULL,NULL,NULL,'2026-04-01','2026-05-31',1,'2026-04-08 01:47:14','2026-04-08 01:47:14');
/*!40000 ALTER TABLE `hostings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hr_policies`
--

DROP TABLE IF EXISTS `hr_policies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hr_policies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `policy_date` date NOT NULL,
  `upload_file` longtext NOT NULL,
  `remark` longtext NOT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hr_policies`
--

LOCK TABLES `hr_policies` WRITE;
/*!40000 ALTER TABLE `hr_policies` DISABLE KEYS */;
INSERT INTO `hr_policies` VALUES (1,2,NULL,'2026-04-01','1775631276.pdf','Policy For 2026',1,'2026-04-08 01:24:36','2026-04-08 01:24:36'),(2,9,'HR DATA','2026-09-23','1788935840.jpeg','oko',1,'2026-09-09 01:07:20','2026-09-09 01:07:20');
/*!40000 ALTER TABLE `hr_policies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ideabox_tags`
--

DROP TABLE IF EXISTS `ideabox_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ideabox_tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ideabox_tags`
--

LOCK TABLES `ideabox_tags` WRITE;
/*!40000 ALTER TABLE `ideabox_tags` DISABLE KEYS */;
INSERT INTO `ideabox_tags` VALUES (1,2,'Test 2',1,'2026-09-01 22:29:02','2026-09-01 22:29:02'),(2,2,'dsfds',1,'2026-09-01 22:37:55','2026-09-01 22:37:55'),(3,2,'sad',1,'2026-09-01 22:38:29','2026-09-01 22:38:29'),(4,2,'thumbnail',1,'2026-09-01 22:43:03','2026-09-01 22:43:03'),(5,2,'das',1,'2026-09-01 22:45:16','2026-09-01 22:45:16'),(6,2,'asd',1,'2026-12-07 05:01:12','2026-12-07 05:01:12'),(7,2,'asdads',1,'2026-12-07 05:01:17','2026-12-07 05:01:17');
/*!40000 ALTER TABLE `ideabox_tags` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ideaboxes`
--

DROP TABLE IF EXISTS `ideaboxes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ideaboxes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `ideabox_tags` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ideaboxes`
--

LOCK TABLES `ideaboxes` WRITE;
/*!40000 ALTER TABLE `ideaboxes` DISABLE KEYS */;
INSERT INTO `ideaboxes` VALUES (1,2,'sad','<p>ads</p>','',1,'2026-09-01 22:56:50','2026-09-01 23:20:16'),(2,2,'asd','<p>ads</p>','2,3',1,'2026-12-07 05:01:32','2026-12-07 05:01:32');
/*!40000 ALTER TABLE `ideaboxes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `internal_projects`
--

DROP TABLE IF EXISTS `internal_projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `internal_projects` (
  `internal_project_id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `division_id` int(11) DEFAULT NULL,
  `project_name` tinytext NOT NULL,
  `old_version` varchar(20) NOT NULL,
  `version` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for Active, 0 for Inactive',
  `update_app` tinyint(2) NOT NULL DEFAULT 1,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`internal_project_id`),
  KEY `FK1_internal_project_company_id` (`company_id`),
  CONSTRAINT `FK1_internal_project_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internal_projects`
--

LOCK TABLES `internal_projects` WRITE;
/*!40000 ALTER TABLE `internal_projects` DISABLE KEYS */;
/*!40000 ALTER TABLE `internal_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `issue_comments`
--

DROP TABLE IF EXISTS `issue_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `issue_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `issue_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` enum('Active','Inactive','Deleted') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `issue_comments`
--

LOCK TABLES `issue_comments` WRITE;
/*!40000 ALTER TABLE `issue_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `issue_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `issues`
--

DROP TABLE IF EXISTS `issues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `issues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `files` varchar(255) NOT NULL,
  `created` datetime NOT NULL DEFAULT current_timestamp(),
  `modified` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('Active','Inactive','Completed','Review') NOT NULL DEFAULT 'Active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `issues`
--

LOCK TABLES `issues` WRITE;
/*!40000 ALTER TABLE `issues` DISABLE KEYS */;
/*!40000 ALTER TABLE `issues` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_follow_ups`
--

DROP TABLE IF EXISTS `lead_follow_ups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_follow_ups` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `branch_id` int(11) DEFAULT NULL,
  `lead_id` bigint(20) NOT NULL,
  `type` tinyint(4) NOT NULL,
  `date` date NOT NULL,
  `title` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `lead_score` tinyint(4) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_follow_ups`
--

LOCK TABLES `lead_follow_ups` WRITE;
/*!40000 ALTER TABLE `lead_follow_ups` DISABLE KEYS */;
/*!40000 ALTER TABLE `lead_follow_ups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_generators`
--

DROP TABLE IF EXISTS `lead_generators`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_generators` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_generators`
--

LOCK TABLES `lead_generators` WRITE;
/*!40000 ALTER TABLE `lead_generators` DISABLE KEYS */;
INSERT INTO `lead_generators` VALUES (1,2,NULL,4,1,'2026-06-15 23:51:06','2026-06-15 23:51:06');
/*!40000 ALTER TABLE `lead_generators` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_goals`
--

DROP TABLE IF EXISTS `lead_goals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `goal_icon` varchar(255) NOT NULL,
  `goal_title` varchar(255) NOT NULL,
  `goal_defination` text NOT NULL,
  `target_audience` varchar(255) NOT NULL,
  `industry` varchar(255) NOT NULL,
  `allocation` varchar(255) NOT NULL,
  `source_to_consider` varchar(255) NOT NULL,
  `no_of_target_lead` int(11) NOT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `is_goal_selected` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_goals`
--

LOCK TABLES `lead_goals` WRITE;
/*!40000 ALTER TABLE `lead_goals` DISABLE KEYS */;
INSERT INTO `lead_goals` VALUES (1,2,NULL,'1796639567.png','R','r','r','r','r','r',3,NULL,NULL,1,1,'2026-12-07 05:02:47','2026-12-07 05:02:47');
/*!40000 ALTER TABLE `lead_goals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_processer_users`
--

DROP TABLE IF EXISTS `lead_processer_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_processer_users` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `lead_id` bigint(20) NOT NULL,
  `processer_id` bigint(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_processer_users`
--

LOCK TABLES `lead_processer_users` WRITE;
/*!40000 ALTER TABLE `lead_processer_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `lead_processer_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_processers`
--

DROP TABLE IF EXISTS `lead_processers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_processers` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `user_id` bigint(20) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_processers`
--

LOCK TABLES `lead_processers` WRITE;
/*!40000 ALTER TABLE `lead_processers` DISABLE KEYS */;
INSERT INTO `lead_processers` VALUES (1,2,NULL,4,1,'2026-06-15 23:51:12','2026-06-15 23:51:12');
/*!40000 ALTER TABLE `lead_processers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_types`
--

DROP TABLE IF EXISTS `lead_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lead_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `key_code` varchar(50) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_types`
--

LOCK TABLES `lead_types` WRITE;
/*!40000 ALTER TABLE `lead_types` DISABLE KEYS */;
INSERT INTO `lead_types` VALUES (1,NULL,NULL,'Initial Communication','initial_communication',0,'2024-12-24 05:53:47','2026-06-23 21:40:31'),(2,NULL,NULL,'Booked Discovery Call','booked_discovery_call',1,'2024-12-24 05:53:47','2024-12-24 05:53:47'),(3,NULL,NULL,'Project Data','project_data',1,'2024-12-24 05:53:47','2024-12-24 05:53:47'),(4,NULL,NULL,'Requirement','requirement',1,'2024-12-24 05:53:47','2024-12-24 05:53:47'),(5,NULL,NULL,'Proposal','proposal',1,'2024-12-24 05:53:47','2024-12-24 05:53:47'),(6,NULL,NULL,'Sign Off','sign_off',1,'2024-12-24 05:53:47','2024-12-24 05:53:47'),(7,NULL,NULL,'Project Planning','project_planning',1,'2024-12-24 05:53:47','2024-12-24 05:53:47');
/*!40000 ALTER TABLE `lead_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `leads` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `goal_id` int(11) NOT NULL,
  `processer_ids` varchar(50) NOT NULL,
  `lead_type_id` int(11) NOT NULL DEFAULT 1,
  `lead_icon` varchar(255) DEFAULT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `phonne_country_id` int(11) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `state_id` int(11) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `zipcode` varchar(50) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `skype` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `lead_generator_id` int(11) DEFAULT NULL,
  `is_completed` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for Active, 2 for Delete, 0 for Inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leads`
--

LOCK TABLES `leads` WRITE;
/*!40000 ALTER TABLE `leads` DISABLE KEYS */;
/*!40000 ALTER TABLE `leads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `errno` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `errtype` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `errstr` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `errfile` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `errline` int(11) NOT NULL,
  `time` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `management_modules`
--

DROP TABLE IF EXISTS `management_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `management_modules` (
  `management_id` int(11) NOT NULL AUTO_INCREMENT,
  `management_name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for active, 0 for inactive',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`management_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `management_modules`
--

LOCK TABLES `management_modules` WRITE;
/*!40000 ALTER TABLE `management_modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `management_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code_key` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,'Projects','project',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(2,'Management','management',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(3,'Employee','employee',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(4,'Modules','modules',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(5,'HR','hr',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(6,'product\r\n','product',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(7,'issue','issue',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(8,'Calender','calendar',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(9,'FAQs','faq',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(10,'Company','company',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(11,'Division','division',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(12,'Birthday','birthday',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(13,'Timesheet','timesheet',1,'2024-10-23 01:32:26','2024-10-23 01:32:26'),(14,'branch','branch',1,'2024-10-23 01:32:26','2024-10-23 01:32:26');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `module_name` varchar(255) NOT NULL,
  `total_hours` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL COMMENT '1 or Active, 0 for Inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `modules`
--

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notification_types`
--

DROP TABLE IF EXISTS `notification_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notification_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `key_name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notification_types`
--

LOCK TABLES `notification_types` WRITE;
/*!40000 ALTER TABLE `notification_types` DISABLE KEYS */;
INSERT INTO `notification_types` VALUES (1,'Product Created','Product created','product-created',1,'2026-04-10 05:27:06','2026-04-10 05:27:06'),(2,'Hosting','Hosting','hosting',1,'2026-04-10 05:27:47','2026-04-10 05:27:47');
/*!40000 ALTER TABLE `notification_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `notification_type_id` int(11) DEFAULT NULL,
  `cron_type` int(11) DEFAULT NULL,
  `cron_data` int(11) DEFAULT NULL,
  `cron_value` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,5,'Project Created','asas',1,1,1,NULL,1,'2026-04-10 00:19:47','2026-04-15 04:49:47'),(2,5,'Hosting','asas',2,1,1,NULL,1,'2026-04-10 00:19:47','2026-04-15 04:50:09');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posting_calendar_social_media`
--

DROP TABLE IF EXISTS `posting_calendar_social_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posting_calendar_social_media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `posting_calendar_id` int(11) NOT NULL,
  `social_media_platform_id` int(11) NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posting_calendar_social_media`
--

LOCK TABLES `posting_calendar_social_media` WRITE;
/*!40000 ALTER TABLE `posting_calendar_social_media` DISABLE KEYS */;
INSERT INTO `posting_calendar_social_media` VALUES (3,1,3,'sadasd',1,'2026-12-07 05:14:26','2026-12-07 05:14:26');
/*!40000 ALTER TABLE `posting_calendar_social_media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posting_calendar_types`
--

DROP TABLE IF EXISTS `posting_calendar_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posting_calendar_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posting_calendar_types`
--

LOCK TABLES `posting_calendar_types` WRITE;
/*!40000 ALTER TABLE `posting_calendar_types` DISABLE KEYS */;
INSERT INTO `posting_calendar_types` VALUES (1,2,'Test 2',NULL,1,'2026-12-07 05:04:17','2026-12-07 05:04:17');
/*!40000 ALTER TABLE `posting_calendar_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posting_calendar_users`
--

DROP TABLE IF EXISTS `posting_calendar_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posting_calendar_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `posting_calendar_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posting_calendar_users`
--

LOCK TABLES `posting_calendar_users` WRITE;
/*!40000 ALTER TABLE `posting_calendar_users` DISABLE KEYS */;
INSERT INTO `posting_calendar_users` VALUES (3,1,2,1,'2026-12-07 05:14:26','2026-12-07 05:14:26');
/*!40000 ALTER TABLE `posting_calendar_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posting_calendars`
--

DROP TABLE IF EXISTS `posting_calendars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posting_calendars` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `posting_calendar_type_id` int(11) DEFAULT NULL,
  `content_category` varchar(255) DEFAULT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `post_date` date DEFAULT NULL,
  `post_day` varchar(100) DEFAULT NULL,
  `post` text DEFAULT NULL,
  `creative_asset` varchar(255) DEFAULT NULL,
  `graphic_links` varchar(255) DEFAULT NULL,
  `cta` varchar(255) DEFAULT NULL,
  `hashtags` text DEFAULT NULL,
  `posting_time` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `graphic_approved` tinyint(1) DEFAULT NULL,
  `posting_status` tinyint(1) DEFAULT NULL,
  `contract_for` int(11) DEFAULT NULL,
  `remaining` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posting_calendars`
--

LOCK TABLES `posting_calendars` WRITE;
/*!40000 ALTER TABLE `posting_calendars` DISABLE KEYS */;
INSERT INTO `posting_calendars` VALUES (1,2,3,1,'2','1RR','2026-12-08','1','<p>asd</p>',NULL,'sad',NULL,NULL,'11:11',NULL,NULL,1,NULL,NULL,1,'2026-12-07 05:04:57','2026-12-07 05:14:26');
/*!40000 ALTER TABLE `posting_calendars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,NULL,2,'PMZ',NULL,'<p>ddd</p>',1,'2026-05-13 01:53:12','2026-05-13 01:53:12'),(2,3,2,'SwiftShop',NULL,NULL,1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(3,4,2,'Virtual Event',NULL,NULL,1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(4,6,2,'Blood Connect',NULL,'<p><strong>Web Beta : </strong><a href=\"https://bloodconnect.zabingo.co.in/bloodconnect/beta/\"><strong>https://bloodconnect.zabingo.co.in/bloodconnect/beta/</strong></a></p>',1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(5,7,2,'Queueshop',NULL,NULL,1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(6,8,2,'Usplit',NULL,'<p>Data will be added&nbsp;</p>',1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(7,10,2,'RoomGenie',NULL,NULL,1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(8,11,2,'Wholesale WonderLand',NULL,NULL,1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(9,12,2,'Zabingo Website',NULL,NULL,1,'2026-07-13 05:39:12','2026-07-13 05:39:12'),(10,13,2,'LegacyLink',NULL,NULL,1,'2026-07-13 05:39:12','2026-07-13 05:39:12');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_assets`
--

DROP TABLE IF EXISTS `project_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_assets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `info` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_assets`
--

LOCK TABLES `project_assets` WRITE;
/*!40000 ALTER TABLE `project_assets` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_change_requests`
--

DROP TABLE IF EXISTS `project_change_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_change_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `modules_id` int(11) DEFAULT NULL,
  `test_case_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `steps` varchar(255) DEFAULT NULL,
  `priority` varchar(20) NOT NULL,
  `image_link` varchar(255) DEFAULT NULL,
  `consumed_by` tinyint(1) DEFAULT NULL,
  `hours` int(11) DEFAULT NULL,
  `deployment_target_id` int(11) NOT NULL,
  `assign_user_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_change_requests`
--

LOCK TABLES `project_change_requests` WRITE;
/*!40000 ALTER TABLE `project_change_requests` DISABLE KEYS */;
INSERT INTO `project_change_requests` VALUES (1,29,10,7,4,'Test','RR','R','Low',NULL,1,33,3,3,5,1,'2026-05-04 02:58:36','2026-05-04 02:58:36'),(2,29,10,7,4,'xc','zxczcx','zxc','Low',NULL,1,33,3,3,5,1,'2026-05-04 07:53:38','2026-05-04 07:53:38'),(3,29,10,7,4,'xc','zxczcx','zxc','Low',NULL,1,33,3,3,5,1,'2026-05-04 07:54:25','2026-05-04 07:54:25'),(4,29,10,7,4,'xc','zxczcx','zxc','Low',NULL,2,45,3,3,5,1,'2026-05-04 07:55:03','2026-05-04 07:55:03');
/*!40000 ALTER TABLE `project_change_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_completions`
--

DROP TABLE IF EXISTS `project_completions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_completions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_completions`
--

LOCK TABLES `project_completions` WRITE;
/*!40000 ALTER TABLE `project_completions` DISABLE KEYS */;
INSERT INTO `project_completions` VALUES (1,5,29,3,'dfs','sdf',1,'2026-05-05 04:17:22','2026-05-05 04:17:22');
/*!40000 ALTER TABLE `project_completions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_dependencies`
--

DROP TABLE IF EXISTS `project_dependencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_dependencies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `completed_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_dependencies`
--

LOCK TABLES `project_dependencies` WRITE;
/*!40000 ALTER TABLE `project_dependencies` DISABLE KEYS */;
INSERT INTO `project_dependencies` VALUES (1,2,2,1,'LLL','SMS',NULL,0,NULL,1,'2026-05-13 02:33:12','2026-05-13 02:33:12');
/*!40000 ALTER TABLE `project_dependencies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_deployment_target_users`
--

DROP TABLE IF EXISTS `project_deployment_target_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_deployment_target_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `deployment_target_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_deployment_target_users`
--

LOCK TABLES `project_deployment_target_users` WRITE;
/*!40000 ALTER TABLE `project_deployment_target_users` DISABLE KEYS */;
INSERT INTO `project_deployment_target_users` VALUES (7,2,1,1,'2026-06-08 06:33:25','2026-06-08 06:33:25'),(8,2,2,1,'2026-06-08 06:33:25','2026-06-08 06:33:25'),(9,2,3,1,'2026-06-08 06:33:25','2026-06-08 06:33:25');
/*!40000 ALTER TABLE `project_deployment_target_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_deployment_users`
--

DROP TABLE IF EXISTS `project_deployment_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_deployment_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `project_deployment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_deployment_users`
--

LOCK TABLES `project_deployment_users` WRITE;
/*!40000 ALTER TABLE `project_deployment_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_deployment_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_deployments`
--

DROP TABLE IF EXISTS `project_deployments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_deployments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `info` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_deployments`
--

LOCK TABLES `project_deployments` WRITE;
/*!40000 ALTER TABLE `project_deployments` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_deployments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_faqs`
--

DROP TABLE IF EXISTS `project_faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `q_user_id` int(11) NOT NULL,
  `a_user_id` int(11) DEFAULT NULL,
  `question` text NOT NULL,
  `answer` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_faqs`
--

LOCK TABLES `project_faqs` WRITE;
/*!40000 ALTER TABLE `project_faqs` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_issue_assign_users`
--

DROP TABLE IF EXISTS `project_issue_assign_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_issue_assign_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) NOT NULL,
  `issue_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `created_by` int(11) NOT NULL,
  `user_type` varchar(40) NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_issue_assign_users`
--

LOCK TABLES `project_issue_assign_users` WRITE;
/*!40000 ALTER TABLE `project_issue_assign_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_issue_assign_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_issue_comments`
--

DROP TABLE IF EXISTS `project_issue_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_issue_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `project_issue_id` int(11) NOT NULL,
  `assigned_to` int(11) NOT NULL,
  `description` text NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_issue_comments`
--

LOCK TABLES `project_issue_comments` WRITE;
/*!40000 ALTER TABLE `project_issue_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_issue_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_issues`
--

DROP TABLE IF EXISTS `project_issues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_issues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `modules_id` int(11) DEFAULT NULL,
  `test_case_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `steps` varchar(255) DEFAULT NULL,
  `priority` varchar(20) DEFAULT NULL,
  `image_link` varchar(255) DEFAULT NULL,
  `deployment_target_id` int(11) DEFAULT NULL,
  `assign_user_id` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_issues`
--

LOCK TABLES `project_issues` WRITE;
/*!40000 ALTER TABLE `project_issues` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_issues` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_launch_countries`
--

DROP TABLE IF EXISTS `project_launch_countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_launch_countries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_launch_countries`
--

LOCK TABLES `project_launch_countries` WRITE;
/*!40000 ALTER TABLE `project_launch_countries` DISABLE KEYS */;
INSERT INTO `project_launch_countries` VALUES (4,2,3,1,'2026-06-08 06:33:25','2026-06-08 06:33:25');
/*!40000 ALTER TABLE `project_launch_countries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_maintenance_hours`
--

DROP TABLE IF EXISTS `project_maintenance_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_maintenance_hours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_maintenance_id` int(11) NOT NULL,
  `hours` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_maintenance_hours`
--

LOCK TABLES `project_maintenance_hours` WRITE;
/*!40000 ALTER TABLE `project_maintenance_hours` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_maintenance_hours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_maintenances`
--

DROP TABLE IF EXISTS `project_maintenances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_maintenances` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `hours` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_maintenances`
--

LOCK TABLES `project_maintenances` WRITE;
/*!40000 ALTER TABLE `project_maintenances` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_maintenances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_meeting_users`
--

DROP TABLE IF EXISTS `project_meeting_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_meeting_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `project_meeting_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_meeting_users`
--

LOCK TABLES `project_meeting_users` WRITE;
/*!40000 ALTER TABLE `project_meeting_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_meeting_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_meetings`
--

DROP TABLE IF EXISTS `project_meetings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_meetings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `version_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_meetings`
--

LOCK TABLES `project_meetings` WRITE;
/*!40000 ALTER TABLE `project_meetings` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_meetings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_messages`
--

DROP TABLE IF EXISTS `project_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_messages` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `project_id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `user_type` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_messages`
--

LOCK TABLES `project_messages` WRITE;
/*!40000 ALTER TABLE `project_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_module_users`
--

DROP TABLE IF EXISTS `project_module_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_module_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `project_module_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_module_users`
--

LOCK TABLES `project_module_users` WRITE;
/*!40000 ALTER TABLE `project_module_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_module_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_modules`
--

DROP TABLE IF EXISTS `project_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) DEFAULT NULL,
  `version_id` int(11) NOT NULL,
  `user_type_id` int(11) DEFAULT NULL,
  `module_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `total_hours` float NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_assign` tinyint(4) NOT NULL DEFAULT 0,
  `created_by` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK1_module_project_id` (`project_id`),
  CONSTRAINT `FK1_module_project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_modules`
--

LOCK TABLES `project_modules` WRITE;
/*!40000 ALTER TABLE `project_modules` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_nda_accepts`
--

DROP TABLE IF EXISTS `project_nda_accepts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_nda_accepts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_nda_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_nda_accepts`
--

LOCK TABLES `project_nda_accepts` WRITE;
/*!40000 ALTER TABLE `project_nda_accepts` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_nda_accepts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_ndas`
--

DROP TABLE IF EXISTS `project_ndas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_ndas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `nda_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_ndas`
--

LOCK TABLES `project_ndas` WRITE;
/*!40000 ALTER TABLE `project_ndas` DISABLE KEYS */;
INSERT INTO `project_ndas` VALUES (1,5,29,'Tee','fSDfds','2026-04-08','2026-04-22',1,'2026-04-20 00:27:19','2026-04-20 00:42:53');
/*!40000 ALTER TABLE `project_ndas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_note_user`
--

DROP TABLE IF EXISTS `project_note_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_note_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `project_note_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_note_user`
--

LOCK TABLES `project_note_user` WRITE;
/*!40000 ALTER TABLE `project_note_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_note_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_note_users`
--

DROP TABLE IF EXISTS `project_note_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_note_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `project_note_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_note_users`
--

LOCK TABLES `project_note_users` WRITE;
/*!40000 ALTER TABLE `project_note_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_note_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_notes`
--

DROP TABLE IF EXISTS `project_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_notes` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `assign_users` text DEFAULT NULL,
  `note_text` longtext NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK1_note_project_id` (`project_id`),
  CONSTRAINT `FK1_note_project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_notes`
--

LOCK TABLES `project_notes` WRITE;
/*!40000 ALTER TABLE `project_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_rnd_logs`
--

DROP TABLE IF EXISTS `project_rnd_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_rnd_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_rnd_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_rnd_logs`
--

LOCK TABLES `project_rnd_logs` WRITE;
/*!40000 ALTER TABLE `project_rnd_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_rnd_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_rnd_users`
--

DROP TABLE IF EXISTS `project_rnd_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_rnd_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_rnd_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_rnd_users`
--

LOCK TABLES `project_rnd_users` WRITE;
/*!40000 ALTER TABLE `project_rnd_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_rnd_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_rnds`
--

DROP TABLE IF EXISTS `project_rnds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_rnds` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_rnds`
--

LOCK TABLES `project_rnds` WRITE;
/*!40000 ALTER TABLE `project_rnds` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_rnds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_roles`
--

DROP TABLE IF EXISTS `project_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_roles`
--

LOCK TABLES `project_roles` WRITE;
/*!40000 ALTER TABLE `project_roles` DISABLE KEYS */;
INSERT INTO `project_roles` VALUES (2,2,1,9,2,2,1,'2026-04-17 04:12:41','2026-04-17 04:12:41');
/*!40000 ALTER TABLE `project_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_scopes`
--

DROP TABLE IF EXISTS `project_scopes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_scopes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `user_type_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_scopes`
--

LOCK TABLES `project_scopes` WRITE;
/*!40000 ALTER TABLE `project_scopes` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_scopes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_tasks`
--

DROP TABLE IF EXISTS `project_tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `project_module_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `hours` int(11) NOT NULL,
  `minute` int(11) NOT NULL,
  `date` date NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_tasks`
--

LOCK TABLES `project_tasks` WRITE;
/*!40000 ALTER TABLE `project_tasks` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_test_cases`
--

DROP TABLE IF EXISTS `project_test_cases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_test_cases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `modules_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_test_cases`
--

LOCK TABLES `project_test_cases` WRITE;
/*!40000 ALTER TABLE `project_test_cases` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_test_cases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_test_event_modules`
--

DROP TABLE IF EXISTS `project_test_event_modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_test_event_modules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_test_event_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_test_event_modules`
--

LOCK TABLES `project_test_event_modules` WRITE;
/*!40000 ALTER TABLE `project_test_event_modules` DISABLE KEYS */;
INSERT INTO `project_test_event_modules` VALUES (1,1,1,1,'2026-08-20 06:01:58','2026-08-20 06:01:58');
/*!40000 ALTER TABLE `project_test_event_modules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_test_events`
--

DROP TABLE IF EXISTS `project_test_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_test_events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `platform_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_test_events`
--

LOCK TABLES `project_test_events` WRITE;
/*!40000 ALTER TABLE `project_test_events` DISABLE KEYS */;
INSERT INTO `project_test_events` VALUES (1,3,2,2,2,'123','sdasdas',1,'2026-08-20 06:01:58','2026-08-20 06:01:58');
/*!40000 ALTER TABLE `project_test_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_third_parties`
--

DROP TABLE IF EXISTS `project_third_parties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_third_parties` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) DEFAULT NULL,
  `version_id` int(11) DEFAULT NULL,
  `module_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `link` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_third_parties`
--

LOCK TABLES `project_third_parties` WRITE;
/*!40000 ALTER TABLE `project_third_parties` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_third_parties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_time_hours`
--

DROP TABLE IF EXISTS `project_time_hours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_time_hours` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) DEFAULT NULL,
  `project_time_id` int(11) DEFAULT NULL,
  `delivery_department_id` int(11) DEFAULT NULL,
  `time` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_time_hours`
--

LOCK TABLES `project_time_hours` WRITE;
/*!40000 ALTER TABLE `project_time_hours` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_time_hours` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_times`
--

DROP TABLE IF EXISTS `project_times`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_times` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `version_id` int(11) DEFAULT NULL,
  `modules_id` int(11) DEFAULT NULL,
  `time` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_times`
--

LOCK TABLES `project_times` WRITE;
/*!40000 ALTER TABLE `project_times` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_times` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_updates`
--

DROP TABLE IF EXISTS `project_updates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_updates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `company_id` int(11) DEFAULT NULL,
  `modules_id` int(11) DEFAULT NULL,
  `deployment_target_id` int(11) NOT NULL,
  `delivery_date` date DEFAULT NULL,
  `release_note` text NOT NULL,
  `url` varchar(255) NOT NULL,
  `upload` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_updates`
--

LOCK TABLES `project_updates` WRITE;
/*!40000 ALTER TABLE `project_updates` DISABLE KEYS */;
INSERT INTO `project_updates` VALUES (1,2,1,2,2,NULL,1,NULL,'cxcccxcxcxc','xsasasd','',1,'2026-04-17 04:08:58','2026-04-17 04:08:58');
/*!40000 ALTER TABLE `project_updates` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_user_types`
--

DROP TABLE IF EXISTS `project_user_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_user_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `version_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `deploymant_target_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_user_types`
--

LOCK TABLES `project_user_types` WRITE;
/*!40000 ALTER TABLE `project_user_types` DISABLE KEYS */;
INSERT INTO `project_user_types` VALUES (1,5,29,10,'Tee',3,1,'2026-04-21 05:02:34','2026-04-21 11:11:37'),(2,5,29,10,'Super admin',3,1,'2026-04-21 11:11:44','2026-04-21 11:12:24'),(3,2,2,1,'IOS USERS',1,1,'2026-05-13 02:31:15','2026-05-13 02:31:15');
/*!40000 ALTER TABLE `project_user_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_users`
--

DROP TABLE IF EXISTS `project_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK1_allocate_project_id` (`project_id`),
  CONSTRAINT `FK1_allocate_project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_users`
--

LOCK TABLES `project_users` WRITE;
/*!40000 ALTER TABLE `project_users` DISABLE KEYS */;
INSERT INTO `project_users` VALUES (1,2,2,0,'2026-04-15 10:44:02','2026-05-05 11:59:44'),(2,1,2,0,'2026-04-17 09:14:10','2026-05-05 11:59:44');
/*!40000 ALTER TABLE `project_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_versions`
--

DROP TABLE IF EXISTS `project_versions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `project_versions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `version_name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `hours_allocated` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_versions`
--

LOCK TABLES `project_versions` WRITE;
/*!40000 ALTER TABLE `project_versions` DISABLE KEYS */;
INSERT INTO `project_versions` VALUES (1,2,2,'JOB 1','2026-04-01','2026-04-16',100,NULL,0,1,'2026-04-10 02:42:50','2026-04-10 02:42:50');
/*!40000 ALTER TABLE `project_versions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `module_id` tinytext DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `project_name` tinytext DEFAULT NULL,
  `project_icon` varchar(255) DEFAULT NULL,
  `project_timezone` varchar(255) DEFAULT NULL,
  `project_client_name` varchar(255) DEFAULT NULL,
  `project_launch_countries` varchar(255) DEFAULT NULL,
  `project_target_audience` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `project_type` enum('Project','Product') NOT NULL DEFAULT 'Project',
  `end_date` date DEFAULT NULL,
  `total_hours` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `is_nda` tinyint(1) NOT NULL DEFAULT 0,
  `nda` text DEFAULT NULL,
  `qrcode_name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 for Active, 0 for close, 2 for completed, 3 for cancelled,4 for hold',
  `is_completed_init` tinyint(1) NOT NULL DEFAULT 0,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,2,NULL,NULL,NULL,'DATA 2','1775807953.png','Africa/Algiers','ANN',NULL,'USERS','2026-04-21','Project',NULL,100,NULL,0,NULL,NULL,1,1,0,'2026-04-10 02:29:13','2026-07-03 05:48:18'),(2,2,NULL,NULL,NULL,'TEST DATA','1775808699.png','Africa/Accra','6','[\"3\"]','YOUNG','2026-04-23','Project',NULL,100,NULL,0,NULL,NULL,1,1,1,'2026-04-10 02:41:39','2026-07-03 05:47:59');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reminders`
--

DROP TABLE IF EXISTS `reminders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reminders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reminder_title` text DEFAULT NULL,
  `reminder_body` text DEFAULT NULL,
  `reminder_to` text DEFAULT NULL,
  `reminder_at` time DEFAULT NULL,
  `reminder_frequency` text DEFAULT NULL,
  `reminder_related` text DEFAULT NULL,
  `last_triggered` date DEFAULT NULL,
  `status` tinyint(2) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reminders`
--

LOCK TABLES `reminders` WRITE;
/*!40000 ALTER TABLE `reminders` DISABLE KEYS */;
INSERT INTO `reminders` VALUES (4,'Test','<p>%PROJECT_ID%</p>\r\n','all','19:03:00','monthly','6',NULL,1),(5,'Timesheet','<p>Hi&nbsp;%FIRST_NAME%,</p>\r\n\r\n<p>Fill out the timesheet now.</p>\r\n','all','19:02:00','daily','6','0000-00-00',1),(6,'Timesheet','<p>body</p>\r\n','all','20:02:00','once_today','6',NULL,1),(7,'Timesheet','<p>Body</p>\r\n','1','12:00:00','once_today','4',NULL,1);
/*!40000 ALTER TABLE `reminders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rnd_keywords`
--

DROP TABLE IF EXISTS `rnd_keywords`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rnd_keywords` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rnd_keywords`
--

LOCK TABLES `rnd_keywords` WRITE;
/*!40000 ALTER TABLE `rnd_keywords` DISABLE KEYS */;
INSERT INTO `rnd_keywords` VALUES (1,5,'Test 1',NULL,1,'2026-04-28 11:53:57','2026-04-28 12:29:53'),(2,5,'Test 2',NULL,1,'2026-04-28 12:29:59','2026-04-28 12:29:59'),(3,5,'Test 3',NULL,1,'2026-04-28 12:30:06','2026-04-28 12:30:06');
/*!40000 ALTER TABLE `rnd_keywords` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rnd_logs`
--

DROP TABLE IF EXISTS `rnd_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rnd_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `rnd_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rnd_logs`
--

LOCK TABLES `rnd_logs` WRITE;
/*!40000 ALTER TABLE `rnd_logs` DISABLE KEYS */;
INSERT INTO `rnd_logs` VALUES (1,5,1,NULL,'Test 1','<p>Test 1</p>','Test 1',1,'2026-04-29 01:38:27','2026-04-29 01:40:05'),(2,5,2,NULL,'asd','<p>asd</p>','asd',1,'2026-05-03 21:10:23','2026-05-03 21:10:23');
/*!40000 ALTER TABLE `rnd_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rnd_users`
--

DROP TABLE IF EXISTS `rnd_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rnd_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rnd_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rnd_users`
--

LOCK TABLES `rnd_users` WRITE;
/*!40000 ALTER TABLE `rnd_users` DISABLE KEYS */;
INSERT INTO `rnd_users` VALUES (1,2,3,0,1,'2026-04-29 02:07:13','2026-04-29 02:07:13'),(2,1,3,0,1,'2026-04-29 02:07:18','2026-04-29 02:07:18');
/*!40000 ALTER TABLE `rnd_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rnds`
--

DROP TABLE IF EXISTS `rnds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rnds` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `project_type` varchar(20) DEFAULT NULL,
  `project_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `keyword` varchar(255) DEFAULT NULL,
  `is_completed` tinyint(1) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rnds`
--

LOCK TABLES `rnds` WRITE;
/*!40000 ALTER TABLE `rnds` DISABLE KEYS */;
INSERT INTO `rnds` VALUES (1,5,'Project',24,29,'TEST','Description','1,3',NULL,NULL,1,'2026-04-28 13:11:11','2026-04-29 00:06:04'),(2,5,'Other',NULL,NULL,'asd','asd','1',1,NULL,1,'2026-04-29 01:45:33','2026-04-29 01:48:04');
/*!40000 ALTER TABLE `rnds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_accesses`
--

DROP TABLE IF EXISTS `role_accesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_accesses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` bigint(20) DEFAULT NULL,
  `role_common_access_id` bigint(20) NOT NULL,
  `parent_id` tinyint(1) NOT NULL DEFAULT 0,
  `is_add` tinyint(1) NOT NULL DEFAULT 0,
  `is_edit` tinyint(1) NOT NULL DEFAULT 0,
  `is_list` tinyint(1) NOT NULL DEFAULT 0,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  `is_export` tinyint(1) NOT NULL DEFAULT 0,
  `order` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_accesses`
--

LOCK TABLES `role_accesses` WRITE;
/*!40000 ALTER TABLE `role_accesses` DISABLE KEYS */;
INSERT INTO `role_accesses` VALUES (1,9,1,1,0,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(2,9,2,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(3,9,3,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(4,9,4,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(5,9,5,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(6,9,6,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(7,9,7,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(8,9,8,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(9,9,9,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(10,9,10,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(11,9,11,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(12,9,12,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(13,9,13,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(14,9,14,1,1,1,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57'),(15,9,15,1,1,0,1,0,0,NULL,1,'2026-04-13 05:17:57','2026-04-13 05:17:57');
/*!40000 ALTER TABLE `role_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_categories`
--

DROP TABLE IF EXISTS `role_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_categories`
--

LOCK TABLES `role_categories` WRITE;
/*!40000 ALTER TABLE `role_categories` DISABLE KEYS */;
INSERT INTO `role_categories` VALUES (1,2,'MARKETING',NULL,1,'2026-05-18 04:40:34','2026-05-18 04:40:34'),(2,2,'MANAGEMENT',NULL,1,'2026-05-18 04:40:51','2026-05-18 04:40:51'),(3,2,'BUSINESS',NULL,1,'2026-05-18 04:41:16','2026-05-18 04:41:16'),(4,4,'Test',NULL,1,'2026-07-06 01:38:54','2026-07-06 01:38:54'),(5,9,'MARKETING',NULL,1,'2026-09-09 07:27:08','2026-09-09 07:27:08');
/*!40000 ALTER TABLE `role_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_common_accesses`
--

DROP TABLE IF EXISTS `role_common_accesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_common_accesses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `parent_id` tinyint(1) NOT NULL DEFAULT 0,
  `is_add` tinyint(1) NOT NULL DEFAULT 0,
  `is_edit` tinyint(1) NOT NULL DEFAULT 0,
  `is_list` tinyint(1) NOT NULL DEFAULT 0,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  `is_export` tinyint(1) NOT NULL DEFAULT 0,
  `is_change_status` tinyint(1) NOT NULL DEFAULT 0,
  `order` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_common_accesses`
--

LOCK TABLES `role_common_accesses` WRITE;
/*!40000 ALTER TABLE `role_common_accesses` DISABLE KEYS */;
INSERT INTO `role_common_accesses` VALUES (1,'General Information','general-information',1,0,1,1,0,0,0,1,1,'2026-01-09 11:20:36','2026-04-11 06:12:11'),(2,'Version','version',1,1,1,1,0,0,0,2,1,'2026-01-09 11:21:24','2026-04-11 06:12:24'),(3,'Scope','scope',1,1,1,1,0,0,0,3,1,'2026-01-09 11:42:13','2026-04-11 06:12:32'),(4,'Modules','modules',1,1,1,1,0,0,0,4,1,'2026-01-09 11:20:36','2026-04-11 06:12:39'),(5,'Test Case','test-case',1,1,1,1,0,0,0,5,1,'2026-01-09 11:21:24','2026-04-11 06:12:44'),(6,'Maintenance','maintenance',1,1,1,1,0,0,0,6,1,'2026-01-09 11:42:13','2026-04-11 06:12:54'),(7,'Task','task',1,1,1,1,0,0,0,7,1,'2026-01-09 11:45:29','2026-04-11 06:13:01'),(8,'Roles','roles',1,1,1,1,0,0,0,8,1,'2026-01-09 11:45:29','2026-04-11 06:13:08'),(9,'Assets','assets',1,1,1,1,0,0,0,9,1,'2026-01-09 11:45:29','2026-04-11 06:13:16'),(10,'Updates','updates',1,1,1,1,0,0,0,10,1,'2026-01-09 11:45:29','2026-04-11 06:13:22'),(11,'Faq','faq',1,1,1,1,0,0,0,11,1,'2026-01-09 11:45:29','2026-04-11 06:13:30'),(12,'Notes','notes',1,1,1,1,0,0,0,12,1,'2026-01-09 11:48:06','2026-04-11 06:14:14'),(13,'Issues','issues',1,1,1,1,0,0,0,13,1,'2026-01-09 11:48:16','2026-04-11 06:14:12'),(14,'Deployment','deployment',1,1,1,1,0,0,0,14,1,'2026-01-09 11:48:21','2026-04-11 06:14:11'),(15,'Message','message',1,1,0,1,0,0,0,15,1,'2026-01-09 11:48:24','2026-04-11 06:14:09'),(16,'NDA','nda',1,1,1,1,0,0,0,16,1,'2026-01-09 11:48:29','2026-05-05 13:02:23'),(17,'Change Request','change-request',1,1,1,1,0,0,0,17,1,'2026-01-09 11:48:33','2026-05-05 13:02:21'),(18,'Completed','completed',1,1,1,1,0,0,0,18,1,'2026-01-09 11:48:24','2026-05-05 13:02:19'),(19,NULL,NULL,0,0,0,0,0,0,0,NULL,0,'2026-01-09 11:48:29','2026-01-09 11:48:51'),(20,NULL,NULL,0,0,0,0,0,0,0,NULL,0,'2026-01-09 11:48:33','2026-01-09 11:48:53');
/*!40000 ALTER TABLE `role_common_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_metrics`
--

DROP TABLE IF EXISTS `role_metrics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_metrics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `role_responsibility_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_metrics`
--

LOCK TABLES `role_metrics` WRITE;
/*!40000 ALTER TABLE `role_metrics` DISABLE KEYS */;
INSERT INTO `role_metrics` VALUES (3,2,3,'R1',1,'2026-06-15 04:00:10','2026-06-15 04:00:10'),(4,2,3,'R2',1,'2026-06-15 04:00:10','2026-06-15 04:00:10'),(5,4,4,'Measurement Metrics 1',1,'2026-07-06 01:39:27','2026-07-06 01:39:27'),(6,4,4,'Measurement Metrics 2',1,'2026-07-06 01:39:27','2026-07-06 01:39:27'),(7,9,5,'hhhhh',1,'2026-09-09 07:43:31','2026-09-09 07:43:31'),(8,9,5,'mm',1,'2026-09-09 07:43:31','2026-09-09 07:43:31');
/*!40000 ALTER TABLE `role_metrics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_permissions` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `sub_menu_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_responsibilities`
--

DROP TABLE IF EXISTS `role_responsibilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `role_responsibilities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_role_type_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_responsibilities`
--

LOCK TABLES `role_responsibilities` WRITE;
/*!40000 ALTER TABLE `role_responsibilities` DISABLE KEYS */;
INSERT INTO `role_responsibilities` VALUES (1,2,2,'Founder (BUSINESS OWNER )','<ul><li><strong>Management</strong> – To create clarity and performance acceleration of people in their business to reach desired business growth goals</li><li><strong>Marketing</strong> -To ensure consistency in marketing activities that generate qualified leads for the business</li><li><strong>Sales</strong> -To ensure sales activity is done to meet enough number of customers, which will help in generating revenue for the business and create positive cash flow</li><li><strong>Operations</strong> -To ensure time, cost, and quality elements are managed while de</li></ul>',1,'2026-05-27 01:30:33','2026-05-27 01:30:50'),(2,2,3,'As PRODUCT MANAGER','<ul><li>Manage Product milestones&nbsp;</li><li>Plan the next version of the product along with the team and people&nbsp;</li><li>Make sure the delivery of the project maintains the quality and standard ( Make sure by communicating with the Team and the responsibility holders )&nbsp;&nbsp;</li><li>&nbsp;Make sure the delivery is aligned with time and expectations</li><li>Take part in meetings&nbsp;</li></ul>',1,'2026-05-27 01:31:32','2026-05-27 01:31:32'),(3,2,1,'SALES EXECUTIVE','<p>As SALES EXECUTIVE&nbsp;</p><ul><li>Process the leads for the company&nbsp;</li><li>New sales meeting in a week&nbsp;</li><li>Convert Leads to customers&nbsp;</li><li>Make sure the product runs as per the document</li><li>Communicate with Customer&nbsp;</li><li>Manage Project milestones&nbsp;</li><li>Make sure the delivery of the project maintains the quality and standard ( Make sure by communicating with the Team and the responsibility holders )&nbsp;&nbsp;</li><li>Make sure the delivery is aligned with time and expectations</li><li>Take part in meetings&nbsp;&nbsp;</li></ul>',1,'2026-05-28 05:04:38','2026-05-28 05:04:38'),(4,4,4,'Responsibility Test',NULL,1,'2026-07-06 01:39:27','2026-07-06 01:39:27'),(5,9,5,'Company Technical Evolution',NULL,1,'2026-09-09 07:43:31','2026-09-09 07:43:31');
/*!40000 ALTER TABLE `role_responsibilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `role_name` tinytext NOT NULL,
  `created_by` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for active, 0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,0,'CEO (Chief Executive Officer)',0,1,'2024-10-23 01:22:15','2024-10-23 01:22:15'),(2,0,'CTO (Chief Technology Officer) ',0,1,'2024-10-23 01:22:15','2024-10-23 01:22:15'),(3,0,'HRO (Human Resource Officer)',0,1,'2024-10-23 01:22:15','2024-10-23 01:22:15'),(4,0,'PM (Project Manager) ',0,1,'2024-10-23 01:22:15','2024-10-23 01:22:15'),(5,0,'TL (Team Lead)',0,1,'2024-10-23 01:22:15','2024-10-23 01:22:15'),(6,0,'Dev (Developer )',0,1,'2024-10-23 01:22:15','2024-10-23 01:22:15'),(9,2,'CTO',0,1,'2026-04-13 05:17:57','2026-04-13 05:17:57');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_types`
--

DROP TABLE IF EXISTS `service_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `key_name` varchar(255) DEFAULT NULL,
  `other_name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_types`
--

LOCK TABLES `service_types` WRITE;
/*!40000 ALTER TABLE `service_types` DISABLE KEYS */;
INSERT INTO `service_types` VALUES (1,'Project','project',NULL,0,'2025-12-29 07:56:53','2026-04-10 04:58:10'),(2,'Project','project','project',1,'2025-12-29 07:56:53','2026-04-10 04:58:54'),(3,'Product','project','product',1,'2025-12-29 07:56:53','2026-04-10 04:59:02'),(4,'Hosting','hosting',NULL,1,'2025-12-29 07:56:53','2025-12-29 07:57:00');
/*!40000 ALTER TABLE `service_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `service_type_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,2,'ZABINGO SOFTWARES 2',NULL,2,1,'2026-04-08 01:53:17','2026-04-08 01:53:47'),(2,2,'ccxdcdfscvd',NULL,4,1,'2026-04-08 01:56:51','2026-04-08 01:56:51');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `key_name` varchar(255) NOT NULL,
  `value` varchar(255) NOT NULL,
  `type` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'Software Name','software_name','Syncora',1,1,'2024-07-09 07:05:54','2026-04-06 07:06:31');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `skills`
--

DROP TABLE IF EXISTS `skills`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `skills` (
  `skill_id` int(11) NOT NULL AUTO_INCREMENT,
  `skill_name` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '1 - for active , 0 - for inactive',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`skill_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `skills`
--

LOCK TABLES `skills` WRITE;
/*!40000 ALTER TABLE `skills` DISABLE KEYS */;
INSERT INTO `skills` VALUES (2,'Communication ,Leadership,Team Management,Negotiation , Personal organization ,Risk Management',1,'2018-11-11 02:36:02'),(3,'Minimum of 7yrs industry finance ,Willingness to get involved in all aspects of the finance role ,team player and knowledge in accounting software',1,'2018-11-30 10:31:57'),(4,'java',1,'2018-12-06 13:03:28'),(5,'vbbn',1,'2018-12-06 13:08:58'),(6,'test',1,'2018-12-10 06:00:59'),(7,'djfgbh,eiurtiue,xvs,jdhfjdshvb,ueygufygdse,jehvjwevb,bcxvjsvdfsjhfd',1,'2018-12-06 13:09:39'),(8,'djfcjksbdf,ieurh,xkjcbvn,kdgbff,nbvcnxscbv',1,'2018-12-06 13:10:01');
/*!40000 ALTER TABLE `skills` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `social_media_platforms`
--

DROP TABLE IF EXISTS `social_media_platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `social_media_platforms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_media_platforms`
--

LOCK TABLES `social_media_platforms` WRITE;
/*!40000 ALTER TABLE `social_media_platforms` DISABLE KEYS */;
INSERT INTO `social_media_platforms` VALUES (1,NULL,'Facebook',NULL,1,'2026-08-09 02:51:52','2026-08-09 02:51:52'),(2,NULL,'Instagram',NULL,1,'2026-08-09 02:52:05','2026-08-09 02:52:05'),(3,NULL,'YouTube',NULL,1,'2026-08-09 02:53:19','2026-08-09 02:53:19'),(4,NULL,'X',NULL,1,'2026-08-09 02:53:37','2026-08-09 02:53:37'),(5,NULL,'Pinterest',NULL,1,'2026-08-09 02:53:59','2026-08-09 02:53:59'),(6,NULL,'LinkedIn',NULL,1,'2026-08-09 02:54:10','2026-08-09 02:54:10'),(7,NULL,'WhatsApp',NULL,1,'2026-08-09 02:54:30','2026-08-09 02:54:30'),(8,NULL,'Telegram',NULL,1,'2026-08-09 02:58:23','2026-08-09 02:58:23'),(9,NULL,'Discord',NULL,1,'2026-08-09 02:58:33','2026-08-09 02:58:33'),(10,NULL,'Signal',NULL,1,'2026-08-09 02:58:46','2026-08-09 02:58:46'),(11,NULL,'Quora',NULL,1,'2026-08-09 02:59:13','2026-08-09 02:59:13'),(12,NULL,'Medium',NULL,1,'2026-08-09 02:59:23','2026-08-09 02:59:23'),(13,NULL,'ShareChat',NULL,1,'2026-08-09 03:00:01','2026-08-09 03:00:01'),(14,NULL,'Moj',NULL,1,'2026-08-09 03:00:16','2026-08-09 03:00:16'),(15,NULL,'Josh',NULL,1,'2026-08-09 03:00:28','2026-08-09 03:00:28'),(16,NULL,'Chingari',NULL,1,'2026-08-09 03:00:42','2026-08-09 03:00:42');
/*!40000 ALTER TABLE `social_media_platforms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `states`
--

DROP TABLE IF EXISTS `states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `states` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `country_id` int(11) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4122 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `states`
--

LOCK TABLES `states` WRITE;
/*!40000 ALTER TABLE `states` DISABLE KEYS */;
INSERT INTO `states` VALUES (1,'Andaman and Nicobar Islands',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2,'Andhra Pradesh',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3,'Arunachal Pradesh',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4,'Assam',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(5,'Bihar',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(6,'Chandigarh',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(7,'Chhattisgarh',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(8,'Dadra and Nagar Haveli',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(9,'Daman and Diu',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(10,'Delhi',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(11,'Goa',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(12,'Gujarat',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(13,'Haryana',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(14,'Himachal Pradesh',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(15,'Jammu and Kashmir',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(16,'Jharkhand',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(17,'Karnataka',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(18,'Kenmore',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(19,'Kerala',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(20,'Lakshadweep',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(21,'Madhya Pradesh',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(22,'Maharashtra',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(23,'Manipur',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(24,'Meghalaya',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(25,'Mizoram',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(26,'Nagaland',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(27,'Narora',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(28,'Natwar',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(29,'Odisha',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(30,'Paschim Medinipur',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(31,'Pondicherry',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(32,'Punjab',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(33,'Rajasthan',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(34,'Sikkim',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(35,'Tamil Nadu',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(36,'Telangana',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(37,'Tripura',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(38,'Uttar Pradesh',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(39,'Uttarakhand',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(40,'Vaishali',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(41,'West Bengal',101,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(42,'Badakhshan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(43,'Badgis',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(44,'Baglan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(45,'Balkh',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(46,'Bamiyan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(47,'Farah',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(48,'Faryab',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(49,'Gawr',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(50,'Gazni',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(51,'Herat',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(52,'Hilmand',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(53,'Jawzjan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(54,'Kabul',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(55,'Kapisa',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(56,'Khawst',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(57,'Kunar',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(58,'Lagman',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(59,'Lawghar',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(60,'Nangarhar',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(61,'Nimruz',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(62,'Nuristan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(63,'Paktika',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(64,'Paktiya',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(65,'Parwan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(66,'Qandahar',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(67,'Qunduz',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(68,'Samangan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(69,'Sar-e Pul',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(70,'Takhar',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(71,'Uruzgan',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(72,'Wardag',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(73,'Zabul',1,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(74,'Berat',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(75,'Bulqize',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(76,'Delvine',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(77,'Devoll',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(78,'Dibre',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(79,'Durres',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(80,'Elbasan',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(81,'Fier',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(82,'Gjirokaster',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(83,'Gramsh',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(84,'Has',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(85,'Kavaje',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(86,'Kolonje',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(87,'Korce',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(88,'Kruje',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(89,'Kucove',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(90,'Kukes',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(91,'Kurbin',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(92,'Lezhe',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(93,'Librazhd',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(94,'Lushnje',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(95,'Mallakaster',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(96,'Malsi e Madhe',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(97,'Mat',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(98,'Mirdite',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(99,'Peqin',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(100,'Permet',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(101,'Pogradec',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(102,'Puke',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(103,'Sarande',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(104,'Shkoder',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(105,'Skrapar',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(106,'Tepelene',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(107,'Tirane',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(108,'Tropoje',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(109,'Vlore',2,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(110,'\'Ayn Daflah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(111,'\'Ayn Tamushanat',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(112,'Adrar',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(113,'Algiers',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(114,'Annabah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(115,'Bashshar',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(116,'Batnah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(117,'Bijayah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(118,'Biskrah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(119,'Blidah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(120,'Buirah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(121,'Bumardas',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(122,'Burj Bu Arririj',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(123,'Ghalizan',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(124,'Ghardayah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(125,'Ilizi',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(126,'Jijili',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(127,'Jilfah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(128,'Khanshalah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(129,'Masilah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(130,'Midyah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(131,'Milah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(132,'Muaskar',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(133,'Mustaghanam',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(134,'Naama',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(135,'Oran',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(136,'Ouargla',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(137,'Qalmah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(138,'Qustantinah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(139,'Sakikdah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(140,'Satif',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(141,'Sayda\'',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(142,'Sidi ban-al-\'Abbas',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(143,'Suq Ahras',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(144,'Tamanghasat',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(145,'Tibazah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(146,'Tibissah',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(147,'Tilimsan',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(148,'Tinduf',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(149,'Tisamsilt',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(150,'Tiyarat',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(151,'Tizi Wazu',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(152,'Umm-al-Bawaghi',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(153,'Wahran',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(154,'Warqla',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(155,'Wilaya d Alger',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(156,'Wilaya de Bejaia',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(157,'Wilaya de Constantine',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(158,'al-Aghwat',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(159,'al-Bayadh',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(160,'al-Jaza\'ir',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(161,'al-Wad',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(162,'ash-Shalif',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(163,'at-Tarif',3,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(164,'Eastern',4,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(165,'Manu\'a',4,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(166,'Swains Island',4,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(167,'Western',4,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(168,'Andorra la Vella',5,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(169,'Canillo',5,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(170,'Encamp',5,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(171,'La Massana',5,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(172,'Les Escaldes',5,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(173,'Ordino',5,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(174,'Sant Julia de Loria',5,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(175,'Bengo',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(176,'Benguela',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(177,'Bie',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(178,'Cabinda',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(179,'Cunene',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(180,'Huambo',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(181,'Huila',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(182,'Kuando-Kubango',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(183,'Kwanza Norte',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(184,'Kwanza Sul',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(185,'Luanda',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(186,'Lunda Norte',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(187,'Lunda Sul',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(188,'Malanje',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(189,'Moxico',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(190,'Namibe',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(191,'Uige',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(192,'Zaire',6,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(193,'Other Provinces',7,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(194,'Sector claimed by Argentina/Ch',8,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(195,'Sector claimed by Argentina/UK',8,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(196,'Sector claimed by Australia',8,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(197,'Sector claimed by France',8,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(198,'Sector claimed by New Zealand',8,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(199,'Sector claimed by Norway',8,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(200,'Unclaimed Sector',8,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(201,'Barbuda',9,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(202,'Saint George',9,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(203,'Saint John',9,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(204,'Saint Mary',9,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(205,'Saint Paul',9,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(206,'Saint Peter',9,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(207,'Saint Philip',9,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(208,'Buenos Aires',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(209,'Catamarca',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(210,'Chaco',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(211,'Chubut',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(212,'Cordoba',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(213,'Corrientes',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(214,'Distrito Federal',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(215,'Entre Rios',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(216,'Formosa',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(217,'Jujuy',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(218,'La Pampa',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(219,'La Rioja',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(220,'Mendoza',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(221,'Misiones',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(222,'Neuquen',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(223,'Rio Negro',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(224,'Salta',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(225,'San Juan',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(226,'San Luis',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(227,'Santa Cruz',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(228,'Santa Fe',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(229,'Santiago del Estero',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(230,'Tierra del Fuego',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(231,'Tucuman',10,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(232,'Aragatsotn',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(233,'Ararat',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(234,'Armavir',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(235,'Gegharkunik',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(236,'Kotaik',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(237,'Lori',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(238,'Shirak',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(239,'Stepanakert',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(240,'Syunik',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(241,'Tavush',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(242,'Vayots Dzor',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(243,'Yerevan',11,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(244,'Aruba',12,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(245,'Auckland',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(246,'Australian Capital Territory',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(247,'Balgowlah',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(248,'Balmain',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(249,'Bankstown',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(250,'Baulkham Hills',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(251,'Bonnet Bay',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(252,'Camberwell',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(253,'Carole Park',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(254,'Castle Hill',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(255,'Caulfield',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(256,'Chatswood',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(257,'Cheltenham',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(258,'Cherrybrook',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(259,'Clayton',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(260,'Collingwood',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(261,'Frenchs Forest',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(262,'Hawthorn',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(263,'Jannnali',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(264,'Knoxfield',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(265,'Melbourne',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(266,'New South Wales',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(267,'Northern Territory',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(268,'Perth',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(269,'Queensland',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(270,'South Australia',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(271,'Tasmania',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(272,'Templestowe',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(273,'Victoria',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(274,'Werribee south',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(275,'Western Australia',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(276,'Wheeler',13,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(277,'Bundesland Salzburg',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(278,'Bundesland Steiermark',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(279,'Bundesland Tirol',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(280,'Burgenland',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(281,'Carinthia',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(282,'Karnten',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(283,'Liezen',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(284,'Lower Austria',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(285,'Niederosterreich',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(286,'Oberosterreich',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(287,'Salzburg',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(288,'Schleswig-Holstein',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(289,'Steiermark',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(290,'Styria',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(291,'Tirol',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(292,'Upper Austria',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(293,'Vorarlberg',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(294,'Wien',14,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(295,'Abseron',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(296,'Baki Sahari',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(297,'Ganca',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(298,'Ganja',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(299,'Kalbacar',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(300,'Lankaran',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(301,'Mil-Qarabax',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(302,'Mugan-Salyan',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(303,'Nagorni-Qarabax',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(304,'Naxcivan',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(305,'Priaraks',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(306,'Qazax',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(307,'Saki',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(308,'Sirvan',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(309,'Xacmaz',15,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(310,'Abaco',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(311,'Acklins Island',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(312,'Andros',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(313,'Berry Islands',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(314,'Biminis',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(315,'Cat Island',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(316,'Crooked Island',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(317,'Eleuthera',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(318,'Exuma and Cays',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(319,'Grand Bahama',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(320,'Inagua Islands',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(321,'Long Island',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(322,'Mayaguana',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(323,'New Providence',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(324,'Ragged Island',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(325,'Rum Cay',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(326,'San Salvador',16,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(327,'\'Isa',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(328,'Badiyah',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(329,'Hidd',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(330,'Jidd Hafs',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(331,'Mahama',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(332,'Manama',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(333,'Sitrah',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(334,'al-Manamah',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(335,'al-Muharraq',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(336,'ar-Rifa\'a',17,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(337,'Bagar Hat',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(338,'Bandarban',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(339,'Barguna',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(340,'Barisal',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(341,'Bhola',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(342,'Bogora',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(343,'Brahman Bariya',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(344,'Chandpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(345,'Chattagam',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(346,'Chittagong Division',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(347,'Chuadanga',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(348,'Dhaka',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(349,'Dinajpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(350,'Faridpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(351,'Feni',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(352,'Gaybanda',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(353,'Gazipur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(354,'Gopalganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(355,'Habiganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(356,'Jaipur Hat',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(357,'Jamalpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(358,'Jessor',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(359,'Jhalakati',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(360,'Jhanaydah',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(361,'Khagrachhari',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(362,'Khulna',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(363,'Kishorganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(364,'Koks Bazar',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(365,'Komilla',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(366,'Kurigram',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(367,'Kushtiya',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(368,'Lakshmipur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(369,'Lalmanir Hat',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(370,'Madaripur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(371,'Magura',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(372,'Maimansingh',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(373,'Manikganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(374,'Maulvi Bazar',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(375,'Meherpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(376,'Munshiganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(377,'Naral',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(378,'Narayanganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(379,'Narsingdi',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(380,'Nator',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(381,'Naugaon',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(382,'Nawabganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(383,'Netrakona',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(384,'Nilphamari',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(385,'Noakhali',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(386,'Pabna',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(387,'Panchagarh',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(388,'Patuakhali',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(389,'Pirojpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(390,'Rajbari',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(391,'Rajshahi',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(392,'Rangamati',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(393,'Rangpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(394,'Satkhira',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(395,'Shariatpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(396,'Sherpur',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(397,'Silhat',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(398,'Sirajganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(399,'Sunamganj',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(400,'Tangayal',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(401,'Thakurgaon',18,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(402,'Christ Church',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(403,'Saint Andrew',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(404,'Saint George',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(405,'Saint James',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(406,'Saint John',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(407,'Saint Joseph',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(408,'Saint Lucy',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(409,'Saint Michael',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(410,'Saint Peter',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(411,'Saint Philip',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(412,'Saint Thomas',19,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(413,'Brest',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(414,'Homjel\'',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(415,'Hrodna',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(416,'Mahiljow',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(417,'Mahilyowskaya Voblasts',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(418,'Minsk',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(419,'Minskaja Voblasts\'',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(420,'Petrik',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(421,'Vicebsk',20,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(422,'Antwerpen',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(423,'Berchem',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(424,'Brabant',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(425,'Brabant Wallon',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(426,'Brussel',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(427,'East Flanders',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(428,'Hainaut',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(429,'Liege',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(430,'Limburg',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(431,'Luxembourg',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(432,'Namur',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(433,'Ontario',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(434,'Oost-Vlaanderen',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(435,'Provincie Brabant',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(436,'Vlaams-Brabant',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(437,'Wallonne',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(438,'West-Vlaanderen',21,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(439,'Belize',22,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(440,'Cayo',22,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(441,'Corozal',22,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(442,'Orange Walk',22,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(443,'Stann Creek',22,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(444,'Toledo',22,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(445,'Alibori',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(446,'Atacora',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(447,'Atlantique',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(448,'Borgou',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(449,'Collines',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(450,'Couffo',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(451,'Donga',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(452,'Littoral',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(453,'Mono',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(454,'Oueme',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(455,'Plateau',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(456,'Zou',23,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(457,'Hamilton',24,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(458,'Saint George',24,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(459,'Bumthang',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(460,'Chhukha',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(461,'Chirang',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(462,'Daga',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(463,'Geylegphug',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(464,'Ha',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(465,'Lhuntshi',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(466,'Mongar',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(467,'Pemagatsel',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(468,'Punakha',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(469,'Rinpung',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(470,'Samchi',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(471,'Samdrup Jongkhar',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(472,'Shemgang',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(473,'Tashigang',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(474,'Timphu',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(475,'Tongsa',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(476,'Wangdiphodrang',25,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(477,'Beni',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(478,'Chuquisaca',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(479,'Cochabamba',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(480,'La Paz',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(481,'Oruro',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(482,'Pando',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(483,'Potosi',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(484,'Santa Cruz',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(485,'Tarija',26,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(486,'Federacija Bosna i Hercegovina',27,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(487,'Republika Srpska',27,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(488,'Central Bobonong',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(489,'Central Boteti',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(490,'Central Mahalapye',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(491,'Central Serowe-Palapye',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(492,'Central Tutume',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(493,'Chobe',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(494,'Francistown',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(495,'Gaborone',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(496,'Ghanzi',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(497,'Jwaneng',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(498,'Kgalagadi North',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(499,'Kgalagadi South',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(500,'Kgatleng',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(501,'Kweneng',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(502,'Lobatse',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(503,'Ngamiland',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(504,'Ngwaketse',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(505,'North East',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(506,'Okavango',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(507,'Orapa',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(508,'Selibe Phikwe',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(509,'South East',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(510,'Sowa',28,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(511,'Bouvet Island',29,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(512,'Acre',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(513,'Alagoas',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(514,'Amapa',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(515,'Amazonas',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(516,'Bahia',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(517,'Ceara',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(518,'Distrito Federal',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(519,'Espirito Santo',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(520,'Estado de Sao Paulo',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(521,'Goias',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(522,'Maranhao',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(523,'Mato Grosso',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(524,'Mato Grosso do Sul',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(525,'Minas Gerais',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(526,'Para',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(527,'Paraiba',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(528,'Parana',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(529,'Pernambuco',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(530,'Piaui',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(531,'Rio Grande do Norte',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(532,'Rio Grande do Sul',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(533,'Rio de Janeiro',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(534,'Rondonia',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(535,'Roraima',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(536,'Santa Catarina',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(537,'Sao Paulo',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(538,'Sergipe',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(539,'Tocantins',30,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(540,'British Indian Ocean Territory',31,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(541,'Belait',32,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(542,'Brunei-Muara',32,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(543,'Temburong',32,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(544,'Tutong',32,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(545,'Blagoevgrad',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(546,'Burgas',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(547,'Dobrich',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(548,'Gabrovo',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(549,'Haskovo',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(550,'Jambol',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(551,'Kardzhali',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(552,'Kjustendil',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(553,'Lovech',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(554,'Montana',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(555,'Oblast Sofiya-Grad',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(556,'Pazardzhik',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(557,'Pernik',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(558,'Pleven',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(559,'Plovdiv',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(560,'Razgrad',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(561,'Ruse',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(562,'Shumen',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(563,'Silistra',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(564,'Sliven',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(565,'Smoljan',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(566,'Sofija grad',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(567,'Sofijska oblast',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(568,'Stara Zagora',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(569,'Targovishte',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(570,'Varna',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(571,'Veliko Tarnovo',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(572,'Vidin',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(573,'Vraca',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(574,'Yablaniza',33,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(575,'Bale',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(576,'Bam',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(577,'Bazega',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(578,'Bougouriba',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(579,'Boulgou',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(580,'Boulkiemde',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(581,'Comoe',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(582,'Ganzourgou',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(583,'Gnagna',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(584,'Gourma',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(585,'Houet',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(586,'Ioba',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(587,'Kadiogo',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(588,'Kenedougou',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(589,'Komandjari',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(590,'Kompienga',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(591,'Kossi',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(592,'Kouritenga',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(593,'Kourweogo',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(594,'Leraba',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(595,'Mouhoun',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(596,'Nahouri',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(597,'Namentenga',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(598,'Noumbiel',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(599,'Oubritenga',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(600,'Oudalan',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(601,'Passore',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(602,'Poni',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(603,'Sanguie',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(604,'Sanmatenga',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(605,'Seno',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(606,'Sissili',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(607,'Soum',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(608,'Sourou',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(609,'Tapoa',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(610,'Tuy',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(611,'Yatenga',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(612,'Zondoma',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(613,'Zoundweogo',34,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(614,'Bubanza',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(615,'Bujumbura',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(616,'Bururi',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(617,'Cankuzo',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(618,'Cibitoke',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(619,'Gitega',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(620,'Karuzi',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(621,'Kayanza',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(622,'Kirundo',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(623,'Makamba',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(624,'Muramvya',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(625,'Muyinga',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(626,'Ngozi',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(627,'Rutana',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(628,'Ruyigi',35,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(629,'Banteay Mean Chey',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(630,'Bat Dambang',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(631,'Kampong Cham',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(632,'Kampong Chhnang',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(633,'Kampong Spoeu',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(634,'Kampong Thum',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(635,'Kampot',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(636,'Kandal',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(637,'Kaoh Kong',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(638,'Kracheh',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(639,'Krong Kaeb',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(640,'Krong Pailin',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(641,'Krong Preah Sihanouk',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(642,'Mondol Kiri',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(643,'Otdar Mean Chey',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(644,'Phnum Penh',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(645,'Pousat',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(646,'Preah Vihear',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(647,'Prey Veaeng',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(648,'Rotanak Kiri',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(649,'Siem Reab',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(650,'Stueng Traeng',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(651,'Svay Rieng',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(652,'Takaev',36,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(653,'Adamaoua',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(654,'Centre',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(655,'Est',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(656,'Littoral',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(657,'Nord',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(658,'Nord Extreme',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(659,'Nordouest',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(660,'Ouest',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(661,'Sud',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(662,'Sudouest',37,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(663,'Alberta',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(664,'British Columbia',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(665,'Manitoba',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(666,'New Brunswick',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(667,'Newfoundland and Labrador',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(668,'Northwest Territories',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(669,'Nova Scotia',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(670,'Nunavut',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(671,'Ontario',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(672,'Prince Edward Island',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(673,'Quebec',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(674,'Saskatchewan',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(675,'Yukon',38,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(676,'Boavista',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(677,'Brava',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(678,'Fogo',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(679,'Maio',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(680,'Sal',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(681,'Santo Antao',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(682,'Sao Nicolau',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(683,'Sao Tiago',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(684,'Sao Vicente',39,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(685,'Grand Cayman',40,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(686,'Bamingui-Bangoran',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(687,'Bangui',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(688,'Basse-Kotto',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(689,'Haut-Mbomou',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(690,'Haute-Kotto',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(691,'Kemo',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(692,'Lobaye',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(693,'Mambere-Kadei',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(694,'Mbomou',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(695,'Nana-Gribizi',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(696,'Nana-Mambere',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(697,'Ombella Mpoko',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(698,'Ouaka',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(699,'Ouham',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(700,'Ouham-Pende',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(701,'Sangha-Mbaere',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(702,'Vakaga',41,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(703,'Batha',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(704,'Biltine',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(705,'Bourkou-Ennedi-Tibesti',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(706,'Chari-Baguirmi',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(707,'Guera',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(708,'Kanem',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(709,'Lac',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(710,'Logone Occidental',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(711,'Logone Oriental',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(712,'Mayo-Kebbi',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(713,'Moyen-Chari',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(714,'Ouaddai',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(715,'Salamat',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(716,'Tandjile',42,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(717,'Aisen',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(718,'Antofagasta',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(719,'Araucania',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(720,'Atacama',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(721,'Bio Bio',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(722,'Coquimbo',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(723,'Libertador General Bernardo O\'',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(724,'Los Lagos',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(725,'Magellanes',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(726,'Maule',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(727,'Metropolitana',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(728,'Metropolitana de Santiago',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(729,'Tarapaca',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(730,'Valparaiso',43,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(731,'Anhui',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(734,'Aomen',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(735,'Beijing',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(736,'Beijing Shi',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(737,'Chongqing',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(738,'Fujian',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(740,'Gansu',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(741,'Guangdong',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(743,'Guangxi',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(744,'Guizhou',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(745,'Hainan',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(746,'Hebei',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(747,'Heilongjiang',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(748,'Henan',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(749,'Hubei',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(750,'Hunan',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(751,'Jiangsu',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(753,'Jiangxi',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(754,'Jilin',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(755,'Liaoning',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(757,'Nei Monggol',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(758,'Ningxia Hui',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(759,'Qinghai',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(760,'Shaanxi',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(761,'Shandong',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(763,'Shanghai',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(764,'Shanxi',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(765,'Sichuan',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(766,'Tianjin',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(767,'Xianggang',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(768,'Xinjiang',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(769,'Xizang',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(770,'Yunnan',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(771,'Zhejiang',44,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(773,'Christmas Island',45,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(774,'Cocos (Keeling) Islands',46,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(775,'Amazonas',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(776,'Antioquia',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(777,'Arauca',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(778,'Atlantico',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(779,'Bogota',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(780,'Bolivar',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(781,'Boyaca',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(782,'Caldas',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(783,'Caqueta',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(784,'Casanare',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(785,'Cauca',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(786,'Cesar',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(787,'Choco',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(788,'Cordoba',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(789,'Cundinamarca',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(790,'Guainia',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(791,'Guaviare',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(792,'Huila',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(793,'La Guajira',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(794,'Magdalena',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(795,'Meta',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(796,'Narino',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(797,'Norte de Santander',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(798,'Putumayo',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(799,'Quindio',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(800,'Risaralda',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(801,'San Andres y Providencia',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(802,'Santander',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(803,'Sucre',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(804,'Tolima',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(805,'Valle del Cauca',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(806,'Vaupes',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(807,'Vichada',47,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(808,'Mwali',48,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(809,'Njazidja',48,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(810,'Nzwani',48,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(811,'Bouenza',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(812,'Brazzaville',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(813,'Cuvette',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(814,'Kouilou',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(815,'Lekoumou',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(816,'Likouala',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(817,'Niari',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(818,'Plateaux',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(819,'Pool',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(820,'Sangha',49,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(821,'Bandundu',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(822,'Bas-Congo',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(823,'Equateur',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(824,'Haut-Congo',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(825,'Kasai-Occidental',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(826,'Kasai-Oriental',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(827,'Katanga',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(828,'Kinshasa',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(829,'Maniema',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(830,'Nord-Kivu',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(831,'Sud-Kivu',50,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(832,'Aitutaki',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(833,'Atiu',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(834,'Mangaia',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(835,'Manihiki',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(836,'Mauke',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(837,'Mitiaro',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(838,'Nassau',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(839,'Pukapuka',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(840,'Rakahanga',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(841,'Rarotonga',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(842,'Tongareva',51,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(843,'Alajuela',52,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(844,'Cartago',52,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(845,'Guanacaste',52,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(846,'Heredia',52,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(847,'Limon',52,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(848,'Puntarenas',52,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(849,'San Jose',52,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(850,'Abidjan',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(851,'Agneby',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(852,'Bafing',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(853,'Denguele',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(854,'Dix-huit Montagnes',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(855,'Fromager',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(856,'Haut-Sassandra',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(857,'Lacs',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(858,'Lagunes',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(859,'Marahoue',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(860,'Moyen-Cavally',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(861,'Moyen-Comoe',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(862,'N\'zi-Comoe',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(863,'Sassandra',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(864,'Savanes',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(865,'Sud-Bandama',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(866,'Sud-Comoe',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(867,'Vallee du Bandama',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(868,'Worodougou',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(869,'Zanzan',53,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(870,'Bjelovar-Bilogora',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(871,'Dubrovnik-Neretva',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(872,'Grad Zagreb',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(873,'Istra',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(874,'Karlovac',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(875,'Koprivnica-Krizhevci',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(876,'Krapina-Zagorje',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(877,'Lika-Senj',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(878,'Medhimurje',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(879,'Medimurska Zupanija',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(880,'Osijek-Baranja',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(881,'Osjecko-Baranjska Zupanija',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(882,'Pozhega-Slavonija',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(883,'Primorje-Gorski Kotar',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(884,'Shibenik-Knin',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(885,'Sisak-Moslavina',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(886,'Slavonski Brod-Posavina',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(887,'Split-Dalmacija',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(888,'Varazhdin',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(889,'Virovitica-Podravina',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(890,'Vukovar-Srijem',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(891,'Zadar',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(892,'Zagreb',54,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(893,'Camaguey',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(894,'Ciego de Avila',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(895,'Cienfuegos',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(896,'Ciudad de la Habana',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(897,'Granma',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(898,'Guantanamo',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(899,'Habana',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(900,'Holguin',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(901,'Isla de la Juventud',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(902,'La Habana',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(903,'Las Tunas',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(904,'Matanzas',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(905,'Pinar del Rio',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(906,'Sancti Spiritus',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(907,'Santiago de Cuba',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(908,'Villa Clara',55,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(909,'Government controlled area',56,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(910,'Limassol',56,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(911,'Nicosia District',56,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(912,'Paphos',56,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(913,'Turkish controlled area',56,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(914,'Central Bohemian',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(915,'Frycovice',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(916,'Jihocesky Kraj',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(917,'Jihochesky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(918,'Jihomoravsky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(919,'Karlovarsky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(920,'Klecany',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(921,'Kralovehradecky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(922,'Liberecky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(923,'Lipov',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(924,'Moravskoslezsky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(925,'Olomoucky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(926,'Olomoucky Kraj',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(927,'Pardubicky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(928,'Plzensky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(929,'Praha',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(930,'Rajhrad',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(931,'Smirice',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(932,'South Moravian',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(933,'Straz nad Nisou',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(934,'Stredochesky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(935,'Unicov',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(936,'Ustecky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(937,'Valletta',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(938,'Velesin',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(939,'Vysochina',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(940,'Zlinsky',57,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(941,'Arhus',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(942,'Bornholm',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(943,'Frederiksborg',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(944,'Fyn',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(945,'Hovedstaden',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(946,'Kobenhavn',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(947,'Kobenhavns Amt',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(948,'Kobenhavns Kommune',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(949,'Nordjylland',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(950,'Ribe',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(951,'Ringkobing',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(952,'Roervig',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(953,'Roskilde',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(954,'Roslev',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(955,'Sjaelland',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(956,'Soeborg',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(957,'Sonderjylland',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(958,'Storstrom',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(959,'Syddanmark',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(960,'Toelloese',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(961,'Vejle',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(962,'Vestsjalland',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(963,'Viborg',58,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(964,'\'Ali Sabih',59,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(965,'Dikhil',59,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(966,'Jibuti',59,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(967,'Tajurah',59,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(968,'Ubuk',59,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(969,'Saint Andrew',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(970,'Saint David',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(971,'Saint George',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(972,'Saint John',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(973,'Saint Joseph',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(974,'Saint Luke',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(975,'Saint Mark',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(976,'Saint Patrick',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(977,'Saint Paul',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(978,'Saint Peter',60,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(979,'Azua',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(980,'Bahoruco',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(981,'Barahona',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(982,'Dajabon',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(983,'Distrito Nacional',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(984,'Duarte',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(985,'El Seybo',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(986,'Elias Pina',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(987,'Espaillat',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(988,'Hato Mayor',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(989,'Independencia',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(990,'La Altagracia',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(991,'La Romana',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(992,'La Vega',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(993,'Maria Trinidad Sanchez',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(994,'Monsenor Nouel',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(995,'Monte Cristi',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(996,'Monte Plata',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(997,'Pedernales',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(998,'Peravia',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(999,'Puerto Plata',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1000,'Salcedo',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1001,'Samana',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1002,'San Cristobal',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1003,'San Juan',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1004,'San Pedro de Macoris',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1005,'Sanchez Ramirez',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1006,'Santiago',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1007,'Santiago Rodriguez',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1008,'Valverde',61,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1009,'Aileu',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1010,'Ainaro',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1011,'Ambeno',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1012,'Baucau',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1013,'Bobonaro',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1014,'Cova Lima',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1015,'Dili',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1016,'Ermera',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1017,'Lautem',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1018,'Liquica',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1019,'Manatuto',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1020,'Manufahi',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1021,'Viqueque',62,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1022,'Azuay',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1023,'Bolivar',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1024,'Canar',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1025,'Carchi',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1026,'Chimborazo',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1027,'Cotopaxi',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1028,'El Oro',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1029,'Esmeraldas',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1030,'Galapagos',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1031,'Guayas',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1032,'Imbabura',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1033,'Loja',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1034,'Los Rios',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1035,'Manabi',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1036,'Morona Santiago',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1037,'Napo',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1038,'Orellana',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1039,'Pastaza',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1040,'Pichincha',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1041,'Sucumbios',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1042,'Tungurahua',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1043,'Zamora Chinchipe',63,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1044,'Aswan',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1045,'Asyut',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1046,'Bani Suwayf',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1047,'Bur Sa\'id',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1048,'Cairo',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1049,'Dumyat',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1050,'Kafr-ash-Shaykh',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1051,'Matruh',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1052,'Muhafazat ad Daqahliyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1053,'Muhafazat al Fayyum',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1054,'Muhafazat al Gharbiyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1055,'Muhafazat al Iskandariyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1056,'Muhafazat al Qahirah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1057,'Qina',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1058,'Sawhaj',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1059,'Sina al-Janubiyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1060,'Sina ash-Shamaliyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1061,'ad-Daqahliyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1062,'al-Bahr-al-Ahmar',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1063,'al-Buhayrah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1064,'al-Fayyum',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1065,'al-Gharbiyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1066,'al-Iskandariyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1067,'al-Ismailiyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1068,'al-Jizah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1069,'al-Minufiyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1070,'al-Minya',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1071,'al-Qahira',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1072,'al-Qalyubiyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1073,'al-Uqsur',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1074,'al-Wadi al-Jadid',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1075,'as-Suways',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1076,'ash-Sharqiyah',64,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1077,'Ahuachapan',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1078,'Cabanas',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1079,'Chalatenango',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1080,'Cuscatlan',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1081,'La Libertad',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1082,'La Paz',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1083,'La Union',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1084,'Morazan',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1085,'San Miguel',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1086,'San Salvador',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1087,'San Vicente',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1088,'Santa Ana',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1089,'Sonsonate',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1090,'Usulutan',65,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1091,'Annobon',66,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1092,'Bioko Norte',66,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1093,'Bioko Sur',66,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1094,'Centro Sur',66,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1095,'Kie-Ntem',66,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1096,'Litoral',66,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1097,'Wele-Nzas',66,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1098,'Anseba',67,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1099,'Debub',67,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1100,'Debub-Keih-Bahri',67,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1101,'Gash-Barka',67,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1102,'Maekel',67,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1103,'Semien-Keih-Bahri',67,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1104,'Harju',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1105,'Hiiu',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1106,'Ida-Viru',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1107,'Jarva',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1108,'Jogeva',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1109,'Laane',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1110,'Laane-Viru',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1111,'Parnu',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1112,'Polva',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1113,'Rapla',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1114,'Saare',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1115,'Tartu',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1116,'Valga',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1117,'Viljandi',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1118,'Voru',68,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1119,'Addis Abeba',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1120,'Afar',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1121,'Amhara',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1122,'Benishangul',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1123,'Diredawa',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1124,'Gambella',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1125,'Harar',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1126,'Jigjiga',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1127,'Mekele',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1128,'Oromia',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1129,'Somali',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1130,'Southern',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1131,'Tigray',69,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1132,'Christmas Island',70,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1133,'Cocos Islands',70,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1134,'Coral Sea Islands',70,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1135,'Falkland Islands',71,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1136,'South Georgia',71,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1137,'Klaksvik',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1138,'Nor ara Eysturoy',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1139,'Nor oy',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1140,'Sandoy',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1141,'Streymoy',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1142,'Su uroy',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1143,'Sy ra Eysturoy',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1144,'Torshavn',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1145,'Vaga',72,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1146,'Central',73,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1147,'Eastern',73,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1148,'Northern',73,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1149,'South Pacific',73,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1150,'Western',73,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1151,'Ahvenanmaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1152,'Etela-Karjala',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1153,'Etela-Pohjanmaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1154,'Etela-Savo',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1155,'Etela-Suomen Laani',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1156,'Ita-Suomen Laani',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1157,'Ita-Uusimaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1158,'Kainuu',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1159,'Kanta-Hame',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1160,'Keski-Pohjanmaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1161,'Keski-Suomi',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1162,'Kymenlaakso',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1163,'Lansi-Suomen Laani',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1164,'Lappi',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1165,'Northern Savonia',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1166,'Ostrobothnia',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1167,'Oulun Laani',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1168,'Paijat-Hame',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1169,'Pirkanmaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1170,'Pohjanmaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1171,'Pohjois-Karjala',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1172,'Pohjois-Pohjanmaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1173,'Pohjois-Savo',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1174,'Saarijarvi',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1175,'Satakunta',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1176,'Southern Savonia',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1177,'Tavastia Proper',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1178,'Uleaborgs Lan',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1179,'Uusimaa',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1180,'Varsinais-Suomi',74,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1181,'Ain',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1182,'Aisne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1183,'Albi Le Sequestre',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1184,'Allier',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1185,'Alpes-Cote dAzur',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1186,'Alpes-Maritimes',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1187,'Alpes-de-Haute-Provence',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1188,'Alsace',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1189,'Aquitaine',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1190,'Ardeche',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1191,'Ardennes',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1192,'Ariege',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1193,'Aube',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1194,'Aude',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1195,'Auvergne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1196,'Aveyron',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1197,'Bas-Rhin',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1198,'Basse-Normandie',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1199,'Bouches-du-Rhone',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1200,'Bourgogne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1201,'Bretagne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1202,'Brittany',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1203,'Burgundy',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1204,'Calvados',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1205,'Cantal',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1206,'Cedex',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1207,'Centre',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1208,'Charente',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1209,'Charente-Maritime',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1210,'Cher',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1211,'Correze',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1212,'Corse-du-Sud',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1213,'Cote-d\'Or',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1214,'Cotes-d\'Armor',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1215,'Creuse',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1216,'Crolles',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1217,'Deux-Sevres',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1218,'Dordogne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1219,'Doubs',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1220,'Drome',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1221,'Essonne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1222,'Eure',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1223,'Eure-et-Loir',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1224,'Feucherolles',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1225,'Finistere',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1226,'Franche-Comte',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1227,'Gard',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1228,'Gers',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1229,'Gironde',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1230,'Haut-Rhin',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1231,'Haute-Corse',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1232,'Haute-Garonne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1233,'Haute-Loire',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1234,'Haute-Marne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1235,'Haute-Saone',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1236,'Haute-Savoie',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1237,'Haute-Vienne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1238,'Hautes-Alpes',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1239,'Hautes-Pyrenees',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1240,'Hauts-de-Seine',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1241,'Herault',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1242,'Ile-de-France',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1243,'Ille-et-Vilaine',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1244,'Indre',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1245,'Indre-et-Loire',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1246,'Isere',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1247,'Jura',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1248,'Klagenfurt',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1249,'Landes',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1250,'Languedoc-Roussillon',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1251,'Larcay',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1252,'Le Castellet',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1253,'Le Creusot',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1254,'Limousin',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1255,'Loir-et-Cher',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1256,'Loire',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1257,'Loire-Atlantique',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1258,'Loiret',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1259,'Lorraine',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1260,'Lot',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1261,'Lot-et-Garonne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1262,'Lower Normandy',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1263,'Lozere',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1264,'Maine-et-Loire',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1265,'Manche',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1266,'Marne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1267,'Mayenne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1268,'Meurthe-et-Moselle',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1269,'Meuse',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1270,'Midi-Pyrenees',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1271,'Morbihan',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1272,'Moselle',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1273,'Nievre',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1274,'Nord',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1275,'Nord-Pas-de-Calais',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1276,'Oise',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1277,'Orne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1278,'Paris',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1279,'Pas-de-Calais',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1280,'Pays de la Loire',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1281,'Pays-de-la-Loire',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1282,'Picardy',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1283,'Puy-de-Dome',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1284,'Pyrenees-Atlantiques',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1285,'Pyrenees-Orientales',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1286,'Quelmes',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1287,'Rhone',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1288,'Rhone-Alpes',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1289,'Saint Ouen',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1290,'Saint Viatre',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1291,'Saone-et-Loire',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1292,'Sarthe',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1293,'Savoie',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1294,'Seine-Maritime',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1295,'Seine-Saint-Denis',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1296,'Seine-et-Marne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1297,'Somme',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1298,'Sophia Antipolis',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1299,'Souvans',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1300,'Tarn',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1301,'Tarn-et-Garonne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1302,'Territoire de Belfort',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1303,'Treignac',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1304,'Upper Normandy',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1305,'Val-d\'Oise',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1306,'Val-de-Marne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1307,'Var',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1308,'Vaucluse',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1309,'Vellise',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1310,'Vendee',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1311,'Vienne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1312,'Vosges',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1313,'Yonne',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1314,'Yvelines',75,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1315,'Cayenne',76,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1316,'Saint-Laurent-du-Maroni',76,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1317,'Iles du Vent',77,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1318,'Iles sous le Vent',77,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1319,'Marquesas',77,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1320,'Tuamotu',77,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1321,'Tubuai',77,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1322,'Amsterdam',78,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1323,'Crozet Islands',78,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1324,'Kerguelen',78,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1325,'Estuaire',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1326,'Haut-Ogooue',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1327,'Moyen-Ogooue',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1328,'Ngounie',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1329,'Nyanga',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1330,'Ogooue-Ivindo',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1331,'Ogooue-Lolo',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1332,'Ogooue-Maritime',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1333,'Woleu-Ntem',79,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1334,'Banjul',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1335,'Basse',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1336,'Brikama',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1337,'Janjanbureh',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1338,'Kanifing',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1339,'Kerewan',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1340,'Kuntaur',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1341,'Mansakonko',80,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1342,'Abhasia',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1343,'Ajaria',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1344,'Guria',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1345,'Imereti',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1346,'Kaheti',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1347,'Kvemo Kartli',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1348,'Mcheta-Mtianeti',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1349,'Racha',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1350,'Samagrelo-Zemo Svaneti',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1351,'Samche-Zhavaheti',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1352,'Shida Kartli',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1353,'Tbilisi',81,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1354,'Auvergne',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1355,'Baden-Wurttemberg',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1356,'Bavaria',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1357,'Bayern',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1358,'Beilstein Wurtt',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1359,'Berlin',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1360,'Brandenburg',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1361,'Bremen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1362,'Dreisbach',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1363,'Freistaat Bayern',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1364,'Hamburg',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1365,'Hannover',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1366,'Heroldstatt',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1367,'Hessen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1368,'Kortenberg',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1369,'Laasdorf',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1370,'Land Baden-Wurttemberg',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1371,'Land Bayern',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1372,'Land Brandenburg',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1373,'Land Hessen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1374,'Land Mecklenburg-Vorpommern',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1375,'Land Nordrhein-Westfalen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1376,'Land Rheinland-Pfalz',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1377,'Land Sachsen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1378,'Land Sachsen-Anhalt',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1379,'Land Thuringen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1380,'Lower Saxony',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1381,'Mecklenburg-Vorpommern',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1382,'Mulfingen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1383,'Munich',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1384,'Neubeuern',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1385,'Niedersachsen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1386,'Noord-Holland',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1387,'Nordrhein-Westfalen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1388,'North Rhine-Westphalia',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1389,'Osterode',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1390,'Rheinland-Pfalz',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1391,'Rhineland-Palatinate',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1392,'Saarland',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1393,'Sachsen',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1394,'Sachsen-Anhalt',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1395,'Saxony',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1396,'Schleswig-Holstein',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1397,'Thuringia',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1398,'Webling',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1399,'Weinstrabe',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1400,'schlobborn',82,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1401,'Ashanti',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1402,'Brong-Ahafo',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1403,'Central',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1404,'Eastern',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1405,'Greater Accra',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1406,'Northern',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1407,'Upper East',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1408,'Upper West',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1409,'Volta',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1410,'Western',83,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1411,'Gibraltar',84,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1412,'Acharnes',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1413,'Ahaia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1414,'Aitolia kai Akarnania',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1415,'Argolis',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1416,'Arkadia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1417,'Arta',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1418,'Attica',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1419,'Attiki',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1420,'Ayion Oros',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1421,'Crete',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1422,'Dodekanisos',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1423,'Drama',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1424,'Evia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1425,'Evritania',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1426,'Evros',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1427,'Evvoia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1428,'Florina',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1429,'Fokis',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1430,'Fthiotis',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1431,'Grevena',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1432,'Halandri',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1433,'Halkidiki',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1434,'Hania',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1435,'Heraklion',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1436,'Hios',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1437,'Ilia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1438,'Imathia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1439,'Ioannina',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1440,'Iraklion',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1441,'Karditsa',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1442,'Kastoria',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1443,'Kavala',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1444,'Kefallinia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1445,'Kerkira',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1446,'Kiklades',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1447,'Kilkis',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1448,'Korinthia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1449,'Kozani',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1450,'Lakonia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1451,'Larisa',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1452,'Lasithi',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1453,'Lesvos',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1454,'Levkas',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1455,'Magnisia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1456,'Messinia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1457,'Nomos Attikis',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1458,'Nomos Zakynthou',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1459,'Pella',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1460,'Pieria',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1461,'Piraios',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1462,'Preveza',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1463,'Rethimni',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1464,'Rodopi',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1465,'Samos',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1466,'Serrai',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1467,'Thesprotia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1468,'Thessaloniki',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1469,'Trikala',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1470,'Voiotia',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1471,'West Greece',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1472,'Xanthi',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1473,'Zakinthos',85,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1474,'Aasiaat',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1475,'Ammassalik',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1476,'Illoqqortoormiut',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1477,'Ilulissat',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1478,'Ivittuut',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1479,'Kangaatsiaq',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1480,'Maniitsoq',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1481,'Nanortalik',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1482,'Narsaq',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1483,'Nuuk',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1484,'Paamiut',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1485,'Qaanaaq',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1486,'Qaqortoq',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1487,'Qasigiannguit',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1488,'Qeqertarsuaq',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1489,'Sisimiut',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1490,'Udenfor kommunal inddeling',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1491,'Upernavik',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1492,'Uummannaq',86,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1493,'Carriacou-Petite Martinique',87,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1494,'Saint Andrew',87,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1495,'Saint Davids',87,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1496,'Saint George\'s',87,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1497,'Saint John',87,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1498,'Saint Mark',87,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1499,'Saint Patrick',87,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1500,'Basse-Terre',88,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1501,'Grande-Terre',88,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1502,'Iles des Saintes',88,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1503,'La Desirade',88,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1504,'Marie-Galante',88,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1505,'Saint Barthelemy',88,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1506,'Saint Martin',88,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1507,'Agana Heights',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1508,'Agat',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1509,'Barrigada',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1510,'Chalan-Pago-Ordot',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1511,'Dededo',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1512,'Hagatna',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1513,'Inarajan',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1514,'Mangilao',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1515,'Merizo',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1516,'Mongmong-Toto-Maite',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1517,'Santa Rita',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1518,'Sinajana',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1519,'Talofofo',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1520,'Tamuning',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1521,'Yigo',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1522,'Yona',89,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1523,'Alta Verapaz',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1524,'Baja Verapaz',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1525,'Chimaltenango',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1526,'Chiquimula',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1527,'El Progreso',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1528,'Escuintla',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1529,'Guatemala',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1530,'Huehuetenango',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1531,'Izabal',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1532,'Jalapa',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1533,'Jutiapa',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1534,'Peten',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1535,'Quezaltenango',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1536,'Quiche',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1537,'Retalhuleu',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1538,'Sacatepequez',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1539,'San Marcos',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1540,'Santa Rosa',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1541,'Solola',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1542,'Suchitepequez',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1543,'Totonicapan',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1544,'Zacapa',90,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1545,'Alderney',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1546,'Castel',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1547,'Forest',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1548,'Saint Andrew',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1549,'Saint Martin',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1550,'Saint Peter Port',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1551,'Saint Pierre du Bois',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1552,'Saint Sampson',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1553,'Saint Saviour',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1554,'Sark',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1555,'Torteval',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1556,'Vale',91,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1557,'Beyla',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1558,'Boffa',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1559,'Boke',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1560,'Conakry',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1561,'Coyah',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1562,'Dabola',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1563,'Dalaba',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1564,'Dinguiraye',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1565,'Faranah',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1566,'Forecariah',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1567,'Fria',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1568,'Gaoual',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1569,'Gueckedou',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1570,'Kankan',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1571,'Kerouane',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1572,'Kindia',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1573,'Kissidougou',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1574,'Koubia',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1575,'Koundara',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1576,'Kouroussa',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1577,'Labe',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1578,'Lola',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1579,'Macenta',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1580,'Mali',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1581,'Mamou',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1582,'Mandiana',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1583,'Nzerekore',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1584,'Pita',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1585,'Siguiri',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1586,'Telimele',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1587,'Tougue',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1588,'Yomou',92,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1589,'Bafata',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1590,'Bissau',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1591,'Bolama',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1592,'Cacheu',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1593,'Gabu',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1594,'Oio',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1595,'Quinara',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1596,'Tombali',93,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1597,'Barima-Waini',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1598,'Cuyuni-Mazaruni',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1599,'Demerara-Mahaica',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1600,'East Berbice-Corentyne',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1601,'Essequibo Islands-West Demerar',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1602,'Mahaica-Berbice',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1603,'Pomeroon-Supenaam',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1604,'Potaro-Siparuni',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1605,'Upper Demerara-Berbice',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1606,'Upper Takutu-Upper Essequibo',94,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1607,'Artibonite',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1608,'Centre',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1609,'Grand\'Anse',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1610,'Nord',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1611,'Nord-Est',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1612,'Nord-Ouest',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1613,'Ouest',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1614,'Sud',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1615,'Sud-Est',95,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1616,'Heard and McDonald Islands',96,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1617,'Atlantida',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1618,'Choluteca',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1619,'Colon',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1620,'Comayagua',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1621,'Copan',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1622,'Cortes',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1623,'Distrito Central',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1624,'El Paraiso',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1625,'Francisco Morazan',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1626,'Gracias a Dios',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1627,'Intibuca',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1628,'Islas de la Bahia',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1629,'La Paz',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1630,'Lempira',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1631,'Ocotepeque',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1632,'Olancho',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1633,'Santa Barbara',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1634,'Valle',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1635,'Yoro',97,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1636,'Hong Kong',98,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1637,'Bacs-Kiskun',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1638,'Baranya',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1639,'Bekes',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1640,'Borsod-Abauj-Zemplen',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1641,'Budapest',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1642,'Csongrad',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1643,'Fejer',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1644,'Gyor-Moson-Sopron',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1645,'Hajdu-Bihar',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1646,'Heves',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1647,'Jasz-Nagykun-Szolnok',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1648,'Komarom-Esztergom',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1649,'Nograd',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1650,'Pest',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1651,'Somogy',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1652,'Szabolcs-Szatmar-Bereg',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1653,'Tolna',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1654,'Vas',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1655,'Veszprem',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1656,'Zala',99,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1657,'Austurland',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1658,'Gullbringusysla',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1659,'Hofu borgarsva i',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1660,'Nor urland eystra',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1661,'Nor urland vestra',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1662,'Su urland',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1663,'Su urnes',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1664,'Vestfir ir',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1665,'Vesturland',100,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1666,'Aceh',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1667,'Bali',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1668,'Bangka-Belitung',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1669,'Banten',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1670,'Bengkulu',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1671,'Gandaria',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1672,'Gorontalo',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1673,'Jakarta',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1674,'Jambi',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1675,'Jawa Barat',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1676,'Jawa Tengah',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1677,'Jawa Timur',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1678,'Kalimantan Barat',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1679,'Kalimantan Selatan',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1680,'Kalimantan Tengah',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1681,'Kalimantan Timur',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1682,'Kendal',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1683,'Lampung',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1684,'Maluku',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1685,'Maluku Utara',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1686,'Nusa Tenggara Barat',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1687,'Nusa Tenggara Timur',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1688,'Papua',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1689,'Riau',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1690,'Riau Kepulauan',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1691,'Solo',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1692,'Sulawesi Selatan',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1693,'Sulawesi Tengah',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1694,'Sulawesi Tenggara',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1695,'Sulawesi Utara',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1696,'Sumatera Barat',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1697,'Sumatera Selatan',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1698,'Sumatera Utara',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1699,'Yogyakarta',102,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1700,'Ardabil',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1701,'Azarbayjan-e Bakhtari',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1702,'Azarbayjan-e Khavari',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1703,'Bushehr',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1704,'Chahar Mahal-e Bakhtiari',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1705,'Esfahan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1706,'Fars',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1707,'Gilan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1708,'Golestan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1709,'Hamadan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1710,'Hormozgan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1711,'Ilam',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1712,'Kerman',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1713,'Kermanshah',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1714,'Khorasan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1715,'Khuzestan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1716,'Kohgiluyeh-e Boyerahmad',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1717,'Kordestan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1718,'Lorestan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1719,'Markazi',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1720,'Mazandaran',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1721,'Ostan-e Esfahan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1722,'Qazvin',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1723,'Qom',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1724,'Semnan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1725,'Sistan-e Baluchestan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1726,'Tehran',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1727,'Yazd',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1728,'Zanjan',103,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1729,'Babil',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1730,'Baghdad',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1731,'Dahuk',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1732,'Dhi Qar',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1733,'Diyala',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1734,'Erbil',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1735,'Irbil',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1736,'Karbala',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1737,'Kurdistan',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1738,'Maysan',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1739,'Ninawa',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1740,'Salah-ad-Din',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1741,'Wasit',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1742,'al-Anbar',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1743,'al-Basrah',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1744,'al-Muthanna',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1745,'al-Qadisiyah',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1746,'an-Najaf',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1747,'as-Sulaymaniyah',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1748,'at-Ta\'mim',104,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1749,'Armagh',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1750,'Carlow',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1751,'Cavan',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1752,'Clare',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1753,'Cork',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1754,'Donegal',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1755,'Dublin',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1756,'Galway',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1757,'Kerry',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1758,'Kildare',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1759,'Kilkenny',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1760,'Laois',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1761,'Leinster',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1762,'Leitrim',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1763,'Limerick',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1764,'Loch Garman',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1765,'Longford',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1766,'Louth',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1767,'Mayo',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1768,'Meath',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1769,'Monaghan',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1770,'Offaly',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1771,'Roscommon',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1772,'Sligo',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1773,'Tipperary North Riding',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1774,'Tipperary South Riding',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1775,'Ulster',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1776,'Waterford',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1777,'Westmeath',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1778,'Wexford',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1779,'Wicklow',105,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1780,'Beit Hanania',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1781,'Ben Gurion Airport',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1782,'Bethlehem',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1783,'Caesarea',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1784,'Centre',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1785,'Gaza',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1786,'Hadaron',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1787,'Haifa District',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1788,'Hamerkaz',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1789,'Hazafon',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1790,'Hebron',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1791,'Jaffa',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1792,'Jerusalem',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1793,'Khefa',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1794,'Kiryat Yam',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1795,'Lower Galilee',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1796,'Qalqilya',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1797,'Talme Elazar',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1798,'Tel Aviv',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1799,'Tsafon',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1800,'Umm El Fahem',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1801,'Yerushalayim',106,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1802,'Abruzzi',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1803,'Abruzzo',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1804,'Agrigento',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1805,'Alessandria',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1806,'Ancona',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1807,'Arezzo',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1808,'Ascoli Piceno',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1809,'Asti',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1810,'Avellino',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1811,'Bari',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1812,'Basilicata',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1813,'Belluno',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1814,'Benevento',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1815,'Bergamo',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1816,'Biella',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1817,'Bologna',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1818,'Bolzano',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1819,'Brescia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1820,'Brindisi',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1821,'Calabria',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1822,'Campania',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1823,'Cartoceto',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1824,'Caserta',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1825,'Catania',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1826,'Chieti',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1827,'Como',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1828,'Cosenza',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1829,'Cremona',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1830,'Cuneo',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1831,'Emilia-Romagna',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1832,'Ferrara',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1833,'Firenze',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1834,'Florence',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1835,'Forli-Cesena ',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1836,'Friuli-Venezia Giulia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1837,'Frosinone',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1838,'Genoa',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1839,'Gorizia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1840,'L\'Aquila',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1841,'Lazio',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1842,'Lecce',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1843,'Lecco',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1845,'Liguria',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1846,'Lodi',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1847,'Lombardia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1848,'Lombardy',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1849,'Macerata',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1850,'Mantova',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1851,'Marche',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1852,'Messina',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1853,'Milan',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1854,'Modena',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1855,'Molise',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1856,'Molteno',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1857,'Montenegro',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1858,'Monza and Brianza',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1859,'Naples',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1860,'Novara',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1861,'Padova',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1862,'Parma',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1863,'Pavia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1864,'Perugia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1865,'Pesaro-Urbino',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1866,'Piacenza',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1867,'Piedmont',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1868,'Piemonte',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1869,'Pisa',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1870,'Pordenone',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1871,'Potenza',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1872,'Puglia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1873,'Reggio Emilia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1874,'Rimini',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1875,'Roma',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1876,'Salerno',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1877,'Sardegna',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1878,'Sassari',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1879,'Savona',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1880,'Sicilia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1881,'Siena',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1882,'Sondrio',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1883,'South Tyrol',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1884,'Taranto',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1885,'Teramo',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1886,'Torino',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1887,'Toscana',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1888,'Trapani',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1889,'Trentino-Alto Adige',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1890,'Trento',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1891,'Treviso',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1892,'Udine',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1893,'Umbria',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1894,'Valle d\'Aosta',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1895,'Varese',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1896,'Veneto',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1897,'Venezia',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1898,'Verbano-Cusio-Ossola',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1899,'Vercelli',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1900,'Verona',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1901,'Vicenza',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1902,'Viterbo',107,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1903,'Buxoro Viloyati',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1904,'Clarendon',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1905,'Hanover',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1906,'Kingston',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1907,'Manchester',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1908,'Portland',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1909,'Saint Andrews',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1910,'Saint Ann',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1911,'Saint Catherine',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1912,'Saint Elizabeth',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1913,'Saint James',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1914,'Saint Mary',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1915,'Saint Thomas',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1916,'Trelawney',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1917,'Westmoreland',108,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1918,'Aichi',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1919,'Akita',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1920,'Aomori',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1921,'Chiba',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1922,'Ehime',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1923,'Fukui',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1924,'Fukuoka',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1925,'Fukushima',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1926,'Gifu',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1927,'Gumma',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1928,'Hiroshima',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1929,'Hokkaido',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1930,'Hyogo',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1931,'Ibaraki',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1932,'Ishikawa',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1933,'Iwate',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1934,'Kagawa',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1935,'Kagoshima',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1936,'Kanagawa',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1937,'Kanto',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1938,'Kochi',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1939,'Kumamoto',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1940,'Kyoto',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1941,'Mie',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1942,'Miyagi',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1943,'Miyazaki',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1944,'Nagano',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1945,'Nagasaki',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1946,'Nara',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1947,'Niigata',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1948,'Oita',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1949,'Okayama',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1950,'Okinawa',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1951,'Osaka',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1952,'Saga',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1953,'Saitama',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1954,'Shiga',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1955,'Shimane',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1956,'Shizuoka',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1957,'Tochigi',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1958,'Tokushima',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1959,'Tokyo',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1960,'Tottori',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1961,'Toyama',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1962,'Wakayama',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1963,'Yamagata',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1964,'Yamaguchi',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1965,'Yamanashi',109,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1966,'Grouville',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1967,'Saint Brelade',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1968,'Saint Clement',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1969,'Saint Helier',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1970,'Saint John',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1971,'Saint Lawrence',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1972,'Saint Martin',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1973,'Saint Mary',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1974,'Saint Peter',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1975,'Saint Saviour',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1976,'Trinity',110,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1977,'\'Ajlun',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1978,'Amman',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1979,'Irbid',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1980,'Jarash',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1981,'Ma\'an',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1982,'Madaba',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1983,'al-\'Aqabah',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1984,'al-Balqa\'',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1985,'al-Karak',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1986,'al-Mafraq',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1987,'at-Tafilah',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1988,'az-Zarqa\'',111,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1989,'Akmecet',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1990,'Akmola',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1991,'Aktobe',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1992,'Almati',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1993,'Atirau',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1994,'Batis Kazakstan',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1995,'Burlinsky Region',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1996,'Karagandi',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1997,'Kostanay',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1998,'Mankistau',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(1999,'Ontustik Kazakstan',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2000,'Pavlodar',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2001,'Sigis Kazakstan',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2002,'Soltustik Kazakstan',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2003,'Taraz',112,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2004,'Central',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2005,'Coast',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2006,'Eastern',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2007,'Nairobi',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2008,'North Eastern',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2009,'Nyanza',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2010,'Rift Valley',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2011,'Western',113,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2012,'Abaiang',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2013,'Abemana',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2014,'Aranuka',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2015,'Arorae',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2016,'Banaba',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2017,'Beru',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2018,'Butaritari',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2019,'Kiritimati',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2020,'Kuria',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2021,'Maiana',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2022,'Makin',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2023,'Marakei',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2024,'Nikunau',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2025,'Nonouti',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2026,'Onotoa',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2027,'Phoenix Islands',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2028,'Tabiteuea North',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2029,'Tabiteuea South',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2030,'Tabuaeran',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2031,'Tamana',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2032,'Tarawa North',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2033,'Tarawa South',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2034,'Teraina',114,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2035,'Chagangdo',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2036,'Hamgyeongbukto',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2037,'Hamgyeongnamdo',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2038,'Hwanghaebukto',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2039,'Hwanghaenamdo',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2040,'Kaeseong',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2041,'Kangweon',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2042,'Nampo',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2043,'Pyeonganbukto',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2044,'Pyeongannamdo',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2045,'Pyeongyang',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2046,'Yanggang',115,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2047,'Busan',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2048,'Cheju',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2049,'Chollabuk',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2050,'Chollanam',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2051,'Chungbuk',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2052,'Chungcheongbuk',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2053,'Chungcheongnam',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2054,'Chungnam',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2055,'Daegu',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2056,'Gangwon-do',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2057,'Goyang-si',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2058,'Gyeonggi-do',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2059,'Gyeongsang ',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2060,'Gyeongsangnam-do',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2061,'Incheon',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2062,'Jeju-Si',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2063,'Jeonbuk',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2064,'Kangweon',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2065,'Kwangju',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2066,'Kyeonggi',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2067,'Kyeongsangbuk',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2068,'Kyeongsangnam',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2069,'Kyonggi-do',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2070,'Kyungbuk-Do',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2071,'Kyunggi-Do',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2072,'Kyunggi-do',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2073,'Pusan',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2074,'Seoul',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2075,'Sudogwon',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2076,'Taegu',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2077,'Taejeon',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2078,'Taejon-gwangyoksi',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2079,'Ulsan',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2080,'Wonju',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2081,'gwangyoksi',116,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2082,'Al Asimah',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2083,'Hawalli',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2084,'Mishref',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2085,'Qadesiya',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2086,'Safat',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2087,'Salmiya',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2088,'al-Ahmadi',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2089,'al-Farwaniyah',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2090,'al-Jahra',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2091,'al-Kuwayt',117,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2092,'Batken',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2093,'Bishkek',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2094,'Chui',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2095,'Issyk-Kul',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2096,'Jalal-Abad',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2097,'Naryn',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2098,'Osh',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2099,'Talas',118,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2100,'Attopu',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2101,'Bokeo',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2102,'Bolikhamsay',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2103,'Champasak',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2104,'Houaphanh',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2105,'Khammouane',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2106,'Luang Nam Tha',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2107,'Luang Prabang',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2108,'Oudomxay',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2109,'Phongsaly',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2110,'Saravan',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2111,'Savannakhet',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2112,'Sekong',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2113,'Viangchan Prefecture',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2114,'Viangchan Province',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2115,'Xaignabury',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2116,'Xiang Khuang',119,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2117,'Aizkraukles',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2118,'Aluksnes',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2119,'Balvu',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2120,'Bauskas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2121,'Cesu',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2122,'Daugavpils',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2123,'Daugavpils City',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2124,'Dobeles',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2125,'Gulbenes',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2126,'Jekabspils',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2127,'Jelgava',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2128,'Jelgavas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2129,'Jurmala City',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2130,'Kraslavas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2131,'Kuldigas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2132,'Liepaja',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2133,'Liepajas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2134,'Limbazhu',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2135,'Ludzas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2136,'Madonas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2137,'Ogres',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2138,'Preilu',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2139,'Rezekne',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2140,'Rezeknes',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2141,'Riga',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2142,'Rigas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2143,'Saldus',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2144,'Talsu',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2145,'Tukuma',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2146,'Valkas',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2147,'Valmieras',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2148,'Ventspils',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2149,'Ventspils City',120,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2150,'Beirut',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2151,'Jabal Lubnan',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2152,'Mohafazat Liban-Nord',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2153,'Mohafazat Mont-Liban',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2154,'Sidon',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2155,'al-Biqa',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2156,'al-Janub',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2157,'an-Nabatiyah',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2158,'ash-Shamal',121,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2159,'Berea',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2160,'Butha-Buthe',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2161,'Leribe',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2162,'Mafeteng',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2163,'Maseru',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2164,'Mohale\'s Hoek',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2165,'Mokhotlong',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2166,'Qacha\'s Nek',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2167,'Quthing',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2168,'Thaba-Tseka',122,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2169,'Bomi',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2170,'Bong',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2171,'Grand Bassa',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2172,'Grand Cape Mount',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2173,'Grand Gedeh',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2174,'Loffa',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2175,'Margibi',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2176,'Maryland and Grand Kru',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2177,'Montserrado',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2178,'Nimba',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2179,'Rivercess',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2180,'Sinoe',123,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2181,'Ajdabiya',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2182,'Fezzan',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2183,'Banghazi',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2184,'Darnah',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2185,'Ghadamis',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2186,'Gharyan',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2187,'Misratah',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2188,'Murzuq',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2189,'Sabha',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2190,'Sawfajjin',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2191,'Surt',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2192,'Tarabulus',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2193,'Tarhunah',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2194,'Tripolitania',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2195,'Tubruq',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2196,'Yafran',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2197,'Zlitan',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2198,'al-\'Aziziyah',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2199,'al-Fatih',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2200,'al-Jabal al Akhdar',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2201,'al-Jufrah',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2202,'al-Khums',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2203,'al-Kufrah',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2204,'an-Nuqat al-Khams',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2205,'ash-Shati\'',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2206,'az-Zawiyah',124,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2207,'Balzers',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2208,'Eschen',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2209,'Gamprin',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2210,'Mauren',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2211,'Planken',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2212,'Ruggell',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2213,'Schaan',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2214,'Schellenberg',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2215,'Triesen',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2216,'Triesenberg',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2217,'Vaduz',125,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2218,'Alytaus',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2219,'Anyksciai',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2220,'Kauno',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2221,'Klaipedos',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2222,'Marijampoles',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2223,'Panevezhio',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2224,'Panevezys',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2225,'Shiauliu',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2226,'Taurages',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2227,'Telshiu',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2228,'Telsiai',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2229,'Utenos',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2230,'Vilniaus',126,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2231,'Capellen',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2232,'Clervaux',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2233,'Diekirch',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2234,'Echternach',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2235,'Esch-sur-Alzette',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2236,'Grevenmacher',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2237,'Luxembourg',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2238,'Mersch',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2239,'Redange',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2240,'Remich',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2241,'Vianden',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2242,'Wiltz',127,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2243,'Macau',128,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2244,'Berovo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2245,'Bitola',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2246,'Brod',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2247,'Debar',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2248,'Delchevo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2249,'Demir Hisar',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2250,'Gevgelija',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2251,'Gostivar',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2252,'Kavadarci',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2253,'Kichevo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2254,'Kochani',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2255,'Kratovo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2256,'Kriva Palanka',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2257,'Krushevo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2258,'Kumanovo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2259,'Negotino',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2260,'Ohrid',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2261,'Prilep',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2262,'Probishtip',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2263,'Radovish',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2264,'Resen',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2265,'Shtip',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2266,'Skopje',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2267,'Struga',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2268,'Strumica',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2269,'Sveti Nikole',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2270,'Tetovo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2271,'Valandovo',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2272,'Veles',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2273,'Vinica',129,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2274,'Antananarivo',130,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2275,'Antsiranana',130,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2276,'Fianarantsoa',130,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2277,'Mahajanga',130,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2278,'Toamasina',130,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2279,'Toliary',130,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2280,'Balaka',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2281,'Blantyre City',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2282,'Chikwawa',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2283,'Chiradzulu',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2284,'Chitipa',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2285,'Dedza',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2286,'Dowa',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2287,'Karonga',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2288,'Kasungu',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2289,'Lilongwe City',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2290,'Machinga',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2291,'Mangochi',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2292,'Mchinji',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2293,'Mulanje',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2294,'Mwanza',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2295,'Mzimba',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2296,'Mzuzu City',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2297,'Nkhata Bay',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2298,'Nkhotakota',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2299,'Nsanje',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2300,'Ntcheu',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2301,'Ntchisi',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2302,'Phalombe',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2303,'Rumphi',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2304,'Salima',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2305,'Thyolo',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2306,'Zomba Municipality',131,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2307,'Johor',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2308,'Kedah',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2309,'Kelantan',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2310,'Kuala Lumpur',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2311,'Labuan',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2312,'Melaka',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2313,'Negeri Johor',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2314,'Negeri Sembilan',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2315,'Pahang',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2316,'Penang',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2317,'Perak',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2318,'Perlis',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2319,'Pulau Pinang',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2320,'Sabah',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2321,'Sarawak',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2322,'Selangor',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2323,'Sembilan',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2324,'Terengganu',132,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2325,'Alif Alif',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2326,'Alif Dhaal',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2327,'Baa',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2328,'Dhaal',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2329,'Faaf',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2330,'Gaaf Alif',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2331,'Gaaf Dhaal',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2332,'Ghaviyani',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2333,'Haa Alif',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2334,'Haa Dhaal',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2335,'Kaaf',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2336,'Laam',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2337,'Lhaviyani',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2338,'Male',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2339,'Miim',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2340,'Nuun',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2341,'Raa',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2342,'Shaviyani',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2343,'Siin',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2344,'Thaa',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2345,'Vaav',133,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2346,'Bamako',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2347,'Gao',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2348,'Kayes',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2349,'Kidal',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2350,'Koulikoro',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2351,'Mopti',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2352,'Segou',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2353,'Sikasso',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2354,'Tombouctou',134,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2355,'Gozo and Comino',135,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2356,'Inner Harbour',135,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2357,'Northern',135,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2358,'Outer Harbour',135,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2359,'South Eastern',135,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2360,'Valletta',135,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2361,'Western',135,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2362,'Castletown',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2363,'Douglas',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2364,'Laxey',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2365,'Onchan',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2366,'Peel',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2367,'Port Erin',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2368,'Port Saint Mary',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2369,'Ramsey',136,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2370,'Ailinlaplap',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2371,'Ailuk',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2372,'Arno',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2373,'Aur',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2374,'Bikini',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2375,'Ebon',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2376,'Enewetak',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2377,'Jabat',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2378,'Jaluit',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2379,'Kili',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2380,'Kwajalein',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2381,'Lae',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2382,'Lib',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2383,'Likiep',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2384,'Majuro',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2385,'Maloelap',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2386,'Mejit',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2387,'Mili',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2388,'Namorik',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2389,'Namu',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2390,'Rongelap',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2391,'Ujae',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2392,'Utrik',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2393,'Wotho',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2394,'Wotje',137,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2395,'Fort-de-France',138,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2396,'La Trinite',138,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2397,'Le Marin',138,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2398,'Saint-Pierre',138,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2399,'Adrar',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2400,'Assaba',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2401,'Brakna',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2402,'Dhakhlat Nawadibu',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2403,'Hudh-al-Gharbi',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2404,'Hudh-ash-Sharqi',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2405,'Inshiri',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2406,'Nawakshut',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2407,'Qidimagha',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2408,'Qurqul',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2409,'Taqant',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2410,'Tiris Zammur',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2411,'Trarza',139,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2412,'Black River',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2413,'Eau Coulee',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2414,'Flacq',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2415,'Floreal',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2416,'Grand Port',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2417,'Moka',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2418,'Pamplempousses',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2419,'Plaines Wilhelm',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2420,'Port Louis',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2421,'Riviere du Rempart',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2422,'Rodrigues',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2423,'Rose Hill',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2424,'Savanne',140,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2425,'Mayotte',141,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2426,'Pamanzi',141,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2427,'Aguascalientes',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2428,'Baja California',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2429,'Baja California Sur',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2430,'Campeche',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2431,'Chiapas',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2432,'Chihuahua',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2433,'Coahuila',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2434,'Colima',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2435,'Distrito Federal',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2436,'Durango',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2437,'Estado de Mexico',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2438,'Guanajuato',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2439,'Guerrero',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2440,'Hidalgo',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2441,'Jalisco',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2442,'Mexico',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2443,'Michoacan',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2444,'Morelos',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2445,'Nayarit',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2446,'Nuevo Leon',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2447,'Oaxaca',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2448,'Puebla',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2449,'Queretaro',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2450,'Quintana Roo',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2451,'San Luis Potosi',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2452,'Sinaloa',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2453,'Sonora',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2454,'Tabasco',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2455,'Tamaulipas',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2456,'Tlaxcala',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2457,'Veracruz',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2458,'Yucatan',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2459,'Zacatecas',142,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2460,'Chuuk',143,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2461,'Kusaie',143,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2462,'Pohnpei',143,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2463,'Yap',143,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2464,'Balti',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2465,'Cahul',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2466,'Chisinau',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2467,'Chisinau Oras',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2468,'Edinet',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2469,'Gagauzia',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2470,'Lapusna',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2471,'Orhei',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2472,'Soroca',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2473,'Taraclia',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2474,'Tighina',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2475,'Transnistria',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2476,'Ungheni',144,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2477,'Fontvieille',145,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2478,'La Condamine',145,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2479,'Monaco-Ville',145,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2480,'Monte Carlo',145,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2481,'Arhangaj',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2482,'Bajan-Olgij',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2483,'Bajanhongor',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2484,'Bulgan',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2485,'Darhan-Uul',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2486,'Dornod',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2487,'Dornogovi',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2488,'Dundgovi',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2489,'Govi-Altaj',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2490,'Govisumber',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2491,'Hentij',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2492,'Hovd',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2493,'Hovsgol',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2494,'Omnogovi',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2495,'Orhon',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2496,'Ovorhangaj',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2497,'Selenge',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2498,'Suhbaatar',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2499,'Tov',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2500,'Ulaanbaatar',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2501,'Uvs',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2502,'Zavhan',146,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2503,'Montserrat',147,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2504,'Agadir',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2505,'Casablanca',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2506,'Chaouia-Ouardigha',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2507,'Doukkala-Abda',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2508,'Fes-Boulemane',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2509,'Gharb-Chrarda-Beni Hssen',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2510,'Guelmim',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2511,'Kenitra',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2512,'Marrakech-Tensift-Al Haouz',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2513,'Meknes-Tafilalet',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2514,'Oriental',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2515,'Oujda',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2516,'Province de Tanger',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2517,'Rabat-Sale-Zammour-Zaer',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2518,'Sala Al Jadida',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2519,'Settat',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2520,'Souss Massa-Draa',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2521,'Tadla-Azilal',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2522,'Tangier-Tetouan',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2523,'Taza-Al Hoceima-Taounate',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2524,'Wilaya de Casablanca',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2525,'Wilaya de Rabat-Sale',148,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2526,'Cabo Delgado',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2527,'Gaza',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2528,'Inhambane',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2529,'Manica',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2530,'Maputo',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2531,'Maputo Provincia',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2532,'Nampula',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2533,'Niassa',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2534,'Sofala',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2535,'Tete',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2536,'Zambezia',149,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2537,'Ayeyarwady',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2538,'Bago',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2539,'Chin',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2540,'Kachin',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2541,'Kayah',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2542,'Kayin',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2543,'Magway',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2544,'Mandalay',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2545,'Mon',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2546,'Nay Pyi Taw',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2547,'Rakhine',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2548,'Sagaing',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2549,'Shan',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2550,'Tanintharyi',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2551,'Yangon',150,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2552,'Caprivi',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2553,'Erongo',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2554,'Hardap',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2555,'Karas',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2556,'Kavango',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2557,'Khomas',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2558,'Kunene',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2559,'Ohangwena',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2560,'Omaheke',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2561,'Omusati',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2562,'Oshana',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2563,'Oshikoto',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2564,'Otjozondjupa',151,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2565,'Yaren',152,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2566,'Bagmati',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2567,'Bheri',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2568,'Dhawalagiri',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2569,'Gandaki',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2570,'Janakpur',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2571,'Karnali',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2572,'Koshi',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2573,'Lumbini',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2574,'Mahakali',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2575,'Mechi',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2576,'Narayani',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2577,'Rapti',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2578,'Sagarmatha',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2579,'Seti',153,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2580,'Bonaire',154,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2581,'Curacao',154,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2582,'Saba',154,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2583,'Sint Eustatius',154,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2584,'Sint Maarten',154,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2585,'Amsterdam',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2586,'Benelux',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2587,'Drenthe',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2588,'Flevoland',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2589,'Friesland',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2590,'Gelderland',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2591,'Groningen',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2592,'Limburg',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2593,'Noord-Brabant',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2594,'Noord-Holland',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2595,'Overijssel',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2596,'South Holland',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2597,'Utrecht',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2598,'Zeeland',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2599,'Zuid-Holland',155,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2600,'Iles',156,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2601,'Nord',156,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2602,'Sud',156,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2603,'Area Outside Region',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2604,'Auckland',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2605,'Bay of Plenty',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2606,'Canterbury',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2607,'Christchurch',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2608,'Gisborne',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2609,'Hawke\'s Bay',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2610,'Manawatu-Wanganui',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2611,'Marlborough',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2612,'Nelson',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2613,'Northland',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2614,'Otago',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2615,'Rodney',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2616,'Southland',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2617,'Taranaki',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2618,'Tasman',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2619,'Waikato',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2620,'Wellington',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2621,'West Coast',157,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2622,'Atlantico Norte',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2623,'Atlantico Sur',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2624,'Boaco',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2625,'Carazo',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2626,'Chinandega',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2627,'Chontales',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2628,'Esteli',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2629,'Granada',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2630,'Jinotega',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2631,'Leon',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2632,'Madriz',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2633,'Managua',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2634,'Masaya',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2635,'Matagalpa',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2636,'Nueva Segovia',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2637,'Rio San Juan',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2638,'Rivas',158,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2639,'Agadez',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2640,'Diffa',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2641,'Dosso',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2642,'Maradi',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2643,'Niamey',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2644,'Tahoua',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2645,'Tillabery',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2646,'Zinder',159,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2647,'Abia',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2648,'Abuja Federal Capital Territor',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2649,'Adamawa',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2650,'Akwa Ibom',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2651,'Anambra',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2652,'Bauchi',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2653,'Bayelsa',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2654,'Benue',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2655,'Borno',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2656,'Cross River',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2657,'Delta',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2658,'Ebonyi',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2659,'Edo',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2660,'Ekiti',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2661,'Enugu',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2662,'Gombe',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2663,'Imo',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2664,'Jigawa',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2665,'Kaduna',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2666,'Kano',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2667,'Katsina',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2668,'Kebbi',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2669,'Kogi',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2670,'Kwara',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2671,'Lagos',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2672,'Nassarawa',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2673,'Niger',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2674,'Ogun',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2675,'Ondo',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2676,'Osun',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2677,'Oyo',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2678,'Plateau',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2679,'Rivers',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2680,'Sokoto',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2681,'Taraba',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2682,'Yobe',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2683,'Zamfara',160,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2684,'Niue',161,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2685,'Norfolk Island',162,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2686,'Northern Islands',163,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2687,'Rota',163,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2688,'Saipan',163,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2689,'Tinian',163,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2690,'Akershus',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2691,'Aust Agder',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2692,'Bergen',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2693,'Buskerud',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2694,'Finnmark',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2695,'Hedmark',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2696,'Hordaland',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2697,'Moere og Romsdal',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2698,'Nord Trondelag',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2699,'Nordland',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2700,'Oestfold',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2701,'Oppland',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2702,'Oslo',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2703,'Rogaland',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2704,'Soer Troendelag',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2705,'Sogn og Fjordane',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2706,'Stavern',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2707,'Sykkylven',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2708,'Telemark',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2709,'Troms',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2710,'Vest Agder',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2711,'Vestfold',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2712,'ÃƒÂ˜stfold',164,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2713,'Al Buraimi',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2714,'Dhufar',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2715,'Masqat',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2716,'Musandam',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2717,'Rusayl',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2718,'Wadi Kabir',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2719,'ad-Dakhiliyah',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2720,'adh-Dhahirah',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2721,'al-Batinah',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2722,'ash-Sharqiyah',165,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2723,'Baluchistan',166,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2724,'Federal Capital Area',166,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2725,'Federally administered Tribal ',166,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2726,'North-West Frontier',166,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2727,'Northern Areas',166,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2728,'Punjab',166,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2729,'Sind',166,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2730,'Aimeliik',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2731,'Airai',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2732,'Angaur',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2733,'Hatobohei',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2734,'Kayangel',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2735,'Koror',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2736,'Melekeok',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2737,'Ngaraard',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2738,'Ngardmau',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2739,'Ngaremlengui',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2740,'Ngatpang',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2741,'Ngchesar',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2742,'Ngerchelong',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2743,'Ngiwal',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2744,'Peleliu',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2745,'Sonsorol',167,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2746,'Ariha',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2747,'Bayt Lahm',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2748,'Bethlehem',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2749,'Dayr-al-Balah',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2750,'Ghazzah',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2751,'Ghazzah ash-Shamaliyah',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2752,'Janin',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2753,'Khan Yunis',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2754,'Nabulus',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2755,'Qalqilyah',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2756,'Rafah',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2757,'Ram Allah wal-Birah',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2758,'Salfit',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2759,'Tubas',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2760,'Tulkarm',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2761,'al-Khalil',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2762,'al-Quds',168,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2763,'Bocas del Toro',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2764,'Chiriqui',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2765,'Cocle',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2766,'Colon',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2767,'Darien',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2768,'Embera',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2769,'Herrera',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2770,'Kuna Yala',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2771,'Los Santos',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2772,'Ngobe Bugle',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2773,'Panama',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2774,'Veraguas',169,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2775,'East New Britain',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2776,'East Sepik',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2777,'Eastern Highlands',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2778,'Enga',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2779,'Fly River',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2780,'Gulf',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2781,'Madang',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2782,'Manus',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2783,'Milne Bay',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2784,'Morobe',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2785,'National Capital District',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2786,'New Ireland',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2787,'North Solomons',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2788,'Oro',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2789,'Sandaun',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2790,'Simbu',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2791,'Southern Highlands',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2792,'West New Britain',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2793,'Western Highlands',170,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2794,'Alto Paraguay',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2795,'Alto Parana',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2796,'Amambay',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2797,'Asuncion',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2798,'Boqueron',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2799,'Caaguazu',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2800,'Caazapa',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2801,'Canendiyu',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2802,'Central',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2803,'Concepcion',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2804,'Cordillera',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2805,'Guaira',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2806,'Itapua',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2807,'Misiones',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2808,'Neembucu',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2809,'Paraguari',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2810,'Presidente Hayes',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2811,'San Pedro',171,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2812,'Amazonas',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2813,'Ancash',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2814,'Apurimac',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2815,'Arequipa',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2816,'Ayacucho',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2817,'Cajamarca',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2818,'Cusco',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2819,'Huancavelica',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2820,'Huanuco',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2821,'Ica',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2822,'Junin',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2823,'La Libertad',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2824,'Lambayeque',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2825,'Lima y Callao',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2826,'Loreto',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2827,'Madre de Dios',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2828,'Moquegua',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2829,'Pasco',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2830,'Piura',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2831,'Puno',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2832,'San Martin',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2833,'Tacna',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2834,'Tumbes',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2835,'Ucayali',172,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2836,'Batangas',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2837,'Bicol',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2838,'Bulacan',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2839,'Cagayan',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2840,'Caraga',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2841,'Central Luzon',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2842,'Central Mindanao',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2843,'Central Visayas',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2844,'Cordillera',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2845,'Davao',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2846,'Eastern Visayas',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2847,'Greater Metropolitan Area',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2848,'Ilocos',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2849,'Laguna',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2850,'Luzon',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2851,'Mactan',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2852,'Metropolitan Manila Area',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2853,'Muslim Mindanao',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2854,'Northern Mindanao',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2855,'Southern Mindanao',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2856,'Southern Tagalog',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2857,'Western Mindanao',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2858,'Western Visayas',173,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2859,'Pitcairn Island',174,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2860,'Biale Blota',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2861,'Dobroszyce',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2862,'Dolnoslaskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2863,'Dziekanow Lesny',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2864,'Hopowo',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2865,'Kartuzy',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2866,'Koscian',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2867,'Krakow',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2868,'Kujawsko-Pomorskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2869,'Lodzkie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2870,'Lubelskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2871,'Lubuskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2872,'Malomice',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2873,'Malopolskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2874,'Mazowieckie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2875,'Mirkow',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2876,'Opolskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2877,'Ostrowiec',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2878,'Podkarpackie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2879,'Podlaskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2880,'Polska',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2881,'Pomorskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2882,'Poznan',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2883,'Pruszkow',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2884,'Rymanowska',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2885,'Rzeszow',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2886,'Slaskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2887,'Stare Pole',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2888,'Swietokrzyskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2889,'Warminsko-Mazurskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2890,'Warsaw',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2891,'Wejherowo',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2892,'Wielkopolskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2893,'Wroclaw',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2894,'Zachodnio-Pomorskie',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2895,'Zukowo',175,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2896,'Abrantes',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2897,'Acores',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2898,'Alentejo',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2899,'Algarve',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2900,'Braga',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2901,'Centro',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2902,'Distrito de Leiria',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2903,'Distrito de Viana do Castelo',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2904,'Distrito de Vila Real',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2905,'Distrito do Porto',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2906,'Lisboa e Vale do Tejo',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2907,'Madeira',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2908,'Norte',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2909,'Paivas',176,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2910,'Arecibo',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2911,'Bayamon',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2912,'Carolina',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2913,'Florida',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2914,'Guayama',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2915,'Humacao',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2916,'Mayaguez-Aguadilla',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2917,'Ponce',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2918,'Salinas',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2919,'San Juan',177,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2920,'Doha',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2921,'Jarian-al-Batnah',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2922,'Umm Salal',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2923,'ad-Dawhah',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2924,'al-Ghuwayriyah',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2925,'al-Jumayliyah',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2926,'al-Khawr',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2927,'al-Wakrah',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2928,'ar-Rayyan',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2929,'ash-Shamal',178,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2930,'Saint-Benoit',179,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2931,'Saint-Denis',179,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2932,'Saint-Paul',179,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2933,'Saint-Pierre',179,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2934,'Alba',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2935,'Arad',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2936,'Arges',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2937,'Bacau',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2938,'Bihor',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2939,'Bistrita-Nasaud',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2940,'Botosani',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2941,'Braila',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2942,'Brasov',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2943,'Bucuresti',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2944,'Buzau',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2945,'Calarasi',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2946,'Caras-Severin',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2947,'Cluj',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2948,'Constanta',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2949,'Covasna',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2950,'Dambovita',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2951,'Dolj',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2952,'Galati',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2953,'Giurgiu',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2954,'Gorj',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2955,'Harghita',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2956,'Hunedoara',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2957,'Ialomita',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2958,'Iasi',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2959,'Ilfov',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2960,'Maramures',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2961,'Mehedinti',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2962,'Mures',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2963,'Neamt',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2964,'Olt',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2965,'Prahova',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2966,'Salaj',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2967,'Satu Mare',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2968,'Sibiu',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2969,'Sondelor',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2970,'Suceava',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2971,'Teleorman',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2972,'Timis',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2973,'Tulcea',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2974,'Valcea',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2975,'Vaslui',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2976,'Vrancea',180,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2977,'Adygeja',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2978,'Aga',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2979,'Alanija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2980,'Altaj',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2981,'Amur',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2982,'Arhangelsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2983,'Astrahan',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2984,'Bashkortostan',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2985,'Belgorod',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2986,'Brjansk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2987,'Burjatija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2988,'Chechenija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2989,'Cheljabinsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2990,'Chita',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2991,'Chukotka',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2992,'Chuvashija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2993,'Dagestan',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2994,'Evenkija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2995,'Gorno-Altaj',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2996,'Habarovsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2997,'Hakasija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2998,'Hanty-Mansija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(2999,'Ingusetija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3000,'Irkutsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3001,'Ivanovo',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3002,'Jamalo-Nenets',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3003,'Jaroslavl',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3004,'Jevrej',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3005,'Kabardino-Balkarija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3006,'Kaliningrad',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3007,'Kalmykija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3008,'Kaluga',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3009,'Kamchatka',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3010,'Karachaj-Cherkessija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3011,'Karelija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3012,'Kemerovo',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3013,'Khabarovskiy Kray',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3014,'Kirov',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3015,'Komi',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3016,'Komi-Permjakija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3017,'Korjakija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3018,'Kostroma',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3019,'Krasnodar',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3020,'Krasnojarsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3021,'Krasnoyarskiy Kray',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3022,'Kurgan',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3023,'Kursk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3024,'Leningrad',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3025,'Lipeck',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3026,'Magadan',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3027,'Marij El',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3028,'Mordovija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3029,'Moscow',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3030,'Moskovskaja Oblast',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3031,'Moskovskaya Oblast',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3032,'Moskva',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3033,'Murmansk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3034,'Nenets',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3035,'Nizhnij Novgorod',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3036,'Novgorod',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3037,'Novokusnezk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3038,'Novosibirsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3039,'Omsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3040,'Orenburg',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3041,'Orjol',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3042,'Penza',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3043,'Perm',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3044,'Primorje',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3045,'Pskov',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3046,'Pskovskaya Oblast',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3047,'Rjazan',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3048,'Rostov',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3049,'Saha',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3050,'Sahalin',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3051,'Samara',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3052,'Samarskaya',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3053,'Sankt-Peterburg',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3054,'Saratov',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3055,'Smolensk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3056,'Stavropol',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3057,'Sverdlovsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3058,'Tajmyrija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3059,'Tambov',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3060,'Tatarstan',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3061,'Tjumen',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3062,'Tomsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3063,'Tula',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3064,'Tver',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3065,'Tyva',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3066,'Udmurtija',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3067,'Uljanovsk',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3068,'Ulyanovskaya Oblast',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3069,'Ust-Orda',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3070,'Vladimir',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3071,'Volgograd',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3072,'Vologda',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3073,'Voronezh',181,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3074,'Butare',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3075,'Byumba',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3076,'Cyangugu',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3077,'Gikongoro',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3078,'Gisenyi',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3079,'Gitarama',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3080,'Kibungo',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3081,'Kibuye',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3082,'Kigali-ngali',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3083,'Ruhengeri',182,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3084,'Ascension',183,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3085,'Gough Island',183,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3086,'Saint Helena',183,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3087,'Tristan da Cunha',183,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3088,'Christ Church Nichola Town',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3089,'Saint Anne Sandy Point',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3090,'Saint George Basseterre',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3091,'Saint George Gingerland',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3092,'Saint James Windward',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3093,'Saint John Capesterre',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3094,'Saint John Figtree',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3095,'Saint Mary Cayon',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3096,'Saint Paul Capesterre',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3097,'Saint Paul Charlestown',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3098,'Saint Peter Basseterre',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3099,'Saint Thomas Lowland',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3100,'Saint Thomas Middle Island',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3101,'Trinity Palmetto Point',184,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3102,'Anse-la-Raye',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3103,'Canaries',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3104,'Castries',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3105,'Choiseul',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3106,'Dennery',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3107,'Gros Inlet',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3108,'Laborie',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3109,'Micoud',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3110,'Soufriere',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3111,'Vieux Fort',185,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3112,'Miquelon-Langlade',186,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3113,'Saint-Pierre',186,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3114,'Charlotte',187,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3115,'Grenadines',187,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3116,'Saint Andrew',187,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3117,'Saint David',187,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3118,'Saint George',187,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3119,'Saint Patrick',187,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3120,'A\'ana',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3121,'Aiga-i-le-Tai',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3122,'Atua',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3123,'Fa\'asaleleaga',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3124,'Gaga\'emauga',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3125,'Gagaifomauga',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3126,'Palauli',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3127,'Satupa\'itea',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3128,'Tuamasaga',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3129,'Va\'a-o-Fonoti',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3130,'Vaisigano',188,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3131,'Acquaviva',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3132,'Borgo Maggiore',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3133,'Chiesanuova',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3134,'Domagnano',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3135,'Faetano',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3136,'Fiorentino',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3137,'Montegiardino',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3138,'San Marino',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3139,'Serravalle',189,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3140,'Agua Grande',190,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3141,'Cantagalo',190,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3142,'Lemba',190,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3143,'Lobata',190,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3144,'Me-Zochi',190,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3145,'Pague',190,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3146,'Al Khobar',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3147,'Aseer',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3148,'Ash Sharqiyah',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3149,'Asir',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3150,'Central Province',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3151,'Eastern Province',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3152,'Ha\'il',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3153,'Jawf',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3154,'Jizan',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3155,'Makkah',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3156,'Najran',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3157,'Qasim',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3158,'Tabuk',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3159,'Western Province',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3160,'al-Bahah',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3161,'al-Hudud-ash-Shamaliyah',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3162,'al-Madinah',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3163,'ar-Riyad',191,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3164,'Dakar',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3165,'Diourbel',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3166,'Fatick',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3167,'Kaolack',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3168,'Kolda',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3169,'Louga',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3170,'Saint-Louis',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3171,'Tambacounda',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3172,'Thies',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3173,'Ziguinchor',192,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3174,'Central Serbia',193,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3175,'Kosovo and Metohija',193,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3176,'Vojvodina',193,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3177,'Anse Boileau',194,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3178,'Anse Royale',194,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3179,'Cascade',194,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3180,'Takamaka',194,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3181,'Victoria',194,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3182,'Eastern',195,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3183,'Northern',195,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3184,'Southern',195,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3185,'Western',195,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3186,'Singapore',196,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3187,'Banskobystricky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3188,'Bratislavsky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3189,'Kosicky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3190,'Nitriansky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3191,'Presovsky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3192,'Trenciansky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3193,'Trnavsky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3194,'Zilinsky',197,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3195,'Benedikt',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3196,'Gorenjska',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3197,'Gorishka',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3198,'Jugovzhodna Slovenija',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3199,'Koroshka',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3200,'Notranjsko-krashka',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3201,'Obalno-krashka',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3202,'Obcina Domzale',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3203,'Obcina Vitanje',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3204,'Osrednjeslovenska',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3205,'Podravska',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3206,'Pomurska',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3207,'Savinjska',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3208,'Slovenian Littoral',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3209,'Spodnjeposavska',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3210,'Zasavska',198,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3211,'Pitcairn',199,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3212,'Central',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3213,'Choiseul',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3214,'Guadalcanal',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3215,'Isabel',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3216,'Makira and Ulawa',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3217,'Malaita',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3218,'Rennell and Bellona',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3219,'Temotu',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3220,'Western',200,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3221,'Awdal',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3222,'Bakol',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3223,'Banadir',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3224,'Bari',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3225,'Bay',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3226,'Galgudug',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3227,'Gedo',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3228,'Hiran',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3229,'Jubbada Hose',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3230,'Jubbadha Dexe',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3231,'Mudug',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3232,'Nugal',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3233,'Sanag',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3234,'Shabellaha Dhexe',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3235,'Shabellaha Hose',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3236,'Togdher',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3237,'Woqoyi Galbed',201,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3238,'Eastern Cape',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3239,'Free State',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3240,'Gauteng',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3241,'Kempton Park',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3242,'Kramerville',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3243,'KwaZulu Natal',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3244,'Limpopo',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3245,'Mpumalanga',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3246,'North West',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3247,'Northern Cape',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3248,'Parow',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3249,'Table View',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3250,'Umtentweni',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3251,'Western Cape',202,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3252,'South Georgia',203,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3253,'Central Equatoria',204,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3254,'A Coruna',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3255,'Alacant',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3256,'Alava',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3257,'Albacete',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3258,'Almeria',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3260,'Asturias',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3261,'Avila',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3262,'Badajoz',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3263,'Balears',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3264,'Barcelona',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3267,'Burgos',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3268,'Caceres',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3269,'Cadiz',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3270,'Cantabria',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3271,'Castello',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3273,'Ceuta',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3274,'Ciudad Real',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3281,'Cordoba',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3282,'Cuenca',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3284,'Girona',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3285,'Granada',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3286,'Guadalajara',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3287,'Guipuzcoa',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3288,'Huelva',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3289,'Huesca',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3290,'Jaen',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3291,'La Rioja',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3292,'Las Palmas',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3293,'Leon',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3295,'Lleida',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3296,'Lugo',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3297,'Madrid',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3298,'Malaga',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3299,'Melilla',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3300,'Murcia',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3301,'Navarra',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3302,'Ourense',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3303,'Pais Vasco',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3304,'Palencia',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3305,'Pontevedra',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3306,'Salamanca',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3308,'Segovia',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3309,'Sevilla',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3310,'Soria',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3311,'Tarragona',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3312,'Santa Cruz de Tenerife',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3313,'Teruel',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3314,'Toledo',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3315,'Valencia',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3316,'Valladolid',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3317,'Vizcaya',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3318,'Zamora',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3319,'Zaragoza',205,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3320,'Amparai',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3321,'Anuradhapuraya',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3322,'Badulla',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3323,'Boralesgamuwa',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3324,'Colombo',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3325,'Galla',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3326,'Gampaha',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3327,'Hambantota',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3328,'Kalatura',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3329,'Kegalla',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3330,'Kilinochchi',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3331,'Kurunegala',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3332,'Madakalpuwa',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3333,'Maha Nuwara',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3334,'Malwana',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3335,'Mannarama',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3336,'Matale',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3337,'Matara',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3338,'Monaragala',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3339,'Mullaitivu',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3340,'North Eastern Province',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3341,'North Western Province',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3342,'Nuwara Eliya',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3343,'Polonnaruwa',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3344,'Puttalama',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3345,'Ratnapuraya',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3346,'Southern Province',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3347,'Tirikunamalaya',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3348,'Tuscany',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3349,'Vavuniyawa',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3350,'Western Province',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3351,'Yapanaya',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3352,'kadawatha',206,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3353,'A\'ali-an-Nil',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3354,'Bahr-al-Jabal',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3355,'Central Equatoria',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3356,'Gharb Bahr-al-Ghazal',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3357,'Gharb Darfur',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3358,'Gharb Kurdufan',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3359,'Gharb-al-Istiwa\'iyah',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3360,'Janub Darfur',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3361,'Janub Kurdufan',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3362,'Junqali',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3363,'Kassala',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3364,'Nahr-an-Nil',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3365,'Shamal Bahr-al-Ghazal',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3366,'Shamal Darfur',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3367,'Shamal Kurdufan',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3368,'Sharq-al-Istiwa\'iyah',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3369,'Sinnar',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3370,'Warab',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3371,'Wilayat al Khartum',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3372,'al-Bahr-al-Ahmar',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3373,'al-Buhayrat',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3374,'al-Jazirah',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3375,'al-Khartum',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3376,'al-Qadarif',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3377,'al-Wahdah',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3378,'an-Nil-al-Abyad',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3379,'an-Nil-al-Azraq',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3380,'ash-Shamaliyah',207,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3381,'Brokopondo',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3382,'Commewijne',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3383,'Coronie',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3384,'Marowijne',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3385,'Nickerie',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3386,'Para',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3387,'Paramaribo',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3388,'Saramacca',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3389,'Wanica',208,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3390,'Svalbard',209,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3391,'Hhohho',210,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3392,'Lubombo',210,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3393,'Manzini',210,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3394,'Shiselweni',210,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3395,'Alvsborgs Lan',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3396,'Angermanland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3397,'Blekinge',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3398,'Bohuslan',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3399,'Dalarna',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3400,'Gavleborg',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3401,'Gaza',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3402,'Gotland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3403,'Halland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3404,'Jamtland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3405,'Jonkoping',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3406,'Kalmar',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3407,'Kristianstads',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3408,'Kronoberg',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3409,'Norrbotten',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3410,'Orebro',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3411,'Ostergotland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3412,'Saltsjo-Boo',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3413,'Skane',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3414,'Smaland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3415,'Sodermanland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3416,'Stockholm',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3417,'Uppsala',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3418,'Varmland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3419,'Vasterbotten',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3420,'Vastergotland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3421,'Vasternorrland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3422,'Vastmanland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3423,'Vastra Gotaland',211,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3424,'Aargau',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3425,'Appenzell Inner-Rhoden',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3426,'Appenzell-Ausser Rhoden',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3427,'Basel-Landschaft',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3428,'Basel-Stadt',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3429,'Bern',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3430,'Canton Ticino',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3431,'Fribourg',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3432,'Geneve',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3433,'Glarus',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3434,'Graubunden',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3435,'Heerbrugg',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3436,'Jura',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3437,'Kanton Aargau',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3438,'Luzern',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3439,'Morbio Inferiore',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3440,'Muhen',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3441,'Neuchatel',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3442,'Nidwalden',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3443,'Obwalden',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3444,'Sankt Gallen',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3445,'Schaffhausen',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3446,'Schwyz',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3447,'Solothurn',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3448,'Thurgau',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3449,'Ticino',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3450,'Uri',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3451,'Valais',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3452,'Vaud',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3453,'Vauffelin',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3454,'Zug',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3455,'Zurich',212,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3456,'Aleppo',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3457,'Dar\'a',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3458,'Dayr-az-Zawr',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3459,'Dimashq',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3460,'Halab',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3461,'Hamah',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3462,'Hims',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3463,'Idlib',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3464,'Madinat Dimashq',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3465,'Tartus',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3466,'al-Hasakah',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3467,'al-Ladhiqiyah',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3468,'al-Qunaytirah',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3469,'ar-Raqqah',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3470,'as-Suwayda',213,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3471,'Changhua County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3472,'Chiayi County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3473,'Chiayi City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3474,'Taipei City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3475,'Hsinchu County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3476,'Hsinchu City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3477,'Hualien County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3480,'Kaohsiung City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3481,'Keelung City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3482,'Kinmen County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3483,'Miaoli County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3484,'Nantou County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3486,'Penghu County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3487,'Pingtung County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3488,'Taichung City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3492,'Tainan City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3493,'New Taipei City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3495,'Taitung County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3496,'Taoyuan City',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3497,'Yilan County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3498,'YunLin County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3500,'Dushanbe',215,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3501,'Gorno-Badakhshan',215,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3502,'Karotegin',215,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3503,'Khatlon',215,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3504,'Sughd',215,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3505,'Arusha',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3506,'Dar es Salaam',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3507,'Dodoma',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3508,'Iringa',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3509,'Kagera',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3510,'Kigoma',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3511,'Kilimanjaro',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3512,'Lindi',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3513,'Mara',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3514,'Mbeya',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3515,'Morogoro',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3516,'Mtwara',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3517,'Mwanza',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3518,'Pwani',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3519,'Rukwa',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3520,'Ruvuma',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3521,'Shinyanga',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3522,'Singida',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3523,'Tabora',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3524,'Tanga',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3525,'Zanzibar and Pemba',216,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3526,'Amnat Charoen',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3527,'Ang Thong',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3528,'Bangkok',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3529,'Buri Ram',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3530,'Chachoengsao',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3531,'Chai Nat',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3532,'Chaiyaphum',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3533,'Changwat Chaiyaphum',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3534,'Chanthaburi',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3535,'Chiang Mai',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3536,'Chiang Rai',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3537,'Chon Buri',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3538,'Chumphon',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3539,'Kalasin',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3540,'Kamphaeng Phet',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3541,'Kanchanaburi',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3542,'Khon Kaen',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3543,'Krabi',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3544,'Krung Thep',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3545,'Lampang',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3546,'Lamphun',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3547,'Loei',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3548,'Lop Buri',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3549,'Mae Hong Son',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3550,'Maha Sarakham',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3551,'Mukdahan',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3552,'Nakhon Nayok',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3553,'Nakhon Pathom',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3554,'Nakhon Phanom',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3555,'Nakhon Ratchasima',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3556,'Nakhon Sawan',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3557,'Nakhon Si Thammarat',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3558,'Nan',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3559,'Narathiwat',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3560,'Nong Bua Lam Phu',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3561,'Nong Khai',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3562,'Nonthaburi',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3563,'Pathum Thani',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3564,'Pattani',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3565,'Phangnga',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3566,'Phatthalung',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3567,'Phayao',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3568,'Phetchabun',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3569,'Phetchaburi',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3570,'Phichit',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3571,'Phitsanulok',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3572,'Phra Nakhon Si Ayutthaya',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3573,'Phrae',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3574,'Phuket',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3575,'Prachin Buri',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3576,'Prachuap Khiri Khan',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3577,'Ranong',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3578,'Ratchaburi',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3579,'Rayong',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3580,'Roi Et',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3581,'Sa Kaeo',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3582,'Sakon Nakhon',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3583,'Samut Prakan',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3584,'Samut Sakhon',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3585,'Samut Songkhran',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3586,'Saraburi',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3587,'Satun',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3588,'Si Sa Ket',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3589,'Sing Buri',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3590,'Songkhla',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3591,'Sukhothai',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3592,'Suphan Buri',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3593,'Surat Thani',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3594,'Surin',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3595,'Tak',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3596,'Trang',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3597,'Trat',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3598,'Ubon Ratchathani',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3599,'Udon Thani',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3600,'Uthai Thani',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3601,'Uttaradit',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3602,'Yala',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3603,'Yasothon',217,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3604,'Centre',218,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3605,'Kara',218,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3606,'Maritime',218,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3607,'Plateaux',218,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3608,'Savanes',218,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3609,'Atafu',219,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3610,'Fakaofo',219,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3611,'Nukunonu',219,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3612,'Eua',220,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3613,'Ha\'apai',220,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3614,'Niuas',220,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3615,'Tongatapu',220,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3616,'Vava\'u',220,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3617,'Arima-Tunapuna-Piarco',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3618,'Caroni',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3619,'Chaguanas',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3620,'Couva-Tabaquite-Talparo',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3621,'Diego Martin',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3622,'Glencoe',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3623,'Penal Debe',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3624,'Point Fortin',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3625,'Port of Spain',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3626,'Princes Town',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3627,'Saint George',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3628,'San Fernando',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3629,'San Juan',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3630,'Sangre Grande',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3631,'Siparia',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3632,'Tobago',221,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3633,'Aryanah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3634,'Bajah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3635,'Bin \'Arus',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3636,'Binzart',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3637,'Gouvernorat de Ariana',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3638,'Gouvernorat de Nabeul',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3639,'Gouvernorat de Sousse',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3640,'Hammamet Yasmine',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3641,'Jundubah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3642,'Madaniyin',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3643,'Manubah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3644,'Monastir',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3645,'Nabul',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3646,'Qabis',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3647,'Qafsah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3648,'Qibili',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3649,'Safaqis',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3650,'Sfax',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3651,'Sidi Bu Zayd',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3652,'Silyanah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3653,'Susah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3654,'Tatawin',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3655,'Tawzar',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3656,'Tunis',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3657,'Zaghwan',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3658,'al-Kaf',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3659,'al-Mahdiyah',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3660,'al-Munastir',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3661,'al-Qasrayn',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3662,'al-Qayrawan',222,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3663,'Adana',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3664,'Adiyaman',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3665,'Afyon',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3666,'Agri',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3667,'Aksaray',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3668,'Amasya',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3669,'Ankara',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3670,'Antalya',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3671,'Ardahan',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3672,'Artvin',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3673,'Aydin',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3674,'Balikesir',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3675,'Bartin',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3676,'Batman',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3677,'Bayburt',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3678,'Bilecik',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3679,'Bingol',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3680,'Bitlis',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3681,'Bolu',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3682,'Burdur',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3683,'Bursa',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3684,'Canakkale',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3685,'Cankiri',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3686,'Corum',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3687,'Denizli',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3688,'Diyarbakir',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3689,'Duzce',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3690,'Edirne',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3691,'Elazig',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3692,'Erzincan',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3693,'Erzurum',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3694,'Eskisehir',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3695,'Gaziantep',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3696,'Giresun',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3697,'Gumushane',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3698,'Hakkari',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3699,'Hatay',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3700,'Icel',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3701,'Igdir',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3702,'Isparta',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3703,'Istanbul',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3704,'Izmir',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3705,'Kahramanmaras',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3706,'Karabuk',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3707,'Karaman',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3708,'Kars',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3709,'Karsiyaka',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3710,'Kastamonu',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3711,'Kayseri',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3712,'Kilis',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3713,'Kirikkale',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3714,'Kirklareli',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3715,'Kirsehir',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3716,'Kocaeli',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3717,'Konya',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3718,'Kutahya',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3719,'Lefkosa',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3720,'Malatya',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3721,'Manisa',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3722,'Mardin',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3723,'Mugla',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3724,'Mus',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3725,'Nevsehir',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3726,'Nigde',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3727,'Ordu',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3728,'Osmaniye',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3729,'Rize',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3730,'Sakarya',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3731,'Samsun',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3732,'Sanliurfa',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3733,'Siirt',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3734,'Sinop',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3735,'Sirnak',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3736,'Sivas',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3737,'Tekirdag',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3738,'Tokat',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3739,'Trabzon',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3740,'Tunceli',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3741,'Usak',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3742,'Van',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3743,'Yalova',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3744,'Yozgat',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3745,'Zonguldak',223,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3746,'Ahal',224,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3747,'Asgabat',224,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3748,'Balkan',224,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3749,'Dasoguz',224,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3750,'Lebap',224,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3751,'Mari',224,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3752,'Grand Turk',225,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3753,'South Caicos and East Caicos',225,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3754,'Funafuti',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3755,'Nanumanga',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3756,'Nanumea',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3757,'Niutao',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3758,'Nui',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3759,'Nukufetau',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3760,'Nukulaelae',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3761,'Vaitupu',226,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3762,'Central',227,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3763,'Eastern',227,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3764,'Northern',227,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3765,'Western',227,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3766,'Cherkas\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3767,'Chernihivs\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3768,'Chernivets\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3769,'Crimea',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3770,'Dnipropetrovska',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3771,'Donets\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3772,'Ivano-Frankivs\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3773,'Kharkiv',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3774,'Kharkov',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3775,'Khersonska',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3776,'Khmel\'nyts\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3777,'Kirovohrad',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3778,'Krym',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3779,'Kyyiv',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3780,'Kyyivs\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3781,'L\'vivs\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3782,'Luhans\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3783,'Mykolayivs\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3784,'Odes\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3785,'Odessa',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3786,'Poltavs\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3787,'Rivnens\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3788,'Sevastopol\'',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3789,'Sums\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3790,'Ternopil\'s\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3791,'Volyns\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3792,'Vynnyts\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3793,'Zakarpats\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3794,'Zaporizhia',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3795,'Zhytomyrs\'ka',228,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3796,'Abu Zabi',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3797,'Ajman',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3798,'Dubai',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3799,'Ras al-Khaymah',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3800,'Sharjah',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3801,'Sharjha',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3802,'Umm al Qaywayn',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3803,'al-Fujayrah',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3804,'ash-Shariqah',229,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3805,'Aberdeen',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3806,'Aberdeenshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3807,'Argyll',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3808,'Armagh',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3809,'Bedfordshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3810,'Belfast',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3811,'Berkshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3812,'Birmingham',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3813,'Brechin',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3814,'Bridgnorth',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3815,'Bristol',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3816,'Buckinghamshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3817,'Cambridge',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3818,'Cambridgeshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3819,'Channel Islands',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3820,'Cheshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3821,'Cleveland',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3822,'Co Fermanagh',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3823,'Conwy',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3824,'Cornwall',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3825,'Coventry',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3826,'Craven Arms',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3827,'Cumbria',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3828,'Denbighshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3829,'Derby',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3830,'Derbyshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3831,'Devon',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3832,'Dial Code Dungannon',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3833,'Didcot',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3834,'Dorset',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3835,'Dunbartonshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3836,'Durham',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3837,'East Dunbartonshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3838,'East Lothian',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3839,'East Midlands',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3840,'East Sussex',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3841,'East Yorkshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3842,'England',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3843,'Essex',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3844,'Fermanagh',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3845,'Fife',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3846,'Flintshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3847,'Fulham',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3848,'Gainsborough',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3849,'Glocestershire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3850,'Gwent',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3851,'Hampshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3852,'Hants',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3853,'Herefordshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3854,'Hertfordshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3855,'Ireland',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3856,'Isle Of Man',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3857,'Isle of Wight',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3858,'Kenford',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3859,'Kent',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3860,'Kilmarnock',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3861,'Lanarkshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3862,'Lancashire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3863,'Leicestershire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3864,'Lincolnshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3865,'Llanymynech',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3866,'London',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3867,'Ludlow',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3868,'Manchester',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3869,'Mayfair',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3870,'Merseyside',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3871,'Mid Glamorgan',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3872,'Middlesex',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3873,'Mildenhall',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3874,'Monmouthshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3875,'Newton Stewart',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3876,'Norfolk',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3877,'North Humberside',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3878,'North Yorkshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3879,'Northamptonshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3880,'Northants',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3881,'Northern Ireland',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3882,'Northumberland',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3883,'Nottinghamshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3884,'Oxford',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3885,'Powys',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3886,'Roos-shire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3887,'SUSSEX',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3888,'Sark',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3889,'Scotland',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3890,'Scottish Borders',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3891,'Shropshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3892,'Somerset',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3893,'South Glamorgan',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3894,'South Wales',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3895,'South Yorkshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3896,'Southwell',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3897,'Staffordshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3898,'Strabane',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3899,'Suffolk',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3900,'Surrey',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3901,'Sussex',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3902,'Twickenham',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3903,'Tyne and Wear',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3904,'Tyrone',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3905,'Utah',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3906,'Wales',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3907,'Warwickshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3908,'West Lothian',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3909,'West Midlands',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3910,'West Sussex',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3911,'West Yorkshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3912,'Whissendine',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3913,'Wiltshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3914,'Wokingham',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3915,'Worcestershire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3916,'Wrexham',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3917,'Wurttemberg',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3918,'Yorkshire',230,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3919,'Alabama',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3920,'Alaska',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3921,'Arizona',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3922,'Arkansas',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3923,'Byram',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3924,'California',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3925,'Cokato',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3926,'Colorado',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3927,'Connecticut',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3928,'Delaware',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3929,'District of Columbia',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3930,'Florida',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3931,'Georgia',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3932,'Hawaii',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3933,'Idaho',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3934,'Illinois',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3935,'Indiana',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3936,'Iowa',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3937,'Kansas',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3938,'Kentucky',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3939,'Louisiana',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3940,'Lowa',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3941,'Maine',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3942,'Maryland',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3943,'Massachusetts',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3944,'Medfield',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3945,'Michigan',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3946,'Minnesota',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3947,'Mississippi',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3948,'Missouri',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3949,'Montana',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3950,'Nebraska',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3951,'Nevada',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3952,'New Hampshire',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3953,'New Jersey',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3954,'New Jersy',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3955,'New Mexico',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3956,'New York',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3957,'North Carolina',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3958,'North Dakota',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3959,'Ohio',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3960,'Oklahoma',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3961,'Ontario',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3962,'Oregon',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3963,'Pennsylvania',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3964,'Ramey',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3965,'Rhode Island',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3966,'South Carolina',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3967,'South Dakota',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3968,'Sublimity',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3969,'Tennessee',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3970,'Texas',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3971,'Trimble',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3972,'Utah',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3973,'Vermont',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3974,'Virginia',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3975,'Washington',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3976,'West Virginia',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3977,'Wisconsin',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3978,'Wyoming',231,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3979,'United States Minor Outlying I',232,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3980,'Artigas',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3981,'Canelones',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3982,'Cerro Largo',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3983,'Colonia',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3984,'Durazno',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3985,'FLorida',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3986,'Flores',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3987,'Lavalleja',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3988,'Maldonado',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3989,'Montevideo',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3990,'Paysandu',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3991,'Rio Negro',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3992,'Rivera',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3993,'Rocha',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3994,'Salto',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3995,'San Jose',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3996,'Soriano',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3997,'Tacuarembo',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3998,'Treinta y Tres',233,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(3999,'Andijon',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4000,'Buhoro',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4001,'Buxoro Viloyati',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4002,'Cizah',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4003,'Fargona',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4004,'Horazm',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4005,'Kaskadar',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4006,'Korakalpogiston',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4007,'Namangan',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4008,'Navoi',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4009,'Samarkand',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4010,'Sirdare',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4011,'Surhondar',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4012,'Toskent',234,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4013,'Malampa',235,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4014,'Penama',235,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4015,'Sanma',235,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4016,'Shefa',235,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4017,'Tafea',235,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4018,'Torba',235,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4019,'Vatican City State (Holy See)',236,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4020,'Amazonas',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4021,'Anzoategui',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4022,'Apure',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4023,'Aragua',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4024,'Barinas',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4025,'Bolivar',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4026,'Carabobo',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4027,'Cojedes',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4028,'Delta Amacuro',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4029,'Distrito Federal',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4030,'Falcon',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4031,'Guarico',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4032,'Lara',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4033,'Merida',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4034,'Miranda',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4035,'Monagas',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4036,'Nueva Esparta',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4037,'Portuguesa',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4038,'Sucre',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4039,'Tachira',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4040,'Trujillo',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4041,'Vargas',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4042,'Yaracuy',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4043,'Zulia',237,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4044,'Bac Giang',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4045,'Binh Dinh',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4046,'Binh Duong',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4047,'Da Nang',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4048,'Dong Bang Song Cuu Long',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4049,'Dong Bang Song Hong',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4050,'Dong Nai',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4051,'Dong Nam Bo',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4052,'Duyen Hai Mien Trung',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4053,'Hanoi',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4054,'Hung Yen',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4055,'Khu Bon Cu',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4056,'Long An',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4057,'Mien Nui Va Trung Du',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4058,'Thai Nguyen',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4059,'Thanh Pho Ho Chi Minh',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4060,'Thu Do Ha Noi',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4061,'Tinh Can Tho',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4062,'Tinh Da Nang',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4063,'Tinh Gia Lai',238,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4064,'Anegada',239,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4065,'Jost van Dyke',239,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4066,'Tortola',239,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4067,'Saint Croix',240,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4068,'Saint John',240,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4069,'Saint Thomas',240,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4070,'Alo',241,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4071,'Singave',241,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4072,'Wallis',241,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4073,'Bu Jaydur',242,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4074,'Wad-adh-Dhahab',242,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4075,'al-\'Ayun',242,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4076,'as-Samarah',242,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4077,'\'Adan',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4078,'Abyan',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4079,'Dhamar',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4080,'Hadramaut',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4081,'Hajjah',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4082,'Hudaydah',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4083,'Ibb',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4084,'Lahij',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4085,'Ma\'rib',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4086,'Madinat San\'a',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4087,'Sa\'dah',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4088,'Sana',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4089,'Shabwah',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4090,'Ta\'izz',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4091,'al-Bayda',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4092,'al-Hudaydah',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4093,'al-Jawf',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4094,'al-Mahrah',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4095,'al-Mahwit',243,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4096,'Central Serbia',244,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4097,'Kosovo and Metohija',244,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4098,'Montenegro',244,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4099,'Republic of Serbia',244,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4100,'Serbia',244,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4101,'Vojvodina',244,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4102,'Central',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4103,'Copperbelt',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4104,'Eastern',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4105,'Luapala',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4106,'Lusaka',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4107,'North-Western',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4108,'Northern',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4109,'Southern',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4110,'Western',245,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4111,'Bulawayo',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4112,'Harare',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4113,'Manicaland',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4114,'Mashonaland Central',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4115,'Mashonaland East',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4116,'Mashonaland West',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4117,'Masvingo',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4118,'Matabeleland North',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4119,'Matabeleland South',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4120,'Midlands',246,1,'2025-06-28 09:39:17','2025-06-28 09:39:17'),(4121,'Lienchiang County',214,1,'2025-06-28 09:39:17','2025-06-28 09:39:17');
/*!40000 ALTER TABLE `states` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_goal_assigns`
--

DROP TABLE IF EXISTS `sub_goal_assigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sub_goal_assigns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `sub_goal_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_goal_assigns`
--

LOCK TABLES `sub_goal_assigns` WRITE;
/*!40000 ALTER TABLE `sub_goal_assigns` DISABLE KEYS */;
/*!40000 ALTER TABLE `sub_goal_assigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_goals`
--

DROP TABLE IF EXISTS `sub_goals`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sub_goals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `financial_year_id` int(11) DEFAULT NULL,
  `goal_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_goals`
--

LOCK TABLES `sub_goals` WRITE;
/*!40000 ALTER TABLE `sub_goals` DISABLE KEYS */;
INSERT INTO `sub_goals` VALUES (1,2,1,2,'sub',NULL,'2026-04-09','2026-04-30',0,1,'2026-04-06 07:28:53','2026-04-13 05:14:32'),(2,2,1,3,'SG 2',NULL,'2026-04-03','2026-04-30',0,1,'2026-04-08 01:30:13','2026-04-08 01:30:13'),(3,9,2,4,'Reach 5000 Users in the Facebook',NULL,'2026-09-10','2026-09-30',0,1,'2026-09-09 07:24:31','2026-09-09 07:24:31');
/*!40000 ALTER TABLE `sub_goals` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sub_menus`
--

DROP TABLE IF EXISTS `sub_menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sub_menus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `menu_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `code_key` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sub_menus`
--

LOCK TABLES `sub_menus` WRITE;
/*!40000 ALTER TABLE `sub_menus` DISABLE KEYS */;
INSERT INTO `sub_menus` VALUES (1,1,'Project List','project_list',1,'2024-10-23 01:32:55','2024-10-23 01:32:55'),(2,1,'New Project','new_project',1,'2024-10-23 01:32:55','2024-10-23 01:32:55'),(3,1,'Note List','note_list',1,'2024-10-23 01:32:55','2024-10-23 01:32:55'),(4,1,'New Note','new_note',1,'2024-10-23 01:32:55','2024-10-23 01:32:55'),(5,2,'vendor List','vendor_list',1,'2024-10-23 01:32:55','2024-10-23 01:32:55'),(6,2,'New Vendor','new_vendor',1,'2024-10-23 01:32:55','2024-10-23 01:32:55'),(7,3,'Project List','project_list',1,'2024-10-23 01:32:55','2024-10-23 01:32:55'),(8,3,'New Project','new_project',1,'2024-10-23 01:32:55','2024-10-23 01:32:55');
/*!40000 ALTER TABLE `sub_menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suggestions`
--

DROP TABLE IF EXISTS `suggestions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `suggestions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suggestions`
--

LOCK TABLES `suggestions` WRITE;
/*!40000 ALTER TABLE `suggestions` DISABLE KEYS */;
INSERT INTO `suggestions` VALUES (1,2,NULL,'TEST','<p>TEST</p>',NULL,1,'2026-05-20 00:53:26','2026-05-20 00:53:26'),(2,NULL,NULL,'Test ing','<p><strong>Test ing</strong></p>',NULL,1,'2026-05-20 01:00:50','2026-05-20 01:00:50');
/*!40000 ALTER TABLE `suggestions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_assigns`
--

DROP TABLE IF EXISTS `task_assigns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_assigns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `task_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_assigns`
--

LOCK TABLES `task_assigns` WRITE;
/*!40000 ALTER TABLE `task_assigns` DISABLE KEYS */;
/*!40000 ALTER TABLE `task_assigns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_comments`
--

DROP TABLE IF EXISTS `task_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `task_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hours` int(11) NOT NULL,
  `minute` int(11) NOT NULL,
  `description` int(11) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_comments`
--

LOCK TABLES `task_comments` WRITE;
/*!40000 ALTER TABLE `task_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `task_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `financial_year_id` int(11) DEFAULT NULL,
  `goal_id` int(11) DEFAULT NULL,
  `sub_goal_id` int(11) DEFAULT NULL,
  `task` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `task_type_id` int(11) NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
INSERT INTO `tasks` VALUES (1,2,1,3,2,'Task 1','asd','2026-04-01','2026-04-30',0,1,1,'2026-04-08 01:36:31','2026-06-25 23:54:22'),(2,9,2,4,3,'Reach 100 users on Facebook',NULL,'2026-09-03','2026-09-09',0,0,1,'2026-09-09 07:25:46','2026-09-09 07:25:46');
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `technologies`
--

DROP TABLE IF EXISTS `technologies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `technologies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `technologies`
--

LOCK TABLES `technologies` WRITE;
/*!40000 ALTER TABLE `technologies` DISABLE KEYS */;
INSERT INTO `technologies` VALUES (1,2,'JAVA',NULL,1,'2026-04-08 00:33:10','2026-04-08 00:33:10'),(2,2,'nzbAjhsbasda',2,1,'2026-04-15 05:00:09','2026-04-15 05:00:09'),(3,4,'Test',7,1,'2026-07-06 02:39:32','2026-07-06 02:39:32');
/*!40000 ALTER TABLE `technologies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `temp_users`
--

DROP TABLE IF EXISTS `temp_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `temp_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `email_personal` varchar(100) DEFAULT NULL,
  `profile_image` longtext DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `contact_no` varchar(50) DEFAULT NULL,
  `whats_app` varchar(50) DEFAULT NULL,
  `linkedin` varchar(50) DEFAULT NULL,
  `p_postal_address` varchar(255) DEFAULT NULL,
  `p_city` varchar(100) DEFAULT NULL,
  `p_zip` int(11) DEFAULT NULL,
  `p_nearest_landmark` varchar(255) DEFAULT NULL,
  `same_as` tinyint(1) DEFAULT NULL,
  `c_postal_address` varchar(255) DEFAULT NULL,
  `c_city` varchar(100) DEFAULT NULL,
  `c_zip` int(11) DEFAULT NULL,
  `c_nearest_landmark` varchar(255) DEFAULT NULL,
  `adhar_card` varchar(100) DEFAULT NULL,
  `adhar_card_file` varchar(255) NOT NULL,
  `pan_card_file` varchar(255) NOT NULL,
  `voter_card_file` varchar(255) NOT NULL,
  `blood_group_report_file` varchar(255) NOT NULL,
  `pan_card` varchar(100) DEFAULT NULL,
  `voter_card` varchar(100) DEFAULT NULL,
  `blood_group_report` varchar(100) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1 for active, 0 for inactive',
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `temp_users`
--

LOCK TABLES `temp_users` WRITE;
/*!40000 ALTER TABLE `temp_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `temp_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `terms_and_condition_accepts`
--

DROP TABLE IF EXISTS `terms_and_condition_accepts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `terms_and_condition_accepts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `team_and_condition_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `terms_and_condition_accepts`
--

LOCK TABLES `terms_and_condition_accepts` WRITE;
/*!40000 ALTER TABLE `terms_and_condition_accepts` DISABLE KEYS */;
INSERT INTO `terms_and_condition_accepts` VALUES (1,1,4,1,'2026-06-04 03:12:02','2026-06-04 03:12:02'),(2,1,5,1,'2026-06-08 05:41:36','2026-06-08 05:41:36'),(3,1,6,1,'2026-06-08 06:19:46','2026-06-08 06:19:46'),(4,2,7,1,'2026-07-06 02:09:35','2026-07-06 02:09:35'),(5,1,2,1,'2026-08-26 05:29:40','2026-08-26 05:29:40');
/*!40000 ALTER TABLE `terms_and_condition_accepts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `terms_and_conditions`
--

DROP TABLE IF EXISTS `terms_and_conditions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `terms_and_conditions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `terms_and_conditions`
--

LOCK TABLES `terms_and_conditions` WRITE;
/*!40000 ALTER TABLE `terms_and_conditions` DISABLE KEYS */;
INSERT INTO `terms_and_conditions` VALUES (1,2,'Tersms and condition Data 11','<p>MY terms&nbsp;</p>',1,'2026-06-02 03:56:42','2026-06-02 03:56:42'),(2,4,'Hi','<p>Laravel has opinions on everything: routing, queues, authentication, and more. That\'s thousands of decisions an agent doesn\'t have to make. The result? Clean code that anyone can understand.</p><ul><li>Starter kits for React, Vue, and Svelte</li><li>AI SDK and Boost AI assistant</li><li>Database ORM, queues, routing, and more</li><li>Open source ecosystem of over 30 packages</li></ul>',1,'2026-07-06 02:09:22','2026-07-06 02:09:22');
/*!40000 ALTER TABLE `terms_and_conditions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `time_sheet_types`
--

DROP TABLE IF EXISTS `time_sheet_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `time_sheet_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `name` tinytext DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for active, 0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `time_sheet_types`
--

LOCK TABLES `time_sheet_types` WRITE;
/*!40000 ALTER TABLE `time_sheet_types` DISABLE KEYS */;
INSERT INTO `time_sheet_types` VALUES (1,2,'Development',0,1,'2026-04-10 02:17:42','2026-04-10 02:17:42'),(2,2,'CLIENT MEETING',0,0,'2026-04-10 02:17:57','2026-06-23 21:40:10');
/*!40000 ALTER TABLE `time_sheet_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `timesheet`
--

DROP TABLE IF EXISTS `timesheet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `timesheet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `module_id` varchar(10) DEFAULT NULL,
  `start_time` varchar(20) DEFAULT NULL,
  `end_time` varchar(20) DEFAULT NULL,
  `user_id` varchar(10) DEFAULT NULL,
  `other` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `timesheet`
--

LOCK TABLES `timesheet` WRITE;
/*!40000 ALTER TABLE `timesheet` DISABLE KEYS */;
/*!40000 ALTER TABLE `timesheet` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `training_logs`
--

DROP TABLE IF EXISTS `training_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `training_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_logs`
--

LOCK TABLES `training_logs` WRITE;
/*!40000 ALTER TABLE `training_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `training_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `training_users`
--

DROP TABLE IF EXISTS `training_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `training_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `training_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `training_users`
--

LOCK TABLES `training_users` WRITE;
/*!40000 ALTER TABLE `training_users` DISABLE KEYS */;
INSERT INTO `training_users` VALUES (1,2,3,1,0,'2026-05-03 22:49:35','2026-05-03 22:49:35'),(2,1,3,1,0,'2026-05-03 22:49:42','2026-05-03 22:49:42');
/*!40000 ALTER TABLE `training_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trainings`
--

DROP TABLE IF EXISTS `trainings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `trainings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `technology_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `text` varchar(255) DEFAULT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trainings`
--

LOCK TABLES `trainings` WRITE;
/*!40000 ALTER TABLE `trainings` DISABLE KEYS */;
INSERT INTO `trainings` VALUES (1,5,0,NULL,'<p>sd</p>',NULL,0,1,'2026-05-03 22:45:00','2026-05-03 22:45:00'),(2,5,1,'asd','<p>asd</p>','sadas',1,1,'2026-05-03 22:45:51','2026-05-04 01:29:40'),(3,2,2,'n bn','<p>&nbsp;,m</p>','bantipartha028',0,1,'2026-05-05 08:20:18','2026-05-05 08:20:18');
/*!40000 ALTER TABLE `trainings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_accesses`
--

DROP TABLE IF EXISTS `user_accesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_accesses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `type` varchar(255) DEFAULT NULL,
  `parent_id` tinyint(1) NOT NULL DEFAULT 0,
  `is_add` tinyint(1) NOT NULL DEFAULT 0,
  `is_edit` tinyint(1) NOT NULL DEFAULT 0,
  `is_list` tinyint(1) NOT NULL DEFAULT 0,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  `is_export` tinyint(1) NOT NULL DEFAULT 0,
  `is_change_status` tinyint(1) NOT NULL DEFAULT 0,
  `order` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=115 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_accesses`
--

LOCK TABLES `user_accesses` WRITE;
/*!40000 ALTER TABLE `user_accesses` DISABLE KEYS */;
INSERT INTO `user_accesses` VALUES (1,'Settings','setting',0,0,0,0,0,0,0,1,1,'2026-01-09 11:20:36','2026-06-02 09:09:23'),(2,'Team Members','user',0,0,0,0,0,0,0,3,1,'2026-01-09 11:21:24','2026-09-02 05:00:50'),(3,'Organization','business',0,0,0,0,0,0,0,2,1,'2026-01-09 11:42:13','2026-09-02 05:00:54'),(4,'Assets','asset',0,0,0,0,0,0,0,4,1,'2026-01-09 11:20:36','2026-06-03 08:37:07'),(5,'Services','service',0,0,0,0,0,0,0,5,1,'2026-01-09 11:21:24','2026-06-03 08:37:17'),(6,'Clients','client',0,0,0,0,0,0,0,8,1,'2026-01-09 11:42:13','2026-09-02 05:03:56'),(7,'Projects','project',0,0,0,0,0,0,0,9,1,'2026-01-09 11:45:29','2026-09-02 05:04:04'),(8,'Quotations','estimation',0,0,0,0,0,0,0,7,1,'2026-01-09 11:45:29','2026-09-02 05:03:48'),(9,'R&D Center','rnd',0,0,0,0,0,0,0,10,1,'2026-01-09 11:45:29','2026-09-02 05:04:16'),(10,'Learning Center','training',0,0,0,0,0,0,0,11,1,'2026-01-09 11:45:29','2026-09-02 05:04:26'),(11,'Activity','activity',0,0,0,0,0,0,0,12,1,'2026-01-09 11:45:29','2026-09-02 05:04:35'),(12,'Notifications','notification',0,0,0,0,0,0,0,15,1,'2026-01-09 11:48:06','2026-09-02 05:05:44'),(13,'Vendors','vendor',0,0,0,0,0,0,0,17,1,'2026-01-09 11:48:16','2026-09-02 05:08:47'),(14,'Leads','leads',0,0,0,0,0,0,0,6,1,'2026-01-09 11:48:21','2026-09-02 05:03:37'),(15,'Timesheets','time-sheet',0,0,0,0,0,0,0,16,1,'2026-01-09 11:48:24','2026-09-02 05:06:02'),(16,'Reports','report',0,0,0,0,0,0,0,18,1,'2026-01-09 11:48:29','2026-09-02 05:08:43'),(17,'Visitor','visitor',0,0,0,0,0,0,0,13,1,'2026-01-09 11:48:33','2026-09-02 05:05:12'),(18,'Communication','communication',0,0,0,0,0,0,0,14,1,'2026-01-09 11:48:24','2026-09-02 05:05:36'),(19,NULL,NULL,0,0,0,0,0,0,0,NULL,0,'2026-01-09 11:48:29','2026-01-09 11:48:51'),(20,NULL,NULL,0,0,0,0,0,0,0,NULL,0,'2026-01-09 11:48:33','2026-01-09 11:48:53'),(21,'Branches','branch-list',1,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-02 09:09:50'),(22,'Business Verticals','business-verticals-list',1,1,1,1,0,0,0,2,1,'2026-01-09 11:50:16','2026-06-03 08:33:45'),(23,'Technology Stack','technology-stack',1,1,1,1,0,0,0,3,1,'2026-01-09 11:50:16','2026-06-03 08:34:11'),(24,'Banks','banks-list',1,1,1,1,0,0,0,4,1,'2026-01-09 11:50:16','2026-06-03 08:35:16'),(25,'Account Holding Types','holding-types-list',1,1,1,1,0,0,0,5,1,'2026-01-09 11:50:16','2026-06-03 08:35:18'),(26,'Account Types','account-types-list',1,1,1,1,0,0,0,6,1,'2026-01-09 11:50:16','2026-06-03 08:35:55'),(27,'','',1,1,1,1,0,0,0,7,0,'2026-01-09 11:50:16','2026-06-03 08:36:09'),(28,NULL,'',1,0,0,1,0,0,0,8,0,'2026-01-09 11:50:16','2026-06-03 08:36:10'),(29,'Role Categories','user-categories-list',2,0,0,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 08:43:48'),(30,'Responsibilities','user-responsibilities-list',2,0,0,1,0,0,0,2,1,'2026-01-09 11:50:16','2026-06-03 08:43:49'),(31,'Roles','user-role-list',2,1,1,1,0,0,0,3,1,'2026-01-09 11:50:16','2026-06-03 08:43:51'),(32,'Users','user-list',2,1,1,1,0,0,0,4,1,'2026-01-09 11:50:16','2026-06-03 08:43:53'),(33,'Unverified Users','not-verified-employee',2,1,1,1,0,0,0,5,1,'2026-01-09 11:50:16','2026-06-03 08:43:54'),(34,'Pending Approvals','pending-employee',2,1,1,1,0,0,0,6,1,'2026-01-09 11:50:16','2026-06-03 08:43:57'),(35,'Old Users','old-employee',2,1,1,1,0,0,0,7,1,'2026-01-09 11:50:16','2026-06-03 08:44:07'),(36,'Leave Requests','pending-list',2,1,1,1,0,0,0,8,1,'2026-01-09 11:50:16','2026-06-03 08:44:08'),(37,'Approved Leaves','leave-list',2,1,1,1,0,0,0,9,1,'2026-01-09 11:50:16','2026-06-03 08:44:10'),(38,'Birthdays','birthday',2,1,1,1,0,0,0,10,1,'2026-01-09 11:50:16','2026-06-03 08:44:13'),(39,'User Expense','user-expenses',2,0,0,1,0,0,0,11,1,'2026-01-09 11:50:16','2026-09-02 05:17:10'),(40,'','',2,1,1,1,0,0,0,12,0,'2026-01-09 11:50:16','2026-06-03 08:44:31'),(41,'Fiscal Years','business-financial-year-list',3,1,1,1,0,0,0,1,1,'2026-01-09 12:03:04','2026-06-03 08:47:22'),(42,'Business Settings','default-setting-list',3,0,0,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-09-02 05:15:41'),(43,'HR Policies','hr-policy-list',3,1,1,1,0,0,0,3,1,'2026-01-09 12:03:04','2026-06-03 08:47:24'),(44,'Terms And Condition','terms-and-condition-list',3,1,1,1,0,0,0,4,1,'2026-01-09 12:03:04','2026-06-03 08:47:41'),(45,'Holidays','holiday-list',3,1,1,1,0,0,0,5,1,'2026-01-09 12:03:04','2026-06-03 08:47:42'),(46,'Goals','business-goal-list',3,1,1,1,0,0,0,6,1,'2026-01-09 12:03:04','2026-06-03 08:47:44'),(47,'Milestones','business-sub-goal-list',3,1,1,1,0,0,0,7,1,'2026-01-09 12:03:04','2026-06-03 08:47:45'),(48,'Tasks','business-task-list',3,1,1,1,0,0,0,8,1,'2026-01-09 12:03:04','2026-06-03 08:47:48'),(49,'Performance Dashboard','business-goal-dashboard-list',3,1,1,1,0,0,0,9,1,'2026-01-09 12:03:04','2026-06-03 08:47:51'),(50,'','',3,1,1,1,0,0,0,10,0,'2026-01-09 12:03:04','2026-06-03 08:47:54'),(51,'','',3,1,1,1,0,0,0,11,0,'2026-01-09 12:03:04','2026-06-03 08:48:12'),(52,'Asset Categories','asset-type-list',4,1,1,1,0,0,0,1,1,'2026-01-09 12:03:04','2026-06-03 08:48:45'),(53,'Asset','asset-list',4,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 08:48:48'),(54,'','',4,1,1,1,0,0,0,3,0,'2026-01-09 12:03:04','2026-06-03 08:49:10'),(55,'','',4,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 08:49:15'),(56,'Hostings','service-hosting-list',5,1,1,1,0,0,0,1,1,'2026-01-09 12:03:04','2026-06-03 08:55:34'),(57,'Services Catalog','service-service-list',5,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 08:55:40'),(58,'Service Dashboard','service-dashboard-list',5,1,1,1,0,0,0,3,1,'2026-01-09 12:03:04','2026-06-03 08:55:43'),(59,'','',5,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 08:55:46'),(60,'','',5,1,1,1,0,0,0,5,0,'2026-01-09 11:50:16','2026-06-03 08:55:50'),(61,'Client List','client-list',6,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 08:55:54'),(62,'Download Timesheet','client-download-time-sheet-list',6,1,1,1,0,0,0,2,1,'2026-01-09 11:50:16','2026-06-03 08:55:58'),(63,'Upload Timesheet','client-upload-time-sheet-list',6,1,1,1,0,0,0,3,1,'2026-01-09 11:50:16','2026-06-03 08:56:02'),(64,'','',6,1,1,1,0,0,0,4,0,'2026-01-09 11:50:16','2026-06-03 08:56:07'),(65,'','',6,1,1,1,0,0,0,5,0,'2026-01-09 11:50:16','2026-06-03 08:56:11'),(66,'Role List','roles-list',7,1,1,1,0,0,0,1,1,'2026-01-09 12:03:04','2026-06-03 08:56:50'),(67,'Product List','product-list',7,1,1,1,0,0,0,3,1,'2026-01-09 11:50:16','2026-09-02 06:20:20'),(68,'Project List','project-list',7,1,1,1,0,0,0,4,1,'2026-01-09 11:50:16','2026-09-02 06:20:23'),(69,'Project Completed List','project-completed-list',7,1,1,1,0,0,0,5,1,'2026-01-09 12:03:04','2026-09-02 06:20:25'),(70,'Project Dashboard','project-dashboard-list',7,1,1,1,0,0,0,6,1,'2026-01-09 12:03:04','2026-09-02 06:20:29'),(71,'Deployment Target List','deployment-target-list',7,1,1,1,0,0,0,7,1,'2026-01-09 11:50:16','2026-09-02 06:20:31'),(72,'Check List','check-list',7,1,1,1,0,0,0,8,1,'2026-01-09 11:50:16','2026-09-02 06:20:33'),(73,'Common Modules List','project-completed-list',7,1,1,1,0,0,0,9,1,'2026-01-09 12:03:04','2026-09-02 06:20:36'),(74,'Project Related Access','user-access-list',7,1,1,1,0,0,0,10,1,'2026-01-09 11:50:16','2026-09-02 06:20:39'),(75,'Delivery Department List','delivery-department-list',7,1,1,1,0,0,0,11,1,'2026-01-09 12:03:04','2026-09-02 06:20:42'),(76,'Ideabox List','ideabox-list',7,1,1,1,0,0,0,2,1,'2026-01-09 11:50:16','2026-09-02 06:20:10'),(77,'','',7,1,1,1,0,0,0,12,0,'2026-01-09 12:03:04','2026-06-03 09:01:32'),(78,'Estimation Type List','estimation-type-list',8,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 09:03:32'),(79,'Estimation List','estimation-list',8,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 09:03:57'),(80,'','',8,1,1,1,0,0,0,3,0,'2026-01-09 11:50:16','2026-06-03 09:02:47'),(81,'','',8,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 09:02:50'),(82,'R&D Keyword List','rnd-keyword-list',9,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 09:04:37'),(83,'R&D List','rnd-list',9,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 09:04:30'),(84,'','',9,1,1,1,0,0,0,3,0,'2026-01-09 11:50:16','2026-06-03 09:03:10'),(85,'','',9,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 09:03:11'),(86,'Training List','training-list',10,1,1,1,0,0,0,1,1,'2026-01-09 12:03:04','2026-06-03 09:06:09'),(87,'','',10,1,1,1,0,0,0,2,0,'2026-01-09 11:50:16','2026-06-03 09:05:44'),(88,'','',10,1,1,1,0,0,0,3,0,'2026-01-09 12:03:04','2026-06-03 09:05:47'),(89,'Activity List','activity-list',11,1,1,1,0,0,0,1,1,'2026-01-09 12:03:04','2026-06-03 09:07:09'),(90,'','',11,1,1,1,0,0,0,2,0,'2026-01-09 11:50:16','2026-06-03 09:05:44'),(91,'','',11,1,1,1,0,0,0,3,0,'2026-01-09 12:03:04','2026-06-03 09:05:47'),(92,'Notification','notification-list',12,1,1,1,0,0,0,1,1,'2026-01-09 12:03:04','2026-06-03 09:09:29'),(93,'','',12,1,1,1,0,0,0,2,0,'2026-01-09 11:50:16','2026-06-03 09:09:20'),(94,'','',12,1,1,1,0,0,0,3,0,'2026-01-09 12:03:04','2026-06-03 09:09:23'),(95,'Vendor List','vendor-list',13,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 09:10:45'),(96,'Vendor type List','vendor-type-list',13,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 09:10:47'),(97,'','',13,1,1,1,0,0,0,3,0,'2026-01-09 11:50:16','2026-06-03 09:10:50'),(98,'','',13,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 09:10:53'),(99,'Leads','lead-list',14,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 09:12:14'),(100,'Lead Type','lead-type-list',14,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 09:12:22'),(101,'','',14,1,1,1,0,0,0,3,0,'2026-01-09 11:50:16','2026-06-03 09:12:43'),(102,'','',14,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 09:12:47'),(103,'Time Sheet','user-time-sheet-list',15,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 09:13:18'),(104,'Time Sheet Type','time-sheet-type',15,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 09:13:32'),(105,'','',15,1,1,1,0,0,0,3,0,'2026-01-09 11:50:16','2026-06-03 09:12:55'),(106,'','',15,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 09:12:58'),(107,'Month Report','month-report',16,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-06-03 09:14:53'),(108,'Year Report','year-report',16,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-06-03 09:15:05'),(109,'Project Report','poject-report',16,1,1,1,0,0,0,3,1,'2026-01-09 11:50:16','2026-06-03 09:15:10'),(110,'','',16,1,1,1,0,0,0,4,0,'2026-01-09 12:03:04','2026-06-03 09:14:11'),(111,'Visitor','visitor-list',17,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-09-02 05:12:19'),(112,'','',17,1,1,1,0,0,0,2,0,'2026-01-09 12:03:04','2026-06-03 09:14:11'),(113,'Communication Type','communication-type-list',18,1,1,1,0,0,0,1,1,'2026-01-09 11:50:16','2026-09-02 05:12:44'),(114,'Communication','communication-list',18,1,1,1,0,0,0,2,1,'2026-01-09 12:03:04','2026-09-02 05:13:15');
/*!40000 ALTER TABLE `user_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_accounts`
--

DROP TABLE IF EXISTS `user_accounts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `bank_name` varchar(255) NOT NULL,
  `account_type` varchar(255) NOT NULL,
  `account_holder_type` varchar(255) NOT NULL,
  `account_name` varchar(255) NOT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `ifsc_code` varchar(255) DEFAULT NULL,
  `mmid` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_accounts`
--

LOCK TABLES `user_accounts` WRITE;
/*!40000 ALTER TABLE `user_accounts` DISABLE KEYS */;
INSERT INTO `user_accounts` VALUES (1,2,'2','3','1','PARTHA R','4444444444','HDFC123',NULL,1,'2026-04-15 04:59:08','2026-04-15 04:59:08'),(2,4,'9','2','6','jzjkxSZx','xsxxs','dsadsa',NULL,1,'2026-06-04 03:28:20','2026-06-04 03:28:20'),(3,7,'1','1','1','hh','jjk','kk',NULL,1,'2026-07-06 02:39:14','2026-07-06 02:39:14');
/*!40000 ALTER TABLE `user_accounts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_activities`
--

DROP TABLE IF EXISTS `user_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_activities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `sub_type_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_activities`
--

LOCK TABLES `user_activities` WRITE;
/*!40000 ALTER TABLE `user_activities` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_asset_histories`
--

DROP TABLE IF EXISTS `user_asset_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_asset_histories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_asset_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_asset_histories`
--

LOCK TABLES `user_asset_histories` WRITE;
/*!40000 ALTER TABLE `user_asset_histories` DISABLE KEYS */;
INSERT INTO `user_asset_histories` VALUES (1,2,2,'2026-07-01',NULL,1,'2026-07-01 02:54:24','2026-07-01 02:54:24');
/*!40000 ALTER TABLE `user_asset_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_asset_maintenances`
--

DROP TABLE IF EXISTS `user_asset_maintenances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_asset_maintenances` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_asset_id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_asset_maintenances`
--

LOCK TABLES `user_asset_maintenances` WRITE;
/*!40000 ALTER TABLE `user_asset_maintenances` DISABLE KEYS */;
INSERT INTO `user_asset_maintenances` VALUES (1,1,'2026-06-12','BSJSJS',100,'ssss',1,'2026-06-02 03:58:21','2026-06-02 03:58:21');
/*!40000 ALTER TABLE `user_asset_maintenances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_asset_types`
--

DROP TABLE IF EXISTS `user_asset_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_asset_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_asset_types`
--

LOCK TABLES `user_asset_types` WRITE;
/*!40000 ALTER TABLE `user_asset_types` DISABLE KEYS */;
INSERT INTO `user_asset_types` VALUES (1,2,NULL,'MACHINE',1,'2026-04-15 04:57:51','2026-04-15 04:57:51'),(2,4,7,'Test',1,'2026-07-06 02:38:41','2026-07-06 02:38:41');
/*!40000 ALTER TABLE `user_asset_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_assets`
--

DROP TABLE IF EXISTS `user_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_assets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `asset_type_id` int(11) NOT NULL,
  `type` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_assets`
--

LOCK TABLES `user_assets` WRITE;
/*!40000 ALTER TABLE `user_assets` DISABLE KEYS */;
INSERT INTO `user_assets` VALUES (1,2,2,1,'asddf','APPLE','xassasdsad',1,'2026-04-15 04:58:28','2026-04-15 04:58:28'),(2,2,2,1,'zxzcxzc','Apple Inc.','Machine',1,'2026-06-04 03:27:46','2026-07-01 02:54:24'),(3,4,7,2,NULL,'Test',NULL,1,'2026-07-06 02:38:46','2026-07-06 02:38:46');
/*!40000 ALTER TABLE `user_assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_assignments`
--

DROP TABLE IF EXISTS `user_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_assignments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_assignments`
--

LOCK TABLES `user_assignments` WRITE;
/*!40000 ALTER TABLE `user_assignments` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_communications`
--

DROP TABLE IF EXISTS `user_communications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_communications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_type` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_readed` tinyint(1) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_communications`
--

LOCK TABLES `user_communications` WRITE;
/*!40000 ALTER TABLE `user_communications` DISABLE KEYS */;
INSERT INTO `user_communications` VALUES (1,4,7,'company','Hi',1,1,'2026-07-06 02:40:31','2026-07-06 03:38:25'),(2,4,7,'user','ok',0,1,'2026-07-06 02:40:44','2026-07-06 02:40:44');
/*!40000 ALTER TABLE `user_communications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_expenses`
--

DROP TABLE IF EXISTS `user_expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_expenses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` double(10,2) NOT NULL,
  `date` date DEFAULT NULL,
  `description` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_expenses`
--

LOCK TABLES `user_expenses` WRITE;
/*!40000 ALTER TABLE `user_expenses` DISABLE KEYS */;
INSERT INTO `user_expenses` VALUES (2,2,2,'dsf',1899.00,'2024-08-08','dsf',1,1,'2026-08-28 04:12:19','2026-08-31 01:35:22');
/*!40000 ALTER TABLE `user_expenses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_issues`
--

DROP TABLE IF EXISTS `user_issues`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_issues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `issue_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `assing_to` int(11) NOT NULL,
  `assing_by` int(11) NOT NULL,
  `created` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_issues`
--

LOCK TABLES `user_issues` WRITE;
/*!40000 ALTER TABLE `user_issues` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_issues` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_leaves`
--

DROP TABLE IF EXISTS `user_leaves`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_leaves` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `leave_type` int(11) DEFAULT NULL,
  `leave_hours` int(11) DEFAULT NULL,
  `from_time` time DEFAULT NULL,
  `to_time` time DEFAULT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `leave_reason` tinytext DEFAULT NULL,
  `accept_comment` tinytext DEFAULT NULL,
  `accept_user_id` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 2 COMMENT '0 for Reject, 1 for Grant, 2 for In Review',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK1_leave_user_id` (`user_id`),
  CONSTRAINT `FK1_leave_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_leaves`
--

LOCK TABLES `user_leaves` WRITE;
/*!40000 ALTER TABLE `user_leaves` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_leaves` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_locations`
--

DROP TABLE IF EXISTS `user_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_locations` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `device_type` enum('A','W','I') NOT NULL COMMENT 'A for Android, W for Windows, I for Iphone',
  `accuracy` bigint(20) DEFAULT NULL,
  `latitude` double DEFAULT NULL,
  `longitude` double DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK1_device_user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_locations`
--

LOCK TABLES `user_locations` WRITE;
/*!40000 ALTER TABLE `user_locations` DISABLE KEYS */;
INSERT INTO `user_locations` VALUES (1,2,1,2,'HOME',NULL,'W',35,22.600221272504974,88.40007292166491,1,1,'2026-04-15 04:59:43','2026-04-15 05:00:34'),(2,2,1,2,'H',NULL,'W',163,23.150171,87.277518,0,1,'2026-06-01 05:44:02','2026-06-01 05:44:02'),(3,2,1,4,'home',NULL,'W',40,22.60633563861853,88.42556762993519,1,1,'2026-06-04 03:28:53','2026-06-04 03:28:53'),(4,2,1,2,'Randhir',NULL,'W',500,25.870827,86.479836,0,1,'2026-07-02 01:54:50','2026-07-02 01:54:50'),(5,4,3,7,'Home',NULL,'W',381,25.870839750000002,86.47974225,0,1,'2026-07-06 02:39:45','2026-07-06 02:39:45');
/*!40000 ALTER TABLE `user_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_notes`
--

DROP TABLE IF EXISTS `user_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_notes` (
  `user_note_id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `note_text` longtext NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`user_note_id`),
  KEY `FK_user_notes_users` (`user_id`),
  CONSTRAINT `FK_user_notes_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_notes`
--

LOCK TABLES `user_notes` WRITE;
/*!40000 ALTER TABLE `user_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_notifications`
--

DROP TABLE IF EXISTS `user_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type_key` varchar(50) DEFAULT NULL,
  `sub_type_key` varchar(50) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `is_readed` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_notifications`
--

LOCK TABLES `user_notifications` WRITE;
/*!40000 ALTER TABLE `user_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_projects`
--

DROP TABLE IF EXISTS `user_projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_projects` (
  `user_project_id` int(11) NOT NULL AUTO_INCREMENT,
  `project_id` int(11) NOT NULL,
  `module_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `total_hrs` time NOT NULL,
  `job_date` date NOT NULL,
  `notes` text NOT NULL,
  PRIMARY KEY (`user_project_id`),
  KEY `FK1_assign_project_id` (`project_id`),
  KEY `FK2_assign_user_id` (`user_id`),
  CONSTRAINT `FK1_assign_project_id` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK2_assign_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_projects`
--

LOCK TABLES `user_projects` WRITE;
/*!40000 ALTER TABLE `user_projects` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_reach_uses`
--

DROP TABLE IF EXISTS `user_reach_uses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_reach_uses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_reach_uses`
--

LOCK TABLES `user_reach_uses` WRITE;
/*!40000 ALTER TABLE `user_reach_uses` DISABLE KEYS */;
INSERT INTO `user_reach_uses` VALUES (1,'qewftsrd@immenseignite.info','5875','igspkqyiwlrylkejwpwimgwtvmqhqk',1,'2026-08-24 15:07:45','2026-08-24 15:07:45'),(2,'no-reply967867@gmail.com','83214518476','Hello, \r\n \r\nMP3 source for DJ\'s and music addicts. https://sceneflac.blogspot.com \r\naccess music library: https://www.0daymusic.org \r\n0DAY music scene releases BEATPORT, traxsource, \r\nDJ producer applications full labels, music videos, \r\n \r\nBest regards \r\nEliseo',1,'2026-10-20 02:55:33','2026-10-20 02:55:33');
/*!40000 ALTER TABLE `user_reach_uses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_accepts`
--

DROP TABLE IF EXISTS `user_role_accepts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_accepts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_role_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_accepts`
--

LOCK TABLES `user_role_accepts` WRITE;
/*!40000 ALTER TABLE `user_role_accepts` DISABLE KEYS */;
INSERT INTO `user_role_accepts` VALUES (1,4,5,1,'2026-06-08 05:41:50','2026-06-08 05:41:50'),(2,9,7,1,'2026-07-06 02:09:40','2026-07-06 02:09:40'),(3,1,2,1,'2026-08-26 05:29:45','2026-08-26 05:29:45');
/*!40000 ALTER TABLE `user_role_accepts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_accesses`
--

DROP TABLE IF EXISTS `user_role_accesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_accesses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_role_id` bigint(20) DEFAULT NULL,
  `user_access_id` bigint(20) NOT NULL,
  `parent_id` tinyint(1) NOT NULL DEFAULT 0,
  `is_add` tinyint(1) NOT NULL DEFAULT 0,
  `is_edit` tinyint(1) NOT NULL DEFAULT 0,
  `is_list` tinyint(1) NOT NULL DEFAULT 0,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  `is_export` tinyint(1) NOT NULL DEFAULT 0,
  `order` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=710 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_accesses`
--

LOCK TABLES `user_role_accesses` WRITE;
/*!40000 ALTER TABLE `user_role_accesses` DISABLE KEYS */;
INSERT INTO `user_role_accesses` VALUES (185,2,21,1,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(186,2,22,1,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(187,2,23,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(188,2,24,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(189,2,25,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(190,2,26,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(191,2,27,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(192,2,28,2,0,0,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(193,2,29,2,0,0,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(194,2,30,2,0,0,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(195,2,31,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(196,2,32,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(197,2,33,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(198,2,34,3,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(199,2,35,3,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(200,2,36,3,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(201,2,37,3,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(202,2,38,3,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(203,2,39,3,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(204,2,40,3,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(205,2,41,4,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(206,2,42,4,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(207,2,43,4,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(208,2,44,5,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(209,2,45,7,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(210,2,46,8,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(211,2,47,8,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(212,2,48,9,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(213,2,49,9,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(214,2,50,10,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(215,2,51,10,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(216,2,52,11,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(217,2,53,11,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(218,2,54,11,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(219,2,55,6,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(220,2,62,6,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(221,2,63,6,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(222,2,64,6,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(223,2,65,6,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(224,2,67,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(225,2,68,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(226,2,69,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(227,2,70,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(228,2,71,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(229,2,72,2,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(230,2,73,6,1,1,1,0,0,NULL,1,'2026-05-28 04:28:04','2026-05-28 04:28:04'),(231,1,21,1,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(232,1,22,1,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(233,1,23,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(234,1,24,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(235,1,25,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(236,1,26,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(237,1,27,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(238,1,28,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(239,1,29,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(240,1,30,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(241,1,31,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(242,1,32,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(243,1,33,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(244,1,34,3,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(245,1,35,3,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(246,1,36,3,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(247,1,37,3,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(248,1,38,3,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(249,1,39,3,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(250,1,40,3,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(251,1,41,4,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(252,1,42,4,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(253,1,43,4,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(254,1,44,5,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(255,1,45,7,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(256,1,46,8,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(257,1,47,8,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(258,1,48,9,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(259,1,49,9,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(260,1,50,10,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(261,1,51,10,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(262,1,52,11,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(263,1,53,11,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(264,1,54,11,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(265,1,55,6,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(266,1,62,6,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(267,1,63,6,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(268,1,64,6,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(269,1,65,6,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(270,1,67,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(271,1,68,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(272,1,69,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(273,1,70,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(274,1,71,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(275,1,72,2,0,0,0,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(276,1,73,6,1,1,1,0,0,NULL,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(323,3,21,1,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(324,3,22,1,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(325,3,23,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(326,3,24,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(327,3,25,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(328,3,26,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(329,3,27,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(330,3,28,2,0,0,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(331,3,29,2,0,0,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(332,3,30,2,0,0,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(333,3,31,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(334,3,32,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(335,3,33,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(336,3,34,3,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(337,3,35,3,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(338,3,36,3,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(339,3,37,3,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(340,3,38,3,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(341,3,39,3,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(342,3,40,3,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(343,3,41,4,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(344,3,42,4,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(345,3,43,4,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(346,3,44,5,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(347,3,45,7,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(348,3,46,8,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(349,3,47,8,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(350,3,48,9,0,0,0,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(351,3,49,9,0,0,0,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(352,3,50,10,0,0,0,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(353,3,51,10,0,0,0,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(354,3,52,11,0,0,0,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(355,3,53,11,0,0,0,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(356,3,54,11,0,0,0,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(357,3,55,6,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(358,3,62,6,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(359,3,63,6,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(360,3,64,6,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(361,3,65,6,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(362,3,67,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(363,3,68,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(364,3,69,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(365,3,70,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(366,3,71,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(367,3,72,2,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(368,3,73,6,1,1,1,0,0,NULL,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(369,4,21,1,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(370,4,22,1,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(371,4,23,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(372,4,24,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(373,4,25,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(374,4,26,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(375,4,27,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(376,4,28,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(377,4,29,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(378,4,30,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(379,4,31,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(380,4,32,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(381,4,33,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(382,4,34,3,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(383,4,35,3,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(384,4,36,3,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(385,4,37,3,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(386,4,38,3,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(387,4,39,3,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(388,4,40,3,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(389,4,41,4,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(390,4,42,4,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(391,4,43,4,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(392,4,44,5,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(393,4,45,7,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(394,4,46,8,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(395,4,47,8,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(396,4,48,9,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(397,4,49,9,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(398,4,50,10,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(399,4,51,10,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(400,4,52,11,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(401,4,53,11,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(402,4,54,11,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(403,4,55,6,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(404,4,62,6,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(405,4,63,6,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(406,4,64,6,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(407,4,65,6,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(408,4,67,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(409,4,68,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(410,4,69,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(411,4,70,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(412,4,71,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(413,4,72,2,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(414,4,73,6,0,0,0,0,0,NULL,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(415,5,21,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(416,5,22,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(417,5,23,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(418,5,24,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(419,5,25,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(420,5,26,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(421,5,29,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(422,5,30,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(423,5,31,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(424,5,32,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(425,5,33,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(426,5,34,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(427,5,35,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(428,5,36,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(429,5,37,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(430,5,38,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(431,5,41,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(432,5,42,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(433,5,43,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(434,5,44,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(435,5,45,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(436,5,46,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(437,5,47,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(438,5,48,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(439,5,49,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(440,5,52,4,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(441,5,53,4,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(442,5,56,5,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(443,5,57,5,0,0,0,0,0,NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(444,5,58,5,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(445,5,61,6,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(446,5,62,6,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(447,5,63,6,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(448,5,66,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(449,5,67,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(450,5,68,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(451,5,69,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(452,5,70,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(453,5,71,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(454,5,72,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(455,5,73,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(456,5,74,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(457,5,75,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(458,5,78,8,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(459,5,79,8,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(460,5,82,9,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(461,5,83,9,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(462,5,86,10,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(463,5,89,11,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(464,5,92,12,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(465,5,95,13,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(466,5,96,13,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(467,5,99,14,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(468,5,100,14,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(469,5,103,15,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(470,5,104,15,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(471,5,107,16,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(472,5,108,16,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(473,5,109,16,0,0,0,0,0,NULL,1,'2026-06-04 02:59:04','2026-06-04 02:59:04'),(474,6,21,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(475,6,22,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(476,6,23,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(477,6,24,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(478,6,25,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(479,6,26,1,1,1,1,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(480,6,29,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(481,6,30,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(482,6,31,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(483,6,32,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(484,6,33,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(485,6,34,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(486,6,35,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(487,6,36,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(488,6,37,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(489,6,38,2,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(490,6,41,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(491,6,42,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(492,6,43,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(493,6,44,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(494,6,45,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(495,6,46,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(496,6,47,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(497,6,48,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(498,6,49,3,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(499,6,52,4,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(500,6,53,4,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(501,6,56,5,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(502,6,57,5,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(503,6,58,5,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(504,6,61,6,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(505,6,62,6,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(506,6,63,6,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(507,6,66,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(508,6,67,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(509,6,68,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(510,6,69,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(511,6,70,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(512,6,71,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(513,6,72,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(514,6,73,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(515,6,74,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(516,6,75,7,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(517,6,78,8,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(518,6,79,8,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(519,6,82,9,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(520,6,83,9,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(521,6,86,10,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(522,6,89,11,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(523,6,92,12,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(524,6,95,13,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(525,6,96,13,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(526,6,99,14,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(527,6,100,14,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(528,6,103,15,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(529,6,104,15,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(530,6,107,16,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(531,6,108,16,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(532,6,109,16,0,0,0,0,0,NULL,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(533,7,21,1,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(534,7,22,1,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(535,7,23,1,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(536,7,24,1,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(537,7,25,1,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(538,7,26,1,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(539,7,29,2,0,0,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(540,7,30,2,0,0,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(541,7,31,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(542,7,32,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(543,7,33,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(544,7,34,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(545,7,35,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(546,7,36,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(547,7,37,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(548,7,38,2,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(549,7,41,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(550,7,42,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(551,7,43,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(552,7,44,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(553,7,45,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(554,7,46,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(555,7,47,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(556,7,48,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(557,7,49,3,1,1,1,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(558,7,52,4,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(559,7,53,4,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(560,7,56,5,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(561,7,57,5,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(562,7,58,5,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(563,7,61,6,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(564,7,62,6,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(565,7,63,6,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(566,7,66,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(567,7,67,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(568,7,68,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(569,7,69,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(570,7,70,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(571,7,71,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(572,7,72,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(573,7,73,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(574,7,74,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(575,7,75,7,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(576,7,78,8,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(577,7,79,8,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(578,7,82,9,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(579,7,83,9,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(580,7,86,10,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(581,7,89,11,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(582,7,92,12,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(583,7,95,13,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(584,7,96,13,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(585,7,99,14,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(586,7,100,14,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(587,7,103,15,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(588,7,104,15,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(589,7,107,16,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(590,7,108,16,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(591,7,109,16,0,0,0,0,0,NULL,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(592,8,21,1,1,1,1,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(593,8,22,1,1,1,1,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(594,8,23,1,1,1,1,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(595,8,24,1,1,1,1,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(596,8,25,1,1,1,1,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(597,8,26,1,1,1,1,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(598,8,29,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(599,8,30,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(600,8,31,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(601,8,32,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(602,8,33,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(603,8,34,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(604,8,35,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(605,8,36,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(606,8,37,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(607,8,38,2,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(608,8,41,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(609,8,42,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(610,8,43,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(611,8,44,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(612,8,45,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(613,8,46,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(614,8,47,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(615,8,48,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(616,8,49,3,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(617,8,52,4,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(618,8,53,4,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(619,8,56,5,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(620,8,57,5,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(621,8,58,5,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(622,8,61,6,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(623,8,62,6,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(624,8,63,6,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(625,8,66,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(626,8,67,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(627,8,68,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(628,8,69,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(629,8,70,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(630,8,71,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(631,8,72,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(632,8,73,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(633,8,74,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(634,8,75,7,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(635,8,78,8,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(636,8,79,8,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(637,8,82,9,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(638,8,83,9,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(639,8,86,10,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(640,8,89,11,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(641,8,92,12,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(642,8,95,13,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(643,8,96,13,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(644,8,99,14,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(645,8,100,14,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(646,8,103,15,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(647,8,104,15,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(648,8,107,16,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(649,8,108,16,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(650,8,109,16,0,0,0,0,0,NULL,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(651,9,21,1,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(652,9,22,1,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(653,9,23,1,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(654,9,24,1,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(655,9,25,1,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(656,9,26,1,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(657,9,29,2,0,0,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(658,9,30,2,0,0,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(659,9,31,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(660,9,32,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(661,9,33,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(662,9,34,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(663,9,35,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(664,9,36,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(665,9,37,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(666,9,38,2,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(667,9,41,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(668,9,42,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(669,9,43,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(670,9,44,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(671,9,45,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(672,9,46,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(673,9,47,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(674,9,48,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(675,9,49,3,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(676,9,52,4,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(677,9,53,4,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(678,9,56,5,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(679,9,57,5,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(680,9,58,5,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(681,9,61,6,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(682,9,62,6,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(683,9,63,6,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(684,9,66,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(685,9,67,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(686,9,68,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(687,9,69,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(688,9,70,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(689,9,71,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(690,9,72,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(691,9,73,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(692,9,74,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(693,9,75,7,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(694,9,78,8,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(695,9,79,8,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(696,9,82,9,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(697,9,83,9,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(698,9,86,10,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(699,9,89,11,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(700,9,92,12,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(701,9,95,13,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(702,9,96,13,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(703,9,99,14,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(704,9,100,14,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(705,9,103,15,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(706,9,104,15,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(707,9,107,16,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(708,9,108,16,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43'),(709,9,109,16,1,1,1,0,0,NULL,1,'2026-07-06 01:57:43','2026-07-06 01:57:43');
/*!40000 ALTER TABLE `user_role_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_assignments`
--

DROP TABLE IF EXISTS `user_role_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_assignments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_role_id` int(11) DEFAULT NULL,
  `user_role_type_id` int(11) DEFAULT NULL,
  `percentage` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_assignments`
--

LOCK TABLES `user_role_assignments` WRITE;
/*!40000 ALTER TABLE `user_role_assignments` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_role_assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_histories`
--

DROP TABLE IF EXISTS `user_role_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_histories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_histories`
--

LOCK TABLES `user_role_histories` WRITE;
/*!40000 ALTER TABLE `user_role_histories` DISABLE KEYS */;
INSERT INTO `user_role_histories` VALUES (1,2,3,3,'2026-05-28',NULL,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(2,2,4,1,'2026-06-04',NULL,1,'2026-06-04 03:03:26','2026-06-04 03:03:26'),(3,2,5,4,'2026-06-08',NULL,1,'2026-06-08 05:38:21','2026-06-08 05:38:21'),(4,2,6,7,'2026-06-08',NULL,1,'2026-06-08 06:13:00','2026-06-08 06:13:00'),(5,4,7,9,'2026-07-06',NULL,1,'2026-07-06 02:07:01','2026-07-06 02:07:01');
/*!40000 ALTER TABLE `user_role_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_history_details`
--

DROP TABLE IF EXISTS `user_role_history_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_history_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `user_role_history_id` int(11) DEFAULT NULL,
  `user_role_type_id` int(11) DEFAULT NULL,
  `percentage` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_history_details`
--

LOCK TABLES `user_role_history_details` WRITE;
/*!40000 ALTER TABLE `user_role_history_details` DISABLE KEYS */;
INSERT INTO `user_role_history_details` VALUES (1,3,1,5,50,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(2,3,1,3,30,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(3,3,1,4,20,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(4,4,2,2,100,1,'2026-06-04 03:03:26','2026-06-04 03:03:26'),(5,5,3,9,100,1,'2026-06-08 05:38:21','2026-06-08 05:38:21'),(6,6,4,15,50,1,'2026-06-08 06:13:00','2026-06-08 06:13:00'),(7,6,4,14,50,1,'2026-06-08 06:13:00','2026-06-08 06:13:00'),(8,7,5,17,1,1,'2026-07-06 02:07:01','2026-07-06 02:07:01');
/*!40000 ALTER TABLE `user_role_history_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_metrics`
--

DROP TABLE IF EXISTS `user_role_metrics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_metrics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `role_metric_id` int(11) NOT NULL,
  `value` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_metrics`
--

LOCK TABLES `user_role_metrics` WRITE;
/*!40000 ALTER TABLE `user_role_metrics` DISABLE KEYS */;
INSERT INTO `user_role_metrics` VALUES (1,7,5,'2',1,'2026-07-06 02:07:01','2026-07-06 02:07:01'),(2,7,6,'3',1,'2026-07-06 02:07:01','2026-07-06 02:07:01');
/*!40000 ALTER TABLE `user_role_metrics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_responsibilities`
--

DROP TABLE IF EXISTS `user_role_responsibilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_responsibilities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_role_id` int(11) DEFAULT NULL,
  `user_role_detail_id` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_responsibilities`
--

LOCK TABLES `user_role_responsibilities` WRITE;
/*!40000 ALTER TABLE `user_role_responsibilities` DISABLE KEYS */;
INSERT INTO `user_role_responsibilities` VALUES (2,1,1,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(6,3,1,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(7,3,2,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(8,3,3,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(9,4,3,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(10,5,1,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(11,5,3,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(12,6,1,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(13,6,3,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(14,7,2,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(15,7,1,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(16,8,1,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(17,9,4,1,'2026-07-06 01:57:43','2026-07-06 01:57:43');
/*!40000 ALTER TABLE `user_role_responsibilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_role_user_role_types`
--

DROP TABLE IF EXISTS `user_role_user_role_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_role_user_role_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_role_id` int(11) DEFAULT NULL,
  `user_role_type_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_role_user_role_types`
--

LOCK TABLES `user_role_user_role_types` WRITE;
/*!40000 ALTER TABLE `user_role_user_role_types` DISABLE KEYS */;
INSERT INTO `user_role_user_role_types` VALUES (5,1,1,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(6,1,2,1,'2026-05-28 04:29:42','2026-05-28 04:29:42'),(10,2,2,1,'2026-05-28 04:33:59','2026-05-28 04:33:59'),(14,3,1,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(15,3,2,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(16,3,3,1,'2026-05-28 05:33:47','2026-05-28 05:33:47'),(17,4,1,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(18,4,2,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(19,4,3,1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(20,5,1,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(21,5,2,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(22,5,3,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(23,6,1,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(24,6,2,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(25,6,3,1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(26,7,2,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(27,7,3,1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(28,8,2,1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(29,9,4,1,'2026-07-06 01:57:43','2026-07-06 01:57:43');
/*!40000 ALTER TABLE `user_role_user_role_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` bigint(20) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,2,'Test Role','<p>Test Role</p><p>Test Role</p><p>Test Role</p><p>Test Role</p><p>Test Role</p><p>Test Role</p>',1,'2026-04-06 07:23:21','2026-04-08 01:31:47'),(2,2,'FOUNDER','',1,'2026-05-27 01:32:52','2026-05-28 04:28:04'),(3,2,'BUSINESS FOUNDER','<p>A business owner is responsible for building the business in all parameters, like monetary, people, clients, business departments, and reducing dependency on themselves to improve consistency of actions and results in the business</p>',1,'2026-05-28 05:06:53','2026-05-28 05:06:53'),(4,2,'ZABINGO SOFTWARES','<p>okk</p>',1,'2026-06-02 03:59:46','2026-06-02 03:59:46'),(5,2,'NEW ROLE DATA',NULL,1,'2026-06-04 02:59:03','2026-06-04 02:59:03'),(6,2,'NEW ROLE DATA','<p>test&nbsp;</p>',1,'2026-06-04 02:59:28','2026-06-04 02:59:28'),(7,2,'TEST ROLE 8TH JUN 2026','<p>Add Products and Manage business</p>',1,'2026-06-08 05:25:23','2026-06-08 05:25:23'),(8,2,'n bbmmnmbn','<p>nmbb</p>',1,'2026-06-09 01:28:17','2026-06-09 01:28:17'),(9,4,'Test 1 All','<p>RR</p>',1,'2026-07-06 01:57:43','2026-07-06 01:57:43');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_social_media_platforms`
--

DROP TABLE IF EXISTS `user_social_media_platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_social_media_platforms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `social_media_platform_id` varchar(20) DEFAULT NULL,
  `platform_name` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_social_media_platforms`
--

LOCK TABLES `user_social_media_platforms` WRITE;
/*!40000 ALTER TABLE `user_social_media_platforms` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_social_media_platforms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_technologies`
--

DROP TABLE IF EXISTS `user_technologies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_technologies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `rate` tinyint(2) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_technologies`
--

LOCK TABLES `user_technologies` WRITE;
/*!40000 ALTER TABLE `user_technologies` DISABLE KEYS */;
INSERT INTO `user_technologies` VALUES (1,'1',5,1,'2026-04-15 04:59:27','2026-04-15 04:59:27',2),(2,'2',5,1,'2026-04-15 05:00:16','2026-04-15 05:00:16',2),(3,'1',2,1,'2026-06-04 03:28:36','2026-06-04 03:28:36',4),(4,'3',1,1,'2026-07-06 02:39:37','2026-07-06 02:39:37',7);
/*!40000 ALTER TABLE `user_technologies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_time_sheets`
--

DROP TABLE IF EXISTS `user_time_sheets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_time_sheets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `work_type_id` varchar(20) DEFAULT NULL,
  `project_version_id` int(11) DEFAULT NULL,
  `project_module_id` int(11) DEFAULT NULL,
  `project_rnd_id` int(11) DEFAULT NULL,
  `project_developent_id` int(11) DEFAULT NULL,
  `project_issue_id` int(11) DEFAULT NULL,
  `project_change_request_id` int(11) DEFAULT NULL,
  `training_id` int(11) DEFAULT NULL,
  `rnd_id` int(11) DEFAULT NULL,
  `activity_id` int(11) DEFAULT NULL,
  `time_sheet_type_id` int(11) DEFAULT NULL,
  `sheet_date` date DEFAULT NULL,
  `hours` int(11) NOT NULL,
  `minutes` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `approved_by` int(11) DEFAULT NULL,
  `approved_date` timestamp NULL DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_time_sheets`
--

LOCK TABLES `user_time_sheets` WRITE;
/*!40000 ALTER TABLE `user_time_sheets` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_time_sheets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_types`
--

DROP TABLE IF EXISTS `user_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_types`
--

LOCK TABLES `user_types` WRITE;
/*!40000 ALTER TABLE `user_types` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_user_role_details`
--

DROP TABLE IF EXISTS `user_user_role_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_user_role_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `user_role_type_id` int(11) DEFAULT NULL,
  `percentage` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_user_role_details`
--

LOCK TABLES `user_user_role_details` WRITE;
/*!40000 ALTER TABLE `user_user_role_details` DISABLE KEYS */;
INSERT INTO `user_user_role_details` VALUES (1,3,5,50,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(2,3,3,30,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(3,3,4,20,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(4,4,2,100,1,'2026-06-04 03:03:26','2026-06-04 03:03:26'),(5,5,9,100,1,'2026-06-08 05:38:21','2026-06-08 05:38:21'),(6,6,15,50,1,'2026-06-08 06:13:00','2026-06-08 06:13:00'),(7,6,14,50,1,'2026-06-08 06:13:00','2026-06-08 06:13:00'),(8,7,17,1,1,'2026-07-06 02:07:01','2026-07-06 02:07:01');
/*!40000 ALTER TABLE `user_user_role_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_work_sectors`
--

DROP TABLE IF EXISTS `user_work_sectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_work_sectors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `work_sector_id` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_work_sectors`
--

LOCK TABLES `user_work_sectors` WRITE;
/*!40000 ALTER TABLE `user_work_sectors` DISABLE KEYS */;
INSERT INTO `user_work_sectors` VALUES (8,5,22,6,1,'2026-04-16 02:58:42','2026-04-16 02:58:42'),(9,5,22,7,1,'2026-04-16 02:58:42','2026-04-16 02:58:42'),(10,2,3,2,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(12,2,5,1,1,'2026-06-08 05:38:21','2026-06-08 05:38:21'),(13,2,6,1,1,'2026-06-08 06:13:00','2026-06-08 06:13:00'),(15,4,7,5,1,'2026-07-06 02:07:01','2026-07-06 02:07:01'),(16,2,4,0,1,'2026-08-04 20:23:33','2026-08-04 20:23:33');
/*!40000 ALTER TABLE `user_work_sectors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `division_id` int(11) DEFAULT NULL,
  `emp_id` varchar(255) DEFAULT NULL,
  `machine_id` varchar(100) DEFAULT NULL,
  `skype_id` varchar(100) DEFAULT NULL,
  `user_type_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` text DEFAULT NULL,
  `email_personal` varchar(100) DEFAULT NULL,
  `email_personal_verify` tinyint(1) NOT NULL DEFAULT 0,
  `work_sector` int(11) DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `profile_image` longtext DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `country_id` int(11) DEFAULT NULL,
  `contact_no` varchar(50) DEFAULT NULL,
  `whats_app` varchar(50) DEFAULT NULL,
  `linkedin` varchar(50) DEFAULT NULL,
  `p_country` int(11) DEFAULT NULL,
  `p_state` int(11) DEFAULT NULL,
  `p_city` varchar(100) DEFAULT NULL,
  `p_postal_address` varchar(255) DEFAULT NULL,
  `p_zip` varchar(20) DEFAULT NULL,
  `p_nearest_landmark` varchar(255) DEFAULT NULL,
  `same_as` tinyint(1) DEFAULT 0,
  `c_country` int(11) DEFAULT NULL,
  `c_state` int(11) DEFAULT NULL,
  `c_city` varchar(100) DEFAULT NULL,
  `c_postal_address` varchar(255) DEFAULT NULL,
  `c_zip` varchar(30) DEFAULT NULL,
  `c_nearest_landmark` varchar(255) DEFAULT NULL,
  `adhar_card` varchar(100) DEFAULT NULL,
  `adhar_card_file` varchar(255) DEFAULT NULL,
  `pan_card` varchar(100) DEFAULT NULL,
  `pan_card_file` varchar(255) DEFAULT NULL,
  `voter_card` varchar(100) DEFAULT NULL,
  `voter_card_file` varchar(255) DEFAULT NULL,
  `blood_group_report` varchar(100) DEFAULT NULL,
  `blood_group_report_file` varchar(255) DEFAULT NULL,
  `offer_letter_file` varchar(255) DEFAULT NULL,
  `is_update` tinyint(4) NOT NULL DEFAULT 0,
  `is_verified` tinyint(4) NOT NULL DEFAULT 0,
  `is_term_accepted` tinyint(1) NOT NULL DEFAULT 0,
  `security_code` varchar(50) DEFAULT NULL,
  `last_login_ip` varchar(150) DEFAULT NULL,
  `last_login_time` varchar(255) DEFAULT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `incorporation_date` date DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1 for active, 0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK1_user_company_id` (`company_id`),
  CONSTRAINT `FK1_user_company_id` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,2,1,NULL,'EmpPar10001',NULL,NULL,NULL,'Mr','PARTHA',NULL,'ROY','partha.nextsolutions@yopmail.com',NULL,NULL,0,1,'2026-04-30',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,'c4a87cd8f8633838b8f361620c8c0b98',NULL,1,'2026-04-08 01:33:55','2026-04-08 01:33:55'),(2,1,2,1,NULL,'MMPAR123',NULL,NULL,NULL,'Mr','PARTHA',NULL,'ROY','parthanext@yopmail.com','ed52cf7eb971d9eaa4fc16080be400b4','nanann@gmail.com',0,1,'2023-12-01','1787742136.png','2026-04-22',101,'923907878','923907878',NULL,101,41,'1','A-25/8','700101',NULL,1,0,0,'','','','','ahbsahbsajhbss','69df67dd8cc97_1776248797.jpeg','AsaSasasAs',NULL,'saSasaaSasaS','69df67dd90f1b_1776248797.jpeg','B+',NULL,NULL,1,1,0,NULL,NULL,NULL,'21b27f486857642e75b46eedc671e4f1',NULL,1,'2026-04-15 04:51:02','2026-09-01 03:34:49'),(3,3,2,1,NULL,'12345',NULL,NULL,NULL,'Mr','Partha',NULL,'Roy','partha.roy@yopmail.com',NULL,NULL,0,2,'2017-02-27',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,'0191a4d9b985f8cd3eabb1ea62254ba1',NULL,1,'2026-05-28 05:09:51','2026-05-28 05:09:51'),(4,1,2,1,NULL,'223333',NULL,NULL,NULL,'Mr','PARTHA',NULL,'NEW','partha.testrole@yopmail.com','ed52cf7eb971d9eaa4fc16080be400b4','bantipartha028@gmail.com',0,NULL,'2026-06-30',NULL,'2013-11-27',101,'9239078699','9239078699',NULL,101,41,'1','55599','700101',NULL,1,0,0,'','','','','hgffgh',NULL,'hgcvhg',NULL,'nvgv',NULL,'ghfhgfgfgh',NULL,NULL,1,1,0,NULL,NULL,NULL,'123456',NULL,1,'2026-06-04 03:03:26','2026-08-04 20:23:33'),(5,4,2,1,NULL,'ZABINGO22',NULL,NULL,NULL,'Mr','Randhir',NULL,'Jha','randhir.zabingo@gmail.com','e10adc3949ba59abbe56e057f20f883e','randhir.zabingo@gmail.com',1,1,'2026-06-16','1780918380.png','1990-12-22',101,'8240493405','8240493405',NULL,101,41,'1','TESTING','740000','Kolkata',1,0,0,'','','','',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,'ec91531b7b1b90436c46560a29d7ff90','2026-06-01',1,'2026-06-08 05:38:21','2026-09-01 03:29:34'),(6,7,2,1,NULL,'123456',NULL,NULL,NULL,'Mr','Partha',NULL,'Roy','partha.june@yopmail.com','ed52cf7eb971d9eaa4fc16080be400b4',NULL,0,1,'2026-03-03',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,0,0,NULL,NULL,NULL,'','2026-02-03',1,'2026-06-08 06:13:00','2026-06-08 06:16:35'),(7,9,4,3,NULL,'M00000000352',NULL,NULL,NULL,'Mr','Randhir',NULL,'Jha','randhir.zabingo@yopmail.com','e10adc3949ba59abbe56e057f20f883e','randhir.zabingo@gmail.com',1,5,'2026-07-06','1783325051.jpg','2026-07-01',101,'8240493405','8240493405',NULL,101,41,'19','kolkata','700159',NULL,1,0,0,'','','','','1','6a4b627c3657c_1783325308.jpg','3','6a4b627c36a8f_1783325308.jpg','2','6a4b627c36934_1783325308.jpg','4','6a4b627c36c13_1783325308.jpg','6a4b627c36d4d_1783325308.jpg',1,1,0,NULL,NULL,NULL,'a7db38cef0c70e9ea752d300c6b1bac3','2026-07-22',1,'2026-07-06 02:07:01','2026-09-01 03:35:49');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_accesses`
--

DROP TABLE IF EXISTS `users_accesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users_accesses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `access_link` varchar(255) DEFAULT NULL,
  `access_user_id` varchar(255) DEFAULT NULL,
  `access_password` varchar(255) DEFAULT NULL,
  `access_details` text DEFAULT NULL,
  `assigned_by` int(11) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_accesses`
--

LOCK TABLES `users_accesses` WRITE;
/*!40000 ALTER TABLE `users_accesses` DISABLE KEYS */;
/*!40000 ALTER TABLE `users_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_device_details`
--

DROP TABLE IF EXISTS `users_device_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users_device_details` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `device_id` varchar(255) DEFAULT NULL,
  `device_token` text DEFAULT NULL,
  `device_type` enum('A','W','I') NOT NULL COMMENT 'A for Android, W for Windows, I for Iphone',
  `accuracy` bigint(20) DEFAULT NULL,
  `latitude` double DEFAULT NULL,
  `longitude` double DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK1_device_user_id` (`user_id`),
  CONSTRAINT `FK1_device_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_device_details`
--

LOCK TABLES `users_device_details` WRITE;
/*!40000 ALTER TABLE `users_device_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `users_device_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users_permissions`
--

DROP TABLE IF EXISTS `users_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users_permissions` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `sub_menu_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users_permissions`
--

LOCK TABLES `users_permissions` WRITE;
/*!40000 ALTER TABLE `users_permissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `users_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vacancy`
--

DROP TABLE IF EXISTS `vacancy`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vacancy` (
  `vacancy_id` int(11) NOT NULL AUTO_INCREMENT,
  `job_title` varchar(255) NOT NULL,
  `job_type` varchar(255) NOT NULL,
  `job_description` longtext NOT NULL,
  `experince` varchar(125) NOT NULL,
  `salary` varchar(255) NOT NULL,
  `skills` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`vacancy_id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vacancy`
--

LOCK TABLES `vacancy` WRITE;
/*!40000 ALTER TABLE `vacancy` DISABLE KEYS */;
/*!40000 ALTER TABLE `vacancy` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vacancy_deleted_user`
--

DROP TABLE IF EXISTS `vacancy_deleted_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vacancy_deleted_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vacancy_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(125) NOT NULL,
  `dob` date NOT NULL,
  `profile_image` longtext NOT NULL,
  `profile_cv` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vacancy_deleted_user`
--

LOCK TABLES `vacancy_deleted_user` WRITE;
/*!40000 ALTER TABLE `vacancy_deleted_user` DISABLE KEYS */;
/*!40000 ALTER TABLE `vacancy_deleted_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vacancy_users`
--

DROP TABLE IF EXISTS `vacancy_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vacancy_users` (
  `vacancy_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `job_type` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `profile_image` longtext NOT NULL,
  `profile_cv` longtext NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  KEY `fk_user_vy_id` (`vacancy_id`),
  CONSTRAINT `fk_user_vy_id` FOREIGN KEY (`vacancy_id`) REFERENCES `vacancy` (`vacancy_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vacancy_users`
--

LOCK TABLES `vacancy_users` WRITE;
/*!40000 ALTER TABLE `vacancy_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `vacancy_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendor_services`
--

DROP TABLE IF EXISTS `vendor_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `service_cost` int(200) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1 for active,0 for inactive',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendor_services`
--

LOCK TABLES `vendor_services` WRITE;
/*!40000 ALTER TABLE `vendor_services` DISABLE KEYS */;
/*!40000 ALTER TABLE `vendor_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendor_types`
--

DROP TABLE IF EXISTS `vendor_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` varchar(5) DEFAULT NULL,
  `type_name` varchar(50) DEFAULT NULL,
  `type_description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendor_types`
--

LOCK TABLES `vendor_types` WRITE;
/*!40000 ALTER TABLE `vendor_types` DISABLE KEYS */;
INSERT INTO `vendor_types` VALUES (1,'2','Test','Test',1,'2026-06-23 21:40:51','2026-06-23 21:40:51');
/*!40000 ALTER TABLE `vendor_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendor_users`
--

DROP TABLE IF EXISTS `vendor_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendor_users`
--

LOCK TABLES `vendor_users` WRITE;
/*!40000 ALTER TABLE `vendor_users` DISABLE KEYS */;
/*!40000 ALTER TABLE `vendor_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vendors`
--

DROP TABLE IF EXISTS `vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `vendor_type_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `country_id` int(11) DEFAULT NULL,
  `phone` varchar(50) NOT NULL,
  `alt_country_id` int(11) DEFAULT NULL,
  `alt_phone` varchar(50) DEFAULT NULL,
  `associated_for` varchar(255) DEFAULT NULL,
  `assigned_user` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vendors`
--

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;
INSERT INTO `vendors` VALUES (1,2,'Randhir Jha',1,'randhir.zabingo@gmail.com',101,'8240493405',101,NULL,'Test','2',NULL,1,'2026-06-23 21:41:18','2026-06-23 21:41:18');
/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `version`
--

DROP TABLE IF EXISTS `version`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `version` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pid` int(11) NOT NULL,
  `vid` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` tinyint(2) NOT NULL DEFAULT 0,
  `f_update` tinyint(2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `version`
--

LOCK TABLES `version` WRITE;
/*!40000 ALTER TABLE `version` DISABLE KEYS */;
/*!40000 ALTER TABLE `version` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `work_sectors`
--

DROP TABLE IF EXISTS `work_sectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_sectors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(100) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_sectors`
--

LOCK TABLES `work_sectors` WRITE;
/*!40000 ALTER TABLE `work_sectors` DISABLE KEYS */;
INSERT INTO `work_sectors` VALUES (1,2,'Web Development',1,'2026-04-07 05:07:01','2026-04-07 05:07:01'),(2,2,'Mobile App Development',1,'2026-04-07 05:07:01','2026-04-07 05:07:01'),(3,2,'Custom Software Development',1,'2026-04-07 05:07:01','2026-04-07 05:07:01'),(4,2,'E-commerce Solutions',1,'2026-04-07 05:07:01','2026-04-07 05:07:01'),(5,4,'Test',1,'2026-07-06 02:06:03','2026-07-06 02:06:03');
/*!40000 ALTER TABLE `work_sectors` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 16:17:24
