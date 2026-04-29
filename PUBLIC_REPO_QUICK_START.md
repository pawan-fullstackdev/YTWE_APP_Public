# 🚀 Quick Start: Create Public Repository

## Step-by-Step Instructions

### 1️⃣ Run the Setup Script

Open PowerShell in your current project directory and run:

```powershell
.\create-public-repo.ps1
```

This will:
- Create a new directory `C:\laragon\www\ytwe-public`
- Copy only safe application files (no deployment scripts or credentials)
- Set up proper `.gitignore`
- Add a professional README.md

### 2️⃣ Navigate to the New Directory

```powershell
cd ..\ytwe-public
```

### 3️⃣ Initialize Git

```powershell
git init
git add .
git commit -m "Initial commit: Yoga Studio Management System"
```

### 4️⃣ Create GitHub Repository

1. Go to: https://github.com/new
2. Fill in:
   - **Repository name:** `yoga-studio-management` (or your preferred name)
   - **Description:** "Full-stack Yoga Studio Management System with Laravel backend and Flutter mobile app"
   - **Visibility:** ✅ **Public**
   - **DO NOT** check "Initialize with README" (we already have one)
3. Click **"Create repository"**

### 5️⃣ Connect and Push to GitHub

GitHub will show you commands. Use these (replace YOUR_USERNAME and REPO_NAME):

```powershell
git remote add origin https://github.com/YOUR_USERNAME/REPO_NAME.git
git branch -M main
git push -u origin main
```

### 6️⃣ Customize Your Public Repository

After pushing, update these on GitHub:

1. **Edit README.md** on GitHub:
   - Replace `YOUR_USERNAME` with your actual GitHub username
   - Add your email and contact information
   - Update any placeholder text

2. **Add Topics/Tags:**
   - Click ⚙️ (Settings icon) next to "About" on the right
   - Add topics: `laravel`, `flutter`, `yoga`, `management-system`, `php`, `dart`, `mobile-app`, `api`

3. **Add a License:**
   - Click "Add file" → "Create new file"
   - Name it `LICENSE`
   - Click "Choose a license template"
   - Select MIT License (or your preference)
   - Commit the file

4. **Optional - Add More Files:**
   - `CONTRIBUTING.md` - Contribution guidelines
   - `CODE_OF_CONDUCT.md` - Code of conduct
   - `CHANGELOG.md` - Version history
   - `.github/ISSUE_TEMPLATE/` - Issue templates
   - `.github/PULL_REQUEST_TEMPLATE.md` - PR template

## ✅ Verification Checklist

Before making the repository public, verify:

- [ ] No `.env` files are included
- [ ] No deployment scripts (*.ps1, *.sh) are included
- [ ] No server credentials or IP addresses in code
- [ ] No API keys or secrets in code
- [ ] `.env.example` is included (without real credentials)
- [ ] README.md is professional and complete
- [ ] .gitignore is properly configured

## 🔒 Your Private Repository

Your original repository at `C:\laragon\www\ytwe` remains **private** with:
- All deployment scripts
- Server configurations
- Test scripts
- Credentials
- Everything you need for actual deployment

**Keep this repository private on GitHub!**

## 📊 Repository Structure

### Public Repository (ytwe-public)
```
yoga-studio-management/
├── app/                    # Laravel application code
├── config/                 # Configuration files (no secrets)
├── database/              # Migrations and seeders
├── public/                # Public assets
├── resources/             # Views and frontend assets
├── routes/                # API and web routes
├── storage/               # Storage directories (empty)
├── tests/                 # Test files
├── yoga_studio_app/       # Flutter mobile app
├── .env.example           # Environment template
├── .gitignore            # Comprehensive gitignore
├── composer.json         # PHP dependencies
├── package.json          # Node dependencies
└── README.md             # Documentation
```

### Private Repository (ytwe)
```
ytwe/
├── [All public files]
├── .env                   # Real credentials
├── .env.production       # Production credentials
├── deploy-*.ps1          # Deployment scripts
├── test-*.ps1            # Test scripts
├── SERVER_CREDENTIALS.md # Server info
└── [All deployment tools]
```

## 🎯 Best Practices

1. **Never commit to public repo from your private directory**
2. **Always work in private repo for development**
3. **Manually sync changes to public repo when ready to share**
4. **Review all changes before pushing to public**
5. **Keep deployment scripts only in private repo**

## 🆘 Troubleshooting

### "Permission denied" when pushing
- Make sure you're logged into GitHub
- Use personal access token instead of password
- Generate token at: https://github.com/settings/tokens

### "Repository already exists"
- Choose a different repository name
- Or delete the existing repository on GitHub first

### Files are too large
- Check if any large files were accidentally included
- Use `.gitignore` to exclude them
- Consider using Git LFS for large assets

## 📞 Need Help?

If you encounter any issues:
1. Check the error message carefully
2. Verify all steps were followed
3. Check GitHub's documentation
4. Open an issue in your repository

---

**Ready to go public? Run the script and follow the steps above! 🚀**
