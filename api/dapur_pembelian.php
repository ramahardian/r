<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://mealify.id');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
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
       GET: Ambil daftar permintaan pembelian dari dapur
       =========================================================== */
    if ($method === 'GET') {
        $query = "SELECT pp.*, bb.nama_bahan, bb.satuan, s.nama_supplier, 
                 u1.nama_lengkap as pengaju, u2.nama_lengkap as penyetuju
                 FROM permintaan_pembelian pp
                 LEFT JOIN bahan_baku bb ON pp.id_bahan = bb.id
                 LEFT JOIN suppliers s ON pp.id_supplier = s.id
                 LEFT JOIN users u1 ON pp.diajukan_oleh = u1.id
                 LEFT JOIN users u2 ON pp.disetujui_oleh = u2.id
                 ORDER BY pp.created_at DESC";
        
        $stmt = $db->query($query);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "success",
            "last_sync" => date('Y-m-d H:i:s'),
            "data" => $results
        ]);
    }

    /* ===========================================================
       POST: Buat permintaan pembelian baru dari dapur
       =========================================================== */
    elseif ($method === 'POST') {
        // Ambil JSON input
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            // Coba ambil dari POST form
            $input = $_POST;
        }

        // Validasi required fields
        $required = ['id_bahan', 'jumlah', 'harga_estimasi', 'diajukan_oleh'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }

        // Hitung total estimasi
        $jumlah = (float) $input['jumlah'];
        $harga = (float) $input['harga_estimasi'];
        $total = $jumlah * $harga;

        // Insert permintaan
        $stmt = $db->prepare("INSERT INTO permintaan_pembelian 
            (id_bahan, id_supplier, jumlah, harga_estimasi, total_estimasi, catatan, diajukan_oleh) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $input['id_bahan'],
            $input['id_supplier'] ?? null,
            $jumlah,
            $harga,
            $total,
            $input['catatan'] ?? null,
            $input['diajukan_oleh']
        ]);

        $id = $db->lastInsertId();

        echo json_encode([
            "status" => "success",
            "message" => "Permintaan pembelian berhasil dibuat",
            "data" => [
                "id" => $id,
                "total_estimasi" => $total,
                "created_at" => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /* ===========================================================
       PUT: Update status permintaan (setuju/tolak/beli)
       =========================================================== */
    elseif ($method === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['id']) || empty($input['status'])) {
            throw new Exception("ID dan status harus diisi");
        }

        $id = $input['id'];
        $status = $input['status'];
        $disetujui_oleh = $input['disetujui_oleh'] ?? null;

        // Update status
        if ($status === 'Disetujui' || $status === 'Ditolak') {
            $stmt = $db->prepare("UPDATE permintaan_pembelian SET status = ?, disetujui_oleh = ? WHERE id = ?");
            $stmt->execute([$status, $disetujui_oleh, $id]);
        } 
        // Proses pembelian
        elseif ($status === 'Dibeli') {
            $db->beginTransaction();

            // Ambil data permintaan
            $stmt = $db->prepare("SELECT * FROM permintaan_pembelian WHERE id = ?");
            $stmt->execute([$id]);
            $permintaan = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$permintaan) {
                throw new Exception("Permintaan tidak ditemukan");
            }

            // Catat stok masuk
            $stmt = $db->prepare("INSERT INTO stok_masuk (id_bahan, id_supplier, jumlah, harga_satuan, total_bayar) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $permintaan['id_bahan'],
                $permintaan['id_supplier'],
                $permintaan['jumlah'],
                $permintaan['harga_estimasi'],
                $permintaan['total_estimasi']
            ]);

            // Update stok bahan baku
            $stmt = $db->prepare("UPDATE bahan_baku SET stok_sekarang = stok_sekarang + ? WHERE id = ?");
            $stmt->execute([$permintaan['jumlah'], $permintaan['id_bahan']]);

            // Update status permintaan
            $stmt = $db->prepare("UPDATE permintaan_pembelian SET status = 'Dibeli' WHERE id = ?");
            $stmt->execute([$id]);

            $db->commit();
        }

        echo json_encode([
            "status" => "success",
            "message" => "Status permintaan berhasil diupdate",
            "data" => [
                "id" => $id,
                "status" => $status,
                "updated_at" => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /* ===========================================================
       DELETE: Hapus permintaan
       =========================================================== */
    elseif ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            throw new Exception("ID harus diisi");
        }

        $stmt = $db->prepare("DELETE FROM permintaan_pembelian WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode([
            "status" => "success",
            "message" => "Permintaan berhasil dihapus"
        ]);
    }

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
