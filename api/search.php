<?php
// aurora-beauty/api/search.php - Fixed to work without stock column
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

try {
    // Initialize database
    $database = new Database();
    $db = $database->getConnection();
    
    // Get and validate search query
    $query = isset($_GET['q']) ? trim($_GET['q']) : '';
    
    // Log the incoming request
    error_log("=== Search Request ===");
    error_log("Query: " . $query);
    
    // Validate query length
    if (empty($query)) {
        echo json_encode([
            'success' => false,
            'message' => 'Please enter a search term',
            'products' => []
        ]);
        exit;
    }
    
    if (strlen($query) < 2) {
        echo json_encode([
            'success' => false,
            'message' => 'Search term must be at least 2 characters',
            'products' => []
        ]);
        exit;
    }
    
    // First, check if products table has any data
    $checkStmt = $db->query("SELECT COUNT(*) as total FROM products");
    $totalProducts = $checkStmt->fetch(PDO::FETCH_ASSOC)['total'];
    error_log("Total products in database: " . $totalProducts);
    
    if ($totalProducts == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'No products available in the database',
            'products' => []
        ]);
        exit;
    }
    
    // Prepare search patterns
    $searchPattern = "%$query%";
    $exactPattern = "$query%";
    
    // Build the search query WITHOUT stock column
    $sql = "
        SELECT 
            id, 
            name, 
            price, 
            image_url, 
            category
        FROM products 
        WHERE 
            name LIKE :search OR category LIKE :search
        ORDER BY 
            CASE 
                WHEN name LIKE :exact THEN 1
                WHEN category LIKE :exact THEN 2
                WHEN name LIKE :search THEN 3
                ELSE 4
            END,
            name ASC
        LIMIT 20
    ";
    
    error_log("SQL Query: " . $sql);
    error_log("Search pattern: " . $searchPattern);
    
    // Execute search
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':search', $searchPattern, PDO::PARAM_STR);
    $stmt->bindParam(':exact', $exactPattern, PDO::PARAM_STR);
    $stmt->execute();
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $resultCount = count($products);
    
    error_log("Search results: " . $resultCount . " products found");
    
    // Format products for response
    if ($resultCount > 0) {
        foreach ($products as &$product) {
        // Ensure image URL is properly formatted
        if (!empty($product['image_url'])) {
            // Check if it's already a full URL
            if (strpos($product['image_url'], 'http') === 0) {
                // Already a full URL, use as-is
                $product['image_url'] = $product['image_url'];
            } 
            // Check if it's a relative path starting with 'assets/'
            elseif (strpos($product['image_url'], 'assets/') === 0) {
                // It's already in the correct relative format
                $product['image_url'] = $product['image_url'];
            }
            // Check if it's just a filename
            elseif (strpos($product['image_url'], '/') === false) {
                // Just a filename, assume it's in products folder
                $product['image_url'] = 'assets/images/products/' . $product['image_url'];
            }
            // Otherwise, use as-is
        } else {
            // Fallback placeholder image
            $product['image_url'] = 'assets/images/products/placeholder.jpg';
        }
                    
            // Add formatted price
            $product['formatted_price'] = CURRENCY_SYMBOL . number_format($product['price'], 0);
            
            // Add product URL
            $product['url'] = SITE_URL . '/pages/shop/product-detail.php?id=' . $product['id'];
        }
        unset($product); // Break reference
    }
    
    // Send response
    echo json_encode([
        'success' => true,
        'message' => $resultCount > 0 ? "Found $resultCount product(s)" : 'No products found matching your search',
        'products' => $products,
        'count' => $resultCount,
        'query' => $query
    ]);
    
} catch (PDOException $e) {
    error_log("Database Error in search: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'products' => [],
        'error' => $e->getMessage()
    ]);
} catch (Exception $e) {
    error_log("General Error in search: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred during search',
        'products' => [],
        'error' => $e->getMessage()
    ]);
}
?>