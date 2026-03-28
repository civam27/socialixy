<?php
require_once 'functions.php';
require_once 'send_code.php';

session_start();

// Helper function for redirects with error messages
function redirectWithError($url, $message, $field = null) {
    $_SESSION['error'] = [
        'msg' => $message,
        'field' => $field
    ];
    header("location: $url");
    exit;
}

// Helper function for success redirects
function redirectWithSuccess($url, $message = null) {
    if ($message) {
        $_SESSION['success'] = $message;
    }
    header("location: $url");
    exit;
}

// Helper function to sanitize and validate IDs
function validateId($id, $type = 'user') {
    $id = (int)$id;
    if ($id <= 0) {
        redirectWithError("../../", "Invalid $type ID");
    }
    return $id;
}

// ==================== BLOCK USER ====================
if (isset($_GET['block'])) {
    $user_id = validateId($_GET['block'], 'user');
    $username = isset($_GET['username']) ? htmlspecialchars($_GET['username']) : '';
    
    if (blockUser($user_id)) {
        $_SESSION['success'] = "User has been blocked successfully";
        header("location: ../../?u=$username");
    } else {
        redirectWithError("../../?u=$username", "Failed to block user. Please try again.");
    }
    exit;
}

// ==================== DELETE POST ====================
if (isset($_GET['deletepost'])) {
    $post_id = validateId($_GET['deletepost'], 'post');
    
    if (deletePost($post_id)) {
        $_SESSION['success'] = "Post deleted successfully";
        $redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : "../../";
        header("location: $redirect_url");
    } else {
        redirectWithError("../../", "Failed to delete post. Please try again.");
    }
    exit;
}

// ==================== SIGNUP ====================
if (isset($_GET['signup'])) {
    try {
        $response = validateSignupForm($_POST);
        
        if ($response['status']) {
            if (createUser($_POST)) {
                $_SESSION['success'] = "Account created successfully! Please login to continue.";
                header('location: ../../?login&newuser');
            } else {
                throw new Exception("Database error: Could not create user");
            }
        } else {
            $_SESSION['error'] = $response;
            $_SESSION['formdata'] = $_POST;
            header("location: ../../?signup");
        }
    } catch (Exception $e) {
        error_log("Signup error: " . $e->getMessage());
        redirectWithError("../../?signup", "An error occurred during signup. Please try again.");
    }
    exit;
}

// ==================== LOGIN ====================
if (isset($_GET['login'])) {
    try {
        $response = validateLoginForm($_POST);
        
        if ($response['status']) {
            $_SESSION['Auth'] = true;
            $_SESSION['userdata'] = $response['user'];
            
            // Send verification code if email not verified
            if ($response['user']['ac_status'] == 0) {
                $code = rand(111111, 999999);
                $_SESSION['code'] = $code;
                
                $email_result = sendCode($response['user']['email'], 'Verify Your Email', $code);
                
                if (!$email_result['success']) {
                    error_log("Failed to send verification email to: " . $response['user']['email']);
                    $_SESSION['warning'] = "Account created but verification email could not be sent. Please request a new code.";
                }
            }
            
            $_SESSION['success'] = "Welcome back, " . htmlspecialchars($response['user']['first_name']) . "!";
            header("location: ../../");
        } else {
            $_SESSION['error'] = $response;
            $_SESSION['formdata'] = $_POST;
            header("location: ../../?login");
        }
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        redirectWithError("../../?login", "An error occurred during login. Please try again.");
    }
    exit;
}

// ==================== RESEND VERIFICATION CODE ====================
if (isset($_GET['resend_code'])) {
    try {
        if (!isset($_SESSION['userdata']['email'])) {
            redirectWithError("../../?login", "Session expired. Please login again.");
        }
        
        $code = rand(111111, 999999);
        $_SESSION['code'] = $code;
        
        $result = sendCode($_SESSION['userdata']['email'], 'Verify Your Email', $code);
        
        if ($result['success']) {
            $_SESSION['success'] = "Verification code has been resent to your email";
        } else {
            $_SESSION['warning'] = "Failed to send verification email. Please try again later.";
        }
        
        header('location: ../../?resended');
    } catch (Exception $e) {
        error_log("Resend code error: " . $e->getMessage());
        redirectWithError("../../", "Failed to resend verification code");
    }
    exit;
}

// ==================== VERIFY EMAIL ====================
if (isset($_GET['verify_email'])) {
    try {
        $user_code = isset($_POST['code']) ? trim($_POST['code']) : '';
        $code = isset($_SESSION['code']) ? $_SESSION['code'] : '';
        
        if (empty($user_code)) {
            redirectWithError("../../", "Please enter the 6-digit verification code", 'email_verify');
        }
        
        if ($code == $user_code) {
            if (verifyEmail($_SESSION['userdata']['email'])) {
                $_SESSION['userdata']['ac_status'] = 1;
                $_SESSION['success'] = "Email verified successfully! Welcome to Socialixy!";
                header('location: ../../');
            } else {
                throw new Exception("Failed to verify email in database");
            }
        } else {
            redirectWithError("../../", "Incorrect verification code. Please try again.", 'email_verify');
        }
    } catch (Exception $e) {
        error_log("Email verification error: " . $e->getMessage());
        redirectWithError("../../", "An error occurred during verification. Please try again.");
    }
    exit;
}

