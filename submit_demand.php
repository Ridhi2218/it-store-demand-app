<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $group_name = $_POST['group_name'];
    $designation = $_POST['designation'];
    $serial_no = $_POST['serial_no'];
    $demand_type = $_POST['demand_type'];
    $description = $_POST['description'];
    
    // FIXED SQL Injection - using prepared statements
    $sql = "INSERT INTO demands (username, group_name, designation, serial_no, demand_type, description, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $username, $group_name, $designation, $serial_no, $demand_type, $description);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = 'Demand submitted successfully!';
    } else {
        $_SESSION['error'] = 'Error submitting demand: ' . $conn->error;
    }
}

header('Location: user_dashboard.php');
exit();
?>
