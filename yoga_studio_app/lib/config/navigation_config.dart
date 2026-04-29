import 'package:flutter/material.dart';
import '../models/user_role.dart';

/// Navigation menu item model
class NavMenuItem {
  final String title;
  final IconData icon;
  final IconData? activeIcon;
  final String route;
  final bool isSection; // For section headers like "ACCOUNT"
  final String? badge; // For notification badges
  final VoidCallback? onTap; // Custom tap handler

  const NavMenuItem({
    required this.title,
    required this.icon,
    this.activeIcon,
    required this.route,
    this.isSection = false,
    this.badge,
    this.onTap,
  });
}

/// Centralized navigation configuration
/// Single source of truth for all navigation menus
class NavigationConfig {
  /// Get drawer menu items for a specific role
  static List<NavMenuItem> getDrawerItems(UserRole role) {
    switch (role) {
      case UserRole.USER:
        return _userDrawerItems;
      case UserRole.ADMIN:
        return _adminDrawerItems;
      case UserRole.MANAGER:
        return _managerDrawerItems;
      case UserRole.INSTRUCTOR:
        return _instructorDrawerItems;
    }
  }

  /// Get bottom navigation items for a specific role
  static List<NavMenuItem> getBottomNavItems(UserRole role) {
    switch (role) {
      case UserRole.USER:
        return _userBottomNavItems;
      case UserRole.ADMIN:
        return _adminBottomNavItems;
      case UserRole.MANAGER:
        return _managerBottomNavItems;
      case UserRole.INSTRUCTOR:
        return _instructorBottomNavItems;
    }
  }

  /// Get route name for bottom nav index
  static String getRouteForBottomNavIndex(UserRole role, int index) {
    final items = getBottomNavItems(role);
    if (index >= 0 && index < items.length) {
      return items[index].route;
    }
    return '/'; // Default route
  }

  /// Get bottom nav index for current route
  static int getBottomNavIndexForRoute(UserRole role, String route) {
    final items = getBottomNavItems(role);
    for (int i = 0; i < items.length; i++) {
      if (items[i].route == route) {
        return i;
      }
    }
    return 0; // Default to first item
  }

  // ==================== USER ROLE MENUS ====================

  static const List<NavMenuItem> _userDrawerItems = [
    NavMenuItem(
      title: 'Dashboard',
      icon: Icons.home,
      route: '/user-dashboard',
    ),
    NavMenuItem(
      title: 'Sessions',
      icon: Icons.spa,
      route: '/sessions',
    ),
    NavMenuItem(
      title: 'My Attendance',
      icon: Icons.check_circle_outline,
      route: '/my-attendance',
    ),
    NavMenuItem(
      title: 'My Subscription',
      icon: Icons.credit_card,
      route: '/my-subscription',
    ),
    NavMenuItem(
      title: 'Payment History',
      icon: Icons.receipt_long,
      route: '/payment-history',
    ),
    NavMenuItem(
      title: 'Available Plans',
      icon: Icons.shopping_bag_outlined,
      route: '/available-plans',
    ),
    NavMenuItem(
      title: 'ACCOUNT',
      icon: Icons.account_circle,
      route: '',
      isSection: true,
    ),
    NavMenuItem(
      title: 'My Profile',
      icon: Icons.person_outline,
      route: '/profile',
    ),
    NavMenuItem(
      title: 'Notifications',
      icon: Icons.notifications_outlined,
      route: '/notifications',
      badge: '9',
    ),
  ];

  static const List<NavMenuItem> _userBottomNavItems = [
    NavMenuItem(
      title: 'Dashboard',
      icon: Icons.home_outlined,
      activeIcon: Icons.home,
      route: '/user-dashboard',
    ),
    NavMenuItem(
      title: 'Sessions',
      icon: Icons.spa_outlined,
      activeIcon: Icons.spa,
      route: '/sessions',
    ),
    NavMenuItem(
      title: 'Attendance',
      icon: Icons.check_circle_outline,
      activeIcon: Icons.check_circle,
      route: '/my-attendance',
    ),
    NavMenuItem(
      title: 'Subscription',
      icon: Icons.credit_card_outlined,
      activeIcon: Icons.credit_card,
      route: '/my-subscription',
    ),
    NavMenuItem(
      title: 'Profile',
      icon: Icons.person_outline,
      activeIcon: Icons.person,
      route: '/profile',
    ),
  ];

  // ==================== ADMIN ROLE MENUS ====================

