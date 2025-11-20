<?php
include '../db/dbconnect.php';
include 'assets/include/admin_header.php';

// Check if order_id is provided
if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    $_SESSION['statusfail'] = "Invalid order ID";
    header("Location: total_orders.php");
    exit();
}

$order_id = (int)$_GET['order_id'];

// Fetch order details
$order_query = "SELECT uo.order_id, uo.service_title, uo.price, uo.qty, uo.status,
                sp.sp_name
                FROM user_order uo
                INNER JOIN sp ON uo.sp_id = sp.sp_id
                WHERE uo.order_id = ?";

$stmt = mysqli_prepare($conn, $order_query);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check if order exists
if (mysqli_num_rows($result) == 0) {
    $_SESSION['statusfail'] = "Order not found";
    header("Location: total_orders.php");
    exit();
}

$order = mysqli_fetch_assoc($result);

// Get status badge
function getStatusBadge($status) {
    $badges = [
        'completed' => 'badge-success',
        'pending' => 'badge-warning',
        'processing' => 'badge-info',
        'rejected' => 'badge-danger',
        'cancelled' => 'badge-secondary'
    ];
    return $badges[strtolower($status)] ?? 'badge-secondary';
}

$status_class = getStatusBadge($order['status']);
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    
    <h5 class="mb-0"><strong>Order Details</strong></h5>
    <span class="text-muted">Dashboard > Orders > Order #<?php echo $order_id ?></span>

    <!-- Success/Error Messages -->
    <?php if (isset($_SESSION['status'])): ?>
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <strong>Success!</strong> <?php echo htmlspecialchars($_SESSION['status']); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['status']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['statusfail'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        <strong>Error!</strong> <?php echo htmlspecialchars($_SESSION['statusfail']); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php unset($_SESSION['statusfail']); ?>
    <?php endif; ?>

    <!-- Order Details Card -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card-detail">
                <div class="card-body-custom">
                    <table class="table table-borderless">
                        <tr>
                            <th width="200">Order ID:</th>
                            <td><strong>#<?php echo $order_id ?></strong></td>
                        </tr>
                        <tr>
                            <th>Service Provider:</th>
                            <td><?php echo htmlspecialchars($order['sp_name']) ?></td>
                        </tr>
                        <tr>
                            <th>Service:</th>
                            <td><?php echo htmlspecialchars($order['service_title']) ?></td>
                        </tr>
                        <tr>
                            <th>Quantity:</th>
                            <td><?php echo $order['qty'] ?></td>
                        </tr>
                        <tr>
                            <th>Price:</th>
                            <td><strong>Rs <?php echo number_format($order['price'], 2) ?></strong></td>
                        </tr>
                        <tr>
                            <th>Current Status:</th>
                            <td>
                                <span class="badge <?php echo $status_class ?>">
                                    <?php echo strtoupper($order['status']) ?>
                                </span>
                            </td>
                        </tr>
                    </table>

                    <hr>

                    <!-- Update Status Form -->
                    <h6 class="mb-3"><strong>Update Order Status</strong></h6>
                    <form method="POST" action="update_order_status.php" class="form-inline">
                        <input type="hidden" name="order_id" value="<?php echo $order_id ?>">
                        
                        <label class="mr-2">Change Status:</label>
                        <select name="status" class="form-control mr-2" required>
                            <option value="pending" <?php echo ($order['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                            <option value="processing" <?php echo ($order['status'] == 'processing') ? 'selected' : '' ?>>Processing</option>
                            <option value="completed" <?php echo ($order['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                            <option value="rejected" <?php echo ($order['status'] == 'rejected') ? 'selected' : '' ?>>Rejected</option>
                            <option value="cancelled" <?php echo ($order['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                        
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fa fa-save"></i> Update
                        </button>

                        <a href="total_orders.php" class="btn btn-secondary">
                            <i class="fa fa-arrow-left"></i> Back
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Page JavaScript Files-->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/custom.js"></script>

<style>
    .card-detail {
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .card-body-custom {
        padding: 30px;
    }
    
    .table th {
        color: #666;
        font-weight: 500;
    }
    
    .table td {
        color: #333;
    }
    
    .badge {
        padding: 8px 16px;
        font-size: 0.85rem;
        font-weight: 500;
        border-radius: 4px;
        text-transform: uppercase;
    }
    
    .form-control {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 8px 12px;
    }
    
    .btn {
        border-radius: 4px;
        font-weight: 500;
        padding: 8px 16px;
    }
    
    @media (max-width: 768px) {
        .form-inline {
            flex-direction: column;
            align-items: stretch !important;
            gap: 10px;
        }
        
        .form-inline label,
        .form-inline .form-control,
        .form-inline .btn {
            margin: 0 !important;
            width: 100%;
        }
    }
</style>

<?php
include 'assets/include/admin_footer.php';
?>