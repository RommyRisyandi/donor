-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 21 Nov 2023 pada 06.19
-- Versi server: 10.6.14-MariaDB-cll-lve
-- Versi PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u340011308_donor`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_berita`
--

CREATE TABLE `tb_berita` (
  `id_berita` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `isi` text NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_berita`
--

INSERT INTO `tb_berita` (`id_berita`, `judul`, `tanggal`, `isi`, `foto`) VALUES
(8, 'Jaga Kesehatan Jantung anda', '2022-12-10', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s</p>\r\n', 'clickwallpapers-manchesterunited-fullhd-img34.jpg'),
(9, 'Informasi mengenai Covid-19 di Kabupaten Majene Su', '2022-12-11', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s</p>\r\n', '6-resep-minuman-dari-lidah-buaya-sehat-dan-menyegarkan1.jpg'),
(10, 'Tanggap Sigap Covid-19', '2022-12-16', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s</p>\r\n', '664xauto-es-aloe-vera-yang-menyegarkan-untuk-buka-puasa-180518p1.jpg'),
(11, 'Diet Sehat', '2022-12-10', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s</p>\r\n', 'Cooking.jpg'),
(12, 'istirahat yang cukup untuk menambah darah', '2022-12-12', '<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry&#39;s standard dummy text ever since the 1500s</p>\r\n', '811cYF4jgNL__AC_SL1500_.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_donor`
--

CREATE TABLE `tb_donor` (
  `id_donor` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `golongan_darah` varchar(3) NOT NULL,
  `tanggal_donor` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `id_jadwal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_donor`
--

INSERT INTO `tb_donor` (`id_donor`, `nama`, `golongan_darah`, `tanggal_donor`, `id_jadwal`) VALUES
(4, 'Amiluddin', 'B', '2023-02-25 10:36:37', 6),
(5, 'dr. Evy Andrianti ', 'B', '2023-02-25 10:37:09', 6),
(6, 'Santi', 'A', '2023-02-25 10:37:39', 6),
(7, 'Lukman Amd.kep', 'A', '2023-02-25 10:38:09', 6),
(8, 'Budiati', 'O', '2023-02-25 10:38:32', 6),
(9, 'Suardi', 'O', '2023-02-25 10:38:55', 6),
(10, 'Nurdin', 'O', '2023-02-25 10:39:07', 6),
(11, 'Amanda', 'AB', '2023-02-25 10:39:52', 6),
(12, 'Haslia', 'AB', '2023-02-25 10:40:07', 6),
(13, 'Hendra', 'O', '2023-02-25 10:41:48', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_jadwal`
--

CREATE TABLE `tb_jadwal` (
  `id_jadwal` int(11) NOT NULL,
  `hari` varchar(10) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_jadwal`
--

INSERT INTO `tb_jadwal` (`id_jadwal`, `hari`, `tanggal`, `jam`, `lokasi`) VALUES
(2, 'Selasa', '2022-12-07', '09:00:00', 'Jl. A.Yani No.75 Singkawang'),
(3, 'Senin', '2022-12-13', '10:00:00', 'Jl. A.Yani No.75 Singkawang'),
(5, 'Rabu', '2023-02-22', '09:00:00', 'Kelurahan Labuang Majene'),
(6, 'Sabtu', '2023-02-25', '09:00:00', 'Smp Neg 1 Majene, Link Pangali Ali'),
(7, 'Sabtu', '2023-02-25', '02:00:00', 'UTD RSUD MAJENE'),
(8, 'Jumat', '2023-03-03', '09:00:00', 'Pengadilan Negri Majene'),
(9, 'Rabu', '2023-03-08', '09:00:00', 'Desa Bonde, Kec Pamboang, Kab Majene'),
(10, 'Rabu', '2023-03-15', '09:00:00', 'Rutan Kelas IIB Kab. Majene'),
(11, 'Kamis', '2023-03-16', '09:00:00', 'Kelurhan Galung, Kab. Majene'),
(12, 'Senin', '2023-03-20', '09:00:00', 'Kelurahan Baurung'),
(13, 'Selasa', '2023-03-21', '10:00:00', 'DPK PPNI RSUD MAJENE'),
(14, 'Selasa', '2023-03-21', '09:30:00', 'Kantor Samsat Kab. Majene'),
(15, 'Rabu', '2023-05-10', '09:00:00', 'PKM Banggae I Kab. Majene'),
(16, 'Kamis', '2023-05-11', '09:00:00', 'Kelurahan Baru Kab. Majene'),
(17, 'Senin', '2023-05-15', '09:00:00', 'PKM Banggae II, Kab. Majene'),
(18, 'Rabu', '2023-05-24', '09:00:00', 'Masjid Pangali Ali'),
(19, 'Jumat', '2023-05-26', '09:00:00', 'PKM Totoli Kab. Majene'),
(20, 'Senin ', '2023-05-29', '08:00:00', 'Kantor Kelurahan Rangas'),
(21, 'Selasa', '2023-05-30', '09:00:00', 'Kantor Kodim Majene'),
(22, 'Selasa', '2023-06-13', '08:00:00', 'Aula Polres Majene'),
(23, 'Rabu', '2023-06-14', '09:00:00', 'TC Center Unsulbar'),
(24, 'Jumat', '2023-06-16', '08:00:00', 'Stikes Bina Bangsa Majene'),
(25, 'Kamis', '2023-06-22', '08:00:00', 'Aula SMKN 2 Majene'),
(26, 'Sabtu', '2023-06-24', '09:00:00', 'PKM Lembang Majene'),
(27, 'Jumat', '2023-07-07', '09:00:00', 'Kantor Pajak Kab. Majene'),
(28, 'Senin', '2023-07-10', '04:00:00', 'Pelataran Stadion Kab, Majene'),
(29, 'Selasa ', '2023-07-11', '09:00:00', 'Kantor Kejaksaan Negri Kab. Majene');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kebutuhan`
--

CREATE TABLE `tb_kebutuhan` (
  `id_kebutuhan` int(11) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `no_rm` varchar(20) NOT NULL,
  `nama_os` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `permintaan` varchar(20) NOT NULL,
  `golongan_darah` varchar(3) NOT NULL,
  `dokter` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_kebutuhan`
--

INSERT INTO `tb_kebutuhan` (`id_kebutuhan`, `tanggal`, `no_rm`, `nama_os`, `alamat`, `permintaan`, `golongan_darah`, `dokter`) VALUES
(2, '2022-12-10 12:04:31', '1565423', 'Andi', 'Jl.Rawasari', '6', 'O', 'Zainudin'),
(3, '2023-02-27 13:23:54', '-', 'Andrianti ', 'Parabaya, majene', '3', 'O', 'dr Zulfatma SpOG '),
(4, '2023-02-27 13:25:29', '179910', 'Muh Harus', 'Lembang', '2', 'A', 'dr. H.Muh Amjad '),
(15, '2023-03-13 07:24:53', '204796', 'Ny. Hastuti', 'Tamo dhua', '6', 'B', 'dr. Zulfatma Sp.OG '),
(16, '2023-03-14 14:00:17', '204931', 'Ny Nur Arsy Amelia', 'Lembang Majene', '2', 'A', 'dr. Zulfatma SpOG '),
(19, '2023-03-14 14:02:04', '.', 'Nn. Silva Arifa', 'Luaor', '3', 'B', 'dr. Sulfadly');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_stok`
--

CREATE TABLE `tb_stok` (
  `id_stok` int(11) NOT NULL,
  `kode_darah` varchar(20) NOT NULL,
  `golongan_darah` varchar(3) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_stok`
--

INSERT INTO `tb_stok` (`id_stok`, `kode_darah`, `golongan_darah`, `keterangan`) VALUES
(60, 'Wbc/Prc', 'B', '15 Bag'),
(68, 'Prc', 'AB', '1 Bag'),
(69, 'Prc.Wb', 'O', '10 bag'),
(71, 'Prc.Wbc', 'B', '10 Bag');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nik` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(40) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `tempat_lahir` varchar(20) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `no_telpon` varchar(15) NOT NULL,
  `berat_badan` varchar(3) NOT NULL,
  `tinggi_badan` varchar(3) NOT NULL,
  `golongan_darah` varchar(2) NOT NULL,
  `level` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id_user`, `nama`, `nik`, `email`, `password`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telpon`, `berat_badan`, `tinggi_badan`, `golongan_darah`, `level`) VALUES
(1, 'Andi Rommy Rizky Risyandi', '123123123123', 'andirommy5@gmail.com', '32f965dfb6fb1165fa28f5c9a182c9bbae45cb7f', 'Laki-laki', 'Pontianak', '1997-11-26', 'Jl.Rawasari', '089516842246', '75', '162', 'O', 'user'),
(2, 'Admin', '156464654646', 'risyandirommy@gmail.com', 'd09c1889c7ffaed39a054ba8f448ae9519f53562', '', '', '0000-00-00', '', '', '', '', '', 'admin'),
(6, 'Evy Adrianti ', '7605086702750001', 'evyadrianti@gmail.com', '3bfd21f22082291a42b9b6b7a9905ee606a6f7cd', 'Perempuan', 'UJUNG PANDANG', '1975-02-27', 'Jl Hertasning Lembang Kel.Lembang , Kec Banggae Timur', '085230914740', '93', '167', 'B', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_berita`
--
ALTER TABLE `tb_berita`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indeks untuk tabel `tb_donor`
--
ALTER TABLE `tb_donor`
  ADD PRIMARY KEY (`id_donor`),
  ADD KEY `tanggal_donor` (`tanggal_donor`),
  ADD KEY `id_jadwal` (`id_jadwal`);

--
-- Indeks untuk tabel `tb_jadwal`
--
ALTER TABLE `tb_jadwal`
  ADD PRIMARY KEY (`id_jadwal`);

--
-- Indeks untuk tabel `tb_kebutuhan`
--
ALTER TABLE `tb_kebutuhan`
  ADD PRIMARY KEY (`id_kebutuhan`),
  ADD UNIQUE KEY `no_rm` (`no_rm`);

--
-- Indeks untuk tabel `tb_stok`
--
ALTER TABLE `tb_stok`
  ADD PRIMARY KEY (`id_stok`),
  ADD UNIQUE KEY `kode_darah` (`kode_darah`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id_user`),
  ADD KEY `nik` (`nik`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_berita`
--
ALTER TABLE `tb_berita`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tb_donor`
--
ALTER TABLE `tb_donor`
  MODIFY `id_donor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `tb_jadwal`
--
ALTER TABLE `tb_jadwal`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `tb_kebutuhan`
--
ALTER TABLE `tb_kebutuhan`
  MODIFY `id_kebutuhan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `tb_stok`
--
ALTER TABLE `tb_stok`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `tb_donor`
--
ALTER TABLE `tb_donor`
  ADD CONSTRAINT `tb_donor_ibfk_1` FOREIGN KEY (`id_jadwal`) REFERENCES `tb_jadwal` (`id_jadwal`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
