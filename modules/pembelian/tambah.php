<?php
require '../../config/db.php';
$db = Database::getConnection();

$page_title = "Ajukan Permintaan Pembelian";
include '../../includes/header.php';

// Ambil data bahan baku
$bahan = $db->query("SELECT * FROM bahan_baku ORDER BY nama_bahan ASC")->fetchAll(PDO::FETCH_ASSOC);

// Ambil data supplier
$suppliers = $db->query("SELECT * FROM suppliers ORDER BY nama_supplier ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="index.php" class="text-amber-600 font-bold text-sm hover:underline">← Kembali ke Daftar</a>
        <h2 class="text-3xl font-extrabold text-slate-800 mt-2">Ajukan Permintaan Pembelian</h2>
        <p class="text-slate-500">Buat pengajuan pembelian bahan baku dari unit dapur untuk persetujuan manajemen.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <form action="proses.php?action=insert" method="POST" class="p-8 space-y-6">

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Bahan Baku</label>
                <select name="id_bahan" id="id_bahan" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all"
                    onchange="updateHarga()">
                    <option value="">-- Pilih Bahan --</option>
                    <?php foreach ($bahan as $b): ?>
                        <option value="<?= $b['id'] ?>" data-harga="<?= $b['harga_estimasi'] ?>" data-satuan="<?= $b['satuan'] ?>">
                            <?= htmlspecialchars($b['nama_bahan']) ?> (Stok: <?= $b['stok_sekarang'] ?> <?= $b['satuan'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Supplier (Opsional)</label>
                <select name="id_supplier"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all">
                    <option value="">-- Pilih Supplier --</option>
                    <?php foreach ($suppliers as $s): ?>
                        <option value="<?= $s['id'] ?>">
                            <?= htmlspecialchars($s['nama_supplier']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah</label>
                    <div class="relative">
                        <input type="number" name="jumlah" id="jumlah" placeholder="0" required min="1"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all"
                            oninput="hitungTotal()">
                        <span id="satuan_label" class="absolute right-4 top-3 text-slate-400 font-semibold text-sm"></span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Harga Estimasi (Rp)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3 text-slate-400 font-bold">Rp</span>
                        <input type="number" name="harga_estimasi" id="harga_estimasi" placeholder="0" required
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all"
                            oninput="hitungTotal()">
                    </div>
                </div>
            </div>

            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <label class="block text-xs font-bold text-amber-700 uppercase tracking-wider mb-1">Total Estimasi</label>
                <div class="text-2xl font-black text-amber-800" id="total_estimasi">Rp 0</div>
                <input type="hidden" name="total_estimasi" id="total_estimasi_input" value="0">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Catatan (Opsional)</label>
                <textarea name="catatan" rows="3" placeholder="Catatan tambahan untuk permintaan ini..."
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 outline-none transition-all"></textarea>
            </div>

            <div class="pt-6 flex items-center justify-end space-x-4">
                <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                <button type="submit"
                    class="bg-amber-600 hover:bg-amber-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-amber-200 transition-all transform hover:-translate-y-1 text-sm">
                    Ajukan Permintaan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function updateHarga() {
    const select = document.getElementById('id_bahan');
    const option = select.options[select.selectedIndex];
    const harga = option.dataset.harga || 0;
    const satuan = option.dataset.satuan || '';
    
    document.getElementById('harga_estimasi').value = harga;
    document.getElementById('satuan_label').textContent = satuan;
    hitungTotal();
}

function hitungTotal() {
    const jumlah = parseFloat(document.getElementById('jumlah').value) || 0;
    const harga = parseFloat(document.getElementById('harga_estimasi').value) || 0;
    const total = jumlah * harga;
    
    document.getElementById('total_estimasi').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('total_estimasi_input').value = total;
}

// Initialize
updateHarga();
</script>

<?php include '../../includes/footer.php'; ?>
