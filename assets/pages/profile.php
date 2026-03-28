<?php
global $profile;
global $profile_post;
global $user;
?>
<div class="container col-md-9 col-sm-11 py-4">
    <!-- Profile Header with Glass Morphism Effect -->
    <div class="profile-header rounded-4 p-4 mb-4 shadow-lg" data-aos="fade-up">
        <div class="row g-4 align-items-center">
            <!-- Profile Image -->
            <div class="col-md-4 col-sm-12 text-center">
                <div class="profile-image-wrapper position-relative d-inline-block">
                    <img src="assets/images/profile/<?=$profile['profile_pic']?>"
                        class="profile-avatar rounded-circle shadow-lg border-4 border-white" 
                        alt="<?=htmlspecialchars($profile['first_name'])?>">
                    <?php if($user['id'] == $profile['id']): ?>
                    <a href="?editprofile" class="edit-profile-badge">
                        <i class="fas fa-camera"></i>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Profile Info -->
            <div class="col-md-8 col-sm-12">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div>
                        <h1 class="display-5 fw-bold mb-1 gradient-text">
                            <?=htmlspecialchars($profile['first_name'])?> <?=htmlspecialchars($profile['last_name'])?>
                        </h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-at me-1"></i>@<?=htmlspecialchars($profile['username'])?>
                        </p>
                    </div>
                    
                    <?php if($user['id'] != $profile['id'] && !checkBS($profile['id'])): ?>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary rounded-circle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end animate-dropdown">
                            <li>
                                <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#chatbox" 
                                   onclick="popchat(<?=$profile['id']?>)">
                                    <i class="fas fa-comment-dots me-2 text-primary"></i> Message
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="assets/php/actions.php?block=<?=$profile['id']?>&username=<?=$profile['username']?>">
                                    <i class="fas fa-ban me-2"></i> Block User
                                </a>
                            </li>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Stats Cards -->
                <?php if(!checkBS($profile['id'])): ?>
                <div class="stats-container d-flex gap-3 mb-4">
                    <div class="stat-card" data-bs-toggle="modal" data-bs-target="#posts_modal">
                        <div class="stat-number"><?=count($profile_post)?></div>
                        <div class="stat-label">Posts</div>
                    </div>
                    <div class="stat-card <?=count($profile['followers'])<1?'disabled':''?>" 
                         data-bs-toggle="modal" data-bs-target="#follower_list">
                        <div class="stat-number"><?=count($profile['followers'])?></div>
                        <div class="stat-label">Followers</div>
                    </div>
                    <div class="stat-card <?=count($profile['following'])<1?'disabled':''?>" 
                         data-bs-toggle="modal" data-bs-target="#following_list">
                        <div class="stat-number"><?=count($profile['following'])?></div>
                        <div class="stat-label">Following</div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Action Buttons -->
                <?php if($user['id'] != $profile['id']): ?>
                <div class="action-buttons">
                    <?php if(checkBlockStatus($user['id'], $profile['id'])): ?>
                    <button class="btn btn-gradient-danger px-4 unblockbtn" data-user-id='<?=$profile['id']?>'>
                        <i class="fas fa-user-check me-2"></i>Unblock
                    </button>
                    <?php elseif(checkBlockStatus($profile['id'], $user['id'])): ?>
                    <div class="alert alert-danger d-flex align-items-center mb-0" role="alert">
                        <i class="fas fa-ban me-2"></i>
                        <span>@<?=htmlspecialchars($profile['username'])?> has blocked you</span>
                    </div>
                    <?php elseif(checkFollowStatus($profile['id'])): ?>
                    <button class="btn btn-outline-danger px-4 unfollowbtn" data-user-id='<?=$profile['id']?>'>
                        <i class="fas fa-user-minus me-2"></i>Unfollow
                    </button>
                    <?php else: ?>
                    <button class="btn btn-gradient-primary px-4 followbtn" data-user-id='<?=$profile['id']?>'>
                        <i class="fas fa-user-plus me-2"></i>Follow
                    </button>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Posts Section -->
    <div class="posts-section" data-aos="fade-up" data-aos-delay="100">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="section-title mb-0">
                <i class="fas fa-images me-2 gradient-text"></i>Posts
            </h3>
            <?php if($user['id'] == $profile['id']): ?>
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addpost">
                <i class="fas fa-plus me-1"></i>Create Post
            </button>
            <?php endif; ?>
        </div>
        
        <?php if(checkBS($profile['id'])): ?>
        <div class="alert alert-warning text-center rounded-4 border-0 shadow-sm" role="alert">
            <i class="fas fa-eye-slash fa-2x mb-2 d-block"></i>
            <strong>Content Restricted</strong>
            <p class="mb-0">You are not allowed to view posts from this user</p>
        </div>
        <?php elseif(count($profile_post) < 1): ?>
        <div class="empty-state text-center py-5 rounded-4 bg-white shadow-sm">
            <i class="fas fa-camera-slash fa-4x text-muted opacity-50 mb-3"></i>
            <h5 class="fw-bold">No Posts Yet</h5>
            <p class="text-muted"><?=($user['id'] == $profile['id'])?'Start sharing your moments!':'This user hasn\'t posted anything yet'?></p>
            <?php if($user['id'] == $profile['id']): ?>
            <button class="btn btn-gradient-primary" data-bs-toggle="modal" data-bs-target="#addpost">
                <i class="fas fa-plus me-2"></i>Create Your First Post
            </button>
            <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="gallery-grid">
            <?php foreach($profile_post as $post):
                $likes = getLikes($post['id']);
            ?>
            <div class="gallery-item" data-aos="zoom-in" data-aos-delay="50">
                <img src="assets/images/posts/<?=$post['post_img']?>" 
                     class="gallery-img" 
                     data-bs-toggle="modal" 
                     data-bs-target="#postview<?=$post['id']?>"
                     alt="Post">
                <div class="gallery-overlay">
                    <div class="gallery-stats">
                        <span><i class="fas fa-heart text-danger"></i> <?=count($likes)?></span>
                        <span><i class="fas fa-comment"></i> <?=count(getComments($post['id']))?></span>
                    </div>
                </div>
            </div>
            
            <!-- Post Modal -->
            <div class="modal fade" id="postview<?=$post['id']?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0">
                        <div class="modal-body p-0">
                            <div class="row g-0">
                                <!-- Image Section -->
                                <div class="col-md-8 col-sm-12 post-image-container">
                                    <img src="assets/images/posts/<?=$post['post_img']?>" 
                                         class="w-100 h-100 object-fit-cover" 
                                         style="max-height: 80vh; object-fit: contain; background: #f8f9fa;"
                                         alt="Post">
                                </div>
                                
                                <!-- Comments Section -->
                                <div class="col-md-4 col-sm-12 d-flex flex-column bg-white">
                                    <!-- Post Header -->
                                    <div class="post-header d-flex align-items-center p-3 border-bottom">
                                        <img src="assets/images/profile/<?=$profile['profile_pic']?>" 
                                             class="rounded-circle me-2" height="40" width="40">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0 fw-bold">
                                                <?=htmlspecialchars($profile['first_name'])?> <?=htmlspecialchars($profile['last_name'])?>
                                            </h6>
                                            <small class="text-muted">@<?=htmlspecialchars($profile['username'])?></small>
                                        </div>
                                        <?php if(count($likes) > 0): ?>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-link text-muted" data-bs-toggle="dropdown">
                                                <i class="fas fa-heart text-danger"></i> <?=count($likes)?>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <?php foreach($likes as $like):
                                                    $lu = getUser($like['user_id']);
                                                ?>
                                                <li>
                                                    <a class="dropdown-item" href="?u=<?=$lu['username']?>">
                                                        <img src="assets/images/profile/<?=$lu['profile_pic']?>" 
                                                             class="rounded-circle me-2" height="30" width="30">
                                                        <?=htmlspecialchars($lu['first_name'])?> @<?=htmlspecialchars($lu['username'])?>
                                                    </a>
                                                </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Post Caption -->
                                    <?php if($post['post_text']): ?>
                                    <div class="post-caption p-3 border-bottom bg-light">
                                        <p class="mb-0"><?=nl2br(htmlspecialchars($post['post_text']))?></p>
                                        <small class="text-muted timeago" datetime="<?=$post['created_at']?>">
                                            <?=show_time($post['created_at'])?>
                                        </small>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <!-- Comments List -->
                                    <div class="comments-section flex-grow-1 overflow-auto p-3" 
                                         id="comment-section<?=$post['id']?>">
                                        <?php $comments = getComments($post['id']);
                                        if(count($comments) < 1): ?>
                                        <div class="text-center py-5">
                                            <i class="fas fa-comment-dots fa-3x text-muted opacity-25 mb-2"></i>
                                            <p class="text-muted mb-0">No comments yet</p>
                                            <small class="text-muted">Be the first to comment</small>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php foreach($comments as $comment):
                                            $cuser = getUser($comment['user_id']);
                                        ?>
                                        <div class="comment-item d-flex mb-3">
                                            <img src="assets/images/profile/<?=$cuser['profile_pic']?>" 
                                                 class="rounded-circle me-2 flex-shrink-0" height="32" width="32">
                                            <div class="comment-bubble flex-grow-1">
                                                <div class="comment-header">
                                                    <a href="?u=<?=$cuser['username']?>" class="fw-bold text-decoration-none text-dark">
                                                        @<?=htmlspecialchars($cuser['username'])?>
                                                    </a>
                                                    <small class="text-muted ms-2 timeago" datetime="<?=$comment['created_at']?>">
                                                        <?=show_time($comment['created_at'])?>
                                                    </small>
                                                </div>
                                                <p class="mb-0"><?=nl2br(htmlspecialchars($comment['comment']))?></p>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    
                                    <!-- Comment Input -->
                                    <?php if(checkFollowStatus($profile['id']) || $profile['id'] == $user['id']): ?>
                                    <div class="comment-input-container p-3 border-top bg-white">
                                        <div class="input-group">
                                            <input type="text" class="form-control border-0 bg-light rounded-pill comment-input" 
                                                   placeholder="Write a comment..." autocomplete="off">
                                            <button class="btn btn-gradient-primary rounded-pill px-4 add-comment" 
                                                    data-cs="comment-section<?=$post['id']?>" 
                                                    data-post-id="<?=$post['id']?>" 
                                                    type="button">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <div class="comment-restricted p-3 text-center border-top bg-light">
                                        <i class="fas fa-lock me-1"></i>
                                        <small>Follow this user to comment</small>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Followers Modal -->
