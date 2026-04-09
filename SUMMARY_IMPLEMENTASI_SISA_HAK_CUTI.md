# 📄 SUMMARY: Implementasi Sistem Penghitungan Sisa Hak Cuti

## ✅ COMPLETED FEATURES

### Formula Perhitungan:
```
Sisa Cuti = Hak Cuti Tahunan - Total Cuti Bersama - Cuti Terpakai
```

**Contoh:**
- Hak cuti: 14 hari
- Cuti bersama: 5 hari (otomatis dikurangi)
- Sudah pakai: 3 hari
- **Sisa = 14 - 5 - 3 = 6 hari** ✅

---

## 📁 FILES CREATED/MODIFIED

### 1. ✅ Database Schema
**File:** `database_schema_cuti_karyawan.sql`
- Table: `tb_cuti_karyawan` - Tracking penggunaan cuti karyawan
- View: `v_sisa_hak_cuti` - View sisa hak cuti semua karyawan
- Sample queries untuk testing

### 2. ✅ Model
**File:** `application/models/M_Cuti.php` (NEW)
**Methods:**
- `get_sisa_hak_cuti($karyawan_id, $tahun)` - Hitung sisa cuti
- `get_total_cuti_bersama_days($tahun)` - Total hari cuti bersama
- `check_leave_availability()` - Validasi ketersediaan cuti
- `insert()`, `update()`, `delete()` - CRUD operations
- `check_date_overlap()` - Cek tanggal bertumpuk
- `approve_cuti()`, `reject_cuti()` - Approval management

### 3. ✅ Controller
**File:** `application/controllers/Back_Absen.php` (UPDATED)
**Changes:**
- Load M_Cuti model di constructor
- **NEW API:** `api_get_sisa_cuti` - Get sisa hak cuti karyawan
- **NEW API:** `api_save_cuti` - Save cuti dengan validasi
- **NEW API:** `api_check_cuti_availability` - Pre-validation

### 4. ✅ View - Form UI
**File:** `application/views/back/absen/V_Scan.php` (UPDATED)
**Changes:**
- **Info Box Sisa Hak Cuti** (NEW) - Tampil setelah pilih karyawan:
  ```
  Informasi Hak Cuti (Nama Karyawan) [🔄]
  - Hak Cuti Tahunan: XX hari
  - Cuti Bersama: -X hari (OTOMATIS DIKURANGI)
  - Sudah Digunakan: -X hari
  ---------------------------------
  SISA HAK CUTI: X hari (color-coded)
  ⏳ Pending: X hari (jika ada)
  ```
- **Jumlah Hari Indicator** (NEW) - Tampil setelah pilih tanggal:
  ```
  ✓ 5 hari cuti (Sisa setelahnya: 1 hari)    // Hijau - OK
  ℹ️ 6 hari (Semua sisa cuti akan terpakai)  // Kuning - Warning
  ⚠️ 8 hari diminta (Sisa cuti hanya 6 hari)  // Merah - Error
  ```

### 5. ✅ JavaScript
**File:** `application/views/back/absen/V_Scan_js.php` (UPDATED)
**New Functions:**
- `loadSisaHakCuti(karyawanId, namaKaryawan)` - Load dan tampilkan sisa cuti
- `calculateCutiDays()` - Hitung hari dan validasi real-time

**Updated Functions:**
- `saveCuti()` - Enhanced error handling dengan detail sisa cuti

**New Event Listeners:**
```javascript
// Load sisa cuti saat karyawan dipilih
$('#selectCutiKaryawan').on('change', loadSisaHakCuti);

// Hitung hari saat tanggal berubah
$('#txtTanggalMulaiCuti, #txtTanggalSelesaiCuti').on('change', calculateCutiDays);

// Refresh data cuti
$('#btnRefreshCuti').on('click', loadSisaHakCuti);
```

### 6. ✅ Documentation
**File:** `DOKUMENTASI_SISA_HAK_CUTI.md` (NEW)
- Complete feature documentation
- API reference
- Testing checklist
- Deployment guide
- Troubleshooting

---

## 🎯 KEY FEATURES

### 1. ✅ Otomatis Kurangi Cuti Bersama
- Sistem otomatis hitung total hari cuti bersama per tahun
- Kurangi SEMUA hak cuti karyawan dengan cuti bersama
- Contoh: Cuti bersama Idul Fitri 5 hari → Semua karyawan dikurangi 5 hari

