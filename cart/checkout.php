<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in, redirect to login if not
if (!isset($_SESSION['user_id'])) {
    // Store current page as return URL after login
    $_SESSION['return_url'] = $_SERVER['REQUEST_URI'];
    header('Location: ' . SITE_URL . '/account/login.php');
    exit;
}

// Set page title
$page_title = 'Checkout';

// Include additional JS for the checkout page
$additional_js = ['cart.js'];

// Include header
require_once '../includes/header.php';

// Get cart data
$user_id = $_SESSION['user_id'];
$cart = getCart($user_id);

// Redirect to cart if empty
if (empty($cart['items'])) {
    header('Location: ' . SITE_URL . '/cart/index.php');
    exit;
}

// Calculate shipping and totals
$shipping_cost = calculateShipping($cart['total']);
$total_with_shipping = $cart['total'] + $shipping_cost;

// Get user addresses (if any)
// This would typically be a separate function in functions.php
$db = new Database();
$sql = "SELECT * FROM addresses WHERE user_id = :user_id ORDER BY is_default DESC";
$db->query($sql);
$db->bind(':user_id', $user_id);
$addresses = $db->resultSet();

// Get user information
$sql = "SELECT * FROM users WHERE user_id = :user_id";
$db->query($sql);
$db->bind(':user_id', $user_id);
$user = $db->single();
?>

<!-- Breadcrumb -->
<div class="container mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/cart/index.php" class="text-decoration-none">Shopping Cart</a></li>
            <li class="breadcrumb-item active" aria-current="page">Checkout</li>
        </ol>
    </nav>
</div>

