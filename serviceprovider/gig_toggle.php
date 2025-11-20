<?php
session_start();
include '../db/dbconnect.php';

// Check if user is logged in
if (!isset($_SESSION['sp_id'])) {
    header("Location: login.php");
    exit();
}

// Check if service_id is provided
if (!isset($_GET['service_id'])) {
    $_SESSION['statusfail'] = "Invalid request";
    header("Location: gig_view.php");
    exit();
}

$service_id = mysqli_real_escape_string($conn, $_GET['service_id']);
$sp_id = $_SESSION['sp_id'];

// Get current status using prepared statement
$verify_sql = "SELECT availability FROM `sp_service` WHERE service_id = ? AND sp_id = ?";
$stmt = mysqli_prepare($conn, $verify_sql);
mysqli_stmt_bind_param($stmt, "ii", $service_id, $sp_id);
mysqli_stmt_execute($stmt);
$verify_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($verify_result) == 0) {
    $_SESSION['statusfail'] = "Service not found or unauthorized access";
    header("Location: gig_view.php");
    exit();
}

$row = mysqli_fetch_assoc($verify_result);
$current_status = (int)$row['availability']; // Convert to integer

// Toggle: 1 becomes 0, 0 becomes 1
$new_status = ($current_status === 1) ? 0 : 1;
$message = ($new_status === 1) ? "Service activated successfully!" : "Service deactivated successfully!";

// Update status using prepared statement
$update_sql = "UPDATE `sp_service` SET availability = ? WHERE service_id = ? AND sp_id = ?";
$stmt2 = mysqli_prepare($conn, $update_sql);
mysqli_stmt_bind_param($stmt2, "iii", $new_status, $service_id, $sp_id);

if (mysqli_stmt_execute($stmt2)) {
    $_SESSION['status'] = $message;
} else {
    $_SESSION['statusfail'] = "Failed to update service status: " . mysqli_error($conn);
}

header("Location: gig_view.php");
exit();
?>