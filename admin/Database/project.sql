-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 03, 2026 at 02:33 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `admin_id` int NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `admin_email` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `admin_password` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'neel', 'neelchandra06@gmail.com', 'Neel1234@'),
(2, 'kush', 'kush9913@gmail.com', 'Kush1234@');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
CREATE TABLE IF NOT EXISTS `category` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `category_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

------------------------------------------------------------

--
-- Table Structure for table 'order tracking'
--

CREATE TABLE IF NOT EXISTS `order_tracking` (
        `tracking_id`    INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `order_id`       INT NOT NULL,
        `customer_id`    INT NOT NULL,
        `status`         ENUM('Placed','Confirmed','Packed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Placed',
        `status_message` VARCHAR(255) NOT NULL DEFAULT '',
        `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (`order_id`), INDEX (`customer_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

---------------------------------------------------------------

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_id`, `category_name`) VALUES
(1, 'sofa'),
(2, 'stool'),
(3, 'diningTable'),
(4, 'bed'),
(5, 'WardDrope');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

DROP TABLE IF EXISTS `city`;
CREATE TABLE IF NOT EXISTS `city` (
  `city_id` int NOT NULL AUTO_INCREMENT,
  `city_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `state_id` int NOT NULL,
  PRIMARY KEY (`city_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`city_id`, `city_name`, `state_id`) VALUES
(1, 'Ahmedabad', 1),
(2, 'Surat', 1),
(3, 'Vadodara', 1),
(4, 'Mumbai', 3),
(5, 'Pune', 3),
(6, 'New Delhi', 2),
(7, 'Mandoli', 2);

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

DROP TABLE IF EXISTS `country`;
CREATE TABLE IF NOT EXISTS `country` (
  `country_id` int NOT NULL AUTO_INCREMENT,
  `country_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`country_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`country_id`, `country_name`) VALUES
(1, 'india');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
CREATE TABLE IF NOT EXISTS `customer` (
  `customer_id` int NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `customer_email` varchar(25) COLLATE utf8mb4_general_ci NOT NULL,
  `customer_mobileno` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `customer_address` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `pincode` int NOT NULL,
  `city_id` int NOT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `customer_name`, `customer_email`, `customer_mobileno`, `customer_address`, `pincode`, `city_id`) VALUES
(1, 'Ramesh Kumar', 'ramesh.kumar@example.com', '+919876543210', '12/1 Gandhi Nagar', 110001, 1),
(2, 'Priya Patel', 'priya.patel@example.com', '+919012345678', '45/2 Nehru Road', 400001, 2),
(3, 'Amit Singh', 'amit.singh@example.com', '+918765432109', '78/3 Rajput Lane', 600001, 3),
(4, 'Deepak Sharma', 'deepak.sharma@example.com', '+917890123456', '91/4 Patel Street', 700001, 1),
(5, 'Anjali Gupta', 'anjali.gupta@example.com', '+916543210987', '34/5 Khan Market', 800001, 2),
(6, 'Sandeep Verma', 'sandeep.verma@example.com', '+915432109876', '67/6 Reddy Avenue', 900001, 3),
(7, 'Meera Reddy', 'meera.reddy@example.com', '+914321098765', '23/7 Desai Colony', 110002, 1),
(8, 'Arun Kumar', 'arun.kumar@example.com', '+913210987654', '56/8 Roy Street', 400002, 2),
(9, 'Sunita Singh', 'sunita.singh@example.com', '+912109876543', '89/9 Raja Park', 600002, 3),
(10, 'Vikram Yadav', 'vikram.yadav@example.com', '+911098765432', '12/10 Gandhi Nagar', 700002, 1),
(11, 'Divya Shah', 'divya.shah@example.com', '+919876543210', '45/11 Nehru Road', 800002, 2),
(12, 'Rajesh Iyer', 'rajesh.iyer@example.com', '+919012345678', '78/12 Rajput Lane', 900002, 3),
(13, 'Kavita Devi', 'kavita.devi@example.com', '+918765432109', '91/13 Patel Street', 110003, 1),
(14, 'Sanjay Sharma', 'sanjay.sharma@example.com', '+917890123456', '34/14 Khan Market', 400003, 2),
(15, 'Rani Sinha', 'rani.sinha@example.com', '+916543210987', '67/15 Reddy Avenue', 600003, 3),
(16, 'Vivek Patel', 'vivek.patel@example.com', '+915432109876', '23/16 Desai Colony', 700003, 1),
(17, 'Neha Verma', 'neha.verma@example.com', '+914321098765', '56/17 Roy Street', 800003, 2),
(18, 'Ajay Gupta', 'ajay.gupta@example.com', '+913210987654', '89/18 Raja Park', 900003, 3),
(19, 'Pooja Yadav', 'pooja.yadav@example.com', '+911098765432', '12/19 Gandhi Nagar', 110004, 1),
(20, 'Rohit Shah', 'rohit.shah@example.com', '+919876543210', '45/20 Nehru Road', 400004, 2),
(21, 'Neha Sharma', 'neha.sharma@example.com', '+918765432109', '78/21 Rajput Lane', 500001, 3),
(22, 'Aakash Singh', 'aakash.singh@example.com', '+917890123456', '91/22 Patel Street', 600001, 1),
(23, 'Manish Gupta', 'manish.gupta@example.com', '+916543210987', '34/23 Khan Market', 700001, 2),
(24, 'Priyanka Patel', 'priyanka.patel@example.co', '+915432109876', '67/24 Reddy Avenue', 800001, 3),
(25, 'Rahul Verma', 'rahul.verma@example.com', '+914321098765', '23/25 Desai Colony', 900001, 1),
(26, 'Ananya Mishra', 'ananya.mishra@example.com', '+913210987654', '56/26 Roy Street', 100001, 2),
(27, 'Vikas Singh', 'vikas.singh@example.com', '+912109876543', '89/27 Raja Park', 200001, 3),
(28, 'Shivani Gupta', 'shivani.gupta@example.com', '+911098765432', '12/28 Gandhi Nagar', 300001, 1),
(29, 'deepak', 'deepak12@gmail.com', '3584614487', 'E-222 krupa soc. sarkhej', 380015, 0),
(30, 'darshit', 'darshit@gmail.com', '7854218955', 'E-120 himmat society setelite', 380012, 0),
(31, 'darshit', 'darshit@gmail.com', '7854218955', 'E-120 himmat society setelite', 380012, 0),
(32, 'rohan', 'rohan@gmail.com', '7854215685', 'A-12 gloria society setelite', 380012, 0),
(33, 'rohan', 'rohan@gmail.com', '7854215685', 'A-12 gloria society setelite', 380012, 0),
(34, 'rohan', 'rohan@gmail.com', '7854215685', 'A-12 gloria society setelite', 380012, 0),
(35, 'vikram', 'vikram@gmail.com', '9998647885', 'A-12 jignasha society', 380078, 0),
(36, 'kush', 'kush12@gmail.com', '9825746112', 'j-1 prakashpark society jivraj park ahmedabad', 380021, 0);

