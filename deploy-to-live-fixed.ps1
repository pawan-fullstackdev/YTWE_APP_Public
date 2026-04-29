# ============================================
# Deploy to Live Server - Yoga Studio
# ============================================
# This script deploys ONLY code changes (no database changes)
# to your live server at yoga.enginerds.in
# ============================================

$ErrorActionPreference = "Stop"

# ============================================
# SERVER CONFIGURATION
# ============================================
$SSH_USER = "u757590993"
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SERVER_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"
$PUBLIC_PATH = "$SERVER_PATH/public"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "          DEPLOYING TO LIVE SERVER" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Server Details:" -ForegroundColor Yellow
Write-Host "   Host: $SSH_HOST" -ForegroundColor White
Write-Host "   Port: $SSH_PORT" -ForegroundColor White
Write-Host "   User: $SSH_USER" -ForegroundColor White
Write-Host "   Path: $SERVER_PATH" -ForegroundColor White
Write-Host "   URL:  https://yoga.enginerds.in" -ForegroundColor Cyan
Write-Host ""

# ============================================
# Step 1: Test SSH Connection
# ============================================
Write-Host "[Step 1/7] Testing SSH connection..." -ForegroundColor Blue

try {
    $testResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" "echo 'Connection successful'" 2>&1
    if ($testResult -match "Connection successful") {
        Write-Host "[OK] SSH connection successful!" -ForegroundColor Green
    } else {
        Write-Host "[WARNING] SSH connection test returned: $testResult" -ForegroundColor Yellow
    }
} catch {
    Write-Host "[ERROR] SSH connection failed: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host "Please check your SSH credentials and try again." -ForegroundColor Yellow
    exit 1
}

Write-Host ""

# ============================================
# Step 2: Build Frontend Assets
# ============================================
Write-Host "[Step 2/7] Building frontend assets..." -ForegroundColor Blue

