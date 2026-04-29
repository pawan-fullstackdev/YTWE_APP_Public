# PowerShell Script to Upload API Files to Live Server
# Usage: .\upload-api-files.ps1

Write-Host "🚀 Uploading API Files to Live Server..." -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan

# Configuration - UPDATE THESE VALUES
$ServerHost = "your-server-ip-or-domain"
$Username = "your-ssh-username"
$ProjectPath = "/path/to/your/laravel/project"
$LocalDeploymentDir = "deployment-package-2026-04-28_09-02-12"

# Files to upload
$FilesToUpload = @{
    "AuthController.php" = "app/Http/Controllers/Api/AuthController.php"
    "ProfileController.php" = "app/Http/Controllers/Api/ProfileController.php"
}

Write-Host "`n📋 Files to upload:" -ForegroundColor Yellow
foreach ($file in $FilesToUpload.Keys) {
    Write-Host "  • $file → $($FilesToUpload[$file])" -ForegroundColor White
}

Write-Host "`n⚠️  IMPORTANT: Update the server configuration above before running!" -ForegroundColor Red
Write-Host "   - ServerHost: Your server IP or domain" -ForegroundColor Yellow
Write-Host "   - Username: Your SSH username" -ForegroundColor Yellow
Write-Host "   - ProjectPath: Path to your Laravel project on server" -ForegroundColor Yellow

Write-Host "`n🔧 Manual Upload Instructions:" -ForegroundColor Cyan
Write-Host "1. Use FTP/SFTP client (FileZilla, WinSCP, etc.)" -ForegroundColor White
Write-Host "2. Connect to your server" -ForegroundColor White
Write-Host "3. Navigate to your Laravel project directory" -ForegroundColor White
Write-Host "4. Upload files to their respective locations:" -ForegroundColor White

foreach ($file in $FilesToUpload.Keys) {
    Write-Host "   • Upload $LocalDeploymentDir\$file to $($FilesToUpload[$file])" -ForegroundColor Gray
}

Write-Host "`n5. After upload, run these commands on your server:" -ForegroundColor White
Write-Host "   php artisan config:clear" -ForegroundColor Gray
Write-Host "   php artisan route:clear" -ForegroundColor Gray
Write-Host "   php artisan cache:clear" -ForegroundColor Gray

Write-Host "`n✅ Deployment package ready in: $LocalDeploymentDir" -ForegroundColor Green
