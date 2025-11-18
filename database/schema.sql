-- EcoRide Car Rental System Database Schema
-- MySQL Database Schema
-- Created: November 2025
-- Note: Make sure to run this before starting the application!

-- Create database
CREATE DATABASE IF NOT EXISTS ecoride_rental;
USE ecoride_rental;

-- Table: customers
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id VARCHAR(20) UNIQUE NOT NULL,
    nic_or_passport VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    registration_date DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: vehicles
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id VARCHAR(20) UNIQUE NOT NULL,
    model VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    daily_rental_price DECIMAL(10, 2) NOT NULL,
    availability_status ENUM('Available', 'Reserved', 'Under Maintenance') DEFAULT 'Available',
    free_km_per_day INT NOT NULL,
    extra_km_charge DECIMAL(10, 2) NOT NULL,
    tax_rate DECIMAL(5, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: bookings
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(20) UNIQUE NOT NULL,
    customer_id VARCHAR(20) NOT NULL,
    car_id VARCHAR(20) NOT NULL,
    booking_date DATE NOT NULL,
    rental_start_date DATE NOT NULL,
    rental_end_date DATE NOT NULL,
    number_of_days INT NOT NULL,
    total_kilometers INT NOT NULL,
    deposit_paid DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Confirmed', 'Cancelled', 'Completed') DEFAULT 'Confirmed',
    created_at DATETIME NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE RESTRICT,
    FOREIGN KEY (car_id) REFERENCES vehicles(car_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: invoices
CREATE TABLE IF NOT EXISTS invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_id VARCHAR(20) UNIQUE NOT NULL,
    booking_id VARCHAR(20) UNIQUE NOT NULL,
    customer_id VARCHAR(20) NOT NULL,
    car_id VARCHAR(20) NOT NULL,
    base_price DECIMAL(10, 2) NOT NULL,
    extra_km_charges DECIMAL(10, 2) NOT NULL,
    discount DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(10, 2) NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    deposit_deducted DECIMAL(10, 2) NOT NULL,
    final_payable DECIMAL(10, 2) NOT NULL,
    generated_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE RESTRICT,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE RESTRICT,
    FOREIGN KEY (car_id) REFERENCES vehicles(car_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Indexes for better performance
CREATE INDEX idx_customer_nic ON customers(nic_or_passport);
CREATE INDEX idx_customer_name ON customers(name);
CREATE INDEX idx_vehicle_category ON vehicles(category);
CREATE INDEX idx_vehicle_status ON vehicles(availability_status);
CREATE INDEX idx_booking_customer ON bookings(customer_id);
CREATE INDEX idx_booking_car ON bookings(car_id);
CREATE INDEX idx_booking_date ON bookings(booking_date);
CREATE INDEX idx_booking_rental_dates ON bookings(rental_start_date, rental_end_date);
CREATE INDEX idx_booking_status ON bookings(status);
CREATE INDEX idx_invoice_customer ON invoices(customer_id);
CREATE INDEX idx_invoice_booking ON invoices(booking_id);

-- Insert sample data
INSERT INTO vehicles (car_id, model, category, daily_rental_price, availability_status, free_km_per_day, extra_km_charge, tax_rate) VALUES
('CAR001', 'Toyota Aqua', 'Compact Petrol Car', 5000.00, 'Available', 100, 50.00, 10.00),
('CAR002', 'Honda Fit', 'Compact Petrol Car', 5000.00, 'Available', 100, 50.00, 10.00),
('CAR003', 'Toyota Prius', 'Hybrid Car', 7500.00, 'Available', 150, 60.00, 12.00),
('CAR004', 'Honda Insight', 'Hybrid Car', 7500.00, 'Available', 150, 60.00, 12.00),
('CAR005', 'Nissan Leaf', 'Electric Car', 10000.00, 'Available', 200, 40.00, 8.00),
('CAR006', 'Tesla Model 3', 'Electric Car', 10000.00, 'Available', 200, 40.00, 8.00),
('CAR007', 'BMW X5', 'Luxury SUV', 15000.00, 'Available', 250, 75.00, 15.00),
('CAR008', 'Mercedes GLE', 'Luxury SUV', 15000.00, 'Available', 250, 75.00, 15.00);
