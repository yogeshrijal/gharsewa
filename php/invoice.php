<?php
session_start();
require('../vendor1/autoload.php');
include '../db/dbconnect.php';

function sanitizeOutput($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function validateInteger($value, $fieldName) {
    if (!filter_var($value, FILTER_VALIDATE_INT) || $value <= 0) {
        error_log("Invalid $fieldName: " . var_export($value, true));
        die("Invalid input");
    }
    return (int)$value;
}

function getInvoiceCSS() {
    return '
    <style>
    * {
        border: 0;
        box-sizing: content-box;
        color: inherit;
        font-family: inherit;
        font-size: inherit;
        font-style: inherit;
        font-weight: inherit;
        line-height: inherit;
        list-style: none;
        margin: 0;
        padding: 0;
        text-decoration: none;
        vertical-align: top;
    }

    h1 { 
        font: bold 100% sans-serif; 
        letter-spacing: 0.5em; 
        text-align: center; 
        text-transform: uppercase; 
    }

    table { 
        font-size: 90%; 
        table-layout: fixed; 
        width: 100%; 
        border-collapse: separate; 
        border-spacing: 2px; 
    }
    
    th, td { 
        border-width: 1px; 
        padding: 0.5em; 
        position: relative; 
        text-align: left; 
        border-radius: 0.25em; 
        border-style: solid; 
    }
    
    th { background: #EEE; border-color: #BBB; }
    td { border-color: #DDD; }

    html { 
        font: 16px/1 Open Sans, sans-serif; 
        overflow: auto; 
        padding: 0.5in; 
        background: #999; 
        cursor: default; 
    }

    body { 
        box-sizing: border-box; 
        height: 11in; 
        margin: 0 auto; 
        overflow: hidden; 
        padding: 0.5in; 
        width: 8.5in; 
        background: #FFF; 
        border-radius: 1px; 
        box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5); 
    }

    header { margin: 0 0 3em; }
    header:after { clear: both; content: ""; display: table; }

    header h1 { 
        background: #000; 
        border-radius: 0.25em; 
        color: #FFF; 
        margin: 0 0 1em; 
        padding: 0.5em 0; 
    }
    
    header address { 
        float: left; 
        font-size: 90%; 
        font-style: normal; 
        line-height: 1.25; 
        margin: 0 1em 1em 0; 
    }
    
    header address p { margin: 0 0 0.25em; }
    header span, header img { display: block; float: right; }
    header span { 
        margin: 0 0 1em 1em; 
        max-height: 25%; 
        max-width: 60%; 
        position: relative; 
    }
    
    header img { max-height: 100%; max-width: 100%; }

    article, article address, table.meta, table.inventory { margin: 0 0 3em; }
    article:after { clear: both; content: ""; display: table; }
    article h1 { clip: rect(0 0 0 0); position: absolute; }

    article address { float: left; font-size: 125%; font-weight: bold; }

    table.meta, table.balance { float: right; width: 36%; }
    table.meta:after, table.balance:after { clear: both; content: ""; display: table; }

    table.meta th { width: 40%; }
    table.meta td { width: 60%; }

    table.inventory { clear: both; width: 100%; }
    table.inventory th { font-weight: bold; text-align: center; }

    table.inventory td:nth-child(1) { width: 10%; }
    table.inventory td:nth-child(2) { width: 38%; }
    table.inventory td:nth-child(3) { text-align: left; width: 12%; }
    table.inventory td:nth-child(4) { text-align: right; width: 12%; }
    table.inventory td:nth-child(5) { text-align: right; width: 12%; }
    table.inventory td:nth-child(6) { text-align: right; width: 12%; }

    table.balance th, table.balance td { width: 50%; }
    table.balance td { text-align: right; }

    @media print {
        * { -webkit-print-color-adjust: exact; }
        html { background: none; padding: 0; }
        body { box-shadow: none; margin: 0; }
        span:empty { display: none; }
    }

    @page { margin: 0; }
    </style>
    ';
}

/**
 * Create a writable temporary directory for mPDF
 */
function getWritableTempDir() {
    // Option 1: Use a custom temp directory within your application
    $customTempDir = __DIR__ . '/../temp/mpdf';
    
    if (!file_exists($customTempDir)) {
        if (!mkdir($customTempDir, 0755, true)) {
            error_log("Failed to create temp directory: " . $customTempDir);
            return false;
        }
    }
    
    // Verify it's writable
    if (!is_writable($customTempDir)) {
        error_log("Temp directory not writable: " . $customTempDir);
        return false;
    }
    
    return $customTempDir;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request method");
}

if (!isset($_POST['invoice']) || !isset($_POST['order_id'])) {
    die("Missing required parameters");
}

$order_id = validateInteger($_POST['order_id'], 'order_id');

$html = getInvoiceCSS();

$stmt = $conn->prepare("SELECT * FROM `order_master` WHERE `order_id` = ?");
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    die("Database error");
}

$stmt->bind_param("i", $order_id);
if (!$stmt->execute()) {
    error_log("Execute failed: " . $stmt->error);
    die("Query error");
}

$result1 = $stmt->get_result();

if ($result1->num_rows === 0) {
    die("Invoice not found or access denied");
}

$orderData = $result1->fetch_assoc();
$stmt->close();

$full_name = sanitizeOutput($orderData['full_name']);
$delivery_address = sanitizeOutput($orderData['address']);
$customer_phone = sanitizeOutput($orderData['phone']);
$pay_mode = sanitizeOutput($orderData['pay_mode']);
$total = number_format((float)$orderData['total'], 2);
$order_date = $orderData['order_date'];
$due_date = $orderData['due_date'];
$estimated_date = date('j F, Y g:i A', strtotime($due_date));
$real_order_date = date('j F, Y', strtotime($order_date));

$logo_path = __DIR__ . '/../img/black-logo.jpg';
$logo_data = '';


$html .= '
<div style="padding:70px;">
    ' . $logo_data . '<br><br>

    <header>
        <h1>Invoice</h1>
        <address>
            <h4 style="text-transform: uppercase;">' . $full_name . '</h4>
            <h4>' . $delivery_address . '<br></h4>
            <h4>' . $customer_phone . '</h4>
        </address>
    </header>

    <article>
        <table class="meta">
            <tr>
                <th><span>Invoice #</span></th>
                <td><span>' . $order_id . '</span></td>
            </tr>
            <tr>
                <th><span>Order Date</span></th>
                <td><span>' . $real_order_date . '</span></td>
            </tr>
            <tr>
                <th><span>Delivery Date</span></th>
                <td><span>' . $estimated_date . '</span></td>
            </tr>
        </table>

        <table class="inventory">
            <thead>
                <tr>
                    <th><span>Sno.</span></th>
                    <th><span>Service</span></th>
                    <th><span>Service Provider</span></th>
                    <th><span>Rate</span></th>
                    <th><span>Quantity</span></th>
                    <th><span>Price</span></th>
                </tr>
            </thead>
            <tbody>';

$stmt2 = $conn->prepare("
    SELECT 
        uo.service_title, 
        uo.price, 
        uo.qty, 
        uo.status, 
        uo.sp_id,
        sp.sp_name,
        sp.phone as sp_phone
    FROM `user_order` uo
    LEFT JOIN `sp` sp ON uo.sp_id = sp.sp_id
    WHERE uo.order_id = ?
");

if (!$stmt2) {
    error_log("Prepare failed for user_order: " . $conn->error);
    die("Database error");
}

$stmt2->bind_param("i", $order_id);
if (!$stmt2->execute()) {
    error_log("Execute failed for user_order: " . $stmt2->error);
    die("Query error");
}

$result2 = $stmt2->get_result();
$sno = 0;

while ($row2 = $result2->fetch_assoc()) {
    $sno++;
    $service_title = sanitizeOutput($row2['service_title']);
    $price = number_format((float)$row2['price'], 2);
    $qty = (int)$row2['qty'];
    $sp_name = sanitizeOutput($row2['sp_name'] ?? 'N/A');
    $line_total = number_format($qty * (float)$row2['price'], 2);
    
    $html .= '
                <tr>
                    <td><span>' . $sno . '</span></td>
                    <td><span>' . $service_title . '</span></td>
                    <td><span>' . $sp_name . '</span></td>
                    <td><span data-prefix>Rs </span><span>' . $price . '</span></td>
                    <td><span>' . $qty . '</span></td>
                    <td><span data-prefix>Rs </span><span>' . $line_total . '</span></td>
                </tr>';
}

$stmt2->close();

$html .= '
            </tbody>
        </table>
        
        <table class="balance">
            <tr>
                <th><span>Total</span></th>
                <td><span data-prefix>Rs </span><span>' . $total . '</span></td>
            </tr>
            <tr>
                <th><span>Payment mode</span></th>
                <td><span>' . $pay_mode . '</span></td>
            </tr>
            <tr>
                <th><span>Amount Paid</span></th>
                <td><span data-prefix>Rs </span><span>' . $total . '</span></td>
            </tr>
        </table>
    </article>
</div>';

try {
    // Get a writable temp directory
    $tempDir = getWritableTempDir();
    
    if ($tempDir === false) {
        throw new Exception("Unable to create writable temporary directory");
    }
    
    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 0,
        'margin_right' => 0,
        'margin_top' => 0,
        'margin_bottom' => 0,
        'tempDir' => $tempDir
    ]);
    
    $mpdf->WriteHTML($html);
    $file = 'invoice_' . $order_id . '_' . time() . '.pdf';
    $mpdf->output($file, 'I');
    
} catch (\Mpdf\MpdfException $e) {
    error_log("PDF generation failed: " . $e->getMessage());
    echo "Error generating PDF: " . $e->getMessage();
    die();
} catch (Exception $e) {
    error_log("Unexpected error: " . $e->getMessage());
    echo "Unexpected error: " . $e->getMessage();
    die();
}
?>