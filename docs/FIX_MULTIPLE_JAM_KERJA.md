# FIX: Multiple Jam Kerja untuk 1 Karyawan

## 🐛 MASALAH SEBELUMNYA

Saat user:
1. Edit jadwal Aura
2. Pilih **2 jam kerja**: "member service" + "Security baru"  
3. Klik Simpan

**Yang terjadi:**
- ❌ Hanya tersimpan **1 jadwal** saja
- ❌ Field `jam_masuk`, `jam_telat`, `jam_pulang` = **00:00:00** (corrupt)
- ❌ Duplicate check terlalu strict → skip jadwal kedua

---

## ✅ SUDAH DIPERBAIKI

### **File yang Diupdate:**

1. **[Back_Jadwal.php](c:/laragon/www/payrol_ryanctr/application/controllers/Back_Jadwal.php)** - Method `save_multiple()`
   - ✅ **Ambil jam kerja dari template** berdasarkan hari
   - ✅ **Loop semua jam_kerja_ids[]** yang dipilih
   - ✅ **Insert multiple rows** (1 row per jam kerja)
   - ✅ **Mode Edit**: Hapus jadwal lama dulu, insert semua yang baru
   - ✅ **Duplicate check**: Hanya cek template yang sama, bukan shift yang sama

2. **[V_Jadwal_form.php](c:/laragon/www/payrol_ryanctr/application/views/back/jadwal/V_Jadwal_form.php)**
   - ✅ Tambah **required** di field Tanggal & Shift
   - ✅ Tambah **info hint** bahwa bisa pilih multiple jam kerja

3. **[M_Jadwal.php](c:/laragon/www/payrol_ryanctr/application/models/M_Jadwal.php)**
   - ✅ Method `get_nama_hari()` dibuat **public** (dipanggil dari controller)

---

## 🎯 CARA KERJA SEKARANG

### **Contoh: Aura dengan 2 Jam Kerja**

**User Input:**
- Karyawan: **Aura**
- Tanggal: **2026-02-13** (Kamis)
- Shift: **Siang**
- Jam Kerja: **member service** + **Security baru** (2 pilihan)

**Sistem Process:**

1. **Loop 1: member service (ID=2)**
   - Get hari: `2026-02-13` → **Kamis**
   - Query: `tb_jam_kerja` WHERE `jam_kerja_master_id=2` AND `hari='Kamis'`
   - Dapat: `jam_masuk=07:30:00`, `jam_telat=16:15:00`, `jam_pulang=16:15:00`
   - **INSERT Row 1**:
     ```sql
     INSERT INTO tb_jadwal_karyawan (
       karyawan_id, jam_kerja_master_id, tanggal, shift,
       jam_masuk, jam_telat, jam_pulang, status
     ) VALUES (
       6, 2, '2026-02-13', 'siang',
       '07:30:00', '16:15:00', '16:15:00', 'aktif'
     );
     ```

2. **Loop 2: Security baru (ID=1)**
   - Get hari: `2026-02-13` → **Kamis**
   - Query: `tb_jam_kerja` WHERE `jam_kerja_master_id=1` AND `hari='Kamis'`
   - Dapat: `jam_masuk=12:30:00`, `jam_telat=13:15:00`, `jam_pulang=16:15:00`
   - **INSERT Row 2**:
     ```sql
     INSERT INTO tb_jadwal_karyawan (
       karyawan_id, jam_kerja_master_id, tanggal, shift,
       jam_masuk, jam_telat, jam_pulang, status
     ) VALUES (
       6, 1, '2026-02-13', 'siang',
       '12:30:00', '13:15:00', '16:15:00', 'aktif'
     );
     ```

**Result:**
✅ **2 rows tersimpan** dengan jam kerja yang berbeda!

---

## 🧪 TESTING

### **1. Test Save Multiple Jam Kerja**

1. Buka halaman jadwal: `http://localhost/payrol_ryanctr/Back_Jadwal`
2. Klik tombol **Edit** pada jadwal Aura
3. Pilih **2 jam kerja**: "member service" + "Security baru"
4. Set tanggal: `2026-02-13`
5. Set shift: `Siang`
6. Klik **Simpan**

**Expected Result:**
- ✅ Popup success: "Berhasil update jadwal dengan 2 jam kerja"
- ✅ Table reload → muncul 2 row untuk Aura di tanggal 2026-02-13

