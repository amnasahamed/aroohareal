-- Sample Gallery Images for Testing
USE travelshop_local;

-- Clear any existing gallery entries
DELETE FROM ts_gallery;

-- Insert sample gallery images using existing images
INSERT INTO ts_gallery (title, location_name, image_url, filename, status, created_at) VALUES
('Beautiful Destination 1', 'Switzerland', 'images/destination1.jpg', 'destination1.jpg', 'active', NOW()),
('Beautiful Destination 2', 'Paris', 'images/destination2.jpg', 'destination2.jpg', 'active', NOW()),
('Beautiful Destination 3', 'Italy', 'images/destination3.jpg', 'destination3.jpg', 'active', NOW()),
('Beautiful Destination 4', 'Austria', 'images/destination4.jpg', 'destination4.jpg', 'active', NOW()),
('Beautiful Destination 5', 'Germany', 'images/destination5.jpg', 'destination5.jpg', 'active', NOW()),
('Beautiful Destination 6', 'Czech Republic', 'images/destination6.jpg', 'destination6.jpg', 'active', NOW()),
('Beautiful Destination 7', 'Netherlands', 'images/destination7.jpg', 'destination7.jpg', 'active', NOW()),
('Beautiful Destination 8', 'Belgium', 'images/destination8.jpg', 'destination8.jpg', 'active', NOW()),
('Gallery View 1', 'Dubai', 'images/gallery/gallery1.jpg', 'gallery1.jpg', 'active', NOW()),
('Gallery View 2', 'Dubai Marina', 'images/gallery/gallery3.jpg', 'gallery3.jpg', 'active', NOW()),
('Gallery View 3', 'Burj Khalifa', 'images/gallery/gallery5.jpg', 'gallery5.jpg', 'active', NOW()),
('Gallery View 4', 'Palm Jumeirah', 'images/gallery/gallery15.jpg', 'gallery15.jpg', 'active', NOW()),
('Gallery View 5', 'Desert Safari', 'images/gallery/gallery16.jpg', 'gallery16.jpg', 'active', NOW()),
('Gallery View 6', 'Old Dubai', 'images/gallery/gallery17.jpg', 'gallery17.jpg', 'active', NOW());

-- Verify insertion
SELECT id, title, location_name, LEFT(image_url, 30) as image_url, status FROM ts_gallery;
