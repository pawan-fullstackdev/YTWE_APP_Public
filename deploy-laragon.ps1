# Deploy Script for Laragon
# This script uses the full path to PHP in Laragon

Write-Host "Deploying to Live Server..." -ForegroundColor Cyan
Write-Host ""

# Set PHP path for Laragon
$phpPath = "C:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe"

# Check if PHP exists
if (-not (Test-Path $phpPath)) {
    Write-Host "PHP not found at: $phpPath" -ForegroundColor Red
    Write-Host "Please update the PHP path in this script" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Common Laragon PHP paths:" -ForegroundColor Yellow
    Write-Host "  C:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe" -ForegroundColor Gray
    Write-Host "  C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe" -ForegroundColor Gray
    Write-Host "  C:\laragon\bin\php\php-8.0.30-Win32-vs16-x64\php.exe" -ForegroundColor Gray
    exit 1
}

# Copy production environment
Write-Host "Step 1: Copying .env.production to .env..." -ForegroundColor Yellow
Copy-Item .env.production .env -Force
Write-Host "Done!" -ForegroundColor Green

# Clear caches
Write-Host ""
Write-Host "Step 2: Clearing caches..." -ForegroundColor Yellow
& $phpPath artisan config:clear
& $phpPath artisan cache:clear
& $phpPath artisan view:clear
& $phpPath artisan route:clear
Write-Host "Done!" -ForegroundColor Green

# Optimize
Write-Host ""
Write-Host "Step 3: Optimizing..." -ForegroundColor Yellow
& $phpPath artisan config:cache
& $phpPath artisan route:cache
& $phpPath artisan view:cache
Write-Host "Done!" -ForegroundColor Green

# Migrate
Write-Host ""
Write-Host "Step 4: Running migrations..." -ForegroundColor Yellow
& $phpPath artisan migrate --force
Write-Host "Done!" -ForegroundColor Green

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Deployment Complete!                  " -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "DEMO MODE is now DISABLED" -ForegroundColor Green
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "1. Test the application at: https://yoga.enginerds.in" -ForegroundColor White
Write-Host "2. Verify that all API calls are working" -ForegroundColor White
Write-Host ""
