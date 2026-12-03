-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 03:28 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

CREATE DATABASE IF NOT EXISTS db_tiupnyk;
USE db_tiupnyk;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_tiupnyk`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrasi`
--

CREATE TABLE `administrasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `isi_dokumen` text DEFAULT NULL,
  `jenis_tautan` varchar(50) DEFAULT 'file',
  `url_atau_file` varchar(255) NOT NULL,
  `ikon` varchar(255) DEFAULT 'logo-upn.png',
  `link` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `administrasi`
--

INSERT INTO `administrasi` (`id`, `judul`, `deskripsi`, `isi_dokumen`, `jenis_tautan`, `url_atau_file`, `ikon`, `link`) VALUES
(1, 'Formulir Bebas Laboratorium', 'Formulir persyaratan kelulusan dan yudisium laboratorium', 'berkas_1785222037.docx', 'file', 'pengumuman1_1785559541.pdf', 'logo-upn.png', '#'),
(2, 'Panduan Pengajuan KP', 'Prosedur dan formulir pengajuan izin Kerja Praktik mahasiswa', 'berkas_1785223914.docx', 'file', 'pengumuman1_1785559541.pdf', 'logo-upn.png', '#'),
(3, 'Template Tugas Akhir', 'Format resmi penulisan laporan skripsi/tugas akhir program sarjana', 'berkas_1785223867.docx', 'file', 'pengumuman1_1785559541.pdf', 'logo-upn.png', '#');

-- --------------------------------------------------------

--
-- Table structure for table `administrasi_mti`
--

CREATE TABLE `administrasi_mti` (
  `id` int(11) NOT NULL,
  `ikon` varchar(150) DEFAULT NULL,
  `judul` varchar(150) NOT NULL,
  `jenis_tautan` enum('link','dokumen') NOT NULL DEFAULT 'link',
  `url_atau_file` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `akademik`
--

CREATE TABLE `akademik` (
  `id` int(11) NOT NULL,
  `capaian_pembelajaran` longtext DEFAULT NULL,
  `struktur_kurikulum` longtext DEFAULT NULL,
  `diagram_alir` varchar(255) DEFAULT 'struktur_1784614270.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akademik`
--

INSERT INTO `akademik` (`id`, `capaian_pembelajaran`, `struktur_kurikulum`, `diagram_alir`) VALUES
(1, 'Capaian Pembelajaran Lulusan (CPL) Program Studi Sarjana Teknik Industri disusun mengacu pada standar Badan Kerjasama Penyelenggara Pendidikan Tinggi Teknik Industri (BKSTI) dan Kerangka Kualifikasi Nasional Indonesia (KKNI) Level 6 serta standar akreditasi internasional IABEE.\n\nLulusan dibekali penguasaan kemampuan menganalisis, merancang, mengimplementasikan, dan meningkatkan performa sistem integral industri yang berwawasan lingkungan dan Bela Negara.', 'Kurikulum Program Studi Sarjana Teknik Industri dirancang dengan total beban 144 SKS yang ditempuh selama 8 semester. Kurikulum mengintegrasikan keilmuan inti teknik industri dengan perkembangan teknologi kecerdasan buatan, digitalisasi rantai pasok, dan prinsip keberlanjutan (sustainability).', 'struktur_1784614270.png');

-- --------------------------------------------------------

--
-- Table structure for table `akademik_mti`
--