-- --------------------------------------------------------

--
-- Table structure for table `customization`
--

DROP TABLE IF EXISTS `customization`;
CREATE TABLE IF NOT EXISTS `customization` (
  `customization_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `customization_size` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `customization_color` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `customization_date` date NOT NULL,
  PRIMARY KEY (`customization_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customization`
--

INSERT INTO `customization` (`customization_id`, `product_id`, `customer_id`, `customization_size`, `customization_color`, `customization_date`) VALUES
(1, 2, 36, 'H 38 x W 24 x D 38', 'red', '2024-03-20'),
(2, 2, 36, 'large', 'green', '2024-03-26'),
(3, 2, 36, 'medium', 'red', '2024-04-21'),
(4, 4, 36, 'small', 'green', '2024-04-21');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
CREATE TABLE IF NOT EXISTS `feedback` (
  `feedback_id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `feedback_description` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `feedback_date` date NOT NULL,
  PRIMARY KEY (`feedback_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `product_id`, `feedback_description`, `feedback_date`) VALUES
(1, 2, 'nice chair', '2024-03-17'),
(2, 4, 'nice quality ', '2024-04-21'),
(3, 2, 'comfortable chair ', '2024-04-23');

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

DROP TABLE IF EXISTS `invoice`;
CREATE TABLE IF NOT EXISTS `invoice` (
  `invoice_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `payment_id` int NOT NULL,
  `amount` int NOT NULL,
  PRIMARY KEY (`invoice_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `liked_pro`
--

DROP TABLE IF EXISTS `liked_pro`;
CREATE TABLE IF NOT EXISTS `liked_pro` (
  `like_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL DEFAULT 0,
  `product_id` int NOT NULL,
  PRIMARY KEY (`like_id`),
  UNIQUE KEY `uq_user_product` (`user_id`,`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- (No default wishlist rows — each user's wishlist starts empty)

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int NOT NULL,
  `order_date` date NOT NULL,
  `order_price` int NOT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=123 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `order_date`, `order_price`) VALUES
(1, 25, '2024-02-26', 33775),
(2, 26, '2024-02-26', 16887),
(3, 27, '2024-02-29', 16875),
(4, 28, '2024-02-29', 16875),
(5, 29, '2024-03-03', 50625),
(6, 30, '2024-03-03', 9000),
(7, 31, '2024-03-03', 9000),
(11, 35, '2024-03-03', 8438),
(12, 36, '2024-03-03', 17438),
(13, 1, '2024-03-17', 5625),
(14, 1, '2024-03-17', 6750),
(15, 1, '2024-03-17', 6750),
(16, 1, '2024-03-17', 5625),
(17, 1, '2024-03-17', 7875),
(18, 1, '2024-03-19', 6750),
(19, 1, '2024-03-20', 5625),
(20, 1, '2024-03-26', 5625),
(21, 1, '2024-04-21', 5625),
(22, 1, '2024-04-21', 6750),
(23, 1, '2024-04-21', 5625),
(24, 1, '2024-04-21', 6750),
(25, 1, '2024-04-21', 6750),
(26, 1, '2024-04-21', 6750),
(27, 1, '2024-04-21', 6750),
(28, 1, '2024-04-21', 6750),
(29, 1, '2024-04-21', 6750),
(30, 1, '2024-04-21', 6750),
(31, 1, '2024-04-21', 6750),
(32, 1, '2024-04-21', 6750),
(33, 1, '2024-04-21', 9000),
(34, 1, '2024-04-21', 9000),
(35, 1, '2024-04-21', 9000),
(36, 1, '2024-04-21', 9000),
(37, 1, '2024-04-21', 9000),
(38, 1, '2024-04-21', 9000),
(39, 1, '2024-04-21', 9000),
(40, 1, '2024-04-21', 9000),
(41, 1, '2024-04-21', 9000),
(42, 1, '2024-04-21', 9000),
(43, 1, '2024-04-21', 9000),
(44, 1, '2024-04-21', 5625),
(45, 1, '2024-04-22', 6750),
(46, 1, '2024-04-22', 6750),
(47, 1, '2024-04-22', 6750),
(48, 1, '2024-04-22', 6750),
(49, 1, '2024-04-23', 8438),
(50, 1, '2024-04-23', 8438),
(51, 1, '2024-04-23', 8438),
(52, 1, '2024-04-23', 8438),
(53, 1, '2024-04-23', 8438),
(54, 1, '2024-04-23', 8438),
(55, 1, '2024-04-23', 8438),
(56, 1, '2024-04-23', 8438),
(57, 1, '2024-04-23', 8438),
(58, 1, '2024-04-23', 8438),
(59, 1, '2024-04-23', 8438),
(60, 1, '2024-04-23', 8438),
(61, 1, '2024-04-23', 8438),
(62, 1, '2024-04-23', 8438),
(63, 1, '2024-04-23', 8438),
(64, 1, '2024-04-23', 8438),
(65, 1, '2024-04-23', 8438),
(66, 1, '2024-04-23', 8438),
(67, 1, '2024-04-23', 8438),
(68, 1, '2024-04-23', 8438),
(69, 1, '2024-04-23', 8438),
(70, 1, '2024-04-23', 8438),
(71, 1, '2024-04-23', 8438),
(72, 1, '2024-04-23', 5625),
(73, 1, '2024-04-23', 5625),
(74, 1, '2024-04-23', 5625),
(75, 1, '2024-04-23', 5625),
(76, 1, '2024-04-23', 5625),
(77, 1, '2024-04-23', 5625),
(78, 1, '2024-04-23', 5625),
(79, 1, '2024-04-23', 5625),
(80, 1, '2024-04-23', 5625),
(81, 1, '2024-04-23', 5625),
(82, 1, '2024-04-23', 5625),
(83, 1, '2024-04-23', 9000),
(84, 1, '2024-04-23', 9000),
(85, 1, '2024-04-23', 9000),
(86, 1, '2024-04-23', 5625),
(87, 1, '2024-04-23', 5625),
(88, 1, '2024-04-23', 5625),
(89, 1, '2024-04-23', 5625),
(90, 1, '2024-04-23', 15750),
(91, 1, '2024-04-23', 15750),
(92, 1, '2024-04-23', 15750),
(93, 1, '2024-04-23', 15750),
(94, 1, '2024-04-23', 5625),
(95, 1, '2024-04-23', 5625),
(96, 1, '2024-04-23', 5625),
(97, 1, '2024-04-23', 5625),
(98, 1, '2024-04-23', 5625),
(99, 1, '2024-04-23', 5625),
(100, 1, '2024-04-23', 5625),
(101, 1, '2024-04-23', 5625),
(102, 1, '2024-04-23', 5625),
(103, 1, '2024-04-23', 5625),
(104, 1, '2024-04-23', 5625),
(105, 1, '2024-04-23', 5625),
(106, 1, '2024-04-23', 5625),
(107, 1, '2024-04-23', 5625),
(108, 1, '2024-04-23', 5625),
(109, 1, '2024-04-23', 36563),
(110, 1, '2024-04-23', 36563),
(111, 1, '2024-04-23', 36563),
(112, 1, '2024-04-23', 36563),
(113, 1, '2024-04-23', 36563),
(114, 1, '2024-04-23', 36563),
(115, 1, '2024-04-23', 36563),
(116, 1, '2024-04-23', 36563),
(117, 1, '2024-04-23', 36563),
(118, 1, '2024-04-23', 36563),
(119, 1, '2024-04-23', 36563),
(120, 1, '2024-04-23', 36563),
(121, 1, '2024-04-23', 36563),
(122, 1, '2024-04-23', 10688);

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
CREATE TABLE IF NOT EXISTS `order_details` (
  `product_id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_quantity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`product_id`, `order_id`, `product_quantity`) VALUES
(2, 1, 1),
(5, 1, 1),
(5, 2, 1),
(2, 3, 1),
(2, 4, 1),
(2, 5, 1),
(4, 5, 1),
(1, 5, 1),
(5, 1, 1),
(5, 2, 1),
(10, 2, 1),
(5, 3, 1),
(10, 3, 1),
(5, 4, 1),
(10, 4, 1),
(9, 5, 1),
(9, 6, 1),
(5, 6, 1);

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
CREATE TABLE IF NOT EXISTS `payment` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `payment_date` date NOT NULL,
  `payment_mode` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`payment_id`)
) ENGINE=InnoDB AUTO_INCREMENT=109 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`payment_id`, `order_id`, `customer_id`, `payment_date`, `payment_mode`) VALUES
(1, 0, 1, '2024-02-17', 'Razorpay'),
(2, 0, 1, '2024-03-17', 'Razorpay'),
(3, 0, 1, '2024-03-17', 'Razorpay'),
(4, 0, 1, '2024-03-19', 'Razorpay'),
(5, 0, 1, '2024-03-20', 'Razorpay'),
(6, 0, 1, '2024-03-26', 'Razorpay'),
(7, 0, 1, '2024-04-21', 'Razorpay'),
(8, 0, 1, '2024-04-21', 'Razorpay'),
(9, 0, 1, '2024-04-21', 'Razorpay'),
(10, 0, 1, '2024-04-21', 'Razorpay'),
(11, 0, 1, '2024-04-21', 'Razorpay'),
(12, 0, 1, '2024-04-21', 'Razorpay'),
(13, 0, 1, '2024-04-21', 'Razorpay'),
(14, 0, 1, '2024-04-21', 'Razorpay'),
(15, 0, 1, '2024-04-21', 'Razorpay'),
(16, 0, 1, '2024-04-21', 'Razorpay'),
(17, 0, 1, '2024-04-21', 'Razorpay'),
(18, 0, 1, '2024-04-21', 'Razorpay'),
(19, 0, 1, '2024-04-21', 'Razorpay'),
(20, 0, 1, '2024-04-21', 'Razorpay'),
(21, 0, 1, '2024-04-21', 'Razorpay'),
(22, 0, 1, '2024-04-21', 'Razorpay'),
(23, 0, 1, '2024-04-21', 'Razorpay'),
(24, 0, 1, '2024-04-21', 'Razorpay'),
(25, 0, 1, '2024-04-21', 'Razorpay'),
(26, 0, 1, '2024-04-21', 'Razorpay'),
(27, 0, 1, '2024-04-21', 'Razorpay'),
(28, 0, 1, '2024-04-21', 'Razorpay'),
(29, 0, 1, '2024-04-21', 'Razorpay'),
(30, 0, 1, '2024-04-21', 'Razorpay'),
(31, 0, 1, '2024-04-22', 'Razorpay'),
(32, 0, 1, '2024-04-22', 'Razorpay'),
(33, 0, 1, '2024-04-22', 'Razorpay'),
(34, 0, 1, '2024-04-22', 'Razorpay'),
(35, 0, 1, '2024-04-23', 'Razorpay'),
(36, 0, 1, '2024-04-23', 'Razorpay'),
(37, 0, 1, '2024-04-23', 'Razorpay'),
(38, 0, 1, '2024-04-23', 'Razorpay'),
(39, 0, 1, '2024-04-23', 'Razorpay'),
(40, 0, 1, '2024-04-23', 'Razorpay'),
(41, 0, 1, '2024-04-23', 'Razorpay'),
(42, 0, 1, '2024-04-23', 'Razorpay'),
(43, 0, 1, '2024-04-23', 'Razorpay'),
(44, 0, 1, '2024-04-23', 'Razorpay'),
(45, 0, 1, '2024-04-23', 'Razorpay'),
(46, 0, 1, '2024-04-23', 'Razorpay'),
(47, 0, 1, '2024-04-23', 'Razorpay'),
(48, 0, 1, '2024-04-23', 'Razorpay'),
(49, 0, 1, '2024-04-23', 'Razorpay'),
(50, 0, 1, '2024-04-23', 'Razorpay'),
(51, 0, 1, '2024-04-23', 'Razorpay'),
(52, 0, 1, '2024-04-23', 'Razorpay'),
(53, 0, 1, '2024-04-23', 'Razorpay'),
(54, 0, 1, '2024-04-23', 'Razorpay'),
(55, 0, 1, '2024-04-23', 'Razorpay'),
(56, 0, 1, '2024-04-23', 'Razorpay'),
(57, 0, 1, '2024-04-23', 'Razorpay'),
(58, 0, 1, '2024-04-23', 'Razorpay'),
(59, 0, 1, '2024-04-23', 'Razorpay'),
(60, 0, 1, '2024-04-23', 'Razorpay'),
(61, 0, 1, '2024-04-23', 'Razorpay'),
(62, 0, 1, '2024-04-23', 'Razorpay'),
(63, 0, 1, '2024-04-23', 'Razorpay'),
(64, 0, 1, '2024-04-23', 'Razorpay'),
(65, 0, 1, '2024-04-23', 'Razorpay'),
(66, 0, 1, '2024-04-23', 'Razorpay'),
(67, 0, 1, '2024-04-23', 'Razorpay'),
(68, 0, 1, '2024-04-23', 'Razorpay'),
(69, 0, 1, '2024-04-23', 'Razorpay'),
(70, 0, 1, '2024-04-23', 'Razorpay'),
(71, 0, 1, '2024-04-23', 'Razorpay'),
(72, 0, 1, '2024-04-23', 'Razorpay'),
(73, 0, 1, '2024-04-23', 'Razorpay'),
(74, 0, 1, '2024-04-23', 'Razorpay'),
(75, 0, 1, '2024-04-23', 'Razorpay'),
(76, 0, 1, '2024-04-23', 'Razorpay'),
(77, 0, 1, '2024-04-23', 'Razorpay'),
(78, 0, 1, '2024-04-23', 'Razorpay'),
(79, 0, 1, '2024-04-23', 'Razorpay'),
(80, 0, 1, '2024-04-23', 'Razorpay'),
(81, 0, 1, '2024-04-23', 'Razorpay'),
(82, 0, 1, '2024-04-23', 'Razorpay'),
(83, 0, 1, '2024-04-23', 'Razorpay'),
(84, 0, 1, '2024-04-23', 'Razorpay'),
(85, 0, 1, '2024-04-23', 'Razorpay'),
(86, 0, 1, '2024-04-23', 'Razorpay'),
(87, 0, 1, '2024-04-23', 'Razorpay'),
(88, 0, 1, '2024-04-23', 'Razorpay'),
(89, 0, 1, '2024-04-23', 'Razorpay'),
(90, 0, 1, '2024-04-23', 'Razorpay'),
(91, 0, 1, '2024-04-23', 'Razorpay'),
(92, 0, 1, '2024-04-23', 'Razorpay'),
(93, 0, 1, '2024-04-23', 'Razorpay'),
(94, 0, 1, '2024-04-23', 'Razorpay'),
(95, 0, 1, '2024-04-23', 'Razorpay'),
(96, 0, 1, '2024-04-23', 'Razorpay'),
(97, 0, 1, '2024-04-23', 'Razorpay'),
(98, 0, 1, '2024-04-23', 'Razorpay'),
(99, 0, 1, '2024-04-23', 'Razorpay'),
(100, 0, 1, '2024-04-23', 'Razorpay'),
(101, 0, 1, '2024-04-23', 'Razorpay'),
(102, 0, 1, '2024-04-23', 'Razorpay'),
(103, 0, 1, '2024-04-23', 'Razorpay'),
(104, 0, 1, '2024-04-23', 'Razorpay'),
(105, 0, 1, '2024-04-23', 'Razorpay'),
(106, 0, 1, '2024-04-23', 'Razorpay'),
(107, 0, 1, '2024-04-23', 'Razorpay'),
(108, 0, 1, '2024-04-23', 'Razorpay');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
CREATE TABLE IF NOT EXISTS `product` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `product_size` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `product_quantity` int NOT NULL,
  `category_id` int NOT NULL,
  `product_price` int NOT NULL,
  `Brand` varchar(30) COLLATE utf8mb4_general_ci NOT NULL,
  `Material` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `Weight` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `Roomtype` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `Warranty` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `Assembly` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `pro_description` varchar(1000) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`product_id`, `product_name`, `product_size`, `product_quantity`, `category_id`, `product_price`, `Brand`, `Material`, `Weight`, `Roomtype`, `Warranty`, `Assembly`, `pro_description`) VALUES
