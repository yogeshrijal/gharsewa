<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'My Profile';
$css_directory = '../css/main.min.css';
$css_directory2 = '../css/main.min.css.map';
include 'includes/header.php';


// Check if user is logged in
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['customer_id'];

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $pincode = mysqli_real_escape_string($conn, $_POST['pincode']);
    
    $update_query = "UPDATE `order_master` 
                     SET `full_name` = '$full_name', 
                         `phone` = '$phone', 
                         `address` = '$address', 
                         `pincode` = '$pincode' 
                     WHERE `customer_id` = $customer_id";
    
    if (mysqli_query($conn, $update_query)) {
        $_SESSION['profile_success'] = "Profile updated successfully!";
    } else {
        $_SESSION['profile_error'] = "Failed to update profile. Please try again.";
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch customer information from the most recent order
$customer_query = "SELECT * FROM `order_master` WHERE `customer_id` = $customer_id ORDER BY order_id DESC LIMIT 1";
$customer_result = mysqli_query($conn, $customer_query);

if ($customer_result && mysqli_num_rows($customer_result) > 0) {
    $customer_data = mysqli_fetch_assoc($customer_result);
    $full_name = $customer_data['full_name'];
    $phone = $customer_data['phone'];
    $address = $customer_data['address'];
    $pincode = $customer_data['pincode'];
    $registration_date = $customer_data['order_date'];
} else {
    // If no orders exist, fetch from customer table or set defaults
    $full_name = $_SESSION['customer_name'] ?? 'Customer';
    $phone = '';
    $address = '';
    $pincode = '';
    $registration_date = date('Y-m-d H:i:s');
}

// Get order statistics
$total_orders_query = "SELECT COUNT(*) as total_orders FROM `order_master` WHERE `customer_id` = $customer_id";
$total_orders_result = mysqli_query($conn, $total_orders_query);
$total_orders = mysqli_fetch_assoc($total_orders_result)['total_orders'];

$completed_orders_query = "SELECT COUNT(DISTINCT order_id) as completed FROM `user_order` 
                           WHERE `order_id` IN (SELECT order_id FROM `order_master` WHERE `customer_id` = $customer_id) 
                           AND `status` = 'completed'";
$completed_orders_result = mysqli_query($conn, $completed_orders_query);
$completed_orders = mysqli_fetch_assoc($completed_orders_result)['completed'];

$total_spent_query = "SELECT SUM(total) as total_spent FROM `order_master` WHERE `customer_id` = $customer_id";
$total_spent_result = mysqli_query($conn, $total_spent_query);
$total_spent = mysqli_fetch_assoc($total_spent_result)['total_spent'] ?? 0;
?>

<style>
    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding-bottom: 3rem;
    }

    .profile-container {
        max-width: 1200px;
        margin: 3rem auto;
        padding: 0 1rem;
    }

    .profile-header {
        background: #fff;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin-bottom: 2rem;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: #fff;
        font-weight: bold;
        margin: 0 auto 1rem;
    }

    .profile-name {
        text-align: center;
        font-size: 1.8rem;
        font-weight: 600;
        color: #2d3436;
        margin-bottom: 0.5rem;
    }

    .profile-member-since {
        text-align: center;
        color: #636e72;
        font-size: 0.9rem;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-top: 2rem;
    }

    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        color: #fff;
    }

    .stat-number {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .info-card {
        background: #fff;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .info-card h3 {
        color: #2d3436;
        margin-bottom: 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .info-row {
        display: grid;
        grid-template-columns: 150px 1fr;
        padding: 1rem 0;
        border-bottom: 1px solid #e1e8ed;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: 600;
        color: #636e72;
    }

    .info-value {
        color: #2d3436;
    }

    .edit-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        border: none;
        border-radius: 25px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 1.5rem;
        width: 100%;
    }

    .edit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #2d3436;
        margin-bottom: 0.5rem;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e1e8ed;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn-cancel {
        background: #95a5a6;
        flex: 1;
    }

    .btn-cancel:hover {
        background: #7f8c8d;
        box-shadow: 0 5px 15px rgba(149, 165, 166, 0.4);
    }

    .alert {
        border-radius: 10px;
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
    }

    .modal-content {
        background: #fff;
        margin: 3% auto;
        padding: 2rem;
        border-radius: 15px;
        width: 90%;
        max-width: 600px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        max-height: 90vh;
        overflow-y: auto;
    }

    .close-modal {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close-modal:hover {
        color: #000;
    }
</style>

<body>
    <div class="profile-container">
        <?php
        // Display success/error messages
        if (isset($_SESSION['profile_success'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle mr-2"></i>' . $_SESSION['profile_success'] . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
            unset($_SESSION['profile_success']);
        }
        if (isset($_SESSION['profile_error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa fa-exclamation-circle mr-2"></i>' . $_SESSION['profile_error'] . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
            unset($_SESSION['profile_error']);
        }
        ?>

        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($full_name, 0, 1)); ?>
            </div>
            <div class="profile-name"><?php echo htmlspecialchars($full_name); ?></div>
            <div class="profile-member-since">
                <i class="fa fa-calendar mr-1"></i> Member since <?php echo date('F Y', strtotime($registration_date)); ?>
            </div>

            <!-- Statistics -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_orders; ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $completed_orders; ?></div>
                    <div class="stat-label">Completed Orders</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">Rs <?php echo number_format($total_spent, 2); ?></div>
                    <div class="stat-label">Total Spent</div>
                </div>
            </div>
        </div>

        <!-- Profile Information -->
        <div class="info-card">
            <h3>
                <i class="fa fa-user"></i> Personal Information
            </h3>

            <div class="info-row">
                <div class="info-label">
                    <i class="fa fa-user mr-2"></i> Full Name
                </div>
                <div class="info-value"><?php echo htmlspecialchars($full_name); ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">
                    <i class="fa fa-phone mr-2"></i> Phone Number
                </div>
                <div class="info-value"><?php echo $phone ? htmlspecialchars($phone) : 'Not provided'; ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">
                    <i class="fa fa-map-marker mr-2"></i> Address
                </div>
                <div class="info-value"><?php echo $address ? htmlspecialchars($address) : 'Not provided'; ?></div>
            </div>

            <div class="info-row">
                <div class="info-label">
                    <i class="fa fa-envelope mr-2"></i> Pincode
                </div>
                <div class="info-value"><?php echo $pincode ? htmlspecialchars($pincode) : 'Not provided'; ?></div>
            </div>

            <button class="edit-btn" onclick="openEditModal()">
                <i class="fa fa-edit mr-2"></i> Edit Profile
            </button>
            <div>
                <a href="customer_index.php">Return to the home page</a>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeEditModal()">&times;</span>
            <h3 style="color: #2d3436; margin-bottom: 1.5rem;">
                <i class="fa fa-edit mr-2"></i> Edit Profile
            </h3>

            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                <div class="form-group">
                    <label for="full_name">
                        <i class="fa fa-user mr-1"></i> Full Name
                    </label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">
                        <i class="fa fa-phone mr-1"></i> Phone Number
                    </label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                </div>

                <div class="form-group">
                    <label for="address">
                        <i class="fa fa-map-marker mr-1"></i> Address
                    </label>
                    <textarea id="address" name="address" required><?php echo htmlspecialchars($address); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="pincode">
                        <i class="fa fa-envelope mr-1"></i> Pincode
                    </label>
                    <input type="text" id="pincode" name="pincode" value="<?php echo htmlspecialchars($pincode); ?>" required>
                </div>

                <div class="btn-group">
                    <button type="button" class="edit-btn btn-cancel" onclick="closeEditModal()">
                        <i class="fa fa-times mr-2"></i> Cancel
                    </button>
                    <button type="submit" name="update_profile" class="edit-btn">
                        <i class="fa fa-save mr-2"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal() {
            document.getElementById('editModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeEditModal();
            }
        }
    </script>

    <?php include '../includes/footer.php'; ?>
</body>

</html>