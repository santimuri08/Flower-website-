<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Change to your database username
define('DB_PASS', ''); // Change to your database password
define('DB_NAME', 'timeless_boutiques');

// Website configuration
define('SITE_NAME', 'Timeless Boutiques');
define('SITE_URL', 'http://localhost/timeless-boutiques'); // Change to your domain in production
define('ADMIN_EMAIL', 'timelessbotiques2025@gmail.com');

// PayPal configuration
define('PAYPAL_CLIENT_ID', 'YOUR_PAYPAL_CLIENT_ID'); // Replace with your PayPal client ID
define('PAYPAL_SECRET', 'YOUR_PAYPAL_SECRET'); // Replace with your PayPal secret
define('PAYPAL_CURRENCY', 'USD');
define('PAYPAL_MODE', 'sandbox'); // Change to 'live' for production

// Shipping configuration
define('SHIPPING_FLAT_RATE', 8.99);
define('FREE_SHIPPING_THRESHOLD', 75.00);

// Session settings
session_start();

// Error reporting settings
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Time zone settings
date_default_timezone_set('America/New_York');