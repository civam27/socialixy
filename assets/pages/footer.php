<?php if(isset($_SESSION['Auth'])){ ?>
<!-- Add Post Modal - Enhanced -->
<div class="modal fade" id="addpost" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 glass-effect">
            <div class="modal-header border-0 bg-gradient-primary text-white">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-plus-circle me-2"></i>Create New Post
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="post-preview mb-4" id="imagePreviewContainer" style="display:none;">
                    <div class="position-relative">
                        <img src="" id="post_img" class="w-100 rounded-3 border shadow-sm" alt="Preview">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" id="removeImage">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                
                <form method="post" action="assets/php/actions.php?addpost" enctype="multipart/form-data" id="postForm">
                    <div class="upload-area mb-4 p-4 text-center rounded-3 border-2 border-dashed" id="uploadArea">
                        <i class="fas fa-cloud-upload-alt fa-3x text-gradient mb-3"></i>
                        <h6 class="fw-bold">Drag & Drop or Click to Upload</h6>
                        <p class="text-muted small mb-3">Support: JPG, PNG, GIF (Max 10MB)</p>
                        <input class="form-control d-none" name="post_img" type="file" id="select_post_img" accept="image/*">
                        <button type="button" class="btn btn-outline-primary btn-sm" id="browseBtn">
                            <i class="fas fa-folder-open me-2"></i>Browse Files
                        </button>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small text-uppercase">Caption</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0">
                                <i class="fas fa-quote-right text-primary"></i>
                            </span>
                            <textarea name="post_text" class="form-control border-0 bg-light" id="exampleFormControlTextarea1" rows="2" placeholder="What's on your mind?"></textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="button" class="flex-fill btn btn-light" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="flex-fill btn btn-primary btn-gradient">
                            <i class="fas fa-paper-plane me-2"></i>Post
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Notifications Offcanvas - Enhanced -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="notification_sidebar" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header bg-gradient-primary text-white">
        <h5 class="offcanvas-title fw-bold">
            <i class="fas fa-bell me-2"></i>Notifications
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 bg-light">
        <?php
        $notifications = getNotifications();
        if(count($notifications) > 0) {
            foreach($notifications as $not){
                $time = $not['created_at'];
                $fuser = getUser($not['from_user_id']);
                $post='';
                if($not['post_id']){
                    $post='data-bs-toggle="modal" data-bs-target="#postview'.$not['post_id'].'"';
                }
        ?>
        <div class="notification-item <?=$not['read_status']==0?'unread':''?> p-3 border-bottom" <?=$post?>>
            <div class="d-flex align-items-center gap-3">
                <div class="position-relative">
                    <img src="assets/images/profile/<?=$fuser['profile_pic']?>" alt="" height="48" width="48" class="rounded-circle border border-2 <?=$not['read_status']==0?'border-primary':'border-light'?>">
                    <?php if($not['read_status']==0){ ?>
                    <span class="position-absolute top-0 start-100 translate-middle p-2 bg-primary border border-light rounded-circle">
                        <span class="visually-hidden">New</span>
                    </span>
                    <?php } ?>
                </div>
                <div class="flex-grow-1">
                    <a href='?u=<?=$fuser['username']?>' class="text-decoration-none">
                        <h6 class="fw-bold mb-1 text-dark"><?=$fuser['first_name']?> <?=$fuser['last_name']?></h6>
                    </a>
                    <p class="mb-1 small <?=$not['read_status']?'text-muted':'text-dark'?>">
                        @<?=$fuser['username']?> <?=$not['message']?>
                    </p>
                    <time class="small text-muted timeago" datetime="<?=$time?>"></time>
                </div>
                <?php if($not['read_status']==2){ ?>
                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">
                    <i class="fas fa-trash-alt me-1"></i>Deleted
                </span>
                <?php } ?>
            </div>
        </div>
        <?php 
            }
        } else { 
        ?>
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-bell-slash fa-4x text-muted opacity-50"></i>
            </div>
            <h6 class="fw-bold text-muted">No Notifications Yet</h6>
            <p class="small text-muted">We'll notify you when something happens</p>
        </div>
        <?php } ?>
    </div>
</div>

<!-- Messages Offcanvas - Enhanced -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="message_sidebar" aria-labelledby="offcanvasExampleLabel">
    <div class="offcanvas-header bg-gradient-primary text-white">
        <h5 class="offcanvas-title fw-bold">
            <i class="fas fa-comments me-2"></i>Messages
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 bg-light" id="chatlist">
        <!-- Messages will be loaded here -->
    </div>
</div>

<!-- Chat Modal - Enhanced -->
<div class="modal fade" id="chatbox" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0">
            <div class="modal-header bg-gradient-primary text-white border-0">
                <a href="" id="cplink" class="text-decoration-none text-white d-flex align-items-center gap-2">
                    <img src="assets/images/profile/default_profile.jpg" id="chatter_pic" height="45" width="45" class="rounded-circle border border-2 border-white">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="chatter_name"></h5>
                        <small class="opacity-75">@<span id="chatter_username">loading..</span></small>
                    </div>
                </a>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-0" style="height: 400px; overflow-y: auto;" id="chatMessages">
                <div class="d-flex flex-column-reverse p-3" id="user_chat">
                    loading..
                </div>
            </div>
            
            <div class="modal-footer border-0 bg-light p-3" id="blerror" style="display:none">
                <div class="alert alert-danger w-100 mb-0 d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    You are not allowed to send messages to this user anymore
                </div>
            </div>
            
            <div class="p-3 bg-white border-top" id="msgsender">
                <div class="input-group">
                    <input type="text" class="form-control border-0 bg-light rounded-start-pill" id="msginput" placeholder="Type your message..." aria-label="Message">
                    <button class="btn btn-primary rounded-end-pill px-4" id="sendmsg" data-user-id="0" type="button">
                        <i class="fas fa-paper-plane me-2"></i>Send
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php } ?>

