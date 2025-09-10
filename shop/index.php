<?php
// Set page title
$page_title = 'Home';

// Include header
require_once 'includes/header.php';

// Get featured products
$featured_products = getProducts(null, 8, 'newest');
?>

<!-- Hero Section -->
<section class="hero bg-light py-5 mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <h1 class="display-4 fw-bold mb-4">Eternal Flowers That Last Forever</h1>
                <p class="lead mb-4">Handcrafted artificial flower arrangements for weddings, anniversaries, and special occasions. Beauty that never fades.</p>
                <a href="<?php echo SITE_URL; ?>/shop/index.php" class="btn btn-primary btn-lg">Shop Now</a>
            </div>
            <div class="col-md-6">
                <img src="<?php echo SITE_URL; ?>/assets/images/banners/hero-image.jpg" alt="Beautiful Flower Arrangements" class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Shop By Category</h2>
        <div class="row">
            <?php foreach ($categories as $category): ?>
                <div class="col-6 col-md-3 mb-4">
                    <a href="<?php echo SITE_URL; ?>/shop/category.php?id=<?php echo $category['category_id']; ?>" class="text-decoration-none text-dark">
                        <div class="card h-100 border-0 shadow-sm">
                            <?php if ($category['image']): ?>
                                <img src="<?php echo SITE_URL; ?>/assets/images/categories/<?php echo $category['image']; ?>" alt="<?php echo $category['name']; ?>" class="card-img-top">
                            <?php else: ?>
                                <div class="card-img-top bg-light text-center py-5">
                                    <i class="fas fa-flower fa-3x text-primary"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body text-center">
                                <h5 class="card-title"><?php echo $category['name']; ?></h5>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-products mb-5">
    <div class="container">
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row">
            <?php foreach ($featured_products as $product): ?>
                <div class="col-6 col-md-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <a href="<?php echo SITE_URL; ?>/shop/product.php?id=<?php echo $product['product_id']; ?>">
                            <img src="<?php echo SITE_URL; ?>/assets/images/products/<?php echo $product['image_main']; ?>" alt="<?php echo $product['name']; ?>" class="card-img-top">
                        </a>
                        <div class="card-body text-center">
                            <h5 class="card-title">
                                <a href="<?php echo SITE_URL; ?>/shop/product.php?id=<?php echo $product['product_id']; ?>" class="text-decoration-none text-dark">
                                    <?php echo $product['name']; ?>
                                </a>
                            </h5>
                            <p class="card-text">
                                <?php if ($product['sale_price']): ?>
                                    <span class="text-decoration-line-through text-muted"><?php echo formatPrice($product['price']); ?></span>
                                    <span class="text-danger ms-2"><?php echo formatPrice($product['sale_price']); ?></span>
                                <?php else: ?>
                                    <span><?php echo formatPrice($product['price']); ?></span>
                                <?php endif; ?>
                            </p>
                            <a href="<?php echo SITE_URL; ?>/api/cart.php?action=add&product_id=<?php echo $product['product_id']; ?>" class="btn btn-outline-primary add-to-cart-btn" data-product-id="<?php echo $product['product_id']; ?>">
                                Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/shop/index.php" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-us py-5 bg-light mb-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose Timeless Boutiques?</h2>
        <div class="row">
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="text-center">
                    <i class="fas fa-infinity fa-3x text-primary mb-3"></i>
                    <h4>Eternal Beauty</h4>
                    <p>Our artificial flowers never wilt or fade, providing lasting beauty for years to come.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="text-center">
                    <i class="fas fa-paint-brush fa-3x text-primary mb-3"></i>
                    <h4>Handcrafted Quality</h4>
                    <p>Each arrangement is carefully handcrafted with attention to every detail.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center">
                    <i class="fas fa-heart fa-3x text-primary mb-3"></i>
                    <h4>Perfect for All Occasions</h4>
                    <p>Ideal for weddings, anniversaries, home decor, and thoughtful gifts.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials mb-5">
    <div class="container">
        <h2 class="text-center mb-5">What Our Customers Say</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-2">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"I've purchased several bouquets for my home and they look beautiful year-round. So much more practical than constantly replacing fresh flowers. Highly recommended!"</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <span>RD</span>
                            </div>
                            <div>
                                <h6 class="mb-0">Robert Davis</h6>
                                <small class="text-muted">Repeat Customer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter py-5 bg-primary text-white mb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h3 class="mb-4">Subscribe to Our Newsletter</h3>
                <p class="mb-4">Stay updated with our latest products, exclusive offers, and floral inspiration.</p>
                <form class="d-flex justify-content-center">
                    <div class="input-group mb-3" style="max-width: 500px;">
                        <input type="email" class="form-control" placeholder="Your Email Address" required>
                        <button class="btn btn-light" type="submit">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
require_once 'includes/footer.php';
?>
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-2">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"I ordered a bridal bouquet for my wedding and it was absolutely stunning! The quality was amazing and now I have a beautiful keepsake from my special day."</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <span>JM</span>
                            </div>
                            <div>
                                <h6 class="mb-0">Jessica Martin</h6>
                                <small class="text-muted">Bride</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="mb-2">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text">"The corsages we ordered for prom were perfect! They looked so real and matched our dresses perfectly. Fast shipping and great customer service too!"</p>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <span>AT</span>
                            </div>
                            <div>
                                <h6 class="mb-0">Alicia Thompson</h6>
                                <small class="text-muted">Prom Customer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">