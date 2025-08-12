-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 28 Okt 2024 pada 17.45
-- Versi server: 10.4.20-MariaDB
-- Versi PHP: 7.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_bayar`
--

CREATE TABLE `tbl_bayar` (
  `id_bayar` int(11) NOT NULL,
  `id_kembali` int(11) DEFAULT NULL,
  `tgl_bayar` date DEFAULT NULL,
  `total_bayar` decimal(10,2) NOT NULL,
  `status` enum('lunas','belum lunas') NOT NULL DEFAULT 'belum lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_bayar`
--

INSERT INTO `tbl_bayar` (`id_bayar`, `id_kembali`, `tgl_bayar`, `total_bayar`, `status`) VALUES
(26, 26, '2024-10-22', '400000.00', 'lunas'),
(27, 27, '2024-10-22', '1450000.00', 'lunas'),
(29, 29, '2024-10-28', '400000.00', 'lunas'),
(30, 30, '2024-10-28', '200000.00', 'lunas'),
(31, 31, '2024-10-28', '600000.00', 'lunas'),
(37, 37, '2024-10-28', '300000.00', 'lunas'),
(38, 38, '2024-10-28', '300000.00', 'lunas'),
(39, 39, '2024-10-28', '300000.00', 'lunas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kembali`
--

CREATE TABLE `tbl_kembali` (
  `id_kembali` int(11) NOT NULL,
  `id_transaksi` int(11) DEFAULT NULL,
  `tgl_kembali` date NOT NULL,
  `kondisi_mobil` text NOT NULL,
  `denda` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_kembali`
--

INSERT INTO `tbl_kembali` (`id_kembali`, `id_transaksi`, `tgl_kembali`, `kondisi_mobil`, `denda`) VALUES
(26, 37, '2024-10-23', 'baik', '0.00'),
(27, 38, '2024-10-31', 'tidak baik', '50000.00'),
(29, 40, '2024-10-30', 'baik', '0.00'),
(30, 43, '2024-10-30', 'baik', '0.00'),
(31, 44, '2024-10-31', 'Lecet parah', '300000.00'),
(37, 45, '2024-10-31', 'lecet tipis', '150000.00'),
(38, 46, '2024-10-31', 'lecet tipis', '150000.00'),
(39, 47, '2024-10-31', 'lecet tipis', '150000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_member`
--

CREATE TABLE `tbl_member` (
  `nik` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jk` enum('L','P') NOT NULL,
  `telp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_member`
--

INSERT INTO `tbl_member` (`nik`, `nama`, `jk`, `telp`, `alamat`, `user`, `pass`) VALUES
(12345, 'kevin sinatra', 'L', '089675425151', 'Secang', 'kepin', '$2y$10$6x0WxTKCSIRoO.XQc13XrOYFobhJTWUQix5iIyCb22NnCHdgSEx7K'),
(1234567, 'Rijal Mahatir', 'L', '089675425353', 'Magelang', 'rijal', '$2y$10$JIS88E3EvmW98mOiqWYmBu.xzd7AqwGvV/DEyZhUzM4FGnhkQKvjm');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_mobil`
--

CREATE TABLE `tbl_mobil` (
  `nopol` varchar(10) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `tahun` year(4) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `foto` varchar(250) NOT NULL,
  `status` enum('tersedia','tidak') NOT NULL,
  `deleted_at` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_mobil`
--

INSERT INTO `tbl_mobil` (`nopol`, `brand`, `type`, `tahun`, `harga`, `foto`, `status`, `deleted_at`) VALUES
('AA 3214 NN', 'mercedes', 'pribadi', 2019, '100000.00', 'img/mercedes.png', 'tersedia', NULL),
('AA 666 YES', 'Toyota', 'pick up', 1990, '100000.00', 'img/5 Merek & Tipe Mobil Pick Up Bak yang Banyak Digunakan untuk Usaha (1).webp', 'tersedia', NULL),
('AB 3274 LK', 'audi', 'pribadi', 2019, '200000.00', 'img/audi.png', 'tersedia', NULL),
('B 3248 L', 'avanza', 'mobil culik', 2017, '10000.00', 'img/avanza.png', 'tersedia', NULL),
('K 3294 Lk', 'Honda civic', 'pribadi', 2022, '80000.00', 'img/honda.png', 'tersedia', NULL),
('M 8324 MN', 'BMW', 'pribadi', 2019, '1000000.00', 'img/bmw.png', 'tersedia', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_transaksi`
--

CREATE TABLE `tbl_transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `nik` int(11) DEFAULT NULL,
  `nopol` varchar(10) DEFAULT NULL,
  `tgl_booking` date NOT NULL,
  `tgl_ambil` date NOT NULL,
  `tgl_kembali` date NOT NULL,
  `supir` tinyint(1) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `downpayment` decimal(10,2) NOT NULL,
  `kekurangan` decimal(10,2) NOT NULL,
  `status` enum('booking','aprove','ambil','kembali','selesai') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_transaksi`
--

INSERT INTO `tbl_transaksi` (`id_transaksi`, `nik`, `nopol`, `tgl_booking`, `tgl_ambil`, `tgl_kembali`, `supir`, `total`, `downpayment`, `kekurangan`, `status`) VALUES
(37, 12345, 'AA 3214 NN', '2024-10-23', '2024-10-22', '2024-10-25', 1, '400000.00', '100000.00', '300000.00', 'selesai'),
(38, 12345, 'AA 3214 NN', '2024-10-23', '2024-10-22', '2024-10-30', 1, '1400000.00', '400000.00', '1000000.00', 'selesai'),
(39, 12345, 'AA 666 YES', '2024-10-23', '2024-10-22', '2024-10-24', 1, '110000.00', '20000.00', '90000.00', 'selesai'),
(40, 12345, 'AA 3214 NN', '2024-10-28', '2024-10-27', '2024-10-30', 1, '400000.00', '200000.00', '200000.00', 'selesai'),
(43, 12345, 'AA 666 YES', '2024-10-29', '2024-10-28', '2024-10-30', 1, '200000.00', '50000.00', '150000.00', 'selesai'),
(44, 12345, 'AA 3214 NN', '2024-10-29', '2024-10-28', '2024-10-30', 1, '200000.00', '100000.00', '100000.00', 'selesai'),
(45, 12345, 'AA 3214 NN', '2024-10-29', '2024-10-28', '2024-10-30', 1, '200000.00', '50000.00', '150000.00', 'selesai'),
(46, 12345, 'AA 3214 NN', '2024-10-29', '2024-10-28', '2024-10-30', 1, '200000.00', '50000.00', '150000.00', 'selesai'),
(47, 12345, 'AA 3214 NN', '2024-10-29', '2024-10-28', '2024-10-30', 1, '200000.00', '50000.00', '150000.00', 'selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id_user` int(11) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `lvl` enum('admin','petugas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tbl_user`
--

INSERT INTO `tbl_user` (`id_user`, `user`, `pass`, `lvl`) VALUES
(3, 'admin', '$2y$10$6x0WxTKCSIRoO.XQc13XrOYFobhJTWUQix5iIyCb22NnCHdgSEx7K', 'admin'),
(4, 'petugas', '$2y$10$V.rD/ymINSSfIi1yCO/OPuUNsntHHpP329Y8bMDhr52qEoMZ/ZkIi', 'petugas');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_bayar`
--
ALTER TABLE `tbl_bayar`
  ADD PRIMARY KEY (`id_bayar`),
  ADD KEY `id_kembali` (`id_kembali`);

--
-- Indeks untuk tabel `tbl_kembali`
--
ALTER TABLE `tbl_kembali`
  ADD PRIMARY KEY (`id_kembali`),
  ADD KEY `id_transaksi` (`id_transaksi`);

--
-- Indeks untuk tabel `tbl_member`
--
ALTER TABLE `tbl_member`
  ADD PRIMARY KEY (`nik`);

--
-- Indeks untuk tabel `tbl_mobil`
--
ALTER TABLE `tbl_mobil`
  ADD PRIMARY KEY (`nopol`);

--
-- Indeks untuk tabel `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  ADD PRIMARY KEY (`id_transaksi`),
  ADD KEY `nik` (`nik`),
  ADD KEY `nopol` (`nopol`);

--
-- Indeks untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_bayar`
--
ALTER TABLE `tbl_bayar`
  MODIFY `id_bayar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `tbl_kembali`
--
ALTER TABLE `tbl_kembali`
  MODIFY `id_kembali` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tbl_bayar`
--
ALTER TABLE `tbl_bayar`
  ADD CONSTRAINT `tbl_bayar_ibfk_1` FOREIGN KEY (`id_kembali`) REFERENCES `tbl_kembali` (`id_kembali`);

--
-- Ketidakleluasaan untuk tabel `tbl_kembali`
--
ALTER TABLE `tbl_kembali`
  ADD CONSTRAINT `tbl_kembali_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `tbl_transaksi` (`id_transaksi`);

--
-- Ketidakleluasaan untuk tabel `tbl_transaksi`
--
ALTER TABLE `tbl_transaksi`
  ADD CONSTRAINT `tbl_transaksi_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `tbl_member` (`nik`),
  ADD CONSTRAINT `tbl_transaksi_ibfk_2` FOREIGN KEY (`nopol`) REFERENCES `tbl_mobil` (`nopol`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
