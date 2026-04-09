# Folder Laporan Absen

Folder ini berisi file-file untuk halaman **Laporan Absensi**.

## Lokasi

```
application/views/back/laporan_absen/
```

## Struktur File

### 1. `V_Laporan_Absen.php`
File view utama yang berisi:
- HTML markup
- Form filter (Harian, Periode, Bulanan)
- Summary cards (Hadir, Telat, Izin, Alpha)
- Tabel data absensi
- Link ke vendor scripts dan JavaScript

### 2. `V_Laporan_Absen_js.php`
File JavaScript terpisah yang berisi:
- Inisialisasi DataTable
- Event handlers untuk filter
- Fungsi load data via AJAX
- Fungsi export Excel
- Helper functions (formatTime, updateStatistics, updateTable)

## Controller

Halaman ini dipanggil dari controller **`Back_Laporan_Absen::index()`**

Lokasi: `application/controllers/Back_Laporan_Absen.php`

```php
public function index()
{
  $data = [
    'title' => 'Laporan Absensi'
  ];
  $this->load->view('back/laporan_absen/V_Laporan_Absen', $data);
}
```

## Endpoint API

Controller: **Back_Laporan_Absen**

- **GET** `Back_Laporan_Absen/index` - Halaman utama laporan
- **GET** `Back_Laporan_Absen/get_laporan_absensi` - Mengambil data laporan (AJAX)
- **GET** `Back_Laporan_Absen/export_laporan` - Export ke Excel
- **GET** `Back_Laporan_Absen/laporan_harian` - Laporan harian (untuk dashboard)
- **GET** `Back_Laporan_Absen/laporan_keterlambatan` - Laporan keterlambatan
- **GET** `Back_Laporan_Absen/laporan_lembur` - Laporan lembur

## Routing

Akses halaman melalui:
```
http://localhost/payrol_ryanctr/Back_Laporan_Absen
```

Atau melalui menu sidebar: **Laporan Absensi**

## Fitur

✅ Filter 3 tipe: Harian, Periode, Bulanan  
✅ Summary statistik kehadiran  
✅ Tabel dengan DataTable (sorting, search, pagination)  
✅ Export ke Excel dengan format yang rapi  
✅ Responsive design  
✅ Update real-time via AJAX  

## Dependencies

- jQuery
- DataTables
- SweetAlert2
- Bootstrap 5
- BoxIcons

## Update Log

- **16 Feb 2026**: Pemisahan controller khusus untuk laporan (`Back_Laporan_Absen.php`)
- **16 Feb 2026**: Pemindahan folder dari `views/back/absen/laporan_absen` ke `views/back/laporan_absen`
- **16 Feb 2026**: Pembuatan folder dan pemisahan file HTML & JavaScript
