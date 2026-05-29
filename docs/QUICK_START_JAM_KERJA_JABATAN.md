# QUICK START - Jam Kerja per Jabatan

## 🚀 Setup 5 Menit

### Step 1: Jalankan SQL Schema (30 detik)
```sql
-- Buka HeidiSQL, jalankan file ini:
source c:\laragon\www\payrol_ryanctr\database_schema_jabatan_jam_kerja.sql;

-- Atau copy-paste query dari file tersebut ke SQL tab
```

### Step 2: Verifikasi Tabel Dibuat (10 detik)
```sql
-- Check tabel exists
SHOW TABLES LIKE 'tb_jabatan_jam_kerja';

-- Check struktur
DESCRIBE tb_jabatan_jam_kerja;

-- Check data sample (jika ada)
SELECT * FROM tb_jabatan_jam_kerja;
```

### Step 3: Buka Menu (10 detik)
```
URL: http://localhost/payrol_ryanctr/Back_JabatanJamKerja
```

Menu sudah otomatis muncul di sidebar:
```
📊 Jam Kerja
  ├── 📋 Template Jam Kerja
  ├── 👤 Assign ke Karyawan
  └── 💼 Jam Kerja per Jabatan  ← NEW!
```

### Step 4: Assign Template ke Jabatan (2 menit)
1. Klik tombol **"Atur"** pada jabatan mana saja
2. Klik **"Tambah Jam Kerja"**
3. Pilih 1 atau lebih template dari dropdown
4. Klik **"Simpan"**
5. Lihat card muncul dengan toggle switch

### Step 5: Test Toggle Switch (30 detik)
1. Klik toggle switch ON (hijau) ✅
2. Refresh halaman → status tetap hijau
3. Klik toggle switch OFF (abu-abu) ❌
4. Refresh halaman → status tetap abu-abu

---

## ✅ Verifikasi Cepat

### Test 1: Lihat Daftar Jabatan
```
URL: /Back_JabatanJamKerja
Harus muncul: DataTables dengan kolom Jabatan, Jml Karyawan, Jam Kerja
```

### Test 2: Assign Template
```
1. Klik "Atur" pada jabatan "Staff IT"
2. Klik "Tambah Jam Kerja"
3. Pilih template "Security baru"
4. Simpan
5. Harus muncul card hijau dengan toggle ON
```

### Test 3: Toggle Active/Inactive
```sql
-- Before toggle
SELECT * FROM tb_jabatan_jam_kerja WHERE jabatan_jam_kerja_id = 1;
-- active = 'Y'

-- Klik toggle switch OFF di browser

-- After toggle
SELECT * FROM tb_jabatan_jam_kerja WHERE jabatan_jam_kerja_id = 1;
-- active = 'N'
```

### Test 4: Hapus Assignment
```
1. Klik tombol Delete (ikon sampah merah)
2. Confirm "Ya, Hapus"
3. Card hilang dari halaman
4. Template masih ada di master (tidak terhapus)
```

### Test 5: Absensi Menggunakan Jam Kerja Jabatan
```sql
-- Setup
UPDATE tb_karyawan SET jabatan = 'Staff IT' WHERE karyawan_id = 1;

INSERT INTO tb_jabatan_jam_kerja (jabatan, jam_kerja_master_id, active)
VALUES ('Staff IT', 1, 'Y');

-- Test scan absen karyawan_id = 1
-- Sistem harus detect jam kerja dari jabatan "Staff IT"
```

---

## 🎯 Skenario Penggunaan

### Skenario 1: Shift Bergantian (Security)
```
Jabatan: Security
Template:
  ✅ Shift Pagi (07:00-15:00) - ACTIVE
  ❌ Shift Siang (15:00-23:00) - INACTIVE  
  ❌ Shift Malam (23:00-07:00) - INACTIVE

Cara pakai:
- Minggu ini: Aktifkan "Shift Pagi", nonaktifkan yang lain
- Minggu depan: Toggle off "Shift Pagi", toggle on "Shift Siang"
- Tidak perlu delete/re-assign
```

### Skenario 2: Hari Kerja Normal (Staff IT)
```
Jabatan: Staff IT
Template:
  ✅ Reguler Senin-Jumat (08:00-17:00) - ACTIVE
  ❌ Weekend (09:00-15:00) - INACTIVE

Semua staff IT otomatis pakai jadwal yang sama
Tidak perlu assign 1 per 1
```

### Skenario 3: Multi-Shift Aktif Bersamaan
```
Jabatan: Customer Service
Template:
  ✅ Shift Pagi - ACTIVE (untuk CS grup A)
  ✅ Shift Siang - ACTIVE (untuk CS grup B)
  ✅ Shift Malam - ACTIVE (untuk CS grup C)

Catatan: Jika lebih dari 1 template aktif, sistem ambil yang pertama
Solusi: Gunakan jadwal spesifik untuk override
```

---

## 📋 Checklist Implementasi

### Database
- [ ] Tabel `tb_jabatan_jam_kerja` sudah dibuat
- [ ] Foreign key ke `tb_jam_kerja_master` OK
- [ ] Unique constraint untuk mencegah duplikasi OK
- [ ] Sample data ter-insert (opsional)

### Backend
- [ ] Controller `Back_JabatanJamKerja.php` ada di `application/controllers/`
- [ ] Model `M_JabatanJamKerja.php` ada di `application/models/`
- [ ] Method `get_jam_kerja_by_jabatan_hari()` sudah dibuat
- [ ] M_Absen.php sudah diupdate dengan priority logic

