<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/functions.php';

/**
 * Authentication Controller
 */
class AuthController {
    private $userModel;
    private $companyModel;
    
    public function __construct() {
        Session::start();
        $this->userModel = new User();
        $this->companyModel = new Company();
    }
    
    /**
     * Handle user registration
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username']);
            $email = sanitize($_POST['email']);
            $password = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];
            $fullName = sanitize($_POST['full_name']);
            $phone = sanitize($_POST['phone'] ?? '');
            $userType = sanitize($_POST['user_type']);
            
            $errors = [];
            
            // Validation
            if (empty($username) || strlen($username) < 3) {
                $errors[] = 'Username must be at least 3 characters long';
            }
            
            if (!validateEmail($email)) {
                $errors[] = 'Invalid email address';
            }
            
            if (strlen($password) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long';
            }
            
            if ($password !== $confirmPassword) {
                $errors[] = 'Passwords do not match';
            }
            
            if (empty($fullName)) {
                $errors[] = 'Full name is required';
            }
            
            if (!in_array($userType, ['jobseeker', 'company'])) {
                $errors[] = 'Invalid user type';
            }
            
            // Check if username exists
            if ($this->userModel->findByUsername($username)) {
                $errors[] = 'Username already exists';
            }
            
            // Check if email exists
            if ($this->userModel->findByEmail($email)) {
                $errors[] = 'Email already exists';
            }
            
            if (empty($errors)) {
                $userData = [
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'full_name' => $fullName,
                    'phone' => $phone,
                    'user_type' => $userType
                ];
                
                $userId = $this->userModel->create($userData);
                
                if ($userId) {
                    // If company, create company record
                    if ($userType === 'company') {
                        $companyData = [
                            'user_id' => $userId,
                            'company_name' => $fullName
                        ];
                        $this->companyModel->create($companyData);
                    }
                    
                    Session::setFlash('success', 'Registration successful! Please login.');
                    header('Location: ' . APP_URL . '/views/auth/login.php');
                    exit();
                } else {
                    $errors[] = 'Registration failed.  Please try again.';
                }
            }
            
            Session::setFlash('errors', $errors);
            Session::setFlash('old', $_POST);
            header('Location: ' . APP_URL . '/views/auth/register.php');
            exit();
        }
    }
    
    /**
     * Handle user login
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            
            $errors = [];
            
            if (empty($email) || empty($password)) {
                $errors[] = 'Email and password are required';
            }
            
            if (empty($errors)) {
                $user = $this->userModel->authenticate($email, $password);
                
                if ($user) {
                    // Set session variables
                    Session::set('user_id', $user['id']);
                    Session::set('username', $user['username']);
                    Session::set('full_name', $user['full_name']);
                    Session::set('user_type', $user['user_type']);
                    Session::set('email', $user['email']);
                    
                    // Regenerate session ID for security
                    Session::regenerate();
                    
                    // Redirect based on user type
                    if ($user['user_type'] === 'admin') {
                        header('Location: ' . APP_URL . '/views/admin/dashboard.php');
                        exit();
                    } elseif ($user['user_type'] === 'company') {
                        header('Location: ' . APP_URL . '/views/dashboard/company.php');
                        exit();
                    } else {
                        header('Location: ' .  APP_URL . '/views/dashboard/jobseeker.php');
                        exit();
                    }
                } else {
                    $errors[] = 'Invalid email or password';
                }
            }
            
            Session::setFlash('errors', $errors);
            Session::setFlash('old', ['email' => $email]);
            header('Location: ' .  APP_URL . '/views/auth/login.php');
            exit();
        }
    }
    
    /**
     * Handle user logout
     */
    public function logout() {
        Session:: destroy();
        header('Location:  ' . APP_URL . '/index.php');
        exit();
    }
    
    /**
     * Handle forgot password
     */
    public function forgotPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = sanitize($_POST['email'] ?? '');
            
            $errors = [];
            
            if (! validateEmail($email)) {
                $errors[] = 'Invalid email address';
            }
            
            if (empty($errors)) {
                $user = $this->userModel->findByEmail($email);
                
                if ($user) {
                    $token = generateToken();
                    $this->userModel->setResetToken($email, $token);
                    
                    // In production, send email with reset link
                    // For now, we'll just show a success message
                    $resetLink = APP_URL . '/views/auth/password_reset.php?token=' .  $token;
                    
                    Session::setFlash('success', 'Password reset link has been sent to your email.  (Dev: ' . $resetLink . ')');
                    header('Location: ' . APP_URL . '/views/auth/login.php');
                    exit();
                } else {
                    // Don't reveal if email exists or not for security
                    Session::setFlash('success', 'If the email exists, a reset link will be sent.');
                    header('Location: ' . APP_URL . '/views/auth/login.php');
                    exit();
                }
            }
            
            Session::setFlash('errors', $errors);
            header('Location: ' .  APP_URL . '/views/auth/forgot-password.php');
            exit();
        }
    }
    
    /**
     * Handle password reset
     */
    public function resetPassword() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = sanitize($_POST['token'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';
            
            $errors = [];
            
            if (strlen($password) < PASSWORD_MIN_LENGTH) {
                $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH .  ' characters long';
            }
            
            if ($password !== $confirmPassword) {
                $errors[] = 'Passwords do not match';
            }
            
            if (empty($errors)) {
                if ($this->userModel->resetPassword($token, $password)) {
                    Session::setFlash('success', 'Password reset successful!  Please login.');
                    header('Location: ' . APP_URL .  '/views/auth/login.php');
                    exit();
                } else {
                    $errors[] = 'Invalid or expired reset token';
                }
            }
            
            Session::setFlash('errors', $errors);
            header('Location: ' . APP_URL . '/views/auth/password_reset.php?token=' . $token);
            exit();
        }
    }
}

// Handle requests
if (isset($_GET['action'])) {
    $controller = new AuthController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'register':
            $controller->register();
            break;
        case 'login': 
            $controller->login();
            break;
        case 'logout':
            $controller->logout();
            break;
        case 'forgot-password':
            $controller->forgotPassword();
            break;
        case 'reset-password':
            $controller->resetPassword();
            break;
        default:
            header('Location:  ' . APP_URL . '/index.php');
            exit();
    }
} else {
    header('Location:  ' . APP_URL . '/index.php');
    exit();
}
?>