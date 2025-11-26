# 🚀 Quick Deployment Steps for YTWP

## Your Server Details
- **IP**: 145.79.209.199
- **Port**: 65002
- **Username**: u757590993
- **Subdomain**: app.yogatimewithprachi.com

---

## Method 1: Using Deployment Script (Recommended)

### For Linux/Mac/Git Bash:
```bash
cd /path/to/ytwp
chmod +x deploy-to-hostinger.sh
./deploy-to-hostinger.sh
```

### For Windows PowerShell:
```powershell
cd \\nerds\laragon\www\ytwp
bash deploy-to-hostinger.sh
```

---

## Method 2: Manual Step-by-Step Deployment

### Step 1: Connect to Server
```bash
ssh -p 65002 u757590993@145.79.209.199
```

### Step 2: Create Project Directory
```bash
# Find your subdomain directory
cd ~
ls -la
cd domains/app.yogatimewithprachi.com/public_html

# Create project directory
mkdir ytwp
cd ytwp
pwd
```

### Step 3: Upload Files from Local Machine

**Option A: Using SCP (from your Windows machine)**
```powershell
# Open new PowerShell window
cd \\nerds\laragon\www\ytwp

# Upload files (replace /path/to/server/ytwp with actual path from Step 2)
scp -P 65002 -r * u757590993@145.79.209.199:~/domains/app.yogatimewithprachi.com/public_html/ytwp/
```

**Option B: Using Git (on server)**
```bash
# On server, in ytwp directory
git clone https://your-github-repo-url.git .
```

**Option C: Using FileZilla/WinSCP**
- Host: 145.79.209.199
- Port: 65002
- Username: u757590993
- Password: [your password]
- Upload all files to: `/domains/app.yogatimewithprachi.com/public_html/ytwp/`

### Step 4: Install Dependencies (on server)
```bash
cd ~/domains/app.yogatimewithprachi.com/public_html/ytwp

# Install Composer dependencies
composer install --optimize-autoloader --no-dev

# Install Node dependencies and build
npm install
npm run build
```

### Step 5: Configure Environment
```bash
# Copy environment file
cp .env.example .env

# Edit .env file
nano .env
```

**Update these values in .env:**
```env
APP_NAME="Yoga Time With Prachi"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://app.yogatimewithprachi.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=your_email@yogatimewithprachi.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=your_email@yogatimewithprachi.com
MAIL_FROM_NAME="${APP_NAME}"

# Add your API keys
RAZORPAY_KEY=your_key
RAZORPAY_SECRET=your_secret
ZOOM_CLIENT_ID=your_id
ZOOM_CLIENT_SECRET=your_secret
ZOOM_ACCOUNT_ID=your_account_id
```

Save: `Ctrl+X`, then `Y`, then `Enter`

### Step 6: Generate Application Key
```bash
php artisan key:generate
```

### Step 7: Create Database
```bash
# Login to MySQL
mysql -u your_username -p

# Create database
CREATE DATABASE ytwp_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### Step 8: Run Migrations
```bash
php artisan migrate --force
```

### Step 9: Setup Storage
```bash
# Create storage symlink
php artisan storage:link

# Set permissions
chmod -R 775 storage bootstrap/cache
```

### Step 10: Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 11: Configure Document Root

**In Hostinger Control Panel:**
1. Go to Websites → Manage
2. Select `app.yogatimewithprachi.com`
3. Go to Advanced → Document Root
4. Set to: `/domains/app.yogatimewithprachi.com/public_html/ytwp/public`
5. Save

### Step 12: Setup Cron Job
```bash
# Edit crontab
crontab -e

# Add this line:
* * * * * cd ~/domains/app.yogatimewithprachi.com/public_html/ytwp && php artisan schedule:run >> /dev/null 2>&1

# Save and exit
```

### Step 13: Enable SSL

**In Hostinger Control Panel:**
1. Go to SSL
2. Select `app.yogatimewithprachi.com`
3. Install SSL certificate (Let's Encrypt)
4. Enable Force HTTPS

### Step 14: Test Deployment
```bash
# Test homepage
curl -I https://app.yogatimewithprachi.com

# Check logs
tail -n 50 storage/logs/laravel.log
```

---

## Quick Commands Reference

### Connect to Server
```bash
ssh -p 65002 u757590993@145.79.209.199
```

### Navigate to Project
```bash
cd ~/domains/app.yogatimewithprachi.com/public_html/ytwp
```

### View Logs
```bash
tail -f storage/logs/laravel.log
```

### Clear Cache
```bash
php artisan optimize:clear
```

### Rebuild Cache
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Troubleshooting

### If you get 500 Error:
```bash
tail -n 100 storage/logs/laravel.log
chmod -R 775 storage bootstrap/cache
php artisan optimize:clear
```

### If database connection fails:
```bash
cat .env | grep DB_
mysql -u username -p -h localhost database_name
```

### If assets don't load:
```bash
npm run build
ls -la public/build/
```

---

## Need Help?

If you encounter any issues, check:
1. Laravel logs: `storage/logs/laravel.log`
2. PHP version: `php -v` (should be 8.0+)
3. File permissions: `ls -la storage/`
4. Environment config: `cat .env`

---

**Ready to deploy!** Start with Method 1 (deployment script) or follow Method 2 step-by-step.
