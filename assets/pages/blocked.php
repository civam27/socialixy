<?php
global $user;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Blocked</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #6b8cff 100%);
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        /* Animated background elements */
        .bg-bubbles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }

        .bg-bubbles div {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite;
        }

        .bg-bubbles div:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -150px;
            right: -150px;
            animation-delay: 0s;
        }

        .bg-bubbles div:nth-child(2) {
            width: 500px;
            height: 500px;
            bottom: -250px;
            left: -250px;
            animation-delay: 2s;
            animation-duration: 25s;
        }

        .bg-bubbles div:nth-child(3) {
            width: 200px;
            height: 200px;
            bottom: 50px;
            right: 10%;
            animation-delay: 4s;
            animation-duration: 15s;
        }

        .bg-bubbles div:nth-child(4) {
            width: 150px;
            height: 150px;
            top: 20%;
            left: 5%;
            animation-delay: 1s;
            animation-duration: 18s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            25% {
                transform: translateY(-50px) rotate(5deg);
            }
            50% {
                transform: translateY(20px) rotate(-5deg);
            }
            75% {
                transform: translateY(-20px) rotate(3deg);
            }
        }

        .login {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 2;
            padding: 20px;
        }

        .card-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1) inset;
            transform: translateY(0);
            animation: cardAppear 0.8s cubic-bezier(0.23, 1, 0.32, 1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.4);
        }

        @keyframes cardAppear {
            0% {
                opacity: 0;
                transform: translateY(50px) scale(0.95);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .card-header-custom {
            background: transparent;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
        }

        .logo-animation {
            animation: logoFloat 3s ease-in-out infinite;
            margin-bottom: 20px;
        }

        @keyframes logoFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        .logo-animation img {
            filter: drop-shadow(0 10px 20px rgba(102, 126, 234, 0.3));
            max-width: 180px;
            height: auto;
        }

        .warning-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: pulseWarning 2s infinite;
            box-shadow: 0 10px 25px rgba(255, 71, 87, 0.4);
        }

        @keyframes pulseWarning {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 10px 25px rgba(255, 71, 87, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 15px 35px rgba(255, 71, 87, 0.6);
            }
        }

        .warning-icon i {
            font-size: 32px;
            color: white;
        }

        .user-info {
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%);
            border-radius: 18px;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid rgba(102, 126, 234, 0.2);
            position: relative;
            overflow: hidden;
        }

        .user-info::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #667eea, #764ba2, #6b8cff);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }

        .user-detail {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            animation: slideIn 0.5s ease-out forwards;
            opacity: 0;
            transform: translateX(-10px);
        }

        .user-detail:nth-child(1) { animation-delay: 0.1s; }
        .user-detail:nth-child(2) { animation-delay: 0.2s; }
        .user-detail:nth-child(3) { animation-delay: 0.3s; }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .user-detail:last-child {
            border-bottom: none;
        }

        .detail-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .detail-icon i {
            color: white;
            font-size: 18px;
        }

        .detail-content {
            flex: 1;
        }

        .detail-label {
            font-size: 12px;
            color: #6c757d;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .detail-value {
            font-weight: 600;
            color: #2d3748;
            font-size: 15px;
        }

        .detail-value.email {
            font-size: 13px;
            word-break: break-all;
        }

        .blocked-badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 500;
            margin-top: 15px;
            animation: badgePulse 2s infinite;
        }

        @keyframes badgePulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.8;
                transform: scale(1.02);
            }
        }

        .blocked-badge i {
            margin-right: 8px;
            font-size: 16px;
        }

        .message-text {
            font-size: 18px;
            font-weight: 500;
            color: #2d3748;
            margin: 10px 0;
            line-height: 1.5;
            font-family: 'Poppins', sans-serif;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .btn-custom {
            flex: 1;
            padding: 14px 24px;
            border-radius: 14px;
            font-weight: 600;
            font-size: 15px;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-custom:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-custom i {
            font-size: 18px;
            transition: transform 0.3s ease;
        }

        .btn-custom:hover i {
            transform: translateX(3px);
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
            color: white;
            box-shadow: 0 10px 20px rgba(255, 71, 87, 0.3);
        }

        .btn-danger-custom:hover {
            background: linear-gradient(135deg, #ff4757 0%, #ff3838 100%);
            box-shadow: 0 15px 25px rgba(255, 71, 87, 0.4);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-custom {
            background: transparent;
            color: #667eea;
            border: 2px solid rgba(102, 126, 234, 0.3);
        }

        .btn-outline-custom:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            transform: translateY(-2px);
        }

        .support-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #6c757d;
            animation: fadeIn 1s ease-out 0.5s both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .support-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .support-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .card-custom {
                margin: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .user-detail {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>
    <!-- Animated background bubbles -->
    <div class="bg-bubbles">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
    </div>

    <div class="login">
        <div class="card-custom">
            <div class="card-header-custom">
                <div class="logo-animation">
                    <img src="assets/images/socialixy.png" alt="Socialixy" height="45">
                </div>
                
                <div class="warning-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            
            <div class="p-4">
                <h1 class="message-text text-center">
                    Account Access Restricted
                </h1>
                
                <div class="user-info">
                    <div class="user-detail">
                        <div class="detail-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Full Name</div>
                            <div class="detail-value"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></div>
                        </div>
                    </div>
                    
                    <div class="user-detail">
                        <div class="detail-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Email Address</div>
                            <div class="detail-value email"><?= htmlspecialchars($user['email']) ?></div>
                        </div>
                    </div>
                    
                    <div class="user-detail">
                        <div class="detail-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="detail-content">
                            <div class="detail-label">Account Status</div>
                            <div class="blocked-badge">
                                <i class="fas fa-lock"></i> Blocked by Administrator
                            </div>
                        </div>
                    </div>
                </div>

                <div class="support-link">
                    <i class="fas fa-headset me-1"></i> Need help? <a href="#">Contact Support</a>
                </div>

                <div class="action-buttons">
                    <a href="assets/php/actions.php?logout" class="btn-custom btn-danger-custom">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                    <a href="#" class="btn-custom btn-outline-custom">
                        <i class="fas fa-question-circle"></i> Learn More
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optional, for any interactive features) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>