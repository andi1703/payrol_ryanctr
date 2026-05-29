# Dokumentasi Master Data Cuti dan Libur

## Overview
Sistem ini mengelola 3 master data yang berkaitan dengan cuti dan hari libur:
1. **Hari Libur Nasional** - Mengelola hari libur nasional Indonesia
2. **Cuti Bersama** - Mengelola cuti bersama yang ditetapkan pemerintah
3. **Hak Cuti Jabatan** - Mengelola hak cuti karyawan berdasarkan jabatan

## Struktur File

### 1. Hari Libur Nasional
**Folder:** `application/views/back/hari_libur/`

**Files:**
- `V_HariLibur.php` - Main view untuk daftar hari libur
- `V_HariLibur_form.php` - Form modal untuk tambah/edit
- `V_HariLibur_js.php` - JavaScript untuk AJAX operations

**Controller:** `application/controllers/Back_HariLibur.php`
**Model:** `application/models/M_HariLibur.php`
**Table:** `tb_hari_libur`

**Fields:**
- `id` - Primary key
- `tanggal_libur` - Tanggal hari libur (DATE, UNIQUE)
- `nama_libur` - Nama hari libur (VARCHAR 255)
- `keterangan` - Keterangan tambahan (TEXT, optional)
- `created_at` - Timestamp dibuat
- `updated_at` - Timestamp diupdate

**Menu URL:** `/Back_HariLibur`

---

### 2. Cuti Bersama
**Folder:** `application/views/back/cuti_bersama/`

**Files:**
- `V_CutiBersama.php` - Main view untuk daftar cuti bersama
- `V_CutiBersama_form.php` - Form modal untuk tambah/edit
- `V_CutiBersama_js.php` - JavaScript untuk AJAX operations

**Controller:** `application/controllers/Back_CutiBersama.php`
**Model:** `application/models/M_CutiBersama.php`
**Table:** `tb_cuti_bersama`

**Fields:**
- `id` - Primary key
- `tanggal_mulai` - Tanggal mulai cuti bersama (DATE)
- `tanggal_selesai` - Tanggal selesai cuti bersama (DATE)
- `nama_cuti` - Nama cuti bersama (VARCHAR 255)
- `keterangan` - Keterangan tambahan (TEXT, optional)
- `created_at` - Timestamp dibuat
- `updated_at` - Timestamp diupdate

**Menu URL:** `/Back_CutiBersama`

---

### 3. Hak Cuti Jabatan
**Folder:** `application/views/back/hak_cuti_jabatan/`

**Files:**
- `V_HakCutiJabatan.php` - Main view untuk daftar hak cuti
- `V_HakCutiJabatan_form.php` - Form modal untuk tambah/edit
- `V_HakCutiJabatan_js.php` - JavaScript untuk AJAX operations

**Controller:** `application/controllers/Back_HakCutiJabatan.php`
**Model:** `application/models/M_HakCutiJabatan.php`
**Table:** `tb_hak_cuti_jabatan`

**Fields:**
- `id` - Primary key
- `jabatan_id` - Foreign key ke tb_jabatan (INT, UNIQUE)
- `jumlah_cuti_tahunan` - Jumlah hari cuti per tahun (INT)
- `keterangan` - Keterangan tambahan (TEXT, optional)
- `created_at` - Timestamp dibuat
- `updated_at` - Timestamp diupdate

**Relasi:**
- ONE-TO-ONE dengan `tb_jabatan` (setiap jabatan hanya punya 1 setting hak cuti)

**Menu URL:** `/Back_HakCutiJabatan`

---

## Menu Sidebar

Menu telah ditambahkan di sidebar setelah menu "Jam Kerja" dengan struktur:

```
MASTER DATA
├── Karyawan
├── Jabatan
├── Jam Kerja
│   ├── Template Jam Kerja
│   └── Setting Jam Kerja
├── Hari Libur Nasional  (NEW)
├── Cuti Bersama         (NEW)
└── Hak Cuti Jabatan     (NEW)
```

**Icons:**
- Hari Libur Nasional: `bx bx-calendar-event`
- Cuti Bersama: `bx bx-calendar-minus`
- Hak Cuti Jabatan: `bx bx-id-card`

---

## Database Setup

### Langkah Instalasi:

1. **Import Database Schema:**
   ```bash
   mysql -u root -p nama_database < database_schema_master_cuti.sql
   ```
   
   Atau jalankan file SQL di phpMyAdmin/Adminer.

2. **Struktur Tabel:**
   - Table `tb_hari_libur` untuk hari libur nasional
   - Table `tb_cuti_bersama` untuk cuti bersama
   - Table `tb_hak_cuti_jabatan` untuk hak cuti per jabatan

3. **Data Sample:**
   File SQL sudah include data sample hari libur nasional 2026 dan cuti bersama 2026.
   Untuk data hak cuti jabatan, uncomment bagian INSERT setelah data jabatan ter-setup.

---

## Fitur-Fitur

### Hari Libur Nasional
✅ CRUD (Create, Read, Update, Delete)
✅ Validasi tanggal unique (tidak boleh duplikat)
✅ Format tanggal Indonesia
✅ DataTables dengan sorting dan search
✅ SweetAlert2 untuk konfirmasi delete
✅ Modal Bootstrap untuk form

### Cuti Bersama
✅ CRUD (Create, Read, Update, Delete)
✅ Range tanggal (tanggal mulai - selesai)
✅ Validasi overlap tanggal (optional di model)
✅ Format tanggal Indonesia
✅ DataTables dengan sorting dan search
✅ SweetAlert2 untuk konfirmasi delete
✅ Modal Bootstrap untuk form

