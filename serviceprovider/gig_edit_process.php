<?php
include '../db/dbconnect.php';

if (isset($_POST['update_service'])) {
    $service_id = mysqli_real_escape_string($conn, $_POST['service_id']);
    $service_title = mysqli_real_escape_string($conn, $_POST['service_title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']);
    $sp_id = $_SESSION['sp_id'];

    // Verify service belongs to current service provider
    $verify_sql = "SELECT * FROM `sp_service` WHERE service_id = '$service_id' AND sp_id = '$sp_id'";
    $verify_result = mysqli_query($conn, $verify_sql);

    if (mysqli_num_rows($verify_result) == 0) {
        $_SESSION['statusfail'] = "Unauthorized access or service not found";
        header("Location: view_gig.php");
        exit();
    }

    // Update service
    $update_sql = "UPDATE `sp_service` SET 
                   service_title = '$service_title',
                   price = '$price',
                   description = '$description',
                   availability = '$availability'
                   WHERE service_id = '$service_id' AND sp_id = '$sp_id'";

    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['status'] = "Service updated successfully!";
    } else {
        $_SESSION['statusfail'] = "Failed to update service. Please try again.";
    }
} else {
    $_SESSION['statusfail'] = "Invalid request";
}

header("Location: view_gig.php");
exit();
?>