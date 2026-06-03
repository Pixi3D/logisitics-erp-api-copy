-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 31, 2023 at 09:57 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_medethix`
--

-- --------------------------------------------------------

--
-- Table structure for table `agent`
--

CREATE TABLE `agent` (
  `id` bigint(20) NOT NULL,
  `representative_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `added_by` bigint(20) NOT NULL,
  `added_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `agent`
--

INSERT INTO `agent` (`id`, `representative_id`, `name`, `address`, `contact_no`, `email_address`, `remarks`, `user_id`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, 'Dio Yap', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 10:44:11', 1, '2023-05-24 10:58:19', 0),
(2, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 11:22:40', 1, '2023-05-24 11:40:39', 1),
(3, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 11:23:47', NULL, NULL, 0),
(4, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 11:24:24', NULL, NULL, 0),
(5, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 11:30:09', NULL, NULL, 0),
(6, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 16:15:40', NULL, NULL, 0),
(7, 1, 'Charlyn', 'Ormoc', '09455219431', NULL, NULL, 1, 1, '2023-05-24 16:15:40', NULL, NULL, 0),
(8, 1, 'Dio', 'Cebu', '09455219431', '', '', 1, 1, '2023-05-24 17:15:10', NULL, NULL, 0),
(9, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 17:17:50', NULL, NULL, 0),
(10, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 17:18:02', NULL, NULL, 0),
(11, 1, 'Dio', 'Cebu', '09455219431', '', '', 1, 1, '2023-05-24 17:23:16', NULL, NULL, 0),
(12, 1, 'Charlyn', 'Ormoc', '09455219431', '', '', 1, 1, '2023-05-24 17:23:16', NULL, NULL, 0),
(13, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 17:27:01', NULL, NULL, 0),
(14, 1, 'Dio', 'Cebu', '09455219431', NULL, NULL, 1, 1, '2023-05-24 17:27:12', NULL, NULL, 0),
(15, 1, 'Dio', 'Cebu', '09455219431', '0', '0', 1, 1, '2023-05-24 17:27:26', NULL, NULL, 0),
(16, 1, 'Dio', 'Cebu', '09455219431', '0', '0', 1, 1, '2023-05-24 18:16:18', NULL, NULL, 0),
(17, 1, 'Dio', 'Cebu', '09455219431', '0', '0', 1, 1, '2023-05-24 18:38:13', NULL, NULL, 0),
(18, 1, 'Dio', 'Cebu', '09455219431', '0', '0', 1, 1, '2023-05-31 09:27:23', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `api_log`
--

CREATE TABLE `api_log` (
  `id` bigint(20) NOT NULL,
  `controller` varchar(255) NOT NULL,
  `method` varchar(255) NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `latitude` float(10,6) DEFAULT NULL,
  `longitude` float(10,6) DEFAULT NULL,
  `data_received` text NOT NULL,
  `signature` text DEFAULT NULL,
  `requested_by` bigint(20) NOT NULL,
  `requested_on` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `api_log`
--

INSERT INTO `api_log` (`id`, `controller`, `method`, `ip_address`, `latitude`, `longitude`, `data_received`, `signature`, `requested_by`, `requested_on`) VALUES
(1, '\\App\\Controllers\\Promo_redeems', 'update', '::1', NULL, NULL, '{\"requester\":\"1\",\"token\":\"ZPO41QiShD9VMODy9Ef0Bl2TQD4qXVUA7uOiz9Iw7mmoeXYtgB8huyt2SDNRCSfbEHBsswQR5vFzzBG6meqYPu1ZXAt8GdwZaP13X4NjOALMdGqGSPFwTSVliqJs3FUf8RNlQtbceus5PW2A6KeHeJjytSGBA1GwaoscZv0wQRAi0O4lahqI4lsvE3WnUKlE8Z6k7EqckljHd5SndMZoXRyb98G5gMs5YvQPnfPp694jk2sPchm33QXybHGfuSIX\",\"promo_code_id\":\"1\",\"or_no\":\"1\",\"customer_id\":\"1\",\"retailer_id\":\"1\",\"total_discount\":\"\",\"promo_redeem_id\":\"14\",\"status\":\"pending\",\"verification_code\":\"\"}', NULL, 1, '2023-05-24 23:33:23'),
(2, '\\App\\Controllers\\Promo_redeems', 'update', '::1', NULL, NULL, '{\"requester\":\"1\",\"token\":\"NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA\",\"promo_code_id\":\"1\",\"or_no\":\"1\",\"customer_id\":\"1\",\"retailer_id\":\"1\",\"total_discount\":\"\",\"promo_redeem_id\":\"14\",\"status\":\"pending\",\"verification_code\":\"\"}', NULL, 1, '2023-05-24 23:34:05'),
(3, '\\App\\Controllers\\Promo_redeems', 'update', '::1', NULL, NULL, '{\"requester\":\"1\",\"token\":\"NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA\",\"promo_code_id\":\"1\",\"or_no\":\"1\",\"customer_id\":\"1\",\"retailer_id\":\"1\",\"total_discount\":\"\",\"promo_redeem_id\":\"14\",\"status\":\"pending\",\"verification_code\":\"123\"}', NULL, 1, '2023-05-24 23:34:32'),
(4, '\\App\\Controllers\\Promo_redeems', 'update', '::1', NULL, NULL, '{\"requester\":\"1\",\"token\":\"NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA\",\"promo_code_id\":\"1\",\"or_no\":\"1\",\"customer_id\":\"1\",\"retailer_id\":\"1\",\"total_discount\":\"\",\"promo_redeem_id\":\"14\",\"status\":\"pending\",\"verification_code\":\"1234\"}', NULL, 1, '2023-05-24 23:34:47'),
(5, '\\App\\Controllers\\Promo_redeems', 'update', '::1', NULL, NULL, '{\"requester\":\"1\",\"token\":\"NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA\",\"promo_code_id\":\"1\",\"or_no\":\"1\",\"customer_id\":\"1\",\"retailer_id\":\"1\",\"total_discount\":\"\",\"promo_redeem_id\":\"14\",\"status\":\"pending\",\"verification_code\":\"1234\"}', NULL, 1, '2023-05-24 23:34:58'),
(6, '\\App\\Controllers\\Promo_redeems', 'update', '::1', NULL, NULL, '{\"requester\":\"1\",\"token\":\"NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA\",\"promo_code_id\":\"1\",\"or_no\":\"1\",\"customer_id\":\"1\",\"retailer_id\":\"1\",\"total_discount\":\"\",\"promo_redeem_id\":\"14\",\"status\":\"pending\",\"verification_code\":\"1235\"}', NULL, 1, '2023-05-24 23:35:08'),
(7, '\\App\\Controllers\\Promo_redeems', 'update', '::1', NULL, NULL, '{\"requester\":\"1\",\"token\":\"NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA\",\"promo_code_id\":\"1\",\"or_no\":\"1\",\"customer_id\":\"1\",\"retailer_id\":\"1\",\"total_discount\":\"\",\"promo_redeem_id\":\"14\",\"status\":\"pending\",\"verification_code\":\"1235\"}', NULL, 1, '2023-05-25 08:45:04');

-- --------------------------------------------------------

--
-- Table structure for table `api_response`
--

CREATE TABLE `api_response` (
  `id` bigint(20) NOT NULL,
  `api_log_id` bigint(20) DEFAULT NULL,
  `response` longtext DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `responded_on` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `api_response`
--

INSERT INTO `api_response` (`id`, `api_log_id`, `response`, `status`, `responded_on`) VALUES
(1, 1, '{\"error_messages\":{\"message\":\"Invalid Requester\"}}', 401, '2023-05-24 23:33:23'),
(2, 2, '{\"promo_redeem_id\":\"14\",\"message\":\"promo_redeem updated successfully.\"}', 200, '2023-05-24 23:34:05'),
(3, 3, '{\"promo_redeem_id\":\"14\",\"message\":\"promo_redeem updated successfully.\"}', 200, '2023-05-24 23:34:32'),
(4, 4, '{\"promo_redeem_id\":\"14\",\"message\":\"promo_redeem updated successfully.\"}', 200, '2023-05-24 23:34:47'),
(5, 5, '{\"promo_redeem_id\":\"14\",\"message\":\"promo_redeem updated successfully.\"}', 200, '2023-05-24 23:34:58'),
(6, 6, '{\"promo_redeem_id\":\"14\",\"message\":\"promo_redeem updated successfully.\"}', 200, '2023-05-24 23:35:08'),
(7, 7, '{\"error_messages\":{\"message\":\"Invalid Auth token\"}}', 401, '2023-05-25 08:45:04');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` bigint(20) NOT NULL,
  `agent_id` int(11) DEFAULT NULL,
  `registration_type` enum('online','sms') NOT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `city_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `added_by` bigint(20) NOT NULL,
  `added_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `agent_id`, `registration_type`, `first_name`, `last_name`, `name`, `contact_no`, `birthdate`, `address`, `city_id`, `user_id`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, 'sms', NULL, NULL, 'Dio', '09455219431', NULL, 'Ormoc', 1, 1, 1, '2023-05-24 11:36:57', 1, '2023-05-24 11:41:48', 0),
