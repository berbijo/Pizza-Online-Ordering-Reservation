-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2023 at 04:01 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pizzahan`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(1, 'admin', '6216f8a75fd5bb3d5f22b6f9958cdede3fc086c2'),
(7, 'josh_admin', '40bd001563085fc35165329ea1ff5c5ecbdbbeef');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES
(83, 27, 4, 'Bacon Overload', 155, 1, 'bacon-overload.jpg'),
(93, 2, 9, 'Beef & Mushroom', 150, 1, 'beef-withmushroom.jpg'),
(94, 2, 15, 'Cheesy Beef & Ham', 155, 1, 'cheesy-beef-ham.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `logs_id` int(11) NOT NULL,
  `user_id` int(100) NOT NULL,
  `customer_name` varchar(50) NOT NULL,
  `customer_email` varchar(50) NOT NULL,
  `order_info` varchar(100) NOT NULL,
  `total_price` int(11) NOT NULL,
  `order_date` date NOT NULL DEFAULT current_timestamp(),
  `type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`logs_id`, `user_id`, `customer_name`, `customer_email`, `order_info`, `total_price`, `order_date`, `type`) VALUES
(1, 1, 'Joshua Berbie', 'jowa@gmail.com', 'Bacon Overload (₱ 155 x 1 ) Bacon Overload (₱ 155 x 1 ) ', 205, '2023-11-22', 'delivery'),
(2, 1, 'Joshua Berbie', 'jowa@gmail.com', 'Ellas Best (₱ 160 x 2 ) Cheesy Beef & Ham (₱ 155 x 1 ) Ellas Best (₱ 160 x 2 ) Cheesy Beef & Ham (₱ ', 475, '2023-11-22', 'delivery'),
(6, 26, 'Jambi Perez', 'jambi@gmail.com', 'Beef & Mushroom (₱ 150 x 1 ) Beef & Mushroom (₱ 150 x 1 ) ', 200, '2023-11-22', 'delivery'),
(7, 26, 'Jambi Perez', 'jambi@gmail.com', 'Ellas Best (₱ 160 x 1 ) Ellas Best (₱ 160 x 1 ) ', 160, '2023-11-22', 'delivery'),
(8, 26, 'jambi', 'jambi@gmail.com', 'Bacon Overload, Ham & Bacon, ', 310, '2023-11-22', 'reservation'),
(9, 1, 'Joshua', 'jowa@gmail.com', 'Ellas Best, Ham & Beef w/ Mushroom, Meat Lovers, ', 955, '2023-11-22', 'reservation'),
(10, 27, 'Jason Magsino', 'jason@gmail.com', 'Beef & Mushroom (₱ 150 x 2 ) Beef & Mushroom (₱ 150 x 2 ) ', 300, '2023-11-22', 'delivery'),
(11, 27, 'jason', 'j@j.com', 'Beef & Mushroom, Meat Lovers, ', 980, '2023-11-22', 'reservation'),
(12, 1, 'Joshua Berbie', 'jowa@gmail.com', 'Beef & Mushroom (₱ 150 x 1 ) ', 200, '2023-11-22', 'delivery'),
(13, 2, 'Joshua Berbie', 'joshua@gmail.com', 'Bacon Overload (₱ 155 x 1 ) Beef & Mushroom (₱ 150 x 1 ) Cheesy Beef & Ham (₱ 155 x 1 ) ', 460, '2023-11-22', 'delivery'),
(14, 26, 'jambi', 'jambi@gmail.com', 'Ellas Best, ', 480, '2023-11-22', 'reservation'),
(15, 26, 'jambi', 'jambi@gmail.com', 'Hawaiian Delight, Ham & Beef w/ Mushroom, Ellas Best, ', 775, '2023-11-22', 'reservation'),
(16, 26, 'jambi', 'jambi@gmail.com', 'Cheesy Beef & Ham, ', 155, '2023-11-22', 'reservation'),
(17, 26, 'jambi', 'jambi@gmail.com', '', 0, '2023-11-22', 'reservation'),
(18, 26, 'jambi', 'jambi@gmail.com', 'Ellas Best, ', 160, '2023-11-22', 'reservation'),
(19, 2, 'joshua', 'joshua@gmail.com', 'Ellas Best, Hawaiian, Cheesy Beef & Ham, ', 575, '2023-11-22', 'reservation'),
(20, 2, 'Joshua Berbie', 'joshua@gmail.com', 'Amore (₱ 155 x 2 ) ', 310, '2023-11-22', 'delivery');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` date NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`) VALUES
(1, 1, 'Joshua Berbie', '09771027584', 'cod', 'Brgy.Bayudbud, Silangan', 'Bacon Overload (₱ 155 x 1 )', 205, '2023-11-22', 'pending'),
(2, 1, 'Joshua Berbie', '09771027584', 'cod', 'Brgy.Bauydbud, Silangan', 'Ellas Best (₱ 160 x 2 ) Cheesy Beef & Ham (₱ 155 x 1 ) ', 475, '2023-11-22', 'pending'),
(8, 26, 'Jambi Perez', '09785675576', 'gcash', 'Brgy.Sabang, Milaor', 'Beef & Mushroom (₱ 150 x 1 ) ', 200, '2023-11-22', 'completed'),
(9, 26, 'Jambi Perez', '09328763782', 'cod', 'Brgy.Amparado, Milaor', 'Ellas Best (₱ 160 x 1 ) ', 160, '2023-11-22', 'cancelled'),
(10, 27, 'Jason Magsino', '09888372632', 'gcash', 'Brgy.Bayudbud, Milaor', 'Beef & Mushroom (₱ 150 x 2 )', 300, '2023-11-22', 'declined'),
(11, 1, 'Joshua Berbie', '09771077584', 'cod', 'Brgy.Bauydbud, Silangan', 'Beef & Mushroom (₱ 150 x 1 ) ', 200, '2023-11-22', 'for delivery'),
(12, 2, 'Joshua Berbie', '09553273672', 'cod', 'Brgy.Bauydbud, Silangan', 'Bacon Overload (₱ 155 x 1 ) Beef & Mushroom (₱ 150 x 1 ) Cheesy Beef & Ham (₱ 155 x 1 ) ', 460, '2023-11-22', 'pending'),
(13, 2, 'Joshua Berbie', '09782737232', 'cod', 'Brgy.Bauydbud, Silangan', 'Amore (₱ 155 x 2 ) ', 310, '2023-11-22', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`) VALUES
(4, 'Bacon Overload', 155, 'bacon-overload.jpg'),
(9, 'Beef & Mushroom', 150, 'beef-withmushroom.jpg'),
(14, 'Ellas Best', 160, 'ellas-best.jpg'),
(15, 'Cheesy Beef & Ham', 155, 'cheesy-beef-ham.jpg'),
(16, 'Hawaiian Delight', 150, 'hawaiian-delight.jpg'),
(17, 'Vegan', 150, 'vegan.jpg'),
(18, 'Amore', 155, 'amore.jpg'),
(19, 'Ham & Beef w/ Mushroom', 155, 'ham-beef-mushroom.jpg'),
(20, 'Ham & Bacon', 155, 'ham-bacon.jpg'),
(21, 'Ham & Cheese', 125, 'ham-cheese.jpg'),
(22, 'Meat Lovers', 170, 'meat-lovers.jpg'),
(23, 'Hawaiian', 130, 'hawaiian.jpg'),
(24, 'Pepperoni', 150, 'pepperoni.jpg'),
(25, 'Pizza Cheese', 125, 'pizza-cheese.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `reservation_details`
--

CREATE TABLE `reservation_details` (
  `reservation_id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `reservee` varchar(255) NOT NULL,
  `reserved_order` varchar(200) NOT NULL,
  `visitor_count` int(99) NOT NULL,
  `reservation_datetime` varchar(100) NOT NULL,
  `preference` varchar(255) NOT NULL DEFAULT 'none',
  `total_price` int(100) NOT NULL,
  `status` varchar(200) DEFAULT 'pending',
  `placed_on` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservation_details`
--

INSERT INTO `reservation_details` (`reservation_id`, `user_id`, `reservee`, `reserved_order`, `visitor_count`, `reservation_datetime`, `preference`, `total_price`, `status`, `placed_on`) VALUES
(1, 26, 'jambi', 'Bacon Overload, Ham & Bacon, ', 2, '2023-11-23 12:00', 'Pagod nako, Kaya gusto ko mag Pizza', 310, 'completed', '2023-11-22 02:41:32'),
(2, 1, 'Joshua', 'Ellas Best, Ham & Beef w/ Mushroom, Meat Lovers, ', 4, '2023-11-24 14:30', 'Im tired and sick of evrything, Hopefully this pizza make me feel better.', 955, 'appointed', '2023-11-22 02:45:44'),
(3, 27, 'jason', 'Beef & Mushroom, Meat Lovers, ', 4, '2023-11-26 17:00', 'Make the best pizzas in the world.', 980, 'appointed', '2023-11-22 02:48:07'),
(5, 26, 'jambi', 'Hawaiian Delight, Ham & Beef w/ Mushroom, Ellas Best, ', 6, '2023-11-25 12:30', 'Masarap sana ples.', 775, 'completed', '2023-11-22 11:41:44'),
(7, 26, 'jambi', 'Ellas Best, ', 1, '2023-11-23 12:30', 'Try lang sa reservation niyo beh', 160, 'completed', '2023-11-22 15:26:46'),
(8, 2, 'joshua', 'Ellas Best, Hawaiian, Cheesy Beef & Ham, ', 5, '2023-11-25 15:30', 'Pwede po bang nakahanda na yung mga pizza at nakahain na pagdating namin.', 575, 'pending', '2023-11-22 15:30:36');

-- --------------------------------------------------------

--
-- Table structure for table `reserve_food`
--

CREATE TABLE `reserve_food` (
  `food_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `qty` int(99) NOT NULL,
  `total_price` int(99) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`) VALUES
(1, 'Joshua', 'jowa@gmail.com', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8'),
(2, 'joshua', 'joshua@gmail.com', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8'),
(26, 'jambi', 'jambi@gmail.com', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8'),
(28, 'Jairus', 'jairus@gmail.com', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`logs_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservation_details`
--
ALTER TABLE `reservation_details`
  ADD PRIMARY KEY (`reservation_id`);

--
-- Indexes for table `reserve_food`
--
ALTER TABLE `reserve_food`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=96;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `logs_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `reservation_details`
--
ALTER TABLE `reservation_details`
  MODIFY `reservation_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reserve_food`
--
ALTER TABLE `reserve_food`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=97;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
