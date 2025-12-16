<?php
// aurora-beauty/pages/contact.php
ob_start();
$page_title = "Contact Us | Aurora Beauty";
include __DIR__ . '/../includes/header.php';
?>

<style>
/* Custom Contact Page Styles with Pastel Color Palette */
:root {
    --primary-gradient: linear-gradient(135deg, #f4c7e0 0%, #b9e4e3 50%, #d8d0f5 100%); /* Pastel peach to mint to lilac */
    --secondary-gradient: linear-gradient(135deg, #d8d0f5 0%, #f4d4c7 100%); /* Lilac to soft peach */
    --pastel-lilac: #e9e4f6;
    --pastel-mint: #e0f7fa;
    --pastel-peach: #fce4d6;
    --pastel-lavender: #e6e0fa;
    --soft-white: #f5f6fa;
    --text-dark: #374151;
    --text-muted: #6b7280;
    --shadow-soft: 0 8px 30px rgba(0, 0, 0, 0.05);
    --shadow-hover: 0 12px 35px rgba(0, 0, 0, 0.08);
    --border-radius: 24px;
    --border-radius-sm: 16px;
}

.contact-section {
    background: linear-gradient(135deg, var(--pastel-lavender), var(--pastel-peach));
    position: relative;
    overflow: hidden;
}

.contact-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('/aurora-beauty/public/assets/images/himalayan-motif.png') no-repeat center;
    background-size: cover;
    opacity: 0.15;
    z-index: 0;
}

.contact-grid {
    position: relative;
    z-index: 1;
}

.contact-info h3 {
    font-family: 'Playfair Display', serif;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 2rem;
    margin-bottom: 1.5rem;
}

.info-item {
    background: var(--soft-white);
    padding: 1.5rem;
    border-radius: var(--border-radius-sm);
    margin-bottom: 1rem;
    box-shadow: var(--shadow-soft);
    transition: all 0.3s ease;
}

.info-item:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-hover);
}

.info-item h4 {
    font-size: 1.2rem;
    color: var(--text-dark);
    background: var(--secondary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.info-item p, .info-item a {
    color: var(--text-muted);
    font-family: 'Lato', sans-serif;
    text-decoration: none;
}

.info-item a:hover {
    color: #a5b4fc; /* Soft indigo for hover */
}

.quick-menu h3 {
    font-family: 'Playfair Display', serif;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.menu-links a {
    color: var(--text-dark);
    font-family: 'Lato', sans-serif;
    text-decoration: none;
    padding: 0.5rem 1rem;
    border-radius: var(--border-radius-sm);
    transition: all 0.3s ease;
    background: var(--pastel-mint);
}

.menu-links a:hover {
    background: var(--pastel-lilac);
    color: white;
    box-shadow: var(--shadow-soft);
}

@keyframes auroraGlow {
    0% { box-shadow: 0 0 5px rgba(169, 180, 252, 0.3); } /* Soft indigo glow */
    50% { box-shadow: 0 0 15px rgba(169, 180, 252, 0.5); }
    100% { box-shadow: 0 0 5px rgba(169, 180, 252, 0.3); }
}

.animated .info-item {
    animation: auroraGlow 2s infinite;
}
</style>

<section class="section contact-section">
    <div class="container">
        <div class="section-header fade-in">
            <h2 class="section-title" style="font-family: 'Playfair Display', serif; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Connect with Aurora Beauty</h2>
            <p class="section-subtitle" style="font-family: 'Lato', sans-serif; color: var(--text-muted);">We’re here to weave beauty into your journey, inspired by the heart of Nepal.</p>
        </div>

        <div class="contact-grid" style="display: flex; gap: 2rem; flex-wrap: wrap;">
            <!-- Contact Information -->
            <div class="contact-info" style="flex: 1; min-width: 300px;">
                <h3 class="section-title stagger-item" data-delay="0.1">Contact Information</h3>
                <div class="info-item stagger-item" data-delay="0.2">
                    <h4>Address</h4>
                    <p>Dhumbarai-04, Kathmandu, Nepal</p>
                </div>
                <div class="info-item stagger-item" data-delay="0.3">
                    <h4>Email</h4>
                    <p><a href="mailto:info@aurorabeauty.com">info@aurorabeauty.com</a></p>
                </div>
                <div class="info-item stagger-item" data-delay="0.4">
                    <h4>Phone</h4>
                    <p><a href="tel:+9779813535744">+977-9813535744</a></p>
                </div>
                <div class="info-item stagger-item" data-delay="0.5">
                    <h4>Find us on Instagram</h4>
                    <p><a href="https://www.instagram.com/aurorabeauty" target="_blank">Follow Aurora Beauty</a></p>
                </div>
            </div>
        </div>

        <!-- Quick Menu -->
        <div class="quick-menu" style="margin-top: 2rem;">
            <h3 class="section-title stagger-item" data-delay="0.1">Explore More</h3>
            <div class="menu-links stagger-item" data-delay="0.2" style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="?page=shop">Shop Aurora Beauty</a>
                <a href="?page=about">About</a>
                <!-- <a href="?page=track-order">Track Order</a>
                <a href="?page=privacy-policy">Privacy Policy</a> -->
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trigger animations
    document.querySelectorAll('.stagger-item').forEach((item, index) => {
        setTimeout(() => {
            item.classList.add('animated');
        }, index * 100);
    });
    document.querySelectorAll('.fade-in').forEach(item => {
        item.classList.add('animated');
    });
});
</script>

<?php
file_put_contents('C:/xampp/htdocs/aurora-beauty/debug.txt', date('Y-m-d H:i:s') . " - contact.php loaded\n", FILE_APPEND);
include __DIR__ . '/../includes/footer.php';
ob_end_flush();
?>