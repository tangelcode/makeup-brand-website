<?php
// aurora-beauty/check-files.php
echo "<h3>Checking image files...</h3>";

$base_path = $_SERVER['DOCUMENT_ROOT'] . '/aurora-beauty/public/assets/images/';
$products_path = $base_path . 'products/';

echo "<h4>Products folder exists: " . (is_dir($products_path) ? 'YES' : 'NO') . "</h4>";

if (is_dir($products_path)) {
    $files = scandir($products_path);
    echo "<h4>Files in products folder:</h4>";
    echo "<ul>";
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            $full_path = $products_path . $file;
            echo "<li>$file - " . (is_file($full_path) ? "File" : "Not a file") . " - " . filesize($full_path) . " bytes</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p style='color: red;'>Products folder not found at: $products_path</p>";
}

// Check if the exact paths from database exist
echo "<h4>Checking database paths:</h4>";
$test_paths = [
    '/public/assets/images/products/serum.jpeg',
    '/public/assets/images/products/moisturizer.jpeg',
    '/public/assets/images/products/tool.jpeg'
];

foreach ($test_paths as $path) {
    $full_test_path = $_SERVER['DOCUMENT_ROOT'] . $path;
    echo "<p>'$path' - " . (file_exists($full_test_path) ? '✅ EXISTS' : '❌ MISSING') . "</p>";
}
?>