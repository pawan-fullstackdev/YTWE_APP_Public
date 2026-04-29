# Auto Deploy Script - Finds PHP automatically

Write-Host "Deploying to Live Server..." -ForegroundColor Cyan
Write-Host ""

# Try to find PHP in Laragon
$phpPaths = @(
    "C:\laragon\bin\php\php-8.2.4-Win32-vs16-x64\php.exe",
    "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64\php.exe",
    "C:\laragon\bin\php\php-8.0.30-Win32-vs16-x64\php.exe",
    "C:\laragon\bin\php\php-7.4.33-Win32-vs16-x64\php.exe"
)

$phpPath = $null
foreach ($path in $phpPaths) {
    if (Test-Path $path) {
        $phpPath = $path
        Write-Host "Found PHP at: $phpPath" -ForegroundColor Green
        break
    }
}

if (-not $phpPath) {
    # Try to find any PHP in Laragon
    $phpDir = "C:\laragon\bin\php"
    if (Test-Path $phpDir) {
        $phpFolders = Get-ChildItem $phpDir -Directory
        if ($phpFolders.Count -gt 0) {
            $phpPath = Join-Path $phpFolders[0].FullName "php.exe"
            Write-Host "Found PHP at: $phpPath" -ForegroundColor Green
        }
    }
}

if (-not $phpPath) {
    Write-Host "ERROR: PHP not found!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please install PHP or update the path manually" -ForegroundColor Yellow
    exit 1
}

Write-Host ""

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
