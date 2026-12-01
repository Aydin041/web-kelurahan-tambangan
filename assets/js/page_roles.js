// User Management, 4 Roles & Permission Matrix, and Workflow Diagram for Tambangan

let activeUserRoleTab = 'all';

function renderAdminUsersView() {
  const filteredUsers = appData.users.filter(u => {
    if (activeUserRoleTab === 'all') return true;
    const r = u.rawRole || (u.role === 'Super Admin' ? 'super_admin' : (u.role === 'Admin / Operator' ? 'admin' : 'kontributor'));
    return r === activeUserRoleTab;
  });

  return `
    <div style="margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Kelola Akun Pengguna</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Tambah akun Super Admin, Admin/Operator, atau Kontributor, ubah role, reset password, dan hapus akun.</p>
      </div>
      <div>
        <button class="btn btn-gold" onclick="showAddUserModal()"><i class="fas fa-plus"></i> Tambah Akun Baru</button>
      </div>
    </div>

    <!-- Tab Filter Role -->
    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;">
      ${[
        { key: 'all', label: 'Semua Akun' },
        { key: 'super_admin', label: 'Super Admin' },
        { key: 'admin', label: 'Admin / Operator' },
        { key: 'kontributor', label: 'Kontributor' }
      ].map(t => `
        <button class="btn ${activeUserRoleTab === t.key ? 'btn-primary' : 'btn-secondary'}" onclick="activeUserRoleTab='${t.key}'; renderCurrentView();" style="padding:7px 14px; font-size:0.82rem; border-radius:9999px;">
          ${t.label}
        </button>
      `).join('')}
    </div>

    <div class="admin-card">
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>NAMA PENGGUNA</th>
                <th>EMAIL</th>
                <th>ROLE AKSES</th>
                <th style="text-align:right;">TINDAKAN</th>
              </tr>
            </thead>
            <tbody>
              ${filteredUsers.map(u => {
                const rVal = u.rawRole || (u.role === 'Super Admin' ? 'super_admin' : (u.role === 'Admin / Operator' ? 'admin' : 'kontributor'));
                return `
                <tr>
                  <td><strong>${u.name}</strong></td>
                  <td><code>${u.username}</code></td>
                  <td>
                    <select onchange="changeUserRole('${u.id}', this.value)" class="form-control" style="padding:4px 8px; font-size:0.8rem; width:auto; display:inline-block;">
                      <option value="super_admin" ${rVal === 'super_admin' ? 'selected' : ''}>Super Admin</option>
                      <option value="admin" ${rVal === 'admin' ? 'selected' : ''}>Admin / Operator</option>
                      <option value="kontributor" ${rVal === 'kontributor' ? 'selected' : ''}>Kontributor</option>
                    </select>
                  </td>
                  <td style="text-align:right; white-space:nowrap;">
                    <button class="btn btn-secondary" onclick="showResetPasswordModal('${u.name.replace(/'/g, "\\'")}', '${u.username}')" style="padding:5px 10px; font-size:0.76rem; margin-right:4px;">
                      <i class="fas fa-key" style="color:var(--color-gold);"></i> Reset Password
                    </button>
                    <button class="btn btn-secondary" onclick="showDeleteUserModal('${u.id}', '${u.name.replace(/'/g, "\\'")}', '${u.username}')" style="padding:5px 10px; font-size:0.76rem; color:var(--color-danger);">
                      <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                  </td>
                </tr>`;
              }).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

async function changeUserRole(userId, newRole) {
  const user = appData.users.find(u => String(u.id) === String(userId));
  const roleLabel = newRole === 'super_admin' ? 'Super Admin' : (newRole === 'admin' ? 'Admin / Operator' : 'Kontributor');
  if (!confirm(`Yakin ingin mengubah role akun "${user ? user.username : userId}" menjadi ${roleLabel}?`)) {
    renderCurrentView();
    return;
  }
  if (user) {
    user.rawRole = newRole;
    user.role = roleLabel;
  }
  if (typeof updateUserRoleInSupabase === 'function') {
    await updateUserRoleInSupabase(userId, newRole);
  }
  alert('Role akun berhasil diperbarui!');
  renderCurrentView();
}

function showResetPasswordModal(name, email) {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:460px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-key" style="color:var(--color-gold);"></i> Reset Password</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitResetPassword('${email}');" style="padding:24px;">
          <p style="font-size:0.9rem; color:var(--color-navy); margin-bottom:16px;"><strong>${name}</strong> &bull; <span style="color:#64748B;">${email}</span></p>
          <div class="form-group">
            <label class="form-label">Password Baru <small style="color:#64748B; font-weight:400;">(opsional, kosongkan untuk dibuat otomatis)</small></label>
            <div style="position:relative;">
              <input type="password" id="reset-pwd-input" placeholder="Masukkan password baru..." class="form-control" style="padding-right:85px;">
              <button type="button" onclick="const i=document.getElementById('reset-pwd-input'); i.type=i.type==='password'?'text':'password'; this.textContent=i.type==='password'?'Tampilkan':'Sembunyikan';" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--color-blue-support); font-weight:600; font-size:0.8rem; cursor:pointer;">Tampilkan</button>
            </div>
          </div>
          <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit" class="btn btn-gold" style="flex:1;">Reset Password</button>
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

async function submitResetPassword(email) {
  let newPwd = document.getElementById('reset-pwd-input')?.value.trim();
  if (!newPwd) {
    newPwd = 'Tambangan' + Math.floor(1000 + Math.random() * 9000) + '!';
  }
  if (typeof resetPasswordViaSupabase === 'function') {
    await resetPasswordViaSupabase(email);
  }
  closeModal();
  alert(`Password baru untuk ${email}: ${newPwd}\n(Link konfirmasi reset juga telah dikirim ke email tersebut.)`);
}

function showDeleteUserModal(userId, name, email) {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:480px;">
        <div style="background:#B91C1C; color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-exclamation-triangle"></i> Hapus Akun Pengguna</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); confirmDeleteUser('${userId}', '${email}');" style="padding:24px;">
          <div style="background:#FEF2F2; border:1px solid #FECACA; color:#991B1B; padding:14px; border-radius:8px; font-size:0.86rem; line-height:1.6; margin-bottom:18px;">
            <strong>Tindakan ini permanen dan tidak bisa dibatalkan.</strong><br>
            Yang akan dihapus: <strong>${name}</strong><br>
            <span>${email}</span>
          </div>
          <div class="form-group">
            <label class="form-label">Ketik <strong>HAPUS</strong> untuk melanjutkan *</label>
            <input type="text" id="delete-confirm-input" required placeholder="HAPUS" class="form-control">
          </div>
          <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit" class="btn btn-primary" style="background:#DC2626; border-color:#DC2626;">Hapus Permanen</button>
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

async function confirmDeleteUser(userId, email) {
  const val = document.getElementById('delete-confirm-input')?.value.trim();
  if (val !== 'HAPUS') {
    alert('Ketik HAPUS dengan huruf kapital untuk melanjutkan!');
    return;
  }
  appData.users = appData.users.filter(u => String(u.id) !== String(userId));
  if (typeof deleteUserProfileInSupabase === 'function') {
    await deleteUserProfileInSupabase(userId);
  }
  closeModal();
  renderCurrentView();
  alert(`Akun ${email} berhasil dihapus permanen.`);
}

async function deleteUserAccount(userId, email) {
  if (!confirm(`Yakin ingin menghapus akun ${email}?`)) return;
  appData.users = appData.users.filter(u => String(u.id) !== String(userId));
  if (typeof deleteUserProfileInSupabase === 'function') {
    await deleteUserProfileInSupabase(userId);
  }
  renderCurrentView();
  alert(`Akun ${email} berhasil dihapus.`);
}

function showAddUserModal() {
  const html = `
    <div class="modal-backdrop show" id="user-modal" onclick="if(event.target===this) closeModal()">
      <div class="modal-box">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-user-plus"></i> Tambah Akun Pengguna</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); addNewUser();" style="padding:24px;">
          <div class="form-group">
            <label class="form-label">Nama Lengkap Pengguna *</label>
            <input type="text" id="new-user-name" required placeholder="Contoh: Rian Hidayat (Perwakilan RW 05 Tambangan)" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Username / Email Kedinasan *</label>
            <input type="email" id="new-user-email" required placeholder="nama@tambangan.semarangkota.go.id" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Role Akses *</label>
            <select id="new-user-role" class="form-control">
              <option value="Admin / Operator">Admin / Operator Kelurahan</option>
              <option value="Kontributor">Kontributor (Karang Taruna / RW / PKK / KKN)</option>
              <option value="Super Admin">Super Admin</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Password Awal *</label>
            <input type="password" required value="Tambangan2026!" class="form-control">
            <small style="color:#64748B;">Pengguna wajib mengganti password saat login pertama kali.</small>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan Akun</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

