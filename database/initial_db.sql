-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 24, 2023 at 06:09 AM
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
-- Database: `medthix_db_revised`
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
  `user_id` int(11) NOT NULL,
  `added_by` bigint(20) NOT NULL,
  `added_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `agent`
--

INSERT INTO `agent` (`id`, `representative_id`, `name`, `address`, `contact_no`, `user_id`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, 'Dio Yap', 'Cebu', '09455219431', 1, 1, '2023-05-24 10:44:11', 1, '2023-05-24 10:58:19', 0),
(2, 1, 'Dio', 'Cebu', '09455219431', 1, 1, '2023-05-24 11:22:40', 1, '2023-05-24 11:40:39', 1),
(3, 1, 'Dio', 'Cebu', '09455219431', 1, 1, '2023-05-24 11:23:47', NULL, NULL, 0),
(4, 1, 'Dio', 'Cebu', '09455219431', 1, 1, '2023-05-24 11:24:24', NULL, NULL, 0),
(5, 1, 'Dio', 'Cebu', '09455219431', 1, 1, '2023-05-24 11:30:09', NULL, NULL, 0);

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

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` bigint(20) NOT NULL,
  `agent_id` int(11) NOT NULL DEFAULT 0,
  `registration_type` enum('online','sms') NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `added_by` bigint(20) NOT NULL,
  `added_on` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `agent_id`, `registration_type`, `name`, `contact_no`, `address`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, 'sms', 'Dio', '09455219431', 'Ormoc', 1, '2023-05-24 11:36:57', 1, '2023-05-24 11:41:48', 1),
(2, 1, 'sms', 'Dio', '09455219431', 'Ormoc', 1, '2023-05-24 11:42:02', NULL, NULL, 0);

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
  `type_id` int(11) DEFAULT NULL,
  `uom` varchar(255) NOT NULL,
  `added_by` bigint(20) DEFAULT NULL,
  `added_on` datetime DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `item_type`
--

