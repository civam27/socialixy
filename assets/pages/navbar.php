<?php global $user;?>
<nav class="navbar navbar-expand-lg navbar-light sticky-top glass-navbar shadow-sm">
    <div class="container-fluid container-lg">
        <!-- Logo and Search Section -->
        <div class="d-flex align-items-center w-100 w-lg-auto">
            <a class="navbar-brand logo-animation me-2 me-sm-3" href="?">
                <img src="assets/images/socialixy.png" alt="Socialixy" height="32" class="logo-img">
            </a>

            <!-- Search Form - Hidden on mobile, visible on desktop -->
            <form class="d-none d-md-flex search-form ms-auto ms-lg-0" id="searchform">
                <div class="search-wrapper position-relative">
                    <i class="fas fa-search search-icon"></i>
                    <input class="form-control search-input" type="search" id="search" 
                           placeholder="Search people..." aria-label="Search" autocomplete="off">
                    <div class="search-results-dropdown bg-white rounded-3 shadow-lg py-2 mt-2" 
                         style="display:none; position:absolute; z-index:999; min-width: 280px;" 
                         id="search_result">
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <span class="small text-muted"><i class="fas fa-users me-1"></i> Search Results</span>
                            <button type="button" class="btn-close btn-sm" id="close_search"></button>
                        </div>
                        <div id="sra" class="search-results-list p-2">
                            <div class="text-center py-4">
                                <i class="fas fa-search fa-2x text-muted opacity-50 mb-2"></i>
                                <p class="text-muted small mb-0">Enter name or username</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            
            <!-- Mobile Search Toggle Button -->
            <button class="btn btn-link d-md-none ms-auto search-toggle" type="button" id="mobileSearchToggle">
                <i class="fas fa-search"></i>
            </button>
        </div>

        <!-- Mobile Search Form (Hidden by default) -->
        <div class="mobile-search-form d-md-none w-100 mt-2" id="mobileSearchForm" style="display: none;">
            <div class="search-wrapper position-relative w-100">
                <i class="fas fa-search search-icon"></i>
                <input class="form-control search-input w-100" type="search" id="mobileSearch" 
                       placeholder="Search people..." autocomplete="off">
            </div>
        </div>

        <!-- Navigation Icons - Responsive -->
        <ul class="navbar-nav flex-row align-items-center justify-content-around w-100 w-lg-auto mt-2 mt-lg-0 gap-1 gap-sm-2 gap-lg-3">
            <!-- Home -->
            <li class="nav-item">
                <a class="nav-link nav-icon" href="?">
                    <i class="fas fa-home"></i>
                    <span class="icon-label d-none d-sm-inline">Home</span>
                </a>
            </li>
            
            <!-- Add Post -->
            <li class="nav-item">
                <a class="nav-link nav-icon" data-bs-toggle="modal" data-bs-target="#addpost" href="#">
                    <i class="fas fa-plus-circle"></i>
                    <span class="icon-label d-none d-sm-inline">Create</span>
                </a>
            </li>
            
            <!-- Notifications -->
            <li class="nav-item">
                <a class="nav-link nav-icon position-relative" id="show_not" data-bs-toggle="offcanvas" 
                   href="#notification_sidebar" role="button">
                    <i class="fas fa-bell"></i>
                    <span class="icon-label d-none d-sm-inline">Alerts</span>
                    <?php if(getUnreadNotificationsCount() > 0): ?>
                    <span class="notification-badge pulse-animation">
                        <span class="badge-count"><?=getUnreadNotificationsCount()?></span>
                    </span>
                    <?php endif; ?>
                </a>
            </li>
            
            <!-- Messages -->
            <li class="nav-item">
                <a class="nav-link nav-icon position-relative" data-bs-toggle="offcanvas" href="#message_sidebar">
                    <i class="fas fa-comment-dots"></i>
                    <span class="icon-label d-none d-sm-inline">Messages</span>
                    <span class="message-badge" id="msgcounter" style="display: none;">
                        <span class="badge-count"></span>
                    </span>
                </a>
            </li>
            
            <!-- User Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle user-dropdown-toggle" href="#" id="navbarDropdown" 
                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php if(!empty($user['profile_pic']) && file_exists("assets/images/profile/" . $user['profile_pic'])): ?>
                    <img src="assets/images/profile/<?=htmlspecialchars($user['profile_pic'])?>" 
                         alt="Profile" class="user-avatar rounded-circle border-2 border-white shadow-sm">
                    <?php else: ?>
                    <div class="default-avatar-nav rounded-circle d-flex align-items-center justify-content-center text-white"
                         style="width: 36px; height: 36px; background: linear-gradient(135deg, #667eea, #764ba2);">
                        <i class="fas fa-user"></i>
                    </div>
                    <?php endif; ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end animate-dropdown" aria-labelledby="navbarDropdown">
                    <li>
                        <div class="dropdown-header text-center py-3 border-bottom">
                            <?php if(!empty($user['profile_pic']) && file_exists("assets/images/profile/" . $user['profile_pic'])): ?>
                            <img src="assets/images/profile/<?=htmlspecialchars($user['profile_pic'])?>" 
                                 alt="Profile" class="rounded-circle mb-2" width="50" height="50" style="object-fit: cover;">
                            <?php else: ?>
                            <div class="default-avatar-dropdown rounded-circle d-flex align-items-center justify-content-center text-white mx-auto mb-2"
                                 style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea, #764ba2);">
                                <i class="fas fa-user fa-2x"></i>
                            </div>
                            <?php endif; ?>
                            <h6 class="mb-0 fw-bold"><?=htmlspecialchars($user['first_name'])?> <?=htmlspecialchars($user['last_name'])?></h6>
                            <small class="text-muted">@<?=htmlspecialchars($user['username'])?></small>
                        </div>
                    </li>
                    <li><a class="dropdown-item" href="?u=<?=htmlspecialchars($user['username'])?>">
                        <i class="fas fa-user-circle me-2"></i> My Profile
                    </a></li>
                    <li><a class="dropdown-item" href="?editprofile">
                        <i class="fas fa-edit me-2"></i> Edit Profile
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="assets/php/actions.php?logout">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<style>
/* Navbar Styles */
.glass-navbar {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(10px);
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    padding: 0.6rem 1rem;
    transition: all 0.3s ease;
}

