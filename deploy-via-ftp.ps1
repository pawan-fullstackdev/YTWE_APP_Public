# PowerShell FTP Deployment Script
# Usage: .\deploy-via-ftp.ps1 -Server "your-server" -Username "your-username" -Password "your-password"

param(
    [Parameter(Mandatory=$true)]
    [string]$Server,
    
    [Parameter(Mandatory=$true)]
    [string]$Username,
    
    [Parameter(Mandatory=$true)]
    [string]$Password,
    
    [string]$RemotePath = "/public_html"
)

Write-Host "🚀 FTP Deployment to Live Server" -ForegroundColor Cyan
Write-Host "=================================" -ForegroundColor Cyan

# Check deployment package
$DeploymentDir = "deployment-package-2026-04-28_09-02-12"
if (-not (Test-Path $DeploymentDir)) {
    Write-Host "❌ Deployment package not found!" -ForegroundColor Red
    exit 1
}

# Files to upload
$FilesToUpload = @(
    @{
        Local = "$DeploymentDir/AuthController.php"
        Remote = "$RemotePath/app/Http/Controllers/Api/AuthController.php"
    },
    @{
        Local = "$DeploymentDir/ProfileController.php" 
        Remote = "$RemotePath/app/Http/Controllers/Api/ProfileController.php"
    }
)

Write-Host "📋 Files to upload:" -ForegroundColor Yellow
foreach ($file in $FilesToUpload) {
    Write-Host "  • $($file.Local) → $($file.Remote)" -ForegroundColor White
}

# Function to upload file via FTP
function Upload-FileViaFTP {
    param($LocalFile, $RemoteFile, $FtpServer, $FtpUser, $FtpPass)
    
    try {
        $FtpUri = "ftp://$FtpServer$RemoteFile"
        $FtpRequest = [System.Net.FtpWebRequest]::Create($FtpUri)
        $FtpRequest.Method = [System.Net.WebRequestMethods+Ftp]::UploadFile
        $FtpRequest.Credentials = New-Object System.Net.NetworkCredential($FtpUser, $FtpPass)
        $FtpRequest.UseBinary = $true
        $FtpRequest.UsePassive = $true
        
        # Read local file
        $FileContent = [System.IO.File]::ReadAllBytes($LocalFile)
        $FtpRequest.ContentLength = $FileContent.Length
        
        # Upload file
        $RequestStream = $FtpRequest.GetRequestStream()
        $RequestStream.Write($FileContent, 0, $FileContent.Length)
        $RequestStream.Close()
        
        # Get response
        $FtpResponse = $FtpRequest.GetResponse()
        $ResponseStatus = $FtpResponse.StatusDescription
        $FtpResponse.Close()
        
        return $true
    }
    catch {
        Write-Host "❌ Failed to upload $LocalFile`: $($_.Exception.Message)" -ForegroundColor Red
        return $false
    }
}

# Upload files
Write-Host "`n📤 Starting upload..." -ForegroundColor Cyan
$SuccessCount = 0

foreach ($file in $FilesToUpload) {
    Write-Host "Uploading $($file.Local)..." -ForegroundColor Yellow
    
    if (Upload-FileViaFTP -LocalFile $file.Local -RemoteFile $file.Remote -FtpServer $Server -FtpUser $Username -FtpPass $Password) {
        Write-Host "✅ $($file.Local) uploaded successfully" -ForegroundColor Green
        $SuccessCount++
    }
}

# Results
Write-Host "`n📊 Upload Results:" -ForegroundColor Cyan
Write-Host "Successful: $SuccessCount / $($FilesToUpload.Count)" -ForegroundColor White

if ($SuccessCount -eq $FilesToUpload.Count) {
    Write-Host "🎉 All files uploaded successfully!" -ForegroundColor Green
    
    Write-Host "`n🧹 Next: Clear server cache" -ForegroundColor Yellow
    Write-Host "SSH into your server and run:" -ForegroundColor White
    Write-Host "cd $RemotePath" -ForegroundColor Gray
    Write-Host "php artisan config:clear" -ForegroundColor Gray
    Write-Host "php artisan route:clear" -ForegroundColor Gray
    Write-Host "php artisan cache:clear" -ForegroundColor Gray
    
    Write-Host "`n🧪 Then test the APIs:" -ForegroundColor Yellow
    Write-Host ".\test-live-profile-apis.ps1 -Token `"your-token`"" -ForegroundColor Gray
    
} else {
    Write-Host "⚠️  Some files failed to upload. Please check and retry." -ForegroundColor Yellow
}

Write-Host "`n✅ Deployment script completed!" -ForegroundColor Green