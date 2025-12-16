<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

Session:: start();

// Redirect if already logged in
if (Session::isLoggedIn()) {
    $userType = Session::getUserType();
    if ($userType === 'admin') {
        redirect(APP_URL .  '/views/admin/dashboard.php');
    } elseif ($userType === 'company') {
        redirect(APP_URL .  '/views/dashboard/company.php');
    } else {
        redirect(APP_URL . '/views/dashboard/jobseeker.php');
    }
}

$pageTitle = 'Login to Your Account';
include_once __DIR__ . '/../layouts/header.php';
include_once __DIR__ . '/../layouts/navbar.php';

$errors = Session::getFlash('errors', []);
$success = Session::getFlash('success');
$oldData = Session:: getFlash('old', []);
?>

<style>
.login-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 60px 0;
}

.login-card {
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    border: none;
    overflow: hidden;
    background: white;
}

.login-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 50px 40px;
    text-align: center;
    position: relative;
}

.login-header::after {
    content: '';
    position: absolute;
    bottom:  -30px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 60px;
    background: white;
    border-radius: 50%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.login-header . icon {
    font-size: 3rem;
    margin-bottom:  15px;
    position: relative;
    z-index: 1;
}

.login-header h2 {
    font-weight: 700;
    margin-bottom: 10px;
    font-size: 2rem;
}

.login-header p {
    opacity: 0.9;
    margin:  0;
    font-size: 1.05rem;
}

.login-body {
    padding: 60px 50px 40px;
}

.form-control, .form-select {
    border-radius: 10px;
    padding: 12px 18px;
    border: 2px solid #e0e0e0;
    transition: all 0.3s ease;
    font-size: 0.95rem;
}

.form-control:focus, .form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
}

.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.input-group-text {
    border-radius: 10px 0 0 10px;
    border:  2px solid #e0e0e0;
    border-right: none;
    background: #f8f9fa;
    color: #667eea;
}

.input-group .form-control {
    border-left: none;
    border-radius: 0 10px 10px 0;
}

.input-group:focus-within .input-group-text {
    border-color: #667eea;
    background: #f0f3ff;
}

.btn-login {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 10px;
    padding: 14px 30px;
    font-weight: 600;
    font-size: 1. 05rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    color: white;
}

. btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-show-password {
    border: 2px solid #e0e0e0;
    border-left: none;
    border-radius: 0 10px 10px 0;
    background: #f8f9fa;
    color: #667eea;
    transition: all 0.3s ease;
}

.btn-show-password:hover {
    background: #f0f3ff;
    color: #667eea;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.form-check-label {
    color: #666;
    font-size: 0.9rem;
}

.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 25px 0;
}

.divider::before,
.divider::after {
    content:  '';
    flex: 1;
    border-bottom: 1px solid #e0e0e0;
}

.divider span {
    padding: 0 15px;
    color: #999;
    font-size: 0.9rem;
}

.link-primary {
    color: #667eea;
    text-decoration:  none;
    font-weight:  500;
    transition: all 0.3s ease;
}

.link-primary:hover {
    color: #764ba2;
    text-decoration: underline;
}

.alert {
    border-radius: 10px;
    border: none;
    padding: 15px 20px;
}

.alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
}

.alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    color: #721c24;
}


.feature-box {
    text-align: center;
    padding: 20px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    backdrop-filter: blur(10px);
    margin-bottom: 15px;
}

.feature-box i {
    font-size: 2rem;
    margin-bottom: 10px;
    display: block;
}

@media (max-width: 768px) {
    .login-body {
        padding: 40px 25px 30px;
    }
    
    .login-header {
        padding: 40px 25px;
    }
    
    .login-header h2 {
        font-size: 1.5rem;
    }
    
    .login-container {
        padding: 30px 0;
    }
}

.password-input-group {
    position: relative;
}

.loading-spinner {
    display: none;
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
}

.btn-login. loading .loading-spinner {
    display:  inline-block;
}
</style>

