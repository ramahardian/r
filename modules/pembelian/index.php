<?php
require '../../config/db.php';
$db = Database::getConnection();

$page_title = "Permintaan Pembelian - Koperasi MBG";
include '../../includes/header.php';

// Ambil data permintaan pembelian dengan pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$query = "SELECT pp.*, bb.nama_bahan, bb.satuan, s.nama_supplier, 
          u1.nama_lengkap as pengaju, u2.nama_lengkap as penyetuju
          FROM permintaan_pembelian pp
          LEFT JOIN bahan_baku bb ON pp.id_bahan = bb.id
          LEFT JOIN suppliers s ON pp.id_supplier = s.id
          LEFT JOIN users u1 ON pp.diajukan_oleh = u1.id
          LEFT JOIN users u2 ON pp.disetujui_oleh = u2.id
          ORDER BY pp.created_at DESC
          LIMIT $limit OFFSET $offset";

// Ambil total untuk pagination
$count_query = "SELECT COUNT(*) FROM permintaan_pembelian";
$count_stmt = $db->query($count_query);
$total_records = $count_stmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

$stmt = $db->query($query);
$permintaan = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Ambil total untuk pagination pesanan
$count_query_pesanan = "SELECT COUNT(*) FROM pesanan_dapur";
$count_stmt_pesanan = $db->query($count_query_pesanan);
$total_records_pesanan = $count_stmt_pesanan->fetchColumn();
$total_pages_pesanan = ceil($total_records_pesanan / $limit);

// Ambil data pesanan dapur dengan pagination
$page_pesanan = isset($_GET['page_pesanan']) ? (int)$_GET['page_pesanan'] : 1;
$offset_pesanan = ($page_pesanan - 1) * $limit;

$query_pesanan = "SELECT pd.*, ud.nama_dapur,
                 COUNT(pdd.id) as total_items
                 FROM pesanan_dapur pd
                 LEFT JOIN unit_dapur ud ON pd.id_unit_dapur = ud.id
                 LEFT JOIN pesanan_detail pdd ON pd.id = pdd.id_pesanan
                 GROUP BY pd.id
                 ORDER BY pd.created_at DESC
                 LIMIT $limit OFFSET $offset_pesanan";

$stmt_pesanan = $db->query($query_pesanan);
$pesanan_dapur = $stmt_pesanan->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik
$pending = count(array_filter($permintaan, fn($p) => $p['status'] == 'Pending'));
$disetujui = count(array_filter($permintaan, fn($p) => $p['status'] == 'Disetujui'));
$dibeli = count(array_filter($permintaan, fn($p) => $p['status'] == 'Dibeli'));
$ditolak = count(array_filter($permintaan, fn($p) => $p['status'] == 'Ditolak'));

// Hitung statistik pesanan dapur
$pesanan_pending = count(array_filter($pesanan_dapur, fn($p) => $p['status'] == 'Pending'));
$pesanan_proses = count(array_filter($pesanan_dapur, fn($p) => $p['status'] == 'Proses'));
$pesanan_selesai = count(array_filter($pesanan_dapur, fn($p) => $p['status'] == 'Selesai'));
$pesanan_batal = count(array_filter($pesanan_dapur, fn($p) => $p['status'] == 'Dibatalkan'));
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Permintaan Pembelian</h2>
        <p class="text-slate-500">Daftar pengajuan pembelian bahan baku dari unit dapur MBG.</p>
    </div>
    <div class="flex gap-2">
        <a href="tambah.php"
            class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <span class="mr-2">＋</span> Ajukan Permintaan Dapur
        </a>
    </div>
</div>

<!-- Tab Navigation -->
<div class="border-b border-slate-200 mb-6">
    <nav class="-mb-px flex space-x-8">
        <button onclick="showTab('permintaan')" id="tab-permintaan" 
            class="tab-btn py-2 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600">
            Permintaan Bahan (<?= count($permintaan) ?>)
        </button>
        <button onclick="showTab('pesanan')" id="tab-pesanan"
            class="tab-btn py-2 px-1 border-b-2 border-transparent font-medium text-sm text-slate-500 hover:text-slate-700 hover:border-slate-300">
            Pesanan Dapur (<?= count($pesanan_dapur) ?>)
        </button>
    </nav>
