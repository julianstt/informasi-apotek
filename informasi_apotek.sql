-- phpMyAdmin SQL Dump
-- version 4.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 19 Agu 2020 pada 18.41
-- Versi Server: 10.1.16-MariaDB
-- PHP Version: 5.6.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `informasi_apotek`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_pembelian`
--

CREATE TABLE `detail_pembelian` (
  `ID_DetailPembelian` int(6) NOT NULL,
  `ID_Pembelian` varchar(7) NOT NULL,
  `ID_Obat` int(5) NOT NULL,
  `Satuan` varchar(15) NOT NULL,
  `Jumlah_Beli` decimal(5,0) NOT NULL,
  `Harga_Jual` decimal(10,0) NOT NULL,
  `Harga_Beli` decimal(10,0) NOT NULL,
  `Subtotal` decimal(12,0) NOT NULL,
  `Tgl_expired` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `detail_pembelian`
--

INSERT INTO `detail_pembelian` (`ID_DetailPembelian`, `ID_Pembelian`, `ID_Obat`, `Satuan`, `Jumlah_Beli`, `Harga_Jual`, `Harga_Beli`, `Subtotal`, `Tgl_expired`) VALUES
(6, 'SP001', 11, 'Pack', '100', '3000', '2500', '0', '2021-12-31'),
(7, 'SP002', 14, 'Rim', '175', '3000', '2500', '0', '2020-01-24'),
(27, 'SP003', 6, 'Pack', '100', '4500', '4000', '0', '2019-12-27'),
(28, 'SP003', 7, 'Box', '100', '3500', '3000', '0', '2019-12-31'),
(29, 'SP004', 1, 'Pack', '100', '4500', '3000', '0', '2020-01-31'),
(30, 'SP005', 1, 'Pack', '100', '3000', '2500', '0', '2020-01-20'),
(31, 'SP006', 12, 'Pack', '100', '3000', '2500', '0', '2020-02-20'),
(32, 'SP007', 12, 'Pack', '100', '5000', '4500', '0', '2020-03-20'),
(33, 'SP008', 1, 'Pack', '100', '2000', '1500', '0', '2020-03-26'),
(34, 'SP009', 14, 'Pack', '50', '3000', '2500', '0', '2020-02-20'),
(35, 'SP010', 14, 'Box', '1', '2500', '2000', '0', '2020-01-30'),
(36, 'SP010', 16, 'Box', '1', '3000', '2500', '0', '2020-02-12'),
(37, 'SP010', 12, 'Bottle', '1', '2000', '1000', '0', '2020-03-12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `ID_DetailPenjualan` int(6) NOT NULL,
  `ID_Penjualan` varchar(7) NOT NULL,
  `ID_Obat` int(5) NOT NULL,
  `Jumlah_Terjual` decimal(5,0) NOT NULL,
  `Subtotal` decimal(12,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`ID_DetailPenjualan`, `ID_Penjualan`, `ID_Obat`, `Jumlah_Terjual`, `Subtotal`) VALUES
(2, 'TR005', 2, '1', '4500'),
(3, 'TR005', 1, '1', '3000'),
(4, 'TR005', 6, '1', '3500'),
(11, 'TR007', 11, '1', '2500'),
(12, 'TR007', 10, '1', '2500'),
(13, 'TR007', 1, '1', '3000'),
(14, 'TR007', 6, '1', '3500'),
(15, 'TR007', 12, '1', '5000'),
(16, 'TR007', 10, '2', '5000'),
(17, 'TR007', 1, '1', '3000'),
(18, 'TR007', 12, '1', '5000'),
(19, 'TR008', 2, '1', '4500'),
(20, 'TR008', 1, '1', '3000'),
(21, 'TR008', 1, '1', '3000'),
(22, 'TR008', 7, '3', '36000'),
(23, 'TR009', 9, '5', '15000'),
(35, 'TR010', 1, '10', '30000'),
(36, 'TR011', 16, '50', '225000'),
(37, 'TR012', 14, '50', '150000'),
(38, 'TR013', 14, '1', '3000'),
(39, 'TR013', 1, '1', '3000'),
(40, 'TR013', 7, '1', '12000');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tblkategori`
--

