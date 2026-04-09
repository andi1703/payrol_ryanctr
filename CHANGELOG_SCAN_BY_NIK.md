# Changelog: Update QR Scan - Support NIK & ID

**Tanggal:** <?= date('Y-m-d H:i:s') ?>
**Masalah:** QR code berisi NIK (8371), tapi sistem mencari by ID database

---

## 🐛 Bug yang Diperbaiki

### Error:
```
QR Code: "QR-8371"
→ Parse: karyawan_id = 8371
→ Query: SELECT * FROM tb_karyawan WHERE id = 8371
→ Hasil: "Karyawan tidak ditemukan"
```

**Root Cause:**
- QR Code generator menggunakan **NIK** karyawan (misal: 8371)
- Database ID karyawan pakai **Auto Increment** (1, 2, 3, dst)
- System lama hanya cari by **ID**, bukan NIK

---

## ✅ Solusi Implemented

### 1. Model: `M_Karyawan.php`
Tambah 2 method baru:

```php
/**
 * Get karyawan by NIK
 */
public function get_by_nik($nik)
{
  return $this->db->get_where($this->table, ['nik' => $nik, 'active' => 'Y'])->row_array();
}

/**
 * Get karyawan by NIK or ID (auto detect)
 */
public function get_by_nik_or_id($identifier)
{
  // Coba cari by NIK dulu
  $karyawan = $this->get_by_nik($identifier);
  
  // Jika tidak ketemu, coba by ID
  if (!$karyawan) {
    $karyawan = $this->get_by_id($identifier);
  }
  
  return $karyawan;
}
```

### 2. Controller: `Back_Karyawan.php`
Update API endpoint `get_by_id()`:

```php
// Auto detect: cari by NIK atau ID
$karyawan = $this->M_Karyawan->get_by_nik_or_id($karyawan_id);
```

**Error Message Improved:**
```php
'message' => 'Karyawan dengan NIK/ID ' . $karyawan_id . ' tidak ditemukan'
```

### 3. JavaScript: `V_Scan_js.php`
Update console log untuk clarity:

```javascript
console.log('Karyawan ID/NIK:', karyawanId);
```

---

## 🔄 Flow Setelah Fix

```
1. Scan QR Code: "QR-8371"
   ↓
2. Parse: karyawanId = "8371"
   ↓
3. AJAX GET: Back_Karyawan/get_by_id/8371
   ↓
4. Controller: get_by_nik_or_id(8371)
   ↓
5. Model:
   a. Cari by NIK: SELECT * FROM tb_karyawan WHERE nik = '8371' AND active = 'Y'
   b. Jika tidak ketemu → Cari by ID: SELECT * FROM tb_karyawan WHERE id = 8371
   ↓
6. Return data karyawan (jika ketemu) atau error (jika tidak ada)
```

---

## 📊 Field Priority

**Search Order:**
1. **NIK first** (lebih sering dipakai di QR code)
2. **ID fallback** (untuk backward compatibility)

**Validasi:**
- Hanya karyawan dengan `active = 'Y'` yang bisa scan
- Inactive karyawan otomatis skip

---

## 🧪 Testing

### Test Case 1: QR Code berisi NIK
```
Input:  QR-8371
Query:  nik = '8371'
Result: ✅ Karyawan ditemukan
```

### Test Case 2: QR Code berisi ID database
```
Input:  QR-5
Query:  nik = '5' (not found) → id = 5
Result: ✅ Karyawan ditemukan
```

### Test Case 3: NIK/ID tidak ada
```
Input:  QR-99999
Query:  nik = '99999' (not found) → id = 99999 (not found)
Result: ❌ "Karyawan dengan NIK/ID 99999 tidak ditemukan"
```

### Test Case 4: Karyawan inactive
```
Input:  QR-8371
Query:  nik = '8371' AND active = 'Y'
Result: ❌ Tidak ketemu (karena active = 'N')
```

---

## 🔧 Files Modified

1. `application/models/M_Karyawan.php`
   - Added: `get_by_nik($nik)`
   - Added: `get_by_nik_or_id($identifier)`

2. `application/controllers/Back_Karyawan.php`
   - Modified: `get_by_id()` → uses `get_by_nik_or_id()`
   - Improved: Error message shows NIK/ID value

3. `application/views/back/absen/V_Scan_js.php`
   - Updated: Console log comment to "ID/NIK"

---

## 💡 Rekomendasi

### Database Best Practice:
Pastikan field `nik` di `tb_karyawan`:
- **UNIQUE** (tidak boleh duplikat)
- **NOT NULL** (wajib diisi)
- **VARCHAR(20)** (cukup untuk NIK format apapun)
- **INDEX** (untuk query cepat)

```sql
ALTER TABLE tb_karyawan
  MODIFY COLUMN nik VARCHAR(20) NOT NULL,
  ADD UNIQUE INDEX idx_nik (nik);
```

### QR Code Generator:
Gunakan format konsisten:
```
Format: QR-{NIK}
Contoh: QR-8371, QR-1234567890
```

---

## 🎯 Status

✅ **SELESAI** - Ready for testing
⏳ **NEXT STEP** - Test scan real QR code dengan NIK karyawan

---

**Author:** GitHub Copilot  
**Documentation:** CHANGELOG_SCAN_BY_NIK.md
