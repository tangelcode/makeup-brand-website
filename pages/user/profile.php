<?php
// aurora-beauty/pages/user/profile.php
require_once __DIR__ . '/../../config/config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ?page=login');
    exit;
}

$page_title = "My Profile | Aurora Beauty";
include INCLUDES_PATH . '/header.php';

// Get user data from session
$user_name = $_SESSION['user_name'] ?? 'User';
$user_email = $_SESSION['user_email'] ?? '';
?>

<div class="profile-backdrop">
    <div class="profile-glow"></div>
    <div class="crystal-effect"></div>
</div>

<section class="profile-section">
    <div class="profile-container">
        <!-- Elegant Sidebar -->
        <div class="profile-sidebar">
            <div class="sidebar-overlay"></div>
            <div class="brand-elegance">
                <div class="brand-icon">✦</div>
                <h3>Aurora</h3>
                <!-- <p>Member Lounge</p> -->
            </div>
            
            <div class="user-profile">
                <div class="user-avatar">
                    <div class="avatar-glow"></div>
                    <div class="avatar-icon">👤</div>
                </div>
                <div class="user-info">
                    <h3><?php echo htmlspecialchars($user_name); ?></h3>
                    <p><?php echo htmlspecialchars($user_email); ?></p>
                    <div class="member-status">
                        <span class="status-icon">⭐</span>
                        Verified Member
                    </div>
                </div>
            </div>

            <nav class="profile-navigation">
                <a href="?page=profile" class="nav-item active">
                    <div class="nav-icon">📊</div>
                    <span>Dashboard</span>
                    <div class="nav-highlight"></div>
                </a>
                <a href="?page=orders" class="nav-item">
                    <div class="nav-icon">📦</div>
                    <span>My Orders</span>
                    <div class="nav-highlight"></div>
                </a>
                <a href="?page=wishlist" class="nav-item">
                    <div class="nav-icon">💫</div>
                    <span>Wishlist</span>
                    <div class="nav-highlight"></div>
                </a>
                <a href="?page=addresses" class="nav-item">
                    <div class="nav-icon">📍</div>
                    <span>Addresses</span>
                    <div class="nav-highlight"></div>
                </a>
                <!-- <a href="?page=settings" class="nav-item">
                    <div class="nav-icon">⚙️</div>
                    <span>Settings</span>
                    <div class="nav-highlight"></div>
                </a> -->
                <div class="nav-divider"></div>
                <a href="?page=logout" class="nav-item signout">
                    <div class="nav-icon">→</div>
                    <span>Sign Out</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="profile-main">
            <!-- Welcome Section -->
            <div class="welcome-header">
                <div class="welcome-content">
                    <h1>Welcome, <span class="accent-text"><?php echo htmlspecialchars($user_name); ?></span></h1>
                    <p>Your curated beauty experience awaits</p>
                </div>
                <div class="status-indicator">
                    <div class="status-glow"></div>
                    <span>Member Since <?php echo date('M Y'); ?></span>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="stats-preview">
                <div class="stat-card featured">
                    <div class="card-glow"></div>
                    <div class="stat-icon">🎯</div>
                    <div class="stat-content">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Active Orders</div>
                    </div>
                    <div class="stat-sparkle">✨</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💖</div>
                    <div class="stat-content">
                        <div class="stat-value">0</div>
                        <div class="stat-label">Wishlisted</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-content">
                        <div class="stat-value">12</div>
                        <div class="stat-label">Reward Points</div>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="content-grid">
                <!-- Profile Information -->
                <div class="content-card elevated">
                    <div class="card-header">
                        <h2>Profile Details</h2>
                        <div class="card-badge">Complete</div>
                    </div>
                    <div class="card-content">
                        <div class="detail-list">
                            <div class="detail-item">
                                <div class="detail-label">Full Name</div>
                                <div class="detail-value"><?php echo htmlspecialchars($user_name); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Email Address</div>
                                <div class="detail-value"><?php echo htmlspecialchars($user_email); ?></div>
                            </div>
                            <!-- <div class="detail-item">
                                <div class="detail-label">Member Tier</div>
                                <div class="detail-value with-badge">
                                    <span>Standard</span>
                                    <div class="tier-badge">Upgrade</div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                    <!-- <div class="card-actions">
                        <a href="?page=edit-profile" class="action-btn primary">
                            <span>Edit Profile</span>
                            <div class="btn-effect"></div>
                        </a>
                        <a href="?page=settings" class="action-btn secondary">
                            <span>Settings</span>
                        </a>
                    </div> -->
                </div>

                <!-- Recent Activity
                <div class="content-card">
                    <div class="card-header">
                        <h2>Recent Activity</h2>
                        <div class="card-icon">📝</div>
                    </div>
                    <div class="card-content">
                        <div class="empty-state refined">
                            <div class="empty-icon">💫</div>
                            <h3>No Recent Activity</h3>
                            <p>Your journey with Aurora begins here</p>
                            <a href="?page=shop" class="action-btn primary">
                                <span>Explore Collection</span>
                                <div class="btn-effect"></div>
                            </a>
                        </div>
                    </div>
                </div> -->

                <!-- Special Offers -->
                <!-- <div class="content-card accent">
                    <div class="card-header">
                        <h2>Exclusive Offers</h2>
                        <div class="card-icon">🎁</div>
                    </div>
                    <div class="card-content">
                        <div class="offer-item">
                            <div class="offer-icon">✨</div>
                            <div class="offer-content">
                                <h4>Welcome Gift</h4>
                                <p>15% off your first order</p>
                            </div>
                            <div class="offer-badge">New</div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    <script>
    function updateProfileWishlistCount() {
        if (typeof window.wishlistManager === 'undefined') {
            setTimeout(updateProfileWishlistCount, 200);
            return;
         }
    
         const wishlistCountElement = document.querySelector('.stat-card:nth-child(2) .stat-value');
        if (wishlistCountElement) {
            const count = window.wishlistManager.getCount();
            wishlistCountElement.textContent = count;
            console.log('Profile wishlist count updated to:', count); // Debug
        }

    // Listen for updates
    window.addEventListener('wishlistUpdated', () => {
        if (wishlistCountElement) {
            const count = window.wishlistManager.getCount();
            wishlistCountElement.textContent = count;
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    setTimeout(updateProfileWishlistCount, 100);
});
</script>
</section>

<style>
/* ===========================================
   REFINED PROFILE STYLES - SUBTLE ELEGANCE
   =========================================== */

.profile-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #faf5ff 0%, #f0f7ff 100%);
    z-index: -2;
}

.profile-glow {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 15% 70%, rgba(216, 180, 254, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 85% 30%, rgba(180, 220, 255, 0.05) 0%, transparent 50%);
    z-index: -1;
}

.crystal-effect {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(circle at 25% 25%, rgba(120, 119, 198, 0.03) 0%, transparent 50%),
        radial-gradient(circle at 75% 75%, rgba(255, 119, 198, 0.03) 0%, transparent 50%);
    z-index: -1;
}

.profile-section {
    min-height: 100vh;
    padding: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-container {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 0;
    max-width: 1400px;
    width: 100%;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 
        0 25px 50px rgba(0, 0, 0, 0.04),
        0 0 0 1px rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(255, 255, 255, 0.3);
}

/* Elegant Sidebar */
.profile-sidebar {
    background: linear-gradient(160deg, var(--pastel-pink), var(--accent-color));
    padding: 2.5rem 2rem;
    position: relative;
    overflow: hidden;
}

.sidebar-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        linear-gradient(45deg, transparent 60%, rgba(255,255,255,0.1) 100%);
    pointer-events: none;
}

.brand-elegance {
    position: relative;
    z-index: 2;
    text-align: center;
    margin-bottom: 3rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.brand-icon {
    font-size: 2.5rem;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 1rem;
}

.brand-elegance h3 {
    color: white;
    font-size: 1.4rem;
    font-weight: 350;
    margin: 0 0 0.5rem 0;
    letter-spacing: 2px;
}

.brand-elegance p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.8rem;
    margin: 0;
    letter-spacing: 1px;
}

/* User Profile */
.user-profile {
    position: relative;
    z-index: 2;
    text-align: center;
    margin-bottom: 3rem;
}

.user-avatar {
    position: relative;
    margin-bottom: 1.5rem;
}

.avatar-glow {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 80px;
    height: 80px;
    background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
    border-radius: 50%;
}

.avatar-icon {
    font-size: 2.5rem;
    width: 80px;
    height: 80px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.user-info h3 {
    color: white;
    font-size: 1.3rem;
    font-weight: 400;
    margin: 0 0 0.5rem 0;
}

.user-info p {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    margin: 0 0 1rem 0;
}

.member-status {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.8rem;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Navigation */
.profile-navigation {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    border-radius: 12px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.nav-item:hover {
    background: rgba(255, 255, 255, 0.08);
    color: white;
    transform: translateX(5px);
}

.nav-item.active {
    background: rgba(255, 255, 255, 0.12);
    color: white;
    backdrop-filter: blur(10px);
}

.nav-highlight {
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 3px;
    height: 0;
    background: white;
    border-radius: 0 2px 2px 0;
    transition: height 0.3s ease;
}

.nav-item.active .nav-highlight {
    height: 60%;
}

.nav-divider {
    height: 1px;
    background: rgba(255, 255, 255, 0.2);
    margin: 1rem 0;
}

.nav-item.signout {
    color: rgba(255, 255, 255, 0.6);
}

.nav-item.signout:hover {
    color: white;
    background: rgba(255, 255, 255, 0.05);
}

/* Main Content */
.profile-main {
    padding: 3rem;
    background: white;
}

.welcome-header {
    display: flex;
    justify-content: between;
    align-items: flex-start;
    margin-bottom: 3rem;
}

.welcome-content h1 {
    font-size: 2.2rem;
    font-weight: 350;
    color: var(--dark-text);
    margin: 0 0 0.5rem 0;
    letter-spacing: 0.3px;
}

.accent-text {
    background: linear-gradient(135deg, var(--pastel-pink), var(--accent-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.welcome-content p {
    font-size: 1.1rem;
    color: var(--light-text);
    margin: 0;
    font-weight: 300;
}

.status-indicator {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.7rem 1.2rem;
    background: rgba(139, 92, 246, 0.05);
    border: 1px solid rgba(139, 92, 246, 0.1);
    border-radius: 12px;
    color: var(--accent-color);
    font-size: 0.9rem;
    position: relative;
    overflow: hidden;
}

.status-glow {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(139, 92, 246, 0.1), transparent);
    animation: glow-shift 3s ease-in-out infinite;
}

@keyframes glow-shift {
    0%, 100% { left: -100%; }
    50% { left: 100%; }
}

/* Stats Preview */
.stats-preview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.stat-card {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 16px;
    padding: 1.5rem;
    backdrop-filter: blur(10px);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.stat-card.featured {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(216, 180, 254, 0.05));
    border-color: rgba(139, 92, 246, 0.2);
}

.card-glow {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent 30%, rgba(139, 92, 246, 0.03) 100%);
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
}

.stat-icon {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    opacity: 0.7;
}

.stat-content {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
}

.stat-value {
    font-size: 2rem;
    font-weight: 300;
    color: var(--dark-text);
}

.stat-label {
    font-size: 0.85rem;
    color: var(--light-text);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-sparkle {
    position: absolute;
    top: 1rem;
    right: 1rem;
    font-size: 1rem;
    opacity: 0;
    animation: sparkle 2s ease-in-out infinite;
}

.stat-card:hover .stat-sparkle {
    opacity: 1;
}

@keyframes sparkle {
    0%, 100% { opacity: 0; transform: scale(1); }
    50% { opacity: 1; transform: scale(1.2); }
}

/* Content Grid */
.content-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 2rem;
}

.content-card {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 20px;
    padding: 2rem;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.content-card.elevated {
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.04);
}

.content-card.accent {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.03), rgba(216, 180, 254, 0.03));
    border-color: rgba(139, 92, 246, 0.15);
}

.content-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
}

.card-header {
    display: flex;
    justify-content: between;
    align-items: center;
    margin-bottom: 2rem;
}

.card-header h2 {
    font-size: 1.4rem;
    font-weight: 400;
    color: var(--dark-text);
    margin: 0;
    flex: 1;
}

.card-badge {
    padding: 0.4rem 0.8rem;
    background: rgba(34, 197, 94, 0.1);
    color: rgb(34, 197, 94);
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
}

/* Detail List */
.detail-list {
    display: grid;
    gap: 1.5rem;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.06);
}

.detail-item:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 500;
    color: var(--light-text);
    font-size: 0.9rem;
}