CREATE TABLE `tblkategori` (
  `id_kategori` int(3) NOT NULL,
  `kategori_obat` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tblkategori`
--

INSERT INTO `tblkategori` (`id_kategori`, `kategori_obat`) VALUES
(1, 'Puyer'),
(3, 'Tablet'),
(6, 'Effervescent'),
(7, 'Kaplet'),
(8, 'Pil'),
(9, 'Bubuk');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tblobat`
--

CREATE TABLE `tblobat` (
  `ID_Obat` int(5) NOT NULL,
  `ID_Kategori` int(3) NOT NULL,
  `Nama_Obat` varchar(150) NOT NULL,
  `Harga_Jual` decimal(10,0) NOT NULL,
  `Harga_Beli` decimal(10,0) NOT NULL,
  `Stok` int(5) NOT NULL,
  `Satuan` varchar(15) NOT NULL,
  `Tgl_Expired` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tblobat`
--

INSERT INTO `tblobat` (`ID_Obat`, `ID_Kategori`, `Nama_Obat`, `Harga_Jual`, `Harga_Beli`, `Stok`, `Satuan`, `Tgl_Expired`) VALUES
(1, 3, 'Promag', '3000', '3000', 87, 'Pack', '2021-05-31'),
(6, 6, 'Protecal Solid', '3500', '3000', 149, 'Pack', '2022-01-03'),
(7, 1, 'Sangobion', '12000', '10000', 174, 'Pack', '2021-06-22'),
(9, 5, 'Paracetamol', '3000', '2750', 150, 'Bottle', '2021-03-15'),
(11, 7, 'Asam Mefenamat', '1000', '2000', 200, 'Box', '2021-08-19'),
(12, 3, 'Xon-C', '5000', '4500', 96, 'Rim', '2021-06-21'),
(14, 7, 'CTM', '3000', '2750', 200, 'Pack', '2019-12-17'),
(16, 1, 'Panadol', '4500', '3000', 151, 'Pack', '2020-01-31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tblpelanggan`
--

CREATE TABLE `tblpelanggan` (
  `ID_Pelanggan` int(5) NOT NULL,
  `Nama_Pelanggan` varchar(150) NOT NULL,
  `Alamat_Pelanggan` text NOT NULL,
  `No_HP` varchar(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tblpelanggan`
--

INSERT INTO `tblpelanggan` (`ID_Pelanggan`, `Nama_Pelanggan`, `Alamat_Pelanggan`, `No_HP`) VALUES
(3, 'Martijn Zaslavski', 'Jl. Jekardah, Malang', '082230418005'),
(5, 'Nicholas Garrix', 'Jl. Bromo, Malang', '087931447290'),
(7, 'Andre Payne', 'Jl. Agus Salim, Batu', '081234567432'),
(9, 'Anton Miller', 'Jl. Trunojoyo, Batu', '081232068617');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tblpembelian`
--

CREATE TABLE `tblpembelian` (
  `ID_Pembelian` varchar(7) NOT NULL,
  `ID_User` int(5) NOT NULL,
  `ID_Supplier` int(5) NOT NULL,
  `Tgl_Pembelian` date NOT NULL,
  `Total_Bayar` decimal(12,0) NOT NULL,
  `Keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tblpembelian`
--

INSERT INTO `tblpembelian` (`ID_Pembelian`, `ID_User`, `ID_Supplier`, `Tgl_Pembelian`, `Total_Bayar`, `Keterangan`) VALUES
('SP001', 6, 2, '2019-12-20', '250000', 'tes'),
('SP002', 1, 4, '2019-12-20', '437500', 'duar'),
('SP004', 5, 3, '2020-01-06', '300000', 'test'),
('SP005', 5, 2, '2020-01-06', '250000', '12'),
('SP006', 1, 4, '2020-01-09', '250000', 'hoe\r\n'),
('SP007', 4, 3, '2020-01-09', '450000', 'duar'),
('SP008', 6, 4, '2020-01-11', '150000', 'hayuuuk'),
('SP009', 6, 2, '2020-01-13', '125000', 'contoh\r\n'),
('SP010', 5, 3, '2020-01-22', '5500', 'test');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tblpenjualan`
--

CREATE TABLE `tblpenjualan` (
  `ID_Penjualan` varchar(7) NOT NULL,
  `ID_User` int(5) NOT NULL,
  `ID_Pelanggan` int(5) NOT NULL,
  `Tgl_Transaksi` date NOT NULL,
  `Total_Bayar` decimal(12,0) NOT NULL,
  `Jumlah_Bayar` decimal(12,0) NOT NULL,
  `Kembali` decimal(12,0) NOT NULL,
  `Keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tblpenjualan`
--

INSERT INTO `tblpenjualan` (`ID_Penjualan`, `ID_User`, `ID_Pelanggan`, `Tgl_Transaksi`, `Total_Bayar`, `Jumlah_Bayar`, `Kembali`, `Keterangan`) VALUES
('TR005', 5, 7, '2019-11-15', '11000', '15000', '4000', ''),
('TR009', 1, 3, '2019-12-03', '15000', '20000', '5000', 'Paracetamol biar tida pusing'),
('TR010', 6, 7, '2020-01-11', '30000', '50000', '20000', 'hiyaa'),
('TR011', 6, 5, '2020-01-12', '225000', '250000', '25000', 'duar mamakmu '),
('TR012', 6, 7, '2020-01-13', '150000', '150000', '0', 'contoh'),
('TR013', 5, 5, '2020-01-22', '18000', '20000', '2000', 'tes');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tblsupplier`
--

CREATE TABLE `tblsupplier` (
  `ID_Supplier` int(5) NOT NULL,
  `Nama_Supplier` varchar(150) NOT NULL,
  `Alamat_Supplier` text NOT NULL,
  `No_Telp` varchar(13) NOT NULL,
  `Kota` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tblsupplier`
--

INSERT INTO `tblsupplier` (`ID_Supplier`, `Nama_Supplier`, `Alamat_Supplier`, `No_Telp`, `Kota`) VALUES
(2, 'PT. Geo Farmasi', 'Jl. Imam Bonjol ', '0357874592', 'Surabaya'),
(3, 'Karsa Husada', 'Jl. Dieng', '089272331092', 'Magelang'),
(4, 'Kimia Farmasi', 'Jl. Kapt. Tendean', '0341992820', 'Malang');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbluser`
--

CREATE TABLE `tbluser` (
  `id_user` int(5) NOT NULL,
  `name` varchar(150) NOT NULL,
  `username` varchar(150) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(150) NOT NULL,
  `trn_date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbluser`
--

INSERT INTO `tbluser` (`id_user`, `name`, `username`, `email`, `password`, `trn_date`) VALUES
(1, 'Admin', 'admin', 'admin@admin.com', '21232f297a57a5a743894a0e4a801fc3', '2019-10-16 09:06:31'),
(4, 'Tony Stark', 'tonystark', 'starkindustries@admin.com', '0192023a7bbd73250516f069df18b500', '2019-10-17 17:48:51'),
(5, 'Peter Parker', 'parkerpeter', 'parkerstark@gmail.com', '51dc30ddc473d43a6011e9ebba6ca770', '2019-10-30 13:57:30'),
(6, 'Steve Rogers', 'captamerica', 'rogerstve@gmail.com', '706f61ff1eb8d59ecca79d26b03ba830', '2019-11-15 03:21:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  ADD PRIMARY KEY (`ID_DetailPembelian`);

--
-- Indexes for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`ID_DetailPenjualan`);

--
-- Indexes for table `tblkategori`
--
ALTER TABLE `tblkategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `tblobat`
--
ALTER TABLE `tblobat`
  ADD PRIMARY KEY (`ID_Obat`);

--
-- Indexes for table `tblpelanggan`
--
ALTER TABLE `tblpelanggan`
  ADD PRIMARY KEY (`ID_Pelanggan`);

--
-- Indexes for table `tblsupplier`
--
ALTER TABLE `tblsupplier`
  ADD PRIMARY KEY (`ID_Supplier`);

--
-- Indexes for table `tbluser`
--
ALTER TABLE `tbluser`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detail_pembelian`
--
ALTER TABLE `detail_pembelian`
  MODIFY `ID_DetailPembelian` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
--
-- AUTO_INCREMENT for table `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `ID_DetailPenjualan` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;
--
-- AUTO_INCREMENT for table `tblkategori`
--
ALTER TABLE `tblkategori`
  MODIFY `id_kategori` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `tblobat`
--
ALTER TABLE `tblobat`
  MODIFY `ID_Obat` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `tblpelanggan`
--
ALTER TABLE `tblpelanggan`
  MODIFY `ID_Pelanggan` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `tblsupplier`
--
ALTER TABLE `tblsupplier`
  MODIFY `ID_Supplier` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tbluser`
--
ALTER TABLE `tbluser`
  MODIFY `id_user` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
