<?php
require 'config/db.php';
$db = Database::getConnection();

echo "=== FIX PASSWORD ADMIN ===\n";

try {
    // Update password admin dengan hash yang benar
    $new_password = 'admin123';
    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    echo "Password baru: admin123\n";
    echo "Hash baru: " . $hash . "\n\n";
    
    // Update password di database
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
    $result = $stmt->execute([$hash]);
    
    if ($result) {
        echo "✅ Password admin berhasil diupdate\n\n";
        
        // Test password verification
        $stmt = $db->prepare("SELECT password FROM users WHERE username = 'admin'");
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "=== TEST PASSWORD VERIFICATION ===\n";
        $test_passwords = ['admin123', 'password', '123456'];
        foreach ($test_passwords as $test_pass) {
            $valid = password_verify($test_pass, $user['password']);
            echo "  - '$test_pass': " . ($valid ? "✅ VALID" : "❌ INVALID") . "\n";
        }
        
        echo "\n=== LOGIN INFO ===\n";
        echo "Username: admin\n";
        echo "Password: admin123\n";
        echo "URL: http://localhost/koperasi/login.php\n";
        
    } else {
        echo "❌ Gagal update password\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== SELESAI ===\n";
?>
