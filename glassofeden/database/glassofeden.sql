-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 26, 2026 at 03:42 PM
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
-- Database: `glassofeden`
--

-- --------------------------------------------------------

--
-- Table structure for table `floor_details`
--

CREATE TABLE `floor_details` (
  `id` int(11) NOT NULL,
  `property_id` int(11) DEFAULT NULL,
  `room_name` varchar(50) DEFAULT NULL,
  `area_size` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `floor_details`
--

INSERT INTO `floor_details` (`id`, `property_id`, `room_name`, `area_size`) VALUES
(1, 1, 'Living Room', 21),
(2, 1, 'Dining Room', 9.3),
(3, 1, 'Studio - Kitchen', 9.6),
(4, 1, 'TV Lounge', 9),
(5, 1, 'Master Bedroom', 15.6),
(6, 1, 'Guest Bedroom', 11.1),
(7, 1, 'Bathroom', 8.9),
(8, 1, 'Hallways & Wardrobe', 7.4);

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `category` enum('ALL','RESIDENTIAL','COMMERCIAL') DEFAULT 'RESIDENTIAL',
  `status` enum('Available','Sold Out') DEFAULT 'Available',
  `image_main` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`id`, `name`, `location`, `price`, `category`, `status`, `image_main`) VALUES
(1, 'The Minimalist Cube', 'Toronto, Canada', 2400000.00, 'RESIDENTIAL', 'Available', 'https://images.pexels.com/photos/323780/pexels-photo-323780.jpeg'),
(2, 'Glass Pavilion', 'Vancouver, Canada', 3100000.00, 'COMMERCIAL', 'Sold Out', 'https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `image_path`) VALUES
(1, 'Property Showcase', 'Elegant, high impact visuals that elevate each property.', 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?auto=format&fit=crop&w=800'),
(2, 'Site Planning', 'Smart, refined layouts that harmonize with the landscape.', 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800'),
(3, 'Building Design', 'Timeless architecture blending form, function, and luxury.', 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800'),
(4, 'Space Planning', 'Purposeful interiors designed for flow, balance, and quiet luxury.', 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=800');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `floor_details`
--
ALTER TABLE `floor_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `floor_details`
--
ALTER TABLE `floor_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
