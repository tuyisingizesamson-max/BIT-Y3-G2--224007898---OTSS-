CREATE DATABASE IF NOT EXISTS onlinetailoringservicesystem
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE onlinetailoringservicesystem;

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'tailor', 'customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- A tailor/customer profile uses its corresponding role account's user_id as its primary key.
CREATE TABLE IF NOT EXISTS tailors (
    tailor_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    specialization VARCHAR(120) NOT NULL,
    user_id INT UNSIGNED NULL,
    CONSTRAINT uq_tailors_user_id UNIQUE (user_id),
    CONSTRAINT fk_tailors_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS customers (
    customer_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    measurements TEXT NULL,
    user_id INT UNSIGNED NULL,
    CONSTRAINT uq_customers_user_id UNIQUE (user_id),
    CONSTRAINT fk_customers_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id INT UNSIGNED NOT NULL,
    tailor_id INT UNSIGNED NULL,
    garment_type VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NULL,
    due_date DATE NOT NULL,
    status ENUM(
        'Pending',
        'Assigned',
        'In Progress',
        'Completed',
        'Delivered',
        'Cancelled'
    ) NOT NULL DEFAULT 'Pending',
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_orders_tailor FOREIGN KEY (tailor_id)
        REFERENCES tailors(tailor_id) ON DELETE RESTRICT ON UPDATE CASCADE,
    INDEX idx_orders_customer (customer_id),
    INDEX idx_orders_tailor_status (tailor_id, status),
    INDEX idx_orders_due_status (due_date, status)
) ENGINE=InnoDB;