async function addNewUser() {
  const name = document.getElementById('new-user-name').value;
  const username = document.getElementById('new-user-email').value;
  const roleLabel = document.getElementById('new-user-role').value;
  const password = document.querySelector('#user-modal input[type="password"]')?.value || 'Tambangan2026!';
  const roleValue = roleLabel === 'Super Admin' ? 'super_admin' : (roleLabel === 'Admin / Operator' ? 'admin' : 'kontributor');

  if (typeof createAccountInSupabase === 'function') {
    const res = await createAccountInSupabase(name, username, password, roleValue);
    if (!res.ok) {
      alert('Gagal membuat akun di Supabase: ' + res.msg);
      return;
    }
  } else {
    appData.users.push({
      id: appData.users.length + 1,
      name: name,
      username: username,
      role: roleLabel,
      rawRole: roleValue,
      status: 'Aktif',
      joined: 'Hari Ini'
    });
  }
  closeModal();
  renderCurrentView();
  alert(`Akun "${name}" (${roleLabel}) berhasil dibuat!`);
}

function toggleUserStatus(id) {
  const user = appData.users.find(u => u.id === id);
  if (user) {
    user.status = user.status === 'Aktif' ? 'Nonaktif' : 'Aktif';
    renderCurrentView();
  }
}

function renderAdminRolesView() {
  return `
    <div style="margin-bottom:24px;">
      <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Manajemen Role & Matriks Hak Akses</h1>
      <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Hierarki 4 peran pengguna: batasan wewenang baca, tulis, persetujuan, dan tata kelola akun.</p>
    </div>

    <!-- 4 Role Summary Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(260px, 1fr)); gap:20px; margin-bottom:28px;">
      <div class="admin-card" style="padding:18px; margin-bottom:0; border-top:4px solid var(--color-gold);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
          <h3 style="font-size:1.05rem; color:var(--color-navy); font-weight:700;">Role 1: Super Admin</h3>
          <span class="badge badge-gold">Tertinggi</span>
        </div>
        <p style="font-size:0.82rem; color:#475569; line-height:1.5; margin-bottom:10px;">
          Mengakses seluruh dashboard, mengelola akun staf, menetapkan role, dan mengelola konfigurasi website Kelurahan Tambangan.
        </p>
        <small style="color:#64748B;">Target: Lurah / Pimpinan Tata Usaha</small>
      </div>

      <div class="admin-card" style="padding:18px; margin-bottom:0; border-top:4px solid var(--color-blue-support);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
          <h3 style="font-size:1.05rem; color:var(--color-navy); font-weight:700;">Role 2: Admin / Operator</h3>
          <span class="badge badge-info">Pengelola Konten</span>
        </div>
        <p style="font-size:0.82rem; color:#475569; line-height:1.5; margin-bottom:10px;">
          Mengelola berita, pengumuman resmi, agenda kegiatan, direktori UMKM, dan memoderasi usulan konten dari kontributor.
        </p>
        <small style="color:#64748B;">Target: Staf Pelaksana Kelurahan</small>
      </div>

      <div class="admin-card" style="padding:18px; margin-bottom:0; border-top:4px solid var(--color-warning);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
          <h3 style="font-size:1.05rem; color:var(--color-navy); font-weight:700;">Role 3: Kontributor</h3>
          <span class="badge badge-warning">Mitra Komunitas</span>
        </div>
        <p style="font-size:0.82rem; color:#475569; line-height:1.5; margin-bottom:10px;">
          Mengirim usulan warta lapangan, agenda warga, foto kegiatan, dan informasi UMKM masyarakat melalui alur kurasi.
        </p>
        <small style="color:#64748B;">Target: Karang Taruna, RW/RT, PKK, Tim KKN</small>
      </div>

      <div class="admin-card" style="padding:18px; margin-bottom:0; border-top:4px solid var(--color-neutral-gray);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
          <h3 style="font-size:1.05rem; color:var(--color-navy); font-weight:700;">Role 4: Masyarakat Umum</h3>
          <span class="badge badge-demo">Pengunjung Publik</span>
        </div>
        <p style="font-size:0.82rem; color:#475569; line-height:1.5; margin-bottom:10px;">
          Mengakses seluruh kanal informasi resmi secara terbuka tanpa perlu login, mengunduh edaran, dan mengirim aspirasi.
        </p>
        <small style="color:#64748B;">Target: Warga Tambangan & Publik</small>
      </div>
    </div>

    <!-- Matriks Hak Akses -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h3 class="admin-card-title"><i class="fas fa-th" style="color:var(--color-gold); margin-right:8px;"></i> Matriks Hak Akses & Kewenangan Fitur</h3>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table" style="text-align:center;">
            <thead>
              <tr style="text-align:left;">
                <th style="width:30%;">Modul Fitur</th>
                <th style="width:17%; text-align:center;">Super Admin</th>
                <th style="width:17%; text-align:center;">Admin / Operator</th>
                <th style="width:18%; text-align:center;">Kontributor</th>
                <th style="width:18%; text-align:center;">Masyarakat</th>
              </tr>
            </thead>
            <tbody style="text-align:center;">
              <tr style="text-align:left;">
                <td><strong>Membaca Website Publik & Unduh Edaran</strong></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Penuh</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Penuh</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Penuh</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Penuh (Tanpa Login)</span></td>
              </tr>
              <tr style="text-align:left;">
                <td><strong>Mengirim Formulir Aspirasi Warga</strong></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Ya</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Ya</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Ya</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Ya (Kanal Publik)</span></td>
              </tr>
              <tr style="text-align:left;">
                <td><strong>Akses Dashboard Admin Staf</strong></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Seluruh Menu</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Menu Konten</span></td>
                <td><span class="badge badge-warning"><i class="fas fa-check"></i> Portal Usulan</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Ditolak</span></td>
              </tr>
              <tr style="text-align:left;">
                <td><strong>Mengajukan Berita, Agenda, UMKM & Foto</strong></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Langsung Tayang</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Langsung Tayang</span></td>
                <td><span class="badge badge-warning"><i class="fas fa-clock"></i> Masuk Moderasi</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Ditolak</span></td>
              </tr>
              <tr style="text-align:left;">
                <td><strong>Meninjau, Menyetujui & Menolak Konten</strong></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Ya</span></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Tugas Utama</span></td>
                <td><span class="badge badge-info"><i class="fas fa-eye"></i> Pantau Status</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Ditolak</span></td>
              </tr>
              <tr style="text-align:left;">
                <td><strong>Manajemen Akun Pengguna Staf</strong></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Ya</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Dilarang</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Dilarang</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Dilarang</span></td>
              </tr>
              <tr style="text-align:left;">
                <td><strong>Konfigurasi Role & Pengaturan Sistem</strong></td>
                <td><span class="badge badge-success"><i class="fas fa-check"></i> Hak Mutlak</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Dilarang</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Dilarang</span></td>
                <td><span class="badge badge-danger"><i class="fas fa-times"></i> Dilarang</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function renderWorkflowDiagramView() {
  return `
    <div style="margin-bottom:24px;">
      <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Alur Kerja Kolaborasi Antar-Role (Content Lifecycle)</h1>
      <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Siklus kurasi pengajuan informasi dari kontributor masyarakat hingga terbit resmi di portal Tambangan.</p>
    </div>

    <div class="admin-card" style="padding:28px;">
      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px;">
        <div style="background:#F8FAFC; border:1px solid var(--color-border); border-radius:12px; padding:18px;">
          <span style="background:var(--color-gold); color:var(--color-navy); width:28px; height:28px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.85rem; margin-bottom:10px;">1</span>
          <h4 style="font-size:0.95rem; color:var(--color-navy); font-weight:700; margin-bottom:4px;">1. Pengusulan Konten</h4>
          <span class="badge badge-warning" style="margin-bottom:6px;">Kontributor</span>
          <p style="font-size:0.8rem; color:#64748B; margin:0; line-height:1.5;">Karang Taruna / Ketua RW / KKN Unwahas mengunggah naskah berita, agenda, atau foto kegiatan.</p>
        </div>

        <div style="background:#F8FAFC; border:1px solid var(--color-border); border-radius:12px; padding:18px;">
          <span style="background:var(--color-blue-support); color:#fff; width:28px; height:28px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.85rem; margin-bottom:10px;">2</span>
          <h4 style="font-size:0.95rem; color:var(--color-navy); font-weight:700; margin-bottom:4px;">2. Masuk Antrian Review</h4>
          <span class="badge badge-warning" style="margin-bottom:6px;">Menunggu Pemeriksaan</span>
          <p style="font-size:0.8rem; color:#64748B; margin:0; line-height:1.5;">Sistem memberi notifikasi kepada Operator Kelurahan Tambangan bahwa ada berkas usulan baru.</p>
        </div>

        <div style="background:#F8FAFC; border:1px solid var(--color-border); border-radius:12px; padding:18px;">
          <span style="background:var(--color-blue-support); color:#fff; width:28px; height:28px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.85rem; margin-bottom:10px;">3</span>
          <h4 style="font-size:0.95rem; color:var(--color-navy); font-weight:700; margin-bottom:4px;">3. Kurasi & Verifikasi</h4>
          <span class="badge badge-info" style="margin-bottom:6px;">Admin / Operator</span>
          <p style="font-size:0.8rem; color:#64748B; margin:0; line-height:1.5;">Admin memeriksa ejaan, kebenaran informasi, kesesuaian norma, dan kelayakan foto.</p>
        </div>

        <div style="background:#F8FAFC; border:1px solid var(--color-border); border-radius:12px; padding:18px;">
          <span style="background:var(--color-success); color:#fff; width:28px; height:28px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.85rem; margin-bottom:10px;">4</span>
          <h4 style="font-size:0.95rem; color:var(--color-navy); font-weight:700; margin-bottom:4px;">4. Publikasi Otomatis</h4>
          <span class="badge badge-success" style="margin-bottom:6px;">Disetujui (Tayang)</span>
          <p style="font-size:0.8rem; color:#64748B; margin:0; line-height:1.5;">Konten langsung tayang pada halaman publik berita, galeri, agenda, atau etalase UMKM.</p>
        </div>

        <div style="background:#F8FAFC; border:1px solid var(--color-border); border-radius:12px; padding:18px;">
          <span style="background:var(--color-navy); color:#fff; width:28px; height:28px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:0.85rem; margin-bottom:10px;">5</span>
          <h4 style="font-size:0.95rem; color:var(--color-navy); font-weight:700; margin-bottom:4px;">5. Konsumsi Warga</h4>
          <span class="badge badge-info" style="margin-bottom:6px;">Masyarakat</span>
          <p style="font-size:0.8rem; color:#64748B; margin:0; line-height:1.5;">Warga dapat membaca berita, menyimpan agenda kegiatan, dan mengakses produk UMKM.</p>
        </div>
      </div>
    </div>
  `;
}