<div class="login-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row g-0">
                    <!-- Left Side - Login Form -->
                    <div class="col-lg-6">
                        <div class="card login-card h-100">
                            <!-- Header -->
                            <div class="login-header">
                                <div class="icon">
                                    <i class="fas fa-user-circle"></i>
                                </div>
                                <h2>Welcome Back!</h2>
                                <p>Login to access your account</p>
                            </div>
                            
                            <!-- Body -->
                            <div class="login-body">
                                <?php if ($success): ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <?php echo e($success); ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($errors)): ?>
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="fas fa-exclamation-circle me-2"></i>
                                        <strong>Login Failed!</strong>
                                        <ul class="mb-0 mt-2">
                                            <?php foreach ($errors as $error): ?>
                                                <li><?php echo e($error); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <form action="<?php echo APP_URL; ?>/controllers/AuthController.php?action=login" method="POST" id="loginForm">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope text-primary me-1"></i> Email Address
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-at"></i></span>
                                            <input type="email" class="form-control" id="email" name="email" 
                                                   value="<?php echo e($oldData['email'] ??  ''); ?>" 
                                                   placeholder="Enter your email" required autofocus>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="password" class="form-label">
                                            <i class="fas fa-lock text-primary me-1"></i> Password
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-key"></i></span>
                                            <input type="password" class="form-control" id="password" name="password" 
                                                   placeholder="Enter your password" required>
                                            <button class="btn btn-show-password" type="button" id="togglePassword">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                            <label class="form-check-label" for="remember">
                                                Remember me
                                            </label>
                                        </div>
                                        <a href="<?php echo APP_URL; ?>/views/auth/forgot-password.php" class="link-primary">
                                            Forgot Password?
                                        </a>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-login w-100 mb-3">
                                        <i class="fas fa-sign-in-alt me-2"></i> Login to Account
                                        <span class="loading-spinner">
                                            <i class="fas fa-spinner fa-spin"></i>
                                        </span>
                                    </button>
                                    
                                    <div class="divider">
                                        <span>Don't have an account?</span>
                                    </div>
                                    
                                    <div class="text-center">
                                        <a href="<?php echo APP_URL; ?>/views/auth/register.php" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-user-plus me-2"></i> Create New Account
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Side - Demo Credentials & Features -->
                    <div class="col-lg-6 d-none d-lg-block">
                        <div class="p-5 h-100 d-flex flex-column justify-content-center" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);">
                            
                            <!-- Features -->
                            <div class="text-white mb-4">
                                <h3 class="mb-4 fw-bold">Why Choose Us?</h3>
                                
                                <div class="feature-box">
                                    <i class="fas fa-briefcase"></i>
                                    <h6 class="mb-2">Thousands of Jobs</h6>
                                    <p class="small mb-0">Access opportunities from top companies</p>
                                </div>
                                
                                <div class="feature-box">
                                    <i class="fas fa-shield-alt"></i>
                                    <h6 class="mb-2">Secure & Private</h6>
                                    <p class="small mb-0">Your data is protected with encryption</p>
                                </div>
                                
                                <div class="feature-box">
                                    <i class="fas fa-chart-line"></i>
                                    <h6 class="mb-2">Career Growth</h6>
                                    <p class="small mb-0">Tools to advance your professional journey</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password visibility toggle
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
        const type = password. type === 'password' ? 'text' : 'password';
        password.type = type;
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Form submission with loading state
    const loginForm = document. getElementById('loginForm');
    const loginBtn = loginForm.querySelector('button[type="submit"]');
    
    loginForm.addEventListener('submit', function() {
        loginBtn.classList. add('loading');
        loginBtn.disabled = true;
    });
    
    // Auto-fill demo credentials
    window.useDemoCredentials = function(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
        
        // Add animation
        const emailInput = document.getElementById('email');
        const passwordInput = document. getElementById('password');
        
        emailInput.style.transition = 'all 0.3s ease';
        passwordInput. style.transition = 'all 0.3s ease';
        
        emailInput.style.background = '#f0f3ff';
        passwordInput.style.background = '#f0f3ff';
        
        setTimeout(() => {
            emailInput. style.background = '';
            passwordInput.style.background = '';
        }, 1000);
        
        // Optional: Auto-submit after credential fill
        // setTimeout(() => loginForm.submit(), 1500);
    };
    
    // Remember email functionality
    const emailInput = document.getElementById('email');
    const rememberCheckbox = document.getElementById('remember');
    
    // Load saved email if exists
    const savedEmail = localStorage. getItem('rememberedEmail');
    if (savedEmail) {
        emailInput. value = savedEmail;
        rememberCheckbox.checked = true;
    }
    
    // Save email on form submit if remember is checked
    loginForm.addEventListener('submit', function() {
        if (rememberCheckbox.checked) {
            localStorage.setItem('rememberedEmail', emailInput.value);
        } else {
            localStorage.removeItem('rememberedEmail');
        }
    });
});
</script>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>