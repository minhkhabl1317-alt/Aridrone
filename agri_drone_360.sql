-- --------------------------------------------------------
-- Máy chủ:                      127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Phiên bản:           12.8.0.6908
-- --------------------------------------------------------
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;

/*!40101 SET NAMES utf8 */;

/*!50503 SET NAMES utf8mb4 */;

/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;

/*!40103 SET TIME_ZONE='+00:00' */;

/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;

/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;

/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping database structure for agri_drone_360
CREATE DATABASE IF NOT EXISTS `agri_drone_360` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `agri_drone_360`;

-- Dumping structure for table agri_drone_360.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum ('ACTIVE', 'INACTIVE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE = InnoDB AUTO_INCREMENT = 7 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.categories: ~6 rows (approximately)
INSERT INTO
  `categories` (`id`, `name`, `slug`, `status`, `created_at`)
VALUES
  (
    1,
    'Pin & nguồn',
    'pin-nguon',
    'ACTIVE',
    '2026-08-20 13:45:52'
  ),
  (
    2,
    'Bộ đièu khiển',
    'i--u-khi---n-2',
    'ACTIVE',
    '2026-08-20 13:45:52'
  ),
  (
    3,
    'Khung sườn',
    'hung-s-----n-3',
    'ACTIVE',
    '2026-08-20 13:45:52'
  ),
  (
    4,
    'GPS & cảm biến',
    'gps-cam-bien',
    'ACTIVE',
    '2026-08-20 13:45:52'
  ),
  (
    5,
    'Cánh quạt',
    'canh-quat',
    'ACTIVE',
    '2026-08-20 14:02:01'
  ),
  (
    6,
    'Máy Bay',
    'y--ay-6',
    'ACTIVE',
    '2026-09-29 10:11:00'
  );

-- Dumping structure for table agri_drone_360.community_comments
CREATE TABLE IF NOT EXISTS `community_comments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `post_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `message` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_community_comment_user` (`user_id`),
  KEY `idx_community_comments_post` (`post_id`, `created_at`),
  CONSTRAINT `fk_community_comment_post` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_community_comment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 5 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.community_comments: ~4 rows (approximately)
INSERT INTO
  `community_comments` (
    `id`,
    `post_id`,
    `user_id`,
    `message`,
    `created_at`
  )
VALUES
  (1, 1, 3, 'hahahahaha', '2026-08-22 08:39:14'),
  (2, 5, 3, 'dciodchdop', '2026-09-19 17:10:39'),
  (3, 15, 3, 'dã tới', '2026-09-29 18:00:49'),
  (4, 15, 3, 'hahahahaha', '2026-09-29 18:00:52');

-- Dumping structure for table agri_drone_360.community_likes
CREATE TABLE IF NOT EXISTS `community_likes` (
  `post_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`post_id`, `user_id`),
  KEY `fk_community_like_user` (`user_id`),
  CONSTRAINT `fk_community_like_post` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_community_like_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.community_likes: ~4 rows (approximately)
INSERT INTO
  `community_likes` (`post_id`, `user_id`, `created_at`)
VALUES
  (1, 4, '2026-08-22 08:38:27'),
  (5, 3, '2026-09-19 17:10:27'),
  (17, 3, '2026-09-30 07:49:55'),
  (18, 3, '2026-09-30 07:49:54');

