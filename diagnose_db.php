<?php
require_once "config.php";

echo "<h2>🔍 Database Diagnosis</h2>";

// Check connection
if ($conn->connect_error) {
    die("<p style='color: red;'>❌ Database connection failed: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
}

// Check if user table exists
echo "<h3>👥 User Table:</h3>";
$user_check = $conn->query("SHOW TABLES LIKE 'user'");
if ($user_check->num_rows > 0) {
    echo "<p style='color: green;'>✅ User table exists</p>";
    
    // Show users
    $users = $conn->query("SELECT username, role FROM user");
    if ($users->num_rows > 0) {
        echo "<table border='1' style='margin: 10px 0;'><tr><th>Username</th><th>Role</th></tr>";
        while($row = $users->fetch_assoc()) {
            echo "<tr><td>" . $row['username'] . "</td><td>" . $row['role'] . "</td></tr>";
        }
        echo "</table>";
    }
} else {
    echo "<p style='color: red;'>❌ User table missing</p>";
}

// Check if demands table exists
echo "<h3>📋 Demands Table:</h3>";
$demands_check = $conn->query("SHOW TABLES LIKE 'demands'");
if ($demands_check->num_rows > 0) {
    echo "<p style='color: green;'>✅ Demands table exists</p>";
    
    // Show demands for testuser
    $demands = $conn->query("SELECT id, username, serial_no, demand_type, status FROM demands WHERE username = 'testuser'");
    if ($demands->num_rows > 0) {
        echo "<p style='color: green;'>✅ Found " . $demands->num_rows . " demands for testuser</p>";
        echo "<table border='1' style='margin: 10px 0;'><tr><th>ID</th><th>Username</th><th>Serial</th><th>Type</th><th>Status</th></tr>";
        while($row = $demands->fetch_assoc()) {
            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['username'] . "</td><td>" . $row['serial_no'] . "</td><td>" . $row['demand_type'] . "</td><td>" . $row['status'] . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ No demands found for testuser</p>";
        
        // Show all demands
        $all_demands = $conn->query("SELECT id, username, serial_no, demand_type, status FROM demands");
        if ($all_demands->num_rows > 0) {
            echo "<p style='color: blue;'>📊 All demands in database:</p>";
            echo "<table border='1' style='margin: 10px 0;'><tr><th>ID</th><th>Username</th><th>Serial</th><th>Type</th><th>Status</th></tr>";
            while($row = $all_demands->fetch_assoc()) {
                echo "<tr><td>" . $row['id'] . "</td><td>" . $row['username'] . "</td><td>" . $row['serial_no'] . "</td><td>" . $row['demand_type'] . "</td><td>" . $row['status'] . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color: red;'>❌ No demands at all in database</p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ Demands table missing</p>";
}

// Quick fix - create demands and add sample data
echo "<h3>🔧 Quick Fix:</h3>";
echo "<p>Creating demands table and sample data...</p>";

// Create demands table
$create_demands = "CREATE TABLE IF NOT EXISTS demands (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    name_date VARCHAR(100),
    group_name VARCHAR(100),
    group_id INT,
    designation VARCHAR(100),
    serial_no VARCHAR(50) UNIQUE,
    over_d_no VARCHAR(50),
    demand_type VARCHAR(100),
    description TEXT,
    remarks TEXT,
    status ENUM('pending', 'approved', 'rejected', 'ip_assigned', 'completed') DEFAULT 'pending',
    ip_address VARCHAR(50),
    allowatch VARCHAR(100),
    dprot_no VARCHAR(50),
    action_by_adigh VARCHAR(50),
    adigh_action ENUM('approved', 'rejected'),
    adigh_remarks TEXT,
    adigh_action_time DATETIME,
    assigned_by VARCHAR(50),
    assigned_at DATETIME,
    completed_by VARCHAR(50),
    completed_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($create_demands)) {
    echo "<p style='color: green;'>✅ Demands table created/verified</p>";
    
    // Clear existing demands and add fresh sample data
    $conn->query("DELETE FROM demands WHERE username = 'testuser'");
    
    // Insert sample demands
    $sample_demands = [
        [
            'username' => 'testuser',
            'name_date' => 'John Doe - 2026-02-16',
            'group_name' => 'Administration',
            'designation' => 'System Administrator',
            'serial_no' => 'SR001',
            'demand_type' => 'New Computer',
            'description' => 'Need a new desktop computer for office work',
            'status' => 'pending'
        ],
        [
            'username' => 'testuser',
            'name_date' => 'John Doe - 2026-02-15',
            'group_name' => 'Technical',
            'designation' => 'Technical Officer',
            'serial_no' => 'SR002',
            'demand_type' => 'Printer',
            'description' => 'Need a laser printer for department',
            'status' => 'approved'
        ],
        [
            'username' => 'testuser',
            'name_date' => 'John Doe - 2026-02-14',
            'group_name' => 'Finance',
            'designation' => 'Finance Manager',
            'serial_no' => 'SR003',
            'demand_type' => 'Network Equipment',
            'description' => 'Request for network switch',
            'status' => 'ip_assigned',
            'ip_address' => '192.168.1.100'
        ]
    ];
    
    foreach ($sample_demands as $demand) {
        $insert = $conn->prepare("INSERT IGNORE INTO demands 
            (username, name_date, group_name, designation, serial_no, demand_type, description, status, ip_address) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $insert->bind_param("ssssssss", 
            $demand['username'], $demand['name_date'], $demand['group_name'],
            $demand['designation'], $demand['serial_no'], $demand['demand_type'],
            $demand['description'], $demand['status']
        );
        
        if ($insert->execute()) {
            echo "<p style='color: green;'>✅ Added: " . $demand['serial_no'] . " (" . $demand['status'] . ")</p>";
        }
        $insert->close();
    }
    
    echo "<p style='color: blue; font-size: 18px;'>🎯 <strong>Sample data created successfully!</strong></p>";
    
} else {
    echo "<p style='color: red;'>❌ Error creating demands table: " . $conn->error . "</p>";
}

echo "<p><a href='index.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔐 Test Login Now</a></p>";

$conn->close();
?>
