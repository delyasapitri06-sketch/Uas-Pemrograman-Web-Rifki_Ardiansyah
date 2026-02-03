-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Feb 2026 pada 17.25
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_online`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal` datetime NOT NULL,
  `total_harga` int(11) NOT NULL,
  `ongkir` int(11) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `id_user`, `tanggal`, `total_harga`, `ongkir`, `status`) VALUES
(1, 0, '2026-02-02 06:02:07', 520000, 20000, 'Selesai'),
(2, 0, '2026-02-03 09:29:24', 170000, 20000, 'Selesai'),
(3, 0, '2026-02-03 09:36:02', 65000, 20000, 'Selesai'),
(4, 0, '2026-02-03 17:25:01', 970000, 20000, 'Selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `id_order` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `id_order`, `id_produk`, `jumlah`) VALUES
(1, 1, 2, 1),
(2, 1, 3, 1),
(3, 2, 3, 1),
(4, 3, 4, 1),
(5, 4, 5, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pembelian` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `tanggal_pembelian` datetime NOT NULL,
  `total_pembelian` int(11) NOT NULL,
  `ongkir` int(11) NOT NULL,
  `id_kota` int(11) NOT NULL,
  `status_pembelian` varchar(100) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian`
--

INSERT INTO `pembelian` (`id_pembelian`, `id_user`, `tanggal_pembelian`, `total_pembelian`, `ongkir`, `id_kota`, `status_pembelian`) VALUES
(1, 0, '2026-02-02 05:09:03', 0, 0, 0, 'Pending'),
(2, 0, '2026-02-02 05:14:47', 0, 0, 0, 'Pending'),
(3, 0, '2026-02-02 05:17:56', 0, 0, 0, 'Pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembelian_produk`
--

CREATE TABLE `pembelian_produk` (
  `id_pembelian_produk` int(11) NOT NULL,
  `id_pembelian` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembelian_produk`
--

INSERT INTO `pembelian_produk` (`id_pembelian_produk`, `id_pembelian`, `id_produk`, `jumlah`) VALUES
(1, 1, 2, 1),
(2, 1, 3, 1),
(3, 2, 2, 1),
(4, 3, 5, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_halaman` varchar(50) DEFAULT NULL,
  `konten` text DEFAULT NULL,
  `kontak_info` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_halaman`, `konten`, `kontak_info`) VALUES
(1, 'toko_kami', 'Selamat datang di ARS CORE. Kami menyediakan produk mewah terbaik.', 'Email: info@arscore.com | WA: 08123456789');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `nama_produk`, `harga`, `foto`, `deskripsi`) VALUES
(1, 'Sepatu Sneakers', 250000, 'sepatu.jpeg', 'Nama Produk: Sneakers Airborne Classic - Urban Grey Deskripsi: Tampil stylish dan tetap nyaman sepanjang hari dengan Airborne Classic. Didesain khusus untuk aktivitas urban yang padat.\r\n\r\nMaterial Utama: Flyknit Premium (Bernapas dan tidak panas).\r\n\r\nInsole: Foam empuk yang meredam benturan saat berjalan jauh.\r\n\r\nOutsole: Karet anti-slip (Rubber sole) yang kuat di permukaan basah.\r\n\r\nCocok Untuk: Hangout, kuliah, kerja santai, atau olahraga ringan.\r\n\r\nTersedia Ukuran: 39 - 44.'),
(2, 'Jaket Denim', 350000, 'jaket.jpeg', 'Nama Produk: Jaket Windbreaker \"Apex Guardian\" - Waterproof Edition Deskripsi: Lindungi diri Anda dari cuaca yang tidak menentu. Jaket Apex Guardian menggabungkan teknologi tahan air dengan desain minimalis.\r\n\r\nBahan: Taslan Milky (Water-repellent & Windproof).\r\n\r\nFuring: Jaring (Mesh) halus agar tetap dingin saat dipakai siang hari.\r\n\r\nFitur: Hodie yang bisa dilepas-pasang, saku dalam untuk gadget, dan karet di pergelangan tangan.\r\n\r\nKeunggulan: Tahan percikan hujan ringan (gerimis) dan mampu menahan angin kencang saat berkendara motor.\r\n\r\nWarna: Hitam, Navy, Army Green.'),
(3, 'Tas Ransel', 150000, 'tas.jpeg', 'Nama Produk: Ransel Nomad 25L - Travel & Laptop Bag Deskripsi: Satu tas untuk semua kebutuhan. Nomad 25L dirancang untuk membawa peralatan kerja sekaligus perlengkapan traveling singkat Anda.\r\n\r\nKapasitas: 25 Liter.\r\n\r\nKompartemen: Slot khusus laptop 15.6 inch dengan busa pengaman, saku botol minum di samping, dan organizer di bagian depan.\r\n\r\nMaterial: Cordura 1000D (Sangat kuat dan tahan gores).\r\n\r\nKenyamanan: Busa punggung ergonomis untuk mencegah pegal saat membawa beban berat.\r\n\r\nBonus: Sudah termasuk Rain Cover (Pelindung Hujan).'),
(4, 'Oli Gardan', 45000, 'WhatsApp Image 2025-12-15 at 09.40.27_68e1f929.jpg', 'Nama Produk: Oli Mesin UltraSync 10W-40 - Synthetic Blend (1 Liter) Deskripsi: Berikan proteksi maksimal untuk mesin kendaraan Anda. UltraSync diformulasikan untuk menjaga performa mesin tetap stabil bahkan pada suhu tinggi.\r\n\r\nTeknologi: Active Cleaning Agents (Membersihkan kerak mesin dari sisa pembakaran).\r\n\r\nSpesifikasi: API SN / JASO MA2 (Cocok untuk motor sport maupun bebek modern).\r\n\r\nManfaat:\r\n\r\nMengurangi gesekan mesin sehingga suara lebih halus.\r\n\r\nMenghemat konsumsi bahan bakar.\r\n\r\nMemperpanjang usia pakai komponen mesin.\r\n\r\nRekomendasi: Penggantian setiap 2.000 - 3.000 KM untuk hasil optimal.'),
(5, 'Kelinci Percobaan', 950000, 'Screenshot 2026-01-05 214950.png', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` int(11) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `foto`, `deskripsi`) VALUES
(1, 'Sneakers Electric Blue', 750000, 'shoes1.jpg', 'Sepatu keren untuk gaya maksimal.'),
(2, 'Jaket Bomber Modern', 450000, 'jacket.jpg', 'Bahan premium tahan angin.');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `bintang` int(11) NOT NULL,
  `komentar` text DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `id_user` int(11) DEFAULT NULL,
  `rating` int(1) DEFAULT NULL,
  `komentar` text DEFAULT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reviews`
--

INSERT INTO `reviews` (`id`, `id_produk`, `id_user`, `rating`, `komentar`, `tanggal`) VALUES
(1, 2, 0, 5, 'keren', '2026-02-02 03:59:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', 'admin', 'Administrator aRs Shop');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `nama`, `email`, `telepon`, `alamat`, `password`, `created_at`) VALUES
(1, 'rifki', NULL, NULL, NULL, NULL, '$2y$12$oKTnAofMeoQnxjet8DNkz.Vn0vCJdBSufeU3EbnpkqGBPhHFIiWmG', '2026-01-29 02:20:43'),
(2, 'delya', NULL, NULL, NULL, NULL, '$2y$12$TG20eaVfi0yBOz0By3wT0e6a1ZmmxXH9Ktfy/GKsOnEiE7aQsJ/wu', '2026-01-30 07:00:17');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pembelian`);

--
-- Indeks untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  ADD PRIMARY KEY (`id_pembelian_produk`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pembelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pembelian_produk`
--
ALTER TABLE `pembelian_produk`
  MODIFY `id_pembelian_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
