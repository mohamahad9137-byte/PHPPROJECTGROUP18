-- GetBack database. Import this file in phpMyAdmin.
CREATE DATABASE IF NOT EXISTS getback CHARACTER SET utf8mb4;
USE getback;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, first_name VARCHAR(50) NOT NULL, last_name VARCHAR(50) NOT NULL, sex VARCHAR(10) NOT NULL,
  username VARCHAR(30) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
  picture VARCHAR(100) NOT NULL DEFAULT '', user_type VARCHAR(10) NOT NULL DEFAULT 'customer', status VARCHAR(12) NOT NULL DEFAULT 'active',
  remember_token CHAR(64) NULL) ENGINE=InnoDB;
CREATE TABLE destinations (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, country VARCHAR(80) NOT NULL, description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL, image VARCHAR(100) NOT NULL DEFAULT '', status VARCHAR(10) NOT NULL DEFAULT 'active') ENGINE=InnoDB;
CREATE TABLE packages (id INT AUTO_INCREMENT PRIMARY KEY, destination_id INT NOT NULL, title VARCHAR(100) NOT NULL, days INT NOT NULL,
  price DECIMAL(10,2) NOT NULL, description TEXT NOT NULL, itinerary TEXT NOT NULL, included TEXT NOT NULL, excluded TEXT NOT NULL,
  image VARCHAR(100) NOT NULL DEFAULT '', status VARCHAR(10) NOT NULL DEFAULT 'active',
  FOREIGN KEY (destination_id) REFERENCES destinations(id)) ENGINE=InnoDB;
CREATE TABLE bookings (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, package_id INT NOT NULL, travel_date DATE NOT NULL, travelers INT NOT NULL,
  plan VARCHAR(10) NOT NULL, total DECIMAL(10,2) NOT NULL, requests TEXT, status VARCHAR(10) NOT NULL DEFAULT 'Pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (package_id) REFERENCES packages(id)) ENGINE=InnoDB;
CREATE TABLE payments (id INT AUTO_INCREMENT PRIMARY KEY, booking_id INT NOT NULL UNIQUE, method VARCHAR(30) NOT NULL, reference VARCHAR(60) NOT NULL DEFAULT '',
  amount DECIMAL(10,2) NOT NULL, status VARCHAR(10) NOT NULL DEFAULT 'Pending', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE) ENGINE=InnoDB;
CREATE TABLE messages (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL, email VARCHAR(120) NOT NULL, subject VARCHAR(120) NOT NULL,
  message TEXT NOT NULL, reply TEXT, status VARCHAR(10) NOT NULL DEFAULT 'New') ENGINE=InnoDB;
CREATE TABLE contents (id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(40) NOT NULL UNIQUE, title VARCHAR(120) NOT NULL, body TEXT NOT NULL) ENGINE=InnoDB;

INSERT INTO contents (slug, title, body) VALUES
('home_hero','Discover your next adventure','Explore the world. We handle the journey.'),
('home_why','Why choose GetBack','Trusted local guides.\nFair, clear prices.\nSupport before, during and after your trip.'),
('destinations','Destinations','Choose where to go.'),('packages','Travel packages','Choose your journey.'),
('about','About GetBack','Our mission is to make travel simple, safe and affordable.\nOur vision is to be the most trusted travel agency in East Africa.'),
('contact','Contact us','Phone: +252 61 000 0000\nEmail: info@getback.example\nOffice: Mogadishu, Somalia'),
('footer','Footer','Explore the world. We handle the journey.');
INSERT INTO destinations (name, country, description, price) VALUES
('Zanzibar','Tanzania','White beaches and Stone Town.',450),('Istanbul','Turkiye','History and bazaars.',620),
('Dubai','UAE','City and desert.',700),('Kuala Lumpur','Malaysia','Culture and food.',840);
INSERT INTO packages (destination_id, title, days, price, description, itinerary, included, excluded) VALUES
(1,'Zanzibar Escape',5,650,'Beach and culture.','Day 1 Arrival\nDay 2 Stone Town\nDay 3 Spice tour\nDay 4 Beach\nDay 5 Departure','Hotel, breakfast, transfers','Flights, visa'),
(2,'Istanbul Heritage',7,980,'Old city and Bosphorus.','Old city, cruise, bazaars','Hotel, breakfast, guide','Flights, visa'),
(3,'Dubai Highlights',4,890,'The best of Dubai.','City tour, desert safari, marina','Hotel, transfers','Flights, visa'),
(4,'Malaysia Explorer',8,1250,'Cities and nature.','Towers, Batu Caves, food tour','Hotel, breakfast, guide','Flights, visa');
INSERT INTO users (first_name,last_name,sex,username,password,phone,email,user_type) VALUES ('System','Admin','Male','admin','$2y$10$lf9aNu6hImFvy2VYuSj7yuh4UddzVWmMbNXKPdR6YmkqbnBPwyZIO','+252610000000','admin@getback.example','admin');
