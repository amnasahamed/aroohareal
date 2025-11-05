/**
 * Insert Existing Static Content into Database
 * This file populates the database with all existing services and visas
 * from the static HTML pages so they can be managed through the admin panel.
 *
 * Run this file: mysql -u your_user -p your_database < backend/insert_existing_content.sql
 */

-- ============================================================================
-- SERVICES DATA
-- ============================================================================

-- Clear existing services (optional - remove if you want to keep existing data)
-- TRUNCATE TABLE ts_services;

INSERT INTO ts_services (title, icon_class, short_description, description, status, created_at) VALUES
('Advice & Support', 'flaticon-call', 'Travel worry free knowing that we''re here if you need us, 24 hours a day', 'Our dedicated support team is available around the clock to assist you with any travel-related queries or emergencies. Whether you need help with bookings, itinerary changes, or on-ground assistance, we''re just a call away.', 'active', NOW()),

('Air Ticketing', 'flaticon-global', 'Effortlessly book your flights with our streamlined air ticketing services.', 'We provide competitive pricing on domestic and international flights. Our air ticketing service ensures you get the best deals with flexible booking options, seat selection, and 24/7 support for any changes or cancellations.', 'active', NOW()),

('Hotel Accommodation', 'flaticon-building', 'Comfortable and stylish hotel accommodations tailored to your travel needs.', 'From budget-friendly stays to luxury resorts, we offer a wide range of accommodation options worldwide. Our partnerships with leading hotel chains ensure you get the best rates and premium service throughout your journey.', 'active', NOW()),

('Tour Packages', 'flaticon-location-pin', 'Explore the world with our curated tour packages designed for unforgettable experiences.', 'Discover handcrafted tour packages covering popular destinations across the globe. Each package includes accommodation, transportation, guided tours, and unique experiences tailored to your preferences and budget.', 'active', NOW()),

('MICE Tours', 'flaticon-briefcase', 'Your all-in-one solution for Meetings, Incentives, Conferences, and Exhibitions.', 'We specialize in organizing corporate events, conferences, and incentive trips. Our MICE services include venue selection, logistics management, team-building activities, and seamless execution to ensure your business events are successful.', 'active', NOW()),

('Edge-Ventures Tour', 'flaticon-mountain', 'Dive into adventure with authentic outdoor and nature-rich travel experiences.', 'For the adventure seekers, our Edge-Ventures tours offer thrilling experiences including trekking, wildlife safaris, camping, water sports, and more. Connect with nature and create unforgettable memories in the world''s most stunning landscapes.', 'active', NOW()),

('Party Hopping Tours', 'flaticon-cocktail', 'Craving nightlife? Let us plan the ultimate clubbing escape tailored just for you.', 'Experience the best nightlife across the globe with our Party Hopping tours. We curate exclusive access to top clubs, beach parties, music festivals, and entertainment venues, ensuring you have an unforgettable party experience.', 'active', NOW());


-- ============================================================================
-- CONSULATE VISAS DATA
-- ============================================================================

-- Clear existing visas (optional - remove if you want to keep existing data)
-- TRUNCATE TABLE ts_visas;

INSERT INTO ts_visas (country_name, visa_type, slug, image_url, processing_time, validity, price, description, requirements, category, display_order, status, created_at) VALUES

-- Consulate Visas
('United States of America', 'Tourist/Business', 'united-states-of-america', '/images/Consulate Visas/USA.png', '15-30 business days', '10 years (multiple entry)', 899.00, 'USA visa processing with expert guidance for tourist and business visits.', 'Valid passport (min 6 months)\nPassport-size photos\nDS-160 confirmation\nVisa interview appointment\nFinancial documents\nTravel itinerary', 'consulate', 1, 'active', NOW()),

('United Kingdom', 'Tourist/Business', 'united-kingdom', '/images/Consulate Visas/UK.png', '15-20 business days', '6 months - 2 years', 799.00, 'UK visa services for tourism, business, and family visits.', 'Valid passport\nPassport-size photos\nOnline application form\nFinancial statements\nAccommodation proof\nTravel history', 'consulate', 2, 'active', NOW()),

('China', 'Tourist/Business', 'china', '/images/Consulate Visas/China.jpg', '7-10 business days', '30-90 days', 399.00, 'China visa processing for tourism and business purposes.', 'Valid passport\nPassport photos\nVisa application form\nFlight booking\nHotel reservation\nInvitation letter (if business)', 'consulate', 3, 'active', NOW()),

