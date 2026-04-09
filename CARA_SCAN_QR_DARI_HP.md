# 📱 Cara Scan QR Code dari HP/Mobile

## Masalah
Ketika akses dari HP, kamera tidak bisa terbuka karena harus akses via **IP address** (192.168.x.x) yang dianggap tidak aman oleh browser.

---

## ✅ SOLUSI TERCEPAT (2 Menit)

### **Step 1: Cek IP Address Laptop**

Di laptop yang running Laragon, buka **Command Prompt** dan ketik:
```bash
ipconfig
```

Cari **IPv4 Address**, contoh:
```
IPv4 Address: 192.168.1.100
```

### **Step 2: Akses dari HP**

Di HP, buka Chrome dan akses:
```
http://192.168.1.100/payrol_ryanctr/
```
*(Ganti 192.168.1.100 dengan IP laptop Anda)*

**Pastikan HP dan Laptop dalam 1 WiFi yang sama!**

### **Step 3: Allow Kamera di HP**

1. Chrome akan minta izin kamera
2. Klik **"Allow"** atau **"Izinkan"**
3. Kamera akan terbuka otomatis

---

## ⚠️ Jika Kamera Masih Tidak Terbuka

Ada 3 solusi:

### **OPSI 1: Chrome Flags (Android - RECOMMENDED)** ✅

1. Di Chrome HP, buka:
   ```
   chrome://flags/#unsafely-treat-insecure-origin-as-secure
   ```

2. **Enable** flag tersebut

3. Di kotak input, masukkan IP laptop Anda:
   ```
   http://192.168.1.100
   ```
   *(Sesuaikan dengan IP laptop Anda)*

4. Klik **"Relaunch"** di bawah

5. Buka lagi aplikasi, kamera akan berfungsi!

**Screenshot:**
```
┌─────────────────────────────────────────┐
│ Insecure origins treated as secure     │
│ ○─────────────────────────○ Enable     │
│                                         │
│ http://192.168.1.100                   │
│                                         │
│           [Relaunch]                    │
└─────────────────────────────────────────┘
```

---

### **OPSI 2: Setup HTTPS di Laragon** 🔒

Jika ingin solusi permanent dengan SSL:

#### Di Laptop (Windows PowerShell):

1. **Buka PowerShell sebagai Administrator**

2. **Install mkcert** (tool untuk generate SSL certificate):
   ```powershell
   # Install Chocolatey dulu (jika belum)
   Set-ExecutionPolicy Bypass -Scope Process -Force
   [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072
   iex ((New-Object System.Net.WebClient).DownloadString('https://community.chocolatey.org/install.ps1'))
   
   # Install mkcert
   choco install mkcert -y
   ```

3. **Generate Certificate untuk IP Address:**
   ```powershell
   cd C:\laragon\etc\ssl
   
   mkcert -install
   mkcert 192.168.1.100 localhost 127.0.0.1
   ```

4. **Copy certificate yang dihasilkan:**
   ```
   192.168.1.100+2.pem  → ubah nama jadi: certificate.crt
   192.168.1.100+2-key.pem → ubah nama jadi: certificate.key
   ```

5. **Edit Apache Config:**

   Buka: `C:\laragon\etc\apache2\sites-enabled\00-default.conf`
   
   Tambahkan:
   ```apache
   <VirtualHost *:443>
       DocumentRoot "C:/laragon/www/payrol_ryanctr/"
       ServerName 192.168.1.100
       
       SSLEngine on
       SSLCertificateFile "C:/laragon/etc/ssl/certificate.crt"
       SSLCertificateKeyFile "C:/laragon/etc/ssl/certificate.key"
       
       <Directory "C:/laragon/www/payrol_ryanctr/">
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```

6. **Restart Laragon**

7. **Akses dari HP:**
   ```
   https://192.168.1.100/payrol_ryanctr/
   ```

   **Note:** Browser akan warning "Not Secure" - klik **"Advanced"** → **"Proceed anyway"**

