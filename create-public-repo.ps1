#!/usr/bin/env pwsh
# Script to create a clean public repository without sensitive files

param(
    [string]$SourceDir = ".",
    [string]$TargetDir = "..\ytwe-public"
)

Write-Host "🚀 Creating Public Repository" -ForegroundColor Cyan
Write-Host "================================" -ForegroundColor Cyan
Write-Host ""

# Create target directory
if (Test-Path $TargetDir) {
    Write-Host "⚠️  Target directory already exists: $TargetDir" -ForegroundColor Yellow
    $response = Read-Host "Do you want to delete it and start fresh? (y/n)"
    if ($response -eq "y" -or $response -eq "Y") {
        Write-Host "Removing existing directory..." -ForegroundColor Yellow
        Remove-Item -Recurse -Force $TargetDir
    } else {
        Write-Host "Aborted." -ForegroundColor Red
        exit 1
    }
}

Write-Host "Creating target directory: $TargetDir" -ForegroundColor Green
New-Item -ItemType Directory -Path $TargetDir | Out-Null

# Files and directories to EXCLUDE (security-sensitive)
$excludePatterns = @(
    "*.ps1",
    "*.sh",
    "deploy*.php",
    "test-*.ps1",
    "test_*.php",
    "check-*.ps1",
    "debug-*.ps1",
    "list-*.ps1",
    "verify-*.ps1",
    "quick-*.ps1",
    "simple-*.ps1",
    "upload-*.ps1",
    "configure-*.ps1",
    "build-*.ps1",
    "run-*.ps1",
    "clear-*.php",
    "*.tar.gz",
    "*.zip",
    "*.apk",
    "*.aab",
    ".env",
    ".env.production",
    ".env.backup",
    "SERVER_CREDENTIALS.md",
    "DEPLOYMENT*.md",
    "DEPLOYMENT*.txt",
    "DEPLOY*.md",
    "DEPLOY*.txt",
    "SETUP_CHECKLIST.txt",
    "POSTMAN*.json",
    "PUBLIC_*.md",
    "PUBLIC_*.txt",
    "create-public-repo.ps1",
    "anonymize_v2.php",
    "YTWE.png",
    ".git",
    "node_modules",
    "vendor",
    "storage/framework/sessions/*",
    "storage/logs/*",
    "public/storage",
    "deployment-package-*",
    "screens",
    "public/check-*.php",
    "public/fix-*.php",
    "public/run-*.php",
    "public/test-*.php",
    "*.backup",
    "*.original",
    "*.broken_backup"
)

# Directories to include
$includeDirs = @(
    "app",
    "bootstrap",
    "config",
    "database",
    "public",
    "resources",
    "routes",
    "storage",
    "tests",
    "yoga_studio_app"
)

# Root files to include
$includeRootFiles = @(
    ".editorconfig",
    ".env.example",
    ".gitattributes",
    "artisan",
    "composer.json",
    "composer.lock",
    "package.json",
    "package-lock.json",
    "phpunit.xml",
    "vite.config.js",
    "tailwind.config.js",
    "postcss.config.js"
)

Write-Host ""
Write-Host "📁 Copying application files..." -ForegroundColor Yellow
Write-Host ""

# Function to check if file should be excluded
function Should-Exclude {
    param($filePath)
    
    foreach ($pattern in $excludePatterns) {
        if ($filePath -like "*$pattern*") {
            return $true
        }
    }
    return $false
}

# Copy root files
Write-Host "Copying root configuration files..." -ForegroundColor Cyan
foreach ($file in $includeRootFiles) {
    $sourcePath = Join-Path $SourceDir $file
    if (Test-Path $sourcePath) {
        Copy-Item -Path $sourcePath -Destination $TargetDir -Force
        Write-Host "  ✓ $file" -ForegroundColor Green
    }
}

