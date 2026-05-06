<?php
header('Content-Type: application/json'); // Set output sebagai JSON
header('Access-Control-Allow-Origin: https://mealify.id');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
require '../config/db.php';
$db = Database::getConnection();

// Ambil semua bahan baku beserta harganya
$query = "SELECT id, nama_bahan, kategori, satuan, harga_estimasi, updated_at 
          FROM bahan_baku 
          ORDER BY nama_bahan ASC";

try {
    $stmt = $db->query($query);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Kirim respon sukses
    echo json_encode([
        "status" => "success",
        "last_sync" => date('Y-m-d H:i:s'),
        "data" => $results
    ]);

} catch (PDOException $e) {
    // Kirim respon error jika database bermasalah
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}