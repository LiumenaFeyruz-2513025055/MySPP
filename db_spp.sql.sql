-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 07 Des 2026 pada 08.28
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `db_spp`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int(11) NOT NULL,
  `kode_trx` varchar(30) NOT NULL,
  `id_tagihan` int(11) NOT NULL,
  `nis_siswa` varchar(50) NOT NULL,
  `nama_siswa` varchar(100) NOT NULL,
  `bulan_bayar` varchar(30) NOT NULL,
  `nominal_bayar` int(11) NOT NULL,
  `metode_bayar` varchar(50) NOT NULL,
  `nama_pengirim` varchar(100) NOT NULL,
  `tgl_transfer` date NOT NULL,
  `bukti_file` varchar(255) NOT NULL,
  `catatan` text DEFAULT NULL,
  `status_verif` enum('Menunggu Verifikasi','Terverifikasi','Ditolak') NOT NULL DEFAULT 'Menunggu Verifikasi',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan_spp`
--

CREATE TABLE `tagihan_spp` (
  `id_tagihan` int(11) NOT NULL,
  `nis_siswa` varchar(50) NOT NULL,
  `bulan` varchar(30) NOT NULL,
  `tahun_ajaran` varchar(20) NOT NULL DEFAULT '2026/2027',
  `nominal` int(11) NOT NULL DEFAULT 350000,
  `jatuh_tempo` date NOT NULL,
  `status_bayar` enum('Belum Lunas','Menunggu Verifikasi','Lunas','Ditolak') NOT NULL DEFAULT 'Belum Lunas',
  `no_kwitansi` varchar(50) DEFAULT NULL,
  `tgl_lunas` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tagihan_spp`
--

INSERT INTO `tagihan_spp` (`id_tagihan`, `nis_siswa`, `bulan`, `tahun_ajaran`, `nominal`, `jatuh_tempo`, `status_bayar`, `no_kwitansi`, `tgl_lunas`) VALUES
(1, '2024010892', 'Desember 2026', '2026/2027', 350000, '2026-12-10', 'Lunas', 'KWT-202612-001', '2026-12-05 09:15:00'),
(2, '2024010892', 'Januari 2027', '2026/2027', 350000, '2027-01-10', 'Lunas', 'KWT-202701-002', '2027-01-08 10:30:00'),
(3, '2024010892', 'Februari 2027', '2026/2027', 350000, '2027-02-10', 'Belum Lunas', NULL, NULL),
(4, '2024010892', 'Maret 2027', '2026/2027', 350000, '2027-03-10', 'Belum Lunas', NULL, NULL),
(5, '2024010893', 'Januari 2027', '2026/2027', 350000, '2027-01-10', 'Lunas', 'KWT-202701-003', '2027-01-09 14:20:00'),
(6, '2024010893', 'Februari 2027', '2026/2027', 350000, '2027-02-10', 'Belum Lunas', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `idUser` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `Role` enum('Admin','Siswa') DEFAULT 'Siswa',
  `nama` varchar(100) DEFAULT NULL,
  `kelas` varchar(50) DEFAULT 'XII IPA 1',
  `nama_wali` varchar(100) DEFAULT 'Orang Tua / Wali',
  `no_wa` varchar(25) DEFAULT '081234567890'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`idUser`, `username`, `password`, `Role`, `nama`, `kelas`, `nama_wali`, `no_wa`) VALUES
(1, '2024010189', '827ccb0eea8a706c4c34a16891f84e7b', 'Siswa', 'Ahmad Fadhil', 'XII IPA 1', 'Orang Tua / Wali', '081234567890'),
(2, '198504122010', '0192023a7bbd73250516f069df18b500', 'Admin', 'Budi Santoso, S.Kom', 'XII IPA 1', 'Orang Tua / Wali', '081234567890'),
(3, '2025123123', '827ccb0eea8a706c4c34a16891f84e7b', 'Siswa', 'Sisi Ical', 'XII IPA 1', 'Orang Tua / Wali', '081234567890'),
(4, '198504122010', '0192023a7bbd73250516f069df18b500', 'Admin', 'Budi Santoso, S.Pd', 'Staf TU', '-', '081234567890'),
(5, '2024010892', '3afa0d81296a4f17d477ec823261b1ec', 'Siswa', 'Ahmad Fadhil', 'XII IPA 1', 'Hendra Wijaya', '081298765432'),
(6, '2024010893', '3afa0d81296a4f17d477ec823261b1ec', 'Siswa', 'Siti Rahmawati', 'XI IPS 2', 'Mulyono', '081345678901');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`);

--
-- Indeks untuk tabel `tagihan_spp`
--
ALTER TABLE `tagihan_spp`
  ADD PRIMARY KEY (`id_tagihan`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`idUser`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tagihan_spp`
--
ALTER TABLE `tagihan_spp`
  MODIFY `id_tagihan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `idUser` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