### **2. Verifikasi di Database**

Jalankan query:

```sql
SELECT 
    k.nama,
    jk.tanggal,
    jkm.nama as jam_kerja,
    jk.jam_masuk,
    jk.jam_telat,
    jk.jam_pulang
FROM tb_jadwal_karyawan jk
JOIN tb_karyawan k ON k.id = jk.karyawan_id
JOIN tb_jam_kerja_master jkm ON jkm.jam_kerja_master_id = jk.jam_kerja_master_id
WHERE k.nama = 'Aura' AND jk.tanggal = '2026-02-13';
```

**Expected Output:**

| nama | tanggal    | jam_kerja      | jam_masuk | jam_telat | jam_pulang |
|------|------------|----------------|-----------|-----------|------------|
| Aura | 2026-02-13 | member service | 07:30:00  | 16:15:00  | 16:15:00   |
| Aura | 2026-02-13 | Security baru  | 12:30:00  | 13:15:00  | 16:15:00   |

---

## 📋 USE CASE

### **Skenario 1: Karyawan Shift Ganda**

Aura kadang kerja **pagi** (member service 07:30) dan kadang **siang** (Security baru 12:30) di hari yang sama.

**Solusi:** Pilih 2 jam kerja → sistem insert 2 jadwal

### **Skenario 2: Karyawan Backup**

Aura adalah **backup** untuk Security yang libur, jadi dia punya jadwal Security baru + member service.

**Solusi:** Pilih 2 jam kerja → sistem cek absensi ke semua jadwal

### **Skenario 3: Edit Jadwal - Ganti Template**

Aura semula punya "member service", sekarang mau diganti jadi "Security baru + Office Hour".

**Solusi Mode Edit:**
1. Sistem **hapus** semua jadwal Aura di tanggal tersebut
2. **Insert** jadwal baru sesuai pilihan (2 jam kerja)

---

## ⚠️ CATATAN PENTING

### **1. Duplicate Prevention**

Sistem akan **TOLAK** jika:
- Karyawan yang sama
- Tanggal yang sama  
- **Template jam kerja yang sama** (sudah ada)

Tapi **BOLEH** jika template berbeda!

**Contoh:**
- ✅ Aura | 2026-02-13 | member service (Row 1)
- ✅ Aura | 2026-02-13 | Security baru (Row 2) → **OK, template berbeda**
- ❌ Aura | 2026-02-13 | member service (Row 3) → **DITOLAK, duplikat!**

### **2. Template Harus Lengkap**

Jika template tidak punya setting untuk hari tertentu, akan muncul error:

```
Template jam kerja ID 2 tidak memiliki setting untuk hari Kamis
```

**Solusi:** Lengkapi template di master jam kerja untuk semua hari (7 hari).

### **3. Mode Edit vs Add**

**Mode ADD:**
- Cek duplikat template
- Jangan hapus jadwal existing

**Mode EDIT:**
- **Hapus semua jadwal** karyawan di tanggal tersebut
- Insert ulang sesuai pilihan baru
- Tidak cek duplikat (karena sudah dihapus)

---

## 🎉 RESULT

Sekarang user bisa:
- ✅ Setting **1 karyawan dengan multiple jam kerja** di 1 hari
- ✅ **Jam masuk/telat/pulang** otomatis ambil dari template
- ✅ **Edit jadwal**: Ganti template semau user
- ✅ Sistem absensi cek **semua jadwal aktif** di hari tersebut

---

## 📞 TROUBLESHOOTING

### **Error: "Data tidak lengkap"**

**Penyebab:** Field Shift masih kosong

**Solusi:** Pastikan pilih shift (Pagi/Siang/Malam)

### **Hanya 1 row tersimpan padahal pilih 2**

**Penyebab:** Salah satu template tidak punya data untuk hari tersebut

**Solusi:** Cek response error, lengkapi template di `tb_jam_kerja`

### **Jam masuk masih 00:00:00**

**Penyebab:** Template tidak punya data hari, atau bug lama belum di-refresh

**Solusi:** 
1. Refresh browser (Ctrl+F5)
2. Cek template di database
3. Jalankan fix query di [fix_jadwal_karyawan.sql](c:/laragon/www/payrol_ryanctr/fix_jadwal_karyawan.sql)

---

**SELESAI! Multiple jam kerja sudah bisa digunakan! 🎉**
