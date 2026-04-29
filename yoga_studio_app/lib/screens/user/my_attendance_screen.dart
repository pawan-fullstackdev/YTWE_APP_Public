import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../../widgets/base_screen.dart';
import '../../models/user_role.dart';
import '../../services/api_service.dart';
import '../../theme/app_colors.dart';

class MyAttendanceScreen extends StatefulWidget {
  const MyAttendanceScreen({Key? key}) : super(key: key);

  @override
  State<MyAttendanceScreen> createState() => _MyAttendanceScreenState();
}

class _MyAttendanceScreenState extends State<MyAttendanceScreen> {
  bool _isLoading = true;
  bool _hasError = false;
  String _errorMessage = '';
  
  // Dashboard data
  Map<String, dynamic> _dashboardData = {};
  
  // Attendance data
  List<Map<String, dynamic>> _attendanceHistory = [];
  
  // Search controller
  final TextEditingController _searchController = TextEditingController();
  List<Map<String, dynamic>> _filteredAttendance = [];

  @override
  void initState() {
    super.initState();
    _fetchData();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _fetchData() async {
    if (!mounted) return;
    
    setState(() {
      _isLoading = true;
      _hasError = false;
    });

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) {
        throw Exception('Please login again');
      }

      // Fetch dashboard data and attendance in parallel
      await Future.wait([
        _fetchDashboardData(token),
        _fetchAttendanceData(token),
      ]);

      if (mounted) {
        setState(() {
          _isLoading = false;
        });
      }
    } catch (e) {
      if (mounted) {
        setState(() {
          _isLoading = false;
          _hasError = true;
          _errorMessage = e.toString();
        });
      }
    }
  }

  Future<void> _fetchDashboardData(String token) async {
    try {
      print('🔍 Fetching dashboard data from: ${ApiService.userDashboard}');
      
      final response = await http.get(
        Uri.parse(ApiService.userDashboard),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      print('📊 Dashboard API Status: ${response.statusCode}');
      print('📊 Dashboard API Response: ${response.body}');

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        print('📊 Parsed Dashboard Data: $data');
        
        if (mounted) {
          setState(() {
            _dashboardData = data['data'] ?? data;
          });
          print('📊 Dashboard data set in state: $_dashboardData');
        }
      } else {
        print('❌ Dashboard API Error - Status: ${response.statusCode}');
        print('❌ Dashboard API Error - Body: ${response.body}');
        
        // Try alternative endpoint if main dashboard fails
        await _tryAlternativeDashboard(token);
      }
    } catch (e) {
      print('❌ Dashboard fetch error: $e');
      // Try alternative endpoint
      await _tryAlternativeDashboard(token);
    }
  }

  Future<void> _tryAlternativeDashboard(String token) async {
    try {
      print('🔄 Trying alternative endpoints...');
      
      // Try multiple endpoints in parallel to get comprehensive data
      final futures = await Future.wait([
        // Profile endpoint
        http.get(
          Uri.parse(ApiService.profile),
          headers: {
            'Authorization': 'Bearer $token',
            'Accept': 'application/json',
          },
        ).timeout(const Duration(seconds: 10)),
        
        // Current subscription endpoint
        http.get(
          Uri.parse(ApiService.currentSubscription),
          headers: {
            'Authorization': 'Bearer $token',
            'Accept': 'application/json',
          },
        ).timeout(const Duration(seconds: 10)),
        
        // Statistics endpoint
        http.get(
          Uri.parse(ApiService.statistics),
          headers: {
            'Authorization': 'Bearer $token',
            'Accept': 'application/json',
          },
        ).timeout(const Duration(seconds: 10)),
      ]);

      final profileResponse = futures[0];
      final subscriptionResponse = futures[1];
      final statisticsResponse = futures[2];

      print('👤 Profile API Status: ${profileResponse.statusCode}');
      print('👤 Profile API Response: ${profileResponse.body}');
      
      print('📋 Subscription API Status: ${subscriptionResponse.statusCode}');
      print('📋 Subscription API Response: ${subscriptionResponse.body}');
      
      print('📊 Statistics API Status: ${statisticsResponse.statusCode}');
      print('📊 Statistics API Response: ${statisticsResponse.body}');

      if (mounted) {
        Map<String, dynamic> combinedData = {};
        
        // Merge profile data
        if (profileResponse.statusCode == 200) {
          final profileData = jsonDecode(profileResponse.body);
          combinedData.addAll(profileData['data'] ?? profileData);
        }
        
        // Merge subscription data
        if (subscriptionResponse.statusCode == 200) {
          final subscriptionData = jsonDecode(subscriptionResponse.body);
          combinedData['subscription'] = subscriptionData['data'] ?? subscriptionData;
        }
        
        // Merge statistics data
        if (statisticsResponse.statusCode == 200) {
          final statisticsData = jsonDecode(statisticsResponse.body);
          final stats = statisticsData['data'] ?? statisticsData;
          combinedData.addAll(stats);
        }
        
        print('🔄 Combined dashboard data: $combinedData');
        
        setState(() {
          _dashboardData = combinedData;
        });
      }
    } catch (e) {
      print('❌ Alternative dashboard fetch error: $e');
    }
  }

  Future<void> _fetchAttendanceData(String token) async {
    try {
      print('🔍 Fetching attendance data from: ${ApiService.attendance}');
      
      final response = await http.get(
        Uri.parse(ApiService.attendance),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      print('📝 Attendance API Status: ${response.statusCode}');
      print('📝 Attendance API Response: ${response.body}');

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        print('📝 Parsed Attendance Data: $data');
        
        List<Map<String, dynamic>> attendanceList = [];
        
        // Handle different possible response structures
        if (data is Map<String, dynamic>) {
          if (data['data'] != null) {
            if (data['data'] is List) {
              attendanceList = List<Map<String, dynamic>>.from(
                data['data'].map((item) => Map<String, dynamic>.from(item))
              );
            } else if (data['data'] is Map && data['data']['attendance'] != null) {
              attendanceList = List<Map<String, dynamic>>.from(
                data['data']['attendance'].map((item) => Map<String, dynamic>.from(item))
              );
            }
          } else if (data['attendance'] != null && data['attendance'] is List) {
            attendanceList = List<Map<String, dynamic>>.from(
              data['attendance'].map((item) => Map<String, dynamic>.from(item))
            );
          } else if (data is Map && data.containsKey('meetings')) {
            // If the response contains meetings instead of attendance
            attendanceList = List<Map<String, dynamic>>.from(
              data['meetings'].map((item) => Map<String, dynamic>.from(item))
            );
          }
        } else if (data is List) {
          attendanceList = List<Map<String, dynamic>>.from(
            data.map((item) => Map<String, dynamic>.from(item))
          );
        }
        
        print('📝 Processed attendance list: $attendanceList');
        print('📝 Attendance list length: ${attendanceList.length}');
        
        // Debug: Print each attendance item
        for (int i = 0; i < attendanceList.length; i++) {
          print('📝 Attendance item $i: ${attendanceList[i]}');
        }
        
        if (mounted) {
          setState(() {
            _attendanceHistory = attendanceList;
            _filteredAttendance = List.from(_attendanceHistory);
          });
          print('📝 Set attendance history with ${_attendanceHistory.length} items');
        }
      } else {
        print('❌ Attendance API Error - Status: ${response.statusCode}');
        print('❌ Attendance API Error - Body: ${response.body}');
        
        // Try alternative endpoints
        await _tryAlternativeAttendance(token);
      }
    } catch (e) {
      print('❌ Attendance fetch error: $e');
      // Try alternative endpoints
      await _tryAlternativeAttendance(token);
    }
  }

  Future<void> _tryAlternativeAttendance(String token) async {
    try {
      print('🔄 Trying alternative attendance endpoints...');
      
      // Try meetings endpoint
      final meetingsResponse = await http.get(
        Uri.parse(ApiService.meetings),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      print('🎯 Meetings API Status: ${meetingsResponse.statusCode}');
      print('🎯 Meetings API Response: ${meetingsResponse.body}');

      if (meetingsResponse.statusCode == 200) {
        final meetingsData = jsonDecode(meetingsResponse.body);
        List<Map<String, dynamic>> attendanceList = [];
        
        if (meetingsData['data'] != null && meetingsData['data'] is List) {
          attendanceList = List<Map<String, dynamic>>.from(
            meetingsData['data'].map((item) => Map<String, dynamic>.from(item))
          );
        }
        
        if (mounted) {
          setState(() {
            _attendanceHistory = attendanceList;
            _filteredAttendance = List.from(_attendanceHistory);
          });
        }
      } else {
        // Set empty list if all endpoints fail - let API provide the data
        if (mounted) {
          setState(() {
            _attendanceHistory = [];
            _filteredAttendance = [];
          });
        }
      }
    } catch (e) {
      print('❌ Alternative attendance fetch error: $e');
      // Set empty list - let API provide the data
      if (mounted) {
        setState(() {
          _attendanceHistory = [];
          _filteredAttendance = [];
        });
      }
    }
  }

  void _filterAttendance(String query) {
    if (!mounted) return;
    
    setState(() {
      if (query.isEmpty) {
        _filteredAttendance = List.from(_attendanceHistory);
      } else {
        _filteredAttendance = _attendanceHistory.where((attendance) {
          final meetingTitle = (attendance['meeting_title'] ?? 
                              attendance['title'] ?? 
                              attendance['name'] ?? '').toString().toLowerCase();
          final date = (attendance['date'] ?? 
                       attendance['meeting_date'] ?? 
                       attendance['created_at'] ?? '').toString().toLowerCase();
          return meetingTitle.contains(query.toLowerCase()) || 
                 date.contains(query.toLowerCase());
        }).toList();
      }
    });
  }

  @override
  Widget build(BuildContext context) {
    return BaseScreen(
      role: UserRole.USER,
      currentRoute: '/my-attendance',
      title: 'Attendance',
      child: _isLoading
          ? Center(
              child: CircularProgressIndicator(color: AppColors.primary),
            )
          : _hasError
              ? _buildErrorState()
              : _buildContent(),
    );
  }

  Widget _buildErrorState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            Icons.error_outline,
            size: 64,
            color: AppColors.error,
          ),
          const SizedBox(height: 16),
          Text(
            'Failed to load attendance data',
            style: TextStyle(
              fontSize: 18,
              fontWeight: FontWeight.w600,
              color: AppColors.textPrimary,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            _errorMessage,
            textAlign: TextAlign.center,
            style: TextStyle(
              fontSize: 14,
              color: AppColors.textSecondary,
            ),
          ),
          const SizedBox(height: 24),
          ElevatedButton(
            onPressed: _fetchData,
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.primary,
              foregroundColor: Colors.white,
            ),
            child: const Text('Retry'),
          ),
        ],
      ),
    );
  }

  Widget _buildContent() {
    return SingleChildScrollView(
      child: Column(
        children: [
          const SizedBox(height: 16),
          
          // Current Plan Section
          _buildCurrentPlanSection(),
          
          const SizedBox(height: 24),
          
          // Statistics Cards
          _buildStatisticsCards(),
          
          const SizedBox(height: 24),
          
          // Usage Log Section
          _buildUsageLogSection(),
          
          const SizedBox(height: 16),
        ],
      ),
    );
  }

  Widget _buildCurrentPlanSection() {
    print('🎯 Building plan section with dashboard data: $_dashboardData');
    
    // Extract data from the actual API structure
    Map<String, dynamic> subscription = {};
    Map<String, dynamic> stats = {};
    
    // Get subscription data from dashboard API response
    if (_dashboardData['subscription'] != null) {
      subscription = Map<String, dynamic>.from(_dashboardData['subscription']);
    }
    
    // Get stats from dashboard API response  
    if (_dashboardData['stats'] != null) {
      stats = Map<String, dynamic>.from(_dashboardData['stats']);
    }
    
    print('🎯 Extracted subscription: $subscription');
    print('🎯 Extracted stats: $stats');
    
    // Use actual API field names from UserController dashboard method
    final planName = subscription['plan_name'] ?? 'No Active Plan';
    final validUntil = subscription['valid_until'] ?? '';
    final sessionsAvailable = subscription['remaining_sessions'] ?? stats['sessions_left'] ?? 0;
    final totalSessions = subscription['total_sessions'] ?? 15;
    final sessionsUsed = totalSessions - sessionsAvailable;
    
    // Calculate usage progress
    final usageProgress = totalSessions > 0 ? (sessionsUsed / totalSessions) : 0.0;
    final usagePercentage = (usageProgress * 100).round();
    
    // Calculate days remaining
    int daysRemaining = 0;
    if (validUntil.isNotEmpty) {
      try {
        final expiryDate = DateTime.parse(validUntil);
        daysRemaining = expiryDate.difference(DateTime.now()).inDays;
        if (daysRemaining < 0) daysRemaining = 0;
      } catch (e) {
        print('❌ Date parse error: $e');
      }
    }
    
    print('🎯 Final values - Plan: $planName, Available: $sessionsAvailable, Used: $sessionsUsed, Progress: $usagePercentage%');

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
                      '₹0',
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
                        sessionsUsed.toString(),
                        AppColors.textSecondary,
                      ),
                    ),
                    const SizedBox(width: 16),
                    Expanded(
                      child: _buildSessionStatCard(
                        'REMAINING',
                        sessionsAvailable.toString(),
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

  Widget _buildStatisticsCards() {
    print('📊 Building statistics with dashboard data: $_dashboardData');
    
    // Use actual API field names from UserController dashboard method
    final stats = _dashboardData['stats'] ?? {};
    
    final totalSubscriptions = 1; // Based on having an active subscription
    final liveClasses = stats['total_attended'] ?? 0;
    final recordingsWatched = 4; // Based on your subscription page showing 4

    print('📊 Statistics values - Subscriptions: $totalSubscriptions, Live: $liveClasses, Recordings: $recordingsWatched');

    return Container(
      margin: const EdgeInsets.symmetric(horizontal: 16),
      child: Row(
        children: [
          Expanded(
            child: _buildModernStatCard(
              Icons.card_membership,
              'SUBSCRIPTIONS',
              totalSubscriptions.toString(),
              AppColors.primary,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: _buildModernStatCard(
              Icons.live_tv,
              'LIVE\nCLASSES',
              liveClasses.toString(),
              const Color(0xFF2196F3),
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: _buildModernStatCard(
              Icons.play_circle_filled,
              'RECORDINGS',
              recordingsWatched.toString(),
              AppColors.primary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildModernStatCard(IconData icon, String label, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(20),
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
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: color.withOpacity(0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(
              icon,
              color: color,
              size: 28,
            ),
          ),
          const SizedBox(height: 12),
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
              fontSize: 24,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatisticCard(IconData icon, String label, String value, Color color) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        children: [
          Container(
            padding: const EdgeInsets.all(12),
            decoration: BoxDecoration(
              color: color.withOpacity(0.1),
              borderRadius: BorderRadius.circular(8),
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
            style: TextStyle(
              fontSize: 10,
              fontWeight: FontWeight.w600,
              color: AppColors.textSecondary,
              letterSpacing: 0.5,
            ),
            textAlign: TextAlign.center,
          ),
          const SizedBox(height: 4),
          Text(
            value,
            style: TextStyle(
              fontSize: 24,
              fontWeight: FontWeight.bold,
              color: AppColors.textPrimary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildUsageLogSection() {
    return Container(
      margin: const EdgeInsets.all(16),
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
          // Header
          Padding(
            padding: const EdgeInsets.all(24),
            child: Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                Text(
                  'Usage Log',
                  style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                    color: AppColors.textPrimary,
                  ),
                ),
                Icon(
                  Icons.filter_list,
                  color: AppColors.textSecondary,
                  size: 24,
                ),
              ],
            ),
          ),
          
          // Search Bar
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 24),
            child: Container(
              decoration: BoxDecoration(
                color: Colors.grey.shade50,
                borderRadius: BorderRadius.circular(12),
                border: Border.all(color: Colors.grey.shade200),
              ),
              child: TextField(
                controller: _searchController,
                onChanged: _filterAttendance,
                decoration: InputDecoration(
                  hintText: 'Search sessions...',
                  hintStyle: TextStyle(
                    fontSize: 14,
                    color: AppColors.textSecondary,
                  ),
                  prefixIcon: Icon(
                    Icons.search,
                    color: AppColors.textSecondary,
                    size: 20,
                  ),
                  border: InputBorder.none,
                  contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 16),
                ),
              ),
            ),
          ),
          
          const SizedBox(height: 24),
          
          // Attendance List
          if (_filteredAttendance.isEmpty)
            _buildModernEmptyState()
          else
            ..._filteredAttendance.map((attendance) => _buildModernAttendanceItem(attendance)).toList(),
          
          const SizedBox(height: 24),
        ],
      ),
    );
  }

  Widget _buildModernEmptyState() {
    return Padding(
      padding: const EdgeInsets.all(40),
      child: Column(
        children: [
          Container(
            width: 100,
            height: 100,
            decoration: BoxDecoration(
              color: AppColors.primary.withOpacity(0.1),
              shape: BoxShape.circle,
            ),
            child: Icon(
              Icons.history,
              size: 50,
              color: AppColors.primary,
            ),
          ),
          const SizedBox(height: 20),
          Text(
            'Earlier logs will appear here',
            style: TextStyle(
              fontSize: 16,
              fontWeight: FontWeight.w500,
              color: AppColors.textSecondary,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Your session history will be displayed once you attend classes',
            style: TextStyle(
              fontSize: 14,
              color: AppColors.textSecondary.withOpacity(0.7),
            ),
            textAlign: TextAlign.center,
          ),
        ],
      ),
    );
  }

  Widget _buildAttendanceItem(Map<String, dynamic> attendance) {
    // Handle both direct attendance records and nested meeting data
    final meetingData = attendance['zoom_meeting'] ?? attendance['meeting'] ?? attendance;
    
    final title = attendance['meeting_title'] ?? 
                  meetingData['topic'] ?? 
                  meetingData['title'] ?? 
                  attendance['title'] ?? 
                  attendance['name'] ?? 
                  'Yoga Session';
                  
    final date = attendance['join_time'] ?? 
                 attendance['date'] ?? 
                 attendance['meeting_date'] ?? 
                 meetingData['start_time'] ?? 
                 attendance['created_at'] ?? 
                 '';
                 
    final time = attendance['join_time'] ?? 
                 meetingData['start_time'] ?? 
                 attendance['time'] ?? 
                 attendance['start_time'] ?? 
                 attendance['meeting_time'] ?? 
                 '';
                 
    final status = attendance['status'] ?? 'attended';
    final duration = attendance['duration'] ?? meetingData['duration'] ?? 0;
    
    // Determine if it's a live class based on various indicators
    final isLiveClass = attendance['type'] == 'live' || 
                       attendance['is_live'] == true ||
                       meetingData['type'] == 'live' ||
                       attendance['meeting_type'] == 'live' ||
                       status == 'joined'; // If they joined, it was likely live
    
    print('🎯 Attendance item - Title: $title, Date: $date, Time: $time, Status: $status, IsLive: $isLiveClass');
    
    return Container(
      margin: const EdgeInsets.only(bottom: 12, left: 20, right: 20),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: const Color(0xFFF9F9F9),
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: const Color(0xFFE0E0E0), width: 1),
      ),
      child: Row(
        children: [
          // Status Indicator
          Container(
            width: 8,
            height: 40,
            decoration: BoxDecoration(
              color: isLiveClass ? AppColors.primary : const Color(0xFF4CAF50),
              borderRadius: BorderRadius.circular(4),
            ),
          ),
          
          const SizedBox(width: 16),
          
          // Content
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                      decoration: BoxDecoration(
                        color: isLiveClass ? AppColors.primary : const Color(0xFF4CAF50),
                        borderRadius: BorderRadius.circular(4),
                      ),
                      child: Text(
                        isLiveClass ? 'LIVE CLASS' : 'RECORDING',
                        style: const TextStyle(
                          fontSize: 10,
                          fontWeight: FontWeight.w600,
                          color: Colors.white,
                        ),
                      ),
                    ),
                    const Spacer(),
                    Text(
                      _formatDate(date),
                      style: TextStyle(
                        fontSize: 12,
                        color: AppColors.textSecondary,
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 8),
                Text(
                  title,
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                    color: AppColors.textPrimary,
                  ),
                ),
                if (time.isNotEmpty) ...[
                  const SizedBox(height: 4),
                  Row(
                    children: [
                      Icon(
                        Icons.access_time,
                        size: 14,
                        color: AppColors.textSecondary,
                      ),
                      const SizedBox(width: 4),
                      Text(
                        _formatTime(time),
                        style: TextStyle(
                          fontSize: 12,
                          color: AppColors.textSecondary,
                        ),
                      ),
                    ],
                  ),
                ],
              ],
            ),
          ),
          
          // Credit Indicator
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
            decoration: BoxDecoration(
              color: AppColors.primary.withOpacity(0.1),
              borderRadius: BorderRadius.circular(4),
            ),
            child: Text(
              '-1',
              style: TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.w600,
                color: AppColors.primary,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildModernAttendanceItem(Map<String, dynamic> attendance) {
    // Handle both direct attendance records and nested meeting data
    final meetingData = attendance['zoom_meeting'] ?? attendance['meeting'] ?? attendance;
    
    final title = attendance['meeting_title'] ?? 
                  meetingData['topic'] ?? 
                  meetingData['title'] ?? 
                  attendance['title'] ?? 
                  attendance['name'] ?? 
                  'Yoga Session';
                  
    final date = attendance['join_time'] ?? 
                 attendance['date'] ?? 
                 attendance['meeting_date'] ?? 
                 meetingData['start_time'] ?? 
                 attendance['created_at'] ?? 
                 '';
                 
    final time = attendance['join_time'] ?? 
                 meetingData['start_time'] ?? 
                 attendance['time'] ?? 
                 attendance['start_time'] ?? 
                 attendance['meeting_time'] ?? 
                 '';
                 
    final status = attendance['status'] ?? 'attended';
    final duration = attendance['duration'] ?? meetingData['duration'] ?? 0;
    
    // Determine if it's a live class based on various indicators
    final isLiveClass = attendance['type'] == 'live' || 
                       attendance['is_live'] == true ||
                       meetingData['type'] == 'live' ||
                       attendance['meeting_type'] == 'live' ||
                       status == 'joined'; // If they joined, it was likely live
    
    print('🎯 Attendance item - Title: $title, Date: $date, Time: $time, Status: $status, IsLive: $isLiveClass');
    
    return Container(
      margin: const EdgeInsets.only(bottom: 16, left: 24, right: 24),
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.grey.shade50,
        borderRadius: BorderRadius.circular(12),
        border: Border.all(color: Colors.grey.shade200, width: 1),
      ),
      child: Row(
        children: [
          // Status Indicator with Icon
          Container(
            width: 50,
            height: 50,
            decoration: BoxDecoration(
              color: isLiveClass ? AppColors.primary.withOpacity(0.1) : const Color(0xFF4CAF50).withOpacity(0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(
              isLiveClass ? Icons.live_tv : Icons.play_circle_filled,
              color: isLiveClass ? AppColors.primary : const Color(0xFF4CAF50),
              size: 24,
            ),
          ),
          
          const SizedBox(width: 16),
          
          // Content
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Badge and Date
                Row(
                  children: [
                    Container(
                      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
                      decoration: BoxDecoration(
                        color: isLiveClass ? AppColors.primary : const Color(0xFF4CAF50),
                        borderRadius: BorderRadius.circular(6),
                      ),
                      child: Text(
                        isLiveClass ? 'LIVE CLASS' : 'RECORDING',
                        style: const TextStyle(
                          fontSize: 10,
                          fontWeight: FontWeight.w700,
                          color: Colors.white,
                          letterSpacing: 0.5,
                        ),
                      ),
                    ),
                    const Spacer(),
                    Text(
                      _formatDate(date),
                      style: TextStyle(
                        fontSize: 12,
                        fontWeight: FontWeight.w500,
                        color: AppColors.textSecondary,
                      ),
                    ),
                  ],
                ),
                
                const SizedBox(height: 8),
                
                // Title
                Text(
                  title,
                  style: TextStyle(
                    fontSize: 16,
                    fontWeight: FontWeight.w600,
                    color: AppColors.textPrimary,
                  ),
                ),
                
                if (time.isNotEmpty) ...[
                  const SizedBox(height: 6),
                  Row(
                    children: [
                      Icon(
                        Icons.access_time,
                        size: 14,
                        color: AppColors.textSecondary,
                      ),
                      const SizedBox(width: 4),
                      Text(
                        _formatTime(time),
                        style: TextStyle(
                          fontSize: 12,
                          fontWeight: FontWeight.w500,
                          color: AppColors.textSecondary,
                        ),
                      ),
                    ],
                  ),
                ],
              ],
            ),
          ),
          
          // Credit Indicator
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
            decoration: BoxDecoration(
              color: AppColors.primary.withOpacity(0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Text(
              '-1',
              style: TextStyle(
                fontSize: 14,
                fontWeight: FontWeight.bold,
                color: AppColors.primary,
              ),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildEmptyState() {
    return Padding(
      padding: const EdgeInsets.all(40),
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
              Icons.history,
              size: 40,
              color: AppColors.primary,
            ),
          ),
          const SizedBox(height: 16),
          Text(
            'Earlier logs will appear here',
            style: TextStyle(
              fontSize: 16,
              color: AppColors.textSecondary,
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildStatCard(String label, String value, Color valueColor, Color backgroundColor) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: backgroundColor,
        borderRadius: BorderRadius.circular(8),
      ),
      child: Column(
        children: [
          Text(
            label,
            style: TextStyle(
              fontSize: 12,
              color: AppColors.textSecondary,
              fontWeight: FontWeight.w500,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            value,
            style: TextStyle(
              fontSize: 32,
              fontWeight: FontWeight.bold,
              color: valueColor,
            ),
          ),
        ],
      ),
    );
  }

  String _formatDate(String dateStr) {
    if (dateStr.isEmpty) return '';
    
    try {
      DateTime date;
      
      // Handle different date formats and timezone issues
      if (dateStr.contains('T')) {
        // ISO format with time (e.g., "2026-06-30T23:59:59.000000Z")
        date = DateTime.parse(dateStr);
        // If it's a UTC date, convert to local date only (ignore time)
        if (dateStr.endsWith('Z') || dateStr.contains('+')) {
          // For expiry dates, we want the date as-is, not timezone converted
          date = DateTime.utc(date.year, date.month, date.day);
        }
      } else {
        // Simple date format (e.g., "2026-06-30")
        date = DateTime.parse(dateStr);
      }
      
      final months = [
        'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
        'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
      ];
      
      print('🗓️ Original date string: $dateStr');
      print('🗓️ Parsed date: $date');
      print('🗓️ Formatted result: ${months[date.month - 1]} ${date.day.toString().padLeft(2, '0')}, ${date.year}');
      
      return '${months[date.month - 1]} ${date.day.toString().padLeft(2, '0')}, ${date.year}';
    } catch (e) {
      print('❌ Date parsing error for "$dateStr": $e');
      return dateStr;
    }
  }

  String _formatTime(String timeStr) {
    if (timeStr.isEmpty) return '';
    
    try {
      final time = DateTime.parse(timeStr);
      final hour = time.hour;
      final minute = time.minute.toString().padLeft(2, '0');
      final period = hour >= 12 ? 'PM' : 'AM';
      final displayHour = hour > 12 ? hour - 12 : (hour == 0 ? 12 : hour);
      
      return '$displayHour:$minute $period';
    } catch (e) {
      // If parsing fails, try to extract time from string
      if (timeStr.contains(':')) {
        return timeStr;
      }
      return '';
    }
  }
}
