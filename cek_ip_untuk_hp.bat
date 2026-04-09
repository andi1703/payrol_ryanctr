@echo off
echo ===================================
echo   CEK IP ADDRESS UNTUK AKSES HP
echo ===================================
echo.

echo Mencari IP Address...
echo.

for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /c:"IPv4 Address"') do (
    set IP=%%a
    set IP=!IP: =!
    echo IP Address ditemukan: !IP!
)

echo.
echo ===================================
echo   CARA AKSES DARI HP:
echo ===================================
echo.
echo 1. Pastikan HP dan Laptop 1 WiFi
echo.
echo 2. Buka Chrome di HP, akses:
echo    http://!IP!/payrol_ryanctr/
echo.
echo 3. Setup Chrome Flags:
echo    chrome://flags/#unsafely-treat-insecure-origin-as-secure
echo.
echo 4. Enable dan masukkan:
echo    http://!IP!
echo.
echo 5. Relaunch Chrome
echo.
echo ===================================
echo.

pause
