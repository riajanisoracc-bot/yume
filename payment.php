<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

$user = getCurrentUser();
$userId = $user['id'];

// Get plan from URL
$plan = $_GET['plan'] ?? 'monthly';

// Plan pricing
$plans = [
    'monthly' => [
        'name' => 'Monthly Premium',
        'price' => 49Rs,
        'duration' => '1 month',
        'icon' => 'calendar-alt',
        'features' => ['No ads', 'HD quality', 'Watch history', 'Continue watching', 'Email notifications']
    ],
    'yearly' => [
        'name' => 'Yearly Premium',
        'price' => 89Rs,
        'duration' => '1 year',
        'icon' => 'calendar-check',
        'features' => ['No ads', 'HD quality', 'Watch history', 'Continue watching', 'Email notifications', 'Verified badge', 'Custom frame']
    ],
    'lifetime' => [
        'name' => 'Lifetime Premium',
        'price' => 199.99Rs,
        'duration' => 'Lifetime',
        'icon' => 'crown',
        'features' => ['No ads', 'HD quality', 'Watch history', 'Continue watching', 'Email notifications', 'Verified badge', 'Custom frame', 'Priority support']
    ]
];

if (!isset($plans[$plan])) {
    header('Location: membership.php');
    exit;
}

$selectedPlan = $plans[$plan];

$page_title = 'Payment - ' . $selectedPlan['name'];
require_once 'header.php';
?>

<style>
/* ========================================
   PAYMENT PAGE - COMPLETE RESPONSIVE CSS
   ======================================== */

/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Base Styles */
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    line-height: 1.6;
    color: #333;
    background: #f8f9fa;
}

body.dark-mode {
    background: #0a0a0a;
    color: #fff;
}

/* Container */
.payment-container {
    max-width: 900px;
    margin: 50px auto;
    padding: 0 15px;
}

