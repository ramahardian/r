<?php
require '../../config/db.php';
$db = Database::getConnection();

$page_title = "Detail Pesanan - Koperasi MBG";
include '../../includes/header.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('ID pesanan tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

// Ambil data header pesanan
$query_header = "SELECT pd.*, ud.nama_dapur
                 FROM pesanan_dapur pd
                 LEFT JOIN unit_dapur ud ON pd.id_unit_dapur = ud.id
                 WHERE pd.id = ?";
$stmt_header = $db->prepare($query_header);
$stmt_header->execute([$id]);
$pesanan = $stmt_header->fetch(PDO::FETCH_ASSOC);

if (!$pesanan) {
    echo "<script>alert('Pesanan tidak ditemukan'); window.location.href='index.php';</script>";
    exit;
}

// Ambil data detail items
$query_items = "SELECT pdd.*, bb.nama_bahan, bb.satuan as satuan_bahan, 
               k.nama_keringan, k.satuan as satuan_keringan
               FROM pesanan_detail pdd
               LEFT JOIN bahan_baku bb ON pdd.ingredient_id = bb.id
               LEFT JOIN keringan k ON pdd.keringan_id = k.id
               WHERE pdd.id_pesanan = ?
               ORDER BY pdd.id";
$stmt_items = $db->prepare($query_items);
$stmt_items->execute([$id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// Debug: Log items data
error_log("Items data: " . print_r($items, true));

// Debug: Log query
error_log("Query items: " . $query_items);
error_log("Pesanan ID: " . $id);

// Debug: Log each item data
foreach ($items as $index => $item) {
    error_log("Item $index: " . json_encode([
        'nama_item' => $item['nama_item'],
        'tipe_item' => $item['tipe_item'],
        'quantity' => $item['quantity'],
        'unit' => $item['unit'],
        'unit_price' => $item['unit_price'],
        'satuan_bahan' => $item['satuan_bahan'] ?? 'NULL',
        'satuan_keringan' => $item['satuan_keringan'] ?? 'NULL'
    ]));
}

// Status colors
$statusColors = [
    'Pending' => 'bg-amber-100 text-amber-700',
    'Proses' => 'bg-blue-100 text-blue-700',
    'Selesai' => 'bg-emerald-100 text-emerald-700',
    'Dibatalkan' => 'bg-red-100 text-red-700'
];
?>

<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="index.php" class="text-blue-600 font-bold text-sm hover:underline">← Kembali ke Daftar</a>
        <h1 class="text-3xl font-extrabold text-slate-800 mt-2">Detail Pesanan</h1>
        <p class="text-slate-500">Informasi lengkap pesanan dari dapur</p>
    </div>

    <!-- Info Header -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-slate-800"><?= htmlspecialchars($pesanan['kode_pesanan']) ?></h2>
                <p class="text-slate-500">ID Pesanan: #<?= $pesanan['id'] ?></p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-bold <?= $statusColors[$pesanan['status']] ?>">
                <?= $pesanan['status'] ?>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <p class="text-sm font-bold text-slate-400 uppercase mb-1">Unit Dapur</p>
                <p class="text-lg font-semibold text-slate-700"><?= htmlspecialchars($pesanan['nama_dapur'] ?: '-') ?></p>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-400 uppercase mb-1">Supplier</p>
                <p class="text-lg font-semibold text-slate-700"><?= htmlspecialchars($pesanan['supplier_name'] ?: '-') ?></p>
                <?php if ($pesanan['supplier_phone']): ?>
                    <p class="text-sm text-slate-500"><?= htmlspecialchars($pesanan['supplier_phone']) ?></p>
                <?php endif; ?>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-400 uppercase mb-1">Tanggal Pesanan</p>
                <p class="text-lg font-semibold text-slate-700"><?= date('d/m/Y', strtotime($pesanan['tanggal_pesanan'])) ?></p>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-400 uppercase mb-1">Total Harga</p>
                <p class="text-lg font-semibold text-emerald-600">Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?></p>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-400 uppercase mb-1">Tanggal Dibuat</p>
                <p class="text-lg font-semibold text-slate-700"><?= date('d/m/Y H:i', strtotime($pesanan['created_at'])) ?></p>
            </div>
            <div>
                <p class="text-sm font-bold text-slate-400 uppercase mb-1">Total Items</p>
                <p class="text-lg font-semibold text-slate-700"><?= count($items) ?> item</p>
            </div>
        </div>

        <?php if ($pesanan['catatan']): ?>
            <div class="mt-6 pt-6 border-t border-slate-200">
                <p class="text-sm font-bold text-slate-400 uppercase mb-2">Catatan</p>
                <p class="text-slate-700"><?= htmlspecialchars($pesanan['catatan']) ?></p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Detail Items -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <h3 class="text-xl font-bold text-slate-800">Detail Items</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                        <th class="p-5 border-b">Nama Item</th>
                        <th class="p-5 border-b">Tipe</th>
                        <th class="p-5 border-b">Quantity</th>
                        <th class="p-5 border-b">Harga Satuan</th>
                        <th class="p-5 border-b text-right">Total Harga</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php foreach ($items as $item): ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5">
                                <div class="font-bold text-slate-700">
                                    <?php 
                                    if ($item['tipe_item'] === 'ingredient') {
                                        echo htmlspecialchars($item['nama_bahan'] ?: $item['nama_item']);
                                    } else {
                                        echo htmlspecialchars($item['nama_keringan'] ?: $item['nama_item']);
                                    }
                                    ?>
                                </div>
                                <?php if ($item['tipe_item'] === 'ingredient' && $item['ingredient_id']): ?>
                                    <div class="text-[10px] text-slate-400">ID Bahan: #<?= $item['ingredient_id'] ?></div>
                                <?php elseif ($item['tipe_item'] === 'keringan' && $item['keringan_id']): ?>
                                    <div class="text-[10px] text-slate-400">ID Keringan: #<?= $item['keringan_id'] ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="p-5">
                                <span class="px-2 py-1 rounded text-xs font-bold
                                    <?= $item['tipe_item'] === 'ingredient' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' ?>">
                                    <?= $item['tipe_item'] === 'ingredient' ? 'Bahan Baku' : 'Keringan' ?>
                                </span>
                            </td>
                            <td class="p-5">
                                <span class="font-semibold"><?= number_format($item['quantity'], 2, ',', '.') ?></span>
                                <span class="text-slate-400 ml-1">
                                    <?php 
                                    // Gunakan satuan dari item yang tersedia
                                    if ($item['tipe_item'] === 'ingredient' && !empty($item['satuan_bahan'])) {
                                        echo htmlspecialchars($item['satuan_bahan']);
                                    } elseif ($item['tipe_item'] === 'keringan' && !empty($item['satuan_keringan'])) {
                                        echo htmlspecialchars($item['satuan_keringan']);
                                    } else {
                                        echo htmlspecialchars($item['unit']);
                                    }
                                    ?>
                                </span>
                            </td>
                            <td class="p-5 font-semibold text-slate-700">
                                Rp <?= number_format($item['unit_price'], 2, ',', '.') ?>
                            </td>
                            <td class="p-5 text-right font-bold text-emerald-600">
                                Rp <?= number_format($item['total_price'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-slate-50 font-bold">
                        <td colspan="4" class="p-5 text-right text-slate-700">Total Keseluruhan:</td>
                        <td class="p-5 text-right text-xl text-emerald-600">
                            Rp <?= number_format($pesanan['total_harga'], 0, ',', '.') ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-6 flex justify-end space-x-4">
        <a href="index.php" class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-xl font-semibold transition">
            Kembali
        </a>
        <?php if ($pesanan['status'] == 'Pending'): ?>
            <a href="proses_pesanan.php?action=proses&id=<?= $pesanan['id'] ?>" 
                class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-semibold transition">
                Proses Pesanan
            </a>
        <?php elseif ($pesanan['status'] == 'Proses'): ?>
            <a href="proses_pesanan.php?action=selesai&id=<?= $pesanan['id'] ?>" 
                class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold transition">
                Tandai Selesai
            </a>
        <?php endif; ?>
        <button onclick="confirmDelete(<?= $pesanan['id'] ?>)" 
            class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-xl font-semibold transition">
            Hapus Pesanan
        </button>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Apakah Anda yakin ingin menghapus pesanan ini? Tindakan ini tidak dapat dibatalkan.')) {
        window.location.href = 'proses_pesanan.php?action=delete&id=' + id;
    }
}
</script>

<?php include '../../includes/footer.php'; ?>