('Schengen Visas', 'Tourist/Business', 'schengen-visas', '/images/Consulate Visas/Schengan.jpg', '10-15 business days', '90 days (within 180 days)', 599.00, 'Schengen visa for 26 European countries - France, Germany, Italy, Spain, and more.', 'Valid passport\nCompleted application form\nPassport photos\nTravel insurance\nFlight bookings\nAccommodation proof\nFinancial statements', 'consulate', 4, 'active', NOW()),

('Canada', 'Tourist/Business', 'canada', '/images/Consulate Visas/Canada.jpg', '20-30 business days', '6 months - 10 years', 699.00, 'Canada visitor visa for tourism, family visits, and business.', 'Valid passport\nApplication form\nPhotographs\nPurpose of visit letter\nFinancial proof\nTravel history\nBiometrics', 'consulate', 5, 'active', NOW()),

('Australia', 'Tourist/Business', 'australia', '/images/Consulate Visas/Australia.jpg', '15-25 business days', '3-12 months', 749.00, 'Australian visitor visa for tourism and business visits.', 'Valid passport\nOnline application\nPassport photos\nFinancial evidence\nHealth insurance\nTravel itinerary\nCharacter documents', 'consulate', 6, 'active', NOW()),

('Ireland', 'Tourist/Business', 'ireland', '/images/Consulate Visas/Ireland.jpg', '8-10 weeks', '90 days', 499.00, 'Ireland visitor visa processing with complete documentation support.', 'Valid passport\nApplication form\nPhotographs\nFinancial statements\nTravel insurance\nAccommodation details\nPurpose of visit', 'consulate', 7, 'active', NOW()),

('New Zealand', 'Tourist/Business', 'new-zealand', '/images/Consulate Visas/New Zealand.jpg', '15-20 business days', '9 months', 649.00, 'New Zealand visitor visa for tourism and business purposes.', 'Valid passport\nOnline application\nPhotos\nFinancial proof\nTravel plans\nHealth requirements\nCharacter certificate', 'consulate', 8, 'active', NOW()),

('South Africa', 'Tourist', 'south-africa', '/images/Consulate Visas/South Africa.jpg', '10-15 business days', '90 days', 449.00, 'South African tourist visa with hassle-free processing.', 'Valid passport\nApplication form\nPassport photos\nYellow fever certificate\nFlight bookings\nHotel confirmation\nFinancial proof', 'consulate', 9, 'active', NOW()),

('Turkey', 'Tourist/Business', 'turkey', '/images/Consulate Visas/Turkey.jpg', '5-7 business days', '90 days', 299.00, 'Turkey visa processing for tourism and business visits.', 'Valid passport\nApplication form\nPassport photos\nFlight booking\nHotel reservation\nFinancial statements', 'consulate', 10, 'active', NOW()),

('Philippines', 'Tourist', 'philippines', '/images/Consulate Visas/Philippines.jpg', '7-10 business days', '59 days', 349.00, 'Philippines tourist visa with quick processing.', 'Valid passport\nApplication form\nPassport-size photos\nReturn flight tickets\nHotel booking\nBank statements', 'consulate', 11, 'active', NOW()),

('Nigeria', 'Business Visa', 'nigeria', '/images/Consulate Visas/Nigeria.jpg', '10-15 business days', '90 days', 699.00, 'Nigeria business visa with complete assistance.', 'Valid passport\nInvitation letter\nBusiness registration\nPassport photos\nYellow fever certificate\nFlight bookings\nFinancial proof', 'consulate', 12, 'active', NOW()),

('Montenegro', 'Tourist', 'montenegro', '/images/Consulate Visas/Montenegro.jpg', '5-7 business days', '90 days', 249.00, 'Montenegro tourist visa processing.', 'Valid passport\nApplication form\nPassport photos\nTravel insurance\nFlight booking\nAccommodation proof', 'consulate', 13, 'active', NOW()),

('Russia', 'Tourist/Business', 'russia', '/images/Consulate Visas/Russia.jpg', '10-15 business days', '30 days', 599.00, 'Russian visa for tourism and business purposes.', 'Valid passport\nInvitation letter\nVisa application\nPassport photos\nTravel insurance\nFlight bookings\nHotel voucher', 'consulate', 14, 'active', NOW()),

('Cambodia', 'Tourist', 'cambodia', '/images/Consulate Visas/Combodia.jpg', '5-7 business days', '30 days', 199.00, 'Cambodia tourist visa with quick approval.', 'Valid passport\nPassport-size photo\nVisa application form\nFlight booking\nHotel reservation', 'consulate', 15, 'active', NOW()),

