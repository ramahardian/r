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
        // Cek apakah unit dapur digunakan di pesanan_dapur
        $check = $db->prepare("SELECT COUNT(*) FROM pesanan_dapur WHERE id_unit_dapur = ?");
        $check->execute([$id]);
        $usage_count = $check->fetchColumn();
        
        if ($usage_count > 0) {
            echo json_encode([
                'success' => false,
                'message' => "Unit dapur tidak dapat dihapus karena digunakan dalam $usage_count pesanan"
            ]);
            exit;
        }
        
        // Hapus unit dapur
        $stmt = $db->prepare("DELETE FROM unit_dapur WHERE id = ?");
        $stmt->execute([$id]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Unit dapur berhasil dihapus'
        ]);
        
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Action tidak dikenal'
        ]);
    }
    
} catch (Exception $e) {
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
