# 🚀 Quick Start: Template Jam Kerja

## Langkah 1: Buat Template ⏰

1. Buka menu: **Master Data > Jam Kerja > Template Jam Kerja**
2. Klik **Tambah**
3. Masukkan nama template (contoh: "Staff Admin")
4. Set jam kerja untuk tiap hari:
   - **Senin-Jumat:** Masuk 07:30, Telat 07:45, Pulang 16:15 ✅ Aktif
   - **Sabtu-Minggu:** ❌ Nonaktif (libur)
5. Klik **Simpan**

---

## Langkah 2: Assign ke Karyawan 👥

### **Cara A: Individual**
1. Buka menu: **Master Data > Jam Kerja > Assign ke Karyawan**
2. Di kolom **Aksi**, pilih template dari dropdown
3. Otomatis tersimpan

### **Cara B: Bulk (Banyak Karyawan)**
1. Buka menu: **Master Data > Jam Kerja > Assign ke Karyawan**
2. Filter departemen (opsional)
3. Pilih **Template Jam Kerja** di atas tabel
4. **Centang** karyawan yang ingin di-assign
5. Klik **Assign ke Karyawan Terpilih**
6. Konfirmasi

---

## Langkah 3: Verifikasi ✅

Jalankan query ini di database:

```sql
-- Lihat karyawan dengan template
SELECT 
    k.nama AS 'Karyawan',
    jkm.nama AS 'Template',
    jk.hari AS 'Hari',
    jk.jam_masuk AS 'Jam Masuk'
FROM tb_karyawan k
INNER JOIN tb_jam_kerja jk ON jk.jam_kerja_master_id = k.jam_kerja_master_id
LEFT JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = k.jam_kerja_master_id
WHERE k.nama LIKE '%Aura%'
  AND jk.hari = 'Senin';
```

**Expected Result:**
```
+----------+-------------+-------+-----------+
| Karyawan | Template    | Hari  | Jam Masuk |
+----------+-------------+-------+-----------+
| Aura     | Staff Admin | Senin | 07:30:00  |
+----------+-------------+-------+-----------+
```

---

## Langkah 4: Test Scan Absensi 📱

1. Scan masuk Senin jam **07:35** → **HADIR** (tepat waktu)
2. Scan masuk Senin jam **08:00** → **TELAT 30 menit**

Sistem otomatis pakai jam kerja dari template!

---

## 💡 Tips

- **1 Template untuk Banyak Karyawan:** Hemat waktu, edit 1 template langsung berlaku untuk semua
- **Prioritas:** Jadwal spesifik tanggal > Template mingguan
- **Hari Libur:** Set `Nonaktif` untuk Sabtu/Minggu
- **Shift Malam:** Sistem otomatis handle jam melewati tengah malam (22:00 - 06:00)

---

**Selesai! 🎉**

Lihat dokumentasi lengkap di: [IMPLEMENTASI_TEMPLATE_JAM_KERJA.md](IMPLEMENTASI_TEMPLATE_JAM_KERJA.md)
