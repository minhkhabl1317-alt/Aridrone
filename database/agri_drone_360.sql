CREATE DATABASE IF NOT EXISTS agri_drone_360 CHARACTER
SET
  utf8mb4 COLLATE utf8mb4_unicode_ci;

USE agri_drone_360;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(30) NULL,
  address VARCHAR(255) NULL,
  role ENUM ('CUSTOMER', 'TECHNICIAN', 'ADMIN') NOT NULL DEFAULT 'CUSTOMER',
  avatar VARCHAR(255) NULL,
  status ENUM ('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_users_role (role),
  INDEX idx_users_status (status)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  status ENUM ('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NULL,
  name VARCHAR(180) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  description TEXT NULL,
  price DECIMAL(14, 2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  thumbnail VARCHAR(255) NULL,
  brand VARCHAR(100) NULL,
  status ENUM ('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  is_featured TINYINT (1) NOT NULL DEFAULT 0,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS technicians (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  experience TEXT NULL,
  specialization VARCHAR(255) NULL,
  area VARCHAR(150) NULL,
  store_address VARCHAR(255) NULL,
  latitude DECIMAL(10, 7) NULL,
  longitude DECIMAL(10, 7) NULL,
  rating DECIMAL(2, 1) NOT NULL DEFAULT 0,
  completed_jobs INT NOT NULL DEFAULT 0,
  service_fee DECIMAL(14, 2) NOT NULL DEFAULT 0,
  wallet_balance DECIMAL(14, 2) NOT NULL DEFAULT 0,
  accumulated_balance DECIMAL(14, 2) NOT NULL DEFAULT 0,
  admin_commission_earned DECIMAL(14, 2) NOT NULL DEFAULT 0,
  is_available TINYINT (1) NOT NULL DEFAULT 1,
  CONSTRAINT fk_technicians_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS stores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL,
  address VARCHAR(255) NOT NULL,
  latitude DECIMAL(10, 7) NULL,
  longitude DECIMAL(10, 7) NULL,
  phone VARCHAR(30) NULL,
  rating DECIMAL(2, 1) NOT NULL DEFAULT 0,
  opening_time TIME NULL,
  closing_time TIME NULL,
  status ENUM ('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE'
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  technician_id INT UNSIGNED NULL,
  service_type ENUM ('SELF_INSTALL', 'WITH_TECHNICIAN') NOT NULL DEFAULT 'SELF_INSTALL',
  subtotal DECIMAL(14, 2) NOT NULL DEFAULT 0,
  service_fee DECIMAL(14, 2) NOT NULL DEFAULT 0,
  shipping_fee DECIMAL(14, 2) NOT NULL DEFAULT 0,
  total DECIMAL(14, 2) NOT NULL DEFAULT 0,
  address VARCHAR(255) NULL,
  note TEXT NULL,
  status VARCHAR(40) NOT NULL DEFAULT 'PENDING',
  payment_status VARCHAR(40) NOT NULL DEFAULT 'UNPAID',
  voucher_code VARCHAR(50) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_orders_technician FOREIGN KEY (technician_id) REFERENCES technicians (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NULL,
  product_name VARCHAR(180) NOT NULL,
  price DECIMAL(14, 2) NOT NULL DEFAULT 0,
  quantity INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS drone_profiles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  model VARCHAR(120) NOT NULL,
  serial_number VARCHAR(120) NULL,
  flight_hours DECIMAL(10, 1) NOT NULL DEFAULT 0,
  sprayed_area DECIMAL(10, 1) NOT NULL DEFAULT 0,
  last_maintenance_hours DECIMAL(10, 1) NOT NULL DEFAULT 0,
  last_maintenance_area DECIMAL(10, 1) NOT NULL DEFAULT 0,
  last_maintenance_at DATETIME NULL,
  health_status ENUM ('SAFE', 'REMINDER', 'DUE') NOT NULL DEFAULT 'SAFE',
  status VARCHAR(40) NOT NULL DEFAULT 'ACTIVE',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_drones_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS diagnosis_sessions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NULL,
  drone_id INT UNSIGNED NULL,
  symptoms TEXT NOT NULL,
  result TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_diagnosis_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL,
  CONSTRAINT fk_diagnosis_drone FOREIGN KEY (drone_id) REFERENCES drone_profiles (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS service_requests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id INT UNSIGNED NOT NULL,
  technician_id INT UNSIGNED NOT NULL,
  service_type ENUM ('ONLINE', 'AT_STORE', 'AT_HOME') NOT NULL DEFAULT 'AT_HOME',
  address VARCHAR(255) NOT NULL,
  latitude DECIMAL(10, 7) NOT NULL,
  longitude DECIMAL(10, 7) NOT NULL,
  note TEXT NULL,
  drone_model VARCHAR(120) NULL,
  problem_description TEXT NULL,
  diagnostic_media VARCHAR(255) NULL,
  estimated_cost DECIMAL(14, 2) NOT NULL DEFAULT 0,
  completion_total DECIMAL(14, 2) NULL,
  completion_fee DECIMAL(14, 2) NOT NULL DEFAULT 0,
  additional_cost DECIMAL(14, 2) NOT NULL DEFAULT 0,
  completion_note TEXT NULL,
  payment_method ENUM ('CASH', 'BANK_TRANSFER') NOT NULL DEFAULT 'CASH',
  payment_status ENUM ('UNPAID', 'PENDING', 'PAID') NOT NULL DEFAULT 'UNPAID',
  status ENUM (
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
  ) NOT NULL DEFAULT 'PENDING',
  customer_approval ENUM ('PENDING', 'APPROVED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
  customer_approval_status ENUM ('PENDING', 'APPROVED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
  rejection_reason VARCHAR(255) NULL,
  final_payment_method ENUM ('CASH', 'BANK_TRANSFER') NULL,
  final_payment_amount DECIMAL(14, 2) NULL,
  payment_received_at TIMESTAMP NULL,
  customer_distance_km DECIMAL(8, 2) NULL,
  eta_minutes INT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_requests_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_requests_technician FOREIGN KEY (technician_id) REFERENCES technicians (id) ON DELETE CASCADE,
  INDEX idx_requests_tech_status (technician_id, status),
  INDEX idx_requests_customer (customer_id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS technician_live_locations (
  request_id INT UNSIGNED PRIMARY KEY,
  technician_id INT UNSIGNED NOT NULL,
  latitude DECIMAL(10, 7) NOT NULL,
  longitude DECIMAL(10, 7) NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT fk_live_location_request FOREIGN KEY (request_id) REFERENCES service_requests (id) ON DELETE CASCADE,
  CONSTRAINT fk_live_location_technician FOREIGN KEY (technician_id) REFERENCES technicians (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS service_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_id INT UNSIGNED NOT NULL,
  sender_id INT UNSIGNED NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_messages_request FOREIGN KEY (request_id) REFERENCES service_requests (id) ON DELETE CASCADE,
  CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS technician_reviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_id INT UNSIGNED NOT NULL UNIQUE,
  customer_id INT UNSIGNED NOT NULL,
  technician_id INT UNSIGNED NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  comment TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_reviews_request FOREIGN KEY (request_id) REFERENCES service_requests (id) ON DELETE CASCADE,
  CONSTRAINT fk_reviews_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_reviews_technician FOREIGN KEY (technician_id) REFERENCES technicians (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT (1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  INDEX idx_notifications_user (user_id, created_at)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS vouchers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,
  discount_type ENUM ('PERCENT', 'AMOUNT') NOT NULL,
  discount_value DECIMAL(14, 2) NOT NULL,
  category_id INT UNSIGNED NULL,
  starts_at DATE NOT NULL,
  expires_at DATE NOT NULL,
  status ENUM ('ACTIVE', 'INACTIVE') NOT NULL DEFAULT 'ACTIVE',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vouchers_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS site_settings (
  setting_key VARCHAR(80) PRIMARY KEY,
  setting_value TEXT NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB;

INSERT INTO
  site_settings (setting_key, setting_value)
VALUES
  ('consultation_threshold', '2000000') ON DUPLICATE KEY
UPDATE setting_key = setting_key;

CREATE TABLE IF NOT EXISTS consultation_requests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id INT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NULL,
  product_name VARCHAR(180) NULL,
  consultation_type ENUM ('ONLINE', 'AT_STORE', 'ON_SITE') NOT NULL DEFAULT 'ONLINE',
  contact_channel ENUM ('ZALO', 'PHONE') NULL,
  contact_value VARCHAR(20) NULL,
  requested_date DATE NULL,
  requested_time TIME NULL,
  region VARCHAR(255) NOT NULL,
  farm_area VARCHAR(100) NULL,
  crop_type VARCHAR(150) NULL,
  purpose VARCHAR(255) NULL,
  budget DECIMAL(14, 2) NOT NULL DEFAULT 0,
  note TEXT NULL,
  status ENUM (
    'PENDING',
    'CONFIRMED',
    'CONSULTING',
    'QUOTED',
    'CLOSED',
    'CANCELLED'
  ) NOT NULL DEFAULT 'PENDING',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_consultations_customer FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_consultations_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE SET NULL,
  INDEX idx_consultations_status (status),
  INDEX idx_consultations_customer (customer_id)
) ENGINE = InnoDB;

CREATE TABLE IF NOT EXISTS community_posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  message VARCHAR(1000) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_community_post_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  INDEX idx_community_posts_date (created_at)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS community_comments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  post_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  message VARCHAR(500) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_community_comment_post FOREIGN KEY (post_id) REFERENCES community_posts (id) ON DELETE CASCADE,
  CONSTRAINT fk_community_comment_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
  INDEX idx_community_comments_post (post_id, created_at)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS community_likes (
  post_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (post_id, user_id),
  CONSTRAINT fk_community_like_post FOREIGN KEY (post_id) REFERENCES community_posts (id) ON DELETE CASCADE,
  CONSTRAINT fk_community_like_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

INSERT INTO
  categories (name, slug)
VALUES
  ('Pin & nguồn', 'pin-nguon'),
  ('Motor', 'motor'),
  ('Bơm & vòi phun', 'bom-voi-phun'),
  ('GPS & cảm biến', 'gps-cam-bien'),
  ('Cánh quạt', 'canh-quat') ON DUPLICATE KEY
UPDATE name =
VALUES
  (name);

INSERT INTO
  products (
    category_id,
    name,
    slug,
    description,
    price,
    stock,
    brand,
    status
  )
SELECT
  c.id,
  'Agras T40 Smart Battery',
  'agras-t40-smart-battery',
  'Pin thông minh tương thích DJI Agras T40.',
  28500000,
  8,
  'DJI',
  'ACTIVE'
FROM
  categories c
WHERE
  c.slug = 'pin-nguon' ON DUPLICATE KEY
UPDATE name =
VALUES
  (name),
  price =
VALUES
  (price),
  stock =
VALUES
  (stock),
  status =
VALUES
  (status);

INSERT INTO
  products (
    category_id,
    name,
    slug,
    description,
    price,
    stock,
    brand,
    status
  )
SELECT
  c.id,
  'Bơm phun áp suất cao P40',
  'bom-phun-ap-suat-cao-p40',
  'Bơm phun áp suất cao cho hệ thống Agras.',
  4200000,
  12,
  'AGRI 360',
  'ACTIVE'
FROM
  categories c
WHERE
  c.slug = 'bom-voi-phun' ON DUPLICATE KEY
UPDATE name =
VALUES
  (name),
  price =
VALUES
  (price),
  stock =
VALUES
  (stock),
  status =
VALUES
  (status);

INSERT INTO
  products (
    category_id,
    name,
    slug,
    description,
    price,
    stock,
    brand,
    status
  )
SELECT
  c.id,
  'Bộ cánh quạt Carbon 40 inch',
  'bo-canh-quat-carbon-40',
  'Bộ cánh quạt carbon thay thế cho drone nông nghiệp.',
  1850000,
  5,
  'AGRI 360',
  'ACTIVE'
FROM
  categories c
WHERE
  c.slug = 'canh-quat' ON DUPLICATE KEY
UPDATE name =
VALUES
  (name),
  price =
VALUES
  (price),
  stock =
VALUES
  (stock),
  status =
VALUES
  (status);
