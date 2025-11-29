<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Cuaca</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <h1><i class="fas fa-cloud-sun"></i> Dashboard Cuaca</h1>
            </div>
            
            <div class="controls">
                <button id="toggleUnits" class="btn btn-secondary">
                    <i class="fas fa-thermometer-half"></i> °C
                </button>
                <button id="toggleTheme" class="btn btn-secondary">
                    <i class="fas fa-moon"></i> Dark Mode
                </button>
                <button id="addFavorite" class="btn btn-primary">
                    <i class="fas fa-star"></i> Tambah Favorit
                </button>
                <button id="refreshWeather" class="btn btn-secondary">
                    <i class="fas fa-sync-alt"></i> Muat Ulang
                </button>
            </div>
        </div>
    </header>
    
    <div class="container">
        <aside class="sidebar">
            <h3><i class="fas fa-map-marker-alt"></i> Akses Cepat</h3>
            <ul class="favorites-list quick-access-list">
                <li class="favorite-item" onclick="fetchWeather('Jakarta')">
                    <span>Jakarta</span>
                    <i class="fas fa-chevron-right"></i>
                </li>
                <li class="favorite-item" onclick="fetchWeather('Bandarlampung')">
                    <span>Bandarlampung</span>
                    <i class="fas fa-chevron-right"></i>
                </li>
                <li class="favorite-item" onclick="fetchWeather('Palembang')">
                    <span>Palembang</span>
                    <i class="fas fa-chevron-right"></i>
                </li>
            </ul>
            
            <div style="margin: 1.5rem 0; border-top: 2px solid var(--border-color);"></div>
            
            <h3><i class="fas fa-heart"></i> Favorit</h3>
            <ul id="favoritesList" class="favorites-list">
                <div class="empty-favorites">Belum ada favorit</div>
            </ul>
        </aside>
        
        <main class="main-content">
            <div class="search-container">
                <input 
                    type="text" 
                    id="citySearch" 
                    placeholder="Cari kota... (contoh: Jakarta, Bandung, Surabaya)"
                    autocomplete="off"
                >
                <div id="autocompleteDropdown" class="autocomplete-dropdown"></div>
            </div>
            
            <div id="loading" class="loading">
                <div class="spinner"></div>
            </div>
            
            <div id="emptyState" class="empty-state">
                <i class="fas fa-search-location"></i>
                <h3>Cari kota</h3>
                <p>Masukkan nama kota untuk mendapatkan informasi cuaca</p>
            </div>
            
            <div id="weatherDisplay" class="weather-display">
                <div class="current-weather">
                    <div class="weather-header">
                        <div class="location-info">
                            <h2>
                                <i class="fas fa-map-marker-alt"></i>
                                <span id="cityName">-</span>, 
                                <span id="countryName">-</span>
                            </h2>
                        </div>
                        
                        <div class="weather-icon-main">
                            <img id="weatherIcon" src="" alt="Weather Icon">
                            <div>
                                <div id="temperature" class="temperature">-</div>
                                <div id="weatherDesc" class="weather-description">-</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="weather-details">
                        <div class="detail-item">
                            <i class="fas fa-temperature-high"></i>
                            <div class="detail-info">
                                <strong>Terasa Seperti</strong>
                                <span id="feelsLike">-</span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-tint"></i>
                            <div class="detail-info">
                                <strong>Kelembaban</strong>
                                <span id="humidity">-</span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-wind"></i>
                            <div class="detail-info">
                                <strong>Kecepatan Angin</strong>
                                <span id="windSpeed">-</span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-compress-arrows-alt"></i>
                            <div class="detail-info">
                                <strong>Tekanan</strong>
                                <span id="pressure">-</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="forecast-section">
                    <h3><i class="fas fa-calendar-alt"></i> Prakiraan 5 Hari</h3>
                    <div id="forecastContainer" class="forecast-container"></div>
                </div>
                
                <div class="update-info">
                    <i class="fas fa-clock"></i>
                    <span id="lastUpdate">-</span>
                </div>
            </div>
        </main>
    </div>
    
    <footer>
        <div class="footer-container">
            <p>&copy; 2025 Dashboard Cuaca. Laboratorium Teknik Komputer (Sulthon).</p>
            <p>Dibuat dengan </i> menggunakan AJAX & Web Service</p>
        </div>
    </footer>
    
    <div id="toast" class="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage"></span>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>
