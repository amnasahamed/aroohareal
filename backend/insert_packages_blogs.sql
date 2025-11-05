/**
 * Insert Existing Packages and Blog Posts into Database
 * This file populates the database with existing tour packages and blog articles
 * from the frontend HTML pages so they can be managed through the admin panel.
 *
 * Run this file: mysql -u root travelshop_local < backend/insert_packages_blogs.sql
 */

-- ============================================================================
-- TOUR PACKAGES
-- ============================================================================

-- Insert Main Package
INSERT INTO ts_packages (
    name,
    slug,
    heading,
    sub_heading,
    location,
    price,
    start_date,
    end_date,
    pickup_option,
    reviews,
    rating,
    days,
    nights,
    tour_inclusions,
    tour_exclusions,
    status,
    created_at
) VALUES (
    'Europe Winter Wonderland Tour',
    'europe-winter-wonderland-tour',
    'Europe: A continent where every corner tells a story and every city is a masterpiece.',
    '8 Days Magical Journey',
    'Netherlands | Germany | Switzerland',
    4999.00,
    '2024-11-29',
    '2024-12-06',
    'Included',
    38,
    5.0,
    8,
    7,
    'Airport Transfers
Return Flights
Daily breakfast
4 star stay
Zaanse Schans Visit
Amsterdam City Tour
Cologne cathedral Visit
Black forest region visit
Cuckoo Clock factory visit
Titisee Lake Visit
Rhine falls Visit
Lindt Home of Chocolate Audio guided tour
Mt. Titlis with ice flyer
Lucerne Visit
Tours & transfers as per itinerary
All Taxes
24x7 assistance
Travel insurance',
    'Lunch & Dinner
Personal expenses
Optional tours
Tips & Gratuities
Visa fees
Travel insurance claim
Any items not mentioned in inclusions',
    'active',
    NOW()
);

-- Get the package ID for itinerary insertion
SET @package_id = LAST_INSERT_ID();

-- Insert Package Itinerary Days
INSERT INTO ts_package_days (package_id, day_number, title, description) VALUES
(@package_id, 1, 'Arrival - Amsterdam', 'Your journey begins as you arrive at Amsterdam Schiphol Airport at 13:20hrs, where our friendly tour manager awaits to greet you. Then transfer to the hotel and Check in. Those who want to go out and enjoy their evening can go on their own. Our tour manager will assist you to connect for your evening program. Amsterdam City is just 20 minutes away from the hotel. Amsterdam''s nightlife is as diverse and vibrant as the city itself, offering something for everyone. The city''s night life is a mix of stylish bars, lively clubs, cozy pubs, and cultural experiences. Enjoy the evening at your leisure, exploring Amsterdam''s enchanting canals, bustling streets, and renowned nightlife. Overnight in Amsterdam.'),

(@package_id, 2, 'Zaanse Schans & City Tour', 'After breakfast, you will embark on a scenic journey to Zaanse Schans, a picturesque village known for its windmills and Dutch traditions. The village is set on the banks of the Zaan River, creating a picturesque setting reminiscent of the 18th and 19th centuries. You can visit the historical windmill, Clog (Wooden shoes) making demonstration, Cheese farm Discover the art of Dutch cheese-making. Enjoy a cheese-tasting session and explore the shop to purchase various cheeses. Explore the historical houses and museums. Return to Amsterdam to explore its iconic landmarks and charming neighborhoods either on foot or by a relaxing bus tour. Return to your hotel for an overnight stay in Amsterdam.'),

(@package_id, 3, 'Cologne - Germany', 'Enjoy breakfast and check out from your Amsterdam hotel as you depart for Cologne, Germany. Upon arrival, Begin your exploration at the iconic Cologne Cathedral, a UNESCO World Heritage site. This Gothic masterpiece is renowned for its towering spires and intricate stained-glass windows. Climb the 533 steps to the top of the South Tower for breathtaking panoramic views of the city and the Rhine River. Then spend the evening indulging in the lively atmosphere of Cologne''s nightlife, offering a mix of traditional pubs, trendy bars, and cultural experiences. Overnight stay in Cologne hotel.'),

