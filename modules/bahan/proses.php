<?php
session_start();
require '../../config/db.php';
$db = Database::getConnection();

// Pastikan hanya user login yang bisa melakukan aksi
if (!isset($_SESSION['user_id'])) {
    header("Content-Type: application/json");
    echo json_encode(['error' => 'Akses ditolak']);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    /* ===========================================================
       1. INSERT: Tambah Master Bahan Baru
       =========================================================== */
    if ($action == 'insert') {
        // Debug: Log semua POST data
        error_log("POST Data: " . json_encode($_POST));
        error_log("POST Keys: " . json_encode(array_keys($_POST)));
        error_log("nama_bahan exists: " . (isset($_POST['nama_bahan']) ? 'YES' : 'NO'));
        error_log("nama_bahan value: '" . ($_POST['nama_bahan'] ?? 'NOT_SET') . "'");
    
        // Fallback: Coba dapatkan dari input langsung jika POST kosong
        $nama_bahan_raw = $_POST['nama_bahan'] ?? '';
        $kategori_raw = $_POST['kategori'] ?? '';
        $satuan_raw = $_POST['satuan'] ?? '';
        $harga_raw = $_POST['harga_estimasi'] ?? '';
        $tipe_raw = $_POST['tipe'] ?? '';
        
        error_log("Raw values - nama: '$nama_bahan_raw', kategori: '$kategori_raw', satuan: '$satuan_raw', harga: '$harga_raw', tipe: '$tipe_raw'");
        
        // Validasi required fields dengan fallback
        $required_fields = [
            'nama_bahan' => $nama_bahan_raw,
            'kategori' => $kategori_raw,
            'satuan' => $satuan_raw,
            'harga_estimasi' => $harga_raw,
            'tipe' => $tipe_raw
        ];
        
        foreach ($required_fields as $field => $value) {
            error_log("Validating field: $field = '$value'");
            
            if (!isset($_POST[$field])) {
                error_log("Field '$field' tidak ada di POST data");
                throw new Exception("Field '$field' harus diisi");
            }
            
            if (trim($value ?? '') === '') {
                error_log("Field '$field' kosong. Value: '" . $value . "'");
                $field_name = $field === 'nama_bahan' ? 'Nama' : ucfirst($field);
                throw new Exception("$field_name harus diisi");
            }
        }

        // Validasi tipe
        if (!in_array($tipe_raw, ['bahan', 'buah', 'keringan'])) {
            throw new Exception("Tipe harus 'bahan', 'buah', atau 'keringan'");
        }

        // Clean input
        $nama_bahan = trim($nama_bahan_raw);
        $kategori = trim($kategori_raw);
        $satuan = trim($satuan_raw);
        $harga_estimasi = (float) $harga_raw;
        $stok_minimal = isset($_POST['stok_minimal']) ? (int) $_POST['stok_minimal'] : 0;
        $tipe = $tipe_raw;

        // Final validation
        if (empty($nama_bahan)) {
            $field_name = $tipe === 'buah' ? 'Nama buah' : ($tipe === 'keringan' ? 'Nama makanan ringan' : 'Nama bahan');
            throw new Exception("$field_name tidak boleh kosong");
        }

        error_log("Final cleaned data - nama_bahan: '$nama_bahan', kategori: '$kategori', satuan: '$satuan', tipe: '$tipe'");

        // Cek apakah tabel memiliki field yang diperlukan
        $check_columns = $db->query("SHOW COLUMNS FROM bahan_baku LIKE 'tipe'");
        if ($check_columns->rowCount() == 0) {
            error_log("Field 'tipe' tidak ada di tabel bahan_baku");
            // Insert tanpa field tipe dulu
            $stmt = $db->prepare("INSERT INTO bahan_baku 
                (nama_bahan, kategori, satuan, harga_estimasi, stok_minimal, stok_sekarang, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, 0, NOW(), NOW())");
            
            $stmt->execute([
                $nama_bahan,
                $kategori,
                $satuan,
                $harga_estimasi,
                $stok_minimal
            ]);
        } else {
            $stmt = $db->prepare("INSERT INTO bahan_baku 
                (nama_bahan, kategori, satuan, harga_estimasi, stok_minimal, stok_sekarang, 
                 tipe, kondisi_simpan, estimasi_kadaluarsa, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?, NOW(), NOW())");
            
            $stmt->execute([
                $nama_bahan,
                $kategori,
                $satuan,
                $harga_estimasi,
                $stok_minimal,
                $tipe,
                // Hanya isi kondisi_simpan dan estimasi_kadaluarsa untuk tipe 'buah' atau 'keringan'
                ($tipe === 'buah' || $tipe === 'keringan') ? ($_POST['kondisi_simpan'] ?? null) : null,
                ($tipe === 'buah' || $tipe === 'keringan') ? ($_POST['estimasi_kadaluarsa'] ?? null) : null
            ]);
        }
        
        header("Location: index.php?status=success_add");
    }

    /* ===========================================================
       2. UPDATE: Ubah Data Master Bahan
       =========================================================== */ else if ($action == 'update') {
        // Debug: Log semua POST data
        error_log("UPDATE POST Data: " . json_encode($_POST));
        
        // Clean input
        $nama_bahan = trim($_POST['nama_bahan']);
        $kategori = trim($_POST['kategori']);
        $satuan = trim($_POST['satuan']);
        $harga_estimasi = (float) $_POST['harga_estimasi'];
        $stok_minimal = isset($_POST['stok_minimal']) ? (int) $_POST['stok_minimal'] : 0;
        $id = (int) $_POST['id'];
        
        error_log("Cleaned data - nama_bahan: '$nama_bahan', kategori: '$kategori', satuan: '$satuan', id: $id");
        
        // Cek struktur ENUM kategori di database
        $check_enum = $db->query("SHOW COLUMNS FROM bahan_baku LIKE 'kategori'");
        $enum_info = $check_enum->fetch(PDO::FETCH_ASSOC);
        error_log("ENUM kategori structure: " . json_encode($enum_info));
        
        // Cek apakah tabel memiliki field yang diperlukan
        $check_columns = $db->query("SHOW COLUMNS FROM bahan_baku LIKE 'tipe'");
        $has_tipe_field = $check_columns->rowCount() > 0;
        
        error_log("Has tipe field: " . ($has_tipe_field ? 'YES' : 'NO'));
        
        if ($has_tipe_field) {
            // Cek apakah ini buah
            $check_tipe = $db->prepare("SELECT tipe FROM bahan_baku WHERE id = ?");
            $check_tipe->execute([$id]);
            $current_tipe = $check_tipe->fetchColumn();
            
            error_log("Current tipe: $current_tipe");
            
            // Cek data sebelum update
            $check_current = $db->prepare("SELECT * FROM bahan_baku WHERE id = ?");
            $check_current->execute([$id]);
            $current_data = $check_current->fetch(PDO::FETCH_ASSOC);
            error_log("Current data before update: " . json_encode($current_data));
            
            // Validasi kategori terhadap ENUM
            try {
                $test_kategori = $db->prepare("SELECT ? as test_kategori");
                $test_kategori->execute([$kategori]);
                error_log("Kategori '$kategori' is valid for ENUM");
            } catch (Exception $e) {
                error_log("Kategori '$kategori' is INVALID for ENUM: " . $e->getMessage());
            }
            
            if ($current_tipe === 'buah') {
                // Update untuk buah dengan field tambahan
                $sql = "UPDATE bahan_baku SET 
                    nama_bahan = ?, kategori = ?, satuan = ?, harga_estimasi = ?, stok_minimal = ?,
                    kondisi_simpan = ?, estimasi_kadaluarsa = ?, updated_at = NOW() 
                    WHERE id = ?";
                $params = [
                    $nama_bahan,
                    $kategori,
                    $satuan,
                    $harga_estimasi,
                    $stok_minimal,
                    $_POST['kondisi_simpan'] ?? null,
                    $_POST['estimasi_kadaluarsa'] ?? null,
                    $id
                ];
                error_log("SQL Buah: $sql");
                error_log("Params: " . json_encode($params));
            } else if ($current_tipe === 'keringan') {
                // Update untuk keringan dengan field tambahan
                $sql = "UPDATE bahan_baku SET 
                    nama_bahan = ?, kategori = ?, satuan = ?, harga_estimasi = ?, stok_minimal = ?,
                    kondisi_simpan = ?, estimasi_kadaluarsa = ?, updated_at = NOW() 
                    WHERE id = ?";
                $params = [
                    $nama_bahan,
                    $kategori,
                    $satuan,
                    $harga_estimasi,
                    $stok_minimal,
                    $_POST['kondisi_simpan'] ?? null,
                    $_POST['estimasi_kadaluarsa'] ?? null,
                    $id
                ];
                error_log("SQL Keringan: $sql");
                error_log("Params: " . json_encode($params));
            } else {
                // Update untuk bahan biasa
                $sql = "UPDATE bahan_baku SET 
                    nama_bahan = ?, kategori = ?, satuan = ?, harga_estimasi = ?, stok_minimal = ?, updated_at = NOW() 
                    WHERE id = ?";
                $params = [
                    $nama_bahan,
                    $kategori,
                    $satuan,
                    $harga_estimasi,
                    $stok_minimal,
                    $id
                ];
                error_log("SQL Bahan: $sql");
                error_log("Params: " . json_encode($params));
            }
        } else {
            // Update tanpa field tipe (fallback untuk tabel lama)
            $sql = "UPDATE bahan_baku SET 
                nama_bahan = ?, kategori = ?, satuan = ?, harga_estimasi = ?, stok_minimal = ?, updated_at = NOW() 
                WHERE id = ?";
            $params = [
                $nama_bahan,
                $kategori,
                $satuan,
                $harga_estimasi,
                $stok_minimal,
                $id
            ];
            error_log("SQL Fallback (no tipe field): $sql");
            error_log("Params: " . json_encode($params));
        }
        
        try {
            $stmt = $db->prepare($sql);
            $result = $stmt->execute($params);
            error_log("Update result: " . ($result ? 'SUCCESS' : 'FAILED'));
            
            if (!$result) {
                $error_info = $stmt->errorInfo();
                error_log("SQL Error: " . json_encode($error_info));
            }
        } catch (Exception $e) {
            error_log("Update Exception: " . $e->getMessage());
            throw $e;
        }
        
        // Cek data setelah update
        $check_after = $db->prepare("SELECT * FROM bahan_baku WHERE id = ?");
        $check_after->execute([$id]);
        $after_data = $check_after->fetch(PDO::FETCH_ASSOC);
        error_log("Data after update: " . json_encode($after_data));
        
        // Bandingkan kategori
        error_log("Kategori before: '" . ($current_data['kategori'] ?? 'NULL') . "'");
        error_log("Kategori after: '" . ($after_data['kategori'] ?? 'NULL') . "'");
        error_log("Kategori changed: " . (($current_data['kategori'] ?? '') !== ($after_data['kategori'] ?? '') ? 'YES' : 'NO'));
        
        header("Location: index.php?status=success_update");
    }

    /* ===========================================================
       3. DELETE: Hapus Master Bahan
       =========================================================== */ else if ($action == 'delete') {
        $id = $_GET['id'];
        $stmt = $db->prepare("DELETE FROM bahan_baku WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?status=success_delete");
    }

    /* ===========================================================
       4. STOK MASUK: Dari Supplier ke Gudang Koperasi
       =========================================================== */ else if ($action == 'tambah_stok') {
        $db->beginTransaction();

        $jumlah = $_POST['jumlah'];
        $harga_satuan = $_POST['harga_satuan'];
        $total = $jumlah * $harga_satuan;

        // Catat di riwayat masuk
        $stmt = $db->prepare("INSERT INTO stok_masuk (id_bahan, id_supplier, jumlah, harga_satuan, total_bayar) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['id_bahan'], $_POST['id_supplier'], $jumlah, $harga_satuan, $total]);

        // Update stok utama & harga terbaru
        $update = $db->prepare("UPDATE bahan_baku SET stok_sekarang = stok_sekarang + ?, harga_estimasi = ? WHERE id = ?");
        $update->execute([$jumlah, $harga_satuan, $_POST['id_bahan']]);

        $db->commit();
        header("Location: index.php?status=stok_in_success");
    }

    /* ===========================================================
       5. STOK KELUAR: Dari Koperasi ke Dapur MBG
       =========================================================== */ else if ($action == 'stok_keluar') {
        $db->beginTransaction();

        $id_bahan = $_POST['id_bahan'];
        $jumlah_keluar = $_POST['jumlah'];

        // Proteksi: Cek ketersediaan stok
        $check = $db->prepare("SELECT stok_sekarang FROM bahan_baku WHERE id = ?");
        $check->execute([$id_bahan]);
        $stok_saat_ini = $check->fetchColumn();

        if ($jumlah_keluar > $stok_saat_ini) {
            throw new Exception("Stok tidak mencukupi untuk dikirim ke dapur!");
        }

        // Catat riwayat distribusi
        $stmt = $db->prepare("INSERT INTO distribusi (id_bahan, id_dapur, jumlah_keluar, keterangan) VALUES (?, ?, ?, ?)");
        $stmt->execute([$id_bahan, $_POST['id_dapur'], $jumlah_keluar, $_POST['keterangan']]);

        // Potong stok utama
        $update = $db->prepare("UPDATE bahan_baku SET stok_sekarang = stok_sekarang - ? WHERE id = ?");
        $update->execute([$jumlah_keluar, $id_bahan]);

        $db->commit();
        header("Location: index.php?status=stok_out_success");
    }

} catch (Exception $e) {
    // Jika ada error, batalkan semua perubahan database (Rollback)
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    // Tampilkan pesan error yang rapi
    die("Kesalahan Sistem: " . $e->getMessage());
}