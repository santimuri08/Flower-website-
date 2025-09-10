<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// Get the current page for navigation highlighting
$current_page = basename($_SERVER['PHP_SELF']);

// Get cart information
$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();
$cart = getCart($user_id, $session_id);

// Get all categories for the navigation menu
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" href="<?php echo SITE_URL; ?>/assets/images/logo/favicon.ico" type="image/x-icon">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/responsive.css">
    
    <?php if (isset($additional_css)): ?>
        <?php foreach ($additional_css as $css): ?>
            <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar bg-light py-2">
        <div class="container">
            <div class="row">
                <div class="col-md-6 d-flex align-items-center">
                    <div class="me-3">
                        <i class="fas fa-envelope"></i> 
                        <a href="mailto:<?php echo ADMIN_EMAIL; ?>" class="text-decoration-none text-dark">
                            <?php echo ADMIN_EMAIL; ?>
                        </a>
                    </div>
                    <div>
                        <i class="fas fa-phone"></i> 
                        <span>(973) 596-3000</span>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo SITE_URL; ?>/account/profile.php" class="text-decoration-none text-dark me-3">
                            <i class="fas fa-user"></i> My Account
                        </a>
                        <a href="<?php echo SITE_URL; ?>/account/orders.php" class="text-decoration-none text-dark me-3">
                            <i class="fas fa-box"></i> Orders
                        </a>
                        <a href="<?php echo SITE_URL; ?>/account/logout.php" class="text-decoration-none text-dark">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    <?php else: ?>
                        <a href="<?php echo SITE_URL; ?>/account/login.php" class="text-decoration-none text-dark me-3">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="<?php echo SITE_URL; ?>/account/register.php" class="text-decoration-none text-dark">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Header -->
    <header class="bg-white py-3 border-bottom">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-md-3 text-center text-md-start mb-3 mb-md-0">
                    <a href="<?php echo SITE_URL; ?>/" class="text-decoration-none">
                        <h1 class="h2 text-primary m-0">Timeless Boutiques</h1>
                    </a>
                </div>
                
                <!-- Search Form -->
                <div class="col-md-5 mb-3 mb-md-0">
                    <form action="<?php echo SITE_URL; ?>/shop/search.php" method="get" class="d-flex">
                        <input type="text" name="keyword" class="form-control" placeholder="Search for products..." required>
                        <button type="submit" class="btn btn-primary ms-2">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Cart -->
                <div class="col-md-4 text-center text-md-end">
                    <a href="<?php echo SITE_URL; ?>/cart/index.php" class="text-decoration-none position-relative">
                        <i class="fas fa-shopping-cart fa-2x text-primary"></i>
                        <?php if (isset($cart['items']) && count($cart['items']) > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo count($cart['items']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <?php if (isset($cart['total'])): ?>
                        <div class="small mt-1">
                            <span class="fw-bold"><?php echo formatPrice($cart['total']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/">
                            Home
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Shop
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="<?php echo SITE_URL; ?>/shop/index.php">
                                    All Products
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <?php foreach ($categories as $category): ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo SITE_URL; ?>/shop/category.php?id=<?php echo $category['category_id']; ?>">
                                        <?php echo $category['name']; ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/about.php">
                            About Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/contact.php">
                            Contact
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page == 'faq.php') ? 'active' : ''; ?>" href="<?php echo SITE_URL; ?>/pages/faq.php">
                            FAQ
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="py-5">