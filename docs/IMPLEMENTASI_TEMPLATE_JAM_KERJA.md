# 🎯 Sistem Template Jam Kerja (Template-Based Schedule)

**Tanggal Implementasi:** 13 Februari 2026  
**Status:** ✅ COMPLETE - Sistem Berbasis Template (absen_selfie style)

---

## 📋 Ringkasan Perubahan

Sistem jam kerja sekarang menggunakan **template-based approach** seperti di aplikasi `absen_selfie`:

✅ Template jam kerja mingguan (7 hari) yang bisa digunakan berulang  
✅ Assign template ke karyawan (1 template untuk banyak karyawan)  
✅ Deteksi keterlambatan otomatis berdasarkan template  
✅ Fallback system: Jadwal spesifik tanggal → Template mingguan  

---

## 🗂️ Struktur Database

### 1. **tb_jam_kerja_master** (Template Utama)
- `jam_kerja_master_id` - ID template (PK)
- `nama` - Nama template (contoh: "Staff Admin", "Security Malam", "Driver Pagi")

```sql
-- Contoh data
INSERT INTO tb_jam_kerja_master (nama) VALUES 
('Staff Admin'),
('Security Malam'),
('Driver Pagi');
```

### 2. **tb_jam_kerja** (Detail Per Hari)
- `jam_kerja_id` - ID detail (PK)
- `jam_kerja_master_id` - FK ke master template
- `hari` - Nama hari (Minggu, Senin, ..., Sabtu)
- `jam_masuk` - Jam masuk (TIME)
- `jam_telat` - Batas toleransi keterlambatan (TIME)
- `jam_pulang` - Jam pulang (TIME)
- `active` - Status aktif (Y/N) - bisa nonaktifkan hari tertentu

```sql
-- Contoh: Template "Staff Admin" untuk hari Senin
INSERT INTO tb_jam_kerja (jam_kerja_master_id, hari, jam_masuk, jam_telat, jam_pulang, active) VALUES 
(1, 'Senin', '07:30:00', '07:45:00', '16:15:00', 'Y');
```

### 3. **tb_karyawan** (Assignment)
- `jam_kerja_master_id` - FK ke template yang di-assign

```sql
-- Contoh: Aura pakai template "Staff Admin"
UPDATE tb_karyawan 
SET jam_kerja_master_id = 1 
WHERE id = 123;
```

---

## 🚀 Cara Penggunaan

### **1. Buat Template Jam Kerja**

**Menu:** `Master Data > Jam Kerja > Template Jam Kerja`

1. Klik tombol **Tambah**
2. Isi nama template (contoh: "Staff Admin")
3. Set jam kerja untuk setiap hari:
   - Minggu: 08:00 - 08:15 - 17:00 (atau nonaktifkan dengan unchecklist)
   - Senin: 07:30 - 07:45 - 16:15
   - Selasa - Jumat: sama seperti Senin
   - Sabtu: nonaktifkan
4. Klik **Simpan**

**Contoh Template:**

| Template | Hari Kerja | Jam Masuk | Batas Telat | Jam Pulang |
|----------|-----------|-----------|-------------|------------|
| Staff Admin | Senin - Jumat | 07:30 | 07:45 | 16:15 |
| Security Malam | Senin - Minggu | 20:00 | 20:15 | 06:00 |
| Driver Pagi | Senin - Sabtu | 06:00 | 06:10 | 14:00 |

### **2. Assign Template ke Karyawan**

**Menu:** `Master Data > Jam Kerja > Assign ke Karyawan`

#### **Cara 1: Assign Individual**
1. Pilih template di dropdown karyawan yang bersangkutan
2. Sistem otomatis save assignment

#### **Cara 2: Bulk Assign (Multiple Karyawan)**
1. Filter departemen/jabatan (opsional)
2. Pilih template di dropdown **"Template Jam Kerja"**
3. Centang karyawan yang ingin di-assign
   - Atau klik **"Pilih Semua"** untuk select all
4. Klik **"Assign ke Karyawan Terpilih"**
5. Konfirmasi

### **3. Sistem Deteksi Keterlambatan**

Sistem otomatis mendeteksi keterlambatan dengan **2 prioritas**:

#### **Prioritas 1: Jadwal Spesifik Tanggal**
Jika ada jadwal di `tb_jadwal_karyawan` untuk tanggal tersebut, gunakan jadwal tersebut.

