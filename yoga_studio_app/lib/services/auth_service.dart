import 'package:shared_preferences/shared_preferences.dart';
import 'dart:convert';
import 'package:http/http.dart' as http;
import '../models/user_role.dart';
import 'api_service.dart';

/// Centralized authentication service
/// Handles user data loading, logout, and role management
class AuthService {
  // Singleton pattern
  static final AuthService _instance = AuthService._internal();
  factory AuthService() => _instance;
  AuthService._internal();

  // Cached user data
  Map<String, dynamic>? _cachedUser;
  String? _cachedToken;

  /// Get the current user's data
  Future<Map<String, dynamic>?> getCurrentUser() async {
    if (_cachedUser != null) {
      return _cachedUser;
    }

    try {
      final prefs = await SharedPreferences.getInstance();
      final userJson = prefs.getString('user');
      
      if (userJson != null) {
        _cachedUser = json.decode(userJson);
        return _cachedUser;
      }
    } catch (e) {
      // Handle error silently
    }
    
    return null;
  }

  /// Get the current user's role
  Future<UserRole> getCurrentUserRole() async {
    final user = await getCurrentUser();
    if (user != null && user['role'] != null) {
      return UserRoleExtension.fromString(user['role']);
    }
    return UserRole.USER; // Default to USER role
  }

  /// Get the current user's name
  Future<String> getCurrentUserName() async {
    final user = await getCurrentUser();
    return user?['name'] ?? 'User';
  }

  /// Get the current user's email
  Future<String> getCurrentUserEmail() async {
    final user = await getCurrentUser();
    return user?['email'] ?? '';
  }

  /// Get the current user's initial for avatar
  Future<String> getCurrentUserInitial() async {
    final name = await getCurrentUserName();
    return name.isNotEmpty ? name[0].toUpperCase() : 'U';
  }

  /// Get the authentication token
  Future<String?> getToken() async {
    if (_cachedToken != null) {
      return _cachedToken;
    }

    try {
      final prefs = await SharedPreferences.getInstance();
      _cachedToken = prefs.getString('token');
      return _cachedToken;
    } catch (e) {
      return null;
    }
  }

  /// Logout the current user
  /// Clears all stored data and optionally calls the logout API
  Future<void> logout({bool callApi = true}) async {
    try {
      if (callApi) {
        final token = await getToken();
        if (token != null) {
          try {
            await http.post(
              Uri.parse(ApiService.logout),
              headers: {
                'Authorization': 'Bearer $token',
                'Accept': 'application/json',
              },
            ).timeout(const Duration(seconds: 5));
          } catch (e) {
            // Ignore API errors during logout
          }
        }
      }
    } catch (e) {
      // Ignore errors
    }
    
    // Clear local storage
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove('token');
    await prefs.remove('user');
    
    // Clear cache
    _cachedUser = null;
    _cachedToken = null;
  }

  /// Clear cached data (useful after profile updates)
  void clearCache() {
    _cachedUser = null;
    _cachedToken = null;
  }

  /// Check if user is authenticated
  Future<bool> isAuthenticated() async {
    final token = await getToken();
    return token != null && token.isNotEmpty;
  }

  /// Save user data to local storage
  Future<void> saveUser(Map<String, dynamic> user) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('user', json.encode(user));
      _cachedUser = user;
    } catch (e) {
      // Handle error
    }
  }

  /// Save authentication token
  Future<void> saveToken(String token) async {
    try {
      final prefs = await SharedPreferences.getInstance();
      await prefs.setString('token', token);
      _cachedToken = token;
    } catch (e) {
      // Handle error
    }
  }
}
