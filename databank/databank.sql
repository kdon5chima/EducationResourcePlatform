-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 06, 2025 at 03:21 PM
-- Server version: 8.4.3
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `databank`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_years`
--

CREATE TABLE `academic_years` (
  `id` int NOT NULL,
  `name` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `academic_years`
--

INSERT INTO `academic_years` (`id`, `name`) VALUES
(2, '2025/2026'),
(3, '2026/2027'),
(4, '2027/2028'),
(5, '2028/2029'),
(6, '2029/2030'),
(7, '2030/2031'),
(8, '2031/2032'),
(9, '2032/2033'),
(10, '2033/2034'),
(11, '2034/2035');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(3, 'CA Test Papers'),
(4, 'Electronic Note'),
(2, 'Exam Papers'),
(1, 'Lesson Plans');

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`) VALUES
(1, 'YEAR 10'),
(2, 'YEAR 11'),
(3, 'YEAR 12'),
(4, 'YEAR 7'),
(5, 'YEAR 8'),
(6, 'YEAR 9');

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `id` int NOT NULL,
  `uploaded_by_user_id` int NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `storage_path` varchar(255) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_size_bytes` int NOT NULL,
  `category` varchar(50) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `class` varchar(50) NOT NULL,
  `term` enum('Term 1','Term 2','Term 3') NOT NULL,
  `academic_year` varchar(10) NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`id`, `uploaded_by_user_id`, `file_name`, `storage_path`, `mime_type`, `file_size_bytes`, `category`, `subject`, `class`, `term`, `academic_year`, `uploaded_at`, `is_deleted`) VALUES
(1, 1, 'encome', 'file_690c71d11922b3.52203105.pdf', 'application/pdf', 443309, '2', '2', '4', 'Term 1', '1', '2025-11-06 10:00:49', 0),
(2, 1, 'enote', 'file_690c7598119242.43645146.pdf', 'application/pdf', 443309, '2', '2', '4', 'Term 1', '1', '2025-11-06 10:16:56', 0),
(3, 2, 'enote', 'file_690c76490debe6.07516480.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 17826, '2', '2', '4', 'Term 1', '1', '2025-11-06 10:19:53', 0),
(4, 1, 'tea', 'file_690c7763cebec5.62920426.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 13558, '2', '2', '4', 'Term 1', '1', '2025-11-06 10:24:35', 0),
(5, 4, 'Notes', 'file_690c84aa108eb8.61986068.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 12593, '1', '2', '4', 'Term 1', '1', '2025-11-06 11:21:14', 0),
(6, 4, 'ICT First CA', 'file_690c88a07f94f8.81344591.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 19665, '3', '2', '4', 'Term 1', '2', '2025-11-06 11:38:08', 0),
(7, 1, 'enote', 'file_690c8f8b3fe3b5.77780106.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 13278, '4', '2', '1', 'Term 1', '2', '2025-11-06 12:07:39', 0),
(8, 3, 'lesson plan', 'file_690c98358d1ce8.38771648.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 13278, '1', '5', '4', 'Term 1', '2', '2025-11-06 12:44:37', 0),
(9, 1, 'Enator', 'file_690caf57557365.88708791.pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation', 135519, '4', '5', '1', 'Term 1', '2', '2025-11-06 14:23:19', 0),
(10, 1, 'lesson plan', 'file_690cb92c4a5c42.78032646.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 13625, '1', '5', '1', 'Term 1', '2', '2025-11-06 15:05:16', 0);

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`) VALUES
(21, 'Accounting'),
(7, 'Agricultural Science'),
(11, 'Biology'),
(20, 'Business Studies'),
(3, 'Check Point - Biology'),
(31, 'Check Point - Chemistry'),
(32, 'Check Point - Physics'),
(10, 'Chemistry'),
(24, 'Civic and Security'),
(23, 'Commerce'),
(8, 'CRS'),
(19, 'Economics'),
(2, 'English'),
(29, 'Food and Nutrition'),
(6, 'French'),
(27, 'Further Mathematics'),
(14, 'Geography'),
(12, 'Government'),
(4, 'History'),
(15, 'Home Economics'),
(5, 'ICT'),
(16, 'Igbo'),
(28, 'Insurance'),
(25, 'IRS'),
(13, 'Lit in English'),
(1, 'Mathematics'),
(17, 'Music'),
(9, 'Physics'),
(30, 'Social Studies'),
(18, 'Technical Drawing'),
(26, 'Visual Art'),
(22, 'Yoruba');

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `id` int NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `name`) VALUES
(1, 'Term 1'),
(2, 'Term 2'),
(3, 'Term 3');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('Admin','Teacher') NOT NULL DEFAULT 'Teacher',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `phone_number`, `email`, `role`, `is_active`, `created_at`) VALUES
(1, 'admin', '$2y$10$9uGy/vYyujy62DkAS.otau8B6I83QPHttKKK2vJnOCSnyJiuYlULS', 'System Administrator', '07051253099', 'admin@school.edu', 'Admin', 1, '2025-11-06 07:16:51'),
(2, 'jdoe', '$2y$10$9uGy/vYyujy62DkAS.otau8B6I83QPHttKKK2vJnOCSnyJiuYlULS', 'Jane Doe', '08055443322', 'jane.doe@school.edu', 'Teacher', 0, '2025-11-06 07:16:51'),
(3, 'horse', '$2y$10$ecR/wzeKA.u3IDFgH5SlnOhGxIgWp15eERKbucFQdHDqbJR0gZxfe', 'Lion Horse', '09865544', 'horselion@gmail.com', 'Teacher', 0, '2025-11-06 08:15:06'),
(4, 'tree', '$2y$10$hgUd2evv8Sb7yf5ZlcGhhOqoBVvYsdNAwXE2FKyJJJILlVQ3oweeS', 'Bush Forest Tree', '0806754345', 'bushforesttree@gmail.com', 'Teacher', 0, '2025-11-06 11:19:23'),
(5, 'cat', '$2y$10$xzxXYMF9skmPVtbar7GUzOFrJY48S7Oyb.eLgwlHOQAlG.SfB75Fe', 'games cat', '0908778879', 'catgames@gmail.com', 'Teacher', 1, '2025-11-06 12:06:03'),
(6, 'ade', '$2y$10$eTK/nVlnXfVHzycbJfFp9uEIF7zvh8BpYMTm2iGgdOdERPwKYU4n.', 'YEMI ADE', '08077667766', 'yemiade@yahoo.com', 'Teacher', 1, '2025-11-06 13:04:20');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_years`
--
ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `storage_path` (`storage_path`),
  ADD KEY `uploaded_by_user_id` (`uploaded_by_user_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_years`
--
ALTER TABLE `academic_years`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `files`
--
ALTER TABLE `files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `files`
--
ALTER TABLE `files`
  ADD CONSTRAINT `files_ibfk_1` FOREIGN KEY (`uploaded_by_user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
