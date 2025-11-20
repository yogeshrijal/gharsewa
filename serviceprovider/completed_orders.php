<!-- Add this code to your completed orders page in the operation column -->

<?php
// In your while loop where you display completed orders, add this:

// Check if rating is already given
if ($order_row['rating_given'] == 0) {
    // Show Rate button
    echo '<a href="rate_service.php?order_id=' . $order_row['order_id'] . '" 
             class="btn btn-warning btn-sm" title="Rate Service Provider">
             <i class="fa fa-star"></i> Rate
          </a>';
} else {
    // Show rated badge
    echo '<span class="badge badge-success">
             <i class="fa fa-check"></i> Rated
          </span>';
}
?>

<td>
    <!-- Existing buttons -->
    <a href="order_detail.php?order_id=<?php echo $order_id; ?>" 
       class="btn btn-info btn-sm">
        <i class="fa fa-eye"></i> View
    </a>
    
    <!-- Add Rating button for completed orders -->
    <?php if ($order_status == 'completed' && $rating_given == 0): ?>
        <a href="rate_service.php?order_id=<?php echo $order_id; ?>" 
           class="btn btn-warning btn-sm" title="Rate Service Provider">
            <i class="fa fa-star"></i> Rate
        </a>
    <?php elseif ($rating_given == 1): ?>
        <span class="badge badge-success">
            <i class="fa fa-check"></i> Rated
        </span>
    <?php endif; ?>
</td>