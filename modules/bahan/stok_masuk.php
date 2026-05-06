<?php
require '../../config/db.php';
$db = Database::getConnection();

// Judul halaman untuk <title>
$page_title = "Stok Masuk - Koperasi";
include '../../includes/header.php';

// Ambil data bahan & supplier untuk dropdown
$bahan_list = $db->query("SELECT * FROM bahan_baku")->fetchAll();
$supplier_list = $db->query("SELECT * FROM suppliers")->fetchAll();
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="index.php" class="text-blue-600 font-bold text-sm hover:underline">← Kembali ke Daftar</a>
        <h2 class="text-3xl font-extrabold text-slate-800 mt-2">Stok Masuk</h2>
        <p class="text-slate-500">Catat penerimaan bahan baku dari supplier ke gudang.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <form action="proses.php?action=tambah_stok" method="POST" class="p-8 space-y-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Bahan Baku</label>
                <select name="id_bahan" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none appearance-none bg-white">
                    <option value="">-- Pilih Bahan --</option>
                    <?php foreach ($bahan_list as $b): ?>
                        <option value="<?= $b['id'] ?>">
                            <?= $b['nama_bahan'] ?> (<?= $b['satuan'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Supplier</label>
                <select name="id_supplier"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none appearance-none bg-white">
                    <option value="">-- Pilih Supplier --</option>
                    <?php foreach ($supplier_list as $s): ?>
                        <option value="<?= $s['id'] ?>">
                            <?= $s['nama_supplier'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah</label>
                    <input type="number" name="jumlah" step="0.01" placeholder="0.00" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Satuan (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                        <input type="number" name="harga_satuan" placeholder="0" required
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end space-x-4">
                <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-1">
                    Simpan Stok Masuk
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>