-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 07:57 PM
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
-- Database: `api_auth_php`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `token`, `created_at`) VALUES
(1, 'rehman', '$2y$10$2IhyQpXlgkAx/8tygTLZHeWVdTS7HzFTegU6HoXVRsq7Vmb8Q8V3K', 'c8fa0de241154f51b04739a354858e4ed074e9ec99bcf453f201fb77ec6eee76', '2025-11-30 18:29:01'),
(2, 'ali', '$2y$10$tNx5W60QDUu.s1i68P0UtuU0ZkPiN0E9gJdy3UpsLlmmC9JAxkWNa', '8b2a5952a71f89df7c3ac4ae544cbbd48c57884b22adde12213f48e5cc6c028e', '2025-11-30 18:30:10'),
(4, 'rehman1', '$2y$10$YW9gOQOU23rtjmICKzwMmukgy1f72gJeKvdJjFf9CNMLLipinwS/y', NULL, '2025-11-30 18:42:19'),
(6, '@Rehman', '$2y$10$Mgpb8kgpqaGLzRj8z9BSGe45cj6/IBt/JTLgMlt24FnGQAMpVMaMa', NULL, '2025-11-30 18:42:25'),
(15, 'Abdul_rehman', '$2y$10$cXwOdtfDu.mgCE.jYfMXZuqSRb5pGJ6fd7kFeTaFC/tCHaehjuPQm', NULL, '2025-11-30 18:43:11'),
(18, 'rehman26', '$2y$10$RhkKavOu6kjOV4IxAXTBWu3pwhlFCN/azP8E.YS9qoILSHM7IGgU6', NULL, '2025-11-30 18:45:54'),
(20, 'ali26', '$2y$10$T1LOOt377Zt3iulwrFAApO2j8EeQzvkEG032dwW/xQrUT8XGTaK9C', NULL, '2025-11-30 18:49:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
