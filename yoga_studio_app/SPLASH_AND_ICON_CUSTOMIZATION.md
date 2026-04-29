# Splash Screen & App Icon Customization Guide

## ✅ What's Already Done

### 1. Splash Screen Logo
The splash screen has been updated to use your custom logo (`YTWE-Logo.png`) instead of the Flutter icon.

**File Modified:** `lib/screens/splash_screen.dart`

**Changes:**
- Replaced the yoga icon with your logo image
- Logo displays in a circular white container with shadow
- Fallback to icon if logo file is missing

### 2. Logo Location
Your logo is already in the project:
```
yoga_studio_app/assets/images/YTWE-Logo.png
```

## 🎨 Customizing the Splash Screen

### Current Splash Screen Elements

1. **Background Gradient** (Pink theme)
   ```dart
   colors: [
     Color(0xFFFFF0F5), // Light pink at top
     Color(0xFFFFE4E9), // Slightly darker pink
     Color(0xFFFFD6E0), // Pink
     Color(0xFFFFC4D0), // Coral pink at bottom
   ]
   ```

2. **Logo** (Your YTWE-Logo.png)
   - Size: 120x120 px
   - White circular background
   - Shadow effect

3. **App Name** (YOGA STUDIO)
   - "YOGA" in light weight
   - "STUDIO" in bold red

4. **Tagline**
   - "Find your inner peace and balance"

5. **Main Image** (yoga_pose.png)
   - Large illustration in the center

6. **Bottom Card**
   - Title: "Fast Results, Smart Training"
   - Description
   - "Get Started" button

### How to Customize Colors

**File:** `lib/screens/splash_screen.dart`

#### Change Background Gradient
```dart
// Find this section (around line 70)
decoration: const BoxDecoration(
  gradient: LinearGradient(
    begin: Alignment.topCenter,
    end: Alignment.bottomCenter,
    colors: [
      Color(0xFFFFF0F5), // Change these colors
      Color(0xFFFFE4E9),
      Color(0xFFFFD6E0),
      Color(0xFFFFC4D0),
    ],
  ),
),
```

#### Change Logo Background
```dart
// Find this section (around line 85)
Container(
  width: 120,
  height: 120,
  decoration: BoxDecoration(
    color: Colors.white, // Change background color
    shape: BoxShape.circle,
    // ...
  ),
)
```

#### Change App Name Colors
```dart
// Find this section (around line 110)
TextSpan(
  text: 'YOGA ',
  style: TextStyle(
    fontSize: 32,
    fontWeight: FontWeight.w300,
    color: Color(0xFF2C2C2C), // Change color
    // ...
  ),
),
TextSpan(
  text: 'STUDIO',
  style: TextStyle(
    fontSize: 32,
    fontWeight: FontWeight.bold,
    color: Color(0xFFE57373), // Change color
    // ...
  ),
),
```

#### Change Button Color
```dart
// Find this section (around line 230)
decoration: BoxDecoration(
  gradient: const LinearGradient(
    colors: [
      Color(0xFFE57373), // Change button colors
      Color(0xFFEF5350),
    ],
  ),
  // ...
),
```

### How to Change Text Content

#### Change App Name
```dart
// Find around line 110
TextSpan(
  text: 'YOGA ',  // Change this
  // ...
),
TextSpan(
  text: 'STUDIO',  // Change this
  // ...
),
```

#### Change Tagline
```dart
// Find around line 140
const Text(
  'Find your inner peace\nand balance',  // Change this
  // ...
),
```

#### Change Bottom Card Text
```dart
// Find around line 200
const Text(
  'Fast Results, Smart\nTraining',  // Change title
  // ...
),
const Text(
  'Efficient workouts designed to maximize\nresults in less time.',  // Change description
  // ...
),
```

#### Change Button Text
```dart
// Find around line 240
const Text(
  'Get Started',  // Change button text
  // ...
),
```

## 📱 Changing the App Launcher Icon

The app launcher icon is what appears on your phone's home screen.

### Quick Setup (Recommended)

#### For Windows:
```bash
cd yoga_studio_app
setup_app_icon.bat
```

#### For Mac/Linux:
```bash
cd yoga_studio_app
chmod +x setup_app_icon.sh
./setup_app_icon.sh
```

### Manual Setup

1. **Add the package to pubspec.yaml:**
   ```yaml
   dev_dependencies:
     flutter_launcher_icons: ^0.13.1
   ```

