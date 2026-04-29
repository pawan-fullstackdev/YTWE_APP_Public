#!/usr/bin/env pwsh
# Script to upload CLEAN CODE ONLY to public repositories

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "  UPLOAD TO PUBLIC REPOSITORIES" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

$currentDir = Get-Location

# Repository URLs
$webPublicRepo = "https://github.com/pawan-fullstackdev/YTWE_pubic.git"
$androidPublicRepo = "https://github.com/pawan-fullstackdev/YTWE_APP_Public.git"

Write-Host "This script will upload CLEAN CODE to:" -ForegroundColor Yellow
Write-Host "  1. Web App (Laravel) → Public Repository" -ForegroundColor White
Write-Host "  2. Android App (Flutter) → Public Repository" -ForegroundColor White
Write-Host "`n⚠️  EXCLUDES: Credentials, deployment scripts, sensitive data`n" -ForegroundColor Yellow

$confirm = Read-Host "Continue? (y/n)"
if ($confirm -ne "y" -and $confirm -ne "Y") {
    Write-Host "Aborted." -ForegroundColor Red
    exit 1
}

Write-Host "`n" -ForegroundColor White

# ============================================
# PART 1: Upload Web App to Public Repository
# ============================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "PART 1: Web App → Public Repository" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

# Create temporary directory for public web app
$webPublicDir = Join-Path $currentDir "..\ytwe-public-temp"

if (Test-Path $webPublicDir) {
    Write-Host "Removing existing temporary directory..." -ForegroundColor Yellow
    Remove-Item -Recurse -Force $webPublicDir
}

Write-Host "Creating temporary directory for public web app..." -ForegroundColor Yellow
New-Item -ItemType Directory -Path $webPublicDir | Out-Null

# Files and patterns to EXCLUDE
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
    "upload-to-*.ps1",
    "anonymize_v2.php",
    "YTWE.png",
    ".git",
    "node_modules",
    "vendor",
    "storage/framework/sessions/*",
    "storage/logs/*.log",
    "deployment-package-*",
    "screens",
    "public/check-*.php",
    "public/fix-*.php",
    "public/run-*.php",
    "public/test-*.php",
    "*.backup",
    "*.original",
    "*.broken_backup",
    "START_HERE.md",
    "FILES_OVERVIEW.md",
    "VISUAL_GUIDE.md",
    "REPOSITORY_STRATEGY.md"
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
    "tests"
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

Write-Host "Copying safe files to temporary directory..." -ForegroundColor Yellow

# Copy root files
foreach ($file in $includeRootFiles) {
    $sourcePath = Join-Path $currentDir $file
    if (Test-Path $sourcePath) {
        Copy-Item -Path $sourcePath -Destination $webPublicDir -Force
        Write-Host "  ✓ $file" -ForegroundColor Green
    }
}

# Copy directories
foreach ($dir in $includeDirs) {
    $sourcePath = Join-Path $currentDir $dir
    if (Test-Path $sourcePath) {
        Write-Host "`nCopying directory: $dir" -ForegroundColor Cyan
        
        $targetPath = Join-Path $webPublicDir $dir
        New-Item -ItemType Directory -Path $targetPath -Force | Out-Null
        
        $files = Get-ChildItem -Path $sourcePath -Recurse -File
        
        foreach ($file in $files) {
            $relativePath = $file.FullName.Substring($sourcePath.Length)
            $targetFilePath = Join-Path $targetPath $relativePath
            
            if (-not (Should-Exclude $file.FullName)) {
                $targetFileDir = Split-Path $targetFilePath -Parent
                if (-not (Test-Path $targetFileDir)) {
                    New-Item -ItemType Directory -Path $targetFileDir -Force | Out-Null
                }
                
                Copy-Item -Path $file.FullName -Destination $targetFilePath -Force
                Write-Host "  ✓ $relativePath" -ForegroundColor Gray
            }
        }
    }
}

# Create .gitignore for public repo
Write-Host "`nCreating public .gitignore..." -ForegroundColor Yellow
$publicGitignorePath = Join-Path $currentDir "PUBLIC_GITIGNORE.txt"
$targetGitignorePath = Join-Path $webPublicDir ".gitignore"
if (Test-Path $publicGitignorePath) {
    Copy-Item -Path $publicGitignorePath -Destination $targetGitignorePath -Force
    Write-Host "  ✓ .gitignore configured" -ForegroundColor Green
}

# Create README for public repo
Write-Host "Creating public README..." -ForegroundColor Yellow
$publicReadmePath = Join-Path $currentDir "PUBLIC_README.md"
$targetReadmePath = Join-Path $webPublicDir "README.md"
if (Test-Path $publicReadmePath) {
    Copy-Item -Path $publicReadmePath -Destination $targetReadmePath -Force
    Write-Host "  ✓ README.md created" -ForegroundColor Green
}