(1, 'sleeksofa', 'H 81 x W 191 x D 84', 1, 1, 8000, 'Trevi Furniture', 'Velvet Fabric', '38 KG', 'Living Room', '24 Months\'', 'Carpenter ', 'The Royal Comfort Sofa: Wrapped in plush velvet, it exudes luxury. Its deep blue hue adds elegance to any room. Sink into its soft cushions for ultimate relaxation. Sturdy wooden frame ensures durability. Sleek design with tapered legs for a modern touch. Perfect for both lounging and entertaining guests. Elevate your living space with timeless sophistication.'),
(2, ' SleekCabinet  ', 'H 89 x W 76 x D 71', 1, 1, 5000, 'Brownline Interio', 'Velvet Fabric', '17 KG', 'Living Room', '12 Months\'', 'Carpenter ', 'Indulge in the luxurious feel of premium fabrics and expertly crafted frames, offering unparalleled support and durability.\r\nFrom sleek minimalist designs to plush, inviting styles, our range caters to diverse tastes and interior preferences.\r\nCreate a focal point in your room with our statement sofas, featuring striking details and impeccable craftsmanship.\r\nWhether you prefer classic neutrals or bold, vibrant hues, our extensive selection ensures there\'s a sofa to complement any décor scheme.'),
(3, 'CozyChair  ', 'H 42 x W 30 x D 30', 1, 2, 14000, 'Dreamzz Furniture', 'Fabric', '10 KG', 'Living Room', '12 Months\'', 'Carpenter ', 'Introducing our exquisite collection of chairs, meticulously curated to elevate your living spaces with unparalleled comfort and style. Crafted from the finest materials, each chair boasts timeless design elements fused with modern sensibilities, ensuring both aesthetic appeal and durability. Whether you\'re seeking the perfect dining chair for intimate gatherings or a statement piece for your living room, our diverse range offers something for every taste and preference. From sleek and minimalist designs to plush and cozy armchairs, we strive to cater to your unique needs and preferences. Explore our selection today and discover the perfect chair to complement your home decor while providing unmatched comfort and functionality.'),
(4, 'ClassicDrawer', 'H 94 x W 94 x D 79', 1, 1, 6000, 'Dreamzz Furniture', 'Velvet Fabric', '20 KG', 'Living Room', '12 Months\'', 'Carpenter ', 'Unwind in style with our range of luxurious sofas, designed to enhance your living space with comfort and sophistication. Handcrafted with precision and care, our sofas are a testament to timeless design and superior craftsmanship.\r\nSink into plush cushions and indulge in ultimate relaxation, while adding a touch of elegance to your home.\r\nFrom sleek and modern to timeless and traditional, our diverse range caters to every taste and interior style.\r\nChoose from an array of high-quality fabrics and finishes, ensuring durability and lasting beauty.\r\nWhether you\'re furnishing a cozy apartment or a spacious family room, our sofas offer the perfect blend of comfort and style.'),
(5, 'StylishSettee', 'H 86 x W 69 x D 76', 1, 1, 7000, 'Trevi Furniture', 'Velvet Fabric', '25 KG', 'Living Room', '12 Months\'', 'Carpenter ', 'Discover the perfect balance of comfort and sophistication with our carefully curated sofa collection. Crafted with premium materials and impeccable attention to detail, our sofas redefine luxury living.\r\nSink into plush cushions and experience unparalleled relaxation, while adding a touch of elegance to your home décor.\r\nChoose from a variety of styles, from contemporary chic to timeless classics, to suit your personal aesthetic.\r\nOur sofas are designed with both style and functionality in mind, offering practical features and exquisite craftsmanship.'),
(6, 'Serenity Sofa', 'H 38 x W 24 x D 38', 1, 1, 8000, 'Dreamzz Furniture', 'Fabric', '18 KG', ' Living Room', '36  Months', 'No Assembl', 'Transform your living space into a haven of relaxation and style with our exquisite sofa collection. Designed to marry form and function seamlessly, our sofas exude contemporary elegance and comfort.\r\nIndulge in the luxurious feel of premium fabrics and expertly crafted frames, offering unparalleled support and durability.\r\nFrom sleek minimalist designs to plush, inviting styles, our range caters to diverse tastes and interior preferences.\r\nCreate a focal point in your room with our statement sofas, featuring striking details and impeccable craftsmanship.'),
(7, 'FamilyFeast ', 'H 77 x W 112 x D 112', 1, 3, 25000, 'Fabuliv', 'Sheesham Wood', '80 KG', 'Dining Room', '12 Months\'', 'Carpenter ', 'The Elegant Dining Table epitomizes refined dining with its sleek design and timeless appeal. Crafted from solid oak with a rich espresso finish, it exudes sophistication. Its rectangular shape and tapered legs create a classic silhouette that complements any decor style. Perfect for formal dinners or casual gatherings, it offers ample space for family and friends to gather. With its sturdy construction and durable materials, this table is built to last for generations.'),
(8, ' LuxeChaise ', 'H 18 x W 16 x D 16', 1, 2, 9500, 'Woodsworth from Pepperfry', 'Sheesham Wood', '4.4 KG', 'Living Room', '36 Months\'', 'No Assembl', 'Introducing the Modern Comfort Chair, designed for both style and relaxation. Its sleek lines and minimalist design make it a versatile addition to any room. Upholstered in soft, breathable fabric, it offers a cozy seating experience. The ergonomic design provides optimal support for long hours of sitting. Whether used as an accent piece or as part of a seating arrangement, this chair combines contemporary aesthetics with comfort seamlessly.'),
(9, 'ChicOttoman ', 'H 16 x W 16 x D 16', 1, 2, 7500, 'Amberville from Pepperfry', 'Sheesham Wood', '4.7 KG', 'Living Room', '36 Months\'', 'No Assembl', 'Step into luxury with the Luxe Lounge Chair, where comfort meets sophistication in perfect harmony. Featuring a plush velvet upholstery and gold-finished metal legs, it exudes opulence. The curved backrest and deep seat cradle your body, providing a cozy retreat. Ideal for lounging or reading, it adds a touch of glamour to any space. Elevate your home decor with this statement piece that combines style and comfort effortlessly.'),
(10, ' CozyDining', 'H 56 x W 150 x D 76', 1, 3, 225000, 'bluewud', 'Engineered Wood', '18 KG', 'Dining Room', '24 Months\'', 'Carpenter ', 'Introducing the Modern Glass Dining Table, a statement piece that combines style and functionality seamlessly. Its tempered glass top and chrome-finished legs exude contemporary elegance. The minimalist design and clean lines make it a versatile addition to any dining space. Ideal for smaller rooms, it visually expands the area while providing ample seating space. Whether used for everyday meals or special occasions, this table sets the stage for memorable dining experiences.'),
(11, 'ElegantRocking', 'H 18 x W 19 x D 13', 1, 2, 13500, 'bluewud', 'Engineered Wood', '18 KG', 'Dining Room', '24 Months\'', 'No Assembl', 'Meet the Cozy Corner Chair, designed for ultimate relaxation in small spaces. Its compact size and wrap-around design make it perfect for cozy nooks or reading corners. Upholstered in soft, textured fabric, it offers a comfortable seating experience. The high-density foam padding ensures lasting support and comfort. Whether used as a standalone piece or paired with a matching ottoman, this chair creates a inviting spot to unwind after a long day.'),
(12, 'SleekTable', 'H 76.2 x W 121.92 x ', 1, 3, 23500, 'bluewud', 'Engineered Wood', '18 KG', 'Dining Room', '24 Months\'', 'Carpenter ', 'Step into luxury with the Marble-Inspired Dining Table, where opulence meets modern design. Featuring a faux marble top and sleek metal legs, it adds a touch of glamour to any dining room. The rectangular shape and spacious surface offer plenty of room for entertaining guests. Its faux marble finish captures the beauty of natural stone without the maintenance. Whether paired with upholstered chairs or sleek benches, this table creates a chic and sophisticated ambiance for formal dinners or casual brunches.'),
(13, 'ModernGathering', ' H 74 x W 119 x D 75', 1, 3, 26500, '@home', 'Rubber Wood', '34.5 KG', 'Dining Room', '12 Months\'', 'Carpenter ', 'Meet the Rustic Farmhouse Dining Table, a charming addition to country-inspired interiors. Crafted from reclaimed wood with a distressed finish, it exudes rustic charm. The trestle base and crossbeam supports add architectural interest to the design. Perfect for family gatherings or holiday feasts, it provides a warm and inviting atmosphere. With its sturdy construction and durable materials, this table is built to withstand the test of time and create lasting memories.'),
(14, 'ComfortRest', 'H 89 x W 160 x D 218', 1, 4, 35000, 'Wakefit', 'Engineered Wood', '103.5 KG', ' Bedroom', '12 Months\'', 'No Assembl', 'The Luxe Upholstered Bed combines comfort and style effortlessly. Upholstered in plush velvet fabric with button-tufted detailing, it exudes elegance. Its tall, wingback headboard creates a focal point in any bedroom. Crafted with a sturdy wood frame and solid wood legs, it ensures durability and stability. Available in a variety of colors, it complements a range of decor styles. Whether paired with modern or traditional furnishings, this bed transforms your bedroom into a luxurious retreat.'),
(15, 'CozySlumber', 'H 31.5 x W 63.5 x D ', 1, 4, 32500, 'Mintwud from Pepperfry', 'Engineered Wood', '90.5 KG', 'Bedroom', '12 Months\'', 'Carpenter ', 'Introducing the Modern Platform Bed, a sleek and minimalist centerpiece for contemporary bedrooms. Featuring clean lines and a low-profile design, it adds a touch of sophistication to any space. Constructed from durable materials like metal or engineered wood, it offers lasting support. The platform base eliminates the need for a box spring, creating a streamlined look. With its versatile style and neutral finish, it blends seamlessly with existing decor. Whether in a master suite or guest room, this bed provides a comfortable and stylish foundation for restful sleep.'),
(16, 'SleekDream', '54x75x10 (Full Size)', 1, 4, 30000, 'UrbanBed', 'Waterproof', '1.2 Kgs', 'Bedroom', '12 Months\'', 'No Assembl', 'Step into relaxation with the Coastal-Inspired Canopy Bed, where beachy vibes meet timeless elegance. Crafted from solid wood with a whitewashed finish, it evokes the serenity of coastal living. The canopy frame adds drama and dimension to the design, creating a dreamy retreat. Its tall headboard and footboard feature intricate carving details for added charm. Perfect for creating a tranquil oasis in your bedroom, it invites you to unwind and escape the stresses of daily life.'),
(17, 'PlushRetreat', ' 39x75x8', 1, 4, 25000, 'Sleepmax', 'Pro Rebonded Foam', '133 Kgs', 'Bedroom', '7 Years\' W', 'Carpenter ', 'Meet the Rustic Farmhouse Bed, a charming addition to country-inspired bedrooms. Crafted from reclaimed wood with a weathered finish, it exudes rustic charm and character. The panel headboard and footboard showcase the natural beauty of the wood grain. With its sturdy construction and timeless design, this bed brings warmth and coziness to any space. Whether paired with plaid bedding for a farmhouse look or layered with soft linens for a more relaxed vibe, it creates a welcoming atmosphere for restful nights.'),
(18, 'ElegantHaven', '78x82x14', 1, 4, 36000, 'Sleepwell', 'EPE Foam + Soft PU F', '6.5 Kgs', 'Bedroom', '24 Months\'', 'Carpenter ', 'Introducing the Scandinavian Style Bed, a fusion of form and function inspired by Nordic design principles. Featuring clean lines, tapered legs, and minimal ornamentation, it embodies simplicity and sophistication. Crafted from solid wood or engineered wood with a natural finish, it radiates warmth and understated elegance. The low-profile platform design offers a contemporary twist on classic Scandinavian aesthetics. Whether in a master bedroom or guest suite, this bed creates a calming retreat where you can relax and recharge in style.'),
(19, 'SpaciousWardrobe', 'H 180 x W 124 x D 46', 1, 5, 22000, 'bluewud', 'Engineered Wood', '90 KG', 'Bedroom', ' 36 Months', 'Carpenter ', 'The Classic Armoire is a timeless storage solution for any bedroom. Crafted from solid wood with a rich cherry finish, it exudes traditional charm. Its paneled doors and antique brass hardware add elegance to the design. Inside, spacious shelves and hanging rods provide ample space for clothing and accessories. With its sturdy construction and dovetail joinery, this wardrobe is built to last for years to come.'),
(20, 'CozyCloset', 'H 183 x W 119 x D 46', 1, 5, 27000, 'Nilkamal', 'Engineered Wood', '85 KG', 'Bedroom', '36 Months\'', 'Carpenter ', 'Introducing the Modern Wardrobe, a sleek and stylish addition to contemporary bedrooms. Featuring clean lines and a matte finish, it offers a minimalist aesthetic. The sliding doors save space while providing easy access to your wardrobe essentials. Adjustable shelves and drawers offer customizable storage options to suit your needs. Whether used in a master suite or guest room, this wardrobe combines form and function seamlessly.'),
(21, 'SleekCabinet', '84x36x82', 1, 5, 16500, 'Spacewood', 'Engineered Wood', '168 KG', 'Bedroom', '36 Months\'', 'Carpenter ', 'Step into organization with the Walk-In Closet System, designed for maximum storage efficiency. Featuring a customizable layout with shelves, drawers, and hanging rods, it offers ample space for clothing and accessories. The modular design allows for easy installation and reconfiguration to adapt to your changing needs. With its sleek design and durable materials, it enhances the functionality of any closet space. Whether used in a small apartment or spacious home, this closet system maximizes storage while minimizing clutter.'),
(22, 'PlushArmoire', '78x42x84', 1, 5, 19500, 'Spacewood', ' Engineered Wood', '168 KG', 'Bedroom', '36 Months\'', 'Carpenter ', 'Meet the Rustic Wardrobe, a charming storage solution for farmhouse-inspired interiors. Crafted from reclaimed wood with a distressed finish, it exudes rustic appeal. The barn-style doors and wrought iron hardware add vintage flair to the design. Inside, adjustable shelves and clothing rods provide versatile storage options. Whether used in a bedroom, hallway, or entryway, this wardrobe adds character and functionality to any space.'),
(23, 'ModernStorage', '66x24x76', 1, 5, 24500, 'Mintwud from Pepperfry', 'Engineered Wood', '71 KG', 'Bedroom', ' 12 Months', 'Carpenter ', 'Introducing the Mirrored Wardrobe, where style meets functionality in perfect harmony. Featuring mirrored doors, it adds depth and brightness to any room while providing discreet storage. The sleek design and contemporary finish make it a versatile addition to modern interiors. Inside, adjustable shelving and hanging rods offer customizable storage solutions. Whether used as a standalone piece or integrated into a built-in closet system, this wardrobe combines practicality with elegance effortlessly.');

