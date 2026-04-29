# ============================================
# Debug Login Issue
# ============================================

$SSH_USER = "u757590993"
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SERVER_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "DEBUGGING LOGIN ISSUE" -ForegroundColor Yellow
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Enter the email to debug:" -ForegroundColor Yellow
$email = Read-Host "Email"

Write-Host ""
Write-Host "[Step 1/3] Checking if user exists..." -ForegroundColor Blue

$checkCmd = @"
cd $SERVER_PATH
php artisan tinker --execute="
\$user = App\Models\User::where('email', '$email')->first();
if (\$user) {
    echo 'USER FOUND' . PHP_EOL;
    echo 'ID: ' . \$user->id . PHP_EOL;
    echo 'Name: ' . \$user->name . PHP_EOL;
    echo 'Email: ' . \$user->email . PHP_EOL;
    echo 'Role: ' . \$user->role . PHP_EOL;
    echo 'Active: ' . (\$user->active ? 'Yes' : 'No') . PHP_EOL;
    echo 'Password Hash: ' . substr(\$user->password, 0, 20) . '...' . PHP_EOL;
} else {
    echo 'USER NOT FOUND' . PHP_EOL;
}
"
"@

$result = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $checkCmd
Write-Host $result
Write-Host ""

if ($result -match "USER NOT FOUND") {
    Write-Host "[ERROR] User does not exist in database!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Run this to create user:" -ForegroundColor Yellow
    Write-Host "  .\check-and-create-user.ps1" -ForegroundColor Cyan
    exit
}

if ($result -match "Active: No") {
    Write-Host "[ERROR] User account is deactivated!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Do you want to activate this user? (y/n)" -ForegroundColor Yellow
    $activate = Read-Host
    
    if ($activate -eq "y" -or $activate -eq "Y") {
        $activateCmd = @"
cd $SERVER_PATH
php artisan tinker --execute="
\$user = App\Models\User::where('email', '$email')->first();
\$user->active = true;
\$user->save();
echo 'USER ACTIVATED' . PHP_EOL;
"
"@
        ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $activateCmd
        Write-Host "[SUCCESS] User activated!" -ForegroundColor Green
    }
    Write-Host ""
}

Write-Host "[Step 2/3] Testing password..." -ForegroundColor Blue
Write-Host "Enter the password you're trying to use:" -ForegroundColor Yellow
$password = Read-Host "Password" -AsSecureString
$passwordPlain = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($password))

$testPasswordCmd = @"
cd $SERVER_PATH
php artisan tinker --execute="
\$user = App\Models\User::where('email', '$email')->first();
if (Hash::check('$passwordPlain', \$user->password)) {
    echo 'PASSWORD CORRECT' . PHP_EOL;
} else {
    echo 'PASSWORD INCORRECT' . PHP_EOL;
}
"
"@

$passwordResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $testPasswordCmd
Write-Host $passwordResult
Write-Host ""

if ($passwordResult -match "PASSWORD INCORRECT") {
    Write-Host "[ERROR] The password you entered is incorrect!" -ForegroundColor Red
    Write-Host ""
    Write-Host "Do you want to reset the password? (y/n)" -ForegroundColor Yellow
    $reset = Read-Host
    
    if ($reset -eq "y" -or $reset -eq "Y") {
        Write-Host "Enter new password:" -ForegroundColor Yellow
        $newPassword = Read-Host "New Password"
        
        Write-Host ""
        Write-Host "[Step 3/3] Resetting password..." -ForegroundColor Blue
        
        $resetCmd = @"
cd $SERVER_PATH
php artisan tinker --execute="
\$user = App\Models\User::where('email', '$email')->first();
\$user->password = bcrypt('$newPassword');
\$user->save();
echo 'PASSWORD RESET SUCCESSFULLY' . PHP_EOL;
"
"@
        
        $resetResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $resetCmd
        Write-Host $resetResult
        Write-Host ""
        
        if ($resetResult -match "PASSWORD RESET SUCCESSFULLY") {
            Write-Host "================================================================" -ForegroundColor Cyan
            Write-Host "[SUCCESS] Password reset successfully!" -ForegroundColor Green
            Write-Host "================================================================" -ForegroundColor Cyan
            Write-Host ""
            Write-Host "New credentials:" -ForegroundColor Yellow
            Write-Host "  Email: $email" -ForegroundColor White
            Write-Host "  Password: $newPassword" -ForegroundColor White
            Write-Host ""
            Write-Host "Test API now:" -ForegroundColor Yellow
            Write-Host "  .\test-api-with-auth.ps1" -ForegroundColor Cyan
            Write-Host ""
        }
    }
} else {
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host "[SUCCESS] Password is correct!" -ForegroundColor Green
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "The credentials are valid. Let's test the API endpoint..." -ForegroundColor Yellow
    Write-Host ""
    
    # Test actual API
    Write-Host "[Step 3/3] Testing API login endpoint..." -ForegroundColor Blue
    
    $apiBase = "https://yoga.enginerds.in/api"
    $loginBody = @{
        email = $email
        password = $passwordPlain
    } | ConvertTo-Json
    
    try {
        $apiResponse = Invoke-RestMethod -Uri "$apiBase/login" -Method POST -Body $loginBody -ContentType "application/json" -ErrorAction Stop
        
        Write-Host "[SUCCESS] API login works!" -ForegroundColor Green
        Write-Host "Token: $($apiResponse.token.Substring(0, 30))..." -ForegroundColor Cyan
        Write-Host ""
        Write-Host "Your API is working perfectly!" -ForegroundColor Green
        Write-Host ""
    } catch {
        Write-Host "[ERROR] API login failed: $($_.Exception.Message)" -ForegroundColor Red
        Write-Host ""
        Write-Host "Checking Laravel logs..." -ForegroundColor Yellow
        
        $logsCmd = "cd $SERVER_PATH && tail -20 storage/logs/laravel.log"
        $logs = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $logsCmd
        Write-Host $logs
    }
}
