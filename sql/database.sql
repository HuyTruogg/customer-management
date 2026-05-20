-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2026 at 12:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `customer_management`
--
CREATE DATABASE IF NOT EXISTS `customer_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `customer_management`;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `email`, `phone`, `address`, `group_id`, `notes`, `created_at`, `updated_at`) VALUES
(2, 'Trần Thị Bình', 'binh.tran@email.com', '0912345678', 'TP. Hồ Chí Minh', 2, '', '2026-04-17 09:41:44', '2026-04-17 09:41:44'),
(3, 'Lê Văn Cường', 'cuong.le@email.com', '0923456789', 'Đà Nẵng', 1, 'Hay mua sản phẩm cao cấp', '2026-04-17 09:41:44', '2026-04-17 09:41:44'),
(4, 'Phạm Thị Dung', 'dung.pham@email.com', '0934567890', 'Hải Phòng', 3, 'Mới liên hệ', '2026-04-17 09:41:44', '2026-04-17 09:41:44'),
(8, 'Bùi Thị Lan', 'lan.bui@email.com', '0978901234', 'Vũng Tàu', 3, 'Mới đăng ký, cần chăm sóc kỹ', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(9, 'Đỗ Minh Khôi', 'khoi.do@email.com', '0989012345', 'Hà Nội', 1, 'Khách sộp, thường mua combo', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(10, 'Ngô Thanh Mai', 'mai.ngo@email.com', '0890123456', 'Bình Dương', 2, '', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(11, 'Lý Văn Nam', 'nam.ly@email.com', '0812345678', 'Biên Hòa', 2, 'Làm việc qua email là chủ yếu', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(12, 'Dương Thị Oanh', 'oanh.duong@email.com', '0823456789', 'Đồng Nai', 3, 'Quan tâm sản phẩm nhập khẩu', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(13, 'Trương Quang Phúc', 'phuc.truong@email.com', '0834567890', 'TP. Hồ Chí Minh', 1, 'Khó tính, cần tư vấn kỹ', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(14, 'Phan Thị Quỳnh', 'quynh.phan@email.com', '0845678901', 'Huế', 2, '', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(15, 'Hồ Văn Sơn', 'son.ho@email.com', '0856789012', 'An Giang', NULL, 'Chưa phân nhóm', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(16, 'Võ Thị Thu', 'thu.vo@email.com', '0867890123', 'Lâm Đồng', 3, 'Hay hỏi chương trình khuyến mãi', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(17, 'Tạ Quang Uy', 'uy.ta@email.com', '0878901234', 'Thái Nguyên', 2, 'Khách hàng doanh nghiệp', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(18, 'Lại Thị Vân', 'van.lai@email.com', '0789012345', 'Đà Nẵng', 1, 'VIP, gặp mặt hàng tháng', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(19, 'Chu Văn Xuân', 'xuan.chu@email.com', '0723456789', 'Hải Phòng', 2, '', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(20, 'Âu Thị Yến', 'yen.au@email.com', '0734567890', 'Quảng Ninh', 3, 'Tiềm năng cao, cần follow up', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(21, 'Kim Văn Bảo', 'bao.kim@email.com', '0745678901', 'Hà Nội', NULL, '', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(22, 'Đinh Thị Hương', 'huong.dinh@email.com', '0756789012', 'Cần Thơ', 2, 'Thanh toán chuyển khoản', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(23, 'Lưu Văn Đạt', 'dat.luu@email.com', '0767890123', 'Nghệ An', 3, 'Mới liên hệ qua website', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(24, 'Hà Thị Kim', 'kim.ha@email.com', '0778901234', 'TP. Hồ Chí Minh', 1, 'Khách VIP, ưu tiên cao nhất', '2026-04-22 05:30:15', '2026-04-22 05:30:15'),
(25, 'Mai Văn Long', 'long.mai@email.com', '0712345678', 'Bắc Ninh', 2, '', '2026-04-22 05:30:15', '2026-04-22 05:30:15');

-- --------------------------------------------------------

--
-- Table structure for table `customer_groups`
--

CREATE TABLE `customer_groups` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_groups`
--

INSERT INTO `customer_groups` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'VIP', 'Khách hàng VIP - Ưu tiên cao', '2026-04-17 09:41:44'),
(2, 'Thường', 'Khách hàng thường', '2026-04-17 09:41:44'),
(3, 'Tiềm năng', 'Khách hàng tiềm năng', '2026-04-17 09:41:44');

-- --------------------------------------------------------

--
-- Table structure for table `interactions`
--

