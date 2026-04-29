# Test Recordings API Script
# This script tests the recordings API endpoints

$baseUrl = "https://yoga.enginerds.in/api"
$token = "YOUR_TOKEN_HERE"  # Replace with actual token from login

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Testing Recordings API" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# Test 1: Get All Recordings
Write-Host "Test 1: GET /api/recordings" -ForegroundColor Yellow
Write-Host "Fetching all recordings..." -ForegroundColor Gray

try {
    $headers = @{
        "Authorization" = "Bearer $token"
        "Accept" = "application/json"
    }
    
    $response = Invoke-RestMethod -Uri "$baseUrl/recordings" -Method Get -Headers $headers
    
    Write-Host "✓ Success!" -ForegroundColor Green
    Write-Host "Total Recordings: $($response.stats.total_recordings)" -ForegroundColor Green
    Write-Host "Available Recordings: $($response.stats.available_recordings)" -ForegroundColor Green
    Write-Host ""
    
    if ($response.data.Count -gt 0) {
        Write-Host "First Recording:" -ForegroundColor Cyan
        $firstRecording = $response.data[0]
        Write-Host "  ID: $($firstRecording.id)" -ForegroundColor White
        Write-Host "  Topic: $($firstRecording.topic)" -ForegroundColor White
        Write-Host "  Meeting Topic: $($firstRecording.meeting_topic)" -ForegroundColor White
        Write-Host "  Recorded At: $($firstRecording.recorded_at_formatted)" -ForegroundColor White
        Write-Host "  Status: $($firstRecording.status)" -ForegroundColor White
        Write-Host ""
        
        # Save first recording ID for next test
        $recordingId = $firstRecording.id
        
        # Test 2: Get Single Recording
        Write-Host "Test 2: GET /api/recordings/$recordingId" -ForegroundColor Yellow
        Write-Host "Fetching single recording..." -ForegroundColor Gray
        
        $singleResponse = Invoke-RestMethod -Uri "$baseUrl/recordings/$recordingId" -Method Get -Headers $headers
        
        Write-Host "✓ Success!" -ForegroundColor Green
        Write-Host "Recording Details:" -ForegroundColor Cyan
        Write-Host "  ID: $($singleResponse.data.id)" -ForegroundColor White
        Write-Host "  Topic: $($singleResponse.data.topic)" -ForegroundColor White
        Write-Host "  Status: $($singleResponse.data.status)" -ForegroundColor White
        Write-Host "  Play URL: $($singleResponse.data.play_url)" -ForegroundColor White
        Write-Host ""
    } else {
        Write-Host "No recordings found in the system" -ForegroundColor Yellow
        Write-Host ""
    }
    
} catch {
    Write-Host "✗ Error!" -ForegroundColor Red
    Write-Host "Status Code: $($_.Exception.Response.StatusCode.value__)" -ForegroundColor Red
    Write-Host "Error Message: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
}

# Test 3: Search Recordings
Write-Host "Test 3: GET /api/recordings?search=yoga" -ForegroundColor Yellow
Write-Host "Searching recordings..." -ForegroundColor Gray

try {
    $searchResponse = Invoke-RestMethod -Uri "$baseUrl/recordings?search=yoga" -Method Get -Headers $headers
    
    Write-Host "✓ Success!" -ForegroundColor Green
    Write-Host "Search Results: $($searchResponse.data.Count) recordings found" -ForegroundColor Green
    Write-Host ""
    
} catch {
    Write-Host "✗ Error!" -ForegroundColor Red
    Write-Host "Error Message: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
}

# Test 4: Sync Recordings
Write-Host "Test 4: POST /api/recordings/sync" -ForegroundColor Yellow
Write-Host "Syncing recordings from Zoom..." -ForegroundColor Gray

try {
    $syncResponse = Invoke-RestMethod -Uri "$baseUrl/recordings/sync" -Method Post -Headers $headers
    
    Write-Host "✓ Success!" -ForegroundColor Green
    Write-Host "Message: $($syncResponse.message)" -ForegroundColor Green
    Write-Host ""
    
} catch {
    Write-Host "✗ Error!" -ForegroundColor Red
    Write-Host "Error Message: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host ""
}

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Testing Complete!" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Note: Replace 'YOUR_TOKEN_HERE' with your actual authentication token" -ForegroundColor Yellow
Write-Host "You can get the token by logging in through the mobile app or web interface" -ForegroundColor Yellow
