<?php
// Set page title
$page_title = 'Shopping Cart';

// Include additional JS for the cart page
$additional_js = ['cart.js'];

// Include header
require_once '../includes/header.php';

// Get cart data
$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();
$cart = getCart($user_id, $session_id);

// Calculate shipping
$shipping_cost = calculateShipping($cart['total'] ?? 0);
$total_with_shipping = ($cart['total'] ?? 0) + $shipping_cost;
?>

<!-- Breadcrumb -->
<div class="container mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
        </ol>
    </nav>
</div>

<!-- Shopping Cart -->
<section class="shopping-cart mb-5">
    <div class="container">
        <h1 class="mb-4">Shopping Cart</h1>
        
        <?php if (empty($cart['items'])): ?>
            <div class="alert alert-info">
                Your cart is empty. <a href="<?php echo SITE_URL; ?>/shop/index.php" class="alert-link">Continue shopping</a>.
            </div>
        <?php else: ?>
            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-center">Product</th>
                                            <th scope="col">Name</th>
                                            <th scope="col" class="text-center">Price</th>
                                            <th scope="col" class="text-center">Quantity</th>
                                            <th scope="col" class="text-center">Subtotal</th>
                                            <th scope="col" class="text-center">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart['items'] as $item): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <a href="<?php echo SITE_URL; ?>/shop/product.php?id=<?php echo $item['product_id']; ?>">
                                                        <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $item['image_main']; ?>" alt="<?php echo $item['name']; ?>" class="img-fluid rounded" style="max-width: 80px;">
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="<?php echo SITE_URL; ?>/shop/product.php?id=<?php echo $item['product_id']; ?>" class="text-decoration-none text-dark">
                                                        <?php echo $item['name']; ?>
                                                    </a>
                                                </td>
                                                <td class="text-center"><?php echo formatPrice($item['price']); ?></td>
                                                <td class="text-center">
                                                    <div class="input-group" style="width: 120px; margin: 0 auto;">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" data-action="decrease" data-cart-item-id="<?php echo $item['cart_item_id']; ?>">
                                                            <i class="fas fa-minus"></i>
                                                        </button>
                                                        <input type="number" class="form-control form-control-sm text-center quantity-input" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" data-cart-item-id="<?php echo $item['cart_item_id']; ?>">
                                                        <button type="button" class="btn btn-sm btn-outline-secondary quantity-btn" data-action="increase" data-cart-item-id="<?php echo $item['cart_item_id']; ?>">
                                                            <i class="fas fa-plus"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="text-center"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-danger remove-item-btn" data-cart-item-id="<?php echo $item['cart_item_id']; ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($cart['total']); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span>Shipping</span>
                                <span>
                                    <?php if ($shipping_cost > 0): ?>
                                        <?php echo formatPrice($shipping_cost); ?>
                                    <?php else: ?>
                                        <span class="text-success">Free</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold"><?php echo formatPrice($total_with_shipping); ?></span>
                            </div>
                            
                            <!-- Coupon Code Form -->
                            <div class="mb-4">
                                <label for="coupon-code" class="form-label">Have a coupon?</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="coupon-code" placeholder="Enter coupon code">
                                    <button class="btn btn-outline-primary" type="button" id="apply-coupon-btn">Apply</button>
                                </div>
                            </div>
                            
                            <!-- Proceed to Checkout Button -->
                            <a href="<?php echo SITE_URL; ?>/cart/checkout.php" class="btn btn-primary w-100">
                                Proceed to Checkout
                            </a>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="<?php echo SITE_URL; ?>/shop/index.php" class="text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    // Cart functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Quantity input buttons
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function() {
                const action = this.dataset.action;
                const cartItemId = this.dataset.cartItemId;
                const inputElement = document.querySelector(`.quantity-input[data-cart-item-id="${cartItemId}"]`);
                
                let currentValue = parseInt(inputElement.value);
                let newValue = currentValue;
                
                if (action === 'increase') {
                    newValue = currentValue + 1;
                } else if (action === 'decrease' && currentValue > 1) {
                    newValue = currentValue - 1;
                }
                
                if (newValue !== currentValue) {
                    // Update cart item quantity via AJAX
                    updateCartItemQuantity(cartItemId, newValue);
                    inputElement.value = newValue;
                }
            });
        });
        
        // Manual quantity input change
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                const cartItemId = this.dataset.cartItemId;
                const newValue = parseInt(this.value);
                
                if (newValue >= 1) {
                    // Update cart item quantity via AJAX
                    updateCartItemQuantity(cartItemId, newValue);
                }
            });
        });
        
        // Remove item buttons
        document.querySelectorAll('.remove-item-btn').forEach(button => {
            button.addEventListener('click', function() {
                const cartItemId = this.dataset.cartItemId;
                
                // Remove cart item via AJAX
                removeCartItem(cartItemId);
            });
        });
        
        // Apply coupon button
        const applyCouponBtn = document.getElementById('apply-coupon-btn');
        if (applyCouponBtn) {
            applyCouponBtn.addEventListener('click', function() {
                const couponCode = document.getElementById('coupon-code').value.trim();
                
                if (couponCode) {
                    // Apply coupon via AJAX (placeholder for demonstration)
                    alert(`Coupon code "${couponCode}" applied!`);
                } else {
                    alert('Please enter a coupon code.');
                }
            });
        }
        
        // Function to update cart item quantity
        function updateCartItemQuantity(cartItemId, quantity) {
            fetch('<?php echo SITE_URL; ?>/api/cart.php', {
                method: 'POST',
                body: JSON.stringify({
                    action: 'update',
                    cart_item_id: cartItemId,
                    quantity: quantity
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to update cart summary
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to update cart.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
        
        // Function to remove cart item
        function removeCartItem(cartItemId) {
            fetch('<?php echo SITE_URL; ?>/api/cart.php', {
                method: 'POST',
                body: JSON.stringify({
                    action: 'remove',
                    cart_item_id: cartItemId
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to update cart
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to remove item from cart.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        }
    });
</script>

<?php
// Include footer
require_once '../includes/footer.php';
?>