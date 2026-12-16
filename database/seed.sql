-- UCHIYAT Seed Data
-- Contains structural defaults and clearly labelled DRAFT / DEMO content.
-- No fake reviews, no invented property claims, and NO default admin password.
-- Create the first Super Admin via install.php.

SET NAMES utf8mb4;

-- Site Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`) VALUES
('brand_name', 'UCHIYAT', 'general'),
('tagline', 'Come for the mountains. Stay for the feeling.', 'general'),
('location_short', 'Deghat, Almora, Uttarakhand, India', 'general'),
('address_full', 'Deghat, Tehsil Syalde, District Almora, Uttarakhand, India (Exact landmark & pin to be verified by owner)', 'contact'),
('phone_display', '+91 7906681573', 'contact'),
('phone_raw', '917906681573', 'contact'),
('whatsapp_number', '917906681573', 'contact'),
('email_public', 'hello@uchiyat.example (Draft - update with verified email)', 'contact'),
('map_embed_url', '', 'contact'),
('map_directions_url', 'https://maps.google.com/?q=Deghat,Almora,Uttarakhand', 'contact'),
('announcement_text', 'Enquiry-only bookings: All stays and experiences are confirmed manually by the host.', 'general'),
('announcement_enabled', '1', 'general'),
('color_forest', '#1F3A2E', 'theme'),
('color_cream', '#F7F3EB', 'theme'),
('color_earth', '#7A5438', 'theme'),
('color_charcoal', '#222624', 'theme'),
('footer_copyright', '© UCHIYAT · Deghat, Almora, Uttarakhand. All rights reserved.', 'general'),
('maintenance_mode', '0', 'system'),
('robots_allow_oai_searchbot', '1', 'seo'),
('robots_allow_gptbot', '0', 'seo'),
('sitemap_enabled', '1', 'seo')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- Pages
INSERT INTO `pages` (`slug`, `title`, `subtitle`, `template`, `content`, `meta_title`, `meta_description`, `is_indexable`, `status`) VALUES
('home', 'UCHIYAT — Kumaoni Homestay, Café & Mountain Experiences', 'Deghat, Almora, Uttarakhand', 'home', 'Welcome to UCHIYAT in Deghat, Almora.', 'UCHIYAT | Kumaoni Homestay & Mountain Café in Deghat, Almora', 'Enquire for a peaceful Kumaoni homestay, work-from-hills café, local experiences, and travel planning in Deghat, Almora, Uttarakhand.', 1, 'published'),
('homestay', 'Kumaoni Homestay in Deghat', 'Warm rooms, mountain air, and unhurried Kumaoni hospitality.', 'homestay', 'Draft overview: UCHIYAT offers homestay accommodation in Deghat, Almora. Room inventory, facilities, and seasonal rates are managed by the host and confirmed upon enquiry.', 'Kumaoni Homestay in Deghat, Almora | UCHIYAT', 'Stay at UCHIYAT homestay in Deghat, Almora. View room options, verified amenities, and send a direct stay enquiry.', 1, 'published'),
('cafe', 'Work-from-Hills Café', 'Local Kumaoni flavours, warm beverages, and quiet mountain seating.', 'cafe', 'Draft overview: Our café serves simple mountain meals and beverages. Menu items, seasonal availability, and workspace facilities should be confirmed with the host prior to arrival.', 'Mountain Café in Deghat, Almora | UCHIYAT', 'Explore the UCHIYAT café menu in Deghat, Almora. Freshly prepared local dishes and beverages; enquire for group meals or workation stays.', 1, 'published'),
('camping', 'Camping (Subject to Verification)', 'Outdoor stays offered only where locally permitted and seasonally safe.', 'camping', 'Notice: Camping options are listed as draft/verification-pending. Availability depends on weather, terrain safety, and local authorization. Please enquire directly with the host.', 'Camping near Deghat, Almora | UCHIYAT', 'Enquire about seasonal camping availability near Deghat, Almora. Offered only when operationally and legally cleared.', 1, 'published'),
('experiences', 'Local Kumaoni Experiences', 'Guided village walks, cultural mornings, and slow nature immersion.', 'experiences', 'Discover the rhythms of Deghat and surrounding Kumaon valleys through host-guided local experiences. All activities depend on season and weather.', 'Local Experiences in Deghat, Almora | UCHIYAT', 'Explore authentic Kumaoni village walks, local food sessions, and nature experiences around Deghat, Almora.', 1, 'published'),
('packages', 'Curated Stay & Travel Packages', 'Flexible itineraries tailored for Delhi NCR, Rajasthan, and North India travellers.', 'packages', 'Browse draft itinerary templates for weekend and extended mountain stays. Every package is customized and confirmed manually after enquiry.', 'Kumaon Stay Packages from Delhi NCR & North India | UCHIYAT', 'View UCHIYAT stay and local exploration packages in Deghat, Almora. Request custom pricing and dates directly.', 1, 'published'),
('destinations', 'Destinations Around Deghat & Almora', 'Explore the quieter corners of Kumaon.', 'destinations', 'Deghat sits in the peaceful western hills of Almora district, offering access to cultural towns, valleys, and ridges across Kumaon.', 'Places to Visit Around Deghat & Almora | UCHIYAT', 'Destination guides for Deghat, Dwarahat, Chaukhutia, and Almora in Uttarakhand. Plan a slower Kumaon journey.', 1, 'published'),
('gallery', 'Photo Gallery', 'Moments from Deghat and Kumaon.', 'gallery', 'A curated visual collection. Owner-supplied property photographs are prioritized; any destination imagery is clearly captioned.', 'Photo Gallery | UCHIYAT Deghat, Almora', 'View photographs of UCHIYAT and the surrounding landscapes of Deghat and Almora.', 1, 'published'),
('about', 'About UCHIYAT', 'Our story, Kumaoni roots, and enquiry-first hospitality.', 'about', 'UCHIYAT is conceived as a calm, authentic mountain space in Deghat, Almora, Uttarakhand. Rather than automated mass bookings, we believe in personal conversations with every guest before confirming a stay, so your travel timing, room expectations, and local weather are aligned.', 'About UCHIYAT | Deghat, Almora, Uttarakhand', 'Learn about UCHIYAT, our Kumaoni hospitality philosophy in Deghat, Almora, and how manual host confirmation works.', 1, 'published'),
('travel-guides', 'Kumaon Travel Guides & Route Planning', 'Practical planning notes for travellers from Delhi NCR, Jaipur/Rajasthan, and North India.', 'travel-guides', 'Planning a trip to Deghat and Almora requires checking seasonal road conditions and daylight driving hours. Verify exact route timings and distances with the host before departure.', 'Travel Guides to Deghat & Almora | UCHIYAT', 'Route planning and travel guides for reaching Deghat, Almora from Delhi NCR, Jaipur, and North India.', 1, 'published'),
('contact', 'Contact & Enquiry', 'Reach UCHIYAT directly via enquiry form, phone, or WhatsApp.', 'contact', 'Have questions about dates, rooms, café hours, or reaching Deghat? Send an enquiry below or message us on WhatsApp at +91 7906681573.', 'Contact UCHIYAT | Deghat, Almora Enquiry', 'Send a stay or package enquiry to UCHIYAT in Deghat, Almora. Phone & WhatsApp: +91 7906681573.', 1, 'published'),
('faqs', 'Frequently Asked Questions', 'Clear answers about enquiries, stays, travel, and policies.', 'faqs', 'Find answers to common questions about booking enquiries, manual host confirmation, reaching Deghat, and local facilities.', 'FAQs | UCHIYAT Homestay Deghat', 'Frequently asked questions about UCHIYAT homestay, café, enquiries, and travel to Deghat, Almora.', 1, 'published'),
('privacy-policy', 'Privacy Policy', 'How we collect and use your enquiry information.', 'legal', '<h2>Privacy Policy (Draft — Review Before Launch)</h2><p>UCHIYAT collects only the personal information you voluntarily submit through our enquiry form: your name, phone number, optional email address, preferred dates, guest count, and message.</p><h3>How We Use Your Information</h3><p>Your details are used solely to respond to your hospitality enquiry, check manual availability, and coordinate your stay or experience via phone, WhatsApp, or email. We do not sell, rent, or publicly display customer contact details.</p><h3>Data Retention & Removal</h3><p>You may request deletion of your enquiry records at any time by contacting us at +91 7906681573.</p>', 'Privacy Policy | UCHIYAT', 'Privacy policy explaining how UCHIYAT collects, stores, and uses guest enquiry data.', 1, 'published'),
('terms', 'Terms of Use & Enquiry Policy', 'Important terms regarding enquiries and manual confirmation.', 'legal', '<h2>Terms & Conditions (Draft — Review Before Launch)</h2><p>Submitting an enquiry on the UCHIYAT website does not constitute a confirmed reservation or binding booking contract. All stays, camping, café group bookings, and packages are subject to manual host confirmation.</p><p>Published descriptions, draft itineraries, and pricing labels are subject to verification and seasonal updates.</p>', 'Terms & Conditions | UCHIYAT', 'Terms of use and manual enquiry confirmation policy for UCHIYAT.', 1, 'published'),
('cancellation-policy', 'Cancellation & Rescheduling Policy', 'Host-confirmed cancellation terms.', 'legal', '<h2>Cancellation Policy (Draft — Owner to Finalize)</h2><p>Because UCHIYAT operates on manual host confirmation, cancellation and rescheduling terms are shared directly when your stay is confirmed. Please contact +91 7906681573 as early as possible if your travel plans change.</p>', 'Cancellation Policy | UCHIYAT', 'Cancellation and rescheduling policy for UCHIYAT stays in Deghat, Almora.', 1, 'published')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- Homepage Sections (Exact PRD Order)
INSERT INTO `page_sections` (`page_id`, `section_key`, `section_type`, `title`, `subtitle`, `body`, `cta_label`, `cta_url`, `secondary_cta_label`, `secondary_cta_url`, `overlay_opacity`, `spacing`, `theme`, `sort_order`, `is_visible`)
SELECT p.id, s.section_key, s.section_type, s.title, s.subtitle, s.body, s.cta_label, s.cta_url, s.secondary_cta_label, s.secondary_cta_url, s.overlay_opacity, s.spacing, s.theme, s.sort_order, s.is_visible
FROM `pages` p
CROSS JOIN (
  SELECT 'hero' AS section_key, 'hero' AS section_type, 'Come for the mountains. Stay for the feeling.' AS title, 'Deghat, Almora, Uttarakhand' AS subtitle, 'An authentic Kumaoni homestay, mountain café, and slow-travel base in the quiet hills of Almora. Every stay is personally confirmed by your host.' AS body, 'Send Stay Enquiry' AS cta_label, '/contact#enquiry' AS cta_url, 'WhatsApp Host' AS secondary_cta_label, 'https://wa.me/917906681573' AS secondary_cta_url, 0.50 AS overlay_opacity, 'spacious' AS spacing, 'forest' AS theme, 10 AS sort_order, 1 AS is_visible
  UNION ALL SELECT 'intro', 'intro', 'Slow Kumaoni Hospitality in Deghat', 'About UCHIYAT', 'Set away from crowded hill stations, UCHIYAT brings together warm Kumaoni living, honest mountain food, and unhurried valley views. Note: Property facilities, exact tariffs, and local route details are verified directly with you during enquiry.', 'Read Our Story', '/about', NULL, NULL, 0.00, 'normal', 'cream', 20, 1
  UNION ALL SELECT 'homestay', 'homestay', 'The Homestay', 'Restful Mountain Rooms', 'Simple, comfortable spaces designed for rest, reading, and waking up to clear Almora mornings. View room details and request availability.', 'Explore Homestay', '/homestay', NULL, NULL, 0.00, 'normal', 'white', 30, 1
  UNION ALL SELECT 'cafe', 'cafe', 'Work-from-Hills Café', 'Coffee, Local Plates & Quiet Corners', 'Whether you are stopping by for pahadi chai and local snacks or spending a quiet afternoon with your laptop, our café welcomes you.', 'View Café Menu', '/cafe', NULL, NULL, 0.00, 'normal', 'cream', 40, 1
  UNION ALL SELECT 'camping', 'camping', 'Mountain Camping (Subject to Verification)', 'Seasonal & Permit-Cleared Only', 'Outdoor camping is offered strictly when seasonal weather and local authorizations permit. Contact us to check current feasibility.', 'Check Camping Status', '/camping', NULL, NULL, 0.00, 'normal', 'earth', 50, 1
  UNION ALL SELECT 'experiences', 'experiences', 'Local Experiences', 'Walks, Culture & Nature', 'Explore Deghat on foot, learn about Kumaoni traditions, and experience rural Uttarakhand at a gentle pace.', 'See Experiences', '/experiences', NULL, NULL, 0.00, 'normal', 'white', 60, 1
  UNION ALL SELECT 'packages', 'packages', 'Curated Packages', 'Tailored for Delhi NCR, Rajasthan & North India', 'Draft multi-day stay ideas combining homestay comfort, local meals, and Kumaon sightseeing. Customized after enquiry.', 'View Packages', '/packages', NULL, NULL, 0.00, 'normal', 'cream', 70, 1
  UNION ALL SELECT 'destinations', 'destinations', 'Explore Kumaon Around Deghat', 'Destinations & Travel Guides', 'Plan your journey through Deghat, Dwarahat, Chaukhutia, and Almora with practical, honest travel notes.', 'Explore Destinations', '/destinations', 'Travel Guides', '/travel-guides', 0.00, 'normal', 'forest', 80, 1
  UNION ALL SELECT 'food_culture', 'food_culture', 'Kumaoni Food & Culture', 'Rooted in Almora', 'From traditional Kumaoni flavours to quiet village rhythms, our kitchen and hospitality celebrate local heritage without staging it.', 'Discover Café & Culture', '/cafe', NULL, NULL, 0.00, 'normal', 'cream', 90, 1
  UNION ALL SELECT 'testimonials', 'testimonials', 'Guest Notes', 'Moderated & Verified Only', 'Only genuine, host-approved guest notes are published here. We never display invented ratings or unverified reviews.', 'Enquire With Us', '/contact', NULL, NULL, 0.00, 'normal', 'white', 100, 1
  UNION ALL SELECT 'gallery', 'gallery', 'Scenes from Deghat', 'Photo Gallery', 'Browse owner-supplied photography and accurately captioned destination views.', 'Open Gallery', '/gallery', NULL, NULL, 0.00, 'normal', 'cream', 110, 1
  UNION ALL SELECT 'faqs', 'faqs', 'Frequently Asked Questions', 'Before You Travel', 'Clear answers about manual booking confirmation, reaching Deghat, and what to expect.', 'Read All FAQs', '/faqs', NULL, NULL, 0.00, 'normal', 'white', 120, 1
  UNION ALL SELECT 'location', 'location', 'Finding UCHIYAT in Deghat, Almora', 'Location & Travel Planning', 'Located in Deghat, Almora, Uttarakhand. Exact landmark coordinates and seasonal road guidance are shared upon enquiry.', 'View Travel Guides', '/travel-guides', 'Open Contact & Map', '/contact', 0.00, 'normal', 'cream', 130, 1
  UNION ALL SELECT 'cta', 'cta', 'Ready to Plan Your Mountain Stay?', 'Personal Host Confirmation', 'Send your preferred dates and group size. No online payment required—your host will reply directly to confirm.', 'Submit Enquiry', '/contact#enquiry', 'Chat on WhatsApp', 'https://wa.me/917906681573', 0.45, 'spacious', 'forest', 140, 1
) s
WHERE p.slug = 'home'
AND NOT EXISTS (SELECT 1 FROM `page_sections` ps WHERE ps.page_id = p.id AND ps.section_key = s.section_key);

-- Navigation Items
INSERT INTO `navigation_items` (`parent_id`, `label`, `url`, `is_external`, `open_new_tab`, `sort_order`, `is_visible`) VALUES
(NULL, 'Home', '/', 0, 0, 1, 1),
(NULL, 'Homestay', '/homestay', 0, 0, 2, 1),
(NULL, 'Café', '/cafe', 0, 0, 3, 1),
(NULL, 'Experiences', '/experiences', 0, 0, 4, 1),
(NULL, 'Packages', '/packages', 0, 0, 5, 1),
(NULL, 'Destinations', '/destinations', 0, 0, 6, 1),
(NULL, 'Travel Guides', '/travel-guides', 0, 0, 7, 1),
(NULL, 'Gallery', '/gallery', 0, 0, 8, 1),
(NULL, 'About', '/about', 0, 0, 9, 1),
(NULL, 'Contact', '/contact', 0, 0, 10, 1);

-- Rooms (Draft / Demo until owner verifies)
INSERT INTO `rooms` (`slug`, `name`, `short_description`, `description`, `capacity_adults`, `capacity_children`, `price_label`, `is_featured`, `status`, `sort_order`) VALUES
('kumaon-ridge-room-draft', 'Kumaon Ridge Room (Draft)', 'Draft listing: Mountain-facing homestay room for couples or solo travellers. Owner to verify final room name, bed setup, and tariff.', 'This is a draft room template. Please update with verified room dimensions, attached bathroom details, heating availability, and confirmed seasonal pricing in Admin CMS.', 2, 1, 'Request price', 1, 'published', 1),
('deghat-family-suite-draft', 'Deghat Family Room (Draft)', 'Draft listing: Spacious family stay option. Owner to verify exact bed count, amenities, and tariff.', 'This is a draft room template for families or small groups. Update with verified owner photos and confirmed amenities before publishing final rates.', 4, 2, 'Request price', 1, 'published', 2)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `room_amenities` (`room_id`, `amenity_name`, `is_verified`, `sort_order`)
SELECT r.id, a.amenity_name, 0, a.sort_order
FROM `rooms` r
CROSS JOIN (
  SELECT 'Clean mountain-view windows (Owner to verify)' AS amenity_name, 1 AS sort_order
  UNION ALL SELECT 'Attached washroom (Owner to verify)', 2
  UNION ALL SELECT 'Hot water availability (Owner to verify)', 3
  UNION ALL SELECT 'Work desk / Wi-Fi status (Owner to verify speed)', 4
) a
WHERE NOT EXISTS (SELECT 1 FROM `room_amenities` ra WHERE ra.room_id = r.id);

-- Café Categories & Items (Draft)
INSERT INTO `cafe_categories` (`name`, `description`, `sort_order`, `is_visible`) VALUES
('Hot Beverages (Draft)', 'Mountain teas, coffee, and warm infusions.', 1, 1),
('Kumaoni & Light Plates (Draft)', 'Freshly prepared homestyle dishes (subject to daily kitchen availability).', 2, 1);

INSERT INTO `cafe_items` (`category_id`, `name`, `description`, `price_label`, `dietary_tag`, `is_featured`, `status`, `sort_order`)
SELECT c.id, 'Pahadi Adrak Chai (Draft)', 'Fresh ginger and tea brewed to order. Price to be confirmed by owner.', 'Ask at café', 'Veg', 1, 'published', 1
FROM `cafe_categories` c WHERE c.name LIKE 'Hot Beverages%' LIMIT 1;

INSERT INTO `cafe_items` (`category_id`, `name`, `description`, `price_label`, `dietary_tag`, `is_featured`, `status`, `sort_order`)
SELECT c.id, 'Kumaoni Homestyle Thali (Draft)', 'Seasonal local grains, dal, and sabzi prepared fresh on prior request.', 'Ask at café', 'Veg', 1, 'published', 2
FROM `cafe_categories` c WHERE c.name LIKE 'Kumaoni%' LIMIT 1;

-- Camping Options (Draft — strictly marked subject to verification)
INSERT INTO `camping_options` (`slug`, `name`, `short_description`, `description`, `inclusions`, `safety_permit_note`, `price_label`, `status`, `sort_order`) VALUES
('seasonal-valley-camping-draft', 'Seasonal Outdoor Camping (Draft — Pending Verification)', 'Offered only when weather, terrain safety, and local permissions are confirmed.', 'Camping at UCHIYAT is currently a draft offering. Please enquire directly to confirm whether camping is operationally active for your dates.', 'To be confirmed by host upon enquiry.', 'Strictly subject to local authorization, weather, and seasonal safety checks.', 'Request price', 'published', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Experiences (Draft)
INSERT INTO `experiences` (`slug`, `title`, `duration_label`, `short_description`, `description`, `inclusions`, `price_label`, `is_featured`, `status`, `sort_order`) VALUES
('deghat-village-walk-draft', 'Deghat Village & Ridge Walk (Draft)', 'Duration on request', 'A slow morning walk along local footpaths around Deghat to experience rural Kumaoni life.', 'Guided by a local host. Route and duration depend on guest comfort and weather conditions.', 'Local host accompaniment (confirm details on enquiry).', 'Request price', 1, 'published', 1),
('kumaoni-kitchen-session-draft', 'Kumaoni Home Kitchen Session (Draft)', 'Duration on request', 'Learn about traditional Kumaoni ingredients and seasonal cooking with the host family.', 'Subject to host availability and advance request.', 'Ingredients and tasting (confirm details on enquiry).', 'Request price', 1, 'published', 2)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- Packages & Days (Draft)
INSERT INTO `packages` (`slug`, `title`, `duration_label`, `audience_tag`, `short_description`, `description`, `inclusions`, `exclusions`, `price_label`, `is_featured`, `status`, `sort_order`) VALUES
('kumaon-slow-weekend-draft', 'Kumaon Slow Stay Package (Draft)', 'Custom (e.g. 2–3 Nights)', 'Delhi NCR & North India', 'Draft weekend retreat combining homestay rest, café meals, and a guided village walk.', 'Designed for travellers looking to unwind away from crowded tourist hubs. Final itinerary and pricing are confirmed manually by the host.', 'Homestay accommodation (category on request)\nMeals as agreed during confirmation\nLocal orientation walk', 'Transport to/from Deghat unless arranged separately\nPersonal expenses', 'Request price', 1, 'published', 1)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

INSERT INTO `package_days` (`package_id`, `day_number`, `title`, `description`)
SELECT p.id, d.day_number, d.title, d.description
FROM `packages` p
CROSS JOIN (
  SELECT 1 AS day_number, 'Arrival in Deghat & Mountain Welcome (Draft)' AS title, 'Arrive at UCHIYAT, settle into your room, enjoy warm tea at the café, and take an unhurried evening view of the hills.' AS description
  UNION ALL SELECT 2, 'Village Walk & Slow Kumaon Day (Draft)', 'Morning walk around Deghat, homestyle Kumaoni lunch, and quiet afternoon reading or remote work.'
  UNION ALL SELECT 3, 'Morning Views & Departure (Draft)', 'Early mountain tea, breakfast, and onward journey.'
) d
WHERE p.slug = 'kumaon-slow-weekend-draft'
AND NOT EXISTS (SELECT 1 FROM `package_days` pd WHERE pd.package_id = p.id);

-- Destinations & Travel Guides (Draft — no invented distances/travel times)
INSERT INTO `destinations` (`slug`, `name`, `region`, `guide_type`, `short_description`, `content`, `travel_note`, `meta_title`, `meta_description`, `is_featured`, `status`, `sort_order`) VALUES
('deghat-almora', 'Deghat Valley & Surrounds', 'Almora, Uttarakhand', 'destination', 'A quiet Kumaoni settlement in Almora district, known for peaceful hillsides and rural hospitality.', '<p>Deghat offers a calm alternative to busier hill stations in Uttarakhand. Guests come here for clean air, terraced hills, and slow mornings.</p><p><em>Note: Exact local viewpoints, road conditions, and walking trails should be confirmed with your host based on the season.</em></p>', 'Verify seasonal weather and local road conditions before travel.', 'Deghat, Almora Travel Guide | UCHIYAT', 'Discover Deghat in Almora, Uttarakhand — a peaceful Kumaon destination for slow stays and nature walks.', 1, 'published', 1),
('dwarahat-chaukhutia-kumaon', 'Dwarahat & Chaukhutia Circuit', 'Almora, Uttarakhand', 'destination', 'Cultural towns and valleys in the wider Almora region.', '<p>Dwarahat and Chaukhutia are notable regional centres in Almora district, offering glimpses of Kumaoni heritage and valley landscapes.</p><p><em>Travel times and route conditions vary by season; please confirm current road status with the host before planning a day trip.</em></p>', 'Ask host for current local route advice before departing.', 'Dwarahat & Chaukhutia Guide | UCHIYAT Almora', 'Explore Dwarahat and Chaukhutia near Deghat, Almora in Kumaon.', 1, 'published', 2),
('delhi-ncr-to-deghat-guide', 'Planning Your Trip from Delhi NCR to Deghat (Draft)', 'Delhi NCR -> Almora', 'travel_guide', 'Practical planning checklist for travellers driving or taking rail/road transport from Delhi NCR.', '<p>Travellers from Delhi NCR typically plan an early morning departure to allow comfortable daylight driving in the hills.</p><ul><li>Confirm your preferred route and latest road conditions with the host 24–48 hours before departure.</li><li>Plan hill driving during daylight hours only.</li><li>Carry warm layers even outside peak winter months.</li></ul><p><em>Exact distances and travel durations are intentionally omitted until verified for your specific vehicle and route.</em></p>', 'Confirm live road status and exact pickup/landmark details with +91 7906681573.', 'Delhi NCR to Deghat, Almora Travel Guide | UCHIYAT', 'Practical travel planning guide for reaching Deghat, Almora from Delhi NCR.', 1, 'published', 3),
('rajasthan-north-india-to-kumaon', 'Travelling from Jaipur, Rajasthan & North India to Kumaon (Draft)', 'Rajasthan & North India -> Almora', 'travel_guide', 'Multi-day planning tips for guests arriving from Jaipur, Rajasthan, Chandigarh, or nearby states.', '<p>If you are travelling from Jaipur, Rajasthan, or Chandigarh, breaking the journey or coordinating overnight train/road connections can make the hill ascent much more relaxed.</p><p>Share your origin city and preferred travel dates in our enquiry form so your host can suggest practical timing.</p>', 'Share your origin city in the enquiry form for personalized host guidance.', 'Jaipur & North India to Deghat, Almora Guide | UCHIYAT', 'Travel planning tips for visitors from Jaipur, Rajasthan, and North India heading to Deghat, Almora.', 1, 'published', 4)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- FAQs
INSERT INTO `faqs` (`category`, `question`, `answer`, `is_featured`, `status`, `sort_order`) VALUES
('Bookings & Enquiries', 'Is submitting an enquiry an instant booking?', 'No. UCHIYAT operates on manual host confirmation. Submitting an enquiry sends your request to our team, and your host will confirm availability, pricing, and details directly via phone or WhatsApp.', 1, 'published', 1),
('Bookings & Enquiries', 'Do I need to pay online to send an enquiry?', 'No online payment is required to submit an enquiry. Any payment instructions are shared directly by the host only after your stay is confirmed.', 1, 'published', 2),
('Stay & Facilities', 'Is camping always available?', 'No. Camping is offered only when weather conditions, terrain safety, and local authorizations permit. Please check directly with the host before planning around camping.', 1, 'published', 3),
('Travel & Location', 'How do I get exact directions to UCHIYAT in Deghat?', 'Once you submit an enquiry or message us on WhatsApp at +91 7906681573, we share the verified landmark, pin, and current road guidance for your arrival date.', 1, 'published', 4);

-- Footer Columns & Links
INSERT INTO `footer_columns` (`title`, `sort_order`, `is_visible`) VALUES
('Explore UCHIYAT', 1, 1),
('Plan Your Trip', 2, 1),
('Policies & Support', 3, 1);

INSERT INTO `footer_links` (`column_id`, `label`, `url`, `is_external`, `sort_order`, `is_visible`)
SELECT fc.id, l.label, l.url, 0, l.sort_order, 1
FROM `footer_columns` fc
JOIN (
  SELECT 'Explore UCHIYAT' AS col, 'Homestay' AS label, '/homestay' AS url, 1 AS sort_order
  UNION ALL SELECT 'Explore UCHIYAT', 'Work-from-Hills Café', '/cafe', 2
  UNION ALL SELECT 'Explore UCHIYAT', 'Camping', '/camping', 3
  UNION ALL SELECT 'Explore UCHIYAT', 'Local Experiences', '/experiences', 4
  UNION ALL SELECT 'Explore UCHIYAT', 'Packages', '/packages', 5
  UNION ALL SELECT 'Plan Your Trip', 'Destinations', '/destinations', 1
  UNION ALL SELECT 'Plan Your Trip', 'Travel Guides', '/travel-guides', 2
  UNION ALL SELECT 'Plan Your Trip', 'Photo Gallery', '/gallery', 3
  UNION ALL SELECT 'Plan Your Trip', 'About UCHIYAT', '/about', 4
  UNION ALL SELECT 'Plan Your Trip', 'Contact & Enquiry', '/contact', 5
  UNION ALL SELECT 'Policies & Support', 'FAQs', '/faqs', 1
  UNION ALL SELECT 'Policies & Support', 'Privacy Policy', '/privacy-policy', 2
  UNION ALL SELECT 'Policies & Support', 'Terms & Conditions', '/terms', 3
  UNION ALL SELECT 'Policies & Support', 'Cancellation Policy', '/cancellation-policy', 4
) l ON fc.title = l.col;

-- Social Links
INSERT INTO `social_links` (`platform`, `label`, `url`, `sort_order`, `is_visible`) VALUES
('whatsapp', 'WhatsApp', 'https://wa.me/917906681573', 1, 1),
('instagram', 'Instagram', 'https://instagram.com/', 2, 0),
('facebook', 'Facebook', 'https://facebook.com/', 3, 0),
('youtube', 'YouTube', 'https://youtube.com/', 4, 0),
('linkedin', 'LinkedIn', 'https://linkedin.com/', 5, 0);
