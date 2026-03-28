-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Apr 06, 2025 at 05:41 AM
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
-- Database: `companioncircle`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `password` varchar(8) NOT NULL COMMENT 'Enter your password',
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`password`, `name`) VALUES
('Asha1234', 'Asha Bhosale'),
('Bala1234', 'Balasaheb Bansode'),
('BS5678', 'Bhagwan Shinde'),
('Mangal68', 'Mangal Bansode'),
('Saku9876', 'Sakubai Shinde'),
('Savi5678', 'Savita Nanaware'),
('SK547502', 'Shanta Kadam'),
('SK7890', 'Sudhir Kamble');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `name` varchar(50) NOT NULL,
  `contact` int(10) NOT NULL,
  `age` int(2) NOT NULL,
  `address` varchar(100) NOT NULL,
  `livealone` text NOT NULL,
  `issue` text NOT NULL,
  `issue_name` varchar(20) NOT NULL,
  `password` varchar(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`name`, `contact`, `age`, `address`, `livealone`, `issue`, `issue_name`, `password`) VALUES
('Pushpa Kamble', 2147483647, 60, 'Solapur', 'Yes', 'No', '', '$2y$10$1'),
('Asha Bhosale', 2147483647, 80, 'Pune', 'No', 'No', '', 'Asha1234'),
('Balasaheb Bansode', 2147483647, 70, 'Pune', 'No', 'Yes', 'Diabetes', 'Bala1234'),
('Savita Nanaware', 2147483647, 55, 'Mumbai', 'Yes', 'Yes', 'Alzheimer', 'Savi5678'),
('Sudhir Kamble', 2147483647, 66, 'Mumbai', 'Yes', 'Yes', 'Diabetes', 'SK7890'),
('Sakubai Shinde', 2147483647, 75, 'Mumbai', 'Yes', 'Yes', 'Cancer', 'Saku9876'),
('Bhagwan Shinde', 2147483647, 69, 'Pune', 'No', 'No', '', 'BS678954'),
('Shanta Kadam', 2147483647, 86, 'Pune', 'Yes', 'Yes', 'Heart Patient', 'SK547502'),
('Bhagwan Shinde', 2147483647, 68, 'Pune', 'No', 'No', '', 'BS1234'),
('Bhagwan Shinde', 2147483647, 68, 'Pune', 'No', 'No', '', 'BS1234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD UNIQUE KEY `password` (`password`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
