<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db/dbconnect.php';
session_start();

if(isset($_GET['deleteid'])){
    $category_id = mysqli_real_escape_string($conn, $_GET['deleteid']);
    
    // Check if category is being used in service table
    $check_sql = "SELECT COUNT(*) as count FROM `service` WHERE `category_id` = '$category_id'";
    $check_result = mysqli_query($conn, $check_sql);
    $row = mysqli_fetch_assoc($check_result);
    
    if($row['count'] > 0){
        // Category is in use, cannot delete
        $_SESSION['statusfail'] = "Cannot delete this category. It has {$row['count']} service(s) associated with it. Please remove or reassign those services first.";
        header("location: category_view.php");
        exit();
    }
    
    // Safe to delete
    $sql = "DELETE FROM `category` WHERE `category_id` = '$category_id'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_affected_rows($conn) > 0){
        $_SESSION['status'] = "Category deleted successfully.";
    } else {
        $_SESSION['statusfail'] = "Failed to delete category.";
    }
    
    header("location: category_view.php");
    exit();
} else {
    $_SESSION['statusfail'] = "Invalid request.";
    header("location: category_view.php");
    exit();
}
?>