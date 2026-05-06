<?php
require '../../config/db.php';

// 1. Judul halaman (Akan ditangkap oleh header.php)
$page_title = "Riwayat Distribusi - Koperasi MBG";

// 2. Memanggil Header (Di dalam header.php harus sudah ada include sidebar.php)
include '../../includes/header.php';

// 3. Logika Pengambilan Data
$query = "SELECT d.*, b.nama_bahan, b.satuan, u.nama_dapur 
          FROM distribusi d
          JOIN bahan_baku b ON d.id_bahan = b.id
          JOIN unit_dapur u ON d.id_dapur = u.id
          ORDER BY d.tgl_distribusi DESC";
$stmt = $db->query($query);
$distribusi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik ringkas
$today = date('Y-m-d');
$total_hari_ini = $db->query("SELECT SUM(jumlah_keluar) FROM distribusi WHERE DATE(tgl_distribusi) = '$today'")->fetchColumn() ?? 0;
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Riwayat Distribusi</h2>
        <p class="text-slate-300 pt-3">Daftar pengiriman bahan baku ke unit-unit dapur MBG.</p>
    </div>
    <div class="flex gap-2">
        <a href="../bahan/stok_keluar.php"
            class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <span class="mr-2">🚚</span> Kirim Bahan Baru
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Distribusi Hari Ini</p>
        <p class="text-2xl font-black text-orange-600">
            <?= (float) $total_hari_ini ?> <span class="text-sm font-normal text-slate-400">Total Unit</span>
        </p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Transaksi</p>
        <p class="text-2xl font-black text-slate-800">
            <?= count($distribusi) ?> <span class="text-sm font-normal text-slate-400">Pengiriman</span>
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="p-5 border-b text-center w-20">No</th>
                    <th class="p-5 border-b">Waktu & Tanggal</th>
                    <th class="p-5 border-b">Nama Bahan</th>
                    <th class="p-5 border-b">Tujuan Dapur</th>
                    <th class="p-5 border-b text-center">Jumlah</th>
                    <th class="p-5 border-b">Keterangan</th>
                    <th class="p-5 border-b text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php
                $no = 1;
                foreach ($distribusi as $row):
                    ?>
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="p-5 text-center text-slate-400 font-mono"><?= $no++ ?></td>
                        <td class="p-5 text-slate-700">
                            <div class="font-bold"><?= date('d M Y', strtotime($row['tgl_distribusi'])) ?></div>
                            <div class="text-xs opacity-60"><?= date('H:i', strtotime($row['tgl_distribusi'])) ?> WIB</div>
                        </td>
                        <td class="p-5">
                            <span class="font-bold text-slate-800"><?= htmlspecialchars($row['nama_bahan']) ?></span>
                        </td>
                        <td class="p-5">
                            <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold uppercase">
                                <?= htmlspecialchars($row['nama_dapur']) ?>
                            </span>
                        </td>
                        <td class="p-5 text-center font-mono font-bold text-orange-600">
                            -<?= (float) $row['jumlah_keluar'] ?>
                            <span class="text-[10px] text-slate-400 uppercase"><?= $row['satuan'] ?></span>
                        </td>
                        <td class="p-5 text-slate-500 italic text-xs">
                            <?= htmlspecialchars($row['keterangan'] ?: '-') ?>
                        </td>
                        <td class="p-5 text-right">
                            <button onclick="cetakNota(<?= $row['id'] ?>)" 
                                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-xs uppercase">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                </svg>
                                Nota
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($distribusi)): ?>
    <div
        class="text-center py-20 bg-white mt-4 rounded-2xl border-2 border-dashed border-slate-200 uppercase tracking-widest text-slate-400 font-bold">
        Belum ada riwayat distribusi
    </div>
<?php endif; ?>

<script>
function cetakNota(id) {
    window.open('nota.php?id=' + id, '_blank', 'width=450,height=600,scrollbars=yes,resizable=yes');
}
</script>

<?php include '../../includes/footer.php'; ?>