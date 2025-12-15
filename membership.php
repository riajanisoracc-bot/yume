<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

$user = getCurrentUser();
$userId = $user['id'];

// Get current membership status
$membershipStatus = getUserMembershipStatus($userId);
$expiryDate = getMembershipExpiryDate($userId);

$page_title = 'Premium Membership';
require_once 'header.php';
?>

<style>
/* ========================================
   MEMBERSHIP PAGE - COMPLETE RESPONSIVE CSS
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

/* Hero Section */
.membership-hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: clamp(40px, 8vw, 80px) 20px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.membership-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: pulse-hero 4s ease-in-out infinite;
}

@keyframes pulse-hero {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.1); opacity: 0.3; }
}

.membership-hero h1 {
    font-size: clamp(28px, 5vw, 48px);
    margin-bottom: 15px;
    position: relative;
    z-index: 2;
    font-weight: 800;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.membership-hero h1 i {
    margin-right: 10px;
    font-size: 0.9em;
}

.membership-hero p {
    font-size: clamp(16px, 2vw, 20px);
    opacity: 0.95;
    position: relative;
    z-index: 2;
    max-width: 600px;
    margin: 0 auto;
}

body.dark-mode .membership-hero {
    background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
}

/* Container */
.membership-container {
    max-width: 1200px;
    margin: -50px auto 80px;
    padding: 0 15px;
    position: relative;
    z-index: 10;
}

/* Current Status Card */
.current-status {
    background: white;
    border-radius: 20px;
    padding: clamp(25px, 4vw, 40px);
    margin-bottom: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    text-align: center;
}

.current-status h2 {
    font-size: clamp(20px, 3vw, 28px);
    margin-bottom: 20px;
    color: #2c3e50;
    font-weight: 700;
}

.current-status h2 i {
    color: #667eea;
    margin-right: 8px;
}

.current-status p {
    color: #6c757d;
    font-size: clamp(14px, 2vw, 16px);
    line-height: 1.6;
    margin: 10px 0;
}

body.dark-mode .current-status {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
}

body.dark-mode .current-status h2 {
    color: #fff;
}

body.dark-mode .current-status h2 i {
    color: #00ff9d;
}

body.dark-mode .current-status p {
    color: #b8b8b8;
}

/* Status Badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 30px;
    border-radius: 50px;
    font-size: clamp(16px, 2vw, 18px);
    font-weight: 700;
    margin: 15px 0;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.status-badge i {
    font-size: 1.1em;
}

.status-badge.free {
    background: linear-gradient(135deg, #95a5a6, #7f8c8d);
    color: white;
}

.status-badge.active {
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
}

.status-badge.lifetime {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
}

.status-badge.expired {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
}

/* Pricing Grid */
.pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 280px), 1fr));
    gap: clamp(20px, 3vw, 30px);
    margin-top: 40px;
}

/* Pricing Card */
.pricing-card {
    background: white;
    border-radius: 20px;
    padding: clamp(25px, 4vw, 40px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.pricing-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transform: scaleX(0);
    transition: transform 0.3s;
}

.pricing-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 50px rgba(102, 126, 234, 0.2);
}

.pricing-card:hover::before {
    transform: scaleX(1);
}

.pricing-card.featured {
    border: 2px solid #FFD700;
    box-shadow: 0 10px 40px rgba(255, 215, 0, 0.3);
}

