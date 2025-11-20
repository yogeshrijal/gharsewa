<?php
// TEST DATA GENERATOR - Run this file ONCE to create test orders
// After testing, you can delete this file

// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../db/dbconnect.php';

// Security check
if (!isset($_SESSION['sp_id'])) {
    die("Please login first! <a href='sp_index.php'>Go to Login</a>");
}

$sp_id = $_SESSION['sp_id'];

// Check for existing customers
$customer_check = "SELECT customer_id, first_name, last_name, phone FROM customer LIMIT 1";
$customer_result = mysqli_query($conn, $customer_check);
$has_customers = mysqli_num_rows($customer_result) > 0;

if (!$has_customers) {
    echo "<h3 style='color: red;'>No customers found in database!</h3>";
    echo "<p>Creating test customers first...</p>";
    
    // Create test customers with correct structure
    $test_customers = [
        ['Ram', 'Sharma', 'ram@test.com', '9841234567', 'Thamel, Kathmandu', 1, '44600'],
        ['Sita', 'Thapa', 'sita@test.com', '9851234568', 'Patan Dhoka', 2, '44700'],
        ['Hari', 'Prasad', 'hari@test.com', '9861234569', 'Bhaktapur', 1, '44800'],
        ['Maya', 'Gurung', 'maya@test.com', '9871234570', 'Bouddha', 1, '44600'],
    ];
    
    foreach ($test_customers as $cust) {
        $insert = "INSERT INTO customer (login_id, first_name, last_name, email, phone, address, city_id, pincode) 
                   VALUES (NULL, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssssis", 
                $cust[0], $cust[1], $cust[2], $cust[3], $cust[4], $cust[5], $cust[6]);
            mysqli_stmt_execute($stmt);
        }
    }
    echo "<p style='color: green;'>✅ Created " . count($test_customers) . " test customers</p>";
}

// Get existing customers
$customers_query = "SELECT customer_id, 
                           CONCAT(first_name, ' ', last_name) as full_name, 
                           phone, 
                           address, 
                           pincode 
                    FROM customer";
$customers_result = mysqli_query($conn, $customers_query);
$customers = [];
while ($row = mysqli_fetch_assoc($customers_result)) {
    $customers[] = $row;
}

if (empty($customers)) {
    die("<h3 style='color: red;'>Error: Could not fetch customers from database!</h3>");
}

// Check if test data already exists
$check = "SELECT COUNT(*) as count FROM user_order WHERE sp_id = ?";
$stmt = mysqli_prepare($conn, $check);
mysqli_stmt_bind_param($stmt, "i", $sp_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if ($row['count'] > 0) {
    echo "<h3 style='color: orange;'>Warning: You already have " . $row['count'] . " orders in the database.</h3>";
    echo "<p>Are you sure you want to add more test data?</p>";
    echo "<form method='POST'>
            <button type='submit' name='confirm' value='yes' style='padding: 10px 20px; background: green; color: white; border: none; cursor: pointer; border-radius: 5px;'>Yes, Add Test Data</button>
            <a href='sp_index.php' style='padding: 10px 20px; background: gray; color: white; text-decoration: none; margin-left: 10px; border-radius: 5px; display: inline-block;'>Cancel</a>
          </form>";
    
    if (!isset($_POST['confirm'])) {
        exit();
    }
}

// Get existing services from database
$services_query = "SELECT service_id, service_name FROM service LIMIT 10";
$services_result = mysqli_query($conn, $services_query);
$services = [];
while ($row = mysqli_fetch_assoc($services_result)) {
    $services[] = [
        'id' => $row['service_id'],
        'title' => $row['service_name'],
        'price' => rand(300, 2000) // Random price
    ];
}

// If no services found, use dummy data
if (empty($services)) {
    $services = [
        ['id' => 1, 'title' => 'General Service', 'price' => 500],
    ];
}

$statuses = ['pending', 'pending', 'pending', 'completed', 'rejected', 'inprogress']; // More pending for testing
$pay_modes = ['Cash', 'COD', 'Online'];

$orders_created = 0;
$errors = [];


    
    if (mysqli_stmt_execute($stmt)) {
        $order_id = mysqli_insert_id($conn);
        
        // Insert into user_order
        $user_order_sql = "INSERT INTO `user_order` 
                          (`order_id`, `service_id`, `service_title`, `price`, `qty`, `status`, `sp_id`) 
                          VALUES (?, ?, ?, ?, 1, ?, ?)";
        
        $stmt2 = mysqli_prepare($conn, $user_order_sql);
        mysqli_stmt_bind_param($stmt2, "iisisi", 
            $order_id, 
            $service['id'], 
            $service['title'], 
            $service['price'], 
            $status, 
            $sp_id
        );
        
        if (mysqli_stmt_execute($stmt2)) {
            $orders_created++;
        } else {
            $errors[] = "Error creating user_order for order_id $order_id: " . mysqli_error($conn);
        }
    } else {
        $errors[] = "Error creating order_master: " . mysqli_error($conn);
    }


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Data Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f4f4f4;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-right: 10px;
        }
        .btn-danger {
            background: #dc3545;
        }
        h1 {
            color: #333;
        }
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        table th {
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <h1>✅ Test Data Generation Complete!</h1>
    
    <div class="success">
        <h3>Success!</h3>
        <p><strong><?php echo $orders_created; ?></strong> test orders have been created successfully for Service Provider ID: <strong><?php echo $sp_id; ?></strong></p>
    </div>
    
    <?php if (!empty($errors)): ?>
        <h3>Errors:</h3>
        <?php foreach ($errors as $error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <div class="info">
        <h3>📊 Order Status Breakdown:</h3>
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Count</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_orders = 0;
                foreach (['pending', 'completed', 'rejected', 'inprogress', 'uncompleted'] as $status) {
                    $count_sql = "SELECT COUNT(*) as count FROM user_order WHERE sp_id = ? AND status = ?";
                    $stmt = mysqli_prepare($conn, $count_sql);
                    mysqli_stmt_bind_param($stmt, "is", $sp_id, $status);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    $row = mysqli_fetch_assoc($result);
                    $count = $row['count'];
                    $total_orders += $count;
                    
                    $badge_color = [
                        'pending' => '#ffc107',
                        'completed' => '#28a745',
                        'rejected' => '#dc3545',
                        'inprogress' => '#007bff',
                        'uncompleted' => '#6c757d'
                    ];
                    
                    echo "<tr>
                            <td><span style='background: {$badge_color[$status]}; color: white; padding: 3px 8px; border-radius: 3px;'>" . ucfirst($status) . "</span></td>
                            <td><strong>$count</strong> orders</td>
                          </tr>";
                }
                ?>
                <tr style="background: #f8f9fa; font-weight: bold;">
                    <td>TOTAL</td>
                    <td><?php echo $total_orders; ?> orders</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div style="margin-top: 30px;">
        <a href="sp_index.php" class="btn">📊 Go to Dashboard</a>
        <a href="order_view.php" class="btn">📋 View All Orders</a>
        <a href="pending_orders.php" class="btn">⏳ View Pending Orders</a>
    </div>
    
    <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 5px;">
        <strong>⚠️ Important:</strong> Delete this file (generate_test_orders.php) after testing for security!
    </div>
</body>
</html>