<div class="modal fade" id="follower_list" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header bg-gradient-primary text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-users me-2"></i>Followers
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if(count($profile['followers']) > 0): ?>
                    <?php foreach($profile['followers'] as $f):
                        $fuser = getUser($f['follower_id']);
                        $fbtn = '';
                        if(checkFollowStatus($f['follower_id'])):
                            $fbtn = '<button class="btn btn-sm btn-outline-danger unfollowbtn" data-user-id='.$fuser['id'].'>Unfollow</button>';
                        elseif($user['id'] != $f['follower_id']):
                            $fbtn = '<button class="btn btn-sm btn-gradient-primary followbtn" data-user-id='.$fuser['id'].'>Follow</button>';
                        endif;
                    ?>
                    <div class="user-list-item d-flex align-items-center justify-content-between p-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <img src="assets/images/profile/<?=$fuser['profile_pic']?>" 
                                 class="rounded-circle" height="48" width="48">
                            <div>
                                <a href="?u=<?=$fuser['username']?>" class="text-decoration-none">
                                    <h6 class="mb-0 fw-bold text-dark">
                                        <?=htmlspecialchars($fuser['first_name'])?> <?=htmlspecialchars($fuser['last_name'])?>
                                    </h6>
                                    <small class="text-muted">@<?=htmlspecialchars($fuser['username'])?></small>
                                </a>
                            </div>
                        </div>
                        <?=$fbtn?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-user-friends fa-4x text-muted opacity-25 mb-3"></i>
                    <p class="text-muted mb-0">No followers yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Following Modal -->
