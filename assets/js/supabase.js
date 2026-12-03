// Konfigurasi Supabase untuk Portal Pendamping Digital Kelurahan Tambangan
const SUPABASE_URL = 'https://txehubnmevdgyqcaysdo.supabase.co';
const SUPABASE_ANON_KEY = 'sb_publishable_Z5RKGEJCSmzU6Hzvx1amnQ_vanM-Yf8';

let supabaseClient = null;
if (typeof window.supabase !== 'undefined') {
  supabaseClient = window.supabase.createClient(SUPABASE_URL, SUPABASE_ANON_KEY);
  console.log('Supabase connected to portal-tambangan!');
}

function isSupabaseReady() {
  return supabaseClient !== null;
}

// =====================================================
// SYNC DATA DARI SUPABASE SAAT WEBSITE DIBUKA
// =====================================================
async function syncDataFromSupabase() {
  if (!isSupabaseReady()) return;

  try {
    // 1. Ambil data UMKM + produknya
    const { data: umkmRows, error: umkmErr } = await supabaseClient
      .from('umkm')
      .select('*, umkm_products(*)')
      .order('id', { ascending: false });

    if (!umkmErr && umkmRows && umkmRows.length > 0) {
      appData.umkm = umkmRows.map(u => ({
        id: u.id,
        name: u.name,
        category: u.category,
        owner: u.owner,
        phone: u.phone,
        contact: `${u.phone} (Telah Disetujui Pemilik)`,
        image: u.image_url || 'assets/img/umkm_pelatihan.jpg',
        desc: u.description || '',
        address: u.address,
        mapsUrl: u.maps_url || 'https://maps.google.com/?q=Tambangan+Mijen+Semarang',
        menuPdfUrl: u.menu_pdf_url || '',
        operationalHours: u.operational_hours || 'Setiap Hari 08.00 - 17.00 WIB',
        products: (u.umkm_products || []).map(pr => ({
          id: pr.id,
          name: pr.product_name,
          price: pr.price,
          desc: pr.description || ''
        }))
      }));
    }

    // 2. Ambil data Agenda
    const { data: agendaRows, error: agendaErr } = await supabaseClient
      .from('agendas')
      .select('*')
      .order('id', { ascending: false });

    if (!agendaErr && agendaRows && agendaRows.length > 0) {
      appData.agendas = agendaRows.map(a => ({
        id: a.id,
        title: a.title,
        category: a.category,
        date: a.date_str,
        time: a.time_str,
        location: a.location,
        organizer: a.organizer,
        image: a.image_url || 'assets/img/gotong_royong.jpg',
        status: a.status || 'Akan Datang'
      }));
    }

    // 3. Ambil data Galeri
    const { data: galleryRows, error: galleryErr } = await supabaseClient
      .from('gallery')
      .select('*')
      .order('id', { ascending: false });

    if (!galleryErr && galleryRows && galleryRows.length > 0) {
      appData.gallery = galleryRows.map(g => ({
        id: g.id,
        title: g.title,
        tag: g.tag,
        image: g.image_url || 'assets/img/gotong_royong.jpg'
      }));
    }

    // 4. Ambil data Aspirasi Warga
    const { data: aspRows, error: aspErr } = await supabaseClient
      .from('aspirations')
      .select('*')
      .order('id', { ascending: false });

    if (!aspErr && aspRows) {
      appData.aspirations = aspRows;
    }

    // 5. Ambil data Profil Akun (Super Admin, Admin, Kontributor)
    const { data: profRows, error: profErr } = await supabaseClient
      .from('profiles')
      .select('*')
      .order('created_at', { ascending: false });

    if (!profErr && profRows && profRows.length > 0) {
      appData.users = profRows.map(p => ({
        id: p.id,
        name: p.full_name || p.email,
        username: p.email,
        role: p.role === 'super_admin' ? 'Super Admin' : (p.role === 'admin' ? 'Admin / Operator' : 'Kontributor'),
        rawRole: p.role,
        status: 'Aktif',
        joined: p.created_at ? new Date(p.created_at).toLocaleDateString('id-ID') : '-'
      }));
    }

    renderCurrentView();
  } catch (err) {
    console.error('Gagal sinkronisasi Supabase:', err);
  }
}