(@package_id, 4, 'Freiburg - Germany', 'Start your day with a delicious breakfast and an early morning check out from the hotel and journey to Freiburg. Then visit a renowned Cuckoo Clock factory to witness traditional craftsmanship. The factory is known for its intricate craftsmanship and historical significance in the Black Forest cuckoo clock tradition. Explore the factory''s exhibition area, showcasing a variety of cuckoo clocks, including traditional designs and modern variations. And visit Freiburg black forest region. Then proceed to the hotel in Freiburg. Check into the hotel in Freiburg. Relax the day at the hotel. Overnight stay in Freiburg.'),

(@package_id, 5, 'Rhine Falls - Chocolate Museum - Swiss', 'After breakfast, travel to the Titisee Lake Black Forest Region for photos, where you might see a fully frozen lake if the entrance is permitted. After proceeds to Switzerland''s majestic Rhine Falls. Then continue your journey to Zurich, Switzerland''s cosmopolitan hub, where you''ll have free time to explore its elegant streets and enjoy a leisurely lunch. Later, visit the Lindt Home of Chocolate Museum, where the secrets of Swiss chocolate-making unfold before your eyes. In the Lindt Chocolate Museum, you will be provided a headset with an audio-guided self-tour. Check in at your Zurich hotel and relax your day.'),

(@package_id, 6, 'MT Titlis & Lucerne', 'Enjoy a leisurely breakfast and visit to Engelberg to ascend Mt. Titlis, experiencing the Ice Flyer and panoramic views. Engelberg is located 25 km south of Lake Lucerne in a wide mountain valley at an altitude of around 1000 meters. At 3,239 meters, Titlis mountain with its glacier, and Hahnen mountain at 2,600 meters, are towering over the surrounding peaks. Then Explore Lucerne, known for its medieval architecture and lakefront beauty. Complete with gable paintings, the covered, medieval Chapel Bridge forms the centerpiece of Lucerne''s townscape. Then transfer to Swiss shopping in Lucerne. Return to the Zurich hotel for an overnight stay.'),

(@package_id, 7, 'Optional Tour - Jungfraujoch', 'After breakfast, embark on an optional journey to Jungfraujoch, the ''Top of Europe,'' reached by a scenic train and cable car ride. 12,000 feet above sea level and enjoy free time in the picturesque town of Interlaken. Return to Zurich for a final evening, reflecting on the highlights of your European adventure. Overnight stay in Zurich hotel. Those who don''t want to go on an optional tour can explore the city on their own or relax in the hotel.'),

(@package_id, 8, 'Departure', 'Enjoy a leisurely breakfast and prepare for your departure, checking out as per the tour manager''s instructions. Transfer to the airport with fond memories of your winter tour through the Netherlands, Germany, and Switzerland. Depart for the UAE, carrying with you cherished experiences and the magic of Europe''s winter wonderlands.');

-- Insert Package Pricing
INSERT INTO ts_package_pricing (package_id, adult_price, single_price, child_6_11_price, child_2_5_price, infant_price, departure_date) VALUES
(@package_id, 4999.00, 5999.00, 3999.00, 2999.00, 500.00, '2024-11-29'),
(@package_id, 4999.00, 5999.00, 3999.00, 2999.00, 500.00, '2024-12-20'),
(@package_id, 5499.00, 6499.00, 4499.00, 3499.00, 500.00, '2025-01-15');


-- ============================================================================
-- BLOG/ARTICLES
-- ============================================================================

INSERT INTO ts_articles (
    title,
    slug,
    description,
    content,
    image,
    author,
    status,
    created_at
) VALUES

