-- Tourism Management System - Full Hotel Schema (Drop & Create)
-- WARNING: This script DROPs existing hotel-related tables/views and recreates them.
-- Backup your data before running in production.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Drop in child-to-parent order to avoid FK issues
DROP VIEW IF EXISTS `v_hotel_starting_price`;
DROP VIEW IF EXISTS `tblbookings`;

DROP TABLE IF EXISTS `tblhotelroom_amenities`;
DROP TABLE IF EXISTS `tblhotelroommedia`;
DROP TABLE IF EXISTS `tblhotelpriceseasons`;
DROP TABLE IF EXISTS `tblhotelbooking`;
DROP TABLE IF EXISTS `tblhotelrooms`;
DROP TABLE IF EXISTS `tblhotelmedia`;
DROP TABLE IF EXISTS `tblroomamenities`;
DROP TABLE IF EXISTS `tblhotels`;

-- Hotels master
CREATE TABLE `tblhotels` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelName` VARCHAR(150) NOT NULL,
  `HotelLocation` VARCHAR(150) NULL,
  `StarRating` TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0-5',
  `Summary` VARCHAR(255) NULL,
  `Description` TEXT NULL,
  `DefaultImage` VARCHAR(255) NULL,
  `CreationDate` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `UpdationDate` TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hotels_loc` (`HotelLocation`),
  KEY `idx_hotels_star` (`StarRating`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hotel-level media (gallery)
CREATE TABLE `tblhotelmedia` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelId` INT UNSIGNED NOT NULL,
  `MediaPath` VARCHAR(255) NOT NULL,
  `SortOrder` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_hotelmedia_hotel` (`HotelId`),
  CONSTRAINT `fk_hotelmedia_hotel`
    FOREIGN KEY (`HotelId`) REFERENCES `tblhotels`(`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Room level (type) with per-night base pricing
CREATE TABLE `tblhotelrooms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `HotelId` INT UNSIGNED NOT NULL,
  `RoomTypeName` VARCHAR(100) NOT NULL,     -- e.g., Standard, Deluxe, Suite
  `BedType` VARCHAR(50) NULL,               -- e.g., Queen, Twin, King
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

-- Master amenity list for rooms
CREATE TABLE `tblroomamenities` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(80) NOT NULL,
  `Icon` VARCHAR(50) NULL,                  -- optional font-awesome class
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roomamenities_name` (`Name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Room amenities mapping
CREATE TABLE `tblhotelroom_amenities` (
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

-- Multiple images per room (gallery)
CREATE TABLE `tblhotelroommedia` (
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

-- Optional seasonal pricing overrides per room
CREATE TABLE `tblhotelpriceseasons` (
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

-- Normalized hotel booking table
CREATE TABLE `tblhotelbooking` (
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

-- Convenience view: starting price per hotel
CREATE OR REPLACE VIEW `v_hotel_starting_price` AS
  SELECT h.id AS HotelId, MIN(r.BasePricePerNight) AS StartingPrice
  FROM `tblhotels` h
  LEFT JOIN `tblhotelrooms` r ON r.HotelId = h.id
  GROUP BY h.id;

-- Backward compatibility view for old code expecting tblbookings
-- If you had an actual table named tblbookings, it was dropped above. This view
-- exposes compatible columns: Status aliases BookingStatus.
CREATE OR REPLACE VIEW `tblbookings` AS
  SELECT 
    b.BookingId,
    b.HotelId,
    b.HotelRoomId,
    b.UserEmail,
    b.CheckInDate,
    b.CheckOutDate,
    b.Guests,
    b.TotalCost,
    b.BookingStatus AS `Status`,
    b.PaymentStatus,
    b.Comment,
    b.CreationDate,
    b.UpdationDate
  FROM `tblhotelbooking` b;

-- Seed amenities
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

SET FOREIGN_KEY_CHECKS = 1;
