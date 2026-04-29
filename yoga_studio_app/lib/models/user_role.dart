/// Enum representing different user roles in the application
/// 
/// Currently active roles:
/// - USER: Regular yoga studio members
/// - ADMIN: Studio administrators
/// 
/// Future roles (defined for extensibility):
/// - MANAGER: Studio managers with limited admin access
/// - INSTRUCTOR: Yoga instructors with class management access
enum UserRole {
  USER,
  ADMIN,
  MANAGER,    // Reserved for future use
  INSTRUCTOR  // Reserved for future use
}

/// Extension methods for UserRole enum
extension UserRoleExtension on UserRole {
  /// Returns the string representation of the role
  String get name {
    switch (this) {
      case UserRole.USER:
        return 'user';
      case UserRole.ADMIN:
        return 'admin';
      case UserRole.MANAGER:
        return 'manager';
      case UserRole.INSTRUCTOR:
        return 'instructor';
    }
  }

  /// Creates a UserRole from a string value
  static UserRole fromString(String role) {
    switch (role.toLowerCase()) {
      case 'admin':
        return UserRole.ADMIN;
      case 'manager':
        return UserRole.MANAGER;
      case 'instructor':
        return UserRole.INSTRUCTOR;
      case 'user':
      default:
        return UserRole.USER;
    }
  }
}
