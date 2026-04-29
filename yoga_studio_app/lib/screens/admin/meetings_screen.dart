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
import 'admin_dashboard_screen.dart';
import 'users_screen.dart';
import '../common/profile_screen.dart';
import '../common/splash_screen.dart';
import 'create_meeting_screen.dart';
import 'recordings_screen.dart';

class MeetingsScreen extends StatefulWidget {
  const MeetingsScreen({super.key});

  @override
  State<MeetingsScreen> createState() => _MeetingsScreenState();
}

class _MeetingsScreenState extends State<MeetingsScreen> with TickerProviderStateMixin {
  bool _isLoading = true;
  List<dynamic> _meetings = [];
  List<dynamic> _filteredMeetings = [];
  String _adminName = 'Admin';
  
  // Search and Filter
  final TextEditingController _searchController = TextEditingController();
  String _selectedFilter = 'All'; // All, Upcoming, Completed
  String _searchQuery = '';
  
  // Pagination
  int _currentPage = 1;
  final int _itemsPerPage = 20;
  int _totalPages = 1;
  
  // Stats
  int _totalMeetings = 0;
  int _upcomingMeetings = 0;
  int _completedMeetings = 0;
  int _totalParticipants = 0;

  @override
  void initState() {
    super.initState();
    _fetchAdminProfile();
    _fetchMeetings();
    _searchController.addListener(_onSearchChanged);
  }

  @override
  void dispose() {
    _searchController.removeListener(_onSearchChanged);
    _searchController.dispose();
    super.dispose();
  }

  void _onSearchChanged() {
    setState(() {
      _searchQuery = _searchController.text;
      _applyFilters();
    });
  }

  void _applyFilters() {
    List<dynamic> filtered = List.from(_meetings);
    
    // Apply search filter
    if (_searchQuery.isNotEmpty) {
      filtered = filtered.where((meeting) {
        final topic = (meeting['topic'] ?? '').toString().toLowerCase();
        final description = (meeting['description'] ?? '').toString().toLowerCase();
        final query = _searchQuery.toLowerCase();
        return topic.contains(query) || description.contains(query);
      }).toList();
    }
    
    // Apply status filter
    if (_selectedFilter == 'Upcoming') {
      filtered = filtered.where((meeting) {
        final startTime = meeting['start_time'] != null 
            ? DateTime.parse(meeting['start_time'].toString())
            : DateTime.now();
        return startTime.isAfter(DateTime.now());
      }).toList();
    } else if (_selectedFilter == 'Completed') {
      filtered = filtered.where((meeting) {
        final startTime = meeting['start_time'] != null 
            ? DateTime.parse(meeting['start_time'].toString())
            : DateTime.now();
        return startTime.isBefore(DateTime.now());
      }).toList();
    }
    
    setState(() {
      _filteredMeetings = filtered;
      _totalPages = (_filteredMeetings.length / _itemsPerPage).ceil();
      if (_totalPages == 0) _totalPages = 1;
      if (_currentPage > _totalPages) _currentPage = _totalPages;
    });
  }

  void _changeFilter(String filter) {
    setState(() {
      _selectedFilter = filter;
      _currentPage = 1; // Reset to first page when filter changes
    });
    _applyFilters();
  }

  List<dynamic> _getPaginatedMeetings() {
    final startIndex = (_currentPage - 1) * _itemsPerPage;
    final endIndex = startIndex + _itemsPerPage;
    
    if (startIndex >= _filteredMeetings.length) return [];
    
    return _filteredMeetings.sublist(
      startIndex,
      endIndex > _filteredMeetings.length ? _filteredMeetings.length : endIndex,
    );
  }

  void _nextPage() {
    if (_currentPage < _totalPages) {
      setState(() {
        _currentPage++;
      });
    }
  }

  void _previousPage() {
    if (_currentPage > 1) {
      setState(() {
        _currentPage--;
      });
    }
  }

