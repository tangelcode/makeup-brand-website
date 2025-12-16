<?php
// aurora-beauty/controllers/CustomerController.php

class CustomerController {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register new customer
    public function register($data) {
        $user = new User($this->conn);
        
        $user->email = $data['email'];
        $user->password = $data['password'];
        $user->first_name = $data['first_name'];
        $user->last_name = $data['last_name'] ?? '';
        $user->phone = $data['phone'] ?? '';
        $user->role = 'customer';

        if ($user->emailExists()) {
            return [
                'success' => false,
                'message' => 'Email already exists. Please use a different email or try logging in.'
            ];
        }

        if ($user->create()) {
            return [
                'success' => true,
                'message' => 'Account created successfully! Please check your email to verify your account.',
                'user_id' => $user->id
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to create account. Please try again later.'
        ];
    }

    // Login customer
    public function login($email, $password, $remember_me = false) {
        $user = new User($this->conn);
        $user->email = $email;

        if ($user->emailExists()) {
            if (password_verify($password, $user->password)) {
                // Check if user is active
                if (isset($user->status) && $user->status === 'inactive') {
                    return [
                        'success' => false,
                        'message' => 'Account is inactive. Please contact support.'
                    ];
                }

                // Set session variables
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_email'] = $user->email;
                $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
                $_SESSION['user_role'] = $user->role;

                // Set remember me cookie if requested
                if ($remember_me) {
                    $token = bin2hex(random_bytes(32));
                    $expires = time() + (30 * 24 * 60 * 60); // 30 days

                    setcookie('remember_me', $token, $expires, '/', '', false, true);

                    // Store token in database
                    $this->storeRememberToken($user->id, $token, date('Y-m-d H:i:s', $expires));
                }

                // Update last login
                $this->updateLastLogin($user->id);

                return [
                    'success' => true,
                    'message' => 'Login successful! Welcome back, ' . $user->first_name . '.',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->first_name . ' ' . $user->last_name,
                        'email' => $user->email,
                        'role' => $user->role
                    ]
                ];
            }
        }

        return [
            'success' => false,
            'message' => 'Invalid email or password. Please try again.'
        ];
    }

    // Store remember token
    private function storeRememberToken($user_id, $token, $expires) {
        try {
            $query = "INSERT INTO remember_tokens (user_id, token, expires) 
                      VALUES (:user_id, :token, :expires) 
                      ON DUPLICATE KEY UPDATE token = :token_update, expires = :expires_update";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':token', $token);
            $stmt->bindParam(':expires', $expires);
            $stmt->bindParam(':token_update', $token);
            $stmt->bindParam(':expires_update', $expires);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Remember token error: " . $e->getMessage());
            return false;
        }
    }

