# 🚀 Complete Upload Guide - 4 GitHub Repositories

## 📋 Overview

You have 4 GitHub repositories ready:

### 🔒 Private Repositories (Everything)
1. **Web App**: https://github.com/pawan-fullstackdev/YTWE.git
2. **Android App**: https://github.com/pawan-fullstackdev/YTWE_APP.git

### 🌍 Public Repositories (Clean Code Only)
3. **Web App**: https://github.com/pawan-fullstackdev/YTWE_pubic.git
4. **Android App**: https://github.com/pawan-fullstackdev/YTWE_APP_Public.git

## 🎯 Quick Start (One Command)

```powershell
.\upload-all-repositories.ps1
```

This single command will:
- ✅ Upload everything to private repositories
- ✅ Upload clean code to public repositories
- ✅ Exclude all sensitive data from public repos
- ✅ Create proper .gitignore files
- ✅ Create professional README files

## 📊 What Gets Uploaded Where

### Private Repositories (YTWE & YTWE_APP)
```
✅ Application code
✅ Deployment scripts (*.ps1, *.sh)
✅ .env files with real credentials
✅ Test scripts
✅ Server configurations
✅ Build artifacts
✅ Everything - no exclusions
```

### Public Repositories (YTWE_pubic & YTWE_APP_Public)
```
✅ Application code
✅ Configuration templates (.env.example)
✅ Documentation
✅ Professional README

❌ NO .env files
❌ NO deployment scripts
❌ NO credentials
❌ NO server information
❌ NO API keys
❌ NO build artifacts
```

## 🔄 Step-by-Step Process

### Option 1: Upload Everything at Once (Recommended)

```powershell
# Run the master script
.\upload-all-repositories.ps1
```

### Option 2: Upload Separately

```powershell
# Step 1: Upload to private repositories
.\upload-to-private-repos.ps1

# Step 2: Upload to public repositories
.\upload-to-public-repos.ps1
```

### Option 3: Verify Before Uploading

```powershell
# Upload to private first
.\upload-to-private-repos.ps1

# Upload to public
.\upload-to-public-repos.ps1

# Verify public repos are safe
.\verify-public-repos.ps1
```

## 🔒 Security Features

### Automatic Exclusions from Public Repos

**Web App Exclusions:**
- `*.ps1` - PowerShell scripts
- `*.sh` - Shell scripts
- `deploy*.php` - Deployment scripts
- `.env`, `.env.production` - Environment files
- `test-*.ps1` - Test scripts
- `SERVER_CREDENTIALS.md` - Credentials
- `POSTMAN*.json` - API collections (may contain tokens)
- `*.tar.gz`, `*.zip` - Archives
- `*.apk`, `*.aab` - Build artifacts

**Android App Exclusions:**
- `*.keystore`, `*.jks` - Signing keys
- `key.properties` - Key configuration
- `google-services.json` - Firebase config
- `GoogleService-Info.plist` - iOS Firebase config
- `firebase_options.dart` - Firebase options
- `*.apk`, `*.aab`, `*.ipa` - Build artifacts
- `build/` - Build directory

## ✅ Verification Checklist

After uploading, verify:

### Private Repositories
- [ ] All files are present
- [ ] .env files are included
- [ ] Deployment scripts are included
- [ ] Repositories are marked as 🔒 Private on GitHub

### Public Repositories
- [ ] No .env files (only .env.example)
- [ ] No deployment scripts
- [ ] No credentials visible
- [ ] Professional README is present
- [ ] Repositories are marked as 🌍 Public on GitHub

### Run Verification Script
```powershell
.\verify-public-repos.ps1
```

This will automatically check for:
- Exposed credentials
- API keys
- Deployment scripts
- Server information

## 🎨 Customizing Public Repositories

After uploading, customize on GitHub:

### 1. Update Repository Settings
- Add description
- Add website URL (if applicable)
- Add topics/tags

