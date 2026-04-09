# Dokumentasi Auto-Shift Detection dan Pemisahan Jam Kerja Reguler-Lembur

## 📋 Daftar Isi
1. [Penjelasan Sistem](#penjelasan-sistem)
2. [Konfigurasi Parameter](#konfigurasi-parameter)
3. [Logika Deteksi](#logika-deteksi)
4. [Cara Penggunaan](#cara-penggunaan)
5. [Contoh Skenario](#contoh-skenario)
6. [API Reference](#api-reference)

---

## 🎯 Penjelasan Sistem

Sistem ini secara **otomatis** membedakan antara jam kerja **REGULER** dan **LEMBUR** tanpa perlu input manual dari karyawan. Pemisahan dilakukan berdasarkan:

### 1. **Identifikasi Melalui Jadwal Kerja (Shift Scheduling)**
Sistem menggunakan algoritma **"Nearest Schedule"**:
- Saat karyawan tap masuk, sistem mencocokkan dengan jadwal yang sudah di-input
- Jika Jadwal A (08:00-16:00) sudah selesai dan ada scan baru di jam 16:05, sistem otomatis mengunci ke slot **LEMBUR**
- Tidak perlu tekan tombol khusus di mesin

### 2. **Logika "Auto-Shift" (Tanpa Tekan Tombol)**
Software bekerja dengan logika **Interval Waktu**:

#### **Minimum Gap**
- Software mengabaikan dua kali tap dalam waktu singkat (default: 10 menit)
- Mencegah data ganda/double scan

#### **Pairing Logic**
- Sistem mencari pasangan In dan Out
- In pertama dipasangkan dengan Out terdekat → **REGULER**
- In berikutnya (setelah jeda) → **LEMBUR**

### 3. **Penanganan di Database**
Data yang dikirim mesin: `ID_Karyawan | Waktu_Tap | Status_Mesin`

Proses pemisahan terjadi di **Calculation Engine**:
1. Hitung Durasi 1: `(Out 1 - In 1)` = 8 Jam → Cocok dengan jam kerja wajib
2. Deteksi Sisa: Ada In 2 dan Out 2 setelah jam kerja → kategori **OVERTIME**

---

## ⚙️ Konfigurasi Parameter

### Konstanta Sistem (dalam `M_Absen.php`)

```php
const MINIMUM_GAP_MINUTES = 10;          // Jeda minimum antara shift (menit)
const OVERTIME_THRESHOLD_MINUTES = 30;   // Toleransi overtime setelah jam pulang
const MAX_WORK_HOURS = 10;               // Maksimal jam kerja reguler
```

### Penjelasan Parameter:

| Parameter | Default | Fungsi |
|-----------|---------|---------|
| `MINIMUM_GAP_MINUTES` | 10 menit | Jeda minimum antara scan pulang reguler dan scan masuk lembur. Jika < 10 menit, dianggap scan ganda |
| `OVERTIME_THRESHOLD_MINUTES` | 30 menit | Jika scan masuk dilakukan ≥30 menit setelah jam pulang normal → otomatis LEMBUR |
| `MAX_WORK_HOURS` | 10 jam | Jika durasi kerja melebihi 10 jam, sistem akan menganggap sebagai sesi baru |

### Setting Max Stay
Untuk mencegah error "lupa absen pulang", pastikan:
- **Jeda Waktu**: Minimal 10 menit antara absen pulang reguler dan absen masuk lembur
- **Setting Max Stay**: Sistem otomatis menganggap sesi baru jika melewati batas waktu

---

## 🔍 Logika Deteksi

### Flowchart Deteksi Otomatis

```
SCAN MASUK BARU
     ↓
┌────────────────────────────────────┐
│ Cek: Sudah ada absensi reguler?   │
└────────────────────────────────────┘
     ↓                    ↓
   TIDAK                 YA
     ↓                    ↓
KATEGORI: REGULER   ┌──────────────────────────┐
                    │ Sudah scan pulang reguler?│
                    └──────────────────────────┘
                         ↓              ↓
                       TIDAK           YA
                         ↓              ↓
              KATEGORI: REGULER   ┌────────────────────┐
                                 │ Hitung jeda waktu   │
                                 └────────────────────┘
                                          ↓
                              ┌────────────────────────┐
                              │ Jeda ≥ 10 menit?       │
                              └────────────────────────┘
                                  ↓            ↓
                                YA           TIDAK
                                  ↓            ↓
                         KATEGORI: LEMBUR  TOLAK: Scan Ganda
```

### Kriteria Deteksi Lembur

Scan dianggap **LEMBUR** jika memenuhi SALAH SATU kondisi:

1. ✅ **Jeda Waktu Cukup**
   - Scan dilakukan ≥10 menit setelah scan pulang reguler
   
2. ✅ **Melewati Jam Pulang Normal**
   - Scan dilakukan ≥30 menit setelah jam pulang seharusnya
   - Contoh: Jam pulang normal 16:00, scan masuk jam 16:35 → LEMBUR

3. ✅ **Sudah Ada Absensi Reguler Lengkap**
   - Sudah scan masuk dan pulang reguler hari ini

---

## 💻 Cara Penggunaan

### 1. Scan Otomatis (Tanpa Input Manual)

**Skenario Normal:**
```
Jam 08:00 → Scan Masuk → REGULER (otomatis)
Jam 16:00 → Scan Pulang → Tutup REGULER
Jam 16:15 → Scan Masuk → LEMBUR (otomatis, jeda 15 menit)
Jam 20:00 → Scan Pulang → Tutup LEMBUR
```

**Di Kode:**
```php
// Gunakan fungsi auto-detection
$data = [
    'karyawan_id' => 123,
    'kategori_absen' => 'auto', // Biarkan kosong atau set 'auto'
    'foto_masuk' => $foto_path,
    'gps' => $gps_location
];

$result = $this->M_Absen->proses_scan_masuk_auto($data, $auto_detect = true);

// Response akan include:
// - detected_kategori: 'normal' atau 'lembur'
// - auto_detected: true
```

### 2. Manual Override (Jika Diperlukan)

Tetap bisa input manual dengan tekan tombol:

```php
// Force kategori tertentu (tidak gunakan auto-detection)
$data = [
    'karyawan_id' => 123,
    'kategori_absen' => 'lembur', // Explicit
    'keterangan' => 'Lembur project urgent'
];

$result = $this->M_Absen->proses_scan_masuk($data);
```

### 3. Cek Status Absensi Hari Ini

```php
$summary = $this->M_Absen->get_today_attendance_summary($karyawan_id);

// Output:
[
    'reguler' => [...],        // Data absensi reguler
    'lembur' => [...],         // Data absensi lembur
    'backup' => [...],         // Data absensi backup
    'has_active_shift' => true, // Ada shift yang belum scan pulang?
    'can_scan_overtime' => true // Boleh scan lembur?
]
```

---

## 📝 Contoh Skenario

### Skenario 1: Lembur Langsung Setelah Kerja Reguler
```
08:00 → Scan Masuk (REGULER)
16:00 → Scan Pulang (REGULER selesai)
------- JEDA 15 MENIT -------
16:15 → Scan Masuk (LEMBUR - auto detect)
20:00 → Scan Pulang (LEMBUR selesai)

✅ Sistem otomatis deteksi lembur karena:
   - Jeda 15 menit > minimum 10 menit
   - Scan masuk setelah jam pulang normal
```

### Skenario 2: Lembur dengan Jeda Panjang (Istirahat)
```
08:00 → Scan Masuk (REGULER)
16:00 → Scan Pulang (REGULER selesai)
------- MAKAN MALAM 1 JAM -------
17:00 → Scan Masuk (LEMBUR - auto detect)
21:00 → Scan Pulang (LEMBUR selesai)

✅ Sistem deteksi lembur karena jeda 60 menit
```

### Skenario 3: Scan Ganda (Prevented)
```
08:00 → Scan Masuk (REGULER)
08:03 → Scan Masuk (DITOLAK - jeda < 10 menit)

❌ Sistem tolak karena:
   - Jeda hanya 3 menit
   - Dianggap double tap
```

### Skenario 4: Lembur Tanpa Reguler (Shift Malam)
```
18:00 → Scan Masuk (REGULER - bukan lembur)
02:00 → Scan Pulang (REGULER selesai)

✅ Karena belum ada scan reguler sebelumnya,
   scan pertama selalu REGULER (shift malam)
```

---

## 🚀 API Reference

### 1. `detect_overtime_scan()`
Deteksi apakah scan kemungkinan adalah lembur

**Parameter:**
- `$karyawan_id` (int): ID Karyawan
- `$tanggal` (string): Tanggal scan (Y-m-d)
- `$waktu_scan` (string): Waktu scan (H:i:s)

**Return:**
```php
[
    'is_overtime' => true|false,
    'reason' => 'Penjelasan deteksi',
    'regular_shift' => [...],  // Data shift reguler
    'gap_minutes' => 15,       // Jeda dalam menit
    'jam_pulang_seharusnya' => '16:00:00'
]
```

**Contoh:**
```php
$detection = $this->M_Absen->detect_overtime_scan(123, '2026-02-23', '16:15:00');

if ($detection['is_overtime']) {
    echo "Ini adalah lembur! Alasan: " . $detection['reason'];
}
```

### 2. `auto_detect_kategori_absen()`
Otomatis tentukan kategori (normal/lembur)

**Parameter:**
- `$karyawan_id` (int)
- `$tanggal` (string)
- `$waktu_scan` (string)

**Return:**
```php
'normal' atau 'lembur'
```

**Contoh:**
```php
$kategori = $this->M_Absen->auto_detect_kategori_absen(123, '2026-02-23', '16:15:00');
// Output: 'lembur'
```

### 3. `proses_scan_masuk_auto()`
Proses scan masuk dengan auto-detection

**Parameter:**
- `$data` (array): Data scan masuk
- `$auto_detect` (bool): Aktifkan auto-detection (default: true)

**Return:**
```php
[
    'status' => 'success',
    'message' => 'Scan masuk berhasil',
    'auto_detected' => true,
    'detected_kategori' => 'lembur',
    'absensi_id' => 456,
    'jam_scan' => '16:15:00'
]
```

**Contoh:**
```php
$data = [
    'karyawan_id' => 123,
    'kategori_absen' => 'auto',
    'foto_masuk' => 'path/to/foto.jpg',
    'gps' => '-6.200000,106.816666'
];

$result = $this->M_Absen->proses_scan_masuk_auto($data);
```

### 4. `check_duplicate_scan()`
Cek apakah scan adalah duplikat

**Parameter:**
- `$karyawan_id` (int)
- `$tanggal` (string)
- `$kategori_absen` (string)
- `$minimum_gap_seconds` (int): Default 60

**Return:**
```php
[
    'is_duplicate' => true|false,
    'last_scan' => [...],
    'gap_seconds' => 45,
    'message' => 'Scan ganda terdeteksi...'
]
```

### 5. `get_today_attendance_summary()`
Ringkasan absensi hari ini (semua kategori)

**Parameter:**
- `$karyawan_id` (int)
- `$tanggal` (string): Optional, default today

**Return:**
```php
[
    'tanggal' => '2026-02-23',
    'total_records' => 2,
    'reguler' => [...],
    'backup' => null,
    'lembur' => [...],
    'has_active_shift' => false,
    'can_scan_overtime' => true
]
```

---

## 🔧 Troubleshooting

### Problem 1: Lembur Tidak Terdeteksi
**Kemungkinan Penyebab:**
- Jeda waktu < 10 menit
- Belum scan pulang reguler

**Solusi:**
- Pastikan scan pulang reguler dulu
- Tunggu minimal 10 menit sebelum scan masuk lembur

### Problem 2: Scan Ditolak (Double Tap)
**Kemungkinan Penyebab:**
- Scan terlalu cepat setelah scan sebelumnya

**Solusi:**
- Tunggu minimal 1 menit sebelum scan ulang
- Cek apakah scan sebelumnya sudah berhasil

### Problem 3: Semua Scan Jadi REGULER
**Kemungkinan Penyebab:**
- Auto-detection tidak aktif
- Jam pulang seharusnya tidak ditemukan

**Solusi:**
1. Pastikan menggunakan `proses_scan_masuk_auto()` bukan `proses_scan_masuk()`
2. Cek jadwal/template jam kerja sudah di-setup
3. Gunakan manual override jika perlu

---

## 📊 Monitoring & Logging

Sistem mencatat semua deteksi ke log file:

```
[2026-02-23 16:15:32] INFO: Auto-detect kategori untuk karyawan 123: lembur
[2026-02-23 16:15:32] INFO: Jeda 15 menit dari scan pulang reguler
```

**Lokasi Log:**
`application/logs/log-YYYY-MM-DD.php`

---

## 🎓 Best Practices

1. ✅ **Gunakan Auto-Detection** untuk kemudahan
2. ✅ **Setup Jadwal Jam Kerja** untuk deteksi optimal
3. ✅ **Berikan Jeda 10 Menit** antara shift
4. ✅ **Monitor Log** untuk debugging
5. ✅ **Edukasi Karyawan** tentang minimal gap time

---

## 📞 Support

Jika ada pertanyaan atau masalah, hubungi tim IT atau buka issue di repository.

**Dibuat:** Februari 2026  
**Versi:** 1.0.0  
**Penulis:** System Developer
