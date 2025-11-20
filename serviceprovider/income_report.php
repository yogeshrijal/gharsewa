<?php
// income_report.php - Debug version
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "Script started<br>";

// Check if dbconnect.php exists
if (!file_exists('../db/dbconnect.php')) {
    die("ERROR: dbconnect.php not found at ../db/dbconnect.php");
}

define('MYSITE', true);
include '../db/dbconnect.php';

echo "Database connected<br>";

// Check session
if (!isset($_SESSION)) {
    session_start();
}

echo "Session started<br>";

// Check if sp_id exists
if (!isset($_SESSION['sp_id'])) {
    die("ERROR: sp_id not in session. Please login first. <a href='login.php'>Login</a>");
}

$sp_id = $_SESSION['sp_id'];
echo "SP ID: " . $sp_id . "<br>";

// Check database connection
if (!$conn) {
    die("ERROR: Database connection failed: " . mysqli_connect_error());
}

echo "Connection is valid<br>";

// Check what tables exist
echo "<h4>Checking available tables:</h4>";
$tables_query = "SHOW TABLES";
$tables_result = mysqli_query($conn, $tables_query);
while ($table = mysqli_fetch_array($tables_result)) {
    echo "- " . $table[0] . "<br>";
}
echo "<hr>";

// Check user_order table structure
echo "<h4>Checking user_order table columns:</h4>";
$columns_query = "SHOW COLUMNS FROM user_order";
$columns_result = mysqli_query($conn, $columns_query);
while ($column = mysqli_fetch_assoc($columns_result)) {
    echo "- " . $column['Field'] . " (" . $column['Type'] . ")<br>";
}
echo "<hr>";

// Check order_master table structure
echo "<h4>Checking order_master table columns:</h4>";
$columns_query2 = "SHOW COLUMNS FROM order_master";
$columns_result2 = mysqli_query($conn, $columns_query2);
while ($column = mysqli_fetch_assoc($columns_result2)) {
    echo "- " . $column['Field'] . " (" . $column['Type'] . ")<br>";
}
echo "<hr>";

// Test query
$test_query = "SELECT COUNT(*) as total FROM user_order WHERE sp_id = '$sp_id'";
$test_result = mysqli_query($conn, $test_query);

if (!$test_result) {
    die("ERROR: Query failed: " . mysqli_error($conn));
}

$test_row = mysqli_fetch_assoc($test_result);
echo "Total orders found: " . $test_row['total'] . "<br>";

// If we reach here, everything is working
echo "<hr><h3>Database is working! Now loading full report...</h3><hr>";

$commission_rate = 0.80; // 80% commission

// Initialize variables
$total_orders = 0;
$total_revenue = 0;
$total_income = 0;
$orders = [];

// Get date filter if provided
$date_condition = "";
if (isset($_GET['start_date']) && isset($_GET['end_date']) && !empty($_GET['start_date']) && !empty($_GET['end_date'])) {
    $start_date = mysqli_real_escape_string($conn, $_GET['start_date']);
    $end_date = mysqli_real_escape_string($conn, $_GET['end_date']);
    $date_condition = " AND DATE(uo.order_date) BETWEEN '$start_date' AND '$end_date'";
}

// Get all completed orders - WITHOUT JOIN to user table first to test
$query = "SELECT 
            uo.order_id,
            uo.price as order_total,
            uo.order_date,
            s.service_name,
            uo.user_id,
            uo.status
          FROM user_order uo
          LEFT JOIN service s ON uo.service_id = s.service_id
          WHERE uo.sp_id = '$sp_id' 
          AND uo.status = 'completed'
          $date_condition
          ORDER BY uo.order_date DESC";

echo "Query: " . $query . "<br><br>";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("ERROR in main query: " . mysqli_error($conn));
}

echo "Query executed successfully. Rows found: " . mysqli_num_rows($result) . "<br><br>";

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Get customer name separately
        $user_id = $row['user_id'];
        $user_query = "SELECT name FROM user WHERE user_id = '$user_id'";
        $user_result = mysqli_query($conn, $user_query);
        
        if ($user_result && mysqli_num_rows($user_result) > 0) {
            $user_row = mysqli_fetch_assoc($user_result);
            $row['customer_name'] = $user_row['name'];
        } else {
            $row['customer_name'] = 'N/A';
        }
        
        $row['income_earned'] = $row['order_total'] * $commission_rate;
        $orders[] = $row;
        $total_orders++;
        $total_revenue += $row['order_total'];
        $total_income += $row['income_earned'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Income Report - 80% Commission</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container-custom {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 30px;
            background: #f8f9fa;
        }
        
        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .summary-card h3 {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        
        .summary-card .amount {
            font-size: 1.8em;
            font-weight: bold;
            color: #667eea;
        }
        
        .income .amount {
            color: #28a745;
        }
        
        .platform .amount {
            color: #dc3545;
        }
        
        .table-container {
            padding: 30px;
        }
        
        .income-highlight {
            color: #28a745;
            font-weight: bold;
        }
        
        .no-data {
            text-align: center;
            padding: 50px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="container-custom">
        <div class="header">
            <h1><i class="fas fa-chart-line"></i> Income Report</h1>
            <p>Your earnings: 80% Commission</p>
        </div>
        
        <div class="summary-cards">
            <div class="summary-card">
                <h3>TOTAL ORDERS</h3>
                <div class="amount"><?php echo $total_orders; ?></div>
            </div>
            <div class="summary-card">
                <h3>TOTAL REVENUE</h3>
                <div class="amount">Rs. <?php echo number_format($total_revenue, 2); ?></div>
            </div>
            <div class="summary-card income">
                <h3>YOUR INCOME (80%)</h3>
                <div class="amount">Rs. <?php echo number_format($total_income, 2); ?></div>
            </div>
            <div class="summary-card platform">
                <h3>PLATFORM FEE (20%)</h3>
                <div class="amount">Rs. <?php echo number_format($total_revenue - $total_income, 2); ?></div>
            </div>
        </div>
        
        <div class="table-container">
            <h4 class="mb-3">Order Details</h4>
            
            <form method="GET" class="form-inline mb-4">
                <label class="mr-2">Start:</label>
                <input type="date" name="start_date" class="form-control mr-2" value="<?php echo $_GET['start_date'] ?? ''; ?>">
                <label class="mr-2">End:</label>
                <input type="date" name="end_date" class="form-control mr-2" value="<?php echo $_GET['end_date'] ?? ''; ?>">
                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                <a href="income_report.php" class="btn btn-secondary">Clear</a>
            </form>
            
            <?php if (count($orders) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="thead-dark">
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Service</th>
                                <th>Customer</th>
                                <th>Order Total</th>
                                <th>Your Income (80%)</th>
                                <th>Platform Fee (20%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['order_id']; ?></td>
                                    <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($order['service_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td>Rs. <?php echo number_format($order['order_total'], 2); ?></td>
                                    <td class="income-highlight">Rs. <?php echo number_format($order['income_earned'], 2); ?></td>
                                    <td style="color: #dc3545;">Rs. <?php echo number_format($order['order_total'] - $order['income_earned'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-data">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <p>No completed orders found</p>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="p-3">
            <a href="sp_index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</body>
</html>