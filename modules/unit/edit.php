<?php
require '../../config/db.php';
$db = Database::getConnection();

$page_title = "Edit Unit Dapur - Koperasi MBG";
include '../../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

// Ambil data unit dapur
$stmt = $db->prepare("SELECT * FROM unit_dapur WHERE id = ?");
$stmt->execute([$id]);
$unit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$unit) {
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama_dapur = trim($_POST['nama_dapur'] ?? '');
        $lokasi = trim($_POST['lokasi'] ?? '');
        $kapasitas = trim($_POST['kapasitas'] ?? '');
        $status = trim($_POST['status'] ?? '');
        
        // Debug: Log input values
        error_log("Edit Unit - Input: " . json_encode([
            'nama_dapur' => $nama_dapur,
            'lokasi' => $lokasi,
            'kapasitas' => $kapasitas,
            'status' => $status,
            'id' => $id
        ]));
        
        // Validasi
        if (empty($nama_dapur)) {
            throw new Exception("Nama unit dapur harus diisi");
        }
        
        if (empty($status)) {
            throw new Exception("Status harus dipilih");
        }
        
        // Cek nama unit dapur sudah ada (kecuali data ini sendiri)
        $check = $db->prepare("SELECT id FROM unit_dapur WHERE nama_dapur = ? AND id != ?");
        $check->execute([$nama_dapur, $id]);
        
        if ($check->fetch()) {
            throw new Exception("Nama unit dapur sudah ada");
        }
        
        // Update data
        $stmt = $db->prepare("UPDATE unit_dapur SET nama_dapur = ?, lokasi = ?, kapasitas = ?, status = ? WHERE id = ?");
        $result = $stmt->execute([$nama_dapur, $lokasi, $kapasitas, $status, $id]);
        
        // Debug: Log update result
        error_log("Update Result: " . ($result ? 'Success' : 'Failed'));
        
        if (!$result) {
            throw new Exception("Gagal memperbarui data unit dapur");
        }
        
        // Redirect dengan SweetAlert
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Unit dapur berhasil diperbarui'
            }).then(() => {
                window.location.href = 'index.php';
            });
        </script>";
        exit;
        
    } catch (Exception $e) {
        $error = $e->getMessage();
        error_log("Edit Unit Error: " . $error);
    }
}
?>

<div class="flex justify-between items-center mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Edit Unit Dapur</h2>
        <p class="text-slate-500">Edit data unit dapur: <?= htmlspecialchars($unit['nama_dapur']) ?></p>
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
                       value="<?= htmlspecialchars($_POST['nama_dapur'] ?? $unit['nama_dapur']) ?>"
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
                       value="<?= htmlspecialchars($_POST['lokasi'] ?? $unit['lokasi']) ?>"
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
                           value="<?= htmlspecialchars($_POST['kapasitas'] ?? $unit['kapasitas']) ?>"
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
                    <option value="Aktif" <?= ($_POST['status'] ?? $unit['status']) === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Nonaktif" <?= ($_POST['status'] ?? $unit['status']) === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
        </div>
        
        <div class="bg-slate-50 p-4 rounded-xl mt-6">
            <div class="flex items-center text-sm text-slate-600">
                <svg class="w-4 h-4 mr-2 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                <span>Unit ini dibuat pada <?= date('d/m/Y H:i', strtotime($unit['created_at'])) ?></span>
                <?php if ($unit['updated_at'] && $unit['updated_at'] != $unit['created_at']): ?>
                    <span class="mx-2">•</span>
                    <span>Terakhir diperbarui: <?= date('d/m/Y H:i', strtotime($unit['updated_at'])) ?></span>
                <?php endif; ?>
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Update Unit Dapur
                </span>
            </button>
        </div>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
