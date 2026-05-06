<?php
// Debug untuk melihat mengapa field terdeteksi kosong
echo "<h2>Debug Empty Fields</h2>";

// Simulate POST data
$_POST['username'] = 'admin';
$_POST['password'] = 'admin123';

echo "<h3>POST Data:</h3>";
echo "<pre>";
var_dump($_POST);
echo "</pre>";

// Process seperti di proses_login_clean.php
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

echo "<h3>Processed Values:</h3>";
echo "<pre>";
echo "Username: '$username'\n";
echo "Password: '$password'\n";
echo "Username length: " . strlen($username) . "\n";
echo "Password length: " . strlen($password) . "\n";
echo "Username empty: " . (empty($username) ? 'YES' : 'NO') . "\n";
echo "Password empty: " . (empty($password) ? 'YES' : 'NO') . "\n";
echo "Should redirect to empty: " . ((empty($username) || empty($password)) ? 'YES' : 'NO') . "\n";
echo "</pre>";

// Test dengan berbagai input
echo "<h3>Test Cases:</h3>";
$test_cases = [
    ['admin', 'admin123'],
    [' admin ', ' admin123 '],  // dengan spasi
    ['', 'admin123'],           // username kosong
    ['admin', ''],              // password kosong
    ['', ''],                   // keduanya kosong
];

foreach ($test_cases as $i => [$user, $pass]) {
    $username = isset($user) ? trim($user) : '';
    $password = isset($pass) ? $pass : '';
    
    echo "Test " . ($i+1) . ": Username='$user', Password='$pass'<br>";
    echo "  -> After trim: Username='$username', Password='$password'<br>";
    echo "  -> Empty check: Username=" . (empty($username) ? 'EMPTY' : 'NOT EMPTY') . 
         ", Password=" . (empty($password) ? 'EMPTY' : 'NOT EMPTY') . "<br>";
    echo "  -> Redirect: " . ((empty($username) || empty($password)) ? 'EMPTY' : 'PROCEED') . "<br><br>";
}
?>
