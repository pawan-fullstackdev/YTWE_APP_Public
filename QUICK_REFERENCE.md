# 🚀 Quick Reference Card

## One-Line Upload

```powershell
.\upload-all-repositories.ps1
```

## Your Repositories

| Type | Purpose | URL |
|------|---------|-----|
| 🔒 Private Web | Development + Deployment | https://github.com/pawan-fullstackdev/YTWE |
| 🔒 Private Android | Development + Keys | https://github.com/pawan-fullstackdev/YTWE_APP |
| 🌍 Public Web | Portfolio/Showcase | https://github.com/pawan-fullstackdev/YTWE_pubic |
| 🌍 Public Android | Portfolio/Showcase | https://github.com/pawan-fullstackdev/YTWE_APP_Public |

## Scripts

| Script | Purpose |
|--------|---------|
| `upload-all-repositories.ps1` | Upload to all 4 repos (recommended) |
| `upload-to-private-repos.ps1` | Upload to private repos only |
| `upload-to-public-repos.ps1` | Upload to public repos only |
| `verify-public-repos.ps1` | Check for exposed credentials |

## What Goes Where

### Private Repos (Everything)
✅ Code ✅ Credentials ✅ Deployment Scripts ✅ .env files ✅ Everything

### Public Repos (Clean Only)
✅ Code ✅ .env.example ✅ README ❌ Credentials ❌ Scripts ❌ .env

## Quick Commands

```powershell
# Upload everything
.\upload-all-repositories.ps1

# Verify public repos are safe
.\verify-public-repos.ps1

# View your repos on GitHub
start https://github.com/pawan-fullstackdev?tab=repositories
```

## After Upload

1. ✅ Verify on GitHub
2. ✅ Check private repos are marked Private
3. ✅ Check public repos are marked Public
4. ✅ Run verification script
5. ✅ Add topics/tags
6. ✅ Update README with your details

## Emergency: If Credentials Exposed

```powershell
# 1. Make repo private immediately on GitHub
# 2. Change ALL exposed credentials
# 3. Clean git history (see UPLOAD_GUIDE.md)
# 4. Run verification script
# 5. Make public again only after cleanup
```

## Support

- Full Guide: `UPLOAD_GUIDE.md`
- Your Profile: https://github.com/pawan-fullstackdev

---

**Ready? Run:** `.\upload-all-repositories.ps1` 🚀
