# DOKUMENTASI: Sistem Penghitungan Sisa Hak Cuti Karyawan

## 📋 Ringkasan Fitur

Sistem otomatis untuk menghitung sisa hak cuti karyawan yang dikurangi dengan:
1. **Cuti Bersama** (joint leave) yang diinput di master data
2. **Cuti yang sudah digunakan** karyawan (approved)

### Formula Perhitungan:
```
Sisa Cuti = Hak Cuti Tahunan - Total Cuti Bersama - Cuti Terpakai
```

**Contoh:**
- Hak cuti tahunan: 14 hari
- Cuti bersama 2026: 5 hari (Idul Fitri + Natal)
- Cuti yang sudah digunakan: 3 hari
- **Sisa cuti = 14 - 5 - 3 = 6 hari** ✅

---

## 📁 File yang Dibuat/Dimodifikasi

### 1. Database Schema
**File:** `database_schema_cuti_karyawan.sql`

#### Tabel Baru: `tb_cuti_karyawan`
Menyimpan penggunaan cuti karyawan:
```sql
CREATE TABLE tb_cuti_karyawan (
  cuti_id INT PRIMARY KEY AUTO_INCREMENT,
  karyawan_id INT NOT NULL,
  tanggal_mulai DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  jumlah_hari INT NOT NULL,
  jenis_cuti ENUM('tahunan', 'sakit', 'izin', 'lainnya'),
  keterangan TEXT,
  status_approval ENUM('pending', 'approved', 'rejected'),
  approved_by INT,
  approved_at DATETIME,
  rejection_reason TEXT,
  ...
);
```

#### View: `v_sisa_hak_cuti`
View untuk melihat sisa hak cuti semua karyawan aktif:
```sql
CREATE VIEW v_sisa_hak_cuti AS
SELECT 
  k.id AS karyawan_id,
  k.nama AS nama_karyawan,
  hcj.jumlah_cuti_tahunan AS hak_cuti_tahunan,
  -- Total cuti bersama tahun ini
  -- Cuti terpakai (approved)
  -- Sisa cuti (calculated)
FROM tb_karyawan k
LEFT JOIN tb_hak_cuti_jabatan hcj ON k.jabatan_id = hcj.jabatan_id
WHERE k.status = 'aktif';
```

**Query Testing:**
```sql
-- Lihat semua sisa cuti karyawan
SELECT * FROM v_sisa_hak_cuti ORDER BY karyawan_id;

-- Cek karyawan tertentu
SELECT * FROM v_sisa_hak_cuti WHERE karyawan_id = 1;

-- Karyawan yang hampir habis cutinya (< 3 hari)
SELECT * FROM v_sisa_hak_cuti WHERE sisa_cuti < 3;
```

---

### 2. Model: M_Cuti
**File:** `application/models/M_Cuti.php`

#### Key Methods:

##### `get_sisa_hak_cuti($karyawan_id, $tahun)`
Menghitung sisa hak cuti karyawan untuk tahun tertentu.

**Return:**
```php
[
  'status' => 'success',
  'data' => [
    'karyawan_id' => 1,
    'nama_karyawan' => 'John Doe',
    'tahun' => 2026,
    'hak_cuti_tahunan' => 14,
    'total_cuti_bersama' => 5,
    'cuti_terpakai' => 3,
    'cuti_pending' => 2,
    'sisa_cuti' => 6,
    'sisa_setelah_pending' => 4
  ]
]
```

##### `get_total_cuti_bersama_days($tahun)`
Menghitung total hari cuti bersama dalam satu tahun.

**Logic:**
```php
foreach ($cuti_bersama_list as $cuti) {
  $days = (tanggal_selesai - tanggal_mulai) + 1;
  $total += $days;
}
```

##### `check_leave_availability($karyawan_id, $jumlah_hari_diminta, $tahun)`
Validasi apakah karyawan memiliki cukup sisa cuti.

**Return:**
```php
[
  'status' => 'success',
  'is_available' => true/false,
  'sisa_cuti' => 6,
  'diminta' => 5,
  'message' => 'Cuti tersedia. Sisa: 6 hari'
]
```

##### Other Methods:
- `insert($data)` - Simpan cuti baru (auto-calculate jumlah_hari)
- `update($cuti_id, $data)` - Update cuti
- `delete($cuti_id)` - Hapus cuti
- `check_date_overlap()` - Cek apakah tanggal bertumpukan
- `approve_cuti()` - Approve pengajuan cuti
- `reject_cuti()` - Reject pengajuan cuti

---

