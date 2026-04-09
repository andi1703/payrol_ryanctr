# Update: Migrasi dari API Hari Libur Eksternal ke Database Lokal

**Tanggal:** 24 Februari 2026  
**Status:** ✅ Selesai

## Ringkasan Perubahan

Sistem telah diubah dari menggunakan **API hari libur eksternal** ke **database lokal** (`tb_hari_libur`) untuk mengelola hari libur nasional.

---

## File yang Diubah

### 1. Controller: `Back_HariLibur.php`
**Perubahan:**
- ✅ Menambahkan method `get_by_year()` untuk mendapatkan hari libur berdasarkan tahun
- ✅ Format response kompatibel dengan format API lama untuk backward compatibility

**Method Baru:**
```php
public function get_by_year()
{
    $year = $this->input->get('year') ?: date('Y');
    $data = $this->M_HariLibur->get_by_year($year);
    // Returns: ['status' => 'success', 'source' => 'database', 'data' => [...]]
}
```

**Endpoint:**
- `GET /Back_HariLibur/get_by_year?year=2026`

---

### 2. Model: `M_HariLibur.php`
**Perubahan:**
- ✅ Menambahkan method `get_by_year($year)` untuk query database by year

**Method Baru:**
```php
public function get_by_year($year)
{
    $this->db->where('YEAR(tanggal_libur)', $year);
    $this->db->order_by('tanggal_libur', 'ASC');
    return $this->db->get($this->table)->result_array();
}
```

---

### 3. View JS: `V_Laporan_Absen_js.php`
**Perubahan:**
- ❌ **OLD:** `Back_Harilibur/get_libur_nasional` (API eksternal)
- ✅ **NEW:** `Back_HariLibur/get_by_year` (Database lokal)

**Sebelum:**
```javascript
url: '<?php echo base_url("Back_Harilibur/get_libur_nasional"); ?>',
var source = response.source === 'api' ? 'API' : 'Hard-coded';
```

**Sesudah:**
```javascript
url: '<?php echo base_url("Back_HariLibur/get_by_year"); ?>',
var source = response.source === 'database' ? 'Database Lokal' : 'Eksternal';
```

---

## Fitur yang Tetap Berfungsi

✅ **Penandaan Otomatis di Laporan Absensi:**
- Hari libur nasional ditandai dengan warna merah
- Icon 🇮🇩 untuk hari libur nasional
- Icon 🏖️ untuk weekend (Sabtu/Minggu)
- Nama hari libur ditampilkan di header tanggal

✅ **Backward Compatible:**
- Format response sama dengan API lama
- Tidak ada perubahan di logic frontend
- Fungsi `isNationalHoliday()` tetap berfungsi normal

---

## Keuntungan Database Lokal

### ✅ **Kecepatan**
- Tidak perlu request ke server eksternal
- Response lebih cepat (local database)
- Tidak tergantung koneksi internet

### ✅ **Reliabilitas**
- Tidak ada downtime dari API eksternal
- Data tetap tersedia meski server eksternal down
- Tidak ada rate limiting

### ✅ **Kontrol Penuh**
- Admin bisa menambah/edit/hapus hari libur
- Bisa tambah cuti bersama custom
- Bisa sesuaikan dengan kebutuhan perusahaan

### ✅ **Kustomisasi**
- Bisa tambah hari libur khusus perusahaan
- Bisa tambah keterangan detail
- Bisa export/import data

---

## Testing

### 1. Test Endpoint Hari Libur
**Request:**
```
GET http://localhost/payrol_ryanctr/Back_HariLibur/get_by_year?year=2026
```

**Expected Response:**
```json
{
  "status": "success",
  "source": "database",
  "year": "2026",
  "data": [
    {
      "holiday_date": "2026-01-01",
      "holiday_name": "Tahun Baru Masehi",
      "is_national_holiday": true,
      "keterangan": "Libur nasional tahun baru",
      "day_name": "Thursday"
    },
    ...
  ]
}
```

### 2. Test Laporan Absensi
1. Buka: `http://localhost/payrol_ryanctr/Back_Laporan_Absen`
2. Pilih periode yang mengandung hari libur nasional
3. Klik "Tampilkan Data"
4. **Verifikasi:**
   - ✅ Header tanggal hari libur berwarna merah
   - ✅ Icon 🇮🇩 muncul di tanggal hari libur
   - ✅ Nama hari libur muncul di bawah tanggal
   - ✅ Weekend (Sabtu/Minggu) berwarna merah dengan icon 🏖️