#### **Prioritas 2: Template Mingguan (Fallback)**
Jika TIDAK ada jadwal spesifik, sistem ambil jam kerja dari template berdasarkan **hari**:
- Senin → ambil jam kerja hari "Senin" dari template
- Selasa → ambil jam kerja hari "Selasa" dari template
- dst.

**Contoh:**
```
Karyawan: Aura
Template: "Staff Admin"
Tanggal: Senin, 13 Februari 2026
Jam scan masuk: 08:00:00

✅ Sistem otomatis ambil jam kerja "Senin" dari template "Staff Admin"
✅ Jam masuk seharusnya: 07:30:00
✅ Batas telat: 07:45:00
❌ Scan jam 08:00 > 07:45 = TELAT 30 menit
```

---

## 🔄 Flow Logic Deteksi Keterlambatan

```mermaid
graph TD
    A[Karyawan Scan Masuk] --> B{Ada Jadwal<br/>Spesifik Tanggal?}
    B -->|Ya| C[Gunakan Jam Kerja<br/>dari tb_jadwal_karyawan]
    B -->|Tidak| D[Cek Template<br/>Karyawan]
    D --> E{Punya<br/>Template?}
    E -->|Ya| F[Ambil Jam Kerja<br/>Berdasarkan Hari]
    E -->|Tidak| G[Tidak Ada Jam Kerja<br/>Status: Hadir]
    F --> H[Bandingkan Jam Scan<br/>vs Jam Telat]
    C --> H
    H --> I{Lewat Batas<br/>Telat?}
    I -->|Ya| J[Status: TELAT<br/>Hitung Durasi]
    I -->|Tidak| K[Status: HADIR<br/>Tepat Waktu]
```

---

## 📁 File yang Dibuat/Dimodifikasi

### **Controller**
- ✅ [Back_JamKerja.php](application/controllers/Back_JamKerja.php) - Tambah method `assign()`, `get_karyawan()`, `save_assignment()`, `bulk_assign()`

### **Model**
- ✅ [M_JamKerja.php](application/models/M_JamKerja.php) - Tambah method:
  - `get_karyawan_with_template()` - Ambil karyawan dengan info template
  - `get_jam_kerja_by_karyawan_hari()` - Ambil jam kerja berdasarkan hari
  - `count_karyawan_using_template()` - Validasi hapus template
  - `insert_template()`, `update_template()` - CRUD template
  
- ✅ [M_Absen.php](application/models/M_Absen.php) - Update logic `proses_scan_masuk()`:
  - Prioritas 1: Jadwal spesifik tanggal
  - Prioritas 2: Template mingguan (fallback)

### **View**
- ✅ [views/back/jam_kerja/V_Assign.php](application/views/back/jam_kerja/V_Assign.php) - Halaman assign template
- ✅ [views/back/jam_kerja/V_Assign_js.php](application/views/back/jam_kerja/V_Assign_js.php) - JavaScript assign
- ✅ [views/back_partial/sidebar.php](application/views/back_partial/sidebar.php) - Update menu navigation

---

## 🎯 Keunggulan Sistem Template

### ✅ **Mudah Maintenance**
- Edit 1 template → langsung berlaku untuk semua karyawan yang pakai template tersebut
- Tidak perlu generate jadwal setiap bulan

### ✅ **Reusable & Scalable**
- Template bisa dipakai berulang-ulang untuk banyak karyawan
- Cocok untuk perusahaan dengan shift tetap/berulang

### ✅ **Flexibility**
- Masih bisa pakai jadwal spesifik tanggal untuk override
- Hybrid system: Template + jadwal spesifik

### ✅ **User-Friendly**
- Bulk assign ke multiple karyawan sekaligus
- Filter by departemen/jabatan

---

## 📊 Contoh Penggunaan Real

### **Scenario 1: Staff Office (Shift Tetap)**
```
Template: "Staff Admin"
Karyawan: Aura, Budi, Citra (10 orang)

✅ Assign template "Staff Admin" ke 10 karyawan sekaligus
✅ Setiap Senin-Jumat otomatis pakai jam 07:30 - 16:15
✅ Sabtu-Minggu otomatis libur (nonaktif)
```

