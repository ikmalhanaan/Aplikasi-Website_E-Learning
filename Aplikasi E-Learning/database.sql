-- Membuat Database
CREATE DATABASE IF NOT EXISTS db_elearning;
USE db_elearning;

--
-- Struktur Tabel `jenjang`
--
CREATE TABLE `jenjang` (
  `id_jenjang` int(11) NOT NULL AUTO_INCREMENT,
  `nama_jenjang` varchar(50) NOT NULL,
  PRIMARY KEY (`id_jenjang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Data awal untuk tabel `jenjang`
--
INSERT INTO `jenjang` (`id_jenjang`, `nama_jenjang`) VALUES
(1, 'SD'),
(2, 'SMP'),
(3, 'SMA/SMK');

--
-- Struktur Tabel `users`
-- (Untuk Admin dan Guru)
--
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` enum('admin','guru') NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Data awal untuk tabel `users`
-- Passwordnya adalah 'admin123', di-hash menggunakan password_hash() PHP
--
INSERT INTO `users` (`id_user`, `nama_lengkap`, `username`, `password`, `level`) VALUES
(1, 'Administrator Web', 'admin', '$2y$10$wOKiB1Lm1F5pDUVE9prAWeFR2evkE8Sg4LqY9Nl23yWbXwWJbXz1.', 'admin');

--
-- Struktur Tabel `guru`
--
CREATE TABLE `guru` (
  `id_guru` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `id_jenjang` int(11) NOT NULL,
  PRIMARY KEY (`id_guru`),
  KEY `id_user` (`id_user`),
  KEY `id_jenjang` (`id_jenjang`),
  CONSTRAINT `guru_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `guru_ibfk_2` FOREIGN KEY (`id_jenjang`) REFERENCES `jenjang` (`id_jenjang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Struktur Tabel `siswa`
--
CREATE TABLE `siswa` (
  `id_siswa` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `id_jenjang` int(11) NOT NULL,
  PRIMARY KEY (`id_siswa`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `id_jenjang` (`id_jenjang`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`id_jenjang`) REFERENCES `jenjang` (`id_jenjang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Struktur Tabel `mata_pelajaran`
--
CREATE TABLE `mata_pelajaran` (
  `id_mapel` int(11) NOT NULL AUTO_INCREMENT,
  `nama_mapel` varchar(100) NOT NULL,
  PRIMARY KEY (`id_mapel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Data awal untuk `mata_pelajaran`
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

--
-- Struktur Tabel `materi`
--
CREATE TABLE `materi` (
  `id_materi` int(11) NOT NULL AUTO_INCREMENT,
  `id_guru` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `id_jenjang` int(11) NOT NULL,
  `judul_materi` varchar(255) NOT NULL,
  `deskripsi_materi` text DEFAULT NULL,
  `link_video` varchar(255) DEFAULT NULL,
  `file_materi` varchar(255) DEFAULT NULL,
  `tgl_upload` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_materi`),
  KEY `id_guru` (`id_guru`),
  KEY `id_mapel` (`id_mapel`),
  KEY `id_jenjang` (`id_jenjang`),
  CONSTRAINT `materi_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE CASCADE,
  CONSTRAINT `materi_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE,
  CONSTRAINT `materi_ibfk_3` FOREIGN KEY (`id_jenjang`) REFERENCES `jenjang` (`id_jenjang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Struktur Tabel `quiz`
--
CREATE TABLE `quiz` (
  `id_quiz` int(11) NOT NULL AUTO_INCREMENT,
  `id_guru` int(11) NOT NULL,
  `id_mapel` int(11) NOT NULL,
  `judul_quiz` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `tgl_dibuat` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_quiz`),
  KEY `id_guru` (`id_guru`),
  KEY `id_mapel` (`id_mapel`),
  CONSTRAINT `quiz_ibfk_1` FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`) ON DELETE CASCADE,
  CONSTRAINT `quiz_ibfk_2` FOREIGN KEY (`id_mapel`) REFERENCES `mata_pelajaran` (`id_mapel`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Struktur Tabel `quiz_soal`
--
CREATE TABLE `quiz_soal` (
  `id_soal` int(11) NOT NULL AUTO_INCREMENT,
  `id_quiz` int(11) NOT NULL,
  `pertanyaan` text NOT NULL,
  `opsi_a` text NOT NULL,
  `opsi_b` text NOT NULL,
  `opsi_c` text NOT NULL,
  `opsi_d` text NOT NULL,
  `jawaban_benar` enum('A','B','C','D') NOT NULL,
  `skor` int(11) NOT NULL,
  PRIMARY KEY (`id_soal`),
  KEY `id_quiz` (`id_quiz`),
  CONSTRAINT `quiz_soal_ibfk_1` FOREIGN KEY (`id_quiz`) REFERENCES `quiz` (`id_quiz`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Struktur Tabel `quiz_hasil`
--
CREATE TABLE `quiz_hasil` (
  `id_hasil` int(11) NOT NULL AUTO_INCREMENT,
  `id_quiz` int(11) NOT NULL,
  `id_siswa` int(11) NOT NULL,
  `total_skor` int(11) NOT NULL,
  `tgl_pengerjaan` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_hasil`),
  KEY `id_quiz` (`id_quiz`),
  KEY `id_siswa` (`id_siswa`),
  CONSTRAINT `quiz_hasil_ibfk_1` FOREIGN KEY (`id_quiz`) REFERENCES `quiz` (`id_quiz`) ON DELETE CASCADE,
  CONSTRAINT `quiz_hasil_ibfk_2` FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
