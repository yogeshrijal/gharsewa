<?php
session_start();
include '../db/dbconnect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_username'])) {
    header("Location: login.php");
    exit();
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Validate inputs
    if (!isset($_POST['order_id']) || !isset($_POST['status'])) {
        $_SESSION['statusfail'] = "Invalid request";
        header("Location: total_orders.php");
        exit();
    }
    
    $order_id = (int)$_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    // Validate status values
    $valid_statuses = ['pending', 'processing', 'completed', 'rejected', 'cancelled'];
    if (!in_array($status, $valid_statuses)) {
        $_SESSION['statusfail'] = "Invalid status value";
        header("Location: order_details.php?order_id=" . $order_id);
        exit();
    }
    
    // Check if order exists
    $check_query = "SELECT order_id FROM user_order WHERE order_id = ?";
    $check_stmt = mysqli_prepare($conn, $check_query);
    mysqli_stmt_bind_param($check_stmt, "i", $order_id);
    mysqli_stmt_execute($check_stmt);
    $check_result = mysqli_stmt_get_result($check_stmt);
    
    if (mysqli_num_rows($check_result) == 0) {
        $_SESSION['statusfail'] = "Order not found";
        header("Location: total_orders.php");
        exit();
    }
    
    // Update order status
    $update_query = "UPDATE user_order SET status = ? WHERE order_id = ?";
    $update_stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($update_stmt, "si", $status, $order_id);
    
    if (mysqli_stmt_execute($update_stmt)) {
        $_SESSION['status'] = "Order status updated successfully to " . strtoupper($status);
        header("Location: order_details.php?order_id=" . $order_id);
    } else {
        $_SESSION['statusfail'] = "Failed to update order status. Please try again.";
        header("Location: order_details.php?order_id=" . $order_id);
    }
    
    mysqli_stmt_close($update_stmt);
    mysqli_stmt_close($check_stmt);
    
} else {
    // If accessed directly without POST
    header("Location: total_orders.php");
    exit();
}

mysqli_close($conn);
?>