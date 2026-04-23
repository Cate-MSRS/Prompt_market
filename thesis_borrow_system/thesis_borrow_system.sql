-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2025 at 07:10 AM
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
-- Database: `thesis_borrow_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrows`
--

CREATE TABLE `borrows` (
  `borrow_id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `thesis_id` varchar(20) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrows`
--

INSERT INTO `borrows` (`borrow_id`, `student_id`, `thesis_id`, `borrow_date`, `due_date`, `return_id`) VALUES
(1, '6704800035', 'IT67001', '2025-05-27', '2025-06-03', 1),
(2, '6704800035', 'IT67001', '2025-05-27', '2025-06-03', 2),
(3, '6704800035', 'IT67001', '2025-05-20', '2025-06-27', 3),
(4, '6704800035', 'IT67001', '2025-05-01', '2025-06-08', 4),
(5, '6704800035', 'IT67001', '2025-05-28', '2025-06-04', 5),
(6, '6704800035', '54', '2025-05-28', '2025-06-04', 6),
(7, '6704800035', 'IT67001', '2025-05-28', '2025-06-04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `return_id` int(11) NOT NULL,
  `borrow_id` int(11) NOT NULL,
  `return_date` date NOT NULL,
  `fine_amount` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`return_id`, `borrow_id`, `return_date`, `fine_amount`) VALUES
(1, 1, '2025-05-27', 0.00),
(2, 2, '2025-05-27', 0.00),
(3, 3, '2025-05-27', 0.00),
(4, 4, '2025-05-27', 0.00),
(5, 5, '2025-05-28', 0.00),
(6, 6, '2025-05-28', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `enrollment_year` int(4) NOT NULL,
  `graduation_year` int(4) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `enrollment_year`, `graduation_year`, `phone_number`, `username`, `password`, `email`) VALUES
('6704800035', 'ธรรมสรณ์', 'สาครขำ', 2567, 2571, '0918422917', 'cate', 'marinesolarreilimbeariss', 'feji2549@gmaill.com');

-- --------------------------------------------------------

--
-- Table structure for table `theses`
--

CREATE TABLE `theses` (
  `thesis_id` varchar(20) NOT NULL,
  `title_th` varchar(255) NOT NULL,
  `title_en` varchar(255) NOT NULL,
  `academic_year` int(4) NOT NULL,
  `authors` text NOT NULL,
  `abstract` text DEFAULT NULL,
  `keywords` text DEFAULT NULL,
  `status` enum('available','borrowed') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `theses`
--

INSERT INTO `theses` (`thesis_id`, `title_th`, `title_en`, `academic_year`, `authors`, `abstract`, `keywords`, `status`) VALUES
('54', 'หก', 'six', 5454, 'นายก', 'กด', 'นก', 'available'),
('IT67001', 'ระบบแนะนำเส้นทางท่องเที่ยวอัจฉริยะสำหรับนักท่องเที่ยวในกรุงเทพมหานคร', 'Intelligent Tourist Route Recommendation System for Travelers in Bangkok', 2567, 'นางสาวสุดารัตน์ งามยิ่ง', 'งานวิจัยนี้มุ่งเน้นการพัฒนาระบบแนะนำเส้นทางท่องเที่ยวอัจฉริยะสำหรับนักท่องเที่ยวในกรุงเทพมหานคร โดยระบบจะใช้ข้อมูลสถานที่ท่องเที่ยวประเภทต่าง ๆ และความสนใจของผู้ใช้งาน เพื่อสร้างเส้นทางที่เหมาะสมและมีประสิทธิภาพ ระบบจะพิจารณาปัจจัยด้านเวลา การเดินทาง และความนิยมของสถานที่ เพื่อเพิ่มประสบการณ์การท่องเที่ยวให้ดียิ่งขึ้น', 'ระบบแนะนำ, เส้นทางท่องเที่ยว, กรุงเทพมหานคร, ปัญญาประดิษฐ์, การวางแผนเส้นทาง', 'borrowed');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `borrows`
--
ALTER TABLE `borrows`
  ADD PRIMARY KEY (`borrow_id`),
  ADD UNIQUE KEY `return_id` (`return_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `thesis_id` (`thesis_id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`return_id`),
  ADD UNIQUE KEY `borrow_id` (`borrow_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `theses`
--
ALTER TABLE `theses`
  ADD PRIMARY KEY (`thesis_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrows`
--
ALTER TABLE `borrows`
  MODIFY `borrow_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `return_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrows`
--
ALTER TABLE `borrows`
  ADD CONSTRAINT `borrows_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrows_ibfk_2` FOREIGN KEY (`thesis_id`) REFERENCES `theses` (`thesis_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_borrows_returns` FOREIGN KEY (`return_id`) REFERENCES `returns` (`return_id`) ON DELETE SET NULL;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_ibfk_1` FOREIGN KEY (`borrow_id`) REFERENCES `borrows` (`borrow_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