### 3. Controller: Back_Absen
**File:** `application/controllers/Back_Absen.php`

#### API Endpoints Baru:

##### 1. `api_get_sisa_cuti`
**Method:** GET  
**Params:**
- `karyawan_id` (required)
- `tahun` (optional, default: current year)

**URL:** `Back_Absen/api_get_sisa_cuti?karyawan_id=1&tahun=2026`

**Response:**
```json
{
  "status": "success",
  "data": {
    "karyawan_id": 1,
    "nama_karyawan": "John Doe",
    "hak_cuti_tahunan": 14,
    "total_cuti_bersama": 5,
    "cuti_terpakai": 3,
    "cuti_pending": 2,
    "sisa_cuti": 6
  }
}
```

##### 2. `api_save_cuti`
**Method:** POST  
**Params:**
- `karyawan_id` (required)
- `tanggal_mulai` (required, format: YYYY-MM-DD)
- `tanggal_selesai` (required, format: YYYY-MM-DD)
- `keterangan` (required)
- `jenis_cuti` (optional, default: 'tahunan')

**Validations:**
1. ✅ Semua field required terisi
2. ✅ Tanggal selesai >= tanggal mulai
3. ✅ Tidak ada overlap dengan cuti lain
4. ✅ **Sisa cuti mencukupi (untuk jenis 'tahunan')**

**Success Response:**
```json
{
  "status": "success",
  "message": "Pengajuan cuti berhasil disimpan (5 hari). Menunggu persetujuan atasan.",
  "cuti_id": 123,
  "jumlah_hari": 5
}
```

**Error Response (Insufficient Leave):**
```json
{
  "status": "error",
  "message": "Cuti tidak mencukupi. Sisa: 3 hari, Diminta: 5 hari",
  "data": {
    "sisa_cuti": 3,
    "diminta": 5
  }
}
```

##### 3. `api_check_cuti_availability`
**Method:** POST  
**Params:**
- `karyawan_id`
- `tanggal_mulai`
- `tanggal_selesai`

Real-time check sebelum submit (optional, for pre-validation).

---

### 4. View: Form Input Cuti
**File:** `application/views/back/absen/V_Scan.php`

#### Perubahan UI:

##### Info Box Sisa Hak Cuti (Baru)
Muncul setelah karyawan dipilih:
```html
<div id="infoCutiContainer">
  <div>Informasi Hak Cuti (Nama Karyawan) [🔄 Refresh]</div>
  <table>
    <tr>Hak Cuti Tahunan: XX hari</tr>
    <tr>Cuti Bersama: -X hari</tr>
    <tr>Sudah Digunakan: -X hari</tr>
    <tr>--------------------------------</tr>
    <tr><strong>Sisa Hak Cuti: X hari</strong></tr>
    <tr style="display:none">⏳ Pending: X hari (belum approve)</tr>
  </table>
</div>
```

**Color Coding:**
- 🟢 Hijau: Sisa > 3 hari
- 🟡 Kuning: Sisa ≤ 3 hari
- 🔴 Merah: Sisa ≤ 0 hari

##### Jumlah Hari Cuti Indicator
Muncul setelah tanggal diisi:
```
✓ 5 hari cuti (Sisa setelahnya: 1 hari)    // OK
ℹ️ 6 hari (Semua sisa cuti akan terpakai)  // Warning
⚠️ 8 hari diminta (Sisa cuti hanya 6 hari)  // Error
```

##### Form Fields (Existing + New):
```
1. Pilih Karyawan (dropdown) → triggers loadSisaHakCuti()
2. [NEW] Info Box Sisa Hak Cuti
3. Tanggal Mulai Cuti
4. Tanggal Selesai Cuti → triggers calculateCutiDays()
5. [NEW] Jumlah Hari Indicator
6. Keterangan / Alasan Cuti
7. Simpan Data Cuti (button)
```

---

### 5. JavaScript: V_Scan_js
**File:** `application/views/back/absen/V_Scan_js.php`

#### Functions Baru:

##### 1. `loadSisaHakCuti(karyawanId, namaKaryawan)`
Dipanggil saat karyawan dipilih di dropdown.

**Flow:**
1. AJAX call ke `api_get_sisa_cuti`
2. Update info box dengan data:
   - Hak cuti tahunan
   - Total cuti bersama
   - Cuti terpakai
   - Sisa cuti (color-coded)
   - Cuti pending (if any)
3. Show info box dengan slideDown()
4. Trigger `calculateCutiDays()` jika tanggal sudah terisi

