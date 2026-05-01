<?php
// Include PDO config
require_once "config_pdo.php";

echo "<h2>🔧 CFEES User Setup</h2>";

// Check if user table exists
try {
    $stmt = $conn->query("DESCRIBE user");
    echo "<p style='color: green;'>✅ User table exists</p>";
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ User table doesn't exist. Creating it...</p>";
    
    // Create user table
    $create_table = "CREATE TABLE user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'adigh', 'it') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    $conn->exec($create_table);
    echo "<p style='color: green;'>✅ User table created</p>";
}

// Clear existing test users
$conn->exec("DELETE FROM user WHERE username IN ('testuser', 'testadigh', 'testit')");

// Insert test users with MD5 passwords (for compatibility)
$test_users = [
    ['testuser', md5('password'), 'user'],
    ['testadigh', md5('password'), 'adigh'],
    ['testit', md5('password'), 'it']
];

echo "<h3>👥 Creating Test Users:</h3>";

foreach ($test_users as $user) {
    $stmt = $conn->prepare("INSERT INTO user (username, password, role) VALUES (?, ?, ?)");
    $stmt->execute([$user[0], $user[1], $user[2]]);
    
    echo "<p style='color: green;'>✅ Created: <strong>" . $user[0] . "</strong> with role <strong>" . $user[2] . "</strong></p>";
}

// Verify users
echo "<h3>📋 Current Users:</h3>";
$stmt = $conn->query("SELECT id, username, role, created_at FROM user ORDER BY id");

if ($stmt->rowCount() > 0) {
    echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr style='background: #f0f0f0;'><th>ID</th><th>Username</th><th>Role</th><th>Created</th></tr>";
    
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ No users found</p>";
}

echo "<h3>🔑 Login Credentials:</h3>";
echo "<div style='background: #f0f7ff; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<p><strong>Username:</strong> testuser | <strong>Password:</strong> password | <strong>Role:</strong> User</p>";
echo "<p><strong>Username:</strong> testadigh | <strong>Password:</strong> password | <strong>Role:</strong> ADIGH</p>";
echo "<p><strong>Username:</strong> testit | <strong>Password:</strong> password | <strong>Role:</strong> IT Admin</p>";
echo "</div>";

echo "<p style='color: blue; font-size: 18px; margin-top: 20px;'>🎯 <strong>Setup Complete!</strong></p>";
echo "<p><a href='login_fixed.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔐 Test Login Now</a></p>";

$conn = null;
?>
