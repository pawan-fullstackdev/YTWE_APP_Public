#!/usr/bin/env pwsh
# Master script to upload to all 4 repositories

Write-Host "`n╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "║        UPLOAD TO ALL 4 GITHUB REPOSITORIES                ║" -ForegroundColor Green
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

Write-Host "This script will upload your project to:" -ForegroundColor Yellow
Write-Host "`n📦 PRIVATE REPOSITORIES (Everything):" -ForegroundColor Cyan
Write-Host "  1. Web App:     https://github.com/pawan-fullstackdev/YTWE.git" -ForegroundColor White
Write-Host "  2. Android App: https://github.com/pawan-fullstackdev/YTWE_APP.git" -ForegroundColor White

Write-Host "`n🌍 PUBLIC REPOSITORIES (Clean code only):" -ForegroundColor Cyan
Write-Host "  3. Web App:     https://github.com/pawan-fullstackdev/YTWE_pubic.git" -ForegroundColor White
Write-Host "  4. Android App: https://github.com/pawan-fullstackdev/YTWE_APP_Public.git" -ForegroundColor White

Write-Host "`n⚠️  WARNING:" -ForegroundColor Yellow
Write-Host "  - Private repos will contain ALL files (credentials, deployment scripts)" -ForegroundColor White
Write-Host "  - Public repos will contain ONLY safe code (no credentials)" -ForegroundColor White
Write-Host "  - This will FORCE PUSH to all repositories" -ForegroundColor Red

Write-Host "`n" -ForegroundColor White
$confirm = Read-Host "Do you want to continue? (yes/no)"

if ($confirm -ne "yes") {
    Write-Host "`nAborted by user." -ForegroundColor Red
    exit 0
}

Write-Host "`n" -ForegroundColor White

# ============================================
# STEP 1: Upload to Private Repositories
# ============================================

Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║  STEP 1/2: Uploading to PRIVATE repositories...           ║" -ForegroundColor Yellow
Write-Host "╚════════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

& ".\upload-to-private-repos.ps1"

if ($LASTEXITCODE -ne 0) {
    Write-Host "`n❌ Failed to upload to private repositories" -ForegroundColor Red
    Write-Host "Please fix the errors and try again." -ForegroundColor Yellow
    exit 1
}

Write-Host "`n✅ Private repositories uploaded successfully!`n" -ForegroundColor Green
Start-Sleep -Seconds 2

# ============================================
# STEP 2: Upload to Public Repositories
# ============================================

Write-Host "╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║  STEP 2/2: Uploading to PUBLIC repositories...            ║" -ForegroundColor Yellow
Write-Host "╚════════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

& ".\upload-to-public-repos.ps1"

if ($LASTEXITCODE -ne 0) {
    Write-Host "`n❌ Failed to upload to public repositories" -ForegroundColor Red
    Write-Host "Please fix the errors and try again." -ForegroundColor Yellow
    exit 1
}

# ============================================
# FINAL SUMMARY
# ============================================

Write-Host "`n╔════════════════════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "║                  🎉 ALL UPLOADS COMPLETE! 🎉              ║" -ForegroundColor Green
Write-Host "║                                                            ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════════════════════╝`n" -ForegroundColor Cyan

Write-Host "✅ Successfully uploaded to all 4 repositories:`n" -ForegroundColor Green

Write-Host "🔒 PRIVATE REPOSITORIES:" -ForegroundColor Yellow
Write-Host "  ✓ Web App:     https://github.com/pawan-fullstackdev/YTWE" -ForegroundColor Cyan
Write-Host "  ✓ Android App: https://github.com/pawan-fullstackdev/YTWE_APP`n" -ForegroundColor Cyan

Write-Host "🌍 PUBLIC REPOSITORIES:" -ForegroundColor Yellow
Write-Host "  ✓ Web App:     https://github.com/pawan-fullstackdev/YTWE_pubic" -ForegroundColor Cyan
Write-Host "  ✓ Android App: https://github.com/pawan-fullstackdev/YTWE_APP_Public`n" -ForegroundColor Cyan

Write-Host "📋 NEXT STEPS:" -ForegroundColor Yellow
Write-Host "`n1. Verify Private Repositories:" -ForegroundColor White
Write-Host "   • Go to: https://github.com/pawan-fullstackdev?tab=repositories" -ForegroundColor Gray
Write-Host "   • Check that YTWE and YTWE_APP are marked as 🔒 Private" -ForegroundColor Gray
Write-Host "   • Verify all files are present (including .env, deployment scripts)" -ForegroundColor Gray

Write-Host "`n2. Verify Public Repositories:" -ForegroundColor White
Write-Host "   • Check that YTWE_pubic and YTWE_APP_Public are marked as 🌍 Public" -ForegroundColor Gray
Write-Host "   • Search for '.env' (should only find .env.example)" -ForegroundColor Gray
Write-Host "   • Search for 'password' (should only find bcrypt/hashing)" -ForegroundColor Gray
Write-Host "   • Verify NO deployment scripts are visible" -ForegroundColor Gray

Write-Host "`n3. Customize Public Repositories:" -ForegroundColor White
Write-Host "   • Update README.md with your details" -ForegroundColor Gray
Write-Host "   • Add topics/tags (laravel, flutter, yoga, etc.)" -ForegroundColor Gray
Write-Host "   • Add a LICENSE file" -ForegroundColor Gray
Write-Host "   • Add repository description" -ForegroundColor Gray

Write-Host "`n4. Security Check:" -ForegroundColor White
Write-Host "   • Run: .\verify-public-repos.ps1" -ForegroundColor Gray
Write-Host "   • This will check for any accidentally exposed credentials" -ForegroundColor Gray

Write-Host "`n📊 Repository Structure:" -ForegroundColor Yellow
Write-Host "  Private repos = Your working copies (keep private!)" -ForegroundColor White
Write-Host "  Public repos  = Your portfolio/showcase (safe to share)" -ForegroundColor White

Write-Host "`n🎯 Workflow Going Forward:" -ForegroundColor Yellow
Write-Host "  1. Develop in your local project" -ForegroundColor White
Write-Host "  2. Push to private repos for backup" -ForegroundColor White
Write-Host "  3. When ready to share updates, run this script again" -ForegroundColor White

Write-Host "`n✨ Your project is now on GitHub! ✨`n" -ForegroundColor Green
