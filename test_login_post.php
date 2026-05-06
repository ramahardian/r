<?php
// Simulate POST request untuk testing
$_SERVER['REQUEST_METHOD'] = 'POST';
$_POST['username'] = 'admin';
$_POST['password'] = 'admin123';

echo "=== TESTING LOGIN POST ===\n";

// Load login process
ob_start();
include 'proses_login.php';
$output = ob_get_clean();

echo "Output: " . $output . "\n";
echo "Headers sent: " . (headers_sent() ? "Yes" : "No") . "\n";

// Check session
session_start();
echo "Session data:\n";
print_r($_SESSION);

echo "\n=== TEST COMPLETE ===\n";
?>
