USE web1220687_travel_company;
CREATE TABLE trips (
  trip_id INT AUTO_INCREMENT PRIMARY KEY,
  trip_name VARCHAR(200),
  destination VARCHAR(200),
  duration_days INT,
  price DECIMAL(10,2),
  start_date DATE,
  end_date DATE,
  available_seats INT,
  description TEXT,
  itinerary TEXT,
  inclusions TEXT,
  exclusions TEXT,
  requirements TEXT,
  image_url VARCHAR(255)
);

CREATE TABLE bookings (
  booking_id INT AUTO_INCREMENT PRIMARY KEY,
  trip_id INT,
  customer_name VARCHAR(100),
  customer_email VARCHAR(100),
  customer_phone VARCHAR(20),
  num_travelers INT,
  total_amount DECIMAL(10,2),
  payment_method VARCHAR(50),
  card_number VARCHAR(20),
  booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  special_requests TEXT,
  FOREIGN KEY (trip_id) REFERENCES trips(trip_id)
);
INSERT INTO trips (trip_name, destination, duration_days, price, start_date, end_date, available_seats, description, itinerary, inclusions, exclusions, requirements, image_url) VALUES
('Jerusalem Highlights', 'Jerusalem', 3, 600.00, '2026-01-01', '2026-01-03', 20, 'Explore Jerusalem major sites.', 'Day 1: Old City walking tour|Day 2: Al-Aqsa & Dome of the Rock|Day 3: Museums and markets', '2 nights in 3-star hotel|Daily breakfast|Local guide|Transport', 'International flights|Lunches|Personal expenses', 'Valid ID|Comfortable shoes', 'images/jerusalem.jpg'),
('Bethlehem & Holy Sites', 'Bethlehem', 2, 320.00, '2026-01-15', '2026-01-16', 11, 'Short trip to Bethlehem and Church of Nativity.', 'Day 1: Bethlehem historic sites|Day 2: Local markets and return', '1 night hotel|Breakfast|Guide', 'Flights|Dinners|Tips', 'Valid ID', 'images/bethlehem.jfif'),
('Dead Sea Relax', 'Dead Sea', 2, 380.00, '2026-02-05', '2026-02-06', 25, 'Float in the Dead Sea and relax.', 'Day 1: Jericho & arrival at Dead Sea|Day 2: Spa and return', 'Transport|1 night hotel|Guided transfers', 'Flights|Lunches', 'Sunscreen|Medical clearance if needed', 'images/deadsea.jpg'),
('Hebron Historical Tour', 'Hebron', 1, 300.00, '2026-03-10', '2026-03-10', 30, 'Visit Hebron and Abraham\'s Tomb.', 'Day 1: Hebron tour and Old City', 'Guide|Transport', 'Flights|Meals', 'Respectful clothing', 'images/Abraham\'s Tomb..jpg'),
('Nablus & Nat. Heritage', 'Nablus', 2, 420.00, '2026-04-20', '2026-04-21', 18, 'Nablus city and historical sites.', 'Day 1: Old markets|Day 2: Historical museums', 'Hotel|Breakfast|Guide', 'Flights|Lunches', 'Comfortable shoes', 'images/nablus.jpg'),
('Ramallah Cultural Break', 'Ramallah', 3, 600.00, '2026-05-05', '2026-05-07', 12, 'Experience modern Palestinian culture', 'Day 1: City tour|Day 2: Cultural centres|Day 3: Local villages', '2 nights hotel|Breakfast|Local guide', 'International flights|Dinners|Tips', 'Passport|Visa if required', 'images/al-manara.jpg'),
('Jericho Adventure', 'Jericho', 4, 700.00, '2026-06-10', '2026-06-13', 10, 'Hiking and archaeology around Jericho', 'Day 1: Tel Jericho|Day 2: Mount of Temptation|Day 3: Oasis visits|Day 4: Relax', '3 nights hotel|Guide|Transport|Entrances', 'Flights|Personal expenses', 'Good fitness|Hiking shoes', 'images/jericho.jpg'),
('Winter Retreat - Dead Sea & Spa', 'Dead Sea', 5, 1500.00, '2025-12-28', '2026-01-01', 6, 'Luxury Dead Sea retreat with spa and wellness', 'Day 1: Arrival|Day 2: Spa|Day 3: Dead Sea|Day 4: Nearby tours|Day 5: Departure', '4 nights 5-star|All meals|Spa access|Transfers', 'Flights|Personal shopping|Tips', 'Travel insurance|Health clearance', 'images/spa.jpg'),
('Family Short Break', 'Jerusalem', 2, 500.00, '2026-08-15', '2026-08-16', 14, 'Family friendly short city break', 'Day 1: Family museum and zoo|Day 2: Old City highlights', 'Hotel family room|Breakfast|Guide', 'Flights|Lunches|Souvenirs', 'IDs|Family documents for children', 'images/jerusalem old city.jpg'),
('Nablus Cultural & Food Experience', 'Nablus', 2, 350.00, '2026-07-10', '2026-07-11', 20, 'Discover Nablus culture through food, history, and traditional markets.', 'Day 1: Old City Tour|Day 2: Mount of Olives & Garden of Gethsemane|Day 3: Yad Vashem & Modern JerusalemDay 1: Old City walk, soap factories, Kanafeh tasting.|Day 2: Mount Gerizim and local markets.', 'Hotel|Breakfast|Local guide', 'Flights|Personal expenses', 'Comfortable shoes', 'images/nablus old city.jpg'),
('Ramallah Art & Modern Life Tour', 'Ramallah', 2, 400.00, '2026-08-05', '2026-08-06', 18, 'Explore modern Palestinian life through art galleries, cafes, and cultural centers.', 'Day 1: City center, museums, art galleries.|Day 2: Cultural centers and free time.', 'Hotel|Breakfast|Guide', 'Flights|Meals', 'Valid ID', 'images/ramallah.jpg'),
('Tulkarm Mountain Nature Walk & Village Breakfast', 'Tulkarm', 1, 250.00, '2026-04-18', '2026-04-18', 22, 'A peaceful nature experience in the mountains of Tulkarm, surrounded by olive trees, wildflowers, and fresh countryside air.', 'Day 1: Morning: Guided walk through mountain trails and olive groves. Midday: Traditional Palestinian breakfast in nature with fresh tomatoes, olive oil, bread, and thyme. Afternoon: Rest and photography time.', 'Local guide|Traditional breakfast|Nature walk', 'Flights|Personal expenses', 'Comfortable walking shoes', 'images/tulkarm.jpeg');
