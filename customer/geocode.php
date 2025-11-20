<?php
// geocode.php - Fixed version with detailed address names
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Debug info
$debug = [
    'php_version' => phpversion(),
    'timestamp' => date('Y-m-d H:i:s')
];

// Check if coordinates are received
if (!isset($_GET['lat']) || !isset($_GET['lon'])) {
    echo json_encode([
        'success' => false,
        'error' => 'Missing coordinates',
        'received_params' => $_GET
    ]);
    exit;
}

$lat = floatval($_GET['lat']);
$lon = floatval($_GET['lon']);

// Check if file_get_contents is allowed
if (!ini_get('allow_url_fopen')) {
    echo json_encode([
        'success' => false,
        'error' => 'allow_url_fopen is disabled on this server',
        'solution' => 'Contact hosting provider to enable allow_url_fopen'
    ]);
    exit;
}

// Fetch from Nominatim API
$url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$lat}&lon={$lon}&zoom=18&addressdetails=1";

$options = [
    'http' => [
        'method' => 'GET',
        'header' => "User-Agent: ServiceBookingApp/1.0\r\n" .
                   "Accept-Language: en\r\n" .
                   "Accept: application/json\r\n",
        'timeout' => 10
    ]
];

$context = stream_context_create($options);
$response = @file_get_contents($url, false, $context);

if ($response === false) {
    $error = error_get_last();
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch from Nominatim API',
        'error_details' => $error['message'] ?? 'Unknown error'
    ]);
    exit;
}

$data = json_decode($response, true);

if (!$data) {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid JSON response from API',
        'raw_response' => substr($response, 0, 500)
    ]);
    exit;
}

// Format the address with detailed names
if (isset($data['address'])) {
    $addr = $data['address'];
    $parts = [];
    
    // CHANGED: Build detailed address with street name first
    // Priority order: road > street > avenue > path > footway
    $street = $addr['road'] ?? $addr['street'] ?? $addr['avenue'] ?? $addr['path'] ?? $addr['footway'] ?? '';
    
    if (!empty($street)) {
        // Add house number if available, otherwise just street name
        if (!empty($addr['house_number'])) {
            $parts[] = $addr['house_number'] . ' ' . $street;
        } else {
            $parts[] = $street;
        }
    }
    
    // Add neighbourhood/suburb
    if (!empty($addr['neighbourhood'])) {
        $parts[] = $addr['neighbourhood'];
    } elseif (!empty($addr['suburb'])) {
        $parts[] = $addr['suburb'];
    } elseif (!empty($addr['hamlet'])) {
        $parts[] = $addr['hamlet'];
    }
    
    // Add city/town/village
    if (!empty($addr['city'])) {
        $parts[] = $addr['city'];
    } elseif (!empty($addr['town'])) {
        $parts[] = $addr['town'];
    } elseif (!empty($addr['village'])) {
        $parts[] = $addr['village'];
    } elseif (!empty($addr['municipality'])) {
        $parts[] = $addr['municipality'];
    }
    
    // Add state/province
    if (!empty($addr['state'])) {
        $parts[] = $addr['state'];
    } elseif (!empty($addr['province'])) {
        $parts[] = $addr['province'];
    } elseif (!empty($addr['state_district'])) {
        $parts[] = $addr['state_district'];
    }
    
    // Add country
    if (!empty($addr['country'])) {
        $parts[] = $addr['country'];
    }
    
    // Add postcode if available
    if (!empty($addr['postcode'])) {
        $parts[] = $addr['postcode'];
    }
    
    $formatted = implode(', ', array_filter($parts));
    
    // Fallback to display_name if address is empty
    if (empty($formatted) && isset($data['display_name'])) {
        $formatted = $data['display_name'];
    }
    
    echo json_encode([
        'success' => true,
        'address' => $formatted,
        'street_name' => $street,
        'house_number' => $addr['house_number'] ?? '',
        'neighbourhood' => $addr['neighbourhood'] ?? $addr['suburb'] ?? '',
        'city' => $addr['city'] ?? $addr['town'] ?? $addr['village'] ?? '',
        'state' => $addr['state'] ?? $addr['province'] ?? '',
        'country' => $addr['country'] ?? '',
        'postcode' => $addr['postcode'] ?? '',
        'api_used' => 'Nominatim'
    ], JSON_PRETTY_PRINT);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'No address data in API response',
        'raw_data' => $data
    ]);
}
?>