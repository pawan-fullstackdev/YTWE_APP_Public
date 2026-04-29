#!/bin/bash
# Deploy to Live Server Script
# This script helps deploy the application with demo mode disabled

echo "========================================"
echo "  Yoga Studio - Deploy to Live Server  "
echo "========================================"
echo ""

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo "Error: artisan file not found. Please run this script from the project root directory."
    exit 1
fi

echo "Step 1: Backing up current .env file..."
if [ -f ".env" ]; then
    cp .env ".env.backup.$(date +%Y%m%d_%H%M%S)"
    echo "✓ Backup created"
fi

echo ""
echo "Step 2: Copying production environment file..."
cp .env.production .env
echo "✓ Production .env file copied"

echo ""
echo "Step 3: Clearing configuration cache..."
php artisan config:clear
echo "✓ Configuration cache cleared"

echo ""
echo "Step 4: Clearing application cache..."
php artisan cache:clear
echo "✓ Application cache cleared"

echo ""
echo "Step 5: Clearing view cache..."
php artisan view:clear
echo "✓ View cache cleared"

echo ""
echo "Step 6: Clearing route cache..."
php artisan route:clear
echo "✓ Route cache cleared"

echo ""
echo "Step 7: Optimizing application for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo "✓ Application optimized"

echo ""
echo "Step 8: Running database migrations (if any)..."
php artisan migrate --force
echo "✓ Migrations completed"

echo ""
echo "========================================"
echo "  Deployment Complete!                  "
echo "========================================"
echo ""
echo "DEMO MODE is now DISABLED"
echo ""
echo "Next steps:"
echo "1. Test the application at: https://yoga.enginerds.in"
echo "2. Verify that all API calls are working"
echo "3. Check that Zoom meetings can be created/edited"
echo ""
echo "If you need to restart the web server:"
echo "  - Apache: sudo systemctl restart apache2"
echo "  - Nginx: sudo systemctl restart nginx"
echo "  - PHP-FPM: sudo systemctl restart php-fpm"
echo ""
