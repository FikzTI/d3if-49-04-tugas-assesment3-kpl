// ============================================================
// KONFIGURASI FRONTEND - Red Lab SIS
// ============================================================
// Samakan host backend dengan host halaman frontend agar cookie sesi
// dan XSRF-TOKEN Sanctum terbaca (mencegah error CSRF 419):
//   - http://localhost:5500   -> http://localhost:8000
//   - http://127.0.0.1:5500   -> http://127.0.0.1:8000
const API_HOST = window.location.hostname === '127.0.0.1' ? '127.0.0.1' : 'localhost';

const CONFIG = {
  // true  = pakai data palsu di js/mock.js (backend TIDAK perlu nyala)
  // false = nembak backend Laravel beneran
  USE_MOCK: false,

  // Alamat backend Laravel (php artisan serve, port 8000)
  API_ORIGIN: 'http://' + API_HOST + ':8000',
};

CONFIG.API_BASE = CONFIG.API_ORIGIN + '/api';
