# Test User Dashboard API Endpoint
# This script tests the new /api/user/dashboard endpoint

$baseUrl = "https://yogatimewithprachi.com/api"

Write-Host "=== Testing User Dashboard API ===" -ForegroundColor Cyan
Write-Host ""

# Test 1: Login as regular user
Write-Host "1. Testing User Login..." -ForegroundColor Yellow
$loginResponse = Invoke-RestMethod -Uri "$baseUrl/login" -Method Post -Body (@{
    email = "user@example.com"  # Replace with actual user email
    password = "password"        # Replace with actual password
} | ConvertTo-Json) -ContentType "application/json"

if ($loginResponse.success) {
    Write-Host "✓ User login successful" -ForegroundColor Green
    $userToken = $loginResponse.data.token
    $userRole = $loginResponse.data.user.role
    Write-Host "  User Role: $userRole" -ForegroundColor Cyan
    Write-Host ""
    
    # Test 2: Get User Dashboard
    Write-Host "2. Testing User Dashboard Endpoint..." -ForegroundColor Yellow
    try {
        $headers = @{
            "Authorization" = "Bearer $userToken"
            "Accept" = "application/json"
        }
        
        $dashboardResponse = Invoke-RestMethod -Uri "$baseUrl/user/dashboard" -Method Get -Headers $headers
        
        if ($dashboardResponse.success) {
            Write-Host "✓ User dashboard data retrieved successfully" -ForegroundColor Green
            Write-Host ""
            Write-Host "Dashboard Data:" -ForegroundColor Cyan
            Write-Host "  User: $($dashboardResponse.data.user.name)" -ForegroundColor White
            Write-Host "  Role: $($dashboardResponse.data.user.role)" -ForegroundColor White
            Write-Host "  Sessions Left: $($dashboardResponse.data.stats.sessions_left)" -ForegroundColor White
            Write-Host "  Attendance Rate: $($dashboardResponse.data.stats.attendance_rate)%" -ForegroundColor White
            Write-Host "  Current Streak: $($dashboardResponse.data.stats.current_streak) days" -ForegroundColor White
            Write-Host "  Upcoming Meetings: $($dashboardResponse.data.upcoming_meetings.Count)" -ForegroundColor White
        }
    } catch {
        Write-Host "✗ Failed to get user dashboard" -ForegroundColor Red
        Write-Host "  Error: $($_.Exception.Message)" -ForegroundColor Red
    }
    
    Write-Host ""
    
    # Test 3: Try to access admin endpoint (should fail)
    Write-Host "3. Testing Admin Endpoint Access (should fail)..." -ForegroundColor Yellow
    try {
        $adminResponse = Invoke-RestMethod -Uri "$baseUrl/dashboard/stats" -Method Get -Headers $headers -ErrorAction Stop
        Write-Host "✗ User was able to access admin endpoint (SECURITY ISSUE!)" -ForegroundColor Red
    } catch {
        if ($_.Exception.Response.StatusCode -eq 403) {
            Write-Host "✓ User correctly denied access to admin endpoint" -ForegroundColor Green
        } else {
            Write-Host "✗ Unexpected error: $($_.Exception.Message)" -ForegroundColor Red
        }
    }
    
} else {
    Write-Host "✗ User login failed" -ForegroundColor Red
    Write-Host "  Message: $($loginResponse.message)" -ForegroundColor Red
}

Write-Host ""
Write-Host "=== Test Complete ===" -ForegroundColor Cyan
Write-Host ""
Write-Host "Android App Instructions:" -ForegroundColor Yellow
Write-Host "1. Update your Android app to call: /api/user/dashboard" -ForegroundColor White
Write-Host "2. Check user.role from login response" -ForegroundColor White
Write-Host "3. If role == 'admin', show admin dashboard" -ForegroundColor White
Write-Host "4. If role == 'user', show user dashboard" -ForegroundColor White
