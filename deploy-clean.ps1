# Profile API SSH Deployment Script - Clean Version

# SSH Configuration
$SSH_USER = "u757590993"
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SERVER_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"

Write-Host "Profile API SSH Deployment" -ForegroundColor Cyan
Write-Host "==========================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Server: ${SSH_HOST}:${SSH_PORT}" -ForegroundColor Yellow
Write-Host "User: $SSH_USER" -ForegroundColor Yellow
Write-Host "Path: $SERVER_PATH" -ForegroundColor Yellow
Write-Host ""

# Check deployment package
$DeploymentDir = "deployment-package-2026-04-28_09-02-12"
if (-not (Test-Path $DeploymentDir)) {
    Write-Host "[ERROR] Deployment package not found: $DeploymentDir" -ForegroundColor Red
    exit 1
}

Write-Host "[OK] Deployment package found" -ForegroundColor Green

# Test SSH connection
Write-Host "[1/5] Testing SSH connection..." -ForegroundColor Blue
try {
    $testResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" "echo 'Connected'"
    if ($testResult -match "Connected") {
        Write-Host "[OK] SSH connection successful" -ForegroundColor Green
    } else {
        Write-Host "[WARNING] SSH test: $testResult" -ForegroundColor Yellow
    }
} catch {
    Write-Host "[ERROR] SSH connection failed: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

# Create backup
Write-Host "[2/5] Creating backup..." -ForegroundColor Blue
$backupCmd = "cd $SERVER_PATH; mkdir -p ../api_backup_`$(date +%Y%m%d_%H%M%S); cp app/Http/Controllers/Api/*.php ../api_backup_`$(date +%Y%m%d_%H%M%S)/"
ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $backupCmd
Write-Host "[OK] Backup created" -ForegroundColor Green

# Upload AuthController
Write-Host "[3/5] Uploading AuthController.php..." -ForegroundColor Blue
scp -P $SSH_PORT "$DeploymentDir/AuthController.php" "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/app/Http/Controllers/Api/AuthController.php"
Write-Host "[OK] AuthController.php uploaded" -ForegroundColor Green

# Upload ProfileController
Write-Host "[4/5] Uploading ProfileController.php..." -ForegroundColor Blue
scp -P $SSH_PORT "$DeploymentDir/ProfileController.php" "${SSH_USER}@${SSH_HOST}:${SERVER_PATH}/app/Http/Controllers/Api/ProfileController.php"
Write-Host "[OK] ProfileController.php uploaded" -ForegroundColor Green

# Clear cache
Write-Host "[5/5] Clearing server cache..." -ForegroundColor Blue
$cacheCmd = "cd $SERVER_PATH; php artisan config:clear; php artisan cache:clear; php artisan route:clear"
ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $cacheCmd
Write-Host "[OK] Cache cleared" -ForegroundColor Green

# Verify files
Write-Host ""
Write-Host "Verifying uploaded files..." -ForegroundColor Blue
$verifyCmd = "cd $SERVER_PATH; ls -la app/Http/Controllers/Api/AuthController.php app/Http/Controllers/Api/ProfileController.php"
$verifyResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $verifyCmd
Write-Host $verifyResult -ForegroundColor Gray

Write-Host ""
Write-Host "DEPLOYMENT COMPLETED!" -ForegroundColor Green
Write-Host "====================" -ForegroundColor Green
Write-Host ""
Write-Host "What was deployed:" -ForegroundColor Yellow
Write-Host "   [OK] AuthController.php - Mobile app password compatibility" -ForegroundColor White
Write-Host "   [OK] ProfileController.php - Mobile app bio field support" -ForegroundColor White
Write-Host "   [OK] Server cache cleared" -ForegroundColor White
Write-Host ""
Write-Host "Test the APIs now:" -ForegroundColor Cyan
Write-Host "   .\test-live-profile-apis.ps1 -Token `"your-token`"" -ForegroundColor Gray
Write-Host ""
Write-Host "Test from mobile app:" -ForegroundColor Cyan
Write-Host "   - Update profile information" -ForegroundColor Gray
Write-Host "   - Change password" -ForegroundColor Gray
Write-Host "   - Verify changes sync with web app" -ForegroundColor Gray
Write-Host ""
Write-Host "SUCCESS: Mobile app will now sync with web app!" -ForegroundColor Green