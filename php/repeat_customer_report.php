<?php
// IMPORTANT: No output before this point
ob_start(); // Start output buffering

session_start();
require('../vendor1/autoload.php');
include '../db/dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

if (!isset($_POST['repeat_customer_report'])) {
    die("Required parameters missing");
}

try {
    if (!$conn) {
        throw new Exception("Database connection failed: " . mysqli_connect_error());
    }
    
    // Fetch repeat customers using prepared statement with JOIN for order count
    $stmt = mysqli_prepare($conn, "
        SELECT 
            c.customer_id,
            c.first_name,
            c.last_name,
            c.email,
            c.phone,
            c.address,
            c.pincode,
            COUNT(o.order_id) as order_count
        FROM customer c
        INNER JOIN order_master o ON c.customer_id = o.customer_id
        GROUP BY c.customer_id, c.first_name, c.last_name, c.email, c.phone, c.address, c.pincode
        HAVING COUNT(o.order_id) > 1
        ORDER BY order_count DESC, c.first_name
    ");
    
    if (!$stmt) {
        throw new Exception("Prepare failed for repeat customer query: " . mysqli_error($conn));
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $total_repeat_customers = mysqli_num_rows($result);
    
    // Build HTML for PDF
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th, td { border: 1px solid #000; padding: 8px; text-align: left; font-size: 11px; }
            th { background-color: #f2f2f2; font-weight: bold; }
            .header { background-color: #000; height: 5px; margin-bottom: 20px; }
            .info-box { padding: 15px; background-color: #fff; border: 1px solid #ddd; margin-bottom: 20px; }
            h2 { margin: 0 0 10px 0; }
            h3 { margin: 5px 0; }
            .summary { background-color: #f9f9f9; padding: 10px; border-left: 4px solid #2c5f2d; margin-bottom: 15px; }
            .order-count { font-weight: bold; color: #2c5f2d; text-align: center; }
        </style>
    </head>
    <body>
        <div class="header"></div>
        
        <div class="info-box">
            <h2>Repeat Customer Report</h2>
            <p><strong>Generated:</strong> ' . date('d-m-Y H:i:s') . '</p>
        </div>
        
        <div class="summary">
            <strong>Total Repeat Customers:</strong> ' . $total_repeat_customers . '
        </div>
        
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">S.No.</th>
                    <th style="width: 20%;">Customer Name</th>
                    <th style="width: 20%;">Email</th>
                    <th style="width: 12%;">Phone</th>
                    <th style="width: 28%;">Address</th>
                    <th style="width: 8%;">Pincode</th>
                    <th style="width: 7%;">Orders</th>
                </tr>
            </thead>
            <tbody>';
    
    if ($total_repeat_customers > 0) {
        $sno = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $sno++;
            
            $html .= '<tr>
                <td style="text-align: center;">' . $sno . '</td>
                <td>' . htmlspecialchars($row['first_name'] . ' ' . $row['last_name'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8') . '</td>
                <td>' . htmlspecialchars($row['address'], ENT_QUOTES, 'UTF-8') . '</td>
                <td style="text-align: center;">' . htmlspecialchars($row['pincode'], ENT_QUOTES, 'UTF-8') . '</td>
                <td class="order-count">' . $row['order_count'] . '</td>
            </tr>';
        }
    } else {
        $html .= '<tr>
            <td colspan="7" style="text-align:center; padding: 20px;">
                No repeat customers found.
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
        'format' => 'A4',
        'margin_top' => 10,
        'margin_bottom' => 10,
        'margin_left' => 10,
        'margin_right' => 10
    ]);
    
    $mpdf->WriteHTML($html);
    $filename = 'repeat_customer_report_' . date('Y-m-d_His') . '.pdf';
    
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