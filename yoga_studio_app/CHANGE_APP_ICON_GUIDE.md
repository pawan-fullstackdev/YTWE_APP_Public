# How to Change App Launcher Icon

The app launcher icon is the icon that appears on your phone's home screen. Here's how to replace the Flutter logo with your custom logo.

## Method 1: Using flutter_launcher_icons Package (Recommended)

### Step 1: Add the Package
Add to `pubspec.yaml` under `dev_dependencies`:

```yaml
dev_dependencies:
  flutter_test:
    sdk: flutter
  flutter_lints: ^3.0.1
  flutter_launcher_icons: ^0.13.1
```

### Step 2: Configure the Icon
Add this configuration at the bottom of `pubspec.yaml`:

```yaml
flutter_launcher_icons:
  android: true
  ios: true
  image_path: "assets/images/YTWE-Logo.png"
  adaptive_icon_background: "#FFFFFF"
  adaptive_icon_foreground: "assets/images/YTWE-Logo.png"
```

### Step 3: Generate Icons
Run these commands:

```bash
cd yoga_studio_app
flutter pub get
flutter pub run flutter_launcher_icons
```

### Step 4: Rebuild the App
```bash
flutter clean
flutter run
```

## Method 2: Manual Icon Replacement

### For Android

1. **Prepare your logo in different sizes:**
   - mipmap-mdpi: 48x48 px
   - mipmap-hdpi: 72x72 px
   - mipmap-xhdpi: 96x96 px
   - mipmap-xxhdpi: 144x144 px
   - mipmap-xxxhdpi: 192x192 px

2. **Replace icons in these folders:**
   ```
   yoga_studio_app/android/app/src/main/res/
   ├── mipmap-mdpi/ic_launcher.png
   ├── mipmap-hdpi/ic_launcher.png
   ├── mipmap-xhdpi/ic_launcher.png
   ├── mipmap-xxhdpi/ic_launcher.png
   └── mipmap-xxxhdpi/ic_launcher.png
   ```

3. **For adaptive icons (Android 8.0+):**
   Also replace:
   ```
   ├── mipmap-mdpi/ic_launcher_foreground.png
   ├── mipmap-hdpi/ic_launcher_foreground.png
   ├── mipmap-xhdpi/ic_launcher_foreground.png
   ├── mipmap-xxhdpi/ic_launcher_foreground.png
   └── mipmap-xxxhdpi/ic_launcher_foreground.png
   ```

### For iOS

1. **Open Xcode:**
   ```bash
   open yoga_studio_app/ios/Runner.xcworkspace
   ```

2. **In Xcode:**
   - Click on `Runner` in the left panel
   - Click on `Runner` under TARGETS
   - Go to the `General` tab
   - Scroll to `App Icons and Launch Images`
   - Click on the app icon source
   - Drag and drop your logo images in all required sizes

3. **Required sizes for iOS:**
   - 20x20 pt (2x and 3x)
   - 29x29 pt (2x and 3x)
   - 40x40 pt (2x and 3x)
   - 60x60 pt (2x and 3x)
   - 76x76 pt (1x and 2x)
   - 83.5x83.5 pt (2x)
   - 1024x1024 pt (1x)

## Method 3: Using Online Icon Generator

1. **Go to an icon generator website:**
   - https://appicon.co/
   - https://easyappicon.com/
   - https://makeappicon.com/

2. **Upload your logo** (YTWE-Logo.png)

3. **Download the generated icon pack**

4. **Extract and replace:**
   - For Android: Replace files in `android/app/src/main/res/mipmap-*`
   - For iOS: Use Xcode as described above

## Tips for Best Results

### Logo Preparation
- **Size**: Start with at least 1024x1024 px
- **Format**: PNG with transparent background
- **Padding**: Add some padding around your logo (10-15%)
- **Simple design**: Works best on small sizes
- **Test on different backgrounds**: Make sure it looks good on light and dark backgrounds

### Testing
After changing the icon:
1. Uninstall the old app completely
2. Rebuild and install: `flutter run`
3. Check the home screen icon
4. Test on both light and dark themes

## Current Logo Location
Your logo is already in the project:
```
yoga_studio_app/assets/images/YTWE-Logo.png
```

## Troubleshooting

### Icon not changing
- Make sure to uninstall the old app first
- Run `flutter clean` before rebuilding
- Clear build cache: `flutter pub cache repair`

### Icon looks blurry
- Use higher resolution source image
- Make sure PNG is not compressed too much
- Check if the image has transparent background

### Icon has white background
- Ensure your PNG has transparent background
- For Android adaptive icons, set the background color in configuration

## Quick Command Summary

```bash
# Install the package
cd yoga_studio_app
flutter pub add --dev flutter_launcher_icons

# Add configuration to pubspec.yaml (see Step 2 above)

# Generate icons
flutter pub get
flutter pub run flutter_launcher_icons

# Clean and rebuild
flutter clean
flutter run
```

## Verify Changes

After rebuilding, you should see:
- ✅ Your custom logo on the home screen
- ✅ Your custom logo in the app switcher
- ✅ Your custom logo in settings/app info
- ✅ Your custom logo on the splash screen (already done)