### **Scenario 2: Security (Shift Bergilir)**
```
Template 1: "Security Pagi" (06:00 - 14:00)
Template 2: "Security Siang" (14:00 - 22:00)
Template 3: "Security Malam" (22:00 - 06:00)

✅ Minggu 1: Assign "Security Pagi" ke Ahmad
✅ Minggu 2: Assign "Security Siang" ke Ahmad
✅ Minggu 3: Assign "Security Malam" ke Ahmad
```

### **Scenario 3: Hybrid (Template + Override)**
```
Karyawan: Aura
Template: "Staff Admin" (Senin-Jumat 07:30-16:15)

✅ Hari normal → pakai template
✅ Tanggal 15 Februari: Ada meeting pagi → buat jadwal spesifik jam 06:00
✅ System otomatis prioritas jadwal spesifik untuk tanggal 15
```

---

## 🧪 Testing

### **Test 1: Template CRUD**
```bash
1. Buka: Master Data > Jam Kerja > Template Jam Kerja
2. Tambah template "Test Staff"
3. Set jam kerja Senin-Jumat: 08:00 - 08:15 - 17:00
4. Simpan
5. Edit template → ubah jam masuk jadi 07:30
6. Lihat detail template (klik icon eye)
7. Delete template (pastikan tidak ada karyawan yang pakai)
```

### **Test 2: Assign Template**
```bash
1. Buka: Master Data > Jam Kerja > Assign ke Karyawan
2. Filter Departemen: "IT"
3. Pilih template: "Staff Admin"
4. Centang 3 karyawan
5. Klik "Assign ke Karyawan Terpilih"
6. Verify: Tabel update, kolom "Template Saat Ini" berisi "Staff Admin"
```

### **Test 3: Deteksi Keterlambatan**
```bash
# Setup:
1. Assign template "Staff Admin" ke karyawan "Aura"
2. Template "Staff Admin" Senin: 07:30 - 07:45 - 16:15

# Test Tepat Waktu:
3. Scan masuk Senin jam 07:35
4. Verify: Status = "hadir", durasi = 0

# Test Telat:
5. Scan masuk Senin jam 08:00
6. Verify: Status = "telat", durasi = 30 menit
```

---

## ⚠️ Important Notes

1. **Migration Existing Data:**
   - Jadwal lama di `tb_jadwal_karyawan` masih berfungsi normal
   - Sistem pakai fallback: Jadwal → Template
   - Tidak perlu hapus jadwal lama

2. **Delete Template:**
   - Template tidak bisa dihapus jika masih dipakai karyawan
   - Sistem akan show error: "Template tidak bisa dihapus karena masih digunakan oleh X karyawan"

3. **Nonaktifkan Hari:**
   - Set `active = N` untuk hari libur (Sabtu/Minggu)
   - Karyawan yang scan di hari nonaktif tetap dicatat, status = "hadir" (tidak ada deteksi telat)

4. **Jam Melewati Tengah Malam:**
   - Untuk shift malam (contoh: 22:00 - 06:00), sistem sudah handle otomatis
   - DateTime calculation menggunakan tanggal lengkap

---

## 🚀 Next Steps (Future Enhancement)

- [ ] **Template History:** Track perubahan template (audit log)
- [ ] **Multiple Templates per Karyawan:** 1 karyawan bisa punya beberapa template, switch berdasarkan tanggal range
- [ ] **Auto-Assign Rule:** Auto assign template berdasarkan departemen/jabatan baru
- [ ] **Template Report:** Laporan karyawan per template
- [ ] **Import Template:** Import jam kerja dari Excel/CSV

---

## 👨‍💻 Developer Notes

**Model dependency:**
```php
// M_Absen.php memerlukan M_JamKerja
$this->ci->load->model('M_JamKerja');
$template = $this->ci->M_JamKerja->get_jam_kerja_by_karyawan_hari($karyawan_id, $hari);
```

**Hari Array:**
```php
$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$hari_ini = $hari[date('w')]; // 0=Minggu, 1=Senin, ...
```

**Database Join:**
```sql
-- Get jam kerja karyawan berdasarkan hari
SELECT jk.jam_masuk, jk.jam_telat, jk.jam_pulang
FROM tb_karyawan k
INNER JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = k.jam_kerja_master_id
WHERE k.id = ? AND jk.hari = ? AND jk.active = 'Y'
```

---

**Dokumentasi by:** GitHub Copilot  
**Last Update:** 13 Februari 2026  
**Version:** 1.0
