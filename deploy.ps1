# YTWP Hostinger Deployment Script for Windows PowerShell
# Run this script from your project directory

Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "YTWP Hostinger Deployment Script" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""

# Configuration
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SSH_USER = "u757590993"
$PROJECT_NAME = "ytwp"
$SUBDOMAIN = "app.yogatimewithprachi.com"

Write-Host "Server: $SSH_HOST" -ForegroundColor Yellow
Write-Host "Port: $SSH_PORT" -ForegroundColor Yellow
Write-Host "User: $SSH_USER" -ForegroundColor Yellow
Write-Host "Subdomain: $SUBDOMAIN" -ForegroundColor Yellow
Write-Host ""

# Check if we're in the right directory
if (!(Test-Path "composer.json")) {
    Write-Host "ERROR: Please run this script from the YTWP project root directory" -ForegroundColor Red
    exit 1
}

Write-Host "Step 1: Testing SSH Connection..." -ForegroundColor Green
Write-Host "You will be prompted for your SSH password" -ForegroundColor Yellow
Write-Host ""

$sshTest = "echo 'SSH Connection Successful!' && pwd"
ssh -p $SSH_PORT "$SSH_USER@$SSH_HOST" $sshTest

if ($LASTEXITCODE -ne 0) {
    Write-Host "ERROR: SSH connection failed. Please check your password and try again." -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 2: Checking server environment..." -ForegroundColor Green
$envCheck = "php -v | head -n 1; composer --version | head -n 1"
ssh -p $SSH_PORT "$SSH_USER@$SSH_HOST" $envCheck

Write-Host ""
Write-Host "Step 3: Finding subdomain directory..." -ForegroundColor Green
$findPath = "if [ -d ~/domains/$SUBDOMAIN/public_html ]; then echo ~/domains/$SUBDOMAIN/public_html; elif [ -d ~/public_html ]; then echo ~/public_html; else echo ~; fi"
$REMOTE_PATH = ssh -p $SSH_PORT "$SSH_USER@$SSH_HOST" $findPath
$REMOTE_PATH = $REMOTE_PATH.Trim()

Write-Host "Remote path: $REMOTE_PATH" -ForegroundColor Yellow

Write-Host ""
Write-Host "Step 4: Creating project directory..." -ForegroundColor Green
$mkdirCmd = "mkdir -p $REMOTE_PATH/$PROJECT_NAME; cd $REMOTE_PATH/$PROJECT_NAME; pwd"
ssh -p $SSH_PORT "$SSH_USER@$SSH_HOST" $mkdirCmd

Write-Host ""
Write-Host "Step 5: Uploading project files..." -ForegroundColor Green
Write-Host "This may take several minutes..." -ForegroundColor Yellow
Write-Host ""

# Create list of files to upload (excluding large directories)
Write-Host "Preparing files..." -ForegroundColor Cyan

# Use tar to create archive excluding unnecessary files
$tarFile = "ytwp-deploy.tar.gz"
Write-Host "Creating deployment archive..." -ForegroundColor Cyan

tar -czf $tarFile `
    --exclude='node_modules' `
    --exclude='vendor' `
    --exclude='.git' `
    --exclude='tests' `
    --exclude='.env' `
    --exclude='storage/logs/*' `
    --exclude='storage/framework/cache/*' `
    --exclude='storage/framework/sessions/*' `
    --exclude='storage/framework/views/*' `
    .

if (Test-Path $tarFile) {
    Write-Host "Uploading archive to server..." -ForegroundColor Cyan
    scp -P $SSH_PORT $tarFile "$SSH_USER@${SSH_HOST}:$REMOTE_PATH/$PROJECT_NAME/"
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "Extracting files on server..." -ForegroundColor Cyan
        $extractCmd = "cd $REMOTE_PATH/$PROJECT_NAME; tar -xzf $tarFile; rm $tarFile"
        ssh -p $SSH_PORT "$SSH_USER@$SSH_HOST" $extractCmd
        
        # Remove local tar file
        Remove-Item $tarFile
        
        Write-Host "✓ Files uploaded successfully!" -ForegroundColor Green
    }
    else {
        Write-Host "✗ File upload failed!" -ForegroundColor Red
        Remove-Item $tarFile
        exit 1
    }
}
else {
    Write-Host "✗ Failed to create deployment archive!" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 6: Installing Composer dependencies..." -ForegroundColor Green
$composerCmd = "cd $REMOTE_PATH/$PROJECT_NAME; composer install --optimize-autoloader --no-dev --no-interaction"
ssh -p $SSH_PORT "$SSH_USER@$SSH_HOST" $composerCmd

Write-Host ""
Write-Host "Step 7: Setting up environment file..." -ForegroundColor Green
$envCmd = "cd $REMOTE_PATH/$PROJECT_NAME; cp .env.example .env"
ssh -p $SSH_PORT "$SSH_USER@$SSH_HOST" $envCmd

Write-Host ""
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "DEPLOYMENT PROGRESS: 60% Complete" -ForegroundColor Yellow
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "✓ Files uploaded to: $REMOTE_PATH/$PROJECT_NAME" -ForegroundColor Green
Write-Host "✓ Dependencies installed" -ForegroundColor Green
Write-Host "✓ Environment file created" -ForegroundColor Green
Write-Host ""
Write-Host "NEXT STEPS (Manual Configuration Required):" -ForegroundColor Yellow
Write-Host ""
Write-Host "1. SSH into your server:" -ForegroundColor White
Write-Host "   ssh -p $SSH_PORT $SSH_USER@$SSH_HOST" -ForegroundColor Gray
Write-Host ""
Write-Host "2. Navigate to project:" -ForegroundColor White
Write-Host "   cd $REMOTE_PATH/$PROJECT_NAME" -ForegroundColor Gray
Write-Host ""
Write-Host "3. Edit .env file with your database and API credentials:" -ForegroundColor White
Write-Host "   nano .env" -ForegroundColor Gray
Write-Host ""
Write-Host "4. Generate application key:" -ForegroundColor White
Write-Host "   php artisan key:generate" -ForegroundColor Gray
Write-Host ""
Write-Host "5. Run database migrations:" -ForegroundColor White
Write-Host "   php artisan migrate --force" -ForegroundColor Gray
Write-Host ""
Write-Host "6. Build assets:" -ForegroundColor White
Write-Host "   npm install && npm run build" -ForegroundColor Gray
Write-Host ""
Write-Host "7. Create storage symlink:" -ForegroundColor White
Write-Host "   php artisan storage:link" -ForegroundColor Gray
Write-Host ""
Write-Host "8. Set permissions:" -ForegroundColor White
Write-Host "   chmod -R 775 storage bootstrap/cache" -ForegroundColor Gray
Write-Host ""
Write-Host "9. Optimize application:" -ForegroundColor White
Write-Host "   php artisan config:cache" -ForegroundColor Gray
Write-Host "   php artisan route:cache" -ForegroundColor Gray
Write-Host "   php artisan view:cache" -ForegroundColor Gray
Write-Host ""
Write-Host "10. Configure document root in Hostinger Control Panel:" -ForegroundColor White
Write-Host "    Set to: $REMOTE_PATH/$PROJECT_NAME/public" -ForegroundColor Gray
Write-Host ""
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "Deployment script completed!" -ForegroundColor Green
Write-Host "=========================================" -ForegroundColor Cyan
