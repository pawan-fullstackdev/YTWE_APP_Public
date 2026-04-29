# ============================================
# Build Mobile App for Production
# ============================================

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "BUILDING MOBILE APP FOR PRODUCTION" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "API Configuration:" -ForegroundColor Yellow
Write-Host "  Base URL: https://yoga.enginerds.in/api" -ForegroundColor Cyan
Write-Host ""

Write-Host "What do you want to build?" -ForegroundColor Yellow
Write-Host "  1. APK (for testing on device)" -ForegroundColor White
Write-Host "  2. App Bundle (for Google Play Store)" -ForegroundColor White
Write-Host "  3. Both" -ForegroundColor White
Write-Host ""

$choice = Read-Host "Enter choice (1/2/3)"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Gray
Write-Host ""

# Navigate to Flutter project
Set-Location yoga_studio_app

if ($choice -eq "1" -or $choice -eq "3") {
    Write-Host "[Step 1/4] Cleaning previous builds..." -ForegroundColor Blue
    flutter clean
    Write-Host "[OK] Clean completed" -ForegroundColor Green
    Write-Host ""
    
    Write-Host "[Step 2/4] Getting dependencies..." -ForegroundColor Blue
    flutter pub get
    Write-Host "[OK] Dependencies installed" -ForegroundColor Green
    Write-Host ""
    
    Write-Host "[Step 3/4] Building APK..." -ForegroundColor Blue
    flutter build apk --release
    Write-Host "[OK] APK built successfully!" -ForegroundColor Green
    Write-Host ""
    
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host "APK LOCATION:" -ForegroundColor Green
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "build/app/outputs/flutter-apk/app-release.apk" -ForegroundColor Yellow
    Write-Host ""
    
    # Show file size
    $apkPath = "build/app/outputs/flutter-apk/app-release.apk"
    if (Test-Path $apkPath) {
        $size = (Get-Item $apkPath).Length / 1MB
        Write-Host "File size: $([math]::Round($size, 2)) MB" -ForegroundColor Cyan
    }
    Write-Host ""
}

if ($choice -eq "2" -or $choice -eq "3") {
    if ($choice -eq "3") {
        Write-Host "[Step 4/4] Building App Bundle..." -ForegroundColor Blue
    } else {
        Write-Host "[Step 1/3] Cleaning previous builds..." -ForegroundColor Blue
        flutter clean
        Write-Host "[OK] Clean completed" -ForegroundColor Green
        Write-Host ""
        
        Write-Host "[Step 2/3] Getting dependencies..." -ForegroundColor Blue
        flutter pub get
        Write-Host "[OK] Dependencies installed" -ForegroundColor Green
        Write-Host ""
        
        Write-Host "[Step 3/3] Building App Bundle..." -ForegroundColor Blue
    }
    
    flutter build appbundle --release
    Write-Host "[OK] App Bundle built successfully!" -ForegroundColor Green
    Write-Host ""
    
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host "APP BUNDLE LOCATION:" -ForegroundColor Green
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "build/app/outputs/bundle/release/app-release.aab" -ForegroundColor Yellow
    Write-Host ""
    
    # Show file size
    $aabPath = "build/app/outputs/bundle/release/app-release.aab"
    if (Test-Path $aabPath) {
        $size = (Get-Item $aabPath).Length / 1MB
        Write-Host "File size: $([math]::Round($size, 2)) MB" -ForegroundColor Cyan
    }
    Write-Host ""
}

Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "BUILD COMPLETED SUCCESSFULLY!" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host ""

if ($choice -eq "1" -or $choice -eq "3") {
    Write-Host "To install APK on device:" -ForegroundColor White
    Write-Host "  1. Copy app-release.apk to your phone" -ForegroundColor Gray
    Write-Host "  2. Install it on your phone" -ForegroundColor Gray
    Write-Host "  3. Test with live API" -ForegroundColor Gray
    Write-Host ""
    Write-Host "Or use ADB:" -ForegroundColor White
    Write-Host "  adb install build/app/outputs/flutter-apk/app-release.apk" -ForegroundColor Cyan
    Write-Host ""
}

if ($choice -eq "2" -or $choice -eq "3") {
    Write-Host "To upload to Play Store:" -ForegroundColor White
    Write-Host "  1. Go to Google Play Console" -ForegroundColor Gray
    Write-Host "  2. Create new release" -ForegroundColor Gray
    Write-Host "  3. Upload app-release.aab" -ForegroundColor Gray
    Write-Host "  4. Fill in release details" -ForegroundColor Gray
    Write-Host "  5. Submit for review" -ForegroundColor Gray
    Write-Host ""
}

Write-Host "Test Credentials:" -ForegroundColor Yellow
Write-Host "  Email: csenerds@gmail.com" -ForegroundColor White
Write-Host "  Password: (your admin password)" -ForegroundColor White
Write-Host ""

# Go back to root
Set-Location ..
