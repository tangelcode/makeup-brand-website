<?php
// aurora-beauty/pages/user/login.php
require_once $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/config.php';
$page_title = "Sign In | Aurora Beauty";
include INCLUDES_PATH . '/header.php';

$errors = isset($_SESSION['login_errors']) ? $_SESSION['login_errors'] : [];
$success = isset($_SESSION['register_success']) ? $_SESSION['register_success'] : '';
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
unset($_SESSION['login_errors'], $_SESSION['register_success'], $_SESSION['form_data']);
?>

<div class="luxury-backdrop">
    <div class="luxury-glow"></div>
</div>

<section class="luxury-login">
    <div class="luxury-container">
        <!-- Left Brand Panel -->
        <div class="luxury-brand-panel">
            <div class="brand-elegance">
                <div class="brand-icon">✦</div>
                <h1 class="brand-title">Aurora</h1>
                <p class="brand-subtitle">Embrace Your Radiance</p>
            </div>
            <div class="luxury-quote">
                <p>"Where beauty meets elegance in every detail"</p>
            </div>
        </div>

        <!-- Right Form Panel -->
        <div class="luxury-form-panel">
            <div class="form-header">
                <h2 class="form-title">Welcome Back</h2>
                <p class="form-subtitle">Sign in to your exclusive account</p>
            </div>

            <?php if ($success): ?>
            <div class="luxury-alert success">
                <div class="alert-icon">✓</div>
                <div class="alert-content">
                    <p><?php echo htmlspecialchars($success); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="luxury-alert error">
                <div class="alert-icon">!</div>
                <div class="alert-content">
                    <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

           <form class="luxury-form" id="loginForm" action="/aurora-beauty/api/auth.php?action=login" method="POST">
                <div class="form-field">
                    <label class="field-label">Email Address</label>
                    <input type="email" name="email" 
                           value="<?php echo isset($form_data['email']) ? htmlspecialchars($form_data['email']) : ''; ?>" 
                           class="luxury-input" required>
                    <div class="field-line"></div>
                </div>

                <div class="form-field">
                    <label class="field-label">Password</label>
                    <div class="password-field">
                        <input type="password" name="password" class="luxury-input" required>
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="field-line"></div>
                    <div class="field-options">
                        <a href="?page=forgot-password" class="forgot-link">Forgot your password?</a>
                    </div>
                </div>

                <div class="form-options">
                    <label class="luxury-checkbox">
                        <input type="checkbox" name="remember">
                        <!-- <span class="checkmark"></span> -->
                        <span class="checkbox-text">Remember me</span>
                    </label>
                </div>

                <button type="submit" class="luxury-button">
                    <span class="button-text">Sign In</span>
                    <div class="button-loader">
                        <div class="loader-spinner"></div>
                    </div>
                </button>
            </form>

            <div class="form-footer">
                <p>New to Aurora? <a href="?page=register" class="text-link">Create an account</a></p>
            </div>
        </div>
    </div>
</section>

<style>
/* ===========================================
   FIXED + IMPROVED LUXURY LOGIN STYLES
   Email + Password spacing perfectly matched
   =========================================== */

.luxury-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #f8f0ff 0%, #e6f3ff 100%);
    z-index: -2;
}

