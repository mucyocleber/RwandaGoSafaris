-- Professional Tourism Highlights Management System
-- Admin-only content management for tourism destinations

-- Main highlights table for featured destinations
CREATE TABLE `tblhighlights` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL UNIQUE,
  `short_description` varchar(500) DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `country` varchar(100) DEFAULT 'Rwanda',
  `province` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `category` enum('destination','activity','culture','wildlife','adventure','accommodation','restaurant') NOT NULL DEFAULT 'destination',
  `difficulty_level` enum('easy','moderate','challenging','extreme') DEFAULT NULL,
  `best_time_to_visit` varchar(255) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `price_range` enum('budget','mid-range','luxury','premium') DEFAULT NULL,
  `min_price` decimal(10,2) DEFAULT NULL,
  `max_price` decimal(10,2) DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT NULL CHECK (`rating` >= 0 AND `rating` <= 5),
  `total_reviews` int(11) DEFAULT 0,
  `featured_image` varchar(500) DEFAULT NULL,
  `gallery_folder` varchar(255) DEFAULT NULL,
  `video_url` varchar(500) DEFAULT NULL,
  `virtual_tour_url` varchar(500) DEFAULT NULL,
  `website_url` varchar(500) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `contact_email` varchar(100) DEFAULT NULL,
  `opening_hours` json DEFAULT NULL,
  `facilities` json DEFAULT NULL,
  `accessibility_features` json DEFAULT NULL,
  `languages_spoken` json DEFAULT NULL,
  `safety_guidelines` text DEFAULT NULL,
  `what_to_bring` text DEFAULT NULL,
  `cancellation_policy` text DEFAULT NULL,
  `booking_required` tinyint(1) DEFAULT 0,
  `group_size_min` int(11) DEFAULT NULL,
  `group_size_max` int(11) DEFAULT NULL,
  `age_restriction` varchar(100) DEFAULT NULL,
  `seasonal_availability` json DEFAULT NULL,
  `weather_dependency` tinyint(1) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_trending` tinyint(1) DEFAULT 0,
  `is_new` tinyint(1) DEFAULT 0,
  `priority_order` int(11) DEFAULT 0,
  `view_count` int(11) DEFAULT 0,
  `share_count` int(11) DEFAULT 0,
  `seo_title` varchar(255) DEFAULT NULL,
  `seo_description` varchar(500) DEFAULT NULL,
  `seo_keywords` text DEFAULT NULL,
  `status` enum('active','inactive','draft','archived') DEFAULT 'active',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  `updated_at` timestamp DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `location` (`location`),
  KEY `category` (`category`),
  KEY `status` (`status`),
  KEY `is_featured` (`is_featured`),
  KEY `is_trending` (`is_trending`),
  KEY `priority_order` (`priority_order`),
  KEY `rating` (`rating`),
  KEY `created_at` (`created_at`),
  FULLTEXT KEY `search_content` (`title`,`short_description`,`location`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Media gallery for highlights
CREATE TABLE `tblhighlights_media` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `highlight_id` int(11) NOT NULL,
  `media_type` enum('image','video','audio','document','360_image','360_video') NOT NULL,
  `media_path` varchar(500) NOT NULL,
  `thumbnail_path` varchar(500) DEFAULT NULL,
  `media_title` varchar(255) DEFAULT NULL,
  `media_description` text DEFAULT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `photographer_credit` varchar(255) DEFAULT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `file_dimensions` varchar(50) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `quality` enum('low','medium','high','ultra') DEFAULT 'high',
  `display_order` int(11) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_cover` tinyint(1) DEFAULT 0,
  `is_thumbnail` tinyint(1) DEFAULT 0,
  `download_allowed` tinyint(1) DEFAULT 0,
  `watermark_applied` tinyint(1) DEFAULT 0,
  `status` enum('active','inactive','processing','failed') DEFAULT 'active',
  `created_at` timestamp DEFAULT current_timestamp(),
  `updated_at` timestamp DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `highlight_id` (`highlight_id`),
  KEY `media_type` (`media_type`),
  KEY `display_order` (`display_order`),
  KEY `is_featured` (`is_featured`),
  KEY `status` (`status`),
  FOREIGN KEY (`highlight_id`) REFERENCES `tblhighlights`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User reviews and comments
