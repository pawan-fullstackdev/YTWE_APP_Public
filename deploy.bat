@echo off
REM YTWP Hostinger Deployment Launcher for Windows
REM This batch file launches the PowerShell deployment script

echo =========================================
echo YTWP Hostinger Deployment
echo =========================================
echo.

REM Check if PowerShell is available
where powershell >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: PowerShell is not available on this system
    pause
    exit /b 1
)

echo Starting deployment script...
echo.
echo You will be prompted for your SSH password multiple times.
echo Please have it ready.
echo.
pause

REM Run the PowerShell script
powershell.exe -ExecutionPolicy Bypass -File "%~dp0deploy.ps1"

echo.
echo =========================================
echo Deployment script completed
echo =========================================
pause
