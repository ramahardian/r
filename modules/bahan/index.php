<?php 
require '../../config/db.php'; 
// Menentukan judul halaman sebelum header dipanggil
$page_title = "Gudang Bahan Baku";
include '../../includes/header.php'; 

// Ambil data semua bahan baku
$query = "SELECT * FROM bahan_baku ORDER BY kategori ASC, nama_bahan ASC";
$stmt = $db->query($query);
$bahan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung Statistik
$total_item = count($bahan);
$stok_kritis = 0;
foreach ($bahan as $b) {
    if ($b['stok_sekarang'] <= $b['stok_minimal']) $stok_kritis++;
}
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Gudang Bahan Baku</h2>
        <p class="text-slate-500">Manajemen persediaan logistik Dapur Makan Bergizi Gratis.</p>
    </div>
    <div class="flex gap-2">
        <a href="tambah.php" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <span class="mr-2">＋</span> Tambah Bahan
        </a>
        <a href="stok_masuk.php" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <span class="mr-2">📥</span> Stok Masuk
        </a>
        <a href="stok_keluar.php" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <span class="mr-2">📤</span> Stok Keluar
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase">Total Komoditas</p>
        <p class="text-2xl font-black text-slate-800"><?= $total_item ?> Jenis</p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-red-100">
        <p class="text-xs font-bold text-red-400 uppercase">Stok Kritis</p>
        <p class="text-2xl font-black text-red-600"><?= $stok_kritis ?> Item</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="p-5 border-b">Nama Bahan</th>
                    <th class="p-5 border-b">Kategori</th>
                    <th class="p-5 border-b">Sisa Stok</th>
                    <th class="p-5 border-b">Harga Estimasi</th>
                    <th class="p-5 border-b text-center">Status</th>
                    <th class="p-5 border-b text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php foreach ($bahan as $row):
                    $is_kritis = ($row['stok_sekarang'] <= $row['stok_minimal']);
                ?>
                <tr class="hover:bg-slate-50/80 transition group">
                    <td class="p-5">
                        <div class="font-bold text-slate-700"><?= htmlspecialchars($row['nama_bahan']) ?></div>
                        <div class="text-xs text-slate-400">ID: #B-<?= $row['id'] ?></div>
                    </td>
                    <td class="p-5">
                        <?php 
                        // Tentukan warna berdasarkan kategori
                        $kategori_class = 'bg-slate-100 text-slate-600';
                        if (strpos($row['kategori'], 'Buah') !== false) {
                            $kategori_class = 'bg-orange-100 text-orange-600';
                        }
                        ?>
                        <span class="px-3 py-1 <?= $kategori_class ?> rounded-full text-[10px] font-bold uppercase italic">
                            <?= $row['kategori'] ?>
                        </span>
                    </td>
                    <td class="p-5 font-mono">
                        <span class="text-lg font-bold <?= $is_kritis ? 'text-red-600' : 'text-slate-700' ?>">
                            <?= (float) $row['stok_sekarang'] ?>
                        </span>
                        <span class="text-xs text-slate-400"><?= $row['satuan'] ?></span>
                    </td>
                    <td class="p-5 text-emerald-600 font-bold">
                        Rp <?= number_format($row['harga_estimasi'], 0, ',', '.') ?>
                    </td>
                    <td class="p-5 text-center">
                        <?php if ($is_kritis): ?>
                            <span class="px-3 py-1 bg-red-100 text-red-600 rounded-lg text-xs font-black animate-pulse">KRITIS</span>
                        <?php else: ?>
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-600 rounded-lg text-xs font-black">AMAN</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-5 text-right space-x-2">
                        <a href="edit.php?id=<?= $row['id'] ?>" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-sm mr-2" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <a href="riwayat.php?id=<?= $row['id'] ?>" class="inline-flex items-center text-emerald-600 hover:text-emerald-800 font-bold text-sm mr-2" title="Log">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </a>
                        <button onclick="confirmDelete(<?= $row['id'] ?>, '<?= htmlspecialchars($row['nama_bahan']) ?>')" class="inline-flex items-center text-red-600 hover:text-red-800 font-bold text-sm" title="Hapus">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($bahan)): ?>
    <div class="text-center py-20 bg-white mt-4 rounded-2xl border-2 border-dashed border-slate-200 uppercase tracking-widest text-slate-400 font-bold">
        Belum ada data bahan baku
    </div>
<?php endif; ?>

<?php include '../../includes/footer.php'; ?>

<script>
function confirmDelete(id, nama) {
    if (confirm(`Apakah Anda yakin ingin menghapus "${nama}"?\n\n⚠️ Tindakan ini tidak dapat dibatalkan!`)) {
        window.location.href = `proses.php?action=delete&id=${id}`;
    }
}
</script>