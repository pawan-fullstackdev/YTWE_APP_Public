<?php
/**
 * Quick test script to verify dashboard API endpoint
 * 
 * Usage:
 * 1. Make sure Laravel server is running
 * 2. Login to get a token
 * 3. Replace YOUR_TOKEN_HERE with actual token
 * 4. Run: php test_dashboard_api.php
 */

$baseUrl = 'http://localhost:8000/api';
$token = 'YOUR_TOKEN_HERE'; // Replace with actual token from login

// Test dashboard stats endpoint
echo "Testing Dashboard Stats API...\n";
echo "================================\n\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "$baseUrl/dashboard/stats");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $token,
    'Accept: application/json',
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Status Code: $httpCode\n";
echo "Response:\n";
echo json_encode(json_decode($response), JSON_PRETTY_PRINT);
echo "\n\n";

if ($httpCode === 200) {
    $data = json_decode($response, true);
    echo "✅ SUCCESS! Dashboard stats retrieved:\n";
    echo "   - Total Users: " . ($data['totalUsers'] ?? 'N/A') . "\n";
    echo "   - Active Subscriptions: " . ($data['activeSubscriptions'] ?? 'N/A') . "\n";
    echo "   - Monthly Revenue: Rs " . ($data['monthlyRevenue'] ?? 'N/A') . "\n";
    echo "   - Upcoming Meetings: " . ($data['upcomingMeetings'] ?? 'N/A') . "\n";
    echo "   - Today's Meetings: " . ($data['todayMeetings'] ?? 'N/A') . "\n";
    echo "   - Today's Attendance: " . ($data['todayAttendance'] ?? 'N/A') . "\n";
    echo "   - Pending Requests: " . ($data['pendingRequests'] ?? 'N/A') . "\n";
} elseif ($httpCode === 401) {
    echo "❌ ERROR: Unauthorized - Please check your token\n";
} elseif ($httpCode === 403) {
    echo "❌ ERROR: Forbidden - User must be admin\n";
} else {
    echo "❌ ERROR: Unexpected response\n";
}

echo "\n";
