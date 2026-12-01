// Admin Dashboard for Kelurahan Tambangan (13 Sub-fitur lengkap)
// CRUD Fungsional dengan LocalStorage & Supabase Auth

let currentLoginCaptcha = '';

function generateLoginCaptcha() {
  const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
  let code = '';
  for (let i = 0; i < 5; i++) {
    code += chars.charAt(Math.floor(Math.random() * chars.length));
  }
  currentLoginCaptcha = code;
  const el = document.getElementById('login-captcha-code');
  if (el) el.textContent = code;
  const inp = document.getElementById('login-captcha-input');
  if (inp) inp.value = '';
}

function handleAdminLoginSubmit() {
  const email = document.getElementById('login-email').value.trim();
  const password = document.getElementById('login-password').value;
  const captchaInput = (document.getElementById('login-captcha-input')?.value || '').trim().toUpperCase();

  if (captchaInput !== currentLoginCaptcha) {
    alert('Kode Captcha tidak sesuai! Silakan coba lagi.');
    generateLoginCaptcha();
    return;
  }
  generateLoginCaptcha();
  loginWithSupabase(email, password);
}

function renderAdminLoginView() {
  const portalLabel = appData.selectedLoginPortal === 'super_admin'
    ? 'Portal Super Admin'
    : (appData.selectedLoginPortal === 'admin' ? 'Portal Admin / Operator' : (appData.selectedLoginPortal === 'kontributor' ? 'Portal Kontributor' : 'Portal Staf Kelurahan'));

  setTimeout(() => { if (!currentLoginCaptcha) generateLoginCaptcha(); else { const el = document.getElementById('login-captcha-code'); if (el) el.textContent = currentLoginCaptcha; } }, 0);

  return `
    <div style="min-height:100vh; background:linear-gradient(135deg, #060D20 0%, var(--color-navy) 50%, var(--color-blue-support) 100%); display:flex; align-items:center; justify-content:center; padding:24px;">
      <div style="max-width:860px; width:100%; background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,0.35); display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));">
        
        <!-- Panel Kiri: Identitas Modern -->
        <div style="background:linear-gradient(160deg, var(--color-navy), #163A5F); color:#fff; padding:42px 34px; display:flex; flex-direction:column; justify-content:space-between;">
          <div>
            <div style="display:inline-flex; align-items:center; gap:10px; background:rgba(245,163,26,0.18); border:1px solid rgba(245,163,26,0.45); color:#FDE68A; padding:6px 14px; border-radius:9999px; font-size:0.75rem; font-weight:700; margin-bottom:22px;">
              <i class="fas fa-landmark"></i> KELURAHAN TAMBANGAN
            </div>
            <h1 style="font-size:1.75rem; font-weight:800; line-height:1.25; margin-bottom:12px;">Sistem Informasi &amp; Portal Digital</h1>
            <p style="color:#CBD5E1; font-size:0.88rem; line-height:1.65; margin:0;">
              Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang. Kelola data UMKM, agenda warga, layanan administrasi, dan aspirasi masyarakat secara terpadu.
            </p>
          </div>
          <div style="margin-top:32px; padding-top:18px; border-top:1px solid rgba(255,255,255,0.12); font-size:0.78rem; color:#94A3B8;">
            <i class="fas fa-shield-alt" style="color:var(--color-gold); margin-right:6px;"></i> Akses terbatas sesuai hak akses masing-masing role.
          </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div style="padding:40px 34px; background:#fff;">
          <div style="margin-bottom:24px;">
            <span class="badge badge-gold" style="margin-bottom:8px;">Autentikasi Staf</span>
            <h2 style="font-size:1.45rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">${portalLabel}</h2>
            <p style="font-size:0.84rem; color:var(--color-neutral-gray); margin:0;">Masukkan email, password, dan kode keamanan di bawah.</p>
          </div>

          <form onsubmit="event.preventDefault(); handleAdminLoginSubmit();">
            <div class="form-group">
              <label class="form-label">Email Akun *</label>
              <input type="email" id="login-email" required placeholder="nama@gmail.com" class="form-control" style="padding:11px 14px;">
            </div>

            <div class="form-group">
              <label class="form-label">Password *</label>
              <div style="position:relative;">
                <input type="password" id="login-password" required placeholder="Masukkan password..." class="form-control" style="padding:11px 42px 11px 14px;">
                <button type="button" onclick="const p=document.getElementById('login-password'); const ic=this.querySelector('i'); if(p.type==='password'){p.type='text'; ic.className='fas fa-eye-slash';}else{p.type='password'; ic.className='fas fa-eye';}" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; color:#64748B; cursor:pointer; font-size:1rem;" title="Lihat / Sembunyikan Password">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Kode Keamanan (Captcha) *</label>
              <div style="display:flex; gap:10px; align-items:center; margin-bottom:8px;">
                <div id="login-captcha-code" style="flex:1; background:linear-gradient(135deg, #F1F5F9, #E2E8F0); border:1px dashed #94A3B8; border-radius:8px; padding:10px; text-align:center; font-family:monospace; font-size:1.35rem; font-weight:800; letter-spacing:0.3em; color:var(--color-navy); user-select:none;">
                  ${currentLoginCaptcha || 'A7K9P'}
                </div>
                <button type="button" onclick="generateLoginCaptcha()" class="btn btn-secondary" style="padding:10px 14px;" title="Ganti Captcha">
                  <i class="fas fa-sync-alt"></i>
                </button>
              </div>
              <input type="text" id="login-captcha-input" required placeholder="Ketik 5 karakter di atas..." class="form-control" style="padding:10px 14px; text-transform:uppercase;">
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; font-size:0.95rem; margin-top:6px;">
              <i class="fas fa-sign-in-alt"></i> Masuk ke Dashboard
            </button>
          </form>

          <div style="text-align:center; margin-top:16px;">
            <button onclick="navigateTo('home')" class="btn btn-secondary" style="width:100%; font-size:0.82rem;">
              <i class="fas fa-arrow-left"></i> Kembali ke Website Publik
            </button>
          </div>
        </div>

      </div>
    </div>
  `;
}

