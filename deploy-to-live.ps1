# Deploy to Live Server Script
# This script helps deploy the application with demo mode disabled

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Yoga Studio - Deploy to Live Server  " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if we're in the right directory
if (-not (Test-Path "artisan")) {
    Write-Host "Error: artisan file not found. Please run this script from the project root directory." -ForegroundColor Red
    exit 1
}

Write-Host "Step 1: Backing up current .env file..." -ForegroundColor Yellow
if (Test-Path ".env") {
    Copy-Item ".env" ".env.backup.$(Get-Date -Format 'yyyyMMdd_HHmmss')"
    Write-Host "✓ Backup created" -ForegroundColor Green
}

Write-Host ""
Write-Host "Step 2: Copying production environment file..." -ForegroundColor Yellow
Copy-Item ".env.production" ".env" -Force
Write-Host "✓ Production .env file copied" -ForegroundColor Green

Write-Host ""
Write-Host "Step 3: Clearing configuration cache..." -ForegroundColor Yellow
php artisan config:clear
Write-Host "✓ Configuration cache cleared" -ForegroundColor Green

Write-Host ""
Write-Host "Step 4: Clearing application cache..." -ForegroundColor Yellow
php artisan cache:clear
Write-Host "✓ Application cache cleared" -ForegroundColor Green

Write-Host ""
Write-Host "Step 5: Clearing view cache..." -ForegroundColor Yellow
php artisan view:clear
Write-Host "✓ View cache cleared" -ForegroundColor Green

Write-Host ""
Write-Host "Step 6: Clearing route cache..." -ForegroundColor Yellow
php artisan route:clear
Write-Host "✓ Route cache cleared" -ForegroundColor Green

Write-Host ""
Write-Host "Step 7: Optimizing application for production..." -ForegroundColor Yellow
php artisan config:cache
php artisan route:cache
php artisan view:cache
Write-Host "✓ Application optimized" -ForegroundColor Green

Write-Host ""
Write-Host "Step 8: Running database migrations (if any)..." -ForegroundColor Yellow
php artisan migrate --force
Write-Host "✓ Migrations completed" -ForegroundColor Green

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
Write-Host "3. Check that Zoom meetings can be created/edited" -ForegroundColor White
Write-Host ""
Write-Host "If you need to restart the web server:" -ForegroundColor Yellow
Write-Host "  - Apache: sudo systemctl restart apache2" -ForegroundColor White
Write-Host "  - Nginx: sudo systemctl restart nginx" -ForegroundColor White
Write-Host "  - PHP-FPM: sudo systemctl restart php-fpm" -ForegroundColor White
Write-Host ""
