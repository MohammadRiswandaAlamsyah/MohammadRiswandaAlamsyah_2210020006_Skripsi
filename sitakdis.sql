-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 25, 2026 at 01:24 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sitakdis`
--

-- --------------------------------------------------------

--
-- Table structure for table `arsip_surat`
--

CREATE TABLE `arsip_surat` (
  `id_arsip` int(11) NOT NULL,
  `id_surat` int(11) DEFAULT NULL,
  `tanggal_arsip` date DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `id_disposisi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `arsip_surat`
--

INSERT INTO `arsip_surat` (`id_arsip`, `id_surat`, `tanggal_arsip`, `keterangan`, `id_disposisi`) VALUES
(10, 21, '2026-05-30', 'Telah dilakukan tindak lanjut, diarsipkan', 20),
(11, 22, '2026-06-02', 'Telah dilakukan tindak lanjut', 21),
(12, 24, '2026-06-21', 'Telah menghadiri seminar', 23),
(13, 25, '2026-06-22', 'Telah menghadiri acara sosialisasi', 24),
(14, 26, '2026-06-22', 'Rapat telah dilaksanakan', 25),
(15, 27, '2026-06-22', 'Telah melaksanakan sosialisasi', 26),
(16, 30, '2026-06-22', 'Telah melaksanakan seminar', 27);

-- --------------------------------------------------------

--
-- Table structure for table `disposisi_per_pejabat`
--

CREATE TABLE `disposisi_per_pejabat` (
  `id_riwayat` int(11) NOT NULL,
  `id_disposisi` int(11) DEFAULT NULL,
  `id_arsip_surat` int(11) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `disposisi_per_pejabat`
--

INSERT INTO `disposisi_per_pejabat` (`id_riwayat`, `id_disposisi`, `id_arsip_surat`, `status`) VALUES
(11, 20, 10, 'Selesai'),
(12, 21, 11, 'Selesai'),
(13, 23, 12, 'Selesai'),
(14, 24, 13, 'Selesai'),
(15, 25, 14, 'Selesai'),
(16, 26, 15, 'Selesai'),
(17, 27, 16, 'Selesai');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `id_surat` int(11) DEFAULT NULL,
  `sifat` varchar(50) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `id_disposisi` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `id_surat`, `sifat`, `deskripsi`, `id_disposisi`) VALUES
(4, 21, 'Penting', 'Penyuluhan diperlukan', 20),
(5, 22, 'Penting', 'Rapat penting', 21),
(7, 24, 'Biasa', 'Acara seminar', 23),
(8, 25, 'Biasa', 'Menghadiri sosialisasi ', 24),
(9, 27, 'Segera', 'Menghadiri rapat penting', 25),
(10, 27, 'Biasa', 'Menghadiri sosialisasi', 26),
(11, 30, 'Penting', 'Menghadiri seminar anak-anak', 27);

-- --------------------------------------------------------

--
-- Table structure for table `monitoring_hasil_disposisi_surat`
--

