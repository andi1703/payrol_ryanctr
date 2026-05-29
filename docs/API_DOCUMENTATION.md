# API DOCUMENTATION - APLIKASI SCAN ABSENSI HP ADMIN

## Base URL
```
http://your-domain.com/Back_Absen/
```

---

## 🔐 AUTHENTICATION

**Note**: Semua endpoint ini diasumsikan sudah authenticated. Tambahkan session/token validation sesuai kebutuhan.

---

## 📱 ENDPOINTS

### 1. **SCAN MASUK**

Endpoint untuk mencatat karyawan masuk kerja.

**URL**: `/Back_Absen/api_scan_masuk`  
**Method**: `POST`  
**Content-Type**: `application/x-www-form-urlencoded` atau `application/json`

#### Request Body:

```json
{
  "karyawan_id": 101,
  "kategori_absen": "normal",
  "foto_masuk": "data:image/jpeg;base64,/9j/4AAQSkZJRg...",
  "gps": "-6.1753924,106.8271528",
  "device_info": "Samsung Galaxy A52"
}
```

#### Parameter Details:

| Parameter | Type | Required | Nilai | Keterangan |
|-----------|------|----------|-------|------------|
| `karyawan_id` | integer | **Ya** | - | ID karyawan yang scan |
| `kategori_absen` | string | Tidak | `normal`, `backup`, `lembur` | Default: `normal` |
| `foto_masuk` | string | Tidak | base64 image atau file upload | Foto saat scan masuk |
| `gps` | string | Tidak | `lat,long` | Koordinat GPS lokasi scan |
| `device_info` | string | Tidak | - | Info device HP yang scan |

#### Khusus untuk `kategori_absen = backup`:

```json
{
  "karyawan_id": 102,
  "kategori_absen": "backup",
  "backup_untuk_karyawan_id": 101,
  "alasan_backup": "Karyawan A sakit",
  "foto_masuk": "...",
  "gps": "..."
}
```

| Parameter | Type | Required | Keterangan |
|-----------|------|----------|------------|
| `backup_untuk_karyawan_id` | integer | **Ya** | ID karyawan yang digantikan |
| `alasan_backup` | string | **Ya** | Alasan backup shift |

#### Khusus untuk `kategori_absen = lembur`:

```json
{
  "karyawan_id": 103,
  "kategori_absen": "lembur",
  "keterangan": "Lembur project deadline",
  "foto_masuk": "...",
  "gps": "..."
}
```

| Parameter | Type | Required | Keterangan |
|-----------|------|----------|------------|
| `keterangan` | string | Tidak | Alasan lembur |

#### Response Success (200):

```json
{
  "status": "success",
  "message": "Scan masuk berhasil",
  "absensi_id": 123,
  "status_kehadiran": "hadir",
  "jam_scan": "08:05:00",
  "karyawan": {
    "nama": "Budi Santoso",
    "nik": "2024001"
  }
}
```

Atau jika **telat**:

```json
{
  "status": "success",
  "message": "Scan masuk berhasil",
  "absensi_id": 124,
  "status_kehadiran": "telat",
  "jam_scan": "08:20:00",
  "karyawan": {
    "nama": "Siti Aminah",
    "nik": "2024002"
  }
}
```

#### Response Error (400/404):

```json
{
  "status": "error",
  "message": "Karyawan sudah scan masuk hari ini"
}
```

```json
{
  "status": "error",
  "message": "Karyawan tidak ditemukan"
}
```

---

### 2. **SCAN PULANG**

Endpoint untuk mencatat karyawan pulang kerja.

**URL**: `/Back_Absen/api_scan_pulang`  
**Method**: `POST`

#### Request Body:

```json
{
  "karyawan_id": 101,
  "foto_pulang": "data:image/jpeg;base64,/9j/4AAQSkZJRg...",
  "gps": "-6.1753924,106.8271528",
  "device_info": "Samsung Galaxy A52"
}
```

#### Parameter Details:

| Parameter | Type | Required | Keterangan |
|-----------|------|----------|------------|
| `karyawan_id` | integer | **Ya** | ID karyawan yang scan |
| `foto_pulang` | string | Tidak | Foto saat scan pulang (base64 atau file) |
| `gps` | string | Tidak | Koordinat GPS lokasi scan |
| `device_info` | string | Tidak | Info device HP yang scan |

#### Response Success (200):

```json
{
  "status": "success",
  "message": "Scan pulang berhasil",
  "absensi_id": 123,
  "jam_scan": "17:05:00",
  "durasi_kerja": 540,
  "durasi_lembur": 0,
  "durasi_kerja_formatted": "9 jam 0 menit",
  "karyawan": {
    "nama": "Budi Santoso",
    "nik": "2024001"
  }
}
```

Dengan **lembur**:

```json
{
  "status": "success",
  "message": "Scan pulang berhasil",
  "absensi_id": 124,
  "jam_scan": "19:30:00",
  "durasi_kerja": 690,
  "durasi_lembur": 150,
  "durasi_kerja_formatted": "11 jam 30 menit",
  "durasi_lembur_formatted": "2 jam 30 menit",
  "karyawan": {
    "nama": "Siti Aminah",
    "nik": "2024002"
  }
}
```

#### Response Error:

```json
{
  "status": "error",
  "message": "Belum scan masuk atau sudah scan pulang hari ini"
}
```

---

### 3. **CEK JADWAL HARI INI**

Endpoint untuk cek jadwal karyawan hari ini sebelum scan.

**URL**: `/Back_Absen/api_jadwal_hari_ini/{karyawan_id}`  
**Method**: `GET`

#### Example Request:

```
GET /Back_Absen/api_jadwal_hari_ini/101
```

#### Response Success (200):

**Ada jadwal**:

```json
{
  "status": "success",
  "jadwal": [
    {
      "jadwal_id": 456,
      "karyawan_id": 101,
      "jam_kerja_master_id": 1,
      "tanggal": "2026-02-11",
      "shift": "pagi",
      "jam_masuk": "08:00:00",
      "jam_telat": "08:15:00",
      "jam_pulang": "17:00:00",
      "nama_shift": "Office Hour"
    }
  ]
}
```

**Tidak ada jadwal** (kemungkinan lembur atau backup):

```json
{
  "status": "success",
  "message": "Tidak ada jadwal hari ini",
  "jadwal": []
}
```

---

### 4. **LAPORAN ABSENSI HARIAN**

Get data absensi semua karyawan untuk tanggal tertentu.

**URL**: `/Back_Absen/laporan_harian`  
**Method**: `GET`  
**Query Params**: `?tanggal=2026-02-11`

#### Response:

```json
{
  "status": "success",
  "data": [
    {
      "absensi_id": 123,
      "karyawan_id": 101,
      "nama_karyawan": "Budi Santoso",
      "nik": "2024001",
      "nama_jabatan": "Staff IT",
      "tanggal": "2026-02-11",
      "kategori_absen": "normal",
      "shift": "pagi",
      "jam_masuk": "08:00:00",
      "jam_pulang": "17:00:00",
      "jam_scan_masuk": "2026-02-11 08:05:00",
      "jam_scan_pulang": "2026-02-11 17:10:00",
      "status_kehadiran": "hadir",
      "durasi_kerja": 545,
      "durasi_lembur": 10
    },
    {
      "absensi_id": 124,
      "karyawan_id": 102,
      "nama_karyawan": "Siti Aminah",
      "nik": "2024002",
      "kategori_absen": "backup",
      "jam_scan_masuk": "2026-02-11 08:00:00",
      "status_kehadiran": "hadir",
      "keterangan_lengkap": "Backup untuk Budi Santoso"
    }
  ]
}
```

---

### 5. **LAPORAN KETERLAMBATAN**

Get laporan karyawan yang telat dalam bulan tertentu.

**URL**: `/Back_Absen/laporan_keterlambatan`  
**Method**: `GET`  
**Query Params**: `?bulan=02&tahun=2026`

#### Response:

```json
{
  "status": "success",
  "data": [
    {
      "karyawan_id": 101,
      "nama_karyawan": "Budi Santoso",
      "nik": "2024001",
      "nama_jabatan": "Staff IT",
      "total_telat": 5,
      "total_menit_telat": 75
    }
  ]
}
```

---

### 6. **LAPORAN LEMBUR**

Get laporan total lembur karyawan per bulan.

**URL**: `/Back_Absen/laporan_lembur`  
**Method**: `GET`  
**Query Params**: `?bulan=02&tahun=2026`

#### Response:

```json
{
  "status": "success",
  "data": [
    {
      "karyawan_id": 103,
      "nama_karyawan": "Ahmad Wijaya",
      "nik": "2024003",
      "nama_jabatan": "Programmer",
      "total_menit_lembur": 600,
      "total_jam_lembur": 10.00,
      "jumlah_hari_lembur": 4,
      "jumlah_lembur_khusus": 2
    }
  ]
}
```

---

### 7. **RINGKASAN KEHADIRAN KARYAWAN**

Get ringkasan kehadiran seorang karyawan per bulan.

**URL**: `/Back_Absen/ringkasan_kehadiran/{karyawan_id}`  
**Method**: `GET`  
**Query Params**: `?bulan=02&tahun=2026`

#### Example:

```
GET /Back_Absen/ringkasan_kehadiran/101?bulan=02&tahun=2026
```

#### Response:

