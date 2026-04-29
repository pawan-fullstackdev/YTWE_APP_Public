import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../../services/api_service.dart';
import '../../services/auth_service.dart';
import '../../widgets/base_screen.dart';
import '../../models/user_role.dart';
import '../../theme/app_colors.dart';

class MySubscriptionScreen extends StatefulWidget {
  const MySubscriptionScreen({super.key});

  @override
  State<MySubscriptionScreen> createState() => _MySubscriptionScreenState();
}

class _MySubscriptionScreenState extends State<MySubscriptionScreen> {
  final AuthService _authService = AuthService();
  bool _isLoading = true;
  UserRole _role = UserRole.USER;
  
  // Subscription data
  Map<String, dynamic> _currentSubscription = {};
  List<dynamic> _availablePlans = [];
  Map<String, dynamic> _subscriptionStats = {};
  
  @override
  void initState() {
    super.initState();
    _loadRole();
    _fetchSubscriptionData();
  }
  
  Future<void> _loadRole() async {
    final role = await _authService.getCurrentUserRole();
    if (mounted) {
      setState(() {
        _role = role;
      });
    }
  }

  Future<void> _fetchSubscriptionData() async {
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

      // Fetch subscription data from multiple endpoints
      await Future.wait([
        _fetchCurrentSubscription(token),
        _fetchAvailablePlans(token),
        _fetchSubscriptionStats(token),
      ]);

    } catch (e) {
      _showError('Failed to load subscription data: ${e.toString()}');
      print('Subscription data fetch error: $e');
    } finally {
      setState(() {
        _isLoading = false;
      });
    }
  }

  Future<void> _fetchCurrentSubscription(String token) async {
    try {
      // Fetch current subscription from user dashboard
      final response = await http.get(
        Uri.parse(ApiService.userDashboard),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success'] == true && data['data'] != null) {
          final dashboardData = data['data'];
          
          setState(() {
            _currentSubscription = dashboardData['subscription'] ?? {};
            _subscriptionStats = dashboardData['stats'] ?? {};
          });
        }
      }
    } catch (e) {
      print('Current subscription fetch error: $e');
    }
  }

  Future<void> _fetchAvailablePlans(String token) async {
    try {
      final response = await http.get(
        Uri.parse(ApiService.plans),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success'] == true && data['data'] != null) {
          setState(() {
            _availablePlans = data['data'];
          });
        }
      }
    } catch (e) {
      print('Available plans fetch error: $e');
    }
  }

  Future<void> _fetchSubscriptionStats(String token) async {
    try {
      // Additional subscription stats if available from a separate endpoint
      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/subscription/current'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success'] == true && data['data'] != null) {
          // Merge additional stats if available
          setState(() {
            _subscriptionStats = {..._subscriptionStats, ...data['data']};
          });
        }
      }
    } catch (e) {
      print('Subscription stats fetch error: $e');
      // This is optional, so don't show error to user
    }
  }

  Future<void> _upgradePlan(int planId) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) {
        _showError('Please login again');
        return;
      }

      final response = await http.post(
        Uri.parse('${ApiService.baseUrl}/subscription/upgrade'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: jsonEncode({'plan_id': planId}),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        _showSuccess('Plan upgrade initiated successfully!');
        _fetchSubscriptionData(); // Refresh data
      } else {
        final errorData = jsonDecode(response.body);
        _showError(errorData['message'] ?? 'Failed to upgrade plan');
      }
    } catch (e) {
      _showError('Failed to upgrade plan: ${e.toString()}');
    }
  }

  Future<void> _queuePlan(int planId) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) {
        _showError('Please login again');
        return;
      }

      final response = await http.post(
        Uri.parse('${ApiService.baseUrl}/subscription/queue'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: jsonEncode({'plan_id': planId}),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        _showSuccess('Plan queued successfully!');
        _fetchSubscriptionData(); // Refresh data
      } else {
        final errorData = jsonDecode(response.body);
        _showError(errorData['message'] ?? 'Failed to queue plan');
      }
    } catch (e) {
      _showError('Failed to queue plan: ${e.toString()}');
    }
  }

  void _showError(String message) {
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text(message),
          backgroundColor: AppColors.error,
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
          backgroundColor: AppColors.success,
          behavior: SnackBarBehavior.floating,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    return BaseScreen(
      role: _role,
      currentRoute: '/my-subscription',
      title: 'My Subscription',
      backgroundColor: const Color(0xFFF5F5F5),
      child: _isLoading
          ? Center(
              child: CircularProgressIndicator(color: AppColors.primary),
            )
          : RefreshIndicator(
              onRefresh: _fetchSubscriptionData,
              color: AppColors.primary,
              child: SingleChildScrollView(
                physics: const AlwaysScrollableScrollPhysics(),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    const SizedBox(height: 16),
                    
                    // Current Plan Section
                    _buildModernCurrentPlanSection(),
                    
                    const SizedBox(height: 24),
                    
                    // Upgrade or Renew Section
                    _buildModernUpgradeSection(),
                    
                    const SizedBox(height: 24),
                  ],
                ),
              ),
            ),
    );
  }

  Widget _buildModernCurrentPlanSection() {
    final planName = _currentSubscription['plan_name'] ?? 'Demo Premium Plan';
    final price = _currentSubscription['price'] ?? 0;
    final validUntil = _currentSubscription['valid_until'];
    final totalSessions = _currentSubscription['total_sessions'] ?? 15;
    final usedSessions = _subscriptionStats['total_attended'] ?? 1;
    final remainingSessions = _subscriptionStats['sessions_left'] ?? 14;
    
    // Calculate validity remaining
    int daysRemaining = 62;
    if (validUntil != null && validUntil.isNotEmpty) {
      try {
        final validDate = DateTime.parse(validUntil);
        final now = DateTime.now();
        daysRemaining = validDate.difference(now).inDays;
        if (daysRemaining < 0) daysRemaining = 0;
      } catch (e) {
        daysRemaining = 0;
      }
    }
    
    // Calculate usage progress
    double usageProgress = 0.0;
    if (totalSessions > 0) {
      usageProgress = usedSessions / totalSessions;
    }
    final usagePercentage = (usageProgress * 100).round();
    
    return Container(
      margin: const EdgeInsets.all(16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Current Plan Header
          Text(
            'Current Plan',
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
          
          const SizedBox(height: 20),
          
          // Plan Card
          Container(
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: Colors.white,
              borderRadius: BorderRadius.circular(16),
              boxShadow: [
                BoxShadow(
                  color: Colors.black.withOpacity(0.08),
                  blurRadius: 20,
                  offset: const Offset(0, 4),
                ),
              ],
            ),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Plan Name and Price
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Expanded(
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            planName,
                            style: TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                              color: AppColors.textPrimary,
                            ),
                          ),
                          const SizedBox(height: 4),
                          Text(
                            'Valid for $daysRemaining more days',
                            style: TextStyle(
                              fontSize: 14,
                              color: AppColors.textSecondary,
                            ),
                          ),
                        ],
                      ),
                    ),
                    Text(
                      '₹$price',
                      style: TextStyle(
                        fontSize: 24,
                        fontWeight: FontWeight.bold,
                        color: AppColors.textPrimary,
                      ),
                    ),
                  ],
                ),
                
                const SizedBox(height: 24),
                
                // Sessions Stats Row
                Row(
                  children: [
                    Expanded(
                      child: _buildSessionStatCard(
                        'SESSIONS\nTOTAL',
                        totalSessions.toString(),
                        AppColors.textSecondary,
                      ),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: _buildSessionStatCard(
                        'USED',
                        usedSessions.toString(),
                        AppColors.textSecondary,
                      ),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: _buildSessionStatCard(
                        'REMAINING',
                        remainingSessions.toString(),
                        AppColors.primary,
                      ),
                    ),
                  ],
                ),
                
                const SizedBox(height: 24),
                
                // Usage Progress
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    Text(
                      'Usage Progress',
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w600,
                        color: AppColors.textPrimary,
                      ),
                    ),
                    Text(
                      '$usagePercentage% Completed',
                      style: TextStyle(
                        fontSize: 14,
                        fontWeight: FontWeight.w600,
                        color: AppColors.primary,
                      ),
                    ),
                  ],
                ),
                
                const SizedBox(height: 8),
                
                // Progress Bar
                Container(
                  height: 6,
                  decoration: BoxDecoration(
                    color: Colors.grey.shade200,
                    borderRadius: BorderRadius.circular(3),
                  ),
                  child: FractionallySizedBox(
                    alignment: Alignment.centerLeft,
                    widthFactor: usageProgress,
                    child: Container(
                      decoration: BoxDecoration(
                        color: AppColors.primary,
                        borderRadius: BorderRadius.circular(3),
                      ),
                    ),
                  ),
                ),
                
                const SizedBox(height: 24),
                
                // Additional Stats
                Row(
                  children: [
                    Expanded(
                      child: _buildModernIconStat(
                        Icons.card_membership,
                        'SUBSCRIPTIONS',
                        '1',
                        AppColors.primary,
                      ),
                    ),
                    Expanded(
                      child: _buildModernIconStat(
                        Icons.live_tv,
                        'LIVE\nCLASSES',
                        '0',
                        const Color(0xFF2196F3),
                      ),
                    ),
                    Expanded(
                      child: _buildModernIconStat(
                        Icons.play_circle_filled,
                        'RECORDINGS',
                        '4',
                        AppColors.primary,
                      ),
                    ),
                  ],
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildSessionStatCard(String label, String value, Color valueColor) {
    return Column(
      children: [
        Text(
          label,
          style: TextStyle(
            fontSize: 10,
            fontWeight: FontWeight.w600,
            color: AppColors.textSecondary,
            letterSpacing: 0.5,
          ),
          textAlign: TextAlign.center,
        ),
        const SizedBox(height: 8),
        Text(
          value,
          style: TextStyle(
            fontSize: 28,
            fontWeight: FontWeight.bold,
            color: valueColor,
          ),
        ),
      ],
    );
  }

  Widget _buildModernIconStat(IconData icon, String label, String value, Color color) {
    return Column(
      children: [
        Container(
          padding: const EdgeInsets.all(12),
          decoration: BoxDecoration(
            color: color.withOpacity(0.1),
            borderRadius: BorderRadius.circular(12),
          ),
          child: Icon(
            icon,
            color: color,
            size: 24,
          ),
        ),
        const SizedBox(height: 12),
        Text(
          label,
          textAlign: TextAlign.center,
          style: TextStyle(
            fontSize: 10,
            fontWeight: FontWeight.w600,
            color: AppColors.textSecondary,
            letterSpacing: 0.5,
            height: 1.2,
          ),
        ),
        const SizedBox(height: 4),
        Text(
          value,
          style: TextStyle(
            fontSize: 18,
            fontWeight: FontWeight.bold,
            color: AppColors.textPrimary,
          ),
        ),
      ],
    );
  }

  Widget _buildModernUpgradeSection() {
    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 16),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            'Upgrade or Renew',
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
          const SizedBox(height: 20),
          
          // Available Plans
          if (_availablePlans.isEmpty)
            _buildEmptyPlansState()
          else
            ..._availablePlans.map((plan) => _buildModernPlanCard(plan)).toList(),
        ],
      ),
    );
  }

  Widget _buildEmptyPlansState() {
    return Container(
      padding: const EdgeInsets.all(40),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.06),
            blurRadius: 15,
            offset: const Offset(0, 3),
          ),
        ],
      ),
      child: Column(
        children: [
          Container(
            width: 80,
            height: 80,
            decoration: BoxDecoration(
              color: AppColors.primary.withOpacity(0.1),
              shape: BoxShape.circle,
            ),
            child: Icon(
              Icons.card_membership,
              size: 40,
              color: AppColors.primary,
            ),
          ),
          const SizedBox(height: 16),
          Text(
            'No plans available',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w600,
              color: AppColors.textPrimary,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Check back later for new subscription plans',
            style: TextStyle(
              fontSize: 14,
              color: AppColors.textSecondary,
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget _buildModernPlanCard(Map<String, dynamic> plan) {
    final planName = plan['name'] ?? 'Unknown Plan';
    final price = plan['price'] ?? 0;
    final sessions = plan['sessions'] ?? 0;
    final validity = plan['validity_days'] ?? 0;
    final isRecommended = plan['is_recommended'] == true || planName.toLowerCase().contains('premium');
    
    return Container(
      margin: const EdgeInsets.only(bottom: 20),
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        border: isRecommended 
            ? Border.all(color: AppColors.primary, width: 2)
            : null,
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(isRecommended ? 0.1 : 0.06),
            blurRadius: isRecommended ? 20 : 15,
            offset: Offset(0, isRecommended ? 6 : 3),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Recommended Badge
          if (isRecommended)
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
              decoration: BoxDecoration(
                color: AppColors.primary,
                borderRadius: BorderRadius.circular(8),
              ),
              child: const Text(
                'RECOMMENDED',
                style: TextStyle(
                  color: Colors.white,
                  fontSize: 11,
                  fontWeight: FontWeight.w700,
                  letterSpacing: 0.5,
                ),
              ),
            ),
          
          if (isRecommended) const SizedBox(height: 16),
          
          // Plan Name and Price
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Expanded(
                child: Text(
                  planName,
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                    color: AppColors.textPrimary,
                  ),
                ),
              ),
              const SizedBox(width: 16),
              Text(
                '₹${price.toString().replaceAllMapped(RegExp(r'(\d{1,3})(?=(\d{3})+(?!\d))'), (Match m) => '${m[1]},')}',
                style: TextStyle(
                  fontSize: 28,
                  fontWeight: FontWeight.bold,
                  color: AppColors.primary,
                ),
              ),
            ],
          ),
          
          const SizedBox(height: 20),
          
          // Plan Features
          _buildFeatureRow(Icons.check_circle, '$sessions Sessions'),
          const SizedBox(height: 12),
          _buildFeatureRow(Icons.check_circle, '$validity Days Validity'),
          
          const SizedBox(height: 24),
          
          // Action Buttons
          Row(
            children: [
              Expanded(
                child: OutlinedButton(
                  onPressed: () => _queuePlan(plan['id']),
                  style: OutlinedButton.styleFrom(
                    side: BorderSide(color: AppColors.primary, width: 2),
                    foregroundColor: AppColors.primary,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                  ),
                  child: const Text(
                    'Queue Plan',
                    style: TextStyle(
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: ElevatedButton(
                  onPressed: () => _upgradePlan(plan['id']),
                  style: ElevatedButton.styleFrom(
                    backgroundColor: AppColors.primary,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(vertical: 16),
                    shape: RoundedRectangleBorder(
                      borderRadius: BorderRadius.circular(12),
                    ),
                    elevation: 0,
                  ),
                  child: const Text(
                    'Upgrade Now',
                    style: TextStyle(
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                    ),
                  ),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildFeatureRow(IconData icon, String text) {
    return Row(
      children: [
        Icon(
          icon,
          color: AppColors.success,
          size: 20,
        ),
        const SizedBox(width: 12),
        Text(
          text,
          style: TextStyle(
            fontSize: 15,
            fontWeight: FontWeight.w500,
            color: AppColors.textPrimary,
          ),
        ),
      ],
    );
  }
}
