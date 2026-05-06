<?php
require '../../config/db.php';
$db = Database::getConnection();

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('ID distribusi tidak ditemukan'); window.close();</script>";
    exit;
}

// Ambil data distribusi
$stmt = $db->prepare("SELECT d.*, b.nama_bahan, b.satuan, u.nama_dapur 
                     FROM distribusi d
                     JOIN bahan_baku b ON d.id_bahan = b.id
                     JOIN unit_dapur u ON d.id_dapur = u.id
                     WHERE d.id = ?");
$stmt->execute([$id]);
$distribusi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$distribusi) {
    echo "<script>alert('Data distribusi tidak ditemukan'); window.close();</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Distribusi #<?= $distribusi['id'] ?></title>
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 20px; }
        }
        
        body {
            font-family: 'Courier New', monospace;
            max-width: 400px;
            margin: 0 auto;
            padding: 20px;
            background: white;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .company {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .info {
            margin-bottom: 20px;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
        }
        
        .items {
            border: 1px solid #333;
            padding: 10px;
            margin-bottom: 20px;
        }
        
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
        }
        
        .total {
            border-top: 1px solid #333;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
        }
        
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 10px;
        }
        
        .signature {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 150px;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            margin-bottom: 5px;
            height: 40px;
        }
        
        .signature-title {
            font-size: 10px;
        }
        
        @media print {
            body { margin: 0; padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">KOPERASI MBG</div>
        <div class="title">NOTA DISTRIBUSI</div>
        <div class="title">No. #<?= str_pad($distribusi['id'], 6, '0', STR_PAD_LEFT) ?></div>
    </div>
    
    <div class="info">
        <div class="info-row">
            <span>Tanggal:</span>
            <span><?= date('d/m/Y', strtotime($distribusi['tgl_distribusi'])) ?></span>
        </div>
        <div class="info-row">
            <span>Waktu:</span>
            <span><?= date('H:i', strtotime($distribusi['tgl_distribusi'])) ?> WIB</span>
        </div>
        <div class="info-row">
            <span>Tujuan:</span>
            <span><?= htmlspecialchars($distribusi['nama_dapur']) ?></span>
        </div>
    </div>
    
    <div class="items">
        <div class="item-row">
            <span><?= htmlspecialchars($distribusi['nama_bahan']) ?></span>
            <span><?= number_format($distribusi['jumlah_keluar'], 0, ',', '.') ?> <?= $distribusi['satuan'] ?></span>
        </div>
        
        <?php if ($distribusi['keterangan']): ?>
        <div class="item-row" style="font-size: 10px; font-style: italic;">
            <span>Keterangan:</span>
            <span><?= htmlspecialchars($distribusi['keterangan']) ?></span>
        </div>
        <?php endif; ?>
        
        <div class="total">
            <div class="item-row">
                <span>TOTAL:</span>
                <span><?= number_format($distribusi['jumlah_keluar'], 0, ',', '.') ?> <?= $distribusi['satuan'] ?></span>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <div>Terima kasih atas kerjasamanya</div>
        <div>Barang yang sudah diterima tidak dapat dikembalikan</div>
    </div>
    
    <div class="signature">
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-title">Pengirim</div>
        </div>
        <div class="signature-box">
            <div class="signature-line"></div>
            <div class="signature-title">Penerima</div>
        </div>
    </div>
    
    <div class="no-print" style="margin-top: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Cetak Nota
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6c757d; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>
</body>
</html>
