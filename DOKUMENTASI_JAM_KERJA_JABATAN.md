# DOKUMENTASI SISTEM JAM KERJA PER JABATAN

## 📋 Ringkasan
Sistem ini memungkinkan pengaturan jam kerja berdasarkan **jabatan**, bukan per karyawan. Lebih efisien karena:
- 1 jabatan → banyak template jam kerja
- Semua karyawan dengan jabatan yang sama otomatis mengikuti jam kerja jabatannya
- Toggle switch untuk mengaktifkan/menonaktifkan template tertentu

## 🎯 Fitur Utama

### 1. **Input Jabatan**
- Sistem otomatis mendeteksi semua jabatan dari tabel `tb_karyawan`
- Menampilkan statistik: jumlah karyawan, jam kerja aktif/nonaktif

### 2. **Multiple Select Jam Kerja**
- Bisa assign banyak template jam kerja ke 1 jabatan
- Toggle switch untuk aktif/nonaktif tanpa perlu hapus data
- Berguna untuk shift work: pagi/siang/malam

### 3. **Sistem Membaca Jam Kerja dari Jabatan**
- Lebih sederhana: tidak perlu assign per karyawan
- Assign sekali ke jabatan, semua karyawan otomatis ikut

### 4. **Multi-Template per Jabatan**
- 1 jabatan bisa punya banyak jam kerja (shift berbeda)
- Status active/inactive untuk kontrol fleksibel

## 🔧 Struktur Database

### Tabel: `tb_jabatan_jam_kerja`
```sql
CREATE TABLE `tb_jabatan_jam_kerja` (
  `jabatan_jam_kerja_id` int(11) NOT NULL AUTO_INCREMENT,
  `jabatan` varchar(100) NOT NULL,
  `jam_kerja_master_id` int(11) NOT NULL,
  `active` enum('Y','N') DEFAULT 'Y',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`jabatan_jam_kerja_id`),
  UNIQUE KEY `unique_jabatan_template` (`jabatan`,`jam_kerja_master_id`),
  KEY `idx_jabatan` (`jabatan`),
  KEY `idx_jam_kerja_master_id` (`jam_kerja_master_id`),
  KEY `idx_active` (`active`),
  CONSTRAINT `fk_jabatan_jam_kerja_master` 
    FOREIGN KEY (`jam_kerja_master_id`) 
    REFERENCES `tb_jam_kerja_master` (`jam_kerja_master_id`) 
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**Kolom Penting:**
- `jabatan`: Nama jabatan (dari tb_karyawan.jabatan)
- `jam_kerja_master_id`: ID template jam kerja
- `active`: Status Y/N (untuk toggle switch)
- `created_at`, `updated_at`: Tracking waktu

**Constraints:**
- **UNIQUE KEY**: Mencegah duplikasi jabatan + template yang sama
- **FOREIGN KEY**: Cascade delete jika template dihapus

## 📂 Struktur File

### Controller
**File**: `application/controllers/Back_JabatanJamKerja.php`

**Method:**
1. `index()` - Menampilkan daftar semua jabatan dengan statistik
2. `assign($jabatan)` - Form untuk assign template ke jabatan
3. `get_data()` - AJAX get available templates
4. `save()` - Simpan multiple template assignment
5. `toggle()` - AJAX toggle active/inactive
6. `delete()` - Hapus assignment (bukan delete template)
7. `get_detail()` - AJAX get jam kerja detail untuk preview

### Model
**File**: `application/models/M_JabatanJamKerja.php`

**Method Utama:**
```php
// Get semua jabatan dengan statistik
get_all_jabatan()

// Get jam kerja yang di-assign ke jabatan
get_by_jabatan($jabatan, $active_only = false)

// Get jam kerja untuk hari tertentu (untuk absensi)
get_jam_kerja_by_jabatan_hari($jabatan, $hari)

// Toggle active status
update($jabatan_jam_kerja_id, $data)

