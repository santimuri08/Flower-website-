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

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'You must be logged in to place an order'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle POST request for creating an order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get cart
    $cart = getCart($user_id);
    
    // Check if cart is empty
    if (empty($cart['items'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Your cart is empty'
        ]);
        exit;
    }
    
    // Get or create shipping address
    $address_id = null;
    
    if (isset($_POST['address_id']) && $_POST['address_id'] !== 'new') {
        // Use existing address
        $address_id = $_POST['address_id'];
        
        // Verify the address belongs to the user
        $db = new Database();
        $sql = "SELECT * FROM addresses WHERE address_id = :address_id AND user_id = :user_id";
        $db->query($sql);
        $db->bind(':address_id', $address_id);
        $db->bind(':user_id', $user_id);
        
        $address = $db->single();
        
        if (!$address) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid address'
            ]);
            exit;
        }
    } else {
        // Create new address
        $address_data = [
            'address_line1' => $_POST['address_line1'] ?? '',
            'address_line2' => $_POST['address_line2'] ?? '',
            'city' => $_POST['city'] ?? '',
            'state' => $_POST['state'] ?? '',
            'postal_code' => $_POST['postal_code'] ?? '',
            'country' => $_POST['country'] ?? 'United States',
            'is_default' => isset($_POST['is_default']) ? 1 : 0
        ];
        
        // Validate address data
        if (empty($address_data['address_line1']) || empty($address_data['city']) || 
            empty($address_data['state']) || empty($address_data['postal_code'])) {
            echo json_encode([
                'success' => false,
                'message' => 'Please provide all required address information'
            ]);
            exit;
        }
        
        // Save address if requested
        if (isset($_POST['save_address'])) {
            $address_id = saveAddress($user_id, $address_data);
            
            if (!$address_id) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to save address'
                ]);
                exit;
            }
        } else {
            // Create a temporary address just for this order
            $db = new Database();
            
            $sql = "INSERT INTO addresses (
                    user_id, address_line1, address_line2, city, state, postal_code, country, is_default
                    ) VALUES (
                    :user_id, :address_line1, :address_line2, :city, :state, :postal_code, :country, 0
                    )";
            
            $db->query($sql);
            $db->bind(':user_id', $user_id);
            $db->bind(':address_line1', $address_data['address_line1']);
            $db->bind(':address_line2', $address_data['address_line2']);
            $db->bind(':city', $address_data['city']);
            $db->bind(':state', $address_data['state']);
            $db->bind(':postal_code', $address_data['postal_code']);
            $db->bind(':country', $address_data['country']);
            
            if ($db->execute()) {
                $address_id = $db->lastInsertId();
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create address'
                ]);
                exit;
            }
        }
    }
    
    // Validate payment method
    if (!isset($_POST['payment_method']) || ($_POST['payment_method'] !== 'credit_card' && $_POST['payment_method'] !== 'paypal')) {
        echo json_encode([
            'success' => false,
            'message' => 'Please select a valid payment method'
        ]);
        exit;
    }
    
    $payment_method = $_POST['payment_method'];
    
    // Process payment (in a real app, you would integrate with payment gateways here)
    // For this example, we'll just simulate a successful payment
    
    // Create order
    $order_id = createOrder($user_id, $address_id, $payment_method, $cart);
    
    if ($order_id) {
        echo json_encode([
            'success' => true,
            'message' => 'Order placed successfully',
            'order_id' => $order_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create order'
        ]);
    }
}
// Handle GET request for retrieving order details
else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        $order_id = $_GET['id'];
        
        // Get order details
        $order = getOrder($order_id, $user_id);
        
        if ($order) {
            echo json_encode([
                'success' => true,
                'order' => $order
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Order not found'
            ]);
        }
    } else {
        // Get all orders for the user
        $orders = getUserOrders($user_id);
        
        echo json_encode([
            'success' => true,
            'orders' => $orders
        ]);
    }
}
?>