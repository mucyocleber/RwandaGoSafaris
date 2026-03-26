-- Tourism Management System - Hotel Rooms & Pricing Migration
-- Purpose: Add star rating to hotels, introduce room-level pricing, room amenities, multiple room images,
--          optional seasonal pricing, and normalized hotel booking table.
-- Engine: MySQL 8.0+ recommended (uses IF NOT EXISTS on columns). For older MySQL, remove IF NOT EXISTS.
-- Charset: utf8mb4

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Ensure parent table can be referenced by FKs
-- Convert tblhotels to InnoDB and align primary key type to UNSIGNED
-- If your tblhotels.id is already INT UNSIGNED and engine InnoDB, these will be no-ops.
ALTER TABLE `tblhotels` ENGINE=InnoDB;
ALTER TABLE `tblhotels` MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT;

-- 1) Extend tblhotels with star rating and descriptive fields
ALTER TABLE `tblhotels`
  ADD COLUMN IF NOT EXISTS `StarRating` TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0-5 stars' AFTER `HotelLocation`,
  ADD COLUMN IF NOT EXISTS `Summary` VARCHAR(255) NULL AFTER `StarRating`,
  ADD COLUMN IF NOT EXISTS `Description` TEXT NULL AFTER `Summary`,
  ADD COLUMN IF NOT EXISTS `DefaultImage` VARCHAR(255) NULL AFTER `Description`,
  ADD COLUMN IF NOT EXISTS `CreatedAt` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `DefaultImage`,
  ADD COLUMN IF NOT EXISTS `UpdatedAt` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `CreatedAt`;

-- 2) Create tblhotelrooms - room level (type) with per-night base pricing
CREATE TABLE IF NOT EXISTS `tblhotelrooms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelId` INT UNSIGNED NOT NULL,
  `RoomTypeName` VARCHAR(100) NOT NULL,
  `BedType` VARCHAR(50) NULL,
  `MaxGuests` TINYINT UNSIGNED NOT NULL DEFAULT 2,
  `BasePricePerNight` DECIMAL(10,2) NOT NULL,
  `RoomCount` INT UNSIGNED NOT NULL DEFAULT 1,
  `AreaSqm` INT UNSIGNED NULL,
  `BreakfastIncluded` TINYINT(1) NOT NULL DEFAULT 0,
  `Refundable` TINYINT(1) NOT NULL DEFAULT 1,
  `Notes` TEXT NULL,
  `CreatedAt` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdatedAt` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hotelrooms_hotel` (`HotelId`),
  KEY `idx_hotelrooms_type` (`RoomTypeName`),
  CONSTRAINT `fk_hotelrooms_hotel`
    FOREIGN KEY (`HotelId`) REFERENCES `tblhotels`(`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3) Master amenity list for rooms
CREATE TABLE IF NOT EXISTS `tblroomamenities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(80) NOT NULL,
  `Icon` VARCHAR(50) NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roomamenities_name` (`Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4) Join table: room amenities mapping
