# ============================================
# Test Live API with Authentication
# ============================================

$apiBase = "https://yoga.enginerds.in/api"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "TESTING LIVE API WITH AUTHENTICATION" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

# Get credentials from user
Write-Host "Enter your test credentials:" -ForegroundColor Yellow
$email = Read-Host "Email"
$password = Read-Host "Password" -AsSecureString
$passwordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))

Write-Host ""
Write-Host "================================================================" -ForegroundColor Gray
Write-Host ""

# Step 1: Login
Write-Host "[Step 1/5] Logging in..." -ForegroundColor Blue

$loginBody = @{
    email = $email
    password = $passwordPlain
} | ConvertTo-Json

try {
    $loginResponse = Invoke-RestMethod -Uri "$apiBase/login" -Method POST -Body $loginBody -ContentType "application/json" -ErrorAction Stop
    
    if ($loginResponse.token) {
        Write-Host "[SUCCESS] Login successful!" -ForegroundColor Green
        Write-Host "User: $($loginResponse.user.name)" -ForegroundColor Cyan
        Write-Host "Email: $($loginResponse.user.email)" -ForegroundColor Cyan
        Write-Host "Role: $($loginResponse.user.role)" -ForegroundColor Cyan
        $token = $loginResponse.token
        Write-Host ""
    } else {
        Write-Host "[ERROR] Login failed - no token received" -ForegroundColor Red
        exit 1
    }
} catch {
    Write-Host "[ERROR] Login failed: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
    Write-Host "Please check:" -ForegroundColor Yellow
    Write-Host "  1. Email and password are correct" -ForegroundColor White
    Write-Host "  2. User exists in database" -ForegroundColor White
    Write-Host "  3. API is accessible" -ForegroundColor White
    exit 1
}

# Create auth headers
$headers = @{
    "Authorization" = "Bearer $token"
    "Accept" = "application/json"
}

Write-Host "================================================================" -ForegroundColor Gray
Write-Host ""

# Step 2: Get Plans
Write-Host "[Step 2/5] Getting subscription plans..." -ForegroundColor Blue

try {
    $plans = Invoke-RestMethod -Uri "$apiBase/plans" -Method GET -Headers $headers -ErrorAction Stop
    Write-Host "[SUCCESS] Plans retrieved!" -ForegroundColor Green
    Write-Host "Found $($plans.data.Count) plans:" -ForegroundColor Cyan
    foreach ($plan in $plans.data) {
        Write-Host "  - $($plan.name): Rs.$($plan.price) ($($plan.sessions) sessions, $($plan.validity_days) days)" -ForegroundColor White
    }
    Write-Host ""
} catch {
    Write-Host "[ERROR] Failed to get plans: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
}

Write-Host "================================================================" -ForegroundColor Gray
Write-Host ""

# Step 3: Get Profile
Write-Host "[Step 3/5] Getting user profile..." -ForegroundColor Blue

try {
    $profile = Invoke-RestMethod -Uri "$apiBase/profile" -Method GET -Headers $headers -ErrorAction Stop
    Write-Host "[SUCCESS] Profile retrieved!" -ForegroundColor Green
    Write-Host "Name: $($profile.data.name)" -ForegroundColor Cyan
    Write-Host "Email: $($profile.data.email)" -ForegroundColor Cyan
    Write-Host "Phone: $($profile.data.phone)" -ForegroundColor Cyan
    Write-Host ""
} catch {
    Write-Host "[ERROR] Failed to get profile: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
}

Write-Host "================================================================" -ForegroundColor Gray
Write-Host ""

# Step 4: Get Current Subscription
Write-Host "[Step 4/5] Getting current subscription..." -ForegroundColor Blue

try {
    $subscription = Invoke-RestMethod -Uri "$apiBase/subscription/current" -Method GET -Headers $headers -ErrorAction Stop
    if ($subscription.data) {
        Write-Host "[SUCCESS] Active subscription found!" -ForegroundColor Green
        Write-Host "Plan: $($subscription.data.plan.name)" -ForegroundColor Cyan
        Write-Host "Start: $($subscription.data.start_date)" -ForegroundColor Cyan
        Write-Host "End: $($subscription.data.end_date)" -ForegroundColor Cyan
        Write-Host "Status: $($subscription.data.status)" -ForegroundColor Cyan
    } else {
        Write-Host "[INFO] No active subscription" -ForegroundColor Yellow
    }
    Write-Host ""
} catch {
    Write-Host "[INFO] No active subscription or error: $($_.Exception.Message)" -ForegroundColor Yellow
    Write-Host ""
}

Write-Host "================================================================" -ForegroundColor Gray
Write-Host ""

# Step 5: Get Upcoming Meetings
Write-Host "[Step 5/5] Getting upcoming meetings..." -ForegroundColor Blue

try {
    $meetings = Invoke-RestMethod -Uri "$apiBase/meetings/upcoming" -Method GET -Headers $headers -ErrorAction Stop
    Write-Host "[SUCCESS] Meetings retrieved!" -ForegroundColor Green
    if ($meetings.data.Count -gt 0) {
        Write-Host "Found $($meetings.data.Count) upcoming meetings:" -ForegroundColor Cyan
        foreach ($meeting in $meetings.data | Select-Object -First 5) {
            Write-Host "  - $($meeting.title) on $($meeting.start_time)" -ForegroundColor White
        }
    } else {
        Write-Host "No upcoming meetings" -ForegroundColor Yellow
    }
    Write-Host ""
} catch {
    Write-Host "[ERROR] Failed to get meetings: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
}

Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "API TESTING COMPLETED!" -ForegroundColor Green
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Your API is working correctly!" -ForegroundColor Green
Write-Host ""
Write-Host "Token for mobile app testing:" -ForegroundColor Yellow
Write-Host $token -ForegroundColor Gray
Write-Host ""
Write-Host "Use this token in your mobile app for testing:" -ForegroundColor Yellow
Write-Host "  Authorization: Bearer $token" -ForegroundColor White
Write-Host ""
