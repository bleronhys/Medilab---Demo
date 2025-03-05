-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 05, 2025 at 03:52 PM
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
-- Database: `ordinance`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `lastname`, `number`, `username`, `email`, `password`) VALUES
(1, 'bleron', 'hyseni', '071354953', 'bleronny', 'bleron@gmail.com', '$2y$10$OTyp5Ba0O5YRWedKywIzMef5dgDOkH0EWEpaygnZAIVeXD8ENf6oe'),
(2, 'duro', 'aliti', '076600008', 'duro', 'duro@gmail.com', '$2y$10$ZNNfvshKeUJ/wqHyt6bSIu3GC3chxcTsS.arZT.AmDpO8UqsSaw36'),
(3, 'ana', 'karenina', '071569134', 'Ana', 'ana@gmail.com', '$2y$10$HMvTfTkjQuaWhPLuoBLm2OmjDz7qqnN1PVAWMX0.GserkP3z8pNOy'),
(4, 'sara', 'fazliu', '072643591', 'Sara', 'sara@gmail.com', '$2y$10$yQM88ChB9lYMfNSSdpqGae0lcB8yKsGb3ScWb8sTukstrI.6t0z5W');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `diagnosis` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `Treatment` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `lastname`, `username`, `diagnosis`, `password`, `Treatment`) VALUES
(9, 'duro', 'aliti', 'duro', 'Arythmia', '$2y$10$yqP9GtvxMysVbDCJgA2cB.lbIkm8yvebXVyK/QJzEHJIy.JcK2oF2', ''),
(12, 'ensar', 'ismaili', 'ensar', 'Arythmia', '$2y$10$4hvWYJE9ahUdNc1FEEs/KObs/so2FoGYZAZkBStMxGBUP5lewhDXy', ''),
(13, 'filan', 'fisteku', 'filan', 'TBC', '$2y$10$7ojzyiQKQzS./gXG9f8gFu.BbXXLHxZQILC/zk9Tx9ASZ1RTC3aTC', ''),
(14, 'vigan', 'vigan', 'vigan', 'TBC', '$2y$10$0JXTeSQDNwMuXsc6XPGA8O7MJBrN3A/7TvDHd/kA.ymuj2Fpv2taC', ''),
(15, 'amar', 'amar', 'amar', 'TBC', '$2y$10$QB5AfTd19S0lD0uinojvSuGMxXI3agjfDlYN5QsLtUuklebtlAppy', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
