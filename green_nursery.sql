-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 25, 2025 at 07:25 AM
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
-- Database: `green_nursery`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$CwTycUXWue0Thq9StjUM0uJ8AQd0VZBzM0K3q/GxxG3/9P9rJfG6K', '2025-10-10 10:48:06');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_image`) VALUES
(1, 'Indoor Plants', 'indoor.jpg'),
(2, 'Outdoor Plants', 'outdoor.jpg'),
(3, 'Flowering Plants', 'flowering.jpg'),
(4, 'Succulents', 'succulents.jpg'),
(5, 'Herbs', 'herbs.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `plant_quality` int(11) DEFAULT NULL,
  `service_rating` int(11) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `feedback_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `order_id`, `user_id`, `plant_quality`, `service_rating`, `comments`, `feedback_date`) VALUES
(1, 8, 1, 5, 5, 'good', '2025-11-18 17:22:21'),
(2, 8, 1, 4, 4, 'good', '2025-11-18 17:22:44'),
(3, 8, 1, 4, 4, 'good', '2025-11-18 17:25:00'),
(4, 11, 4, 0, 0, 'bs chl rha h', '2025-11-21 05:08:58');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_mode` varchar(50) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT 'Cash on Delivery',
  `status` varchar(50) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `customer_name`, `address`, `phone`, `total_amount`, `payment_mode`, `order_date`, `payment_method`, `status`) VALUES
