import 'dart:convert';
import 'package:http/http.dart' as http;
import 'package:shared_preferences/shared_preferences.dart';

class UserApiService {
  static const String baseUrl = 'https://yoga.enginerds.in/api';
  
  // Get stored token
  static Future<String?> getToken() async {
    final prefs = await SharedPreferences.getInstance();
    return prefs.getString('auth_token');
  }
  
  // Get headers with auth token
  static Future<Map<String, String>> getHeaders() async {
    final token = await getToken();
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      if (token != null) 'Authorization': 'Bearer $token',
    };
  }
  
  // ============================================
  // DASHBOARD
  // ============================================
  
  static Future<Map<String, dynamic>> getUserDashboard() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/user/dashboard'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load dashboard: ${response.statusCode}');
      }
    } catch (e) {
      throw Exception('Error loading dashboard: $e');
    }
  }
  
  // ============================================
  // MEETINGS / SESSIONS
  // ============================================
  
  static Future<Map<String, dynamic>> getUpcomingMeetings() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/meetings/upcoming'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load meetings');
      }
    } catch (e) {
      throw Exception('Error loading meetings: $e');
    }
  }
  
  static Future<Map<String, dynamic>> getPastMeetings() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/meetings/past'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load past meetings');
      }
    } catch (e) {
      throw Exception('Error loading past meetings: $e');
    }
  }
  
  static Future<Map<String, dynamic>> getTodayMeetings() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/meetings/today'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load today meetings');
      }
    } catch (e) {
      throw Exception('Error loading today meetings: $e');
    }
  }
  
  // ============================================
  // ATTENDANCE
  // ============================================
  
  static Future<Map<String, dynamic>> getAttendanceHistory({int page = 1}) async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/attendance?page=$page'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load attendance');
      }
    } catch (e) {
      throw Exception('Error loading attendance: $e');
    }
  }
  
  static Future<Map<String, dynamic>> getStatistics() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/statistics'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load statistics');
      }
    } catch (e) {
      throw Exception('Error loading statistics: $e');
    }
  }
  
  // ============================================
  // SUBSCRIPTIONS
  // ============================================
  
  static Future<Map<String, dynamic>> getAvailablePlans() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/plans'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load plans');
      }
    } catch (e) {
      throw Exception('Error loading plans: $e');
    }
  }
  
  static Future<Map<String, dynamic>> getCurrentSubscription() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/subscription/current'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load subscription');
      }
    } catch (e) {
      throw Exception('Error loading subscription: $e');
    }
  }
  
  static Future<Map<String, dynamic>> getSubscriptionHistory() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/subscription/history'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load subscription history');
      }
    } catch (e) {
      throw Exception('Error loading subscription history: $e');
    }
  }
  
  // ============================================
  // RECORDINGS
  // ============================================
  
  static Future<Map<String, dynamic>> getRecordings({int page = 1}) async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/recordings?page=$page'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load recordings');
      }
    } catch (e) {
      throw Exception('Error loading recordings: $e');
    }
  }
  
  // ============================================
  // PROFILE
  // ============================================
  
  static Future<Map<String, dynamic>> getProfile() async {
    try {
      final headers = await getHeaders();
      final response = await http.get(
        Uri.parse('$baseUrl/profile'),
        headers: headers,
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to load profile');
      }
    } catch (e) {
      throw Exception('Error loading profile: $e');
    }
  }
  
  static Future<Map<String, dynamic>> updateProfile({
    required String name,
    String? phone,
    String? city,
  }) async {
    try {
      final headers = await getHeaders();
      final response = await http.put(
        Uri.parse('$baseUrl/profile'),
        headers: headers,
        body: json.encode({
          'name': name,
          if (phone != null) 'phone': phone,
          if (city != null) 'city': city,
        }),
      );
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to update profile');
      }
    } catch (e) {
      throw Exception('Error updating profile: $e');
    }
  }
  
  // ============================================
  // AUTH
  // ============================================
  
  static Future<Map<String, dynamic>> logout() async {
    try {
      final headers = await getHeaders();
      final response = await http.post(
        Uri.parse('$baseUrl/logout'),
        headers: headers,
      );
      
      // Clear stored token
      final prefs = await SharedPreferences.getInstance();
      await prefs.remove('auth_token');
      await prefs.remove('user_data');
      
      if (response.statusCode == 200) {
        return json.decode(response.body);
      } else {
        throw Exception('Failed to logout');
      }
    } catch (e) {
      throw Exception('Error during logout: $e');
    }
  }
}
