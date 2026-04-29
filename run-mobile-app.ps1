# ============================================
# Run Mobile App
# ============================================

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "RUNNING MOBILE APP" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "API Configuration:" -ForegroundColor Yellow
Write-Host "  Base URL: https://yoga.enginerds.in/api" -ForegroundColor Cyan
Write-Host ""

# Navigate to Flutter project
Set-Location yoga_studio_app

Write-Host "Checking available devices..." -ForegroundColor Blue
flutter devices
Write-Host ""

Write-Host "================================================================" -ForegroundColor Gray
Write-Host ""

Write-Host "Choose device:" -ForegroundColor Yellow
Write-Host "  1. Android Emulator" -ForegroundColor White
Write-Host "  2. Windows Desktop" -ForegroundColor White
Write-Host "  3. Chrome Browser" -ForegroundColor White
Write-Host ""

$choice = Read-Host "Enter choice (1/2/3)"

Write-Host ""
Write-Host "Starting app..." -ForegroundColor Blue
Write-Host ""

switch ($choice) {
    "1" {
        Write-Host "Running on Android Emulator..." -ForegroundColor Yellow
        flutter run -d emulator-5554
    }
    "2" {
        Write-Host "Running on Windows Desktop..." -ForegroundColor Yellow
        flutter run -d windows
    }
    "3" {
        Write-Host "Running on Chrome Browser..." -ForegroundColor Yellow
        flutter run -d chrome
    }
    default {
        Write-Host "Invalid choice. Running on first available device..." -ForegroundColor Yellow
        flutter run
    }
}

# Go back to root
Set-Location ..
