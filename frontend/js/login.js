const form = document.getElementById('login-form');
const statusEl = document.getElementById('status');
const btn = document.getElementById('submit-btn');

if (CONFIG.USE_MOCK) document.getElementById('mock-hint').hidden = false;

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const username = form.username.value.trim();
  const password = form.password.value;

  // Validasi frontend hanya tambahan; validasi utama tetap di backend (SEC-03)
  if (!username || !password) {
    UI.showMessage(statusEl, 'Username dan password wajib diisi.', 'error');
    return;
  }

  btn.disabled = true;
  UI.showMessage(statusEl, 'Memproses...', 'info');

  const res = await Api.login(username, password);

  if (res.ok) {
    window.location.href = 'dashboard.html';
  } else {
    // Pesan umum, tidak membocorkan apakah username terdaftar (FR-02)
    UI.showMessage(statusEl, res.message, 'error');
    form.password.value = '';
    btn.disabled = false;
  }
});