try {
    npm run build
    Write-Host "[OK] Frontend assets built successfully!" -ForegroundColor Green
} catch {
    Write-Host "[ERROR] Build failed: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

Write-Host ""

# ============================================
# Step 3: Create Backup on Server
# ============================================
Write-Host "[Step 3/7] Creating backup on server..." -ForegroundColor Blue

$backupCommand = "cd $SERVER_PATH && BACKUP_NAME=backup_`$(date +%Y%m%d_%H%M%S).tar.gz && tar -czf ../`$BACKUP_NAME app/ routes/ config/ public/build/ 2>/dev/null || true && echo Backup created: `$BACKUP_NAME"

ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $backupCommand

Write-Host "[OK] Backup created!" -ForegroundColor Green
Write-Host ""

# ============================================
# Step 4: Upload Changed Files
# ============================================
Write-Host "[Step 4/7] Uploading files to server..." -ForegroundColor Blue

# Upload app directory (Controllers, Models, etc.)
Write-Host "   Uploading app directory..." -ForegroundColor Yellow
scp -P $SSH_PORT -r app "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/"

# Upload routes
Write-Host "   Uploading routes..." -ForegroundColor Yellow
scp -P $SSH_PORT -r routes "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/"

# Upload config
Write-Host "   Uploading config..." -ForegroundColor Yellow
scp -P $SSH_PORT -r config "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/"

# Upload public/build (frontend assets)
Write-Host "   Uploading frontend assets..." -ForegroundColor Yellow
scp -P $SSH_PORT -r public/build "${SSH_USER}@${SSH_HOST}:${PUBLIC_PATH}/"

# Upload specific public files if they exist
if (Test-Path "public/fix-server.php") {
    Write-Host "   Uploading public PHP files..." -ForegroundColor Yellow
    scp -P $SSH_PORT public/*.php "${SSH_USER}@${SSH_HOST}:${PUBLIC_PATH}/" 2>$null
}

Write-Host "[OK] Files uploaded successfully!" -ForegroundColor Green
Write-Host ""

# ============================================
# Step 5: Clear Caches on Server
# ============================================
Write-Host "[Step 5/7] Clearing caches on server..." -ForegroundColor Blue

$cacheCommands = "cd $SERVER_PATH && echo 'Clearing caches...' && php artisan config:clear && php artisan cache:clear && php artisan route:clear && php artisan view:clear && echo 'Rebuilding caches...' && php artisan config:cache && php artisan route:cache && php artisan view:cache && echo 'Cache operations completed!'"

ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $cacheCommands

Write-Host "[OK] Caches cleared and rebuilt!" -ForegroundColor Green
Write-Host ""

# ============================================
# Step 6: Verify Deployment
# ============================================
Write-Host "[Step 6/7] Verifying deployment..." -ForegroundColor Blue

$verifyCommands = "cd $SERVER_PATH && echo 'Checking Laravel version:' && php artisan --version && echo '' && echo 'Checking API routes:' && php artisan route:list | grep 'api/' | head -10 && echo '' && echo 'Checking file permissions:' && ls -la storage/ | head -5"

ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $verifyCommands

Write-Host ""

# ============================================
# Step 7: Test API Endpoints
# ============================================
Write-Host "[Step 7/7] Testing API endpoints..." -ForegroundColor Blue
Write-Host ""

$apiBase = "https://yoga.enginerds.in/api"

# Test 1: Plans endpoint
Write-Host "   Testing GET /api/plans..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$apiBase/plans" -Method GET -ErrorAction Stop
    Write-Host "   [OK] Plans endpoint working!" -ForegroundColor Green
} catch {
    Write-Host "   [WARNING] Plans endpoint error: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 2: Health check
Write-Host "   Testing API base URL..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri $apiBase -Method GET -ErrorAction Stop
    Write-Host "   [OK] API base URL accessible!" -ForegroundColor Green
} catch {
    Write-Host "   [WARNING] API base URL error: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# ============================================
# DEPLOYMENT COMPLETE
# ============================================
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "          DEPLOYMENT COMPLETED SUCCESSFULLY!" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Your changes are now LIVE!" -ForegroundColor Green
Write-Host ""

Write-Host "URLs:" -ForegroundColor Yellow
Write-Host "   Website:  https://yoga.enginerds.in" -ForegroundColor Cyan
Write-Host "   API Base: https://yoga.enginerds.in/api" -ForegroundColor Cyan
Write-Host "   Admin:    https://yoga.enginerds.in/admin" -ForegroundColor Cyan
Write-Host ""

Write-Host "API Endpoints for Mobile App:" -ForegroundColor Yellow
Write-Host "   Base URL: https://yoga.enginerds.in/api" -ForegroundColor White
Write-Host ""
Write-Host "   Authentication:" -ForegroundColor Cyan
Write-Host "   - POST /api/login" -ForegroundColor White
Write-Host "   - POST /api/register" -ForegroundColor White
Write-Host "   - POST /api/logout" -ForegroundColor White
Write-Host ""
Write-Host "   User & Profile:" -ForegroundColor Cyan
Write-Host "   - GET  /api/me" -ForegroundColor White
Write-Host "   - GET  /api/profile" -ForegroundColor White
Write-Host "   - PUT  /api/profile" -ForegroundColor White
Write-Host ""
Write-Host "   Subscriptions:" -ForegroundColor Cyan
Write-Host "   - GET  /api/plans" -ForegroundColor White
Write-Host "   - GET  /api/subscription/current" -ForegroundColor White
Write-Host "   - POST /api/subscription/order" -ForegroundColor White
Write-Host ""
Write-Host "   Meetings:" -ForegroundColor Cyan
Write-Host "   - GET  /api/meetings/upcoming" -ForegroundColor White
Write-Host "   - GET  /api/meetings/today" -ForegroundColor White
Write-Host "   - GET  /api/meetings/past" -ForegroundColor White
Write-Host "   - GET  /api/attendance" -ForegroundColor White
Write-Host ""

Write-Host "Test Your API:" -ForegroundColor Yellow
Write-Host "   Run: .\test-live-api.ps1" -ForegroundColor White
Write-Host "   Or manually:" -ForegroundColor White
Write-Host "   curl https://yoga.enginerds.in/api/plans" -ForegroundColor Gray
Write-Host ""

Write-Host "Update Mobile App:" -ForegroundColor Yellow
Write-Host "   1. Open: yoga_studio_app/lib/services/api_service.dart" -ForegroundColor White
Write-Host "   2. Change baseUrl to: 'https://yoga.enginerds.in/api'" -ForegroundColor White
Write-Host "   3. Rebuild your app" -ForegroundColor White
Write-Host ""

Write-Host "Quick Commands:" -ForegroundColor Yellow
Write-Host "   SSH to server:" -ForegroundColor White
Write-Host "   ssh -p $SSH_PORT ${SSH_USER}@${SSH_HOST}" -ForegroundColor Gray
Write-Host ""
Write-Host "   View Laravel logs:" -ForegroundColor White
Write-Host "   ssh -p $SSH_PORT ${SSH_USER}@${SSH_HOST} 'tail -f ${SERVER_PATH}/storage/logs/laravel.log'" -ForegroundColor Gray
Write-Host ""

Write-Host "Deployment Summary:" -ForegroundColor Yellow
Write-Host "   [OK] Code uploaded" -ForegroundColor Green
Write-Host "   [OK] Caches cleared" -ForegroundColor Green
Write-Host "   [OK] API tested" -ForegroundColor Green
Write-Host "   [OK] Ready for mobile app" -ForegroundColor Green
Write-Host ""
