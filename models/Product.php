<?php
// aurora-beauty/models/Product.php

class Product {
    private $conn;
    private $table_name = "products";

    public $id;
    public $name;
    public $description;
    public $price;
    public $category_id;
    public $sku;
    public $image;
    public $images;
    public $in_stock;
    public $stock_quantity;
    public $featured;
    public $created_at;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all products
    public function read() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Read single product
    public function readOne() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = ? 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->category_id = $row['category_id'];
            $this->category_name = $row['category_name'];
            $this->sku = $row['sku'];
            $this->image = $row['image'];
            $this->images = $row['images'];
            $this->in_stock = $row['in_stock'];
            $this->stock_quantity = $row['stock_quantity'];
            $this->featured = $row['featured'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return true;
        }

        return false;
    }

    // Read products by category
    public function readByCategory($category_id, $from_record_num, $records_per_page) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.category_id = ? 
                  ORDER BY p.created_at DESC 
                  LIMIT ?, ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $category_id);
        $stmt->bindParam(2, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(3, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Read featured products
    public function readFeatured() {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.featured = 1 
                  ORDER BY p.created_at DESC 
                  LIMIT 0,8";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    // Search products
    public function search($keywords, $from_record_num, $records_per_page) {
        $query = "SELECT p.*, c.name as category_name 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ? 
                  ORDER BY p.created_at DESC 
                  LIMIT ?, ?";

        $keywords = "%{$keywords}%";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->bindParam(4, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam(5, $records_per_page, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt;
    }

    // Count products for search
    public function countSearch($keywords) {
        $query = "SELECT COUNT(*) as total_rows 
                  FROM " . $this->table_name . " p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.name LIKE ? OR p.description LIKE ? OR c.name LIKE ?";

        $keywords = "%{$keywords}%";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total_rows'];
    }

    // Count all products
    public function countAll() {
        $query = "SELECT COUNT(*) as total_rows FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total_rows'];
    }

    // Count products by category
    public function countByCategory($category_id) {
        $query = "SELECT COUNT(*) as total_rows FROM " . $this->table_name . " WHERE category_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $category_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row['total_rows'];
    }

    // Create product
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, 
                  category_id=:category_id, sku=:sku, image=:image, images=:images, 
                  in_stock=:in_stock, stock_quantity=:stock_quantity, featured=:featured";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->sku = htmlspecialchars(strip_tags($this->sku));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->images = htmlspecialchars(strip_tags($this->images));
        $this->in_stock = htmlspecialchars(strip_tags($this->in_stock));
        $this->stock_quantity = htmlspecialchars(strip_tags($this->stock_quantity));
        $this->featured = htmlspecialchars(strip_tags($this->featured));

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":sku", $this->sku);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":images", $this->images);
        $stmt->bindParam(":in_stock", $this->in_stock);
        $stmt->bindParam(":stock_quantity", $this->stock_quantity);
        $stmt->bindParam(":featured", $this->featured);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Update product
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET name=:name, description=:description, price=:price, 
                  category_id=:category_id, sku=:sku, image=:image, images=:images, 
                  in_stock=:in_stock, stock_quantity=:stock_quantity, featured=:featured 
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->sku = htmlspecialchars(strip_tags($this->sku));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->images = htmlspecialchars(strip_tags($this->images));
        $this->in_stock = htmlspecialchars(strip_tags($this->in_stock));
        $this->stock_quantity = htmlspecialchars(strip_tags($this->stock_quantity));
        $this->featured = htmlspecialchars(strip_tags($this->featured));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":sku", $this->sku);
        $stmt->bindParam(":image", $this->image);
        $stmt->bindParam(":images", $this->images);
        $stmt->bindParam(":in_stock", $this->in_stock);
        $stmt->bindParam(":stock_quantity", $this->stock_quantity);
        $stmt->bindParam(":featured", $this->featured);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete product
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>