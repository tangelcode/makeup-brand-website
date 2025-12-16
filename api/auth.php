<!-- <?php
// DEBUG: Check if files are loading properly
error_log("=== AUTH.PHP STARTED ===");

// Test config loading
$config_path = $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/config.php';
error_log("Config path: " . $config_path);
error_log("Config exists: " . (file_exists($config_path) ? 'YES' : 'NO'));

require_once $config_path;
error_log("Config loaded successfully");

// Test database loading  
$db_path = $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/database.php';
error_log("Database path: " . $db_path);
error_log("Database exists: " . (file_exists($db_path) ? 'YES' : 'NO'));

require_once $db_path;
error_log("Database class loaded");

// Test database connection
try {
    $database = new Database();
    error_log("Database instance created");
    
    $db = $database->getConnection();
    error_log("Database connection successful");
    
    // Test a simple query
    $stmt = $db->query("SELECT 1");
    error_log("Test query executed successfully");
    
} catch (Exception $e) {
    error_log("DATABASE ERROR: " . $e->getMessage());
}

error_log("=== AUTH.PHP READY ===");

// Continue with your existing code...
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// aurora-beauty/api/auth.php
ob_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/config.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/config/database.php'; // Use the PDO version

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    $database = new Database();
    $db = $database->getConnection(); // This returns PDO connection

    if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
        $newsletter = isset($_POST['newsletter']) ? true : false;
        $terms = isset($_POST['terms']) ? true : false;
        
        $errors = [];
        
        // Validation
        if (empty($name)) $errors[] = 'Full name is required.';
        if (empty($email)) $errors[] = 'Email is required.';
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email format.';
        if (empty($password)) $errors[] = 'Password is required.';
        if ($password !== $confirm_password) $errors[] = 'Passwords do not match.';
        if (!$terms) $errors[] = 'You must agree to the Terms and Privacy Policy.';
        
        // Password strength
        if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
        elseif (!preg_match('/[A-Z]/', $password)) $errors[] = 'Password must include at least one uppercase letter.';
        elseif (!preg_match('/[a-z]/', $password)) $errors[] = 'Password must include at least one lowercase letter.';
        elseif (!preg_match('/[0-9]/', $password)) $errors[] = 'Password must include at least one number.';
        elseif (!preg_match('/[^A-Za-z0-9]/', $password)) $errors[] = 'Password must include at least one special character.';
        
        if (empty($errors)) {
            // Check if email exists using PDO
            $stmt = $db->prepare("SELECT id FROM users WHERE email = :email");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $errors[] = 'Email already registered.';
            } else {
                // Insert user using PDO
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = 'customer';
                
                $stmt = $db->prepare("INSERT INTO users (email, password, role, created_at) VALUES (:email, :password, :role, NOW())");
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $hashed_password);
                $stmt->bindParam(':role', $role);
                
                if ($stmt->execute()) {
                    // Newsletter if opted in
                    if ($newsletter) {
                        try {
                            $stmt = $db->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (:email, NOW())");
                            $stmt->bindParam(':email', $email);
                            $stmt->execute();
                        } catch (Exception $e) {
                            // Newsletter fail shouldn't stop registration
                            error_log('Newsletter subscription failed: ' . $e->getMessage());
                        }
                    }
                    
                    $_SESSION['register_success'] = 'Registration successful! Please log in.';
                    echo json_encode([
                        'success' => true, 
                        'message' => 'Registration successful!', 
                        'redirect' => '?page=login'
                    ]);
                    ob_end_flush();
                    exit;
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
            }
        }
        
        $_SESSION['register_errors'] = $errors;
        $_SESSION['form_data'] = ['name' => $name, 'email' => $email, 'phone' => $phone];
        echo json_encode(['success' => false, 'errors' => $errors]);
        ob_end_flush();
        exit;
    }
    
   // Add login handler too
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    $errors = [];
    
    if (empty($email) || empty($password)) {
        $errors[] = 'Email and password are required.';
    }
    
    if (empty($errors)) {
        // FIXED: Removed 'name' from SELECT since it doesn't exist in your table
        $stmt = $db->prepare("SELECT id, email, password FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        
        if ($stmt->rowCount() === 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['email']; // Use email since name column doesn't exist
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Login successful', 
                    'redirect' => '?page=profile'
                ]);
                ob_end_flush();
                exit;
            } else {
                $errors[] = 'Incorrect password.';
            }
        } else {
            $errors[] = 'Email not found.';
        }
    }
    
    $_SESSION['login_errors'] = $errors;
    $_SESSION['form_data'] = ['email' => $email];
    echo json_encode(['success' => false, 'errors' => $errors]);
    ob_end_flush();
    exit;
}
    
    echo json_encode(['success' => false, 'message' => 'Invalid action: ' . $action]);
    ob_end_flush();
    
} catch (Exception $e) {
    error_log('Auth API Error: ' . $e->getMessage());
    
    echo json_encode([
        'success' => false, 
        'errors' => ['Server error: ' . $e->getMessage()]
    ]);
    ob_end_flush();
}
?> -->