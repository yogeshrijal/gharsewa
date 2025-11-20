<?php
// define('MYSITE', true);
include '../db/dbconnect.php';
include 'assets/include/admin_header.php';
?>


<!--Content right-->
<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <h5 class="mb-3"><strong>Dashboard</strong></h5>

    <!--Dashboard widget-->
    <div class="mt-1 mb-3 button-container">

        <div class="col-lg-12 col-md-4 col-sm-6 col-12 mb-3 pl-0">
            <div class="bg-theme border shadow">
                <a href="sp_view.php">
                    <div class="media p-4">
                        <div class="align-self-center mr-3 rounded-circle notify-icon bg-white">
                            <i class="fa fa-male text-theme"></i>
                        </div>
                        <div class="media-body pl-2">
                            <h3 class="mt-0 mb-0 text-white"><strong>Welcome, <?php echo $_SESSION['admin_username'] ?></strong></h3>
                            <p><small class="text-white bc-description">Admin</small></p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="row pl-0">

            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="sp_view.php">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-male text-white"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $spquery = "SELECT COUNT(sp_id) AS num_sp FROM sp";
                                $spqueryresult = mysqli_query($conn, $spquery);
                                if ($spqueryresult) {
                                    while ($row = mysqli_fetch_assoc($spqueryresult)) {
                                        $num_sp = $row['num_sp'];
                                    }
                                ?>
                                    <h3 class="mt-0 mb-0 text-dark"><strong><?php echo $num_sp ?></strong></h3>
                                <?php
                                }
                                ?>
                                <p><small class="text-muted bc-description">Total Service provider</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="customer_view.php">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-user text-white"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $customerquery = "SELECT COUNT(customer_id) AS num_customer FROM customer";
                                $customerqueryresult = mysqli_query($conn, $customerquery);
                                if ($customerqueryresult) {
                                    while ($row = mysqli_fetch_assoc($customerqueryresult)) {
                                        $num_customer = $row['num_customer'];
                                    }
                                ?>
                                    <h3 class="mt-0 mb-0 text-dark"><strong><?php echo $num_customer ?></strong></h3>
                                <?php
                                }
                                ?>
                                <p><small class="text-muted bc-description">Total Customer</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="total_orders.php">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fas fa-check-circle text-white"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $orderquery = "SELECT COUNT(order_id) AS num_orders FROM user_order";
                                $orderqueryresult = mysqli_query($conn, $orderquery);
                                if ($orderqueryresult) {
                                    while ($row2 = mysqli_fetch_assoc($orderqueryresult)) {
                                        $num_orders = $row2['num_orders'];
                                    }
                                }
                                ?>
                                <h3 class="mt-0 mb-0 text-dark"><strong><?php echo $num_orders ?></strong></h3>
                                <p><small class="text-muted bc-description">Total Orders</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="service_view.php">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-cogs text-white"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $servicegig = "SELECT COUNT(service_title) AS servicegig FROM sp_service";
                                $servicegigresult = mysqli_query($conn, $servicegig);
                                if ($servicegigresult) {
                                    while ($servicegigrow = mysqli_fetch_assoc($servicegigresult)) {
                                        $service_gig = $servicegigrow['servicegig'];
                                    }
                                }
                                ?>
                                <h3 class="mt-0 mb-0 text-dark"><strong><?php echo $service_gig ?></strong></h3>
                                <p><small class="bc-description text-muted">Total Service GIG</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="customer_view.php">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-group text-white"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                $repeatcustomer = "SELECT COUNT(*) AS num_repeat_customers
                                    FROM (
                                      SELECT customer_id
                                      FROM order_master
                                      GROUP BY customer_id
                                      HAVING COUNT(DISTINCT order_date) > 1
                                    ) AS repeat_customers";
                                $repeatcustomerresult = mysqli_query($conn, $repeatcustomer);
                                while ($row3 = mysqli_fetch_assoc($repeatcustomerresult)) {
                                    $repeat_customer = $row3['num_repeat_customers'];
                                }

                                ?>
                                <h3 class="mt-0 mb-0 text-dark"><strong><?php echo $repeat_customer ?></strong></h3>
                                <p><small class="bc-description text-muted">Repeat Customer</small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-6 col-12 mb-3">
                <div class="bg-white border shadow">
                    <a href="order_view.php">
                        <div class="media p-4">
                            <div class="align-self-center mr-3 rounded-circle notify-icon bg-theme">
                                <i class="fa fa-tags text-white"></i>
                            </div>
                            <div class="media-body pl-2">
                                <?php
                                // FIXED: Only calculate revenue from COMPLETED orders
                                $total = "SELECT SUM(uo.price) * 0.20 AS total_revenue 
                                         FROM user_order uo 
                                         WHERE uo.status = 'completed'";
                                $totalresult = mysqli_query($conn, $total);
                                $total_revenue = 0;
                                if ($totalresult) {
                                    while ($row4 = mysqli_fetch_assoc($totalresult)) {
                                        $total_revenue = $row4['total_revenue'] ? $row4['total_revenue'] : 0;
                                    }
                                }
                                ?>
                                <h3 class="mt-0 mb-0 text-dark"><strong>Rs <?php echo number_format($total_revenue, 2) ?>/-</strong></h3>
                                <p><small class="bc-description text-muted">Total Revenue </small></p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--/Dashboard widget-->

</div>

<!--Footer-->
<!-- <div class="row mt-5 mb-4 footer">
    <div class="col-sm-8">
        <span>&copy; All rights reserved 2019 designed by <a class="text-theme" href="#">A-Fusion</a></span>
    </div>
    <div class="col-sm-4 text-right">
        <a href="#" class="ml-2">Contact Us</a>
        <a href="#" class="ml-2">Support</a>
    </div>
</div> -->
<!--Footer-->

<?php
include 'assets/include/admin_footer.php';
?>