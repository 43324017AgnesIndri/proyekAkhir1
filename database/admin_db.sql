-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 27 Nov 2026 pada 05.43
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `admin_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `acara_koor`
--

CREATE TABLE `acara_koor` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `gambar` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `acara_koor`
--

INSERT INTO `acara_koor` (`id`, `nama`, `gambar`, `user_id`) VALUES
(16, 'Koor Ama Tiberias', '681f017bbc139.jpg', 2),
(17, 'Koor Ama Silesem', '681f019937f3a.jpg', 2),
(18, 'Koor Ina Maranatha', '681f01b036c80.jpg', 2),
(19, 'Koor Ina Kamis', '681f01c0dad17.jpg', 2),
(20, 'Koor Ina Maranatha', '681f01d1ce697.jpg', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `ayat_harian`
--

CREATE TABLE `ayat_harian` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `referensi` varchar(50) NOT NULL,
  `ayat` text NOT NULL,
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ayat_harian`
--

INSERT INTO `ayat_harian` (`id`, `user_id`, `referensi`, `ayat`, `tanggal_dibuat`) VALUES
(22, 2, 'Matius 5 : 9', 'Berbahagialah orang yang membawa damai, karena mereka akan disebut anak-anak Allah', '2025-05-10 09:23:46'),
(23, 2, 'Amsal 1 : 7', 'Takut akan Tuhan adalah permulaan pengetahuan, tetapi orang bodoh menghina hikmat dan didikan', '2025-05-10 09:24:04'),
(25, 2, 'Ulangan 8:18', 'Tetapi haruslah engkau ingat kepada TUHAN, Allahmu, sebab Dialah yang memberikan kepadamu kekuatan untuk memperoleh kekayaan, dengan maksud meneguhkan perjanjian yang diikrarkan-Nya dengan sumpah kepada nenek moyangmu, seperti sekarang ini', '2025-05-10 09:25:44'),
(26, 2, 'Mazmur 28:7', 'TUHAN adalah kekuatanku dan perisaiku; kepada-Nya hatiku percaya. Aku tertolong sebab itu beria-ria hatiku, dan dengan nyanyianku aku bersyukur kepada-Nya.', '2025-05-12 14:03:56'),
(27, 2, 'Efesus 4:29', 'Janganlah ada perkataan kotor keluar dari mulutmu, tetapi pakailah perkataan yang baik untuk membangun, di mana perlu, supaya mereka yang mendengarnya, beroleh kasih karunia', '2025-05-15 17:45:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `event_galeri`
--

CREATE TABLE `event_galeri` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `event_galeri`
--

INSERT INTO `event_galeri` (`id`, `nama`, `deskripsi`, `gambar`, `user_id`) VALUES
(12, 'Kunjungan Kasih', 'Kunjungan Kasih dari Ressort Balige', '681f07b17da2b.jpg', 2),
(14, 'Kunjungan Kasih', 'Kunjungan ke Ressort Lumban Julu', '6820be5a60c92.jpg', 2),
(15, 'Pesta Gotilon', 'Pesta Gotilon pada Tahun 2024', '6820c135e6a35.jpg', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `galeri`
--

INSERT INTO `galeri` (`id`, `nama`, `deskripsi`, `gambar`, `user_id`) VALUES
(19, 'Pembaptisan Anak', 'Pada tanggal 21-05-2025', '681f05e0ba28d.jpg', 2),
(20, 'Pembaptisan Anak', 'Pembaptisan Anak dari Keluarga S.Silalahi', '6820c2075f743.jpg', 2),
(21, 'Acara Marguru Malua', 'Dilakukan pada Jumat,7 Februari 2025 di Gereja HKBP Tiberias Lumban Bul-Bul', '6820c23840ba4.jpg', 2),
(22, 'Parguru Malua', 'Kumpulan para Parguru Malua pada Hari Jumat, 7 Februari 2025 di Gereja HKBP Tiberias Lumban Bul-Bul bersama Pdt.Hasannuddin Siregar dan para Sintua lainnya ', '6820c2bf37771.jpg', 2),
(23, 'Natal Remaja Naposo 2024', 'Perayaan Natal para Remaja Naposo pada 21 Desember 2024', '6820c6f5444a7.jpg', 2),
(24, 'Natal Anak Sekolah Minggu 2024', 'Perayaan Natal Anak Sekolah Minggu 2024', '6820c72292ccf.jpg', 2),
(25, 'Acara Kebersamaan', 'Acara Kebersamaan para Remaja Naposo bersama dengan jemaat lainnya', '6820c75eae9c5.jpg', 2),
(26, 'Pesta Gotilon', 'Diadakan pada tanggal 12 Oktober 2024', '6820c78984024.jpg', 2),
(27, 'Acara Paskah Sekolah Minggu', 'Diadakan pada tanggal 31 Maret 2024', '6820c7ac55a8c.jpg', 2),
(28, 'Kunjungan Kasih', 'Kunjungan Kasih dari Ressort Balige', '6820c7c2f2fec.jpg', 2),
(30, 'Penyerahan Hadiah', 'Juara Umum', '6826d7e7f078c.jpg', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_ibadah`
--

CREATE TABLE `jadwal_ibadah` (
  `id` int(11) NOT NULL,
  `ibadah` text NOT NULL,
  `hari` varchar(100) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_ibadah`
--

INSERT INTO `jadwal_ibadah` (`id`, `ibadah`, `hari`, `keterangan`, `user_id`) VALUES
(15, 'Ibadah PA Naposo ', 'Setiap Hari Jumat', '19.00-21.00', 2),
(16, 'Ibadah Pantai', 'Hari Minggu (1x dalam 2 minggu)', '07.00-11.00', 2),
(17, 'Partamiangan ', 'Setiap Hari Rabu', '20.00-22.00', 2),
(18, 'Ibadah Sekolah Minggu', 'Setiap Hari Minggu', '07.00-08.00', 2),
(19, 'Ibadah Minggu (Siang)\r\n ', 'Setiap Hari Minggu', '10.00-12.00', 2),
(20, 'Ibadah Minggu (Pagi)', 'Setiap Hari Minggu', '08.00-09.30', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jemaat`
--

CREATE TABLE `jemaat` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `nomor_telepon` varchar(20) NOT NULL,
  `file_pdf` varchar(255) DEFAULT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jemaat`
--

INSERT INTO `jemaat` (`id`, `nama`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `nomor_telepon`, `file_pdf`, `user_id`) VALUES
(7, 'Boas', 'Laki-Laki', 'Medan', '2025-04-08', 'Jl.Pemuda,Medan', '08971625342', NULL, 2),
(8, 'Sri Indah Silalahi', 'Perempuan', 'Sitoluama', '2005-02-05', 'Jl.Merdeka,Pematang Siantar ', '081328763899', NULL, 2),
(9, 'Agnes Siagian', 'Perempuan', 'Pematang Siantar', '2006-08-21', 'Jl.Cipaganti,Bandung', '082161623709', NULL, 2),
(10, 'Zelda Sianipar', 'Perempuan', 'Medan', '1995-10-27', 'Jl.Jenderal Ahmad Yani,Medan', '081749264920', NULL, 2),
(11, 'Andri Sigiro', 'Laki-Laki', 'Medan', '2005-09-14', 'Samosir', '083163483028', NULL, 2),
(12, 'Wanda Hutasoit', 'Perempuan', 'Siborong-borong', '2006-02-15', 'Siborong-borong', '082156783455', NULL, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_struktur_gereja`
--

CREATE TABLE `kategori_struktur_gereja` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_struktur_gereja`
--

INSERT INTO `kategori_struktur_gereja` (`id`, `nama_kategori`, `keterangan`) VALUES
(20, 'Pendeta', 'Pendeta'),
(21, 'Calon Pendeta', 'Calon Pendeta'),
(22, 'Dewan Gereja', 'Dewan Gereja'),
(23, 'Sintua', 'Sintua'),
(25, 'Guru Sekolah Minggu', 'Guru Sekolah Minggu');

-- --------------------------------------------------------

--
-- Struktur dari tabel `koor`
--

CREATE TABLE `koor` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `waktu_latihan` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `koor`
--

INSERT INTO `koor` (`id`, `nama`, `tempat`, `waktu_latihan`, `user_id`) VALUES
(10, 'Koor Ina Kamis', 'HKBP Tiberias Lumban Bul-Bul', 'Kamis,16.00-17.00', 2),
(11, 'Koor Ama Silesem', 'HKBP Tiberias Lumban Bul-Bul', 'Selasa, 13.30-14.30', 2),
(12, 'Koor Ina Maranatha', 'HKBP Tiberias Lumban Bul-Bul', 'Kamis, 12.00-13.00', 2),
(13, 'Koor Ina Dos Roha', 'HKBP Tiberias Lumban Bul-Bul', 'Rabu,14.00-15.00', 2),
(14, 'Koor Ama Tiberias', 'HKBP Tiberias Lumban Bul-Bul', 'Jumat,16.00-17.00', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `program_pelayanan`
--

CREATE TABLE `program_pelayanan` (
  `no` int(11) NOT NULL,
  `uraian` text NOT NULL,
  `bentuk` varchar(100) NOT NULL,
  `waktu_pelaksanaan` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `program_pelayanan`
--

INSERT INTO `program_pelayanan` (`no`, `uraian`, `bentuk`, `waktu_pelaksanaan`, `user_id`) VALUES
(39, 'Kebaktian Minggu\r\n\r\n', 'Ibadah', 'Setiap Hari Minggu', 2),
(40, 'Kebaktian Passion & Hari Besar Agama Kristen Passion', 'Ibadah', 'Setiap Hari Besar Agama Kristen', 2),
(41, 'Kebaktian Sekolah Minggu\r\n\r\n', 'Ibadah', 'Setiap Hari Minggu dan Hari Besar Agama Kristen', 2),
(42, 'Kebaktian Lunggu', 'Ibadah dan PA/Sharing', 'Rabu ', 2),
(43, 'Kebaktian di Tempat Duka\r\n\r\n', 'Ibadah dan Penghiburan', 'Jika melewati Hari Minggu ', 2),
(44, 'Kebaktian Bona Taon Huria HKBP Tiberias Lumban Bulbul', 'Ibadah dan Ramah Tamah', 'Bulan Februari dan tgl 19 masuk jam 17.00', 2),
(45, 'Kebaktian Syukuran', 'Ibadah', 'Tentative', 2),
(46, 'Pelayanan Sakramen', 'Ibadah Perjamuan', 'Jumat Agung, dan Natal serta Tentative', 2),
(47, 'Pelayanan Sakramen Baptisan Kudus', 'Ibadah Baptisan Kudus', 'Bulan 3,6,9,12 dan Tentative,anak rantau,dll', 2),
(48, 'Pelayanan Sidi + Naik Sidi', 'Retreat,Konseling,ujian dan ibadah', '1 kali setahun', 2),
(49, 'Pelayanan Ikat Janji + Nikah + Konseling', 'Konseling dan Kebaktian', 'Tentative', 2),
(50, 'Rapat', 'Rapat', 'Sesuai A&P', 2),
(51, 'Pesta Parheheon + Gotilon + Ultah HKBP Tiberias Lumban Bulbul', 'Ibadah + Pesta + Hiburan', '1 kali setahun', 2),
(52, 'Pelayanan Sending', 'Kunjungan Ibadah dan Pemberian Diakonia Sosial', 'Setiap hari Minggu', 2),
(53, 'Kunjungan Pastoral', 'Kunjungan', 'Setiap hari Senin', 2),
(54, 'Rena & Pra Remaja', 'Setiap Jumat', '1 kali seminggu', 2),
(55, 'Tim Musik', 'Tim Pelayanan', '-', 2),
(56, 'Tumpak', '-', '2,4,6,8,12', 2),
(57, 'Pemilihan Panitia Pembangunan', 'Rapat', '1X', 2),
(58, 'Sermon Ressort dan Huria', 'Sermon/diskusi dan koord pelayanan', '1 kali seminggu', 2),
(59, 'Learning Calon Sintua', 'Belajar', 'Tentative', 2),
(60, 'Natal Parhalado Partohonan dan Kel', 'Ibadah Natal', 'Minggu pertama advent', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `remaja_naposo`
--

CREATE TABLE `remaja_naposo` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `remaja_naposo`
--

INSERT INTO `remaja_naposo` (`id`, `nama`, `deskripsi`, `gambar`, `user_id`) VALUES
(5, 'Acara Natal', 'Acara Natal Remaja Naposo tgl 21-12-2023', '681f081a289f9.jpg', 2),
(6, 'Kunjungan Kasih', 'Kunjungan Kasih dari Remaja Naposo Ressort Balige', '6820c3719b0b0.jpg', 2),
(7, 'Parguru Malua', 'Dokumentasi para Remaja Naposo saat di acara Malua/Naik Sidi', '6820c3a642764.jpg', 2),
(8, 'Natal Remaja Naposo 2024', 'Acara Natal Remaja Naposo pada tanggal 21 Desember 2024', '6820c3e3ab136.jpg', 2),
(9, 'Vocal Group ', 'Vocal Group dari para Remaja Naposo', '6820c46c55248.jpg', 2),
(10, 'Acara Naik Sidi / Malua ', 'Para Remaja Naposo di acara naik sidi pada tgl 19 Maret 2025', '6820c509136fb.jpg', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `struktur_gereja`
--

CREATE TABLE `struktur_gereja` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `kategori_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `struktur_gereja`
--

INSERT INTO `struktur_gereja` (`id`, `nama`, `deskripsi`, `gambar`, `user_id`, `kategori_id`) VALUES
(29, 'Pdt. Hasanuddin Siregar', 'Pimpinan Jemaat', '681efc2291cf3.jpg', 2, 20),
(30, 'St. Hasan Siahaan', 'Ketua Parartaon\r\n', '681efc5980564.jpg', 2, 23),
(31, 'cPdt. Angga Sitorus', 'Calon Pendeta', '681efd3a56cc4.jpg', 2, 21),
(32, 'St. Faber Simangungsong', 'Bendahara Huria', '681efd6fb90c7.jpg', 2, 23),
(33, 'St. Maruli Marpaung', 'Badan Audit Huria', '681efd99583ef.jpg', 2, 23),
(34, 'St. Melva Panjaitan', 'Ketua Dewan Koinonia', '681efdb97f99e.jpg', 2, 23),
(35, 'St. Hotden Simangungsong', 'Seksi Zending', '681efde57d021.jpg', 2, 23),
(36, 'St. Frikson Manurung', 'Ketua Dewan Koinonia', '681efe064d1c0.jpg', 2, 23),
(37, 'St. Juni Sahat Panjaitan', 'Seksi Remaja', '681efe2a8cf23.jpg', 2, 23),
(38, 'St. Rita Marpaung', 'Ketua Dewan Marturia', '681efe48ed077.jpg', 2, 23),
(40, 'Gsm. St.Rita Marpaung', 'Guru Sekolah Minggu', '6820d3a222238.jpg', 2, 25),
(41, 'St. Rita Marpaung', 'Ketua Marturia', '6820d4059da89.jpg', 2, 22),
(42, 'St. Melva Panjaitan', 'Ketua Dewan Koinonia', '6820d43f4cc36.jpg', 2, 22),
(43, 'St. Frikson Manurung', 'Ketua Dewan Diakonia', '6820d47fa9a67.jpg', 2, 22);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `created_at`) VALUES
(2, 'agnes', '$2y$10$nkWCvl2auZIShCnYJtL2nuceuYAynVEDVmL9jZvdoUQbuNtExGpsO', '2025-05-09 09:37:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `warta_jemaat`
--

CREATE TABLE `warta_jemaat` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `file_pdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `warta_jemaat`
--

INSERT INTO `warta_jemaat` (`id`, `judul`, `keterangan`, `user_id`, `file_pdf`) VALUES
(7, 'WARTA JEMAAT', '02 Maret 2025', 2, 'warta_jemaat681efb32102944.68514779.pdf'),
(8, 'WARTA JEMAAT', '16 Maret 2025', 2, 'warta_jemaat681efb626a6186.49769516.pdf');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `acara_koor`
--
ALTER TABLE `acara_koor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `ayat_harian`
--
ALTER TABLE `ayat_harian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `event_galeri`
--
ALTER TABLE `event_galeri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `jadwal_ibadah`
--
ALTER TABLE `jadwal_ibadah`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_jadwal_ibadah` (`user_id`);

--
-- Indeks untuk tabel `jemaat`
--
ALTER TABLE `jemaat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_user_jemaat` (`user_id`);

--
-- Indeks untuk tabel `kategori_struktur_gereja`
--
ALTER TABLE `kategori_struktur_gereja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `koor`
--
ALTER TABLE `koor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_koor` (`user_id`);

--
-- Indeks untuk tabel `program_pelayanan`
--
ALTER TABLE `program_pelayanan`
  ADD PRIMARY KEY (`no`),
  ADD KEY `FK_program_pelayanan` (`user_id`);

--
-- Indeks untuk tabel `remaja_naposo`
--
ALTER TABLE `remaja_naposo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `struktur_gereja`
--
ALTER TABLE `struktur_gereja`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `FK_struktur_gereja` (`kategori_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `warta_jemaat`
--
ALTER TABLE `warta_jemaat`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `acara_koor`
--
ALTER TABLE `acara_koor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `ayat_harian`
--
ALTER TABLE `ayat_harian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT untuk tabel `event_galeri`
--
ALTER TABLE `event_galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `jadwal_ibadah`
--
ALTER TABLE `jadwal_ibadah`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `jemaat`
--
ALTER TABLE `jemaat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `kategori_struktur_gereja`
--
ALTER TABLE `kategori_struktur_gereja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `koor`
--
ALTER TABLE `koor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `program_pelayanan`
--
ALTER TABLE `program_pelayanan`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT untuk tabel `remaja_naposo`
--
ALTER TABLE `remaja_naposo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `struktur_gereja`
--
ALTER TABLE `struktur_gereja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `warta_jemaat`
--
ALTER TABLE `warta_jemaat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `acara_koor`
--
ALTER TABLE `acara_koor`
  ADD CONSTRAINT `acara_koor_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `ayat_harian`
--
ALTER TABLE `ayat_harian`
  ADD CONSTRAINT `ayat_harian_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `event_galeri`
--
ALTER TABLE `event_galeri`
  ADD CONSTRAINT `event_galeri_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD CONSTRAINT `galeri_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `jadwal_ibadah`
--
ALTER TABLE `jadwal_ibadah`
  ADD CONSTRAINT `FK_jadwal_ibadah` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jemaat`
--
ALTER TABLE `jemaat`
  ADD CONSTRAINT `FK_user_jemaat` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `koor`
--
ALTER TABLE `koor`
  ADD CONSTRAINT `FK_koor` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `program_pelayanan`
--
ALTER TABLE `program_pelayanan`
  ADD CONSTRAINT `FK_program_pelayanan` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `remaja_naposo`
--
ALTER TABLE `remaja_naposo`
  ADD CONSTRAINT `remaja_naposo_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `struktur_gereja`
--
ALTER TABLE `struktur_gereja`
  ADD CONSTRAINT `FK_struktur_gereja` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_struktur_gereja` (`id`),
  ADD CONSTRAINT `struktur_gereja_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `warta_jemaat`
--
ALTER TABLE `warta_jemaat`
  ADD CONSTRAINT `warta_jemaat_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
