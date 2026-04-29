import 'package:flutter/material.dart';
import '../models/user_role.dart';
import '../config/navigation_config.dart';
import '../theme/app_colors.dart';

/// Unified bottom navigation bar that works for all user roles
/// Replaces UserBottomNav and AppBottomNav
class UnifiedBottomNav extends StatelessWidget {
  final UserRole role;
  final int currentIndex;
  final Function(int) onTap;

  const UnifiedBottomNav({
    Key? key,
    required this.role,
    required this.currentIndex,
    required this.onTap,
  }) : super(key: key);

  @override
  Widget build(BuildContext context) {
    final items = NavigationConfig.getBottomNavItems(role);
    final isUserRole = role == UserRole.USER;

    return Container(
      decoration: BoxDecoration(
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(isUserRole ? 0.1 : 0.05),
            blurRadius: 10,
            offset: Offset(0, isUserRole ? -2 : -5),
          ),
        ],
      ),
      child: BottomNavigationBar(
        currentIndex: currentIndex.clamp(0, items.length - 1),
        onTap: onTap,
        type: BottomNavigationBarType.fixed,
        backgroundColor: Colors.white,
        selectedItemColor: isUserRole ? AppColors.primary : const Color(0xFFD32F2F),
        unselectedItemColor: isUserRole ? Colors.grey : const Color(0xFF9E9E9E),
        selectedFontSize: isUserRole ? 12 : 11,
        unselectedFontSize: isUserRole ? 12 : 11,
        elevation: 0,
        items: items.map((item) {
          return BottomNavigationBarItem(
            icon: Icon(item.icon),
            activeIcon: Icon(item.activeIcon ?? item.icon),
            label: item.title,
          );
        }).toList(),
      ),
    );
  }
}
