-- Aktifkan Row Level Security (RLS) untuk semua tabel
-- Jalankan script ini di Supabase -> SQL Editor -> New Query -> Run

ALTER TABLE umkm ENABLE ROW LEVEL SECURITY;
ALTER TABLE umkm_products ENABLE ROW LEVEL SECURITY;
ALTER TABLE agendas ENABLE ROW LEVEL SECURITY;
ALTER TABLE gallery ENABLE ROW LEVEL SECURITY;
ALTER TABLE aspirations ENABLE ROW LEVEL SECURITY;
ALTER TABLE profiles ENABLE ROW LEVEL SECURITY;

-- 1. UMKM: Publik bisa baca, hanya user login yang bisa ubah/hapus
CREATE POLICY "Public read umkm" ON umkm FOR SELECT USING (true);
CREATE POLICY "Auth write umkm" ON umkm FOR ALL TO authenticated USING (true) WITH CHECK (true);

-- 2. UMKM Products: Publik bisa baca, hanya user login yang bisa ubah/hapus
CREATE POLICY "Public read umkm_products" ON umkm_products FOR SELECT USING (true);
CREATE POLICY "Auth write umkm_products" ON umkm_products FOR ALL TO authenticated USING (true) WITH CHECK (true);

-- 3. Agendas: Publik bisa baca, hanya user login yang bisa ubah/hapus
CREATE POLICY "Public read agendas" ON agendas FOR SELECT USING (true);
CREATE POLICY "Auth write agendas" ON agendas FOR ALL TO authenticated USING (true) WITH CHECK (true);

-- 4. Gallery: Publik bisa baca, hanya user login yang bisa ubah/hapus
CREATE POLICY "Public read gallery" ON gallery FOR SELECT USING (true);
CREATE POLICY "Auth write gallery" ON gallery FOR ALL TO authenticated USING (true) WITH CHECK (true);

-- 5. Aspirations: Publik bisa kirim aspirasi, hanya user login yang bisa baca/kelola
CREATE POLICY "Public insert aspirations" ON aspirations FOR INSERT WITH CHECK (true);
CREATE POLICY "Auth read/manage aspirations" ON aspirations FOR ALL TO authenticated USING (true) WITH CHECK (true);

-- 6. Profiles: Hanya user login yang bisa baca & kelola akun/role
CREATE POLICY "Auth manage profiles" ON profiles FOR ALL TO authenticated USING (true) WITH CHECK (true);