### 2. ✅ Real-time Calculation & Validation
- Saat pilih karyawan → Langsung tampil sisa hak cuti
- Saat pilih tanggal → Langsung hitung hari dan validasi
- Color-coded indicator:
  - 🟢 Hijau: Cuti mencukupi (sisa > 3 hari)
  - 🟡 Kuning: Hampir habis (sisa ≤ 3 hari)
  - 🔴 Merah: Tidak cukup (sisa ≤ 0 hari atau diminta > sisa)

### 3. ✅ Smart Notifications
**Success Message:**
```
✅ Berhasil!
Pengajuan cuti berhasil disimpan (5 hari).
Menunggu persetujuan atasan.
```

**Error Message (Insufficient Leave):**
```
❌ Tidak Dapat Menyimpan
Cuti tidak mencukupi. Sisa: 3 hari, Diminta: 5 hari

Detail:
• Sisa hak cuti: 3 hari
• Cuti diminta: 5 hari
• Kekurangan: 2 hari

💡 Catatan: Hak cuti sudah dikurangi dengan cuti bersama perusahaan
```

### 4. ✅ Approval System
- Status: `pending`, `approved`, `rejected`
- Hanya cuti `approved` yang kurangi sisa hak cuti
- Cuti `pending` ditampilkan untuk informasi
- Cuti `rejected` tidak mempengaruhi sisa cuti

### 5. ✅ Date Overlap Prevention
- Sistem cek apakah tanggal cuti overlap dengan pengajuan lain
- Block pengajuan jika tanggal bertumpuk
- Validasi di backend (PHP) dan frontend (JavaScript)

---

## 📊 USER WORKFLOW

### ✅ Skenario Happy Path:
1. Admin klik button **CUTI**
2. Form cuti terbuka
3. Admin pilih karyawan → **Info box muncul otomatis:**
   ```
   Hak Cuti: 14 hari
   Cuti Bersama: -5 hari  ← OTOMATIS DIKURANGI
   Sudah Digunakan: -3 hari
   -------------------------
   SISA: 6 hari 🟢
   ```
4. Admin pilih tanggal (5 hari) → **Indicator muncul:**
   ```
   ✓ 5 hari cuti (Sisa setelahnya: 1 hari)
   ```
5. Admin isi keterangan
6. Admin klik **Simpan** → ✅ Success!
7. Form reset, info box tersembunyi

### ❌ Skenario Error (Cuti Tidak Cukup):
1-3. (Sama seperti happy path)
4. Admin pilih tanggal (10 hari) → **Warning muncul:**
   ```
   ⚠️ 10 hari diminta (Sisa cuti hanya 6 hari) 🔴
   ```
5. Admin tetap klik **Simpan**
6. **Error dialog muncul dengan detail:**
   ```
   ❌ Tidak Dapat Menyimpan
   Sisa: 6 hari, Diminta: 10 hari, Kekurangan: 4 hari
   💡 Hak cuti sudah dikurangi dengan cuti bersama
   ```

---

## 🧪 INSTALLATION & TESTING

### Step 1: Import Database
```sql
-- Import schema
SOURCE database_schema_cuti_karyawan.sql;

-- Verify
SHOW TABLES LIKE '%cuti%';
SELECT * FROM v_sisa_hak_cuti;
```

### Step 2: Upload Files
- ✅ `application/models/M_Cuti.php`
- ✅ `application/controllers/Back_Absen.php` (updated)
- ✅ `application/views/back/absen/V_Scan.php` (updated)
- ✅ `application/views/back/absen/V_Scan_js.php` (updated)

### Step 3: Test API
```bash
# Test get sisa cuti
GET http://localhost/payrol_ryanctr/Back_Absen/api_get_sisa_cuti?karyawan_id=1

# Expected response:
{
  "status": "success",
  "data": {
    "hak_cuti_tahunan": 14,
    "total_cuti_bersama": 5,
    "cuti_terpakai": 0,
    "sisa_cuti": 9
  }
}
```

### Step 4: Test UI
1. Open: `http://localhost/payrol_ryanctr/Back_Absen/scan`
2. Click button **CUTI**
3. Select karyawan → Info box should appear
4. Select dates → Jumlah hari should calculate
5. Try submit with insufficient leave → Should show error
6. Try submit with valid leave → Should success

---

## 📈 BENEFITS

### ✅ For Company:
- **Transparent** - Semua karyawan tahu sisa hak cuti real-time
- **Fair** - Cuti bersama otomatis dikurangi untuk semua
- **Controlled** - Tidak ada karyawan ambil cuti melebihi hak
- **Automated** - Tidak perlu hitung manual

### ✅ For Admin:
- **Easy** - Info sisa cuti tampil otomatis
- **Fast** - Validasi real-time sebelum submit
- **Clear** - Error message jelas dan detail
- **Accurate** - System hitung otomatis, no human error

