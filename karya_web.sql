-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 27, 2026 at 06:33 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `karya_web`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aksi` varchar(50) NOT NULL,
  `detail` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `aksi`, `detail`, `waktu`) VALUES
(1, 2, 'Register', 'Mendaftar sebagai anggota baru di Arsip Karya.', '2026-02-15 10:00:05'),
(2, 2, 'Login', 'Memasuki gerbang arsip.', '2026-02-15 10:00:30'),
(3, 2, 'Login', 'Memasuki gerbang arsip.', '2026-02-16 13:39:53'),
(4, 2, 'Login', 'Memasuki gerbang arsip.', '2026-02-18 06:36:16'),
(5, 3, 'Register', 'Mendaftar sebagai anggota baru di Arsip Karya.', '2026-02-19 05:04:13'),
(6, 3, 'Login', 'Memasuki gerbang arsip.', '2026-02-19 05:04:45'),
(7, 2, 'Login', 'Memasuki gerbang arsip.', '2026-02-19 05:31:32'),
(8, 2, 'Login', 'Memasuki gerbang arsip.', '2026-02-19 05:46:38'),
(9, 4, 'Register', 'Mendaftar sebagai anggota baru di Arsip Karya.', '2026-02-19 05:49:15'),
(10, 4, 'Login', 'Memasuki gerbang arsip.', '2026-02-19 05:49:52'),
(11, 5, 'Register', 'Mendaftar sebagai anggota baru di Arsip Karya.', '2026-02-23 04:36:01'),
(12, 5, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 04:36:11'),
(13, 5, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 12:42:37'),
(14, 5, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 14:16:02'),
(15, 5, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 14:22:07'),
(16, 5, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 14:25:30'),
(17, 6, 'Register', 'Mendaftar sebagai anggota baru di Lembar Cerita.', '2026-02-23 14:42:57'),
(18, 6, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 14:43:10'),
(19, 6, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 14:44:44'),
(20, 5, 'Login', 'Memasuki gerbang arsip.', '2026-02-23 14:45:22'),
(21, 5, 'Login', 'Memasuki gerbang arsip.', '2026-02-24 00:51:23'),
(22, 6, 'Login', 'Memasuki gerbang arsip.', '2026-02-24 03:25:20'),
(23, 6, 'Login', 'Memasuki gerbang arsip.', '2026-02-26 00:50:47');

-- --------------------------------------------------------

--
-- Table structure for table `bookmarks`
--

CREATE TABLE `bookmarks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `work_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'sastra'),
(3, 'seni\r\n'),
(4, 'design');

-- --------------------------------------------------------

--
-- Table structure for table `collections`
--

CREATE TABLE `collections` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `collection_items`
--

CREATE TABLE `collection_items` (
  `collection_id` int(11) NOT NULL,
  `work_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `work_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sucategories`
--

CREATE TABLE `sucategories` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sucategories`
--

INSERT INTO `sucategories` (`id`, `category_id`, `name`) VALUES
(1, 1, 'cerpen'),
(2, 1, 'novel\r\n'),
(3, 1, 'puisi'),
(4, 1, 'lisensi'),
(7, 3, 'anime/manga'),
(11, 3, 'poster'),
(13, 3, 'lukisan digital'),
(14, 3, 'fotografi'),
(15, 4, 'design grafis'),
(16, 4, 'video pendek'),
(17, 4, 'UI/UX design'),
(18, 4, 'konten media sosial');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `nama_lengkap`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'admin', 'kiran', 'penulis@gmail.com', '220925', '2026-02-08 01:29:06', 'admin'),
(2, 'kiranajkt55', 'kirana', 'user@gmail.com', '220925', '2026-02-15 10:00:05', 'user'),
(3, 'husnajakarta', 'husna ', 'puki@gmail.com', '123456', '2026-02-19 05:04:13', 'user'),
(4, 'qi!', 'kirannatha', 'kiranakiran751@gmail.com', 'kirana2009$', '2026-02-19 05:49:15', 'user'),
(5, 'raffah12', 'raffah', 'raffah12@gmail.com', '123456', '2026-02-23 04:36:01', 'user'),
(6, 'PenulisGans', 'PenulisGanteng', 'penulisg@gmail.com', '123456', '2026-02-23 14:42:57', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `works`
--

CREATE TABLE `works` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `status` enum('draft','publish') DEFAULT 'publish',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `subcategory` varchar(100) DEFAULT NULL,
  `genre` varchar(100) DEFAULT NULL,
  `synopsis` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `rating_total` decimal(3,1) DEFAULT 0.0,
  `rating_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `works`
--

INSERT INTO `works` (`id`, `user_id`, `title`, `category`, `description`, `content`, `status`, `created_at`, `subcategory`, `genre`, `synopsis`, `cover_image`, `file_path`, `views`, `rating_total`, `rating_count`) VALUES
(2, 6, 'Ceritakita', 'Sastra', NULL, '<p><br></p><p>Tips MenulisJudul yang menarik = lebih banyak pembacaSinopsis yang baik membuat orang penasaranGunakan cover yang relevan dengan isi karyaSimpan draft dulu sebelum publikasi jika belum selesai</p>', '', '2026-02-24 00:46:06', 'Novel', 'Romance', 'aku salting', 'uploads/covers/cover_1771893966_6.jpg', '', 6, 0.0, 0),
(3, 5, 'test', 'Sastra', NULL, '<p>testing web</p>', '', '2026-02-24 00:58:01', 'Cerpen', 'Fantasi', 'testing', '', '', 3, 0.0, 0),
(4, 5, 'tes', 'Sastra', NULL, '<p>asassasaassasa</p>', '', '2026-02-24 01:20:52', 'Novel', 'Slice of Life', 'asasasas', '', '', 3, 0.0, 0),
(5, 6, 'cinta', 'Sastra', NULL, '<p>HAHHAHAHAHAHAHA</p>', '', '2026-02-24 03:27:06', 'Puisi', 'Komedi', 'cintaku sangatlah indah', '', '', 1, 0.0, 0),
(6, 6, 'shani', 'Seni', NULL, '', '', '2026-02-26 00:53:00', 'Anime/Manga', 'Realis', 'Anime', '', 'uploads/files/file_1772067180_6.jpg', 2, 0.0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `work_tags`
--

CREATE TABLE `work_tags` (
  `work_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `collections`
--
ALTER TABLE `collections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rating` (`work_id`,`user_id`);

--
-- Indexes for table `sucategories`
--
ALTER TABLE `sucategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `works`
--
ALTER TABLE `works`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `bookmarks`
--
ALTER TABLE `bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `collections`
--
ALTER TABLE `collections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sucategories`
--
ALTER TABLE `sucategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `works`
--
ALTER TABLE `works`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
