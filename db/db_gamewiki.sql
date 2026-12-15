-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 12:33 PM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_gamewiki`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth`
--

CREATE TABLE `auth` (
  `id_pengguna` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auth`
--

INSERT INTO `auth` (`id_pengguna`, `username`, `email`, `password`) VALUES
(1, 'RocksD133', 'konohamaga@gmail.com', '$2y$12$lKasAwjENPOIoYY4Sj/HReveYh68PlBlm/NX1gajz5/HgIbJhSwaS');

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id_game` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `negara` varchar(50) NOT NULL,
  `developer` varchar(100) NOT NULL,
  `tahun_rilis` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id_game`, `judul`, `genre`, `negara`, `developer`, `tahun_rilis`, `deskripsi`, `gambar`) VALUES
(1, 'Pokemon Champions', 'Turn-Based Battle Strategy', 'Jepang', 'The Pokémon Works', 2026, 'Game pertarungan strategi Pokemon terbaru dengan mekanik kompetitif lintas platform.', 'pokemon1.jpg'),
(2, 'The Legend of Zelda: Ocarina of Time Remake', 'Action-Adventure', 'Jepang', 'Nintendo', 2026, 'Petualangan epik Link menjelajahi Hyrule untuk menghentikan Ganondorf.', 'zelda1.jpg'),
(3, 'One Piece: Grand Gourmet', 'Restaurant Management Simulation / Casual', 'Jepang', 'Kairosoft Co., Ltd', 2026, 'Pemain berperan sebagai staf baru yang bekerja bersama Kru Topi Jerami untuk membangun cabang kedua restoran terapung Baratie dan melayani ratusan karakter dari semesta One Piece.', 'onepiece1.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth`
--
ALTER TABLE `auth`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id_game`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth`
--
ALTER TABLE `auth`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id_game` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
