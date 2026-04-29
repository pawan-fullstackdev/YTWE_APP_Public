# PowerShell API Test Script for Profile Updates
# Usage: .\test-profile-apis.ps1 -Token "your-auth-token"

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

Write-Host "🧪 Testing Profile APIs..." -ForegroundColor Cyan
Write-Host "==========================" -ForegroundColor Cyan

# Test 1: Get Profile
Write-Host "`n1. Testing GET /profile..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method GET -Headers $Headers
    $response | ConvertTo-Json -Depth 3
    Write-Host "✅ GET /profile - SUCCESS" -ForegroundColor Green
} catch {
    Write-Host "❌ GET /profile - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 2: Update Profile
Write-Host "`n2. Testing PUT /profile..." -ForegroundColor Yellow
$profileData = @{
    name = "Test User Updated"
    phone = "1234567890"
    bio = "This is my updated bio from PowerShell test"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method PUT -Headers $Headers -Body $profileData
    $response | ConvertTo-Json -Depth 3
    Write-Host "✅ PUT /profile - SUCCESS" -ForegroundColor Green
} catch {
    Write-Host "❌ PUT /profile - FAILED: $($_.Exception.Message)" -ForegroundColor Red
    if ($_.Exception.Response) {
        $errorResponse = $_.Exception.Response.GetResponseStream()
        $reader = New-Object System.IO.StreamReader($errorResponse)
        $errorContent = $reader.ReadToEnd()
        Write-Host "Error details: $errorContent" -ForegroundColor Red
    }
}

# Test 3: Update Password (commented out for safety)
Write-Host "`n3. Testing PUT /password..." -ForegroundColor Yellow
Write-Host "Note: Update the passwords below with real values before running" -ForegroundColor Yellow

<#
$passwordData = @{
    current_password = "oldpassword"
    new_password = "newpassword123"
    new_password_confirmation = "newpassword123"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/password" -Method PUT -Headers $Headers -Body $passwordData
    $response | ConvertTo-Json -Depth 3
    Write-Host "✅ PUT /password - SUCCESS" -ForegroundColor Green
} catch {
    Write-Host "❌ PUT /password - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}
#>

Write-Host "`n✅ Profile API tests completed!" -ForegroundColor Green