/* Payment Card */
.payment-card {
    background: white;
    border-radius: 20px;
    padding: clamp(25px, 4vw, 50px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

body.dark-mode .payment-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
}

/* Payment Header */
.payment-header {
    text-align: center;
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid #e9ecef;
}

.payment-header h1 {
    font-size: clamp(24px, 4vw, 36px);
    margin-bottom: 10px;
    color: #2c3e50;
    font-weight: 800;
}

.payment-header h1 i {
    color: #667eea;
    margin-right: 10px;
}

.payment-header p {
    color: #6c757d;
    font-size: clamp(14px, 2vw, 16px);
}

body.dark-mode .payment-header {
    border-bottom-color: rgba(255,255,255,0.1);
}

body.dark-mode .payment-header h1 {
    color: #fff;
}

body.dark-mode .payment-header h1 i {
    color: #00ff9d;
}

body.dark-mode .payment-header p {
    color: #b8b8b8;
}

/* Plan Summary */
.plan-summary {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 15px;
    padding: clamp(20px, 3vw, 30px);
    margin-bottom: 35px;
    border: 2px solid #dee2e6;
}

.plan-summary-header {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.plan-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    flex-shrink: 0;
}

.plan-summary h3 {
    font-size: clamp(20px, 3vw, 28px);
    color: #2c3e50;
    font-weight: 800;
    margin: 0;
}

body.dark-mode .plan-summary {
    background: rgba(255,255,255,0.03);
    border-color: rgba(255,255,255,0.1);
}

body.dark-mode .plan-icon {
    background: linear-gradient(135deg, #00ff9d, #0066ff);
}

body.dark-mode .plan-summary h3 {
    color: #fff;
}

/* Plan Price */
.plan-price {
    font-size: clamp(36px, 6vw, 52px);
    font-weight: 900;
    color: #667eea;
    margin-bottom: 8px;
    line-height: 1;
    display: flex;
    align-items: baseline;
    gap: 5px;
}

.plan-price span {
    font-size: clamp(14px, 2vw, 18px);
    color: #6c757d;
    font-weight: 500;
}

body.dark-mode .plan-price {
    color: #00ff9d;
}

body.dark-mode .plan-price span {
    color: #888;
}

/* Plan Duration */
.plan-duration {
    color: #6c757d;
    font-size: clamp(13px, 1.5vw, 15px);
    margin-bottom: 25px;
    font-weight: 500;
}

body.dark-mode .plan-duration {
    color: #888;
}

/* Plan Features */
.plan-features {
    list-style: none;
    padding: 0;
    margin: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 12px;
}

.plan-features li {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #495057;
    font-size: clamp(13px, 1.5vw, 15px);
    padding: 8px 12px;
    background: white;
    border-radius: 8px;
}

.plan-features i {
    color: #00cc66;
    font-size: 16px;
    flex-shrink: 0;
}

body.dark-mode .plan-features li {
    background: rgba(255,255,255,0.05);
    color: #d0d0d0;
}

/* Payment Methods */
.payment-methods {
    margin: 35px 0;
}

.payment-methods h3 {
    font-size: clamp(18px, 2.5vw, 24px);
    margin-bottom: 20px;
    color: #2c3e50;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-methods h3 i {
    color: #667eea;
}

body.dark-mode .payment-methods h3 {
    color: #fff;
}

body.dark-mode .payment-methods h3 i {
    color: #00ff9d;
}

/* Contact Info */
.contact-info {
    background: linear-gradient(135deg, #fff3cd, #ffe5a0);
    border: 2px solid #ffc107;
    border-radius: 15px;
    padding: clamp(20px, 3vw, 25px);
    margin-bottom: 30px;
}

.contact-info h4 {
    color: #856404;
    margin-bottom: 15px;
    font-size: clamp(16px, 2vw, 20px);
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
}

.contact-info h4 i {
    font-size: 1.2em;
}

.contact-info p {
    color: #856404;
    margin: 8px 0;
    font-size: clamp(13px, 1.5vw, 15px);
}

.contact-info ol {
    margin: 15px 0 15px 20px;
    color: #856404;
    font-size: clamp(13px, 1.5vw, 15px);
}

.contact-info ol li {
    margin: 8px 0;
    line-height: 1.6;
}

.contact-info a {
    color: #667eea;
    font-weight: 700;
    text-decoration: none;
    border-bottom: 2px solid transparent;
    transition: border-color 0.3s;
}

.contact-info a:hover {
    border-bottom-color: #667eea;
}

body.dark-mode .contact-info {
    background: rgba(255,193,7,0.15);
    border-color: rgba(255,193,7,0.4);
}

body.dark-mode .contact-info h4,
body.dark-mode .contact-info p,
body.dark-mode .contact-info ol {
    color: #ffc107;
}

body.dark-mode .contact-info a {
    color: #00ff9d;
}

body.dark-mode .contact-info a:hover {
    border-bottom-color: #00ff9d;
}

/* Payment Options */
.payment-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
    gap: 15px;
    margin: 25px 0;
}

.payment-option {
    border: 2px solid #dee2e6;
    border-radius: 12px;
    padding: clamp(15px, 2vw, 20px);
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    background: white;
}

.payment-option:hover {
    border-color: #667eea;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
}

.payment-option.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
}

.payment-option i {
    font-size: clamp(28px, 4vw, 36px);
    color: #667eea;
    margin-bottom: 10px;
    display: block;
}

.payment-option span {
    display: block;
    font-weight: 600;
    color: #495057;
    font-size: clamp(13px, 1.5vw, 15px);
}

body.dark-mode .payment-option {
    border-color: rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.02);
}

body.dark-mode .payment-option:hover,
body.dark-mode .payment-option.selected {
    border-color: #00ff9d;
    background: rgba(0,255,157,0.1);
}

body.dark-mode .payment-option i {
    color: #00ff9d;
}

body.dark-mode .payment-option span {
    color: #fff;
}

/* Buttons */
.btn-proceed {
    width: 100%;
    padding: clamp(14px, 2vw, 18px);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: clamp(16px, 2vw, 20px);
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-decoration: none;
}

.btn-proceed:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-proceed:active {
    transform: translateY(0);
}

