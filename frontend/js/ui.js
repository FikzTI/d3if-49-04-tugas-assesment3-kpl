// ============================================================
// HELPER UI - navbar, guard login, pesan status
// ============================================================
const UI = {
  // Dipanggil di halaman terlindungi. Kalau belum login -> api.js otomatis redirect.
  async requireUser() {
    const res = await Api.me();
    if (!res.ok) return null;
    return res.data.data; // { id, username, role }
  },

  renderNav(user, active) {
    const items = [
      ['dashboard.html', 'Dashboard', 'dashboard'],
      ['search.html', 'Pencarian', 'search'],
    ];
    if (user.role === 'ADMIN') items.push(['activity-logs.html', 'Activity Log', 'logs']);

    const nav = document.getElementById('navbar');
    nav.innerHTML = '';

    const brand = document.createElement('div');
    brand.className = 'brand';
    brand.textContent = 'Student Information System';
    const brandSub = document.createElement('small');
    brandSub.textContent = 'Group B Security Lab';
    brand.appendChild(brandSub);
    nav.appendChild(brand);

    const links = document.createElement('div');
    links.className = 'links';
    items.forEach(([href, label, key]) => {
      const a = document.createElement('a');
      a.href = href;
      a.textContent = label;
      if (key === active) a.className = 'active';
      links.appendChild(a);
    });
    nav.appendChild(links);

    const foot = document.createElement('div');
    foot.className = 'sidebar-foot';

    const who = document.createElement('span');
    who.className = 'who';
    who.textContent = user.username;
    foot.appendChild(who);
    foot.appendChild(UI.roleBadge(user.role));

    const btn = document.createElement('button');
    btn.className = 'btn btn-outline';
    btn.textContent = 'Logout';
    btn.addEventListener('click', async () => {
      await Api.logout();
      window.location.href = 'login.html';
    });
    foot.appendChild(btn);
    nav.appendChild(foot);

    const top = document.getElementById('topbar-user');
    if (top) {
      top.textContent = '';
      const name = document.createElement('span');
      name.textContent = user.username;
      top.appendChild(name);
      top.appendChild(UI.roleBadge(user.role));
    }
  },

  roleBadge(role) {
    const b = document.createElement('span');
    b.className = 'badge role-' + String(role).replace(/[^A-Z]/g, '');
    b.textContent = role;
    return b;
  },

  // Tampilkan pesan di elemen (pakai textContent, bukan innerHTML)
  showMessage(el, text, type) {
    el.textContent = text;
    el.className = 'message ' + (type || 'info');
    el.hidden = !text;
  },

  // Ambil array data dari berbagai kemungkinan bentuk respons
  // ([...] langsung, {data:[...]}, atau paginasi {data:{data:[...]}})
  toList(payload) {
    if (!payload) return [];
    const d = payload.data !== undefined ? payload.data : payload;
    if (Array.isArray(d)) return d;
    if (d && Array.isArray(d.data)) return d.data;
    return [];
  },
};
