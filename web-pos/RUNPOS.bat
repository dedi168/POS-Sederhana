@echo off
title Aplikasi Web POS & XAMPP
cd /d "%~dp0"

echo Menyalakan layanan XAMPP (Apache & MySQL)...
:: Memanggil control panel XAMPP untuk menyalakan service apache dan mysql secara background
::net start Apache2.4 >nul 2>&1
::net start mysql >nul 2>&1
:: Atau jika menggunakan XAMPP standar melalui file xampp_start.exe:
C:\xampp\xampp_start.exe

echo Memulai server Laravel...
start /min cmd /c "php artisan serve"

:: Beri jeda 2 detik agar server benar-benar siap
timeout /t 2 /nobreak > nul

echo Membuka aplikasi di browser...
start http://127.0.0.1:8000
exit