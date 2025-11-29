# ☁️ Dashboard Cuaca - AJAX & Web Service

Aplikasi web dashboard cuaca interaktif yang dibangun menggunakan **AJAX**, **PHP Web Service**, dan **RESTful API**. Proyek ini dibuat untuk memenuhi tugas akhir **Praktikum Pemrograman Web Judul 6** dengan fokus pada AJAX, Web Service, Asynchronous Programming, dan integrasi API eksternal.

Website ini menggunakan **JavaScript (Fetch API)**, **PHP (Backend/Web Service)**, **CSS**, **HTML**, dan **WeatherAPI.com** sebagai sumber data cuaca real-time.

---

## ✨ Fitur Utama

### 🌤️ Data Cuaca Real-Time
- **Cuaca Terkini**: Suhu, deskripsi cuaca, ikon cuaca dari API
- **Detail Lengkap**: Terasa seperti, kelembaban, kecepatan angin, tekanan udara
- **Prakiraan 5 Hari**: Forecast cuaca untuk 5 hari ke depan
- **Auto-refresh**: Data diperbarui otomatis setiap 5 menit
- **Multi-unit**: Toggle Celsius (°C) ↔ Fahrenheit (°F)

### 🔍 Pencarian & Autocomplete
- **Real-time Search**: Cari kota dengan autocomplete suggestions
- **Debouncing**: Optimasi API calls dengan delay 300ms
- **Global Cities**: Support pencarian kota di seluruh dunia
- **Format Display**: Nama kota, negara, dan region

### ⭐ Sistem Favorit
- **Simpan Kota**: Tambahkan kota favorit ke sidebar
- **Quick Access**: Akses cepat Jakarta, Bandarlampung, Palembang
- **LocalStorage**: Data favorit tersimpan di browser
- **Hapus Favorit**: Remove kota dari daftar favorit

### 🎨 UI/UX Modern
- **Black & White Theme**: Desain elegan dan profesional
- **Dark/Light Mode**: Toggle tema gelap/terang
- **Responsive Design**: Optimal di desktop, tablet, dan mobile
- **Smooth Animations**: Transisi dan loading states yang halus
- **Toast Notifications**: Feedback visual untuk setiap aksi

### 🔒 Keamanan & Best Practices
- **API Key Protection**: API key disimpan di server (config.php)
- **Input Validation**: Validasi dan sanitasi di server-side
- **Error Handling**: Try-catch dan HTTP status codes
- **CORS Headers**: Control akses API dari origin tertentu

---

## 🖼️ Tampilan Website

### Akses Cepat (Quick Access)
![Akses Cepat](assets/screenshoots/akses-cepat.png)

### Fitur Search & Favorite
![Fitur Search & Favorite](assets/screenshoots/search-favorite.png)

---

## 🌐 Sumber Data API

### WeatherAPI.com
Website ini menggunakan **WeatherAPI.com** sebagai sumber data cuaca real-time.