##### 2. `calculateCutiDays()`
Dipanggil saat tanggal mulai/selesai berubah.

**Flow:**
1. Calculate jumlah hari: `(end - start) + 1`
2. Show jumlah hari indicator
3. Compare dengan sisa cuti:
   ```javascript
   if (diminta > sisa) {
     // Show red warning dengan icon ⚠️
   } else if (diminta === sisa) {
     // Show yellow info dengan icon ℹ️
   } else {
     // Show green OK dengan icon ✓ + sisa setelahnya
   }
   ```

##### 3. `saveCuti()` - Updated
Enhanced error handling:

**Success:**
```javascript
Swal.fire({
  icon: 'success',
  title: 'Berhasil!',
  html: 'Pengajuan cuti berhasil disimpan (5 hari)...'
});
// Reset form + hide info box
```

**Error (Insufficient Leave):**
```javascript
Swal.fire({
  icon: 'error',
  title: 'Tidak Dapat Menyimpan',
  html: 'Cuti tidak mencukupi. Sisa: 3 hari, Diminta: 5 hari
        
        Detail:
        • Sisa hak cuti: 3 hari
        • Cuti diminta: 5 hari
        • Kekurangan: 2 hari
        
        💡 Catatan: Hak cuti sudah dikurangi dengan cuti bersama'
});
```

#### Event Listeners Baru:
```javascript
// Karyawan dropdown change
$('#selectCutiKaryawan').on('change', function() {
  loadSisaHakCuti(karyawanId, namaKaryawan);
});

// Date fields change
$('#txtTanggalMulaiCuti, #txtTanggalSelesaiCuti').on('change', function() {
  calculateCutiDays();
});

// Refresh button
$('#btnRefreshCuti').on('click', function() {
  loadSisaHakCuti(karyawanId, namaKaryawan);
});
```

---

## 🔄 Workflow User

### Skenario 1: Input Cuti Berhasil ✅

1. User klik button **CUTI** → Form cuti muncul
2. User pilih karyawan dari dropdown
3. **Sistem otomatis load dan tampilkan:**
   ```
   Informasi Hak Cuti (John Doe)
   - Hak Cuti Tahunan: 14 hari
   - Cuti Bersama: -5 hari
   - Sudah Digunakan: -3 hari
   ----------------------------
   Sisa Hak Cuti: 6 hari 🟢
   ```
4. User pilih tanggal mulai: `2026-03-01`
5. User pilih tanggal selesai: `2026-03-05`
6. **Sistem otomatis hitung dan tampilkan:**
   ```
   ✓ 5 hari cuti (Sisa setelahnya: 1 hari)
   ```
7. User isi keterangan: "Liburan keluarga"
8. User klik **Simpan Data Cuti**
9. **Sistem validasi:**
   - ✅ Tanggal valid
   - ✅ Tidak overlap
   - ✅ Sisa cuti mencukupi (6 hari ≥ 5 hari)
10. **Success:**
    ```
    ✅ Berhasil!
    Pengajuan cuti berhasil disimpan (5 hari).
    Menunggu persetujuan atasan.
    ```

### Skenario 2: Cuti Tidak Mencukupi ❌

1-5. (Sama seperti skenario 1)
6. User pilih tanggal selesai: `2026-03-10`
7. **Sistem otomatis tampilkan warning:**
   ```
   ⚠️ 10 hari diminta (Sisa cuti hanya 6 hari) 🔴
   ```
8. User tetap isi keterangan dan klik Simpan
9. **Sistem validasi:**
   - ❌ Sisa cuti tidak cukup (6 hari < 10 hari)
10. **Error dialog:**
    ```
    ❌ Tidak Dapat Menyimpan
    Cuti tidak mencukupi. Sisa: 6 hari, Diminta: 10 hari
    
    Detail:
    • Sisa hak cuti: 6 hari
    • Cuti diminta: 10 hari
    • Kekurangan: 4 hari
    
    💡 Catatan: Hak cuti sudah dikurangi dengan cuti bersama
    ```

### Skenario 3: Refresh Data Cuti

- User klik icon 🔄 di info box
- Sistem reload data terbaru dari server
- Update display dengan animasi

---

## 📊 Data Flow

