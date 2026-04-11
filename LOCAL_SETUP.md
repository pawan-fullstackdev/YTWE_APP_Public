# Project Analysis & Local Setup Guide

I've analyzed your project and identified the causes for the large file size and the steps needed to run it on `localhost`.

## 1. Why is the project size 2GB+?

The bulk of your project's size comes from the following directory:
- **`storage/app/backups`**: **~1.7GB**
  - This folder contains daily SQL database dumps and several large compressed files of your code (e.g., `code-backup-*.tar.gz`).
  - To reduce the size, you can safely delete or move these files out of the project folder.

- **`.git` folder**: **~325MB**
  - This is your version history. It's a bit large but common for active projects.

## 2. Local Setup for `localhost`

I have already created a `.env` file for you with the following configurations:
- **`APP_URL=http://localhost:8000`**
- **`DB_DATABASE=ytw`**
- **`DB_USERNAME=root`** (Default for Laragon/XAMPP)

### Steps to Run locally:

Since `php` isn't in your system path, you should run these commands from your local server terminal (e.g., **Laragon terminal** or **XAMPP shell**):

**1. Install Backend Dependencies:**
```bash
composer install
```

**2. Generate Application Key:**
```bash
php artisan key:generate
```

**3. Create Storage Link (for images to show up):**
```bash
php artisan storage:link
```

**4. Install Frontend Dependencies:**
```bash
npm install
```

**5. Start the Application:**
Open two terminals and run:
- **Terminal 1 (Backend):** `php artisan serve`
- **Terminal 2 (Frontend/Vite):** `npm run dev`

You can then access the app at [http://localhost:8000](http://localhost:8000).

### Recommended Cleanup:
Run this command in PowerShell to remove the large backups and reduce project size:
```powershell
Remove-Item -Path "storage/app/backups/*" -Include *.sql, *.tar.gz -Force
```
