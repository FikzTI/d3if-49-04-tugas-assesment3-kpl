// ============================================================
// DATA PALSU (dummy) - dipakai kalau CONFIG.USE_MOCK = true
// Semua data fiktif, sesuai aturan SRS (data dummy saja).
// ============================================================
const MOCK = {
  users: [
    { id: 1, username: 'admin', password: 'admin123', role: 'ADMIN' },
    { id: 2, username: 'operator', password: 'operator123', role: 'OPERATOR' },
  ],
  students: [
    { id: 1, nim: '6706220001', nama: 'Ayu Lestari', program_studi: 'D3 Teknologi Informasi', semester: 5 },
    { id: 2, nim: '6706220002', nama: 'Budi Santoso', program_studi: 'D3 Teknologi Informasi', semester: 5 },
    { id: 3, nim: '6706220003', nama: 'Citra Dewi', program_studi: 'D3 Sistem Informasi', semester: 3 },
    { id: 4, nim: '6706220004', nama: 'Dimas Pratama', program_studi: 'D3 Teknologi Komputer', semester: 3 },
    { id: 5, nim: '6706220005', nama: 'Eka Putri', program_studi: 'D3 Teknologi Informasi', semester: 1 },
    { id: 6, nim: '6706220006', nama: 'Fajar Nugroho', program_studi: 'D3 Sistem Informasi', semester: 5 },
    { id: 7, nim: '6706220007', nama: 'Gita Permata', program_studi: 'D3 Teknologi Komputer', semester: 1 },
    { id: 8, nim: '6706220008', nama: 'Hendra Wijaya', program_studi: 'D3 Teknologi Informasi', semester: 3 },
    { id: 9, nim: '6706220009', nama: 'Indah Sari', program_studi: 'D3 Sistem Informasi', semester: 1 },
    { id: 10, nim: '6706220010', nama: 'Joko Susilo', program_studi: 'D3 Teknologi Komputer', semester: 5 },
  ],
  logs: [
    { id: 1, created_at: '2026-12-21 08:01:12', username: 'admin', feature: 'login', status: 'SUCCESS' },
    { id: 2, created_at: '2026-12-21 08:03:40', username: 'admin', feature: 'students.search', status: 'SUCCESS' },
    { id: 3, created_at: '2026-12-21 08:10:05', username: '-', feature: 'login', status: 'FAILED' },
    { id: 4, created_at: '2026-12-21 08:15:22', username: 'operator', feature: 'login', status: 'SUCCESS' },
    { id: 5, created_at: '2026-12-21 08:20:31', username: 'operator', feature: 'admin.activity-logs', status: 'DENIED' },
    { id: 6, created_at: '2026-12-21 08:30:00', username: 'operator', feature: 'logout', status: 'SUCCESS' },
  ],
};

// Meniru perilaku backend: kembalikan { status, data } seperti respons HTTP.
async function mockRequest(method, path, body) {
  await new Promise(r => setTimeout(r, 250)); // pura-pura loading

  const session = JSON.parse(sessionStorage.getItem('mock_user') || 'null');
  const url = new URL(path, 'http://mock.local');
  const route = url.pathname;

  if (method === 'POST' && route === '/login') {
    const u = MOCK.users.find(x => x.username === body.username && x.password === body.password);
    if (!body.username || !body.password) {
      return { status: 422, data: { message: 'The given data was invalid.', errors: { username: ['Username dan password wajib diisi.'] } } };
    }
    if (!u) return { status: 401, data: { message: 'Username atau password tidak valid.' } };
    sessionStorage.setItem('mock_user', JSON.stringify({ id: u.id, username: u.username, role: u.role }));
    return { status: 200, data: { message: 'Login berhasil.', data: { id: u.id, username: u.username, role: u.role } } };
  }

  // Semua route di bawah ini wajib login
  if (!session) return { status: 401, data: { message: 'Unauthenticated.' } };

  if (method === 'POST' && route === '/logout') {
    sessionStorage.removeItem('mock_user');
    return { status: 200, data: { message: 'Logout berhasil.' } };
  }
  if (method === 'GET' && route === '/user') {
    return { status: 200, data: { data: session } };
  }
  if (method === 'GET' && route === '/dashboard') {
    return { status: 200, data: { data: { total_students: MOCK.students.length, user: session } } };
  }
  if (method === 'GET' && route === '/students') {
    const q = (url.searchParams.get('q') || '').toLowerCase().trim();
    const hasil = MOCK.students.filter(s => s.nim.toLowerCase().includes(q) || s.nama.toLowerCase().includes(q));
    return { status: 200, data: { data: hasil } };
  }
  const m = route.match(/^\/students\/(\d+)$/);
  if (method === 'GET' && m) {
    const s = MOCK.students.find(x => x.id === Number(m[1]));
    return s ? { status: 200, data: { data: s } } : { status: 404, data: { message: 'Data tidak ditemukan.' } };
  }
  if (method === 'GET' && route === '/admin/activity-logs') {
    if (session.role !== 'ADMIN') return { status: 403, data: { message: 'Akses ditolak.' } };
    return { status: 200, data: { data: MOCK.logs } };
  }
  return { status: 404, data: { message: 'Route tidak ditemukan.' } };
}
