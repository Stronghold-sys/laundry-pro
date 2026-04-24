@echo off
echo ==================================================
echo MENJALANKAN MIGRASI KE SUPABASE
echo ==================================================
C:\xampp\php\php.exe artisan migrate:fresh --seed
echo ==================================================
echo SELESAI! Tekan apa saja untuk menutup.
pause
