#!/bin/bash

# YTWP Deployment Script for Hostinger
# Domain: app.yogatimewithprachi.com
# Server: 145.79.209.199:65002
# Username: u757590993

echo "========================================="
echo "YTWP Hostinger Deployment Script"
echo "========================================="
echo ""

# SSH Connection Details
SSH_HOST="145.79.209.199"
SSH_PORT="65002"
SSH_USER="u757590993"
SSH_TARGET="$SSH_USER@$SSH_HOST"

# Project Details
PROJECT_NAME="ytwp"
SUBDOMAIN="app.yogatimewithprachi.com"

echo "Step 1: Testing SSH Connection..."
ssh -p $SSH_PORT $SSH_TARGET "echo 'SSH Connection Successful!'"

if [ $? -ne 0 ]; then
    echo "ERROR: SSH connection failed. Please check your credentials."
    exit 1
fi

echo ""
echo "Step 2: Checking server environment..."
ssh -p $SSH_PORT $SSH_TARGET "php -v && composer --version && mysql --version"

echo ""
echo "Step 3: Creating project directory..."
ssh -p $SSH_PORT $SSH_TARGET "mkdir -p ~/domains/$SUBDOMAIN/public_html/$PROJECT_NAME && cd ~/domains/$SUBDOMAIN/public_html/$PROJECT_NAME && pwd"

echo ""
echo "Step 4: Uploading project files (excluding node_modules and vendor)..."
rsync -avz -e "ssh -p $SSH_PORT" \
    --exclude 'node_modules' \
    --exclude 'vendor' \
    --exclude '.git' \
    --exclude '.env' \
    --exclude 'storage/logs/*' \
    --exclude 'storage/framework/cache/*' \
    --exclude 'storage/framework/sessions/*' \
    --exclude 'storage/framework/views/*' \
    --progress \
    ./ $SSH_TARGET:~/domains/$SUBDOMAIN/public_html/$PROJECT_NAME/

echo ""
echo "Step 5: Installing Composer dependencies..."
ssh -p $SSH_PORT $SSH_TARGET "cd ~/domains/$SUBDOMAIN/public_html/$PROJECT_NAME && composer install --optimize-autoloader --no-dev"

echo ""
echo "Step 6: Setting up environment file..."
ssh -p $SSH_PORT $SSH_TARGET "cd ~/domains/$SUBDOMAIN/public_html/$PROJECT_NAME && cp .env.example .env"

echo ""
echo "========================================="
echo "MANUAL CONFIGURATION REQUIRED"
echo "========================================="
echo ""
echo "Please SSH into your server and complete these steps:"
echo ""
echo "1. Edit .env file with your credentials:"
echo "   ssh -p $SSH_PORT $SSH_TARGET"
echo "   cd ~/domains/$SUBDOMAIN/public_html/$PROJECT_NAME"
echo "   nano .env"
echo ""
echo "2. Generate application key:"
echo "   php artisan key:generate"
echo ""
echo "3. Run database migrations:"
echo "   php artisan migrate --force"
echo ""
echo "4. Create storage symlink:"
echo "   php artisan storage:link"
echo ""
echo "5. Set permissions:"
echo "   chmod -R 775 storage bootstrap/cache"
echo ""
echo "6. Optimize application:"
echo "   php artisan config:cache"
echo "   php artisan route:cache"
echo "   php artisan view:cache"
echo ""
echo "7. Setup cron job:"
echo "   crontab -e"
echo "   Add: * * * * * cd ~/domains/$SUBDOMAIN/public_html/$PROJECT_NAME && php artisan schedule:run >> /dev/null 2>&1"
echo ""
echo "========================================="
