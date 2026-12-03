-- phpMyAdmin SQL Dump
-- Database: pp

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET NAMES utf8mb4;

-- Create database
CREATE DATABASE IF NOT EXISTS `pp`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE `pp`;

-- Drop existing users table (WARNING: deletes existing users)
DROP TABLE IF EXISTS `users`;

-- Create users table
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

COMMIT;