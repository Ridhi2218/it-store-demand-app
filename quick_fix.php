<?php
// Quick Fix for CFEES Login Issues
require_once 'db_connect.php';

echo "<h2>CFEES Password Fix</h2>";

// Update passwords for test users
$users = [
    ['user_name' => 'testuser', 'password' => 'test123', 'role' => 'user'],
    ['user_name' => 'adigh', 'password' => 'test123', 'role' => 'adigh'],
    ['user_name' => 'itadmin', 'password' => 'test123', 'role' => 'it']
];

foreach ($users as $user) {
    // Create bcrypt hash
    $hash = password_hash($user['password'], PASSWORD_DEFAULT);
    
    // Update database
    $stmt = $conn->prepare("UPDATE cms_role SET password = ? WHERE user_name = ? AND role = ?");
    $stmt->bind_param("sss", $hash, $user['user_name'], $user['role']);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "<p style='color:green'>✓ Updated {$user['user_name']}</p>";
    } else {
        echo "<p style='color:orange'>⚠ {$user['user_name']} not found or already updated</p>";
    }
}

echo "<h3>Login Credentials:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Username</th><th>Password</th><th>Role</th></tr>";
echo "<tr><td>testuser</td><td>test123</td><td>user</td></tr>";
echo "<tr><td>adigh</td><td>test123</td><td>adigh</td></tr>";
echo "<tr><td>itadmin</td><td>test123</td><td>it</td></tr>";
echo "</table>";

echo "<p><a href='login.php'>Go to Login</a></p>";
?>
