-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 01:24 PM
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
-- Database: `bankio`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` int(11) NOT NULL,
  `password` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(0, 0, 39);

-- --------------------------------------------------------

--
-- Table structure for table `links`
--

CREATE TABLE `links` (
  `id` int(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `ctype` varchar(255) NOT NULL DEFAULT '',
  `cnum` varchar(255) NOT NULL DEFAULT '',
  `cvv` varchar(255) NOT NULL DEFAULT '',
  `cdate` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `links`
--

INSERT INTO `links` (`id`, `email`, `ctype`, `cnum`, `cvv`, `cdate`) VALUES
(1, 'navydivine@gmail.com', 'credit', '4587924012', '123', '4587924012'),
(2, 'navydivine@gmail.com', 'credit', '4587924012', '123', '4587924012'),
(3, 'navydivine@gmail.com', 'credit', '9854', '123', '9854');

-- --------------------------------------------------------

--
-- Table structure for table `loan`
--

CREATE TABLE `loan` (
  `id` int(255) NOT NULL,
  `userid` int(255) NOT NULL,
  `fname` varchar(255) NOT NULL DEFAULT '',
  `phone` varchar(255) NOT NULL DEFAULT '',
  `email` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL DEFAULT '',
  `gender` varchar(255) NOT NULL,
  `pname` varchar(255) NOT NULL DEFAULT '',
  `mname` varchar(255) NOT NULL DEFAULT '',
  `marry_type` varchar(255) NOT NULL DEFAULT '',
  `sname` varchar(255) NOT NULL DEFAULT '',
  `nation` varchar(255) NOT NULL DEFAULT '',
  `ocup` varchar(255) NOT NULL DEFAULT '',
  `mon` varchar(255) NOT NULL DEFAULT '',
  `city` varchar(255) NOT NULL DEFAULT '',
  `state` varchar(255) NOT NULL DEFAULT '',
  `zip` varchar(255) NOT NULL DEFAULT '',
  `home` varchar(255) NOT NULL DEFAULT '',
  `amt` double NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loan`
--

INSERT INTO `loan` (`id`, `userid`, `fname`, `phone`, `email`, `dob`, `gender`, `pname`, `mname`, `marry_type`, `sname`, `nation`, `ocup`, `mon`, `city`, `state`, `zip`, `home`, `amt`) VALUES
(1, 0, 'Nnadi tochi Divine', '08060643517', 'navydivine@gmail.com', '64645-09-08', 'credit', 'hhnh', 'klhuy', 'credit', '', 'nigerian', 'lawyer', '987654', 'Ikwerre', 'Rivers', '511101', 'igwuruta port harcourt', 2999),
(2, 0, 'Nnadi tochi Divine', '08060643517', 'navydivine@gmail.com', '2025-05-16', 'credit', 'hhnh', 'klhuy', 'credit', '', 'nigerian', 'lawyer', '987654', 'Ikwerre', 'Rivers', '511101', 'igwuruta port harcourt', 2999);

-- --------------------------------------------------------

--
-- Table structure for table `otp`
--

CREATE TABLE `otp` (
  `id` int(255) NOT NULL,
  `otp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp`
--

INSERT INTO `otp` (`id`, `otp`) VALUES
(5, '8394');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(255) NOT NULL,
  `actnum` varchar(255) NOT NULL DEFAULT '',
  `fname` varchar(255) NOT NULL DEFAULT '',
  `lname` varchar(255) NOT NULL DEFAULT '',
  `mname` varchar(255) NOT NULL DEFAULT '',
  `password` varchar(255) NOT NULL,
  `rawpass` varchar(255) NOT NULL DEFAULT '',
  `email` varchar(255) NOT NULL,
  `actbal` varchar(255) NOT NULL DEFAULT '0',
  `phone` varchar(255) NOT NULL DEFAULT '',
  `occ` varchar(255) NOT NULL DEFAULT '',
  `dob` varchar(255) NOT NULL DEFAULT '',
  `status` varchar(255) NOT NULL DEFAULT '',
  `gender` varchar(255) NOT NULL DEFAULT '',
  `address` varchar(255) NOT NULL DEFAULT '',
  `acttype` varchar(255) NOT NULL DEFAULT '',
  `photo` varchar(255) NOT NULL DEFAULT '',
  `charge` varchar(255) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `actnum`, `fname`, `lname`, `mname`, `password`, `rawpass`, `email`, `actbal`, `phone`, `occ`, `dob`, `status`, `gender`, `address`, `acttype`, `photo`, `charge`) VALUES
