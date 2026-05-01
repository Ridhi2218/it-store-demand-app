<?php
// CFEES Project Status Checker
session_start();
require_once 'db_connect.php';

echo "<!DOCTYPE html><html><head><title>CFEES Project Status</title>";
echo "<style>body{font-family:Arial;padding:20px;background:#f5f5f5;}.container{background:white;padding:30px;border-radius:10px;max-width:1000px;margin:0 auto;}";
echo ".status{padding:15px;margin:10px 0;border-radius:5px;}.success{background:#d4edda;color:#155724;border:1px solid #c3e6cb;}";
echo ".warning{background:#fff3cd;color:#856404;border:1px solid #ffeaa7;}.error{background:#f8d7da;color:#721c24;border:1px solid #f5c6cb;}";
echo "table{border-collapse:collapse;width:100%;margin:15px 0;}th,td{border:1px solid #ddd;padding:12px;text-align:left;}";
echo "th{background:#f2f2f2;font-weight:bold;}</style></head><body><div class='container'>";

echo "<h1>🔍 CFEES Project Status Check</h1>";

// Check database connection
if ($conn->connect_error) {
    echo "<div class='error'>❌ Database Connection Failed: " . $conn->connect_error . "</div>";
} else {
    echo "<div class='success'>✅ Database Connection: OK</div>";
}

// Check tables
$tables = ['cms_role', 'demands', 'approvals', 'it_assignments', 'id_group'];
foreach ($tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "<div class='success'>✅ Table '$table': Exists</div>";
        
        // Count records
        $count = $conn->query("SELECT COUNT(*) as count FROM $table")->fetch_assoc()['count'];
        echo "<div class='success'>📊 Records in '$table': $count</div>";
    } else {
        echo "<div class='error'>❌ Table '$table': Missing</div>";
    }
}

// Check users
$users = $conn->query("SELECT user_name, role FROM cms_role");
if ($users && $users->num_rows > 0) {
    echo "<h3>👥 Available Users:</h3>";
    echo "<table><tr><th>Username</th><th>Role</th><th>Password</th></tr>";
    while ($user = $users->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($user['user_name']) . "</td>";
        echo "<td>" . htmlspecialchars($user['role']) . "</td>";
        echo "<td>test123</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check demands
$demands = $conn->query("SELECT id, username, status, created_at FROM demands ORDER BY id DESC LIMIT 5");
if ($demands && $demands->num_rows > 0) {
    echo "<h3>📋 Recent Demands:</h3>";
    echo "<table><tr><th>ID</th><th>Username</th><th>Status</th><th>Created</th></tr>";
    while ($demand = $demands->fetch_assoc()) {
        echo "<tr>";
        echo "<td>DR-" . str_pad($demand['id'], 4, '0', STR_PAD_LEFT) . "</td>";
        echo "<td>" . htmlspecialchars($demand['username']) . "</td>";
        echo "<td>" . htmlspecialchars($demand['status']) . "</td>";
        echo "<td>" . $demand['created_at'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// Check file permissions
$files = [
    'login.php' => 'Login Page',
    'user_dashboard.php' => 'User Dashboard',
    'adigh_dashboard.php' => 'AD/GH Dashboard',
    'it_dashboard.php' => 'IT Dashboard',
    'new_demand.php' => 'New Demand Form',
    'db_connect.php' => 'Database Connection'
];

echo "<h3>📁 File Status:</h3>";
foreach ($files as $file => $description) {
    if (file_exists($file)) {
        echo "<div class='success'>✅ $description ($file): Exists</div>";
    } else {
        echo "<div class='error'>❌ $description ($file): Missing</div>";
    }
}

// Check session
echo "<h3>🔐 Session Status:</h3>";
if (session_status() == PHP_SESSION_ACTIVE) {
    echo "<div class='success'>✅ Session: Active</div>";
} else {
    echo "<div class='warning'>⚠️ Session: Not Active</div>";
}

if (isset($_SESSION['username'])) {
    echo "<div class='success'>✅ Logged in as: " . htmlspecialchars($_SESSION['username']) . " (" . htmlspecialchars($_SESSION['role']) . ")</div>";
} else {
    echo "<div class='warning'>⚠️ Not logged in</div>";
}

echo "<h3>🚀 Quick Actions:</h3>";
echo "<ul>";
echo "<li><a href='login.php'>🔑 Go to Login</a></li>";
echo "<li><a href='cfees_password_fix.php'>🔧 Fix Passwords</a></li>";
echo "<li><a href='complete_database_setup.sql'>📊 Database Setup SQL</a></li>";
echo "<li><a href='new_demand.php'>📝 Create New Demand</a></li>";
echo "</ul>";

echo "</div></body></html>";
$conn->close();
?>
