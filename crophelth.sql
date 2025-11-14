-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 01, 2025 at 07:06 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.0.19

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crophelth`
--

-- --------------------------------------------------------

--
-- Table structure for table `farmer`
--

CREATE TABLE `farmer` (
  `fname` varchar(50) NOT NULL,
  `countryname` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `districtname` varchar(50) NOT NULL,
  `area` varchar(70) NOT NULL,
  `pincode` int(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phonno` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `farmer`
--

INSERT INTO `farmer` (`fname`, `countryname`, `state`, `districtname`, `area`, `pincode`, `email`, `phonno`) VALUES
('Narayan sangle', 'india', 'maharashtra', 'beed', 'shirur', 466116, 'narayanvs726@gmail.com', '9623327931'),
('Sakshi', 'india', 'maharashtra', 'sangli', 'Ashta', 415315, 'sp@gamil.com', '1122334455');

-- --------------------------------------------------------

--
-- Table structure for table `farmer_product`
--

CREATE TABLE `farmer_product` (
  `pimg` varchar(100) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pcompany` varchar(100) NOT NULL,
  `pprice` varchar(100) NOT NULL,
  `description` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `farmer_product`
--

INSERT INTO `farmer_product` (`pimg`, `pname`, `pcompany`, `pprice`, `description`) VALUES
('images.jpg', ' A Grade Quality Maize', 'Amol', '24', '	\r\nA Grade Quality Maize\r\nI have the availability of A Grade Quality Maize for sale in Moradabad. The quantity available is 100 at Rs. 24.00 per Kg. For further discussions, interested genuine buyers ..'),
('rice.jpeg', 'Rice', 'basmati', '33', 'When describing rice for a seller, you should include details about the variety (e.g., Basmati, Jasmine, Arborio), grain length, texture (long, medium, short grain), color, quality grade (premium, medium, bulk), growing region, cooking characteristics (fluffy, sticky), and any special features like low-sodium or organic certification to accurately represent the product and appeal to potential buyers'),
('weat.png', 'Wheat', 'ADM Milling,', '50', 'a cereal grain that is a grass that is grown for its seed. It is a vital part of the human diet and is used to make bread, pasta, and other products. '),
('groundnut.jpeg', 'Groundnuts', 'Bhumandalam Seeds Producer Company', '120', 'High-quality, freshly harvested groundnuts (peanuts) with plump, well-filled kernels, available in various sizes and varieties,'),
('Turmeric.jpg', 'Turmeric', 'Jivika Naturals', '60', 'Turmeric is a vibrant, golden-yellow spice derived from the dried rhizome (underground stem) of the Curcuma longa plant'),
('clove.jpg', 'Clove (Laung)', 'Amol farm', '20', 'The flavour of cloves is intense, spicy, and slightly sweet. Cloves are flower buds. They are frequently used as a flavour for meat and pastries, as well as for tempering (tadka). Several Ayurvedic treatments also use cloves. Cloves are excellent and ideal for giving your food a delicious taste.');

-- --------------------------------------------------------

--
-- Table structure for table `f_orders`
--

CREATE TABLE `f_orders` (
  `pname` varchar(100) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `price` varchar(100) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `num` varchar(20) NOT NULL,
  `state` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `sub_district` varchar(50) NOT NULL,
  `area` varchar(50) NOT NULL,
  `pincode` varchar(20) NOT NULL,
  `payment_method` varchar(100) NOT NULL,
  `payment_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `f_orders`
--

INSERT INTO `f_orders` (`pname`, `sname`, `price`, `fname`, `num`, `state`, `district`, `sub_district`, `area`, `pincode`, `payment_method`, `payment_status`) VALUES
(' A Grade Quality Maize', 'Amol', '24', 'Narayan Vishnu Sangale', '9623327931', 'Maharasra', 'pune', 'haveli', 'chinchwad', '431126', 'Credit Card', 'Pending'),
('Turmeric', 'Jivika Naturals', '60', 'sakshi pawar', '8976789087', 'Maharashtra', 'satara', 'karad', 'karad', '466116', 'Debit Card', 'Pending'),
(' A Grade Quality Maize', 'Amol', '24', 'Narayan Vishnu Sangale', '08459958549', 'Maharasrea', 'pune', 'haveli', 'pune', '431126', 'UPI', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `h_hirelabour`
--

CREATE TABLE `h_hirelabour` (
  `nwork` varchar(100) NOT NULL,
  `con` varchar(20) NOT NULL,
  `onername` varchar(100) NOT NULL,
  `workplace` varchar(100) NOT NULL,
  `workername` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `h_hirelabour`
--

INSERT INTO `h_hirelabour` (`nwork`, `con`, `onername`, `workplace`, `workername`) VALUES
('cutting wood', '8989898989', 'narayan', '123', 'vijay Survase'),
('cutting wood', '8989898989', 'narayan', '123', 'vijay Survase'),
('cutting wood', '8989898989', 'narayan', 'pune', 'swapnil pawar'),
('cutting wood', '8989898989', 'narayan', 'pune', 'ajay waybase'),
('cutting wood', '8989898989', 'narayan', 'pune', 'swapnil pawar'),
('cutting wood', '8989898989', 'narayan', 'pune', 'swapnil pawar'),
('general', '8989898989', 'Sakshi', 'sangli', 'Omkar Kadam');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `usertype` varchar(50) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`usertype`, `user_name`, `password`) VALUES
('shopkeeper', 'aa', '11'),
('labour', 'ajay', '123'),
('labour', 'dipak', '777'),
('admin', 'narayan', 'adcet'),
('farmer', 'narayanns726@gmail.com', 'pass'),
('farmer', 'narayanvs726@gmail.com', '123'),
('labour', 'niraj', '121'),
('labour', 'omkar', '123'),
('labour', 'prathamesh', '121'),
('rental services', 'ram', '123'),
('labour', 'shardul', '121'),
('labour', 'shivam', '121'),
('farmer', 'sp@gamil.com', '123'),
('labour', 'swapnil', '123'),
('labour', 'vijay', '123'),
('shopkeeper', 'yash', '111');

-- --------------------------------------------------------

--
-- Table structure for table `l_labour`
--

CREATE TABLE `l_labour` (
  `name` varchar(100) NOT NULL,
  `number` varchar(20) NOT NULL,
  `work` varchar(100) NOT NULL,
  `limg` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `l_labour`
--

INSERT INTO `l_labour` (`name`, `number`, `work`, `limg`, `address`) VALUES
('vishal shinde', '8989898989', 'Sowing or Planting', 'IMG20241218091642.jpg', 'At post Ghargon beed'),
('vijay Survase', '9022206236', 'Cultivation Of Agricultural Land', 'IMG20241218082510.jpg', 'at post Ghargo TQ.Dist. BEED'),
('yash Ajay Kadav', '9089898981', 'Spraying', 'IMG20241217201400.jpg', 'at post Dighanchi Dist.Sangli'),
('yash Ajay Kadav', '9089898981', 'Spraying', 'IMG20241217201400.jpg', 'at post Dighanchi Dist.Sangli'),
('swapnil pawar', '9075975787', 'Spraying', 'IMG20241219094037.jpg', 'at post chakrwadi tq.dist beed'),
('ajay waybase', '7878787875', 'Seeding', 'IMG20240816130742.jpg', 'Dist.Pune Tq. Haveli'),
('Shardul prashant  Mane', '9623327931', 'Sowing or Planting', 'WhatsApp Image 2025-02-18 at 09.07.36_6b367f81.jpg', 'Annasaheb Dange College of Engineering and technology Ashta 466116'),
('Niraj Sharma', '9623327931', 'Threshing', 'WhatsApp Image 2025-02-18 at 09.08.18_2b53b16c.jpg', 'Annasaheb Dange College of Engineering and technology Ashta 466116'),
('Vivek Mane', '8459958549', 'Seeding', 'WhatsApp Image 2025-02-18 at 09.09.12_811c8ec1.jpg', 'Satara '),
('prathamesh Gaykwad', '9623327931', 'Sowing or Planting', 'WhatsApp Image 2025-02-18 at 09.09.12_d4eac0ef.jpg', 'AT POST SHIRURGHAT'),
('Shivam Gokhle', '9623327926', 'Sowing or Planting', 'WhatsApp Image 2025-02-18 at 09.07.51_a073b855.jpg', 'AT POST SHIRURGHAT'),
('Omkar Kadam', '9607819307', 'Threshing', 'WhatsApp Image 2025-02-18 at 09.09.12_811c8ec1.jpg', 'Annasaheb Dange College of Engineering and technology Ashta 466116'),
('Ashutosh Jagdale', '8265034008', 'Cultivation Of Agricultural Land', 'ashu.jpg', 'Sangli TQ.Walwa Ashta');

-- --------------------------------------------------------

--
-- Table structure for table `orderproduct`
--

CREATE TABLE `orderproduct` (
  `pname` varchar(100) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `contact` int(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `district` varchar(100) NOT NULL,
  `subdistrict` varchar(100) NOT NULL,
  `area` varchar(100) NOT NULL,
  `pincode` varchar(50) NOT NULL,
  `payment` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orderproduct`
--

INSERT INTO `orderproduct` (`pname`, `sname`, `fullname`, `contact`, `state`, `district`, `subdistrict`, `area`, `pincode`, `payment`) VALUES
('mango', 'www', 'Vishnu Bhimrao Sangale', 2147483647, '5FB484F4-A27D-46BF-8368-81656DFBB157', 'beed', 'kaij', 'dd', '431126', 'Debit Card'),
('apple', 'xyz', 'Vishnu Bhimrao Sangale', 2147483647, '5FB484F4-A27D-46BF-8368-81656DFBB157', 'beed', 'kaij', 'Aannasaheb dange college of engineering ashta', '431126', 'UPI'),
('Metalaxyl', 'Metalaxyl', 'yash kadav', 888, 'maharastra', 'beed', 'kaij', 'kai', '431126', 'Debit Card'),
('Carbendazim', 'Carbendazim', 'Narayan Vishnu Sangale', 2147483647, 'Maharasrea', 'pune', 'kaij', 'Aannasaheb dange college of engineering ashta', '431126', 'UPI'),
('Carbendazim', 'Carbendazim', 'Narayan Vishnu Sangale', 2147483647, 'Maharasrea', 'pune', 'kaij', 'Aannasaheb dange college of engineering ashta', '431126', 'UPI'),
('Carbendazim', 'Carbendazim', 'Narayan Vishnu Sangale', 2147483647, 'Maharasrea', 'pune', 'kaij', 'Aannasaheb dange college of engineering ashta', '431126', 'UPI'),
('Imidacloprid', 'Bayer CropScience', 'Narayan sangle', 2147483647, 'Maharashtra', 'beed', 'kaij', 'karad', '466116', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', 'Narayan sangle', 2147483647, 'Maharashtra', 'beed', 'kaij', 'karad', '466116', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'UPI'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'UPI'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', '', 0, '', '', '', '', '', 'Credit Card'),
('Imidacloprid', 'Bayer CropScience', 'Yash Kadav', 2147483647, 'Maharashtra', '', '', '', '415315', 'Debit Card'),
('Imidacloprid', 'Bayer CropScience', 'Yash Kadav', 2147483647, 'Maharashtra', '', '', '', '415315', 'Debit Card');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `pname` varchar(255) NOT NULL,
  `sname` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `num` varchar(20) NOT NULL,
  `state` varchar(255) NOT NULL,
  `district` varchar(255) NOT NULL,
  `sub_district` varchar(255) NOT NULL,
  `area` varchar(255) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `payment_status` varchar(20) DEFAULT 'Pending',
  `payment_id` varchar(255) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `pname`, `sname`, `price`, `fname`, `num`, `state`, `district`, `sub_district`, `area`, `pincode`, `payment_method`, `payment_status`, `payment_id`, `order_date`) VALUES
(1, 'Imidacloprid', 'Bayer CropScience', '1000.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-17 12:45:08'),
(2, 'Imidacloprid', 'Bayer CropScience', '1000.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-17 12:47:23'),
(3, 'Imidacloprid', 'Bayer CropScience', '1000.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-17 13:28:42'),
(4, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-17 13:32:14'),
(5, 'Imidacloprid', 'Bayer CropScience', '1000.00', 'Yash Kadav', '07028814645', 'Maharashtra', '', '', '', '415315', 'Debit Card', 'Pending', NULL, '2025-02-17 13:57:25'),
(6, 'Carbendazim', 'Carbendazim', '497.00', 'narayan', '09623327931', 'Maharashtra', 'beed', 'kaij', 'Aannasaheb dange college of engineering ashta', '466116', 'Debit Card', 'Pending', NULL, '2025-02-17 16:02:36'),
(7, 'Metalaxyl', 'Metalaxyl', '594.00', 'Narayan Vishnu Sangale', '09623327931', 'Maharasrea', 'pune', 'haveli', 'chinchwad', '431126', 'Debit Card', 'Pending', NULL, '2025-02-17 16:22:15'),
(8, 'Imidacloprid', 'Bayer CropScience', '1000.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-17 18:00:12'),
(9, 'Yamaraj', ' GSP Crop Science Pvt. Ltd.', '1624.00', 'Narayan sangle', '09623327931', 'Maharashtra', 'pune', 'haveli', 'chinchwad', '466116', 'Debit Card', 'Pending', NULL, '2025-02-17 18:35:59'),
(10, 'Carbendazim', 'Carbendazim', '497.00', 'Vishnu Bhimrao Sangale', '09623327931', '5FB484F4-A27D-46BF-8368-81656DFBB157', 'pune', 'haveli', 'chinchwad', '431126', 'Credit Card', 'Pending', NULL, '2025-02-18 07:01:14'),
(11, 'Metalaxyl', 'Metalaxyl', '594.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-18 08:29:08'),
(12, 'mango', 'tata', '2000.00', 'Ashutosh Jagdale', '9623327931', 'maharstra', 'Solapur', 'Pandharpur', 'Pandharpur', '431126', 'UPI', 'Pending', NULL, '2025-02-26 17:10:16'),
(13, 'Metalaxyl', 'Metalaxyl', '594.00', 'Narayan Vishnu Sangale', '9623327931', 'Maharasrea', 'sangli', 'walwa', 'walwa', '431126', 'Credit Card', 'Pending', NULL, '2025-02-27 09:19:48'),
(14, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-27 17:14:22'),
(15, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-27 17:18:35'),
(16, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-27 17:26:33'),
(17, 'Imidacloprid', 'Bayer CropScience', '1000.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-27 17:31:45'),
(18, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-27 17:44:21'),
(19, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-28 05:22:39'),
(20, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-28 07:32:27'),
(21, 'Imidacloprid', 'Bayer CropScience', '1000.00', 'Narayan sangle', '09623327931', 'Maharashtra', 'beed', 'haveli', 'karad', '466116', 'Debit Card', 'Pending', NULL, '2025-02-28 08:24:21'),
(22, 'Carbendazim', 'Carbendazim', '497.00', '', '', '', '', '', '', '', 'Credit Card', 'Pending', NULL, '2025-02-28 08:31:47'),
(23, 'Metalaxyl', 'Metalaxyl', '594.00', 'Narayan Vishnu Sangale', '9623327931', 'Maharasrea', 'beed', 'kaij', 'kaij', '431126', 'Credit Card', 'Pending', NULL, '2025-02-28 10:07:57'),
(24, 'Imidacloprid', 'Bayer CropScience', '1000.00', 'Vishnu Bhimrao Sangale', '09623327931', '5FB484F4-A27D-46BF-8368-81656DFBB157', 'pune', 'haveli', 'chinchwad', '431126', 'Credit Card', 'Pending', NULL, '2025-03-28 08:18:52');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `pimg` varchar(1000) NOT NULL,
  `pname` varchar(100) NOT NULL,
  `pcompany` varchar(200) NOT NULL,
  `pprice` int(100) NOT NULL,
  `description` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`pimg`, `pname`, `pcompany`, `pprice`, `description`) VALUES
('sm.jpeg', 'Imidacloprid', 'Bayer CropScience', 1000, ' A systemic insecticide belonging to the neonicotinoid group, effective against sucking insects like aphids, whiteflies, and termites.'),
('pro1.jpg', 'Carbendazim', 'Carbendazim', 497, 'A systemic fungicide used against powdery mildew, anthracnose, and other fungal infections in wheat, rice, and vegetables'),
('p2.jpeg', 'Metalaxyl', 'Metalaxyl', 594, 'A broad-spectrum strobilurin fungicide used to protect against major fungal diseases in rice, soybeans, and fruits.'),
('p4.jpg', 'Tricyclazole', 'Corteva Agriscience', 595, 'A specialty fungicide mainly used for controlling blast disease in rice crops.'),
('str.jpeg', 'mango', 'tata', 2000, 'Nice Product'),
('Simodis .jpg', 'Simodis ', 'Syngenta India Limited', 2640, 'Technical Name	9.2% w/w DC Isocycloseram\r\nDose	                  240 ML\r\nTarget Pests / Insects	Sucking\r\nMajor Crops	             Brinjal, cabbage, chilli, cotton, groundnut, soyabean\r\nCompany Name	    Syngenta'),
('yamaraj.jpg', 'Yamaraj', ' GSP Crop Science Pvt. Ltd.', 1624, 'Technical Name	TOLFENPYRAD 15% EC\r\nDose	40 ML / 15 LITERS WATER\r\nTarget Pests / Insects	Aphids, Jassids and Thrips\r\nMajor Crops	Cotton, Brinjal, Okra and other crops\r\nAction Mode	Broad Spectrum Insecticide, Contact and Stomach Action\r\nCompany Name	GSP Crop Science Pvt. Ltd.');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `farmer_id` varchar(50) NOT NULL,
  `report_name` varchar(255) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `r_orderproduct`
--

CREATE TABLE `r_orderproduct` (
  `id` int(11) NOT NULL,
  `R_pname` varchar(255) NOT NULL,
  `R_sname` varchar(255) NOT NULL,
  `R_fullname` varchar(255) NOT NULL,
  `R_contact` varchar(15) NOT NULL,
  `R_state` varchar(100) NOT NULL,
  `R_district` varchar(100) NOT NULL,
  `R_pincode` varchar(10) NOT NULL,
  `R_rental_days` int(11) NOT NULL,
  `R_base_price` decimal(10,2) NOT NULL,
  `R_offer_price` decimal(10,2) NOT NULL,
  `R_payment` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `r_orderproduct`
--

INSERT INTO `r_orderproduct` (`id`, `R_pname`, `R_sname`, `R_fullname`, `R_contact`, `R_state`, `R_district`, `R_pincode`, `R_rental_days`, `R_base_price`, `R_offer_price`, `R_payment`, `created_at`) VALUES
(1, 'rotar', 'rewst', 'Shardul mane', '9623327931', 'maharastra', 'beed', '431126', 1, '3000.00', '2500.00', 'UPI', '2025-01-29 19:29:13'),
(2, 'spray pump', 'tata', 'yash kadav', '9623327931', 'maharastra', 'sangli', '431126', 2, '2000.00', '100.00', 'Credit Card', '2025-01-29 19:32:31'),
(3, 'Mahindra B275 DI Tractor', 'Mahindra', 'Vishnu Bhimrao Sangale', '09623327931', '5FB484F4-A27D-46BF-8368-81656DFBB157', 'sangli', '431126', 2, '20000.00', '2000.00', 'UPI', '2025-01-30 03:12:41');

-- --------------------------------------------------------

--
-- Table structure for table `r_product`
--

CREATE TABLE `r_product` (
  `R_pimg` varchar(100) NOT NULL,
  `R_pname` varchar(100) NOT NULL,
  `R_pcompany` varchar(100) NOT NULL,
  `R_pprice` varchar(100) NOT NULL,
  `R_description` varchar(1500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `r_product`
--

INSERT INTO `r_product` (`R_pimg`, `R_pname`, `R_pcompany`, `R_pprice`, `R_description`) VALUES
('Laerance.jpg', 'Lawncare Grass Trimmer for Daily Rent', ' Lawncare', '1000', 'Lawncare Grass Trimmer for DailyRent\r\n'),
('cutter.jpg', ' Makita Brush Cutter', ' Makita', '1200', '\r\nMakita Brush Cutter for Daily Rent'),
('tractor.jpg', 'Mahindra B275 DI Tractor', 'Mahindra', '20000', 'Mahindra B275 DI Tractor for Daily Rent'),
('sprayer.jpg', 'AGRIMATE SPRAYER 8L AM-LCN 8L MANUAL-NEO', 'AGRIMATE ', '300', 'Easy to use & maintain | Can be used for spraying water, spraying diluted soluble chemicals |\r\nCan be used Indoor & Outdoor | Use few drops of oil for pump lubrication & longer life'),
('rotary.jpg', 'MANUAL ROTARY SEEDER', 'AM-MRS-12P-PRO', '500', 'Model: AM-MRS-12P-PRO \r\nPlant Spacing Range: 15-33 CM\r\nNumber of Pins: 12 nos'),
('drill.jpg', 'DRILL Agrimate Earth Augur W/O BIT', 'Agrimate Earth Augur W/O BIT', '600', 'Model: AM-6300EA-MS+   Engine type: Air-cooling 2 Stroke   Engine Power: 2.2Kw/ 6500 RPM/ 63 CC   Carburetor: Diaphragm Type   Fuel tank capacity: 1.2Ltr   \r\n\r\nSuitable Bit: 8\"/10\"  bit is optional accessory not included in the price');

-- --------------------------------------------------------

--
-- Table structure for table `r_shop`
--

CREATE TABLE `r_shop` (
  `R_owner` varchar(100) NOT NULL,
  `R_sname` varchar(100) NOT NULL,
  `R_saddress` varchar(300) NOT NULL,
  `R_ownumber` varchar(20) NOT NULL,
  `R_gst` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `r_shop`
--

INSERT INTO `r_shop` (`R_owner`, `R_sname`, `R_saddress`, `R_ownumber`, `R_gst`) VALUES
('sakshi', 'kmart', 'at pune', '1212121212', '121212121212121'),
('sachin', 'ttc', 'at haveli', '9623327931', '121212121212121'),
('sakshi', 'anant agro', '44', '12123', 'gg7888'),
('ram', 'raaaaam', 'beed', '12121208', '121212121212121'),
('NIRAJ', 'SHARMA', 'JAMMU', '7000289383', 'QIWJDIBIBSFAS978Y89A');

-- --------------------------------------------------------

--
-- Table structure for table `shop`
--

CREATE TABLE `shop` (
  `owner` varchar(100) NOT NULL,
  `sname` varchar(200) NOT NULL,
  `saddress` varchar(300) NOT NULL,
  `ownumber` varchar(20) NOT NULL,
  `gst` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `shop`
--

INSERT INTO `shop` (`owner`, `sname`, `saddress`, `ownumber`, `gst`) VALUES
('Pranali Pramod Pawar', 'AgroFarm', 'At.Sangli Tq.Walwa', '9090878787', '874923457634578');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `farmer`
--
ALTER TABLE `farmer`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD UNIQUE KEY `1` (`user_name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD KEY `farmer_id` (`farmer_id`);

--
-- Indexes for table `r_orderproduct`
--
ALTER TABLE `r_orderproduct`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `r_orderproduct`
--
ALTER TABLE `r_orderproduct`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`farmer_id`) REFERENCES `farmer` (`email`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
