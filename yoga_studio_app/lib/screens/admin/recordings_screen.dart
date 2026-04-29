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
import 'package:url_launcher/url_launcher.dart';

class RecordingsScreen extends StatefulWidget {
  const RecordingsScreen({super.key});

  @override
  State<RecordingsScreen> createState() => _RecordingsScreenState();
}

class _RecordingsScreenState extends State<RecordingsScreen> {
  bool _isLoading = true;
  bool _isRefreshing = false;
  List<dynamic> _recordings = [];
  List<dynamic> _filteredRecordings = [];
  final TextEditingController _searchController = TextEditingController();
  String _searchQuery = '';
  
  // Stats
  int _totalRecordings = 0;
  int _availableRecordings = 0;
  
  // Pagination
  int _currentPage = 1;
  final int _itemsPerPage = 10;
  int _totalPages = 1;

  @override
  void initState() {
    super.initState();
    _fetchRecordings();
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
    List<dynamic> filtered = List.from(_recordings);
    
    // Apply search filter
    if (_searchQuery.isNotEmpty) {
      filtered = filtered.where((recording) {
        final topic = (recording['topic'] ?? '').toString().toLowerCase();
        final meetingTopic = (recording['meeting_topic'] ?? '').toString().toLowerCase();
        final query = _searchQuery.toLowerCase();
        return topic.contains(query) || meetingTopic.contains(query);
      }).toList();
    }
    
    setState(() {
      _filteredRecordings = filtered;
      _totalPages = (_filteredRecordings.length / _itemsPerPage).ceil();
      if (_totalPages == 0) _totalPages = 1;
      if (_currentPage > _totalPages) _currentPage = _totalPages;
    });
  }

