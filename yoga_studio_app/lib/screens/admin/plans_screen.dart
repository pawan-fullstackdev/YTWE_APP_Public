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
import 'create_plan_screen.dart';

class PlansScreen extends StatefulWidget {
  const PlansScreen({super.key});

  @override
  State<PlansScreen> createState() => _PlansScreenState();
}

class _PlansScreenState extends State<PlansScreen> {
  bool _isLoading = true;
  List<dynamic> _plans = [];
  List<dynamic> _filteredPlans = [];
  final TextEditingController _searchController = TextEditingController();
  String _selectedFilter = 'All';
  String _adminName = 'Admin';
  
  // Stats
  int _totalPlans = 0;
  String _mostPopular = 'N/A';
  double _avgRevenue = 0.0;
  int _activeViews = 0;

  @override
  void initState() {
    super.initState();
    _fetchAdminProfile();
    _fetchStats();
    _fetchPlans();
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
        Uri.parse('${ApiService.baseUrl}/admin/plans/stats'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        setState(() {
          _totalPlans = data['data']['total_plans'] ?? 0;
          _mostPopular = data['data']['most_popular'] ?? 'N/A';
          // Handle both string and number types for avg_revenue
          var avgRev = data['data']['avg_revenue'] ?? 0;
          if (avgRev is String) {
            _avgRevenue = double.tryParse(avgRev) ?? 0.0;
          } else {
            _avgRevenue = (avgRev as num).toDouble();
          }
          _activeViews = data['data']['active_views'] ?? 0;
        });
      }
    } catch (e) {
      // Silently fail
      print('Stats fetch error: $e');
    }
  }

  Future<void> _fetchPlans() async {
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
        Uri.parse('${ApiService.baseUrl}/admin/plans'),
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
          _plans = data['data'] ?? [];
          _filteredPlans = _plans;
          _isLoading = false;
        });
      } else if (response.statusCode == 404) {
        setState(() {
          _plans = [];
          _filteredPlans = [];
          _isLoading = false;
        });
      } else {
        throw Exception('Failed to load plans');
      }
    } catch (e) {
      setState(() {
        _plans = [];
        _filteredPlans = [];
        _isLoading = false;
      });
      
      if (!e.toString().contains('404') && !e.toString().contains('Connection')) {
        print('Plans fetch error: $e');
      }
    }
  }

  void _searchPlans(String query) {
    setState(() {
      if (query.isEmpty) {
        _filteredPlans = _plans;
      } else {
        _filteredPlans = _plans.where((plan) {
          final planName = plan['name']?.toString().toLowerCase() ?? '';
          final searchLower = query.toLowerCase();
          return planName.contains(searchLower);
        }).toList();
      }
      _applyFilter(_selectedFilter);
    });
  }

  void _applyFilter(String filter) {
    setState(() {
      _selectedFilter = filter;
      
      List<dynamic> baseList = _searchController.text.isEmpty 
          ? _plans 
          : _plans.where((plan) {
              final planName = plan['name']?.toString().toLowerCase() ?? '';
              final searchLower = _searchController.text.toLowerCase();
              return planName.contains(searchLower);
            }).toList();
      
      if (filter == 'All') {
        _filteredPlans = baseList;
      } else if (filter == 'Active') {
        _filteredPlans = baseList.where((plan) {
          return plan['is_active'] == true || plan['is_active'] == 1;
        }).toList();
      } else if (filter == 'Inactive') {
        _filteredPlans = baseList.where((plan) {
          return plan['is_active'] == false || plan['is_active'] == 0;
        }).toList();
      } else if (filter == 'Archived') {
        _filteredPlans = baseList.where((plan) {
          return plan['archived'] == true || plan['archived'] == 1;
        }).toList();
      }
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
      currentRoute: '/admin-plans',
      title: 'Plans Management',
      appBarActions: [
        IconButton(
          icon: Icon(Icons.notifications_outlined, color: AppColors.textPrimary),
          onPressed: () {
            // Notifications
          },
        ),
        SizedBox(width: 8),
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
              onRefresh: () async {
                await _fetchStats();
                await _fetchPlans();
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
                                'TOTAL PLANS',
                                _totalPlans.toString(),
                                Icons.inventory_2,
                                AppColors.primary.withOpacity(0.1),
                                AppColors.primary,
                              ),
                              _buildStatCard(
                                'MOST POPULAR',
                                _mostPopular,
                                Icons.trending_up,
                                Color(0xFFE91E63).withOpacity(0.1),
                                Color(0xFFE91E63),
                              ),
                              _buildStatCard(
                                'AVG REVENUE',
                                '₹${_avgRevenue.toStringAsFixed(1)}k',
                                Icons.account_balance_wallet,
                                Color(0xFFFF5722).withOpacity(0.1),
                                Color(0xFFFF5722),
                              ),
                              _buildStatCard(
                                'ACTIVE VIEWS',
                                _activeViews.toString(),
                                Icons.visibility,
                                Color(0xFFE91E63).withOpacity(0.1),
                                Color(0xFFE91E63),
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
                              onChanged: _searchPlans,
                              decoration: InputDecoration(
                                hintText: 'Search plans...',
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
                          
                          // New Plan Button
                          SizedBox(
                            width: double.infinity,
                            height: 50,
                            child: ElevatedButton.icon(
                              onPressed: () async {
                                // Navigate to create plan screen
                                final result = await Navigator.push(
                                  context,
                                  MaterialPageRoute(
                                    builder: (context) => const CreatePlanScreen(),
                                  ),
                                );
                                
                                // If plan was created successfully, refresh the list
                                if (result == true) {
                                  _fetchStats();
                                  _fetchPlans();
                                }
                              },
                              icon: Icon(Icons.add, color: Colors.white),
                              label: Text(
                                'New Plan',
                                style: TextStyle(
                                  color: Colors.white,
                                  fontSize: 16,
                                  fontWeight: FontWeight.w600,
                                ),
                              ),
                              style: ElevatedButton.styleFrom(
                                backgroundColor: AppColors.primary,
                                shape: RoundedRectangleBorder(
                                  borderRadius: BorderRadius.circular(25),
                                ),
                                elevation: 2,
                              ),
                            ),
                          ),
                          
                          SizedBox(height: AppDimensions.paddingLarge),
                          
                          // Filter Chips
                          SingleChildScrollView(
                            scrollDirection: Axis.horizontal,
                            child: Row(
                              children: [
                                _buildFilterChip('All'),
                                SizedBox(width: AppDimensions.paddingSmall),
                                _buildFilterChip('Active'),
                                SizedBox(width: AppDimensions.paddingSmall),
                                _buildFilterChip('Inactive'),
                                SizedBox(width: AppDimensions.paddingSmall),
                                _buildFilterChip('Archived'),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  
                  // Plans List Header
                  SliverToBoxAdapter(
                    child: Container(
                      color: AppColors.background,
                      padding: EdgeInsets.fromLTRB(
                        AppDimensions.paddingLarge,
                        AppDimensions.paddingLarge,
                        AppDimensions.paddingLarge,
                        AppDimensions.paddingSmall,
                      ),
                      child: Row(
                        children: [
                          Expanded(
                            flex: 2,
                            child: Text(
                              'PLAN NAME',
                              style: AppTextStyles.caption.copyWith(
                                fontWeight: FontWeight.w600,
                                color: AppColors.textSecondary,
                              ),
                            ),
                          ),
                          Expanded(
                            child: Text(
                              'DURATION',
                              style: AppTextStyles.caption.copyWith(
                                fontWeight: FontWeight.w600,
                                color: AppColors.textSecondary,
                              ),
                            ),
                          ),
                          Expanded(
                            child: Text(
                              'PRICE',
                              style: AppTextStyles.caption.copyWith(
                                fontWeight: FontWeight.w600,
                                color: AppColors.textSecondary,
                              ),
                              textAlign: TextAlign.right,
                            ),
                          ),
                        ],
                      ),
                    ),
                  ),
                  
                  // Plans List
                  _filteredPlans.isEmpty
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
                                      'No plans found',
                                      style: AppTextStyles.h3,
                                    ),
                                    SizedBox(height: AppDimensions.paddingSmall),
                                    Padding(
                                      padding: EdgeInsets.symmetric(horizontal: 40),
                                      child: Text(
                                        'Start by creating a new plan.',
                                        textAlign: TextAlign.center,
                                        style: AppTextStyles.bodyMedium.copyWith(
                                          color: AppColors.textSecondary,
                                          height: 1.5,
                                        ),
                                      ),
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
                            0,
                            AppDimensions.paddingLarge,
                            100,
                          ),
                          sliver: SliverList(
                            delegate: SliverChildBuilderDelegate(
                              (context, index) {
                                final plan = _filteredPlans[index];
                                return _buildPlanCard(plan, isTablet);
                              },
                              childCount: _filteredPlans.length,
                            ),
                          ),
                        ),
                ],
              ),
            ),
    );
  }

  Widget _buildStatCard(String label, String value, IconData icon, Color bgColor, Color iconColor) {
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
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Expanded(
                child: Text(
                  label,
                  style: TextStyle(
                    color: AppColors.textSecondary,
                    fontSize: 10,
                    fontWeight: FontWeight.w500,
                    letterSpacing: 0.5,
                  ),
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                ),
              ),
              SizedBox(width: 8),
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
          
          SizedBox(height: AppDimensions.paddingSmall),
          
          FittedBox(
            fit: BoxFit.scaleDown,
            alignment: Alignment.centerLeft,
            child: Text(
              value,
              style: TextStyle(
                fontSize: 28,
                fontWeight: FontWeight.bold,
                color: AppColors.textPrimary,
                height: 1.0,
              ),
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

  Widget _buildPlanCard(Map<String, dynamic> plan, bool isTablet) {
    final planName = plan['name'] ?? 'Unknown Plan';
    final sessions = plan['sessions'] ?? 0;
    final validityDays = plan['validity_days'] ?? 0;
    
    // Handle both string and number types for price
    var priceValue = plan['price'] ?? 0;
    double price;
    if (priceValue is String) {
      price = double.tryParse(priceValue) ?? 0.0;
    } else {
      price = (priceValue as num).toDouble();
    }
    
    final isActive = plan['is_active'] == true || plan['is_active'] == 1;
    
    return Container(
      margin: EdgeInsets.only(bottom: AppDimensions.marginMedium),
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
      child: Row(
        children: [
          // Plan Icon/Image
          Container(
            width: 50,
            height: 50,
            decoration: BoxDecoration(
              color: AppColors.primary.withOpacity(0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(
              Icons.card_membership,
              color: AppColors.primary,
              size: 24,
            ),
          ),
          
          SizedBox(width: AppDimensions.paddingMedium),
          
          // Plan Details
          Expanded(
            flex: 2,
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  planName,
                  style: AppTextStyles.h4.copyWith(fontSize: 15),
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                ),
                SizedBox(height: 4),
                Text(
                  isActive ? 'Active' : 'Inactive',
                  style: AppTextStyles.caption.copyWith(
                    color: isActive ? AppColors.success : AppColors.textSecondary,
                    fontWeight: FontWeight.w600,
                  ),
                ),
              ],
            ),
          ),
          
          // Duration
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  '$sessions',
                  style: AppTextStyles.bodyMedium.copyWith(
                    fontWeight: FontWeight.w600,
                    fontSize: 14,
                  ),
                ),
                Text(
                  'Sessions /',
                  style: AppTextStyles.caption.copyWith(fontSize: 10),
                ),
                Text(
                  '$validityDays Days',
                  style: AppTextStyles.caption.copyWith(fontSize: 10),
                ),
              ],
            ),
          ),
          
          // Price
          Expanded(
            child: Text(
              '₹${price.toStringAsFixed(0)}',
              style: TextStyle(
                fontSize: 16,
                fontWeight: FontWeight.bold,
                color: AppColors.primary,
              ),
              textAlign: TextAlign.right,
            ),
          ),
        ],
      ),
    );
  }
}
