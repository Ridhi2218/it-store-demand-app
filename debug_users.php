<?php
require_once 'db_connect.php';

echo "<h2>Current Users in cms_role Table</h2>";

// Show all current users
$sql = "SELECT id, user_name, role, first_name, last_name, LEFT(password, 10) as password_start FROM cms_role ORDER BY id";
$result = $conn->query($sql);

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Username</th><th>Role</th><th>Name</th><th>Password (start)</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$row['id']}</td>";
    echo "<td>{$row['user_name']}</td>";
    echo "<td>{$row['role']}</td>";
    echo "<td>{$row['first_name']} {$row['last_name']}</td>";
    echo "<td>{$row['password_start']}...</td>";
    echo "</tr>";
}

echo "</table>";

// Test the specific credentials from the error message
echo "<h2>Testing testuser credentials</h2>";

$username = 'testuser';
$password = md5('password123');
$role = 'user';

echo "<p><strong>Username:</strong> $username</p>";
echo "<p><strong>Password:</strong> password123</p>";
echo "<p><strong>Password Hash:</strong> $password</p>";
echo "<p><strong>Role:</strong> $role</p>";

// Check if this user exists
$sql = "SELECT * FROM cms_role WHERE user_name = ? AND password = ? AND role = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $password, $role);
$stmt->execute();
$result = $stmt->get_result();

echo "<p><strong>Rows found:</strong> " . $result->num_rows . "</p>";

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✓ User found and credentials match!</p>";
} else {
    echo "<p style='color: red;'>✗ User not found with these credentials</p>";
    
    // Check what's close
    echo "<h3>Checking for similar users:</h3>";
    $check_sql = "SELECT user_name, role FROM cms_role WHERE user_name LIKE ? OR role = ?";
    $check_stmt = $conn->prepare($check_sql);
    $like_username = "%test%";
    $check_stmt->bind_param("ss", $like_username, $role);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    while ($check_row = $check_result->fetch_assoc()) {
        echo "<p>Found: {$check_row['user_name']} (role: {$check_row['role']})</p>";
    }
}

echo "<p><a href='setup_users.php'>Create Test Users</a> | <a href='login.php'>Back to Login</a></p>";
?>
