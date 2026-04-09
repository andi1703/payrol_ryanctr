# FLOW SISTEM JAM KERJA & ABSENSI KARYAWAN

## 📋 OVERVIEW SISTEM

Sistem ini mengelola jam kerja karyawan dengan fitur:
- **Scan QR/Barcode** menggunakan HP Admin untuk absen masuk & pulang
- **3 Kategori Absen**: Normal, Backup (ganti shift), Lembur
- **Flexible Shift**: 1 shift tetap, rolling shift, atau multiple shift per hari
- **Auto Calculate**: Durasi kerja, keterlambatan, dan lembur otomatis

---

## 🗂️ STRUKTUR DATABASE

### 1. **tb_jam_kerja_master**
Template jam kerja yang bisa digunakan berulang (contoh: Office Hour, Shift Pagi, dll)

### 2. **tb_jam_kerja**
Detail jam kerja per hari dalam seminggu untuk setiap master template

### 3. **tb_jadwal_karyawan**
Assignment jadwal ke karyawan spesifik untuk tanggal tertentu
- Bisa multiple shift dalam 1 hari (pagi & malam)
- Support rolling shift (hari ini pagi, besok siang)

### 4. **tb_absensi** (TABEL UTAMA)
Rekaman scan masuk/pulang karyawan dengan 3 kategori:
- **Normal**: Absen sesuai jadwal
- **Backup**: Ganti karyawan lain yang tidak masuk
- **Lembur**: Kerja di luar jam normal

### 5. **tb_scan_log** (Opsional)
Audit trail untuk semua aktivitas scan (termasuk yang gagal)

---

## 🔄 FLOW SISTEM

### A. SETUP JAM KERJA (Admin)

1. **Buat Master Jam Kerja** (`tb_jam_kerja_master`)
   ```
   Contoh:
   - Office Hour
   - Shift Pagi (06:00 - 14:00)
   - Shift Siang (14:00 - 22:00)
   - Shift Malam (22:00 - 06:00)
   ```

2. **Atur Detail per Hari** (`tb_jam_kerja`)
   ```
   Untuk setiap master, set jam masuk/telat/pulang per hari
   Senin: 08:00 - 17:00 (telat max 08:15)
   Selasa: 08:00 - 17:00
   dst...
   ```

### B. ASSIGN JADWAL KE KARYAWAN

3. **Generate Jadwal Bulanan** (`tb_jadwal_karyawan`)
   
   **Skenario 1: Karyawan dengan 1 Shift Tetap**
   ```php
   INSERT INTO tb_jadwal_karyawan 
   (karyawan_id, jam_kerja_master_id, tanggal, shift, jam_masuk, jam_telat, jam_pulang)
   VALUES
   (101, 1, '2026-02-11', 'pagi', '08:00:00', '08:15:00', '17:00:00'),
   (101, 1, '2026-02-12', 'pagi', '08:00:00', '08:15:00', '17:00:00'),
   ...
   ```

   **Skenario 2: Karyawan dengan Rolling Shift**
   ```php
   // Senin: Shift Pagi
   (102, 2, '2026-02-10', 'pagi', '06:00:00', '06:15:00', '14:00:00'),
   
   // Selasa: Shift Siang
   (102, 3, '2026-02-11', 'siang', '14:00:00', '14:15:00', '22:00:00'),
   
   // Rabu: Shift Malam
   (102, 4, '2026-02-12', 'malam', '22:00:00', '22:15:00', '06:00:00'),
   ```

   **Skenario 3: Multiple Shift Satu Hari (Jarang)**
   ```php
   // Karyawan bisa kerja 2 shift dalam 1 hari
   (103, 2, '2026-02-11', 'pagi', '06:00:00', '06:15:00', '14:00:00'),
   (103, 3, '2026-02-11', 'siang', '14:00:00', '14:15:00', '22:00:00'),
   ```

### C. PROSES ABSENSI (HP Admin)

#### **SCAN MASUK**