CREATE TABLE `monitoring_hasil_disposisi_surat` (
  `id_monitoring` int(11) NOT NULL,
  `id_disposisi` int(11) DEFAULT NULL,
  `id_arsip` int(11) DEFAULT NULL,
  `waktu_penyelesaian` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `monitoring_hasil_disposisi_surat`
--

INSERT INTO `monitoring_hasil_disposisi_surat` (`id_monitoring`, `id_disposisi`, `id_arsip`, `waktu_penyelesaian`) VALUES
(6, 20, 10, 1),
(7, 21, 11, 0),
(8, 23, 12, 2),
(9, 24, 13, 0),
(10, 26, 14, 0),
(11, 26, 15, 0),
(12, 27, 16, 0);

-- --------------------------------------------------------

--
-- Table structure for table `penginputan_disposisi_surat`
--

CREATE TABLE `penginputan_disposisi_surat` (
  `id_disposisi` int(11) NOT NULL,
  `id_surat` int(11) DEFAULT NULL,
  `tanggal_disposisi` date DEFAULT NULL,
  `instruksi` text DEFAULT NULL,
  `ditujukan_ke` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penginputan_disposisi_surat`
--

INSERT INTO `penginputan_disposisi_surat` (`id_disposisi`, `id_surat`, `tanggal_disposisi`, `instruksi`, `ditujukan_ke`) VALUES
(20, 21, '2026-05-29', 'Harap segera tindak lanjut', 'Sekretaris, Kabid KB'),
(21, 22, '2026-06-02', 'Harap segera tindak lanjut', 'Kabid PPA, Kabid UPTD PPA'),
(23, 24, '2026-06-19', 'Harap menghadiri', 'Kabid KHPK'),
(24, 25, '2026-06-22', 'Harap menghadiri', 'Kabid KB'),
(25, 26, '2026-06-22', 'Harap segera tindak lanjut', 'Kabid UPTD PPA'),
(26, 27, '2026-06-22', 'Harap menghadiri', 'Sekretaris'),
(27, 30, '2026-06-22', 'Harap menghadiri', 'Kabid PPA');

-- --------------------------------------------------------

--
-- Table structure for table `penyampaian_hasil_disposisi_surat`
--

CREATE TABLE `penyampaian_hasil_disposisi_surat` (
  `id_hasil` int(11) NOT NULL,
  `id_disposisi` int(11) DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `diterima` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `penyampaian_hasil_disposisi_surat`
--

INSERT INTO `penyampaian_hasil_disposisi_surat` (`id_hasil`, `id_disposisi`, `tanggal_selesai`, `diterima`) VALUES
(18, 20, '2026-05-30', 'Staf'),
(19, 21, '2026-06-02', 'Staf'),
(20, 23, '2026-06-20', 'Kabid KHPK'),
(21, 24, '2026-06-22', 'Staf'),
(22, 25, '2026-06-22', 'Kabid UPTD PPA'),
(23, 26, '2026-06-22', 'Sekretaris'),
(24, 27, '2026-06-22', 'Staf');

-- --------------------------------------------------------

--
-- Table structure for table `rkp`
--

CREATE TABLE `rkp` (
  `id_rkp` int(11) NOT NULL,
  `id_disposisi` int(11) DEFAULT NULL,
  `id_monitoring` int(11) DEFAULT NULL,
  `catatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rkp`
--

INSERT INTO `rkp` (`id_rkp`, `id_disposisi`, `id_monitoring`, `catatan`) VALUES
(8, 20, 6, 'Pengelolaan surat dilakukan dengan sesuai'),
(9, 21, 7, 'Dilakukan tindak lanjut dengan waktu yang cepat'),
(10, 23, 8, 'Telah menghadiri acara dengan sesuai '),
(11, 24, 9, 'Dilakukan tindak lanjut dengan waktu yang cepat'),
(12, 25, 10, 'Pengelolaan surat dilakukan dengan cepat'),
(13, 26, 11, 'Dilakukan tindak lanjut dengan waktu yang cepat'),
(14, 27, 12, 'Pengelolaan surat dilakukan dengan cepat');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id_surat` int(11) NOT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `tanggal_diterima` date DEFAULT NULL,
  `pengirim` varchar(150) DEFAULT NULL,
  `perihal` varchar(200) DEFAULT NULL,
  `file_surat` varchar(200) DEFAULT NULL,
  `qr_code` varchar(255) DEFAULT NULL,
  `no_urut_penerimaan` int(11) DEFAULT NULL,
  `tracking_status` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id_surat`, `nomor_surat`, `tanggal_surat`, `tanggal_diterima`, `pengirim`, `perihal`, `file_surat`, `qr_code`, `no_urut_penerimaan`, `tracking_status`) VALUES
(21, '123/ABC', '2026-05-29', '2026-05-29', 'Dinas Sosial', 'Penyuluhan', 'uploads/surat/1781744587_176f5e7af4482d251802.docx', 'qr/1781744587_176f5e7af4482d251802.docx.png', 1, 'ARSIP SURAT'),
(22, '456/DEF', '2026-06-02', '2026-06-02', 'Sekretariat', 'Rapat', 'uploads/surat/1781744649_b49481c07d6712bdf5e2.docx', 'qr/1781744649_b49481c07d6712bdf5e2.docx.png', 2, 'ARSIP SURAT'),
(24, '789/GHI', '2026-06-18', '2026-06-18', 'Dinas Lingkungan Hidup', 'Undangan Seminar', 'uploads/surat/1782103977_13ca866efeb4fbd84b92.docx', 'qr/1782103977_13ca866efeb4fbd84b92.docx.png', 3, 'ARSIP SURAT'),
(25, '012/JKL', '2026-06-22', '2026-06-22', 'Dinas Sosial', 'Sosialisasi', 'uploads/surat/1782104105_0dbb7e0707003a3ffc02.docx', 'qr/1782104105_0dbb7e0707003a3ffc02.docx.png', 4, 'ARSIP SURAT'),
(26, '1234/MNO', '2026-06-22', '2026-06-22', 'Dinas Lingkungan Hidup', 'Rapat', 'uploads/surat/1782104193_7b21281fc108ae7c1360.docx', 'qr/1782104193_7b21281fc108ae7c1360.docx.png', 5, 'ARSIP SURAT'),
(27, '5678/MNOP', '2026-06-22', '2026-06-22', 'Dinas Lingkungan Hidup', 'Sosialisasi', 'uploads/surat/1782104263_7e9eaf0525d9bc9d18e2.docx', 'qr/1782104263_7e9eaf0525d9bc9d18e2.docx.png', 6, 'ARSIP SURAT'),
(30, '1234/ABCD', '2026-06-22', '2026-06-22', 'TARA', 'Seminar', 'uploads/surat/1782106554_6c97d5cb10ad755b8397.docx', 'qr/1782106554_6c97d5cb10ad755b8397.docx.png', 7, 'ARSIP SURAT');

-- --------------------------------------------------------

--
-- Table structure for table `user_sistem`
--

CREATE TABLE `user_sistem` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `jabatan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_sistem`
--

INSERT INTO `user_sistem` (`id_user`, `username`, `password`, `email`, `role`, `jabatan`) VALUES
(6, 'Kepala Dinas', 'kepaladinas123', 'kepaladinas133@gmail.com', 'Pimpinan', 'Kepala Dinas'),
(7, 'Sekretaris', 'sekretaris123', 'sekretaris133@gmail.com', 'Pegawai', 'Sekretaris'),
(8, 'Kabid KB', 'kabidkb123', 'kabidkb133@gmail.com', 'Pegawai', 'Kabid KB'),
(9, 'Admin', 'admin123', 'admindinas133@gmail.com', 'Admin', 'Admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `arsip_surat`
--
ALTER TABLE `arsip_surat`
  ADD PRIMARY KEY (`id_arsip`),
  ADD KEY `id_surat` (`id_surat`),
  ADD KEY `fk_id_disposisi` (`id_disposisi`);

--
-- Indexes for table `disposisi_per_pejabat`
--
ALTER TABLE `disposisi_per_pejabat`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_disposisi` (`id_disposisi`),
  ADD KEY `fk_id_arsip_surat` (`id_arsip_surat`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD KEY `id_surat` (`id_surat`),
  ADD KEY `fk_kategori_disposisi` (`id_disposisi`);

--
-- Indexes for table `monitoring_hasil_disposisi_surat`
--
ALTER TABLE `monitoring_hasil_disposisi_surat`
  ADD PRIMARY KEY (`id_monitoring`),
  ADD KEY `id_disposisi` (`id_disposisi`),
  ADD KEY `id_arsip` (`id_arsip`);

--
-- Indexes for table `penginputan_disposisi_surat`
--
ALTER TABLE `penginputan_disposisi_surat`
  ADD PRIMARY KEY (`id_disposisi`),
  ADD KEY `id_surat` (`id_surat`);

--
-- Indexes for table `penyampaian_hasil_disposisi_surat`
--
ALTER TABLE `penyampaian_hasil_disposisi_surat`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `id_disposisi` (`id_disposisi`);

--
-- Indexes for table `rkp`
--
ALTER TABLE `rkp`
  ADD PRIMARY KEY (`id_rkp`),
  ADD KEY `id_disposisi` (`id_disposisi`),
  ADD KEY `rkp_ibfk_2` (`id_monitoring`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id_surat`);

--
-- Indexes for table `user_sistem`
--
ALTER TABLE `user_sistem`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `arsip_surat`
--
ALTER TABLE `arsip_surat`
  MODIFY `id_arsip` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `disposisi_per_pejabat`
--
ALTER TABLE `disposisi_per_pejabat`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `monitoring_hasil_disposisi_surat`
--
ALTER TABLE `monitoring_hasil_disposisi_surat`
  MODIFY `id_monitoring` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `penginputan_disposisi_surat`
--
ALTER TABLE `penginputan_disposisi_surat`
  MODIFY `id_disposisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `penyampaian_hasil_disposisi_surat`
--
ALTER TABLE `penyampaian_hasil_disposisi_surat`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `rkp`
--
ALTER TABLE `rkp`
  MODIFY `id_rkp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id_surat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `user_sistem`
--
ALTER TABLE `user_sistem`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `arsip_surat`
--
ALTER TABLE `arsip_surat`
  ADD CONSTRAINT `arsip_surat_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_masuk` (`id_surat`),
  ADD CONSTRAINT `fk_id_disposisi` FOREIGN KEY (`id_disposisi`) REFERENCES `penginputan_disposisi_surat` (`id_disposisi`);

--
-- Constraints for table `disposisi_per_pejabat`
--
ALTER TABLE `disposisi_per_pejabat`
  ADD CONSTRAINT `disposisi_per_pejabat_ibfk_1` FOREIGN KEY (`id_disposisi`) REFERENCES `penginputan_disposisi_surat` (`id_disposisi`),
  ADD CONSTRAINT `fk_id_arsip_surat` FOREIGN KEY (`id_arsip_surat`) REFERENCES `arsip_surat` (`id_arsip`);

--
-- Constraints for table `kategori`
--
ALTER TABLE `kategori`
  ADD CONSTRAINT `fk_kategori_disposisi` FOREIGN KEY (`id_disposisi`) REFERENCES `penginputan_disposisi_surat` (`id_disposisi`),
  ADD CONSTRAINT `kategori_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_masuk` (`id_surat`);

--
-- Constraints for table `monitoring_hasil_disposisi_surat`
--
ALTER TABLE `monitoring_hasil_disposisi_surat`
  ADD CONSTRAINT `monitoring_hasil_disposisi_surat_ibfk_1` FOREIGN KEY (`id_disposisi`) REFERENCES `penginputan_disposisi_surat` (`id_disposisi`),
  ADD CONSTRAINT `monitoring_hasil_disposisi_surat_ibfk_2` FOREIGN KEY (`id_arsip`) REFERENCES `arsip_surat` (`id_arsip`);

--
-- Constraints for table `penginputan_disposisi_surat`
--
ALTER TABLE `penginputan_disposisi_surat`
  ADD CONSTRAINT `penginputan_disposisi_surat_ibfk_1` FOREIGN KEY (`id_surat`) REFERENCES `surat_masuk` (`id_surat`);

--
-- Constraints for table `penyampaian_hasil_disposisi_surat`
--
ALTER TABLE `penyampaian_hasil_disposisi_surat`
  ADD CONSTRAINT `penyampaian_hasil_disposisi_surat_ibfk_1` FOREIGN KEY (`id_disposisi`) REFERENCES `penginputan_disposisi_surat` (`id_disposisi`);

--
-- Constraints for table `rkp`
--
ALTER TABLE `rkp`
  ADD CONSTRAINT `rkp_ibfk_1` FOREIGN KEY (`id_disposisi`) REFERENCES `penginputan_disposisi_surat` (`id_disposisi`),
  ADD CONSTRAINT `rkp_ibfk_2` FOREIGN KEY (`id_monitoring`) REFERENCES `monitoring_hasil_disposisi_surat` (`id_monitoring`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
