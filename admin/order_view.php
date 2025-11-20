<?php
include '../db/dbconnect.php';
include 'assets/include/admin_header.php';

// Helper function to safely format currency
function formatCurrency($amount) {
    return 'Rs ' . number_format((float)$amount, 2);
}

// Helper function to get status badge class
function getStatusBadge($status) {
    $badges = [
        'completed' => 'badge-success',
        'pending' => 'badge-warning',
        'processing' => 'badge-info',
        'rejected' => 'badge-danger'
    ];
    return $badges[$status] ?? 'badge-secondary';
}

// Fetch summary statistics using a single optimized query
$summary_query = "SELECT 
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
    SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) AS processing_count,
    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_count,
    SUM(CASE WHEN status = 'completed' THEN price ELSE 0 END) AS completed_revenue,
    SUM(CASE WHEN status = 'pending' THEN price ELSE 0 END) AS pending_revenue,
    SUM(CASE WHEN status = 'processing' THEN price ELSE 0 END) AS processing_revenue,
    SUM(CASE WHEN status = 'completed' THEN price * 0.20 ELSE 0 END) AS total_admin_revenue,
    SUM(CASE WHEN status = 'completed' THEN price * 0.80 ELSE 0 END) AS total_sp_revenue
    FROM user_order";

$summary_result = mysqli_query($conn, $summary_query);
$summary = mysqli_fetch_assoc($summary_result);

