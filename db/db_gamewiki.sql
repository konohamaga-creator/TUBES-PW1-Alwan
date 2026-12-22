-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 09:08 PM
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
(1, 'RocksD133', 'konohamaga@gmail.com', '$2y$12$lKasAwjENPOIoYY4Sj/HReveYh68PlBlm/NX1gajz5/HgIbJhSwaS'),
(4, 'aryaaaaaaaaa', 'aryaganteng@gmail.com', '$2y$12$Mvhfvtd3guiBo7xvJyQn2eMZ2ffI0pLMmqi8KXfhGlKyBGWHfdnwm');

-- --------------------------------------------------------

--
-- Table structure for table `developers`
--

CREATE TABLE `developers` (
  `id_dev` int(11) NOT NULL,
  `nama_dev` varchar(100) NOT NULL,
  `negara` varchar(60) NOT NULL DEFAULT 'Global',
  `icon` varchar(50) NOT NULL DEFAULT 'fa-code',
  `logo` varchar(255) DEFAULT '',
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `developers`
--

INSERT INTO `developers` (`id_dev`, `nama_dev`, `negara`, `icon`, `logo`, `deskripsi`) VALUES
(1, 'Kairosoft Co., Ltd', 'Jepang', 'fa-utensils', 'img/dev/kairo1.jpg', 'Studio asal Jepang yang terkenal dengan game simulasi manajemen bergaya pixel art yang santai dan adiktif.'),
(2, 'Nintendo', 'Jepang', 'fa-gamepad', 'img/dev/nintendo1.png', 'Perusahaan game legendaris yang melahirkan banyak franchise ikonik seperti The Legend of Zelda dan Super Mario.'),
(3, 'The Pokémon Works', 'Jepang', 'fa-chess-knight', 'img/dev/pw1.png', 'Studio yang fokus mengembangkan pengalaman game dan pertarungan strategis di dunia Pokémon.'),
(4, 'Team Ico / Japan Studio', 'Jepang', 'fa-compass', 'img/dev/ico1.png', 'Dikenal dengan desain dunia yang sunyi, artistik, dan penceritaan emosional lewat gameplay yang ikonik.'),
(5, 'Capcom', 'Jepang', 'fa-shield-halved', 'img/dev/capcom1.webp', 'Developer besar asal Osaka yang sukses lewat seri aksi seperti Monster Hunter, Resident Evil, dan Street Fighter.'),
(6, 'Mojang Studios', 'Swedia', 'fa-cubes', 'img/dev/moj1.jpg', 'Studio asal Stockholm yang menciptakan Minecraft, game sandbox terlaris dengan komunitas modding terbesar di dunia.'),
(7, 'Rockstar Games', 'Amerika Serikat', 'fa-code', 'img/dev/1797966789_rg1.png', 'Rockstar Games sebagian besar menerbitkan permainan bergenre aksi-petualangan, sementara permainan balap juga meraih kesuksesan bagi perusahaan ini. Salah satu waralaba permainan aksi-petualangan tersebut adalah Grand Theft Auto, yang diambil alih oleh Rockstar Games dari BMG Interactive, yang menerbitkan entri asli seri ini pada tahun 1997. Permainan utama terbaru dalam seri ini, Grand Theft Auto V, telah terjual lebih dari 170 juta kopi sejak dirilis pada bulan September 2013, menjadikannya permainan video terlaris kedua sepanjang masa. Waralaba populer lainnya yang diterbitkan oleh Rockstar Games adalah Red Dead, Midnight Club, Max Payne, dan Manhunt.');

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

-- --------------------------------------------------------

--
-- Table structure for table `game_meta`
--

CREATE TABLE `game_meta` (
  `id_meta` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `gambar` varchar(255) DEFAULT '',
  `genre` varchar(150) DEFAULT '',
  `negara` varchar(60) DEFAULT 'Lainnya',
  `bendera` varchar(10) DEFAULT '?',
  `developer` varchar(100) DEFAULT 'Unknown Developer',
  `is_multiplayer` tinyint(1) DEFAULT 0,
  `modes` varchar(255) DEFAULT '',
  `players` varchar(100) DEFAULT '',
  `platform` varchar(100) DEFAULT '',
  `deskripsi_mabar` text DEFAULT NULL,
  `tip_mabar` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `game_meta`
--

INSERT INTO `game_meta` (`id_meta`, `judul`, `gambar`, `genre`, `negara`, `bendera`, `developer`, `is_multiplayer`, `modes`, `players`, `platform`, `deskripsi_mabar`, `tip_mabar`) VALUES
(1, 'One Piece: Grand Gourmet', '', 'Restaurant Management Simulation / Casual', 'Jepang', '🇯🇵', 'Kairosoft Co., Ltd', 0, '', '', '', '', ''),
(2, 'The Legend of Zelda: Ocarina of Time Remake', '', 'Action-Adventure', 'Jepang', '🇯🇵', 'Nintendo', 0, '', '', '', '', ''),
(3, 'Pokemon Champions', '', 'Turn-Based Battle Strategy', 'Jepang', '🇯🇵', 'The Pokémon Works', 1, 'Online Multiplayer, Cross-Platform', '1v1 / 2v2 Battle', 'Android / Nintendo Switch', 'Adu strategi dan susunan tim Pokémon terbaikmu melawan teman atau pemain lain dari berbagai platform secara real-time.', 'Siapkan kombinasi tipe dan peran Pokémon yang seimbang sebelum masuk ke mode pertarungan.'),
(4, 'Shadow of the Colossus', '', 'Action-Adventure', 'Jepang', '🇯🇵', 'Team Ico / Japan Studio', 0, '', '', '', '', ''),
(5, 'Monster Hunter Freedom Unite', '', 'Action RPG', 'Jepang', 'jp', 'Capcom', 1, 'Co-op, Lokal / Ad-Hoc, Online Multiplayer, Cross-Platform', '1–4 Pemburu', 'PSP / Emulator (PPSSPP)', 'Bentuk tim berempat untuk menaklukkan monster raksasa di Gathering Hall dengan strategi senjata yang saling melengkapi.', 'Aslinya MHFU itu Ad-Hoc lokal, tapi di PPSSPP pemain Android & PC bisa mabar online bareng pakai Ad-Hoc server atau OpenVPN asal region game sama!'),
(6, 'Minecraft', '', 'Sandbox / Survival', 'Swedia', '🇸🇪', 'Mojang Studios', 1, 'Co-op, Online Multiplayer, Cross-Platform', 'Hingga 8+ Pemain (Server / Realm)', 'PC, Mobile, Console', 'Bangun markas, jelajahi dunia bersama, atau lawan Ender Dragon bareng teman lewat LAN, server publik, maupun Realm.', 'Pastikan versi game (Java/Bedrock) dan daftar mod sama persis kalau mau mabar lancar.'),
(7, 'Mobile Legends: Bang Bang', '', 'MOBA', 'Lainnya', '🌍', 'Unknown Developer', 1, 'Co-op', '10', 'Android', 'Mabar sampe imo!', 'Jangan jadi beban!'),
(8, 'PUBG Mobile', '1797965778_pm1.jpg', 'FPS / TPS', 'Tiongkok', 'cn', 'Tencent Games', 0, '', '', '', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `history_eras`
--

CREATE TABLE `history_eras` (
  `id_era` int(11) NOT NULL,
  `era_key` varchar(50) NOT NULL,
  `label_tahun` varchar(50) NOT NULL,
  `judul_era` varchar(150) NOT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fa-gamepad',
  `ringkasan` text DEFAULT NULL,
  `urutan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history_eras`
--

INSERT INTO `history_eras` (`id_era`, `era_key`, `label_tahun`, `judul_era`, `icon`, `ringkasan`, `urutan`) VALUES
(1, 'arcade', '1970-an', 'Era Awal & Kejayaan Arcade', 'fa-ghost', 'Video game mulai dikenal luas melalui mesin arcade di tempat umum dan konsol rumahan generasi pertama.', 1),
(2, '8bit-16bit', '1980–1994', 'Era 8-Bit & 16-Bit Konsol', 'fa-gamepad', 'Munculnya Nintendo (NES/SNES) dan Sega membangkitkan industri game rumahan dengan cerita, musik ikonik, dan franchise legendaris.', 2),
(3, '3d-era', '1995–2009', 'Revolusi Grafis 3D & Konsol Modern', 'fa-cube', 'Peralihan dari grafis 2D ke 3D mengubah cara pemain mengeksplorasi dunia game, diikuti hadirnya PlayStation, PS2, Xbox, dan PSP.', 3),
(4, 'modern', '2010–Sekarang', 'Era Sandbox, Open-World & Indie', 'fa-earth-asia', 'Kebebasan pemain, komunitas online, game indie, dan distribusi digital (seperti Steam & mobile) mendominasi industri game global.', 4),
(5, 'cyber-era', '2077-2099', 'era cyber', 'fa-gear', 'era dimana ai menguasai', 5);

-- --------------------------------------------------------

--
-- Table structure for table `history_events`
--

CREATE TABLE `history_events` (
  `id_event` int(11) NOT NULL,
  `id_era` int(11) NOT NULL,
  `tahun` varchar(20) NOT NULL,
  `judul_event` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history_events`
--

INSERT INTO `history_events` (`id_event`, `id_era`, `tahun`, `judul_event`, `deskripsi`) VALUES
(1, 1, '1972', 'Pong (Atari)', 'Salah satu game arcade tersukses pertama yang memicu lahirnya industri video game modern.'),
(2, 1, '1978', 'Space Invaders', 'Mempopulerkan sistem skor tertinggi (high score) dan genre shoot \'em up.'),
(3, 1, '1980', 'Pac-Man', 'Melahirkan karakter ikonik pertama di dunia game yang populer lintas usia.'),
(4, 2, '1985', 'Super Mario Bros.', 'Menetapkan standar game platformer dengan desain level kreatif dan gameplay presisi.'),
(5, 2, '1986', 'The Legend of Zelda', 'Memperkenalkan dunia eksplorasi terbuka dan fitur penyimpanan progres (save file).'),
(6, 2, '1991', 'Sonic & Street Fighter II', 'Era perang konsol 16-bit dan meledaknya genre fighting di seluruh dunia.'),
(7, 3, '1998', 'The Legend of Zelda: Ocarina of Time', 'Mempopulerkan sistem kamera 3D dan Z-targeting yang masih dipakai hingga sekarang.'),
(8, 3, '2004', 'Monster Hunter', 'Melahirkan konsep berburu monster kooperatif yang berkembang besar di PS2 dan PSP.'),
(9, 3, '2005', 'Shadow of the Colossus', 'Membuktikan bahwa game bisa menghadirkan atmosfer sinematik dan emosi yang kuat lewat dunia yang sunyi.'),
(10, 4, '2011', 'Minecraft (Rilis Penuh)', 'Mengubah wajah game sandbox dengan kreativitas tanpa batas dan komunitas modding raksasa.'),
(11, 4, '2017–2020', 'Era Open-World Modern', 'Game eksplorasi berskala besar dan cross-platform menjadi standar baru industri.'),
(12, 4, '2026', 'Remake & Lintas Platform', 'Banyak judul klasik dihidupkan kembali untuk generasi baru di PC, konsol modern, dan mobile.'),
(13, 5, '2079', 'AI is Everywhere', 'Karena disinilah kita bisa melihat meme-meme menjadi nyata, bahkan meme hitam sekalipun!');

-- --------------------------------------------------------

--
-- Table structure for table `katalog_games`
--

CREATE TABLE `katalog_games` (
  `id_katalog` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `platform` varchar(100) DEFAULT 'PC / Console',
  `link_download` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `katalog_games`
--

INSERT INTO `katalog_games` (`id_katalog`, `judul`, `gambar`, `platform`, `link_download`, `created_at`) VALUES
(1, 'Monster Hunter Freedom Unite', '1797954449_mhfu1.jpg', 'PSP', 'https://romsfun.com/roms/playstation-portable/monster-hunter-freedom-unite-id2.html', '2026-12-22 15:47:29'),
(2, 'Shadow of the Colossus', '1797955297_soc1.jpg', 'PS2', 'https://romsfun.com/roms/playstation-2/shadow-of-the-colossus-64993.html', '2026-12-22 16:01:37'),
(3, 'Minecraft', '1797955512_mc3.jpg', 'PC', 'https://www.minecraft.net/en-us/download', '2026-12-22 16:05:12'),
(4, 'PUBG Mobile', '1797968176_pm1.jpg', 'Android', 'https://play.google.com/store/apps/details?id=com.tencent.ig&hl=id', '2026-12-22 19:36:16');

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
-- Indexes for table `developers`
--
ALTER TABLE `developers`
  ADD PRIMARY KEY (`id_dev`),
  ADD UNIQUE KEY `nama_dev` (`nama_dev`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id_game`);

--
-- Indexes for table `game_meta`
--
ALTER TABLE `game_meta`
  ADD PRIMARY KEY (`id_meta`),
  ADD UNIQUE KEY `judul` (`judul`);

--
-- Indexes for table `history_eras`
--
ALTER TABLE `history_eras`
  ADD PRIMARY KEY (`id_era`),
  ADD UNIQUE KEY `era_key` (`era_key`);

--
-- Indexes for table `history_events`
--
ALTER TABLE `history_events`
  ADD PRIMARY KEY (`id_event`),
  ADD KEY `id_era` (`id_era`);

--
-- Indexes for table `katalog_games`
--
ALTER TABLE `katalog_games`
  ADD PRIMARY KEY (`id_katalog`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth`
--
ALTER TABLE `auth`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `developers`
--
ALTER TABLE `developers`
  MODIFY `id_dev` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id_game` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `game_meta`
--
ALTER TABLE `game_meta`
  MODIFY `id_meta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `history_eras`
--
ALTER TABLE `history_eras`
  MODIFY `id_era` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `history_events`
--
ALTER TABLE `history_events`
  MODIFY `id_event` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `katalog_games`
--
ALTER TABLE `katalog_games`
  MODIFY `id_katalog` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `history_events`
--
ALTER TABLE `history_events`
  ADD CONSTRAINT `history_events_ibfk_1` FOREIGN KEY (`id_era`) REFERENCES `history_eras` (`id_era`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
