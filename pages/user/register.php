<?php
// aurora-beauty/pages/user/register.php
require_once $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/config.php';
$page_title = "Join Aurora | Aurora Beauty";
include INCLUDES_PATH . '/header.php';

$errors = isset($_SESSION['register_errors']) ? $_SESSION['register_errors'] : [];
$success = isset($_SESSION['register_success']) ? $_SESSION['register_success'] : '';
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
unset($_SESSION['register_errors'], $_SESSION['register_success'], $_SESSION['form_data']);
?>

<div class="luxury-backdrop">
    <div class="luxury-glow"></div>
</div>

<section class="luxury-register">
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
                <h2 class="form-title">Begin Your Journey</h2>
                <p class="form-subtitle">Join our exclusive beauty community</p>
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

            <form class="luxury-form" id="registerForm">
                <div class="form-grid">
                    <div class="form-field">
                        <label class="field-label">Full Name</label>
                        <input type="text" name="name" 
                               value="<?php echo isset($form_data['name']) ? htmlspecialchars($form_data['name']) : ''; ?>" 
                               class="luxury-input" required>
                        <div class="field-line"></div>
                    </div>

                    <div class="form-field">
                        <label class="field-label">Email Address</label>
                        <input type="email" name="email" 
                               value="<?php echo isset($form_data['email']) ? htmlspecialchars($form_data['email']) : ''; ?>" 
                               class="luxury-input" required>
                        <div class="field-line"></div>
                    </div>
                </div>

                <div class="form-field">
                    <label class="field-label">Phone Number <span class="optional">Optional</span></label>
                    <input type="tel" name="phone" 
                           value="<?php echo isset($form_data['phone']) ? htmlspecialchars($form_data['phone']) : ''; ?>" 
                           class="luxury-input">
                    <div class="field-line"></div>
                </div>

                <div class="form-field">
                    <label class="field-label">Create Password</label>
                    <div class="password-field">
                        <input type="password" name="password" class="luxury-input" required>
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="field-line"></div>
                    <div class="password-strength">
                        <div class="strength-track">
                            <div class="strength-fill" id="passwordStrength"></div>
                        </div>
                        <span class="strength-text" id="passwordStrengthText">Password strength</span>
                    </div>
                </div>

                <div class="form-field">
                    <label class="field-label">Confirm Password</label>
                    <div class="password-field">
                        <input type="password" name="confirm_password" class="luxury-input" required>
                        <button type="button" class="password-toggle" onclick="togglePassword(this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="field-line"></div>
                    <div class="field-hint" id="passwordMatchText"></div>
                </div>

                <div class="form-options">
                    <label class="luxury-checkbox">
                        <input type="checkbox" name="terms" required>
                        <span class="checkmark"></span>
                        <span class="checkbox-text">
                            I agree to the <a href="#" class="text-link">Terms of Service</a> and <a href="#" class="text-link">Privacy Policy</a>
                        </span>
                    </label>
                    <br>
                    <label class="luxury-checkbox">
                        <input type="checkbox" name="newsletter" checked>
                        <span class="checkmark"></span>
                        <span class="checkbox-text">
                            Subscribe for exclusive offers and beauty insights
                        </span>
                    </label>
                </div>
                    </br>
                <button type="submit" class="luxury-button">
                    <span class="button-text">Create Account</span>
                    <div class="button-loader">
                        <div class="loader-spinner"></div>
                    </div>
                </button>
            </form>

            <div class="form-footer">
                <p>Already have an account? <a href="?page=login" class="text-link">Sign in here</a></p>
            </div>
        </div>
    </div>
</section>

<style>
/* Luxury Base */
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

