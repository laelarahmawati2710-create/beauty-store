<?php
// ============================================================
//  api/contact.php — Simpan pesan dari form Contact (PDO)
//  POST   → simpan pesan ke tabel contacts
//  GET    → ambil semua pesan (untuk admin)
//  DELETE → hapus pesan berdasarkan id
// ============================================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit;

require_once '../config.php';
$db     = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// ── POST — Simpan pesan baru ─────────────────────────────────
if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    $nama   = trim($data['nama']   ?? '');
    $email  = trim($data['email']  ?? '');
    $subjek = trim($data['subjek'] ?? '');
    $pesan  = trim($data['pesan']  ?? '');

    if (!$nama || !$email || !$pesan) {
        http_response_code(400);
        echo json_encode(['error' => 'Nama, email, dan pesan wajib diisi.']);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Format email tidak valid.']);
        exit;
    }

    $stmt = $db->prepare('INSERT INTO contacts (nama, email, subjek, pesan) VALUES (:nama, :email, :subjek, :pesan)');
    $stmt->execute([
        ':nama'   => $nama,
        ':email'  => $email,
        ':subjek' => $subjek,
        ':pesan'  => $pesan,
    ]);

    echo json_encode(['success' => true, 'message' => 'Pesan berhasil dikirim!']);
    exit;
}

// ── GET — Ambil semua pesan ───────────────────────────────────
if ($method === 'GET') {
    $stmt = $db->query('SELECT * FROM contacts ORDER BY created_at DESC');
    echo json_encode($stmt->fetchAll());
    exit;
}

// ── DELETE — Hapus pesan ─────────────────────────────────────
if ($method === 'DELETE') {
    $id = (int)($_GET['id'] ?? 0);
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID pesan wajib diisi.']);
        exit;
    }
    $stmt = $db->prepare('DELETE FROM contacts WHERE id = :id');
    $stmt->execute([':id' => $id]);
    echo json_encode(['success' => true, 'message' => 'Pesan dihapus.']);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method tidak diizinkan.']);
