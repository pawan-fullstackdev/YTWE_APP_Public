import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../../services/api_service.dart';
import '../../widgets/base_screen.dart';
import '../../models/user_role.dart';
import '../../theme/app_colors.dart';
import '../../theme/app_text_styles.dart';
import '../../theme/app_dimensions.dart';
import '../common/profile_screen.dart';
import 'admin_dashboard_screen.dart';
import 'meetings_screen.dart';
import '../common/splash_screen.dart';

class UsersScreen extends StatefulWidget {
  const UsersScreen({super.key});

  @override
  State<UsersScreen> createState() => _UsersScreenState();
}

class _UsersScreenState extends State<UsersScreen> with TickerProviderStateMixin {
  bool _isLoading = true;
  List<dynamic> _users = [];
  List<dynamic> _filteredUsers = [];
  final TextEditingController _searchController = TextEditingController();
  String _selectedFilter = 'All';
  String _adminName = 'Admin';
  bool _isFabExpanded = false;
  late AnimationController _fabAnimationController;
  late Animation<double> _fabAnimation;
  
  // Stats
  int _totalUsers = 0;
  int _activeUsers = 0;
  int _instructors = 0;
  int _admins = 0;

  @override
  void initState() {
    super.initState();
    _fabAnimationController = AnimationController(
      vsync: this,
      duration: const Duration(milliseconds: 300),
    );
    _fabAnimation = CurvedAnimation(
      parent: _fabAnimationController,
      curve: Curves.easeInOut,
    );
    _fetchAdminProfile();
    _fetchUsers();
  }

  @override
  void dispose() {
    _searchController.dispose();
    _fabAnimationController.dispose();
    super.dispose();
  }

  void _toggleFab() {
    setState(() {
      _isFabExpanded = !_isFabExpanded;
      if (_isFabExpanded) {
        _fabAnimationController.forward();
      } else {
        _fabAnimationController.reverse();
      }
    });
  }

  void _closeFab() {
    if (_isFabExpanded) {
      setState(() {
        _isFabExpanded = false;
        _fabAnimationController.reverse();
      });
    }
  }

  Future<void> _logout() async {
    // Logout is now handled by AppDrawer
  }

