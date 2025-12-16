<?php
// aurora-beauty/pages/about.php
ob_start();
$page_title = "About Aurora Beauty";
include __DIR__ . '/../includes/header.php';
?>

<style>
/* Custom About Page Styles with Pastel Color Palette */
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

.about-section {
    background: linear-gradient(135deg, var(--pastel-lilac), var(--pastel-mint));
    position: relative;
    overflow: hidden;
}

.about-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('/aurora-beauty/public/assets/images/lotus-motif.png') no-repeat center;
    background-size: cover;
    opacity: 0.1;
    z-index: 0;
}

.about-content {
    position: relative;
    z-index: 1;
    background: rgba(245, 246, 250, 0.95); /* Soft white with slight transparency */
    padding: 2rem;
    border-radius: var(--border-radius);
    margin-bottom: 2rem;
    box-shadow: var(--shadow-soft);
    transition: transform 0.3s ease;
}

.about-content:hover {
    transform: scale(1.02);
    box-shadow: var(--shadow-hover);
}

.about-content h3 {
    font-family: 'Playfair Display', serif;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 1.8rem;
    margin-bottom: 1rem;
}

.about-content p {
    font-family: 'Lato', sans-serif;
    color: var(--text-muted);
    line-height: 1.6;
}

.parallax-image {
    height: 300px;
    background: url('/aurora-beauty/public/assets/images/nepal-sunset.jpg') no-repeat center;
    background-size: cover;
    background-attachment: fixed;
    margin: 2rem 0;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-soft);
}

@keyframes auroraFade {
    0% { opacity: 0; transform: translateY(20px); }
    100% { opacity: 1; transform: translateY(0); }
}

.animated .about-content {
    animation: auroraFade 1s ease forwards;
}
</style>

<section class="section about-section">
    <div class="container">
        <div class="section-header fade-in">
            <h2 class="section-title" style="font-family: 'Playfair Display', serif; background: var(--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">The Essence of Aurora Beauty</h2>
            <p class="section-subtitle" style="font-family: 'Lato', sans-serif; color: var(--text-muted);">A celebration of natural radiance, inspired by Nepal’s timeless beauty.</p>
        </div>

        <!-- Brand Story -->
        <div class="about-content stagger-item" data-delay="0.1">
            <h3>Our Journey</h3>
            <p>Nestled in the heart of Kathmandu, Aurora Beauty was born from a dream to redefine luxury skincare. Drawing inspiration from the serene Himalayas and Nepal’s vibrant culture, we craft eco-conscious, cruelty-free products that honor the earth and elevate your beauty ritual.</p>
        </div>

        <!-- Parallax Image -->
        <!-- <div class="parallax-image"></div> -->

        <!-- Mission -->
        <div class="about-content stagger-item" data-delay="0.2">
            <h3>Our Promise</h3>
            <p>At Aurora Beauty, we’re committed to sustainability, authenticity, and empowerment. Every product is made with natural, organic ingredients sourced responsibly, supporting local Nepali communities and preserving our planet’s beauty for generations to come.</p>
        </div>

        <!-- Founder -->
        <div class="about-content stagger-item" data-delay="0.3">
            <h3>Meet Our Visionary</h3>
            <p>Founded by Your Founder’s Name, a trailblazer in natural skincare, Aurora Beauty embodies her passion for blending tradition with innovation. Her vision is to create a beauty experience that feels like a journey through Nepal’s sacred landscapes, nurturing both skin and soul.</p>
        </div>

        <!-- Call to Action -->
        <div class="text-center stagger-item" data-delay="0.4" style="margin-top: 3rem;">
            <a href="?page=shop" class="btn btn-primary" style="font-family: 'Lato', sans-serif; background: var(--primary-gradient); color: white; border-radius: var(--border-radius-sm); padding: 1rem 2rem; box-shadow: var(--shadow-soft); transition: all 0.3s ease;">Discover Our Collection</a>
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
file_put_contents('C:/xampp/htdocs/aurora-beauty/debug.txt', date('Y-m-d H:i:s') . " - about.php loaded\n", FILE_APPEND);
include __DIR__ . '/../includes/footer.php';
ob_end_flush();
?>