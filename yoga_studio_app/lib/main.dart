import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'screens/splash_screen.dart';
import 'screens/common/auth_check_screen.dart';
import 'screens/common/login_screen.dart';
import 'screens/common/signup_screen.dart';
import 'screens/common/profile_screen.dart';
import 'screens/user/user_dashboard_screen.dart';
import 'screens/user/sessions_screen.dart';
import 'screens/user/upcoming_sessions_screen.dart';
import 'screens/user/my_attendance_screen.dart';
import 'screens/user/my_subscription_screen.dart';
import 'screens/user/payment_history_screen.dart';
import 'screens/user/available_plans_screen.dart';
import 'screens/user/notifications_screen.dart';
import 'screens/admin/admin_dashboard_screen.dart';
import 'screens/admin/users_screen.dart';
import 'screens/admin/meetings_screen.dart';
import 'screens/admin/payments_screen.dart';
import 'screens/admin/plans_screen.dart';
import 'screens/admin/create_meeting_screen.dart';
import 'screens/admin/create_plan_screen.dart';
import 'screens/admin/recordings_screen.dart';
import 'screens/admin/subscriptions_screen.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  
  // Set system UI overlay style
  SystemChrome.setSystemUIOverlayStyle(
    const SystemUiOverlayStyle(
      statusBarColor: Colors.transparent,
      statusBarIconBrightness: Brightness.light,
    ),
  );
  
  runApp(const YogaStudioApp());
}

class YogaStudioApp extends StatelessWidget {
  const YogaStudioApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Yoga Time With Prachi',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(
        primarySwatch: Colors.red,
        primaryColor: const Color(0xFFC92020), // Updated to user's theme color
        scaffoldBackgroundColor: Colors.white,
        fontFamily: 'Poppins',
        useMaterial3: true,
        colorScheme: ColorScheme.fromSeed(
          seedColor: const Color(0xFFC92020), // Updated to user's theme color
          brightness: Brightness.light,
        ),
        // Disable page transition animations globally
        pageTransitionsTheme: const PageTransitionsTheme(
          builders: {
            TargetPlatform.android: NoAnimationPageTransitionsBuilder(),
            TargetPlatform.iOS: NoAnimationPageTransitionsBuilder(),
            TargetPlatform.windows: NoAnimationPageTransitionsBuilder(),
            TargetPlatform.macOS: NoAnimationPageTransitionsBuilder(),
            TargetPlatform.linux: NoAnimationPageTransitionsBuilder(),
          },
        ),
      ),
      routes: {
        '/splash': (context) => const SplashScreen(),
        '/login': (context) => const LoginScreen(),
        '/signup': (context) => const SignupScreen(),
        '/user-dashboard': (context) => const UserDashboardScreen(),
        '/sessions': (context) => const SessionsScreen(),
        '/upcoming-sessions': (context) => const UpcomingSessionsScreen(),
        '/my-attendance': (context) => const MyAttendanceScreen(),
        '/my-subscription': (context) => const MySubscriptionScreen(),
        '/payment-history': (context) => const PaymentHistoryScreen(),
        '/available-plans': (context) => const AvailablePlansScreen(),
        '/notifications': (context) => const NotificationsScreen(),
        '/admin-dashboard': (context) => const AdminDashboardScreen(),
        '/admin-users': (context) => const UsersScreen(),
        '/admin-meetings': (context) => const MeetingsScreen(),
        '/admin-payments': (context) => const PaymentsScreen(),
        '/admin-plans': (context) => const PlansScreen(),
        '/admin-create-meeting': (context) => const CreateMeetingScreen(),
        '/admin-create-plan': (context) => const CreatePlanScreen(),
        '/admin-recordings': (context) => const RecordingsScreen(),
        '/admin-subscriptions': (context) => const SubscriptionsScreen(),
        '/profile': (context) => const ProfileScreen(),
      },
      home: const SplashScreen(),
    );
  }
}

/// Custom page transitions builder that removes all animations
class NoAnimationPageTransitionsBuilder extends PageTransitionsBuilder {
  const NoAnimationPageTransitionsBuilder();

  @override
  Widget buildTransitions<T extends Object?>(
    PageRoute<T> route,
    BuildContext context,
    Animation<double> animation,
    Animation<double> secondaryAnimation,
    Widget child,
  ) {
    // Return the child directly without any animation
    return child;
  }
}