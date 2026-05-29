# 📋 SISTEM JAM KERJA & ABSENSI KARYAWAN

## ✅ SUMMARY IMPLEMENTASI

Sistem telah dilengkapi dengan fitur manajemen jam kerja dan absensi karyawan yang mencakup:

### 🎯 Fitur Utama:
1. **Scan QR/Barcode** menggunakan HP Admin untuk absen masuk & pulang
2. **3 Kategori Absen**: Normal, Backup (ganti shift), Lembur
3. **Flexible Shift**: Support 1 shift tetap, rolling shift, multiple shift per hari
4. **Auto Calculate**: Durasi kerja, keterlambatan, dan lembur otomatis
5. **Laporan Lengkap**: Harian, keterlambatan, lembur, ringkasan kehadiran

---

## 📁 FILE YANG TELAH DIBUAT

### 1. **Database Schema**
📄 `database_schema_jam_kerja.sql`
- Tabel `tb_jam_kerja_master` - Template jam kerja
- Tabel `tb_jam_kerja` - Detail jam kerja per hari
- Tabel `tb_jadwal_karyawan` - Jadwal karyawan spesifik
- Tabel `tb_absensi` - **TABEL UTAMA** untuk scan masuk/pulang
- Tabel `tb_scan_log` - Audit trail (opsional)
- Sample data & template shift

### 2. **Dokumentasi Flow Sistem**
📄 `FLOW_SISTEM_JAM_KERJA.md`
- Overview sistem
- Struktur database lengkap
- Flow lengkap dari setup sampai scan
- Query penting untuk laporan
- Best practices & next features

### 3. **API Documentation**
📄 `API_DOCUMENTATION.md`
- Dokumentasi lengkap API untuk HP Admin
- 9 endpoint siap pakai
- Request/Response examples
- Error handling
- Testing guide dengan Postman

### 4. **Models (Backend Logic)**

#### `application/models/M_Jadwal.php`
- Get/Insert/Update jadwal karyawan
- **Generate jadwal bulanan otomatis**
- Support rolling shift & multiple shift
- Copy jadwal dari bulan sebelumnya
- Ringkasan jadwal per bulan

#### `application/models/M_Absen.php` (Updated)
- **Proses scan masuk** dengan validasi jadwal
- **Proses scan pulang** dengan hitung durasi
- Auto detect telat
- Laporan harian, keterlambatan, lembur
- Ringkasan kehadiran per karyawan
- Approval workflow

### 5. **Controllers (API Endpoints)**

#### `application/controllers/Back_Jadwal.php`
- CRUD jadwal karyawan
- Generate jadwal bulanan (manual atau otomatis)
- Calendar view jadwal
- Export jadwal ke CSV
- Copy jadwal bulan lalu

#### `application/controllers/Back_Absen.php` (Updated)
- **API scan masuk** (`api_scan_masuk`)
- **API scan pulang** (`api_scan_pulang`)
- **API cek jadwal hari ini** (`api_jadwal_hari_ini`)
- Laporan harian/keterlambatan/lembur
- Approval & update status manual
- Upload foto (base64 & multipart)

---

## 🗂️ STRUKTUR DATABASE

```
tb_jam_kerja_master (Template Shift)
    ↓
tb_jam_kerja (Detail per hari: Senin-Minggu)
    ↓
tb_jadwal_karyawan (Assign ke karyawan + tanggal)
    ↓
tb_absensi (Scan masuk/pulang + kategori)
```

### Relasi:
- `tb_jadwal_karyawan.jam_kerja_master_id` → `tb_jam_kerja_master.jam_kerja_master_id`
- `tb_absensi.jadwal_id` → `tb_jadwal_karyawan.jadwal_id` (nullable)
- `tb_absensi.karyawan_id` → `tb_karyawan.karyawan_id`

---

## 🚀 CARA IMPLEMENTASI

### Step 1: Setup Database

```sql
-- Run SQL file
source database_schema_jam_kerja.sql;
```

Atau copy-paste manual dari file ke MySQL/phpMyAdmin.

### Step 2: Setup Master Jam Kerja (Admin)

1. Buka: `Back_JamKerja/add`
2. Buat template shift (contoh: Office Hour, Shift Pagi, Shift Siang)
3. Atur jam kerja per hari (Senin-Minggu)

### Step 3: Generate Jadwal Karyawan

**Option A: Manual per karyawan**
```
Buka: Back_Jadwal/add
→ Pilih karyawan
→ Pilih template jam kerja
→ Set tanggal & shift
→ Save
```

