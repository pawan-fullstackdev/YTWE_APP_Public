# ============================================
# Quick Update Script for Existing Live Project
# ============================================
# Use this when you only need to update code changes
# without full redeployment
# ============================================

param(
    [string]$ServerUser = "your_ssh_username",
    [string]$ServerHost = "yoga.enginerds.in",
    [string]$ServerPath = "/home/username/public_html",
    [int]$SSHPort = 22
)

Write-Host "⚡ Quick Update Deployment" -ForegroundColor Cyan
Write-Host "=========================" -ForegroundColor Cyan
Write-Host ""

# Build assets
Write-Host "🏗️  Building frontend assets..." -ForegroundColor Blue
npm run build

# Upload only changed files
Write-Host "📤 Uploading files..." -ForegroundColor Blue

# Upload app directory (your controllers, models, etc.)
Write-Host "Uploading app directory..." -ForegroundColor Yellow
scp -P $SSHPort -r "app\*" "$ServerUser@$ServerHost`:$ServerPath/app/"

# Upload routes
Write-Host "Uploading routes..." -ForegroundColor Yellow
scp -P $SSHPort -r "routes\*" "$ServerUser@$ServerHost`:$ServerPath/routes/"

# Upload config
Write-Host "Uploading config..." -ForegroundColor Yellow
scp -P $SSHPort -r "config\*" "$ServerUser@$ServerHost`:$ServerPath/config/"

# Upload public assets
Write-Host "Uploading public assets..." -ForegroundColor Yellow
scp -P $SSHPort -r "public\build" "$ServerUser@$ServerHost`:$ServerPath/public/"

# Upload database migrations
Write-Host "Uploading migrations..." -ForegroundColor Yellow
scp -P $SSHPort -r "database\migrations\*" "$ServerUser@$ServerHost`:$ServerPath/database/migrations/"

# Run update commands on server
Write-Host "⚙️  Running update commands..." -ForegroundColor Blue

$updateCommands = @"
cd $ServerPath
echo '🗄️  Running migrations...'
php artisan migrate --force

echo '🧹 Clearing caches...'
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo '📝 Rebuilding caches...'
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo '✅ Update completed!'
"@

ssh -p $SSHPort "$ServerUser@$ServerHost" $updateCommands

Write-Host ""
Write-Host "✅ Quick update completed!" -ForegroundColor Green
Write-Host ""
Write-Host "🧪 Test your changes at: https://yoga.enginerds.in" -ForegroundColor Cyan
