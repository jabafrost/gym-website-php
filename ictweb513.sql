-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2025 at 02:33 PM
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
-- Database: `ictweb513`
--

-- --------------------------------------------------------

--
-- Table structure for table `class`
--

CREATE TABLE `class` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `description` varchar(300) NOT NULL,
  `day` varchar(12) NOT NULL,
  `time` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `class`
--

INSERT INTO `class` (`id`, `name`, `description`, `day`, `time`) VALUES
(1, 'Yoga Flow (Morning)', 'A calming class focused on flexibility, balance, and breathwork. Great for stress relief.', 'Monday', '7:00 AM'),
(2, 'HIIT Burn', 'High-intensity interval training that torches fat and builds endurance.', 'Tuesday', '6:00 PM'),
(3, 'Spin Class', 'Indoor cycling session with upbeat music and interval challenges.', 'Wednesday', '5:30 PM'),
(4, 'Yoga Flow (Evening)', 'A calming class focused on flexibility, balance, and breathwork. Great for stress relief.', 'Monday', '6:00 PM'),
(5, 'Pilates Core', 'Strengthens core muscles, improves posture, and tones the body.', 'Thursday', '9:00 AM'),
(6, 'Zumba Dance', 'A fun, high-energy cardio workout with Latin-inspired dance moves.	', 'Friday', '6:00 PM');

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`id`, `name`, `password`) VALUES
(1, 'jose', '$2y$10$ZxhYDXtzagOiXHgdgK/gGuRWkX903wN8LPnAVDvzHeQsfcCp0nB4q'),
(2, 'melanie', '$2y$10$VgDP00KWbv.zDX0W59j41Onoz1kRvz6qa9ip5D2WFxJjvN6vnVrnO'),
(3, 'begonia', '$2y$10$0Pjg3IPqA5h8stTu785.lev9nLfia8zdC3NVKvVzVXVq5rdAU/b56'),
(13, 'testclient', '$2y$10$CYdMUhnG9ytjXZW0eD3HpOx/qb.JaUHZCom3iMQ80AKkYBc3nAqoa');

-- --------------------------------------------------------

--
-- Table structure for table `clienttoclass`
--

