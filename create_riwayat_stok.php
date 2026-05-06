<?php
require 'config/db.php';
$db = Database::getConnection();

echo "Membuat tabel riwayat_stok...\n";

try {
    // Buat tabel riwayat_stok
    $sql = "CREATE TABLE IF NOT EXISTS riwayat_stok (
        id INT AUTO_INCREMENT PRIMARY KEY,
        id_bahan INT NOT NULL,
        jenis_transaksi ENUM('Masuk', 'Keluar') NOT NULL,
        jumlah DECIMAL(10,2) NOT NULL,
        keterangan TEXT,
        diajukan_oleh VARCHAR(100),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (id_bahan) REFERENCES bahan_baku(id) ON DELETE CASCADE
    ) ENGINE=InnoDB";
    
    $db->exec($sql);
    echo "✓ Tabel riwayat_stok berhasil dibuat\n";
    
    // Cek apakah ada data di bahan_baku
    $stmt = $db->query("SELECT COUNT(*) FROM bahan_baku");
    $count = $stmt->fetchColumn();
    
    if ($count > 0) {
        echo "✓ Ditemukan {$count} bahan baku\n";
        
        // Insert sample data untuk testing
        $stmt = $db->prepare("INSERT INTO riwayat_stok (id_bahan, jenis_transaksi, jumlah, keterangan, diajukan_oleh) VALUES (?, ?, ?, ?, ?)");
        
        // Sample data untuk bahan pertama (Beras IR64)
        $stmt->execute([1, 'Masuk', 100, 'Stok awal', 'System']);
        $stmt->execute([1, 'Masuk', 400, 'Pembelian dari supplier', 'Admin']);
        $stmt->execute([1, 'Keluar', 50, 'Distribusi ke dapur pusat', 'Gudang']);
        
        // Sample data untuk bahan kedua (Telur Ayam)
        $stmt->execute([2, 'Masuk', 500, 'Pembelian dari peternak', 'Admin']);
        $stmt->execute([2, 'Keluar', 200, 'Distribusi ke dapur barat', 'Gudang']);
        
        echo "✓ Sample data riwayat_stok berhasil ditambahkan\n";
    }
    
    echo "\n=== TABEL BERHASIL DIBUAT ===\n";
    echo "Silakan akses halaman riwayat bahan\n";
    echo "URL: http://localhost/koperasi/modules/bahan/riwayat.php?id=1\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
