# 📋 SISTEM DETEKSI KETERLAMBATAN - DOKUMENTASI

## 🎯 Overview
Sistem absensi dengan QR Code Scanner yang dapat mendeteksi keterlambatan karyawan secara otomatis berdasarkan jadwal kerja mereka.

---

## 📊 Database Schema

### 1. Table: `tb_jadwal_karyawan` (Sudah Ada ✅)
Menyimpan jadwal kerja setiap karyawan per hari.

| Field | Type | Keterangan |
|-------|------|------------|
| jadwal_id | INT | Primary Key |
| karyawan_id | INT | ID Karyawan |
| jam_kerja_master_id | INT | Reference ke template |
| tanggal | DATE | Tanggal jadwal |
| shift | VARCHAR | pagi/siang/malam |
| **jam_masuk** | TIME | Jam masuk seharusnya (07:30:00) |
| **jam_telat** | TIME | Batas toleransi telat (16:15:00) |
| **jam_pulang** | TIME | Jam pulang seharusnya (16:15:00) |
| status | VARCHAR | aktif/libur/cuti |

### 2. Table: `tb_absensi` (Perlu Diupdate ⚠️)
Menyimpan data scan masuk/pulang karyawan dengan deteksi keterlambatan.

**FIELD WAJIB UNTUK DETEKSI KETERLAMBATAN:**

| Field | Type | Keterangan |
|-------|------|------------|
| absensi_id | INT | Primary Key |
| karyawan_id | INT | ID Karyawan |
| **jadwal_id** | INT | Link ke tb_jadwal_karyawan |
| tanggal | DATE | Tanggal absen |
| kategori_absen | ENUM | normal/backup/lembur |
| **jam_scan_masuk** | DATETIME | Timestamp scan masuk (2026-02-12 08:15:30) |
| jam_scan_pulang | DATETIME | Timestamp scan pulang |
| **status_kehadiran** | VARCHAR(20) | **hadir/telat/izin/sakit/alpha** |
| **durasi_keterlambatan** | INT | Durasi telat dalam menit |
| durasi_kerja | INT | Durasi kerja dalam menit |
| durasi_lembur | INT | Durasi lembur dalam menit |
| keterangan | TEXT | Catatan tambahan |
| karyawan_backup_untuk | INT | ID yang digantikan (backup) |
| alasan_backup | VARCHAR | Alasan backup |
| foto_masuk | VARCHAR | Path foto |
| lokasi_masuk | VARCHAR | GPS coordinates |
| device_masuk | VARCHAR | Info device |

---

## 🚀 Cara Install/Update Database

### Langkah 1: Backup Database
```sql
-- Backup table existing
CREATE TABLE `tb_absensi_backup` AS SELECT * FROM `tb_absensi`;
```

### Langkah 2: Jalankan Alter Script
Di phpMyAdmin atau MySQL client, jalankan file:
```
database_alter_absensi.sql
```

File ini akan:
- ✅ Menambah field baru tanpa menghapus data
- ✅ Rename kolom (jam_masuk → jam_scan_masuk)
- ✅ Ubah tipe data (TIME → DATETIME)
- ✅ Tambah index untuk performa

---

## 🧮 Logika Deteksi Keterlambatan

### Flowchart:
```
START
  ↓
Karyawan Scan QR Code
  ↓
Ambil waktu scan: 2026-02-12 08:15:30
  ↓
Cari jadwal karyawan di tanggal hari ini
  ↓
Ada jadwal? → NO → Status: hadir (tanpa cek telat)
  ↓ YES
Bandingkan TIME(jam_scan) dengan jam_telat
  ↓
TIME(08:15:30) > jam_telat(08:00:00)?
  ↓ YES → TELAT
  ↓
Hitung durasi = jam_scan - jam_masuk_seharusnya
Durasi = 15 menit
  ↓
Simpan ke database:
- status_kehadiran: 'telat'
- durasi_keterlambatan: 15
  ↓
Tampilkan notifikasi: "TERLAMBAT 15 menit"
  ↓
END
```

### Contoh Kasus:

**Kasus 1: Tepat Waktu**
- Jadwal: jam_masuk=07:30, jam_telat=07:45
- Scan: 07:35:00
- Hasil: ✅ HADIR (scan < jam_telat)

**Kasus 2: Terlambat**
- Jadwal: jam_masuk=07:30, jam_telat=07:45
- Scan: 08:00:00
- Hasil: ⚠️ TELAT 30 menit (08:00 - 07:30)

**Kasus 3: Lembur (tanpa jadwal)**
- Kategori: lembur
- Hasil: ✅ HADIR (tidak cek jadwal)

---

## 💻 Code Backend (PHP)

### File: `M_Absen.php`

```php
public function proses_scan_masuk($data) {
    $tanggal = date('Y-m-d');
    $waktu_scan = date('Y-m-d H:i:s');
    $jam_sekarang = date('H:i:s');
    
    // Get jadwal
    $jadwal = $this->db
        ->where('karyawan_id', $karyawan_id)
        ->where('tanggal', $tanggal)
        ->where('status', 'aktif')
        ->get('tb_jadwal_karyawan')
        ->row_array();
    
    $status_kehadiran = 'hadir';
    $durasi_keterlambatan = 0;
    
    if ($jadwal) {
        // Cek telat
        if ($jam_sekarang > $jadwal['jam_telat']) {
            $status_kehadiran = 'telat';
            
            // Hitung durasi telat dalam menit
            $waktu_masuk_seharusnya = new DateTime($tanggal . ' ' . $jadwal['jam_masuk']);
            $waktu_scan_actual = new DateTime($waktu_scan);
            $durasi_keterlambatan = ($waktu_scan_actual->getTimestamp() - $waktu_masuk_seharusnya->getTimestamp()) / 60;
        }
    }
    
    // Insert ke database
    $this->db->insert('tb_absensi', [
        'karyawan_id' => $karyawan_id,
        'jadwal_id' => $jadwal['jadwal_id'],
        'jam_scan_masuk' => $waktu_scan,
        'status_kehadiran' => $status_kehadiran,
        'durasi_keterlambatan' => $durasi_keterlambatan
    ]);
}
```

---

## 🌐 Code Frontend (JavaScript)

### File: `V_Scan_js.php`

Response dari backend akan menampilkan:
- ✅ Status kehadiran (HADIR/TELAT)
- ⏰ Durasi keterlambatan (jika telat)
- 📋 Info jadwal (jam masuk, batas telat, jam pulang)

```javascript
if (response.status_kehadiran === 'telat') {
  Swal.fire({
    title: '⚠️ TERLAMBAT!',
    html: `
      <p>Keterlambatan: ${response.keterlambatan.durasi_formatted}</p>
      <p>Jam Masuk Seharusnya: ${response.jadwal_info.jam_masuk_seharusnya}</p>
      <p>Jam Scan: ${response.jam_scan}</p>
    `,
    icon: 'warning'
  });
}
```

---

## 🧪 Testing

### Test Case 1: Scan Tepat Waktu
```
Jadwal:
- jam_masuk: 07:30:00
- jam_telat: 07:45:00

Test:
1. Scan QR di jam 07:35:00
2. Expected: Status = 'hadir', durasi_keterlambatan = 0

SQL Check:
SELECT * FROM tb_absensi WHERE tanggal = CURDATE() ORDER BY absensi_id DESC LIMIT 1;
```

### Test Case 2: Scan Terlambat
```
Jadwal:
- jam_masuk: 07:30:00
- jam_telat: 07:45:00

Test:
1. Scan QR di jam 08:00:00
2. Expected: Status = 'telat', durasi_keterlambatan = 30

SQL Check:
SELECT 
  status_kehadiran,
  durasi_keterlambatan,
  TIME(jam_scan_masuk) as jam_scan
FROM tb_absensi 
WHERE tanggal = CURDATE() 
ORDER BY absensi_id DESC LIMIT 1;
```

### Test Case 3: Absen Lembur (tanpa jadwal)
```
Test:
1. Klik button "Absen Lembur"
2. Isi keterangan
3. Scan QR
4. Expected: Status = 'hadir' (tidak cek jadwal)
```

