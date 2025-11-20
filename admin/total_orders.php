<?php
include '../db/dbconnect.php';
include 'assets/include/admin_header.php';

// Helper function to get status badge class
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

// Fetch order statistics by status
$stats_query = "SELECT 
    COUNT(*) AS total_orders,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_count,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
    SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) AS processing_count,
    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_count,
    SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_count
    FROM user_order";

$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$total_orders = $stats['total_orders'] ?? 0;
$completed_count = $stats['completed_count'] ?? 0;
$pending_count = $stats['pending_count'] ?? 0;
$processing_count = $stats['processing_count'] ?? 0;
$rejected_count = $stats['rejected_count'] ?? 0;
$cancelled_count = $stats['cancelled_count'] ?? 0;
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    
    <h5 class="mb-0"><strong>Orders</strong></h5>
    <span class="text-muted">Dashboard > View All Orders</span>

    <!-- Order Status Summary Cards -->
    <div class="row mt-4">
        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fa fa-list"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $total_orders ?></h3>
                    <p>Total Orders</p>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fa fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $completed_count ?></h3>
                    <p>Completed</p>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fa fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $pending_count ?></h3>
                    <p>Pending</p>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fa fa-spinner"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $processing_count ?></h3>
                    <p>Processing</p>
                </div>
            </div>
        </div>

        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-danger">
                    <i class="fa fa-times-circle"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $rejected_count ?></h3>
                    <p>Rejected</p>
                </div>
            </div>
        </div>

        <?php if ($cancelled_count > 0): ?>
        <div class="col-lg-2 col-md-4 col-sm-6 col-6 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-secondary">
                    <i class="fa fa-ban"></i>
                </div>
                <div class="stat-content">
                    <h3><?php echo $cancelled_count ?></h3>
                    <p>Cancelled</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Orders Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card-table">
                <div class="table-responsive">
                    <table id="ordersTable" class="table">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Order ID</th>
                                <th>Service Provider</th>
                                <th>Service</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetch all orders
                            $sql = "SELECT uo.order_id, uo.service_title, uo.price, uo.qty, uo.status,
                                    sp.sp_name
                                    FROM user_order uo
                                    INNER JOIN sp ON uo.sp_id = sp.sp_id
                                    ORDER BY uo.order_id DESC";
                            
                            $result = mysqli_query($conn, $sql);
                            
                            if ($result && mysqli_num_rows($result) > 0) {
                                $sno = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $order_id = (int)$row['order_id'];
                                    $sp_name = htmlspecialchars($row['sp_name']);
                                    $service_title = htmlspecialchars($row['service_title']);
                                    $qty = (int)$row['qty'];
                                    $price = (float)$row['price'];
                                    $status = $row['status'];
                                    
                                    $status_class = getStatusBadge($status);
                            ?>
                                    <tr>
                                        <td><?php echo $sno++; ?></td>
                                        <td><strong>#<?php echo $order_id ?></strong></td>
                                        <td><?php echo $sp_name ?></td>
                                        <td><?php echo $service_title ?></td>
                                        <td><?php echo $qty ?></td>
                                        <td><strong>Rs <?php echo number_format($price, 2) ?></strong></td>
                                        <td>
                                            <span class="badge <?php echo $status_class ?>">
                                                <?php echo strtoupper($status) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="order_details.php?order_id=<?php echo $order_id ?>" 
                                               class="btn btn-sm btn-primary" 
                                               title="View Details">
                                                <i class="fa fa-eye"></i> View
                                            </a>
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
<!--Datatable-->
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>

<!--Custom Js Script-->
<script src="assets/js/custom.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        $('#ordersTable').DataTable({
            "order": [[ 1, "desc" ]], // Sort by Order ID descending
            "pageLength": 10,
            "language": {
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "No entries available",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "paginate": {
                    "previous": "Previous",
                    "next": "Next"
                }
            },
            "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
        });
    });
</script>

<style>
    /* Clean modern design matching the customer page */
    
    /* Statistics Cards */
    .stat-card {
        background: white;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 15px;
        height: 100%;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }
    
    .stat-content {
        flex: 1;
    }
    
    .stat-content h3 {
        margin: 0;
        font-size: 1.8rem;
        font-weight: 600;
        color: #333;
    }
    
    .stat-content p {
        margin: 0;
        font-size: 0.9rem;
        color: #666;
    }
    
    /* Table Card */
    .card-table {
        background: white;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    /* Table Styling */
    .table {
        margin-bottom: 0;
        background: white;
    }
    
    .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
        padding: 15px 12px;
        border-top: none;
        white-space: nowrap;
    }
    
    .table tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        color: #495057;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    /* DataTable custom styling */
    .dataTables_wrapper {
        padding: 20px;
    }
    
    .dataTables_length,
    .dataTables_filter {
        padding: 0 0 15px 0;
    }
    
    .dataTables_length label,
    .dataTables_filter label {
        font-size: 0.9rem;
        font-weight: 400;
        color: #666;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }
    
    .dataTables_length select,
    .dataTables_filter input {
        border: 1px solid #ddd;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 0.9rem;
        margin: 0 5px;
    }
    
    .dataTables_filter input {
        width: 200px;
    }
    
    .dataTables_info {
        font-size: 0.9rem;
        color: #666;
        padding-top: 15px;
    }
    
    .dataTables_paginate {
        padding-top: 15px;
    }
    
    .dataTables_paginate .pagination {
        margin: 0;
        justify-content: flex-end;
    }
    
    .dataTables_paginate .page-link {
        color: #495057;
        border: 1px solid #dee2e6;
        padding: 6px 12px;
        font-size: 0.9rem;
    }
    
    .dataTables_paginate .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: white;
    }
    
    .dataTables_paginate .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
    }
    
    /* Badge Styling */
    .badge {
        padding: 6px 12px;
        font-size: 0.8rem;
        font-weight: 500;
        border-radius: 4px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    /* Button Styling */
    .btn-sm {
        padding: 6px 16px;
        font-size: 0.85rem;
        border-radius: 4px;
        font-weight: 500;
    }
    
    .btn-primary {
        background-color: #007bff;
        border-color: #007bff;
    }
    
    .btn-primary:hover {
        background-color: #0056b3;
        border-color: #0056b3;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .stat-card {
            padding: 15px;
        }
        
        .stat-icon {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }
        
        .stat-content h3 {
            font-size: 1.5rem;
        }
        
        .stat-content p {
            font-size: 0.8rem;
        }
        
        .dataTables_wrapper {
            padding: 15px;
        }
        
        .dataTables_filter input {
            width: 150px;
        }
    }
    
    /* Remove default DataTables borders */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        border: none;
    }
</style>

<?php
include 'assets/include/admin_footer.php';
?>