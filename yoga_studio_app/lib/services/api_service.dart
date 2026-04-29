class ApiService {
  // ============================================
  // API Configuration
  // ============================================
  
  // 🌐 PRODUCTION/LIVE API (Currently Active)
  static const String baseUrl = 'https://yoga.enginerds.in/api';
  
  // 🔧 LOCAL DEVELOPMENT API (Comment out for production)
  // For Android Emulator with Laragon:
  // static const String baseUrl = 'http://10.0.2.2/ytwe/public/api';
  
  // For Real Device on same network:
  // static const String baseUrl = 'http://172.21.192.1/ytwe/public/api';
  
  // For iOS Simulator:
  // static const String baseUrl = 'http://localhost/ytwe/public/api';
  
  // ============================================
  // API Endpoints (No changes needed)
  // ============================================
  
  // Authentication
  static const String login = '$baseUrl/login';
  static const String register = '$baseUrl/register';
  static const String logout = '$baseUrl/logout';
  static const String me = '$baseUrl/me';
  
  // Profile
  static const String profile = '$baseUrl/profile';
  static const String updatePassword = '$baseUrl/password';
  
  // Dashboard
  static const String userDashboard = '$baseUrl/user/dashboard';
  static const String dashboardStats = '$baseUrl/dashboard/stats'; // Admin only
  
  // Meetings
  static const String meetings = '$baseUrl/meetings';
  static const String upcomingMeetings = '$baseUrl/meetings/upcoming';
  static const String pastMeetings = '$baseUrl/meetings/past';
  static const String todayMeetings = '$baseUrl/meetings/today';
  
  // Attendance
  static const String attendance = '$baseUrl/attendance';
  static const String statistics = '$baseUrl/statistics';
  
  // Subscriptions
  static const String subscriptions = '$baseUrl/subscriptions';
  static const String plans = '$baseUrl/plans';
  static const String currentSubscription = '$baseUrl/subscription/current';
  static const String subscriptionHistory = '$baseUrl/subscription/history';
  
  // Recordings
  static const String recordings = '$baseUrl/recordings';
}
