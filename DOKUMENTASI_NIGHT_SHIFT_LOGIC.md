# DOKUMENTASI: Night Shift Logic & Day Break Time

**Update:** 26 Februari 2026  
**Feature:** Mengatasi masalah shift malam yang crossing day (melewati tengah malam)

---

## 🎯 Problem Statement

### Tantangan Utama Night Shift
Data absensi shift malam yang melewati batas tengah malam (00:00) menyebabkan:
- **Tanggal masuk** dan **tanggal pulang** berbeda
- Sistem menganggap karyawan tidak absen pulang di hari pertama
- Scan pulang di hari kedua dianggap sebagai scan masuk baru (bentrok!)

**Contoh Kasus:**
```
Karyawan scan masuk: 19:15 (Senin, 23 Feb)
Karyawan scan pulang: 04:00 (Selasa, 24 Feb)

Problem: 
❌ Sistem berpikir karyawan masuk tapi tidak pulang di Senin
❌ Scan jam 04:00 Selasa dianggap scan masuk baru → DATA DUPLIKAT!
```

---

## ✨ Solution: Day Break Time Logic

### Konsep Day Break Time
**Day Break Time** adalah batas pergantian hari untuk sistem absensi.

**Default:** 12:00 siang  
**Artinya:** Semua absen dari 12:00 hari ini sampai 11:59 besok = **SATU HARI KERJA YANG SAMA**

### Ilustrasi Visual
```
Timeline:
[Senin 12:00] ──────→ [Selasa 11:59] = SATU HARI KERJA (Senin)
                 ↓
            19:00 Masuk
            00:00 Tengah malam (tidak masalah!)
            04:00 Pulang

Hasil: Keduanya masuk dalam satu record absensi Senin ✅
```

---

## 🔧 Implementasi Teknis

### 1. Database Schema
**File:** `database_alter_night_shift.sql`

```sql
-- Field baru di tb_jam_kerja
ALTER TABLE tb_jam_kerja 
ADD COLUMN is_night_shift TINYINT(1) DEFAULT 0;

-- Field baru di tb_jam_kerja_master
ALTER TABLE tb_jam_kerja_master 
ADD COLUMN day_break_time TIME DEFAULT '12:00:00';
ADD COLUMN max_work_duration_hours INT DEFAULT 16;

-- Field baru di tb_jadwal_karyawan
ALTER TABLE tb_jadwal_karyawan 
ADD COLUMN is_night_shift TINYINT(1) DEFAULT 0;
```

**Auto-detect Night Shift:**
```sql
UPDATE tb_jam_kerja 
SET is_night_shift = 1 
WHERE TIME_TO_SEC(jam_pulang) < TIME_TO_SEC(jam_masuk);
```

### 2. PHP Functions (M_Absen.php)

#### a. Get Day Break Time
```php
public function get_day_break_time($karyawan_id = null, $jadwal_id = null)
```
- Prioritas 1: Dari jadwal spesifik
- Prioritas 2: Dari jabatan karyawan
- Default: 12:00:00

#### b. Calculate Effective Date
```php
public function calculate_effective_date($scan_datetime, $day_break_time)
```
**Logic:**
- Jika scan **SEBELUM** day break → tanggal = hari kemarin
- Jika scan **SETELAH** day break → tanggal = hari ini

**Contoh:**
```php
$scan = "2026-02-24 04:00:00";
$day_break = "12:00:00";
$effective_date = calculate_effective_date($scan, $day_break);
// Result: "2026-02-23" (bukan 24!)
```

#### c. Validate Work Duration
```php
public function validate_work_duration($jam_masuk, $jam_pulang, $max_hours = 16)
```
**Range Validation:**
- ✅ Valid: 1-16 jam (default)
- ❌ Invalid: < 1 jam (terlalu singkat) atau > 16 jam (terlalu lama)

**Return:**
```php
[
  'valid' => true/false,
  'duration_hours' => 9.5,
  'duration_minutes' => 570,
  'message' => 'Valid' / 'Durasi tidak valid'
]
```

