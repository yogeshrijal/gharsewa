<?php
session_start();
include '../db/dbconnect.php';

// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    header('Location: ../login.php');
    exit();
}

if (isset($_POST['cancel_order'])) {
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $customer_id = mysqli_real_escape_string($conn, $_POST['customer_id']);
    
    // Verify that the order belongs to the logged-in customer
    $verify_query = "SELECT * FROM `order_master` WHERE `order_id` = '$order_id' AND `customer_id` = '$customer_id'";
    $verify_result = mysqli_query($conn, $verify_query);
    
    if (mysqli_num_rows($verify_result) > 0) {
        // Check if any service in the order is already in progress or completed
        $check_status_query = "SELECT * FROM `user_order` WHERE `order_id` = '$order_id' AND (`status` = 'inprogress' OR `status` = 'completed')";
        $check_status_result = mysqli_query($conn, $check_status_query);
        
        if (mysqli_num_rows($check_status_result) > 0) {
            // Cannot cancel - service already in progress or completed
            $_SESSION['error_message'] = "Cannot cancel order! One or more services are already in progress or completed.";
            header('Location: ../customer/order_details.php');
            exit();
        }
        
        // Update order_master table to mark order as cancelled
        $update_master_query = "UPDATE `order_master` SET `order_status` = 'cancelled' WHERE `order_id` = '$order_id'";
        $update_master_result = mysqli_query($conn, $update_master_query);
        
        // Update all services in user_order table to cancelled status
        $update_services_query = "UPDATE `user_order` SET `status` = 'cancelled' WHERE `order_id` = '$order_id'";
        $update_services_result = mysqli_query($conn, $update_services_query);
        
        if ($update_master_result && $update_services_result) {
            $_SESSION['success_message'] = "Order #$order_id has been cancelled successfully!";
            header('Location: ../customer/order_details.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Failed to cancel order. Please try again.";
            header('Location: ../customer/order_details.php');
            exit();
        }
    } else {
        $_SESSION['error_message'] = "Invalid order or unauthorized access!";
        header('Location: ../customer/order_details.php');
        exit();
    }
} else {
    header('Location: ../customer/order_details.php');
    exit();
}
?>