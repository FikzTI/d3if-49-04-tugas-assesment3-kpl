(async () => {
  const user = await UI.requireUser();
  if (!user) return;
  UI.renderNav(user, 'dashboard');

  document.getElementById('who').textContent = user.username;
  document.getElementById('role').textContent = 'Role: ' + user.role;
  if (user.role === 'ADMIN') document.getElementById('log-link').hidden = false;

  const res = await Api.dashboard();
  const statusEl = document.getElementById('status');
  if (!res.ok) {
    UI.showMessage(statusEl, res.message, 'error');
    return;
  }
  // TODO (cocokkan dengan Fikri): nama field jumlah mahasiswa di respons backend
  const d = (res.data && res.data.data) || {};
  const total = d.total_students ?? d.jumlah_mahasiswa ?? d.total ?? '-';
  document.getElementById('total').textContent = total;
})();