.glass-navbar.scrolled {
    padding: 0.4rem 1rem;
    box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
}

/* Logo Animation */
.logo-animation {
    transition: transform 0.3s ease;
    display: inline-block;
}

.logo-animation:hover {
    transform: scale(1.05);
}

/* Search Styles */
.search-wrapper {
    position: relative;
    width: 260px;
}

.search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 14px;
    z-index: 1;
}

.search-input {
    padding-left: 38px;
    border-radius: 50px;
    border: 1px solid #e5e7eb;
    background: #f9fafb;
    transition: all 0.3s ease;
    font-size: 14px;
    height: 38px;
}

.search-input:focus {
    background: white;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    outline: none;
}

.search-input:focus + .search-icon {
    color: #667eea;
}

/* Search Results */
.search-results-dropdown {
    animation: fadeInDown 0.3s ease;
    border: 1px solid rgba(0,0,0,0.05);
    max-height: 400px;
    overflow-y: auto;
    left: 0;
    right: 0;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Navigation Icons */
.nav-icon {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.4rem 0.6rem;
    transition: all 0.3s ease;
    border-radius: 12px;
    color: #4b5563;
}

.nav-icon i {
    font-size: 1.3rem;
    transition: all 0.3s ease;
}

.icon-label {
    font-size: 0.65rem;
    margin-top: 4px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.nav-icon:hover {
    background: linear-gradient(135deg, #f8f9ff, #f0f3ff);
    transform: translateY(-2px);
}

.nav-icon:hover i {
    color: #667eea;
    transform: scale(1.05);
}

/* Badges */
.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: linear-gradient(135deg, #ff6b6b, #ff4757);
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: pulse 2s infinite;
}

.message-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.badge-count {
    color: white;
    font-size: 9px;
    font-weight: bold;
    padding: 0 4px;
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(255, 71, 87, 0.4);
    }
    50% {
        transform: scale(1.1);
        box-shadow: 0 0 0 3px rgba(255, 71, 87, 0.2);
    }
}

.pulse-animation {
    animation: pulse 2s infinite;
}

/* User Avatar */
.user-avatar {
    width: 36px;
    height: 36px;
    object-fit: cover;
    transition: all 0.3s ease;
}

.user-dropdown-toggle {
    padding: 0 !important;
    margin: 0;
}

.user-dropdown-toggle::after {
    display: none;
}

.user-dropdown-toggle:hover .user-avatar {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

/* Dropdown Menu */
.dropdown-menu {
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    padding: 0.5rem 0;
    min-width: 240px;
    margin-top: 12px;
    animation: fadeInUp 0.3s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.dropdown-header {
    background: linear-gradient(135deg, #f8f9ff, #f0f3ff);
    border-radius: 16px 16px 0 0;
}

.dropdown-item {
    padding: 0.6rem 1.2rem;
    transition: all 0.3s ease;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
}

.dropdown-item i {
    width: 20px;
    transition: all 0.3s ease;
}

.dropdown-item:hover {
    background: linear-gradient(135deg, #f8f9ff, #f0f3ff);
    transform: translateX(5px);
}

.dropdown-item:hover i {
    transform: scale(1.1);
    color: #667eea;
}

/* Mobile Search */
.mobile-search-form {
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

.search-toggle {
    color: #4b5563;
    padding: 0;
    width: 36px;
    height: 36px;
    border-radius: 50%;
}

.search-toggle:hover {
    background: #f3f4f6;
    color: #667eea;
}

/* Responsive */
@media (max-width: 768px) {
    .navbar-nav {
        justify-content: space-between !important;
    }
    
    .nav-icon {
        padding: 0.4rem;
    }
    
    .nav-icon i {
        font-size: 1.2rem;
    }
    
    .dropdown-menu {
        position: absolute !important;
        right: 0 !important;
        left: auto !important;
        min-width: 200px;
    }
}

@media (max-width: 576px) {
    .glass-navbar {
        padding: 0.5rem 0.75rem;
    }
    
    .nav-icon i {
        font-size: 1.1rem;
    }
    
    .user-avatar {
        width: 32px;
        height: 32px;
    }
    
    .dropdown-menu {
        min-width: 180px;
    }
}

/* Desktop Styles */
@media (min-width: 992px) {
    .search-wrapper {
        width: 300px;
    }
    
    .nav-icon {
        padding: 0.5rem 0.8rem;
    }
    
    .nav-icon i {
        font-size: 1.4rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile search toggle
    const searchToggle = document.getElementById('mobileSearchToggle');
    const mobileSearchForm = document.getElementById('mobileSearchForm');
    const mobileSearchInput = document.getElementById('mobileSearch');
    const desktopSearchInput = document.getElementById('search');
    
    if (searchToggle && mobileSearchForm) {
        searchToggle.addEventListener('click', function() {
            if (mobileSearchForm.style.display === 'none') {
                mobileSearchForm.style.display = 'block';
                mobileSearchInput?.focus();
            } else {
                mobileSearchForm.style.display = 'none';
            }
        });
    }
    
    // Sync mobile search with desktop search
    if (mobileSearchInput && desktopSearchInput) {
        mobileSearchInput.addEventListener('input', function() {
            desktopSearchInput.value = this.value;
            // Trigger search event
            const event = new Event('input', { bubbles: true });
            desktopSearchInput.dispatchEvent(event);
        });
        
        desktopSearchInput.addEventListener('input', function() {
            mobileSearchInput.value = this.value;
        });
    }
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.glass-navbar');
        if (window.scrollY > 10) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Close search results when clicking outside
    document.addEventListener('click', function(event) {
        const searchResult = document.getElementById('search_result');
        const searchForm = document.getElementById('searchform');
        const mobileSearchWrapper = document.querySelector('.mobile-search-form');
        
        if (searchResult && searchForm && !searchForm.contains(event.target) && 
            (!mobileSearchWrapper || !mobileSearchWrapper.contains(event.target))) {
            searchResult.style.display = 'none';
        }
    });
    
    // Close button for search results
    const closeSearch = document.getElementById('close_search');
    if (closeSearch) {
        closeSearch.addEventListener('click', function() {
            document.getElementById('search_result').style.display = 'none';
        });
    }
    
    // Ensure dropdown works on mobile
    const dropdownToggle = document.querySelector('.user-dropdown-toggle');
    if (dropdownToggle) {
        dropdownToggle.addEventListener('click', function(e) {
            e.preventDefault();
            const dropdownMenu = this.nextElementSibling;
            if (dropdownMenu.classList.contains('show')) {
                dropdownMenu.classList.remove('show');
            } else {
                document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                    menu.classList.remove('show');
                });
                dropdownMenu.classList.add('show');
            }
        });
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });
});
</script>