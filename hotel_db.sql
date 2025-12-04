-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 10:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hotel_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(2, 'admin', '1234', '2025-10-28 08:43:47'),
(4, 'ukpai kelvin', '12345', '2025-10-28 08:43:47');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `check_in` date DEFAULT NULL,
  `check_out` date DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `room_id`, `fullname`, `email`, `phone`, `check_in`, `check_out`, `total_price`, `created_at`) VALUES
(7, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-29', 255000.00, '2025-11-26 10:38:24'),
(8, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-29', 255000.00, '2025-11-26 10:38:36'),
(9, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-29', 255000.00, '2025-11-26 10:38:43'),
(10, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 340000.00, '2025-11-26 10:42:32'),
(11, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 340000.00, '2025-11-26 10:42:36'),
(12, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 340000.00, '2025-11-26 10:43:51'),
(13, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 340000.00, '2025-11-26 10:43:53'),
(14, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 340000.00, '2025-11-26 10:43:56'),
(15, 3, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 280000.00, '2025-11-26 10:44:53'),
(16, 8, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 240000.00, '2025-11-26 10:48:20'),
(17, 8, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 240000.00, '2025-11-26 10:49:23'),
(18, 8, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-26', '2025-11-30', 240000.00, '2025-11-26 10:52:01'),
(19, 3, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-11-27', '2025-11-29', 140000.00, '2025-11-27 12:20:05'),
(20, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-12-01', '2025-12-05', 340000.00, '2025-12-01 08:21:30'),
(21, 2, 'kelvin sunday', 'ukpaikelvin41@gmail.com', '07081336790', '2025-12-01', '2025-12-05', 340000.00, '2025-12-01 08:32:31'),
(22, 2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-12-01', '2025-12-05', 340000.00, '2025-12-01 18:00:42'),
(23, 8, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '2025-12-02', '2025-12-06', 240000.00, '2025-12-02 22:48:33');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `type`, `price`, `image`, `description`) VALUES
(2, 'Executive Suite', 85000.00, 'room2.jpg', 'Luxurious suite with living area, workspace, and premium amenities.'),
(3, 'Family Room', 70000.00, 'room3.jpg', 'Comfortable family room with two double beds and balcony.'),
(8, 'Deluxe room', 60000.00, '3d-rendering-beautiful-luxury-dark-wood-european-classic-bedroom-suite-hotel.jpg', 'Spacious deluxe room with king-size bed and city view (edited)');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `profile_image`, `created_at`) VALUES
(1, '', 'ukpaik45@gmail.com', '09076521818', '$2y$10$0YmWTCk1AFHGdZpe04v6nO/4GrcrDPL1dw2QUV1ikhZ.QN2CnhGRu', NULL, '2025-11-03 12:14:59'),
(2, 'ukpai sunday kelvin', 'ukpaik46@gmail.com', '07081338790', '$2y$10$J.usV27hAuOCRU3C7KjcdOZ/iESOfdH6PXf.6fsLgfZVsdugFpdkW', NULL, '2025-11-03 13:13:03'),
(3, 'ukpai grace', 'grace4luv@gmail.com', '0916855920908', '$2y$10$c447rbHNpr3fpKjIIUuckOUSirNtIktRrMwiCZb33fVjVkGVorEm.', NULL, '2025-11-03 18:22:46'),
(4, 'bidemi abolaji', 'bedex123@gmail.com', '08123456780', '$2y$10$JOXP/AwkgpUz5lulbVhHQ.EBGSI59iNTkmUvwETk7/49zEYtV.8KK', NULL, '2025-11-20 22:42:40'),
(5, 'kelvin sunday', 'ukpaikelvin41@gmail.com', '07081336790', '$2y$10$D.7yIzAuRBbwgudYj0iKxOtZP3nBm5uHjaNLZLSr.f2bzv.x9m0nm', NULL, '2025-12-01 08:31:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
