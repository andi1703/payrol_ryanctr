# IMPLEMENTASI KELOLA CUTI KARYAWAN

## 📋 Ringkasan
Sistem manajemen cuti karyawan dengan fitur approve/reject dan riwayat pengajuan cuti.

---

## ✅ File yang Dibuat

### 1. Controller
**File:** `application/controllers/Back_Cuti.php`
- `index()` - Halaman utama list cuti
- `api_get_all()` - API untuk get data dengan filter
- `api_approve()` - API approve cuti
- `api_reject()` - API reject cuti dengan alasan
- `api_delete()` - API hapus data cuti

### 2. View
**File:** `application/views/back/cuti/V_List.php`
- Filter form (Status, Tahun, Bulan)
- Summary cards (Total, Pending, Approved, Rejected)
- Tabel daftar pengajuan cuti
- Modal detail cuti
- Modal reject dengan input alasan

**File:** `application/views/back/cuti/V_List_js.php`
- JavaScript untuk AJAX operations
- Load data dengan filter
- Approve/Reject dengan SweetAlert confirmation
- Show detail modal
- Update summary cards

### 3. Model (Updated)
**File:** `application/models/M_Cuti.php`
- `approve_cuti()` - Updated untuk return proper response
- `reject_cuti()` - Updated dengan validasi alasan

### 4. Sidebar Menu
**File:** `application/views/back_partial/sidebar.php`
- Tambah menu "MANAJEMEN CUTI"
- Menu "Kelola Cuti Karyawan" dengan icon calendar-check

---

## 🎯 Fitur-Fitur

### 1. Dashboard Summary
- **Total Pengajuan** - Jumlah total semua cuti
- **Pending** - Badge kuning untuk pending
- **Approved** - Badge hijau untuk approved  
- **Rejected** - Badge merah untuk rejected

### 2. Filter Data
- **Status Approval** - Semua/Pending/Approved/Rejected
- **Tahun** - Filter berdasarkan tahun (3 tahun terakhir)
- **Bulan** - Filter berdasarkan bulan (Januari - Desember)

### 3. Tabel Pengajuan Cuti
Kolom:
- No
- Karyawan (dengan jabatan)
- NIP
- Tanggal Mulai
- Tanggal Selesai
- Jumlah Hari
- Jenis Cuti (Tahunan/Sakit/Izin/Lainnya)
- Keterangan
- Status
- Aksi

### 4. Aksi untuk Status Pending
- **✓ Approve** - Button hijau dengan konfirmasi SweetAlert
- **✗ Reject** - Button merah, buka modal input alasan
- **ℹ Detail** - Button biru untuk lihat detail lengkap

### 5. Aksi untuk Status Approved/Rejected
- **ℹ Detail** - Lihat detail termasuk info approval/rejection

### 6. Modal Detail
Menampilkan:
- Nama karyawan, NIP, Jabatan
- Jenis cuti, tanggal mulai/selesai, jumlah hari
- Status approval dengan badge
- Keterangan pengajuan
- **Jika Approved:** Nama approver + tanggal
- **Jika Rejected:** Nama rejector + tanggal + alasan penolakan

### 7. Modal Reject
- Input textarea untuk alasan penolakan (required)
- Validasi: alasan harus diisi
- Button "Tolak Cuti" dengan konfirmasi

---

## 🔗 URL & API Endpoints

### Pages
```
/Back_Cuti              → Halaman kelola cuti
```

### API Endpoints
```
GET  /Back_Cuti/api_get_all?status_approval=pending&tahun=2026&bulan=02
POST /Back_Cuti/api_approve     { cuti_id: 1 }
POST /Back_Cuti/api_reject      { cuti_id: 2, rejection_reason: "..." }
POST /Back_Cuti/api_delete      { cuti_id: 3 }
```

---

## 🎨 UI Components

### Badges
- **Status:**
  - Pending: `bg-warning` (kuning)
  - Approved: `bg-success` (hijau)
  - Rejected: `bg-danger` (merah)

- **Jenis Cuti:**
  - Tahunan: `bg-info` (biru)
  - Sakit: `bg-warning` (kuning)
  - Izin: `bg-secondary` (abu)
  - Lainnya: `bg-dark` (hitam)

### Icons (BoxIcons)
- `bx-calendar-check` - Menu sidebar
- `bx-filter-alt` - Filter
- `bx-check` - Approve
- `bx-x` - Reject
- `bx-info-circle` - Detail
- `bx-calendar` - Summary total
- `bx-time` - Summary pending  
- `bx-check-circle` - Summary approved
- `bx-x-circle` - Summary rejected

