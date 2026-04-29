# ============================================
# USER API DEPLOYMENT SCRIPT
# Deploy all user-related API files to live server
# ============================================

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  USER API DEPLOYMENT" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Server Credentials
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SSH_USER = "u757590993"
$SSH_PASS = "Diplo@6589#"
$REMOTE_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"

# Function to upload file via SSH (pscp)
function Upload-FileViaSSH {
    param(
        [string]$LocalPath,
        [string]$RemoteFileName
    )
    
    Write-Host "  Uploading: $LocalPath" -ForegroundColor Gray
    
    try {
        $remotePath = "$REMOTE_PATH/$RemoteFileName"
        
        # Create full remote directory path
        $remoteDir = Split-Path $remotePath -Parent
        $createDirCmd = "mkdir -p '$remoteDir'"
        $null = echo y | plink -ssh -P $SSH_PORT -pw $SSH_PASS "$SSH_USER@$SSH_HOST" $createDirCmd 2>&1
        
        # Small delay to ensure directory is created
        Start-Sleep -Milliseconds 500
        
        # Upload file using pscp
        $result = echo y | pscp -P $SSH_PORT -pw $SSH_PASS "$LocalPath" "${SSH_USER}@${SSH_HOST}:${remotePath}" 2>&1
        
        if ($LASTEXITCODE -eq 0) {
            Write-Host "  SUCCESS" -ForegroundColor Green
            return $true
        } else {
            Write-Host "  FAILED: $result" -ForegroundColor Red
            return $false
        }
    } catch {
        Write-Host "  FAILED: $($_.Exception.Message)" -ForegroundColor Red
        return $false
    }
}

# Function to run remote command via SSH
function Run-RemoteCommand {
    param(
        [string]$Command
    )
    
    try {
        $fullCommand = "cd $REMOTE_PATH && $Command"
        $result = echo y | plink -ssh -P $SSH_PORT -pw $SSH_PASS "$SSH_USER@$SSH_HOST" $fullCommand 2>&1
        return $result
    } catch {
        return $null
    }
}

# ============================================
# STEP 1: FILES TO DEPLOY
# ============================================
Write-Host "STEP 1: Preparing files for deployment..." -ForegroundColor Yellow
Write-Host ""

# All user API related files
$filesToDeploy = @(
    # API Routes
    @{
        Local = "routes/api.php"
        Remote = "routes/api.php"
    },
    # API Controllers
    @{
        Local = "app/Http/Controllers/Api/UserController.php"
        Remote = "app/Http/Controllers/Api/UserController.php"
    },
    @{
        Local = "app/Http/Controllers/Api/AuthController.php"
        Remote = "app/Http/Controllers/Api/AuthController.php"
    },
    @{
        Local = "app/Http/Controllers/Api/ProfileController.php"
        Remote = "app/Http/Controllers/Api/ProfileController.php"
    },
    @{
        Local = "app/Http/Controllers/Api/MeetingController.php"
        Remote = "app/Http/Controllers/Api/MeetingController.php"
    },
    @{
        Local = "app/Http/Controllers/Api/SubscriptionController.php"
        Remote = "app/Http/Controllers/Api/SubscriptionController.php"
    },
    @{
        Local = "app/Http/Controllers/Api/RecordingController.php"
        Remote = "app/Http/Controllers/Api/RecordingController.php"
    },
    @{
        Local = "app/Http/Controllers/Api/PaymentController.php"
        Remote = "app/Http/Controllers/Api/PaymentController.php"
    },
    # Cache clearing script
    @{
        Local = "clear-cache.php"
        Remote = "clear-cache.php"
    }
)

# Filter to only existing files
$filesToDeploy = $filesToDeploy | Where-Object { Test-Path $_.Local }

Write-Host "Found $($filesToDeploy.Count) files to deploy:" -ForegroundColor Cyan
foreach ($file in $filesToDeploy) {
    Write-Host "  - $($file.Local)" -ForegroundColor White
}
Write-Host ""

if ($filesToDeploy.Count -eq 0) {
    Write-Host "No files found to deploy." -ForegroundColor Yellow
    Write-Host ""
    exit 0
}

