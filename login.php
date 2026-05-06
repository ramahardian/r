<?php
session_start();

// Proses login jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'config/db.php';
    $db = Database::getConnection();
    
    // Ambil data dari form
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Validasi
    if (empty($username) || empty($password)) {
        $error = 'empty';
    } else {
        try {
            // Cari user
            $stmt = $db->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verifikasi password
            if ($user && password_verify($password, $user['password'])) {
                // Login berhasil
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['last_login'] = time();
                
                // Redirect ke dashboard
                header('Location: index.php');
                exit;
            } else {
                $error = 'invalid';
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'system';
        }
    }
}

// Jika sudah login, langsung lempar ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Koperasi MBG</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">

    <div
        class="min-h-screen flex items-center justify-center p-6 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-emerald-100 via-slate-50 to-indigo-100">

        <div class="max-w-md w-full">
            <div class="text-center mb-10">
                <div
                    class="inline-flex items-center justify-center w-16 h-16 bg-emerald-600 rounded-2xl shadow-xl shadow-emerald-200 mb-4 transform -rotate-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-800">Koperasi </h1>
                <p class="text-slate-500 mt-2 font-medium">Sistem Manajemen Logistik Terpadu</p>
            </div>

            <div
                class="glass rounded-[2.5rem] shadow-2xl shadow-slate-200/60 border border-white p-10 relative overflow-hidden">
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-emerald-50 rounded-full blur-2xl"></div>

                <?php if (isset($error)): ?>
                    <div
                        class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 text-xs font-bold rounded-2xl text-center">
                        <?php
                        if ($error == 'empty') {
                            echo 'Username dan password tidak boleh kosong.';
                        } elseif ($error == 'invalid') {
                            echo 'Username atau password salah.';
                        } elseif ($error == 'system') {
                            echo 'Terjadi kesalahan sistem. Silakan coba lagi.';
                        } else {
                            echo 'Username atau password salah.';
                        }
                        ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-6 relative">
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2 ml-1">Username</label>
                        <input type="text" name="username" required
                            class="w-full px-5 py-4 rounded-2xl bg-slate-100/50 border border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all font-semibold"
                            placeholder="Masukkan username">
                    </div>

                    <div>
                        <div class="flex justify-between mb-2 ml-1">
                            <label
                                class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Password</label>
                        </div>
                        <input type="password" name="password" required
                            class="w-full px-5 py-4 rounded-2xl bg-slate-100/50 border border-slate-200 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 outline-none transition-all font-semibold"
                            placeholder="••••••••">
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-4 rounded-2xl shadow-xl shadow-slate-200 transition-all transform hover:-translate-y-1 active:scale-[0.98]">
                            Masuk ke Dashboard
                        </button>
                    </div>
                </form>
            </div>

            <p class="text-center text-slate-400 text-sm mt-10">
                &copy; 2026 <span class="font-bold text-slate-600">Koperasi</span>. <br>
                Official Logistics Management System.
            </p>
        </div>
    </div>

</body>

</html>