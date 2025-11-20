<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db/dbconnect.php';
session_start();

if(isset($_GET['deleteid'])){
    $service_id = mysqli_real_escape_string($conn, $_GET['deleteid']);
    
    // Delete from all related tables first
    // 1. Delete from user_order table
    $delete_orders = "DELETE FROM `user_order` WHERE `service_id` = '$service_id'";
    mysqli_query($conn, $delete_orders);
    
    // 2. Delete from sp_service table (service provider associations)
    $delete_sp_service = "DELETE FROM `sp_service` WHERE `service_id` = '$service_id'";
    mysqli_query($conn, $delete_sp_service);
    
    // Add more tables here if needed (only if they exist in your database)
    // Example:
    // $delete_cart = "DELETE FROM `cart` WHERE `service_id` = '$service_id'";
    // mysqli_query($conn, $delete_cart);
    
    // Finally, delete the service itself
    $sql = "DELETE FROM `service` WHERE `service_id` = '$service_id'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_affected_rows($conn) > 0){
        $_SESSION['status'] = "Service and all related data deleted successfully.";
    } else {
        $_SESSION['statusfail'] = "Failed to delete service: " . mysqli_error($conn);
    }
    
    header("location: service_view.php");
    exit();
    
} else {
    $_SESSION['statusfail'] = "Invalid request.";
    header("location: service_view.php");
    exit();
}
?>