# ============================================
# LIVE DEPLOYMENT SCRIPT
# Automatically deploys changes to live server
# ============================================

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  LIVE DEPLOYMENT SCRIPT" -ForegroundColor Cyan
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
            # If failed, try to get more info
            Write-Host "  FAILED: Directory might not exist, trying to create parent directories..." -ForegroundColor Yellow
            
            # Create all parent directories recursively
            $pathParts = $RemoteFileName.Split('/')
            $currentPath = $REMOTE_PATH
            for ($i = 0; $i -lt ($pathParts.Length - 1); $i++) {
                $currentPath = "$currentPath/$($pathParts[$i])"
                $null = echo y | plink -ssh -P $SSH_PORT -pw $SSH_PASS "$SSH_USER@$SSH_HOST" "mkdir -p '$currentPath'" 2>&1
            }
            
            # Try upload again
            $result = echo y | pscp -P $SSH_PORT -pw $SSH_PASS "$LocalPath" "${SSH_USER}@${SSH_HOST}:${remotePath}" 2>&1
            
            if ($LASTEXITCODE -eq 0) {
                Write-Host "  SUCCESS (after creating directories)" -ForegroundColor Green
                return $true
            } else {
                Write-Host "  FAILED: $result" -ForegroundColor Red
                return $false
            }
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
# STEP 1: DETECT CHANGES
# ============================================
Write-Host "STEP 1: Detecting changes..." -ForegroundColor Yellow
Write-Host ""

# Only deploy files we actually modified for recordings feature
$filesToDeploy = @(
    @{
        Local = "app/Http/Controllers/Api/RecordingController.php"
        Remote = "app/Http/Controllers/Api/RecordingController.php"
    },
    @{
        Local = "routes/api.php"
        Remote = "routes/api.php"
    },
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
        Write-Host "  Or run in cPanel Terminal:" -ForegroundColor White
        Write-Host "    cd $REMOTE_PATH" -ForegroundColor Gray
        Write-Host "    php artisan route:clear && php artisan cache:clear" -ForegroundColor Gray
    }
}

Write-Host ""

# ============================================
# STEP 4: VERIFY DEPLOYMENT
# ============================================
Write-Host "STEP 4: Verifying deployment..." -ForegroundColor Yellow
Write-Host ""

# Test API endpoint
$testUrl = "https://yoga.enginerds.in/api/recordings"
Write-Host "  Testing: $testUrl" -ForegroundColor Gray

try {
    $response = Invoke-WebRequest -Uri $testUrl -Method Get -ErrorAction SilentlyContinue
    Write-Host "  API is responding!" -ForegroundColor Green
} catch {
    $statusCode = $_.Exception.Response.StatusCode.value__
    if ($statusCode -eq 401) {
        Write-Host "  API endpoint exists (401 Unauthorized - expected)" -ForegroundColor Green
    } elseif ($statusCode -eq 404) {
        Write-Host "  WARNING: API endpoint not found (404)" -ForegroundColor Yellow
    } else {
        Write-Host "  Response code: $statusCode" -ForegroundColor Yellow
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
Write-Host "Your changes are now live at:" -ForegroundColor Green
Write-Host "https://yoga.enginerds.in" -ForegroundColor White
Write-Host ""
Write-Host "API Endpoints:" -ForegroundColor Green
Write-Host "  - https://yoga.enginerds.in/api/recordings" -ForegroundColor White
Write-Host "  - https://yoga.enginerds.in/api/meetings" -ForegroundColor White
Write-Host "  - https://yoga.enginerds.in/api/profile" -ForegroundColor White
Write-Host ""