---

### **OPSI 3: Gunakan Input Manual (TERMUDAH)** 📝

Jika tidak mau setup ribet:

1. Di halaman scan, klik tombol:
   ```
   "Atau Input QR Code Manual"
   ```

2. Ketik kode QR (contoh: `QR-2695` atau `2695`)

3. Klik **"Proses QR Code"**

✅ **Tidak butuh kamera sama sekali!**

---

## 🧪 Cara Test di HP

### Test 1: Cek Koneksi
Di browser HP, akses:
```
http://192.168.1.100/payrol_ryanctr/
```

Jika halaman muncul = koneksi OK ✅

### Test 2: Cek Permission Kamera
Di Console browser (jika bisa akses):
```javascript
navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
  .then(() => alert('✅ Kamera OK'))
  .catch(err => alert('❌ Error: ' + err.message));
```

---

## 📱 Tips untuk iOS (iPhone/iPad)

**Safari di iOS SANGAT KETAT** - HARUS menggunakan HTTPS!

### Solusi untuk iOS:
1. **Gunakan OPSI 2** (Setup HTTPS di Laragon)
2. Atau **gunakan Input Manual** (OPSI 3)

Safari tidak support flag seperti Chrome, jadi harus HTTPS.

---

## 🔍 Troubleshooting HP/Mobile

### Kamera tidak muncul sama sekali
- ✅ Pastikan HP dan laptop **1 WiFi**
- ✅ Cek IP laptop dengan `ipconfig`
- ✅ Test buka `http://192.168.1.100` di browser HP
- ✅ Coba **Chrome Flags** (Opsi 1)

### Kamera muncul tapi hitam
- 🔄 Refresh halaman (swipe down)
- 🔄 Close & reopen Chrome app
- 🔄 Clear Chrome cache di HP

### Chrome minta permission terus
- Buka **Settings HP** → **Apps** → **Chrome**
- **Permissions** → **Camera** → **Allow**

### Kamera belakang tidak otomatis
Aplikasi sudah setup untuk otomatis pilih kamera belakang. Jika tidak:
- Gunakan dropdown **"Pilih Kamera"**
- Pilih **"Back Camera"** atau **"Kamera Belakang"**

---

## 📋 Checklist Cepat untuk HP

- [ ] HP dan Laptop 1 WiFi
- [ ] Sudah cek IP laptop (`ipconfig`)
- [ ] Akses via `http://192.168.1.x/payrol_ryanctr/`
- [ ] Chrome di HP sudah allow camera permission
- [ ] Sudah coba Chrome Flags (Opsi 1)
- [ ] Jika tetap gagal → gunakan Input Manual

---

## 💡 Rekomendasi

Untuk **kemudahan jangka panjang**:
1. **Sekarang:** Gunakan **Chrome Flags** (Opsi 1) - cepat & mudah
2. **Nanti:** Setup **HTTPS** (Opsi 2) - lebih aman & permanent
3. **Backup:** Selalu bisa gunakan **Input Manual** (Opsi 3)

---

## 📞 Quick Reference

### Android Chrome
1. `chrome://flags/#unsafely-treat-insecure-origin-as-secure` → Enable
2. Input: `http://192.168.1.100`
3. Relaunch

### iOS Safari
- **Harus HTTPS** (Opsi 2)
- Atau gunakan Input Manual

### Firewall Windows
Jika HP tidak bisa akses laptop sama sekali:
```powershell
# Run as Administrator
netsh advfirewall firewall add rule name="Laragon HTTP" dir=in action=allow protocol=TCP localport=80
netsh advfirewall firewall add rule name="Laragon HTTPS" dir=in action=allow protocol=TCP localport=443
```

---

**Update:** 2026-02-19  
**Tested on:** Android Chrome 120+, iOS Safari 17+
