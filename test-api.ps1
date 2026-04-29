# ============================================
# API Testing Script
# ============================================
# Tests all major API endpoints to ensure they're working
# ============================================

param(
    [string]$BaseUrl = "https://yoga.enginerds.in/api",
    [string]$TestEmail = "test@example.com",
    [string]$TestPassword = "password123"
)

Write-Host "🧪 API Testing Suite" -ForegroundColor Cyan
Write-Host "===================" -ForegroundColor Cyan
Write-Host "Base URL: $BaseUrl" -ForegroundColor Yellow
Write-Host ""

$testsPassed = 0
$testsFailed = 0

function Test-Endpoint {
    param(
        [string]$Name,
        [string]$Url,
        [string]$Method = "GET",
        [hashtable]$Headers = @{},
        [string]$Body = $null
    )
    
    Write-Host "Testing: $Name" -ForegroundColor Blue
    Write-Host "  URL: $Url" -ForegroundColor Gray
    
    try {
        $params = @{
            Uri = $Url
            Method = $Method
            Headers = $Headers
            ContentType = "application/json"
        }
        
        if ($Body) {
            $params.Body = $Body
        }
        
        $response = Invoke-RestMethod @params -ErrorAction Stop
        Write-Host "  ✅ PASSED" -ForegroundColor Green
        $script:testsPassed++
        return $response
    }
    catch {
        Write-Host "  ❌ FAILED: $($_.Exception.Message)" -ForegroundColor Red
        $script:testsFailed++
        return $null
    }
    Write-Host ""
}

# ============================================
# Test 1: Health Check
# ============================================
Write-Host "`n📋 Test 1: Health Check" -ForegroundColor Magenta
Test-Endpoint -Name "API Base URL" -Url $BaseUrl

# ============================================
# Test 2: Public Endpoints
# ============================================
Write-Host "`n📋 Test 2: Public Endpoints" -ForegroundColor Magenta

# Test Plans endpoint
$plans = Test-Endpoint -Name "Get Plans" -Url "$BaseUrl/plans"

if ($plans) {
    Write-Host "  Found $($plans.data.Count) plans" -ForegroundColor Cyan
}

# ============================================
# Test 3: Authentication
# ============================================
Write-Host "`n📋 Test 3: Authentication" -ForegroundColor Magenta

# Test Login
$loginBody = @{
    email = $TestEmail
    password = $TestPassword
} | ConvertTo-Json

$loginResponse = Test-Endpoint `
    -Name "Login" `
    -Url "$BaseUrl/login" `
    -Method "POST" `
    -Body $loginBody

$token = $null
if ($loginResponse -and $loginResponse.token) {
    $token = $loginResponse.token
    Write-Host "  🔑 Token received: $($token.Substring(0, 20))..." -ForegroundColor Cyan
}

# ============================================
# Test 4: Protected Endpoints (if logged in)
# ============================================
if ($token) {
    Write-Host "`n📋 Test 4: Protected Endpoints" -ForegroundColor Magenta
    
    $authHeaders = @{
        "Authorization" = "Bearer $token"
        "Accept" = "application/json"
    }
    
    # Test Get Current User
    Test-Endpoint `
        -Name "Get Current User" `
        -Url "$BaseUrl/me" `
        -Headers $authHeaders
    
    # Test Get Profile
    Test-Endpoint `
        -Name "Get Profile" `
        -Url "$BaseUrl/profile" `
        -Headers $authHeaders
    
    # Test Get Current Subscription
    Test-Endpoint `
        -Name "Get Current Subscription" `
        -Url "$BaseUrl/subscription/current" `
        -Headers $authHeaders
    
    # Test Get Upcoming Meetings
    Test-Endpoint `
        -Name "Get Upcoming Meetings" `
        -Url "$BaseUrl/meetings/upcoming" `
        -Headers $authHeaders
    
    # Test Get Today's Meetings
    Test-Endpoint `
        -Name "Get Today's Meetings" `
        -Url "$BaseUrl/meetings/today" `
        -Headers $authHeaders
    
    # Test Get Attendance
    Test-Endpoint `
        -Name "Get Attendance" `
        -Url "$BaseUrl/attendance" `
        -Headers $authHeaders
    
    # Test Get Statistics
    Test-Endpoint `
        -Name "Get Statistics" `
        -Url "$BaseUrl/statistics" `
        -Headers $authHeaders
}
else {
    Write-Host "`n⚠️  Skipping protected endpoint tests (no auth token)" -ForegroundColor Yellow
    Write-Host "   Create a test user with email: $TestEmail" -ForegroundColor Yellow
}

# ============================================
# Test 5: CORS Headers
# ============================================
Write-Host "`n📋 Test 5: CORS Configuration" -ForegroundColor Magenta

try {
    $corsResponse = Invoke-WebRequest -Uri "$BaseUrl/plans" -Method OPTIONS -ErrorAction Stop
    
    $corsHeaders = @(
        "Access-Control-Allow-Origin",
        "Access-Control-Allow-Methods",
        "Access-Control-Allow-Headers"
    )
    
    foreach ($header in $corsHeaders) {
        if ($corsResponse.Headers[$header]) {
            Write-Host "  ✅ $header`: $($corsResponse.Headers[$header])" -ForegroundColor Green
        }
        else {
            Write-Host "  ⚠️  $header not found" -ForegroundColor Yellow
        }
    }
}
catch {
    Write-Host "  ❌ CORS test failed: $($_.Exception.Message)" -ForegroundColor Red
}

# ============================================
# Summary
# ============================================
Write-Host "`n" + "="*50 -ForegroundColor Cyan
Write-Host "📊 Test Summary" -ForegroundColor Cyan
Write-Host "="*50 -ForegroundColor Cyan
Write-Host "✅ Passed: $testsPassed" -ForegroundColor Green
Write-Host "❌ Failed: $testsFailed" -ForegroundColor Red
Write-Host "📈 Total:  $($testsPassed + $testsFailed)" -ForegroundColor Cyan

if ($testsFailed -eq 0) {
    Write-Host "`n🎉 All tests passed! Your API is working correctly." -ForegroundColor Green
}
else {
    Write-Host "`n⚠️  Some tests failed. Please check the errors above." -ForegroundColor Yellow
}

Write-Host "`n💡 Tips:" -ForegroundColor Cyan
Write-Host "  - Create a test user to test protected endpoints" -ForegroundColor Gray
Write-Host "  - Check Laravel logs if tests fail: storage/logs/laravel.log" -ForegroundColor Gray
Write-Host "  - Verify .env configuration on server" -ForegroundColor Gray
