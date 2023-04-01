-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 31, 2023 at 03:38 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `onlinetest`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_addcourse`
--

CREATE TABLE `tbl_addcourse` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(50) NOT NULL,
  `course_time_create` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `course_code` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_addcourse`
--

INSERT INTO `tbl_addcourse` (`course_id`, `course_name`, `course_time_create`, `course_code`) VALUES
(32, 'Math', '2023-03-25 06:56:14', 1212);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_addexam`
--

CREATE TABLE `tbl_addexam` (
  `exam_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `time_limit` varchar(30) NOT NULL,
  `question_limit` int(30) NOT NULL,
  `exam_title` varchar(100) NOT NULL,
  `exam_description` varchar(200) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_addexam`
--

INSERT INTO `tbl_addexam` (`exam_id`, `course_id`, `time_limit`, `question_limit`, `exam_title`, `exam_description`, `teacher_id`) VALUES
(21, 10, '5', 2, 'chapter3', 'chapter3', 3),
(34, 7, '5', 3, 'java', 'java', 26),
(35, 7, '5', 3, 'java', 'java', 26),
(37, 32, '5', 2, 'chapter1', 'chapter1', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_examiner`
--

CREATE TABLE `tbl_examiner` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `join_date` date NOT NULL DEFAULT current_timestamp(),
  `exam_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_examiner`
--

INSERT INTO `tbl_examiner` (`id`, `student_id`, `join_date`, `exam_id`, `course_id`) VALUES
(1, 9, '2023-03-30', 0, 0),
(2, 9, '2023-03-30', 0, 0),
(3, 9, '2023-03-31', 0, 0),
(4, 9, '2023-03-31', 0, 0),
(5, 9, '2023-03-31', 0, 0),
(6, 9, '2023-03-31', 0, 0),
(7, 9, '2023-03-31', 0, 0),
(8, 9, '2023-03-31', 0, 0),
(9, 9, '2023-03-31', 0, 0),
(10, 9, '2023-03-31', 0, 0),
(11, 9, '2023-03-31', 0, 0),
(12, 9, '2023-03-31', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_multiple`
--

CREATE TABLE `tbl_multiple` (
  `exam_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `option_1` varchar(50) NOT NULL,
  `option_2` varchar(50) NOT NULL,
  `option_3` varchar(50) NOT NULL,
  `option_4` varchar(50) NOT NULL,
  `correct_answer` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_question`
--

CREATE TABLE `tbl_question` (
  `question_id` int(11) NOT NULL,
  `exam_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `question_text` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_question`
--

INSERT INTO `tbl_question` (`question_id`, `exam_id`, `teacher_id`, `question_text`) VALUES
(13, 21, 3, 'what is noun?'),
(14, 21, 3, 'what is verb?'),
(15, 21, 3, 'what is c++?'),
(16, 21, 3, 'what is c#?'),
(17, 21, 3, 'what is c++?'),
(18, 21, 3, 'what is c#?'),
(19, 21, 3, 'what is c++?'),
(20, 21, 3, 'what is c#?'),
(21, 21, 3, 'what is c++?'),
(22, 21, 3, 'what is c#?'),
(23, 21, 3, 'what is c++?'),
(24, 21, 3, 'what is c#?'),
(25, 21, 3, 'what is c++?'),
(26, 21, 3, 'what is c#?'),
(27, 21, 3, 'what is c++?'),
(28, 21, 3, 'what is c#?'),
(29, 21, 3, ''),
(30, 21, 3, ''),
(31, 21, 3, ''),
(32, 21, 3, ''),
(33, 21, 3, ''),
(34, 21, 3, ''),
(35, 21, 3, ''),
(36, 21, 3, '');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_register`
--

CREATE TABLE `tbl_register` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `pwd` varchar(50) NOT NULL,
  `con_pwd` varchar(50) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_register`
--

INSERT INTO `tbl_register` (`id`, `name`, `email`, `pwd`, `con_pwd`, `type`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin', 'admin', 'Admin'),
(3, 'bong pov', 'pov@gmail.com', 'pov', 'pov', 'Teacher'),
(4, 'bong ty', 'ty@gmail.com', 'ty', 'ty', 'Student'),
(5, 'Prak Sreypov', 'slee@gmail.com', '123', '123', 'Student'),
(8, 'bong da', 'daty@gmail.com', 'daty', 'daty', 'Teacher'),
(9, 'pupu', 'pu@gmail.com', 'pu', 'pu', 'Student'),
(10, 'toto', 'to@gmail.com', 'to', 'to', 'Student'),
(11, 'moto', 'mo@gmail.com', 'mo', 'mo', 'Student'),
(12, 'gigi', 'gi@gmail.com', 'gi', 'gi', 'Teacher'),
(13, 'cocoi', 'co@gmail.com', 'co', 'co', 'Teacher'),
(14, 'zozo', 'zo@gmail.com', 'zo', 'zo', 'Teacher'),
(15, 'roro', 'ro@gmail.com', 'ro', 'ro', 'Student'),
(16, 'roro', 'ro@gmail.com', 'ro', 'ro', 'Student'),
(17, 'jiji', 'ji@gmail.com', 'ji', 'ji', 'Student'),
(18, 'bobo', 'bo@gmail.com', 'bo', 'bo', 'Student'),
(19, 'bobo', 'bo@gmail.com', 'bo', 'bo', 'Student'),
(20, 'bobo', 'bo@gmail.com', 'bo', 'bo', 'Student'),
(21, 'bobo', 'bo@gmail.com', 'bo', 'bo', 'Student'),
(22, 'bobo', 'bo@gmail.com', 'bo', 'bo', 'Student'),
(23, 'hihi', 'hi@gmail.com', 'hi', 'hi', 'Student'),
(24, 'slee', 'lee@gmail.com', 'lee', 'lee', 'Student'),
(25, 'tete', 'te@gmail.com', 'te', 'te', 'Teacher'),
(26, 'kaka', 'ka@gmail.com', 'ka', 'ka', 'Teacher');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_addcourse`
--
ALTER TABLE `tbl_addcourse`
  ADD PRIMARY KEY (`course_id`),
  ADD UNIQUE KEY `course_code` (`course_code`) USING BTREE;

--
-- Indexes for table `tbl_addexam`
--
ALTER TABLE `tbl_addexam`
  ADD PRIMARY KEY (`exam_id`);

--
-- Indexes for table `tbl_examiner`
--
ALTER TABLE `tbl_examiner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_multiple`
--
ALTER TABLE `tbl_multiple`
  ADD PRIMARY KEY (`question_id`);

--
-- Indexes for table `tbl_question`
--
ALTER TABLE `tbl_question`
  ADD PRIMARY KEY (`question_id`);

--
-- Indexes for table `tbl_register`
--
ALTER TABLE `tbl_register`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_addcourse`
--
ALTER TABLE `tbl_addcourse`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `tbl_addexam`
--
ALTER TABLE `tbl_addexam`
  MODIFY `exam_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `tbl_examiner`
--
ALTER TABLE `tbl_examiner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_multiple`
--
ALTER TABLE `tbl_multiple`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_question`
--
ALTER TABLE `tbl_question`
  MODIFY `question_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tbl_register`
--
ALTER TABLE `tbl_register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
