<?php
session_start();
if (!defined('MYSITE')) {
    header('location: ../index.php');
    die();
}
?>

<style>
    /* Modern Navbar Styles */
    .navbar {
        padding: 1rem 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #0A2647 0%, #144272 100%) !important;
    }

    .navbar.scrolled {
        padding: 0.5rem 2rem;
        box-shadow: 0 6px 30px rgba(0, 0, 0, 0.2);
    }

    /* Brand Logo */
    .navbar-brand {
        transition: all 0.3s ease;
    }

    .navbar-brand img {
        transition: transform 0.3s ease;
        filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.2));
    }

    .navbar-brand:hover img {
        transform: scale(1.08) rotate(-2deg);
    }

    /* Nav Links */
    .navbar-nav .nav-link {
        position: relative;
        padding: 0.6rem 1.2rem !important;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        margin: 0 0.25rem;
        color: rgba(255, 255, 255, 0.95) !important;
        letter-spacing: 0.3px;
    }

    .navbar-nav .nav-link i {
        transition: transform 0.3s ease;
    }

    .navbar-nav .nav-link:hover i {
        transform: translateY(-2px);
    }

    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        bottom: 5px;
        left: 50%;
        width: 0;
        height: 3px;
        background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        transform: translateX(-50%);
        border-radius: 2px;
    }

    .navbar-nav .nav-link:hover::after,
    .navbar-nav .nav-link.active::after {
        width: 80%;
    }

    .navbar-nav .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
    }

    /* Dropdown Toggle */
    .dropdown-toggle::after {
        transition: transform 0.3s ease;
        margin-left: 0.5rem;
    }

    .dropdown.show .dropdown-toggle::after {
        transform: rotate(180deg);
    }

    /* Dropdown Menu */
    .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        padding: 0.75rem 0;
        margin-top: 0.75rem;
        animation: slideDown 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        background: white;
        min-width: 250px;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-item {
        padding: 0.75rem 1.5rem;
        transition: all 0.3s ease;
        font-weight: 500;
        color: #333;
        position: relative;
        overflow: hidden;
    }

    .dropdown-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transform: scaleY(0);
        transition: transform 0.3s ease;
    }

    .dropdown-item:hover::before {
        transform: scaleY(1);
    }

    .dropdown-item:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        color: #667eea;
        padding-left: 2rem;
    }

    .dropdown-item i {
        transition: transform 0.3s ease;
        color: #667eea;
    }

    .dropdown-item:hover i {
        transform: translateX(5px);
    }

    .dropdown-divider {
        margin: 0.5rem 1rem;
        border-top: 2px solid rgba(0, 0, 0, 0.05);
    }

    /* Buttons */
    .btn-outline-light {
        border: 2px solid rgba(255, 255, 255, 0.9);
        border-radius: 25px;
        padding: 0.6rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        color: white;
        background: transparent;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn-outline-light::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: white;
        transition: left 0.4s ease;
        z-index: -1;
    }

    .btn-outline-light:hover::before {
        left: 0;
    }

    .btn-outline-light:hover {
        color: #0A2647;
        border-color: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(255, 255, 255, 0.3);
    }

    .btn-outline-light i {
        transition: transform 0.3s ease;
    }

    .btn-outline-light:hover i {
        transform: scale(1.2);
    }

    /* Shopping Cart */
    .cart {
        position: relative;
        display: flex;
        align-items: center;
        transition: transform 0.3s ease;
        margin-left: 1rem;
    }

    .cart:hover {
        transform: scale(1.1) rotate(5deg);
    }

    .cart img {
        transition: all 0.3s ease;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
    }

    .cart:hover img {
        filter: drop-shadow(0 6px 15px rgba(0, 0, 0, 0.4));
    }

    .count {
        position: absolute;
        top: -8px;
        right: -8px;
        z-index: 2;
        font-size: 13px;
        font-weight: 700;
        border-radius: 50%;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        box-shadow: 0 4px 12px rgba(245, 87, 108, 0.5);
        animation: pulse 2s infinite;
        border: 2px solid white;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.15);
        }
    }

    /* Mobile menu button */
    .navbar-toggler {
        border: 2px solid white;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .navbar-toggler:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: scale(1.05);
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.3);
        outline: none;
    }

    .navbar-toggler-icon {
        filter: brightness(0) invert(1);
    }

    /* Smooth scroll for dropdown */
    .dropdown-menu {
        max-height: 450px;
        overflow-y: auto;
    }

    .dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .dropdown-menu::-webkit-scrollbar-track {
        background: #f8f9fa;
        border-radius: 10px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    }

    /* Responsive adjustments */
    @media (max-width: 991px) {
        .navbar {
            padding: 0.75rem 1rem;
        }

        .navbar-brand img {
            width: 140px !important;
        }

        .navbar-nav {
            padding: 1rem 0;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            margin-top: 1rem;
        }

        .navbar-nav .nav-link {
            padding: 0.75rem 1rem !important;
            border-radius: 6px;
            margin: 0.25rem 0;
        }

        .navbar-nav .nav-link::after {
            display: none;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .form-inline {
            flex-direction: column;
            align-items: stretch !important;
            width: 100%;
            margin-top: 1rem;
        }

        .form-inline > * {
            margin: 0.5rem 0 !important;
            width: 100%;
        }

        .form-inline .btn {
            width: 100%;
            justify-content: center;
        }

        .cart {
            margin: 1rem auto;
            justify-content: center;
        }

        .dropdown-menu {
            border-radius: 8px;
            margin-top: 0.5rem;
        }
    }

    /* Active state for current page */
    .navbar-nav .nav-item.active .nav-link {
        color: white !important;
        font-weight: 700;
    }

    /* Additional Enhancement */
    .form-inline a {
        text-decoration: none;
    }

    /* Prevent button text wrapping */
    .btn-outline-light {
        white-space: nowrap;
    }
</style>

<!-- ===Navbar start=== -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">

    <a class="navbar-brand" href="admin/index.php"> 
        <img src="img/logo2.png" style="width:170px;margin-top: 8px;" alt="Logo"> 
    </a>
    
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fa fa-home mr-1"></i> Home 
                    <span class="sr-only">(current)</span>
                </a>
            </li>

            <li class="nav-item">
                <!-- <a class="nav-link" href="">About</a> -->
            </li>

            <!-- Category Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-th-large mr-1"></i> Category
                </a>
                <div class="dropdown-menu">
                    <?php 
                    // category view code. Data get from category table
                    $sql = "SELECT * FROM `category`";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        $sno = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $sno = $sno + 1;
                            $category_id = $row['category_id'];
                            $category_name = $row['category_name'];
                            echo '<a class="dropdown-item" href="serviceshow.php?category_id=' . $category_id . '">
                                    <i class="fa fa-angle-right mr-2"></i>' . $category_name . '
                                  </a>';
                        }
                    } else {
                        echo 'note inserted';
                    }
                    ?>
                    <div class="dropdown-divider"></div>
                    <!-- <a class="dropdown-item" href="#">Something else here</a> -->
                </div>
            </li>
            
        </ul>

        <form class="form-inline my-2 my-lg-0">
            <a href="sp_signup.php" target="_blank">
                <button type="button" class="btn btn-outline-light mr-2">
                    <i class="fa fa-user-plus mr-2"></i> Register As Service Provider
                </button>
            </a>

            <a href="login.php" target="">
                <button type="button" class="btn btn-outline-light mr-2">
                    <i class="fa fa-sign-in mr-2"></i> Login
                </button>
            </a>

            <a href="signup.php" target="">
                <button type="button" class="btn btn-outline-light mr-2">
                    <i class="fa fa-user-plus mr-2"></i> Sign Up
                </button>
            </a>

            <!-- Shopping Cart -->
            <div class="cart">
                <?php
                if (isset($_SESSION['cart'])) {
                    $count = count($_SESSION['cart']);
                    echo '<span class="count">' . $count . '</span>';
                }
                ?>
                <a href="../hs/mycart.php">
                    <img src="img/shopping-cart-icon.png" style="width:50px;" alt="Shopping Cart">
                </a>
                <!-- <a href="../hs/mycart.php"><i class="fas fa-2x fa-shopping-cart mr-2" style="color:white;"></i></a> -->
            </div>

        </form>
    </div>
</nav>
<!-- ===Navbar End=== -->

<script>
// Add scroll effect to navbar
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdowns = document.querySelectorAll('.dropdown-menu.show');
    dropdowns.forEach(function(dropdown) {
        if (!dropdown.parentElement.contains(event.target)) {
            const toggle = dropdown.previousElementSibling;
            if (toggle) {
                toggle.click();
            }
        }
    });
});
</script>