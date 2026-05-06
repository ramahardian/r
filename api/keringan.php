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
       GET: Ambil data keringan
       =========================================================== */
    if ($method === 'GET') {
        $id = $_GET['id'] ?? null;
        
        if ($id) {
            // Ambil satu keringan berdasarkan ID
            $stmt = $db->prepare("SELECT * FROM keringan WHERE id = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$result) {
                throw new Exception("Keringan tidak ditemukan");
            }
            
            echo json_encode([
                "status" => "success",
                "data" => $result
            ]);
        } else {
            // Ambil semua keringan
            $query = "SELECT * FROM keringan ORDER BY nama_keringan ASC";
            $stmt = $db->query($query);
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                "status" => "success",
                "data" => $results
            ]);
        }
    }

    /* ===========================================================
       POST: Tambah keringan baru
       =========================================================== */
    elseif ($method === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $input = $_POST;
        }

        // Validasi required fields
        $required = ['nama_keringan', 'satuan', 'harga_satuan'];
        foreach ($required as $field) {
            if (empty($input[$field])) {
                throw new Exception("Field '$field' is required");
            }
        }

        $stmt = $db->prepare("INSERT INTO keringan 
            (nama_keringan, kategori, satuan, harga_satuan, stok_tersedia) 
            VALUES (?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $input['nama_keringan'],
            $input['kategori'] ?? 'Lainnya',
            $input['satuan'],
            $input['harga_satuan'],
            $input['stok_tersedia'] ?? 0
        ]);

        $id = $db->lastInsertId();

        echo json_encode([
            "status" => "success",
            "message" => "Keringan berhasil ditambahkan",
            "data" => [
                "id" => $id,
                "stok_tersedia" => $input['stok_tersedia'] ?? 0,
                "created_at" => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /* ===========================================================
       PUT: Update keringan
       =========================================================== */
    elseif ($method === 'PUT') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (empty($input['id'])) {
            throw new Exception("ID harus diisi");
        }

        $stmt = $db->prepare("UPDATE keringan 
            SET nama_keringan = ?, kategori = ?, satuan = ?, 
                harga_satuan = ?, stok_tersedia = ? 
            WHERE id = ?");
        
        $stmt->execute([
            $input['nama_keringan'],
            $input['kategori'] ?? 'Lainnya',
            $input['satuan'],
            $input['harga_satuan'],
            $input['stok_tersedia'] ?? 0,
            $input['id']
        ]);

        echo json_encode([
            "status" => "success",
            "message" => "Keringan berhasil diupdate",
            "data" => [
                "id" => $input['id'],
                "updated_at" => date('Y-m-d H:i:s')
            ]
        ]);
    }

    /* ===========================================================
       DELETE: Hapus keringan
       =========================================================== */
    elseif ($method === 'DELETE') {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            throw new Exception("ID harus diisi");
        }

        $stmt = $db->prepare("DELETE FROM keringan WHERE id = ?");
        $stmt->execute([$id]);

        echo json_encode([
            "status" => "success",
            "message" => "Keringan berhasil dihapus"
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
