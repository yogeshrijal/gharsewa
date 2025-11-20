<?php
define('MYSITE', true);
include '../db/dbconnect.php';

$title = 'Main';
$css_directory = '../css/main.min.css';
$css_directory2 = '../css/main.min.css.map';
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
    /* Card Animations & Effects */
    .card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        overflow: hidden;
        position: relative;
    }
    
    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s;
    }
    
    .card:hover {
        box-shadow: 0 12px 40px rgba(10, 38, 71, 0.15);
        transform: translateY(-8px);
    }
    
    .card:hover::before {
        left: 100%;
    }

    /* Jumbotron Styling */
    .jumbotron {
        background: linear-gradient(135deg, #0A2647 0%, #144272 100%);
        color: white;
        padding: 3rem 0;
        margin: 0;
        border-radius: 0;
    }
    
    .jumbotron h1 {
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        letter-spacing: 1px;
    }

    /* Filter Buttons */
    .filter-container {
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .filter-btn {
        margin: 0.3rem;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        border: 2px solid #0A2647;
        background: white;
        color: #0A2647;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(10, 38, 71, 0.2);
    }
    
    .filter-btn.active {
        background: linear-gradient(135deg, #0A2647 0%, #144272 100%);
        color: white;
        border-color: #0A2647;
        box-shadow: 0 4px 15px rgba(10, 38, 71, 0.3);
    }
    
    .service-item.hidden {
        display: none !important;
    }

    /* Location Select Styling */
    .location-filter-container {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 1.5rem;
        border-radius: 12px;
        margin-bottom: 1rem;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    #locationSelect {
        border-radius: 10px;
        border: 2px solid #0A2647;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        font-weight: 600;
        transition: all 0.3s ease;
        background: white;
        color: #0A2647;
        cursor: pointer;
        font-size: 1rem;
        height: auto;
        line-height: 1.5;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%230A2647' d='M10.293 3.293L6 7.586 1.707 3.293A1 1 0 00.293 4.707l5 5a1 1 0 001.414 0l5-5a1 1 0 10-1.414-1.414z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
    }
    
    #locationSelect option {
        padding: 0.75rem;
        font-size: 1rem;
        color: #0A2647;
    }
    
    #locationSelect:focus {
        border-color: #144272;
        box-shadow: 0 0 0 0.2rem rgba(10, 38, 71, 0.25);
        outline: none;
    }

    .location-icon {
        color: #0A2647;
        font-size: 1.2rem;
        margin-right: 0.5rem;
    }

    /* Sort Dropdown */
    #sortSelect {
        border-radius: 10px;
        border: 2px solid #e0e0e0;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
        background: white;
        font-size: 1rem;
        height: auto;
        line-height: 1.5;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23666' d='M10.293 3.293L6 7.586 1.707 3.293A1 1 0 00.293 4.707l5 5a1 1 0 001.414 0l5-5a1 1 0 10-1.414-1.414z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
    }
    
    #sortSelect option {
        padding: 0.75rem;
        font-size: 1rem;
    }
    
    #sortSelect:focus {
        border-color: #0A2647;
        box-shadow: 0 0 0 0.2rem rgba(10, 38, 71, 0.15);
        outline: none;
    }

    /* Service Card Content */
    .service-image {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 15px;
        transition: transform 0.3s ease;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .card:hover .service-image {
        transform: scale(1.05);
    }

    /* Badge Styling */
    .badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    
    .badge-success {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
    }

    .location-badge {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.85rem;
        padding: 0.4rem 0.8rem;
    }
    
    .rating-badge {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        color: #333;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        font-size: 0.95rem;
    }

    .rating-badge.no-rating {
        background: linear-gradient(135deg, #e0e0e0 0%, #bdbdbd 100%);
        color: #666;
    }

    /* Service Title */
    .service-title {
        color: #0A2647;
        font-size: 1.4rem;
        margin-bottom: 0.8rem;
        transition: color 0.3s ease;
    }
    
    .card:hover .service-title {
        color: #144272;
    }

    /* Price Display */
    .price-tag {
        color: #0A2647;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
        position: relative;
    }
    
    .price-tag::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #0A2647, #144272);
        border-radius: 2px;
    }

    /* Add to Cart Button */
    .btn-add-cart {
        background: linear-gradient(135deg, #0A2647 0%, #144272 100%);
        border: none;
        color: white;
        padding: 0.8rem 2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-add-cart::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255,255,255,0.2);
        transform: translate(-50%, -50%);
        transition: width 0.5s, height 0.5s;
    }
    
    .btn-add-cart:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(10, 38, 71, 0.3);
    }

    /* View Cart Button */
    .btn-view-cart {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
        color: white;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-view-cart:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.4);
        color: white;
    }

    /* Sticky Sidebar */
    .sticky-sidebar {
        position: sticky;
        top: 100px;
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    /* Alert Styling */
    .alert-info {
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        color: #0d47a1;
        padding: 1.5rem;
        font-weight: 500;
    }

    /* Text Styling */
    .text-muted {
        color: #6c757d !important;
    }
    
    .provider-name {
        color: #495057;
        font-weight: 600;
    }

    /* Description Text */
    .service-description {
        line-height: 1.6;
        color: #666;
        margin-top: 0.5rem;
    }

    /* Star Rating Display */
    .star-display {
        color: #ffc107;
        font-size: 1rem;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .filter-btn {
            margin: 0.2rem;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .service-image {
            width: 100px;
            height: 100px;
        }
        
        .price-tag {
            font-size: 1.5rem;
        }
        
        #sortSelect, #locationSelect {
            width: 100% !important;
            min-width: 100% !important;
            max-width: 100% !important;
        }

        .location-filter-container .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .location-filter-container label {
            margin-bottom: 0.5rem !important;
        }

        .filter-container .d-flex {
            justify-content: flex-start;
        }
    }

    /* Smooth Scrolling */
    html {
        scroll-behavior: smooth;
    }

    /* Container Padding */
    .main-container {
        padding: 2rem 3rem;
    }

    @media (max-width: 768px) {
        .main-container {
            padding: 1rem;
        }
    }
</style>

<body>
<?php
if (!isset($_GET['category_id'])) {
    echo "<script>window.location.href='customer_index.php';</script>";
    exit;
}

$category_id = intval($_GET['category_id']);
$cat_query = mysqli_query($conn, "SELECT category_name FROM category WHERE category_id=$category_id");
$cat_row = mysqli_fetch_assoc($cat_query);
$category_name = $cat_row['category_name'];
?>

<div class="jumbotron jumbotron-fluid mb-0">
    <div class="container">
        <h1 class="display-4"><b><?php echo $category_name ?></b></h1>
    </div>
</div>

<div class="bg-white sticky-top" style="z-index: 100;">
    <div class="container py-3">
        <!-- Location Filter -->
        <div class="location-filter-container">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="d-flex align-items-center flex-wrap">
                        <span class="location-icon">📍</span>
                        <label for="locationSelect" class="mb-0 mr-3 font-weight-bold" style="color: #0A2647; font-size: 1.1rem; white-space: nowrap;">Service Location:</label>
                        <select id="locationSelect" class="form-control" style="min-width: 250px; max-width: 350px; flex: 1;">
                            <option value="all">All Cities</option>
                            <option value="1">Kathmandu</option>
                            <option value="2">Pokhara</option>
                            <option value="3">Lalitpur</option>
                            <option value="4">Bhaktapur</option>
                            <option value="5">Biratnagar</option>
                            <option value="6">Birgunj</option>
                            <option value="7">Dharan</option>
                            <option value="8">Butwal</option>
                            <option value="9">Hetauda</option>
                            <option value="10">Nepalgunj</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service Type Filter -->
        <div class="filter-container">
            <div class="mb-3" style="color: #0A2647; font-size: 1.1rem; font-weight: bold;">
                <span style="font-size: 1.2rem;">🔍</span> Filter by Service Type:
            </div>
            <div class="d-flex flex-wrap">
                <button type="button" class="btn filter-btn active" data-service-id="all">All Services</button>

                <?php
                $services = mysqli_query($conn, "SELECT * FROM service WHERE category_id=$category_id");
                while ($row = mysqli_fetch_assoc($services)) {
                    echo '<button type="button" class="btn filter-btn" data-service-id="' . $row['service_id'] . '">' . $row['service_name'] . '</button>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid main-container">
    <div class="row">
        <div class="col-lg-9">

            <!-- Sorting Options -->
            <div class="mb-4">
                <label for="sortSelect" class="font-weight-bold mb-2" style="color: #0A2647; font-size: 1rem;">
                    <span style="font-size: 1.1rem;"> Sort By:
                </label>
                <select id="sortSelect" class="form-control" style="max-width: 300px;">
                    <option value="">-- Select Sorting --</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                    <option value="rating_desc">Rating: High to Low</option>
                </select>
            </div>

            <?php
            $gig_query = mysqli_query($conn, "SELECT sps.*, sp.city_id, c.city_name 
                                              FROM sp_service sps 
                                              INNER JOIN sp ON sps.sp_id = sp.sp_id 
                                              LEFT JOIN city c ON sp.city_id = c.city_id
                                              WHERE sps.category_id=$category_id");
            
            if (!$gig_query) {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($conn) . '</div>';
            } elseif (mysqli_num_rows($gig_query) == 0) {
                echo '<div class="alert alert-info">No services available in this category.</div>';
            }

            while ($gig = mysqli_fetch_assoc($gig_query)) {

                $gig_category_id = $gig['category_id'];
                $service_id = $gig['service_id'];
                $sp_id = $gig['sp_id'];
                $sp_service_id = $gig['sp_service_id'];
                $city_id = $gig['city_id'];
                $city_name = $gig['city_name'] ? $gig['city_name'] : 'Location not set';

                $sp_name = mysqli_fetch_assoc(mysqli_query($conn, "SELECT sp_name FROM sp WHERE sp_id=$sp_id"))['sp_name'];
                $service_name = mysqli_fetch_assoc(mysqli_query($conn, "SELECT service_name FROM service WHERE service_id=$service_id"))['service_name'];

                // Calculate average rating from order_ratings table for this specific service provider's service
                $rating_query = "SELECT AVG(r.rating) as avg_rating, COUNT(r.rating) as total_ratings 
                                FROM order_ratings r
                                INNER JOIN user_order uo ON r.order_id = uo.order_id
                                WHERE uo.sp_id = $sp_id 
                                AND uo.service_id = $service_id
                                AND uo.status = 'completed'";
                
                $rating_result = mysqli_query($conn, $rating_query);
                $rating_data = mysqli_fetch_assoc($rating_result);
                
                $avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
                $rating_count = $rating_data['total_ratings'] ? $rating_data['total_ratings'] : 0;
            ?>

            <form action="manage_cart.php" method="post" class="service-item" 
                  data-service-id="<?php echo $service_id ?>" 
                  data-price="<?php echo $gig['price'] ?>" 
                  data-rating="<?php echo $avg_rating ?>"
                  data-city-id="<?php echo $city_id ?>">
                <div class="card shadow-sm mb-4" style="border-radius: 15px;">
                    <div class="card-body p-4">
                        <div class="row align-items-center">

                            <div class="col-md-2 text-center">
                                <img src="../img/<?php echo $gig_category_id ?>.jpg" class="service-image" alt="Service">
                            </div>

                            <div class="col-md-7">
                                <div class="mb-2">
                                    <span class="badge badge-success"><?php echo strtoupper($service_name) ?></span>
                                    <?php if (!empty($city_name) && $city_name != 'Location not set'): ?>
                                        <span class="badge location-badge ml-1">📍 <?php echo htmlspecialchars($city_name) ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <h4 class="service-title"><?php echo $gig['service_title']; ?></h4>

                                <p class="text-muted mb-2">
                                    <strong>Service provider:</strong> 
                                    <span class="provider-name"><?php echo $sp_name; ?></span>
                                </p>

                                <?php if ($rating_count > 0): ?>
                                    <span class="badge rating-badge mb-2">
                                        <span class="star-display">★</span> <?php echo $avg_rating ?> (<?php echo $rating_count ?> rating<?php echo $rating_count != 1 ? 's' : '' ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge rating-badge no-rating mb-2">
                                        <span class="star-display">☆</span> No ratings yet
                                    </span>
                                <?php endif; ?>

                                <p class="service-description mb-0"><?php echo $gig['description'] ?></p>
                            </div>

                            <div class="col-md-3 text-center">
                                <div class="price-tag">Rs. <?php echo number_format($gig['price']) ?>/-</div>
                                <button type="submit" name="add_to_cart" class="btn btn-add-cart btn-block">Add to Cart</button>

                                <input type="hidden" name="category_id" value="<?php echo $gig_category_id ?>">
                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>">
                                <input type="hidden" name="service_name" value="<?php echo $service_name ?>">
                                <input type="hidden" name="service_title" value="<?php echo $gig['service_title'] ?>">
                                <input type="hidden" name="price" value="<?php echo $gig['price'] ?>">
                                <input type="hidden" name="sp_name" value="<?php echo $sp_name ?>">
                                <input type="hidden" name="sp_id" value="<?php echo $sp_id ?>">
                            </div>

                        </div>
                    </div>
                </div>
            </form>

            <?php } ?>
        </div>

        <div class="col-lg-3">
            <div class="sticky-sidebar">
                <a href="mycart.php" class="btn btn-view-cart btn-block">🛒 View Cart</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const filterButtons = document.querySelectorAll('.filter-btn');
    const services = document.querySelectorAll('.service-item');
    const sortSelect = document.getElementById('sortSelect');
    const locationSelect = document.getElementById('locationSelect');

    let currentServiceFilter = 'all';
    let currentLocationFilter = 'all';

    // Apply filters
    function applyFilters() {
        services.forEach(item => {
            const serviceId = item.dataset.serviceId;
            const cityId = item.dataset.cityId;

            const matchesService = currentServiceFilter === 'all' || serviceId === currentServiceFilter;
            const matchesLocation = currentLocationFilter === 'all' || cityId === currentLocationFilter;

            item.classList.toggle('hidden', !(matchesService && matchesLocation));
        });
    }

    // Service type filter
    filterButtons.forEach(btn => {
        btn.onclick = () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentServiceFilter = btn.dataset.serviceId;
            applyFilters();
        }
    });

    // Location filter
    locationSelect.onchange = () => {
        currentLocationFilter = locationSelect.value;
        applyFilters();
    };

    // Sorting
    sortSelect.onchange = () => {
        let type = sortSelect.value;
        let parent = document.querySelector('.col-lg-9');

        let items = Array.from(services).filter(s => !s.classList.contains('hidden'));

        items.sort((a,b)=>{
            if(type === "price_asc") return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            if(type === "price_desc") return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
            if(type === "rating_desc") return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
        });

        items.forEach(i => parent.appendChild(i));
    };

});
</script>

<?php include '../includes/footer.php'; ?>
</body>