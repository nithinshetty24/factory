-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 19, 2026 at 06:27 AM
-- Server version: 5.5.8
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `fac`
--
CREATE DATABASE `fac` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `fac`;

-- --------------------------------------------------------

--
-- Table structure for table `costs`
--

CREATE TABLE IF NOT EXISTS `costs` (
  `type` varchar(30) DEFAULT NULL,
  `price` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `costs`
--

INSERT INTO `costs` (`type`, `price`) VALUES
('sugar', '355');

-- --------------------------------------------------------

--
-- Table structure for table `facreg`
--

CREATE TABLE IF NOT EXISTS `facreg` (
  `fname` varchar(30) DEFAULT NULL,
  `foname` varchar(20) DEFAULT NULL,
  `floc` varchar(200) DEFAULT NULL,
  `pin` varchar(10) DEFAULT NULL,
  `sqft` varchar(10) DEFAULT NULL,
  `ftype` varchar(40) DEFAULT NULL,
  `otym` varchar(10) DEFAULT NULL,
  `ctym` varchar(10) DEFAULT NULL,
  `facid` int(11) NOT NULL AUTO_INCREMENT,
  `pass` varchar(30) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`facid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=22 ;

--
-- Dumping data for table `facreg`
--

INSERT INTO `facreg` (`fname`, `foname`, `floc`, `pin`, `sqft`, `ftype`, `otym`, `ctym`, `facid`, `pass`, `status`) VALUES
('Jaggery ', 'Nithin', 'near shamnur dvg', '577004', '4000', 'jaggery_unit', '10:00', '18:30', 1, 'nit1', 'accept'),
('Sweet Sugarcane', 'Aishwarya', 'kesrahalli cta', '57706', '5000', 'integrated_complex', '10:38', '16:44', 8, '4455', 'accept'),
('Sweet Sugar', 'sahana', 'bilichodu', '533660', '3000', 'ethanol_distillery', '08:00', '18:30', 9, 'sah9', 'accept'),
('Adithya reddy', 'Adithya sugarcane ma', 'Bilasanur ', '577601', '200', 'ethanol_distillery', '21:00', '18:00', 14, 'Adi14', 'accept'),
('shivu', 'Shivraj j', 'bilsunuru', '577536', '1300', 'integrated_complex', '08:00', '17:00', 18, 'Shi18', 'accept'),
('akash sugarcane', 'akash', 'harihara', '577336', '3000', 'crushing_mill', '10:18', '18:30', 19, 'aka19', 'accept'),
('bharath sugarcane factory', 'bharath', 'bethur', '123456', '100', 'crushing_mill', '10:00', '05:02', 20, 'bha20', 'accept'),
('ss mill', 'bhavni', 'jaydeva circle', '577000', '4498', 'refinery', '10:00', '05:00', 21, 'bha21', 'accept');

-- --------------------------------------------------------

--
-- Table structure for table `fareg`
--

CREATE TABLE IF NOT EXISTS `fareg` (
  `frname` varchar(30) DEFAULT NULL,
  `adrs` varchar(200) DEFAULT NULL,
  `cno` varchar(30) DEFAULT NULL,
  `pin` varchar(10) DEFAULT NULL,
  `acers` varchar(20) DEFAULT NULL,
  `bankno` varchar(30) DEFAULT NULL,
  `bname` varchar(30) DEFAULT NULL,
  `farid` int(3) NOT NULL AUTO_INCREMENT,
  `pass` varchar(40) DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `facid` varchar(3) DEFAULT NULL,
  PRIMARY KEY (`farid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=49 ;

--
-- Dumping data for table `fareg`
--

INSERT INTO `fareg` (`frname`, `adrs`, `cno`, `pin`, `acers`, `bankno`, `bname`, `farid`, `pass`, `status`, `facid`) VALUES
('Darshan', 'Mysore', '6360987656', '566009', '12', '3456789000', 'Canara Bank', 1, 'ammu@234', 'accept', '1'),
('Bharath', 'Harihara', '6363073543', '778890', '33', '1234567890', 'Canara Bank', 4, 'baru@567', 'accept', '1'),
('Akash md', 'shivmogga', '8808867673', '112233', '12', '87347891234', 'Canara Bank', 6, '4455', 'accept', '1'),
('Shivu', 'Busstand near dvg', '7978564321', '577333', '34', '02324567900', 'Kotak Bank', 12, 'Shivu@2345', 'accept', '9'),
('kariyappa', 'cheernahalli', '9887654789', '566003', '21', '88482894329384', 'DBS Bank', 13, 'Kariya@256', 'accept', '8'),
('yogesh', 'near bsnl haveri', '7975764321', '577663', '3', '854457854658', 'Canara Bank', 16, '3344', 'accept', '8'),
('bharath', 'bevinahalli', '9386745633', '533221', '4', '09876789032', 'IDFC', 19, '2233', 'accept', '9'),
('sahana', 'dvg', '23879473', '577514', '12', '87347891234', 'Canara Bank', 28, '2345', 'accept', '8'),
('Sahana', 'Davanagere', '6363073545', '577001', '5', '125874369', 'State of India', 30, '9900', 'accept', '1'),
('Aishwarya ', 'kesaralli,davanagere', '991086654', '2588960', '25', '21761649', 'canera bank', 31, 'aishu@10', 'accept', '1'),
('kavya', 'Davnagere bambo bazar', '669852347', '258935', '20', '5896475', 'DBS Bank', 34, 'kavu@11', 'accept', '9'),
('Adithya reddy', 'Harihar ', '7019308685', '577601', '200', '248434810197', 'CANARA BANK ', 35, 'adi@123', 'accept', '14'),
('Nayana', 'Anekal,jagular,davanagere', '985678455', '577002', '15', '1254659521', 'Canara Bank', 41, 'nayana', 'accept', '9'),
('sushma', 'chennagiri', '2563147892', '577002', '13', '125478933236', 'SBI', 44, 'sushma', 'Inactive', '8'),
('Adithya', 'kesrahalli', '7019308685', '577341', '10', '189718971411', 'post Bank', 45, '1234', 'accept', '18'),
('Adithya', 'Busstand near abbenahalli', '7019308685', '577341', '10', '189718971411', 'post Bank', 46, '1234', 'accept', '19'),
('yash', 'sps nagar', '1234567891', '577002', '3', '123456789121', 'Canara Bank', 47, 'yash', 'accept', '20'),
('vinutha', 'nittuvali', '9110875394', '577514', '11', '123456789094', 'kar bank', 48, '2004', 'accept', '21');

-- --------------------------------------------------------

--
-- Table structure for table `od`
--

CREATE TABLE IF NOT EXISTS `od` (
  `id` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `od`
--

INSERT INTO `od` (`id`) VALUES
('1033');

-- --------------------------------------------------------

--
-- Table structure for table `ohist`
--

CREATE TABLE IF NOT EXISTS `ohist` (
  `oid` varchar(10) DEFAULT NULL,
  `farid` varchar(3) DEFAULT NULL,
  `facid` varchar(3) DEFAULT NULL,
  `farname` varchar(40) DEFAULT NULL,
  `date` varchar(20) DEFAULT NULL,
  `quan` varchar(10) DEFAULT NULL,
  `variety` varchar(30) DEFAULT NULL,
  `price` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `ohist`
--

INSERT INTO `ohist` (`oid`, `farid`, `facid`, `farname`, `date`, `quan`, `variety`, `price`) VALUES
('1001', '13', ' 8', ' kariyappa', '2026-04-28', '25', 'Co 94012', '10000'),
('1002', '16', ' 8', ' yogesh', '2026-04-28', '26', 'Co 0238', '10400'),
('1003', '28', ' 8', ' sahana', '2026-04-28', '35', 'Co 94012', '14000'),
('1004', '41', ' 9', ' Nayana', '2026-04-28', '1500', 'Co 419', '532500'),
('1007', '13', ' 8', ' kariyappa', '2026-04-28', '100', 'CoVC 18061', '36600'),
('1009', '16', ' 8', ' yogesh', '2026-04-28', '100', 'Co 94012', '36600'),
('1010', '13', ' 8', ' kariyappa', '2026-04-28', '20', 'Co 0238', '7320'),
('1011', '16', ' 8', ' yogesh', '2026-04-28', '150', 'Co 94012', '54900'),
('1012', '1', ' 1', ' Darshan', '2026-04-28', '150', 'Co 86032', '54900'),
('1013', '13', ' 8', ' kariyappa', '2026-04-29', '200', 'Co 62175', '73200'),
('1014', '28', ' 8', ' sahana', '2026-04-29', '100', 'Co 7805', '36600'),
('1015', '28', ' 8', ' sahana', '2026-04-29', '20', 'Co 0238', '7320'),
('1016', '4', ' 1', ' Bharath', '2026-04-30', '200', 'Co 86032', '73200'),
('1017', '16', ' 8', ' yogesh', '2026-05-01', '100', 'Co 7805', '36600'),
('1020', '16', ' 8', ' yogesh', '2026-05-04', '300', 'CoVC 18061', '109800'),
('1021', '28', ' 8', ' sahana', '2026-05-04', '200', 'Co 419', '73200'),
('1022', '13', ' 8', ' kariyappa', '2026-05-05', '300', 'Co 62175', '109800'),
('1023', '13', ' 8', ' kariyappa', '2026-05-05', '50', 'Co 62175', '17500'),
('1024', '16', ' 8', ' yogesh', '2026-05-05', '6', 'Co 62175', '2100'),
('1025', '28', ' 8', ' sahana', '2026-05-05', '66', 'Co 419', '23100'),
('1026', '16', ' 8', ' yogesh', '2026-05-06', '100', 'CoVC 18061', '35000'),
('1027', '43', ' 8', '  yogesh', '2026-05-10', '300', 'Co 62175', '120000'),
('1028', '45', ' 18', ' Adithya', '2026-05-18', '100', 'Co 86032', '40000'),
('1029', '34', ' 9', ' kavya', '2026-05-19', '300', 'CoVC 18061', '106500'),
('1030', '46', ' 19', ' Adithya', '2026-05-19', '300', 'Co 0238', '106500'),
('1031', '47', ' 20', ' yash', '2026-05-19', '50', 'CoVC 18061', '17750'),
('1032', '48', ' 21', ' vinutha', '2026-05-19', '100', 'Co 419', '35500'),
('1033', '48', ' 21', ' vinutha', '2026-05-19', '400', 'Co 94012', '142000');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `oid` int(11) NOT NULL AUTO_INCREMENT,
  `bid` int(11) DEFAULT NULL,
  `facid` varchar(50) DEFAULT NULL,
  `products` text,
  `total` int(11) DEFAULT NULL,
  `odate` date DEFAULT NULL,
  `address` text,
  PRIMARY KEY (`oid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`oid`, `bid`, `facid`, `products`, `total`, `odate`, `address`) VALUES
(3, 1002, '8', 'Jaggery(2)-8000, ', 8000, '2026-04-30', 'bilsnuru\r\n'),
(4, 1001, '8', 'Jaggery(5)-20000, ', 20000, '2026-04-30', 'abbenahalli');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE IF NOT EXISTS `payment` (
  `farid` varchar(30) NOT NULL DEFAULT '',
  `facid` varchar(10) DEFAULT NULL,
  `farname` varchar(30) DEFAULT NULL,
  `totalprice` varchar(40) DEFAULT NULL,
  `paid` varchar(40) DEFAULT NULL,
  `balance` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`farid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`farid`, `facid`, `farname`, `totalprice`, `paid`, `balance`) VALUES
('1', ' 1', ' Darshan', '54900', '4900', '50000'),
('13', ' 8', ' kariyappa', '254420', '57420', '197000'),
('16', ' 8', ' yogesh', '285400', '400', '285000'),
('28', ' 8', ' sahana', '154220', '15000', '139220'),
('34', ' 9', ' kavya', '106500', '0', '106500'),
('4', ' 1', ' Bharath', '73200', '0', '73200'),
('41', ' 9', ' Nayana', '532500', '300000', '232500'),
('43', ' 8', '  yogesh', '120000', '20000', '100000'),
('45', ' 18', ' Adithya', '40000', '10000', '30000'),
('46', ' 19', ' Adithya', '106500', '6500', '100000'),
('47', ' 20', ' yash', '17750', '7750', '10000'),
('48', ' 21', ' vinutha', '177500', '27500', '150000');

-- --------------------------------------------------------

--
-- Table structure for table `paymenthist`
--

CREATE TABLE IF NOT EXISTS `paymenthist` (
  `farid` varchar(10) DEFAULT NULL,
  `facid` varchar(10) DEFAULT NULL,
  `farname` varchar(40) DEFAULT NULL,
  `paid` varchar(30) DEFAULT NULL,
  `balance` varchar(30) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL,
  `time` varchar(30) DEFAULT NULL,
  `totalprice` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `paymenthist`
--

INSERT INTO `paymenthist` (`farid`, `facid`, `farname`, `paid`, `balance`, `date`, `time`, `totalprice`) VALUES
('13', ' 8', ' kariyappa', '5000', '5000', '28-04-2026', '03:06 PM', '10000'),
('16', ' 8', ' yogesh', '400', '10000', '28-04-2026', '03:06 PM', '10400'),
('28', ' 8', ' sahana', '4000', '10000', '28-04-2026', '03:06 PM', '14000'),
('28', ' 8', ' sahana', '5000', '5000', '28-04-2026', '03:18 PM', '14000'),
('13', ' 8', ' kariyappa', '2000', '3000', '28-04-2026', '03:19 PM', '10000'),
('41', ' 9', ' Nayana', '300000', '232500', '28-04-2026', '03:36 PM', '532500'),
('13', ' 8', ' kariyappa', '2000', '118120', '01-05-2026', '07:50 AM', '127120'),
('13', ' 8', ' kariyappa', '8000', '110120', '04-05-2026', '04:58 PM', '127120'),
('28', ' 8', ' sahana', '2000', '120120', '04-05-2026', '05:08 PM', '131120'),
('13', ' 8', ' kariyappa', '37420', '200000', '05-05-2026', '12:28 PM', '254420'),
('28', ' 8', ' sahana', '4000', '139220', '06-05-2026', '12:19 AM', '154220'),
('13', ' 8', ' kariyappa', '3000', '197000', '06-05-2026', '02:48 PM', '254420'),
('43', ' 8', '  yogesh', '20000', '100000', '10-05-2026', '12:09 PM', '120000'),
('45', ' 18', ' Adithya', '10000', '30000', '18-05-2026', '02:58 PM', '40000'),
('1', ' 1', ' Darshan', '4900', '50000', '19-05-2026', '08:06 AM', '54900'),
('46', ' 19', ' Adithya', '6500', '100000', '19-05-2026', '10:26 AM', '106500'),
('47', ' 20', ' yash', '7750', '10000', '19-05-2026', '10:51 AM', '17750'),
('48', ' 21', ' vinutha', '7500', '170000', '19-05-2026', '11:22 AM', '177500'),
('48', ' 21', ' vinutha', '20000', '150000', '19-05-2026', '11:22 AM', '177500');

-- --------------------------------------------------------

--
-- Table structure for table `product_price`
--

CREATE TABLE IF NOT EXISTS `product_price` (
  `Facid` varchar(10) NOT NULL,
  `sugar_price` decimal(10,2) DEFAULT NULL,
  `jaggery_price` decimal(10,2) DEFAULT NULL,
  `molasses_price` decimal(10,2) DEFAULT NULL,
  `bagasse_price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`Facid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_price`
--

INSERT INTO `product_price` (`Facid`, `sugar_price`, `jaggery_price`, `molasses_price`, `bagasse_price`) VALUES
('1', '4500.00', '5200.00', '3000.00', '6000.00'),
('18', '2000.00', '1000.00', '4000.00', '3000.00'),
('19', '4000.00', '3000.00', '3500.00', '2500.00'),
('20', '5550.00', '7502.00', '530.00', '780.00'),
('21', '2500.00', '3500.00', '4500.00', '2000.00'),
('8', '5000.00', '4000.00', '2000.00', '2000.00');

-- --------------------------------------------------------

--
-- Table structure for table `product_stock`
--

CREATE TABLE IF NOT EXISTS `product_stock` (
  `facid` varchar(10) NOT NULL,
  `sugar_qty` int(10) DEFAULT NULL,
  `jaggery_qty` int(10) DEFAULT NULL,
  `molasses_qty` int(10) DEFAULT NULL,
  `bagasse_qty` int(10) DEFAULT NULL,
  PRIMARY KEY (`facid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_stock`
--

INSERT INTO `product_stock` (`facid`, `sugar_qty`, `jaggery_qty`, `molasses_qty`, `bagasse_qty`) VALUES
('1', 7, 4, 0, 9),
('18', 2, 2, 0, 0),
('19', 9, 0, 0, 0),
('20', 1, 0, 0, 0),
('21', 4, 1, 0, 20),
('8', 34, 12, 2, 78);

-- --------------------------------------------------------

--
-- Table structure for table `production`
--

CREATE TABLE IF NOT EXISTS `production` (
  `pid` int(11) NOT NULL AUTO_INCREMENT,
  `facid` varchar(10) DEFAULT NULL,
  `product` varchar(30) DEFAULT NULL,
  `cane_qty` int(10) DEFAULT NULL,
  `produced_qty` int(10) DEFAULT NULL,
  `pdate` date DEFAULT NULL,
  PRIMARY KEY (`pid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=44 ;

--
-- Dumping data for table `production`
--

INSERT INTO `production` (`pid`, `facid`, `product`, `cane_qty`, `produced_qty`, `pdate`) VALUES
(1, '8', 'jaggery', 30, 3, '2026-04-28'),
(2, '8', 'jaggery', 70, 7, '2026-04-28'),
(4, '8', 'bagasse', 20, 5, '2026-04-28'),
(5, '8', 'molasses', 45, 2, '2026-04-28'),
(6, '1', 'jaggery', 50, 5, '2026-04-28'),
(7, '1', 'molasses', 20, 1, '2026-04-28'),
(8, '8', 'bagasse', 20, 5, '2026-04-28'),
(9, '8', 'molasses', 20, 1, '2026-04-29'),
(10, '8', 'jaggery', 60, 6, '2026-04-29'),
(11, '8', 'molasses', 60, 3, '2026-04-29'),
(12, '8', 'jaggery', 100, 10, '2026-04-29'),
(13, '1', 'jaggery', 50, 5, '2026-04-30'),
(14, '1', 'sugar', 48, 4, '2026-04-30'),
(15, '1', 'molasses', 30, 2, '2026-04-30'),
(16, '1', 'bagasse', 50, 13, '2026-04-30'),
(17, '1', 'sugar', 90, 7, '2026-04-30'),
(18, '8', 'jaggery', 60, 6, '2026-05-01'),
(19, '8', 'sugar', 80, 6, '2026-05-01'),
(20, '8', 'sugar', 20, 2, '2026-05-01'),
(21, '8', 'sugar', 10, 1, '2026-05-01'),
(22, '8', 'sugar', 200, 16, '2026-05-04'),
(23, '8', 'molasses', 40, 2, '2026-05-04'),
(24, '8', 'jaggery', 30, 3, '2026-05-05'),
(25, '8', 'jaggery', 100, 10, '2026-05-05'),
(26, '8', 'jaggery', 100, 10, '2026-05-05'),
(27, '8', 'sugar', 200, 16, '2026-05-05'),
(28, '8', 'bagasse', 100, 25, '2026-05-05'),
(29, '8', 'bagasse', 100, 25, '2026-05-05'),
(30, '8', 'bagasse', 100, 25, '2026-05-05'),
(31, '8', 'jaggery', 1, 0, '2026-05-05'),
(32, '8', 'jaggery', 10, 1, '2026-05-05'),
(33, '8', 'jaggery', 10, 1, '2026-05-05'),
(34, '8', 'jaggery', 10, 1, '2026-05-05'),
(35, '8', 'sugar', 200, 16, '2026-05-10'),
(36, '18', 'sugar', 50, 4, '2026-05-18'),
(37, '18', 'jaggery', 50, 5, '2026-05-19'),
(38, '19', 'sugar', 150, 12, '2026-05-19'),
(39, '20', 'sugar', 30, 2, '2026-05-19'),
(40, '21', 'jaggery', 30, 3, '2026-05-19'),
(41, '21', 'sugar', 50, 4, '2026-05-19'),
(42, '21', 'molasses', 10, 1, '2026-05-19'),
(43, '21', 'bagasse', 80, 20, '2026-05-19');

-- --------------------------------------------------------

--
-- Table structure for table `quantity1`
--

CREATE TABLE IF NOT EXISTS `quantity1` (
  `facid` varchar(3) NOT NULL,
  `quan` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`facid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `quantity1`
--

INSERT INTO `quantity1` (`facid`, `quan`) VALUES
(' 1', '12'),
(' 18', '0'),
(' 19', '150'),
(' 20', '20'),
(' 21', '330'),
(' 8', '211'),
(' 9', '300');

-- --------------------------------------------------------

--
-- Table structure for table `trader`
--

CREATE TABLE IF NOT EXISTS `trader` (
  `trader_id` int(11) NOT NULL AUTO_INCREMENT,
  `trader_name` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `factory_id` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `password` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`trader_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1022 ;

--
-- Dumping data for table `trader`
--

INSERT INTO `trader` (`trader_id`, `trader_name`, `phone`, `address`, `factory_id`, `status`, `password`) VALUES
(1007, 'adithya', '7019308685', 'bilsnuru', 1, 'Approved', '701930'),
(1008, 'adithya', '7019308685', 'bilsnuru', 8, 'Approved', '701930'),
(1009, 'nithin', '6360739636', 'abbenahalli', 1, 'Pending', '636073'),
(1010, 'nithin', '6360739636', 'abbenahalli', 8, 'Approved', '636073'),
(1014, 'Sandu', '6361366986', 'jigali', 1, 'Approved', '636136'),
(1017, 'sandu', '6361366986', 'jigali', 18, 'Pending', '636136'),
(1018, 'prajwal', '1234567890', 'dvg', 18, 'Approved', '123456'),
(1019, 'sandu', '6361366986', 'jigali', 19, 'Approved', '636136'),
(1020, 'priya', '1122334455', 'davanagere', 20, 'Approved', '112233'),
(1021, 'kavya', '9110875394', 's p s nagara', 21, 'Approved', '911087');

-- --------------------------------------------------------

--
-- Table structure for table `trader_sale`
--

CREATE TABLE IF NOT EXISTS `trader_sale` (
  `sale_id` int(11) NOT NULL AUTO_INCREMENT,
  `factory_id` int(11) DEFAULT NULL,
  `trader_id` int(11) DEFAULT NULL,
  `products` varchar(500) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `sale_date` date DEFAULT NULL,
  `address` text,
  `phone` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`sale_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=25 ;

--
-- Dumping data for table `trader_sale`
--

INSERT INTO `trader_sale` (`sale_id`, `factory_id`, `trader_id`, `products`, `total`, `sale_date`, `address`, `phone`) VALUES
(8, 8, 1008, 'Jaggery(2)-8000', 8000, '2026-05-01', 'bilsnuru', NULL),
(9, 1, 1007, 'Jaggery(3)-15600', 15600, '2026-05-01', 'bilsnuru', NULL),
(10, 1, 1007, 'Bagasse(3)-18000', 18000, '2026-05-01', 'bilsnuru', '7019308685'),
(11, 8, 1008, 'Sugar(2)-8400', 8400, '2026-05-03', 'bilsnuru', '7019308685'),
(12, 8, 1010, 'Sugar(5)-21000', 21000, '2026-05-04', 'abbenahalli', '6360739636'),
(13, 8, 1008, 'Sugar(10)-42000', 42000, '2026-05-04', 'bilsnuru', '7019308685'),
(14, 8, 1008, 'Jaggery(1)-4000', 4000, '2026-05-04', 'bilsnuru', '7019308685'),
(15, 8, 1008, 'Sugar(1)-5000', 5000, '2026-05-05', 'bilsnuru', '7019308685'),
(16, 8, 1008, 'Jaggery(1)-4000', 4000, '2026-05-05', 'bilsnuru', '7019308685'),
(17, 8, 1008, 'Jaggery(2)-8000', 8000, '2026-05-05', 'bilsnuru', '7019308685'),
(18, 8, 1010, 'Molasses(1)-2000', 2000, '2026-05-06', 'abbenahalli', '6360739636'),
(19, 8, 1008, 'Jaggery(12)-48000', 48000, '2026-05-10', 'bilsnuru', '7019308685'),
(20, 18, 1012, 'Sugar(2)-4000', 4000, '2026-05-18', 'Abbenahalli', '6360739636'),
(21, 18, 1018, 'Jaggery(3)-3000', 3000, '2026-05-19', 'dvg', '1234567890'),
(22, 19, 1019, 'Sugar(3)-12000', 12000, '2026-05-19', 'jigali', '6361366986'),
(23, 20, 1020, 'Sugar(1)-5550', 5550, '2026-05-19', 'davanagere', '1122334455'),
(24, 21, 1021, 'Jaggery(2)-7000', 7000, '2026-05-19', 's p s nagara', '9110875394');