('Lebanon', 'Tourist', 'lebanon', '/images/Consulate Visas/Lebanon.jpg', '7-10 business days', '30 days', 299.00, 'Lebanon tourist visa processing.', 'Valid passport\nApplication form\nPassport photos\nFlight tickets\nHotel confirmation\nFinancial proof', 'consulate', 16, 'active', NOW()),

('Japan', 'Tourist/Business', 'japan-consulate', '/images/Consulate Visas/Japan.jpg', '7-10 business days', '90 days', 449.00, 'Japan visa for tourism and business visits.', 'Valid passport\nApplication form\nPhotograph\nFlight itinerary\nHotel bookings\nFinancial documents\nEmployment certificate', 'consulate', 17, 'active', NOW()),

('Tunisia', 'Tourist', 'tunisia', '/images/Consulate Visas/Flag-Tunisia.jpg', '5-7 business days', '90 days', 199.00, 'Tunisia tourist visa with easy processing.', 'Valid passport\nApplication form\nPassport photos\nFlight booking\nHotel reservation\nTravel insurance', 'consulate', 18, 'active', NOW());


-- ============================================================================
-- ONLINE/E-VISAS DATA
-- ============================================================================

INSERT INTO ts_visas (country_name, visa_type, slug, image_url, processing_time, validity, price, description, requirements, category, display_order, status, created_at) VALUES

-- Online Visas
('Singapore', 'E-Visa', 'singapore', '/images/E-Visa/Singapore.jpg', '2-3 business days', '30 days', 149.00, 'Singapore e-Visa with instant online processing.', 'Valid passport\nRecent photograph\nFlight bookings\nHotel confirmation\nFinancial proof', 'online', 1, 'active', NOW()),

('Malaysia', 'E-Visa', 'malaysia', '/images/E-Visa/malaysia.jpg', '2-3 business days', '30 days', 99.00, 'Malaysia e-Visa for hassle-free online application.', 'Valid passport\nPassport photo\nFlight details\nAccommodation proof', 'online', 2, 'active', NOW()),

('Vietnam', 'E-Visa', 'vietnam', '/images/E-Visa/Vietnam.jpg', '3-5 business days', '30 days (single entry)', 129.00, 'Vietnam e-Visa with quick online approval.', 'Valid passport\nDigital photograph\nEntry/Exit dates\nPort of entry details', 'online', 3, 'active', NOW()),

('India', 'E-Visa', 'india', '/images/E-Visa/India.jpg', '3-5 business days', '60 days', 179.00, 'India e-Visa for tourism, business, and medical purposes.', 'Valid passport\nDigital photo\nReturn flight ticket\nHotel booking\nFinancial documents', 'online', 4, 'active', NOW()),

('Armenia', 'E-Visa', 'armenia', '/images/E-Visa/Armenia.jpg', '2-3 business days', '120 days', 99.00, 'Armenia e-Visa with online processing.', 'Valid passport\nPassport-size photo\nTravel insurance', 'online', 5, 'active', NOW()),

('Georgia', 'E-Visa', 'georgia', '/images/E-Visa/Georgia.jpg', '2-3 business days', '90 days', 89.00, 'Georgia e-Visa for easy online application.', 'Valid passport\nDigital photograph\nTravel itinerary', 'online', 6, 'active', NOW()),

('Azerbaijan', 'E-Visa', 'azerbaijan', '/images/E-Visa/Azerbaijan.jpg', '3-5 business days', '90 days', 149.00, 'Azerbaijan e-Visa with quick processing.', 'Valid passport\nPassport photo\nFlight booking\nHotel reservation', 'online', 7, 'active', NOW()),

('Uzbekistan', 'E-Visa', 'uzbekistan', '/images/E-Visa/Uzbekistan.jpg', '2-3 business days', '30 days', 99.00, 'Uzbekistan e-Visa for tourism.', 'Valid passport\nDigital photograph\nTravel dates', 'online', 8, 'active', NOW()),

('Qatar', 'E-Visa', 'qatar', '/images/E-Visa/Qatar.jpg', '2-4 business days', '30 days', 199.00, 'Qatar e-Visa with online application.', 'Valid passport\nPassport photo\nFlight details\nHotel booking\nFinancial proof', 'online', 9, 'active', NOW()),

('Egypt', 'E-Visa', 'egypt', '/images/E-Visa/Egypt.jpg', '5-7 business days', '90 days', 149.00, 'Egypt e-Visa for tourism.', 'Valid passport\nDigital photo\nFlight itinerary\nHotel confirmation', 'online', 10, 'active', NOW()),

