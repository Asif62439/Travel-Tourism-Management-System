CREATE DATABASE IF NOT EXISTS travelgo
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travelgo;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    password_hash VARCHAR(255) NOT NULL
    
);

CREATE TABLE IF NOT EXISTS transport_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    transport_type VARCHAR(10) NOT NULL,
    transport_class VARCHAR(20) NOT NULL,
    from_city VARCHAR(30) NOT NULL,
    to_city VARCHAR(30) NOT NULL,
    travel_date DATE NOT NULL,
    passengers INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    nationality VARCHAR(20) NOT NULL,
    nid VARCHAR(10) NOT NULL,
    payment VARCHAR(10) NOT NULL,
    comment VARCHAR(500) NOT NULL DEFAULT '',
    photo VARCHAR(100) NOT NULL DEFAULT '',
    UNIQUE (nid, travel_date),
    FOREIGN KEY (user_id) REFERENCES users(id)
);
