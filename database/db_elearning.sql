-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2026 at 04:13 PM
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
-- Hapus tabel lama agar impor ulang tidak memunculkan "Table already exists"
--
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `pengumpulan_tugas`;
DROP TABLE IF EXISTS `kelas_siswa`;
DROP TABLE IF EXISTS `materi`;
DROP TABLE IF EXISTS `tugas`;
DROP TABLE IF EXISTS `mapel`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

--
-- Database: `db_elearning`
--

-- --------------------------------------------------------

--
-- Table structure for table `kelas_siswa`
--

CREATE TABLE `kelas_siswa` (
  `id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas_siswa`
--


-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id` int(11) NOT NULL,
  `pengajar_id` int(11) NOT NULL,
  `kode_mapel` varchar(30) NOT NULL DEFAULT 'UMUM-101',
  `kode_kelas` varchar(20) NOT NULL,
  `nama_mapel` varchar(150) NOT NULL,
  `kategori` varchar(50) DEFAULT 'web',
  `tingkat` varchar(50) DEFAULT 'Tingkat Dasar',
  `deskripsi` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT 'course-web.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mapel`
--


-- --------------------------------------------------------

--
-- Table structure for table `materi`
--

CREATE TABLE `materi` (
  `id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `tipe` enum('dokumen','video','tautan') DEFAULT 'dokumen',
  `konten` text DEFAULT NULL,
  `file_atau_url` varchar(255) DEFAULT NULL,
  `durasi` varchar(30) DEFAULT '15 Menit',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `materi`
--


-- --------------------------------------------------------

--
-- Table structure for table `pengumpulan_tugas`
--

CREATE TABLE `pengumpulan_tugas` (
  `id` int(11) NOT NULL,
  `tugas_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `file_jawaban` varchar(255) NOT NULL,
  `catatan_siswa` text DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL,
  `feedback_pengajar` text DEFAULT NULL,
  `status` enum('menunggu','dinilai') DEFAULT 'menunggu',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tugas`
--

CREATE TABLE `tugas` (
  `id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `file_lampiran` varchar(255) DEFAULT NULL,
  `deadline` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tugas`
--


-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('pengajar','siswa') NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `verification_token` varchar(64) DEFAULT NULL,
  `verification_expires_at` datetime DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'avatar-siswa.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--


--
-- Indexes for dumped tables
--

--
-- Indexes for table `kelas_siswa`
--
ALTER TABLE `kelas_siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_enrollment` (`mapel_id`,`siswa_id`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kelas` (`kode_kelas`),
  ADD KEY `pengajar_id` (`pengajar_id`);

--
-- Indexes for table `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mapel_id` (`mapel_id`);

--
-- Indexes for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_submission` (`tugas_id`,`siswa_id`),
  ADD KEY `siswa_id` (`siswa_id`);

--
-- Indexes for table `tugas`
--
ALTER TABLE `tugas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mapel_id` (`mapel_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kelas_siswa`
--
ALTER TABLE `kelas_siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `materi`
--
ALTER TABLE `materi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tugas`
--
ALTER TABLE `tugas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kelas_siswa`
--
ALTER TABLE `kelas_siswa`
  ADD CONSTRAINT `kelas_siswa_ibfk_1` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `kelas_siswa_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mapel`
--
ALTER TABLE `mapel`
  ADD CONSTRAINT `mapel_ibfk_1` FOREIGN KEY (`pengajar_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pengumpulan_tugas`
--
ALTER TABLE `pengumpulan_tugas`
  ADD CONSTRAINT `pengumpulan_tugas_ibfk_1` FOREIGN KEY (`tugas_id`) REFERENCES `tugas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pengumpulan_tugas_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tugas`
--
ALTER TABLE `tugas`
  ADD CONSTRAINT `tugas_ibfk_1` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE;

-- =====================================================================
-- DATA SIMULASI LENGKAP (27 BARIS) — KONDISI AKHIR SETELAH BAB IV
-- =====================================================================
-- Berkas ini memakai skema DDL yang sama dengan db_elearning.sql, tetapi
-- seluruh tabel sudah terisi sehingga setiap query pada Bab IV dapat
-- direproduksi persis seperti angka yang ditulis di laporan:
--   users 6 + mapel 2 + kelas_siswa 6 + materi 5 + tugas 3 +
--   pengumpulan_tugas 5 = 27 baris.
-- Hash bcrypt diambil apa adanya dari ekspor asli aplikasi sehingga
-- password_verify() tetap bekerja (sandi contoh: "password").
-- Data sudah memuat hasil empat perintah UPDATE pada Kode 4.9:
--   1) verifikasi akun Ryou Yamada, 2) judul & durasi materi 1 (Revisi),
--   3) penilaian pengumpulan id 3 (nilai 90, dinilai),
--   4) revisi berkas jawaban Ryou Yamada (id 5).
-- Catatan: nama 'Ryou  Yamada' pada ekspor asli (spasi ganda) dirapikan
-- menjadi 'Ryou Yamada', dan deskripsi tugas id 4 dilengkapi dari
-- 'berupa pdf' menjadi kalimat yang dipakai pada Kode 4.7.
-- =====================================================================

