<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require '../../config/db.php';
$db = Database::getConnection();

$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode([
        'success' => false,
        'message' => 'ID pesanan tidak ditemukan'
    ]);
    exit;
}

try {
    if ($action === 'delete') {
        // Hapus pesanan dan semua detailnya
        $db->beginTransaction();
        
        // Hapus detail items dulu (foreign key cascade)
        $stmt = $db->prepare("DELETE FROM pesanan_detail WHERE id_pesanan = ?");
        $stmt->execute([$id]);
        
        // Hapus header
        $stmt = $db->prepare("DELETE FROM pesanan_dapur WHERE id = ?");
        $stmt->execute([$id]);
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Pesanan berhasil dihapus'
        ]);
        
    } elseif ($action === 'proses') {
        // Update status ke 'Proses'
        $stmt = $db->prepare("UPDATE pesanan_dapur SET status = 'Proses' WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Pesanan diproses'
        ]);
        
    } elseif ($action === 'selesai') {
        // Update status ke 'Selesai'
        $stmt = $db->prepare("UPDATE pesanan_dapur SET status = 'Selesai' WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Pesanan ditandai selesai'
        ]);
        
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Action tidak dikenal'
        ]);
    }
    
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    
    // Clear any output buffers
    if (ob_get_level()) {
        ob_clean();
    }
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>
