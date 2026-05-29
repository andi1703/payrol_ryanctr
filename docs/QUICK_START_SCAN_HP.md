# 🚀 QUICK START - Scan QR dari HP

## 📱 3 Langkah Mudah

### 1️⃣ Cek IP Laptop
Di laptop, jalankan script:
```powershell
.\setup_kamera_hp.ps1
```
Script akan tampilkan IP address laptop (contoh: `192.168.1.100`)

---

### 2️⃣ Setup Chrome di HP

**Buka Chrome di HP**, ketik di address bar:
```
chrome://flags/#unsafely-treat-insecure-origin-as-secure
```

**Enable** flag tersebut, lalu masukkan:
```
http://192.168.1.100
```
*(Ganti dengan IP laptop Anda)*

Klik **"Relaunch"**

---

### 3️⃣ Akses Aplikasi

Buka aplikasi di HP:
```
http://192.168.1.100/payrol_ryanctr/
```

✅ **Kamera akan langsung berfungsi!**

---

## 🎯 Alternatif: Input Manual

Jika kamera tetap tidak berfungsi:
1. Klik tombol **"Input QR Code Manual"**
2. Ketik kode QR (contoh: `2695`)
3. Klik **"Proses QR Code"**

---

## 📚 Dokumentasi Lengkap

Lihat file:
- [CARA_SCAN_QR_DARI_HP.md](CARA_SCAN_QR_DARI_HP.md) - Panduan lengkap untuk mobile
- [CARA_AKTIFKAN_KAMERA_QR.md](CARA_AKTIFKAN_KAMERA_QR.md) - Panduan untuk laptop

---

## ⚠️ Troubleshooting Cepat

**Kamera tidak muncul?**
- Pastikan HP & Laptop **1 WiFi**
- Sudah setup Chrome Flags?
- Coba refresh halaman

**Aplikasi tidak terbuka?**
- Cek firewall Windows
- Ping IP laptop dari HP
- Pastikan Laragon running

**iOS (iPhone/iPad)?**
- Safari butuh HTTPS (lebih ribet)
- Pakai **Input Manual** lebih mudah

---

## 🎬 Video Tutorial

*(Opsional: tambahkan link video jika ada)*

---

**Support:** Baca dokumentasi lengkap atau hubungi admin IT
