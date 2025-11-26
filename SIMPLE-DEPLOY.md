# 🚀 Simple YTWP Deployment Commands

## Copy and paste these commands one by one

### Step 1: Test SSH Connection
```bash
ssh -p 65002 u757590993@145.79.209.199
```
*Enter your password when prompted*

### Step 2: Once connected, find your directory
```bash
pwd
ls -la
```

### Step 3: Navigate to subdomain directory
```bash
# Try this first:
cd domains/app.yogatimewithprachi.com/public_html

# If that doesn't work, try:
cd public_html

# Check where you are:
pwd
```

### Step 4: Create project directory
```bash
mkdir ytwp
cd ytwp
pwd
```

### Step 5: Exit SSH (we'll upload files from your computer)
```bash
exit
```

---

## Upload Files from Your Computer

### Open a NEW PowerShell window and run:

```powershell
cd \\nerds\laragon\www\ytwp

# Create a deployment archive (excluding large folders)
tar -czf ytwp-deploy.tar.gz --exclude='node_modules' --exclude='vendor' --exclude='.git' --exclude='tests' --exclude='.env' --exclude='storage/logs/*' .

# Upload the archive (replace PATH with the path from Step 4)
scp -P 65002 ytwp-deploy.tar.gz u757590993@145.79.209.199:~/domains/app.yogatimewithprachi.com/public_html/ytwp/
```

---

## Back on the Server

### Step 6: SSH back into the server
```bash
ssh -p 65002 u757590993@145.79.209.199
```

### Step 7: Navigate to project and extract files
```bash
cd domains/app.yogatimewithprachi.com/public_html/ytwp
tar -xzf ytwp-deploy.tar.gz
rm ytwp-deploy.tar.gz
ls -la
```

### Step 8: Install Composer dependencies
```bash
composer install --optimize-autoloader --no-dev
```

### Step 9: Setup environment file
```bash
cp .env.example .env
nano .env
```

**Edit these values in .env:**
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://app.yogatimewithprachi.com`
- Database credentials (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
- Email settings (MAIL_USERNAME, MAIL_PASSWORD)
- API keys (RAZORPAY_KEY, RAZORPAY_SECRET, ZOOM_CLIENT_ID, etc.)

*Save: Ctrl+X, then Y, then Enter*

### Step 10: Generate application key
```bash
php artisan key:generate
```

### Step 11: Create database
```bash
mysql -u your_username -p
```
```sql
CREATE DATABASE ytwp_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
SHOW DATABASES;
EXIT;
```

### Step 12: Run migrations
```bash
php artisan migrate --force
```

### Step 13: Build assets (if npm is available)
```bash
npm install
npm run build
```

*If npm is not available, you'll need to build locally and upload the `public/build` folder*

### Step 14: Create storage symlink
```bash
php artisan storage:link
```

### Step 15: Set permissions
```bash
chmod -R 775 storage bootstrap/cache
```

### Step 16: Optimize application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 17: Setup cron job
```bash
crontab -e
```

Add this line:
```
* * * * * cd ~/domains/app.yogatimewithprachi.com/public_html/ytwp && php artisan schedule:run >> /dev/null 2>&1
```

*Save and exit*

---

## Configure in Hostinger Control Panel

1. Log in to Hostinger Control Panel
2. Go to **Websites** → **Manage**
3. Select `app.yogatimewithprachi.com`
4. Go to **Advanced** → **Document Root**
5. Set to: `/domains/app.yogatimewithprachi.com/public_html/ytwp/public`
6. Save

7. Go to **SSL**
8. Install SSL certificate for `app.yogatimewithprachi.com`
9. Enable **Force HTTPS**

---

## Test Your Deployment

```bash
# Check if site is accessible
curl -I https://app.yogatimewithprachi.com

# View logs
tail -f storage/logs/laravel.log
```

---

## ✅ Deployment Complete!

Your application should now be live at:
**https://app.yogatimewithprachi.com**

---

## Quick Troubleshooting

### 500 Error?
```bash
tail -n 50 storage/logs/laravel.log
chmod -R 775 storage bootstrap/cache
php artisan optimize:clear
```

### Database connection error?
```bash
cat .env | grep DB_
mysql -u username -p database_name
```

### Assets not loading?
Build locally and upload:
```powershell
# On your local machine
cd \\nerds\laragon\www\ytwp
npm run build

# Upload public/build folder
scp -P 65002 -r public/build u757590993@145.79.209.199:~/domains/app.yogatimewithprachi.com/public_html/ytwp/public/
```