function renderAdminLayout(subView) {
  return `
    <div class="admin-layout">
      <!-- Admin Sidebar Navigation (13 Menus) -->
      <aside class="admin-sidebar">
        <div class="admin-sidebar-header">
          <div style="width:38px; height:38px; border-radius:8px; background:linear-gradient(135deg, var(--color-gold), #D98C10); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:800;">
            <i class="fas fa-shield-alt"></i>
          </div>
          <div>
            <div style="font-weight:700; color:#fff; font-size:0.92rem; line-height:1.2;">PANEL TAMBANGAN</div>
            <small style="color:var(--color-gold); font-size:0.75rem;">Role: ${appData.activeRole === 'super_admin' ? 'Super Admin' : (appData.activeRole === 'admin' ? 'Admin Operator' : 'Kontributor')}</small>
          </div>
        </div>

        <nav class="admin-sidebar-nav">
          <div class="admin-nav-group-title">Menu Utama</div>
          <a class="admin-nav-item ${subView === 'admin_dashboard' ? 'active' : ''}" onclick="navigateTo('admin_dashboard')">
            <i class="fas fa-tachometer-alt"></i> 1. Dashboard Overview
          </a>

          <div class="admin-nav-group-title">Manajemen Konten Publik</div>
          ${appData.activeRole !== 'kontributor' ? `
            <a class="admin-nav-item ${subView === 'admin_berita' ? 'active' : ''}" onclick="navigateTo('admin_berita')">
              <i class="fas fa-newspaper"></i> 2. Manajemen Berita
            </a>
            <a class="admin-nav-item ${subView === 'admin_pengumuman' ? 'active' : ''}" onclick="navigateTo('admin_pengumuman')">
              <i class="fas fa-bullhorn"></i> 3. Manajemen Pengumuman
            </a>
            <a class="admin-nav-item ${subView === 'admin_agenda' ? 'active' : ''}" onclick="navigateTo('admin_agenda')">
              <i class="far fa-calendar-alt"></i> 4. Manajemen Agenda
            </a>
            <a class="admin-nav-item ${subView === 'admin_galeri' ? 'active' : ''}" onclick="navigateTo('admin_galeri')">
              <i class="fas fa-images"></i> 5. Manajemen Galeri
            </a>
            <a class="admin-nav-item ${subView === 'admin_umkm' ? 'active' : ''}" onclick="navigateTo('admin_umkm')">
              <i class="fas fa-store-alt"></i> 6. Direktori UMKM
            </a>
            <a class="admin-nav-item ${subView === 'admin_profil' ? 'active' : ''}" onclick="navigateTo('admin_profil')">
              <i class="fas fa-id-card"></i> 7. Halaman Profil
            </a>
            <a class="admin-nav-item ${subView === 'admin_layanan' ? 'active' : ''}" onclick="navigateTo('admin_layanan')">
              <i class="fas fa-concierge-bell"></i> 8. Informasi Layanan
            </a>
          ` : ''}
          <a class="admin-nav-item ${subView === 'admin_workflow' ? 'active' : ''}" onclick="navigateTo('admin_workflow')">
            <i class="fas fa-tasks"></i> 9. Pengajuan Konten
          </a>

          ${appData.activeRole === 'super_admin' ? `
            <div class="admin-nav-group-title">Tata Kelola & Akses</div>
            <a class="admin-nav-item ${subView === 'admin_users' ? 'active' : ''}" onclick="navigateTo('admin_users')">
              <i class="fas fa-users-cog"></i> 10. Manajemen Pengguna
            </a>
            <a class="admin-nav-item ${subView === 'admin_roles' ? 'active' : ''}" onclick="navigateTo('admin_roles')">
              <i class="fas fa-user-shield"></i> 11. Role & Permission
            </a>
            <a class="admin-nav-item ${subView === 'admin_settings' ? 'active' : ''}" onclick="navigateTo('admin_settings')">
              <i class="fas fa-sliders-h"></i> 12. Pengaturan Website
            </a>
          ` : ''}
          ${appData.activeRole !== 'kontributor' ? `
            <a class="admin-nav-item ${subView === 'admin_aspirations' ? 'active' : ''}" onclick="navigateTo('admin_aspirations')">
              <i class="fas fa-comments"></i> 14. Aspirasi Warga
            </a>
            <a class="admin-nav-item ${subView === 'admin_activity' ? 'active' : ''}" onclick="navigateTo('admin_activity')">
              <i class="fas fa-history"></i> 13. Aktivitas Pengguna
            </a>
          ` : ''}

          <div style="border-top:1px solid rgba(255,255,255,0.08); margin-top:14px; padding-top:10px;">
            <a class="admin-nav-item" onclick="navigateTo('home')" style="color:#CBD5E1;">
              <i class="fas fa-globe"></i> Lihat Website Publik
            </a>
            <a class="admin-nav-item" onclick="logoutFromSupabase()" style="color:#F87171;">
              <i class="fas fa-sign-out-alt"></i> Keluar (Logout)
            </a>
          </div>
        </nav>
      </aside>

      <!-- Admin Main Area -->
      <main class="admin-main">
        <header class="admin-topbar">
          <div style="display:flex; align-items:center; gap:16px;">
            <span style="font-size:0.88rem; font-weight:700; color:var(--color-navy);">
              Sistem Informasi Manajemen Kelurahan Tambangan, Kec. Mijen
            </span>
          </div>

          <div style="display:flex; align-items:center; gap:18px;">
            <div style="display:flex; align-items:center; gap:10px;">
              <div style="width:34px; height:34px; border-radius:50%; background:var(--color-blue-support); color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem;">
                OP
              </div>
              <div>
                <div style="font-weight:700; font-size:0.82rem; color:var(--color-navy); line-height:1.2;">${(typeof currentAuthUser !== 'undefined' && currentAuthUser) ? currentAuthUser.email : 'Operator Tambangan'}</div>
                <small style="color:var(--color-neutral-gray); font-size:0.7rem;">Pemerintah Kelurahan Tambangan</small>
              </div>
            </div>
          </div>
        </header>

        <div class="admin-content">
          ${renderAdminContent(subView)}
        </div>
      </main>
    </div>
  `;
}

function renderAdminContent(subView) {
  const role = appData.activeRole;

  // Proteksi tupoksi per role (cegah akses lintas role)
  if (role === 'kontributor' && !['admin_dashboard', 'admin_workflow'].includes(subView)) {
    return renderAdminDashboardView();
  }
  if (role === 'admin' && ['admin_users', 'admin_roles', 'admin_settings'].includes(subView)) {
    return renderAdminDashboardView();
  }

  switch(subView) {
    case 'admin_dashboard': return renderAdminDashboardView();
    case 'admin_berita': return renderAdminBeritaView();
    case 'admin_pengumuman': return renderAdminPengumumanView();
    case 'admin_agenda': return renderAdminAgendaView();
    case 'admin_layanan': return renderAdminLayananView();
    case 'admin_galeri': return renderAdminGaleriView();
    case 'admin_umkm': return renderAdminUmkmManagementView();
    case 'admin_profil': return renderAdminProfilView();
    case 'admin_workflow': return renderAdminWorkflowReviewView();
    case 'admin_users': return renderAdminUsersView();
    case 'admin_roles': return renderAdminRolesView();
    case 'admin_settings': return renderAdminSettingsView();
    case 'admin_aspirations': return renderAdminAspirationsView();
    case 'admin_activity': return renderAdminActivityView();
    default: return renderAdminDashboardView();
  }
}

