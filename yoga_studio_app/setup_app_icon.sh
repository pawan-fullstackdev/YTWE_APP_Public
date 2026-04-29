#!/bin/bash

# Setup App Icon Script for Yoga Studio App
# This script automates the process of changing the app launcher icon

echo "=========================================="
echo "Yoga Studio App - Icon Setup"
echo "=========================================="
echo ""

# Check if we're in the right directory
if [ ! -f "pubspec.yaml" ]; then
    echo "❌ Error: pubspec.yaml not found!"
    echo "Please run this script from the yoga_studio_app directory"
    exit 1
fi

# Check if logo exists
if [ ! -f "assets/images/YTWE-Logo.png" ]; then
    echo "❌ Error: Logo not found at assets/images/YTWE-Logo.png"
    echo "Please add your logo to assets/images/YTWE-Logo.png"
    exit 1
fi

echo "✅ Logo found: assets/images/YTWE-Logo.png"
echo ""

# Step 1: Add flutter_launcher_icons to pubspec.yaml
echo "📝 Step 1: Adding flutter_launcher_icons package..."

# Check if already added
if grep -q "flutter_launcher_icons" pubspec.yaml; then
    echo "   Package already added"
else
    # Add to dev_dependencies
    sed -i '/dev_dependencies:/a\  flutter_launcher_icons: ^0.13.1' pubspec.yaml
    echo "   ✅ Package added"
fi

# Step 2: Add icon configuration
echo ""
echo "📝 Step 2: Adding icon configuration..."

# Check if configuration already exists
if grep -q "flutter_launcher_icons:" pubspec.yaml; then
    echo "   Configuration already exists"
else
    # Add configuration at the end
    cat >> pubspec.yaml << EOF

# App Launcher Icon Configuration
flutter_launcher_icons:
  android: true
  ios: true
  image_path: "assets/images/YTWE-Logo.png"
  adaptive_icon_background: "#FFFFFF"
  adaptive_icon_foreground: "assets/images/YTWE-Logo.png"
  # Remove the default Flutter icon
  remove_alpha_ios: true
EOF
    echo "   ✅ Configuration added"
fi

# Step 3: Get dependencies
echo ""
echo "📦 Step 3: Getting dependencies..."
flutter pub get

# Step 4: Generate icons
echo ""
echo "🎨 Step 4: Generating app icons..."
flutter pub run flutter_launcher_icons

# Step 5: Clean build
echo ""
echo "🧹 Step 5: Cleaning build..."
flutter clean

echo ""
echo "=========================================="
echo "✅ App icon setup complete!"
echo "=========================================="
echo ""
echo "Next steps:"
echo "1. Uninstall the old app from your device/emulator"
echo "2. Run: flutter run"
echo "3. Check your home screen for the new icon"
echo ""
echo "Note: You may need to restart your device/emulator"
echo "      to see the icon change take effect."
echo ""