// =====================================================
// HELPER SIMPAN & HAPUS UMKM KE SUPABASE
// =====================================================
async function saveUmkmToSupabase(umkmObj) {
  if (!isSupabaseReady()) return null;
  const { data: inserted, error } = await supabaseClient
    .from('umkm')
    .insert([{
      name: umkmObj.name,
      category: umkmObj.category,
      owner: umkmObj.owner,
      phone: umkmObj.phone,
      address: umkmObj.address,
      maps_url: umkmObj.mapsUrl,
      menu_pdf_url: umkmObj.menuPdfUrl || null,
      operational_hours: umkmObj.operationalHours,
      image_url: umkmObj.image,
      description: umkmObj.desc
    }])
    .select()
    .single();

  if (error || !inserted) {
    console.error('Gagal simpan UMKM:', error);
    return null;
  }

  if (umkmObj.products && umkmObj.products.length > 0) {
    const productRows = umkmObj.products.map(p => ({
      umkm_id: inserted.id,
      product_name: p.name,
      price: p.price,
      description: p.desc || 'Produk olahan lokal Kelurahan Tambangan'
    }));
    await supabaseClient.from('umkm_products').insert(productRows);
  }

  return inserted.id;
}

async function deleteUmkmFromSupabase(id) {
  if (!isSupabaseReady()) return;
  await supabaseClient.from('umkm').delete().eq('id', id);
}

async function updateUmkmInSupabase(umkmObj) {
  if (!isSupabaseReady()) return;
  await supabaseClient
    .from('umkm')
    .update({
      name: umkmObj.name,
      category: umkmObj.category,
      owner: umkmObj.owner,
      phone: umkmObj.phone,
      address: umkmObj.address,
      maps_url: umkmObj.mapsUrl,
      menu_pdf_url: umkmObj.menuPdfUrl || null,
      operational_hours: umkmObj.operationalHours,
      image_url: umkmObj.image,
      description: umkmObj.desc
    })
    .eq('id', umkmObj.id);

  await supabaseClient.from('umkm_products').delete().eq('umkm_id', umkmObj.id);
  if (umkmObj.products && umkmObj.products.length > 0) {
    const productRows = umkmObj.products.map(p => ({
      umkm_id: umkmObj.id,
      product_name: p.name,
      price: p.price,
      description: p.desc || 'Produk olahan lokal Kelurahan Tambangan'
    }));
    await supabaseClient.from('umkm_products').insert(productRows);
  }
}

async function saveAspirationToSupabase(senderName, rwArea, category, message) {
  if (!isSupabaseReady()) return false;
  const { error } = await supabaseClient
    .from('aspirations')
    .insert([{ sender_name: senderName, rw_area: rwArea, category, message }]);
  return !error;
}

async function saveAgendaToSupabase(ag) {
  if (!isSupabaseReady()) return null;
  const { data, error } = await supabaseClient
    .from('agendas')
    .insert([{
      title: ag.title,
      category: ag.category,
      date_str: ag.date,
      time_str: ag.time,
      location: ag.location,
      organizer: ag.organizer,
      image_url: ag.image,
      status: ag.status || 'Akan Datang'
    }])
    .select()
    .single();
  return (!error && data) ? data.id : null;
}

async function deleteAgendaFromSupabase(id) {
  if (!isSupabaseReady()) return;
  await supabaseClient.from('agendas').delete().eq('id', id);
}

async function saveGalleryToSupabase(g) {
  if (!isSupabaseReady()) return null;
  const { data, error } = await supabaseClient
    .from('gallery')
    .insert([{
      title: g.title,
      tag: g.tag,
      image_url: g.image
    }])
    .select()
    .single();
  return (!error && data) ? data.id : null;
}

async function deleteGalleryFromSupabase(id) {
  if (!isSupabaseReady()) return;
  await supabaseClient.from('gallery').delete().eq('id', id);
}

async function submitAspirasiWarga(formEl) {
  const name = document.getElementById('asp-name')?.value || '';
  const rw = document.getElementById('asp-rw')?.value || '';
  const cat = document.getElementById('asp-cat')?.value || '';
  const msg = document.getElementById('asp-msg')?.value || '';

  if (typeof saveAspirationToSupabase === 'function') {
    await saveAspirationToSupabase(name, rw, cat, msg);
  }
  alert('Terima kasih! Aspirasi Anda telah tersimpan dan akan ditindaklanjuti oleh Kelurahan Tambangan.');
  formEl.reset();
}

