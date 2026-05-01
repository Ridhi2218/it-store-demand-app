<?php
require_once "config.php";

// Create demands table if not exists
$conn->query("CREATE TABLE IF NOT EXISTS demands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    name_date VARCHAR(100),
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
)");

// Clear existing test data and insert fresh
$conn->query("DELETE FROM demands WHERE username = 'testuser'");

// Insert sample demands
$demands = [
    ["testuser", "John Doe - 2026-02-16", "Administration", "System Administrator", "SR001", "OD123", "New Computer", "Need a new desktop computer for office work", "Urgent", "pending"],
    ["testuser", "John Doe - 2026-02-15", "Technical", "Technical Officer", "SR002", "OD124", "Printer", "Need a laser printer for department", "High priority", "approved"],
    ["testuser", "John Doe - 2026-02-14", "Finance", "Finance Manager", "SR003", "OD125", "Network Equipment", "Request for network switch", "Budget approved", "ip_assigned", "192.168.1.100"]
];

foreach ($demands as $demand) {
    $stmt = $conn->prepare("INSERT INTO demands (username, name_date, group_name, designation, serial_no, over_d_no, demand_type, description, remarks, status, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $demand[0], $demand[1], $demand[2], $demand[3], $demand[4], $demand[5], $demand[6], $demand[7], $demand[8], $demand[9], $demand[10]);
    $stmt->execute();
    $stmt->close();
}

// Redirect to login
header("Location: index.php");
exit();
?>
