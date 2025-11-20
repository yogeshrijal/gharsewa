<?php
define('MYSITE', true);
include '../db/dbconnect.php';

// Handle rating submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_rating'])) {
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $customer_id = mysqli_real_escape_string($conn, $_POST['customer_id']);
    $rating = mysqli_real_escape_string($conn, $_POST['rating']);
    $review = mysqli_real_escape_string($conn, $_POST['review']);
    
    // Check if rating already exists
    $check_query = "SELECT * FROM `order_ratings` WHERE `order_id` = '$order_id' AND `customer_id` = '$customer_id'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        // Rating already exists - DO NOT ALLOW UPDATE
        $_SESSION['rating_error'] = "You have already rated this order. Ratings cannot be modified.";
    } else {
        // Insert new rating
        $insert_query = "INSERT INTO `order_ratings` (`order_id`, `customer_id`, `rating`, `review`) 
                        VALUES ('$order_id', '$customer_id', '$rating', '$review')";
        $result = mysqli_query($conn, $insert_query);
        
        if ($result) {
            $_SESSION['rating_success'] = "Thank you for your rating!";
        } else {
            $_SESSION['rating_error'] = "Failed to submit rating. Please try again.";
        }
    }
    
    // Redirect to avoid form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$title = 'Main';
$css_directory = '../css/main.min.css';
$css_directory2 = '../css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
    .order-card {
        background: #2d3436;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
    }

    .order-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }

    .table-dark {
        background-color: #1e272e !important;
    }

    .table-dark th {
        border-color: #34495e;
        font-weight: 600;
    }

    .table-dark td {
        border-color: #34495e;
    }

    .btn-cancel {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
    }

    .btn-invoice {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-invoice:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(56, 239, 125, 0.4);
    }

    .btn-rating {
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        color: #fff;
    }

    .btn-rating:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(253, 160, 133, 0.4);
        color: #fff;
    }

    .btn-rating:disabled {
        background: #95a5a6;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        flex-wrap: wrap;
    }

    /* Rating Modal Styles */
    .rating-modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
    }

    .rating-modal-content {
        background: linear-gradient(135deg, #2d3436 0%, #1e272e 100%);
        margin: 5% auto;
        padding: 2rem;
        border-radius: 15px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
    }

    .close-modal {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
    }

    .close-modal:hover {
        color: #fff;
    }

    .star-rating {
        display: flex;
        gap: 10px;
        font-size: 2.5rem;
        justify-content: center;
        margin: 20px 0;
    }

    .star {
        cursor: pointer;
        color: #ddd;
        transition: all 0.2s ease;
    }

    .star:hover,
    .star.active {
        color: #ffd700;
        transform: scale(1.2);
    }

    .star.readonly {
        cursor: default;
    }

    .star.readonly:hover {
        transform: none;
    }

    .avg-rating {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        color: #fff;
        font-weight: 600;
        margin-left: 15px;
    }

    .avg-rating i {
        margin-right: 5px;
    }

    .alert {
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .rated-badge {
        background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        color: #fff;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .view-rating-btn {
        background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
        border: none;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        color: #fff;
    }

    .view-rating-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        color: #fff;
    }

    .readonly-notice {
        background: #34495e;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        text-align: center;
        color: #ecf0f1;
    }
</style>

<body>

    <div class="container">
        <br>
        <br>

        <?php
        // Display success/error messages
        if (isset($_SESSION['rating_success'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fa fa-check-circle mr-2"></i>' . $_SESSION['rating_success'] . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
            unset($_SESSION['rating_success']);
        }
        if (isset($_SESSION['rating_error'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fa fa-exclamation-circle mr-2"></i>' . $_SESSION['rating_error'] . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                  </div>';
            unset($_SESSION['rating_error']);
        }

        $customer_id = $_SESSION['customer_id'];
        $query1 = "SELECT * FROM `order_master` WHERE `customer_id` = $customer_id ORDER BY order_id DESC";
        $result1 = mysqli_query($conn, $query1);
        if ($result1) {
            while ($row1 = mysqli_fetch_assoc($result1)) {
                $order_id = $row1['order_id'];
                $full_name = $row1['full_name'];
                $delivery_address = $row1['address'];
                $pay_mode = $row1['pay_mode'];
                $total = $row1['total'];
                $order_date = $row1['order_date'];
                $due_date = $row1['due_date'];
                $order_status = $row1['order_status'] ?? 'active';
                $estimated_date = date('j F, Y g:i A', strtotime($due_date));
                $real_order_date = date('j F, Y', strtotime($order_date));

                // Check if order has been rated by THIS customer
                $rating_query = "SELECT * FROM `order_ratings` WHERE `order_id` = $order_id AND `customer_id` = $customer_id";
                $rating_result = mysqli_query($conn, $rating_query);
                $existing_rating = mysqli_fetch_assoc($rating_result);
                $has_rated = ($existing_rating !== null);

                // Calculate average rating for this order (from all customers)
                $avg_rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_ratings FROM `order_ratings` WHERE `order_id` = $order_id";
                $avg_rating_result = mysqli_query($conn, $avg_rating_query);
                $avg_rating_data = mysqli_fetch_assoc($avg_rating_result);
                $avg_rating = $avg_rating_data['avg_rating'] ? round($avg_rating_data['avg_rating'], 1) : null;
                $total_ratings = $avg_rating_data['total_ratings'];
        ?>

                <div class="order-card">
                    <div class="order-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="text-white mb-0">
                                    <i class="fa fa-shopping-bag mr-2"></i> Order #<?php echo $order_id; ?>
                                    <?php if ($avg_rating): ?>
                                        <span class="avg-rating">
                                            <i class="fa fa-star"></i> <?php echo $avg_rating; ?> (<?php echo $total_ratings; ?>)
                                        </span>
                                    <?php endif; ?>
                                </h4>
                            </div>
                            <div class="col-md-6 text-right">
                                <span class="text-white">
                                    <i class="fa fa-calendar mr-2"></i> <?php echo $real_order_date; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover table-dark">
                            <thead class="thead-dark">
                                <tr>
                                    <th scope="col">Sno.</th>
                                    <th scope="col">Service Name</th>
                                    <th scope="col">Service Provider</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Qty.</th>
                                    <th scope="col">Price (Rs)</th>
                                    <th scope="col">Total (Rs)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sno = 0;
                                $has_inprogress = false;
                                $has_completed = false;
                                $all_completed = true;
                                $query2 = "SELECT * FROM `user_order` WHERE `order_id` = $order_id";
                                $result2 = mysqli_query($conn, $query2);
                                if ($result2) {
                                    while ($row2 = mysqli_fetch_assoc($result2)) {
                                        $service_title = $row2['service_title'];
                                        $price = $row2['price'];
                                        $qty = $row2['qty'];
                                        $status = $row2['status'];
                                        $sp_id = $row2['sp_id'];
                                        $sno += 1;

                                        // Check service status
                                        if ($status == 'inprogress') $has_inprogress = true;
                                        if ($status == 'completed') $has_completed = true;
                                        if ($status != 'completed') $all_completed = false;

                                        $spname = "SELECT * FROM `sp` WHERE sp_id = $sp_id";
                                        $spname_result = mysqli_query($conn, $spname);
                                        while ($sprow = mysqli_fetch_assoc($spname_result)) {
                                            $sp_name = $sprow['sp_name'];
                                            $phone = $sprow['phone'];
                                        }
                                ?>
                                        <tr>
                                            <th scope="row"><?php echo $sno ?></th>
                                            <td><?php echo $service_title ?></td>
                                            <td class="align-middle"><?php echo $sp_name ?></td>
                                            <td><?php echo $phone ?></td>
                                            <td class="align-middle">
                                                <?php
                                                if ($status == 'pending') {
                                                    echo '<span class="badge badge-warning">Pending</span>';
                                                }
                                                if ($status == 'rejected') {
                                                    echo '<span class="badge badge-danger">Rejected</span>';
                                                }
                                                if ($status == 'inprogress') {
                                                    echo '<span class="badge badge-primary">In Progress</span>';
                                                }
                                                if ($status == 'completed') {
                                                    echo '<span class="badge badge-success">Completed</span>';
                                                }
                                                if ($status == 'uncompleted') {
                                                    echo '<span class="badge badge-secondary">Uncompleted</span>';
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo $qty ?></td>
                                            <td>Rs <?php echo $price ?></td>
                                            <td>Rs <?php echo $price * $qty ?></td>
                                        </tr>
                                <?php
                                    }
                                }
                                ?>
                            </tbody>
                            <!-- Total amount -->
                            <tr class="table-active">
                                <th colspan="6"></th>
                                <th><h5>TOTAL</h5></th>
                                <td><h5>Rs <?php echo $total ?></h5></td>
                            </tr>
                            <!-- Delivery address -->
                            <tr>
                                <th colspan="6"></th>
                                <th>Delivery Address</th>
                                <td><?php echo $delivery_address ?></td>
                            </tr>
                            <!-- Estimate date -->
                            <tr>
                                <th colspan="6"></th>
                                <th>Estimated Delivery</th>
                                <td><?php echo $estimated_date ?></td>
                            </tr>
                            <!-- Action Buttons -->
                            <tr>
                                <th colspan="7"></th>
                                <td>
                                    <div class="action-buttons">
                                        <!-- Invoice Button -->
                                        <form action="../php/invoice.php" method="post" style="display: inline;">
                                            <button type="submit" name="invoice" class="btn btn-invoice">
                                                <i class="fa fa-file-text mr-1"></i> Invoice
                                            </button>
                                            <input type="hidden" name="order_id" value="<?php echo $order_id ?>">
                                            <input type="hidden" name="customer_id" value="<?php echo $customer_id ?>">
                                        </form>

                                        <!-- Rating Button - Show based on completion and rating status -->
                                        <?php if ($all_completed): ?>
                                            <?php if ($has_rated): ?>
                                                <!-- Already Rated - Show View Rating Button -->
                                                <button type="button" class="btn view-rating-btn" onclick="viewRatingModal(<?php echo $order_id ?>, <?php echo $existing_rating['rating'] ?>, '<?php echo addslashes($existing_rating['review']) ?>')">
                                                    <i class="fa fa-eye mr-1"></i> View Your Rating
                                                </button>
                                            <?php else: ?>
                                                <!-- Not Yet Rated - Show Rate Button -->
                                                <button type="button" class="btn btn-rating" onclick="openRatingModal(<?php echo $order_id ?>, <?php echo $customer_id ?>)">
                                                    <i class="fa fa-star mr-1"></i> Rate Order
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>

                                        <!-- Cancel Button -->
                                        <?php if ($order_status != 'cancelled' && !$has_inprogress && !$has_completed): ?>
                                            <form action="cancel_order.php" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                                                <button type="submit" name="cancel_order" class="btn btn-cancel">
                                                    <i class="fa fa-times mr-1"></i> Cancel Order
                                                </button>
                                                <input type="hidden" name="order_id" value="<?php echo $order_id ?>">
                                                <input type="hidden" name="customer_id" value="<?php echo $customer_id ?>">
                                            </form>
                                        <?php elseif ($order_status == 'cancelled'): ?>
                                            <span class="badge badge-danger">
                                                <i class="fa fa-ban mr-1"></i> Order Cancelled
                                            </span>
                                        <?php elseif ($has_inprogress || $has_completed): ?>
                                            <span class="badge badge-info">
                                                <i class="fa fa-info-circle mr-1"></i> Cannot Cancel
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

        <?php
            }
        }
        ?>

    </div>

    <!-- Rating Modal (for new ratings) -->
    <div id="ratingModal" class="rating-modal">
        <div class="rating-modal-content">
            <span class="close-modal" onclick="closeRatingModal()">&times;</span>
            <h3 class="text-center text-white mb-4">
                <i class="fa fa-star mr-2"></i> Rate Your Order
            </h3>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" id="ratingForm">
                <div class="star-rating" id="starRating">
                    <span class="star" data-rating="1">★</span>
                    <span class="star" data-rating="2">★</span>
                    <span class="star" data-rating="3">★</span>
                    <span class="star" data-rating="4">★</span>
                    <span class="star" data-rating="5">★</span>
                </div>
                <input type="hidden" name="rating" id="ratingValue" required>
                <input type="hidden" name="order_id" id="modalOrderId">
                <input type="hidden" name="customer_id" id="modalCustomerId">
                
                <div class="form-group mt-4">
                    <label class="text-white">Your Review (Optional)</label>
                    <textarea name="review" id="reviewText" class="form-control" rows="4" placeholder="Share your experience with us..."></textarea>
                </div>
                
                <button type="submit" name="submit_rating" class="btn btn-rating btn-block mt-3">
                    <i class="fa fa-paper-plane mr-2"></i> Submit Rating
                </button>
            </form>
        </div>
    </div>

    <!-- View Rating Modal (for viewing existing ratings) -->
    <div id="viewRatingModal" class="rating-modal">
        <div class="rating-modal-content">
            <span class="close-modal" onclick="closeViewRatingModal()">&times;</span>
            <div class="readonly-notice">
                <i class="fa fa-lock mr-2"></i> This rating has been submitted and cannot be modified
            </div>
            <h3 class="text-center text-white mb-4">
                <i class="fa fa-star mr-2"></i> Your Rating
            </h3>
            <div class="star-rating" id="viewStarRating">
                <span class="star readonly" data-rating="1">★</span>
                <span class="star readonly" data-rating="2">★</span>
                <span class="star readonly" data-rating="3">★</span>
                <span class="star readonly" data-rating="4">★</span>
                <span class="star readonly" data-rating="5">★</span>
            </div>
            
            <div class="form-group mt-4">
                <label class="text-white">Your Review</label>
                <textarea id="viewReviewText" class="form-control" rows="4" readonly style="background-color: #34495e; color: #ecf0f1; border: none;"></textarea>
            </div>
            
            <button type="button" class="btn btn-secondary btn-block mt-3" onclick="closeViewRatingModal()">
                <i class="fa fa-times mr-2"></i> Close
            </button>
        </div>
    </div>

    <script>
        let selectedRating = 0;

        // Star rating interaction for NEW ratings
        document.querySelectorAll('#starRating .star').forEach(star => {
            star.addEventListener('click', function() {
                selectedRating = this.getAttribute('data-rating');
                document.getElementById('ratingValue').value = selectedRating;
                updateStars(selectedRating, 'starRating');
            });

            star.addEventListener('mouseenter', function() {
                const rating = this.getAttribute('data-rating');
                updateStars(rating, 'starRating');
            });
        });

        document.getElementById('starRating').addEventListener('mouseleave', function() {
            updateStars(selectedRating, 'starRating');
        });

        function updateStars(rating, containerId) {
            document.querySelectorAll(`#${containerId} .star`).forEach(star => {
                if (star.getAttribute('data-rating') <= rating) {
                    star.classList.add('active');
                } else {
                    star.classList.remove('active');
                }
            });
        }

        function openRatingModal(orderId, customerId) {
            document.getElementById('ratingModal').style.display = 'block';
            document.getElementById('modalOrderId').value = orderId;
            document.getElementById('modalCustomerId').value = customerId;
            selectedRating = 0;
            updateStars(0, 'starRating');
            document.getElementById('reviewText').value = '';
            document.getElementById('ratingValue').value = '';
        }

        function closeRatingModal() {
            document.getElementById('ratingModal').style.display = 'none';
            selectedRating = 0;
            updateStars(0, 'starRating');
            document.getElementById('reviewText').value = '';
        }

        function viewRatingModal(orderId, rating, review) {
            document.getElementById('viewRatingModal').style.display = 'block';
            updateStars(rating, 'viewStarRating');
            document.getElementById('viewReviewText').value = review || 'No review provided';
        }

        function closeViewRatingModal() {
            document.getElementById('viewRatingModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const ratingModal = document.getElementById('ratingModal');
            const viewModal = document.getElementById('viewRatingModal');
            
            if (event.target == ratingModal) {
                closeRatingModal();
            }
            if (event.target == viewModal) {
                closeViewRatingModal();
            }
        }
    </script>

    <?php
    include '../includes/footer.php';
    ?>
</body>