CREATE TABLE IF NOT EXISTS `tblhotelroom_amenities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelRoomId` INT UNSIGNED NOT NULL,
  `AmenityId` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_room_amenity` (`HotelRoomId`, `AmenityId`),
  KEY `idx_roomamen_room` (`HotelRoomId`),
  KEY `idx_roomamen_amenity` (`AmenityId`),
  CONSTRAINT `fk_roomamen_room`
    FOREIGN KEY (`HotelRoomId`) REFERENCES `tblhotelrooms`(`id`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_roomamen_amenity`
    FOREIGN KEY (`AmenityId`) REFERENCES `tblroomamenities`(`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5) Multiple images per room (gallery)
CREATE TABLE IF NOT EXISTS `tblhotelroommedia` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelRoomId` INT UNSIGNED NOT NULL,
  `MediaPath` VARCHAR(255) NOT NULL,
  `SortOrder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_roommedia_room` (`HotelRoomId`),
  CONSTRAINT `fk_roommedia_room`
    FOREIGN KEY (`HotelRoomId`) REFERENCES `tblhotelrooms`(`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6) Optional seasonal pricing overrides per room
CREATE TABLE IF NOT EXISTS `tblhotelpriceseasons` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelRoomId` INT UNSIGNED NOT NULL,
  `SeasonName` VARCHAR(100) NOT NULL,
  `StartDate` DATE NOT NULL,
  `EndDate` DATE NOT NULL,
  `PricePerNight` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_season_room` (`HotelRoomId`),
  KEY `idx_season_range` (`StartDate`,`EndDate`),
  CONSTRAINT `fk_season_room`
    FOREIGN KEY (`HotelRoomId`) REFERENCES `tblhotelrooms`(`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7) Normalized hotel booking table (aligned with header notifications)
CREATE TABLE IF NOT EXISTS `tblhotelbooking` (
  `BookingId` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelId` INT UNSIGNED NOT NULL,
  `HotelRoomId` INT UNSIGNED NOT NULL,
  `UserEmail` VARCHAR(100) NOT NULL,
  `CheckInDate` DATE NOT NULL,
  `CheckOutDate` DATE NOT NULL,
  `Guests` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `BookingStatus` TINYINT NOT NULL DEFAULT 0 COMMENT '0=pending,1=confirmed,2=cancelled',
  `PaymentStatus` TINYINT NOT NULL DEFAULT 0 COMMENT '0=none,1=submitted,2=verified,3=rejected',
  `TotalCost` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `Comment` TEXT NULL,
  `CreationDate` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`BookingId`),
  KEY `idx_hb_user` (`UserEmail`,`CheckInDate`),
  KEY `idx_hb_hotel_room` (`HotelId`,`HotelRoomId`),
  CONSTRAINT `fk_hb_hotel` FOREIGN KEY (`HotelId`) REFERENCES `tblhotels`(`id`) ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_hb_room`  FOREIGN KEY (`HotelRoomId`) REFERENCES `tblhotelrooms`(`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8) Convenience view: starting price per hotel (min base price across rooms)
CREATE OR REPLACE VIEW `v_hotel_starting_price` AS
  SELECT h.id AS HotelId, MIN(r.BasePricePerNight) AS StartingPrice
  FROM `tblhotels` h
  LEFT JOIN `tblhotelrooms` r ON r.HotelId = h.id
  GROUP BY h.id;

SET FOREIGN_KEY_CHECKS = 1;

-- 9) Seed common room amenities
INSERT INTO `tblroomamenities` (`Name`,`Icon`) VALUES
  ('Wifi','fa-solid fa-wifi'),
  ('Ensuite Bathroom','fa-solid fa-shower'),
  ('Air Conditioning','fa-solid fa-wind'),
  ('Breakfast','fa-solid fa-mug-saucer'),
  ('Balcony','fa-solid fa-city'),
  ('Television','fa-solid fa-tv'),
  ('Mini Fridge','fa-solid fa-snowflake'),
  ('Room Service','fa-solid fa-bell-concierge')
ON DUPLICATE KEY UPDATE `Icon`=VALUES(`Icon`);

-- Optional migration helper (commented):
-- If you previously stored price per hotel (e.g., tblhotels.HotelPricePerNight), you can create a default room
-- for each hotel. Uncomment and adjust column name if needed.
-- INSERT INTO `tblhotelrooms`(`HotelId`,`RoomTypeName`,`BasePricePerNight`,`RoomCount`,`BreakfastIncluded`,`Refundable`)
-- SELECT h.id, 'Standard Room', h.HotelPricePerNight, 1, 0, 1
-- FROM `tblhotels` h
-- LEFT JOIN `tblhotelrooms` r ON r.HotelId = h.id
-- WHERE r.id IS NULL AND h.HotelPricePerNight IS NOT NULL;
