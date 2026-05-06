<?php
// Enable error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== DEBUG LOGIN PROCESS ===\n";

// Test database connection
echo "1. Testing database connection...\n";
try {
    require 'config/db.php';
    $db = Database::getConnection();
    echo "✅ Database connection successful\n";
} catch (Exception $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    exit;
}

// Test user query
echo "\n2. Testing user query...\n";
try {
    $stmt = $db->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
    $stmt->execute(['admin']);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "✅ User found:\n";
        echo "   ID: " . $user['id'] . "\n";
        echo "   Username: " . $user['username'] . "\n";
        echo "   Role: " . $user['role'] . "\n";
        echo "   Password Hash: " . substr($user['password'], 0, 20) . "...\n";
    } else {
        echo "❌ User not found\n";
    }
} catch (Exception $e) {
    echo "❌ Query failed: " . $e->getMessage() . "\n";
}

// Test password verification
echo "\n3. Testing password verification...\n";
if ($user) {
    $test_password = 'admin123';
    $valid = password_verify($test_password, $user['password']);
    echo "   Password: '$test_password'\n";
    echo "   Result: " . ($valid ? "✅ VALID" : "❌ INVALID") . "\n";
}

// Test session
echo "\n4. Testing session...\n";
session_start();
echo "   Session ID: " . session_id() . "\n";
echo "   Session status: " . session_status() . "\n";

// Test file permissions
echo "\n5. Testing file permissions...\n";
$files = ['config/db.php', 'proses_login.php', 'login.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "   ✅ $file exists\n";
        if (is_readable($file)) {
            echo "      - Readable: Yes\n";
        } else {
            echo "      - Readable: No\n";
        }
    } else {
        echo "   ❌ $file not found\n";
    }
}

echo "\n=== DEBUG COMPLETE ===\n";
?>
