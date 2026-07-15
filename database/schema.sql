-- DB Setup
CREATE DATABASE IF NOT EXISTS `pizzabug_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `pizzabug_db`;

-- --------------------------------------------------------

-- Admin table
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default admin (admin / password)
INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$01JOsct3xm8J6w3H/LjpZ.Kk/9X/EbxS30YSd/gxQckeia2ybg0my');

-- --------------------------------------------------------

-- Pizzas table
DROP TABLE IF EXISTS `pizzas`;
CREATE TABLE `pizzas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `price_small` DECIMAL(10,2) NOT NULL,
  `price_medium` DECIMAL(10,2) NOT NULL,
  `price_large` DECIMAL(10,2) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `is_available` TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed initial pizzas
INSERT INTO `pizzas` (`id`, `name`, `description`, `price_small`, `price_medium`, `price_large`, `image`, `is_available`) VALUES
(1, 'Margherita', 'Classic pizza with house-made tomato sauce, loaded with melted mozzarella cheese and a sprinkle of aromatic oregano.', 350.00, 490.00, 620.00, 'images/margherita.png', 1),
(2, 'BBQ Chicken', 'Grilled chicken cubes tossed in smoky BBQ sauce, paired with crunchy capsicum, onions, and sweet corn over gooey mozzarella.', 450.00, 650.00, 820.00, 'images/bbq_chicken.png', 1),
(3, 'Naga Chicken', 'A spicy kick featuring shredded chicken, sliced jalapenos, and red paprika infused with aromatic, fiery Naga chili paste.', 480.00, 680.00, 850.00, 'images/naga_chicken.png', 1),
(4, 'Beef Pepperoni', 'A classic favorite loaded with generous slices of beef pepperoni, sliced black olives, and mushrooms on a savory marinara base.', 520.00, 750.00, 940.00, 'images/beef_pepperoni.png', 1),
(5, 'Four Seasons', 'A perfect mix of chicken sausages, garlic-sauteed mushrooms, black olives, sweet corn, and colorful bell peppers.', 460.00, 660.00, 840.00, 'images/four_seasons.png', 1),
(6, 'Veggie Feast', 'A fresh combination of green capsicum, mushrooms, sweet corn, diced onions, black olives, and juicy tomatoes.', 380.00, 540.00, 680.00, 'images/veggie_feast.png', 1);

-- --------------------------------------------------------

-- Customers table
DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Orders table
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `table_number` VARCHAR(10) NOT NULL,
  `order_time` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_price` DECIMAL(10,2) NOT NULL,
  `status` ENUM('Pending', 'Preparing', 'Served', 'Completed') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Order details (items)
DROP TABLE IF EXISTS `order_details`;
CREATE TABLE `order_details` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `pizza_id` INT NOT NULL,
  `size` ENUM('Small', 'Medium', 'Large') NOT NULL,
  `quantity` INT NOT NULL,
  `unit_price` DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pizza` FOREIGN KEY (`pizza_id`) REFERENCES `pizzas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
