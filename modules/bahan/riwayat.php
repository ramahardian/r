<?php
require '../../config/db.php';
$db = Database::getConnection();

$page_title = "Riwayat Bahan - Koperasi MBG";
include '../../includes/header.php';

$id_bahan = $_GET['id'] ?? null;

if (!$id_bahan) {
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

// Ambil data bahan
$stmt = $db->prepare("SELECT * FROM bahan_baku WHERE id = ?");
$stmt->execute([$id_bahan]);
$bahan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$bahan) {
    echo "<script>window.location.href = 'index.php';</script>";
    exit;
}

// Ambil riwayat perubahan stok
$query = "SELECT * FROM riwayat_stok 
           WHERE id_bahan = ? 
           ORDER BY created_at DESC 
           LIMIT 50";
$stmt = $db->prepare($query);
$stmt->execute([$id_bahan]);
$riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik
$total_masuk = 0;
$total_keluar = 0;
foreach ($riwayat as $r) {
    if ($r['jenis_transaksi'] == 'Masuk') {
        $total_masuk += $r['jumlah'];
    } else {
        $total_keluar += $r['jumlah'];
    }
}
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Riwayat Bahan</h2>
        <p class="text-slate-500">Log perubahan stok untuk: <?= htmlspecialchars($bahan['nama_bahan']) ?></p>
    </div>
    <div class="flex gap-2">
        <a href="index.php" 
            class="bg-slate-600 hover:bg-slate-700 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Stok Sekarang</p>
        <p class="text-2xl font-black text-slate-800">
            <?= (float) $bahan['stok_sekarang'] ?> 
            <span class="text-sm font-normal text-slate-400"><?= $bahan['satuan'] ?></span>
        </p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Masuk</p>
        <p class="text-2xl font-black text-emerald-600">
            +<?= (float) $total_masuk ?> 
            <span class="text-sm font-normal text-slate-400"><?= $bahan['satuan'] ?></span>
        </p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Keluar</p>
        <p class="text-2xl font-black text-red-600">
            -<?= (float) $total_keluar ?> 
            <span class="text-sm font-normal text-slate-400"><?= $bahan['satuan'] ?></span>
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="p-5 border-b text-center w-20">No</th>
                    <th class="p-5 border-b">Tanggal & Waktu</th>
                    <th class="p-5 border-b">Jenis Transaksi</th>
                    <th class="p-5 border-b text-center">Jumlah</th>
                    <th class="p-5 border-b">Keterangan</th>
                    <th class="p-5 border-b">Diajukan Oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php
                $no = 1;
                foreach ($riwayat as $row):
                    $transaksi_color = ($row['jenis_transaksi'] == 'Masuk') ? 'text-emerald-600' : 'text-red-600';
                    $transaksi_bg = ($row['jenis_transaksi'] == 'Masuk') ? 'bg-emerald-100' : 'bg-red-100';
                ?>
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-5 text-center text-slate-400 font-mono"><?= $no++ ?></td>
                        <td class="p-5 text-slate-700">
                            <div class="font-bold"><?= date('d M Y', strtotime($row['created_at'])) ?></div>
                            <div class="text-xs opacity-60"><?= date('H:i', strtotime($row['created_at'])) ?> WIB</div>
                        </td>
                        <td class="p-5">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?= $transaksi_bg ?> <?= $transaksi_color ?>">
                                <?= $row['jenis_transaksi'] ?>
                            </span>
                        </td>
                        <td class="p-5 text-center font-mono font-bold <?= $transaksi_color ?>">
                            <?= $row['jenis_transaksi'] == 'Masuk' ? '+' : '-' ?><?= (float) $row['jumlah'] ?>
                            <span class="text-[10px] text-slate-400"><?= $bahan['satuan'] ?></span>
                        </td>
                        <td class="p-5 text-slate-500 italic text-xs">
                            <?= htmlspecialchars($row['keterangan'] ?: '-') ?>
                        </td>
                        <td class="p-5 text-slate-600 text-xs">
                            <?= htmlspecialchars($row['diajukan_oleh'] ?: '-') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($riwayat)): ?>
    <div class="text-center py-20 bg-white mt-4 rounded-2xl border-2 border-dashed border-slate-200 uppercase tracking-widest text-slate-400 font-bold">
        Belum ada riwayat perubahan stok
    </div>
<?php endif; ?>

<?php include '../../includes/footer.php'; ?>
