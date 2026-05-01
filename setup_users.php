<?php
// Simple script to add test users
require_once 'db_connect.php';

echo "<h2>Adding Test Users to CFEES System</h2>";

// Test users with MD5 hashed passwords
$users = [
    [100, 'testuser', '482c811da5d5b4bc6d497ffa98491e38', 'user', 'Test', 'User'],
    [101, 'adigh', '482c811da5d5b4bc6d497ffa98491e38', 'adigh', 'ADIGH', 'Admin'],
    [102, 'itadmin', '482c811da5d5b4bc6d497ffa98491e38', 'it', 'IT', 'Admin']
];

foreach ($users as $user) {
    list($id, $username, $password, $role, $first_name, $last_name) = $user;
    
    // Check if user exists
    $check = $conn->prepare("SELECT id FROM cms_role WHERE user_name = ?");
    $check->bind_param("s", $username);
    $check->execute();
    
    if ($check->get_result()->num_rows == 0) {
        // Insert user
        $sql = "INSERT INTO cms_role (id, user_name, password, role, first_name, last_name, status) VALUES (?, ?, ?, ?, ?, ?, 'Active')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssss", $id, $username, $password, $role, $first_name, $last_name);
        
        if ($stmt->execute()) {
            echo "<p style='color: green;'>✓ Created user: <strong>$username</strong> (password: password123, role: $role)</p>";
        } else {
            echo "<p style='color: red;'>✗ Error creating user $username: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color: orange;'>⚠ User <strong>$username</strong> already exists</p>";
    }
}

echo "<h3>Test Credentials:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Username</th><th>Password</th><th>Role</th></tr>";
echo "<tr><td>testuser</td><td>password123</td><td>user</td></tr>";
echo "<tr><td>adigh</td><td>password123</td><td>adigh</td></tr>";
echo "<tr><td>itadmin</td><td>password123</td><td>it</td></tr>";
echo "</table>";

echo "<p><a href='login.php'>← Back to Login</a></p>";
?>
