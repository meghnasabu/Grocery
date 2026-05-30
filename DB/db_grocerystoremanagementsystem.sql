-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 21, 2025 at 07:43 PM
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
-- Database: `db_grocerystoremanagementsystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(70) NOT NULL,
  `admin_email` varchar(70) NOT NULL,
  `admin_password` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(3, 'Meghna', 'meghnasabug7505@gmail.com', 'Anjmss12_5'),
(6, 'lena', 'lena@gmail.com', 'lena3452'),
(15, 'vinya ravi', 'vinya1@gmail.com', 'Vinya@123'),
(28, 'anamika chandran', 'anamika@gmail.com', 'Anamika123'),
(29, 'maxila sabu', 'maxila31@gmail.com', 'Maxila@123'),
(30, 'nesla', 'nesla@gmail.com', 'Nesla@312'),
(31, 'lenapr', 'Lena134@gmail.com', 'Abcd@ajsd1'),
(32, 'anjali', 'anjalims@gmail.com', 'Anjali#@123fghjk'),
(33, 'Rehana', 'rehana@gmail.com', 'Rehana@34'),
(36, 'Dijo', 'dijo12@gmail.com', 'Dijo@123');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_booking`
--

CREATE TABLE `tbl_booking` (
  `booking_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_amount` int(70) NOT NULL,
  `booking_status` int(11) NOT NULL DEFAULT 0,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_booking`
--

INSERT INTO `tbl_booking` (`booking_id`, `booking_date`, `booking_amount`, `booking_status`, `user_id`) VALUES
(3, '2025-08-04', 1960, 1, 9),
(4, '2025-08-04', 5400, 2, 9),
(5, '2025-08-04', 3300, 2, 9),
(6, '2025-08-04', 2300, 2, 9),
(7, '2025-08-05', 1700, 2, 9),
(8, '2025-08-11', 1700, 1, 9),
(9, '2025-08-12', 1500, 2, 9),
(10, '2025-09-15', 2450, 2, 9),
(11, '2025-09-19', 2300, 2, 14),
(12, '2025-09-20', 1700, 1, 14);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` int(11) NOT NULL,
  `cart_quantity` int(11) NOT NULL DEFAULT 1,
  `product_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `cart_status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `cart_quantity`, `product_id`, `booking_id`, `cart_status`) VALUES
