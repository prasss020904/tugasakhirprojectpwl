-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Des 2025 pada 06.06
-- Versi server: 10.4.22-MariaDB
-- Versi PHP: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `menurestoran`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(8,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id`, `name`, `description`, `price`, `stock`, `poster`, `created_at`, `updated_at`) VALUES
(2, 'Kopi Hitam', 'Kopi HITAMMMMM', '25000.00', 60, NULL, NULL, NULL),
(3, 'qui', 'Autem commodi qui incidunt doloribus.', '33186.37', 187, NULL, NULL, NULL),
(4, 'optio', 'Numquam laudantium debitis dolorum doloremque quo aperiam doloribus.', '14221.40', 6, NULL, NULL, NULL),
(5, 'modi', 'Sed doloribus ea eum aut officiis autem.', '42099.54', 23, NULL, NULL, NULL),
(6, 'optio', 'Et architecto tenetur corrupti et molestiae eveniet.', '44981.05', 157, NULL, NULL, NULL),
(7, 'distinctio', 'Dignissimos incidunt architecto ipsa est fugiat voluptate.', '21646.74', 13, NULL, NULL, NULL),
(8, 'et', 'Minus sunt aut voluptates reiciendis.', '15655.54', 191, NULL, NULL, NULL),
(9, 'dicta', 'Exercitationem veniam unde fugit est et aut vel enim.', '13811.31', 155, NULL, NULL, NULL),
(10, 'consequatur', 'Optio eum at et vero fugiat quam voluptatum molestiae.', '35003.05', 178, NULL, NULL, NULL),
(11, 'sit', 'Quaerat odio eius est aut cumque.', '41277.30', 92, NULL, NULL, NULL),
(12, 'qui', 'Beatae consequatur natus laborum totam deserunt nemo omnis mollitia.', '15541.67', 161, NULL, NULL, NULL),
(13, 'rerum', 'Sequi fugit nobis omnis distinctio et.', '47390.09', 85, NULL, NULL, NULL),
(14, 'aut', 'Et adipisci voluptate minus.', '49477.27', 124, NULL, NULL, NULL),
(15, 'harum', 'Quibusdam tenetur eveniet excepturi suscipit corrupti numquam quos.', '18586.15', 127, NULL, NULL, NULL),
(16, 'similique', 'Provident sit sunt praesentium in illum officiis.', '32045.29', 172, NULL, NULL, NULL),
(17, 'iusto', 'Et nihil error dicta mollitia necessitatibus.', '43665.82', 194, NULL, NULL, NULL),
(18, 'perferendis', 'Consectetur vel nemo est nesciunt.', '36230.31', 103, NULL, NULL, NULL),
(19, 'quidem', 'Dolorum et reiciendis fuga ullam harum.', '33883.82', 66, NULL, NULL, NULL),
(20, 'nobis', 'Iure laudantium ut dolor nam tempora deserunt.', '46511.05', 123, NULL, NULL, NULL),
(21, 'voluptatum', 'Ad quaerat asperiores et et expedita est dolorem accusamus.', '38373.12', 181, NULL, NULL, NULL),
(22, 'impedit', 'Eius voluptatem voluptatem facilis dolorem voluptates.', '11868.93', 181, NULL, NULL, NULL),
(23, 'nulla', 'Odit aut repellat ut qui molestiae voluptas temporibus.', '18159.17', 167, NULL, NULL, NULL),
(24, 'accusantium', 'Provident et qui quo fuga rerum quia perspiciatis cum.', '17683.33', 113, NULL, NULL, NULL),
(25, 'molestiae', 'Accusamus saepe sed rerum voluptas et error recusandae consequatur.', '12476.51', 40, NULL, NULL, NULL),
(26, 'dicta', 'Eligendi dolorem rerum a totam.', '10817.91', 197, NULL, NULL, NULL),
(27, 'voluptate', 'Praesentium ex id ducimus aperiam minima aliquam libero.', '25723.77', 19, NULL, NULL, NULL),
(28, 'ut', 'Eligendi sapiente harum magni ipsum et velit esse sit.', '25973.58', 37, NULL, NULL, NULL),
(29, 'autem', 'Corrupti ut ipsam mollitia ut magni occaecati quae.', '49042.45', 199, NULL, NULL, NULL),
(30, 'autem', 'Eos dolore vitae eum cupiditate.', '49627.07', 92, NULL, NULL, NULL),
(31, 'amet', 'Recusandae sint officiis est voluptas laborum corrupti.', '29951.44', 23, NULL, NULL, NULL),
(32, 'occaecati', 'Quia sit consequatur nemo porro perspiciatis.', '48057.43', 7, NULL, NULL, NULL),
(33, 'molestias', 'Aut magnam illum tempora minus officiis et enim.', '33347.38', 2, NULL, NULL, NULL),
(34, 'ut', 'Totam dolor deserunt qui veniam quis laboriosam eveniet.', '12597.90', 109, NULL, NULL, NULL),
(35, 'voluptate', 'Dolores sint suscipit laudantium.', '12240.15', 158, NULL, NULL, NULL),
(36, 'consequuntur', 'Ea sit voluptatum labore explicabo.', '14251.17', 17, NULL, NULL, NULL),
(37, 'quo', 'Nesciunt nihil quia ea culpa sed et omnis.', '47406.04', 23, NULL, NULL, NULL),
(38, 'rem', 'Animi beatae quibusdam earum atque.', '16241.43', 189, NULL, NULL, NULL),
(39, 'ipsam', 'Et reiciendis quia ut ipsam non iste.', '39008.67', 100, NULL, NULL, NULL),
(40, 'rerum', 'Sit dolores omnis fugiat doloremque.', '14693.89', 4, NULL, NULL, NULL),
(41, 'sit', 'Consequatur laudantium tempore ad sit.', '35352.18', 37, NULL, NULL, NULL),
(42, 'aliquid', 'Quo iste sunt illum sunt nisi accusantium.', '16545.10', 65, NULL, NULL, NULL),
(45, 'perferendis', 'Ratione consequatur odit maxime quam maxime.', '33361.73', 181, NULL, NULL, NULL),
(46, 'rerum', 'Saepe ipsum asperiores est itaque.', '41221.44', 138, NULL, NULL, NULL),
(54, 'nasi b2 campur', 'haram cuyyy', '15000.00', 2041, '1762914573-nasi b2.2.jpeg', '2025-11-10 04:58:07', '2025-11-11 19:29:33'),
(55, 'sate padang', 'pedes', '10000.00', 2321, '1763568038-sate padang.jpeg', '2025-11-19 09:00:38', '2025-11-19 21:31:30'),
(56, 'ayam gerpek', 'walao', '10000.00', 201230131, '1765187219-download.jpeg', '2025-12-08 02:46:59', '2025-12-08 02:46:59'),
(58, 'ayam goreng', 'asin', '12000.00', 254, '1765783651-ayam geprek.jpg', '2025-12-08 02:59:03', '2025-12-15 00:27:31'),
(59, 'nasi bakmoy', 'enak', '40943.00', 1273, '1765783692-nasi bakmoy.jpg', '2025-12-15 00:28:13', '2025-12-15 00:28:13'),
(60, 'nasi bakar', 'nasi bakar pedas', '21345.00', 10, '1765784019-nasi kabar.jpg', '2025-12-15 00:33:39', '2025-12-15 00:34:01'),
(61, '-', 'edasd', '2123.00', 194, '1765784657-download.jpeg', '2025-12-15 00:42:42', '2025-12-15 00:44:17'),
(62, 'sotong asli', 'stotng asli', '500000.00', 2, '1765785186-sotong asli.jpg', '2025-12-15 00:51:25', '2025-12-15 00:53:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2025_11_10_112801_create_menu_table', 1),
(5, '2014_10_12_000000_create_users_table', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `foto`, `created_at`, `updated_at`) VALUES
(4, 'admin3', 'admin3@gmail.com', '$2y$10$UAhOPX82qd0OYZSTqKgPbuIm3SXsSdxxaWRCKhFs5KDpstQAtaQYS', '1765777460-3c313710-2aab-479a-9cf1-8c6613469ecf-removebg-preview.png', '2025-12-14 22:44:21', '2025-12-19 18:19:55'),
(7, 'WISNU', 'wisnu@gmail.com', '$2y$10$oKcnlvVxADfTI1LJxfJIV.hXKMb4xqeI29bslwly7y4qIHOwfG86C', '1765784188-26.png', '2025-12-15 00:36:28', '2025-12-15 00:36:28'),
(8, 'siti', 'siti@gmail.com', '$2y$10$HDWcWT0koDMgnLGNPSQLvOOj/hYx6gx.eEOo1i0B.sReTXj4q.o0S', '1765785317-siti.jpg', '2025-12-15 00:55:17', '2025-12-15 00:58:17'),
(9, 'admin99', 'admin99@gmail.com', '$2y$10$E.oZS9WdcVEcZKflulTsR.XpcZny8Hp0EJbZb/zssMyhuXHv29UNm', '1766193549-admin1.jpg', '2025-12-19 18:19:09', '2025-12-19 18:19:09');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
