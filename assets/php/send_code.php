<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Create an instance
$mail = new PHPMailer(true);

/**
 * Send email with professional HTML template
 * @param string $email Recipient email address
 * @param string $subject Email subject
 * @param string $code Verification code
 * @param string $type Email type (verification, password_reset, welcome)
 * @return array ['success' => bool, 'message' => string]
 */
function sendCode($email, $subject, $code, $type = 'verification') {
    global $mail;
    
    try {
        // Server settings - Production ready
        $mail->SMTPDebug = SMTP::DEBUG_OFF; // Disable debug in production
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ashwathaama22@gmail.com';
        $mail->Password   = 'vxdwrpzxtwewoxyx';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        
        // Timeout settings
        $mail->Timeout = 30;
        
        // Recipients
        $mail->setFrom('noreply@socialixy.com', 'Socialixy');
        $mail->addAddress($email);
        $mail->addReplyTo('support@socialixy.com', 'Socialixy Support');
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        
        // Get email template based on type
        $mail->Body = getEmailTemplate($type, $code, $email);
        $mail->AltBody = strip_tags(getEmailTemplate($type, $code, $email));
        
        $mail->send();
        
        return [
            'success' => true,
            'message' => 'Email sent successfully!'
        ];
        
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return [
            'success' => false,
            'message' => "Message could not be sent. Please try again later."
        ];
    }
}

/**
 * Get professional email template
 * @param string $type Email type (verification, password_reset, welcome)
 * @param string $code Verification code
 * @param string $email Recipient email
 * @return string HTML email template
 */
