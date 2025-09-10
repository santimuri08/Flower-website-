<?php
// Check if product ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = $_GET['id'];
$product = getProduct($product_id);

// If product doesn't exist, redirect to shop
if (!$product) {
    header('Location: index.php');
    exit;
}

// Set page title
$page_title = $product['name'];

// Include additional JS for the product page
$additional_js = ['cart.js'];

// Include header
require_once '../includes/header.php';

// Get related products (same category, excluding current product)
$related_products = getProducts($product['category_id'], 4);
?>

<!-- Breadcrumb -->
<div class="container mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/shop/index.php" class="text-decoration-none">Shop</a></li>
            <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/shop/category.php?id=<?php echo $product['category_id']; ?>" class="text-decoration-none"><?php echo $product['category_name']; ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $product['name']; ?></li>
        </ol>
    </nav>
</div>

<!-- Product Detail -->
<section class="product-detail mb-5">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $product['image_main']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid rounded shadow">
                
                <!-- Additional Product Images (if available) -->
                <div class="row mt-3">
                    <?php
                    // In a real implementation, you would fetch additional product images from product_images table
                    // For this example, we'll just show placeholders
                    for ($i = 1; $i <= 3; $i++):
                    ?>
                        <div class="col-4">
                            <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $product['image_main']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid rounded shadow cursor-pointer">
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-md-6">
                <h1 class="h2 mb-3"><?php echo $product['name']; ?></h1>
                
                <!-- Price -->
                <div class="mb-3">
                    <?php if ($product['sale_price']): ?>
                        <span class="text-decoration-line-through text-muted h5"><?php echo formatPrice($product['price']); ?></span>
                        <span class="text-danger h4 ms-2"><?php echo formatPrice($product['sale_price']); ?></span>
                    <?php else: ?>
                        <span class="h4"><?php echo formatPrice($product['price']); ?></span>
                    <?php endif; ?>
                </div>
                
                <!-- Rating (Static for this example) -->
                <div class="mb-3">
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star text-warning"></i>
                    <i class="fas fa-star-half-alt text-warning"></i>
                    <span class="ms-2">(24 reviews)</span>
                </div>
                
                <!-- Availability -->
                <div class="mb-3">
                    <span class="fw-bold">Availability:</span>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="text-success">In Stock (<?php echo $product['stock']; ?> available)</span>
                    <?php else: ?>
                        <span class="text-danger">Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <!-- Short Description -->
                <div class="mb-4">
                    <p><?php echo substr($product['description'], 0, 200); ?>...</p>
                </div>
                
                <!-- Product Options -->
                <form id="add-to-cart-form" class="mb-4">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    
                    <!-- Size Selection (if applicable) -->
                    <?php if ($product['size']): ?>
                        <div class="mb-3">
                            <label for="size" class="form-label fw-bold">Size:</label>
                            <select id="size" name="size" class="form-select">
                                <option value="small" <?php echo ($product['size'] == 'small') ? 'selected' : ''; ?>>Small</option>
                                <option value="medium" <?php echo ($product['size'] == 'medium') ? 'selected' : ''; ?>>Medium</option>
                                <option value="large" <?php echo ($product['size'] == 'large') ? 'selected' : ''; ?>>Large</option>
                            </select>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Color Selection (if applicable) -->
                    <?php if ($product['color']): ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Color:</label>
                            <div>
                                <?php
                                $colors = ['red', 'pink', 'white', 'purple', 'blue'];
                                foreach ($colors as $color):
                                    $active = ($color == $product['color']) ? 'active' : '';
                                ?>
                                    <input type="radio" class="btn-check" name="color" id="color-<?php echo $color; ?>" value="<?php echo $color; ?>" <?php echo ($color == $product['color']) ? 'checked' : ''; ?>>
                                    <label class="btn btn-outline-primary me-2 mb-2 <?php echo $active; ?>" for="color-<?php echo $color; ?>">
                                        <?php echo ucfirst($color); ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Quantity -->
                    <div class="mb-4">
                        <label for="quantity" class="form-label fw-bold">Quantity:</label>
                        <div class="input-group" style="width: 150px;">
                            <button type="button" class="btn btn-outline-secondary quantity-btn" data-action="decrease">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="quantity" name="quantity" class="form-control text-center" value="1" min="1" max="<?php echo $product['stock']; ?>">
                            <button type="button" class="btn btn-outline-secondary quantity-btn" data-action="increase">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Add to Cart Button -->
                    <div class="mb-3">
                        <button type="submit" class="btn btn-primary btn-lg <?php echo ($product['stock'] <= 0) ? 'disabled' : ''; ?>" <?php echo ($product['stock'] <= 0) ? 'disabled' : ''; ?>>
                            <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                        </button>
                    </div>
                </form>
                
                <!-- Additional Info -->
                <div class="mb-4">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Free shipping on orders over $75</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i> Made with high-quality artificial flowers</li>
                        <li><i class="fas fa-check-circle text-success me-2"></i> Secure payment</li>
                    </ul>
                </div>
                
                <!-- Social Sharing -->
                <div>
                    <span class="fw-bold me-3">Share:</span>
                    <a href="#" class="text-decoration-none me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="text-decoration-none me-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-decoration-none me-2"><i class="fab fa-pinterest"></i></a>
                    <a href="#" class="text-decoration-none"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Description Tabs -->
