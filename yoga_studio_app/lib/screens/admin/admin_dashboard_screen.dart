import 'package:flutter/material.dart';
import 'package:shared_preferences/shared_preferences.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import '../../services/api_service.dart';
import '../../widgets/base_screen.dart';
import '../../models/user_role.dart';
import '../../theme/app_colors.dart';
import '../../theme/app_text_styles.dart';
import '../../theme/app_dimensions.dart';
import '../common/profile_screen.dart';
import '../common/splash_screen.dart';
import 'users_screen.dart';
import 'meetings_screen.dart';

class AdminDashboardScreen extends StatefulWidget {
  const AdminDashboardScreen({super.key});

  @override
  State<AdminDashboardScreen> createState() => _AdminDashboardScreenState();
}

class _AdminDashboardScreenState extends State<AdminDashboardScreen> {
  Map<String, dynamic>? _user;
  bool _isLoading = true;
  Map<String, dynamic> _dashboardData = {};

  @override
  void initState() {
    super.initState();
    _loadUserData();
    _fetchDashboardData();
  }

  Future<void> _loadUserData() async {
    final prefs = await SharedPreferences.getInstance();
    final userString = prefs.getString('user');
    
    if (userString != null) {
      setState(() {
        _user = jsonDecode(userString);
      });
    }
  }

