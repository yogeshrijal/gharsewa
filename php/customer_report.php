<?php
// IMPORTANT: No output before this point - no spaces, no echo, nothing
ob_start(); // Start output buffering

session_start();
require('../vendor1/autoload.php');
include '../db/dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

if (!isset($_POST['customer_report_city_wise']) || empty($_POST['selectcity'])) {
    die("Required parameters missing");
}

try {
    if (!$conn) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }
    
    $city_name = mysqli_real_escape_string($conn, trim($_POST['selectcity']));
    
    $stmt = mysqli_prepare($conn, "SELECT city_id FROM city WHERE city_name = ? LIMIT 1");
    if (!$stmt) {
        throw new Exception("Prepare failed for city query: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "s", $city_name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (!$result || mysqli_num_rows($result) === 0) {
        throw new Exception("City '$city_name' not found in database");
    }
    
    $city_row = mysqli_fetch_assoc($result);
    $city_id = $city_row['city_id'];
    mysqli_stmt_close($stmt);
    
    $stmt = mysqli_prepare($conn, "SELECT first_name, last_name, email, phone, address FROM customer WHERE city_id = ? ORDER BY first_name, last_name");
    if (!$stmt) {
        throw new Exception("Prepare failed for customer query: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "i", $city_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Build HTML for PDF - REMOVED THE IMAGE TO AVOID PATH ISSUES
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #000; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; font-weight: bold; }
            .header { background-color: #000; height: 5px; margin-bottom: 20px; }
            .info-box { padding: 15px; background-color: #fff; border: 1px solid #ddd; margin-bottom: 20px; }
            h2 { margin: 0 0 10px 0; }
            h3 { margin: 5px 0; }
        </style>
    </head>
    <body>
        <div class="header"></div>
        
        <div class="info-box">
            <h2>Customer Report</h2>
            <h3><strong>City: ' . htmlspecialchars($city_name, ENT_QUOTES, 'UTF-8') . '</strong></h3>
            <p><strong>Generated:</strong> ' . date('d-m-Y H:i:s') . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">S.No.</th>
                    <th style="width: 25%;">Customer Name</th>
                    <th style="width: 22%;">Email</th>
                    <th style="width: 15%;">Phone</th>
                    <th style="width: 30%;">Address</th>
                </tr>
            </thead>
            <tbody>';
    
    if (mysqli_num_rows($result) > 0) {
        $sno = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $sno++;
            $html .= '<tr>
                <td>' . $sno . '</td>
                <td>' . htmlspecialchars($row['first_name'] . ' ' . $row['last_name'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['address'], ENT_QUOTES, 'UTF-8') . '</td>
            </tr>';
        }
    } else {
        $html .= '<tr>
            <td colspan="5" style="text-align:center; padding: 20px;">
                No customers found in ' . htmlspecialchars($city_name, ENT_QUOTES, 'UTF-8') . '
            </td>
        </tr>';
    }
    
    $html .= '</tbody>
        </table>
    </body>
    </html>';
    
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    
    // Clear any output buffer before generating PDF
    ob_end_clean();
    
    // Use absolute path for temp directory
    $tempDir = '/Applications/XAMPP/xamppfiles/htdocs/home-Services-Project/temp/mpdf';
    
    // Generate PDF
    $mpdf = new \Mpdf\Mpdf([
        'tempDir' => $tempDir,
        'format' => 'A4',
        'margin_top' => 10,
        'margin_bottom' => 10,
        'margin_left' => 10,
        'margin_right' => 10
    ]);
    
    $mpdf->WriteHTML($html);
    $filename = 'customer_report_' . $city_name . '_' . date('Y-m-d_His') . '.pdf';
    
    // Output directly to browser
    $mpdf->Output($filename, 'I'); // I = Inline display
    
} catch (Exception $e) {
    ob_end_clean(); // Clear buffer on error too
    echo "<h2 style='color:red;'>Error Details:</h2>";
    echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . "</p>";
    echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
    error_log("PDF Generation Error: " . $e->getMessage());
}