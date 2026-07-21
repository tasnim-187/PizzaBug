-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2026 at 04:30 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pizzabug_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$01JOsct3xm8J6w3H/LjpZ.Kk/9X/EbxS30YSd/gxQckeia2ybg0my');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `email`, `password`, `created_at`) VALUES
(1, 'demo@gmail.com', '$2y$10$08Cm./PMSO.YZEgnlIf/nuoess2d6Dr/HE1xGHfKmw.hEC5qcHONq', '2026-07-10 17:54:08');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `table_number` varchar(10) NOT NULL,
  `order_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('Pending','Preparing','Served','Completed') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `table_number`, `order_time`, `total_price`, `status`) VALUES
(1, '2', '2026-06-17 15:31:53', 37.98, 'Completed'),
(2, '5', '2026-06-17 15:45:55', 1614.99, 'Completed'),
(3, '5', '2026-07-10 17:51:22', 1860.00, 'Completed'),
(4, '10', '2026-07-10 17:56:26', 4290.00, 'Completed'),
(5, '10', '2026-07-11 07:17:21', 2140.00, 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `pizza_id` int(11) NOT NULL,
  `size` enum('Small','Medium','Large') NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `pizza_id`, `size`, `quantity`, `unit_price`) VALUES
(5, 3, 6, 'Small', 1, 380.00),
(6, 3, 2, 'Large', 1, 820.00),
(7, 3, 5, 'Medium', 1, 660.00),
(8, 4, 5, 'Medium', 2, 660.00),
(9, 4, 6, 'Medium', 2, 540.00),
(10, 4, 4, 'Medium', 1, 750.00),
(11, 4, 1, 'Medium', 1, 490.00),
(12, 4, 2, 'Medium', 1, 650.00),
(13, 5, 6, 'Medium', 1, 540.00),
(14, 5, 5, 'Medium', 1, 660.00),
(15, 5, 4, 'Large', 1, 940.00);

-- --------------------------------------------------------

--
-- Table structure for table `pizzas`
--

CREATE TABLE `pizzas` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price_small` decimal(10,2) NOT NULL,
  `price_medium` decimal(10,2) NOT NULL,
  `price_large` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pizzas`
--

INSERT INTO `pizzas` (`id`, `name`, `description`, `price_small`, `price_medium`, `price_large`, `image`, `is_available`) VALUES
(1, 'Margherita', 'Classic pizza with house-made tomato sauce, loaded with melted mozzarella cheese and a sprinkle of aromatic oregano.', 350.00, 490.00, 620.00, 'images/margherita.png', 1),
(2, 'BBQ Chicken', 'Grilled chicken cubes tossed in smoky BBQ sauce, paired with crunchy capsicum, onions, and sweet corn over gooey mozzarella.', 450.00, 650.00, 820.00, 'images/bbq_chicken.png', 1),
(3, 'Naga Chicken', 'A spicy kick featuring shredded chicken, sliced jalapenos, and red paprika infused with aromatic, fiery Naga chili paste.', 480.00, 680.00, 850.00, 'images/naga_chicken.png', 1),
(4, 'Beef Pepperoni', 'A classic favorite loaded with generous slices of beef pepperoni, sliced black olives, and mushrooms on a savory marinara base.', 520.00, 750.00, 940.00, 'images/beef_pepperoni.png', 1),
(5, 'Four Seasons', 'A perfect mix of chicken sausages, garlic-sauteed mushrooms, black olives, sweet corn, and colorful bell peppers.', 460.00, 660.00, 840.00, 'images/four_seasons.png', 1),
(6, 'Veggie Feast', 'A fresh combination of green capsicum, mushrooms, sweet corn, diced onions, black olives, and juicy tomatoes.', 380.00, 540.00, 680.00, 'images/veggie_feast.png', 1),
(10, 'Yo Yo', 'Classic pizza with house-made tomato sauce, loaded with melted mozzarella cheese and a sprinkle of aromatic oregano.', 540.00, 850.00, 1200.00, 'uploads/pizza_6a513512ea8b51.76943890.jpg', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order` (`order_id`),
  ADD KEY `fk_pizza` (`pizza_id`);

--
-- Indexes for table `pizzas`
--
ALTER TABLE `pizzas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pizzas`
--
ALTER TABLE `pizzas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `fk_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_pizza` FOREIGN KEY (`pizza_id`) REFERENCES `pizzas` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
