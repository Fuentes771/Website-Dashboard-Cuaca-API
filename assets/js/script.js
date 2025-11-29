const AppState = {
    currentCity: null,
    units: 'metric',
    theme: 'light',
    favorites: [],
    lastUpdate: null,
    autoRefreshInterval: null
};
document.addEventListener('DOMContentLoaded', () => {
    loadPreferences();
    setupEventListeners();
    loadFavorites();
    applyTheme();
    
    if (AppState.currentCity) {
        fetchWeather(AppState.currentCity);
    } else {
        fetchWeather('Jakarta');
    }
});

function loadPreferences() {
    const savedUnits = localStorage.getItem('weatherUnits');
    const savedTheme = localStorage.getItem('weatherTheme');
    const savedCity = localStorage.getItem('lastCity');
    
    if (savedUnits) AppState.units = savedUnits;
    if (savedTheme) AppState.theme = savedTheme;
    if (savedCity) AppState.currentCity = savedCity;
}

function savePreference(key, value) {
    localStorage.setItem(key, value);
}

function setupEventListeners() {
    const citySearch = document.getElementById('citySearch');
    const toggleUnits = document.getElementById('toggleUnits');
    const toggleTheme = document.getElementById('toggleTheme');
    const addFavorite = document.getElementById('addFavorite');
    const refreshWeather = document.getElementById('refreshWeather');
    
    let debounceTimer;
    citySearch.addEventListener('input', (e) => {
        clearTimeout(debounceTimer);
        const query = e.target.value.trim();
        
        if (query.length < 2) {
            hideAutocomplete();
            return;
        }
        
        debounceTimer = setTimeout(() => {
            fetchCities(query);
        }, 300);
    });
    
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.search-container')) {
            hideAutocomplete();
        }
    });
    
    toggleUnits.addEventListener('click', () => {
        AppState.units = AppState.units === 'metric' ? 'imperial' : 'metric';
        savePreference('weatherUnits', AppState.units);
        toggleUnits.textContent = AppState.units === 'metric' ? '°C' : '°F';
        
        if (AppState.currentCity) {
            fetchWeather(AppState.currentCity);
        }
    });
    
    toggleTheme.addEventListener('click', () => {
        AppState.theme = AppState.theme === 'light' ? 'dark' : 'light';
        savePreference('weatherTheme', AppState.theme);
        applyTheme();
    });
    
    addFavorite.addEventListener('click', () => {
        if (AppState.currentCity) {
            addToFavorites(AppState.currentCity);
        }
    });
    
    refreshWeather.addEventListener('click', () => {
        if (AppState.currentCity) {
            refreshWeather.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Memuat ulang...';
            refreshWeather.disabled = true;
            
            fetchWeather(AppState.currentCity).then(() => {
                setTimeout(() => {
                    refreshWeather.innerHTML = '<i class="fas fa-sync-alt"></i> Muat Ulang';
                    refreshWeather.disabled = false;
                }, 1000);
            });
        } else {
            showNotification('Silakan pilih kota terlebih dahulu', 'error');
        }
    });
}

async function fetchCities(query) {
    try {
        const response = await fetch(`api/cities.php?query=${encodeURIComponent(query)}`);
        
        if (!response.ok) {
            throw new Error('Failed to fetch cities');
        }
        
        const cities = await response.json();
        displayAutocomplete(cities);
        
    } catch (error) {
        console.error('Error fetching cities:', error);
        showNotification('Gagal memuat saran kota', 'error');
    }
}

function displayAutocomplete(cities) {
    const dropdown = document.getElementById('autocompleteDropdown');
    
    if (cities.length === 0) {
        hideAutocomplete();
        return;
    }
    
    dropdown.innerHTML = cities.map(city => `
        <div class="autocomplete-item" onclick="selectCity('${city}')">${city}</div>
    `).join('');
    
    dropdown.classList.add('show');
}

function hideAutocomplete() {
    const dropdown = document.getElementById('autocompleteDropdown');
    dropdown.classList.remove('show');
}

function selectCity(city) {
    const cityName = city.split(',')[0].trim();
    document.getElementById('citySearch').value = cityName;
    hideAutocomplete();
    fetchWeather(cityName);
}

async function fetchWeather(city) {
    try {
        showLoading();
        const url = `api/weather.php?city=${encodeURIComponent(city)}&units=${AppState.units}`;
        const response = await fetch(url);
        
        if (!response.ok) {
            const errorData = await response.json();
            throw new Error(errorData.error || 'City not found');
        }
        
        const data = await response.json();
        AppState.currentCity = city;
        AppState.lastUpdate = data.timestamp;
        savePreference('lastCity', city);
        displayWeather(data);
        setupAutoRefresh();
        hideLoading();
        showNotification(`Data cuaca untuk ${city} berhasil dimuat`, 'success');
        
    } catch (error) {
        console.error('Error fetching weather:', error);
        hideLoading();
        showNotification(error.message || 'Gagal memuat data cuaca', 'error');
    }
}

