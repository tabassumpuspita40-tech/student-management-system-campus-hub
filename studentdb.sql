-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2026 at 05:38 PM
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
-- Database: `studentdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `admin_id`, `name`) VALUES
(1, 'admin104', 'Maisha Jannat');

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

CREATE TABLE `notices` (
  `id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `notice` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notices`
--

INSERT INTO `notices` (`id`, `title`, `notice`, `created_at`) VALUES
(1, 'Final Exam', 'Final Exam will start from 28 December.', '2026-12-22 09:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `stubl`
--

CREATE TABLE `stubl` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pos` varchar(50) NOT NULL,
  `student_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stubl`
--

INSERT INTO `stubl` (`id`, `firstname`, `lastname`, `email`, `pos`, `student_id`) VALUES
(1, 'Nusrat', 'Jahan', 'nusrat@gmail.com', 'CSE', '251-115-101'),
(2, 'Ritu', 'Chakrabarty', 'ritu@gmail.com', 'EEE', '251-114-137'),
(3, 'Tabasum', 'Puspita', 'tabasum@gmail.com', 'English', '251-113-121'),
(4, 'Maisha', 'Jannat', 'maisha@gmail.com', 'CSE', '251-115-104'),
(5, 'Sadia', 'Islam', 'sadia@gmail.com', 'EEE', '251-114-105'),
(6, 'Tanvir', 'Hasan', 'tanvir@gmail.com', 'CSE', '251-115-106'),
(7, 'Faria', 'Akter', 'faria@gmail.com', 'English', '251-113-107'),
(8, 'Rakib', 'Hossain', 'rakib@gmail.com', 'EEE', '251-114-108'),
(9, 'Jannatul', 'Ferdous', 'jannatul@gmail.com', 'CSE', '251-115-109'),
(10, 'Samiha', 'Rahman', 'samiha@gmail.com', 'CSE', '251-115-110'),
(11, 'Nafis', 'Ahmed', 'nafis@gmail.com', 'EEE', '251-114-111'),
(12, 'Maliha', 'Sultana', 'maliha@gmail.com', 'English', '251-113-112'),
(13, 'Sabbir', 'Hossain', 'sabbir@gmail.com', 'CSE', '251-115-113'),
(14, 'Afsana', 'Mim', 'afsana@gmail.com', 'EEE', '251-114-114'),
(15, 'Arif', 'Mahmud', 'arif@gmail.com', 'CSE', '251-115-115'),
(16, 'Sumaiya', 'Akter', 'sumaiya@gmail.com', 'English', '251-113-116'),
(17, 'Mehedi', 'Hasan', 'mehedi@gmail.com', 'EEE', '251-114-117'),
(18, 'Farzana', 'Yasmin', 'farzana@gmail.com', 'CSE', '251-115-118'),
(19, 'Shakib', 'Rahman', 'shakib@gmail.com', 'English', '251-113-119'),
(20, 'Adnan', 'Kabir', 'adnan@gmail.com', 'CSE', '251-115-120');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `semester` varchar(20) DEFAULT NULL,
  `cgpa` decimal(3,2) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `guardian_phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `student_id`, `department`, `semester`, `cgpa`, `phone`, `email`, `blood_group`, `guardian_name`, `guardian_phone`, `address`, `photo`) VALUES
(1, 'Nusrat Jahan', '251-115-101', 'cse', 'spring-26', 3.50, '01744793541', 'nusrat@gmail.com', 'O+', 'Md. Abdul Mannan', '01788888888', 'Tilagor, Sylhet', NULL),
(2, 'Ritu Chakrabarty', '251-115-137', 'cse', 'spring-26', 3.80, '01711111111', 'ritu@gmail.com', 'O+', 'Shapon Chakrabarty', '01999999999', 'Subidbazar, Sylhet', NULL),
(3, 'Tabassum Puspita', '251-113-121', 'cse', 'spring-26', 3.50, '01744793541', 'tabassum@gmail.com', 'O+', 'Md. Rafiqul Islam', '01844444444', 'Uposhor, Sylhet', NULL),
(4, 'Maisha Jannat', '251-115-104', 'cse', 'spring-26', 3.70, '01755555555', 'maisha@gmail.com', 'O+', 'Md. Jahangir Alam', '01733333333', 'Shibgonj, Sylhet', NULL),
(5, 'Sadia Islam', '251-114-105', 'eee', 'spring-26', 3.90, '01766666666', 'sadia@gmail.com', 'O+', 'Md. Nazrul Islam', '01744444444', 'Zindabazar, Sylhet', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `teacher_id` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `room_no` varchar(20) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `teacher_id`, `name`, `email`, `phone`, `department`, `designation`, `room_no`, `gender`, `photo`) VALUES
(1, '10', 'Naeem Ahmed', 'naeem.ahmed@gmail.com', '01712345678', 'CSE', 'Lecturer', '204', 'Male', NULL),
(2, '11', 'Shrabanti Chowdhury', 'shrabanti.chowdhury@gmail.com', '01798765432', 'CSE', 'Lecturer', '205', 'Female', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_id` (`admin_id`);

--
-- Indexes for table `notices`
--
ALTER TABLE `notices`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stubl`
--
ALTER TABLE `stubl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notices`
--
ALTER TABLE `notices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stubl`
--
ALTER TABLE `stubl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
