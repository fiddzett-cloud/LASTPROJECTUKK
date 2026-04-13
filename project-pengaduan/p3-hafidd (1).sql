-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Apr 2026 pada 17.41
-- Versi server: 10.4.21-MariaDB
-- Versi PHP: 8.0.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `p3-hafidd`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `aspirasi`
--

CREATE TABLE `aspirasi` (
  `id_aspirasi` int(11) NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` datetime NOT NULL,
  `status` enum('menunggu','diproses','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `aspirasi`
--

INSERT INTO `aspirasi` (`id_aspirasi`, `nama`, `judul`, `isi`, `kategori`, `tanggal`, `status`) VALUES
(1, 'hafiddd', 'Lapangan rasa mesirr', 'kararebullllll', 'Lapangan Sekolah', '2026-04-02 02:19:59', 'menunggu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_aspirasi`
--

CREATE TABLE `data_aspirasi` (
  `id_aspirasi` int(11) NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sarana` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('direncanakan','diproses','selesai') COLLATE utf8mb4_unicode_ci DEFAULT 'direncanakan',
  `balasan_admin` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `progress_persen` int(11) DEFAULT 0,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `data_aspirasi`
--

INSERT INTO `data_aspirasi` (`id_aspirasi`, `gambar`, `sarana`, `deskripsi`, `status`, `balasan_admin`, `progress_persen`, `tanggal_mulai`, `tanggal_selesai`, `created_at`, `updated_at`) VALUES
(2, '../img/masjidafter.png', 'Lapangan Sekolah', 'Perbaikan lapangan basket dan pengecatan', 'direncanakan', NULL, 100, '2026-02-20', '2026-03-30', '2026-02-11 00:43:43', '2026-04-10 18:37:05'),
(3, '../img/masjidafter.png', 'Masjid', 'Perbaikan atap dan sistem ventilasi masjid', 'selesai', NULL, 100, '2025-12-01', '2026-01-31', '2026-02-11 00:43:43', '2026-04-10 18:37:56'),
(4, '../img/labafter.png', 'Laboratorium', 'Penggantian peralatan laboratorium komputer', 'diproses', NULL, 45, '2026-01-20', '2026-03-15', '2026-02-11 00:43:43', '2026-04-10 18:38:32'),
(5, '../img/masjidbefore.png\r\n', 'Masjid', 'Pembangunan kolam pencucian kaki sebelum area suci masjid', 'direncanakan', NULL, 57, '2027-10-02', '2028-11-02', '2026-02-11 00:47:03', '2026-04-10 18:39:05'),
(8, '69d9462c5fdd2.jpg', 'masjid', 'kurang sajadah', 'diproses', 'baikk', 70, '2026-04-12', '2026-04-30', '2026-04-10 18:49:16', '2026-04-10 20:19:46'),
(9, '69d950fcc0a73.jpg', 'Lapangan Sekolah', 'karebul', 'selesai', 'shapp', 56, '2026-04-24', '2026-04-30', '2026-04-10 19:35:24', '2026-04-13 14:33:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `history_admin`
--

CREATE TABLE `history_admin` (
  `id` int(11) NOT NULL,
  `id_aspirasi` int(11) DEFAULT NULL,
  `aksi` varchar(255) DEFAULT NULL,
  `dilakukan_oleh` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `history_admin`
--

INSERT INTO `history_admin` (`id`, `id_aspirasi`, `aksi`, `dilakukan_oleh`, `created_at`) VALUES
(1, 0, 'mengubah sarana menjadi \"\"', 'pa hafiddd', '2026-04-10 20:44:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Masjid'),
(2, 'Lapangan Sekolah'),
(3, 'Kantin'),
(4, 'Kamar mandi'),
(5, 'Laboratorium'),
(6, 'Ruang kelass');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` int(11) NOT NULL,
  `aksi` varchar(100) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `user` varchar(100) DEFAULT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `aksi`, `deskripsi`, `user`, `waktu`) VALUES
(1, 'jsbdbdf', 'fwfefe', 'fefefe', '2026-04-07 05:38:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `sender` varchar(10) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `messages`
--

INSERT INTO `messages` (`id`, `id_user`, `sender`, `message`, `created_at`) VALUES
(11, 2, 'siswa', 'assalamualikum ya habibbbb', '2026-02-10 06:11:05'),
(14, 2, 'admin', 'waalaikumussalam ya ukhtiii', '2026-02-10 06:12:04'),
(15, 2, 'admin', 'ramadhan kareemmmm', '2026-02-24 04:49:05'),
(17, 2, 'siswa', 'maass maff', '2026-02-24 05:04:22'),
(18, 2, 'siswa', 'kebalik jadi kata kata nya maf', '2026-03-12 02:16:15'),
(19, 2, 'admin', 'shapppp', '2026-03-30 08:10:21'),
(20, 2, 'siswa', 'yesss', '2026-03-30 08:10:35'),
(21, 2, 'admin', 'ikiiii ikiiii', '2026-04-02 01:57:39'),
(22, 0, 'siswa', 'haiii bosss', '2026-04-06 01:57:12'),
(23, 0, 'siswa', 'boss sehatttt?????', '2026-04-06 04:08:18'),
(24, 0, 'admin', 'alhamdulillah', '2026-04-10 19:13:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(255) NOT NULL,
  `email` text NOT NULL,
  `nama` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` int(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `email`, `nama`, `username`, `password`, `role`) VALUES
(0, 'masiki@gmail.com', 'Mas ikiii', 'kate kateline', 54321, 'siswa'),
(1, 'hafid@gmail.com', 'pa hafiddd', 'Pa 4fidd', 123123, 'admin'),
(2, 'ikidasep@gmail.com', 'mangdasep', 'dasepp', 12345, 'siswa'),
(3, 'saep@gmail.com', 'Saepudin abdullah', 'aep', 0, 'siswa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `aspirasi`
--
ALTER TABLE `aspirasi`
  ADD PRIMARY KEY (`id_aspirasi`);

--
-- Indeks untuk tabel `data_aspirasi`
--
ALTER TABLE `data_aspirasi`
  ADD PRIMARY KEY (`id_aspirasi`);

--
-- Indeks untuk tabel `history_admin`
--
ALTER TABLE `history_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `aspirasi`
--
ALTER TABLE `aspirasi`
  MODIFY `id_aspirasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `data_aspirasi`
--
ALTER TABLE `data_aspirasi`
  MODIFY `id_aspirasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `history_admin`
--
ALTER TABLE `history_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
