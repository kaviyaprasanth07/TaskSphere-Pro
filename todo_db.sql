-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 07, 2026 at 09:02 AM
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
-- Database: `todo_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `login_time`) VALUES
(1, 3, '2026-06-05 05:00:40'),
(2, 10, '2026-06-05 05:01:05'),
(3, 1, '2026-06-05 05:13:48'),
(4, 11, '2026-06-05 06:22:35'),
(5, 3, '2026-06-05 06:39:55'),
(6, 12, '2026-06-05 06:46:10'),
(7, 13, '2026-06-05 06:57:49'),
(8, 3, '2026-06-05 07:09:20'),
(9, 14, '2026-06-05 07:09:39'),
(10, 3, '2026-06-05 07:11:22'),
(11, 3, '2026-06-05 07:25:25'),
(12, 3, '2026-06-05 07:26:17'),
(13, 3, '2026-06-05 07:28:59'),
(14, 1, '2026-06-05 07:35:40'),
(15, 8, '2026-06-05 14:15:41'),
(16, 3, '2026-06-05 14:29:26'),
(17, 3, '2026-06-05 14:37:14'),
(18, 3, '2026-06-05 15:16:27'),
(19, 3, '2026-06-05 15:25:46'),
(20, 8, '2026-06-05 16:11:21'),
(21, 1, '2026-06-05 16:22:32'),
(22, 3, '2026-06-05 16:58:43'),
(23, 15, '2026-06-05 17:00:04'),
(24, 1, '2026-06-05 17:06:43'),
(25, 3, '2026-06-05 17:07:27'),
(26, 8, '2026-06-06 01:40:12'),
(27, 3, '2026-06-06 04:34:35'),
(28, 3, '2026-06-06 06:17:46'),
(29, 8, '2026-06-06 06:19:02'),
(30, 1, '2026-06-06 06:19:52'),
(31, 16, '2026-06-06 06:36:58'),
(32, 16, '2026-06-06 07:19:27'),
(33, 16, '2026-06-06 07:20:00'),
(34, 13, '2026-06-06 07:48:46'),
(35, 17, '2026-06-06 07:53:51'),
(36, 3, '2026-06-06 07:55:06'),
(37, 8, '2026-06-06 07:58:28'),
(38, 3, '2026-06-06 08:00:35'),
(39, 3, '2026-06-06 10:48:19'),
(40, 3, '2026-06-06 11:32:01'),
(41, 3, '2026-06-06 11:39:39'),
(42, 3, '2026-06-06 12:32:09'),
(43, 3, '2026-06-06 12:33:48'),
(44, 3, '2026-06-06 13:12:17'),
(45, 3, '2026-06-06 13:25:47'),
(46, 3, '2026-06-06 13:47:49'),
(47, 3, '2026-06-06 13:49:08'),
(48, 3, '2026-06-07 05:59:02'),
(49, 3, '2026-06-07 06:04:05'),
(50, 3, '2026-06-07 06:12:18'),
(51, 3, '2026-06-07 06:20:25'),
(52, 8, '2026-06-07 06:48:31'),
(53, 8, '2026-06-07 06:56:57'),
(54, 8, '2026-06-07 06:57:53');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `is_read` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(1, 3, '🆕 New Task Added: Homework ', 1, '2026-06-04 13:41:11'),
(2, 3, '🆕 New Task Added: Homework ', 1, '2026-06-04 13:41:23'),
(3, 3, '🎯 Task Completed: Homework ', 1, '2026-06-04 14:49:42'),
(4, 3, '🎯 Task Completed: To complete the homework', 1, '2026-06-04 14:50:01'),
(5, 3, '🎯 Task Completed: To complete the homework', 1, '2026-06-04 14:50:02'),
(6, 3, '🎯 Task Completed: djfghid', 1, '2026-06-04 14:51:05'),
(7, 3, 'New task added: hgfwyg', 1, '2026-06-04 15:58:46'),
(8, 3, '🎯 Task Completed: hgfwyg', 1, '2026-06-04 16:16:15'),
(9, 3, 'New task added: jhefghdbv', 1, '2026-06-04 16:23:13'),
(10, 3, 'New task added: english homework', 1, '2026-06-04 16:46:30'),
(11, 3, '🎯 Task Completed: english homework', 1, '2026-06-04 16:54:08'),
(12, 7, 'New task added: hdbhc', 1, '2026-06-04 17:18:48'),
(13, 7, '🎯 Task Completed: hdbhc', 1, '2026-06-04 17:18:52'),
(14, 9, 'New task added: homework', 1, '2026-06-05 04:33:53'),
(15, 9, '🎯 Task Completed: homework', 1, '2026-06-05 04:34:25'),
(16, 12, 'New task added: rgerg', 0, '2026-06-05 06:54:16'),
(17, 12, '🎯 Task Completed: rgerg', 0, '2026-06-05 06:54:31'),
(18, 13, 'New task added: hdgcdh', 1, '2026-06-05 06:58:16'),
(19, 13, '🎯 Task Completed: hdgcdh', 1, '2026-06-05 06:58:44'),
(20, 13, 'New task added: dfg', 1, '2026-06-05 07:00:35'),
(21, 13, '🎯 Task Completed: dfg', 1, '2026-06-05 07:00:39'),
(22, 8, 'New task added: iuefhjsdbf', 1, '2026-06-05 14:29:00'),
(23, 3, 'New task added: iudsfhcj', 1, '2026-06-05 14:41:58'),
(24, 3, 'New task added: wdgjhdg', 1, '2026-06-05 14:51:55'),
(25, 3, 'New task added: hfg', 1, '2026-06-05 15:03:11'),
(26, 3, '🎯 Task Completed: hfg', 1, '2026-06-05 15:16:38'),
(27, 3, 'New task added: jagshg', 1, '2026-06-05 15:25:01'),
(28, 3, 'New task added: qw', 1, '2026-06-05 15:26:04'),
(29, 3, '🎯 Task Completed: wdgjhdg', 1, '2026-06-05 16:58:59'),
(30, 8, 'New task added: excercise', 1, '2026-06-06 01:41:02'),
(31, 8, '🎯 Task Completed: excercise', 1, '2026-06-06 01:41:07'),
(32, 3, 'New task added: jsdghfcb', 1, '2026-06-06 04:49:01'),
(33, 3, 'New task added: jdhxdb', 1, '2026-06-06 04:58:10'),
(34, 3, '🎯 Task Completed: jdhxdb', 1, '2026-06-06 04:58:42'),
(35, 3, 'New task added: jrgb', 1, '2026-06-06 05:20:47'),
(36, 3, 'New task added: djfbvh', 1, '2026-06-06 05:28:22'),
(37, 3, 'New task added: hg', 1, '2026-06-06 05:29:05'),
(38, 3, 'New task added: bv', 1, '2026-06-06 05:29:37'),
(39, 3, 'New task added: nji', 1, '2026-06-06 05:31:57'),
(40, 3, 'New task added: sdcwerwdf', 1, '2026-06-06 05:42:25'),
(41, 3, 'New task added: rtyuioop', 1, '2026-06-06 05:55:21'),
(42, 3, 'New task added: mkop', 1, '2026-06-06 05:58:58'),
(43, 3, '🎯 Task Completed: mkop', 1, '2026-06-06 05:59:06'),
(44, 3, 'New task added: thy', 1, '2026-06-06 06:10:30'),
(45, 3, 'New task added: bhu', 1, '2026-06-06 06:11:01'),
(46, 3, '🎯 Task Completed: bhu', 1, '2026-06-06 06:11:15'),
(47, 3, '🎯 Task Completed: thy', 1, '2026-06-06 06:11:17'),
(48, 3, 'New task added: njiy', 1, '2026-06-06 06:12:08'),
(49, 16, 'New task added: djvh', 1, '2026-06-06 06:38:14'),
(50, 16, '🎯 Task Completed: djvh', 1, '2026-06-06 07:16:05'),
(51, 16, '🎯 Task Completed: emf ', 1, '2026-06-06 07:17:20'),
(52, 16, '🎯 Task Completed: njum', 1, '2026-06-06 07:25:31'),
(53, 13, '🎯 Task Completed: dfg', 1, '2026-06-06 07:49:01'),
(54, 3, '🎯 Task Completed: njiy', 1, '2026-06-06 07:55:55'),
(55, 3, '🎯 Task Completed: djfbvh', 1, '2026-06-06 08:17:23'),
(56, 3, '🎯 Task Completed: dcvhb', 1, '2026-06-06 08:17:29'),
(57, 3, '🎯 Task Completed: uwedcyjxc', 1, '2026-06-06 10:55:17'),
(58, 3, '🎯 Task Completed: udgc', 1, '2026-06-06 11:02:23'),
(59, 3, '🎯 Task Completed: iuchisclsdgjv', 1, '2026-06-06 11:33:04'),
(60, 3, '📝 New task added: hvghfj', 1, '2026-06-06 11:38:55'),
(61, 3, '📝 New task added: iehcdcg', 1, '2026-06-06 11:40:01'),
(62, 3, '📝 New task added: mnsdbiw', 1, '2026-06-06 11:43:29'),
(63, 3, '🎯 Task Completed: mnsdbiw', 1, '2026-06-06 11:43:43'),
(64, 3, '🎯 Task Completed: iehcdcg', 1, '2026-06-06 11:43:46'),
(65, 3, '📝 New task added: kduhieydfu', 1, '2026-06-06 13:48:07'),
(66, 3, '📝 New task added: jdchaodchXbc', 1, '2026-06-07 05:59:34'),
(67, 8, '🎯 Task Completed: Homework', 1, '2026-06-07 06:52:28'),
(68, 8, 'New task added: nasicdu', 1, '2026-06-07 06:55:56'),
(69, 8, 'New task added: Homework', 1, '2026-06-07 06:59:26');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `priority` enum('Low','Medium','High') DEFAULT NULL,
  `status` enum('Pending','Completed') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deadline` date DEFAULT NULL,
  `reminder_sent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `user_id`, `title`, `description`, `priority`, `status`, `created_at`, `deadline`, `reminder_sent`) VALUES
(1, 1, 'Complete PHP Project Report', 'Finish writing the TaskSphere Pro project report with screenshots, database explanation, and code explanation. Submit before deadline.', 'High', 'Pending', '2026-06-04 12:21:12', NULL, 0),
(2, 1, 'Build Login System', 'Create user registration and login system using PHP and MySQL with session management.', 'High', 'Pending', '2026-06-04 12:21:45', NULL, 0),
(4, 1, 'Design Homepage UI', 'Create a responsive homepage using HTML and CSS with navigation bar and dashboard layout.', 'Low', 'Pending', '2026-06-04 12:41:37', NULL, 0),
(12, 7, 'hdbhc', 'sdjdj', 'Medium', 'Completed', '2026-06-04 17:18:48', '2026-06-27', 0),
(13, 9, 'homework', 'jdfhgiedcbjudf', 'Low', 'Completed', '2026-06-05 04:33:53', '2026-06-27', 0),
(14, 12, 'rgerg', 'rgdf', 'High', 'Completed', '2026-06-05 06:54:16', '2026-07-04', 0),
(15, 13, 'hdgcdh', 'wkedhjwend', 'Low', 'Completed', '2026-06-05 06:58:16', '2026-06-27', 0),
(16, 13, 'dfg', 'sfvsdg', 'High', 'Completed', '2026-06-05 07:00:35', '2026-06-27', 0),
(17, 8, 'iuefhjsdbf', 'aksdjhasjcn', 'Medium', 'Pending', '2026-06-05 14:29:00', '2026-06-27', 0),
(23, 8, 'excercise', 'to exercise means that it is god for oy helth', 'Medium', 'Completed', '2026-06-06 01:41:02', '2026-07-11', 0),
(37, 16, 'djvh', 'dnbvd', 'High', 'Completed', '2026-06-06 06:38:14', '2026-06-04', 0),
(38, 16, 'emf ', 'dkjfv', 'High', 'Pending', '2026-06-06 07:16:28', '2026-06-06', 1),
(39, 16, 'emf ', 'dkjfv', 'High', 'Completed', '2026-06-06 07:17:08', '2026-06-06', 0),
(40, 16, 'ebf', 'd', 'High', 'Pending', '2026-06-06 07:19:51', '2026-06-07', 1),
(41, 16, 'njum', 'njum', 'Low', 'Completed', '2026-06-06 07:22:40', '2026-06-20', 0),
(42, 16, 'ef', 'er', 'Low', 'Pending', '2026-06-06 07:42:55', '2026-06-13', 0),
(43, 16, 'ef', 'er', 'Low', 'Pending', '2026-06-06 07:45:09', '2026-06-13', 0),
(44, 13, 'bhui', 'bhu', 'Medium', 'Pending', '2026-06-06 07:49:44', '2026-06-19', 0),
(45, 17, 'djfh', 'djfch', 'Medium', 'Pending', '2026-06-06 07:54:19', '2026-06-20', 0),
(46, 8, 'bhudmrj', 'dnfbvh', 'Medium', 'Pending', '2026-06-06 07:59:47', '2026-06-13', 0),
(47, 8, 'fb', 'fgb', 'Low', 'Pending', '2026-06-06 08:00:07', '2026-06-19', 0),
(66, 3, 'mnsdbiw', 'hcgiwoegc', 'Medium', 'Completed', '2026-06-06 11:43:29', '2026-06-20', 0),
(67, 3, 'kduhieydfu', 'djhqwoidl', 'Low', 'Pending', '2026-06-06 13:48:07', '2026-06-27', 0),
(68, 3, 'jdchaodchXbc', 'nxcboasidu', 'Low', 'Pending', '2026-06-07 05:59:34', '2026-06-13', 0),
(69, 3, 'kusyx', 'kwufhiweu', 'Medium', 'Pending', '2026-06-07 06:47:06', '2026-06-07', 0),
(70, 8, 'Homework', 'Without doing english homwork sir will punish in the 7th hour..!!', 'High', 'Completed', '2026-06-07 06:49:33', '2026-06-07', 0),
(71, 8, 'nasicdu', 'dfhow8f', 'Medium', 'Pending', '2026-06-07 06:55:56', '2026-06-09', 0),
(72, 8, 'Homework', 'If I did not complete my English  task means sir will punish ', 'High', 'Pending', '2026-06-07 06:59:26', '2026-06-11', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user',
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `otp_code` varchar(10) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `mobile_number` varchar(20) DEFAULT NULL,
  `about_me` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `mobilenumber` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `image` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `reset_token`, `token_expiry`, `otp_code`, `otp_expiry`, `phone`, `username`, `bio`, `mobile_number`, `about_me`, `profile_image`, `mobilenumber`, `location`, `about`, `image`) VALUES
(1, 'Kaviya', 'kaviya@gmail.com', '$2y$10$WtMRPkoFJPsik7joqA3Cue9Rmz/Nu5ht8lGK0umNNLJpiHWX8FcTy', 'admin', '640ae8a16d0a1b6bf9498c67c3c9773f', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(3, 'Kumar', 'kumar@gmail.com', '$2y$10$CSyc5ag9nc0FtdgaKpH/.exOSk5e7P0hm8XZixDu181aHEhVkQUdy', 'user', '16bea38dfae4ce72d9baa19fa1d8ded5', '2026-06-05 06:55:14', '314877', '2026-06-05 09:30:24', '', NULL, NULL, NULL, NULL, NULL, NULL, 'palani', '', '1780675265_Screenshot (38).png'),
(4, 'shree', 'shree@gmail.com', '$2y$10$VR9RKfU9MnUgWEDsDWCwo.Wb1dGB7LpNL9DYQfE7.KZNRPsHWi3Hi', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(5, 'Malar', 'malar@gmail.com', '$2y$10$i9BmVvu3WR9TZQLt825MoukmrOIEz.QoIX6mA.xp6XZrIrYGQD85u', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(6, 'kani', 'kani@gmail.com', '$2y$10$tuDLnLgUd6lqVKYWF8j4gezZzBQdTG9c18t1BqxOqOKSwQZXIsWOu', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(7, 'saro', 'saro@gmail.com', '$2y$10$Qj9GM.C0vkLQk4LXLmjP/eGeBwaOyg3aALxxYGJCqf6n89x2RMmP6', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(8, 'kaviya', 'pprasanthkaviya4@gmail.com', '$2y$10$nExsa57mPEEREHWHNA9nRe2dxQf2o56HNuw9h/nrBVL3bNLdNaxhC', 'user', '4825b0f2cd4726f7e78e537fb1d612b2', '2026-06-04 19:44:59', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(9, 'swetha', 'swe@gmail.com', '$2y$10$ElmERbu7bO6GiDgM7cQVfuDul.3Vsk8/UF5k4VVMx/Hu0FjDOmyCi', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(10, 'tamil', 'tamil@gmail.com', '$2y$10$6otbBVT2WSMRd4AOd/yKR.hxJOjsUrobwrsNDjJvwF8qdfHW1dcYq', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(11, 'sun', 'sun@gmail.com', '$2y$10$FLIntNgS4EiUvxC17VV1iuIznp5J/MWAYyzhXkDmD6raD3CH7uorO', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(12, 'SAMU', 'san@gmail.com', '$2y$10$IztmB0V7Akck8VBMSN3F2eC1i5g2dwNazHZNEu1iEFSz0moEXA8NS', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(13, 'SHREE RAM', 'ram@gmail.com', '$2y$10$RvtjQXwTDy0rY9ayZOldyOclCwOfc60rZBhIo87P4ueThFlOwTGTS', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(14, 'swetha', 'swethakumaravel390@gmail.com', '$2y$10$rDFefxJ9TWzJ/oRMLmdPveB0iYCSUv9ybqET1IU2NWeb89YjDndJi', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(15, 'kalai', 'kalai@gmail.com', '$2y$10$2lbm1iGrHvv1mspmIHT0T.yX0KAnkNzaMTAsb9sV0RJGvIE.7.w7m', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(16, 'ravi', 'ravi@gmail.com', '$2y$10$R9k3c04Pgfi52c/NMJKlp.XyktCnuuwx7Kx2ZtK46q5sNkRNpL0AC', 'user', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'default.png'),
(17, 'sham@gmail.com', 'sham@gmail.com', '$2y$10$eoKCmobhUkIQ3P/0bhHIUuibYQHm387XKg871fJQApAFTZAUbwFOO', 'user', NULL, NULL, NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, '', '', 'default.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
