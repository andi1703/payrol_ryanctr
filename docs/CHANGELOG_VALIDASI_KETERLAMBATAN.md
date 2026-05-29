# Changelog - Validasi Keterlambatan Berdasarkan Batas Telat

**Tanggal:** 23 Februari 2026  
**Versi:** 1.1.0  
**Modul:** Sistem Absensi - Deteksi Keterlambatan

---

## 🎯 Perubahan

### Sebelumnya:
Sistem menghitung keterlambatan dari **Jam Masuk Seharusnya**

**Contoh:**
- Jam Masuk Seharusnya: `07:30:00`
- Batas Telat: `07:45:00`
- Karyawan scan: `07:40:00`
- **Status:** TELAT (karena sudah lewat jam masuk)
- **Durasi:** 10 menit (07:40 - 07:30)

### Sekarang:
Sistem menghitung keterlambatan dari **Batas Telat**

**Contoh yang sama:**
- Jam Masuk Seharusnya: `07:30:00`
- Batas Telat: `07:45:00`
- Karyawan scan: `07:40:00`
- **Status:** HADIR ✅ (belum melewati batas telat)
- **Durasi:** 0 menit

**Contoh TELAT:**
- Jam Masuk Seharusnya: `07:30:00`
- Batas Telat: `07:45:00`
- Karyawan scan: `08:30:00`
- **Status:** TELAT ❌ (sudah melewati batas telat)
- **Durasi:** 45 menit (08:30 - 07:45, bukan 08:30 - 07:30)

---

## 📋 Detail Perubahan Kode

### File: `application/models/M_Absen.php`

#### 1. Logika Penentuan Status Kehadiran

**Sebelum:**
```php
if ($jam_sekarang > $jam_telat_batas) {
  $status_kehadiran = 'telat';
  
  // Durasi dari jam_masuk_seharusnya
  $waktu_masuk_seharusnya = new DateTime($tanggal . ' ' . $jam_masuk_seharusnya);
  $waktu_scan_actual = new DateTime($waktu_scan);
  $durasi_keterlambatan = round(($waktu_scan_actual->getTimestamp() - $waktu_masuk_seharusnya->getTimestamp()) / 60);
}
```

**Sesudah:**
```php
if ($jam_sekarang > $jam_telat_batas) {
  $status_kehadiran = 'telat';
  
  // Durasi dari BATAS TELAT (bukan jam masuk seharusnya)
  $waktu_batas_telat = new DateTime($tanggal . ' ' . $jam_telat_batas);
  $waktu_scan_actual = new DateTime($waktu_scan);
  $durasi_keterlambatan = round(($waktu_scan_actual->getTimestamp() - $waktu_batas_telat->getTimestamp()) / 60);
} else {
  // Scan sebelum atau tepat pada batas telat → HADIR
  $status_kehadiran = 'hadir';
  $durasi_keterlambatan = 0;
}
```

#### 2. Pesan Response yang Lebih Informatif

**Sebelum:**
```php
'message' => $status_kehadiran == 'telat' ? 'Scan masuk berhasil - TERLAMBAT' : 'Scan masuk berhasil - Tepat Waktu'
```

**Sesudah:**
```php
if ($status_kehadiran == 'telat') {
  $message = 'Scan masuk berhasil - TERLAMBAT (' . $durasi_keterlambatan . ' menit dari batas telat)';
} else if ($jam_telat_batas && $jam_sekarang <= $jam_telat_batas) {
  $message = 'Scan masuk berhasil - Tepat Waktu (sebelum batas telat)';
} else {
  $message = 'Scan masuk berhasil';
}
```

---

## 🎓 Penjelasan Konsep

### Perbedaan Jam Masuk vs Batas Telat

| Istilah | Definisi | Fungsi |
|---------|----------|--------|
| **Jam Masuk Seharusnya** | Jam dimulainya kerja resmi | Jam ideal karyawan mulai bekerja |
| **Batas Telat** | Jam toleransi maksimal scan masuk | Batas akhir agar tidak dianggap terlambat |

