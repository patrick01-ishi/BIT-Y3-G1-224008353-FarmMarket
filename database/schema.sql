-- Online Farm Produce Marketplace (Reg 224008353) - schema (3NF)
CREATE DATABASE IF NOT EXISTS farm_market CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE farm_market;

DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS produce;
DROP TABLE IF EXISTS farmers;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','farmer','buyer') NOT NULL DEFAULT 'buyer',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE farmers (
  farmer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  location VARCHAR(120) NOT NULL,
  user_id INT UNSIGNED NOT NULL UNIQUE,
  CONSTRAINT fk_farmers_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE produce (
  produce_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  farmer_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  quantity_kg DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (quantity_kg >= 0),
  price_per_kg DECIMAL(10,2) NOT NULL CHECK (price_per_kg > 0),
  available TINYINT(1) NOT NULL DEFAULT 1,
  image_path VARCHAR(255) NULL,            -- e.g. uploads/produce/<random>.jpg
  CONSTRAINT fk_produce_farmer FOREIGN KEY (farmer_id) REFERENCES farmers(farmer_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE orders (
  order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  produce_id INT UNSIGNED NOT NULL,
  buyer_id INT UNSIGNED NOT NULL,
  quantity_kg DECIMAL(10,2) NOT NULL CHECK (quantity_kg > 0),
  total DECIMAL(12,2) NOT NULL,           -- price snapshot: quantity_kg * price_per_kg at order time
  status ENUM('Pending','Confirmed','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_orders_produce FOREIGN KEY (produce_id) REFERENCES produce(produce_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_orders_buyer FOREIGN KEY (buyer_id) REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Proof of payment: one payment per order (UNIQUE order_id). Simulated: no real money moves, no card data is stored.
CREATE TABLE payments (
  payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL UNIQUE,
  method ENUM('MTN MoMo','Airtel Money','Card (simulated)') NOT NULL,
  payer_phone VARCHAR(20) NULL,           -- mobile-money number; NULL for card
  amount DECIMAL(12,2) NOT NULL,          -- copy of orders.total at payment time (the receipt amount)
  reference VARCHAR(30) NOT NULL UNIQUE,  -- receipt number, e.g. FM-20261208-3F9A1C
  status ENUM('Paid','Refunded') NOT NULL DEFAULT 'Paid',
  paid_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE INDEX idx_produce_name ON produce(name);
CREATE INDEX idx_orders_buyer ON orders(buyer_id);
