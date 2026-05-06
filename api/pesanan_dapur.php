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
$method = $_SERVER['REQUEST_METHOD'];

try {

if ($method === 'POST') {

$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
    $input = $_POST;
}

if (
    empty($input['id_unit_dapur']) ||
    empty($input['supplier_name']) ||
    empty($input['tanggal_pesanan'])
) {
    throw new Exception("Data pesanan tidak lengkap");
}

$kode_pesanan = "PO-" . date('YmdHis');

$db->beginTransaction();

/* ======================
INSERT HEADER
====================== */

// Ambil nama dapur dari unit_dapur
$stmt_unit = $db->prepare("SELECT nama_dapur FROM unit_dapur WHERE id = ?");
$stmt_unit->execute([$input['id_unit_dapur']]);
$unit_dapur = $stmt_unit->fetch(PDO::FETCH_ASSOC);

if (!$unit_dapur) {
    throw new Exception("Unit dapur tidak ditemukan");
}

$nama_dapur = $unit_dapur['nama_dapur'];

$stmt = $db->prepare("
INSERT INTO pesanan_dapur
(kode_pesanan,id_unit_dapur,nama_dapur,supplier_name,supplier_phone,tanggal_pesanan,catatan)
VALUES (?,?,?,?,?,?,?)
");

$stmt->execute([
$kode_pesanan,
$input['id_unit_dapur'],
$nama_dapur,
$input['supplier_name'],
$input['supplier_phone'] ?? null,
$input['tanggal_pesanan'],
$input['catatan'] ?? null
]);

$id_pesanan = $db->lastInsertId();

$total_harga = 0;

/* ======================
INSERT ITEMS
====================== */

if (!empty($input['items']) && is_array($input['items'])) {

foreach ($input['items'] as $item) {

$quantity = (float) ($item['quantity'] ?? $item['qty'] ?? 0);
$price = (float) ($item['price'] ?? $item['unit_price'] ?? 0);
$unit = $item['unit'] ?? '';

$total_price = $quantity * $price;

$total_harga += $total_price;

$type = $item['type'] ?? '';

$ingredient_id = null;
$keringan_id = null;

/* ======================
VALIDASI TYPE
====================== */

if ($type === 'ingredient') {

$ingredient_id = $item['ingredient_id'] ?? null;

if ($ingredient_id) {

$check = $db->prepare("SELECT id FROM bahan_baku WHERE id=?");
$check->execute([$ingredient_id]);

if (!$check->fetch()) {
throw new Exception("ingredient_id tidak ditemukan di bahan_baku");
}

}

}

elseif ($type === 'keringan') {

$keringan_id = $item['keringan_id'] ?? null;

if ($keringan_id) {

$check = $db->prepare("SELECT id FROM keringan WHERE id=?");
$check->execute([$keringan_id]);

if (!$check->fetch()) {
throw new Exception("keringan_id tidak ditemukan di tabel keringan");
}

}

}

/* ======================
INSERT DETAIL
====================== */

$stmt = $db->prepare("
INSERT INTO pesanan_detail
(id_pesanan,ingredient_id,keringan_id,nama_item,tipe_item,quantity,unit,unit_price,total_price)
VALUES (?,?,?,?,?,?,?,?,?)
");

$stmt->execute([
$id_pesanan,
$ingredient_id,
$keringan_id,
$item['name'] ?? '',
$type,
$quantity,
$unit,
$price,
$total_price
]);

/* ======================
UPDATE STOK KERINGAN
====================== */

if ($type === 'keringan' && $keringan_id) {

$stmt = $db->prepare("
UPDATE keringan
SET stok_tersedia = stok_tersedia - ?
WHERE id=?
");

$stmt->execute([$quantity,$keringan_id]);

}

}

}

/* ======================
UPDATE TOTAL
====================== */

$stmt = $db->prepare("
UPDATE pesanan_dapur
SET total_harga=?
WHERE id=?
");

$stmt->execute([$total_harga,$id_pesanan]);

$db->commit();

echo json_encode([
"status"=>"success",
"message"=>"Pesanan berhasil dibuat",
"success"=>true,
"kode_pesanan"=>$kode_pesanan,
"id"=>$id_pesanan,
"total_harga"=>$total_harga
]);

}

/* ======================
ERROR HANDLER
====================== */

} catch (Exception $e) {

if ($db->inTransaction()) {
$db->rollBack();
}

// Clear any output buffers
if (ob_get_level()) {
    ob_clean();
}

echo json_encode([
"status"=>"error",
"message"=>$e->getMessage(),
"success"=>false
]);

}

?>