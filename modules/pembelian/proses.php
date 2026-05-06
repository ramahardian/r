<?php
session_start();
require '../../config/db.php';
$db = Database::getConnection();

if (!isset($_SESSION['user_id'])) {
    header("Content-Type: application/json");
    echo json_encode(['error' => 'Akses ditolak']);
    exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    /* ===========================================================
       1. INSERT: Ajukan Permintaan Pembelian Baru
       =========================================================== */
    if ($action == 'insert') {
        $jumlah = $_POST['jumlah'];
        $harga = $_POST['harga_estimasi'];
        $total = $jumlah * $harga;

        $stmt = $db->prepare("INSERT INTO permintaan_pembelian (id_bahan, id_supplier, jumlah, harga_estimasi, total_estimasi, catatan, diajukan_oleh) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['id_bahan'],
            $_POST['id_supplier'] ?: null,
            $jumlah,
            $harga,
            $total,
            $_POST['catatan'],
            $_SESSION['user_id']
        ]);
        header("Location: index.php?status=success_add");
    }

    /* ===========================================================
       2. SETUJU: Setujui Permintaan (Status -> Disetujui)
       =========================================================== */ else if ($action == 'setuju') {
        $id = $_GET['id'];
        $stmt = $db->prepare("UPDATE permintaan_pembelian SET status = 'Disetujui', disetujui_oleh = ? WHERE id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        header("Location: index.php?status=success_approve");
    }

    /* ===========================================================
       3. TOLAK: Tolak Permintaan (Status -> Ditolak)
       =========================================================== */ else if ($action == 'tolak') {
        $id = $_GET['id'];
        $stmt = $db->prepare("UPDATE permintaan_pembelian SET status = 'Ditolak' WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?status=success_reject");
    }

    /* ===========================================================
       4. BELI: Proses Pembelian (Status -> Dibeli + Stok Masuk)
       =========================================================== */ else if ($action == 'beli') {
        $id = $_GET['id'];
        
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
        header("Location: index.php?status=success_beli");
    }

    /* ===========================================================
       5. DELETE: Hapus Permintaan
       =========================================================== */ else if ($action == 'delete') {
        $id = $_GET['id'];
        $stmt = $db->prepare("DELETE FROM permintaan_pembelian WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php?status=success_delete");
    }

} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    die("Kesalahan Sistem: " . $e->getMessage());
}
