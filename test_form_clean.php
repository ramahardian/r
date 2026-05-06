<!DOCTYPE html>
<html>
<head>
    <title>Test Login Form</title>
</head>
<body>
    <h2>Test Login Form</h2>
    
    <?php if (isset($_GET['error'])): ?>
        <div style="color: red; padding: 10px; border: 1px solid red; margin: 10px 0;">
            <?php
            if ($_GET['error'] == 'empty') {
                echo 'Username dan password tidak boleh kosong.';
            } elseif ($_GET['error'] == 'invalid') {
                echo 'Username atau password salah.';
            } elseif ($_GET['error'] == 'system') {
                echo 'Terjadi kesalahan sistem. Silakan coba lagi.';
            } else {
                echo 'Username atau password salah.';
            }
            ?>
        </div>
    <?php endif; ?>
    
    <form action="proses_login_clean.php" method="POST">
        <div>
            <label>Username:</label>
            <input type="text" name="username" required>
        </div>
        <br>
        <div>
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <br>
        <button type="submit">Login</button>
    </form>
    
    <hr>
    
    <h3>Debug Info:</h3>
    <pre>
    POST Data: <?php print_r($_POST); ?>
    Session: <?php print_r($_SESSION); ?>
    </pre>
</body>
</html>
