<?php
// One-time script to hash passwords properly
// DELETE THIS FILE AFTER RUNNING FOR SECURITY

require_once 'db_connection.php';

echo "<h2>Hashing Passwords for Test Users</h2>";

// Users to update with their passwords
$users = [
    ['username' => 'testuser', 'password' => 'test123', 'role' => 'user'],
    ['username' => 'adigh', 'password' => 'test123', 'role' => 'adigh'],
    ['username' => 'itadmin', 'password' => 'test123', 'role' => 'it']
];

foreach ($users as $user) {
    // Create secure password hash
    $hashed_password = password_hash($user['password'], PASSWORD_DEFAULT);
    
    // Update user password
    $sql = "UPDATE cms_role SET password = ? WHERE user_name = ? AND role = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $hashed_password, $user['username'], $user['role']);
    
    if ($stmt->execute()) {
        $affected = $stmt->affected_rows;
        if ($affected > 0) {
            echo "<p style='color: green;'>✓ Updated password for: <strong>{$user['username']}</strong> (role: {$user['role']})</p>";
            echo "<p style='color: blue; margin-left: 20px;'>Password: {$user['password']}</p>";
            echo "<p style='color: gray; margin-left: 20px; font-size: 12px;'>Hash: " . substr($hashed_password, 0, 20) . "...</p>";
        } else {
            echo "<p style='color: orange;'>⚠ User not found: <strong>{$user['username']}</strong> (role: {$user['role']})</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Error updating {$user['username']}: " . $conn->error . "</p>";
    }
}

// Verify the updates
echo "<h3>Verification:</h3>";
$verify_sql = "SELECT user_name, role, LEFT(password, 20) as hash_start FROM cms_role WHERE user_name IN ('testuser', 'adigh', 'itadmin')";
$result = $conn->query($verify_sql);

echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr><th>Username</th><th>Role</th><th>Password Hash (start)</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['user_name']}</td>";
    echo "<td>{$row['role']}</td>";
    echo "<td>{$row['hash_start']}...</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h3>Login Credentials:</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr><th>Username</th><th>Password</th><th>Role</th></tr>";
echo "<tr><td>testuser</td><td>test123</td><td>user</td></tr>";
echo "<tr><td>adigh</td><td>test123</td><td>adigh</td></tr>";
echo "<tr><td>itadmin</td><td>test123</td><td>it</td></tr>";
echo "</table>";

echo "<div style='background: #ffe6e6; padding: 10px; margin: 20px 0; border-left: 4px solid #ff0000;'>";
echo "<strong>⚠ SECURITY WARNING:</strong> Delete this file (hash_password.php) after running it!";
echo "</div>";

echo "<p><a href='login.php'>← Back to Login</a></p>";
?>