<!-- Checkout -->
<section class="checkout mb-5">
    <div class="container">
        <h1 class="mb-4">Checkout</h1>
        
        <form id="checkout-form" method="post" action="<?php echo SITE_URL; ?>/api/order.php">
            <div class="row">
                <!-- Shipping and Billing Information -->
                <div class="col-lg-8 mb-4 mb-lg-0">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Shipping Information</h5>
                        </div>
                        <div class="card-body">
                            <!-- Existing Addresses (if any) -->
                            <?php if (!empty($addresses)): ?>
                                <div class="mb-4">
                                    <label class="form-label">Select an existing address:</label>
                                    <div class="row">
                                        <?php foreach ($addresses as $address): ?>
                                            <div class="col-md-6 mb-3">
                                                <div class="card border">
                                                    <div class="card-body">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" name="address_id" id="address_<?php echo $address['address_id']; ?>" value="<?php echo $address['address_id']; ?>" <?php echo ($address['is_default']) ? 'checked' : ''; ?>>
                                                            <label class="form-check-label" for="address_<?php echo $address['address_id']; ?>">
                                                                <strong><?php echo $user['first_name'] . ' ' . $user['last_name']; ?></strong><br>
                                                                <?php echo $address['address_line1']; ?><br>
                                                                <?php if ($address['address_line2']): ?>
                                                                    <?php echo $address['address_line2']; ?><br>
                                                                <?php endif; ?>
                                                                <?php echo $address['city'] . ', ' . $address['state'] . ' ' . $address['postal_code']; ?><br>
                                                                <?php echo $address['country']; ?>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                        
                                        <!-- Add New Address Option -->
                                        <div class="col-md-6 mb-3">
                                            <div class="card border">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="address_id" id="address_new" value="new">
                                                        <label class="form-check-label" for="address_new">
                                                            <strong>Add a new address</strong>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <!-- New Address Form -->
                            <div id="new-address-form" <?php echo (!empty($addresses)) ? 'style="display: none;"' : ''; ?>>
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo $user['first_name']; ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo $user['last_name']; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $user['email']; ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo $user['phone']; ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address_line1" class="form-label">Address Line 1</label>
                                    <input type="text" class="form-control" id="address_line1" name="address_line1" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="address_line2" class="form-label">Address Line 2 (Optional)</label>
                                    <input type="text" class="form-control" id="address_line2" name="address_line2">
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label for="city" class="form-label">City</label>
                                        <input type="text" class="form-control" id="city" name="city" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="state" class="form-label">State</label>
                                        <input type="text" class="form-control" id="state" name="state" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6 mb-3 mb-md-0">
                                        <label for="postal_code" class="form-label">Postal Code</label>
                                        <input type="text" class="form-control" id="postal_code" name="postal_code" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="country" class="form-label">Country</label>
                                        <select class="form-select" id="country" name="country" required>
                                            <option value="United States" selected>United States</option>
                                            <option value="Canada">Canada</option>
                                            <option value="Mexico">Mexico</option>
                                            <!-- Add more countries as needed -->
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="save_address" name="save_address" value="1" checked>
                                    <label class="form-check-label" for="save_address">
                                        Save this address for future orders
                                    </label>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1">
                                    <label class="form-check-label" for="is_default">
                                        Set as default address
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Information -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Payment Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <label class="form-label">Select Payment Method:</label>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_credit_card" value="credit_card" checked>
                                    <label class="form-check-label" for="payment_credit_card">
                                        Credit Card
                                    </label>
                                </div>
                                
                                <div id="credit-card-form">
                                    <div class="mb-3">
                                        <label for="card_number" class="form-label">Card Number</label>
                                        <input type="text" class="form-control" id="card_number" name="card_number" placeholder="XXXX XXXX XXXX XXXX" required>
                                    </div>
                                    
                                    <div class="row mb-3">
                                        <div class="col-md-6 mb-3 mb-md-0">
                                            <label for="card_expiry" class="form-label">Expiration Date</label>
                                            <input type="text" class="form-control" id="card_expiry" name="card_expiry" placeholder="MM/YY" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="card_cvv" class="form-label">CVV</label>
                                            <input type="text" class="form-control" id="card_cvv" name="card_cvv" placeholder="XXX" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="card_name" class="form-label">Name on Card</label>
                                        <input type="text" class="form-control" id="card_name" name="card_name" required>
                                    </div>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="payment_method" id="payment_paypal" value="paypal">
                                    <label class="form-check-label" for="payment_paypal">
                                        PayPal
                                    </label>
                                </div>
                                
                                <div id="paypal-form" style="display: none;">
                                    <p>You will be redirected to PayPal to complete your payment.</p>
                                </div>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="terms_agree" name="terms_agree" value="1" required>
                                <label class="form-check-label" for="terms_agree">
                                    I agree to the <a href="<?php echo SITE_URL; ?>/pages/terms.php" target="_blank">Terms and Conditions</a>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white">
                            <h5 class="card-title mb-0">Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <!-- Order Items -->
                            <div class="mb-4">
                                <?php foreach ($cart['items'] as $item): ?>
                                    <div class="d-flex mb-3">
                                        <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $item['image_main']; ?>" alt="<?php echo $item['name']; ?>" class="img-fluid rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-0"><?php echo $item['name']; ?></h6>
                                            <small class="text-muted">Quantity: <?php echo $item['quantity']; ?></small>
                                            <p class="mb-0"><?php echo formatPrice($item['price'] * $item['quantity']); ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <hr>
                            
                            <!-- Order Totals -->
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span><?php echo formatPrice($cart['total']); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping</span>
                                <span>
                                    <?php if ($shipping_cost > 0): ?>
                                        <?php echo formatPrice($shipping_cost); ?>
                                    <?php else: ?>
                                        <span class="text-success">Free</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-bold">Total</span>
                                <span class="fw-bold"><?php echo formatPrice($total_with_shipping); ?></span>
                            </div>
                            
                            <!-- Place Order Button -->
                            <button type="submit" class="btn btn-primary w-100">
                                Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show/hide new address form based on selection
        const addressRadios = document.querySelectorAll('input[name="address_id"]');
        const newAddressForm = document.getElementById('new-address-form');
        
        addressRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'new') {
                    newAddressForm.style.display = 'block';
                } else {
                    newAddressForm.style.display = 'none';
                }
            });
        });
        
        // Show/hide payment method forms
        const paymentRadios = document.querySelectorAll('input[name="payment_method"]');
        const creditCardForm = document.getElementById('credit-card-form');
        const paypalForm = document.getElementById('paypal-form');
        
        paymentRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'credit_card') {
                    creditCardForm.style.display = 'block';
                    paypalForm.style.display = 'none';
                } else if (this.value === 'paypal') {
                    creditCardForm.style.display = 'none';
                    paypalForm.style.display = 'block';
                }
            });
        });
        
        // Form validation and submission
        const checkoutForm = document.getElementById('checkout-form');
        
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would normally validate the form fields
            // For this example, we'll just show a success message
            
            // Submit the form data via AJAX
            const formData = new FormData(this);
            
            fetch('<?php echo SITE_URL; ?>/api/order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to order confirmation page
                    window.location.href = '<?php echo SITE_URL; ?>/cart/confirm.php?order_id=' + data.order_id;
                } else {
                    alert(data.message || 'An error occurred. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
            });
        });
    });
</script>

<?php
// Include footer
require_once '../includes/footer.php';
?>