# ============================================
# Check User and Create Test User if Needed
# ============================================

$SSH_USER = "u757590993"
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SERVER_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "CHECKING USER IN LIVE DATABASE" -ForegroundColor Yellow
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Enter the email you want to check/create:" -ForegroundColor Yellow
$email = Read-Host "Email"

Write-Host ""
Write-Host "[Step 1/2] Checking if user exists..." -ForegroundColor Blue

$checkUserCmd = @"
cd $SERVER_PATH
php artisan tinker --execute="
\$user = App\Models\User::where('email', '$email')->first();
if (\$user) {
    echo 'USER FOUND:' . PHP_EOL;
    echo 'ID: ' . \$user->id . PHP_EOL;
    echo 'Name: ' . \$user->name . PHP_EOL;
    echo 'Email: ' . \$user->email . PHP_EOL;
    echo 'Role: ' . \$user->role . PHP_EOL;
} else {
    echo 'USER NOT FOUND' . PHP_EOL;
}
"
"@

$result = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $checkUserCmd

Write-Host $result
Write-Host ""

if ($result -match "USER NOT FOUND") {
    Write-Host "[INFO] User does not exist. Creating new user..." -ForegroundColor Yellow
    Write-Host ""
    
    Write-Host "Enter details for new user:" -ForegroundColor Yellow
    $name = Read-Host "Name"
    $password = Read-Host "Password"
    $role = Read-Host "Role (user/admin)" 
    
    if (-not $role) { $role = "user" }
    
    Write-Host ""
    Write-Host "[Step 2/2] Creating user..." -ForegroundColor Blue
    
    $createUserCmd = @"
cd $SERVER_PATH
php artisan tinker --execute="
\$user = new App\Models\User();
\$user->name = '$name';
\$user->email = '$email';
\$user->password = bcrypt('$password');
\$user->role = '$role';
\$user->save();
echo 'USER CREATED SUCCESSFULLY' . PHP_EOL;
echo 'ID: ' . \$user->id . PHP_EOL;
echo 'Name: ' . \$user->name . PHP_EOL;
echo 'Email: ' . \$user->email . PHP_EOL;
echo 'Role: ' . \$user->role . PHP_EOL;
"
"@
    
    $createResult = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $createUserCmd
    Write-Host $createResult
    Write-Host ""
    
    if ($createResult -match "USER CREATED SUCCESSFULLY") {
        Write-Host "================================================================" -ForegroundColor Cyan
        Write-Host "[SUCCESS] User created successfully!" -ForegroundColor Green
        Write-Host "================================================================" -ForegroundColor Cyan
        Write-Host ""
        Write-Host "You can now login with:" -ForegroundColor Yellow
        Write-Host "  Email: $email" -ForegroundColor White
        Write-Host "  Password: $password" -ForegroundColor White
        Write-Host ""
        Write-Host "Test API now:" -ForegroundColor Yellow
        Write-Host "  .\test-api-with-auth.ps1" -ForegroundColor Cyan
        Write-Host ""
    } else {
        Write-Host "[ERROR] Failed to create user" -ForegroundColor Red
    }
} else {
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host "[INFO] User exists in database" -ForegroundColor Green
    Write-Host "================================================================" -ForegroundColor Cyan
    Write-Host ""
    Write-Host "If login is failing, the password might be incorrect." -ForegroundColor Yellow
    Write-Host ""
    Write-Host "Do you want to reset the password? (y/n)" -ForegroundColor Yellow
    $reset = Read-Host
    
    if ($reset -eq "y" -or $reset -eq "Y") {
        $newPassword = Read-Host "Enter new password"
        
        Write-Host ""
        Write-Host "Resetting password..." -ForegroundColor Blue
        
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
            Write-Host "You can now login with:" -ForegroundColor Yellow
            Write-Host "  Email: $email" -ForegroundColor White
            Write-Host "  Password: $newPassword" -ForegroundColor White
            Write-Host ""
            Write-Host "Test API now:" -ForegroundColor Yellow
            Write-Host "  .\test-api-with-auth.ps1" -ForegroundColor Cyan
            Write-Host ""
        }
    }
}