CREATE TABLE `tblhighlights_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `highlight_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
  `title` varchar(255) DEFAULT NULL,
  `review` text NOT NULL,
  `visit_date` date DEFAULT NULL,
  `travel_type` enum('solo','couple','family','friends','business') DEFAULT NULL,
  `recommended` tinyint(1) DEFAULT 1,
  `helpful_count` int(11) DEFAULT 0,
  `verified_visit` tinyint(1) DEFAULT 0,
  `photos` json DEFAULT NULL,
  `response_from_admin` text DEFAULT NULL,
  `response_date` timestamp NULL DEFAULT NULL,
  `status` enum('approved','pending','rejected','spam') DEFAULT 'pending',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  `updated_at` timestamp DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `highlight_id` (`highlight_id`),
  KEY `user_id` (`user_id`),
  KEY `rating` (`rating`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`),
  FOREIGN KEY (`highlight_id`) REFERENCES `tblhighlights`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `tblusers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Wishlist/Favorites system
CREATE TABLE `tblhighlights_favorites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `highlight_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_favorite` (`highlight_id`,`user_id`),
  KEY `highlight_id` (`highlight_id`),
  KEY `user_id` (`user_id`),
  FOREIGN KEY (`highlight_id`) REFERENCES `tblhighlights`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `tblusers`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categories and tags system
CREATE TABLE `tblhighlights_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `parent_id` (`parent_id`),
  KEY `display_order` (`display_order`),
  FOREIGN KEY (`parent_id`) REFERENCES `tblhighlights_categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tags for flexible categorization
CREATE TABLE `tblhighlights_tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `color` varchar(7) DEFAULT NULL,
  `usage_count` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `usage_count` (`usage_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Many-to-many relationship for highlight tags
CREATE TABLE `tblhighlights_tag_relations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `highlight_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_tag_relation` (`highlight_id`,`tag_id`),
  KEY `highlight_id` (`highlight_id`),
  KEY `tag_id` (`tag_id`),
  FOREIGN KEY (`highlight_id`) REFERENCES `tblhighlights`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tag_id`) REFERENCES `tblhighlights_tags`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Analytics and tracking
CREATE TABLE `tblhighlights_analytics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `highlight_id` int(11) NOT NULL,
  `event_type` enum('view','share','favorite','booking_click','contact_click','gallery_view','video_play') NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `referrer` varchar(500) DEFAULT NULL,
  `device_type` enum('desktop','tablet','mobile') DEFAULT NULL,
  `browser` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `highlight_id` (`highlight_id`),
  KEY `event_type` (`event_type`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`),
  FOREIGN KEY (`highlight_id`) REFERENCES `tblhighlights`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default categories
INSERT INTO `tblhighlights_categories` (`name`, `slug`, `description`, `icon`, `color`) VALUES 
('National Parks', 'national-parks', 'Protected wildlife areas and natural reserves', 'fa-tree', '#22c55e'),
('Cultural Sites', 'cultural-sites', 'Museums, monuments and cultural attractions', 'fa-landmark', '#f59e0b'),
('Adventure Activities', 'adventure-activities', 'Thrilling outdoor experiences', 'fa-mountain', '#ef4444'),
('Accommodations', 'accommodations', 'Hotels, lodges and places to stay', 'fa-bed', '#3b82f6'),
('Restaurants', 'restaurants', 'Dining and culinary experiences', 'fa-utensils', '#8b5cf6'),
('Lakes & Rivers', 'lakes-rivers', 'Water bodies and aquatic attractions', 'fa-water', '#06b6d4'),
('Mountains & Hills', 'mountains-hills', 'Elevated landscapes and hiking spots', 'fa-mountain-sun', '#84cc16'),
('Urban Attractions', 'urban-attractions', 'City-based tourist destinations', 'fa-city', '#6b7280');

-- Insert default tags
INSERT INTO `tblhighlights_tags` (`name`, `slug`, `description`, `color`) VALUES 
('Wildlife', 'wildlife', 'Animal encounters and safaris', '#22c55e'),
('Photography', 'photography', 'Great spots for photography', '#f59e0b'),
('Family Friendly', 'family-friendly', 'Suitable for families with children', '#3b82f6'),
('Adventure', 'adventure', 'Thrilling and exciting activities', '#ef4444'),
('Cultural Heritage', 'cultural-heritage', 'Historical and cultural significance', '#8b5cf6'),
('Nature', 'nature', 'Natural landscapes and environments', '#84cc16'),
('Luxury', 'luxury', 'High-end and premium experiences', '#f97316'),
('Budget Friendly', 'budget-friendly', 'Affordable options', '#10b981'),
('Romantic', 'romantic', 'Perfect for couples', '#ec4899'),
('Educational', 'educational', 'Learning and educational value', '#6366f1'),
('Seasonal', 'seasonal', 'Best during specific seasons', '#f59e0b'),
('Accessible', 'accessible', 'Wheelchair and mobility accessible', '#06b6d4');

-- Sample highlight entries
INSERT INTO `tblhighlights` (
  `title`, `slug`, `short_description`, `full_description`, `location`, `province`, `district`,
  `latitude`, `longitude`, `category`, `difficulty_level`, `best_time_to_visit`, `duration`,
  `price_range`, `min_price`, `max_price`, `rating`, `total_reviews`, `featured_image`,
  `contact_phone`, `booking_required`, `group_size_max`, `is_featured`, `is_trending`,
  `priority_order`, `status`, `published_at`
) VALUES 
(
  'Volcanoes National Park - Mountain Gorilla Trekking',
  'volcanoes-national-park-gorilla-trekking',
  'Experience the magic of meeting mountain gorillas in their natural habitat',
  'Volcanoes National Park is home to the endangered mountain gorillas. This once-in-a-lifetime experience allows visitors to trek through bamboo forests and observe these magnificent creatures up close. The park also offers golden monkey tracking, volcano hiking, and cultural village visits.',
  'Volcanoes National Park',
  'Northern Province',
  'Musanze',
  -1.4927, 29.5009,
  'destination',
  'moderate',
  'June to September, December to February',
  'Full day (6-8 hours)',
  'luxury',
  1500.00, 2000.00,
  4.8, 247,
  'gorillas.jpg',
  '+250788123456',
  1, 8, 1, 1, 1,
  'active',
  NOW()
),
(
  'Lake Kivu - Serene Lakeside Paradise',
  'lake-kivu-serene-paradise',
  'Relax by one of Africa\'s Great Lakes with stunning views and water activities',
  'Lake Kivu offers pristine waters, beautiful beaches, and a variety of water sports. Visitors can enjoy boat trips, kayaking, swimming, and lakeside dining. The lake towns of Gisenyi and Kibuye provide excellent accommodation and cultural experiences.',
  'Lake Kivu',
  'Western Province',
  'Rubavu',
  -1.7000, 29.2333,
  'destination',
  'easy',
  'Year-round',
  '2-3 days',
  'mid-range',
  100.00, 500.00,
  4.6, 189,
  'lake-kivu.jpg',
  '+250788654321',
  0, 20, 1, 0, 2,
  'active',
  NOW()
);