    // Update last login timestamp
    private function updateLastLogin($user_id) {
        try {
            $query = "UPDATE users SET last_login = NOW() WHERE id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Last login update error: " . $e->getMessage());
            return false;
        }
    }

    // Logout user
    public function logout() {
        // Clear remember me token
        if (isset($_COOKIE['remember_me'])) {
            $this->clearRememberToken($_SESSION['user_id']);
            setcookie('remember_me', '', time() - 3600, '/');
        }

        // Destroy session
        session_unset();
        session_destroy();

        return [
            'success' => true,
            'message' => 'Logged out successfully.'
        ];
    }

    // Clear remember token
    private function clearRememberToken($user_id) {
        try {
            $query = "DELETE FROM remember_tokens WHERE user_id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Clear remember token error: " . $e->getMessage());
            return false;
        }
    }

    // Get customer profile
    public function getProfile($user_id) {
        try {
            $user = new User($this->conn);
            $user->id = $user_id;

            if ($user->readOne()) {
                return [
                    'success' => true,
                    'user' => [
                        'email' => $user->email,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'phone' => $user->phone,
                        'address' => $user->address,
                        'city' => $user->city,
                        'state' => $user->state,
                        'zip_code' => $user->zip_code,
                        'country' => $user->country,
                        'created_at' => $user->created_at,
                        'last_login' => $user->last_login ?? 'Never'
                    ]
                ];
            }

            return [
                'success' => false,
                'message' => 'User profile not found.'
            ];
        } catch (PDOException $e) {
            error_log("Get profile error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Unable to retrieve profile. Please try again later.'
            ];
        }
    }

    // Update customer profile
    public function updateProfile($user_id, $data) {
        try {
            $user = new User($this->conn);
            $user->id = $user_id;

            if (!$user->readOne()) {
                return [
                    'success' => false,
                    'message' => 'User not found.'
                ];
            }

            // Update only provided fields
            $user->first_name = $data['first_name'] ?? $user->first_name;
            $user->last_name = $data['last_name'] ?? $user->last_name;
            $user->phone = $data['phone'] ?? $user->phone;
            $user->address = $data['address'] ?? $user->address;
            $user->city = $data['city'] ?? $user->city;
            $user->state = $data['state'] ?? $user->state;
            $user->zip_code = $data['zip_code'] ?? $user->zip_code;
            $user->country = $data['country'] ?? $user->country;

            if ($user->update()) {
                // Update session name if changed
                if (isset($data['first_name']) || isset($data['last_name'])) {
                    $_SESSION['user_name'] = $user->first_name . ' ' . $user->last_name;
                }

                return [
                    'success' => true,
                    'message' => 'Profile updated successfully.',
                    'user' => [
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'email' => $user->email
                    ]
                ];
            }

            return [
                'success' => false,
                'message' => 'Unable to update profile. Please try again.'
            ];
        } catch (PDOException $e) {
            error_log("Update profile error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while updating your profile.'
            ];
        }
    }

    // Update customer password
    public function updatePassword($user_id, $current_password, $new_password) {
        try {
            $user = new User($this->conn);
            $user->id = $user_id;

            if (!$user->readOne()) {
                return [
                    'success' => false,
                    'message' => 'User not found.'
                ];
            }

            // Verify current password
            if (!password_verify($current_password, $user->password)) {
                return [
                    'success' => false,
                    'message' => 'Current password is incorrect.'
                ];
            }

            // Validate new password strength
            $validation = $this->validatePassword($new_password);
            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => $validation['message']
                ];
            }

            $user->password = $new_password;

            if ($user->updatePassword()) {
                return [
                    'success' => true,
                    'message' => 'Password updated successfully.'
                ];
            }

            return [
                'success' => false,
                'message' => 'Unable to update password. Please try again.'
            ];
        } catch (PDOException $e) {
            error_log("Update password error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while updating your password.'
            ];
        }
    }

    // Validate password strength
    private function validatePassword($password) {
        if (strlen($password) < 8) {
            return [
                'valid' => false,
                'message' => 'Password must be at least 8 characters long.'
            ];
        }

        if (!preg_match('/[A-Z]/', $password)) {
            return [
                'valid' => false,
                'message' => 'Password must contain at least one uppercase letter.'
            ];
        }

        if (!preg_match('/[a-z]/', $password)) {
            return [
                'valid' => false,
                'message' => 'Password must contain at least one lowercase letter.'
            ];
        }

        if (!preg_match('/[0-9]/', $password)) {
            return [
                'valid' => false,
                'message' => 'Password must contain at least one number.'
            ];
        }

        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            return [
                'valid' => false,
                'message' => 'Password must contain at least one special character.'
            ];
        }

        return ['valid' => true, 'message' => 'Password is valid.'];
    }

    // Get customer orders
    public function getOrders($user_id, $page = 1, $per_page = 10, $status = null) {
        try {
            $order = new Order($this->conn);
            
            // Calculate offset
            $offset = ($page - 1) * $per_page;
            
            // Get orders
            $orders = $order->readByUser($user_id, $offset, $per_page, $status);
            $total_orders = $order->countByUser($user_id, $status);
            $total_pages = ceil($total_orders / $per_page);

            return [
                'success' => true,
                'orders' => $orders,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $total_pages,
                    'total_orders' => $total_orders,
                    'per_page' => $per_page
                ]
            ];
        } catch (PDOException $e) {
            error_log("Get orders error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Unable to retrieve orders. Please try again later.'
            ];
        }
    }

    // Get customer order details
    public function getOrderDetails($user_id, $order_id) {
        try {
            $order = new Order($this->conn);
            $order->id = $order_id;

            if ($order->readOne()) {
                // Check if order belongs to user or user is admin
                if ($order->user_id != $user_id && (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin')) {
                    return [
                        'success' => false,
                        'message' => 'Access denied. You can only view your own orders.'
                    ];
                }

                $order_items = $order->getOrderItems();
                $payment_info = $order->getPaymentInfo();

                return [
                    'success' => true,
                    'order' => [
                        'id' => $order->id,
                        'transaction_id' => $order->transaction_id,
                        'total_amount' => $order->total_amount,
                        'status' => $order->status,
                        'shipping_address' => json_decode($order->shipping_address, true),
                        'billing_address' => json_decode($order->billing_address, true),
                        'customer_note' => $order->customer_note,
                        'created_at' => $order->created_at,
                        'updated_at' => $order->updated_at,
                        'items' => $order_items,
                        'payment' => $payment_info
                    ]
                ];
            }

            return [
                'success' => false,
                'message' => 'Order not found.'
            ];
        } catch (PDOException $e) {
            error_log("Get order details error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Unable to retrieve order details. Please try again later.'
            ];
        }
    }

    // Request password reset
    public function requestPasswordReset($email) {
        try {
            $user = new User($this->conn);
            $user->email = $email;

            if ($user->emailExists()) {
                // Generate reset token
                $reset_token = bin2hex(random_bytes(32));
                $expires = date('Y-m-d H:i:s', time() + (60 * 60)); // 1 hour

                // Store reset token
                $query = "UPDATE users SET reset_token = :reset_token, reset_expires = :expires WHERE email = :email";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':reset_token', $reset_token);
                $stmt->bindParam(':expires', $expires);
                $stmt->bindParam(':email', $email);

                if ($stmt->execute()) {
                    // In a real application, you would send an email here
                    return [
                        'success' => true,
                        'message' => 'Password reset instructions have been sent to your email.',
                        'token' => $reset_token // Remove this in production - only for testing
                    ];
                }
            }

            // Always return success to prevent email enumeration
            return [
                'success' => true,
                'message' => 'If your email exists in our system, you will receive password reset instructions.'
            ];
        } catch (PDOException $e) {
            error_log("Password reset request error: " . $e->getMessage());
            return [
                'success' => true, // Still return success for security
                'message' => 'If your email exists in our system, you will receive password reset instructions.'
            ];
        }
    }

    // Reset password with token
    public function resetPassword($token, $new_password) {
        try {
            // Validate token and get user
            $query = "SELECT id FROM users WHERE reset_token = :token AND reset_expires > NOW()";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':token', $token);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $user_id = $stmt->fetch(PDO::FETCH_ASSOC)['id'];

                // Validate new password
                $validation = $this->validatePassword($new_password);
                if (!$validation['valid']) {
                    return [
                        'success' => false,
                        'message' => $validation['message']
                    ];
                }

                // Update password and clear reset token
                $user = new User($this->conn);
                $user->id = $user_id;
                $user->password = $new_password;

                if ($user->updatePassword()) {
                    // Clear reset token
                    $clear_query = "UPDATE users SET reset_token = NULL, reset_expires = NULL WHERE id = :user_id";
                    $clear_stmt = $this->conn->prepare($clear_query);
                    $clear_stmt->bindParam(':user_id', $user_id);
                    $clear_stmt->execute();

                    return [
                        'success' => true,
                        'message' => 'Password has been reset successfully. You can now login with your new password.'
                    ];
                }
            }

            return [
                'success' => false,
                'message' => 'Invalid or expired reset token. Please request a new password reset.'
            ];
        } catch (PDOException $e) {
            error_log("Password reset error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Unable to reset password. Please try again.'
            ];
        }
    }
}
?>