(2, 1, 'sms', NULL, NULL, 'Dio', '09455219431', NULL, 'Ormoc', 1, 1, 1, '2023-05-24 11:42:02', 1, '2023-05-24 16:13:13', 0),
(10, 1, 'online', 'Dio', 'Yap', 'Dio Yap', '09455219431', '2023-05-24', 'Ormoc', 1, NULL, 1, '2023-05-31 09:34:59', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(13,4) NOT NULL DEFAULT 0.0000,
  `redeemed_qty` int(11) NOT NULL DEFAULT 0,
  `description` varchar(255) DEFAULT NULL,
  `uom` varchar(255) NOT NULL,
  `added_by` bigint(20) DEFAULT NULL,
  `added_on` datetime DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`id`, `name`, `price`, `redeemed_qty`, `description`, `uom`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 'Royal Sakto', '20.0000', 194, 'A 200 ml bottle of Royal beverage', 'bottle', 1, '2023-05-24 15:08:56', 1, '2023-05-24 15:13:22', 0),
(2, 'Royal Sakto', '20.0000', 130, 'A 200 ml bottle of Royal beverage', 'bottle', 1, '2023-05-24 15:10:44', 1, '2023-05-31 14:44:09', 0),
(3, 'Royal Sakto', '20.0000', 0, 'A 200 ml bottle of Royal beverage', 'bottle', 1, '2023-05-24 15:10:44', 1, '2023-05-31 14:44:00', 0),
(4, 'Royal Sakto', '30.0000', 0, 'A 200 ml bottle of Royal beverage', 'bottle', 1, '2023-05-31 14:43:31', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `page`
--

CREATE TABLE `page` (
  `id` int(11) NOT NULL,
  `controller` varchar(50) NOT NULL,
  `method` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE `permission` (
  `id` int(11) NOT NULL,
  `role_id` int(11) DEFAULT NULL,
  `page_id` int(11) DEFAULT NULL,
  `is_allowed` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_city`
--

CREATE TABLE `promo_city` (
  `id` bigint(20) NOT NULL,
  `promo_code_id` int(11) NOT NULL,
  `city_id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_code`
--

CREATE TABLE `promo_code` (
  `id` bigint(20) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_per` enum('item','purchase') NOT NULL,
  `discount_rate` decimal(13,4) NOT NULL,
  `current_usage` int(11) NOT NULL DEFAULT 0,
  `maximum_usage` int(11) NOT NULL,
  `status` enum('pending','active','inactive','expired') NOT NULL DEFAULT 'pending',
  `valid_from` datetime NOT NULL,
  `valid_to` datetime NOT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_code`
--

INSERT INTO `promo_code` (`id`, `code`, `description`, `discount_type`, `discount_per`, `discount_rate`, `current_usage`, `maximum_usage`, `status`, `valid_from`, `valid_to`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'percentage', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 13:31:17', 1, '2023-05-24 13:47:13', 0),
(2, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:06:50', 1, '2023-05-24 15:12:53', 0),
(3, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:22:01', NULL, NULL, 0),
(4, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:23:43', NULL, NULL, 0),
(5, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:24:19', NULL, NULL, 0),
(6, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:24:38', NULL, NULL, 0),
(7, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:24:54', NULL, NULL, 0),
(8, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:25:55', NULL, NULL, 0),
(9, 'ETG1LNANA10', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:26:42', NULL, NULL, 0),
(10, 'SAK2NA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:27:43', NULL, NULL, 0),
(11, 'ETG1LNANA10', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'active', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-24 14:27:43', NULL, NULL, 0),
(12, 'SAK2NA2BA', 'Get 10 pesos off for a Sakto beverage', 'fixed', 'item', '10.0000', 0, 0, 'pending', '2023-05-24 00:00:00', '2023-05-01 00:00:00', 1, '2023-05-31 10:28:37', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `promo_item`
--

CREATE TABLE `promo_item` (
  `id` bigint(20) NOT NULL,
  `promo_code_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_item`
--

INSERT INTO `promo_item` (`id`, `promo_code_id`, `item_id`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, 1, 1, '2023-05-24 15:27:44', 1, '2023-05-24 15:29:25', 1),
(2, 1, 1, 1, '2023-05-24 15:37:09', NULL, NULL, 0),
(3, 1, 1, 1, '2023-05-31 14:42:58', 1, '2023-05-31 14:43:07', 0);

-- --------------------------------------------------------

--
-- Table structure for table `promo_redeem`
--

CREATE TABLE `promo_redeem` (
  `id` bigint(20) NOT NULL,
  `status` enum('pending','verified','redeemed','expired') NOT NULL DEFAULT 'pending',
  `message` varchar(255) DEFAULT NULL,
  `verification_code` varchar(255) DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verified_on` datetime DEFAULT NULL,
  `redeemed_by` int(11) DEFAULT NULL,
  `redeemed_on` datetime DEFAULT NULL,
  `promo_code_id` int(11) NOT NULL,
  `or_no` varchar(255) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `retailer_id` int(11) NOT NULL,
  `total_discount` decimal(13,4) NOT NULL DEFAULT 0.0000,
  `total_amount` decimal(13,4) DEFAULT NULL,
  `grand_total` decimal(13,4) DEFAULT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_redeem`
--

INSERT INTO `promo_redeem` (`id`, `status`, `message`, `verification_code`, `verified_by`, `verified_on`, `redeemed_by`, `redeemed_on`, `promo_code_id`, `or_no`, `customer_id`, `retailer_id`, `total_discount`, `total_amount`, `grand_total`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 'redeemed', NULL, 'YC5A', NULL, NULL, 1, '2023-05-31 15:56:07', 1, '123', 1, 1, '1100.0000', '11000.0000', '9900.0000', 1, '2023-05-24 15:53:41', 1, '2023-05-31 15:56:07', 0),
(2, 'redeemed', NULL, '1235', 1, '2023-05-25 10:57:08', 1, '2023-05-25 12:02:46', 1, '2', 1, 1, '1100.0000', '11000.0000', '9900.0000', 1, '2023-05-24 15:54:21', 1, '2023-05-25 12:02:46', 0),
(6, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 1, '1', 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-24 17:48:46', NULL, NULL, 0),
(7, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 1, '1', 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-24 17:49:37', NULL, NULL, 0),
(11, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 1, '1', 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-24 18:00:33', NULL, NULL, 0),
(12, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 1, '1', 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-24 18:48:00', NULL, NULL, 0),
(13, 'pending', NULL, '123', NULL, NULL, NULL, NULL, 1, '1', 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-24 23:31:45', NULL, NULL, 0),
(14, 'pending', NULL, '1235', NULL, NULL, NULL, NULL, 1, '1', 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-24 23:32:15', 1, '2023-05-25 11:00:33', 0),
(15, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-25 11:03:38', NULL, NULL, 0),
(16, 'pending', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, 1, 1, '0.0000', '0.0000', '0.0000', 1, '2023-05-25 11:04:43', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `promo_redeem_item`
--

CREATE TABLE `promo_redeem_item` (
  `id` bigint(20) NOT NULL,
  `promo_redeem_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(13,4) NOT NULL DEFAULT 0.0000 COMMENT 'price per item',
  `discount` decimal(13,4) NOT NULL DEFAULT 0.0000 COMMENT 'discount per item',
  `total_amount` decimal(13,4) NOT NULL DEFAULT 0.0000 COMMENT 'price * qty',
  `total_discount` decimal(13,4) NOT NULL DEFAULT 0.0000 COMMENT 'discount * qty',
  `grand_total` decimal(13,4) NOT NULL DEFAULT 0.0000 COMMENT 'total_amount - total_discount',
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_redeem_item`
--

INSERT INTO `promo_redeem_item` (`id`, `promo_redeem_id`, `item_id`, `qty`, `price`, `discount`, `total_amount`, `total_discount`, `grand_total`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(51, 1, 1, 10, '100.0000', '10.0000', '1000.0000', '100.0000', '900.0000', 1, '2023-05-31 15:56:07', NULL, NULL, 0),
(52, 1, 2, 10, '1000.0000', '100.0000', '10000.0000', '1000.0000', '9000.0000', 1, '2023-05-31 15:56:07', NULL, NULL, 0);

--
-- Triggers `promo_redeem_item`
--
DELIMITER $$
CREATE TRIGGER `promo_redeem_item_after_insert` AFTER INSERT ON `promo_redeem_item` FOR EACH ROW BEGIN
	UPDATE item SET redeemed_qty = redeemed_qty + NEW.qty WHERE id = NEW.item_id;
	UPDATE promo_redeem 
    SET promo_redeem.total_amount = promo_redeem.total_amount + NEW.total_amount,
    promo_redeem.total_discount = promo_redeem.total_discount + NEW.total_discount,
	promo_redeem.grand_total = promo_redeem.grand_total + NEW.grand_total
	WHERE promo_redeem.id = NEW.promo_redeem_id;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `promo_redeem_item_after_update` AFTER UPDATE ON `promo_redeem_item` FOR EACH ROW BEGIN
	IF OLD.is_deleted = 0 AND NEW.is_deleted = 0 THEN
    	UPDATE item SET redeemed_qty = redeemed_qty - OLD.qty WHERE id = OLD.item_id;
    	UPDATE item SET redeemed_qty = redeemed_qty + NEW.qty WHERE id = NEW.item_id;
	ELSEIF OLD.is_deleted = 0 AND NEW.is_deleted = 1 THEN
    	UPDATE item SET redeemed_qty = redeemed_qty - OLD.qty WHERE id = OLD.item_id;
	END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `representative`
--

CREATE TABLE `representative` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'user_id',
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `representative`
--

INSERT INTO `representative` (`id`, `name`, `address`, `user_id`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 'Dio Yap', 'Ormoc', 1, 1, '2023-05-24 11:52:37', 1, '2023-05-24 11:58:46', 1),
(2, 'Dio', 'Ormoc', 1, 1, '2023-05-24 13:40:35', NULL, NULL, 0),
(3, 'Dio', 'Ormoc', 1, 1, '2023-05-24 15:59:37', NULL, NULL, 0),
(4, 'Charlyn', 'Ormoc', 2, 1, '2023-05-24 15:59:37', NULL, NULL, 0),
(5, 'Dio', 'Ormoc', 1, 1, '2023-05-24 15:59:50', NULL, NULL, 0),
(6, 'Charlyn', 'Ormoc', 2, 1, '2023-05-24 15:59:50', NULL, NULL, 0),
(7, 'Dio', 'Ormoc', 1, 1, '2023-05-31 10:14:32', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `retailer`
--

CREATE TABLE `retailer` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'user_id',
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `retailer`
--

INSERT INTO `retailer` (`id`, `name`, `address`, `user_id`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 'Dio Yap', 'Ormoc', 1, 1, '2023-05-24 12:05:58', 1, '2023-05-24 12:07:18', 1),
(2, 'Dio', 'Ormoc', 1, 1, '2023-05-24 13:41:02', NULL, NULL, 0),
(3, 'Dio', 'Ormoc', 1, 1, '2023-05-24 13:44:27', NULL, NULL, 0),
(4, 'Dio', 'Ormoc', 1, 1, '2023-05-24 13:44:56', NULL, NULL, 0),
(5, 'Dio', 'Ormoc', 1, 1, '2023-05-24 15:57:29', NULL, NULL, 0),
(6, 'Charlyn', 'Ormoc', 2, 1, '2023-05-24 15:57:29', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` bigint(20) NOT NULL,
  `employee_id` bigint(20) DEFAULT NULL,
  `full_name` text NOT NULL,
  `username` varchar(255) NOT NULL DEFAULT '',
  `password` text NOT NULL,
  `role_id` int(11) NOT NULL,
  `role_name` varchar(255) DEFAULT NULL,
  `token` text DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `employee_id`, `full_name`, `username`, `password`, `role_id`, `role_name`, `token`, `token_expiry`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, 'Test User', 'test', '$2y$10$k18d056QuigmzehFtPVgS.3sbNvbRJUK1Tf0M3PiESk6q.Z6l1kSW', 1, 'admin', 'NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA', '2023-05-25 07:33:38', 0, '2023-05-08 00:53:41', 1, '2023-05-24 23:33:38', 0),
(2, 3, 'myt_admin', 'myt_admin', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', '4vzLR95xe4oPOhWK8C4XhL1f8ib6swOZmf0MJV2I5jsUHCNjBmgm5q3UviAhmPajlC5KNgqCejECL78ZKb4GjHIH203Sg2nGpxm0XgD58Ie7g9uGjrnQDZ7igW7aHpuI7QhyoKZTrgF8flQdbgHcTarBxttzAc7Reb12I7Me1wwtAVm9BD2zbC4XaCzpFpTL6rwvwDm4gKZTu0MuCXAJQ5zmEfJfkJ5prus2MnBagyV16PMxfzT1IRxZVkDECd4n', '2023-05-17 02:41:12', 0, '2023-05-09 07:25:04', 2, '2023-05-16 18:41:12', 0),
(3, 2, 'myt_mayrose', 'myt_mayrose', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', 'SCeDlkcuruN08xnfktTBS0bdqQ5Lzcc0AUbap2PmCE5nOCEqnVT2P7NTGzBV0C46lVGuyzLREY3EeLwx8QG3ZIdr76oRMxcADfxtFA2YZpn0jXdB6nmo2ean7C1ap19M3ud8s8c6h4ClxUSqZgUhE2RwDZZvyFi1EADKVdAA24j7zXXuScTZECjGK813rTkMklWdtD9n0Gj9mBCCrdDOFGJXvWN9Mw6Tc0MCYDdFf6L2xw7IurAJEKVGXfEKvDh8', '2023-05-18 00:25:24', 0, '2023-05-09 07:25:04', 3, '2023-05-17 16:25:24', 0),
(4, 5, 'myt_test', 'myt_test', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', 'P2rOAuFQIEaIxSBClJTQQFMTPL53LwlW7CoxDKPGlvpos2HwheSQm3fY5JzXZxdYS9AdtzeJWrgMOwDwWoV82RyvICHq3KPeRAtiuiaQmYC7CTIIHrIZXfAtvKf20cGEeJWpg0iDskuwPqIsUKouCqVvrxOEWuXyb4TcB95NdM1nDNCKlWx3dR7t39fbaFY5TnQo6vTvexbwH2vTEjkfOx3mFWlHzGkhDM1KxIKm5trXecUrkTRHHLpr8S4rvOG9', '2023-05-13 23:19:23', 0, '2023-05-09 07:26:38', 4, '2023-05-13 15:19:23', 0),
(5, 6, 'myt_donna', 'myt_donna', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', '9oPfs9j296JP38AsNMHQLvYy6VMjCYAUHmXK2RR1XnPPkOPYsbuYAkgoBkQeuCGWnW8j2kWmYfLyWN4wXmlcezfhRkkpYlCJbtYLFpNMZPf7hNlnddr9yHZALZVtemGH3RjKHqSe9j4FyX4rpnkfj226TPA26mHeFltZXSwUHpfMuPLXwhsLOgBuv3c8OH8RvgZsrnkHALHPDRq1oaKDxMkYrlYoTnfzoFz1Sj4y7IE6BcERINDEvxCfPJUxfpBV', '2023-05-17 23:49:23', 0, '2023-05-09 07:32:01', 5, '2023-05-17 15:49:23', 0),
(6, 7, 'Sheila Craus', 'myt_sheila', '$2y$10$k18d056QuigmzehFtPVgS.3sbNvbRJUK1Tf0M3PiESk6q.Z6l1kSW', 1, 'admin', 'bIs3kpSahBiFvln8LUugIKVTQzn3lmy1btbOm6RNkaL2AjEaq6iCbstryOUV6S6wJBN6hxFkUQ4EqQeotCo12Y989wOBxpsrvUJr6L0IL0AUJDz1gFSJndAqgrrPgS2fVPeSKHOO9CrltG4aAww1vsk1stFIpK2wzWdqY5FeoAPjEfX3PwGHojwgHegySQM2uUjUxcFQXQCvA4qOAJbfGd2xO8CHuJO2TKN4nDsfqhccJEuiznZw9FkxUhLuMbNG', '2023-05-17 19:06:45', 1, '2023-05-13 07:36:39', 6, '2023-05-17 11:06:45', 0),
(7, 8, 'myt_clyde', 'myt_clyde', '$2y$10$k18d056QuigmzehFtPVgS.3sbNvbRJUK1Tf0M3PiESk6q.Z6l1kSW', 1, 'admin', 'Fon7GlJqgYkQy0u6Kcvm3Oo0WWLPu0J4HwkS04AWWFX2D6lwHgV8GWLM6Jhq6E2LMaDEmr3T4SzvUSKfSSIHtEoZPbCFHJ4x4RB7xWrPPVfed0LyKZ7JkRUS8dBcDBJOldw8w0fCE0eeapH3kNvXWshWhxoab8RXwK6z1LkgJhSu6HLnWe9lTjGNhiwXjH2Gcl0k9CxLMZwfpnuS7PUh5yqGjnCQPUjQ4EB9oLqPtX8iWpoPVoIfskuAMn5ecpBb', '2023-05-17 21:19:00', 1, '2023-05-17 02:52:06', 7, '2023-05-17 13:19:00', 0),
(8, NULL, 'Test User 1', 'test_1_2', '$2y$10$XsHdkrrOuDXLVUyYjSm.TeYpoSL2ctDaWYSPHZ2pNRegJGSd2yd.m', 1, 'User', NULL, NULL, 1, '2023-05-31 10:15:44', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `userlog`
--

CREATE TABLE `userlog` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `ip_address` text NOT NULL,
  `user_agent` varchar(255) NOT NULL,
  `platform` varchar(255) NOT NULL,
  `token` text NOT NULL,
  `token_expiry` datetime NOT NULL,
  `type` varchar(255) NOT NULL,
  `time_check` datetime NOT NULL,
  `response` text DEFAULT NULL,
  `latitude` float(10,6) NOT NULL,
  `longitude` float(10,6) NOT NULL,
  `added_by` int(11) NOT NULL,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `userlog`
--

INSERT INTO `userlog` (`id`, `user_id`, `ip_address`, `user_agent`, `platform`, `token`, `token_expiry`, `type`, `time_check`, `response`, `latitude`, `longitude`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, '::1', 'Unidentified User Agent', 'Unknown Platform', 'E88UVbZ3KLILAF1ejjVJNG7yoYswY6LdKnUyrgDpgsasMXfvrYOAlPgWFny74CbzHZX814wjOu0rvNSSB00vlMJmaKwJIO9EbqEdVanbDJnINl82GJlPH4Z4frnWaQZL8uGsTBcxKacTPFLmwFUwkRHhzJDkmtCqc1TjJyveIT6aT7jqA7tBacUjuIjtFcF3Ekd4RHOMIiUPxzfjM4SJSmoBFVgHcGWbpIojZxnzNWR7zsw2caSFoHg4Ef09FM9Y', '2023-05-24 18:18:10', 'login', '2023-05-24 10:18:10', 'Login Successfully', 1.000000, 1.000000, 1, '2023-05-24 10:18:10', NULL, NULL, 0),
(2, 1, '::1', 'Unidentified User Agent', 'Unknown Platform', 'FVY17cvxan2S9WmAKmIJ7G58BwzPT0IGQghnevdmgI2X2ShCxGLTbF2w2zPlJWnRvtFfgYoyiZPbPWcOccpxHPIt3S4ngpniVKggX8yvZeNflEcRvx9DPACgNBuJl3I4OiugWjaroM3nzS9aajfiMDhOY8OtYtQD0W2BfaIXjlxWFsor2lBhZswsdk9MrGqaXSiB2cA7bGx36N2N5ABWlGQrHPOxQDKcZ3unb26HKqFqJtdVJEGTf5Iz8ie2Mnzf', '2023-05-24 18:32:07', 'login', '2023-05-24 10:32:07', 'Login Successfully', 1.000000, 1.000000, 1, '2023-05-24 10:32:07', NULL, NULL, 0),
(3, 1, '::1', 'Unidentified User Agent', 'Unknown Platform', 'QP3XTTHmtkMWFwTz2ucALMtNibxVde4ijAPO566Qpdx2ngeVQAt6qw6L6jFf6x7EZqOg6xyQDhgXCcbGonnwZDdh9F8glmzGjYD8TaZyndJbPkbz4NVCPCg1FUQulWEdLjVgp41nzHTuee8siiarusEnGmUgg1fpaRRNhIxr3TqwyKKjGCElfvlEonzpHdD4JMTsnxN0bOJolW0HbSLTfeU8VvuO9QBObMyeHlIiCM3R8V0oYZRa3yn8lDXI8j6G', '2023-05-25 02:16:10', 'login', '2023-05-24 18:16:10', 'Login Successfully', 1.000000, 1.000000, 1, '2023-05-24 18:16:10', NULL, NULL, 0),
(4, 1, '::1', 'Unidentified User Agent', 'Unknown Platform', 'NksVBLXR2ihJshT0aHrfuHA519A4BQX0A0LBGbGsqdpOoKiQA1c3VLBYOkBodTSphQ528yFYLerg4tPx5X9N1T4cmQd7IBvbgDCFzAlFMWlkBEbpktxsTnCqLbMQO13uilhDdYKcK3IrcKPnsRWwyKkqE1MQYy9CNfIWfLvehZfgEAcKEuBId2QKVvQTojGBxWfQDYDucYIf18T7N3OVCnkpBPvHAsnO2ykkcmt3Uk2upBw7vDll10xNBg0L0eaA', '2023-05-25 07:33:38', 'login', '2023-05-24 23:33:39', 'Login Successfully', 1.000000, 1.000000, 1, '2023-05-24 23:33:39', NULL, NULL, 0);

--
-- Triggers `userlog`
--
DELIMITER $$
CREATE TRIGGER `userlog_after_update` AFTER UPDATE ON `userlog` FOR EACH ROW BEGIN
	  #for trails
	 	IF (NEW.user_id <> OLD.user_id) THEN

      INSERT INTO trail SET source_id = OLD.id, table_name = 'userlog', col_name = 'user_id', old_value = OLD.user_id, new_value = NEW.user_id, added_by = NEW.updated_by, added_on = NEW.updated_on;

    	END IF;

    IF (NEW.ip_address <> OLD.ip_address) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'ip_address', old_value = OLD.ip_address, new_value = NEW.ip_address, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.user_agent <> OLD.user_agent) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'user_agent', old_value = OLD.user_agent, new_value = NEW.user_agent, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.platform <> OLD.platform) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'platform', old_value = OLD.platform, new_value = NEW.platform, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.token <> OLD.token) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'token', old_value = OLD.token, new_value = NEW.token, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.token_expiry <> OLD.token_expiry) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'token_expiry', old_value = OLD.token_expiry, new_value = NEW.token_expiry, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.type <> OLD.type) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'type', old_value = OLD.type, new_value = NEW.type, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.time_check <> OLD.time_check) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'time_check', old_value = OLD.time_check, new_value = NEW.time_check, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.response <> OLD.response) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'response', old_value = OLD.response, new_value = NEW.response, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;

    IF (NEW.is_deleted <> OLD.is_deleted) THEN

      INSERT INTO trail set source_id = OLD.id, table_name = 'userlog', col_name = 'is_deleted', old_value = OLD.is_deleted, new_value = NEW.is_deleted, added_by = NEW.updated_by, added_on = NEW.updated_on;

    END IF;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agent`
--
ALTER TABLE `agent`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `api_log`
--
ALTER TABLE `api_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `api_response`
--
ALTER TABLE `api_response`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page`
--
ALTER TABLE `page`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `controller_method` (`controller`,`method`);

--
-- Indexes for table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_city`
--
ALTER TABLE `promo_city`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_code`
--
ALTER TABLE `promo_code`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_item`
--
ALTER TABLE `promo_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_redeem`
--
ALTER TABLE `promo_redeem`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_redeem_item`
--
ALTER TABLE `promo_redeem_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `representative`
--
ALTER TABLE `representative`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `retailer`
--
ALTER TABLE `retailer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `userlog`
--
ALTER TABLE `userlog`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agent`
--
ALTER TABLE `agent`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `api_log`
--
ALTER TABLE `api_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `api_response`
--
ALTER TABLE `api_response`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `page`
--
ALTER TABLE `page`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permission`
--
ALTER TABLE `permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promo_city`
--
ALTER TABLE `promo_city`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promo_code`
--
ALTER TABLE `promo_code`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `promo_item`
--
ALTER TABLE `promo_item`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `promo_redeem`
--
ALTER TABLE `promo_redeem`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `promo_redeem_item`
--
ALTER TABLE `promo_redeem_item`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `representative`
--
ALTER TABLE `representative`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `retailer`
--
ALTER TABLE `retailer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