.pricing-card.featured::before {
    background: linear-gradient(90deg, #FFD700, #FFA500);
}

.pricing-card.featured::after {
    content: 'MOST POPULAR';
    position: absolute;
    top: 20px;
    right: -35px;
    background: linear-gradient(135deg, #FFD700, #FFA500);
    color: #000;
    padding: 5px 40px;
    transform: rotate(45deg);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

body.dark-mode .pricing-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
}

body.dark-mode .pricing-card:hover {
    box-shadow: 0 15px 50px rgba(0, 255, 157, 0.15);
}

body.dark-mode .pricing-card.featured {
    border-color: #FFD700;
}

/* Plan Name */
.plan-name {
    font-size: clamp(24px, 3vw, 32px);
    font-weight: 800;
    margin-bottom: 15px;
    color: #2c3e50;
}

body.dark-mode .plan-name {
    color: #fff;
}

/* Plan Price */
.plan-price {
    font-size: clamp(40px, 6vw, 56px);
    font-weight: 900;
    color: #667eea;
    margin-bottom: 8px;
    line-height: 1;
}

.plan-price span {
    font-size: clamp(16px, 2vw, 20px);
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
    margin-bottom: 30px;
    font-size: clamp(13px, 1.5vw, 15px);
    font-weight: 500;
}

body.dark-mode .plan-duration {
    color: #888;
}

/* Plan Features */
.plan-features {
    list-style: none;
    padding: 0;
    margin: 25px 0 auto;
    flex-grow: 1;
}

.plan-features li {
    padding: 12px 0;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    border-bottom: 1px solid #f0f0f0;
    color: #495057;
    font-size: clamp(13px, 1.5vw, 15px);
    line-height: 1.5;
}

.plan-features li:last-child {
    border-bottom: none;
}

.plan-features li i {
    margin-top: 2px;
    font-size: 18px;
    flex-shrink: 0;
}

.plan-features li:not(.not-included) i {
    color: #00cc66;
}

.plan-features .not-included {
    opacity: 0.5;
}

.plan-features .not-included i {
    color: #e74c3c;
}

body.dark-mode .plan-features li {
    border-bottom-color: rgba(255,255,255,0.1);
    color: #d0d0d0;
}

/* Purchase Button */
.btn-purchase {
    width: 100%;
    padding: clamp(12px, 2vw, 16px);
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: clamp(15px, 2vw, 18px);
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-purchase:hover {
    transform: scale(1.02);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

.btn-purchase:active {
    transform: scale(0.98);
}

.btn-purchase.featured {
    background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
    color: #000;
}

body.dark-mode .btn-purchase {
    background: linear-gradient(135deg, #00ff9d 0%, #0066ff 100%);
    color: #000;
}

/* Features Comparison */
.features-comparison {
    background: white;
    border-radius: 20px;
    padding: clamp(25px, 4vw, 50px);
    margin-top: 60px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}

.features-comparison h2 {
    text-align: center;
    font-size: clamp(24px, 4vw, 36px);
    margin-bottom: 40px;
    color: #2c3e50;
    font-weight: 800;
}

.features-comparison h2 i {
    color: #667eea;
    margin-right: 10px;
}

body.dark-mode .features-comparison {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
}

body.dark-mode .features-comparison h2 {
    color: #fff;
}

body.dark-mode .features-comparison h2 i {
    color: #00ff9d;
}

/* Comparison Table */
.comparison-table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.comparison-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

.comparison-table th,
.comparison-table td {
    padding: clamp(12px, 2vw, 20px);
    text-align: center;
    border-bottom: 1px solid #e9ecef;
}

.comparison-table th {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    font-weight: 700;
    color: #2c3e50;
    font-size: clamp(13px, 1.5vw, 15px);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.comparison-table td:first-child {
    text-align: left;
    font-weight: 600;
    color: #495057;
    font-size: clamp(13px, 1.5vw, 15px);
}

.comparison-table tbody tr:hover {
    background: rgba(102, 126, 234, 0.05);
}

body.dark-mode .comparison-table th {
    background: rgba(255,255,255,0.03);
    color: #fff;
}

body.dark-mode .comparison-table td {
    color: #d0d0d0;
    border-bottom-color: rgba(255,255,255,0.1);
}

body.dark-mode .comparison-table td:first-child {
    color: #fff;
}

body.dark-mode .comparison-table tbody tr:hover {
    background: rgba(0, 255, 157, 0.05);
}

/* Icons */
.check-icon {
    color: #00cc66;
    font-size: clamp(18px, 2vw, 22px);
}

.cross-icon {
    color: #e74c3c;
    font-size: clamp(18px, 2vw, 22px);
}

/* Responsive Design */
@media (max-width: 768px) {
    .membership-container {
        margin-top: -30px;
        padding: 0 10px;
    }
    
    .pricing-grid {
        gap: 20px;
    }
    
    .pricing-card {
        padding: 25px 20px;
    }
    
    .pricing-card.featured::after {
        font-size: 9px;
        padding: 4px 30px;
    }
    
    .features-comparison {
        padding: 25px 15px;
    }
    
    .comparison-table-wrapper {
        margin: 0 -15px;
        padding: 0 15px;
    }
}

@media (max-width: 480px) {
    .membership-hero {
        padding: 40px 15px;
    }
    
    .current-status {
        padding: 20px;
    }
    
    .status-badge {
        padding: 10px 20px;
        font-size: 14px;
    }
    
    .pricing-card {
        padding: 20px;
    }
    
    .plan-features li {
        padding: 10px 0;
        font-size: 13px;
    }
    
    .btn-purchase {
        padding: 12px;
        font-size: 15px;
    }
}

/* Print Styles */
@media print {
    .membership-hero {
        background: white;
        color: black;
    }
    
    .pricing-card {
        page-break-inside: avoid;
    }
}
</style>

<div class="membership-hero">
    <h1><i class="fas fa-crown"></i> Premium Membership</h1>
    <p>Unlock the ultimate anime streaming experience with ad-free viewing and exclusive features</p>
</div>

<div class="membership-container">
    <div class="current-status">
        <h2><i class="fas fa-id-badge"></i> Your Current Status</h2>
        <?php if ($membershipStatus === 'lifetime'): ?>
            <div class="status-badge lifetime">
                <i class="fas fa-infinity"></i> Lifetime Premium Member
            </div>
            <p>You have lifetime access to all premium features!</p>
        <?php elseif ($membershipStatus === 'active'): ?>
            <div class="status-badge active">
                <i class="fas fa-star"></i> Active Premium Member
            </div>
            <p>Your membership expires on: <strong><?php echo date('F d, Y', strtotime($expiryDate)); ?></strong></p>
        <?php elseif ($membershipStatus === 'expired'): ?>
            <div class="status-badge expired">
                <i class="fas fa-exclamation-triangle"></i> Membership Expired
            </div>
            <p>Your membership expired on: <strong><?php echo date('F d, Y', strtotime($expiryDate)); ?></strong></p>
            <p>Renew now to continue enjoying premium features!</p>
        <?php else: ?>
            <div class="status-badge free">
                <i class="fas fa-user"></i> Free Member
            </div>
            <p>Upgrade to premium to unlock exclusive features and remove all ads!</p>
        <?php endif; ?>
    </div>
    
    <div class="pricing-grid">
        <!-- Monthly Plan -->
        <div class="pricing-card">
            <div class="plan-name">Monthly</div>
            <div class="plan-price">$4.99<span>/month</span></div>
            <div class="plan-duration">Billed monthly</div>
            
            <ul class="plan-features">
                <li><i class="fas fa-check-circle"></i> <span>No advertisements</span></li>
                <li><i class="fas fa-check-circle"></i> <span>HD streaming quality</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Watch history sync</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Continue watching</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Email notifications</span></li>
                <li class="not-included"><i class="fas fa-times-circle"></i> <span>Verified badge</span></li>
                <li class="not-included"><i class="fas fa-times-circle"></i> <span>Custom profile frame</span></li>
                <li class="not-included"><i class="fas fa-times-circle"></i> <span>Priority support</span></li>
            </ul>
            
            <button class="btn-purchase" onclick="purchasePlan('monthly')">
                <i class="fas fa-shopping-cart"></i> Get Monthly
            </button>
        </div>
        
        <!-- Yearly Plan (Featured) -->
        <div class="pricing-card featured">
            <div class="plan-name">Yearly</div>
            <div class="plan-price">$49.99<span>/year</span></div>
            <div class="plan-duration">Save 17% - Billed annually</div>
            
            <ul class="plan-features">
                <li><i class="fas fa-check-circle"></i> <span>No advertisements</span></li>
                <li><i class="fas fa-check-circle"></i> <span>HD streaming quality</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Watch history sync</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Continue watching</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Email notifications</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Verified badge</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Custom profile frame</span></li>
                <li class="not-included"><i class="fas fa-times-circle"></i> <span>Priority support</span></li>
            </ul>
            
            <button class="btn-purchase featured" onclick="purchasePlan('yearly')">
                <i class="fas fa-bolt"></i> Get Yearly
            </button>
        </div>
        
        <!-- Lifetime Plan -->
        <div class="pricing-card">
            <div class="plan-name">Lifetime</div>
            <div class="plan-price">$199.99</div>
            <div class="plan-duration">One-time payment</div>
            
            <ul class="plan-features">
                <li><i class="fas fa-check-circle"></i> <span>No advertisements</span></li>
                <li><i class="fas fa-check-circle"></i> <span>HD streaming quality</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Watch history sync</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Continue watching</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Email notifications</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Verified badge</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Custom profile frame</span></li>
                <li><i class="fas fa-check-circle"></i> <span>Priority support</span></li>
            </ul>
            
            <button class="btn-purchase" onclick="purchasePlan('lifetime')">
                <i class="fas fa-crown"></i> Get Lifetime
            </button>
        </div>
    </div>
    
    <div class="features-comparison">
        <h2><i class="fas fa-balance-scale"></i> Feature Comparison</h2>
        <div class="comparison-table-wrapper">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <th><i class="fas fa-user"></i> Free</th>
                        <th><i class="fas fa-calendar-alt"></i> Monthly</th>
                        <th><i class="fas fa-calendar-check"></i> Yearly</th>
                        <th><i class="fas fa-crown"></i> Lifetime</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><i class="fas fa-play-circle"></i> Watch Anime</td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-ad"></i> Advertisements</td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-hd-video"></i> HD Quality</td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-play"></i> Continue Watching</td>
                        <td>Limited</td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-history"></i> Watch History</td>
                        <td>7 days</td>
                        <td>Unlimited</td>
                        <td>Unlimited</td>
                        <td>Unlimited</td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-badge-check"></i> Verified Badge</td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-portrait"></i> Custom Profile Frame</td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                    </tr>
                    <tr>
                        <td><i class="fas fa-headset"></i> Priority Support</td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-times cross-icon"></i></td>
                        <td><i class="fas fa-check check-icon"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function purchasePlan(plan) {
    window.location.href = `payment.php?plan=${plan}`;
}
</script>

<?php require_once 'footer.php'; ?>