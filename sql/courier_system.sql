-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 02:45 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `courier_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `role` enum('admin','employee','courier') NOT NULL DEFAULT 'employee'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `username`, `password`, `full_name`, `created_at`, `role`) VALUES
(1, 'admin', '$2y$12$.V0H8KgJ1/4DkuM10qDu1.84eBMOUu8Wf5PAkGlfDSM4ImAklxkjG', 'NOVEX Administrator', '2026-12-15 00:18:14', 'admin'),
(2, 'employee1', '$2y$12$zfpJLI0zt/01iw7JTJC9g.0uRAPc0g6dB6GTb511HURPs5BX/ggbe', 'Georgi Dimitrov', '2026-12-15 00:55:08', 'employee'),
(3, 'employee2', '$2y$12$6zLOaXL7X94YflyN.a6vqOID3HGKbbWawShcwBDvQ/s6vTKYnIUbO', 'Maria Ivanova', '2026-12-15 00:55:08', 'employee'),
(4, 'courier1', '$2y$12$pWgv09RG8um6ec44MGiowesCvSJX/3zYuzACQ6rBgDkR3iLSrnixG', 'Ivan Petrov', '2026-12-15 00:55:09', 'courier'),
(5, 'courier2', '$2y$12$KQ4XHB8XE3sS8vza9aXE/.jXJY1pR7dW6qkztoYRvPadyEqfKgPXS', 'Elena Georgieva', '2026-12-15 00:55:09', 'courier');

-- --------------------------------------------------------

--
-- Table structure for table `shipments`
--

CREATE TABLE `shipments` (
  `id` int(11) NOT NULL,
  `tracking_number` varchar(50) NOT NULL,
  `sender_name` varchar(100) NOT NULL,
  `sender_address` varchar(255) NOT NULL,
  `sender_phone` varchar(30) NOT NULL,
  `receiver_name` varchar(100) NOT NULL,
  `receiver_address` varchar(255) NOT NULL,
  `receiver_phone` varchar(30) NOT NULL,
  `description` text DEFAULT NULL,
  `weight` decimal(8,2) DEFAULT NULL,
  `current_status` varchar(100) NOT NULL DEFAULT 'Приета в офис',
  `current_location` varchar(150) NOT NULL DEFAULT 'Неизвестно',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_completed` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipments`
--

INSERT INTO `shipments` (`id`, `tracking_number`, `sender_name`, `sender_address`, `sender_phone`, `receiver_name`, `receiver_address`, `receiver_phone`, `description`, `weight`, `current_status`, `current_location`, `created_at`, `is_completed`) VALUES
(1, 'NOVEX1001', 'Ivan Petrov', 'Sofia, Bulgaria', '0888123456', 'Maria Ivanova', 'Plovdiv, Bulgaria', '0888765432', 'Clothing and accessories', 2.50, 'In Transit', 'Distribution Center - Plovdiv', '2026-12-15 02:17:02', 0),
(2, 'NOVEX04C31676', 'test', '1', '1', 'aa', 'aa', 'aa', 'aaaa', 27.00, 'Arrived at Distribution Center', 'NOVEX Express Office', '2026-12-15 02:27:29', 0),
(4, 'NOVEX1002', 'Georgi Dimitrov', 'Sofia, Bulgaria', '0888111222', 'Elena Petrova', 'Plovdiv, Bulgaria', '0888222333', 'Electronic accessories', 1.50, 'Delivered', 'Plovdiv Delivery Office', '2026-12-15 02:51:39', 1),
(5, 'NOVEX1003', 'Maria Ivanova', 'Varna, Bulgaria', '0888333444', 'Nikolay Georgiev', 'Burgas, Bulgaria', '0888444555', 'Clothing package', 2.30, 'In Transit', 'Distribution Center - Burgas', '2026-12-15 02:51:39', 0),
(6, 'NOVEX1004', 'Ivan Nikolov', 'Stara Zagora, Bulgaria', '0888555666', 'Petar Hristov', 'Sofia, Bulgaria', '0888666777', 'Books and documents', 0.80, 'Accepted at Office', 'NOVEX Express Office - Stara Zagora', '2026-12-15 02:51:39', 0),
(7, 'NOVEX1005', 'Daniela Todorova', 'Plovdiv, Bulgaria', '0888777888', 'Stefan Kolev', 'Varna, Bulgaria', '0888999000', 'Sports equipment', 4.20, 'Out for Delivery', 'Varna Delivery Office', '2026-12-15 02:51:39', 0),
(8, 'NOVEX1006', 'Dimitar Petrov', 'Burgas, Bulgaria', '0888111333', 'Kristina Vasileva', 'Ruse, Bulgaria', '0888222444', 'Household items', 3.75, 'Arrived at Distribution Center', 'Distribution Center - Ruse', '2026-12-15 02:51:39', 0),
(9, 'NOVEX1007', 'Alexandra Ivanova', 'Ruse, Bulgaria', '0888333555', 'Martin Dimitrov', 'Sofia, Bulgaria', '0888444666', 'Mobile phone accessories', 0.65, 'Delivered', 'Sofia Delivery Office', '2026-12-15 02:51:39', 1),
(10, 'NOVEX1008', 'Todor Stoyanov', 'Sofia, Bulgaria', '0888555777', 'Nadia Georgieva', 'Veliko Tarnovo, Bulgaria', '0888666888', 'Kitchen equipment', 5.10, 'In Transit', 'Distribution Center - Veliko Tarnovo', '2026-12-15 02:51:39', 0),
(11, 'NOVEX1009', 'Viktoria Angelova', 'Varna, Bulgaria', '0888777999', 'Borislav Petrov', 'Plovdiv, Bulgaria', '0888999111', 'Personal belongings', 2.00, 'Delivered', 'Plovdiv Delivery Office', '2026-12-15 02:51:39', 1),
(12, 'NOVEX1010', 'Hristo Dimitrov', 'Pleven, Bulgaria', '0888111444', 'Simona Koleva', 'Burgas, Bulgaria', '0888222555', 'Office supplies', 6.40, 'Accepted at Office', 'NOVEX Express Office - Pleven', '2026-12-15 02:51:39', 0),
(13, 'NOVEX1011', 'Radoslav Ivanov', 'Blagoevgrad, Bulgaria', '0888333666', 'Gabriela Nikolova', 'Sofia, Bulgaria', '0888444777', 'Computer components', 1.90, 'Delivered', 'Sofia Delivery Office', '2026-12-15 02:51:39', 1);

-- --------------------------------------------------------

--
-- Table structure for table `shipment_status_history`
--

CREATE TABLE `shipment_status_history` (
  `id` int(11) NOT NULL,
  `shipment_id` int(11) NOT NULL,
  `status` varchar(100) NOT NULL,
  `location` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `event_time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shipment_status_history`
--

INSERT INTO `shipment_status_history` (`id`, `shipment_id`, `status`, `location`, `description`, `event_time`) VALUES
(1, 1, 'Accepted at Office', 'Sofia Central Office', 'Shipment successfully registered.', '2026-12-15 02:17:02'),
(2, 1, 'In Transit', 'Distribution Center - Plovdiv', 'Shipment arrived at the distribution center.', '2026-12-15 02:17:02'),
(3, 2, 'Приета в офис', 'NOVEX Express Office', 'Shipment successfully registered.', '2026-12-15 02:27:29'),
(4, 2, 'Arrived at Distribution Center', 'NOVEX Express Office', 'dada', '2026-12-15 02:29:52'),
(9, 4, 'Delivered', 'Plovdiv Delivery Office', 'Shipment successfully delivered to the recipient.', '2026-12-15 02:52:01'),
(10, 5, 'In Transit', 'Distribution Center - Burgas', 'Shipment is currently travelling to its destination.', '2026-12-15 02:52:01'),
(11, 6, 'Accepted at Office', 'NOVEX Express Office - Stara Zagora', 'Shipment successfully accepted at the office.', '2026-12-15 02:52:01'),
(12, 7, 'Out for Delivery', 'Varna Delivery Office', 'Shipment is with the courier for final delivery.', '2026-12-15 02:52:01'),
(13, 8, 'Arrived at Distribution Center', 'Distribution Center - Ruse', 'Shipment arrived at the distribution center.', '2026-12-15 02:52:01'),
(14, 9, 'Delivered', 'Sofia Delivery Office', 'Shipment successfully delivered to the recipient.', '2026-12-15 02:52:01'),
(15, 10, 'In Transit', 'Distribution Center - Veliko Tarnovo', 'Shipment is currently travelling to its destination.', '2026-12-15 02:52:01'),
(16, 11, 'Delivered', 'Plovdiv Delivery Office', 'Shipment successfully delivered to the recipient.', '2026-12-15 02:52:01'),
(17, 12, 'Accepted at Office', 'NOVEX Express Office - Pleven', 'Shipment successfully accepted at the office.', '2026-12-15 02:52:01'),
(18, 13, 'Delivered', 'Sofia Delivery Office', 'Shipment successfully delivered to the recipient.', '2026-12-15 02:52:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `shipments`
--
ALTER TABLE `shipments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_number` (`tracking_number`),
  ADD KEY `idx_sender_name` (`sender_name`),
  ADD KEY `idx_receiver_name` (`receiver_name`),
  ADD KEY `idx_current_status` (`current_status`);

--
-- Indexes for table `shipment_status_history`
--
ALTER TABLE `shipment_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `shipment_id` (`shipment_id`),
  ADD KEY `idx_event_time` (`event_time`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `shipments`
--
ALTER TABLE `shipments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `shipment_status_history`
--
ALTER TABLE `shipment_status_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `shipment_status_history`
--
ALTER TABLE `shipment_status_history`
  ADD CONSTRAINT `shipment_status_history_ibfk_1` FOREIGN KEY (`shipment_id`) REFERENCES `shipments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
