# ============================================
# Laravel Production Deployment Script (Windows)
# ============================================
# This script deploys your Laravel application to production from Windows
# Usage: .\deploy-windows.ps1
# ============================================

$ErrorActionPreference = "Stop"

Write-Host "🚀 Starting deployment to production..." -ForegroundColor Green

# ============================================
# Configuration - UPDATE THESE VALUES
# ============================================
$SERVER_USER = "your_ssh_username"
$SERVER_HOST = "your_server_ip_or_domain"
$SERVER_PATH = "/home/your_username/public_html"  # or /var/www/html
$SSH_PORT = "22"

Write-Host "📋 Deployment Configuration:" -ForegroundColor Blue
Write-Host "Server: $SERVER_USER@$SERVER_HOST"
Write-Host "Path: $SERVER_PATH"
Write-Host ""

# ============================================
# Step 1: Pre-deployment checks
# ============================================
Write-Host "🔍 Running pre-deployment checks..." -ForegroundColor Blue

if (-not (Test-Path ".env.production")) {
    Write-Host "❌ Error: .env.production file not found!" -ForegroundColor Red
    exit 1
}

if (-not (Test-Path "composer.json")) {
    Write-Host "❌ Error: composer.json not found! Are you in the project root?" -ForegroundColor Red
    exit 1
}

Write-Host "✅ Pre-deployment checks passed" -ForegroundColor Green

# ============================================
# Step 2: Build frontend assets
# ============================================
Write-Host "🏗️  Building frontend assets..." -ForegroundColor Blue
npm install
npm run build

Write-Host "✅ Frontend assets built" -ForegroundColor Green

# ============================================
# Step 3: Create deployment package
# ============================================
Write-Host "📦 Creating deployment package..." -ForegroundColor Blue

$TEMP_DIR = "deploy_$(Get-Date -Format 'yyyyMMdd_HHmmss')"
New-Item -ItemType Directory -Path $TEMP_DIR -Force | Out-Null

# Files and folders to exclude
$excludeItems = @(
    '.git',
    'node_modules',
    '.env',
    '.env.local',
    'tests',
    'deploy_*',
    '*.md',
    '.editorconfig',
    'yoga_studio_app',
    'storage\logs\*',
    'storage\framework\cache\*',
    'storage\framework\sessions\*',
    'storage\framework\views\*'
)

# Copy files
Write-Host "Copying files..." -ForegroundColor Yellow
Get-ChildItem -Path . -Recurse | Where-Object {
    $item = $_
    $shouldExclude = $false
    foreach ($exclude in $excludeItems) {
        if ($item.FullName -like "*$exclude*") {
            $shouldExclude = $true
            break
        }
    }
    -not $shouldExclude
} | Copy-Item -Destination {
    $dest = $_.FullName.Replace($PWD.Path, $TEMP_DIR)
    $destDir = Split-Path -Parent $dest
    if (-not (Test-Path $destDir)) {
        New-Item -ItemType Directory -Path $destDir -Force | Out-Null
    }
    $dest
} -Force

# Copy production environment file
Copy-Item .env.production "$TEMP_DIR\.env" -Force

Write-Host "✅ Deployment package created" -ForegroundColor Green

# ============================================
# Step 4: Upload to server using SCP
# ============================================
Write-Host "📤 Uploading files to server..." -ForegroundColor Blue
Write-Host "Note: You may be prompted for your SSH password" -ForegroundColor Yellow

# Create backup on server first
Write-Host "Creating backup on server..." -ForegroundColor Yellow
ssh -p $SSH_PORT "$SERVER_USER@$SERVER_HOST" "cd $SERVER_PATH && tar -czf backup_`$(date +%Y%m%d_%H%M%S).tar.gz . 2>/dev/null || true"

# Upload files using SCP
Write-Host "Uploading files (this may take a few minutes)..." -ForegroundColor Yellow
scp -P $SSH_PORT -r "$TEMP_DIR\*" "$SERVER_USER@$SERVER_HOST`:$SERVER_PATH/"

Write-Host "✅ Files uploaded" -ForegroundColor Green

# ============================================
# Step 5: Run deployment commands on server
# ============================================
Write-Host "⚙️  Running deployment commands on server..." -ForegroundColor Blue

$deployCommands = @"
cd $SERVER_PATH
echo '📦 Installing Composer dependencies...'
composer install --no-dev --optimize-autoloader --no-interaction

echo '🔧 Setting permissions...'
chmod -R 755 storage bootstrap/cache

echo '🗄️  Running database migrations...'
php artisan migrate --force

echo '🧹 Clearing caches...'
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo '📝 Caching configuration...'
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo '🔗 Creating storage link...'
php artisan storage:link 2>/dev/null || true

echo '✅ Deployment commands completed!'
"@

ssh -p $SSH_PORT "$SERVER_USER@$SERVER_HOST" $deployCommands

Write-Host "✅ Server commands executed" -ForegroundColor Green

# ============================================
# Step 6: Cleanup
# ============================================
Write-Host "🧹 Cleaning up..." -ForegroundColor Blue
Remove-Item -Recurse -Force $TEMP_DIR

Write-Host ""
Write-Host "🎉 Deployment completed successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "📱 Next steps for mobile app:" -ForegroundColor Blue
Write-Host "1. Update yoga_studio_app/lib/services/api_service.dart"
Write-Host "2. Change baseUrl to: 'https://yoga.enginerds.in/api'"
Write-Host "3. Rebuild your Flutter app"
Write-Host ""
Write-Host "🔗 Your API is now live at:" -ForegroundColor Blue
Write-Host "https://yoga.enginerds.in/api"
Write-Host ""
Write-Host "🧪 Test your API:" -ForegroundColor Blue
Write-Host "curl https://yoga.enginerds.in/api/plans"
