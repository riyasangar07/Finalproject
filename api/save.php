<?php
/**
 * POST /api/save.php  — store an analyzed story.
 * Body (JSON): { text, score, band, verdict, signals:[], source, mode }
 * Returns: { ok, id, total }
 */
declare(strict_types=1);
header('Content-Type: application/json');
require __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST only']);
    exit;
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON']);
    exit;
}

$text = trim((string)($data['text'] ?? ''));
if (mb_strlen($text) < 15) {
    echo json_encode(['ok' => false, 'error' => 'Too short to store']);
    exit;
}

$full    = mb_substr($text, 0, 6000);
$snippet = mb_substr(preg_replace('/\s+/', ' ', $full), 0, 180);
$score   = max(0, min(100, (int)($data['score'] ?? 0)));
$band    = in_array($data['band'] ?? '', ['good', 'warn', 'bad'], true) ? $data['band'] : 'bad';
$verdict = mb_substr(trim((string)($data['verdict'] ?? '')), 0, 120);
$signals = is_array($data['signals'] ?? null) ? array_slice($data['signals'], 0, 12) : [];
$source  = mb_substr(trim((string)($data['source'] ?? 'Pasted text')), 0, 120);
$mode    = in_array($data['mode'] ?? '', ['text', 'url'], true) ? $data['mode'] : 'text';

try {
    $db = tl_db();

    // De-dupe: skip if the most recent row has identical text.
    $last = $db->query('SELECT full_text FROM searches ORDER BY id DESC LIMIT 1')->fetchColumn();
    if ($last !== false && $last === $full) {
        $total = (int) $db->query('SELECT COUNT(*) FROM searches')->fetchColumn();
        echo json_encode(['ok' => true, 'duplicate' => true, 'total' => $total]);
        exit;
    }

    $stmt = $db->prepare(
        'INSERT INTO searches (created_at, snippet, full_text, score, band, verdict, signals, source, mode)
         VALUES (:created, :snippet, :full, :score, :band, :verdict, :signals, :source, :mode)'
    );
    $stmt->execute([
        ':created' => date('c'),
        ':snippet' => $snippet,
        ':full'    => $full,
        ':score'   => $score,
        ':band'    => $band,
        ':verdict' => $verdict,
        ':signals' => json_encode(array_values($signals), JSON_UNESCAPED_UNICODE),
        ':source'  => $source,
        ':mode'    => $mode,
    ]);

    $id    = (int) $db->lastInsertId();
    $total = (int) $db->query('SELECT COUNT(*) FROM searches')->fetchColumn();
    echo json_encode(['ok' => true, 'id' => $id, 'total' => $total]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'DB error']);
}
