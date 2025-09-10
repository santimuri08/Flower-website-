<?php
require_once 'config.php';
require_once 'db.php';

/**
 * Format price with currency symbol
 * @param float $price - The price to format
 * @return string - Formatted price string
 */
function formatPrice($price) {
    return '$' . number_format($price, 2, '.', ',');
}

/**
 * Get all products or filtered by category
 * @param int|null $category_id - Optional category ID to filter by
 * @param int $limit - Maximum number of products to return
 * @param string $sort - Sort order (newest, price_asc, price_desc, name)
 * @return array - Array of products
 */
function getProducts($category_id = null, $limit = 12, $sort = 'newest') {
    $db = new Database();
    
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.category_id";
    
    if ($category_id) {
        $sql .= " WHERE p.category_id = :category_id";
    }
    
    switch ($sort) {
        case 'price_asc':
            $sql .= " ORDER BY p.price ASC";
            break;
        case 'price_desc':
            $sql .= " ORDER BY p.price DESC";
            break;
        case 'name':
            $sql .= " ORDER BY p.name ASC";
            break;
        case 'newest':
        default:
            $sql .= " ORDER BY p.created_at DESC";
    }
    
    if ($limit > 0) {
        $sql .= " LIMIT :limit";
    }
    
    $db->query($sql);
    
    if ($category_id) {
        $db->bind(':category_id', $category_id);
    }
    
    if ($limit > 0) {
        $db->bind(':limit', $limit, PDO::PARAM_INT);
    }
    
    return $db->resultSet();
}

/**
 * Get a single product by ID
 * @param int $product_id - The product ID
 * @return array|false - Product data or false if not found
 */
function getProduct($product_id) {
    $db = new Database();
    
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.category_id 
            WHERE p.product_id = :product_id";
    
    $db->query($sql);
    $db->bind(':product_id', $product_id);
    
    return $db->single();
}

/**
 * Get all categories
 * @return array - Array of categories
 */
function getCategories() {
    $db = new Database();
    
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    
    $db->query($sql);
    
    return $db->resultSet();
}

/**
 * Search products
 * @param string $keyword - The search keyword
 * @param int $limit - Maximum number of products to return
 * @return array - Array of matching products
 */
function searchProducts($keyword, $limit = 12) {
    $db = new Database();
    
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            JOIN categories c ON p.category_id = c.category_id 
            WHERE p.name LIKE :keyword 
            OR p.description LIKE :keyword 
            OR c.name LIKE :keyword 
            ORDER BY p.name ASC";
    
    if ($limit > 0) {
        $sql .= " LIMIT :limit";
    }
    
    $db->query($sql);
    $db->bind(':keyword', '%' . $keyword . '%');
    
    if ($limit > 0) {
        $db->bind(':limit', $limit, PDO::PARAM_INT);
    }
    
    return $db->resultSet();
}

/**
 * Register a new user
 * @param array $user_data - User data (first_name, last_name, email, password, phone)
 * @return int|bool - User ID if successful, false on failure
 */
function registerUser($user_data) {
    $db = new Database();
    
    // Check if email already exists
    $sql = "SELECT user_id FROM users WHERE email = :email";
    $db->query($sql);
    $db->bind(':email', $user_data['email']);
    $existing_user = $db->single();
    
    if ($existing_user) {
        return false; // Email already exists
    }
    
    // Hash the password
    $password_hash = password_hash($user_data['password'], PASSWORD_DEFAULT);
    
    // Insert new user
    $sql = "INSERT INTO users (first_name, last_name, email, password, phone) 
            VALUES (:first_name, :last_name, :email, :password, :phone)";
    
    $db->query($sql);
    $db->bind(':first_name', $user_data['first_name']);
    $db->bind(':last_name', $user_data['last_name']);
    $db->bind(':email', $user_data['email']);
    $db->bind(':password', $password_hash);
    $db->bind(':phone', $user_data['phone']);
    
    if ($db->execute()) {
        return $db->lastInsertId();
    } else {
        return false;
    }
}

/**
 * Authenticate a user
 * @param string $email - User email
 * @param string $password - User password
 * @return array|bool - User data if authenticated, false otherwise
 */
function loginUser($email, $password) {
    $db = new Database();
    
    $sql = "SELECT * FROM users WHERE email = :email";
    $db->query($sql);
    $db->bind(':email', $email);
    
    $user = $db->single();
    
    if ($user && password_verify($password, $user['password'])) {
        // Remove password from user data before returning
        unset($user['password']);
        return $user;
    } else {
        return false;
    }
}

/**
 * Get user cart or create a new one
 * @param int|null $user_id - User ID for logged-in users
 * @param string|null $session_id - Session ID for guest users
 * @return array - Cart data including items
 */
