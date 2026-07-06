<?php
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/config.php';

try {
    $db = getDB();
    echo "=== KONEKSI: OK ===\n\n";

    // Cek tabel yang ada
    $tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo "TABEL YANG ADA:\n";
    foreach ($tables as $t) echo "  - $t\n";
    echo "\n";

    // Cek struktur & jumlah baris tiap tabel
    foreach (['contacts', 'orders', 'order_items', 'products'] as $tbl) {
        if (in_array($tbl, $tables)) {
            $cols  = $db->query("DESCRIBE `$tbl`")->fetchAll();
            $count = $db->query("SELECT COUNT(*) FROM `$tbl`")->fetchColumn();
            echo "STRUKTUR $tbl:\n";
            foreach ($cols as $c) echo "  {$c['Field']} ({$c['Type']})\n";
            echo "  => Jumlah baris: $count\n\n";
        } else {
            echo "❌ Tabel '$tbl' TIDAK ADA\n\n";
        }
    }

    // Test insert langsung ke contacts
    echo "=== TEST INSERT contacts ===\n";
    $stmt = $db->prepare('INSERT INTO contacts (nama, email, subjek, pesan) VALUES (:nama, :email, :subjek, :pesan)');
    $stmt->execute([
        ':nama'   => 'Test Diagnosa',
        ':email'  => 'test@test.com',
        ':subjek' => 'Test',
        ':pesan'  => 'Ini test insert dari diag.php',
    ]);
    echo "INSERT contacts: OK — ID=" . $db->lastInsertId() . "\n\n";

    // Test insert ke orders
    echo "=== TEST INSERT orders ===\n";
    $stmt = $db->prepare('INSERT INTO orders (total, shipping, grand_total) VALUES (:total, :shipping, :grand_total)');
    $stmt->execute([':total' => 100000, ':shipping' => 15000, ':grand_total' => 115000]);
    $oid = $db->lastInsertId();
    echo "INSERT orders: OK — ID=$oid\n";

    $stmt = $db->prepare('INSERT INTO order_items (order_id, product_id, product_name, price, qty, subtotal) VALUES (:oid, :pid, :pname, :price, :qty, :sub)');
    $stmt->execute([':oid' => $oid, ':pid' => 1, ':pname' => 'Test Produk', ':price' => 100000, ':qty' => 1, ':sub' => 100000]);
    echo "INSERT order_items: OK — ID=" . $db->lastInsertId() . "\n\n";

    echo "=== SEMUA TEST BERHASIL ===\n";
    echo "Cek phpMyAdmin sekarang, data test sudah masuk.\n";

} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
