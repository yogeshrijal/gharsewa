<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../db/dbconnect.php';
$title = 'My Services';
include 'assets/include/sp_header.php';

// Check if user is logged in
if (!isset($_SESSION['sp_id'])) {
    header("Location: login.php");
    exit();
}

$sp_id = $_SESSION['sp_id'];
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="row">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>My Services</strong></h5>
            <span class="text-secondary">Dashboard <i class="fa fa-angle-right"></i> My Services</span>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-sm-12">
            <div class="mt-4 mb-4 p-3 bg-white border shadow-sm lh-sm">
                <div class="product-list">
                    <div class="table-responsive product-list">
                        <table class="table table-bordered table-striped mt-3" id="myServicesTable">
                            <thead>
                                <tr>
                                    <th>Service ID</th>
                                    <th>Service Title</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                try {
                                    // Query from sp_service table
                                    $query = "SELECT s.*, c.category_name 
                                             FROM sp_service s
                                             LEFT JOIN category c ON s.category_id = c.category_id
                                             WHERE s.sp_id = ? 
                                             ORDER BY s.service_id DESC";
                                    
                                    $stmt = mysqli_prepare($conn, $query);
                                    
                                    if (!$stmt) {
                                        throw new Exception("Prepare failed: " . mysqli_error($conn));
                                    }
                                    
                                    mysqli_stmt_bind_param($stmt, "i", $sp_id);
                                    
                                    if (!mysqli_stmt_execute($stmt)) {
                                        throw new Exception("Execute failed: " . mysqli_stmt_error($stmt));
                                    }
                                    
                                    $result = mysqli_stmt_get_result($stmt);
                                    
                                    if (mysqli_num_rows($result) > 0) {
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            $service_id = htmlspecialchars($row['service_id']);
                                            $service_title = htmlspecialchars($row['service_title']);
                                            $cat_name = htmlspecialchars($row['category_name'] ?? 'N/A');
                                            $price = htmlspecialchars($row['price']);
                                            $description = htmlspecialchars(substr($row['description'], 0, 50)) . '...';
                                    ?>
                                            <tr>
                                                <td class="align-middle"><?php echo $service_id; ?></td>
                                                <td class="align-middle">
                                                    <strong><?php echo $service_title; ?></strong><br>
                                                    <small class="text-muted"><?php echo $description; ?></small>
                                                </td>
                                                <td class="align-middle"><?php echo $cat_name; ?></td>
                                                <td class="align-middle">Rs. <?php echo number_format($price, 2); ?></td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="4" class="text-center">No services found. <a href="add_service.php">Add your first service</a></td></tr>';
                                    }
                                    
                                    mysqli_stmt_close($stmt);
                                    
                                } catch (Exception $e) {
                                    echo '<tr><td colspan="4" class="text-center text-danger">Error: ' . $e->getMessage() . '</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                        <a href="sp_index.php" class="btn btn-secondary mt-3">
                            <i class="fa fa-arrow-left"></i> Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#myServicesTable').DataTable({
        "order": [[ 0, "desc" ]]
    });
});
</script>

<?php
include 'assets/include/sp_footer.php';
?>