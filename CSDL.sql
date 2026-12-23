-- DEPRECATED: The application schema is database/agri_drone_360.sql.
-- Do not import this legacy file; it does not contain the columns used by Product.php.
-- 1. Bảng products
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `price` DECIMAL(12, 2) DEFAULT 0,
  `description` TEXT NULL,
  `status` VARCHAR(50) DEFAULT 'active',
  `is_featured` TINYINT (1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- 2. Bảng technicians
CREATE TABLE IF NOT EXISTS `technicians` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NULL,
  `fullname` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NULL,
  `specialty` VARCHAR(100) NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- 3. Bảng service_requests
CREATE TABLE IF NOT EXISTS `service_requests` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `device_name` VARCHAR(255) NOT NULL,
  `issue_description` TEXT NOT NULL,
  `status` VARCHAR(50) DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- 4. Bảng diagnoses
CREATE TABLE IF NOT EXISTS `diagnoses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `service_request_id` INT NOT NULL,
  `technician_id` INT NULL,
  `diagnosis_detail` TEXT NOT NULL,
  `repair_cost` DECIMAL(12, 2) DEFAULT 0,
  `status` VARCHAR(50) DEFAULT 'diagnosed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- 5. Bảng orders (đơn hàng)
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `total` DECIMAL(12, 2) DEFAULT 0,
  `status` VARCHAR(50) DEFAULT 'pending',
  `technician_id` INT NULL,
  `cancellation_reason` TEXT NULL,
  `cancelled_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
