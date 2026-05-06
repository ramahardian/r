<?php
// Test untuk mendeteksi redirect loop
session_start();

echo "<h2>Redirect Loop Test</h2>";

// Cek apakah ini adalah hasil redirect
if (isset($_GET['error'])) {
    echo "<div style='color: red; padding: 10px; border: 1px solid red;'>";
    echo "Error detected: " . $_GET['error'];
    echo "</div>";
    
    // Cek POST data
    echo "<h3>POST Data (setelah redirect):</h3>";
    echo "<pre>";
    var_dump($_POST);
    echo "</pre>";
    
    if (empty($_POST)) {
        echo "<div style='color: orange; padding: 10px; border: 1px solid orange;'>";
        echo "⚠️ POST data kosong setelah redirect - ini normal karena redirect menggunakan GET";
        echo "</div>";
    }
}

// Test form submission
?>
<form method="POST" action="proses_login_clean.php">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Test Login</button>
</form>

<?php
// Debug info
echo "<h3>Current Request Info:</h3>";
echo "Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "URL: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Referer: " . (isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'None') . "<br>";
?>
