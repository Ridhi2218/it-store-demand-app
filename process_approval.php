<?php
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'adigh') {
    header('Location: login.php');
    exit();
}

if (isset($_GET['id']) && isset($_GET['action'])) {
    $demand_id = intval($_GET['id']);
    $action = $_GET['action'];
    $approved_by = $_SESSION['username'];
    
    if ($action == 'approve') {
        $new_status = 'approved';
        $action_db = 'approved';
    } elseif ($action == 'reject') {
        $new_status = 'rejected';
        $action_db = 'rejected';
    } else {
        $_SESSION['error'] = 'Invalid action';
        header('Location: adigh_dashboard.php');
        exit();
    }
    
    // Update demand status - FIXED SQL Injection
    $sql = "UPDATE demands SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $new_status, $demand_id);
    
    if ($stmt->execute()) {
        // Log the approval/rejection - FIXED SQL Injection
        $sql_log = "INSERT INTO approvals (demand_id, approved_by, action, action_time) 
                    VALUES (?, ?, ?, NOW())";
        $stmt_log = $conn->prepare($sql_log);
        $stmt_log->bind_param("iss", $demand_id, $approved_by, $action_db);
        $stmt_log->execute();
        
        $_SESSION['success'] = 'Demand ' . $action_db . ' successfully!';
    } else {
        $_SESSION['error'] = 'Error processing demand: ' . $conn->error;
    }
}

header('Location: adigh_dashboard.php');
exit();
?>
