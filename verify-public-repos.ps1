#!/usr/bin/env pwsh
# Script to verify public repositories don't contain sensitive data

Write-Host "`n╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "║        VERIFY PUBLIC REPOSITORIES SECURITY                ║" -ForegroundColor Yellow
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

$webPublicRepo = "https://github.com/pawan-fullstackdev/YTWE_pubic"
$androidPublicRepo = "https://github.com/pawan-fullstackdev/YTWE_APP_Public"

Write-Host "This script will check your public repositories for:" -ForegroundColor Yellow
Write-Host "  ❌ Exposed credentials" -ForegroundColor White
Write-Host "  ❌ API keys and secrets" -ForegroundColor White
Write-Host "  ❌ Deployment scripts" -ForegroundColor White
Write-Host "  ❌ Server information" -ForegroundColor White
Write-Host "`n"

$issues = @()

# ============================================
# Check Web App Public Repository
# ============================================

Write-Host "════════════════════════════════════════════════════════════" -ForegroundColor Cyan
Write-Host "Checking Web App Public Repository..." -ForegroundColor Yellow
Write-Host "════════════════════════════════════════════════════════════`n" -ForegroundColor Cyan

Write-Host "Repository: $webPublicRepo`n" -ForegroundColor Cyan

# Clone to temp directory
$tempWebDir = Join-Path $env:TEMP "ytwe-public-verify"
if (Test-Path $tempWebDir) {
    Remove-Item -Recurse -Force $tempWebDir
}

Write-Host "Cloning repository..." -ForegroundColor Gray
git clone $webPublicRepo $tempWebDir 2>&1 | Out-Null

if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Failed to clone repository. Make sure it exists and is accessible.`n" -ForegroundColor Red
    exit 1
}

Set-Location $tempWebDir

Write-Host "✓ Repository cloned`n" -ForegroundColor Green

# Check for sensitive files
Write-Host "Checking for sensitive files..." -ForegroundColor Yellow

$sensitiveFiles = @(
    ".env",
    ".env.production",
    ".env.backup",
    "SERVER_CREDENTIALS.md",
    "*.ps1",
    "*.sh",
    "deploy*.php",
    "*.keystore",
    "*.jks"
)

foreach ($pattern in $sensitiveFiles) {
    $found = Get-ChildItem -Recurse -Filter $pattern -ErrorAction SilentlyContinue
    if ($found) {
        foreach ($file in $found) {
            $issue = "❌ Found sensitive file: $($file.FullName)"
            Write-Host $issue -ForegroundColor Red
            $issues += $issue
        }
    }
}

# Check for hardcoded credentials
Write-Host "`nSearching for hardcoded credentials..." -ForegroundColor Yellow

$credentialPatterns = @{
    "Database Password" = "DB_PASSWORD\s*=\s*['\"]?(?!your_|password|secret|null)[a-zA-Z0-9@#$%^&*()_+=-]{8,}"
    "API Keys" = "(api_key|apikey|api-key)\s*[:=]\s*['\"]?[a-zA-Z0-9]{20,}"
    "Zoom Credentials" = "ZOOM_(CLIENT_ID|CLIENT_SECRET|ACCOUNT_ID)\s*=\s*['\"]?(?!your_)[a-zA-Z0-9_-]{10,}"
    "Razorpay Keys" = "RAZORPAY_(KEY|SECRET)\s*=\s*['\"]?(?!your_|test_)[a-zA-Z0-9]{10,}"
    "Server IP" = "\b\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}\b"
    "Email Password" = "MAIL_PASSWORD\s*=\s*['\"]?(?!your_|password|null)[a-zA-Z0-9@#$%^&*()_+=-]{8,}"
}

foreach ($patternName in $credentialPatterns.Keys) {
    $pattern = $credentialPatterns[$patternName]
    
    $results = Get-ChildItem -Recurse -Include *.php,*.js,*.dart,*.env*,*.md,*.txt -ErrorAction SilentlyContinue | 
        Select-String -Pattern $pattern -ErrorAction SilentlyContinue
    
    if ($results) {
        foreach ($result in $results) {
            # Exclude .env.example and comments
            if ($result.Path -notlike "*.env.example" -and $result.Line -notmatch "^\s*#" -and $result.Line -notmatch "^\s*//") {
                $issue = "⚠️  Possible $patternName in: $($result.Path):$($result.LineNumber)"
                Write-Host $issue -ForegroundColor Yellow
                $issues += $issue
            }
        }
    }
}

# Check for deployment scripts
Write-Host "`nChecking for deployment scripts..." -ForegroundColor Yellow

$deploymentScripts = Get-ChildItem -Recurse -Include *.ps1,*.sh,deploy*.php -ErrorAction SilentlyContinue
if ($deploymentScripts) {
    foreach ($script in $deploymentScripts) {
        $issue = "❌ Found deployment script: $($script.FullName)"
        Write-Host $issue -ForegroundColor Red
        $issues += $issue
    }
} else {
    Write-Host "✓ No deployment scripts found" -ForegroundColor Green
}