-- --------------------------------------------------------

--
-- Table structure for table `product_image`
--

DROP TABLE IF EXISTS `product_image`;
CREATE TABLE IF NOT EXISTS `product_image` (
  `product_id` int NOT NULL,
  `product_img` varchar(70) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_image`
--

INSERT INTO `product_image` (`product_id`, `product_img`) VALUES
(1, 'single-sofa.jpg'),
(2, 's2.jpg'),
(3, '18.webp'),
(4, 's4.jpg'),
(5, 's1.jpg'),
(6, 's3.jpg'),
(7, 'dt.jpg'),
(8, '17.webp'),
(9, '14.webp'),
(10, 'dt3.jpg'),
(11, 'chair.jpg'),
(12, 'dt4.jpg'),
(13, 'dt6.jpg'),
(14, 'bd1.jpg'),
(15, 'bd2.jpg'),
(16, 'bd3.jpg'),
(17, 'bd4.jpg'),
(18, 'bd5.jpg'),
(19, '4.webp'),
(20, '9.webp'),
(21, '6.webp'),
(22, '11.webp'),
(23, '13.webp');

-- --------------------------------------------------------

--
-- Table structure for table `state`
--

DROP TABLE IF EXISTS `state`;
CREATE TABLE IF NOT EXISTS `state` (
  `state_id` int NOT NULL AUTO_INCREMENT,
  `state_name` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `country_id` int NOT NULL,
  PRIMARY KEY (`state_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `state`
--

INSERT INTO `state` (`state_id`, `state_name`, `country_id`) VALUES
(1, 'Gujarat', 1),
(2, 'Delhi', 1),
(3, 'Maharashtra', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `mobile` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `code` int NOT NULL DEFAULT 0,
  `status` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `first_name`, `last_name`, `mobile`, `email`, `password`, `code`, `status`) VALUES
(2, 'kush', 'mistry', '1234567899', 'kushr9935@gmail.com', '$2y$10$VjRpj9Q/0duVrkk8I8i.JeMNxOLbD7eYu7x.nLknDgk8f8XL/MiAe', 0, 1),
(3, 'darshit', 'sheth', '1234567899', 'neelchandra06052004@gmail.com', '$2y$10$UDS.HTU7QJ3txZeUkXG3L.GbGE3qHendBzVhkgQBUciIFPI9E8/uO', 0, 1),
(4, 'deepak', 'sain', '9784524599', 'depak@gmail.com', '$2y$10$6HNbZBV0vG/BsxD2zwaSYu8zKqyIhaKjjUVb.D/Uc8Vb4qvYrAVFe', 0, 1),
(5, 'kush', 'mistry', '9825746112', 'kush@gmail.com', '$2y$10$aPoWfbQs/vMvvck7ZKDbi.vH4EuUWsjG.R7JmnCIKEqbp8EVkdvc.', 0, 1),
(6, 'neel', 'parmar', '9998643482', 'neelchandra10@gmail.com', '$2y$10$hUU/H7RL46CcToyq4.V5aO.HlUKhW1wp.rI9jwfh/JubASHSmTJta', 0, 1),
(7, 'new', 'user', '9825746112', 'new@gmail.com', '$2y$10$yLvFUe6I1nHIv0gAuSJ6ZulZk.rnbFuVDAetv35VCLCkpD889yuf.', 0, 1);

-- --------------------------------------------------------

--
-- Password reset tokens (admin-login/recover_psw.php also creates this table at runtime if missing)
--

CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(191) COLLATE utf8mb4_general_ci NOT NULL,
  `token` char(64) COLLATE utf8mb4_general_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `reset_kind` enum('admin','user') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_token` (`token`),
  KEY `idx_email_kind` (`email`,`reset_kind`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
