# Deploy using FTP (alternative method)
Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Deploying via FTP" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# FTP Connection Details
$ftpHost = "ftp://103.127.29.89"
$ftpUser = "u912212881"
$ftpPass = "Enginerds@2024"
$remotePath = "/domains/yoga.enginerds.in/public_html"

# Create WebClient
$webclient = New-Object System.Net.WebClient
$webclient.Credentials = New-Object System.Net.NetworkCredential($ftpUser, $ftpPass)

Write-Host "Step 1: Uploading RecordingController.php..." -ForegroundColor Yellow

try {
    $localFile1 = "app/Http/Controllers/Api/RecordingController.php"
    $remoteFile1 = "$ftpHost$remotePath/app/Http/Controllers/Api/RecordingController.php"
    
    $uri = New-Object System.Uri($remoteFile1)
    $webclient.UploadFile($uri, $localFile1)
    
    Write-Host "Success: RecordingController.php uploaded" -ForegroundColor Green
} catch {
    Write-Host "Failed: $_" -ForegroundColor Red
}

Write-Host ""
Write-Host "Step 2: Uploading api.php..." -ForegroundColor Yellow

try {
    $localFile2 = "routes/api.php"
    $remoteFile2 = "$ftpHost$remotePath/routes/api.php"
    
    $uri = New-Object System.Uri($remoteFile2)
    $webclient.UploadFile($uri, $localFile2)
    
    Write-Host "Success: api.php uploaded" -ForegroundColor Green
} catch {
    Write-Host "Failed: $_" -ForegroundColor Red
}

Write-Host ""
Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Upload Complete!" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Now you need to clear cache manually:" -ForegroundColor Yellow
Write-Host "1. Login to cPanel" -ForegroundColor White
Write-Host "2. Go to Terminal or SSH" -ForegroundColor White
Write-Host "3. Run these commands:" -ForegroundColor White
Write-Host "   cd /home/u912212881/domains/yoga.enginerds.in/public_html" -ForegroundColor Gray
Write-Host "   php artisan route:clear" -ForegroundColor Gray
Write-Host "   php artisan cache:clear" -ForegroundColor Gray
Write-Host "   php artisan config:clear" -ForegroundColor Gray
Write-Host ""
