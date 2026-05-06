<?php
require '../../config/db.php';
$db = Database::getConnection();

// Judul halaman untuk <title>
$page_title = "Distribusi Bahan - Koperasi";
include '../../includes/header.php';


// Ambil data bahan yang stoknya > 0
$bahan_list = $db->query("SELECT * FROM bahan_baku WHERE stok_sekarang > 0 ORDER BY nama_bahan ASC")->fetchAll(PDO::FETCH_ASSOC);

// Ambil data unit dapur tujuan
$dapur_list = $db->query("SELECT * FROM unit_dapur ORDER BY nama_dapur ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8 border-l-4 border-orange-500 pl-4">
        <h2 class="text-3xl font-extrabold text-slate-800">Kirim Bahan ke Dapur</h2>
        <p class="text-slate-500">Catat distribusi bahan baku untuk persiapan menu makan siang.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <form action="proses.php?action=stok_keluar" method="POST" class="p-8 space-y-6">

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Pilih Bahan Baku</label>
                <div class="relative">
                    <select name="id_bahan" id="id_bahan" required onchange="updateMaxStok()"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none appearance-none bg-white transition-all">
                        <option value="">-- Pilih Bahan Tersedia --</option>
                        <?php foreach ($bahan_list as $b): ?>
                            <option value="<?= $b['id'] ?>" data-stok="<?= $b['stok_sekarang'] ?>">
                                <?= htmlspecialchars($b['nama_bahan']) ?> (Tersedia: <?= (float) $b['stok_sekarang'] ?>
                                <?= $b['satuan'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                        <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                            <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Unit Dapur Tujuan</label>
                    <select name="id_dapur" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none bg-white">
                        <?php foreach ($dapur_list as $d): ?>
                            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nama_dapur']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah Dikirim</label>
                    <input type="number" name="jumlah" id="jumlah_input" step="0.01" placeholder="0.00" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none">
                    <p id="stok_info" class="text-[10px] text-orange-600 mt-1 font-bold italic"></p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Keterangan / Menu</label>
                <textarea name="keterangan" rows="2" placeholder="Contoh: Untuk menu Nasi Ayam Kecap"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-orange-100 outline-none"></textarea>
            </div>

            <div class="pt-6 flex items-center justify-end space-x-4">
                <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-orange-200 transition-all transform hover:-translate-y-1">
                    Konfirmasi Pengiriman
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateMaxStok() {
        const select = document.getElementById('id_bahan');
        const input = document.getElementById('jumlah_input');
        const info = document.getElementById('stok_info');

        const selectedOption = select.options[select.selectedIndex];
        const maxStok = selectedOption.getAttribute('data-stok');

        if (maxStok) {
            input.max = maxStok;
            info.innerText = `* Maksimal pengiriman: ${maxStok}`;
            // Validasi instan jika user sudah mengisi angka lalu ganti bahan
            if (parseFloat(input.value) > parseFloat(maxStok)) {
                input.value = maxStok;
            }
        } else {
            info.innerText = '';
        }
    }
</script>

<?php include '../../includes/footer.php'; ?>