-- Admin Dashboard Database Schema
CREATE DATABASE IF NOT EXISTS admin_dashboard CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE admin_dashboard;

DROP TABLE IF EXISTS activities;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED NOT NULL,
  `module_name` varchar(80) NOT NULL,
  `action_name` varchar(80) NOT NULL,
  `details` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `admin_id`, `module_name`, `action_name`, `details`, `created_at`) VALUES
(1, 1, 'auth', 'login', 'Admin logged in', '2026-03-22 18:18:07'),
(2, 1, 'users', 'create', 'Created user #5', '2026-03-23 18:18:07'),
(3, 1, 'products', 'update', 'Updated product #2', '2026-03-24 10:18:07'),
(4, 1, 'orders', 'update_status', 'Updated order #3 to processing', '2026-03-24 17:18:07'),
(5, 1, 'auth', 'login', 'Admin logged in', '2026-03-24 18:19:02'),
(6, 1, 'auth', 'logout', 'Admin logged out', '2026-03-24 18:22:00'),
(7, 1, 'auth', 'login', 'Admin logged in', '2026-03-24 18:22:24'),
(8, 1, 'users', 'create', 'Created user #6', '2026-03-24 18:45:06'),
(9, 1, 'users', 'create', 'Created user #7', '2026-03-24 18:45:20'),
(10, 1, 'users', 'create', 'Created user #8', '2026-03-24 18:45:35'),
(11, 1, 'users', 'create', 'Created user #9', '2026-03-24 18:45:46'),
(12, 1, 'users', 'create', 'Created user #10', '2026-03-24 18:45:56'),
(13, 1, 'users', 'create', 'Created user #11', '2026-03-24 18:46:05');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'super_admin',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@example.com', '$2y$10$JoDlGiT.jUSKK3fJcza7h.IAY3GvQHHwg1p.sy9gEuL0hydWU9Sre', 'super_admin', 'active', '2026-03-24 18:18:06', '2026-03-24 18:18:06');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_no` varchar(50) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `product_id` int(10) UNSIGNED DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
  `order_date` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_no`, `user_id`, `product_id`, `quantity`, `total_amount`, `status`, `order_date`, `created_at`, `updated_at`) VALUES
(1, 'ORD-2026-001', 1, 1, 2, 1798.00, 'completed', '2026-01-12', '2026-01-12 10:30:00', '2026-03-24 18:18:06'),
(2, 'ORD-2026-002', 2, 2, 1, 2999.00, 'completed', '2026-01-20', '2026-01-20 12:20:00', '2026-03-24 18:18:06'),
(3, 'ORD-2026-003', 4, 3, 1, 14500.00, 'processing', '2026-02-03', '2026-02-03 15:15:00', '2026-03-24 18:18:06'),
(4, 'ORD-2026-004', 5, 4, 3, 5397.00, 'shipped', '2026-02-14', '2026-02-14 11:45:00', '2026-03-24 18:18:06'),
(5, 'ORD-2026-005', 1, 5, 1, 7600.00, 'pending', '2026-03-04', '2026-03-04 09:05:00', '2026-03-24 18:18:06'),
(6, 'ORD-2026-006', 2, 1, 4, 3596.00, 'cancelled', '2026-03-09', '2026-03-09 17:35:00', '2026-03-24 18:18:06'),
(7, 'ORD-2026-007', 4, 2, 1, 2999.00, 'completed', '2026-03-12', '2026-03-12 14:00:00', '2026-03-24 18:18:06'),
(8, 'ORD-2026-008', 5, 4, 2, 3598.00, 'processing', '2026-03-18', '2026-03-18 16:50:00', '2026-03-24 18:18:06');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(180) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `stock`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Wireless Mouse', 'Accessories', 899.00, 120, 'active', '2026-01-02 10:00:00', '2026-03-24 18:18:06'),
(2, 'Mechanical Keyboard', 'Accessories', 2999.00, 60, 'active', '2026-01-10 12:15:00', '2026-03-24 18:18:06'),
(3, 'Gaming Monitor 24\"', 'Monitors', 14500.00, 25, 'active', '2026-01-28 15:10:00', '2026-03-24 18:18:06'),
(4, 'USB-C Hub', 'Accessories', 1799.00, 80, 'active', '2026-02-05 13:40:00', '2026-03-24 18:18:06'),
(5, 'Office Chair', 'Furniture', 7600.00, 40, 'active', '2026-02-19 17:20:00', '2026-03-24 18:18:06'),
(6, 'Laptop Stand', 'Furniture', 1299.00, 100, 'inactive', '2026-03-01 09:50:00', '2026-03-24 18:18:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','manager','staff') NOT NULL DEFAULT 'customer',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Aarav Mehta', 'aarav@example.com', '$2y$10$JoDlGiT.jUSKK3fJcza7h.IAY3GvQHHwg1p.sy9gEuL0hydWU9Sre', 'customer', 'active', '2026-01-08 10:20:00', '2026-03-24 18:18:06'),
(2, 'Isha Sharma', 'isha@example.com', '$2y$10$JoDlGiT.jUSKK3fJcza7h.IAY3GvQHHwg1p.sy9gEuL0hydWU9Sre', 'manager', 'active', '2026-01-15 11:00:00', '2026-03-24 18:18:06'),
(3, 'Rohan Singh', 'rohan@example.com', '$2y$10$JoDlGiT.jUSKK3fJcza7h.IAY3GvQHHwg1p.sy9gEuL0hydWU9Sre', 'staff', 'inactive', '2026-02-10 09:30:00', '2026-03-24 18:18:06'),
(4, 'Ananya Rao', 'ananya@example.com', '$2y$10$JoDlGiT.jUSKK3fJcza7h.IAY3GvQHHwg1p.sy9gEuL0hydWU9Sre', 'customer', 'active', '2026-02-24 14:15:00', '2026-03-24 18:18:06'),
(5, 'Kabir Jain', 'kabir@example.com', '$2y$10$JoDlGiT.jUSKK3fJcza7h.IAY3GvQHHwg1p.sy9gEuL0hydWU9Sre', 'customer', 'active', '2026-03-03 16:05:00', '2026-03-24 18:18:06'),
(6, 'sdsd', 'sdsd@fdd.fdfd', '$2y$10$ymQp8XFFSd1HrfRz3fUM0u5ogKdDeOd/bskySMxiOiOGO3uj0H5cW', 'manager', 'active', '2026-03-24 18:45:06', '2026-03-24 18:45:06'),
(7, 'Smart Watch Series X', 'dharmikvariya273@gmail.com', '$2y$10$RlqN5yztDL5.v2N7tgzvXOrj4AxM496L9BABFavULMCkRw.teXlq2', 'customer', 'active', '2026-03-24 18:45:20', '2026-03-24 18:45:20'),
(8, 'PHP &amp; MySQL for Beginners', 'dwdwsd@rf.hjg', '$2y$10$5MZhwzpfegpDKSbp8oisaup6doJ9KSQIOYj7VDcRnjE6wfwUIuwKe', 'customer', 'active', '2026-03-24 18:45:35', '2026-03-24 18:45:35'),
(9, 'wwqqwqw', 'wewew@ewem.hjhj', '$2y$10$1.PYNoz6ZbylmewxB0lmtORkVtbNH.3dDVkfDhJXAmKgpdKV4hx8a', 'customer', 'active', '2026-03-24 18:45:46', '2026-03-24 18:45:46'),
(10, 'sdsdsd', 'sdsds@gfg.jjhj', '$2y$10$8BIVXIo3a059KKbnvUyhD.ny18c5Ym5Vaa2zOOfrX0qWSCFBsA1Ii', 'customer', 'active', '2026-03-24 18:45:56', '2026-03-24 18:45:56'),
(11, 'ddsd', 'dsdsd@fgdg.jhjhj', '$2y$10$K5LiOq1SG3ZrvAwRb9cfhOnE75/Lm1mw4mO/ueQQonV8vBRMG/i5.', 'customer', 'active', '2026-03-24 18:46:05', '2026-03-24 18:46:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_activities_admin` (`admin_id`),
  ADD KEY `idx_activities_date` (`created_at`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_no` (`order_no`),
  ADD KEY `fk_orders_user` (`user_id`),
  ADD KEY `fk_orders_product` (`product_id`),
  ADD KEY `idx_orders_date` (`order_date`),
  ADD KEY `idx_orders_status` (`status`);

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
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `fk_activities_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
