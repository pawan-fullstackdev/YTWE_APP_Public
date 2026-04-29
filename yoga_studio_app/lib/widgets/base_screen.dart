import 'package:flutter/material.dart';
import '../models/user_role.dart';
import '../config/navigation_config.dart';
import '../services/auth_service.dart';
import 'unified_drawer.dart';
import 'unified_bottom_nav.dart';
import 'plan_expiry_warning.dart';

/// Base screen widget that provides common layout structure
/// All screens should extend this to get consistent navigation
class BaseScreen extends StatefulWidget {
  final UserRole role;
  final String currentRoute;
  final String title;
  final Widget child;
  final bool showAppBar;
  final bool showDrawer;
  final bool showBottomNav;
  final bool showPlanWarning; // New parameter to control plan warning
  final List<Widget>? appBarActions;
  final Color? backgroundColor;
  final Widget? floatingActionButton;
  final FloatingActionButtonLocation? floatingActionButtonLocation;

  const BaseScreen({
    Key? key,
    required this.role,
    required this.currentRoute,
    required this.title,
    required this.child,
    this.showAppBar = true,
    this.showDrawer = true,
    this.showBottomNav = true,
    this.showPlanWarning = true, // Default to true, can be disabled per screen
    this.appBarActions,
    this.backgroundColor,
    this.floatingActionButton,
    this.floatingActionButtonLocation,
  }) : super(key: key);

  @override
  State<BaseScreen> createState() => _BaseScreenState();
}

class _BaseScreenState extends State<BaseScreen> {
  final AuthService _authService = AuthService();
  String _userName = 'User';
  String _userInitial = 'U';
  late int _currentBottomNavIndex;

  @override
  void initState() {
    super.initState();
    _loadUserData();
    _currentBottomNavIndex = NavigationConfig.getBottomNavIndexForRoute(
      widget.role,
      widget.currentRoute,
    );
  }

  Future<void> _loadUserData() async {
    final name = await _authService.getCurrentUserName();
    final initial = await _authService.getCurrentUserInitial();
    
    if (mounted) {
      setState(() {
        _userName = name;
        _userInitial = initial;
      });
    }
  }

  void _onBottomNavTap(int index) {
    if (index == _currentBottomNavIndex) return;
    
    final route = NavigationConfig.getRouteForBottomNavIndex(widget.role, index);
    
    setState(() {
      _currentBottomNavIndex = index;
    });
    
    // Navigate using named route (animations are disabled globally)
    Navigator.pushReplacementNamed(context, route);
  }

  @override
  Widget build(BuildContext context) {
    final isUserRole = widget.role == UserRole.USER;
    final shouldShowPlanWarning = widget.showPlanWarning && 
                                  isUserRole && 
                                  widget.currentRoute != '/profile';

    return Scaffold(
      backgroundColor: widget.backgroundColor ?? (isUserRole ? Colors.grey.shade50 : const Color(0xFFF5F5F5)),
      appBar: widget.showAppBar ? _buildAppBar(isUserRole) : null,
      drawer: widget.showDrawer
          ? UnifiedDrawer(
              role: widget.role,
              currentRoute: widget.currentRoute,
            )
          : null,
      body: Column(
        children: [
          // Plan Expiry Warning (only for user role, not on profile page)
          if (shouldShowPlanWarning)
            const PlanExpiryWarning(
              margin: EdgeInsets.fromLTRB(16, 8, 16, 0),
            ),
          
          // Main Content
          Expanded(child: widget.child),
        ],
      ),
      bottomNavigationBar: widget.showBottomNav
          ? UnifiedBottomNav(
              role: widget.role,
              currentIndex: _currentBottomNavIndex,
              onTap: _onBottomNavTap,
            )
          : null,
      floatingActionButton: widget.floatingActionButton,
      floatingActionButtonLocation: widget.floatingActionButtonLocation,
    );
  }

  PreferredSizeWidget _buildAppBar(bool isUserRole) {
    if (isUserRole) {
      // User role app bar (custom header style)
      return PreferredSize(
        preferredSize: const Size.fromHeight(90),
        child: Container(
          padding: const EdgeInsets.only(top: 50, left: 20, right: 20, bottom: 20),
          decoration: const BoxDecoration(
            color: Colors.white,
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Builder(
                builder: (context) => IconButton(
                  icon: const Icon(Icons.menu, size: 28, color: Colors.black87),
                  onPressed: () {
                    Scaffold.of(context).openDrawer();
                  },
                ),
              ),
              Text(
                widget.title,
                style: const TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.w600,
                  color: Color(0xFFE57373),
                  letterSpacing: 0.5,
                ),
              ),
              GestureDetector(
                onTap: () {
                  Navigator.pushNamed(context, '/profile');
                },
                child: CircleAvatar(
                  radius: 20,
                  backgroundColor: const Color(0xFFFFCDD2),
                  child: Text(
                    _userInitial,
                    style: const TextStyle(
                      fontSize: 18,
                      fontWeight: FontWeight.bold,
                      color: Color(0xFFE57373),
                    ),
                  ),
                ),
              ),
            ],
          ),
        ),
      );
    } else {
      // Admin role app bar (standard AppBar)
      return AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: Builder(
          builder: (context) => IconButton(
            icon: const Icon(Icons.menu, color: Color(0xFF2C2C2C)),
            onPressed: () => Scaffold.of(context).openDrawer(),
          ),
        ),
        title: Row(
          children: [
            Text(
              widget.title.split(' ').first + ' ',
              style: const TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.bold,
                color: Color(0xFF2C2C2C),
              ),
            ),
            if (widget.title.split(' ').length > 1)
              Text(
                widget.title.split(' ').skip(1).join(' '),
                style: const TextStyle(
                  fontSize: 20,
                  fontWeight: FontWeight.normal,
                  color: Color(0xFF9E9E9E),
                ),
              ),
          ],
        ),
        actions: widget.appBarActions ??
            [
              GestureDetector(
                onTap: () {
                  Navigator.pushNamed(context, '/profile');
                },
                child: CircleAvatar(
                  backgroundColor: const Color(0xFFD32F2F),
                  child: Text(
                    _userInitial,
                    style: const TextStyle(
                      color: Colors.white,
                      fontWeight: FontWeight.bold,
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 16),
            ],
      );
    }
  }
}