// Set defaults if no data
$stats = [
    'completed_count' => $summary['completed_count'] ?? 0,
    'pending_count' => $summary['pending_count'] ?? 0,
    'processing_count' => $summary['processing_count'] ?? 0,
    'rejected_count' => $summary['rejected_count'] ?? 0,
    'completed_revenue' => $summary['completed_revenue'] ?? 0,
    'pending_revenue' => $summary['pending_revenue'] ?? 0,
    'processing_revenue' => $summary['processing_revenue'] ?? 0,
    'total_admin_revenue' => $summary['total_admin_revenue'] ?? 0,
    'total_sp_revenue' => $summary['total_sp_revenue'] ?? 0
];
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">

    <div class="row">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>Orders</strong></h5>
            <span class="text-secondary">Dashboard <i class="fa fa-angle-right"></i> View Order Details & Revenue</span>
        </div>
        <div class="col-md-auto col-lg-7">  
            <?php
            if (isset($_SESSION['status'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success! </strong> ' . htmlspecialchars($_SESSION['status']) . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                unset($_SESSION['status']);
            } elseif (isset($_SESSION['statusfail'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error! </strong> ' . htmlspecialchars($_SESSION['statusfail']) . '
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                        </button>
                        </div>';
                unset($_SESSION['statusfail']);
            }
            ?>
        </div>
    </div>

    <!-- Total Revenue Summary -->
    <div class="row mt-3">
        <div class="col-12">
            <div class="bg-gradient-primary text-white border shadow p-4">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <h3 class="mb-0"><strong><?php echo formatCurrency($stats['total_admin_revenue']) ?></strong></h3>
                        <p class="mb-0">Total Admin Revenue (20%)</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <h3 class="mb-0"><strong><?php echo formatCurrency($stats['total_sp_revenue']) ?></strong></h3>
                        <p class="mb-0">Total SP Revenue (80%)</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <h3 class="mb-0"><strong><?php echo formatCurrency($stats['completed_revenue']) ?></strong></h3>
                        <p class="mb-0">Total Completed Orders Value</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Summary Cards -->
    <div class="row mt-3">
        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="bg-white border shadow">
                <div class="media p-4">
                    <div class="align-self-center mr-3 rounded-circle notify-icon bg-success">
                        <i class="fa fa-check-circle text-white"></i>
                    </div>
                    <div class="media-body pl-2">
                        <h5 class="mt-0 mb-0 text-success"><strong><?php echo $stats['completed_count'] ?></strong></h5>
                        <p class="mb-0"><small class="text-muted">Completed Orders</small></p>
                        <p class="mb-0"><small class="text-success"><strong><?php echo formatCurrency($stats['total_admin_revenue']) ?></strong></small></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="bg-white border shadow">
                <div class="media p-4">
                    <div class="align-self-center mr-3 rounded-circle notify-icon bg-warning">
                        <i class="fa fa-clock text-white"></i>
                    </div>
                    <div class="media-body pl-2">
                        <h5 class="mt-0 mb-0 text-warning"><strong><?php echo $stats['pending_count'] ?></strong></h5>
                        <p class="mb-0"><small class="text-muted">Pending Orders</small></p>
                        <p class="mb-0"><small class="text-muted"><?php echo formatCurrency($stats['pending_revenue']) ?></small></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="bg-white border shadow">
                <div class="media p-4">
                    <div class="align-self-center mr-3 rounded-circle notify-icon bg-info">
                        <i class="fa fa-spinner text-white"></i>
                    </div>
                    <div class="media-body pl-2">
                        <h5 class="mt-0 mb-0 text-info"><strong><?php echo $stats['processing_count'] ?></strong></h5>
                        <p class="mb-0"><small class="text-muted">Processing Orders</small></p>
                        <p class="mb-0"><small class="text-muted"><?php echo formatCurrency($stats['processing_revenue']) ?></small></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-6 col-12 mb-3">
            <div class="bg-white border shadow">
                <div class="media p-4">
                    <div class="align-self-center mr-3 rounded-circle notify-icon bg-danger">
                        <i class="fa fa-times-circle text-white"></i>
                    </div>
                    <div class="media-body pl-2">
                        <h5 class="mt-0 mb-0 text-danger"><strong><?php echo $stats['rejected_count'] ?></strong></h5>
                        <p class="mb-0"><small class="text-muted">Rejected Orders</small></p>
                        <p class="mb-0"><small class="text-danger">No Revenue</small></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="row mt-3">
        <div class="col-sm-12">
            <div class="mt-1 mb-3 p-3 button-container bg-white border shadow-sm">
                <h6 class="mb-3"><strong>All Orders with Revenue Details</strong></h6>

                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Service Provider</th>
                                <th>Service</th>
                                <th>Quantity</th>
                                <th>Order Price</th>
                                <th>Admin Revenue (20%)</th>
                                <th>SP Revenue (80%)</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Query based on actual table structure
                            $sql = "SELECT uo.order_id, uo.service_title, uo.price, uo.qty, uo.status,
                                    sp.sp_name
                                    FROM user_order uo
                                    INNER JOIN sp ON uo.sp_id = sp.sp_id
                                    ORDER BY uo.order_id DESC";
                            
                            $result = mysqli_query($conn, $sql);
                            
                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $order_id = (int)$row['order_id'];
                                    $sp_name = htmlspecialchars($row['sp_name']);
                                    $service_title = htmlspecialchars($row['service_title']);
                                    $qty = (int)$row['qty'];
                                    $price = (float)$row['price'];
                                    $status = $row['status'];
                                    
                                    // Calculate revenues
                                    $admin_revenue = $price * 0.20;
                                    $sp_revenue = $price * 0.80;
                                    
                                    // Get status badge class
                                    $status_class = getStatusBadge($status);
                                    
                                    // Determine if revenue is earned (only for completed orders)
                                    $is_completed = ($status === 'completed');
                            ?>
                                    <tr>
                                        <td><strong>#<?php echo $order_id ?></strong></td>
                                        <td><?php echo $sp_name ?></td>
                                        <td><?php echo $service_title ?></td>
                                        <td><?php echo $qty ?></td>
                                        <td><strong><?php echo formatCurrency($price) ?></strong></td>
                                        <td>
                                            <?php if ($is_completed): ?>
                                                <span class="text-success"><strong><?php echo formatCurrency($admin_revenue) ?></strong></span>
                                            <?php else: ?>
                                                <span class="text-muted"><?php echo formatCurrency($admin_revenue) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($is_completed): ?>
                                                <span class="text-primary"><strong><?php echo formatCurrency($sp_revenue) ?></strong></span>
                                            <?php else: ?>
                                                <span class="text-muted"><?php echo formatCurrency($sp_revenue) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo $status_class ?>"><?php echo strtoupper($status) ?></span>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo '<tr><td colspan="8" class="text-center">No orders found</td></tr>';
                            }
                            
                            // Free result set
                            if ($result) {
                                mysqli_free_result($result);
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>Order ID</th>
                                <th>Service Provider</th>
                                <th>Service</th>
                                <th>Quantity</th>
                                <th>Order Price</th>
                                <th>Admin Revenue (20%)</th>
                                <th>SP Revenue (80%)</th>
                                <th>Status</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Page JavaScript Files-->
<script src="assets/js/jquery.min.js"></script>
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
<!--Datatable-->
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>

<!--Custom Js Script-->
<script src="assets/js/custom.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable with custom settings
        $('#example').DataTable({
            "order": [[ 0, "desc" ]], // Sort by Order ID descending
            "pageLength": 25,
            "language": {
                "search": "Search Orders:",
                "lengthMenu": "Show _MENU_ orders per page",
                "info": "Showing _START_ to _END_ of _TOTAL_ orders",
                "infoEmpty": "No orders available",
                "infoFiltered": "(filtered from _MAX_ total orders)"
            }
        });
    });
</script>

<style>
    .notify-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .notify-icon i {
        font-size: 1.5rem;
    }
    
    .table td, .table th {
        vertical-align: middle;
    }
    
    .badge {
        padding: 0.5em 0.75em;
        font-size: 0.875rem;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    @media print {
        .no-print {
            display: none;
        }
    }
</style>

<?php
include 'assets/include/admin_footer.php';