-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 09 Jan 2026 pada 08.45
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `peminjaman_ruangan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ruangan` enum('H 1 Gallery','H 1 Meeting Room','H 7 Auditorium') NOT NULL,
  `tanggal_peminjaman` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `keperluan` text NOT NULL,
  `surat_peminjaman` varchar(255) NOT NULL,
  `status` enum('proses','disetujui','ditolak','dibatalkan') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `user_id`, `ruangan`, `tanggal_peminjaman`, `jam_mulai`, `jam_selesai`, `keperluan`, `surat_peminjaman`, `status`, `created_at`) VALUES
(3, 4, 'H 7 Auditorium', '2026-02-25', '15:00:00', '20:00:00', 'rapat\r\n', '1767758314_Layout_Beyond_the_Limits.pdf', 'dibatalkan', '2026-01-07 03:58:34'),
(4, 5, 'H 1 Gallery', '2026-12-06', '07:00:00', '08:00:00', 'adalah pokoknya', '1767759640_Layout_Beyond_the_Limits.pdf', 'dibatalkan', '2026-01-07 04:20:40'),
(5, 6, 'H 7 Auditorium', '2026-01-26', '15:00:00', '20:00:00', 'rapat', '1767789932_Layout_Beyond_the_Limits.pdf', 'disetujui', '2026-01-07 12:45:32'),
(6, 6, 'H 1 Gallery', '2026-01-20', '15:00:00', '20:00:00', 'abc\r\n', '1767799166_Tugas_3_Kategori_MC_Priyatama.pdf', 'disetujui', '2026-01-07 15:19:26'),
(7, 7, 'H 7 Auditorium', '2026-01-27', '10:00:00', '14:00:00', 'Kerja kelompok', '1767876191_CamScanner_08-01-2026_17.42.pdf', 'dibatalkan', '2026-01-08 12:43:11'),
(8, 6, 'H 1 Meeting Room', '2026-01-31', '10:00:00', '12:00:00', 'seminar\r\n', '1767883972_CamScanner_08-01-2026_17.42.pdf', 'disetujui', '2026-01-08 14:52:52'),
(9, 6, 'H 7 Auditorium', '2026-01-10', '12:00:00', '14:00:00', 'nobar\r\n', '1767884017_Layout_Beyond_the_Limits.pdf', 'ditolak', '2026-01-08 14:53:37'),
(14, 8, 'H 1 Gallery', '2026-01-10', '15:00:00', '18:00:00', 'Latihan dance', '1767887342_Konsep_BS_2026_-_Rundown_plan_A_1__1_.pdf', 'disetujui', '2026-01-08 15:49:02'),
(15, 8, 'H 1 Gallery', '2026-01-15', '17:00:00', '19:00:00', 'Latihan', '1767928108_Konsep_BS_2026_-_Rundown_plan_A_1__1_.pdf', 'dibatalkan', '2026-01-09 03:08:28'),
(16, 9, 'H 1 Gallery', '2026-01-19', '12:00:00', '14:00:00', 'Kerja kelompok', '1767937248_Konsep_BS_2026_-_Rundown_plan_A_1__1_.pdf', 'disetujui', '2026-01-09 05:40:48'),
(17, 9, 'H 7 Auditorium', '2026-01-19', '12:00:00', '14:00:00', 'rapat', '1767937374_Konsep_BS_2026_-_Rundown_plan_A_1__1_.pdf', 'dibatalkan', '2026-01-09 05:42:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ruangan`
--

CREATE TABLE `ruangan` (
  `id` int(11) NOT NULL,
  `kode_ruangan` varchar(20) NOT NULL,
  `nama_ruangan` varchar(100) NOT NULL,
  `gedung` varchar(50) NOT NULL,
  `lantai` varchar(10) DEFAULT NULL,
  `kapasitas` int(11) DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `status` enum('tersedia','dipinjam','dalam_perbaikan') DEFAULT 'tersedia',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('mahasiswa','admin') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nim`, `nama`, `password`, `role`, `created_at`) VALUES
(2, 'admin', 'Clarissa', '$2y$10$U/OehCoKgG184pnYm6655.urxW/fXaOUhvf2Z1JDstUFyvnZm/bja', 'mahasiswa', '2026-01-06 08:34:05'),
(4, 'A12.2024.07222', 'alin', '$2y$10$cXJJmnEjv3f9iDL4E8.cWexDuguKd.Ei/GfhPJEAKb1b/fmICg8Re', 'mahasiswa', '2026-01-06 12:04:16'),
(6, 'A11.2023.15407', 'Prasetyo Bayu', '$2y$10$RRmTAo05sJIyBv6WRjbnfe5GsrJopODry8Efkl3dOYPsTfPPDTXlW', 'mahasiswa', '2026-01-07 12:44:28'),
(8, '1234', 'Hana', '$2y$10$zbHdthpPEE77CJnaQt6/een1s1WyDpWccD6DkkLplCVVJm/eTNyFm', 'mahasiswa', '2026-01-08 15:31:12'),
(9, 'A12.2024.07213', 'Clarissa Adriana', '$2y$10$pMoj.Q77Qim3sZ32lBkjTeeNvLhvgrFlUOxV1EjflRisXdMPsBRwS', 'mahasiswa', '2026-01-09 05:39:01');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_ruangan` (`kode_ruangan`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `ruangan`
--
ALTER TABLE `ruangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
