<?php
require '../../config/db.php';
$db = Database::getConnection();

// Ambil data bahan berdasarkan ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $db->prepare("SELECT * FROM bahan_baku WHERE id = ?");
$stmt->execute([$id]);
$bahan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bahan) {
    die("Data bahan baku tidak ditemukan.");
}

$page_title = $bahan['tipe'] === 'buah' ? "Edit Data Buah" : ($bahan['tipe'] === 'keringan' ? "Edit Data Makanan Ringan" : "Edit Data Bahan Baku");
include '../../includes/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="index.php" class="text-emerald-600 font-bold text-sm hover:underline">← Kembali ke Daftar</a>
        <h2 class="text-3xl font-extrabold text-slate-800 mt-2">
            <?= $bahan['tipe'] === 'buah' ? 'Edit Data Buah' : ($bahan['tipe'] === 'keringan' ? 'Edit Data Makanan Ringan' : 'Edit Data Bahan Baku') ?>
        </h2>
        <p class="text-slate-500">
            <?= $bahan['tipe'] === 'buah' ? 'Perbarui informasi master buah gudang.' : ($bahan['tipe'] === 'keringan' ? 'Perbarui informasi master makanan ringan gudang.' : 'Perbarui informasi master bahan baku gudang.') ?>
        </p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <form action="proses.php?action=update" method="POST" class="p-8 space-y-6">
            <input type="hidden" name="id" value="<?= $bahan['id'] ?>">

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    <?= $bahan['tipe'] === 'buah' ? 'Nama Buah' : ($bahan['tipe'] === 'keringan' ? 'Nama Makanan Ringan' : 'Nama Bahan Baku') ?>
                </label>
                <input type="text" name="nama_bahan" placeholder="<?= $bahan['tipe'] === 'buah' ? 'Contoh: Apel Malang, Pisang Cavendish' : ($bahan['tipe'] === 'keringan' ? 'Contoh: Kue Nastar, Kacang Mete, Rempeyek' : 'Contoh: Daging Sapi Sirloin') ?>" required
                    value="<?= htmlspecialchars($bahan['nama_bahan']) ?>"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 outline-none transition-all">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                    <select name="kategori"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none appearance-none bg-white">
                        <?php if ($bahan['tipe'] === 'buah'): ?>
                            <option value="Buah Lokal" <?= $bahan['kategori'] == 'Buah Lokal' ? 'selected' : '' ?>>Buah Lokal</option>
                            <option value="Buah Impor" <?= $bahan['kategori'] == 'Buah Impor' ? 'selected' : '' ?>>Buah Impor</option>
                            <option value="Buah Tropis" <?= $bahan['kategori'] == 'Buah Tropis' ? 'selected' : '' ?>>Buah Tropis</option>
                            <option value="Buah Beri" <?= $bahan['kategori'] == 'Buah Beri' ? 'selected' : '' ?>>Buah Beri</option>
                            <option value="Buah Sitrus" <?= $bahan['kategori'] == 'Buah Sitrus' ? 'selected' : '' ?>>Buah Sitrus (Jerukan)</option>
                        <?php elseif ($bahan['tipe'] === 'keringan'): ?>
                            <option value="Kue Kering" <?= $bahan['kategori'] == 'Kue Kering' ? 'selected' : '' ?>>Kue Kering</option>
                            <option value="Kacang-Kacangan" <?= $bahan['kategori'] == 'Kacang-Kacangan' ? 'selected' : '' ?>>Kacang-Kacangan (Mete, Goreng, dll)</option>
                            <option value="Kerupuk-Rempeyek" <?= $bahan['kategori'] == 'Kerupuk-Rempeyek' ? 'selected' : '' ?>>Kerupuk & Rempeyek</option>
                            <option value="Camilan Kering" <?= $bahan['kategori'] == 'Camilan Kering' ? 'selected' : '' ?>>Camilan Kering Lainnya</option>
                            <option value="Makanan Ringan" <?= $bahan['kategori'] == 'Makanan Ringan' ? 'selected' : '' ?>>Makanan Ringan Lainnya</option>
                        <?php else: ?>
                            <option value="Karbohidrat" <?= $bahan['kategori'] == 'Karbohidrat' ? 'selected' : '' ?>>Karbohidrat</option>
                            <option value="Protein" <?= $bahan['kategori'] == 'Protein' ? 'selected' : '' ?>>Protein</option>
                            <option value="Sayuran" <?= $bahan['kategori'] == 'Sayuran' ? 'selected' : '' ?>>Sayuran</option>
                            <option value="Bumbu" <?= $bahan['kategori'] == 'Bumbu' ? 'selected' : '' ?>>Bumbu</option>
                            <option value="Lainnya" <?= $bahan['kategori'] == 'Lainnya' ? 'selected' : '' ?>>Lainnya</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Satuan Ukur</label>
                    <select name="satuan"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none bg-white">
                        <option value="Kg" <?= $bahan['satuan'] == 'Kg' ? 'selected' : '' ?>>Kilogram (Kg)</option>
                        <option value="Liter" <?= $bahan['satuan'] == 'Liter' ? 'selected' : '' ?>>Liter</option>
                        <option value="Butir" <?= $bahan['satuan'] == 'Butir' ? 'selected' : '' ?>>Butir (Telur)</option>
                        <option value="Ikat" <?= $bahan['satuan'] == 'Ikat' ? 'selected' : '' ?>>Ikat</option>
                        <option value="Pcs" <?= $bahan['satuan'] == 'Pcs' ? 'selected' : '' ?>>PCS (Pieces)</option>
                        <?php if ($bahan['tipe'] === 'buah'): ?>
                            <option value="Lusin" <?= $bahan['satuan'] == 'Lusin' ? 'selected' : '' ?>>Lusin</option>
                            <option value="Keranjang" <?= $bahan['satuan'] == 'Keranjang' ? 'selected' : '' ?>>Keranjang</option>
                            <option value="Pak" <?= $bahan['satuan'] == 'Pak' ? 'selected' : '' ?>>Pak/Pack</option>
                        <?php elseif ($bahan['tipe'] === 'keringan'): ?>
                            <option value="Gram" <?= $bahan['satuan'] == 'Gram' ? 'selected' : '' ?>>Gram</option>
                            <option value="Bungkus" <?= $bahan['satuan'] == 'Bungkus' ? 'selected' : '' ?>>Bungkus</option>
                            <option value="Karung" <?= $bahan['satuan'] == 'Karung' ? 'selected' : '' ?>>Karung</option>
                            <option value="Dus" <?= $bahan['satuan'] == 'Dus' ? 'selected' : '' ?>>Dus</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <?php if ($bahan['tipe'] === 'buah'): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kondisi Simpan</label>
                    <select name="kondisi_simpan"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none bg-white">
                        <option value="Suhu Ruang" <?= $bahan['kondisi_simpan'] == 'Suhu Ruang' ? 'selected' : '' ?>>Suhu Ruang</option>
                        <option value="Refrigerator" <?= $bahan['kondisi_simpan'] == 'Refrigerator' ? 'selected' : '' ?>>Refrigerator (Dingin)</option>
                        <option value="Freezer" <?= $bahan['kondisi_simpan'] == 'Freezer' ? 'selected' : '' ?>>Freezer (Beku)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Estimasi Kadaluarsa</label>
                    <select name="estimasi_kadaluarsa"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none bg-white">
                        <option value="1 hari" <?= $bahan['estimasi_kadaluarsa'] == '1 hari' ? 'selected' : '' ?>>1 hari</option>
                        <option value="3 hari" <?= $bahan['estimasi_kadaluarsa'] == '3 hari' ? 'selected' : '' ?>>3 hari</option>
                        <option value="1 minggu" <?= $bahan['estimasi_kadaluarsa'] == '1 minggu' ? 'selected' : '' ?>>1 minggu</option>
                        <option value="2 minggu" <?= $bahan['estimasi_kadaluarsa'] == '2 minggu' ? 'selected' : '' ?>>2 minggu</option>
                        <option value="1 bulan" <?= $bahan['estimasi_kadaluarsa'] == '1 bulan' ? 'selected' : '' ?>>1 bulan</option>
                        <option value="Lebih dari 1 bulan" <?= $bahan['estimasi_kadaluarsa'] == 'Lebih dari 1 bulan' ? 'selected' : '' ?>>Lebih dari 1 bulan</option>
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1 italic">* Perkiraan masa simpan sebelum buah tidak layak konsumsi.</p>
                </div>
            </div>
            <?php elseif ($bahan['tipe'] === 'keringan'): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Cara Penyimpanan</label>
                    <select name="kondisi_simpan"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none bg-white">
                        <option value="Suhu Ruang" <?= $bahan['kondisi_simpan'] == 'Suhu Ruang' ? 'selected' : '' ?>>Suhu Ruang</option>
                        <option value="Kering" <?= $bahan['kondisi_simpan'] == 'Kering' ? 'selected' : '' ?>>Kering (Ruang Khusus)</option>
                        <option value="Vacuum Pack" <?= $bahan['kondisi_simpan'] == 'Vacuum Pack' ? 'selected' : '' ?>>Vacuum Pack</option>
                        <option value="Freezer" <?= $bahan['kondisi_simpan'] == 'Freezer' ? 'selected' : '' ?>>Freezer (Beku)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Estimasi Kadaluarsa</label>
                    <select name="estimasi_kadaluarsa"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 outline-none bg-white">
                        <option value="1 bulan" <?= $bahan['estimasi_kadaluarsa'] == '1 bulan' ? 'selected' : '' ?>>1 bulan</option>
                        <option value="3 bulan" <?= $bahan['estimasi_kadaluarsa'] == '3 bulan' ? 'selected' : '' ?>>3 bulan</option>
                        <option value="6 bulan" <?= $bahan['estimasi_kadaluarsa'] == '6 bulan' ? 'selected' : '' ?>>6 bulan</option>
                        <option value="1 tahun" <?= $bahan['estimasi_kadaluarsa'] == '1 tahun' ? 'selected' : '' ?>>1 tahun</option>
                        <option value="Lebih dari 1 tahun" <?= $bahan['estimasi_kadaluarsa'] == 'Lebih dari 1 tahun' ? 'selected' : '' ?>>Lebih dari 1 tahun</option>
                    </select>
                    <p class="text-[10px] text-slate-400 mt-1 italic">* Perkiraan masa simpan sebelum kualitas menurun.</p>
                </div>
            </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Estimasi (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                        <input type="number" name="harga_estimasi" placeholder="0" required
                            value="<?= $bahan['harga_estimasi'] ?>"
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Batas Stok Kritis (Alert)</label>
                    <input type="number" name="stok_minimal" placeholder="Contoh: 10" min="0"
                        value="<?= $bahan['stok_minimal'] ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-emerald-100 outline-none">
                    <p class="text-[10px] text-slate-400 mt-1 italic">* Kosongkan jika tidak ingin ada peringatan stok kritis.</p>
                </div>
            </div>

            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Informasi Stok Saat Ini</label>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-slate-400">Sisa Stok</p>
                        <p class="text-xl font-bold text-slate-700"><?= (float) $bahan['stok_sekarang'] ?> <?= $bahan['satuan'] ?></p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400">Status</p>
                        <p class="text-xl font-bold <?= $bahan['stok_sekarang'] <= $bahan['stok_minimal'] ? 'text-red-600' : 'text-emerald-600' ?>">
                            <?= $bahan['stok_sekarang'] <= $bahan['stok_minimal'] ? 'KRITIS' : 'AMAN' ?>
                        </p>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end space-x-4">
                <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-200 transition-all transform hover:-translate-y-1">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
