# Test Profile API Script
# This script tests the profile API endpoints on the live server

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Profile API Testing Script           " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$baseUrl = "https://yoga.enginerds.in/api"

# Prompt for credentials
Write-Host "Enter your login credentials:" -ForegroundColor Yellow
$email = Read-Host "Email"
$password = Read-Host "Password" -AsSecureString
$passwordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))

Write-Host ""
Write-Host "Step 1: Logging in..." -ForegroundColor Yellow

try {
    $loginBody = @{
        email = $email
        password = $passwordPlain
    } | ConvertTo-Json

    $loginResponse = Invoke-RestMethod -Uri "$baseUrl/login" -Method Post -Body $loginBody -ContentType "application/json"
    
    if ($loginResponse.token) {
        $token = $loginResponse.token
        Write-Host "✓ Login successful!" -ForegroundColor Green
        Write-Host "  Token: $($token.Substring(0, 20))..." -ForegroundColor Gray
    } else {
        Write-Host "✗ Login failed: No token received" -ForegroundColor Red
        exit 1
    }
} catch {
    Write-Host "✗ Login failed: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 2: Fetching profile..." -ForegroundColor Yellow

try {
    $headers = @{
        "Authorization" = "Bearer $token"
        "Accept" = "application/json"
    }

    $profileResponse = Invoke-RestMethod -Uri "$baseUrl/profile" -Method Get -Headers $headers
    
    Write-Host "✓ Profile fetched successfully!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Profile Information:" -ForegroundColor Cyan
    Write-Host "  Name: $($profileResponse.data.name ?? $profileResponse.name)" -ForegroundColor White
    Write-Host "  Email: $($profileResponse.data.email ?? $profileResponse.email)" -ForegroundColor White
    Write-Host "  Phone: $($profileResponse.data.phone ?? $profileResponse.phone ?? 'Not set')" -ForegroundColor White
    Write-Host "  Bio: $($profileResponse.data.bio ?? $profileResponse.bio ?? 'Not set')" -ForegroundColor White
    Write-Host "  Photo: $($profileResponse.data.profile_photo ?? $profileResponse.profile_photo ?? $profileResponse.avatar ?? 'Not set')" -ForegroundColor White
    
    $currentName = $profileResponse.data.name ?? $profileResponse.name
    $currentPhone = $profileResponse.data.phone ?? $profileResponse.phone
    $currentBio = $profileResponse.data.bio ?? $profileResponse.bio
    
} catch {
    Write-Host "✗ Failed to fetch profile: $($_.Exception.Message)" -ForegroundColor Red
    exit 1
}

Write-Host ""
Write-Host "Step 3: Testing profile update..." -ForegroundColor Yellow

try {
    $updateBody = @{
        name = $currentName
        phone = $currentPhone ?? "+1 (555) 0125-4547"
        bio = "Updated via API test script - $(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')"
    } | ConvertTo-Json

    $updateResponse = Invoke-RestMethod -Uri "$baseUrl/profile" -Method Put -Headers $headers -Body $updateBody -ContentType "application/json"
    
    Write-Host "✓ Profile updated successfully!" -ForegroundColor Green
    Write-Host "  Message: $($updateResponse.message)" -ForegroundColor Gray
    
} catch {
    Write-Host "✗ Failed to update profile: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host "  This might be expected if the endpoint doesn't exist yet" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Step 4: Testing password endpoint (checking if exists)..." -ForegroundColor Yellow

try {
    # We won't actually change the password, just check if endpoint exists
    $passwordBody = @{
        current_password = "test"
        new_password = "test"
        new_password_confirmation = "test"
    } | ConvertTo-Json

    $passwordResponse = Invoke-RestMethod -Uri "$baseUrl/password" -Method Put -Headers $headers -Body $passwordBody -ContentType "application/json" -ErrorAction Stop
    
    Write-Host "✓ Password endpoint exists!" -ForegroundColor Green
    
} catch {
    $statusCode = $_.Exception.Response.StatusCode.value__
    if ($statusCode -eq 422) {
        Write-Host "✓ Password endpoint exists (validation error expected)" -ForegroundColor Green
    } elseif ($statusCode -eq 404) {
        Write-Host "✗ Password endpoint not found (404)" -ForegroundColor Red
        Write-Host "  You need to create this endpoint" -ForegroundColor Yellow
    } else {
        Write-Host "⚠ Password endpoint check: $($_.Exception.Message)" -ForegroundColor Yellow
    }
}

Write-Host ""
Write-Host "Step 5: Verifying profile photo URL..." -ForegroundColor Yellow

$photoUrl = $profileResponse.data.profile_photo ?? $profileResponse.profile_photo ?? $profileResponse.avatar

if ($photoUrl) {
    try {
        if ($photoUrl.StartsWith("http")) {
            $fullPhotoUrl = $photoUrl
        } else {
            $fullPhotoUrl = "https://yoga.enginerds.in/storage/$photoUrl"
        }
        
        Write-Host "  Checking: $fullPhotoUrl" -ForegroundColor Gray
        $photoCheck = Invoke-WebRequest -Uri $fullPhotoUrl -Method Head -ErrorAction Stop
        
        if ($photoCheck.StatusCode -eq 200) {
            Write-Host "✓ Profile photo is accessible!" -ForegroundColor Green
            Write-Host "  URL: $fullPhotoUrl" -ForegroundColor Gray
        }
    } catch {
        Write-Host "⚠ Profile photo not accessible" -ForegroundColor Yellow
        Write-Host "  URL: $fullPhotoUrl" -ForegroundColor Gray
        Write-Host "  This is OK if no photo has been uploaded yet" -ForegroundColor Gray
    }
} else {
    Write-Host "⚠ No profile photo URL in response" -ForegroundColor Yellow
    Write-Host "  This is OK if no photo has been uploaded yet" -ForegroundColor Gray
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Testing Complete!                     " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Summary:" -ForegroundColor Yellow
Write-Host "✓ Login endpoint: Working" -ForegroundColor Green
Write-Host "✓ Profile GET endpoint: Working" -ForegroundColor Green
Write-Host "? Profile PUT endpoint: Check results above" -ForegroundColor Yellow
Write-Host "? Password PUT endpoint: Check results above" -ForegroundColor Yellow
Write-Host ""

Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "1. If any endpoints are missing, create them using PROFILE_API_INTEGRATION.md" -ForegroundColor White
Write-Host "2. Run the mobile app: .\run-mobile-app.ps1" -ForegroundColor White
Write-Host "3. Test profile screen in the app" -ForegroundColor White
Write-Host "4. Verify profile photo displays correctly" -ForegroundColor White
Write-Host ""
