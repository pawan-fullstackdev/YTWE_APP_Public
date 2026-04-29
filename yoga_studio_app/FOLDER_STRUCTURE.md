# Yoga Studio App - Folder Structure

## Overview
The app has been reorganized with a clean separation between Admin and User screens to prevent confusion and improve maintainability.

---

## 📁 New Folder Structure

```
yoga_studio_app/lib/
├── screens/
│   ├── admin/                          # 🔴 ADMIN ONLY SCREENS
│   │   ├── admin_dashboard_screen.dart # Admin dashboard with system stats
│   │   ├── users_screen.dart           # User management
│   │   ├── meetings_screen.dart        # Meeting management
│   │   ├── create_meeting_screen.dart  # Create new meetings
│   │   ├── plans_screen.dart           # Plan management
│   │   ├── create_plan_screen.dart     # Create new plans
│   │   ├── subscriptions_screen.dart   # Subscription management
│   │   ├── payments_screen.dart        # Payment management
│   │   └── recordings_screen.dart      # Recording management
│   │
│   ├── user/                           # 👤 USER SCREENS
│   │   └── user_dashboard_screen.dart  # User dashboard (Coming Soon)
│   │
│   └── common/                         # 🔄 SHARED SCREENS
│       ├── login_screen.dart           # Login (routes based on role)
│       ├── signup_screen.dart          # Registration
│       ├── splash_screen.dart          # App splash screen
│       └── profile_screen.dart         # User profile
│
├── widgets/
│   ├── app_drawer.dart                 # Admin navigation drawer
│   ├── app_bottom_nav.dart             # Admin bottom navigation
│   └── user_bottom_nav.dart            # User bottom navigation
│
├── services/
│   └── api_service.dart                # API endpoints configuration
│
├── theme/
│   ├── app_colors.dart                 # Color definitions
│   ├── app_text_styles.dart            # Text styles
│   └── app_dimensions.dart             # Spacing & dimensions
│
├── models/                             # Data models (to be added)
│
└── main.dart                           # App entry point
```

---

## 🔐 Role-Based Routing

### Login Flow

```
User enters credentials
        ↓
    Login API
        ↓
Check user.role
        ↓
    ┌───────────┐
    │ Is Admin? │
    └───────────┘
      ↓       ↓
    YES      NO
      ↓       ↓
   ADMIN    USER
Dashboard Dashboard
```

### Implementation

**File:** `lib/screens/common/login_screen.dart`

```dart
// After successful login
final userRole = data['user']['role'] ?? 'user';

if (userRole == 'admin') {
  Navigator.pushReplacement(
    context,
    MaterialPageRoute(builder: (context) => AdminDashboardScreen()),
  );
} else {
  Navigator.pushReplacement(
    context,
    MaterialPageRoute(builder: (context) => UserDashboardScreen()),
  );
}
```

---

## 📱 Screen Descriptions

### Admin Screens (admin/)

| Screen | Purpose | Access |
|--------|---------|--------|
| `admin_dashboard_screen.dart` | System-wide statistics, quick actions | Admin only |
| `users_screen.dart` | View, add, edit, delete users | Admin only |
| `meetings_screen.dart` | Manage Zoom meetings | Admin only |
| `create_meeting_screen.dart` | Create new Zoom meetings | Admin only |
| `plans_screen.dart` | Manage subscription plans | Admin only |
| `create_plan_screen.dart` | Create new plans | Admin only |
| `subscriptions_screen.dart` | Manage user subscriptions | Admin only |
| `payments_screen.dart` | View payment history | Admin only |
| `recordings_screen.dart` | Manage session recordings | Admin only |

### User Screens (user/)

| Screen | Purpose | Access |
|--------|---------|--------|
| `user_dashboard_screen.dart` | Personal stats, upcoming sessions | Users only |
| *(Coming Soon)* `user_sessions_screen.dart` | View upcoming yoga sessions | Users only |
| *(Coming Soon)* `user_attendance_screen.dart` | View attendance history | Users only |
| *(Coming Soon)* `user_subscription_screen.dart` | Manage subscription | Users only |
| *(Coming Soon)* `user_recordings_screen.dart` | Access session recordings | Users only |

### Common Screens (common/)

| Screen | Purpose | Access |
|--------|---------|--------|
| `login_screen.dart` | User authentication | Public |
| `signup_screen.dart` | User registration | Public |
| `splash_screen.dart` | App loading screen | Public |
| `profile_screen.dart` | User profile management | Authenticated |

---

## 🎨 Navigation Components

### Admin Navigation
- **Drawer:** `app_drawer.dart` - Side navigation with admin menu items
- **Bottom Nav:** `app_bottom_nav.dart` - Bottom navigation for admin screens

### User Navigation
- **Bottom Nav:** `user_bottom_nav.dart` - Bottom navigation for user screens
  - Dashboard
  - Sessions
  - Attendance
  - Subscription
  - Profile

---

## 🚀 Current Status

### ✅ Completed
- [x] Folder structure reorganized
- [x] Admin dashboard working with live data
- [x] User dashboard created (Coming Soon page)
- [x] Role-based routing implemented
- [x] Separate navigation components
- [x] All admin screens moved to admin folder
- [x] Common screens moved to common folder

### 🔄 In Progress
- [ ] User dashboard with real data
- [ ] User sessions screen
- [ ] User attendance screen
- [ ] User subscription screen
- [ ] User recordings screen

---

## 📝 Development Guidelines

### Adding New Admin Screens
1. Create file in `lib/screens/admin/`
2. Import admin navigation components
3. Add route to admin drawer/bottom nav
4. Ensure role check in API calls

### Adding New User Screens
1. Create file in `lib/screens/user/`
2. Import user navigation components
3. Add route to user bottom nav
4. Use user-specific API endpoints

### Adding Common Screens
1. Create file in `lib/screens/common/`
2. Make accessible to both roles
3. Handle role-specific logic inside screen

---

## 🔒 Security Notes

1. **Admin Screens:** Always verify user role before showing admin content
2. **API Calls:** Use appropriate endpoints:
   - Admin: `/api/dashboard/stats`
   - User: `/api/user/dashboard`
3. **Navigation:** Prevent users from accessing admin screens
4. **Error Handling:** Show appropriate messages for unauthorized access

---

## 📞 Support

For questions or issues with the folder structure:
- Check this documentation first
- Review the role-based routing in `login_screen.dart`
- Ensure API endpoints match user role

---

**Last Updated:** April 27, 2026  
**Version:** 2.0.0  
**Status:** Production Ready (Admin) | In Development (User)