function getEmailTemplate($type, $code, $email = '') {
    $company_name = 'Socialixy';
    $company_url = 'https://socialixy.com';
    $current_year = date('Y');
    
    $templates = [
        'verification' => [
            'title' => 'Verify Your Email Address',
            'subtitle' => 'Welcome to Socialixy!',
            'message' => 'Thank you for signing up! Please verify your email address to get started with Socialixy.',
            'button_text' => 'Verify Email',
            'button_color' => '#667eea',
            'extra_info' => 'This code will expire in 10 minutes.'
        ],
        'password_reset' => [
            'title' => 'Reset Your Password',
            'subtitle' => 'Password Reset Request',
            'message' => 'We received a request to reset your password. Use the code below to create a new password.',
            'button_text' => 'Reset Password',
            'button_color' => '#f59e0b',
            'extra_info' => 'If you didn\'t request this, you can safely ignore this email.'
        ],
        'welcome' => [
            'title' => 'Welcome to Socialixy!',
            'subtitle' => 'You\'re all set!',
            'message' => 'Your account has been successfully verified. Start connecting with friends and sharing moments!',
            'button_text' => 'Start Exploring',
            'button_color' => '#10b981',
            'extra_info' => 'We\'re excited to have you on board!'
        ]
    ];
    
    $template = $templates[$type] ?? $templates['verification'];
    
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$template['title']} - {$company_name}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
        }
        
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            animation: fadeInUp 0.5s ease;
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
        
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        
        .email-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .email-header p {
            font-size: 16px;
            opacity: 0.9;
        }
        
        .email-body {
            padding: 40px 30px;
        }
        
        .welcome-text {
            font-size: 18px;
            margin-bottom: 20px;
            color: #374151;
        }
        
        .code-container {
            background: linear-gradient(135deg, #f8f9ff 0%, #f0f3ff 100%);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            margin: 30px 0;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .verification-code {
            font-size: 42px;
            font-weight: bold;
            letter-spacing: 8px;
            color: #667eea;
            font-family: 'Courier New', monospace;
            background: white;
            display: inline-block;
            padding: 15px 30px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin: 10px 0;
        }
        
        .button {
            display: inline-block;
            background: {$template['button_color']};
            color: white;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-weight: 600;
            margin: 20px 0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .info-text {
            color: #6b7280;
            font-size: 14px;
            margin: 20px 0;
            padding: 15px;
            background: #f9fafb;
            border-radius: 12px;
        }
        
        .email-footer {
            background: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        
        .social-links {
            margin: 20px 0;
        }
        
        .social-links a {
            color: #6b7280;
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.2s ease;
        }
        
        .social-links a:hover {
            color: #667eea;
        }
        
        .copyright {
            color: #9ca3af;
            font-size: 12px;
            margin-top: 20px;
        }
        
        @media (max-width: 600px) {
            .email-body {
                padding: 30px 20px;
            }
            
            .verification-code {
                font-size: 32px;
                letter-spacing: 4px;
                padding: 12px 24px;
            }
            
            .email-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>{$template['title']}</h1>
            <p>{$template['subtitle']}</p>
        </div>
        
        <div class="email-body">
            <div class="welcome-text">
                Hello <strong>{$email}</strong>!
            </div>
            
            <p>{$template['message']}</p>
            
            <div class="code-container">
                <div style="font-size: 14px; color: #6b7280; margin-bottom: 10px;">Your verification code is:</div>
                <div class="verification-code">{$code}</div>
                <div class="info-text">
                    <i class="fas fa-clock" style="margin-right: 5px;"></i>
                    {$template['extra_info']}
                </div>
            </div>
            
            <div style="text-align: center;">
                <a href="{$company_url}/verify?code={$code}&email={$email}" class="button">
                    {$template['button_text']}
                </a>
            </div>
            
            <div class="info-text">
                <strong>💡 Pro Tip:</strong> If the button doesn't work, simply copy and paste the code above into the verification form.
            </div>
        </div>
        
        <div class="email-footer">
            <div class="social-links">
                <a href="{$company_url}/about">About</a>
                <a href="{$company_url}/privacy">Privacy</a>
                <a href="{$company_url}/terms">Terms</a>
                <a href="{$company_url}/support">Support</a>
            </div>
            <div class="copyright">
                © {$current_year} {$company_name}. All rights reserved.<br>
                <small>This email was sent to {$email}</small>
            </div>
        </div>
    </div>
</body>
</html>
HTML;
}

/**
 * Send welcome email after successful verification
 */
function sendWelcomeEmail($email, $name) {
    global $mail;
    
    try {
        $mail->clearAddresses();
        $mail->addAddress($email);
        $mail->Subject = 'Welcome to Socialixy! 🎉';
        $mail->Body = getWelcomeTemplate($name, $email);
        $mail->AltBody = "Welcome to Socialixy, {$name}! Start connecting with friends and sharing moments.";
        
        $mail->send();
        return ['success' => true, 'message' => 'Welcome email sent'];
    } catch (Exception $e) {
        error_log("Welcome email error: {$mail->ErrorInfo}");
        return ['success' => false, 'message' => 'Could not send welcome email'];
    }
}

/**
 * Get welcome email template
 */
function getWelcomeTemplate($name, $email) {
    $company_name = 'Socialixy';
    $current_year = date('Y');
    
    return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {$company_name}!</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            text-align: center;
            color: white;
        }
        .content {
            padding: 40px;
            text-align: center;
        }
        .button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 50px;
            margin-top: 20px;
        }
        .footer {
            background: #f9fafb;
            padding: 30px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Welcome to {$company_name}! 🎉</h1>
        </div>
        <div class="content">
            <h2>Hello {$name}!</h2>
            <p>Your account has been successfully verified. We're excited to have you on board!</p>
            <p>Start connecting with friends, sharing moments, and discovering amazing content.</p>
            <a href="https://socialixy.com" class="button">Start Exploring →</a>
        </div>
        <div class="footer">
            <p>© {$current_year} {$company_name}. All rights reserved.</p>
            <small>Questions? Contact us at support@socialixy.com</small>
        </div>
    </div>
</body>
</html>
HTML;
}

/**
 * Log email sending attempts for debugging
 */
function logEmailAttempt($email, $type, $status, $message = '') {
    $log_file = 'logs/email_log.txt';
    $log_dir = dirname($log_file);
    
    if(!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $log_entry = "[{$timestamp}] {$type} - {$email} - {$status} - {$message}\n";
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}