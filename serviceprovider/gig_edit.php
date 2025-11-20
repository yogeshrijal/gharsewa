<?php
include '../db/dbconnect.php';
$title = 'Edit Gig';
include 'assets/include/sp_header.php';

// Get service_id from URL
if (!isset($_GET['service_id'])) {
    $_SESSION['statusfail'] = "Invalid service ID";
    header("Location: view_gig.php");
    exit();
}

$service_id = mysqli_real_escape_string($conn, $_GET['service_id']);
$sp_id = $_SESSION['sp_id'];

// Fetch service details
$sql = "SELECT * FROM `sp_service` WHERE service_id = '$service_id' AND sp_id = '$sp_id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['statusfail'] = "Service not found or unauthorized access";
    header("Location: view_gig.php");
    exit();
}

$service_data = mysqli_fetch_assoc($result);
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="row">
        <div class="col-lg-5">
            <h5 class="mb-0"><strong>Edit Service Gig</strong></h5>
            <span class="text-secondary">Workspace<i class="fa fa-angle-right"></i> Edit Service</span>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-sm-12">
            <div class="mt-1 mb-3 p-4 button-container bg-white border shadow-sm">
                <form action="gig_edit_process.php" method="POST">
                    <input type="hidden" name="service_id" value="<?php echo $service_data['service_id']; ?>">
                    
                    <div class="form-group">
                        <label for="service_title"><strong>Service Title:</strong></label>
                        <input type="text" class="form-control" id="service_title" name="service_title" 
                               value="<?php echo htmlspecialchars($service_data['service_title']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="price"><strong>Price (Rs):</strong></label>
                        <input type="number" class="form-control" id="price" name="price" 
                               value="<?php echo $service_data['price']; ?>" min="0" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="description"><strong>Description:</strong></label>
                        <textarea class="form-control" id="description" name="description" 
                                  rows="5" required><?php echo htmlspecialchars($service_data['description']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="availability"><strong>Availability:</strong></label>
                        <select class="form-control" id="availability" name="availability" required>
                            <option value="1" <?php echo ($service_data['availability'] == 1) ? 'selected' : ''; ?>>Active</option>
                            <option value="0" <?php echo ($service_data['availability'] == 0) ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-success" name="update_service">
                            <i class="fa fa-save"></i> Update Service
                        </button>
                        <a href="view_gig.php" class="btn btn-secondary">
                            <i class="fa fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include 'assets/include/sp_footer.php';
?>