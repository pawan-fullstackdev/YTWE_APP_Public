# Simple Deploy Script - No Backup

Write-Host "Deploying to Live Server..." -ForegroundColor Cyan
Write-Host ""

# Copy production environment
Write-Host "Copying .env.production to .env..." -ForegroundColor Yellow
Copy-Item .env.production .env -Force
Write-Host "Done!" -ForegroundColor Green

# Clear caches
Write-Host ""
Write-Host "Clearing caches..." -ForegroundColor Yellow
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
Write-Host "Done!" -ForegroundColor Green

# Optimize
Write-Host ""
Write-Host "Optimizing..." -ForegroundColor Yellow
php artisan config:cache
php artisan route:cache
php artisan view:cache
Write-Host "Done!" -ForegroundColor Green

# Migrate
Write-Host ""
Write-Host "Running migrations..." -ForegroundColor Yellow
php artisan migrate --force
Write-Host "Done!" -ForegroundColor Green

Write-Host ""
Write-Host "Deployment Complete!" -ForegroundColor Green
Write-Host "DEMO MODE is now DISABLED" -ForegroundColor Green
Write-Host ""