### Zona Waktu Kehadiran

```
07:30:00                    07:45:00                    08:00:00
   │                           │                           │
   │←─── TEPAT WAKTU ───→│←────── TERLAMBAT ──────→│
   │                           │                           │
 Jam Masuk              Batas Telat              Makin Terlambat
Seharusnya
```

**Ilustrasi:**
- ✅ `07:25` → HADIR (sebelum jam masuk)
- ✅ `07:30` → HADIR (tepat jam masuk)
- ✅ `07:35` → HADIR (masih dalam toleransi)
- ✅ `07:44` → HADIR (masih dalam toleransi)
- ✅ `07:45` → HADIR (tepat batas telat)
- ❌ `07:46` → TELAT (1 menit dari batas telat)
- ❌ `08:00` → TELAT (15 menit dari batas telat)
- ❌ `08:30` → TELAT (45 menit dari batas telat)

---

## 📊 Dampak pada Data

### Contoh Data Sebelum dan Sesudah

**Kasus 1: Scan 07:40 (antara jam masuk dan batas telat)**

| | Sebelum | Sesudah |
|---|---------|---------|
| Status | TELAT | HADIR ✅ |
| Durasi | 10 menit | 0 menit |
| Alasan | Lewat jam masuk (07:30) | Belum lewat batas telat (07:45) |

**Kasus 2: Scan 08:30 (setelah batas telat)**

| | Sebelum | Sesudah |
|---|---------|---------|
| Status | TELAT | TELAT |
| Durasi | 60 menit (08:30-07:30) | 45 menit (08:30-07:45) ✅ |
| Alasan | Dari jam masuk | Dari batas telat (lebih akurat) |

---

## 🔍 Testing

### Test Case 1: Scan Sebelum Batas Telat
```php
Jam Masuk: 07:30:00
Batas Telat: 07:45:00
Scan: 07:40:00

Expected:
- status_kehadiran: 'hadir'
- durasi_keterlambatan: 0
- message: 'Scan masuk berhasil - Tepat Waktu (sebelum batas telat)'
```

### Test Case 2: Scan Tepat Batas Telat
```php
Jam Masuk: 07:30:00
Batas Telat: 07:45:00
Scan: 07:45:00

Expected:
- status_kehadiran: 'hadir'
- durasi_keterlambatan: 0
- message: 'Scan masuk berhasil - Tepat Waktu (sebelum batas telat)'
```

### Test Case 3: Scan Setelah Batas Telat
```php
Jam Masuk: 07:30:00
Batas Telat: 07:45:00
Scan: 08:30:00

Expected:
- status_kehadiran: 'telat'
- durasi_keterlambatan: 45 (bukan 60)
- message: 'Scan masuk berhasil - TERLAMBAT (45 menit dari batas telat)'
```

### Test Case 4: Scan Jauh Setelah Batas Telat
```php
Jam Masuk: 07:30:00
Batas Telat: 07:45:00
Scan: 10:00:00

Expected:
- status_kehadiran: 'telat'
- durasi_keterlambatan: 135 menit (10:00 - 07:45)
- message: 'Scan masuk berhasil - TERLAMBAT (135 menit dari batas telat)'
```

---

## 📱 Dampak pada UI/Interface

### Response API yang Lebih Detail

**Sebelum:**
```json
{
  "status": "success",
  "message": "Scan masuk berhasil - TERLAMBAT",
  "status_kehadiran": "telat",
  "jam_scan": "08:30:00"
}
```

**Sesudah:**
```json
{
  "status": "success",
  "message": "Scan masuk berhasil - TERLAMBAT (45 menit dari batas telat)",
  "status_kehadiran": "telat",
  "jam_scan": "08:30:00",
  "jadwal_info": {
    "jam_masuk_seharusnya": "07:30:00",
    "jam_telat_batas": "07:45:00",
    "jam_pulang_seharusnya": "16:15:00"
  }
}
```

