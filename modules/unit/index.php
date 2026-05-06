<?php
require '../../config/db.php';
$db = Database::getConnection();

$page_title = "Unit Dapur - Koperasi MBG";
include '../../includes/header.php';

// Ambil data unit dapur
$query = "SELECT * FROM unit_dapur ORDER BY nama_dapur ASC";
$stmt = $db->query($query);
$unit_dapur = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Hitung statistik
$total_unit = count($unit_dapur);
$unit_aktif = count(array_filter($unit_dapur, fn($u) => $u['status'] == 'Aktif'));
$unit_nonaktif = count(array_filter($unit_dapur, fn($u) => $u['status'] == 'Nonaktif'));
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Unit Dapur</h2>
        <p class="text-slate-500">Manajemen unit dapur MBG.</p>
    </div>
    <div class="flex gap-2">
        <a href="tambah.php"
            class="bg-amber-600 hover:bg-amber-700 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <span class="mr-2">＋</span> Tambah Unit Dapur
        </a>
    </div>
</div>

<!-- Statistik Cards -->
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Unit</p>
        <p class="text-2xl font-black text-blue-600"><?= $total_unit ?></p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Aktif</p>
        <p class="text-2xl font-black text-emerald-600"><?= $unit_aktif ?></p>
    </div>
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Nonaktif</p>
        <p class="text-2xl font-black text-red-500"><?= $unit_nonaktif ?></p>
    </div>
</div>

<!-- Tabel Unit Dapur -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="p-5 border-b">Nama Unit</th>
                    <th class="p-5 border-b">Lokasi</th>
                    <th class="p-5 border-b">Kapasitas</th>
                    <th class="p-5 border-b">Status</th>
                    <th class="p-5 border-b">Dibuat</th>
                    <th class="p-5 border-b text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php foreach ($unit_dapur as $row): ?>
                    <?php
                    $statusColors = [
                        'Aktif' => 'bg-emerald-100 text-emerald-700',
                        'Nonaktif' => 'bg-red-100 text-red-700'
                    ];
                    ?>
                    <tr class="hover:bg-slate-50/80 transition group">
                        <td class="p-5">
                            <div class="font-bold text-slate-700"><?= htmlspecialchars($row['nama_dapur']) ?></div>
                            <div class="text-[10px] text-slate-400">ID: #<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?></div>
                        </td>
                        <td class="p-5 text-slate-600">
                            <?= htmlspecialchars($row['lokasi'] ?: '-') ?>
                        </td>
                        <td class="p-5 text-slate-600">
                            <span class="font-semibold"><?= number_format($row['kapasitas'], 0, ',', '.') ?></span>
                            <span class="text-slate-400">orang</span>
                        </td>
                        <td class="p-5">
                            <span class="px-3 py-1 rounded-full text-xs font-bold <?= $statusColors[$row['status']] ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td class="p-5 text-slate-500 text-xs">
                            <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                        </td>
                        <td class="p-5 text-right space-x-2">
                            <a href="edit.php?id=<?= $row['id'] ?>" 
                                class="inline-flex items-center text-blue-600 hover:text-blue-800 font-bold text-xs uppercase">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit
                            </a>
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

<?php if (empty($unit_dapur)): ?>
    <div class="text-center py-20 bg-white mt-4 rounded-2xl border-2 border-dashed border-slate-200 uppercase tracking-widest text-slate-400 font-bold">
        Belum ada unit dapur
    </div>
<?php endif; ?>

<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Unit dapur akan dihapus dan tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteUnit(id);
        }
    });
}

function deleteUnit(id) {
    Swal.fire({
        title: 'Menghapus...',
        text: 'Sedang memproses unit dapur',
        icon: 'info',
        showConfirmButton: false,
        allowOutsideClick: false
    });

    fetch('../../api/unit_api.php?action=delete&id=' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: data.message || 'Unit dapur berhasil dihapus'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message || 'Gagal menghapus unit dapur'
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
</script>

<?php include '../../includes/footer.php'; ?>
