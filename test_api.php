<?php
header('Content-Type: text/plain; charset=utf-8');

$base = 'http://localhost/beauty_store/api/';

function postJson($url, $data) {
    $json = json_encode($data);
    $ctx  = stream_context_create(['http' => [
        'method'  => 'POST',
        'header'  => "Content-Type: application/json\r\nContent-Length: " . strlen($json) . "\r\n",
        'content' => $json,
        'ignore_errors' => true,
    ]]);
    return file_get_contents($url, false, $ctx);
}

// ── Test 1: contact.php ──────────────────────────────────────
echo "=== TEST POST api/contact.php ===\n";
$res = postJson($base . 'contact.php', [
    'nama'   => 'Test dari test_api',
    'email'  => 'test@test.com',
    'subjek' => 'Test Subjek',
    'pesan'  => 'Ini pesan test dari test_api.php',
]);
echo "Response: $res\n\n";

// ── Test 2: cart.php ─────────────────────────────────────────
echo "=== TEST POST api/cart.php ===\n";
$res = postJson($base . 'cart.php', [
    'items' => [
        ['id' => 1, 'name' => 'Serum Test', 'price' => 150000, 'qty' => 2],
    ],
    'total'       => 300000,
    'shipping'    => 0,
    'grand_total' => 300000,
]);
echo "Response: $res\n\n";

// ── Cek isi tabel ────────────────────────────────────────────
require_once __DIR__ . '/config.php';
$db = getDB();

echo "=== ISI TABEL contacts ===\n";
$rows = $db->query('SELECT * FROM contacts ORDER BY id DESC LIMIT 5')->fetchAll();
foreach ($rows as $r) echo "  [{$r['id']}] {$r['nama']} | {$r['email']} | {$r['created_at']}\n";
if (!$rows) echo "  (kosong)\n";

echo "\n=== ISI TABEL orders ===\n";
$rows = $db->query('SELECT * FROM orders ORDER BY id DESC LIMIT 5')->fetchAll();
foreach ($rows as $r) echo "  [{$r['id']}] total={$r['total']} grand={$r['grand_total']} | {$r['created_at']}\n";
if (!$rows) echo "  (kosong)\n";

echo "\n=== ISI TABEL order_items ===\n";
$rows = $db->query('SELECT * FROM order_items ORDER BY id DESC LIMIT 10')->fetchAll();
foreach ($rows as $r) echo "  [{$r['id']}] order#{$r['order_id']} | {$r['product_name']} x{$r['qty']} = {$r['subtotal']}\n";
if (!$rows) echo "  (kosong)\n";