2. **Add configuration to pubspec.yaml:**
   ```yaml
   flutter_launcher_icons:
     android: true
     ios: true
     image_path: "assets/images/YTWE-Logo.png"
     adaptive_icon_background: "#FFFFFF"
     adaptive_icon_foreground: "assets/images/YTWE-Logo.png"
   ```

3. **Run commands:**
   ```bash
   flutter pub get
   flutter pub run flutter_launcher_icons
   flutter clean
   flutter run
   ```

## 🖼️ Logo Requirements

### For Best Results

**Splash Screen Logo:**
- Format: PNG with transparent background
- Recommended size: 512x512 px or larger
- Current file: `assets/images/YTWE-Logo.png`

**App Launcher Icon:**
- Format: PNG with transparent background
- Recommended size: 1024x1024 px
- Same file can be used: `assets/images/YTWE-Logo.png`
- The package will automatically generate all required sizes

### Logo Design Tips

1. **Simple is better** - Complex logos don't scale well to small sizes
2. **High contrast** - Make sure logo is visible on different backgrounds
3. **Padding** - Add 10-15% padding around the logo
4. **Test on device** - Always test on actual device to see how it looks

## 🎯 Testing Your Changes

### Test Splash Screen
1. Save your changes
2. Hot reload: Press `r` in terminal or click hot reload button
3. Restart app: Press `R` or restart from device

### Test App Icon
1. Uninstall old app completely
2. Run: `flutter clean`
3. Run: `flutter run`
4. Check home screen for new icon
5. May need to restart device to see changes

## 🔧 Troubleshooting

### Splash Screen Issues

**Logo not showing:**
- Check file path: `assets/images/YTWE-Logo.png`
- Verify assets are declared in `pubspec.yaml`
- Run: `flutter pub get`
- Try: `flutter clean` then rebuild

**Colors look wrong:**
- Check color hex codes (must start with 0xFF)
- Verify color format: `Color(0xFFRRGGBB)`

**Layout broken:**
- Check for syntax errors
- Verify all brackets are closed
- Run: `flutter analyze`

### App Icon Issues

**Icon not changing:**
- Uninstall old app first
- Run: `flutter clean`
- Rebuild and reinstall
- Restart device

**Icon looks blurry:**
- Use higher resolution source image (1024x1024)
- Check PNG quality
- Regenerate icons

**White background on icon:**
- Ensure PNG has transparent background
- Check adaptive_icon_background color
- For Android, may need to adjust padding

## 📋 Quick Reference

### Files Modified
- ✅ `lib/screens/splash_screen.dart` - Splash screen with your logo
- 📝 `pubspec.yaml` - Add icon configuration here
- 🖼️ `assets/images/YTWE-Logo.png` - Your logo file

### Commands
```bash
# Get dependencies
flutter pub get

# Generate app icons
flutter pub run flutter_launcher_icons

# Clean build
flutter clean

# Run app
flutter run

# Hot reload (while app is running)
Press 'r'

# Hot restart (while app is running)
Press 'R'
```

### Color Codes Used
- Primary Red: `0xFFE57373`
- Dark Red: `0xFFEF5350`
- Dark Text: `0xFF2C2C2C`
- Gray Text: `0xFF666666`
- Light Gray: `0xFF999999`
- White: `0xFFFFFFFF`

## 🎨 Color Scheme Suggestions

### Professional Blue
```dart
Color(0xFF1976D2) // Primary Blue
Color(0xFF1565C0) // Dark Blue
Color(0xFFE3F2FD) // Light Blue Background
```

### Calm Green
```dart
Color(0xFF4CAF50) // Primary Green
Color(0xFF388E3C) // Dark Green
Color(0xFFE8F5E9) // Light Green Background
```

### Elegant Purple
```dart
Color(0xFF9C27B0) // Primary Purple
Color(0xFF7B1FA2) // Dark Purple
Color(0xFFF3E5F5) // Light Purple Background
```

### Warm Orange
```dart
Color(0xFFFF9800) // Primary Orange
Color(0xFFF57C00) // Dark Orange
Color(0xFFFFF3E0) // Light Orange Background
```

## 📞 Need Help?

If you encounter any issues:
1. Check the error message in terminal
2. Run: `flutter doctor` to check setup
3. Run: `flutter clean` and rebuild
4. Check the troubleshooting section above
5. Verify all file paths are correct

## ✨ Next Steps

After customizing your splash screen and icon:
1. Test on multiple devices
2. Test on both Android and iOS
3. Check different screen sizes
4. Verify colors look good in light/dark mode
5. Get feedback from users
