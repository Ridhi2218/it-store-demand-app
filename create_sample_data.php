<?php
require_once "config.php";

echo "<h2>🔧 Creating Sample Demands</h2>";

// Check if user table exists and has users
$user_check = $conn->query("SELECT * FROM user WHERE username = 'testuser'");
if ($user_check->num_rows == 0) {
    echo "<p style='color: red;'>❌ Test user not found. Please run setup_login.php first!</p>";
    exit();
}

// Create demands table if not exists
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
    echo "<p style='color: green;'>✅ Demands table is ready!</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating demands table: " . $conn->error . "</p>";
}

// Create groups table if not exists
$create_groups = "CREATE TABLE IF NOT EXISTS id_group (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    is_deleted ENUM('yes', 'no') DEFAULT 'no'
)";

if ($conn->query($create_groups)) {
    echo "<p style='color: green;'>✅ Groups table is ready!</p>";
}

// Insert sample groups
$groups = [
    ['Administration'],
    ['Technical'],
    ['Finance'],
    ['HR'],
    ['IT Support']
];

foreach ($groups as $group) {
    $insert = $conn->prepare("INSERT IGNORE INTO id_group (name) VALUES (?)");
    $insert->bind_param("s", $group[0]);
    $insert->execute();
    $insert->close();
}
echo "<p style='color: green;'>✅ Sample groups added!</p>";

// Create sample demands for testuser
$sample_demands = [
    [
        'username' => 'testuser',
        'name_date' => 'John Doe - 2026-02-16',
        'group_id' => 1,
        'group_name' => 'Administration',
        'designation' => 'System Administrator',
        'serial_no' => 'SR001',
        'over_d_no' => 'OD123',
        'demand_type' => 'New Computer',
        'description' => 'Need a new desktop computer for office work with 16GB RAM and 512GB SSD',
        'remarks' => 'Urgent requirement',
        'status' => 'pending'
    ],
    [
        'username' => 'testuser',
        'name_date' => 'John Doe - 2026-02-15',
        'group_id' => 2,
        'group_name' => 'Technical',
        'designation' => 'Technical Officer',
        'serial_no' => 'SR002',
        'over_d_no' => 'OD124',
        'demand_type' => 'Printer',
        'description' => 'Need a laser printer for technical department documentation',
        'remarks' => 'High priority',
        'status' => 'approved'
    ],
    [
        'username' => 'testuser',
        'name_date' => 'John Doe - 2026-02-14',
        'group_id' => 3,
        'group_name' => 'Finance',
        'designation' => 'Finance Manager',
        'serial_no' => 'SR003',
        'over_d_no' => 'OD125',
        'demand_type' => 'Network Equipment',
        'description' => 'Request for network switch to improve connectivity',
        'remarks' => 'Budget approved',
        'status' => 'ip_assigned',
        'ip_address' => '192.168.1.100'
    ]
];

echo "<h3>📋 Creating Sample Demands:</h3>";

foreach ($sample_demands as $demand) {
    $insert = $conn->prepare("INSERT IGNORE INTO demands 
        (username, name_date, group_id, group_name, designation, serial_no, over_d_no, 
         demand_type, description, remarks, status, ip_address) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $insert->bind_param("sssissssssss", 
        $demand['username'], $demand['name_date'], $demand['group_id'], $demand['group_name'],
        $demand['designation'], $demand['serial_no'], $demand['over_d_no'],
        $demand['demand_type'], $demand['description'], $demand['remarks'],
        $demand['status'], $demand['ip_address']
    );
    
    if ($insert->execute()) {
        echo "<p style='color: green;'>✅ Created demand: " . $demand['serial_no'] . " (" . $demand['status'] . ")</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ Demand " . $demand['serial_no'] . " may already exist</p>";
    }
    $insert->close();
}

echo "<h3>📊 Current Demands for testuser:</h3>";
$result = $conn->query("SELECT id, serial_no, demand_type, status, created_at FROM demands WHERE username = 'testuser' ORDER BY created_at DESC");

if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Serial No</th><th>Type</th><th>Status</th><th>Created</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['serial_no'] . "</td>";
        echo "<td>" . $row['demand_type'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<p style='color: blue; font-size: 18px; margin-top: 20px;'>🎯 <strong>Sample Data Created!</strong></p>";
echo "<p><a href='index.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔐 Go to Login</a></p>";
echo "<p><a href='user/dashboard_new.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>📊 View Dashboard</a></p>";

$conn->close();
?>
