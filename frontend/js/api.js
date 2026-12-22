// ============================================================
// API CLIENT - satu-satunya tempat yang boleh nembak backend.
// Backend Fikri pakai Laravel Sanctum mode SESSION COOKIE, jadi:
//   1. semua fetch wajib credentials: 'include'
//   2. sebelum login, ambil dulu GET /sanctum/csrf-cookie
//   3. request non-GET wajib bawa header X-XSRF-TOKEN
// ============================================================
const Api = (() => {

  function getXsrfToken() {
    const m = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return m ? decodeURIComponent(m[1]) : null;
  }

  async function ensureCsrfCookie() {
    await fetch(CONFIG.API_ORIGIN + '/sanctum/csrf-cookie', { credentials: 'include' });
  }

  async function rawRequest(method, path, body) {
    if (CONFIG.USE_MOCK) return mockRequest(method, path, body);

    const headers = { Accept: 'application/json' };
    if (body) headers['Content-Type'] = 'application/json';
    if (method !== 'GET') {
      const token = getXsrfToken();
      if (token) headers['X-XSRF-TOKEN'] = token;
    }
    try {
      const res = await fetch(CONFIG.API_BASE + path, {
        method,
        headers,
        credentials: 'include',
        body: body ? JSON.stringify(body) : undefined,
      });
      let data = null;
      try { data = await res.json(); } catch (e) { /* respons bukan JSON */ }
      return { status: res.status, data };
    } catch (e) {
      return { status: 0, data: null }; // backend mati / CORS / jaringan
    }
  }

  // Pesan aman buat user: TIDAK menampilkan detail teknis dari backend.
  function friendlyMessage(status, data) {
    if (status === 0) return 'Tidak dapat terhubung ke server. Coba lagi nanti.';
    if (status === 401) return (data && data.message) || 'Sesi berakhir, silakan login lagi.';
    if (status === 403) return 'Anda tidak memiliki akses ke fitur ini.';
    if (status === 404) return 'Data tidak ditemukan.';
    if (status === 422) {
      const errs = data && data.errors ? Object.values(data.errors).flat() : [];
      return errs[0] || 'Input tidak valid.';
    }
    if (status >= 500) return 'Terjadi kesalahan pada server.';
    return 'Terjadi kesalahan.';
  }

  // Bungkus: hasilnya selalu { ok, status, data, message }
  async function call(method, path, body, opts = {}) {
    const res = await rawRequest(method, path, body);
    const ok = res.status >= 200 && res.status < 300;
    // Sesi habis di halaman terlindungi -> lempar ke login
    if (res.status === 401 && !opts.noRedirect) {
      window.location.href = 'login.html';
    }
    return { ok, status: res.status, data: res.data, message: ok ? '' : friendlyMessage(res.status, res.data) };
  }

  return {
    async login(username, password) {
      if (!CONFIG.USE_MOCK) await ensureCsrfCookie();
      return call('POST', '/login', { username, password }, { noRedirect: true });
    },
    logout: () => call('POST', '/logout'),
    me: () => call('GET', '/user'),
    dashboard: () => call('GET', '/dashboard'),
    searchStudents: (q) => call('GET', '/students?q=' + encodeURIComponent(q)),
    getStudent: (id) => call('GET', '/students/' + encodeURIComponent(id)),
    activityLogs: () => call('GET', '/admin/activity-logs'),
  };
})();