CREATE TABLE `interactions` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` enum('call','email','meeting','other') DEFAULT 'other',
  `content` text NOT NULL,
  `interaction_date` datetime DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `interactions`
--

INSERT INTO `interactions` (`id`, `customer_id`, `user_id`, `type`, `content`, `interaction_date`, `created_at`) VALUES
(3, 2, 1, 'meeting', 'Gặp mặt tại văn phòng, tư vấn giải pháp', '2026-04-16 16:41:44', '2026-04-17 09:41:44'),
(4, 3, 1, 'call', 'Gọi điện xác nhận đơn hàng', '2026-04-14 16:41:44', '2026-04-17 09:41:44'),
(7, 9, 1, 'meeting', 'Gặp tại văn phòng, ký hợp đồng mới', '2026-04-22 09:30:15', '2026-04-22 05:30:15'),
(8, 12, 2, 'call', 'Tư vấn gói doanh nghiệp', '2026-04-22 08:30:15', '2026-04-22 05:30:15'),
(9, 18, 1, 'other', 'Gửi quà sinh nhật', '2026-04-22 07:30:15', '2026-04-22 05:30:15'),
(10, 20, 2, 'email', 'Phản hồi thắc mắc về chính sách đổi trả', '2026-04-22 06:30:15', '2026-04-22 05:30:15'),
(11, 8, 1, 'meeting', 'Gặp trao đổi yêu cầu dự án', '2026-04-21 12:30:15', '2026-04-22 05:30:15'),
(12, 10, 2, 'call', 'Gọi giới thiệu sản phẩm mới', '2026-04-21 10:30:15', '2026-04-22 05:30:15'),
(13, 14, 1, 'email', 'Gửi brochure sản phẩm 2026', '2026-04-21 08:30:15', '2026-04-22 05:30:15'),
(14, 19, 2, 'call', 'Chăm sóc khách VIP định kỳ', '2026-04-21 06:30:15', '2026-04-22 05:30:15'),
(15, 25, 1, 'email', 'Gửi link đăng ký hội thảo', '2026-04-21 04:30:15', '2026-04-22 05:30:15'),
(16, 11, 2, 'other', 'Khảo sát mức độ hài lòng', '2026-04-20 12:30:15', '2026-04-22 05:30:15'),
(17, 13, 1, 'meeting', 'Tư vấn trực tiếp tại showroom', '2026-04-20 09:30:15', '2026-04-22 05:30:15'),
(18, 15, 2, 'call', 'Follow up khách tiềm năng', '2026-04-20 07:30:15', '2026-04-22 05:30:15'),
(19, 22, 1, 'email', 'Xác nhận lịch hẹn tuần sau', '2026-04-20 05:30:15', '2026-04-22 05:30:15'),
(21, 16, 1, 'meeting', 'Họp nhanh qua Zoom', '2026-04-19 10:30:15', '2026-04-22 05:30:15'),
(22, 23, 2, 'email', 'Gửi hợp đồng điện tử', '2026-04-19 07:30:15', '2026-04-22 05:30:15'),
(23, 17, 1, 'call', 'Xác nhận đơn hàng số 2024-0417', '2026-04-18 12:30:15', '2026-04-22 05:30:15'),
(24, 21, 2, 'email', 'Trả lời email tư vấn sản phẩm', '2026-04-18 09:30:15', '2026-04-22 05:30:15'),
(25, 24, 1, 'meeting', 'Gặp giới thiệu đại lý phân phối', '2026-04-18 07:30:15', '2026-04-22 05:30:15'),
(27, 8, 1, 'call', 'Gọi cảm ơn sau khi đặt hàng', '2026-04-17 12:30:15', '2026-04-22 05:30:15'),
(28, 12, 2, 'email', 'Gửi bảng so sánh 3 gói dịch vụ', '2026-04-17 08:30:15', '2026-04-22 05:30:15'),
(29, 20, 1, 'meeting', 'Gặp mặt đầu năm tại Hà Nội', '2026-04-17 06:30:15', '2026-04-22 05:30:15'),
(30, 9, 2, 'call', 'Khảo sát nhu cầu quý 2', '2026-04-16 12:30:15', '2026-04-22 05:30:15'),
(31, 14, 1, 'email', 'Gửi lời mời tham dự sự kiện', '2026-04-16 10:30:15', '2026-04-22 05:30:15'),
(32, 18, 2, 'other', 'Cập nhật thông tin hồ sơ', '2026-04-16 08:30:15', '2026-04-22 05:30:15'),
(33, 19, 1, 'meeting', 'Họp quý với khách VIP', '2026-04-16 06:30:15', '2026-04-22 05:30:15'),
(34, 25, 2, 'call', 'Gọi giới thiệu combo mới', '2026-04-16 04:30:15', '2026-04-22 05:30:15');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$4cbYaDSJhXVwkzGgWWNIjeUVIKWT5OgXyhUcQu7IYt5g2xPSc..QW', 'Quản trị viên', 'admin', '2026-04-17 09:41:44'),
(2, 'staff1', '$2y$10$4cbYaDSJhXVwkzGgWWNIjeUVIKWT5OgXyhUcQu7IYt5g2xPSc..QW', 'Nhân viên A', 'staff', '2026-04-17 09:41:44');
-- Mật khẩu mặc định: 123456

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `group_id` (`group_id`);

--
-- Indexes for table `customer_groups`
--
ALTER TABLE `customer_groups`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `interactions`
--
ALTER TABLE `interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `customer_groups`
--
ALTER TABLE `customer_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `interactions`
--
ALTER TABLE `interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `customer_groups` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `interactions`
--
ALTER TABLE `interactions`
  ADD CONSTRAINT `interactions_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `interactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
