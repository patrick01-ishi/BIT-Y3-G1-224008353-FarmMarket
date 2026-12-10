-- Run ONLY if you already imported an older schema and want to keep your data.
USE farm_market;
CREATE TABLE IF NOT EXISTS payments (
  payment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id INT UNSIGNED NOT NULL UNIQUE,
  method ENUM('MTN MoMo','Airtel Money','Card (simulated)') NOT NULL,
  payer_phone VARCHAR(20) NULL,
  amount DECIMAL(12,2) NOT NULL,
  reference VARCHAR(30) NOT NULL UNIQUE,
  status ENUM('Paid','Refunded') NOT NULL DEFAULT 'Paid',
  paid_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
