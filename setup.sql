-- CFEES Database Setup SQL
-- Run this directly in your phpMyAdmin or MySQL console

-- Disable foreign key checks temporarily
SET FOREIGN_KEY_CHECKS = 0;

-- Drop the table if it exists to start fresh
DROP TABLE IF EXISTS demands;

-- Re-enable foreign key checks
SET FOREIGN_KEY_CHECKS = 1;

-- Create demands table with correct column definition
CREATE TABLE IF NOT EXISTS demands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    name_date DATE,
    group_name VARCHAR(100),
    designation VARCHAR(100),
    serial_no VARCHAR(50) UNIQUE,
    over_d_no VARCHAR(50),
    demand_type VARCHAR(100),
    description TEXT,
    remarks TEXT,
    status ENUM('pending', 'approved', 'rejected', 'ip_assigned', 'completed') DEFAULT 'pending',
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample demands
INSERT INTO demands (username, name_date, group_name, designation, serial_no, over_d_no, demand_type, description, remarks, status, ip_address) VALUES
('testuser', '2026-02-16', 'Administration', 'System Administrator', 'SR001', 'OD123', 'New Computer', 'Need a new desktop computer for office work', 'Urgent', 'pending', NULL),
('testuser', '2026-02-15', 'Technical', 'Technical Officer', 'SR002', 'OD124', 'Printer', 'Need a laser printer for department', 'High priority', 'approved', NULL),
('testuser', '2026-02-14', 'Finance', 'Finance Manager', 'SR003', 'OD125', 'Network Equipment', 'Request for network switch', 'Budget approved', 'ip_assigned', '192.168.1.100');

-- Verify data
SELECT * FROM demands WHERE username = 'testuser';