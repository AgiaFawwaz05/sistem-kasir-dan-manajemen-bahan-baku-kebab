-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 11 Des 2025 pada 04.12
-- Versi server: 8.4.3
-- Versi PHP: 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kebababazaid2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bahan_baku`
--

CREATE TABLE `bahan_baku` (
  `id_bahan` int NOT NULL,
  `nama_bahan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `stok_satuan_asli` decimal(10,2) NOT NULL,
  `satuan_asli` enum('kg','gram','L','box','pcs','mL') COLLATE utf8mb4_general_ci NOT NULL,
  `stok_perkecil` decimal(10,2) NOT NULL,
  `tgl_masuk` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bahan_baku`
--

INSERT INTO `bahan_baku` (`id_bahan`, `nama_bahan`, `stok_satuan_asli`, `satuan_asli`, `stok_perkecil`, `tgl_masuk`) VALUES
(1, 'ayam', 0.00, 'kg', 0.00, '2025-12-09'),
(2, 'ayam', 9.00, 'kg', 9000.00, '2025-12-10'),
(4, 'roti', 9.00, 'box', 108.00, '2025-12-11'),
(5, 'mie', 9.00, 'box', 108.00, '2025-12-11'),
(6, 'saus', 1.00, 'L', 1000.00, '2025-12-11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_pesanan`
--

