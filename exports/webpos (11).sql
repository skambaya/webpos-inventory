-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 01, 2024 at 05:21 PM
-- Server version: 5.7.31
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ricagrovet_webpos`
--

-- --------------------------------------------------------

--
-- Table structure for table `biller`
--

DROP TABLE IF EXISTS `biller`;
CREATE TABLE IF NOT EXISTS `biller` (
  `uid` int(2) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(50) NOT NULL COMMENT 'the real full name',
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL COMMENT 'the login name',
  `password` varchar(20) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1- active, 0 inactive',
  `menu` longtext NOT NULL COMMENT 'allowed menu',
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `biller`
--

INSERT INTO `biller` (`uid`, `fullname`, `email`, `username`, `password`, `status`, `menu`, `location`) VALUES
(8, 'cashier', 'cashierA@gmail.com', 'cashier', 'f6e0a1e2ac41945a9aa7', 1, '', 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
CREATE TABLE IF NOT EXISTS `branches` (
  `branch_id` varchar(100) NOT NULL,
  `branch_name` varchar(100) NOT NULL,
  `branch_location` varchar(100) NOT NULL,
  `branch_telephone` varchar(100) NOT NULL,
  `id` int(100) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`branch_id`, `branch_name`, `branch_location`, `branch_telephone`, `id`) VALUES
('A', 'BRANCH-A', 'SABENA', '075263411', 1),
('D', 'BRANCH-D', 'MAJENGO', '0758596524', 2),
('B', 'BRANCH-B', 'SWAHILI', '068253641', 3),
('C', 'BRANCH-C', 'MBAUDA SOKONI', '0672856541', 4);

-- --------------------------------------------------------

--
-- Table structure for table `cashsales`
--

DROP TABLE IF EXISTS `cashsales`;
CREATE TABLE IF NOT EXISTS `cashsales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `productname` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `buying_amount` decimal(20,0) NOT NULL,
  `tax` varchar(3) NOT NULL,
  `vat_amount` decimal(10,0) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `sale_id` varchar(20) NOT NULL,
  `sale_time` time(6) NOT NULL,
  `sale_date` date NOT NULL,
  `cashier` varchar(30) NOT NULL,
  `c_name` varchar(50) NOT NULL,
  `c_tin` varchar(20) NOT NULL,
  `c_vrn` varchar(20) NOT NULL,
  `c_address` varchar(50) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `category` varchar(20) NOT NULL,
  `color` varchar(20) NOT NULL,
  `size` varchar(20) NOT NULL,
  `lpo` varchar(20) NOT NULL,
  `paytype` varchar(20) NOT NULL,
  `stamp` varchar(200) NOT NULL,
  `invoice` varchar(20) DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  `collected_by` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=588 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cashsales`
--

INSERT INTO `cashsales` (`id`, `barcode`, `productname`, `description`, `quantity`, `selling_price`, `buying_price`, `buying_amount`, `tax`, `vat_amount`, `amount`, `sale_id`, `sale_time`, `sale_date`, `cashier`, `c_name`, `c_tin`, `c_vrn`, `c_address`, `discount`, `net_amount`, `category`, `color`, `size`, `lpo`, `paytype`, `stamp`, `invoice`, `location`, `collected_by`) VALUES
(587, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '650', '1', '107', '700', '22638', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 20:10:32 GMT+0300 (East Africa Time)', '48', 'BRANCH-A', 'Customer'),
(586, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', '1', '100', '850', '850', '1', '15', '100', '22637', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '85', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 20:03:21 GMT+0300 (East Africa Time)', '47', 'BRANCH-A', 'Customer'),
(585, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '1', '1500', '1000', '1000', '1', '229', '1500', '22637', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '1271', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 20:03:21 GMT+0300 (East Africa Time)', '47', 'BRANCH-A', 'Customer'),
(584, '23256321', 'JK WALL PUTTY', 'JK WALL PUTTY', '1', '22000', '19500', '19500', '1', '3356', '22000', '22636', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '18644', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:58:58 GMT+0300 (East Africa Time)', '46', 'BRANCH-A', 'Customer'),
(582, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '1', '1500', '1000', '1000', '1', '229', '1500', '22634', '00:00:00.000000', '2024-04-01', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '1271', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:36:40 GMT+0300 (East Africa Time)', '44', 'BRANCH-A', 'Customer'),
(583, '85296321', 'JK WHITE CEMENT', 'JK WHITE CEMENT', '2', '38000', '22000', '44000', '1', '11593', '76000', '22635', '00:00:00.000000', '2024-04-01', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '64407', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:37:07 GMT+0300 (East Africa Time)', '45', 'BRANCH-A', 'Customer');

-- --------------------------------------------------------

--
-- Table structure for table `company`
--

DROP TABLE IF EXISTS `company`;
CREATE TABLE IF NOT EXISTS `company` (
  `ID` int(11) NOT NULL AUTO_INCREMENT,
  `company` varchar(100) NOT NULL,
  `tin` varchar(12) NOT NULL,
  `vrn` varchar(12) NOT NULL,
  `telephone` varchar(30) NOT NULL,
  `address` varchar(200) NOT NULL,
  `city` varchar(20) NOT NULL,
  `box` varchar(20) NOT NULL,
  `bank_details` varchar(100) NOT NULL,
  `footer_note` varchar(200) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `company`
--

INSERT INTO `company` (`ID`, `company`, `tin`, `vrn`, `telephone`, `address`, `city`, `box`, `bank_details`, `footer_note`) VALUES
(2, 'FESTO MARUNDA HARDWARE', '999999999', '400012535A', '0758965236', 'BUMBULI', 'TANGA', '25, MUHEZA', 'CRDB BANK: 01J023215565, NMB; 1000225622632- USD AND TZS', 'SUPPLIERS OF VETERINARY AND HARDWARE SUPPORTIVES, (EA) INCORPORATED GROUP OF COMPANIES');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
CREATE TABLE IF NOT EXISTS `customer` (
  `id` int(4) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `tin` varchar(20) NOT NULL,
  `vrn` varchar(20) NOT NULL,
  `address` varchar(100) NOT NULL,
  `telephone` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1=Active, 0=InActive',
  PRIMARY KEY (`tin`),
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `tin`, `vrn`, `address`, `telephone`, `status`) VALUES
(1, 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0253253635', 1),
(5, 'MR.MOVICKS', '123456789', '400203251', 'P.O BOX 253 MURIET, ARUSHA', '255 756 145236', 1),
(2, 'WAYDAD LTD', '123123123', 'NIL', 'MOROCCO', '253253635', 1),
(3, 'SOKOUS LTD', '111111111', 'NIL', 'ARUSHJA', '25361222', 1),
(4, 'shamsa ford', '333333333', '8525862R', 'moriondo', '245232523', 1),
(6, 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0725363253', 1),
(7, 'LIU LIU', '147258369', '400232562', 'CRESIDA 10 PLOT ', '0723526325', 1),
(8, 'FUKURUNYOTA', '321654987', 'NIL', 'KWA MSERA', '82365412', 1),
(9, 'EDGA MAKNOM', '963528741', 'NotRegistered', 'BOMA ZAIRE', '000000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `customeraccount`
--

DROP TABLE IF EXISTS `customeraccount`;
CREATE TABLE IF NOT EXISTS `customeraccount` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `sale_date` date NOT NULL,
  `buyer_tin` varchar(100) NOT NULL,
  `buyer_vrn` varchar(100) NOT NULL,
  `buyer_name` varchar(100) NOT NULL,
  `salessum` int(20) NOT NULL,
  `amountpaid` int(20) NOT NULL,
  `due` int(20) NOT NULL,
  `stamp` varchar(200) NOT NULL,
  `invoice` varchar(20) NOT NULL,
  `buyer_address` varchar(200) NOT NULL,
  `cashier` varchar(200) NOT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=101 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customeraccount`
--