# Create empty directories with .gitkeep
$emptyDirs = @(
    "storage/app/public",
    "storage/framework/cache",
    "storage/framework/sessions",
    "storage/framework/views",
    "storage/logs"
)

foreach ($dir in $emptyDirs) {
    $dirPath = Join-Path $webPublicDir $dir
    if (-not (Test-Path $dirPath)) {
        New-Item -ItemType Directory -Path $dirPath -Force | Out-Null
    }
    $gitkeepPath = Join-Path $dirPath ".gitkeep"
    New-Item -ItemType File -Path $gitkeepPath -Force | Out-Null
}

# Initialize git and push to public repo
Write-Host "`nInitializing git repository..." -ForegroundColor Yellow
Set-Location $webPublicDir
git init
git add .
git commit -m "Initial commit: Yoga Studio Management System (Web App)

Clean public version without sensitive data.

Features:
- Laravel backend API
- Admin dashboard
- User management
- Class scheduling
- Subscription management
- Payment integration
- Zoom meeting integration
"

Write-Host "`nPushing to public repository..." -ForegroundColor Yellow
Write-Host "Repository: $webPublicRepo" -ForegroundColor Cyan

git branch -M main
git remote add origin $webPublicRepo
git push -u origin main --force

if ($LASTEXITCODE -eq 0) {
    Write-Host "`n✅ Web App uploaded to public repository successfully!" -ForegroundColor Green
    Write-Host "   URL: $webPublicRepo" -ForegroundColor Cyan
} else {
    Write-Host "`n❌ Failed to push to public repository" -ForegroundColor Red
    Set-Location $currentDir
    exit 1
}

Set-Location $currentDir

# ============================================
# PART 2: Upload Android App to Public Repository
# ============================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "PART 2: Android App → Public Repository" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

$androidSourceDir = Join-Path $currentDir "yoga_studio_app"
$androidPublicDir = Join-Path $currentDir "..\ytwe-app-public-temp"

if (-not (Test-Path $androidSourceDir)) {
    Write-Host "❌ Android app directory not found: $androidSourceDir" -ForegroundColor Red
    exit 1
}

if (Test-Path $androidPublicDir) {
    Write-Host "Removing existing temporary directory..." -ForegroundColor Yellow
    Remove-Item -Recurse -Force $androidPublicDir
}

Write-Host "Creating temporary directory for public Android app..." -ForegroundColor Yellow
New-Item -ItemType Directory -Path $androidPublicDir | Out-Null

# Android-specific exclude patterns
$androidExcludePatterns = @(
    "*.keystore",
    "*.jks",
    "key.properties",
    "google-services.json",
    "GoogleService-Info.plist",
    "firebase_options.dart",
    ".env",
    "*.apk",
    "*.aab",
    "*.ipa",
    "build/",
    ".dart_tool/",
    ".flutter-plugins",
    ".flutter-plugins-dependencies",
    ".packages",
    "pubspec.lock",
    ".metadata",
    "*.iml",
    ".gradle/",
    "local.properties",
    "*.backup",
    "*.log"
)

function Should-Exclude-Android {
    param($filePath)
    
    foreach ($pattern in $androidExcludePatterns) {
        if ($filePath -like "*$pattern*") {
            return $true
        }
    }
    return $false
}

Write-Host "Copying Android app files..." -ForegroundColor Yellow

# Copy all files except excluded ones
$androidFiles = Get-ChildItem -Path $androidSourceDir -Recurse -File

foreach ($file in $androidFiles) {
    $relativePath = $file.FullName.Substring($androidSourceDir.Length + 1)
    $targetFilePath = Join-Path $androidPublicDir $relativePath
    
    if (-not (Should-Exclude-Android $file.FullName)) {
        $targetFileDir = Split-Path $targetFilePath -Parent
        if (-not (Test-Path $targetFileDir)) {
            New-Item -ItemType Directory -Path $targetFileDir -Force | Out-Null
        }
        
        Copy-Item -Path $file.FullName -Destination $targetFilePath -Force
        Write-Host "  ✓ $relativePath" -ForegroundColor Gray
    } else {
        Write-Host "  ✗ Excluded: $relativePath" -ForegroundColor DarkGray
    }
}

# Create Android .gitignore
Write-Host "`nCreating Android .gitignore..." -ForegroundColor Yellow
$androidGitignore = @"
# Flutter/Dart
.dart_tool/
.flutter-plugins
.flutter-plugins-dependencies
.packages
.pub-cache/
.pub/
build/
*.iml
.metadata

# Android
*.keystore
*.jks
key.properties
local.properties
.gradle/
captures/
google-services.json