('Saudi Arabia', 'E-Visa', 'saudi-arabia', '/images/E-Visa/Saudi Arabia.jpg', '24-48 hours', '1 year (multiple entry)', 499.00, 'Saudi Arabia e-Visa for tourism.', 'Valid passport\nDigital photograph\nTravel insurance\nAccommodation details', 'online', 11, 'active', NOW()),

('Kyrgyzstan', 'E-Visa', 'kyrgyzstan', '/images/E-Visa/Kyrgyzstan.jpg', '2-3 business days', '90 days', 119.00, 'Kyrgyzstan e-Visa with easy online processing.', 'Valid passport\nPassport-size photo\nTravel dates', 'online', 12, 'active', NOW()),

('Oman', 'E-Visa', 'oman', '/images/E-Visa/Oman.jpg', '2-3 business days', '30 days', 179.00, 'Oman e-Visa for tourism.', 'Valid passport\nDigital photo\nFlight booking\nHotel confirmation', 'online', 13, 'active', NOW()),

('Morocco', 'E-Visa', 'morocco', '/images/E-Visa/Morrocco.jpg', '3-5 business days', '90 days', 149.00, 'Morocco e-Visa processing.', 'Valid passport\nPassport photo\nFlight details\nAccommodation proof', 'online', 14, 'active', NOW()),

('Kuwait', 'E-Visa', 'kuwait', '/images/E-Visa/Kuwait.jpg', '2-4 business days', '90 days', 199.00, 'Kuwait e-Visa with online application.', 'Valid passport\nDigital photograph\nSponsorship letter\nFlight booking', 'online', 15, 'active', NOW()),

('Kenya', 'E-Visa', 'kenya', '/images/E-Visa/Kenya.jpg', '2-3 business days', '90 days', 169.00, 'Kenya e-Visa for tourism.', 'Valid passport\nPassport photo\nYellow fever certificate\nFlight itinerary', 'online', 16, 'active', NOW()),

('Togo', 'E-Visa', 'togo', '/images/E-Visa/Togo.jpg', '3-5 business days', '7 days', 119.00, 'Togo e-Visa with quick approval.', 'Valid passport\nDigital photograph\nYellow fever certificate', 'online', 17, 'active', NOW()),

('Hong Kong', 'E-Visa', 'hong-kong', '/images/E-Visa/Hong Kong.jpg', '2-3 business days', '14-90 days', 99.00, 'Hong Kong e-Visa for tourism.', 'Valid passport\nPassport photo\nFlight booking\nHotel reservation', 'online', 18, 'active', NOW()),

('Japan', 'E-Visa', 'japan-online', '/images/E-Visa/Japan.jpg', '3-5 business days', '90 days', 199.00, 'Japan e-Visa for eligible countries.', 'Valid passport\nDigital photo\nFlight itinerary\nHotel bookings\nFinancial proof', 'online', 19, 'active', NOW()),

('Thailand', 'E-Visa', 'thailand', '/images/E-Visa/Thailand.jpg', '3-5 business days', '60 days', 149.00, 'Thailand e-Visa with online application.', 'Valid passport\nPassport-size photo\nFlight booking\nHotel confirmation\nFinancial documents', 'online', 20, 'active', NOW()),

('Indonesia', 'E-Visa', 'indonesia', '/images/E-Visa/Indonesia.jpg', '2-3 business days', '30 days', 129.00, 'Indonesia e-Visa for tourism.', 'Valid passport\nDigital photograph\nReturn flight ticket\nAccommodation proof', 'online', 21, 'active', NOW());


-- ============================================================================
-- VERIFICATION QUERIES
-- ============================================================================

-- Check inserted services
SELECT COUNT(*) as total_services FROM ts_services WHERE status = 'active';

-- Check inserted consulate visas
SELECT COUNT(*) as total_consulate_visas FROM ts_visas WHERE category = 'consulate' AND status = 'active';

-- Check inserted online visas
SELECT COUNT(*) as total_online_visas FROM ts_visas WHERE category = 'online' AND status = 'active';

-- Total visas
SELECT COUNT(*) as total_visas FROM ts_visas WHERE status = 'active';

-- ============================================================================
-- COMPLETION MESSAGE
-- ============================================================================

SELECT '✅ Successfully inserted all existing content!' as status,
       (SELECT COUNT(*) FROM ts_services WHERE status = 'active') as services_count,
       (SELECT COUNT(*) FROM ts_visas WHERE category = 'consulate' AND status = 'active') as consulate_visas_count,
       (SELECT COUNT(*) FROM ts_visas WHERE category = 'online' AND status = 'active') as online_visas_count;