CREATE TABLE `item_type` (
  `id` bigint(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `added_by` bigint(20) DEFAULT NULL,
  `added_on` datetime DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `item_type`
--

INSERT INTO `item_type` (`id`, `name`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 'food', 1, '2023-05-16 13:56:43', NULL, NULL, 0);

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
-- Table structure for table `promo_code`
--

CREATE TABLE `promo_code` (
  `id` bigint(20) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL,
  `discount_rate` decimal(13,4) NOT NULL,
  `current_usage` int(11) NOT NULL,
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

-- --------------------------------------------------------

--
-- Table structure for table `promo_code_applicable`
--

CREATE TABLE `promo_code_applicable` (
  `id` bigint(20) NOT NULL,
  `promo_code_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_code_redeemed`
--

CREATE TABLE `promo_code_redeemed` (
  `id` bigint(20) NOT NULL,
  `promo_code_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `retailer_id` int(11) NOT NULL,
  `status` enum('pending','expired','redeemed') NOT NULL DEFAULT 'pending',
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_code_redeemed_attachment`
--

CREATE TABLE `promo_code_redeemed_attachment` (
  `id` bigint(20) NOT NULL,
  `promo_code_redeemed_id` bigint(20) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_url` longtext NOT NULL,
  `mime` varchar(255) NOT NULL,
  `added_by` bigint(20) NOT NULL,
  `added_on` datetime NOT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` bigint(20) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `promo_code_redeemed_item`
--

CREATE TABLE `promo_code_redeemed_item` (
  `id` bigint(20) NOT NULL,
  `promo_code_redeemed_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `added_by` int(11) NOT NULL DEFAULT 0,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 'Dio Yap', 'Ormoc', 1, 1, '2023-05-24 11:52:37', 1, '2023-05-24 11:58:46', 1);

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
(1, 'Dio Yap', 'Ormoc', 1, 1, '2023-05-24 12:05:58', 1, '2023-05-24 12:07:18', 1);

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
  `employee_id` bigint(20) NOT NULL,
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
(1, 1, 'Test User', 'test', '$2y$10$k18d056QuigmzehFtPVgS.3sbNvbRJUK1Tf0M3PiESk6q.Z6l1kSW', 1, 'admin', 'FVY17cvxan2S9WmAKmIJ7G58BwzPT0IGQghnevdmgI2X2ShCxGLTbF2w2zPlJWnRvtFfgYoyiZPbPWcOccpxHPIt3S4ngpniVKggX8yvZeNflEcRvx9DPACgNBuJl3I4OiugWjaroM3nzS9aajfiMDhOY8OtYtQD0W2BfaIXjlxWFsor2lBhZswsdk9MrGqaXSiB2cA7bGx36N2N5ABWlGQrHPOxQDKcZ3unb26HKqFqJtdVJEGTf5Iz8ie2Mnzf', '2023-05-24 18:32:07', 0, '2023-05-08 00:53:41', 1, '2023-05-24 10:32:07', 0),
(2, 3, 'myt_admin', 'myt_admin', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', '4vzLR95xe4oPOhWK8C4XhL1f8ib6swOZmf0MJV2I5jsUHCNjBmgm5q3UviAhmPajlC5KNgqCejECL78ZKb4GjHIH203Sg2nGpxm0XgD58Ie7g9uGjrnQDZ7igW7aHpuI7QhyoKZTrgF8flQdbgHcTarBxttzAc7Reb12I7Me1wwtAVm9BD2zbC4XaCzpFpTL6rwvwDm4gKZTu0MuCXAJQ5zmEfJfkJ5prus2MnBagyV16PMxfzT1IRxZVkDECd4n', '2023-05-17 02:41:12', 0, '2023-05-09 07:25:04', 2, '2023-05-16 18:41:12', 0),
(3, 2, 'myt_mayrose', 'myt_mayrose', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', 'SCeDlkcuruN08xnfktTBS0bdqQ5Lzcc0AUbap2PmCE5nOCEqnVT2P7NTGzBV0C46lVGuyzLREY3EeLwx8QG3ZIdr76oRMxcADfxtFA2YZpn0jXdB6nmo2ean7C1ap19M3ud8s8c6h4ClxUSqZgUhE2RwDZZvyFi1EADKVdAA24j7zXXuScTZECjGK813rTkMklWdtD9n0Gj9mBCCrdDOFGJXvWN9Mw6Tc0MCYDdFf6L2xw7IurAJEKVGXfEKvDh8', '2023-05-18 00:25:24', 0, '2023-05-09 07:25:04', 3, '2023-05-17 16:25:24', 0),
(4, 5, 'myt_test', 'myt_test', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', 'P2rOAuFQIEaIxSBClJTQQFMTPL53LwlW7CoxDKPGlvpos2HwheSQm3fY5JzXZxdYS9AdtzeJWrgMOwDwWoV82RyvICHq3KPeRAtiuiaQmYC7CTIIHrIZXfAtvKf20cGEeJWpg0iDskuwPqIsUKouCqVvrxOEWuXyb4TcB95NdM1nDNCKlWx3dR7t39fbaFY5TnQo6vTvexbwH2vTEjkfOx3mFWlHzGkhDM1KxIKm5trXecUrkTRHHLpr8S4rvOG9', '2023-05-13 23:19:23', 0, '2023-05-09 07:26:38', 4, '2023-05-13 15:19:23', 0),
(5, 6, 'myt_donna', 'myt_donna', '$2y$10$szh03kQu57yY3dXZLJgUn.QTYVW3kRXqdsR1x7V5biuZaCjXACNzm', 1, 'admin', '9oPfs9j296JP38AsNMHQLvYy6VMjCYAUHmXK2RR1XnPPkOPYsbuYAkgoBkQeuCGWnW8j2kWmYfLyWN4wXmlcezfhRkkpYlCJbtYLFpNMZPf7hNlnddr9yHZALZVtemGH3RjKHqSe9j4FyX4rpnkfj226TPA26mHeFltZXSwUHpfMuPLXwhsLOgBuv3c8OH8RvgZsrnkHALHPDRq1oaKDxMkYrlYoTnfzoFz1Sj4y7IE6BcERINDEvxCfPJUxfpBV', '2023-05-17 23:49:23', 0, '2023-05-09 07:32:01', 5, '2023-05-17 15:49:23', 0),
(6, 7, 'Sheila Craus', 'myt_sheila', '$2y$10$k18d056QuigmzehFtPVgS.3sbNvbRJUK1Tf0M3PiESk6q.Z6l1kSW', 1, 'admin', 'bIs3kpSahBiFvln8LUugIKVTQzn3lmy1btbOm6RNkaL2AjEaq6iCbstryOUV6S6wJBN6hxFkUQ4EqQeotCo12Y989wOBxpsrvUJr6L0IL0AUJDz1gFSJndAqgrrPgS2fVPeSKHOO9CrltG4aAww1vsk1stFIpK2wzWdqY5FeoAPjEfX3PwGHojwgHegySQM2uUjUxcFQXQCvA4qOAJbfGd2xO8CHuJO2TKN4nDsfqhccJEuiznZw9FkxUhLuMbNG', '2023-05-17 19:06:45', 1, '2023-05-13 07:36:39', 6, '2023-05-17 11:06:45', 0),
(7, 8, 'myt_clyde', 'myt_clyde', '$2y$10$k18d056QuigmzehFtPVgS.3sbNvbRJUK1Tf0M3PiESk6q.Z6l1kSW', 1, 'admin', 'Fon7GlJqgYkQy0u6Kcvm3Oo0WWLPu0J4HwkS04AWWFX2D6lwHgV8GWLM6Jhq6E2LMaDEmr3T4SzvUSKfSSIHtEoZPbCFHJ4x4RB7xWrPPVfed0LyKZ7JkRUS8dBcDBJOldw8w0fCE0eeapH3kNvXWshWhxoab8RXwK6z1LkgJhSu6HLnWe9lTjGNhiwXjH2Gcl0k9CxLMZwfpnuS7PUh5yqGjnCQPUjQ4EB9oLqPtX8iWpoPVoIfskuAMn5ecpBb', '2023-05-17 21:19:00', 1, '2023-05-17 02:52:06', 7, '2023-05-17 13:19:00', 0);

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
(2, 1, '::1', 'Unidentified User Agent', 'Unknown Platform', 'FVY17cvxan2S9WmAKmIJ7G58BwzPT0IGQghnevdmgI2X2ShCxGLTbF2w2zPlJWnRvtFfgYoyiZPbPWcOccpxHPIt3S4ngpniVKggX8yvZeNflEcRvx9DPACgNBuJl3I4OiugWjaroM3nzS9aajfiMDhOY8OtYtQD0W2BfaIXjlxWFsor2lBhZswsdk9MrGqaXSiB2cA7bGx36N2N5ABWlGQrHPOxQDKcZ3unb26HKqFqJtdVJEGTf5Iz8ie2Mnzf', '2023-05-24 18:32:07', 'login', '2023-05-24 10:32:07', 'Login Successfully', 1.000000, 1.000000, 1, '2023-05-24 10:32:07', NULL, NULL, 0);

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
-- Indexes for table `item_type`
--
ALTER TABLE `item_type`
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
-- Indexes for table `promo_code`
--
ALTER TABLE `promo_code`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_code_applicable`
--
ALTER TABLE `promo_code_applicable`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_code_redeemed`
--
ALTER TABLE `promo_code_redeemed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_code_redeemed_attachment`
--
ALTER TABLE `promo_code_redeemed_attachment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_leave_id` (`promo_code_redeemed_id`);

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
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `api_log`
--
ALTER TABLE `api_log`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `api_response`
--
ALTER TABLE `api_response`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `item`
--
ALTER TABLE `item`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_type`
--
ALTER TABLE `item_type`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
-- AUTO_INCREMENT for table `promo_code`
--
ALTER TABLE `promo_code`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promo_code_applicable`
--
ALTER TABLE `promo_code_applicable`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promo_code_redeemed`
--
ALTER TABLE `promo_code_redeemed`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `promo_code_redeemed_attachment`
--
ALTER TABLE `promo_code_redeemed_attachment`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `representative`
--
ALTER TABLE `representative`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `retailer`
--
ALTER TABLE `retailer`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `userlog`
--
ALTER TABLE `userlog`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
