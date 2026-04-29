# ============================================
# List All Users in Live Database
# ============================================

$SSH_USER = "u757590993"
$SSH_HOST = "145.79.209.199"
$SSH_PORT = "65002"
$SERVER_PATH = "/home/u757590993/domains/enginerds.in/public_html/yoga"

Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host "LISTING ALL USERS IN LIVE DATABASE" -ForegroundColor Yellow
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""

$listUsersCmd = @"
cd $SERVER_PATH
php artisan tinker --execute="
\$users = App\Models\User::all();
echo 'Total Users: ' . \$users->count() . PHP_EOL;
echo '================================================================' . PHP_EOL;
foreach (\$users as \$user) {
    echo 'ID: ' . \$user->id . ' | Name: ' . \$user->name . ' | Email: ' . \$user->email . ' | Role: ' . \$user->role . PHP_EOL;
}
"
"@

Write-Host "Fetching users..." -ForegroundColor Blue
Write-Host ""

$result = ssh -p $SSH_PORT "${SSH_USER}@${SSH_HOST}" $listUsersCmd

Write-Host $result
Write-Host ""
Write-Host "================================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "To test API with any of these users:" -ForegroundColor Yellow
Write-Host "  .\test-api-with-auth.ps1" -ForegroundColor Cyan
Write-Host ""
Write-Host "To create a new user or reset password:" -ForegroundColor Yellow
Write-Host "  .\check-and-create-user.ps1" -ForegroundColor Cyan
Write-Host ""
