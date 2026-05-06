<?php
// Test API untuk debugging
header('Content-Type: application/json');

// Simulasi POST request
$test_data = [
    'id_unit_dapur' => 1,
    'supplier_name' => 'Test Supplier',
    'supplier_phone' => '08123456789',
    'tanggal_pesanan' => '2026-03-10',
    'catatan' => 'Test pesanan',
    'items' => [
        [
            'name' => 'Test Item',
            'type' => 'ingredient',
            'ingredient_id' => 1,
            'quantity' => 10,
            'unit' => 'Kg',
            'unit_price' => 15000
        ]
    ]
];

echo json_encode([
    'test_data' => $test_data,
    'kode_pesanan_test' => 'PO-' . date('Ymd') . '-' . str_pad(mt_rand(1, 999), 3, '0', STR_PAD_LEFT)
]);
?>