#### d. Is Night Shift
```php
public function is_night_shift($jadwal_id = null, $jam_masuk = null, $jam_pulang = null)
```
**Detection:**
- Cara 1: Check flag `is_night_shift` di database
- Cara 2: Hitung: jika `jam_pulang < jam_masuk` → night shift

#### e. Enhanced Check Absen Belum Pulang
```php
public function cek_absen_belum_pulang($karyawan_id, $kategori_absen = null)
```
**Fitur:**
- Cari absen belum pulang dalam 48 jam ke belakang
- Tambahkan info `day_break_time` dan `effective_date`
- Support multiple kategori (normal, backup, lembur)

---

## 🔄 Workflow: Scan Absensi dengan Night Shift

### Flowchart Logic
```
[SCAN MASUK BARU]
      ↓
Cek: Ada absen belum pulang?
      ↓
   [ADA] ─────→ Validate Work Duration
      ↓              ↓
      ↓         [Valid: 1-18 jam]
      ↓              ↓
      ↓         AUTO REDIRECT → Scan Pulang ✅
      ↓         (Night Shift Detected!)
      ↓
   [TIDAK ADA]
      ↓
Lanjut proses scan masuk normal
```

### Pseudo Code
```php
// Step 1: Cek absen belum pulang
$absen_belum_pulang = $this->cek_absen_belum_pulang($karyawan_id, $kategori);

if ($absen_belum_pulang) {
    // Step 2: Validate duration
    $validation = $this->validate_work_duration(
        $absen_belum_pulang['jam_scan_masuk'], 
        $waktu_scan_sekarang, 
        18 // max hours
    );
    
    // Step 3: Auto-redirect if valid
    if ($validation['valid'] && $validation['duration_hours'] >= 1) {
        return $this->proses_scan_pulang([
            'karyawan_id' => $karyawan_id,
            'absensi_id_target' => $absen_belum_pulang['absensi_id']
        ]);
    }
}

// Step 4: Process as normal scan masuk
return $this->proses_scan_masuk($data);
```

---

## 📊 Contoh Skenario

### Skenario 1: Night Shift Normal (Backup)
```
Input:
- Scan masuk: 23 Feb 2026, 19:15 (Backup shift)
- Scan pulang: 24 Feb 2026, 04:00

Process:
1. Scan 19:15 → Insert new record
   tanggal: 2026-02-23
   kategori: backup
   jam_scan_masuk: 2026-02-23 19:15:00
   jam_scan_pulang: NULL

2. Scan 04:00 → System detect:
   - Ada absen belum pulang dari kategori backup
   - Durasi: 8.75 jam (VALID)
   - AUTO REDIRECT ke scan pulang

3. Update record:
   jam_scan_pulang: 2026-02-24 04:00:00
   durasi_kerja: 525 menit (8j 45m)

Result: ✅ Satu record lengkap di tanggal 23 Feb
```

### Skenario 2: Regular Shift (Tidak Night Shift)
```
Input:
- Scan masuk: 24 Feb 2026, 07:00
- Scan pulang: 24 Feb 2026, 16:00

Process:
1. Scan 07:00 → Insert new record
2. Scan 16:00 → Normal scan pulang (same day)

Result: ✅ Process normal tanpa redirect
```

### Skenario 3: Edge Case - Gap Terlalu Lama
```
Input:
- Scan masuk: 23 Feb 2026, 08:00
- Scan (next day): 25 Feb 2026, 08:00

Process:
1. Scan 08:00 (23 Feb) → Insert record
2. Scan 08:00 (25 Feb) → System detect:
   - Ada absen belum pulang
   - Durasi: 48 jam (INVALID - terlalu lama!)
   - TIDAK redirect, process sebagai scan masuk baru

Result: ⚠️ Warning atau error - karyawan lupa scan pulang
```

---

## 🎛️ Configuration

### Customize Day Break Time
```php
// Default untuk semua template
UPDATE tb_jam_kerja_master 
SET day_break_time = '10:00:00' 
WHERE nama LIKE '%Office%';

// Custom untuk shift malam
UPDATE tb_jam_kerja_master 
SET day_break_time = '14:00:00', 
    max_work_duration_hours = 12 
WHERE nama LIKE '%Shift Malam%';
```

