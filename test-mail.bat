@echo off
echo ========================================
echo Testing Mail Configuration
echo ========================================
echo.

REM Try to find PHP in common Laragon locations
if exist "C:\laragon\bin\php\php-8.2\php.exe" (
    set PHP_PATH=C:\laragon\bin\php\php-8.2\php.exe
) else if exist "C:\laragon\bin\php\php-8.1\php.exe" (
    set PHP_PATH=C:\laragon\bin\php\php-8.1\php.exe
) else if exist "C:\laragon\bin\php\php-8.0\php.exe" (
    set PHP_PATH=C:\laragon\bin\php\php-8.0\php.exe
) else if exist "C:\laragon\bin\php\php-7.4\php.exe" (
    set PHP_PATH=C:\laragon\bin\php\php-7.4\php.exe
) else (
    echo ERROR: PHP not found in Laragon directories
    echo Please run this from Laragon Terminal instead
    pause
    exit /b 1
)

echo Using PHP: %PHP_PATH%
echo.

REM Clear cache first
echo Clearing configuration cache...
"%PHP_PATH%" artisan config:clear
echo.

REM Run mail test
echo Sending test email...
"%PHP_PATH%" artisan mail:test Pawan@enginerds.in

echo.
echo ========================================
echo Test Complete
echo ========================================
pause
