<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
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
       GET: Ambil data bahan baku dan buah
       =========================================================== */
    if ($method === 'GET') {
        $id = $_GET['id'] ?? null;
        $tipe = $_GET['tipe'] ?? 'all'; // all, bahan, buah
        
        if ($id) {
            // Ambil satu item berdasarkan ID
            $stmt = $db->prepare("SELECT * FROM bahan_baku WHERE id = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$result) {
                throw new Exception("Item tidak ditemukan");
            }
            
            echo json_encode([
                "status" => "success",
                "data" => $result
            ]);
        } else {
            // Ambil semua item dengan filter tipe
            $query = "SELECT id, nama_bahan, kategori, satuan, harga_estimasi, 
                     stok_sekarang, stok_minimal, tipe, kondisi_simpan, 
                     estimasi_kadaluarsa, created_at, updated_at 
                     FROM bahan_baku";
            
            $params = [];
            if ($tipe !== 'all') {
                $query .= " WHERE tipe = ?";
                $params[] = $tipe;
            }
            
            $query .= " ORDER BY tipe ASC, nama_bahan ASC";
            
            $stmt = $db->prepare($query);
            $stmt->execute($params);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Group by tipe
            $grouped = [];
            foreach ($results as $item) {
                $grouped[$item['tipe']][] = $item;
            }

            echo json_encode([
                "status" => "success",
                "last_sync" => date('Y-m-d H:i:s'),
                "summary" => [
                    "total_items" => count($results),
                    "bahan_count" => count($grouped['bahan'] ?? []),
                    "buah_count" => count($grouped['buah'] ?? [])
                ],
                "data" => $results,
                "grouped" => $grouped
            ]);
        }
    }

    /* ===========================================================
       POST: Tambah bahan baku atau buah baru
       =========================================================== */
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $input = $_POST;
        }

        // Debug: Log input yang diterima
        error_log("API Input: " . json_encode($input));

        // Validasi required fields
        $required = ['nama_bahan', 'kategori', 'satuan', 'harga_estimasi', 'tipe'];
        foreach ($required as $field) {
            if (!isset($input[$field]) || trim($input[$field] ?? '') === '') {
                error_log("Validation failed for field: $field");
                throw new Exception("Field '$field' is required and cannot be empty");
            }
        }

        // Validasi tipe
        if (!in_array($input['tipe'], ['bahan', 'buah'])) {
            throw new Exception("Tipe harus 'bahan' atau 'buah'");
        }

        // Clean input
        $nama_bahan = trim($input['nama_bahan']);
        $kategori = trim($input['kategori']);
        $satuan = trim($input['satuan']);
        $harga_estimasi = (float) $input['harga_estimasi'];
        $stok_minimal = isset($input['stok_minimal']) ? (int) $input['stok_minimal'] : 0;

        // Final validation
        if (empty($nama_bahan)) {
            throw new Exception("Nama bahan tidak boleh kosong");
        }

        $stmt = $db->prepare("INSERT INTO bahan_baku 
            (nama_bahan, kategori, satuan, harga_estimasi, stok_minimal, stok_sekarang, 
             tipe, kondisi_simpan, estimasi_kadaluarsa, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?, NOW(), NOW())");
        
        $params = [
            $nama_bahan,
            $kategori,
            $satuan,
            $harga_estimasi,
            $stok_minimal,
            $input['tipe'],
            $input['kondisi_simpan'] ?? null,
            $input['estimasi_kadaluarsa'] ?? null
        ];

        error_log("SQL Params: " . json_encode($params));

        if ($stmt->execute($params)) {
            $id = $db->lastInsertId();
            $tipe_name = $input['tipe'] === 'buah' ? 'Buah' : 'Bahan Baku';

            echo json_encode([
                "status" => "success",
                "message" => "$tipe_name berhasil ditambahkan",
                "data" => [
                    "id" => $id,
                    "tipe" => $input['tipe'],
                    "stok_sekarang" => 0,
                    "created_at" => date('Y-m-d H:i:s')
                ]
            ]);
        } else {
            $error_info = $stmt->errorInfo();
            error_log("SQL Error: " . json_encode($error_info));
            throw new Exception("Gagal menyimpan data: " . $error_info[2]);
        }
    }

    /* ===========================================================
       PUT: Update bahan baku atau buah
       =========================================================== */
    elseif ($method === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['id'])) {
            throw new Exception("ID harus diisi");
        }

        // Validasi tipe jika ada
        if (isset($input['tipe']) && !in_array($input['tipe'], ['bahan', 'buah'])) {
            throw new Exception("Tipe harus 'bahan' atau 'buah'");
        }

        $stmt = $db->prepare("UPDATE bahan_baku 
            SET nama_bahan = ?, kategori = ?, satuan = ?, 
                harga_estimasi = ?, stok_minimal = ?, tipe = ?,
                kondisi_simpan = ?, estimasi_kadaluarsa = ?, updated_at = NOW()
            WHERE id = ?");
        
        $stmt->execute([
            $input['nama_bahan'],
            $input['kategori'],
            $input['satuan'],
            $input['harga_estimasi'],
            $input['stok_minimal'] ?? 0,
            $input['tipe'] ?? 'bahan',
            $input['kondisi_simpan'] ?? null,
            $input['estimasi_kadaluarsa'] ?? null,
            $input['id']
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "Item berhasil diupdate",
            "data" => [
                "id" => $input['id'],
                "updated_at" => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /* ===========================================================
       DELETE: Hapus bahan baku atau buah
       =========================================================== */
    elseif ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            throw new Exception("ID harus diisi");
        }

        // Cek dulu itemnya ada
        $check = $db->prepare("SELECT tipe FROM bahan_baku WHERE id = ?");
        $check->execute([$id]);
        $item = $check->fetch(PDO::FETCH_ASSOC);
        
        if (!$item) {
            throw new Exception("Item tidak ditemukan");
        }

        $stmt = $db->prepare("DELETE FROM bahan_baku WHERE id = ?");
        $stmt->execute([$id]);

        $tipe_name = $item['tipe'] === 'buah' ? 'Buah' : 'Bahan Baku';

        echo json_encode([
            "status" => "success",
            "message" => "$tipe_name berhasil dihapus"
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
