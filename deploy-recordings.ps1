# Deploy Recordings Feature to Live Server
Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Deploying Recordings Feature" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

$sshHost = "103.127.29.89"
$sshUser = "u912212881"
$sshPass = "Enginerds@2024"
$remotePath = "/home/u912212881/domains/yoga.enginerds.in/public_html"

Write-Host "Step 1: Uploading RecordingController.php..." -ForegroundColor Yellow
Write-Host ""

$localFile1 = "app/Http/Controllers/Api/RecordingController.php"
$remoteFile1 = "$remotePath/app/Http/Controllers/Api/RecordingController.php"

Write-Host "Creating directory..." -ForegroundColor Gray
& plink -ssh -batch -pw $sshPass "$sshUser@$sshHost" "mkdir -p $remotePath/app/Http/Controllers/Api" 2>&1 | Out-Null

Write-Host "Uploading file..." -ForegroundColor Gray
& pscp -batch -pw $sshPass $localFile1 "${sshUser}@${sshHost}:${remoteFile1}"

if ($LASTEXITCODE -eq 0) {
    Write-Host "Success: RecordingController.php uploaded" -ForegroundColor Green
} else {
    Write-Host "Failed to upload RecordingController.php" -ForegroundColor Red
}

Write-Host ""
Write-Host "Step 2: Uploading api.php..." -ForegroundColor Yellow
Write-Host ""

$localFile2 = "routes/api.php"
$remoteFile2 = "$remotePath/routes/api.php"

Write-Host "Uploading file..." -ForegroundColor Gray
& pscp -batch -pw $sshPass $localFile2 "${sshUser}@${sshHost}:${remoteFile2}"

if ($LASTEXITCODE -eq 0) {
    Write-Host "Success: api.php uploaded" -ForegroundColor Green
} else {
    Write-Host "Failed to upload api.php" -ForegroundColor Red
}

Write-Host ""
Write-Host "Step 3: Clearing Laravel cache..." -ForegroundColor Yellow
Write-Host ""

Write-Host "Clearing route cache..." -ForegroundColor Gray
& plink -ssh -batch -pw $sshPass "$sshUser@$sshHost" "cd $remotePath; php artisan route:clear"

Write-Host "Clearing application cache..." -ForegroundColor Gray
& plink -ssh -batch -pw $sshPass "$sshUser@$sshHost" "cd $remotePath; php artisan cache:clear"

Write-Host "Clearing config cache..." -ForegroundColor Gray
& plink -ssh -batch -pw $sshPass "$sshUser@$sshHost" "cd $remotePath; php artisan config:clear"

Write-Host "Clearing view cache..." -ForegroundColor Gray
& plink -ssh -batch -pw $sshPass "$sshUser@$sshHost" "cd $remotePath; php artisan view:clear"

Write-Host "Success: Cache cleared" -ForegroundColor Green

Write-Host ""
Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Deployment Complete!" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "API is now available at:" -ForegroundColor Green
Write-Host "https://yoga.enginerds.in/api/recordings" -ForegroundColor White
Write-Host ""
