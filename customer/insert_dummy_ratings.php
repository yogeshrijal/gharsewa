<?php
/**
 * Dummy Rating Data Inserter
 * Run this script once to populate your database with sample ratings
 */

define('MYSITE', true);
include '../db/dbconnect.php';

// Sample review texts for variety
$reviews = [
    "Excellent service! Very professional and punctual.",
    "Great work! Highly recommended.",
    "Good service, but could be faster.",
    "Amazing experience! Will book again.",
    "Very satisfied with the quality of work.",
    "Professional and courteous staff.",
    "Quick and efficient service.",
    "Decent service, met expectations.",
    "Outstanding! Exceeded my expectations.",
    "Good value for money.",
    "Very thorough and detail-oriented.",
    "Friendly and professional service provider.",
    "Clean work and timely completion.",
    "Satisfied with the overall service.",
    "Will definitely use this service again!",
    "Great attention to detail.",
    "Prompt and reliable service.",
    "Very happy with the results!",
    "Professional approach and quality work.",
    "Exactly what I needed, thank you!"
];

// Function to get random review
function getRandomReview() {
    global $reviews;
    return $reviews[array_rand($reviews)];
}

// Function to generate dummy ratings
function insertDummyRatings($conn) {
    $inserted = 0;
    $skipped = 0;
    
    // Get all completed orders
    $query = "SELECT DISTINCT uo.order_id, om.customer_id 
              FROM user_order uo
              INNER JOIN order_master om ON uo.order_id = om.order_id
              WHERE uo.status = 'completed'
              ORDER BY uo.order_id DESC";
    
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        echo "Error fetching orders: " . mysqli_error($conn) . "<br>";
        return;
    }
    
    echo "<h3>Processing Completed Orders...</h3>";
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #0A2647; color: white;'>
            <th>Order ID</th>
            <th>Customer ID</th>
            <th>Rating</th>
            <th>Status</th>
          </tr>";
    
    while ($row = mysqli_fetch_assoc($result)) {
        $order_id = $row['order_id'];
        $customer_id = $row['customer_id'];
        
        // Check if rating already exists
        $check_query = "SELECT * FROM order_ratings WHERE order_id = $order_id AND customer_id = $customer_id";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            echo "<tr style='background: #fff3cd;'>
                    <td>$order_id</td>
                    <td>$customer_id</td>
                    <td>-</td>
                    <td>Already rated (skipped)</td>
                  </tr>";
            $skipped++;
            continue;
        }
        
        // Generate random rating between 3.5 and 5.0 (weighted towards higher ratings)
        $rating_options = [3, 4, 4, 4, 5, 5, 5, 5]; // More 4s and 5s
        $rating = $rating_options[array_rand($rating_options)];
        
        // Get random review text
        $review = getRandomReview();
        $review_escaped = mysqli_real_escape_string($conn, $review);
        
        // Insert rating
        $insert_query = "INSERT INTO order_ratings (order_id, customer_id, rating, review, created_at) 
                        VALUES ($order_id, $customer_id, $rating, '$review_escaped', NOW())";
        
        if (mysqli_query($conn, $insert_query)) {
            echo "<tr style='background: #d4edda;'>
                    <td>$order_id</td>
                    <td>$customer_id</td>
                    <td>$rating ★</td>
                    <td>✓ Inserted successfully</td>
                  </tr>";
            $inserted++;
        } else {
            echo "<tr style='background: #f8d7da;'>
                    <td>$order_id</td>
                    <td>$customer_id</td>
                    <td>$rating ★</td>
                    <td>✗ Error: " . mysqli_error($conn) . "</td>
                  </tr>";
        }
    }
    
    echo "</table>";
    echo "<br><hr><br>";
    echo "<h3>Summary:</h3>";
    echo "<div style='background: #e3f2fd; padding: 20px; border-radius: 10px;'>";
    echo "<p><strong>Total Inserted:</strong> $inserted ratings</p>";
    echo "<p><strong>Skipped (Already Rated):</strong> $skipped orders</p>";
    echo "<p><strong>Total Processed:</strong> " . ($inserted + $skipped) . " orders</p>";
    echo "</div>";
}

// Check if order_ratings table exists
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'order_ratings'");
if (mysqli_num_rows($table_check) == 0) {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 10px; color: #721c24;'>";
    echo "<h2>⚠️ Error: Table 'order_ratings' does not exist!</h2>";
    echo "<p>Please create the table first using this SQL:</p>";
    echo "<pre style='background: white; padding: 15px; border-radius: 5px;'>";
    echo "CREATE TABLE IF NOT EXISTS `order_ratings` (
  `rating_id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,
  `customer_id` INT(11) NOT NULL,
  `rating` INT(1) NOT NULL CHECK (`rating` >= 1 AND `rating` <= 5),
  `review` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`rating_id`),
  UNIQUE KEY `unique_order_customer` (`order_id`, `customer_id`),
  KEY `order_id` (`order_id`),
  KEY `customer_id` (`customer_id`),
  FOREIGN KEY (`order_id`) REFERENCES `order_master`(`order_id`) ON DELETE CASCADE,
  FOREIGN KEY (`customer_id`) REFERENCES `customer`(`customer_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
    echo "</pre>";
    echo "</div>";
} else {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Dummy Rating Inserter</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: #333;
            }
            .container {
                max-width: 1200px;
                margin: 0 auto;
                background: white;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            }
            h1 {
                color: #0A2647;
                text-align: center;
            }
            table {
                margin: 20px 0;
                font-size: 14px;
            }
            th {
                font-weight: 600;
            }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>🌟 Dummy Rating Data Inserter</h1>
            <p style='text-align: center; color: #666; margin-bottom: 30px;'>
                This script will add random ratings (3-5 stars) to all completed orders that don't have ratings yet.
            </p>";
    
    insertDummyRatings($conn);
    
    echo "<br><div style='text-align: center; margin-top: 30px;'>
            <a href='customer_index.php' style='background: #0A2647; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: 600;'>
                Go to Customer Dashboard
            </a>
          </div>";
    echo "</div></body></html>";
}

mysqli_close($conn);
?>