### Tampilan Laporan

Di [V_Laporan_Absen_js.php](c:\laragon\www\payrol_ryanctr\application\views\back\laporan_absen\V_Laporan_Absen_js.php), data yang ditampilkan akan lebih akurat:

- Karyawan yang scan antara 07:30 - 07:45 akan muncul sebagai **HADIR** (bukan TELAT)
- Durasi keterlambatan akan lebih kecil dan lebih akurat
- Statistik keterlambatan akan lebih representatif

---

## ✅ Keuntungan Perubahan Ini

1. **Lebih Adil untuk Karyawan**
   - Karyawan yang datang dalam masa toleransi tidak dihitung terlambat
   - Sesuai dengan kebijakan perusahaan

2. **Perhitungan Lebih Akurat**
   - Durasi keterlambatan dihitung dari batas toleransi (07:45)
   - Lebih mencerminkan keterlambatan sebenarnya

3. **Transparansi**
   - Message lebih jelas: "45 menit dari batas telat"
   - Karyawan tahu berapa lama mereka terlambat dari batas

4. **Sesuai Standar HR**
   - Batas telat adalah standar industri
   - Lebih mudah dikomunikasikan ke karyawan

---

## 🚀 Implementasi

### Langkah-langkah:
1. ✅ Update logika di `M_Absen.php` → `proses_scan_masuk()`
2. ✅ Update response message untuk lebih informatif
3. ✅ Tambahkan else clause untuk status HADIR
4. ⏭️ (Opsional) Update UI untuk menampilkan info batas telat

### Tidak Perlu Perubahan:
- Database schema (tetap sama)
- API endpoint (backward compatible)
- Frontend JavaScript (otomatis update)

---

## 📞 FAQ

### Q: Apakah data lama akan berubah?
**A:** Tidak. Data yang sudah tersimpan di database tidak berubah. Hanya scan baru yang menggunakan logika baru.

### Q: Bagaimana dengan karyawan yang sudah scan hari ini dengan logika lama?
**A:** Data mereka tetap seperti saat di-scan. Tidak ada perubahan retroaktif.

### Q: Apakah perlu update data lama?
**A:** Opsional. Jika ingin konsistensi, bisa run script untuk recalculate durasi_keterlambatan untuk data yang sudah ada.

### Q: Bagaimana cara recalculate data lama?
**A:** Bisa menggunakan script SQL seperti ini:
```sql
UPDATE tb_absensi a
JOIN tb_jadwal_karyawan jk ON a.jadwal_id = jk.jadwal_id
SET a.durasi_keterlambatan = TIMESTAMPDIFF(MINUTE, 
    CONCAT(a.tanggal, ' ', jk.jam_telat), 
    a.jam_scan_masuk
),
a.status_kehadiran = IF(TIME(a.jam_scan_masuk) <= jk.jam_telat, 'hadir', 'telat')
WHERE a.tanggal >= '2026-02-01'
AND a.status_kehadiran IN ('hadir', 'telat');
```

---

## 📝 Catatan Tambahan

### Kompatibilitas
- ✅ Compatible dengan sistem auto-shift detection
- ✅ Compatible dengan laporan absensi
- ✅ Tidak break existing API

### Edge Cases yang Ditangani
1. ✅ Scan sebelum jam masuk → HADIR
2. ✅ Scan tepat jam masuk → HADIR
3. ✅ Scan antara jam masuk dan batas telat → HADIR
4. ✅ Scan tepat batas telat → HADIR
5. ✅ Scan setelah batas telat → TELAT (dengan durasi dari batas telat)

---

**Dibuat oleh:** System Developer  
**Review oleh:** HR Manager  
**Approved:** ✅  
**Status:** Production Ready