```
┌─────────────────┐
│  User Action    │
│  Select Employee│
└────────┬────────┘
         │
         ↓
┌─────────────────────────────────────┐
│ JavaScript: loadSisaHakCuti()       │
│ AJAX → Back_Absen/api_get_sisa_cuti │
└────────┬────────────────────────────┘
         │
         ↓
┌──────────────────────────────────────────┐
│ Controller: Back_Absen                   │
│ Load M_Cuti model                        │
│ Call: $this->M_Cuti->get_sisa_hak_cuti() │
└────────┬─────────────────────────────────┘
         │
         ↓
┌────────────────────────────────────────────────┐
│ Model: M_Cuti                                  │
│ 1. Get employee data + jabatan                 │
│ 2. Get hak_cuti from tb_hak_cuti_jabatan       │
│ 3. Calculate cuti_bersama from tb_cuti_bersama │
│ 4. Sum cuti_terpakai from tb_cuti_karyawan     │
│ 5. Calculate: sisa = hak - bersama - terpakai  │
└────────┬───────────────────────────────────────┘
         │
         ↓
┌──────────────────────────────┐
│ JSON Response                │
│ {status, data: {...}}        │
└────────┬─────────────────────┘
         │
         ↓
┌─────────────────────────────┐
│ JavaScript Display          │
│ Update HTML elements        │
│ Color-code sisa cuti        │
│ Show/hide info box          │
└─────────────────────────────┘
```

---

## 🧪 Testing Checklist

### 1. Database Setup
- [ ] Run `database_schema_cuti_karyawan.sql`
- [ ] Verify tables created: `tb_cuti_karyawan`
- [ ] Verify view created: `v_sisa_hak_cuti`
- [ ] Insert sample data cuti bersama (if not exists)
- [ ] Insert sample hak cuti jabatan (if not exists)

### 2. API Testing

#### Test api_get_sisa_cuti:
```bash
# Browser atau Postman
GET http://localhost/payrol_ryanctr/Back_Absen/api_get_sisa_cuti?karyawan_id=1

Expected:
{
  "status": "success",
  "data": {
    "karyawan_id": 1,
    "hak_cuti_tahunan": 14,
    "total_cuti_bersama": 5,
    "cuti_terpakai": 0,
    "sisa_cuti": 9
  }
}
```

#### Test api_save_cuti (Success):
```bash
POST http://localhost/payrol_ryanctr/Back_Absen/api_save_cuti
Body:
  karyawan_id: 1
  tanggal_mulai: 2026-03-01
  tanggal_selesai: 2026-03-05
  keterangan: Testing cuti

Expected:
{
  "status": "success",
  "message": "Pengajuan cuti berhasil disimpan (5 hari)..."
}
```

#### Test api_save_cuti (Insufficient):
```bash
POST http://localhost/payrol_ryanctr/Back_Absen/api_save_cuti
Body:
  karyawan_id: 1
  tanggal_mulai: 2026-03-01
  tanggal_selesai: 2026-03-20  # 20 days
  keterangan: Testing overflow

Expected:
{
  "status": "error",
  "message": "Cuti tidak mencukupi...",
  "data": {
    "sisa_cuti": 9,
    "diminta": 20
  }
}
```

### 3. UI Testing

#### Test Form Display:
- [ ] Klik button CUTI → Form muncul
- [ ] Dropdown karyawan ter-populate dengan Select2
- [ ] Info box hidden by default

#### Test Sisa Cuti Display:
- [ ] Pilih karyawan → Info box muncul (slideDown)
- [ ] Hak cuti tahunan tampil sesuai jabatan
- [ ] Total cuti bersama terhitung benar
- [ ] Cuti terpakai sesuai data
- [ ] Sisa cuti = hak - bersama - terpakai
- [ ] Color coding:
  - [ ] Hijau jika sisa > 3
  - [ ] Kuning jika sisa ≤ 3
  - [ ] Merah jika sisa ≤ 0

#### Test Date Calculation:
- [ ] Input tanggal mulai dan selesai
- [ ] Jumlah hari terhitung otomatis
- [ ] Indicator muncul dengan warna sesuai:
  - [ ] Green: diminta < sisa
  - [ ] Yellow: diminta = sisa
  - [ ] Red: diminta > sisa

#### Test Submit Validation:
- [ ] Submit tanpa karyawan → Warning
- [ ] Submit tanpa tanggal → Warning
- [ ] Submit tanpa keterangan → Warning
- [ ] Submit dengan cuti berlebih → Error dengan detail
- [ ] Submit valid → Success, form reset, info box hide

#### Test Refresh Button:
- [ ] Klik 🔄 → Loading spinner
- [ ] Data ter-reload dari server
- [ ] Display ter-update

### 4. Integration Testing

