<?php
// System configuration

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'ecoride_rental');
define('DB_USER', 'root');
define('DB_PASS', '');

// Business Rules
define('REFUNDABLE_DEPOSIT', 5000);
define('BOOKING_ADVANCE_DAYS', 3);
define('CANCELLATION_DAYS', 2);
define('DISCOUNT_THRESHOLD_DAYS', 7);
define('DISCOUNT_PERCENTAGE', 10);

// Timezone
date_default_timezone_set('Asia/Colombo');

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
