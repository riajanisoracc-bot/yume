<?php
/**
 * Email Configuration for NovaDonghua
 * Using custom email server with SSL/TLS
 */

// Email Server Settings
define('SMTP_HOST', 'mail.novadonghua.top');
define('SMTP_PORT', 465); // SSL Port
define('SMTP_USERNAME', 'support@novadonghua.top');
define('SMTP_PASSWORD', 'YOUR_EMAIL_PASSWORD_HERE'); // Replace with actual password
define('SMTP_ENCRYPTION', 'ssl'); // Use 'ssl' for port 465
define('SMTP_FROM_EMAIL', 'support@novadonghua.top');
define('SMTP_FROM_NAME', 'NovaDonghua Support');
define('SMTP_REPLY_TO', 'support@novadonghua.top');

// Email Settings
define('EMAIL_DEBUG', false); // Set to true for debugging
define('EMAIL_CHARSET', 'UTF-8');

/**
 * Send email using PHPMailer or fallback to PHP mail()
 * 
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $body HTML body
 * @param string $recipientName Recipient name (optional)
 * @return array ['success' => bool, 'message' => string]
 */
function sendEmail($to, $subject, $body, $recipientName = '') {
    // Check if PHPMailer is available
    if (!file_exists('vendor/autoload.php')) {
        // Fallback to PHP mail() function
        return sendEmailFallback($to, $subject, $body, $recipientName);
    }
    
    require_once 'vendor/autoload.php';
    
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        if (EMAIL_DEBUG) {
            $mail->SMTPDebug = 2; // Enable verbose debug output
        }
        
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_ENCRYPTION;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = EMAIL_CHARSET;
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to, $recipientName);
        $mail->addReplyTo(SMTP_REPLY_TO, SMTP_FROM_NAME);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        
        // Plain text alternative
        $mail->AltBody = strip_tags($body);
        
        $mail->send();
        
        return [
            'success' => true,
            'message' => 'Email sent successfully'
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => EMAIL_DEBUG ? "Email Error: {$mail->ErrorInfo}" : 'Failed to send email. Please try again later.'
        ];
    }
}

/**
 * Fallback email sending using PHP mail()
 * 
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $body HTML body
 * @param string $recipientName Recipient name (optional)
 * @return array ['success' => bool, 'message' => string]
 */
function sendEmailFallback($to, $subject, $body, $recipientName = '') {
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SMTP_FROM_NAME . " <" . SMTP_FROM_EMAIL . ">" . "\r\n";
    $headers .= "Reply-To: " . SMTP_REPLY_TO . "\r\n";
    
    if (mail($to, $subject, $body, $headers)) {
        return [
            'success' => true,
            'message' => 'Email sent successfully'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Failed to send email. Please try again later.'
        ];
    }
}

/**
 * Get email template
 * 
 * @param string $type Template type (password_reset, welcome, etc)
 * @param array $data Data to populate template
 * @return string HTML template
 */
