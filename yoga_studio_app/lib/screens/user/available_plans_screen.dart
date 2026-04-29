import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../../widgets/base_screen.dart';
import '../../models/user_role.dart';
import '../../services/api_service.dart';
import '../../theme/app_colors.dart';

class AvailablePlansScreen extends StatefulWidget {
  const AvailablePlansScreen({Key? key}) : super(key: key);

  @override
  State<AvailablePlansScreen> createState() => _AvailablePlansScreenState();
}

class _AvailablePlansScreenState extends State<AvailablePlansScreen> {
  List<dynamic> _plans = [];
  List<dynamic> _filteredPlans = [];
  bool _isLoading = true;
  String _selectedFilter = 'All Plans';
  final TextEditingController _searchController = TextEditingController();
  
  // Pagination
  int _currentPage = 1;
  int _itemsPerPage = 6;
  int _totalPages = 1;

  @override
  void initState() {
    super.initState();
    _fetchPlans();
  }

  @override
  void dispose() {
    _searchController.dispose();
    super.dispose();
  }

  Future<void> _fetchPlans() async {
    setState(() {
      _isLoading = true;
    });

    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');

      final response = await http.get(
        Uri.parse(ApiService.plans),
        headers: {
          'Authorization': 'Bearer $token',
          'Accept': 'application/json',
        },
      );

      if (response.statusCode == 200) {
        final data = json.decode(response.body);
        if (data['success'] == true) {
          setState(() {
            _plans = data['data'] ?? [];
            _applyFilters();
            _isLoading = false;
          });
        }
      } else {
        setState(() {
          _isLoading = false;
        });
        _showError('Failed to load plans');
      }
    } catch (e) {
      setState(() {
        _isLoading = false;
      });
      _showError('Error: $e');
    }
  }

  void _applyFilters() {
    List<dynamic> filtered = List.from(_plans);

    // Apply search filter
    if (_searchController.text.isNotEmpty) {
      final searchTerm = _searchController.text.toLowerCase();
      filtered = filtered.where((plan) {
        final name = (plan['name'] ?? '').toString().toLowerCase();
        return name.contains(searchTerm);
      }).toList();
    }

    // Apply category filter
    if (_selectedFilter == 'Beginner') {
      filtered = filtered.where((plan) {
        final sessions = plan['sessions'] ?? 0;
        return sessions <= 12; // Beginner: up to 12 sessions
      }).toList();
    } else if (_selectedFilter == 'Pro') {
      filtered = filtered.where((plan) {
        final sessions = plan['sessions'] ?? 0;
        return sessions > 12; // Pro: more than 12 sessions
      }).toList();
    }

    // Calculate pagination
    _totalPages = (filtered.length / _itemsPerPage).ceil();
    if (_totalPages == 0) _totalPages = 1;
    if (_currentPage > _totalPages) _currentPage = _totalPages;

    // Apply pagination
    final startIndex = (_currentPage - 1) * _itemsPerPage;
    final endIndex = startIndex + _itemsPerPage;
    
    setState(() {
      _filteredPlans = filtered.sublist(
        startIndex,
        endIndex > filtered.length ? filtered.length : endIndex,
      );
    });
  }

  void _showError(String message) {
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text(message),
        backgroundColor: Colors.red,
      ),
    );
  }

  void _onFilterChanged(String filter) {
    setState(() {
      _selectedFilter = filter;
      _currentPage = 1;
      _applyFilters();
    });
  }

  void _onSearchChanged(String value) {
    setState(() {
      _currentPage = 1;
      _applyFilters();
    });
  }

  void _onPageChanged(int page) {
    setState(() {
      _currentPage = page;
      _applyFilters();
    });
  }

  String _getMostPopularPlanId() {
    if (_plans.isEmpty) return '';
    // Find the plan with the highest price (assuming premium = popular)
    var sortedPlans = List.from(_plans);
    sortedPlans.sort((a, b) {
      final priceA = (a['price'] is int) ? a['price'] : 0;
      final priceB = (b['price'] is int) ? b['price'] : 0;
      return priceB.compareTo(priceA);
    });
    return sortedPlans.first['id'].toString();
  }

  @override
  Widget build(BuildContext context) {
    return BaseScreen(
      role: UserRole.USER,
      currentRoute: '/available-plans',
      title: 'Available Plans',
      child: _isLoading
          ? const Center(child: CircularProgressIndicator())
          : _buildContent(),
    );
  }

  Widget _buildContent() {
    return Container(
      color: Colors.grey.shade50,
      child: Column(
        children: [
          // Search Bar
          Container(
            padding: const EdgeInsets.all(16),
            color: Colors.white,
            child: TextField(
              controller: _searchController,
              onChanged: _onSearchChanged,
              decoration: InputDecoration(
                hintText: 'Search for your ideal plan...',
                hintStyle: TextStyle(color: Colors.grey.shade400),
                prefixIcon: Icon(Icons.search, color: Colors.grey.shade400),
                filled: true,
                fillColor: Colors.grey.shade100,
                border: OutlineInputBorder(
                  borderRadius: BorderRadius.circular(12),
                  borderSide: BorderSide.none,
                ),
                contentPadding: const EdgeInsets.symmetric(
                  horizontal: 16,
                  vertical: 12,
                ),
              ),
            ),
          ),

          // Filter Chips
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
            color: Colors.white,
            child: Row(
              children: [
                _buildFilterChip('All Plans'),
                const SizedBox(width: 8),
                _buildFilterChip('Beginner'),
                const SizedBox(width: 8),
                _buildFilterChip('Pro'),
              ],
            ),
          ),

          // Plans Grid
          Expanded(
            child: _filteredPlans.isEmpty
                ? _buildEmptyState()
                : ListView.builder(
                    padding: const EdgeInsets.all(16),
                    itemCount: _filteredPlans.length,
                    itemBuilder: (context, index) {
                      final plan = _filteredPlans[index];
                      final isMostPopular = plan['id'].toString() == _getMostPopularPlanId();
                      return _buildPlanCard(plan, isMostPopular);
                    },
                  ),
          ),

          // Pagination
          if (_filteredPlans.isNotEmpty) _buildPagination(),
        ],
      ),
    );
  }

  Widget _buildFilterChip(String label) {
    final isSelected = _selectedFilter == label;
    return GestureDetector(
      onTap: () => _onFilterChanged(label),
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 10),
        decoration: BoxDecoration(
          color: isSelected ? AppColors.primary : Colors.white,
          borderRadius: BorderRadius.circular(20),
          border: Border.all(
            color: isSelected ? AppColors.primary : Colors.grey.shade300,
          ),
        ),
        child: Text(
          label,
          style: TextStyle(
            color: isSelected ? Colors.white : Colors.grey.shade700,
            fontWeight: isSelected ? FontWeight.w600 : FontWeight.normal,
            fontSize: 14,
          ),
        ),
      ),
    );
  }

  Widget _buildPlanCard(Map<String, dynamic> plan, bool isMostPopular) {
    final name = plan['name'] ?? 'Unknown Plan';
    final priceValue = plan['price'];
    final price = (priceValue is int) ? priceValue : (priceValue is double ? priceValue.toInt() : 0);
    final sessions = plan['sessions'] ?? 0;
    final validityDays = plan['validity_days'] ?? 0;
    final validityMonths = (validityDays / 30).round();

    return Container(
      margin: const EdgeInsets.only(bottom: 16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(16),
        boxShadow: [
          BoxShadow(
            color: Colors.black.withOpacity(0.08),
            blurRadius: 10,
            offset: const Offset(0, 4),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Image with Most Popular Badge
          Stack(
            children: [
              ClipRRect(
                borderRadius: const BorderRadius.only(
                  topLeft: Radius.circular(16),
                  topRight: Radius.circular(16),
                ),
                child: Container(
                  height: 180,
                  width: double.infinity,
                  decoration: BoxDecoration(
                    gradient: LinearGradient(
                      begin: Alignment.topLeft,
                      end: Alignment.bottomRight,
                      colors: [
                        AppColors.primary.withOpacity(0.7),
                        AppColors.primaryDark.withOpacity(0.9),
                      ],
                    ),
                  ),
                  child: Center(
                    child: Icon(
                      Icons.self_improvement,
                      size: 70,
                      color: Colors.white.withOpacity(0.5),
                    ),
                  ),
                ),
              ),
              if (isMostPopular)
                Positioned(
                  top: 12,
                  left: 12,
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 12,
                      vertical: 6,
                    ),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: const Text(
                      'MOST POPULAR',
                      style: TextStyle(
                        color: AppColors.primary,
                        fontSize: 11,
                        fontWeight: FontWeight.bold,
                        letterSpacing: 0.5,
                      ),
                    ),
                  ),
                ),
            ],
          ),

          // Plan Details
          Padding(
            padding: const EdgeInsets.all(16),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                // Plan Name and Price
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Expanded(
                      child: Text(
                        name,
                        style: const TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.bold,
                          color: AppColors.textPrimary,
                        ),
                      ),
                    ),
                    Text(
                      '₹$price',
                      style: const TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.bold,
                        color: AppColors.primary,
                      ),
                    ),
                  ],
                ),

                const SizedBox(height: 16),

                // Plan Features
                Row(
                  mainAxisAlignment: MainAxisAlignment.spaceAround,
                  children: [
                    _buildFeatureItem(
                      Icons.calendar_today,
                      '$validityMonths Month${validityMonths > 1 ? 's' : ''}',
                    ),
                    _buildFeatureItem(
                      Icons.fitness_center,
                      '$sessions Sessions',
                    ),
                    _buildFeatureItem(
                      Icons.verified_user,
                      'Expert Guide',
                    ),
                  ],
                ),

                const SizedBox(height: 16),

                // Buy Now Button
                SizedBox(
                  width: double.infinity,
                  child: ElevatedButton(
                    onPressed: () {
                      _showPurchaseDialog(plan);
                    },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: AppColors.primary,
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(vertical: 14),
                      shape: RoundedRectangleBorder(
                        borderRadius: BorderRadius.circular(12),
                      ),
                      elevation: 0,
                    ),
                    child: const Text(
                      'Buy Now',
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

  Widget _buildFeatureItem(IconData icon, String label) {
    return Column(
      children: [
        Icon(
          icon,
          color: AppColors.primary,
          size: 24,
        ),
        const SizedBox(height: 4),
        Text(
          label,
          style: TextStyle(
            fontSize: 12,
            color: Colors.grey.shade600,
            fontWeight: FontWeight.w500,
          ),
        ),
      ],
    );
  }

  Widget _buildPagination() {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 24, horizontal: 16),
      color: Colors.white,
      child: Row(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          // Previous Button
          IconButton(
            onPressed: _currentPage > 1
                ? () => _onPageChanged(_currentPage - 1)
                : null,
            icon: const Icon(Icons.chevron_left, size: 28),
            color: AppColors.primary,
            disabledColor: Colors.grey.shade300,
            padding: const EdgeInsets.all(12),
          ),

          const SizedBox(width: 8),

          // Page Numbers
          ...List.generate(
            _totalPages > 4 ? 4 : _totalPages,
            (index) {
              int pageNumber;
              if (_totalPages <= 4) {
                pageNumber = index + 1;
              } else if (_currentPage <= 2) {
                pageNumber = index + 1;
              } else if (_currentPage >= _totalPages - 1) {
                pageNumber = _totalPages - 3 + index;
              } else {
                pageNumber = _currentPage - 1 + index;
              }

              return Padding(
                padding: const EdgeInsets.symmetric(horizontal: 4),
                child: GestureDetector(
                  onTap: () => _onPageChanged(pageNumber),
                  child: Container(
                    width: 56,
                    height: 56,
                    decoration: BoxDecoration(
                      color: _currentPage == pageNumber
                          ? AppColors.primary
                          : Colors.white,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(
                        color: _currentPage == pageNumber
                            ? AppColors.primary
                            : Colors.grey.shade300,
                        width: 1.5,
                      ),
                    ),
                    child: Center(
                      child: Text(
                        pageNumber.toString(),
                        style: TextStyle(
                          color: _currentPage == pageNumber
                              ? Colors.white
                              : Colors.grey.shade700,
                          fontWeight: _currentPage == pageNumber
                              ? FontWeight.bold
                              : FontWeight.w500,
                          fontSize: 18,
                        ),
                      ),
                    ),
                  ),
                ),
              );
            },
          ),

          const SizedBox(width: 8),

          // Next Button
          IconButton(
            onPressed: _currentPage < _totalPages
                ? () => _onPageChanged(_currentPage + 1)
                : null,
            icon: const Icon(Icons.chevron_right, size: 28),
            color: AppColors.primary,
            disabledColor: Colors.grey.shade300,
            padding: const EdgeInsets.all(12),
          ),
        ],
      ),
    );
  }

  Widget _buildEmptyState() {
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Icon(
            Icons.search_off,
            size: 80,
            color: Colors.grey.shade300,
          ),
          const SizedBox(height: 16),
          Text(
            'No plans found',
            style: TextStyle(
              fontSize: 20,
              fontWeight: FontWeight.bold,
              color: Colors.grey.shade600,
            ),
          ),
          const SizedBox(height: 8),
          Text(
            'Try adjusting your search or filters',
            style: TextStyle(
              fontSize: 14,
              color: Colors.grey.shade500,
            ),
          ),
        ],
      ),
    );
  }

  void _showPurchaseDialog(Map<String, dynamic> plan) {
    final priceValue = plan['price'];
    final price = (priceValue is int) ? priceValue : (priceValue is double ? priceValue.toInt() : 0);
    
    showDialog(
      context: context,
      builder: (context) => AlertDialog(
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(16),
        ),
        title: const Text('Purchase Plan'),
        content: Column(
          mainAxisSize: MainAxisSize.min,
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              plan['name'] ?? 'Unknown Plan',
              style: const TextStyle(
                fontSize: 18,
                fontWeight: FontWeight.bold,
              ),
            ),
            const SizedBox(height: 8),
            Text(
              '₹$price',
              style: const TextStyle(
                fontSize: 24,
                fontWeight: FontWeight.bold,
                color: AppColors.primary,
              ),
            ),
            const SizedBox(height: 16),
            Text(
              'Sessions: ${plan['sessions']}',
              style: TextStyle(color: Colors.grey.shade700),
            ),
            Text(
              'Validity: ${plan['validity_days']} days',
              style: TextStyle(color: Colors.grey.shade700),
            ),
            const SizedBox(height: 16),
            const Text(
              'Payment integration coming soon!',
              style: TextStyle(
                fontStyle: FontStyle.italic,
                color: Colors.grey,
              ),
            ),
          ],
        ),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(context),
            child: const Text('Cancel'),
          ),
          ElevatedButton(
            onPressed: () {
              Navigator.pop(context);
              ScaffoldMessenger.of(context).showSnackBar(
                const SnackBar(
                  content: Text('Payment integration coming soon!'),
                  backgroundColor: AppColors.primary,
                ),
              );
            },
            style: ElevatedButton.styleFrom(
              backgroundColor: AppColors.primary,
              foregroundColor: Colors.white,
            ),
            child: const Text('Proceed'),
          ),
        ],
      ),
    );
  }
}