-- Article 1
(
    'Mobile Google CEO Promises 11 Compatible Phones',
    'mobile-google-ceo-promises-11-compatible-phones',
    'Discover the latest announcements from Google CEO about the upcoming compatible phones and what this means for mobile technology.',
    '<p>Google CEO has made groundbreaking announcements about the future of mobile technology, promising 11 new compatible phones that will revolutionize the smartphone industry. This exciting development showcases Google''s commitment to innovation and user experience.</p>

<p>The new lineup of phones will feature cutting-edge technology, enhanced security features, and seamless integration with Google''s ecosystem of services. From improved camera capabilities to longer battery life, these devices are set to redefine what users can expect from their smartphones.</p>

<p>Industry experts are already praising Google''s strategic move, noting that this could significantly impact the competitive landscape of the mobile phone market. The announcement has generated considerable buzz among tech enthusiasts and consumers alike, who are eagerly awaiting more details about specifications and release dates.</p>

<p>Stay tuned for more updates as we continue to follow this developing story and bring you the latest information about Google''s exciting new phone lineup.</p>',
    '/images/destination1.jpg',
    'Adam Joel',
    'active',
    NOW()
),

-- Article 2
(
    'Midline Evaluation of Maternal Health Quality of Care',
    'midline-evaluation-maternal-health-quality-care',
    'An in-depth analysis of maternal health services and the quality of care provided to expectant mothers worldwide.',
    '<p>Maternal health remains one of the most critical aspects of healthcare systems worldwide. This comprehensive midline evaluation examines the quality of care provided to expectant mothers, highlighting both achievements and areas requiring improvement.</p>

<p>The study encompasses various factors including access to prenatal care, quality of medical facilities, availability of trained healthcare professionals, and postpartum support services. Through extensive research and data collection, we''ve identified key trends that impact maternal health outcomes.</p>

<p>One of the most significant findings is the disparity in healthcare access between urban and rural areas. While urban centers generally offer comprehensive maternal health services, rural communities often face challenges in accessing quality care. This gap needs to be addressed through policy reforms and increased healthcare infrastructure investment.</p>

<p>The evaluation also emphasizes the importance of continuous monitoring and evaluation to ensure that maternal health services meet international standards and effectively serve the needs of all mothers.</p>',
    '/images/destination2.jpg',
    'Dr. Sarah Johnson',
    'active',
    NOW()
),

-- Article 3
(
    'Under Marketing Chief Bruno Cardinali, Popeyes Is Eating Its Rivals',
    'marketing-chief-bruno-cardinali-popeyes-eating-rivals',
    'How Popeyes transformed its brand and market position under innovative marketing leadership.',
    '<p>Bruno Cardinali''s appointment as Marketing Chief at Popeyes marked the beginning of a remarkable transformation for the fast-food chain. Through innovative marketing strategies and a deep understanding of consumer behavior, Cardinali has successfully positioned Popeyes as a formidable competitor in the quick-service restaurant industry.</p>

<p>The brand''s revival can be attributed to several key factors: authentic messaging, strategic social media campaigns, and a focus on product quality that resonates with modern consumers. The famous chicken sandwich launch became a cultural phenomenon, generating unprecedented buzz and long queues at Popeyes locations nationwide.</p>

<p>Cardinali''s approach emphasizes authenticity and bold creativity. Rather than following traditional fast-food marketing playbooks, Popeyes has carved out a unique identity that speaks to diverse audiences while maintaining its Louisiana heritage and culinary roots.</p>

<p>Industry analysts credit Popeyes'' success to this refreshing marketing approach, which has not only increased sales but also strengthened brand loyalty among consumers.</p>',
    '/images/destination3.jpg',
    'Michael Roberts',
    'active',
    NOW()
),