#### Scenario: Full workflow
1. [ ] Setup cuti bersama: 5 hari (Mar 22-26, 2026)
2. [ ] Setup hak cuti jabatan: 14 hari untuk Admin
3. [ ] Approve 3 hari cuti untuk karyawan 1
4. [ ] Login dan buka form cuti
5. [ ] Pilih karyawan 1
6. [ ] Verify: Sisa = 14 - 5 - 3 = 6 hari
7. [ ] Input 5 hari cuti → Should succeed
8. [ ] Pilih karyawan 1 lagi
9. [ ] Verify: Sisa = 1 hari (karena 5 hari pending)
10. [ ] Input 2 hari cuti → Should fail

### 5. Edge Cases

- [ ] Karyawan tanpa jabatan → Default 12 hari
- [ ] Karyawan tanpa hak cuti setup → Default 12 hari
- [ ] Tahun tanpa cuti bersama → Total cuti bersama = 0
- [ ] Karyawan baru tanpa riwayat cuti → Cuti terpakai = 0
- [ ] Date range 1 hari → Jumlah hari = 1 (valid)
- [ ] Refresh saat loading → Debounce/prevent multiple calls
- [ ] Overlap dengan cuti pending → Should block
- [ ] Overlap dengan cuti rejected → Should allow

---

## 🚀 Deployment Steps

1. **Database Migration:**
   ```sql
   -- Import schema
   SOURCE database_schema_cuti_karyawan.sql;
   
   -- Verify tables
   SHOW TABLES LIKE '%cuti%';
   DESC tb_cuti_karyawan;
   SELECT * FROM v_sisa_hak_cuti LIMIT 5;
   ```

2. **Upload Files:**
   - `application/models/M_Cuti.php`
   - `application/controllers/Back_Absen.php` (updated)
   - `application/views/back/absen/V_Scan.php` (updated)
   - `application/views/back/absen/V_Scan_js.php` (updated)

3. **Clear Cache:**
   ```bash
   # Clear CodeIgniter cache
   rm -rf application/cache/*
   
   # Clear browser cache or Ctrl+F5
   ```

4. **Test API Endpoints:**
   - Test `api_get_sisa_cuti` dengan sample karyawan_id
   - Test `api_save_cuti` dengan valid/invalid data

5. **Test UI:**
   - Open `Back_Absen/scan`
   - Click CUTI button
   - Test full workflow

6. **Monitor Logs:**
   - Check browser console for errors
   - Check PHP error logs
   - Check database queries

---

## 📚 Related Documentation Files

1. `database_schema_master_cuti.sql` - Master data (hari libur, cuti bersama, hak cuti)
2. `database_schema_cuti_karyawan.sql` - Tracking cuti karyawan (NEW)
3. `DOKUMENTASI_MASTER_CUTI.md` - Master data cuti documentation
4. `UPDATE_HARI_LIBUR_LOKAL.md` - Hari libur migration doc
5. `UPDATE_CUTI_BERSAMA_LAPORAN.md` - Cuti bersama marking in reports
6. **`DOKUMENTASI_SISA_HAK_CUTI.md` - This document (NEW)**

---

## 💡 Tips & Best Practices

### For Admins:
1. **Setup hak cuti per jabatan** di master data sebelum mulai input cuti
2. **Input cuti bersama** di awal tahun agar sistem auto-kurangi hak cuti
3. **Approve/reject cuti** secepat mungkin agar karyawan tahu status
4. **Monitor karyawan dengan sisa cuti rendah** via query `v_sisa_hak_cuti`

### For Developers:
1. **Status approval** default: `pending` → butuh approval
2. **Hanya cuti 'approved'** yang kurangi sisa hak cuti
3. **Cuti 'pending'** ditampilkan untuk informasi, tidak kurangi sisa
4. **Cuti bersama** otomatis kurangi SEMUA karyawan
5. **Validation** ada di backend (controller) dan frontend (JavaScript)

### Common Issues:
1. **Sisa cuti negatif?** → Cek data cuti_terpakai atau cuti_bersama berlebihan
2. **Hak cuti tidak muncul?** → Cek tb_hak_cuti_jabatan untuk jabatan tersebut
3. **Dropdown kosong?** → Cek karyawan status='aktif' di tb_karyawan
4. **AJAX error?** → Cek browser console dan PHP error log

---

## 📞 Support

Jika ada pertanyaan atau error:
1. Cek browser console untuk JavaScript errors
2. Cek `application/logs/` untuk PHP errors
3. Test API endpoint langsung di browser/Postman
4. Query database manual untuk verify data

---

**Dibuat:** 2026-02-24  
**Versi:** 1.0  
**Author:** Ryan Catering System Development Team
