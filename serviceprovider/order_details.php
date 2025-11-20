<?php
include '../db/dbconnect.php';
$title = 'Order view';
include 'assets/include/sp_header.php';

// Check if user is logged in
if (!isset($_SESSION['sp_id'])) {
    header("Location: login.php");
    exit();
}
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="row">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>Order Details</strong></h5>
            <span class="text-secondary">Workspace <i class="fa fa-angle-right"></i> Order details</span>
        </div>
        <div class="col-md-auto col-lg-7">
            <!-- Message section -->
            <?php
            if (isset($_SESSION['status_done'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success! </strong> ' . htmlspecialchars($_SESSION['status_done']) . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                unset($_SESSION['status_done']);
            } elseif (isset($_SESSION['status_undone'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error! </strong> ' . htmlspecialchars($_SESSION['status_undone']) . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                unset($_SESSION['status_undone']);
            }
            ?>
        </div>
    </div>

    <?php
    if (isset($_GET['order_id']) && isset($_GET['sp_id'])) {
        $order_id = mysqli_real_escape_string($conn, $_GET['order_id']);
        $sp_id = mysqli_real_escape_string($conn, $_GET['sp_id']);
        
        // Verify this order belongs to this service provider
        if ($sp_id != $_SESSION['sp_id']) {
            echo '<div class="alert alert-danger">Unauthorized access!</div>';
            exit();
        }
        
        // Fetch order master details
        $order_master_query = "SELECT * FROM `order_master` WHERE `order_id` = ?";
        $stmt_master = mysqli_prepare($conn, $order_master_query);
        mysqli_stmt_bind_param($stmt_master, "i", $order_id);
        mysqli_stmt_execute($stmt_master);
        $order_master_result = mysqli_stmt_get_result($stmt_master);
        
        if (mysqli_num_rows($order_master_result) == 0) {
            echo '<div class="alert alert-danger">Order not found!</div>';
            exit();
        }
        
        $order_master = mysqli_fetch_assoc($order_master_result);
    ?>

        <div class="row mt-3">
            <!-- Customer Info Card -->
            <div class="col-lg-4 col-md-12 mb-3">
                <!-- Customer Information -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fa fa-user"></i> Customer Information</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">
                            <strong> Name:</strong><br>
                            <?php echo htmlspecialchars($order_master['full_name']); ?>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fa fa-phone"></i> Phone:</strong><br>
                            <a href="tel:<?php echo $order_master['phone']; ?>" class="btn btn-success btn-sm btn-block">
                                <i class="fa fa-phone"></i> <?php echo htmlspecialchars($order_master['phone']); ?>
                            </a>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fa fa-map-marker"></i> Address:</strong><br>
                            <?php echo htmlspecialchars($order_master['address']); ?>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fa fa-envelope"></i> Pincode:</strong>
                            <?php echo htmlspecialchars($order_master['pincode']); ?>
                        </p>
                        <p class="mb-2">
                            <strong><i class="fa fa-credit-card"></i> Payment:</strong>
                            <span class="badge badge-info"><?php echo htmlspecialchars($order_master['pay_mode']); ?></span>
                        </p>
                        <p class="mb-0">
                            <strong><i class="fa fa-calendar"></i> Order Date:</strong><br>
                            <?php echo date('j F, Y g:i A', strtotime($order_master['order_date'])); ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="col-lg-8 col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fa fa-shopping-cart"></i> Order #<?php echo htmlspecialchars($order_id); ?></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="5%">Sno.</th>
                                        <th>Service</th>
                                        <th width="10%">Price</th>
                                        <th width="8%">Qty</th>
                                        <th width="12%">Status</th>
                                        <th width="10%">Total</th>
                                        <th width="15%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query1 = "SELECT * FROM `user_order` WHERE `order_id` = ? AND `sp_id` = ?";
                                    $stmt = mysqli_prepare($conn, $query1);
                                    mysqli_stmt_bind_param($stmt, "ii", $order_id, $sp_id);
                                    mysqli_stmt_execute($stmt);
                                    $result1 = mysqli_stmt_get_result($stmt);
                                    
                                    $total = 0;
                                    $sno = 0;
                                    
                                    if ($result1 && mysqli_num_rows($result1) > 0) {
                                        while ($row1 = mysqli_fetch_assoc($result1)) {
                                            $service_id = $row1['service_id'];
                                            $service_title = $row1['service_title'];
                                            $price = $row1['price'];
                                            $qty = $row1['qty'];
                                            $status = $row1['status'];
                                            $line_total = $price * $qty;
                                            $total += $line_total;
                                            $sno++;
                                            
                                            // Status badge colors
                                            $status_badges = [
                                                'pending' => '<span class="badge badge-warning">Pending</span>',
                                                'rejected' => '<span class="badge badge-danger">Rejected</span>',
                                                'inprogress' => '<span class="badge badge-primary">In Progress</span>',
                                                'completed' => '<span class="badge badge-success">Completed</span>',
                                                'uncompleted' => '<span class="badge badge-secondary">Uncompleted</span>'
                                            ];
                                    ?>
                                            <tr>
                                                <td class="text-center"><?php echo $sno; ?></td>
                                                <td><?php echo htmlspecialchars($service_title); ?></td>
                                                <td class="text-right">Rs. <?php echo number_format($price, 2); ?></td>
                                                <td class="text-center"><?php echo $qty; ?></td>
                                                <td class="text-center"><?php echo $status_badges[$status] ?? htmlspecialchars($status); ?></td>
                                                <td class="text-right"><strong>Rs. <?php echo number_format($line_total, 2); ?></strong></td>
                                                <td class="text-center">
                                                    <?php if ($status == 'pending'): ?>
                                                        <form action="_order_status.php" method="POST" style="display: inline;">
                                                            <button type="submit" name="approve" class="btn btn-success btn-sm mb-1" title="Approve" onclick="return confirm('Approve this order?')">
                                                                <i class="fa fa-check"></i>
                                                            </button>
                                                            <button type="submit" name="reject" class="btn btn-danger btn-sm mb-1" title="Reject" onclick="return confirm('Reject this order?')">
                                                                <i class="fa fa-times"></i>
                                                            </button>
                                                            <input type="hidden" name="status" value="<?php echo $status; ?>">
                                                            <input type="hidden" name="sp_id" value="<?php echo $sp_id; ?>">
                                                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                                                            <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
                                                        </form>
                                                    <?php elseif ($status == 'inprogress'): ?>
                                                        <form action="_order_status.php" method="POST" style="display: inline;">
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown">
                                                                    <i class="fa fa-cog"></i> Action
                                                                </button>
                                                                <div class="dropdown-menu">
                                                                    <button type="submit" name="completed" class="dropdown-item" onclick="return confirm('Mark as completed? This action cannot be undone.')">
                                                                        <i class="fa fa-check text-success"></i> Mark Completed
                                                                    </button>
                                                                    <button type="submit" name="uncompleted" class="dropdown-item" onclick="return confirm('Mark as uncompleted?')">
                                                                        <i class="fa fa-times text-danger"></i> Mark Uncompleted
                                                                    </button>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="status" value="<?php echo $status; ?>">
                                                            <input type="hidden" name="sp_id" value="<?php echo $sp_id; ?>">
                                                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                                                            <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
                                                        </form>
                                                    <?php elseif ($status == 'completed'): ?>
                                                        <!-- REMOVED: No action buttons for completed orders -->
                                                        <span class="badge badge-success">
                                                            <i class="fa fa-check-circle"></i> Finalized
                                                        </span>
                                                    <?php elseif ($status == 'uncompleted'): ?>
                                                        <form action="_order_status.php" method="POST" style="display: inline;">
                                                            <button type="submit" name="completed" class="btn btn-success btn-sm" title="Mark as Completed" onclick="return confirm('Mark as completed? This action cannot be undone.')">
                                                                <i class="fa fa-check"></i> Complete
                                                            </button>
                                                            <input type="hidden" name="status" value="<?php echo $status; ?>">
                                                            <input type="hidden" name="sp_id" value="<?php echo $sp_id; ?>">
                                                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                                                            <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
                                                        </form>
                                                    <?php else: ?>
                                                        <span class="text-muted"><i class="fa fa-ban"></i></span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="7" class="text-center text-muted">No order items found</td></tr>';
                                    }
                                    ?>
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="5" class="text-right"><strong>Grand Total:</strong></td>
                                        <td class="text-right"><h5 class="mb-0 text-success"><strong>Rs. <?php echo number_format($total, 2); ?></strong></h5></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="mt-3">
                            <a href="order_view.php" class="btn btn-secondary">
                                <i class="fa fa-arrow-left"></i> Back to Orders
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php
    } else {
        echo '<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> Invalid order details. Please go back and try again.</div>';
        echo '<a href="order_view.php" class="btn btn-primary">Back to Orders</a>';
    }
    ?>

</div>

<?php
include 'assets/include/sp_footer.php';
?>