--
-- Data tabel `users` (6 baris)
--
INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `is_verified`, `verification_token`, `verification_expires_at`, `verified_at`, `avatar`, `created_at`) VALUES
(1, 'Koro Sensei', 'koro@edulearn.example', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pengajar', 1, NULL, NULL, '2026-12-23 14:30:58', 'avatar-guru.png', '2026-12-13 05:16:17'),
(2, 'Futaba Rio', 'futaba@edulearn.example', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'siswa', 1, NULL, NULL, '2026-12-23 14:30:58', 'avatar-siswa.png', '2026-12-13 05:16:17'),
(3, 'Makinohara Shoko', 'shoko@edulearn.example', '$2y$10$8PanUMzQ4ukR/RW/Vo6ZyObzWwvBRq6e44xe8URxLLYtNPCK3UX5i', 'siswa', 1, NULL, NULL, '2026-12-23 14:30:58', 'avatar-siswa.png', '2026-12-15 02:55:55'),
(6, 'Ryou Yamada', 'yamada@edulearn.example', '$2y$10$E.GpJC3CmFT4uZTuS9dbW.EsEDXM5LfAZYMtLMulKS3drbCgmfQZW', 'siswa', 1, NULL, NULL, '2026-12-24 19:56:26', 'avatar-siswa.png', '2026-12-24 12:56:26'),
(7, 'Andalucia Gigi', 'gigi@edulearn.example', '$2y$10$att6vEbU0ktrVxQ6Ftk/rO9wuSvm/6Qtx1wr0tt3rra.iWqcv19IO', 'siswa', 1, NULL, NULL, '2026-12-24 19:58:25', 'avatar-siswa.png', '2026-12-24 12:58:25'),
(8, 'Ayase Saki', 'saki@edulearn.example', '$2y$10$swUuZ/OcivHM6xRR9I/lj.4RFUtgbbtOB1M8RgZlVBrzLFn9v3x3q', 'siswa', 1, NULL, NULL, '2026-12-24 20:01:02', 'avatar-siswa.png', '2026-12-24 13:01:02');

--
-- Data tabel `mapel` (2 baris)
--
INSERT INTO `mapel` (`id`, `pengajar_id`, `kode_mapel`, `kode_kelas`, `nama_mapel`, `kategori`, `tingkat`, `deskripsi`, `thumbnail`, `created_at`) VALUES
(1, 1, 'WEB-101', 'WEB-101A', 'Pemrograman Web Native HTML, CSS & PHP', 'web', 'Tingkat Dasar', 'Membangun aplikasi web dinamis dari dasar menggunakan HTML, CSS, PHP Native, dan MySQL.', 'course-web.png', '2026-12-13 05:16:17'),
(2, 1, 'DB-102', 'DBS-202B', 'Perancangan Basis Data & Query MySQL', 'db', 'Tingkat Dasar', 'Mempelajari normalisasi tabel, relasi antar tabel, serta perintah SELECT, INSERT, UPDATE, DELETE, dan JOIN.', 'course-db.png', '2026-12-13 05:16:17');

--
-- Data tabel `kelas_siswa` (6 baris)
--
INSERT INTO `kelas_siswa` (`id`, `mapel_id`, `siswa_id`, `joined_at`) VALUES
(2, 2, 2, '2026-12-16 13:14:18'),
(3, 2, 3, '2026-12-24 08:06:47'),
(4, 1, 2, '2026-12-18 09:00:00'),
(5, 1, 6, '2026-12-20 09:05:00'),
(6, 1, 7, '2026-12-20 09:10:00'),
(7, 2, 8, '2026-12-21 10:15:00');

--
-- Data tabel `materi` (5 baris)
--
INSERT INTO `materi` (`id`, `mapel_id`, `judul`, `tipe`, `konten`, `file_atau_url`, `durasi`, `created_at`) VALUES
(1, 1, 'Pengenalan Struktur MVC PHP Native (Revisi)', 'dokumen', 'Memahami pemisahan antara Model, View, dan Controller agar kode mudah dikelola.', NULL, '25 Menit', '2026-12-13 05:16:17'),
(2, 2, 'Dasar Relasi Tabel & Foreign Key', 'dokumen', 'Cara menghubungkan tabel induk dan tabel anak di MySQL.', 'uploads/materi/materi_1797426827_f7fccd28.jpg', '25 Menit', '2026-12-13 05:16:17'),
(3, 1, 'Dasar HTML & Struktur Dokumen', 'dokumen', 'Tag dasar HTML, struktur head dan body, serta pembuatan tabel dan formulir.', 'uploads/materi/materi_html_dasar.pdf', '30 Menit', '2026-12-20 09:20:00'),
(4, 1, 'Video Pengenalan PHP Dasar', 'video', 'Variabel, tipe data, percabangan, dan perulangan pada PHP.', 'https://www.youtube.com/watch?v=OK_JCtrrv-c', '18 Menit', '2026-12-20 09:25:00'),
(5, 2, 'Normalisasi 1NF hingga 3NF', 'dokumen', 'Langkah dekomposisi tabel dari bentuk tidak normal hingga bentuk normal ketiga.', 'uploads/materi/materi_normalisasi.pdf', '35 Menit', '2026-12-21 10:30:00');

--
-- Data tabel `tugas` (3 baris)
--
INSERT INTO `tugas` (`id`, `mapel_id`, `judul`, `deskripsi`, `file_lampiran`, `deadline`, `created_at`) VALUES
(4, 2, 'Latihan Query JOIN MySQL', 'Kerjakan 10 soal JOIN dan kumpulkan dalam bentuk PDF.', NULL, '2026-12-24 15:11:00', '2026-12-24 08:12:00'),
(5, 1, 'Tugas 1: Membuat Form Login HTML', 'Buat form login dengan validasi HTML5 dan CSS sederhana.', NULL, '2026-12-20 23:59:00', '2026-12-20 09:30:00'),
(6, 2, 'Latihan Normalisasi Tabel', 'Normalisasi tabel nilai mahasiswa hingga 3NF beserta penjelasannya.', NULL, '2026-12-28 23:59:00', '2026-12-21 10:40:00');

--
-- Data tabel `pengumpulan_tugas` (5 baris)
--
INSERT INTO `pengumpulan_tugas` (`id`, `tugas_id`, `siswa_id`, `file_jawaban`, `catatan_siswa`, `nilai`, `feedback_pengajar`, `status`, `submitted_at`) VALUES
(1, 4, 2, 'uploads/jawaban/jawaban_join_futaba.pdf', 'Sudah saya kerjakan seluruh soal, nomor 7 memakai LEFT JOIN.', 92, 'Sangat baik, penjelasan JOIN lengkap dan rapi.', 'dinilai', '2026-12-22 10:12:00'),
(2, 4, 3, 'uploads/jawaban/jawaban_join_shoko.pdf', 'Nomor 9 belum yakin, mohon koreksi.', 85, 'Jawaban benar, perhatikan penggunaan alias tabel.', 'dinilai', '2026-12-22 11:40:00'),
(3, 4, 8, 'uploads/jawaban/jawaban_join_saki.pdf', 'Mengumpulkan tepat waktu sebelum deadline.', 90, 'Jawaban lengkap, tambahkan screenshot hasil query.', 'dinilai', '2026-12-24 09:30:00'),
(4, 5, 2, 'uploads/jawaban/jawaban_formlogin_futaba.pdf', 'Form login sudah responsif di mobile.', 88, 'Struktur HTML baik, tambahkan atribut required.', 'dinilai', '2026-12-19 20:05:00'),
(5, 5, 6, 'uploads/jawaban/jawaban_formlogin_ryou_revisi.pdf', 'Revisi: menambahkan atribut required pada input.', NULL, NULL, 'menunggu', '2026-12-24 20:12:00');

--
-- Verifikasi jumlah baris (harus 6, 2, 6, 5, 3, 5)
--
SELECT 'users' AS tabel, COUNT(*) AS jumlah FROM `users`
UNION ALL SELECT 'mapel',             COUNT(*) FROM `mapel`
UNION ALL SELECT 'kelas_siswa',       COUNT(*) FROM `kelas_siswa`
UNION ALL SELECT 'materi',            COUNT(*) FROM `materi`
UNION ALL SELECT 'tugas',             COUNT(*) FROM `tugas`
UNION ALL SELECT 'pengumpulan_tugas', COUNT(*) FROM `pengumpulan_tugas`;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;