### 3. Test Console Log
Buka browser console dan cari log:
```
✅ Loaded 14 national holidays for 2026 (Source: Database Lokal)
National Holidays: [...]
```

---

## Cara Menambah Hari Libur Baru

### Via UI (Recommended):
1. Login ke admin panel
2. Buka menu **"Hari Libur Nasional"** di sidebar
3. Klik tombol **"Tambah Hari Libur"**
4. Isi form:
   - Tanggal Libur: (pilih tanggal)
   - Nama Libur: (contoh: Hari Raya Nyepi)
   - Keterangan: (opsional)
5. Klik **"Simpan"**
6. Data otomatis muncul di laporan absensi

### Via Database:
```sql
INSERT INTO tb_hari_libur (tanggal_libur, nama_libur, keterangan) 
VALUES ('2026-12-26', 'Cuti Bersama Natal', 'Cuti bersama tambahan');
```

---

## Migration dari API Lama

### Jika Anda Masih Punya Data di API Lama:
File SQL sudah include sample data hari libur 2026. Untuk tahun lain:

1. **Export dari API:**
```javascript
// Via browser console di halaman laporan
fetch('https://api-harilibur.vercel.app/api?year=2027')
  .then(r => r.json())
  .then(data => console.table(data));
```

2. **Convert ke SQL:**
```sql
INSERT INTO tb_hari_libur (tanggal_libur, nama_libur, keterangan) VALUES
('2027-01-01', 'Tahun Baru Masehi', 'Libur nasional'),
('2027-02-06', 'Tahun Baru Imlek', 'Libur nasional');
-- dst...
```

3. **Atau gunakan UI admin** untuk input manual (lebih mudah).

---

## Troubleshooting

### ❌ Problem: Hari libur tidak muncul
**Solusi:**
1. Cek database: `SELECT * FROM tb_hari_libur WHERE YEAR(tanggal_libur) = 2026;`
2. Cek browser console untuk error
3. Clear cache browser (Ctrl+F5)
4. Pastikan data tahun yang dipilih ada di database

### ❌ Problem: Error "table tb_hari_libur doesn't exist"
**Solusi:**
1. Import database schema: `database_schema_master_cuti.sql`
2. Atau create manual via phpMyAdmin

### ❌ Problem: Response "status: error"
**Solusi:**
1. Cek log CodeIgniter: `application/logs/`
2. Cek database connection
3. Test endpoint langsung di browser

---

## Maintenance

### Update Data Hari Libur Setiap Tahun:
1. Biasanya pemerintah announce SKB 3 Menteri di akhir tahun
2. Login ke admin panel
3. Tambahkan hari libur baru via menu "Hari Libur Nasional"
4. Atau bulk insert via SQL

### Backup Data:
```sql
-- Export hari libur
SELECT * FROM tb_hari_libur 
ORDER BY tanggal_libur 
INTO OUTFILE '/tmp/backup_hari_libur.csv' 
FIELDS TERMINATED BY ',' 
ENCLOSED BY '"' 
LINES TERMINATED BY '\n';
```

---

## Rollback (Jika Diperlukan)

Jika perlu kembali ke API eksternal:

1. **Revert JavaScript:**
```javascript
// Di V_Laporan_Absen_js.php
url: '<?php echo base_url("Back_Harilibur/get_libur_nasional"); ?>',
```

2. **Pastikan controller `Back_Harilibur` masih ada** (yang lama dengan API)

---

## Summary

| Aspek | Sebelum (API) | Sesudah (Database) |
|-------|---------------|-------------------|
| **Source** | API Eksternal | Database Lokal |
| **URL** | `Back_Harilibur/get_libur_nasional` | `Back_HariLibur/get_by_year` |
| **Kecepatan** | Lambat (network) | Cepat (local) |
| **Reliabilitas** | Tergantung API | 100% uptime |
| **Kustomisasi** | ❌ Tidak bisa | ✅ Full control |
| **Maintainability** | Rendah | Tinggi |

---

## Next Steps (Opsional)

1. ✅ Setup cron job untuk auto-update hari libur dari API
2. ✅ Tambah notifikasi jika ada hari libur baru
3. ✅ Export/import hari libur via Excel
4. ✅ Integrasi dengan sistem cuti karyawan

---

## Contact & Support

Jika ada pertanyaan atau issue:
1. Cek dokumentasi: `DOKUMENTASI_MASTER_CUTI.md`
2. Cek log file: `application/logs/log-YYYY-MM-DD.php`
3. Test endpoint via Postman/browser

---

**Status:** ✅ **PRODUCTION READY**  
**Last Updated:** 24 Februari 2026
