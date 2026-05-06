<?php
require 'config/db.php';
include 'includes/header.php'; // Sidebar sudah otomatis terpanggil di sini

// 1. Ambil Data Ringkasan (Statistics)
$total_bahan = $db->query("SELECT COUNT(*) FROM bahan_baku")->fetchColumn();
$stok_kritis = $db->query("SELECT COUNT(*) FROM bahan_baku WHERE stok_sekarang <= stok_minimal")->fetchColumn();
$distribusi_hari_ini = $db->query("SELECT SUM(jumlah_keluar) FROM distribusi WHERE DATE(tgl_distribusi) = CURDATE()")->fetchColumn() ?? 0;

// 2. Ambil Data untuk Grafik (7 Hari Terakhir)
$grafik_query = $db->query("
    SELECT DATE(tgl_distribusi) as tanggal, SUM(jumlah_keluar) as total 
    FROM distribusi 
    GROUP BY DATE(tgl_distribusi) 
    ORDER BY tanggal DESC LIMIT 7
")->fetchAll();

$label_grafik = [];
$data_grafik = [];
foreach (array_reverse($grafik_query) as $g) {
    $label_grafik[] = date('d M', strtotime($g['tanggal']));
    $data_grafik[] = $g['total'];
}
?>

<div class="space-y-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
        <div>
            <h1 class="text-3xl font-black text-slate-800">Panel Kontrol Koperasi</h1>
            <p class="text-slate-500">Monitor logistik Makan Bergizi Gratis (MBG) hari ini.</p>
        </div>
        <div class="mt-4 md:mt-0 text-sm font-bold text-emerald-600 bg-emerald-50 px-4 py-2 rounded-xl">
            📅
            <?= date('l, d F Y') ?>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-100 p-3 rounded-2xl text-blue-600 text-xl">📦</div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Database</span>
            </div>
            <p class="text-3xl font-black text-slate-800">
                <?= $total_bahan ?>
            </p>
            <p class="text-sm text-slate-500 font-medium">Jenis Bahan Baku</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-red-100 p-3 rounded-2xl text-red-600 text-xl">⚠️</div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Peringatan</span>
            </div>
            <p class="text-3xl font-black text-red-600">
                <?= $stok_kritis ?>
            </p>
            <p class="text-sm text-slate-500 font-medium">Bahan Stok Kritis</p>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-emerald-100 p-3 rounded-2xl text-emerald-600 text-xl">🚚</div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Logistik</span>
            </div>
            <p class="text-3xl font-black text-emerald-600">
                <?= number_format($distribusi_hari_ini, 1) ?>
            </p>
            <p class="text-sm text-slate-500 font-medium">Kg Terdistribusi Hari Ini</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Tren Pengeluaran Stok (7 Hari)</h3>
            <canvas id="distribusiChart" height="200"></canvas>
        </div>

        <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Distribusi Terakhir</h3>
            <div class="space-y-4">
                <?php
                $recent = $db->query("SELECT d.*, b.nama_bahan, u.nama_dapur 
                                      FROM distribusi d 
                                      JOIN bahan_baku b ON d.id_bahan = b.id 
                                      JOIN unit_dapur u ON d.id_dapur = u.id 
                                      ORDER BY d.tgl_distribusi DESC LIMIT 5")->fetchAll();
                foreach ($recent as $r):
                    ?>
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl">
                        <div class="flex items-center space-x-4">
                            <div
                                class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center font-bold text-emerald-600 italic">
                                <?= substr($r['nama_bahan'], 0, 1) ?>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">
                                    <?= $r['nama_bahan'] ?>
                                </p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">
                                    <?= $r['nama_dapur'] ?>
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-slate-700">-
                                <?= (float) $r['jumlah_keluar'] ?>
                            </p>
                            <p class="text-[10px] text-slate-400 italic">
                                <?= date('H:i', strtotime($r['tgl_distribusi'])) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('distribusiChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($label_grafik) ?>,
            datasets: [{
                label: 'Total Kg',
                data: <?= json_encode($data_grafik) ?>,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.4,
                borderWidth: 4,
                pointRadius: 5,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#10b981',
                pointBorderWidth: 3
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<?php include 'includes/footer.php'; ?>