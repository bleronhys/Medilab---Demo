-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2025 at 05:17 PM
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
  `date` date NOT NULL,
  `time` time NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `number`, `date`, `time`, `status`) VALUES
(6, '1231', '213@1231.com', '123141', '2025-03-06', '00:00:00', 'Done'),
(7, '1231', 'selmasheapii@gmail.com', '123141', '2025-03-05', '00:00:00', 'Done'),
(8, 'selma', 'enis@gmail.com', '123141', '2025-03-12', '23:58:00', 'Done'),
(9, 'selma', 'enis@gmail.com', '123141', '2025-03-12', '23:58:00', 'Done'),
(10, 'selma', 'enis@gmail.com', '123141', '2025-03-12', '23:58:00', 'Done'),
(11, 'selma', 'enis@gmail.com', '123141', '2025-03-12', '22:58:00', 'Done'),
(12, 'selma', 'enis@gmail.com', '123141', '2025-03-12', '23:58:00', 'Done'),
(13, 'enis', 'enis@gmail.com', '070605505', '2025-03-09', '11:05:00', 'Pending'),
(14, 'enis 2', 'enis@gmail.com', '070605505', '2025-03-09', '11:05:00', 'Pending'),
(15, 'mensur', 'mensur@gmail.com', '0631888376', '2025-03-19', '20:45:00', 'Pending');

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
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `lastname`, `username`, `diagnosis`, `password`) VALUES
(9, 'duro', 'aliti', 'duro', 'Arythmia', '$2y$10$yqP9GtvxMysVbDCJgA2cB.lbIkm8yvebXVyK/QJzEHJIy.JcK2oF2'),
(12, 'ensar', 'ismaili', 'ensar', 'Arythmia', '$2y$10$4hvWYJE9ahUdNc1FEEs/KObs/so2FoGYZAZkBStMxGBUP5lewhDXy'),
(13, 'filan', 'fisteku', 'filan', 'TBC', '$2y$10$7ojzyiQKQzS./gXG9f8gFu.BbXXLHxZQILC/zk9Tx9ASZ1RTC3aTC'),
(14, 'vigan', 'vigan', 'vigan', 'TBC', '$2y$10$0JXTeSQDNwMuXsc6XPGA8O7MJBrN3A/7TvDHd/kA.ymuj2Fpv2taC'),
(17, 'ens', 'enis', 'enis', 'tbc', '$2y$10$1w4ctXcMs3KOeQOqO3Ma5eZP4L/pZ0VoxLsI.UR8.ZYCac4GGvFxS'),
(18, 'vigan', 'vigan ', 'vigan ', 'sober', '$2y$10$17y9gWYNHdffetDf6LTEqe.bQx/pR8wZmmyIDZlLJ5Mt00SbK0SZG'),
(19, 'mensur', 'hyseni', 'mensur', 'sda', '$2y$10$IuA8..9Qptbgj8G4APXIoufyysIt9u4ObG9Rf1B/i/C/icuKuaNhK');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `name`, `email`, `message`) VALUES
(1, 'duro', 'duro@gmail.com', 'best one'),
(2, 'bleron', 'bleron@gmail.com', 'This is the best clinic in town, I higly recommend!'),
(3, 'ensar', 'ensar@gmail.com', 'i dont recommend this at all\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `visits`
--

CREATE TABLE `visits` (
  `id` int(11) NOT NULL,
  `visitdate` date NOT NULL,
  `anamnesis` varchar(255) NOT NULL,
  `diagnosis` varchar(255) NOT NULL,
  `treatment` varchar(255) NOT NULL,
  `patient_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `visits`
--

INSERT INTO `visits` (`id`, `visitdate`, `anamnesis`, `diagnosis`, `treatment`, `patient_id`) VALUES
(1, '2025-03-04', 'lungs', 'tbc', 'antibiotics', 9),
(2, '2025-03-30', 'grease', 'myocarditis', 'antibiotics', 19);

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
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visits`
--
ALTER TABLE `visits`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `visits`
--
ALTER TABLE `visits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
