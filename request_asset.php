<?php
session_start();
include 'db.php';
include 'includes/auth_check_emp.php';

$emp_id = $_SESSION['emp_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['asset_id']) || empty($_POST['asset_id'])) {
        die("Error: No asset selected.");
    }

    $asset_id = intval($_POST['asset_id']);
    $details  = $conn->real_escape_string($_POST['details']);

    // Insert request into database
    $sql = "INSERT INTO asset_requests 
                (emp_id, asset_id, details, request_date, request_type, status, created_at) 
            VALUES 
                ($emp_id, $asset_id, '$details', CURDATE(), 'assign', 'Pending', NOW())";

    if ($conn->query($sql)) {
        // Log notification
        $msg = $conn->real_escape_string($_SESSION['emp_name'] . " requested asset ID $asset_id - $details");
        $conn->query("INSERT INTO notifications(emp_id, message) VALUES($emp_id, '$msg')");

        header('Location: employee_dashboard.php?msg=Request+submitted+successfully');
        exit;
    } else {
        die("Database Error: " . $conn->error);
    }
}

header('Location: employee_dashboard.php');
exit;