  static const List<NavMenuItem> _adminDrawerItems = [
    NavMenuItem(
      title: 'Home',
      icon: Icons.home_outlined,
      route: '/admin-dashboard',
    ),
    NavMenuItem(
      title: 'Zoom Meetings',
      icon: Icons.videocam_outlined,
      route: '/admin-meetings',
    ),
    NavMenuItem(
      title: 'Payments',
      icon: Icons.payment_outlined,
      route: '/admin-payments',
    ),
    NavMenuItem(
      title: 'Reports',
      icon: Icons.bar_chart_outlined,
      route: '/admin-reports',
    ),
    NavMenuItem(
      title: 'Subscriptions',
      icon: Icons.card_membership_outlined,
      route: '/admin-subscriptions',
    ),
    NavMenuItem(
      title: 'Users',
      icon: Icons.people_outline,
      route: '/admin-users',
    ),
    NavMenuItem(
      title: 'Plans',
      icon: Icons.layers_outlined,
      route: '/admin-plans',
    ),
    NavMenuItem(
      title: 'Attendance',
      icon: Icons.event_outlined,
      route: '/admin-attendance',
    ),
    NavMenuItem(
      title: 'Profile',
      icon: Icons.person_outline,
      route: '/profile',
    ),
    NavMenuItem(
      title: 'Settings',
      icon: Icons.settings_outlined,
      route: '/admin-settings',
    ),
  ];

  static const List<NavMenuItem> _adminBottomNavItems = [
    NavMenuItem(
      title: 'Dashboard',
      icon: Icons.dashboard_outlined,
      activeIcon: Icons.dashboard,
      route: '/admin-dashboard',
    ),
    NavMenuItem(
      title: 'Users',
      icon: Icons.people_outline,
      activeIcon: Icons.people,
      route: '/admin-users',
    ),
    NavMenuItem(
      title: 'Meetings',
      icon: Icons.event_outlined,
      activeIcon: Icons.event,
      route: '/admin-meetings',
    ),
    NavMenuItem(
      title: 'Payments',
      icon: Icons.payment_outlined,
      activeIcon: Icons.payment,
      route: '/admin-payments',
    ),
    NavMenuItem(
      title: 'Plans',
      icon: Icons.card_membership_outlined,
      activeIcon: Icons.card_membership,
      route: '/admin-plans',
    ),
  ];

  // ==================== MANAGER ROLE MENUS (Future Use) ====================

  static const List<NavMenuItem> _managerDrawerItems = [
    NavMenuItem(
      title: 'Dashboard',
      icon: Icons.home,
      route: '/manager-dashboard',
    ),
    NavMenuItem(
      title: 'Users',
      icon: Icons.people_outline,
      route: '/admin-users',
    ),
    NavMenuItem(
      title: 'Reports',
      icon: Icons.bar_chart_outlined,
      route: '/admin-reports',
    ),
    NavMenuItem(
      title: 'Profile',
      icon: Icons.person_outline,
      route: '/profile',
    ),
  ];

  static const List<NavMenuItem> _managerBottomNavItems = [
    NavMenuItem(
      title: 'Dashboard',
      icon: Icons.dashboard_outlined,
      activeIcon: Icons.dashboard,
      route: '/manager-dashboard',
    ),
    NavMenuItem(
      title: 'Users',
      icon: Icons.people_outline,
      activeIcon: Icons.people,
      route: '/admin-users',
    ),
    NavMenuItem(
      title: 'Reports',
      icon: Icons.bar_chart_outlined,
      activeIcon: Icons.bar_chart,
      route: '/admin-reports',
    ),
  ];

  // ==================== INSTRUCTOR ROLE MENUS (Future Use) ====================

  static const List<NavMenuItem> _instructorDrawerItems = [
    NavMenuItem(
      title: 'Dashboard',
      icon: Icons.home,
      route: '/instructor-dashboard',
    ),
    NavMenuItem(
      title: 'My Classes',
      icon: Icons.spa,
      route: '/instructor-classes',
    ),
    NavMenuItem(
      title: 'Attendance',
      icon: Icons.check_circle_outline,
      route: '/instructor-attendance',
    ),
    NavMenuItem(
      title: 'Profile',
      icon: Icons.person_outline,
      route: '/profile',
    ),
  ];

  static const List<NavMenuItem> _instructorBottomNavItems = [
    NavMenuItem(
      title: 'Dashboard',
      icon: Icons.home_outlined,
      activeIcon: Icons.home,
      route: '/instructor-dashboard',
    ),
    NavMenuItem(
      title: 'Classes',
      icon: Icons.spa_outlined,
      activeIcon: Icons.spa,
      route: '/instructor-classes',
    ),
    NavMenuItem(
      title: 'Attendance',
      icon: Icons.check_circle_outline,
      activeIcon: Icons.check_circle,
      route: '/instructor-attendance',
    ),
  ];
}
