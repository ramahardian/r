<?php
require 'config/db.php';
$db = Database::getConnection();

try {
    // Tambah kolom kapasitas
    $db->exec("ALTER TABLE unit_dapur ADD COLUMN kapasitas INT DEFAULT 0 AFTER lokasi");
    echo "Kolom kapasitas berhasil ditambahkan<br>";
    
    // Tambah kolom status
    $db->exec("ALTER TABLE unit_dapur ADD COLUMN status ENUM('Aktif', 'Nonaktif') DEFAULT 'Aktif' AFTER kapasitas");
    echo "Kolom status berhasil ditambahkan<br>";
    
    // Update data existing
    $db->exec("UPDATE unit_dapur SET kapasitas = 10 WHERE kapasitas = 0");
    echo "Data existing berhasil diupdate<br>";
    
    echo "<br><strong>Semua kolom berhasil ditambahkan!</strong>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
