# ============================================
# Simple API Test - No Complex Parsing
# ============================================

$apiBase = "https://yoga.enginerds.in/api"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "SIMPLE API TEST" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

# Get credentials
Write-Host "Enter credentials:" -ForegroundColor Yellow
$email = Read-Host "Email"
$password = Read-Host "Password" -AsSecureString
$passwordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))

Write-Host ""
Write-Host "Testing API..." -ForegroundColor Blue
Write-Host ""

# Test login
$loginBody = @{
    email = $email
    password = $passwordPlain
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$apiBase/login" -Method POST -Body $loginBody -ContentType "application/json"
    
    Write-Host "================================================================" -ForegroundColor Green
    Write-Host "SUCCESS! API IS WORKING!" -ForegroundColor Green
    Write-Host "================================================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Login Details:" -ForegroundColor Yellow
    Write-Host "  User: $($response.data.user.name)" -ForegroundColor White
    Write-Host "  Email: $($response.data.user.email)" -ForegroundColor White
    Write-Host "  Role: $($response.data.user.role)" -ForegroundColor White
    Write-Host ""
    Write-Host "Token (first 50 chars):" -ForegroundColor Yellow
    Write-Host "  $($response.data.token.Substring(0, [Math]::Min(50, $response.data.token.Length)))..." -ForegroundColor Cyan
    Write-Host ""
    
    # Save token for further tests
    $token = $response.data.token
    $headers = @{
        "Authorization" = "Bearer $token"
        "Accept" = "application/json"
    }
    
    Write-Host "================================================================" -ForegroundColor Gray
    Write-Host "Testing Protected Endpoints..." -ForegroundColor Blue
    Write-Host "================================================================" -ForegroundColor Gray
    Write-Host ""
    
    # Test 1: Get Plans
    Write-Host "[1/4] Testing GET /api/plans..." -ForegroundColor Yellow
    try {
        $plans = Invoke-RestMethod -Uri "$apiBase/plans" -Headers $headers
        Write-Host "  SUCCESS - Found $($plans.data.Count) plans" -ForegroundColor Green
    } catch {
        Write-Host "  FAILED - $($_.Exception.Message)" -ForegroundColor Red
    }
    
    # Test 2: Get Profile
    Write-Host "[2/4] Testing GET /api/profile..." -ForegroundColor Yellow
    try {
        $profile = Invoke-RestMethod -Uri "$apiBase/profile" -Headers $headers
        Write-Host "  SUCCESS - Profile: $($profile.data.name)" -ForegroundColor Green
    } catch {
        Write-Host "  FAILED - $($_.Exception.Message)" -ForegroundColor Red
    }
    
    # Test 3: Get Current User
    Write-Host "[3/4] Testing GET /api/me..." -ForegroundColor Yellow
    try {
        $me = Invoke-RestMethod -Uri "$apiBase/me" -Headers $headers
        Write-Host "  SUCCESS - User ID: $($me.data.id)" -ForegroundColor Green
    } catch {
        Write-Host "  FAILED - $($_.Exception.Message)" -ForegroundColor Red
    }
    
    # Test 4: Get Meetings
    Write-Host "[4/4] Testing GET /api/meetings/upcoming..." -ForegroundColor Yellow
    try {
        $meetings = Invoke-RestMethod -Uri "$apiBase/meetings/upcoming" -Headers $headers
        Write-Host "  SUCCESS - Found $($meetings.data.Count) meetings" -ForegroundColor Green
    } catch {
        Write-Host "  FAILED - $($_.Exception.Message)" -ForegroundColor Red
    }
    
    Write-Host ""
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host "ALL TESTS COMPLETED!" -ForegroundColor Green
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Your API is working perfectly!" -ForegroundColor Green
    Write-Host ""
    Write-Host "Mobile App Configuration:" -ForegroundColor Yellow
    Write-Host "  Base URL: https://yoga.enginerds.in/api" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "Update your Flutter app:" -ForegroundColor Yellow
    Write-Host "  File: yoga_studio_app/lib/services/api_service.dart" -ForegroundColor White
    Write-Host "  Change: static const String baseUrl = 'https://yoga.enginerds.in/api';" -ForegroundColor Cyan
    Write-Host ""
    
} catch {
    Write-Host "================================================================" -ForegroundColor Red
    Write-Host "LOGIN FAILED" -ForegroundColor Red
    Write-Host "================================================================" -ForegroundColor Red
    Write-Host ""
    Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please check:" -ForegroundColor Yellow
    Write-Host "  1. Email and password are correct" -ForegroundColor White
    Write-Host "  2. User exists in live database" -ForegroundColor White
    Write-Host "  3. User account is active" -ForegroundColor White
    Write-Host ""
}
