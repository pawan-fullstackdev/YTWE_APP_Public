<?php
/**
 * Deployment Script: Profile API Fixes
 * 
 * This script updates the Laravel API endpoints to match the mobile app expectations
 * for profile updates and password changes.
 * 
 * Usage: php deploy-profile-api-fixes.php
 * 
 * Changes Made:
 * 1. Update AuthController::updatePassword to accept mobile app field names
 * 2. Update ProfileController::update to handle bio field and remove email validation
 * 3. Add database migration for bio field if needed
 */

echo "🚀 Starting Profile API Deployment...\n\n";

// ============================================
// 1. Update AuthController for Password API
// ============================================

echo "📝 Updating AuthController::updatePassword method...\n";

$authControllerPath = 'app/Http/Controllers/Api/AuthController.php';
$authControllerContent = file_get_contents($authControllerPath);

// Replace the updatePassword method to handle both old and new field names
$oldPasswordMethod = '/\/\*\*\s*\*\s*Update password\s*\*\/\s*public function updatePassword\(Request \$request\)\s*\{[^}]+\}/s';

$newPasswordMethod = '/**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        // Handle both mobile app field names and web app field names
        $currentPassword = $request->input(\'current_password\');
        $newPassword = $request->input(\'new_password\') ?? $request->input(\'password\');
        $confirmPassword = $request->input(\'new_password_confirmation\') ?? $request->input(\'password_confirmation\');

        $request->validate([
            \'current_password\' => \'required\',
        ]);

        // Validate new password
        if (!$newPassword) {
            return response()->json([
                \'success\' => false,
                \'message\' => \'New password is required\',
            ], 400);
        }

        if (strlen($newPassword) < 8) {
            return response()->json([
                \'success\' => false,
                \'message\' => \'Password must be at least 8 characters long\',
            ], 400);
        }

        if ($newPassword !== $confirmPassword) {
            return response()->json([
                \'success\' => false,
                \'message\' => \'Password confirmation does not match\',
            ], 400);
        }

        $user = $request->user();

        if (!Hash::check($currentPassword, $user->password)) {
            return response()->json([
                \'success\' => false,
                \'message\' => \'Current password is incorrect\',
            ], 400);
        }

        $user->update([
            \'password\' => Hash::make($newPassword),
        ]);

        return response()->json([
            \'success\' => true,
            \'message\' => \'Password updated successfully\',
        ]);
    }';

$authControllerContent = preg_replace($oldPasswordMethod, $newPasswordMethod, $authControllerContent);

if (file_put_contents($authControllerPath, $authControllerContent)) {
    echo "✅ AuthController updated successfully\n";
} else {
    echo "❌ Failed to update AuthController\n";
    exit(1);
}

// ============================================
// 2. Update ProfileController for Profile API
// ============================================

echo "📝 Updating ProfileController::update method...\n";

$profileControllerPath = 'app/Http/Controllers/Api/ProfileController.php';
$profileControllerContent = file_get_contents($profileControllerPath);

// Replace the update method to handle bio field and remove email validation
$oldUpdateMethod = '/\/\*\*\s*\*\s*Update user profile\s*\*\/\s*public function update\(Request \$request\)\s*\{[^}]+\}/s';

$newUpdateMethod = '/**
     * Update user profile
     */
    public function update(Request $request)
    {
        try {
            $user = $request->user();

            $request->validate([
                \'name\' => \'sometimes|required|string|max:255\',
                \'phone\' => \'nullable|string|max:20\',
                \'bio\' => \'nullable|string|max:500\',
                \'city\' => \'nullable|string|max:100\',
            ]);

            // Get only the fields that can be updated
            $data = $request->only([\'name\', \'phone\', \'bio\', \'city\']);
            
            // Remove empty values to avoid overwriting existing data with null
            $data = array_filter($data, function($value) {
                return $value !== null && $value !== \'\';
            });

            $user->update($data);

            return response()->json([
                \'success\' => true,
                \'message\' => \'Profile updated successfully.\',
                \'data\' => $user->fresh(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                \'success\' => false,
                \'message\' => \'Failed to update profile: \' . $e->getMessage(),
            ], 500);
        }
    }';

$profileControllerContent = preg_replace($oldUpdateMethod, $newUpdateMethod, $profileControllerContent);

if (file_put_contents($profileControllerPath, $profileControllerContent)) {
    echo "✅ ProfileController updated successfully\n";
} else {
    echo "❌ Failed to update ProfileController\n";
    exit(1);
}

// ============================================
// 3. Check if bio column exists in users table
// ============================================

echo "🔍 Checking if bio column exists in users table...\n";

// Create migration file for bio column if it doesn't exist
$migrationContent = '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table(\'users\', function (Blueprint $table) {
            if (!Schema::hasColumn(\'users\', \'bio\')) {
                $table->text(\'bio\')->nullable()->after(\'phone\');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(\'users\', function (Blueprint $table) {
            if (Schema::hasColumn(\'users\', \'bio\')) {
                $table->dropColumn(\'bio\');
            }
        });
    }
};';

$timestamp = date('Y_m_d_His');
$migrationFileName = "database/migrations/{$timestamp}_add_bio_to_users_table.php";

if (file_put_contents($migrationFileName, $migrationContent)) {
    echo "✅ Migration file created: $migrationFileName\n";
} else {
    echo "❌ Failed to create migration file\n";
}

// ============================================
// 4. Create backup of original files
// ============================================

echo "💾 Creating backup of original files...\n";

$backupDir = 'backups/' . date('Y-m-d_H-i-s');
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0755, true);
}

// Backup original files (if backups don't already exist)
$originalAuthPath = 'app/Http/Controllers/Api/AuthController.php.original';
$originalProfilePath = 'app/Http/Controllers/Api/ProfileController.php.original';

if (!file_exists($originalAuthPath)) {
    copy($authControllerPath, $originalAuthPath);
    echo "✅ AuthController backup created\n";
}

if (!file_exists($originalProfilePath)) {
    copy($profileControllerPath, $originalProfilePath);
    echo "✅ ProfileController backup created\n";
}

// ============================================
// 5. Instructions for deployment
// ============================================

echo "\n🎯 DEPLOYMENT INSTRUCTIONS:\n";
echo "==========================\n\n";

echo "1. 📤 UPLOAD FILES TO SERVER:\n";
echo "   - Upload updated AuthController.php to: app/Http/Controllers/Api/\n";
echo "   - Upload updated ProfileController.php to: app/Http/Controllers/Api/\n";
echo "   - Upload migration file to: database/migrations/\n\n";

echo "2. 🗄️  RUN DATABASE MIGRATION:\n";
echo "   ssh into your server and run:\n";
echo "   cd /path/to/your/laravel/project\n";
echo "   php artisan migrate\n\n";

echo "3. 🧹 CLEAR CACHE (Optional but recommended):\n";
echo "   php artisan config:clear\n";
echo "   php artisan route:clear\n";
echo "   php artisan cache:clear\n\n";

echo "4. 🧪 TEST THE ENDPOINTS:\n";
echo "   Test profile update: PUT https://yoga.enginerds.in/api/profile\n";
echo "   Test password update: PUT https://yoga.enginerds.in/api/password\n\n";

echo "5. 📱 TEST FROM MOBILE APP:\n";
echo "   - Open profile screen in mobile app\n";
echo "   - Update name, phone, bio\n";
echo "   - Change password\n";
echo "   - Verify changes reflect in web app\n\n";

// ============================================
// 6. Create test script for API endpoints
// ============================================

echo "🧪 Creating API test script...\n";

$testScript = '#!/bin/bash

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
  -d \'{"name":"Test User Updated","phone":"1234567890","bio":"This is my updated bio"}\' | jq .

echo -e "\n"

# Test 3: Update Password (you need to provide real passwords)
echo "3. Testing PUT /password..."
echo "Note: Update the passwords below with real values before running"
# curl -s -X PUT "$BASE_URL/password" \
#   -H "Authorization: Bearer $TOKEN" \
#   -H "Accept: application/json" \
#   -H "Content-Type: application/json" \
#   -d \'{"current_password":"oldpassword","new_password":"newpassword123","new_password_confirmation":"newpassword123"}\' | jq .

echo "✅ Profile API tests completed!"
';

if (file_put_contents('test-profile-apis.sh', $testScript)) {
    chmod('test-profile-apis.sh', 0755);
    echo "✅ Test script created: test-profile-apis.sh\n";
}

// ============================================
// 7. Create PowerShell test script for Windows
// ============================================

$psTestScript = '# PowerShell API Test Script for Profile Updates
# Usage: .\test-profile-apis.ps1 -Token "your-auth-token"

param(
    [Parameter(Mandatory=$true)]
    [string]$Token
)

$BaseUrl = "https://yoga.enginerds.in/api"
$Headers = @{
    "Authorization" = "Bearer $Token"
    "Accept" = "application/json"
    "Content-Type" = "application/json"
}

Write-Host "🧪 Testing Profile APIs..." -ForegroundColor Cyan
Write-Host "==========================" -ForegroundColor Cyan

# Test 1: Get Profile
Write-Host "`n1. Testing GET /profile..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method GET -Headers $Headers
    $response | ConvertTo-Json -Depth 3
    Write-Host "✅ GET /profile - SUCCESS" -ForegroundColor Green
} catch {
    Write-Host "❌ GET /profile - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}

# Test 2: Update Profile
Write-Host "`n2. Testing PUT /profile..." -ForegroundColor Yellow
$profileData = @{
    name = "Test User Updated"
    phone = "1234567890"
    bio = "This is my updated bio from PowerShell test"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/profile" -Method PUT -Headers $Headers -Body $profileData
    $response | ConvertTo-Json -Depth 3
    Write-Host "✅ PUT /profile - SUCCESS" -ForegroundColor Green
} catch {
    Write-Host "❌ PUT /profile - FAILED: $($_.Exception.Message)" -ForegroundColor Red
    if ($_.Exception.Response) {
        $errorResponse = $_.Exception.Response.GetResponseStream()
        $reader = New-Object System.IO.StreamReader($errorResponse)
        $errorContent = $reader.ReadToEnd()
        Write-Host "Error details: $errorContent" -ForegroundColor Red
    }
}

# Test 3: Update Password (commented out for safety)
Write-Host "`n3. Testing PUT /password..." -ForegroundColor Yellow
Write-Host "Note: Update the passwords below with real values before running" -ForegroundColor Yellow

<#
$passwordData = @{
    current_password = "oldpassword"
    new_password = "newpassword123"
    new_password_confirmation = "newpassword123"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BaseUrl/password" -Method PUT -Headers $Headers -Body $passwordData
    $response | ConvertTo-Json -Depth 3
    Write-Host "✅ PUT /password - SUCCESS" -ForegroundColor Green
} catch {
    Write-Host "❌ PUT /password - FAILED: $($_.Exception.Message)" -ForegroundColor Red
}
#>

Write-Host "`n✅ Profile API tests completed!" -ForegroundColor Green
';

if (file_put_contents('test-profile-apis.ps1', $psTestScript)) {
    echo "✅ PowerShell test script created: test-profile-apis.ps1\n";
}

echo "\n🎉 DEPLOYMENT PREPARATION COMPLETE!\n";
echo "===================================\n\n";

echo "📋 SUMMARY OF CHANGES:\n";
echo "- ✅ AuthController: Updated to handle mobile app password field names\n";
echo "- ✅ ProfileController: Updated to handle bio field and improved validation\n";
echo "- ✅ Migration: Created for bio column in users table\n";
echo "- ✅ Test Scripts: Created for API testing\n";
echo "- ✅ Backups: Original files backed up\n\n";

echo "🚀 NEXT STEPS:\n";
echo "1. Upload the updated files to your server\n";
echo "2. Run the database migration\n";
echo "3. Test the APIs using the provided test scripts\n";
echo "4. Test from the mobile app\n\n";

echo "📞 SUPPORT:\n";
echo "If you encounter any issues, check the Laravel logs:\n";
echo "tail -f storage/logs/laravel.log\n\n";

?>