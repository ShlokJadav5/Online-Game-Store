-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 08, 2025 at 08:28 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `epic games`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `name` varchar(20) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(8) NOT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`name`, `email`, `password`) VALUES
('Shlok', 'shlokjadav@gmail.com', 'sh12'),
('Meet', 'meetparmar@gmail.com', 'm12');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `gid` int NOT NULL,
  `aname` varchar(8) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`gid`, `aname`) VALUES
(57, 'Mp'),
(55, 'mk');

-- --------------------------------------------------------

--
-- Table structure for table `employee_details`
--

DROP TABLE IF EXISTS `employee_details`;
CREATE TABLE IF NOT EXISTS `employee_details` (
  `country` text NOT NULL,
  `email` varchar(20) NOT NULL,
  `fname` text NOT NULL,
  `lname` text NOT NULL,
  `aname` varchar(8) NOT NULL,
  `dob` date NOT NULL,
  `password` varchar(8) NOT NULL,
  PRIMARY KEY (`aname`),
  UNIQUE KEY `aname` (`aname`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `employee_details`
--

INSERT INTO `employee_details` (`country`, `email`, `fname`, `lname`, `aname`, `dob`, `password`) VALUES
('India', 'shlokjadav5@gmail.co', 'Shlok', 'Jadav', 'sh12', '2004-03-05', 'sh12');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

DROP TABLE IF EXISTS `games`;
CREATE TABLE IF NOT EXISTS `games` (
  `cover_img` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `dis` varchar(1000) NOT NULL,
  `price` int NOT NULL,
  `gi1` varchar(100) NOT NULL,
  `gi2` varchar(100) NOT NULL,
  `gi3` varchar(100) NOT NULL,
  `gi4` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`cover_img`, `id`, `name`, `dis`, `price`, `gi1`, `gi2`, `gi3`, `gi4`) VALUES
('Gimages/cod1.jpg', 55, 'Call of Duty ', 'An open world game', 25, 'Gimages/cod2.jpeg', 'Gimages/cod3.jpeg', 'Gimages/cod4.jpeg', 'Gimages/cod5.jpeg'),
('Gimages/gow1.jpg', 58, 'God of War', 'An open world game', 30, 'Gimages/gow2.jpeg', 'Gimages/gow3.jpeg', 'Gimages/gow4.jpeg', 'Gimages/gow5.jpg'),
('Gimages/re1.jpg', 56, 'Read Dead Redemption', 'An open world game', 100, 'Gimages/re2.jpg', 'Gimages/re3.jpg', 'Gimages/re4.jpg', 'Gimages/re5.jpeg'),
('Gimages/nfs1.jpg', 57, 'Need For Speed', 'Racing Game', 5, 'Gimages/nfs2.jpg', 'Gimages/nfs3.jpeg', 'Gimages/nfs4.jpeg', 'Gimages/nfs5.jpeg'),
('Gimages/gta1.jpeg', 59, 'Grand Theft Auto 5', 'An open world game', 20, 'Gimages/gta2.jpeg', 'Gimages/gta3.jpeg', 'Gimages/gta4.jpeg', 'Gimages/gta5.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `oid` int NOT NULL AUTO_INCREMENT,
  `aname` varchar(50) NOT NULL,
  `id` int NOT NULL,
  `cover_img` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `date of buying` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`oid`)
) ENGINE=MyISAM AUTO_INCREMENT=93 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`oid`, `aname`, `id`, `cover_img`, `name`, `date of buying`) VALUES
(37, 'Mp', 56, 'Gimages/re1.jpg', 'Read Dead Redemption', '2025-01-06 23:39:52'),
(36, 'Mp', 59, 'Gimages/gta1.jpeg', 'Grand Theft Auto 5', '2025-02-06 23:39:52'),
(35, 'Mp', 55, 'Gimages/cod1.jpg', 'Call of Duty ', '2025-03-21 23:39:52'),
(34, 'Mp', 58, 'Gimages/gow1.jpg', 'God of War', '2025-03-21 23:39:52'),
(90, 'HM', 55, 'Gimages/cod1.jpg', 'Call of Duty ', '2025-04-08 04:28:22'),
(89, 'HM', 56, 'Gimages/re1.jpg', 'Read Dead Redemption', '2025-04-08 04:28:22'),
(92, 'sh12', 58, 'Gimages/gow1.jpg', 'God of War', '2025-04-08 07:02:53'),
(88, 'HM', 59, 'Gimages/gta1.jpeg', 'Grand Theft Auto 5', '2025-04-08 04:27:33'),
(91, 'sh12', 55, 'Gimages/cod1.jpg', 'Call of Duty ', '2025-04-08 07:01:17');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

DROP TABLE IF EXISTS `user_details`;
CREATE TABLE IF NOT EXISTS `user_details` (
  `country` text NOT NULL,
  `email` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fname` text NOT NULL,
  `lname` text NOT NULL,
  `aname` varchar(8) NOT NULL,
  `dob` date NOT NULL,
  `password` varchar(8) NOT NULL,
  `gender` text NOT NULL,
  `date of joining` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `otp` varchar(6) NOT NULL,
  PRIMARY KEY (`aname`),
  UNIQUE KEY `aname` (`aname`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `email_2` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`country`, `email`, `fname`, `lname`, `aname`, `dob`, `password`, `gender`, `date of joining`, `otp`) VALUES
('India', 'shlokjadav5@gmail.com', 'Shlok', 'Jadav', 'sh12', '2004-03-05', 'sh12', 'Male', '2024-10-01 18:15:49', ''),
('Nepal', 'meetp4626@gmail.com', 'Meet', 'Parmar', 'MP', '2024-10-10', 'm12', 'Male', '2025-01-15 18:15:49', ''),
('India', 'bhakti@gmail.com', 'Bhakti', 'Jadav', 'bh8', '2014-06-14', 'bh12', 'Female', '2025-03-21 18:34:21', ''),
('China', 'hing@gmail.com', 'Hing', 'Ching', 'hc', '2018-06-05', 'hc12', 'Female', '2025-03-22 00:18:06', ''),
('Canada', 'moses@gmail.com', 'Moses', 'Keripurwala', 'mk', '2003-09-18', 'mk12', 'Male', '2025-03-27 09:30:44', ''),
('India', 'hetmodi206@gmail.com', 'Het', 'Modi', 'HM', '2004-06-20', 'hm', 'Male', '2025-04-08 04:26:27', '');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
