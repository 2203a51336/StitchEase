-- =============================================
-- StitchEase: A Digital Platform for Custom Tailoring Services
-- Run this SQL in your hosting's phpMyAdmin
-- =============================================

-- Database: if0_41264532_stitchease (already created in InfinityFree dashboard)

-- Admin Table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL
);
INSERT INTO admin (username, password) VALUES ('admin', 'admin123');

-- Customers Table
CREATE TABLE IF NOT EXISTS customers (
    cid INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    email VARCHAR(100),
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tailors Table
CREATE TABLE IF NOT EXISTS tailors (
    tid INT AUTO_INCREMENT PRIMARY KEY,
    shop_name VARCHAR(100) NOT NULL,
    owner_name VARCHAR(100) NOT NULL,
    address VARCHAR(200),
    city VARCHAR(100),
    state VARCHAR(100),
    mobile VARCHAR(15),
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(50) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Designs Table
CREATE TABLE IF NOT EXISTS designs (
    did INT AUTO_INCREMENT PRIMARY KEY,
    tid INT NOT NULL,
    design_name VARCHAR(100),
    description VARCHAR(300),
    price DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tid) REFERENCES tailors(tid)
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    oid INT AUTO_INCREMENT PRIMARY KEY,
    cid INT NOT NULL,
    tid INT NOT NULL,
    design_name VARCHAR(100),
    measurements VARCHAR(300),
    price DECIMAL(10,2),
    status VARCHAR(50) DEFAULT 'Pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cid) REFERENCES customers(cid),
    FOREIGN KEY (tid) REFERENCES tailors(tid)
);

-- Feedback Table
CREATE TABLE IF NOT EXISTS feedback (
    fid INT AUTO_INCREMENT PRIMARY KEY,
    cid INT NOT NULL,
    tid INT NOT NULL,
    feedback TEXT,
    rating INT,
    fdate DATE,
    FOREIGN KEY (cid) REFERENCES customers(cid),
    FOREIGN KEY (tid) REFERENCES tailors(tid)
);

-- Sample tailor data
INSERT INTO tailors (shop_name, owner_name, address, city, state, mobile, username, password, status)
VALUES ('Jyothi Tailors', 'Jyothi', 'Main Road, Warangal', 'Warangal', 'Telangana', '9876543210', 'jyothi', 'jyothi123', 'approved');

SELECT 'StitchEase database setup complete!' AS Status;
