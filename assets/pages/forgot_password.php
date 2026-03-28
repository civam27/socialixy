<div class="forgot-container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-sm-12">
                <div class="forgot-card bg-white rounded-4 shadow-xl p-4 p-md-5">
                    <?php
                    if(isset($_SESSION['forgot_code']) && !isset($_SESSION['auth_temp'])){
                        $action = 'verifycode';
                        $step = 2;
                    } elseif(isset($_SESSION['forgot_code']) && isset($_SESSION['auth_temp'])){
                        $action = 'changepassword';
                        $step = 3;
                    } else {
                        $action = 'forgotpassword';
                        $step = 1;
                    }
                    ?>
                    
                    <form method="post" action="assets/php/actions.php?<?=$action?>" id="forgotForm">
                        <!-- Header Section -->
                        <div class="text-center mb-4">
                            <div class="logo-wrapper mb-3">
                                <img class="logo-animation" src="assets/images/socialixy.png" alt="Socialixy" height="50">
                            </div>
                            
                            <?php if($step == 1): ?>
                                <div class="step-icon mb-3">
                                    <i class="fas fa-key fa-3x gradient-text"></i>
                                </div>
                                <h2 class="h4 fw-bold gradient-text mb-2">Forgot Password?</h2>
                                <p class="text-muted small">No worries! Enter your email and we'll send you a reset code.</p>
                            <?php elseif($step == 2): ?>
                                <div class="step-icon mb-3">
                                    <i class="fas fa-envelope-open-text fa-3x gradient-text"></i>
                                </div>
                                <h2 class="h4 fw-bold gradient-text mb-2">Verify Your Email</h2>
                                <p class="text-muted small">We've sent a 6-digit verification code to</p>
                                <p class="fw-bold text-primary"><?=$_SESSION['forgot_email']?></p>
                            <?php else: ?>
                                <div class="step-icon mb-3">
                                    <i class="fas fa-lock-open fa-3x gradient-text"></i>
                                </div>
                                <h2 class="h4 fw-bold gradient-text mb-2">Create New Password</h2>
                                <p class="text-muted small">Choose a strong password for your account</p>
                                <p class="small text-muted">Account: <strong><?=$_SESSION['forgot_email']?></strong></p>
                            <?php endif; ?>
                        </div>

                        <!-- Progress Steps -->
                        <div class="progress-steps mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="step <?=$step >= 1 ? 'active' : ''?> <?=$step > 1 ? 'completed' : ''?>">
                                    <div class="step-circle">1</div>
                                    <div class="step-label">Request</div>
                                </div>
                                <div class="step-line <?=$step >= 2 ? 'active' : ''?>"></div>
                                <div class="step <?=$step >= 2 ? 'active' : ''?> <?=$step > 2 ? 'completed' : ''?>">
                                    <div class="step-circle">2</div>
                                    <div class="step-label">Verify</div>
                                </div>
                                <div class="step-line <?=$step >= 3 ? 'active' : ''?>"></div>
                                <div class="step <?=$step >= 3 ? 'active' : ''?>">
                                    <div class="step-circle">3</div>
                                    <div class="step-label">Reset</div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 1: Request Reset Code -->
                        <?php if($step == 1): ?>
                            <div class="form-floating mb-3">
                                <input type="email" name="email" class="form-control form-control-lg rounded-3" 
                                       id="email" placeholder="Email address" required autocomplete="off">
                                <label for="email">
                                    <i class="fas fa-envelope me-2"></i>Email Address
                                </label>
                            </div>
                            <?=showError('email')?>
                            
                            <button class="btn btn-gradient-primary w-100 py-2" type="submit" id="sendCodeBtn">
                                <i class="fas fa-paper-plane me-2"></i>Send Verification Code
                            </button>
                            
                            <div class="info-box mt-3 p-3 rounded-3">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                <small class="text-muted">We'll send a 6-digit code to your email. Please check your inbox.</small>
                            </div>
                            
                        <?php endif; ?>

                        <!-- Step 2: Verify Code -->
                        <?php if($step == 2): ?>
                            <div class="code-input-container mb-3">
                                <div class="form-floating">
                                    <input type="text" name="code" class="form-control form-control-lg rounded-3 text-center" 
                                           id="code" placeholder="6-digit code" maxlength="6" autocomplete="off" required>
                                    <label for="code">
                                        <i class="fas fa-qrcode me-2"></i>Verification Code
                                    </label>
                                </div>
                                <div class="code-hint text-center mt-2">
                                    <small class="text-muted">Enter the 6-digit code sent to your email</small>
                                </div>
                            </div>
                            <?=showError('email_verify')?>
                            
                            <button class="btn btn-gradient-primary w-100 py-2" type="submit" id="verifyBtn">
                                <i class="fas fa-check-circle me-2"></i>Verify Code
                            </button>
                            
                            <div class="resend-code text-center mt-3">
                                <small class="text-muted">Didn't receive the code?</small>
                                <a href="?forgotpassword&newfp" class="text-decoration-none ms-1">
                                    <i class="fas fa-redo-alt me-1"></i>Resend Code
                                </a>
                            </div>
                            
                        <?php endif; ?>

                        <!-- Step 3: Change Password -->
                        <?php if($step == 3): ?>
                            <div class="form-floating mb-3">
                                <input type="password" name="password" class="form-control form-control-lg rounded-3" 
                                       id="newPassword" placeholder="New Password" required>
                                <label for="newPassword">
                                    <i class="fas fa-lock me-2"></i>New Password
                                </label>
                                <button type="button" class="btn btn-link password-toggle" 
                                        style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%);">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control form-control-lg rounded-3" 
                                       id="confirmPassword" placeholder="Confirm Password" required>
                                <label for="confirmPassword">
                                    <i class="fas fa-check-circle me-2"></i>Confirm Password
                                </label>
                            </div>
                            
                            <div class="password-strength mb-3" id="passwordStrength" style="display: none;">
                                <div class="strength-meter">
                                    <div class="strength-bar" id="strengthBar"></div>
                                </div>
                                <div class="strength-text" id="strengthText"></div>
                            </div>
                            
                            <div id="passwordMatchError" class="alert alert-danger small" style="display: none;">
                                <i class="fas fa-exclamation-circle me-1"></i>Passwords do not match
                            </div>
                            
                            <?=showError('password')?>
                            
                            <button class="btn btn-gradient-primary w-100 py-2" type="submit" id="resetBtn" disabled>
                                <i class="fas fa-save me-2"></i>Change Password
                            </button>
                            
                            <div class="password-hint mt-3 p-3 rounded-3">
                                <i class="fas fa-shield-alt me-2 text-primary"></i>
                                <small class="text-muted">
                                    Password must be at least 8 characters and include letters & numbers
                                </small>
                            </div>
                            
                        <?php endif; ?>

                        <!-- Back to Login Link -->
                        <div class="text-center mt-4">
                            <a href="?login" class="back-link">
                                <i class="fas fa-arrow-left me-2"></i>Back to Login
                            </a>
                        </div>
                        
                        <!-- Success Message for Resend -->
                        <?php if(isset($_GET['resended'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            Verification code has been resent to your email!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Container */
    .forgot-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
        min-height: 100vh;
    }
    
    /* Animated Background */
    .forgot-container::before {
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
    
    /* Forgot Card */
    .forgot-card {
        position: relative;
        z-index: 1;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.98);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: slideUp 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    }
    
    .forgot-card:hover {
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
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    
    /* Gradient Text */
    .gradient-text {
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Step Icon */
    .step-icon {
        animation: bounce 2s ease-in-out infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    
    /* Progress Steps */
    .progress-steps {
        padding: 0 1rem;
    }
    
    .step {
        text-align: center;
        flex: 1;
    }
    
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e5e7eb;
        color: #6c757d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 8px;
        transition: all 0.3s ease;
    }
    
    .step.active .step-circle {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
    }
    
    .step.completed .step-circle {
        background: #10b981;
        color: white;
    }
    
    .step.completed .step-circle::before {
        content: '\f00c';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 14px;
    }
    
    .step.completed .step-circle span {
        display: none;
    }
    
    .step-label {
        font-size: 0.7rem;
        color: #6c757d;
    }
    
    .step.active .step-label {
        color: #667eea;
        font-weight: 500;
    }
    
    .step-line {
        flex: 1;
        height: 2px;
        background: #e5e7eb;
        margin: 0 8px;
        position: relative;
        top: -15px;
    }
    
    .step-line.active {
        background: linear-gradient(90deg, #667eea, #764ba2);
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
    
    /* Code Input */
    .code-input-container input {
        text-align: center;
        letter-spacing: 4px;
        font-size: 1.5rem;
        font-weight: bold;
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
    
    /* Password Strength */
    .password-strength {
        animation: fadeIn 0.3s ease;
    }
    
    .strength-meter {
        height: 4px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 5px;
    }
    
    .strength-bar {
        width: 0%;
        height: 100%;
        transition: width 0.3s ease, background 0.3s ease;
    }
    
    .strength-text {
        font-size: 0.7rem;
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
    
    /* Info Box */
    .info-box {
        background: #f8f9ff;
        border-left: 3px solid #667eea;
    }
    
    /* Back Link */
    .back-link {
        color: #6c757d;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
    }
    
    .back-link:hover {
        color: #667eea;
        transform: translateX(-3px);
    }
    
    /* Alert */
    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        border: none;
        color: #155724;
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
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
        .forgot-card {
            margin: 1rem;
            padding: 1.5rem !important;
        }
        
        .step-circle {
            width: 32px;
            height: 32px;
            font-size: 0.9rem;
        }
        
        .step-label {
            font-size: 0.6rem;
        }
        
        .code-input-container input {
            font-size: 1.2rem;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    const passwordToggle = document.querySelector('.password-toggle');
    const newPasswordInput = document.getElementById('newPassword');
    
    if (passwordToggle && newPasswordInput) {
        passwordToggle.addEventListener('click', function() {
            const type = newPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            newPasswordInput.setAttribute('type', type);
            this.querySelector('i').classList.toggle('fa-eye');
            this.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }
    
    // Password strength meter
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const strengthDiv = document.getElementById('passwordStrength');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const resetBtn = document.getElementById('resetBtn');
    const matchError = document.getElementById('passwordMatchError');
    
    if (newPasswordInput && confirmPasswordInput && resetBtn) {
        // Password strength check
        newPasswordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }
            
            strengthDiv.style.display = 'block';
            
            let strength = 0;
            let message = '';
            let color = '';
            
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;
            
            switch(strength) {
                case 0:
                case 1:
                    message = 'Very Weak';
                    color = '#ef4444';
                    strengthBar.style.width = '20%';
                    break;
                case 2:
                    message = 'Weak';
                    color = '#f59e0b';
                    strengthBar.style.width = '40%';
                    break;
                case 3:
                    message = 'Fair';
                    color = '#fbbf24';
                    strengthBar.style.width = '60%';
                    break;
                case 4:
                    message = 'Good';
                    color = '#10b981';
                    strengthBar.style.width = '80%';
                    break;
                case 5:
                    message = 'Strong';
                    color = '#10b981';
                    strengthBar.style.width = '100%';
                    break;
            }
            
            strengthBar.style.backgroundColor = color;
            strengthText.textContent = message;
            strengthText.style.color = color;
            
            // Check password match
            validatePasswordMatch();
        });
        
        // Password match validation
        function validatePasswordMatch() {
            const password = newPasswordInput.value;
            const confirm = confirmPasswordInput.value;
            
            if (confirm.length > 0) {
                if (password !== confirm) {
                    matchError.style.display = 'block';
                    resetBtn.disabled = true;
                    return false;
                } else {
                    matchError.style.display = 'none';
                    if (password.length >= 6) {
                        resetBtn.disabled = false;
                    } else {
                        resetBtn.disabled = true;
                    }
                    return true;
                }
            } else {
                matchError.style.display = 'none';
                if (password.length >= 6) {
                    resetBtn.disabled = false;
                } else {
                    resetBtn.disabled = true;
                }
                return false;
            }
        }
        
        confirmPasswordInput.addEventListener('input', validatePasswordMatch);
    }
    
    // Code input auto-format
    const codeInput = document.getElementById('code');
    if (codeInput) {
        codeInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });
    }
    
    // Form submission loading state
    const forgotForm = document.getElementById('forgotForm');
    const sendCodeBtn = document.getElementById('sendCodeBtn');
    const verifyBtn = document.getElementById('verifyBtn');
    const resetPasswordBtn = document.getElementById('resetBtn');
    
    if (forgotForm) {
        forgotForm.addEventListener('submit', function(e) {
            if (sendCodeBtn) {
                sendCodeBtn.classList.add('btn-loading');
                sendCodeBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            }
            if (verifyBtn) {
                verifyBtn.classList.add('btn-loading');
                verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verifying...';
            }
            if (resetPasswordBtn && !resetPasswordBtn.disabled) {
                resetPasswordBtn.classList.add('btn-loading');
                resetPasswordBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Resetting...';
            }
        });
    }
    
    // Auto-dismiss alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});
</script>