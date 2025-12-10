-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2025 at 04:26 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `personal_profile_mandiri`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `born` date NOT NULL,
  `addres` text NOT NULL,
  `zip_code` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `total_project` int NOT NULL,
  `work` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `description` text NOT NULL,
  `sumary` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `name`, `born`, `addres`, `zip_code`, `email`, `phone`, `total_project`, `work`, `image`, `description`, `sumary`) VALUES
(2, 'Inka  Afrian Saputra', '2008-04-27', 'Jalan Dusun Sidamulya,RT11/RW3,Tambakreja, LAKBOK,KAB.CIAMIS,JAWA BARAT,ID 46385', 4231, 'putraciput054@gmail.com', '081511535109', 4, 'yutuber sukses', '1755157827.png', 'Aku adalah seorang anak muda yang penuh semangat dan rasa ingin tahu tinggi di dunia teknologi. aku bercita-cita menjadi programmer handal yang mampu menciptakan aplikasi dan website bermanfaat. Setiap hari, aku berusaha mengasah kemampuanku dalam bidang coding, mempelajari berbagai bahasa pemrograman, dan mencoba proyek-proyek baru untuk menambah pengalaman. Dengan tekad yang kuat, aku yakin suatu saat nanti aku akan menjadi web developer profesional dan pembuat aplikasi kreatif yang karyanya dapat membantu banyak orang.', 'Ringkasan data riwayat saya dari smk-sekarang ini saya belajar banyak hal, mulai dari hal hal kecil sampai hal besar, saya belajar banyak hal baru seperti belajar pemrograman/it saat di smk dan belajar php saat di pkl, perjalanan saya sampai saat ini tidak mudah, tapi saya juga tidak mudah menyerah dan terus berusaha sebisaku. ');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint NOT NULL,
  `images` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `author` varchar(255) NOT NULL,
  `tittle` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `images`, `date`, `author`, `tittle`, `description`) VALUES
(4, '1755440211.png', '2024-09-27', 'putra', 'Saya pernah kunjungan industri ke jogja ', 'saat itu saya pernah kunjungan industri  ke jogja dari tanggal 27-28 september 2024 bersama teman teman naik jeep ke atas dan foto'),
(7, '1755439378.png', '2018-02-14', 'putra', 'Saya pernah mengikuti pramuka', 'saya pernah mengikuti kegiatan pramuka jambore saat mi dulu juara 2 camp paling bersih\r\n'),
(8, '1755230264.png', '2025-02-06', 'putra', 'Menjadi panitia PLPT di smkn 3 banjar', 'saya pernah menjadi salah satu panitia plpt di smk 3 banjar, saat itu saya yang jadi dokumentasi kegiatan plpt dan editing'),
(9, '1755440399.png', '2024-09-28', 'Putra', 'Berfoto dengan bule saat ki', 'saat kunjungan industri tepatnya pada tanggal 28 september 2024 saat saya ada di prambanan saya bersama teman-teman bertemu bule lalu di ajak foto bareng, bule itu dari jepang');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` bigint NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `massage` text NOT NULL,
  `phone` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `massage`, `phone`) VALUES
(14, 'inka  Afrian Saputra', 'putraciput054@gmail.com', 'dehb', 'wafe', '081511535109'),
(15, 'yanto mulyono', 'ciput@gmail.com', 'agus', 'keren portofolionya', '081511535109'),
(16, 'inka  Afrian Saputra', 'putraciput054@gmail.com', 'agus', 'halo cuy', '081511535109');

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text,
  `type` enum('foto','video') NOT NULL DEFAULT 'foto',
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `id` bigint NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `title` varchar(255) NOT NULL,
  `job` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`id`, `image`, `title`, `job`, `category`, `description`) VALUES
(2, '1754839565.png', 'Membuat Form Registrasi', 'Web dev', 'Programing', 'Membuat form registrasi saat disekolah'),
(3, '1754840036.png', 'Form tambah buku', 'Web dev', 'Programing', 'pernah membuat form daftar buku '),
(4, '1755142745.png', 'Turnamen FreeFire', 'Progaming', 'Prestasi', 'Pernah mengikuti turnamen efef bersama teman teman dan mendapat sebuah sertifikat sebagai sebuah penghargaan'),
(5, '1754839847.png', 'Mengedit Video', 'youtuber', 'MultiMedia', 'mengedit untuk kebutuhan konten sebagai seorang yutuber');

-- --------------------------------------------------------

--
-- Table structure for table `resumes`
--

CREATE TABLE `resumes` (
  `id` bigint NOT NULL,
  `date` varchar(255) NOT NULL,
  `job` varchar(255) NOT NULL,
  `place` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `sumary` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `resumes`
--

INSERT INTO `resumes` (`id`, `date`, `job`, `place`, `description`, `sumary`) VALUES
(3, '2023-Sekarang', 'SMKN 3 BANJAR', 'banjar,ciamis,jawabarat', 'masih bersekolah di smk3 banjar sampai sekarang ', ''),
(4, '2025-Sekarang', 'PKL di PT.Lauwba Techno Indonesia', 'yogyakarta,kab.depok,sleman', 'sedang menjalani pkl di pt lauwba selama 7bulan', '');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint NOT NULL,
  `icon` text NOT NULL,
  `job` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `icon`, `job`) VALUES
(2, 'bi bi-camera-reels-fill', 'Jasa VideoGrapher'),
(3, 'bi bi-camera-fill', 'Jasa PhotoGrapher'),
(4, 'bi bi-controller', 'Jasa Joki ML'),
(5, 'bi bi-code-slash', 'Jasa PembuatWeb');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` bigint NOT NULL,
  `skill` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `percent` int NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `skill`, `percent`, `description`) VALUES
(2, 'laravel', 28, '28% baru mempelajari sampe crud'),
(3, 'html', 49, 'sudah paham dasar-dasar nya'),
(4, 'php', 51, 'sudah sampe crud dan potong-potong template pemahamanku'),
(5, 'javaScript', 6, 'baru paham dasar-dasarnya saja');

-- --------------------------------------------------------

--
-- Table structure for table `socmeds`
--

CREATE TABLE `socmeds` (
  `id` bigint NOT NULL,
  `icon` varchar(255) NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `socmeds`
--

INSERT INTO `socmeds` (`id`, `icon`, `link`) VALUES
(1, 'bi bi-youtube', 'https://www.youtube.com/@ciputputra9854'),
(3, 'bi bi-instagram', 'https://www.instagram.com/putra_afrian27/'),
(4, 'bi bi-tiktok', 'https://www.tiktok.com/@kaikovpp?_t=ZS-8ynx7cfXQq9&_r=1'),
(5, 'bi bi-facebook', 'https://www.facebook.com/putra.afrian.79/?locale=id_ID&_rdc=1&_rdr#'),
(6, 'bi bi-github', 'https://github.com/CiputHub');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin2', 'sybrogaming@gmail.com', '123'),
(6, 'admin2', 'q@gmail.com', '$2y$10$dZYr1HkkoF1dypHJehBzXet9gR9wbzSsN3F9PEbpFydYzfHlOpfca');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resumes`
--
ALTER TABLE `resumes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `socmeds`
--
ALTER TABLE `socmeds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `resumes`
--
ALTER TABLE `resumes`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `socmeds`
--
ALTER TABLE `socmeds`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
