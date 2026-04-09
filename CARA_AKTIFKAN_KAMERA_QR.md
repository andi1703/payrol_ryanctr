# 📷 Cara Mengaktifkan Kamera QR Scanner di Localhost

## Masalah
Browser Chrome memerlukan **HTTPS** (koneksi aman) untuk akses kamera, TAPI ada **pengecualian untuk localhost**.

---

## ✅ Solusi Tercepat (5 Detik)

### Akses Via LOCALHOST, Bukan IP Address!

**✅ GUNAKAN INI:**
```
http://localhost/payrol_ryanctr/
http://127.0.0.1/payrol_ryanctr/
```

**❌ JANGAN GUNAKAN:**
```
http://192.168.1.100/payrol_ryanctr/  ← Tidak akan berfungsi!
http://10.0.0.5/payrol_ryanctr/       ← Tidak akan berfungsi!
```

### Kenapa?
- `localhost` dan `127.0.0.1` dianggap "secure context" oleh browser
- IP address lokal (192.168.x.x) dianggap tidak aman dan butuh HTTPS

---

## 🔧 Solusi Lengkap

### 1️⃣ Izinkan Akses Kamera di Chrome

1. Klik **ikon gembok/kamera** di address bar
2. Klik **"Site Settings"**
3. Cari **"Camera"** → ubah ke **"Allow"**
4. **Refresh halaman** (F5)

![Chrome Camera Permission](https://i.imgur.com/camera-permission-example.png)

---

### 2️⃣ Reset Chrome Camera Permissions (Jika Masih Gagal)

1. Buka: `chrome://settings/content/camera`
2. Pastikan **"Sites can ask to use your camera"** ON
3. Hapus situs dari **Blocked** list jika ada
4. Restart Chrome dan coba lagi

---

### 3️⃣ Aktifkan SSL/HTTPS di Laragon (Untuk Development)

Jika ingin menggunakan HTTPS di Laragon:

#### Langkah 1: Enable SSL di Laragon
1. Buka **Laragon**
2. Klik **Menu** → **Apache** → **SSL** → **Enabled**
3. Restart Laragon

#### Langkah 2: Generate SSL Certificate
1. Klik kanan **Laragon** di system tray
2. Pilih **Menu** → **Tools** → **Quick add** → **Add virtual host**
3. Nama: `payrol.test` (atau sesuai keinginan)
4. Pilih folder: `C:\laragon\www\payrol_ryanctr`

#### Langkah 3: Setup Auto HTTPS
```bash
# Di terminal Laragon
cd C:\laragon\bin\laragon\tls
laragon.exe ssl payrol.test
```

#### Langkah 4: Akses lewat HTTPS
```
https://payrol.test
```

**Trust Certificate:**
1. Buka Chrome → `chrome://settings/security`
2. **Manage certificates** → **Trusted Root Certification Authorities**
3. Import: `C:\laragon\bin\laragon\tls\ca.crt`

---

### 4️⃣ Allow Insecure Origin (Untuk IP Address - Development Only)

Jika HARUS menggunakan IP (192.168.x.x):

#### Via Chrome Command Line:
```powershell
# Tutup semua Chrome terlebih dahulu!
# Buka Command Prompt atau PowerShell
cd "C:\Program Files\Google\Chrome\Application"

chrome.exe --unsafely-treat-insecure-origin-as-secure="http://192.168.1.100" --user-data-dir="C:\temp\chrome-dev"
```
*(Ganti `192.168.1.100` dengan IP Anda)*

#### Via Chrome Flags:
1. Buka: `chrome://flags/#unsafely-treat-insecure-origin-as-secure`
2. **Enable** flag tersebut
3. Masukkan: `http://192.168.1.100` (ganti dengan IP Anda)
4. Klik **Relaunch**

---

### 5️⃣ Gunakan Input Manual (Fallback)

Aplikasi sudah dilengkapi fitur **Input QR Code Manual**:

1. Klik tombol **"Atau Input QR Code Manual"**
2. Ketik kode QR (contoh: `QR-2695` atau `2695`)
3. Klik **"Proses QR Code"**

✅ Cara ini **tidak butuh kamera** dan tetap berfungsi!

---

## 🧪 Cara Tes Kamera

### Test 1: Cek Permission
1. Buka DevTools (F12)
2. Console tab
3. Ketik:
   ```javascript
   navigator.mediaDevices.getUserMedia({ video: true })
     .then(() => console.log('✅ Kamera OK'))
     .catch(err => console.error('❌ Error:', err));
   ```

### Test 2: Cek Protocol
```javascript
console.log('Protocol:', window.location.protocol);
console.log('Hostname:', window.location.hostname);
```

**Harus:**
- Protocol: `http:` DENGAN hostname: `localhost` atau `127.0.0.1`
- ATAU Protocol: `https:` dengan hostname apapun

---

## 📱 Untuk Mobile/Tablet

### Android Chrome:
1. Buka Chrome di Android
2. Akses: `http://[IP-LAPTOP]:80/payrol_ryanctr/`
3. Chrome akan minta izin kamera → **Allow**

**Tips:** Gunakan IP laptop yang sama network dengan HP

### iOS Safari:
Safari **HARUS menggunakan HTTPS**. Gunakan solusi 3 (SSL di Laragon).

---

## 🐛 Troubleshooting

### Error: "NotAllowedError"
- ✅ Izin kamera ditolak
- **Solusi:** Klik ikon kamera di address bar → Allow

### Error: "NotFoundError"
- ❌ Tidak ada kamera ditemukan
- **Solusi:** Cek apakah laptop/device punya kamera

### Error: "NotReadableError"
- ⚠️ Kamera sedang digunakan aplikasi lain
- **Solusi:** Tutup aplikasi lain (Zoom, Teams, dll)

### Error: "NotSupportedError" / "TypeError"
- 🔒 Koneksi tidak aman
- **Solusi:** Gunakan `localhost` bukan IP address!

### Kamera Hitam/Tidak Muncul
1. Refresh halaman (Ctrl+Shift+R)
2. Clear cache Chrome
3. Restart Chrome
4. Coba gunakan **"Input QR Code Manual"**

---

## 📋 Checklist Cepat

- [ ] Akses via `localhost` atau `127.0.0.1`
- [ ] Bukan via IP (192.168.x.x)
- [ ] Chrome permission = Allow
- [ ] Tidak ada aplikasi lain yang pakai kamera
- [ ] Sudah refresh halaman
- [ ] Coba Input Manual jika kamera tetap gagal

---

## 📞 Support

Jika masih bermasalah:
1. Screenshot error message
2. Cek Console (F12) untuk error
3. Pastikan menggunakan Chrome versi terbaru
4. Gunakan **Input Manual** sebagai alternatif

---

**Update:** 2026-02-19  
**Tested on:** Chrome 120+, Firefox 120+, Edge 120+
