import 'package:flutter/material.dart';
import '../models/user_role.dart';
import '../config/navigation_config.dart';
import '../services/auth_service.dart';

/// Unified drawer widget that works for all user roles
/// Replaces UserDrawer and AppDrawer
class UnifiedDrawer extends StatefulWidget {
  final UserRole role;
  final String currentRoute;

  const UnifiedDrawer({
    Key? key,
    required this.role,
    required this.currentRoute,
  }) : super(key: key);

  @override
  State<UnifiedDrawer> createState() => _UnifiedDrawerState();
}

class _UnifiedDrawerState extends State<UnifiedDrawer> {
  final AuthService _authService = AuthService();
  String _userName = 'User';
  String _userEmail = '';
  String _userInitial = 'U';

  @override
  void initState() {
    super.initState();
    _loadUserData();
  }

  Future<void> _loadUserData() async {
    final name = await _authService.getCurrentUserName();
    final email = await _authService.getCurrentUserEmail();
    final initial = await _authService.getCurrentUserInitial();
    
    if (mounted) {
      setState(() {
        _userName = name;
        _userEmail = email;
        _userInitial = initial;
      });
    }
  }

  Future<void> _logout() async {
    final confirmed = await showDialog<bool>(
      context: context,
      builder: (context) => AlertDialog(
        title: const Text('Logout'),
        content: const Text('Are you sure you want to logout?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context, false),
            child: Text(
              'Cancel',
              style: TextStyle(
                color: widget.role == UserRole.USER
                    ? const Color(0xFF9E9E9E)
                    : const Color(0xFF9E9E9E),
              ),
            ),
          ),
          TextButton(
            onPressed: () => Navigator.pop(context, true),
            style: TextButton.styleFrom(
              foregroundColor: const Color(0xFFD32F2F),
            ),
            child: const Text('Logout'),
          ),
        ],
      ),
    );

    if (confirmed == true) {
      await _authService.logout();
      
      if (mounted) {
        Navigator.of(context).pushNamedAndRemoveUntil('/login', (route) => false);
      }
    }
  }

  void _showComingSoon(String feature) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text('$feature feature coming soon'),
        backgroundColor: Colors.orange,
        behavior: SnackBarBehavior.floating,
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final menuItems = NavigationConfig.getDrawerItems(widget.role);
    final isUserRole = widget.role == UserRole.USER;
    
    return Drawer(
      child: Container(
        color: isUserRole ? const Color(0xFFE57373) : Colors.white,
        child: Column(
          children: [
            _buildHeader(isUserRole),
            Expanded(
              child: Container(
                decoration: BoxDecoration(
                  color: isUserRole ? const Color(0xFFE57373) : Colors.white,
                ),
                child: ListView(
                  padding: EdgeInsets.zero,
                  children: [
                    ...menuItems.map((item) {
                      if (item.isSection) {
                        return _buildSectionHeader(item.title, isUserRole);
                      }
                      return _buildMenuItem(
                        item: item,
                        isActive: widget.currentRoute == item.route,
                        isUserRole: isUserRole,
                      );
                    }).toList(),
                    _buildMenuItem(
                      item: const NavMenuItem(
                        title: 'Logout',
                        icon: Icons.logout,
                        route: '',
                      ),
                      isActive: false,
                      isUserRole: isUserRole,
                      onTap: _logout,
                    ),
                  ],
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildHeader(bool isUserRole) {
    if (isUserRole) {
      // User role header (red background)
      return Container(
        padding: const EdgeInsets.only(top: 50, left: 20, right: 20, bottom: 30),
        child: Row(
          children: [
            Container(
              width: 50,
              height: 50,
              decoration: const BoxDecoration(
                color: Colors.white,
                shape: BoxShape.circle,
              ),
              child: Padding(
                padding: const EdgeInsets.all(8),
                child: Image.asset(
                  'assets/images/YTWE-Logo.png',
                  fit: BoxFit.contain,
                ),
              ),
            ),
            const SizedBox(width: 12),
            const Text(
              'Yoga Studio',
              style: TextStyle(
                fontSize: 24,
                fontWeight: FontWeight.bold,
                color: Colors.white,
              ),
            ),
          ],
        ),
      );
    } else {
      // Admin role header (light background)
      return Container(
        padding: const EdgeInsets.fromLTRB(16, 48, 16, 16),
        color: const Color(0xFFFFF5F5),
        child: Row(
          children: [
            Container(
              width: 60,
              height: 60,
              decoration: BoxDecoration(
                shape: BoxShape.circle,
                color: Colors.white,
                border: Border.all(color: const Color(0xFFD32F2F), width: 2),
              ),
              child: ClipOval(
                child: Image.asset(
                  'assets/images/YTWE-Logo.png',
                  fit: BoxFit.cover,
                ),
              ),
            ),
            const SizedBox(width: 12),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    widget.role == UserRole.ADMIN
                        ? 'Yoga Studio Admin'
                        : 'Yoga Studio ${widget.role.name.toUpperCase()}',
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Color(0xFFD32F2F),
                    ),
                  ),
                  const Text(
                    'Management Portal',
                    style: TextStyle(
                      fontSize: 12,
                      color: Color(0xFF9E9E9E),
                    ),
                  ),
                ],
              ),
            ),
          ],
        ),
      );
    }
  }

  Widget _buildSectionHeader(String title, bool isUserRole) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
      child: Text(
        title,
        style: TextStyle(
          fontSize: 12,
          fontWeight: FontWeight.bold,
          color: isUserRole ? Colors.white70 : const Color(0xFF9E9E9E),
          letterSpacing: 1,
        ),
      ),
    );
  }

  Widget _buildMenuItem({
    required NavMenuItem item,
    required bool isActive,
    required bool isUserRole,
    VoidCallback? onTap,
  }) {
    final textColor = isUserRole
        ? Colors.white
        : (isActive ? const Color(0xFFD32F2F) : const Color(0xFF2C2C2C));
    
    final iconColor = isUserRole
        ? Colors.white
        : (isActive ? const Color(0xFFD32F2F) : const Color(0xFF757575));

    return ListTile(
      leading: Icon(item.icon, color: iconColor, size: 24),
      title: Text(
        item.title,
        style: TextStyle(
          fontSize: 16,
          color: textColor,
          fontWeight: isUserRole
              ? FontWeight.w500
              : (isActive ? FontWeight.w600 : FontWeight.normal),
        ),
      ),
      trailing: item.badge != null
          ? Container(
              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
              decoration: BoxDecoration(
                color: isUserRole ? Colors.white : const Color(0xFFD32F2F),
                borderRadius: BorderRadius.circular(12),
              ),
              child: Text(
                item.badge!,
                style: TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.bold,
                  color: isUserRole ? const Color(0xFFE57373) : Colors.white,
                ),
              ),
            )
          : null,
      tileColor: !isUserRole && isActive ? const Color(0xFFFFF5F5) : null,
      onTap: onTap ??
          () {
            Navigator.pop(context);
            if (item.route.isNotEmpty) {
              // Check if route exists or show coming soon
              if (item.route == '/admin-reports' ||
                  item.route == '/admin-attendance' ||
                  item.route == '/admin-settings') {
                _showComingSoon(item.title);
              } else {
                Navigator.pushNamed(context, item.route);
              }
            }
          },
      contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 4),
    );
  }
}