.luxury-register {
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

/* Luxury Form */
.luxury-form {
    space-y: 2.5rem;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.form-field {
    position: relative;
    margin-bottom: 2.5rem;
}

.field-label {
    display: block;
    font-size: 0.9rem;
    font-weight: 500;
    color: var(--dark-text);
    margin-bottom: 0.8rem;
    letter-spacing: 0.3px;
}

.optional {
    color: var(--light-text);
    font-weight: 300;
    font-size: 0.8rem;
}

.luxury-input {
    width: 100%;
    padding: 1rem 0;
    border: none;
    background: transparent;
    font-size: 1rem;
    color: var(--dark-text);
    outline: none;
    transition: all 0.3s ease;
}

.field-line {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 1px;
    background: rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.luxury-input:focus ~ .field-line {
    height: 2px;
    background: linear-gradient(90deg, var(--pastel-pink), var(--accent-color));
}

.password-field {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--light-text);
    cursor: pointer;
    padding: 0.5rem;
    transition: color 0.3s ease;
}

.password-toggle:hover {
    color: var(--accent-color);
}

/* Password Strength */
.password-strength {
    margin-top: 1rem;
}

.strength-track {
    height: 4px;
    background: rgba(0, 0, 0, 0.1);
    border-radius: 2px;
    overflow: hidden;
    margin-bottom: 0.5rem;
}

.strength-fill {
    height: 100%;
    width: 0%;
    border-radius: 2px;
    transition: all 0.4s ease;
}

.field-hint {
    font-size: 0.8rem;
    margin-top: 0.5rem;
    color: var(--light-text);
}

/* Form Options */
.form-options {
    space-y: 1.5rem;
}

.luxury-checkbox {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    cursor: pointer;
}

.luxury-checkbox input {
    display: none;
}

.checkmark {
    width: 18px;
    height: 18px;
    border: 2px solid rgba(0, 0, 0, 0.2);
    border-radius: 4px;
    position: relative;
    transition: all 0.3s ease;
    flex-shrink: 0;
    margin-top: 0.1rem;
}

.luxury-checkbox input:checked + .checkmark {
    background: var(--accent-color);
    border-color: var(--accent-color);
}

.luxury-checkbox input:checked + .checkmark::after {
    content: '✓';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 0.7rem;
    font-weight: bold;
}

.checkbox-text {
    font-size: 0.9rem;
    color: var(--dark-text);
    line-height: 1.4;
}

.text-link {
    color: var(--accent-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.text-link:hover {
    color: var(--pastel-pink);
}

/* Luxury Button */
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
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    box-shadow: 0 8px 25px rgba(195, 126, 219, 0.3);
}

.luxury-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(195, 126, 219, 0.4);
}

.button-loader {
    display: none;
}

.loader-spinner {
    width: 18px;
    height: 18px;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.luxury-button.loading .button-text {
    opacity: 0;
}

.luxury-button.loading .button-loader {
    display: block;
}

/* Form Footer */
.form-footer {
    text-align: center;
    margin-top: 2.5rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(0, 0, 0, 0.1);
}

.form-footer p {
    color: var(--light-text);
    margin: 0;
    font-size: 0.95rem;
}

/* Luxury Alerts */
.luxury-alert {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    border-radius: 12px;
    margin-bottom: 2rem;
    animation: slideIn 0.3s ease;
}

.luxury-alert.success {
    background: rgba(76, 175, 80, 0.08);
    border: 1px solid rgba(76, 175, 80, 0.2);
}

.luxury-alert.error {
    background: rgba(244, 67, 54, 0.05);
    border: 1px solid rgba(244, 67, 54, 0.15);
}

.alert-icon {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: 600;
    flex-shrink: 0;
    margin-top: 0.1rem;
}

.luxury-alert.success .alert-icon {
    background: #4CAF50;
    color: white;
}

.luxury-alert.error .alert-icon {
    background: #f44336;
    color: white;
}

.alert-content p {
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.4;
}

/* Animations */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 968px) {
    .luxury-container {
        grid-template-columns: 1fr;
        max-width: 500px;
    }
    
    .luxury-brand-panel {
        padding: 3rem 2rem;
        text-align: center;
    }
    
    .form-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .luxury-register {
        padding: 1rem;
    }
    
    .luxury-form-panel {
        padding: 3rem 2rem;
    }
    
    .form-title {
        font-size: 2rem;
    }
}
</style>

<script>
// Add your existing JavaScript functions here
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

// Add your existing password strength and form submission logic
</script>

<?php include INCLUDES_PATH . '/footer.php'; ?>