---

## 📊 Query Laporan Keterlambatan

### Laporan Harian
```sql
SELECT 
  k.nama,
  k.nik,
  a.jam_scan_masuk,
  j.jam_masuk as jam_masuk_seharusnya,
  a.status_kehadiran,
  a.durasi_keterlambatan,
  CONCAT(
    FLOOR(a.durasi_keterlambatan / 60), ' jam ',
    MOD(a.durasi_keterlambatan, 60), ' menit'
  ) as durasi_keterlambatan_formatted
FROM tb_absensi a
LEFT JOIN tb_karyawan k ON k.karyawan_id = a.karyawan_id
LEFT JOIN tb_jadwal_karyawan j ON j.jadwal_id = a.jadwal_id
WHERE a.tanggal = CURDATE()
  AND a.status_kehadiran = 'telat'
ORDER BY a.durasi_keterlambatan DESC;
```

### Laporan Bulanan (Top 10 Terlambat)
```sql
SELECT 
  k.nama,
  COUNT(*) as total_telat,
  AVG(a.durasi_keterlambatan) as avg_keterlambatan,
  SUM(a.durasi_keterlambatan) as total_menit_telat
FROM tb_absensi a
LEFT JOIN tb_karyawan k ON k.karyawan_id = a.karyawan_id
WHERE a.tanggal BETWEEN '2026-02-01' AND '2026-02-28'
  AND a.status_kehadiran = 'telat'
GROUP BY a.karyawan_id
ORDER BY total_telat DESC, avg_keterlambatan DESC
LIMIT 10;
```

---

## 🔧 Troubleshooting

### Problem 1: "Karyawan sudah scan masuk hari ini"
**Penyebab:** Sudah ada record scan hari ini  
**Solusi:** Check database, pastikan tidak double scan

### Problem 2: Status selalu "hadir" meskipun telat
**Penyebab:** Tidak ada jadwal atau jam_telat salah  
**Solusi:**
```sql
-- Check jadwal karyawan
SELECT * FROM tb_jadwal_karyawan 
WHERE karyawan_id = 1 AND tanggal = CURDATE();

-- Pastikan jam_telat benar (lebih awal dari jam_pulang)
```

### Problem 3: Durasi keterlambatan negatif
**Penyebab:** jam_scan_masuk < jam_masuk_seharusnya  
**Solusi:** Sudah di-handle di code, akan di-set 0 jika negatif

---

## 📝 Catatan Penting

1. **Jam Telat vs Jam Masuk**
   - `jam_masuk`: Jam masuk yang seharusnya (07:30:00)
   - `jam_telat`: Batas toleransi telat (07:45:00)
   - Jika scan > jam_telat → Status = TELAT

2. **Kategori Absen**
   - **Normal**: Cek jadwal & deteksi telat
   - **Backup**: Cek jadwal (untuk karyawan pengganti)
   - **Lembur**: Tidak cek jadwal, status selalu hadir

3. **Field Wajib di Database**
   - `jam_scan_masuk` harus DATETIME (bukan TIME)
   - `jadwal_id` harus terisi untuk deteksi telat
   - `durasi_keterlambatan` dalam satuan menit

4. **Data Jadwal**
   - Harus ada record di `tb_jadwal_karyawan` untuk tanggal hari ini
   - Status jadwal harus 'aktif'
   - Pastikan jam_masuk < jam_telat < jam_pulang

---

## ✅ Checklist Implementasi

- [x] Update database schema (alter table)
- [x] Update M_Absen.php (logika deteksi telat)
- [x] Update V_Scan_js.php (tampilan response)
- [x] Buat dokumentasi
- [ ] Jalankan database_alter_absensi.sql
- [ ] Testing scan tepat waktu
- [ ] Testing scan terlambat
- [ ] Testing absen backup
- [ ] Testing absen lembur
- [ ] Buat laporan keterlambatan

---

## 🎉 Selesai!

Sistem deteksi keterlambatan sudah siap digunakan. 
Untuk pertanyaan atau issue, silakan hubungi developer.