CREATE TABLE `data_pesanan` (
  `id_pesanan` int NOT NULL,
  `id_menu` int NOT NULL,
  `jumlah` int NOT NULL,
  `detail` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `diskon` int DEFAULT NULL,
  `date_time` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `data_pesanan`
--

INSERT INTO `data_pesanan` (`id_pesanan`, `id_menu`, `jumlah`, `detail`, `diskon`, `date_time`) VALUES
(10, 2, 2, 'naeo', 0, '2025-12-10 09:38:26'),
(11, 7, 1, 'nini', 0, '2025-12-10 21:42:37'),
(12, 8, 3, 'nana', 0, '2025-12-10 22:04:07'),
(13, 8, 4, 'nono', 0, '2025-12-10 22:04:33'),
(14, 11, 5, 'alfi', 0, '2025-12-11 07:39:39'),
(15, 11, 2, 'gia', 0, '2025-12-11 07:40:59'),
(16, 10, 3, 'nono', 0, '2025-12-11 09:28:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `menu`
--

CREATE TABLE `menu` (
  `id_menu` int NOT NULL,
  `nama_menu` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga` int NOT NULL,
  `status` enum('Tersedia','Tidak tersedia') COLLATE utf8mb4_general_ci NOT NULL,
  `gambar_menu` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tgl_ditambahkan` datetime DEFAULT CURRENT_TIMESTAMP,
  `is_archived` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `menu`
--

INSERT INTO `menu` (`id_menu`, `nama_menu`, `kategori`, `harga`, `status`, `gambar_menu`, `tgl_ditambahkan`, `is_archived`) VALUES
(1, 'burger', 'Kebab Chicken', 6000, 'Tersedia', '', '2025-12-09 10:05:33', 1),
(2, 'ayam', 'kebab chicken', 10000, 'Tersedia', '', '2025-12-10 09:36:05', 1),
(7, 'babi', 'Kebab Chicken', 7000, 'Tersedia', '', '2025-12-10 21:38:53', 1),
(8, 'burger', 'kebab', 9000, 'Tersedia', '', '2025-12-10 21:55:22', 1),
(9, 'ayam kalina', 'kebab', 9000, 'Tidak tersedia', '', '2025-12-10 22:24:19', 0),
(10, 'burger', 'kebab', 7000, 'Tersedia', '', '2025-12-10 22:25:01', 0),
(11, 'burger', 'kebab', 9000, 'Tersedia', '', '2025-12-10 22:43:34', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL,
  `id_pesanan` int NOT NULL,
  `metode_pembayaran` enum('cash','cashless') COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('lunas','belum') COLLATE utf8mb4_general_ci DEFAULT 'belum',
  `date_time` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran`
--

INSERT INTO `pembayaran` (`id_pembayaran`, `id_pesanan`, `metode_pembayaran`, `status`, `date_time`) VALUES
(10, 10, 'cash', 'lunas', '2025-12-10 09:38:26'),
(11, 11, 'cash', 'lunas', '2025-12-10 21:42:37'),
(12, 12, 'cash', 'belum', '2025-12-10 22:04:07'),
(13, 13, 'cash', 'lunas', '2025-12-10 22:04:33'),
(14, 14, 'cash', 'lunas', '2025-12-11 07:39:39'),
(15, 15, 'cash', 'belum', '2025-12-11 07:40:59'),
(16, 16, 'cash', 'lunas', '2025-12-11 09:28:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_bahanbaku`
--

CREATE TABLE `pembelian_bahanbaku` (
  `id_pembelian` int NOT NULL,
  `id_bahan` int NOT NULL,
  `jumlah_beli` int NOT NULL,
  `harga` int NOT NULL,
  `total_harga` int NOT NULL,
  `tgl_beli` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian_bahanbaku`
--

INSERT INTO `pembelian_bahanbaku` (`id_pembelian`, `id_bahan`, `jumlah_beli`, `harga`, `total_harga`, `tgl_beli`) VALUES
(1, 1, 9, 89000, 801000, '2025-12-09'),
(2, 2, 9, 9000, 81000, '2025-12-10'),
(4, 4, 9, 9000, 81000, '2025-12-11'),
(5, 5, 9, 9000, 81000, '2025-12-11'),
(6, 6, 0, 9000, 0, '2025-11-11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `resep_menu`
--

CREATE TABLE `resep_menu` (
  `id_resep` int NOT NULL,
  `id_menu` int NOT NULL,
  `id_bahan` int NOT NULL,
  `jumlah_pemakaian` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `resep_menu`
--

INSERT INTO `resep_menu` (`id_resep`, `id_menu`, `id_bahan`, `jumlah_pemakaian`) VALUES
(6, 8, 1, 80),
(7, 9, 1, 800),
(8, 10, 1, 600),
(9, 11, 1, 900);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','owner','kasir') COLLATE utf8mb4_general_ci NOT NULL,
  `datetime_buat` datetime DEFAULT CURRENT_TIMESTAMP,
  `datetime_update` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`, `datetime_buat`, `datetime_update`) VALUES
(1, 'admin', 'admin', 'admin', '2025-11-24 09:46:03', '2025-11-24 09:46:03'),
(32, 'owner', 'owner', 'owner', '2025-12-08 09:12:05', '2025-12-08 09:12:05'),
(34, 'kasir', 'kasir', 'kasir', '2025-12-08 09:55:16', '2025-12-08 09:55:16');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bahan_baku`
--
ALTER TABLE `bahan_baku`
  ADD PRIMARY KEY (`id_bahan`);

--
-- Indeks untuk tabel `data_pesanan`
--
ALTER TABLE `data_pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_menu` (`id_menu`);

--
-- Indeks untuk tabel `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id_menu`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_pesanan` (`id_pesanan`);

--
-- Indeks untuk tabel `pembelian_bahanbaku`
--
ALTER TABLE `pembelian_bahanbaku`
  ADD PRIMARY KEY (`id_pembelian`),
  ADD KEY `id_bahan` (`id_bahan`);

--
-- Indeks untuk tabel `resep_menu`
--
ALTER TABLE `resep_menu`
  ADD PRIMARY KEY (`id_resep`),
  ADD KEY `id_menu` (`id_menu`),
  ADD KEY `id_bahan` (`id_bahan`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bahan_baku`
--
ALTER TABLE `bahan_baku`
  MODIFY `id_bahan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `data_pesanan`
--
ALTER TABLE `data_pesanan`
  MODIFY `id_pesanan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `menu`
--
ALTER TABLE `menu`
  MODIFY `id_menu` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `pembelian_bahanbaku`
--
ALTER TABLE `pembelian_bahanbaku`
  MODIFY `id_pembelian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `resep_menu`
--
ALTER TABLE `resep_menu`
  MODIFY `id_resep` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `data_pesanan`
--
ALTER TABLE `data_pesanan`
  ADD CONSTRAINT `data_pesanan_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`);

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `data_pesanan` (`id_pesanan`);

--
-- Ketidakleluasaan untuk tabel `pembelian_bahanbaku`
--
ALTER TABLE `pembelian_bahanbaku`
  ADD CONSTRAINT `pembelian_bahanbaku_ibfk_1` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id_bahan`);

--
-- Ketidakleluasaan untuk tabel `resep_menu`
--
ALTER TABLE `resep_menu`
  ADD CONSTRAINT `resep_menu_ibfk_1` FOREIGN KEY (`id_menu`) REFERENCES `menu` (`id_menu`),
  ADD CONSTRAINT `resep_menu_ibfk_2` FOREIGN KEY (`id_bahan`) REFERENCES `bahan_baku` (`id_bahan`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
