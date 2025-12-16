<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

Session::start();

// Redirect if already logged in
if (Session::isLoggedIn()) {
    redirect(APP_URL . '/index.php');
}

$pageTitle = 'Create Your Account';
include_once __DIR__ . '/../layouts/header.php';
include_once __DIR__ . '/../layouts/navbar.php';

$errors = Session:: getFlash('errors', []);
$success = Session::getFlash('success');
$oldData = Session::getFlash('old', []);
?>

<style>
.register-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 60px 0;
}

.register-card {
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    border: none;
    overflow: hidden;
}

.register-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px 30px;
    text-align:  center;
}

.register-header h2 {
    font-weight: 700;
    margin-bottom: 10px;
    font-size:  2rem;
}

.register-header p {
    opacity: 0.9;
    margin:  0;
    font-size: 1.05rem;
}

.register-body {
    padding: 40px 50px;
    background: white;
}

.user-type-card {
    border: 2px solid #e0e0e0;
    border-radius: 15px;
    padding: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    height: 100%;
}

.user-type-card:hover {
    border-color: #667eea;
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
}

.user-type-card input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.user-type-card input[type="radio"]:checked + .card-content {
    color: #667eea;
}

.user-type-card input[type="radio"]:checked ~ .checkmark {
    display: block;
}

.user-type-card .card-icon {
    font-size: 3. 5rem;
    margin-bottom: 15px;
    color: #667eea;
    transition: all 0.3s ease;
}

.user-type-card:hover .card-icon {
    transform: scale(1.1);
}

.user-type-card.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
}

.checkmark {
    display: none;
    position: absolute;
    top: 15px;
    right: 15px;
    background: #667eea;
    color: white;
    width: 30px;
    height: 30px;
    border-radius:  50%;
    text-align: center;
    line-height: 30px;
    font-size: 16px;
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
}

