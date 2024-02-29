-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 29, 2024 at 04:36 AM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `societysync`
--

-- --------------------------------------------------------

--
-- Table structure for table `allotments`
--

CREATE TABLE `allotments` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `flat_id` int(11) UNSIGNED NOT NULL,
  `move_in_date` date NOT NULL,
  `move_out_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `allotments`
--

INSERT INTO `allotments` (`id`, `user_id`, `flat_id`, `move_in_date`, `move_out_date`, `created_at`) VALUES
(1, 3, 1, '2023-01-01', '0000-00-00', '2023-02-22 07:23:46'),
(2, 31, 2, '2023-01-01', '0000-00-00', '2023-03-06 07:26:20'),
(4, 29, 4, '2023-01-01', '0000-00-00', '2023-03-06 07:27:29'),
(5, 28, 5, '2023-01-01', '0000-00-00', '2023-03-06 07:27:51'),
(6, 27, 6, '2023-01-01', '0000-00-00', '2023-03-06 07:28:40'),
(7, 26, 7, '2023-01-01', '0000-00-00', '2023-03-06 07:29:03'),
(8, 25, 8, '2023-01-01', '0000-00-00', '2023-03-06 07:29:31'),
(9, 24, 9, '2023-01-01', '0000-00-00', '2023-03-06 07:30:00'),
(10, 23, 10, '2023-01-01', '0000-00-00', '2023-03-06 07:30:33'),
(11, 22, 11, '2023-01-01', '0000-00-00', '2023-03-06 07:30:56'),
(12, 21, 12, '2023-01-01', '0000-00-00', '2023-03-06 07:31:23'),
(13, 20, 13, '2023-01-01', '0000-00-00', '2023-03-06 07:31:49'),
(14, 19, 14, '2023-01-01', '0000-00-00', '2023-03-06 07:32:11'),
(15, 18, 15, '2023-01-01', '0000-00-00', '2023-03-06 07:32:31'),
(16, 17, 16, '2023-01-01', '0000-00-00', '2023-03-06 07:32:55'),
(17, 16, 17, '2023-01-01', '0000-00-00', '2023-03-06 07:33:19'),
(18, 15, 18, '2023-01-01', '0000-00-00', '2023-03-06 07:33:43'),
(19, 14, 19, '2023-01-01', '0000-00-00', '2023-03-06 07:34:02'),
(20, 13, 20, '2023-01-01', '0000-00-00', '2023-03-06 07:34:27'),
(21, 12, 21, '2023-01-01', '0000-00-00', '2023-03-06 07:34:58'),
(22, 11, 22, '2023-01-01', '0000-00-00', '2023-03-06 07:35:22'),
(23, 10, 23, '2023-01-01', '0000-00-00', '2023-03-06 07:35:51'),
(24, 9, 24, '2023-01-01', '0000-00-00', '2023-03-06 07:36:11'),
(25, 8, 25, '2023-01-01', '0000-00-00', '2023-03-06 07:36:43'),
(26, 7, 26, '2023-01-01', '0000-00-00', '2023-03-06 07:37:04'),
(27, 6, 27, '2023-01-01', '0000-00-00', '2023-03-06 07:37:26'),
(28, 5, 28, '2023-01-01', '0000-00-00', '2023-03-06 07:37:47'),
(29, 4, 29, '2023-01-01', '0000-00-00', '2023-03-06 07:38:19'),
(30, 1, 30, '2023-01-01', '0000-00-00', '2023-03-06 07:38:35'),
(31, 31, 31, '2024-02-23', NULL, '2024-02-23 08:46:38'),
(32, 32, 34, '0000-00-00', NULL, '2024-02-27 18:56:01'),
(34, 33, 35, '2024-02-28', '0000-00-00', '2024-02-28 05:21:04'),
(45, 44, 3, '2024-02-28', '0000-00-00', '2024-02-28 11:30:46'),
(46, 45, 37, '2024-02-28', '0000-00-00', '2024-02-28 11:31:01');

-- --------------------------------------------------------

--
-- Table structure for table `bills`
--

CREATE TABLE `bills` (
  `id` int(11) UNSIGNED NOT NULL,
  `flat_id` int(11) UNSIGNED NOT NULL,
  `bill_title` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `month` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `paid_date` date DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('unpaid','paid') COLLATE utf8_unicode_ci NOT NULL,
  `due_date` date DEFAULT NULL,
  `category` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `bills`
--

INSERT INTO `bills` (`id`, `flat_id`, `bill_title`, `amount`, `month`, `paid_date`, `payment_method`, `paid_amount`, `created_at`, `status`, `due_date`, `category`) VALUES
(3, 1, 'Maintenance Bill for January 2024', '1000.00', '2024-01', '2024-12-02', 'Cash', '1000.00', '2024-12-02 07:26:25', 'paid', '2024-03-01', 'Maintenance'),
(5, 1, 'Maintenance Bill for February 2024', '1500.00', '2024-02', '2024-02-25', 'Cash', '1500.00', '2024-02-25 07:22:06', 'paid', '2024-03-01', 'Maintenance'),
(6, 8, 'Plot Booked for 1st March 2024', '2000.00', '01/03/2024', '2024-02-26', 'Online', '2000.00', '2024-02-23 05:59:36', 'paid', '2024-03-15', 'Event Booking'),
(7, 1, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(8, 2, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(9, 3, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(10, 4, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(11, 5, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(12, 6, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(13, 7, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(14, 8, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(15, 9, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(16, 10, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(17, 11, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(18, 12, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(19, 13, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(20, 14, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(21, 15, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(22, 16, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(23, 17, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(24, 18, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(25, 19, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(26, 20, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(27, 21, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(28, 22, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(29, 23, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(30, 24, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(31, 25, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(32, 26, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(33, 27, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(34, 28, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(35, 29, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(36, 30, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(37, 31, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(38, 32, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(39, 33, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(40, 34, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(41, 35, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(42, 36, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(43, 37, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(44, 38, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance'),
(45, 39, 'Maintenance Bill for March 2024 ', '1000.00', 'February', '2024-03-31', NULL, NULL, '2024-02-28 14:20:47', 'unpaid', NULL, 'Maintenance');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `flat_id` int(11) UNSIGNED NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `status` enum('pending','in_progress','resolved') COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `user_id`, `flat_id`, `description`, `status`, `created_at`) VALUES
(1, 31, 31, 'Water Leaking from Ceiling', 'pending', '2024-02-22 04:30:00'),
(2, 3, 1, 'There is a power outage in my apartment.', 'in_progress', '2024-02-22 04:35:00'),
(3, 29, 26, 'Parked by other resident of flat.', 'resolved', '2024-02-25 03:05:25');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL,
  `flat_id` int(11) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `category` varchar(255) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `start_date`, `end_date`, `location`, `flat_id`, `created_at`, `updated_at`, `category`) VALUES
(1, 'Society Annual Celebration', 'Join us for an evening of fun, food, and games!', '2024-03-30 18:00:00', '2024-03-30 22:00:00', 'Community Hall', 1, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Social'),
(2, 'Society Committee Meeting', 'Discussion on upcoming maintenance and security measures.', '2024-04-15 10:00:00', '2024-04-15 12:00:00', 'Meeting Room', 2, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Meeting'),
(3, 'Yoga Session for Residents', 'Led by a certified yoga instructor, suitable for all levels.', '2024-05-05 18:00:00', '2024-05-05 19:00:00', 'Activity Room', 3, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Wellness'),
(4, 'Movie Night under the Stars', 'Bring your blankets and snacks for an outdoor movie screening!', '2024-05-20 20:00:00', '2024-05-20 22:00:00', 'Society Lawn', 4, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Social'),
(5, 'Children\'s Play Day', 'Fun activities and games for children of all ages.', '2024-06-01 10:00:00', '2024-06-01 14:00:00', 'Play Area', 5, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Family'),
(6, 'Gardening Workshop', 'Learn tips and tricks for growing your own vegetables and flowers.', '2024-06-15 11:00:00', '2024-06-15 13:00:00', 'Community Garden', 6, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Workshop'),
(7, 'Pool Maintenance Day', 'Join us for a community effort to clean and maintain the pool.', '2024-07-07 09:00:00', '2024-07-07 12:00:00', 'Swimming Pool Area', 7, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Maintenance'),
(8, 'Society Picnic', 'Pack your lunch and enjoy a day of fun and games in the park!', '2024-07-28 10:00:00', '2024-07-28 17:00:00', 'Nearby Park', 8, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Social'),
(9, 'Blood Donation Camp', 'Help save lives by donating blood at this community event.', '2024-08-10 09:00:00', '2024-08-10 16:00:00', 'Community Hall', 9, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Community Service'),
(10, 'Guest Lecture on Financial Planning', 'Learn valuable tips for managing your finances.', '2024-08-24 18:00:00', '2024-08-24 20:00:00', 'Meeting Room', 10, '2024-02-28 22:12:12', '2024-02-28 22:12:12', 'Workshop');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `date` date DEFAULT NULL,
  `category` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `payee` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `date`, `category`, `description`, `amount`, `payment_method`, `payee`) VALUES
(1, '2024-01-05', 'Maintenance', 'Cleaning supplies', '50.00', 'Cash', 'ABC Cleaning Services'),
(2, '2024-01-10', 'Utilities', 'Electricity bill', '200.00', 'Online', 'Power Company'),
(3, '2024-01-15', 'Repairs', 'Plumbing repair', '150.00', 'Card', 'Plumbing Solutions Inc.'),
(4, '2024-01-20', 'Administration', 'Office supplies', '75.00', 'Cash', 'Office Depot'),
(5, '2024-01-25', 'Amenities', 'Pool maintenance', '300.00', 'Card', 'Pool Masters'),
(6, '2024-02-01', 'Security', 'Security guard wages', '400.00', 'Online', 'SecureGuard Services'),
(7, '2024-02-05', 'Maintenance', 'Gardening services', '100.00', 'Cash', 'GreenThumb Landscaping'),
(8, '2024-02-10', 'Repairs', 'Roof repair', '500.00', 'Card', 'Roofing Solutions LLC'),
(9, '2024-02-15', 'Utilities', 'Water bill', '100.00', 'Cash', 'Water Utility Company'),
(10, '2024-02-20', 'Amenities', 'Gym equipment maintenance', '250.00', 'Online', 'Fitness Equipment Services'),
(11, '2024-02-28', 'Salary', 'Salary of Security Guard', '1000.00', 'Cash', 'RamuKaka');

-- --------------------------------------------------------

--
-- Table structure for table `flats`
--

CREATE TABLE `flats` (
  `id` int(11) UNSIGNED NOT NULL,
  `flat_number` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `floor` int(11) NOT NULL,
  `block_number` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
  `flat_type` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `flats`
--

INSERT INTO `flats` (`id`, `flat_number`, `floor`, `block_number`, `flat_type`, `created_at`) VALUES
(1, '101', 1, 'A', '1 BHK Flat', '2023-02-20 06:07:45'),
(2, '102', 1, 'A', '1 BHK Flat', '2023-03-06 07:18:39'),
(3, '103', 1, 'A', '1 BHK Flat', '2023-03-06 07:18:55'),
(4, '104', 1, 'A', '1 BHK Flat', '2023-03-06 07:19:08'),
(5, '201', 2, 'A', '1 BHK Flat', '2023-03-06 07:19:24'),
(6, '202', 2, 'A', '1 BHK Flat', '2023-03-06 07:19:33'),
(7, '203', 2, 'A', '1 BHK Flat', '2023-03-06 07:19:47'),
(8, '204', 2, 'A', '1 BHK Flat', '2023-03-06 07:20:00'),
(9, '301', 3, 'A', '1 BHK Flat', '2023-03-06 07:20:17'),
(10, '302', 3, 'A', '1 BHK Flat', '2023-03-06 07:20:28'),
(11, '303', 3, 'A', '1 BHK Flat', '2023-03-06 07:20:38'),
(12, '304', 3, 'A', '1 BHK Flat', '2023-03-06 07:20:55'),
(13, '401', 4, 'A', '1 BHK Flat', '2023-03-06 07:21:11'),
(14, '402', 4, 'A', '1 BHK Flat', '2023-03-06 07:21:22'),
(15, '403', 4, 'A', '1 BHK Flat', '2023-03-06 07:21:34'),
(16, '404', 4, 'A', '1 BHK Flat', '2023-03-06 07:21:45'),
(17, '101', 1, 'B', '2 BHK Flat', '2023-03-06 07:21:59'),
(18, '102', 1, 'B', '2 BHK Flat', '2023-03-06 07:22:12'),
(19, '201', 2, 'B', '2 BHK Flat', '2023-03-06 07:22:25'),
(20, '202', 2, 'B', '2 BHK Flat', '2023-03-06 07:22:38'),
(21, '301', 3, 'B', '2 BHK Flat', '2023-03-06 07:22:57'),
(22, '302', 3, 'B', '2 BHK Flat', '2023-03-06 07:23:09'),
(23, '401', 4, 'B', '2 BHK Flat', '2023-03-06 07:23:29'),
(24, '402', 4, 'B', '2 BHK Flat', '2023-03-06 07:23:42'),
(25, '101', 1, 'C', '3 BHK Flat', '2023-03-06 07:24:06'),
(26, '201', 2, 'C', '3 BHK Flat', '2023-03-06 07:24:20'),
(27, '301', 3, 'C', '3 BHK Flat', '2023-03-06 07:24:45'),
(28, '401', 4, 'C', '3 BHK Flat', '2023-03-06 07:25:00'),
(29, '501', 5, 'B', 'Penthouse', '2023-03-06 07:25:21'),
(30, '501', 5, 'C', 'Penthouse', '2023-03-06 07:25:32'),
(31, '101', 1, 'D', '3 BHK Flat', '2024-02-23 08:44:51'),
(32, '101', 1, 'E', '3 BHK Flat', '2024-02-25 09:38:15'),
(33, '102', 1, 'E', '3 BHK Flat', '2024-02-25 09:38:30'),
(34, '103', 1, 'E', '3 BHK Flat', '2024-02-27 18:26:02'),
(35, '104', 1, 'E', '3 BHK Flat', '2024-02-27 18:26:28'),
(36, '201', 2, 'E', '3 BHK Flat', '2024-02-28 05:54:37'),
(37, '202', 2, 'E', '3 BHK Flat', '2024-02-28 05:54:49'),
(38, '203', 2, 'E', '3 BHK Flat', '2024-02-28 05:55:01'),
(39, '204', 2, 'E', '3 BHK Flat', '2024-02-28 05:55:11');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'John Doe', 'john@example.com', 'password123', 'admin', '2024-02-22 04:30:00'),
(2, 'Jane Smith', 'jane@example.com', 'userpassword', 'user', '2024-02-22 04:35:00'),
(3, 'Alice Johnson', 'alice@example.com', 'userpassword', 'user', '2024-02-22 04:40:00'),
(4, 'Bob Brown', 'bob@example.com', 'userpassword', 'user', '2024-02-22 04:45:00'),
(5, 'Emily Davis', 'emily@example.com', 'userpassword', 'user', '2024-02-22 04:50:00'),
(6, 'Michael Wilson', 'michael@example.com', 'userpassword', 'user', '2024-02-22 04:55:00'),
(7, 'Sophia Martinez', 'sophia@example.com', 'userpassword', 'user', '2024-02-22 05:00:00'),
(8, 'David Anderson', 'david@example.com', 'userpassword', 'user', '2024-02-22 05:05:00'),
(9, 'Olivia Taylor', 'olivia@example.com', 'userpassword', 'user', '2024-02-22 05:10:00'),
(10, 'James Thomas', 'james@example.com', 'userpassword', 'user', '2024-02-22 05:15:00'),
(11, 'Isabella Moore', 'isabella@example.com', 'userpassword', 'user', '2024-02-22 05:20:00'),
(12, 'William Jackson', 'william@example.com', 'userpassword', 'user', '2024-02-22 05:25:00'),
(13, 'Sophia Garcia', 'sophia2@example.com', 'userpassword', 'user', '2024-02-22 05:30:00'),
(14, 'Elijah Rodriguez', 'elijah@example.com', 'userpassword', 'user', '2024-02-22 05:35:00'),
(15, 'Ava Hernandez', 'ava@example.com', 'userpassword', 'user', '2024-02-22 05:40:00'),
(16, 'Benjamin Lopez', 'benjamin@example.com', 'userpassword', 'user', '2024-02-22 05:45:00'),
(17, 'Emma Gonzalez', 'emma@example.com', 'userpassword', 'user', '2024-02-22 05:50:00'),
(18, 'Mason Perez', 'mason@example.com', 'userpassword', 'user', '2024-02-22 05:55:00'),
(19, 'Charlotte Williams', 'charlotte@example.com', 'userpassword', 'user', '2024-02-22 06:00:00'),
(20, 'Sebastian Smith', 'sebastian@example.com', 'userpassword', 'user', '2024-02-22 06:05:00'),
(21, 'Avery Martin', 'avery@example.com', 'userpassword', 'user', '2024-02-22 06:10:00'),
(22, 'Sofia Brown', 'sofia@example.com', 'userpassword', 'user', '2024-02-22 06:15:00'),
(23, 'Ethan Lee', 'ethan@example.com', 'userpassword', 'user', '2024-02-22 06:20:00'),
(24, 'Amelia Jones', 'amelia@example.com', 'userpassword', 'user', '2024-02-22 06:25:00'),
(25, 'Alexander White', 'alexander@example.com', 'userpassword', 'user', '2024-02-22 06:30:00'),
(26, 'Harper Davis', 'harper@example.com', 'userpassword', 'user', '2024-02-22 06:35:00'),
(27, 'Evelyn Miller', 'evelyn@example.com', 'userpassword', 'user', '2024-02-22 06:40:00'),
(28, 'Daniel Wilson', 'daniel@example.com', 'userpassword', 'user', '2024-02-22 06:45:00'),
(29, 'Elena Taylor', 'elena@example.com', 'userpassword', 'user', '2024-02-22 06:50:00'),
(31, 'Pranjal Patel', 'admin1@gmail.com', '123456', 'admin', '2024-02-23 08:42:32'),
(32, 'Rushi Raval', 'rushiraval1@gmail.com', '123456', 'user', '2024-02-27 18:56:48'),
(33, 'Om Patel', 'ompatel1@gmail.com', '123456', 'user', '2024-02-28 05:22:09'),
(44, 'Ajay Raval', 'ajayraval@gmail.com', 'ajayraval1234', 'user', '2024-02-28 11:30:46'),
(45, 'Rishit Shah', 'rishitshah1@gmail.com', '987123', 'user', '2024-02-28 11:31:01');

-- --------------------------------------------------------

--
-- Table structure for table `user2`
--

CREATE TABLE `user2` (
  `admin_id` int(10) UNSIGNED NOT NULL,
  `email` varchar(25) NOT NULL,
  `password` varchar(50) NOT NULL,
  `name` char(15) NOT NULL,
  `flat_no` varchar(10) NOT NULL,
  `role` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user2`
