(async () => {
  const user = await UI.requireUser();
  if (!user) return;
  UI.renderNav(user, 'search');

  const statusEl = document.getElementById('status');
  const id = new URLSearchParams(window.location.search).get('id');

  if (!id || !/^\d+$/.test(id)) {
    UI.showMessage(statusEl, 'ID mahasiswa tidak valid.', 'error');
    return;
  }

  const res = await Api.getStudent(id);
  if (!res.ok) {
    UI.showMessage(statusEl, res.message, 'error');
    return;
  }

  const s = (res.data && res.data.data) || {};
  document.getElementById('d-nim').textContent = s.nim ?? '-';
  document.getElementById('d-nama').textContent = s.nama ?? '-';
  document.getElementById('d-prodi').textContent = s.program_studi ?? '-';
  document.getElementById('d-semester').textContent = s.semester ?? '-';
  document.getElementById('detail-card').hidden = false;
})();