### Mark Existing Shifts as Night Shift
```sql
-- Auto-detect berdasarkan jam
UPDATE tb_jam_kerja 
SET is_night_shift = 1 
WHERE TIME_TO_SEC(jam_pulang) < TIME_TO_SEC(jam_masuk);

-- Manual untuk jadwal spesifik
UPDATE tb_jadwal_karyawan 
SET is_night_shift = 1 
WHERE shift = 'malam' AND tanggal >= '2026-02-01';
```

---

## 🧪 Testing Guide

### Test Case 1: Night Shift Backup
```bash
# Scan masuk
curl -X POST http://localhost/payrol_ryanctr/Back_Absen/api_scan_masuk \
  -d "karyawan_id=1" \
  -d "kategori_absen=backup" \
  -d "backup_untuk_karyawan_id=5"

# Wait 8 hours (atau manipulasi time)

# Scan pulang - should auto-detect as scan pulang
curl -X POST http://localhost/payrol_ryanctr/Back_Absen/api_scan_masuk \
  -d "karyawan_id=1" \
  -d "kategori_absen=backup"

# Expected response:
{
  "status": "success",
  "message": "Scan pulang berhasil (Night Shift: Durasi kerja 8.5 jam)",
  "night_shift_detected": true,
  "work_duration": "8.5 jam"
}
```

### Test Case 2: Invalid Duration
```php
// Scan dengan gap > 18 jam
$validation = $M_Absen->validate_work_duration(
    '2026-02-23 08:00:00',
    '2026-02-24 14:00:00',
    18
);

// Expected:
// valid = false (30 jam > 18 jam max)
```

---

## 📈 Benefits

✅ **No More Duplicate Records** - Scan pulang night shift tidak bikin record baru  
✅ **Accurate Reporting** - Semua data masuk di tanggal yang benar  
✅ **Transparent Logic** - Pesan "Night Shift Detected" memberi feedback jelas  
✅ **Flexible Configuration** - Day break time dapat disesuaikan per template  
✅ **Backward Compatible** - Data lama tetap berfungsi (default is_night_shift = 0)

---

## 🔍 Troubleshooting

### Problem: Scan pulang tetap jadi scan masuk baru
**Possible Causes:**
1. Duration validation failed (< 1 jam atau > 18 jam)
2. Kategori absen tidak match
3. Ada scan pulang tapi tidak tercatat di database

**Solution:**
```sql
-- Check absen aktif
SELECT * FROM tb_absensi 
WHERE karyawan_id = 1 
  AND jam_scan_pulang IS NULL 
ORDER BY jam_scan_masuk DESC 
LIMIT 1;

-- Check duration
SELECT 
    jam_scan_masuk,
    NOW() as now,
    TIMESTAMPDIFF(HOUR, jam_scan_masuk, NOW()) as gap_hours
FROM tb_absensi 
WHERE karyawan_id = 1 AND jam_scan_pulang IS NULL;
```

### Problem: Day break time tidak diterapkan
**Check:**
```sql
SELECT 
    jkm.nama,
    jkm.day_break_time,
    jkm.max_work_duration_hours
FROM tb_jam_kerja_master jkm;
```

**Fix:**
```sql
-- Set default jika NULL
UPDATE tb_jam_kerja_master 
SET day_break_time = '12:00:00' 
WHERE day_break_time IS NULL;
```

---

## 📝 Notes

- **Minimum Duration:** 1 jam (untuk menghindari double tap)
- **Maximum Duration:** 18 jam (default, bisa diubah)
- **Backward Scan:** Sistem cari dalam 48 jam ke belakang
- **Category Match:** Hanya match kategori yang sama (normal/backup/lembur)

---

## 🚀 Next Steps

1. Run `database_alter_night_shift.sql`
2. Update existing shift data dengan query auto-detect
3. Test dengan skenario night shift
4. Monitor log untuk "Night Shift Detected" message
5. Adjust `max_work_duration_hours` sesuai kebutuhan perusahaan

---

**Developer:** Ryan Catering Payroll System  
**Version:** 2.0 - Night Shift Support  
**Last Updated:** 26 Februari 2026