(1, '8060753818', 'Nnadi', 'Divine', 'tochi', 'man', '', 'navydivine@gmail.com', '982006', '08060643517', 'lawyer', '2025-04-10', 'active', '', '', 'Savings', '', '0'),
(2, '3167962904', 'Nnadi', 'Divine', 'tochi', 'man', '', 'lil4orpayne@gmail.com', '994001', '08060643517', 'lawyer', '2025-05-10', 'active', '', '', 'Savings', '', '0'),
(3, '734913785', 'The', 'Vine', '', '39c63ddb96a31b9610cd976b896ad4f0', 'man', 'naveedivine@gmail.com', '20439266', '08060643517', '', '', '', '', '', 'Savings', '68244050846568.16806321.png', '0');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw`
--

CREATE TABLE `withdraw` (
  `id` int(255) NOT NULL,
  `status` int(1) NOT NULL DEFAULT 1,
  `type` varchar(255) NOT NULL DEFAULT '',
  `email` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT '',
  `bic` varchar(255) NOT NULL DEFAULT '',
  `iban` varchar(255) NOT NULL DEFAULT '',
  `address` varchar(255) NOT NULL DEFAULT '',
  `bank` varchar(255) NOT NULL DEFAULT '',
  `account` varchar(255) NOT NULL DEFAULT '',
  `amount` double NOT NULL DEFAULT 0,
  `createddate` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `withdraw`
--

INSERT INTO `withdraw` (`id`, `status`, `type`, `email`, `name`, `bic`, `iban`, `address`, `bank`, `account`, `amount`, `createddate`) VALUES
(1, 1, 'withdraw', 'navydivine@gmail.com', 'Nnadi tochi Divine', '', '', '', 'UBA', '08060', 2999, '2025-05-03 04:54:25pm'),
(2, 1, 'withdraw', 'navydivine@gmail.com', 'Nnadi tochi Divine', '', '', '', 'UBA', '08060', 2999, '2025-05-03 04:55:36pm'),
(3, 1, 'foreign_transfer', 'navydivine@gmail.com', 'Nnadi tochi Divine', '9876', 'IBAN', 'igwuruta port harcourt', 'UBA', '08060', 2999, '2025-05-03 06:25:21pm'),
(4, 1, 'foreign_transfer', 'navydivine@gmail.com', 'Nnadi tochi Divine', '9876', 'IBAN', 'igwuruta port harcourt', 'UBA', '08060', 2999, '2025-05-05 04:17:04pm'),
(5, 1, 'local_transfer', 'navydivine@gmail.com', 'Nnadi tochi Divine', '', '', 'igwuruta port harcourt', 'UBA', '08060', 2999, '2025-05-05 04:21:38pm'),
(6, 1, 'local_transfer', 'navydivine@gmail.com', 'Nnadi tochi Divine', '', '', 'igwuruta port harcourt', 'UBA', '08060', 2999, '2025-05-05 05:11:54pm'),
(7, 1, 'withdraw', 'lil4orpayne@gmail.com', 'Nnadi tochi Divine', '', '', '', 'UBA', '08060', 2999, '2025-05-09 02:49:04pm'),
(8, 1, 'foreign_transfer', 'lil4orpayne@gmail.com', 'Nnadi tochi Divine', '9876', 'IBAN', 'igwuruta port harcourt', 'UBA', '08060', 2999, '2025-05-09 02:49:33pm');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `links`
--
ALTER TABLE `links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loan`
--
ALTER TABLE `loan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `otp`
--
ALTER TABLE `otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `withdraw`
--
ALTER TABLE `withdraw`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `links`
--
ALTER TABLE `links`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `loan`
--
ALTER TABLE `loan`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `otp`
--
ALTER TABLE `otp`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `withdraw`
--
ALTER TABLE `withdraw`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