# iOS
*.mode1v3
*.mode2v3
*.moved-aside
*.pbxuser
*.perspectivev3
**/*sync/
.sconsign.dblite
.tags*
**/.vagrant/
**/DerivedData/
Icon?
**/Pods/
**/.symlinks/
profile
xcuserdata
**/.generated/
Flutter/App.framework
Flutter/Flutter.framework
Flutter/Flutter.podspec
Flutter/Generated.xcconfig
Flutter/ephemeral/
Flutter/app.flx
Flutter/app.zip
Flutter/flutter_assets/
Flutter/flutter_export_environment.sh
ServiceDefinitions.json
Runner/GeneratedPluginRegistrant.*
GoogleService-Info.plist

# Secrets
.env
*.backup
firebase_options.dart

# Build artifacts
*.apk
*.aab
*.ipa
*.log
"@

$androidGitignore | Out-File -FilePath (Join-Path $androidPublicDir ".gitignore") -Encoding UTF8

# Create Android README
Write-Host "Creating Android README..." -ForegroundColor Yellow
$androidReadme = @"
# Yoga Studio Mobile App

Flutter mobile application for Yoga Studio Management System.

## Features

- User authentication and profile management
- View and book yoga classes
- Track attendance history
- Manage subscriptions
- Access class recordings
- Push notifications
- Real-time updates

## Tech Stack

- **Framework:** Flutter 3.x
- **State Management:** Provider
- **HTTP Client:** Dio
- **Local Storage:** Shared Preferences
- **Push Notifications:** Firebase Cloud Messaging

## Setup

1. Install Flutter SDK
2. Clone the repository
3. Run: ``flutter pub get``
4. Configure API endpoint in ``lib/services/api_service.dart``
5. Run: ``flutter run``

## Build

### Android
``````bash
flutter build apk --release
``````

### iOS
``````bash
flutter build ios --release
``````

## Configuration

Update the API base URL in ``lib/services/api_service.dart``:

``````dart
static const String baseUrl = 'https://your-api-url.com/api';
``````

## License

MIT License
"@

$androidReadme | Out-File -FilePath (Join-Path $androidPublicDir "README.md") -Encoding UTF8

# Initialize git and push to public repo
Write-Host "`nInitializing git repository..." -ForegroundColor Yellow
Set-Location $androidPublicDir
git init
git add .
git commit -m "Initial commit: Yoga Studio Mobile App

Clean public version without sensitive data.

Features:
- Flutter mobile application
- User authentication
- Class booking
- Attendance tracking
- Subscription management
- Recording access
- Push notifications
"

Write-Host "`nPushing to public repository..." -ForegroundColor Yellow
Write-Host "Repository: $androidPublicRepo" -ForegroundColor Cyan

git branch -M main
git remote add origin $androidPublicRepo
git push -u origin main --force

if ($LASTEXITCODE -eq 0) {
    Write-Host "`n✅ Android App uploaded to public repository successfully!" -ForegroundColor Green
    Write-Host "   URL: $androidPublicRepo" -ForegroundColor Cyan
} else {
    Write-Host "`n❌ Failed to push to public repository" -ForegroundColor Red
    Set-Location $currentDir
    exit 1
}

Set-Location $currentDir

# ============================================
# CLEANUP
# ============================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "           CLEANUP" -ForegroundColor Yellow
Write-Host "========================================`n" -ForegroundColor Cyan

Write-Host "Removing temporary directories..." -ForegroundColor Yellow
if (Test-Path $webPublicDir) {
    Remove-Item -Recurse -Force $webPublicDir
    Write-Host "  ✓ Removed: $webPublicDir" -ForegroundColor Green
}
if (Test-Path $androidPublicDir) {
    Remove-Item -Recurse -Force $androidPublicDir
    Write-Host "  ✓ Removed: $androidPublicDir" -ForegroundColor Green
}

# ============================================
# SUMMARY
# ============================================

Write-Host "`n========================================" -ForegroundColor Cyan
Write-Host "           UPLOAD COMPLETE!" -ForegroundColor Green
Write-Host "========================================`n" -ForegroundColor Cyan

Write-Host "✅ Web App (Public):" -ForegroundColor Green
Write-Host "   $webPublicRepo`n" -ForegroundColor Cyan

Write-Host "✅ Android App (Public):" -ForegroundColor Green
Write-Host "   $androidPublicRepo`n" -ForegroundColor Cyan

Write-Host "⚠️  IMPORTANT: Verify on GitHub" -ForegroundColor Yellow
Write-Host "  1. Check that NO credentials are visible" -ForegroundColor White
Write-Host "  2. Search for '.env' (should only find .env.example)" -ForegroundColor White
Write-Host "  3. Search for 'password' (should only find bcrypt/hashing)" -ForegroundColor White
Write-Host "  4. Verify repositories are set to Public" -ForegroundColor White
Write-Host "`n"
