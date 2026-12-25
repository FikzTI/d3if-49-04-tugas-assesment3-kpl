(async () => {
  const user = await UI.requireUser();
  if (!user) return;
  UI.renderNav(user, 'logs');

  const statusEl = document.getElementById('status');

  // Cek role hanya untuk UX; yang menentukan tetap backend (403)
  if (user.role !== 'ADMIN') {
    UI.showMessage(statusEl, 'Halaman ini hanya untuk Administrator.', 'error');
    return;
  }

  const res = await Api.activityLogs();
  if (!res.ok) {
    UI.showMessage(statusEl, res.message, 'error');
    return;
  }

  const rows = UI.toList(res.data);
  if (rows.length === 0) {
    UI.showMessage(statusEl, 'Belum ada aktivitas tercatat.', 'info');
    return;
  }

  const body = document.getElementById('log-body');
  rows.forEach((r) => {
    const tr = document.createElement('tr');
    [r.created_at, r.username ?? r.user_id ?? '-', r.feature ?? r.action, r.status].forEach((v, i) => {
      const td = document.createElement('td');
      if (i === 3) {
        const b = document.createElement('span');
        b.className = 'badge ' + String(v).replace(/[^A-Z]/g, '');
        b.textContent = v;
        td.appendChild(b);
      } else {
        td.textContent = v ?? '-';
        if (i === 0) td.className = 'mono';
      }
      tr.appendChild(td);
    });
    body.appendChild(tr);
  });
  document.getElementById('log-card').hidden = false;
})();