### Frontend
- [ ] View `V_Index.php` bisa diakses
- [ ] View `V_Assign.php` bisa diakses
- [ ] JavaScript `V_Assign_js.php` loaded
- [ ] Toggle switch bekerja (AJAX)
- [ ] Save button bekerja (AJAX)
- [ ] Delete button bekerja (AJAX)

### Menu
- [ ] Sidebar menu "Jam Kerja per Jabatan" muncul
- [ ] Link mengarah ke `/Back_JabatanJamKerja`
- [ ] Active state detection OK

---

## 🐛 Debugging Tips

### Console Browser (F12)
```javascript
// Check jQuery loaded
typeof jQuery

// Check AJAX request
// Network tab → XHR → Lihat request/response

// Check error JavaScript
// Console tab → Lihat error merah
```

### SQL Query Manual
```sql
-- Lihat semua assignment
SELECT 
  jjk.*,
  jkm.nama_template,
  jkm.keterangan
FROM tb_jabatan_jam_kerja jjk
INNER JOIN tb_jam_kerja_master jkm ON jjk.jam_kerja_master_id = jkm.jam_kerja_master_id
ORDER BY jjk.jabatan, jjk.active DESC;

-- Lihat jam kerja aktif per jabatan
SELECT 
  jjk.jabatan,
  jkm.nama_template,
  jk.hari,
  jk.jam_masuk,
  jk.jam_telat,
  jk.jam_pulang
FROM tb_jabatan_jam_kerja jjk
INNER JOIN tb_jam_kerja_master jkm ON jjk.jam_kerja_master_id = jkm.jam_kerja_master_id
INNER JOIN tb_jam_kerja jk ON jkm.jam_kerja_master_id = jk.jam_kerja_master_id
WHERE jjk.active = 'Y'
  AND jk.active = 'Y'
ORDER BY jjk.jabatan, jk.hari;
```

### PHP Debug
```php
// Di M_Absen::proses_scan_masuk()
echo '<pre>';
var_dump($jabatan_jam_kerja);
var_dump($jam_masuk_seharusnya);
var_dump($shift_info);
die;
```

---

## 📊 Query Monitoring

### Statistik Jabatan
```sql
SELECT 
  k.jabatan,
  COUNT(DISTINCT k.karyawan_id) AS total_karyawan,
  COUNT(CASE WHEN jjk.active = 'Y' THEN 1 END) AS jam_kerja_aktif,
  COUNT(CASE WHEN jjk.active = 'N' THEN 1 END) AS jam_kerja_nonaktif
FROM tb_karyawan k
LEFT JOIN tb_jabatan_jam_kerja jjk ON k.jabatan = jjk.jabatan
GROUP BY k.jabatan;
```

### Jabatan Tanpa Jam Kerja
```sql
SELECT DISTINCT k.jabatan
FROM tb_karyawan k
LEFT JOIN tb_jabatan_jam_kerja jjk ON k.jabatan = jjk.jabatan
WHERE jjk.jabatan_jam_kerja_id IS NULL;
```

### Template Paling Banyak Dipakai
```sql
SELECT 
  jkm.nama_template,
  COUNT(DISTINCT jjk.jabatan) AS jumlah_jabatan,
  COUNT(CASE WHEN jjk.active = 'Y' THEN 1 END) AS aktif,
  COUNT(CASE WHEN jjk.active = 'N' THEN 1 END) AS nonaktif
FROM tb_jam_kerja_master jkm
LEFT JOIN tb_jabatan_jam_kerja jjk ON jkm.jam_kerja_master_id = jjk.jam_kerja_master_id
GROUP BY jkm.jam_kerja_master_id
ORDER BY jumlah_jabatan DESC;
```

---

## 💡 Perbandingan Sistem

### ❌ Sistem Lama (Per Karyawan)
```
100 karyawan = 100x assign individual
Update jam kerja = update 100 record
Ribet dan tidak efisien
```

### ✅ Sistem Baru (Per Jabatan)
```
100 karyawan di 5 jabatan = 5x assign saja
Update jam kerja = update 1 record per jabatan
Simpel dan scalable
```

### 🎯 Best Practice
```
Gunakan kombinasi:
1. Jadwal spesifik → untuk kasus khusus (cuti, izin, shift berubah)
2. Jam kerja jabatan → untuk default harian mayoritas karyawan
3. Jam kerja individual → untuk karyawan dengan jadwal unik permanen
```

---

## ✨ Kesimpulan

### Keuntungan Sistem Jabatan:
1. ⚡ **Lebih Cepat**: Assign 1x untuk semua karyawan di jabatan yang sama
2. 🔄 **Mudah Update**: Ubah jam kerja jabatan, semua karyawan otomatis ikut
3. 🎛️ **Fleksibel**: Toggle switch untuk shift bergantian
4. 📊 **Terorganisir**: Data terpusat per jabatan
5. 🔧 **Scalable**: Mudah tambah karyawan baru (otomatis ikut jadwal jabatan)

### Next Steps:
1. ✅ Setup database
2. ✅ Test basic CRUD
3. ✅ Test toggle switch
4. ✅ Integration test dengan absensi
5. 📝 Training user untuk penggunaan

---

**Ready to Test?** 🚀
Mulai dari Step 1 di atas!

