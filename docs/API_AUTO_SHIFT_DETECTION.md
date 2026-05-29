# API Auto-Shift Detection Documentation

## 📋 Daftar Endpoint Baru

1. [Scan Masuk dengan Auto-Detection](#1-scan-masuk-dengan-auto-detection)
2. [Ringkasan Absensi Hari Ini](#2-ringkasan-absensi-hari-ini)
3. [Deteksi Overtime](#3-deteksi-overtime)
4. [Check Duplicate Scan](#4-check-duplicate-scan)

---

## 1. Scan Masuk dengan Auto-Detection

**Endpoint:** `/Back_Absen/api_scan_masuk`  
**Method:** `POST`  
**Content-Type:** `application/x-www-form-urlencoded` atau `multipart/form-data`

### Deskripsi
Endpoint ini melakukan scan masuk dengan **auto-detection** kategori absensi. Sistem otomatis menentukan apakah scan adalah REGULER atau LEMBUR berdasarkan:
- Histori absensi hari ini
- Jeda waktu dari scan sebelumnya
- Jadwal jam kerja

### Request Parameters

| Parameter | Type | Required | Default | Deskripsi |
|-----------|------|----------|---------|-----------|
| `karyawan_id` | int | **Ya** | - | ID Karyawan |
| `kategori_absen` | string | Tidak | `auto` | `auto`, `normal`, `backup`, `lembur` |
| `auto_detect` | boolean | Tidak | `true` | Aktifkan auto-detection |
| `foto_masuk` | file | Tidak | - | File foto (multipart) |
| `foto_masuk_base64` | string | Tidak | - | Foto dalam format base64 |
| `gps` | string | Tidak | - | Koordinat GPS (contoh: `-6.200000,106.816666`) |
| `device_info` | string | Tidak | - | Info device untuk logging |
| `jadwal_id` | int | Tidak | - | ID Jadwal (jika ada) |
| `keterangan` | string | Tidak | - | Keterangan tambahan |

**Khusus untuk `kategori_absen = backup`:**
| Parameter | Type | Required | Deskripsi |
|-----------|------|----------|-----------|
| `backup_untuk_karyawan_id` | int | **Ya** | ID karyawan yang digantikan |
| `alasan_backup` | string | **Ya** | Alasan backup |

### Response Success

```json
{
  "status": "success",
  "message": "Scan masuk berhasil - Tepat Waktu",
  "absensi_id": 123,
  "status_kehadiran": "hadir",
  "jam_scan": "08:00:45",
  "auto_detected": true,
  "detected_kategori": "normal",
  "jadwal_info": {
    "jam_masuk_seharusnya": "08:00:00",
    "jam_telat_batas": "08:30:00",
    "jam_pulang_seharusnya": "16:00:00",
    "shift": "Jabatan: Staff - Senin",
    "sumber": "Template Mingguan"
  },
  "karyawan": {
    "nama": "John Doe",
    "nik": "EMP001"
  }
}
```

### Response dengan Lembur Auto-Detected

```json
{
  "status": "success",
  "message": "Scan masuk berhasil - Tepat Waktu",
  "absensi_id": 124,
  "status_kehadiran": "hadir",
  "jam_scan": "16:15:30",
  "auto_detected": true,
  "detected_kategori": "lembur",
  "jadwal_info": {
    "jam_masuk_seharusnya": "16:00:00",
    "jam_telat_batas": "16:00:00",
    "jam_pulang_seharusnya": "20:00:00",
    "shift": "Lembur Shift",
    "sumber": "Auto-Detected"
  },
  "karyawan": {
    "nama": "John Doe",
    "nik": "EMP001"
  }
}
```

### Response Error

```json
{
  "status": "error",
  "message": "Karyawan sudah scan masuk untuk kategori NORMAL hari ini"
}
```

### Contoh Request (cURL)

#### Auto-Detection (Default)
```bash
curl -X POST http://localhost/payrol_ryanctr/Back_Absen/api_scan_masuk \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "karyawan_id=123" \
  -d "kategori_absen=auto" \
  -d "gps=-6.200000,106.816666"
```

#### Manual Override (Force Normal)
```bash
curl -X POST http://localhost/payrol_ryanctr/Back_Absen/api_scan_masuk \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "karyawan_id=123" \
  -d "kategori_absen=normal" \
  -d "auto_detect=false" \
  -d "gps=-6.200000,106.816666"
```

#### Dengan Foto Base64
```bash
curl -X POST http://localhost/payrol_ryanctr/Back_Absen/api_scan_masuk \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "karyawan_id=123" \
  -d "kategori_absen=auto" \
  -d "foto_masuk_base64=data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD..."
```

---

## 2. Ringkasan Absensi Hari Ini

**Endpoint:** `/Back_Absen/api_attendance_summary/{karyawan_id}`  
**Method:** `GET`

### Deskripsi
Mendapatkan ringkasan lengkap absensi karyawan untuk hari tertentu, termasuk semua kategori (reguler, backup, lembur).

### Request Parameters

| Parameter | Type | Required | Default | Deskripsi |
|-----------|------|----------|---------|-----------|
| `karyawan_id` | int | **Ya** | - | ID Karyawan (di URL atau query param) |
| `tanggal` | date | Tidak | Today | Format: YYYY-MM-DD |

### Response Success

```json
{
  "status": "success",
  "data": {
    "tanggal": "2026-02-23",
    "total_records": 2,
    "reguler": {
      "absensi_id": 123,
      "karyawan_id": 10,
      "tanggal": "2026-02-23",
      "kategori_absen": "normal",
      "jam_scan_masuk": "2026-02-23 08:00:45",
      "jam_scan_pulang": "2026-02-23 16:00:30",
      "status_kehadiran": "hadir",
      "durasi_keterlambatan": 0,
      "durasi_kerja": 480,
      "durasi_lembur": 0
    },
    "backup": null,
    "lembur": {
      "absensi_id": 124,
      "karyawan_id": 10,
      "tanggal": "2026-02-23",
      "kategori_absen": "lembur",
      "jam_scan_masuk": "2026-02-23 16:15:00",
      "jam_scan_pulang": "2026-02-23 20:00:00",
      "status_kehadiran": "hadir",
      "durasi_keterlambatan": 0,
      "durasi_kerja": 225,
      "durasi_lembur": 225
    },
    "has_active_shift": false,
    "can_scan_overtime": true
  },
  "message": "Berhasil mengambil ringkasan absensi"
}
```

### Field Explanation

| Field | Deskripsi |
|-------|-----------|
| `reguler` | Data absensi kategori normal/reguler (null jika belum ada) |
| `backup` | Data absensi backup (null jika belum ada) |
| `lembur` | Data absensi lembur (null jika belum ada) |
| `has_active_shift` | `true` jika ada shift yang belum scan pulang |
| `can_scan_overtime` | `true` jika sudah boleh scan lembur (sudah scan pulang reguler) |

### Contoh Request

```bash
curl -X GET http://localhost/payrol_ryanctr/Back_Absen/api_attendance_summary/123
```

```bash
curl -X GET "http://localhost/payrol_ryanctr/Back_Absen/api_attendance_summary?karyawan_id=123&tanggal=2026-02-23"
```

### Use Case
- Menampilkan status absensi di dashboard karyawan
- Validasi sebelum scan (cek sudah scan atau belum)
- Menampilkan button yang tepat (Scan Masuk / Scan Pulang / Scan Lembur)

---

## 3. Deteksi Overtime

**Endpoint:** `/Back_Absen/api_detect_overtime`  
**Method:** `GET`

### Deskripsi
Melakukan **preview detection** untuk mengetahui apakah scan akan dikategorikan sebagai LEMBUR atau REGULER. 

**Gunakan endpoint ini sebelum melakukan scan masuk** untuk memberikan konfirmasi kepada user.

### Request Parameters

| Parameter | Type | Required | Default | Deskripsi |
|-----------|------|----------|---------|-----------|
| `karyawan_id` | int | **Ya** | - | ID Karyawan |
| `tanggal` | date | Tidak | Today | Format: YYYY-MM-DD |
| `waktu_scan` | time | Tidak | Now | Format: HH:MM:SS |

### Response - Terdeteksi Lembur

```json
{
  "status": "success",
  "data": {
    "is_overtime": true,
    "reason": "Scan dilakukan 35 menit setelah jam pulang normal (16:00:00)",
    "regular_shift": {
      "absensi_id": 123,
      "jam_scan_masuk": "2026-02-23 08:00:00",
      "jam_scan_pulang": "2026-02-23 16:00:00"
    },
    "gap_minutes": 35,
    "jam_pulang_seharusnya": "16:00:00"
  },
  "suggested_kategori": "lembur",
  "message": "Scan ini akan dikategorikan sebagai LEMBUR"
}
```

### Response - Terdeteksi Reguler

```json
{
  "status": "success",
  "data": {
    "is_overtime": false,
    "reason": "Belum ada absensi reguler hari ini",
    "regular_shift": null
  },
  "suggested_kategori": "normal",
  "message": "Scan ini akan dikategorikan sebagai REGULER"
}
```

### Response - Scan Ganda (Warning)

```json
{
  "status": "success",
  "data": {
    "is_overtime": false,
    "reason": "Jeda waktu terlalu singkat (5 menit), kemungkinan scan ganda",
    "regular_shift": {
      "absensi_id": 123,
      "jam_scan_masuk": "2026-02-23 08:00:00",
      "jam_scan_pulang": "2026-02-23 16:00:00"
    },
    "gap_minutes": 5
  },
  "suggested_kategori": "normal",
  "message": "Scan ini akan dikategorikan sebagai REGULER"
}
```

### Contoh Request

```bash
curl -X GET "http://localhost/payrol_ryanctr/Back_Absen/api_detect_overtime?karyawan_id=123&waktu_scan=16:35:00"
```

### Use Case - Flow UI

```javascript
// 1. User klik tombol "Scan Masuk"
// 2. Sebelum scan, cek dulu apakah ini overtime

fetch(`/Back_Absen/api_detect_overtime?karyawan_id=${karyawanId}`)
  .then(res => res.json())
  .then(result => {
    if (result.data.is_overtime) {
      // Tampilkan konfirmasi
      Swal.fire({
        title: 'Deteksi Lembur',
        text: result.data.reason,
        icon: 'info',
        showCancelButton: true,
        confirmButtonText: 'Ya, Scan Lembur',
        cancelButtonText: 'Batal'
      }).then((confirmed) => {
        if (confirmed.isConfirmed) {
          // Lanjut scan dengan kategori lembur
          scanMasuk('lembur');
        }
      });
    } else {
      // Langsung scan reguler
      scanMasuk('normal');
    }
  });
```

---

## 4. Check Duplicate Scan

**Endpoint:** `/Back_Absen/api_check_duplicate`  
**Method:** `GET`

### Deskripsi
Validasi apakah scan adalah duplikat (double tap) berdasarkan jeda waktu minimum.

### Request Parameters

| Parameter | Type | Required | Default | Deskripsi |
|-----------|------|----------|---------|-----------|
| `karyawan_id` | int | **Ya** | - | ID Karyawan |
| `tanggal` | date | Tidak | Today | Format: YYYY-MM-DD |
| `kategori_absen` | string | Tidak | `normal` | `normal`, `backup`, `lembur` |

### Response - Ada Duplikasi

```json
{
  "status": "warning",
  "is_duplicate": true,
  "data": {
    "is_duplicate": true,
    "last_scan": {
      "absensi_id": 123,
      "jam_scan_masuk": "2026-02-23 08:00:00"
    },
    "gap_seconds": 45,
    "message": "Scan ganda terdeteksi. Jeda hanya 45 detik (minimum: 60 detik)"
  },
  "message": "Scan ganda terdeteksi. Jeda hanya 45 detik (minimum: 60 detik)"
}
```

### Response - Tidak Ada Duplikasi

```json
{
  "status": "success",
  "is_duplicate": false,
  "message": "Tidak ada duplikasi, aman untuk scan"
}
```

### Contoh Request

```bash
curl -X GET "http://localhost/payrol_ryanctr/Back_Absen/api_check_duplicate?karyawan_id=123&kategori_absen=normal"
```

### Use Case

```javascript
// Validasi sebelum scan masuk
async function beforeScan() {
  const check = await fetch(`/Back_Absen/api_check_duplicate?karyawan_id=${karyawanId}`);
  const result = await check.json();
  
  if (result.is_duplicate) {
    Swal.fire('Peringatan', result.message, 'warning');
    return false; // Cancel scan
  }
  
  return true; // OK to scan
}
```

---

## 💡 Best Practices

### 1. Flow Scan Masuk (Recommended)

```javascript
async function handleScanMasuk(karyawanId) {
  try {
    // Step 1: Check duplicate
    const dupCheck = await checkDuplicate(karyawanId);
    if (dupCheck.is_duplicate) {
      showWarning('Scan terlalu cepat! Tunggu beberapa detik.');
      return;
    }

    // Step 2: Detect overtime (optional, for confirmation)
    const detection = await detectOvertime(karyawanId);
    
    if (detection.data.is_overtime) {
      const confirmed = await showConfirmation(
        'Deteksi Lembur',
        `${detection.data.reason}. Lanjutkan scan lembur?`
      );
      
      if (!confirmed) return;
    }

    // Step 3: Actual scan (with auto-detection)
    const scanResult = await scanMasuk({
      karyawan_id: karyawanId,
      kategori_absen: 'auto', // Let system decide
      foto_masuk_base64: photoBase64,
      gps: gpsCoordinates
    });

    if (scanResult.status === 'success') {
      showSuccess(`Scan berhasil! Kategori: ${scanResult.detected_kategori}`);
    }
    
  } catch (error) {
    showError('Terjadi kesalahan: ' + error.message);
  }
}
```

### 2. Display Status Badge

```javascript
async function displayStatus(karyawanId) {
  const summary = await getAttendanceSummary(karyawanId);
  const data = summary.data;

  let statusHTML = '';
  
  if (data.reguler) {
    const regulerStatus = data.reguler.jam_scan_pulang ? 'Selesai' : 'Aktif';
    statusHTML += `<span class="badge bg-primary">Reguler: ${regulerStatus}</span>`;
  }
  
  if (data.lembur) {
    const lemburStatus = data.lembur.jam_scan_pulang ? 'Selesai' : 'Aktif';
    statusHTML += `<span class="badge bg-warning">Lembur: ${lemburStatus}</span>`;
  }
  
  if (data.can_scan_overtime) {
    statusHTML += `<span class="badge bg-success">Bisa Scan Lembur</span>`;
  }
  
  document.getElementById('status-container').innerHTML = statusHTML;
}
```

### 3. Smart Button Display

```javascript
function updateButtons(summary) {
  const btnScanMasuk = document.getElementById('btnScanMasuk');
  const btnScanPulang = document.getElementById('btnScanPulang');
  const btnScanLembur = document.getElementById('btnScanLembur');

  if (!summary.reguler) {
    // Belum scan masuk reguler
    btnScanMasuk.style.display = 'block';
    btnScanPulang.style.display = 'none';
    btnScanLembur.style.display = 'none';
  } else if (summary.reguler && !summary.reguler.jam_scan_pulang) {
    // Sudah scan masuk, belum pulang
    btnScanMasuk.style.display = 'none';
    btnScanPulang.style.display = 'block';
    btnScanLembur.style.display = 'none';
  } else if (summary.can_scan_overtime && !summary.lembur) {
    // Sudah pulang reguler, belum scan lembur
    btnScanMasuk.style.display = 'none';
    btnScanPulang.style.display = 'none';
    btnScanLembur.style.display = 'block';
  } else if (summary.lembur && !summary.lembur.jam_scan_pulang) {
    // Lembur aktif
    btnScanMasuk.style.display = 'none';
    btnScanPulang.style.display = 'block'; // Pulang lembur
    btnScanLembur.style.display = 'none';
  }
}
```

---

## 🔐 Security Notes

1. **Authentication**: Semua endpoint harus memerlukan authentication
2. **Rate Limiting**: Batasi request per menit untuk prevent abuse
3. **GPS Validation**: Validasi koordinat GPS berada dalam radius kantor
4. **Foto Upload**: Validasi ukuran dan format file
5. **SQL Injection**: Semua query sudah menggunakan prepared statements

---

## 📊 Monitoring

### Log Format

```
[2026-02-23 16:15:32] INFO: Auto-detect kategori untuk karyawan 123: lembur
[2026-02-23 16:15:32] INFO: Jeda 15 menit dari scan pulang reguler
[2026-02-23 16:15:33] INFO: Scan masuk berhasil - ID: 124, Kategori: lembur
```

### Metrics to Monitor

- Total scans per day
- Auto-detection accuracy
- Duplicate scan rate
- Average gap time between shifts
- Overtime percentage

---

## 🆘 Troubleshooting

### Issue: Auto-detection selalu return 'normal'

**Solusi:**
1. Pastikan parameter `kategori_absen=auto` atau kosong
2. Pastikan parameter `auto_detect` tidak di-set ke `false`
3. Cek log untuk melihat alasan detection

### Issue: Duplicate scan warning terus muncul

**Solusi:**
1. Cek sistem waktu server sudah benar
2. Clear cache browser/app
3. Pastikan tidak ada auto-refresh yang terlalu cepat

### Issue: Jam pulang seharusnya tidak ditemukan

**Solusi:**
1. Setup jadwal jam kerja di `tb_jadwal_karyawan`
2. Setup jam kerja berdasarkan jabatan di `tb_jabatan_jam_kerja`
3. Setup template jam kerja individual

---

**Last Updated:** Februari 2026  
**API Version:** 2.0  
**Contact:** System Administrator
