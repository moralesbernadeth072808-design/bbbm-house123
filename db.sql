-- DATABASE: bbbm_rental
CREATE DATABASE IF NOT EXISTS bbbm_rental;
USE bbbm_rental;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('owner','tenant') NOT NULL DEFAULT 'tenant',
    profile VARCHAR(255)
   
);

-- PROPERTIES TABLE
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL,
    district VARCHAR(100),
    city VARCHAR(100),
    rooms INT DEFAULT 0,
    bedrooms INT DEFAULT 0,
    livingroom INT DEFAULT 0,
    kitchen INT DEFAULT 0,
    bathroom INT DEFAULT 0,
    address TEXT,
    contact VARCHAR(50),
    type VARCHAR(50),
    description TEXT,
    price DECIMAL(10,2) DEFAULT 0,
    photo VARCHAR(255)
   
);

-- BOOKINGS TABLE
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    tenant_id INT NOT NULL,
    status ENUM('pending','approved','rejected') DEFAULT 'pending'
   
);

-- PAYMENTS TABLE
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    property_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL

);