-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 29, 2023 at 03:07 AM
-- Server version: 5.7.43
-- PHP Version: 8.1.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mytprojects_pedia`
--

-- --------------------------------------------------------

--
-- Table structure for table `patient_queue`
--

CREATE TABLE `patient_queue` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `scheduled_on` date DEFAULT NULL,
  `complaint` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('queued','cancelled','finished') COLLATE utf8mb4_unicode_ci NOT NULL,
  `added_by` int(11) NOT NULL,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_queue`
--

INSERT INTO `patient_queue` (`id`, `patient_id`, `scheduled_on`, `complaint`, `status`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(1, 1, '2023-07-07', '', 'finished', 4, '2023-07-07 13:24:50', 4, '2023-09-01 12:01:14', 0),
(2, 2, '2023-07-07', '', 'queued', 4, '2023-07-07 13:27:31', NULL, NULL, 0),
(4, 3, '2023-07-07', 'ouchie', 'queued', 2, '2023-07-07 13:37:15', NULL, NULL, 0),
(5, 4, '2023-07-25', '', 'queued', 4, '2023-07-25 09:58:16', NULL, NULL, 0),
(6, 5, '2023-08-01', '', 'finished', 4, '2023-08-01 11:47:33', 4, '2023-08-01 14:31:43', 0),
(7, 6, '2023-08-01', '', 'finished', 4, '2023-08-01 14:09:20', 4, '2023-09-06 10:15:48', 0),
(9, 9, '2023-08-01', '', 'queued', 2, '2023-08-01 14:23:56', NULL, NULL, 0),
(10, 10, '2023-08-01', 'IDK', 'queued', 2, '2023-08-01 14:27:34', NULL, NULL, 0),
(11, 11, '2023-08-03', '', 'finished', 3, '2023-08-03 11:34:33', 4, '2023-09-01 12:26:23', 0),
(12, 12, '2023-08-03', '', 'queued', 2, '2023-08-03 17:03:46', NULL, NULL, 0),
(13, 11, '2023-08-03', 'Follow-up', 'finished', 2, '2023-08-03 17:07:32', 4, '2023-09-01 12:26:23', 0),
(14, 6, '2023-08-04', 'Follow-up', 'finished', 2, '2023-08-04 13:37:06', 4, '2023-09-06 10:15:48', 0),
(15, 6, '2023-08-16', 'Follow-up', 'finished', 2, '2023-08-16 12:51:06', 4, '2023-09-06 10:15:48', 0),
(16, 6, '2023-08-24', '', 'finished', 4, '2023-08-24 11:16:16', 4, '2023-09-06 10:15:48', 0),
(17, 13, '2023-09-04', '', 'finished', 4, '2023-09-04 14:41:56', 4, '2023-09-04 15:00:31', 0),
(18, 16, '2023-09-04', 'Rashes', 'finished', 3, '2023-09-04 23:58:56', 3, '2023-09-05 00:00:53', 0),
(19, 1, '2023-09-01', 'asd', 'queued', 1, '2023-09-06 08:33:45', NULL, NULL, 0),
(20, 1, '2023-09-06', NULL, 'queued', 1, '2023-09-06 14:40:27', NULL, NULL, 0),
(21, 21, '2023-09-11', 'test', 'queued', 1, '2023-09-11 14:12:42', NULL, NULL, 0),
(22, 22, '2023-09-11', 'test', 'queued', 1, '2023-09-11 14:19:43', NULL, NULL, 0),
(23, 22, '2023-09-11', 'note', 'queued', 1, '2023-09-11 14:38:30', NULL, NULL, 0),
(24, 21, '2023-09-29', 'Sick', 'queued', 1, '2023-09-29 01:44:15', NULL, NULL, 0),
(25, 18, '2023-09-29', 'Headache', 'queued', 1, '2023-09-29 01:44:15', NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `patient_queue`
--
ALTER TABLE `patient_queue`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `patient_queue`
--
ALTER TABLE `patient_queue`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