# Copy directories
foreach ($dir in $includeDirs) {
    $sourcePath = Join-Path $SourceDir $dir
    if (Test-Path $sourcePath) {
        Write-Host ""
        Write-Host "Copying directory: $dir" -ForegroundColor Cyan
        
        $targetPath = Join-Path $TargetDir $dir
        New-Item -ItemType Directory -Path $targetPath -Force | Out-Null
        
        # Get all files recursively
        $files = Get-ChildItem -Path $sourcePath -Recurse -File
        
        foreach ($file in $files) {
            $relativePath = $file.FullName.Substring($sourcePath.Length)
            $targetFilePath = Join-Path $targetPath $relativePath
            
            # Check if file should be excluded
            if (-not (Should-Exclude $file.FullName)) {
                # Create directory if it doesn't exist
                $targetFileDir = Split-Path $targetFilePath -Parent
                if (-not (Test-Path $targetFileDir)) {
                    New-Item -ItemType Directory -Path $targetFileDir -Force | Out-Null
                }
                
                # Copy file
                Copy-Item -Path $file.FullName -Destination $targetFilePath -Force
                Write-Host "  ✓ $relativePath" -ForegroundColor Gray
            } else {
                Write-Host "  ✗ Excluded: $relativePath" -ForegroundColor DarkGray
            }
        }
    }
}

# Create necessary empty directories with .gitkeep
Write-Host ""
Write-Host "Creating empty directories with .gitkeep..." -ForegroundColor Cyan
$emptyDirs = @(
    "storage/app/public",
    "storage/framework/cache",
    "storage/framework/sessions",
    "storage/framework/views",
    "storage/logs"
)

foreach ($dir in $emptyDirs) {
    $dirPath = Join-Path $TargetDir $dir
    if (-not (Test-Path $dirPath)) {
        New-Item -ItemType Directory -Path $dirPath -Force | Out-Null
    }
    $gitkeepPath = Join-Path $dirPath ".gitkeep"
    New-Item -ItemType File -Path $gitkeepPath -Force | Out-Null
    Write-Host "  ✓ $dir/.gitkeep" -ForegroundColor Green
}

# Copy the public .gitignore
Write-Host ""
Write-Host "Setting up .gitignore..." -ForegroundColor Cyan
$publicGitignorePath = Join-Path $SourceDir "PUBLIC_GITIGNORE.txt"
$targetGitignorePath = Join-Path $TargetDir ".gitignore"
if (Test-Path $publicGitignorePath) {
    Copy-Item -Path $publicGitignorePath -Destination $targetGitignorePath -Force
    Write-Host "  ✓ .gitignore configured" -ForegroundColor Green
}

# Copy the public README
Write-Host ""
Write-Host "Setting up README.md..." -ForegroundColor Cyan
$publicReadmePath = Join-Path $SourceDir "PUBLIC_README.md"
$targetReadmePath = Join-Path $TargetDir "README.md"
if (Test-Path $publicReadmePath) {
    Copy-Item -Path $publicReadmePath -Destination $targetReadmePath -Force
    Write-Host "  ✓ README.md created" -ForegroundColor Green
}

Write-Host ""
Write-Host "✅ Public repository created successfully!" -ForegroundColor Green
Write-Host ""
Write-Host "📍 Location: $TargetDir" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor Yellow
Write-Host "1. cd $TargetDir" -ForegroundColor White
Write-Host "2. git init" -ForegroundColor White
Write-Host "3. git add ." -ForegroundColor White
Write-Host "4. git commit -m 'Initial commit: Yoga Studio Management System'" -ForegroundColor White
Write-Host "5. Create a new public repository on GitHub" -ForegroundColor White
Write-Host "6. git remote add origin https://github.com/YOUR_USERNAME/REPO_NAME.git" -ForegroundColor White
Write-Host "7. git branch -M main" -ForegroundColor White
Write-Host "8. git push -u origin main" -ForegroundColor White
Write-Host ""
Write-Host "⚠️  Remember to update:" -ForegroundColor Yellow
Write-Host "   - README.md with your GitHub username and details" -ForegroundColor White
Write-Host "   - Add a LICENSE file if needed" -ForegroundColor White
Write-Host ""
