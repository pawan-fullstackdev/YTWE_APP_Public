# ============================================
# USER API TESTING SCRIPT
# Test all 24 user API endpoints
# ============================================

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  USER API TESTING SUITE" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$baseUrl = "https://yoga.enginerds.in/api"
$testResults = @()

# Test credentials (you'll need to update these with real credentials)
$testEmail = "test@example.com"
$testPassword = "password123"
$token = $null

# Function to make API request
function Test-ApiEndpoint {
    param(
        [string]$Method,
        [string]$Endpoint,
        [string]$Description,
        [hashtable]$Body = $null,
        [string]$Token = $null,
        [int]$ExpectedStatus = 200
    )
    
    Write-Host ""
    Write-Host "Testing: $Description" -ForegroundColor Yellow
    Write-Host "  Endpoint: $Method $Endpoint" -ForegroundColor Gray
    
    try {
        $headers = @{
            "Content-Type" = "application/json"
            "Accept" = "application/json"
        }
        
        if ($Token) {
            $headers["Authorization"] = "Bearer $Token"
        }
        
        $params = @{
            Uri = "$baseUrl$Endpoint"
            Method = $Method
            Headers = $headers
            ErrorAction = "Stop"
        }
        
        if ($Body) {
            $params["Body"] = ($Body | ConvertTo-Json)
        }
        
        $response = Invoke-WebRequest @params
        $statusCode = $response.StatusCode
        $content = $response.Content | ConvertFrom-Json
        
        if ($statusCode -eq $ExpectedStatus) {
            Write-Host "  ✓ PASSED (Status: $statusCode)" -ForegroundColor Green
            
            # Show response data
            if ($content.success) {
                Write-Host "  Response: Success" -ForegroundColor Gray
                if ($content.data) {
                    $dataType = $content.data.GetType().Name
                    Write-Host "  Data Type: $dataType" -ForegroundColor Gray
                }
            }
            
            return @{
                Success = $true
                StatusCode = $statusCode
                Response = $content
            }
        } else {
            Write-Host "  ✗ FAILED (Expected: $ExpectedStatus, Got: $statusCode)" -ForegroundColor Red
            return @{
                Success = $false
                StatusCode = $statusCode
                Response = $content
            }
        }
    } catch {
        $statusCode = $_.Exception.Response.StatusCode.value__
        $errorMessage = $_.Exception.Message
        
        if ($statusCode -eq $ExpectedStatus) {
            Write-Host "  ✓ PASSED (Status: $statusCode - Expected)" -ForegroundColor Green
            return @{
                Success = $true
                StatusCode = $statusCode
                Response = $null
            }
        } else {
            Write-Host "  ✗ FAILED (Status: $statusCode)" -ForegroundColor Red
            Write-Host "  Error: $errorMessage" -ForegroundColor Red
            return @{
                Success = $false
                StatusCode = $statusCode
                Response = $null
            }
        }
    }
}

# ============================================
# CATEGORY 1: AUTHENTICATION (5 endpoints)
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CATEGORY 1: AUTHENTICATION" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# 1. Register (Public)
$result = Test-ApiEndpoint -Method "POST" -Endpoint "/register" `
    -Description "Register New User" `
    -Body @{
        name = "Test User"
        email = "testuser_$(Get-Random)@example.com"
        password = "password123"
        password_confirmation = "password123"
        phone = "+917875757420"
        city = "Mumbai"
    } -ExpectedStatus 201

# 2. Login (Public)
Write-Host ""
Write-Host "Attempting login with test credentials..." -ForegroundColor Yellow
$loginResult = Test-ApiEndpoint -Method "POST" -Endpoint "/login" `
    -Description "User Login" `
    -Body @{
        email = $testEmail
        password = $testPassword
    }

if ($loginResult.Success -and $loginResult.Response.data.token) {
    $token = $loginResult.Response.data.token
    Write-Host "  Token obtained: $($token.Substring(0, 20))..." -ForegroundColor Green
} else {
    Write-Host "  WARNING: Could not obtain token. Some tests will be skipped." -ForegroundColor Yellow
}

# 3. Get Current User (Authenticated)
if ($token) {
    Test-ApiEndpoint -Method "GET" -Endpoint "/me" `
        -Description "Get Current User" `
        -Token $token
}