### 2. Add Topics (Web App)
```
laravel, php, flutter, yoga, management-system, 
rest-api, zoom-api, razorpay, subscription-management
```

### 3. Add Topics (Android App)
```
flutter, dart, mobile-app, android, ios, 
yoga, fitness, booking-app, subscription-app
```

### 4. Update README
- Replace placeholder text
- Add your contact information
- Add screenshots (optional)
- Add demo links (optional)

### 5. Add License
- Go to repository
- Click "Add file" → "Create new file"
- Name it `LICENSE`
- Choose MIT License (or your preference)

## 🔄 Workflow Going Forward

### For Development
```powershell
# Work in your local project
cd C:\laragon\www\ytwe

# Make changes, test, commit
git add .
git commit -m "Add new feature"

# Push to private repository
git push private main
```

### For Sharing Updates
```powershell
# When ready to share publicly
.\upload-all-repositories.ps1

# Or just update public repos
.\upload-to-public-repos.ps1
```

## 🆘 Troubleshooting

### Issue: "Permission denied"
**Solution:**
```powershell
# Configure Git credentials
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"

# Use personal access token instead of password
# Generate at: https://github.com/settings/tokens
```

### Issue: "Repository not found"
**Solution:**
- Verify repository URLs are correct
- Check that repositories exist on GitHub
- Ensure you have access to the repositories

### Issue: "Failed to push"
**Solution:**
```powershell
# Try with force push (be careful!)
git push -u origin main --force
```

### Issue: "Credentials exposed in public repo"
**Solution:**
1. Make repository private immediately
2. Change all exposed credentials
3. Clean git history:
```powershell
git filter-branch --force --index-filter \
  "git rm --cached --ignore-unmatch path/to/file" \
  --prune-empty --tag-name-filter cat -- --all

git push origin --force --all
```
4. Run verification script
5. Make public again only after cleanup

## 📊 Repository Structure

```
Your Local Project (C:\laragon\www\ytwe)
    │
    ├─→ Private Web Repo (YTWE)
    │   └─ Everything included
    │
    ├─→ Public Web Repo (YTWE_pubic)
    │   └─ Clean code only
    │
    └─→ yoga_studio_app/
        │
        ├─→ Private Android Repo (YTWE_APP)
        │   └─ Everything included
        │
        └─→ Public Android Repo (YTWE_APP_Public)
            └─ Clean code only
```

## 🎯 Success Criteria

Your upload is successful when:

✅ All 4 repositories exist on GitHub
✅ Private repos contain everything
✅ Public repos contain only safe code
✅ No credentials visible in public repos
✅ Professional README in public repos
✅ Proper .gitignore in all repos
✅ Verification script shows no issues

## 📞 Quick Reference

### Upload Commands
```powershell
# Upload everything
.\upload-all-repositories.ps1

# Upload private only
.\upload-to-private-repos.ps1

# Upload public only
.\upload-to-public-repos.ps1

# Verify public repos
.\verify-public-repos.ps1
```

### Repository URLs
```
Private Web:    https://github.com/pawan-fullstackdev/YTWE
Private Android: https://github.com/pawan-fullstackdev/YTWE_APP
Public Web:     https://github.com/pawan-fullstackdev/YTWE_pubic
Public Android:  https://github.com/pawan-fullstackdev/YTWE_APP_Public
```

### Your GitHub Profile
```
https://github.com/pawan-fullstackdev
```

## 🎉 Ready to Upload?

Run this command to upload everything:

```powershell
.\upload-all-repositories.ps1
```

Then verify:

```powershell
.\verify-public-repos.ps1
```

**Your project will be safely uploaded to all 4 repositories!** 🚀

---

## 📝 Notes

- **Private repos** = Your working copies (keep private!)
- **Public repos** = Your portfolio/showcase (safe to share)
- Always verify public repos before sharing
- Change credentials if accidentally exposed
- Keep this guide for future reference

**Good luck with your upload!** 🎉
