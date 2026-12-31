CREATE DATABASE IF NOT EXISTS travelgo
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travelgo;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    UNIQUE (email, phone, full_name)
);

CREATE TABLE IF NOT EXISTS hotels (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL,
    description VARCHAR(255) NOT NULL,
    facilities VARCHAR(255) NOT NULL,
    image VARCHAR(500) NOT NULL,
    added_by INT NOT NULL,
    FOREIGN KEY (added_by) REFERENCES admins(id)
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    hotel_id INT NOT NULL,
    room_type VARCHAR(20) NOT NULL,
    checkin DATE NOT NULL,
    checkout DATE NOT NULL,
    adults INT NOT NULL,
    children INT NOT NULL DEFAULT 0,
    payment VARCHAR(10) NOT NULL,
    requests VARCHAR(1200) NOT NULL DEFAULT '',
    total INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id),
    FOREIGN KEY (hotel_id) REFERENCES hotels(id)
);

-- Demo admin: admin / admin123 (same hash as the class example)
INSERT IGNORE INTO admins (id, username, password_hash) VALUES
(1, 'admin', '$2y$12$Dm6V33y50Mle6Ju20SFqCOZyiBTKkI9v4574WyeoEpd.HRzpz9uG6');

INSERT IGNORE INTO hotels (slug, name, city, description, facilities, image, added_by) VALUES
('ocean-breeze', 'Ocean Breeze Resort', 'Cox''s Bazar', 'Beachfront resort with sea-view rooms.', 'Free Wi-Fi, Swimming pool, Breakfast included', 'https://www.hilton.com/im/en/SHAWSCI/27654241/yu-garden-2.jpg?impolicy=crop&cw=6336&ch=6336&gravity=NorthWest&xposition=0&yposition=1584&rh=2880&rw=2880', 1),
('green-hill', 'Green Hill Lodge', 'Sylhet', 'Quiet lodge surrounded by tea gardens.', 'Free Wi-Fi, Parking, Garden restaurant', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRAWz2pEe9oNcShuyg0hT-5D4hHisEixBQZlEJoDGByhh7ede9xyOSDzxA&s=10', 1),
('city-central', 'City Central Hotel', 'Dhaka', 'Business hotel close to the airport and city centre.', 'Free Wi-Fi, Gym, 24-hour reception', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmvYB3II0sODSF0b90FKuSiBSZ6TbtZWG3etzvLqyuX_e-7sUJkHRT3Qs&s=10', 1),
('sea-pearl', 'Sea Pearl Inn', 'Kuakata', 'Stay near the beach for sunrise and sunset views.', 'Free Wi-Fi, Parking, Seafood restaurant', 'assets/images/sea-pearl.jpg', 1),
('tea-valley', 'Tea Valley Retreat', 'Sreemangal', 'Cottages beside the tea estates.', 'Free Wi-Fi, Bicycle hire, Breakfast included', 'assets/images/tea-valley.jpg', 1),
('sundarban', 'Sundarban Gateway Hotel', 'Khulna', 'A convenient base for mangrove tours.', 'Free Wi-Fi, Tour desk, Parking', 'assets/images/sundarban.jpg', 1),
('hill-view', 'Hill View Resort', 'Bandarban', 'Hilltop rooms with wide valley views.', 'Parking, Garden restaurant, Tour desk', 'assets/images/hill-view.jpg', 1),
('lake-side', 'Lake Side Cottage', 'Rangamati', 'Peaceful cottages close to Kaptai Lake.', 'Free Wi-Fi, Boat hire, Breakfast included', 'assets/images/lake-side.jpg', 1),
('padma-inn', 'Padma River Inn', 'Rajshahi', 'Comfortable rooms near the river bank.', 'Free Wi-Fi, Gym, Parking', 'assets/images/Grand-view.jpg', 1);

-- Admin login and room types (safe to run more than once)
USE travelgo;

ALTER TABLE admins ADD COLUMN IF NOT EXISTS section VARCHAR(20) NOT NULL DEFAULT 'hotel';

CREATE TABLE IF NOT EXISTS room_types (
    room_key VARCHAR(20) PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    beds VARCHAR(50) NOT NULL,
    max_guests INT NOT NULL,
    price INT NOT NULL,
    facilities VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO room_types VALUES
('standard', 'Standard', '1 double', 2, 3000, 'Wi-Fi, fan, TV'),
('deluxe', 'Deluxe', '1 king', 3, 5500, 'Wi-Fi, AC, TV, balcony'),
('family', 'Family suite', '2 double', 5, 9000, 'Wi-Fi, AC, TV, living area');

-- One demo account per member, password: admin123
INSERT IGNORE INTO admins (username, password_hash, section)
SELECT m.username, a.password_hash, m.section FROM admins a,
 (SELECT 'transport' AS username, 'transport' AS section
  UNION SELECT 'member3', 'page3' UNION SELECT 'member4', 'page4') m
WHERE a.username = 'admin';

UPDATE hotels
SET image = 'assets/images/Grand-view.jpg'
WHERE slug = 'padma-inn'
AND image = 'assets/images/padma-inn.svg';
