#!/bin/bash

# ============================================
# Laravel Production Deployment Script
# ============================================
# This script deploys your Laravel application to production
# Usage: bash deploy.sh
# ============================================

set -e  # Exit on any error

echo "🚀 Starting deployment to production..."

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# ============================================
# Configuration - UPDATE THESE VALUES
# ============================================
SERVER_USER="your_ssh_username"
SERVER_HOST="your_server_ip_or_domain"
SERVER_PATH="/home/your_username/public_html"  # or /var/www/html
SSH_PORT="22"

echo -e "${BLUE}📋 Deployment Configuration:${NC}"
echo "Server: $SERVER_USER@$SERVER_HOST"
echo "Path: $SERVER_PATH"
echo ""

# ============================================
# Step 1: Pre-deployment checks
# ============================================
echo -e "${BLUE}🔍 Running pre-deployment checks...${NC}"

# Check if .env.production exists
if [ ! -f ".env.production" ]; then
    echo -e "${RED}❌ Error: .env.production file not found!${NC}"
    exit 1
fi

# Check if composer.json exists
if [ ! -f "composer.json" ]; then
    echo -e "${RED}❌ Error: composer.json not found! Are you in the project root?${NC}"
    exit 1
fi

echo -e "${GREEN}✅ Pre-deployment checks passed${NC}"

# ============================================
# Step 2: Build frontend assets
# ============================================
echo -e "${BLUE}🏗️  Building frontend assets...${NC}"
npm install
npm run build

echo -e "${GREEN}✅ Frontend assets built${NC}"

# ============================================
# Step 3: Create deployment package
# ============================================
echo -e "${BLUE}📦 Creating deployment package...${NC}"

# Create temporary directory
TEMP_DIR="deploy_$(date +%Y%m%d_%H%M%S)"
mkdir -p $TEMP_DIR

# Copy files (excluding unnecessary files)
rsync -av --progress \
    --exclude='.git' \
    --exclude='node_modules' \
    --exclude='.env' \
    --exclude='.env.local' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/views/*' \
    --exclude='tests' \
    --exclude='deploy_*' \
    --exclude='*.md' \
    --exclude='.editorconfig' \
    --exclude='yoga_studio_app' \
    ./ $TEMP_DIR/

# Copy production environment file
cp .env.production $TEMP_DIR/.env

echo -e "${GREEN}✅ Deployment package created${NC}"

# ============================================
# Step 4: Upload to server
# ============================================
echo -e "${BLUE}📤 Uploading files to server...${NC}"

# Create backup on server first
ssh -p $SSH_PORT $SERVER_USER@$SERVER_HOST "cd $SERVER_PATH && tar -czf backup_$(date +%Y%m%d_%H%M%S).tar.gz . || true"

# Upload files
rsync -avz --progress -e "ssh -p $SSH_PORT" \
    $TEMP_DIR/ \
    $SERVER_USER@$SERVER_HOST:$SERVER_PATH/

echo -e "${GREEN}✅ Files uploaded${NC}"

# ============================================
# Step 5: Run deployment commands on server
# ============================================
echo -e "${BLUE}⚙️  Running deployment commands on server...${NC}"

ssh -p $SSH_PORT $SERVER_USER@$SERVER_HOST "cd $SERVER_PATH && bash -s" << 'ENDSSH'
    echo "📦 Installing Composer dependencies..."
    composer install --no-dev --optimize-autoloader --no-interaction
    
    echo "🔧 Setting permissions..."
    chmod -R 755 storage bootstrap/cache
    
    echo "🗄️  Running database migrations..."
    php artisan migrate --force
    
    echo "🧹 Clearing caches..."
    php artisan config:clear
    php artisan cache:clear
    php artisan route:clear
    php artisan view:clear
    
    echo "📝 Caching configuration..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    
    echo "🔗 Creating storage link..."
    php artisan storage:link || true
    
    echo "✅ Deployment commands completed!"
ENDSSH

echo -e "${GREEN}✅ Server commands executed${NC}"

# ============================================
# Step 6: Cleanup
# ============================================
echo -e "${BLUE}🧹 Cleaning up...${NC}"
rm -rf $TEMP_DIR

echo ""
echo -e "${GREEN}🎉 Deployment completed successfully!${NC}"
echo ""
echo -e "${BLUE}📱 Next steps for mobile app:${NC}"
echo "1. Update yoga_studio_app/lib/services/api_service.dart"
echo "2. Change baseUrl to: 'https://yoga.enginerds.in/api'"
echo "3. Rebuild your Flutter app"
echo ""
echo -e "${BLUE}🔗 Your API is now live at:${NC}"
echo "https://yoga.enginerds.in/api"
echo ""
echo -e "${BLUE}🧪 Test your API:${NC}"
echo "curl https://yoga.enginerds.in/api/plans"