  Future<void> _fetchDashboardData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) {
        if (mounted) {
          Navigator.of(context).pushAndRemoveUntil(
            MaterialPageRoute(builder: (context) => const SplashScreen()),
            (route) => false,
          );
        }
        return;
      }

      // Fetch dashboard stats from the admin API endpoint
      final response = await http.get(
        Uri.parse(ApiService.dashboardStats),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        
        // Check if response has 'data' wrapper (new format)
        final statsData = data['data'] ?? data;
        
        setState(() {
          _dashboardData = {
            'total_users': statsData['totalUsers'] ?? 0,
            'active_plans': statsData['activeSubscriptions'] ?? 0,
            'revenue': statsData['monthlyRevenue'] ?? 0,
            'upcoming_meetings': statsData['upcomingMeetings'] ?? 0,
            'today_meetings': statsData['todayMeetings'] ?? 0,
            'today_attendance': statsData['todayAttendance'] ?? 0,
            'pending_requests': statsData['pendingRequests'] ?? 0,
            'expiring_soon': statsData['expiringSoon'] ?? 0,
            'recent_activities': [
              {
                'title': 'Dashboard updated',
                'subtitle': 'Live data synced',
                'time': 'Just now',
                'icon': 'system'
              },
            ],
          };
          _isLoading = false;
        });
      } else if (response.statusCode == 403) {
        // User is not admin
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Access denied. Admin privileges required.'),
            backgroundColor: Colors.red,
          ),
        );
        Navigator.of(context).pushAndRemoveUntil(
          MaterialPageRoute(builder: (context) => const SplashScreen()),
          (route) => false,
        );
      } else {
        throw Exception('Failed to load dashboard stats');
      }
    } catch (e) {
      print('Dashboard fetch error: $e');
      setState(() {
        _dashboardData = {
          'total_users': 0,
          'active_plans': 0,
          'revenue': 0,
          'upcoming_meetings': 0,
          'today_meetings': 0,
          'today_attendance': 0,
          'pending_requests': 0,
          'recent_activities': [],
        };
        _isLoading = false;
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    return BaseScreen(
      role: UserRole.ADMIN,
      currentRoute: '/admin-dashboard',
      title: 'Yoga Studio Admin',
      appBarActions: [
        IconButton(
          icon: Icon(Icons.notifications_outlined, color: AppColors.textPrimary),
          onPressed: () {},
        ),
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
              _user != null && _user!['name'] != null 
                  ? _user!['name'][0].toUpperCase() 
                  : 'A',
              style: TextStyle(color: AppColors.textLight, fontWeight: FontWeight.bold),
            ),
          ),
        ),
        SizedBox(width: AppDimensions.paddingLarge),
      ],
      backgroundColor: AppColors.background,
      child: _isLoading
          ? Center(child: CircularProgressIndicator(color: AppColors.primary))
          : RefreshIndicator(
              onRefresh: _fetchDashboardData,
              color: AppColors.primary,
              child: SingleChildScrollView(
                physics: AlwaysScrollableScrollPhysics(),
                padding: EdgeInsets.all(16),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    // Welcome Section
                    Text(
                      'Welcome back,',
                      style: AppTextStyles.h2,
                    ),
                    Text(
                      '${_user?['name'] ?? 'Admin'}!',
                      style: AppTextStyles.h2,
                    ),
                    SizedBox(height: AppDimensions.paddingSmall),
                    Text(
                      "Here's a summary of today's status.",
                      style: AppTextStyles.bodyMedium.copyWith(color: AppColors.textSecondary),
                    ),
                    
                    SizedBox(height: 24),
                    
                    // Stats Cards
                    Row(
                      children: [
                        Expanded(
                          child: _buildStatCard(
                            'Total Users',
                            '${_dashboardData['total_users'] ?? 0}',
                            Icons.people_outline,
                            Color(0xFFFFEBEE),
                            Color(0xFFD32F2F),
                          ),
                        ),
                        SizedBox(width: 12),
                        Expanded(
                          child: _buildStatCard(
                            'Active Plans',
                            '${_dashboardData['active_plans'] ?? 0}',
                            Icons.card_membership_outlined,
                            Color(0xFFFFEBEE),
                            Color(0xFFD32F2F),
                          ),
                        ),
                      ],
                    ),
                    
                    SizedBox(height: 12),
                    
                    Row(
                      children: [
                        Expanded(
                          child: _buildStatCard(
                            'Revenue',
                            'Rs ${_dashboardData['revenue'] ?? 0}',
                            Icons.currency_rupee,
                            Color(0xFFFFEBEE),
                            Color(0xFFD32F2F),
                          ),
                        ),
                        SizedBox(width: 12),
                        Expanded(
                          child: _buildStatCard(
                            'Upcoming',
                            '${_dashboardData['upcoming_meetings'] ?? 0}',
                            Icons.event_outlined,
                            Color(0xFFFFEBEE),
                            Color(0xFFD32F2F),
                          ),
                        ),
                      ],
                    ),
                    
                    SizedBox(height: 24),
                    
                    // Quick Actions
                    Text(
                      'Quick Actions',
                      style: AppTextStyles.h4,
                    ),
                    SizedBox(height: AppDimensions.marginMedium),
                    Row(
                      children: [
                        _buildQuickAction('Create\nMeeting', Icons.videocam_outlined, () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(builder: (context) => const MeetingsScreen()),
                          );
                        }),
                        SizedBox(width: 12),
                        _buildQuickAction('Add User', Icons.person_add_outlined, () {
                          Navigator.push(
                            context,
                            MaterialPageRoute(builder: (context) => const UsersScreen()),
                          );
                        }),
                        SizedBox(width: 12),
                        _buildQuickAction('Add Subs', Icons.card_membership_outlined, () {
                          ScaffoldMessenger.of(context).showSnackBar(
                            SnackBar(
                              content: Text('Subscriptions feature coming soon'),
                              backgroundColor: Colors.orange,
                            ),
                          );
                        }),
                      ],
                    ),
                    
                    SizedBox(height: 24),
                    
                    // Upcoming Zoom Meetings
                    _buildSectionCard(
                      'Upcoming Zoom Meetings',
                      Icons.event,
                      'No upcoming meetings',
                    ),
                    
                    SizedBox(height: 16),
                    
                    // Today's Activity
                    Container(
                      padding: EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            "Today's Activity",
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF2C2C2C),
                            ),
                          ),
                          SizedBox(height: 16),
                          _buildActivityRow('Meetings', _dashboardData['today_meetings'] ?? 0),
                          Divider(height: 24),
                          _buildActivityRow('Attendance', _dashboardData['today_attendance'] ?? 0),
                          Divider(height: 24),
                          _buildActivityRow('Pending Requests', _dashboardData['pending_requests'] ?? 0),
                        ],
                      ),
                    ),
                    
                    SizedBox(height: 16),
                    
                    // Recent Activity
                    Container(
                      padding: EdgeInsets.all(16),
                      decoration: BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.circular(12),
                      ),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'Recent Activity',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w600,
                              color: Color(0xFF2C2C2C),
                            ),
                          ),
                          SizedBox(height: 16),
                          ...(_dashboardData['recent_activities'] as List? ?? []).map((activity) {
                            return _buildRecentActivityItem(
                              activity['title'],
                              activity['subtitle'],
                              activity['time'],
                              activity['icon'] == 'system' ? Icons.settings : Icons.person,
                            );
                          }).toList(),
                        ],
                      ),
                    ),
                    
                    SizedBox(height: 16),
                    
                    // Status Indicators
                    Wrap(
                      spacing: 12,
                      runSpacing: 8,
                      children: [
                        _buildStatusChip('Zoom API: ACTIVE', Colors.green),
                        _buildStatusChip('Email: CONNECTED', Colors.green),
                        _buildStatusChip('Payments: ACTIVE', Colors.green),
                      ],
                    ),
                    
                    SizedBox(height: 80),
                  ],
                ),
              ),
            ),
    );
  }

  Widget _buildStatCard(String title, String value, IconData icon, Color bgColor, Color iconColor) {
    final isClickable = title == 'Total Users';
    
    return InkWell(
      onTap: isClickable ? () {
        Navigator.push(
          context,
          MaterialPageRoute(builder: (context) => const UsersScreen()),
        );
      } : null,
      borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
      child: Container(
        padding: EdgeInsets.all(AppDimensions.paddingLarge),
        decoration: BoxDecoration(
          color: AppColors.surface,
          borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
          border: isClickable ? Border.all(color: AppColors.primary.withOpacity(0.3), width: 1) : null,
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              padding: EdgeInsets.all(AppDimensions.paddingSmall),
              decoration: BoxDecoration(
                color: bgColor,
                borderRadius: BorderRadius.circular(AppDimensions.radiusSmall),
              ),
              child: Icon(icon, color: iconColor, size: AppDimensions.iconMedium),
            ),
            SizedBox(height: AppDimensions.marginMedium),
            Row(
              children: [
                Expanded(
                  child: Text(
                    title,
                    style: AppTextStyles.caption,
                  ),
                ),
                if (isClickable)
                  Icon(Icons.arrow_forward_ios, size: AppDimensions.iconSmall, color: AppColors.primary),
              ],
            ),
            SizedBox(height: AppDimensions.paddingSmall),
            Text(
              value,
              style: AppTextStyles.statValue,
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildQuickAction(String label, IconData icon, VoidCallback onTap) {
    return Expanded(
      child: InkWell(
        onTap: onTap,
        child: Container(
          padding: EdgeInsets.all(AppDimensions.paddingLarge),
          decoration: BoxDecoration(
            color: AppColors.primary,
            borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
          ),
          child: Column(
            children: [
              Icon(icon, color: AppColors.textLight, size: AppDimensions.iconXLarge),
              SizedBox(height: AppDimensions.paddingSmall),
              Text(
                label,
                textAlign: TextAlign.center,
                style: AppTextStyles.caption.copyWith(
                  color: AppColors.textLight,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildSectionCard(String title, IconData icon, String message) {
    return Container(
      padding: EdgeInsets.all(AppDimensions.paddingLarge),
      decoration: BoxDecoration(
        color: AppColors.surface,
        borderRadius: BorderRadius.circular(AppDimensions.radiusMedium),
      ),
      child: Column(
        children: [
          Icon(icon, size: AppDimensions.iconXXLarge, color: AppColors.textSecondary),
          SizedBox(height: AppDimensions.marginMedium),
          Text(
            title,
            style: AppTextStyles.h4,
          ),
          SizedBox(height: AppDimensions.paddingSmall),
          Text(
            message,
            style: AppTextStyles.bodyMedium.copyWith(color: AppColors.textSecondary),
          ),
        ],
      ),
    );
  }

  Widget _buildActivityRow(String label, int count) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(
          label,
          style: AppTextStyles.bodyMedium,
        ),
        Text(
          '$count',
          style: AppTextStyles.bodyMedium.copyWith(fontWeight: FontWeight.w600),
        ),
      ],
    );
  }

  Widget _buildRecentActivityItem(String title, String subtitle, String time, IconData icon) {
    return Padding(
      padding: EdgeInsets.only(bottom: AppDimensions.paddingLarge),
      child: Row(
        children: [
          Container(
            padding: EdgeInsets.all(AppDimensions.paddingSmall),
            decoration: BoxDecoration(
              color: AppColors.primaryLight,
              borderRadius: BorderRadius.circular(AppDimensions.radiusSmall),
            ),
            child: Icon(icon, color: AppColors.primary, size: AppDimensions.iconMedium),
          ),
          SizedBox(width: AppDimensions.marginMedium),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  title,
                  style: AppTextStyles.bodyMedium.copyWith(fontWeight: FontWeight.w500),
                ),
                Text(
                  subtitle,
                  style: AppTextStyles.caption,
                ),
              ],
            ),
          ),
          Text(
            time,
            style: AppTextStyles.caption,
          ),
        ],
      ),
    );
  }

  Widget _buildStatusChip(String label, Color color) {
    return Container(
      padding: EdgeInsets.symmetric(
        horizontal: AppDimensions.paddingMedium,
        vertical: AppDimensions.paddingSmall / 2,
      ),
      decoration: BoxDecoration(
        color: color.withOpacity(0.1),
        borderRadius: BorderRadius.circular(AppDimensions.paddingLarge),
      ),
      child: Row(
        mainAxisSize: MainAxisSize.min,
        children: [
          Container(
            width: 8,
            height: 8,
            decoration: BoxDecoration(
              color: color,
              shape: BoxShape.circle,
            ),
          ),
          SizedBox(width: AppDimensions.paddingSmall / 2),
          Text(
            label,
            style: AppTextStyles.caption.copyWith(
              color: color,
              fontWeight: FontWeight.w500,
            ),
          ),
        ],
      ),
    );
  }
}
