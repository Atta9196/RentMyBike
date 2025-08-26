-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 09, 2025 at 01:20 PM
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
-- Database: `rentmybike_db`
--
CREATE DATABASE IF NOT EXISTS rentmybike_db;
USE rentmybike_db;
-- --------------------------------------------------------

--
-- Table structure for table `vehicle_details`
--

CREATE TABLE `vehicle_details` (
  `vehicle_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bike_name` varchar(100) NOT NULL,
  `bike_description` varchar(500) DEFAULT NULL,
  `bike_category` varchar(50) DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `year_manufactured` year(4) DEFAULT NULL,
  `rental_price_per_day` decimal(10,2) DEFAULT NULL,
  `rental_price_per_hour` decimal(10,2) DEFAULT NULL,
  `availability_status` enum('Available','Unavailable','Maintenance') DEFAULT 'Available',
  `location` varchar(100) DEFAULT NULL,
  `keywords` varchar(100) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `additional_images` text DEFAULT NULL,
  `features` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle_details`
--

INSERT INTO `vehicle_details` (`vehicle_id`, `user_id`, `bike_name`, `bike_description`, `bike_category`, `brand`, `model`, `year_manufactured`, `rental_price_per_day`, `rental_price_per_hour`, `availability_status`, `location`, `keywords`, `image_url`, `video_url`, `additional_images`, `features`, `created_at`, `updated_at`) VALUES
(1, 1, 'Mountain Explorer', 'High-quality mountain bike perfect for trails and adventure rides', 'Mountain', 'Trek', 'X-Caliber 8', '2022', 25.00, 5.00, 'Available', 'Downtown Area', 'mountain,trail,adventure,trek', 'Server/uploads/mountain_bike_1.jpg', NULL, NULL, NULL, '2025-08-08 12:34:16', '2025-08-08 20:25:43'),
(2, 2, 'City Cruiser', 'Comfortable city bike ideal for commuting and leisure rides', 'City', 'Giant', 'Escape 3', '2023', 20.00, 4.00, 'Available', 'City Center', 'city,commute,leisure,comfortable', 'Server/uploads/city_bike_1.jpg', NULL, NULL, NULL, '2025-08-08 12:34:16', '2025-08-08 20:25:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  ADD PRIMARY KEY (`vehicle_id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  MODIFY `vehicle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `vehicle_details`
--
ALTER TABLE `vehicle_details`
  ADD CONSTRAINT `vehicle_details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