.detail-value {
    font-weight: 400;
    color: var(--dark-text);
}

.with-badge {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.tier-badge {
    padding: 0.3rem 0.7rem;
    background: linear-gradient(135deg, var(--pastel-pink), var(--accent-color));
    color: white;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 500;
}

/* Card Actions */
.card-actions {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.action-btn {
    padding: 1rem 2rem;
    border: none;
    border-radius: 12px;
    font-size: 0.9rem;
    font-weight: 500;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.action-btn.primary {
    background: linear-gradient(135deg, var(--pastel-pink), var(--accent-color));
    color: white;
}

.action-btn.secondary {
    background: transparent;
    color: var(--accent-color);
    border: 1px solid var(--accent-color);
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.btn-effect {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s ease;
}

.action-btn:hover .btn-effect {
    left: 100%;
}

/* Empty State */
.empty-state.refined {
    text-align: center;
    padding: 3rem 2rem;
}

.empty-icon {
    font-size: 3.5rem;
    margin-bottom: 1.5rem;
    opacity: 0.5;
}

.empty-state h3 {
    color: var(--dark-text);
    margin: 0 0 0.5rem 0;
    font-weight: 400;
    font-size: 1.3rem;
}

.empty-state p {
    color: var(--light-text);
    margin: 0 0 2rem 0;
}

/* Offer Item */
.offer-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.offer-icon {
    font-size: 1.5rem;
    opacity: 0.8;
}

.offer-content {
    flex: 1;
}

.offer-content h4 {
    margin: 0 0 0.3rem 0;
    color: var(--dark-text);
    font-weight: 500;
}

.offer-content p {
    margin: 0;
    color: var(--light-text);
    font-size: 0.9rem;
}

.offer-badge {
    padding: 0.3rem 0.7rem;
    background: var(--pastel-pink);
    color: white;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 500;
}

/* Responsive */
@media (max-width: 1024px) {
    .profile-container {
        grid-template-columns: 1fr;
    }
    
    .profile-sidebar {
        padding: 2rem;
    }
}

@media (max-width: 768px) {
    .profile-section {
        padding: 1rem;
    }
    
    .profile-main {
        padding: 2rem 1.5rem;
    }
    
    .welcome-header {
        flex-direction: column;
        gap: 1rem;
    }
    
    .card-actions {
        flex-direction: column;
    }
    
    .stats-preview {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include INCLUDES_PATH . '/footer.php'; ?>