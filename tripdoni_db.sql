-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Nov 2025 pada 08.02
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.3.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tripdoni_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `date_posted` date DEFAULT NULL,
  `read_time` varchar(20) DEFAULT NULL,
  `author_name` varchar(100) DEFAULT NULL,
  `author_image` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `category`, `date_posted`, `read_time`, `author_name`, `author_image`, `image_url`) VALUES
(1, 'Panduan Packing Praktis: 10 Tips', 'Tips', '2025-11-18', '6 MIN READ', 'Doni Admin', 'https://randomuser.me/api/portraits/men/32.jpg', 'https://images.unsplash.com/photo-1501785888041-af3ef285b470'),
(2, 'Liburan Mewah tapi Hemat?', 'Budget', '2025-11-16', '5 MIN READ', 'Siti Nurhaliza', 'https://randomuser.me/api/portraits/women/44.jpg', 'https://images.unsplash.com/photo-1507608616759-54f48f0af0ee'),
(3, 'Menjelajahi Surga Tersembunyi', 'Discovery', '2025-11-10', '8 MIN READ', 'Rizky Billar', 'https://randomuser.me/api/portraits/men/85.jpg', 'https://images.unsplash.com/photo-1596423736112-c7d004c6147a');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `rating` float DEFAULT 0,
  `km` varchar(50) DEFAULT NULL,
  `transmission` varchar(50) DEFAULT NULL,
  `seats` varchar(50) DEFAULT NULL,
  `fuel` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cars`
--

INSERT INTO `cars` (`id`, `name`, `location`, `price`, `rating`, `km`, `transmission`, `seats`, `fuel`, `image_url`) VALUES
(1, 'Mercedes-Benz G-Class', 'Bali & Jakarta', 7500000.00, 4.98, '4k km', 'Automatic', '5 Seats', 'Pertamax Turbo', 'https://images.unsplash.com/photo-1609521263047-f8f205293f24?auto=format&fit=crop&w=600&q=80'),
(2, 'Mini Cooper S Cabrio', 'Bandung City', 2500000.00, 4.85, '12k km', 'Automatic', '4 Seats', 'Pertamax', 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=600&q=80'),
(3, 'Toyota Alphard', 'Semua Kota', 3500000.00, 5, '5k km', 'Automatic', '7 Seats', 'Pertamax', 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=600&q=80');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_type` enum('tour','hotel','car') DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `image_url` varchar(255) DEFAULT NULL,
  `check_in` date DEFAULT NULL,
  `check_out` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `product_type`, `product_name`, `price`, `quantity`, `image_url`, `check_in`, `check_out`, `created_at`) VALUES
(3, 4, 3, 'tour', 'Green Canyon', 1150000.00, 1, 'https://i0.wp.com/www.pakettourbelitung.net/wp-content/uploads/2019/02/Green-Canyon.jpg?resize=728%2C424&ssl=1', NULL, NULL, '2025-11-13 10:23:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `tours_count` int(11) DEFAULT 0,
  `activities_count` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `tours_count`, `activities_count`, `image_url`) VALUES
