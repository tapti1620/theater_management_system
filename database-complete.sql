-- Theater Management System Database Schema (Complete with Updates)

-- Create database
CREATE DATABASE IF NOT EXISTS theater_management;
USE theater_management;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('customer', 'receptionist', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Shows table
CREATE TABLE shows (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    genre VARCHAR(100),
    duration INT, -- in minutes
    show_date DATE NOT NULL,
    show_time TIME NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    seats_total INT NOT NULL,
    seats_booked INT DEFAULT 0,
    status ENUM('active', 'cancelled', 'completed') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    show_id INT,
    num_seats INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    selected_seats JSON,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (show_id) REFERENCES shows(id) ON DELETE CASCADE
);

-- Payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    payment_method ENUM('bkash', 'nagad', 'bank') NOT NULL,
    transaction_id VARCHAR(100) UNIQUE,
    amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reference_number VARCHAR(100),
    account_number VARCHAR(50),
    account_name VARCHAR(100),
    notes TEXT,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Payment methods configuration
CREATE TABLE payment_methods (
    id INT PRIMARY KEY AUTO_INCREMENT,
    method_name ENUM('bkash', 'nagad', 'bank') NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50),
    account_name VARCHAR(100),
    bank_name VARCHAR(100),
    branch_name VARCHAR(100),
    routing_number VARCHAR(50),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample admin user
INSERT INTO users (username, email, password, full_name, role) VALUES 
('admin', 'admin@theater.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 'admin');

-- Insert sample receptionist
INSERT INTO users (username, email, password, full_name, role) VALUES 
('receptionist', 'receptionist@theater.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Receptionist User', 'receptionist');

-- Insert sample customers
INSERT INTO users (username, email, password, full_name, phone, role) VALUES 
('john_doe', 'john.doe@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', '+8801712345678', 'customer'),
('jane_smith', 'jane.smith@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', '+8801812345678', 'customer'),
('mike_wilson', 'mike.wilson@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mike Wilson', '+8801912345678', 'customer'),
('sarah_jones', 'sarah.jones@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Sarah Jones', '+8801612345678', 'customer'),
('david_brown', 'david.brown@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'David Brown', '+8801512345678', 'customer');

-- Insert sample shows with future dates and 100 seats each
INSERT INTO shows (title, description, genre, duration, show_date, show_time, price, seats_total) VALUES
('The Phantom of the Opera', 'A mysterious masked figure haunts the Paris Opera House.', 'Musical', 150, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '19:00:00', 75.00, 100),
('Romeo and Juliet', 'Shakespeare\'s timeless tale of star-crossed lovers.', 'Drama', 120, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '20:00:00', 60.00, 100),
('The Lion King', 'Disney\'s beloved musical about the circle of life.', 'Musical', 140, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:30:00', 85.00, 100),
('Hamlet', 'Shakespeare\'s masterpiece of revenge and tragedy.', 'Drama', 180, DATE_ADD(CURDATE(), INTERVAL 4 DAY), '19:00:00', 70.00, 100),
('Les Misérables', 'Victor Hugo\'s epic tale of redemption and revolution.', 'Musical', 160, DATE_ADD(CURDATE(), INTERVAL 5 DAY), '20:30:00', 80.00, 100);

-- Insert payment methods
INSERT INTO payment_methods (method_name, display_name, account_number, account_name) VALUES
('bkash', 'bKash', '01712345678', 'Theater Management System'),
('nagad', 'Nagad', '01712345678', 'Theater Management System'),
('bank', 'Bank Transfer', '1234567890', 'Theater Management System');

-- Insert sample bookings
INSERT INTO bookings (user_id, show_id, num_seats, total_amount, status) VALUES
(3, 1, 4, 300.00, 'confirmed'); -- john_doe buys 4 tickets for The Phantom of the Opera

-- Insert corresponding payment for the booking
INSERT INTO payments (booking_id, payment_method, transaction_id, amount, payment_status, reference_number) VALUES
(1, 'bkash', 'TXN20240115001', 300.00, 'completed', 'BKASH123456');

-- Update seats booked for the show
UPDATE shows SET seats_booked = 4 WHERE id = 1;

-- Add cancellation_policy table
CREATE TABLE IF NOT EXISTS cancellation_policies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hours_before_show INT NOT NULL,
    refund_percentage DECIMAL(5,2) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert cancellation policies
INSERT INTO cancellation_policies (hours_before_show, refund_percentage, description) VALUES
(48, 100.00, 'Full refund if cancelled 48 hours or more before show'),
(24, 75.00, '75% refund if cancelled 24 hours or more before show'),
(0, 0.00, 'No refund if cancelled less than 24 hours before show');

-- Add refunds table
CREATE TABLE IF NOT EXISTS refunds (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    payment_id INT NOT NULL,
    refund_amount DECIMAL(10,2) NOT NULL,
    refund_percentage DECIMAL(5,2) NOT NULL,
    refund_reason TEXT,
    refund_status ENUM('pending', 'processed', 'completed', 'failed') DEFAULT 'pending',
    processed_by INT,
    processed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================================================
-- UPDATES SECTION - These ensure all shows have 100 seats and future dates
-- ============================================================================

-- Update all shows to have 100 seats each (if not already set)
UPDATE shows SET seats_total = 100 WHERE seats_total != 100;

-- Reset seats_booked to 0 for shows that don't have any bookings
UPDATE shows SET seats_booked = 0 WHERE id NOT IN (
    SELECT DISTINCT show_id FROM bookings WHERE status = 'confirmed'
);

-- Update seats_booked for shows that have confirmed bookings
UPDATE shows s 
SET seats_booked = (
    SELECT COALESCE(SUM(num_seats), 0) 
    FROM bookings b 
    WHERE b.show_id = s.id AND b.status = 'confirmed'
);

-- Update all shows to have future dates (if they are in the past)
UPDATE shows SET 
    show_date = DATE_ADD(CURDATE(), INTERVAL 1 DAY),
    show_time = '19:00:00'
WHERE id = 1 AND CONCAT(show_date, ' ', show_time) <= NOW();

UPDATE shows SET 
    show_date = DATE_ADD(CURDATE(), INTERVAL 2 DAY),
    show_time = '20:00:00'
WHERE id = 2 AND CONCAT(show_date, ' ', show_time) <= NOW();

UPDATE shows SET 
    show_date = DATE_ADD(CURDATE(), INTERVAL 3 DAY),
    show_time = '19:30:00'
WHERE id = 3 AND CONCAT(show_date, ' ', show_time) <= NOW();

UPDATE shows SET 
    show_date = DATE_ADD(CURDATE(), INTERVAL 4 DAY),
    show_time = '19:00:00'
WHERE id = 4 AND CONCAT(show_date, ' ', show_time) <= NOW();

UPDATE shows SET 
    show_date = DATE_ADD(CURDATE(), INTERVAL 5 DAY),
    show_time = '20:30:00'
WHERE id = 5 AND CONCAT(show_date, ' ', show_time) <= NOW();

-- ============================================================================
-- VERIFICATION QUERIES - Check that everything is set up correctly
-- ============================================================================

-- Display all shows with their current status
SELECT 
    id,
    title,
    seats_total,
    seats_booked,
    (seats_total - seats_booked) as available_seats,
    price,
    show_date,
    show_time,
    CONCAT(show_date, ' ', show_time) as show_datetime,
    CASE 
        WHEN CONCAT(show_date, ' ', show_time) > NOW() THEN 'Future'
        ELSE 'Past'
    END as status
FROM shows 
ORDER BY show_date, show_time;

-- Verify all shows have 100 seats
SELECT 
    COUNT(*) as total_shows,
    SUM(CASE WHEN seats_total = 100 THEN 1 ELSE 0 END) as shows_with_100_seats,
    SUM(seats_total) as total_seats_across_all_shows
FROM shows;

-- Verify all shows have future dates
SELECT 
    COUNT(*) as total_shows,
    SUM(CASE WHEN CONCAT(show_date, ' ', show_time) > NOW() THEN 1 ELSE 0 END) as future_shows,
    SUM(CASE WHEN CONCAT(show_date, ' ', show_time) <= NOW() THEN 1 ELSE 0 END) as past_shows
FROM shows;