</div>

<!-- Tab Permintaan Bahan -->
<div id="content-permintaan" class="tab-content">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending</p>
            <p class="text-2xl font-black text-amber-600"><?= $pending ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Disetujui</p>
            <p class="text-2xl font-black text-emerald-600"><?= $disetujui ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dibeli</p>
            <p class="text-2xl font-black text-indigo-600"><?= $dibeli ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Ditolak</p>
            <p class="text-2xl font-black text-red-500"><?= $ditolak ?></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                        <th class="p-5 border-b">Bahan Baku</th>
                        <th class="p-5 border-b">Supplier</th>
                        <th class="p-5 border-b">Jumlah</th>
                        <th class="p-5 border-b">Estimasi Biaya</th>
                        <th class="p-5 border-b">Status</th>
                        <th class="p-5 border-b">Diajukan</th>
                        <th class="p-5 border-b text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php foreach ($permintaan as $row): ?>
                        <?php
                        $statusColors = [
                            'Pending' => 'bg-amber-100 text-amber-700',
                            'Disetujui' => 'bg-emerald-100 text-emerald-700',
                            'Dibeli' => 'bg-indigo-100 text-indigo-700',
                            'Ditolak' => 'bg-red-100 text-red-700'
                        ];
                        ?>
                        <tr class="hover:bg-slate-50/80 transition group">
                            <td class="p-5">
                                <div class="font-bold text-slate-700"><?= htmlspecialchars($row['nama_bahan']) ?></div>
                                <div class="text-[10px] text-slate-400">ID: REQ-<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?></div>
                            </td>
                            <td class="p-5 text-slate-600">
                                <?= htmlspecialchars($row['nama_supplier'] ?: '-') ?>
                            </td>
                            <td class="p-5 text-slate-600">
                                <span class="font-semibold"><?= number_format($row['jumlah'], 0, ',', '.') ?></span>
                                <span class="text-slate-400"><?= htmlspecialchars($row['satuan']) ?></span>
                            </td>
                            <td class="p-5 font-semibold text-slate-700">
                                Rp <?= number_format($row['total_estimasi'], 0, ',', '.') ?>
                            </td>
                            <td class="p-5">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $statusColors[$row['status']] ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td class="p-5 text-slate-500 text-xs">
                                <?= htmlspecialchars($row['pengaju'] ?: '-') ?>
                                <div class="text-slate-400"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
                            </td>
                            <td class="p-5 text-right space-x-2">
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <a href="proses.php?action=setuju&id=<?= $row['id'] ?>"
                                        class="inline-flex items-center text-emerald-600 hover:text-emerald-800 font-bold text-xs uppercase">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Setujui
                                    </a>
                                    <a href="proses.php?action=tolak&id=<?= $row['id'] ?>"
                                        class="inline-flex items-center text-red-500 hover:text-red-700 font-bold text-xs uppercase">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Tolak
                                    </a>
                                <?php elseif ($row['status'] == 'Disetujui'): ?>
                                    <a href="proses.php?action=beli&id=<?= $row['id'] ?>"
                                        class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold text-xs uppercase">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h18M9 9l3 3m0 0l-3-3m3 3v12m-3-3h6"></path>
                                        </svg>
                                        Proses Beli
                                    </a>
                                <?php endif; ?>
                                <button onclick="confirmDelete(<?= $row['id'] ?>)"
                                    class="inline-flex items-center text-slate-300 hover:text-red-500 font-bold text-xs uppercase">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m1.586-1.858L19 7m-5 4v6a2 2 0 002 2h8a2 2 0 002-2V9a2 2 0 00-2-2H9a2 2 0 00-2 2h6a2 2 0 002 2v6a2 2 0 002 2h8a2 2 0 002-2V9a2 2 0 00-2-2H9z"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (empty($permintaan)): ?>
        <div class="text-center py-20 bg-white mt-4 rounded-2xl border-2 border-dashed border-slate-200 uppercase tracking-widest text-slate-400 font-bold">
            Belum ada permintaan pembelian
        </div>
    <?php endif; ?>

    <!-- Pagination untuk Tab Permintaan Bahan -->
    <div class="flex justify-between items-center mt-6">
        <div class="text-sm text-slate-600">
            Menampilkan <?= count($permintaan) ?> dari <?= $total_records ?> data
        </div>
        <div class="flex space-x-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>#permintaan" 
                   class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Sebelumnya
                </a>
            <?php endif; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="?page=<?= $page + 1 ?>#permintaan" 
                   class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 flex items-center">
                    Selanjutnya
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Tab Pesanan Dapur -->
<div id="content-pesanan" class="tab-content hidden">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending</p>
            <p class="text-2xl font-black text-amber-600"><?= $pesanan_pending ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Proses</p>
            <p class="text-2xl font-black text-blue-600"><?= $pesanan_proses ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Selesai</p>
            <p class="text-2xl font-black text-emerald-600"><?= $pesanan_selesai ?></p>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dibatalkan</p>
            <p class="text-2xl font-black text-red-500"><?= $pesanan_batal ?></p>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                        <th class="p-5 border-b">Kode Pesanan</th>
                        <th class="p-5 border-b">Unit Dapur</th>
                        <th class="p-5 border-b">Supplier</th>
                        <th class="p-5 border-b">Tanggal</th>
                        <th class="p-5 border-b">Total Harga</th>
                        <th class="p-5 border-b">Items</th>
                        <th class="p-5 border-b">Status</th>
                        <th class="p-5 border-b text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php foreach ($pesanan_dapur as $row): ?>
                        <?php
                        $statusColors = [
                            'Pending' => 'bg-amber-100 text-amber-700',
                            'Proses' => 'bg-blue-100 text-blue-700',
                            'Selesai' => 'bg-emerald-100 text-emerald-700',
                            'Dibatalkan' => 'bg-red-100 text-red-700'
                        ];
                        ?>
                        <tr class="hover:bg-slate-50/80 transition group">
                            <td class="p-5">
                                <div class="font-bold text-slate-700"><?= htmlspecialchars($row['kode_pesanan']) ?></div>
                                <div class="text-[10px] text-slate-400">ID: #<?= $row['id'] ?></div>
                            </td>
                            <td class="p-5 text-slate-600">
                                <?= htmlspecialchars($row['nama_dapur'] ?: '-') ?>
                            </td>
                            <td class="p-5 text-slate-600">
                                <?= htmlspecialchars($row['supplier_name'] ?: '-') ?>
                                <?php if ($row['supplier_phone']): ?>
                                    <div class="text-xs text-slate-400"><?= htmlspecialchars($row['supplier_phone']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="p-5 text-slate-600">
                                <?= date('d/m/Y', strtotime($row['tanggal_pesanan'])) ?>
                            </td>
                            <td class="p-5 font-semibold text-slate-700">
                                Rp <?= number_format($row['total_harga'], 0, ',', '.') ?>
                            </td>
                            <td class="p-5">
                                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-xs font-bold">
                                    <?= $row['total_items'] ?> item
                                </span>
                            </td>
                            <td class="p-5">
                                <span class="px-3 py-1 rounded-full text-xs font-bold <?= $statusColors[$row['status']] ?>">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td class="p-5 text-right space-x-2">
                                <a href="detail_pesanan.php?id=<?= $row['id'] ?>" 
                                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-xs uppercase mr-2">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                    
                                </a>
                                <?php if ($row['status'] == 'Pending'): ?>
                                    <button onclick="prosesPesanan(<?= $row['id'] ?>)"
                                        class="inline-flex items-center text-emerald-600 hover:text-emerald-800 font-bold text-xs uppercase mr-2">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                        
                                    </button>
                                <?php elseif ($row['status'] == 'Proses'): ?>
                                    <button onclick="selesaiPesanan(<?= $row['id'] ?>)"
                                        class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-bold text-xs uppercase mr-2">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Selesai
                                    </button>
                                <?php endif; ?>
                                <button onclick="confirmDeletePesanan(<?= $row['id'] ?>)"
                                    class="inline-flex items-center text-slate-300 hover:text-red-500 font-bold text-xs uppercase">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m1.586-1.858L19 7m-5 4v6a2 2 0 002 2h8a2 2 0 002-2V9a2 2 0 00-2-2H9a2 2 0 00-2 2h6a2 2 0 002 2v6a2 2 0 002 2h8a2 2 0 002-2V9a2 2 0 00-2-2H9z"></path>
                                    </svg>
                                    
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (empty($pesanan_dapur)): ?>
        <div class="text-center py-20 bg-white mt-4 rounded-2xl border-2 border-dashed border-slate-200 uppercase tracking-widest text-slate-400 font-bold">
            Belum ada pesanan dapur
        </div>
    <?php endif; ?>

    <!-- Pagination untuk Tab Pesanan Dapur -->
    <div class="flex justify-between items-center mt-6">
        <div class="text-sm text-slate-600">
            Menampilkan <?= count($pesanan_dapur) ?> dari <?= $total_records_pesanan ?> data
        </div>
        <div class="flex space-x-2">
            <?php if ($page_pesanan > 1): ?>
                <a href="?page_pesanan=<?= $page_pesanan - 1 ?>#pesanan" 
                   class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Sebelumnya
                </a>
            <?php endif; ?>
            
            <?php if ($page_pesanan < $total_pages_pesanan): ?>
                <a href="?page_pesanan=<?= $page_pesanan + 1 ?>#pesanan" 
                   class="px-4 py-2 bg-white border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 flex items-center">
                    Selanjutnya
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Permintaan pembelian akan dihapus dan tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                deleteRequest(id);
            }
        });
    }

    function confirmDeletePesanan(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: 'Pesanan dapur akan dihapus dan tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                deletePesanan(id);
            }
        });
    }

    function prosesPesanan(id) {
        Swal.fire({
            title: 'Memproses...',
            text: 'Sedang memproses pesanan',
            icon: 'info',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('proses_pesanan.php?action=proses&id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message || 'Pesanan diproses'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Gagal memproses pesanan'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan: ' + error.message
                });
            });
    }

    function selesaiPesanan(id) {
        Swal.fire({
            title: 'Menyelesaikan...',
            text: 'Sedang menyelesaikan pesanan',
            icon: 'info',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('proses_pesanan.php?action=selesai&id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message || 'Pesanan ditandai selesai'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Gagal menyelesaikan pesanan'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan: ' + error.message
                });
            });
    }

    function deleteRequest(id) {
        Swal.fire({
            title: 'Menghapus...',
            text: 'Sedang memproses permintaan',
            icon: 'info',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('../api/proses_api.php?action=delete&id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message || 'Permintaan berhasil dihapus'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Gagal menghapus permintaan'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan: ' + error.message
                });
            });
    }

    function deletePesanan(id) {
        Swal.fire({
            title: 'Menghapus...',
            text: 'Sedang memproses pesanan',
            icon: 'info',
            showConfirmButton: false,
            allowOutsideClick: false
        });

        fetch('proses_pesanan.php?action=delete&id=' + id)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: data.message || 'Pesanan berhasil dihapus'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Gagal menghapus pesanan'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan: ' + error.message
                });
            });
    }

    function showTab(tabName) {
        // Update URL hash without page reload
        window.history.pushState(null, null, '#' + tabName);
        
        // Hide all content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.add('hidden');
        });
        
        // Remove active state from all tabs
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('border-blue-500', 'text-blue-600');
            btn.classList.add('border-transparent', 'text-slate-500');
        });
        
        // Show selected content
        document.getElementById('content-' + tabName).classList.remove('hidden');
        
        // Add active state to selected tab
        const activeTab = document.getElementById('tab-' + tabName);
        activeTab.classList.remove('border-transparent', 'text-slate-500');
        activeTab.classList.add('border-blue-500', 'text-blue-600');
    }

    // Check URL hash on page load
    document.addEventListener('DOMContentLoaded', function() {
        const hash = window.location.hash.substring(1);
        if (hash === 'pesanan') {
            showTab('pesanan');
        } else {
            showTab('permintaan');
        }
    });

    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        const hash = window.location.hash.substring(1);
        if (hash === 'pesanan') {
            showTab('pesanan');
        } else {
            showTab('permintaan');
        }
    });
</script>

<?php include '../../includes/footer.php'; ?>