INSERT INTO `customeraccount` (`id`, `sale_date`, `buyer_tin`, `buyer_vrn`, `buyer_name`, `salessum`, `amountpaid`, `due`, `stamp`, `invoice`, `buyer_address`, `cashier`, `location`) VALUES
(100, '2024-04-01', '999999999', '40999428R', 'ROGAROGA', 700, 700, 0, 'Mon Apr 01 2024 20:10:32 GMT+0300 (East Africa Time)', '48', 'ROGAROGA', 'administrator-A', 'BRANCH-A'),
(99, '2024-04-01', '999999999', '40999428R', 'ROGAROGA', 1600, 1600, 0, 'Mon Apr 01 2024 20:03:21 GMT+0300 (East Africa Time)', '47', 'ROGAROGA', 'administrator-A', 'BRANCH-A'),
(96, '2024-04-01', '1', 'NIL', 'CASH CUSTOMER', 1500, 1500, 0, 'Mon Apr 01 2024 19:36:40 GMT+0300 (East Africa Time)', '44', 'CASH CUSTOMER', 'administrator-A', 'BRANCH-A'),
(98, '2024-04-01', '999999999', '40999428R', 'ROGAROGA', 22000, 22000, 0, 'Mon Apr 01 2024 19:58:58 GMT+0300 (East Africa Time)', '46', 'ROGAROGA', 'administrator-A', 'BRANCH-A'),
(97, '2024-04-01', '1', 'NIL', 'CASH CUSTOMER', 76000, 76000, 0, 'Mon Apr 01 2024 19:37:07 GMT+0300 (East Africa Time)', '45', 'CASH CUSTOMER', 'administrator-A', 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` varchar(512) NOT NULL,
  `description` varchar(50) NOT NULL,
  `amount` int(10) NOT NULL,
  `date` date NOT NULL,
  `cashier` varchar(20) NOT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `description`, `amount`, `date`, `cashier`, `location`) VALUES
('bodaboda kwenda stand50002023-06-04administrator', 'bodaboda kwenda stand', 5000, '2023-06-04', 'administrator', ''),
('vocha ya ofisi30002023-05-06administrator', 'vocha ya ofisi', 3000, '2023-05-06', 'administrator', ''),
('vocha ya ofisi10002023-06-04administrator', 'vocha ya ofisi', 1000, '2023-06-04', 'administrator', ''),
('vocha ya ofisi15002023-06-04administrator', 'vocha ya ofisi', 1500, '2023-06-04', 'administrator', ''),
('vocha ya ofisi350002023-06-04administrator', 'vocha ya ofisi', 35000, '2023-06-04', 'administrator', ''),
('vocha ya ofisi10002023-10-31administrator', 'vocha ya ofisi', 1000, '2023-10-31', 'administrator', ''),
('pepsi 500mls10002023-11-03administrator', 'pepsi 500mls', 1000, '2023-11-03', 'administrator', ''),
('bodaboda kwenda stand12002023-11-07administrator', 'bodaboda kwenda stand', 1200, '2023-11-07', 'administrator', ''),
('bodaboda kwenda stand10002023-11-07administrator', 'bodaboda kwenda stand', 1000, '2023-11-07', 'administrator', ''),
('bodaboda kwenda stand11002023-11-07administrator', 'bodaboda kwenda stand', 1100, '2023-11-07', 'administrator', ''),
('bodaboda kwenda stand13002023-11-07administrator', 'bodaboda kwenda stand', 1300, '2023-11-07', 'administrator', ''),
('pepsi 500mls5002023-11-07administrator', 'pepsi 500mls', 500, '2023-11-07', 'administrator', ''),
('300ML BOTTLE10002023-11-07administrator', '300ML BOTTLE', 1000, '2023-11-07', 'administrator', ''),
('7202301700409175', 'bodaboda kwenda stand', 1000, '2023-11-19', 'administrator', ''),
('7202301700409073', 'vocha ya ofisi', 500, '2023-11-19', 'administrator', ''),
('4202341700155905', 'bodaboda kwenda stand', 1000, '2023-11-16', 'administrator', ''),
('7202301699794775', 'bodaboda kwenda stand', 1000, '2023-11-12', 'administrator', ''),
('7202301699794292', 'pepsi 500mls', 600, '2023-11-12', 'administrator', ''),
('7202301699794264', 'vocha ya ofisi', 100, '2023-11-12', 'administrator', ''),
('5202351699610799', 'pepsi 500mls', 450, '2023-11-10', 'administrator', ''),
('4202341699548274', 'vocha ya ofisi', 45, '2023-11-09', 'administrator', ''),
('7202401708262250', 'bodaboda kwenda kwa Lowassa', 30000, '2024-02-18', 'Yona Mollel', 'BRANCH-A'),
('7202401708262292', 'bodaboda kwenda kwa Lowassa', 30000, '2024-02-18', 'Yona Mollel', 'BRANCH-A'),
('7202401708263229', 'bodaboda kwenda kwa Lowassa', 30000, '2024-02-18', 'Yona Mollel', 'DAR'),
('7202401708263303', 'vocha ya ofisi', 300, '2024-02-24', 'Yona Mollel', 'DAR'),
('3202431708539852', 'vocha ya ofisi', 1000, '2024-02-21', 'Yona Mollel', 'BRANCH-A'),
('6202461709994327', 'pepsi 500mls', 500, '2024-03-09', 'Goodluck Nakos', 'BRANCH-C'),
('6202461709994710', 'vocha ya ofisi', 1000, '2024-03-09', 'Goodluck Nakos', 'BRANCH-C'),
('6202461709994781', 'vocha ya ofisi', 1000, '2024-03-09', 'Goodluck Nakos', 'BRANCH-C'),
('6202461709994942', 'bodaboda kwenda stand', 1000, '2024-03-09', 'Goodluck Nakos', 'BRANCH-C'),
('6202461709995102', '300ML BOTTLE', 500, '2024-03-09', 'Goodluck Nakos', 'BRANCH-C'),
('7202401710078863', '300ML BOTTLE', 500, '2024-03-12', 'administrator-A', 'BRANCH-A'),
('7202401710083377', 'LATO MILK 400G', 1000, '2024-03-21', 'administrator-A', 'BRANCH-A'),
('7202401711296878', 'pepsi 500mls', 10000000, '2024-03-24', 'administrator-A', 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

DROP TABLE IF EXISTS `locations`;
CREATE TABLE IF NOT EXISTS `locations` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `location_name` varchar(100) NOT NULL,
  `location_address` varchar(100) NOT NULL,
  `location_code` varchar(3) NOT NULL,
  `status` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`location_code`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `location_name`, `location_address`, `location_code`, `status`) VALUES
(1, 'ii', 'ijj', '1', 'active'),
(2, 'ii', 'ijj', 'mm', 'active'),
(3, 'ii', 'ijj', 'io', 'active'),
(4, 'ii', 'ijj', 'wdw', 'active'),
(5, 'dfbdf', 'hff', 'abc', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `manager`
--

DROP TABLE IF EXISTS `manager`;
CREATE TABLE IF NOT EXISTS `manager` (
  `uid` int(2) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(50) NOT NULL COMMENT 'the real full name',
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL COMMENT 'the login name',
  `password` varchar(20) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1- active, 0 inactive',
  `menu` longtext NOT NULL COMMENT 'allowed menu',
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `manager`
--

INSERT INTO `manager` (`uid`, `fullname`, `email`, `username`, `password`, `status`, `menu`, `location`) VALUES
(1, 'Yona Mollel', '', 'yona', '111', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>', ''),
(2, 'administrator', '', 'admin', '123', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>', '');

-- --------------------------------------------------------

--
-- Table structure for table `mydata`
--

DROP TABLE IF EXISTS `mydata`;
CREATE TABLE IF NOT EXISTS `mydata` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `Barcode` varchar(20) NOT NULL,
  `Description` varchar(30) NOT NULL,
  `Selling_price` decimal(20,0) NOT NULL,
  `Quantity` decimal(20,0) NOT NULL,
  `Amount` decimal(20,0) NOT NULL,
  `Buying_price` decimal(20,0) NOT NULL,
  `Discount` decimal(20,0) NOT NULL,
  `Tax` decimal(20,0) NOT NULL,
  `Category` varchar(10) NOT NULL,
  `Buyer_tin` varchar(12) DEFAULT NULL,
  `Buyer_vrn` varchar(12) DEFAULT NULL,
  `Buyer_name` varchar(50) DEFAULT NULL,
  `Buyer_address` varchar(50) DEFAULT NULL,
  `Sale_id` int(6) DEFAULT NULL,
  `sale_date` date NOT NULL,
  `Cashier` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=MyISAM AUTO_INCREMENT=30 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `owner`
--

DROP TABLE IF EXISTS `owner`;
CREATE TABLE IF NOT EXISTS `owner` (
  `uid` int(2) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(50) NOT NULL COMMENT 'the real full name',
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL COMMENT 'the login name',
  `password` varchar(20) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1- active, 0 inactive',
  `menu` longtext NOT NULL COMMENT 'allowed menu',
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`uid`, `fullname`, `email`, `username`, `password`, `status`, `menu`, `location`) VALUES
(1, 'Yona Mollel', '', 'yona', '111', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>', ''),
(2, 'administrator', '', 'admin', '123', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>', ''),
(3, 'business owner', 'owner@123.com', 'owner', 'a665a45920422f9d417e', 1, '', 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(6) NOT NULL AUTO_INCREMENT,
  `productname` varchar(50) NOT NULL,
  `barcode` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `tax` varchar(20) NOT NULL,
  `stock` decimal(5,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `expiry` date NOT NULL,
  `image` varchar(10) NOT NULL,
  `status` int(1) NOT NULL COMMENT '1=Active , 0=Inactive',
  `location` varchar(100) NOT NULL,
  `stock_limit` int(11) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `productname`, `barcode`, `description`, `category`, `tax`, `stock`, `selling_price`, `buying_price`, `expiry`, `image`, `status`, `location`, `stock_limit`) VALUES
(1, 'Pepsi Take away 20% free', '66111', 'Pepsi Take away 20% free', 'FOOD', '1', '2', '1000', '900', '2024-03-10', 'Pepsi Take', 1, '', 10),
(2, 'FANTA ORANGE WITHOUT BOTTLE', '1212', '300ML BOTTLE', 'FOOD', '1', '114', '700', '650', '2025-12-31', 'FANTA', 1, 'BRANCH-A', 20),
(3, 'korosho 100grams', '52632', 'korosho za kukaanga', 'FOOD', '5', '4', '10000', '1800', '2024-11-23', 'korosho', 1, 'BRANCH-A', 0),
(4, 'AZAM EMBE 300ML', '6363', 'AZAM EMBE CHUPA', 'FOOD', '1', '11', '600', '530', '2025-06-04', 'AZAM_EMBE', 0, 'BRANCH-A', 0),
(5, 'SOFTCARE', '36266', 'SOFTCARE BABY DIAPERS', 'HOUSEHOLD', '1', '0', '500', '330', '0025-11-10', 'SOFTCARE', 1, 'BRANCH-A', 0),
(6, 'SUPA COMANDO', '76866', 'SUPA COMANDO', 'FOOD', '1', '1', '600', '450', '2024-02-29', 'SUPA COMAN', 1, '', 0),
(7, 'MIRINDA PINNEAPLE', '98779', 'MIRINDA PINNEAPLE', 'FOOD', '1', '-4', '600', '550', '2025-11-10', 'MIRINDA', 1, 'BRANCH-A', 0),
(8, 'TISSUE PAPER', '8787', 'TISSUE PAPER', 'HOUSEHOLD', '1', '204', '1500', '1000', '2024-02-24', 'TISSUE', 1, 'BRANCH-A', 0),
(9, 'MANGO PICKLE', '888766', 'MANGO PICKLE', 'FOOD', '1', '-2', '2300', '2000', '2024-11-30', 'MANGOPICKL', 1, 'BRANCH-A', 0),
(10, 'LATO MILK 400G', '34656767', 'LATO MILK 400G', 'FOOD', '1', '3', '11000', '9000', '2024-11-30', 'LATO', 1, 'BRANCH-A', 0),
(11, 'SOFTCARE BAG 64PCS 9.1-15KG', '84526212', 'SOFTCARE BAG 64PCS 9.1-15KG', 'HOUSEHOLD', '3', '21', '23000', '20000', '2025-02-22', 'SOFTCAREBA', 1, 'BRANCH-A', 0),
(12, 'U-FRESH 100ML', '74125398', 'U-FRESH', 'FOOD', '1', '24', '100', '850', '2025-05-17', 'UFRESH', 1, 'BRANCH-A', 0),
(13, 'JUCY COLA 50GRAMS', '632145', 'JUCY COLA 50GRAMS', 'FOOD', '1', '-4', '150', '85', '2026-11-30', 'JUCYCOLA', 1, 'BRANCH-A', 0),
(14, 'BANANA CRISPS 200GRAMS', '987456', 'BANANA CRISPS 200GRAMS', 'FOOD', '3', '9', '4000', '3500', '2025-03-20', 'BANANACRIS', 1, 'BRANCH-A', 0),
(15, 'POTATO CRISPS 100GRAMS', '898656', 'POTATO CRISPS 100GRAMS', 'FOOD', '3', '-1', '2000', '1800', '2026-05-05', 'POTATPCRIS', 1, 'BRANCH-A', 0),
(16, 'JK WALL PUTTY', '23256321', 'JK WALL PUTTY', 'HOUSEHOLD', '1', '69', '22000', '19500', '2024-02-29', 'JKWALLPUTT', 1, 'BRANCH-A', 0),
(17, 'JK WHITE CEMENT', '85296321', 'JK WHITE CEMENT', 'HOUSEHOLD', '1', '70', '38000', '22000', '2024-02-29', 'JKWHITECEM', 1, 'BRANCH-A', 0),
(18, 'FANTA ORANGE WITHOUT BOTTLE', '1212', '300ML BOTTLE', 'FOOD', '1', '114', '700', '650', '2025-12-31', 'FANTA', 1, 'BRANCH-A', 0),
(19, 'Pepsi Take away 20% free', '66111', 'Pepsi Take away 20% free', 'FOOD', '1', '2', '1000', '900', '2024-03-10', 'Pepsi Take', 1, '', 0),
(20, 'Pepsi Take away 20% free', '66111', 'Pepsi Take away 20% free', 'FOOD', '1', '2', '1000', '900', '2024-03-10', 'Pepsi Take', 1, '', 0),
(21, 'Pepsi Take away 20% free', '66111', 'Pepsi Take away 20% free', 'FOOD', '1', '2', '1000', '900', '2024-03-10', 'Pepsi Take', 1, '', 0),
(22, 'SUPA COMANDO', '76866', 'SUPA COMANDO', 'FOOD', '1', '1', '600', '450', '2024-02-29', 'SUPA COMAN', 1, '', 0),
(23, 'U-FRESH 100ML', '74125398', 'U-FRESH 100ML', 'FOOD', '1', '0', '100', '850', '2024-02-24', 'U-FRESH 10', 1, 'BRANCH-B', 0),
(24, 'korosho 100grams', '52632', 'korosho 100grams', 'FOOD', '5', '1', '10000', '1800', '2024-02-22', 'korosho 10', 1, 'BRANCH-B', 0),
(25, 'MIRINDA PINNEAPLE', '98779', 'MIRINDA PINNEAPLE', 'FOOD', '1', '-2', '600', '550', '2024-02-17', 'MIRINDA PI', 1, 'BRANCH-B', 0),
(26, 'FANTA ORANGE WITHOUT BOTTLE', '1212', '300ML BOTTLE', 'FOOD', '1', '114', '700', '650', '2025-12-31', 'FANTA', 1, 'BRANCH-A', 0),
(27, 'TISSUE PAPER', '8787', 'TISSUE PAPER', 'HOUSEHOLD', '1', '208', '1500', '1000', '0000-00-00', 'TISSUE PAP', 1, 'BRANCH-C', 0),
(28, 'U-FRESH 100ML', '74125398', 'U-FRESH 100ML', 'FOOD', '1', '5', '100', '850', '0000-00-00', 'U-FRESH 10', 1, 'BRANCH-C', 0),
(29, 'JK WALL PUTTY', '23256321', 'JK WALL PUTTY', 'HOUSEHOLD', '1', '9', '22000', '19500', '0000-00-00', 'JK WALL PU', 1, 'BRANCH-C', 0),
(30, 'JK WHITE CEMENT', '85296321', 'JK WHITE CEMENT', 'HOUSEHOLD', '1', '4', '38000', '22000', '0000-00-00', 'JK WHITE C', 1, 'BRANCH-C', 0);

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

DROP TABLE IF EXISTS `profiles`;
CREATE TABLE IF NOT EXISTS `profiles` (
  `role` varchar(20) NOT NULL COMMENT 'profile name/user role',
  `menu` longtext NOT NULL COMMENT 'specific menu for users',
  PRIMARY KEY (`role`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`role`, `menu`) VALUES
('admin', '<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Billing\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/\">Cash sale</a>\r\n  <a href=\"/webpos/pos/invoicing/\">Invoice creation</a>  \r\n  <a href=\"/webpos/purchasing/purchase_activity/\">Purchase entry</a>\r\n<a href=\"/webpos/pos/invoicing/proforma\">Proforma creation</a> \r\n  <a href=\"#\">Goods return</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Contacts\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n  <a href=\"/webpos/customers/login/customer_definition/\">Manage customers</a>\r\n<a href=\"/webpos/customers/login/supplier_definition/\">Manage suppliers</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Stock\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/transfer_stock/transfer/\">Stock transfer</a>\r\n     <a href=\"/webpos/purchasing/purchase_activity/goods_receive/\">Receive goods</a>\r\n  <a href=\"/webpos/products/login/product_definition/\">Manage products</a>\r\n<a href=\"/webpos/products/login/category_definition/\">Manage products categories</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Report\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/sales_report\">Sales report</a>\r\n  <a href=\"/webpos/purchasing/purchase_activity/purchases_reports/\">Purchases report</a>\r\n <a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Transfer report</a>\r\n<a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Received stock report</a>\r\n  <a href=\"/webpos/products/login/stock_page/\">Stock report</a>\r\n  <a href=\"/webpos/expenses/expenses/expense_report\">Expenses report</a>\r\n  <a href=\"/webpos/pos/invoicing/payment_report/\">Payment report</a>\r\n<a href=\"/webpos/pos/invoicing/debtors_report/\">Debtors report</a>\r\n<a href=\"/webpos/purchasing/purchase_activity/creditors_report/\">Creditors report</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Day-End\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End-Process</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Payment\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/expenses/expenses/index\">Pay an expense</a>\r\n  <a href=\"#\">Pay an invoice</a>\r\n<a href=\"#\">Receive payment</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Listings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/customers/login/list_customers/\">Customers list</a>\r\n  <a href=\"/webpos/customers/login/list_suppliers/\">Suppliers list</a>\r\n  <a href=\"/webpos/products/login/list_products/\">Products List</a>\r\n  <a href=\"/webpos/user/login/list_users/\">Users List</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Settings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/setting/setting/locations\">Locations Definition</a>\r\n  <a href=\"/webpos/setting/setting/\">Security settings</a>\r\n  <a href=\"/webpos/user/login/user_definition/\">Users definition</a>\r\n<a href=\"/webpos/setting/setting/company_setting\">Company settings</a>\r\n    </div>\r\n  </div>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">&#9776;</a>'),
('owner', '<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Billing\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/\">Cash sale</a>\r\n  <a href=\"/webpos/pos/invoicing/\">Invoice creation</a>  \r\n  <a href=\"/webpos/purchasing/purchase_activity/\">Purchase entry</a>\r\n<a href=\"/webpos/pos/invoicing/proforma\">Proforma creation</a> \r\n  <a href=\"#\">Goods return</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Contacts\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n  <a href=\"/webpos/customers/login/customer_definition/\">Manage customers</a>\r\n<a href=\"/webpos/customers/login/supplier_definition/\">Manage suppliers</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Stock\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/transfer_stock/transfer/\">Stock transfer</a>\r\n     <a href=\"/webpos/purchasing/purchase_activity/goods_receive/\">Receive goods</a>\r\n  <a href=\"/webpos/products/login/product_definition/\">Manage products</a>\r\n<a href=\"/webpos/products/login/category_definition/\">Manage products categories</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Report\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/sales_report\">Sales report</a>\r\n  <a href=\"/webpos/purchasing/purchase_activity/purchases_reports/\">Purchases report</a>\r\n <a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Transfer report</a>\r\n<a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Received stock report</a>\r\n  <a href=\"/webpos/products/login/stock_page/\">Stock report</a>\r\n  <a href=\"/webpos/expenses/expenses/expense_report\">Expenses report</a>\r\n  <a href=\"/webpos/pos/invoicing/payment_report/\">Payment report</a>\r\n<a href=\"/webpos/pos/invoicing/debtors_report/\">Debtors report</a>\r\n<a href=\"/webpos/purchasing/purchase_activity/creditors_report/\">Creditors report</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Day-End\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End-Process</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Payment\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/expenses/expenses/index\">Pay an expense</a>\r\n  <a href=\"#\">Pay an invoice</a>\r\n<a href=\"#\">Receive payment</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Listings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/customers/login/list_customers/\">Customers list</a>\r\n  <a href=\"/webpos/customers/login/list_suppliers/\">Suppliers list</a>\r\n  <a href=\"/webpos/products/login/list_products/\">Products List</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Settings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/setting/setting/locations\">Locations Definition</a>\r\n  <a href=\"/webpos/setting/setting/\">Security settings</a>\r\n  <a href=\"/webpos/user/login/user_definition/\">Users definition</a>\r\n<a href=\"/webpos/setting/setting/company_setting\">Company settings</a>\r\n    </div>\r\n  </div>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">&#9776;</a>'),
('manager', '<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Billing\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/\">Cash sale</a>\r\n  <a href=\"/webpos/pos/invoicing/\">Invoice creation</a>  \r\n  <a href=\"/webpos/purchasing/purchase_activity/\">Purchase entry</a>\r\n<a href=\"/webpos/pos/invoicing/proforma\">Proforma creation</a> \r\n  <a href=\"#\">Goods return</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Contacts\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n  <a href=\"/webpos/customers/login/customer_definition/\">Manage customers</a>\r\n<a href=\"/webpos/customers/login/supplier_definition/\">Manage suppliers</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Stock\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/transfer_stock/transfer/\">Stock transfer</a>\r\n     <a href=\"/webpos/purchasing/purchase_activity/goods_receive/\">Receive goods</a>\r\n  <a href=\"/webpos/products/login/product_definition/\">Manage products</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Report\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/sales_report\">Sales report</a>\r\n  <a href=\"/webpos/purchasing/purchase_activity/purchases_reports/\">Purchases report</a>\r\n <a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Transfer report</a>\r\n<a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Received stock report</a>\r\n  <a href=\"/webpos/products/login/stock_page/\">Stock report</a>\r\n  <a href=\"/webpos/expenses/expenses/expense_report\">Expenses report</a>\r\n  <a href=\"/webpos/pos/invoicing/payment_report/\">Payment report</a>\r\n<a href=\"/webpos/pos/invoicing/debtors_report/\">Debtors report</a>\r\n<a href=\"/webpos/purchasing/purchase_activity/creditors_report/\">Creditors report</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Day-End\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End-Process</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Payment\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/expenses/expenses/index\">Pay an expense</a>\r\n  <a href=\"#\">Pay an invoice</a>\r\n<a href=\"#\">Receive payment</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Listings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/customers/login/list_customers/\">Customers list</a>\r\n  <a href=\"/webpos/customers/login/list_suppliers/\">Suppliers list</a>\r\n  <a href=\"/webpos/products/login/list_products/\">Products List</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Settings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"/webpos/user/login/user_definition/\">Users definition</a>\r\n    </div>\r\n  </div>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">&#9776;</a>'),
('biller', '<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Billing\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/\">Cash sale</a>\r\n  <a href=\"/webpos/pos/invoicing/\">Invoice creation</a>  \r\n  <a href=\"/webpos/purchasing/purchase_activity/\">Purchase entry</a>\r\n<a href=\"/webpos/pos/invoicing/proforma\">Proforma creation</a> \r\n  <a href=\"#\">Goods return</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Contacts\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n  <a href=\"/webpos/customers/login/customer_definition/\">Manage customers</a>\r\n<a href=\"/webpos/customers/login/supplier_definition/\">Manage suppliers</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Stock\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/transfer_stock/transfer/\">Stock transfer</a>\r\n     <a href=\"/webpos/purchasing/purchase_activity/goods_receive/\">Receive goods</a>\r\n  <a href=\"/webpos/products/login/product_definition/\">Manage products</a>\r\n    </div>\r\n  </div>\r\n  <div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Report\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/pos/cashsales/sales_report\">Sales report</a>\r\n  <a href=\"/webpos/purchasing/purchase_activity/purchases_reports/\">Purchases report</a>\r\n <a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Transfer report</a>\r\n<a href=\"/webpos/transfer_stock/transfer/transfer_reports/\">Received stock report</a>\r\n  <a href=\"/webpos/products/login/stock_page/\">Stock report</a>\r\n  <a href=\"/webpos/expenses/expenses/expense_report\">Expenses report</a>\r\n  <a href=\"/webpos/pos/invoicing/payment_report/\">Payment report</a>\r\n<a href=\"/webpos/pos/invoicing/debtors_report/\">Debtors report</a>\r\n<a href=\"/webpos/purchasing/purchase_activity/creditors_report/\">Creditors report</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Day-End\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End-Process</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Payment\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/expenses/expenses/index\">Pay an expense</a>\r\n  <a href=\"#\">Pay an invoice</a>\r\n<a href=\"#\">Receive payment</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Listings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"/webpos/customers/login/list_customers/\">Customers list</a>\r\n  <a href=\"/webpos/customers/login/list_suppliers/\">Suppliers list</a>\r\n  <a href=\"/webpos/products/login/list_products/\">Products List</a>\r\n    </div>\r\n  </div>\r\n<div class=\"dropdown\">\r\n    <button class=\"dropbtn\">Settings\r\n      <i class=\"fa fa-caret-down\"></i>\r\n    </button>\r\n    <div class=\"dropdown-content\">\r\n      <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"/webpos/user/login/user_definition/\">Users definition</a>\r\n    </div>\r\n  </div>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">&#9776;</a>');

-- --------------------------------------------------------

--
-- Table structure for table `proforma`
--

DROP TABLE IF EXISTS `proforma`;
CREATE TABLE IF NOT EXISTS `proforma` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `productname` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `tax` varchar(3) NOT NULL,
  `vat_amount` decimal(10,0) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `sale_id` varchar(20) NOT NULL,
  `sale_time` time(6) NOT NULL,
  `sale_date` date NOT NULL,
  `cashier` varchar(30) NOT NULL,
  `c_name` varchar(50) NOT NULL,
  `c_tin` varchar(20) NOT NULL,
  `c_vrn` varchar(20) NOT NULL,
  `c_address` varchar(50) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `category` varchar(20) NOT NULL,
  `color` varchar(20) NOT NULL,
  `size` varchar(20) NOT NULL,
  `lpo` varchar(20) NOT NULL,
  `paytype` varchar(20) NOT NULL,
  `stamp` varchar(200) NOT NULL,
  `invoice` varchar(20) DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `proforma`
--

INSERT INTO `proforma` (`id`, `barcode`, `productname`, `description`, `quantity`, `selling_price`, `buying_price`, `tax`, `vat_amount`, `amount`, `sale_id`, `sale_time`, `sale_date`, `cashier`, `c_name`, `c_tin`, `c_vrn`, `c_address`, `discount`, `net_amount`, `category`, `color`, `size`, `lpo`, `paytype`, `stamp`, `invoice`, `location`) VALUES
(8, '23256321', 'JK WALL PUTTY', 'JK WALL PUTTY', '1', '22000', '19500', '1', '3356', '22000', '8', '00:00:00.000000', '2024-03-20', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '18644', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Wed Mar 20 2024 20:49:25 GMT+0300 (East Africa Time)', '8', 'BRANCH-A'),
(7, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '7', '00:00:00.000000', '2024-03-19', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Tue Mar 19 2024 21:27:46 GMT+0300 (East Africa Time)', '7', 'BRANCH-A'),
(6, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '6', '00:00:00.000000', '2024-03-19', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Tue Mar 19 2024 21:13:06 GMT+0300 (East Africa Time)', '6', 'BRANCH-A'),
(5, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '1', '00:00:00.000000', '2024-03-19', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Tue Mar 19 2024 21:01:52 GMT+0300 (East Africa Time)', '1', 'BRANCH-A'),
(9, '85296321', 'JK WHITE CEMENT', 'JK WHITE CEMENT', '5', '38000', '22000', '1', '28983', '190000', '9', '00:00:00.000000', '2024-03-20', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '161017', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Wed Mar 20 2024 21:49:39 GMT+0300 (East Africa Time)', '9', 'BRANCH-A'),
(10, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '10', '00:00:00.000000', '2024-03-21', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Thu Mar 21 2024 19:24:06 GMT+0300 (East Africa Time)', '10', 'BRANCH-A'),
(11, '52632', 'korosho 100grams', 'korosho 100grams', '1', '10000', '1800', '5', '1525', '10000', '11', '00:00:00.000000', '2024-03-21', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '8475', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Thu Mar 21 2024 19:31:08 GMT+0300 (East Africa Time)', '11', 'BRANCH-A'),
(12, '52632', 'korosho 100grams', 'korosho 100grams', '1', '10000', '1800', '5', '1525', '10000', '12', '00:00:00.000000', '2024-03-21', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '8475', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Thu Mar 21 2024 19:56:03 GMT+0300 (East Africa Time)', '12', 'BRANCH-A'),
(13, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', '13', '00:00:00.000000', '2024-03-21', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Thu Mar 21 2024 20:01:08 GMT+0300 (East Africa Time)', '13', 'BRANCH-A'),
(14, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '14', '00:00:00.000000', '2024-03-21', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Thu Mar 21 2024 20:12:45 GMT+0300 (East Africa Time)', '14', 'BRANCH-A'),
(15, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '15', '00:00:00.000000', '2024-03-21', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Thu Mar 21 2024 20:26:34 GMT+0300 (East Africa Time)', '15', 'BRANCH-A'),
(16, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '16', '00:00:00.000000', '2024-03-23', 'Goodluck Nakos', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Sun Mar 24 2024 02:02:29 GMT+0300 (East Africa Time)', '16', 'BRANCH-C'),
(17, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '1', '1500', '1000', '1', '229', '1500', '16', '00:00:00.000000', '2024-03-23', 'Goodluck Nakos', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '1271', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Sun Mar 24 2024 02:02:29 GMT+0300 (East Africa Time)', '16', 'BRANCH-C'),
(18, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', '17', '00:00:00.000000', '2024-03-24', 'Goodluck Nakos', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Sun Mar 24 2024 13:01:48 GMT+0300 (East Africa Time)', '17', 'BRANCH-C'),
(19, '36266', 'SOFTCARE', 'SOFTCARE', '1', '500', '330', '1', '76', '500', '18', '00:00:00.000000', '2024-03-25', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '424', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Mar 25 2024 11:43:29 GMT+0300 (East Africa Time)', '18', 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `proforma_summary`
--

DROP TABLE IF EXISTS `proforma_summary`;
CREATE TABLE IF NOT EXISTS `proforma_summary` (
  `sale_id` int(20) NOT NULL AUTO_INCREMENT,
  `buyer_tin` varchar(100) NOT NULL,
  `buyer_vrn` varchar(100) NOT NULL,
  `buyer_name` varchar(100) NOT NULL,
  `buyer_address` varchar(100) NOT NULL,
  `sale_date` date NOT NULL,
  `salessum` int(20) NOT NULL,
  `amountpaid` int(20) NOT NULL,
  `due` int(20) NOT NULL,
  `stamp` varchar(100) NOT NULL,
  `invoice` int(20) DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`sale_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `proforma_summary`
--

INSERT INTO `proforma_summary` (`sale_id`, `buyer_tin`, `buyer_vrn`, `buyer_name`, `buyer_address`, `sale_date`, `salessum`, `amountpaid`, `due`, `stamp`, `invoice`, `location`) VALUES
(8, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-20', 22000, 22000, 0, 'Wed Mar 20 2024 20:49:25 GMT+0300 (East Africa Time)', 8, 'BRANCH-A'),
(7, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-19', 700, 700, 0, 'Tue Mar 19 2024 21:27:46 GMT+0300 (East Africa Time)', 7, 'BRANCH-A'),
(6, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-19', 700, 700, 0, 'Tue Mar 19 2024 21:13:06 GMT+0300 (East Africa Time)', 6, 'BRANCH-A'),
(5, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-19', 700, 700, 0, 'Tue Mar 19 2024 21:01:52 GMT+0300 (East Africa Time)', 1, 'BRANCH-A'),
(9, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-20', 190000, 190000, 0, 'Wed Mar 20 2024 21:49:39 GMT+0300 (East Africa Time)', 9, 'BRANCH-A'),
(10, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-21', 700, 700, 0, 'Thu Mar 21 2024 19:24:06 GMT+0300 (East Africa Time)', 10, 'BRANCH-A'),
(11, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-21', 10000, 10000, 0, 'Thu Mar 21 2024 19:31:08 GMT+0300 (East Africa Time)', 11, 'BRANCH-A'),
(12, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-21', 10000, 10000, 0, 'Thu Mar 21 2024 19:56:03 GMT+0300 (East Africa Time)', 12, 'BRANCH-A'),
(13, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-21', 150, 150, 0, 'Thu Mar 21 2024 20:01:08 GMT+0300 (East Africa Time)', 13, 'BRANCH-A'),
(14, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-21', 700, 700, 0, 'Thu Mar 21 2024 20:12:45 GMT+0300 (East Africa Time)', 14, 'BRANCH-A'),
(15, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-21', 700, 700, 0, 'Thu Mar 21 2024 20:26:34 GMT+0300 (East Africa Time)', 15, 'BRANCH-A'),
(16, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-23', 2200, 2200, 0, 'Sun Mar 24 2024 02:02:29 GMT+0300 (East Africa Time)', 16, 'BRANCH-C'),
(17, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-24', 700, 700, 0, 'Sun Mar 24 2024 13:01:48 GMT+0300 (East Africa Time)', 17, 'BRANCH-C'),
(18, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-25', 500, 500, 0, 'Mon Mar 25 2024 11:43:29 GMT+0300 (East Africa Time)', 18, 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
CREATE TABLE IF NOT EXISTS `purchases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `productname` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `tax` varchar(3) NOT NULL,
  `vat_amount` decimal(10,0) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `p_id` int(10) NOT NULL,
  `p_time` time(6) NOT NULL,
  `p_date` date NOT NULL,
  `cashier` varchar(100) NOT NULL,
  `s_name` varchar(100) NOT NULL,
  `s_tin` varchar(100) NOT NULL,
  `s_vrn` varchar(100) NOT NULL,
  `s_address` varchar(50) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `category` varchar(10) NOT NULL,
  `color` varchar(100) NOT NULL,
  `size` varchar(100) NOT NULL,
  `lpo` varchar(100) NOT NULL,
  `paytype` varchar(100) NOT NULL,
  `invoice` varchar(100) NOT NULL,
  `comment` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `collected_by` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=345 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `barcode`, `productname`, `description`, `quantity`, `selling_price`, `buying_price`, `tax`, `vat_amount`, `amount`, `p_id`, `p_time`, `p_date`, `cashier`, `s_name`, `s_tin`, `s_vrn`, `s_address`, `discount`, `net_amount`, `category`, `color`, `size`, `lpo`, `paytype`, `invoice`, `comment`, `location`, `collected_by`) VALUES
(272, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 1, '00:00:00.000000', '2024-01-13', 'administra', 'SHOLO MWAM', '3333333', '8525862R', 'moriondo', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(273, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 1, '00:00:00.000000', '2024-01-13', 'administra', 'SHOLO MWAM', '3333333', '8525862R', 'moriondo', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(274, '36266', 'SOFTCARE', 'SOFTCARE', '1', '500', '330', '1', '76', '500', 1, '00:00:00.000000', '2024-01-13', 'administra', 'SHOLO MWAM', '3333333', '8525862R', 'moriondo', '0', '424', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(275, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 2, '00:00:00.000000', '2024-01-21', 'administra', 'test', 'test', 'test', 'test', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(276, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 3, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(277, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '5', '1000', '900', '1', '763', '5000', 4, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '4237', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(278, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '61', '700', '650', '1', '6514', '42700', 5, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '36186', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(279, '52632', 'korosho 100grams', 'korosho 100grams', '5', '10000', '1800', '5', '0', '50000', 6, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '50000', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(280, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 7, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'NA', 'NA', 'NA', '', '', ''),
(281, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 8, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'PO121', '1', 'INV3625', 'Normal Invoice', '', ''),
(282, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 9, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'order 125', 'paid', 'Inv 8452', 'normal', '', ''),
(283, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '10', '150', '85', '1', '229', '1500', 10, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '1271', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '12321', 'NormalInvoice', '', ''),
(284, '987456', 'BANANA CRISPS 200GRAMS', 'BANANA CRISPS 200GRAMS', '8', '4000', '3500', '3', '0', '32000', 10, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '32000', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '12321', 'NormalInvoice', '', ''),
(285, '888766', 'MANGO PICKLE', 'MANGO PICKLE', '1', '2300', '2000', '1', '351', '2300', 10, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '1949', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '5682', 'NormalInvoice', '', ''),
(286, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 11, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '845', 'NormalInvoice', '', ''),
(287, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 12, '00:00:00.000000', '2024-02-14', 'Yona Molle', 'MZEE WA MI', '56252536', '40999428R', 'MOROCCO', '0', '847', 'FOOD', 'n/a', 'n/a', 'OPQ123', 'paid', '31245', 'NormalInvoice', '', ''),
(288, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 12, '00:00:00.000000', '2024-02-14', 'Yona Molle', 'MZEE WA MI', '56252536', '40999428R', 'MOROCCO', '0', '9322', 'FOOD', 'n/a', 'n/a', 'OPQ123', 'paid', '31245', 'NormalInvoice', '', ''),
(289, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 13, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'lokj', 'NormalInvoice', '', ''),
(290, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '5', '1000', '900', '1', '763', '5000', 14, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '4237', 'FOOD', 'n/a', 'n/a', '23', 'paid', 're908', 'NormalInvoice', '', ''),
(291, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '3', '1000', '900', '1', '458', '3000', 14, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2542', 'FOOD', 'n/a', 'n/a', '23', 'paid', 're908', 'NormalInvoice', '', ''),
(292, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 14, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', '23', 'paid', 're908', 'NormalInvoice', '', ''),
(293, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 15, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '2535', 'NormalInvoice', '', ''),
(294, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 15, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '2535', 'NormalInvoice', '', ''),
(295, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 16, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yu852', 'NormalInvoice', '', ''),
(296, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 16, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yu852', 'NormalInvoice', '', ''),
(297, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 16, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yu852', 'NormalInvoice', '', ''),
(298, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '99', '650', 17, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '551', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 're123', 'NormalInvoice', '', ''),
(299, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 17, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 're123', 'NormalInvoice', '', ''),
(300, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 17, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 're123', 'NormalInvoice', '', ''),
(301, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 18, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', '567', 'paid', '345', 'NormalInvoice', '', ''),
(302, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 18, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', '567', 'paid', '345', 'NormalInvoice', '', ''),
(303, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 19, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '980', 'NormalInvoice', '', ''),
(304, '52632', 'korosho 100grams', 'korosho 100grams', '1', '10000', '1800', '5', '0', '10000', 19, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '10000', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '980', 'NormalInvoice', '', ''),
(305, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 20, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '0987', 'NormalInvoice', '', ''),
(306, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 20, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '0987', 'NormalInvoice', '', ''),
(307, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', '10', '100', '850', '1', '1297', '8500', 20, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '7203', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '0987', 'NormalInvoice', '', ''),
(308, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 21, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yihua123', 'NormalInvoice', '', ''),
(309, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 21, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yihua123', 'NormalInvoice', '', ''),
(310, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 22, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '3310', 'NormalInvoice', '', ''),
(311, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 23, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', 'ci234', 'NormalInvoice', '', ''),
(312, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 23, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', 'ci234', 'NormalInvoice', '', ''),
(313, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 24, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '6778', 'NormalInvoice', '', ''),
(314, '84526212', 'SOFTCARE BAG 64PCS 9.1-15KG', 'SOFTCARE BAG 64PCS 9.1-15KG', '1', '23000', '20000', '3', '0', '23000', 25, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '23000', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '8', 'NormalInvoice', '', ''),
(315, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 25, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '8', 'NormalInvoice', '', ''),
(316, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 26, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '536', 'NormalInvoice', '', ''),
(317, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 27, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '52368', 'NormalInvoice', 'BRANCH-A', ''),
(318, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 27, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '52368', 'NormalInvoice', 'BRANCH-A', ''),
(319, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 28, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'jjkk526', 'NormalInvoice', 'BRANCH-A', ''),
(320, '98779', 'MIRINDA PINNEAPLE', 'MIRINDA PINNEAPLE', '5', '600', '550', '1', '419', '2750', 29, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2331', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '85463', 'NormalInvoice', 'BRANCH-A', ''),
(321, '888766', 'MANGO PICKLE', 'MANGO PICKLE', '4', '2300', '2000', '1', '1220', '8000', 29, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '6780', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '85463', 'NormalInvoice', 'BRANCH-A', ''),
(322, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '3', '11000', '9000', '1', '4119', '27000', 29, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '22881', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '85463', 'NormalInvoice', 'BRANCH-A', ''),
(324, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 31, '00:00:00.000000', '2024-02-21', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '523', 'NormalInvoice', 'BRANCH-A', ''),
(325, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 31, '00:00:00.000000', '2024-02-21', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '523', 'NormalInvoice', 'BRANCH-A', ''),
(326, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '2000', '700', '650', '1', '198305', '1300000', 32, '00:00:00.000000', '2024-02-25', 'administrator-A', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '1101695', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '6965', 'NormalInvoice', 'BRANCH-A', ''),
(327, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '20', '700', '650', '1', '1983', '13000', 33, '00:00:00.000000', '2024-03-07', 'Goodluck Nakos', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '11017', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'in523', 'NormalInvoice', 'BRANCH-C', ''),
(328, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '108', '1500', '1000', '1', '16475', '108000', 34, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '91525', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '362', 'NormalInvoice', 'BRANCH-A', ''),
(329, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '50', '1500', '1000', '1', '7627', '50000', 35, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '42373', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '52632', 'NormalInvoice', 'BRANCH-A', ''),
(330, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '50', '1500', '1000', '1', '7627', '50000', 36, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '42373', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '965', 'NormalInvoice', 'BRANCH-A', ''),
(331, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '35', '1500', '1000', '1', '5339', '35000', 37, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '29661', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'notpaid', '7896', 'NormalInvoice', 'BRANCH-A', ''),
(332, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '100', '700', '650', '1', '9915', '65000', 38, '00:00:00.000000', '2024-03-10', 'Goodluck Nakos', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '55085', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '9634', 'NormalInvoice', 'BRANCH-C', ''),
(333, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '101', '700', '650', '1', '10014', '65650', 39, '00:00:00.000000', '2024-03-10', 'Goodluck Nakos', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '55636', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '15222', 'NormalInvoice', 'BRANCH-C', ''),
(334, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '1', '1500', '1000', '1', '229', '1500', 40, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '1271', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(335, '898656', 'POTATO CRISPS 100GRAMS', 'POTATO CRISPS 100GRAMS', '1', '2000', '1800', '3', '0', '2000', 40, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2000', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(336, '898656', 'POTATO CRISPS 100GRAMS', 'POTATO CRISPS 100GRAMS', '1', '2000', '1800', '3', '0', '2000', 41, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2000', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(337, '36266', 'SOFTCARE', 'SOFTCARE', '1', '500', '330', '1', '76', '500', 41, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '424', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(338, '52632', 'korosho 100grams', 'korosho 100grams', '11', '10000', '1800', '5', '0', '19800', 42, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '19800', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(339, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 43, '00:00:00.000000', '2024-03-25', 'administrator-A', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(340, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 43, '00:00:00.000000', '2024-03-25', 'administrator-A', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(341, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 44, '00:00:00.000000', '2024-03-25', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(342, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 45, '00:00:00.000000', '2024-03-29', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '5236', 'NormalInvoice', 'BRANCH-A', ''),
(343, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 46, '00:00:00.000000', '2024-03-29', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'y787', 'NormalInvoice', 'BRANCH-A', 'Yona E Mollel'),
(344, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 46, '00:00:00.000000', '2024-03-29', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'y787', 'NormalInvoice', 'BRANCH-A', 'Yona E Mollel');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_summary`
--

DROP TABLE IF EXISTS `purchase_summary`;
CREATE TABLE IF NOT EXISTS `purchase_summary` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `productname` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `tax` varchar(3) NOT NULL,
  `vat_amount` decimal(10,0) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `p_id` int(100) NOT NULL,
  `p_time` time(6) NOT NULL,
  `p_date` date NOT NULL,
  `cashier` varchar(100) NOT NULL,
  `s_name` varchar(100) NOT NULL,
  `s_tin` varchar(100) NOT NULL,
  `s_vrn` varchar(100) NOT NULL,
  `s_address` varchar(100) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `category` varchar(100) NOT NULL,
  `color` varchar(100) NOT NULL,
  `size` varchar(100) NOT NULL,
  `lpo` varchar(100) NOT NULL,
  `paytype` varchar(100) NOT NULL,
  `invoice` varchar(100) NOT NULL,
  `comment` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `collected_by` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=339 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `purchase_summary`
--

INSERT INTO `purchase_summary` (`id`, `barcode`, `productname`, `description`, `quantity`, `selling_price`, `buying_price`, `tax`, `vat_amount`, `amount`, `p_id`, `p_time`, `p_date`, `cashier`, `s_name`, `s_tin`, `s_vrn`, `s_address`, `discount`, `net_amount`, `category`, `color`, `size`, `lpo`, `paytype`, `invoice`, `comment`, `location`, `collected_by`) VALUES
(266, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 1, '00:00:00.000000', '2024-01-13', 'administra', 'SHOLO MWAM', '3333333', '8525862R', 'moriondo', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(267, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 1, '00:00:00.000000', '2024-01-13', 'administra', 'SHOLO MWAM', '3333333', '8525862R', 'moriondo', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(268, '36266', 'SOFTCARE', 'SOFTCARE', '1', '500', '330', '1', '76', '500', 1, '00:00:00.000000', '2024-01-13', 'administra', 'SHOLO MWAM', '3333333', '8525862R', 'moriondo', '0', '424', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(269, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 2, '00:00:00.000000', '2024-01-21', 'administra', 'test', 'test', 'test', 'test', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(270, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 3, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(271, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '5', '1000', '900', '1', '763', '5000', 4, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '4237', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(272, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '61', '700', '650', '1', '6514', '42700', 5, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '36186', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(273, '52632', 'korosho 100grams', 'korosho 100grams', '5', '10000', '1800', '5', '0', '50000', 6, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '50000', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', '', '', '', ''),
(274, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 7, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'NA', 'NA', 'NA', '', '', ''),
(275, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 8, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'PO121', '1', 'INV3625', 'Normal Invoice', '', ''),
(276, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 9, '00:00:00.000000', '2024-01-21', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'order 125', 'paid', 'Inv 8452', 'normal', '', ''),
(277, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '10', '150', '85', '1', '229', '1500', 10, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '1271', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '12321', 'NormalInvoice', '', ''),
(278, '987456', 'BANANA CRISPS 200GRAMS', 'BANANA CRISPS 200GRAMS', '8', '4000', '3500', '3', '0', '32000', 10, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '32000', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '12321', 'NormalInvoice', '', ''),
(279, '888766', 'MANGO PICKLE', 'MANGO PICKLE', '1', '2300', '2000', '1', '351', '2300', 10, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '1949', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '5682', 'NormalInvoice', '', ''),
(280, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 11, '00:00:00.000000', '2024-02-07', 'administra', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '845', 'NormalInvoice', '', ''),
(281, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 12, '00:00:00.000000', '2024-02-14', 'Yona Molle', 'MZEE WA MI', '56252536', '40999428R', 'MOROCCO', '0', '847', 'FOOD', 'n/a', 'n/a', 'OPQ123', 'paid', '31245', 'NormalInvoice', '', ''),
(282, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 12, '00:00:00.000000', '2024-02-14', 'Yona Molle', 'MZEE WA MI', '56252536', '40999428R', 'MOROCCO', '0', '9322', 'FOOD', 'n/a', 'n/a', 'OPQ123', 'paid', '31245', 'NormalInvoice', '', ''),
(283, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 13, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'lokj', 'NormalInvoice', '', ''),
(284, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '5', '1000', '900', '1', '763', '5000', 14, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '4237', 'FOOD', 'n/a', 'n/a', '23', 'paid', 're908', 'NormalInvoice', '', ''),
(285, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '3', '1000', '900', '1', '458', '3000', 14, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2542', 'FOOD', 'n/a', 'n/a', '23', 'paid', 're908', 'NormalInvoice', '', ''),
(286, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 14, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', '23', 'paid', 're908', 'NormalInvoice', '', ''),
(287, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 15, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '2535', 'NormalInvoice', '', ''),
(288, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 15, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '2535', 'NormalInvoice', '', ''),
(289, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 16, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yu852', 'NormalInvoice', '', ''),
(290, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 16, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yu852', 'NormalInvoice', '', ''),
(291, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 16, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yu852', 'NormalInvoice', '', ''),
(292, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '99', '650', 17, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '551', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 're123', 'NormalInvoice', '', ''),
(293, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 17, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 're123', 'NormalInvoice', '', ''),
(294, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 17, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 're123', 'NormalInvoice', '', ''),
(295, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 18, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', '567', 'paid', '345', 'NormalInvoice', '', ''),
(296, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 18, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', '567', 'paid', '345', 'NormalInvoice', '', ''),
(297, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 19, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '980', 'NormalInvoice', '', ''),
(298, '52632', 'korosho 100grams', 'korosho 100grams', '1', '10000', '1800', '5', '0', '10000', 19, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '10000', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '980', 'NormalInvoice', '', ''),
(299, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 20, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '0987', 'NormalInvoice', '', ''),
(300, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 20, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '0987', 'NormalInvoice', '', ''),
(301, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', '10', '100', '850', '1', '1297', '8500', 20, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '7203', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '0987', 'NormalInvoice', '', ''),
(302, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 21, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yihua123', 'NormalInvoice', '', ''),
(303, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 21, '00:00:00.000000', '2024-02-14', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'yihua123', 'NormalInvoice', '', ''),
(304, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 22, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '3310', 'NormalInvoice', '', ''),
(305, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 23, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', 'ci234', 'NormalInvoice', '', ''),
(306, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 23, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', 'ci234', 'NormalInvoice', '', ''),
(307, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 24, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '6778', 'NormalInvoice', '', ''),
(308, '84526212', 'SOFTCARE BAG 64PCS 9.1-15KG', 'SOFTCARE BAG 64PCS 9.1-15KG', '1', '23000', '20000', '3', '0', '23000', 25, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '23000', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '8', 'NormalInvoice', '', ''),
(309, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 25, '00:00:00.000000', '2024-02-15', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '8', 'NormalInvoice', '', ''),
(310, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 26, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '536', 'NormalInvoice', '', ''),
(311, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 27, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '52368', 'NormalInvoice', 'BRANCH-A', ''),
(312, '76866', 'SUPA COMANDO', 'SUPA COMANDO', '1', '600', '450', '1', '92', '600', 27, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '508', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '52368', 'NormalInvoice', 'BRANCH-A', ''),
(313, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', '1', '1000', '900', '1', '153', '1000', 28, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '847', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'jjkk526', 'NormalInvoice', 'BRANCH-A', ''),
(314, '98779', 'MIRINDA PINNEAPLE', 'MIRINDA PINNEAPLE', '5', '600', '550', '1', '419', '2750', 29, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2331', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '85463', 'NormalInvoice', 'BRANCH-A', ''),
(315, '888766', 'MANGO PICKLE', 'MANGO PICKLE', '4', '2300', '2000', '1', '1220', '8000', 29, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '6780', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '85463', 'NormalInvoice', 'BRANCH-A', ''),
(316, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '3', '11000', '9000', '1', '4119', '27000', 29, '00:00:00.000000', '2024-02-19', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '22881', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '85463', 'NormalInvoice', 'BRANCH-A', ''),
(317, '', '', '', '1', '0', '0', '', '0', '0', 30, '00:00:00.000000', '2024-02-19', 'trista', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '0', '', 'n/a', 'n/a', 'n/a', 'paid', 'hhhh', 'NormalInvoice', 'BRANCH-B', ''),
(318, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 31, '00:00:00.000000', '2024-02-21', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '523', 'NormalInvoice', 'BRANCH-A', ''),
(319, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 31, '00:00:00.000000', '2024-02-21', 'Yona Mollel', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '523', 'NormalInvoice', 'BRANCH-A', ''),
(320, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '2000', '700', '650', '1', '198305', '1300000', 32, '00:00:00.000000', '2024-02-25', 'administrator-A', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '1101695', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '6965', 'NormalInvoice', 'BRANCH-A', ''),
(321, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '20', '700', '650', '1', '1983', '13000', 33, '00:00:00.000000', '2024-03-07', 'Goodluck Nakos', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '11017', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'in523', 'NormalInvoice', 'BRANCH-C', ''),
(322, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '108', '1500', '1000', '1', '16475', '108000', 34, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '91525', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '362', 'NormalInvoice', 'BRANCH-A', ''),
(323, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '50', '1500', '1000', '1', '7627', '50000', 35, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '42373', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '52632', 'NormalInvoice', 'BRANCH-A', ''),
(324, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '50', '1500', '1000', '1', '7627', '50000', 36, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '42373', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'paid', '965', 'NormalInvoice', 'BRANCH-A', ''),
(325, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '35', '1500', '1000', '1', '5339', '35000', 37, '00:00:00.000000', '2024-03-09', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '29661', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'notpaid', '7896', 'NormalInvoice', 'BRANCH-A', ''),
(326, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '100', '700', '650', '1', '9915', '65000', 38, '00:00:00.000000', '2024-03-10', 'Goodluck Nakos', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '55085', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', '9634', 'NormalInvoice', 'BRANCH-C', ''),
(327, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '101', '700', '650', '1', '10014', '65650', 39, '00:00:00.000000', '2024-03-10', 'Goodluck Nakos', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '55636', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '15222', 'NormalInvoice', 'BRANCH-C', ''),
(328, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '1', '1500', '1000', '1', '229', '1500', 40, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '1271', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(329, '898656', 'POTATO CRISPS 100GRAMS', 'POTATO CRISPS 100GRAMS', '1', '2000', '1800', '3', '0', '2000', 40, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2000', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(330, '898656', 'POTATO CRISPS 100GRAMS', 'POTATO CRISPS 100GRAMS', '1', '2000', '1800', '3', '0', '2000', 41, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '2000', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(331, '36266', 'SOFTCARE', 'SOFTCARE', '1', '500', '330', '1', '76', '500', 41, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '424', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(332, '52632', 'korosho 100grams', 'korosho 100grams', '11', '10000', '1800', '5', '0', '19800', 42, '00:00:00.000000', '2024-03-23', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '19800', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(333, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 43, '00:00:00.000000', '2024-03-25', 'administrator-A', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(334, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 43, '00:00:00.000000', '2024-03-25', 'administrator-A', 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(335, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 44, '00:00:00.000000', '2024-03-25', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'GRN', 'GRN', 'Goods_received', 'BRANCH-A', ''),
(336, '632145', 'JUCY COLA 50GRAMS', 'JUCY COLA 50GRAMS', '1', '150', '85', '1', '23', '150', 45, '00:00:00.000000', '2024-03-29', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '127', 'FOOD', 'n/a', 'n/a', 'n/a', 'notpaid', '5236', 'NormalInvoice', 'BRANCH-A', ''),
(337, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '1', '107', '700', 46, '00:00:00.000000', '2024-03-29', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'y787', 'NormalInvoice', 'BRANCH-A', 'Yona E Mollel'),
(338, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', '1', '11000', '9000', '1', '1678', '11000', 46, '00:00:00.000000', '2024-03-29', 'administrator-A', 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0', '9322', 'FOOD', 'n/a', 'n/a', 'n/a', 'paid', 'y787', 'NormalInvoice', 'BRANCH-A', 'Yona E Mollel');

-- --------------------------------------------------------

--
-- Table structure for table `receipts_summary`
--

DROP TABLE IF EXISTS `receipts_summary`;
CREATE TABLE IF NOT EXISTS `receipts_summary` (
  `sale_id` int(20) NOT NULL AUTO_INCREMENT,
  `buyer_tin` varchar(100) NOT NULL,
  `buyer_vrn` varchar(100) NOT NULL,
  `buyer_name` varchar(100) NOT NULL,
  `buyer_address` varchar(100) NOT NULL,
  `sale_date` date NOT NULL,
  `salessum` int(20) NOT NULL,
  `amountpaid` int(20) NOT NULL,
  `due` int(20) NOT NULL,
  `stamp` varchar(100) NOT NULL,
  `invoice` int(20) DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`sale_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22639 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `receipts_summary`
--

INSERT INTO `receipts_summary` (`sale_id`, `buyer_tin`, `buyer_vrn`, `buyer_name`, `buyer_address`, `sale_date`, `salessum`, `amountpaid`, `due`, `stamp`, `invoice`, `location`) VALUES
(22245, '999999999', '40999428R', 'rogaroga', 'rogaroga', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22246, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22247, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22248, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22249, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22250, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22251, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22252, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22253, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22254, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22255, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29', 0, 0, 0, '', NULL, ''),
(22256, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-30', 0, 0, 0, '', NULL, ''),
(22257, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31', 0, 0, 0, '', NULL, ''),
(22258, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31', 0, 0, 0, '', NULL, ''),
(22259, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31', 0, 0, 0, '', NULL, ''),
(22260, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31', 0, 0, 0, '', NULL, ''),
(22261, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22262, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22263, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22264, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22265, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22266, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22267, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22268, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22269, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22270, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22271, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22272, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22273, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22274, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22275, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22276, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22277, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-01', 0, 0, 0, '', NULL, ''),
(22278, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22279, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22280, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22281, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22282, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22283, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22284, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22285, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22286, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22287, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22288, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22289, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22290, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22291, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22292, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22293, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22294, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22295, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22296, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22297, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22298, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22299, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22300, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22301, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22302, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22303, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22304, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22305, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22306, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22307, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22308, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22309, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-03', 0, 0, 0, '', NULL, ''),
(22310, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22311, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22312, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22313, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22314, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22315, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22316, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22317, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22318, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22319, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22320, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22321, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22322, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22323, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22324, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22325, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22326, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22327, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22328, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22329, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22330, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22331, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22332, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22333, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22334, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22335, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22336, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22337, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-05', 0, 0, 0, '', NULL, ''),
(22407, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-04', 0, 0, 0, '', NULL, ''),
(22406, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-04', 0, 0, 0, '', NULL, ''),
(22405, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-04', 0, 0, 0, '', NULL, ''),
(22404, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-03', 0, 0, 0, '', NULL, ''),
(22403, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-12-09', 0, 0, 0, '', NULL, ''),
(22402, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-19', 0, 0, 0, '', NULL, ''),
(22401, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-19', 0, 0, 0, '', NULL, ''),
(22400, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-17', 0, 0, 0, '', NULL, ''),
(22399, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-16', 0, 0, 0, '', NULL, ''),
(22398, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-16', 0, 0, 0, '', NULL, ''),
(22397, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-12', 0, 0, 0, '', NULL, ''),
(22396, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-12', 0, 0, 0, '', NULL, ''),
(22395, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-12', 0, 0, 0, '', NULL, ''),
(22394, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-12', 0, 0, 0, '', NULL, ''),
(22393, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-12', 0, 0, 0, '', NULL, ''),
(22392, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-12', 0, 0, 0, '', NULL, ''),
(22379, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-11', 0, 0, 0, '', NULL, ''),
(22378, '333333333', '8525862R', 'shamsa ford', 'shamsa ford', '2023-11-11', 0, 0, 0, '', NULL, ''),
(22377, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-11', 0, 0, 0, '', NULL, ''),
(22376, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-11', 0, 0, 0, '', NULL, ''),
(22375, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-11', 0, 0, 0, '', NULL, ''),
(22374, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-11', 0, 0, 0, '', NULL, ''),
(22373, '999999999', '40999428R', 'rogaroga', 'rogaroga', '2023-11-11', 0, 0, 0, '', NULL, ''),
(22372, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-10', 0, 0, 0, '', NULL, ''),
(22371, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-10', 0, 0, 0, '', NULL, ''),
(22370, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-10', 0, 0, 0, '', NULL, ''),
(22369, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-10', 0, 0, 0, '', NULL, ''),
(22368, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-11-07', 0, 0, 0, '', NULL, ''),
(22408, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-04', 0, 0, 0, '', NULL, ''),
(22409, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-07', 0, 0, 0, '', NULL, ''),
(22410, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-07', 0, 0, 0, '', NULL, ''),
(22411, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-07', 0, 0, 0, '', NULL, ''),
(22412, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-08', 0, 0, 0, '', NULL, ''),
(22413, '6521422', 'NIL', 'KILLANGARINI LTD', 'KILLANGARINI LTD', '2024-01-12', 0, 0, 0, '', NULL, ''),
(22414, '1', 'NIL', 'DUBE LUCKY', 'DUBE LUCKY', '2024-01-13', 0, 0, 0, '', NULL, ''),
(22415, '1', 'NIL', 'DUBE LUCKY', 'DUBE LUCKY', '2024-01-13', 0, 0, 0, '', NULL, ''),
(22416, '1', 'NIL', 'DUBE LUCKY', 'DUBE LUCKY', '2024-01-13', 0, 0, 0, '', NULL, ''),
(22417, '1', 'NIL', 'DUBE LUCKY', 'DUBE LUCKY', '2024-01-13', 0, 0, 0, '', NULL, ''),
(22418, '1', 'NIL', 'DUBE LUCKY', 'DUBE LUCKY', '2024-01-13', 0, 0, 0, '', NULL, ''),
(22419, '1', 'NIL', 'DUBE LUCKY', 'DUBE LUCKY', '2024-01-13', 0, 0, 0, '', NULL, ''),
(22420, '1', 'NIL', 'DUBE LUCKY', 'DUBE LUCKY', '2024-01-13', 0, 0, 0, '', NULL, ''),
(22421, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-21', 0, 0, 0, '', NULL, ''),
(22422, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-21', 0, 0, 0, '', NULL, ''),
(22423, 'test', 'test', 'test', 'test', '2024-01-21', 0, 0, 0, '', NULL, ''),
(22424, 'test', 'test', 'test', 'test', '2024-01-21', 0, 0, 0, '', NULL, ''),
(22425, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-01-21', 0, 0, 0, '', NULL, ''),
(22426, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-06', 0, 0, 0, '', NULL, ''),
(22427, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-06', 0, 0, 0, '', NULL, ''),
(22428, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-06', 0, 0, 0, '', NULL, ''),
(22429, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-06', 0, 0, 0, '', NULL, ''),
(22430, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-06', 0, 0, 0, '', NULL, ''),
(22431, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22432, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22433, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22434, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22435, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22436, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22437, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22438, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22439, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22440, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 0, 0, 0, '', NULL, ''),
(22441, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, '', NULL, ''),
(22442, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 2300, 0, 0, '', NULL, ''),
(22443, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, '', NULL, ''),
(22444, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 600, 0, 0, '', NULL, ''),
(22445, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1000, 0, 0, '', NULL, ''),
(22446, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1000, 0, 0, '1707649416', NULL, ''),
(22447, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 33000, 0, 0, '1707649474', NULL, ''),
(22448, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 2200, 0, 0, '01707649608', NULL, ''),
(22449, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, '01707649648', NULL, ''),
(22450, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, '2024-02-111707649718', NULL, ''),
(22451, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 3700, 0, 0, '2024-02-111707649741', NULL, ''),
(22452, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1150, 0, 0, '0', NULL, ''),
(22453, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1000, 0, 0, '0', NULL, ''),
(22454, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1700, 0, 0, '0', NULL, ''),
(22455, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1000, 0, 0, '0', NULL, ''),
(22456, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1700, 0, 0, '0', NULL, ''),
(22457, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1000, 0, 0, '0', NULL, ''),
(22458, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 10000, 0, 0, '0', NULL, ''),
(22459, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'hjhghj', NULL, ''),
(22460, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 15:30:23 GMT+0300 (East Africa Time)', NULL, ''),
(22461, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 1200, 0, 0, 'Sun Feb 11 2024 15:31:59 GMT+0300 (East Africa Time)', NULL, ''),
(22462, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 10000, 0, 0, 'Sun Feb 11 2024 15:35:51 GMT+0300 (East Africa Time)', NULL, ''),
(22463, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 800, 0, 0, 'Sun Feb 11 2024 15:40:10 GMT+0300 (East Africa Time)', NULL, ''),
(22464, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 15:53:59 GMT+0300 (East Africa Time)', NULL, ''),
(22465, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:10:49 GMT+0300 (East Africa Time)', NULL, ''),
(22466, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 10000, 0, 0, 'Sun Feb 11 2024 16:11:30 GMT+0300 (East Africa Time)', NULL, ''),
(22467, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 150, 0, 0, 'Sun Feb 11 2024 16:15:17 GMT+0300 (East Africa Time)', NULL, ''),
(22468, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:15:56 GMT+0300 (East Africa Time)', NULL, ''),
(22469, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:16:53 GMT+0300 (East Africa Time)', NULL, ''),
(22470, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:17:29 GMT+0300 (East Africa Time)', NULL, ''),
(22471, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:27:22 GMT+0300 (East Africa Time)', NULL, ''),
(22472, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:29:31 GMT+0300 (East Africa Time)', NULL, ''),
(22473, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 150, 0, 0, 'Sun Feb 11 2024 16:32:10 GMT+0300 (East Africa Time)', NULL, ''),
(22474, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:32:57 GMT+0300 (East Africa Time)', NULL, ''),
(22475, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 16:33:45 GMT+0300 (East Africa Time)', NULL, ''),
(22476, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 700, 0, 0, 'Sun Feb 11 2024 17:06:26 GMT+0300 (East Africa Time)', NULL, ''),
(22477, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 23800, 0, 0, 'Sun Feb 11 2024 17:07:59 GMT+0300 (East Africa Time)', NULL, ''),
(22478, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-11', 150, 0, 0, 'Sun Feb 11 2024 17:11:45 GMT+0300 (East Africa Time)', NULL, ''),
(22479, '123456789', '400203251', 'MR.MOVICKS', 'MR.MOVICKS', '2024-02-11', 12600, 0, 0, 'Sun Feb 11 2024 19:06:15 GMT+0300 (East Africa Time)', NULL, ''),
(22480, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 1000, 0, 0, 'Mon Feb 12 2024 13:28:11 GMT+0300 (East Africa Time)', NULL, ''),
(22481, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 15:41:31 GMT+0300 (East Africa Time)', NULL, ''),
(22482, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 10000, 0, 0, 'Mon Feb 12 2024 15:42:00 GMT+0300 (East Africa Time)', NULL, ''),
(22483, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 16:00:52 GMT+0300 (East Africa Time)', NULL, ''),
(22484, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 16:01:37 GMT+0300 (East Africa Time)', NULL, ''),
(22485, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 6700, 0, 0, 'Mon Feb 12 2024 16:19:29 GMT+0300 (East Africa Time)', NULL, ''),
(22486, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 16:41:06 GMT+0300 (East Africa Time)', NULL, ''),
(22487, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 6700, 0, 0, 'Mon Feb 12 2024 16:54:53 GMT+0300 (East Africa Time)', NULL, ''),
(22488, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 16:59:50 GMT+0300 (East Africa Time)', NULL, ''),
(22489, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 17:00:39 GMT+0300 (East Africa Time)', NULL, ''),
(22490, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 17:00:51 GMT+0300 (East Africa Time)', NULL, ''),
(22491, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 1000, 0, 0, 'Mon Feb 12 2024 17:01:13 GMT+0300 (East Africa Time)', NULL, ''),
(22492, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 21:23:11 GMT+0300 (East Africa Time)', NULL, ''),
(22493, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 21:27:04 GMT+0300 (East Africa Time)', NULL, ''),
(22494, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 600, 0, 0, 'Mon Feb 12 2024 21:43:44 GMT+0300 (East Africa Time)', NULL, ''),
(22495, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 22:46:30 GMT+0300 (East Africa Time)', NULL, ''),
(22496, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 22:52:42 GMT+0300 (East Africa Time)', NULL, ''),
(22497, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 700, 0, 0, 'Mon Feb 12 2024 22:54:17 GMT+0300 (East Africa Time)', NULL, ''),
(22498, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 1000, 0, 0, 'Mon Feb 12 2024 23:04:03 GMT+0300 (East Africa Time)', NULL, ''),
(22499, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 1600, 0, 0, 'Mon Feb 12 2024 23:05:24 GMT+0300 (East Africa Time)', NULL, ''),
(22500, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 5000, 0, 0, 'Mon Feb 12 2024 23:09:26 GMT+0300 (East Africa Time)', NULL, ''),
(22501, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-12', 13800, 0, 0, 'Mon Feb 12 2024 23:20:32 GMT+0300 (East Africa Time)', NULL, ''),
(22502, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 10000, 0, 0, 'Wed Feb 14 2024 13:03:49 GMT+0300 (East Africa Time)', NULL, ''),
(22503, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 1000, 0, 0, 'Wed Feb 14 2024 13:15:52 GMT+0300 (East Africa Time)', NULL, ''),
(22504, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 7100, 0, 0, 'Wed Feb 14 2024 13:31:32 GMT+0300 (East Africa Time)', NULL, ''),
(22505, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 4700, 0, 0, 'Wed Feb 14 2024 13:33:43 GMT+0300 (East Africa Time)', NULL, ''),
(22506, '123456789', '400203251', 'MR.MOVICKS', 'MR.MOVICKS', '2024-02-14', 58400, 0, 0, 'Wed Feb 14 2024 13:35:04 GMT+0300 (East Africa Time)', NULL, ''),
(22507, '333333333', '8525862R', 'shamsa ford', 'shamsa ford', '2024-02-14', 12600, 0, 0, 'Wed Feb 14 2024 13:41:46 GMT+0300 (East Africa Time)', NULL, ''),
(22508, '147258369', '400232562', 'LIU LIU', 'LIU LIU', '2024-02-14', 1700, 0, 0, 'Wed Feb 14 2024 13:44:22 GMT+0300 (East Africa Time)', NULL, ''),
(22509, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 13:55:23 GMT+0300 (East Africa Time)', NULL, ''),
(22510, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 14:00:28 GMT+0300 (East Africa Time)', NULL, ''),
(22511, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 16:06:20 GMT+0300 (East Africa Time)', NULL, ''),
(22512, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 150, 0, 0, 'Wed Feb 14 2024 16:13:18 GMT+0300 (East Africa Time)', NULL, ''),
(22513, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 1700, 0, 0, 'Wed Feb 14 2024 16:24:51 GMT+0300 (East Africa Time)', NULL, ''),
(22514, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 150, 0, 0, 'Wed Feb 14 2024 16:33:47 GMT+0300 (East Africa Time)', NULL, ''),
(22515, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 23000, 0, 0, 'Wed Feb 14 2024 16:54:40 GMT+0300 (East Africa Time)', NULL, ''),
(22516, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 16:58:24 GMT+0300 (East Africa Time)', NULL, ''),
(22517, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 150, 0, 0, 'Wed Feb 14 2024 17:23:25 GMT+0300 (East Africa Time)', NULL, ''),
(22518, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 150, 0, 0, 'Wed Feb 14 2024 17:26:26 GMT+0300 (East Africa Time)', NULL, ''),
(22519, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 17:28:07 GMT+0300 (East Africa Time)', NULL, ''),
(22520, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 150, 0, 0, 'Wed Feb 14 2024 17:34:13 GMT+0300 (East Africa Time)', NULL, ''),
(22521, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 17:35:50 GMT+0300 (East Africa Time)', NULL, ''),
(22522, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 17:44:19 GMT+0300 (East Africa Time)', NULL, ''),
(22523, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 700, 0, 0, 'Wed Feb 14 2024 17:47:23 GMT+0300 (East Africa Time)', NULL, ''),
(22524, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 1600, 1000, 0, 'Wed Feb 14 2024 20:00:46 GMT+0300 (East Africa Time)', NULL, ''),
(22525, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 2000, 1500, 0, 'Wed Feb 14 2024 20:04:30 GMT+0300 (East Africa Time)', NULL, ''),
(22526, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 12150, 12000, 0, 'Wed Feb 14 2024 20:05:26 GMT+0300 (East Africa Time)', NULL, ''),
(22527, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 2150, 150, 0, 'Wed Feb 14 2024 20:06:26 GMT+0300 (East Africa Time)', NULL, ''),
(22528, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 150, 0, 0, 'Wed Feb 14 2024 20:07:15 GMT+0300 (East Africa Time)', NULL, ''),
(22529, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 1000, 1000, 0, 'Wed Feb 14 2024 20:08:47 GMT+0300 (East Africa Time)', NULL, ''),
(22530, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 11700, 11000, 0, 'Wed Feb 14 2024 20:09:49 GMT+0300 (East Africa Time)', NULL, ''),
(22531, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-14', 1600, 600, 1000, 'Wed Feb 14 2024 20:45:26 GMT+0300 (East Africa Time)', NULL, ''),
(22532, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 1600, 0, 1600, 'Thu Feb 15 2024 17:32:38 GMT+0300 (East Africa Time)', NULL, ''),
(22533, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 1600, 0, 1600, 'Thu Feb 15 2024 17:32:38 GMT+0300 (East Africa Time)', NULL, ''),
(22534, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 1600, 0, 1600, 'Thu Feb 15 2024 17:32:38 GMT+0300 (East Africa Time)', NULL, ''),
(22535, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 1600, 0, 1600, 'Thu Feb 15 2024 17:32:38 GMT+0300 (East Africa Time)', NULL, ''),
(22536, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 150, 0, 150, 'Thu Feb 15 2024 17:35:01 GMT+0300 (East Africa Time)', NULL, ''),
(22537, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 46850, 46850, 0, 'Thu Feb 15 2024 17:43:10 GMT+0300 (East Africa Time)', NULL, ''),
(22538, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 1000, 1000, 0, 'Thu Feb 15 2024 22:25:29 GMT+0300 (East Africa Time)', NULL, ''),
(22539, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 1000, 1000, 0, 'Thu Feb 15 2024 22:25:29 GMT+0300 (East Africa Time)', NULL, ''),
(22540, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 1000, 1000, 0, 'Thu Feb 15 2024 22:25:29 GMT+0300 (East Africa Time)', 1, ''),
(22541, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 700, 700, 0, 'Thu Feb 15 2024 22:37:06 GMT+0300 (East Africa Time)', 2, ''),
(22542, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 11000, 11000, 0, 'Thu Feb 15 2024 22:59:17 GMT+0300 (East Africa Time)', 3, ''),
(22543, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 600, 600, 0, 'Thu Feb 15 2024 23:14:04 GMT+0300 (East Africa Time)', 4, ''),
(22544, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 700, 700, 0, 'Thu Feb 15 2024 23:26:45 GMT+0300 (East Africa Time)', 5, ''),
(22545, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 10000, 10000, 0, 'Thu Feb 15 2024 23:29:57 GMT+0300 (East Africa Time)', 6, ''),
(22546, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 700, 700, 0, 'Thu Feb 15 2024 23:30:43 GMT+0300 (East Africa Time)', 7, ''),
(22547, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 700, 700, 0, 'Thu Feb 15 2024 23:35:12 GMT+0300 (East Africa Time)', 8, ''),
(22548, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 700, 700, 0, 'Thu Feb 15 2024 23:39:45 GMT+0300 (East Africa Time)', 9, ''),
(22549, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-15', 150, 150, 0, 'Fri Feb 16 2024 00:04:51 GMT+0300 (East Africa Time)', NULL, ''),
(22550, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-16', 14100, 14100, 0, 'Fri Feb 16 2024 16:05:20 GMT+0300 (East Africa Time)', 10, ''),
(22551, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-16', 11700, 11700, 0, 'Fri Feb 16 2024 16:06:33 GMT+0300 (East Africa Time)', NULL, ''),
(22552, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-16', 12000, 12000, 0, 'Fri Feb 16 2024 16:11:32 GMT+0300 (East Africa Time)', 11, ''),
(22553, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-16', 11700, 11700, 0, 'Fri Feb 16 2024 16:15:58 GMT+0300 (East Africa Time)', 12, ''),
(22554, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-16', 4300, 4300, 0, 'Fri Feb 16 2024 16:18:59 GMT+0300 (East Africa Time)', NULL, ''),
(22555, '123123123', 'NIL', 'WAYDAD LTD', 'WAYDAD LTD', '2024-02-16', 180000, 180000, 0, 'Fri Feb 16 2024 16:46:26 GMT+0300 (East Africa Time)', NULL, ''),
(22556, '123123123', 'NIL', 'WAYDAD LTD', 'WAYDAD LTD', '2024-02-16', 664000, 664000, 0, 'Fri Feb 16 2024 16:47:48 GMT+0300 (East Africa Time)', 13, ''),
(22557, '123123123', 'NIL', 'WAYDAD LTD', 'WAYDAD LTD', '2024-02-16', 158000, 158000, 0, 'Fri Feb 16 2024 16:55:10 GMT+0300 (East Africa Time)', NULL, ''),
(22558, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 2450, 2450, 0, 'Sun Feb 18 2024 13:11:29 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22559, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 2450, 2450, 0, 'Sun Feb 18 2024 13:11:29 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22560, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 13:12:57 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22561, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 13:14:48 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22562, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 1300, 1300, 0, 'Sun Feb 18 2024 13:15:09 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22563, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 600, 600, 0, 'Sun Feb 18 2024 13:16:24 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22564, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 13:17:11 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22565, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 1300, 1300, 0, 'Sun Feb 18 2024 13:18:01 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22566, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 17:07:57 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22567, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 17:10:02 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22568, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 1000, 1000, 0, 'Sun Feb 18 2024 17:15:31 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22569, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 1000, 1000, 0, 'Sun Feb 18 2024 17:19:47 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22570, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 1000, 1000, 0, 'Sun Feb 18 2024 17:22:53 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22571, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 1000, 1000, 0, 'Sun Feb 18 2024 17:25:00 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22572, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 17:26:32 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22573, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 600, 600, 0, 'Sun Feb 18 2024 17:26:53 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22574, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 17:27:15 GMT+0300 (East Africa Time)', 14, 'BRANCH-A'),
(22575, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 17:28:52 GMT+0300 (East Africa Time)', 15, 'BRANCH-A'),
(22576, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 1000, 1000, 0, 'Sun Feb 18 2024 17:33:44 GMT+0300 (East Africa Time)', 16, 'BRANCH-A'),
(22577, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-18', 700, 700, 0, 'Sun Feb 18 2024 17:35:27 GMT+0300 (East Africa Time)', 17, 'BRANCH-A'),
(22578, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-19', 1200, 1200, 0, 'Mon Feb 19 2024 22:28:34 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22579, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-19', 700, 700, 0, 'Mon Feb 19 2024 22:29:34 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22580, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-19', 700, 700, 0, 'Mon Feb 19 2024 22:33:59 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22581, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-19', 600, 600, 0, 'Mon Feb 19 2024 22:34:21 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22582, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-19', 1300, 1300, 0, 'Mon Feb 19 2024 22:35:58 GMT+0300 (East Africa Time)', 18, 'BRANCH-A'),
(22583, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-21', 5000, 5000, 0, 'Wed Feb 21 2024 21:02:47 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22584, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-21', 4300, 4300, 0, 'Wed Feb 21 2024 21:04:37 GMT+0300 (East Africa Time)', 19, 'BRANCH-A'),
(22585, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-21', 850, 850, 0, 'Wed Feb 21 2024 21:17:58 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22586, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-24', 1000, 1000, 0, 'Sat Feb 24 2024 16:26:14 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22587, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-24', 1000, 1000, 0, 'Sat Feb 24 2024 16:36:22 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22588, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-24', 1000, 1000, 0, 'Sat Feb 24 2024 16:42:58 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22589, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-24', 700, 700, 0, 'Sat Feb 24 2024 16:43:16 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22590, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-24', 1000, 1000, 0, 'Sat Feb 24 2024 16:47:30 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22591, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-24', 700, 700, 0, 'Sat Feb 24 2024 17:44:53 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22592, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-02-24', 700, 700, 0, 'Sat Feb 24 2024 17:45:06 GMT+0300 (East Africa Time)', 20, 'BRANCH-A'),
(22593, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-02-25', 1400, 1400, 0, 'Sun Feb 25 2024 17:41:05 GMT+0300 (East Africa Time)', NULL, 'BRANCH-B'),
(22594, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-07', 600, 600, 0, 'Thu Mar 07 2024 22:35:29 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22595, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-07', 600, 600, 0, 'Thu Mar 07 2024 23:35:54 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22596, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-07', 7000, 7000, 0, 'Fri Mar 08 2024 00:15:35 GMT+0300 (East Africa Time)', 21, 'BRANCH-C'),
(22597, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-07', 12000, 12000, 0, 'Fri Mar 08 2024 00:16:46 GMT+0300 (East Africa Time)', 22, 'BRANCH-C'),
(22598, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-09', 11100, 11100, 0, 'Sat Mar 09 2024 15:47:31 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22599, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-09', 17800, 17800, 0, 'Sat Mar 09 2024 15:52:54 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22600, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-09', 17800, 17800, 0, 'Sat Mar 09 2024 15:58:40 GMT+0300 (East Africa Time)', 23, 'BRANCH-A'),
(22601, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 3300, 3300, 0, 'Sun Mar 10 2024 19:40:34 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22602, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 246000, 246000, 0, 'Sun Mar 10 2024 19:58:34 GMT+0300 (East Africa Time)', 24, 'BRANCH-C'),
(22603, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 98000, 98000, 0, 'Sun Mar 10 2024 20:00:20 GMT+0300 (East Africa Time)', 25, 'BRANCH-A'),
(22604, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 246000, 246000, 0, 'Sun Mar 10 2024 20:01:06 GMT+0300 (East Africa Time)', NULL, 'BRANCH-C'),
(22605, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 700, 700, 0, 'Sun Mar 10 2024 20:18:31 GMT+0300 (East Africa Time)', 26, 'BRANCH-C'),
(22606, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 1400, 1400, 0, 'Sun Mar 10 2024 20:26:47 GMT+0300 (East Africa Time)', 27, 'BRANCH-C'),
(22607, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 700, 700, 0, 'Sun Mar 10 2024 20:28:07 GMT+0300 (East Africa Time)', 28, 'BRANCH-C'),
(22608, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 4200, 4200, 0, 'Sun Mar 10 2024 20:42:13 GMT+0300 (East Africa Time)', 29, 'BRANCH-C'),
(22609, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-10', 17800, 17800, 0, 'Sun Mar 10 2024 20:43:29 GMT+0300 (East Africa Time)', 30, 'BRANCH-C'),
(22610, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-13', 750, 750, 0, 'Wed Mar 13 2024 22:05:54 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22611, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-19', 150, 150, 0, 'Tue Mar 19 2024 20:09:30 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22612, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-21', 700, 700, 0, 'Thu Mar 21 2024 20:07:50 GMT+0300 (East Africa Time)', 31, 'BRANCH-A'),
(22613, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-23', 4500, 1500, 3000, 'Sun Mar 24 2024 00:10:18 GMT+0300 (East Africa Time)', 32, 'BRANCH-A'),
(22614, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-23', 700, 0, 700, 'Sun Mar 24 2024 02:09:32 GMT+0300 (East Africa Time)', 33, 'BRANCH-C'),
(22615, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-24', 22000, 0, 22000, 'Sun Mar 24 2024 13:01:15 GMT+0300 (East Africa Time)', 34, 'BRANCH-C'),
(22616, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-25', 150, 0, 150, 'Mon Mar 25 2024 16:42:32 GMT+0300 (East Africa Time)', 35, 'BRANCH-A'),
(22617, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-25', 700, 700, 0, 'Mon Mar 25 2024 16:45:04 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22618, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-27', 10000, 0, 10000, 'Thu Mar 28 2024 00:23:45 GMT+0300 (East Africa Time)', 36, 'BRANCH-A'),
(22619, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-29', 700, 700, 0, 'Fri Mar 29 2024 18:16:45 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22620, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-29', 10000, 10000, 0, 'Fri Mar 29 2024 22:37:50 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22621, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-29', 2200, 2200, 0, 'Fri Mar 29 2024 23:36:16 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22622, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-29', 700, 700, 0, 'Fri Mar 29 2024 23:49:41 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22623, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-29', 10000, 0, 10000, 'Fri Mar 29 2024 23:56:05 GMT+0300 (East Africa Time)', 37, 'BRANCH-A'),
(22624, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-30', 12400, 12400, 0, 'Sat Mar 30 2024 18:34:20 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22625, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-30', 700, 0, 700, 'Sat Mar 30 2024 19:42:45 GMT+0300 (East Africa Time)', 38, 'BRANCH-A'),
(22626, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-03-31', 20300, 20300, 0, 'Sun Mar 31 2024 20:54:14 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22627, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-31', 2200, 2200, 0, 'Sun Mar 31 2024 21:19:56 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22628, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-31', 24500, 0, 24500, 'Sun Mar 31 2024 21:20:26 GMT+0300 (East Africa Time)', 39, 'BRANCH-A'),
(22629, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-31', 60000, 60000, 0, 'Sun Mar 31 2024 21:42:58 GMT+0300 (East Africa Time)', NULL, 'BRANCH-A'),
(22630, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-31', 1400, 0, 1400, 'Sun Mar 31 2024 21:45:47 GMT+0300 (East Africa Time)', 40, 'BRANCH-A'),
(22631, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-03-31', 22000, 22000, 0, 'Sun Mar 31 2024 21:57:09 GMT+0300 (East Africa Time)', 41, 'BRANCH-A'),
(22632, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-04-01', 23000, 0, 23000, 'Mon Apr 01 2024 19:30:13 GMT+0300 (East Africa Time)', 42, 'BRANCH-A'),
(22633, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-04-01', 700, 0, 700, 'Mon Apr 01 2024 19:33:56 GMT+0300 (East Africa Time)', 43, 'BRANCH-A'),
(22634, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-04-01', 1500, 0, 1500, 'Mon Apr 01 2024 19:36:40 GMT+0300 (East Africa Time)', 44, 'BRANCH-A'),
(22635, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2024-04-01', 76000, 0, 76000, 'Mon Apr 01 2024 19:37:07 GMT+0300 (East Africa Time)', 45, 'BRANCH-A'),
(22636, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-04-01', 22000, 0, 22000, 'Mon Apr 01 2024 19:58:58 GMT+0300 (East Africa Time)', 46, 'BRANCH-A'),
(22637, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-04-01', 1600, 0, 1600, 'Mon Apr 01 2024 20:03:21 GMT+0300 (East Africa Time)', 47, 'BRANCH-A'),
(22638, '999999999', '40999428R', 'ROGAROGA', 'ROGAROGA', '2024-04-01', 700, 0, 700, 'Mon Apr 01 2024 20:10:32 GMT+0300 (East Africa Time)', 48, 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `received_payment`
--

DROP TABLE IF EXISTS `received_payment`;
CREATE TABLE IF NOT EXISTS `received_payment` (
  `date` date NOT NULL,
  `amount` decimal(20,0) NOT NULL,
  `reason` varchar(100) NOT NULL,
  `cashier` varchar(100) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `comment` varchar(100) NOT NULL,
  `id` int(11) NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `received_payment`
--

INSERT INTO `received_payment` (`date`, `amount`, `reason`, `cashier`, `reference`, `comment`, `id`) VALUES
('2024-04-01', '22000', 'Due Invoice Payment', 'administrator-A', '46', 'Invoice settlement', 1),
('2024-04-01', '1600', 'Due Invoice Payment', 'administrator-A', '47', 'Invoice settlement', 2),
('2024-04-01', '700', 'Due Invoice Payment', 'administrator-A', '48', 'Invoice settlement', 3);

-- --------------------------------------------------------

--
-- Table structure for table `salestransaction`
--

DROP TABLE IF EXISTS `salestransaction`;
CREATE TABLE IF NOT EXISTS `salestransaction` (
  `id` int(11) NOT NULL,
  `selling_total` decimal(10,0) NOT NULL,
  `buying_total` decimal(10,0) NOT NULL,
  `vat_total` decimal(10,0) NOT NULL,
  `sale_id` int(10) NOT NULL AUTO_INCREMENT,
  `sale_date` date NOT NULL,
  `cashier` varchar(10) NOT NULL,
  `c_name` varchar(10) NOT NULL,
  `c_tin` varchar(11) NOT NULL,
  `c_vrn` varchar(11) NOT NULL,
  `c_address` varchar(50) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `lpo` varchar(10) NOT NULL,
  PRIMARY KEY (`sale_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `salesummary`
--

DROP TABLE IF EXISTS `salesummary`;
CREATE TABLE IF NOT EXISTS `salesummary` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `productname` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `buying_amount` decimal(20,0) NOT NULL,
  `tax` varchar(3) NOT NULL,
  `vat_amount` decimal(10,0) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `sale_id` varchar(10) NOT NULL,
  `sale_time` time(6) NOT NULL,
  `sale_date` date NOT NULL,
  `cashier` varchar(100) NOT NULL,
  `c_name` varchar(100) NOT NULL,
  `c_tin` varchar(100) NOT NULL,
  `c_vrn` varchar(100) NOT NULL,
  `c_address` varchar(100) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `category` varchar(100) NOT NULL,
  `color` varchar(100) NOT NULL,
  `size` varchar(100) NOT NULL,
  `lpo` varchar(100) NOT NULL,
  `paytype` varchar(100) NOT NULL,
  `stamp` varchar(200) NOT NULL,
  `invoice` varchar(20) DEFAULT NULL,
  `location` varchar(100) NOT NULL,
  `collected_by` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=588 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `salesummary`
--

INSERT INTO `salesummary` (`id`, `barcode`, `productname`, `description`, `quantity`, `selling_price`, `buying_price`, `buying_amount`, `tax`, `vat_amount`, `amount`, `sale_id`, `sale_time`, `sale_date`, `cashier`, `c_name`, `c_tin`, `c_vrn`, `c_address`, `discount`, `net_amount`, `category`, `color`, `size`, `lpo`, `paytype`, `stamp`, `invoice`, `location`, `collected_by`) VALUES
(587, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '650', '1', '107', '700', '22638', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 20:10:32 GMT+0300 (East Africa Time)', '48', 'BRANCH-A', 'Customer'),
(586, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', '1', '100', '850', '850', '1', '15', '100', '22637', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '85', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 20:03:21 GMT+0300 (East Africa Time)', '47', 'BRANCH-A', 'Customer'),
(585, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '1', '1500', '1000', '1000', '1', '229', '1500', '22637', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '1271', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 20:03:21 GMT+0300 (East Africa Time)', '47', 'BRANCH-A', 'Customer'),
(584, '23256321', 'JK WALL PUTTY', 'JK WALL PUTTY', '1', '22000', '19500', '19500', '1', '3356', '22000', '22636', '00:00:00.000000', '2024-04-01', 'administrator-A', 'ROGAROGA', '999999999', '40999428R', 'MOROCCO', '0', '18644', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:58:58 GMT+0300 (East Africa Time)', '46', 'BRANCH-A', 'Customer'),
(583, '85296321', 'JK WHITE CEMENT', 'JK WHITE CEMENT', '2', '38000', '22000', '44000', '1', '11593', '76000', '22635', '00:00:00.000000', '2024-04-01', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '64407', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:37:07 GMT+0300 (East Africa Time)', '45', 'BRANCH-A', 'Customer'),
(582, '8787', 'TISSUE PAPER', 'TISSUE PAPER', '1', '1500', '1000', '1000', '1', '229', '1500', '22634', '00:00:00.000000', '2024-04-01', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '1271', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:36:40 GMT+0300 (East Africa Time)', '44', 'BRANCH-A', 'Customer'),
(581, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', '1', '700', '650', '650', '1', '107', '700', '22633', '00:00:00.000000', '2024-04-01', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '593', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:33:56 GMT+0300 (East Africa Time)', '43', 'BRANCH-A', 'Customer'),
(580, '84526212', 'SOFTCARE BAG 64PCS 9.1-15KG', 'SOFTCARE BAG 64PCS 9.1-15KG', '1', '23000', '20000', '20000', '3', '0', '23000', '22632', '00:00:00.000000', '2024-04-01', 'administrator-A', 'CASH CUSTOMER', '1', 'NIL', 'ENGO SENGIU', '0', '23000', 'HOUSEHOLD', 'n/a', 'n/a', 'n/a', 'n/a', 'Mon Apr 01 2024 19:30:13 GMT+0300 (East Africa Time)', '42', 'BRANCH-A', 'Customer');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `stock_limit` int(5) NOT NULL,
  `printer_type` varchar(50) NOT NULL,
  `till_no` int(100) NOT NULL,
  `allert_value` int(5) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `stock_limit`, `printer_type`, `till_no`, `allert_value`) VALUES
(2, 5, 'Hp laserjet Mfp11300', 1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `stock_transfer`
--

DROP TABLE IF EXISTS `stock_transfer`;
CREATE TABLE IF NOT EXISTS `stock_transfer` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(100) NOT NULL,
  `productname` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `quantity` int(10) NOT NULL,
  `selling_price` int(10) NOT NULL,
  `buying_price` int(10) NOT NULL,
  `amount` int(10) NOT NULL,
  `transfer_id` int(10) NOT NULL,
  `transfer_date` date NOT NULL,
  `stamp` varchar(200) NOT NULL,
  `from_branch` varchar(100) NOT NULL,
  `to_branch` varchar(100) NOT NULL,
  `comment` varchar(100) NOT NULL,
  `branch_id` varchar(100) NOT NULL,
  `cashier` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=81 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stock_transfer`
--

INSERT INTO `stock_transfer` (`id`, `barcode`, `productname`, `description`, `quantity`, `selling_price`, `buying_price`, `amount`, `transfer_id`, `transfer_date`, `stamp`, `from_branch`, `to_branch`, `comment`, `branch_id`, `cashier`) VALUES
(1, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 1, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(2, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 1, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(3, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 1, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(4, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 1, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(5, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 2, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(6, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 3, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(7, '76866', 'SUPA COMANDO', 'SUPA COMANDO', 1, 600, 450, 600, 4, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(8, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 5, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(9, '76866', 'SUPA COMANDO', 'SUPA COMANDO', 1, 600, 450, 600, 5, '2024-02-22', '00:00:00.000000', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(10, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 6, '2024-02-22', 'Thu Feb 22 2024 22:02:18 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(11, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 7, '2024-02-22', 'Thu Feb 22 2024 22:13:24 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(12, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 8, '2024-02-22', 'Thu Feb 22 2024 22:48:02 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(13, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 9, '2024-02-22', 'Thu Feb 22 2024 23:01:30 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(14, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 10, '2024-02-22', 'Thu Feb 22 2024 23:05:27 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(15, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 11, '2024-02-22', 'Thu Feb 22 2024 23:07:17 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(16, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 12, '2024-02-24', 'Sat Feb 24 2024 14:30:08 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(17, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 13, '2024-02-24', 'Sat Feb 24 2024 14:41:22 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(18, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 2, 1000, 900, 2000, 14, '2024-02-24', 'Sat Feb 24 2024 14:42:39 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(19, '76866', 'SUPA COMANDO', 'SUPA COMANDO', 3, 600, 450, 1800, 14, '2024-02-24', 'Sat Feb 24 2024 14:42:39 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(20, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', 5, 11000, 9000, 55000, 14, '2024-02-24', 'Sat Feb 24 2024 14:42:39 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(21, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 15, '2024-02-24', 'Sat Feb 24 2024 15:05:30 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(22, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 16, '2024-02-24', 'Sat Feb 24 2024 15:20:47 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(23, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', 1, 11000, 9000, 11000, 17, '2024-02-24', 'Sat Feb 24 2024 15:22:41 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(24, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 18, '2024-02-24', 'Sat Feb 24 2024 15:27:49 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(25, '34656767', 'LATO MILK 400G', 'LATO MILK 400G', 3, 11000, 9000, 33000, 18, '2024-02-24', 'Sat Feb 24 2024 15:27:49 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(26, '84526212', 'SOFTCARE BAG 64PCS 9.1-15KG', 'SOFTCARE BAG 64PCS 9.1-15KG', 3, 23000, 20000, 69000, 18, '2024-02-24', 'Sat Feb 24 2024 15:27:49 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(27, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 19, '2024-02-24', 'Sat Feb 24 2024 15:54:38 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(28, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 20, '2024-02-24', 'Sat Feb 24 2024 15:55:51 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(29, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 21, '2024-02-24', 'Sat Feb 24 2024 16:02:03 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(30, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 22, '2024-02-24', 'Sat Feb 24 2024 16:07:47 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(31, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 23, '2024-02-24', 'Sat Feb 24 2024 16:08:49 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(32, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 24, '2024-02-24', 'Sat Feb 24 2024 16:26:59 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(33, '76866', 'SUPA COMANDO', 'SUPA COMANDO', 2, 600, 450, 1200, 24, '2024-02-24', 'Sat Feb 24 2024 16:26:59 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(34, '898656', 'POTATO CRISPS 100GRAMS', 'POTATO CRISPS 100GRAMS', 1, 2000, 1800, 2000, 24, '2024-02-24', 'Sat Feb 24 2024 16:26:59 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(35, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 25, '2024-02-24', 'Sat Feb 24 2024 16:29:21 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(36, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 26, '2024-02-24', 'Sat Feb 24 2024 16:31:25 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(37, '888766', 'MANGO PICKLE', 'MANGO PICKLE', 1, 2300, 2000, 2300, 26, '2024-02-24', 'Sat Feb 24 2024 16:31:25 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(38, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 27, '2024-02-24', 'Sat Feb 24 2024 16:35:34 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(39, '76866', 'SUPA COMANDO', 'SUPA COMANDO', 1, 600, 450, 600, 28, '2024-02-24', 'Sat Feb 24 2024 16:39:21 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(40, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 28, '2024-02-24', 'Sat Feb 24 2024 16:39:21 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(41, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 29, '2024-02-24', 'Sat Feb 24 2024 16:43:44 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(42, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 30, '2024-02-24', 'Sat Feb 24 2024 16:48:42 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(43, '52632', 'korosho 100grams', 'korosho 100grams', 1, 10000, 1800, 10000, 30, '2024-02-24', 'Sat Feb 24 2024 16:48:42 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-A', '', 'A', 'Yona Mollel'),
(44, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 31, '2024-02-24', 'Sat Feb 24 2024 17:20:58 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(45, '52632', 'korosho 100grams', 'korosho 100grams', 1, 10000, 1800, 10000, 32, '2024-02-25', 'Sun Feb 25 2024 09:21:19 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(46, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 32, '2024-02-25', 'Sun Feb 25 2024 09:21:19 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(47, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 32, '2024-02-25', 'Sun Feb 25 2024 09:21:19 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(48, '52632', 'korosho 100grams', 'korosho 100grams', 1, 10000, 1800, 10000, 32, '2024-02-25', 'Sun Feb 25 2024 09:21:19 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-D', '', 'D', 'Yona Mollel'),
(49, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 33, '2024-02-25', 'Sun Feb 25 2024 09:48:35 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(50, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 5, 700, 650, 3500, 34, '2024-02-25', 'Sun Feb 25 2024 10:11:49 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(51, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 1, 700, 650, 700, 35, '2024-02-25', 'Sun Feb 25 2024 10:14:37 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(52, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 10, 700, 650, 7000, 36, '2024-02-25', 'Sun Feb 25 2024 10:15:13 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(53, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 20, 700, 650, 14000, 37, '2024-02-25', 'Sun Feb 25 2024 10:18:23 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(54, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 3, 700, 650, 2100, 38, '2024-02-25', 'Sun Feb 25 2024 10:24:45 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(55, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 8, 1000, 900, 8000, 39, '2024-02-25', 'Sun Feb 25 2024 10:27:32 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(56, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 8, 700, 650, 5600, 40, '2024-02-25', 'Sun Feb 25 2024 10:28:44 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(57, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 8, 700, 650, 5600, 41, '2024-02-25', 'Sun Feb 25 2024 10:29:37 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(58, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 42, '2024-02-25', 'Sun Feb 25 2024 10:48:44 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(59, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 43, '2024-02-25', 'Sun Feb 25 2024 10:51:11 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(60, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 44, '2024-02-25', 'Sun Feb 25 2024 11:04:18 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(61, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 45, '2024-02-25', 'Sun Feb 25 2024 11:42:36 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(62, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 1, 1000, 900, 1000, 46, '2024-02-25', 'Sun Feb 25 2024 11:44:21 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(63, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 2, 700, 650, 1400, 47, '2024-02-25', 'Sun Feb 25 2024 11:45:25 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(64, '66111', 'Pepsi Take away 20% free', 'Pepsi Take away 20% free', 2, 1000, 900, 2000, 48, '2024-02-25', 'Sun Feb 25 2024 11:45:57 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(65, '76866', 'SUPA COMANDO', 'SUPA COMANDO', 1, 600, 450, 600, 49, '2024-02-25', 'Sun Feb 25 2024 12:00:28 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(66, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', 1, 100, 850, 100, 50, '2024-02-25', 'Sun Feb 25 2024 12:01:33 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(67, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', 6, 100, 850, 600, 51, '2024-02-25', 'Sun Feb 25 2024 12:02:09 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(68, '52632', 'korosho 100grams', 'korosho 100grams', 1, 10000, 1800, 10000, 52, '2024-02-25', 'Sun Feb 25 2024 12:03:36 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(69, '98779', 'MIRINDA PINNEAPLE', 'MIRINDA PINNEAPLE', 4, 600, 550, 2400, 52, '2024-02-25', 'Sun Feb 25 2024 12:03:36 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-B', '', 'B', 'administrator-A'),
(70, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', 7, 100, 850, 700, 53, '2024-02-25', 'Sun Feb 25 2024 12:22:00 GMT+0300 (East Africa Time)', 'BRANCH-B', 'BRANCH-A', '', 'A', 'admin-B'),
(71, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 20, 700, 650, 14000, 54, '2024-03-07', 'Fri Mar 08 2024 00:10:14 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-C', '', 'C', 'administrator-A'),
(72, '8787', 'TISSUE PAPER', 'TISSUE PAPER', 6, 1500, 1000, 9000, 54, '2024-03-07', 'Fri Mar 08 2024 00:10:14 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-C', '', 'C', 'administrator-A'),
(73, '1212', 'FANTA ORANGE WITHOUT BOTTLE', 'FANTA ORANGE WITHOUT BOTTLE', 3, 700, 650, 2100, 55, '2024-03-09', 'Sat Mar 09 2024 13:42:47 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-C', '', 'C', 'administrator-A'),
(74, '74125398', 'U-FRESH 100ML', 'U-FRESH 100ML', 5, 100, 850, 500, 55, '2024-03-09', 'Sat Mar 09 2024 13:42:47 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-C', '', 'C', 'administrator-A'),
(75, '8787', 'TISSUE PAPER', 'TISSUE PAPER', 9, 1500, 1000, 13500, 56, '2024-03-09', 'Sat Mar 09 2024 13:50:00 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-C', '', 'C', 'administrator-A'),
(76, '23256321', 'JK WALL PUTTY', 'JK WALL PUTTY', 19, 22000, 19500, 418000, 57, '2024-03-10', 'Sun Mar 10 2024 19:56:30 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-C', '', 'C', 'administrator-A'),
(77, '85296321', 'JK WHITE CEMENT', 'JK WHITE CEMENT', 10, 38000, 22000, 380000, 57, '2024-03-10', 'Sun Mar 10 2024 19:56:30 GMT+0300 (East Africa Time)', 'BRANCH-A', 'BRANCH-C', '', 'C', 'administrator-A'),
(78, '23256321', 'JK WALL PUTTY', 'JK WALL PUTTY', 3, 22000, 19500, 66000, 58, '2024-03-23', 'Sat Mar 23 2024 17:34:44 GMT+0300 (East Africa Time)', 'BRANCH-C', 'BRANCH-A', '', 'A', 'Goodluck Nakos'),
(79, '85296321', 'JK WHITE CEMENT', 'JK WHITE CEMENT', 3, 38000, 22000, 114000, 58, '2024-03-23', 'Sat Mar 23 2024 17:34:44 GMT+0300 (East Africa Time)', 'BRANCH-C', 'BRANCH-A', '', 'A', 'Goodluck Nakos'),
(80, '8787', 'TISSUE PAPER', 'TISSUE PAPER', 2, 1500, 1000, 3000, 58, '2024-03-23', 'Sat Mar 23 2024 17:34:44 GMT+0300 (East Africa Time)', 'BRANCH-C', 'BRANCH-A', '', 'A', 'Goodluck Nakos');

-- --------------------------------------------------------

--
-- Table structure for table `stock_transfer_summary`
--

DROP TABLE IF EXISTS `stock_transfer_summary`;
CREATE TABLE IF NOT EXISTS `stock_transfer_summary` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `from_branch` varchar(100) NOT NULL,
  `to_branch` varchar(100) NOT NULL,
  `branch_id` varchar(100) NOT NULL,
  `transfer_date` varchar(10) NOT NULL,
  `stamp` varchar(200) NOT NULL,
  `amount` int(11) NOT NULL,
  `cashier` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=59 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stock_transfer_summary`
--

INSERT INTO `stock_transfer_summary` (`id`, `from_branch`, `to_branch`, `branch_id`, `transfer_date`, `stamp`, `amount`, `cashier`) VALUES
(1, '0', '0', 'D', '2024', '00:00:00.000000', 1000, '0'),
(2, '0', '0', 'A', '2024', '00:00:00.000000', 1000, '0'),
(3, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-22', '00:00:00.000000', 1000, 'Yona Mollel'),
(4, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-22', '00:00:00.000000', 600, 'Yona Mollel'),
(5, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-22', '00:00:00.000000', 1600, 'Yona Mollel'),
(6, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-22', 'Thu Feb 22 2024 22:02:18 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(7, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-22', 'Thu Feb 22 2024 22:13:24 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(8, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-22', 'Thu Feb 22 2024 22:48:02 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(9, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-22', 'Thu Feb 22 2024 23:01:30 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(10, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-22', 'Thu Feb 22 2024 23:05:27 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(11, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-22', 'Thu Feb 22 2024 23:07:17 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(12, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-24', 'Sat Feb 24 2024 14:30:08 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(13, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 14:41:22 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(14, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 14:42:39 GMT+0300 (East Africa Time)', 58800, 'Yona Mollel'),
(15, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 15:05:30 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(16, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 15:20:47 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(17, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 15:22:41 GMT+0300 (East Africa Time)', 11000, 'Yona Mollel'),
(18, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-24', 'Sat Feb 24 2024 15:27:49 GMT+0300 (East Africa Time)', 102700, 'Yona Mollel'),
(19, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-24', 'Sat Feb 24 2024 15:54:38 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(20, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 15:55:51 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(21, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-24', 'Sat Feb 24 2024 16:02:03 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(22, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 16:07:47 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(23, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 16:08:49 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(24, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 16:26:59 GMT+0300 (East Africa Time)', 4200, 'Yona Mollel'),
(25, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 16:29:21 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(26, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 16:31:25 GMT+0300 (East Africa Time)', 3300, 'Yona Mollel'),
(27, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-24', 'Sat Feb 24 2024 16:35:34 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(28, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 16:39:21 GMT+0300 (East Africa Time)', 1300, 'Yona Mollel'),
(29, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-24', 'Sat Feb 24 2024 16:43:44 GMT+0300 (East Africa Time)', 700, 'Yona Mollel'),
(30, 'BRANCH-A', 'BRANCH-A', 'A', '2024-02-24', 'Sat Feb 24 2024 16:48:42 GMT+0300 (East Africa Time)', 11000, 'Yona Mollel'),
(31, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-24', 'Sat Feb 24 2024 17:20:58 GMT+0300 (East Africa Time)', 1000, 'Yona Mollel'),
(32, 'BRANCH-A', 'BRANCH-D', 'D', '2024-02-25', 'Sun Feb 25 2024 09:21:19 GMT+0300 (East Africa Time)', 22000, 'Yona Mollel'),
(33, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 09:48:35 GMT+0300 (East Africa Time)', 700, 'administrator-A'),
(34, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:11:49 GMT+0300 (East Africa Time)', 3500, 'administrator-A'),
(35, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:14:37 GMT+0300 (East Africa Time)', 700, 'administrator-A'),
(36, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:15:13 GMT+0300 (East Africa Time)', 7000, 'administrator-A'),
(37, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:18:23 GMT+0300 (East Africa Time)', 14000, 'administrator-A'),
(38, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:24:45 GMT+0300 (East Africa Time)', 2100, 'administrator-A'),
(39, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:27:32 GMT+0300 (East Africa Time)', 8000, 'administrator-A'),
(40, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:28:44 GMT+0300 (East Africa Time)', 5600, 'administrator-A'),
(41, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:29:37 GMT+0300 (East Africa Time)', 5600, 'administrator-A'),
(42, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:48:44 GMT+0300 (East Africa Time)', 1000, 'administrator-A'),
(43, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 10:51:11 GMT+0300 (East Africa Time)', 1000, 'administrator-A'),
(44, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 11:04:18 GMT+0300 (East Africa Time)', 1000, 'administrator-A'),
(45, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 11:42:36 GMT+0300 (East Africa Time)', 1000, 'administrator-A'),
(46, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 11:44:21 GMT+0300 (East Africa Time)', 1000, 'administrator-A'),
(47, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 11:45:25 GMT+0300 (East Africa Time)', 1400, 'administrator-A'),
(48, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 11:45:57 GMT+0300 (East Africa Time)', 2000, 'administrator-A'),
(49, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 12:00:28 GMT+0300 (East Africa Time)', 600, 'administrator-A'),
(50, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 12:01:33 GMT+0300 (East Africa Time)', 100, 'administrator-A'),
(51, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 12:02:09 GMT+0300 (East Africa Time)', 600, 'administrator-A'),
(52, 'BRANCH-A', 'BRANCH-B', 'B', '2024-02-25', 'Sun Feb 25 2024 12:03:36 GMT+0300 (East Africa Time)', 12400, 'administrator-A'),
(53, 'BRANCH-B', 'BRANCH-A', 'A', '2024-02-25', 'Sun Feb 25 2024 12:22:00 GMT+0300 (East Africa Time)', 700, 'admin-B'),
(54, 'BRANCH-A', 'BRANCH-C', 'C', '2024-03-07', 'Fri Mar 08 2024 00:10:14 GMT+0300 (East Africa Time)', 23000, 'administrator-A'),
(55, 'BRANCH-A', 'BRANCH-C', 'C', '2024-03-09', 'Sat Mar 09 2024 13:42:47 GMT+0300 (East Africa Time)', 2600, 'administrator-A'),
(56, 'BRANCH-A', 'BRANCH-C', 'C', '2024-03-09', 'Sat Mar 09 2024 13:50:00 GMT+0300 (East Africa Time)', 13500, 'administrator-A'),
(57, 'BRANCH-A', 'BRANCH-C', 'C', '2024-03-10', 'Sun Mar 10 2024 19:56:30 GMT+0300 (East Africa Time)', 798000, 'administrator-A'),
(58, 'BRANCH-C', 'BRANCH-A', 'A', '2024-03-23', 'Sat Mar 23 2024 17:34:44 GMT+0300 (East Africa Time)', 183000, 'Goodluck Nakos');

-- --------------------------------------------------------

--
-- Table structure for table `supplier`
--

DROP TABLE IF EXISTS `supplier`;
CREATE TABLE IF NOT EXISTS `supplier` (
  `id` int(4) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `tin` varchar(11) NOT NULL,
  `vrn` varchar(9) NOT NULL,
  `address` varchar(100) NOT NULL,
  `telephone` varchar(50) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1=Active, 0=InActive',
  PRIMARY KEY (`tin`),
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `supplier`
--

INSERT INTO `supplier` (`id`, `name`, `tin`, `vrn`, `address`, `telephone`, `status`) VALUES
(1, 'MZEE WA MITUNGI', '56252536', '40999428R', 'MOROCCO', '0253253635', 1),
(5, 'TANZANIA PICKS', '123456789', '400203251', 'P.O BOX 253 MURIET, ARUSHA', '255 756 145236', 1),
(2, 'SONOMA LTD', '123123123', 'NIL', 'MOROCCO', '253253635', 1),
(3, 'KILLANGARINI LTD', '6521422', 'NIL', 'ARUSHA', '25361222', 1),
(4, 'SHOLO MWAMBA', '3333333', '8525862R', 'moriondo', '245232523', 1),
(6, 'DUBE LUCKY', '1', 'NIL', 'ENGO SENGIU', '0725363253', 1),
(7, 'JIN BEIUNG', '147258369', '400232562', 'CRESIDA 10 PLOT ', '0723526325', 1),
(8, 'PHILL COLLINS', '100100100', 'NotRegist', 'KILIMANJARO', '+255 755 522 363', 1);

-- --------------------------------------------------------

--
-- Table structure for table `supplieraccount`
--

DROP TABLE IF EXISTS `supplieraccount`;
CREATE TABLE IF NOT EXISTS `supplieraccount` (
  `p_id` int(20) NOT NULL AUTO_INCREMENT,
  `s_tin` varchar(12) NOT NULL,
  `s_vrn` varchar(12) NOT NULL,
  `s_name` varchar(100) NOT NULL,
  `s_address` varchar(100) NOT NULL,
  `p_date` date NOT NULL,
  `p_total` int(20) NOT NULL,
  `amountpaid` int(20) NOT NULL,
  `due` int(20) NOT NULL,
  `invoice` varchar(50) NOT NULL,
  `paytype` varchar(50) NOT NULL,
  `cashier` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`p_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22469 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `supplieraccount`
--

INSERT INTO `supplieraccount` (`p_id`, `s_tin`, `s_vrn`, `s_name`, `s_address`, `p_date`, `p_total`, `amountpaid`, `due`, `invoice`, `paytype`, `cashier`, `location`) VALUES
(22422, '3333333', '8525862R', 'SHOLO MWAMBA', 'moriondo', '2024-01-13', 0, 0, 0, '', '', '', ''),
(22423, 'test', 'test', 'test', 'test', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22424, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22425, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22426, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22427, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22428, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22429, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22430, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-01-21', 0, 0, 0, '', '', '', ''),
(22431, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-07', 0, 0, 0, '', '', '', ''),
(22432, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-07', 0, 0, 0, '', '', '', ''),
(22433, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-07', 0, 0, 0, '', '', '', ''),
(22434, '56252536', '40999428R', 'MZEE WA MITUNGI', 'MOROCCO', '2024-02-14', 0, 0, 0, '', '', '', ''),
(22435, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 0, 0, 0, '', '', '', ''),
(22436, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 0, 0, 0, '', '', '', ''),
(22437, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 1300, 0, 0, '', '', '', ''),
(22438, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 12300, 0, 0, 'yu852', 'paid', '', ''),
(22439, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 2200, 0, 0, 're123', 'paid', '', ''),
(22440, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 9900, 0, 0, '345', 'paid', '', ''),
(22441, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 2450, 450, 0, '980', 'paid', '', ''),
(22442, '56252536', '40999428R', 'MZEE WA MITUNGI', 'MOROCCO', '2024-02-14', 18400, 12000, 0, '0987', 'notpaid', '', ''),
(22443, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-14', 9900, 8000, 1900, 'yihua123', 'paid', '', ''),
(22444, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-15', 85, 85, 0, '3310', 'paid', '', ''),
(22445, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-15', 9085, 0, 9085, 'ci234', 'notpaid', 'Yona Mollel', ''),
(22446, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-15', 900, 0, 900, '6778', 'notpaid', 'Yona Mollel', ''),
(22447, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-15', 20900, 20900, 0, '8', 'paid', 'Yona Mollel', ''),
(22448, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-19', 650, 0, 650, '536', 'notpaid', 'Yona Mollel', ''),
(22449, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-19', 1100, 0, 1100, '52368', 'notpaid', 'Yona Mollel', 'DAR'),
(22450, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-19', 900, 900, 0, 'jjkk526', 'paid', 'Yona Mollel', 'DAR'),
(22451, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-19', 37750, 0, 37750, '85463', 'notpaid', 'Yona Mollel', 'BRANCH-A'),
(22452, '56252536', '40999428R', 'MZEE WA MITUNGI', 'MOROCCO', '2024-02-19', 0, 0, 0, 'hhhh', 'paid', 'trista', 'BRANCH-B'),
(22453, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-02-21', 9650, 0, 9650, '523', 'notpaid', 'Yona Mollel', 'BRANCH-A'),
(22454, '56252536', '40999428R', 'MZEE WA MITUNGI', 'MOROCCO', '2024-02-25', 1300000, 1300000, 0, '6965', 'paid', 'administrator-A', 'BRANCH-A'),
(22455, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-07', 13000, 13000, 0, 'in523', 'paid', 'Goodluck Nakos', 'BRANCH-C'),
(22456, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-09', 108000, 108000, 0, '362', 'paid', 'administrator-A', 'BRANCH-A'),
(22457, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-09', 50000, 50000, 0, '52632', 'paid', 'administrator-A', 'BRANCH-A'),
(22458, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-09', 50000, 50000, 0, '965', 'paid', 'administrator-A', 'BRANCH-A'),
(22459, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-09', 35000, 0, 35000, '7896', 'notpaid', 'administrator-A', 'BRANCH-A'),
(22460, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-10', 65000, 65000, 0, '9634', 'paid', 'Goodluck Nakos', 'BRANCH-C'),
(22461, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-10', 65650, 0, 65650, '15222', 'notpaid', 'Goodluck Nakos', 'BRANCH-C'),
(22462, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-23', 2800, 0, 2800, 'GRN', 'GRN', 'administrator-A', 'BRANCH-A'),
(22463, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-23', 2130, 0, 2130, 'GRN', 'GRN', 'administrator-A', 'BRANCH-A'),
(22464, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-23', 19800, 0, 19800, 'GRN', 'GRN', 'administrator-A', 'BRANCH-A'),
(22465, '56252536', '40999428R', 'MZEE WA MITUNGI', 'MOROCCO', '2024-03-25', 735, 0, 735, 'GRN', 'GRN', 'administrator-A', 'BRANCH-A'),
(22466, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-25', 650, 0, 650, 'GRN', 'GRN', 'administrator-A', 'BRANCH-A'),
(22467, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-29', 85, 150, -65, '5236', 'notpaid', 'administrator-A', 'BRANCH-A'),
(22468, '1', 'NIL', 'DUBE LUCKY', 'ENGO SENGIU', '2024-03-29', 9650, 0, 9650, 'y787', 'paid', 'administrator-A', 'BRANCH-A');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `uid` int(2) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(50) NOT NULL COMMENT 'the real full name',
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL COMMENT 'the login name',
  `password` varchar(128) NOT NULL,
  `role` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1- active, 0 inactive',
  `menu` longtext NOT NULL COMMENT 'allowed menu access',
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`uid`, `fullname`, `email`, `username`, `password`, `role`, `status`, `menu`, `location`) VALUES
(11, 'administrator-A', 'admin@webpos.com', 'admin', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 'admin', 1, '', 'BRANCH-A'),
(16, 'admin-B', 'adminB@gmail.com', 'admin-B', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 'manager', 1, '', 'BRANCH-B'),
(18, 'yona mollel', 'ymollel@gmail.com', 'ymollel', 'f6e0a1e2ac41945a9aa7ff8a8aaa0cebc12a3bcc981a929ad5cf810a090e11ae', 'admin', 1, '', 'BRANCH-A'),
(17, 'Goodluck Nakos', 'gnako@gmail.com', 'goody', '5582172dd5aff881af80aceda11c2a83fc8167ef5532d4c2ebe133c6a7ac9797', 'biller', 1, '', 'BRANCH-C');

-- --------------------------------------------------------

--
-- Table structure for table `users_profile_list`
--

DROP TABLE IF EXISTS `users_profile_list`;
CREATE TABLE IF NOT EXISTS `users_profile_list` (
  `role` varchar(20) NOT NULL,
  `administrator` longtext NOT NULL,
  `owner` longtext NOT NULL,
  `manager` longtext NOT NULL,
  `biller` longtext NOT NULL,
  PRIMARY KEY (`role`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users_profile_list`
--

INSERT INTO `users_profile_list` (`role`, `administrator`, `owner`, `manager`, `biller`) VALUES
('1', '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>', '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>', '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>', '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <!--<a href=\"#\">Purchase entry</a>-->\r\n  <!--<a href=\"#\">Goods return</a>-->\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
