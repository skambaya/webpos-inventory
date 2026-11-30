-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Oct 31, 2023 at 04:08 PM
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
-- Database: `webpos`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `uid` int(2) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(50) NOT NULL COMMENT 'the real full name',
  `email` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL COMMENT 'the login name',
  `password` varchar(128) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1- active, 0 inactive',
  `menu` longtext NOT NULL COMMENT 'allowed menu access',
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`uid`, `fullname`, `email`, `username`, `password`, `status`, `menu`) VALUES
(1, 'Yona Mollel', '', 'yona', '111', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
(11, 'administrator', 'admin@webpos.com', 'admin', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 1, ''),
(12, 'jax kombat', 'jax@gmail.com', 'jax', '556d7dc3a115356350f1f9910b1af1ab0e312d4b3e4fc788d2da63668f36d017', 1, '');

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
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `biller`
--

INSERT INTO `biller` (`uid`, `fullname`, `email`, `username`, `password`, `status`, `menu`) VALUES
(1, 'Yona Mollel', '', 'yona', '111', 1, '<h3>POS Functions</h3>   <a href=\"#\">Point of sale</a>   <a href=\"#\">Invoices</a>     <!--<a href=\"#\">Purchase entry</a>-->   <!--<a href=\"#\">Goods return</a>-->   <!--<a href=\"#\">Manage products</a>-->   <a href=\"#\">Manage customers</a>   <h3>Report functions</h3>   <a href=\"#\">Sales report</a>   <a href=\"#\">Purchases report</a>   <a href=\"#\">Stock report</a>   <h3>Day End Processes</h3>   <a href=\"#\">Banking</a>   <a href=\"#\">Day-End</a>   <h3>System settings</h3>   <a href=\"#\">Printer settings</a>   <!--<a href=\"#\">Security settings</a>   <a href=\"#\">Users definition</a>-->   <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">     &#9776;   </a>'),
(2, 'administrator', '', 'admin', '123', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <!--<a href=\"#\">Purchase entry</a>-->\r\n  <!--<a href=\"#\">Goods return</a>-->\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
(3, 'Catherine V Meela', 'cathy@gmail.com', 'cathy', '23456', 1, ''),
(4, 'Goodluck Nakos', 'gnako@gmail.com', 'gnako', '13567', 1, ''),
(5, 'shamsa ford', 'sham@gmail.com', 'shamsha', '563', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `cashsales`
--

DROP TABLE IF EXISTS `cashsales`;
CREATE TABLE IF NOT EXISTS `cashsales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `tax` varchar(3) NOT NULL,
  `vat_amount` decimal(10,0) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `sale_id` varchar(10) NOT NULL,
  `sale_time` time(6) NOT NULL,
  `sale_date` date NOT NULL,
  `cashier` varchar(10) NOT NULL,
  `c_name` varchar(10) NOT NULL,
  `c_tin` varchar(11) NOT NULL,
  `c_vrn` varchar(11) NOT NULL,
  `c_address` varchar(50) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `category` varchar(10) NOT NULL,
  `color` varchar(10) NOT NULL,
  `size` varchar(10) NOT NULL,
  `lpo` varchar(10) NOT NULL,
  `paytype` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `cashsales`
--

INSERT INTO `cashsales` (`id`, `barcode`, `description`, `quantity`, `selling_price`, `buying_price`, `tax`, `vat_amount`, `amount`, `sale_id`, `sale_time`, `sale_date`, `cashier`, `c_name`, `c_tin`, `c_vrn`, `c_address`, `discount`, `net_amount`, `category`, `color`, `size`, `lpo`, `paytype`) VALUES
(10, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22246', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(9, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22246', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(8, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22246', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(11, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22247', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(12, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22247', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(13, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22248', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(14, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22248', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(15, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22249', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(16, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22249', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(17, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22250', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(18, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22251', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(19, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22251', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(20, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22251', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(21, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(22, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(23, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(24, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(25, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(26, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(27, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22253', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(28, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(29, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(30, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(31, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(32, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(33, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22255', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(34, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22255', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(35, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22255', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(36, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22256', '00:00:00.000000', '2023-10-30', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(37, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22256', '00:00:00.000000', '2023-10-30', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(38, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22257', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(39, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22259', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(40, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22259', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(41, '52632', 'korosho za kukaanga', '4', '10000', '1800', '1', '0', '40000', '22260', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
CREATE TABLE IF NOT EXISTS `customer` (
  `id` int(4) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `tin` varchar(11) NOT NULL,
  `vrn` varchar(9) NOT NULL,
  `address` varchar(50) NOT NULL,
  `telephone` varchar(50) NOT NULL,
  `status` tinyint(1) NOT NULL COMMENT '1=Active, 0=InActive',
  PRIMARY KEY (`tin`),
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `tin`, `vrn`, `address`, `telephone`, `status`) VALUES
(1, 'rogaroga', '999999999', '40999428R', 'MOROCCO', '0253253635', 0),
(5, 'MR.MOVICKS', '123456789', '400203251', 'P.O BOX 253 MURIET, ARUSHA', '255 756 145236', 1),
(2, 'WAYDAD LTD', '123123123', 'NIL', 'MOROCCO', '253253635', 1),
(3, 'SOKOUS LTD', '111111111', 'NIL', 'ARUSHJA', '25361222', 1),
(4, 'shamsa ford', '333333333', '8525862R', 'moriondo', '245232523', 1),
(6, 'CASH CUSTOMER', '1', 'NIL', 'NIL', 'NIL', 1);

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
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `description`, `amount`, `date`, `cashier`) VALUES
('bodaboda kwenda stand50002023-06-04administrator', 'bodaboda kwenda stand', 5000, '2023-06-04', 'administrator'),
('vocha ya ofisi30002023-05-06administrator', 'vocha ya ofisi', 3000, '2023-05-06', 'administrator'),
('vocha ya ofisi10002023-06-04administrator', 'vocha ya ofisi', 1000, '2023-06-04', 'administrator'),
('vocha ya ofisi15002023-06-04administrator', 'vocha ya ofisi', 1500, '2023-06-04', 'administrator'),
('vocha ya ofisi350002023-06-04administrator', 'vocha ya ofisi', 35000, '2023-06-04', 'administrator'),
('vocha ya ofisi10002023-10-31administrator', 'vocha ya ofisi', 1000, '2023-10-31', 'administrator');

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
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `manager`
--

INSERT INTO `manager` (`uid`, `fullname`, `email`, `username`, `password`, `status`, `menu`) VALUES
(1, 'Yona Mollel', '', 'yona', '111', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
(2, 'administrator', '', 'admin', '123', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>');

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
  PRIMARY KEY (`uid`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`uid`, `fullname`, `email`, `username`, `password`, `status`, `menu`) VALUES
(1, 'Yona Mollel', '', 'yona', '111', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
(2, 'administrator', '', 'admin', '123', 1, '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
(3, 'yonaa', 'tech@arusha.co.tz', 'owner', '4488', 1, '');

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
  PRIMARY KEY (`barcode`),
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `productname`, `barcode`, `description`, `category`, `tax`, `stock`, `selling_price`, `buying_price`, `expiry`, `image`, `status`) VALUES
(1, 'Pepsi Take away 20% free', '66111', 'pepsi 500mls', 'FOOD', '1', '100', '1000', '900', '2023-08-13', 'pepsi', 1),
(2, 'FANTA ORANGE WITHOUT BOTTLE', '1212', '300ML BOTTLE', 'FOOD', '1', '50', '700', '650', '2025-12-31', 'FANTA', 1),
(3, 'korosho 100grams', '52632', 'korosho za kukaanga', 'FOOD', '1', '30', '10000', '1800', '2023-08-26', 'korosho', 1),
(4, 'AZAM EMBE 300ML', '6363', 'AZAM EMBE CHUPA', 'FOOD', '1', '30', '600', '530', '2025-06-04', 'AZAM_EMBE', 0);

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
('administrator', '<h3>POS Functions</h3>\r\n  <a href=\"http://localhost/webpos/pos/cashsales/\">Point of sale</a>\r\n  <a href=\"http://localhost/webpos/pos/invoicing/\">Invoice creation</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"http://localhost/webpos/products/login/product_definition/\">Manage products</a>\r\n  <a href=\"http://localhost/webpos/customers/login/customer_definition/\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"http://localhost/webpos/pos/cashsales/sales_report\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"http://localhost/webpos/products/login/stock_page/\">Stock report</a>\r\n  <a href=\"http://localhost/webpos/expenses/expenses/expense_report\">Expenses report</a>\r\n  <a href=\"http://localhost/webpos/pos/invoicing/payment_report/\">Payment report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End-Process</a>\r\n<h3>Payment functions</h3>\r\n  <a href=\"http://localhost/webpos/expenses/expenses/index\">Pay an expense</a>\r\n  <a href=\"#\">Invoice payment</a>\r\n<h3>Lists</h3>\r\n  <a href=\"http://localhost/webpos/customers/login/list_customers/\">Customers list</a>\r\n  <a href=\"http://localhost/webpos/products/login/list_products/\">Products List</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"http://localhost/webpos/admin/login/user_definition/\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
('owner', '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <a href=\"#\">Manage products</a>\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
('manager', '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <a href=\"#\">Purchase entry</a>\r\n  <a href=\"#\">Goods return</a>\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <a href=\"#\">Purchases report</a>\r\n  <a href=\"#\">Stock report</a>\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>'),
('biller', '<h3>POS Functions</h3>\r\n  <a href=\"#\">Point of sale</a>\r\n  <a href=\"#\">Invoices</a>  \r\n  <!--<a href=\"#\">Purchase entry</a>-->\r\n  <!--<a href=\"#\">Goods return</a>-->\r\n  <!--<a href=\"#\">Manage products</a>-->\r\n  <a href=\"#\">Manage customers</a>\r\n  <h3>Report functions</h3>\r\n  <a href=\"#\">Sales report</a>\r\n  <!--<a href=\"#\">Purchases report</a>-->\r\n  <!--<a href=\"#\">Stock report</a>-->\r\n  <h3>Day End Processes</h3>\r\n  <a href=\"#\">Banking</a>\r\n  <a href=\"#\">Day-End</a>\r\n  <h3>System settings</h3>\r\n  <a href=\"#\">Printer settings</a>\r\n  <!--<a href=\"#\">Security settings</a>\r\n  <a href=\"#\">Users definition</a>-->\r\n  <a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">\r\n    &#9776;\r\n  </a>');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
CREATE TABLE IF NOT EXISTS `purchases` (
  `p_date` date NOT NULL,
  `p_id` int(11) NOT NULL AUTO_INCREMENT,
  `barcode` varchar(50) NOT NULL,
  `description` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `size` varchar(10) NOT NULL,
  `color` varchar(10) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `tax_grp` varchar(10) NOT NULL,
  `buying` decimal(10,0) NOT NULL,
  `stock` decimal(10,0) NOT NULL,
  `cashier` varchar(20) NOT NULL,
  `paid` varchar(10) NOT NULL,
  `supplier` varchar(50) NOT NULL,
  `user` varchar(20) NOT NULL,
  `expiry` date NOT NULL,
  `p_month` int(2) NOT NULL,
  `p_year` int(4) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  PRIMARY KEY (`p_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `receipts_summary`
--

DROP TABLE IF EXISTS `receipts_summary`;
CREATE TABLE IF NOT EXISTS `receipts_summary` (
  `sale_id` int(20) NOT NULL AUTO_INCREMENT,
  `buyer_tin` varchar(12) NOT NULL,
  `buyer_vrn` varchar(12) NOT NULL,
  `buyer_name` varchar(30) NOT NULL,
  `buyer_address` varchar(30) NOT NULL,
  `sale_date` date NOT NULL,
  PRIMARY KEY (`sale_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22261 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `receipts_summary`
--

INSERT INTO `receipts_summary` (`sale_id`, `buyer_tin`, `buyer_vrn`, `buyer_name`, `buyer_address`, `sale_date`) VALUES
(22245, '999999999', '40999428R', 'rogaroga', 'rogaroga', '2023-10-29'),
(22246, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22247, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22248, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22249, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22250, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22251, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22252, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22253, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22254, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22255, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-29'),
(22256, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-30'),
(22257, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31'),
(22258, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31'),
(22259, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31'),
(22260, '1', 'NIL', 'CASH CUSTOMER', 'CASH CUSTOMER', '2023-10-31');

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
  `description` varchar(50) NOT NULL,
  `quantity` decimal(10,0) NOT NULL,
  `selling_price` decimal(10,0) NOT NULL,
  `buying_price` decimal(10,0) NOT NULL,
  `tax` varchar(3) NOT NULL,
  `vat_amount` decimal(10,0) NOT NULL,
  `amount` decimal(10,0) NOT NULL,
  `sale_id` varchar(10) NOT NULL,
  `sale_time` time(6) NOT NULL,
  `sale_date` date NOT NULL,
  `cashier` varchar(10) NOT NULL,
  `c_name` varchar(10) NOT NULL,
  `c_tin` varchar(11) NOT NULL,
  `c_vrn` varchar(11) NOT NULL,
  `c_address` varchar(50) NOT NULL,
  `discount` varchar(4) NOT NULL,
  `net_amount` decimal(10,0) NOT NULL,
  `category` varchar(10) NOT NULL,
  `color` varchar(10) NOT NULL,
  `size` varchar(10) NOT NULL,
  `lpo` varchar(10) NOT NULL,
  `paytype` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=42 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `salesummary`
--

INSERT INTO `salesummary` (`id`, `barcode`, `description`, `quantity`, `selling_price`, `buying_price`, `tax`, `vat_amount`, `amount`, `sale_id`, `sale_time`, `sale_date`, `cashier`, `c_name`, `c_tin`, `c_vrn`, `c_address`, `discount`, `net_amount`, `category`, `color`, `size`, `lpo`, `paytype`) VALUES
(8, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22246', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(9, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22246', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(10, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22246', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(11, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22247', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(12, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22247', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(13, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22248', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(14, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22248', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(15, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22249', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(16, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22249', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(17, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22250', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(18, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22251', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(19, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22251', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(20, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22251', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(21, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(22, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(23, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(24, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(25, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(26, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22252', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(27, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22253', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(28, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(29, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(30, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(31, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(32, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22254', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(33, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22255', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(34, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22255', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(35, '66111', 'pepsi 500mls', '1', '1000', '900', '1', '0', '1000', '22255', '00:00:00.000000', '2023-10-29', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(36, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22256', '00:00:00.000000', '2023-10-30', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(37, '52632', 'korosho za kukaanga', '1', '10000', '1800', '1', '0', '10000', '22256', '00:00:00.000000', '2023-10-30', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(38, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22257', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(39, '1212', '300ML BOTTLE', '1', '700', '650', '1', '0', '700', '22259', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(40, '6363', 'AZAM EMBE CHUPA', '1', '600', '530', '1', '0', '600', '22259', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a'),
(41, '52632', 'korosho za kukaanga', '4', '10000', '1800', '1', '0', '40000', '22260', '00:00:00.000000', '2023-10-31', 'administra', 'CASH CUSTO', '1', 'NIL', 'NIL', '0', '0', 'FOOD', 'n/a', 'n/a', 'n/a', 'n/a');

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