-- Dumping structure for table agri_drone_360.community_posts
CREATE TABLE IF NOT EXISTS `community_posts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `message` varchar(1000) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_community_post_user` (`user_id`),
  KEY `idx_community_posts_date` (`created_at`),
  CONSTRAINT `fk_community_post_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 19 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.community_posts: ~18 rows (approximately)
INSERT INTO
  `community_posts` (`id`, `user_id`, `message`, `created_at`)
VALUES
  (1, 4, 'heheeheh', '2026-08-22 08:38:22'),
  (
    2,
    3,
    'ohehehhe\r\n\r\nggcs',
    '2026-08-22 17:52:08'
  ),
  (
    3,
    3,
    'iustxdisuatgco/sdgic',
    '2026-08-22 17:52:20'
  ),
  (
    4,
    3,
    'gfiuewgifgusdhflsjdb',
    '2026-08-22 17:52:41'
  ),
  (5, 3, 'ehehhe', '2026-08-23 13:39:07'),
  (6, 3, 'grsngrrrr', '2026-08-23 13:58:07'),
  (7, 3, 'tbrbrtbttbtr', '2026-08-23 13:58:11'),
  (8, 3, 'ỵyjruj', '2026-08-23 19:43:13'),
  (9, 3, 'ghjtjy', '2026-08-23 19:43:28'),
  (10, 3, 'gbrgffnfn', '2026-08-23 20:02:03'),
  (11, 3, 'gngfngfnhff', '2026-08-23 20:02:13'),
  (
    12,
    3,
    'fioejvopefmvlemvl fvdfopv[dv',
    '2026-08-23 20:02:42'
  ),
  (13, 3, 'kkkk', '2026-09-27 08:10:01'),
  (14, 3, 'kkkkk', '2026-09-27 08:10:15'),
  (15, 3, 'hhhhhh', '2026-09-29 17:03:10'),
  (16, 3, 'ghkfkgjv', '2026-09-29 18:01:07'),
  (17, 1, 'fbdngfnfn', '2026-09-30 06:26:51'),
  (18, 1, 'gdhdgh', '2026-09-30 06:26:57');

-- Dumping structure for table agri_drone_360.consultation_requests
CREATE TABLE IF NOT EXISTS `consultation_requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int unsigned NOT NULL,
  `product_id` int unsigned DEFAULT NULL,
  `product_name` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `consultation_type` enum ('ONLINE', 'AT_STORE', 'ON_SITE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ONLINE',
  `contact_channel` enum ('ZALO', 'PHONE') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_value` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requested_date` date DEFAULT NULL,
  `requested_time` time DEFAULT NULL,
  `region` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `farm_area` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `crop_type` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `budget` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` enum (
    'PENDING',
    'CONFIRMED',
    'CONSULTING',
    'QUOTED',
    'CLOSED',
    'CANCELLED'
  ) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_consultations_product` (`product_id`),
  KEY `idx_consultations_status` (`status`),
  KEY `idx_consultations_customer` (`customer_id`),
  CONSTRAINT `fk_consultations_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_consultations_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 3 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.consultation_requests: ~2 rows (approximately)
INSERT INTO
  `consultation_requests` (
    `id`,
    `customer_id`,
    `product_id`,
    `product_name`,
    `consultation_type`,
    `contact_channel`,
    `contact_value`,
    `requested_date`,
    `requested_time`,
    `region`,
    `farm_area`,
    `crop_type`,
    `purpose`,
    `budget`,
    `note`,
    `status`,
    `created_at`,
    `updated_at`
  )
VALUES
  (
    1,
    1,
    NULL,
    'Agras T40 Smart Battery',
    'ONLINE',
    NULL,
    NULL,
    '2026-09-18',
    '16:37:00',
    'bạc liêu',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    'PENDING',
    '2026-09-14 07:38:27',
    '2026-09-14 07:38:27'
  ),
  (
    2,
    1,
    NULL,
    'Agras T40 Smart Battery',
    'ONLINE',
    'ZALO',
    '3453453454',
    NULL,
    NULL,
    'bạc liêu',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    'PENDING',
    '2026-09-14 07:56:56',
    '2026-09-14 07:56:56'
  );

-- Dumping structure for table agri_drone_360.diagnoses
CREATE TABLE IF NOT EXISTS `diagnoses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `service_request_id` int NOT NULL,
  `technician_id` int DEFAULT NULL,
  `diagnosis_detail` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `repair_cost` decimal(12, 2) DEFAULT '0.00',
  `status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'diagnosed',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.diagnoses: ~0 rows (approximately)
-- Dumping structure for table agri_drone_360.diagnosis_sessions
CREATE TABLE IF NOT EXISTS `diagnosis_sessions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `drone_id` int unsigned DEFAULT NULL,
  `symptoms` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `result` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_diagnosis_user` (`user_id`),
  KEY `fk_diagnosis_drone` (`drone_id`),
  CONSTRAINT `fk_diagnosis_drone` FOREIGN KEY (`drone_id`) REFERENCES `drone_profiles` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_diagnosis_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.diagnosis_sessions: ~0 rows (approximately)
-- Dumping structure for table agri_drone_360.drone_flight_logs
CREATE TABLE IF NOT EXISTS `drone_flight_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `drone_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `flight_hours` decimal(10, 1) NOT NULL DEFAULT '0.0',
  `sprayed_area` decimal(10, 1) NOT NULL DEFAULT '0.0',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_flight_user` (`user_id`),
  KEY `idx_flight_drone_date` (`drone_id`, `created_at`),
  CONSTRAINT `fk_flight_drone` FOREIGN KEY (`drone_id`) REFERENCES `drone_profiles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_flight_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 5 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.drone_flight_logs: ~4 rows (approximately)
INSERT INTO
  `drone_flight_logs` (
    `id`,
    `drone_id`,
    `user_id`,
    `flight_hours`,
    `sprayed_area`,
    `note`,
    `created_at`
  )
VALUES
  (
    1,
    1,
    3,
    763.0,
    324342.0,
    'chủ ruộng a',
    '2026-08-23 13:11:28'
  ),
  (
    2,
    1,
    3,
    12.0,
    313.0,
    'sửa lại máy phun',
    '2026-08-23 13:14:30'
  ),
  (
    3,
    1,
    3,
    23.0,
    2435.0,
    'chủ ruộng a',
    '2026-09-30 06:30:11'
  ),
  (
    4,
    1,
    3,
    55444.0,
    445454.0,
    NULL,
    '2026-09-30 09:41:13'
  );

-- Dumping structure for table agri_drone_360.drone_maintenance
CREATE TABLE IF NOT EXISTS `drone_maintenance` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `drone_id` int unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `due_at` date NOT NULL,
  `status` enum ('PLANNED', 'DUE', 'DONE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PLANNED',
  `completed_at` datetime DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hours_at_service` decimal(10, 1) DEFAULT NULL,
  `area_at_service` decimal(10, 1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_maintenance_due` (`drone_id`, `status`, `due_at`),
  CONSTRAINT `fk_maintenance_drone` FOREIGN KEY (`drone_id`) REFERENCES `drone_profiles` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 9 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.drone_maintenance: ~8 rows (approximately)
INSERT INTO
  `drone_maintenance` (
    `id`,
    `drone_id`,
    `title`,
    `due_at`,
    `status`,
    `completed_at`,
    `notes`,
    `hours_at_service`,
    `area_at_service`,
    `created_at`
  )
VALUES
  (
    1,
    1,
    'Bảo trì định kỳ',
    '2026-08-23',
    'DONE',
    '2026-08-23 20:10:17',
    NULL,
    0.0,
    0.0,
    '2026-08-23 13:10:17'
  ),
  (
    2,
    1,
    'Bảo trì định kỳ',
    '2026-08-23',
    'DONE',
    '2026-08-23 20:12:15',
    'sửa lại máy phun',
    763.0,
    324342.0,
    '2026-08-23 13:12:15'
  ),
  (
    3,
    1,
    'Bảo trì định kỳ',
    '2026-08-23',
    'DONE',
    '2026-08-23 20:13:48',
    'sửa lại máy phun',
    763.0,
    324342.0,
    '2026-08-23 13:13:48'
  ),
  (
    4,
    1,
    'Bảo trì định kỳ',
    '2026-08-23',
    'DONE',
    '2026-08-23 20:13:51',
    'sửa lại máy phun',
    763.0,
    324342.0,
    '2026-08-23 13:13:51'
  ),
  (
    5,
    1,
    'Bảo trì định kỳ',
    '2026-08-23',
    'DONE',
    '2026-08-23 20:13:55',
    NULL,
    763.0,
    324342.0,
    '2026-08-23 13:13:55'
  ),
  (
    6,
    1,
    'Bảo trì định kỳ',
    '2026-08-24',
    'DONE',
    '2026-08-24 13:51:17',
    'ryddtuujd',
    775.0,
    324655.0,
    '2026-08-24 06:51:17'
  ),
  (
    7,
    1,
    'Bảo trì định kỳ',
    '2026-09-30',
    'DONE',
    '2026-09-30 16:14:06',
    NULL,
    798.0,
    327090.0,
    '2026-09-30 09:14:06'
  ),
  (
    8,
    1,
    'Bảo trì định kỳ',
    '2026-09-30',
    'DONE',
    '2026-09-30 16:41:20',
    NULL,
    56242.0,
    772544.0,
    '2026-09-30 09:41:20'
  );

-- Dumping structure for table agri_drone_360.drone_profiles
CREATE TABLE IF NOT EXISTS `drone_profiles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `model` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_number` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `flight_hours` decimal(10, 1) NOT NULL DEFAULT '0.0',
  `sprayed_area` decimal(10, 1) NOT NULL DEFAULT '0.0',
  `last_maintenance_hours` decimal(10, 1) NOT NULL DEFAULT '0.0',
  `last_maintenance_area` decimal(10, 1) NOT NULL DEFAULT '0.0',
  `last_maintenance_at` datetime DEFAULT NULL,
  `health_status` enum ('SAFE', 'REMINDER', 'DUE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SAFE',
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_drones_user` (`user_id`),
  CONSTRAINT `fk_drones_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 2 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.drone_profiles: ~1 rows (approximately)
INSERT INTO
  `drone_profiles` (
    `id`,
    `user_id`,
    `model`,
    `serial_number`,
    `flight_hours`,
    `sprayed_area`,
    `last_maintenance_hours`,
    `last_maintenance_area`,
    `last_maintenance_at`,
    `health_status`,
    `status`,
    `created_at`
  )
VALUES
  (
    1,
    3,
    'DJI',
    'shdsouhcweipch',
    56242.0,
    772544.0,
    56242.0,
    772544.0,
    '2026-09-30 16:41:20',
    'SAFE',
    'ACTIVE',
    '2026-08-23 12:50:41'
  );

-- Dumping structure for table agri_drone_360.notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint (1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user` (`user_id`, `created_at`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 121 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.notifications: ~120 rows (approximately)
INSERT INTO
  `notifications` (
    `id`,
    `user_id`,
    `title`,
    `message`,
    `is_read`,
    `created_at`
  )
VALUES
  (
    1,
    3,
    'Yêu cầu kỹ thuật đã bị hủy',
    'Kỹ thuật viên đã hủy yêu cầu #9. Lý do: tôi bận việc gia đình.',
    1,
    '2026-08-21 21:33:01'
  ),
  (
    2,
    3,
    'Drone cần bảo trì ngay',
    'DJI: Đã vượt ngưỡng 50 giờ bay hoặc 50 ha phun.',
    1,
    '2026-08-23 13:11:28'
  ),
  (
    3,
    3,
    'Drone cần bảo trì ngay',
    'DJI: Đã vượt ngưỡng 50 giờ bay hoặc 50 ha phun.',
    1,
    '2026-08-23 13:14:30'
  ),
  (
    4,
    3,
    'Xác nhận thanh toán dịch vụ #20',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 250.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-21 09:41:31'
  ),
  (
    5,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #20.',
    1,
    '2026-09-21 09:41:53'
  ),
  (
    6,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #20.',
    1,
    '2026-09-21 09:41:56'
  ),
  (
    7,
    3,
    'Xác nhận thanh toán dịch vụ #21',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 250.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-21 09:47:40'
  ),
  (
    8,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #21.',
    1,
    '2026-09-22 07:33:19'
  ),
  (
    9,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #21.',
    1,
    '2026-09-22 07:33:25'
  ),
  (
    10,
    4,
    'Khách hàng không đồng ý',
    'Khách hàng không đồng ý với công nợ của bạn.',
    1,
    '2026-09-22 07:33:27'
  ),
  (
    11,
    4,
    'Khách hàng không đồng ý',
    'Khách hàng không đồng ý với công nợ của bạn. Lý do: Giá quá cao.',
    1,
    '2026-09-22 07:33:32'
  ),
  (
    12,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #21.',
    1,
    '2026-09-22 07:33:35'
  ),
  (
    13,
    4,
    'Không thể nhận đơn',
    'Số dư tích lũy của bạn hiện tại là 0 đ. Bạn cần tối thiểu 1,000,000 đ để nhận đơn mới.',
    1,
    '2026-09-22 08:13:20'
  ),
  (
    14,
    4,
    'Không thể nhận đơn',
    'Số dư tích lũy của bạn hiện tại là 0 đ. Bạn cần tối thiểu 1,000,000 đ để nhận đơn mới.',
    1,
    '2026-09-22 08:13:23'
  ),
  (
    15,
    4,
    'Không thể nhận đơn',
    'Số dư tích lũy của bạn hiện tại là 0 đ. Bạn cần tối thiểu 1,000,000 đ để nhận đơn mới.',
    1,
    '2026-09-22 08:13:27'
  ),
  (
    16,
    4,
    'Cập nhật ví thợ',
    'Quản trị viên cộng 1.000.000 đ vào ví kỹ thuật viên.',
    1,
    '2026-09-22 08:25:55'
  ),
  (
    17,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 1.000.000 đ vào ví tích lũy qua ngân hàng.',
    1,
    '2026-09-22 08:29:29'
  ),
  (
    18,
    3,
    'Xác nhận thanh toán dịch vụ #22',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 300.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-22 08:31:52'
  ),
  (
    19,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #22.',
    1,
    '2026-09-22 08:32:09'
  ),
  (
    20,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 1.000.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922173917-5188.',
    1,
    '2026-09-22 17:39:17'
  ),
  (
    21,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 20.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922174154-5586.',
    1,
    '2026-09-22 17:41:54'
  ),
  (
    22,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922174653-1342.',
    1,
    '2026-09-22 17:46:53'
  ),
  (
    23,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922175202-6276.',
    1,
    '2026-09-22 17:52:02'
  ),
  (
    24,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922175553-3112.',
    1,
    '2026-09-22 17:55:53'
  ),
  (
    25,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 3.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922180052-3034.',
    1,
    '2026-09-22 18:00:52'
  ),
  (
    26,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 3.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922180154-1994.',
    1,
    '2026-09-22 18:01:54'
  ),
  (
    27,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 20.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922180702-7799.',
    1,
    '2026-09-22 18:07:02'
  ),
  (
    28,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 30.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922180954-5836.',
    1,
    '2026-09-22 18:09:54'
  ),
  (
    29,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922181503-6322.',
    1,
    '2026-09-22 18:15:03'
  ),
  (
    30,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922182059-8626.',
    1,
    '2026-09-22 18:20:59'
  ),
  (
    31,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260922183229-9963.',
    1,
    '2026-09-22 18:32:29'
  ),
  (
    32,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 29.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260923061721-9451.',
    1,
    '2026-09-23 06:17:21'
  ),
  (
    33,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 3.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260923061855-9251.',
    1,
    '2026-09-23 06:18:55'
  ),
  (
    34,
    4,
    'Không thể nhận đơn',
    'Số dư tích lũy của bạn hiện tại là 940.000 đ. Bạn cần tối thiểu 1,000,000 đ để nhận đơn mới.',
    1,
    '2026-09-23 06:22:30'
  ),
  (
    35,
    4,
    'Không thể nhận đơn',
    'Số dư tích lũy của bạn hiện tại là 940.000 đ. Bạn cần tối thiểu 1,000,000 đ để nhận đơn mới.',
    1,
    '2026-09-23 06:22:38'
  ),
  (
    36,
    3,
    'Xác nhận thanh toán dịch vụ #23',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 250.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-23 06:23:47'
  ),
  (
    37,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #23.',
    1,
    '2026-09-23 06:24:05'
  ),
  (
    38,
    3,
    'Xác nhận thanh toán dịch vụ #25',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 250.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-23 08:03:37'
  ),
  (
    39,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #25.',
    1,
    '2026-09-23 08:03:49'
  ),
  (
    40,
    3,
    'Xác nhận thanh toán dịch vụ #26',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 250.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-23 09:00:25'
  ),
  (
    41,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #26.',
    1,
    '2026-09-23 09:00:41'
  ),
  (
    42,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 3.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260924063945-8876.',
    1,
    '2026-09-24 06:39:45'
  ),
  (
    43,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #11 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:04:46'
  ),
  (
    44,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #12 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:19:41'
  ),
  (
    45,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #13 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:33:24'
  ),
  (
    46,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #14 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:43:04'
  ),
  (
    47,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #15 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:43:52'
  ),
  (
    48,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #16 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:46:49'
  ),
  (
    49,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #17 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:53:12'
  ),
  (
    50,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #18 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 08:58:46'
  ),
  (
    51,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #19 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 09:06:35'
  ),
  (
    52,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #20 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 09:14:05'
  ),
  (
    53,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #21 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-24 09:42:00'
  ),
  (
    54,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 5.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260924164528-4939.',
    1,
    '2026-09-24 09:45:28'
  ),
  (
    55,
    1,
    'Đơn hàng đã thanh toán qua SePay',
    'Đơn hàng #10 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-24 09:50:26'
  ),
  (
    56,
    1,
    'Đơn hàng đã thanh toán qua SePay',
    'Đơn hàng #11 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-24 09:50:26'
  ),
  (
    57,
    1,
    'Đơn hàng đã thanh toán qua SePay',
    'Đơn hàng #12 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-24 09:50:26'
  ),
  (
    58,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 20.000 đ vào ví qua SePay chuyển khoản. Mã giao dịch: TOPUP-1-20260927131804-6527.',
    1,
    '2026-09-27 06:18:04'
  ),
  (
    59,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #13 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    60,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #14 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    61,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #15 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    62,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #16 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    63,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #17 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    64,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #18 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    65,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #19 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    66,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #20 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    67,
    4,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #22 đã hết hạn vì chưa thanh toán trong vòng 5 phút. Số lượng sản phẩm đã được hoàn trả về kho.',
    1,
    '2026-09-27 06:20:51'
  ),
  (
    68,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-18.',
    1,
    '2026-09-27 07:07:08'
  ),
  (
    69,
    4,
    'Nạp tiền vào ví thành công',
    'Bạn đã nạp thành công 2.000 đ vào ví kỹ thuật viên qua PayOS.',
    1,
    '2026-09-27 07:07:56'
  ),
  (
    70,
    4,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #23 đã hết hạn vì chưa thanh toán trong vòng 5 phút.',
    1,
    '2026-09-27 07:08:44'
  ),
  (
    71,
    4,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #24 đã hết hạn vì chưa thanh toán trong vòng 5 phút.',
    1,
    '2026-09-27 07:14:05'
  ),
  (
    72,
    4,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #25 đã hết hạn vì chưa thanh toán trong vòng 5 phút.',
    1,
    '2026-09-27 07:14:05'
  ),
  (
    73,
    4,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #26 đã hết hạn vì chưa thanh toán trong vòng 5 phút.',
    1,
    '2026-09-27 07:15:15'
  ),
  (
    74,
    4,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #27 đã hết hạn vì chưa thanh toán trong vòng 5 phút.',
    1,
    '2026-09-27 07:17:07'
  ),
  (
    75,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #28 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-27 07:17:46'
  ),
  (
    76,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #29 đã hết hạn vì chưa thanh toán trong vòng 5 phút.',
    1,
    '2026-09-27 07:28:23'
  ),
  (
    77,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #30 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-27 07:29:27'
  ),
  (
    78,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-19.',
    1,
    '2026-09-27 07:30:59'
  ),
  (
    79,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-20.',
    1,
    '2026-09-27 07:36:11'
  ),
  (
    80,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-21.',
    1,
    '2026-09-27 07:36:27'
  ),
  (
    81,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #31 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-27 07:42:04'
  ),
  (
    82,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 2.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-22.',
    1,
    '2026-09-27 07:42:30'
  ),
  (
    83,
    4,
    'Nạp tiền vào ví thành công',
    'Bạn đã nạp thành công 2.000 đ vào ví kỹ thuật viên qua PayOS.',
    1,
    '2026-09-27 07:42:59'
  ),
  (
    84,
    3,
    'Đơn hàng thanh toán thành công',
    'Đơn hàng #32 đã thanh toán thành công 5.000 đ qua PayOS.',
    1,
    '2026-09-27 07:45:37'
  ),
  (
    85,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #32 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-27 07:45:37'
  ),
  (
    86,
    3,
    'Đơn hàng thanh toán thành công',
    'Đơn hàng #33 đã thanh toán thành công 5.000 đ qua PayOS.',
    1,
    '2026-09-27 07:58:19'
  ),
  (
    87,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #33 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-27 07:58:19'
  ),
  (
    88,
    3,
    'Xác nhận thanh toán dịch vụ #27',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 250.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-27 08:14:26'
  ),
  (
    89,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #27.',
    1,
    '2026-09-27 08:14:45'
  ),
  (
    90,
    3,
    'Thanh toán dịch vụ thành công',
    'Thanh toán yêu cầu #27 thành công: 250.000 đ.',
    1,
    '2026-09-27 08:32:30'
  ),
  (
    91,
    4,
    'Đã nhận thanh toán dịch vụ',
    'Yêu cầu #27 đã thanh toán thành công. 200.000 đ (80%) đã cộng vào Ví số dư.',
    1,
    '2026-09-27 08:32:30'
  ),
  (
    92,
    1,
    'Thanh toán dịch vụ PayOS thành công',
    'Yêu cầu #27: 80% cho thợ, 20% hoa hồng 50.000 đ.',
    1,
    '2026-09-27 08:32:30'
  ),
  (
    93,
    3,
    'Xác nhận thanh toán dịch vụ #28',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 2.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-27 08:34:08'
  ),
  (
    94,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #28.',
    1,
    '2026-09-27 08:34:20'
  ),
  (
    95,
    4,
    'Đơn hàng thanh toán thành công',
    'Đơn hàng #35 đã thanh toán thành công 5.000 đ qua PayOS.',
    1,
    '2026-09-28 18:56:28'
  ),
  (
    96,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #35 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-28 18:56:28'
  ),
  (
    97,
    3,
    'Thanh toán dịch vụ thành công',
    'Thanh toán yêu cầu #28 thành công: 2.000 đ.',
    1,
    '2026-09-29 18:25:07'
  ),
  (
    98,
    4,
    'Đã nhận thanh toán dịch vụ',
    'Yêu cầu #28 đã thanh toán thành công. 1.600 đ (80%) đã cộng vào Ví số dư.',
    1,
    '2026-09-29 18:25:07'
  ),
  (
    99,
    1,
    'Thanh toán dịch vụ PayOS thành công',
    'Yêu cầu #28: 80% cho thợ, 20% hoa hồng 400 đ.',
    1,
    '2026-09-29 18:25:07'
  ),
  (
    100,
    3,
    'Xác nhận thanh toán dịch vụ #29',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 5.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-29 18:28:47'
  ),
  (
    101,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #29.',
    1,
    '2026-09-29 18:29:21'
  ),
  (
    102,
    3,
    'Drone cần bảo trì ngay',
    'DJI: Đã vượt ngưỡng 50 giờ bay hoặc 50 ha phun.',
    1,
    '2026-09-30 06:30:11'
  ),
  (
    103,
    4,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #34 đã hết hạn vì chưa thanh toán trong vòng 15 phút.',
    1,
    '2026-09-30 06:30:45'
  ),
  (
    104,
    3,
    'Xác nhận thanh toán dịch vụ #30',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 2.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-30 06:34:03'
  ),
  (
    105,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #30.',
    1,
    '2026-09-30 06:34:17'
  ),
  (
    106,
    3,
    'Đơn hàng thanh toán thành công',
    'Đơn hàng #37 đã thanh toán thành công 5.000 đ qua PayOS.',
    1,
    '2026-09-30 06:45:57'
  ),
  (
    107,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #37 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-30 06:45:57'
  ),
  (
    108,
    3,
    'Thanh toán dịch vụ thành công',
    'Thanh toán yêu cầu #30 thành công: 2.000 đ.',
    1,
    '2026-09-30 08:57:37'
  ),
  (
    109,
    4,
    'Đã nhận thanh toán dịch vụ',
    'Yêu cầu #30 đã thanh toán thành công. 1.600 đ (80%) đã cộng vào Ví số dư.',
    1,
    '2026-09-30 08:57:37'
  ),
  (
    110,
    1,
    'Thanh toán dịch vụ PayOS thành công',
    'Yêu cầu #30: 80% cho thợ, 20% hoa hồng 400 đ.',
    1,
    '2026-09-30 08:57:37'
  ),
  (
    111,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 4.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-23.',
    1,
    '2026-09-30 09:11:36'
  ),
  (
    112,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 4.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-24.',
    1,
    '2026-09-30 09:11:38'
  ),
  (
    113,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 4.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-25.',
    1,
    '2026-09-30 09:11:39'
  ),
  (
    114,
    1,
    'Yêu cầu nạp tiền kỹ thuật viên',
    'Thợ #4 yêu cầu nạp 4.000 đ vào ví qua PayOS chuyển khoản. Mã giao dịch: TOPUP-26.',
    1,
    '2026-09-30 09:11:41'
  ),
  (
    115,
    3,
    'Đơn hàng hết hạn thanh toán',
    'Đơn hàng #36 đã hết hạn vì chưa thanh toán trong vòng 15 phút.',
    1,
    '2026-09-30 09:18:29'
  ),
  (
    116,
    3,
    'Đơn hàng thanh toán thành công',
    'Đơn hàng #38 đã thanh toán thành công 5.000 đ qua PayOS.',
    1,
    '2026-09-30 09:35:14'
  ),
  (
    117,
    1,
    'Đơn hàng đã thanh toán qua PayOS',
    'Đơn hàng #38 đã thanh toán thành công số tiền 5.000 đ.',
    1,
    '2026-09-30 09:35:14'
  ),
  (
    118,
    3,
    'Xác nhận thanh toán dịch vụ #31',
    'Kỹ thuật viên đã gửi xác nhận tổng phí: 5.000 đ. Phụ phí phát sinh: 0 đ. Vui lòng đồng ý hoặc không đồng ý cùng lý do phù hợp.',
    1,
    '2026-09-30 09:38:58'
  ),
  (
    119,
    4,
    'Khách hàng đã xác nhận thanh toán',
    'Khách hàng đã đồng ý với xác nhận thanh toán của bạn cho yêu cầu #31.',
    0,
    '2026-09-30 09:39:34'
  ),
  (
    120,
    3,
    'Drone cần bảo trì ngay',
    'DJI: Đã vượt ngưỡng 50 giờ bay hoặc 50 ha phun.',
    0,
    '2026-09-30 09:41:13'
  );

-- Dumping structure for table agri_drone_360.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `technician_id` int unsigned DEFAULT NULL,
  `service_type` enum ('SELF_INSTALL', 'WITH_TECHNICIAN') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SELF_INSTALL',
  `subtotal` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `service_fee` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `shipping_fee` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `total` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `payment_status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UNPAID',
  `expires_at` datetime DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_unicode_ci,
  `voucher_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_orders_user` (`user_id`),
  KEY `fk_orders_technician` (`technician_id`),
  CONSTRAINT `fk_orders_technician` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE = InnoDB AUTO_INCREMENT = 39 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.orders: ~38 rows (approximately)
INSERT INTO
  `orders` (
    `id`,
    `user_id`,
    `technician_id`,
    `service_type`,
    `subtotal`,
    `service_fee`,
    `shipping_fee`,
    `total`,
    `address`,
    `note`,
    `status`,
    `payment_status`,
    `expires_at`,
    `cancelled_at`,
    `cancellation_reason`,
    `voucher_code`,
    `created_at`
  )
VALUES
  (
    1,
    1,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    50.00,
    '31 trịnh đình thảo',
    'ryddtuujd',
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-08-21 20:33:27'
  ),
  (
    2,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    135.00,
    '31 trịnh đình thảo',
    NULL,
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    'MINHKHA',
    '2026-08-23 14:03:45'
  ),
  (
    3,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    8050100.00,
    '31 trịnh đình thảo',
    'sửa lại máy phun',
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-08-25 03:30:20'
  ),
  (
    4,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    2000000.00,
    '31 trịnh đình thảo',
    'sửa lại máy phun',
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-16 00:16:37'
  ),
  (
    5,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    2000000.00,
    '31 trịnh đình thảo',
    'sửa lại máy phun',
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-22 17:38:08'
  ),
  (
    6,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    50.00,
    '31 trịnh đình thảo',
    'sửa lại máy phun',
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-22 17:44:22'
  ),
  (
    7,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    1850000.00,
    '31 trịnh đình thảo',
    NULL,
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-22 17:45:48'
  ),
  (
    8,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    2000000.00,
    '31 trịnh đình thảo',
    NULL,
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-23 08:54:27'
  ),
  (
    9,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PENDING',
    'UNPAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-23 08:57:15'
  ),
  (
    10,
    1,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-24 07:37:34'
  ),
  (
    11,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-24 08:03:54'
  ),
  (
    12,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-24 08:18:46'
  ),
  (
    13,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 08:32:22'
  ),
  (
    14,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 08:42:13'
  ),
  (
    15,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 08:43:49'
  ),
  (
    16,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 08:46:47'
  ),
  (
    17,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 08:53:09'
  ),
  (
    18,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 08:53:33'
  ),
  (
    19,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 09:06:32'
  ),
  (
    20,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:44:52',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 09:09:05'
  ),
  (
    21,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:35:18',
    '2026-09-24 09:41:59',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 09:30:18'
  ),
  (
    22,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    10000.00,
    'cd',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-24 16:47:05',
    '2026-09-27 06:20:51',
    'QR hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-24 09:42:05'
  ),
  (
    23,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-27 13:25:58',
    '2026-09-27 07:08:44',
    'Hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-27 06:20:58'
  ),
  (
    24,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-27 14:13:51',
    '2026-09-27 07:14:05',
    'Hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-27 07:08:51'
  ),
  (
    25,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-27 14:14:00',
    '2026-09-27 07:14:05',
    'Hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-27 07:09:00'
  ),
  (
    26,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-27 14:14:15',
    '2026-09-27 07:15:15',
    'Hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-27 07:09:15'
  ),
  (
    27,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-27 14:17:07',
    '2026-09-27 07:17:07',
    'Hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-27 07:12:07'
  ),
  (
    28,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-27 07:17:14'
  ),
  (
    29,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-27 14:26:27',
    '2026-09-27 07:28:23',
    'Hết hạn sau 5 phút không thanh toán.',
    NULL,
    '2026-09-27 07:21:27'
  ),
  (
    30,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-27 07:28:39'
  ),
  (
    31,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-27 07:37:02'
  ),
  (
    32,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-27 07:45:09'
  ),
  (
    33,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-27 07:57:43'
  ),
  (
    34,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'EXPIRED',
    'FAILED',
    '2026-09-29 02:08:47',
    '2026-09-30 06:30:45',
    'Hết hạn sau 15 phút không thanh toán.',
    NULL,
    '2026-09-28 18:53:47'
  ),
  (
    35,
    4,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    NULL,
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-28 18:55:39'
  ),
  (
    36,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    'ryddtuujd',
    'EXPIRED',
    'FAILED',
    '2026-09-30 13:46:14',
    '2026-09-30 09:18:29',
    'Hết hạn sau 15 phút không thanh toán.',
    NULL,
    '2026-09-30 06:31:14'
  ),
  (
    37,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    'ryddtuujd',
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-30 06:36:07'
  ),
  (
    38,
    3,
    NULL,
    'SELF_INSTALL',
    0.00,
    0.00,
    0.00,
    5000.00,
    '31 trịnh đình thảo',
    'chủ ruộng a',
    'PAID',
    'PAID',
    NULL,
    NULL,
    NULL,
    NULL,
    '2026-09-30 09:34:43'
  );

-- Dumping structure for table agri_drone_360.order_items
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned DEFAULT NULL,
  `product_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `quantity` int unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_order_items_order` (`order_id`),
  KEY `fk_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 42 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.order_items: ~41 rows (approximately)
INSERT INTO
  `order_items` (
    `id`,
    `order_id`,
    `product_id`,
    `product_name`,
    `price`,
    `quantity`,
    `created_at`
  )
VALUES
  (
    1,
    1,
    NULL,
    'Trương Minh Kha',
    50.00,
    1,
    '2026-08-21 20:33:27'
  ),
  (
    2,
    2,
    NULL,
    'Trương Minh Kha',
    50.00,
    3,
    '2026-08-23 14:03:46'
  ),
  (
    3,
    3,
    7,
    'tên máy bay',
    2000000.00,
    1,
    '2026-08-25 03:30:20'
  ),
  (
    4,
    3,
    NULL,
    'Bơm phun áp suất cao P40',
    4200000.00,
    1,
    '2026-08-25 03:30:20'
  ),
  (
    5,
    3,
    NULL,
    'Bộ cánh quạt Carbon 40 inch',
    1850000.00,
    1,
    '2026-08-25 03:30:20'
  ),
  (
    6,
    3,
    NULL,
    'Trương Minh Kha',
    50.00,
    2,
    '2026-08-25 03:30:20'
  ),
  (
    7,
    4,
    7,
    'tên máy bay',
    2000000.00,
    1,
    '2026-09-16 00:16:37'
  ),
  (
    8,
    5,
    7,
    'tên máy bay',
    2000000.00,
    1,
    '2026-09-22 17:38:08'
  ),
  (
    9,
    6,
    NULL,
    'Trương Minh Kha',
    50.00,
    1,
    '2026-09-22 17:44:22'
  ),
  (
    10,
    7,
    NULL,
    'Bộ cánh quạt Carbon 40 inch',
    1850000.00,
    1,
    '2026-09-22 17:45:48'
  ),
  (
    11,
    8,
    7,
    'tên máy bay',
    2000000.00,
    1,
    '2026-09-23 08:54:27'
  ),
  (
    12,
    9,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-23 08:57:15'
  ),
  (
    13,
    10,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 07:37:34'
  ),
  (
    14,
    11,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:03:54'
  ),
  (
    15,
    12,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:18:46'
  ),
  (
    16,
    13,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:32:22'
  ),
  (
    17,
    14,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:42:13'
  ),
  (
    18,
    15,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:43:49'
  ),
  (
    19,
    16,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:46:47'
  ),
  (
    20,
    17,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:53:09'
  ),
  (
    21,
    18,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 08:53:33'
  ),
  (
    22,
    19,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 09:06:32'
  ),
  (
    23,
    20,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 09:09:05'
  ),
  (
    24,
    21,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-24 09:30:18'
  ),
  (
    25,
    22,
    NULL,
    'Trương Minh Kha',
    5000.00,
    2,
    '2026-09-24 09:42:05'
  ),
  (
    26,
    23,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 06:20:58'
  ),
  (
    27,
    24,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:08:51'
  ),
  (
    28,
    25,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:09:00'
  ),
  (
    29,
    26,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:09:15'
  ),
  (
    30,
    27,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:12:07'
  ),
  (
    31,
    28,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:17:14'
  ),
  (
    32,
    29,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:21:27'
  ),
  (
    33,
    30,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:28:39'
  ),
  (
    34,
    31,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:37:02'
  ),
  (
    35,
    32,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:45:09'
  ),
  (
    36,
    33,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-27 07:57:43'
  ),
  (
    37,
    34,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-28 18:53:47'
  ),
  (
    38,
    35,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-28 18:55:39'
  ),
  (
    39,
    36,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-30 06:31:14'
  ),
  (
    40,
    37,
    NULL,
    'Trương Minh Kha',
    5000.00,
    1,
    '2026-09-30 06:36:07'
  ),
  (
    41,
    38,
    21,
    'Trạm sạc thông minh',
    5000.00,
    1,
    '2026-09-30 09:34:43'
  );

-- Dumping structure for table agri_drone_360.order_payments
CREATE TABLE IF NOT EXISTS `order_payments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `amount` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `reference` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum ('PENDING', 'PAID', 'FAILED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `payment_method` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BANK_TRANSFER',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `paid_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_order_payment_reference` (`reference`),
  KEY `idx_order_payments_order` (`order_id`),
  KEY `idx_order_payments_user` (`user_id`)
) ENGINE = InnoDB AUTO_INCREMENT = 32 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.order_payments: ~31 rows (approximately)
INSERT INTO
  `order_payments` (
    `id`,
    `order_id`,
    `user_id`,
    `amount`,
    `reference`,
    `status`,
    `payment_method`,
    `metadata`,
    `created_at`,
    `paid_at`
  )
VALUES
  (
    1,
    5,
    4,
    2000000.00,
    'ORDER-5-20260922173808-2051',
    'PENDING',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 5}',
    '2026-09-22 17:38:08',
    NULL
  ),
  (
    2,
    6,
    4,
    50.00,
    'ORDER-6-20260922174422-4550',
    'PENDING',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 6}',
    '2026-09-22 17:44:22',
    NULL
  ),
  (
    3,
    7,
    4,
    1850000.00,
    'ORDER-7-20260922174548-9189',
    'PENDING',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 7}',
    '2026-09-22 17:45:48',
    NULL
  ),
  (
    4,
    8,
    3,
    2000000.00,
    'ORDER-8-20260923085427-6967',
    'PENDING',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 8}',
    '2026-09-23 08:54:27',
    NULL
  ),
  (
    5,
    9,
    3,
    5000.00,
    'ORDER-9-20260923085715-3073',
    'PENDING',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 9}',
    '2026-09-23 08:57:15',
    NULL
  ),
  (
    6,
    10,
    1,
    5000.00,
    'ORDER-10-20260924073734-3515',
    'PAID',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 10}',
    '2026-09-24 07:37:34',
    '2026-09-24 09:50:26'
  ),
  (
    7,
    11,
    3,
    5000.00,
    'ORDER-11-20260924080354-4080',
    'PAID',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 11, "expires_at": "2026-09-24 08:08:54"}',
    '2026-09-24 08:03:54',
    '2026-09-24 09:50:26'
  ),
  (
    8,
    12,
    3,
    5000.00,
    'ORDER-12-20260924081846-6241',
    'PAID',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 12, "expires_at": "2026-09-24 08:23:46"}',
    '2026-09-24 08:18:46',
    '2026-09-24 09:50:26'
  ),
  (
    9,
    13,
    3,
    5000.00,
    'ORDER-13-20260924083222-9715',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 13, "expires_at": "2026-09-24 08:37:22"}',
    '2026-09-24 08:32:22',
    NULL
  ),
  (
    10,
    14,
    3,
    5000.00,
    'ORDER-14-20260924084213-6587',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 14, "expires_at": "2026-09-24 08:47:13"}',
    '2026-09-24 08:42:13',
    NULL
  ),
  (
    11,
    15,
    3,
    5000.00,
    'ORDER-15-20260924084349-7387',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 15, "expires_at": "2026-09-24 08:48:49"}',
    '2026-09-24 08:43:49',
    NULL
  ),
  (
    12,
    16,
    3,
    5000.00,
    'ORDER-16-20260924084647-8880',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 16, "expires_at": "2026-09-24 08:51:47"}',
    '2026-09-24 08:46:47',
    NULL
  ),
  (
    13,
    17,
    3,
    5000.00,
    'ORDER-17-20260924085309-8058',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 17, "expires_at": "2026-09-24 08:58:09"}',
    '2026-09-24 08:53:09',
    NULL
  ),
  (
    14,
    18,
    3,
    5000.00,
    'ORDER-18-20260924085333-8460',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 18, "expires_at": "2026-09-24 08:58:33"}',
    '2026-09-24 08:53:33',
    NULL
  ),
  (
    15,
    19,
    3,
    5000.00,
    'ORDER-19-20260924160632-9266',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 19, "expires_at": "2026-09-24 16:11:32"}',
    '2026-09-24 09:06:32',
    NULL
  ),
  (
    16,
    20,
    3,
    5000.00,
    'ORDER-20-20260924160905-9346',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 20, "expires_at": "2026-09-24 16:14:05"}',
    '2026-09-24 09:09:05',
    NULL
  ),
  (
    17,
    21,
    3,
    5000.00,
    'ORDER-21-20260924163018-9427',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 21, "expires_at": "2026-09-24 16:35:18"}',
    '2026-09-24 09:30:18',
    NULL
  ),
  (
    18,
    22,
    4,
    10000.00,
    'ORDER-22-20260924164205-4648',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 22, "expires_at": "2026-09-24 16:47:05"}',
    '2026-09-24 09:42:05',
    NULL
  ),
  (
    19,
    23,
    4,
    5000.00,
    'ORDER-23-20260927132058-3690',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 23, "expires_at": "2026-09-27 13:25:58"}',
    '2026-09-27 06:20:58',
    NULL
  ),
  (
    20,
    27,
    4,
    5000.00,
    'ORDER-27',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 27, "expires_at": "2026-09-27 14:17:08", "checkout_url": "https://pay.payos.vn/web/8c7bb529bc5c4bafa027ce8ea149d99b", "payment_link_id": "8c7bb529bc5c4bafa027ce8ea149d99b"}',
    '2026-09-27 07:12:08',
    NULL
  ),
  (
    21,
    28,
    4,
    5000.00,
    'ORDER-28',
    'PAID',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 28, "expires_at": "2026-09-27 14:22:16", "checkout_url": "https://pay.payos.vn/web/a588c6e8d36844b4838dcafff3f198da", "payment_link_id": "a588c6e8d36844b4838dcafff3f198da"}',
    '2026-09-27 07:17:16',
    '2026-09-27 07:17:46'
  ),
  (
    22,
    29,
    3,
    5000.00,
    'ORDER-29',
    'FAILED',
    'BANK_TRANSFER',
    '{"source": "order_payment", "order_id": 29, "expires_at": "2026-09-27 14:26:28", "checkout_url": "https://pay.payos.vn/web/ce294142097a417d94888da84a8fbb19", "payment_link_id": "ce294142097a417d94888da84a8fbb19"}',
    '2026-09-27 07:21:28',
    NULL
  ),
  (
    23,
    30,
    3,
    5000.00,
    'ORDER-30',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMILS38260208QRIBFTTA5303704540450005802VN62070803A30630481FA", "currency": "VND", "order_id": 30, "expires_at": "2026-09-27 14:33:41", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/a41e70b4cf5b493c8619522e52aad575", "account_number": "VQRQAMILS3826", "payment_link_id": "a41e70b4cf5b493c8619522e52aad575", "transfer_content": "A30"}',
    '2026-09-27 07:28:41',
    '2026-09-27 07:29:27'
  ),
  (
    24,
    31,
    4,
    5000.00,
    'ORDER-31',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMILV13440208QRIBFTTA5303704540450005802VN62070803A31630485F7", "currency": "VND", "order_id": 31, "expires_at": "2026-09-27 14:52:04", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/91b1174b4054434a86726ebe922935a0", "account_number": "VQRQAMILV1344", "payment_link_id": "91b1174b4054434a86726ebe922935a0", "transfer_content": "A31"}',
    '2026-09-27 07:37:04',
    '2026-09-27 07:42:04'
  ),
  (
    25,
    32,
    3,
    5000.00,
    'ORDER-32',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMILX07440208QRIBFTTA5303704540450005802VN62070803A3263043E87", "currency": "VND", "order_id": 32, "expires_at": "2026-09-27 15:00:11", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/e845f6fe06d34b2b985df1755de879b7", "account_number": "VQRQAMILX0744", "payment_link_id": "e845f6fe06d34b2b985df1755de879b7", "transfer_content": "A32"}',
    '2026-09-27 07:45:11',
    '2026-09-27 07:45:37'
  ),
  (
    26,
    33,
    3,
    5000.00,
    'ORDER-33',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMIMD78500208QRIBFTTA5303704540450005802VN62070803A3363042F48", "currency": "VND", "order_id": 33, "expires_at": "2026-09-27 15:12:45", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/0477ae689f2a4ff9ab7be007cc711808", "account_number": "VQRQAMIMD7850", "payment_link_id": "0477ae689f2a4ff9ab7be007cc711808", "transfer_content": "A33"}',
    '2026-09-27 07:57:45',
    '2026-09-27 07:58:19'
  ),
  (
    27,
    34,
    4,
    5000.00,
    'ORDER-34',
    'FAILED',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMJMO64640208QRIBFTTA5303704540450005802VN62070803A34630402BD", "currency": "VND", "order_id": 34, "expires_at": "2026-09-29 02:08:58", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/840026cbdf5d4f08b7657fe0ca317a1f", "account_number": "VQRQAMJMO6464", "payment_link_id": "840026cbdf5d4f08b7657fe0ca317a1f", "transfer_content": "A34"}',
    '2026-09-28 18:53:58',
    NULL
  ),
  (
    28,
    35,
    4,
    5000.00,
    'ORDER-35',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMJMO66860208QRIBFTTA5303704540450005802VN62070803A356304B467", "currency": "VND", "order_id": 35, "expires_at": "2026-09-29 02:10:44", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/d7cdf525ecde46a4902366f0e6df3dbb", "account_number": "VQRQAMJMO6686", "payment_link_id": "d7cdf525ecde46a4902366f0e6df3dbb", "transfer_content": "A35"}',
    '2026-09-28 18:55:44',
    '2026-09-28 18:56:28'
  ),
  (
    29,
    36,
    3,
    5000.00,
    'ORDER-36',
    'FAILED',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKJG57800208QRIBFTTA5303704540450005802VN62070803A366304D33A", "currency": "VND", "order_id": 36, "expires_at": "2026-09-30 13:46:17", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/aae15b28cc014a99a9550ec57d1592d5", "account_number": "VQRQAMKJG5780", "payment_link_id": "aae15b28cc014a99a9550ec57d1592d5", "transfer_content": "A36"}',
    '2026-09-30 06:31:17',
    NULL
  ),
  (
    30,
    37,
    3,
    5000.00,
    'ORDER-37',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKJH43020208QRIBFTTA5303704540450005802VN62070803A3763045A6C", "currency": "VND", "order_id": 37, "expires_at": "2026-09-30 13:51:09", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/4a5bfb44b8c5491298ab5a0685ce9dd1", "account_number": "VQRQAMKJH4302", "payment_link_id": "4a5bfb44b8c5491298ab5a0685ce9dd1", "transfer_content": "A37"}',
    '2026-09-30 06:36:09',
    '2026-09-30 06:45:57'
  ),
  (
    31,
    38,
    3,
    5000.00,
    'ORDER-38',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "source": "order_payment", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKLU63480208QRIBFTTA5303704540450005802VN62070803A386304F972", "currency": "VND", "order_id": 38, "expires_at": "2026-09-30 16:49:45", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/803d31e9c2be43ef89d1ee8c0d2dacb0", "account_number": "VQRQAMKLU6348", "payment_link_id": "803d31e9c2be43ef89d1ee8c0d2dacb0", "transfer_content": "A38"}',
    '2026-09-30 09:34:45',
    '2026-09-30 09:35:14'
  );

-- Dumping structure for table agri_drone_360.products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int unsigned DEFAULT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `stock` int NOT NULL DEFAULT '0',
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum ('ACTIVE', 'INACTIVE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `is_featured` tinyint (1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_products_category` (`category_id`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 22 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.products: ~7 rows (approximately)
INSERT INTO
  `products` (
    `id`,
    `category_id`,
    `name`,
    `slug`,
    `description`,
    `price`,
    `stock`,
    `thumbnail`,
    `brand`,
    `status`,
    `is_featured`,
    `created_at`
  )
VALUES
  (
    7,
    NULL,
    'tên máy bay',
    'm---t',
    NULL,
    2000000.00,
    2,
    'uploads/products/25c0670ef8e1d4ba2ad2150b.jpg',
    'DJI',
    'ACTIVE',
    1,
    '2026-08-24 08:31:40'
  ),
  (
    16,
    6,
    'Dòng DJI Agras (DJI)',
    'may-bay-nong-nghiep-dji-agras-t50',
    'áy bay nông nghiệp DJI Agras thế hệ mới với công nghệ phun sương ly tâm tiên tiến, hệ thống radar đa hướng thông minh giúp tự động tránh vật cản, tối ưu hóa hiệu suất phun thuốc bảo vệ thực vật và rải phân bón cho các vùng đất nông nghiệp quy mô lớn.',
    300000000.00,
    2,
    'uploads/products/c8cf38298229cd811c25e30f.jpg',
    'DJI',
    'ACTIVE',
    1,
    '2026-09-29 10:22:17'
  ),
  (
    17,
    1,
    'Pin máy bay',
    'in-m-ay-bay',
    NULL,
    100000.00,
    2,
    'uploads/products/3f3fa28b39337fdb127b9af5.jpg',
    'DJI',
    'ACTIVE',
    1,
    '2026-09-30 07:19:15'
  ),
  (
    18,
    2,
    'Bộ điều khiển',
    'diu-khin',
    NULL,
    200000.00,
    4,
    'uploads/products/87686689782006fa2c83b014.jpg',
    'DJI',
    'ACTIVE',
    0,
    '2026-09-30 07:20:56'
  ),
  (
    19,
    5,
    'Động cơ và cánh quạt',
    'ng-c-v-a-c-anh-qut',
    NULL,
    689999.00,
    3,
    'uploads/products/e37e8c143eea4948cc9bee8c.jpg',
    'DJI',
    'ACTIVE',
    0,
    '2026-09-30 07:21:57'
  ),
  (
    20,
    3,
    'Khung sườn và vỏ máy bay',
    'hung-sn-v-a-v-m-ay-bay',
    NULL,
    5345332.00,
    3,
    'uploads/products/45b7473553f9c2f7938dc569.jpg',
    'DJI',
    'ACTIVE',
    0,
    '2026-09-30 07:23:17'
  ),
  (
    21,
    1,
    'Trạm sạc thông minh',
    'rm-sc-th-ong-minh',
    NULL,
    5000.00,
    3,
    'uploads/products/43b333a68358f813a5651fca.jpg',
    'DJI',
    'ACTIVE',
    0,
    '2026-09-30 07:24:01'
  );

-- Dumping structure for table agri_drone_360.service_messages
CREATE TABLE IF NOT EXISTS `service_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `request_id` int unsigned NOT NULL,
  `sender_id` int unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_messages_request` (`request_id`),
  KEY `fk_messages_sender` (`sender_id`),
  CONSTRAINT `fk_messages_request` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_messages_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 8 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.service_messages: ~3 rows (approximately)
INSERT INTO
  `service_messages` (
    `id`,
    `request_id`,
    `sender_id`,
    `message`,
    `created_at`
  )
VALUES
  (5, 6, 1, 'tới chưa', '2026-08-21 03:09:50'),
  (6, 6, 4, 'dã tới', '2026-08-21 03:13:12'),
  (7, 22, 4, 'dã tới', '2026-09-22 07:52:05');

-- Dumping structure for table agri_drone_360.service_payments
CREATE TABLE IF NOT EXISTS `service_payments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `request_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `technician_id` int unsigned NOT NULL,
  `amount` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `payos_order_code` bigint unsigned NOT NULL,
  `payment_link_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `checkout_url` text COLLATE utf8mb4_unicode_ci,
  `status` enum ('PENDING', 'PAID', 'FAILED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `paid_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_service_payments_payos_order_code` (`payos_order_code`),
  KEY `idx_service_payments_request` (`request_id`),
  KEY `idx_service_payments_customer` (`customer_id`),
  KEY `idx_service_payments_technician` (`technician_id`)
) ENGINE = InnoDB AUTO_INCREMENT = 5 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.service_payments: ~4 rows (approximately)
INSERT INTO
  `service_payments` (
    `id`,
    `request_id`,
    `customer_id`,
    `technician_id`,
    `amount`,
    `payos_order_code`,
    `payment_link_id`,
    `checkout_url`,
    `status`,
    `metadata`,
    `created_at`,
    `paid_at`
  )
VALUES
  (
    1,
    27,
    3,
    1,
    250000.00,
    2007247638,
    '40c8a269a6304708b010ec836933664e',
    'https://pay.payos.vn/web/40c8a269a6304708b010ec836933664e',
    'PAID',
    '{"bin": "970422", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMIMS58060208QRIBFTTA530370454062500005802VN62130809S072476386304D67B", "expired_at": 1790498788, "description": "S07247638", "account_name": "TRUONG MINH KHA", "account_number": "VQRQAMIMS5806"}',
    '2026-09-27 08:31:30',
    '2026-09-27 08:32:30'
  ),
  (
    2,
    28,
    3,
    1,
    2000.00,
    1607868763,
    '60a935b5ac6c4a4d98b1030054bb1055',
    'https://pay.payos.vn/web/60a935b5ac6c4a4d98b1030054bb1055',
    'PAID',
    '{"bin": "970422", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMIMV19140208QRIBFTTA5303704540420005802VN62130809S0786876363045F13", "expired_at": 1790499386, "description": "S07868763", "account_name": "TRUONG MINH KHA", "account_number": "VQRQAMIMV1914"}',
    '2026-09-27 08:41:27',
    '2026-09-29 18:25:07'
  ),
  (
    3,
    30,
    3,
    1,
    2000.00,
    1580046270,
    'e1766dd29fae41b7963b8bd297631731',
    'https://pay.payos.vn/web/e1766dd29fae41b7963b8bd297631731',
    'PAID',
    '{"bin": "970422", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKJF37800208QRIBFTTA5303704540420005802VN62130809S800462706304F0DF", "expired_at": 1790751026, "description": "S80046270", "account_name": "TRUONG MINH KHA", "account_number": "VQRQAMKJF3780"}',
    '2026-09-30 06:35:28',
    '2026-09-30 08:57:37'
  ),
  (
    4,
    31,
    3,
    1,
    5000.00,
    1870334138,
    'e958f4f279f64ae1b20f2dd8b934c403',
    'https://pay.payos.vn/web/e958f4f279f64ae1b20f2dd8b934c403',
    'PENDING',
    '{"bin": "970422", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKLW50640208QRIBFTTA5303704540450005802VN62130809S703341386304522B", "expired_at": 1790762142, "description": "S70334138", "account_name": "TRUONG MINH KHA", "account_number": "VQRQAMKLW5064"}',
    '2026-09-30 09:40:44',
    NULL
  );

-- Dumping structure for table agri_drone_360.service_requests
CREATE TABLE IF NOT EXISTS `service_requests` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int unsigned NOT NULL,
  `technician_id` int unsigned NOT NULL,
  `service_type` enum ('ONLINE', 'AT_STORE', 'AT_HOME') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AT_HOME',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10, 7) NOT NULL,
  `longitude` decimal(10, 7) NOT NULL,
  `note` text COLLATE utf8mb4_unicode_ci,
  `drone_model` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `problem_description` text COLLATE utf8mb4_unicode_ci,
  `diagnostic_media` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimated_cost` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `completion_total` decimal(14, 2) DEFAULT NULL,
  `completion_fee` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `additional_cost` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `completion_note` text COLLATE utf8mb4_unicode_ci,
  `payment_method` enum ('CASH', 'BANK_TRANSFER') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'CASH',
  `payment_status` enum ('UNPAID', 'PENDING', 'PAID') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UNPAID',
  `status` enum (
    'PENDING',
    'ACCEPTED',
    'EN_ROUTE',
    'ARRIVED',
    'INSPECTING',
    'COMPLETED',
    'AWAITING_CUSTOMER_APPROVAL',
    'PAYMENT_PENDING',
    'PAYMENT_RECEIVED',
    'CANCELLED'
  ) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `customer_approval` enum ('PENDING', 'APPROVED', 'REJECTED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `customer_approval_status` enum ('PENDING', 'APPROVED', 'REJECTED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `rejection_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_payment_method` enum ('CASH', 'BANK_TRANSFER') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `final_payment_amount` decimal(14, 2) DEFAULT NULL,
  `payment_received_at` timestamp NULL DEFAULT NULL,
  `customer_distance_km` decimal(8, 2) DEFAULT NULL,
  `eta_minutes` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_requests_tech_status` (`technician_id`, `status`),
  KEY `idx_requests_customer` (`customer_id`),
  CONSTRAINT `fk_requests_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_requests_technician` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 32 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.service_requests: ~25 rows (approximately)
INSERT INTO
  `service_requests` (
    `id`,
    `customer_id`,
    `technician_id`,
    `service_type`,
    `address`,
    `latitude`,
    `longitude`,
    `note`,
    `drone_model`,
    `problem_description`,
    `diagnostic_media`,
    `estimated_cost`,
    `completion_total`,
    `completion_fee`,
    `additional_cost`,
    `completion_note`,
    `payment_method`,
    `payment_status`,
    `status`,
    `customer_approval`,
    `customer_approval_status`,
    `rejection_reason`,
    `final_payment_method`,
    `final_payment_amount`,
    `payment_received_at`,
    `customer_distance_km`,
    `eta_minutes`,
    `created_at`,
    `updated_at`
  )
VALUES
  (
    6,
    1,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    NULL,
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'COMPLETED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-21 03:09:30',
    '2026-08-21 03:13:00'
  ),
  (
    7,
    1,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    NULL,
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'COMPLETED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-21 03:11:56',
    '2026-09-21 09:21:12'
  ),
  (
    8,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    NULL,
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'COMPLETED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-21 19:58:51',
    '2026-09-21 09:20:50'
  ),
  (
    9,
    3,
    1,
    'ONLINE',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'tôi bận việc gia đình',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'CANCELLED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-21 20:06:37',
    '2026-08-21 21:33:01'
  ),
  (
    10,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'ryddtuujd',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'COMPLETED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-21 20:15:09',
    '2026-09-19 19:37:49'
  ),
  (
    11,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'tôi bận việc gia đình',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'CANCELLED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-21 20:23:04',
    '2026-08-21 20:40:43'
  ),
  (
    12,
    1,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'tôi bận việc gia đình',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'CANCELLED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-21 20:34:24',
    '2026-08-21 20:40:34'
  ),
  (
    13,
    3,
    3,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'sửa lại máy phun',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PENDING',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    11822.86,
    20268,
    '2026-08-25 01:51:10',
    '2026-08-25 01:51:10'
  ),
  (
    14,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'sửa lại máy phun',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'COMPLETED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-08-25 02:30:00',
    '2026-08-25 02:30:56'
  ),
  (
    15,
    3,
    7,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'sửa lại máy phun',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PENDING',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    11822.86,
    20268,
    '2026-09-09 01:07:55',
    '2026-09-09 01:07:55'
  ),
  (
    16,
    3,
    8,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    'sửa lại máy phun',
    NULL,
    NULL,
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'COMPLETED',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    11822.86,
    20268,
    '2026-09-09 01:10:18',
    '2026-09-09 01:11:27'
  ),
  (
    18,
    3,
    8,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    NULL,
    'Agras T50',
    'thyhth',
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'BANK_TRANSFER',
    'UNPAID',
    'PENDING',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-09-19 19:36:07',
    '2026-09-19 19:36:07'
  ),
  (
    19,
    3,
    8,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    NULL,
    'Agras T50',
    'ưgrgeg',
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'BANK_TRANSFER',
    'UNPAID',
    'PENDING',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    44.55,
    77,
    '2026-09-19 19:36:24',
    '2026-09-19 19:36:24'
  ),
  (
    20,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    NULL,
    'Agras T50',
    'ểgreg',
    NULL,
    250000.00,
    250000.00,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'CASH',
    250000.00,
    '2026-09-21 09:42:10',
    44.55,
    77,
    '2026-09-21 09:22:22',
    '2026-09-21 09:42:10'
  ),
  (
    21,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    NULL,
    'Agras T50',
    'ewfwfwe',
    NULL,
    250000.00,
    250000.00,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'BANK_TRANSFER',
    250000.00,
    '2026-09-22 07:34:03',
    44.55,
    77,
    '2026-09-21 09:42:36',
    '2026-09-22 07:34:03'
  ),
  (
    22,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    '4444',
    'Agras T40',
    'gnnhnmmh',
    NULL,
    250000.00,
    300000.00,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'CASH',
    300000.00,
    '2026-09-22 08:32:23',
    44.55,
    77,
    '2026-09-22 07:51:41',
    '2026-09-22 08:32:23'
  ),
  (
    23,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.8231000,
    106.6297000,
    '4444',
    'Agras T40',
    '3r4wye',
    NULL,
    250000.00,
    250000.00,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'CASH',
    250000.00,
    '2026-09-23 06:24:33',
    44.55,
    77,
    '2026-09-23 06:22:17',
    '2026-09-23 06:24:33'
  ),
  (
    24,
    3,
    8,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.7751827,
    106.6347809,
    '4444',
    'Agras T40',
    'sddfdb',
    NULL,
    0.00,
    NULL,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PENDING',
    'PENDING',
    'PENDING',
    NULL,
    NULL,
    NULL,
    NULL,
    43.70,
    75,
    '2026-09-23 08:02:28',
    '2026-09-23 08:02:28'
  ),
  (
    25,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.7751827,
    106.6347809,
    '4444',
    'Agras T30',
    'ểgrgrr',
    NULL,
    250000.00,
    250000.00,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'CASH',
    250000.00,
    '2026-09-23 08:04:00',
    43.70,
    75,
    '2026-09-23 08:02:53',
    '2026-09-23 08:04:00'
  ),
  (
    26,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.7751827,
    106.6347809,
    '4444',
    'Agras T50',
    'ffsfd',
    NULL,
    250000.00,
    250000.00,
    0.00,
    0.00,
    NULL,
    'CASH',
    'UNPAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'CASH',
    250000.00,
    '2026-09-23 09:01:09',
    43.70,
    75,
    '2026-09-23 08:59:51',
    '2026-09-23 09:01:09'
  ),
  (
    27,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.7751827,
    106.6347809,
    '4444',
    'Agras T30',
    '33333',
    NULL,
    250000.00,
    250000.00,
    0.00,
    0.00,
    NULL,
    'BANK_TRANSFER',
    'PAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'BANK_TRANSFER',
    250000.00,
    '2026-09-27 08:32:30',
    43.70,
    75,
    '2026-09-27 08:12:43',
    '2026-09-27 08:32:30'
  ),
  (
    28,
    3,
    1,
    'AT_HOME',
    '31 trịnh đình thảo',
    10.7751827,
    106.6347809,
    '4444',
    'Agras T40',
    'hth',
    NULL,
    250000.00,
    2000.00,
    0.00,
    0.00,
    NULL,
    'BANK_TRANSFER',
    'PAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'BANK_TRANSFER',
    2000.00,
    '2026-09-29 18:25:07',
    43.70,
    75,
    '2026-09-27 08:33:51',
    '2026-09-29 18:25:07'
  ),
  (
    29,
    3,
    1,
    'AT_HOME',
    'Trịnh Đình Trọng, Phú Trung, Tân Phú, Hồ Chí Minh',
    10.7753790,
    106.6427730,
    NULL,
    'DJI Mavic 3M',
    'ẻgrehg',
    NULL,
    250000.00,
    5000.00,
    0.00,
    0.00,
    'cgcjg',
    'CASH',
    'UNPAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'CASH',
    5000.00,
    '2026-09-29 18:30:11',
    0.87,
    5,
    '2026-09-29 18:27:21',
    '2026-09-29 18:30:11'
  ),
  (
    30,
    3,
    1,
    'AT_HOME',
    '312/10 Hẻm 4 Trịnh Đình Thảo, Hòa Thạnh, Tân Phú, Hồ Chí Minh',
    10.7748410,
    106.6341990,
    'trỷu',
    'Agras T40',
    'tỷt',
    NULL,
    250000.00,
    2000.00,
    0.00,
    0.00,
    NULL,
    'BANK_TRANSFER',
    'PAID',
    'PAYMENT_RECEIVED',
    'PENDING',
    'APPROVED',
    NULL,
    'BANK_TRANSFER',
    2000.00,
    '2026-09-30 08:57:37',
    0.07,
    5,
    '2026-09-30 06:33:07',
    '2026-09-30 08:57:37'
  ),
  (
    31,
    3,
    1,
    'AT_HOME',
    '312/10 Hẻm 4 Trịnh Đình Thảo, Hòa Thạnh, Tân Phú, Hồ Chí Minh',
    10.7748950,
    106.6341110,
    'chủ ruộng a',
    'Agras T40',
    'hhh',
    NULL,
    250000.00,
    5000.00,
    0.00,
    0.00,
    NULL,
    'BANK_TRANSFER',
    'PENDING',
    'PAYMENT_PENDING',
    'PENDING',
    'APPROVED',
    NULL,
    NULL,
    NULL,
    NULL,
    0.08,
    5,
    '2026-09-30 09:38:03',
    '2026-09-30 09:40:44'
  );

-- Dumping structure for table agri_drone_360.site_settings
CREATE TABLE IF NOT EXISTS `site_settings` (
  `setting_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_key`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.site_settings: ~4 rows (approximately)
INSERT INTO
  `site_settings` (`setting_key`, `setting_value`, `updated_at`)
VALUES
  (
    'consultation_threshold',
    '2000000',
    '2026-09-14 07:32:55'
  ),
  (
    'logo',
    'uploads/site/logo-a9b9908146b6d2f5.png',
    '2026-09-29 10:07:31'
  ),
  ('primary_color', '#0ab835', '2026-08-21 21:28:20'),
  (
    'secondary_color',
    '#ffffff',
    '2026-08-21 21:28:43'
  );

-- Dumping structure for table agri_drone_360.stores
CREATE TABLE IF NOT EXISTS `stores` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10, 7) DEFAULT NULL,
  `longitude` decimal(10, 7) DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` decimal(2, 1) NOT NULL DEFAULT '0.0',
  `opening_time` time DEFAULT NULL,
  `closing_time` time DEFAULT NULL,
  `status` enum ('ACTIVE', 'INACTIVE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.stores: ~0 rows (approximately)
-- Dumping structure for table agri_drone_360.technicians
CREATE TABLE IF NOT EXISTS `technicians` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `experience` text COLLATE utf8mb4_unicode_ci,
  `specialization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `area` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `store_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10, 7) DEFAULT NULL,
  `longitude` decimal(10, 7) DEFAULT NULL,
  `rating` decimal(2, 1) NOT NULL DEFAULT '0.0',
  `completed_jobs` int NOT NULL DEFAULT '0',
  `service_fee` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `wallet_balance` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `accumulated_balance` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `admin_commission_earned` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `is_available` tinyint (1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  CONSTRAINT `fk_technicians_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 9 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.technicians: ~7 rows (approximately)
INSERT INTO
  `technicians` (
    `id`,
    `user_id`,
    `experience`,
    `specialization`,
    `area`,
    `store_address`,
    `latitude`,
    `longitude`,
    `rating`,
    `completed_jobs`,
    `service_fee`,
    `wallet_balance`,
    `accumulated_balance`,
    `admin_commission_earned`,
    `is_available`
  )
VALUES
  (
    1,
    4,
    NULL,
    'Bom phun · Agras T40/T50',
    'Long An',
    'H12A 30 Trịnh Đình Thảo, Khu Phố 4, Tân Phú, Hồ Chí Minh',
    10.7746324,
    106.6348083,
    4.9,
    0,
    250000.00,
    204200.00,
    1794000.00,
    261800.00,
    1
  ),
  (
    3,
    7,
    NULL,
    'Kỹ thuật viên mới',
    'Chưa cập nhật',
    NULL,
    10.6956000,
    106.2431000,
    0.0,
    0,
    0.00,
    0.00,
    0.00,
    0.00,
    1
  ),
  (
    4,
    9,
    NULL,
    'Kỹ thuật viên mới',
    'Chưa cập nhật',
    NULL,
    10.6956000,
    106.2431000,
    0.0,
    0,
    0.00,
    0.00,
    0.00,
    0.00,
    1
  ),
  (
    5,
    10,
    NULL,
    'Kỹ thuật viên mới',
    'Chưa cập nhật',
    NULL,
    10.6956000,
    106.2431000,
    0.0,
    0,
    0.00,
    0.00,
    0.00,
    0.00,
    1
  ),
  (
    6,
    11,
    NULL,
    'Kỹ thuật viên mới',
    'Chưa cập nhật',
    NULL,
    10.6956000,
    106.2431000,
    0.0,
    0,
    0.00,
    0.00,
    0.00,
    0.00,
    1
  ),
  (
    7,
    12,
    NULL,
    'Kỹ thuật viên mới',
    'Chưa cập nhật',
    NULL,
    10.6956000,
    106.2431000,
    0.0,
    0,
    0.00,
    0.00,
    0.00,
    0.00,
    1
  ),
  (
    8,
    13,
    NULL,
    'Kỹ thuật viên mới',
    'Chưa cập nhật',
    NULL,
    10.6956000,
    106.2431000,
    0.0,
    0,
    0.00,
    0.00,
    0.00,
    0.00,
    1
  );

-- Dumping structure for table agri_drone_360.technician_live_locations
CREATE TABLE IF NOT EXISTS `technician_live_locations` (
  `request_id` int unsigned NOT NULL,
  `technician_id` int unsigned NOT NULL,
  `latitude` decimal(10, 7) NOT NULL,
  `longitude` decimal(10, 7) NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`request_id`),
  KEY `fk_live_location_technician` (`technician_id`),
  CONSTRAINT `fk_live_location_request` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_live_location_technician` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.technician_live_locations: ~3 rows (approximately)
INSERT INTO
  `technician_live_locations` (
    `request_id`,
    `technician_id`,
    `latitude`,
    `longitude`,
    `updated_at`
  )
VALUES
  (
    29,
    1,
    10.7746094,
    106.6348315,
    '2026-09-30 01:28:45'
  ),
  (
    30,
    1,
    10.7748520,
    106.6341909,
    '2026-09-30 13:33:56'
  ),
  (
    31,
    1,
    10.7748956,
    106.6341257,
    '2026-09-30 16:38:44'
  );

-- Dumping structure for table agri_drone_360.technician_reviews
CREATE TABLE IF NOT EXISTS `technician_reviews` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `request_id` int unsigned NOT NULL,
  `customer_id` int unsigned NOT NULL,
  `technician_id` int unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_id` (`request_id`),
  KEY `fk_reviews_customer` (`customer_id`),
  KEY `fk_reviews_technician` (`technician_id`),
  CONSTRAINT `fk_reviews_customer` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_request` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_technician` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 8 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.technician_reviews: ~3 rows (approximately)
INSERT INTO
  `technician_reviews` (
    `id`,
    `request_id`,
    `customer_id`,
    `technician_id`,
    `rating`,
    `comment`,
    `created_at`
  )
VALUES
  (
    3,
    6,
    1,
    1,
    5,
    'nhiệt tình, vui vẻ, sữa chữa đúng yêu cầu của tôi',
    '2026-08-21 03:14:21'
  ),
  (
    4,
    14,
    3,
    1,
    5,
    'có tâm trong nghề',
    '2026-08-25 02:31:56'
  ),
  (5, 16, 3, 8, 3, 'tốt', '2026-09-09 01:12:44');

-- Dumping structure for table agri_drone_360.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum ('CUSTOMER', 'TECHNICIAN', 'ADMIN') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'CUSTOMER',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum ('ACTIVE', 'INACTIVE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `fullname` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT (now ()),
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `Column 14` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_status` (`status`)
) ENGINE = InnoDB AUTO_INCREMENT = 14 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.users: ~12 rows (approximately)
INSERT INTO
  `users` (
    `id`,
    `name`,
    `username`,
    `email`,
    `password`,
    `phone`,
    `address`,
    `role`,
    `avatar`,
    `status`,
    `fullname`,
    `created_at`,
    `updated_at`,
    `Column 14`
  )
VALUES
  (
    1,
    'AGRI DRONE Admin',
    '',
    'admin@agridrone.local',
    '$2y$10$3DSZ8BtKI4u58KBS8gPKuOHpmjtdANedYnniLnaxNf8DRbMqOS3k.',
    NULL,
    NULL,
    'ADMIN',
    NULL,
    'ACTIVE',
    '',
    '2026-08-20 13:47:45',
    '2026-08-21 02:59:15',
    NULL
  ),
  (
    3,
    'Kha Kha',
    '',
    'uytindu@gmail.com',
    '$2y$10$NZ7mlqjVW7xXYkufHvZyiu9mu1Z0dnFM/9wMchoF7Dwa/tFVP4LDK',
    '0329671337',
    NULL,
    'CUSTOMER',
    'uploads/avatars/d74a76a236eb4fd319bb1fe5a8bcef95.png',
    'ACTIVE',
    'Kha Kha',
    '2026-08-20 13:56:22',
    '2026-09-27 08:09:13',
    NULL
  ),
  (
    4,
    'Nguyen Minh Quan',
    'technician',
    'technician@agridrone.local',
    '$2y$10$s5Kgm88ml2I.ZmEGG7N7FOy0IBh9wJY.ti5rHSTppWiA2crPWcOAG',
    '0329671337',
    NULL,
    'TECHNICIAN',
    NULL,
    'ACTIVE',
    'Nguyen Minh Quan',
    '2026-08-20 14:39:58',
    '2026-09-28 18:53:47',
    NULL
  ),
  (
    5,
    'Trương Minh Khatraa',
    'uytind8u',
    'uytind8u@gmail.com',
    '$2y$10$3W/qot9Br9NKZbWH0cKljOkzfIoUv0euzvca3LdS9mtbwpSoCBwPC',
    '0329671337',
    NULL,
    'CUSTOMER',
    NULL,
    'ACTIVE',
    'Trương Minh Khatraa',
    '2026-08-21 21:30:45',
    '2026-08-21 21:30:45',
    NULL
  ),
  (
    6,
    '3rgegergerg',
    'uytintrgtdu',
    'uytintrgtdu@gmail.com',
    '$2y$10$f0cY9/L8/IUOGqNyCUJ.Ben9W/4FmD62bKFSpPOc6LxhZywY4ceh2',
    '3335656633',
    NULL,
    'CUSTOMER',
    NULL,
    'ACTIVE',
    '3rgegergerg',
    '2026-08-23 19:55:45',
    '2026-08-23 19:55:45',
    NULL
  ),
  (
    7,
    'Kha Kha32',
    'uytidewfndu',
    'uytidewfndu@gmail.com',
    '$2y$10$JTZQnD1BUFhmH8KLxg0Qeu9bjH1UI.SvC1CgTCyWqPvrSDrherSE2',
    '0329671334',
    NULL,
    'TECHNICIAN',
    NULL,
    'ACTIVE',
    'Kha Kha32',
    '2026-08-24 07:40:46',
    '2026-08-24 07:40:46',
    NULL
  ),
  (
    8,
    'Kha Krgeha32',
    'uytidefgewfndu',
    'uytidefgewfndu@gmail.com',
    '$2y$10$LO0G.ZraEPFWSTEaMGUzQOF/Ob3P2r8JymMMruRwPgdYcYeGQcgnO',
    '0329671323',
    NULL,
    'CUSTOMER',
    NULL,
    'ACTIVE',
    'Kha Krgeha32',
    '2026-08-24 07:43:44',
    '2026-08-24 07:43:44',
    NULL
  ),
  (
    9,
    'ken',
    'uytidefgewfnffdu',
    'uytidefgewfnffdu@gmail.com',
    '$2y$10$UMf46GQIovI8DhLi07QIQOaK4ILIty9fw9oUAtocUkmGXuPJmKvLu',
    '0329671321',
    NULL,
    'TECHNICIAN',
    NULL,
    'ACTIVE',
    'ken',
    '2026-09-09 01:04:29',
    '2026-09-09 01:04:29',
    NULL
  ),
  (
    10,
    'tho1',
    'uytidedddfgewfnffdu',
    'uytidedddfgewfnffdu@gmail.com',
    '$2y$10$cRJPafujcwjAEfSGKEObuerAWG3XMXLWBo1bZL647Ww5isD79mdRW',
    '0329631321',
    NULL,
    'TECHNICIAN',
    NULL,
    'ACTIVE',
    'tho1',
    '2026-09-09 01:05:26',
    '2026-09-09 01:05:26',
    NULL
  ),
  (
    11,
    'tho',
    'uytie3ededddfgewfnffdu',
    'uytie3ededddfgewfnffdu@gmail.com',
    '$2y$10$w0zf1MCy4U6m8GhEbdMZdOgZfqdf3e5lJhtrG.236C2SUFS8TF9m2',
    '0329631321',
    NULL,
    'TECHNICIAN',
    NULL,
    'ACTIVE',
    'tho',
    '2026-09-09 01:06:22',
    '2026-09-09 01:06:22',
    NULL
  ),
  (
    12,
    'tho2',
    'uytindudnfown',
    'uytindudnfown@gmail.com',
    '$2y$10$U.zHkQNFU6/pP3QKxdw8H.A2if.xleO8wIIlPScu2K/l8.At5ZGHK',
    '3335656644',
    NULL,
    'TECHNICIAN',
    NULL,
    'ACTIVE',
    'tho2',
    '2026-09-09 01:07:12',
    '2026-09-09 01:07:12',
    NULL
  ),
  (
    13,
    'tho3',
    'uytindu3',
    'uytindu3@gmail.com',
    '$2y$10$V98me7QcqIM/4J.s843.BeKPqN1zAQZL6fAGKLdTYseVvydcLHszO',
    '0328321432',
    NULL,
    'TECHNICIAN',
    NULL,
    'ACTIVE',
    'tho3',
    '2026-09-09 01:09:11',
    '2026-09-09 01:09:11',
    NULL
  );

-- Dumping structure for table agri_drone_360.vouchers
CREATE TABLE IF NOT EXISTS `vouchers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` enum ('PERCENT', 'AMOUNT') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(14, 2) NOT NULL,
  `category_id` int unsigned DEFAULT NULL,
  `starts_at` date NOT NULL,
  `expires_at` date NOT NULL,
  `status` enum ('ACTIVE', 'INACTIVE') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `fk_vouchers_category` (`category_id`),
  CONSTRAINT `fk_vouchers_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 2 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.vouchers: ~1 rows (approximately)
INSERT INTO
  `vouchers` (
    `id`,
    `code`,
    `discount_type`,
    `discount_value`,
    `category_id`,
    `starts_at`,
    `expires_at`,
    `status`,
    `created_at`
  )
VALUES
  (
    1,
    'MINHKHA',
    'PERCENT',
    10.00,
    NULL,
    '2026-08-21',
    '2026-08-23',
    'ACTIVE',
    '2026-08-21 21:20:17'
  );

-- Dumping structure for table agri_drone_360.wallet_topups
CREATE TABLE IF NOT EXISTS `wallet_topups` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `technician_id` int unsigned DEFAULT NULL,
  `amount` decimal(14, 2) NOT NULL DEFAULT '0.00',
  `reference` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum ('PENDING', 'PAID', 'FAILED') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `payment_method` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BANK_TRANSFER',
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `paid_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_wallet_topups_user` (`user_id`),
  KEY `idx_wallet_topups_reference` (`reference`)
) ENGINE = InnoDB AUTO_INCREMENT = 27 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Dumping data for table agri_drone_360.wallet_topups: ~26 rows (approximately)
INSERT INTO
  `wallet_topups` (
    `id`,
    `user_id`,
    `technician_id`,
    `amount`,
    `reference`,
    `status`,
    `payment_method`,
    `metadata`,
    `created_at`,
    `paid_at`
  )
VALUES
  (
    1,
    4,
    1,
    1000000.00,
    'TOPUP-1-20260922173917-5188',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 1000000, "source": "technician_topup"}',
    '2026-09-22 17:39:17',
    NULL
  ),
  (
    2,
    4,
    1,
    20000.00,
    'TOPUP-1-20260922174154-5586',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 20000, "source": "technician_topup"}',
    '2026-09-22 17:41:54',
    NULL
  ),
  (
    3,
    4,
    1,
    2000.00,
    'TOPUP-1-20260922174653-1342',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup"}',
    '2026-09-22 17:46:53',
    NULL
  ),
  (
    4,
    4,
    1,
    2000.00,
    'TOPUP-1-20260922175202-6276',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup"}',
    '2026-09-22 17:52:02',
    NULL
  ),
  (
    5,
    4,
    1,
    2000.00,
    'TOPUP-1-20260922175553-3112',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup"}',
    '2026-09-22 17:55:53',
    NULL
  ),
  (
    6,
    4,
    1,
    3000.00,
    'TOPUP-1-20260922180052-3034',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 3000, "source": "technician_topup"}',
    '2026-09-22 18:00:52',
    NULL
  ),
  (
    7,
    4,
    1,
    3000.00,
    'TOPUP-1-20260922180154-1994',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 3000, "source": "technician_topup"}',
    '2026-09-22 18:01:54',
    NULL
  ),
  (
    8,
    4,
    1,
    20000.00,
    'TOPUP-1-20260922180702-7799',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 20000, "source": "technician_topup"}',
    '2026-09-22 18:07:02',
    NULL
  ),
  (
    9,
    4,
    1,
    30000.00,
    'TOPUP-1-20260922180954-5836',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 30000, "source": "technician_topup"}',
    '2026-09-22 18:09:54',
    NULL
  ),
  (
    10,
    4,
    1,
    2000.00,
    'TOPUP-1-20260922181503-6322',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup"}',
    '2026-09-22 18:15:03',
    NULL
  ),
  (
    11,
    4,
    1,
    2000.00,
    'TOPUP-1-20260922182059-8626',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup"}',
    '2026-09-22 18:20:59',
    NULL
  ),
  (
    12,
    4,
    1,
    2000.00,
    'TOPUP-1-20260922183229-9963',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup"}',
    '2026-09-22 18:32:29',
    NULL
  ),
  (
    13,
    4,
    1,
    29000.00,
    'TOPUP-1-20260923061721-9451',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 29000, "source": "technician_topup"}',
    '2026-09-23 06:17:21',
    NULL
  ),
  (
    14,
    4,
    1,
    3000.00,
    'TOPUP-1-20260923061855-9251',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 3000, "source": "technician_topup"}',
    '2026-09-23 06:18:55',
    NULL
  ),
  (
    15,
    4,
    1,
    3000.00,
    'TOPUP-1-20260924063945-8876',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 3000, "source": "technician_topup"}',
    '2026-09-24 06:39:45',
    NULL
  ),
  (
    16,
    4,
    1,
    5000.00,
    'TOPUP-1-20260924164528-4939',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 5000, "source": "technician_topup"}',
    '2026-09-24 09:45:28',
    NULL
  ),
  (
    17,
    4,
    1,
    20000.00,
    'TOPUP-1-20260927131804-6527',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 20000, "source": "technician_topup"}',
    '2026-09-27 06:18:04',
    NULL
  ),
  (
    18,
    4,
    1,
    2000.00,
    'TOPUP-18',
    'PAID',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup", "checkout_url": "https://pay.payos.vn/web/b90568cdd5e841028bee7351e6a482a2", "payment_link_id": "b90568cdd5e841028bee7351e6a482a2"}',
    '2026-09-27 07:07:06',
    '2026-09-27 07:07:56'
  ),
  (
    19,
    4,
    1,
    2000.00,
    'TOPUP-19',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup", "checkout_url": "https://pay.payos.vn/web/65cca6dd8c8d4acfbb4b93f18928bbc4", "payment_link_id": "65cca6dd8c8d4acfbb4b93f18928bbc4"}',
    '2026-09-27 07:30:58',
    NULL
  ),
  (
    20,
    4,
    1,
    2000.00,
    'TOPUP-20',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup", "checkout_url": "https://pay.payos.vn/web/0eedd076d5524861abbe628088a80229", "payment_link_id": "0eedd076d5524861abbe628088a80229"}',
    '2026-09-27 07:36:09',
    NULL
  ),
  (
    21,
    4,
    1,
    2000.00,
    'TOPUP-21',
    'PENDING',
    'BANK_TRANSFER',
    '{"amount": 2000, "source": "technician_topup", "checkout_url": "https://pay.payos.vn/web/28362fa38ebb40bcbcdc9397da40755a", "payment_link_id": "28362fa38ebb40bcbcdc9397da40755a"}',
    '2026-09-27 07:36:26',
    NULL
  ),
  (
    22,
    4,
    1,
    2000.00,
    'TOPUP-22',
    'PAID',
    'BANK_TRANSFER',
    '{"bin": "970422", "amount": 2000, "source": "technician_topup", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMILW66940208QRIBFTTA5303704540420005802VN62070803T226304DAE9", "expires_at": 1790495848, "order_code": 1000000022, "description": "T22", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/2a5395e75233408496dc36b19e87c997", "account_number": "VQRQAMILW6694", "payment_link_id": "2a5395e75233408496dc36b19e87c997"}',
    '2026-09-27 07:42:28',
    '2026-09-27 07:42:59'
  ),
  (
    23,
    4,
    1,
    4000.00,
    'TOPUP-23',
    'PENDING',
    'BANK_TRANSFER',
    '{"bin": "970422", "amount": 4000, "source": "technician_topup", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKLK31540208QRIBFTTA5303704540440005802VN62070803T2363047824", "expires_at": 1790760394, "order_code": 1000000023, "description": "T23", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/7ccbad1575b94fb29b1b4a3f2aa9ca9d", "account_number": "VQRQAMKLK3154", "payment_link_id": "7ccbad1575b94fb29b1b4a3f2aa9ca9d"}',
    '2026-09-30 09:11:34',
    NULL
  ),
  (
    24,
    4,
    1,
    4000.00,
    'TOPUP-24',
    'PENDING',
    'BANK_TRANSFER',
    '{"bin": "970422", "amount": 4000, "source": "technician_topup", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKLK32240208QRIBFTTA5303704540440005802VN62070803T246304AC27", "expires_at": 1790760396, "order_code": 1000000024, "description": "T24", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/4d54667bdae949649e7262af1abb6a52", "account_number": "VQRQAMKLK3224", "payment_link_id": "4d54667bdae949649e7262af1abb6a52"}',
    '2026-09-30 09:11:36',
    NULL
  ),
  (
    25,
    4,
    1,
    4000.00,
    'TOPUP-25',
    'PENDING',
    'BANK_TRANSFER',
    '{"bin": "970422", "amount": 4000, "source": "technician_topup", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKLK33120208QRIBFTTA5303704540440005802VN62070803T256304CBA4", "expires_at": 1790760398, "order_code": 1000000025, "description": "T25", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/6b1c0fc6c0fd4001bfffdcb1580096d4", "account_number": "VQRQAMKLK3312", "payment_link_id": "6b1c0fc6c0fd4001bfffdcb1580096d4"}',
    '2026-09-30 09:11:38',
    NULL
  ),
  (
    26,
    4,
    1,
    4000.00,
    'TOPUP-26',
    'PENDING',
    'BANK_TRANSFER',
    '{"bin": "970422", "amount": 4000, "source": "technician_topup", "qr_code": "00020101021238570010A000000727012700069704220113VQRQAMKLI15760208QRIBFTTA5303704540440005802VN62070803T266304EDC2", "expires_at": 1790760399, "order_code": 1000000026, "description": "T26", "account_name": "TRUONG MINH KHA", "checkout_url": "https://pay.payos.vn/web/84e3f9da26344e1fb7950d20d747ca70", "account_number": "VQRQAMKLI1576", "payment_link_id": "84e3f9da26344e1fb7950d20d747ca70"}',
    '2026-09-30 09:11:39',
    NULL
  );

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;

/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;

/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
