-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2026 at 05:37 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `db_alumni_sij`
--

-- --------------------------------------------------------

--
-- Table structure for table `alumni`
--

CREATE TABLE `alumni` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tahun_masuk` year(4) NOT NULL,
  `tahun_lulus` year(4) NOT NULL,
  `pekerjaan` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `alumni`
--

INSERT INTO `alumni` (`id`, `nama`, `tahun_masuk`, `tahun_lulus`, `pekerjaan`, `no_hp`, `foto`) VALUES
(1, 'Ahmad Fauzan', 2021, 2024, 'Mahasiswa Teknik Informatika - UTM', '081234567890', NULL),
(2, 'Siti Aisyah', 2021, 2024, 'Mahasiswa Kedokteran - Unair', '081298765432', NULL),
(3, 'Muhammad Rizky', 2021, 2024, 'Junior Web Developer - Jakarta', '085711223344', NULL),
(4, 'Nabila Putri Zahra', 2021, 2024, 'Mahasiswa Hubungan Internasional - UI', '081344556677', NULL),
(5, 'Abdullah Al-Farisi', 2021, 2024, 'Mahasiswa Syariah - Universitas Islam Madinah', '085233445566', NULL),
(6, 'Fatimah Az-Zahra', 2021, 2024, 'Mahasiswa Psikologi - UGM', '081988776655', NULL),
(7, 'Zayd bin Haritsah', 2021, 2024, 'Mahasiswa Teknik Sipil - King Abdulaziz University', '082199887766', NULL),
(8, 'Khadijah Al-Kubra', 2021, 2024, 'Mahasiswa Farmasi - ITB', '081277665544', NULL),
(9, 'Umar Faruq', 2021, 2024, 'Mahasiswa Manajemen Bisnis - Binus University', '085644332211', NULL),
(10, 'Aisyah Humaira', 2021, 2024, 'Mahasiswa Sastra Arab - Al-Azhar Kairo', '087811223344', NULL),
(11, 'Rayhan Pratama', 2021, 2024, 'Mahasiswa Sistem Informasi - ITS', '081322334455', NULL),
(12, 'Salma Salsabila', 2021, 2024, 'Mahasiswa Ilmu Komunikasi - Undip', '085766778899', NULL),
(13, 'Ibrahim Khalil', 2021, 2024, 'Staff Administrasi Logistik - Jeddah', '082233445566', NULL),
(14, 'Maryam Jameela', 2021, 2024, 'Mahasiswa Arsitektur - Universitas Brawijaya', '081255443322', NULL),
(15, 'Yusuf Mansyur', 2021, 2024, 'Mahasiswa Akuntansi - Padjadjaran', '085899001122', NULL),
(16, 'Hafsah bint Umar', 2021, 2024, 'Mahasiswa Pendidikan Bahasa Inggris - UPI', '081911223344', NULL),
(17, 'Tariq Ziyad', 2021, 2024, 'Mahasiswa Teknik Elektro - Telkom University', '082144556677', NULL),
(18, 'Zainab Al-Ghazali', 2021, 2024, 'Mahasiswa Gizi Kesehatan - Unhas', '081377889900', NULL),
(19, 'Bilal Rabah', 2021, 2024, 'UI/UX Designer Freelance - Bandung', '085722334455', NULL),
(20, 'Safiyyah Huyay', 2021, 2024, 'Mahasiswa Ilmu Hukum - UMY', '087788990011', NULL),
(21, 'Hamzah Abdul', 2021, 2024, 'Mahasiswa Teknik Mesin - Ankara University', '081266778899', NULL),
(22, 'Ruqayyah Zahra', 2021, 2024, 'Mahasiswa Ekonomi Syariah - IPB', '085211223344', NULL),
(23, 'Ammar Yasir', 2021, 2024, 'Customer Service Aviation - Jeddah Airport', '082355667788', NULL),
(24, 'Asma Abu Bakar', 2021, 2024, 'Mahasiswa Keperawatan - UIN Syarif Hidayatullah', '081844556677', NULL),
(25, 'Salman Al-Farisi', 2021, 2024, 'Mahasiswa Teknologi Pangan - UNS', '085677889900', NULL),
(26, 'Ummu Kultsum', 2021, 2024, 'Mahasiswa Desain Komunikasi Visual - ISI Jogja', '081399001122', NULL),
(27, 'Khalid Walid', 2021, 2024, 'Mahasiswa Ilmu Komputer - UGM', '082177889900', NULL),
(28, 'Halimah Saadiyah', 2021, 2024, 'Mahasiswa Administrasi Publik - Unair', '085744556677', NULL),
(29, 'Musab Umair', 2021, 2024, 'Digital Marketing Specialist - Surabaya', '081288990011', NULL),
(30, 'Sumayyah Khayyat', 2021, 2024, 'Mahasiswa Kedokteran Gigi - Trisakti', '087855667788', NULL),
(32, 'Nabila Khairunnisa', 2022, 2025, 'Mahasiswa Kedokteran - Universitas Airlangga', '081234567801', NULL),
(33, 'Zaidan Al-Ghifari', 2022, 2025, 'Mahasiswa Teknik Informatika - ITS', '081234567802', NULL),
(34, 'Salma Azzahra Putri', 2022, 2025, 'Mahasiswa Ilmu Komunikasi - UGM', '081234567803', NULL),
(35, 'Fathan Mubina', 2022, 2025, 'Mahasiswa Syariah - Universitas Islam Madinah', '081234567804', NULL),
(36, 'Khansa Salsabila', 2022, 2025, 'Mahasiswa Farmasi - Universitas Padjadjaran', '081234567805', NULL),
(37, 'Muhammad Farhan Al-Farisi', 2020, 2023, 'Mahasiswa Teknik Sipil - ITB', '081234567806', NULL),
(38, 'Aisyah Humaira Zahra', 2020, 2023, 'Mahasiswa Ushuluddin - Universitas Al-Azhar Kairo', '081234567807', NULL),
(39, 'Rayhan Hakim Pratama', 2020, 2023, 'Mahasiswa Manajemen Bisnis - Universitas Brawijaya', '081234567808', NULL),
(40, 'Siti Maryam Al-Jufri', 2020, 2023, 'Mahasiswa Hubungan Internasional - UI', '081234567809', NULL),
(41, 'Ibrahim Khalilullah', 2020, 2023, 'Mahasiswa Bahasa Arab - King Abdulaziz University Saudi', '081234567810', NULL),
(42, 'Tariq Ziyad Ramadhan', 2020, 2023, 'Customer Relations Officer - Jeddah', '081234567811', NULL),
(43, 'Rizky Pratama Putra', 2019, 2022, 'Staff Operasional Haji & Umrah - Jeddah', '081234567812', NULL),
(44, 'Nadia Safira Maulida', 2019, 2022, 'Mahasiswa Psikologi - UIN Syarif Hidayatullah', '081234567813', NULL),
(45, 'Hafiz Abdurrahman', 2019, 2022, 'Mahasiswa Teknik Elektro - Undip', '081234567814', NULL),
(46, 'Yasmin Nurul Izzah', 2019, 2022, 'Mahasiswa Ekonomi Islam - IIUM Malaysia', '081234567815', NULL),
(47, 'Luqmanul Hakim', 2019, 2022, 'Mahasiswa Sastra Arab - Universitas Al-Azhar Kairo', '081234567816', NULL),
(48, 'Dina Amalia Hasanah', 2019, 2022, 'Administrative Coordinator - Riyadh', '081234567817', NULL),
(49, 'Fahmi Idris Setiawan', 2019, 2022, 'Mahasiswa Akuntansi - Universitas Telkom', '081234567818', NULL),
(50, 'Ahmad Fauzan Kamil', 2018, 2021, 'Software Engineer - Jakarta', '081234567819', NULL),
(51, 'Fatimah Az-Zahra', 2018, 2021, 'Translator & Interpreter Arab-Indonesia - Makkah', '081234567820', NULL),
(52, 'Yusuf Mansur Al-Bantani', 2018, 2021, 'Hospitality Supervisor - Hotel Makkah', '081234567821', NULL),
(53, 'Zahra Kamila Putri', 2018, 2021, 'Digital Marketing Specialist - Bandung', '081234567822', NULL),
(54, 'Bilal Bin Rabah', 2018, 2021, 'Logistics & Aviation Staff - Bandara King Abdulaziz Jeddah', '081234567823', NULL),
(55, 'Umar Faruq Hidayat', 2018, 2021, 'Mahasiswa Pascasarjana Studi Islam - Turki', '081234567824', NULL),
(56, 'Khadijah Al-Kubra', 2018, 2021, 'Staf Administrasi Konsulat - Jeddah', '081234567825', NULL),
(57, 'Rafi Ahmad Al-Maktoum', 2022, 2025, 'Mahasiswa Teknik Mesin - UI', '081234568001', NULL),
(58, 'Salsabila Putri Nabila', 2022, 2025, 'Mahasiswa Akuntansi - UGM', '081234568002', NULL),
(59, 'Ammar Yasir Al-Faruq', 2022, 2025, 'Mahasiswa Hadits - Universitas Islam Madinah', '081234568003', NULL),
(60, 'Nadia Syifa Azzahra', 2022, 2025, 'Mahasiswa Arsitektur - ITB', '081234568004', NULL),
(61, 'Hilmi Abdurrahman', 2022, 2025, 'Mahasiswa Hukum - Universitas Diponegoro', '081234568005', NULL),
(62, 'Alya Rahma Kamila', 2022, 2025, 'Mahasiswa Psikologi - Universitas Airlangga', '081234568006', NULL),
(63, 'Zaki Mubarak', 2022, 2025, 'Mahasiswa Syariah - Universitas Al-Azhar Kairo', '081234568007', NULL),
(64, 'Fatimah Azzahra Putri', 2022, 2025, 'Mahasiswa Farmasi - Universitas Hasanuddin', '081234568008', NULL),
(65, 'Rizwan Maulana', 2022, 2025, 'Mahasiswa Sistem Informasi - ITS', '081234568009', NULL),
(66, 'Hana Khairunnisa', 2022, 2025, 'Mahasiswa Sastra Inggris - Universitas Padjadjaran', '081234568010', NULL),
(67, 'Thariq Bin Ziyad', 2022, 2025, 'Mahasiswa Teknik Kimia - Universitas Brawijaya', '081234568011', NULL),
(68, 'Safira Nurul Huda', 2022, 2025, 'Mahasiswa Pendidikan Dokter Gigi - UMY', '081234568012', NULL),
(69, 'Ihsan Kamil', 2022, 2025, 'Mahasiswa Ekonomi Pembangunan - UNS', '081234568013', NULL),
(70, 'Muthia Zahra', 2022, 2025, 'Mahasiswa Ilmu Gizi - IPB University', '081234568014', NULL),
(71, 'Fadil Muhammad', 2022, 2025, 'Staff Administrasi Umrah - Jeddah', '081234568015', NULL),
(72, 'Qonita Salma', 2022, 2025, 'Mahasiswa Bahasa Arab - King Saud University Saudi', '081234568016', NULL),
(73, 'Daffa Al-Hafidz', 2022, 2025, 'Mahasiswa Teknik Elektro - Telkom University', '081234568017', NULL),
(74, 'Rania Salsabila', 2022, 2025, 'Mahasiswa Ilmu Politik - UIN Jakarta', '081234568018', NULL),
(75, 'Naufal Hakim', 2022, 2025, 'Mahasiswa Manajemen - Universitas Pertamina', '081234568019', NULL),
(76, 'Tsabita Aulia', 2022, 2025, 'Mahasiswa Desain Komunikasi Visual - ISI Yogyakarta', '081234568020', NULL),
(77, 'Alif Rahman Hakim', 2020, 2023, 'Mahasiswa Teknik Industri - ITB', '081234568021', NULL),
(78, 'Syifa Nuraini', 2020, 2023, 'Mahasiswa Kedokteran - UGM', '081234568022', NULL),
(79, 'Hamzah Al-Asad', 2020, 2023, 'Mahasiswa Dakwah & Ushuluddin - Universitas Islam Madinah', '081234568023', NULL),
(80, 'Najwa Shihabuddin', 2020, 2023, 'Mahasiswa Ilmu Hukum - UI', '081234568024', NULL),
(81, 'Fikri Haikal', 2020, 2023, 'Mahasiswa Informatika - Universitas Brawijaya', '081234568025', NULL),
(82, 'Zahra Al-atas', 2020, 2023, 'Mahasiswa Sastra Arab - Universitas Al-Azhar Kairo', '081234568026', NULL),
(83, 'Ridwan Kamiluddin', 2020, 2023, 'Koordinator Lapangan Jamaah - Makkah', '081234568027', NULL),
(84, 'Anisa Fitriani', 2020, 2023, 'Mahasiswa Keperawatan - Universitas Padjadjaran', '081234568028', NULL),
(85, 'Sulaiman Al-Farisi', 2020, 2023, 'Mahasiswa Teknik Perkapalan - ITS', '081234568029', NULL),
(86, 'Kamilia Putri', 2020, 2023, 'Mahasiswa Hubungan Masyarakat - UPN Veteran Jakarta', '081234568030', NULL),
(87, 'Haris Fadillah', 2020, 2023, 'Mahasiswa Agribisnis - IPB University', '081234568031', NULL),
(88, 'Latifah Hanum', 2020, 2023, 'Mahasiswa Bioteknologi - IIUM Malaysia', '081234568032', NULL),
(89, 'Bagas Pratama', 2020, 2023, 'Staff Operasional Kargo - Jeddah', '081234568033', NULL),
(90, 'Nisrina Salsabila', 2020, 2023, 'Mahasiswa Akuntansi Syariah - UIN Sunan Kalijaga', '081234568034', NULL),
(91, 'Ilham Akbar', 2020, 2023, 'Mahasiswa Teknik Geologi - Undip', '081234568035', NULL),
(92, 'Putri Maharani', 2020, 2023, 'Mahasiswa Administrasi Publik - Unair', '081234568036', NULL),
(93, 'Salman Al-Farizi', 2020, 2023, 'Mahasiswa Al-Quran & Studi Islam - Madinah', '081234568037', NULL),
(94, 'Dinda Permatasari', 2020, 2023, 'Mahasiswa Ilmu Perpustakaan - UI', '081234568038', NULL),
(95, 'Yusuf Ibrahim', 2020, 2023, 'Hospitality Staff - Red Sea Project Saudi', '081234568039', NULL),
(96, 'Aisyah Putri Rahma', 2020, 2023, 'Mahasiswa Pendidikan Bahasa Inggris - UNY', '081234568040', NULL),
(97, 'Faris Naufal', 2020, 2023, 'Mahasiswa Teknik Lingkungan - ITB', '081234568041', NULL),
(98, 'Mawar Melati', 2020, 2023, 'Mahasiswa Ilmu Kelautan - Unhas', '081234568042', NULL),
(99, 'Hendra Wijaya', 2019, 2022, 'Mahasiswa Teknik Metalurgi - UI', '081234568043', NULL),
(100, 'Siti Khadijah', 2019, 2022, 'Mahasiswa Tafsir Hadits - Universitas Al-Azhar Kairo', '081234568044', NULL),
(101, 'Akmal Hidayat', 2019, 2022, 'Supervisor Layanan Katering Haji - Makkah', '081234568045', NULL),
(102, 'Rahmawati Putri', 2019, 2022, 'Mahasiswa Kebidanan - Universitas Airlangga', '081234568046', NULL),
(103, 'Gibran Rakabuming', 2019, 2022, 'Mahasiswa Bisnis Digital - Universitas Padjadjaran', '081234568047', NULL),
(104, 'Zulfa Khairunnisa', 2019, 2022, 'Mahasiswa Studi Islam - Istanbul Sabahattin Zaim Turki', '081234568048', NULL),
(105, 'Aditya Nugraha', 2019, 2022, 'Mahasiswa Teknik Informatika - Binus University', '081234568049', NULL),
(106, 'Nurul Aini', 2019, 2022, 'Staf Keuangan Perusahaan Travel - Jeddah', '081234568050', NULL),
(107, 'Fauzi Rahman', 2019, 2022, 'Mahasiswa Ilmu Ekonomi - UGM', '081234568051', NULL),
(108, 'Melisa Putri', 2019, 2022, 'Mahasiswa Komunikasi Penyiaran Islam - UIN Bandung', '081234568052', NULL),
(109, 'Rian Hidayatullah', 2019, 2022, 'Mahasiswa Teknik Sipil - ITS', '081234568053', NULL),
(110, 'Halimah Saadiyah', 2019, 2022, 'Mahasiswa Bahasa & Sastra Arab - Umm Al-Qura Saudi', '081234568054', NULL),
(111, 'Kevin Sanjaya', 2019, 2022, 'Web Developer - Jakarta', '081234568055', NULL),
(112, 'Tia Agustina', 2019, 2022, 'Mahasiswa Farmasi - Universitas Muhammadiyah Surakarta', '081234568056', NULL),
(113, 'Hasan Basri', 2019, 2022, 'Guide & Muthawwif Umrah - Madinah', '081234568057', NULL),
(114, 'Intan Permata', 2019, 2022, 'Mahasiswa Manajemen Perhotelan - STP Bandung', '081234568058', NULL),
(115, 'Rendra Mahardika', 2019, 2022, 'Mahasiswa Teknik Mesin - Undip', '081234568059', NULL),
(116, 'Shofia Azzahra', 2019, 2022, 'Mahasiswa Pendidikan Agama Islam - UIN Malang', '081234568060', NULL),
(117, 'Arman Maulana', 2019, 2022, 'Teknisi Aviasi - Jeddah', '081234568061', NULL),
(118, 'Fitri Handayani', 2019, 2022, 'Mahasiswa Statistika - IPB University', '081234568062', NULL),
(119, 'Bima Sakti', 2018, 2021, 'Project Engineer - Riyadh', '081234568063', NULL),
(120, 'Dewi Sartika', 2018, 2021, 'Dokter Muda / Co-Ass - RSUD Dr. Soetomo Surabaya', '081234568064', NULL),
(121, 'Abdul Aziz', 2018, 2021, 'Penerjemah Tersumpah Arab-Indonesia - Jeddah', '081234568065', NULL),
(122, 'Kartika Sari', 2018, 2021, 'HR Specialist - Jakarta', '081234568066', NULL),
(123, 'Syahrul Ramadhan', 2018, 2021, 'Mahasiswa Magister Hukum Islam - Universitas Al-Azhar Kairo', '081234568067', NULL),
(124, 'Laila Majnun', 2018, 2021, 'Content Creator & Edukator - Bandung', '081234568068', NULL),
(125, 'Rizki Febian', 2018, 2021, 'Procurement Officer - Perusahaan Logistik Jeddah', '081234568069', NULL),
(126, 'Annisa Rahmawati', 2018, 2021, 'Apoteker - Rumah Sakit Jakarta', '081234568070', NULL),
(127, 'Habibie Rahman', 2018, 2021, 'Data Analyst - Perusahaan Teknologi Tangerang', '081234568071', NULL),
(128, 'Siti Nurhaliza', 2018, 2021, 'Staf Pelayanan Publik - KJRI Jeddah', '081234568072', NULL),
(129, 'Dimas Anggara', 2018, 2021, 'Arsitek Junior - Yogyakarta', '081234568073', NULL),
(130, 'Nadia Vega', 2018, 2021, 'Guest Relations Supervisor - Hotel Madinah', '081234568074', NULL),
(131, 'Fajar Sadboy', 2018, 2021, 'Wirausaha Kuliner Nusantara - Makkah', '081234568075', NULL),
(132, 'Ayu Tingting', 2018, 2021, 'Auditor Junior - KAP Jakarta', '081234568076', NULL),
(133, 'Zainuddin MZ', 2018, 2021, 'Pengajar Bahasa Arab - Pondok Pesantren Gontor', '081234568077', NULL),
(134, 'Rina Nose', 2018, 2021, 'Event & Tour Coordinator - Jeddah', '081234568078', NULL),
(135, 'Taufik Hidayat', 2018, 2021, 'Operations Manager - Ekspedisi Indonesia-Saudi', '081234568079', NULL),
(136, 'Maya Estianty', 2018, 2021, 'Psikolog Klinis - Surabaya', '081234568080', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alumni`
--
ALTER TABLE `alumni`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alumni`
--
ALTER TABLE `alumni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;
COMMIT;
