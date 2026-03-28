<?php
require_once 'config.php';

// Database connection with error handling
$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$db) {
    error_log("Database connection failed: " . mysqli_connect_error());
    die("Database connection failed. Please try again later.");
}

// Set charset for proper encoding
mysqli_set_charset($db, "utf8mb4");

// ==================== PAGE FUNCTIONS ====================
function showPage($page, $data = "") {
    $page_path = "assets/pages/$page.php";
    if (file_exists($page_path)) {
        if (!empty($data) && is_array($data)) {
            extract($data);
        }
        include $page_path;
    } else {
        error_log("Page not found: $page_path");
        include "assets/pages/404.php";
    }
}

// ==================== MESSAGE FUNCTIONS ====================
function getActiveChatUserIds() {
    global $db;
    $current_user_id = $_SESSION['userdata']['id'];
    $query = "SELECT from_user_id, to_user_id FROM messages 
              WHERE to_user_id = $current_user_id OR from_user_id = $current_user_id 
              ORDER BY id DESC";
    $run = mysqli_query($db, $query);
    $data = mysqli_fetch_all($run, true);
    $ids = array();
    
    foreach ($data as $ch) {
        if ($ch['from_user_id'] != $current_user_id && !in_array($ch['from_user_id'], $ids)) {
            $ids[] = $ch['from_user_id'];
        }
        if ($ch['to_user_id'] != $current_user_id && !in_array($ch['to_user_id'], $ids)) {
            $ids[] = $ch['to_user_id'];
        }
    }
    return $ids;
}