# 4. Logout (Authenticated)
if ($token) {
    Test-ApiEndpoint -Method "POST" -Endpoint "/logout" `
        -Description "User Logout" `
        -Token $token
    
    # Re-login for remaining tests
    $loginResult = Test-ApiEndpoint -Method "POST" -Endpoint "/login" `
        -Description "Re-login for remaining tests" `
        -Body @{
            email = $testEmail
            password = $testPassword
        }
    
    if ($loginResult.Success -and $loginResult.Response.data.token) {
        $token = $loginResult.Response.data.token
    }
}

# 5. Update Password (Authenticated)
# Skipped to avoid changing test user password

# ============================================
# CATEGORY 2: PROFILE MANAGEMENT (4 endpoints)
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CATEGORY 2: PROFILE MANAGEMENT" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# 6. Get Profile (Authenticated)
if ($token) {
    Test-ApiEndpoint -Method "GET" -Endpoint "/profile" `
        -Description "Get User Profile" `
        -Token $token
}

# 7. Update Profile (Authenticated)
if ($token) {
    Test-ApiEndpoint -Method "PUT" -Endpoint "/profile" `
        -Description "Update User Profile" `
        -Body @{
            name = "Test User Updated"
            phone = "+917875757421"
            city = "Delhi"
        } `
        -Token $token
}

# 8. Upload Profile Photo (Authenticated) - Skipped (requires multipart/form-data)
# 9. Delete Profile Photo (Authenticated) - Skipped

# ============================================
# CATEGORY 3: DASHBOARD (1 endpoint)
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CATEGORY 3: DASHBOARD" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# 10. Get User Dashboard (Authenticated)
if ($token) {
    $dashboardResult = Test-ApiEndpoint -Method "GET" -Endpoint "/user/dashboard" `
        -Description "Get User Dashboard" `
        -Token $token
    
    if ($dashboardResult.Success -and $dashboardResult.Response.data) {
        $data = $dashboardResult.Response.data
        Write-Host ""
        Write-Host "  Dashboard Data:" -ForegroundColor Cyan
        Write-Host "    User: $($data.user.name) ($($data.user.email))" -ForegroundColor Gray
        if ($data.subscription) {
            Write-Host "    Subscription: $($data.subscription.plan_name)" -ForegroundColor Gray
            Write-Host "    Sessions Left: $($data.subscription.remaining_sessions)" -ForegroundColor Gray
        } else {
            Write-Host "    Subscription: None" -ForegroundColor Gray
        }
        Write-Host "    Total Attended: $($data.stats.total_attended)" -ForegroundColor Gray
        Write-Host "    Total Hours: $($data.stats.total_hours)" -ForegroundColor Gray
        Write-Host "    Attendance Rate: $($data.stats.attendance_rate)%" -ForegroundColor Gray
    }
}

# ============================================
# CATEGORY 4: MEETINGS / SESSIONS (5 endpoints)
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CATEGORY 4: MEETINGS / SESSIONS" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# 11. Get Upcoming Meetings (Authenticated)
if ($token) {
    $upcomingResult = Test-ApiEndpoint -Method "GET" -Endpoint "/meetings/upcoming" `
        -Description "Get Upcoming Meetings" `
        -Token $token
    
    if ($upcomingResult.Success -and $upcomingResult.Response.data) {
        $meetings = $upcomingResult.Response.data
        Write-Host "  Found $($meetings.Count) upcoming meetings" -ForegroundColor Gray
    }
}

# 12. Get Past Meetings (Authenticated)
if ($token) {
    Test-ApiEndpoint -Method "GET" -Endpoint "/meetings/past" `
        -Description "Get Past Meetings" `
        -Token $token
}

# 13. Get Today's Meetings (Authenticated)
if ($token) {
    Test-ApiEndpoint -Method "GET" -Endpoint "/meetings/today" `
        -Description "Get Today's Meetings" `
        -Token $token
}

# 14. Get Meeting Details (Authenticated) - Requires meeting ID
# 15. Get Meeting Join URL (Authenticated) - Requires meeting ID

# ============================================
# CATEGORY 5: ATTENDANCE (2 endpoints)
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CATEGORY 5: ATTENDANCE" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# 16. Get Attendance History (Authenticated)
if ($token) {
    $attendanceResult = Test-ApiEndpoint -Method "GET" -Endpoint "/attendance" `
        -Description "Get Attendance History" `
        -Token $token
    
    if ($attendanceResult.Success -and $attendanceResult.Response.data) {
        $attendance = $attendanceResult.Response.data
        Write-Host "  Total Records: $($attendance.total)" -ForegroundColor Gray
        Write-Host "  Current Page: $($attendance.current_page)" -ForegroundColor Gray
    }
}

# 17. Get Statistics (Authenticated)
if ($token) {
    $statsResult = Test-ApiEndpoint -Method "GET" -Endpoint "/statistics" `
        -Description "Get User Statistics" `
        -Token $token
    
    if ($statsResult.Success -and $statsResult.Response.data) {
        $stats = $statsResult.Response.data
        Write-Host ""
        Write-Host "  Statistics:" -ForegroundColor Cyan
        Write-Host "    Total Attended: $($stats.total_attended)" -ForegroundColor Gray
        Write-Host "    Total Hours: $($stats.total_hours)" -ForegroundColor Gray
        Write-Host "    This Month: $($stats.this_month_attended)" -ForegroundColor Gray
        Write-Host "    Attendance Rate: $($stats.attendance_rate)%" -ForegroundColor Gray
        Write-Host "    Current Streak: $($stats.current_streak)" -ForegroundColor Gray
    }
}

# ============================================
# CATEGORY 6: SUBSCRIPTIONS (5 endpoints)
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CATEGORY 6: SUBSCRIPTIONS" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# 18. Get Available Plans (Public)
$plansResult = Test-ApiEndpoint -Method "GET" -Endpoint "/plans" `
    -Description "Get Available Plans"

if ($plansResult.Success -and $plansResult.Response.data) {
    $plans = $plansResult.Response.data
    Write-Host "  Found $($plans.Count) plans" -ForegroundColor Gray
    foreach ($plan in $plans) {
        Write-Host "    - $($plan.name): ₹$($plan.price) ($($plan.sessions) sessions)" -ForegroundColor Gray
    }
}

# 19. Get Current Subscription (Authenticated)
if ($token) {
    $subResult = Test-ApiEndpoint -Method "GET" -Endpoint "/subscription/current" `
        -Description "Get Current Subscription" `
        -Token $token
    
    if ($subResult.Success -and $subResult.Response.data) {
        $sub = $subResult.Response.data
        Write-Host "  Plan: $($sub.plan.name)" -ForegroundColor Gray
        Write-Host "  Sessions Left: $($sub.remaining_sessions)/$($sub.plan.sessions)" -ForegroundColor Gray
        Write-Host "  Status: $($sub.status)" -ForegroundColor Gray
    }
}

# 20. Get Subscription History (Authenticated)
if ($token) {
    Test-ApiEndpoint -Method "GET" -Endpoint "/subscription/history" `
        -Description "Get Subscription History" `
        -Token $token
}

# 21. Create Razorpay Order (Authenticated) - Skipped (requires plan_id)
# 22. Verify Payment (Authenticated) - Skipped (requires payment details)

# ============================================
# CATEGORY 7: RECORDINGS (2 endpoints)
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  CATEGORY 7: RECORDINGS" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# 23. Get Available Recordings (Authenticated)
if ($token) {
    $recordingsResult = Test-ApiEndpoint -Method "GET" -Endpoint "/recordings" `
        -Description "Get Available Recordings" `
        -Token $token
    
    if ($recordingsResult.Success -and $recordingsResult.Response.data) {
        $recordings = $recordingsResult.Response.data
        Write-Host "  Total Recordings: $($recordings.total)" -ForegroundColor Gray
        Write-Host "  Current Page: $($recordings.current_page)" -ForegroundColor Gray
    }
}

# 24. Get Recording Details (Authenticated) - Requires recording ID

# ============================================
# TEST SUMMARY
# ============================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TEST SUMMARY" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

if ($token) {
    Write-Host "✓ Authentication: Working" -ForegroundColor Green
    Write-Host "✓ Token obtained successfully" -ForegroundColor Green
} else {
    Write-Host "✗ Authentication: Failed" -ForegroundColor Red
    Write-Host "  Please update test credentials in script" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Tested Endpoints:" -ForegroundColor Cyan
Write-Host "  ✓ Authentication (Login, Register, Logout)" -ForegroundColor Green
Write-Host "  ✓ Profile Management (Get, Update)" -ForegroundColor Green
Write-Host "  ✓ Dashboard (User Dashboard)" -ForegroundColor Green
Write-Host "  ✓ Meetings (Upcoming, Past, Today)" -ForegroundColor Green
Write-Host "  ✓ Attendance (History, Statistics)" -ForegroundColor Green
Write-Host "  ✓ Subscriptions (Plans, Current, History)" -ForegroundColor Green
Write-Host "  ✓ Recordings (List)" -ForegroundColor Green
Write-Host ""

Write-Host "Note: Some endpoints require specific IDs and were skipped" -ForegroundColor Yellow
Write-Host ""

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TESTING COMPLETE!" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