4. **Karyawan Datang → Admin Scan QR/Barcode**
   
   ```
   📱 HP Admin membuka aplikasi scan
   📷 Scan QR Code karyawan
   📸 Ambil foto karyawan (optional)
   📍 Capture GPS location
   💾 Simpan ke database
   ```

5. **Sistem Proses Scan Masuk**
   ```php
   // Pseudo Code
   function proses_scan_masuk($karyawan_id, $foto, $gps) {
       $tanggal = date('Y-m-d');
       
       // Cek jadwal hari ini
       $jadwal = get_jadwal($karyawan_id, $tanggal);
       
       if (!$jadwal) {
           // Tidak ada jadwal, mungkin lembur?
           return prompt_kategori_absen(); // lembur atau backup
       }
       
       // Cek apakah sudah scan masuk hari ini
       if (sudah_scan_masuk($karyawan_id, $tanggal)) {
           return error("Sudah absen masuk hari ini");
       }
       
       // Tentukan status kehadiran
       $jam_scan = date('H:i:s');
       $status = ($jam_scan <= $jadwal['jam_telat']) ? 'hadir' : 'telat';
       
       // Simpan absensi
       INSERT INTO tb_absensi SET
           karyawan_id = $karyawan_id,
           jadwal_id = $jadwal['jadwal_id'],
           tanggal = $tanggal,
           kategori_absen = 'normal',
           jam_scan_masuk = NOW(),
           foto_masuk = $foto,
           lokasi_masuk = $gps,
           status_kehadiran = $status;
   }
   ```

#### **SCAN PULANG**

6. **Karyawan Pulang → Admin Scan QR/Barcode**
   
   ```
   📱 HP Admin scan lagi
   📷 Scan QR Code karyawan
   📸 Ambil foto karyawan (optional)
   📍 Capture GPS location
   ⏱️ Auto calculate durasi kerja
   💾 Update database
   ```

7. **Sistem Proses Scan Pulang**
   ```php
   function proses_scan_pulang($karyawan_id, $foto, $gps) {
       $tanggal = date('Y-m-d');
       
       // Cari data absensi yang belum scan pulang
       $absensi = get_absensi_aktif($karyawan_id, $tanggal);
       
       if (!$absensi) {
           return error("Belum scan masuk atau sudah scan pulang");
       }
       
       $jam_scan_pulang = new DateTime();
       $jam_scan_masuk = new DateTime($absensi['jam_scan_masuk']);
       
       // Hitung durasi kerja (dalam menit)
       $durasi_kerja = ($jam_scan_pulang->getTimestamp() - $jam_scan_masuk->getTimestamp()) / 60;
       
       // Hitung lembur jika ada
       $jam_pulang_normal = new DateTime($absensi['tanggal'] . ' ' . $jadwal['jam_pulang']);
       $durasi_lembur = 0;
       
       if ($jam_scan_pulang > $jam_pulang_normal) {
           $durasi_lembur = ($jam_scan_pulang->getTimestamp() - $jam_pulang_normal->getTimestamp()) / 60;
       }
       
       // Update absensi
       UPDATE tb_absensi SET
           jam_scan_pulang = NOW(),
           foto_pulang = $foto,
           lokasi_pulang = $gps,
           durasi_kerja = $durasi_kerja,
           durasi_lembur = $durasi_lembur
       WHERE absensi_id = $absensi['absensi_id'];
   }
   ```

### D. KATEGORI ABSEN KHUSUS

#### **ABSEN BACKUP (Ganti Shift Orang Lain)**

