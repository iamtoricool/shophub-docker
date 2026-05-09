<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShopHub - Product Search</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
        }
        .search-box {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .search-box input[type="text"] {
            width: 70%;
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        .search-box button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }
        .search-box button:hover {
            background-color: #2980b9;
        }
        .product-list {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .product-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }
        .product-item:last-child {
            border-bottom: none;
        }
        .product-name {
            font-size: 18px;
            font-weight: bold;
            color: #2c3e50;
        }
        .product-price {
            color: #27ae60;
            font-size: 16px;
            font-weight: bold;
        }
        .product-description {
            color: #7f8c8d;
            margin-top: 5px;
        }
        .debug-info {
            background-color: #ecf0f1;
            padding: 10px;
            border-radius: 3px;
            margin-top: 20px;
            font-family: monospace;
            font-size: 12px;
        }
        .waf-banner {
            background-color: #e74c3c;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .status-200 { color: #27ae60; }
        .status-403 { color: #e74c3c; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ShopHub - Online Retail Platform</h1>
        <p>Your Trusted E-Commerce Destination</p>
    </div>

    <?php
    // Display WAF status if ModSecurity is active
    if (function_exists('apache_get_modules')) {
        $modules = apache_get_modules();
        $modsec_active = in_array('mod_security2', $modules);
        if ($modsec_active) {
            echo '<div class="waf-banner">';
            echo '🛡️ Web Application Firewall (ModSecurity) is ACTIVE';
            echo '</div>';
        }
    }

    // Display request information for educational purposes
    $request_id = isset($_GET['id']) ? $_GET['id'] : '';
    $request_uri = $_SERVER['REQUEST_URI'] ?? '';
    $request_method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    ?>

    <div class="search-box">
        <h2>Product Search</h2>
        <form method="GET" action="index.php">
            <input type="text" name="id" placeholder="Enter product ID to search..." value="<?php echo htmlspecialchars($request_id); ?>">
            <button type="submit">Search</button>
        </form>
        <p><em>Enter a product ID (e.g., 1, 2, 3) to search for products</em></p>
    </div>

    <?php
    // Simulate a vulnerable product database query
    // FOR EDUCATIONALPurposes ONLY - Demonstrates SQL injection vulnerability

    if (!empty($request_id)) {
        echo '<div class="product-list">';
        echo '<h3>Search Results for Product ID: ' . htmlspecialchars($request_id) . '</h3>';

        // VULNERABLE CODE - DO NOT USE IN PRODUCTION
        // This demonstrates the SQL injection vulnerability that the WAF protects against
        // In production, use parameterized queries/prepared statements

        // Simulated vulnerable query
        $vulnerable_query = "SELECT * FROM products WHERE id = '" . $request_id . "'";

        // Display query for educational purposes
        echo '<div class="debug-info">';
        echo '<strong>DEBUG INFO (Educational):</strong><br>';
        echo 'Request Method: ' . htmlspecialchars($request_method) . '<br>';
        echo 'Query Parameter (id): ' . htmlspecialchars($request_id) . '<br>';
        echo 'Simulated SQL Query: ' . htmlspecialchars($vulnerable_query) . '<br>';
        echo 'User-Agent: ' . htmlspecialchars($user_agent) . '<br>';
        echo '</div>';

        // Simulate product data (in real scenario, this would come from database)
        $products = [
            1 => ['name' => 'Wireless Bluetooth Headphones', 'price' => '$79.99', 'description' => 'High-quality wireless headphones with noise cancellation'],
            2 => ['name' => 'Smart Watch Pro', 'price' => '$299.99', 'description' => 'Advanced fitness tracking and smartphone integration'],
            3 => ['name' => 'Portable Power Bank 20000mAh', 'price' => '$49.99', 'description' => 'Fast charging portable battery for all devices'],
            4 => ['name' => 'Mechanical Gaming Keyboard', 'price' => '$129.99', 'description' => 'RGB backlit mechanical keyboard with programmable keys'],
            5 => ['name' => '4K Webcam with Microphone', 'price' => '$89.99', 'description' => 'Ultra HD webcam for streaming and video calls']
        ];

        // Check if ID is numeric (basic validation - still vulnerable to SQL injection if not sanitized)
        if (is_numeric($request_id) && isset($products[$request_id])) {
            $product = $products[$request_id];
            echo '<div class="product-item">';
            echo '<div class="product-name">' . htmlspecialchars($product['name']) . '</div>';
            echo '<div class="product-price">' . htmlspecialchars($product['price']) . '</div>';
            echo '<div class="product-description">' . htmlspecialchars($product['description']) . '</div>';
            echo '</div>';
        } elseif (!is_numeric($request_id)) {
            echo '<p style="color: #e74c3c;">Please enter a valid numeric product ID.</p>';
            echo '<p>Example: Try <code>?id=1</code> or <code>?id=2</code></p>';
        } else {
            echo '<p>No product found with ID: ' . htmlspecialchars($request_id) . '</p>';
        }

        echo '</div>';
    }
    ?>

    <div style="margin-top: 30px; padding: 20px; background-color: white; border-radius: 5px;">
        <h3>Test Cases</h3>
        <ul>
            <li><strong>Normal request:</strong> <code>index.php?id=1</code> - Should return 200 OK</li>
            <li><strong>SQL injection:</strong> <code>index.php?id=1' OR '1'='1</code> - Blocked by WAF (403 Forbidden)</li>
            <li><strong>SQL injection:</strong> <code>index.php?id=1 UNION SELECT</code> - Blocked by WAF (403 Forbidden)</li>
            <li><strong>Bot detection:</strong> <code>curl -A "BadBot/1.0" http://localhost:8080/</code> - Blocked by WAF (403 Forbidden)</li>
        </ul>
    </div>

    <footer style="margin-top: 40px; text-align: center; color: #7f8c8d;">
        <p>ShopHub E-Commerce Platform &copy; 2026 - WAF Protected Environment</p>
    </footer>
</body>
</html>