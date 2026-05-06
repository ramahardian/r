<?php
// Test sederhana tanpa output apapun sebelum session
error_reporting(0); // Disable error reporting untuk test

// Simulate POST
$_POST['username'] = 'admin';
$_POST['password'] = 'admin123';

// Include login process
include 'proses_login.php';

// Jika berhasil, akan redirect ke index.php
// Jika gagal, akan redirect ke login.php dengan error
echo "Test completed";
?>
