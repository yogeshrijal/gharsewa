<?php
define('MYSITE', true);
include '../db/dbconnect.php';
$title = 'Service Provider';
include 'assets/include/sp_header.php';

// Check if sp_id is set in session
if (!isset($_SESSION['sp_id'])) {
    header("Location: login.php");
    exit();
}

$sp_id = mysqli_real_escape_string($conn, $_SESSION['sp_id']);

// Fetch service provider details for profile modal
$sp_query = "SELECT * FROM sp WHERE sp_id = ?";
$stmt_profile = mysqli_prepare($conn, $sp_query);
mysqli_stmt_bind_param($stmt_profile, "i", $sp_id);
mysqli_stmt_execute($stmt_profile);
$sp_result = mysqli_stmt_get_result($stmt_profile);
$sp_data = mysqli_fetch_assoc($sp_result);

// Display success message if set
if (isset($_SESSION['success_message'])) {
    echo '<script>
        document.addEventListener("DOMContentLoaded", function() {
            var successDiv = document.createElement("div");
            successDiv.className = "alert alert-success alert-dismissible fade show";
            successDiv.style.position = "fixed";
            successDiv.style.top = "20px";
            successDiv.style.right = "20px";
            successDiv.style.zIndex = "9999";
            successDiv.innerHTML = "<strong>Success!</strong> ' . htmlspecialchars($_SESSION['success_message']) . ' <button type=\"button\" class=\"close\" data-dismiss=\"alert\">&times;</button>";
            document.body.appendChild(successDiv);
            setTimeout(function() { successDiv.remove(); }, 5000);
        });
    </script>';
    unset($_SESSION['success_message']);
}
?>