  void _goToPage(int page) {
    if (page >= 1 && page <= _totalPages) {
      setState(() {
        _currentPage = page;
      });
    }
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

  Future<void> _fetchMeetings() async {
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

      print('Fetching meetings from: ${ApiService.baseUrl}/meetings?per_page=1000');
      print('Token: ${token.substring(0, 20)}...');

      // Fetch meetings from API (request all meetings without pagination)
      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/meetings?per_page=1000'),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      ).timeout(
        const Duration(seconds: 15),
        onTimeout: () {
          throw Exception('Connection timeout');
        },
      );

      print('Response status: ${response.statusCode}');
      print('Response body: ${response.body.substring(0, response.body.length > 500 ? 500 : response.body.length)}...');

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        
        setState(() {
          _meetings = data['data'] ?? data['meetings'] ?? [];
          
          // Calculate stats from API or from meetings data
          if (data['stats'] != null) {
            // Safely parse integers from API (might be strings)
            _totalMeetings = int.tryParse(data['stats']['total_meetings'].toString()) ?? 0;
            _upcomingMeetings = int.tryParse(data['stats']['upcoming_meetings'].toString()) ?? 0;
            _completedMeetings = int.tryParse(data['stats']['completed_meetings'].toString()) ?? 0;
            _totalParticipants = int.tryParse(data['stats']['total_participants'].toString()) ?? 0;
          } else {
            _totalMeetings = _meetings.length;
            _upcomingMeetings = _meetings.where((m) => 
              DateTime.parse(m['start_time'] ?? DateTime.now().toIso8601String())
                .isAfter(DateTime.now())
            ).length;
            _completedMeetings = _meetings.where((m) => 
              DateTime.parse(m['start_time'] ?? DateTime.now().toIso8601String())
                .isBefore(DateTime.now())
            ).length;
            _totalParticipants = _meetings.fold(0, (sum, m) {
              final count = int.tryParse(m['participants_count'].toString()) ?? 0;
              return sum + count;
            });
          }
          
          _isLoading = false;
        });
        
        // Initialize filtered meetings
        _applyFilters();
        
        print('Successfully loaded ${_meetings.length} meetings');
      } else if (response.statusCode == 404) {
        // API endpoint not found - use empty state without error
        setState(() {
          _meetings = [];
          _totalMeetings = 0;
          _upcomingMeetings = 0;
          _completedMeetings = 0;
          _totalParticipants = 0;
          _isLoading = false;
        });
        _showError('Meetings endpoint not found. Please contact support.');
      } else if (response.statusCode == 401) {
        setState(() {
          _isLoading = false;
        });
        _showError('Session expired. Please login again.');
      } else {
        throw Exception('Failed to load meetings: ${response.statusCode}');
      }
    } catch (e) {
      // Show error to user
      setState(() {
        _meetings = [];
        _totalMeetings = 0;
        _upcomingMeetings = 0;
        _completedMeetings = 0;
        _totalParticipants = 0;
        _isLoading = false;
      });
      
      // Show error message with details
      print('Meeting fetch error: $e');
      print('Error type: ${e.runtimeType}');
      
      String errorMessage = 'Failed to load meetings. ';
      if (e.toString().contains('SocketException') || e.toString().contains('Connection')) {
        errorMessage += 'Please check your internet connection.';
      } else if (e.toString().contains('timeout')) {
        errorMessage += 'Request timed out. Please try again.';
      } else if (e.toString().contains('FormatException')) {
        errorMessage += 'Invalid response from server.';
      } else {
        errorMessage += 'Please try again later.';
      }
      
      _showError(errorMessage);
    }
  }

  Future<void> _logout() async {
    // Logout is now handled by AppDrawer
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

  void _showCreateMeetingDialog() async {
    final result = await Navigator.push(
      context,
      MaterialPageRoute(builder: (context) => const CreateMeetingScreen()),
    );
    
    // Refresh meetings list if a meeting was created
    if (result == true) {
      _fetchMeetings();
    }
  }

  @override
  Widget build(BuildContext context) {
    final screenWidth = MediaQuery.of(context).size.width;
    final isTablet = screenWidth > 600;
    
    return BaseScreen(
      role: UserRole.ADMIN,
      currentRoute: '/admin-meetings',
      title: 'Zoom Meetings',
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
              onRefresh: _fetchMeetings,
              color: AppColors.primary,
              child: CustomScrollView(
                slivers: [
                  // Header Section
                  SliverToBoxAdapter(
                    child: Container(
                      color: Colors.white,
                      padding: EdgeInsets.all(16),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          // Title and Create Button
                          Column(
                            crossAxisAlignment: CrossAxisAlignment.start,
                            children: [
                              Text(
                                'Overview',
                                style: TextStyle(
                                  fontSize: 28,
                                  fontWeight: FontWeight.bold,
                                  color: Color(0xFF2C2C2C),
                                ),
                              ),
                              SizedBox(height: 12),
                              Row(
                                children: [
                                  Expanded(
                                    child: OutlinedButton.icon(
                                      onPressed: () {
                                        Navigator.push(
                                          context,
                                          MaterialPageRoute(
                                            builder: (context) => const RecordingsScreen(),
                                          ),
                                        );
                                      },
                                      icon: Icon(Icons.video_library, size: 18),
                                      label: Text('Recordings'),
                                      style: OutlinedButton.styleFrom(
                                        foregroundColor: Color(0xFFD32F2F),
                                        side: BorderSide(color: Color(0xFFD32F2F), width: 2),
                                        padding: EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                                        shape: RoundedRectangleBorder(
                                          borderRadius: BorderRadius.circular(25),
                                        ),
                                      ),
                                    ),
                                  ),
                                  SizedBox(width: 8),
                                  Expanded(
                                    child: ElevatedButton.icon(
                                      onPressed: _showCreateMeetingDialog,
                                      icon: Icon(Icons.add, size: 20),
                                      label: Text('Create Meeting'),
                                      style: ElevatedButton.styleFrom(
                                        backgroundColor: Color(0xFFD32F2F),
                                        foregroundColor: Colors.white,
                                        padding: EdgeInsets.symmetric(horizontal: 12, vertical: 12),
                                        shape: RoundedRectangleBorder(
                                          borderRadius: BorderRadius.circular(25),
                                        ),
                                      ),
                                    ),
                                  ),
                                ],
                              ),
                            ],
                          ),
                          
                          SizedBox(height: 20),
                          
                          // Stats Cards Grid
                          Row(
                            children: [
                              Expanded(
                                child: _buildStatCard(
                                  'Total Meetings',
                                  _totalMeetings,
                                  Icons.videocam,
                                  Color(0xFF2196F3),
                                ),
                              ),
                              SizedBox(width: 12),
                              Expanded(
                                child: _buildStatCard(
                                  'Upcoming',
                                  _upcomingMeetings,
                                  Icons.calendar_today,
                                  Color(0xFFFF9800),
                                ),
                              ),
                            ],
                          ),
                          
                          SizedBox(height: 12),
                          
                          Row(
                            children: [
                              Expanded(
                                child: _buildStatCard(
                                  'Completed',
                                  _completedMeetings,
                                  Icons.check_circle,
                                  Color(0xFF4CAF50),
                                ),
                              ),
                              SizedBox(width: 12),
                              Expanded(
                                child: _buildStatCard(
                                  'Total Participants',
                                  _totalParticipants,
                                  Icons.people,
                                  Color(0xFF9C27B0),
                                ),
                              ),
                            ],
                          ),
                          
                          SizedBox(height: 16),
                        ],
                      ),
                    ),
                  ),
                  
                  // Meeting Details Section
                  SliverToBoxAdapter(
                    child: Padding(
                      padding: EdgeInsets.fromLTRB(16, 0, 16, 16),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            'Meeting Details',
                            style: TextStyle(
                              fontSize: 20,
                              fontWeight: FontWeight.bold,
                              color: Color(0xFF2C2C2C),
                            ),
                          ),
                          
                          if (_meetings.isNotEmpty) ...[
                            SizedBox(height: 16),
                            
                            // Search Bar
                            Container(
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
                              child: TextField(
                                controller: _searchController,
                                decoration: InputDecoration(
                                  hintText: 'Search meetings by topic or description...',
                                  hintStyle: TextStyle(
                                    color: Color(0xFF9E9E9E),
                                    fontSize: 14,
                                  ),
                                  prefixIcon: Icon(
                                    Icons.search,
                                    color: Color(0xFF9E9E9E),
                                  ),
                                  suffixIcon: _searchQuery.isNotEmpty
                                      ? IconButton(
                                          icon: Icon(
                                            Icons.clear,
                                            color: Color(0xFF9E9E9E),
                                          ),
                                          onPressed: () {
                                            _searchController.clear();
                                          },
                                        )
                                      : null,
                                  border: InputBorder.none,
                                  contentPadding: EdgeInsets.symmetric(
                                    horizontal: 16,
                                    vertical: 14,
                                  ),
                                ),
                              ),
                            ),
                            
                            SizedBox(height: 12),
                            
                            // Filter Chips
                            Row(
                              children: [
                                _buildFilterChip('All'),
                                SizedBox(width: 8),
                                _buildFilterChip('Upcoming'),
                                SizedBox(width: 8),
                                _buildFilterChip('Completed'),
                              ],
                            ),
                            
                            SizedBox(height: 12),
                            
                            // Results Count
                            Text(
                              'Showing ${_getPaginatedMeetings().length} of ${_filteredMeetings.length} meetings',
                              style: TextStyle(
                                fontSize: 12,
                                color: Color(0xFF9E9E9E),
                              ),
                            ),
                          ],
                        ],
                      ),
                    ),
                  ),
                  
                  // Empty State or Meeting List
                  _meetings.isEmpty
                      ? SliverPadding(
                          padding: EdgeInsets.fromLTRB(16, 0, 16, 120),
                          sliver: SliverToBoxAdapter(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                SizedBox(height: 40),
                                Container(
                                  width: 120,
                                  height: 120,
                                  decoration: BoxDecoration(
                                    color: Color(0xFFF5F5F5),
                                    shape: BoxShape.circle,
                                  ),
                                  child: Stack(
                                    alignment: Alignment.center,
                                    children: [
                                      Icon(
                                        Icons.videocam_off,
                                        size: 60,
                                        color: Color(0xFF9E9E9E),
                                      ),
                                      Positioned(
                                        top: 20,
                                        right: 30,
                                        child: Container(
                                          width: 12,
                                          height: 12,
                                          decoration: BoxDecoration(
                                            color: Color(0xFFD32F2F),
                                            shape: BoxShape.circle,
                                          ),
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                                SizedBox(height: 24),
                                Text(
                                  'No meetings yet',
                                  style: TextStyle(
                                    fontSize: 24,
                                    fontWeight: FontWeight.bold,
                                    color: Color(0xFF2C2C2C),
                                  ),
                                ),
                                SizedBox(height: 8),
                                Padding(
                                  padding: EdgeInsets.symmetric(horizontal: 40),
                                  child: Text(
                                    'Get started by creating a new\nZoom meeting for your students.',
                                    textAlign: TextAlign.center,
                                    style: TextStyle(
                                      fontSize: 14,
                                      color: Color(0xFF9E9E9E),
                                      height: 1.5,
                                    ),
                                  ),
                                ),
                                SizedBox(height: 32),
                                OutlinedButton.icon(
                                  onPressed: _showCreateMeetingDialog,
                                  icon: Icon(Icons.add),
                                  label: Text('Create Meeting'),
                                  style: OutlinedButton.styleFrom(
                                    foregroundColor: Color(0xFFD32F2F),
                                    side: BorderSide(color: Color(0xFFD32F2F), width: 2),
                                    padding: EdgeInsets.symmetric(horizontal: 32, vertical: 16),
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(25),
                                    ),
                                  ),
                                ),
                                SizedBox(height: 40),
                              ],
                            ),
                          ),
                        )
                      : _filteredMeetings.isEmpty
                          ? SliverPadding(
                              padding: EdgeInsets.fromLTRB(16, 20, 16, 120),
                              sliver: SliverToBoxAdapter(
                                child: Column(
                                  children: [
                                    Icon(
                                      Icons.search_off,
                                      size: 80,
                                      color: Color(0xFF9E9E9E),
                                    ),
                                    SizedBox(height: 16),
                                    Text(
                                      'No meetings found',
                                      style: TextStyle(
                                        fontSize: 20,
                                        fontWeight: FontWeight.bold,
                                        color: Color(0xFF2C2C2C),
                                      ),
                                    ),
                                    SizedBox(height: 8),
                                    Text(
                                      'Try adjusting your search or filter',
                                      style: TextStyle(
                                        fontSize: 14,
                                        color: Color(0xFF9E9E9E),
                                      ),
                                    ),
                                  ],
                                ),
                              ),
                            )
                          : SliverPadding(
                              padding: EdgeInsets.fromLTRB(16, 0, 16, 16),
                              sliver: SliverList(
                                delegate: SliverChildBuilderDelegate(
                                  (context, index) {
                                    final paginatedMeetings = _getPaginatedMeetings();
                                    final meeting = paginatedMeetings[index];
                                    return _buildMeetingCard(meeting);
                                  },
                                  childCount: _getPaginatedMeetings().length,
                                ),
                              ),
                            ),
                  
                  // Pagination Controls
                  if (_meetings.isNotEmpty && _filteredMeetings.isNotEmpty && _totalPages > 1)
                    SliverToBoxAdapter(
                      child: Padding(
                        padding: EdgeInsets.fromLTRB(16, 0, 16, 100),
                        child: _buildPaginationControls(),
                      ),
                    )
                  else
                    SliverToBoxAdapter(
                      child: SizedBox(height: 100),
                    ),
                ],
              ),
            ),
    );
  }

  Widget _buildStatCard(String label, int value, IconData icon, Color color) {
    final screenWidth = MediaQuery.of(context).size.width;
    final isTablet = screenWidth > 600;
    
    return Container(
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
        children: [
          Container(
            padding: EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: color.withOpacity(0.1),
              borderRadius: BorderRadius.circular(8),
            ),
            child: Icon(icon, color: color, size: 24),
          ),
          SizedBox(height: 12),
          Text(
            '$value',
            style: TextStyle(
              fontSize: isTablet ? 32 : 28,
              fontWeight: FontWeight.bold,
              color: Color(0xFF2C2C2C),
            ),
          ),
          SizedBox(height: 4),
          Text(
            label,
            style: TextStyle(
              fontSize: isTablet ? 14 : 12,
              color: Color(0xFF9E9E9E),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildMeetingCard(Map<String, dynamic> meeting) {
    final screenWidth = MediaQuery.of(context).size.width;
    final isTablet = screenWidth > 600;
    
    final topic = (meeting['topic'] ?? 'Meeting').toString();
    final description = (meeting['description'] ?? '').toString();
    final startTime = meeting['start_time'] != null 
        ? DateTime.parse(meeting['start_time'].toString())
        : DateTime.now();
    
    // Duration might be int or string, handle both
    final durationValue = meeting['duration'];
    final duration = durationValue != null 
        ? (durationValue is int ? '$durationValue Minutes' : durationValue.toString())
        : '45 Minutes';
    
    final status = startTime.isAfter(DateTime.now()) ? 'Upcoming' : 'Completed';
    final statusColor = startTime.isAfter(DateTime.now()) 
        ? Color(0xFFFF9800) 
        : Color(0xFF4CAF50);
    
    return Container(
      margin: EdgeInsets.only(bottom: 12),
      padding: EdgeInsets.all(isTablet ? 20 : 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Text(
                  topic,
                  style: TextStyle(
                    fontSize: isTablet ? 18 : 16,
                    fontWeight: FontWeight.w600,
                    color: Color(0xFF2C2C2C),
                  ),
                ),
              ),
              Container(
                padding: EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                decoration: BoxDecoration(
                  color: statusColor.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Text(
                  status,
                  style: TextStyle(
                    fontSize: 12,
                    fontWeight: FontWeight.w600,
                    color: statusColor,
                  ),
                ),
              ),
            ],
          ),
          if (description.isNotEmpty) ...[
            SizedBox(height: 8),
            Text(
              description,
              style: TextStyle(
                fontSize: 14,
                color: Color(0xFF9E9E9E),
              ),
              maxLines: 2,
              overflow: TextOverflow.ellipsis,
            ),
          ],
          SizedBox(height: 12),
          Row(
            children: [
              Icon(Icons.calendar_today, size: 16, color: Color(0xFF9E9E9E)),
              SizedBox(width: 8),
              Text(
                '${startTime.month}/${startTime.day}/${startTime.year}',
                style: TextStyle(
                  fontSize: 14,
                  color: Color(0xFF9E9E9E),
                ),
              ),
              SizedBox(width: 16),
              Icon(Icons.access_time, size: 16, color: Color(0xFF9E9E9E)),
              SizedBox(width: 8),
              Text(
                '${startTime.hour}:${startTime.minute.toString().padLeft(2, '0')}',
                style: TextStyle(
                  fontSize: 14,
                  color: Color(0xFF9E9E9E),
                ),
              ),
              SizedBox(width: 16),
              Icon(Icons.timer, size: 16, color: Color(0xFF9E9E9E)),
              SizedBox(width: 8),
              Text(
                duration,
                style: TextStyle(
                  fontSize: 14,
                  color: Color(0xFF9E9E9E),
                ),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _buildFilterChip(String label) {
    final isSelected = _selectedFilter == label;
    
    return GestureDetector(
      onTap: () => _changeFilter(label),
      child: Container(
        padding: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
        decoration: BoxDecoration(
          color: isSelected ? AppColors.primary : Colors.white,
          borderRadius: BorderRadius.circular(20),
          border: Border.all(
            color: isSelected ? AppColors.primary : AppColors.border,
            width: 1,
          ),
        ),
        child: Text(
          label,
          style: TextStyle(
            fontSize: 14,
            fontWeight: isSelected ? FontWeight.w600 : FontWeight.normal,
            color: isSelected ? Colors.white : AppColors.textSecondary,
          ),
        ),
      ),
    );
  }

  Widget _buildPaginationControls() {
    return Container(
      padding: EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        mainAxisAlignment: MainAxisAlignment.spaceBetween,
        children: [
          // Previous Button
          IconButton(
            onPressed: _currentPage > 1 ? _previousPage : null,
            icon: Icon(Icons.chevron_left),
            color: _currentPage > 1 ? AppColors.primary : AppColors.textSecondary,
            disabledColor: AppColors.textSecondary,
          ),
          
          // Page Numbers
          Expanded(
            child: Row(
              mainAxisAlignment: MainAxisAlignment.center,
              children: _buildPageNumbers(),
            ),
          ),
          
          // Next Button
          IconButton(
            onPressed: _currentPage < _totalPages ? _nextPage : null,
            icon: Icon(Icons.chevron_right),
            color: _currentPage < _totalPages ? AppColors.primary : AppColors.textSecondary,
            disabledColor: AppColors.textSecondary,
          ),
        ],
      ),
    );
  }

  List<Widget> _buildPageNumbers() {
    List<Widget> pageNumbers = [];
    
    // Show max 5 page numbers at a time
    int startPage = _currentPage - 2;
    int endPage = _currentPage + 2;
    
    if (startPage < 1) {
      startPage = 1;
      endPage = 5;
    }
    
    if (endPage > _totalPages) {
      endPage = _totalPages;
      startPage = _totalPages - 4;
    }
    
    if (startPage < 1) startPage = 1;
    
    // First page
    if (startPage > 1) {
      pageNumbers.add(_buildPageNumber(1));
      if (startPage > 2) {
        pageNumbers.add(Padding(
          padding: EdgeInsets.symmetric(horizontal: 4),
          child: Text('...', style: TextStyle(color: AppColors.textSecondary)),
        ));
      }
    }
    
    // Page numbers
    for (int i = startPage; i <= endPage; i++) {
      pageNumbers.add(_buildPageNumber(i));
    }
    
    // Last page
    if (endPage < _totalPages) {
      if (endPage < _totalPages - 1) {
        pageNumbers.add(Padding(
          padding: EdgeInsets.symmetric(horizontal: 4),
          child: Text('...', style: TextStyle(color: AppColors.textSecondary)),
        ));
      }
      pageNumbers.add(_buildPageNumber(_totalPages));
    }
    
    return pageNumbers;
  }

  Widget _buildPageNumber(int pageNumber) {
    final isCurrentPage = pageNumber == _currentPage;
    
    return GestureDetector(
      onTap: () => _goToPage(pageNumber),
      child: Container(
        margin: EdgeInsets.symmetric(horizontal: 4),
        padding: EdgeInsets.symmetric(horizontal: 12, vertical: 8),
        decoration: BoxDecoration(
          color: isCurrentPage ? AppColors.primary : Colors.transparent,
          borderRadius: BorderRadius.circular(8),
        ),
        child: Text(
          '$pageNumber',
          style: TextStyle(
            fontSize: 14,
            fontWeight: isCurrentPage ? FontWeight.bold : FontWeight.normal,
            color: isCurrentPage ? Colors.white : AppColors.textPrimary,
          ),
        ),
      ),
    );
  }

  void _showLogoutDialog() {
    // Logout dialog is now handled by AppDrawer
  }
}