<div class="modal fade" id="following_list" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header bg-gradient-primary text-white border-0">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-user-friends me-2"></i>Following
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <?php if(count($profile['following']) > 0): ?>
                    <?php foreach($profile['following'] as $f):
                        $fuser = getUser($f['user_id']);
                        $fbtn = '';
                        if(checkFollowStatus($f['user_id'])):
                            $fbtn = '<button class="btn btn-sm btn-outline-danger unfollowbtn" data-user-id='.$fuser['id'].'>Unfollow</button>';
                        elseif($user['id'] != $f['user_id']):
                            $fbtn = '<button class="btn btn-sm btn-gradient-primary followbtn" data-user-id='.$fuser['id'].'>Follow</button>';
                        endif;
                    ?>
                    <div class="user-list-item d-flex align-items-center justify-content-between p-3 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <img src="assets/images/profile/<?=$fuser['profile_pic']?>" 
                                 class="rounded-circle" height="48" width="48">
                            <div>
                                <a href="?u=<?=$fuser['username']?>" class="text-decoration-none">
                                    <h6 class="mb-0 fw-bold text-dark">
                                        <?=htmlspecialchars($fuser['first_name'])?> <?=htmlspecialchars($fuser['last_name'])?>
                                    </h6>
                                    <small class="text-muted">@<?=htmlspecialchars($fuser['username'])?></small>
                                </a>
                            </div>
                        </div>
                        <?=$fbtn?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-user-plus fa-4x text-muted opacity-25 mb-3"></i>
                    <p class="text-muted mb-0">Not following anyone yet</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
    /* Profile Header */
    .profile-header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .profile-header:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15) !important;
    }
    
    .profile-avatar {
        width: 170px;
        height: 170px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .profile-avatar:hover {
        transform: scale(1.02);
    }
    
    .edit-profile-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid white;
    }
    
    .edit-profile-badge:hover {
        transform: scale(1.1);
        color: white;
    }
    
    .gradient-text {
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    /* Stats Cards */
    .stats-container {
        display: flex;
        gap: 1rem;
    }
    
    .stat-card {
        background: linear-gradient(135deg, #f8f9ff, #f0f3ff);
        padding: 0.75rem 1.5rem;
        border-radius: 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        min-width: 100px;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
    }
    
    .stat-card.disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .stat-number {
        font-size: 1.8rem;
        font-weight: bold;
        color: #667eea;
        line-height: 1;
    }
    
    .stat-label {
        font-size: 0.75rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    /* Gallery Grid */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1rem;
    }
    
    .gallery-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        cursor: pointer;
        aspect-ratio: 1;
    }
    
    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .gallery-item:hover .gallery-img {
        transform: scale(1.05);
    }
    
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }
    
    .gallery-stats {
        display: flex;
        gap: 1.5rem;
        color: white;
        font-weight: bold;
    }
    
    .gallery-stats span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    /* Buttons */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .btn-gradient-danger {
        background: linear-gradient(135deg, #ff6b6b, #ff4757);
        color: white;
        border: none;
    }
    
    .btn-gradient-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
        color: white;
    }
    
    /* Comment Styles */
    .comment-item {
        animation: fadeInUp 0.3s ease;
    }
    
    .comment-bubble {
        background: #f1f3f5;
        padding: 8px 12px;
        border-radius: 18px;
        border-bottom-left-radius: 4px;
    }
    
    .comment-header a {
        font-size: 0.85rem;
    }
    
    .comment-header small {
        font-size: 0.7rem;
    }
    
    .comment-bubble p {
        font-size: 0.85rem;
        line-height: 1.4;
    }
    
    .comment-input-container .input-group {
        background: #f8f9fa;
        border-radius: 50px;
    }
    
    .comment-input {
        background: transparent;
        font-size: 0.9rem;
    }
    
    .comment-input:focus {
        background: transparent;
        box-shadow: none;
    }
    
    /* Empty State */
    .empty-state {
        animation: fadeIn 0.5s ease;
    }
    
    /* Animations */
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
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .animate-dropdown {
        animation: fadeInUp 0.2s ease;
    }
    
    /* User List Items */
    .user-list-item {
        transition: background 0.3s ease;
    }
    
    .user-list-item:hover {
        background: #f8f9ff;
    }
    
    /* Section Title */
    .section-title {
        position: relative;
        display: inline-block;
    }
    
    .section-title:after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 50%;
        height: 2px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 2px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .profile-avatar {
            width: 130px;
            height: 130px;
        }
        
        .stat-card {
            min-width: 80px;
            padding: 0.5rem 1rem;
        }
        
        .stat-number {
            font-size: 1.3rem;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }
        
        .display-5 {
            font-size: 1.5rem;
        }
    }
</style>