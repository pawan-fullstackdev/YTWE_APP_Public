# 🧘 Yoga Studio Management System

A comprehensive full-stack management system for yoga studios, featuring a Laravel backend API and Flutter mobile application.

## 📋 Features

### For Studio Members
- 📱 Mobile app for iOS and Android
- 📅 View and book yoga classes
- 👤 Profile management with bio and avatar
- 📊 Track attendance history
- 💳 Subscription management
- 🎥 Access class recordings
- 🔔 Push notifications for class reminders

### For Administrators
- 📊 Comprehensive dashboard with analytics
- 👥 User management (members and instructors)
- 📅 Class scheduling and management
- 💰 Payment and subscription tracking
- 📈 Reports and analytics
- 🎥 Zoom meeting integration
- 📹 Recording management
- 🔐 Two-factor authentication
- 📝 Activity logging

### Technical Features
- 🔐 JWT-based authentication
- 🔄 RESTful API architecture
- 📱 Cross-platform mobile app (Flutter)
- 🎥 Zoom API integration
- 💳 Razorpay payment gateway integration
- 📧 Email notifications
- 🔔 Push notifications (FCM)
- 🗄️ Database backups
- 🔒 CORS and security middleware
- 📊 Activity logging and audit trails

## 🛠️ Tech Stack

### Backend
- **Framework:** Laravel 10.x
- **Database:** MySQL
- **Authentication:** Laravel Sanctum (JWT)
- **Payment:** Razorpay
- **Video:** Zoom API
- **Queue:** Laravel Queue
- **Cache:** Redis (optional)

### Mobile App
- **Framework:** Flutter 3.x
- **State Management:** Provider
- **HTTP Client:** Dio
- **Local Storage:** Shared Preferences
- **Push Notifications:** Firebase Cloud Messaging

## 📦 Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM
- Flutter SDK 3.x
- Zoom API credentials (for video features)
- Razorpay account (for payments)

### Backend Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/yoga-studio-management.git
   cd yoga-studio-management
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure your `.env` file**
   ```env
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_user
   DB_PASSWORD=your_database_password
   
   ZOOM_CLIENT_ID=your_zoom_client_id
   ZOOM_CLIENT_SECRET=your_zoom_client_secret
   ZOOM_ACCOUNT_ID=your_zoom_account_id
   
   RAZORPAY_KEY=your_razorpay_key
   RAZORPAY_SECRET=your_razorpay_secret
   
   MAIL_MAILER=smtp
   MAIL_HOST=your_mail_host
   MAIL_PORT=587
   MAIL_USERNAME=your_mail_username
   MAIL_PASSWORD=your_mail_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Create storage link**
   ```bash
   php artisan storage:link
   ```

8. **Build frontend assets**
   ```bash
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

### Mobile App Setup

1. **Navigate to the Flutter app directory**
   ```bash
   cd yoga_studio_app
   ```

2. **Install dependencies**
   ```bash
   flutter pub get
   ```

3. **Configure API endpoint**
   
   Edit `lib/services/api_service.dart`:
   ```dart
   static const String baseUrl = 'https://your-domain.com/api';
   ```

4. **Configure Firebase (for push notifications)**
   - Add `google-services.json` (Android) to `android/app/`
   - Add `GoogleService-Info.plist` (iOS) to `ios/Runner/`

5. **Run the app**
   ```bash
   # For Android
   flutter run
   
   # For iOS
   flutter run -d ios
   
   # For release build
   flutter build apk --release  # Android
   flutter build ios --release  # iOS
   ```

## 📱 API Documentation

### Authentication Endpoints
```
POST   /api/register          - Register new user
POST   /api/login             - User login
POST   /api/logout            - User logout
POST   /api/refresh           - Refresh token
```

### User Endpoints
```
GET    /api/user/dashboard    - User dashboard data
GET    /api/user/profile      - Get user profile
PUT    /api/user/profile      - Update profile
POST   /api/user/avatar       - Upload avatar
PUT    /api/user/password     - Change password
```

### Class & Booking Endpoints
```
GET    /api/user/meetings     - Get upcoming classes
POST   /api/user/meetings/{id}/join - Join class
GET    /api/user/attendance   - Get attendance history
```

### Subscription Endpoints
```
GET    /api/user/subscriptions        - Get user subscriptions
GET    /api/user/plans                - Get available plans
POST   /api/user/subscriptions        - Create subscription
```

### Recording Endpoints
```
GET    /api/user/recordings           - Get available recordings
POST   /api/user/recordings/{id}/access - Request recording access
```

### Payment Endpoints
```
POST   /api/user/payments/create-order    - Create Razorpay order
POST   /api/user/payments/verify          - Verify payment
GET    /api/user/payments/history         - Payment history
```

## 🗄️ Database Schema

### Key Tables
- `users` - User accounts (members, instructors, admins)
- `yoga_classes` - Class definitions
- `class_schedules` - Scheduled class sessions
- `bookings` - Class bookings
- `subscriptions` - User subscriptions
- `subscription_plans` - Available plans
- `payments` - Payment records
- `zoom_meetings` - Zoom meeting details
- `recordings` - Class recordings
- `attendance` - Attendance tracking
- `activity_logs` - System activity logs

## 🔐 Security Features

- JWT token-based authentication
- Password hashing with bcrypt
- CSRF protection
- SQL injection prevention
- XSS protection
- Rate limiting
- Two-factor authentication for admins
- Activity logging
- Secure session management

## 🚀 Deployment

### Backend Deployment
1. Set up a production server (Apache/Nginx + PHP + MySQL)
2. Configure environment variables
3. Run migrations
4. Set up SSL certificate
5. Configure cron jobs for scheduled tasks:
   ```
   * * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
   ```

### Mobile App Deployment
1. **Android:**
   - Build release APK: `flutter build apk --release`
   - Upload to Google Play Console

2. **iOS:**
   - Build release IPA: `flutter build ios --release`
   - Upload to App Store Connect

## 📅 Scheduled Tasks

The following tasks run automatically via Laravel scheduler:

- Send meeting reminders (30 minutes before)
- Send meeting invitations (1 hour before)
- Sync Zoom meetings (every 5 minutes)
- Sync Zoom recordings (hourly)
- Expire subscriptions (daily)
- Send subscription expiry reminders (daily)
- Clean up old recordings (weekly)
- Database backups (daily)

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open-source and available under the [MIT License](LICENSE).

## 👥 Authors

- Your Name - Initial work

## 🙏 Acknowledgments

- Laravel Framework
- Flutter Framework
- Zoom API
- Razorpay Payment Gateway
- All contributors and supporters

## 📧 Support

For support, email your-email@example.com or open an issue in the GitHub repository.

## 🔗 Links

- [Documentation](https://github.com/YOUR_USERNAME/yoga-studio-management/wiki)
- [Issue Tracker](https://github.com/YOUR_USERNAME/yoga-studio-management/issues)
- [Changelog](CHANGELOG.md)

---

Made with ❤️ for the yoga community
