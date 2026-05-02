-- Fashion Store Database Schema
-- Optimized for phpMyAdmin Import

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Create Database if not exists
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `fashion_store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `fashion_store`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `ID` INT AUTO_INCREMENT PRIMARY KEY,
    `FirstName` VARCHAR(50) NOT NULL,
    `LastName` VARCHAR(50) NOT NULL,
    `Email` VARCHAR(100) NOT NULL UNIQUE,
    `Password` VARCHAR(255) NOT NULL,
    `Role` ENUM('user', 'admin') DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `products`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
    `ProductID` INT AUTO_INCREMENT PRIMARY KEY,
    `Name` VARCHAR(100) NOT NULL,
    `Category` VARCHAR(50) NOT NULL,
    `Price` DECIMAL(10, 2) NOT NULL,
    `Stock` INT NOT NULL,
    `Image` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `orders`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
    `OrderID` INT AUTO_INCREMENT PRIMARY KEY,
    `UserID` INT,
    `TotalAmount` DECIMAL(10, 2) NOT NULL,
    `Status` ENUM('pending', 'paid', 'shipped', 'cancelled') DEFAULT 'pending',
    `PaymentMethod` VARCHAR(50),
    `TransactionID` VARCHAR(100),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`UserID`) REFERENCES `users`(`ID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `order_items`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
    `OrderItemID` INT AUTO_INCREMENT PRIMARY KEY,
    `OrderID` INT,
    `ProductID` INT,
    `Quantity` INT NOT NULL,
    `Price` DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (`OrderID`) REFERENCES `orders`(`OrderID`) ON DELETE CASCADE,
    FOREIGN KEY (`ProductID`) REFERENCES `products`(`ProductID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `comments`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `message` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Dumping data for table `products`
-- --------------------------------------------------------
INSERT INTO `products` (`Name`, `Category`, `Price`, `Stock`, `Image`) VALUES
('Floral Summer Dress', 'Clothes', 1500.00, 10, 'images/dress1.jpg'),
('Leather Handbag', 'Bags', 2500.00, 5, 'bag1.jpg'),
('Canvas Sneakers', 'Shoes', 1800.00, 15, 'shoes1.jpg'),
('Matte Lipstick', 'Cosmetics', 800.00, 20, 'lipstick1.jpg');

-- Dumping an admin user (Password: admin123)
INSERT INTO `users` (`FirstName`, `LastName`, `Email`, `Password`, `Role`) VALUES
('Admin', 'User', 'admin@fashionstore.com', '$2y$10$vFB0Bjd6tP51yKDOqD7e1.pBcR5zSVdzt4rGLw/HzdN1GlggzrZF2', 'admin');



COMMIT;

