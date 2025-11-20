<?php
include '../db/dbconnect.php';
$title = 'Rejected Orders';
include 'assets/include/sp_header.php';

// Check if user is logged in
if (!isset($_SESSION['sp_id'])) {
    header("Location: login.php");
    exit();
}

$sp_id = mysqli_real_escape_string($conn, $_SESSION['sp_id']);
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="row">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>Rejected Orders</strong></h5>
            <span class="text-secondary">Dashboard <i class="fa fa-angle-right"></i> Rejected Orders</span>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-sm-12">
            <div class="mt-4 mb-4 p-3 bg-white border shadow-sm lh-sm">
                <div class="product-list">
                    <div class="table-responsive product-list">
                        <table class="table table-bordered table-striped mt-3" id="rejectedOrdersTable">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                    <th>Pincode</th>
                                    <th>Pay mode</th>
                                    <th>Order date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT DISTINCT om.* 
                                         FROM order_master om
                                         INNER JOIN user_order uo ON om.order_id = uo.order_id
                                         WHERE uo.sp_id = ? AND uo.status = 'rejected'
                                         ORDER BY om.order_date DESC";
                                
                                $stmt = mysqli_prepare($conn, $query);
                                mysqli_stmt_bind_param($stmt, "i", $sp_id);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);
                                
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $order_id = htmlspecialchars($row['order_id']);
                                        $full_name = htmlspecialchars($row['full_name']);
                                        $phone = htmlspecialchars($row['phone']);
                                        $address = htmlspecialchars($row['address']);
                                        $pincode = htmlspecialchars($row['pincode']);
                                        $pay_mode = htmlspecialchars($row['pay_mode']);
                                        $order_date = date('j F, Y g:i A', strtotime($row['order_date']));
                                ?>
                                        <tr>
                                            <td class="align-middle"><?php echo $order_id; ?></td>
                                            <td class="align-middle"><?php echo $full_name; ?></td>
                                            <td class="align-middle"><?php echo $phone; ?></td>
                                            <td class="align-middle"><?php echo $address; ?></td>
                                            <td class="align-middle"><?php echo $pincode; ?></td>
                                            <td class="align-middle"><?php echo $pay_mode; ?></td>
                                            <td class="align-middle"><?php echo $order_date; ?></td>
                                            <td class="align-middle">
                                                <span class="badge badge-danger">Rejected</span>
                                            </td>
                                            <td class="align-middle text-center">
                                                <a href="order_details.php?order_id=<?php echo $order_id; ?>&sp_id=<?php echo $sp_id; ?>">
                                                    <button class="btn btn-theme mb-2" title="View Details">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                </a>
                                            </td>
                                        </tr>
                                <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="9" class="text-center">No rejected orders found</td></tr>';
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
    $('#rejectedOrdersTable').DataTable({
        "order": [[ 0, "desc" ]]
    });
});
</script>

<?php
include 'assets/include/sp_footer.php';
?>