**Option B: Auto-generate bulanan**
```
Buka: Back_Jadwal/generate
→ Pilih karyawan
→ Pilih template jam kerja
→ Pilih bulan (contoh: 2026-02)
→ Pilih pola shift:
   - Tetap (contoh: selalu shift pagi)
   - Rolling (contoh: pagi → siang → malam)
→ Set hari libur (Minggu, Sabtu, dll)
→ Generate
```

### Step 4: Aplikasi HP Admin untuk Scan

**Scan Masuk:**
```
POST /Back_Absen/api_scan_masuk
Body:
{
  "karyawan_id": 101,
  "kategori_absen": "normal",
  "foto_masuk": "base64...",
  "gps": "-6.1753924,106.8271528"
}
```

**Scan Pulang:**
```
POST /Back_Absen/api_scan_pulang
Body:
{
  "karyawan_id": 101,
  "foto_pulang": "base64..."
}
```

### Step 5: Laporan

**Laporan Harian:**
```
GET /Back_Absen/laporan_harian?tanggal=2026-02-11
```

**Laporan Keterlambatan Bulanan:**
```
GET /Back_Absen/laporan_keterlambatan?bulan=02&tahun=2026
```

**Laporan Lembur:**
```
GET /Back_Absen/laporan_lembur?bulan=02&tahun=2026
```

---

## 💡 USE CASES

### Case 1: Karyawan Office Hour (1 Shift Tetap)

```
Setup:
1. Buat master "Office Hour" (08:00-17:00)
2. Generate jadwal bulanan dengan pola "tetap"
3. Set hari libur: Minggu

Result:
→ Senin-Sabtu: Shift Pagi (08:00-17:00)
→ Minggu: Libur
```

### Case 2: Karyawan Shift Rolling (3 Shift Bergantian)

```
Setup:
1. Buat 3 master: Shift Pagi, Shift Siang, Shift Malam
2. Generate jadwal bulanan dengan pola "rolling"
3. Shifts: [pagi, siang, malam]

Result:
→ 11 Feb: Shift Pagi (06:00-14:00)
→ 12 Feb: Shift Siang (14:00-22:00)
→ 13 Feb: Shift Malam (22:00-06:00)
→ 14 Feb: Shift Pagi (lagi)
→ dst...
```

### Case 3: Karyawan Backup Shift

```
Skenario:
- Karyawan A (ID: 101) sakit
- Karyawan B (ID: 102) menggantikan

Proses:
1. Admin scan QR Karyawan B
2. Sistem deteksi tidak ada jadwal hari ini
3. Admin pilih kategori: "Backup"
4. Admin pilih: "Backup untuk Karyawan A"
5. Admin input alasan: "Karyawan A sakit"
6. Scan masuk berhasil

POST /api_scan_masuk
{
  "karyawan_id": 102,
  "kategori_absen": "backup",
  "backup_untuk_karyawan_id": 101,
  "alasan_backup": "Karyawan A sakit"
}
```

### Case 4: Lembur Weekend

```
Skenario:
- Karyawan C (ID: 103) lembur Sabtu (tidak ada jadwal normal)

Proses:
1. Admin scan QR Karyawan C
2. Tidak ada jadwal (weekend)
3. Admin pilih kategori: "Lembur"
4. Admin input keterangan: "Project deadline"
5. Scan masuk berhasil

POST /api_scan_masuk
{
  "karyawan_id": 103,
  "kategori_absen": "lembur",
  "keterangan": "Project deadline"
}
```

---

## 📊 LAPORAN YANG TERSEDIA

### 1. Laporan Absensi Harian
- Semua karyawan yang absen hari ini
- Jam masuk & pulang
- Status: hadir, telat, izin, sakit, alpha
- Kategori: normal, backup, lembur

### 2. Laporan Keterlambatan Bulanan
- Total hari telat per karyawan
- Total menit telat
- Ranking karyawan yang sering telat

### 3. Laporan Lembur Bulanan
- Total jam lembur per karyawan
- Jumlah hari lembur
- Lembur khusus vs lembur normal

### 4. Ringkasan Kehadiran per Karyawan
- Total hari kerja
- Breakdown: hadir, telat, izin, sakit, alpha
- Total backup shift
- Total lembur
- Total jam kerja & lembur

---

## 🔧 CUSTOMIZATION

### Ubah Batas Toleransi Telat

Edit di `tb_jam_kerja`:
```sql
UPDATE tb_jam_kerja 
SET jam_telat = '08:30:00'  -- Dari 08:15 → 08:30
WHERE jam_kerja_master_id = 1 
  AND hari = 'Senin';
```

### Tambah Shift Baru

