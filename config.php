<?php
// SECURITY: API Key disimpan di sisi server, tidak boleh di-expose ke client (JS/HTML)
// Ini adalah praktik keamanan standar untuk melindungi kredensial API

// WEATHERAPI.COM API KEY
// Sign up di: https://www.weatherapi.com/signup.aspx
// Free plan: 1 million calls/month
define('WEATHERAPI_KEY', 'fa7abcb07de74c2794e15205252911');

// Base URL untuk WeatherAPI.com
define('WEATHERAPI_BASE_URL', 'http://api.weatherapi.com/v1');

// Error reporting untuk development (matikan di production)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Jangan tampilkan error di output JSON

// Timezone untuk timestamp
date_default_timezone_set('Asia/Jakarta');
?>
