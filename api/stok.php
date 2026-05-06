<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://mealify.id');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle OPTIONS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require '../config/db.php';
$db = Database::getConnection();

$method = $_SERVER['REQUEST_METHOD'];

try {
    /* ===========================================================
       GET: Ambil data stok (masuk/keluar)
       =========================================================== */
    if ($method === 'GET') {
        $type = $_GET['type'] ?? 'all';
        
        if ($type === 'masuk') {
            // Ambil riwayat stok masuk
            $query = "SELECT sm.*, bb.nama_bahan, bb.satuan, s.nama_supplier 
                     FROM stok_masuk sm
                     LEFT JOIN bahan_baku bb ON sm.id_bahan = bb.id
                     LEFT JOIN suppliers s ON sm.id_supplier = s.id
                     ORDER BY sm.tgl_masuk DESC";
            
            $stmt = $db->query($query);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                "status" => "success",
                "type" => "stok_masuk",
                "data" => $results
            ]);
        }
        elseif ($type === 'keluar') {
            // Ambil riwayat stok keluar (distribusi)
            $query = "SELECT d.*, bb.nama_bahan, bb.satuan, u.nama_dapur 
                     FROM distribusi d
                     LEFT JOIN bahan_baku bb ON d.id_bahan = bb.id
                     LEFT JOIN unit_dapur u ON d.id_dapur = u.id
                     ORDER BY d.tgl_distribusi DESC";
            
            $stmt = $db->query($query);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                "status" => "success",
                "type" => "stok_keluar",
                "data" => $results
            ]);
        }
        else {
            // Ambil stok saat ini semua bahan
            $query = "SELECT id, nama_bahan, kategori, satuan, 
                     stok_sekarang, stok_minimal, harga_estimasi, updated_at
                     FROM bahan_baku 
                     ORDER BY nama_bahan ASC";
            
            $stmt = $db->query($query);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Tambahkan status kritis
            foreach ($results as &$row) {
                $row['status_kritis'] = $row['stok_sekarang'] <= $row['stok_minimal'];
            }
            
            echo json_encode([
                "status" => "success",
                "type" => "stok_saat_ini",
                "data" => $results
            ]);
        }
    }

    /* ===========================================================
       POST: Tambah stok masuk
       =========================================================== */
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $input = $_POST;
        }

        // Validasi required fields
        $required = ['id_bahan', 'jumlah', 'harga_satuan'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }

        $db->beginTransaction();

        $jumlah = (float) $input['jumlah'];
        $harga_satuan = (float) $input['harga_satuan'];
        $total = $jumlah * $harga_satuan;

        // Catat di riwayat masuk
        $stmt = $db->prepare("INSERT INTO stok_masuk 
            (id_bahan, id_supplier, jumlah, harga_satuan, total_bayar) 
            VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $input['id_bahan'],
            $input['id_supplier'] ?? null,
            $jumlah,
            $harga_satuan,
            $total
        ]);

        // Update stok utama & harga terbaru
        $update = $db->prepare("UPDATE bahan_baku 
            SET stok_sekarang = stok_sekarang + ?, harga_estimasi = ? 
            WHERE id = ?");
        $update->execute([$jumlah, $harga_satuan, $input['id_bahan']]);

        $db->commit();

        echo json_encode([
            "status" => "success",
            "message" => "Stok masuk berhasil dicatat",
            "data" => [
                "total_bayar" => $total,
                "created_at" => date('Y-m-d H:i:s')
            ]
        ]);
    }

} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
