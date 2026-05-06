<?php
require '../../config/db.php';
$db = Database::getConnection();

// Ambil data supplier berdasarkan ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $db->prepare("SELECT * FROM suppliers WHERE id = ?");
$stmt->execute([$id]);
$supplier = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$supplier) {
    die("Data supplier tidak ditemukan.");
}

// Judul halaman untuk tab browser
$page_title = "Edit Supplier";
include '../../includes/header.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="index.php" class="text-indigo-600 font-bold text-sm hover:underline">← Kembali ke Daftar</a>
        <h2 class="text-3xl font-extrabold text-slate-800 mt-2">Edit Data Mitra</h2>
        <p class="text-slate-500">Perbarui informasi supplier atau vendor penyedia bahan baku.</p>
    </div>

    <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
        <form action="proses.php?action=update" method="POST" class="p-8 space-y-6">
            <input type="hidden" name="id" value="<?= $supplier['id'] ?>">

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Perusahaan / Supplier</label>
                <input type="text" name="nama_supplier" placeholder="Contoh: CV. Sayur Segar Sejahtera" required
                    value="<?= htmlspecialchars($supplier['nama_supplier']) ?>"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kontak Person (PIC)</label>
                    <input type="text" name="kontak_person" placeholder="Nama penanggung jawab" required
                        value="<?= htmlspecialchars($supplier['kontak_person'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">No. WhatsApp / Telp</label>
                    <input type="tel" name="no_telp" placeholder="0812..." required
                        value="<?= htmlspecialchars($supplier['telepon'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Kantor/Gudang</label>
                <textarea name="alamat" rows="3" placeholder="Alamat lengkap supplier..." required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all"><?= htmlspecialchars($supplier['alamat'] ?? '') ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Bank</label>
                    <input type="text" name="nama_bank" placeholder="Contoh: BCA, Mandiri, BRI..."
                        value="<?= htmlspecialchars($supplier['nama_bank'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Rekening</label>
                    <input type="text" name="no_rekening" placeholder="Nomor rekening supplier"
                        value="<?= htmlspecialchars($supplier['no_rekening'] ?? '') ?>"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 outline-none transition-all">
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end space-x-4">
                <a href="index.php" class="text-slate-400 hover:text-slate-600 font-bold transition">Batal</a>
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-1 text-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