function renderAdminDashboardView() {
  const pendingCount = appData.contentWorkflow.filter(w => w.status === 'Menunggu Pemeriksaan').length;
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Dashboard Pengelola Kelurahan Tambangan</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Ringkasan statistik data informasi, antrian moderasi usulan warga, dan log aktivitas operasional.</p>
      </div>
      <div style="display:flex; gap:10px;">
        ${appData.activeRole !== 'kontributor' ? `
          <button class="btn btn-gold" onclick="showAddUmkmModal()" style="font-size:0.82rem; padding:8px 14px;">
            <i class="fas fa-plus"></i> Input UMKM Baru
          </button>
        ` : ''}
        <span class="badge badge-demo" style="padding:6px 12px;"><i class="fas fa-info-circle"></i> Mode Aktif</span>
      </div>
    </div>

    <!-- 5 Stats Cards -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:18px; margin-bottom:28px;">
      <div class="admin-card" style="margin-bottom:0; padding:18px; border-left:4px solid var(--color-blue-support); cursor:pointer;" onclick="navigateTo('admin_berita')">
        <div style="color:var(--color-neutral-gray); font-size:0.78rem; font-weight:600; text-transform:uppercase;">Jumlah Berita</div>
        <div style="font-size:1.7rem; font-weight:800; color:var(--color-navy); margin-top:2px;">${appData.news.length} Artikel</div>
        <small style="color:var(--color-success); font-weight:600;"><i class="fas fa-check"></i> Publikasi Terverifikasi</small>
      </div>

      <div class="admin-card" style="margin-bottom:0; padding:18px; border-left:4px solid var(--color-gold); cursor:pointer;" onclick="navigateTo('admin_pengumuman')">
        <div style="color:var(--color-neutral-gray); font-size:0.78rem; font-weight:600; text-transform:uppercase;">Pengumuman Aktif</div>
        <div style="font-size:1.7rem; font-weight:800; color:var(--color-navy); margin-top:2px;">${appData.announcements.length} Edaran</div>
        <small style="color:#64748B;">Surat Edaran Kelurahan</small>
      </div>

      <div class="admin-card" style="margin-bottom:0; padding:18px; border-left:4px solid var(--color-purple-accent); cursor:pointer;" onclick="navigateTo('admin_agenda')">
        <div style="color:var(--color-neutral-gray); font-size:0.78rem; font-weight:600; text-transform:uppercase;">Agenda Kegiatan</div>
        <div style="font-size:1.7rem; font-weight:800; color:var(--color-navy); margin-top:2px;">${appData.agendas.length} Acara</div>
        <small style="color:var(--color-purple-accent); font-weight:600;">Jadwal Posyandu & Warga</small>
      </div>

      <div class="admin-card" style="margin-bottom:0; padding:18px; border-left:4px solid var(--color-success); cursor:pointer;" onclick="navigateTo('admin_umkm')">
        <div style="color:var(--color-neutral-gray); font-size:0.78rem; font-weight:600; text-transform:uppercase;">Direktori UMKM</div>
        <div style="font-size:1.7rem; font-weight:800; color:var(--color-navy); margin-top:2px;">${appData.umkm.length} Usaha</div>
        <small style="color:var(--color-success); font-weight:600;">Ada Barcode & Maps</small>
      </div>

      <div class="admin-card" style="margin-bottom:0; padding:18px; border-left:4px solid var(--color-danger); cursor:pointer;" onclick="navigateTo('admin_workflow')">
        <div style="color:var(--color-neutral-gray); font-size:0.78rem; font-weight:600; text-transform:uppercase;">Menunggu Review</div>
        <div style="font-size:1.7rem; font-weight:800; color:var(--color-navy); margin-top:2px;">${pendingCount} Usulan</div>
        <small style="color:var(--color-danger); font-weight:600;">Antrian Moderasi</small>
      </div>
    </div>

    <!-- Antrian Moderasi Konten -->
    <div class="admin-card">
      <div class="admin-card-header">
        <div>
          <h3 class="admin-card-title"><i class="fas fa-tasks" style="color:var(--color-gold); margin-right:8px;"></i> Antrian Usulan Konten dari Kontributor Tambangan</h3>
          <small style="color:var(--color-neutral-gray);">Konten yang diunggah oleh Karang Taruna, RT/RW, dan mitra KKN sebelum dipublikasikan ke publik.</small>
        </div>
        <button class="btn btn-secondary" onclick="navigateTo('admin_workflow')" style="padding:6px 12px; font-size:0.8rem;">
          Lihat Alur Kerja <i class="fas fa-arrow-right"></i>
        </button>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Judul Usulan</th>
                <th>Pengusul</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th style="text-align:right;">Aksi Moderasi</th>
              </tr>
            </thead>
            <tbody>
              ${appData.contentWorkflow.map(item => `
                <tr>
                  <td><code>${item.id}</code></td>
                  <td><strong>${item.title}</strong><br><small style="color:#64748B;">${item.note}</small></td>
                  <td>${item.submitter}</td>
                  <td><span class="badge badge-info">${item.type}</span></td>
                  <td>${item.date}</td>
                  <td>
                    ${item.status === 'Disetujui' ? '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Disetujui</span>' : ''}
                    ${item.status === 'Menunggu Pemeriksaan' ? '<span class="badge badge-warning"><i class="fas fa-clock"></i> Menunggu Pemeriksaan</span>' : ''}
                    ${item.status === 'Draft' ? '<span class="badge badge-info"><i class="fas fa-pencil-alt"></i> Draft</span>' : ''}
                    ${item.status === 'Ditolak' ? '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Ditolak</span>' : ''}
                  </td>
                  <td style="text-align:right;">
                    ${(item.status === 'Menunggu Pemeriksaan' && appData.activeRole !== 'kontributor') ? `
                      <button class="btn btn-primary" onclick="approveContent('${item.id}')" style="padding:4px 8px; font-size:0.75rem;"><i class="fas fa-check"></i> Setujui</button>
                      <button class="btn btn-secondary" onclick="rejectContent('${item.id}')" style="padding:4px 8px; font-size:0.75rem; color:var(--color-danger);"><i class="fas fa-times"></i> Tolak</button>
                    ` : `
                      <span class="badge badge-demo">${item.status === 'Menunggu Pemeriksaan' ? 'Menunggu Admin' : 'Selesai'}</span>
                    `}
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function approveContent(id) {
  const item = appData.contentWorkflow.find(w => w.id === id);
  if (item) {
    item.status = 'Disetujui';
    alert(`Usulan "${item.title}" berhasil DISETUJUI dan langsung diterbitkan ke website publik Kelurahan Tambangan!`);
    renderCurrentView();
  }
}

function rejectContent(id) {
  const item = appData.contentWorkflow.find(w => w.id === id);
  if (item) {
    item.status = 'Ditolak';
    alert(`Usulan "${item.title}" DITOLAK dengan catatan perbaikan.`);
    renderCurrentView();
  }
}

// =====================================================
// MANAJEMEN BERITA (CRUD Fungsional)
// =====================================================
function renderAdminBeritaView() {
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Manajemen Berita & Warta</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Kelola berita resmi, dokumentasi kegiatan, dan warta informasi Kelurahan Tambangan.</p>
      </div>
      <div>
        <button class="btn btn-primary" onclick="showAddBeritaModal()"><i class="fas fa-plus"></i> Tambah Berita Baru</button>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <span style="font-weight:700; color:var(--color-navy);"><i class="fas fa-newspaper"></i> Total ${appData.news.length} Berita Terpublikasi</span>
        <button class="btn btn-secondary" onclick="navigateTo('berita')" style="font-size:0.8rem; padding:6px 12px;"><i class="fas fa-eye"></i> Lihat di Website</button>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Judul Berita</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Penulis</th>
                <th style="text-align:right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${appData.news.map((n, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td>
                    <strong>${n.title}</strong>
                    <br><small style="color:#64748B;">${n.excerpt ? n.excerpt.substring(0, 60) + '...' : ''}</small>
                  </td>
                  <td><span class="badge badge-info">${n.category}</span></td>
                  <td>${n.date}</td>
                  <td><small>${n.author}</small></td>
                  <td style="text-align:right;">
                    <button class="btn btn-primary" onclick="showNewsDetail(${n.id})" style="padding:4px 8px; font-size:0.75rem;"><i class="fas fa-eye"></i> Baca</button>
                    <button class="btn btn-secondary" onclick="deleteBerita(${n.id})" style="padding:4px 8px; font-size:0.75rem; color:var(--color-danger);"><i class="fas fa-trash-alt"></i></button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function showAddBeritaModal() {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:680px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-newspaper" style="color:var(--color-gold);"></i> Tambah Berita Baru</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitNewBerita();" style="padding:24px; max-height:80vh; overflow-y:auto;">
          <div class="form-group">
            <label class="form-label">Judul Berita *</label>
            <input type="text" id="new-berita-title" required placeholder="Contoh: Gotong Royong Bersih Saluran Air RW 03" class="form-control">
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Kategori *</label>
              <select id="new-berita-category" class="form-control">
                <option value="Pemerintahan">Pemerintahan</option>
                <option value="Kesehatan">Kesehatan</option>
                <option value="Pemberdayaan UMKM">Pemberdayaan UMKM</option>
                <option value="Lingkungan">Lingkungan</option>
                <option value="Pendidikan">Pendidikan & Keagamaan</option>
                <option value="Kepemudaan">Kepemudaan & Olahraga</option>
                <option value="Umum">Umum</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Penulis / Sumber *</label>
              <input type="text" id="new-berita-author" required value="Sekretariat Kelurahan" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Ringkasan Berita *</label>
            <textarea id="new-berita-excerpt" rows="2" required placeholder="Ringkasan singkat untuk tampilan di halaman daftar berita..." class="form-control"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Isi Berita Lengkap *</label>
            <textarea id="new-berita-content" rows="4" required placeholder="Tulis isi berita lengkap..." class="form-control"></textarea>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Terbitkan Berita</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function submitNewBerita() {
  const title = document.getElementById('new-berita-title').value;
  const category = document.getElementById('new-berita-category').value;
  const author = document.getElementById('new-berita-author').value;
  const excerpt = document.getElementById('new-berita-excerpt').value;
  const content = document.getElementById('new-berita-content').value;
  
  const newId = appData.news.length > 0 ? Math.max(...appData.news.map(n => n.id)) + 1 : 1;
  const today = new Date();
  const dateStr = `${today.getDate()} ${['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][today.getMonth()]} ${today.getFullYear()}`;
  
  appData.news.unshift({
    id: newId,
    title: title,
    category: category,
    date: dateStr,
    author: author,
    image: 'assets/img/musrenbang.jpg',
    excerpt: excerpt,
    content: content
  });
  
  closeModal();
  alert(`Berita "${title}" berhasil diterbitkan di website Kelurahan Tambangan!`);
  renderCurrentView();
}

function deleteBerita(id) {
  if (confirm('Yakin ingin menghapus berita ini dari website?')) {
    appData.news = appData.news.filter(n => n.id !== id);
    renderCurrentView();
    alert('Berita berhasil dihapus.');
  }
}

// =====================================================
// MANAJEMEN PENGUMUMAN (CRUD Fungsional)
// =====================================================
function renderAdminPengumumanView() {
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Manajemen Pengumuman Resmi</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Kelola surat edaran, himbauan resmi, dan pemberitahuan penting Kelurahan Tambangan.</p>
      </div>
      <div>
        <button class="btn btn-primary" onclick="showAddPengumumanModal()"><i class="fas fa-plus"></i> Tambah Pengumuman</button>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <span style="font-weight:700; color:var(--color-navy);"><i class="fas fa-bullhorn"></i> Total ${appData.announcements.length} Pengumuman</span>
        <button class="btn btn-secondary" onclick="navigateTo('pengumuman')" style="font-size:0.8rem; padding:6px 12px;"><i class="fas fa-eye"></i> Lihat di Website</button>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Judul Pengumuman</th>
                <th>Kategori</th>
                <th>Prioritas</th>
                <th>Tanggal</th>
                <th style="text-align:right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${appData.announcements.map((a, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td><strong>${a.title}</strong><br><small style="color:#64748B;">${a.details ? a.details.substring(0, 70) + '...' : ''}</small></td>
                  <td><span class="badge badge-info">${a.category}</span></td>
                  <td>
                    <span class="badge ${a.status === 'Penting' ? 'badge-danger' : (a.status === 'Agenda' ? 'badge-info' : 'badge-warning')}">${a.status}</span>
                  </td>
                  <td>${a.date}</td>
                  <td style="text-align:right;">
                    <button class="btn btn-secondary" onclick="deletePengumuman(${a.id})" style="padding:4px 8px; font-size:0.75rem; color:var(--color-danger);"><i class="fas fa-trash-alt"></i> Hapus</button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function showAddPengumumanModal() {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:640px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-bullhorn" style="color:var(--color-gold);"></i> Tambah Pengumuman Baru</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitNewPengumuman();" style="padding:24px; max-height:80vh; overflow-y:auto;">
          <div class="form-group">
            <label class="form-label">Judul Pengumuman *</label>
            <input type="text" id="new-peng-title" required placeholder="Contoh: Jadwal Posyandu Balita Bulan Desember" class="form-control">
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Kategori *</label>
              <select id="new-peng-category" class="form-control">
                <option value="Pelayanan Kependudukan">Pelayanan Kependudukan</option>
                <option value="Lingkungan">Lingkungan</option>
                <option value="Kesehatan">Kesehatan</option>
                <option value="Pemberitahuan Umum">Pemberitahuan Umum</option>
                <option value="Keagamaan">Keagamaan</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Tingkat Prioritas *</label>
              <select id="new-peng-status" class="form-control">
                <option value="Himbauan">Himbauan</option>
                <option value="Penting">Penting</option>
                <option value="Agenda">Agenda</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Isi Detail Pengumuman *</label>
            <textarea id="new-peng-details" rows="4" required placeholder="Jelaskan isi pengumuman secara lengkap..." class="form-control"></textarea>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Terbitkan Pengumuman</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function submitNewPengumuman() {
  const title = document.getElementById('new-peng-title').value;
  const category = document.getElementById('new-peng-category').value;
  const status = document.getElementById('new-peng-status').value;
  const details = document.getElementById('new-peng-details').value;
  
  const newId = appData.announcements.length > 0 ? Math.max(...appData.announcements.map(a => a.id)) + 1 : 1;
  const today = new Date();
  const dateStr = `${today.getDate()} ${['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][today.getMonth()]} ${today.getFullYear()}`;
  
  appData.announcements.unshift({
    id: newId,
    title: title,
    category: category,
    date: dateStr,
    status: status,
    details: details
  });
  
  closeModal();
  alert(`Pengumuman "${title}" berhasil diterbitkan!`);
  renderCurrentView();
}

function deletePengumuman(id) {
  if (confirm('Yakin ingin menghapus pengumuman ini?')) {
    appData.announcements = appData.announcements.filter(a => a.id !== id);
    renderCurrentView();
    alert('Pengumuman berhasil dihapus.');
  }
}

// =====================================================
// MANAJEMEN AGENDA (CRUD Fungsional)
// =====================================================
function renderAdminAgendaView() {
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Manajemen Agenda Kegiatan</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Kelola jadwal posyandu, sosialisasi, pengajian, senam, dan kegiatan masyarakat lainnya.</p>
      </div>
      <div>
        <button class="btn btn-primary" onclick="showAddAgendaModal()"><i class="fas fa-plus"></i> Tambah Agenda</button>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <span style="font-weight:700; color:var(--color-navy);"><i class="far fa-calendar-alt"></i> Total ${appData.agendas.length} Agenda Terdaftar</span>
        <button class="btn btn-secondary" onclick="navigateTo('agenda')" style="font-size:0.8rem; padding:6px 12px;"><i class="fas fa-eye"></i> Lihat di Website</button>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Kategori</th>
                <th>Tanggal & Waktu</th>
                <th>Lokasi</th>
                <th style="text-align:right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${appData.agendas.map((ag, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td><strong>${ag.title}</strong><br><small style="color:#64748B;">Oleh: ${ag.organizer}</small></td>
                  <td><span class="badge badge-info">${ag.category}</span></td>
                  <td><small>${ag.date}<br>${ag.time}</small></td>
                  <td><small>${ag.location}</small></td>
                  <td style="text-align:right;">
                    <button class="btn btn-secondary" onclick="deleteAgenda(${ag.id})" style="padding:4px 8px; font-size:0.75rem; color:var(--color-danger);"><i class="fas fa-trash-alt"></i> Hapus</button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function showAddAgendaModal() {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:680px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="far fa-calendar-alt" style="color:var(--color-gold);"></i> Tambah Agenda Kegiatan</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitNewAgenda();" style="padding:24px; max-height:80vh; overflow-y:auto;">
          <div class="form-group">
            <label class="form-label">Nama Kegiatan *</label>
            <input type="text" id="new-agenda-title" required placeholder="Contoh: Kerja Bakti Bersih Saluran Air" class="form-control">
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Kategori *</label>
              <select id="new-agenda-category" class="form-control">
                <option value="Kesehatan">Kesehatan</option>
                <option value="Lingkungan">Lingkungan</option>
                <option value="Keagamaan">Keagamaan</option>
                <option value="Olahraga">Olahraga</option>
                <option value="Pemberdayaan">Pemberdayaan</option>
                <option value="Pemerintahan">Pemerintahan</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Penyelenggara *</label>
              <input type="text" id="new-agenda-organizer" required placeholder="Contoh: Karang Taruna" class="form-control">
            </div>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Tanggal Pelaksanaan *</label>
              <input type="text" id="new-agenda-date" required placeholder="Contoh: 15 Des 2026" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Waktu Pelaksanaan *</label>
              <input type="text" id="new-agenda-time" required placeholder="Contoh: 08.00 - 12.00 WIB" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Lokasi Kegiatan *</label>
            <input type="text" id="new-agenda-location" required placeholder="Contoh: Balai RW 02 Kelurahan Tambangan" class="form-control">
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Agenda</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function submitNewAgenda() {
  const title = document.getElementById('new-agenda-title').value;
  const category = document.getElementById('new-agenda-category').value;
  const organizer = document.getElementById('new-agenda-organizer').value;
  const date = document.getElementById('new-agenda-date').value;
  const time = document.getElementById('new-agenda-time').value;
  const location = document.getElementById('new-agenda-location').value;
  
  const newId = appData.agendas.length > 0 ? Math.max(...appData.agendas.map(a => a.id)) + 1 : 1;
  
  const newAgendaObj = {
    id: newId,
    title: title,
    category: category,
    organizer: organizer,
    date: date,
    time: time,
    location: location,
    image: 'assets/img/gotong_royong.jpg',
    status: 'Akan Datang'
  };
  appData.agendas.unshift(newAgendaObj);
  if (typeof saveAgendaToSupabase === 'function') {
    saveAgendaToSupabase(newAgendaObj).then(supaId => {
      if (supaId) newAgendaObj.id = supaId;
    });
  }
  
  closeModal();
  alert(`Agenda "${title}" berhasil ditambahkan!`);
  renderCurrentView();
}

function deleteAgenda(id) {
  if (confirm('Yakin ingin menghapus agenda ini?')) {
    appData.agendas = appData.agendas.filter(a => a.id !== id);
    if (typeof deleteAgendaFromSupabase === 'function') {
      deleteAgendaFromSupabase(id);
    }
    renderCurrentView();
    alert('Agenda berhasil dihapus.');
  }
}

// =====================================================
// MANAJEMEN GALERI (CRUD Fungsional)
// =====================================================
function renderAdminGaleriView() {
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Manajemen Galeri Dokumentasi</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Kelola foto kegiatan gotong royong, posyandu, keagamaan, dan dokumentasi kegiatan lainnya.</p>
      </div>
      <div>
        <button class="btn btn-primary" onclick="showAddGaleriModal()"><i class="fas fa-plus"></i> Tambah Foto</button>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <span style="font-weight:700; color:var(--color-navy);"><i class="fas fa-images"></i> Total ${appData.gallery.length} Foto Dokumentasi</span>
        <button class="btn btn-secondary" onclick="navigateTo('galeri')" style="font-size:0.8rem; padding:6px 12px;"><i class="fas fa-eye"></i> Lihat di Website</button>
      </div>
      <div class="admin-card-body">
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:16px;">
          ${appData.gallery.map(g => `
            <div style="position:relative; border-radius:var(--radius-md); overflow:hidden; border:1px solid var(--color-border);">
              <img src="${g.image}" alt="${g.title}" style="width:100%; height:140px; object-fit:cover;">
              <div style="padding:10px;">
                <div style="font-size:0.82rem; font-weight:700; color:var(--color-navy); margin-bottom:4px;">${g.title}</div>
                <span class="badge badge-info" style="font-size:0.68rem;">${g.tag}</span>
              </div>
              <button onclick="deleteGaleri(${g.id})" style="position:absolute; top:6px; right:6px; background:rgba(239,68,68,0.9); color:#fff; border:none; border-radius:50%; width:26px; height:26px; cursor:pointer; font-size:0.7rem;" title="Hapus">
                <i class="fas fa-times"></i>
              </button>
            </div>
          `).join('')}
        </div>
      </div>
    </div>
  `;
}

function showAddGaleriModal() {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:520px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-images" style="color:var(--color-gold);"></i> Tambah Foto Galeri</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitNewGaleri();" style="padding:24px;">
          <div class="form-group">
            <label class="form-label">Judul / Keterangan Foto *</label>
            <input type="text" id="new-galeri-title" required placeholder="Contoh: Kerja Bakti Lingkungan RW 04" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Kategori / Tag *</label>
            <select id="new-galeri-tag" class="form-control">
              <option value="Kegiatan Lingkungan">Kegiatan Lingkungan</option>
              <option value="Pemerintahan">Pemerintahan</option>
              <option value="Kesehatan">Kesehatan</option>
              <option value="Pemberdayaan UMKM">Pemberdayaan UMKM</option>
              <option value="Olahraga & Komunitas">Olahraga & Komunitas</option>
              <option value="Pendidikan & Keagamaan">Pendidikan & Keagamaan</option>
            </select>
          </div>
          <div style="background:#F8FAFC; padding:14px; border-radius:8px; border:1px dashed var(--color-border); margin-bottom:16px; text-align:center;">
            <i class="fas fa-image fa-2x" style="color:#94A3B8; margin-bottom:8px;"></i>
            <p style="font-size:0.82rem; color:#64748B; margin:0;">Foto akan menggunakan gambar default dari galeri. Upload foto kustom akan tersedia saat integrasi hosting.</p>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Foto</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function submitNewGaleri() {
  const title = document.getElementById('new-galeri-title').value;
  const tag = document.getElementById('new-galeri-tag').value;
  
  const defaultImages = ['assets/img/gotong_royong.jpg', 'assets/img/musrenbang.jpg', 'assets/img/sosial_kegiatan.jpg', 'assets/img/posyandu.jpg'];
  const newId = appData.gallery.length > 0 ? Math.max(...appData.gallery.map(g => g.id)) + 1 : 1;
  
  const newGaleriObj = {
    id: newId,
    title: title,
    tag: tag,
    image: defaultImages[Math.floor(Math.random() * defaultImages.length)]
  };
  appData.gallery.unshift(newGaleriObj);
  if (typeof saveGalleryToSupabase === 'function') {
    saveGalleryToSupabase(newGaleriObj).then(supaId => {
      if (supaId) newGaleriObj.id = supaId;
    });
  }
  
  closeModal();
  alert(`Foto "${title}" berhasil ditambahkan ke galeri!`);
  renderCurrentView();
}

function deleteGaleri(id) {
  if (confirm('Yakin ingin menghapus foto ini dari galeri?')) {
    appData.gallery = appData.gallery.filter(g => g.id !== id);
    if (typeof deleteGalleryFromSupabase === 'function') {
      deleteGalleryFromSupabase(id);
    }
    renderCurrentView();
    alert('Foto berhasil dihapus dari galeri.');
  }
}

// =====================================================
// MANAJEMEN UMKM di Admin (Enhanced)
// =====================================================
function renderAdminUmkmManagementView() {
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Manajemen Direktori UMKM Tambangan</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Kelola profil usaha warga, perbarui daftar menu produk, link Google Maps, serta barcode digital.</p>
      </div>
      <div style="display:flex; gap:10px;">
        <button class="btn btn-gold" onclick="showAddUmkmModal()" style="font-size:0.85rem;"><i class="fas fa-plus"></i> + Input Data UMKM Baru</button>
        <button class="btn btn-secondary" onclick="navigateTo('umkm')" style="font-size:0.82rem;"><i class="fas fa-eye"></i> Lihat di Website</button>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <span style="font-weight:700; color:var(--color-navy);"><i class="fas fa-store"></i> Total ${appData.umkm.length} UMKM Terdaftar</span>
        <span class="badge badge-success"><i class="fas fa-database"></i> Data tersimpan di LocalStorage</span>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Usaha</th>
                <th>Kategori</th>
                <th>Pemilik</th>
                <th>Alamat & Lokasi Maps</th>
                <th>Menu / Barcode</th>
                <th style="text-align:right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${appData.umkm.map((p, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td><strong>${p.name}</strong></td>
                  <td><span class="badge badge-gold">${p.category}</span></td>
                  <td>${p.owner}</td>
                  <td>
                    <small style="display:block; max-width:200px; color:#475569;">${p.address}</small>
                    <a href="${p.mapsUrl || '#'}" target="_blank" style="color:var(--color-blue-support); font-size:0.75rem; font-weight:700;"><i class="fas fa-map-marked-alt"></i> Cek Maps</a>
                  </td>
                  <td>
                    <span class="badge badge-info"><i class="fas fa-qrcode"></i> ${(p.products && p.products.length) || 0} Menu</span>
                  </td>
                  <td style="text-align:right;">
                    <button class="btn btn-primary" onclick="navigateTo('detail_umkm', ${p.id})" style="padding:4px 8px; font-size:0.75rem;" title="Lihat Halaman UMKM">
                      <i class="fas fa-eye"></i> Lihat
                    </button>
                    <button class="btn btn-secondary" onclick="showEditUmkmModal(${p.id})" style="padding:4px 8px; font-size:0.75rem;" title="Edit Data">
                      <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-secondary" onclick="deleteUmkm(${p.id})" style="padding:4px 8px; font-size:0.75rem; color:var(--color-danger);" title="Hapus Data">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function showEditUmkmModal(id) {
  const p = appData.umkm.find(u => u.id === id);
  if (!p) return;

  const existingProducts = (p.products && p.products.length > 0)
    ? p.products
    : [{ name: '', price: '', desc: '' }];

  const menuRowsHtml = existingProducts.map(pr => `
    <div class="umkm-menu-row" style="display:grid; grid-template-columns:1.2fr 0.8fr 1.5fr auto; gap:8px; align-items:center;">
      <input type="text" class="form-control menu-name-input" required value="${(pr.name || '').replace(/"/g, '&quot;')}" placeholder="Nama menu">
      <input type="text" class="form-control menu-price-input" required value="${(pr.price || '').replace(/"/g, '&quot;')}" placeholder="Harga (cth: 15000)">
      <input type="text" class="form-control menu-desc-input" value="${(pr.desc || '').replace(/"/g, '&quot;')}" placeholder="Isi / deskripsi menu">
      <button type="button" onclick="this.parentElement.remove()" class="btn btn-secondary" style="padding:8px 10px; color:var(--color-danger);" title="Hapus baris">&times;</button>
    </div>
  `).join('');

  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:680px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-edit" style="color:var(--color-gold);"></i> Edit Data UMKM: ${p.name}</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitEditUmkm(${p.id});" style="padding:24px; max-height:80vh; overflow-y:auto;">
          <div class="form-group">
            <label class="form-label">Nama Usaha / Brand UMKM *</label>
            <input type="text" id="edit-umkm-name" required value="${p.name}" class="form-control">
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Kategori Usaha *</label>
              <select id="edit-umkm-category" class="form-control">
                ${['Kuliner & Minuman','Makanan Ringan','Kriya & Kerajinan','Jasa & Perdagangan','Pertanian & Olahan'].map(c => 
                  `<option value="${c}" ${p.category === c ? 'selected' : ''}>${c}</option>`
                ).join('')}
              </select>
            </div>
            <div class="form-group">
              <label class="form-label">Nama Pemilik Usaha *</label>
              <input type="text" id="edit-umkm-owner" required value="${p.owner}" class="form-control">
            </div>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Nomor WhatsApp *</label>
              <input type="text" id="edit-umkm-phone" required value="${p.phone}" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Jam Operasional</label>
              <input type="text" id="edit-umkm-hours" value="${p.operationalHours || ''}" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Alamat Lengkap *</label>
            <input type="text" id="edit-umkm-address" required value="${p.address}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Link Google Maps *</label>
            <input type="url" id="edit-umkm-maps" required value="${p.mapsUrl}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Link File Menu PDF (Opsional — untuk QR Code)</label>
            <input type="url" id="edit-umkm-menu-pdf" value="${p.menuPdfUrl || ''}" placeholder="https://drive.google.com/file/d/.../view" class="form-control">
            <small style="color:#64748B; font-size:0.74rem;">Jika diisi, QR Code UMKM akan langsung membuka file PDF ini saat di-scan.</small>
          </div>
          <div class="form-group">
            <label class="form-label">Deskripsi Usaha *</label>
            <textarea id="edit-umkm-desc" rows="2" required class="form-control">${p.desc}</textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Ganti Foto Usaha (Opsional)</label>
            <input type="file" accept="image/*" onchange="const f=this.files&&this.files[0]; if(f){const r=new FileReader(); r.onload=e=>{document.getElementById('edit-umkm-photo-data').value=e.target.result;}; r.readAsDataURL(f);}" class="form-control" style="padding:6px;">
            <input type="hidden" id="edit-umkm-photo-data" value="${p.image}">
          </div>
          <div class="form-group">
            <label class="form-label">Daftar Menu & Produk yang Dijual *</label>
            <div id="edit-umkm-menu-rows" style="display:flex; flex-direction:column; gap:8px; margin-bottom:8px;">
              ${menuRowsHtml}
            </div>
            <button type="button" onclick="addEditUmkmMenuRow()" class="btn btn-secondary" style="font-size:0.8rem; padding:6px 12px;">
              <i class="fas fa-plus"></i> Tambah Baris Menu
            </button>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function addEditUmkmMenuRow() {
  const container = document.getElementById('edit-umkm-menu-rows');
  if (!container) return;
  const row = document.createElement('div');
  row.className = 'umkm-menu-row';
  row.style.cssText = 'display:grid; grid-template-columns:1.2fr 0.8fr 1.5fr auto; gap:8px; align-items:center;';
  row.innerHTML = `
    <input type="text" class="form-control menu-name-input" required placeholder="Nama menu">
    <input type="text" class="form-control menu-price-input" required placeholder="Harga (cth: 15000)">
    <input type="text" class="form-control menu-desc-input" placeholder="Isi / deskripsi menu">
    <button type="button" onclick="this.parentElement.remove()" class="btn btn-secondary" style="padding:8px 10px; color:var(--color-danger);" title="Hapus baris">&times;</button>
  `;
  container.appendChild(row);
}

function submitEditUmkm(id) {
  const p = appData.umkm.find(u => u.id === id);
  if (!p) return;

  const rows = document.querySelectorAll('#edit-umkm-menu-rows .umkm-menu-row');
  const updatedProducts = Array.from(rows).map(row => {
    const pName = row.querySelector('.menu-name-input')?.value.trim();
    const pPrice = row.querySelector('.menu-price-input')?.value.trim();
    const pDesc = row.querySelector('.menu-desc-input')?.value.trim();
    if (!pName) return null;
    return {
      name: pName,
      price: typeof formatRupiahInput === 'function' ? formatRupiahInput(pPrice) : pPrice,
      desc: pDesc || 'Produk olahan lokal Kelurahan Tambangan'
    };
  }).filter(Boolean);

  if (updatedProducts.length === 0) {
    alert('Minimal harus ada 1 menu/produk yang diisi! Tidak boleh kosong semua.');
    return;
  }

  p.name = document.getElementById('edit-umkm-name').value;
  p.category = document.getElementById('edit-umkm-category').value;
  p.owner = document.getElementById('edit-umkm-owner').value;
  p.phone = document.getElementById('edit-umkm-phone').value;
  p.contact = `${p.phone} (Telah Disetujui Pemilik)`;
  p.operationalHours = document.getElementById('edit-umkm-hours').value || 'Setiap Hari 08.00 - 17.00 WIB';
  p.address = document.getElementById('edit-umkm-address').value;
  p.mapsUrl = document.getElementById('edit-umkm-maps').value;
  p.menuPdfUrl = (document.getElementById('edit-umkm-menu-pdf')?.value || '').trim();
  p.desc = document.getElementById('edit-umkm-desc').value;
  p.image = document.getElementById('edit-umkm-photo-data')?.value || p.image;
  p.products = updatedProducts;

  saveUmkmToStorage(appData.umkm);
  if (typeof updateUmkmInSupabase === 'function') {
    updateUmkmInSupabase(p);
  }
  closeModal();
  alert(`Data UMKM "${p.name}" berhasil diperbarui!`);
  renderCurrentView();
}

function deleteUmkm(id) {
  if (confirm('Apakah Anda yakin ingin menghapus data UMKM ini?')) {
    appData.umkm = appData.umkm.filter(u => u.id !== id);
    saveUmkmToStorage(appData.umkm);
    if (typeof deleteUmkmFromSupabase === 'function') {
      deleteUmkmFromSupabase(id);
    }
    renderCurrentView();
    alert('Data UMKM berhasil dihapus.');
  }
}

// =====================================================
// Generic CRUD View (for Layanan & Profil)
// =====================================================
function renderAdminLayananView() {
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Kelola Data: Layanan Administrasi</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Tambah, edit, atau hapus katalog layanan surat dan persyaratannya.</p>
      </div>
      <div>
        <button class="btn btn-primary" onclick="showAddLayananModal()"><i class="fas fa-plus"></i> Tambah Layanan Baru</button>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <span style="font-weight:700; color:var(--color-navy);"><i class="fas fa-concierge-bell"></i> Total ${appData.services.length} Layanan Terdaftar</span>
        <button class="btn btn-secondary" onclick="navigateTo('layanan')" style="font-size:0.8rem; padding:6px 12px;"><i class="fas fa-eye"></i> Lihat di Website</button>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Estimasi & Biaya</th>
                <th style="text-align:right;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${appData.services.map((s, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td><code>${s.code}</code></td>
                  <td><strong>${s.title}</strong></td>
                  <td><span class="badge badge-info">${s.category}</span></td>
                  <td><small>${s.est} • ${s.cost}</small></td>
                  <td style="text-align:right;">
                    <button class="btn btn-secondary" onclick="showEditLayananModal(${s.id})" style="padding:4px 8px; font-size:0.75rem;"><i class="fas fa-edit"></i> Edit</button>
                    <button class="btn btn-secondary" onclick="deleteLayanan(${s.id})" style="padding:4px 8px; font-size:0.75rem; color:var(--color-danger);"><i class="fas fa-trash-alt"></i></button>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function showAddLayananModal() {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:620px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-plus-circle" style="color:var(--color-gold);"></i> Tambah Layanan Administrasi</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitNewLayanan();" style="padding:24px; max-height:80vh; overflow-y:auto;">
          <div class="form-group">
            <label class="form-label">Nama Layanan *</label>
            <input type="text" id="lay-title" required placeholder="Contoh: Surat Keterangan Belum Menikah" class="form-control">
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Kode Layanan *</label>
              <input type="text" id="lay-code" required placeholder="Contoh: SKBM-07" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Kategori *</label>
              <select id="lay-cat" class="form-control">
                <option value="Kependudukan">Kependudukan</option>
                <option value="Perekonomian & UMKM">Perekonomian & UMKM</option>
                <option value="Sosial & Bantuan">Sosial & Bantuan</option>
              </select>
            </div>
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Estimasi Waktu *</label>
              <input type="text" id="lay-est" required value="15 Menit" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Biaya *</label>
              <input type="text" id="lay-cost" required value="Gratis (Rp0)" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Deskripsi Singkat *</label>
            <textarea id="lay-desc" rows="2" required class="form-control"></textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Persyaratan (Satu per baris) *</label>
            <textarea id="lay-req" rows="4" required placeholder="KTP asli & fotokopi&#10;Kartu Keluarga (KK)&#10;Surat Pengantar RT/RW" class="form-control"></textarea>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Layanan</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function submitNewLayanan() {
  const newId = appData.services.length > 0 ? Math.max(...appData.services.map(s => s.id)) + 1 : 1;
  const reqs = document.getElementById('lay-req').value.split('\n').map(r => r.trim()).filter(Boolean);
  appData.services.push({
    id: newId,
    title: document.getElementById('lay-title').value,
    code: document.getElementById('lay-code').value,
    category: document.getElementById('lay-cat').value,
    est: document.getElementById('lay-est').value,
    cost: document.getElementById('lay-cost').value,
    desc: document.getElementById('lay-desc').value,
    requirements: reqs
  });
  closeModal();
  renderCurrentView();
  alert('Layanan baru berhasil ditambahkan!');
}

function showEditLayananModal(id) {
  const s = appData.services.find(item => item.id === id);
  if (!s) return;
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:620px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-edit" style="color:var(--color-gold);"></i> Edit Layanan: ${s.title}</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitEditLayanan(${s.id});" style="padding:24px; max-height:80vh; overflow-y:auto;">
          <div class="form-group">
            <label class="form-label">Nama Layanan *</label>
            <input type="text" id="edit-lay-title" required value="${s.title}" class="form-control">
          </div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Kode Layanan *</label>
              <input type="text" id="edit-lay-code" required value="${s.code}" class="form-control">
            </div>
            <div class="form-group">
              <label class="form-label">Estimasi Waktu *</label>
              <input type="text" id="edit-lay-est" required value="${s.est}" class="form-control">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Deskripsi Singkat *</label>
            <textarea id="edit-lay-desc" rows="2" required class="form-control">${s.desc}</textarea>
          </div>
          <div class="form-group">
            <label class="form-label">Persyaratan (Satu per baris) *</label>
            <textarea id="edit-lay-req" rows="4" required class="form-control">${(s.requirements || []).join('\n')}</textarea>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function submitEditLayanan(id) {
  const s = appData.services.find(item => item.id === id);
  if (!s) return;
  s.title = document.getElementById('edit-lay-title').value;
  s.code = document.getElementById('edit-lay-code').value;
  s.est = document.getElementById('edit-lay-est').value;
  s.desc = document.getElementById('edit-lay-desc').value;
  s.requirements = document.getElementById('edit-lay-req').value.split('\n').map(r => r.trim()).filter(Boolean);
  closeModal();
  renderCurrentView();
  alert('Data layanan berhasil diperbarui!');
}

function deleteLayanan(id) {
  if (confirm('Yakin ingin menghapus layanan ini?')) {
    appData.services = appData.services.filter(item => item.id !== id);
    renderCurrentView();
    alert('Layanan berhasil dihapus.');
  }
}

function renderAdminProfilView() {
  const visi = appData.profilVisi || '"Terwujudnya Kelurahan Tambangan yang Maju, Berdaya Saing, Sehat, dan Berkelanjutan Melalui Pelayanan Publik Prima dan Partisipasi Aktif Gotong Royong Warga."';
  const misi = appData.profilMisi || '1. Meningkatkan kualitas pelayanan administrasi kependudukan yang cepat dan transparan.\n2. Mengembangkan kapasitas ekonomi lokal melalui digitalisasi UMKM Tambangan.\n3. Mewujudkan lingkungan yang bersih dan asri melalui pemilahan sampah & bank sampah.';
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Kelola Data: Profil Kelurahan</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Perbarui teks Visi & Misi Kelurahan Tambangan.</p>
      </div>
      <button class="btn btn-secondary" onclick="navigateTo('profil')" style="font-size:0.82rem;"><i class="fas fa-eye"></i> Lihat Halaman Profil</button>
    </div>
    <div class="admin-card" style="padding:26px;">
      <form onsubmit="event.preventDefault(); appData.profilVisi=document.getElementById('prof-visi').value; appData.profilMisi=document.getElementById('prof-misi').value; alert('Profil Visi & Misi berhasil disimpan!');">
        <div class="form-group">
          <label class="form-label">Visi Kelurahan Tambangan *</label>
          <textarea id="prof-visi" rows="3" required class="form-control">${visi}</textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Misi Kelurahan Tambangan *</label>
          <textarea id="prof-misi" rows="5" required class="form-control">${misi}</textarea>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan Profil</button>
      </form>
    </div>
  `;
}

function renderAdminCrudView(entityTitle, dataset) {
  return `
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Kelola Data: ${entityTitle}</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Manajemen informasi ${entityTitle} di portal Kelurahan Tambangan.</p>
      </div>
      <div>
        <span class="badge badge-demo" style="padding:8px 14px;"><i class="fas fa-info-circle"></i> Data bawaan sistem — editable saat integrasi hosting</span>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <input type="text" placeholder="Pencarian ${entityTitle}..." class="form-control" style="font-size:0.85rem; padding:8px 12px; max-width:360px;">
        <button class="btn btn-secondary" onclick="navigateTo('layanan')" style="font-size:0.8rem; padding:8px 14px;"><i class="fas fa-eye"></i> Lihat di Website</button>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Judul / Entitas</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              ${dataset.map((row, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td><strong>${row.title || row.name}</strong></td>
                  <td><span class="badge badge-info">${row.category || row.type || row.code || 'Umum'}</span></td>
                  <td><span class="badge badge-success"><i class="fas fa-globe"></i> Terbit (Live)</span></td>
                  <td>
                    <span class="badge badge-demo">Data Bawaan</span>
                  </td>
                </tr>
              `).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function renderAdminWorkflowReviewView() {
  return `
    <div style="margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div>
        <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Pengajuan & Moderasi Konten</h1>
        <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Ajukan usulan kegiatan/berita/UMKM untuk diperiksa oleh Admin Kelurahan sebelum tayang.</p>
      </div>
      <button class="btn btn-gold" onclick="showAddWorkflowModal()" style="font-size:0.85rem;">
        <i class="fas fa-plus"></i> Ajukan Usulan Konten Baru
      </button>
    </div>
    ${renderWorkflowDiagramView()}
  `;
}

function showAddWorkflowModal() {
  const html = `
    <div class="modal-backdrop show" onclick="if(event.target===this) closeModal()">
      <div class="modal-box" style="max-width:560px;">
        <div style="background:var(--color-navy); color:#fff; padding:18px 24px; display:flex; justify-content:space-between; align-items:center;">
          <h3 style="font-size:1.15rem; margin:0; font-weight:700;"><i class="fas fa-paper-plane" style="color:var(--color-gold);"></i> Ajukan Usulan Konten</h3>
          <button onclick="closeModal()" style="background:none; border:none; color:#fff; font-size:1.5rem; cursor:pointer;">&times;</button>
        </div>
        <form onsubmit="event.preventDefault(); submitNewWorkflow();" style="padding:24px;">
          <div class="form-group">
            <label class="form-label">Judul Usulan *</label>
            <input type="text" id="wf-title" required placeholder="Contoh: Kerja Bakti Bersih Sungai RW 04" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Kategori Konten *</label>
            <select id="wf-type" class="form-control">
              <option value="Agenda Kegiatan">Agenda Kegiatan</option>
              <option value="Galeri & Berita">Galeri & Berita</option>
              <option value="Direktori UMKM">Direktori UMKM</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Catatan / Deskripsi Singkat *</label>
            <textarea id="wf-note" rows="3" required placeholder="Jelaskan detail usulan konten Anda..." class="form-control"></textarea>
          </div>
          <div style="display:flex; justify-content:flex-end; gap:10px;">
            <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Kirim ke Antrian Review</button>
          </div>
        </form>
      </div>
    </div>
  `;
  document.getElementById('modal-container').innerHTML = html;
}

function submitNewWorkflow() {
  const title = document.getElementById('wf-title').value;
  const type = document.getElementById('wf-type').value;
  const note = document.getElementById('wf-note').value;
  const submitter = (typeof currentAuthUser !== 'undefined' && currentAuthUser) ? currentAuthUser.email : 'Kontributor';
  const today = new Date();
  const dateStr = `${today.getDate()} ${['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][today.getMonth()]} ${today.getFullYear()}`;

  appData.contentWorkflow.unshift({
    id: 'WF-' + Math.floor(100 + Math.random() * 900),
    title,
    submitter,
    type,
    date: dateStr,
    status: 'Menunggu Pemeriksaan',
    note
  });

  closeModal();
  alert('Usulan konten berhasil dikirim dan masuk ke antrian review Admin!');
  navigateTo('admin_dashboard');
}

function renderAdminAspirationsView() {
  const list = appData.aspirations || [];
  return `
    <div style="margin-bottom:24px;">
      <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Aspirasi & Masukan Warga</h1>
      <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Daftar aspirasi yang dikirim masyarakat melalui halaman Kontak (tersimpan di Supabase).</p>
    </div>

    <div class="admin-card">
      <div class="admin-card-header" style="background:#F8FAFC;">
        <span style="font-weight:700; color:var(--color-navy);"><i class="fas fa-comments"></i> Total ${list.length} Aspirasi Masuk</span>
      </div>
      <div class="admin-card-body" style="padding:0;">
        <div class="data-table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Pengirim</th>
                <th>Wilayah RW</th>
                <th>Kategori</th>
                <th>Isi Aspirasi</th>
              </tr>
            </thead>
            <tbody>
              ${list.length > 0 ? list.map((a, idx) => `
                <tr>
                  <td>${idx + 1}</td>
                  <td><strong>${a.sender_name}</strong></td>
                  <td><span class="badge badge-info">${a.rw_area}</span></td>
                  <td>${a.category}</td>
                  <td>${a.message}</td>
                </tr>
              `).join('') : `
                <tr><td colspan="5" style="text-align:center; color:#64748B; padding:24px;">Belum ada aspirasi warga yang masuk.</td></tr>
              `}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;
}

function renderAdminSettingsView() {
  return `
    <div style="margin-bottom:24px;">
      <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Pengaturan Website Kelurahan Tambangan</h1>
      <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Konfigurasi identitas resmi, jam pelayanan loket, dan tautan media publikasi kelurahan.</p>
    </div>

    <div class="admin-card" style="padding:28px;">
      <form onsubmit="event.preventDefault(); alert('Pengaturan konfigurasi berhasil disimpan.');">
        <div class="form-group">
          <label class="form-label">Nama Wilayah Kelurahan</label>
          <input type="text" value="Kelurahan Tambangan" class="form-control" readonly>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
          <div class="form-group">
            <label class="form-label">Kecamatan</label>
            <input type="text" value="Mijen" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label class="form-label">Kota / Daerah</label>
            <input type="text" value="Kota Semarang, Jawa Tengah" class="form-control" readonly>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Program Kolaborasi Akademik</label>
          <input type="text" value="KKN Tematik Periode 38 Universitas Wahid Hasyim Semarang" class="form-control" readonly>
        </div>
        <div class="form-group">
          <label class="form-label">Jam Operasional Pelayanan</label>
          <input type="text" value="Senin - Kamis: 08.00 - 15.30 WIB | Jumat: 08.00 - 14.30 WIB" class="form-control">
        </div>
        <hr style="margin:20px 0; border:none; border-top:1px solid var(--color-border);">
        <h3 style="font-size:1.05rem; color:var(--color-navy); font-weight:700; margin-bottom:14px;">Statistik Wilayah di Beranda</h3>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
          <div class="form-group">
            <label class="form-label">Estimasi Jiwa Penduduk</label>
            <input type="text" id="stat-penduduk" value="${appData.stats.penduduk}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Estimasi Kepala Keluarga</label>
            <input type="text" id="stat-kk" value="${appData.stats.kk}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Struktur RW / RT</label>
            <input type="text" id="stat-rtrw" value="${appData.stats.rtrw}" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Jumlah UMKM Binaan</label>
            <input type="text" id="stat-umkm" value="${appData.stats.umkmCount}" class="form-control">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Ganti Foto Selayang Pandang Beranda (Opsional)</label>
          <input type="file" accept="image/*" onchange="const f=this.files&&this.files[0]; if(f){const r=new FileReader(); r.onload=e=>{appData.homeImage=e.target.result; localStorage.setItem('tambangan_home_image', e.target.result);}; r.readAsDataURL(f);}" class="form-control" style="padding:6px;">
          <small style="color:#64748B;">Foto yang dipilih langsung menggantikan gambar di bagian Selayang Pandang Beranda.</small>
        </div>
        <button type="submit" onclick="appData.stats={penduduk:document.getElementById('stat-penduduk').value, kk:document.getElementById('stat-kk').value, rtrw:document.getElementById('stat-rtrw').value, umkmCount:document.getElementById('stat-umkm').value}; localStorage.setItem('tambangan_stats', JSON.stringify(appData.stats));" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengaturan</button>
      </form>
    </div>
  `;
}

function renderAdminActivityView() {
  return `
    <div style="margin-bottom:24px;">
      <h1 style="font-size:1.55rem; font-weight:800; color:var(--color-navy); margin-bottom:4px;">Log Audit & Aktivitas Pengguna</h1>
      <p style="color:var(--color-neutral-gray); font-size:0.88rem;">Pencatatan riwayat perubahan data demi keamanan dan akuntabilitas tata kelola sistem.</p>
    </div>

    <div class="admin-card" style="padding:24px;">
      <div style="display:flex; flex-direction:column; gap:14px; font-size:0.86rem;">
        <div style="display:flex; gap:12px; align-items:center;">
          <span style="width:8px; height:8px; border-radius:50%; background:var(--color-success);"></span>
          <span style="color:#64748B;">Hari Ini 09:15 WIB</span>
          <div><strong>Operator Kelurahan</strong> memperbarui dokumen persyaratan <em>Surat Keterangan Usaha (SKU)</em>.</div>
        </div>
        <div style="display:flex; gap:12px; align-items:center;">
          <span style="width:8px; height:8px; border-radius:50%; background:var(--color-blue-support);"></span>
          <span style="color:#64748B;">Kemarin 14:30 WIB</span>
          <div><strong>Super Admin</strong> menyetujui artikel warta: <em>Musrenbang Kelurahan Tambangan 2027</em>.</div>
        </div>
        <div style="display:flex; gap:12px; align-items:center;">
          <span style="width:8px; height:8px; border-radius:50%; background:var(--color-gold);"></span>
          <span style="color:#64748B;">17 Nov 11:20 WIB</span>
          <div><strong>Fajar Nugraha (Karang Taruna)</strong> mengunggah 4 foto dokumentasi kerja bakti saluran air.</div>
        </div>
      </div>
    </div>
  `;
}
