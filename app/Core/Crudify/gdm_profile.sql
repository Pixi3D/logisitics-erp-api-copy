-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 02, 2023 at 06:04 AM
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
-- Database: `mytprojects_ob`
--

-- --------------------------------------------------------

--
-- Table structure for table `gdm_profile`
--

CREATE TABLE `gdm_profile` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `aog` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fasting` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `glucose_load_1h` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `glucose_load_2h` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `insulin_use` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `handout_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `added_by` int(11) NOT NULL,
  `added_on` datetime NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `updated_on` datetime DEFAULT NULL,
  `is_deleted` tinyint(4) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gdm_profile`
--

INSERT INTO `gdm_profile` (`id`, `patient_id`, `aog`, `fasting`, `glucose_load_1h`, `glucose_load_2h`, `insulin_use`, `handout_link`, `added_by`, `added_on`, `updated_by`, `updated_on`, `is_deleted`) VALUES
(6, 60, '234', '4536', '324', '234', 'asdfasdf', 'https://youtu.be/WJqP_0pW0Zc?si=M2DPUhCTxGuHMpX5', 4, '2023-09-22 14:27:47', 4, '2023-09-25 16:03:56', 1),
(7, 60, NULL, NULL, NULL, NULL, NULL, NULL, 4, '2023-09-25 16:04:03', NULL, NULL, 0),
(8, 72, 'wq', 'qf', 'qef', 'wef', 'wqef', 'https://youtu.be/jNYVbmVIP4A?si=SL8hP-FgxL6dSRui', 2, '2023-09-29 16:16:49', NULL, NULL, 0),
(9, 2, 'rrd', 'dece', 'dce', 'dec', 'edc', NULL, 2, '2023-10-02 13:50:07', NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `gdm_profile`
--
ALTER TABLE `gdm_profile`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `gdm_profile`
--
ALTER TABLE `gdm_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
