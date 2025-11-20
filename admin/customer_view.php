<?php
include '../db/dbconnect.php';
// session_start();
include 'assets/include/admin_header.php';

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Get login_id from customer table
        $get_login = "SELECT login_id FROM customer WHERE customer_id = ?";
        $stmt = mysqli_prepare($conn, $get_login);
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $login_row = mysqli_fetch_assoc($result);
        $login_id = $login_row['login_id'];
        
        // Delete related records first (to avoid foreign key constraints)
        // Delete customer's ratings (if any)
        $delete_ratings = "DELETE FROM order_ratings WHERE order_id IN (SELECT order_id FROM user_order WHERE customer_id = ?)";
        $stmt = mysqli_prepare($conn, $delete_ratings);
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        
        // Delete customer's orders
        $delete_orders = "DELETE FROM user_order WHERE customer_id = ?";
        $stmt = mysqli_prepare($conn, $delete_orders);
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        
        // Delete customer's cart items
        $delete_cart = "DELETE FROM cart WHERE customer_id = ?";
        $stmt = mysqli_prepare($conn, $delete_cart);
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        
        // Delete customer record
        $delete_customer = "DELETE FROM customer WHERE customer_id = ?";
        $stmt = mysqli_prepare($conn, $delete_customer);
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        
        // Delete login record
        $delete_login = "DELETE FROM login WHERE login_id = ?";
        $stmt = mysqli_prepare($conn, $delete_login);
        mysqli_stmt_bind_param($stmt, "i", $login_id);
        mysqli_stmt_execute($stmt);
        
        // Commit transaction
        mysqli_commit($conn);
        
        $_SESSION['status'] = "Customer deleted successfully!";
        header("Location: customer_view.php");
        exit();
        
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        $_SESSION['statusfail'] = "Error deleting customer: " . $e->getMessage();
        header("Location: customer_view.php");
        exit();
    }
}
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">

    <div class="row ">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>Customer</strong></h5>
            <span class="text-secondary">Dashboard <i class="fa fa-angle-right"></i> View Customer Details</span>
        </div>
        <div class="col-md-auto col-lg-7">  

            <!-- Message section -->
            <?php
            //Alert OR Error Message:
            if (isset($_SESSION['status'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success! </strong> ' . $_SESSION['status'] . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                unset($_SESSION['status']);
            } elseif (isset($_SESSION['statusfail'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error! </strong> ' . $_SESSION['statusfail'] . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                unset($_SESSION['statusfail']);
            }
            ?>

        </div>
    </div>

    <div class="row mt-3">
        <div class="col-sm-12">
            <!--Datatable-->
            <div class="mt-1 mb-3 p-3 button-container bg-white border shadow-sm">

                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Address</th>
                                <th>Pincode</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php // CUSTOMER VIEW CODE. Data get from CUSTOMER & CITY table using inner join because we need "city name" from city table.
                            $sql = "SELECT `customer`.* , `city`.*
                            FROM `customer` INNER JOIN `city` 
                            ON `customer`.city_id=`city`.city_id";
                            $result = mysqli_query($conn, $sql);
                            if ($result) {
                                $sno = 0;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $sno = $sno + 1;
                                    $login_id = $row['login_id'];
                                    $customer_id = $row['customer_id'];
                                    $first_name = $row['first_name'];
                                    $last_name = $row['last_name'];
                                    $email = $row['email'];
                                    $phone = $row['phone'];
                                    $city = $row['city_name'];
                                    $address = $row['address'];
                                    $pincode = $row['pincode'];
                            ?>
                                    <tr>
                                        <td><?php echo $sno ?></td>
                                        <td><?php echo $first_name." ".$last_name  ?></td>
                                        <td><?php echo $email ?></td>
                                        <td><?php echo $phone ?></td>
                                        <td><?php echo $city ?></td>
                                        <td><?php echo $address ?></td>
                                        <td><?php echo $pincode ?></td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm delete-btn" 
                                                    data-id="<?php echo $customer_id ?>" 
                                                    data-name="<?php echo htmlspecialchars($first_name.' '.$last_name) ?>">
                                                <i class="fa fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Sno.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>City</th>
                                <th>Address</th>
                                <th>Pincode</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <!--/Datatable-->

        </div>
    </div>

</div>

<!-- Page JavaScript Files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/jquery-1.12.4.min.js"></script>
<!--Popper JS-->
<script src="assets/js/popper.min.js"></script>
<!--Bootstrap-->
<script src="assets/js/bootstrap.min.js"></script>
<!--Sweet alert JS-->
<script src="assets/js/sweetalert.js"></script>
<!--Progressbar JS-->
<script src="assets/js/progressbar.min.js"></script>
<!--Charts-->
<!--Canvas JS-->
<script src="assets/js/charts/canvas.min.js"></script>
<!--Bootstrap Calendar JS-->
<script src="assets/js/calendar/bootstrap_calendar.js"></script>
<script src="assets/js/calendar/demo.js"></script>
<!--Bootstrap Calendar-->
<!--Datatable-->
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>
<!--JsGrid table-->
<script src="assets/js/jsgrid.min.js"></script>
<script src="assets/js/jsgrid-demo.php"></script>

<!--Custom Js Script-->
<script src="assets/js/custom.js"></script>
<!--Custom Js Script-->

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#example').DataTable();

        // Delete confirmation with SweetAlert
        $('.delete-btn').on('click', function(e) {
            e.preventDefault();
            
            var customerId = $(this).data('id');
            var customerName = $(this).data('name');
            
            swal({
                title: "Are you sure?",
                text: "Do you want to delete customer: " + customerName + "?\n\nThis will also delete:\n• All their orders\n• Cart items\n• Ratings\n• Login credentials\n\nThis action cannot be undone!",
                icon: "warning",
                buttons: {
                    cancel: {
                        text: "Cancel",
                        value: null,
                        visible: true,
                        className: "btn btn-secondary",
                        closeModal: true,
                    },
                    confirm: {
                        text: "Yes, Delete",
                        value: true,
                        visible: true,
                        className: "btn btn-danger",
                        closeModal: true
                    }
                },
                dangerMode: true,
            })
            .then((willDelete) => {
                if (willDelete) {
                    // Show loading
                    swal({
                        title: "Deleting...",
                        text: "Please wait",
                        icon: "info",
                        buttons: false,
                        closeOnClickOutside: false,
                        closeOnEsc: false
                    });
                    
                    // Redirect to delete
                    window.location.href = 'customer_view.php?delete_id=' + customerId;
                }
            });
        });
    });
</script>

<?php
include 'assets/include/admin_footer.php';
?>