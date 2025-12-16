<?php
// aurora-beauty/models/Payment.php

class Payment {
    private $conn;
    private $table_name = "payments";

    public $id;
    public $order_id;
    public $payment_method;
    public $payment_status;
    public $transaction_id;
    public $amount;
    public $currency;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create payment
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET order_id=:order_id, payment_method=:payment_method, 
                  payment_status=:payment_status, transaction_id=:transaction_id, 
                  amount=:amount, currency=:currency";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->order_id = htmlspecialchars(strip_tags($this->order_id));
        $this->payment_method = htmlspecialchars(strip_tags($this->payment_method));
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        $this->transaction_id = htmlspecialchars(strip_tags($this->transaction_id));
        $this->amount = htmlspecialchars(strip_tags($this->amount));
        $this->currency = htmlspecialchars(strip_tags($this->currency));

        // Bind values
        $stmt->bindParam(":order_id", $this->order_id);
        $stmt->bindParam(":payment_method", $this->payment_method);
        $stmt->bindParam(":payment_status", $this->payment_status);
        $stmt->bindParam(":transaction_id", $this->transaction_id);
        $stmt->bindParam(":amount", $this->amount);
        $stmt->bindParam(":currency", $this->currency);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Read payment by order ID
    public function readByOrder() {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE order_id = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->order_id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id = $row['id'];
            $this->payment_method = $row['payment_method'];
            $this->payment_status = $row['payment_status'];
            $this->transaction_id = $row['transaction_id'];
            $this->amount = $row['amount'];
            $this->currency = $row['currency'];
            $this->created_at = $row['created_at'];
            
            return true;
        }

        return false;
    }

    // Update payment status
    public function updateStatus() {
        $query = "UPDATE " . $this->table_name . " 
                  SET payment_status=:payment_status 
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->payment_status = htmlspecialchars(strip_tags($this->payment_status));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind values
        $stmt->bindParam(":payment_status", $this->payment_status);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>