---

## 🔄 Flow Approve/Reject

### Approve Flow:
1. User klik button approve (✓)
2. SweetAlert konfirmasi: "Approve Cuti?"
3. Jika Ya → AJAX POST ke `/Back_Cuti/api_approve`
4. Success → SweetAlert success + reload data
5. Tabel update otomatis, summary update

### Reject Flow:
1. User klik button reject (✗)
2. Modal muncul dengan textarea alasan
3. User input alasan → klik "Tolak Cuti"
4. Validasi: alasan harus diisi
5. AJAX POST ke `/Back_Cuti/api_reject`
6. Success → Modal close + SweetAlert success + reload data
7. Tabel update, badge berubah merah

---

## 📊 Database Operations

### Query untuk Get All (dengan filter)
```sql
SELECT 
  ck.*,
  k.nama AS nama_karyawan,
  k.nip,
  k.jabatan,
  j.jabatan AS nama_jabatan,
  u.username AS approved_by_name
FROM tb_cuti_karyawan ck
LEFT JOIN tb_karyawan k ON ck.karyawan_id = k.id
LEFT JOIN tb_jabatan j ON k.jabatan = j.jabatan
LEFT JOIN tb_user u ON ck.approved_by = u.user_id
WHERE status_approval = 'pending'  -- jika filter status
  AND YEAR(tanggal_mulai) = 2026   -- jika filter tahun
  AND MONTH(tanggal_mulai) = 2     -- jika filter bulan
ORDER BY tanggal_mulai DESC
```

### Update Approve
```sql
UPDATE tb_cuti_karyawan 
SET status_approval = 'approved',
    approved_by = 1,
    approved_at = NOW()
WHERE cuti_id = ?
```

### Update Reject
```sql
UPDATE tb_cuti_karyawan 
SET status_approval = 'rejected',
    approved_by = 1,
    approved_at = NOW(),
    rejection_reason = 'Alasan...'
WHERE cuti_id = ?
```

---

## 🧪 Testing

### 1. Buka halaman
```
http://localhost/payrol_ryanctr/Back_Cuti
```

### 2. Test Filter
- Pilih status "Pending" → klik Filter
- Pilih tahun 2026 → klik Filter
- Kombinasi filter status + tahun + bulan

### 3. Test Approve
- Cari data dengan status "Pending"
- Klik button approve (✓)
- Konfirmasi "Ya, Approve"
- Cek status berubah jadi "Approved" (hijau)
- Button approve/reject hilang, hanya ada button Detail

### 4. Test Reject
- Cari data pending lainnya
- Klik button reject (✗)
- Modal muncul
- Kosongkan textarea → klik "Tolak Cuti" → muncul warning
- Isi alasan → klik "Tolak Cuti"
- Modal close, status jadi "Rejected" (merah)

### 5. Test Detail
- Klik button "Detail" (ℹ)
- Modal muncul dengan info lengkap
- Jika approved: tampil info approver
- Jika rejected: tampil info rejector + alasan

### 6. Test Summary Cards
- Pastikan angka di cards sesuai dengan data di tabel
- Filter data → angka di cards ikut update

---

## 🔧 Troubleshooting

### Jika tabel tidak load:
1. Buka browser console (F12)
2. Cek error di tab Console
3. Cek network request ke `/Back_Cuti/api_get_all`
4. Pastikan response JSON valid

### Jika approve/reject gagal:
1. Cek session user_id sudah ada
2. Cek database field `approved_by` nullable
3. Cek response API di Network tab

### Jika filter tidak bekerja:
1. Cek parameter GET di URL
2. Cek query di model `M_Cuti->get_all()`
3. Cek console log saat klik button Filter

---

## 📝 Notes

- Menu sidebar sudah ditambahkan di section "MANAJEMEN CUTI"
- Icon menggunakan BoxIcons yang sudah ada di template
- SweetAlert2 untuk konfirmasi dan notifikasi
- Bootstrap 5 untuk styling modal dan cards
- Responsive design untuk mobile

---

## 🎉 Selesai!

Sistem kelola cuti karyawan sudah siap digunakan dengan fitur:
✅ List pengajuan cuti dengan filter  
✅ Approve cuti dengan konfirmasi  
✅ Reject cuti dengan input alasan  
✅ Detail lengkap pengajuan  
✅ Summary dashboard  
✅ Riwayat approval/rejection
