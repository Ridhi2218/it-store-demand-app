<?php
require_once "config.php";

echo "<h2>🔧 CFEES Login System Setup</h2>";

// Check connection
if ($conn->connect_error) {
    die("<p style='color: red;'>❌ Database connection failed: " . $conn->connect_error . "</p>");
}

echo "<p style='color: green;'>✅ Database connected successfully!</p>";

// Create user table if not exists
$create_table = "CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'adigh', 'it') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($create_table)) {
    echo "<p style='color: green;'>✅ User table is ready!</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating user table: " . $conn->error . "</p>";
}

// Clear existing users and insert test users
$conn->query("DELETE FROM user");

$test_users = [
    ['testuser', 'password', 'user'],
    ['testadigh', 'password', 'adigh'], 
    ['testit', 'password', 'it']
];

echo "<h3>🔑 Creating Test Users:</h3>";

foreach ($test_users as $user_data) {
    $username = $user_data[0];
    $password = md5($user_data[1]); // MD5 for simplicity
    $role = $user_data[2];
    
    $insert = $conn->prepare("INSERT INTO user (username, password, role) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $username, $password, $role);
    
    if ($insert->execute()) {
        echo "<p style='color: green;'>✅ <strong>$username</strong> created with role <strong>$role</strong></p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create $username: " . $insert->error . "</p>";
    }
    $insert->close();
}

echo "<h3>📋 Test Login Credentials:</h3>";
echo "<table border='1' style='border-collapse: collapse; margin: 20px 0;'>";
echo "<tr style='background: #f0f0f0;'><th>Username</th><th>Password</th><th>Role</th></tr>";
echo "<tr><td>testuser</td><td>password</td><td>User</td></tr>";
echo "<tr><td>testadigh</td><td>password</td><td>ADIGH</td></tr>";
echo "<tr><td>testit</td><td>password</td><td>IT Admin</td></tr>";
echo "</table>";

echo "<p style='color: blue; font-size: 18px; margin-top: 20px;'>🎯 <strong>Setup Complete!</strong> You can now test the login system.</p>";

echo "<p><a href='index.php' style='background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🔐 Go to Login Page</a></p>";

$conn->close();
?>
