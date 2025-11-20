<?php
if (!defined('MYSITE')) {
    header('location: ../customer_index.php');
    die();
}
?>

<style>
    /* Modern Navbar Styles */
    .navbar {
        padding: 0.75rem 2rem;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .navbar-brand img {
        transition: transform 0.3s ease;
    }

    .navbar-brand:hover img {
        transform: scale(1.05);
    }

    /* Nav Links */
    .navbar-nav .nav-link {
        position: relative;
        padding: 0.5rem 1rem !important;
        font-weight: 500;
        transition: all 0.3s ease;
        margin: 0 0.25rem;
    }

    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background: white;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .navbar-nav .nav-link:hover::after {
        width: 80%;
    }

    /* Dropdown Menu */
    .dropdown-menu {
        border: none;
        border-radius: 8px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
        padding: 0.5rem 0;
        margin-top: 0.5rem;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dropdown-item {
        padding: 0.6rem 1.5rem;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .dropdown-item:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding-left: 2rem;
    }

    /* Buttons */
    .btn-outline-light {
        border: 2px solid white;
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-outline-light:hover {
        background: white;
        color: #333;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
    }

    .btn-c1-2 {
        border-radius: 25px;
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid white;
        color: white;
        transition: all 0.3s ease;
    }

    .btn-c1-2:hover {
        background: white;
        color: #333;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
    }

    /* User Avatar */
    .rounded-circle {
        border: 3px solid rgba(255, 255, 255, 0.5);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .rounded-circle:hover {
        border-color: white;
        transform: scale(1.1);
        box-shadow: 0 0 15px rgba(255, 255, 255, 0.5);
    }

    /* Shopping Cart */
    .cart {
        position: relative;
        display: flex;
        align-items: center;
        transition: transform 0.3s ease;
    }

    .cart:hover {
        transform: scale(1.1);
    }

    .cart img {
        transition: all 0.3s ease;
        filter: drop-shadow(0 2px 5px rgba(0, 0, 0, 0.2));
    }

    .cart:hover img {
        filter: drop-shadow(0 4px 10px rgba(0, 0, 0, 0.3));
    }

    .count {
        position: absolute;
        top: -5px;
        right: -5px;
        z-index: 2;
        font-size: 12px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        width: 20px;
        height: 20px;
        line-height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-family: 'Roboto', sans-serif;
        font-weight: bold;
        box-shadow: 0 2px 8px rgba(245, 87, 108, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
    }

    /* Responsive adjustments */
    @media (max-width: 991px) {
        .navbar {
            padding: 0.5rem 1rem;
        }

        .navbar-nav {
            padding: 1rem 0;
        }

        .navbar-nav .nav-link::after {
            display: none;
        }

        .form-inline {
            flex-direction: column;
            align-items: flex-start !important;
            width: 100%;
        }

        .form-inline > * {
            margin: 0.5rem 0;
        }
    }

    /* Mobile menu button */
    .navbar-toggler {
        border: 2px solid white;
        padding: 0.5rem 0.75rem;
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
    }

    /* Smooth scroll for dropdown */
    .dropdown-menu {
        max-height: 400px;
        overflow-y: auto;
    }

    .dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .dropdown-menu::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>

<!-- ===Navbar start=== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-c1-1 sticky-top">

    <a class="navbar-brand" href="customer_index.php"> 
        <img src="../img/logo2.png" style="width:170px; margin-top: 10px;" alt="Logo"> 
    </a>
    
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
                <a class="nav-link" href="customer_index.php">
                    <i class="fa fa-home mr-1"></i> Home 
                    <span class="sr-only">(current)</span>
                </a>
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
                    }
                    ?>
                </div>
            </li>
        </ul>

        <form class="form-inline my-2 my-lg-0">
            <a href="../sp_signup.php" target="">
                <button type="button" class="btn btn-outline-light mr-2">
                    <i class="fa fa-user-plus mr-2"></i> Register As Service Provider
                </button>
            </a>

            <div class="btn-group mr-3">
                <a href="order_details.php">
                    <button type="button" class="btn btn-c1-2">
                        <i class="fa fa-th-list mr-2"></i> My Orders
                    </button>
                </a>
            </div>

            <!-- User Avatar Dropdown -->
            <div class="mr-4">
                <a class="" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="../img/user.png" alt="User" class="rounded-circle" width="40px" height="40px">
                </a>
                <div class="dropdown-menu dropdown-menu-right mt-2" aria-labelledby="dropdownMenuLink">
                    <a class="dropdown-item" href="customer_profile.php">
                        <i class="fa fa-user mr-2"></i> Profile
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="order_details.php">
                        <i class="fa fa-th-list mr-2"></i> Orders
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="logout.php">
                        <i class="fa fa-power-off mr-2"></i> Logout
                    </a>
                </div>
            </div>

            <!-- Shopping Cart -->
            <div class="cart">
                <?php
                if (isset($_SESSION['cart'])) {
                    $count = count($_SESSION['cart']);
                    echo '<span class="count">' . $count . '</span>';
                }
                ?>
                <a href="mycart.php">
                    <img src="../img/shopping-cart-icon.png" style="width:50px;" alt="Shopping Cart">
                </a>
            </div>
        </form>
    </div>
</nav>
<!-- ===Navbar End=== -->