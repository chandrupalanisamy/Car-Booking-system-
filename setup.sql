-- DriveZone Database Setup
CREATE DATABASE IF NOT EXISTS drivezone_db;
USE drivezone_db;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL
);

-- Reset admin
DELETE FROM admin;
INSERT INTO admin (username, password) VALUES ('admin', 'admin');

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_name VARCHAR(150) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    fuel_type VARCHAR(50) NOT NULL,
    transmission VARCHAR(50) NOT NULL,
    mileage VARCHAR(50),
    model_year INT,
    image VARCHAR(255),
    description TEXT,
    type ENUM('new','secondhand') DEFAULT 'new',
    status ENUM('available','sold') DEFAULT 'available'
);

-- Reset cars
DELETE FROM cars;
INSERT INTO cars (car_name, brand, price, fuel_type, transmission, mileage, model_year, image, description, type, status) VALUES
('Mustang GT', 'Ford', 4500000, 'Petrol', 'Manual', '10 kmpl', 2024, 'uploads/mustang.png', 'The iconic Ford Mustang GT with a powerful V8 engine.', 'new', 'available'),
('Camry Hybrid', 'Toyota', 3200000, 'Hybrid', 'Automatic', '22 kmpl', 2024, 'uploads/camry.png', 'Toyota Camry Hybrid - comfort and efficiency combined.', 'new', 'available'),
('Model 3', 'Tesla', 4800000, 'Electric', 'Automatic', '500 km range', 2024, 'uploads/tesla.png', 'Tesla Model 3 - the future of electric cars.', 'new', 'available'),
('Civic Sport', 'Honda', 1800000, 'Petrol', 'Manual', '18 kmpl', 2022, 'uploads/civic.png', 'Honda Civic Sport - sporty and fuel efficient.', 'secondhand', 'available'),
('Creta SX', 'Hyundai', 1500000, 'Diesel', 'Automatic', '20 kmpl', 2021, 'uploads/creta.png', 'Hyundai Creta SX - premium SUV at great price.', 'secondhand', 'available');

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    customer_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    car_name VARCHAR(150) NOT NULL,
    booking_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    customer_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    interested_car VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
