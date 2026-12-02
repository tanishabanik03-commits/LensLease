-- LensLease database schema
-- In phpMyAdmin, select Import and import this file, OR paste its contents in SQL.
CREATE DATABASE IF NOT EXISTS lenslease_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lenslease_db;

CREATE TABLE IF NOT EXISTS users (
 user_id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL DEFAULT '',
 username VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('user','admin') NOT NULL DEFAULT 'user',
 registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS equipment (
 equipment_id INT AUTO_INCREMENT PRIMARY KEY,
 equipment_name VARCHAR(150) NOT NULL,
 category VARCHAR(100) NOT NULL,
 description TEXT,
 price_per_day DECIMAL(10,2) NOT NULL,
 availability ENUM('Available','Unavailable') NOT NULL DEFAULT 'Available',
 specifications TEXT,
 image VARCHAR(255),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS wishlists (
 wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 equipment_id INT NOT NULL,
 date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY unique_user_equipment (user_id,equipment_id),
 CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
 CONSTRAINT fk_wishlist_equipment FOREIGN KEY (equipment_id) REFERENCES equipment(equipment_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
 booking_id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 equipment_id INT NOT NULL,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 rental_days INT NOT NULL,
 total_amount DECIMAL(10,2) NOT NULL,
 booking_status ENUM('Pending','Approved','Rejected','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
 booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE RESTRICT,
 CONSTRAINT fk_booking_equipment FOREIGN KEY (equipment_id) REFERENCES equipment(equipment_id) ON DELETE RESTRICT,
 INDEX idx_booking_equipment_dates_status (equipment_id, booking_status, start_date, end_date),
 INDEX idx_booking_user_date (user_id, booking_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
 message_id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 phone VARCHAR(20),
 subject VARCHAR(200) NOT NULL,
 message TEXT NOT NULL,
 submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS login_logs (
 log_id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_login_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- No sample equipment is inserted. The inventory starts empty.
-- Admin adds products from Admin > Add Equipment.
