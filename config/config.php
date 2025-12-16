<?php
/**
 * Application Configuration
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');

// Application settings
define('APP_NAME', 'Elevate Workforce Solutions');
define('APP_URL', 'http://localhost/elevate-workforce-solutions');
define('APP_VERSION', '1.0.0');

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Upload directories
define('RESUME_UPLOAD_PATH', UPLOAD_PATH . '/resumes');
define('LOGO_UPLOAD_PATH', UPLOAD_PATH . '/logos');
define('DOCUMENT_UPLOAD_PATH', UPLOAD_PATH . '/documents');

// Security
define('SESSION_LIFETIME', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// Email configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-password');
define('SMTP_FROM_EMAIL', 'noreply@elevate.com');
define('SMTP_FROM_NAME', APP_NAME);

// Pagination
define('ITEMS_PER_PAGE', 10);
define('JOBS_PER_PAGE', 12);

// File upload limits
define('MAX_RESUME_SIZE', 5 * 1024 * 1024); // 5MB
define('MAX_LOGO_SIZE', 2 * 1024 * 1024); // 2MB
define('ALLOWED_RESUME_TYPES', ['pdf', 'doc', 'docx']);
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Create upload directories if they don't exist
$uploadDirs = [RESUME_UPLOAD_PATH, LOGO_UPLOAD_PATH, DOCUMENT_UPLOAD_PATH];
foreach ($uploadDirs as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
}
?>