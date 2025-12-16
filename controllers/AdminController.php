<?php
// aurora-beauty/controllers/AdminController.php

class AdminController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get dashboard statistics
    public function getDashboardStats() {
        // Total sales
        $query = "SELECT SUM(total_amount) as total_sales FROM orders WHERE status = 'completed'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $total_sales = $stmt->fetch(PDO::FETCH_ASSOC)['total_sales'] ?? 0;

        // Total orders
        $query = "SELECT COUNT(*) as total_orders FROM orders";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total_orders'] ?? 0;

        // Total customers
        $query = "SELECT COUNT(*) as total_customers FROM users WHERE role = 'customer'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $total_customers = $stmt->fetch(PDO::FETCH_ASSOC)['total_customers'] ?? 0;

        // Total products
        $query = "SELECT COUNT(*) as total_products FROM products";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $total_products = $stmt->fetch(PDO::FETCH_ASSOC)['total_products'] ?? 0;

        // Recent orders
        $query = "SELECT o.*, u.first_name, u.last_name 
                  FROM orders o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  ORDER BY o.created_at DESC 
                  LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Monthly sales data
        $query = "SELECT 
                    YEAR(created_at) as year, 
                    MONTH(created_at) as month, 
                    SUM(total_amount) as monthly_sales 
                  FROM orders 
                  WHERE status = 'completed' 
                  GROUP BY YEAR(created_at), MONTH(created_at) 
                  ORDER BY year, month 
                  LIMIT 6";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $monthly_sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'success' => true,
            'stats' => [
                'total_sales' => $total_sales,
                'total_orders' => $total_orders,
                'total_customers' => $total_customers,
                'total_products' => $total_products
            ],
            'recent_orders' => $recent_orders,
            'monthly_sales' => $monthly_sales
        ];
    }

    // Get all orders
    public function getOrders($page = 1, $per_page = 10, $status = null) {
        $order = new Order($this->conn);
        
        if ($status) {
            $query = "SELECT o.*, u.first_name, u.last_name, u.email 
                      FROM orders o 
                      LEFT JOIN users u ON o.user_id = u.id 
                      WHERE o.status = :status 
                      ORDER BY o.created_at DESC 
                      LIMIT :limit OFFSET :offset";
        } else {
            $query = "SELECT o.*, u.first_name, u.last_name, u.email 
                      FROM orders o 
                      LEFT JOIN users u ON o.user_id = u.id 
                      ORDER BY o.created_at DESC 
                      LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->conn->prepare($query);
        $offset = ($page - 1) * $per_page;
        
        if ($status) {
            $stmt->bindParam(':status', $status);
        }
        
        $stmt->bindParam(':limit', $per_page, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Count total orders
        if ($status) {
            $count_query = "SELECT COUNT(*) as total FROM orders WHERE status = :status";
            $count_stmt = $this->conn->prepare($count_query);
            $count_stmt->bindParam(':status', $status);
            $count_stmt->execute();
        } else {
            $count_query = "SELECT COUNT(*) as total FROM orders";
            $count_stmt = $this->conn->prepare($count_query);
            $count_stmt->execute();
        }

        $total_orders = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
        $total_pages = ceil($total_orders / $per_page);

        return [
            'success' => true,
            'orders' => $orders,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_orders' => $total_orders
            ]
        ];
    }

    // Update order status
    public function updateOrderStatus($order_id, $status) {
        $order = new Order($this->conn);
        $order->id = $order_id;
        $order->status = $status;

        if ($order->updateStatus()) {
            return [
                'success' => true,
                'message' => 'Order status updated successfully.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to update order status.'
        ];
    }

    // Get all products
    public function getProducts($page = 1, $per_page = 10, $category_id = null) {
        $product = new Product($this->conn);
        
        if ($category_id) {
            $stmt = $product->readByCategory($category_id, ($page - 1) * $per_page, $per_page);
            $total_products = $product->countByCategory($category_id);
        } else {
            $stmt = $product->read();
            $total_products = $product->countAll();
        }

        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $row;
        }

        $total_pages = ceil($total_products / $per_page);

        return [
            'success' => true,
            'products' => $products,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_products' => $total_products
            ]
        ];
    }

    // Create product
    public function createProduct($data) {
        $product = new Product($this->conn);
        
        $product->name = $data['name'];
        $product->description = $data['description'];
        $product->price = $data['price'];
        $product->category_id = $data['category_id'];
        $product->sku = $data['sku'];
        $product->image = $data['image'] ?? '';
        $product->images = $data['images'] ?? '';
        $product->in_stock = $data['in_stock'] ?? 1;
        $product->stock_quantity = $data['stock_quantity'] ?? 0;
        $product->featured = $data['featured'] ?? 0;

        if ($product->create()) {
            return [
                'success' => true,
                'message' => 'Product created successfully.',
                'product_id' => $product->id
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to create product.'
        ];
    }

    // Update product
    public function updateProduct($product_id, $data) {
        $product = new Product($this->conn);
        $product->id = $product_id;

        if (!$product->readOne()) {
            return [
                'success' => false,
                'message' => 'Product not found.'
            ];
        }

        $product->name = $data['name'] ?? $product->name;
        $product->description = $data['description'] ?? $product->description;
        $product->price = $data['price'] ?? $product->price;
        $product->category_id = $data['category_id'] ?? $product->category_id;
        $product->sku = $data['sku'] ?? $product->sku;
        $product->image = $data['image'] ?? $product->image;
        $product->images = $data['images'] ?? $product->images;
        $product->in_stock = $data['in_stock'] ?? $product->in_stock;
        $product->stock_quantity = $data['stock_quantity'] ?? $product->stock_quantity;
        $product->featured = $data['featured'] ?? $product->featured;

        if ($product->update()) {
            return [
                'success' => true,
                'message' => 'Product updated successfully.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to update product.'
        ];
    }

    // Delete product
    public function deleteProduct($product_id) {
        $product = new Product($this->conn);
        $product->id = $product_id;

        if ($product->delete()) {
            return [
                'success' => true,
                'message' => 'Product deleted successfully.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to delete product.'
        ];
    }

    // Get all users
    public function getUsers($page = 1, $per_page = 10, $role = null) {
        $user = new User($this->conn);
        
        if ($role) {
            $query = "SELECT id, email, first_name, last_name, role, created_at 
                      FROM users 
                      WHERE role = :role 
                      ORDER BY created_at DESC 
                      LIMIT :limit OFFSET :offset";
        } else {
            $query = "SELECT id, email, first_name, last_name, role, created_at 
                      FROM users 
                      ORDER BY created_at DESC 
                      LIMIT :limit OFFSET :offset";
        }

        $stmt = $this->conn->prepare($query);
        $offset = ($page - 1) * $per_page;
        
        if ($role) {
            $stmt->bindParam(':role', $role);
        }
        
        $stmt->bindParam(':limit', $per_page, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Count total users
        if ($role) {
            $count_query = "SELECT COUNT(*) as total FROM users WHERE role = :role";
            $count_stmt = $this->conn->prepare($count_query);
            $count_stmt->bindParam(':role', $role);
            $count_stmt->execute();
        } else {
            $count_query = "SELECT COUNT(*) as total FROM users";
            $count_stmt = $this->conn->prepare($count_query);
            $count_stmt->execute();
        }

        $total_users = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
        $total_pages = ceil($total_users / $per_page);

        return [
            'success' => true,
            'users' => $users,
            'pagination' => [
                'current_page' => $page,
                'total_pages' => $total_pages,
                'total_users' => $total_users
            ]
        ];
    }

    // Get user details
    public function getUserDetails($user_id) {
        $user = new User($this->conn);
        $user->id = $user_id;

        if ($user->readOne()) {
            return [
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'phone' => $user->phone,
                    'address' => $user->address,
                    'city' => $user->city,
                    'state' => $user->state,
                    'zip_code' => $user->zip_code,
                    'country' => $user->country,
                    'role' => $user->role,
                    'created_at' => $user->created_at
                ]
            ];
        }

        return [
            'success' => false,
            'message' => 'User not found.'
        ];
    }

    // Update user
    public function updateUser($user_id, $data) {
        $user = new User($this->conn);
        $user->id = $user_id;

        if (!$user->readOne()) {
            return [
                'success' => false,
                'message' => 'User not found.'
            ];
        }

        $user->first_name = $data['first_name'] ?? $user->first_name;
        $user->last_name = $data['last_name'] ?? $user->last_name;
        $user->phone = $data['phone'] ?? $user->phone;
        $user->address = $data['address'] ?? $user->address;
        $user->city = $data['city'] ?? $user->city;
        $user->state = $data['state'] ?? $user->state;
        $user->zip_code = $data['zip_code'] ?? $user->zip_code;
        $user->country = $data['country'] ?? $user->country;
        $user->role = $data['role'] ?? $user->role;

        if ($user->update()) {
            return [
                'success' => true,
                'message' => 'User updated successfully.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to update user.'
        ];
    }

    // Delete user
    public function deleteUser($user_id) {
        $user = new User($this->conn);
        $user->id = $user_id;

        if ($user->delete()) {
            return [
                'success' => true,
                'message' => 'User deleted successfully.'
            ];
        }

        return [
            'success' => false,
            'message' => 'Unable to delete user.'
        ];
    }
}
?>