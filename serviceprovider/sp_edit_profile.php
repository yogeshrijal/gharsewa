<?php
define('MYSITE', true);
include '../db/dbconnect.php';
$title = 'Edit Profile';
include 'assets/include/sp_header.php';

// Check if sp_id is set in session
if (!isset($_SESSION['sp_id'])) {
    header("Location: login.php");
    exit();
}

$sp_id = mysqli_real_escape_string($conn, $_SESSION['sp_id']);

// Fetch current service provider details from sp table
$sp_query = "SELECT * FROM sp WHERE sp_id = ?";
$stmt = mysqli_prepare($conn, $sp_query);
mysqli_stmt_bind_param($stmt, "i", $sp_id);
mysqli_stmt_execute($stmt);
$sp_result = mysqli_stmt_get_result($stmt);
$sp_data = mysqli_fetch_assoc($sp_result);

// Handle form submission
$errors = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sp_name = mysqli_real_escape_string($conn, trim($_POST['sp_name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $pincode = mysqli_real_escape_string($conn, trim($_POST['pincode']));
    
    // Validation
    if (empty($sp_name)) {
        $errors[] = "Name is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    }
    if (empty($pincode)) {
        $errors[] = "Pincode is required";
    } elseif (!is_numeric($pincode)) {
        $errors[] = "Pincode must be numeric";
    }
    
    // Update database if no errors
    if (empty($errors)) {
        $update_query = "UPDATE sp SET 
                        sp_name = ?, 
                        email = ?, 
                        phone = ?, 
                        pincode = ?
                        WHERE sp_id = ?";
        
        $stmt = mysqli_prepare($conn, $update_query);
        
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssssi", $sp_name, $email, $phone, $pincode, $sp_id);
            
            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['sp_username'] = $sp_name;
                $_SESSION['success_message'] = "Profile updated successfully!";
                header("Location: sp_index.php");
                exit();
            } else {
                $errors[] = "Database error: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errors[] = "Failed to prepare statement: " . mysqli_error($conn);
        }
    }
}
?>

<!--Content right-->
<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <h5 class="mb-3"><strong>Edit Profile</strong></h5>
    
    <!-- Display errors -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <!-- Profile Icon Section -->
                            <div class="col-md-4 text-center mb-4">
                                <div class="form-group">
                                    <label><strong>Profile</strong></label>
                                    <div class="mb-3">
                                        <div class="rounded-circle bg-theme d-inline-flex align-items-center justify-content-center" 
                                             style="width: 200px; height: 200px;">
                                            <i class="fa fa-user fa-5x text-white"></i>
                                        </div>
                                    </div>
                                    <p class="text-muted">Service Provider Profile</p>
                                </div>
                            </div>
                            
                            <!-- Form Fields Section -->
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="sp_name"><strong>Full Name <span class="text-danger">*</span></strong></label>
                                    <input type="text" class="form-control" id="sp_name" name="sp_name" 
                                           value="<?php echo htmlspecialchars($sp_data['sp_name']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="email"><strong>Email <span class="text-danger">*</span></strong></label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($sp_data['email']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="phone"><strong>Phone Number <span class="text-danger">*</span></strong></label>
                                    <input type="text" class="form-control" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($sp_data['phone']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="pincode"><strong>Pincode <span class="text-danger">*</span></strong></label>
                                    <input type="text" class="form-control" id="pincode" name="pincode" 
                                           value="<?php echo htmlspecialchars($sp_data['pincode']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label><strong>Rating Information</strong></label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" readonly
                                                   value="Average Rating: <?php echo htmlspecialchars($sp_data['average_rating']); ?> / 5.0">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control" readonly
                                                   value="Total Ratings: <?php echo htmlspecialchars($sp_data['total_ratings']); ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label><strong>Account Status</strong></label>
                                    <input type="text" class="form-control" readonly
                                           value="<?php echo ucfirst(htmlspecialchars($sp_data['status'])); ?>">
                                </div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="form-group text-right">
                            <a href="sp_index.php" class="btn btn-secondary">
                                <i class="fa fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-theme">
                                <i class="fa fa-save"></i> Update Profile
                            </button>
                        </div>
                    </form>
                    
                    <hr>
                    
                    <div class="mt-3">
                        <h6><strong>Change Password</strong></h6>
                        <a href="sp_change_password.php" class="btn btn-warning btn-sm">
                            <i class="fa fa-key"></i> Change Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'assets/include/sp_footer.php';
?>