.luxury-glow {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(circle at 20% 80%, rgba(216, 180, 254, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(180, 220, 255, 0.1) 0%, transparent 50%);
    z-index: -1;
}

.luxury-login {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
}

.luxury-container {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    max-width: 1200px;
    width: 100%;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

/* Brand Panel */
.luxury-brand-panel {
    background: linear-gradient(135deg, var(--pastel-pink), var(--accent-color));
    padding: 4rem 3rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.luxury-brand-panel::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="1" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

.brand-elegance {
    position: relative;
    z-index: 2;
}

.brand-icon {
    font-size: 3rem;
    color: white;
    margin-bottom: 1.5rem;
    opacity: 0.9;
}

.brand-title {
    font-size: 3.5rem;
    font-weight: 300;
    color: white;
    margin: 0 0 0.5rem 0;
    letter-spacing: 3px;
}

.brand-subtitle {
    font-size: 1.1rem;
    color: rgba(255, 255, 255, 0.8);
    margin: 0;
    font-weight: 300;
    letter-spacing: 1px;
}

.luxury-quote {
    position: relative;
    z-index: 2;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    padding-top: 2rem;
}

.luxury-quote p {
    color: rgba(255, 255, 255, 0.7);
    font-style: italic;
    font-size: 1rem;
    margin: 0;
    line-height: 1.5;
}

/* Form Panel */
.luxury-form-panel {
    padding: 4rem 3rem;
    background: white;
}

.form-header {
    text-align: center;
    margin-bottom: 3rem;
}

.form-title {
    font-size: 2.5rem;
    font-weight: 350;
    color: var(--dark-text);
    margin: 0 0 1rem 0;
    letter-spacing: 0.5px;
}

.form-subtitle {
    font-size: 1.1rem;
    color: var(--light-text);
    margin: 0;
    font-weight: 300;
}

/* ===========================================
   FIXED FIELD SPACING (THE PROBLEM)
   =========================================== */

/* SAME height for all input rows */
.form-field {
    margin-bottom: 2rem;
}

.luxury-input {
    width: 100%;
    height: 48px;                    /* FIXED → matches password */
    padding: 0 0;
    border: none;
    background: transparent;
    font-size: 1rem;
    color: var(--dark-text);
    outline: none;
}

/* Underline */
.field-line {
    height: 1px;
    background: rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    margin-top: -4px;               /* IMPORTANT: aligns both fields */
}

.luxury-input:focus ~ .field-line {
    height: 2px;
    background: linear-gradient(90deg, var(--pastel-pink), var(--accent-color));
}

/* FIX PASSWORD WRAPPER HEIGHT */
.password-field {
    display: flex;
    align-items: center;
    height: 48px;                   /* EXACT SAME as email field */
}

.password-field input {
    height: 48px !important;
}

/* Fix eye icon from making field bigger */
.password-toggle {
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 0.5rem;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--light-text);
}

.password-toggle i {
    font-size: 1.1rem;
}

/* More */
.forgot-link {
    font-size: 0.9rem;
    color: var(--accent-color);
    text-decoration: none;
}

/* Checkbox */
.form-options {
    margin: 1.5rem 0 2rem;
}

.luxury-checkbox {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.checkmark {
    width: 18px;
    height: 18px;
    border: 2px solid rgba(0, 0, 0, 0.2);
    border-radius: 4px;
}

/* Button */
.luxury-button {
    width: 100%;
    padding: 1.3rem 2rem;
    background: linear-gradient(135deg, var(--pastel-pink), var(--accent-color));
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Footer */
.form-footer {
    text-align: center;
    margin-top: 3rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
}

.text-link {
    color: var(--accent-color);
}

</style>

<script>
function togglePassword(button) {
    const input = button.parentNode.querySelector('input');
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Add your existing login form submission logic
document.getElementById('loginForm').addEventListener('submit', function() {
    const submitBtn = this.querySelector('.luxury-button');
    submitBtn.classList.add('loading');
});
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('.luxury-button');
    submitBtn.classList.add('loading');
    
    fetch('/aurora-beauty/api/auth.php?action=login', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        submitBtn.classList.remove('loading');
        
        if (data.success) {
            window.location.href = data.redirect;
        } else {
            // Show errors - you'll need to add error display logic
            alert('Login failed: ' + data.errors.join(', '));
        }
    })
    .catch(error => {
        submitBtn.classList.remove('loading');
        alert('Login error: ' + error.message);
    });
});
    // Your existing login submission logic here
    // Make sure to remove loading class on success/error
</script>

<?php include INCLUDES_PATH . '/footer.php'; ?>