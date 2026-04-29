# PowerShell Script to Test Current Live APIs Before Deployment
# Usage: .\test-current-live-apis.ps1 -Token "your-auth-token"

param(
    [Parameter(Mandatory=$true)]
    [string]$Token
)

$BaseUrl = "https://yoga.enginerds.in/api"
$Headers = @{
    "Authorization" = "Bearer $Token"
    "Accept" = "application/json"
    "Content-Type" = "application/json"
}

Write-Host "🔍 Testing Current Live APIs (Before Deployment)..." -ForegroundColor Cyan
Write-Host "===================================================" -ForegroundColor Cyan

# Test 1: Get Profile (should work)
Write-Host "`n1. Testing GET /profile..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method GET -Headers $Headers
    Write-Host "✅ GET /profile - SUCCESS" -ForegroundColor Green
    Write-Host "Current profile data:" -ForegroundColor White
    $response.data | Select-Object name, email, phone, city | Format-Table -AutoSize
} catch {
    Write-Host "❌ GET /profile - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 2: Update Profile with mobile app format (may fail)
Write-Host "`n2. Testing PUT /profile with mobile app format..." -ForegroundColor Yellow
$mobileProfileData = @{
    name = "Mobile Test User"
    phone = "9876543210"
    bio = "This is a bio from mobile app"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method PUT -Headers $Headers -Body $mobileProfileData
    Write-Host "✅ PUT /profile (mobile format) - SUCCESS" -ForegroundColor Green
    Write-Host "Response: $($response.message)" -ForegroundColor White
} catch {
    Write-Host "❌ PUT /profile (mobile format) - FAILED (Expected)" -ForegroundColor Yellow
    Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
    if ($_.Exception.Response) {
        $statusCode = $_.Exception.Response.StatusCode.value__
        Write-Host "Status Code: $statusCode" -ForegroundColor Red
    }
}

# Test 3: Update Profile with web app format (should work)
Write-Host "`n3. Testing PUT /profile with web app format..." -ForegroundColor Yellow
$webProfileData = @{
    name = "Web Test User"
    phone = "1234567890"
    city = "Test City"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method PUT -Headers $Headers -Body $webProfileData
    Write-Host "✅ PUT /profile (web format) - SUCCESS" -ForegroundColor Green
    Write-Host "Response: $($response.message)" -ForegroundColor White
} catch {
    Write-Host "❌ PUT /profile (web format) - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 4: Password Update with mobile app format (may fail)
Write-Host "`n4. Testing PUT /password with mobile app format..." -ForegroundColor Yellow
Write-Host "⚠️  This test is commented out for safety - uncomment to test with real passwords" -ForegroundColor Yellow

<#
$mobilePasswordData = @{
    current_password = "your-current-password"
    new_password = "your-new-password"
    new_password_confirmation = "your-new-password"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/password" -Method PUT -Headers $Headers -Body $mobilePasswordData
    Write-Host "✅ PUT /password (mobile format) - SUCCESS" -ForegroundColor Green
} catch {
    Write-Host "❌ PUT /password (mobile format) - FAILED (Expected)" -ForegroundColor Yellow
    Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
}
#>

Write-Host "`n📋 SUMMARY:" -ForegroundColor Cyan
Write-Host "============" -ForegroundColor Cyan
Write-Host "• GET /profile should work ✅" -ForegroundColor White
Write-Host "• PUT /profile with 'bio' field likely fails ❌" -ForegroundColor White
Write-Host "• PUT /profile with 'city' field should work ✅" -ForegroundColor White
Write-Host "• PUT /password with mobile field names likely fails ❌" -ForegroundColor White

Write-Host "`n🚀 After deploying the updated API files:" -ForegroundColor Green
Write-Host "• All tests should pass ✅" -ForegroundColor White
Write-Host "• Mobile app will sync with web app ✅" -ForegroundColor White
Write-Host "• Backward compatibility maintained ✅" -ForegroundColor White

Write-Host "`n📁 Deployment files ready in: deployment-package-*/" -ForegroundColor Cyan
Write-Host "📖 Read DEPLOYMENT_INSTRUCTIONS.md for upload steps" -ForegroundColor Cyan