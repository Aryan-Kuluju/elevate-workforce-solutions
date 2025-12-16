# Elevate Workforce Solutions

A comprehensive job portal web application built with PHP, MySQL, and Bootstrap 5.

## 📋 Project Overview

Elevate Workforce Solutions is a modern job portal that connects job seekers with employers. The platform provides:

- **For Job Seekers**:  Browse jobs, apply for positions, track applications
- **For Companies**: Post jobs, manage applications, review candidates
- **For Admins**: Manage users, jobs, categories, and system settings

## 🚀 Features

### Authentication & Security
- ✅ Secure user registration and login
- ✅ Role-based access control (Job Seeker, Company, Admin)
- ✅ Password hashing with Bcrypt
- ✅ CSRF protection
- ✅ Session management with timeout
- ✅ Rate limiting for login attempts
- ✅ Secure "Remember Me" functionality

### Job Management
- ✅ Create, edit, and delete job postings
- ✅ Advanced job search and filtering
- ✅ Job categorization
- ✅ Pagination for job listings
- ✅ Job status management (Active, Closed, Draft)

### Application System
- ✅ One-click job applications
- ✅ Resume upload functionality
- ✅ Application status tracking
- ✅ Email notifications (planned)

### Dashboard Features
- ✅ Job Seeker Dashboard:  View applications, saved jobs
- ✅ Company Dashboard:  Manage jobs, review applications
- ✅ Admin Dashboard: System statistics, user management

### Additional Features
- ✅ Company profile management
- ✅ Responsive design (mobile-friendly)
- ✅ Activity logging
- ✅ Search and filter capabilities

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+ / MariaDB 10.3+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.3
- **Icons**: Font Awesome 6
- **Architecture**: MVC Pattern
- **Design Pattern**: Singleton (Database), Factory (Controllers)

## 📦 Requirements

- PHP >= 7.4
- MySQL >= 5.7 or MariaDB >= 10.3
- Apache Web Server with mod_rewrite enabled
- Composer (optional, for future dependencies)

### PHP Extensions Required
- PDO
- pdo_mysql
- mbstring
- openssl
- fileinfo
- gd (for image processing)

## 🔧 Installation

See [INSTALLATION.md](docs/INSTALLATION.md) for detailed setup instructions.

### Quick Start

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/elevate-workforce-solutions.git
   cd elevate-workforce-solutions