  List<dynamic> _getPaginatedRecordings() {
    final startIndex = (_currentPage - 1) * _itemsPerPage;
    final endIndex = startIndex + _itemsPerPage;
    
    if (startIndex >= _filteredRecordings.length) return [];
    
    return _filteredRecordings.sublist(
      startIndex,
      endIndex > _filteredRecordings.length ? _filteredRecordings.length : endIndex,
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

  Future<void> _fetchRecordings() async {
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

      print('Fetching recordings from: ${ApiService.baseUrl}/recordings');

      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/recordings'),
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

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        
        setState(() {
          _recordings = data['data'] ?? [];
          
          // Get stats from API
          if (data['stats'] != null) {
            _totalRecordings = int.tryParse(data['stats']['total_recordings'].toString()) ?? 0;
            _availableRecordings = int.tryParse(data['stats']['available_recordings'].toString()) ?? 0;
          } else {
            _totalRecordings = _recordings.length;
            _availableRecordings = _recordings.where((r) => r['status'] == 'available').length;
          }
          
          _isLoading = false;
        });
        
        // Initialize filtered recordings
        _applyFilters();
        
        print('Successfully loaded ${_recordings.length} recordings');
      } else if (response.statusCode == 404) {
        setState(() {
          _recordings = [];
          _totalRecordings = 0;
          _availableRecordings = 0;
          _isLoading = false;
        });
        _showError('Recordings endpoint not found. Please contact support.');
      } else if (response.statusCode == 401) {
        setState(() {
          _isLoading = false;
        });
        _showError('Session expired. Please login again.');
      } else {
        throw Exception('Failed to load recordings: ${response.statusCode}');
      }
    } catch (e) {
      setState(() {
        _recordings = [];
        _totalRecordings = 0;
        _availableRecordings = 0;
        _isLoading = false;
      });
      
      print('Recording fetch error: $e');
      
      String errorMessage = 'Failed to load recordings. ';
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

  Future<void> _refreshRecordings() async {
    setState(() {
      _isRefreshing = true;
    });
    
    await _fetchRecordings();
    
    setState(() {
      _isRefreshing = false;
    });
    
    _showSuccess('Recordings refreshed successfully');
  }

  Future<void> _playRecording(Map<String, dynamic> recording) async {
    final playUrl = recording['play_url'];
    
    if (playUrl == null || playUrl.isEmpty) {
      _showError('Recording URL not available');
      return;
    }

    try {
      final uri = Uri.parse(playUrl);
      if (await canLaunchUrl(uri)) {
        await launchUrl(uri, mode: LaunchMode.externalApplication);
      } else {
        _showError('Could not open recording');
      }
    } catch (e) {
      print('Error launching URL: $e');
      _showError('Failed to open recording');
    }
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
    return BaseScreen(
      role: UserRole.ADMIN,
      currentRoute: '/admin-recordings',
      title: 'Session Recordings',
      showBottomNav: false,
      backgroundColor: AppColors.background,
      child: _isLoading
          ? Center(
              child: CircularProgressIndicator(color: AppColors.primary),
            )
          : RefreshIndicator(
              onRefresh: _fetchRecordings,
              color: AppColors.primary,
              child: CustomScrollView(
                slivers: [
                  // Search Bar
                  SliverToBoxAdapter(
                    child: Padding(
                      padding: EdgeInsets.all(16),
                      child: Container(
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
                            hintText: 'Search by meeting name...',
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
                    ),
                  ),
                  
                  // Empty State or Recording List
                  _recordings.isEmpty
                      ? SliverPadding(
                          padding: EdgeInsets.fromLTRB(16, 40, 16, 120),
                          sliver: SliverToBoxAdapter(
                            child: Column(
                              mainAxisAlignment: MainAxisAlignment.center,
                              children: [
                                Container(
                                  width: 120,
                                  height: 120,
                                  decoration: BoxDecoration(
                                    color: Color(0xFFFFF5F5),
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  child: Icon(
                                    Icons.play_circle_outline,
                                    size: 60,
                                    color: AppColors.primary,
                                  ),
                                ),
                                SizedBox(height: 24),
                                Text(
                                  'No recordings found',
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
                                    'Once meetings are recorded on Zoom\ncloud, they will appear here.',
                                    textAlign: TextAlign.center,
                                    style: TextStyle(
                                      fontSize: 14,
                                      color: Color(0xFF9E9E9E),
                                      height: 1.5,
                                    ),
                                  ),
                                ),
                                SizedBox(height: 32),
                                ElevatedButton(
                                  onPressed: _isRefreshing ? null : _refreshRecordings,
                                  style: ElevatedButton.styleFrom(
                                    backgroundColor: AppColors.primary,
                                    foregroundColor: Colors.white,
                                    padding: EdgeInsets.symmetric(horizontal: 32, vertical: 16),
                                    shape: RoundedRectangleBorder(
                                      borderRadius: BorderRadius.circular(25),
                                    ),
                                  ),
                                  child: _isRefreshing
                                      ? SizedBox(
                                          width: 20,
                                          height: 20,
                                          child: CircularProgressIndicator(
                                            color: Colors.white,
                                            strokeWidth: 2,
                                          ),
                                        )
                                      : Text('Refresh Recordings'),
                                ),
                                SizedBox(height: 40),
                              ],
                            ),
                          ),
                        )
                      : _filteredRecordings.isEmpty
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
                                      'No recordings found',
                                      style: TextStyle(
                                        fontSize: 20,
                                        fontWeight: FontWeight.bold,
                                        color: Color(0xFF2C2C2C),
                                      ),
                                    ),
                                    SizedBox(height: 8),
                                    Text(
                                      'Try adjusting your search',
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
                                    final paginatedRecordings = _getPaginatedRecordings();
                                    final recording = paginatedRecordings[index];
                                    return _buildRecordingCard(recording);
                                  },
                                  childCount: _getPaginatedRecordings().length,
                                ),
                              ),
                            ),
                  
                  // Results Counter
                  if (_recordings.isNotEmpty && _filteredRecordings.isNotEmpty)
                    SliverToBoxAdapter(
                      child: Padding(
                        padding: EdgeInsets.fromLTRB(16, 8, 16, 8),
                        child: Text(
                          'Showing ${(_currentPage - 1) * _itemsPerPage + 1} to ${(_currentPage - 1) * _itemsPerPage + _getPaginatedRecordings().length} of ${_filteredRecordings.length} results',
                          textAlign: TextAlign.center,
                          style: TextStyle(
                            fontSize: 12,
                            color: Color(0xFF9E9E9E),
                          ),
                        ),
                      ),
                    ),
                  
                  // Pagination Controls
                  if (_recordings.isNotEmpty && _filteredRecordings.isNotEmpty && _totalPages > 1)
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

  Widget _buildRecordingCard(Map<String, dynamic> recording) {
    final topic = (recording['topic'] ?? 'Untitled Recording').toString();
    final meetingTopic = (recording['meeting_topic'] ?? 'N/A').toString();
    final recordedAt = recording['recorded_at_formatted'] ?? 'N/A';
    final duration = recording['duration'] ?? 0;
    final status = recording['status'] ?? 'unknown';
    
    return Container(
      margin: EdgeInsets.only(bottom: 12),
      padding: EdgeInsets.all(16),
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
          Row(
            children: [
              Container(
                padding: EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: AppColors.primary.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(10),
                ),
                child: Icon(
                  Icons.play_circle_filled,
                  color: AppColors.primary,
                  size: 28,
                ),
              ),
              SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      meetingTopic,
                      style: TextStyle(
                        fontSize: 16,
                        fontWeight: FontWeight.w600,
                        color: Color(0xFF2C2C2C),
                      ),
                      maxLines: 2,
                      overflow: TextOverflow.ellipsis,
                    ),
                    SizedBox(height: 4),
                    Row(
                      children: [
                        Icon(Icons.access_time, size: 14, color: Color(0xFF9E9E9E)),
                        SizedBox(width: 4),
                        Text(
                          recordedAt,
                          style: TextStyle(
                            fontSize: 12,
                            color: Color(0xFF9E9E9E),
                          ),
                        ),
                      ],
                    ),
                  ],
                ),
              ),
            ],
          ),
          SizedBox(height: 12),
          Row(
            children: [
              Icon(Icons.timer, size: 16, color: Color(0xFF9E9E9E)),
              SizedBox(width: 8),
              Text(
                '$duration Minutes',
                style: TextStyle(
                  fontSize: 14,
                  color: Color(0xFF9E9E9E),
                ),
              ),
              Spacer(),
              ElevatedButton.icon(
                onPressed: () => _playRecording(recording),
                icon: Icon(Icons.play_arrow, size: 18),
                label: Text('Play'),
                style: ElevatedButton.styleFrom(
                  backgroundColor: AppColors.primary,
                  foregroundColor: Colors.white,
                  padding: EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(20),
                  ),
                ),
              ),
            ],
          ),
        ],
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
}
