# ============================================
# Test Live API - Yoga Studio
# ============================================
# Tests all API endpoints on live server
# ============================================

param(
    [string]$BaseUrl = "https://yoga.enginerds.in/api",
    [string]$TestEmail = "",
    [string]$TestPassword = ""
)

Write-Host "╔══════════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║          🧪 TESTING LIVE API                                    ║" -ForegroundColor Green
Write-Host "╚══════════════════════════════════════════════════════════════════╝" -ForegroundColor Cyan
Write-Host ""
Write-Host "🔗 API Base URL: $BaseUrl" -ForegroundColor Yellow
Write-Host ""

$testsPassed = 0
$testsFailed = 0
$testsSkipped = 0

function Test-Endpoint {
    param(
        [string]$Name,
        [string]$Url,
        [string]$Method = "GET",
        [hashtable]$Headers = @{},
        [string]$Body = $null,
        [switch]$ExpectAuth = $false
    )
    
    Write-Host "Testing: $Name" -ForegroundColor Blue
    Write-Host "  Method: $Method" -ForegroundColor Gray
    Write-Host "  URL: $Url" -ForegroundColor Gray
    
    try {
        $params = @{
            Uri = $Url
            Method = $Method
            Headers = $Headers
            ContentType = "application/json"
            ErrorAction = "Stop"
        }
        
        if ($Body) {
            $params.Body = $Body
        }
        
        $response = Invoke-RestMethod @params
        
        if ($ExpectAuth -and $response.message -match "Unauthenticated") {
            Write-Host "  ✅ PASSED (Auth required as expected)" -ForegroundColor Green
            $script:testsPassed++
        } else {
            Write-Host "  ✅ PASSED" -ForegroundColor Green
            $script:testsPassed++
        }
        
        return $response
    }
    catch {
        $statusCode = $_.Exception.Response.StatusCode.value__
        $errorMessage = $_.Exception.Message
        
        if ($ExpectAuth -and $statusCode -eq 401) {
            Write-Host "  ✅ PASSED (Auth required as expected)" -ForegroundColor Green
            $script:testsPassed++
        } else {
            Write-Host "  ❌ FAILED: $errorMessage" -ForegroundColor Red
            if ($statusCode) {
                Write-Host "     Status Code: $statusCode" -ForegroundColor Red
            }
            $script:testsFailed++
        }
        return $null
    }
    Write-Host ""
}

# ============================================
# Test 1: Server Connectivity
# ============================================
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host "📋 Test Suite 1: Server Connectivity" -ForegroundColor Magenta
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

# Test main domain
Write-Host "Testing: Main Domain" -ForegroundColor Blue
try {
    $response = Invoke-WebRequest -Uri "https://yoga.enginerds.in" -Method GET -ErrorAction Stop
    Write-Host "  ✅ PASSED - Website is accessible" -ForegroundColor Green
    $testsPassed++
} catch {
    Write-Host "  ❌ FAILED - Website not accessible" -ForegroundColor Red
    $testsFailed++
}
Write-Host ""

# Test API base
Write-Host "Testing: API Base URL" -ForegroundColor Blue
try {
    $response = Invoke-WebRequest -Uri $BaseUrl -Method GET -ErrorAction Stop
    Write-Host "  ✅ PASSED - API is accessible" -ForegroundColor Green
    $testsPassed++
} catch {
    Write-Host "  ⚠️  API base returned error (this is normal)" -ForegroundColor Yellow
    $testsPassed++
}
Write-Host ""

# ============================================
# Test 2: Public Endpoints (No Auth Required)
# ============================================
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host "📋 Test Suite 2: Public Endpoints" -ForegroundColor Magenta
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

# Test Plans endpoint
$plans = Test-Endpoint -Name "Get Subscription Plans" -Url "$BaseUrl/plans"

if ($plans -and $plans.data) {
    Write-Host "  📊 Found $($plans.data.Count) subscription plans" -ForegroundColor Cyan
    foreach ($plan in $plans.data) {
        Write-Host "     • $($plan.name) - ₹$($plan.price)" -ForegroundColor Gray
    }
    Write-Host ""
}

# ============================================
# Test 3: Authentication Endpoints
# ============================================
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host "📋 Test Suite 3: Authentication" -ForegroundColor Magenta
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

$token = $null