### Hak Cuti Jabatan
✅ CRUD (Create, Read, Update, Delete)
✅ Dropdown jabatan (dinamis dari tb_jabatan)
✅ Validasi jabatan unique (1 jabatan = 1 setting)
✅ Display nama jabatan di list
✅ Badge untuk jumlah hari cuti
✅ DataTables dengan sorting dan search
✅ SweetAlert2 untuk konfirmasi delete
✅ Modal Bootstrap untuk form

---

## API Endpoints

### Hari Libur Nasional
- `GET/POST /Back_HariLibur` - Show list page
- `POST /Back_HariLibur/get_data_hari_libur` - Get all data (AJAX)
- `POST /Back_HariLibur/get_hari_libur_by_id` - Get data by ID
- `POST /Back_HariLibur/save_data` - Insert/Update data
- `POST /Back_HariLibur/delete_data` - Delete data
- `GET /Back_HariLibur/get_all` - Get all (untuk dropdown)

### Cuti Bersama
- `GET/POST /Back_CutiBersama` - Show list page
- `POST /Back_CutiBersama/get_data_cuti_bersama` - Get all data (AJAX)
- `POST /Back_CutiBersama/get_cuti_bersama_by_id` - Get data by ID
- `POST /Back_CutiBersama/save_data` - Insert/Update data
- `POST /Back_CutiBersama/delete_data` - Delete data
- `GET /Back_CutiBersama/get_all` - Get all (untuk dropdown)

### Hak Cuti Jabatan
- `GET/POST /Back_HakCutiJabatan` - Show list page
- `POST /Back_HakCutiJabatan/get_data_hak_cuti` - Get all data with jabatan (AJAX)
- `POST /Back_HakCutiJabatan/get_hak_cuti_by_id` - Get data by ID
- `POST /Back_HakCutiJabatan/save_data` - Insert/Update data
- `POST /Back_HakCutiJabatan/delete_data` - Delete data
- `GET /Back_HakCutiJabatan/get_by_jabatan/{id}` - Get by jabatan ID

---

## Testing

### Test Hari Libur Nasional:
1. Akses: `http://localhost/payrol_ryanctr/Back_HariLibur`
2. Klik "Tambah Hari Libur"
3. Isi form: Tanggal, Nama Libur, Keterangan
4. Submit form
5. Test edit dan delete

### Test Cuti Bersama:
1. Akses: `http://localhost/payrol_ryanctr/Back_CutiBersama`
2. Klik "Tambah Cuti Bersama"
3. Isi form: Tanggal Mulai, Tanggal Selesai, Nama Cuti, Keterangan
4. Submit form
5. Test edit dan delete

### Test Hak Cuti Jabatan:
1. Pastikan ada data di `tb_jabatan`
2. Akses: `http://localhost/payrol_ryanctr/Back_HakCutiJabatan`
3. Klik "Tambah Hak Cuti"
4. Pilih jabatan dari dropdown
5. Isi jumlah cuti tahunan dan keterangan
6. Submit form
7. Test edit dan delete

---

## Kustomisasi

### Mengubah Jumlah Default Cuti:
Edit di `database_schema_master_cuti.sql`:
```sql
`jumlah_cuti_tahunan` int(11) NOT NULL DEFAULT 12
```

### Menambah Validasi:
Edit di controller `save_data()` method:
```php
$this->form_validation->set_rules('field_name', 'Label', 'required|rules');
```

### Mengubah Tampilan:
- View files: `V_*.php` untuk struktur HTML
- Form files: `V_*_form.php` untuk form modal
- JS files: `V_*_js.php` untuk AJAX dan interactions

---

## Dependencies

### Backend:
- CodeIgniter 3.x
- PHP 7.4+
- MySQL 5.7+

### Frontend:
- jQuery
- Bootstrap 4/5
- DataTables
- SweetAlert2
- BoxIcons

---

## Notes

1. **Foreign Key Constraint:** Table `tb_hak_cuti_jabatan` menggunakan foreign key ke `tb_jabatan`. Pastikan data jabatan sudah ada sebelum menambah hak cuti.

2. **Unique Constraints:**
   - `tb_hari_libur.tanggal_libur` - Tidak boleh ada 2 hari libur di tanggal yang sama
   - `tb_hak_cuti_jabatan.jabatan_id` - Setiap jabatan hanya bisa punya 1 setting hak cuti

3. **Timezone:** Timestamps menggunakan server timezone. Sesuaikan di `php.ini` jika diperlukan.

4. **Security:** Semua form sudah menggunakan CodeIgniter form validation dan CSRF protection.

---

## Troubleshooting

### Error 404 Not Found:
- Cek file controller sudah ada di `application/controllers/`
- Cek nama class sesuai dengan nama file
- Clear cache CodeIgniter

### Data tidak muncul:
- Cek database connection di `application/config/database.php`
- Cek table sudah dibuat dengan menjalankan SQL schema
- Check browser console untuk error AJAX

### Foreign Key Error di Hak Cuti:
- Pastikan data jabatan sudah ada di `tb_jabatan`
- Pilih jabatan yang valid dari dropdown

---

## Author
Created: 2026-02-24
Version: 1.0.0

## Changelog
- v1.0.0 (2026-02-24): Initial release dengan 3 master data
  - Hari Libur Nasional
  - Cuti Bersama
  - Hak Cuti Jabatan
