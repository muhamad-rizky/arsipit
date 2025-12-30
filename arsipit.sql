-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 04:17 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arsipit`
--

-- --------------------------------------------------------

--
-- Table structure for table `surat_keluar`
--

CREATE TABLE `surat_keluar` (
  `id` int(11) NOT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `isi_singkat` text DEFAULT NULL,
  `kepada` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `link_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_keluar`
--

INSERT INTO `surat_keluar` (`id`, `tanggal_surat`, `nomor_surat`, `isi_singkat`, `kepada`, `keterangan`, `link_file`) VALUES
(1, '2025-05-28', '1008/KP.09.01/1.4/V/2025', 'ST Lembur IT Perkantoran Periode Juni', 'Direktur Teknik', 'Perta Sudah Selesai dan sudah dikirim Ke bagian Keuangan ', 'https://drive.google.com/file/d/19EWPCsPo0R_ORMho4LXbNnvnQI6hkfrd/view?usp=drive_link'),
(2, '2025-06-30', '1242/KP.09.01/1.4/VI/2025', 'ST Lembur IT Perkantoran Periode Juli', 'Direktur Teknik', 'Perta Sudah selesai & dikirim ke bagian keuangan', 'https://drive.google.com/file/d/1Kde_VuWwKOSUxbJ92-Usgr-xLCqAaVSp/view'),
(3, '2025-07-29', '1477/KP.09.01/1.4/VII/2025', 'ST Lembur IT Perkantoran Periode Agustus', 'Direktur Teknik', 'Perta Sudah Selesai dan sudah dikirim Ke bagian Keuangan', 'https://drive.google.com/file/d/18UyINHa_xXB6-AhI0yST1aTIE08jPzyQ/view'),
(18, '2025-08-29', '1736/KP.09.01/I.4/VIII/2025', 'ST Lembur IT Perkantoran Periode September', 'Direktur Teknik', 'Perta sudah selesai dan dikirim ke bagian keuangan', 'https://drive.google.com/file/d/1FlmNM1ebnc7PW6IzZYbtZYl7rzcPvyN5/view?usp=drive_link'),
(19, '2025-10-31', '2278/KP.09.01/1.4/X/2025', 'Permohonan Izin Dalam Rangka BAST Instalasi Infrastruktur Internet GSM/LTE Pendukung NMS Transmisi Sie TVRI Stasiun Nusa Tenggara Timur', 'Direktur Teknik', '-', 'https://drive.google.com/file/d/108WUOhxr91iEYQFST0GFxJgv14OHQsob/view?usp=drive_link'),
(20, '2025-10-31', '2277/KP.09.01/1.4/X/2025', 'Permohonan Izin Dalam Rangka Monitoring Infrastruktur Jaringan VPN dan Metro E Pendukung Penyiaran LPP TVRI Stasiun Bengkulu', 'Direktur Teknik', '-', 'https://drive.google.com/file/d/1VzHbvuA_tuBq6plBRw1AbLhlzMlhJc2N/view?usp=drive_link'),
(21, '2025-10-31', '2279/KP.09.01/1.4/X/2025', 'Permohonan Izin Dalam Rangka BAST Instalasi Infrastruktur Internet GSM/LTE Pendukung NMS Transmisi Sambas TVRI Stasiun Kalimantan Barat', 'Direktur Teknik', '-', 'https://drive.google.com/file/d/1U2BdmLeVHDJOhrH4VdDDp_XzzE2LHu_U/view?usp=drive_link'),
(22, '2025-10-31', '2281/KP.09.01/1.4/X/2025', 'Permohonan Izin Dalam Rangka BAST Instalasi Infrastruktur Internet GSM/LTE Pendukung NMS Transmisi Painan TVRI Stasiun Sumatera Barat', 'Direktur Teknik', '-', 'https://drive.google.com/file/d/1_8Zwj02Qle4vJDfOkRZSqSeLRaHtReHr/view?usp=drive_link'),
(23, '2025-10-31', '2282/KP.09.01/1.4/X/2025', 'Permohonan Izin Dalam Rangka BAST Instalasi Infrastruktur Internet GSM/LTE Pendukung NMS Transmisi Painan TVRI Stasiun', 'Direktur Teknik', '-', 'https://drive.google.com/file/d/1Os6Uwwp448nPAxz5K4NHBcdUSOysJ-9j/view?usp=drive_link');

-- --------------------------------------------------------

--
-- Table structure for table `surat_masuk`
--

CREATE TABLE `surat_masuk` (
  `id` int(11) NOT NULL,
  `tanggal_surat` date DEFAULT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `sifat_surat` enum('Biasa','Penting','Segera','Rahasia') DEFAULT NULL,
  `disposisi_dari` varchar(100) DEFAULT NULL,
  `nomor_agenda_disposisi` varchar(100) DEFAULT NULL,
  `tanggal_disposisi` date DEFAULT NULL,
  `isi_singkat` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `tindak_lanjut_katim` text DEFAULT NULL,
  `link_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `surat_masuk`