-- Article 4
(
    'Trip To Iqaluit In Nunavut A Canadian Arctic City',
    'trip-iqaluit-nunavut-canadian-arctic-city',
    'Experience the beauty and unique culture of Canada''s northernmost territories through an unforgettable Arctic adventure.',
    '<p>Iqaluit, the capital of Nunavut, offers one of the most unique travel experiences in North America. This remote Arctic city combines stunning natural beauty with rich Inuit culture, providing visitors with insights into life in Canada''s far north.</p>

<p>The journey to Iqaluit itself is an adventure, accessible only by air year-round. Once there, travelers are greeted by breathtaking landscapes of tundra, dramatic coastlines, and during winter months, the mesmerizing aurora borealis dancing across the night sky.</p>

<p>Cultural experiences abound in Iqaluit. Visitors can explore the local arts scene, sample traditional Inuit cuisine, and learn about centuries-old customs that continue to thrive in modern times. The city''s museums and cultural centers offer fascinating insights into Arctic life and history.</p>

<p>Wildlife enthusiasts will appreciate opportunities to spot Arctic wildlife, including seals, Arctic foxes, and various bird species. Summer months bring the midnight sun, allowing for extended exploration of this remarkable region.</p>

<p>Whether you''re seeking adventure, cultural immersion, or simply a destination unlike any other, Iqaluit promises an unforgettable Canadian Arctic experience.</p>',
    '/images/destination4.jpg',
    'Emma Thompson',
    'active',
    NOW()
),

-- Article 5
(
    'Hiding Like Counts Is The Greatest Change The Platform Has Ever Made',
    'hiding-like-counts-greatest-change-platform-ever-made',
    'Analyzing the impact of social media platforms hiding like counts and its effects on user behavior and mental health.',
    '<p>The decision by major social media platforms to hide like counts represents a significant shift in how we interact with digital content. This change, initially met with mixed reactions, has proven to be one of the most impactful updates in social media history.</p>

<p>Research shows that hidden like counts have reduced anxiety and pressure among users, particularly younger demographics who previously felt compelled to achieve certain engagement levels. Content creators report feeling more freedom to post authentic content without fixating on likes.</p>

<p>Mental health professionals have welcomed this change, noting positive effects on users'' self-esteem and overall well-being. The focus has shifted from quantitative validation to qualitative interactions, encouraging more meaningful engagement.</p>

<p>While some influencers initially worried about losing visible social proof, many have discovered that authentic engagement and genuine connections matter more than visible numbers. The change has democratized social media, making it less about popularity contests and more about content quality.</p>',
    '/images/destination5.jpg',
    'Jennifer Lee',
    'active',
    NOW()
),

-- Article 6
(
    'We Believe Apple Will Announce The iPhone 11 On This Day',
    'apple-announce-iphone-11-prediction',
    'Tech experts analyze patterns and predict the official announcement date for Apple''s next flagship iPhone.',
    '<p>Based on historical patterns and industry insights, tech analysts are confident about predicting Apple''s announcement date for the iPhone 11. Apple''s predictable September event schedule has become a highly anticipated annual tradition.</p>

<p>The tech giant typically unveils new iPhone models in early September, following a consistent pattern that includes keynote presentations, hands-on demonstrations, and immediate pre-order availability. This year should be no different.</p>

<p>Rumors suggest the iPhone 11 will feature significant camera improvements, enhanced processing power, and innovative features that maintain Apple''s competitive edge in the smartphone market. Leaked specifications indicate multiple models catering to different price points and user preferences.</p>

<p>Apple''s announcement events have become cultural phenomena, generating global attention and setting trends for the entire tech industry. Whether you''re an Apple enthusiast or casual observer, the iPhone 11 announcement promises exciting developments in mobile technology.</p>',
    '/images/destination6.jpg',
    'David Chen',
    'active',
    NOW()
);


-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Check inserted packages
SELECT COUNT(*) as total_packages FROM ts_packages WHERE status = 'active';

-- Check package days
SELECT COUNT(*) as total_package_days FROM ts_package_days;

-- Check package pricing
SELECT COUNT(*) as total_pricing_entries FROM ts_package_pricing;

-- Check inserted articles
SELECT COUNT(*) as total_articles FROM ts_articles WHERE status = 'active';

-- ============================================================================
-- COMPLETION MESSAGE
-- ============================================================================

SELECT '✅ Successfully inserted packages and blog posts!' as status,
       (SELECT COUNT(*) FROM ts_packages WHERE status = 'active') as packages_count,
       (SELECT COUNT(*) FROM ts_package_days) as itinerary_days_count,
       (SELECT COUNT(*) FROM ts_articles WHERE status = 'active') as articles_count;
