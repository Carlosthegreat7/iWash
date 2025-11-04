-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2025 at 12:33 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `carwash`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_trail`
--

CREATE TABLE `audit_trail` (
  `audit_ID` int(11) NOT NULL,
  `user_ID` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `operator_type` int(11) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_trail`
--

INSERT INTO `audit_trail` (`audit_ID`, `user_ID`, `action`, `description`, `operator_type`, `timestamp`) VALUES
(1214, 3, 'Update information', 'Updated information of: Student 1 Ako', 2, '2024-12-06 17:56:34'),
(1215, 72, 'Update system setting', 'Updated system setting, One Elite Automotive with ID: 5', 1, '2025-01-09 05:12:33'),
(1216, 72, 'Update system setting', 'Updated system setting, One Elite Automotive with ID: 5', 1, '2025-01-09 05:14:32'),
(1217, 72, 'Save Department', 'Saved services: service 1', 0, '2025-01-09 07:28:41'),
(1218, 72, 'Update Service', 'Updated services ID: 1', 0, '2025-01-09 07:32:17'),
(1219, 72, 'Delete record', 'Deleted record from table: services with service_ID: ', 0, '2025-01-09 07:33:17'),
(1220, 72, 'Delete record', 'Deleted record from table: services with service_ID: ', 0, '2025-01-09 07:33:28'),
(1221, 72, 'Delete record', 'Deleted record from table: services with service_ID: 1', 0, '2025-01-09 07:34:27'),
(1222, 72, 'Save Service', 'Saved services: Car Wash', 0, '2025-01-09 07:34:51'),
(1223, 72, 'Save Service', 'Saved services: Premium Wash', 0, '2025-01-09 07:35:04'),
(1224, 72, 'Save Service', 'Saved services: Wash & Wax', 0, '2025-01-09 07:35:23'),
(1225, 72, 'Save Service', 'Saved services: dsad', 0, '2025-01-09 07:54:10'),
(1226, 72, 'Update Service', 'Updated services ID: 5', 0, '2025-01-09 07:54:17'),
(1227, 72, 'Save vehicle size', 'Saved vehicle size: dasdasdad', 0, '2025-01-09 08:03:24'),
(1228, 72, 'Save Service', 'Saved services: ds', 0, '2025-01-09 08:08:28'),
(1229, 72, 'Save Vehicle Size', 'Saved vehicle size: dsadd', 0, '2025-01-09 08:20:46'),
(1230, 72, 'Update Vehicle Size', 'Updated vehicle size ID: 3', 0, '2025-01-09 08:21:28'),
(1231, 72, 'Save Vehicle Size', 'Saved vehicle size: Small', 0, '2025-01-09 08:21:35'),
(1232, 72, 'Update Vehicle Size', 'Updated vehicle size ID: 1', 0, '2025-01-09 08:21:43'),
(1233, 72, 'Update Vehicle Size', 'Updated vehicle size ID: 3', 0, '2025-01-09 08:21:47'),
(1234, 72, 'Update Vehicle Size', 'Updated vehicle size ID: 2', 0, '2025-01-09 08:22:02'),
(1235, 72, 'Save Vehicle Size', 'Saved vehicle size: XX-Large', 0, '2025-01-09 08:22:15'),
(1236, 72, 'Save Vehicle Size', 'Saved vehicle size: dsada', 0, '2025-01-09 08:22:19'),
(1237, 72, 'Save Vehicle Size', 'Saved vehicle size: s', 0, '2025-01-09 08:22:22'),
(1238, 72, 'Save Vehicle Size', 'Saved vehicle size: ss', 0, '2025-01-09 08:22:25'),
(1239, 72, 'Delete record', 'Deleted record from table: vehiclesizes with size_ID: 8', 0, '2025-01-09 08:22:28'),
(1240, 72, 'Delete record', 'Deleted record from table: vehiclesizes with size_ID: 7', 0, '2025-01-09 08:22:37'),
(1241, 72, 'Delete record', 'Deleted record from table: vehiclesizes with size_ID: 6', 0, '2025-01-09 08:22:42'),
(1242, 72, 'Save Pricing', 'Saved pricing for service ID: 2 and size ID: 1', 0, '2025-01-09 08:38:31'),
(1243, 72, 'Update Pricing', 'Updated pricing ID: 1', 0, '2025-01-09 08:38:48'),
(1244, 72, 'Save Pricing', 'Saved pricing for service ID: 2 and size ID: 2', 0, '2025-01-09 08:38:58'),
(1245, 72, 'Delete record', 'Deleted record from table: pricing with price_ID: 2', 0, '2025-01-09 08:39:02'),
(1246, 72, 'Save Promo', 'Saved new promo: sadsad', 0, '2025-01-09 08:56:31'),
(1247, 72, 'Save Promo', 'Saved new promo: ss', 0, '2025-01-09 08:56:40'),
(1248, 72, 'Update Promo', 'Updated promo ID: 2', 0, '2025-01-09 08:56:47'),
(1249, 72, 'Delete record', 'Deleted record from table: promo with promo_ID: 2', 0, '2025-01-09 08:57:04'),
(1250, 72, 'Delete record', 'Deleted record from table: promo with promo_ID: 1', 0, '2025-01-09 08:57:07'),
(1251, 72, 'Save Promo', 'Saved new promo: Package 1', 0, '2025-01-09 08:58:58'),
(1252, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 3', 0, '2025-01-09 09:24:01'),
(1253, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 3', 0, '2025-01-09 09:24:28'),
(1254, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 3', 0, '2025-01-09 09:27:04'),
(1255, 72, 'Update Promo Pricing', 'Updated promo pricing ID: 1', 0, '2025-01-09 09:35:29'),
(1256, 72, 'Update Promo Pricing', 'Updated promo pricing ID: 1', 0, '2025-01-09 09:35:39'),
(1257, 72, 'Save Promo', 'Saved new promo: Package 2', 0, '2025-01-09 09:35:50'),
(1258, 72, 'Update Promo Pricing', 'Updated promo pricing ID: 1', 0, '2025-01-09 09:36:03'),
(1259, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 3', 0, '2025-01-09 09:36:13'),
(1260, 72, 'Delete record', 'Deleted record from table: promo_pricing with promo_pricing_ID: 4', 0, '2025-01-09 09:36:18'),
(1261, 72, 'Update system setting', 'Updated system setting, One Elite Automotives with ID: 5', 0, '2025-01-09 09:51:01'),
(1262, 72, 'Update system setting', 'Updated system setting, One Elite Automotive with ID: 5', 0, '2025-01-09 09:51:04'),
(1263, 72, 'Update information', 'Updated information of: Admins Nistrator', 0, '2025-01-09 09:53:44'),
(1264, 72, 'Update information', 'Updated information of: Admin Nistrator', 0, '2025-01-09 09:53:49'),
(1265, 72, 'Update profile', 'Updated profile picture', 0, '2025-01-09 09:53:56'),
(1266, 72, 'Change password', 'Changed password from: Qwe123!@#', 0, '2025-01-09 09:54:07'),
(1267, 72, 'Update information', 'Updated information of: Admins Nistrators', 0, '2025-01-09 09:56:45'),
(1268, 72, 'Update information', 'Updated information of: Admins Nistrators', 0, '2025-01-09 09:56:53'),
(1269, 72, 'Update information', 'Updated information of: Admin Nistrators', 0, '2025-01-09 09:56:57'),
(1270, 72, 'Update information', 'Updated information of: Admin Nistrators', 0, '2025-01-09 09:57:06'),
(1271, 72, 'Update system setting', 'Updated system setting, 1 Elite Automotive with ID: 5', 0, '2025-01-09 10:35:18'),
(1272, 72, 'Add new Administrator', 'Added new Administrator: sam sam', 0, '2025-01-09 10:57:20'),
(1273, 72, 'Add new Staff', 'Added new Staff: ss ss', 0, '2025-01-09 10:57:58'),
(1274, 72, 'Update Administrator', 'Updated Administrator: Admins Nistrators', 0, '2025-01-09 10:59:52'),
(1275, 72, 'Update Administrator', 'Updated Administrator: Admins Nistrators', 0, '2025-01-09 10:59:57'),
(1276, 72, 'Update Administrator', 'Updated Administrator: Admin Nistrators', 0, '2025-01-09 11:00:21'),
(1277, 72, 'Update Staff', 'Updated Staff: Coordinator Ako', 0, '2025-01-09 11:00:28'),
(1278, 72, 'Update Administrator', 'Updated Administrator: Admin Nistrators', 0, '2025-01-09 11:01:21'),
(1279, 72, 'Update Staff', 'Updated Staff: Coordinator Ako', 0, '2025-01-09 11:01:28'),
(1280, 72, 'Delete record', 'Deleted record from table: users with user_ID: 192', 0, '2025-01-09 11:01:34'),
(1281, 72, 'Update Owner', 'Updated Owner: sam sam', 0, '2025-01-09 11:01:45'),
(1282, 72, 'Add new Customer', 'Added new customer: dsad dad with ID: 63', 0, '2025-01-09 12:45:00'),
(1283, 72, 'Add new Customer', 'Added new customer: dsad dad with ID: 64', 0, '2025-01-09 12:47:11'),
(1284, 72, 'Update Student', 'Updated Student: Student  Akos', 0, '2025-01-09 13:22:21'),
(1285, 72, 'Update Student', 'Updated Student: Student  Akos', 0, '2025-01-09 13:22:57'),
(1286, 72, 'Update Student', 'Updated Student: upd upd', 0, '2025-01-09 13:23:32'),
(1287, 65, 'Update information', 'Updated information of: dsada ads', 0, '2025-01-09 16:19:40'),
(1288, 65, 'Update information', 'Updated information of: dsadasere ads', 0, '2025-01-09 16:19:46'),
(1289, 65, 'Update profile', 'Updated profile picture', 0, '2025-01-09 16:20:18'),
(1290, 65, 'Change password', 'Changed password from: Qwe123!@#', 0, '2025-01-09 16:20:42'),
(1291, 72, 'Save Pricing', 'Saved pricing for service ID: 3 and size ID: 1', 0, '2025-01-09 17:06:39'),
(1292, 72, 'Save Pricing', 'Saved pricing for service ID: 3 and size ID: 4', 0, '2025-01-09 17:06:50'),
(1293, 72, 'Save Pricing', 'Saved pricing for service ID: 2 and size ID: 4', 0, '2025-01-09 17:07:56'),
(1294, 72, 'Save Pricing', 'Saved pricing for service ID: 2 and size ID: 3', 0, '2025-01-09 17:08:05'),
(1295, 72, 'Save Pricing', 'Saved pricing for service ID: 2 and size ID: 1', 0, '2025-01-09 17:08:12'),
(1296, 72, 'Save Pricing', 'Saved pricing for service ID: 2 and size ID: 2', 0, '2025-01-09 17:08:21'),
(1297, 72, 'Update Service', 'Updated services ID: 2', 0, '2025-01-09 17:35:54'),
(1298, 72, 'Update Service', 'Updated services ID: 3', 0, '2025-01-09 17:35:58'),
(1299, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 3', 0, '2025-01-09 17:51:26'),
(1300, 65, 'Update information', 'Updated information of: xampp ads', 0, '2025-01-09 20:18:44'),
(1301, 72, 'Update Staff', 'Updated Staff: Coordinator updated', 0, '2025-01-09 21:24:03'),
(1302, 72, 'Save Service', 'Saved services: Carwash', 0, '2025-01-09 21:25:35'),
(1303, 72, 'Delete record', 'Deleted record from table: services with service_ID: 7', 0, '2025-01-09 21:25:59'),
(1304, 72, 'Save Service', 'Saved services: Carwash', 0, '2025-01-09 21:26:10'),
(1305, 72, 'Save Service', 'Saved services: Premium Wash', 0, '2025-01-09 21:26:27'),
(1306, 72, 'Save Vehicle Size', 'Saved vehicle size: Small', 0, '2025-01-09 21:27:31'),
(1307, 72, 'Save Vehicle Size', 'Saved vehicle size: Medium', 0, '2025-01-09 21:27:36'),
(1308, 72, 'Save Vehicle Size', 'Saved vehicle size: Large', 0, '2025-01-09 21:27:40'),
(1309, 72, 'Save Vehicle Size', 'Saved vehicle size: X-Large', 0, '2025-01-09 21:27:49'),
(1310, 72, 'Save Vehicle Size', 'Saved vehicle size: XX-Large', 0, '2025-01-09 21:27:56'),
(1311, 72, 'Save Pricing', 'Saved pricing for service ID: 8 and size ID: 9', 0, '2025-01-09 21:28:34'),
(1312, 72, 'Save Promo', 'Saved new promo: Package 1', 0, '2025-01-09 21:31:21'),
(1313, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 5', 0, '2025-01-09 21:32:15'),
(1314, 72, 'Update information', 'Updated information of: Admin Nistrator', 0, '2025-01-09 21:33:13'),
(1315, 72, 'Update profile', 'Updated profile picture', 0, '2025-01-09 21:33:23'),
(1316, 72, 'Change password', 'Changed password from: Qwe123!@#', 0, '2025-01-09 21:34:00'),
(1317, 72, 'Update system setting', 'Updated system setting, Sample with ID: 5', 0, '2025-01-09 21:34:14'),
(1318, 72, 'Update system setting', 'Updated system setting, 1 Elite Automotive with ID: 5', 0, '2025-01-09 21:34:21'),
(1319, 72, 'Update system setting', 'Updated system setting, 1 Elite Automotive with ID: 5', 0, '2025-01-09 21:34:38'),
(1320, 72, 'Update system setting', 'Updated system setting, 1 Elite Automotive with ID: 5', 0, '2025-01-09 21:34:50'),
(1321, 72, 'Save Pricing', 'Saved pricing for service ID: 8 and size ID: 10', 0, '2025-01-09 21:37:22'),
(1322, 88, 'Update information', 'Updated information of: Staff updated', 0, '2025-01-09 21:47:13'),
(1323, 66, 'Update information', 'Updated information of: Erwins Son', 0, '2025-01-20 21:31:36'),
(1324, 66, 'Update information', 'Updated information of: Erwin Son', 0, '2025-01-20 21:31:40'),
(1325, 66, 'Update information', 'Updated information of: Erwins Son', 0, '2025-01-20 21:32:02'),
(1326, 66, 'Update information', 'Updated information of: Erwin Son', 0, '2025-01-20 21:32:05'),
(1327, 72, 'Update Customer', 'Updated Customer: Erwin Sons', 0, '2025-01-20 21:34:43'),
(1328, 72, 'Update Customer', 'Updated Customer: ssds ss', 0, '2025-01-20 21:34:51'),
(1329, 72, 'Add new Customer', 'Added new customer: dadsa sadsa with ID: 72', 0, '2025-01-20 21:35:07'),
(1330, 72, 'Save Service', 'Saved services: sa', 0, '2025-01-21 01:19:01'),
(1331, 72, 'Update Service', 'Updated services ID: 10', 0, '2025-01-21 01:19:06'),
(1332, 72, 'Update Service', 'Updated services ID: 8', 0, '2025-01-21 01:19:16'),
(1333, 72, 'Update Service', 'Updated services ID: 9', 0, '2025-01-21 01:19:20'),
(1334, 72, 'Update Service', 'Updated services ID: 9', 0, '2025-01-21 01:19:25'),
(1335, 72, 'Save Promo', 'Saved new promo: sss', 0, '2025-01-21 01:26:14'),
(1336, 72, 'Save Promo', 'Saved new promo: dsad', 0, '2025-01-21 01:27:12'),
(1337, 72, 'Save Promo', 'Saved new promo: ss', 0, '2025-01-21 01:28:47'),
(1338, 72, 'Update Promo', 'Updated promo ID: 8', 0, '2025-01-21 01:28:55'),
(1339, 72, 'Update Promo', 'Updated promo ID: 5', 0, '2025-01-21 01:29:57'),
(1340, 72, 'Update Service', 'Updated services ID: 8', 0, '2025-01-21 08:35:06'),
(1341, 72, 'Update Service', 'Updated promo ID: 7', 0, '2025-01-21 08:43:08'),
(1342, 72, 'Update Service', 'Updated services ID: 10', 0, '2025-01-21 08:54:52'),
(1343, 72, 'Save Pricing', 'Saved pricing for service ID: 9 and size ID: 9', 0, '2025-01-21 08:55:01'),
(1344, 72, 'Save Pricing', 'Saved pricing for service ID: 9 and size ID: 10', 0, '2025-01-21 08:55:07'),
(1345, 72, 'Save Pricing', 'Saved pricing for service ID: 10 and size ID: 10', 0, '2025-01-21 08:55:15'),
(1346, 72, 'Save Pricing', 'Saved pricing for service ID: 10 and size ID: 12', 0, '2025-01-21 08:55:21'),
(1347, 72, 'Update Promo', 'Updated promo ID: 8', 0, '2025-01-21 08:56:21'),
(1348, 72, 'Update Promo', 'Updated promo ID: 6', 0, '2025-01-21 08:56:31'),
(1349, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 5', 0, '2025-01-21 08:56:47'),
(1350, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 5', 0, '2025-01-21 08:56:54'),
(1351, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 8', 0, '2025-01-21 08:57:01'),
(1352, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 8', 0, '2025-01-21 08:57:08'),
(1353, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 8', 0, '2025-01-21 08:57:17'),
(1354, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 6', 0, '2025-01-21 08:57:24'),
(1355, 72, 'Save Promo Pricing', 'Saved promo pricing for promo ID: 6', 0, '2025-01-21 08:57:30'),
(1356, 72, 'Update Service', 'Updated promo ID: 5', 0, '2025-01-21 08:57:42');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_ID` int(11) NOT NULL,
  `customer_ID` int(11) NOT NULL,
  `model` varchar(50) NOT NULL,
  `brand` varchar(50) NOT NULL,
  `plate_number` varchar(50) NOT NULL,
  `vehicle_images` varchar(255) NOT NULL,
  `booking_type` enum('service','promo') NOT NULL,
  `reference_ID` int(11) NOT NULL,
  `vehicle_size_ID` int(11) NOT NULL,
  `booking_date` datetime NOT NULL,
  `booking_time` time NOT NULL,
  `proof_of_payment` varchar(255) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Rejected','Cancelled') DEFAULT 'Pending',
  `date_confirmed` datetime DEFAULT NULL,
  `date_rejected` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_ID`, `customer_ID`, `model`, `brand`, `plate_number`, `vehicle_images`, `booking_type`, `reference_ID`, `vehicle_size_ID`, `booking_date`, `booking_time`, `proof_of_payment`, `total_price`, `status`, `date_confirmed`, `date_rejected`, `created_at`) VALUES
(10, 74, 'dsadsads', 'dada', 'dsada', '1737411922_678ecd520afac.jpg', 'service', 8, 10, '2025-01-29 00:00:00', '09:25:00', '1737411922_678ecd520b528.jpg', 180.00, 'Pending', '2025-01-21 07:32:02', '2025-01-21 07:38:14', '2025-01-20 22:25:22'),
(11, 74, 'cxzcc', 'cxzczc', 'cxzccz', '1737423056_678ef8d061728.jpg', 'promo', 5, 9, '2025-02-03 00:00:00', '11:30:00', '1737423056_678ef8d0619ca.jpg', 550.00, 'Pending', NULL, NULL, '2025-01-21 01:30:56');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_ID` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) NOT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `unit_street_num` varchar(255) NOT NULL,
  `barangay` varchar(255) NOT NULL,
  `city_municipality` varchar(255) NOT NULL,
  `province` varchar(255) NOT NULL,
  `zip_code` varchar(20) DEFAULT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_img` varchar(255) DEFAULT NULL,
  `is_password_changed` tinyint(1) DEFAULT 0 COMMENT '0=False, 1=True',
  `is_verified` enum('Verified','Unverified') NOT NULL DEFAULT 'Unverified',
  `verification_code` varchar(10) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_ID`, `firstname`, `middlename`, `lastname`, `suffix`, `gender`, `birthdate`, `unit_street_num`, `barangay`, `city_municipality`, `province`, `zip_code`, `contact`, `email`, `password`, `profile_img`, `is_password_changed`, `is_verified`, `verification_code`, `created_at`) VALUES
(66, 'Erwin', '', 'Sons', '', 'Male', '0000-00-00', 'Salpe', 'Salpe', 'Salpe', 'Salpe', '', '9321321312', 'sonerwsin12@gmail.com', '$2y$10$VgB88MxL20NeyYrzTET9Fe6MAdzWg/7MjHoZhG.ISVtMDBFHUniA2', 'avatar.png', 1, 'Verified', '405262', '2025-01-09 21:13:19'),
(67, 'dsad', 'adadad', 'adad', 'ada', 'Male', '2006-03-01', 'dsad', 'adad', 'adad', 'adsadsad', 'adadsa', '9676574542', 'dummy@gmail.com', '$2y$10$olAmmSMQ0Jid2QEd72R19uw5y4JmvxzhtmOyq34KQNt3V7vjcyjeW', 'avatar.png', 0, 'Verified', NULL, '2025-01-09 21:15:56'),
(68, 'sad', 'sadad', 'sadas', 'dasd', 'Male', '0000-00-00', 'dsada', 'dsada', 'dasd', 'dsa', '', '9545465465', 'sfds@gmail.com', '$2y$10$SCxs9qsjlWNYea8N8vys8OLKR.eeAY9vMrt3VFHCuff67cDQMdonm', 'avatar.png', 0, 'Unverified', NULL, '2025-01-20 21:23:28'),
(69, 'dsa', 'sds', 'new', 'new', 'Male', '0000-00-00', 'new', 'new', 'new', 'new', '', '9646465645', 'new@gmail.com', '$2y$10$KFiHv6S.8tRBxyT.QhguTO3q6ODSTakeeoJVOYC5nGE9T8XRAbV7m', 'avatar.png', 0, 'Unverified', NULL, '2025-01-20 21:24:44'),
(71, 'ssds', 's', 'ss', 'sss', 'Male', '0000-00-00', 'dsa', 'ds', 'dsada', 'da', '', '9765746557', 'sore@gmail.com', '$2y$10$NXBtXY09xQz6jgR1tuOgkO6nyoQb9Kfz59/Ipi3Svn2K6SuV/CX7m', 'avatar.png', 0, 'Unverified', NULL, '2025-01-20 21:29:03'),
(72, 'dadsa', 'dsa', 'sadsa', '', 'Male', '0000-00-00', 'sss', 'sss', 'sss', 'sss', '', '9534654654', 'dddd@gmail.com', '$2y$10$VgB88MxL20NeyYrzTET9Fe6MAdzWg/7MjHoZhG.ISVtMDBFHUniA2', 'avatar.png', 1, 'Verified', NULL, '2025-01-20 21:35:07'),
(73, 'new', 'new', 'new', 'new', 'Male', NULL, 'new', 'new', 'new', 'new', NULL, '9487687646', 'newnew@gmail.com', '$2y$10$0hh4CKfu5r53guRUt40LWeMAtfu/DyWdmGTW2dHhX5xAAhaG9qYce', 'avatar.png', 0, 'Unverified', NULL, '2025-01-20 21:43:53'),
(74, 'dsad', 'asad', 'adas', 'dada', 'Male', NULL, 'dsadad', 'sada', 'ada', 'da', NULL, '9675765765', 'sonerwin12@gmail.com', '$2y$10$6ZvZkl9Fh657plLp6Igg1e6eCM7D/4mpKy3BCC/e3hVgvSzP9zZA2', 'avatar.png', 0, 'Verified', NULL, '2025-01-20 21:47:04');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `attempt_ID` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `attempts` int(11) DEFAULT 0,
  `last_attempt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`attempt_ID`, `email`, `attempts`, `last_attempt`) VALUES
(41, 'customer@gmail.com', 2, '2025-01-21 19:11:17');

-- --------------------------------------------------------

--
-- Table structure for table `log_history`
--

CREATE TABLE `log_history` (
  `log_Id` int(11) NOT NULL,
  `user_ID` int(11) NOT NULL,
  `login_datetime` datetime NOT NULL,
  `logout_datetime` datetime DEFAULT NULL,
  `logout_remarks` int(11) NOT NULL DEFAULT 0 COMMENT '0=Logged out successfully, 1=Unable to logout last login',
  `usertype` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `log_history`
--

INSERT INTO `log_history` (`log_Id`, `user_ID`, `login_datetime`, `logout_datetime`, `logout_remarks`, `usertype`) VALUES
(849, 67, '2025-01-10 05:16:29', NULL, 0, 'Customer'),
(850, 66, '2025-01-10 05:21:55', '2025-01-10 05:26:40', 0, 'Customer'),
(851, 72, '2025-01-10 05:22:17', '2025-01-10 05:57:19', 0, 'Administrator'),
(852, 66, '2025-01-10 05:35:29', '2025-01-10 05:46:18', 0, 'Customer'),
(853, 88, '2025-01-10 05:47:02', NULL, 0, 'Staff'),
(854, 66, '2025-01-10 05:58:39', '2025-01-10 06:02:46', 0, 'Customer'),
(855, 72, '2025-01-10 06:09:17', '2025-01-10 06:24:17', 0, 'Administrator'),
(856, 66, '2025-01-13 18:37:57', '2025-01-13 18:39:17', 0, 'Customer'),
(857, 66, '2025-01-13 18:39:47', '2025-01-13 18:43:42', 0, 'Customer'),
(858, 72, '2025-01-20 23:16:17', NULL, 1, 'Administrator'),
(859, 66, '2025-01-21 04:23:24', '2025-01-21 04:26:29', 0, 'Customer'),
(860, 72, '2025-01-21 04:27:37', NULL, 1, 'Administrator'),
(861, 66, '2025-01-21 04:32:28', '2025-01-21 05:20:09', 0, 'Customer'),
(862, 66, '2025-01-21 05:29:43', '2025-01-21 05:36:39', 0, 'Customer'),
(863, 66, '2025-01-21 05:39:59', '2025-01-21 05:40:04', 0, 'Customer'),
(864, 66, '2025-01-21 05:39:59', '2025-01-21 05:40:04', 0, 'Customer'),
(865, 72, '2025-01-21 05:43:22', '2025-01-21 05:43:27', 0, 'Customer'),
(866, 73, '2025-01-21 05:44:07', NULL, 0, 'Customer'),
(867, 74, '2025-01-21 05:47:56', NULL, 0, 'Customer'),
(868, 74, '2025-01-21 05:48:40', NULL, 0, 'Customer'),
(869, 74, '2025-01-21 16:15:21', '2025-01-21 17:06:57', 0, 'Customer'),
(870, 72, '2025-01-21 16:19:53', NULL, 1, 'Administrator'),
(871, 74, '2025-01-21 17:19:32', NULL, 0, 'Customer'),
(872, 72, '2025-01-21 18:35:10', NULL, 0, 'Administrator'),
(873, 74, '2025-01-21 19:11:26', NULL, 0, 'Customer');

-- --------------------------------------------------------

--
-- Table structure for table `pricing`
--

CREATE TABLE `pricing` (
  `price_ID` int(11) NOT NULL,
  `service_ID` int(11) NOT NULL,
  `size_ID` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pricing`
--

INSERT INTO `pricing` (`price_ID`, `service_ID`, `size_ID`, `price`, `created_at`) VALUES
(9, 8, 9, 150.00, '2025-01-09 21:28:34'),
(10, 8, 10, 180.00, '2025-01-09 21:37:22'),
(11, 9, 9, 100.00, '2025-01-21 08:55:01'),
(12, 9, 10, 200.00, '2025-01-21 08:55:07'),
(13, 10, 10, 150.00, '2025-01-21 08:55:15'),
(14, 10, 12, 500.00, '2025-01-21 08:55:21');

-- --------------------------------------------------------

--
-- Table structure for table `promo`
--

CREATE TABLE `promo` (
  `promo_ID` int(11) NOT NULL,
  `promo_name` varchar(255) NOT NULL,
  `promo_desc` text NOT NULL,
  `promo_duration` varchar(255) NOT NULL,
  `promo_status` enum('Available','Unavailable') NOT NULL DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promo`
--

INSERT INTO `promo` (`promo_ID`, `promo_name`, `promo_desc`, `promo_duration`, `promo_status`, `created_at`) VALUES
(5, 'Package 1', 'Premium Carwash, Back-to-Zero or Engine Wash', 'dsa', 'Unavailable', '2025-01-09 21:31:21'),
(6, 'Package 3', 'sdsdsd', '5 hrs', 'Available', '2025-01-21 01:26:14'),
(7, 'dsad', 'sadada', '', 'Unavailable', '2025-01-21 01:27:12'),
(8, 'Package 2', 'dsds', '23', 'Available', '2025-01-21 01:28:47');

-- --------------------------------------------------------

--
-- Table structure for table `promo_pricing`
--

CREATE TABLE `promo_pricing` (
  `promo_pricing_ID` int(11) NOT NULL,
  `promo_ID` int(11) NOT NULL,
  `size_ID` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promo_pricing`
--

INSERT INTO `promo_pricing` (`promo_pricing_ID`, `promo_ID`, `size_ID`, `price`, `created_at`) VALUES
(6, 5, 9, 550.00, '2025-01-09 21:32:15'),
(7, 5, 10, 400.00, '2025-01-21 08:56:47'),
(8, 5, 11, 450.00, '2025-01-21 08:56:54'),
(9, 8, 9, 100.00, '2025-01-21 08:57:01'),
(10, 8, 10, 150.00, '2025-01-21 08:57:08'),
(11, 8, 11, 200.00, '2025-01-21 08:57:17'),
(12, 6, 9, 450.00, '2025-01-21 08:57:24'),
(13, 6, 12, 500.00, '2025-01-21 08:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `public_concerns`
--

CREATE TABLE `public_concerns` (
  `msg_ID` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(70) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `is_read` int(11) NOT NULL DEFAULT 0 COMMENT '0=Unread, 1=Read',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_ID` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `service_desc` text NOT NULL,
  `services_duration` varchar(255) NOT NULL,
  `service_status` enum('Available','Unavailable') NOT NULL DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_ID`, `service_name`, `service_desc`, `services_duration`, `service_status`, `created_at`) VALUES
(8, 'Carwash', 'Sample', '5 mins', 'Unavailable', '2025-01-09 21:26:10'),
(9, 'Premium Wash', 'Sample ulit', '1 hour', 'Available', '2025-01-09 21:26:27'),
(10, 'Wa ra', 'dsada', '30 minsss - 1 hour', 'Available', '2025-01-21 01:19:01');

-- --------------------------------------------------------

--
-- Table structure for table `system_settings`
--

CREATE TABLE `system_settings` (
  `Id` int(11) NOT NULL,
  `system_name` varchar(255) NOT NULL,
  `about_us` text NOT NULL,
  `address` text NOT NULL,
  `email` varchar(50) NOT NULL,
  `contact` varchar(50) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `gallery` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0=Inactive, 1=Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (`Id`, `system_name`, `about_us`, `address`, `email`, `contact`, `logo`, `gallery`, `status`, `created_at`) VALUES
(5, '1 Elite Automotive', 'Located at 0025 Blk 11 Don Mariano Marcos Ave., Commonwealth Extension, Fairview, Quezon City, 1 Elite Automotive provides top-quality auto services to car owners across the area. We proudly serve Fairview and surrounding communities with expert detailing, maintenance, and repair services. No matter where you are in Quezon City, trust that the skilled team at 1 Elite Automotive is ready to meet all your car care needs with professionalism and precision.\r\n\r\nTop-notch Service\r\n1 Elite Automotive is your one-stop destination for all your car care needs. Founded on a passion for excellence, our shop is driven by a commitment to provide top-tier automotive services that exceed expectations. From meticulous detailing to precise maintenance and repair, we treat every car like it\'s our own.\r\n\r\nSkilled Professionals\r\nOur team is made up of highly skilled professionals who bring years of expertise and an eye for detail to every job. We understand that your vehicle is more than just a mode of transportation—it\'s an investment, a statement, and a part of your daily life. That’s why we focus on delivering not just services, but experiences that leave your car looking, feeling, and running its best.\r\n\r\nQuality You Can Trust\r\nAt 1 Elite Automotive, we combine cutting-edge technology with old-fashioned care, ensuring that every car receives the attention it deserves. Whether you\'re looking for a quick tune-up, a complete detailing, or specialized repairs, we’ve got you covered.\r\n\r\nIT BEGAN WITH A PASSION...\r\nEARL NUCUM\r\nFOUNDER & CEO\r\nAt 1 Elite Automotive, founded by Earl Nucum, we are a team of automotive professionals dedicated to providing premium car care. We specialize in expert detailing, precision maintenance, and repairs that keep your vehicle in peak condition. Our commitment to quality is simple: “Excellence is found in the details.” Every service we provide is driven by our passion for perfection, ensuring your car looks and performs at its absolute best.', '0025 Blk 11 Don Mariano Marcos Ave., Commonwealth Extension, Fairview, Quezon City', 'oneeliteautomotive@gmail.com', '09151472005', '1736399672.png', '1733507574_0.jpg,1733507574_1.jpg,1733507574_2.jpg', 1, '2024-09-27 10:27:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_ID` int(11) NOT NULL,
  `firstname` varchar(100) DEFAULT NULL,
  `middlename` varchar(100) DEFAULT NULL,
  `lastname` varchar(100) DEFAULT NULL,
  `suffix` varchar(100) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `unit_street_num` varchar(100) DEFAULT NULL,
  `barangay` varchar(100) NOT NULL,
  `city_municipality` varchar(100) NOT NULL,
  `province` varchar(100) NOT NULL,
  `zip_code` varchar(10) NOT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `user_type` enum('Owner','Staff','Administrator') NOT NULL DEFAULT 'Owner',
  `verification_code` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_ID`, `firstname`, `middlename`, `lastname`, `suffix`, `gender`, `birthdate`, `unit_street_num`, `barangay`, `city_municipality`, `province`, `zip_code`, `contact`, `email`, `password`, `image`, `user_type`, `verification_code`, `created_at`) VALUES
(72, 'Admin', '', 'Nistrator', 'Samplegss', 'Female', '1994-02-17', 'A', 'B', 'C', 'D', 'E', '9359428962', 'admin@gmail.com', '$2y$10$1Dzx7lUs3NtoXs7zYqYxkuYAiNvS1u7NVTO/z2vn/UH4EgowItqJG', '1736458403.png', 'Administrator', NULL, '2024-08-11 16:00:00'),
(88, 'Staff', '', 'updated', '', 'Female', '1989-03-02', 'Docot', 'Docot', 'Docots', 'Docot', '2121', '9359428922', 'staff@gmail.com', '$2y$10$1Dzx7lUs3NtoXs7zYqYxkuYAiNvS1u7NVTO/z2vn/UH4EgowItqJG', '1732627543.jpg', 'Staff', NULL, '2024-08-14 19:21:25'),
(191, 'sam', 'sam', 'sam', 'sam', 'Female', '1997-01-28', 'sam', 'sam', 'sam', 'sam', 'sam', '9654424324', 'owner@gmail.com', '$2y$10$1Dzx7lUs3NtoXs7zYqYxkuYAiNvS1u7NVTO/z2vn/UH4EgowItqJG', 'avatar.png', 'Owner', NULL, '2025-01-09 10:57:20');

-- --------------------------------------------------------

--
-- Table structure for table `vehiclesizes`
--

CREATE TABLE `vehiclesizes` (
  `size_ID` int(11) NOT NULL,
  `size_name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehiclesizes`
--

INSERT INTO `vehiclesizes` (`size_ID`, `size_name`, `created_at`) VALUES
(9, 'Small', '2025-01-09 21:27:31'),
(10, 'Medium', '2025-01-09 21:27:36'),
(11, 'Large', '2025-01-09 21:27:40'),
(12, 'X-Large', '2025-01-09 21:27:49'),
(13, 'XX-Large', '2025-01-09 21:27:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_trail`
--
ALTER TABLE `audit_trail`
  ADD PRIMARY KEY (`audit_ID`),
  ADD KEY `user_ID` (`user_ID`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_ID`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_ID`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`attempt_ID`);

--
-- Indexes for table `log_history`
--
ALTER TABLE `log_history`
  ADD PRIMARY KEY (`log_Id`),
  ADD KEY `fk_user_id` (`user_ID`);

--
-- Indexes for table `pricing`
--
ALTER TABLE `pricing`
  ADD PRIMARY KEY (`price_ID`),
  ADD KEY `service_id` (`service_ID`),
  ADD KEY `size_id` (`size_ID`);

--
-- Indexes for table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`promo_ID`);

--
-- Indexes for table `promo_pricing`
--
ALTER TABLE `promo_pricing`
  ADD PRIMARY KEY (`promo_pricing_ID`),
  ADD KEY `promo_pricing_ibfk_1` (`promo_ID`),
  ADD KEY `size_promo_pricing_ibfk_1` (`size_ID`);

--
-- Indexes for table `public_concerns`
--
ALTER TABLE `public_concerns`
  ADD PRIMARY KEY (`msg_ID`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_ID`);

--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_ID`);

--
-- Indexes for table `vehiclesizes`
--
ALTER TABLE `vehiclesizes`
  ADD PRIMARY KEY (`size_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_trail`
--
ALTER TABLE `audit_trail`
  MODIFY `audit_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1357;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `attempt_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `log_history`
--
ALTER TABLE `log_history`
  MODIFY `log_Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=874;

--
-- AUTO_INCREMENT for table `pricing`
--
ALTER TABLE `pricing`
  MODIFY `price_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `promo`
--
ALTER TABLE `promo`
  MODIFY `promo_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `promo_pricing`
--
ALTER TABLE `promo_pricing`
  MODIFY `promo_pricing_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `public_concerns`
--
ALTER TABLE `public_concerns`
  MODIFY `msg_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `vehiclesizes`
--
ALTER TABLE `vehiclesizes`
  MODIFY `size_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `promo_pricing`
--
ALTER TABLE `promo_pricing`
  ADD CONSTRAINT `promo_pricing_ibfk_1` FOREIGN KEY (`promo_ID`) REFERENCES `promo` (`promo_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `size_promo_pricing_ibfk_1` FOREIGN KEY (`size_ID`) REFERENCES `vehiclesizes` (`size_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
