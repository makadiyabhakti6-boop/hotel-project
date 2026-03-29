-- Database for Villa Florence website
-- Import this file in phpMyAdmin (XAMPP) to create the schema.

CREATE DATABASE IF NOT EXISTS `hotel_website`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `hotel_website`;

-- Table: bookings (room bookings / stay requests)
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `room_type` VARCHAR(50) DEFAULT NULL,
  `arrival` DATE NOT NULL,
  `departure` DATE NOT NULL,
  `guests` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `notes` TEXT NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: restaurant_reservations (restaurant-only bookings)
CREATE TABLE IF NOT EXISTS `restaurant_reservations` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `reservation_date` DATE NOT NULL,
  `reservation_time` TIME NOT NULL,
  `guests` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: rooms (configurable room types shown on the site)
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `description` TEXT NULL,
  `price_per_night` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `size_sqm` INT UNSIGNED DEFAULT NULL,
  `capacity` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `image_key` VARCHAR(20) DEFAULT '1',
  `image_url` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: menu_items (restaurant dishes)
CREATE TABLE IF NOT EXISTS `menu_items` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `description` TEXT NULL,
  `category` VARCHAR(60) DEFAULT NULL,
  `price` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed sample rooms
INSERT INTO `rooms` (`name`, `description`, `price_per_night`, `size_sqm`, `capacity`, `image_key`, `image_url`)
VALUES
  ('Deluxe Room', 'Perfect for solo travelers and couples, with a plush queen bed and city view.', 89.00, 25, 2, '1', NULL),
  ('Executive Suite', 'Spacious suite with separate living area, ideal for business or longer stays.', 149.00, 40, 3, '2', NULL),
  ('Presidential Suite', 'Our finest suite with panoramic views, dining area, and private lounge.', 299.00, 70, 4, '3', NULL);

-- Seed sample menu items
INSERT INTO `menu_items` (`name`, `description`, `category`, `price`)
VALUES
  ('Seared Sea Bass', 'Citrus beurre blanc · fennel · charred lemon', 'Signature', 32.00),
  ('Charcoal-Grilled Tenderloin', 'Smoked jus · truffle mash · roasted garlic', 'Signature', 38.00),
  ('Wild Mushroom Risotto', 'Porcini · parmesan crisp · herb oil', 'Signature', 24.00),
  ('Garden Citrus Salad', 'Blood orange · goat cheese · toasted almonds', 'Signature', 18.00),
  ('Chocolate Hazelnut Sphere', 'Salted caramel · praline · vanilla cream', 'Dessert', 16.00),
  ('Chef''s Tasting Menu', 'Five seasonal courses with optional wine pairing', 'Tasting', 79.00);


