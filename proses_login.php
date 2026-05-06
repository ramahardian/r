<?php
session_start();
require 'config/db.php';
$db = Database::getConnection();

// Ambil data dari form login
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($username) || empty($password)) {
    header('Location: login.php?error=empty');
    exit;
}

try {
    // 1. Cari user berdasarkan username
    $stmt = $db->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Verifikasi User dan Password
    // password_verify akan mengecek password inputan dengan hash di database
    if ($user && password_verify($password, $user['password'])) {

        // 3. Jika cocok, buat Sesi
        // Regenerate ID sesi untuk mencegah Session Fixation (serangan pembajakan sesi)
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_login'] = time();

        // 4. Arahkan ke Dashboard
        header('Location: index.php');
        exit;

    } else {
        // Jika gagal, kembalikan ke login dengan pesan error
        header('Location: login.php?error=invalid');
        exit;
    }

} catch (PDOException $e) {
    // Catat error di log (jangan tampilkan detail error ke user demi keamanan)
    error_log($e->getMessage());
    header('Location: login.php?error=system');
    exit;
}