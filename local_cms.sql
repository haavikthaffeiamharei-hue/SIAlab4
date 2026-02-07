-- phpMyAdmin SQL Dump
-- Database: local_cms

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `local_cms`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `local_cms`;

-- --------------------------------------------------------
-- USERS
-- --------------------------------------------------------
CREATE TABLE `users` (
  `user_id` INT(3) NOT NULL AUTO_INCREMENT,
  `user_name` VARCHAR(255) NOT NULL,
  `user_password` VARCHAR(255) NOT NULL,
  `user_firstname` VARCHAR(255) NOT NULL,
  `user_lastname` VARCHAR(255) NOT NULL,
  `user_email` VARCHAR(255) NOT NULL,
  `user_image` TEXT NOT NULL,
  `user_role` VARCHAR(255) NOT NULL,
  `randSalt` VARCHAR(255) NOT NULL DEFAULT '$2y$10$iusesomecrazystrings22',
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` VALUES
(1, 'root', 'toor', 'Oussama', 'Bensaid', 'root@localhost.local', '', 'Admin', ''),
(3, 'walidb', '123456', 'Walid', 'Bensaid', 'walid.bensaid@gmail.com', '', 'Admin', '$2y$10$iusesomecrazystrings22');

-- --------------------------------------------------------
-- CATEGORIES
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `cat_id` INT(3) NOT NULL AUTO_INCREMENT,
  `cat_title` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` VALUES
(11, '.NET'),
(12, 'C#'),
(14, 'C++'),
(15, 'C'),
(16, 'SQL'),
(23, 'Javascript');

-- --------------------------------------------------------
-- POSTS
-- --------------------------------------------------------
CREATE TABLE `posts` (
  `post_id` INT(3) NOT NULL AUTO_INCREMENT,
  `post_category_id` INT(3) NOT NULL,
  `post_title` VARCHAR(255) NOT NULL,
  `post_author` VARCHAR(255) NOT NULL,
  `post_date` DATE NOT NULL,
  `post_image` TEXT NOT NULL,
  `post_content` TEXT NOT NULL,
  `post_tags` VARCHAR(255) NOT NULL,
  `post_comment_count` INT(11) NOT NULL,
  `post_status` VARCHAR(255) NOT NULL DEFAULT 'draft',
  PRIMARY KEY (`post_id`),
  CONSTRAINT `posts_fk_category`
    FOREIGN KEY (`post_category_id`) REFERENCES `categories` (`cat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `posts` VALUES
(4, 11, 'Mastering Shopify Theme Development', 'Oussama Bensaid', '2017-03-23', 'sunrise-arch-900x300.jpg',
'<p>In this Section, I have tried to show some of Shopify basic things...</p>', 'Shopify, Javascript, OOP', 3, 'Published'),
(5, 11, 'Shopify Developer Course', 'Oussama Bensaid', '2016-03-23', 'sunrise-arch-900x300.jpg',
'<p>Say goodbye to <strong>camera limitations</strong>...</p>', 'Python', 0, 'Published'),
(6, 12, 'Perfectly Clear Video', 'Oussama Bensaid', '2017-03-23', 'winter-mountains-900x300-q60.jpg',
'<p>Say goodbye to camera limitations and bad lighting...</p>', 'Video, C#', 0, 'Published');

-- --------------------------------------------------------
-- COMMENTS
-- --------------------------------------------------------
CREATE TABLE `comments` (
  `comment_id` INT(3) NOT NULL AUTO_INCREMENT,
  `comment_post_id` INT(3) NOT NULL,
  `comment_author` VARCHAR(255) NOT NULL,
  `comment_email` VARCHAR(255) NOT NULL,
  `comment_content` TEXT NOT NULL,
  `comment_status` VARCHAR(255) NOT NULL,
  `comment_date` DATE NOT NULL,
  PRIMARY KEY (`comment_id`),
  CONSTRAINT `comments_fk_post`
    FOREIGN KEY (`comment_post_id`) REFERENCES `posts` (`post_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `comments` VALUES
(10, 4, 'Laila', 'laila@gmail.com', 'Thank you', 'Approved', '2023-03-13'),
(11, 4, 'Suleyman', 'suleyman@gmail.com', 'Thanks', 'Approved', '2023-03-13');

-- --------------------------------------------------------
-- PRODUCTS
-- --------------------------------------------------------
CREATE TABLE `products` (
  `product_id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stock_quantity` SMALLINT(6) NOT NULL DEFAULT 0,
  `status` VARCHAR(50) NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- ORDERS
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `order_id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(3),
  `total_amount` DECIMAL(10,2) NOT NULL,
  `customer_name` VARCHAR(255),
  `customer_email` VARCHAR(255),
  `customer_phone` VARCHAR(20),
  `order_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` VARCHAR(50) NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`order_id`),
  CONSTRAINT `orders_fk_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- ORDER ITEMS
-- --------------------------------------------------------
CREATE TABLE `order_items` (
  `order_item_id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `product_id` INT(11) NOT NULL,
  `quantity` SMALLINT(6) NOT NULL DEFAULT 1,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`order_item_id`),
  CONSTRAINT `order_items_fk_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  CONSTRAINT `order_items_fk_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