function getCart($user_id = null, $session_id = null) {
    $db = new Database();
    
    // Try to find existing cart
    $sql = "SELECT * FROM carts WHERE ";
    
    if ($user_id) {
        $sql .= "user_id = :user_id";
        $param = ':user_id';
        $value = $user_id;
    } else {
        $sql .= "session_id = :session_id";
        $param = ':session_id';
        $value = $session_id;
    }
    
    $db->query($sql);
    $db->bind($param, $value);
    
    $cart = $db->single();
    
    // Create new cart if not found
    if (!$cart) {
        $sql = "INSERT INTO carts (";
        $sql .= $user_id ? "user_id" : "session_id";
        $sql .= ") VALUES (:" . ($user_id ? "user_id" : "session_id") . ")";
        
        $db->query($sql);
        $db->bind(':' . ($user_id ? "user_id" : "session_id"), $value);
        
        if ($db->execute()) {
            $cart_id = $db->lastInsertId();
            
            // Get the newly created cart
            $sql = "SELECT * FROM carts WHERE cart_id = :cart_id";
            $db->query($sql);
            $db->bind(':cart_id', $cart_id);
            $cart = $db->single();
        }
    }
    
    // Get cart items
    if ($cart) {
        $sql = "SELECT ci.*, p.name, p.price, p.image_main, p.stock 
                FROM cart_items ci
                JOIN products p ON ci.product_id = p.product_id
                WHERE ci.cart_id = :cart_id";
        
        $db->query($sql);
        $db->bind(':cart_id', $cart['cart_id']);
        $cart_items = $db->resultSet();
        
        $cart['items'] = $cart_items;
        $cart['total'] = 0;
        
        foreach ($cart_items as $item) {
            $cart['total'] += $item['price'] * $item['quantity'];
        }
    }
    
    return $cart;
}

/**
 * Add product to cart
 * @param int $cart_id - Cart ID
 * @param int $product_id - Product ID
 * @param int $quantity - Quantity to add
 * @return bool - True if successful, false otherwise
 */
function addToCart($cart_id, $product_id, $quantity = 1) {
    $db = new Database();
    
    // Check if product is already in cart
    $sql = "SELECT * FROM cart_items WHERE cart_id = :cart_id AND product_id = :product_id";
    $db->query($sql);
    $db->bind(':cart_id', $cart_id);
    $db->bind(':product_id', $product_id);
    
    $existing_item = $db->single();
    
    if ($existing_item) {
        // Update quantity
        $new_quantity = $existing_item['quantity'] + $quantity;
        
        $sql = "UPDATE cart_items SET quantity = :quantity WHERE cart_item_id = :cart_item_id";
        $db->query($sql);
        $db->bind(':quantity', $new_quantity);
        $db->bind(':cart_item_id', $existing_item['cart_item_id']);
        
        return $db->execute();
    } else {
        // Add new item
        $sql = "INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (:cart_id, :product_id, :quantity)";
        $db->query($sql);
        $db->bind(':cart_id', $cart_id);
        $db->bind(':product_id', $product_id);
        $db->bind(':quantity', $quantity);
        
        return $db->execute();
    }
}

/**
 * Update cart item quantity
 * @param int $cart_item_id - Cart item ID
 * @param int $quantity - New quantity
 * @return bool - True if successful, false otherwise
 */
function updateCartItem($cart_item_id, $quantity) {
    $db = new Database();
    
    if ($quantity <= 0) {
        // Remove item if quantity is 0 or negative
        $sql = "DELETE FROM cart_items WHERE cart_item_id = :cart_item_id";
        $db->query($sql);
        $db->bind(':cart_item_id', $cart_item_id);
    } else {
        // Update quantity
        $sql = "UPDATE cart_items SET quantity = :quantity WHERE cart_item_id = :cart_item_id";
        $db->query($sql);
        $db->bind(':quantity', $quantity);
        $db->bind(':cart_item_id', $cart_item_id);
    }
    
    return $db->execute();
}

/**
 * Remove item from cart
 * @param int $cart_item_id - Cart item ID
 * @return bool - True if successful, false otherwise
 */
function removeCartItem($cart_item_id) {
    $db = new Database();
    
    $sql = "DELETE FROM cart_items WHERE cart_item_id = :cart_item_id";
    $db->query($sql);
    $db->bind(':cart_item_id', $cart_item_id);
    
    return $db->execute();
}

/**
 * Calculate shipping cost
 * @param float $cart_total - Cart total amount
 * @return float - Shipping cost
 */
function calculateShipping($cart_total) {
    // Free shipping over threshold
    if ($cart_total >= FREE_SHIPPING_THRESHOLD) {
        return 0;
    }
    
    return SHIPPING_FLAT_RATE;
}

/**
 * Create an order from cart
 * @param int $user_id - User ID
 * @param int $address_id - Shipping address ID
 * @param string $payment_method - Payment method
 * @param array $cart - Cart data
 * @return int|bool - Order ID if successful, false otherwise
 */
