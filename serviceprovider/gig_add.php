<?php
include '../db/dbconnect.php';
$title = 'Make Service Gig';
include 'assets/include/sp_header.php';
?>

<?php
//Make gig in spservice table
$showAlert = false;
$showError = false;

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Sanitize inputs
    $servicetitle = mysqli_real_escape_string($conn, trim($_POST['servicetitle']));
    $sp_login_id = $_SESSION['sp_login_id'];
    $category_id = mysqli_real_escape_string($conn, $_POST['category']);
    $service_id = mysqli_real_escape_string($conn, $_POST['service']);
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $price = mysqli_real_escape_string($conn, trim($_POST['price']));
    $service_availibility = mysqli_real_escape_string($conn, $_POST['service_availibility']);

    // Fetch service provider id from SP table through login id 
    $fetchspid = "SELECT * FROM `sp` WHERE login_id = $sp_login_id";
    $fetchresult = mysqli_query($conn, $fetchspid);
    
    if (!$fetchresult) {
        $showError = "Database error: " . mysqli_error($conn);
    } else {
        $numexist = mysqli_num_rows($fetchresult);
        
        if ($numexist > 0 && $numexist < 2) {
            $row = mysqli_fetch_assoc($fetchresult);
            $sp_id = $row['sp_id'];

            // Check if service gig already exists
            $check = "SELECT * FROM `sp_service` WHERE sp_id = $sp_id AND service_id = $service_id";
            $checkresult = mysqli_query($conn, $check);
            
            if (!$checkresult) {
                $showError = "Database error: " . mysqli_error($conn);
            } else {
                $numexist2 = mysqli_num_rows($checkresult);
                
                if ($numexist2 > 0) {
                    $showError = "Sorry, you already have the same service gig.";
                } else {
                    // Insert new service gig
                    $input = "INSERT INTO `sp_service` (`sp_id`, `service_id`, `category_id`, `service_title`, `price`, `description`, `availability`) 
                              VALUES ('$sp_id', '$service_id', '$category_id', '$servicetitle', '$price', '$description', '$service_availibility')";
                    $inputresult = mysqli_query($conn, $input);
                    
                    if ($inputresult) {
                        $showAlert = "Your Gig Successfully Created.";
                    } else {
                        $showError = "Sorry, your gig could not be created: " . mysqli_error($conn);
                    }
                }
            }
        } else {
            $showError = "Service provider not found.";
        }
    }
}
?>