function getEmailTemplate($type, $data = []) {
    $baseStyle = "
        <style>
            body { 
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
                line-height: 1.6; 
                color: #333; 
                margin: 0;
                padding: 0;
                background-color: #f4f4f4;
            }
            .email-container { 
                max-width: 600px; 
                margin: 20px auto; 
                background: #ffffff;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            }
            .header { 
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                color: white; 
                padding: 30px 20px; 
                text-align: center; 
            }
            .header h1 {
                margin: 0;
                font-size: 28px;
            }
            .content { 
                padding: 30px; 
                background: #ffffff;
            }
            .content p {
                margin: 15px 0;
            }
            .button { 
                display: inline-block; 
                padding: 14px 35px; 
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                color: white !important; 
                text-decoration: none; 
                border-radius: 8px; 
                margin: 20px 0;
                font-weight: 600;
                text-align: center;
            }
            .button:hover {
                opacity: 0.9;
            }
            .info-box {
                background: #f8f9fa;
                border-left: 4px solid #667eea;
                padding: 15px;
                margin: 20px 0;
                border-radius: 4px;
            }
            .footer { 
                text-align: center; 
                padding: 20px;
                background: #f8f9fa;
                color: #999; 
                font-size: 13px; 
                border-top: 1px solid #e0e0e0;
            }
            .footer a {
                color: #667eea;
                text-decoration: none;
            }
            .link-box {
                background: #f8f9fa;
                padding: 15px;
                border-radius: 5px;
                word-break: break-all;
                margin: 15px 0;
                font-size: 13px;
                color: #666;
            }
        </style>
    ";
    
    $templates = [
        'password_reset' => "
            <html>
            <head>{$baseStyle}</head>
            <body>
                <div class='email-container'>
                    <div class='header'>
                        <h1>🔐 Password Reset Request</h1>
                    </div>
                    <div class='content'>
                        <p>Hello <strong>{$data['username']}</strong>,</p>
                        <p>We received a request to reset your password for your <strong>NovaDonghua</strong> account.</p>
                        <p>Click the button below to reset your password:</p>
                        <p style='text-align: center;'>
                            <a href='{$data['reset_link']}' class='button'>Reset My Password</a>
                        </p>
                        <p>Or copy and paste this link into your browser:</p>
                        <div class='link-box'>{$data['reset_link']}</div>
                        <div class='info-box'>
                            <strong>⏰ Important:</strong> This link will expire in <strong>1 hour</strong> for security reasons.
                        </div>
                        <p>If you didn't request a password reset, please ignore this email or contact support if you have concerns.</p>
                        <p>Best regards,<br><strong>NovaDonghua Team</strong></p>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " NovaDonghua. All rights reserved.</p>
                        <p><a href='https://novadonghua.top'>Visit Our Website</a> | <a href='mailto:support@novadonghua.top'>Contact Support</a></p>
                    </div>
                </div>
            </body>
            </html>
        ",
        
        'welcome' => "
            <html>
            <head>{$baseStyle}</head>
            <body>
                <div class='email-container'>
                    <div class='header'>
                        <h1>🎉 Welcome to NovaDonghua!</h1>
                    </div>
                    <div class='content'>
                        <p>Hello <strong>{$data['username']}</strong>,</p>
                        <p>Welcome to <strong>NovaDonghua</strong>! We're excited to have you join our community of Donghua enthusiasts.</p>
                        <p>Your account has been successfully created and you can now:</p>
                        <ul style='line-height: 2;'>
                            <li>📺 Watch unlimited Donghua episodes</li>
                            <li>🔖 Bookmark your favorite series</li>
                            <li>⬇️ Download episodes for offline viewing</li>
                            <li>🔔 Get notifications for new releases</li>
                        </ul>
                        <p style='text-align: center;'>
                            <a href='https://novadonghua.top' class='button'>Start Watching Now</a>
                        </p>
                        <p>If you have any questions, feel free to contact our support team.</p>
                        <p>Happy watching!<br><strong>NovaDonghua Team</strong></p>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " NovaDonghua. All rights reserved.</p>
                        <p><a href='https://novadonghua.top'>Visit Our Website</a> | <a href='mailto:support@novadonghua.top'>Contact Support</a></p>
                    </div>
                </div>
            </body>
            </html>
        ",
        
        'password_changed' => "
            <html>
            <head>{$baseStyle}</head>
            <body>
                <div class='email-container'>
                    <div class='header'>
                        <h1>✅ Password Changed Successfully</h1>
                    </div>
                    <div class='content'>
                        <p>Hello <strong>{$data['username']}</strong>,</p>
                        <p>This email confirms that your password for your <strong>NovaDonghua</strong> account has been successfully changed.</p>
                        <div class='info-box'>
                            <strong>📅 Changed on:</strong> {$data['date']}<br>
                            <strong>🌐 IP Address:</strong> {$data['ip']}
                        </div>
                        <p>If you didn't make this change, please contact our support team immediately at <a href='mailto:support@novadonghua.top'>support@novadonghua.top</a></p>
                        <p>For security reasons, we recommend:</p>
                        <ul>
                            <li>Using a strong, unique password</li>
                            <li>Not sharing your password with anyone</li>
                            <li>Changing your password regularly</li>
                        </ul>
                        <p>Best regards,<br><strong>NovaDonghua Security Team</strong></p>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " NovaDonghua. All rights reserved.</p>
                        <p><a href='https://novadonghua.top'>Visit Our Website</a> | <a href='mailto:support@novadonghua.top'>Contact Support</a></p>
                    </div>
                </div>
            </body>
            </html>
        "
    ];
    
    return $templates[$type] ?? '';
}
?>