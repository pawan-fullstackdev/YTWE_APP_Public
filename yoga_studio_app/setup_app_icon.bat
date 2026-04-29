@echo off
REM Setup App Icon Script for Yoga Studio App (Windows)
REM This script automates the process of changing the app launcher icon

echo ==========================================
echo Yoga Studio App - Icon Setup
echo ==========================================
echo.

REM Check if we're in the right directory
if not exist "pubspec.yaml" (
    echo ERROR: pubspec.yaml not found!
    echo Please run this script from the yoga_studio_app directory
    pause
    exit /b 1
)

REM Check if logo exists
if not exist "assets\images\YTWE-Logo.png" (
    echo ERROR: Logo not found at assets\images\YTWE-Logo.png
    echo Please add your logo to assets\images\YTWE-Logo.png
    pause
    exit /b 1
)

echo Logo found: assets\images\YTWE-Logo.png
echo.

REM Step 1: Add flutter_launcher_icons package
echo Step 1: Adding flutter_launcher_icons package...
flutter pub add --dev flutter_launcher_icons
echo Package added
echo.

REM Step 2: Add icon configuration to pubspec.yaml
echo Step 2: Adding icon configuration...
echo. >> pubspec.yaml
echo # App Launcher Icon Configuration >> pubspec.yaml
echo flutter_launcher_icons: >> pubspec.yaml
echo   android: true >> pubspec.yaml
echo   ios: true >> pubspec.yaml
echo   image_path: "assets/images/YTWE-Logo.png" >> pubspec.yaml
echo   adaptive_icon_background: "#FFFFFF" >> pubspec.yaml
echo   adaptive_icon_foreground: "assets/images/YTWE-Logo.png" >> pubspec.yaml
echo   remove_alpha_ios: true >> pubspec.yaml
echo Configuration added
echo.

REM Step 3: Get dependencies
echo Step 3: Getting dependencies...
flutter pub get
echo.

REM Step 4: Generate icons
echo Step 4: Generating app icons...
flutter pub run flutter_launcher_icons
echo.

REM Step 5: Clean build
echo Step 5: Cleaning build...
flutter clean
echo.

echo ==========================================
echo App icon setup complete!
echo ==========================================
echo.
echo Next steps:
echo 1. Uninstall the old app from your device/emulator
echo 2. Run: flutter run
echo 3. Check your home screen for the new icon
echo.
echo Note: You may need to restart your device/emulator
echo       to see the icon change take effect.
echo.
pause
