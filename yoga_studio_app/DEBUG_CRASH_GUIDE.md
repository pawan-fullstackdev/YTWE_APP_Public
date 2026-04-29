# App Crash Debugging Guide

## Common Reasons for Flutter App Crashes

### 1. Missing Assets
The most common reason for immediate crashes is missing image assets.

**Check:**
- Does `assets/images/YTWE-Logo.png` exist?
- Does `assets/images/yoga_pose.png` exist?
- Is the `assets` folder declared in `pubspec.yaml`?

**Fix:**
```yaml
# In pubspec.yaml
flutter:
  uses-material-design: true
  assets:
    - assets/images/
```

Then run:
```bash
flutter pub get
flutter clean
flutter run
```

### 2. Network Permission Issues
If the app tries to make API calls without proper permissions.

**Check Android Manifest:**
File: `android/app/src/main/AndroidManifest.xml`

Should have:
```xml
<uses-permission android:name="android.permission.INTERNET" />
<uses-permission android:name="android.permission.ACCESS_NETWORK_STATE" />
```

### 3. API Connection Issues
The app might be crashing when trying to connect to the API.

**Current API URL:** `http://10.0.2.2/ytwe/public/api`

**Check:**
- Is Laravel server running?
- Is the URL correct for your setup?

**Temporary Fix - Disable API Calls:**
Comment out API calls in splash screen to test if that's the issue.

### 4. Razorpay Plugin Issues
The Razorpay payment plugin might be causing issues.

**Check:**
File: `android/app/build.gradle`

Should have minimum SDK version 21 or higher:
```gradle
defaultConfig {
    minSdkVersion 21  // Must be at least 21
    targetSdkVersion 34
}
```

### 5. Missing Dependencies
Some packages might not be properly installed.

**Fix:**
```bash
cd yoga_studio_app
flutter clean
flutter pub get
flutter pub upgrade
flutter run
```

## How to Debug the Crash

### Method 1: Check Flutter Logs
```bash
cd yoga_studio_app
flutter run --verbose
```

Look for error messages in red.

### Method 2: Check Android Logcat
```bash
# In a separate terminal
adb logcat | grep -i "flutter\|error\|exception"
```

### Method 3: Add Debug Prints
Add print statements to find where it crashes:

**In `lib/main.dart`:**
```dart
void main() {
  print('🟢 App starting...');
  WidgetsFlutterBinding.ensureInitialized();
  print('🟢 Widgets initialized');
  
  SystemChrome.setSystemUIOverlayStyle(
    const SystemUiOverlayStyle(
      statusBarColor: Colors.transparent,
      statusBarIconBrightness: Brightness.light,
    ),
  );
  print('🟢 System UI configured');
  
  runApp(const YogaStudioApp());
  print('🟢 App running');
}
```

**In `lib/screens/splash_screen.dart`:**
```dart
@override
void initState() {
  super.initState();
  print('🟢 Splash screen initialized');
  
  _controller = AnimationController(
    duration: const Duration(milliseconds: 1500),
    vsync: this,
  );
  print('🟢 Animation controller created');
  
  // ... rest of code
}
```

### Method 4: Simplify Splash Screen
Create a minimal splash screen to test:

**Create `lib/screens/simple_splash.dart`:**
```dart
import 'package:flutter/material.dart';

class SimpleSplash extends StatelessWidget {
  const SimpleSplash({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Center(
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            Text(
              'YOGA STUDIO',
              style: TextStyle(
                fontSize: 32,
                fontWeight: FontWeight.bold,
              ),
            ),
            SizedBox(height: 20),
            CircularProgressIndicator(),
          ],
        ),
      ),
    );
  }
}
```

**Update `lib/main.dart`:**
```dart
import 'screens/simple_splash.dart';  // Change this

// In build method:
home: const SimpleSplash(),  // Change this
```

If this works, the issue is in the original splash screen.

## Quick Fixes to Try

### Fix 1: Ensure Assets Exist
```bash
cd yoga_studio_app
ls assets/images/
```

Should show:
- YTWE-Logo.png
- yoga_pose.png
- (other images)

If missing, add placeholder images or comment out Image.asset() calls.

### Fix 2: Check Internet Permission
```bash
# Check if permission exists
grep -r "INTERNET" android/app/src/main/AndroidManifest.xml
```

If not found, add it.

### Fix 3: Disable API Calls Temporarily
In `lib/screens/splash_screen.dart`, comment out any API-related code.

### Fix 4: Update Gradle Settings
File: `android/app/build.gradle`

```gradle
android {
    compileSdkVersion 34
    
    defaultConfig {
        applicationId "com.example.yoga_studio_app"
        minSdkVersion 21  // Important!
        targetSdkVersion 34
        versionCode 1
        versionName "1.0"
        multiDexEnabled true  // Add this if not present
    }
}
```

### Fix 5: Clear All Caches
```bash
cd yoga_studio_app
flutter clean
rm -rf build/
rm -rf .dart_tool/
flutter pub get
flutter run
```

## Most Likely Causes (In Order)

1. **Missing `yoga_pose.png` image** - The splash screen tries to load this
2. **API connection timeout** - App crashes when trying to connect to API
3. **Razorpay plugin issue** - Payment plugin not configured properly
4. **Android SDK version mismatch** - minSdkVersion too low

## Quick Test

Create this minimal test file:

**`lib/test_main.dart`:**
```dart
import 'package:flutter/material.dart';

void main() {
  runApp(MaterialApp(
    home: Scaffold(
      body: Center(
        child: Text('TEST - If you see this, Flutter works!'),
      ),
    ),
  ));
}
```

Run it:
```bash
flutter run -t lib/test_main.dart
```

If this works, the issue is in your main app code.

## Get Detailed Crash Info

### On Windows:
```powershell
cd yoga_studio_app
flutter run 2>&1 | Tee-Object -FilePath crash_log.txt
```

### On Mac/Linux:
```bash
cd yoga_studio_app
flutter run 2>&1 | tee crash_log.txt
```

Then check `crash_log.txt` for error messages.

## Next Steps

1. Try the simple splash screen first
2. Check if assets exist
3. Verify Android permissions
4. Check minimum SDK version
5. Look at the crash logs

Once you identify the specific error message, we can fix it precisely!
