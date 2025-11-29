<?php
/**
 * WEB SERVICE: Cities Autocomplete API Endpoint (WeatherAPI.com)
 * 
 * KONSEP AUTOCOMPLETE dengan AJAX:
 * Saat user mengetik di search box, JavaScript akan mengirim request AJAX ke endpoint ini
 * setiap 300ms (debouncing) untuk mendapatkan saran nama kota yang cocok.
 * 
 * CARA KERJA:
 * 1. Client ketik "jak" → AJAX request ke cities.php?query=jak
 * 2. cities.php fetch ke WeatherAPI.com Search API
 * 3. API return data mentah (name, region, country, lat, lon, etc)
 * 4. cities.php transform ke format sederhana ["Jakarta, Indonesia", "Jacksonville, United States"]
 * 5. Client terima JSON array → tampilkan sebagai dropdown
 * 
 * KEUNTUNGAN WEB SERVICE di sisi server:
 * - API key tetap aman
 * - Data bisa di-filter/transform sebelum dikirim ke client (bandwidth efficient)
 * - Bisa tambah caching untuk mengurangi API calls
 * 
 * API DOCUMENTATION:
 * Search API: http://api.weatherapi.com/v1/search.json?key={key}&q={query}
 */

require_once '../config.php';

// CORS HEADERS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Content-Type: application/json; charset=UTF-8");

// VALIDASI INPUT
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

// Validasi minimal 2 karakter untuk efisiensi (hindari request sia-sia)
if (strlen($query) < 2) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Query too short. Minimum 2 characters required.'
    ]);
    exit;
}

// SEARCH API: Digunakan untuk autocomplete/search location
// Dokumentasi: https://www.weatherapi.com/docs/#apis-search-autocomplete-api
$searchUrl = sprintf(
    "%s/search.json?key=%s&q=%s",
    WEATHERAPI_BASE_URL,
    WEATHERAPI_KEY,
    urlencode($query)
);

// FETCH DATA menggunakan cURL untuk konsistensi dan error handling yang lebih baik
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $searchUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_TIMEOUT, 5);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

// ERROR HANDLING: Check cURL errors
if ($curlError) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Connection error: ' . $curlError
    ]);
    exit;
}

// ERROR HANDLING: Jika API gagal
if ($httpCode !== 200 || $response === false) {
    $errorData = json_decode($response, true);
    http_response_code($httpCode);
    echo json_encode([
        'error' => $errorData['error']['message'] ?? 'Failed to fetch cities data'
    ]);
    exit;
}

$locations = json_decode($response, true);

// Validasi response JSON
if (!is_array($locations)) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Invalid response from search API'
    ]);
    exit;
}

// DATA TRANSFORMATION: Convert raw API response ke format sederhana
// WeatherAPI.com response: [{"id":123,"name":"Jakarta","region":"Jakarta","country":"Indonesia","lat":-6.21,"lon":106.85}]
// Transformed: ["Jakarta, Indonesia"]
$simpleCities = array_map(function($location) {
    // Format: "Nama Kota, Negara"
    // Jika ada region dan berbeda dari name, tambahkan: "City (Region), Country"
    if (!empty($location['region']) && $location['region'] !== $location['name']) {
        return $location['name'] . ' (' . $location['region'] . '), ' . $location['country'];
    }
    return $location['name'] . ', ' . $location['country'];
}, $locations);

// RESPONSE JSON: Array sederhana untuk autocomplete
http_response_code(200);
echo json_encode($simpleCities);
?>
