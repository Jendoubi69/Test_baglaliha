-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261117.e68adb31b0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 01, 2026 at 07:03 PM
-- Server version: 8.4.3
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dbcineclub`
--

-- --------------------------------------------------------

--
-- Table structure for table `film`
--
CREATE TABLE `film` (
  `id` int NOT NULL,
  `titre` varchar(100) NOT NULL,
  `realisateur` varchar(60) NOT NULL,
  `genre` varchar(20) NOT NULL,
  `duree` int NOT NULL,
  `note` decimal(3,1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `film`
--

INSERT INTO `film` (`id`, `titre`, `realisateur`, `genre`, `duree`, `note`) VALUES
(1, 'La Ligne Bleue', 'N. Haddad', 'Drame', 112, 8.5),
(2, 'Opération Atlas', 'S. Karoui', 'Action', 128, 6.0),
(3, 'Sous la pluie', 'K. Mrad', 'Comédie', 95, 7.0),
(4, 'Le Dernier Train', 'R. Zouari', 'Drame', 104, 9.0);

-- --------------------------------------------------------

--
-- Table structure for table `utilisateur`
--
CREATE TABLE `utilisateur` (
  `login` varchar(20) NOT NULL,
  `mdp` varchar(50) NOT NULL,
  `nom` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `utilisateur`
--

INSERT INTO `utilisateur` (`login`, `mdp`, `nom`) VALUES
('amira', 'cine2026', 'Amira ben Ali');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`login`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `film`
--
ALTER TABLE `film`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