CREATE TABLE `clienttoclass` (
  `id` int(11) NOT NULL,
  `classid` int(11) NOT NULL,
  `clientid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clienttoclass`
--

INSERT INTO `clienttoclass` (`id`, `classid`, `clientid`) VALUES
(3, 3, 3),
(30, 2, 3),
(31, 3, 2),
(32, 4, 2),
(33, 5, 3),
(34, 6, 2),
(41, 2, 13),
(43, 3, 3),
(44, 5, 13),
(46, 2, 1);

-- --------------------------------------------------------

--
-- Table structure for table `exercises`
--

CREATE TABLE `exercises` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `equipment` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exercises`
--

INSERT INTO `exercises` (`id`, `name`, `equipment`) VALUES
(1, 'Dumbbell bench press', 'Bench, dumbbells'),
(2, 'Lat pulldown', 'Adjustable cable machine, lat pulldown bar'),
(3, 'Overhead dumbbell press', 'Dumbbells'),
(4, 'Leg press', 'Leg press'),
(5, 'Lying leg curl', 'Lying leg curl'),
(6, 'Rope press down', 'Adjustable cable machine, rope attachment'),
(7, 'Barbell biceps curl', 'Barbell'),
(8, 'Standing calf raise', 'Box'),
(9, 'Crunch', 'No equipment');

-- --------------------------------------------------------

--
-- Table structure for table `exercisetoworkout`
--

CREATE TABLE `exercisetoworkout` (
  `id` int(11) NOT NULL,
  `workoutid` int(11) NOT NULL,
  `exerciseid` int(11) NOT NULL,
  `sets` int(11) NOT NULL,
  `reps` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exercisetoworkout`
--

INSERT INTO `exercisetoworkout` (`id`, `workoutid`, `exerciseid`, `sets`, `reps`) VALUES
(7, 1, 4, 3, '8,10,12'),
(19, 16, 1, 3, '8,10,12'),
(20, 16, 2, 3, '8,10,12'),
(21, 16, 3, 3, '8,10,12'),
(22, 16, 4, 3, '8,10,12'),
(23, 16, 5, 3, '8,10,12'),
(24, 16, 6, 3, '8,10,12'),
(25, 16, 7, 3, '8,10,12'),
(27, 16, 9, 1, '15'),
(28, 16, 8, 3, '8,10,12');

-- --------------------------------------------------------

--
-- Table structure for table `programtoclient`
--

CREATE TABLE `programtoclient` (
  `id` int(11) NOT NULL,
  `clientid` int(11) NOT NULL,
  `workoutid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `position` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `password`, `position`) VALUES
(1, 'john', '$2y$10$qcZl7TMulYMJVnAR59Rvceze3uJzktsAWwtphTbHF2fX2UK8MhT4K', 'staff'),
(2, 'goreng', '$2y$10$Iywi9A0DEuIy4jQEWfQaBO0jWjN11AqT0G.wC5xFZUWsiliMNOx1C', 'staff'),
(3, 'admin', '$2y$10$yNEs6rVdke0IhxnwP/tieu1CCFD0jXtOEVuKB/KJx9kD2vUFnvGiS', 'admin'),
(4, 'matt', '$2y$10$hgRafxgvYKMcnBTvQp9P/.EpbhyrDJSEJbWpNod3iEixNnSpH5QS.', 'staff'),
(11, 'teststaff', '$2y$10$kKyzUS5o3Na6N31xBZNZIekjYIzkT.q/Fn9dabTGoBXmx3ICKhrfi', 'staff');

-- --------------------------------------------------------

--
-- Table structure for table `trainertoclass`
--

CREATE TABLE `trainertoclass` (
  `id` int(11) NOT NULL,
  `classid` int(11) NOT NULL,
  `staffid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainertoclass`
--

INSERT INTO `trainertoclass` (`id`, `classid`, `staffid`) VALUES
(3, 3, 2),
(9, 6, 4),
(10, 4, 2),
(20, 6, 11),
(21, 5, 11),
(22, 2, 11);

-- --------------------------------------------------------

--
-- Table structure for table `workout`
--

CREATE TABLE `workout` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `description` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workout`
--

INSERT INTO `workout` (`id`, `name`, `description`) VALUES
(1, 'Push-Pull-Legs', 'A \"Push, Pull, Legs\" (PPL) workout is a training split that divides your workouts into three categories: Push (chest, shoulders, triceps), Pull (back, biceps), and Legs (quads, hamstrings, calves).'),
(16, 'Full Body', 'Training routine where you exercise all major muscle groups in one session.');

-- --------------------------------------------------------

--
-- Table structure for table `workouttoclient`
--

CREATE TABLE `workouttoclient` (
  `id` int(11) NOT NULL,
  `workoutid` int(11) NOT NULL,
  `clientid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workouttoclient`
--

INSERT INTO `workouttoclient` (`id`, `workoutid`, `clientid`) VALUES
(19, 16, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `class`
--
ALTER TABLE `class`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `clienttoclass`
--
ALTER TABLE `clienttoclass`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercises`
--
ALTER TABLE `exercises`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exercisetoworkout`
--
ALTER TABLE `exercisetoworkout`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programtoclient`
--
ALTER TABLE `programtoclient`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainertoclass`
--
ALTER TABLE `trainertoclass`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workout`
--
ALTER TABLE `workout`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workouttoclient`
--
ALTER TABLE `workouttoclient`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `class`
--
ALTER TABLE `class`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `clienttoclass`
--
ALTER TABLE `clienttoclass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `exercises`
--
ALTER TABLE `exercises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `exercisetoworkout`
--
ALTER TABLE `exercisetoworkout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `programtoclient`
--
ALTER TABLE `programtoclient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `trainertoclass`
--
ALTER TABLE `trainertoclass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `workout`
--
ALTER TABLE `workout`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `workouttoclient`
--
ALTER TABLE `workouttoclient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
