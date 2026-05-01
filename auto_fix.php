<?php
require_once "config.php";

echo "<h2>🔧 AUTOMATIC FIX IN PROGRESS...</h2>";

// Check connection
if ($conn->connect_error) {
    die("<p style='color: red;'>❌ Database connection failed: " . $conn->connect_error . "</p>");
}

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

$conn->query($create_demands);
echo "<p style='color: green;'>✅ Demands table ready</p>";

// Clear and insert sample data
$conn->query("DELETE FROM demands WHERE username = 'testuser'");

$sample_demands = [
    [
        'username' => 'testuser',
        'name_date' => 'John Doe - 2026-02-16',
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

foreach ($sample_demands as $demand) {
    $insert = $conn->prepare("INSERT IGNORE INTO demands 
        (username, name_date, group_name, designation, serial_no, over_d_no, 
         demand_type, description, remarks, status, ip_address) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $insert->bind_param("sssissssss", 
        $demand['username'], $demand['name_date'], $demand['group_name'],
        $demand['designation'], $demand['serial_no'], $demand['over_d_no'],
        $demand['demand_type'], $demand['description'], $demand['remarks'],
        $demand['status'], $demand['ip_address']
    );
    
    $insert->execute();
    $insert->close();
}

echo "<p style='color: green;'>✅ Sample demands created!</p>";

// Verify data
$result = $conn->query("SELECT COUNT(*) as count FROM demands WHERE username = 'testuser'");
$count = $result->fetch_assoc()['count'];
echo "<p style='color: blue;'>📊 Found $count demands for testuser</p>";

// Auto-redirect to dashboard
echo "<script>
    setTimeout(function() {
        window.location.href = 'user/dashboard.php';
    }, 3000);
</script>";

echo "<p style='color: green; font-size: 18px;'>🎯 <strong>FIX COMPLETE!</strong> Redirecting to dashboard...</p>";

$conn->close();
?>
