@echo off
REM Import database schema cuti karyawan
echo ========================================
echo Import Schema Cuti Karyawan
echo ========================================
echo.

cd /d C:\laragon\www\payrol_ryanctr

echo Importing database_schema_cuti_karyawan.sql...
C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe -u root -p payrol_ryanctr < database_schema_cuti_karyawan.sql

echo.
echo ========================================
echo Import completed!
echo ========================================
echo.
echo Now verify tables:
C:\laragon\bin\mysql\mysql-8.0.30-winx64\bin\mysql.exe -u root -p -e "USE payrol_ryanctr; SHOW TABLES LIKE '%cuti%';"

pause
