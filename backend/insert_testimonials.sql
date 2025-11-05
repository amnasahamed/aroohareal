-- Sample Testimonials Data for Testing
-- Insert sample testimonials into ts_testimonials table

USE travelshop_local;

-- Insert 5 sample testimonials
INSERT INTO ts_testimonials (name, designation, description, rating, image_url, filename, status, created_at) VALUES
(
    'Sarah Johnson',
    'Travel Blogger',
    'Absolutely amazing experience! The tour was perfectly organized, and every detail was taken care of. The guides were knowledgeable and friendly. I would highly recommend Arooha Leisure to anyone looking for a memorable travel experience.',
    5,
    'images/testimonials/sample1.jpg',
    'sample1.jpg',
    'active',
    NOW()
),
(
    'Mohammed Al-Rashid',
    'Business Executive',
    'Professional service from start to finish. The team at Arooha Leisure made my business trip to Europe seamless. Hotel bookings, transportation, everything was handled perfectly. Will definitely use their services again.',
    5,
    'images/testimonials/sample2.jpg',
    'sample2.jpg',
    'active',
    NOW()
),
(
    'Priya Sharma',
    'Tourist',
    'My family vacation was unforgettable thanks to Arooha Leisure. They customized the itinerary based on our preferences and budget. The kids loved every moment, and so did we. Excellent value for money!',
    5,
    'images/testimonials/sample3.jpg',
    'sample3.jpg',
    'active',
    NOW()
),
(
    'David Martinez',
    'Adventure Traveler',
    'Great experience exploring new destinations with Arooha Leisure. The adventure package was thrilling and well-coordinated. Safety measures were top-notch, and the team was always available for support.',
    4,
    'images/testimonials/sample4.jpg',
    'sample4.jpg',
    'active',
    NOW()
),
(
    'Emily Chen',
    'Photographer',
    'As a travel photographer, I needed flexible schedules and access to unique locations. Arooha Leisure understood my requirements perfectly and crafted an amazing photography tour. Highly professional team!',
    5,
    'images/testimonials/sample5.jpg',
    'sample5.jpg',
    'active',
    NOW()
);

-- Verify insertion
SELECT id, name, designation, rating, status FROM ts_testimonials ORDER BY created_at DESC;
