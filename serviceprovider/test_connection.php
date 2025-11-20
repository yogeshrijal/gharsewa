<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Connection...</h2>";

// Test 1: Database
echo "<p>1. Testing database connection...</p>";
include '../db/dbconnect.php';
if ($conn) {
    echo "<p style='color: green;'>✅ Database connected!</p>";
} else {
    echo "<p style='color: red;'>❌ Database NOT connected!</p>";
    die();
}

// Test 2: Session
session_start();
echo "<p>2. Testing session...</p>";
if (isset($_SESSION['sp_id'])) {
    echo "<p style='color: green;'>✅ Logged in! SP ID: " . $_SESSION['sp_id'] . "</p>";
} else {
    echo "<p style='color: red;'>❌ NOT logged in! Please login first.</p>";
    echo "<a href='sp_index.php'>Go to Dashboard/Login</a>";
    die();
}

// Test 3: Check tables
echo "<p>3. Checking database tables...</p>";
$tables = ['customer', 'service', 'order_master', 'user_order'];
foreach ($tables as $table) {
    $result = mysqli_query($conn, "SELECT COUNT(*) as count FROM $table");
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        echo "<p style='color: green;'>✅ Table '$table' exists with {$row['count']} records</p>";
    } else {
        echo "<p style='color: red;'>❌ Table '$table' not found or error</p>";
    }
}

echo "<h3>All tests passed! You can now run the generator.</h3>";
echo "<a href='generate_test_orders.php'>Run Generator</a>";
?>
```

**Access it at:**
```
http://localhost/home-Services-Project/serviceprovider/test_connection.php