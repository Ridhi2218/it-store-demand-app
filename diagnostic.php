<?php
echo "<h1>System Diagnostic</h1>";
echo "<h2>PHP Information:</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Current File: " . __FILE__ . "<br>";
echo "Current Directory: " . __DIR__ . "<br>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";

echo "<h2>File Check:</h2>";
$dashboard_path = __DIR__ . '/dashboard.php';
echo "Looking for dashboard.php at: $dashboard_path<br>";
if(file_exists($dashboard_path)) {
    echo "✓ File EXISTS<br>";
    echo "File size: " . filesize($dashboard_path) . " bytes<br>";
    echo "Last modified: " . date("Y-m-d H:i:s", filemtime($dashboard_path)) . "<br>";
    echo "First 200 characters:<br>";
    echo "<pre>" . htmlspecialchars(substr(file_get_contents($dashboard_path), 0, 200)) . "</pre>";
} else {
    echo "✗ File DOES NOT EXIST<br>";
}

echo "<h2>Session Check:</h2>";
session_start();
if(isset($_SESSION['username'])) {
    echo "✓ Session active<br>";
    echo "Username: " . $_SESSION['username'] . "<br>";
    echo "Role: " . $_SESSION['role'] . "<br>";
} else {
    echo "✗ No active session<br>";
}

echo "<h2>Database Check:</h2>";
$conn = new mysqli('localhost', 'root', '', 'demand_system');
if ($conn->connect_error) {
    echo "✗ Connection failed: " . $conn->connect_error . "<br>";
} else {
    echo "✓ Database connected<br>";
    $result = $conn->query("SELECT COUNT(*) as cnt FROM demands");
    if($result) {
        $row = $result->fetch_assoc();
        echo "Total demands in database: " . $row['cnt'] . "<br>";
    }
}

echo "<h2>Opcache Status:</h2>";
if(function_exists('opcache_get_status')) {
    $status = opcache_get_status();
    echo "Opcache enabled: " . ($status['opcache_enabled'] ? 'YES' : 'NO') . "<br>";
    if($status['opcache_enabled']) {
        echo "<a href='diagnostic.php?clear=1'>Click here to clear opcache</a><br>";
        if(isset($_GET['clear'])) {
            opcache_reset();
            echo "<strong style='color: green;'>Opcache cleared!</strong><br>";
        }
    }
} else {
    echo "Opcache not available<br>";
}

echo "<h2>Action:</h2>";
echo "<a href='dashboard_working.php' style='background: green; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Try Working Dashboard</a>";
?>