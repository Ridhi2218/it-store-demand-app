<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'demand_system');

// Create MySQLi connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// Timezone
date_default_timezone_set('Asia/Kolkata');

// ─── Helper Functions ────────────────────────────────────────────────────────

/**
 * Sanitize user input for safe use.
 * NOTE: real_escape_string must be called BEFORE htmlspecialchars
 * so the DB escaping works on the raw string, not the HTML-encoded one.
 */
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = $conn->real_escape_string($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function checkRole($required_role) {
    if (!isLoggedIn() || $_SESSION['role'] != $required_role) {
        redirect('../index.php');
    }
}

function getLoggedInUser() {
    if (isLoggedIn()) {
        return [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role'     => $_SESSION['role'],
        ];
    }
    return null;
}
?>