--

INSERT INTO `surat_masuk` (`id`, `tanggal_surat`, `nomor_surat`, `sifat_surat`, `disposisi_dari`, `nomor_agenda_disposisi`, `tanggal_disposisi`, `isi_singkat`, `catatan`, `tindak_lanjut_katim`, `link_file`) VALUES
(1, '2025-01-07', '32/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 01', '2025-01-08', 'Permohonan Petugas dan Fasilitas IT untuk Pelantikan Sumpah/Janji Pejabat Struktural', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/18UXa5_RyxP52K-8qcjUcBw-Nd-JrgMIg/view'),
(2, '2025-01-07', '33/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 02', '2025-01-08', 'Permohonan Bantuan Peralatan IT dan Media Baru', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1xHz5FfpQRuyGVq2DYsb6HpwFwX5oWowa/view'),
(3, '2025-01-03', '10/HM.00.16/I.5.I.5/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 03', '2025-01-08', 'Permohonan Izin Praktik Kerja Lapangan Siswa SMK Insan Cendekia Jakarta', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/19CW04z0afyfQOoZLCmP98BBd9yTksIbp/view'),
(4, '2025-01-03', '9/HM.00.16/I.5.I.5/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 04', '2025-01-08', 'Permohonan Izin Praktik Kerja Lapangan Mahasiswa Universitas Bina Nusantara', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1wo2BKNPN_hGShdwpOCcPPbxdHH5sQhdH/view'),
(5, '2024-12-09', '3290/INTERNAL/XII/2024', 'Biasa', 'KPP TIMB', 'No. Agenda 05', '2025-01-09', 'Permohonan Kajian & Persetujuan Sewa Peralatan LED, Sound System Produksi \"Natal\"', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1K5Tn5UQXiZdFoouQJwveJ2ZlV8fa_Xfk/view'),
(6, '2024-12-23', '3366/INTERNAL/XII/2024', 'Biasa', 'KPP TIMB', 'No. Agenda 06', '2025-01-09', 'Permohonan Pembuatan E-mail Pegawai', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/14yG3-ZwHONbbH-7-RYydSrkrsoVpAZlw/view'),
(7, '2025-01-07', '36/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 07', '2025-01-09', 'Penyampaian Pembagian Tugas Pembidangan (Koord. Bidang)', 'Noted KPP TIMB: Ditindaklanjuti, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/13IhxIaJoozEjpZhVbUCRZb3n8Wk4YFfL/view'),
(8, '2025-01-02', '5/HM.00.16/I.5.I.5/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 08', '2025-01-13', 'Permohonan Izin Praktik Kerja Lapangan Siswa SMK Satria', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1hf0COlwMqxKqEr7FFs9flIa_Zxr3skri/view'),
(12, '2025-01-14', '103/INTERNAL/I/2025', 'Penting', 'KPP TIMB', 'No. Agenda 11', '2025-01-17', 'Penyampaian SPT Tahunan ASN LPP TVRI Tahun 2023', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui, Informasikan', 'Selesai', 'https://drive.google.com/file/d/1i4fedOlAUL3WWhKHqkA-wsQD9XqnTwEU/view?usp=drive_link'),
(13, '2025-01-14', '104/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 12', '2025-01-17', 'Permohonan Pengadaan Jalur LAN (Local Area Network)\r\n', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu\r\n', 'Selesai', 'https://drive.google.com/file/d/1xaPWgf2l138q2-RRi0Y1k_OJYH1amlHP/view'),
(14, '2025-01-21', '156/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 15', '2025-01-30', 'Permohonan Penambahan Kapasitas Server\r\n', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1BNCGMBP6C4-9jpNZQ6TdrayDfOE4-dWm/view'),
(17, '2025-01-16', '122/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 16', '2025-02-03', 'Permohonan Pengadaan Barang Inventaris', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1GssiDKFCMYwuIo6dSMqu3Dogf3kg0_gt/view?usp=drive_link'),
(18, '2025-01-16', '123/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 17', '2025-02-03', 'Permohonan Komputer Meja Penyiar Studio 2', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1q91liSw74X5uVEoAmMh7ag7BJmteUZMe/view?usp=drive_link'),
(20, '2025-01-24', '204/INTERNAL/I/2025', 'Penting', 'KPP TIMB', 'No. Agenda 19', '2025-02-03', 'Efisiensi belanja dalam Pelaksanaan APBN dan APBD Tahun Anggaran 2025', 'Note KPP TIMB: Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/17JS8g-VIt9x19pto1NTUPQO7EwMYcEX-/view?usp=drive_link'),
(21, '2025-01-24', '205/INTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 20', '2025-02-06', 'Permohonan Wifi Router Sophos', 'Noted KPP TIMB: Ketersediaan Anggaran, Diteliti/Dipelajari/Dikaji, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1m1Fs7YNOGCnrknchQ5G9Mm53e28tttPM/view?usp=drive_link'),
(22, '2025-02-03', '258/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 22', '2025-02-06', 'Proses Peninjauan Aplikasi E-Layanan Kerja oleh Google LLC', 'Noted KPP TIMB: disposisi dirtek, Untuk Diketahui, Informasikan', 'Selesai', 'https://drive.google.com/file/d/1sYX9FyL_bs1MadWXqMzRnU42QGWnE2ps/view?usp=drive_link'),
(23, '2025-02-04', '271/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 23', '2025-02-06', 'Pemasangan Internet dan LAN pada Gedung Pengelola BMN', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/18h7mOGtDY8KYie2HqqcaPgU4G_Z77Ap8/view?usp=drive_link'),
(24, '2025-02-04', '11/EKSTERNAL/I/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 24', '2025-02-06', 'Permohonan Fasilitas Zoom Teleconference', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/13ASCXWN0wCBkpd2rT1eOFb7MjqQRk_sD/view?usp=drive_link'),
(25, '2025-02-10', '317/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 25', '2025-02-19', 'Pengadaan Cloud untuk Tiketing Studio Alam', 'Note KPP TIMB: Diteliti/Dipelajari/Dikaji,  Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/14IeEqzpvbw1rlZE19oDI5e7hT0Ufj1yR/view?usp=drive_link'),
(26, '2025-02-14', '360/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 27', '2025-02-19', 'Permintaan Nama-Nama Panitia Latsar CPNS', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1HaN1fXGuPrHoLgR4NfF2hVWjA_8P3Pb9/view?usp=drive_link'),
(27, '2025-02-14', '358/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 39', '2025-02-19', 'Permohonan Pembayaran Langganan Fiber Optic', 'Note KPP TIMB: Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1-PKmhU_9xCMTGbs5CZQAa8BASPlE1u9Q/view?usp=drive_link'),
(28, '2025-02-13', '347/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 28', '2025-03-04', 'Perbaikan Peralatan Teknik', 'Note KPP TIMB: Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/152p62CJxMIw3y_WXTBo4yU1Lmt9taPWu/view?usp=drive_link'),
(29, '2025-03-04', '473/INTERNAL/III/2025', 'Biasa', 'KPP TIMB', '-', '2025-03-07', 'Pembukaan Uji Kompetensi Kenaikan Jenjang dan Perpindahan Jabfung Bidang Siaran', 'Noted KPP TIMB: Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1GdJVUbX_86vNP7IECRzLzA_ahynw0Mqh/view?usp=drive_link'),
(30, '2025-01-30', '235/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 30', '2025-05-06', 'Permohonan Lembur TI Perkantoran Periode Februari 2025', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1toP5aWOXvAuDv_1tdnZSrMaKaOKY3H3P/view?usp=drive_link'),
(31, '2025-02-21', '409/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 31', '2025-05-06', 'Permohonan Izin Instalasi Jaringan Internet di  Studio Alam Depok', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1IIPlN8q4cBauOb9HJjGtpoGl75VRXn_N/view?usp=drive_link'),
(32, '2025-02-24', '427/INTERNAL/II/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 32', '2025-05-06', 'Permoohonan Lembur Periode Maret 2025 Satuan Kerja IT Perkantoran', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Ok', 'https://drive.google.com/file/d/1P8lCOn-M0t4H5Q4k0UILGSXPD-ms7L72/view?usp=drive_link'),
(33, '2025-03-24', '596/INTERNAL/III/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 33', '2025-05-06', 'Permohonan Lembur Hari Raya Nyepi, Idul Fitri dan Cuti Bersama TI Perkantoran', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Ok', 'https://drive.google.com/file/d/19qQcWOW6k9ODqch-_WuAz4uLHyOTJFsq/view?usp=drive_link'),
(34, '2025-05-06', '-', 'Biasa', 'KPP TIMB', 'No. Agenda 34', '2025-05-07', 'Permohonan Perminataan Penarikan Jaringan Kabel', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1MVNuTmorrGkU3QgaJ5zp__Sf_QtboBHW/view?usp=drive_link'),
(35, '2025-04-29', '753/INTERNAL/IV/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 35', '2025-05-07', 'Permohonan Kerjasama untuk Memeriksa dan Menyelesaikan Masalah terkait Dugaan Penggunaan Perangkat Lunak Sencha Tidak Berlisensi di LPP TVRI', 'Note KPP TIMB: Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/16JL5hPBMtBFpd-dYY-x0Ajk8H8dnmiyr/view?usp=drive_link'),
(38, '2025-04-22', '698/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 36', '2025-05-16', 'Permoohonan Bantuan Pembuatan Akun Tanda Tangan Elektronik/TTE', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/123f1vO9dlB0mYYwMtvfCieXji58hTmpY/view?usp=drive_link'),
(39, '2025-05-02', '772/INTERNAL/V/2025', 'Penting', 'KPP TIMB', 'No. Agenda 37', '2025-05-14', 'Permohonan Ijin Pemindahan Tiang PJU dan Kabel  Optik', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Ok', 'https://drive.google.com/file/d/14hL-xaf2a8U2IJCGwFdEFYTvqDSl-h0H/view?usp=drive_link'),
(40, '2025-05-02', '774/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 38', '2025-05-16', 'Permohonan Bantuan Pembuatan Akun Tandatangan Elektronik/TTE', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Ok selesai', 'https://drive.google.com/file/d/1j5tyUBN96lrCdankPqDINgqk5XjxtgIr/view?usp=drive_link'),
(41, '2025-05-06', '794/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 39', '2025-05-16', 'Permohonan Fasilitas IT Lantai 12', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Ok', 'https://drive.google.com/file/d/1I5LrmFV99hIWsTpPPepVkFQnj5GZAE97/view?usp=drive_link'),
(42, '2025-05-07', '801/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 40', '2025-05-16', 'Permohonan Izin Integrasi NMS Satuan Transmisi Daerah', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Ok', 'https://drive.google.com/file/d/1WBFOPs8BOKxcaiZm0PD5z0TBi2qwR6Kt/view?usp=drive_link'),
(43, '2025-05-07', '803/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 41', '2025-05-16', 'Permohonan Pengadaan Peralatan Pendukung Aplikasi Keuangan', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1FiGJeCxzfOWO7f6hwV00DVcstBOCaW6J/view?usp=drive_link'),
(44, '2025-05-08', '86/EKSTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 42', '2025-05-16', 'Permohonan Teleconference', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Ok', 'https://drive.google.com/file/d/1TT36Cf3xa1AV_1GJxkA1b92_qgkWpquE/view?usp=drive_link'),
(45, '2025-05-14', '835/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 43', '2025-05-16', 'Permohonan Pemasangan Jaringan Backbone Fiber Optik di TVRI Sulawesi Tengah', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Untuk Diketahui, Koordinasikan', 'Hub PIC Sulteng', 'https://drive.google.com/file/d/1dWq7IYgdh-QbqS0EZ84Nj0rmczOPc8uU/view?usp=drive_link'),
(46, '2025-04-29', '753/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 44', '2025-05-16', 'Permohonan Kerjasama untuk Memeriksa dan Menyelesaikan Masalah terkait Dugaan Penggunaan Perangkat Lunak Sencha Tidak Berlisensi di LPP TVRI', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Aplikasi Aprina', 'https://drive.google.com/file/d/1vEI3aR7bACm-BLs_6K4UR89CreOH5FcA/view?usp=drive_link'),
(47, '2025-05-19', '591/HM.00.16/1.5.1.5/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 45', '2025-05-20', 'Permohonan Izin Praktik Kerja Lapangan Mahasiswa Universitas Bina Sarana Informatika', 'Noted KPP TIMB:Berikan Saran/Masukan, File', 'Ok', 'https://drive.google.com/file/d/1HU6MHtwWjvkd-Ul2tB9CqHDCy5JMVrqf/view?usp=drive_link'),
(48, '2025-05-26', '899/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 46', '2025-05-28', 'Permohonan Akses Login Internet CPNS Direktorat Pengembangan dan Usaha', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1dsB0DoCxAk7NsSuWZFIA7-EZgnHByQeh/view?usp=drive_link'),
(49, '2025-05-26', '900/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 47', '2025-05-28', 'Permohonan Pengadaan Komputer Editing', 'Noted KPP TIMB: Diteliti/Dipelajari/Dikaji, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1ZkJHrQNwu9_IRJ5g8CgUq24ltQ2t4Ebh/view?usp=drive_link'),
(50, '2025-05-15', '847/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No.  Agenda 48', '2025-06-04', 'Pengajuan Peningkatan Kapasitas Internet di Ruang Bag SDM GPO Lt. 8', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1_3XXmibRy5M22lv2lyKnyzDy-Fw3J6AO/view?usp=drive_link'),
(51, '2025-05-16', '856/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 49', '2025-06-04', 'Permohonan Pembuatan email Domain Instansi', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1f4W79c8K_FENTq9eeA39SFqHPltRfvRg/view?usp=drive_link'),
(52, '2025-05-26', '896/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 50', '2025-06-04', 'Penyampaian SK Pindah PNS dan Surat Penugasan PPPK', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Selesai', 'https://drive.google.com/file/d/1Q_rBzxrlunt35nSi-EsRJvBPep9QP5xg/view?usp=drive_link'),
(53, '2025-05-28', '926/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 51', '2025-06-04', 'Permohonan Jam Kerja Produksi (Khusus)', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/14Jql-Zd-Qu1j6soetM7ujb5xQifGFO8g/view?usp=drive_link'),
(54, '2025-06-03', '960/INTERNAL/VI/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 52', '2025-06-04', 'Permohonan Peningkatan Kapasitas Internet di Ruangan Bagian Pengadaan GPO Lt. 8', 'Noted KPP TIMB: Lakukan Kajian Terkait Kebutuhan Bandwith, Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1Swkd63RzIo1Ie4bz8LLqdnht75aB-dll/view?usp=drive_link'),
(55, '2025-06-02', '96/EKSTERNAL/VI/2025', 'Penting', 'KPP TIMB', 'No. Agenda 53', '2025-06-04', 'Permohonan Fasilitas Zoom Teleconference', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui', 'Ok', 'https://drive.google.com/file/d/1hvp161MT-fRbqtHdR6Aytqkunuq-D0VI/view?usp=drive_link'),
(56, '2025-05-26', '908/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 54', '2025-06-12', 'Permintaan Bantuan Pengadaan Aplikasi Magicsoft CG', 'Noted KPP TIMB: Ketersediaan Anggaran, Diteliti/Dipelajari/Dikaji, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1QO5AyPLKPhwgSnEmrrYUzJyiLfHIipG-/view?usp=drive_link'),
(57, '2025-06-03', '951/INTERNAL/VI/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 55', '2025-06-12', 'Pembaharuan Titik Lokasi Kantor Stasiun Penyiaran Daerah dan Satuan Transmisi', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Diketahui, Informasikan', 'Selesai', 'https://drive.google.com/file/d/1UCuQLz5HgArNTVOYDFaackj6U9sHQNh1/view?usp=drive_link'),
(58, '2025-06-03', '953/INTERNAL/VI/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 56', '2025-06-12', 'Penyampaian Peraturan Dewan Direksi Nomor 37 Tahun 2025', 'Noted KPP TIMB: Untuk Diketahui, Informasikan', 'Ok', 'https://drive.google.com/file/d/1jwG6SG3Z3_pxGJa7u9aSa-pH55_oauhV/view?usp=drive_link'),
(59, '2025-05-26', '907/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 58', '2025-06-12', 'Permintaan Bantuan Pengadaan PC & Aplikasi Editing Blackmagic Davinci Resolve Studio V.20', 'Noted KPP TIMB: Diteliti/ Dipelajari/ Dikaji, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1SQla-P9e7xXkBmgH8Lr4EZdErjUrWiq9/view?usp=drive_link'),
(60, '2025-06-16', '1038/INTERNAL/VI/2025', 'Penting', 'KPP TIMB', 'No. Agenda 60', '2025-06-20', 'Perpanjangan Kontrak Non ASN yang tidak ikut Seleksi PPPK TA 2024', 'Noted KPP TIMB: Untuk Diketahui, Informasikan', 'Selesai', 'https://drive.google.com/file/d/1uIIFcdXUBcGEyT-tApksA48oo5qKH7Ao/view?usp=drive_link'),
(61, '2025-06-17', '1042/INTERNAL/V/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 61', '2025-06-20', 'Laporan Kerusakan Alat Transmisi Digital Polimak', 'Noted KPP TIMB: Koordinasi TVRI Papua & Tim Mux Pusat, Ditindaklanjuti, Koordinasikan', 'Ok', 'https://drive.google.com/file/d/1MoQoeUneL164uicF4Uy5jbgaJX8fk5y7/view?usp=drive_link'),
(62, '2025-06-17', '1043/INTERNAL/VI/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 62', '2025-06-20', 'Permohonan Reset Data Pada Laptop', 'Noted KPP TIMB: Diteliti/ Dipelajari/ Dikaji, Koordinasikan', 'Hub PIC BMN (Randi, Bayu)', 'https://drive.google.com/file/d/1_oeuh2ODULyQLTiDvQaCuuts0Slw-0YG/view?usp=drive_link'),
(63, '2025-06-17', '1047/INTERNAL/VI/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 63', '2025-06-20', 'Permohonan Fasilitas Kabel LAN dan Port LAN Internet', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Tindak lanjut tim tv (Satvrih, Ridwan)', 'https://drive.google.com/file/d/1fdkzUPc6PT7XbA-GZnoGZXCc9NPfMYJL/view?usp=drive_link'),
(64, '2025-07-02', '101/EKSTERNAL/VII/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 66', '2025-07-07', 'Permohonan Fasilitas Zoom Teleconference', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Ok', 'https://drive.google.com/file/d/1mRPUI-cSqdDEuUDZeb3EmsoDX3eqe8Di/view?usp=drive_link'),
(65, '2025-07-09', '1182/INTERNAL/VIII/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 67', '2025-07-15', 'Permintaan Penyesuaian Fitur Website PPID TVRI', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1_6zSa2VCtfL7PbNlwCHtvHqcVmLZd-La/view?usp=drive_link'),
(66, '2025-07-09', '1185/INTERNAL/VIII/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 68', '2025-07-15', 'Permohonan Data Dukung Kebutuhan JF Manggala dan JF Sandiman', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/14zC6y0gPm1shfSwnklu92F6p8JGWWRo5/view?usp=drive_link'),
(67, '2025-10-04', '061/DWP/X/2025', 'Penting', 'Direktur Teknik', 'No. Agenda 128', '2025-10-06', 'Permohonan Bantuan Teleconference', 'Noted Direktur Teknik: Dikoordinasikan, Harap Dibantu', 'Ok', 'https://drive.google.com/file/d/1ubyWak8Ot_vHEeyHK5mGFQxe4xrmd16d/view?usp=drive_link'),
(68, '2025-10-07', '9121/TK.00.01/I.5/X/2025', 'Segera', 'Direktur Teknik', '-', '2025-10-09', 'Permintaan Tim IT untuk Pelantikan dan Pengambilan Sumpah/Janji Pejabat Fungsional Bidang Siaran', 'Noted Direktur Teknik: Ditindaklanjuti, Untuk Dibantu', 'Ok', 'https://drive.google.com/file/d/17aYX-F8llHHCKuzS7HNSW90faF5tuICZ/view?usp=drive_link'),
(69, '2025-07-28', '1277/INTERNAL/VII/2025', 'Biasa', 'Direktur Teknik', '-', '2025-07-28', 'Permohonan Peminjaman Fasilitas Dalam Rangka Uji Kompetensi Jabatan Fungsional Bidang Siaran', 'Noted Direktur Teknik: Dikoordinasikan, Ditindaklanjuti/Proses Sesuai Peraturan da Ketentuan Berlaku, Harap dibantu', 'Selesai', 'https://drive.google.com/file/d/1-oF1DC4Iwa2RDGfwoR5JmBRbj8os6QhS/view?usp=drive_link'),
(70, '2025-07-31', '115/EKSTERNAL/VII/2025', 'Biasa', 'Direktur Teknik', '-', '2025-07-31', 'Permohonan Teleconference', 'Noted Direktur Teknik: Dikoordinasikan, Ditindaklanjuti/Proses Sesuai Peraturan dan Ketentuan Berlaku, Harap dibantu', 'Selesai', 'https://drive.google.com/file/d/1ksXn-_nmIAwuSaKY0-z68UWQU6lCBasn/view?usp=drive_link'),
(71, '2025-08-14', '1371/INTERNAL/VIII/2025', 'Biasa', 'Direktur Teknik', '-', '2025-08-14', 'Permohonan Dukungan Jaringan Internet dan Penugasan Tim IT', 'Noted Direktur Teknik: Dikoordinasikan, Harap dibantu', 'Selesai', 'https://drive.google.com/file/d/1sfSAyzQQlCAl0R6L-JeOWg6T-ZsVBQPq/view?usp=drive_link'),
(72, '2025-10-02', '1652/INTERNAL/X/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 74', '2025-10-03', 'Permintaan Peserta Diklat Basic Cyber Security', 'Noted KPP TIMB: Ditindaklanjuti, Informasikan', 'Selesai', 'https://drive.google.com/file/d/12dvQCNZ5HM9XdGnbpIM803yFlIrtZJim/view?usp=drive_link'),
(73, '2025-10-06', '128/EKSTERNAL/X/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 75', '2025-10-07', 'Permohonan Bantuan Teleconference', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/1ILc0kKyg7i38RGtfFgSzbzWjq-SPH26g/view?usp=drive_link'),
(74, '2025-10-07', '1673/INTERNAL/X/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 76', '2025-10-07', 'Permintaan Calon Peserta Diklat Teknik Operasional Studio Televisi Angkatan 1', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu', 'Selesai', 'https://drive.google.com/file/d/175cxzED-t5cDQkILzeWgdWOI-AujJANc/view?usp=drive_link'),
(75, '2025-09-11', '1518/INTERNAL/IX/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 77', '2025-10-14', 'Permohonan Pembaruan Aplikasi Layanan Kerja dan Penambahan Kapasitas Server dan Database', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1b-AXeLg7ui9zPk14MSUBvAS4kFOBzOXu/view?usp=drive_link'),
(76, '2025-09-16', '1534/INTERNAL/IX/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 78', '2025-10-14', 'Permintaan Server (PUSDAGI)', 'Noted KPP TIMB: Check Ketersediaan Anggaran, Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'To: Ridwan tolong cek & kaji ketersediaan', 'https://drive.google.com/file/d/1ng_SZwQiGyHW0FA_W-06TWDyv8ic_f-R/view?usp=drive_link'),
(77, '2025-09-22', '1581/INTERNAL/IX/2025', 'Penting', 'KPP TIMB', 'No. Agenda 79', '2025-10-14', 'Penyelenggaraan Kejuaraan Dunia Sepak Bola FIFA U-20 Chile', 'Noted KPP TIMB: Koordinasikan Kebutuhan Dengan Program, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'To: Bayu & Tim Operasional Cek kebutuhan akan U 20', 'https://drive.google.com/file/d/1UTDRAAn8ES4Mf9SnjAETfmJIyeXf0OtX/view?usp=drive_link'),
(78, '2025-09-25', '1599/INTERNAL/IX/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 80', '2025-10-14', 'Permohonan Permintaan Server Storage (TVRI Sta. Sumatera Utara)', 'Noted KPP TIMB: Check Kebutuhan Anggaran Tersedia, Diteliti/Dipelajari/Dikaji, Ditindaklanjuti, Untuk Diketahui, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1nl52hrWh2iAr3OfbsPrSMMWjylEyeGIt/view?usp=drive_link'),
(79, '2025-10-02', '1649/INTERNAL/X/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 82', '2025-10-14', 'Permohonan Pembuatan Email Pegawai di Lingkungan TVRI Stasiun Sulawesi Barat', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu, Koordinasikan', 'To: Randi diproses yg satpam tidak perlu', 'https://drive.google.com/file/d/1bRxwUpgnCPpaImFbv1PsRARU1x6RyKt3/view?usp=drive_link'),
(80, '2025-10-08', '1683/INTERNAL/X/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 83', '2025-10-14', 'Permintaan Penambahan Wifi 5G dan LAN', 'Noted KPP TIMB: Koordinasikan Bidang Sarpres terkait Kebutuhan Material, Ditindaklanjuti, Untuk Dibantu, Koordinasikan', 'To: Bayu & tim operasional tolong dibantu', 'https://drive.google.com/file/d/1fwv5sOWTbcDLOD42bsWPHw9P8Wj7wA0j/view?usp=drive_link'),
(81, '2025-10-09', '1696/INTERNAL/X/2025', 'Biasa', 'KPP TIMB', 'No. Agenda 85', '2025-10-14', 'Permohonan Izin Downtime Sementara Jaringan TVRI Klik dan MCPC', 'Noted KPP TIMB: Ditindaklanjuti, Untuk Dibantu, Koordinasikan', 'Selesai', 'https://drive.google.com/file/d/1bG7YNWfQFfGZQORH9A0oP4gA1tgVPdtV/view?usp=drive_link'),
(82, '2025-11-10', '10322/KP.01.07/1.5/XI/2025', 'Segera', 'Direktur Teknik', '-', '2025-11-10', 'Permohonan Bantuan Pegawai IT untuk Kegiatan Penutupan Latsar CPNS', '-', 'Ok', 'https://drive.google.com/file/d/1uxKsBJqlUDiOKQXR9OkhsFU5f2kNpUAX/view?usp=drive_link');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$kA2F91NnRd32zxW1OW88J.QDk5jCNgpW4Zudjpq6JADbhKMsSaihy', 'admin'),
(4, 'katimitoffice', '$2y$10$WfgsAvhWK4iFUn6ypt0GH.0/c8Bz.LfFkxf0.qwSlwrtKgwNalQji', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `surat_keluar`
--
ALTER TABLE `surat_keluar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `surat_masuk`
--
ALTER TABLE `surat_masuk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