--

INSERT INTO `user2` (`admin_id`, `email`, `password`, `name`, `flat_no`, `role`, `contact`) VALUES
(4, 'nihar19@gmail', '123456', '', '', NULL, NULL),
(5, 'niharhere@gmail', 'nihar123', '', '', NULL, NULL),
(7, 'niharhere@gmail', 'nihar123', '', '', 'user', NULL),
(9, 'ompatel@gmail.c', '12345612', '', '', NULL, NULL),
(11, 'rishit@gmail.com', '1234123', '', '', 'user', NULL),
(12, 'patelpranjal12@gmail.com', '123456', 'Pranjal Patel', 'A101', 'admin', '9409807515'),
(13, 'karan123@gmail.com', 'ab1298765', 'Karan', 'A105', 'user', NULL),
(17, 'ajayraval@gmail.com', 'societysync123', 'Ajay', 'A108', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `visitors`
--

CREATE TABLE `visitors` (
  `id` int(11) UNSIGNED NOT NULL,
  `flat_id` int(11) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `person_to_meet` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `reason` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `in_datetime` datetime DEFAULT NULL,
  `out_remark` text COLLATE utf8_unicode_ci DEFAULT NULL,
  `out_datetime` datetime DEFAULT NULL,
  `is_in_out` enum('in','out') COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `visitors`
--

INSERT INTO `visitors` (`id`, `flat_id`, `name`, `phone`, `address`, `person_to_meet`, `reason`, `in_datetime`, `out_remark`, `out_datetime`, `is_in_out`, `created_at`) VALUES
(1, 31, 'Nihar Viradia', '9409807515', 'Shivranjani', 'Pranjal Patel', 'Personal Reason', '2024-02-25 08:54:23', NULL, NULL, 'in', '2024-02-25 03:25:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `allotments`
--
ALTER TABLE `allotments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flat_id` (`flat_id`);

--
-- Indexes for table `bills`
--
ALTER TABLE `bills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flat_id` (`flat_id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `flat_id` (`flat_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flat_id` (`flat_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `flats`
--
ALTER TABLE `flats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user2`
--
ALTER TABLE `user2`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flat_id` (`flat_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `allotments`
--
ALTER TABLE `allotments`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `bills`
--
ALTER TABLE `bills`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `flats`
--
ALTER TABLE `flats`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `user2`
--
ALTER TABLE `user2`
  MODIFY `admin_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bills`
--
ALTER TABLE `bills`
  ADD CONSTRAINT `bills_ibfk_1` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `visitors`
--
ALTER TABLE `visitors`
  ADD CONSTRAINT `visitors_ibfk_1` FOREIGN KEY (`flat_id`) REFERENCES `flats` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
