-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Jun 2025 pada 19.09
-- Versi server: 10.4.25-MariaDB
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_toko`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`` PROCEDURE `sto_tambahProduk` (IN `pronama` VARCHAR(200), IN `proharga` FLOAT, IN `projumlah` BIGINT, IN `id_bisnis` INT)   BEGIN
    INSERT INTO produk (pronama, proharga, projumlah, id_bisnis) 
    VALUES (pronama, proharga, projumlah, id_bisnis);
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bisnis`
--

CREATE TABLE `bisnis` (
  `id_bisnis` int(11) NOT NULL,
  `nama_bisnis` varchar(200) NOT NULL,
  `logo_bisnis` varchar(255) DEFAULT NULL,
  `alamat_bisnis` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `bisnis`
--

INSERT INTO `bisnis` (`id_bisnis`, `nama_bisnis`, `logo_bisnis`, `alamat_bisnis`) VALUES
(1, 'Toko Elektronik', 'logo1.png', 'Jl. Raya No. 1'),
(6, 'tokopiktor', NULL, 'jl nakula'),
(7, 'tokokipo', NULL, 'jl sadewa');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `proid` bigint(20) NOT NULL,
  `pronama` varchar(200) DEFAULT NULL,
  `projumlah` bigint(20) DEFAULT NULL,
  `proharga` float DEFAULT NULL,
  `id_bisnis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`proid`, `pronama`, `projumlah`, `proharga`, `id_bisnis`) VALUES
(1, 'Keyboard Logitech', 6, 100000, 1),
(2, 'Layar', 2, 500000, 1),
(9, 'sepatu piktor', 19, 10000, 6),
(10, 'baju piktor', 50, 5000, 6),
(11, 'tv sharp dua pintu', 111, 200000, 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `trafaktur` varchar(200) NOT NULL,
  `tratanggal` date DEFAULT NULL,
  `trapelanggan` varchar(200) DEFAULT NULL,
  `metode_pembayaran` varchar(50) NOT NULL,
  `tratotal` float DEFAULT NULL,
  `userid` bigint(20) DEFAULT NULL,
  `id_bisnis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`trafaktur`, `tratanggal`, `trapelanggan`, `metode_pembayaran`, `tratotal`, `userid`, `id_bisnis`) VALUES
('TRA0001', '2019-03-02', 'saif alikhan', '', 600000, 2, 1),
('TRA0002', '2025-06-01', 'daniel', 'Cash', 10000, 9, 6),
('TRA0003', '2025-06-01', 'noven', 'Cash', 200000, 10, 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_detail`
--

CREATE TABLE `transaksi_detail` (
  `tdid` bigint(20) NOT NULL,
  `trafaktur` varchar(200) DEFAULT NULL,
  `proid` bigint(20) DEFAULT NULL,
  `tdjumlah` bigint(20) DEFAULT NULL,
  `tdharga` float DEFAULT NULL,
  `tdsubtotal` float DEFAULT NULL,
  `id_bisnis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `transaksi_detail`
--

INSERT INTO `transaksi_detail` (`tdid`, `trafaktur`, `proid`, `tdjumlah`, `tdharga`, `tdsubtotal`, `id_bisnis`) VALUES
(1, 'TRA0001', 2, 1, 100000, 100000, 1),
(25, 'TRA0002', 9, 1, 10000, 10000, 6),
(26, 'TRA0003', 11, 1, 200000, 200000, 7);

--
-- Trigger `transaksi_detail`
--
DELIMITER $$
CREATE TRIGGER `tg_order` AFTER INSERT ON `transaksi_detail` FOR EACH ROW BEGIN
    UPDATE produk SET projumlah = projumlah - NEW.tdjumlah WHERE proid = NEW.proid AND id_bisnis = NEW.id_bisnis;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `userid` bigint(20) NOT NULL,
  `username` varchar(200) NOT NULL,
  `userpass` varchar(200) NOT NULL,
  `id_bisnis` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`userid`, `username`, `userpass`, `id_bisnis`) VALUES
(1, 'admin', 'admin', 1),
(2, 'a', 'a', 1),
(9, 'noven', '123', 6),
(10, 'novend', '123', 7);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bisnis`
--
ALTER TABLE `bisnis`
  ADD PRIMARY KEY (`id_bisnis`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`proid`),
  ADD KEY `id_bisnis` (`id_bisnis`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`trafaktur`),
  ADD KEY `userid` (`userid`),
  ADD KEY `id_bisnis` (`id_bisnis`);

--
-- Indeks untuk tabel `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD PRIMARY KEY (`tdid`),
  ADD KEY `trafaktur` (`trafaktur`),
  ADD KEY `proid` (`proid`),
  ADD KEY `id_bisnis` (`id_bisnis`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userid`),
  ADD KEY `id_bisnis` (`id_bisnis`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bisnis`
--
ALTER TABLE `bisnis`
  MODIFY `id_bisnis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `proid` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  MODIFY `tdid` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `userid` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_bisnis`) REFERENCES `bisnis` (`id_bisnis`);

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`),
  ADD CONSTRAINT `transaksi_ibfk_2` FOREIGN KEY (`id_bisnis`) REFERENCES `bisnis` (`id_bisnis`);

--
-- Ketidakleluasaan untuk tabel `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD CONSTRAINT `transaksi_detail_ibfk_1` FOREIGN KEY (`trafaktur`) REFERENCES `transaksi` (`trafaktur`),
  ADD CONSTRAINT `transaksi_detail_ibfk_2` FOREIGN KEY (`proid`) REFERENCES `produk` (`proid`),
  ADD CONSTRAINT `transaksi_detail_ibfk_3` FOREIGN KEY (`id_bisnis`) REFERENCES `bisnis` (`id_bisnis`);

--
-- Ketidakleluasaan untuk tabel `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `user_ibfk_1` FOREIGN KEY (`id_bisnis`) REFERENCES `bisnis` (`id_bisnis`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
