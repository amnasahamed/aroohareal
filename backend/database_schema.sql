-- Travelshop Database Schema
-- Optimized for Plesk MySQL/MariaDB
-- Run this in your Plesk phpMyAdmin

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+04:00";

-- --------------------------------------------------------
-- Table structure for `ts_admin_users`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (username: admin, password: admin123 - CHANGE THIS!)
INSERT INTO `ts_admin_users` (`username`, `email`, `password`) VALUES
('admin', 'admin@aroohaleisure.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- --------------------------------------------------------
-- Sample Data for Testing
-- --------------------------------------------------------

-- Sample Services
INSERT INTO `ts_services` (`title`, `icon_class`, `short_description`, `description`, `status`) VALUES
('Flight Booking', 'flaticon-plane', 'Book flights to destinations worldwide', 'We offer competitive prices on flights to all major destinations around the world. Our team helps you find the best deals and routes.', 'active'),
('Hotel Reservations', 'flaticon-hotel', 'Find the perfect accommodation', 'From budget hotels to luxury resorts, we help you find the perfect place to stay during your travels.', 'active'),
('Tour Packages', 'flaticon-travel', 'Customized tour packages', 'Explore our wide range of tour packages designed to give you the best travel experience.', 'active'),
('Visa Assistance', 'flaticon-passport', 'Hassle-free visa processing', 'We provide complete visa assistance services to make your travel planning smooth and worry-free.', 'active'),
('Travel Insurance', 'flaticon-insurance', 'Comprehensive travel protection', 'Protect your trip with our comprehensive travel insurance coverage.', 'active'),
('Airport Transfers', 'flaticon-car', 'Comfortable airport transportation', 'Book reliable airport transfers for a smooth start and end to your journey.', 'active');

-- Sample Testimonials
INSERT INTO `ts_testimonials` (`name`, `designation`, `description`, `image`, `rating`, `status`) VALUES
('Sarah Johnson', 'Travel Enthusiast', 'Amazing experience! The team at Arooha Leisure made our European vacation unforgettable. Every detail was perfectly planned and executed.', 'images/testimonials/customer1.jpg', 5.0, 'active'),
('Mohammed Ahmed', 'Business Traveler', 'Professional service and great attention to detail. I use Arooha Leisure for all my business travel needs.', 'images/testimonials/customer2.jpg', 5.0, 'active'),
('Emily Chen', 'Honeymooner', 'Our honeymoon in the Maldives was a dream come true thanks to Arooha Leisure. Highly recommended!', 'images/testimonials/customer3.jpg', 5.0, 'active'),
('David Williams', 'Family Vacation', 'Excellent service! They handled everything from flights to hotels to tours. Made our family vacation stress-free.', 'images/testimonials/customer4.jpg', 4.5, 'active');

-- Sample Gallery Images
INSERT INTO `ts_gallery` (`title`, `location_name`, `image_url`, `filename`, `status`) VALUES
('Beautiful Maldives Beach', 'Maldives', 'images/gallery/maldives-beach.jpg', 'maldives-beach.jpg', 'active'),
('Eiffel Tower at Sunset', 'Paris, France', 'images/gallery/paris-eiffel.jpg', 'paris-eiffel.jpg', 'active'),
('Dubai Marina', 'Dubai, UAE', 'images/gallery/dubai-marina.jpg', 'dubai-marina.jpg', 'active'),
('Swiss Alps', 'Switzerland', 'images/gallery/swiss-alps.jpg', 'swiss-alps.jpg', 'active'),
('Santorini Sunset', 'Santorini, Greece', 'images/gallery/santorini.jpg', 'santorini.jpg', 'active'),
('Burj Khalifa', 'Dubai, UAE', 'images/gallery/burj-khalifa.jpg', 'burj-khalifa.jpg', 'active');

-- Sample Home Slides
INSERT INTO `ts_home_slides` (`title`, `location_name`, `image_url`, `filename`, `display_order`, `status`) VALUES
('Discover Paradise', 'Maldives', 'images/slides/slide1.jpg', 'slide1.jpg', 1, 'active'),
('European Adventure', 'Europe', 'images/slides/slide2.jpg', 'slide2.jpg', 2, 'active'),
('Arabian Nights', 'Dubai', 'images/slides/slide3.jpg', 'slide3.jpg', 3, 'active');

-- Sample Blog Articles
INSERT INTO `ts_articles` (`title`, `slug`, `author`, `content`, `description`, `image`, `status`) VALUES
('Top 10 Travel Destinations for 2025', 'top-10-travel-destinations-2025', 'Travel Team', '<p>Discover the most amazing destinations to visit in 2025. From tropical paradises to cultural hotspots, we have compiled the ultimate list for your next adventure.</p><h3>1. Maldives</h3><p>Crystal clear waters and pristine beaches make the Maldives a top destination.</p><h3>2. Paris, France</h3><p>The city of love never goes out of style.</p>', 'Explore the best travel destinations for 2025', 'images/blog/destinations-2025.jpg', 'active'),
('Essential Travel Tips for First-Time Travelers', 'essential-travel-tips-first-time', 'Sarah Thompson', '<p>Planning your first international trip? Here are essential tips to make your journey smooth and memorable.</p><h3>Documentation</h3><p>Always keep copies of important documents.</p><h3>Packing</h3><p>Pack light and smart.</p>', 'Must-know tips for your first international trip', 'images/blog/travel-tips.jpg', 'active'),
('How to Get the Best Flight Deals', 'best-flight-deals-guide', 'Travel Team', '<p>Learn insider tips on finding the best flight deals and saving money on your travels.</p><p>Book in advance, be flexible with dates, and use price comparison tools.</p>', 'Save money on flights with these expert tips', 'images/blog/flight-deals.jpg', 'active');

-- Sample Packages
INSERT INTO `ts_packages` (`name`, `slug`, `heading`, `sub_heading`, `location`, `price`, `start_date`, `end_date`, `days`, `nights`, `rating`, `tour_inclusions`, `tour_exclusions`, `status`) VALUES
('Magical Maldives Escape', 'magical-maldives-escape', 'Paradise Awaits', '5-Star Resort Experience', 'Maldives', 1299.00, '2025-12-01', '2025-12-07', 7, 6, 5.0, 'Roundtrip flights, 6 nights accommodation, Daily breakfast, Airport transfers, Water sports activities', 'Lunch and dinner, Personal expenses, Travel insurance', 'active'),
('European Grand Tour', 'european-grand-tour', 'Explore Europe', 'Visit 5 Countries in 12 Days', 'Europe', 2499.00, '2025-11-15', '2025-11-26', 12, 11, 4.8, 'Roundtrip flights, 11 nights hotels, Daily breakfast, Guided tours, Intercity transfers', 'Lunches and dinners, Entry fees, Travel insurance', 'active'),
('Dubai Delights', 'dubai-delights', 'Experience Dubai', 'City of Gold and Lights', 'Dubai, UAE', 899.00, '2025-12-10', '2025-12-15', 5, 4, 4.9, 'Roundtrip flights, 4 nights hotel, Daily breakfast, City tour, Desert safari', 'Lunch and dinner, Shopping, Travel insurance', 'active');

-- Sample Package Days for Maldives (Package ID 1)
INSERT INTO `ts_package_days` (`package_id`, `day_number`, `title`, `description`) VALUES
(1, 1, 'Arrival in Paradise', 'Arrive at Male International Airport. Meet and greet by our representative. Transfer to your luxury resort by speedboat. Check-in and relax. Evening at leisure to explore the resort facilities.'),
(1, 2, 'Water Sports Adventure', 'Full day of exciting water sports activities including snorkeling, jet skiing, and parasailing. Discover the vibrant marine life of the Maldives.'),
(1, 3, 'Island Hopping Tour', 'Explore nearby islands and experience local Maldivian culture. Visit fishing villages and enjoy a traditional lunch.'),
(1, 4, 'Spa and Relaxation', 'Indulge in a rejuvenating spa treatment. Spend the day at leisure enjoying the beach and resort amenities.'),
(1, 5, 'Sunset Cruise', 'Enjoy a romantic sunset cruise with dolphin watching. Dinner at a beachside restaurant.'),
(1, 6, 'Beach Day', 'Final day to relax on the pristine beaches, swim in crystal clear waters, or enjoy resort activities.'),
(1, 7, 'Departure', 'Check-out from the resort. Transfer to Male airport for your return flight. Take home unforgettable memories.');

-- Sample Package Pricing
INSERT INTO `ts_package_pricing` (`package_id`, `adult_price`, `single_price`, `child_6_11_price`, `child_2_5_price`, `infant_price`, `departure_date`) VALUES
(1, 1299.00, 1899.00, 999.00, 599.00, 299.00, '2025-12-01'),
(1, 1299.00, 1899.00, 999.00, 599.00, 299.00, '2025-12-15'),
(2, 2499.00, 3299.00, 1999.00, 1299.00, 499.00, '2025-11-15'),
(3, 899.00, 1199.00, 699.00, 499.00, 199.00, '2025-12-10');

-- --------------------------------------------------------
-- Table structure for `ts_banner_videos`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_banner_videos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `video_url` varchar(500) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `description` text,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_articles`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `author` varchar(100) DEFAULT NULL,
  `content` longtext NOT NULL,
  `description` text,
  `image` varchar(500) DEFAULT NULL,
  `banner_image` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_packages`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_packages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `sub_heading` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `pickup_option` varchar(255) DEFAULT NULL,
  `reviews` int(11) DEFAULT 0,
  `rating` decimal(2,1) DEFAULT 5.0,
  `days` int(11) NOT NULL,
  `nights` int(11) NOT NULL,
  `tour_inclusions` text,
  `tour_exclusions` text,
  `map_location` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_package_days`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_package_days` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_id` int(11) NOT NULL,
  `day_number` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`),
  CONSTRAINT `fk_package_days` FOREIGN KEY (`package_id`) REFERENCES `ts_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_package_highlight_images`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_package_highlight_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_id` int(11) NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`),
  CONSTRAINT `fk_package_images` FOREIGN KEY (`package_id`) REFERENCES `ts_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_package_additional_details`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_package_additional_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_id` int(11) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `content` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`),
  CONSTRAINT `fk_package_details` FOREIGN KEY (`package_id`) REFERENCES `ts_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_package_pricing`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_package_pricing` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `package_id` int(11) NOT NULL,
  `adult_price` decimal(10,2) NOT NULL,
  `single_price` decimal(10,2) NOT NULL,
  `child_6_11_price` decimal(10,2) NOT NULL,
  `child_2_5_price` decimal(10,2) NOT NULL,
  `infant_price` decimal(10,2) NOT NULL,
  `departure_date` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `package_id` (`package_id`),
  CONSTRAINT `fk_package_pricing` FOREIGN KEY (`package_id`) REFERENCES `ts_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_services`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `short_description` text,
  `description` text,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_testimonials`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `rating` decimal(2,1) DEFAULT 5.0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_contacts`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `comments` text NOT NULL,
  `status` enum('pending','contacted') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_gallery`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `image_url` varchar(500) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_home_slides`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_home_slides` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `location_name` varchar(255) DEFAULT NULL,
  `image_url` varchar(500) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_newsletter_subscribers`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `status` enum('active','unsubscribed') NOT NULL DEFAULT 'active',
  `subscribed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `ts_visas`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ts_visas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `country_name` varchar(255) NOT NULL,
  `visa_type` varchar(100) DEFAULT NULL,
  `category` enum('consulate','online') NOT NULL DEFAULT 'consulate',
  `price` decimal(10,2) DEFAULT NULL,
  `processing_time` varchar(100) DEFAULT NULL,
  `requirements` text,
  `description` text,
  `image_url` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `display_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample visa data
INSERT INTO `ts_visas` (`country_name`, `visa_type`, `category`, `price`, `processing_time`, `requirements`, `display_order`) VALUES
('United States', 'Tourist Visa (B1/B2)', 'consulate', 160.00, '3-5 weeks', 'Valid passport, DS-160 form, visa fee receipt, photo', 1),
('United Kingdom', 'Standard Visitor Visa', 'consulate', 115.00, '3 weeks', 'Valid passport, proof of funds, travel itinerary', 2),
('Schengen', 'Tourist Visa', 'consulate', 80.00, '15 days', 'Valid passport, travel insurance, hotel bookings', 3),
('Turkey', 'e-Visa', 'online', 50.00, '24 hours', 'Valid passport, email address', 1),
('Sri Lanka', 'ETA', 'online', 50.00, '24 hours', 'Valid passport, return ticket', 2),
('UAE', 'Tourist Visa', 'online', 250.00, '3-4 days', 'Valid passport, photo, passport copy', 3);

-- --------------------------------------------------------
-- Create indexes for better performance
-- --------------------------------------------------------
CREATE INDEX idx_articles_status ON ts_articles(status);
CREATE INDEX idx_packages_status ON ts_packages(status);
CREATE INDEX idx_testimonials_status ON ts_testimonials(status);
CREATE INDEX idx_contacts_status ON ts_contacts(status);
CREATE INDEX idx_gallery_status ON ts_gallery(status);
CREATE INDEX idx_slides_order ON ts_home_slides(display_order);
CREATE INDEX idx_visas_status ON ts_visas(status);
CREATE INDEX idx_visas_category ON ts_visas(category);
CREATE INDEX idx_visas_order ON ts_visas(display_order);
