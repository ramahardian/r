<?php
require '../../config/db.php';
$db = Database::getConnection();

$page_title = "Tambah Unit Dapur - Koperasi MBG";
include '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama_dapur = $_POST['nama_dapur'];
        $lokasi = $_POST['lokasi'];
        $kapasitas = $_POST['kapasitas'];
        $status = $_POST['status'];
        
        // Validasi
        if (empty($nama_dapur)) {
            throw new Exception("Nama unit dapur harus diisi");
        }
        
        if (empty($status)) {
            throw new Exception("Status harus dipilih");
        }
        
        // Cek nama unit dapur sudah ada
        $check = $db->prepare("SELECT id FROM unit_dapur WHERE nama_dapur = ?");
        $check->execute([$nama_dapur]);
        
        if ($check->fetch()) {
            throw new Exception("Nama unit dapur sudah ada");
        }
        
        // Insert data
        $stmt = $db->prepare("INSERT INTO unit_dapur (nama_dapur, lokasi, kapasitas, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama_dapur, $lokasi, $kapasitas, $status]);
        
        // Redirect dengan SweetAlert
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Unit dapur berhasil ditambahkan'
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>";
        exit;
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Tambah Unit Dapur</h2>
        <p class="text-slate-500">Tambah unit dapur baru ke sistem.</p>
    </div>
    <div>
        <a href="index.php" 
            class="bg-slate-600 hover:bg-slate-700 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <form method="POST" class="p-8">
        <?php if (isset($error)): ?>
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-red-700 font-medium"><?= htmlspecialchars($error) ?></span>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nama Unit Dapur <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="nama_dapur" 
                       value="<?= htmlspecialchars($_POST['nama_dapur'] ?? '') ?>"
                       class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                       placeholder="Contoh: Dapur Utama"
                       required>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Lokasi
                </label>
                <input type="text" 
                       name="lokasi" 
                       value="<?= htmlspecialchars($_POST['lokasi'] ?? '') ?>"
                       class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                       placeholder="Contoh: Lantai 1, Gedung A">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Kapasitas
                </label>
                <div class="relative">
                    <input type="number" 
                           name="kapasitas" 
                           value="<?= htmlspecialchars($_POST['kapasitas'] ?? '') ?>"
                           class="w-full px-4 py-3 pr-16 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="0"
                           min="0">
                    <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-slate-500">
                        orang
                    </div>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Status <span class="text-red-500">*</span>
                </label>
                <select name="status" 
                        class="w-full px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                        required>
                    <option value="">Pilih Status</option>
                    <option value="Aktif" <?= ($_POST['status'] ?? '') === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Nonaktif" <?= ($_POST['status'] ?? '') === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 mt-8">
            <a href="index.php" 
               class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold transition">
                Batal
            </a>
            <button type="submit" 
                    class="px-6 py-3 bg-amber-600 hover:bg-amber-700 text-white rounded-xl font-semibold transition">
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Simpan Unit Dapur
                </span>
            </button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
