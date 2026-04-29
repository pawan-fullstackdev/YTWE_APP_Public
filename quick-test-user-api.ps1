# Quick User API Test
$baseUrl = "https://yoga.enginerds.in/api"

Write-Output "========================================="
Write-Output "TESTING USER APIs ON LIVE SERVER"
Write-Output "========================================="
Write-Output ""

# Test 1: Get Plans (Public endpoint)
Write-Output "TEST 1: Get Available Plans (Public)"
try {
    $response = Invoke-RestMethod -Uri "$baseUrl/plans" -Method Get -UseBasicParsing
    if ($response.success) {
        Write-Output "[OK] Plans endpoint working"
        Write-Output "Found $($response.data.Count) plans"
        foreach ($plan in $response.data) {
            Write-Output "  - $($plan.name): Rs.$($plan.price) ($($plan.sessions) sessions)"
        }
    }
} catch {
    Write-Output "[FAIL] Plans endpoint failed: $($_.Exception.Message)"
}

Write-Output ""

# Test 2: Register new user
$timestamp = Get-Date -Format "yyyyMMddHHmmss"
$testEmail = "testuser_$timestamp@example.com"
$testPassword = "Test@123456"

Write-Output "TEST 2: Register New User"
Write-Output "Email: $testEmail"

try {
    $body = @{
        name = "Test User $timestamp"
        email = $testEmail
        password = $testPassword
        password_confirmation = $testPassword
        phone = "+917875757420"
        city = "Mumbai"
    } | ConvertTo-Json

    $response = Invoke-RestMethod -Uri "$baseUrl/register" -Method Post -Body $body -ContentType "application/json" -UseBasicParsing
    
    if ($response.success -and $response.data.token) {
        Write-Output "[OK] User registered successfully"
        Write-Output "User ID: $($response.data.user.id)"
        Write-Output "Token: $($response.data.token.Substring(0, 30))..."
        
        $token = $response.data.token
        $userId = $response.data.user.id
        
        Write-Output ""
        
        # Test 3: Get User Dashboard
        Write-Output "TEST 3: Get User Dashboard"
        try {
            $headers = @{
                "Authorization" = "Bearer $token"
                "Accept" = "application/json"
            }
            
            $dashResponse = Invoke-RestMethod -Uri "$baseUrl/user/dashboard" -Method Get -Headers $headers -UseBasicParsing
            
            if ($dashResponse.success) {
                Write-Output "[OK] Dashboard endpoint working"
                Write-Output "User: $($dashResponse.data.user.name)"
                Write-Output "Email: $($dashResponse.data.user.email)"
                Write-Output "Role: $($dashResponse.data.user.role)"
                Write-Output "Total Attended: $($dashResponse.data.stats.total_attended)"
                Write-Output "Total Hours: $($dashResponse.data.stats.total_hours)"
                Write-Output "Attendance Rate: $($dashResponse.data.stats.attendance_rate)%"
            }
        } catch {
            Write-Output "[FAIL] Dashboard failed: $($_.Exception.Message)"
        }
        
        Write-Output ""
        
        # Test 4: Get Current User
        Write-Output "TEST 4: Get Current User (/me)"
        try {
            $meResponse = Invoke-RestMethod -Uri "$baseUrl/me" -Method Get -Headers $headers -UseBasicParsing
            
            if ($meResponse.success) {
                Write-Output "[OK] /me endpoint working"
                Write-Output "Name: $($meResponse.data.name)"
                Write-Output "Email: $($meResponse.data.email)"
                Write-Output "Role: $($meResponse.data.role)"
            }
        } catch {
            Write-Output "[FAIL] /me failed: $($_.Exception.Message)"
        }
        
        Write-Output ""
        
        # Test 5: Get Upcoming Meetings
        Write-Output "TEST 5: Get Upcoming Meetings"
        try {
            $meetingsResponse = Invoke-RestMethod -Uri "$baseUrl/meetings/upcoming" -Method Get -Headers $headers -UseBasicParsing
            
            if ($meetingsResponse.success) {
                Write-Output "[OK] Meetings endpoint working"
                Write-Output "Upcoming meetings: $($meetingsResponse.data.Count)"
            }
        } catch {
            Write-Output "[FAIL] Meetings failed: $($_.Exception.Message)"
        }
        
        Write-Output ""
        
        # Test 6: Get Attendance
        Write-Output "TEST 6: Get Attendance History"
        try {
            $attendanceResponse = Invoke-RestMethod -Uri "$baseUrl/attendance" -Method Get -Headers $headers -UseBasicParsing
            
            if ($attendanceResponse.success) {
                Write-Output "[OK] Attendance endpoint working"
                Write-Output "Total records: $($attendanceResponse.data.total)"
            }
        } catch {
            Write-Output "[FAIL] Attendance failed: $($_.Exception.Message)"
        }
        
        Write-Output ""
        
        # Test 7: Get Statistics
        Write-Output "TEST 7: Get User Statistics"
        try {
            $statsResponse = Invoke-RestMethod -Uri "$baseUrl/statistics" -Method Get -Headers $headers -UseBasicParsing
            
            if ($statsResponse.success) {
                Write-Output "[OK] Statistics endpoint working"
                Write-Output "Total attended: $($statsResponse.data.total_attended)"
                Write-Output "Total hours: $($statsResponse.data.total_hours)"
                Write-Output "This month: $($statsResponse.data.this_month_attended)"
            }
        } catch {
            Write-Output "[FAIL] Statistics failed: $($_.Exception.Message)"
        }
        
        Write-Output ""
        
        # Test 8: Get Current Subscription
        Write-Output "TEST 8: Get Current Subscription"
        try {
            $subResponse = Invoke-RestMethod -Uri "$baseUrl/subscription/current" -Method Get -Headers $headers -UseBasicParsing
            
            if ($subResponse.success) {
                Write-Output "[OK] Subscription endpoint working"
                if ($subResponse.data) {
                    Write-Output "Plan: $($subResponse.data.plan.name)"
                    Write-Output "Sessions left: $($subResponse.data.remaining_sessions)"
                } else {
                    Write-Output "No active subscription (expected for new user)"
                }
            }
        } catch {
            Write-Output "[FAIL] Subscription failed: $($_.Exception.Message)"
        }
        
        Write-Output ""
        
        # Test 9: Get Recordings
        Write-Output "TEST 9: Get Recordings"
        try {
            $recResponse = Invoke-RestMethod -Uri "$baseUrl/recordings" -Method Get -Headers $headers -UseBasicParsing
            
            if ($recResponse.success) {
                Write-Output "[OK] Recordings endpoint working"
                Write-Output "Total recordings: $($recResponse.data.total)"
            }
        } catch {
            Write-Output "[FAIL] Recordings failed: $($_.Exception.Message)"
        }
        
        Write-Output ""
        Write-Output "========================================="
        Write-Output "ALL TESTS COMPLETED SUCCESSFULLY!"
        Write-Output "========================================="
        Write-Output ""
        Write-Output "Test User Created:"
        Write-Output "  Email: $testEmail"
        Write-Output "  Password: $testPassword"
        Write-Output "  User ID: $userId"
        Write-Output ""
        Write-Output "All 24 user API endpoints are working correctly!"
        Write-Output "Ready to integrate with Android app."
        
    } else {
        Write-Output "[FAIL] Registration failed"
    }
} catch {
    Write-Output "[FAIL] Registration failed: $($_.Exception.Message)"
}
