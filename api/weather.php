<?php
/**
 * WEB SERVICE: Weather API Endpoint (WeatherAPI.com)
 * 
 * KONSEP WEB SERVICE:
 * File ini berfungsi sebagai perantara (middleware) antara client (JavaScript) dan 
 * WeatherAPI.com eksternal. Kenapa perlu perantara?
 * 1. KEAMANAN: API key tidak boleh di-expose di client-side (bisa dicuri)
 * 2. VALIDASI: Input dari user harus divalidasi di server sebelum dikirim ke API eksternal
 * 3. CORS HANDLING: Browser memblokir direct request ke domain lain (same-origin policy)
 * 4. DATA PROCESSING: Server bisa filter/transform data sebelum dikirim ke client
 * 
 * CARA KERJA:
 * Client (AJAX) → weather.php (validasi + fetch API) → WeatherAPI.com → weather.php → Client (JSON)
 * 
 * API DOCUMENTATION:
 * Base URL: http://api.weatherapi.com/v1
 * Current: /current.json?key={key}&q={location}
 * Forecast: /forecast.json?key={key}&q={location}&days={days}
 */

require_once '../config.php';

// CORS HEADERS: Izinkan request dari origin tertentu (security measure)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Content-Type: application/json; charset=UTF-8");

// VALIDASI INPUT: Sanitasi data dari client untuk mencegah injection attacks
$city = isset($_GET['city']) ? trim($_GET['city']) : '';
$units = isset($_GET['units']) ? $_GET['units'] : 'metric';

// Validasi minimal 2 karakter untuk nama kota
if (strlen($city) < 2) {
    http_response_code(400); // Bad Request
    echo json_encode([
        'error' => 'Invalid city name. Minimum 2 characters required.',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// FUNGSI HELPER: Fetch data dari API eksternal menggunakan cURL
function fetchWeatherData($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'data' => $response,
        'code' => $httpCode,
        'error' => $error
    ];
}

// BUILD URL untuk Forecast API (sudah include current weather)
// WeatherAPI.com Forecast API return current + forecast dalam 1 call
// Dokumentasi: https://www.weatherapi.com/docs/#apis-forecast
$forecastUrl = sprintf(
    "%s/forecast.json?key=%s&q=%s&days=5&aqi=no&alerts=no",
    WEATHERAPI_BASE_URL,
    WEATHERAPI_KEY,
    urlencode($city)
);

// FETCH WEATHER DATA (current + forecast)
$weatherData = fetchWeatherData($forecastUrl);

// ERROR HANDLING: Check cURL errors terlebih dahulu
if ($weatherData['error']) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Connection error: ' . $weatherData['error'],
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// ERROR HANDLING: Jika kota tidak ditemukan atau API error
if ($weatherData['code'] !== 200) {
    $errorData = json_decode($weatherData['data'], true);
    http_response_code($weatherData['code']);
    echo json_encode([
        'error' => $errorData['error']['message'] ?? 'Failed to fetch weather data',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
}

// Parse JSON response dari WeatherAPI.com
$apiResponse = json_decode($weatherData['data'], true);

// TRANSFORM DATA: Convert WeatherAPI.com format ke format yang diharapkan client
// Client mengharapkan format mirip OpenWeatherMap untuk backward compatibility
$response = [
    'current' => [
        'name' => $apiResponse['location']['name'],
        'sys' => [
            'country' => $apiResponse['location']['country']
        ],
        'main' => [
            'temp' => $units === 'imperial' ? $apiResponse['current']['temp_f'] : $apiResponse['current']['temp_c'],
            'feels_like' => $units === 'imperial' ? $apiResponse['current']['feelslike_f'] : $apiResponse['current']['feelslike_c'],
            'humidity' => $apiResponse['current']['humidity'],
            'pressure' => $apiResponse['current']['pressure_mb']
        ],
        'wind' => [
            'speed' => $units === 'imperial' ? $apiResponse['current']['wind_mph'] : $apiResponse['current']['wind_kph'] / 3.6 // convert kph to m/s
        ],
        'weather' => [
            [
                'description' => $apiResponse['current']['condition']['text'],
                'icon' => $apiResponse['current']['condition']['icon'] // Full icon URL dari WeatherAPI
            ]
        ]
    ],
    'forecast' => [
        'list' => []
    ],
    'timestamp' => date('Y-m-d H:i:s')
];

// TRANSFORM FORECAST DATA: Convert ke format array dengan hourly data
// Client mengharapkan array dengan data per 3 jam (seperti OpenWeatherMap 5-day forecast)
foreach ($apiResponse['forecast']['forecastday'] as $day) {
    foreach ($day['hour'] as $hour) {
        // Ambil setiap 3 jam saja (0, 3, 6, 9, 12, 15, 18, 21) untuk mirip OpenWeatherMap
        $hourTime = (int)date('G', strtotime($hour['time']));
        if ($hourTime % 3 === 0) {
            $response['forecast']['list'][] = [
                'dt' => strtotime($hour['time']),
                'main' => [
                    'temp' => $units === 'imperial' ? $hour['temp_f'] : $hour['temp_c'],
                    'feels_like' => $units === 'imperial' ? $hour['feelslike_f'] : $hour['feelslike_c'],
                    'humidity' => $hour['humidity'],
                    'pressure' => $hour['pressure_mb']
                ],
                'weather' => [
                    [
                        'description' => $hour['condition']['text'],
                        'icon' => $hour['condition']['icon'] // Full icon URL dari WeatherAPI
                    ]
                ],
                'wind' => [
                    'speed' => $units === 'imperial' ? $hour['wind_mph'] : $hour['wind_kph'] / 3.6
                ]
            ];
        }
    }
}

// SUCCESS RESPONSE
http_response_code(200);
echo json_encode($response);
?>
