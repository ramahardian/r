<?php
// Debug untuk form submission
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Debug Form Submission</h2>";

echo "<h3>POST Data:</h3>";
echo "<pre>";
var_dump($_POST);
echo "</pre>";

echo "<h3>Server Info:</h3>";
echo "<pre>";
echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
echo "Content Type: " . (isset($_SERVER['CONTENT_TYPE']) ? $_SERVER['CONTENT_TYPE'] : 'Not set') . "\n";
echo "Content Length: " . (isset($_SERVER['CONTENT_LENGTH']) ? $_SERVER['CONTENT_LENGTH'] : 'Not set') . "\n";
echo "</pre>";

echo "<h3>Form Test:</h3>";
?>
<form method="POST" action="">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Submit</button>
</form>

<?php
if ($_POST) {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    echo "<h3>Processed Values:</h3>";
    echo "<pre>";
    echo "Username: '$username'\n";
    echo "Password: '$password'\n";
    echo "Username empty: " . (empty($username) ? 'YES' : 'NO') . "\n";
    echo "Password empty: " . (empty($password) ? 'YES' : 'NO') . "\n";
    echo "Should redirect: " . ((empty($username) || empty($password)) ? 'YES' : 'NO') . "\n";
    echo "</pre>";
}
?>
