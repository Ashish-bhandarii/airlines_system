@echo off
echo Installing PDF Package for Ticket Download Feature
echo ====================================================
echo.

cd /d "%~dp0"

echo Step 1: Installing barryvdh/laravel-dompdf...
composer require barryvdh/laravel-dompdf:^2.0

echo.
echo Step 2: Clearing caches...
php artisan config:clear
php artisan cache:clear

echo.
echo Step 3: Verifying installation...
php artisan --version

echo.
echo ====================================================
echo Installation Complete!
echo You can now use the ticket download feature.
echo ====================================================
pause