function displayWeather(data) {
    const weatherDisplay = document.getElementById('weatherDisplay');
    const current = data.current;
    const forecast = data.forecast;
    const tempSymbol = AppState.units === 'metric' ? '°C' : '°F';
    const speedUnit = AppState.units === 'metric' ? 'm/s' : 'mph';
    
    document.getElementById('cityName').textContent = current.name;
    document.getElementById('countryName').textContent = current.sys.country;
    document.getElementById('temperature').textContent = Math.round(current.main.temp) + tempSymbol;
    document.getElementById('weatherDesc').textContent = current.weather[0].description;
    
    let iconUrl = current.weather[0].icon;
    if (iconUrl.startsWith('//')) {
        iconUrl = 'https:' + iconUrl;
    }
    document.getElementById('weatherIcon').src = iconUrl;
    document.getElementById('weatherIcon').alt = current.weather[0].description;
    
    document.getElementById('feelsLike').textContent = Math.round(current.main.feels_like) + tempSymbol;
    document.getElementById('humidity').textContent = current.main.humidity + '%';
    document.getElementById('windSpeed').textContent = current.wind.speed + ' ' + speedUnit;
    document.getElementById('pressure').textContent = current.main.pressure + ' hPa';
    
    displayForecast(forecast.list, tempSymbol);
    document.getElementById('lastUpdate').textContent = `Terakhir diperbarui: ${data.timestamp}`;
    weatherDisplay.classList.add('show');
}

function displayForecast(forecastList, tempSymbol) {
    const forecastContainer = document.getElementById('forecastContainer');
    
    const dailyForecasts = forecastList.filter(item => {
        const hour = new Date(item.dt * 1000).getHours();
        return hour === 12;
    }).slice(0, 5);
    
    forecastContainer.innerHTML = dailyForecasts.map(item => {
        const date = new Date(item.dt * 1000);
        const dayName = date.toLocaleDateString('id-ID', { weekday: 'short' });
        const dateStr = date.toLocaleDateString('id-ID', { month: 'short', day: 'numeric' });
        
        const iconUrl = item.weather[0].icon.startsWith('//') ? 'https:' + item.weather[0].icon : item.weather[0].icon;
        
        return `
            <div class="forecast-card">
                <div class="forecast-date">${dayName}, ${dateStr}</div>
                <img src="${iconUrl}" 
                     alt="${item.weather[0].description}">
                <div class="forecast-temp">${Math.round(item.main.temp)}${tempSymbol}</div>
                <div class="forecast-desc">${item.weather[0].description}</div>
            </div>
        `;
    }).join('');
}

function setupAutoRefresh() {
    if (AppState.autoRefreshInterval) {
        clearInterval(AppState.autoRefreshInterval);
    }
    
    AppState.autoRefreshInterval = setInterval(() => {
        if (AppState.currentCity) {
            fetchWeather(AppState.currentCity);
        }
    }, 300000);
}

function loadFavorites() {
    const savedFavorites = localStorage.getItem('weatherFavorites');
    if (savedFavorites) {
        AppState.favorites = JSON.parse(savedFavorites);
        displayFavorites();
    }
}

function addToFavorites(city) {
    if (AppState.favorites.includes(city)) {
        showNotification(`${city} sudah ada di favorit`, 'error');
        return;
    }
    
    AppState.favorites.push(city);
    localStorage.setItem('weatherFavorites', JSON.stringify(AppState.favorites));
    displayFavorites();
    showNotification(`${city} ditambahkan ke favorit`, 'success');
}

function removeFromFavorites(city) {
    AppState.favorites = AppState.favorites.filter(fav => fav !== city);
    localStorage.setItem('weatherFavorites', JSON.stringify(AppState.favorites));
    displayFavorites();
    showNotification(`${city} dihapus dari favorit`, 'success');
}

function displayFavorites() {
    const favoritesList = document.getElementById('favoritesList');
    
    if (AppState.favorites.length === 0) {
        favoritesList.innerHTML = '<div class="empty-favorites">Belum ada favorit</div>';
        return;
    }
    
    favoritesList.innerHTML = AppState.favorites.map(city => `
        <li class="favorite-item" onclick="fetchWeather('${city}')">
            <span>${city}</span>
            <span class="remove-favorite" onclick="event.stopPropagation(); removeFromFavorites('${city}')">×</span>
        </li>
    `).join('');
}

function applyTheme() {
    if (AppState.theme === 'dark') {
        document.body.classList.add('dark-theme');
        document.getElementById('toggleTheme').innerHTML = '<i class="fas fa-sun"></i> Light Mode';
    } else {
        document.body.classList.remove('dark-theme');
        document.getElementById('toggleTheme').innerHTML = '<i class="fas fa-moon"></i> Dark Mode';
    }
}

function showLoading() {
    document.getElementById('loading').classList.add('show');
    document.getElementById('weatherDisplay').classList.remove('show');
    
    const emptyState = document.getElementById('emptyState');
    if (emptyState) {
        emptyState.style.display = 'none';
    }
}

function hideLoading() {
    document.getElementById('loading').classList.remove('show');
}

function showNotification(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    const toastIcon = toast.querySelector('i');
    
    toastMessage.textContent = message;
    toast.className = `toast ${type} show`;
    
    if (type === 'success') {
        toastIcon.className = 'fas fa-check-circle';
    } else {
        toastIcon.className = 'fas fa-exclamation-circle';
    }
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

window.selectCity = selectCity;
window.fetchWeather = fetchWeather;
window.removeFromFavorites = removeFromFavorites;