body.dark-mode .btn-proceed {
    background: linear-gradient(135deg, #00ff9d 0%, #0066ff 100%);
    color: #000;
}

.btn-back {
    display: inline-block;
    text-align: center;
    padding: clamp(10px, 1.5vw, 12px) clamp(20px, 3vw, 30px);
    background: #f8f9fa;
    color: #6c757d;
    border-radius: 10px;
    font-size: clamp(14px, 1.5vw, 16px);
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    margin-top: 20px;
    border: 2px solid #dee2e6;
}

.btn-back:hover {
    background: #e9ecef;
    border-color: #adb5bd;
}

.btn-back i {
    margin-right: 6px;
}

body.dark-mode .btn-back {
    background: rgba(255,255,255,0.05);
    color: #b8b8b8;
    border-color: rgba(255,255,255,0.1);
}

body.dark-mode .btn-back:hover {
    background: rgba(255,255,255,0.1);
    border-color: rgba(255,255,255,0.2);
}

/* Responsive Design */
@media (max-width: 768px) {
    .payment-container {
        margin: 30px auto;
    }
    
    .payment-card {
        padding: 25px 20px;
    }
    
    .plan-summary-header {
        flex-direction: column;
        text-align: center;
    }
    
    .plan-features {
        grid-template-columns: 1fr;
    }
    
    .payment-options {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .payment-card {
        padding: 20px 15px;
    }
    
    .plan-icon {
        width: 40px;
        height: 40px;
        font-size: 20px;
    }
    
    .contact-info {
        padding: 15px;
    }
    
    .contact-info ol {
        margin-left: 15px;
        padding-left: 5px;
    }
}

/* Print Styles */
@media print {
    .payment-options,
    .btn-proceed,
    .btn-back {
        display: none;
    }
    
    .payment-card {
        box-shadow: none;
        border: 1px solid #ddd;
    }
}
</style>

<div class="payment-container">
    <div class="payment-card">
        <div class="payment-header">
            <h1><i class="fas fa-credit-card"></i> Complete Your Purchase</h1>
            <p>Secure payment processing for your premium membership</p>
        </div>
        
        <div class="plan-summary">
            <div class="plan-summary-header">
                <div class="plan-icon">
                    <i class="fas fa-<?php echo $selectedPlan['icon']; ?>"></i>
                </div>
                <div>
                    <h3><?php echo $selectedPlan['name']; ?></h3>
                    <div class="plan-duration"><?php echo $selectedPlan['duration']; ?></div>
                </div>
            </div>
            
            <div class="plan-price">
                $<?php echo number_format($selectedPlan['price'], 2); ?>
                <?php if ($plan !== 'lifetime'): ?>
                    <span>/<?php echo $plan === 'monthly' ? 'mo' : 'yr'; ?></span>
                <?php endif; ?>
            </div>
            
            <ul class="plan-features">
                <?php foreach ($selectedPlan['features'] as $feature): ?>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo $feature; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        
        <div class="payment-methods">
            <h3><i class="fas fa-wallet"></i> Select Payment Method</h3>
            
            <div class="contact-info">
                <h4><i class="fas fa-info-circle"></i> How to Complete Payment</h4>
                <p><strong>To activate your premium membership:</strong></p>
                <ol>
                    <li>Contact us via Telegram: <a href="https://t.me/novadonghuaadmin" target="_blank"><i class="fab fa-telegram"></i> @novadonghuaadmin</a></li>
                    <li>Mention your username: <strong><?php echo htmlspecialchars($user['username']); ?></strong></li>
                    <li>Specify the plan: <strong><?php echo $selectedPlan['name']; ?></strong></li>
                    <li>We'll provide payment instructions (PayPal, Bank Transfer, Crypto)</li>
                    <li>Your membership will be activated within 24 hours after confirmation</li>
                </ol>
            </div>
            
            <div class="payment-options">
                <div class="payment-option" onclick="selectPayment(this)">
                    <i class="fab fa-telegram"></i>
                    <span>Telegram</span>
                </div>
                <div class="payment-option" onclick="selectPayment(this)">
                    <i class="fab fa-paypal"></i>
                    <span>PayPal</span>
                </div>
                <div class="payment-option" onclick="selectPayment(this)">
                    <i class="fas fa-university"></i>
                    <span>Bank Transfer</span>
                </div>
                <div class="payment-option" onclick="selectPayment(this)">
                    <i class="fab fa-bitcoin"></i>
                    <span>Crypto</span>
                </div>
            </div>
        </div>
        
        <a href="https://t.me/novadonghuaadmin" target="_blank" class="btn-proceed">
            <i class="fab fa-telegram"></i> Contact on Telegram
        </a>
        
        <div style="text-align: center;">
            <a href="membership.php" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to Plans
            </a>
        </div>
    </div>
</div>

<script>
function selectPayment(element) {
    document.querySelectorAll('.payment-option').forEach(opt => {
        opt.classList.remove('selected');
    });
    element.classList.add('selected');
}
</script>

<?php require_once 'footer.php'; ?>