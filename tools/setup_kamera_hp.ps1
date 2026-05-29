# Script untuk Setup Kamera QR Scanner dari HP
# Jalankan sebagai Administrator

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SETUP KAMERA QR SCANNER DARI HP" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# 1. Deteksi IP Address
Write-Host "[1/3] Mendeteksi IP Address..." -ForegroundColor Yellow
$ipAddress = (Get-NetIPAddress -AddressFamily IPv4 -InterfaceAlias "Wi-Fi*" -ErrorAction SilentlyContinue | Where-Object { $_.IPAddress -like "192.168.*" -or $_.IPAddress -like "10.*" }).IPAddress

if (-not $ipAddress) {
    $ipAddress = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.IPAddress -ne "127.0.0.1" -and $_.IPAddress -notlike "169.254.*" } | Select-Object -First 1).IPAddress
}

if ($ipAddress) {
    Write-Host "   IP Address ditemukan: $ipAddress" -ForegroundColor Green
} else {
    Write-Host "   ERROR: Tidak dapat mendeteksi IP Address!" -ForegroundColor Red
    Write-Host "   Cek koneksi WiFi Anda." -ForegroundColor Red
    exit
}

Write-Host ""

# 2. Cek Firewall
Write-Host "[2/3] Mengecek Firewall..." -ForegroundColor Yellow

$firewallRule = Get-NetFirewallRule -DisplayName "Laragon HTTP" -ErrorAction SilentlyContinue

if (-not $firewallRule) {
    Write-Host "   Menambahkan Firewall Rule..." -ForegroundColor Yellow
    
    try {
        New-NetFirewallRule -DisplayName "Laragon HTTP" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 80 -ErrorAction Stop | Out-Null
        New-NetFirewallRule -DisplayName "Laragon HTTPS" -Direction Inbound -Action Allow -Protocol TCP -LocalPort 443 -ErrorAction Stop | Out-Null
        Write-Host "   Firewall rule berhasil ditambahkan!" -ForegroundColor Green
    } catch {
        Write-Host "   WARNING: Gagal menambahkan firewall rule." -ForegroundColor Yellow
        Write-Host "   Jalankan script ini sebagai Administrator!" -ForegroundColor Yellow
    }
} else {
    Write-Host "   Firewall rule sudah ada." -ForegroundColor Green
}

Write-Host ""

# 3. Instruksi untuk HP
Write-Host "[3/3] CARA AKSES DARI HP:" -ForegroundColor Yellow
Write-Host ""
Write-Host "   LANGKAH 1: Pastikan HP dan Laptop 1 WiFi" -ForegroundColor White
Write-Host ""
Write-Host "   LANGKAH 2: Buka Chrome di HP, akses:" -ForegroundColor White
Write-Host "   http://$ipAddress/payrol_ryanctr/" -ForegroundColor Cyan
Write-Host ""
Write-Host "   LANGKAH 3: Aktifkan Chrome Flags" -ForegroundColor White
Write-Host "   a. Buka di Chrome HP:" -ForegroundColor White
Write-Host "      chrome://flags/#unsafely-treat-insecure-origin-as-secure" -ForegroundColor Cyan
Write-Host ""
Write-Host "   b. Enable flag tersebut" -ForegroundColor White
Write-Host ""
Write-Host "   c. Masukkan:" -ForegroundColor White
Write-Host "      http://$ipAddress" -ForegroundColor Cyan
Write-Host ""
Write-Host "   d. Klik 'Relaunch'" -ForegroundColor White
Write-Host ""
Write-Host "   LANGKAH 4: Akses lagi aplikasi, kamera akan berfungsi!" -ForegroundColor Green
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan

# Copy URL ke clipboard
$url = "http://$ipAddress/payrol_ryanctr/"
try {
    Set-Clipboard -Value $url
    Write-Host "URL sudah dicopy ke clipboard!" -ForegroundColor Green
} catch {
    # Clipboard failed, it's okay
}

Write-Host ""
Write-Host "Tekan Enter untuk keluar..."
Read-Host
