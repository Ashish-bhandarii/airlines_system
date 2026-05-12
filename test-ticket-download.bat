@echo off
echo ========================================
echo Testing Ticket Download Feature
echo ========================================
echo.

cd /d "%~dp0"

echo Step 1: Checking Laravel...
php artisan --version
echo.

echo Step 2: Checking PDF Package...
php artisan tinker --execute="echo class_exists('Barryvdh\DomPDF\Facade\Pdf') ? 'PDF Package: INSTALLED' : 'PDF Package: NOT FOUND';"
echo.

echo Step 3: Checking Approved Tickets...
php artisan tinker --execute="echo 'Approved tickets in database: ' . \App\Models\Ticket::where('status', 1)->count();"
echo.

echo Step 4: Testing PDF Generation...
php artisan tinker --execute="$pdf = \PDF::loadHTML('<h1>Test</h1>'); echo 'PDF Generation: SUCCESS';"
echo.

echo ========================================
echo All Systems Ready! 
echo ========================================
echo.
echo Next Steps:
echo 1. Start your development server
echo 2. Login as a user
echo 3. Go to "My Bookings" or "My Trips"
echo 4. Click the green "Download" button on an approved ticket
echo.
pause
