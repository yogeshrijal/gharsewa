<?php
include '../db/dbconnect.php';
$title = 'View Gig';
include 'assets/include/sp_header.php';
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="row">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>View service Gig</strong></h5>
            <span class="text-secondary">Workspace<i class="fa fa-angle-right"></i> View service Gig</span>
        </div>
        <div class="col-md-auto col-lg-7">
            <!-- Message section -->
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

    <div class="row mt-3">
        <div class="col-sm-12">
            <!--Datatable-->
            <div class="mt-1 mb-3 p-3 button-container bg-white border shadow-sm">
                <div class="table-responsive">
                    <table id="example" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Sno.</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Service</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Operation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sp_id = $_SESSION['sp_id'];
                            $sql = "SELECT * FROM `sp_service` WHERE sp_id = ?";
                            $stmt = mysqli_prepare($conn, $sql);
                            mysqli_stmt_bind_param($stmt, "i", $sp_id);
                            mysqli_stmt_execute($stmt);
                            $result = mysqli_stmt_get_result($stmt);
                            
                            if ($result && mysqli_num_rows($result) > 0) {
                                $sno = 0;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $sno++;
                                    $service_title = $row['service_title'];
                                    $service_id = $row['service_id'];
                                    $price = $row['price'];
                                    $description = $row['description'];
                                    $availability = (int)$row['availability']; // Convert to integer
                                    
                                    // Status display and toggle button
                                    if ($availability === 1) {
                                        $status_badge = '<span class="badge badge-success">Active</span>';
                                        $toggle_btn = '<a href="gig_toggle.php?service_id=' . $service_id . '" class="btn btn-success btn-sm" title="Click to Deactivate" onclick="return confirm(\'Deactivate this service?\')"><i class="fa fa-toggle-on"></i></a>';
                                    } else {
                                        $status_badge = '<span class="badge badge-danger">Inactive</span>';
                                        $toggle_btn = '<a href="gig_toggle.php?service_id=' . $service_id . '" class="btn btn-danger btn-sm" title="Click to Activate" onclick="return confirm(\'Activate this service?\')"><i class="fa fa-toggle-off"></i></a>';
                                    }

                                    // Fetch service name and category name
                                    $fetchother = "SELECT `service`.service_name, `category`.category_name
                                                   FROM `service` 
                                                   INNER JOIN `category` ON `service`.category_id = `category`.category_id 
                                                   WHERE `service`.service_id = ?";
                                    $stmt2 = mysqli_prepare($conn, $fetchother);
                                    mysqli_stmt_bind_param($stmt2, "i", $service_id);
                                    mysqli_stmt_execute($stmt2);
                                    $resultfetchother = mysqli_stmt_get_result($stmt2);
                                    
                                    if ($resultfetchother && mysqli_num_rows($resultfetchother) > 0) {
                                        $row2 = mysqli_fetch_assoc($resultfetchother);
                                        $service_name = $row2['service_name'];
                                        $category = $row2['category_name'];

                                        // Truncate description
                                        $short_desc = strlen($description) > 50 ? substr($description, 0, 50) . '...' : $description;

                                        echo '<tr>
                                        <td>' . $sno . '</td>
                                        <td>' . htmlspecialchars($service_title) . '</td>
                                        <td>' . htmlspecialchars($category) . '</td>
                                        <td>' . htmlspecialchars($service_name) . '</td>
                                        <td>Rs. ' . number_format($price, 2) . '</td>
                                        <td>' . htmlspecialchars($short_desc) . '</td>
                                        <td class="text-center">' . $status_badge . '</td>
                                        <td class="text-center text-nowrap">
                                            <a href="gig_edit.php?service_id=' . $service_id . '" class="btn btn-primary btn-sm" title="Edit" style="width: 35px;">
                                                <i class="fa fa-pencil-square-o"></i>
                                            </a>
                                            <a href="gig_toggle.php?service_id=' . $service_id . '" class="btn btn-' . ($availability === 1 ? 'success' : 'danger') . ' btn-sm" title="' . ($availability === 1 ? 'Click to Deactivate' : 'Click to Activate') . '" onclick="return confirm(\'' . ($availability === 1 ? 'Deactivate' : 'Activate') . ' this service?\')" style="width: 35px;">
                                                <i class="fa fa-toggle-' . ($availability === 1 ? 'on' : 'off') . '"></i>
                                            </a>
                                            <a href="gig_delete.php?service_id=' . $service_id . '&sp_id=' . $sp_id . '" 
                                               class="btn btn-danger btn-sm" 
                                               onclick="return confirm(\'Are you sure you want to delete: ' . htmlspecialchars($service_title, ENT_QUOTES) . '?\')" 
                                               title="Delete"
                                               style="width: 35px;">
                                                <i class="fa fa-trash"></i>
                                            </a>   
                                        </td>                                                
                                        </tr>';
                                    }
                                }
                            } else {
                                echo '<tr><td colspan="8" class="text-center">No services found. <a href="gig_add.php">Create your first service</a></td></tr>';
                            }
                            ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'assets/include/sp_footer.php';
?>