function createOrder($user_id, $address_id, $payment_method, $cart) {
    $db = new Database();
    
    // Start transaction
    $db->beginTransaction();
    
    try {
        // Calculate order total (cart total + shipping)
        $cart_total = $cart['total'];
        $shipping_cost = calculateShipping($cart_total);
        $order_total = $cart_total + $shipping_cost;
        
        // Create order
        $sql = "INSERT INTO orders (user_id, total_amount, shipping_address_id, payment_method) 
                VALUES (:user_id, :total_amount, :shipping_address_id, :payment_method)";
        
        $db->query($sql);
        $db->bind(':user_id', $user_id);
        $db->bind(':total_amount', $order_total);
        $db->bind(':shipping_address_id', $address_id);
        $db->bind(':payment_method', $payment_method);
        
        $db->execute();
        $order_id = $db->lastInsertId();
        
        // Add order items
        foreach ($cart['items'] as $item) {
            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                    VALUES (:order_id, :product_id, :quantity, :price)";
            
            $db->query($sql);
            $db->bind(':order_id', $order_id);
            $db->bind(':product_id', $item['product_id']);
            $db->bind(':quantity', $item['quantity']);
            $db->bind(':price', $item['price']);
            
            $db->execute();
            
            // Update product stock
            $sql = "UPDATE products SET stock = stock - :quantity WHERE product_id = :product_id";
            $db->query($sql);
            $db->bind(':quantity', $item['quantity']);
            $db->bind(':product_id', $item['product_id']);
            $db->execute();
        }
        
        // Clear the cart
        $sql = "DELETE FROM cart_items WHERE cart_id = :cart_id";
        $db->query($sql);
        $db->bind(':cart_id', $cart['cart_id']);
        $db->execute();
        
        // Commit transaction
        $db->endTransaction();
        
        return $order_id;
    } catch (Exception $e) {
        // Something went wrong, rollback transaction
        $db->cancelTransaction();
        return false;
    }
}

/**
 * Get order by ID
 * @param int $order_id - Order ID
 * @param int $user_id - User ID (for security check)
 * @return array|false - Order data or false if not found
 */
function getOrder($order_id, $user_id = null) {
    $db = new Database();
    
    $sql = "SELECT o.*, a.* 
            FROM orders o
            LEFT JOIN addresses a ON o.shipping_address_id = a.address_id
            WHERE o.order_id = :order_id";
    
    if ($user_id) {
        $sql .= " AND o.user_id = :user_id";
    }
    
    $db->query($sql);
    $db->bind(':order_id', $order_id);
    
    if ($user_id) {
        $db->bind(':user_id', $user_id);
    }
    
    $order = $db->single();
    
    if ($order) {
        // Get order items
        $sql = "SELECT oi.*, p.name, p.image_main 
                FROM order_items oi
                JOIN products p ON oi.product_id = p.product_id
                WHERE oi.order_id = :order_id";
        
        $db->query($sql);
        $db->bind(':order_id', $order_id);
        $order_items = $db->resultSet();
        
        $order['items'] = $order_items;
    }
    
    return $order;
}

/**
 * Get all orders for a user
 * @param int $user_id - User ID
 * @return array - Array of orders
 */
function getUserOrders($user_id) {
    $db = new Database();
    
    $sql = "SELECT * FROM orders WHERE user_id = :user_id ORDER BY created_at DESC";
    
    $db->query($sql);
    $db->bind(':user_id', $user_id);
    
    return $db->resultSet();
}

/**
 * Generate a random string
 * @param int $length - Length of the string
 * @return string - Random string
 */
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

/**
 * Create or update user address
 * @param int $user_id - User ID
 * @param array $address_data - Address data
 * @param int|null $address_id - Address ID (if updating)
 * @return int|bool - Address ID if successful, false otherwise
 */
function saveAddress($user_id, $address_data, $address_id = null) {
    $db = new Database();
    
    if ($address_id) {
        // Update existing address
        $sql = "UPDATE addresses SET 
                address_line1 = :address_line1,
                address_line2 = :address_line2,
                city = :city,
                state = :state,
                postal_code = :postal_code,
                country = :country,
                is_default = :is_default
                WHERE address_id = :address_id AND user_id = :user_id";
        
        $db->query($sql);
        $db->bind(':address_id', $address_id);
    } else {
        // Create new address
        $sql = "INSERT INTO addresses (
                user_id, address_line1, address_line2, city, state, postal_code, country, is_default
                ) VALUES (
                :user_id, :address_line1, :address_line2, :city, :state, :postal_code, :country, :is_default
                )";
        
        $db->query($sql);
    }
    
    $db->bind(':user_id', $user_id);
    $db->bind(':address_line1', $address_data['address_line1']);
    $db->bind(':address_line2', $address_data['address_line2'] ?? '');
    $db->bind(':city', $address_data['city']);
    $db->bind(':state', $address_data['state']);
    $db->bind(':postal_code', $address_data['postal_code']);
    $db->bind(':country', $address_data['country'] ?? 'United States');
    $db->bind(':is_default', $address_data['is_default'] ?? 0);
    
    if ($db->execute()) {
        return $address_id ?? $db->lastInsertId();
    } else {
        return false;
    }
}