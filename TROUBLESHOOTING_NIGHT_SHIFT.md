# 🔧 TROUBLESHOOTING: Night Shift Scan Issue

**Date:** 27 Feb 2026  
**Problem:** Scan jam 04:16:47 terdeteksi sebagai scan MASUK, bukan scan PULANG  
**Expected:** Auto-redirect ke scan pulang untuk night shift

---

## 🔍 Root Cause Analysis

Berdasarkan console log:
```
scan:2361 🎯 API Scan Masuk Response: {status: 'success', message: 'Scan masuk berhasil...
```

**Artinya:** Function `cek_absen_belum_pulang()` TIDAK menemukan shift yang belum pulang.

**Possible Causes:**
1. ❌ **Kategori Mismatch** - Scan masuk pakai "backup", scan pulang pakai "normal"
2. ❌ **Already Completed** - Record sudah ada jam_scan_pulang (sudah pulang sebelumnya)
3. ❌ **Beyond Time Range** - Scan masuk > 48 jam yang lalu
4. ❌ **Duration Out of Range** - Durasi < 1 jam atau > 18 jam

---

## ✅ FIXES APPLIED

### 1. Added Debug Logging
**File:** `application/models/M_Absen.php`  
**Changes:**
- Added detailed console logs untuk track detection
- Log shows: karyawan_id, kategori, waktu scan
- Log shows: Found/not found uncompleted shift
- Log shows: Duration validation result

**Next Time Scan:**
Check file: `application/logs/log-2026-02-27.php`  
Look for: `🔍 Scan Masuk Detection` and `🌙 Night Shift Detected`

### 2. Fixed SQL Migration File
**New File:** [night_shift_migration_simple.sql](night_shift_migration_simple.sql)  
**Old File:** database_alter_night_shift.sql (updated)

**Run Migration (Choose One):**

**Option A: HeidiSQL / phpMyAdmin (Recommended)**
1. Open HeidiSQL
2. Select database `payrol_ryancatering`
3. Go to "Query" tab
4. Copy-paste isi file `night_shift_migration_simple.sql`
5. Click Execute (F9)
6. Should see: "Migration Complete, X night shifts detected"

**Option B: Command Line**
```bash
# Dari folder payrol_ryanctr
mysql -u root -p
# Masukkan password
USE payrol_ryancatering;
SOURCE night_shift_migration_simple.sql;
```

### 3. Created Debug SQL
**File:** [debug_night_shift_scan.sql](debug_night_shift_scan.sql)  
**Purpose:** Find why scan 04:16 tidak terdeteksi

---

## 📋 STEP-BY-STEP DEBUGGING

### Step 1: Run Debug Query
1. Open HeidiSQL
2. Select database `payrol_ryancatering`
3. Open file `debug_night_shift_scan.sql`
4. **UBAH angka 41** di semua query dengan karyawan_id yang actual
5. Run query 1-5 satu per satu
6. Screenshot hasil dan share

**Expected Results:**

**Query 1 - Should show:**
```
| absensi_id | kategori_absen | jam_scan_masuk | jam_scan_pulang | status |
|------------|----------------|----------------|-----------------|---------|
| 69         | backup         | 2026-02-26 19:15:00 | NULL | BELUM PULANG ⚠️ |
```

**If jam_scan_pulang is NULL:** Function SHOULD find it  
**If jam_scan_pulang is NOT NULL:** Already completed, that's why not detected

**Query 5 - Should show:**
```
| validation_status |
|-------------------|
| ✅ VALID for auto-redirect |
```

**If validation_status is ❌:** That's why detection failed

---

## 🎯 MOST LIKELY ISSUE: Category Mismatch

**Scenario:**
```
19:15 - Scan masuk dengan kategori: BACKUP
04:16 - Scan lagi dengan kategori: NORMAL (atau BACKUP? atau LEMBUR?)
```

**Code Logic:**
```php
$absen_belum_pulang = $this->cek_absen_belum_pulang($karyawan_id, $kategori_absen);
```

