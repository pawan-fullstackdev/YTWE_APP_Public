# Verify Demo Mode Status Script

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Checking Demo Mode Status            " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check .env file
Write-Host "Checking .env file..." -ForegroundColor Yellow
if (Test-Path ".env") {
    $envContent = Get-Content ".env" | Select-String "DEMO_MODE"
    if ($envContent) {
        Write-Host "Found: $envContent" -ForegroundColor White
        if ($envContent -match "DEMO_MODE=false") {
            Write-Host "✓ Demo mode is DISABLED in .env" -ForegroundColor Green
        } elseif ($envContent -match "DEMO_MODE=true") {
            Write-Host "✗ Demo mode is ENABLED in .env" -ForegroundColor Red
        }
    } else {
        Write-Host "⚠ DEMO_MODE not found in .env (defaults to false)" -ForegroundColor Yellow
    }
} else {
    Write-Host "✗ .env file not found" -ForegroundColor Red
}

Write-Host ""

# Check .env.production file
Write-Host "Checking .env.production file..." -ForegroundColor Yellow
if (Test-Path ".env.production") {
    $envProdContent = Get-Content ".env.production" | Select-String "DEMO_MODE"
    if ($envProdContent) {
        Write-Host "Found: $envProdContent" -ForegroundColor White
        if ($envProdContent -match "DEMO_MODE=false") {
            Write-Host "✓ Demo mode is DISABLED in .env.production" -ForegroundColor Green
        } elseif ($envProdContent -match "DEMO_MODE=true") {
            Write-Host "✗ Demo mode is ENABLED in .env.production" -ForegroundColor Red
        }
    } else {
        Write-Host "⚠ DEMO_MODE not found in .env.production" -ForegroundColor Yellow
    }
} else {
    Write-Host "⚠ .env.production file not found" -ForegroundColor Yellow
}

Write-Host ""

# Check config/app.php
Write-Host "Checking config/app.php..." -ForegroundColor Yellow
if (Test-Path "config/app.php") {
    $configContent = Get-Content "config/app.php" | Select-String "demo_mode"
    if ($configContent) {
        Write-Host "✓ Demo mode configuration found in config/app.php" -ForegroundColor Green
    } else {
        Write-Host "✗ Demo mode configuration not found in config/app.php" -ForegroundColor Red
    }
} else {
    Write-Host "✗ config/app.php file not found" -ForegroundColor Red
}

Write-Host ""

# Check if artisan is available
Write-Host "Checking Laravel configuration..." -ForegroundColor Yellow
if (Test-Path "artisan") {
    Write-Host "Running: php artisan tinker --execute='echo config(\"app.demo_mode\") ? \"true\" : \"false\";'" -ForegroundColor Gray
    try {
        $result = php artisan tinker --execute='echo config("app.demo_mode") ? "true" : "false";' 2>&1
        if ($result -match "false") {
            Write-Host "✓ Demo mode is DISABLED in Laravel config" -ForegroundColor Green
        } elseif ($result -match "true") {
            Write-Host "✗ Demo mode is ENABLED in Laravel config" -ForegroundColor Red
            Write-Host "  Run: php artisan config:clear" -ForegroundColor Yellow
        } else {
            Write-Host "⚠ Could not determine demo mode status from Laravel" -ForegroundColor Yellow
            Write-Host "  Output: $result" -ForegroundColor Gray
        }
    } catch {
        Write-Host "⚠ Could not run artisan tinker" -ForegroundColor Yellow
    }
} else {
    Write-Host "⚠ artisan file not found (not in Laravel project root?)" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Verification Complete                 " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Write-Host "Recommendations:" -ForegroundColor Yellow
Write-Host "1. If demo mode is still enabled, run: .\deploy-to-live.ps1" -ForegroundColor White
Write-Host "2. Clear configuration cache: php artisan config:clear" -ForegroundColor White
Write-Host "3. Rebuild cache: php artisan config:cache" -ForegroundColor White
Write-Host "4. Restart web server if needed" -ForegroundColor White
Write-Host ""