**🔗 Link API:**
- Website: [https://www.weatherapi.com](https://www.weatherapi.com)
- Sign Up: [https://www.weatherapi.com/signup.aspx](https://www.weatherapi.com/signup.aspx)
- Documentation: [https://www.weatherapi.com/docs/](https://www.weatherapi.com/docs/)

**📊 Fitur API (Free Plan):**
- ✅ 1 Million API calls/month
- ✅ Real-time weather data
- ✅ 14-day weather forecast
- ✅ Search/Autocomplete
- ✅ Weather Alerts
- ✅ Astronomy data
- ✅ JSON/XML response

**🔑 Endpoints yang Digunakan:**
```
1. Current Weather:
   GET http://api.weatherapi.com/v1/current.json?key={API_KEY}&q={CITY}

2. Forecast Weather:
   GET http://api.weatherapi.com/v1/forecast.json?key={API_KEY}&q={CITY}&days=5

3. Search/Autocomplete:
   GET http://api.weatherapi.com/v1/search.json?key={API_KEY}&q={QUERY}
```

---

## ⚙️ Cara Setup API Key

### 1. Daftar Akun WeatherAPI.com

**Step 1: Buka Website**
```
https://www.weatherapi.com/signup.aspx
```

**Step 2: Isi Form Pendaftaran**
- Full Name: Nama lengkap Anda
- Email Address: Email aktif Anda
- Password: Password minimal 8 karakter
- Centang "I agree to terms and conditions"
- Klik tombol **"Sign Up"**

**Step 3: Verifikasi Email**
- Buka email inbox Anda
- Cari email dari WeatherAPI.com
- Klik link verifikasi
- Akun Anda akan aktif

### 2. Dapatkan API Key

**Step 1: Login ke Dashboard**
```
https://www.weatherapi.com/login.aspx
```

**Step 2: Akses API Key**
- Setelah login, Anda akan diarahkan ke dashboard
- API Key Anda ditampilkan di bagian atas halaman
- Format: `fa7abcb07de74c2794e15205252911` (contoh)
- **Copy** API Key ini

**Step 3: Simpan API Key**
- Catat API Key Anda di tempat aman
- Jangan share API Key ke orang lain
- Jangan commit API Key ke GitHub (gunakan .gitignore)

### 3. Konfigurasi di Project

**Step 1: Buka File Config**
```bash
# Buka file config.php di root project
c:\laragon\www\Weather-Website-API\config.php
```

**Step 2: Update API Key**
```php
<?php
// Ganti dengan API Key Anda
define('WEATHERAPI_KEY', 'YOUR_API_KEY_HERE');

// Base URL (jangan diubah)
define('WEATHERAPI_BASE_URL', 'http://api.weatherapi.com/v1');
?>
```

**Step 3: Simpan File**
- Pastikan API Key sudah benar
- Save file config.php
- Restart server jika diperlukan

### 4. Test API Key

**Via Browser:**
```
http://localhost/Weather-Website-API/
```

**Via API Endpoint:**
```
http://localhost/Weather-Website-API/api/weather.php?city=Jakarta
```

**Expected Response:**
```json
{
  "current": {
    "name": "Jakarta",
    "main": {
      "temp": 28,
      "feels_like": 32,
      "humidity": 75
    }
  },
  "forecast": {...},
  "timestamp": "2025-11-29 15:30:00"
}
```

**Jika Error:**
- ❌ `"error": "Invalid API key"` → API Key salah
- ❌ `"error": "API key not found"` → Belum set API Key
- ❌ Connection timeout → Cek koneksi internet
- ❌ CORS error → Jalankan via localhost, bukan file://

---

## 📂 Struktur Proyek

```
Weather-Website-API/
├── api/
│   ├── weather.php               # Endpoint untuk data cuaca (current + forecast)
│   └── cities.php                # Endpoint untuk autocomplete pencarian
├── assets/
│   ├── css/
│   │   └── style.css             # Styling black & white theme
│   ├── js/
│   │   └── script.js             # AJAX logic + DOM manipulation
│   └── screenshoots/
│       ├── akses-cepat.png       # Screenshot fitur Akses Cepat
│       └── search-favorite.png   # Screenshot fitur Search & Favorite
├── config.php                    # API Key & konfigurasi
├── index.php                     # Halaman utama (UI)
└── README.md                     # Dokumentasi lengkap
```

---

## 🧱 Teknologi yang Digunakan

### Frontend
- **HTML5**: Semantic markup dengan struktur yang jelas
- **CSS3**: Black & white theme, CSS Variables, Flexbox, Grid
- **JavaScript ES6+**: Async/await, Fetch API, Arrow functions
- **Font Awesome 6.4.0**: Icons untuk UI
- **Google Fonts (Inter)**: Typography modern

### Backend
- **PHP 7.4+**: Server-side scripting
- **cURL**: HTTP requests ke API eksternal
- **JSON**: Data format untuk API communication

### API & Services
- **WeatherAPI.com**: Real-time weather data provider
- **Fetch API**: Modern AJAX alternative (no jQuery)
- **LocalStorage**: Client-side data persistence

### Konsep Pemrograman
- **AJAX**: Asynchronous data fetching tanpa reload
- **RESTful API**: Standard HTTP methods (GET)
- **Web Service**: PHP sebagai middleware/proxy
- **Promise & Async/Await**: Modern asynchronous patterns
- **Debouncing**: Optimize API calls
- **State Management**: Simple JavaScript object

---

## 🚀 Cara Menjalankan Lokal

### 1. Persyaratan
- **Web Server**: Apache/Nginx (XAMPP/Laragon)
- **PHP**: Versi 7.4 atau lebih tinggi
- **Browser**: Chrome, Firefox, Edge, Safari (modern browser)
- **cURL Extension**: Enabled di PHP
- **Internet**: Untuk fetch data dari WeatherAPI.com

### 2. Setup Cepat

**Via Laragon (Recommended):**
```bash
# 1. Install Laragon (https://laragon.org)
# 2. Extract project ke folder
C:\laragon\www\Weather-Website-API\

# 3. Setup API Key (lihat section di atas)
# Edit config.php dan masukkan API Key Anda

# 4. Start Laragon
# Klik "Start All" di Laragon

# 5. Akses aplikasi
http://localhost/Weather-Website-API/
```

**Via XAMPP:**
```bash
# 1. Install XAMPP (https://www.apachefriends.org)
# 2. Extract project ke folder
C:\xampp\htdocs\Weather-Website-API\

# 3. Setup API Key
# Edit config.php dan masukkan API Key Anda

# 4. Start Apache di XAMPP Control Panel

# 5. Akses aplikasi
http://localhost/Weather-Website-API/
```

**Via PHP Built-in Server:**
```bash
# 1. Buka terminal/CMD
# 2. Navigate ke folder project
cd C:\path\to\Weather-Website-API

# 3. Setup API Key
# Edit config.php terlebih dahulu

# 4. Jalankan server
php -S localhost:8000

# 5. Akses aplikasi
http://localhost:8000/
```

### 3. Verifikasi Instalasi

**Cek 1: Homepage Loading**
- Buka `http://localhost/Weather-Website-API/`
- Harus tampil dashboard dengan search bar
- Loading default Jakarta saat pertama kali

**Cek 2: API Weather**
- Buka `http://localhost/Weather-Website-API/api/weather.php?city=Jakarta`
- Harus return JSON dengan data cuaca

**Cek 3: API Cities**
- Buka `http://localhost/Weather-Website-API/api/cities.php?query=Jak`
- Harus return JSON array kota

**Cek 4: Autocomplete**
- Ketik "Jak" di search bar
- Harus muncul dropdown dengan suggestions

**Jika Ada Error:**
```
Error: "API key not configured"
→ Edit config.php dan masukkan API Key

Error: "cURL not enabled"
→ Enable extension=php_curl.dll di php.ini

Error: 404 Not Found
→ Cek path folder di web server

Error: CORS policy
→ Pastikan akses via localhost, bukan file://
```

---

## 🎯 Cara Menggunakan

### A. Pencarian Cuaca

**1. Pencarian Manual**
- Klik pada search bar di bagian atas
- Ketik nama kota (minimal 2 karakter)
- Contoh: "Jakarta", "Bandung", "London"

**2. Autocomplete Suggestions**
- Saat mengetik, dropdown suggestions akan muncul
- Suggestions di-fetch dari WeatherAPI.com
- Klik pada salah satu suggestion
- Data cuaca akan ter-load otomatis

**3. Quick Access**
- Sidebar kiri menampilkan 3 kota favorit default:
  - Jakarta
  - Bandarlampung
  - Palembang
- Klik pada salah satu untuk langsung load data

### B. Melihat Data Cuaca

**1. Cuaca Terkini (Current Weather)**
- **Lokasi**: Nama kota dan negara
- **Temperatur**: Suhu saat ini (°C/°F)
- **Deskripsi**: Kondisi cuaca (cerah, hujan, berawan, dll)
- **Icon**: Visual representation cuaca

**2. Detail Cuaca**
- **Terasa Seperti**: Feels like temperature
- **Kelembaban**: Humidity percentage (%)
- **Kecepatan Angin**: Wind speed (m/s atau mph)
- **Tekanan**: Atmospheric pressure (hPa)

**3. Prakiraan 5 Hari**
- Card forecast untuk setiap hari
- Menampilkan: Hari, Tanggal, Icon, Suhu, Deskripsi
- Format tanggal: Bahasa Indonesia

**4. Last Update**
- Timestamp terakhir data di-update
- Format: "Terakhir diperbarui: 2025-11-29 15:30:00"

### C. Toggle Unit Suhu

**1. Celsius ke Fahrenheit**
- Klik tombol "°C" di header
- Tombol akan berubah jadi "°F"
- Semua suhu di-convert ke Fahrenheit

**2. Fahrenheit ke Celsius**
- Klik tombol "°F" di header
- Tombol akan berubah jadi "°C"
- Semua suhu di-convert ke Celsius

**Auto-refresh:**
- Preference unit tersimpan di LocalStorage
- Saat reload page, unit terakhir akan digunakan

### D. Dark/Light Mode

**1. Aktifkan Dark Mode**
- Klik tombol "Gelap" di header
- Background berubah hitam, text putih
- Semua card mengikuti dark theme

**2. Kembali ke Light Mode**
- Klik tombol "Terang" di header
- Background berubah putih, text hitam
- Theme elegan black & white

**Auto-save:**
- Theme preference tersimpan otomatis
- Saat reload, theme terakhir aktif kembali

### E. Sistem Favorit

**1. Tambah Favorit**
- Cari dan tampilkan data kota yang diinginkan
- Klik tombol "Tambah Favorit" di header
- Kota akan muncul di sidebar "Favorit"
- Notifikasi success akan muncul

**2. Akses Favorit**
- Buka sidebar kiri
- Klik pada nama kota di daftar favorit
- Data cuaca kota akan ter-load

**3. Hapus Favorit**
- Hover mouse ke item favorit
- Klik tombol "×" yang muncul
- Kota akan dihapus dari favorit
- Notifikasi success akan muncul

**4. Data Persistence**
- Favorit tersimpan di LocalStorage browser
- Tidak hilang saat reload atau close tab
- Per-browser (Chrome/Firefox terpisah)

### F. Fitur Tambahan

**1. Muat Ulang (Refresh)**
- Klik tombol "Muat Ulang" di header
- Data cuaca akan di-fetch ulang dari API
- Loading animation muncul saat proses
- Berguna untuk update data manual

**2. Auto-refresh (5 Menit)**
- Data otomatis di-refresh setiap 5 menit
- Tidak perlu klik refresh manual
- Background process tanpa gangguan UI

**3. Toast Notifications**
- Muncul di pojok kanan bawah
- Menampilkan feedback untuk setiap aksi:
  - ✅ Success: Data loaded, favorit added/removed
  - ❌ Error: Kota tidak ditemukan, API error
- Auto-hide setelah 3 detik

---

## 🔧 Troubleshooting

### Error: API Key Invalid
```
Solusi:
1. Cek config.php → WEATHERAPI_KEY
2. Login ke weatherapi.com/login.aspx
3. Copy API Key yang benar
4. Paste ke config.php
5. Save dan reload page
```

### Error: City Not Found
```
Solusi:
1. Pastikan ejaan kota benar
2. Coba cari dengan bahasa Inggris
3. Gunakan nama kota besar, bukan desa
4. Cek autocomplete suggestions
```

### Error: Connection Timeout
```
Solusi:
1. Cek koneksi internet
2. Pastikan firewall tidak block curl
3. Test URL manual di browser:
   http://api.weatherapi.com/v1/current.json?key=YOUR_KEY&q=Jakarta
4. Restart web server
```

### UI Tidak Muncul
```
Solusi:
1. Cek browser console (F12)
2. Pastikan JavaScript enabled
3. Clear browser cache (Ctrl+Shift+Del)
4. Coba browser lain
5. Cek path file JS/CSS di Network tab
```

### Autocomplete Tidak Muncul
```
Solusi:
1. Ketik minimal 2 karakter
2. Tunggu 300ms (debouncing)
3. Cek api/cities.php bisa diakses
4. Cek browser console untuk error
5. Pastikan API key valid
```

---

## 📚 Konsep Pembelajaran

### AJAX (Asynchronous JavaScript and XML)
- **Fetch API**: Modern replacement untuk XMLHttpRequest
- **Async/Await**: Cleaner syntax untuk Promise handling
- **Try-Catch**: Error handling untuk network failures
- **JSON Parsing**: `response.json()` untuk convert ke object

### Web Service (PHP Backend)
- **Middleware Pattern**: PHP sebagai proxy antara client dan API
- **cURL**: HTTP client untuk fetch data dari API eksternal
- **Input Validation**: Filter dan sanitasi data dari client
- **Error Responses**: HTTP status codes (200, 400, 404, 500)

### RESTful API Design
- **GET Method**: Retrieve data tanpa side effects
- **Query Parameters**: `?city=Jakarta&units=metric`
- **JSON Response**: Standard format untuk API communication
- **Status Codes**: Semantic HTTP status untuk error/success

### JavaScript Best Practices
- **Separation of Concerns**: HTML/CSS/JS di file terpisah
- **State Management**: Single source of truth (AppState)
- **Event Delegation**: Efficient event handling
- **Debouncing**: Optimize API calls untuk autocomplete

### Security Considerations
- **API Key Protection**: Tidak di-expose ke client-side
- **Input Validation**: Server-side validation untuk semua input
- **CORS Headers**: Control akses dari origin tertentu
- **Error Messages**: User-friendly tanpa expose system details

---

## 📞 Kontak

- **Nama**: M Sulthon Alfarizky
- **Email**: sulthon.alfarizky@gmail.com
- **LinkedIn**: [linkedin.com/in/sulthon](https://www.linkedin.com/in/sulthon)
- **GitHub**: [github.com/sulthonalfarizky](https://github.com/sulthonalfarizky)
- **Instagram**: [@sulthonalfarizky](https://instagram.com/sulthonalfarizky)

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan tugas akhir **Praktikum Pemrograman Web Judul 6** dengan topik:
- **AJAX (Asynchronous JavaScript and XML)**: Fetch API, Promises, Async/Await
- **Web Service**: PHP sebagai middleware, RESTful API pattern
- **API Integration**: Consume external API (WeatherAPI.com)
- **DOM Manipulation**: Dynamic content update tanpa reload
- **LocalStorage**: Client-side data persistence
- **Error Handling**: Try-catch, HTTP status codes, user feedback

**© 2025 - M Sulthon Alfarizky - Laboratorium Teknik Komputer**

---

## 🌟 Credits

- **Weather Data**: [WeatherAPI.com](https://www.weatherapi.com)
- **Icons**: [Font Awesome](https://fontawesome.com)
- **Fonts**: [Google Fonts - Inter](https://fonts.google.com/specimen/Inter)
- **Development**: M Sulthon Alfarizky

---

**🎓 Praktikum Pemrograman Web - Judul 6: AJAX & Web Service**
