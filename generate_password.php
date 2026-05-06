<?php
/**
 * Script Generate Password User
 * Jalankan via browser: http://localhost/koperasi/generate_password.php
 * atau via CLI: php generate_password.php
 */

// Konfigurasi
$length = 12; // Panjang password default
$customPassword = isset($_GET['password']) ? $_GET['password'] : null;

// Fungsi generate password random
function generateRandomPassword($length = 12) {
    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $password;
}

// Generate atau gunakan password custom
$password = $customPassword ? $customPassword : generateRandomPassword($length);

// Hash password dengan bcrypt (default PHP)
$hash = password_hash($password, PASSWORD_DEFAULT);

// Output
$isCli = (php_sapi_name() === 'cli');

if ($isCli) {
    echo "========================================\n";
    echo "GENERATE PASSWORD USER\n";
    echo "========================================\n\n";
    echo "Password Asli : $password\n";
    echo "Hash (bcrypt): $hash\n\n";
    echo "----------------------------------------\n";
    echo "SQL Query untuk Insert/Update:\n";
    echo "----------------------------------------\n";
    echo "-- Insert user baru:\n";
    echo "INSERT INTO users (username, password, nama_lengkap, role) VALUES ('username_baru', '$hash', 'Nama Lengkap', 'Admin');\n\n";
    echo "-- Update password user:\n";
    echo "UPDATE users SET password = '$hash' WHERE username = 'username_target';\n";
    echo "========================================\n";
} else {
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Password - Koperasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-100 min-h-screen py-10">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                <span class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a2 2 0 01-2 2m0 0a2 2 0 012 2m0 0a2 2 0 01-2 2m0 0a2 2 0 01-2 2m2-2a2 2 0 012-2m0 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2m0 0a2 2 0 012 2m0 0a2 2 0 01-2 2m0 0V9a2 2 0 012-2m0 0V5a2 2 0 012-2m0 0h6m-6 0H9"/>
                    </svg>
                </span>
                Generate Password User
            </h1>

            <!-- Form Custom Password -->
            <form method="GET" class="mb-6 p-4 bg-slate-50 rounded-xl">
                <label class="block text-sm font-semibold text-slate-600 mb-2">Password Custom (kosongkan untuk random)</label>
                <div class="flex gap-3">
                    <input type="text" name="password" placeholder="Masukkan password atau kosongkan"
                        class="flex-1 px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 outline-none"
                        value="<?= htmlspecialchars($customPassword ?? '') ?>">
                    <button type="submit" class="px-6 py-3 bg-emerald-600 text-white font-semibold rounded-xl hover:bg-emerald-700 transition">
                        Generate
                    </button>
                </div>
            </form>

            <!-- Hasil -->
            <div class="space-y-4">
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                    <label class="block text-xs font-bold text-emerald-700 uppercase tracking-wider mb-1">Password Asli</label>
                    <div class="flex items-center gap-2">
                        <code id="passwordPlain" class="text-lg font-mono font-bold text-emerald-800"><?= htmlspecialchars($password) ?></code>
                        <button onclick="copyToClipboard('passwordPlain')" class="text-emerald-600 hover:text-emerald-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Hash Bcrypt (untuk database)</label>
                    <div class="flex items-start gap-2">
                        <code id="passwordHash" class="text-sm font-mono text-slate-700 break-all"><?= htmlspecialchars($hash) ?></code>
                        <button onclick="copyToClipboard('passwordHash')" class="text-slate-400 hover:text-slate-600 flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="p-4 bg-indigo-50 border border-indigo-200 rounded-xl">
                    <label class="block text-xs font-bold text-indigo-700 uppercase tracking-wider mb-2">SQL Query</label>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-indigo-600 font-semibold mb-1">Insert User Baru:</p>
                            <code id="sqlInsert" class="block p-3 bg-white rounded-lg text-xs font-mono text-slate-700 break-all">
INSERT INTO users (username, password, nama_lengkap, role) VALUES ('username_baru', '<?= htmlspecialchars($hash) ?>', 'Nama Lengkap', 'Admin');
                            </code>
                        </div>
                        <div>
                            <p class="text-xs text-indigo-600 font-semibold mb-1">Update Password User:</p>
                            <code id="sqlUpdate" class="block p-3 bg-white rounded-lg text-xs font-mono text-slate-700 break-all">
UPDATE users SET password = '<?= htmlspecialchars($hash) ?>' WHERE username = 'username_target';
                            </code>
                        </div>
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center text-slate-400 text-sm">
                Hapus file ini setelah selesai untuk keamanan.
            </p>
        </div>
    </div>

    <script>
    function copyToClipboard(elementId) {
        const text = document.getElementById(elementId).innerText;
        navigator.clipboard.writeText(text).then(() => {
            alert('Berhasil disalin!');
        });
    }
    </script>
</body>
</html>
    <?php
}
?>