<section class="product-tabs mb-5">
    <div class="container">
        <ul class="nav nav-tabs" id="productTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab" aria-controls="description" aria-selected="true">
                    Description
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="false">
                    Details
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">
                    Reviews (24)
                </button>
            </li>
        </ul>
        <div class="tab-content p-4 border border-top-0 rounded-bottom" id="productTabsContent">
            <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">
                <p><?php echo $product['description']; ?></p>
            </div>
            <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                <h5>Product Specifications</h5>
                <ul>
                    <li><strong>Material:</strong> High-quality artificial flowers</li>
                    <li><strong>Size:</strong> <?php echo ucfirst($product['size']); ?></li>
                    <li><strong>Color:</strong> <?php echo ucfirst($product['color']); ?></li>
                    <li><strong>Product Code:</strong> TB-<?php echo $product_id; ?></li>
                    <li><strong>Category:</strong> <?php echo $product['category_name']; ?></li>
                </ul>
                
                <h5 class="mt-4">Care Instructions</h5>
                <p>To keep your artificial flowers looking their best:</p>
                <ul>
                    <li>Dust regularly with a soft brush or cloth</li>
                    <li>Keep away from direct sunlight to prevent fading</li>
                    <li>Store in a cool, dry place when not in use</li>
                    <li>Do not expose to water or excessive moisture</li>
                </ul>
            </div>
            <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                <!-- Sample Reviews (In a real implementation, these would be pulled from a database) -->
                <div class="mb-4">
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span>SM</span>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-1">Sarah Miller</h5>
                            <div class="mb-2">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                            </div>
                            <p class="text-muted small">Posted on March 15, 2025</p>
                        </div>
                    </div>
                    <p>These flowers are absolutely beautiful! They look so real, and I love that they'll never wilt. The arrangement arrived in perfect condition and exactly as pictured. Will definitely order from Timeless Boutiques again!</p>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <span>JD</span>
                            </div>
                        </div>
                        <div>
                            <h5 class="mb-1">John Davis</h5>
                            <div class="mb-2">
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="fas fa-star text-warning"></i>
                                <i class="far fa-star text-warning"></i>
                            </div>
                            <p class="text-muted small">Posted on February 28, 2025</p>
                        </div>
                    </div>
                    <p>Great quality flowers that look almost real. I bought these for my wife's birthday and she loved them. The only minor issue was that the color was slightly different than shown in the photos, but still beautiful.</p>
                </div>
                
                <!-- Review Form -->
                <h5 class="mb-4">Write a Review</h5>
                <form>
                    <div class="mb-3">
                        <label for="rating" class="form-label">Your Rating</label>
                        <div>
                            <div class="rating">
                                <input type="radio" id="star5" name="rating" value="5" required>
                                <label for="star5"><i class="far fa-star"></i></label>
                                <input type="radio" id="star4" name="rating" value="4">
                                <label for="star4"><i class="far fa-star"></i></label>
                                <input type="radio" id="star3" name="rating" value="3">
                                <label for="star3"><i class="far fa-star"></i></label>
                                <input type="radio" id="star2" name="rating" value="2">
                                <label for="star2"><i class="far fa-star"></i></label>
                                <input type="radio" id="star1" name="rating" value="1">
                                <label for="star1"><i class="far fa-star"></i></label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="review" class="form-label">Your Review</label>
                        <textarea class="form-control" id="review" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<section class="related-products mb-5">
    <div class="container">
        <h2 class="mb-4">Related Products</h2>
        <div class="row">
            <?php foreach ($related_products as $related_product): ?>
                <?php if ($related_product['product_id'] == $product_id) continue; ?>
                <div class="col-6 col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <a href="<?php echo SITE_URL; ?>/shop/product.php?id=<?php echo $related_product['product_id']; ?>">
                            <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $related_product['image_main']; ?>" alt="<?php echo $related_product['name']; ?>" class="card-img-top">
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title">
                                <a href="<?php echo SITE_URL; ?>/shop/product.php?id=<?php echo $related_product['product_id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo $related_product['name']; ?>
                                </a>
                            </h5>
                            <p class="card-text">
                                <?php if ($related_product['sale_price']): ?>
                                    <span class="text-decoration-line-through text-muted"><?php echo formatPrice($related_product['price']); ?></span>
                                    <span class="text-danger ms-2"><?php echo formatPrice($related_product['sale_price']); ?></span>
                                <?php else: ?>
                                    <span><?php echo formatPrice($related_product['price']); ?></span>
                                <?php endif; ?>
                            </p>
                            <a href="<?php echo SITE_URL; ?>/api/cart.php?action=add&product_id=<?php echo $related_product['product_id']; ?>" class="btn btn-outline-primary add-to-cart-btn" data-product-id="<?php echo $related_product['product_id']; ?>">
                                Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    // Quantity input buttons
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInput = document.getElementById('quantity');
        const maxQuantity = <?php echo $product['stock']; ?>;
        
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function() {
                const action = this.dataset.action;
                let currentValue = parseInt(quantityInput.value);
                
                if (action === 'increase' && currentValue < maxQuantity) {
                    quantityInput.value = currentValue + 1;
                } else if (action === 'decrease' && currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                }
            });
        });
        
        // Add to cart form submission
        const addToCartForm = document.getElementById('add-to-cart-form');
        addToCartForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const productId = formData.get('product_id');
            const quantity = formData.get('quantity');
            
            // Add to cart via AJAX
            fetch('<?php echo SITE_URL; ?>/api/cart.php', {
                method: 'POST',
                body: JSON.stringify({
                    action: 'add',
                    product_id: productId,
                    quantity: quantity
                }),
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    alert('Product added to cart successfully!');
                    
                    // Reload page to update cart count in header
                    // In a real implementation, you would update the cart count dynamically
                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to add product to cart.');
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