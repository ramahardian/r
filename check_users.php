<?php
require 'config/db.php';
$db = Database::getConnection();

echo "=== CEK DATA USERS ===\n";

try {
    $stmt = $db->query("SELECT * FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($users)) {
        echo "❌ Tidak ada data users di database\n";
        
        // Insert default user
        echo "📝 Membuat user default...\n";
        $password = 'admin123';
        $hash = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['admin', $hash, 'Administrator Koperasi', 'Admin']);
        
        echo "✅ User default berhasil dibuat\n";
        echo "Username: admin\n";
        echo "Password: admin123\n";
        
    } else {
        echo "✅ Ditemukan " . count($users) . " user(s):\n\n";
        
        foreach ($users as $user) {
            echo "ID: " . $user['id'] . "\n";
            echo "Username: " . $user['username'] . "\n";
            echo "Password Hash: " . substr($user['password'], 0, 20) . "...\n";
            echo "Role: " . $user['role'] . "\n";
            echo "Nama: " . $user['nama_lengkap'] . "\n";
            
            // Test password verification
            $test_passwords = ['admin123', 'password', '123456'];
            echo "Password Test:\n";
            foreach ($test_passwords as $test_pass) {
                $valid = password_verify($test_pass, $user['password']);
                echo "  - '$test_pass': " . ($valid ? "✅ VALID" : "❌ INVALID") . "\n";
            }
            echo "\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== SELESAI ===\n";
?>