8. **Skenario**: Karyawan A tidak masuk, Karyawan B menggantikan
   
   ```php
   // Admin pilih kategori "backup" saat scan masuk Karyawan B
   INSERT INTO tb_absensi SET
       karyawan_id = 102, // Karyawan B
       jadwal_id = NULL, // Tidak ada jadwal normal
       tanggal = '2026-02-11',
       kategori_absen = 'backup',
       jam_scan_masuk = NOW(),
       karyawan_backup_untuk = 101, // Karyawan A yang digantikan
       alasan_backup = 'Karyawan A sakit',
       status_kehadiran = 'hadir';
   ```

   **Flow di HP Admin:**
   ```
   1. Scan QR Karyawan B
   2. Sistem deteksi tidak ada jadwal hari ini
   3. Admin pilih: [Normal] [Backup] [Lembur]
   4. Admin pilih "Backup"
   5. Admin pilih karyawan mana yang digantikan
   6. Admin input alasan
   7. Simpan absensi
   ```

#### **ABSEN LEMBUR**

9. **Skenario**: Karyawan kerja di luar jam normal (weekend/malam)
   
   ```php
   INSERT INTO tb_absensi SET
       karyawan_id = 103,
       jadwal_id = NULL, // Tidak ada jadwal
       tanggal = '2026-02-11',
       kategori_absen = 'lembur',
       jam_scan_masuk = NOW(),
       keterangan = 'Lembur projek deadline',
       status_kehadiran = 'hadir';
   ```

   **Flow di HP Admin:**
   ```
   1. Scan QR Karyawan
   2. Sistem deteksi tidak ada jadwal hari ini
   3. Admin pilih "Lembur"
   4. Admin input keterangan/alasan lembur
   5. Simpan absensi
   6. (Opsional) Butuh approval atasan
   ```

### E. APPROVAL LEMBUR/BACKUP

10. **Approval oleh Manager/Supervisor**
    
    ```php
    UPDATE tb_absensi SET
        approved_by = 5, // User ID manager
        approved_at = NOW()
    WHERE absensi_id = 123
        AND kategori_absen IN ('backup', 'lembur');
    ```

---

## 📊 QUERY PENTING

### Laporan Absensi Harian
```sql
SELECT 
    k.nama_karyawan,
    a.tanggal,
    a.kategori_absen,
    a.jam_scan_masuk,
    a.jam_scan_pulang,
    a.status_kehadiran,
    a.durasi_kerja,
    a.durasi_lembur,
    CASE 
        WHEN a.kategori_absen = 'backup' THEN CONCAT('Backup untuk ', k2.nama_karyawan)
        ELSE a.keterangan
    END as keterangan
FROM tb_absensi a
JOIN tb_karyawan k ON a.karyawan_id = k.karyawan_id
LEFT JOIN tb_karyawan k2 ON a.karyawan_backup_untuk = k2.karyawan_id
WHERE a.tanggal = '2026-02-11'
ORDER BY a.jam_scan_masuk;
```

### Cek Jadwal Karyawan Hari Ini
```sql
SELECT 
    jk.jadwal_id,
    jk.shift,
    jk.jam_masuk,
    jk.jam_telat,
    jk.jam_pulang,
    jkm.nama as nama_shift
FROM tb_jadwal_karyawan jk
JOIN tb_jam_kerja_master jkm ON jk.jam_kerja_master_id = jkm.jam_kerja_master_id
WHERE jk.karyawan_id = 101
    AND jk.tanggal = CURDATE()
    AND jk.status = 'aktif';
```

### Laporan Keterlambatan Bulanan
```sql
SELECT 
    k.nama_karyawan,
    COUNT(*) as total_telat,
    SUM(TIMESTAMPDIFF(MINUTE, 
        CONCAT(a.tanggal, ' ', jk.jam_telat), 
        a.jam_scan_masuk
    )) as total_menit_telat
FROM tb_absensi a
JOIN tb_karyawan k ON a.karyawan_id = k.karyawan_id
JOIN tb_jadwal_karyawan jk ON a.jadwal_id = jk.jadwal_id
WHERE a.status_kehadiran = 'telat'
    AND MONTH(a.tanggal) = 2
    AND YEAR(a.tanggal) = 2026
GROUP BY a.karyawan_id
ORDER BY total_telat DESC;
```