### ✅ For Employees:
- **Transparent** - Tahu persis sisa hak cuti
- **Fair** - Cuti bersama dipotong untuk semua
- **Informed** - Tahu apakah cuti akan diapprove sebelum submit

---

## 🔗 INTEGRATION WITH EXISTING FEATURES

### ✅ Master Data Integration:
- Menggunakan `tb_hak_cuti_jabatan` untuk hak cuti per jabatan
- Menggunakan `tb_cuti_bersama` untuk auto-kurangi hak cuti
- Menggunakan `tb_karyawan` dan `tb_jabatan` untuk data karyawan

### ✅ Attendance Integration:
- Form cuti terintegrasi di halaman scan absensi (`Back_Absen/scan`)
- Dropdown karyawan sama dengan form lain (Ijin, Sakit)
- Konsisten dengan UI/UX existing

### ✅ Report Integration (Future):
- Data cuti tersimpan di `tb_cuti_karyawan`
- Bisa digunakan untuk laporan cuti karyawan
- Bisa tracking approval history

---

## 🎓 TECHNICAL NOTES

### Database Design:
```sql
tb_cuti_karyawan
├── cuti_id (PK)
├── karyawan_id (FK → tb_karyawan)
├── tanggal_mulai, tanggal_selesai
├── jumlah_hari (auto-calculated)
├── jenis_cuti (tahunan/sakit/izin/lainnya)
├── keterangan
├── status_approval (pending/approved/rejected)
├── approved_by, approved_at
└── rejection_reason
```

### Calculation Logic:
```php
$hak_cuti_tahunan = get from tb_hak_cuti_jabatan (default 12)
$total_cuti_bersama = SUM(days) from tb_cuti_bersama for this year
$cuti_terpakai = SUM(jumlah_hari) WHERE status='approved' AND year=this_year
$sisa_cuti = $hak_cuti_tahunan - $total_cuti_bersama - $cuti_terpakai
```

### Validation Rules:
1. ✅ All required fields must be filled
2. ✅ End date >= Start date
3. ✅ No overlap with existing cuti (pending/approved)
4. ✅ **Sisa cuti >= Jumlah hari diminta** (untuk jenis 'tahunan')

---

## 📞 SUPPORT & TROUBLESHOOTING

### Common Issues:

**Q: Sisa cuti tidak muncul saat pilih karyawan?**
- Cek jabatan karyawan ada di `tb_hak_cuti_jabatan`
- Cek browser console untuk JavaScript errors
- Test API endpoint: `api_get_sisa_cuti?karyawan_id=X`

**Q: Sisa cuti negatif?**
- Cek data di `tb_cuti_karyawan` - mungkin ada cuti approved berlebihan
- Cek `tb_cuti_bersama` - mungkin cuti bersama terlalu banyak
- Query manual: `SELECT * FROM v_sisa_hak_cuti WHERE karyawan_id=X`

**Q: Submit gagal terus padahal sisa cuti cukup?**
- Cek browser console untuk error
- Cek `application/logs/` untuk PHP errors
- Cek apakah ada overlap dengan cuti lain
- Test API dengan Postman untuk isolate masalah

**Q: Info box tidak muncul atau data salah?**
- Hard refresh (Ctrl+F5) untuk clear browser cache
- Cek network tab di browser DevTools
- Verify API response: `api_get_sisa_cuti`

---

## ✨ CONCLUSION

**Feature telah selesai diimplementasikan dengan lengkap:**
- ✅ Database schema & view
- ✅ Model dengan calculation logic
- ✅ Controller API endpoints
- ✅ UI dengan info box & indicators
- ✅ JavaScript dengan real-time validation
- ✅ Documentation lengkap

**Formula perhitungan:**
```
Sisa Cuti = Hak Cuti - Cuti Bersama - Cuti Terpakai
```

**Contoh nyata:**
- Hak cuti Admin: 14 hari
- Cuti bersama Idul Fitri: 5 hari (18-20 Mar)
- Cuti bersama Natal: 1 hari (24 Des)
- Total cuti bersama: 6 hari
- Sudah pakai cuti: 3 hari
- **Sisa hak cuti: 14 - 6 - 3 = 5 hari tersisa** ✅

**Notification & Validation:**
- ✅ Real-time calculation saat pilih tanggal
- ✅ Color-coded indicators (hijau/kuning/merah)
- ✅ Detailed error messages
- ✅ Prevention untuk cuti berlebihan

---

**Ready for testing and deployment!** 🚀

