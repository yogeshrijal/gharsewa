<?php
// IMPORTANT: No output before this point
ob_start(); // Start output buffering

session_start();
require('../vendor1/autoload.php');
include '../db/dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

if (!isset($_POST['sp_report_category_wise']) || empty($_POST['selectcategory'])) {
    die("Required parameters missing");
}

try {
    if (!$conn) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }
    
    $category_name = mysqli_real_escape_string($conn, trim($_POST['selectcategory']));
    
    // Get category ID using prepared statement
    $stmt = mysqli_prepare($conn, "SELECT category_id FROM category WHERE category_name = ? LIMIT 1");
    if (!$stmt) {
        throw new Exception("Prepare failed for category query: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "s", $category_name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (!$result || mysqli_num_rows($result) === 0) {
        throw new Exception("Category '$category_name' not found in database");
    }
    
    $category_row = mysqli_fetch_assoc($result);
    $category_id = $category_row['category_id'];
    mysqli_stmt_close($stmt);
    
    // Fetch service providers with JOIN to avoid N+1 query problem
    $stmt = mysqli_prepare($conn, "
        SELECT 
            sp_service.service_title,
            sp_service.description,
            sp_service.price,
            sp.sp_name,
            service.service_name
        FROM sp_service
        INNER JOIN sp ON sp_service.sp_id = sp.sp_id
        INNER JOIN service ON sp_service.service_id = service.service_id
        WHERE sp_service.category_id = ?
        ORDER BY sp.sp_name, service.service_name
    ");
    
    if (!$stmt) {
        throw new Exception("Prepare failed for service provider query: " . mysqli_error($conn));
    }
    
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    // Build HTML for PDF
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #000; padding: 8px; text-align: left; font-size: 10px; }
            th { background-color: #f2f2f2; font-weight: bold; font-size: 11px; }
            .header { background-color: #000; height: 5px; margin-bottom: 20px; }
            .info-box { padding: 15px; background-color: #fff; border: 1px solid #ddd; margin-bottom: 20px; }
            h2 { margin: 0 0 10px 0; }
            h3 { margin: 5px 0; }
            .description { font-size: 9px; word-wrap: break-word; line-height: 1.4; }
            .price { font-weight: bold; color: #2c5f2d; white-space: nowrap; }
        </style>
    </head>
    <body>
        <div class="header"></div>
        
        <div class="info-box">
            <h2>Service Provider Report</h2>
            <h3><strong>Category: ' . htmlspecialchars($category_name, ENT_QUOTES, 'UTF-8') . '</strong></h3>
            <p><strong>Generated:</strong> ' . date('d-m-Y H:i:s') . '</p>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">S.No.</th>
                    <th style="width: 17%;">SP Name</th>
                    <th style="width: 13%;">Service</th>
                    <th style="width: 15%;">Service Title</th>
                    <th style="width: 40%;">Description</th>
                    <th style="width: 10%;">Price</th>
                </tr>
            </thead>
            <tbody>';
    
    if (mysqli_num_rows($result) > 0) {
        $sno = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $sno++;
            
            // Full description without truncation
            $description = htmlspecialchars($row['description'], ENT_QUOTES, 'UTF-8');
            
            $html .= '<tr>
                <td style="text-align: center;">' . $sno . '</td>
                <td>' . htmlspecialchars($row['sp_name'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['service_name'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['service_title'], ENT_QUOTES, 'UTF-8') . '</td>
                <td class="description">' . $description . '</td>
                <td class="price">Rs. ' . number_format($row['price'], 2) . '</td>
            </tr>';
        }
    } else {
        $html .= '<tr>
            <td colspan="6" style="text-align:center; padding: 20px;">
                No service providers found in category: ' . htmlspecialchars($category_name, ENT_QUOTES, 'UTF-8') . '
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
    
    // Check if directory exists
    if (!is_dir($tempDir)) {
        throw new Exception("Temp directory does not exist. Please create: mkdir -p $tempDir && chmod 777 $tempDir");
    }
    
    // Generate PDF
    $mpdf = new \Mpdf\Mpdf([
        'tempDir' => $tempDir,
        'format' => 'A4-L', // Landscape format for better width
        'margin_top' => 10,
        'margin_bottom' => 10,
        'margin_left' => 10,
        'margin_right' => 10
    ]);
    
    $mpdf->WriteHTML($html);
    $filename = 'sp_category_report_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $category_name) . '_' . date('Y-m-d_His') . '.pdf';
    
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