-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 06:04 PM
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
-- Database: `pp`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `pasta_name` varchar(120) NOT NULL,
  `quantity` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `pasta_name`, `quantity`, `created_at`) VALUES
(5, 'onida', 'Black Truffle Ricotta Ravioli', 1, '2026-11-26 17:59:50'),
(6, 'mjellma', 'Penne al Pesto Genovese', 3, '2026-12-01 18:10:35'),
(7, 'erdi', 'Classic Spaghetti Carbonara', 1, '2026-12-01 18:11:20'),
(8, 'orgesi', 'Spicy Penne Arrabbiata', 1, '2026-12-01 18:11:47');

-- --------------------------------------------------------

--
-- Table structure for table `pastas`
--

CREATE TABLE `pastas` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `price` decimal(6,2) NOT NULL,
  `category` varchar(60) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pastas`
--

INSERT INTO `pastas` (`id`, `name`, `price`, `category`, `description`, `image`, `created_at`) VALUES
(1, 'Classic Spaghetti Carbonara', 8.50, 'Traditional', 'Al dente spaghetti tossed with crispy guanciale, Pecorino Romano, black pepper, and rich egg yolk.', 'https://images.unsplash.com/photo-1612874742237-6526221588e3?auto=format&fit=crop&w=600&q=80', '2026-11-26 17:12:06'),
(2, 'Tagliatelle al Ragù Bolognese', 9.00, 'Meat Lovers', 'Handmade egg tagliatelle coated in our slow-simmered 6-hour beef and tomato ragù.', 'https://images.unsplash.com/photo-1622973536968-3ead9e780960?auto=format&fit=crop&w=600&q=80', '2026-11-26 17:12:06'),
(3, 'Penne al Pesto Genovese', 7.50, 'Vegetarian', 'Fresh basil leaves blended with toasted pine nuts, garlic, olive oil, and aged Parmigiano-Reggiano.', 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=600&q=80', '2026-11-26 17:12:06'),
(4, 'Black Truffle Ricotta Ravioli', 11.50, 'Chef\'s Special', 'Delicate pasta pillows stuffed with creamy ricotta, served in a brown butter and black truffle sage sauce.', 'https://images.unsplash.com/photo-1587740908075-9e245070dfaa?auto=format&fit=crop&w=600&q=80', '2026-11-26 17:12:06'),
(5, 'Spicy Penne Arrabbiata', 7.00, 'Spicy & Vegan', 'San Marzano tomato sauce infused with garlic, fresh parsley, and fiery Calabrian chili flakes.', 'https://images.unsplash.com/photo-1608219992759-8d74ed8d76eb?auto=format&fit=crop&w=600&q=80', '2026-11-26 17:12:06'),
(6, 'Fettuccine Alfredo & Chicken', 9.50, 'Creamy', 'Silky Parmesan cream sauce tossed with ribbon fettuccine and herb-grilled chicken breast.', 'https://images.unsplash.com/photo-1645112411341-6c4fd023714a?auto=format&fit=crop&w=600&q=80', '2026-11-26 17:12:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(0, 'omisiri', 'onidamisir5i@gmail.com', '$2y$10$HjQjKa4pCwUUSMak/bOcL.J.ve8CYX3nnTGl4Pne/PxuAuNpf6ooC', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pastas`
--
ALTER TABLE `pastas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pastas`
--
ALTER TABLE `pastas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