function getMessages($user_id) {
    global $db;
    $current_user_id = $_SESSION['userdata']['id'];
    $user_id = (int)$user_id;
    $query = "SELECT * FROM messages 
              WHERE (to_user_id = $current_user_id AND from_user_id = $user_id) 
                 OR (from_user_id = $current_user_id AND to_user_id = $user_id) 
              ORDER BY id DESC";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

function sendMessage($user_id, $msg) {
    global $db;
    $current_user_id = $_SESSION['userdata']['id'];
    $msg = mysqli_real_escape_string($db, $msg);
    $query = "INSERT INTO messages (from_user_id, to_user_id, msg) 
              VALUES ($current_user_id, $user_id, '$msg')";
    return mysqli_query($db, $query);
}

function newMsgCount() {
    global $db;
    $current_user_id = $_SESSION['userdata']['id'];
    $query = "SELECT COUNT(*) as row FROM messages 
              WHERE to_user_id = $current_user_id AND read_status = 0";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

function updateMessageReadStatus($user_id) {
    $cu_user_id = $_SESSION['userdata']['id'];
    global $db;
    $query = "UPDATE messages SET read_status = 1 
              WHERE to_user_id = $cu_user_id AND from_user_id = $user_id";
    return mysqli_query($db, $query);
}

function gettime($date) {
    return date('H:i - (F jS, Y)', strtotime($date));
}

function getAllMessages() {
    $active_chat_ids = getActiveChatUserIds();
    $conversation = array();
    foreach ($active_chat_ids as $index => $id) {
        $conversation[$index]['user_id'] = $id;
        $conversation[$index]['messages'] = getMessages($id);
    }
    return $conversation;
}

// ==================== FOLLOW FUNCTIONS ====================
function followUser($user_id) {
    global $db;
    $cu = getUser($_SESSION['userdata']['id']);
    $current_user = $_SESSION['userdata']['id'];
    $query = "INSERT INTO follow_list(follower_id, user_id) VALUES($current_user, $user_id)";
    createNotification($cu['id'], $user_id, "started following you!");
    return mysqli_query($db, $query);
}

function unfollowUser($user_id) {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "DELETE FROM follow_list WHERE follower_id = $current_user AND user_id = $user_id";
    createNotification($current_user, $user_id, "Unfollowed you!");
    return mysqli_query($db, $query);
}

function checkFollowStatus($user_id) {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "SELECT COUNT(*) as row FROM follow_list 
              WHERE follower_id = $current_user AND user_id = $user_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

// ==================== BLOCK FUNCTIONS ====================
function blockUser($blocked_user_id) {
    global $db;
    $cu = getUser($_SESSION['userdata']['id']);
    $current_user = $_SESSION['userdata']['id'];
    $query = "INSERT INTO block_list(user_id, blocked_user_id) VALUES($current_user, $blocked_user_id)";
    createNotification($cu['id'], $blocked_user_id, "blocked you");
    
    // Remove follow relationships
    $query2 = "DELETE FROM follow_list WHERE follower_id = $current_user AND user_id = $blocked_user_id";
    mysqli_query($db, $query2);
    $query3 = "DELETE FROM follow_list WHERE follower_id = $blocked_user_id AND user_id = $current_user";
    mysqli_query($db, $query3);
    
    return mysqli_query($db, $query);
}

function unblockUser($user_id) {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "DELETE FROM block_list WHERE user_id = $current_user AND blocked_user_id = $user_id";
    createNotification($current_user, $user_id, "Unblocked you!");
    return mysqli_query($db, $query);
}

function checkBlockStatus($current_user, $user_id) {
    global $db;
    $query = "SELECT COUNT(*) as row FROM block_list 
              WHERE user_id = $current_user AND blocked_user_id = $user_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

function checkBS($user_id) {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "SELECT COUNT(*) as row FROM block_list 
              WHERE (user_id = $current_user AND blocked_user_id = $user_id) 
                 OR (user_id = $user_id AND blocked_user_id = $current_user)";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

// ==================== LIKE FUNCTIONS ====================
function checkLikeStatus($post_id) {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "SELECT COUNT(*) as row FROM likes WHERE user_id = $current_user AND post_id = $post_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

function like($post_id) {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "INSERT INTO likes(post_id, user_id) VALUES($post_id, $current_user)";
    $poster_id = getPosterId($post_id);
    
    if ($poster_id != $current_user) {
        createNotification($current_user, $poster_id, "liked your post!", $post_id);
    }
    return mysqli_query($db, $query);
}

function unlike($post_id) {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "DELETE FROM likes WHERE user_id = $current_user AND post_id = $post_id";
    $poster_id = getPosterId($post_id);
    
    if ($poster_id != $current_user) {
        createNotification($current_user, $poster_id, "unliked your post!", $post_id);
    }
    return mysqli_query($db, $query);
}

function getLikes($post_id) {
    global $db;
    $query = "SELECT * FROM likes WHERE post_id = $post_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

// ==================== COMMENT FUNCTIONS ====================
function addComment($post_id, $comment) {
    global $db;
    $comment = mysqli_real_escape_string($db, $comment);
    $current_user = $_SESSION['userdata']['id'];
    $query = "INSERT INTO comments(user_id, post_id, comment) VALUES($current_user, $post_id, '$comment')";
    $poster_id = getPosterId($post_id);
    
    if ($poster_id != $current_user) {
        createNotification($current_user, $poster_id, "commented on your post", $post_id);
    }
    return mysqli_query($db, $query);
}

function getComments($post_id) {
    global $db;
    $query = "SELECT * FROM comments WHERE post_id = $post_id ORDER BY id DESC";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

// ==================== NOTIFICATION FUNCTIONS ====================
function createNotification($from_user_id, $to_user_id, $msg, $post_id = 0) {
    global $db;
    $msg = mysqli_real_escape_string($db, $msg);
    $query = "INSERT INTO notifications(from_user_id, to_user_id, message, post_id) 
              VALUES($from_user_id, $to_user_id, '$msg', $post_id)";
    mysqli_query($db, $query);
}

function getNotifications() {
    $cu_user_id = $_SESSION['userdata']['id'];
    global $db;
    $query = "SELECT * FROM notifications WHERE to_user_id = $cu_user_id ORDER BY id DESC";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

function getUnreadNotificationsCount() {
    $cu_user_id = $_SESSION['userdata']['id'];
    global $db;
    $query = "SELECT COUNT(*) as row FROM notifications 
              WHERE to_user_id = $cu_user_id AND read_status = 0";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

function setNotificationStatusAsRead() {
    $cu_user_id = $_SESSION['userdata']['id'];
    global $db;
    $query = "UPDATE notifications SET read_status = 1 WHERE to_user_id = $cu_user_id";
    return mysqli_query($db, $query);
}

function show_time($time) {
    return '<time style="font-size:small" class="timeago text-muted text-small" datetime="' . $time . '"></time>';
}

// ==================== USER FUNCTIONS ====================
function getUser($user_id) {
    global $db;
    $query = "SELECT * FROM users WHERE id = $user_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run);
}

function getUserByUsername($username) {
    global $db;
    $username = mysqli_real_escape_string($db, $username);
    $query = "SELECT * FROM users WHERE username = '$username'";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run);
}

function createUser($data) {
    global $db;
    $first_name = mysqli_real_escape_string($db, $data['first_name']);
    $last_name = mysqli_real_escape_string($db, $data['last_name']);
    $gender = (int)$data['gender'];
    $email = mysqli_real_escape_string($db, $data['email']);
    $username = mysqli_real_escape_string($db, $data['username']);
    $password = md5($data['password']);
    
    $query = "INSERT INTO users(first_name, last_name, gender, email, username, password) 
              VALUES ('$first_name', '$last_name', $gender, '$email', '$username', '$password')";
    return mysqli_query($db, $query);
}

function updateProfile($data, $imagedata) {
    global $db;
    $first_name = mysqli_real_escape_string($db, $data['first_name']);
    $last_name = mysqli_real_escape_string($db, $data['last_name']);
    $username = mysqli_real_escape_string($db, $data['username']);
    $password = $data['password'];
    
    if (!$password) {
        $password = $_SESSION['userdata']['password'];
    } else {
        $password = md5($password);
        $_SESSION['userdata']['password'] = $password;
    }
    
    $profile_pic = "";
    if ($imagedata['name']) {
        $image_name = time() . basename($imagedata['name']);
        $image_dir = "../images/profile/$image_name";
        if (move_uploaded_file($imagedata['tmp_name'], $image_dir)) {
            $profile_pic = ", profile_pic='$image_name'";
        }
    }
    
    $query = "UPDATE users SET first_name = '$first_name', last_name = '$last_name', 
              username = '$username', password = '$password' $profile_pic 
              WHERE id = " . $_SESSION['userdata']['id'];
    return mysqli_query($db, $query);
}

function verifyEmail($email) {
    global $db;
    $email = mysqli_real_escape_string($db, $email);
    $query = "UPDATE users SET ac_status = 1 WHERE email = '$email'";
    return mysqli_query($db, $query);
}

function resetPassword($email, $password) {
    global $db;
    $email = mysqli_real_escape_string($db, $email);
    $password = md5($password);
    $query = "UPDATE users SET password = '$password' WHERE email = '$email'";
    return mysqli_query($db, $query);
}

function isEmailRegistered($email) {
    global $db;
    $email = mysqli_real_escape_string($db, $email);
    $query = "SELECT COUNT(*) as row FROM users WHERE email = '$email'";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

function isUsernameRegistered($username) {
    global $db;
    $username = mysqli_real_escape_string($db, $username);
    $query = "SELECT COUNT(*) as row FROM users WHERE username = '$username'";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

function isUsernameRegisteredByOther($username) {
    global $db;
    $user_id = $_SESSION['userdata']['id'];
    $username = mysqli_real_escape_string($db, $username);
    $query = "SELECT COUNT(*) as row FROM users WHERE username = '$username' AND id != $user_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_assoc($run)['row'];
}

// ==================== FOLLOW SUGGESTIONS ====================
function getFollowSuggestions() {
    global $db;
    $current_user = $_SESSION['userdata']['id'];
    $query = "SELECT * FROM users WHERE id != $current_user";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

function filterFollowSuggestion() {
    $list = getFollowSuggestions();
    $filter_list = array();
    foreach ($list as $user) {
        if (!checkFollowStatus($user['id']) && !checkBS($user['id']) && count($filter_list) < 5) {
            $filter_list[] = $user;
        }
    }
    return $filter_list;
}

// ==================== POST FUNCTIONS ====================
function getPost() {
    global $db;
    $query = "SELECT users.id as uid, posts.id, posts.user_id, posts.post_img, 
              posts.post_text, posts.created_at, users.first_name, users.last_name, 
              users.username, users.profile_pic 
              FROM posts 
              JOIN users ON users.id = posts.user_id 
              ORDER BY id DESC";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

function filterPosts() {
    $list = getPost();
    $filter_list = array();
    foreach ($list as $post) {
        if (checkFollowStatus($post['user_id']) || $post['user_id'] == $_SESSION['userdata']['id']) {
            $filter_list[] = $post;
        }
    }
    return $filter_list;
}

function getPostById($user_id) {
    global $db;
    $query = "SELECT * FROM posts WHERE user_id = $user_id ORDER BY id DESC";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

function getPosterId($post_id) {
    global $db;
    $query = "SELECT user_id FROM posts WHERE id = $post_id";
    $run = mysqli_query($db, $query);
    $result = mysqli_fetch_assoc($run);
    return $result ? $result['user_id'] : 0;
}

function createPost($text, $image) {
    global $db;
    $post_text = mysqli_real_escape_string($db, $text['post_text']);
    $user_id = $_SESSION['userdata']['id'];
    
    $image_name = time() . basename($image['name']);
    $image_dir = "../images/posts/$image_name";
    move_uploaded_file($image['tmp_name'], $image_dir);
    
    $query = "INSERT INTO posts(user_id, post_text, post_img) 
              VALUES ($user_id, '$post_text', '$image_name')";
    return mysqli_query($db, $query);
}

function deletePost($post_id) {
    global $db;
    $user_id = $_SESSION['userdata']['id'];
    
    $dellike = "DELETE FROM likes WHERE post_id = $post_id";
    mysqli_query($db, $dellike);
    
    $delcom = "DELETE FROM comments WHERE post_id = $post_id";
    mysqli_query($db, $delcom);
    
    $not = "UPDATE notifications SET read_status = 2 WHERE post_id = $post_id AND to_user_id = $user_id";
    mysqli_query($db, $not);
    
    $query = "DELETE FROM posts WHERE id = $post_id";
    return mysqli_query($db, $query);
}

// ==================== FOLLOWERS/FOLLOWING ====================
function getFollowers($user_id) {
    global $db;
    $query = "SELECT * FROM follow_list WHERE user_id = $user_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

function getFollowing($user_id) {
    global $db;
    $query = "SELECT * FROM follow_list WHERE follower_id = $user_id";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

// ==================== SEARCH FUNCTIONS ====================
function searchUser($keyword) {
    global $db;
    $keyword = mysqli_real_escape_string($db, $keyword);
    $query = "SELECT * FROM users 
              WHERE username LIKE '%$keyword%' 
                 OR first_name LIKE '%$keyword%' 
                 OR last_name LIKE '%$keyword%' 
              LIMIT 5";
    $run = mysqli_query($db, $query);
    return mysqli_fetch_all($run, true);
}

// ==================== VALIDATION FUNCTIONS ====================
function checkUser($login_data) {
    global $db;
    $username_email = mysqli_real_escape_string($db, $login_data['username_email']);
    $password = md5($login_data['password']);
    
    $query = "SELECT * FROM users 
              WHERE (email = '$username_email' OR username = '$username_email') 
                AND password = '$password'";
    $run = mysqli_query($db, $query);
    $data['user'] = mysqli_fetch_assoc($run) ?? array();
    $data['status'] = count($data['user']) > 0;
    return $data;
}

function validateSignupForm($form_data) {
    $response = ['status' => true];
    
    $required_fields = ['first_name', 'last_name', 'email', 'username', 'password'];
    foreach ($required_fields as $field) {
        if (empty($form_data[$field])) {
            $response = [
                'status' => false,
                'msg' => ucfirst(str_replace('_', ' ', $field)) . " is required",
                'field' => $field
            ];
            return $response;
        }
    }
    
    if (isEmailRegistered($form_data['email'])) {
        return ['status' => false, 'msg' => "Email is already registered", 'field' => 'email'];
    }
    
    if (isUsernameRegistered($form_data['username'])) {
        return ['status' => false, 'msg' => "Username is already taken", 'field' => 'username'];
    }
    
    return $response;
}

function validateLoginForm($form_data) {
    $response = ['status' => true];
    
    if (empty($form_data['username_email'])) {
        return ['status' => false, 'msg' => "Username/Email is required", 'field' => 'username_email'];
    }
    
    if (empty($form_data['password'])) {
        return ['status' => false, 'msg' => "Password is required", 'field' => 'password'];
    }
    
    $user_check = checkUser($form_data);
    if (!$user_check['status']) {
        return ['status' => false, 'msg' => "Invalid credentials", 'field' => 'checkuser'];
    }
    
    $response['user'] = $user_check['user'];
    return $response;
}

function validateUpdateForm($form_data, $image_data) {
    $response = ['status' => true];
    
    if (empty($form_data['first_name'])) {
        return ['status' => false, 'msg' => "First name is required", 'field' => 'first_name'];
    }
    
    if (empty($form_data['last_name'])) {
        return ['status' => false, 'msg' => "Last name is required", 'field' => 'last_name'];
    }
    
    if (empty($form_data['username'])) {
        return ['status' => false, 'msg' => "Username is required", 'field' => 'username'];
    }
    
    if (isUsernameRegisteredByOther($form_data['username'])) {
        return ['status' => false, 'msg' => "Username is already taken", 'field' => 'username'];
    }
    
    if ($image_data['name']) {
        $type = strtolower(pathinfo($image_data['name'], PATHINFO_EXTENSION));
        $size = $image_data['size'] / 5000;
        
        if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
            return ['status' => false, 'msg' => "Only JPG, JPEG, PNG images are allowed", 'field' => 'profile_pic'];
        }
        
        if ($size > 5000) {
            return ['status' => false, 'msg' => "Image must be less than 5MB", 'field' => 'profile_pic'];
        }
    }
    
    return $response;
}

function validatePostImage($image_data) {
    $response = ['status' => true];
    
    if (empty($image_data['name'])) {
        return ['status' => false, 'msg' => "Please select an image", 'field' => 'post_img'];
    }
    
    $type = strtolower(pathinfo($image_data['name'], PATHINFO_EXTENSION));
    $size = $image_data['size'] / 10000;
    
    if (!in_array($type, ['jpg', 'jpeg', 'png'])) {
        return ['status' => false, 'msg' => "Only JPG, JPEG, PNG images are allowed", 'field' => 'post_img'];
    }
    
    if ($size > 10020) {
        return ['status' => false, 'msg' => "Image must be less than 10MB", 'field' => 'post_img'];
    }
    
    return $response;
}

// ==================== UI HELPER FUNCTIONS ====================
function showError($field) {
    if (isset($_SESSION['error']) && isset($_SESSION['error']['field']) && $field == $_SESSION['error']['field']) {
        ?>
        <div class="alert alert-danger alert-dismissible fade show my-2" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= htmlspecialchars($_SESSION['error']['msg']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php
    }
}

function showFormData($field) {
    if (isset($_SESSION['formdata'][$field])) {
        return htmlspecialchars($_SESSION['formdata'][$field]);
    }
    return '';
}

// ==================== SECURITY FUNCTIONS ====================
function sanitizeInput($input) {
    global $db;
    return mysqli_real_escape_string($db, htmlspecialchars(trim($input)));
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>