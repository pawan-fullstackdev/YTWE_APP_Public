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

class SubscriptionsScreen extends StatefulWidget {
  const SubscriptionsScreen({super.key});

  @override
  State<SubscriptionsScreen> createState() => _SubscriptionsScreenState();
}

class _SubscriptionsScreenState extends State<SubscriptionsScreen> {
  bool _isLoading = true;
  List<dynamic> _subscriptions = [];
  List<dynamic> _filteredSubscriptions = [];
  final TextEditingController _searchController = TextEditingController();
  String _selectedFilter = 'All Plans';
  String _adminName = 'Admin';
  
  // Stats
  int _totalSubscriptions = 0;
  int _activeSubscriptions = 0;
  int _expiringSubscriptions = 0;
  int _expiredSubscriptions = 0;

  @override
  void initState() {
    super.initState();
    _fetchAdminProfile();
    _fetchStats();
    _fetchSubscriptions();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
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
      // Silently fail
    }
  }

  Future<void> _fetchStats() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) return;

      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/admin/subscriptions/stats'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        setState(() {
          _totalSubscriptions = data['data']['total'] ?? 0;
          _activeSubscriptions = data['data']['active'] ?? 0;
          _expiringSubscriptions = data['data']['expiring'] ?? 0;
          _expiredSubscriptions = data['data']['expired'] ?? 0;
        });
      }
    } catch (e) {
      // Silently fail
    }
  }

  Future<void> _fetchSubscriptions() async {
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

      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/admin/subscriptions'),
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
          _subscriptions = data['data'] ?? [];
          _filteredSubscriptions = _subscriptions;
          _isLoading = false;
        });
      } else if (response.statusCode == 404) {
        setState(() {
          _subscriptions = [];
          _filteredSubscriptions = [];
          _isLoading = false;
        });
      } else {
        throw Exception('Failed to load subscriptions');
      }
    } catch (e) {
      setState(() {
        _subscriptions = [];
        _filteredSubscriptions = [];
        _isLoading = false;
      });
      
      if (!e.toString().contains('404') && !e.toString().contains('Connection')) {
        print('Subscription fetch error: $e');
      }
    }
  }

  void _searchSubscriptions(String query) {
    setState(() {
      if (query.isEmpty) {
        _filteredSubscriptions = _subscriptions;
      } else {
        _filteredSubscriptions = _subscriptions.where((subscription) {
          final userName = subscription['user']?['name']?.toString().toLowerCase() ?? '';
          final email = subscription['user']?['email']?.toString().toLowerCase() ?? '';
          final planName = subscription['plan']?['name']?.toString().toLowerCase() ?? '';
          final searchLower = query.toLowerCase();
          return userName.contains(searchLower) || 
                 email.contains(searchLower) ||
                 planName.contains(searchLower);
        }).toList();
      }
      _applyFilter(_selectedFilter);
    });
  }

  void _applyFilter(String filter) {
    setState(() {
      _selectedFilter = filter;
      
      List<dynamic> baseList = _searchController.text.isEmpty 
          ? _subscriptions 
          : _subscriptions.where((subscription) {
              final userName = subscription['user']?['name']?.toString().toLowerCase() ?? '';
              final email = subscription['user']?['email']?.toString().toLowerCase() ?? '';
              final planName = subscription['plan']?['name']?.toString().toLowerCase() ?? '';
              final searchLower = _searchController.text.toLowerCase();
              return userName.contains(searchLower) || 
                     email.contains(searchLower) ||
                     planName.contains(searchLower);
            }).toList();
      
      if (filter == 'All Plans') {
        _filteredSubscriptions = baseList;
      } else if (filter == 'Monthly') {
        _filteredSubscriptions = baseList.where((subscription) {
          final validityDays = subscription['plan']?['validity_days'] ?? 0;
          return validityDays <= 31;
        }).toList();
      } else if (filter == 'Annual') {
        _filteredSubscriptions = baseList.where((subscription) {
          final validityDays = subscription['plan']?['validity_days'] ?? 0;
          return validityDays > 31;
        }).toList();
      }
    });
  }

  void _clearFilters() {
    setState(() {
      _searchController.clear();
      _selectedFilter = 'All Plans';
      _filteredSubscriptions = _subscriptions;
    });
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

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final isTablet = screenWidth > 600;
    
    return BaseScreen(
      role: UserRole.ADMIN,
      currentRoute: '/admin-subscriptions',
      title: 'Subscriptions',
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
      showBottomNav: false,
      child: _isLoading
          ? Center(
              child: CircularProgressIndicator(color: AppColors.primary),
            )
          : RefreshIndicator(
              onRefresh: () async {
                await _fetchStats();
                await _fetchSubscriptions();
              },
              color: AppColors.primary,
              child: CustomScrollView(
                slivers: [
                  // Stats Section
                  SliverToBoxAdapter(
                    child: Container(
                      color: AppColors.surface,
                      padding: EdgeInsets.all(AppDimensions.paddingLarge),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          // Stats Cards Grid
                          GridView.count(
                            shrinkWrap: true,
                            physics: NeverScrollableScrollPhysics(),
                            crossAxisCount: 2,
                            mainAxisSpacing: AppDimensions.marginMedium,
                            crossAxisSpacing: AppDimensions.marginMedium,
                            childAspectRatio: isTablet ? 2.0 : 1.4,
                            children: [
                              _buildStatCard(
                                'TOTAL',
                                _totalSubscriptions,
                                Icons.inventory_2,
                                AppColors.primary.withOpacity(0.1),
                                AppColors.primary,
                              ),
                              _buildStatCard(
                                'ACTIVE',
                                _activeSubscriptions,
                                Icons.check_circle,
                                AppColors.success.withOpacity(0.1),
                                AppColors.success,
                              ),
                              _buildStatCard(
                                'EXPIRING',
                                _expiringSubscriptions,
                                Icons.access_time,
                                AppColors.warning.withOpacity(0.1),
                                AppColors.warning,
                              ),
                              _buildStatCard(
                                'EXPIRED',
                                _expiredSubscriptions,
                                Icons.cancel,
                                AppColors.error.withOpacity(0.1),
                                AppColors.error,
                              ),
                            ],
                          ),
                          
                          SizedBox(height: AppDimensions.paddingLarge),
                          
                          // Search Bar
                          Container(
                            height: 50,
                            decoration: BoxDecoration(
                              color: AppColors.background,
                              borderRadius: BorderRadius.circular(25),
                            ),
                            child: TextField(
                              controller: _searchController,
                              onChanged: _searchSubscriptions,
                              decoration: InputDecoration(
                                hintText: 'Search subscriptions...',
                                prefixIcon: Icon(Icons.search, color: AppColors.textSecondary),
                                border: InputBorder.none,
                                contentPadding: EdgeInsets.symmetric(
                                  horizontal: AppDimensions.paddingXLarge,
                                  vertical: 14,
                                ),
                              ),
                            ),
                          ),
                          
                          SizedBox(height: AppDimensions.paddingLarge),
                          
                          // Filter Chips
                          SingleChildScrollView(
                            scrollDirection: Axis.horizontal,
                            child: Row(
                              children: [
                                _buildFilterChip('All Plans'),
                                SizedBox(width: AppDimensions.paddingSmall),
                                _buildFilterChip('Monthly'),
                                SizedBox(width: AppDimensions.paddingSmall),
                                _buildFilterChip('Annual'),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  
                  // Subscriptions List
                  _filteredSubscriptions.isEmpty
                      ? SliverFillRemaining(
                          hasScrollBody: false,
                          child: Padding(
                            padding: EdgeInsets.only(bottom: 100),
                            child: Center(
                              child: SingleChildScrollView(
                                child: Column(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    Container(
                                      width: 100,
                                      height: 100,
                                      decoration: BoxDecoration(
                                        color: AppColors.primary.withOpacity(0.1),
                                        shape: BoxShape.circle,
                                      ),
                                      child: Icon(
                                        Icons.inventory_2_outlined,
                                        size: 50,
                                        color: AppColors.primary.withOpacity(0.5),
                                      ),
                                    ),
                                    SizedBox(height: AppDimensions.paddingXLarge),
                                    Text(
                                      'No subscriptions found',
                                      style: AppTextStyles.h3,
                                    ),
                                    SizedBox(height: AppDimensions.paddingSmall),
                                    Padding(
                                      padding: EdgeInsets.symmetric(horizontal: 40),
                                      child: Text(
                                        'It looks like there are no active\nsubscriptions matching your\ncurrent filters. Try adjusting them or\nclear your search.',
                                        textAlign: TextAlign.center,
                                        style: AppTextStyles.bodyMedium.copyWith(
                                          color: AppColors.textSecondary,
                                          height: 1.5,
                                        ),
                                      ),
                                    ),
                                    SizedBox(height: AppDimensions.paddingXLarge),
                                    OutlinedButton(
                                      onPressed: _clearFilters,
                                      style: OutlinedButton.styleFrom(
                                        foregroundColor: AppColors.primary,
                                        side: BorderSide(color: AppColors.primary, width: 2),
                                        padding: EdgeInsets.symmetric(
                                          horizontal: 32,
                                          vertical: 12,
                                        ),
                                        shape: RoundedRectangleBorder(
                                          borderRadius: BorderRadius.circular(25),
                                        ),
                                      ),
                                      child: Text('Clear Filters'),
                                    ),
                                  ],
                                ),
                              ),
                            ),
                          ),
                        )
                      : SliverPadding(
                          padding: EdgeInsets.fromLTRB(
                            AppDimensions.paddingLarge,
                            AppDimensions.paddingLarge,
                            AppDimensions.paddingLarge,
                            100,
                          ),
                          sliver: SliverList(
                            delegate: SliverChildBuilderDelegate(
                              (context, index) {
                                final subscription = _filteredSubscriptions[index];
                                return _buildSubscriptionCard(subscription, isTablet);
                              },
                              childCount: _filteredSubscriptions.length,
                            ),
                          ),
                        ),
                ],
              ),
            ),
    );
  }

  Widget _buildStatCard(String label, int value, IconData icon, Color bgColor, Color iconColor) {
    return Container(
      padding: EdgeInsets.all(AppDimensions.paddingLarge),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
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
        children: [
          // Top row: Label on left, Icon on right
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Text(
                label,
                style: TextStyle(
                  color: AppColors.textSecondary,
                  fontSize: 12,
                  fontWeight: FontWeight.w500,
                  letterSpacing: 0.5,
                ),
              ),
              Container(
                padding: EdgeInsets.all(10),
                decoration: BoxDecoration(
                  color: bgColor,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(icon, color: iconColor, size: 24),
              ),
            ],
          ),
          
          SizedBox(height: AppDimensions.paddingMedium),
          
          // Bottom: Large number
          Text(
            '$value',
            style: TextStyle(
              fontSize: 36,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
              height: 1.0,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildFilterChip(String label) {
    final isSelected = _selectedFilter == label;
    
    return GestureDetector(
      onTap: () => _applyFilter(label),
      child: Container(
        padding: EdgeInsets.symmetric(
          horizontal: AppDimensions.paddingLarge,
          vertical: AppDimensions.paddingMedium,
        ),
        decoration: BoxDecoration(
          color: isSelected ? AppColors.primary : AppColors.surface,
          borderRadius: BorderRadius.circular(AppDimensions.radiusCircular),
        ),
        child: Text(
          label,
          style: AppTextStyles.bodyMedium.copyWith(
            color: isSelected ? AppColors.textLight : AppColors.textPrimary,
            fontWeight: isSelected ? FontWeight.w600 : FontWeight.normal,
          ),
        ),
      ),
    );
  }

  Widget _buildSubscriptionCard(Map<String, dynamic> subscription, bool isTablet) {
    final userName = subscription['user']?['name'] ?? 'Unknown User';
    final email = subscription['user']?['email'] ?? '';
    final planName = subscription['plan']?['name'] ?? 'Unknown Plan';
    final remainingSessions = subscription['remaining_sessions'] ?? 0;
    final validUntil = subscription['valid_until'] != null 
        ? DateTime.parse(subscription['valid_until'])
        : null;
    final status = subscription['status'] ?? 'unknown';
    
    Color statusColor;
    String statusText;
    
    switch (status.toLowerCase()) {
      case 'active':
        statusColor = AppColors.success;
        statusText = 'Active';
        break;
      case 'expired':
        statusColor = AppColors.error;
        statusText = 'Expired';
        break;
      case 'upcoming':
        statusColor = AppColors.info;
        statusText = 'Upcoming';
        break;
      case 'cancelled':
        statusColor = AppColors.textSecondary;
        statusText = 'Cancelled';
        break;
      default:
        statusColor = AppColors.textSecondary;
        statusText = status;
    }
    
    return Container(
      margin: EdgeInsets.only(bottom: AppDimensions.marginMedium),
      padding: EdgeInsets.all(isTablet ? 20 : AppDimensions.paddingLarge),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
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
        children: [
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      userName,
                      style: AppTextStyles.h4,
                    ),
                    if (email.isNotEmpty) ...[
                      SizedBox(height: 4),
                      Text(
                        email,
                        style: AppTextStyles.caption,
                      ),
                    ],
                  ],
                ),
              ),
              Container(
                padding: EdgeInsets.symmetric(
                  horizontal: AppDimensions.paddingMedium,
                  vertical: AppDimensions.paddingSmall / 2,
                ),
                decoration: BoxDecoration(
                  color: statusColor.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
                ),
                child: Text(
                  statusText,
                  style: AppTextStyles.captionBold.copyWith(
                    color: statusColor,
                  ),
                ),
              ),
            ],
          ),
          
          SizedBox(height: AppDimensions.paddingMedium),
          
          Divider(height: 1, color: AppColors.divider),
          
          SizedBox(height: AppDimensions.paddingMedium),
          
          Row(
            children: [
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      'Plan',
                      style: AppTextStyles.caption,
                    ),
                    SizedBox(height: 4),
                    Text(
                      planName,
                      style: AppTextStyles.bodyMedium.copyWith(
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ],
                ),
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text(
                    'Sessions Left',
                    style: AppTextStyles.caption,
                  ),
                  SizedBox(height: 4),
                  Text(
                    '$remainingSessions',
                    style: TextStyle(
                      fontSize: isTablet ? 20 : 18,
                      fontWeight: FontWeight.bold,
                      color: AppColors.primary,
                    ),
                  ),
                ],
              ),
            ],
          ),
          
          if (validUntil != null) ...[
            SizedBox(height: AppDimensions.paddingMedium),
            Row(
              children: [
                Icon(Icons.calendar_today, size: 14, color: AppColors.textSecondary),
                SizedBox(width: AppDimensions.paddingSmall / 2),
                Text(
                  'Valid until: ${validUntil.day}/${validUntil.month}/${validUntil.year}',
                  style: AppTextStyles.caption,
                ),
              ],
            ),
          ],
        ],
      ),
    );
  }
}
