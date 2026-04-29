# Quick Fix - Deploy routes only
$SSH_USER = "u757590993"
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SERVER_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "QUICK FIX DEPLOYMENT" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

# Upload routes
Write-Host "[1/2] Uploading routes..." -ForegroundColor Blue
scp -P $SSH_PORT -r routes "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/"
Write-Host "[OK] Routes uploaded!" -ForegroundColor Green
Write-Host ""

# Clear caches
Write-Host "[2/2] Clearing caches..." -ForegroundColor Blue
$cacheCmd = "cd $SERVER_PATH && php artisan route:clear && php artisan route:cache && php artisan config:clear && echo 'Caches cleared!'"
ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $cacheCmd
Write-Host "[OK] Caches cleared!" -ForegroundColor Green
Write-Host ""

Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "FIX DEPLOYED SUCCESSFULLY!" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Test now: https://yoga.enginerds.in/api/plans" -ForegroundColor Cyan
Write-Host ""