// CRUD operations
insert($data)
delete($jabatan_jam_kerja_id)
count_jam_kerja_by_jabatan($jabatan, $active_only = false)
```

### View
**File**: `application/views/back/jabatan_jam_kerja/`

1. **V_Index.php** - Daftar jabatan
   - DataTables dengan search
   - Menampilkan: Jabatan, Jumlah Karyawan, Jam Kerja (badge aktif/nonaktif)
   - Tombol "Atur" untuk assign

2. **V_Assign.php** - Form assign template
   - Card untuk setiap template yang di-assign
   - Toggle switch custom (green = aktif, gray = nonaktif)
   - Tombol hapus per template
   - Modal "Tambah Jam Kerja" dengan multiple select
   - Modal "Lihat Detail" untuk preview jadwal

3. **V_Assign_js.php** - JavaScript handler
   - AJAX toggle status
   - AJAX save multiple templates
   - AJAX delete assignment
   - AJAX load detail preview

## 🔄 Alur Kerja

### 1. Setup Awal
```sql
-- Jalankan SQL setup
source database_schema_jabatan_jam_kerja.sql;

-- Verifikasi tabel
DESCRIBE tb_jabatan_jam_kerja;
SELECT * FROM tb_jabatan_jam_kerja;
```

### 2. Assign Jam Kerja ke Jabatan
**Langkah:**
1. Buka menu: **Jam Kerja > Jam Kerja per Jabatan**
2. Klik tombol **"Atur"** pada jabatan yang diinginkan
3. Klik **"Tambah Jam Kerja"**
4. Pilih 1 atau lebih template dari dropdown
5. Klik **"Simpan"**

### 3. Toggle Active/Inactive
**Toggle Switch:**
- **ON (Hijau)** = Template aktif, digunakan untuk absensi
- **OFF (Abu-abu)** = Template nonaktif, tidak digunakan tetapi tidak dihapus

**Gunakan toggle untuk:**
- Shift bergantian (aktifkan shift pagi, nonaktifkan shift malam)
- Perubahan sementara tanpa hapus data
- Testing jam kerja baru

### 4. Lihat Detail Template
Klik link nama template untuk melihat:
- Hari kerja
- Jam masuk, batas telat, jam pulang
- Status aktif/nonaktif per hari

### 5. Hapus Assignment
Klik tombol **Delete** (ikon trash) untuk menghapus assignment dari jabatan.
- Data template tetap ada
- Hanya relasi jabatan ↔ template yang dihapus

## ⚙️ Integrasi dengan Absensi

### Priority Logic (M_Absen::proses_scan_masuk)
```php
// PRIORITAS 1: Jadwal spesifik tanggal
$jadwal = get_jadwal_karyawan($karyawan_id, $tanggal);

if (!$jadwal) {
  // PRIORITAS 2: Jam kerja berdasarkan JABATAN (BARU!)
  $jabatan = get_jabatan_karyawan($karyawan_id);
  $jam_kerja = get_jam_kerja_by_jabatan_hari($jabatan, $hari);
  
  if (!$jam_kerja) {
    // PRIORITAS 3: Jam kerja individual karyawan
    $jam_kerja = get_jam_kerja_by_karyawan_hari($karyawan_id, $hari);
  }
}
```

**Update di M_Absen.php:**
```php
// Get jabatan karyawan
$karyawan_detail = $this->db->get_where('tb_karyawan', [
  'karyawan_id' => $karyawan_id
])->row_array();

if ($karyawan_detail && !empty($karyawan_detail['jabatan'])) {
  $this->ci->load->model('M_JabatanJamKerja');
  
  $jabatan_jam_kerja = $this->ci->M_JabatanJamKerja
    ->get_jam_kerja_by_jabatan_hari(
      $karyawan_detail['jabatan'], 
      $hari_ini
    );
  
  if ($jabatan_jam_kerja) {
    $jam_masuk_seharusnya = $jabatan_jam_kerja['jam_masuk'];
    $jam_telat_batas = $jabatan_jam_kerja['jam_telat'];
    $jam_pulang_seharusnya = $jabatan_jam_kerja['jam_pulang'];
    $shift_info = 'Jabatan: ' . $karyawan_detail['jabatan'];
  }
}
```

## 🎨 UI/UX Features

### Toggle Switch Custom CSS
```css
.toggle-switch {
  position: relative;
  width: 50px;
  height: 24px;
}

