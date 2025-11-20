<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'Main';
$css_directory = '../css/main.min.css';
$css_directory2 = '../css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
    
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        .table thead th {
            background-color: #0A2647;
            color: white;
        }

        .location-btn {
            margin-top: 10px;
            background-color: #0A2647;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
        }

        .location-btn:hover {
            background-color: #144272;
        }

        .location-status {
            margin-top: 10px;
            padding: 10px;
            border-radius: 4px;
            font-size: 14px;
        }

        #map {
            height: 400px;
            width: 100%;
            border-radius: 8px;
            margin-top: 15px;
            border: 2px solid #ddd;
            display: none;
        }

        #map.show {
            display: block;
        }

        .map-controls {
            margin-top: 10px;
            display: none;
            gap: 10px;
        }

        .map-controls.show {
            display: flex;
        }

        .map-controls button {
            padding: 8px 16px;
            border-radius: 4px;
            border: 1px solid #ddd;
            cursor: pointer;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .form-control.is-valid {
            border-color: #28a745;
        }

        .invalid-feedback, .valid-feedback {
            display: block;
            margin-top: 5px;
            font-size: 14px;
        }

        .invalid-feedback {
            color: #dc3545;
        }

        .valid-feedback {
            color: #28a745;
        }

        @media (max-width: 768px) {
            .map-controls button {
                padding: 10px 14px;
                font-size: 14px;
            }
            
            #map {
                height: 300px;
            }
        }
    </style>
</head>