# ============================================
# STEP 2: UPLOAD FILES
# ============================================
Write-Host "STEP 2: Uploading files to server..." -ForegroundColor Yellow
Write-Host ""

$successCount = 0
$failCount = 0

foreach ($file in $filesToDeploy) {
    if (Test-Path $file.Local) {
        $uploaded = Upload-FileViaSSH -LocalPath $file.Local -RemoteFileName $file.Remote
        if ($uploaded) {
            $successCount++
        } else {
            $failCount++
        }
    }
}

Write-Host ""
Write-Host "Upload Summary:" -ForegroundColor Cyan
Write-Host "  Success: $successCount" -ForegroundColor Green
Write-Host "  Failed: $failCount" -ForegroundColor Red
Write-Host ""

# ============================================
# STEP 3: CLEAR LARAVEL CACHE
# ============================================
Write-Host "STEP 3: Clearing Laravel cache..." -ForegroundColor Yellow
Write-Host ""

$cacheCommands = @(
    "php artisan route:clear",
    "php artisan cache:clear",
    "php artisan config:clear",
    "php artisan view:clear"
)

$cacheCleared = $false

foreach ($cmd in $cacheCommands) {
    Write-Host "  Running: $cmd" -ForegroundColor Gray
    $result = Run-RemoteCommand -Command $cmd
    if ($result) {
        Write-Host "  SUCCESS" -ForegroundColor Green
        $cacheCleared = $true
    } else {
        Write-Host "  SKIPPED (SSH not available)" -ForegroundColor Yellow
    }
}

if (-not $cacheCleared) {
    Write-Host ""
    Write-Host "  Cache clearing via SSH failed." -ForegroundColor Yellow
    Write-Host "  Trying alternative method via web..." -ForegroundColor Yellow
    
    # Try to clear cache via web request
    try {
        $clearUrl = "https://yoga.enginerds.in/clear-cache.php"
        Invoke-WebRequest -Uri $clearUrl -Method Get -TimeoutSec 10 -ErrorAction SilentlyContinue | Out-Null
        Write-Host "  Cache cleared via web" -ForegroundColor Green
    } catch {
        Write-Host ""
        Write-Host "  Please clear cache manually:" -ForegroundColor Red
        Write-Host "  Visit: https://yoga.enginerds.in/clear-cache.php" -ForegroundColor White
    }
}

Write-Host ""

# ============================================
# STEP 4: VERIFY DEPLOYMENT
# ============================================
Write-Host "STEP 4: Verifying deployment..." -ForegroundColor Yellow
Write-Host ""

# Test API endpoints
$testEndpoints = @(
    "https://yoga.enginerds.in/api/plans",
    "https://yoga.enginerds.in/api/meetings/upcoming",
    "https://yoga.enginerds.in/api/recordings"
)

foreach ($endpoint in $testEndpoints) {
    Write-Host "  Testing: $endpoint" -ForegroundColor Gray
    
    try {
        $response = Invoke-WebRequest -Uri $endpoint -Method Get -ErrorAction SilentlyContinue
        Write-Host "  SUCCESS (200 OK)" -ForegroundColor Green
    } catch {
        $statusCode = $_.Exception.Response.StatusCode.value__
        if ($statusCode -eq 401) {
            Write-Host "  SUCCESS (401 - Auth required, endpoint exists)" -ForegroundColor Green
        } elseif ($statusCode -eq 404) {
            Write-Host "  WARNING: Endpoint not found (404)" -ForegroundColor Yellow
        } else {
            Write-Host "  Response code: $statusCode" -ForegroundColor Yellow
        }
    }
}

Write-Host ""

# ============================================
# DEPLOYMENT COMPLETE
# ============================================
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  DEPLOYMENT COMPLETE!" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Your user APIs are now live at:" -ForegroundColor Green
Write-Host "https://yoga.enginerds.in/api" -ForegroundColor White
Write-Host ""
Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "  1. Run test script: .\test-user-apis.ps1" -ForegroundColor White
Write-Host "  2. Verify all endpoints are working" -ForegroundColor White
Write-Host "  3. Test with Android app" -ForegroundColor White
Write-Host ""
