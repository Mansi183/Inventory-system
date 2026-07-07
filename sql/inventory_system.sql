-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 03, 2025 at 08:28 PM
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
-- Database: `inventory_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `assets`
--

CREATE TABLE `assets` (
  `asset_id` int(11) NOT NULL,
  `asset_name` varchar(100) DEFAULT NULL,
  `asset_type` varchar(100) DEFAULT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `vendor` varchar(100) DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assets`
--

INSERT INTO `assets` (`asset_id`, `asset_name`, `asset_type`, `serial_number`, `purchase_date`, `vendor`, `cost`, `status`, `created_at`) VALUES
(1, 'Dell OptiPlex 7090 Desktop', 'Desktop PC', 'DELL-7090-12345', '2023-05-10', 'Dell India Pvt Ltd', 45000.00, 'Available', '2025-09-03 09:43:34'),
(2, 'HP LaserJet Pro M404dn Printer', 'Printer', 'HP-LJM404-87965', '2022-09-15', 'HP Authorized Reseller', 18000.00, 'Available', '2025-09-03 09:46:56'),
(3, 'Lenovo ThinkPad T14 Laptop', 'Laptop', 'LNV-T14-55832', '2023-07-01', 'Lenovo India', 75000.00, 'Available', '2025-09-03 09:46:56'),
(4, 'Cisco Catalyst 2960-X Switch', 'Network Switch', 'CISCO-2960X-44578', '2023-06-20', 'Cisco Systems', 120000.00, 'Available', '2025-09-03 09:46:56'),
(5, 'TP-Link Archer AX6000 Router', 'Router', 'TPL-AX6000-77741', '2023-08-05', 'TP-Link India', 18000.00, 'Available', '2025-09-03 09:46:56'),
(6, 'Epson Perfection V600 Scanner', 'Scanner', 'EPS-V600-93321', '2022-11-25', 'Epson India', 15000.00, 'Available', '2025-09-03 09:46:56'),
(7, 'Samsung Galaxy Tab S7', 'Tablet', 'SAM-TABS7-88812', '2023-04-10', 'Samsung India', 60000.00, 'In Use', '2025-09-03 09:46:56'),
(8, 'Apple MacBook Pro 16\"', 'Laptop', 'APL-MBP16-2023', '2023-03-15', 'Apple India', 185000.00, 'Available', '2025-09-03 09:48:01'),
(9, 'HP EliteDesk 800 G6', 'Desktop PC', 'HP-ED800G6-33421', '2023-01-20', 'HP Authorized Reseller', 65000.00, 'Assigned', '2025-09-03 09:48:01'),
(10, 'Canon PIXMA TS9120', 'Printer', 'CAN-PIX9120-77890', '2022-12-05', 'Canon India', 12000.00, 'Available', '2025-09-03 09:48:01'),
(11, 'Netgear Nighthawk AX12', 'Router', 'NET-AX12-55678', '2023-02-10', 'Netgear India', 20000.00, 'In Use', '2025-09-03 09:48:01'),
(12, 'Lenovo ThinkCentre M90n', 'Desktop PC', 'LNV-M90N-99821', '2023-04-25', 'Lenovo India', 55000.00, 'Available', '2025-09-03 09:48:01'),
(13, 'Brother HL-L8360CDW', 'Printer', 'BRO-HL8360-33221', '2023-05-12', 'Brother India', 22000.00, 'Assigned', '2025-09-03 09:48:01'),
(14, 'Dell Latitude 7420', 'Laptop', 'DELL-L7420-11234', '2023-06-05', '', 80000.00, 'Available', '2025-09-03 09:48:01'),
(15, 'Cisco Meraki MX68', 'Network Security', 'CISCO-MX68-77888', '2023-07-18', 'Cisco Systems', 95000.00, 'In Use', '2025-09-03 09:48:01'),
(16, 'HP LaserJet MFP M428fdw', 'Printer', 'HP-LJM428-88921', '2022-08-10', 'HP Authorized Reseller', 35000.00, 'Available', '2025-09-03 09:48:01'),
(17, 'Asus ROG Strix G15', 'Laptop', 'ASUS-ROG15-33422', '2023-03-28', 'Asus India', 95000.00, 'Assigned', '2025-09-03 09:48:01'),
(18, 'TP-Link TL-SG108', 'Network Switch', 'TPL-SG108-11233', '2022-10-20', 'TP-Link India', 3500.00, 'Available', '2025-09-03 09:48:01'),
(20, 'Lenovo ThinkPad X1 Carbon', 'Laptop', 'LNV-X1C-77821', '2023-06-10', 'Lenovo India', 135000.00, 'In Use', '2025-09-03 09:48:01'),
(21, 'Epson EcoTank L6190', 'Printer', 'EPS-L6190-22334', '2023-04-05', 'Epson India', 25000.00, 'Available', '2025-09-03 09:48:01'),
(22, 'Canon LBP6030', 'Printer', 'SN-PR-003', '2023-04-16', 'Canon India Pvt. Ltd.', 18000.00, 'Available', '2025-09-03 12:57:09');

