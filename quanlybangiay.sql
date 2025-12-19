-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 11, 2025 at 11:03 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quanlybangiay`
--

-- --------------------------------------------------------

--
-- Table structure for table `chitietdonhang`
--

DROP TABLE IF EXISTS `chitietdonhang`;
CREATE TABLE IF NOT EXISTS `chitietdonhang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `donhang_id` int NOT NULL,
  `sanpham_id` int NOT NULL,
  `size_id` int NOT NULL,
  `so_luong` int NOT NULL,
  `don_gia` decimal(10,0) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `donhang_id` (`donhang_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chitietdonhang`
--

INSERT INTO `chitietdonhang` (`id`, `donhang_id`, `sanpham_id`, `size_id`, `so_luong`, `don_gia`) VALUES
(1, 1, 29, 14, 1, 250000),
(2, 1, 28, 12, 1, 160000),
(3, 2, 8, 5, 2, 6459000);

-- --------------------------------------------------------

--
-- Table structure for table `danhmuc`
--

DROP TABLE IF EXISTS `danhmuc`;
CREATE TABLE IF NOT EXISTS `danhmuc` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_danh_muc` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thu_tu_hien_thi` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhmuc`
--

INSERT INTO `danhmuc` (`id`, `ten_danh_muc`, `thu_tu_hien_thi`) VALUES
(1, 'Nike', 1),
(2, 'Adidas', 2),
(3, 'Jordan', 3),
(4, 'Asics', 4),
(5, 'Mizuno', 5),
(6, 'AOne', 6),
(7, 'Trang Phục Thi Đấu', 7),
(8, 'Phụ Kiện & Dụng Cụ', 8);

-- --------------------------------------------------------

--
-- Table structure for table `donhang`
--

DROP TABLE IF EXISTS `donhang`;
CREATE TABLE IF NOT EXISTS `donhang` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `so_dien_thoai` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dia_chi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ngay_dat` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `tong_tien` decimal(12,0) NOT NULL,
  `trang_thai` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cho_xac_nhan',
  `ghi_chu` text COLLATE utf8mb4_unicode_ci,
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donhang`
--

INSERT INTO `donhang` (`id`, `user_id`, `ho_ten`, `so_dien_thoai`, `dia_chi`, `ngay_dat`, `tong_tien`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES
(1, 2, 'nguyễn Văn B', '0123456789', 'TP,hồ chí minh', '2025-12-11 20:50:57', 410000, 'hoan_thanh', '', '2025-12-11 21:12:29'),
(2, 2, 'nguyễn Văn B', '0123456789', 'TP,hồ chí minh', '2025-12-11 22:20:24', 12918000, 'hoan_thanh', '', '2025-12-11 22:20:24');

-- --------------------------------------------------------

--
-- Table structure for table `sanpham`
--

DROP TABLE IF EXISTS `sanpham`;
CREATE TABLE IF NOT EXISTS `sanpham` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ten_san_pham` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `danh_muc_id` int DEFAULT NULL,
  `gia` decimal(10,0) NOT NULL,
  `gia_khuyen_mai` decimal(10,0) DEFAULT '0',
  `mo_ta` text COLLATE utf8mb4_unicode_ci,
  `hinh_anh` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `loai_san_pham` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'quan_ao',
  PRIMARY KEY (`id`),
  KEY `danh_muc_id` (`danh_muc_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sanpham`
--

INSERT INTO `sanpham` (`id`, `ten_san_pham`, `danh_muc_id`, `gia`, `gia_khuyen_mai`, `mo_ta`, `hinh_anh`, `ngay_tao`, `loai_san_pham`) VALUES
(1, 'Set Đồng Phục Beyono Grind Xanh Lam', NULL, 250000, 0, 'Bộ đồng phục thể thao cao cấp, chất liệu co giãn 4 chiều.', '1765488061_ĐỒNG PHỤC NAM BEYONO GRIND - XANH LAM.avif', '2025-12-11 22:03:48', 'quan_ao'),
(2, 'Áo CLB Man United Đen Vàng', NULL, 160000, 0, 'Áo đấu sân nhà/khách Manchester United, thấm hút mồ hôi tốt.', '1765488083_Áo Bóng Đá Câu Lạc Bộ Manchester United Đen Vàng 2025-2026.avif', '2025-12-11 22:03:48', 'quan_ao'),
(3, 'Áo bóng rổ có tay – Kobe- Lakers tím', NULL, 180000, 0, 'Áo bóng rổ in hình Kobe Bryant, thoáng mát, phong cách đường phố.', '1765491450_Áo bóng rổ có tay  –Kobe- Lakers tím.avif', '2025-12-11 22:03:48', 'quan_ao'),
(4, 'Áo Hoodies bóng rổ', NULL, 380000, 0, 'Áo khoác Hoodie bóng rổ ấm áp, phù hợp khi đi ra ngoài hoặc khởi động.', 'Áo Hoodies bóng rổ -380,000vnd.avif', '2025-12-11 22:03:48', 'quan_ao'),
(5, 'Nike Air Max 90 G', NULL, 4409000, 0, 'Giày Golf Nike Air Max 90, đế chống trượt, phong cách cổ điển.', 'Nike Air Max 90 G-4,409,000vnd.avif', '2025-12-11 22:03:48', 'giay'),
(6, 'ASICS SKY ELITE FF 3 - TRẮNG VIỀN XANH', NULL, 2989000, 0, 'Giày bóng chuyền Asics chuyên nghiệp, nhẹ, đệm đàn hồi cao.', 'ASICS SKY ELITE FF 3 - TRẮNG VIỀN XANH-2,989,000vnd.avif', '2025-12-11 22:03:48', 'giay'),
(7, 'Nike Tiempo Legend 10 Elite', NULL, 7039000, 0, 'Giày bóng đá cao cấp Nike Tiempo, da kangaroo mềm mại, kiểm soát bóng tối ưu.', 'Nike Tiempo Legend 10 Elite LV8-7,039,000vnd.avif', '2025-12-11 22:03:48', 'giay'),
(8, 'Air Jordan 14 G', NULL, 6459000, 0, 'Giày thể thao Air Jordan phiên bản giới hạn.', 'Air Jordan 14 G-6,459,000vnd.avif', '2025-12-11 22:03:48', 'giay'),
(9, 'QUẢ BÓNG CHUYỀN THIÊN TÂN GOLD 7400', NULL, 795000, 0, 'Bóng chuyền tiêu chuẩn thi đấu, da PU mềm.', 'QUẢ BÓNG CHUYỀN THIÊN TÂN GOLD 7400-795,000vnd.avif', '2025-12-11 22:03:48', 'phu_kien'),
(10, 'BÓ GỐI DÀI LP', NULL, 260000, 0, 'Bó gối dài bảo vệ đầu gối khi tập luyện và thi đấu.', 'BÓ GỐI DÀI LP-260,000vnd.avif', '2025-12-11 22:03:48', 'phu_kien');

-- --------------------------------------------------------

--
-- Table structure for table `sanpham_size`
--

DROP TABLE IF EXISTS `sanpham_size`;
CREATE TABLE IF NOT EXISTS `sanpham_size` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sanpham_id` int NOT NULL,
  `size_id` int NOT NULL,
  `so_luong` int DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `sanpham_id` (`sanpham_id`),
  KEY `size_id` (`size_id`)
) ENGINE=MyISAM AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sanpham_size`
--

INSERT INTO `sanpham_size` (`id`, `sanpham_id`, `size_id`, `so_luong`) VALUES
(1, 1, 7, 10),
(2, 1, 6, 10),
(3, 1, 5, 10),
(4, 1, 4, 10),
(5, 2, 7, 10),
(6, 2, 6, 10),
(7, 2, 5, 10),
(8, 2, 4, 10),
(9, 3, 7, 10),
(10, 3, 6, 10),
(11, 3, 5, 10),
(12, 3, 4, 10),
(13, 4, 7, 10),
(14, 4, 6, 10),
(15, 4, 5, 10),
(16, 4, 4, 10),
(17, 5, 7, 10),
(18, 5, 6, 10),
(19, 5, 5, 10),
(20, 5, 4, 10),
(21, 6, 7, 10),
(22, 6, 6, 10),
(23, 6, 5, 10),
(24, 6, 4, 10),
(25, 7, 7, 10),
(26, 7, 6, 10),
(27, 7, 5, 10),
(28, 7, 4, 10),
(29, 8, 7, 10),
(30, 8, 6, 10),
(31, 8, 5, 10),
(32, 8, 4, 10),
(33, 9, 7, 10),
(34, 9, 6, 10),
(35, 9, 5, 10),
(36, 9, 4, 10),
(37, 10, 7, 10),
(38, 10, 6, 10),
(39, 10, 5, 10),
(40, 10, 4, 10),
(41, 11, 7, 10),
(42, 11, 6, 10),
(43, 11, 5, 10),
(44, 11, 4, 10),
(45, 12, 7, 10),
(46, 12, 6, 10),
(47, 12, 5, 10),
(48, 12, 4, 10),
(49, 13, 7, 10),
(50, 13, 6, 10),
(51, 13, 5, 10),
(52, 13, 4, 10),
(53, 14, 7, 10),
(54, 14, 6, 10),
(55, 14, 5, 10),
(56, 14, 4, 10),
(57, 15, 7, 10),
(58, 15, 6, 10),
(59, 15, 5, 10),
(60, 15, 4, 10),
(61, 16, 7, 10),
(62, 16, 6, 10),
(63, 16, 5, 10),
(64, 16, 4, 10),
(65, 17, 7, 10),
(66, 17, 6, 10),
(67, 17, 5, 10),
(68, 17, 4, 10),
(69, 18, 7, 10),
(70, 18, 6, 10),
(71, 18, 5, 10),
(72, 18, 4, 10),
(73, 19, 7, 10),
(74, 19, 6, 10),
(75, 19, 5, 10),
(76, 19, 4, 10),
(77, 20, 7, 10),
(78, 20, 6, 10),
(79, 20, 5, 10),
(80, 20, 4, 10),
(81, 21, 7, 10),
(82, 21, 6, 10),
(83, 21, 5, 10),
(84, 21, 4, 10),
(85, 29, 12, 20),
(86, 28, 12, 20),
(87, 27, 12, 20),
(88, 26, 12, 20),
(89, 25, 12, 20),
(90, 29, 13, 20),
(91, 28, 13, 20),
(92, 27, 13, 20),
(93, 26, 13, 20),
(94, 25, 13, 20),
(95, 29, 14, 20),
(96, 28, 14, 20),
(97, 27, 14, 20),
(98, 26, 14, 20),
(99, 25, 14, 20),
(100, 24, 16, 50),
(101, 23, 16, 50),
(102, 22, 16, 50);

-- --------------------------------------------------------

--
-- Table structure for table `size`
--

DROP TABLE IF EXISTS `size`;
CREATE TABLE IF NOT EXISTS `size` (
  `id` int NOT NULL AUTO_INCREMENT,
  `so_size` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `size`
--

INSERT INTO `size` (`id`, `so_size`) VALUES
(1, '36'),
(2, '37'),
(3, '38'),
(4, '39'),
(5, '40'),
(6, '41'),
(7, '42'),
(8, '43'),
(9, '44'),
(10, '45'),
(11, 'S'),
(12, 'M'),
(13, 'L'),
(14, 'XL'),
(15, 'XXL'),
(16, 'Freesize');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ho_ten` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mat_khau` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `so_dien_thoai` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dia_chi` text COLLATE utf8mb4_unicode_ci,
  `vai_tro` enum('admin','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `ngay_tao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `ho_ten`, `email`, `mat_khau`, `so_dien_thoai`, `dia_chi`, `vai_tro`, `ngay_tao`, `role`) VALUES
(1, 'Admin Quản Lý', 'admin@gmail.com', '123456', NULL, NULL, 'admin', '2025-12-11 08:11:54', 'admin'),
(2, 'nguyễn Văn B', 'khachhang@gmail.com', '23456', '0123456789', 'TP,hồ chí minh', 'user', '2025-12-11 20:41:19', 'user');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
