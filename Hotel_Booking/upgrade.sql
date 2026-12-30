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
