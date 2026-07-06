<?php
// ============================================================
//  api/cart.php — Simpan order/checkout ke tabel orders & order_items
//  POST → simpan order baru beserta item-itemnya
//  GET  → ambil semua order (untuk admin)
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

require_once '../config.php';
$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// ── POST — Simpan order checkout ─────────────────────────────
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $items      = $data['items']      ?? [];
    $total      = $data['total']      ?? 0;
    $shipping   = $data['shipping']   ?? 0;
    $grand_total = $data['grand_total'] ?? 0;

    if (empty($items)) {
        http_response_code(400);
        echo json_encode(['error' => 'Keranjang kosong.']);
        exit;
    }

    // Simpan header order
    $stmt = $db->prepare('INSERT INTO orders (total, shipping, grand_total) VALUES (:total, :shipping, :grand_total)');
    $stmt->execute([
        ':total'       => (int)$total,
        ':shipping'    => (int)$shipping,
        ':grand_total' => (int)$grand_total,
    ]);
    $order_id = $db->lastInsertId();

    // Simpan detail item
    $itemStmt = $db->prepare('
        INSERT INTO order_items (order_id, product_id, product_name, price, qty, subtotal)
        VALUES (:order_id, :product_id, :product_name, :price, :qty, :subtotal)
    ');
    foreach ($items as $item) {
        $itemStmt->execute([
            ':order_id'     => $order_id,
            ':product_id'   => (int)($item['id']    ?? 0),
            ':product_name' => $item['name']         ?? '',
            ':price'        => (int)($item['price']  ?? 0),
            ':qty'          => (int)($item['qty']    ?? 1),
            ':subtotal'     => (int)(($item['price'] ?? 0) * ($item['qty'] ?? 1)),
        ]);
    }

    http_response_code(201);
    echo json_encode(['success' => true, 'order_id' => $order_id, 'message' => 'Order berhasil disimpan!']);
    exit;
}

// ── GET — Ambil semua order ───────────────────────────────────
if ($method === 'GET') {
    $orders = $db->query('SELECT * FROM orders ORDER BY created_at DESC')->fetchAll();

    // Sertakan item per order
    $itemStmt = $db->prepare('SELECT * FROM order_items WHERE order_id = :order_id');
    foreach ($orders as &$order) {
        $itemStmt->execute([':order_id' => $order['id']]);
        $order['items'] = $itemStmt->fetchAll();
    }

    echo json_encode($orders);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method tidak diizinkan.']);
