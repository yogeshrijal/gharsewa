<!-- Rating Modal -->
<div class="modal fade" id="ratingModal<?php echo $sp_id; ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rate <?php echo $sp_name; ?></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form action="submit_rating.php" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Your Rating</label>
                        <div class="rating-input">
                            <input type="radio" name="rating" value="5" id="star5-<?php echo $sp_id; ?>" required>
                            <label for="star5-<?php echo $sp_id; ?>">★</label>
                            <input type="radio" name="rating" value="4" id="star4-<?php echo $sp_id; ?>">
                            <label for="star4-<?php echo $sp_id; ?>">★</label>
                            <input type="radio" name="rating" value="3" id="star3-<?php echo $sp_id; ?>">
                            <label for="star3-<?php echo $sp_id; ?>">★</label>
                            <input type="radio" name="rating" value="2" id="star2-<?php echo $sp_id; ?>">
                            <label for="star2-<?php echo $sp_id; ?>">★</label>
                            <input type="radio" name="rating" value="1" id="star1-<?php echo $sp_id; ?>">
                            <label for="star1-<?php echo $sp_id; ?>">★</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Your Review (Optional)</label>
                        <textarea name="review" class="form-control" rows="4" placeholder="Share your experience..."></textarea>
                    </div>
                    <input type="hidden" name="sp_id" value="<?php echo $sp_id; ?>">
                    <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" name="submit_rating" class="btn btn-c1-1">Submit Rating</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.rating-input {
    direction: rtl;
    unicode-bidi: bidi-override;
    text-align: left;
}
.rating-input input {
    display: none;
}
.rating-input label {
    display: inline-block;
    padding: 5px;
    font-size: 30px;
    color: #ccc;
    cursor: pointer;
}
.rating-input label:hover,
.rating-input label:hover ~ label,
.rating-input input:checked ~ label {
    color: #ffc107;
}
</style>