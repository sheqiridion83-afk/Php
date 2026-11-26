-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2026 at 07:16 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wallies_burgers`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_email` varchar(190) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `delivery_address` text NOT NULL,
  `notes` text DEFAULT NULL,
  `subtotal` decimal(9,2) NOT NULL,
  `delivery_fee` decimal(8,2) NOT NULL DEFAULT 2.00,
  `total` decimal(9,2) NOT NULL,
  `status` enum('pending','preparing','ready','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `customer_email`, `phone`, `delivery_address`, `notes`, `subtotal`, `delivery_fee`, `total`, `status`, `created_at`) VALUES
(1, 1, 'dion sheqiri', 'sheqiridion83@gmail.com', '+383 45123123', 'askdakdaksdkadkaskdaksd', 'aksdkadkadk', 9.90, 2.00, 11.90, 'pending', '2026-11-26 18:15:05');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `product_name` varchar(140) NOT NULL,
  `unit_price` decimal(8,2) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `line_total` decimal(9,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `line_total`) VALUES
(1, 1, 2, 'Double Trouble', 9.90, 1, 9.90);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(140) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(70) NOT NULL DEFAULT 'Burgers',
  `price` decimal(8,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `category`, `price`, `image_path`, `is_featured`, `is_available`, `created_at`) VALUES
(1, 'The Wallies Classic', 'Juicy beef patty, cheddar, lettuce, tomato and our house sauce.', 'Burgers', 7.50, 'https://images.unsplash.com/photo-1703219338500-90f646e60c1b?auto=format&fit=crop&w=1200&q=85', 1, 1, '2026-11-26 18:01:10'),
(2, 'Double Trouble', 'Two beef patties, double cheese, pickles and smoky sauce.', 'Burgers', 9.90, 'https://images.unsplash.com/photo-1561758033-d89a9ad46330?auto=format&fit=crop&w=1200&q=85', 1, 1, '2026-11-26 18:01:10'),
(3, 'Crispy Chicken Club', 'Crunchy chicken, fresh lettuce, slaw and creamy pepper mayo.', 'Chicken', 8.20, 'https://images.unsplash.com/photo-1703219342329-fce8488cf443?auto=format&fit=crop&w=1200&q=85', 1, 1, '2026-11-26 18:01:10'),
(4, 'BBQ Stack', 'Grilled beef, caramelised onion, cheddar and BBQ sauce.', 'Burgers', 8.90, 'https://images.unsplash.com/photo-1479388891567-3c137b61de97?auto=format&fit=crop&w=1200&q=85', 0, 1, '2026-11-26 18:01:10'),
(5, 'Hot Honey Chicken', 'Crispy chicken with a sweet heat glaze and crunchy slaw.', 'Chicken', 8.50, 'https://images.unsplash.com/photo-1671522635501-f03491b207e6?auto=format&fit=crop&w=1200&q=85', 0, 1, '2026-11-26 18:01:10'),
(6, 'Wallies Veggie', 'Grilled vegetable patty, tomato, lettuce and herb dressing.', 'Vegetarian', 7.20, 'https://images.unsplash.com/photo-1571091718767-18b5b1457add?auto=format&fit=crop&w=1200&q=85', 0, 1, '2026-11-26 18:01:10'),
(7, 'Classic Fries', 'Golden fries with a little sea salt.', 'Sides', 2.50, 'https://images.unsplash.com/photo-1688978181542-87a886a16fbe?auto=format&fit=crop&w=1200&q=85', 0, 1, '2026-11-26 18:01:10'),
(8, 'Loaded Fries', 'Golden fries with cheese sauce, spring onion and house seasoning.', 'Sides', 4.50, 'https://images.unsplash.com/photo-1688978181542-87a886a16fbe?auto=format&fit=crop&w=1200&q=85', 0, 1, '2026-11-26 18:01:10'),
(9, 'Onion Rings', 'Crunchy onion rings with a side of dip.', 'Sides', 3.50, NULL, 0, 1, '2026-11-26 18:01:10'),
(10, 'Chocolate Shake', 'Thick chocolate milkshake, made for slow sips.', 'Drinks', 3.80, 'https://images.unsplash.com/photo-1595255673620-8b962c73ce8b?auto=format&fit=crop&w=1200&q=85', 0, 1, '2026-11-26 18:01:10'),
(11, 'Strawberry Shake', 'Creamy strawberry shake with a fruity finish.', 'Drinks', 3.80, 'https://images.unsplash.com/photo-1595255673620-8b962c73ce8b?auto=format&fit=crop&w=1200&q=85', 0, 1, '2026-11-26 18:01:10'),
(12, 'Apple Pie Bites', 'Warm little pastry bites with cinnamon sugar.', 'Desserts', 3.20, NULL, 0, 1, '2026-11-26 18:01:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `username`, `email`, `password`, `role`, `is_active`, `created_at`) VALUES
(1, 'dion', 'sheqiri', 'dion2323', 'sheqiridion83@gmail.com', '$2y$10$mD0AGvKfoBUHyFsiz.6fMeRXaOHIdj/MG0L7/R.vBK/sQN8IB9fN6', 'customer', 1, '2026-11-26 18:13:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `index_orders_user` (`user_id`),
  ADD KEY `index_orders_status` (`status`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_fk` (`order_id`),
  ADD KEY `order_items_product_id_fk` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_fk` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
