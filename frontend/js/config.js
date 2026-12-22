// ============================================================
// KONFIGURASI FRONTEND - Red Lab SIS
// ============================================================
const CONFIG = {
  // true  = pakai data palsu di js/mock.js (backend TIDAK perlu nyala)
  // false = nembak backend Laravel Fikri beneran
  USE_MOCK: false,

  // Alamat backend Laravel (php artisan serve)
  API_ORIGIN: 'http://localhost:8000',
};

CONFIG.API_BASE = CONFIG.API_ORIGIN + '/api';