```sql
INSERT INTO tb_jam_kerja_master (user_id, nama, active, created_at)
VALUES (1, 'Shift Weekend', 'Y', NOW());

-- Get ID (contoh: 5)

INSERT INTO tb_jam_kerja (jam_kerja_master_id, hari, jam_masuk, jam_telat, jam_pulang)
VALUES 
(5, 'Sabtu', '09:00:00', '09:15:00', '15:00:00'),
(5, 'Minggu', '09:00:00', '09:15:00', '15:00:00');
```

### Approval Otomatis untuk Lembur < 2 Jam

Edit `M_Absen->proses_scan_pulang()`:

```php
// Auto approve jika lembur < 2 jam
if ($durasi_lembur > 0 && $durasi_lembur < 120) {
  $update_data['approved_by'] = 1; // System auto-approve
  $update_data['approved_at'] = date('Y-m-d H:i:s');
}
```

---

## 🎨 NEXT DEVELOPMENT (Opsional)

### 1. **Mobile App untuk Karyawan**
- Self check-in dengan GPS & foto selfie
- Lihat jadwal pribadi
- Pengajuan izin/cuti

### 2. **Face Recognition**
- Verifikasi wajah saat scan
- Anti fake scan

### 3. **Geofencing**
- Auto validasi lokasi scan (radius kantor)
- Alert jika scan dari luar area

### 4. **Integration Payroll**
- Auto hitung gaji berdasarkan jam kerja
- Potong gaji untuk keterlambatan
- Tambah bonus lembur

### 5. **Notification**
- WhatsApp notification saat scan berhasil
- Daily reminder untuk yang belum scan pulang
- Alert supervisor jika ada karyawan telat

### 6. **Dashboard Real-time**
- Live tracking kehadiran hari ini
- Grafik statistik kehadiran
- Heatmap keterlambatan

---

## 📞 SUPPORT & TROUBLESHOOTING

### Error: "Karyawan sudah scan masuk hari ini"
**Cause**: Karyawan sudah pernah scan masuk  
**Solution**: Cek di tabel `tb_absensi` apakah ada record dengan `tanggal = hari ini` dan `jam_scan_masuk IS NOT NULL`

### Error: "Belum scan masuk atau sudah scan pulang"
**Cause**: Tidak ada data absensi aktif (belum masuk atau sudah pulang)  
**Solution**: Pastikan karyawan sudah scan masuk dulu sebelum scan pulang

### Durasi lembur tidak terhitung
**Cause**: Tidak ada jadwal normal (field `jadwal_id` NULL)  
**Solution**: Untuk kategori lembur tanpa jadwal, lembur dihitung dari selisih jam masuk-pulang

### Jadwal tidak muncul di API
**Cause**: Status jadwal bukan 'aktif' atau tanggal tidak match  
**Solution**: 
```sql
SELECT * FROM tb_jadwal_karyawan 
WHERE karyawan_id = 101 
  AND tanggal = CURDATE() 
  AND status = 'aktif';
```

---

## 📚 DOKUMENTASI LENGKAP

1. **Database Schema**: `database_schema_jam_kerja.sql`
2. **Flow Sistem**: `FLOW_SISTEM_JAM_KERJA.md`
3. **API Documentation**: `API_DOCUMENTATION.md`
4. **Readme**: `README_JAM_KERJA.md` (file ini)

---

## ✅ CHECKLIST IMPLEMENTASI

- [x] Database schema untuk jam kerja & absensi
- [x] Model M_Jadwal untuk manage jadwal karyawan
- [x] Model M_Absen untuk proses scan & laporan
- [x] Controller Back_Jadwal untuk CRUD & generate jadwal
- [x] Controller Back_Absen untuk API scan & laporan
- [x] API scan masuk dengan 3 kategori (normal, backup, lembur)
- [x] API scan pulang dengan auto calculate durasi & lembur
- [x] API cek jadwal hari ini
- [x] Laporan harian, keterlambatan, lembur
- [x] Dokumentasi lengkap

### Belum Implementasi (Perlu View):
- [ ] UI untuk manage jadwal (V_Jadwal.php)
- [ ] UI generate jadwal bulanan (V_Generate.php)
- [ ] UI calendar view jadwal (V_Calendar.php)
- [ ] UI scan absensi HP Admin (V_Scan.php)
- [ ] UI laporan absensi (V_Laporan.php)

---

## 🎉 PENUTUP

Sistem jam kerja dan absensi sudah siap digunakan! 

**Database**, **Backend Logic**, dan **API** sudah lengkap.

Tinggal tambahkan **UI/View** sesuai kebutuhan frontend Anda.

Selamat menggunakan! 🚀