// ==================== FORGOT PASSWORD - SEND CODE ====================
if (isset($_GET['forgotpassword'])) {
    try {
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        
        if (empty($email)) {
            redirectWithError("../../?forgotpassword", "Please enter your email address", 'email');
        }
        
        if (!isEmailRegistered($email)) {
            redirectWithError("../../?forgotpassword", "Email address is not registered with us", 'email');
        }
        
        $code = rand(111111, 999999);
        $_SESSION['forgot_email'] = $email;
        $_SESSION['forgot_code'] = $code;
        
        $result = sendCode($email, 'Forgot Your Password?', $code);
        
        if ($result['success']) {
            $_SESSION['success'] = "Password reset code has been sent to your email";
        } else {
            $_SESSION['warning'] = "Failed to send reset code. Please try again later.";
        }
        
        header('location: ../../?forgotpassword&resended');
    } catch (Exception $e) {
        error_log("Forgot password error: " . $e->getMessage());
        redirectWithError("../../?forgotpassword", "An error occurred. Please try again.");
    }
    exit;
}

// ==================== VERIFY FORGOT PASSWORD CODE ====================
if (isset($_GET['verifycode'])) {
    try {
        $user_code = isset($_POST['code']) ? trim($_POST['code']) : '';
        $code = isset($_SESSION['forgot_code']) ? $_SESSION['forgot_code'] : '';
        
        if (empty($user_code)) {
            redirectWithError("../../?forgotpassword", "Please enter the 6-digit verification code", 'email_verify');
        }
        
        if ($code == $user_code) {
            $_SESSION['auth_temp'] = true;
            $_SESSION['success'] = "Code verified! Please enter your new password.";
            header('location: ../../?forgotpassword');
        } else {
            redirectWithError("../../?forgotpassword", "Incorrect verification code. Please try again.", 'email_verify');
        }
    } catch (Exception $e) {
        error_log("Verify code error: " . $e->getMessage());
        redirectWithError("../../?forgotpassword", "An error occurred. Please try again.");
    }
    exit;
}

// ==================== CHANGE PASSWORD ====================
if (isset($_GET['changepassword'])) {
    try {
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        
        if (empty($password)) {
            redirectWithError("../../?forgotpassword", "Please enter your new password", 'password');
        }
        
        if (strlen($password) < 6) {
            redirectWithError("../../?forgotpassword", "Password must be at least 6 characters", 'password');
        }
        
        if (!isset($_SESSION['forgot_email'])) {
            redirectWithError("../../?forgotpassword", "Session expired. Please request a new reset code.");
        }
        
        if (resetPassword($_SESSION['forgot_email'], $password)) {
            session_destroy();
            $_SESSION = array();
            $_SESSION['success'] = "Password changed successfully! Please login with your new password.";
            header('location: ../../?login&reseted');
        } else {
            throw new Exception("Failed to update password");
        }
    } catch (Exception $e) {
        error_log("Change password error: " . $e->getMessage());
        redirectWithError("../../?forgotpassword", "Failed to change password. Please try again.");
    }
    exit;
}

// ==================== UPDATE PROFILE ====================
if (isset($_GET['updateprofile'])) {
    try {
        $response = validateUpdateForm($_POST, $_FILES['profile_pic']);
        
        if ($response['status']) {
            if (updateProfile($_POST, $_FILES['profile_pic'])) {
                // Refresh session user data
                $_SESSION['userdata'] = getUser($_SESSION['userdata']['id']);
                $_SESSION['success'] = "Profile updated successfully!";
                header("location: ../../?editprofile&success");
            } else {
                throw new Exception("Database update failed");
            }
        } else {
            $_SESSION['error'] = $response;
            header("location: ../../?editprofile");
        }
    } catch (Exception $e) {
        error_log("Profile update error: " . $e->getMessage());
        redirectWithError("../../?editprofile", "Failed to update profile. Please try again.");
    }
    exit;
}

// ==================== ADD POST ====================
if (isset($_GET['addpost'])) {
    try {
        if (!isset($_FILES['post_img']) || $_FILES['post_img']['error'] == UPLOAD_ERR_NO_FILE) {
            redirectWithError("../../", "Please select an image to post", 'post_img');
        }
        
        $response = validatePostImage($_FILES['post_img']);
        
        if ($response['status']) {
            if (createPost($_POST, $_FILES['post_img'])) {
                $_SESSION['success'] = "Post created successfully!";
                header("location: ../../?new_post_added");
            } else {
                throw new Exception("Failed to create post");
            }
        } else {
            $_SESSION['error'] = $response;
            header("location: ../../");
        }
    } catch (Exception $e) {
        error_log("Add post error: " . $e->getMessage());
        redirectWithError("../../", "Failed to create post. Please try again.");
    }
    exit;
}

// ==================== LOGOUT ====================
if (isset($_GET['logout'])) {
    // Clear all session data
    $_SESSION = array();
    
    // Destroy the session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy the session
    session_destroy();
    
    // Redirect to login page with success message
    session_start(); // Start a new session for the message
    $_SESSION['success'] = "You have been logged out successfully";
    header('location: ../../?login');
    exit;
}

// Default redirect if no action matches
header("location: ../../");
exit;
?>