(1, 0, 'Riza Shaikh', 'Pune', '1234567890', 0.00, NULL, '2025-10-30 15:36:57', 'Cash on Delivery', 'Pending'),
(2, 0, 'Riza Shaikh', 'Pune', '1234567890', 2594.00, NULL, '2025-10-30 18:20:57', 'Cash on Delivery', 'Delivered'),
(3, 0, 'Riza Shaikh', 'Pune', '1234567890', 499.00, NULL, '2025-10-30 18:37:38', 'Cash on Delivery', 'Confirmed'),
(4, 0, 'Riza Shaikh', 'Pune', '1234567890', 900.00, NULL, '2025-10-31 17:32:45', 'Cash on Delivery', 'Pending'),
(5, 0, 'Riza Shaikh', 'pune', '1234567890', 299.00, NULL, '2025-11-18 16:41:27', 'Cash on Delivery', 'Pending'),
(6, 1, 'Riza Shaikh', 'pune', '1234567890', 450.00, NULL, '2025-11-18 16:45:26', 'Cash on Delivery', 'Cancelled'),
(7, 1, 'Riza Shaikh', 'pune', '1234567890', 399.00, NULL, '2025-11-18 16:59:26', 'Cash on Delivery', 'Cancelled'),
(8, 1, 'Riza Shaikh', 'pune', '1234567890', 299.00, NULL, '2025-11-18 17:16:22', 'Cash on Delivery', 'Delivered'),
(9, 5, 'Parshwnath Chikadul', 'Visharambag, Sangli', '78764532890', 299.00, NULL, '2025-11-20 18:43:26', 'Cash on Delivery', 'Pending'),
(10, 6, 'Yasin Shiakh', 'Miraj', '8736528914', 249.00, NULL, '2025-11-20 18:49:30', 'Cash on Delivery', 'Cancelled'),
(11, 4, 'Sayali Pawar', 'Mumbai', '9764738203', 129.00, NULL, '2025-11-20 18:50:51', 'Cash on Delivery', 'Delivered'),
(12, 4, 'Sayali Pawar', 'Mumbai', '9764738203', 698.00, NULL, '2025-11-20 18:51:42', 'Cash on Delivery', 'Pending'),
(13, 5, 'Parshwnath Chikadul', 'Sangli', '78764532890', 898.00, NULL, '2025-11-20 18:53:16', 'Cash on Delivery', 'Confirmed'),
(14, 4, 'kaali', 'apna ghr', '6307554979', 598.00, NULL, '2025-11-21 05:08:20', 'Cash on Delivery', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `price`) VALUES
(1, 2, NULL, NULL, 4, 399.00),
(2, 2, NULL, NULL, 2, 499.00),
(3, 3, NULL, NULL, 1, 499.00),
(4, 4, NULL, NULL, 2, 450.00),
(5, 5, NULL, NULL, 1, 299.00),
(6, 6, NULL, NULL, 1, 450.00),
(7, 7, NULL, NULL, 1, 399.00),
(8, 8, NULL, NULL, 1, 299.00),
(9, 9, NULL, NULL, 1, 299.00),
(10, 10, NULL, NULL, 1, 249.00),
(11, 11, NULL, NULL, 1, 129.00),
(12, 12, NULL, NULL, 2, 349.00),
(13, 13, NULL, NULL, 1, 499.00),
(14, 13, NULL, NULL, 1, 399.00),
(15, 14, NULL, NULL, 1, 399.00),
(16, 14, NULL, NULL, 1, 199.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `category_id`, `name`, `description`, `price`, `image`) VALUES
(1, 1, 'Peace Lily', 'Beautiful air-purifying indoor plant with white flowers.', 499.00, 'peace_lily.jpg'),
(2, 1, 'Snake Plant', 'Low-maintenance indoor plant that improves air quality.', 399.00, 'snake_plant.jpg'),
(3, 1, 'ZZ Plant', 'Glossy green leaves perfect for low light conditions.', 450.00, 'zz_plant.jpg'),
(4, 1, 'Areca Palm', 'Elegant indoor palm that adds a tropical touch.', 550.00, 'areca_palm.jpg'),
(5, 1, 'Money Plant', 'Popular indoor vine believed to bring prosperity.', 299.00, 'money_plant.jpg'),
(6, 2, 'Areca Palm', 'Tall outdoor plant that adds a lush tropical vibe.', 599.00, 'areca_palm_outdoor.jpg'),
(7, 2, 'Ficus Tree', 'Durable and fast-growing outdoor tree plant.', 699.00, 'ficus_tree.jpg'),
(8, 2, 'Hibiscus', 'Beautiful flowering shrub perfect for gardens.', 299.00, 'hibiscus.jpg'),
(9, 2, 'Croton', 'Colorful foliage plant that thrives in sunlight.', 350.00, 'croton.jpg'),
(10, 2, 'Jade Plant', 'Attractive outdoor succulent that brings luck.', 399.00, 'jade_plant.jpg'),
(11, 3, 'Rose', 'Classic red rose with mesmerizing fragrance.', 249.00, 'rose.jpg'),
(12, 3, 'Lily', 'Elegant white flowering plant for decoration.', 299.00, 'lily.jpg'),
(13, 3, 'Marigold', 'Bright yellow and orange flowers for festivals.', 199.00, 'marigold.jpg'),
(14, 3, 'Bougainvillea', 'Colorful flowering vine ideal for outdoor walls.', 349.00, 'bougainvillea.jpg'),
(15, 3, 'Jasmine', 'Fragrant white flowers with calming scent.', 279.00, 'jasmine.jpg'),
(16, 4, 'Aloe Vera', 'Medicinal succulent plant with healing properties.', 299.00, 'aloe_vera.jpg'),
(17, 4, 'Echeveria', 'Compact rosette-shaped succulent for home décor.', 349.00, 'echeveria.jpg'),
(18, 4, 'Haworthia', 'Mini succulent perfect for small pots and desks.', 250.00, 'haworthia.jpg'),
(19, 4, 'Cactus', 'Desert plant that stores water in its stem.', 199.00, 'cactus.jpg'),
(20, 4, 'Sedum', 'Low-maintenance succulent ideal for outdoor beds.', 270.00, 'sedum.jpg'),
(21, 5, 'Basil', 'Aromatic herb used in cooking and natural remedies.', 149.00, 'basil.jpg'),
(22, 5, 'Mint', 'Refreshing herb used in teas and drinks.', 129.00, 'mint.jpg'),
(23, 5, 'Coriander', 'Essential kitchen herb used in Indian dishes.', 99.00, 'coriander.jpg'),
(24, 5, 'Lemongrass', 'Fragrant herb with citrus aroma and medicinal uses.', 179.00, 'lemongrass.jpg'),
(25, 5, 'Thyme', 'Delicate herb with strong flavor for cooking.', 159.00, 'thyme.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `created_at`, `status`) VALUES
(1, 'riza', 'riza@gmail.com', '$2y$10$VogyVUszP5sIsu1OWH45wOX7pPJKej0VhJ1LiQaygp5/9avt55xHe', '2025-10-10 16:59:41', 'active'),
(4, 'Sayali', 'sayali@gmail.com', '$2y$10$EPcyAVUnndUDUDJe/uJQCe8C.Yxlp9IR7MtXsETK/Bk8f23tnXesa', '2025-11-20 18:40:54', 'active'),
(5, 'Parshw', 'parshw@gmail.com', '$2y$10$zNxnucWO.SVrvcPapMaMbewNlgZNcfMQsDQW1O4JOJo7ewDYZNzHO', '2025-11-20 18:42:03', 'active'),
(6, 'Yasin Shaikh', 'yasin@gmail.com', '$2y$10$yZIbrCrf/kNnp/2NrpmuIOMSLQaERNvARyrISdVpWYOyAlDyuhyfy', '2025-11-20 18:48:26', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