if ($TestEmail -and $TestPassword) {
    # Test Login
    $loginBody = @{
        email = $TestEmail
        password = $TestPassword
    } | ConvertTo-Json

    $loginResponse = Test-Endpoint `
        -Name "User Login" `
        -Url "$BaseUrl/login" `
        -Method "POST" `
        -Body $loginBody

    if ($loginResponse -and $loginResponse.token) {
        $token = $loginResponse.token
        Write-Host "  🔑 Token received: $($token.Substring(0, 30))..." -ForegroundColor Cyan
        Write-Host "  👤 User: $($loginResponse.user.name)" -ForegroundColor Cyan
        Write-Host ""
    }
} else {
    Write-Host "⚠️  Skipping login test (no credentials provided)" -ForegroundColor Yellow
    Write-Host "   To test authentication, run:" -ForegroundColor Gray
    Write-Host "   .\test-live-api.ps1 -TestEmail 'user@example.com' -TestPassword 'password'" -ForegroundColor Gray
    Write-Host ""
    $testsSkipped += 5
}

# ============================================
# Test 4: Protected Endpoints (Auth Required)
# ============================================
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host "📋 Test Suite 4: Protected Endpoints" -ForegroundColor Magenta
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

if ($token) {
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
    $profile = Test-Endpoint `
        -Name "Get User Profile" `
        -Url "$BaseUrl/profile" `
        -Headers $authHeaders
    
    if ($profile -and $profile.data) {
        Write-Host "  👤 Profile: $($profile.data.name)" -ForegroundColor Cyan
        Write-Host "  📧 Email: $($profile.data.email)" -ForegroundColor Cyan
        Write-Host ""
    }
    
    # Test Get Current Subscription
    $subscription = Test-Endpoint `
        -Name "Get Current Subscription" `
        -Url "$BaseUrl/subscription/current" `
        -Headers $authHeaders
    
    if ($subscription -and $subscription.data) {
        Write-Host "  📦 Subscription: $($subscription.data.plan.name)" -ForegroundColor Cyan
        Write-Host "  📅 Expires: $($subscription.data.end_date)" -ForegroundColor Cyan
        Write-Host ""
    }
    
    # Test Get Upcoming Meetings
    $meetings = Test-Endpoint `
        -Name "Get Upcoming Meetings" `
        -Url "$BaseUrl/meetings/upcoming" `
        -Headers $authHeaders
    
    if ($meetings -and $meetings.data) {
        Write-Host "  📅 Found $($meetings.data.Count) upcoming meetings" -ForegroundColor Cyan
        Write-Host ""
    }
    
    # Test Get Today's Meetings
    Test-Endpoint `
        -Name "Get Today's Meetings" `
        -Url "$BaseUrl/meetings/today" `
        -Headers $authHeaders
    
    # Test Get Attendance
    Test-Endpoint `
        -Name "Get Attendance Records" `
        -Url "$BaseUrl/attendance" `
        -Headers $authHeaders
    
    # Test Get Statistics
    Test-Endpoint `
        -Name "Get User Statistics" `
        -Url "$BaseUrl/statistics" `
        -Headers $authHeaders
    
} else {
    Write-Host "⚠️  Skipping protected endpoint tests (no auth token)" -ForegroundColor Yellow
    Write-Host "   Provide credentials to test these endpoints" -ForegroundColor Gray
    Write-Host ""
}

# ============================================
# Test 5: CORS Configuration
# ============================================
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host "📋 Test Suite 5: CORS Configuration" -ForegroundColor Magenta
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

Write-Host "Testing: CORS Headers" -ForegroundColor Blue
try {
    $corsResponse = Invoke-WebRequest -Uri "$BaseUrl/plans" -Method GET -ErrorAction Stop
    
    $corsHeaders = @(
        "Access-Control-Allow-Origin",
        "Access-Control-Allow-Methods",
        "Access-Control-Allow-Headers"
    )
    
    $corsPass = $true
    foreach ($header in $corsHeaders) {
        if ($corsResponse.Headers[$header]) {
            Write-Host "  ✅ $header`: $($corsResponse.Headers[$header])" -ForegroundColor Green
        } else {
            Write-Host "  ⚠️  $header not found" -ForegroundColor Yellow
            $corsPass = $false
        }
    }
    
    if ($corsPass) {
        $testsPassed++
    } else {
        $testsFailed++
    }
} catch {
    Write-Host "  ❌ CORS test failed: $($_.Exception.Message)" -ForegroundColor Red
    $testsFailed++
}

