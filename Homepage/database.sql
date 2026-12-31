CREATE DATABASE IF NOT EXISTS travelgo 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travelgo;
CREATE TABLE IF NOT EXISTS tourists (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL, 
  email VARCHAR(254) NOT NULL,
  age INT NULL,
  dob DATE NULL,
  gender VARCHAR(10) NOT NULL DEFAULT '',
  destination VARCHAR(50) NOT NULL DEFAULT '', 
  travel_type VARCHAR(20) NOT NULL DEFAULT '',
  travel_date DATE NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  contact_name VARCHAR(100) NOT NULL DEFAULT '',
  relationship VARCHAR(20) NOT NULL DEFAULT '',
  phone VARCHAR(11) NOT NULL DEFAULT '',
  role VARCHAR(10) NOT NULL DEFAULT 'tourist'
);
INSERT IGNORE INTO tourists (name,email,username,password_hash,role) VALUES
('Administrator','admin@example.com','admin','$2y$12$Dm6V33y50Mle6Ju20SFqCOZyiBTKkI9v4574WyeoEpd.HRzpz9uG6','admin');

CREATE TABLE IF NOT EXISTS tourist_addresses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tourist_id INT NOT NULL UNIQUE,
  address VARCHAR(200) NOT NULL,
  city VARCHAR(50) NOT NULL,
  country VARCHAR(50) NOT NULL,
  FOREIGN KEY (tourist_id) REFERENCES tourists(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS travel_preferences (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tourist_id INT NOT NULL UNIQUE,
  hotel_type VARCHAR(20) NOT NULL,
  transport_type VARCHAR(20) NOT NULL,
  budget INT NOT NULL,
  FOREIGN KEY (tourist_id) REFERENCES tourists(id) ON DELETE CASCADE
);