### Total Lembur per Karyawan
```sql
SELECT 
    k.nama_karyawan,
    SUM(a.durasi_lembur) as total_menit_lembur,
    ROUND(SUM(a.durasi_lembur) / 60, 2) as total_jam_lembur,
    COUNT(*) as jumlah_hari_lembur
FROM tb_absensi a
JOIN tb_karyawan k ON a.karyawan_id = k.karyawan_id
WHERE a.durasi_lembur > 0
    AND MONTH(a.tanggal) = 2
    AND YEAR(a.tanggal) = 2026
GROUP BY a.karyawan_id;
```

---

## 🔧 IMPLEMENTASI DI HP ADMIN

### API Endpoints yang Diperlukan

1. **POST /api/scan/masuk**
   ```json
   {
       "karyawan_id": 101,
       "foto": "base64_image_string",
       "gps": "lat,long",
       "device_info": "Samsung A52"
   }
   ```

2. **POST /api/scan/pulang**
   ```json
   {
       "karyawan_id": 101,
       "foto": "base64_image_string",
       "gps": "lat,long"
   }
   ```

3. **POST /api/scan/backup**
   ```json
   {
       "karyawan_id": 102,
       "backup_untuk_karyawan_id": 101,
       "alasan": "Karyawan A sakit",
       "foto": "base64_image_string"
   }
   ```

4. **POST /api/scan/lembur**
   ```json
   {
       "karyawan_id": 103,
       "keterangan": "Project deadline",
       "foto": "base64_image_string"
   }
   ```

5. **GET /api/jadwal/karyawan/{id}/hari-ini**
   ```json
   {
       "status": "success",
       "jadwal": [
           {
               "shift": "pagi",
               "jam_masuk": "08:00:00",
               "jam_pulang": "17:00:00"
           }
       ]
   }
   ```

---

## 📱 UI/UX HP ADMIN

### Screen: Scan Absensi

```
┌─────────────────────────┐
│   SCAN ABSENSI          │
├─────────────────────────┤
│                         │
│   [📷 Camera Preview]    │
│                         │
│   Arahkan kamera ke     │
│   QR Code karyawan      │
│                         │
├─────────────────────────┤
│ Hasil Scan:             │
│ ✓ Budi Santoso          │
│ ✓ NIK: 2024001          │
│                         │
│ Jadwal Hari Ini:        │
│ 🕐 08:00 - 17:00        │
│                         │
│ ┌─────────────────────┐ │
│ │ ⏰ SCAN MASUK       │ │
│ └─────────────────────┘ │
│                         │
│ ┌─────────────────────┐ │
│ │ 🏠 SCAN PULANG      │ │
│ └─────────────────────┘ │
│                         │
│ Kategori Khusus:        │
│ [ ] Backup Shift        │
│ [ ] Lembur              │
└─────────────────────────┘
```

---

## 🎯 BEST PRACTICES

1. **Generate Jadwal Minimal 1 Bulan Ahead**
   - Gunakan cron job untuk auto-generate jadwal
   - Berdasarkan pola shift yang sudah ditentukan

2. **Validasi Ganda Lokasi**
   - Cek GPS radius dari kantor
   - Alert jika scan dari lokasi mencurigakan

3. **Foto Wajib untuk Scan**
   - Mencegah fake scan
   - Bisa ditambah face recognition di masa depan

4. **Approval Workflow**
   - Backup shift butuh approval supervisor
   - Lembur > 2 jam butuh approval manager

5. **Notification**
   - Push notification ke karyawan saat berhasil scan
   - Daily reminder untuk yang belum scan pulang

6. **Backup Data**
   - Foto dan log scan disimpan terpisah
   - Retention policy 1 tahun

---

## 🚀 NEXT FEATURES

- [ ] Face Recognition saat scan
- [ ] Geofencing otomatis
- [ ] Mobile app untuk karyawan (self check-in)
- [ ] Integration dengan payroll
- [ ] Dashboard real-time kehadiran
- [ ] Export laporan ke Excel/PDF
- [ ] WhatsApp notification integration
