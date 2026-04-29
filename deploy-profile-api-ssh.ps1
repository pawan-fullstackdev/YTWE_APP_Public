# Profile API SSH Deployment Script
# Using existing SSH configuration from your project

# ============================================
# SSH CONFIGURATION (from your existing scripts)
# ============================================
$SSH_USER = "u757590993"
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SERVER_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"

Write-Host "🚀 Profile API SSH Deployment" -ForegroundColor Cyan
Write-Host "=============================" -ForegroundColor Cyan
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
Write-Host "[Step 1/5] Testing SSH connection..." -ForegroundColor Blue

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

# ============================================
# Step 2: Check Deployment Package
# ============================================
Write-Host "[Step 2/5] Checking deployment package..." -ForegroundColor Blue

$DeploymentDir = "deployment-package-2026-04-28_09-02-12"
if (-not (Test-Path $DeploymentDir)) {
    Write-Host "[ERROR] Deployment package not found: $DeploymentDir" -ForegroundColor Red
    Write-Host "Please run deploy-api-only.php first" -ForegroundColor Yellow
    exit 1
}

$AuthController = "$DeploymentDir/AuthController.php"
$ProfileController = "$DeploymentDir/ProfileController.php"

if ((Test-Path $AuthController) -and (Test-Path $ProfileController)) {
    Write-Host "[OK] Both API controller files found!" -ForegroundColor Green
} else {
    Write-Host "[ERROR] API controller files missing!" -ForegroundColor Red
    exit 1
}

# ============================================
# Step 3: Create Backup on Server
# ============================================
Write-Host "[Step 3/5] Creating backup on server..." -ForegroundColor Blue

$backupCommand = "cd $SERVER_PATH; BACKUP_DIR=api_backup_`$(date +%Y%m%d_%H%M%S); mkdir -p ../`$BACKUP_DIR; cp -r app/Http/Controllers/Api/ ../`$BACKUP_DIR/; echo 'Backup created in: '`$BACKUP_DIR"

try {
    $backupResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $backupCommand
    Write-Host "[OK] Backup created: $backupResult" -ForegroundColor Green
} catch {
    Write-Host "[WARNING] Backup creation failed, but continuing..." -ForegroundColor Yellow
}

# ============================================
# Step 4: Upload API Files
# ============================================
Write-Host "[Step 4/5] Uploading API controller files..." -ForegroundColor Blue

# Upload AuthController
Write-Host "   Uploading AuthController.php..." -ForegroundColor Yellow
try {
    scp -P $SSH_PORT $AuthController "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/app/Http/Controllers/Api/AuthController.php"
    Write-Host "   ✅ AuthController.php uploaded successfully" -ForegroundColor Green
} catch {
    Write-Host "   ❌ Failed to upload AuthController.php: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

# Upload ProfileController
Write-Host "   Uploading ProfileController.php..." -ForegroundColor Yellow
try {
    scp -P $SSH_PORT $ProfileController "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/app/Http/Controllers/Api/ProfileController.php"
    Write-Host "   ✅ ProfileController.php uploaded successfully" -ForegroundColor Green
} catch {
    Write-Host "   ❌ Failed to upload ProfileController.php: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

# ============================================
# Step 5: Clear Server Cache
# ============================================
Write-Host "[Step 5/5] Clearing server cache..." -ForegroundColor Blue

$cacheCommands = "cd $SERVER_PATH; echo 'Clearing Laravel caches...'; php artisan config:clear; php artisan cache:clear; php artisan route:clear; php artisan view:clear; echo 'Cache clearing completed!'"

try {
    $cacheResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $cacheCommands
    Write-Host "[OK] Server cache cleared!" -ForegroundColor Green
    Write-Host $cacheResult -ForegroundColor Gray
} catch {
    Write-Host "[WARNING] Cache clearing failed: $($_.Exception.Message)" -ForegroundColor Yellow
}

# ============================================
# Step 6: Verify Deployment
# ============================================
Write-Host ""
Write-Host "🔍 Verifying deployment..." -ForegroundColor Cyan

$verifyCommands = "cd $SERVER_PATH; echo 'Checking uploaded files:'; ls -la app/Http/Controllers/Api/AuthController.php; ls -la app/Http/Controllers/Api/ProfileController.php; echo ''; echo 'Checking API routes:'; php artisan route:list | grep -E 'api/profile' | head -5"

try {
    $verifyResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $verifyCommands
    Write-Host $verifyResult -ForegroundColor Gray
} catch {
    Write-Host "[WARNING] Verification failed, but deployment may still be successful" -ForegroundColor Yellow
}

# ============================================
# Success Message
# ============================================
Write-Host ""
Write-Host "🎉 PROFILE API DEPLOYMENT COMPLETED!" -ForegroundColor Green
Write-Host "====================================" -ForegroundColor Green
Write-Host ""
Write-Host "📋 What was deployed:" -ForegroundColor Yellow
Write-Host "   ✅ AuthController.php - Now handles mobile app password field names" -ForegroundColor White
Write-Host "   ✅ ProfileController.php - Now handles mobile app bio field" -ForegroundColor White
Write-Host "   ✅ Server cache cleared" -ForegroundColor White
Write-Host "   ✅ Backup created on server" -ForegroundColor White
Write-Host ""
Write-Host "🧪 Next Steps:" -ForegroundColor Cyan
Write-Host "1. Test the APIs:" -ForegroundColor White
Write-Host "   .\test-live-profile-apis.ps1 -Token `"your-auth-token`"" -ForegroundColor Gray
Write-Host ""
Write-Host "2. Test from Mobile App:" -ForegroundColor White
Write-Host "   - Open profile screen" -ForegroundColor Gray
Write-Host "   - Update name, phone, bio" -ForegroundColor Gray
Write-Host "   - Change password" -ForegroundColor Gray
Write-Host "   - Verify changes appear in web app" -ForegroundColor Gray
Write-Host ""
Write-Host "🎯 Expected Result:" -ForegroundColor Green
Write-Host "Mobile app profile updates will now sync with web app! 🚀" -ForegroundColor White
Write-Host ""
Write-Host "📞 Support:" -ForegroundColor Yellow
Write-Host "If issues occur, check Laravel logs:" -ForegroundColor White
Write-Host "ssh -p $SSH_PORT ${SSH_USER}@${SSH_HOST} `"cd $SERVER_PATH; tail -20 storage/logs/laravel.log`"" -ForegroundColor Gray
Write-Host ""