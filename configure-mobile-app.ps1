# ============================================
# Configure Mobile App for Production
# ============================================
# This script updates the Flutter app to use production API
# ============================================

param(
    [string]$ProductionUrl = "https://yoga.enginerds.in/api",
    [switch]$BuildApp = $false
)

Write-Host "📱 Configuring Mobile App for Production" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$apiServicePath = "yoga_studio_app\lib\services\api_service.dart"

# Check if file exists
if (-not (Test-Path $apiServicePath)) {
    Write-Host "❌ Error: api_service.dart not found at $apiServicePath" -ForegroundColor Red
    exit 1
}

Write-Host "📝 Updating API configuration..." -ForegroundColor Blue

# Read current content
$content = Get-Content $apiServicePath -Raw

# Create backup
$backupPath = "$apiServicePath.backup"
Copy-Item $apiServicePath $backupPath
Write-Host "✅ Backup created: $backupPath" -ForegroundColor Green

# Update the content to use production URL
$newContent = @"
class ApiService {
  // ============================================
  // API Configuration
  // ============================================
  
  // 🌐 PRODUCTION/LIVE API (Currently Active)
  static const String baseUrl = '$ProductionUrl';
  
  // 🔧 LOCAL DEVELOPMENT API (Commented out for production)
  // For Android Emulator with Laragon:
  // static const String baseUrl = 'http://10.0.2.2/ytwe/public/api';
  
  // For Real Device on same network:
  // static const String baseUrl = 'http://172.21.192.1/ytwe/public/api';
  
  // For iOS Simulator:
  // static const String baseUrl = 'http://localhost/ytwe/public/api';
  
  // ============================================
  // API Endpoints (No changes needed)
  // ============================================
  static const String login = '`$baseUrl/login';
  static const String register = '`$baseUrl/register';
  static const String logout = '`$baseUrl/logout';
  static const String profile = '`$baseUrl/profile';
  static const String subscriptions = '`$baseUrl/subscriptions';
  static const String meetings = '`$baseUrl/meetings';
  static const String dashboardStats = '`$baseUrl/dashboard/stats';
}
"@

# Write updated content
Set-Content -Path $apiServicePath -Value $newContent

Write-Host "✅ API configuration updated to: $ProductionUrl" -ForegroundColor Green
Write-Host ""

# Show what was changed
Write-Host "📋 Changes made:" -ForegroundColor Yellow
Write-Host "  - Base URL set to: $ProductionUrl" -ForegroundColor Gray
Write-Host "  - Local development URLs commented out" -ForegroundColor Gray
Write-Host "  - Backup saved to: $backupPath" -ForegroundColor Gray
Write-Host ""

if ($BuildApp) {
    Write-Host "🏗️  Building Flutter app..." -ForegroundColor Blue
    
    Push-Location yoga_studio_app
    
    try {
        # Clean previous builds
        Write-Host "Cleaning previous builds..." -ForegroundColor Yellow
        flutter clean
        
        # Get dependencies
        Write-Host "Getting dependencies..." -ForegroundColor Yellow
        flutter pub get
        
        # Build APK
        Write-Host "Building release APK..." -ForegroundColor Yellow
        flutter build apk --release
        
        # Build App Bundle
        Write-Host "Building app bundle..." -ForegroundColor Yellow
        flutter build appbundle --release
        
        Write-Host ""
        Write-Host "✅ Build completed successfully!" -ForegroundColor Green
        Write-Host ""
        Write-Host "📦 Build artifacts:" -ForegroundColor Cyan
        Write-Host "  APK: yoga_studio_app\build\app\outputs\flutter-apk\app-release.apk" -ForegroundColor Gray
        Write-Host "  Bundle: yoga_studio_app\build\app\outputs\bundle\release\app-release.aab" -ForegroundColor Gray
    }
    catch {
        Write-Host "❌ Build failed: $($_.Exception.Message)" -ForegroundColor Red
    }
    finally {
        Pop-Location
    }
}
else {
    Write-Host "💡 To build the app, run:" -ForegroundColor Cyan
    Write-Host "  .\configure-mobile-app.ps1 -BuildApp" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Or manually:" -ForegroundColor Cyan
    Write-Host "  cd yoga_studio_app" -ForegroundColor Yellow
    Write-Host "  flutter build apk --release" -ForegroundColor Yellow
    Write-Host "  flutter build appbundle --release" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "🧪 Testing checklist:" -ForegroundColor Cyan
Write-Host "  [ ] Install app on test device" -ForegroundColor Gray
Write-Host "  [ ] Test login functionality" -ForegroundColor Gray
Write-Host "  [ ] Verify data loads from production API" -ForegroundColor Gray
Write-Host "  [ ] Test all major features" -ForegroundColor Gray
Write-Host "  [ ] Check payment integration" -ForegroundColor Gray
Write-Host "  [ ] Test meeting join functionality" -ForegroundColor Gray
Write-Host ""

Write-Host "📱 Next steps:" -ForegroundColor Cyan
Write-Host "  1. Test the app thoroughly" -ForegroundColor Gray
Write-Host "  2. Upload to Google Play Console (for Android)" -ForegroundColor Gray
Write-Host "  3. Upload to App Store Connect (for iOS)" -ForegroundColor Gray
Write-Host ""

Write-Host "🔄 To revert to local development:" -ForegroundColor Yellow
Write-Host "  Copy-Item $backupPath $apiServicePath" -ForegroundColor Gray