Jika `$kategori_absen` berbeda, function tidak akan menemukan record!

**Solution 1: Scan dengan Kategori yang Sama**
- Pilih kategori yang sama saat scan pulang

**Solution 2: Modify Code (Ignore Category)**
File: `application/models/M_Absen.php`  
Line: ~330

Change from:
```php
$absen_belum_pulang = $this->cek_absen_belum_pulang($karyawan_id, $kategori_absen);
```

To:
```php
$absen_belum_pulang = $this->cek_absen_belum_pulang($karyawan_id, null); // null = any category
```

**Trade-off:** This will auto-redirect even if categories different

---

## 🧪 TESTING PROCEDURE

### Test 1: Category Match (Recommended)
1. Scan masuk: Kategori BACKUP
2. Wait or manipulate time
3. Scan pulang: Kategori BACKUP (HARUS SAMA!)
4. Should see: "Scan pulang berhasil (Night Shift: Durasi kerja X jam)"

### Test 2: Check Logs
After scan, check:
```bash
# Open dengan text editor
application/logs/log-2026-02-27.php

# Look for:
🔍 Scan Masuk Detection - Karyawan: X, Kategori: Y
⚠️ Found uncompleted shift: ID=X, Jam Masuk=Y
⏱️ Duration validation: Valid=true, Hours=X
🌙 Night Shift Detected! Auto-redirecting
```

### Test 3: SQL Verification
Run debug_night_shift_scan.sql queries to see database state

---

## 📝 CHECKLIST

**Before Testing:**
- [ ] Run migration: `night_shift_migration_simple.sql`
- [ ] Verify fields exist (query di migration akan show hasil)
- [ ] Clear existing incomplete records OR note their kategori

**During Testing:**
- [ ] Note down kategori yang dipakai saat scan masuk
- [ ] Use SAME kategori saat scan pulang
- [ ] Check console browser untuk log
- [ ] Check PHP log file untuk debug info

**After Testing:**
- [ ] Run debug SQL untuk verifikasi
- [ ] Share hasil query 1-5
- [ ] Share PHP log content (lines with 🔍 🌙 ⏱️)

---

## 🎬 QUICK FIX NOW

**If you want to test RIGHT NOW without waiting:**

1. **Clear incomplete shift:**
```sql
-- Find incomplete shift
SELECT absensi_id, kategori_absen, jam_scan_masuk 
FROM tb_absensi 
WHERE karyawan_id = 41 
  AND jam_scan_pulang IS NULL 
ORDER BY jam_scan_masuk DESC 
LIMIT 1;

-- Option A: Complete it manually
UPDATE tb_absensi 
SET jam_scan_pulang = '2026-02-27 04:16:47' 
WHERE absensi_id = 69; -- Use actual ID

-- Option B: Delete incomplete record
DELETE FROM tb_absensi WHERE absensi_id = 69;
```

2. **Test fresh:**
- Scan masuk backup: Should create new record
- Wait 2-3 hours or manipulate timestamp
- Scan pulang backup: Should auto-redirect

---

## 🔗 Files Created

1. **[night_shift_migration_simple.sql](night_shift_migration_simple.sql)** - Run this to add database fields
2. **[debug_night_shift_scan.sql](debug_night_shift_scan.sql)** - Run this to debug current issue
3. **[M_Absen.php](application/models/M_Absen.php)** - Updated with debug logging

---

## 📞 Next Steps

1. ✅ Run migration SQL
2. ✅ Run debug SQL (change karyawan_id = 41 to actual)
3. ✅ Share results dari Query 1-5
4. ✅ Test scan lagi dan share console + PHP logs

**Expected After Fix:**  
✅ Scan masuk backup 19:15 → Record created  
✅ Scan lagi 04:16 → Auto-detected as scan pulang  
✅ Console shows: "night_shift_detected: true"  
✅ Only 1 record in database for that shift

---

**Status:** Waiting for debug query results  
**Priority:** HIGH - Need to verify category match issue
