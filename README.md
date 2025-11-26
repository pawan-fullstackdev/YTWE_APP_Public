<div align="center">

# 🧘‍♀️ Yoga Time With Prachi (YTWP)

### Professional Yoga Class Management & Booking Platform

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://mysql.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)

**A comprehensive web application for managing yoga classes, subscriptions, payments, and Zoom meetings with advanced automation and analytics.**

[Features](#-features) • [Installation](#-installation) • [Configuration](#%EF%B8%8F-configuration) • [Documentation](#-documentation) • [Support](#-support)

---

</div>

## 📋 Table of Contents

- [About](#-about-the-project)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [System Requirements](#-system-requirements)
- [Installation](#-installation)
- [Configuration](#%EF%B8%8F-configuration)
- [Scheduled Tasks](#-scheduled-tasks)
- [Security Features](#-security-features)
- [API Integration](#-api-integration)
- [Database Schema](#-database-schema)
- [Contributing](#-contributing)
- [Support](#-support)
- [License](#-license)
- [Credits](#-credits)

---

## 🎯 About The Project

**Yoga Time With Prachi (YTWP)** is a full-featured yoga studio management platform designed to streamline class scheduling, student management, payment processing, and virtual meeting integration. Built with Laravel 10 and modern web technologies, it provides a seamless experience for both administrators and students.

### Key Highlights

- 🎥 **Zoom Integration**: Automated meeting creation, registration, and recording management
- 💳 **Payment Processing**: Razorpay integration for secure online payments
- 📧 **Email Automation**: Meeting invitations, reminders, and subscription notifications
- 📊 **Activity Logging**: Comprehensive audit trail with OTP-protected access
- 🔄 **Auto-Sync**: Real-time synchronization with Zoom API
- 📱 **Responsive Design**: Mobile-first UI with Tailwind CSS
- 🔐 **Enterprise Security**: Rate limiting, OTP authentication, and encrypted sessions

---

## ✨ Features

### 👥 User Management
- **Multi-Role System**: Admin, Instructor, and Student roles
- **Email Verification**: Secure account activation
- **Profile Management**: Photo upload with validation
- **Password Security**: Bcrypt hashing with strength requirements

### 📅 Class & Meeting Management
- **Zoom Integration**: Automatic meeting creation and sync
- **Smart Scheduling**: Conflict detection and timezone support
- **Registration System**: Automated student enrollment
- **Attendance Tracking**: Real-time attendance monitoring
- **Recording Access**: Time-limited access to class recordings

### 💰 Subscription & Payments
- **Flexible Plans**: Multiple subscription tiers
- **Razorpay Integration**: Secure payment gateway
- **Auto-Activation**: Scheduled subscription activation
- **Payment Reconciliation**: Automated order verification
- **Trial Management**: Free trial intake system

### 📧 Communication
- **Meeting Invitations**: Sent 6 hours before class
- **Reminders**: 1-hour advance notifications
- **Subscription Alerts**: Expiry and renewal reminders
- **Email Templates**: Professional, branded emails
- **SMTP Configuration**: Hostinger mail integration

### 🔒 Security & Compliance
- **Activity Logging**: Complete audit trail
- **OTP Authentication**: Email-based verification
- **Rate Limiting**: Protection against brute-force attacks
- **Session Management**: 15-minute timeout for sensitive areas
- **Password Protection**: Backup restore/delete operations
- **CSRF Protection**: Laravel's built-in security

### 📊 Admin Dashboard
- **Analytics**: User, payment, and meeting statistics
- **Database Backups**: Automated daily backups with email notifications
- **Activity Logs**: OTP-protected access to system events
- **User Management**: CRUD operations for all user types
- **Payment Reports**: Transaction history and reconciliation

### 🎨 UI/UX Features
- **Gen Z Design**: Modern, vibrant interface
- **Custom Error Pages**: Yoga-themed 404, 419, 500 pages
- **Instant Filtering**: Alpine.js-powered live search
- **Responsive Layout**: Mobile, tablet, and desktop optimized
- **Dark Mode Support**: Eye-friendly interface

---

## 🛠 Tech Stack

### Backend
- **Framework**: Laravel 10.x
- **Language**: PHP 8.1+
- **Database**: MySQL 8.0+
- **Queue**: Database driver
- **Cache**: File driver
- **Session**: Database driver

### Frontend
- **CSS Framework**: Tailwind CSS 3.x
- **JavaScript**: Alpine.js, Vanilla JS
- **Icons**: Font Awesome 6.x
- **Build Tool**: Vite

### Third-Party Services
- **Payment Gateway**: Razorpay
- **Video Conferencing**: Zoom API
- **Email Service**: Hostinger SMTP
- **Storage**: Local filesystem with symlink

### Development Tools
- **Version Control**: Git
- **Dependency Manager**: Composer, NPM
- **Code Style**: PSR-12
- **Testing**: PHPUnit (optional)

---

## 💻 System Requirements

- **PHP**: >= 8.1
- **MySQL**: >= 8.0 or MariaDB >= 10.3
- **Composer**: >= 2.0
- **Node.js**: >= 16.x (for asset compilation)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP Extensions**:
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - Tokenizer
  - XML
  - cURL
  - GD or Imagick

---

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/your-repo/ytwp.git
cd ytwp
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE ytwp;
EXIT;

# Run migrations
php artisan migrate

# Seed database (optional)
php artisan db:seed
```

### 5. Storage Setup

```bash
# Create storage link
php artisan storage:link

# Or visit /admin/activity-logs/fix-storage after deployment
```

### 6. Build Assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit `http://localhost:8000`

---

## ⚙️ Configuration

### Environment Variables

Update your `.env` file with the following:

```env
# Application
APP_NAME="Yoga Time With Prachi"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ytwp
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Mail
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=help@gradeerp.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=help@gradeerp.com
MAIL_FROM_NAME="${APP_NAME}"

# Razorpay
RAZORPAY_KEY=your_razorpay_key
RAZORPAY_SECRET=your_razorpay_secret

# Zoom API
ZOOM_CLIENT_ID=your_zoom_client_id
ZOOM_CLIENT_SECRET=your_zoom_client_secret
ZOOM_ACCOUNT_ID=your_zoom_account_id
```

### Cron Job Setup

Add this single cron entry to handle all scheduled tasks:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## ⏰ Scheduled Tasks

The application runs the following automated tasks:

| Task | Frequency | Purpose |
|------|-----------|---------|
| **Meeting Invitations** | Hourly | Send invites 6 hours before class |
| **Meeting Reminders** | Hourly | Send reminders 1 hour before class |
| **Zoom Sync** | Every 10 min | Sync meetings from Zoom |
| **Recording Expiry** | Every 5 min | Revoke expired recording access |
| **Subscription Activation** | Hourly | Activate queued subscriptions |
| **Subscription Notifications** | Daily 10:00 AM | Expiry and renewal reminders |
| **Database Backup** | Daily 1:00 AM | Automated backup with email |
| **Recording Cleanup** | Daily 3:00 AM | Remove old recordings |
| **Zoom Cleanup** | Daily 2:00 AM | Clean orphaned meetings |

---

## 🔐 Security Features

### Authentication & Authorization
- Multi-role access control (Admin, Instructor, Student)
- Email verification required
- Bcrypt password hashing
- Session-based authentication

### Rate Limiting
- **Login**: 5 attempts/min, 20/hour
- **Registration**: 3 attempts/hour
- **Payments**: 3 attempts/min, 10/hour
- **Profile Photo**: 5 uploads/15 minutes

### Activity Logging
- OTP-protected access (valid 10 minutes)
- Session expiry (15 minutes)
- Comprehensive audit trail
- IP address tracking
- User action logging

### Data Protection
- CSRF protection on all forms
- SQL injection prevention (Eloquent ORM)
- XSS protection (Blade templating)
- Encrypted sessions
- Secure password storage

---

## 🔌 API Integration

### Zoom API
- OAuth 2.0 authentication
- Meeting creation and management
- Registrant handling
- Recording download and storage
- Webhook support (optional)

### Razorpay API
- Payment order creation
- Payment verification
- Webhook handling
- Refund processing
- Transaction reconciliation

---

## 🗄 Database Schema

### Core Tables
- `users` - User accounts and profiles
- `subscriptions` - Active subscriptions
- `payments` - Payment transactions
- `zoom_meetings` - Zoom meeting data
- `zoom_meeting_registrants` - Meeting registrations
- `recordings` - Class recordings
- `recording_accesses` - Time-limited access
- `activity_logs` - System audit trail
- `activity_log_otps` - OTP verification

### Relationships
- User → Subscriptions (One-to-Many)
- User → Payments (One-to-Many)
- ZoomMeeting → Registrants (One-to-Many)
- Recording → RecordingAccesses (One-to-Many)

---

## 🤝 Contributing

We welcome contributions! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Code Style
- Follow PSR-12 coding standards
- Write descriptive commit messages
- Add comments for complex logic
- Update documentation as needed

---

## 📞 Support

For technical support or inquiries:

- **Email**: [contact@enginerds.website](mailto:contact@enginerds.website)
- **Website**: [enginerds.in](https://enginerds.in)
- **Issues**: [GitHub Issues](https://github.com/your-repo/ytwp/issues)

### Important Credentials

**Backup Restore/Delete Password**: `DIplo@6589@#$`  
**Activity Log OTP Email**: `csenerds@gmail.com`

---

## 📄 License

This project is proprietary software developed by **EngiNerds**.

All rights reserved. Unauthorized copying, modification, distribution, or use of this software, via any medium, is strictly prohibited without explicit written permission from EngiNerds.

---

## 🏆 Credits

### Developed By

<div align="center">

**EngiNerds**  
*Innovative Software Solutions*

📧 [contact@enginerds.website](mailto:contact@enginerds.website)  
🌐 [enginerds.in](https://enginerds.in)

---

### Built With

- [Laravel](https://laravel.com) - The PHP Framework
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript
- [Zoom API](https://marketplace.zoom.us) - Video Conferencing
- [Razorpay](https://razorpay.com) - Payment Gateway

---

**Made with ❤️ by EngiNerds**

*Empowering businesses through technology*

</div>