(1, 'Beach', 356, 248, 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=400&q=80'),
(2, 'Temples', 120, 50, 'https://images.unsplash.com/photo-1548013146-72479768bada?auto=format&fit=crop&w=400&q=80'),
(3, 'Yacht', 85, 20, 'https://moonen.com/wp-content/uploads/2024/12/Superyacht-BOTTI-Built-by-Moonen-Yachts.jpg'),
(4, 'Valley', 200, 150, 'https://images.unsplash.com/photo-1470770903676-69b98201ea1c?auto=format&fit=crop&w=400&q=80'),
(5, 'Mountain', 410, 300, 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=400&q=80');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hotels`
--

CREATE TABLE `hotels` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `rating` float DEFAULT 0,
  `reviews` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `location`, `price`, `rating`, `reviews`, `image_url`) VALUES
(1, 'California Sunset Resort', 'Pangandaran, Indonesia', 750000.00, 4.96, 672, 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=600&q=80'),
(2, 'The Allure Villas', 'Pangandaran, Indonesia', 1200000.00, 4.92, 572, 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?auto=format&fit=crop&w=600&q=80'),
(3, 'Grand Canyon Hotel', 'Cijulang, Indonesia', 450000.00, 4.85, 320, 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=600&q=80');

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `location`, `title`, `message`, `rating`, `image_url`) VALUES
(1, 'Amanda Putri', 'Jakarta, Indonesia', 'Sistem Booking Tercepat!', 'DoniTrip membuat perencanaan liburan saya sangat mudah. Semua terorganisir dengan rapi.', 5, 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=150&q=80'),
(2, 'Bayu Nugraha', 'Surabaya, Indonesia', 'Layanan Prima!', 'Saya sering mencari promo, dan DoniTrip selalu menawarkan harga yang paling kompetitif.', 5, 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=150&q=80'),
(3, 'Citra Dewi', 'Medan, Indonesia', 'Impian Jadi Nyata!', 'Berkat DoniTrip, saya bisa mewujudkan impian liburan ke Bali dengan mudah.', 5, 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tours`
--

CREATE TABLE `tours` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `location` varchar(100) DEFAULT 'Indonesia',
  `duration` varchar(50) DEFAULT NULL,
  `guests` varchar(50) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `rating` float DEFAULT 0,
  `reviews` int(11) DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `badge_text` varchar(50) DEFAULT NULL,
  `badge_class` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tours`
--

INSERT INTO `tours` (`id`, `category_id`, `title`, `location`, `duration`, `guests`, `price`, `rating`, `reviews`, `image_url`, `badge_text`, `badge_class`) VALUES
(1, 1, 'Pantai Pangandaran', 'Jawa Barat', '2 hari 3 malam', '4-6 orang', 650000.00, 4.96, 672, 'https://asset.kompas.com/crops/ogxK6NWAtJI4rs2wJiq3jsOn1Po=/0x75:1000x742/750x500/data/photo/2023/04/29/644d111d55a83.jpg', 'Top Rated', 'text-warning border-warning'),
(2, NULL, 'Pantai Madasari', 'Jawa Barat', '3 hari 3 malam', '4-6 orang', 850000.00, 4.76, 450, 'https://bobobox.com/blog/wp-content//uploads/2023/09/Bisa-untuk-Camping.webp', 'Best Sale', 'text-success border-success'),
(3, NULL, 'Green Canyon', 'Pangandaran', '7 hari 6 malam', '4-6 orang', 1150000.00, 4.96, 890, 'https://i0.wp.com/www.pakettourbelitung.net/wp-content/uploads/2019/02/Green-Canyon.jpg?resize=728%2C424&ssl=1', '25% Off', 'text-danger border-danger'),
(4, NULL, 'Curug Taringgul', 'Pangandaran, Indonesia', '2 hari 1 malam', '3 orang', 350000.00, 0, 0, 'https://www.mypangandaran.com/gambar/wisata/wisata-curug-taringgul-green-jorge-11-l.jpg', NULL, NULL),
(5, NULL, 'Pantai Kapuk', 'Jakarta', '2 hari 1 malam', '3 orang', 500000.00, 0, 0, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQE37Eb6rYoR3jn-67mdfUTV9IROWW_2OGhSg&s', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `order_id` varchar(20) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `total_amount` decimal(15,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','cancelled') DEFAULT 'pending',
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transactions`
--

INSERT INTO `transactions` (`id`, `order_id`, `user_id`, `customer_name`, `customer_email`, `customer_phone`, `total_amount`, `payment_method`, `payment_status`, `transaction_date`) VALUES
(4, 'TRV-176302288544', 3, 'Akmal celiboy', 'digital@gmail.com', '089887667554', 1150000.00, 'E-Wallet', 'paid', '2025-11-13 08:34:45'),
(5, 'TRV-176332176231', 5, 'Cici Candrawati', 'cici@gmail.com', '085217208593', 650000.00, 'Bank Transfer', 'paid', '2025-11-16 19:36:02'),
(6, 'TRV-176339317759', 6, 'Doni Wahyono', 'doni@trip.com', '089887667554', 850000.00, 'Bank Transfer', 'paid', '2025-11-17 15:26:17'),
(7, 'TRV-176340172584', 6, 'Doni Wahyono', 'doni@trip.com', '089887667554', 850000.00, 'Bank Transfer', 'paid', '2025-11-17 17:48:45'),
(8, 'TRV-176341362651', 5, 'Cici Candrawati', 'cici@gmail.com', '089887667554', 850000.00, 'Bank Transfer', 'paid', '2025-11-17 21:07:06');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaction_details`
--

CREATE TABLE `transaction_details` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_type` varchar(50) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `subtotal` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaction_details`
--

INSERT INTO `transaction_details` (`id`, `transaction_id`, `product_id`, `product_type`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(3, 4, 3, 'tour', 'Green Canyon', 1150000.00, 1, 1150000.00),
(4, 5, 1, 'tour', 'Pantai Pangandaran', 650000.00, 1, 650000.00),
(5, 6, 2, 'tour', 'Pantai Madasari', 850000.00, 1, 850000.00),
(6, 7, 2, 'tour', 'Pantai Madasari', 850000.00, 1, 850000.00),
(7, 8, 2, 'tour', 'Pantai Madasari', 850000.00, 1, 850000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `image_url` varchar(255) DEFAULT 'default.jpg',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `image_url`, `created_at`) VALUES
(1, 'Administrator', 'admin@donitrip.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', 'default.jpg', '2025-11-13 07:16:42'),
(2, 'Doni User', 'user@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'user', 'default.jpg', '2025-11-13 07:16:42'),
(3, 'Akmal celiboy', 'digital@gmail.com', '$2y$10$POsGaVVmhXRI7yqNaK3HaukvF7iSUL7yuuhOl5DcuSWXfmDjkTcpW', NULL, 'user', 'default.jpg', '2025-11-13 08:14:24'),
(4, 'Putri Cinderella', 'putri@gmail.com', '$2y$10$L5x/sZ.u6acdhoABmeX3se0NP1nrVnufKcqnJgUxg3c2BhYgoXV7S', NULL, 'user', 'default.jpg', '2025-11-13 10:22:54'),
(5, 'Cici Candrawati', 'cici@gmail.com', '$2y$10$qmh7o6.X8t3oQha32dVNPeTeVoFE.MYAV7LWTyxp2wtoLZ3N7AbWq', NULL, 'user', 'default.jpg', '2025-11-16 19:34:54'),
(6, 'Doni Wahyono', 'doni@trip.com', '$2y$10$xj7PTbcmDgll6Qri6ixE5e0xUt54eW5z2kqVO9edHVRKyKSBnLqYm', NULL, 'user', 'default.jpg', '2025-11-17 15:22:06');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tours`
--
ALTER TABLE `tours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category_id` (`category_id`);

--
-- Indeks untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tours`
--
ALTER TABLE `tours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tours`
--
ALTER TABLE `tours`
  ADD CONSTRAINT `fk_tours_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `transaction_details`
--
ALTER TABLE `transaction_details`
  ADD CONSTRAINT `transaction_details_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
