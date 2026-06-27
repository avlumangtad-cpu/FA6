-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 27, 2026 at 09:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dogs_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `dogs`
--

CREATE TABLE `dogs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `breed` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `address` varchar(255) NOT NULL,
  `color` varchar(100) NOT NULL,
  `height` varchar(50) NOT NULL,
  `weight` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dogs`
--

INSERT INTO `dogs` (`id`, `name`, `breed`, `age`, `address`, `color`, `height`, `weight`, `created_at`) VALUES
(1, 'Tax', 'French Bulldog', 2, 'Santa Ana', 'Black & Brown', '13', '20', '2026-06-27 06:30:51'),
(2, 'Sakura', 'French Bulldog', 1, 'Santa Ana', 'Black', '12', '19', '2026-06-27 06:32:24'),
(3, 'Bruce', 'American Bulldog', 2, 'Santa Ana', 'Khaki', '22', '45', '2026-06-27 06:33:07'),
(4, 'Buster', 'Chihuahua', 3, 'Santa Ana', 'Black', '12', '20', '2026-06-27 06:37:55'),
(5, 'Brownie', 'Dachshund', 3, 'Santa Ana', 'Brown', '10', '23', '2026-06-27 06:39:22'),
(6, 'Rion', 'Dachshund', 2, 'Pandacan', 'Black', '22', '23', '2026-06-27 06:40:06'),
(7, 'Mykel', 'Dachshund', 3, 'Santa Mesa', 'Khaki', '45', '80', '2026-06-27 06:40:33'),
(8, 'Pops', 'Dachshund', 8, 'River City', 'Khaki', '24', '50', '2026-06-27 06:41:06'),
(9, 'Josh', 'Chihuahua', 2, 'Santa Ana', 'White', '24', '50', '2026-06-27 06:41:25'),
(10, 'Remp', 'Chihuahua', 2, 'Santa Ana', 'White', '24', '50', '2026-06-27 06:41:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `dogs`
--
ALTER TABLE `dogs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `dogs`
--
ALTER TABLE `dogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
