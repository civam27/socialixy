<?php
global $user;
?>
<div class="verify-container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="verify-card bg-white rounded-4 shadow-xl p-4 p-md-5">
                    <form method="post" action="assets/php/actions.php?verify_email" id="verifyForm">
                        <!-- Header Section -->
                        <div class="text-center mb-4">
                            <div class="logo-wrapper mb-3">
                                <img class="logo-animation" src="assets/images/socialixy.png" alt="Socialixy" height="50">
                            </div>
                            
                            <div class="email-icon mb-3">
                                <i class="fas fa-envelope-open-text fa-4x gradient-text"></i>
                            </div>
                            
                            <h2 class="h4 fw-bold gradient-text mb-2">Verify Your Email</h2>
                            <p class="text-muted small">We've sent a verification code to</p>
                            <p class="fw-bold text-primary bg-light d-inline-block px-3 py-1 rounded-pill">
                                <i class="fas fa-envelope me-2"></i><?=htmlspecialchars($user['email'])?>
                            </p>
                        </div>

                        <!-- Info Box -->
                        <div class="info-box p-3 rounded-3 mb-4">
                            <div class="d-flex">
                                <i class="fas fa-info-circle fa-lg text-primary me-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">
                                        Please check your email inbox and enter the 6-digit verification code.
                                    </small>
                                    <small class="text-muted">
                                        If you don't see the email, check your spam folder.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Code Input Field -->
                        <div class="code-input-container mb-4">
                            <div class="form-floating">
                                <input type="text" name="code" class="form-control form-control-lg rounded-3 text-center" 
                                       id="verificationCode" placeholder="6-digit code" maxlength="6" 
                                       autocomplete="off" required>
                                <label for="verificationCode">
                                    <i class="fas fa-qrcode me-2"></i>Verification Code
                                </label>
                            </div>
                            <div class="code-hint text-center mt-2">
                                <small class="text-muted">Enter the 6-digit code sent to your email</small>
                            </div>
                        </div>

                        <!-- Success Message for Resend -->
                        <?php if(isset($_GET['resended'])): ?>
                        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            Verification code has been resent successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <!-- Error Messages -->
                        <?=showError('email_verify')?>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-3 mt-4">
                            <button class="btn btn-gradient-primary flex-grow-1 py-2" type="submit" id="verifyBtn">
                                <i class="fas fa-check-circle me-2"></i>Verify Email
                            </button>
                            <a href="assets/php/actions.php?resend_code" class="btn btn-outline-secondary py-2 px-4" id="resendBtn">
                                <i class="fas fa-redo-alt me-2"></i>Resend
                            </a>
                        </div>

                        <!-- Divider -->
                        <div class="position-relative my-4">
                            <hr>
                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted small">
                                Or
                            </span>
                        </div>

                        <!-- Logout Link -->
                        <div class="text-center">
                            <a href="assets/php/actions.php?logout" class="logout-link">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout & Try Different Account
                            </a>
                        </div>
                        
                        <!-- Help Text -->
                        <div class="text-center mt-4">
                            <small class="text-muted">
                                <i class="fas fa-question-circle me-1"></i>
                                Need help? <a href="?contact" class="text-decoration-none">Contact Support</a>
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
    .verify-container {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
        min-height: 100vh;
    }
    
    /* Animated Background */
    .verify-container::before {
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
    
    /* Verify Card */
    .verify-card {
        position: relative;
        z-index: 1;
        backdrop-filter: blur(10px);
        background: rgba(255, 255, 255, 0.98);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: slideUp 0.5s cubic-bezier(0.23, 1, 0.32, 1);
    }
    
    .verify-card:hover {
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
    
    /* Email Icon Animation */
    .email-icon {
        animation: bounce 2s ease-in-out infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }
    
    /* Info Box */
    .info-box {
        background: linear-gradient(135deg, #f8f9ff, #f0f3ff);
        border-left: 3px solid #667eea;
    }
    
    /* Code Input */
    .code-input-container input {
        text-align: center;
        letter-spacing: 4px;
        font-size: 1.5rem;
        font-weight: bold;
        font-family: 'Courier New', monospace;
    }
    
    .code-input-container input:focus {
        letter-spacing: 4px;
    }
    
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
    
    /* Outline Button */
    .btn-outline-secondary {
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .btn-outline-secondary:hover {
        background: #f8f9ff;
        border-color: #667eea;
        transform: translateY(-2px);
    }
    
    /* Logout Link */
    .logout-link {
        color: #6c757d;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        font-size: 0.9rem;
    }
    
    .logout-link:hover {
        color: #dc3545;
        transform: translateX(-3px);
    }
    
    /* Alert Styles */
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
    
    /* Error Styles */
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da, #f5c6cb);
        border: none;
        color: #721c24;
        font-size: 0.85rem;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        margin-top: 0.5rem;
        animation: shake 0.3s ease;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(5px); }
        75% { transform: translateX(-5px); }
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
    
    /* Countdown Timer */
    .countdown-timer {
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .countdown-timer.countdown-active {
        color: #f59e0b;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .verify-card {
            margin: 1rem;
            padding: 1.5rem !important;
        }
        
        .code-input-container input {
            font-size: 1.2rem;
            letter-spacing: 2px;
        }
        
        .d-flex.gap-3 {
            flex-direction: column;
            gap: 0.75rem !important;
        }
        
        .btn-outline-secondary {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Code input auto-format (only numbers, max 6 digits)
    const codeInput = document.getElementById('verificationCode');
    if (codeInput) {
        codeInput.addEventListener('input', function(e) {
            // Allow only numbers
            this.value = this.value.replace(/[^0-9]/g, '');
            // Limit to 6 digits
            if (this.value.length > 6) {
                this.value = this.value.slice(0, 6);
            }
            
            // Auto-submit when 6 digits are entered
            if (this.value.length === 6) {
                const form = document.getElementById('verifyForm');
                const verifyBtn = document.getElementById('verifyBtn');
                if (form && verifyBtn) {
                    verifyBtn.click();
                }
            }
        });
        
        // Add visual feedback for code input
        codeInput.addEventListener('keyup', function() {
            if (this.value.length === 6) {
                this.style.borderColor = '#10b981';
                this.style.boxShadow = '0 0 0 3px rgba(16, 185, 129, 0.1)';
            } else {
                this.style.borderColor = '#e5e7eb';
                this.style.boxShadow = 'none';
            }
        });
    }
    
    // Form submission loading state
    const verifyForm = document.getElementById('verifyForm');
    const verifyBtn = document.getElementById('verifyBtn');
    const resendBtn = document.getElementById('resendBtn');
    
    if (verifyForm && verifyBtn) {
        verifyForm.addEventListener('submit', function(e) {
            verifyBtn.classList.add('btn-loading');
            verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Verifying...';
        });
    }
    
    // Resend button with cooldown timer
    if (resendBtn) {
        let canResend = true;
        let cooldownTime = 60; // 60 seconds cooldown
        
        // Check if cooldown is active from previous resend
        const lastResend = localStorage.getItem('lastResendTime');
        if (lastResend) {
            const timeDiff = Math.floor((Date.now() - parseInt(lastResend)) / 1000);
            if (timeDiff < cooldownTime) {
                canResend = false;
                startCooldown(cooldownTime - timeDiff);
            }
        }
        
        resendBtn.addEventListener('click', function(e) {
            if (!canResend) {
                e.preventDefault();
                alert('Please wait before requesting another code.');
                return;
            }
            
            // Add loading state
            resendBtn.classList.add('btn-loading');
            resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
            
            // Store the resend time
            localStorage.setItem('lastResendTime', Date.now().toString());
            canResend = false;
            startCooldown(cooldownTime);
        });
        
        function startCooldown(seconds) {
            const originalText = resendBtn.innerHTML;
            let timeLeft = seconds;
            
            const timer = setInterval(() => {
                if (timeLeft <= 0) {
                    clearInterval(timer);
                    canResend = true;
                    resendBtn.classList.remove('btn-loading');
                    resendBtn.innerHTML = '<i class="fas fa-redo-alt me-2"></i>Resend';
                    resendBtn.disabled = false;
                } else {
                    resendBtn.innerHTML = `<i class="fas fa-hourglass-half me-2"></i>Resend (${timeLeft}s)`;
                    resendBtn.disabled = true;
                    timeLeft--;
                }
            }, 1000);
        }
    }
    
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.style.opacity === '0') {
                    alert.remove();
                }
            }, 300);
        }, 5000);
    });
    
    // Add focus effect to code input
    if (codeInput) {
        codeInput.addEventListener('focus', function() {
            this.parentElement.style.transform = 'scale(1.01)';
        });
        
        codeInput.addEventListener('blur', function() {
            this.parentElement.style.transform = 'scale(1)';
        });
    }
    
    // Paste event handler for code input
    if (codeInput) {
        codeInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const numbersOnly = pastedText.replace(/[^0-9]/g, '').slice(0, 6);
            this.value = numbersOnly;
            
            // Trigger input event
            const inputEvent = new Event('input', { bubbles: true });
            this.dispatchEvent(inputEvent);
        });
    }
    
    // Auto-select code on click for easy copying
    if (codeInput) {
        codeInput.addEventListener('click', function() {
            this.select();
        });
    }
});
</script>