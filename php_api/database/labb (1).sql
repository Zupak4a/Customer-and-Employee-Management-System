-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 05:37 PM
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
-- Database: `labb`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL COMMENT 'รหัสลูกค้า',
  `firstName` varchar(50) NOT NULL COMMENT 'ชื่อลูกค้า',
  `lastName` varchar(50) NOT NULL COMMENT 'นามสกุลลูกค้า',
  `phone` varchar(15) DEFAULT NULL COMMENT 'เบอร์โทรศัพท์',
  `username` varchar(20) NOT NULL COMMENT 'ชื่อเข้าสู่ระบบ',
  `password` varchar(255) NOT NULL COMMENT 'รหัสผ่าน (รองรับการ Hash)',
  `role` enum('user','admin') NOT NULL DEFAULT 'user' COMMENT 'บทบาทผู้ใช้',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'วันที่สมัครสมาชิก'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `firstName`, `lastName`, `phone`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'สมชาย', 'ใจดี', '0812345671', 'somchai_01', '0001', 'user', '2026-04-30 13:00:47'),
(2, 'สมหญิง', 'รักเรียน', '0812345672', 'somying_02', '0002', 'user', '2026-04-30 13:00:47'),
(3, 'มานะ', 'อดทน', '0812345673', 'mana_03', '0003', 'user', '2026-04-30 13:00:47'),
(4, 'มานี', 'มีสุข', '0812345674', 'manee_04', '0004', 'user', '2026-04-30 13:00:47'),
(5, 'ปิติ', 'ยินดี', '0812345675', 'piti_05', '0005', 'user', '2026-04-30 13:00:47'),
(6, 'ชูใจ', 'มั่นคง', '0812345676', 'choojai_06', '0006', 'user', '2026-04-30 13:00:47'),
(7, 'วีระ', 'เก่งกาจ', '0812345677', 'veera_07', '0007', 'user', '2026-04-30 13:00:47'),
(8, 'สมศักดิ์', 'รักชาติ', '0812345678', 'somsak_08', '0008', 'user', '2026-04-30 13:00:47'),
(9, 'สุนี', 'อ่อนหวาน', '0812345679', 'sunee_09', '0009', 'user', '2026-04-30 13:00:47'),
(10, 'อุดม', 'รุ่งเรือง', '0812345610', 'udom_10', '0010', 'user', '2026-04-30 13:00:47'),
(11, 'ประภาส', 'แจ่มใส', '0812345611', 'praphat_11', '0011', 'user', '2026-04-30 13:00:47'),
(12, 'นารี', 'สวยงาม', '0812345612', 'naree_12', '0012', 'user', '2026-04-30 13:00:47'),
(13, 'กิตติ', 'ขยันทำ', '0812345613', 'kitti_13', '0013', 'user', '2026-04-30 13:00:47'),
(14, 'จตุพร', 'มีโชค', '0812345614', 'jatuporn_14', '0014', 'user', '2026-04-30 13:00:47'),
(15, 'ธงชัย', 'ชนะภัย', '0812345615', 'thongchai_15', '0015', 'user', '2026-04-30 13:00:47'),
(16, 'จันทร์จิรา', 'สว่างไสว', '0812345616', 'janjira_16', '0016', 'user', '2026-04-30 13:00:47'),
(17, 'อมรเทพ', 'เทพประทาน', '0812345617', 'amornthep_17', '0017', 'user', '2026-04-30 13:00:47'),
(18, 'สิรินธร', 'พรประเสริฐ', '0812345618', 'sirindhorn_18', '0018', 'user', '2026-04-30 13:00:47'),
(19, 'เกรียงไกร', 'กล้าหาญ', '0812345619', 'kriangkrai_19', '0019', 'user', '2026-04-30 13:00:47'),
(20, 'พัชราภา', 'เลิศเลอ', '0812345620', 'patcharapa_20', '0020', 'user', '2026-04-30 13:00:47');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `emp_id` int(11) NOT NULL,
  `emp_name` varchar(100) NOT NULL COMMENT 'ชื่อ-นามสกุลพนักงาน',
  `username` varchar(50) NOT NULL COMMENT 'ชื่อเข้าใช้งาน',
  `password` varchar(255) NOT NULL COMMENT 'รหัสผ่าน (Hash)',
  `role` enum('admin','staff') DEFAULT 'staff' COMMENT 'ระดับสิทธิ์',
  `last_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`emp_id`, `emp_name`, `username`, `password`, `role`, `last_login`) VALUES
(1, 'ผู้ดูแลระบบ', 'admin', '1234', 'admin', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`emp_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสลูกค้า', AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `emp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