  Future<void> _fetchAdminProfile() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) return;

      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/profile'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        setState(() {
          _adminName = data['data']?['name'] ?? data['name'] ?? 'Admin';
        });
      }
    } catch (e) {
      // Silently fail, keep default admin name
    }
  }

  Future<void> _fetchUsers() async {
    setState(() {
      _isLoading = true;
    });

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) {
        _showError('Please login again');
        return;
      }

      // Fetch users from API
      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/users'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(
        const Duration(seconds: 10),
        onTimeout: () {
          throw Exception('Connection timeout');
        },
      );

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        
        setState(() {
          _users = data['data'] ?? [];
          _filteredUsers = _users;
          
          // Use stats from API if available, otherwise calculate
          if (data['stats'] != null) {
            _totalUsers = data['stats']['total_users'] ?? 0;
            _activeUsers = data['stats']['active_users'] ?? 0;
            _instructors = data['stats']['instructors'] ?? 0;
            _admins = data['stats']['admins'] ?? 0;
          } else {
            _calculateStats();
          }
          
          _isLoading = false;
        });
      } else {
        throw Exception('Failed to load users');
      }
    } catch (e) {
      setState(() {
        _isLoading = false;
      });
      _showError('Failed to load users: ${e.toString()}');
    }
  }

  void _calculateStats() {
    _totalUsers = _users.length;
    _activeUsers = _users.where((user) => user['active'] == true || user['active'] == 1).length;
    _instructors = _users.where((user) => user['role'] == 'instructor').length;
    _admins = _users.where((user) => user['role'] == 'admin').length;
  }

  void _searchUsers(String query) {
    setState(() {
      if (query.isEmpty) {
        _filteredUsers = _users;
      } else {
        _filteredUsers = _users.where((user) {
          final name = user['name']?.toString().toLowerCase() ?? '';
          final email = user['email']?.toString().toLowerCase() ?? '';
          final searchLower = query.toLowerCase();
          return name.contains(searchLower) || email.contains(searchLower);
        }).toList();
      }
      _applyFilter(_selectedFilter);
    });
  }

  void _applyFilter(String filter) {
    setState(() {
      _selectedFilter = filter;
      
      if (filter == 'All') {
        _filteredUsers = _users;
      } else if (filter == 'Admin') {
        _filteredUsers = _users.where((user) => user['role'] == 'admin').toList();
      } else if (filter == 'Instructor') {
        _filteredUsers = _users.where((user) => user['role'] == 'instructor').toList();
      } else if (filter == 'User') {
        _filteredUsers = _users.where((user) => user['role'] == 'user').toList();
      } else if (filter == 'Active') {
        _filteredUsers = _users.where((user) => user['active'] == true || user['active'] == 1).toList();
      } else if (filter == 'Inactive') {
        _filteredUsers = _users.where((user) => user['active'] == false || user['active'] == 0).toList();
      }
      
      // Apply search if there's a query
      if (_searchController.text.isNotEmpty) {
        _searchUsers(_searchController.text);
      }
    });
  }

  void _showFilterDialog() {
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        title: Text('Filter Users'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            _buildFilterOption('All'),
            _buildFilterOption('Admin'),
            _buildFilterOption('Instructor'),
            _buildFilterOption('User'),
            _buildFilterOption('Active'),
            _buildFilterOption('Inactive'),
          ],
        ),
      ),
    );
  }

  Widget _buildFilterOption(String filter) {
    return RadioListTile<String>(
      title: Text(filter),
      value: filter,
      groupValue: _selectedFilter,
      activeColor: Color(0xFFD32F2F),
      onChanged: (value) {
        Navigator.pop(context);
        _applyFilter(value!);
      },
    );
  }

  void _showError(String message) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(message),
          backgroundColor: Colors.red,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  void _showSuccess(String message) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(message),
          backgroundColor: Colors.green,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final isTablet = screenWidth > 600;
    
    return GestureDetector(
      onTap: _closeFab,
      child: BaseScreen(
        role: UserRole.ADMIN,
        currentRoute: '/admin-users',
        title: 'Yoga Studio Admin',
        appBarActions: [
          GestureDetector(
            onTap: () {
              Navigator.push(
                context,
                MaterialPageRoute(builder: (context) => const ProfileScreen()),
              );
            },
            child: CircleAvatar(
              backgroundColor: AppColors.primary,
              child: Text(
                _adminName.isNotEmpty ? _adminName[0].toUpperCase() : 'A',
                style: TextStyle(color: AppColors.textLight, fontWeight: FontWeight.bold),
              ),
            ),
          ),
          SizedBox(width: AppDimensions.paddingLarge),
        ],
        backgroundColor: AppColors.background,
        child: _isLoading
            ? Center(
                child: CircularProgressIndicator(color: AppColors.primary),
              )
            : RefreshIndicator(
                onRefresh: _fetchUsers,
                color: AppColors.primary,
                child: CustomScrollView(
                  slivers: [
                    // Header Section (Fixed)
                    SliverToBoxAdapter(
                      child: Container(
                        color: AppColors.surface,
                        padding: EdgeInsets.all(AppDimensions.paddingLarge),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            // Title
                            Text(
                              'Users',
                              style: AppTextStyles.h1,
                            ),
                            
                            SizedBox(height: AppDimensions.paddingLarge),
                            
                            // Search and Filter
                            Row(
                              children: [
                                Expanded(
                                  child: Container(
                                    height: 50,
                                    decoration: BoxDecoration(
                                      color: Color(0xFFF5F5F5),
                                      borderRadius: BorderRadius.circular(25),
                                    ),
                                    child: TextField(
                                      controller: _searchController,
                                      onChanged: _searchUsers,
                                      decoration: InputDecoration(
                                        hintText: 'Search users...',
                                        prefixIcon: Icon(Icons.search, color: Color(0xFF9E9E9E)),
                                        border: InputBorder.none,
                                        contentPadding: EdgeInsets.symmetric(horizontal: 20, vertical: 14),
                                      ),
                                    ),
                                  ),
                                ),
                                SizedBox(width: 12),
                                Container(
                                  height: 50,
                                  width: 50,
                                  decoration: BoxDecoration(
                                    color: Color(0xFFF5F5F5),
                                    borderRadius: BorderRadius.circular(12),
                                  ),
                                  child: IconButton(
                                    icon: Icon(Icons.tune, color: Color(0xFF2C2C2C)),
                                    onPressed: _showFilterDialog,
                                  ),
                                ),
                              ],
                            ),
                            
                            SizedBox(height: 16),
                            
                            // Stats Cards (Horizontal Scrollable)
                            SizedBox(
                              height: isTablet ? 120 : 100,
                              child: ListView(
                                scrollDirection: Axis.horizontal,
                                children: [
                                  _buildStatCard('Total Users', _totalUsers),
                                  SizedBox(width: 12),
                                  _buildStatCard('Active', _activeUsers),
                                  SizedBox(width: 12),
                                  _buildStatCard('Instructors', _instructors),
                                  SizedBox(width: 12),
                                  _buildStatCard('Admins', _admins),
                                ],
                              ),
                            ),
                          ],
                        ),
                      ),
                    ),
                    
                    // Users List (Scrollable)
                    _filteredUsers.isEmpty
                        ? SliverFillRemaining(
                            child: Center(
                              child: Column(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: [
                                  Icon(Icons.people_outline, size: 64, color: Color(0xFF9E9E9E)),
                                  SizedBox(height: 16),
                                  Text(
                                    'No users found',
                                    style: TextStyle(
                                      fontSize: 16,
                                      color: Color(0xFF9E9E9E),
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          )
                        : SliverPadding(
                            padding: EdgeInsets.fromLTRB(16, 16, 16, 100),
                            sliver: SliverList(
                              delegate: SliverChildBuilderDelegate(
                                (context, index) {
                                  final user = _filteredUsers[index];
                                  return _buildUserCard(user);
                                },
                                childCount: _filteredUsers.length,
                              ),
                            ),
                          ),
                  ],
                ),
              ),
        floatingActionButton: _buildExpandableFab(),
        floatingActionButtonLocation: FloatingActionButtonLocation.endFloat,
      ),
    );
  }

  Widget _buildExpandableFab() {
    return Column(
      mainAxisSize: MainAxisSize.min,
      crossAxisAlignment: CrossAxisAlignment.end,
      children: [
        if (_isFabExpanded) ...[
          _buildFabOption(
            'Download Template',
            Icons.download_outlined,
            () {
              _closeFab();
              _showSuccess('Download feature coming soon');
            },
          ),
          SizedBox(height: 12),
          _buildFabOption(
            'Bulk Upload',
            Icons.upload_file_outlined,
            () {
              _closeFab();
              _showSuccess('Bulk upload feature coming soon');
            },
          ),
          SizedBox(height: 12),
          _buildFabOption(
            'Add User',
            Icons.person_add_outlined,
            () {
              _closeFab();
              _showSuccess('Add user feature coming soon');
            },
          ),
          SizedBox(height: 16),
        ],
        FloatingActionButton(
          onPressed: _toggleFab,
          backgroundColor: Color(0xFFD32F2F),
          child: AnimatedIcon(
            icon: AnimatedIcons.menu_close,
            progress: _fabAnimation,
            color: Colors.white,
          ),
        ),
      ],
    );
  }

  Widget _buildFabOption(String label, IconData icon, VoidCallback onTap) {
    return GestureDetector(
      onTap: onTap,
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            padding: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(8),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.1),
                  blurRadius: 8,
                  offset: Offset(0, 2),
                ),
              ],
            ),
            child: Text(
              label,
              style: TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.w500,
                color: Color(0xFF2C2C2C),
              ),
            ),
          ),
          SizedBox(width: 12),
          Container(
            width: 48,
            height: 48,
            decoration: BoxDecoration(
              color: Color(0xFFD32F2F),
              shape: BoxShape.circle,
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.2),
                  blurRadius: 8,
                  offset: Offset(0, 2),
                ),
              ],
            ),
            child: Icon(icon, color: Colors.white, size: 24),
          ),
        ],
      ),
    );
  }

  void _showLogoutDialog() {
    // Logout dialog is now handled by AppDrawer
  }

  Widget _buildStatCard(String label, int value) {
    final screenWidth = MediaQuery.of(context).size.width;
    final isTablet = screenWidth > 600;
    
    return Container(
      width: isTablet ? 180 : 140,
      padding: EdgeInsets.all(isTablet ? 20 : 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 4,
            offset: Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Text(
            label,
            style: TextStyle(
              fontSize: isTablet ? 14 : 12,
              color: Color(0xFF9E9E9E),
            ),
          ),
          SizedBox(height: 8),
          Text(
            '$value',
            style: TextStyle(
              fontSize: isTablet ? 32 : 28,
              fontWeight: FontWeight.bold,
              color: Color(0xFF2C2C2C),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildUserCard(Map<String, dynamic> user) {
    final screenWidth = MediaQuery.of(context).size.width;
    final isTablet = screenWidth > 600;
    
    final name = user['name'] ?? 'Unknown';
    final email = user['email'] ?? '';
    final role = user['role'] ?? 'user';
    final isActive = user['active'] == true || user['active'] == 1;
    final initial = name.isNotEmpty ? name[0].toUpperCase() : 'U';
    
    String roleDisplay = role == 'admin' ? 'Admin' : role == 'instructor' ? 'Instructor' : 'User';
    String status = isActive ? 'ACTIVE' : 'EXPIRED';
    Color statusColor = isActive ? Colors.green : Color(0xFFD32F2F);
    
    return Container(
      margin: EdgeInsets.only(bottom: 12),
      padding: EdgeInsets.all(isTablet ? 20 : 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        children: [
          CircleAvatar(
            radius: isTablet ? 28 : 24,
            backgroundColor: Color(0xFFFFF5F5),
            child: Text(
              initial,
              style: TextStyle(
                fontSize: isTablet ? 24 : 20,
                fontWeight: FontWeight.bold,
                color: Color(0xFFD32F2F),
              ),
            ),
          ),
          SizedBox(width: isTablet ? 16 : 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Expanded(
                      child: Text(
                        name,
                        style: TextStyle(
                          fontSize: isTablet ? 18 : 16,
                          fontWeight: FontWeight.w600,
                          color: Color(0xFF2C2C2C),
                        ),
                      ),
                    ),
                    Text(
                      roleDisplay,
                      style: TextStyle(
                        fontSize: isTablet ? 16 : 14,
                        color: Color(0xFF9E9E9E),
                      ),
                    ),
                  ],
                ),
                SizedBox(height: 4),
                Text(
                  email,
                  style: TextStyle(
                    fontSize: isTablet ? 16 : 14,
                    color: Color(0xFF9E9E9E),
                  ),
                ),
              ],
            ),
          ),
          SizedBox(width: isTablet ? 16 : 12),
          Container(
            padding: EdgeInsets.symmetric(
              horizontal: isTablet ? 16 : 12,
              vertical: isTablet ? 8 : 6,
            ),
            decoration: BoxDecoration(
              color: statusColor.withOpacity(0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Text(
              status,
              style: TextStyle(
                fontSize: isTablet ? 14 : 12,
                fontWeight: FontWeight.w600,
                color: statusColor,
              ),
            ),
          ),
        ],
      ),
    );
  }
}
