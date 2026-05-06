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

try {
    if ($action === 'get_pending_requests') {
        // Ambil pesanan dapur dengan status Pending
        $stmt = $db->prepare("
            SELECT pd.id, pd.kode_pesanan, pd.supplier_name, pd.tanggal_pesanan, 
                   ud.nama_dapur, COUNT(pdd.id) as total_items,
                   DATE_FORMAT(pd.created_at, '%Y-%m-%d %H:%i:%s') as created_time
            FROM pesanan_dapur pd
            LEFT JOIN unit_dapur ud ON pd.id_unit_dapur = ud.id
            LEFT JOIN pesanan_detail pdd ON pd.id = pdd.id_pesanan
            WHERE pd.status = 'Pending'
            GROUP BY pd.id, pd.kode_pesanan, pd.supplier_name, pd.tanggal_pesanan, 
                     ud.nama_dapur, pd.created_at
            ORDER BY pd.created_at DESC
        ");
        $stmt->execute();
        $pending_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $pending_requests,
            'count' => count($pending_requests)
        ]);
        
    } elseif ($action === 'get_all_notifications') {
        // Ambil semua notifikasi (bisa dikembangkan untuk jenis notifikasi lain)
        $stmt = $db->prepare("
            SELECT 
                'pesanan' as type,
                pd.id,
                pd.kode_pesanan,
                pd.supplier_name,
                pd.tanggal_pesanan,
                ud.nama_dapur,
                COUNT(pdd.id) as total_items,
                pd.status,
                DATE_FORMAT(pd.created_at, '%Y-%m-%d %H:%i:%s') as created_time,
                CASE 
                    WHEN pd.status = 'Pending' THEN '🛒'
                    WHEN pd.status = 'Proses' THEN '⚙️'
                    WHEN pd.status = 'Selesai' THEN '✅'
                    ELSE '📋'
                END as icon
            FROM pesanan_dapur pd
            LEFT JOIN unit_dapur ud ON pd.id_unit_dapur = ud.id
            LEFT JOIN pesanan_detail pdd ON pd.id = pdd.id_pesanan
            WHERE pd.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY pd.id, pd.kode_pesanan, pd.supplier_name, pd.tanggal_pesanan, 
                     ud.nama_dapur, pd.status, pd.created_at
            ORDER BY pd.created_at DESC
            LIMIT 20
        ");
        $stmt->execute();
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $notifications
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
