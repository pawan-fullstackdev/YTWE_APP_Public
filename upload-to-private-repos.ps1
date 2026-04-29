#!/usr/bin/env pwsh
# Script to upload EVERYTHING to private repositories

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "  UPLOAD TO PRIVATE REPOSITORIES" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

$currentDir = Get-Location

# Repository URLs
$webPrivateRepo = "https://github.com/pawan-fullstackdev/YTWE.git"
$androidPrivateRepo = "https://github.com/pawan-fullstackdev/YTWE_APP.git"

Write-Host "This script will upload:" -ForegroundColor Yellow
Write-Host "  1. Web App (Laravel) → Private Repository" -ForegroundColor White
Write-Host "  2. Android App (Flutter) → Private Repository" -ForegroundColor White
Write-Host "`nBoth will include ALL files (credentials, deployment scripts, etc.)`n" -ForegroundColor White

$confirm = Read-Host "Continue? (y/n)"
if ($confirm -ne "y" -and $confirm -ne "Y") {
    Write-Host "Aborted." -ForegroundColor Red
    exit 1
}

Write-Host "`n" -ForegroundColor White

# ============================================
# PART 1: Upload Web App to Private Repository
# ============================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PART 1: Web App → Private Repository" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

# Check if we're already in a git repo
$isGitRepo = Test-Path ".git"

if ($isGitRepo) {
    Write-Host "✓ Git repository detected" -ForegroundColor Green
    
    # Check current remotes
    Write-Host "`nCurrent remotes:" -ForegroundColor Yellow
    git remote -v
    
    Write-Host "`nChecking if 'private' remote exists..." -ForegroundColor Yellow
    $privateRemoteExists = git remote | Select-String -Pattern "^private$"
    
    if ($privateRemoteExists) {
        Write-Host "✓ 'private' remote already exists" -ForegroundColor Green
        Write-Host "Updating remote URL..." -ForegroundColor Yellow
        git remote set-url private $webPrivateRepo
    } else {
        Write-Host "Adding 'private' remote..." -ForegroundColor Yellow
        git remote add private $webPrivateRepo
    }
} else {
    Write-Host "Initializing git repository..." -ForegroundColor Yellow
    git init
    git remote add private $webPrivateRepo
}

Write-Host "`nStaging all files (including sensitive data)..." -ForegroundColor Yellow
git add .

Write-Host "`nCreating commit..." -ForegroundColor Yellow
$timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
git commit -m "Complete web app upload - $timestamp

Includes:
- Laravel application code
- Deployment scripts
- Configuration files
- Environment files
- Test scripts
- All dependencies
"

Write-Host "`nPushing to private repository..." -ForegroundColor Yellow
Write-Host "Repository: $webPrivateRepo" -ForegroundColor Cyan

git branch -M main
git push -u private main --force

if ($LASTEXITCODE -eq 0) {
    Write-Host "`n✅ Web App uploaded to private repository successfully!" -ForegroundColor Green
    Write-Host "   URL: $webPrivateRepo" -ForegroundColor Cyan
} else {
    Write-Host "`n❌ Failed to push to private repository" -ForegroundColor Red
    Write-Host "   Please check your credentials and try again" -ForegroundColor Yellow
    exit 1
}

# ============================================
# PART 2: Upload Android App to Private Repository
# ============================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "PART 2: Android App → Private Repository" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

$androidDir = Join-Path $currentDir "yoga_studio_app"

if (-not (Test-Path $androidDir)) {
    Write-Host "❌ Android app directory not found: $androidDir" -ForegroundColor Red
    exit 1
}

Write-Host "Navigating to Android app directory..." -ForegroundColor Yellow
Set-Location $androidDir

# Check if it's a git repo
$isAndroidGitRepo = Test-Path ".git"

if ($isAndroidGitRepo) {
    Write-Host "✓ Git repository detected in Android app" -ForegroundColor Green
    
    # Check current remotes
    Write-Host "`nCurrent remotes:" -ForegroundColor Yellow
    git remote -v
    
    Write-Host "`nChecking if 'private' remote exists..." -ForegroundColor Yellow
    $privateRemoteExists = git remote | Select-String -Pattern "^private$"
    
    if ($privateRemoteExists) {
        Write-Host "✓ 'private' remote already exists" -ForegroundColor Green
        Write-Host "Updating remote URL..." -ForegroundColor Yellow
        git remote set-url private $androidPrivateRepo
    } else {
        Write-Host "Adding 'private' remote..." -ForegroundColor Yellow
        git remote add private $androidPrivateRepo
    }
} else {
    Write-Host "Initializing git repository..." -ForegroundColor Yellow
    git init
    git remote add private $androidPrivateRepo
}

Write-Host "`nStaging all files (including sensitive data)..." -ForegroundColor Yellow
git add .

Write-Host "`nCreating commit..." -ForegroundColor Yellow
$timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"
git commit -m "Complete Android app upload - $timestamp

Includes:
- Flutter application code
- Configuration files
- API keys and secrets
- Build configurations
- All dependencies
"

Write-Host "`nPushing to private repository..." -ForegroundColor Yellow
Write-Host "Repository: $androidPrivateRepo" -ForegroundColor Cyan

git branch -M main
git push -u private main --force

if ($LASTEXITCODE -eq 0) {
    Write-Host "`n✅ Android App uploaded to private repository successfully!" -ForegroundColor Green
    Write-Host "   URL: $androidPrivateRepo" -ForegroundColor Cyan
} else {
    Write-Host "`n❌ Failed to push to private repository" -ForegroundColor Red
    Write-Host "   Please check your credentials and try again" -ForegroundColor Yellow
    Set-Location $currentDir
    exit 1
}

# Return to original directory
Set-Location $currentDir

# ============================================
# SUMMARY
# ============================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "           UPLOAD COMPLETE!" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

Write-Host "✅ Web App (Private):" -ForegroundColor Green
Write-Host "   $webPrivateRepo`n" -ForegroundColor Cyan

Write-Host "✅ Android App (Private):" -ForegroundColor Green
Write-Host "   $androidPrivateRepo`n" -ForegroundColor Cyan

Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "  1. Run: .\upload-to-public-repos.ps1" -ForegroundColor White
Write-Host "     (This will upload clean code to public repositories)" -ForegroundColor Gray
Write-Host "`n  2. Verify on GitHub:" -ForegroundColor White
Write-Host "     - Check that all files are uploaded" -ForegroundColor Gray
Write-Host "     - Verify private repositories are set to Private" -ForegroundColor Gray
Write-Host "`n"