# Check .env.example
Write-Host "`nVerifying .env.example..." -ForegroundColor Yellow
$envExample = Get-ChildItem -Recurse -Filter ".env.example" -ErrorAction SilentlyContinue | Select-Object -First 1

if ($envExample) {
    Write-Host "✓ .env.example found" -ForegroundColor Green
    
    $content = Get-Content $envExample.FullName -Raw
    
    # Check for real values in .env.example
    if ($content -match "DB_PASSWORD=(?!your_|password|secret|null|\s*$)[a-zA-Z0-9@#$%^&*()_+=-]{8,}") {
        $issue = "❌ .env.example contains real database password"
        Write-Host $issue -ForegroundColor Red
        $issues += $issue
    }
    
    if ($content -match "145\.79\.209\.199") {
        $issue = "❌ .env.example contains real server IP"
        Write-Host $issue -ForegroundColor Red
        $issues += $issue
    }
} else {
    Write-Host "⚠️  .env.example not found" -ForegroundColor Yellow
}

Set-Location $env:TEMP
Remove-Item -Recurse -Force $tempWebDir

# ============================================
# Check Android App Public Repository
# ============================================

Write-Host "`n════════════════════════════════════════════════════════════" -ForegroundColor Cyan
Write-Host "Checking Android App Public Repository..." -ForegroundColor Yellow
Write-Host "════════════════════════════════════════════════════════════`n" -ForegroundColor Cyan

Write-Host "Repository: $androidPublicRepo`n" -ForegroundColor Cyan

$tempAndroidDir = Join-Path $env:TEMP "ytwe-app-public-verify"
if (Test-Path $tempAndroidDir) {
    Remove-Item -Recurse -Force $tempAndroidDir
}

Write-Host "Cloning repository..." -ForegroundColor Gray
git clone $androidPublicRepo $tempAndroidDir 2>&1 | Out-Null

if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Failed to clone repository. Make sure it exists and is accessible.`n" -ForegroundColor Red
    exit 1
}

Set-Location $tempAndroidDir

Write-Host "✓ Repository cloned`n" -ForegroundColor Green

# Check for Android sensitive files
Write-Host "Checking for sensitive Android files..." -ForegroundColor Yellow

$androidSensitiveFiles = @(
    "*.keystore",
    "*.jks",
    "key.properties",
    "google-services.json",
    "GoogleService-Info.plist",
    "firebase_options.dart"
)

foreach ($pattern in $androidSensitiveFiles) {
    $found = Get-ChildItem -Recurse -Filter $pattern -ErrorAction SilentlyContinue
    if ($found) {
        foreach ($file in $found) {
            $issue = "❌ Found sensitive Android file: $($file.FullName)"
            Write-Host $issue -ForegroundColor Red
            $issues += $issue
        }
    }
}

# Check for hardcoded API URLs with credentials
Write-Host "`nChecking for hardcoded credentials in code..." -ForegroundColor Yellow

$dartFiles = Get-ChildItem -Recurse -Filter "*.dart" -ErrorAction SilentlyContinue
foreach ($file in $dartFiles) {
    $content = Get-Content $file.FullName -Raw
    
    # Check for hardcoded tokens
    if ($content -match "Bearer\s+[a-zA-Z0-9_-]{20,}") {
        $issue = "⚠️  Possible hardcoded token in: $($file.FullName)"
        Write-Host $issue -ForegroundColor Yellow
        $issues += $issue
    }
    
    # Check for API keys
    if ($content -match "(apiKey|api_key)\s*[:=]\s*['\"][a-zA-Z0-9]{20,}['\"]") {
        $issue = "⚠️  Possible API key in: $($file.FullName)"
        Write-Host $issue -ForegroundColor Yellow
        $issues += $issue
    }
}

Write-Host "✓ Android app check complete" -ForegroundColor Green

Set-Location $env:TEMP
Remove-Item -Recurse -Force $tempAndroidDir

# ============================================
# SUMMARY
# ============================================

Write-Host "`n╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "║                    VERIFICATION RESULTS                    ║" -ForegroundColor Yellow
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

if ($issues.Count -eq 0) {
    Write-Host "✅ NO SECURITY ISSUES FOUND!" -ForegroundColor Green
    Write-Host "`nYour public repositories are safe to share.`n" -ForegroundColor White
} else {
    Write-Host "⚠️  FOUND $($issues.Count) POTENTIAL ISSUES:`n" -ForegroundColor Red
    
    foreach ($issue in $issues) {
        Write-Host $issue
    }
    
    Write-Host "`n❌ CRITICAL: Fix these issues before making repositories public!" -ForegroundColor Red
    Write-Host "`nRecommended actions:" -ForegroundColor Yellow
    Write-Host "  1. Remove sensitive files from repositories" -ForegroundColor White
    Write-Host "  2. Change any exposed credentials immediately" -ForegroundColor White
    Write-Host "  3. Update .gitignore to prevent future exposure" -ForegroundColor White
    Write-Host "  4. Force push cleaned version" -ForegroundColor White
    Write-Host "  5. Run this verification script again`n" -ForegroundColor White
}

Write-Host "════════════════════════════════════════════════════════════`n" -ForegroundColor Cyan
