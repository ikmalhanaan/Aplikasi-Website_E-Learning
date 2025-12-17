-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Agu 2025 pada 06.53
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_elearning`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_jenjang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`id_guru`, `id_user`, `id_jenjang`) VALUES
(1, 2, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenjang`
--

CREATE TABLE `jenjang` (
  `id_jenjang` int(11) NOT NULL,
  `nama_jenjang` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenjang`
--

INSERT INTO `jenjang` (`id_jenjang`, `nama_jenjang`) VALUES
(1, 'SD'),
(2, 'SMP'),
(3, 'SMA/SMK');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id_mapel` int(11) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id_mapel`, `nama_mapel`) VALUES
(1, 'Matematika'),
(2, 'Bahasa Indonesia'),
(3, 'Bahasa Inggris'),
(4, 'IPA'),
(5, 'IPS'),
(6, 'Fisika'),
(7, 'Kimia'),
(8, 'Biologi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `materi`
--

CREATE TABLE `materi` (
  `id_materi` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `id_jenjang` int(11) NOT NULL,
  `judul_materi` varchar(255) NOT NULL,
  `deskripsi_materi` text DEFAULT NULL,
  `link_video` varchar(255) DEFAULT NULL,
  `file_materi` varchar(255) DEFAULT NULL,
  `tgl_upload` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `materi`
--

INSERT INTO `materi` (`id_materi`, `id_guru`, `id_mapel`, `id_jenjang`, `judul_materi`, `deskripsi_materi`, `link_video`, `file_materi`, `tgl_upload`) VALUES
(1, 1, 1, 1, 'Belajar menghitung', 'Bilangan Cacah 0 Sampai 20\r\nBilangan cacah merupakan bilangan yang selalu dimulai dengan angka 0 sampai dengan bilangan selanjutnya (tidak terhingga). Dilansir dari buku Memahami Bilangan Bulat, penerbit Mutiara Aksara (2021) berikut ini contoh soal bilangan cacah 0 sampai 20:\r\n\r\n1. 15. Tulislah nama dari bilangan di atas!\r\n\r\nJawaban: lima belas\r\n\r\n2. Delapan belas. Tulislah dalam bentuk angkanya!\r\n\r\nJawaban: 18\r\n\r\n3. Dua belas. Tulislah dalam bentuk angkanya!\r\n\r\nJawaban: 12\r\n\r\nPenjumlahan Pengurangan Bilangan Sampai 20\r\nSetelah mengetahui apa itu bilangan cacah, selanjutnya Si Kecil akan mengenal penjumlahan dan pengurangan bilangan yang dikutip dari buku Ensiklopedia Matematika Operasi Hitung Penjumlahan dan Pengurangan Bilangan Cacah, penerbit Yatagan (2020).\r\n\r\na. Penjumlahan\r\n\r\nPenjumlahan dilakukan dengan menambahkan suatu bilangan dengan bilangan lainnya menjadi suatu bilangan yang disebut dengan jumlah. Contohnya (10 + 5 = 15). \r\n\r\nb. Pengurangan\r\n\r\nSebaliknya, pengurangan dilakukan dengan mengeluarkan beberapa angka dari suatu bilangan dengan bilangan lain. Contohnya (8 - 5 = 3). \r\n\r\nAdapun berikut ini contoh soal mengenai penjumlahan dan pengurangan bilangan:\r\n\r\n1. 15 + 3 = ...\r\n\r\nJawaban: 15 + 3 = 18\r\n\r\n2. 12 - 5 = ...\r\n\r\nJawaban: 12 - 5 = 7\r\n\r\n3. 5 + 4 - 8 = ...\r\n\r\nJawaban: 5 + 4 - 8 = 1\r\n\r\nPengenalan Satuan Waktu dan Panjang\r\nDalam matematika dasar, Si Kecil akan mulai mengetahui tentang satuan waktu dan panjang. Satuan waktu sendiri yaitu, jam, menit, dan detik.\r\n\r\nSedangkan, satuan panjang sendiri yaitu, kilometer (km), hektometer (hm), dekameter (dam), meter (m), desimeter (dm), centimeter (cm), dan milimeter (mm). Adapun berikut ini contoh soal yang dilansir dari buku Patas Matematika SD, penerbit Puspa Swara (2007):  \r\n\r\n1. 1 km = ... m\r\n\r\nJawaban: 1 km = 1.000 m \r\n\r\n2. 2 km = ... cm \r\n\r\nJawaban:\r\n\r\n1 km = 100.000 cm \r\n2 km = 200.000 cm \r\n\r\n3. 1 jam = ... menit \r\n\r\nJawaban: 1 jam = 60 menit\r\n\r\nBangun Ruang\r\nBangun ruang merupakan bangun geometri yang memiliki sisi (ruang). Contoh dari bangun ruang yang dapat dilihat oleh Si Kecil di rumah adalah lemari.\r\n\r\nLemari merupakan salah satu benda yang berbentuk balok. Adapun berikut ini contoh soal yang dikutip dari buku Intisari Sakti Matematika SD/Mi Kelas 3,4,5,6, penerbit Jakarta Padi (2013):\r\n\r\n1. Ada berapa sisi pada balok?\r\n\r\nJawaban: 6 sisi\r\n\r\n2. Berapa jumlah titik sudut balok?\r\n\r\nJawaban: 8 titik sudut \r\n\r\n3. Berapa jumlah rusuk balok? \r\n\r\nJawaban: 12 rusuk', 'https://youtu.be/PKkX53tmlS8?si=CkaOrxb6dPGB3xm4', '1754222509_1754180104_12_IkmalHanaanZikri_DesainGrafis.docx', '2025-08-03 00:15:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `quiz`
--

CREATE TABLE `quiz` (
  `id_quiz` int(11) NOT NULL,
  `id_guru` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `judul_quiz` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tgl_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `quiz`
--

INSERT INTO `quiz` (`id_quiz`, `id_guru`, `id_mapel`, `judul_quiz`, `deskripsi`, `tgl_dibuat`) VALUES
(1, 1, 1, 'Belajar menghitung', 'Soal 1\r\nHasil dari:\r\n72 ÷ 8 + 6 × 2 = ...\r\n\r\nSoal 2\r\nHasil dari:\r\n15 + 3 × (6 − 2) = ...\r\n\r\nSoal 3\r\nBerapa hasil dari:\r\n144 ÷ (12 − 4) = ...\r\n\r\nSoal 4\r\nJika Ani membeli 3 buku seharga Rp12.000 per buku dan 2 pensil seharga Rp3.000 per pensil, maka total uang yang dikeluarkan Ani adalah ...\r\n\r\nSoal 5\r\nHasil dari:\r\n(25 − 10) × 4 + 6 = ...', '2025-08-03 00:52:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `quiz_hasil`
--

CREATE TABLE `quiz_hasil` (
  `id_hasil` int(11) NOT NULL,
  `id_quiz` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `total_skor` int(11) NOT NULL,
  `tgl_pengerjaan` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `quiz_hasil`
--

INSERT INTO `quiz_hasil` (`id_hasil`, `id_quiz`, `id_siswa`, `total_skor`, `tgl_pengerjaan`) VALUES
(1, 1, 5, 100, '2025-08-04 01:22:48'),
(2, 1, 5, 100, '2025-08-04 01:23:14'),
(3, 1, 5, 100, '2025-08-04 01:25:00'),
(4, 1, 5, 100, '2025-08-04 01:28:54'),
(5, 1, 5, 100, '2025-08-04 01:31:48'),
(6, 1, 5, 100, '2025-08-04 06:03:38'),
(7, 1, 5, 100, '2025-08-04 06:29:41'),
(8, 1, 5, 100, '2025-08-04 06:31:34'),
(9, 1, 5, 100, '2025-08-04 06:33:39'),
(10, 1, 5, 100, '2025-08-04 06:33:47'),
(11, 1, 5, 100, '2025-08-04 06:33:54'),
(12, 1, 5, 100, '2025-08-04 06:33:59'),
(13, 1, 5, 200, '2025-08-04 06:36:59'),
(14, 1, 5, 200, '2025-08-04 06:37:16'),
(15, 1, 5, 20, '2025-08-04 06:40:41'),
(16, 1, 5, 20, '2025-08-04 06:40:41'),
(17, 1, 5, 10, '2025-08-04 06:40:48'),
(18, 1, 5, 20, '2025-08-04 06:52:54'),
(19, 1, 5, 20, '2025-08-04 07:01:13'),
(20, 1, 5, 20, '2025-08-04 07:01:37'),
(21, 1, 5, 20, '2025-08-04 07:03:54'),
(22, 1, 5, 20, '2025-08-04 07:04:29'),
(23, 1, 5, 20, '2025-08-04 07:04:40'),
(24, 1, 5, 10, '2025-08-04 07:07:57'),
(25, 1, 5, 20, '2025-08-04 09:07:20'),
(26, 1, 5, 20, '2025-08-04 09:07:27'),
(27, 1, 5, 20, '2025-08-04 09:32:03'),
(28, 1, 5, 20, '2025-08-04 11:35:44'),
(29, 1, 5, 20, '2025-08-06 18:25:25'),
(30, 1, 5, 10, '2025-08-06 18:52:18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `quiz_soal`
--

CREATE TABLE `quiz_soal` (
  `id_soal` int(11) NOT NULL,
  `id_quiz` int(11) NOT NULL,
  `pertanyaan` text NOT NULL,
  `opsi_a` text NOT NULL,
  `opsi_b` text NOT NULL,
  `opsi_c` text NOT NULL,
  `opsi_d` text NOT NULL,
  `jawaban_benar` enum('A','B','C','D') NOT NULL,
  `skor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `quiz_soal`
--

INSERT INTO `quiz_soal` (`id_soal`, `id_quiz`, `pertanyaan`, `opsi_a`, `opsi_b`, `opsi_c`, `opsi_d`, `jawaban_benar`, `skor`) VALUES
(1, 1, 'Hasil dari:\r\n72 ÷ 8 + 6 × 2 = ...', '21', '20', '18', '17', 'A', 10),
(2, 1, 'Berapakah hasil dari 275 + 468', '743', '753', '733', '745', 'A', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `id_jenjang` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id_siswa`, `nama_lengkap`, `username`, `password`, `email`, `id_jenjang`) VALUES
(1, 'Ikmal Hanaan Zikri', 'ikmal', '$2y$10$pn.BmQ8xiuh14if1HTIrFuJR5Dtv/AQGJt/rYtLJZ1gyHFO8iQZQK', 'ikmalhanaanz31@gmail.com', 2),
(4, 'Ikmal Hanaan', 'kamal', '$2y$10$8JzFM1Mljm68m9HEAG3L6ulcaLigCXb8aPWi/YlBVEnWwiCqwJv0C', 'kamal@gmail.com', 1),
(5, 'tes', 'tes123', '$2y$10$JukYZUo2rv9FmjE44DjGvefIQ6mdn7LJtbM2MQWzsNhWUIjS6Pwk2', 'tes@gmail.com', 1),
(16, 'rasi bintang', 'rasi', '$2y$10$1NLhBHbcnRHutYt/K55HmO3G4BwSGDOduftIyToY1kBOAXpRFcySe', 'kamalkai@gmail.com', 1),
(17, 'Zidan', 'Zidan', '$2y$10$zEfMSTK/6XxyeK3JCllPsOFTobiWapSkdEW5c2LvLnWf/2kTxhsMq', 'zidan@gmail.com', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','guru') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `level`) VALUES
(1, 'Administrator Web', 'admin', '$2y$10$EZIVV9ZgEUF/0./1TpjbMOgLbZ.O1A8wBTvk5fx3gjgrLg5aqp9w6', 'admin'),
(2, 'Ikmal Hanaan Zikri', 'Ikmal Hanaan Zikri', '$2y$10$RlBrKInL.QIvMM6270.9EuXSNHYSmI3PT/qE9BPqTc7LLEK2v2KSa', 'guru');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id_guru`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_jenjang` (`id_jenjang`);

--
-- Indeks untuk tabel `jenjang`
--
ALTER TABLE `jenjang`
  ADD PRIMARY KEY (`id_jenjang`);

--
-- Indeks untuk tabel `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id_mapel`);

--
-- Indeks untuk tabel `materi`
--
ALTER TABLE `materi`
  ADD PRIMARY KEY (`id_materi`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_mapel` (`id_mapel`),
  ADD KEY `id_jenjang` (`id_jenjang`);

--
-- Indeks untuk tabel `quiz`
--
ALTER TABLE `quiz`
  ADD PRIMARY KEY (`id_quiz`),
  ADD KEY `id_guru` (`id_guru`),
  ADD KEY `id_mapel` (`id_mapel`);

--
-- Indeks untuk tabel `quiz_hasil`
--
ALTER TABLE `quiz_hasil`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_quiz` (`id_quiz`),
  ADD KEY `id_siswa` (`id_siswa`);

--
-- Indeks untuk tabel `quiz_soal`
--
ALTER TABLE `quiz_soal`
  ADD PRIMARY KEY (`id_soal`),
  ADD KEY `id_quiz` (`id_quiz`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id_siswa`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `id_jenjang` (`id_jenjang`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `id_guru` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `jenjang`
--
ALTER TABLE `jenjang`
  MODIFY `id_jenjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id_mapel` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `materi`
--
ALTER TABLE `materi`
  MODIFY `id_materi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `quiz`
--
ALTER TABLE `quiz`
  MODIFY `id_quiz` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `quiz_hasil`
--
ALTER TABLE `quiz_hasil`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `quiz_soal`
--
ALTER TABLE `quiz_soal`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id_siswa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `guru_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  ADD CONSTRAINT `guru_ibfk_2` FOREIGN KEY (`id_jenjang`) REFERENCES `jenjang` (`id_jenjang`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `materi`
--
ALTER TABLE `materi`
  ADD CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE CASCADE,
  ADD CONSTRAINT `materi_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE,
  ADD CONSTRAINT `materi_ibfk_3` FOREIGN KEY (`id_jenjang`) REFERENCES `jenjang` (`id_jenjang`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `quiz`
--
ALTER TABLE `quiz`
  ADD CONSTRAINT `quiz_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `quiz_hasil`
--
ALTER TABLE `quiz_hasil`
  ADD CONSTRAINT `quiz_hasil_ibfk_1` FOREIGN KEY (`id_quiz`) REFERENCES `quiz` (`id_quiz`) ON DELETE CASCADE,
  ADD CONSTRAINT `quiz_hasil_ibfk_2` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `quiz_soal`
--
ALTER TABLE `quiz_soal`
  ADD CONSTRAINT `quiz_soal_ibfk_1` FOREIGN KEY (`id_quiz`) REFERENCES `quiz` (`id_quiz`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_jenjang`) REFERENCES `jenjang` (`id_jenjang`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