CREATE TABLE `akademik_mti` (
  `id` int(11) NOT NULL,
  `struktur_kurikulum` longtext DEFAULT NULL,
  `capaian_pembelajaran` longtext DEFAULT NULL,
  `diagram_alir` varchar(255) DEFAULT NULL,
  `terakhir_diubah` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akademik_mti`
--

INSERT INTO `akademik_mti` (`id`, `struktur_kurikulum`, `capaian_pembelajaran`, `diagram_alir`, `terakhir_diubah`) VALUES
(1, 'Struktur kurikulum Teknik Industri dirancang berjenjang dari semester pertama hingga keempat dengan total beban belajar sebanyak 44 SKS.\r\n\r\nStruktur Kurikulum 2026 dapat dilihat sebagai berikut:', 'Tuliskan deskripsi capaian pembelajaran magister di sini...', 'diagram_alir_1788428843.png', '2026-09-03 09:47:23');

-- --------------------------------------------------------

--
-- Table structure for table `akun_mahasiswa`
--

CREATE TABLE `akun_mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` varchar(9) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `token` varchar(6) DEFAULT NULL,
  `status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akun_mahasiswa`
--

INSERT INTO `akun_mahasiswa` (`id`, `nim`, `email`, `password`, `token`, `status`) VALUES
(5, '122230127', '122230127@student.upnyk.ac.id', '$2y$10$X7SiV8m6kzfqmI3DWv5qRuQ28rjfFfc/ETIzdWpmM64yx0cr.UdZW', NULL, 1),
(6, '122230104', '122230104@student.upnyk.ac.id', '$2y$10$wTm6KTCH47d5VArm2ToL7.7Yh9Wkzy/aHmsr5sQOs9zBc6RVGI5BC', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `pekerjaan` varchar(255) NOT NULL,
  `tahun_lulus` varchar(50) NOT NULL,
  `testimoni` text NOT NULL,
  `foto` varchar(255) DEFAULT 'alumni_1785242549.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`id`, `nama`, `pekerjaan`, `tahun_lulus`, `testimoni`, `foto`) VALUES
(1, 'Dimas Prasetyo, S.T.', 'Supply Chain Lead at PT Unilever Indonesia', '2021', 'Ilmu sistem integrasi dan optimasi proses yang saya pelajari di Teknik Industri UPNYK sangat aplikatif dalam memecahkan masalah supply chain di industri skala multinasional.', 'alumni_1785242549.jpg'),
(2, 'Sarah Anggraini, S.T.', 'Senior Quality Engineer at PT Astra Honda Motor', '2020', 'Kurikulum berbasis pemecahan masalah dan laboratorium manufaktur di kampus membekali saya dengan keahlian praktis yang langsung siap pakai di dunia kerja.', 'alumni_1785401520.jpg'),
(3, 'Rizky Ramadhan, S.T.', 'Operations & Logistic Manager at Tokopedia', '2022', 'Jiwa kepemimpinan dan nilai-nilai Bela Negara yang ditanamkan selama perkuliahan menjadi pembeda besar dalam daya saing dan etika kerja profesional.', 'alumni_1785402303.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `alumni_mti`
--

CREATE TABLE `alumni_mti` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `angkatan` varchar(4) NOT NULL,
  `pekerjaan` varchar(255) NOT NULL,
  `testimoni` text NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `beasiswa`
--

CREATE TABLE `beasiswa` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `link_daftar` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT 'beasiswa_1785394289.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beasiswa`
--

INSERT INTO `beasiswa` (`id`, `judul`, `deskripsi`, `link_daftar`, `gambar`) VALUES
(1, 'Beasiswa Djarum Beasiswa Plus 2026', 'Program beasiswa prestasi untuk mahasiswa semester 4 dengan bantuan dana pendidikan serta pelatihan soft skills kepemimpinan.', 'https://djarumbeasiswaplus.org', 'beasiswa_1785394289.png'),
(2, 'Beasiswa KIP Kuliah Merdeka', 'Bantuan biaya pendidikan dari Kemendikbudristek untuk mahasiswa berprestasi dengan keterbatasan ekonomi.', 'https://kip-kuliah.kemdikbud.go.id', 'beasiswa_1785395360.png');

-- --------------------------------------------------------

--
-- Table structure for table `beasiswa_mti`
--

CREATE TABLE `beasiswa_mti` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `link_daftar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `kategori` enum('Berita','Artikel') NOT NULL DEFAULT 'Berita',
  `penulis` varchar(100) DEFAULT 'Humas TI UPNYK',
  `tanggal_publikasi` date NOT NULL,
  `gambar_thumbnail` varchar(255) DEFAULT 'banner-1.png',
  `isi_berita` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `slug`, `kategori`, `penulis`, `tanggal_publikasi`, `gambar_thumbnail`, `isi_berita`) VALUES
(1, 'Workshop Penulisan Karya Ilmiah dan Publikasi Internasional Scopus', 'workshop-penulisan-karya-ilmiah-scopus', 'Berita', 'Admin TI', '2026-10-10', 'banner-1.png', 'Program Studi Teknik Industri UPN Veteran Yogyakarta menggelar workshop intensif penulisan jurnal ilmiah internasional bereputasi bagi dosen dan mahasiswa tingkat akhir.'),
(2, 'Kuliah Tamu: Transformasi Industri 4.0 dan AI dalam Smart Manufacturing', 'kuliah-tamu-transformasi-industri-40', 'Berita', 'Admin TI', '2026-10-05', 'banner-2.png', 'Menghadirkan praktisi industri terkemuka untuk berbagi wawasan mengenai integrasi kecerdasan buatan dalam jalur perakitan dan optimasi rantai pasokan digital.'),
(3, 'Mahasiswa Teknik Industri Raih Medali Emas Kompetisi Ergonomi Nasional', 'mahasiswa-ti-raih-medali-emas-ergonomi', 'Berita', 'Admin TI', '2026-09-28', 'banner-1.png', 'Tim mahasiswa Teknik Industri UPN Veteran Yogyakarta sukses meraih juara pertama dalam kompetisi desain stasiun kerja ergonomis tingkat nasional.'),
(4, 'Penerapan Kaizen dan 5S untuk Meningkatkan Produktivitas UMKM', 'penerapan-kaizen-dan-5s-umkm', 'Artikel', 'Dr. Ir. Intan Berlianty, M.T.', '2026-10-01', 'banner-2.png', 'Konsep Kaizen atau perbaikan berkelanjutan asal Jepang sangat aplikatif untuk diterapkan di sektor UMKM agar meminimalkan pemborosan (waste) dan meningkatkan efisiensi.'),
(5, 'Optimalisasi Green Supply Chain Management Menuju Net Zero Emission', 'optimalisasi-green-supply-chain-net-zero', 'Artikel', 'Ir. Gunawan Madyono Putro, M.T.', '2026-09-20', 'banner-1.png', 'Rantai pasok hijau menjadi fokus krusial bagi industri modern untuk menyeimbangkan performa finansial dengan tanggung jawab kelestarian lingkungan hidup.'),
(6, 'Peran Ergonomi Kognitif dalam Lingkungan Kerja Digital', 'peran-ergonomi-kognitif-lingkungan-kerja-digital', 'Artikel', 'Berty Dwi Rahmawati, S.T., M.T.', '2026-09-15', 'banner-2.png', 'Di era kerja hibrida dan otomasi digital, beban kerja mental pekerja menjadi perhatian utama dalam desain interface dan alur kerja ergonomis.');

-- --------------------------------------------------------

--
-- Table structure for table `bidang_pengetahuan`
--

CREATE TABLE `bidang_pengetahuan` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `penjelasan` text NOT NULL,
  `ikon` varchar(255) DEFAULT 'logo-upn.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bidang_pengetahuan`
--

INSERT INTO `bidang_pengetahuan` (`id`, `judul`, `penjelasan`, `ikon`) VALUES
(1, 'Sistem Manufaktur', 'Mempelajari perencanaan dan pengendalian produksi, otomasi, ergonomi industri, serta optimasi proses manufaktur.', 'logo-upn.png'),
(2, 'Manajemen Rantai Pasok (SCM)', 'Fokus pada strategi logistik, pengadaan material, pergudangan, dan distribusi barang secara efisien dan berkelanjutan.', 'logo-upn.png'),
(3, 'Ergonomi dan Rekayasa Kerja', 'Menganalisis interaksi manusia dengan sistem kerja untuk meningkatkan keselamatan, kesehatan, dan kenyamanan kerja.', 'logo-upn.png'),
(4, 'Riset Operasi & Optimasi Sistem', 'Penerapan pemodelan matematika dan statistik dalam pengambilan keputusan manajerial dan efisiensi operasional.', 'logo-upn.png');

-- --------------------------------------------------------

--
-- Table structure for table `cpl_items`
--

CREATE TABLE `cpl_items` (
  `id` int(11) NOT NULL,
  `kode_cpl` varchar(50) NOT NULL,
  `rumusan_cpl` text NOT NULL,
  `aspek_cpl` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cpl_items`
--

INSERT INTO `cpl_items` (`id`, `kode_cpl`, `rumusan_cpl`, `aspek_cpl`) VALUES
(1, 'CPL-01', 'Mampu menerapkan matematika, sains, dan prinsip rekayasa untuk menyelesaikan masalah rekayasa kompleks pada sistem terintegrasi.', 'Pengetahuan'),
(2, 'CPL-02', 'Mampu mengidentifikasi, memformulasikan, dan menganalisis masalah rekayasa kompleks pada sistem terintegrasi.', 'Keterampilan Khusus'),
(3, 'CPL-03', 'Mampu merancang komponen, sistem, atau proses terintegrasi untuk memenuhi kebutuhan yang diharapkan dengan mempertimbangkan faktor ekonomi, keselamatan, lingkungan, dan sosial.', 'Keterampilan Khusus'),
(4, 'CPL-04', 'Mampu melakukan penelitian yang mencakup pencarian literatur, perancangan eksperimen, interpretasi data untuk memberikan kesimpulan yang valid.', 'Keterampilan Khusus'),
(5, 'CPL-05', 'Mampu menerapkan etika profesi, tanggung jawab sosial, serta nilai-nilai patriotisme dan Bela Negara dalam praktik keteknikan.', 'Sikap');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `id` int(11) NOT NULL,
  `nidn` varchar(50) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `jabatan_fungsional` varchar(100) DEFAULT 'Lektor',
  `email` varchar(100) DEFAULT 'ti@upnyk.ac.id',
  `foto_dosen` varchar(255) NOT NULL,
  `mata_kuliah` text DEFAULT NULL,
  `riwayat_pendidikan` text DEFAULT NULL,
  `penelitian` text DEFAULT NULL,
  `pengabdian_masyarakat` text DEFAULT NULL,
  `publikasi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`id`, `nidn`, `nama_lengkap`, `jabatan_fungsional`, `email`, `foto_dosen`, `mata_kuliah`, `riwayat_pendidikan`, `penelitian`, `pengabdian_masyarakat`, `publikasi`) VALUES
(7, ' 9448-7696-7023', 'Intan Istiqomah, S.T., M.Sc. ', 'Asisten Ahli', 'intan.istiqomah@upnyk.ac.id', ' 9448-7696-7023_dosen-intanistiqomah.png', 'Sistem Rantai Pasok\r\nSistem Persediaan', 'S1 - Universitas Gadjah Mada\r\nS2 - Eindhoven University Of Technology', 'PENGEMBANGAN INSTRUMEN PENILAIAN PADA CACAT SEPERTI RETAK DI SISTEM PERPIPAAN MINYAK DAN GAS UNTUK MENDUKUNG KETAHANAN ENERGI NASIONAL (2024)\r\nKARAKTERISASI DAN POTENSI PEMANFAATAN BY-PRODUCT RED MUD HASIL PENGOLAHAN BAUKSIT INDONESIA: ASPEK TEKNOLOGI DAN EKONOMI (2023)', 'OPTIMALISASI PENDIDIKAN DESA MELALUI PEMBERDAYAAN PERPUSTAKAAN BERBASIS INKLUSI SOSIAL UNTUK MEWUJUDKAN SUSTAINABLE DEVELOPMENT GOALS DI DESA SAMBIREJO, KAPANEWON PRAMBANAN, KABUPATEN SLEMAN (2024)', 'https://scholar.google.co.id/citations?hl=id&user=rO7Q60kAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6803436'),
(8, '00-0407-9305', 'Dhimas Arief Dharmawan, S.T., Ph.D.', 'Lektor', 'dhimas.arief@upnyk.ac.id', '00-0407-9305_dosen-dhimas.jpg', '', 'S1 - Universitas Gadjah Mada\r\nS3 - Nanyang Technological University', 'ANALISIS EFISIENSI DAN KINERJA YOLOV8 UNTUK KLASIFIKASI CITRA DAUN TANAMAN BERKHASIAT OBAT PADA PERANGKAT BERGERAK (2026)\r\nPENGEMBANGAN SISTEM UNTUK MENDUKUNG LAYANAN LPPM (LEMBAGA PENELITIAN DAN PENGABDIAN KEPADA MASYARAKAT) YANG RESPONSIF (2026)\r\nImplementasi algoritma machine learning dan mixed-matrix membrane berbahan lokal pada bioreaktor terintegrasi guna meningkatkan produksi biometana dari berbagai limbah industri (2026)\r\nPERANCANGAN METODE FACE ANTI-SPOOFING BERBASIS PEMBELAJARAN MENDALAM (DEEP LEARNING) MULTI TAHAP (2026)\r\nPENGEMBANGAN SISTEM INFORMASI KERJASAMA EKSTERNAL UNTUK MENDUKUNG KINERJA LEMBAGA PENELITIAN DAN PENGABDIAN MASYARAKAT UPN VETERAN YOGYAKARTA (2025)', 'USE OF IT TOURISM DEVELOPMENT IN TAIWAN (2025)', 'https://scholar.google.co.id/citations?user=-1OBtjMAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6799555\r\nhttps://www.scopus.com/authid/detail.uri?authorId=56516931400'),
(9, '00-0408-9202', 'Berty Dwi Rahmawati, S.T., M.Sc.', 'Lektor', 'berty.dr@upnyk.ac.id', '00-0408-9202_dosen-berty.png', '', 'S1 - Universitas Diponegoro\r\nS2 - Universitas Gadjah Mada', 'VALORISASI LIMBAH AMPAS TEBU, BONGGOL JAGUNG DAN JERAMI PADI PADA FORMULASI SUPLEMEN BAGI PENDERITA DISFAGIA (2025)\r\nPENGELOLAAN KUALITAS UDARA DENGAN SISTEM DINAMIK DAN IOT UNTUK MENDUKUNG EKONOMI HIJAU DI YOGYAKARTA (2024)\r\nIMPLIKASI KEPATUHAN PAJAK MEMEDIASI DIGITALIASI PERPAJAKAN TERHADAP PENERIMAAN PAJAK (2023)\r\nPENGEMBANGAN MODEL TERINTEGRASI DISCRETE EVENT SYSTEM SIMULATION DAN SYSTEM DYNAMIC DALAM UPAYA PENINGKATAN KUALITAS PELAYANAN KESEHATAN PASCA PANDEMI COVID-19 (2023)\r\nANALISIS DINAMIKA PANTAI DALAM PENENTUAN LEBAR SEMPADAN PANTAI POTENSIAL PADA KAWASAN PESISIR PANTAI TELUK PENYU KABUPATEN CILACAP, PROVINSI JAWA TENGAH (2022)', '', 'https://scholar.google.co.id/citations?user=TUcjZpYAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6725564\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57571489300'),
(10, '00-0710-9303', 'Puji Handayani Kasih, S.T., M.T.', 'Asisten Ahli', 'puji.handayani@upnyk.ac.id', '00-0710-9303_dosen-puji.png', 'Green Supply Chain Management\r\nSistem Rantai Pasok\r\nPenelitian Operasional\r\nRekayasa Sistem Rantai Pasok', 'S1 - Universitas Diponegoro\r\nS2 - Institut Teknologi Sepuluh Nopember', 'PERANCANGAN SMART VALIDATION AGENT: TRANSFORMASI TATA KELOLA DIGITAL YANG AKUNTABEL DAN INOVATIF PADA SISTEM PENGANGGARAN PEMERINTAH DAERAH (2026)\r\nINOVASI SISTEM TRACEABILITY PADA RANTAI PASOK DAGING AYAM: INTEGRASI NILAI HALAL, BERKELANJUTAN, DAN BERORIENTASI PENGGUNA (2026)\r\nDAMPAK DAN IMPLIKASI KEP-00027 /BEI/03-2020 TENTANG RELAKSASI BATAS WAKTU PENYAMPAIAN LAPORAN KEUANGAN DAN LAPORAN TAHUNAN, TERHADAP AUDIT DELAY: SEBELUM, PADA SAAT, DAN SETELAH PANDEMI (2025)\r\nOPTIMALISASI KEBERLANJUTAN RANTAI PASOK HALAL DAGING AYAM MELALUI MANAJEMEN RISIKO DAN KESADARAN PEMANGKU KEPENTINGAN (2025)\r\nANALISIS VALUE CHAIN PADA RUMAH PEMOTONGAN DAGING AYAM DALAM RANGKA PENGEMBANGAN EKOSISTEM HALAL (2024)', 'PENDAMPINGAN PENERAPAN CIRCULAR ECONOMY DAN PENINGKATAN NILAI LIMBAH KULIT BUAH DURIAN MENJADI ECO ENZYME DI UKM BHUMI DURIAN, TRIHANGGO, GAMPING, SLEMAN (2024)', 'https://scholar.google.co.id/citations?hl=id&user=NZ3j1ewAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6765945\r\nhttps://www.scopus.com/pages/authors/60587184000'),
(11, '00-1010-8201', 'Dr. M. Shodiq Abdul Khanan, S.T., M.T.', 'Lektor', 'shodiq@upnyk.ac.id', '00-1010-8201_dosen-shodiq.png', 'Sistem Produksi', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung', 'PENGEMBANGAN MODEL CELLULAR MANUFACTURING SYSTEM DENGAN KONDISI KETIDAKPASTIAN DEMAND (2015)\r\n', 'PKM UKM Bakpia 803 dan UKM Bakpia 703 di Desa Minomartani Kecamatan Ngaglik Kabupaten Sleman Provinsi DIY (2018)\r\nIbM Kelompok Ternak Ikan di Triharjo (2017)\r\nIbPE Industri Sarung Tangan Kulit di Yogyakarta (2015)', 'https://scholar.google.co.id/citations?hl=id&user=nqGwYIsAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6005029\r\nhttps://www.scopus.com/pages/authors/57189580615'),
(12, '00-1202-8906', 'Ir. R. Achmad Chairdino Leuveano, S.T., M.SC., Ph.D.', 'Lektor', 'raden.achmad@upnyk.ac.id', '00-1202-8906_dosen-chairdino.png', 'Sustainable Manufacturing\r\nSistem Rantai Pasok\r\nSimulasi Sistem Industri\r\nRekayasa Sistem Rantai Pasok', 'S1 - Universitas Islam Indonesia\r\nS2 - Universiti Teknikal Malaysia Melaka\r\nS3 - Universiti Kebangsaan Malaysia', 'ANALISIS EFISIENSI DAN KINERJA YOLOV8 UNTUK KLASIFIKASI CITRA DAUN TANAMAN BERKHASIAT OBAT PADA PERANGKAT BERGERAK (2026)\r\nPERANCANGAN DESAIN PRODUKSI DAN ANALISIS TEKNO-EKONOMI SISTEM MEMBRAN REVERSE ELECTRODIALYSIS UNTUK BLUE ENERGY BERBASIS GRADIEN SALINITAS (2026)\r\nIMPLEMENTASI YOLOV11 UNTUK PENGENALAN AKSARA BATAK PADA PUSTAHA LAKLAK SEARA REAL TIME (2025)\r\nOPTIMALISASI KEBERLANJUTAN RANTAI PASOK HALAL DAGING AYAM MELALUI MANAJEMEN RISIKO DAN KESADARAN PEMANGKU KEPENTINGAN (2025)\r\nPengembangan Sistem Pengendalian Mutu Tebu Berbasis Deep Learning untuk Mendukung Swasembada Gula dan Bioetanol Nasional (2025)', '', 'https://scholar.google.co.id/citations?user=u3HZ-agAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6831888\r\nhttps://www.scopus.com/authid/detail.uri?authorId=55932454400'),
(13, '00-1205-9006', 'Dr. Hasan Mastrisiswadi, S.T., M.Sc.', 'Lektor', 'mastrisiswadi@upnyk.ac.id', '00-1205-9006_dosen-hasan.png', 'Mekanika Teknik\r\nProses Manufaktur\r\nAdditive Manufacturing', 'S1 - Universitas Diponegoro\r\nS2 - Universitas Gadjah Mada', 'ANALISIS KEPUASAN MAHASISWA TERHADAP PEMBELAJARAN DARING DENGAN METODE IMPORTANCE PERFORMANCE ANALYSIS (IPA) DAN QUALITY FUNCTION DEPLOYMENT (QFD) (2021)\r\nANALISIS USABILITAS DAN PREFERENSI PENGGUNAAN VIDEO CONFERENCE SEBAGAI MEDIA PEMBELAJARAN DARING SELAMA PANDEMI COVID-19 MENGGUNAKAN SYSTEM USABILITY SCALE DAN ANALYTIC HIERARCHY PROCESS (2021)\r\nDESAIN KONSEPTUAL 3D PRINTING UNTUK PEMBUATAN BIOKOMPOSIT BONE SCAFFOLD (2020)\r\nPengembangan Desain Kemasan Ikan Asap (Smoked Fish) Untuk Meningkatkan Daya Saing di Pasar Bebas MEA (2018)', 'PENDAMPINGAN KESELAMATAN KESEHATAN KERJA (K3) DAN KOMUNIKASI PEMASARAN SEBAGAI SARANA PENGEMBANGAN USAHA KELOMPOK PENGRAJIN ANYAMAN BAMBU PRIMA BAMBU YANG BERKELANJUTAN (2022)\r\nPEMBERDAYAAN KETRAMPILAN DAN PENINGKATAN EKONOMI MASYARAKAT MELALUI PEMANFAATAN LIMBAH BOTOL PLASTIK MENJADI LEM PIPA DI DESA SUKUNAN, BANYURADEN, GAMPING, SLEMAN (2021)\r\nPENGGUNAAN MESIN CUCI EMPON-EMPON SITEM BILAS PUTAR UNTUK MEPERCEPAT PRODUKTIVITAS JAMU DI PENGRAJIN JAMU â€œSEGER WARASâ€ DUSUN DRONCO, DESA GIRIREJO, KECAMATAN IMOGIRI, KABUPATEN BANTUL.YOGYAKARTA (2021)', 'https://scholar.google.co.id/citations?hl=id&user=bwpZ8bMAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6723432\r\nhttps://www.scopus.com/pages/authors/57204196253'),
(14, '00-1209-8404', 'Eric Ohara, S.T., MSIE., M.Sc.', 'Asisten Ahli', 'ericohara@upnyk.ac.id', '00-1209-8404_dosen-eric.png', 'Pengendalian & Penjaminan Mutu\r\nSix Sigma\r\nDesain Eksperimen\r\nManajemen Mutu Terpadu ', 'S1 - Universitas Trisakti\r\nS2 - Cleveland State University', 'PENERAPAN HASIL INOVASI LIQUID DETERGENT CHEMICAL MIXER MACHINE DALAM MENURUNKAN TINGKAT KELELAHAN SDM DAN MENINGKATKAN HASIL PRODUKSI SABUN CUCI PIRING PADA IKM â€œSAHABAT BERSIHâ€ DI YOGYAKARTA (2025)', '', 'https://scholar.google.co.id/citations?hl=id&user=ZNlDji0AAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6883175'),
(15, '00-1409-6807', 'Ir. Gunawan Madyono Putro, S.T., M.T.', 'Lektor', 'gunawan.madyono@upnyk.ac.id', '00-1409-6807_dosen-gunawan.png', 'Proses Manufaktur\r\nPenelitian Operasional 2\r\nEkonomi Teknik\r\nSistem Pengembangan Produk', 'S1 - Universitas Pembangunan Nasional Veteran\r\nS2 - Universitas Pembangunan Nasional Veteran', 'METODE KOMPREHENSIF DALAM PENENTUAN STRATEGI MITIGASI RESIKO PROSES PRODUKSI DI PT. ADI SATRIA ABADI (2026)\r\nMETODE BARU UNTUK MITIGASI JARINGAN SUPPLY CHAIN DI PT. ADI SATRIA (2024)\r\nPENINGKATAN KUALITAS PRODUK PADA INDUSTRI PENGECORAN LOGAM UD CANTENAN YOGYAKARTA DENGAN PENDEKATAN SIX SIGMA DAN MANAJEMEN RISIKO (2024)\r\nANALISIS TERHADAP DECISION SUPPORT SYSTEM UNTUK SUPPLIER SELECTION DI PT. ADI SATRIA ABADI (2023)\r\nPENINGKATAN KUALITAS LAYANAN ADMINISTRASI AKADEMIK DI MTI SECARA ON-LINE MELALUI WEB MTI MENGGUNAKAN INTEGRASI SERVICE QUALITY DENGAN REFINED KANO (2022)', 'PENERAPAN TEKNOLOGI MESIN PENGOLAHAN PAKAN TERNAK SEBAGAI CADANGAN PAKAN SAPI PADA MUSIM KEMARAU DI KALURAHAN PENGKOL, NGLIPAR, GUNUNGKIDUL (2026)\r\nOPTIMALISASI PAKAN ENTOK DAN ITIK MELALUI TEKNOLOGI PELUMATAN BAHAN PAKAN LOKAL DI KELOMPOK TERNAK MENTOK DAN ITIK â€œNGUDI MULYOâ€ DUSUN KALIWINIH JOGOTIRTO BERBAH SLEMAN (2025)\r\nPENINGKATAN PRODUKSI TIWUL INSTAN MENGGUNAKAN MESIN PENGINTER DI UKM â€œTIWUL INSTAN BU MARNIâ€ DUSUN REGEDEK,GIRIPANGGUNG,TEPUS, GUNUNGKIDUL (2024)', 'https://scholar.google.co.id/citations?user=tdKn53EAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6659147\r\nhttps://www.scopus.com/authid/detail.uri?authorId=60586636300'),
(16, '00-1711-8104', 'Ir. Andreas Mahendro Kuncoro, S.T., M.Sc., M.Sc., Ph.D.', 'Lektor', 'andreas.mahendro@upnyk.ac.id', '00-1711-8104_dosen-andreas.png', 'Pengendalian dan Penjaminan Mutu\r\nManajemen Mutu Terpadu\r\nSix Sigma\r\nAnalisis Multivariat', 'S1 - Universitas Gadjah Mada\r\nS2 - University of Cincinnati\r\nS3 - University of Central Florida', 'DAMPAK KERJA SAMA PERDAGANGAN INDONESIA-CHINA TERHADAP PRODUKSI DAN KEPUTUSAN USAHATANI BAWANG PUTIH DI INDONESIA (2026)\r\nPERANCANGAN DESAIN PRODUKSI DAN ANALISIS TEKNO-EKONOMI SISTEM MEMBRAN REVERSE ELECTRODIALYSIS UNTUK BLUE ENERGY BERBASIS GRADIEN SALINITAS (2026)\r\nA GENETIC ALGORITHM MODEL FOR OPTIMIZING SUSTAINABLE HETEROGENOUS VEHICLE ROUTING PROBLEMS WITH SIMULTANEOUS PICKUP AND DELIVERY OF FUELS PRODUCT DISTRIBUTION CONSIDERING CARBON TAX EMISSION UNDER TIME-WINDOW AND TIME-DEPENDENT (2024)\r\nINFLUENCE OF ENTREPRENEURIAL ORIENTATION ON THE BUSINESS OF SOCIOPRENEURS: THE CASES OF INDONESIA AND THE PHILIPPINE (2024)\r\nORIENTASI KEWIRAUSAHAAN DAN KINERJA USAHA: PERAN DUKUNGAN PEMERINTAH DAN KARAKTER WIRAUSAHA PRIBUMI (2021)', 'PENDAMPINGAN PENINGKATAN LITERASI KEUANGAN RUMAH TANGGA DI MASA PANDEMI (2021)\r\nPELATIHAN PENYUSUNAN PROGRAM SEKOLAH DALAM MENGHADAPI KONDISI DARURAT (WABAH COVID-19) (2020)', 'https://scholar.google.co.id/citations?user=WSfoIQ0AAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6025585\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57220077108'),
(17, '00-1812-9102', 'Astrid Wahyu Adventri Wibowo, S.T., M.Sc.', 'Lektor', 'astrid.wahyu@upnyk.ac.id', '00-1812-9102_dosen-astrid.png', 'Pengendalian dan Penjaminan Mutu\r\nKesehatan dan Keselamatan Kerja\r\nArtificial Inteligence', 'S1 - Universitas Sebelas Maret\r\nS2 - Universitas Gadjah Mada', 'ANALISIS VALUE CHAIN PADA RUMAH PEMOTONGAN DAGING AYAM DALAM RANGKA PENGEMBANGAN EKOSISTEM HALAL (2024)\r\nEVALUASI USABILITAS PADA SOFTWARE 3D PRINTING UNTUK MENINGKATKAN PROSES PEMBELAJARAN ADDITIVE MANUFACTURING (2024)\r\nIMPLEMENTASI PLATFORM E-BISNIS KWT NGUDI REJEKI UNTUK MENINGKATKAN KINERJA DAN EFISIENSI TRANSAKSI (2024)\r\nIMPLEMENTASI E-BISNIS PADA UMKM MOCAF (MODIFIED CASSAVA FLOUR) KWT NGUDI REJEKI NGESTIHARJO, TANJUNGSARI, GUNUNGKIDUL, DIY (2023)\r\nFEASIBILITY STUDY PEMBANGUNAN PABRIK MOCAF (MODIFIED CASSAVA FLOUR) DI KWT NGUDI REJEKI NGESTIREJO, TANJUNGSARI, GUNUNGKIDUL DIY (2022)', 'PENDAMPINGAN PENERAPAN CIRCULAR ECONOMY DAN PENINGKATAN NILAI LIMBAH KULIT BUAH DURIAN MENJADI ECO ENZYME DI UKM BHUMI DURIAN, TRIHANGGO, GAMPING, SLEMAN (2024)\r\nPEMANFAATAN PEKARANGAN UNTUK BUDIDAYA ANGGUR DENGAN MEDIA CAMPURAN BIOCHAR PADA ERA PANDEMI COVID-19 (2021)\r\nPENINGKATAN PEMBERDAYAAN EKONOMI MASYARAKAT MELALUI PEMASARAN PRODUK DAN JASA PADA KONDISI PANDEMIK COVID-19 (2020)', 'https://scholar.google.co.id/citations?user=FYQiRpsAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6724441\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57216882369'),
(18, '00-1910-7601', 'Ir. Intan Berlianty, S.T., M.T.', 'Lektor', 'intan_berlianty@upnyk.ac.id', '00-1910-7601_dosen-intan.png', 'Pengantar Teknik Industri\r\nKesehatan dan Keselamatan Kerja\r\nErgonomi\r\nManajemen Sumber Daya\r\nPerancangan Tata Letak Fasilitas\r\nPerancangan Lingkungan Kerja', 'S1 - Institut Sains dan Teknologi Akprind\r\nS2 - Institut Teknologi Sepuluh November', 'Investigasi Kecocokan Teknologi Kendaraan Listrik dengan Gaya Hidup, Ritual Mobilitas dan Pola Perjalanan Keluarga Indonesia (2026)\r\nPENERAPAN VIRTUAL REALITY DALAM PERANCANGAN LINGKUNGAN KERJA MANUFAKTUR YANG ERGONOMIS GUNA MENCEGAH RESIKO KECELAKAAN KERJA DI INDUSTRI PENGECORAN LOGAM KLATEN (2023)\r\nPENERAPAN ENGINEERING CONTROL DAN ADMINISTRATIVE CONTROL BERBASIS INTELLIGENCE ALGORITHM DAN INTERNET OF THINGS (IOT) SEBAGAI INTERVENSI ERGONOMI DALAM RANGKA MITIGASI K3 (2022)\r\nKONSTRUKSI PERSEPSI MASYARAKAT TERHADAP UPAYA PEMERINTAH DALAM MENANGANI PANDEMI COVID-19 DI INDONESIA : PENDEKATAN COVID SCORE-10 (2021)\r\nPENERAPAN ERGONOMI MAKRO BERBASIS INTERNET OF THINGS GUNA PERBAIKAN SISTEM MANAJEMEN KESELAMATAN DAN KESEHATAN KERJA : STUDI KASUS DI PT HOMEWARE INTERNASIONAL INDONESIA (2021)', 'PKM Optimalisasi Produksi dan Penjualan Kerajinan Enceng Gondok Menuju Penguatan Branding Industri Kreatif Ramah Lingkungan (2022)\r\nPBM PENINGKATAN KAPASITAS PRODUKSI DAN KUALITAS PRODUK KERAJINAN BAMBU DI DESA POKAK, CEPER, KLATEN (2019)', 'https://scholar.google.co.id/citations?user=-hisTSEAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022616\r\nhttps://www.scopus.com/authid/detail.uri?authorId=59245233100'),
(19, '00-1912-6507', 'Ir. Dyah Rachmawati Lucitasari, M.T.', 'Lektor Kepala', 'dyah.rachmawati@upnyk.ac.id', '00-1912-6507_dosen-dyah.png', 'Manajemen Kinerja\r\nErgonomi Industri\r\nErgonomi', 'S1 - Universitas Pembangunan Nasional Veteran Jawa Timur\r\nS2 - Institut Teknologi Sepuluh November', 'EFEKTIFITAS DAUN JAMBU BIJI MENARIK PREDATOR MENOCHILUS SEXMACULATUS DAN MENOLAK DIAPHORINA CITRI VEKTOR PENYAKIT CVPD TANAMAN JERUK (2023)\r\nINTEGRASI SERVICE QUALITY DAN QUALITY FUNCTION DEPLOYMENT (QFD) SEBAGAI LANGKAH STRATEGI MENINGKATKAN PERINGKAT AKREDITASI PROGRAM STUDI TEKNIK INDUSTRI (2022)\r\nPENERAPAN ERGONOMI MAKRO BERBASIS INTERNET OF THINGS GUNA PERBAIKAN SISTEM MANAJEMEN KESELAMATAN DAN KESEHATAN KERJA : STUDI KASUS DI PT HOMEWARE INTERNASIONAL INDONESIA (2021)\r\nPENINGKATAN KUALITAS WEB MTI SEBAGAI LANGKAH STRATEGI MENAIKKAN PERINGKAT WEBOMETRIC MENGGUNAKAN ANALISA SWOT DAN SPACE MATRIX (2021)\r\nKONSTRUKSI PERSEPSI MASYARAKAT TERHADAP UPAYA PEMERINTAH DALAM MENANGANI PANDEMI COVID-19 DI INDONESIA : PENDEKATAN COVID SCORE-10 (2021)', 'PELATIHAN LAPANGAN PENGELOLAAN HAMA TERPADU (PL-PHT) TANAMAN LADA DI DESA TRIBUANA KECAMATAN PUNGGELAN KABUPATEN BANJARNEGARA (2024)\r\nPENINGKATAN PRODUKSI OLAHAN GETHUK SINGKONG MENGGUNAKAN MIXER SYSTEM ROLLING DI KELOMPOK IBU-IBU DASA WISMA â€œPLOSO ARUMâ€ DUSUN PLOSODOYONG, NGALANG, GEDANGSARI GUNUNG KIDUL YOGYAKARTA (2023)\r\nHILIRISASI PRODUK HASIL PENELITIAN BIOSURFAKTAN SEBAGAI SALAH SATU SUBSTITUSI BAHAN IMPOR DALAM FORMULASI TINTA (2021)', 'https://scholar.google.co.id/citations?user=TdoLb_MAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6009536\r\nhttps://www.scopus.com/authid/detail.uri?authorId=59747811800'),
(20, '00-2109-6807', 'Ir. Eko Nursubiyantoro, S.T., M.T.', 'Lektor', 'eko.nsby@upnyk.ac.id', '00-2109-6807_dosen-eko.png', 'Proyek Capstone\r\nStatistika Industri\r\nManajemen Teknologi\r\nEkonomi Teknik', 'S1 - Universitas Pembangunan Nasional Veteran Yogyakarta\r\nS2 - Universitas Pembangunan Nasional Veteran Yogyakarta', 'PENINGKATAN KUALITAS PRODUK PADA INDUSTRI PENGECORAN LOGAM UD CANTENAN YOGYAKARTA DENGAN PENDEKATAN SIX SIGMA DAN MANAJEMEN RISIKO (2024)\r\nSISTEM ANAEROBIC DIGESTION DAN MIKROALGA TERINTEGRASI: BIOMETANA SERTA METABOLIT EKSTRASELULER EKSOPOLISAKARIDA UNTUK PENGEMBALIAN NUTRISI TANAH DAN MENINGKATKAN PERTUMBUHAN TUMBUHAN (2024)\r\nINTEGRASI SERVICE QUALITY DAN QUALITY FUNCTION DEPLOYMENT (QFD) SEBAGAI LANGKAH STRATEGI MENINGKATKAN PERINGKAT AKREDITASI PROGRAM STUDI TEKNIK INDUSTRI (2022)\r\nPENINGKATAN KUALITAS WEBSITE JURNAL OPSI MENGGUNAKAN SYSTEM USABILITY SCALE (SUS) DAN QUALITY FUNCTION DEPLOYMENT (QFD) (2021)\r\nPEMODELAN DAN SIMULASI BERBASIS AGENT BASED MODELLING AND SIMULATION (ABMS) UNTUK MENGETAHUI PENYEBARAN COVID-19 BERDASARKAN PERILAKU MANUSIA (2020)', 'PEMBERDAYAAN UKM KERAJINAN KIPAS TRADISIONAL SEBAGAI UPAYA EDUKASI DESA WISATA KERAJINAN DI DUSUN JIPANGAN, BANGUNJIWO, KAPANEWON KASIHAN, KABUPATEN BANTUL (2021)\r\nPENINGKATAN PEMBERDAYAAN EKONOMI MASYARAKAT MELALUI PEMASARAN PRODUK DAN JASA PADA KONDISI PANDEMIK COVID-19 (2020)\r\nPENDAMPINGAN PENINGKATAN PRODUKSI SENTRA INDUSTRI AYAM GORENG KALASAN (2019)', 'https://scholar.google.co.id/citations?user=TG3QgaQAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022570\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57216884896'),
(21, '00-2910-8903', 'Ismianti, S.T., M.Sc.', 'Lektor', 'ismianti@upnyk.ac.id', '00-2910-8903_dosen-ismianti.png', 'Sistem Produksi\r\nSistem Pengembangan Produk\r\nPerancangan Produk Ergonomis\r\nErgonomi Makro', 'S1 - Universitas Gadjah Mada\r\nS2 - Universitas Gadjah Mada', 'EVALUASI USABILITAS PADA SOFTWARE 3D PRINTING UNTUK MENINGKATKAN PROSES PEMBELAJARAN ADDITIVE MANUFACTURING (2024)\r\nANALISIS VALUE CHAIN PADA RUMAH PEMOTONGAN DAGING AYAM DALAM RANGKA PENGEMBANGAN EKOSISTEM HALAL (2024)\r\nPENINGKATAN KUALITAS WEBSITE PROGRAM KREATIVITAS MAHASISWA MENGGUNAKAN QUALITY FUNCTION DEPLOYMENT (QFD) SEBAGAI UPAYA PENINGKATAN PARTISIPASI MAHASISWA DAN PRESTASI PKM UPN VETERAN YOGYAKARTA (2022)\r\nANALISIS KEPUASAN MAHASISWA TERHADAP PEMBELAJARAN DARING DENGAN METODE IMPORTANCE PERFORMANCE ANALYSIS (IPA) DAN QUALITY FUNCTION DEPLOYMENT (QFD) (2021)\r\nPEMODELAN DAN SIMULASI BERBASIS AGENT BASED MODELLING AND SIMULATION (ABMS) UNTUK MENGETAHUI PENYEBARAN COVID-19 BERDASARKAN PERILAKU MANUSIA (2020)', 'PENDAMPINGAN PENERAPAN CIRCULAR ECONOMY DAN PENINGKATAN NILAI LIMBAH KULIT BUAH DURIAN MENJADI ECO ENZYME DI UKM BHUMI DURIAN, TRIHANGGO, GAMPING, SLEMAN (2024)\r\nPENDAMPINGAN KESELAMATAN KESEHATAN KERJA (K3) DAN KOMUNIKASI PEMASARAN SEBAGAI SARANA PENGEMBANGAN USAHA KELOMPOK PENGRAJIN ANYAMAN BAMBU PRIMA BAMBU YANG BERKELANJUTAN (2022)\r\nPEMBERDAYAAN KETRAMPILAN DAN PENINGKATAN EKONOMI MASYARAKAT MELALUI PEMANFAATAN LIMBAH BOTOL PLASTIK MENJADI LEM PIPA DI DESA SUKUNAN, BANYURADEN, GAMPING, SLEMAN (2021)', 'https://scholar.google.co.id/citations?hl=id&user=vedRn7kAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6723430\r\nhttps://www.scopus.com/pages/authors/57215011217'),
(22, '05-0607-7201', 'Wahyu Wibowo Eko Y., S.Pd., M.M., M.Or.', 'Lektor', 'wahyu.wibowo@upnyk.ac.id', '05-0607-7201_dosen-wahyu.png', 'Olah Raga', 'S1 - Universitas Negeri Yogyakarta\r\nS2 - Universitas Pembangunan Nasional Veteran', 'ANALISIS GREEN PURCHASING BEHAVIOR PADA MASYARAKAT DAERAH ISTIMEWA YOGYAKARTA PASCA KEBIJAKAN KANTONG PLASTIK BERBAYAR (2025)', 'PENGGUNAAN MESIN PENGUPAS MELINJO SISTEM SEMPROT GESEK UNTUK MENINGKATKAN PRODUKTIVITAS EMPING MELINJO DI KELOMPOK PENGRAJIN EMPING â€œROSO ECOâ€ DUSUN NGAMBAH, MULYODADI, BAMBANGLIPURO, BANTUL, YOGYAKARTA (2022)\r\nPENDAMPINGAN PENINGKATAN PRODUKSI SENTRA INDUSTRI AYAM GORENG KALASAN (2019)\r\nIbM kelompok ternak sapi dan kelompok ternak lele di Jogotirto (2016)', 'https://scholar.google.co.id/citations?hl=id&user=8QjIwNMAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022658'),
(23, '05-0802-7201', 'Ir. Puryani, S.T., M.T.', 'Lektor', 'puryani@upnyk.ac.id', '05-0802-7201_dosen-puryani.png', 'Penelitian Operasional 1\r\nPerencanaan dan Pengendalian Produksi', 'S1 - Institut Teknologi Bandung\r\nS2 - Institut Teknologi Bandung', 'PEMODELAN SISTEM DINAMIK DAN SPASIAL DINAMIK UNTUK PREDIKSI PERUBAHAN TUTUPAN LAHAN DI KAWASAN AGLOMERASI PERKOTAAN YOGYAKARTA (2024)\r\nPENGEMBANGAN MODEL RANTAI PASOK MEMPERTIMBANGKAN PERMINTAAN DAN LEAD TIME PROBABILISTIK DENGAN INTEGRASI VENDOR-BUYER (2022)\r\nPENGEMBANGAN MODEL PENGAMBILAN KEPUTUSAN MULTI KRITERIA PADA INDUSTRI MINUMAN KEMASAN UNTUK MEMINIMALKAN BIAYA PRODUKSI DAN MEMAKSIMALKAN UTILITAS MESIN MENGGUNAKAN STEP METHOD (2021)', 'PEMBERDAYAAN KELOMPOK MASYARAKAT SUB URBAN DALAM USAHA PENGELOLAAN SAMPAH ORGANIK DENGAN BUDIDAYA MAGGOT BSF (BLACK SOLDIER FLY) SEBAGAI PRODUK YANG BERNILAI EKONOMIS DI PADUKUHAN DUKUH, SINDUHRJO, NGAGLIK, SLEMAN, D.I YOGYAKARTA (2023)\r\nPBM KELOMPOK TANI \"NGUDI TANI I\" DAN KELOMPOK PETERNAK \"LEMBU BERKAH\" DI DESA SEMBUNGAN KECAMATAN NOGOSARI KABUPATEN BOYOLALI (2019)\r\nPKM Pengembangan Industri Batik Berbasis Kearifan Lokal di Industri Batik Plalangan dan Mantaran (2018)', 'https://scholar.google.com/citations?user=tUh11-sAAAAJ&hl=en\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022637\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57201074414'),
(24, '05-0805-6701', 'Prof. Ir. Nur Indrianti, M.T., D.Eng., IPU, ASEAN Eng.', 'Guru Besar', 'n.indrianti@upnyk.ac.id', '05-0805-6701_dosen-nur.png', 'Sistem Produksi\r\nSistem Industri Berkelanjutan\r\nPengambilan Keputusan Multi Kriteria', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Tokyo Institute of Technology', 'Pengembangan Sistem Pengendalian Mutu Tebu Berbasis Deep Learning untuk Mendukung Swasembada Gula dan Bioetanol Nasional (2025)\r\nA GENETIC ALGORITHM MODEL FOR OPTIMIZING SUSTAINABLE HETEROGENOUS VEHICLE ROUTING PROBLEMS WITH SIMULTANEOUS PICKUP AND DELIVERY OF FUELS PRODUCT DISTRIBUTION CONSIDERING CARBON TAX EMISSION UNDER TIME-WINDOW AND TIME-DEPENDENT (2024)\r\nPERANCANGAN APLIKASI PEMBUATAN MOTIF TENUN SONGKET OTOMATIS BERBASIS GENERATIVE AI SEBAGAI UPAYA OPTIMASI USAHA KECIL DAN MENENGAH (STUDI KASUS: PUSAT PENGEMBANGAN TENUN SONGKET PUTI RANIK JINTAN YOGYAKARTA) (2024)', 'PENGUATAN EKONOMI PKK MELALUI INOVASI KULINER BERBASIS PANGAN LOKAL UNTUK MENDUKUNG PARIWISATA GIRIKARTO YANG BERKELANJUTAN (2026)\r\nPENTAHELIX UNTUK PARIWISATA BERKELANJUTAN: MEMBANGUN EKOSISTEM BISNIS WISATA DI GIRIKARTO (2025)\r\nPENINGKATAN MUTU SISTEM INFORMASI PARIWISATA DESA WISATA GIRIKARTO UNTUK MENDUKUNG PARIWISATA BERKELANJUTAN (2024)', 'https://scholar.google.co.id/citations?user=gGkrgbYAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022591\r\nhttps://www.scopus.com/authid/detail.uri?authorId=15071306300'),
(25, '05-1303-7101', 'Dr. Ir. Sadi, S.T., M.T.', 'Lektor', 'sadi@upnyk.ac.id', '05-1303-7101_dosen-sadi.png', 'Material Teknik\r\nPengendalian dan Penjaminan Mutu\r\nRekayasa Kualitas\r\nDesain Eksperimen\r\nProses Manufaktur', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Sepuluh November\r\nS3 - Universitas Gadjah Mada', 'PENINGKATAN KUALITAS PRODUK PADA INDUSTRI PENGECORAN LOGAM UD CANTENAN YOGYAKARTA DENGAN PENDEKATAN SIX SIGMA DAN MANAJEMEN RISIKO (2024)\r\nINTEGRASI SERVICE QUALITY DAN QUALITY FUNCTION DEPLOYMENT (QFD) SEBAGAI LANGKAH STRATEGI MENINGKATKAN PERINGKAT AKREDITASI PROGRAM STUDI TEKNIK INDUSTRI (2022)\r\nPENINGKATAN KUALITAS WEBSITE JURNAL OPSI MENGGUNAKAN SYSTEM USABILITY SCALE (SUS) DAN QUALITY FUNCTION DEPLOYMENT (QFD) (2021)\r\nEVALUASI PERSIAPAN IMPLEMENTASI SISTEM MANAJEMEN MUTU ISO 9001:2015 MENGGUNAKAN METODE CIPP DAN TINGKAT KEPUASAN MAHASISWA PADA PROGRAM STUDI MAGISTER TEKNIK INDUSTRI UPN â€œVETERANâ€ YOGYAKARTA (2020)\r\nPENINGKATAN KUALITAS PRODUK PADA SENTRA INDUSTRI PENGECORAN LOGAM CEPER KLATEN DENGAN PENDEKATAN MANAJEMEN RESIKO DAN ANALYTICAL HIERARCHY PROCESS (2020)', 'APLIKASI MEDIA INOVASI PENGELOLAAN KEUANGAN DIGITAL DAN TEKNOLOGI TEPAT GUNA PADA PETERNAKAN KAMBING DI GROGOLAN UMBULMARTANI NGEMPLAK SLEMAN (2021)\r\nAPLIKASI DATABASE KURIKULUM DAN MEDIA INOVASI BAGI PEMANTAUAN PERKEMBANGAN KOMUNITAS MUSIK PADA SANGGAR SENI NOTOYUDAN, YOGYAKARTA (2019)', 'https://scholar.google.co.id/citations?hl=id&user=9_kq3yYAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6024072'),
(26, '05-1406-7101', 'Dr. Heru Cahya Rustamaji, S.Si., M.T.', 'Lektor', 'herucr@upnyk.ac.id', '05-1406-7101_dosen-heru.png', '', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Institut Pertanian Bogor', 'PENGEMBANGAN SMART AGROTOURISM HIDROPONIK MELON PREMIUM BERBASIS IOT MELALUI LIVING LAB UNTUK MENINGKATKAN PRODUKTIVITAS DAN DAYA SAING PETANI MILENIAL DI DESA KEBONAGUNG, KABUPATEN BANTUL (2026)\r\niPrimeTarget: Model Deteksi Komunitas untuk Identifikasi Target Protein Terapeutik dalam Pengobatan Presisi (2025)\r\nKAJIAN PROSES BISNIS SISTEM PENGELOLAAN PAJAK DAERAH PEMERINTAH KOTA YOGYAKARTA (2025)\r\nPengembangan Sistem Pengendalian Mutu Tebu Berbasis Deep Learning untuk Mendukung Swasembada Gula dan Bioetanol Nasional (2025)\r\nINTEGRASI KKN DENGAN SISTEM AKTIVITAS DAN PRESTASI MAHASISWA (SADEWA) UPN â€œVETERANâ€ YOGYAKARTA (2020)', 'PENERAPAN TEKNOLOGI MASS CUSTOMIZATION BERBASIS SISTEM PRODUKSI MODULAR DAN LAYANAN PEMESANAN WEB PADA UMKM PECI RAJUT AL-HUSNI (2026)\r\nPENGUATAN EKONOMI PKK MELALUI INOVASI KULINER BERBASIS PANGAN LOKAL UNTUK MENDUKUNG PARIWISATA GIRIKARTO YANG BERKELANJUTAN (2026)\r\nPENTAHELIX UNTUK PARIWISATA BERKELANJUTAN: MEMBANGUN EKOSISTEM BISNIS WISATA DI GIRIKARTO (2025)', 'https://scholar.google.co.id/citations?user=DGtGG8YAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6000454\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57202791161'),
(27, '05-1602-7302', 'Dr. Ir. Tri Wibawa, S.T., M.T.', 'Lektor', 'tri.wibawa@upnyk.ac.id', '05-1602-7302_dosen-tri.png', 'Menggambar Teknik\r\nSistem Pengembangan Produk\r\nBiomekanika Kerja\r\nMaterial Teknik\r\nTechnopreneurship', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Universitas Sebelas Maret', 'PENGEMBANGAN MATERIAL KOMPOSIT GLASS FIBER REINFORCED PLASTICS DENGAN PENAMBAHAN FILLER DI INDUSTRI TRANSPORTASI DENGAN PENDEKATAN METODE TAGUCHI (2025)\r\nCIRCULAR ECONOMY SEBAGAI STRATEGI PENINGKATAN KINERJA BERKELANJUTAN PADA DESTINASI WISATA ALAM DI BANTUL, YOGYAKARTA (2025)\r\nPENGEMBANGAN KOMPOSIT GLASS FIBER REINFORCED PLASTICS (GFRP) DENGAN MATRIKS UNSATURATED POLYESTER RESIN (UPRS) DI INDUSTRI TRANSPORTASI DENGAN PENDEKATAN RESPON SURFACE METODOLOGY (2024)\r\nPENENTUAN KOMPOSISI BAHAN BIOMATERIAL BONE SCAFFOLD HIDROSIAPATIT/GLISERIN YANG DIDOPING SELAC UNTUK MENINGKATKAN KUAT TEKAN DENGAN RESPONSE SURFACE METHODOLOGY (2023)\r\nPENGEMBANGAN 3D PRINTER UNTUK MENINGKATKAN AKURASI PADA PROSES PEMBUATAN BIOMATERIAL BONE SCAFFOLD (2022)', 'IMPLEMENTASI TEKNOLOGI PUPUK ORGANIK DALAM RANGKA PENGENDALIAN SAMPAH DI DESA WISATA SENDANGSARI, WONOSOBO (2024)\r\nPEMANFAATAN LIMBAH CARICA SEBAGAI PUPUK ORGANIK DI INDUSTRI KECIL SIRUP CARICA UD PONDOK MULYA DIENG WONOSOBO (2023)\r\nPKM Kelompok Wanita Tani Dalam Pengolahan Limbah Dapur Menjadi Eco-Enzime Sebagai Pupuk Organik Cair (2022)', 'https://scholar.google.co.id/citations?user=E4um8egAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6651917'),
(28, '05-1811-7301', 'Dr. Ir. Apriani Soepardi, S.TP., M.T.', 'Lektor Kepala', 'apriani.soepardi@upnyk.ac.id', '05-1811-7301_dosen-apriani.png', 'Metodologi Penelitian Teknik Industri\r\nPemodelan Sistem\r\nManajemen Energi\r\nSistem Pemeliharaan', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Universitas Brawijaya', 'PRODUKSI SURFAKTAN DARI RUMPUT LAUT UNTUK BAHAN AKTIF KOSMETIK DAN OBAT SKALA PILOT PLANT (2023)\r\nPengembangan Model Optimasi Penempatan Lokasi Stasiun Pengisian Daya Kendaraan Listrik: Studi Kasus di Ruas Jalan Tol Trans Jawa (2023)\r\nPENGEMBANGAN MODEL RANTAI PASOK MEMPERTIMBANGKAN PERMINTAAN DAN LEAD TIME PROBABILISTIK DENGAN INTEGRASI VENDOR-BUYER (2022)\r\nPengembangan Model Program In-house Energy Management pada Industri Baja di Indonesia (2021)\r\nPENGEMBANGAN STRATEGI PEMESINAN BENTUK RONGGA SEGITIGA UNTUK MENGURANGI WAKTU PEMESINAN (2019)', '', 'https://scholar.google.co.id/citations?hl=id&user=qCSChcAAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6035120\r\nhttps://www.scopus.com/authid/detail.uri?authorId=36835821300'),
(29, '05-2004-7801', 'Sutrisno, S.Si., M.T.', 'Lektor', 'sutrisno@upnyk.ac.id', '05-2004-7801_dosen-sutrisno.png', 'Matematika Optimasi\r\nMetode Heuristik\r\nAljabar Linier\r\nKalkulus\r\nDesain Eksperimen\r\nPengambilan Keputusan Multikriteria ', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung', 'RANCANG BANGUN APLIKASI PREDIKSI POROSITAS BATUAN RESERVOIR MINYAK DAN GAS BUMI MENGGUNAKAN METODE GEOSTATISTICS-KRIGING (2023)\r\nPENGEMBANGAN MODEL PENGAMBILAN KEPUTUSAN MULTI KRITERIA PADA INDUSTRI MINUMAN KEMASAN UNTUK MEMINIMALKAN BIAYA PRODUKSI DAN MEMAKSIMALKAN UTILITAS MESIN MENGGUNAKAN STEP METHOD (2021)\r\nANALISA KEPRESISIAN NILAI TRADE-OFF TERHADAP NILAI SOLUSI IDEAL PADA TEKNIK-TEKNIK PENGAMBILAN KEPUTUSAN MULTI KRITERIA BERBASIS JARAK (2020)\r\nPENINGKATKAN KUALITAS PRODUK KERAMIK MELALUI PENERAPAN METODE TAGUCHI MULTI RESPON UNTUK MENINGKATKAN DAYA SAING UKM KERAMIK DI ERA GLOBAL (STUDI KASUS DI SENTRA UKM KERAMIK KASONGAN, BANTUL, DIY) (2020)\r\nPENGEMBANGAN MODEL PENGAMBILAN KEPUTUSAN MULTI KRITERIA PADA PERUSAHAAN JASA UNTUK MENENTUKAN TRADE-OFF DARI TUJUAN PERUSAHAAN YANG SALING BERKONFLIK MENGGUNAKAN METODE SINGLE OBJECTIVE APPROACH (2019)', 'PENGOLAHAN LIMBAH CAIR DAN PENGELOLAAN SUMBER DAYA MANUSIA PADA UMKM BATIK TULIS PUTRI KAWUNG, BAYAT, KLATEN (2024)\r\nPENERAPAN ALAT PENGERING EMPING MELINJO, PEMASARAN ONLINE, PERBAIKAN MANAJEMEN USAHA, DAN PENDAFTARAN MEREK PRODUK PADA SENTRA EMPING MELINJO JUMENENG, DESA MARGOMULYO KAPANEWON SEYEGAN, SLEMAN, DIY (2023)\r\nPERBAIKAN CARA KERJA, PENERAPAN K-3, PENERAPAN PEMASARAN ONLINE, PERBAIKAN MANAJEMEN ORGANISASI, DAN PERBAIKAN KUALITAS PRODUK PADA SENTRA UKM KUNINGAN NGAWEN DESA SIDOKARTO KAPANEWON GODEAN, SLEMAN, DIY (2022)', 'https://scholar.google.co.id/citations?hl=id&user=_Vy9slYAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6656747\r\nhttps://www.scopus.com/pages/authors/57216984232'),
(30, '05-2112-7901', 'Ahmad Muhsin, S.T., M.Eng.', 'Lektor', 'ahmad.muhsin@upnyk.ac.id', '05-2112-7901_dosen-ahmad.png', 'Analisis dan Perancangan Sistem Informasi\r\nPemrograman Komputer\r\nEnterprises Resources Planning\r\nDecision Support System', 'S1 - Universitas Ahmad Dahlan\r\nS2 - Universitas Gadjah Mada', 'MODEL GREEN TRANSFORMATIONAL LEADERSHIP DAN GREEN HRM PRACTICES TERHADAP EMPLOYEE GREEN CREATIVITY DIMEDIASI MANAGEMENT GREEN INITIATIVES PADA UMKM KREATIF DIY (2026)\r\nPENERAPAN HASIL INOVASI LIQUID DETERGENT CHEMICAL MIXER MACHINE DALAM MENURUNKAN TINGKAT KELELAHAN SDM DAN MENINGKATKAN HASIL PRODUKSI SABUN CUCI PIRING PADA IKM â€œSAHABAT BERSIHâ€ DI YOGYAKARTA (2025)\r\nPENINGKATAN PUBLIKASI MELALUI IMPLEMENTASI ONLINE JOURNAL SYSTEM (OJS) PADA PRODI MAGISTER TEKNIK INDUSTRI (2024)\r\nEFEKTIVITAS PENENTUAN SUPPLIER MULTI CRITERIA DECISION MAKING (MCDM) MENGGUNAKAN METODE ANALYTIC HIERARCHY PROCESS (AHP) BERBASIS DECISION SUPPORT SYSTEM (DSS) (2022)\r\nPENERAPAN CONTINOUS REVIEW MODEL PADA INVENTORY MANAGEMENT RUMAH MAKAN CHICKENPEDIA BERBASIS SISTEM INFORMASI (2021)', 'PENINGKATAN HASIL PRODUKSI MELALUI PEMANFAATAN MESIN PEMARUT DOUBLE SLICE PADA KELOMPOK USAHA MAKANAN TRADISIONAL â€œHANA SNACKâ€ DUSUN KWASEN DESA SRIMARTANI KECAMATAN PIYUNGAN KABUPATEN BANTUL YOGYAKARTA (2021)', 'https://scholar.google.co.id/citations?hl=id&user=qEMejzgAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022639\r\nhttps://www.scopus.com/pages/authors/57200568958'),
(31, '05-2407-7004', 'Moch. Chaeron, S.T., M.T.', 'Lektor', 'm.chaeron@upnyk.ac.id', '05-2407-7004_dosen-chaeron.png', 'Elemen Mesin\r\nMekanika Teknik\r\nOtomasi Proses Produksi\r\nFlexible Manufacturing System', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung', 'PEMODELAN SISTEM DINAMIK DAN SPASIAL DINAMIK UNTUK PREDIKSI PERUBAHAN TUTUPAN LAHAN DI KAWASAN AGLOMERASI PERKOTAAN YOGYAKARTA (2024)\r\nPENGEMBANGAN MODEL EPQ MULTI ITEM YANG MEMPERTIMBANGKAN TINGKAT KECACATAN PRODUK, REWORK, DAN SHORTAGE (2023)\r\nPENGEMBANGAN MODEL RANTAI PASOK MEMPERTIMBANGKAN PERMINTAAN DAN LEAD TIME PROBABILISTIK DENGAN INTEGRASI VENDOR-BUYER (2022)\r\nPengembangan Model Program In-house Energy Management pada Industri Baja di Indonesia (2021)\r\nPENGEMBANGAN STRATEGI PEMESINAN BENTUK RONGGA SEGITIGA UNTUK MENGURANGI WAKTU PEMESINAN (2019)', '', 'https://scholar.google.co.id/citations?user=31RrK24AAAAJ&hl=id&oi=sra\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022614\r\nhttps://www.scopus.com/authid/detail.uri?authorId=36945068100'),
(32, '05-2507-8701', 'Yuli Dwi Astanti, S.T., M.T.', 'Lektor', 'yulidwi.astanti@upnyk.ac.id', '05-2507-8701_dosen-yuli.png', 'Simulasi Sistem Industri\r\nSimulasi Sistem Dinamis\r\nSistem Industri Berkelanjutan\r\nGreen Supply Chain Management\r\nPerancangan Tata Letak Fasilitas\r\nTechnopreneurship', 'S1 - Universitas Islam Indonesia\r\nS2 - Institut Teknologi Sepuluh November', 'ANALISIS HIDROGEOKIMIA DAN KINERJA FILTER MORTAR BERPORI UNTUK PENYISIHAN BESI (FE) PADA AIR TANAH DI KABUPATEN SLEMAN (2025)\r\nPENGELOLAAN KUALITAS UDARA DENGAN SISTEM DINAMIK DAN IOT UNTUK MENDUKUNG EKONOMI HIJAU DI YOGYAKARTA (2024)\r\nPENGEMBANGAN MODEL TERINTEGRASI DISCRETE EVENT SYSTEM SIMULATION DAN SYSTEM DYNAMIC DALAM UPAYA PENINGKATAN KUALITAS PELAYANAN KESEHATAN PASCA PANDEMI COVID-19 (2023)\r\nKAJIAN EKONOMI HIJAU DI KABUPATEN SLEMAN, DAERAH ISTIMEWA YOGYAKARTA (2022)\r\nPENERAPAN MODEL SUPPLY-PRICES STABILIZATION PADA JARINGAN RANTAI PASOK INDUSTRI AYAM BROILER UD DIKA ARENDA (2021)', 'PEMBERDAYAAN KELOMPOK MASYARAKAT SUB URBAN DALAM USAHA PENGELOLAAN SAMPAH ORGANIK DENGAN BUDIDAYA MAGGOT BSF (BLACK SOLDIER FLY) SEBAGAI PRODUK YANG BERNILAI EKONOMIS DI PADUKUHAN DUKUH, SINDUHRJO, NGAGLIK, SLEMAN, D.I YOGYAKARTA (2023)\r\nPKM Optimalisasi Produksi dan Penjualan Kerajinan Enceng Gondok Menuju Penguatan Branding Industri Kreatif Ramah Lingkungan (2022)\r\nPBM PENINGKATAN KAPASITAS PRODUKSI DAN KUALITAS PRODUK KERAJINAN BAMBU DI DESA POKAK, CEPER, KLATEN (2019)', 'https://scholar.google.co.id/citations?user=mARNalQAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022588\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57201076947'),
(33, '05-2511-7401', 'Dr. Agus Ristono, S.T., M.T.', 'Lektor Kepala', 'agus.ristono@upnyk.ac.id', '05-2511-7401_dosen-agus.png', 'Manajemen Hubungan Pelanggan\r\nManajemen Hubungan Pemasok\r\nSistem Rantai Pasok\r\nManajemen Industri', 'S1 - Sekolah Tinggi Teknologi Telematika Telkom\r\nS2 - Institut Teknologi Bandung\r\nS3 - Universitas Brawijaya', 'METODE KOMPREHENSIF DALAM PENENTUAN STRATEGI MITIGASI RESIKO PROSES PEODUKSI DI PT. ADI SATRIA ABADI (2026)\r\nDAMPAK FINANCIAL TECHNOLOGY, MODAL SOSIAL, DAN CAPABILITAS DINAMIS TERHADAP KINERJA PELAKU UKM PARIWISATA DI DIY: PENDEKATAN MIXED-METHOD (2026)\r\nFINTECH ADOPTION AND MSME FINANCIAL PERFORMANCE TOWARD SUSTAINABLE BUSINESS: THE MODERATING ROLE OF DIGITAL FINANCIAL LITERACY (2026)\r\nDAMPAK MODAL SOSIAL OFFLINE DAN ONLINE TERHADAP KINERJA PELAKU UKM PARIWISATA DI DIY: PENDEKATAN MIXED-METHOD\r\nPENINGKATAN PUBLIKASI MELALUI IMPLEMENTASI ONLINE JOURNAL SYSTEM (OJS) PADA PRODI MAGISTER TEKNIK INDUSTRI (2024)', 'PENGUATAN KEUANGAN RUMAH TANGGA BERKELANJUTAN MELALUI LITERASI KEUANGAN DAN KANDANG KOMUNAL PADA MASYARAKAT NON-PRODUKTIF DI KEPARAKAN LOR (2026)\r\nPEMBERDAYAAN PUSAT KEGIATAN BELAJAR MASYARAKAT MELALUI LITERASI KEUANGAN DAN MANAJEMEN BISNIS UNTUK PENGEMBANGAN BISNIS PRODUK BERBASIS BATIK (2024)\r\nIbM Kelompok Usaha Kerajinan Gypsum (2013)', 'https://scholar.google.co.id/citations?user=AXy5UysAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022720\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57205338485'),
(34, '05-2808-7701', 'Trismi Ristyowati, S.T., M.T.', 'Lektor', 'trismi@upnyk.ac.id', '05-2808-7701_dosen-trismi.png', 'Analisis Biaya\r\nProyek Capstone\r\nManajemen Proyek\r\nPengantar Ekonomika', 'S1 - Universitas Pembangunan Nasional Veteran Yogyakarta\r\nS2 - Institut Teknologi Sepuluh November', 'MODEL KLASIFIKASI KEPUTUSAN SELEKSI PENGADUAN PERKARA PADA BADAN PENYELESAIAN SENGKETA KONSUMEN (BPSK) KOTA YOGYAKARTA (2024)\r\nMITIGASI KERUSAKAN LINGKUNGAN DI WILAYAH CANGKRINGAN, SLEMAN, DIY (2021)\r\nMITIGASI PENYEBARAN DEBU PADA INDUSTRI PENGOLAHAN BATU ANDESIT YANG RAMAH LINGKUNGAN (2020)', 'UPAYA PENINGKATAN KINERJA YANG RAMAH LINGKUNGAN PADA DINDA HAYU BATIK DI KAMPUNG MUNGGON PADUKUHAN MUNGGON DESA SENDANGTIRTO KECAMATAN BERBAH KABUPATEN SLEMAN (2020)\r\nREKAYASA OPTIMALISASI PENGELOLAAN AIR HUJAN DENGAN MENGGUNAKAN METODE INTERKONEKSI SEBAGAI UPAYA PENGELOLAAN LINGKUNGAN HIDUP DI BEDREG, MAGUWOHARJO, DEPOK, SLEMAN, D.I.Y (2019)', 'https://scholar.google.co.id/citations?user=ln-WQB0AAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022668\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57218204459'),
(35, '05-2905-7101', 'Ir. Laila Nafisah, S.T., M.T.', 'Lektor', 'laila@upnyk.ac.id', '05-2905-7101_dosen-laila.png', 'Statistika Industri\r\nMetodologi Penelitian Teknik Industri\r\nPemodelan Sistem\r\nSistem Rantai Pasok\r\nSistem Persediaan', 'S1 - Universitas Pembangunan Nasional Veteran\r\nS2 - Institut Teknologi Bandung', 'PENERAPAN INOVASI KELEMBAGAAN DAN PENINGKATAN KUALITAS SUMBERDAYA MANUSIA MENUJU BUM DESA KATON MARGO SEMBADA YANG TANGKAS DAN TANGGUH DI SLEMAN YOGYAKARTA (2024)\r\nPENGEMBANGAN MODEL EPQ MULTI ITEM YANG MEMPERTIMBANGKAN TINGKAT KECACATAN PRODUK, REWORK, DAN SHORTAGE (2023)\r\nPENERAPAN CONTINOUS REVIEW MODEL PADA INVENTORY MANAGEMENT RUMAH MAKAN CHICKENPEDIA BERBASIS SISTEM INFORMASI (2021)\r\nPENERAPAN MODEL SUPPLY-PRICES STABILIZATION PADA JARINGAN RANTAI PASOK INDUSTRI AYAM BROILER UD DIKA ARENDA (2021)\r\nModel Advokasi Masyarakat Penghuni Sultan Ground Guna Mendapatkan Hak Pakai Atas Tanah Milik Keraton Dengan Menggunakan Metode Participatory Rural Appraisal (PRA) Pada Warga Di Ex Rel Kereta Api Dusun Glondong Tirtonirmolo Kasihan Bantul Yogyakarta (2020)', 'PBM PENINGKATAN KUALITAS KELEMBAGAAN DAN SUMBER DAYA MANUSIA MENUJU SDM YANG UNGGUL DAN AMANAH PADA PANTI ASUHAN YATIM DAN DHUAFA \"AL-AFIYAH\" YOGYAKARTA (2024)\r\nPENINGKATAN HASIL PRODUKSI MELALUI PEMANFAATAN MESIN PEMARUT DOUBLE SLICE PADA KELOMPOK USAHA MAKANAN TRADISIONAL \"HANA SNACK\" DUSUN KWASEN DESA SRIMARTANI KECAMATAN PIYUNGAN KABUPATEN BANTUL YOGYAKARTA (2021)\r\nPKM Pengembangan Industri Batik Berbasis Kearifan Lokal di Industri Batik Plalangan dan Mantaran (2018)', 'https://scholar.google.co.id/citations?user=sEeG0JsAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022647\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57191254046'),
(36, '07-1101-6601', 'Ir. Irwan Soejanto, M.T.', 'Lektor', 'irwansoejanto@upnyk.ac.id', '07-1101-6601_dosen-irwan.png', 'Kimia Dasar\r\nOrganisasi dan Manajemen Perusahaan Industri\r\nKesehatan dan Keselamatan Kerja\r\nSistem Manajemen Lingkungan\r\nPendidikan Kewarganegaraan', 'S1 - Universitas Pembangunan Nasional Veteran Jawa Timur\r\nS2 - Institut Teknologi Sepuluh November', 'PENERAPAN VIRTUAL REALITY DALAM PERANCANGAN LINGKUNGAN KERJA MANUFAKTUR YANG ERGONOMIS GUNA MENCEGAH RESIKO KECELAKAAN KERJA DI INDUSTRI PENGECORAN LOGAM KLATEN (2023)\r\nPENERAPAN ENGINEERING CONTROL DAN ADMINISTRATIVE CONTROL BERBASIS INTELLIGENCE ALGORITHM DAN INTERNET OF THINGS (IOT) SEBAGAI INTERVENSI ERGONOMI DALAM RANGKA MITIGASI K3 (2022)\r\nKONSTRUKSI PERSEPSI MASYARAKAT TERHADAP UPAYA PEMERINTAH DALAM MENANGANI PANDEMI COVID-19 DI INDONESIA : PENDEKATAN COVID SCORE-10 (2021)\r\nPENDEKATAN MULTIPLE CRITERIA ANALYSIS UNTUK MENENTUKAN POLA DAN STRATEGI PENANGGULANGAN BENCANA CORONA VIRUS : STUDI KASUS DI YOGYAKARTA (2020)\r\nPENGEMBANGAN MODEL DAN SIMULASI PENERIMAAN PENDAPATAN RETRIBUSI PARKIR TEPI JALAN (ON-STREET) UNTUK MENINGKATKAN PENDAPATAN ASLI DAERAH : STUDI KASUS DI WILAYAH KABUPATEN SLEMAN (2018)', 'PENGUATAN KAPASITAS UMKM BATIK BAYAT MELALUI INOVASI BISNIS DAN PEMASARAN PRODUK (2026)\r\nPBM PENINGKATAN KAPASITAS PRODUKSI DAN KUALITAS PRODUK KERAJINAN BAMBU DI DESA POKAK, CEPER, KLATEN (2019)', 'https://scholar.google.co.id/citations?user=i4bgzAIAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6009023\r\nhttps://www.scopus.com/authid/detail.uri?authorId=59245233200'),
(37, '2436-7776-7823-', 'Nuzila Putri Al-Bana, S.T., M.T.', 'Asisten Ahli', 'nuzilaputri.albana@upnyk.ac.id', '2436-7776-7823-0112_dosen-nuzila.png', 'Sistem Pengembangan Produk\r\nErgonomi', 'S1 - Universitas Islam Indonesia\r\nS2 - Universitas Islam Indonesia', 'MODEL HYBRID AUTOMATIC ESSAY SCORING (HAES) DENGAN MULTITASK LEARNING UNTUK PENILAIAN DAN DETEKSI KEASLIAN JAWABAN ESAI (2026)', '', 'https://scholar.google.co.id/citations?user=gsRxVLcAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6944044\r\nhttps://www.scopus.com/authid/detail.uri?authorId=58907778100');

-- --------------------------------------------------------

--
-- Table structure for table `dosen_mti`
--

CREATE TABLE `dosen_mti` (
  `nidn` varchar(15) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `riwayat_pendidikan` text DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `jabatan_fungsional` varchar(50) NOT NULL,
  `mata_kuliah` text DEFAULT NULL,
  `penelitian` text DEFAULT NULL,
  `pengabdian_masyarakat` text DEFAULT NULL,
  `publikasi` text DEFAULT NULL,
  `foto_dosen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen_mti`
--

INSERT INTO `dosen_mti` (`nidn`, `nama_lengkap`, `riwayat_pendidikan`, `email`, `jabatan_fungsional`, `mata_kuliah`, `penelitian`, `pengabdian_masyarakat`, `publikasi`, `foto_dosen`) VALUES
('00-0407-9305', 'Dhimas Arief Dharmawan, S.T., Ph.D.', 'S1 - Universitas Gadjah Mada\r\nS3 - Nanyang Technological University', 'dhimas.arief@upnyk.ac.id', 'Lektor', '', 'ANALISIS EFISIENSI DAN KINERJA YOLOV8 UNTUK KLASIFIKASI CITRA DAUN TANAMAN BERKHASIAT OBAT PADA PERANGKAT BERGERAK (2026)\r\nPENGEMBANGAN SISTEM UNTUK MENDUKUNG LAYANAN LPPM (LEMBAGA PENELITIAN DAN PENGABDIAN KEPADA MASYARAKAT) YANG RESPONSIF (2026)\r\nImplementasi algoritma machine learning dan mixed-matrix membrane berbahan lokal pada bioreaktor terintegrasi guna meningkatkan produksi biometana dari berbagai limbah industri (2026)\r\nPERANCANGAN METODE FACE ANTI-SPOOFING BERBASIS PEMBELAJARAN MENDALAM (DEEP LEARNING) MULTI TAHAP (2026)\r\nPENGEMBANGAN SISTEM INFORMASI KERJASAMA EKSTERNAL UNTUK MENDUKUNG KINERJA LEMBAGA PENELITIAN DAN PENGABDIAN MASYARAKAT UPN VETERAN YOGYAKARTA (2025)', 'USE OF IT TOURISM DEVELOPMENT IN TAIWAN (2025)', 'https://scholar.google.co.id/citations?user=-1OBtjMAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6799555\r\nhttps://www.scopus.com/authid/detail.uri?authorId=56516931400', '00-0407-9305_dosen-dhimas.jpg'),
('00-1010-8201', 'Dr. M. Shodiq Abdul Khanan, S.T., M.T.', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung', 'shodiq@upnyk.ac.id', 'Lektor', '', 'PENGEMBANGAN MODEL CELLULAR MANUFACTURING SYSTEM DENGAN KONDISI KETIDAKPASTIAN DEMAND (2015)', 'PKM UKM Bakpia 803 dan UKM Bakpia 703 di Desa Minomartani Kecamatan Ngaglik Kabupaten Sleman Provinsi DIY (2018)\r\nIbM Kelompok Ternak Ikan di Triharjo (2017)\r\nIbPE Industri Sarung Tangan Kulit di Yogyakarta (2015)', 'https://scholar.google.co.id/citations?hl=id&user=nqGwYIsAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6005029\r\nhttps://www.scopus.com/pages/authors/57189580615', '00-1010-8201_dosen-shodiq.png'),
('00-1202-8906', 'Ir. R. Achmad Chairdino Leuveano, S.T., M.SC., Ph.D.', 'S1 - Universitas Islam Indonesia\r\nS2 - Universiti Teknikal Malaysia Melaka\r\nS3 - Universiti Kebangsaan Malaysia', 'raden.achmad@upnyk.ac.id', 'Lektor', '', 'ANALISIS EFISIENSI DAN KINERJA YOLOV8 UNTUK KLASIFIKASI CITRA DAUN TANAMAN BERKHASIAT OBAT PADA PERANGKAT BERGERAK (2026)\r\nPERANCANGAN DESAIN PRODUKSI DAN ANALISIS TEKNO-EKONOMI SISTEM MEMBRAN REVERSE ELECTRODIALYSIS UNTUK BLUE ENERGY BERBASIS GRADIEN SALINITAS (2026)\r\nIMPLEMENTASI YOLOV11 UNTUK PENGENALAN AKSARA BATAK PADA PUSTAHA LAKLAK SEARA REAL TIME (2025)\r\nOPTIMALISASI KEBERLANJUTAN RANTAI PASOK HALAL DAGING AYAM MELALUI MANAJEMEN RISIKO DAN KESADARAN PEMANGKU KEPENTINGAN (2025)\r\nPengembangan Sistem Pengendalian Mutu Tebu Berbasis Deep Learning untuk Mendukung Swasembada Gula dan Bioetanol Nasional (2025)', '', 'https://scholar.google.co.id/citations?user=u3HZ-agAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6831888\r\nhttps://www.scopus.com/authid/detail.uri?authorId=55932454400', '00-1202-8906_dosen-chairdino.png'),
('00-1205-9006', 'Dr. Hasan Mastrisiswadi, S.T., M.Sc.', 'S1 - Universitas Diponegoro\r\nS2 - Universitas Gadjah Mada', 'mastrisiswadi@upnyk.ac.id', 'Lektor', '', 'ANALISIS KEPUASAN MAHASISWA TERHADAP PEMBELAJARAN DARING DENGAN METODE IMPORTANCE PERFORMANCE ANALYSIS (IPA) DAN QUALITY FUNCTION DEPLOYMENT (QFD) (2021)\r\nANALISIS USABILITAS DAN PREFERENSI PENGGUNAAN VIDEO CONFERENCE SEBAGAI MEDIA PEMBELAJARAN DARING SELAMA PANDEMI COVID-19 MENGGUNAKAN SYSTEM USABILITY SCALE DAN ANALYTIC HIERARCHY PROCESS (2021)\r\nDESAIN KONSEPTUAL 3D PRINTING UNTUK PEMBUATAN BIOKOMPOSIT BONE SCAFFOLD (2020)\r\nPengembangan Desain Kemasan Ikan Asap (Smoked Fish) Untuk Meningkatkan Daya Saing di Pasar Bebas MEA (2018)', 'PENDAMPINGAN KESELAMATAN KESEHATAN KERJA (K3) DAN KOMUNIKASI PEMASARAN SEBAGAI SARANA PENGEMBANGAN USAHA KELOMPOK PENGRAJIN ANYAMAN BAMBU PRIMA BAMBU YANG BERKELANJUTAN (2022)\r\nPEMBERDAYAAN KETRAMPILAN DAN PENINGKATAN EKONOMI MASYARAKAT MELALUI PEMANFAATAN LIMBAH BOTOL PLASTIK MENJADI LEM PIPA DI DESA SUKUNAN, BANYURADEN, GAMPING, SLEMAN (2021)\r\nPENGGUNAAN MESIN CUCI EMPON-EMPON SITEM BILAS PUTAR UNTUK MEPERCEPAT PRODUKTIVITAS JAMU DI PENGRAJIN JAMU “SEGER WARAS” DUSUN DRONCO, DESA GIRIREJO, KECAMATAN IMOGIRI, KABUPATEN BANTUL.YOGYAKARTA (2021)', 'https://scholar.google.co.id/citations?hl=id&user=bwpZ8bMAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6723432\r\nhttps://www.scopus.com/pages/authors/57204196253', '00-1205-9006_dosen-hasan.png'),
('00-1711-8104', 'Ir. Andreas Mahendro Kuncoro, S.T., M.Sc., M.Sc., Ph.D.', 'S1 - Universitas Gadjah Mada\r\nS2 - University of Cincinnati\r\nS3 - University of Central Florida', 'andreas.mahendro@upnyk.ac.id', 'Lektor', '', 'DAMPAK KERJA SAMA PERDAGANGAN INDONESIA-CHINA TERHADAP PRODUKSI DAN KEPUTUSAN USAHATANI BAWANG PUTIH DI INDONESIA (2026)\r\nPERANCANGAN DESAIN PRODUKSI DAN ANALISIS TEKNO-EKONOMI SISTEM MEMBRAN REVERSE ELECTRODIALYSIS UNTUK BLUE ENERGY BERBASIS GRADIEN SALINITAS (2026)\r\nA GENETIC ALGORITHM MODEL FOR OPTIMIZING SUSTAINABLE HETEROGENOUS VEHICLE ROUTING PROBLEMS WITH SIMULTANEOUS PICKUP AND DELIVERY OF FUELS PRODUCT DISTRIBUTION CONSIDERING CARBON TAX EMISSION UNDER TIME-WINDOW AND TIME-DEPENDENT (2024)\r\nINFLUENCE OF ENTREPRENEURIAL ORIENTATION ON THE BUSINESS OF SOCIOPRENEURS: THE CASES OF INDONESIA AND THE PHILIPPINE (2024)\r\nORIENTASI KEWIRAUSAHAAN DAN KINERJA USAHA: PERAN DUKUNGAN PEMERINTAH DAN KARAKTER WIRAUSAHA PRIBUMI (2021)', 'PENDAMPINGAN PENINGKATAN LITERASI KEUANGAN RUMAH TANGGA DI MASA PANDEMI (2021)\r\nPELATIHAN PENYUSUNAN PROGRAM SEKOLAH DALAM MENGHADAPI KONDISI DARURAT (WABAH COVID-19) (2020)', 'https://scholar.google.co.id/citations?user=WSfoIQ0AAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6025585\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57220077108', '00-1711-8104_dosen-andreas.png'),
('05-0805-6701', 'Prof. Ir. Nur Indrianti, M.T., D.Eng., IPU, ASEAN Eng.', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Tokyo Institute of Technology', 'n.indrianti@upnyk.ac.id', 'Guru Besar', '', 'Pengembangan Sistem Pengendalian Mutu Tebu Berbasis Deep Learning untuk Mendukung Swasembada Gula dan Bioetanol Nasional (2025)\r\nA GENETIC ALGORITHM MODEL FOR OPTIMIZING SUSTAINABLE HETEROGENOUS VEHICLE ROUTING PROBLEMS WITH SIMULTANEOUS PICKUP AND DELIVERY OF FUELS PRODUCT DISTRIBUTION CONSIDERING CARBON TAX EMISSION UNDER TIME-WINDOW AND TIME-DEPENDENT (2024)\r\nPERANCANGAN APLIKASI PEMBUATAN MOTIF TENUN SONGKET OTOMATIS BERBASIS GENERATIVE AI SEBAGAI UPAYA OPTIMASI USAHA KECIL DAN MENENGAH (STUDI KASUS: PUSAT PENGEMBANGAN TENUN SONGKET PUTI RANIK JINTAN YOGYAKARTA) (2024)', 'PENGUATAN EKONOMI PKK MELALUI INOVASI KULINER BERBASIS PANGAN LOKAL UNTUK MENDUKUNG PARIWISATA GIRIKARTO YANG BERKELANJUTAN (2026)\r\nPENTAHELIX UNTUK PARIWISATA BERKELANJUTAN: MEMBANGUN EKOSISTEM BISNIS WISATA DI GIRIKARTO (2025)\r\nPENINGKATAN MUTU SISTEM INFORMASI PARIWISATA DESA WISATA GIRIKARTO UNTUK MENDUKUNG PARIWISATA BERKELANJUTAN (2024)', 'https://scholar.google.co.id/citations?user=gGkrgbYAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022591\r\nhttps://www.scopus.com/authid/detail.uri?authorId=15071306300', '05-0805-6701_dosen-nur.png'),
('05-1303-7101', 'Dr. Ir. Sadi, S.T., M.T.', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Sepuluh November\r\nS3 - Universitas Gadjah Mada', 'sadi@upnyk.ac.id', 'Lektor', '', 'PENINGKATAN KUALITAS PRODUK PADA INDUSTRI PENGECORAN LOGAM UD CANTENAN YOGYAKARTA DENGAN PENDEKATAN SIX SIGMA DAN MANAJEMEN RISIKO (2024)\r\nINTEGRASI SERVICE QUALITY DAN QUALITY FUNCTION DEPLOYMENT (QFD) SEBAGAI LANGKAH STRATEGI MENINGKATKAN PERINGKAT AKREDITASI PROGRAM STUDI TEKNIK INDUSTRI (2022)\r\nPENINGKATAN KUALITAS WEBSITE JURNAL OPSI MENGGUNAKAN SYSTEM USABILITY SCALE (SUS) DAN QUALITY FUNCTION DEPLOYMENT (QFD) (2021)\r\nEVALUASI PERSIAPAN IMPLEMENTASI SISTEM MANAJEMEN MUTU ISO 9001:2015 MENGGUNAKAN METODE CIPP DAN TINGKAT KEPUASAN MAHASISWA PADA PROGRAM STUDI MAGISTER TEKNIK INDUSTRI UPN “VETERAN” YOGYAKARTA (2020)\r\nPENINGKATAN KUALITAS PRODUK PADA SENTRA INDUSTRI PENGECORAN LOGAM CEPER KLATEN DENGAN PENDEKATAN MANAJEMEN RESIKO DAN ANALYTICAL HIERARCHY PROCESS (2020)', 'APLIKASI MEDIA INOVASI PENGELOLAAN KEUANGAN DIGITAL DAN TEKNOLOGI TEPAT GUNA PADA PETERNAKAN KAMBING DI GROGOLAN UMBULMARTANI NGEMPLAK SLEMAN (2021)\r\nAPLIKASI DATABASE KURIKULUM DAN MEDIA INOVASI BAGI PEMANTAUAN PERKEMBANGAN KOMUNITAS MUSIK PADA SANGGAR SENI NOTOYUDAN, YOGYAKARTA (2019)', 'https://scholar.google.co.id/citations?hl=id&user=9_kq3yYAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6024072', '05-1303-7101_dosen-sadi.png'),
('05-1406-7101', 'Dr. Heru Cahya Rustamaji, S.Si., M.T.', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Institut Pertanian Bogor', 'herucr@upnyk.ac.id', 'Lektor', '', 'PENGEMBANGAN SMART AGROTOURISM HIDROPONIK MELON PREMIUM BERBASIS IOT MELALUI LIVING LAB UNTUK MENINGKATKAN PRODUKTIVITAS DAN DAYA SAING PETANI MILENIAL DI DESA KEBONAGUNG, KABUPATEN BANTUL (2026)\r\niPrimeTarget: Model Deteksi Komunitas untuk Identifikasi Target Protein Terapeutik dalam Pengobatan Presisi (2025)\r\nKAJIAN PROSES BISNIS SISTEM PENGELOLAAN PAJAK DAERAH PEMERINTAH KOTA YOGYAKARTA (2025)\r\nPengembangan Sistem Pengendalian Mutu Tebu Berbasis Deep Learning untuk Mendukung Swasembada Gula dan Bioetanol Nasional (2025)\r\nINTEGRASI KKN DENGAN SISTEM AKTIVITAS DAN PRESTASI MAHASISWA (SADEWA) UPN “VETERAN” YOGYAKARTA (2020)', 'PENERAPAN TEKNOLOGI MASS CUSTOMIZATION BERBASIS SISTEM PRODUKSI MODULAR DAN LAYANAN PEMESANAN WEB PADA UMKM PECI RAJUT AL-HUSNI (2026)\r\nPENGUATAN EKONOMI PKK MELALUI INOVASI KULINER BERBASIS PANGAN LOKAL UNTUK MENDUKUNG PARIWISATA GIRIKARTO YANG BERKELANJUTAN (2026)\r\nPENTAHELIX UNTUK PARIWISATA BERKELANJUTAN: MEMBANGUN EKOSISTEM BISNIS WISATA DI GIRIKARTO (2025)', 'https://scholar.google.co.id/citations?user=DGtGG8YAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6000454\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57202791161', '05-1406-7101_dosen-heru.png'),
('05-1602-7302', 'Dr. Ir. Tri Wibawa, S.T., M.T.', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Universitas Sebelas Maret', 'tri.wibawa@upnyk.ac.id', 'Lektor', '', 'PENGEMBANGAN MATERIAL KOMPOSIT GLASS FIBER REINFORCED PLASTICS DENGAN PENAMBAHAN FILLER DI INDUSTRI TRANSPORTASI DENGAN PENDEKATAN METODE TAGUCHI (2025)\r\nCIRCULAR ECONOMY SEBAGAI STRATEGI PENINGKATAN KINERJA BERKELANJUTAN PADA DESTINASI WISATA ALAM DI BANTUL, YOGYAKARTA (2025)\r\nPENGEMBANGAN KOMPOSIT GLASS FIBER REINFORCED PLASTICS (GFRP) DENGAN MATRIKS UNSATURATED POLYESTER RESIN (UPRS) DI INDUSTRI TRANSPORTASI DENGAN PENDEKATAN RESPON SURFACE METODOLOGY (2024)\r\nPENENTUAN KOMPOSISI BAHAN BIOMATERIAL BONE SCAFFOLD HIDROSIAPATIT/GLISERIN YANG DIDOPING SELAC UNTUK MENINGKATKAN KUAT TEKAN DENGAN RESPONSE SURFACE METHODOLOGY (2023)\r\nPENGEMBANGAN 3D PRINTER UNTUK MENINGKATKAN AKURASI PADA PROSES PEMBUATAN BIOMATERIAL BONE SCAFFOLD (2022)', 'IMPLEMENTASI TEKNOLOGI PUPUK ORGANIK DALAM RANGKA PENGENDALIAN SAMPAH DI DESA WISATA SENDANGSARI, WONOSOBO (2024)\r\nPEMANFAATAN LIMBAH CARICA SEBAGAI PUPUK ORGANIK DI INDUSTRI KECIL SIRUP CARICA UD PONDOK MULYA DIENG WONOSOBO (2023)\r\nPKM Kelompok Wanita Tani Dalam Pengolahan Limbah Dapur Menjadi Eco-Enzime Sebagai Pupuk Organik Cair (2022)', 'https://scholar.google.co.id/citations?user=E4um8egAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6651917', '05-1602-7302_dosen-tri.png'),
('05-1811-7301', 'Dr. Ir. Apriani Soepardi, S.TP., M.T.', 'S1 - Universitas Gadjah Mada\r\nS2 - Institut Teknologi Bandung\r\nS3 - Universitas Brawijaya', 'apriani.soepardi@upnyk.ac.id', 'Lektor Kepala', '', 'PRODUKSI SURFAKTAN DARI RUMPUT LAUT UNTUK BAHAN AKTIF KOSMETIK DAN OBAT SKALA PILOT PLANT (2023)\r\nPengembangan Model Optimasi Penempatan Lokasi Stasiun Pengisian Daya Kendaraan Listrik: Studi Kasus di Ruas Jalan Tol Trans Jawa (2023)\r\nPENGEMBANGAN MODEL RANTAI PASOK MEMPERTIMBANGKAN PERMINTAAN DAN LEAD TIME PROBABILISTIK DENGAN INTEGRASI VENDOR-BUYER (2022)\r\nPengembangan Model Program In-house Energy Management pada Industri Baja di Indonesia (2021)\r\nPENGEMBANGAN STRATEGI PEMESINAN BENTUK RONGGA SEGITIGA UNTUK MENGURANGI WAKTU PEMESINAN (2019)', '', 'https://scholar.google.co.id/citations?hl=id&user=qCSChcAAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6035120\r\nhttps://www.scopus.com/authid/detail.uri?authorId=36835821300', '05-1811-7301_dosen-apriani.png'),
('05-2511-7401', 'Dr. Agus Ristono, S.T., M.T.', 'S1 - Sekolah Tinggi Teknologi Telematika Telkom\r\nS2 - Institut Teknologi Bandung\r\nS3 - Universitas Brawijaya', 'agus.ristono@upnyk.ac.id', 'Lektor Kepala', 'Bela Negara dan Widya Mwat Yasa\r\nFalsafah dan Paradigma Keilmuan Teknik Industri\r\nManajemen Rantai Pasok Berkelanjutan', 'METODE KOMPREHENSIF DALAM PENENTUAN STRATEGI MITIGASI RESIKO PROSES PEODUKSI DI PT. ADI SATRIA ABADI (2026)\r\nDAMPAK FINANCIAL TECHNOLOGY, MODAL SOSIAL, DAN CAPABILITAS DINAMIS TERHADAP KINERJA PELAKU UKM PARIWISATA DI DIY: PENDEKATAN MIXED-METHOD (2026)\r\nFINTECH ADOPTION AND MSME FINANCIAL PERFORMANCE TOWARD SUSTAINABLE BUSINESS: THE MODERATING ROLE OF DIGITAL FINANCIAL LITERACY (2026)\r\nDAMPAK MODAL SOSIAL OFFLINE DAN ONLINE TERHADAP KINERJA PELAKU UKM PARIWISATA DI DIY: PENDEKATAN MIXED-METHOD\r\nPENINGKATAN PUBLIKASI MELALUI IMPLEMENTASI ONLINE JOURNAL SYSTEM (OJS) PADA PRODI MAGISTER TEKNIK INDUSTRI (2024)', 'PENGUATAN KEUANGAN RUMAH TANGGA BERKELANJUTAN MELALUI LITERASI KEUANGAN DAN KANDANG KOMUNAL PADA MASYARAKAT NON-PRODUKTIF DI KEPARAKAN LOR (2026)\r\nPEMBERDAYAAN PUSAT KEGIATAN BELAJAR MASYARAKAT MELALUI LITERASI KEUANGAN DAN MANAJEMEN BISNIS UNTUK PENGEMBANGAN BISNIS PRODUK BERBASIS BATIK (2024)\r\nIbM Kelompok Usaha Kerajinan Gypsum (2013)', 'https://scholar.google.co.id/citations?user=AXy5UysAAAAJ&hl=id&oi=ao\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6022720\r\nhttps://www.scopus.com/authid/detail.uri?authorId=57205338485', '05-2511-7401_dosen-agus.png'),
('1255-7616-6213-', 'Andrey Ferriyan, S.T., M.Cs., Ph.D.', 'S1 - Univeristas Islam Indonesia\r\nS2 - Universitas Gadjah Mada\r\nS3 - Keio University', 'andrey.f@upnyk.ac.id', 'Lektor', '', 'ANALISIS KESESUAIAN LAHAN MENGGUNAKAN METODE SPATIAL DECISION TREE UNTUK PEMETAAN REKOMENDASI BUDIDAYA KOMODITAS KAKAO (2025)\r\nPerancangan Model Deep Learning dengan Fusi Cross-Attention pada Citra Multimodalitas untuk Face Anti-Spoofing (2025)\r\nPEMANFAATAN GENERATIVE AI UNTUK PEMBUATAN EFEK 2D PADA GAME PERTANIAN (2025)', '', 'https://scholar.google.co.id/citations?hl=id&user=oFUHuyMAAAAJ\r\nhttps://sinta.kemdiktisaintek.go.id/authors/profile/6906001\r\nhttps://www.scopus.com/pages/authors/57201944755', 'profile-pictur.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `dosen_wali`
--

CREATE TABLE `dosen_wali` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `nip` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosen_wali`
--

INSERT INTO `dosen_wali` (`id`, `nama`, `nip`) VALUES
(1, 'Ir. Andreas Mahendro Kuncoro, S.T., M.Sc., M.Sc., Ph.D.', '198111172022031001'),
(2, 'Ir. Intan Berlianty, S.T., M.T.', '197610192005012001'),
(3, 'Ir. R. Achmad Chairdino Leuveano, S.T., M.SC., Ph.D.', '198902122022031009'),
(4, 'Ir. Gunawan Madyono Putro, S.T., M.T.', '196909141991031004'),
(5, 'Prof. Ir. Nur Indrianti, M.T., D.Eng., IPU, ASEAN Eng.', '196705082021212001'),
(6, 'Dr. Agus Ristono, S.T., M.T.', '197411252021211003'),
(7, 'Dr. Ir. Apriani Soepardi, S.TP., M.T.', NULL),
(8, 'Ir. Dyah Rachmawati Lucitasari, M.T.', '196512191991032001'),
(9, 'Dr. Hasan Mastrisiswadi, S.T., M.Sc.', NULL),
(10, 'Dr. Heru Cahya Rustamaji, S.Si., M.T.', NULL),
(11, 'Dr. Ir. Sadi, S.T., M.T.', '197103132021211002'),
(12, 'Dr. Ir. Tri Wibawa, S.T., M.T.', '197302162021211003'),
(13, 'Dr. M. Shodiq Abdul Khanan, S.T., M.T.', NULL),
(14, 'Ir. Eko Nursubiyantoro, S.T., M.T.', '196809211991031001'),
(15, 'Ir. Irwan Soejanto, M.T.', NULL),
(16, 'Ir. Laila Nafisah, S.T., M.T.', '197105202021212002'),
(17, 'Ir. Puryani, S.T., M.T.', '197202082021212005'),
(18, 'Ahmad Muhsin, S.T., M.Eng.', NULL),
(19, 'Astrid Wahyu Adventri Wibowo, S.T., M.Sc.', NULL),
(20, 'Berty Dwi Rahmawati, S.T., M.Sc.', NULL),
(21, 'Dhimas Arief Dharmawan, S.T., Ph.D.', NULL),
(22, 'Ismianti, S.T., M.Sc.', NULL),
(23, 'Moch. Chaeron, S.T., M.T.', '197007242021211003'),
(24, 'Sutrisno, S.Si., M.T.', '197804202021211008'),
(25, 'Trismi Ristyowati, S.T., M.T.', NULL),
(26, 'Wahyu Wibowo Eko Y., S.Pd., M.M., M.Or.', NULL),
(27, 'Yuli Dwi Astanti, S.T., M.T.', NULL),
(28, 'Eric Ohara, S.T., MSIE., M.Sc.', NULL),
(29, 'Intan Istiqomah, S.T., M.Sc.', NULL),
(30, 'Nuzila Putri Al-Bana, S.T., M.T.', NULL),
(31, 'Puji Handayani Kasih, S.T., M.T.', '199310072020122015');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_lab`
--

CREATE TABLE `fasilitas_lab` (
  `id` int(11) NOT NULL,
  `nama_lab` varchar(255) NOT NULL,
  `kepala_lab` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `instrumen` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT 'lab_1785234530.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fasilitas_lab`
--

INSERT INTO `fasilitas_lab` (`id`, `nama_lab`, `kepala_lab`, `deskripsi`, `instrumen`, `gambar`) VALUES
(1, 'Laboratorium Ergonomi dan Perancangan Sistem Kerja', 'Berty Dwi Rahmawati, S.T., M.T.', 'Laboratorium ini difungsikan untuk praktikum dan penelitian ergonomi, biomekanika kerja, fisiologi kerja, serta perancangan stasiun kerja yang aman dan efisien.', 'Nordic Body Map tools, Sound Level Meter, Lux Meter, Heart Rate Monitor Polar, Anthropometer kit.', 'lab_1785234530.png'),
(2, 'Laboratorium Sistem Manufaktur dan Otomasi', 'Chairdino A. Bachrun, S.T., M.Eng.', 'Menyediakan sarana eksperimen permesinan CNC, perakitan produk, sistem otomatisasi berbasis PLC, pneumatik, serta sistem konveyor pintar.', 'Mesin CNC Milling, CNC Lathe, Modular Production System (MPS), PLC Siemens S7-1200.', 'lab_1785235904.png'),
(3, 'Laboratorium Komputasi dan Optimasi Industri', 'Dr. Eko Nursubiyantoro, S.T., M.T.', 'Fasilitas komputasi berkecepatan tinggi untuk pemodelan simulasi sistem antrean, optimasi rantai pasokan, peramalan produksi, dan analisis data analitik.', 'Workstation PC High-End, Software Arena Simulation, LINGO Optimization, Minitab, SPSS, AutoCAD.', 'lab_1785236044.png');

-- --------------------------------------------------------

--
-- Table structure for table `fasilitas_umum`
--

CREATE TABLE `fasilitas_umum` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `konten` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fasilitas_umum`
--

INSERT INTO `fasilitas_umum` (`id`, `kategori`, `konten`) VALUES
(1, 'Perpustakaan', '<h3>Ruang Baca & Perpustakaan Teknik Industri</h3>\n<p>Ruang Baca Jurusan Teknik Industri menyediakan ribuan koleksi literatur keteknikan, prosiding seminar, jurnal nasional terakreditasi SINTA, jurnal internasional bereputasi, serta dokumen laporan Tugas Akhir dan Kerja Praktik mahasiswa.</p>\n<ul>\n    <li>Koleksi buku teks fisik dan e-book terkini bidang Industrial Engineering & Operations Research.</li>\n    <li>Akses gratis ke repositori digital IEEE Xplore, ScienceDirect, dan SpringerLink.</li>\n    <li>Ruang diskusi hening yang dilengkapi pendingin ruangan dan Wi-Fi kampus berkecepatan tinggi.</li>\n</ul>'),
(2, 'Ruang Kelas', '<h3>Fasilitas Ruang Perkuliahan Modern</h3>\n<p>Seluruh ruang perkuliahan di lingkungan Program Studi Sarjana Teknik Industri UPN Veteran Yogyakarta didesain untuk kenyamanan proses transfer pengetahuan dan interaksi aktif mahasiswa.</p>\n<ul>\n    <li>Ruangan ber-AC dengan pencahayaan dan akustik sesuai standar kenyamanan belajar mengajar.</li>\n    <li>Dilengkapi smart projector / LED display dan sound system multimedia di setiap ruang.</li>\n    <li>Koneksi internet nirkabel (Wi-Fi UPN Veteran) terintegrasi sistem SSO (Single Sign-On).</li>\n</ul>');

-- --------------------------------------------------------

--
-- Table structure for table `halaman_utama`
--

CREATE TABLE `halaman_utama` (
  `id` int(11) NOT NULL,
  `banner_images` text DEFAULT NULL,
  `teks_selamat_datang` varchar(255) DEFAULT 'SELAMAT DATANG',
  `teks_program_studi` text DEFAULT NULL,
  `gelar_lulusan` varchar(100) DEFAULT 'Sarjana Teknik (S.T.)',
  `akreditasi` varchar(100) DEFAULT 'Unggul',
  `ketua_program` varchar(255) DEFAULT 'Dr. Ir. Intan Berlianty, M.T.',
  `masa_studi` varchar(100) DEFAULT '4 Tahun (8 Semester)',
  `pengertian_ti` text DEFAULT NULL,
  `video_profil` varchar(255) DEFAULT 'Profil Teknik Industri.mp4'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `halaman_utama`
--

INSERT INTO `halaman_utama` (`id`, `banner_images`, `teks_selamat_datang`, `teks_program_studi`, `gelar_lulusan`, `akreditasi`, `ketua_program`, `masa_studi`, `pengertian_ti`, `video_profil`) VALUES
(1, 'banner-1.png,banner-2.png', 'SELAMAT DATANG DI PROGRAM STUDI SARJANA TEKNIK INDUSTRI', 'Fakultas Teknik Industri - UPN Veteran Yogyakarta', 'Sarjana Teknik (S.T.)', 'Unggul (LAM Teknik)', 'Dr. Ir. Intan Berlianty, M.T.', '4 Tahun (8 Semester)', 'Teknik Industri adalah disiplin ilmu teknik yang berkaitan dengan perancangan, perbaikan, dan instalasi sistem terintegrasi yang terdiri atas manusia, material, informasi, peralatan, dan energi.', 'Profil Teknik Industri.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `halaman_utama_mti`
--

CREATE TABLE `halaman_utama_mti` (
  `id` int(11) NOT NULL,
  `banner_images` text DEFAULT NULL,
  `teks_selamat_datang` varchar(255) DEFAULT NULL,
  `teks_program_studi` text DEFAULT NULL,
  `gelar_lulusan` varchar(100) DEFAULT NULL,
  `akreditasi` varchar(100) DEFAULT NULL,
  `ketua_program` varchar(150) DEFAULT NULL,
  `masa_studi` varchar(50) DEFAULT NULL,
  `pengertian_ti` text DEFAULT NULL,
  `video_profil` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `halaman_utama_mti`
--

INSERT INTO `halaman_utama_mti` (`id`, `banner_images`, `teks_selamat_datang`, `teks_program_studi`, `gelar_lulusan`, `akreditasi`, `ketua_program`, `masa_studi`, `pengertian_ti`, `video_profil`, `updated_at`) VALUES
(1, 'banner_1788598118_0.png,banner_1788598118_1.png', NULL, 'Selamat datang di laman resmi Program Studi Magister Teknik Industri UPN \"Veteran\" Yogyakarta. Kami berkomitmen menyelenggarakan pendidikan tinggi yang inovatif, unggul, dan berdaya saing global dengan nilai Bela Negara.', 'M.T. (Magister Teknik)', 'Terakreditasi Baik BAN-PT', 'Ir. R. Achmad Chairdino Leuveano, S.T., M.SC., Ph.D.', '4 Semester', '<p><strong>Teknik Industri (<em>Industrial Engineering</em>)</strong> berkaitan dengan desain, peningkatan, dan instalasi sistem terintegrasi yang terdiri dari manusia, material, informasi, peralatan, dan energi. Teknik ini memanfaatkan pengetahuan dan keterampilan khusus dalam ilmu matematika, fisika, dan sosial bersama dengan prinsip dan metode analisis dan desain teknik, untuk menentukan, memprediksi, dan mengevaluasi hasil yang akan diperoleh dari sistem tersebut.</p>', 'video_1787041512.mp4', '2026-09-05 08:48:38');

-- --------------------------------------------------------

--
-- Table structure for table `kuota_dosen_kp`
--

CREATE TABLE `kuota_dosen_kp` (
  `dosen_wali_id` int(11) NOT NULL,
  `kuota` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kuota_dosen_kp`
--

INSERT INTO `kuota_dosen_kp` (`dosen_wali_id`, `kuota`, `updated_at`) VALUES
(8, 6, '2026-11-21 12:22:48'),
(18, 3, '2026-11-21 12:13:20'),
(19, 5, '2026-11-24 02:51:24'),
(20, 4, '2026-11-21 12:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `kurikulum`
--

CREATE TABLE `kurikulum` (
  `id` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `kode_mk` varchar(50) NOT NULL,
  `nama_mk` varchar(255) NOT NULL,
  `sks` int(11) NOT NULL,
  `prasyarat` varchar(255) DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kurikulum`
--

INSERT INTO `kurikulum` (`id`, `semester`, `kode_mk`, `nama_mk`, `sks`, `prasyarat`) VALUES
(1, 1, 'TI1101', 'Kalkulus I', 3, '-'),
(2, 1, 'TI1102', 'Fisika Dasar I & Praktikum', 3, '-'),
(3, 1, 'TI1103', 'Kimia Dasar', 2, '-'),
(4, 1, 'TI1104', 'Pengantar Teknik Industri', 2, '-'),
(5, 1, 'TI1105', 'Menggambar Teknik & CAD', 3, '-'),
(6, 1, 'UN1101', 'Pendidikan Bela Negara', 2, '-'),
(7, 2, 'TI1201', 'Kalkulus II', 3, 'Kalkulus I'),
(8, 2, 'TI1202', 'Fisika Dasar II', 3, 'Fisika Dasar I'),
(9, 2, 'TI1203', 'Matriks & Ruang Vektor', 3, '-'),
(10, 2, 'TI1204', 'Material Teknik', 2, 'Kimia Dasar'),
(11, 2, 'TI1205', 'Statistika Industri I', 3, '-'),
(12, 3, 'TI2101', 'Riset Operasi I', 3, 'Matriks & Ruang Vektor'),
(13, 3, 'TI2102', 'Ergonomi Industri & Perancangan Sistem Kerja', 3, '-'),
(14, 3, 'TI2103', 'Statistika Industri II', 3, 'Statistika Industri I'),
(15, 3, 'TI2104', 'Ekonomi Teknik', 3, '-'),
(16, 4, 'TI2201', 'Perencanaan & Pengendalian Produksi', 3, 'Statistika Industri II'),
(17, 4, 'TI2202', 'Riset Operasi II', 3, 'Riset Operasi I'),
(18, 4, 'TI2203', 'Pengendalian Kualitas', 3, 'Statistika Industri II'),
(19, 4, 'TI2204', 'Simulasi Sistem Industri', 3, 'Riset Operasi I');

-- --------------------------------------------------------

--
-- Table structure for table `kurikulum_mti`
--

CREATE TABLE `kurikulum_mti` (
  `id` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `kode_mk` varchar(20) NOT NULL,
  `nama_mk` varchar(150) NOT NULL,
  `sks` int(11) NOT NULL,
  `kelompok_bidang_kajian` varchar(100) DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kurikulum_mti`
--

INSERT INTO `kurikulum_mti` (`id`, `semester`, `kode_mk`, `nama_mk`, `sks`, `kelompok_bidang_kajian`) VALUES
(1, 0, '222260011', 'Pengantar Statistika', 1, 'khusus non-lulusan Teknik Industri'),
(2, 0, '222260021', 'Pengenalan Optimasi', 1, 'khusus non-lulusan Teknik Industri'),
(3, 0, '222260031', 'Bela Negara dan Widya Mwat Yasa', 1, 'khusus non-lulusan Teknik Industri'),
(4, 1, '222260043', 'Falsafah dan Paradigma Keilmuan Teknik Industri (Philosophy and Paradigms of Industrial Engineering)', 3, 'IE Science & IE Design'),
(5, 1, '222260053', 'Manajemen Operasi dan Produksi Lanjut (Advanced Operations and Production Management)', 3, 'IE Science & IE Design'),
(6, 1, '222260063', 'Analitika Data dan Statistik Lanjut (Advanced Data Analytics and Statistical)', 3, 'IE Tools'),
(7, 1, '222260073', 'Metodologi Penelitian dan Perancangan Riset (Research Methodology and Research Design)', 3, 'Rangkaian TA'),
(8, 2, '222260083', 'Riset Operasional Lanjut (Advanced  Operations Research)', 3, 'IE Science & IE Design'),
(10, 2, '222260093', 'Pemodelan dan Simulasi Sistem Lanjut (Advanced System Modeling and Simulation)', 3, 'IE Tools'),
(11, 2, '222260103', 'Komputasi dan Kecerdasan Buatan untuk Industri (Computational Intelligence and AI for Industry)', 3, 'IE Tools'),
(12, 2, '222260113', 'Rekayasa dan Manajemen Sistem Industri Berkelanjutan (Sustainable Industrial Systems Engineering and Management)', 3, 'IE Science & IE Design'),
(13, 2, '222260122', 'Tesis 1 (Seminar Proposal)', 3, 'TA'),
(14, 3, '222260132', 'Etika dan Teknik Penulisan Karya Ilmiah (Research Ethics and Scientific Writing)', 2, 'Rangkaian TA'),
(15, 3, '222260XX3', 'Mata Kuliah Pilihan / Peminatan I', 3, 'IE Science & IE Design'),
(16, 3, '222260XX3', 'Mata Kuliah Pilihan / Peminatan II', 3, 'IE Science & IE Design'),
(17, 4, '222260142', 'Publikasi Ilmiah (Scientific Publication)', 2, 'Rangkaian TA'),
(18, 4, '222260157', 'Tesis 2 (Seminar Hasil)', 7, 'TA'),
(19, 5, '222260163', 'Manajemen Rantai Pasok Berkelanjutan (Sustainable Supply Chain  Management)', 3, 'Rekayasa Sistem Industri Berkelanjutan (Sustainable Industrial System)'),
(20, 5, '222260173', 'Rekayasa Sistem dan Optimasi Rantai Pasok (Supply Chain Systems Engineering and Optimization)', 3, 'Rekayasa Sistem Industri Berkelanjutan (Sustainable Industrial System)'),
(22, 5, '222260183', 'Sistem Pengadaan Hijau dan Berkelanjutan (Green Procurement System)', 3, 'Rekayasa Sistem Industri Berkelanjutan (Sustainable Industrial System)'),
(24, 5, '222260193', 'Rekayasa Sistem Manufaktur Berkelanjutan (Sustainable Manufacturing System)', 3, 'Rekayasa Sistem Industri Berkelanjutan (Sustainable Industrial System)'),
(25, 5, '222260203', 'Manajemen Sistem Energi Industri (Industrial Energy Management System)', 3, 'Rekayasa Sistem Industri Berkelanjutan (Sustainable Industrial System)'),
(26, 5, '222260213', 'Teknologi Manufaktur Lanjut (Advanced Manufacturing Technology)', 3, 'Rekayasa Sistem Industri Berkelanjutan (Sustainable Industrial System)'),
(27, 5, '222260223', 'Pengendalian Kualitas Berkelanjutan (Sustainable Quality Control)', 3, 'Rekayasa Kualitas dan Jasa (Quality and Service Engineering)'),
(28, 5, '222260233', 'Manajemen Kualitas Lean (Lean Quality Management)', 3, 'Rekayasa Kualitas dan Jasa (Quality and Service Engineering)'),
(29, 5, '222260243', 'Rekayasa dan Manajemen Jasa Berkelanjutan (Sustainable Services Engineering and Management)', 3, 'Rekayasa Kualitas dan Jasa (Quality and Service Engineering)'),
(31, 5, '222260253', 'Perancangan Produk Berkelanjutan (Sustainable Product Design)', 3, 'Ergonomi, Perancangan, dan Keselamatan (Ergonomic, Design, and Safety)'),
(32, 5, '222260263', 'Analisis dan Perancangan Ergonomi Lanjut (Advanced Ergonomics Analysis and Design)', 3, 'Ergonomi, Perancangan, dan Keselamatan (Ergonomic, Design, and Safety)'),
(33, 5, '222260273', 'Sistem Manajemen Keselamatan dan Kesehatan Kerja (Occupational Health and Safety Management System)', 3, 'Ergonomi, Perancangan, dan Keselamatan (Ergonomic, Design, and Safety)');

-- --------------------------------------------------------

--
-- Table structure for table `logo_akreditasi`
--

CREATE TABLE `logo_akreditasi` (
  `id` int(11) NOT NULL,
  `nama_instansi` varchar(255) NOT NULL,
  `file_logo` varchar(255) NOT NULL,
  `isi_dokumen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logo_akreditasi`
--

INSERT INTO `logo_akreditasi` (`id`, `nama_instansi`, `file_logo`, `isi_dokumen`) VALUES
(1, 'Akreditasi LAM Teknik Unggul', 'logo-1.png', 'berkas_1785223709.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `logo_akreditasi_mti`
--

CREATE TABLE `logo_akreditasi_mti` (
  `id` int(11) NOT NULL,
  `nama_instansi` varchar(100) NOT NULL,
  `file_logo` varchar(255) NOT NULL,
  `isi_dokumen` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logo_akreditasi_mti`
--

INSERT INTO `logo_akreditasi_mti` (`id`, `nama_instansi`, `file_logo`, `isi_dokumen`) VALUES
(1, 'BAN-PT', 'logo_1788422911.png', 'dokumen_akreditasi_1788422911.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `panduan_kategori`
--

CREATE TABLE `panduan_kategori` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `flowchart` varchar(255) DEFAULT 'struktur_1784614270.png',
  `link_buku` varchar(255) DEFAULT 'berkas_1785223709.pdf'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panduan_kategori`
--

INSERT INTO `panduan_kategori` (`id`, `kategori`, `deskripsi`, `flowchart`, `link_buku`) VALUES
(1, 'Kerja Praktik', 'Panduan pelaksanaan Kerja Praktik (KP) bagi mahasiswa Teknik Industri UPN Veteran Yogyakarta yang telah menempuh minimal 90 SKS.', 'struktur_1784614270.png', 'berkas_1785223709.pdf'),
(2, 'Tugas Akhir', 'Ketentuan, prosedur pembimbingan, dan tata cara pelaksanaan seminar proposal, seminar hasil, serta sidang pendadaran Tugas Akhir / Skripsi.', 'struktur_1784614270.png', 'berkas_1785223709.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `panduan_lampiran`
--

CREATE TABLE `panduan_lampiran` (
  `id` int(11) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `jenis` varchar(50) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `url_link` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panduan_lampiran`
--

INSERT INTO `panduan_lampiran` (`id`, `kategori`, `jenis`, `judul`, `url_link`) VALUES
(2, 'Kerja Praktik', 'Unduh Berkas', 'Logbook Aktivitas Harian KP', 'berkas_1785223914.docx'),
(3, 'Kerja Praktik', 'Unduh Berkas', 'Buku Pedoman Penyusunan Laporan Kerja Praktik', 'berkas_1785223709.pdf'),
(4, 'Tugas Akhir', 'Unduh Berkas', 'Formulir Pengajuan Judul dan Dosen Pembimbing TA', 'berkas_1785223867.docx'),
(5, 'Tugas Akhir', 'Unduh Berkas', 'Pedoman Format Penulisan Skripsi Tugas Akhir', 'berkas_1785223737.pdf'),
(7, 'Kerja Praktik', 'Tautan Penting', 'Pendaftaran Seminar Kerja Praktik', 'form-seminar-kp.php'),
(8, 'Tugas Akhir', 'Tautan Penting', 'Pengajuan Dosen Pembimbing Tugas Akhir', 'form-pembimbing-ta.php'),
(9, 'Kerja Praktik', 'Tautan Penting', 'Surat Pernyataan Kerja Praktik', 'form-pernyataan-kp.php'),
(12, 'Tugas Akhir', 'Tautan Penting', 'Pendaftaran Seminar Tugas Akhir 1', 'form-seminar-ta1.php'),
(13, 'Tugas Akhir', 'Tautan Penting', 'Pendaftaran Seminar Tugas Akhir 2', 'form-seminar-ta2.php'),
(14, 'Tugas Akhir', 'Tautan Penting', 'Pendaftaran Yudisium', 'form-yudisium.php'),
(15, 'Kerja Praktik', 'Tautan Penting', 'Surat Permohonan Izin Kerja Praktik', 'form-izin-kp.php');

-- --------------------------------------------------------

--
-- Table structure for table `panduan_mti`
--

CREATE TABLE `panduan_mti` (
  `id` int(11) NOT NULL,
  `deskripsi` longtext NOT NULL,
  `link_buku` varchar(255) DEFAULT NULL,
  `flowchart` varchar(255) DEFAULT NULL,
  `jenis` enum('Tautan Penting','Unduh Berkas') NOT NULL,
  `judul` varchar(200) NOT NULL,
  `url_link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `panduan_mti`
--

INSERT INTO `panduan_mti` (`id`, `deskripsi`, `link_buku`, `flowchart`, `jenis`, `judul`, `url_link`) VALUES
(1, 'Tesis adalah karya ilmiah akhir yang wajib disusun mahasiswa untuk mendapatkan gelar Magister Teknik (M.T.). Penelitian tesis biasanya mengangkat studi kasus nyata di dunia industri atau perkantoran dengan menerapkan keilmuan teknik industri.', '', 'flowchart_mti_1788605456.png', 'Tautan Penting', '-', '-'),
(2, '', NULL, NULL, 'Unduh Berkas', 'Formulir Pendaftaran Tesis', 'berkas_1787563249.pdf'),
(3, '', NULL, NULL, 'Unduh Berkas', 'Formulir Pendaftaran Seminar Proposal', 'berkas_1787563275.pdf'),
(4, '', NULL, NULL, 'Unduh Berkas', 'Formulir Pendaftaran Seminar Pendadaran', 'berkas_1787563301.pdf'),
(5, '', NULL, NULL, 'Unduh Berkas', 'Formulir Pendaftaran Yudisium', 'berkas_1787563322.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_seminar_kp`
--

CREATE TABLE `pendaftaran_seminar_kp` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `dosen_pembimbing` varchar(100) NOT NULL,
  `judul_kp` text NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `tgl_mulai_bimbingan` date DEFAULT NULL,
  `tgl_acc_seminar` date DEFAULT NULL,
  `nama_perusahaan` varchar(150) DEFAULT NULL,
  `alamat_perusahaan` text DEFAULT NULL,
  `nilai_dari_perusahaan` varchar(100) DEFAULT NULL,
  `scan_krp` varchar(255) DEFAULT NULL,
  `scan_transkrip` varchar(255) DEFAULT NULL,
  `scan_ktm` varchar(255) DEFAULT NULL,
  `scan_surat_penerimaan_kp` varchar(255) DEFAULT NULL,
  `scan_nilai_perusahaan` varchar(255) DEFAULT NULL,
  `scan_surat_penunjukan_dospem` varchar(255) DEFAULT NULL,
  `scan_bukti_acc_seminar` varchar(255) DEFAULT NULL,
  `form_mengikuti_seminar_kp` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran_seminar_kp`
--

INSERT INTO `pendaftaran_seminar_kp` (`id`, `nim`, `nama_mahasiswa`, `email`, `no_hp`, `dosen_pembimbing`, `judul_kp`, `status`, `created_at`, `tgl_mulai_bimbingan`, `tgl_acc_seminar`, `nama_perusahaan`, `alamat_perusahaan`, `nilai_dari_perusahaan`, `scan_krp`, `scan_transkrip`, `scan_ktm`, `scan_surat_penerimaan_kp`, `scan_nilai_perusahaan`, `scan_surat_penunjukan_dospem`, `scan_bukti_acc_seminar`, `form_mengikuti_seminar_kp`) VALUES
(3, '1222030161', 'wulan', 'wulankhuriputri@gmail.com', '085727077003', 'Dr. Ir. Apriani Soepardi, S.TP., M.T.', 'persediaan bahan baku', 'Pending', '2026-11-01 12:05:04', '2026-11-01', '2026-12-05', 'PT Ciomas', 'PENDOWO RT 002/ RW 006, BODEH, PEMALANG', '95', 'KRP_SemKP_1222030161_1793534704_523.pdf', 'Transkrip_SemKP_1222030161_1793534704_971.pdf', 'KTM_SemKP_1222030161_1793534704_133.pdf', 'SuratPenerimaan_SemKP_1222030161_1793534704_313.pdf', 'NilaiPerusahaan_SemKP_1222030161_1793534704_103.pdf', 'SuratDospem_SemKP_1222030161_1793534704_444.pdf', 'ACC_SemKP_1222030161_1793534704_319.pdf', 'FormIkut_SemKP_1222030161_1793534704_785.pdf'),
(4, '1222030161', 'wulan', 'wulankhuriputri@gmail.com', '097325518', 'Ir. Dyah Rachmawati Lucitasari, M.T.', 'Logistik manufakturing', 'Pending', '2026-11-01 12:11:39', '2026-11-01', '2026-12-12', 'PT Ciomas', 'PENDOWO RT 002/ RW 006, BODEH, PEMALANG', '90', 'KRP_SemKP_1222030161_1793535099_590.pdf', 'Transkrip_SemKP_1222030161_1793535099_776.pdf', 'KTM_SemKP_1222030161_1793535099_860.pdf', 'SuratPenerimaan_SemKP_1222030161_1793535099_345.pdf', 'NilaiPerusahaan_SemKP_1222030161_1793535099_123.pdf', 'SuratDospem_SemKP_1222030161_1793535099_985.pdf', 'ACC_SemKP_1222030161_1793535099_599.pdf', 'FormIkut_SemKP_1222030161_1793535099_605.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_seminar_ta1`
--

CREATE TABLE `pendaftaran_seminar_ta1` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `dosen_pembimbing` varchar(100) NOT NULL,
  `judul_ta` text NOT NULL,
  `berkas_proposal` varchar(255) NOT NULL,
  `berkas_transkrip` varchar(255) NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_seminar_ta2`
--

CREATE TABLE `pendaftaran_seminar_ta2` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `dosen_pembimbing_1` varchar(100) NOT NULL,
  `dosen_pembimbing_2` varchar(100) DEFAULT NULL,
  `judul_ta` text NOT NULL,
  `berkas_skripsi_full` varchar(255) NOT NULL,
  `berkas_bebas_lab` varchar(255) NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_tesis_form`
--

CREATE TABLE `pendaftaran_tesis_form` (
  `id` int(11) NOT NULL,
  `nama_mahasiswa` varchar(255) NOT NULL,
  `nim` varchar(100) NOT NULL,
  `jenis_pendaftaran` enum('Tesis','Tesis 1 (Seminar Proposal)','Tesis 2 (Seminar Hasil)') NOT NULL DEFAULT 'Tesis',
  `memenuhi_sks` enum('Ya','Tidak') NOT NULL,
  `memenuhi_ipk` enum('Ya','Tidak') NOT NULL,
  `memenuhi_nilai_d` enum('Ya','Tidak') NOT NULL,
  `tidak_ada_nilai_e` enum('Ya','Tidak') NOT NULL,
  `mengambil_sempro` enum('Ya','Tidak') NOT NULL,
  `bidang_kajian` varchar(100) NOT NULL,
  `bidang_kajian_lain` varchar(255) NOT NULL DEFAULT '',
  `pembimbing_1` varchar(255) NOT NULL,
  `pembimbing_2` varchar(255) NOT NULL,
  `berkas_transkrip` varchar(255) NOT NULL,
  `berkas_krp_sempro` varchar(255) NOT NULL,
  `berkas_draft_proposal` varchar(255) NOT NULL,
  `berkas_persetujuan_lokasi` varchar(255) NOT NULL,
  `status` enum('Pending','Terverifikasi','Ditolak') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftaran_tesis_form`
--

INSERT INTO `pendaftaran_tesis_form` (`id`, `nama_mahasiswa`, `nim`, `jenis_pendaftaran`, `memenuhi_sks`, `memenuhi_ipk`, `memenuhi_nilai_d`, `tidak_ada_nilai_e`, `mengambil_sempro`, `bidang_kajian`, `bidang_kajian_lain`, `pembimbing_1`, `pembimbing_2`, `berkas_transkrip`, `berkas_krp_sempro`, `berkas_draft_proposal`, `berkas_persetujuan_lokasi`, `status`, `created_at`) VALUES
(1, 'Isma Zahrotunnisa', '122230', 'Tesis', 'Ya', 'Ya', 'Ya', 'Ya', 'Ya', 'Ergonomi Industri', 'w', 'www', 'www', 'assets/berkas/tesis/berkas_transkrip_54ebd2d596ddae7ce1e0830cc5363b50.pdf', 'assets/berkas/tesis/berkas_krp_sempro_2527e68e13f3207e6bf358c7dd359dd4.pdf', 'assets/berkas/tesis/berkas_draft_proposal_06b5e504c3673ef7e54d61a1674a1434.pdf', 'assets/berkas/tesis/berkas_persetujuan_lokasi_d9d44124396b93466867725d0b46a7b3.pdf', 'Pending', '2026-11-24 14:48:36');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_yudisium`
--

CREATE TABLE `pendaftaran_yudisium` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `ipk` decimal(3,2) NOT NULL,
  `tgl_lulus_sidang` date NOT NULL,
  `berkas_bebas_pustaka` varchar(255) NOT NULL,
  `berkas_ijazah_terakhir` varchar(255) NOT NULL,
  `status` enum('Pending','Terverifikasi','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran_yudisium_form`
--

CREATE TABLE `pendaftaran_yudisium_form` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `nomor_urut_ta` text NOT NULL,
  `nama_mahasiswa` text NOT NULL,
  `nim` text NOT NULL,
  `nik` text NOT NULL,
  `tempat_tanggal_lahir` text NOT NULL,
  `jenis_kelamin` varchar(30) NOT NULL,
  `no_hp` text NOT NULL,
  `judul_ta` text NOT NULL,
  `judul_ta_inggris` text DEFAULT NULL,
  `tanggal_masuk` text DEFAULT NULL,
  `tanggal_sidang` date DEFAULT NULL,
  `ipk` decimal(3,2) DEFAULT NULL,
  `jumlah_sks` int(11) DEFAULT NULL,
  `skor_toefl` int(11) DEFAULT NULL,
  `dosen_pa` text DEFAULT NULL,
  `jumlah_pembimbing_ta` int(11) DEFAULT NULL,
  `dosen_pembimbing` text DEFAULT NULL,
  `ketua_sidang` text DEFAULT NULL,
  `dosen_penguji_1` text NOT NULL,
  `dosen_penguji_2` text NOT NULL,
  `sekolah_asal` text DEFAULT NULL,
  `nama_ortu` text NOT NULL,
  `alamat_ortu` text NOT NULL,
  `pekerjaan_ortu` text NOT NULL,
  `alamat_yogyakarta` text NOT NULL,
  `persetujuan` tinyint(1) NOT NULL DEFAULT 0,
  `berkas_pendaftaran` varchar(255) NOT NULL,
  `berkas_penyelesaian_laporan` varchar(255) NOT NULL,
  `berkas_pengesahan` varchar(255) NOT NULL,
  `berkas_bebas_lab` varchar(255) NOT NULL,
  `berkas_transkrip` varchar(255) NOT NULL,
  `berkas_foto` varchar(255) NOT NULL,
  `berkas_ijazah_slta` varchar(255) NOT NULL,
  `berkas_akta` varchar(255) NOT NULL,
  `berkas_bebas_pustaka_pusat` varchar(255) NOT NULL,
  `berkas_bebas_pustaka_jurusan` varchar(255) NOT NULL,
  `berkas_toefl` varchar(255) NOT NULL,
  `berkas_ktp` varchar(255) NOT NULL,
  `berkas_penunjukan_pembimbing` varchar(255) NOT NULL,
  `status` enum('Pending','Terverifikasi','Ditolak') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_pembimbing_kp`
--

CREATE TABLE `pengajuan_pembimbing_kp` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `nama_perusahaan` varchar(150) NOT NULL,
  `pilihan_pembimbing_1` varchar(100) NOT NULL,
  `pilihan_pembimbing_2` varchar(100) DEFAULT NULL,
  `berkas_proposal` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `no_surat` varchar(255) DEFAULT NULL,
  `gambaran_singkat_alur_produksi` text DEFAULT NULL,
  `produk_yang_diproduksi` varchar(255) DEFAULT NULL,
  `nim_mahasiswa_2` varchar(20) DEFAULT NULL,
  `nama_mahasiswa_2` varchar(100) DEFAULT NULL,
  `nim_mahasiswa_3` varchar(20) DEFAULT NULL,
  `nama_mahasiswa_3` varchar(100) DEFAULT NULL,
  `nim_mahasiswa_4` varchar(20) DEFAULT NULL,
  `nama_mahasiswa_4` varchar(100) DEFAULT NULL,
  `alamat_perusahaan` text DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_pembimbing_kp`
--

INSERT INTO `pengajuan_pembimbing_kp` (`id`, `nim`, `nama_mahasiswa`, `no_hp`, `nama_perusahaan`, `pilihan_pembimbing_1`, `pilihan_pembimbing_2`, `berkas_proposal`, `status`, `created_at`, `no_surat`, `gambaran_singkat_alur_produksi`, `produk_yang_diproduksi`, `nim_mahasiswa_2`, `nama_mahasiswa_2`, `nim_mahasiswa_3`, `nama_mahasiswa_3`, `nim_mahasiswa_4`, `nama_mahasiswa_4`, `alamat_perusahaan`, `tanggal_mulai`, `tanggal_selesai`) VALUES
(2, '122230161', 'wulan', '09876540', 'PT Ciomas', 'Astrid Wahyu Adventri Wibowo, S.T., M.Sc.', 'Dr. Ir. Tri Wibawa, S.T., M.T.', 'ScanSurat_122230161_6ae70b76501d3.pdf', 'Pending', '2026-11-01 09:50:46', '1237817', 'memproduksi ayam potong', 'ayam potong', '12223030', 'firda', '1230908', 'nisa', '-', '-', 'jogja', NULL, NULL),
(5, '12085343', 'wkp', '085727077003', 'Ciomas', 'Eric Ohara, S.T., MSIE., M.Sc.', 'Ir. Intan Berlianty, S.T., M.T.', 'ScanSurat_12085343_6ae71264c820b.pdf', 'Pending', '2026-11-01 10:20:20', '12398', 'memproduksi ayam potong', 'ayam ptong', '0853181', 'firda', '1234765', 'nisa', '-', '-', 'jogja', '2026-11-01', '2026-11-30'),
(7, '12085343', 'wulan', '085727077003', 'PT Ciomas', 'Eric Ohara, S.T., MSIE., M.Sc.', 'Ir. Dyah Rachmawati Lucitasari, M.T.', 'ScanSurat_12085343_6ae7264b12baf.pdf', 'Pending', '2026-11-01 11:45:15', '12378174', 'adkajewaeah', 'ayam potong', '12223030', 'firda', '1230908', 'nisa', '-', '-', 'PENDOWO RT 002/ RW 006, BODEH, PEMALANG', '2026-11-01', '2026-12-04');

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_pembimbing_ta`
--

CREATE TABLE `pengajuan_pembimbing_ta` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_mahasiswa` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `judul_ta` text DEFAULT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `ipk` decimal(3,2) DEFAULT NULL,
  `transkrip_nilai` varchar(255) DEFAULT NULL,
  `krp` varchar(255) DEFAULT NULL,
  `sertif_kkl` varchar(255) DEFAULT NULL,
  `sertifikat_kp` varchar(255) DEFAULT NULL,
  `sertif_ilmiah` text DEFAULT NULL,
  `bidang_kbk` varchar(255) DEFAULT NULL,
  `sinopsis` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengajuan_pembimbing_ta`
--

INSERT INTO `pengajuan_pembimbing_ta` (`id`, `nim`, `nama_mahasiswa`, `email`, `no_hp`, `judul_ta`, `status`, `created_at`, `ipk`, `transkrip_nilai`, `krp`, `sertif_kkl`, `sertifikat_kp`, `sertif_ilmiah`, `bidang_kbk`, `sinopsis`) VALUES
(2, '12230161', 'wulan', NULL, NULL, NULL, 'Pending', '2026-11-01 13:31:34', 3.73, 'Transkrip_12230161_1793539894.pdf', 'KRP_12230161_1793539894.pdf', 'SertifKKL_12230161_1793539894.pdf', 'SertifikatKP_12230161_1793539894.pdf', 'SertifIlmiah_1_12230161_1793539894.pdf', 'Rekayasa Sistem Produksi dan Optimasi Industri (SPOI)', 'SinopsisTA_12230161_1793539894.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `dokumen` varchar(255) DEFAULT NULL,
  `btn_teks` varchar(100) DEFAULT 'Unduh Lampiran',
  `tanggal` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `judul`, `deskripsi`, `dokumen`, `btn_teks`, `tanggal`) VALUES
(1, 'Jadwal Ujian Akhir Semester (UAS) Ganjil 2026/2027', 'Diumumkan kepada seluruh mahasiswa Program Studi Sarjana Teknik Industri jadwal pelaksanaan UAS Ganjil dapat diunduh pada lampiran berikut.', 'pengumuman1_1785559541.pdf', 'Unduh Jadwal UAS', '2026-10-15'),
(2, 'Pendaftaran Sidang Tugas Akhir Periode November 2026', 'Pendaftaran sidang skripsi dibuka sampai dengan tanggal 30 Oktober 2026 melalui sistem informasi akademik.', 'pengumuman1_1785559541.pdf', 'Unduh Berkas Syarat', '2026-10-12');

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman_mti`
--

CREATE TABLE `pengumuman_mti` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `btn_teks` varchar(50) DEFAULT NULL,
  `dokumen` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prestasi`
--

CREATE TABLE `prestasi` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `nama_mahasiswa` varchar(255) NOT NULL,
  `tingkat` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `gambar` varchar(255) DEFAULT 'prestasi_1785411781.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prestasi`
--

INSERT INTO `prestasi` (`id`, `judul`, `nama_mahasiswa`, `tingkat`, `tanggal`, `gambar`) VALUES
(1, 'Juara 1 Industrial Engineering Competition (IECOM) 2026', 'Ahmad Farhan & Tim', 'Nasional', '2026-08-15', 'prestasi_1785411781.jpg'),
(2, 'Best Innovation Award pada ASEAN Ergonomics Student Summit', 'Nadia Syahrani', 'Internasional', '2026-07-22', 'prestasi_1785413467.jpg'),
(3, 'Juara 2 National Supply Chain Case Competition', 'Bima Sakti & Tim SCM', 'Nasional', '2026-06-10', 'prestasi_1785413559.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `prestasi_mti`
--

CREATE TABLE `prestasi_mti` (
  `id` int(11) NOT NULL,
  `tingkat` varchar(50) NOT NULL,
  `tanggal` varchar(50) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `nama_mahasiswa` text NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profil_prodi`
--

CREATE TABLE `profil_prodi` (
  `id` int(11) NOT NULL,
  `sejarah` longtext DEFAULT NULL,
  `visi` longtext DEFAULT NULL,
  `misi` longtext DEFAULT NULL,
  `tujuan` longtext DEFAULT NULL,
  `gambar_struktur` varchar(255) DEFAULT 'struktur_1784614270.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_prodi`
--

INSERT INTO `profil_prodi` (`id`, `sejarah`, `visi`, `misi`, `tujuan`, `gambar_struktur`) VALUES
(1, 'Program Studi Sarjana Teknik Industri Universitas Pembangunan Nasional \"Veteran\" Yogyakarta didirikan untuk menjawab tantangan perkembangan industri nasional dan global.\n\nSeiring dengan perjalanan waktu dan komitmen mutu, program studi ini terus bertransformasi menghasilkan sarjana teknik yang berintegritas tinggi, menguasai ilmu sistem industri, serta berjiwa Bela Negara.', 'Menjadi Program Studi Sarjana Teknik Industri yang unggul di tingkat nasional dan diakui secara internasional dengan dilandasi nilai-nilai Bela Negara.', 'Menyelenggarakan pendidikan sarjana Teknik Industri yang berkualitas dan berdaya saing global.\nMelaksanakan penelitian inovatif di bidang sistem rekayasa industri yang berkontribusi bagi masyarakat dan industri.\nMelaksanakan pengabdian kepada masyarakat berbasis penerapan teknologi industri terapan.\nMenjalin kemitraan strategis dengan dunia industri, pemerintah, dan perguruan tinggi tingkat nasional maupun internasional.', 'Menghasilkan lulusan Sarjana Teknik yang profesional, kompeten, adaptif, serta berjiwa kepemimpinan dan Bela Negara.\nMenghasilkan publikasi ilmiah dan karya inovasi sistem industri yang bermanfaat nyata bagi bangsa.\nMeningkatkan efisiensi dan produktivitas masyarakat melalui pendampingan teknologi industri.', 'struktur_1784614270.png');

-- --------------------------------------------------------

--
-- Table structure for table `profil_prodi_mti`
--

CREATE TABLE `profil_prodi_mti` (
  `id` int(11) NOT NULL,
  `sejarah` longtext NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `tujuan` text NOT NULL,
  `gambar_struktur` varchar(255) DEFAULT 'struktur-default.png',
  `terakhir_diubah` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profil_prodi_mti`
--

INSERT INTO `profil_prodi_mti` (`id`, `sejarah`, `visi`, `misi`, `tujuan`, `gambar_struktur`, `terakhir_diubah`) VALUES
(1, '', '\"Menjadi program magister yang unggul dalam inovasi dan pengembangan solusi rekayasa industri berkelanjutan untuk meningkatkan produktivitas sistem industri serta daya saing nasional yang berlandaskan nilai bela negara.\"', 'Menyelenggarakan pendidikan magister Teknik Industri yang unggul, inovatif, dan berorientasi riset untuk mengembangkan kompetensi analitis, kemampuan rekayasa sistem, serta karakter profesional berlandaskan nilai bela negara dalam meningkatkan produktivitas dan keberlanjutan industri.\r\n\r\nMengembangkan penelitian tingkat lanjut di bidang analitika data, kecerdasan buatan, dan rekayasa sistem industri berkelanjutan yang mendorong inovasi, produktivitas, serta peningkatan kemandirian dan daya saing industri nasional.\r\n\r\nMelaksanakan pengabdian kepada masyarakat dan hilirisasi hasil riset magister melalui penerapan solusi rekayasa industri yang mendukung efisiensi sumber daya, keberlanjutan lingkungan, serta penguatan kapasitas manufaktur dan rantai pasok nasional.\r\n\r\nMenyelenggarakan tata kelola Program Studi Magister yang profesional, adaptif, dan berkelanjutan melalui penguatan budaya mutu berbasis data, kolaborasi akademik-industri, serta akuntabilitas administratif, untuk mendukung pencapaian visi dan daya saing program.', '', 'struktur-default.png', '2026-08-19 07:20:21');

-- --------------------------------------------------------

--
-- Table structure for table `prospek_karir`
--

CREATE TABLE `prospek_karir` (
  `id` int(11) NOT NULL,
  `nama_karir` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `ikon` varchar(255) DEFAULT 'logo-upn.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prospek_karir`
--

INSERT INTO `prospek_karir` (`id`, `nama_karir`, `deskripsi`, `ikon`) VALUES
(1, 'Supply Chain Specialist', 'Mengelola rantai pasokan dari hulu ke hilir untuk memastikan efisiensi distribusi barang secara global.', 'logo-upn.png'),
(2, 'Production & Operations Manager', 'Memimpin operasional pabrik, perencanaan kapasitas, serta pengawasan mutu produksi industri.', 'logo-upn.png'),
(3, 'Quality Control & Assurance Engineer', 'Memastikan standar kualitas dan keandalan produk sesuai dengan sertifikasi internasional (ISO/Lean Six Sigma).', 'logo-upn.png'),
(4, 'Data Analyst & Business Consultant', 'Menganalisis proses bisnis dan data operasional perusahaan untuk perbaikan strategi performa bisnis.', 'logo-upn.png');

-- --------------------------------------------------------

--
-- Table structure for table `struktur_organisasi`
--

CREATE TABLE `struktur_organisasi` (
  `id` int(11) NOT NULL,
  `nama_pejabat` varchar(255) NOT NULL,
  `jabatan` varchar(255) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `urutan` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `struktur_organisasi`
--

INSERT INTO `struktur_organisasi` (`id`, `nama_pejabat`, `jabatan`, `kategori`, `urutan`) VALUES
(1, 'Dr. Ir. Intan Berlianty, M.T.', 'Koordinator Program Studi', 'Program Studi', 1),
(2, 'Andreas Tri Panudju, S.T., M.T.', 'Sekretaris Program Studi', 'Program Studi', 2),
(3, 'Berty Dwi Rahmawati, S.T., M.T.', 'Kepala Lab. Ergonomi & Perancangan Sistem Kerja', 'Laboratorium', 3),
(4, 'Chairdino A. Bachrun, S.T., M.Eng.', 'Kepala Lab. Sistem Manufaktur & Otomasi', 'Laboratorium', 4),
(5, 'Dr. Eko Nursubiyantoro, S.T., M.T.', 'Kepala Lab. Komputasi & Optimasi Industri', 'Laboratorium', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tracer_study`
--

CREATE TABLE `tracer_study` (
  `id` int(11) NOT NULL,
  `konten` longtext NOT NULL,
  `link_bekerja` varchar(255) DEFAULT 'https://forms.gle/sample1',
  `link_belum_bekerja` varchar(255) DEFAULT 'https://forms.gle/sample2',
  `link_lanjut_studi` varchar(255) DEFAULT 'https://forms.gle/sample3',
  `link_wiraswasta` varchar(255) DEFAULT 'https://forms.gle/sample4'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tracer_study`
--

INSERT INTO `tracer_study` (`id`, `konten`, `link_bekerja`, `link_belum_bekerja`, `link_lanjut_studi`, `link_wiraswasta`) VALUES
(1, '<h3>Pelacakan Jejak Alumni (Tracer Study)</h3>\n<p>Tracer Study Program Studi Sarjana Teknik Industri UPN \"Veteran\" Yogyakarta bertujuan untuk memetakan transisi alumni ke dunia kerja, mengukur keselarasan kurikulum dengan kebutuhan industri, serta menjadi dasar perbaikan mutu akademik berkelanjutan.</p>\n<p>Mohon ketersediaan para alumni untuk mengisi kuesioner sesuai dengan status aktivitas saat ini melalui tautan di bawah ini.</p>', 'https://tracerstudy.upnyk.ac.id/bekerja', 'https://tracerstudy.upnyk.ac.id/mencari-kerja', 'https://tracerstudy.upnyk.ac.id/lanjut-studi', 'https://tracerstudy.upnyk.ac.id/wirausaha');

-- --------------------------------------------------------

--
-- Table structure for table `users_admin`
--

CREATE TABLE `users_admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_admin`
--

INSERT INTO `users_admin` (`id_admin`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$BCBJW8T4XaL38AxGibEdXefenSp5MpN3gPckoNB2BZUVunWO.MIti'),
(3, 'AdminTIUPNYK', '$2y$10$hbjuudgOPxcXaCLaGV9XteJcRt4gpvzk8lYVCkrI0PMe9NQBuO44u'),
(4, 'AdminMTIUPNYK', '$2y$10$0OZkRwV/3/WUE0O0i/R3eOaETZBecZHcuRXiKWFty7UUGRZTd1xLe');

-- --------------------------------------------------------

--
-- Table structure for table `verifikasi_akun_mahasiswa`
--

CREATE TABLE `verifikasi_akun_mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `email` varchar(254) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `verifikasi_akun_mahasiswa`
--

INSERT INTO `verifikasi_akun_mahasiswa` (`id`, `nim`, `email`, `password_hash`, `token_hash`, `expires_at`, `dibuat_pada`) VALUES
(8, '122230127', '122230127@student.upnyk.ac.id', '$2y$10$wIOD/azdt.4g8W8zpANPlOChqKLY4JBryBq4FnkUPQoABkvUtwZve', 'bfdde0070e0ddeb93a07426f8e70de2eedebfcda8bd294f77c9f66605df6ae3c', '2026-11-22 19:54:56', '2026-11-22 12:24:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrasi`
--
ALTER TABLE `administrasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `administrasi_mti`
--
ALTER TABLE `administrasi_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `akademik`
--
ALTER TABLE `akademik`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `akademik_mti`
--
ALTER TABLE `akademik_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `akun_mahasiswa`
--
ALTER TABLE `akun_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim` (`nim`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alumni_mti`
--
ALTER TABLE `alumni_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `beasiswa_mti`
--
ALTER TABLE `beasiswa_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `bidang_pengetahuan`
--
ALTER TABLE `bidang_pengetahuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cpl_items`
--
ALTER TABLE `cpl_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nidn` (`nidn`);

--
-- Indexes for table `dosen_mti`
--
ALTER TABLE `dosen_mti`
  ADD PRIMARY KEY (`nidn`);

--
-- Indexes for table `dosen_wali`
--
ALTER TABLE `dosen_wali`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_unik` (`nama`);

--
-- Indexes for table `fasilitas_lab`
--
ALTER TABLE `fasilitas_lab`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fasilitas_umum`
--
ALTER TABLE `fasilitas_umum`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori` (`kategori`);

--
-- Indexes for table `halaman_utama`
--
ALTER TABLE `halaman_utama`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `halaman_utama_mti`
--
ALTER TABLE `halaman_utama_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kuota_dosen_kp`
--
ALTER TABLE `kuota_dosen_kp`
  ADD PRIMARY KEY (`dosen_wali_id`);

--
-- Indexes for table `kurikulum`
--
ALTER TABLE `kurikulum`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kurikulum_mti`
--
ALTER TABLE `kurikulum_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logo_akreditasi`
--
ALTER TABLE `logo_akreditasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logo_akreditasi_mti`
--
ALTER TABLE `logo_akreditasi_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `panduan_kategori`
--
ALTER TABLE `panduan_kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori` (`kategori`);

--
-- Indexes for table `panduan_lampiran`
--
ALTER TABLE `panduan_lampiran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `panduan_mti`
--
ALTER TABLE `panduan_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran_seminar_kp`
--
ALTER TABLE `pendaftaran_seminar_kp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran_seminar_ta1`
--
ALTER TABLE `pendaftaran_seminar_ta1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran_seminar_ta2`
--
ALTER TABLE `pendaftaran_seminar_ta2`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran_tesis_form`
--
ALTER TABLE `pendaftaran_tesis_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran_yudisium`
--
ALTER TABLE `pendaftaran_yudisium`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftaran_yudisium_form`
--
ALTER TABLE `pendaftaran_yudisium_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan_pembimbing_kp`
--
ALTER TABLE `pengajuan_pembimbing_kp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengajuan_pembimbing_ta`
--
ALTER TABLE `pengajuan_pembimbing_ta`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengumuman_mti`
--
ALTER TABLE `pengumuman_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prestasi`
--
ALTER TABLE `prestasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prestasi_mti`
--
ALTER TABLE `prestasi_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil_prodi`
--
ALTER TABLE `profil_prodi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profil_prodi_mti`
--
ALTER TABLE `profil_prodi_mti`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prospek_karir`
--
ALTER TABLE `prospek_karir`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `struktur_organisasi`
--
ALTER TABLE `struktur_organisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tracer_study`
--
ALTER TABLE `tracer_study`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_admin`
--
ALTER TABLE `users_admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `verifikasi_akun_mahasiswa`
--
ALTER TABLE `verifikasi_akun_mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token_hash` (`token_hash`),
  ADD KEY `nim_email` (`nim`,`email`),
  ADD KEY `expires_at` (`expires_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrasi`
--
ALTER TABLE `administrasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `administrasi_mti`
--
ALTER TABLE `administrasi_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `akademik`
--
ALTER TABLE `akademik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `akademik_mti`
--
ALTER TABLE `akademik_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `akun_mahasiswa`
--
ALTER TABLE `akun_mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `alumni_mti`
--
ALTER TABLE `alumni_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `beasiswa`
--
ALTER TABLE `beasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `beasiswa_mti`
--
ALTER TABLE `beasiswa_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `bidang_pengetahuan`
--
ALTER TABLE `bidang_pengetahuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cpl_items`
--
ALTER TABLE `cpl_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `dosen`
--
ALTER TABLE `dosen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `dosen_wali`
--
ALTER TABLE `dosen_wali`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `fasilitas_lab`
--
ALTER TABLE `fasilitas_lab`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fasilitas_umum`
--
ALTER TABLE `fasilitas_umum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `halaman_utama`
--
ALTER TABLE `halaman_utama`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `halaman_utama_mti`
--
ALTER TABLE `halaman_utama_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `kurikulum`
--
ALTER TABLE `kurikulum`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `kurikulum_mti`
--
ALTER TABLE `kurikulum_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `logo_akreditasi`
--
ALTER TABLE `logo_akreditasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `logo_akreditasi_mti`
--
ALTER TABLE `logo_akreditasi_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `panduan_kategori`
--
ALTER TABLE `panduan_kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `panduan_lampiran`
--
ALTER TABLE `panduan_lampiran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `panduan_mti`
--
ALTER TABLE `panduan_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pendaftaran_seminar_kp`
--
ALTER TABLE `pendaftaran_seminar_kp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pendaftaran_seminar_ta1`
--
ALTER TABLE `pendaftaran_seminar_ta1`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pendaftaran_seminar_ta2`
--
ALTER TABLE `pendaftaran_seminar_ta2`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pendaftaran_tesis_form`
--
ALTER TABLE `pendaftaran_tesis_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pendaftaran_yudisium`
--
ALTER TABLE `pendaftaran_yudisium`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pendaftaran_yudisium_form`
--
ALTER TABLE `pendaftaran_yudisium_form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengajuan_pembimbing_kp`
--
ALTER TABLE `pengajuan_pembimbing_kp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pengajuan_pembimbing_ta`
--
ALTER TABLE `pengajuan_pembimbing_ta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pengumuman_mti`
--
ALTER TABLE `pengumuman_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prestasi`
--
ALTER TABLE `prestasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `prestasi_mti`
--
ALTER TABLE `prestasi_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profil_prodi`
--
ALTER TABLE `profil_prodi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `profil_prodi_mti`
--
ALTER TABLE `profil_prodi_mti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prospek_karir`
--
ALTER TABLE `prospek_karir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `struktur_organisasi`
--
ALTER TABLE `struktur_organisasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tracer_study`
--
ALTER TABLE `tracer_study`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users_admin`
--
ALTER TABLE `users_admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `verifikasi_akun_mahasiswa`
--
ALTER TABLE `verifikasi_akun_mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kuota_dosen_kp`
--
ALTER TABLE `kuota_dosen_kp`
  ADD CONSTRAINT `fk_kp_dosen_wali` FOREIGN KEY (`dosen_wali_id`) REFERENCES `dosen_wali` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