```json
{
  "status": "success",
  "data": {
    "total_hari": 20,
    "total_hadir": 18,
    "total_telat": 2,
    "total_izin": 0,
    "total_sakit": 0,
    "total_alpha": 0,
    "total_backup": 1,
    "total_lembur": 3,
    "total_menit_kerja": 9600,
    "total_menit_lembur": 300
  }
}
```

---

### 8. **APPROVE ABSENSI**

Approve absensi (untuk lembur/backup yang butuh approval).

**URL**: `/Back_Absen/approve`  
**Method**: `POST`

#### Request Body:

```json
{
  "absensi_id": 123
}
```

#### Response:

```json
{
  "status": "success",
  "message": "Absensi berhasil di-approve"
}
```

---

### 9. **UPDATE STATUS KEHADIRAN**

Koreksi manual status kehadiran karyawan.

**URL**: `/Back_Absen/update_status`  
**Method**: `POST`

#### Request Body:

```json
{
  "absensi_id": 123,
  "status": "izin",
  "keterangan": "Izin ke dokter"
}
```

#### Parameter:

| Parameter | Type | Required | Nilai | Keterangan |
|-----------|------|----------|-------|------------|
| `absensi_id` | integer | **Ya** | - | ID absensi yang diupdate |
| `status` | string | **Ya** | `hadir`, `telat`, `izin`, `sakit`, `alpha` | Status kehadiran baru |
| `keterangan` | string | Tidak | - | Keterangan koreksi |

#### Response:

```json
{
  "status": "success",
  "message": "Status berhasil diupdate"
}
```

---

## 📸 UPLOAD FOTO

### Format Base64:

```
data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEASABIAAD...
```

### Format Multipart Form-Data:

```
Content-Type: multipart/form-data

foto_masuk: [binary file]
karyawan_id: 101
kategori_absen: normal
...
```

**File Specification**:
- Allowed types: `jpg`, `jpeg`, `png`
- Max size: **2MB**
- Saved to: `file/absensi/`

---

## 📍 GPS FORMAT

Format GPS string: `latitude,longitude`

**Example**:
```
"-6.1753924,106.8271528"
```

---

## ⚠️ ERROR CODES

| HTTP Code | Status | Message |
|-----------|--------|---------|
| 200 | success | OK |
| 400 | error | Bad Request (validation failed) |
| 404 | error | Not Found (karyawan tidak ditemukan) |
| 500 | error | Internal Server Error |

---

## 🔄 FLOW USAGE (HP Admin App)

### Scenario 1: Scan Masuk Normal

```
1. Scan QR Code karyawan
2. GET /api_jadwal_hari_ini/{karyawan_id}
   → Show jadwal shift hari ini
3. Ambil foto karyawan (optional)
4. Capture GPS location
5. POST /api_scan_masuk
   {
     "karyawan_id": 101,
     "kategori_absen": "normal",
     "foto_masuk": "base64...",
     "gps": "lat,long"
   }
6. Show result: "Scan masuk berhasil - Hadir"
```

### Scenario 2: Scan Masuk Backup

```
1. Scan QR Code karyawan backup
2. GET /api_jadwal_hari_ini/{karyawan_id}
   → No schedule found
3. Admin pilih: "Backup Shift"
4. Admin pilih karyawan yang digantikan
5. Admin input alasan
6. POST /api_scan_masuk
   {
     "karyawan_id": 102,
     "kategori_absen": "backup",
     "backup_untuk_karyawan_id": 101,
     "alasan_backup": "Karyawan A sakit"
   }
7. Show result: "Scan masuk berhasil - Backup"
```

### Scenario 3: Scan Pulang

```
1. Scan QR Code karyawan
2. Ambil foto (optional)
3. POST /api_scan_pulang
   {
     "karyawan_id": 101,
     "foto_pulang": "base64..."
   }
4. Show result:
   "Scan pulang berhasil"
   "Durasi kerja: 9 jam 0 menit"
   "Lembur: 0 menit"
```

---

## 🛠️ DEVELOPMENT NOTES

### Testing dengan Postman:

1. **Scan Masuk**:
   ```
   POST http://localhost/payrol_ryanctr/Back_Absen/api_scan_masuk
   Body (form-data):
     karyawan_id: 1
     kategori_absen: normal
   ```

2. **Scan Pulang**:
   ```
   POST http://localhost/payrol_ryanctr/Back_Absen/api_scan_pulang
   Body:
     karyawan_id: 1
   ```

3. **Cek Jadwal**:
   ```
   GET http://localhost/payrol_ryanctr/Back_Absen/api_jadwal_hari_ini/1
   ```

### Database Required:

Pastikan sudah menjalankan SQL schema:
- `tb_absensi`
- `tb_jadwal_karyawan`
- `tb_jam_kerja_master`
- `tb_jam_kerja`
- `tb_karyawan`

---

## 📞 SUPPORT

Untuk pertanyaan atau issue, hubungi tim development.
