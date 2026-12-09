@echo off
cd /d "%~dp0"
if not exist spark (
  echo File spark tidak ditemukan di folder ini: %cd%
  echo Pastikan file jalankan.bat berada satu folder dengan spark, app, public, vendor.
  pause
  exit /b 1
)
echo Menjalankan website di http://localhost:8080  (tekan Ctrl+C untuk berhenti)
start "" http://localhost:8080
php spark serve
pause