// =====================================================
// SUPABASE AUTH (LOGIN / LOGOUT ADMIN & KONTRIBUTOR)
// =====================================================
let currentAuthUser = null;

async function fetchUserRole(user) {
  if (!user || !isSupabaseReady()) return 'super_admin';
  const { data, error } = await supabaseClient
    .from('profiles')
    .select('role')
    .eq('id', user.id)
    .single();
  if (!error && data && data.role) {
    return data.role;
  }
  return 'super_admin';
}

async function checkAuthSession() {
  if (!isSupabaseReady()) return;
  const { data: { session } } = await supabaseClient.auth.getSession();
  currentAuthUser = session ? session.user : null;
  if (currentAuthUser) {
    appData.activeRole = await fetchUserRole(currentAuthUser);
  }
  supabaseClient.auth.onAuthStateChange(async (_event, session) => {
    currentAuthUser = session ? session.user : null;
    if (currentAuthUser) {
      appData.activeRole = await fetchUserRole(currentAuthUser);
    }
    if (appData.activeView.startsWith('admin_')) {
      renderCurrentView();
    }
  });
}

async function loginWithSupabase(email, password) {
  if (!isSupabaseReady()) {
    alert('Supabase belum siap.');
    return;
  }
  const { data, error } = await supabaseClient.auth.signInWithPassword({ email, password });
  if (error) {
    alert('Login gagal: ' + error.message);
    return;
  }
  const role = await fetchUserRole(data.user);
  if (appData.selectedLoginPortal && role !== appData.selectedLoginPortal) {
    await supabaseClient.auth.signOut();
    currentAuthUser = null;
    alert(`Akses ditolak! Akun Anda terdaftar sebagai "${role}", silakan masuk melalui portal yang sesuai.`);
    return;
  }

  currentAuthUser = data.user;
  appData.activeRole = role;
  renderCurrentView();
}

async function logoutFromSupabase() {
  if (isSupabaseReady()) {
    await supabaseClient.auth.signOut();
  }
  currentAuthUser = null;
  navigateTo('home');
}

// =====================================================
// MANAJEMEN AKUN DARI DASHBOARD SUPER ADMIN
// =====================================================
async function createAccountInSupabase(name, email, password, roleValue) {
  if (!isSupabaseReady()) return { ok: false, msg: 'Supabase belum siap.' };
  const { data, error } = await supabaseClient.auth.signUp({ email, password });
  if (error) return { ok: false, msg: error.message };

  if (data && data.user) {
    await supabaseClient.from('profiles').insert([{
      id: data.user.id,
      email: email,
      full_name: name,
      role: roleValue
    }]);
    await syncDataFromSupabase();
    return { ok: true, id: data.user.id };
  }
  return { ok: false, msg: 'Gagal membuat akun.' };
}

async function updateUserRoleInSupabase(userId, newRole) {
  if (!isSupabaseReady()) return;
  await supabaseClient.from('profiles').update({ role: newRole }).eq('id', userId);
}

async function resetPasswordViaSupabase(email) {
  if (!isSupabaseReady()) {
    alert('Fitur reset password membutuhkan koneksi Supabase.');
    return;
  }
  const { error } = await supabaseClient.auth.resetPasswordForEmail(email);
  if (error) {
    alert('Gagal mengirim email reset password: ' + error.message);
  } else {
    alert(`Link reset password telah dikirim ke email ${email}!`);
  }
}

async function deleteUserProfileInSupabase(userId) {
  if (!isSupabaseReady()) return;
  await supabaseClient.from('profiles').delete().eq('id', userId);
}

window.showToast = function(message, type = 'info') {
  let container = document.getElementById('app-toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'app-toast-container';
    document.body.appendChild(container);
  }
  const toast = document.createElement('div');
  toast.className = `app-toast ${type}`;
  const icon = type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle';
  const color = type === 'success' ? '#10B981' : type === 'error' ? '#DC2626' : type === 'warning' ? '#F59E0B' : '#991B1B';
  toast.innerHTML = `<i class="fas ${icon}" style="color:${color}; font-size:1.1rem; margin-top:2px;"></i><div style="flex:1; white-space:pre-line;">${message}</div>`;
  container.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(30px)';
    toast.style.transition = 'all 0.25s ease';
    setTimeout(() => toast.remove(), 260);
  }, 4200);
};