<div class="col-sm-9 col-xs-12 content pt-3 pl-0">
    <div class="row">
        <div class="col-lg-5 col-12">
            <h5 class="mb-0"><strong>Make Service</strong></h5>
            <span class="text-secondary">Workspace <i class="fa fa-angle-right"></i> make Service</span>
        </div>
        <div class="col-lg-7 col-12">
            <!-- Message section -->
            <?php
            //Alert OR Error Message:
            if ($showAlert) {
                echo '<div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                    <strong>Success!</strong> ' . htmlspecialchars($showAlert) . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    </div>';
            }
            if ($showError) {
                echo '<div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                    <strong>Error!</strong> ' . htmlspecialchars($showError) . '
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                    </div>';
            }
            ?>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <!-- create service -->
            <div class="mt-3 mb-3 p-3 bg-white shadow-sm border">
                <h6 class="mb-3 font-weight-bold">Make Service Gig</h6>
                
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="needs-validation" novalidate>
                    
                    <!-- Service Title -->
                    <div class="form-group row">
                        <label for="servicetitle" class="control-label col-sm-3 col-12">Service Title:</label>
                        <div class="col-sm-9 col-12">
                            <input type="text" class="form-control" id="servicetitle" name="servicetitle" 
                                   placeholder="ex. Kitchen Cleaning" 
                                   value="<?php echo isset($_POST['servicetitle']) ? htmlspecialchars($_POST['servicetitle']) : ''; ?>" 
                                   required />
                            <small class="form-text text-muted">Give suitable service title according to your work.</small>
                            <div class="invalid-feedback">Please enter a service title.</div>
                        </div>
                    </div>

                    <!-- Select Category -->
                    <div class="form-group row pt-3">
                        <label for="category" class="control-label col-sm-3 col-12">Select Category:</label>
                        <div class="col-sm-9 col-12">
                            <select class="form-control" id="category" name="category" required>
                                <option value="" selected disabled>Select Category</option>
                                <?php 
                                // Category view code. Data get from category table
                                $categorysql = "SELECT * FROM `category`";
                                $result = mysqli_query($conn, $categorysql);
                                if ($result) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $category_id_option = htmlspecialchars($row['category_id']);
                                        $category_name = htmlspecialchars($row['category_name']);
                                        $selected = (isset($_POST['category']) && $_POST['category'] == $category_id_option) ? 'selected' : '';
                                        echo '<option value="' . $category_id_option . '" ' . $selected . '>' . $category_name . '</option>';
                                    }
                                }
                                ?>
                            </select>
                            <small class="form-text text-muted">Select a category under which you would like to add a service.</small>
                            <div class="invalid-feedback">Please select a category.</div>
                        </div>
                    </div>

                    <!-- Select Service -->
                    <div class="form-group row pt-3">
                        <label for="service" class="control-label col-sm-3 col-12">Select Service:</label>
                        <div class="col-sm-9 col-12">
                            <select class="form-control" id="service" name="service" required>
                                <option value="" selected disabled>Select Service</option>
                            </select>
                            <small class="form-text text-muted">Select a service you want to provide.</small>
                            <div class="invalid-feedback">Please select a service.</div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="form-group row pt-3">
                        <label class="control-label col-sm-3 col-12" for="description">Short Description:</label>
                        <div class="col-sm-9 col-12">
                            <textarea class="form-control" id="description" name="description" 
                                      placeholder="ex. I provide this & that service in that way" 
                                      rows="3" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                            <small class="form-text text-muted">Enter short service description.</small>
                            <div class="invalid-feedback">Please enter a description.</div>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="form-group row pt-3">
                        <label for="price" class="control-label col-sm-3 col-12">Price:</label>
                        <div class="col-sm-9 col-12">
                            <input type="number" class="form-control" id="price" name="price" 
                                   placeholder="500" min="1" 
                                   value="<?php echo isset($_POST['price']) ? htmlspecialchars($_POST['price']) : ''; ?>" 
                                   required />
                            <small class="form-text text-muted">Please charge service as per market price.</small>
                            <div class="invalid-feedback">Please enter a valid price.</div>
                        </div>
                    </div>

                    <!-- Service Availability -->
                    <div class="form-group row pt-3">
                        <label class="control-label col-sm-3 col-12" for="service_availibility">Service Availability:</label>
                        <div class="col-sm-9 col-12">
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" class="custom-control-input" id="customControlValidation2" 
                                       value="1" name="service_availibility" 
                                       <?php echo (isset($_POST['service_availibility']) && $_POST['service_availibility'] == '1') ? 'checked' : ''; ?> 
                                       required>
                                <label class="custom-control-label" for="customControlValidation2">Yes</label>
                            </div>
                            <div class="custom-control custom-radio mb-2">
                                <input type="radio" class="custom-control-input" id="customControlValidation3" 
                                       value="0" name="service_availibility" 
                                       <?php echo (isset($_POST['service_availibility']) && $_POST['service_availibility'] == '0') ? 'checked' : ''; ?> 
                                       required>
                                <label class="custom-control-label" for="customControlValidation3">No</label>
                                <div class="invalid-feedback">Please select availability.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="form-group pt-3">
                        <div class="d-flex flex-column flex-sm-row justify-content-between">
                            <div class="mb-2 mb-sm-0">
                                <button type="submit" class="btn btn-success"><i class="fa fa-check"></i> Create</button>
                                <button type="reset" class="btn btn-outline-secondary ml-2">Cancel</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Form Validation Script -->
    <script>
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>

    <!-- AJAX Script for Category/Service Selection -->
    <script>
        $('#category').on('change', function() {
            var category_id = this.value;
            $.ajax({
                url: 'assets/ajax/_category_ajax.php',
                type: "POST",
                data: {
                    category_id: category_id
                },
                success: function(result) {
                    $('#service').html(result);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                    $('#service').html('<option value="">Error loading services</option>');
                }
            });
        });
    </script>

<?php
include 'assets/include/sp_footer.php';
?>