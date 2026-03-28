<div class="login-container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-12 col-md-6 col-lg-5">
                <div class="login-card bg-white rounded-4 shadow-xl p-4 p-md-5">
                    <!-- Success Message for New Users -->
                    <?php if(isset($_GET['newuser'])): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle fa-lg"></i>
                            <div>
                                <strong>Account created successfully!</strong><br>
                                <small>Please sign in to continue</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(isset($_GET['reseted'])): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-key fa-lg"></i>
                            <div>
                                <strong>Password changed successfully!</strong><br>
                                <small>Please login with your new password</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <form method="post" action="assets/php/actions.php?login" id="loginForm">
                        <div class="text-center mb-4">
                            <div class="logo-wrapper mb-3">
                                <img class="logo-animation" src="assets/images/socialixy.png" alt="Socialixy" height="50">
                            </div>
                            <h2 class="h4 fw-bold gradient-text mb-2">Welcome Back</h2>
                            <p class="text-muted small">Sign in to continue to your account</p>
                        </div>

                        <!-- Username/Email Field -->
                        <div class="form-floating mb-3">
                            <input type="text" name="username_email" 
                                   value="<?=showFormData('username_email')?>" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="usernameEmail" 
                                   placeholder="username/email"
                                   autocomplete="username"
                                   required>
                            <label for="usernameEmail">
                                <i class="fas fa-envelope me-2"></i>Username or Email
                            </label>
                        </div>
                        <?=showError('username_email')?>
                        
                        <!-- Password Field -->
                        <div class="form-floating mb-2">
                            <input type="password" name="password" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="password" 
                                   placeholder="Password"
                                   autocomplete="current-password"
                                   required>
                            <label for="password">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <button type="button" class="btn btn-link password-toggle" 
                                    style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%);">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <?=showError('password')?>
                        <?=showError('checkuser')?>

                        <!-- Remember Me & Forgot Password -->
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small" for="remember">
                                    Remember me
                                </label>
                            </div>
                            <a href="?forgotpassword&newfp" class="text-decoration-none small">
                                <i class="fas fa-key me-1"></i>Forgot Password?
                            </a>
                        </div>

                        <!-- Login Button -->
                        <button class="btn btn-gradient-primary w-100 py-2 mb-3" type="submit" id="loginBtn">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </button>
                        
                        <!-- Sign Up Link -->
                        <div class="text-center">
                            <span class="text-muted small">Don't have an account?</span>
                            <a href="?signup" class="text-decoration-none fw-bold ms-1">
                                Create New Account <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                        
                        <!-- Divider -->
                        <div class="position-relative my-4">
                            <hr>
                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">
                                Or
                            </span>
                        </div>
                        
                        <!-- Demo Credentials (Optional - Remove in production) -->
                        <div class="demo-credentials text-center">
                            <small class="text-muted d-block mb-2">
                                <i class="fas fa-info-circle me-1"></i>Demo Credentials
                            </small>
                            <div class="d-flex justify-content-center gap-3">
                                <button type="button" class="btn btn-sm btn-outline-secondary demo-fill" data-email="demo@socialixy.com" data-password="demo123">
                                    <i class="fas fa-user me-1"></i>Demo User
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary demo-fill" data-email="test@socialixy.com" data-password="test123">
                                    <i class="fas fa-vial me-1"></i>Test Account
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Login Container */
    .login-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }
    
    /* Animated Background */
    .login-container::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotateBg 30s linear infinite;
    }
    
    @keyframes rotateBg {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    /* Login Card */
    .login-card {
        position: relative;
        z-index: 1;
        backdrop-filter: blur(10px);
        animation: slideUp 0.5s cubic-bezier(0.23, 1, 0.32, 1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 30px 50px rgba(0, 0, 0, 0.2) !important;
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Logo Animation */
    .logo-wrapper {
        animation: float 3s ease-in-out infinite;
    }
    
    .logo-animation {
        transition: transform 0.3s ease;
    }
    
    .logo-wrapper:hover .logo-animation {
        transform: scale(1.05);
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-5px);
        }
    }
    
    /* Gradient Text */
    .gradient-text {
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Form Floating Labels */
    .form-floating > .form-control {
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }
    
    .form-floating > .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-floating > .form-control:focus + label {
        color: #667eea;
    }
    
    .form-floating > label i {
        opacity: 0.6;
        transition: opacity 0.3s ease;
    }
    
    .form-floating > .form-control:focus + label i {
        opacity: 1;
    }
    
    /* Gradient Button */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-gradient-primary::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }
    
    .btn-gradient-primary:hover::before {
        width: 300px;
        height: 300px;
    }
    
    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-gradient-primary:active {
        transform: translateY(0);
    }
    
    /* Password Toggle */
    .password-toggle {
        z-index: 10;
        color: #9ca3af;
        transition: color 0.3s ease;
    }
    
    .password-toggle:hover {
        color: #667eea;
    }
    
    /* Checkbox Styling */
    .form-check-input {
        cursor: pointer;
        border-color: #d1d5db;
        transition: all 0.2s ease;
    }
    
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    /* Demo Credentials */
    .demo-credentials {
        animation: fadeIn 0.5s ease 0.3s both;
    }
    
    .demo-fill {
        font-size: 0.75rem;
        transition: all 0.2s ease;
    }
    
    .demo-fill:hover {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-color: transparent;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Alert Styling */
    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        border: none;
        color: #155724;
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Error Styling */
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da, #f5c6cb);
        border: none;
        color: #721c24;
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
    }
    
    /* Loading State */
    .btn-loading {
        position: relative;
        pointer-events: none;
        opacity: 0.7;
    }
    
    .btn-loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        right: 20px;
        margin-top: -10px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .login-card {
            margin: 1rem;
            padding: 1.5rem !important;
        }
        
        .demo-credentials .d-flex {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .demo-fill {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password visibility toggle
    const passwordToggle = document.querySelector('.password-toggle');
    const passwordInput = document.querySelector('#password');
    
    if (passwordToggle && passwordInput) {
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }
    
    // Demo credentials filler
    const demoButtons = document.querySelectorAll('.demo-fill');
    const usernameEmailInput = document.querySelector('#usernameEmail');
    const passwordField = document.querySelector('#password');
    
    demoButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const email = this.getAttribute('data-email');
            const password = this.getAttribute('data-password');
            
            if (usernameEmailInput) usernameEmailInput.value = email;
            if (passwordField) passwordField.value = password;
            
            // Highlight the filled fields
            usernameEmailInput.style.transition = 'all 0.3s ease';
            passwordField.style.transition = 'all 0.3s ease';
            usernameEmailInput.style.backgroundColor = '#f0f3ff';
            passwordField.style.backgroundColor = '#f0f3ff';
            
            setTimeout(() => {
                usernameEmailInput.style.backgroundColor = '';
                passwordField.style.backgroundColor = '';
            }, 1000);
        });
    });
    
    // Form submission loading state
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    
    if (loginForm && loginBtn) {
        loginForm.addEventListener('submit', function() {
            loginBtn.classList.add('btn-loading');
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Signing in...';
        });
    }
    
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
    
    // Enter key submission
    const inputs = document.querySelectorAll('#usernameEmail, #password');
    inputs.forEach(input => {
        input.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                loginForm.submit();
            }
        });
    });
    
    // Add floating label animation on page load
    if (usernameEmailInput && usernameEmailInput.value) {
        usernameEmailInput.classList.add('filled');
    }
    if (passwordField && passwordField.value) {
        passwordField.classList.add('filled');
    }
});
</script>