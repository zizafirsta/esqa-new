@echo off
echo === Setup ESQA ===
call composer install
if not exist .env copy .env.example .env
call php artisan key:generate
mysql -uroot -e "CREATE DATABASE IF NOT EXISTS esqa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci" || echo (Buat database 'esqa' manual jika perintah mysql tidak ditemukan)
call php artisan migrate --seed --force
call npm install
echo.
echo Selesai. Jalankan: php artisan serve  dan  npm run dev
pause
