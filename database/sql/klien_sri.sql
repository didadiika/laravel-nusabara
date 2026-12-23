-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 15 Bulan Mei 2024 pada 05.38
-- Versi server: 5.7.33
-- Versi PHP: 8.0.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klien_sri`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `backup_db`
--

CREATE TABLE `backup_db` (
  `id_backup` char(36) NOT NULL,
  `date_time` datetime NOT NULL,
  `folder` text,
  `nama_file` text,
  `link_file` text NOT NULL,
  `uploaded_to` text,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Struktur dari tabel `backup_setting`
--

CREATE TABLE `backup_setting` (
  `id` int(11) NOT NULL,
  `switch` enum('On','Off') NOT NULL DEFAULT 'Off',
  `day_backup` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `backup_setting`
--

INSERT INTO `backup_setting` (`id`, `switch`, `day_backup`) VALUES
(1, 'Off', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `hosting`
--

CREATE TABLE `hosting` (
  `id_hosting` int(11) NOT NULL,
  `provider` text NOT NULL,
  `email` text NOT NULL,
  `masa_berlaku` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

--
-- Dumping data untuk tabel `hosting`
--

INSERT INTO `hosting` (`id_hosting`, `provider`, `email`, `masa_berlaku`) VALUES
(1, 'Domainesia', 'paus.menari.id@gmail.com', '2024-06-10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` char(36) NOT NULL,
  `id_pengirim` char(36) NOT NULL,
  `no_polisi` text,
  `tanggal` date DEFAULT NULL,
  `keterangan` text,
  `total_tonase` decimal(15,2) NOT NULL DEFAULT '0.00',
  `harga_satuan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `harga_kbk` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_timbangan`
--

CREATE TABLE `pembelian_timbangan` (
  `id_pt` char(36) NOT NULL,
  `id_pembelian` char(36) NOT NULL,
  `bobot` decimal(15,2) NOT NULL DEFAULT '0.00',
  `urutan` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengirim`
--

CREATE TABLE `pengirim` (
  `id_pengirim` char(36) NOT NULL,
  `nama_pengirim` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sistem_setting`
--

CREATE TABLE `sistem_setting` (
  `id` int(11) NOT NULL,
  `maintenance` enum('On','Off') NOT NULL DEFAULT 'Off'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `sistem_setting`
--

INSERT INTO `sistem_setting` (`id`, `maintenance`) VALUES
(1, 'Off');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` text,
  `password` text,
  `level` enum('Admin','Superadmin') NOT NULL DEFAULT 'Admin'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=DYNAMIC;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `level`) VALUES
(1, 'admin', '$2y$10$7JgGg5O3n2mmT.ocd.U9n.2HXV6mpsUSPl.sdQqW5LHooJSmzAASy', 'Admin'),
(2, 'superadmin', '$2y$10$/zj4.g8PRc0x7WIHYnevy.ACnh64dB7Du2ZF24cFF30ZzNgTRMxmm', 'Superadmin');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `backup_db`
--
ALTER TABLE `backup_db`
  ADD PRIMARY KEY (`id_backup`) USING BTREE;

--
-- Indeks untuk tabel `backup_setting`
--
ALTER TABLE `backup_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hosting`
--
ALTER TABLE `hosting`
  ADD PRIMARY KEY (`id_hosting`) USING BTREE;

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`),
  ADD KEY `id_supir` (`id_pengirim`);

--
-- Indeks untuk tabel `pembelian_timbangan`
--
ALTER TABLE `pembelian_timbangan`
  ADD PRIMARY KEY (`id_pt`),
  ADD KEY `id_pembelian` (`id_pembelian`);

--
-- Indeks untuk tabel `pengirim`
--
ALTER TABLE `pengirim`
  ADD PRIMARY KEY (`id_pengirim`);

--
-- Indeks untuk tabel `sistem_setting`
--
ALTER TABLE `sistem_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`) USING BTREE;

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `backup_setting`
--
ALTER TABLE `backup_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `hosting`
--
ALTER TABLE `hosting`
  MODIFY `id_hosting` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `sistem_setting`
--
ALTER TABLE `sistem_setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
