<?php
/**
 * POST /api/clear.php — delete one record (id) or all records.
 * Body (JSON): { id } to delete one, or { all: true } to wipe history.
 * Returns: { ok, total }
 */
declare(strict_types=1);
header('Content-Type: application/json');
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST only']);
    exit;
}

$data = json_decode((string) file_get_contents('php://input'), true) ?: [];

try {
    $db = tl_db();
    if (!empty($data['all'])) {
        $db->exec('DELETE FROM searches');
    } elseif (isset($data['id'])) {
        $stmt = $db->prepare('DELETE FROM searches WHERE id = :id');
        $stmt->execute([':id' => (int) $data['id']]);
    } else {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Nothing to delete']);
        exit;
    }
    $total = (int) $db->query('SELECT COUNT(*) FROM searches')->fetchColumn();
    echo json_encode(['ok' => true, 'total' => $total]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'DB error']);
}