<!-- Styles -->
<style>
    /* Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap');
    
    /* Font Awesome */
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
    
    /* Base Styles */
    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }
    
    /* Glass Effect */
    .glass-effect {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 32px rgba(31, 38, 135, 0.15);
    }
    
    /* Gradient Backgrounds */
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .text-gradient {
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .btn-gradient {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
    }
    
    /* Modal Animations */
    .modal.fade .modal-dialog {
        transform: scale(0.8);
        transition: transform 0.3s ease;
    }
    
    .modal.show .modal-dialog {
        transform: scale(1);
    }
    
    .modal-content {
        animation: slideInUp 0.3s ease;
    }
    
    @keyframes slideInUp {
        from {
            transform: translateY(30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    /* Upload Area */
    .border-dashed {
        border-style: dashed !important;
        border-color: #dee2e6 !important;
    }
    
    .upload-area {
        background: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .upload-area:hover {
        background: linear-gradient(135deg, #f8f9ff, #f0f3ff);
        border-color: #667eea !important;
    }
    
    .upload-area:hover i {
        transform: translateY(-5px);
    }
    
    .upload-area i {
        transition: transform 0.3s ease;
    }
    
    /* Notifications */
    .notification-item {
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    
    .notification-item:hover {
        background: linear-gradient(135deg, #f8f9ff, #f0f3ff);
        transform: translateX(5px);
    }
    
    .notification-item.unread {
        background: linear-gradient(135deg, #f0f3ff, #e8ecff);
    }
    
    .notification-item.unread::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        animation: pulseLine 2s infinite;
    }
    
    @keyframes pulseLine {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    /* Chat Messages */
    .chat-message {
        animation: fadeInMessage 0.3s ease;
        margin-bottom: 1rem;
    }
    
    @keyframes fadeInMessage {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .message-bubble {
        max-width: 70%;
        padding: 10px 15px;
        border-radius: 18px;
        position: relative;
        word-wrap: break-word;
    }
    
    .message-bubble.sent {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-bottom-right-radius: 4px;
    }
    
    .message-bubble.received {
        background: #f1f3f5;
        color: #2d3748;
        border-bottom-left-radius: 4px;
    }
    
    /* Offcanvas Customization */
    .offcanvas {
        background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
    }
    
    .offcanvas-header {
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .offcanvas-body {
        background: rgba(255,255,255,0.9);
        backdrop-filter: blur(10px);
    }
    
    /* Loading Animation */
    .loading-spinner {
        width: 40px;
        height: 40px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }
    
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    /* Image Preview */
    #imagePreviewContainer {
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    #removeImage {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    #imagePreviewContainer:hover #removeImage {
        opacity: 1;
    }
    
    /* Scrollbar Customization */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #764ba2, #667eea);
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .message-bubble {
            max-width: 85%;
        }
        
        .modal-dialog {
            margin: 10px;
        }
    }
</style>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/jquery.timeago.js"></script>
<script src="assets/js/custom.js?v=<?=time()?>"></script>

<script>
    $(document).ready(function() {
        // Image upload preview
        $('#select_post_img').change(function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#post_img').attr('src', e.target.result);
                    $('#imagePreviewContainer').fadeIn();
                    $('#uploadArea').hide();
                }
                reader.readAsDataURL(file);
            }
        });
        
        // Browse button click
        $('#browseBtn').click(function() {
            $('#select_post_img').click();
        });
        
        // Remove image
        $('#removeImage').click(function() {
            $('#select_post_img').val('');
            $('#imagePreviewContainer').fadeOut();
            $('#uploadArea').fadeIn();
        });
        
        // Drag and drop
        const dropZone = $('#uploadArea');
        
        dropZone.on('dragover', function(e) {
            e.preventDefault();
            $(this).addClass('border-primary bg-primary bg-opacity-10');
        });
        
        dropZone.on('dragleave', function(e) {
            e.preventDefault();
            $(this).removeClass('border-primary bg-primary bg-opacity-10');
        });
        
        dropZone.on('drop', function(e) {
            e.preventDefault();
            $(this).removeClass('border-primary bg-primary bg-opacity-10');
            
            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                $('#select_post_img')[0].files = files;
                $('#select_post_img').trigger('change');
            }
        });
        
        // Auto-resize textarea
        $('#exampleFormControlTextarea1').on('input', function() {
            this.style.height = 'auto';
            this.style.height = (this.scrollHeight) + 'px';
        });
        
        // Mark notifications as read on click
        $('.notification-item').click(function() {
            $(this).removeClass('unread');
            $(this).find('.position-absolute').fadeOut();
        });
        
        // Initialize timeago
        $('.timeago').timeago();
    });
</script>

</body>
</html>