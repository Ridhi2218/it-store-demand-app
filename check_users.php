<?php
require_once "config.php";

echo "<h2>👥 User Data Check</h2>";

// Check if user table exists and has data
$result = $conn->query("SELECT * FROM user");
if ($result->num_rows > 0) {
    echo "<h3>✅ Users Found:</h3>";
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Role</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['password']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test password for testuser
    $test_password = "password";
    $test_md5 = md5($test_password);
    echo "<h3>🔐 Password Test:</h3>";
    echo "<p><strong>Test Password:</strong> " . htmlspecialchars($test_password) . "</p>";
    echo "<p><strong>MD5 Hash:</strong> " . $test_md5 . "</p>";
    
} else {
    echo "<p style='color: red;'>❌ No users found in database!</p>";
    echo "<p>Running setup to create users...</p>";
    
    // Create user table and insert test users
    $conn->query("CREATE TABLE IF NOT EXISTS user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'adigh', 'it') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $test_users = [
        ['testuser', md5('password'), 'user'],
        ['testadigh', md5('password'), 'adigh'],
        ['testit', md5('password'), 'it']
    ];
    
    foreach ($test_users as $user) {
        $insert = $conn->prepare("INSERT IGNORE INTO user (username, password, role) VALUES (?, ?, ?)");
        $insert->bind_param("sss", $user[0], $user[1], $user[2]);
        $insert->execute();
        $insert->close();
    }
    
    echo "<p style='color: green;'>✅ Test users created!</p>";
    echo "<p><a href='check_users.php'>Refresh</a></p>";
}

$conn->close();
?>