-- --------------------------------------------------------

--
-- Table structure for table `asset_assignments`
--

CREATE TABLE `asset_assignments` (
  `assign_id` int(11) NOT NULL,
  `asset_id` int(11) DEFAULT NULL,
  `emp_id` int(11) DEFAULT NULL,
  `assign_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asset_assignments`
--

INSERT INTO `asset_assignments` (`assign_id`, `asset_id`, `emp_id`, `assign_date`, `return_date`) VALUES
(13, 1, 1, '2023-05-15', '2025-09-03'),
(14, 2, 2, '2023-06-01', '2023-08-01'),
(15, 4, 3, '2023-07-01', NULL),
(16, 6, 4, '2023-08-10', NULL),
(17, 8, 5, '2023-07-25', NULL),
(18, 11, 6, '2023-08-15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `asset_requests`
--

CREATE TABLE `asset_requests` (
  `request_id` int(11) NOT NULL,
  `emp_id` int(11) NOT NULL,
  `asset_id` int(11) NOT NULL,
  `details` text DEFAULT NULL,
  `request_date` date NOT NULL,
  `request_type` enum('assign','return') NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asset_requests`
--

INSERT INTO `asset_requests` (`request_id`, `emp_id`, `asset_id`, `details`, `request_date`, `request_type`, `return_date`, `status`, `created_at`) VALUES
(6, 1, 15, '“Needed to secure the branch office network and enable advanced firewall, VPN, and traffic monitoring features.”', '2025-09-03', 'assign', NULL, 'Approved', '2025-09-03 10:28:10'),
(7, 2, 11, 'Need a high-speed Wi-Fi router for the new office floor to support multiple devices and ensure stable internet connectivity.', '2025-09-03', 'assign', NULL, 'Pending', '2025-09-03 10:51:03'),
(8, 1, 4, 'Need to expand LAN ports for new workstations in Engineering Dept.', '2025-09-03', 'assign', NULL, 'Pending', '2025-09-03 17:50:27'),
(9, 1, 4, 'Need to expand LAN ports for new workstations in Engineering Dept', '2025-09-03', 'assign', NULL, 'Pending', '2025-09-03 17:51:17');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `emp_id` int(11) NOT NULL,
  `emp_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `department` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`emp_id`, `emp_name`, `username`, `password`, `department`) VALUES
(1, 'Rajesh Kumar', 'rajesh', '1234', 'IT Department'),
(2, 'Priya Singh', 'priya', '1234', 'Procurement Department'),
(3, 'Suresh Naik', 'suresh', '1234', 'HR Department'),
(4, 'Anita Sharma', 'anita', '1234', 'Finance Department'),
(5, 'Arjun Singh', 'arjun', '1234', 'Engineering Department'),
(6, 'Neha Patil', 'neha', '1234', 'Logistics Department'),
(7, 'Vikram Joshi', 'vikram', '1234', 'Security Department'),
(11, 'parth meena', 'parth', '81dc9bdb52d04dc20036dbd8313ed055', 'IT Department');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notif_id` int(11) NOT NULL,
  `emp_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notif_id`, `emp_id`, `message`, `status`, `created_at`) VALUES
(9, 1, 'Rajesh Kumar requested return for assignment 13 on 2025-09-03', 'read', '2025-09-03 10:26:20'),
(10, 1, 'Your return request for assignment 13 has been processed by admin.', 'read', '2025-09-03 16:29:32'),
(11, 1, 'Your return request for assignment 13 has been processed by admin.', 'read', '2025-09-03 16:30:54'),
(12, 1, 'Rajesh Kumar requested asset ID 4 - Need to expand LAN ports for new workstations in Engineering Dept.', 'unread', '2025-09-03 17:50:27'),
(13, 1, 'Rajesh Kumar requested asset ID 4 - Need to expand LAN ports for new workstations in Engineering Dept', 'unread', '2025-09-03 17:51:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`asset_id`);

--
-- Indexes for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  ADD PRIMARY KEY (`assign_id`),
  ADD KEY `asset_id` (`asset_id`),
  ADD KEY `emp_id` (`emp_id`);

--
-- Indexes for table `asset_requests`
--
ALTER TABLE `asset_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `emp_id` (`emp_id`),
  ADD KEY `asset_id` (`asset_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`emp_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notif_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assets`
--
ALTER TABLE `assets`
  MODIFY `asset_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  MODIFY `assign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `asset_requests`
--
ALTER TABLE `asset_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notif_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `asset_assignments`
--
ALTER TABLE `asset_assignments`
  ADD CONSTRAINT `asset_assignments_ibfk_1` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`asset_id`),
  ADD CONSTRAINT `asset_assignments_ibfk_2` FOREIGN KEY (`emp_id`) REFERENCES `employees` (`emp_id`);

--
-- Constraints for table `asset_requests`
--
ALTER TABLE `asset_requests`
  ADD CONSTRAINT `asset_requests_ibfk_1` FOREIGN KEY (`emp_id`) REFERENCES `employees` (`emp_id`),
  ADD CONSTRAINT `asset_requests_ibfk_2` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`asset_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
