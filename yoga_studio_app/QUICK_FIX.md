# Quick Fix - App Crash Issue

## The Problem
Your app was crashing after 2 seconds because:
1. Wrong image file name (`yoga_pose.png` vs `Yoga Session.png`)
2. Missing INTERNET permission in Android manifest

## The Solution (Already Applied!)

### ✅ Fixed Files:
1. `lib/screens/splash_screen.dart` - Corrected image names and added your logo
2. `android/app/src/main/AndroidManifest.xml` - Added internet permissions

## Run This Now:

```bash
cd yoga_studio_app
flutter clean
flutter pub get
flutter run
```

## That's It!

Your app should now:
- ✅ Launch successfully
- ✅ Show your YTWE logo
- ✅ Not crash
- ✅ Connect to API

## If It Still Crashes:

1. Make sure Laravel server is running
2. Check `CRASH_FIX_SUMMARY.md` for details
3. Check `DEBUG_CRASH_GUIDE.md` for troubleshooting

---

**TL;DR:** Run `flutter clean && flutter pub get && flutter run` and it should work! 🚀
