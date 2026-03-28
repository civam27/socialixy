<div class="signup-container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-sm-12">
                <div class="signup-card bg-white rounded-4 shadow-xl p-4 p-md-5">
                    <form method="post" action="assets/php/actions.php?signup" id="signupForm">
                        <!-- Logo Section -->
                        <div class="text-center mb-4">
                            <div class="logo-wrapper mb-3">
                                <img class="logo-animation" src="assets/images/socialixy.png" alt="Socialixy" height="50">
                            </div>
                            <h2 class="h4 fw-bold gradient-text mb-2">Join Socialixy</h2>
                            <p class="text-muted small">Create your account to start connecting</p>
                        </div>

                        <!-- Name Fields Row -->
                        <div class="row g-3 mb-2">
                            <div class="col-6">
                                <div class="form-floating">
                                    <input type="text" name="first_name" value="<?=showFormData('first_name')?>" 
                                           class="form-control form-control-lg rounded-3" 
                                           id="firstName" placeholder="First name" required>
                                    <label for="firstName">
                                        <i class="fas fa-user me-2"></i>First name
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-floating">
                                    <input type="text" name="last_name" value="<?=showFormData('last_name')?>" 
                                           class="form-control form-control-lg rounded-3" 
                                           id="lastName" placeholder="Last name" required>
                                    <label for="lastName">
                                        <i class="fas fa-user me-2"></i>Last name
                                    </label>
                                </div>
                            </div>
                        </div>
                        <?=showError('first_name')?>
                        <?=showError('last_name')?>

                        <!-- Gender Section -->
                        <div class="gender-group d-flex gap-3 my-3 p-2 rounded-3">
                            <div class="form-check flex-grow-1 text-center">
                                <input class="form-check-input" type="radio" name="gender" id="genderMale"
                                    value="1" <?=isset($_SESSION['formdata'])?'':'checked'?><?=showFormData('gender')==1?'checked':''?>>
                                <label class="form-check-label" for="genderMale">
                                    <i class="fas fa-mars text-primary me-1"></i>Male
                                </label>
                            </div>
                            <div class="form-check flex-grow-1 text-center">
                                <input class="form-check-input" type="radio" name="gender" id="genderFemale"
                                    value="2" <?=showFormData('gender')==2?'checked':''?>>
                                <label class="form-check-label" for="genderFemale">
                                    <i class="fas fa-venus text-danger me-1"></i>Female
                                </label>
                            </div>
                            <div class="form-check flex-grow-1 text-center">
                                <input class="form-check-input" type="radio" name="gender" id="genderOther"
                                    value="0" <?=showFormData('gender')==0?'checked':''?>>
                                <label class="form-check-label" for="genderOther">
                                    <i class="fas fa-genderless text-secondary me-1"></i>Other
                                </label>
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div class="form-floating mb-2">
                            <input type="email" name="email" value="<?=showFormData('email')?>" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="email" placeholder="Email address" required>
                            <label for="email">
                                <i class="fas fa-envelope me-2"></i>Email address
                            </label>
                        </div>
                        <?=showError('email')?>

                        <!-- Username Field -->
                        <div class="form-floating mb-2">
                            <input type="text" name="username" value="<?=showFormData('username')?>" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="username" placeholder="Username" required>
                            <label for="username">
                                <i class="fas fa-at me-2"></i>Username
                            </label>
                            <div class="username-feedback small mt-1" id="usernameFeedback"></div>
                        </div>
                        <?=showError('username')?>

                        <!-- Password Field with Strength Meter -->
                        <div class="form-floating mb-2">
                            <input type="password" name="password" class="form-control form-control-lg rounded-3" 
                                   id="password" placeholder="Password" required>
                            <label for="password">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <button type="button" class="btn btn-link password-toggle" 
                                    style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); z-index: 10;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength mb-2" id="passwordStrength" style="display: none;">
                            <div class="strength-meter">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-1">
                                <small class="strength-text" id="strengthText"></small>
                                <small class="text-muted" id="strengthHint">Use 8+ chars with letters & numbers</small>
                            </div>
                        </div>
                        <?=showError('password')?>

                        <!-- Submit Button -->
                        <div class="mt-4">
                            <button class="btn btn-gradient-primary w-100 py-2" type="submit" id="signupBtn">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center mt-3">
                            <span class="text-muted small">Already have an account?</span>
                            <a href="?login" class="text-decoration-none fw-bold ms-1">
                                Sign In <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>

                        <!-- Terms & Privacy -->
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                By signing up, you agree to our 
                                <a href="?terms" class="text-decoration-none">Terms of Service</a> and 
                                <a href="?privacy" class="text-decoration-none">Privacy Policy</a>
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Container */
    .signup-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
        min-height: 100vh;
    }
    
    /* Animated Background */
    .signup-container::before {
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
    
    /* Signup Card */
    .signup-card {
        position: relative;
        z-index: 1;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.98);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: slideUp 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    }
    
    .signup-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2) !important;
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
    
    /* Form Fields */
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
    
    /* Gender Group */
    .gender-group {
        background: #f8f9fa;
        transition: all 0.3s ease;
    }
    
    .gender-group:hover {
        background: #f0f3ff;
    }
    
    .form-check-input {
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }
    
    .form-check-label {
        cursor: pointer;
        transition: color 0.2s ease;
    }
    
    .form-check:hover .form-check-label {
        color: #667eea;
    }
    
    /* Password Strength Meter */
    .password-strength {
        animation: fadeIn 0.3s ease;
    }
    
    .strength-meter {
        height: 4px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .strength-bar {
        width: 0%;
        height: 100%;
        transition: width 0.3s ease, background 0.3s ease;
        border-radius: 4px;
    }
    
    .strength-text {
        font-size: 0.7rem;
        font-weight: 500;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Password Toggle */
    .password-toggle {
        z-index: 10;
        color: #9ca3af;
        transition: color 0.3s ease;
        background: transparent;
        border: none;
    }
    
    .password-toggle:hover {
        color: #667eea;
    }
    
    /* Gradient Button */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        font-size: 1rem;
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
    
    /* Error Messages */
    .alert-danger {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border: none;
        color: #991b1b;
        font-size: 0.8rem;
        padding: 0.4rem 1rem;
        border-radius: 8px;
        margin-top: 0.25rem;
        margin-bottom: 0;
        animation: shake 0.3s ease;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(5px); }
        75% { transform: translateX(-5px); }
    }
    
    /* Username Feedback */
    .username-feedback {
        font-size: 0.7rem;
        min-height: 18px;
    }
    
    .username-available {
        color: #10b981;
    }
    
    .username-taken {
        color: #ef4444;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .signup-card {
            margin: 1rem;
            padding: 1.5rem !important;
        }
        
        .gender-group {
            flex-direction: column;
            gap: 0.5rem !important;
        }
        
        .form-check {
            text-align: left !important;
            padding-left: 2rem;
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
    
    // Password strength meter
    const strengthDiv = document.getElementById('passwordStrength');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const strengthHint = document.getElementById('strengthHint');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }
            
            strengthDiv.style.display = 'block';
            
            let strength = 0;
            let message = '';
            let color = '';
            
            // Length check
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            
            // Complexity checks
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            switch(strength) {
                case 0:
                case 1:
                    message = 'Very Weak';
                    color = '#ef4444';
                    strengthBar.style.width = '20%';
                    strengthHint.innerHTML = 'Add more characters for better security';
                    break;
                case 2:
                    message = 'Weak';
                    color = '#f59e0b';
                    strengthBar.style.width = '40%';
                    strengthHint.innerHTML = 'Mix letters and numbers';
                    break;
                case 3:
                    message = 'Fair';
                    color = '#fbbf24';
                    strengthBar.style.width = '60%';
                    strengthHint.innerHTML = 'Add uppercase letters';
                    break;
                case 4:
                    message = 'Good';
                    color = '#10b981';
                    strengthBar.style.width = '80%';
                    strengthHint.innerHTML = 'Add special characters';
                    break;
                case 5:
                    message = 'Strong';
                    color = '#10b981';
                    strengthBar.style.width = '100%';
                    strengthHint.innerHTML = 'Great password!';
                    break;
            }
            
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = message;
            strengthText.style.color = color;
        });
    }
    
    // Form submission loading state
    const signupForm = document.getElementById('signupForm');
    const signupBtn = document.getElementById('signupBtn');
    
    if (signupForm && signupBtn) {
        signupForm.addEventListener('submit', function() {
            signupBtn.classList.add('btn-loading');
            signupBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating account...';
        });
    }
    
    // Username availability check (optional)
    const usernameInput = document.getElementById('username');
    const usernameFeedback = document.getElementById('usernameFeedback');
    let usernameTimeout;
    
    if (usernameInput && usernameFeedback) {
        usernameInput.addEventListener('input', function() {
            clearTimeout(usernameTimeout);
            const username = this.value;
            
            if (username.length >= 3) {
                usernameFeedback.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking availability...';
                usernameFeedback.style.color = '#6c757d';
                
                usernameTimeout = setTimeout(() => {
                    // Simulate AJAX check - replace with actual endpoint
                    // This is a placeholder. Implement your own username check
                    setTimeout(() => {
                        if (username === 'admin' || username === 'test') {
                            usernameFeedback.innerHTML = '<i class="fas fa-times-circle"></i> Username not available';
                            usernameFeedback.style.color = '#ef4444';
                        } else {
                            usernameFeedback.innerHTML = '<i class="fas fa-check-circle"></i> Username available';
                            usernameFeedback.style.color = '#10b981';
                        }
                    }, 500);
                }, 500);
            } else if (username.length > 0 && username.length < 3) {
                usernameFeedback.innerHTML = '<i class="fas fa-info-circle"></i> Username must be at least 3 characters';
                usernameFeedback.style.color = '#f59e0b';
            } else {
                usernameFeedback.innerHTML = '';
            }
        });
    }
    
    // Auto-dismiss error messages after 5 seconds
    const errorMessages = document.querySelectorAll('.alert-danger');
    errorMessages.forEach(error => {
        setTimeout(() => {
            error.style.opacity = '0';
            setTimeout(() => {
                if (error.style.opacity === '0') {
                    error.style.display = 'none';
                }
            }, 300);
        }, 5000);
    });
    
    // Add focus effect to inputs
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.01)';
        });
        input.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    });
});
</script>