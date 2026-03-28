<?php

require_once 'assets/php/functions.php';

// Reset forgot password session if needed
if(isset($_GET['newfp'])){
    unset($_SESSION['auth_temp']);
    unset($_SESSION['forgot_email']);
    unset($_SESSION['forgot_code']);
}

// Get user data if authenticated
if(isset($_SESSION['Auth'])){
    $user = getUser($_SESSION['userdata']['id']);
    $posts = filterPosts();
    $follow_suggestions = filterFollowSuggestion();
}

$pagecount = count($_GET);

// Page routing with enhanced structure
if(isset($_SESSION['Auth']) && $user['ac_status'] == 1 && !$pagecount){
    // Home Page - Feed
    showPage('header', ['page_title' => 'Socialixy - Home']);
    showPage('navbar');
    showPage('wall');
    
} elseif(isset($_SESSION['Auth']) && $user['ac_status'] == 0 && !$pagecount){
    // Email Verification Page
    showPage('header', ['page_title' => 'Verify Your Email - Socialixy']);
    showPage('verify_email');
    
} elseif(isset($_SESSION['Auth']) && $user['ac_status'] == 2 && !$pagecount){
    // Account Blocked Page
    showPage('header', ['page_title' => 'Account Blocked - Socialixy']);
    showPage('blocked');
    
} elseif(isset($_SESSION['Auth']) && isset($_GET['editprofile']) && $user['ac_status'] == 1){
    // Edit Profile Page
    showPage('header', ['page_title' => 'Edit Profile - Socialixy']);
    showPage('navbar');
    showPage('edit_profile');
    
} elseif(isset($_SESSION['Auth']) && isset($_GET['u']) && $user['ac_status'] == 1){
    // User Profile Page
    $profile = getUserByUsername($_GET['u']);
    if(!$profile){
        showPage('header', ['page_title' => 'User Not Found - Socialixy']);
        showPage('navbar');
        showPage('user_not_found');
    } else {
        $profile_post = getPostById($profile['id']);  
        $profile['followers'] = getFollowers($profile['id']);
        $profile['following'] = getFollowing($profile['id']);
        showPage('header', ['page_title' => $profile['first_name'] . ' ' . $profile['last_name'] . ' - Socialixy']);
        showPage('navbar');
        showPage('profile');
    }
    
} elseif(isset($_GET['signup'])){
    // Sign Up Page
    showPage('header', ['page_title' => 'Join Socialixy - Sign Up']);
    showPage('signup');
    
} elseif(isset($_GET['login'])){
    // Login Page
    showPage('header', ['page_title' => 'Welcome Back - Login to Socialixy']);
    showPage('login');
    
} elseif(isset($_GET['forgotpassword'])){
    // Forgot Password Page
    showPage('header', ['page_title' => 'Reset Password - Socialixy']);
    showPage('forgot_password');
    
} elseif(isset($_GET['terms'])){
    // Terms of Service Page
    showPage('header', ['page_title' => 'Terms of Service - Socialixy']);
    showPage('terms');
    
} elseif(isset($_GET['privacy'])){
    // Privacy Policy Page
    showPage('header', ['page_title' => 'Privacy Policy - Socialixy']);
    showPage('privacy');
    
} elseif(isset($_GET['about'])){
    // About Us Page
    showPage('header', ['page_title' => 'About Socialixy']);
    showPage('about');
    
} elseif(isset($_GET['contact'])){
    // Contact Us Page
    showPage('header', ['page_title' => 'Contact Us - Socialixy']);
    showPage('contact');
    
} else {
    // Default routing based on authentication status
    if(isset($_SESSION['Auth']) && $user['ac_status'] == 1){
        showPage('header', ['page_title' => 'Socialixy - Home']);
        showPage('navbar');
        showPage('wall');
    } elseif(isset($_SESSION['Auth']) && $user['ac_status'] == 0){
        showPage('header', ['page_title' => 'Verify Your Email - Socialixy']);
        showPage('verify_email');
    } elseif(isset($_SESSION['Auth']) && $user['ac_status'] == 2){
        showPage('header', ['page_title' => 'Account Blocked - Socialixy']);
        showPage('blocked');
    } else {
        showPage('header', ['page_title' => 'Welcome to Socialixy - Login or Sign Up']);
        showPage('login');
    }
}

// Include footer
showPage('footer');

// Clear session errors and form data
unset($_SESSION['error']);
unset($_SESSION['formdata']);
?>