<body>
    <div class="container cart-container">
        <h2 class="mb-4">Service Booking Cart</h2>

        <!-- Alert Messages -->
        <?php
        if (isset($_SESSION['removesuccess'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Success!</strong> ' . htmlspecialchars($_SESSION['removesuccess']) . '
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>';
            unset($_SESSION['removesuccess']);
        } elseif (isset($_SESSION['removeunsuccess'])) {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong> ' . htmlspecialchars($_SESSION['removeunsuccess']) . '
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
            </div>';
            unset($_SESSION['removeunsuccess']);
        }
        ?>

        <?php
        if (!isset($_SESSION['cart']) || $_SESSION['cart'] != true) {
        ?>
            <!-- Empty Cart -->
            <div class="card">
                <div class="card-body text-center py-5">
                    <img src="../img/EMPTY_CART.png" width="150" height="150" class="img-fluid mb-3" alt="Empty Cart">
                    <h3>Your Cart is Empty</h3>
                    <p class="text-secondary">You will find a lot of interesting services on our "Service" page</p>
                    <a href="customer_index.php" class="btn btn-primary">Continue Booking Service</a>
                </div>
            </div>
        <?php
        } else {
        ?>
            <div class="row">
                <!-- Cart Table -->
                <div class="col-lg-8 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead class="text-center">
                                    <tr>
                                        <th>#</th>
                                        <th>Service</th>
                                        <th>Provider</th>
                                        <th>Price</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <?php
                                    foreach ($_SESSION['cart'] as $key => $value) {
                                        $sr = $key + 1;
                                    ?>
                                        <tr>
                                            <th scope="row"><?php echo $sr; ?></th>
                                            <td><?php echo htmlspecialchars($value['service_title']); ?></td>
                                            <td><?php echo htmlspecialchars($value['sp_name']); ?></td>
                                            <td>Rs <?php echo number_format($value['price']); ?></td>
                                            <td>
                                                <form action="manage_cart.php" method="post">
                                                    <button class="btn btn-sm btn-danger" name="remove_service">Remove</button>
                                                    <input type="hidden" name="service_title" value="<?php echo htmlspecialchars($value['service_title']); ?>">
                                                </form>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Checkout Section -->
                <div class="col-lg-4">
                    <!-- Grand Total -->
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Order Summary</h5>
                            <hr>
                            <div class="d-flex justify-content-between">
                                <h4>Grand Total:</h4>
                                <h4>Rs <span id="gtotal">0</span>/-</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Order Form -->
                    <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) { ?>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Checkout Details</h5>
                                <hr>
                                <form action="order.php" method="post" id="orderForm">
                                    
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" class="form-control" name="full_name" required>
                                    </div>

                                    <div class="form-group">
                                        <label>Phone Number</label>
                                        <input type="tel" class="form-control" name="phone" id="phone" 
                                               placeholder="10-digit mobile number" required>
                                        <div class="invalid-feedback" id="phone-error"></div>
                                        <div class="valid-feedback" id="phone-success"></div>
                                    </div>

                                    <div class="form-group">
                                        <label>Delivery Address</label>
                                        <textarea name="address" id="address" class="form-control" 
                                                  rows="3" placeholder="Click 'Use My Location' or enter address manually" required></textarea>
                                        <button type="button" class="location-btn" onclick="getLocation()">
                                            📍 Use My Location
                                        </button>
                                        <div id="location-status" class="location-status"></div>
                                        
                                        <!-- Map Container -->
                                        <div id="map"></div>
                                        
                                        <!-- Map Controls -->
                                        <div id="map-controls" class="map-controls">
                                            <button type="button" class="btn btn-sm btn-info" onclick="centerMap()">Center Map</button>
                                            <button type="button" class="btn btn-sm btn-success" onclick="confirmLocation()">Confirm Location</button>
                                            <button type="button" class="btn btn-sm btn-secondary" onclick="hideMap()">Hide Map</button>
                                        </div>
                                        
                                        <input type="hidden" id="latitude" name="latitude">
                                        <input type="hidden" id="longitude" name="longitude">
                                    </div>

                                    <div class="form-group">
                                        <label>Pincode</label>
                                        <input type="text" class="form-control" 
                                               name="pincode" id="pincode" placeholder="Will be auto-filled">
                                    </div>

                                    <div class="form-group">
                                        <label>Service Date & Time</label>
                                        <input type="datetime-local" class="form-control" name="due_date" required>
                                        <small class="form-text text-muted">Select when you want the service</small>
                                    </div>

                                    <div class="form-group">
                                        <label>Payment Method</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="pay_mode" 
                                                   id="cod" value="COD" checked>
                                            <label class="form-check-label" for="cod">
                                                Cash On Delivery
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary btn-block" name="order">
                                        Place Order
                                    </button>
                                    <input type="hidden" id="total" name="total">

                                </form>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

    <!-- Grand Total Calculation Script -->
    <script>
        var gt = 0;
        var gtotal = document.getElementById('gtotal');

        function calculateTotal() {
            gt = 0;
            <?php
            if (isset($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $value) {
                    echo "gt += " . $value['price'] . ";\n";
                }
            }
            ?>
            gtotal.innerText = gt.toLocaleString();
            document.getElementById("total").value = gt;
        }

        calculateTotal();
    </script>

    <!-- Phone Number Validation Script -->
    <script>
        const phoneInput = document.getElementById('phone');
        const phoneError = document.getElementById('phone-error');
        const phoneSuccess = document.getElementById('phone-success');

        function validatePhone(phone) {
            const cleaned = phone.replace(/\D/g, '');
            const phoneRegex = /^[6-9]\d{9}$/;
            
            return {
                valid: phoneRegex.test(cleaned),
                cleaned: cleaned
            };
        }

        phoneInput.addEventListener('input', function(e) {
            const result = validatePhone(this.value);
            
            if (this.value === '') {
                phoneInput.classList.remove('is-valid', 'is-invalid');
                phoneError.textContent = '';
                phoneSuccess.textContent = '';
                return;
            }
            
            if (result.valid) {
                phoneInput.classList.remove('is-invalid');
                phoneInput.classList.add('is-valid');
                phoneError.textContent = '';
                phoneSuccess.textContent = '✅ Valid phone number';
                phoneInput.setCustomValidity('');
            } else {
                phoneInput.classList.remove('is-valid');
                phoneInput.classList.add('is-invalid');
                phoneSuccess.textContent = '';
                
                if (result.cleaned.length < 10) {
                    phoneError.textContent = '❌ Phone number must be 10 digits';
                } else if (result.cleaned.length > 10) {
                    phoneError.textContent = '❌ Phone number cannot exceed 10 digits';
                } else if (!/^[6-9]/.test(result.cleaned)) {
                    phoneError.textContent = '❌ Phone number must start with 6, 7, 8, or 9';
                } else {
                    phoneError.textContent = '❌ Invalid phone number format';
                }
                
                phoneInput.setCustomValidity('Invalid phone number');
            }
        });

        phoneInput.addEventListener('blur', function() {
            const result = validatePhone(this.value);
            if (result.valid) {
                this.value = result.cleaned;
            }
        });
    </script>

    <!-- Location and Map Script -->
    <script>
        let map;
        let marker;
        let currentLat;
        let currentLon;

        function initMap(lat, lon) {
            if (!map) {
                map = L.map('map').setView([lat, lon], 17);
                
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                }).addTo(map);
                
                marker = L.marker([lat, lon], {
                    draggable: true
                }).addTo(map);
                
                marker.on('dragend', function(e) {
                    const position = marker.getLatLng();
                    currentLat = position.lat;
                    currentLon = position.lng;
                    getAddressWithFallback(position.lat, position.lng);
                });

                map.on('click', function(e) {
                    const lat = e.latlng.lat;
                    const lon = e.latlng.lng;
                    marker.setLatLng([lat, lon]);
                    currentLat = lat;
                    currentLon = lon;
                    getAddressWithFallback(lat, lon);
                });
            } else {
                map.setView([lat, lon], 17);
                marker.setLatLng([lat, lon]);
            }
            
            document.getElementById('map').classList.add('show');
            document.getElementById('map-controls').classList.add('show');
            
            setTimeout(() => {
                map.invalidateSize();
            }, 100);
        }

        function getAddressWithFallback(lat, lon) {
            const statusDiv = document.getElementById('location-status');
            const addressField = document.getElementById('address');
            const latField = document.getElementById('latitude');
            const lonField = document.getElementById('longitude');
            const pincodeField = document.getElementById('pincode');
            
            latField.value = lat.toFixed(6);
            lonField.value = lon.toFixed(6);
            currentLat = lat;
            currentLon = lon;
            
            statusDiv.innerHTML = '📍 Getting address from server...';
            statusDiv.style.color = '#0A2647';
            statusDiv.style.background = '#e3f2fd';

            fetch(`geocode.php?lat=${lat}&lon=${lon}`)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Server response:', data);
                    
                    if (data.success && data.address) {
                        console.log('Address details:', {
                            fullAddress: data.address,
                            streetName: data.street_name,
                            hasStreet: data.has_street,
                            postcode: data.postcode,
                            apiUsed: data.api_used
                        });
                        
                        addressField.value = data.address;
                        
                        if (data.postcode) {
                            pincodeField.value = data.postcode;
                        }
                        
                        if (data.has_street && data.street_name) {
                            statusDiv.innerHTML = `✅ Address with street name loaded! (${data.api_used})`;
                            statusDiv.style.color = '#28a745';
                            statusDiv.style.background = '#d4edda';
                        } else {
                            statusDiv.innerHTML = `✅ Location saved! Please add your street name/house number to the address above.`;
                            statusDiv.style.color = '#0A2647';
                            statusDiv.style.background = '#fff3cd';
                            addressField.focus();
                            addressField.setSelectionRange(0, 0);
                        }
                        
                        if (data.debug) {
                            console.log('Debug info:', data.debug);
                        }
                        if (data.raw_address_data) {
                            console.log('Available address components:', data.raw_address_data);
                        }
                    } else {
                        console.error('Address fetch failed:', data);
                        
                        addressField.value = '';
                        addressField.placeholder = 'Please type your complete address with street name';
                        
                        let errorMsg = '⚠️ Could not auto-detect address.';
                        if (data.error) {
                            errorMsg += ' Error: ' + data.error;
                        }
                        if (data.solution) {
                            errorMsg += ' Solution: ' + data.solution;
                        }
                        errorMsg += ' Please enter address manually.';
                        
                        statusDiv.innerHTML = errorMsg;
                        statusDiv.style.color = '#856404';
                        statusDiv.style.background = '#fff3cd';
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    
                    addressField.value = '';
                    addressField.placeholder = 'Please type your complete address with street name';
                    
                    let errorMsg = '⚠️ Cannot connect to geocoding service. ';
                    if (error.message.includes('404')) {
                        errorMsg += 'geocode.php file not found - check file location.';
                    } else if (error.message.includes('Failed to fetch')) {
                        errorMsg += 'Network error - check server connection.';
                    } else {
                        errorMsg += error.message;
                    }
                    errorMsg += ' Please enter address manually.';
                    
                    statusDiv.innerHTML = errorMsg;
                    statusDiv.style.color = '#721c24';
                    statusDiv.style.background = '#f8d7da';
                });
        }

        function getLocation() {
            const statusDiv = document.getElementById('location-status');
            
            if (!navigator.geolocation) {
                statusDiv.innerHTML = '❌ Your browser does not support geolocation.';
                statusDiv.style.color = '#721c24';
                statusDiv.style.background = '#f8d7da';
                return;
            }
            
            statusDiv.innerHTML = '🔍 Getting your location...';
            statusDiv.style.color = '#0A2647';
            statusDiv.style.background = '#e3f2fd';
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const latitude = position.coords.latitude;
                    const longitude = position.coords.longitude;
                    
                    console.log('✅ Location:', latitude, longitude);
                    console.log('Accuracy:', position.coords.accuracy + 'm');
                    
                    document.getElementById('latitude').value = latitude.toFixed(6);
                    document.getElementById('longitude').value = longitude.toFixed(6);
                    
                    statusDiv.innerHTML = '✅ Location obtained! Loading map...';
                    statusDiv.style.color = '#28a745';
                    statusDiv.style.background = '#d4edda';
                    
                    initMap(latitude, longitude);
                    getAddressWithFallback(latitude, longitude);
                },
                function(error) {
                    console.error('Location error:', error);
                    let msg = '❌ ';
                    
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            msg += 'Location permission denied. Enable in browser settings.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            msg += 'Location unavailable. Check GPS/internet.';
                            break;
                        case error.TIMEOUT:
                            msg += 'Request timed out. Try again.';
                            break;
                        default:
                            msg += 'Cannot get location. Enter manually.';
                    }
                    
                    statusDiv.innerHTML = msg;
                    statusDiv.style.color = '#721c24';
                    statusDiv.style.background = '#f8d7da';
                },
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0
                }
            );
        }

        function centerMap() {
            if (map && currentLat && currentLon) {
                map.setView([currentLat, currentLon], 17);
            }
        }

        function confirmLocation() {
            const statusDiv = document.getElementById('location-status');
            const addressField = document.getElementById('address');
            const latField = document.getElementById('latitude');
            const lonField = document.getElementById('longitude');
            
            if (latField.value && lonField.value) {
                if (addressField.value && addressField.value.trim() !== '') {
                    statusDiv.innerHTML = '✅ Location and address confirmed!';
                    statusDiv.style.color = '#28a745';
                    statusDiv.style.background = '#d4edda';
                    
                    setTimeout(() => {
                        hideMap();
                    }, 1500);
                } else {
                    statusDiv.innerHTML = '⚠️ Please enter your complete address in the field above before confirming.';
                    statusDiv.style.color = '#856404';
                    statusDiv.style.background = '#fff3cd';
                    addressField.focus();
                }
            } else {
                statusDiv.innerHTML = '⚠️ Please click "Use My Location" first.';
                statusDiv.style.color = '#856404';
                statusDiv.style.background = '#fff3cd';
            }
        }

        function hideMap() {
            document.getElementById('map').classList.remove('show');
            document.getElementById('map-controls').classList.remove('show');
        }

        console.log('Location system ready');
        console.log('Protocol:', location.protocol);
        console.log('Geolocation supported:', 'geolocation' in navigator);
    </script>

    <?php include '../includes/footer.php'; ?>
</body>
</html>