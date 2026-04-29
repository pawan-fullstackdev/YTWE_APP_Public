#!/bin/bash

# API Test Script for Profile Updates
# Usage: ./test-profile-apis.sh <your-auth-token>

if [ -z "$1" ]; then
    echo "Usage: $0 <auth-token>"
    echo "Example: $0 1|abc123def456..."
    exit 1
fi

TOKEN="$1"
BASE_URL="https://yoga.enginerds.in/api"

echo "🧪 Testing Profile APIs..."
echo "=========================="

# Test 1: Get Profile
echo "1. Testing GET /profile..."
curl -s -X GET "$BASE_URL/profile" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" | jq .

echo -e "\n"

# Test 2: Update Profile
echo "2. Testing PUT /profile..."
curl -s -X PUT "$BASE_URL/profile" \
  -H "Authorization: Bearer $TOKEN" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User Updated","phone":"1234567890","bio":"This is my updated bio"}' | jq .

echo -e "\n"

# Test 3: Update Password (you need to provide real passwords)
echo "3. Testing PUT /password..."
echo "Note: Update the passwords below with real values before running"
# curl -s -X PUT "$BASE_URL/password" \
#   -H "Authorization: Bearer $TOKEN" \
#   -H "Accept: application/json" \
#   -H "Content-Type: application/json" \
#   -d '{"current_password":"oldpassword","new_password":"newpassword123","new_password_confirmation":"newpassword123"}' | jq .

echo "✅ Profile API tests completed!"
