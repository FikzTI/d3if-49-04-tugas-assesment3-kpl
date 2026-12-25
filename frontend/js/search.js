(async () => {
  const user = await UI.requireUser();
  if (!user) return;
  UI.renderNav(user, 'search');

  const form = document.getElementById('search-form');
  const statusEl = document.getElementById('status');
  const card = document.getElementById('result-card');
  const body = document.getElementById('result-body');
  const btn = document.getElementById('search-btn');

  function cell(text, mono) {
    const td = document.createElement('td');
    td.textContent = text ?? '-'; // textContent: aman dari injeksi HTML
    if (mono) td.className = 'mono';
    return td;
  }

  function render(rows) {
    body.innerHTML = '';
    rows.forEach((s) => {
      const tr = document.createElement('tr');
      tr.appendChild(cell(s.nim, true));
      tr.appendChild(cell(s.nama));
      tr.appendChild(cell(s.program_studi));
      tr.appendChild(cell(s.semester));

      const td = document.createElement('td');
      const a = document.createElement('a');
      a.href = 'detail.html?id=' + encodeURIComponent(s.id);
      a.textContent = 'Detail';
      td.appendChild(a);
      tr.appendChild(td);
      body.appendChild(tr);
    });
  }

  async function doSearch(q) {
    btn.disabled = true;
    UI.showMessage(statusEl, 'Mencari...', 'info');
    card.hidden = true;

    const res = await Api.searchStudents(q);
    btn.disabled = false;

    if (!res.ok) {
      UI.showMessage(statusEl, res.message, 'error');
      return;
    }
    const rows = UI.toList(res.data);
    if (rows.length === 0) {
      // Hasil kosong = pesan wajar, bukan error (SRS 4.1)
      UI.showMessage(statusEl, 'Data mahasiswa tidak ditemukan.', 'info');
      return;
    }
    UI.showMessage(statusEl, rows.length + ' data ditemukan.', 'success');
    render(rows);
    card.hidden = false;
  }

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    doSearch(form.q.value.trim());
  });

  doSearch(''); // tampilkan semua data di awal
})();
