<?php
// aurora-beauty/models/Order.php

class Order {
    private $conn;
    private $table_name = "orders";

    public $id;
    public $user_id;
    public $transaction_id;
    public $total_amount;
    public $status;
    public $shipping_address;
    public $billing_address;
    public $customer_note;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create order
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET user_id=:user_id, transaction_id=:transaction_id, 
                  total_amount=:total_amount, status=:status, 
                  shipping_address=:shipping_address, billing_address=:billing_address, 
                  customer_note=:customer_note";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->transaction_id = htmlspecialchars(strip_tags($this->transaction_id));
        $this->total_amount = htmlspecialchars(strip_tags($this->total_amount));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->shipping_address = htmlspecialchars(strip_tags($this->shipping_address));
        $this->billing_address = htmlspecialchars(strip_tags($this->billing_address));
        $this->customer_note = htmlspecialchars(strip_tags($this->customer_note));

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":transaction_id", $this->transaction_id);
        $stmt->bindParam(":total_amount", $this->total_amount);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":shipping_address", $this->shipping_address);
        $stmt->bindParam(":billing_address", $this->billing_address);
        $stmt->bindParam(":customer_note", $this->customer_note);

        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all orders
    public function readAll($from_record_num, $records_per_page) {
        $query = "SELECT o.*, u.first_name, u.last_name, u.email 
                  FROM " . $this->table_name . " o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  ORDER BY o.created_at DESC 
                  LIMIT ?, ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(2, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Read orders by user
    public function readByUser($user_id, $from_record_num, $records_per_page) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE user_id = ? 
                  ORDER BY created_at DESC 
                  LIMIT ?, ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->bindParam(2, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(3, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Read single order
    public function readOne() {
        $query = "SELECT o.*, u.first_name, u.last_name, u.email, u.phone 
                  FROM " . $this->table_name . " o 
                  LEFT JOIN users u ON o.user_id = u.id 
                  WHERE o.id = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->user_id = $row['user_id'];
            $this->transaction_id = $row['transaction_id'];
            $this->total_amount = $row['total_amount'];
            $this->status = $row['status'];
            $this->shipping_address = $row['shipping_address'];
            $this->billing_address = $row['billing_address'];
            $this->customer_note = $row['customer_note'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            $this->customer_name = $row['first_name'] . ' ' . $row['last_name'];
            $this->customer_email = $row['email'];
            $this->customer_phone = $row['phone'];
            
            return true;
        }

        return false;
    }

    // Update order status
    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " 
                  SET status=:status 
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind values
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Count all orders
    public function countAll() {
        $query = "SELECT COUNT(*) as total_rows FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total_rows'];
    }

    // Count orders by user
    public function countByUser($user_id) {
        $query = "SELECT COUNT(*) as total_rows FROM " . $this->table_name . " WHERE user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total_rows'];
    }

    // Get order items
    public function getOrderItems() {
        $query = "SELECT oi.*, p.name, p.image, p.sku 
                  FROM order_items oi 
                  LEFT JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        return $stmt;
    }
}
?>