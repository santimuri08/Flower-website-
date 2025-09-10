<?php
// Include required files
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set content type to JSON
header('Content-Type: application/json');

// Get user ID if logged in, otherwise use session ID
$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

// Get the cart
$cart = getCart($user_id, $session_id);

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON data from request body
    $json_data = file_get_contents('php://input');
    $data = json_decode($json_data, true);
    
    if (!$data) {
        // If JSON parsing fails, try to get form data
        $data = $_POST;
    }
    
    // Check if action is provided
    if (!isset($data['action'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Action is required'
        ]);
        exit;
    }
    
    // Process based on action
    switch ($data['action']) {
        case 'add':
            // Check if product_id and quantity are provided
            if (!isset($data['product_id']) || !isset($data['quantity'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Product ID and quantity are required'
                ]);
                exit;
            }
            
            $product_id = $data['product_id'];
            $quantity = intval($data['quantity']);
            
            // Validate product and quantity
            if ($quantity <= 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Quantity must be greater than zero'
                ]);
                exit;
            }
            
            // Check if product exists and has stock
            $product = getProduct($product_id);
            if (!$product) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Product not found'
                ]);
                exit;
            }
            
            if ($product['stock'] < $quantity) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Not enough stock available'
                ]);
                exit;
            }
            
            // Add to cart
            $result = addToCart($cart['cart_id'], $product_id, $quantity);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Product added to cart successfully',
                    'cart_id' => $cart['cart_id']
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to add product to cart'
                ]);
            }
            break;
        
        case 'update':
            // Check if cart_item_id and quantity are provided
            if (!isset($data['cart_item_id']) || !isset($data['quantity'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Cart item ID and quantity are required'
                ]);
                exit;
            }
            
            $cart_item_id = $data['cart_item_id'];
            $quantity = intval($data['quantity']);
            
            // Update cart item
            $result = updateCartItem($cart_item_id, $quantity);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Cart updated successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to update cart'
                ]);
            }
            break;
        
        case 'remove':
            // Check if cart_item_id is provided
            if (!isset($data['cart_item_id'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Cart item ID is required'
                ]);
                exit;
            }
            
            $cart_item_id = $data['cart_item_id'];
            
            // Remove cart item
            $result = removeCartItem($cart_item_id);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Item removed from cart successfully'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to remove item from cart'
                ]);
            }
            break;
        
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Invalid action'
            ]);
    }
} 
// Handle GET request
else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check for action parameter
    if (isset($_GET['action'])) {
        switch ($_GET['action']) {
            case 'add':
                // Check if product_id is provided
                if (!isset($_GET['product_id'])) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Product ID is required'
                    ]);
                    exit;
                }
                
                $product_id = $_GET['product_id'];
                $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;
                
                // Add to cart
                $result = addToCart($cart['cart_id'], $product_id, $quantity);
                
                if ($result) {
                    // Redirect back to the referring page or to cart
                    $redirect_url = $_SERVER['HTTP_REFERER'] ?? SITE_URL . '/cart/index.php';
                    header('Location: ' . $redirect_url);
                    exit;
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to add product to cart'
                    ]);
                }
                break;
            
            case 'get':
                // Return cart information
                echo json_encode([
                    'success' => true,
                    'cart' => $cart
                ]);
                break;
            
            default:
                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid action'
                ]);
        }
    } else {
        // Return cart information by default
        echo json_encode([
            'success' => true,
            'cart' => $cart
        ]);
    }
}
?>