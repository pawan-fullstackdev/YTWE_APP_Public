import 'package:flutter/material.dart';
import 'package:http/http.dart' as http;
import 'dart:convert';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/api_service.dart';
import '../theme/app_colors.dart';

/// Reusable Plan Expiry Warning Widget
/// Shows subscription expiry warning across all user screens (except Profile)
/// Follows DRY principle - write once, use everywhere
class PlanExpiryWarning extends StatefulWidget {
  final VoidCallback? onExtendPressed;
  final EdgeInsets? margin;
  
  const PlanExpiryWarning({
    super.key,
    this.onExtendPressed,
    this.margin,
  });

  @override
  State<PlanExpiryWarning> createState() => _PlanExpiryWarningState();
}

class _PlanExpiryWarningState extends State<PlanExpiryWarning> {
  Map<String, dynamic> _subscriptionData = {};
  bool _isLoading = true;
  bool _shouldShow = false;

  @override
  void initState() {
    super.initState();
    _fetchSubscriptionData();
  }

  Future<void> _fetchSubscriptionData() async {
    try {
      final prefs = await SharedPreferences.getInstance();
      final token = prefs.getString('token');
      
      if (token == null) return;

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
          final subscription = dashboardData['subscription'] ?? {};
          
          setState(() {
            _subscriptionData = subscription;
            _shouldShow = _shouldShowWarning(subscription);
            _isLoading = false;
          });
        }
      }
    } catch (e) {
      print('Plan expiry warning fetch error: $e');
      setState(() {
        _isLoading = false;
        _shouldShow = false;
      });
    }
  }

  bool _shouldShowWarning(Map<String, dynamic> subscription) {
    final validUntil = subscription['valid_until'];
    
    if (validUntil == null || validUntil.isEmpty) {
      return false; // No subscription or no expiry date
    }
    
    try {
      final validDate = DateTime.parse(validUntil);
      final now = DateTime.now();
      final daysRemaining = validDate.difference(now).inDays;
      
      // Show warning if expires within 7 days or already expired
      return daysRemaining <= 7;
    } catch (e) {
      return false;
    }
  }

  String _getWarningText() {
    final validUntil = _subscriptionData['valid_until'];
    final planName = _subscriptionData['plan_name'] ?? 'Plan';
    
    if (validUntil == null || validUntil.isEmpty) {
      return '$planName HAS EXPIRED';
    }
    
    try {
      final validDate = DateTime.parse(validUntil);
      final now = DateTime.now();
      final daysRemaining = validDate.difference(now).inDays;
      
      if (daysRemaining <= 0) {
        return '$planName HAS EXPIRED';
      } else if (daysRemaining == 1) {
        return '$planName EXPIRES IN 1 DAY';
      } else {
        return '$planName EXPIRES IN $daysRemaining DAYS';
      }
    } catch (e) {
      return '$planName HAS EXPIRED';
    }
  }

  String _getButtonText() {
    final validUntil = _subscriptionData['valid_until'];
    
    if (validUntil == null || validUntil.isEmpty) {
      return 'RENEW';
    }
    
    try {
      final validDate = DateTime.parse(validUntil);
      final now = DateTime.now();
      final daysRemaining = validDate.difference(now).inDays;
      
      return daysRemaining <= 0 ? 'RENEW' : 'EXTEND';
    } catch (e) {
      return 'RENEW';
    }
  }

  void _handleExtendPressed() {
    if (widget.onExtendPressed != null) {
      widget.onExtendPressed!();
    } else {
      // Default action: navigate to subscription page
      Navigator.pushNamed(context, '/my-subscription');
    }
  }

  @override
  Widget build(BuildContext context) {
    // Don't show anything while loading or if shouldn't show
    if (_isLoading || !_shouldShow) {
      return const SizedBox.shrink();
    }

    return Container(
      margin: widget.margin ?? const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.primary, // Using the new theme color #C92020
        borderRadius: BorderRadius.circular(12),
        boxShadow: [
          BoxShadow(
            color: AppColors.primary.withOpacity(0.3),
            blurRadius: 8,
            offset: const Offset(0, 2),
          ),
        ],
      ),
      child: Row(
        children: [
          // Warning Icon
          Container(
            padding: const EdgeInsets.all(8),
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.2),
              borderRadius: BorderRadius.circular(8),
            ),
            child: const Icon(
              Icons.warning_amber_rounded,
              color: Colors.white,
              size: 20,
            ),
          ),
          
          const SizedBox(width: 12),
          
          // Warning Text
          Expanded(
            child: Text(
              _getWarningText(),
              style: const TextStyle(
                color: Colors.white,
                fontSize: 14,
                fontWeight: FontWeight.w600,
                letterSpacing: 0.5,
              ),
            ),
          ),
          
          const SizedBox(width: 12),
          
          // Extend/Renew Button
          Container(
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.2),
              borderRadius: BorderRadius.circular(8),
            ),
            child: TextButton(
              onPressed: _handleExtendPressed,
              style: TextButton.styleFrom(
                foregroundColor: Colors.white,
                padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 8),
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.circular(8),
                ),
              ),
              child: Text(
                _getButtonText(),
                style: const TextStyle(
                  fontSize: 12,
                  fontWeight: FontWeight.w600,
                  letterSpacing: 0.5,
                ),
              ),
            ),
          ),
        ],
      ),
    );
  }
}