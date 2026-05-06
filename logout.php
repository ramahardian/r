<?php
// 1. Memulai sesi untuk mengakses data yang ada
session_start();

// 2. Menghapus semua variabel sesi
$_SESSION = array();

// 3. Menghapus cookie sesi jika ada (opsional tapi disarankan untuk keamanan)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// 4. Menghancurkan sesi secara total
session_destroy();

// 5. Redirect ke halaman login dengan pesan sukses (opsional)
header("Location: login.php?pesan=logout_berhasil");
exit;
?>