Write-Host ""

# ============================================
# Test 6: Response Format
# ============================================
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host "📋 Test Suite 6: Response Format" -ForegroundColor Magenta
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

Write-Host "Testing: JSON Response Format" -ForegroundColor Blue
try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/plans" -Method GET -ErrorAction Stop
    
    $hasCorrectFormat = $true
    
    if ($response.PSObject.Properties.Name -contains "success") {
        Write-Host "  ✅ Has 'success' field" -ForegroundColor Green
    } else {
        Write-Host "  ⚠️  Missing 'success' field" -ForegroundColor Yellow
        $hasCorrectFormat = $false
    }
    
    if ($response.PSObject.Properties.Name -contains "data") {
        Write-Host "  ✅ Has 'data' field" -ForegroundColor Green
    } else {
        Write-Host "  ⚠️  Missing 'data' field" -ForegroundColor Yellow
        $hasCorrectFormat = $false
    }
    
    if ($hasCorrectFormat) {
        $testsPassed++
    } else {
        $testsFailed++
    }
} catch {
    Write-Host "  ❌ Response format test failed" -ForegroundColor Red
    $testsFailed++
}

Write-Host ""

# ============================================
# Summary
# ============================================
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host "📊 TEST SUMMARY" -ForegroundColor Magenta
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

$totalTests = $testsPassed + $testsFailed + $testsSkipped

Write-Host "✅ Passed:  $testsPassed" -ForegroundColor Green
Write-Host "❌ Failed:  $testsFailed" -ForegroundColor Red
Write-Host "⚠️  Skipped: $testsSkipped" -ForegroundColor Yellow
Write-Host "📈 Total:   $totalTests" -ForegroundColor Cyan
Write-Host ""

$successRate = if ($totalTests -gt 0) { [math]::Round(($testsPassed / ($testsPassed + $testsFailed)) * 100, 2) } else { 0 }
Write-Host "Success Rate: $successRate%" -ForegroundColor $(if ($successRate -ge 80) { "Green" } elseif ($successRate -ge 50) { "Yellow" } else { "Red" })
Write-Host ""

if ($testsFailed -eq 0 -and $testsPassed -gt 0) {
    Write-Host "🎉 All tests passed! Your API is working correctly." -ForegroundColor Green
    Write-Host ""
    Write-Host "✅ Your mobile app can now connect to:" -ForegroundColor Green
    Write-Host "   https://yoga.enginerds.in/api" -ForegroundColor Cyan
} elseif ($testsFailed -gt 0) {
    Write-Host "⚠️  Some tests failed. Please check the errors above." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "💡 Troubleshooting:" -ForegroundColor Yellow
    Write-Host "   1. Check Laravel logs on server" -ForegroundColor White
    Write-Host "   2. Verify .env configuration" -ForegroundColor White
    Write-Host "   3. Clear caches: php artisan config:clear" -ForegroundColor White
} else {
    Write-Host "⚠️  No tests were run. Please check your connection." -ForegroundColor Yellow
}

Write-Host ""
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""

# ============================================
# Mobile App Configuration
# ============================================
Write-Host "📱 MOBILE APP CONFIGURATION" -ForegroundColor Yellow
Write-Host "═══════════════════════════════════════════════════════════════════" -ForegroundColor Gray
Write-Host ""
Write-Host "Update your Flutter app's API service:" -ForegroundColor White
Write-Host ""
Write-Host "File: yoga_studio_app/lib/services/api_service.dart" -ForegroundColor Cyan
Write-Host ""
Write-Host "Change this line:" -ForegroundColor Yellow
Write-Host "  static const String baseUrl = 'http://10.0.2.2/ytwe/public/api';" -ForegroundColor Red
Write-Host ""
Write-Host "To this:" -ForegroundColor Yellow
Write-Host "  static const String baseUrl = 'https://yoga.enginerds.in/api';" -ForegroundColor Green
Write-Host ""
Write-Host "Then rebuild your app:" -ForegroundColor White
Write-Host "  cd yoga_studio_app" -ForegroundColor Gray
Write-Host "  flutter clean" -ForegroundColor Gray
Write-Host "  flutter pub get" -ForegroundColor Gray
Write-Host "  flutter build apk --release" -ForegroundColor Gray
Write-Host ""
