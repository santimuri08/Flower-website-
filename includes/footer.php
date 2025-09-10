</main>
    
    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row">
                <!-- Company Info -->
                <div class="col-md-4 mb-4">
                    <h5 class="mb-4">Timeless Boutiques</h5>
                    <p>Beautiful eternal flower arrangements that last forever. Perfect for weddings, anniversaries, and special occasions.</p>
                    <div class="d-flex mt-3">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-pinterest fa-lg"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-tiktok fa-lg"></i></a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-md-2 mb-4">
                    <h5 class="mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/" class="text-decoration-none text-white">Home</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/shop/index.php" class="text-decoration-none text-white">Shop</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/about.php" class="text-decoration-none text-white">About Us</a></li>
                        <li class="mb-2"><a href="<?php echo SITE_URL; ?>/pages/contact.php" class="text-decoration-none text-white">Contact</a></li>
                        <li><a href="<?php echo SITE_URL; ?>/pages/faq.php" class="text-decoration-none text-white">FAQ</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div class="col-md-2 mb-4">
                    <h5 class="mb-4">Categories</h5>
                    <ul class="list-unstyled">
                        <?php foreach ($categories as $category): ?>
                            <li class="mb-2">
                                <a href="<?php echo SITE_URL; ?>/shop/category.php?id=<?php echo $category['category_id']; ?>" class="text-decoration-none text-white">
                                    <?php echo $category['name']; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="col-md-4 mb-4">
                    <h5 class="mb-4">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i> 323 Dr Martin Luther King Jr Blvd, Newark, NJ 07029
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-phone me-2"></i> (973) 596-3000
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-envelope me-2"></i> 
                            <a href="mailto:<?php echo ADMIN_EMAIL; ?>" class="text-decoration-none text-white">
                                <?php echo ADMIN_EMAIL; ?>
                            </a>
                        </li>
                        <li>
                            <i class="fas fa-clock me-2"></i> Mon-Fri: 9AM-5PM, Sat: 10AM-4PM
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="mt-4 mb-4">
            
            <!-- Bottom Footer -->
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Timeless Boutiques. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <img src="<?php echo SITE_URL; ?>/assets/images/payment-methods.png" alt="Payment Methods" height="30">
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>
    
    <?php if (isset($additional_js)): ?>
        <?php foreach ($additional_js as $js): ?>
            <script src="<?php echo SITE_URL; ?>/assets/js/<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>