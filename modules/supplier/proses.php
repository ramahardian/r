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
       1. INSERT: Tambah Supplier Baru
       =========================================================== */
    if ($action == 'insert') {
        $stmt = $db->prepare("INSERT INTO suppliers (nama_supplier, kontak_person, telepon, alamat, nama_bank, no_rekening) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['nama_supplier'],
            $_POST['kontak_person'],
            $_POST['no_telp'],
            $_POST['alamat'],
            $_POST['nama_bank'],
            $_POST['no_rekening']
        ]);
        header("Location: index.php?status=success_add");
    }

    /* ===========================================================
       2. UPDATE: Ubah Data Supplier
       =========================================================== */ else if ($action == 'update') {
        $stmt = $db->prepare("UPDATE suppliers SET nama_supplier = ?, kontak_person = ?, telepon = ?, alamat = ?, nama_bank = ?, no_rekening = ? WHERE id = ?");
        $stmt->execute([
            $_POST['nama_supplier'],
            $_POST['kontak_person'],
            $_POST['no_telp'],
            $_POST['alamat'],
            $_POST['nama_bank'],
            $_POST['no_rekening'],
            $_POST['id']
        ]);
        header("Location: index.php?status=success_update");
    }

    /* ===========================================================
       3. DELETE: Hapus Supplier
       =========================================================== */ else if ($action == 'delete') {
        $id = $_GET['id'];
        $stmt = $db->prepare("DELETE FROM suppliers WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?status=success_delete");
    }

} catch (Exception $e) {
    // Tampilkan pesan error yang rapi
    die("Kesalahan Sistem: " . $e->getMessage());
}
