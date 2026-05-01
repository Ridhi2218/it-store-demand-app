<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Login Debug Information</h2>";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>📤 Form Data Received:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $login_username = trim($_POST["username"]);
    $input_password = trim($_POST["password"]);
    $role = isset($_POST["role"]) ? trim($_POST["role"]) : "";
    
    echo "<h3>🔍 Processed Data:</h3>";
    echo "<p><strong>Username:</strong> " . htmlspecialchars($login_username) . "</p>";
    echo "<p><strong>Password:</strong> " . htmlspecialchars($input_password) . "</p>";
    echo "<p><strong>Role:</strong> " . htmlspecialchars($role) . "</p>";
    
    // Include config
    require_once "config.php";
    
    echo "<h3>🗄️ Database Connection:</h3>";
    if ($conn->connect_error) {
        echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
    } else {
        echo "<p style='color: green;'>✅ Connected successfully!</p>";
    }
    
    // Query user
    $sql = "SELECT * FROM user WHERE username = ? AND role = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("ss", $login_username, $role);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        echo "<h3>👤 User Query Results:</h3>";
        if ($row) {
            echo "<p style='color: green;'>✅ User found!</p>";
            echo "<pre>";
            print_r($row);
            echo "</pre>";
            
            // Test password
            $input_md5 = md5($input_password);
            echo "<h3>🔐 Password Check:</h3>";
            echo "<p><strong>Input Password:</strong> " . htmlspecialchars($input_password) . "</p>";
            echo "<p><strong>Input MD5:</strong> " . $input_md5 . "</p>";
            echo "<p><strong>Stored Password:</strong> " . $row["password"] . "</p>";
            echo "<p><strong>Match:</strong> " . ($row["password"] === $input_md5 ? "✅ YES" : "❌ NO") . "</p>";
            
            if ($row["password"] === $input_md5) {
                // Set session
                $_SESSION["username"] = $row["username"];
                $_SESSION["user_id"] = $row["id"];
                $_SESSION["role"] = $row["role"];
                
                echo "<h3>🎯 Session Set:</h3>";
                echo "<pre>";
                print_r($_SESSION);
                echo "</pre>";
                
                echo "<p style='color: green; font-size: 18px;'>🎉 Login Successful! Redirecting...</p>";
                echo "<script>
                    setTimeout(function() {
                        window.location.href = 'user/dashboard.php';
                    }, 2000);
                </script>";
            }
        } else {
            echo "<p style='color: red;'>❌ User not found!</p>";
        }
        $stmt->close();
    } else {
        echo "<p style='color: red;'>❌ Query failed: " . $conn->error . "</p>";
    }
    
    $conn->close();
} else {
    echo "<p style='color: blue;'>ℹ️ Please submit the login form to see debug information.</p>";
    echo "<p><a href='index.php'>← Back to Login</a></p>";
}
?>
