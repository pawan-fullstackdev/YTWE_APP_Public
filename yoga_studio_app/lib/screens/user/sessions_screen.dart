import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../../services/api_service.dart';
import '../../services/auth_service.dart';
import '../../widgets/base_screen.dart';
import '../../models/user_role.dart';
import '../../theme/app_colors.dart';

class SessionsScreen extends StatefulWidget {
  const SessionsScreen({super.key});

  @override
  State<SessionsScreen> createState() => _SessionsScreenState();
}

class _SessionsScreenState extends State<SessionsScreen> {
  final AuthService _authService = AuthService();
  bool _isLoading = true;
  UserRole _role = UserRole.USER;
  
  // Session data
  Map<String, dynamic> _sessionStats = {};
  List<dynamic> _upcomingSessions = [];
  List<dynamic> _nextClasses = [];
  
  @override
  void initState() {
    super.initState();
    _loadRole();
    _fetchSessionData();
  }
  
  Future<void> _loadRole() async {
    final role = await _authService.getCurrentUserRole();
    if (mounted) {
      setState(() {
        _role = role;
      });
    }
  }

  Future<void> _fetchSessionData() async {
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

      // Fetch session statistics and upcoming sessions
      await Future.wait([
        _fetchSessionStats(token),
        _fetchUpcomingSessions(token),
        _fetchNextClasses(token),
      ]);

    } catch (e) {
      _showError('Failed to load session data: ${e.toString()}');
      print('Session data fetch error: $e');
    } finally {
      setState(() {
        _isLoading = false;
      });
    }
  }

  Future<void> _fetchSessionStats(String token) async {
    try {
      // Use the same dashboard API that provides session statistics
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
            _sessionStats = {
              'total_sessions': dashboardData['subscription']?['total_sessions'] ?? 0,
              'sessions_left': dashboardData['stats']?['sessions_left'] ?? 0,
              'attended_sessions': dashboardData['stats']?['total_attended'] ?? 0,
              'attendance_rate': dashboardData['stats']?['attendance_rate'] ?? 0,
              'current_streak': dashboardData['stats']?['current_streak'] ?? 0,
              'plan_name': dashboardData['subscription']?['plan_name'] ?? '',
              'valid_until': dashboardData['subscription']?['valid_until'] ?? '',
            };
          });
        }
      }
    } catch (e) {
      print('Session stats fetch error: $e');
      // Keep empty stats if API fails
      setState(() {
        _sessionStats = {};
      });
    }
  }

  Future<void> _fetchUpcomingSessions(String token) async {
    try {
      final response = await http.get(
        Uri.parse(ApiService.upcomingMeetings),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        if (data['success'] == true && data['data'] != null) {
          setState(() {
            _upcomingSessions = data['data'];
          });
        }
      }
    } catch (e) {
      print('Upcoming sessions fetch error: $e');
      setState(() {
        _upcomingSessions = [];
      });
    }
  }

  Future<void> _fetchNextClasses(String token) async {
    try {
      // Use the same dashboard API to get upcoming meetings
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
          final upcomingMeetings = dashboardData['upcoming_meetings'] ?? [];
          
          setState(() {
            _nextClasses = upcomingMeetings.map((meeting) => {
              'id': meeting['id'] ?? 0,
              'title': meeting['topic'] ?? 'Yoga Session',
              'instructor': 'Prachi', // Default instructor name
              'type': _getSessionType(meeting['topic'] ?? ''),
              'date': _formatMeetingDate(meeting['start_time']),
              'time': _formatMeetingTime(meeting['start_time']),
              'duration': '${meeting['duration'] ?? 60} Minutes',
              'status': meeting['status'] ?? 'available',
              'meeting_id': meeting['meeting_id'],
              'join_url': meeting['join_url'],
              'password': meeting['password'],
              'start_time': meeting['start_time'],
            }).toList();
          });
        }
      } else {
        setState(() {
          _nextClasses = [];
        });
      }
    } catch (e) {
      print('Next classes fetch error: $e');
      setState(() {
        _nextClasses = [];
      });
    }
  }

  String _getSessionType(String topic) {
    if (topic.toLowerCase().contains('vinyasa')) return 'VINYASA FLOW';
    if (topic.toLowerCase().contains('hatha')) return 'HATHA YOGA';
    if (topic.toLowerCase().contains('meditation')) return 'MEDITATION';
    if (topic.toLowerCase().contains('pranayama')) return 'PRANAYAMA';
    return 'YOGA SESSION';
  }

  String _formatMeetingDate(String? startTime) {
    if (startTime == null) return 'Today';
    try {
      final dateTime = DateTime.parse(startTime);
      final now = DateTime.now();
      final today = DateTime(now.year, now.month, now.day);
      final tomorrow = today.add(const Duration(days: 1));
      final meetingDate = DateTime(dateTime.year, dateTime.month, dateTime.day);
      
      if (meetingDate == today) return 'Today';
      if (meetingDate == tomorrow) return 'Tomorrow';
      
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      return '${dateTime.day} ${months[dateTime.month - 1]}';
    } catch (e) {
      return 'Today';
    }
  }

  String _formatMeetingTime(String? startTime) {
    if (startTime == null) return '07:30 AM';
    try {
      final dateTime = DateTime.parse(startTime);
      final hour = dateTime.hour;
      final minute = dateTime.minute;
      final period = hour >= 12 ? 'PM' : 'AM';
      final displayHour = hour > 12 ? hour - 12 : (hour == 0 ? 12 : hour);
      return '${displayHour.toString().padLeft(2, '0')}:${minute.toString().padLeft(2, '0')} $period';
    } catch (e) {
      return '07:30 AM';
    }
  }

  Future<void> _bookSession(int sessionId) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) {
        _showError('Please login again');
        return;
      }

      final response = await http.post(
        Uri.parse('${ApiService.baseUrl}/user/book-session'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
        body: jsonEncode({'session_id': sessionId}),
      ).timeout(const Duration(seconds: 10));

      if (response.statusCode == 200) {
        _showSuccess('Session booked successfully!');
        _fetchSessionData(); // Refresh data
      } else {
        final errorData = jsonDecode(response.body);
        _showError(errorData['message'] ?? 'Failed to book session');
      }
    } catch (e) {
      _showError('Failed to book session: ${e.toString()}');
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
      currentRoute: '/sessions',
      title: 'Sessions',
      backgroundColor: AppColors.background,
      child: _isLoading
          ? Center(
              child: CircularProgressIndicator(color: AppColors.primary),
            )
          : RefreshIndicator(
              onRefresh: _fetchSessionData,
              color: AppColors.primary,
              child: SingleChildScrollView(
                physics: const AlwaysScrollableScrollPhysics(),
                child: Padding(
                  padding: const EdgeInsets.all(16.0),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Session Statistics Cards
                      _buildSessionStats(),
                      
                      const SizedBox(height: 24),
                      
                      // Next Classes Section
                      _buildNextClassesSection(),
                    ],
                  ),
                ),
              ),
            ),
    );
  }

  Widget _buildSessionStats() {
    final totalSessions = _sessionStats['total_sessions'] ?? 0;
    final sessionsLeft = _sessionStats['sessions_left'] ?? 0;
    final attendedSessions = _sessionStats['attended_sessions'] ?? 0;
    
    return Row(
      children: [
        Expanded(
          child: _buildStatCard(
            title: 'TOTAL SESSIONS',
            value: attendedSessions.toString(),
            subtitle: '/$totalSessions',
            progress: totalSessions > 0 ? attendedSessions / totalSessions : 0.0,
          ),
        ),
        const SizedBox(width: 16),
        Expanded(
          child: _buildStatCard(
            title: 'UPCOMING',
            value: sessionsLeft.toString().padLeft(2, '0'),
            subtitle: '',
            progress: null,
          ),
        ),
      ],
    );
  }

  Widget _buildStatCard({
    required String title,
    required String value,
    required String subtitle,
    double? progress,
  }) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(
            title,
            style: const TextStyle(
              fontSize: 12,
              fontWeight: FontWeight.w500,
              color: AppColors.textSecondary,
              letterSpacing: 0.5,
            ),
          ),
          const SizedBox(height: 8),
          Row(
            crossAxisAlignment: CrossAxisAlignment.end,
            children: [
              Text(
                value,
                style: const TextStyle(
                  fontSize: 32,
                  fontWeight: FontWeight.bold,
                  color: AppColors.textPrimary,
                ),
              ),
              if (subtitle.isNotEmpty)
                Padding(
                  padding: const EdgeInsets.only(bottom: 4),
                  child: Text(
                    subtitle,
                    style: const TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.w500,
                      color: AppColors.textSecondary,
                    ),
                  ),
                ),
            ],
          ),
          if (progress != null) ...[
            const SizedBox(height: 12),
            LinearProgressIndicator(
              value: progress,
              backgroundColor: AppColors.primaryLight,
              valueColor: const AlwaysStoppedAnimation<Color>(AppColors.primary),
              minHeight: 4,
            ),
          ],
        ],
      ),
    );
  }

  Widget _buildNextClassesSection() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.spaceBetween,
          children: [
            const Text(
              'Next Classes',
              style: TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.bold,
                color: AppColors.textPrimary,
              ),
            ),
            TextButton(
              onPressed: () {
                Navigator.pushNamed(context, '/upcoming-sessions');
              },
              child: const Text(
                'View Schedule',
                style: TextStyle(
                  color: AppColors.primary,
                  fontSize: 14,
                  fontWeight: FontWeight.w600,
                ),
              ),
            ),
          ],
        ),
        const SizedBox(height: 16),
        ..._nextClasses.map((classData) => _buildClassCard(classData)).toList(),
      ],
    );
  }

  Widget _buildClassCard(Map<String, dynamic> classData) {
    final isBooked = classData['status'] == 'booked' || classData['status'] == 'started';
    final joinUrl = classData['join_url'];
    
    // Use a default yoga image since we don't have image URLs from API
    final imageUrl = _getYogaImageForType(classData['type'] ?? 'YOGA SESSION');
    
    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.05),
            blurRadius: 10,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Class Image with Type Badge
          Stack(
            children: [
              ClipRRect(
                borderRadius: const BorderRadius.vertical(top: Radius.circular(16)),
                child: Image.network(
                  imageUrl,
                  height: 200,
                  width: double.infinity,
                  fit: BoxFit.cover,
                  errorBuilder: (context, error, stackTrace) {
                    return Container(
                      height: 200,
                      color: AppColors.primaryLight,
                      child: const Center(
                        child: Icon(
                          Icons.spa,
                          size: 50,
                          color: AppColors.primary,
                        ),
                      ),
                    );
                  },
                ),
              ),
              Positioned(
                top: 16,
                left: 16,
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    color: AppColors.primary,
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text(
                    classData['type'] ?? 'YOGA',
                    style: const TextStyle(
                      color: Colors.white,
                      fontSize: 12,
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ),
              ),
            ],
          ),
          
          // Class Details
          Padding(
            padding: const EdgeInsets.all(20),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  classData['title'] ?? 'Yoga Session',
                  style: const TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold,
                    color: AppColors.textPrimary,
                  ),
                ),
                const SizedBox(height: 4),
                Text(
                  classData['instructor'] ?? 'Prachi',
                  style: const TextStyle(
                    fontSize: 14,
                    color: AppColors.textSecondary,
                  ),
                ),
                const SizedBox(height: 16),
                
                // Time and Duration
                Row(
                  children: [
                    const Icon(
                      Icons.access_time,
                      size: 16,
                      color: AppColors.textSecondary,
                    ),
                    const SizedBox(width: 8),
                    Text(
                      '${classData['date']}, ${classData['time']}',
                      style: const TextStyle(
                        fontSize: 14,
                        color: AppColors.textSecondary,
                      ),
                    ),
                    const SizedBox(width: 16),
                    const Icon(
                      Icons.schedule,
                      size: 16,
                      color: AppColors.textSecondary,
                    ),
                    const SizedBox(width: 8),
                    Text(
                      classData['duration'] ?? '60 Minutes',
                      style: const TextStyle(
                        fontSize: 14,
                        color: AppColors.textSecondary,
                      ),
                    ),
                  ],
                ),
                
                const SizedBox(height: 20),
                
                // Action Button
                SizedBox(
                  width: double.infinity,
                  height: 48,
                  child: isBooked
                      ? OutlinedButton.icon(
                          onPressed: joinUrl != null && joinUrl.isNotEmpty 
                            ? () => _joinMeeting(joinUrl, classData['password'])
                            : null,
                          icon: const Icon(Icons.videocam, color: AppColors.primary),
                          label: Text(
                            joinUrl != null && joinUrl.isNotEmpty ? 'JOIN NOW' : 'BOOKED',
                            style: const TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w600,
                              color: AppColors.primary,
                            ),
                          ),
                          style: OutlinedButton.styleFrom(
                            side: const BorderSide(color: AppColors.primary, width: 2),
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(24),
                            ),
                          ),
                        )
                      : ElevatedButton(
                          onPressed: () => _bookSession(classData['id']),
                          style: ElevatedButton.styleFrom(
                            backgroundColor: AppColors.primary,
                            foregroundColor: Colors.white,
                            elevation: 0,
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(24),
                            ),
                          ),
                          child: const Text(
                            'ATTEND',
                            style: TextStyle(
                              fontSize: 16,
                              fontWeight: FontWeight.w600,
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

  String _getYogaImageForType(String type) {
    switch (type.toUpperCase()) {
      case 'VINYASA FLOW':
        return 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80';
      case 'HATHA YOGA':
        return 'https://images.unsplash.com/photo-1506629905607-d405d7d3b0d2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80';
      case 'MEDITATION':
        return 'https://images.unsplash.com/photo-1593811167562-9cef47bfc4d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80';
      case 'PRANAYAMA':
        return 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80';
      default:
        return 'https://images.unsplash.com/photo-1588286840104-8957b019727f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80';
    }
  }

  void _joinMeeting(String joinUrl, String? password) {
    // TODO: Implement meeting join functionality
    // This could open the Zoom app or web browser
    _showSuccess('Opening meeting...');
  }
}