(4, 4, 13, 3, 1),
(5, 1, 14, 4, 1),
(6, 1, 13, 4, 1),
(7, 9, 17, 4, 1),
(8, 3, 15, 5, 1),
(9, 1, 16, 5, 1),
(10, 1, 15, 6, 1),
(11, 1, 16, 6, 1),
(12, 1, 17, 6, 1),
(13, 1, 15, 7, 1),
(14, 1, 16, 7, 1),
(15, 1, 16, 8, 1),
(16, 1, 15, 8, 1),
(17, 1, 17, 9, 1),
(18, 1, 16, 9, 1),
(19, 1, 20, 10, 1),
(20, 1, 15, 10, 1),
(21, 1, 16, 10, 1),
(22, 1, 19, 10, 1),
(23, 1, 15, 11, 1),
(24, 1, 17, 11, 1),
(25, 1, 16, 11, 1),
(26, 1, 15, 12, 1),
(27, 1, 16, 12, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_name`) VALUES
(9, 'vegetables'),
(13, 'fruits'),
(14, 'Fishh'),
(15, 'Meat'),
(17, 'flour'),
(18, 'Rice'),
(19, 'Nuts');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_complaint`
--

CREATE TABLE `tbl_complaint` (
  `complaint_id` int(11) NOT NULL,
  `complaint_title` varchar(100) NOT NULL,
  `complaint_details` varchar(70) NOT NULL,
  `complaint_reply` varchar(100) NOT NULL,
  `complaint_status` varchar(70) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_complaint`
--

INSERT INTO `tbl_complaint` (`complaint_id`, `complaint_title`, `complaint_details`, `complaint_reply`, `complaint_status`, `user_id`, `shop_id`) VALUES
(1, 'Very Bad', 'Products are Not good ', 'hgfd', '1', 9, 0),
(2, 'good', 'all products are good', 'thanks for your feedback', '1', 9, 0),
(3, 'Very Bad', 'very bad product', '', '', 14, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(6, 'Ernakulammm'),
(7, 'Trivandram'),
(14, 'Idukki'),
(15, 'palakkad'),
(16, 'kannur'),
(17, 'thrissur'),
(18, 'kottayam');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_feedback`
--

CREATE TABLE `tbl_feedback` (
  `feedback_id` int(11) NOT NULL,
  `feedback_content` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shop_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_place`
--

CREATE TABLE `tbl_place` (
  `place_id` int(11) NOT NULL,
  `place_name` varchar(80) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_place`
--

INSERT INTO `tbl_place` (`place_id`, `place_name`, `district_id`) VALUES
(2, 'palchurammm', 3),
(5, 'kaloor', 6),
(7, 'paalchuram', 3),
(8, 'kottiyoorrrr', 0),
(9, 'edappally', 0),
(10, 'kaloor', 0),
(11, 'palchuram', 0),
(12, 'Thodupuzha', 5),
(13, 'Thodupuzhaaa', 0),
(15, 'pal', 0),
(16, 'aluva', 6),
(17, 'Alakkode', 14),
(18, 'poovar', 7),
(19, 'puthenmalika', 7),
(21, 'changanassery', 15),
(22, 'adimaly', 14),
(23, 'munnar', 14),
(24, 'devikulam', 14),
(25, 'kottiyoor', 16),
(26, 'pavaratty', 17),
(27, 'guruvayur', 17),
(28, 'vypin', 6),
(29, 'pala', 18);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(60) NOT NULL,
  `product_details` varchar(90) NOT NULL,
  `product_price` varchar(70) NOT NULL,
  `product_photo` varchar(250) NOT NULL,
  `shop_id` int(11) NOT NULL,
  `subcategory_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `product_name`, `product_details`, `product_price`, `product_photo`, `shop_id`, `subcategory_id`) VALUES
(15, 'fruits', 'green apple', '800', 'WhatsApp Image 2025-07-15 at 18.13.46_512618d8.jpg', 4, 8),
(16, 'fruits', 'Apple', '900', 'WhatsApp Image 2025-07-15 at 18.13.33_b23945fe.jpg', 4, 8),
(17, 'Rice', 'Basmathi', '600', 'basmathi.jpg', 4, 5),
(18, 'Rice', 'Kaima', '450', 'kaima.jpg', 4, 6),
(19, 'Orange', 'orange', '300', 'orange.jpg', 4, 9),
(20, 'Fish', 'Salmon', '450', 'WhatsApp Image 2025-09-15 at 18.09.11_97360467.jpg', 1, 10),
(21, 'fruits', 'Apple', '345', 'WhatsApp Image 2025-07-15 at 18.13.33_b23945fe.jpg', 4, 8);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_rating`
--

CREATE TABLE `tbl_rating` (
  `rating_id` int(11) NOT NULL,
  `rating_content` varchar(100) NOT NULL,
  `rating_count` int(11) NOT NULL,
  `rating_datetime` datetime NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_rating`
--

INSERT INTO `tbl_rating` (`rating_id`, `rating_content`, `rating_count`, `rating_datetime`, `product_id`, `user_id`) VALUES
(1, 'ok', 3, '2025-08-11 16:37:46', 15, 9),
(2, 'good', 4, '2025-08-11 16:46:32', 16, 9),
(3, 'Excellent', 5, '2025-08-12 21:39:01', 0, 9);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shop`
--

CREATE TABLE `tbl_shop` (
  `shop_id` int(11) NOT NULL,
  `shop_name` varchar(50) NOT NULL,
  `shop_address` varchar(60) NOT NULL,
  `shop_email` varchar(70) NOT NULL,
  `shop_password` varchar(70) NOT NULL,
  `shop_contact` varchar(12) NOT NULL,
  `shop_photo` varchar(250) NOT NULL,
  `shop_proof` varchar(250) NOT NULL,
  `place_id` int(11) NOT NULL,
  `shop_status` varchar(70) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_shop`
--

INSERT INTO `tbl_shop` (`shop_id`, `shop_name`, `shop_address`, `shop_email`, `shop_password`, `shop_contact`, `shop_photo`, `shop_proof`, `place_id`, `shop_status`) VALUES
(1, 'Gmart ', '  kaloor ernakulam kerala india', 'gmart@gmail.com', 'Arya@123', '9875486826', '1f7a394a5d0405d885205744fc42d02a.jpg', '1f7a394a5d0405d885205744fc42d02a.jpg', 17, '1'),
(3, 'B Fresh', 'ernakulam kalamassery', 'meghnasabu@gmail.com', 'Bfresh@123', '7510360742', 'SAVE_20250214_125254.jpg', 'SAVE_20250214_125254.jpg', 5, '1'),
(4, 'Bismi', 'Aluva Ernakulam', 'Bismi123@gmail.com', 'Bismi@12', '8976539801', 'InShot_20200323_080201308_123540 - Copy.jpg', 'InShot_20200323_080201308_123540 - Copy.jpg', 22, '1'),
(5, 'Dmart', 'dmart shop aluva near private bus stand', 'dmart12@gmail.com', 'Dmart@123', '9683748287', '134008605413293029.jpg', '134016094899276845.jpg', 16, '1');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock`
--

CREATE TABLE `tbl_stock` (
  `stock_id` int(11) NOT NULL,
  `stock_quantity` varchar(70) NOT NULL,
  `stock_date` date NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_stock`
--

INSERT INTO `tbl_stock` (`stock_id`, `stock_quantity`, `stock_date`, `product_id`) VALUES
(2, '8', '2025-07-17', 0),
(3, '5', '2025-07-17', 0),
(4, '5', '2025-07-17', 0),
(6, '5', '2025-07-29', 7),
(7, '4', '2025-07-29', 13),
(8, '20', '2025-08-04', 14),
(9, '20', '2025-08-04', 15),
(10, '30', '2025-08-04', 17),
(12, '50', '2025-08-04', 16),
(13, '80', '2025-08-04', 19),
(14, '67', '2025-09-15', 20),
(16, '56', '2025-09-20', 18),
(18, '78', '2025-09-20', 19);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subcategory`
--

CREATE TABLE `tbl_subcategory` (
  `subcategory_id` int(11) NOT NULL,
  `subcategory_name` char(70) NOT NULL,
  `category_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subcategory`
--

INSERT INTO `tbl_subcategory` (`subcategory_id`, `subcategory_name`, `category_id`) VALUES
(1, 'beetroot', 9),
(2, 'cabbageeee', 9),
(4, 'tomato', 9),
(5, 'Basmathi', 18),
(6, 'Kaima', 18),
(7, 'jaya', 18),
(8, 'Apple', 13),
(9, 'Orange', 13),
(10, 'Salmon', 14);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(40) NOT NULL,
  `user_email` varchar(70) NOT NULL,
  `user_password` varchar(70) NOT NULL,
  `user_contact` varchar(12) NOT NULL,
  `user_photo` varchar(200) NOT NULL,
  `user_address` varchar(70) NOT NULL,
  `place_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `user_name`, `user_email`, `user_password`, `user_contact`, `user_photo`, `user_address`, `place_id`) VALUES
(9, 'anjali ms', 'anjalims@gmail.com', 'Anjalims@19', '9876651522', '1f7a394a5d0405d885205744fc42d02a.jpg', 'palliport p.o', 25),
(13, 'Meghna sabu', 'meghnasabu567@gmail.com', 'Meghna@123', '9526073853', 'SAVE_20241222_174524.jpg', 'valiyaveettil house munnar idukki', 22),
(14, 'Meghna sabu', 'meghnasabu7505@gmail.com', 'Meghna@7505', '9526073853', 'IMG_20231012_190807_350.jpg', 'Munambam Ernakulam Kerala', 28);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  ADD PRIMARY KEY (`booking_id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `tbl_place`
--
ALTER TABLE `tbl_place`
  ADD PRIMARY KEY (`place_id`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  ADD PRIMARY KEY (`rating_id`);

--
-- Indexes for table `tbl_shop`
--
ALTER TABLE `tbl_shop`
  ADD PRIMARY KEY (`shop_id`);

--
-- Indexes for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  ADD PRIMARY KEY (`subcategory_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `tbl_booking`
--
ALTER TABLE `tbl_booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_complaint`
--
ALTER TABLE `tbl_complaint`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_feedback`
--
ALTER TABLE `tbl_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_place`
--
ALTER TABLE `tbl_place`
  MODIFY `place_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_rating`
--
ALTER TABLE `tbl_rating`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_shop`
--
ALTER TABLE `tbl_shop`
  MODIFY `shop_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_subcategory`
--
ALTER TABLE `tbl_subcategory`
  MODIFY `subcategory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
