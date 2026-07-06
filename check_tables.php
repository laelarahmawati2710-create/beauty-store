<?php
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/config.php';
$db = getDB();

// Cek semua tabel dan jumlah barisnya
$tables = $db->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
echo "SEMUA TABEL DI lumiere_db:\n";
foreach ($tables as $t) {
    $count = $db->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
    echo "  - $t ($count baris)\n";
}
echo "\n";

// Detail struktur tiap tabel relevan
foreach (['contacts', 'orders', 'order_items', 'cart', 'products'] as $tbl) {
    if (!in_array($tbl, $tables)) continue;
    echo "STRUKTUR TABEL '$tbl':\n";
    $cols = $db->query("DESCRIBE `$tbl`")->fetchAll();
    foreach ($cols as $c) echo "  {$c['Field']} ({$c['Type']}) NULL={$c['Null']} DEFAULT={$c['Default']}\n";
    echo "\n";

    echo "ISI TABEL '$tbl' (5 baris terakhir):\n";
    $rows = $db->query("SELECT * FROM `$tbl` ORDER BY id DESC LIMIT 5")->fetchAll();
    if ($rows) {
        foreach ($rows as $r) {
            echo "  " . implode(' | ', array_map(
                fn($k, $v) => "$k=$v", array_keys($r), array_values($r)
            )) . "\n";
        }
    } else {
        echo "  (kosong)\n";
    }
    echo "\n";
}
