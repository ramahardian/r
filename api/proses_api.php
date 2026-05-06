<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require '../config/db.php';
$db = Database::getConnection();

$action = $_GET['action'] ?? null;
$id = $_GET['id'] ?? null;

if (!$id) {
    echo json_encode([
        'success' => false,
        'message' => 'ID tidak ditemukan'
    ]);
    exit;
}

try {
    if ($action === 'delete') {
        // Hapus permintaan pembelian
        $db->beginTransaction();
        
        $stmt = $db->prepare("DELETE FROM permintaan_pembelian WHERE id = ?");
        $stmt->execute([$id]);
        
        $db->commit();
        
        echo json_encode([
            'success' => true,
            'message' => 'Permintaan pembelian berhasil dihapus'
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
