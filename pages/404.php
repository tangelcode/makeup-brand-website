<?php
// aurora-beauty/pages/404.php
ob_start();
$page_title = "Page Not Found | Aurora Beauty";
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="text-center">
            <h1 style="color: var(--deep-pastel-purple);">404 - Page Not Found</h1>
            <p style="color: var(--text-light); font-size: 1.2rem; margin: 1rem 0;">
                Oops! The page you're looking for doesn't exist.
            </p>
            <a href="?page=home" class="btn btn-primary">Return to Home</a>
            <a href="?page=shop" class="btn btn-secondary" style="margin-left: 1rem;">Shop Now</a>
        </div>
    </div>
</section>

<?php
include __DIR__ . '/../includes/footer.php';
ob_end_flush();
?>
