<?php
// Check if order ID is provided
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    header('Location: ' . SITE_URL . '/cart/index.php');
    exit;
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . SITE_URL . '/account/login.php');
    exit;
}

// Set page title
$page_title = 'Order Confirmation';

// Include header
require_once '../includes/header.php';

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Get order details
$order = getOrder($order_id, $user_id);

// If order doesn't exist or doesn't belong to the user, redirect to account
if (!$order) {
    header('Location: ' . SITE_URL . '/account/orders.php');
    exit;
}
?>

<!-- Breadcrumb -->
<div class="container mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/account/orders.php" class="text-decoration-none">My Orders</a></li>
            <li class="breadcrumb-item active" aria-current="page">Order Confirmation</li>
        </ol>
    </nav>
</div>

<!-- Order Confirmation -->
<section class="order-confirmation mb-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                <i class="fas fa-check-circle fa-4x"></i>
            </div>
            <h1 class="mb-3">Thank You for Your Order!</h1>
            <p class="lead">Your order has been placed successfully and is being processed.</p>
            <h5 class="mb-0">Order #<?php echo $order_id; ?></h5>
        </div>
        
        <div class="row">
            <!-- Order Details -->
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Order Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h6>Order Information</h6>
                                <p class="mb-1">Order Number: #<?php echo $order_id; ?></p>
                                <p class="mb-1">Date: <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                                <p class="mb-1">Payment Method: <?php echo ucfirst($order['payment_method']); ?></p>
                                <p class="mb-0">Status: 
                                    <span class="badge bg-success"><?php echo ucfirst($order['order_status']); ?></span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <h6>Shipping Information</h6>
                                <p class="mb-1"><?php echo $_SESSION['user_first_name'] . ' ' . $_SESSION['user_last_name']; ?></p>
                                <p class="mb-1"><?php echo $order['address_line1']; ?></p>
                                <?php if ($order['address_line2']): ?>
                                    <p class="mb-1"><?php echo $order['address_line2']; ?></p>
                                <?php endif; ?>
                                <p class="mb-1"><?php echo $order['city'] . ', ' . $order['state'] . ' ' . $order['postal_code']; ?></p>
                                <p class="mb-0"><?php echo $order['country']; ?></p>
                            </div>
                        </div>
                        
                        <h6>Order Items</h6>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-center">Price</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $subtotal = 0;
                                    foreach ($order['items'] as $item): 
                                        $item_total = $item['price'] * $item['quantity'];
                                        $subtotal += $item_total;
                                    ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $item['image_main']; ?>" alt="<?php echo $item['name']; ?>" class="img-fluid rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                    <div>
                                                        <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center"><?php echo formatPrice($item['price']); ?></td>
                                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                                            <td class="text-end"><?php echo formatPrice($item_total); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="row justify-content-end">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Subtotal</span>
                                            <span><?php echo formatPrice($subtotal); ?></span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Shipping</span>
                                            <span>
                                                <?php 
                                                $shipping = $order['total_amount'] - $subtotal;
                                                if ($shipping > 0): 
                                                ?>
                                                    <?php echo formatPrice($shipping); ?>
                                                <?php else: ?>
                                                    <span class="text-success">Free</span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <span class="fw-bold">Total</span>
                                            <span class="fw-bold"><?php echo formatPrice($order['total_amount']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- What's Next Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">What's Next?</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-4 mb-md-0 text-center">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                                <h6>Order Processing</h6>
                                <p class="small">We're preparing your order for shipment.</p>
                            </div>
                            <div class="col-md-4 mb-4 mb-md-0 text-center">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-shipping-fast fa-2x"></i>
                                </div>
                                <h6>Shipping</h6>
                                <p class="small">Your order will be shipped within 1-2 business days.</p>
                            </div>
                            <div class="col-md-4 text-center">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-envelope fa-2x"></i>
                                </div>
                                <h6>Updates</h6>
                                <p class="small">You'll receive email updates about your order status.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Order Actions -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Order Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="<?php echo SITE_URL; ?>/account/orders.php" class="btn btn-outline-primary w-100 mb-3">
                            <i class="fas fa-clipboard-list me-2"></i> View All Orders
                        </a>
                        <a href="<?php echo SITE_URL; ?>/" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>
                
                <!-- Need Help Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title mb-0">Need Help?</h5>
                    </div>
                    <div class="card-body">
                        <p>If you have any questions about your order, please contact our customer service team:</p>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="fas fa-envelope me-2 text-primary"></i> 
                                <a href="mailto:<?php echo ADMIN_EMAIL; ?>" class="text-decoration-none">
                                    <?php echo ADMIN_EMAIL; ?>
                                </a>
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-phone me-2 text-primary"></i> (973) 596-3000
                            </li>
                            <li>
                                <i class="fas fa-comment me-2 text-primary"></i> 
                                <a href="<?php echo SITE_URL; ?>/pages/contact.php" class="text-decoration-none">
                                    Contact Form
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
require_once '../includes/footer.php';
?>