.toggle-switch input:checked + .slider {
  background-color: #28a745; /* Green when active */
}

.toggle-switch input:not(:checked) + .slider {
  background-color: #ccc; /* Gray when inactive */
}
```

### Card Status
```html
<!-- Active Card (Green border) -->
<div class="template-card active">
  <div class="card border-success">...</div>
</div>

<!-- Inactive Card (Red border) -->
<div class="template-card inactive">
  <div class="card border-danger">...</div>
</div>
```

### Badge Status
```php
<?php if ($jk['active'] === 'Y'): ?>
  <span class="badge bg-success">Y Aktif</span>
<?php else: ?>
  <span class="badge bg-secondary">X Nonaktif</span>
<?php endif; ?>
```

## 📊 Query Contoh

### 1. Get Semua Jabatan dengan Statistik
```sql
SELECT 
  k.jabatan,
  COUNT(DISTINCT k.karyawan_id) AS jumlah_karyawan,
  COUNT(CASE WHEN jjk.active = 'Y' THEN 1 END) AS jam_kerja_aktif,
  COUNT(CASE WHEN jjk.active = 'N' THEN 1 END) AS jam_kerja_nonaktif
FROM tb_karyawan k
LEFT JOIN tb_jabatan_jam_kerja jjk ON k.jabatan = jjk.jabatan
GROUP BY k.jabatan
ORDER BY k.jabatan;
```

### 2. Get Jam Kerja untuk Jabatan + Hari Tertentu
```sql
SELECT jk.*
FROM tb_jabatan_jam_kerja jjk
INNER JOIN tb_jam_kerja jk ON jjk.jam_kerja_master_id = jk.jam_kerja_master_id
WHERE jjk.jabatan = 'Staff IT'
  AND jjk.active = 'Y'
  AND jk.hari = 'Senin'
  AND jk.active = 'Y'
LIMIT 1;
```

### 3. Assign Template ke Jabatan
```sql
INSERT INTO tb_jabatan_jam_kerja (jabatan, jam_kerja_master_id, active)
VALUES 
  ('Staff IT', 1, 'Y'),
  ('Staff IT', 2, 'N');
```

### 4. Toggle Active Status
```sql
UPDATE tb_jabatan_jam_kerja
SET active = IF(active = 'Y', 'N', 'Y')
WHERE jabatan_jam_kerja_id = 1;
```

## 🧪 Testing

### Test Case 1: Assign Jam Kerja
1. Buat template "Shift Pagi" dan "Shift Malam"
2. Assign kedua template ke jabatan "Security"
3. Set "Shift Pagi" = Active, "Shift Malam" = Inactive
4. Verifikasi query:
```sql
SELECT * FROM tb_jabatan_jam_kerja WHERE jabatan = 'Security';
```

### Test Case 2: Absensi dengan Jabatan
1. Karyawan A: jabatan = "Staff IT"
2. Assign template "Reguler" ke jabatan "Staff IT"
3. Scan absen karyawan A
4. Sistem harus menggunakan jam kerja dari jabatan, bukan individual

### Test Case 3: Priority Logic
1. Karyawan B: jabatan = "Marketing"
2. Assign template "Shift Pagi" ke jabatan "Marketing"
3. Buat jadwal spesifik untuk karyawan B (tanggal tertentu)
4. Scan absen:
   - Jika ada jadwal spesifik → gunakan jadwal
   - Jika tidak ada → gunakan jam kerja jabatan

## 🔒 Validasi & Constraint

### 1. Unique Constraint
```sql
UNIQUE KEY `unique_jabatan_template` (`jabatan`,`jam_kerja_master_id`)
```
**Mencegah:**
- Assign template yang sama 2x ke jabatan yang sama
- Duplikasi data

### 2. Foreign Key Cascade
```sql
CONSTRAINT `fk_jabatan_jam_kerja_master` 
  FOREIGN KEY (`jam_kerja_master_id`) 
  REFERENCES `tb_jam_kerja_master` (`jam_kerja_master_id`) 
  ON DELETE CASCADE
