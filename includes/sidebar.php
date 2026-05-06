<?php
// Mendapatkan nama file yang sedang dibuka (contoh: index.php)
$current_page = basename($_SERVER['PHP_SELF']);

// Mendapatkan nama folder tempat file berada (contoh: bahan atau distribusi)
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Base URL agar link tidak rusak saat dipanggil dari subfolder
$base_url = "https://koperasi.mealify.id/";

// Fungsi pembantu untuk menentukan class CSS aktif
function setActive($target_page, $target_dir = '')
{
    global $current_page, $current_dir;

    // Jika target_dir diisi, cek foldernya juga (untuk modul)
    if ($target_dir !== '') {
        return ($current_dir === $target_dir) ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white';
    }

    // Jika hanya index utama (Dashboard)
    return ($current_page === $target_page && $current_dir !== 'modules') ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-900/50' : 'text-slate-400 hover:bg-slate-800 hover:text-white';
}
?>

<aside id="main-sidebar" class="fixed inset-y-0 left-0 bg-slate-900 w-64 flex flex-col border-r border-slate-800 z-50 
              transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out">
    <div class="ps-6 flex items-center space-x-3">
        <div class="bg-emerald-500 p-2 rounded-xl">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
        </div>
        <div class="p-6 flex justify-between items-center">
            <h1 class="text-xl font-bold text-emerald-400">Koperasi</h1>
            <button id="close-sidebar" class="md:hidden text-slate-400 hover:text-white">

            </button>
        </div>
    </div>

    <nav class="flex-1 px-4 space-y-2 mt-4">
        <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-2">Menu Utama</p>

        <a href="<?= $base_url ?>index.php"
            class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all <?= setActive('index.php', 'index') ?>">
            <span class="mr-3 text-lg">🏠</span> Dashboard
        </a>

        <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-6 mb-2">Logistik Gudang</p>

        <a href="<?= $base_url ?>modules/bahan/index.php"
            class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all <?= setActive('index.php', 'bahan') ?>">
            <span class="mr-3 text-lg">📦</span> Stok Bahan
        </a>

        <a href="<?= $base_url ?>modules/distribusi/index.php"
            class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all <?= setActive('index.php', 'distribusi') ?>">
            <span class="mr-3 text-lg">🚚</span> Distribusi Dapur
        </a>

        <a href="<?= $base_url ?>modules/pembelian/index.php"
            class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all <?= setActive('index.php', 'pembelian') ?>">
            <span class="mr-3 text-lg">🛒</span> Permintaan Dapur
        </a>

        <p class="px-4 text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-6 mb-2">Pengaturan</p>

        <a href="<?= $base_url ?>modules/supplier/index.php"
            class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all <?= setActive('index.php', 'supplier') ?>">
            <span class="mr-3 text-lg">👨‍🌾</span> Data Supplier
        </a>

        <a href="<?= $base_url ?>modules/unit/index.php"
            class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all <?= setActive('index.php', 'unit') ?>">
            <span class="mr-3 text-lg">🏢</span> Unit Dapur
        </a>
    </nav>

    <div class="p-4 border-t border-slate-800 bg-slate-900/50">
        <div class="flex items-center p-2">
            <div
                class="h-8 w-8 rounded-lg bg-emerald-500 flex items-center justify-center font-bold text-white uppercase">
                <?= substr($_SESSION['username'] ?? 'A', 0, 1) ?>
            </div>
            <div class="ml-3 overflow-hidden">
                <p class="text-xs font-bold text-white truncate"><?= $_SESSION['username'] ?? 'Admin' ?></p>
                <p class="text-[10px] text-slate-500">Petugas Gudang</p>
            </div>
        </div>
        <a href="<?= $base_url ?>logout.php"
            class="mt-2 flex items-center px-4 py-2 text-xs font-bold text-red-400 hover:bg-red-400/10 rounded-xl transition">
            🚪 Keluar Sistem
        </a>
    </div>
</aside>