<!--Content right-->
<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <h5 class="mb-3"><strong>Dashboard</strong></h5>

    <!--Dashboard widget-->
    <div class="mt-1 mb-3 button-container">

        <div class="col-lg-12 col-md-4 col-sm-6 col-12 mb-3 pl-0">
            <div class="bg-theme border shadow">
                <a href="#" data-toggle="modal" data-target="#profileModal" style="cursor: pointer;">
                    <div class="media p-4">
                        <div class="align-self-center mr-3 rounded-circle notify-icon bg-white">
                            <i class="fa fa-male text-theme"></i>
                        </div>
                        <div class="media-body pl-2">
                            <h3 class="mt-0 mb-0 text-white"><strong>Welcome, <?php echo htmlspecialchars($_SESSION['sp_username']); ?></strong></h3>
                            <p><small class="text-white bc-description">Service Provider - Click to view profile</small></p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row pl-0">

            <!-- Pending Orders - CLICKABLE -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="pending_orders.php" style="text-decoration: none; color: inherit;">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-user"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $pendingorder = "SELECT COUNT(`status`) AS num_status FROM user_order WHERE `status` = 'pending' AND sp_id = ?";
                                $stmt = mysqli_prepare($conn, $pendingorder);
                                mysqli_stmt_bind_param($stmt, "i", $sp_id);
                                mysqli_stmt_execute($stmt);
                                $pendingresult = mysqli_stmt_get_result($stmt);
                                
                                $num_status = 0;
                                if ($pendingresult && mysqli_num_rows($pendingresult) > 0) {
                                    $row = mysqli_fetch_assoc($pendingresult);
                                    $num_status = $row['num_status'];
                                }
                                ?>
                                <h3 class="mt-0 mb-0"><strong><?php echo $num_status; ?></strong></h3>
                                <p><small class="text-muted bc-description">Pending Order</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Rejected Orders - CLICKABLE -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="rejected_orders.php" style="text-decoration: none; color: inherit;">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fas fa-times text-white"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $rejectedorder = "SELECT COUNT(`status`) AS num_rejected FROM user_order WHERE `status` = 'rejected' AND sp_id = ?";
                                $stmt = mysqli_prepare($conn, $rejectedorder);
                                mysqli_stmt_bind_param($stmt, "i", $sp_id);
                                mysqli_stmt_execute($stmt);
                                $rejectedresult = mysqli_stmt_get_result($stmt);
                                
                                $num_rejected = 0;
                                if ($rejectedresult && mysqli_num_rows($rejectedresult) > 0) {
                                    $row2 = mysqli_fetch_assoc($rejectedresult);
                                    $num_rejected = $row2['num_rejected'];
                                }
                                ?>
                                <h3 class="mt-0 mb-0"><strong><?php echo $num_rejected; ?></strong></h3>
                                <p><small class="text-muted bc-description">Rejected Order</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Complete Orders - CLICKABLE -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="completed_orders.php" style="text-decoration: none; color: inherit;">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-check-circle"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $completeorder = "SELECT COUNT(`status`) AS num_status FROM user_order WHERE `status` = 'completed' AND sp_id = ?";
                                $stmt = mysqli_prepare($conn, $completeorder);
                                mysqli_stmt_bind_param($stmt, "i", $sp_id);
                                mysqli_stmt_execute($stmt);
                                $completeresult = mysqli_stmt_get_result($stmt);
                                
                                $num_completed = 0;
                                if ($completeresult && mysqli_num_rows($completeresult) > 0) {
                                    $row = mysqli_fetch_assoc($completeresult);
                                    $num_completed = $row['num_status'];
                                }
                                ?>
                                <h3 class="mt-0 mb-0"><strong><?php echo $num_completed; ?></strong></h3>
                                <p><small class="text-muted bc-description">Complete Order</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Total Service GIG - CLICKABLE -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="my_services.php" style="text-decoration: none; color: inherit;">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-cogs"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $servicegig = "SELECT COUNT(service_title) AS servicegig FROM sp_service WHERE sp_id = ?";
                                $stmt = mysqli_prepare($conn, $servicegig);
                                mysqli_stmt_bind_param($stmt, "i", $sp_id);
                                mysqli_stmt_execute($stmt);
                                $servicegigresult = mysqli_stmt_get_result($stmt);
                                
                                $service_gig = 0;
                                if ($servicegigresult && mysqli_num_rows($servicegigresult) > 0) {
                                    $servicegigrow = mysqli_fetch_assoc($servicegigresult);
                                    $service_gig = $servicegigrow['servicegig'];
                                }
                                ?>
                                <h3 class="mt-0 mb-0"><strong><?php echo $service_gig; ?></strong></h3>
                                <p><small class="bc-description text-muted">Total Service GIG</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Total Income in Nepali Rupees - CLICKABLE (ONLY COMPLETED ORDERS) -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-theme border shadow">
                    <a href="income_report.php" style="text-decoration: none; color: inherit;">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-white">
                                <i class="fa fa-tags text-theme"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                // FIXED: Only count income from COMPLETED orders
                                $total = "SELECT SUM(price * 0.80) AS total_revenue FROM user_order WHERE sp_id = ? AND status = 'completed'";
                                $stmt = mysqli_prepare($conn, $total);
                                mysqli_stmt_bind_param($stmt, "i", $sp_id);
                                mysqli_stmt_execute($stmt);
                                $totalresult = mysqli_stmt_get_result($stmt);
                                
                                $total_income = 0;
                                if ($totalresult && mysqli_num_rows($totalresult) > 0) {
                                    $row4 = mysqli_fetch_assoc($totalresult);
                                    $total_income = $row4['total_revenue'] ?: 0;
                                }
                                ?>
                                <h3 class="mt-0 mb-0 text-white"><strong>Rs <?php echo number_format($total_income, 2); ?></strong></h3>
                                <p><small class="bc-description text-white">Total Income (Completed)</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Service-wise Orders -->
            <div class="col-lg-4 col-md-4 col-sm-4 card-pro mb-3">
                <div class="card shadow">
                    <div class="card-body">
                        <strong><span class="text-theme">Service</span></strong>
                        <strong><span class="text-theme pull-right">Order</span></strong>

                        <?php
                        $serviceOrder = "SELECT service_id, COUNT(service_id) AS num_order_services 
                                        FROM user_order 
                                        WHERE sp_id = ? 
                                        GROUP BY service_id";
                        $stmt = mysqli_prepare($conn, $serviceOrder);
                        mysqli_stmt_bind_param($stmt, "i", $sp_id);
                        mysqli_stmt_execute($stmt);
                        $serviceOrdeRresult = mysqli_stmt_get_result($stmt);
                        
                        if (mysqli_num_rows($serviceOrdeRresult) == 0) {
                            echo '<div class="media border-top border-bottom pt-1">
                                    <div class="media-body">
                                        <p class="bc-description mt-2 text-muted">No orders found</p>
                                    </div>
                                  </div>';
                        } else {
                            while ($countrow = mysqli_fetch_assoc($serviceOrdeRresult)) {
                                $countservice = $countrow['num_order_services'];
                                $service_id = $countrow['service_id'];

                                $namefetch = "SELECT service_name FROM service WHERE service_id = ?";
                                $stmt2 = mysqli_prepare($conn, $namefetch);
                                mysqli_stmt_bind_param($stmt2, "i", $service_id);
                                mysqli_stmt_execute($stmt2);
                                $nameresult = mysqli_stmt_get_result($stmt2);
                                
                                if ($nameresult && mysqli_num_rows($nameresult) > 0) {
                                    $namerow = mysqli_fetch_assoc($nameresult);
                                    $service_name = $namerow['service_name'];
                        ?>
                                    <div class="media border-top border-bottom pt-1">
                                        <div class="media-body">
                                            <p class="bc-description mt-2"><?php echo htmlspecialchars($service_name); ?>
                                                <span class="pull-right"><?php echo $countservice; ?></span>
                                            </p>
                                            <div class="clearfix"></div>
                                        </div>
                                    </div>
                        <?php
                                }
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            <!--/Service-wise Orders-->

        </div>
    </div>
    <!--/Dashboard widget-->

    <div class="row pl-0 mt-3">
        <!-- Additional content can go here -->
    </div>

</div>

<!-- Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" role="dialog" aria-labelledby="profileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-theme">
                <h5 class="modal-title text-white" id="profileModalLabel">
                    <i class="fa fa-user-circle"></i> My Profile
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="profile-image-container">
                            <div class="rounded-circle bg-theme d-inline-flex align-items-center justify-content-center" 
                                 style="width: 150px; height: 150px;">
                                <i class="fa fa-user fa-5x text-white"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 class="mb-3 text-theme"><strong><?php echo htmlspecialchars($sp_data['sp_name']); ?></strong></h4>
                        
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <td><strong><i class="fa fa-envelope"></i> Email:</strong></td>
                                    <td><?php echo htmlspecialchars($sp_data['email'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fa fa-phone"></i> Phone:</strong></td>
                                    <td><?php echo htmlspecialchars($sp_data['phone'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fa fa-map-marker"></i> Pincode:</strong></td>
                                    <td><?php echo htmlspecialchars($sp_data['pincode'] ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fa fa-star"></i> Average Rating:</strong></td>
                                    <td><?php echo htmlspecialchars($sp_data['average_rating'] ?? '0.00'); ?> / 5.0</td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fa fa-star-o"></i> Total Ratings:</strong></td>
                                    <td><?php echo htmlspecialchars($sp_data['total_ratings'] ?? '0'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong><i class="fa fa-info-circle"></i> Status:</strong></td>
                                    <td>
                                        <?php 
                                        $status = $sp_data['status'] ?? 'active';
                                        $badge_class = $status == 'active' ? 'badge-success' : 'badge-secondary';
                                        echo '<span class="badge ' . $badge_class . '">' . htmlspecialchars(ucfirst($status)) . '</span>';
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Close
                </button>
                <a href="sp_edit_profile.php" class="btn btn-theme">
                    <i class="fa fa-edit"></i> Edit Profile
                </a>
            </div>
        </div>
    </div>
</div>

<?php
include 'assets/include/sp_footer.php';
?>