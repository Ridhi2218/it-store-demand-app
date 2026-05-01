<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'it') {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $demand_id = intval($_POST['demand_id']);
    $ip_address = $_POST['ip_address'];
    $allowatch = $_POST['allowatch'];
    $remarks = $_POST['remarks'];
    $dprot_no = $_POST['dprot_no'];
    $assigned_by = $_SESSION['username'];
    
    // Update demand status to ip_assigned - FIXED SQL Injection
    $sql = "UPDATE demands SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $demand_id);
    $status = 'ip_assigned';
    
    if ($stmt->execute()) {
        // Insert IT assignment details - FIXED SQL Injection
        $sql_assignment = "INSERT INTO it_assignments (demand_id, ip_address, allowatch, remarks, dprot_no, assigned_by, assigned_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt_assignment = $conn->prepare($sql_assignment);
        $stmt_assignment->bind_param("isssss", $demand_id, $ip_address, $allowatch, $remarks, $dprot_no, $assigned_by);
        
        if ($stmt_assignment->execute()) {
            $_SESSION['success'] = 'IP address assigned successfully!';
        } else {
            $_SESSION['error'] = 'Error saving assignment details: ' . $conn->error;
        }
    } else {
        $_SESSION['error'] = 'Error updating demand status: ' . $conn->error;
    }
}

header('Location: it_dashboard.php');
exit();
?>
