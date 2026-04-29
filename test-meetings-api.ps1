# Test Meetings API Script
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Testing Meetings API                  " -ForegroundColor Cyan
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
    
    Write-Host "Login Response:" -ForegroundColor Gray
    $loginResponse | ConvertTo-Json
    Write-Host ""
    
    # Try different token field names
    $token = $null
    if ($loginResponse.token) {
        $token = $loginResponse.token
    }
    elseif ($loginResponse.access_token) {
        $token = $loginResponse.access_token
    }
    elseif ($loginResponse.data.token) {
        $token = $loginResponse.data.token
    }
    
    if ($token) {
        Write-Host "Login successful!" -ForegroundColor Green
        Write-Host "Token: $($token.Substring(0, [Math]::Min(20, $token.Length)))..." -ForegroundColor Gray
    }
    else {
        Write-Host "Login failed: No token in response" -ForegroundColor Red
        Write-Host "Check the response above to see what was returned" -ForegroundColor Yellow
        exit 1
    }
}
catch {
    Write-Host "Login failed!" -ForegroundColor Red
    Write-Host "Error: $($_.Exception.Message)" -ForegroundColor Red
    
    if ($_.Exception.Response) {
        $reader = New-Object System.IO.StreamReader($_.Exception.Response.GetResponseStream())
        $responseBody = $reader.ReadToEnd()
        Write-Host "Response: $responseBody" -ForegroundColor Gray
    }
    exit 1
}

Write-Host ""
Write-Host "Step 2: Testing meetings endpoint..." -ForegroundColor Yellow

try {
    $headers = @{
        "Authorization" = "Bearer $token"
        "Accept" = "application/json"
    }

    Write-Host "Calling: GET $baseUrl/meetings" -ForegroundColor Gray
    
    $meetingsResponse = Invoke-RestMethod -Uri "$baseUrl/meetings" -Method Get -Headers $headers -ErrorAction Stop
    
    Write-Host "Meetings API is working!" -ForegroundColor Green
    Write-Host ""
    
    # Check response structure
    $meetings = $null
    if ($meetingsResponse.data) {
        $meetings = $meetingsResponse.data
        Write-Host "Response has 'data' field" -ForegroundColor Cyan
    }
    elseif ($meetingsResponse.meetings) {
        $meetings = $meetingsResponse.meetings
        Write-Host "Response has 'meetings' field" -ForegroundColor Cyan
    }
    else {
        $meetings = $meetingsResponse
        Write-Host "Response is direct array" -ForegroundColor Cyan
    }
    
    Write-Host ""
    
    if ($meetings -is [array]) {
        Write-Host "Total Meetings Found: $($meetings.Count)" -ForegroundColor White
        
        if ($meetings.Count -gt 0) {
            Write-Host ""
            Write-Host "First Meeting Sample:" -ForegroundColor Yellow
            $firstMeeting = $meetings[0]
            Write-Host "  ID: $($firstMeeting.id)" -ForegroundColor White
            Write-Host "  Topic: $($firstMeeting.topic)" -ForegroundColor White
            Write-Host "  Start: $($firstMeeting.start_time)" -ForegroundColor White
            
            Write-Host ""
            Write-Host "Last 3 Meetings:" -ForegroundColor Yellow
            $lastThree = $meetings | Select-Object -Last 3
            foreach ($m in $lastThree) {
                Write-Host "  - $($m.topic) (ID: $($m.id))" -ForegroundColor Gray
            }
        }
        else {
            Write-Host "WARNING: API returned 0 meetings!" -ForegroundColor Yellow
            Write-Host "But your website shows 248 meetings" -ForegroundColor Yellow
        }
    }
    else {
        Write-Host "WARNING: Response is not an array!" -ForegroundColor Yellow
    }
    
    Write-Host ""
    Write-Host "Full API Response:" -ForegroundColor Cyan
    Write-Host "==================" -ForegroundColor Cyan
    $meetingsResponse | ConvertTo-Json -Depth 3
    Write-Host ""
}
catch {
    $statusCode = $_.Exception.Response.StatusCode.value__
    
    Write-Host "Meetings API failed!" -ForegroundColor Red
    Write-Host ""
    
    if ($statusCode -eq 404) {
        Write-Host "ERROR 404: Meetings endpoint does not exist!" -ForegroundColor Red
        Write-Host ""
        Write-Host "Solution: Create the API endpoint" -ForegroundColor Yellow
        Write-Host "See: MEETINGS_API_IMPLEMENTATION.md" -ForegroundColor Yellow
    }
    elseif ($statusCode -eq 401) {
        Write-Host "ERROR 401: Unauthorized" -ForegroundColor Red
        Write-Host "Token might be invalid" -ForegroundColor Yellow
    }
    elseif ($statusCode -eq 500) {
        Write-Host "ERROR 500: Server Error" -ForegroundColor Red
        Write-Host "Check Laravel logs" -ForegroundColor Yellow
    }
    else {
        Write-Host "ERROR: $($_.Exception.Message)" -ForegroundColor Red
        if ($statusCode) {
            Write-Host "Status Code: $statusCode" -ForegroundColor Yellow
        }
    }
    
    if ($_.Exception.Response) {
        try {
            $reader = New-Object System.IO.StreamReader($_.Exception.Response.GetResponseStream())
            $responseBody = $reader.ReadToEnd()
            Write-Host ""
            Write-Host "Response Body:" -ForegroundColor Gray
            Write-Host $responseBody -ForegroundColor Gray
        }
        catch {
            # Ignore
        }
    }
    
    exit 1
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Testing Complete!                     " -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
