<?php
require '../../config/db.php';
$db = Database::getConnection();

// Judul halaman untuk tab browser
$page_title = "Data Supplier - Koperasi MBG";
include '../../includes/header.php';

// Ambil data semua supplier
$query = "SELECT * FROM suppliers ORDER BY nama_supplier ASC";
$stmt = $db->query($query);
$suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800">Mitra Supplier</h2>
        <p class="text-slate-500">Manajemen data vendor dan penyedia komoditas pangan.</p>
    </div>
    <div class="flex gap-2">
        <a href="tambah.php"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl font-semibold transition flex items-center shadow-md">
            <span class="mr-2">＋</span> Tambah Mitra
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Mitra</p>
        <p class="text-2xl font-black text-slate-800">
            <?= count($suppliers) ?> <span class="text-sm font-normal text-slate-400">Vendor</span>
        </p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider">
                    <th class="p-5 border-b">Nama Perusahaan / Perorangan</th>
                    <th class="p-5 border-b">Kontak Person</th>
                    <th class="p-5 border-b">Telepon</th>
                    <th class="p-5 border-b">Rekening Bank</th>
                    <th class="p-5 border-b">Alamat</th>
                    <th class="p-5 border-b text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                <?php foreach ($suppliers as $row): ?>
                    <tr class="hover:bg-slate-50/80 transition group">
                        <td class="p-5">
                            <div class="font-bold text-slate-700">
                                <?= htmlspecialchars($row['nama_supplier']) ?>
                            </div>
                            <div class="text-[10px] text-indigo-500 font-bold uppercase">ID: SUP-
                                <?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?>
                            </div>
                        </td>
                        <td class="p-5 text-slate-600">
                            <?= htmlspecialchars($row['kontak_person'] ?: '-') ?>
                        </td>
                        <td class="p-5 font-mono text-slate-600">
                            <?= htmlspecialchars($row['telepon']) ?>
                        </td>
                        <td class="p-5 text-slate-600">
                            <?php if ($row['nama_bank'] && $row['no_rekening']): ?>
                                <div class="font-semibold text-slate-700"><?= htmlspecialchars($row['nama_bank']) ?></div>
                                <div class="text-xs font-mono"><?= htmlspecialchars($row['no_rekening']) ?></div>
                            <?php else: ?>
                                <span class="text-slate-400">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-5 text-slate-500 max-w-xs truncate">
                            <?= htmlspecialchars($row['alamat']) ?>
                        </td>
                        <td class="p-5 text-right space-x-2">
                            <a href="edit.php?id=<?= $row['id'] ?>"
                                class="text-slate-400 hover:text-indigo-600 font-bold text-xs uppercase tracking-tighter">Edit</a>
                            <button onclick="confirmDelete(<?= $row['id'] ?>)"
                                class="text-slate-300 hover:text-red-500 font-bold text-xs uppercase tracking-tighter">Hapus</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (empty($suppliers)): ?>
    <div
        class="text-center py-20 bg-white mt-4 rounded-2xl border-2 border-dashed border-slate-200 uppercase tracking-widest text-slate-400 font-bold">
        Belum ada data supplier
    </div>
<?php endif; ?>

<script>
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus mitra ini? Data yang terikat mungkin akan terdampak.')) {
            window.location.href = 'proses.php?action=delete&id=' + id;
        }
    }
</script>

<?php include '../../includes/footer.php'; ?>