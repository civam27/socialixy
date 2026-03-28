<?php global $user;?>
<div class="container col-md-9 col-sm-12 py-4">
    <div class="edit-profile-card bg-white rounded-4 shadow-lg overflow-hidden" data-aos="fade-up">
        <!-- Card Header with Gradient -->
        <div class="card-header-custom bg-gradient-primary p-4 text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon">
                    <i class="fas fa-user-edit fa-2x"></i>
                </div>
                <div>
                    <h1 class="h3 mb-0 fw-bold">Edit Profile</h1>
                    <p class="mb-0 opacity-75">Update your personal information</p>
                </div>
            </div>
        </div>
        
        <form method="post" action="assets/php/actions.php?updateprofile" enctype="multipart/form-data" id="editProfileForm">
            <div class="p-4">
                <!-- Success Message -->
                <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle fa-lg"></i>
                        <div>
                            <strong>Success!</strong> Your profile has been updated successfully.
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Profile Picture Section -->
                <div class="profile-picture-section text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <div class="avatar-wrapper">
                            <img src="assets/images/profile/<?=$user['profile_pic']?>" 
                                 class="profile-avatar rounded-circle shadow-lg" 
                                 id="profilePreview"
                                 alt="Profile Picture">
                            <div class="avatar-overlay" onclick="document.getElementById('profileImageInput').click()">
                                <i class="fas fa-camera fa-2x"></i>
                                <span class="d-block small mt-1">Change Photo</span>
                            </div>
                        </div>
                    </div>
                    <input class="d-none" type="file" name="profile_pic" id="profileImageInput" accept="image/*">
                    <p class="text-muted small mt-2">
                        <i class="fas fa-info-circle me-1"></i> Click on the image to change your profile picture
                    </p>
                    <?=showError('profile_pic')?>
                </div>
                
                <!-- Form Fields -->
                <div class="row g-3">
                    <!-- First Name & Last Name Row -->
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" name="first_name" value="<?=htmlspecialchars($user['first_name'])?>" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="firstName" placeholder="First Name" required>
                            <label for="firstName">
                                <i class="fas fa-user me-2"></i>First Name
                            </label>
                        </div>
                        <?=showError('first_name')?>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-floating">
                            <input type="text" name="last_name" value="<?=htmlspecialchars($user['last_name'])?>" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="lastName" placeholder="Last Name" required>
                            <label for="lastName">
                                <i class="fas fa-user me-2"></i>Last Name
                            </label>
                        </div>
                        <?=showError('last_name')?>
                    </div>
                    
                    <!-- Gender Section (Disabled) -->
                    <div class="col-12">
                        <label class="form-label fw-semibold mb-2">
                            <i class="fas fa-venus-mars me-2 text-primary"></i>Gender
                        </label>
                        <div class="d-flex gap-4 p-3 bg-light rounded-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="genderMale" 
                                       value="1" <?=$user['gender']==1?'checked':''?> disabled>
                                <label class="form-check-label" for="genderMale">
                                    <i class="fas fa-mars text-primary me-1"></i>Male
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="genderFemale" 
                                       value="2" <?=$user['gender']==2?'checked':''?> disabled>
                                <label class="form-check-label" for="genderFemale">
                                    <i class="fas fa-venus text-danger me-1"></i>Female
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="gender" id="genderOther" 
                                       value="0" <?=$user['gender']==0?'checked':''?> disabled>
                                <label class="form-check-label" for="genderOther">
                                    <i class="fas fa-genderless text-secondary me-1"></i>Other
                                </label>
                            </div>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>Gender cannot be changed
                        </small>
                    </div>
                    
                    <!-- Email (Disabled) -->
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="email" value="<?=htmlspecialchars($user['email'])?>" 
                                   class="form-control form-control-lg rounded-3 bg-light" 
                                   id="email" placeholder="Email" disabled>
                            <label for="email">
                                <i class="fas fa-envelope me-2"></i>Email Address
                            </label>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>Email cannot be changed
                        </small>
                    </div>
                    
                    <!-- Username -->
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="text" name="username" value="<?=htmlspecialchars($user['username'])?>" 
                                   class="form-control form-control-lg rounded-3" 
                                   id="username" placeholder="Username" required>
                            <label for="username">
                                <i class="fas fa-at me-2"></i>Username
                            </label>
                        </div>
                        <?=showError('username')?>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Your unique identifier on Socialixy
                        </small>
                    </div>
                    
                    <!-- New Password -->
                    <div class="col-12">
                        <div class="form-floating">
                            <input type="password" name="password" class="form-control form-control-lg rounded-3" 
                                   id="password" placeholder="New Password">
                            <label for="password">
                                <i class="fas fa-lock me-2"></i>New Password
                            </label>
                        </div>
                        <div class="password-strength mt-2" id="passwordStrength" style="display: none;">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar" id="strengthBar" style="width: 0%"></div>
                            </div>
                            <small class="text-muted" id="strengthText"></small>
                        </div>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Leave blank to keep current password
                        </small>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="mt-4 d-flex gap-3">
                    <button type="submit" class="btn btn-gradient-primary px-4 py-2 flex-grow-1">
                        <i class="fas fa-save me-2"></i>Update Profile
                    </button>
                    <a href="?u=<?=$user['username']?>" class="btn btn-outline-secondary px-4 py-2">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    /* Edit Profile Page Styles */
    .edit-profile-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .edit-profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    }
    
    /* Card Header */
    .card-header-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        position: relative;
        overflow: hidden;
    }
    
    .card-header-custom::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: shimmer 20s infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50%, 50%); }
    }
    
    .header-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }
    
    /* Profile Picture Section */
    .profile-picture-section {
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .avatar-wrapper {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto;
        cursor: pointer;
    }
    
    .profile-avatar {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 4px solid white;
        transition: all 0.3s ease;
    }
    
    .avatar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
        opacity: 0;
        transition: opacity 0.3s ease;
        cursor: pointer;
    }
    
    .avatar-wrapper:hover .avatar-overlay {
        opacity: 1;
    }
    
    .avatar-wrapper:hover .profile-avatar {
        transform: scale(1.02);
    }
    
    /* Form Floating Labels */
    .form-floating > .form-control {
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .form-floating > .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .form-floating > .form-control:focus + label {
        color: #667eea;
    }
    
    .form-floating > .form-control:disabled,
    .form-floating > .form-control[disabled] {
        background-color: #f8f9fa;
        cursor: not-allowed;
    }
    
    /* Gender Section */
    .form-check-input:disabled {
        cursor: not-allowed;
    }
    
    .bg-light {
        background: linear-gradient(135deg, #f8f9fa, #f1f3f5) !important;
    }
    
    /* Buttons */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-outline-secondary {
        border-radius: 12px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn-outline-secondary:hover {
        transform: translateY(-2px);
    }
    
    /* Alert Styles */
    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        border: none;
        color: #155724;
    }
    
    /* Password Strength Meter */
    .password-strength {
        animation: fadeInUp 0.3s ease;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Error Messages */
    .error-message {
        font-size: 0.8rem;
        color: #dc3545;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .avatar-wrapper {
            width: 120px;
            height: 120px;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
        }
        
        .card-header-custom {
            padding: 1.5rem;
        }
        
        .header-icon {
            width: 50px;
            height: 50px;
        }
        
        .header-icon i {
            font-size: 1.5rem;
        }
        
        .btn-gradient-primary,
        .btn-outline-secondary {
            padding: 0.6rem 1rem;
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
        width: 16px;
        height: 16px;
        top: 50%;
        right: 20px;
        margin-top: -8px;
        border: 2px solid white;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 0.6s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Form Input Icons */
    .form-floating label i {
        opacity: 0.6;
    }
    
    /* Success Animation */
    .alert-success {
        animation: slideDown 0.5s ease;
    }
    
    @keyframes slideDown {
        from {
            transform: translateY(-20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
</style>

<script>
    // Image Preview
    const profileImageInput = document.getElementById('profileImageInput');
    const profilePreview = document.getElementById('profilePreview');
    
    if (profileImageInput) {
        profileImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreview.src = e.target.result;
                    // Add animation effect
                    profilePreview.style.animation = 'none';
                    setTimeout(() => {
                        profilePreview.style.animation = 'fadeInUp 0.3s ease';
                    }, 10);
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    // Password Strength Meter
    const passwordInput = document.getElementById('password');
    const strengthDiv = document.getElementById('passwordStrength');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            
            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }
            
            strengthDiv.style.display = 'block';
            
            // Calculate password strength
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
                    message = 'Weak password';
                    color = '#dc3545';
                    strengthBar.style.width = '20%';
                    strengthBar.style.backgroundColor = '#dc3545';
                    break;
                case 2:
                case 3:
                    message = 'Fair password';
                    color = '#ffc107';
                    strengthBar.style.width = '50%';
                    strengthBar.style.backgroundColor = '#ffc107';
                    break;
                case 4:
                    message = 'Good password';
                    color = '#28a745';
                    strengthBar.style.width = '75%';
                    strengthBar.style.backgroundColor = '#28a745';
                    break;
                case 5:
                    message = 'Strong password';
                    color = '#20c997';
                    strengthBar.style.width = '100%';
                    strengthBar.style.backgroundColor = '#20c997';
                    break;
            }
            
            strengthText.textContent = message;
            strengthText.style.color = color;
        });
    }
    
    // Form Submission Loading State
    const form = document.getElementById('editProfileForm');
    const submitBtn = form?.querySelector('button[type="submit"]');
    
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            submitBtn.classList.add('btn-loading');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
        });
    }
    
    // Auto-hide success message after 5 seconds
    const successAlert = document.querySelector('.alert-success');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.opacity = '0';
            setTimeout(() => {
                successAlert.remove();
            }, 300);
        }, 5000);
    }
    
    // Username availability check (optional)
    const usernameInput = document.getElementById('username');
    let usernameTimeout;
    
    if (usernameInput && usernameInput.value !== '<?=$user['username']?>') {
        usernameInput.addEventListener('input', function() {
            clearTimeout(usernameTimeout);
            const username = this.value;
            const originalUsername = '<?=$user['username']?>';
            
            if (username === originalUsername) return;
            
            usernameTimeout = setTimeout(() => {
                // Add AJAX call here to check username availability
                // This is a placeholder - implement your own check
                if (username.length >= 3) {
                    // Show checking indicator
                    const feedback = document.createElement('div');
                    feedback.className = 'error-message';
                    feedback.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking availability...';
                    
                    const existingError = this.parentElement.nextElementSibling;
                    if (existingError && existingError.classList.contains('error-message')) {
                        existingError.remove();
                    }
                    
                    this.parentElement.insertAdjacentElement('afterend', feedback);
                    
                    // Simulate check (replace with actual AJAX)
                    setTimeout(() => {
                        feedback.innerHTML = '<i class="fas fa-check-circle text-success"></i> Username available!';
                        setTimeout(() => feedback.remove(), 2000);
                    }, 1000);
                }
            }, 500);
        });
    }
</script>