```
**Manfaat:**
- Jika template dihapus, assignment otomatis terhapus juga
- Konsistensi data terjaga

### 3. ENUM Validation
```sql
`active` enum('Y','N') DEFAULT 'Y'
```
**Hanya terima:**
- Y = Yes/Active
- N = No/Inactive

## 🚀 Deployment

### 1. Run SQL Schema
```bash
# Via HeidiSQL
File > Load SQL File > database_schema_jabatan_jam_kerja.sql > Execute

# Via MySQL CLI
mysql -u root -p payroll_db < database_schema_jabatan_jam_kerja.sql
```

### 2. Verify Table Created
```sql
SHOW TABLES LIKE 'tb_jabatan_jam_kerja';
DESCRIBE tb_jabatan_jam_kerja;
```

### 3. Update Sidebar Menu
✅ Sudah otomatis terupdate di `application/views/back_partial/sidebar.php`

### 4. Test Controller
```
URL: http://localhost/payrol_ryanctr/Back_JabatanJamKerja
```

### 5. Test AJAX Functions
- Toggle switch → network tab harus hit `/Back_JabatanJamKerja/toggle`
- Save button → hit `/Back_JabatanJamKerja/save`
- Delete button → hit `/Back_JabatanJamKerja/delete`

## 💡 Tips & Best Practices

### 1. **Gunakan Toggle, Jangan Delete**
- Toggle = data tetap ada, bisa di-restore
- Delete = data hilang permanen
- Untuk shift bergantian, pakai toggle

### 2. **Satu Jabatan, Banyak Template**
- Berguna untuk shift work
- Contoh: Security = Shift Pagi + Shift Malam + Shift Weekend
- Aktifkan sesuai kebutuhan dengan toggle

### 3. **Priority Order Penting**
- Jadwal spesifik selalu prioritas tertinggi
- Jabatan untuk default harian
- Individual karyawan untuk kasus khusus

### 4. **Naming Convention**
- Template: "Shift Pagi 07:00-15:00"
- Jelas dan deskriptif
- Mudah dibedakan saat multiple select

### 5. **Testing Bertahap**
```
1. Buat template → Test
2. Assign ke jabatan → Test
3. Toggle active → Test
4. Scan absen karyawan → Test
5. Verifikasi prioritas → Test
```

## 📞 Troubleshooting

### Error: Table doesn't exist
```
Solution: Run database_schema_jabatan_jam_kerja.sql
```

### Error: Foreign key constraint fails
```
Cause: jam_kerja_master_id tidak ada di tb_jam_kerja_master
Solution: Gunakan ID yang valid dari tb_jam_kerja_master
```

### Toggle tidak bekerja
```
Check:
1. Browser console untuk error JavaScript
2. Network tab: apakah AJAX request ter-send?
3. Controller method toggle() return JSON dengan status
```

### Absensi tidak menggunakan jam kerja jabatan
```
Check:
1. Apakah jabatan di tb_karyawan terisi?
2. Apakah ada assignment di tb_jabatan_jam_kerja?
3. Apakah active = 'Y'?
4. Debug M_Absen::proses_scan_masuk() dengan var_dump()
```

## 📚 Referensi

### File Terkait:
- `database_schema_jabatan_jam_kerja.sql` - Schema & setup data
- `application/controllers/Back_JabatanJamKerja.php` - Main controller
- `application/models/M_JabatanJamKerja.php` - Database operations
- `application/models/M_Absen.php` - Attendance integration
- `application/views/back/jabatan_jam_kerja/V_Index.php` - List page
- `application/views/back/jabatan_jam_kerja/V_Assign.php` - Assign page
- `application/views/back/jabatan_jam_kerja/V_Assign_js.php` - JavaScript

### Dependency:
- Bootstrap 5 - UI Framework
- jQuery - AJAX handling
- DataTables - Table dengan search/filter
- SweetAlert2 - Notifikasi dan konfirmasi
- Boxicons - Icon set

---

**Dibuat:** <?= date('Y-m-d H:i:s') ?>  
**Versi:** 1.0.0  
**Author:** Development Team