.form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.btn-register {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 10px;
    padding: 14px 30px;
    font-weight: 600;
    font-size: 1.05rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-register:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.password-strength {
    height: 5px;
    border-radius: 3px;
    margin-top: 8px;
    background: #e0e0e0;
    overflow: hidden;
}

.password-strength-bar {
    height: 100%;
    width: 0%;
    transition: all 0.3s ease;
}

.strength-weak { background: #dc3545; width: 25%; }
.strength-fair { background: #ffc107; width: 50%; }
.strength-good { background: #28a745; width: 75%; }
. strength-strong { background: #17a2b8; width: 100%; }

.required-indicator {
    color: #dc3545;
    margin-left: 3px;
}

.feature-list {
    list-style: none;
    padding: 0;
    margin: 20px 0;
}

.feature-list li {
    padding: 8px 0;
    color: #666;
}

.feature-list li i {
    color: #667eea;
    margin-right: 10px;
}

.divider {
    display: flex;
    align-items: center;
    text-align: center;
    margin: 25px 0;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid #e0e0e0;
}

.divider span {
    padding: 0 15px;
    color: #999;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .register-body {
        padding: 30px 25px;
    }
    
    .register-header {
        padding: 30px 20px;
    }
    
    .register-header h2 {
        font-size: 1.5rem;
    }
}
</style>

<div class="register-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card register-card">
                    <!-- Header -->
                    <div class="register-header">
                        <h2><i class="fas fa-user-plus"></i> Create Your Account</h2>
                        <p>Join thousands of professionals finding their dream jobs</p>
                    </div>
                    
                    <!-- Body -->
                    <div class="register-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Please fix the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo e($success); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?php echo APP_URL; ?>/controllers/AuthController.php? action=register" method="POST" id="registerForm">
                            
                            <!-- Step 1: Choose Account Type -->
                            <div class="mb-4">
                                <h5 class="mb-3"><i class="fas fa-user-tag text-primary"></i> I am a<span class="required-indicator">*</span></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="user-type-card" id="jobseekerCard">
                                            <input type="radio" name="user_type" value="jobseeker" 
                                                   <?php echo ($oldData['user_type'] ??  '') === 'jobseeker' ? 'checked' : ''; ?> required>
                                            <div class="card-content text-center">
                                                <div class="card-icon">
                                                    <i class="fas fa-user-tie"></i>
                                                </div>
                                                <h5 class="mb-2">Job Seeker</h5>
                                                <p class="text-muted small mb-0">Looking for job opportunities</p>
                                            </div>
                                            <span class="checkmark"><i class="fas fa-check"></i></span>
                                        </label>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="user-type-card" id="companyCard">
                                            <input type="radio" name="user_type" value="company" 
                                                   <?php echo ($oldData['user_type'] ?? '') === 'company' ? 'checked' : ''; ?> required>
                                            <div class="card-content text-center">
                                                <div class="card-icon">
                                                    <i class="fas fa-building"></i>
                                                </div>
                                                <h5 class="mb-2">Employer</h5>
                                                <p class="text-muted small mb-0">Hiring talented professionals</p>
                                            </div>
                                            <span class="checkmark"><i class="fas fa-check"></i></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Step 2: Personal Information -->
                            <h5 class="mb-3 mt-4"><i class="fas fa-id-card text-primary"></i> Personal Information</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label">
                                        Full Name<span class="required-indicator">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" id="full_name" name="full_name" 
                                               value="<?php echo e($oldData['full_name'] ?? ''); ?>" 
                                               placeholder="John Doe" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="username" class="form-label">
                                        Username<span class="required-indicator">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-at"></i></span>
                                        <input type="text" class="form-control" id="username" name="username" 
                                               value="<?php echo e($oldData['username'] ?? ''); ?>" 
                                               placeholder="johndoe" required minlength="3">
                                    </div>
                                    <small class="text-muted">Minimum 3 characters, letters and numbers only</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        Email Address<span class="required-indicator">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo e($oldData['email'] ?? ''); ?>" 
                                               placeholder="john@example.com" required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                                        <input type="tel" class="form-control" id="phone" name="phone" 
                                               value="<?php echo e($oldData['phone'] ?? ''); ?>" 
                                               placeholder="+1 (555) 123-4567">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Step 3: Security -->
                            <h5 class="mb-3 mt-4"><i class="fas fa-lock text-primary"></i> Security</h5>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">
                                        Password<span class="required-indicator">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-key"></i></span>
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Enter strong password" required 
                                               minlength="<?php echo PASSWORD_MIN_LENGTH; ?>">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="password-strength" id="passwordStrength">
                                        <div class="password-strength-bar"></div>
                                    </div>
                                    <small class="text-muted" id="passwordHint">
                                        Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters
                                    </small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label">
                                        Confirm Password<span class="required-indicator">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="fas fa-check-circle"></i></span>
                                        <input type="password" class="form-control" id="confirm_password" 
                                               name="confirm_password" placeholder="Re-enter password" required>
                                        <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <small class="text-muted" id="matchHint"></small>
                                </div>
                            </div>
                            
                            <!-- Terms and Conditions -->
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> 
                                        and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary btn-register w-100 mb-3">
                                <i class="fas fa-user-plus me-2"></i> Create Account
                            </button>
                            
                            <div class="divider">
                                <span>Already have an account?</span>
                            </div>
                            
                            <div class="text-center">
                                <a href="<?php echo APP_URL; ?>/views/auth/login.php" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login Here
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Features -->
                <div class="row mt-4 text-white">
                    <div class="col-md-4 text-center mb-3">
                        <i class="fas fa-shield-alt fa-2x mb-2"></i>
                        <h6>Secure & Private</h6>
                        <p class="small">Your data is encrypted and protected</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <i class="fas fa-rocket fa-2x mb-2"></i>
                        <h6>Quick Setup</h6>
                        <p class="small">Get started in less than 2 minutes</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <h6>Join Community</h6>
                        <p class="small">Connect with thousands of professionals</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // User type card selection
    const userTypeCards = document.querySelectorAll('. user-type-card');
    const radioButtons = document.querySelectorAll('input[name="user_type"]');
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            userTypeCards.forEach(card => card.classList.remove('selected'));
            if (this.checked) {
                this.closest('.user-type-card').classList.add('selected');
            }
        });
        
        // Set initial state
        if (radio.checked) {
            radio.closest('.user-type-card').classList.add('selected');
        }
    });
    
    // Password visibility toggle
    const togglePassword = document. getElementById('togglePassword');
    const password = document.getElementById('password');
    
    togglePassword.addEventListener('click', function() {
        const type = password.type === 'password' ? 'text' : 'password';
        password.type = type;
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPassword = document.getElementById('confirm_password');
    
    toggleConfirmPassword.addEventListener('click', function() {
        const type = confirmPassword.type === 'password' ? 'text' : 'password';
        confirmPassword. type = type;
        this. innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });
    
    // Password strength meter
    password.addEventListener('input', function() {
        const value = this.value;
        const strengthBar = document.querySelector('.password-strength-bar');
        const hint = document.getElementById('passwordHint');
        let strength = 0;
        
        if (value.length >= 8) strength++;
        if (value.match(/[a-z]/)) strength++;
        if (value.match(/[A-Z]/)) strength++;
        if (value.match(/[0-9]/)) strength++;
        if (value.match(/[^a-zA-Z0-9]/)) strength++;
        
        strengthBar.className = 'password-strength-bar';
        
        if (strength === 0) {
            hint.textContent = 'Minimum <?php echo PASSWORD_MIN_LENGTH; ?> characters';
            hint.className = 'text-muted';
        } else if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
            hint.textContent = 'Weak password';
            hint.className = 'text-danger';
        } else if (strength === 3) {
            strengthBar.classList.add('strength-fair');
            hint.textContent = 'Fair password';
            hint.className = 'text-warning';
        } else if (strength === 4) {
            strengthBar.classList.add('strength-good');
            hint.textContent = 'Good password';
            hint.className = 'text-success';
        } else {
            strengthBar.classList.add('strength-strong');
            hint.textContent = 'Strong password! ';
            hint.className = 'text-info';
        }
    });
    
    // Password match validation
    confirmPassword.addEventListener('input', function() {
        const matchHint = document.getElementById('matchHint');
        if (this.value === '') {
            matchHint.textContent = '';
            return;
        }
        
        if (this.value === password.value) {
            matchHint.textContent = '✓ Passwords match';
            matchHint.className = 'text-success';
            this.setCustomValidity('');
        } else {
            matchHint. textContent = '✗ Passwords do not match';
            matchHint.className = 'text-danger';
            this.setCustomValidity('Passwords do not match');
        }
    });
    
    // Form validation
    const form = document.getElementById('registerForm');
    form.addEventListener('submit', function(e) {
        if (password.value !== confirmPassword.value) {
            e.preventDefault();
            confirmPassword.focus();
            alert('Passwords do not match! ');
        }
    });
    
    // Username validation (letters, numbers, underscore only)
    const username = document.getElementById('username');
    username.addEventListener('input', function() {
        this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '');
    });
});
</script>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>