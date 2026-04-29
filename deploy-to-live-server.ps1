# PowerShell Script for Live Server Deployment
# Usage: .\deploy-to-live-server.ps1

param(
    [string]$ServerHost = "yoga.enginerds.in",
    [string]$Username = "",
    [string]$Password = "",
    [string]$ProjectPath = "/home/your-username/public_html"
)

Write-Host "🚀 Starting Live Server Deployment..." -ForegroundColor Cyan
Write-Host "====================================" -ForegroundColor Cyan

# Check if deployment package exists
$DeploymentDir = "deployment-package-2026-04-28_09-02-12"
if (-not (Test-Path $DeploymentDir)) {
    Write-Host "❌ Deployment package not found: $DeploymentDir" -ForegroundColor Red
    Write-Host "Please run deploy-api-only.php first" -ForegroundColor Yellow
    exit 1
}

Write-Host "✅ Deployment package found: $DeploymentDir" -ForegroundColor Green

# Files to deploy
$FilesToDeploy = @{
    "$DeploymentDir/AuthController.php" = "app/Http/Controllers/Api/AuthController.php"
    "$DeploymentDir/ProfileController.php" = "app/Http/Controllers/Api/ProfileController.php"
}

Write-Host "`n📋 Files to deploy:" -ForegroundColor Yellow
foreach ($localFile in $FilesToDeploy.Keys) {
    $remoteFile = $FilesToDeploy[$localFile]
    Write-Host "  • $localFile → $remoteFile" -ForegroundColor White
}

# Check if WinSCP is available for automated upload
$WinSCPPath = "C:\Program Files (x86)\WinSCP\WinSCP.com"
if (Test-Path $WinSCPPath) {
    Write-Host "`n🔧 WinSCP found - Automated upload available" -ForegroundColor Green
    
    if ($Username -eq "" -or $Password -eq "") {
        Write-Host "⚠️  Please provide server credentials:" -ForegroundColor Yellow
        $Username = Read-Host "Username"
        $SecurePassword = Read-Host "Password" -AsSecureString
        $Password = [Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($SecurePassword))
    }
    
    # Create WinSCP script
    $WinSCPScript = @"
open sftp://$Username`:$Password@$ServerHost
cd $ProjectPath
"@
    
    foreach ($localFile in $FilesToDeploy.Keys) {
        $remoteFile = $FilesToDeploy[$localFile]
        $WinSCPScript += "`nput `"$localFile`" `"$remoteFile`""
    }
    
    $WinSCPScript += "`nexit"
    
    # Save script to file
    $ScriptFile = "winscp_deploy.txt"
    $WinSCPScript | Out-File -FilePath $ScriptFile -Encoding ASCII
    
    Write-Host "`n📤 Uploading files to server..." -ForegroundColor Cyan
    
    try {
        & $WinSCPPath /script=$ScriptFile
        Write-Host "✅ Files uploaded successfully!" -ForegroundColor Green
        
        # Clean up script file
        Remove-Item $ScriptFile -Force
        
    } catch {
        Write-Host "❌ Upload failed: $($_.Exception.Message)" -ForegroundColor Red
        Write-Host "Please upload files manually using FTP/SFTP client" -ForegroundColor Yellow
    }
    
} else {
    Write-Host "`n📤 Manual Upload Required" -ForegroundColor Yellow
    Write-Host "WinSCP not found. Please upload files manually:" -ForegroundColor White
    
    foreach ($localFile in $FilesToDeploy.Keys) {
        $remoteFile = $FilesToDeploy[$localFile]
        Write-Host "  • Upload: $localFile" -ForegroundColor Gray
        Write-Host "    To: $remoteFile" -ForegroundColor Gray
        Write-Host ""
    }
}

# Create SSH commands for cache clearing
Write-Host "`n🧹 Cache Clearing Commands" -ForegroundColor Cyan
Write-Host "Run these commands on your server after upload:" -ForegroundColor White

$SSHCommands = @"
cd $ProjectPath
php artisan config:clear
php artisan route:clear
php artisan cache:clear
"@

Write-Host $SSHCommands -ForegroundColor Gray

# Save SSH commands to file for easy copy-paste
$SSHCommands | Out-File -FilePath "ssh-commands.txt" -Encoding UTF8
Write-Host "`n💾 SSH commands saved to: ssh-commands.txt" -ForegroundColor Green

# Test API endpoints after deployment
Write-Host "`n🧪 API Testing" -ForegroundColor Cyan
Write-Host "After deployment, test the APIs using:" -ForegroundColor White
Write-Host ".\test-live-profile-apis.ps1 -Token `"your-auth-token`"" -ForegroundColor Gray

Write-Host "`n🎉 Deployment Process Complete!" -ForegroundColor Green
Write-Host "=================================" -ForegroundColor Green

Write-Host "`n📋 Next Steps:" -ForegroundColor Yellow
Write-Host "1. ✅ Files prepared for upload" -ForegroundColor White
Write-Host "2. 📤 Upload files (automated or manual)" -ForegroundColor White
Write-Host "3. 🧹 Clear server cache using ssh-commands.txt" -ForegroundColor White
Write-Host "4. 🧪 Test APIs using test-live-profile-apis.ps1" -ForegroundColor White
Write-Host "5. 📱 Test from mobile app" -ForegroundColor White

Write-Host "`n🎯 Expected Result:" -ForegroundColor Cyan
Write-Host "Mobile app profile updates will sync with web app!" -ForegroundColor Green