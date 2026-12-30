CREATE DATABASE IF NOT EXISTS driveease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE driveease;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 phone VARCHAR(30) NOT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS vehicles (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 type ENUM('car','bike') NOT NULL,
 price_per_day DECIMAL(10,2) NOT NULL,
 transmission VARCHAR(50) DEFAULT 'Manual',
 fuel VARCHAR(50) DEFAULT 'Petrol',
 seats VARCHAR(30) DEFAULT '5',
 description TEXT,
 image VARCHAR(500),
 status ENUM('available','unavailable') NOT NULL DEFAULT 'available',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 vehicle_id INT NOT NULL,
 pickup_datetime DATETIME NOT NULL,
 return_datetime DATETIME NOT NULL,
 pickup_location VARCHAR(180) NOT NULL,
 total_days INT NOT NULL,
 total_amount DECIMAL(10,2) NOT NULL,
 status ENUM('pending','confirmed','rejected','cancelled','completed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_booking_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_booking_vehicle FOREIGN KEY(vehicle_id) REFERENCES vehicles(id),
 INDEX idx_booking_vehicle_dates(vehicle_id,pickup_datetime,return_datetime,status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL,
 subject VARCHAR(180) NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Demo admin account: admin@driveease.test / Admin@123
INSERT INTO users(name,email,phone,password,role)
SELECT 'DriveEase Admin','admin@driveease.test','03000000000',
'$2y$12$FgkIRawHdFpAHkr0zsUr3OH7XTREZshle4Hh1knZfm5eXVzzzAGsi','admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email='admin@driveease.test');

INSERT INTO vehicles(name,type,price_per_day,transmission,fuel,seats,description,image,status)
SELECT * FROM (
 SELECT 'Toyota Corolla GLi','car',8000,'Automatic','Petrol','5','Comfortable and practical sedan for city travel and longer journeys.','https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?w=1000','available'
 UNION ALL SELECT 'Honda Civic','car',11000,'Automatic','Petrol','5','A refined sedan with a comfortable cabin and confident road presence.','https://images.unsplash.com/photo-1590362891991-f776e747a588?w=1000','available'
 UNION ALL SELECT 'Suzuki Swift','car',6500,'Automatic','Petrol','5','A compact hatchback that is easy to drive around the city.','https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=1000','available'
 UNION ALL SELECT 'Kia Sportage','car',14000,'Automatic','Petrol','5','Spacious SUV suited to family outings and weekend trips.','https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?w=1000','available'
 UNION ALL SELECT 'Yamaha YBR 125','bike',2500,'Manual','Petrol','125cc','A practical motorcycle for everyday city journeys.','https://images.unsplash.com/photo-1558981806-ec527fa84c39?w=1000','available'
 UNION ALL SELECT 'Honda CB 150F','bike',3500,'Manual','Petrol','150cc','A comfortable motorcycle for daily rides and longer routes.','https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=1000','available'
 UNION ALL SELECT 'Suzuki GS 150','bike',2800,'Manual','Petrol','150cc','A dependable motorcycle with a simple and comfortable riding experience.','https://images.unsplash.com/photo-1568772585407-9361f9bf3a87?w=1000','available'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM vehicles LIMIT 1);
