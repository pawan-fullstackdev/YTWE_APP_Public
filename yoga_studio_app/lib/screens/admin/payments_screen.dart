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
import 'users_screen.dart';
import 'meetings_screen.dart';
import 'subscriptions_screen.dart';

class PaymentsScreen extends StatefulWidget {
  const PaymentsScreen({super.key});

  @override
  State<PaymentsScreen> createState() => _PaymentsScreenState();
}

class _PaymentsScreenState extends State<PaymentsScreen> {
  bool _isLoading = true;
  List<dynamic> _payments = [];
  List<dynamic> _filteredPayments = [];
  final TextEditingController _searchController = TextEditingController();
  String _selectedFilter = 'All Time';
  String _adminName = 'Admin';
  
  // Stats
  double _capturedAmount = 0.0;
  int _successfulPayments = 0;
  int _failedPayments = 0;

  @override
  void initState() {
    super.initState();
    _fetchAdminProfile();
    _fetchPayments();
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

  Future<void> _fetchPayments() async {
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

      // Fetch payments from API
      final response = await http.get(
        Uri.parse('${ApiService.baseUrl}/payments'),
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
          _payments = data['data'] ?? data['payments'] ?? [];
          _filteredPayments = _payments;
          
          // Calculate stats from API or from payments data
          if (data['stats'] != null) {
            _capturedAmount = (data['stats']['captured_amount'] ?? 0).toDouble();
            _successfulPayments = data['stats']['successful_payments'] ?? 0;
            _failedPayments = data['stats']['failed_payments'] ?? 0;
          } else {
            _calculateStats();
          }
          
          _isLoading = false;
        });
      } else if (response.statusCode == 404) {
        // API endpoint not found - use empty state without error
        setState(() {
          _payments = [];
          _filteredPayments = [];
          _capturedAmount = 0.0;
          _successfulPayments = 0;
          _failedPayments = 0;
          _isLoading = false;
        });
      } else {
        throw Exception('Failed to load payments');
      }
    } catch (e) {
      // Silently handle error and show empty state
      setState(() {
        _payments = [];
        _filteredPayments = [];
        _capturedAmount = 0.0;
        _successfulPayments = 0;
        _failedPayments = 0;
        _isLoading = false;
      });
      
      // Only show error if it's not a 404 or connection issue
      if (!e.toString().contains('404') && !e.toString().contains('Connection')) {
        print('Payment fetch error: $e');
      }
    }
  }

  void _calculateStats() {
    _successfulPayments = _payments.where((payment) => 
      payment['status'] == 'captured' || payment['status'] == 'success'
    ).length;
    
    _failedPayments = _payments.where((payment) => 
      payment['status'] == 'failed'
    ).length;
    
    _capturedAmount = _payments
      .where((payment) => payment['status'] == 'captured' || payment['status'] == 'success')
      .fold(0.0, (sum, payment) => sum + (payment['amount'] ?? 0).toDouble());
  }

  void _searchPayments(String query) {
    setState(() {
      if (query.isEmpty) {
        _filteredPayments = _payments;
      } else {
        _filteredPayments = _payments.where((payment) {
          final orderId = payment['order_id']?.toString().toLowerCase() ?? '';
          final userName = payment['user_name']?.toString().toLowerCase() ?? '';
          final email = payment['email']?.toString().toLowerCase() ?? '';
          final searchLower = query.toLowerCase();
          return orderId.contains(searchLower) || 
                 userName.contains(searchLower) || 
                 email.contains(searchLower);
        }).toList();
      }
      _applyFilter(_selectedFilter);
    });
  }

  void _applyFilter(String filter) {
    setState(() {
      _selectedFilter = filter;
      
      final now = DateTime.now();
      
      if (filter == 'All Time') {
        _filteredPayments = _payments;
      } else if (filter == 'This Week') {
        final weekStart = now.subtract(Duration(days: now.weekday - 1));
        _filteredPayments = _payments.where((payment) {
          final paymentDate = DateTime.parse(payment['created_at'] ?? DateTime.now().toIso8601String());
          return paymentDate.isAfter(weekStart);
        }).toList();
      } else if (filter == 'This Month') {
        _filteredPayments = _payments.where((payment) {
          final paymentDate = DateTime.parse(payment['created_at'] ?? DateTime.now().toIso8601String());
          return paymentDate.year == now.year && paymentDate.month == now.month;
        }).toList();
      }
      
      // Apply search if there's a query
      if (_searchController.text.isNotEmpty) {
        _searchPayments(_searchController.text);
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
      currentRoute: '/admin-payments',
      title: 'PAYMENTS',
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
              onRefresh: _fetchPayments,
              color: AppColors.primary,
              child: CustomScrollView(
                slivers: [
                  // Header Section (Scrollable)
                  SliverToBoxAdapter(
                    child: Container(
                      color: AppColors.surface,
                      padding: EdgeInsets.all(AppDimensions.paddingLarge),
                      child: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          // Captured Amount Card
                          Container(
                            width: double.infinity,
                            padding: EdgeInsets.symmetric(
                              horizontal: AppDimensions.paddingLarge,
                              vertical: AppDimensions.paddingXLarge,
                            ),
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
                              children: [
                                Text(
                                  'Captured Amount',
                                  style: AppTextStyles.bodyMedium.copyWith(
                                    color: AppColors.textSecondary,
                                  ),
                                ),
                                SizedBox(height: AppDimensions.paddingSmall),
                                FittedBox(
                                  fit: BoxFit.scaleDown,
                                  child: Text(
                                    '₹${_capturedAmount.toStringAsFixed(2)}',
                                    style: TextStyle(
                                      fontSize: isTablet ? 48 : 40,
                                      fontWeight: FontWeight.bold,
                                      color: AppColors.primary,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          ),
                          
                          SizedBox(height: AppDimensions.paddingLarge),
                          
                          // Success and Failed Cards
                          Row(
                            children: [
                              Expanded(
                                child: _buildStatCard(
                                  'Successful',
                                  _successfulPayments,
                                  Icons.check_circle,
                                  AppColors.success,
                                ),
                              ),
                              SizedBox(width: AppDimensions.marginMedium),
                              Expanded(
                                child: _buildStatCard(
                                  'Failed',
                                  _failedPayments,
                                  Icons.error,
                                  AppColors.error,
                                ),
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
                              onChanged: _searchPayments,
                              decoration: InputDecoration(
                                hintText: 'Search transactions...',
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
                          
                          // Filter Chips - Made scrollable for smaller screens
                          SingleChildScrollView(
                            scrollDirection: Axis.horizontal,
                            child: Row(
                              children: [
                                _buildFilterChip('All Time'),
                                SizedBox(width: AppDimensions.paddingSmall),
                                _buildFilterChip('This Week'),
                                SizedBox(width: AppDimensions.paddingSmall),
                                _buildFilterChip('This Month'),
                              ],
                            ),
                          ),
                          
                          SizedBox(height: AppDimensions.paddingLarge),
                          
                          // Transactions Header
                          Text(
                            'Transactions',
                            style: AppTextStyles.h3,
                          ),
                        ],
                      ),
                    ),
                  ),
                  
                  // Transactions List (Scrollable)
                  _filteredPayments.isEmpty
                      ? SliverFillRemaining(
                          hasScrollBody: false,
                          child: Padding(
                            padding: EdgeInsets.only(bottom: 100), // Account for bottom nav
                            child: Center(
                              child: SingleChildScrollView(
                                child: Column(
                                  mainAxisAlignment: MainAxisAlignment.center,
                                  children: [
                                    Container(
                                      width: 100,
                                      height: 100,
                                      decoration: BoxDecoration(
                                        color: AppColors.background,
                                        shape: BoxShape.circle,
                                      ),
                                      child: Icon(
                                        Icons.receipt_long_outlined,
                                        size: 50,
                                        color: AppColors.textSecondary,
                                      ),
                                    ),
                                    SizedBox(height: AppDimensions.paddingXLarge),
                                    Text(
                                      'No Transactions Found',
                                      style: AppTextStyles.h3,
                                    ),
                                    SizedBox(height: AppDimensions.paddingSmall),
                                    Padding(
                                      padding: EdgeInsets.symmetric(horizontal: 40),
                                      child: Text(
                                        'No transactions found. Try\nadjusting filters or check back\nlater.',
                                        textAlign: TextAlign.center,
                                        style: AppTextStyles.bodyMedium.copyWith(
                                          color: AppColors.textSecondary,
                                          height: 1.5,
                                        ),
                                      ),
                                    ),
                                    SizedBox(height: AppDimensions.paddingXLarge),
                                    OutlinedButton.icon(
                                      onPressed: () {
                                        // Navigate to subscriptions
                                        Navigator.pushReplacement(
                                          context,
                                          MaterialPageRoute(builder: (context) => const SubscriptionsScreen()),
                                        );
                                      },
                                      icon: Icon(Icons.arrow_forward),
                                      label: Text('Manage Subscriptions'),
                                      style: OutlinedButton.styleFrom(
                                        foregroundColor: AppColors.primary,
                                        side: BorderSide(color: AppColors.primary, width: 2),
                                        padding: EdgeInsets.symmetric(
                                          horizontal: 24,
                                          vertical: 12,
                                        ),
                                        shape: RoundedRectangleBorder(
                                          borderRadius: BorderRadius.circular(25),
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
                            AppDimensions.paddingLarge,
                            AppDimensions.paddingLarge,
                            100,
                          ),
                          sliver: SliverList(
                            delegate: SliverChildBuilderDelegate(
                              (context, index) {
                                final payment = _filteredPayments[index];
                                return _buildPaymentCard(payment, isTablet);
                              },
                              childCount: _filteredPayments.length,
                            ),
                          ),
                        ),
                ],
              ),
            ),
    );
  }

  Widget _buildStatCard(String label, int value, IconData icon, Color color) {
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
        children: [
          Icon(icon, color: color, size: AppDimensions.iconXLarge),
          SizedBox(height: AppDimensions.paddingSmall),
          Text(
            label,
            style: AppTextStyles.bodyMedium.copyWith(
              color: AppColors.textSecondary,
            ),
          ),
          SizedBox(height: AppDimensions.paddingSmall / 2),
          Text(
            '$value',
            style: AppTextStyles.h2,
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

  Widget _buildPaymentCard(Map<String, dynamic> payment, bool isTablet) {
    final orderId = payment['order_id'] ?? payment['id'] ?? 'N/A';
    final userName = payment['user_name'] ?? payment['name'] ?? 'Unknown User';
    final email = payment['email'] ?? '';
    final amount = (payment['amount'] ?? 0).toDouble();
    final status = payment['status'] ?? 'pending';
    final createdAt = payment['created_at'] != null 
        ? DateTime.parse(payment['created_at'])
        : DateTime.now();
    final method = payment['method'] ?? 'card';
    
    Color statusColor;
    String statusText;
    
    switch (status.toLowerCase()) {
      case 'captured':
      case 'success':
      case 'paid':
        statusColor = AppColors.success;
        statusText = 'Success';
        break;
      case 'failed':
        statusColor = AppColors.error;
        statusText = 'Failed';
        break;
      case 'pending':
        statusColor = AppColors.warning;
        statusText = 'Pending';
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
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(
                    'Order ID',
                    style: AppTextStyles.caption,
                  ),
                  SizedBox(height: 4),
                  Text(
                    orderId.toString(),
                    style: AppTextStyles.bodyMedium.copyWith(
                      fontWeight: FontWeight.w600,
                    ),
                  ),
                ],
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text(
                    'Amount',
                    style: AppTextStyles.caption,
                  ),
                  SizedBox(height: 4),
                  Text(
                    '₹${amount.toStringAsFixed(2)}',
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
          
          SizedBox(height: AppDimensions.paddingMedium),
          
          Row(
            children: [
              Icon(Icons.calendar_today, size: 14, color: AppColors.textSecondary),
              SizedBox(width: AppDimensions.paddingSmall / 2),
              Text(
                '${createdAt.day}/${createdAt.month}/${createdAt.year}',
                style: AppTextStyles.caption,
              ),
              SizedBox(width: AppDimensions.paddingLarge),
              Icon(Icons.access_time, size: 14, color: AppColors.textSecondary),
              SizedBox(width: AppDimensions.paddingSmall / 2),
              Text(
                '${createdAt.hour}:${createdAt.minute.toString().padLeft(2, '0')}',
                style: AppTextStyles.caption,
              ),
              SizedBox(width: AppDimensions.paddingLarge),
              Icon(
                method.toLowerCase() == 'upi' ? Icons.account_balance : Icons.credit_card,
                size: 14,
                color: AppColors.textSecondary,
              ),
              SizedBox(width: AppDimensions.paddingSmall / 2),
              Text(
                method.toUpperCase(),
                style: AppTextStyles.caption,
              ),
            ],
          ),
        ],
      ),
    );
  }
}
