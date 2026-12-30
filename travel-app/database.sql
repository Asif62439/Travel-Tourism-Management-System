CREATE DATABASE IF NOT EXISTS travelgo
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE travelgo;

-- Tour module tables; existing hotel tables are not modified.
CREATE TABLE IF NOT EXISTS tour_packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    region VARCHAR(20) NOT NULL,
    duration VARCHAR(80) NOT NULL,
    price INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    included VARCHAR(255) NOT NULL,
    itinerary TEXT NOT NULL,
    image VARCHAR(100) NOT NULL,
    image_alt VARCHAR(150) NOT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tour_bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    package_id INT NOT NULL,
    traveler VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    email VARCHAR(190) NOT NULL,
    special_request VARCHAR(1200) NOT NULL DEFAULT '',
    travel_date DATE NOT NULL,
    guests TINYINT UNSIGNED NOT NULL,
    payment VARCHAR(12) NOT NULL,
    unit_price INT UNSIGNED NOT NULL,
    total INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    booked_package_title VARCHAR(150) NOT NULL DEFAULT '',
    receipt_code CHAR(32) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL,
    UNIQUE KEY uq_tour_booking_receipt_code (receipt_code),
    FOREIGN KEY (package_id) REFERENCES tour_packages(id)
) ENGINE=InnoDB;

-- New passport pictures are stored in a private folder; only the filename
-- is saved here. The old image column is retained for existing bookings.
-- This additional table is safe to import on an existing tour database.
CREATE TABLE IF NOT EXISTS tour_documents (
    booking_id INT PRIMARY KEY,
    document_type VARCHAR(10) NOT NULL,
    document_number VARCHAR(17) NOT NULL DEFAULT '',
    issuing_country CHAR(2) NOT NULL DEFAULT '',
    mime_type VARCHAR(30) NOT NULL,
    file_name VARCHAR(100) NOT NULL DEFAULT '',
    document_image MEDIUMBLOB NULL,
    FOREIGN KEY (booking_id) REFERENCES tour_bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Upgrade earlier XAMPP/MariaDB copies without dropping any existing records.
-- Existing bookings retain NULL until they are edited or a new PDF is requested.
ALTER TABLE tour_bookings
    ADD COLUMN IF NOT EXISTS receipt_code CHAR(32) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL;
ALTER TABLE tour_bookings
    ADD UNIQUE INDEX IF NOT EXISTS uq_tour_booking_receipt_code (receipt_code);

ALTER TABLE tour_documents
    ADD COLUMN IF NOT EXISTS document_number VARCHAR(17) NOT NULL DEFAULT '' AFTER document_type;
ALTER TABLE tour_documents
    ADD COLUMN IF NOT EXISTS issuing_country CHAR(2) NOT NULL DEFAULT '' AFTER document_number;
ALTER TABLE tour_documents
    ADD COLUMN IF NOT EXISTS file_name VARCHAR(100) NOT NULL DEFAULT '' AFTER mime_type;
-- Allow new rows to omit the legacy image; never discard existing image data.
ALTER TABLE tour_documents MODIFY COLUMN document_image MEDIUMBLOB NULL;

INSERT IGNORE INTO tour_packages
(slug, name, region, duration, price, title, included, itinerary, image, image_alt) VALUES
('coxs-bazar', 'Cox’s Bazar', 'bangladesh', '3 days · 2 nights · Beach', 4500, 'Cox’s Bazar Beach Escape', 'Hotel, breakfast and local sightseeing', 'Hotel check-in and sunset at Laboni Beach.
Visit Inani and Himchari along Marine Drive.
Breakfast, time for shopping and departure.', 'cox-bazar.jpeg', 'Cox’s Bazar beach'),
('sundarbans', 'Sundarbans', 'bangladesh', '3 days · 2 nights · Wildlife', 7800, 'Sundarbans Wildlife Cruise', 'Boat cabin, meals and guided excursions', 'Depart from Khulna and cruise into the mangroves.
Explore the forest trails with a local guide.
Take the morning river cruise back to Khulna.', 'sundarbans.jpeg', 'A boat on a mangrove creek in the Sundarbans'),
('sajek', 'Sajek Valley', 'bangladesh', '2 days · 1 night · Hills', 6200, 'Sajek Valley Getaway', 'Cottage, breakfast and local transport', 'Travel to Sajek and watch sunset from the valley.
Visit a viewpoint before returning.', 'sajek.jpeg', 'Clouds over the hills in Sajek Valley'),
('sreemangal', 'Sreemangal', 'bangladesh', '2 days · 1 night · Nature', 3900, 'Sreemangal Tea Trails', 'Hotel, breakfast and a guided walk', 'Visit tea gardens and a local tea shop.
Visit Lawachara before departure.', 'srimangal.jpg', 'Tea garden in Sreemangal'),
('kathmandu', 'Kathmandu', 'international', '4 days · 3 nights · Heritage', 36500, 'Kathmandu Heritage Break', 'Hotel, breakfast and airport transfers', 'Airport transfer and hotel check-in.
Visit Durbar Square and Boudhanath.
Visit a Himalayan viewpoint in Nagarkot.
Transfer to the airport.', 'boudha.jpg', 'Boudhanath Stupa in Kathmandu'),
('bangkok', 'Bangkok', 'international', '4 days · 3 nights · Heritage', 42500, 'Bangkok City Break', 'Hotel, breakfast and guided city tour', 'Hotel check-in and riverside walk.
Visit Wat Arun and explore the old city.
Explore local markets or plan a free day.
Hotel checkout and departure.', 'bangkok.jpg', 'Wat Arun temple in Bangkok');

-- Version 21 package management (safe on existing databases).

ALTER TABLE tour_packages
    ADD COLUMN IF NOT EXISTS active TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE tour_bookings
    ADD COLUMN IF NOT EXISTS booked_package_title VARCHAR(150) NOT NULL DEFAULT '';

-- Remember the title already used by each old booking, before admins edit packages.
UPDATE tour_bookings b JOIN tour_packages p ON b.package_id = p.id
SET b.booked_package_title = p.title
WHERE b.booked_package_title = '';

-- A separate login for the tour package administrator (not the hotel admin).
CREATE TABLE IF NOT EXISTS tour_admins (
    id TINYINT UNSIGNED PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    recovery_hash VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL
) ENGINE=InnoDB;

-- Version 24: existing admin accounts receive a recovery code at next login.
ALTER TABLE tour_admins
    ADD COLUMN IF NOT EXISTS recovery_hash VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin DEFAULT NULL;
