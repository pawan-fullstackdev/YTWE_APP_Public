# PowerShell API Test Script for Profile Updates
# Usage: .\test-live-profile-apis.ps1 -Token "your-auth-token"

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

Write-Host "🧪 Testing Live Profile APIs..." -ForegroundColor Cyan
Write-Host "===============================" -ForegroundColor Cyan

# Test 1: Get Profile
Write-Host "`n1. Testing GET /profile..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method GET -Headers $Headers
    Write-Host "✅ GET /profile - SUCCESS" -ForegroundColor Green
    Write-Host "Current profile data:" -ForegroundColor White
    $response.data | Select-Object name, email, phone, city | Format-Table -AutoSize
} catch {
    Write-Host "❌ GET /profile - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 2: Update Profile
Write-Host "`n2. Testing PUT /profile..." -ForegroundColor Yellow
$profileData = @{
    name = "API Test User"
    phone = "9876543210"
    bio = "Updated from mobile app API test"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method PUT -Headers $Headers -Body $profileData
    Write-Host "✅ PUT /profile - SUCCESS" -ForegroundColor Green
    Write-Host "Response: $($response.message)" -ForegroundColor White
} catch {
    Write-Host "❌ PUT /profile - FAILED: $($_.Exception.Message)" -ForegroundColor Red
    if ($_.Exception.Response) {
        $statusCode = $_.Exception.Response.StatusCode.value__
        Write-Host "Status Code: $statusCode" -ForegroundColor Red
    }
}

# Test 3: Password Update Test (commented for safety)
Write-Host "`n3. Password Update Test:" -ForegroundColor Yellow
Write-Host "⚠️  Uncomment and update passwords below to test password change" -ForegroundColor Yellow

<#
$passwordData = @{
    current_password = "your-current-password"
    new_password = "your-new-password"
    new_password_confirmation = "your-new-password"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/password" -Method PUT -Headers $Headers -Body $passwordData
    Write-Host "✅ PUT /password - SUCCESS" -ForegroundColor Green
    Write-Host "Response: $($response.message)" -ForegroundColor White
} catch {
    Write-Host "❌ PUT /password - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}
#>

Write-Host "`n✅ API tests completed!" -ForegroundColor Green
Write-Host "`n📱 Next: Test from mobile app to verify profile updates sync with web app" -ForegroundColor Cyan
