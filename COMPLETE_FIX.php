<?php
// Complete CFEES System Fix
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔧 CFEES COMPLETE SYSTEM FIX</h1>";

// Step 1: Database Connection
echo "<h2>📡 Step 1: Database Connection</h2>";
try {
    $conn = new PDO("mysql:host=localhost;dbname=demand_system;charset=utf8", 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color: green; font-size: 18px;'>✅ Database Connected Successfully!</p>";
} catch(PDOException $e) {
    echo "<p style='color: red; font-size: 18px;'>❌ Database Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check: XAMPP MySQL is running, database 'demand_system' exists</p>";
    exit();
}

// Step 2: Create User Table
echo "<h2>👥 Step 2: User Table Setup</h2>";
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'adigh', 'it') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✅ User Table Ready</p>";
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Table Error: " . $e->getMessage() . "</p>";
}

// Step 3: Create Demands Table
echo "<h2>📋 Step 3: Demands Table Setup</h2>";
try {
    $conn->exec("CREATE TABLE IF NOT EXISTS demands (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✅ Demands Table Ready</p>";
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Table Error: " . $e->getMessage() . "</p>";
}

// Step 4: Clear and Insert Test Users
echo "<h2>🔑 Step 4: Test Users Creation</h2>";
try {
    $conn->exec("DELETE FROM user WHERE username IN ('testuser', 'testadigh', 'testit')");
    
    $test_users = [
        ['testuser', md5('password'), 'user'],
        ['testadigh', md5('password'), 'adigh'],
        ['testit', md5('password'), 'it']
    ];
    
    $stmt = $conn->prepare("INSERT INTO user (username, password, role) VALUES (?, ?, ?)");
    foreach ($test_users as $user) {
        $stmt->execute([$user[0], $user[1], $user[2]]);
        echo "<p style='color: green;'>✅ Created: " . $user[0] . " (" . $user[2] . ")</p>";
    }
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ User Creation Error: " . $e->getMessage() . "</p>";
}

// Step 5: Insert Sample Demands
echo "<h2>📋 Step 5: Sample Demands Creation</h2>";
try {
    $conn->exec("DELETE FROM demands WHERE username = 'testuser'");
    
    $sample_demands = [
        ['testuser', '2026-02-16', 'Administration', 'System Administrator', 'SR001', 'OD123', 'New Computer', 'Need a new desktop computer for office work', 'Urgent', 'pending'],
        ['testuser', '2026-02-15', 'Technical', 'Technical Officer', 'SR002', 'OD124', 'Printer', 'Need a laser printer for department', 'High priority', 'approved'],
        ['testuser', '2026-02-14', 'Finance', 'Finance Manager', 'SR003', 'OD125', 'Network Equipment', 'Request for network switch', 'Budget approved', 'ip_assigned', '192.168.1.100']
    ];
    
    $stmt = $conn->prepare("INSERT INTO demands (username, name_date, group_name, designation, serial_no, over_d_no, demand_type, description, remarks, status, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($sample_demands as $demand) {
        $stmt->execute($demand);
        echo "<p style='color: green;'>✅ Added Demand: " . $demand[4] . " (" . $demand[9] . ")</p>";
    }
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Demand Creation Error: " . $e->getMessage() . "</p>";
}

// Step 6: Verification
echo "<h2>🔍 Step 6: System Verification</h2>";
try {
    $user_count = $conn->query("SELECT COUNT(*) as count FROM user")->fetch()['count'];
    $demand_count = $conn->query("SELECT COUNT(*) as count FROM demands")->fetch()['count'];
    
    echo "<p style='color: blue; font-size: 20px;'>📊 System Status:</p>";
    echo "<p><strong>Users:</strong> " . $user_count . "</p>";
    echo "<p><strong>Demands:</strong> " . $demand_count . "</p>";
    
    if ($user_count >= 3 && $demand_count >= 3) {
        echo "<p style='color: green; font-size: 24px; font-weight: bold;'>🎉 SYSTEM READY!</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ System partially ready</p>";
    }
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Verification Error: " . $e->getMessage() . "</p>";
}

echo "<h2>🚀 Step 7: Test Your System</h2>";
echo "<div style='background: #f0f7ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h3>🔑 Login Credentials:</h3>";
echo "<p><strong>Username:</strong> testuser | <strong>Password:</strong> password | <strong>Role:</strong> User</p>";
echo "<p><strong>Username:</strong> testadigh | <strong>Password:</strong> password | <strong>Role:</strong> ADIGH</p>";
echo "<p><strong>Username:</strong> testit | <strong>Password:</strong> password | <strong>Role:</strong> IT Admin</p>";
echo "</div>";

echo "<p><a href='index.php' style='background: #007cba; color: white; padding: 15px 30px; text-decoration: none; border-radius: 8px; font-size: 18px; font-weight: bold;'>🔐 GO TO LOGIN</a></p>";

echo "<script>
    setTimeout(function() {
        window.location.href = 'index.php';
    }, 5000);
</script>";

$conn = null;
?>
