<?php
// Database configuration
$host     = 'localhost';
$dbname   = 'demand_system';
$username = 'root';   // Change if different
$password = '';       // Change if you have a password

// Create MySQLi connection  (order: host, user, pass, dbname)
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");
?>