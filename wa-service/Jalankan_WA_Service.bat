@echo off
title WA Service - Payrol Ryan Catering
color 0A
cls
echo.
echo  ============================================
echo    WA SERVICE - PAYROL RYAN CATERING
echo  ============================================
echo.

:: Set path Node.js dari Laragon
SET NODE_PATH=C:\laragon\bin\nodejs\node-v18
SET PATH=%NODE_PATH%;%PATH%

:: Pindah ke folder wa-service
cd /d "%~dp0"

:: Cek node.exe tersedia
IF NOT EXIST "%NODE_PATH%\node.exe" (
    echo  [ERROR] Node.js tidak ditemukan di:
    echo          %NODE_PATH%
    echo.
    echo  Pastikan Laragon sudah terinstall dan Node.js
    echo  sudah diaktifkan di menu Laragon ^> Preferences.
    echo.
    pause
    exit /b
)

:: Install dependencies jika node_modules belum ada
IF NOT EXIST "%~dp0node_modules" (
    echo  [INFO] Menginstall dependencies, harap tunggu...
    echo.
    "%NODE_PATH%\npm.cmd" install
    echo.
)

:: Jalankan server
echo  [OK] Menjalankan WA Service...
echo.
echo  Setelah server siap, buka browser dan akses:
echo.
echo      http://localhost:3001
echo.
echo  Scan QR Code yang muncul menggunakan WhatsApp
echo  di HP Anda, lalu biarkan jendela ini tetap terbuka.
echo.
echo  ============================================
echo.
"%NODE_PATH%\node.exe" server.js

echo.
echo  [INFO] WA Service berhenti.
echo  Tekan sembarang tombol untuk keluar...
pause > nul
