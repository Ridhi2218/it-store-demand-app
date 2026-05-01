<?php
require_once "config.php";

// Test database connection
echo "<h2>Database Connection Test</h2>";

if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>✅ Database connected successfully!</p>";
}

// Check if user table exists
$table_check = $conn->query("SHOW TABLES LIKE 'user'");
if ($table_check->num_rows > 0) {
    echo "<p style='color: green;'>✅ User table exists!</p>";
    
    // Show table structure
    echo "<h3>User Table Structure:</h3>";
    $structure = $conn->query("DESCRIBE user");
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while($row = $structure->fetch_assoc()) {
        echo "<tr><td>" . $row['Field'] . "</td><td>" . $row['Type'] . "</td><td>" . $row['Null'] . "</td><td>" . $row['Key'] . "</td></tr>";
    }
    echo "</table>";
    
    // Show existing users
    echo "<h3>Existing Users:</h3>";
    $users = $conn->query("SELECT id, username, role FROM user");
    if ($users->num_rows > 0) {
        echo "<table border='1'><tr><th>ID</th><th>Username</th><th>Role</th></tr>";
        while($row = $users->fetch_assoc()) {
            echo "<tr><td>" . $row['id'] . "</td><td>" . $row['username'] . "</td><td>" . $row['role'] . "</td></tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ No users found in the table.</p>";
    }
} else {
    echo "<p style='color: red;'>❌ User table does not exist!</p>";
    
    // Create user table
    echo "<h3>Creating user table...</h3>";
    $create_table = "CREATE TABLE user (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'adigh', 'it') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($create_table)) {
        echo "<p style='color: green;'>✅ User table created successfully!</p>";
        
        // Insert test users
        echo "<h3>Inserting test users...</h3>";
        $test_users = [
            ['testuser', 'password', 'user'],
            ['testadigh', 'password', 'adigh'],
            ['testit', 'password', 'it']
        ];
        
        foreach ($test_users as $user_data) {
            $username = $user_data[0];
            $password = md5($user_data[1]); // Using MD5 for simplicity
            $role = $user_data[2];
            
            $insert = $conn->prepare("INSERT INTO user (username, password, role) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $username, $password, $role);
            
            if ($insert->execute()) {
                echo "<p style='color: green;'>✅ User '$username' created with role '$role'</p>";
            } else {
                echo "<p style='color: red;'>❌ Failed to create user '$username': " . $insert->error . "</p>";
            }
            $insert->close();
        }
    } else {
        echo "<p style='color: red;'>❌ Failed to create user table: " . $conn->error . "</p>";
    }
}

$conn->close();
?>
