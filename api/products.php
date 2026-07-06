<?php
// ============================================================
//  api/products.php — REST API untuk produk (PDO)
//  GET    /api/products.php          → semua produk
//  GET    /api/products.php?id=1     → 1 produk
//  GET    /api/products.php?category=skincare → filter kategori
//  GET    /api/products.php?search=serum      → cari produk
//  POST   /api/products.php          → tambah produk
//  PUT    /api/products.php          → edit produk (id di body)
//  DELETE /api/products.php?id=1     → hapus produk
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { exit; }

require_once '../config.php';
$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// ── GET ──────────────────────────────────────────────────────
if ($method === 'GET') {
    $where  = ['1=1'];
    $params = [];

    if (!empty($_GET['id'])) {
        $where[]  = 'id = :id';
        $params[':id'] = (int)$_GET['id'];
    }
    if (!empty($_GET['category']) && in_array($_GET['category'], ['skincare','makeup'])) {
        $where[]  = 'category = :category';
        $params[':category'] = $_GET['category'];
    }
    if (!empty($_GET['search'])) {
        $where[]  = '(name LIKE :search OR description LIKE :search2)';
        $kw = '%' . $_GET['search'] . '%';
        $params[':search']  = $kw;
        $params[':search2'] = $kw;
    }

    $sql  = 'SELECT * FROM products WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC';
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    echo json_encode(!empty($_GET['id']) ? ($rows[0] ?? null) : $rows);
    exit;
}

// ── POST —---------------------Tambah Produk ────────────────────────────────────
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $required = ['name', 'category', 'price', 'image_url'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Field '$field' wajib diisi."]);
            exit;
        }
    }

    $stmt = $db->prepare('
        INSERT INTO products (name, category, price, old_price, rating, reviews, badge, image_url, description)
        VALUES (:name, :category, :price, :old_price, :rating, :reviews, :badge, :image_url, :description)
    ');
    $stmt->execute([
        ':name'        => $data['name'],
        ':category'    => $data['category'],
        ':price'       => (int)$data['price'],
        ':old_price'   => isset($data['old_price'])   && $data['old_price']   !== '' ? (int)$data['old_price']   : null,
        ':rating'      => isset($data['rating'])      && $data['rating']      !== '' ? (float)$data['rating']    : 5.0,
        ':reviews'     => isset($data['reviews'])     && $data['reviews']     !== '' ? (int)$data['reviews']     : 0,
        ':badge'       => !empty($data['badge'])      ? $data['badge']       : null,
        ':image_url'   => $data['image_url'],
        ':description' => !empty($data['description']) ? $data['description'] : '',
    ]);

    http_response_code(201);
    echo json_encode(['success' => true, 'id' => $db->lastInsertId(), 'message' => 'Produk berhasil ditambahkan!']);
    exit;
}

// ── PUT — Edit Produk ────────────────────────────────────────
if ($method === 'PUT') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID produk wajib diisi.']);
        exit;
    }

    $stmt = $db->prepare('
        UPDATE products
        SET name=:name, category=:category, price=:price, old_price=:old_price,
            rating=:rating, reviews=:reviews, badge=:badge,
            image_url=:image_url, description=:description
        WHERE id=:id
    ');
    $stmt->execute([
        ':name'        => $data['name'],
        ':category'    => $data['category'],
        ':price'       => (int)$data['price'],
        ':old_price'   => isset($data['old_price'])   && $data['old_price']   !== '' ? (int)$data['old_price']   : null,
        ':rating'      => isset($data['rating'])      && $data['rating']      !== '' ? (float)$data['rating']    : 5.0,
        ':reviews'     => isset($data['reviews'])     && $data['reviews']     !== '' ? (int)$data['reviews']     : 0,
        ':badge'       => !empty($data['badge'])      ? $data['badge']       : null,
        ':image_url'   => $data['image_url'],
        ':description' => !empty($data['description']) ? $data['description'] : '',
        ':id'          => (int)$data['id'],
    ]);

    echo json_encode(['success' => true, 'message' => 'Produk berhasil diperbarui!']);
    exit;
}

// ── DELETE — Hapus Produk ────────────────────────────────────
if ($method === 'DELETE') {
    if (empty($_GET['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID produk wajib diisi.']);
        exit;
    }

    $stmt = $db->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['id']]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus!']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Produk tidak ditemukan.']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method tidak diizinkan.']);
