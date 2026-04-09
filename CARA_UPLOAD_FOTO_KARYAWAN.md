# CARA MENGAKTIFKAN FITUR UPLOAD FOTO KARYAWAN

## Langkah 1: Jalankan Query SQL

Buka **HeidiSQL** dan jalankan query ini:

```sql
USE payrol_ryancatering;

ALTER TABLE tb_karyawan 
ADD COLUMN avatar VARCHAR(255) DEFAULT NULL 
COMMENT 'Nama file foto/avatar karyawan';
```

Atau load file: `database_add_avatar_field.sql`

## Langkah 2: Refresh Halaman

1. Tutup tab browser payrol_ryanctr
2. Buka lagi
3. Masuk ke menu Karyawan

## Langkah 3: Test Upload Foto

1. Klik tombol **Tambah Karyawan** atau **Edit** karyawan existing
2. Scroll ke bawah, cari field **Foto Profil**
3. Klik **Choose File** dan pilih foto (JPG/PNG/GIF, max 2MB)
4. Preview foto akan muncul otomatis
5. Isi data lain, klik **Simpan**
6. Foto akan tersimpan dan tampil di tabel

## Troubleshooting

### Jika foto tidak tampil setelah disimpan:
- Cek kolom avatar sudah ada di database: `DESCRIBE tb_karyawan;`
- Cek folder uploads/avatar/ exists dan writable
- Cek console browser (F12) untuk error JavaScript
- Cek log CodeIgniter: `application/logs/log-2026-02-23.php`

### Jika upload gagal:
- Pastikan ukuran file < 2MB
- Pastikan format JPG, PNG, atau GIF
- Cek permission folder uploads/avatar/ (harus writable)

### Verifikasi database:
```sql
-- Cek struktur
DESCRIBE tb_karyawan;

-- Cek data avatar
SELECT id, nama, avatar FROM tb_karyawan WHERE avatar IS NOT NULL;
```

## File yang Sudah Dimodifikasi

1. ✅ `application/controllers/Back_Karyawan.php` - Handle upload
2. ✅ `application/views/back/karyawan/V_Karyawan_js.php` - FormData support
3. ✅ `application/views/back/karyawan/V_Karyawan_form.php` - Input file (sudah ada)
4. ✅ `uploads/avatar/` - Folder created
5. ⏳ `database_add_avatar_field.sql` - PERLU DIJALANKAN!

