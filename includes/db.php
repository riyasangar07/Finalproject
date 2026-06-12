<?php
/**
 * TruthLens — database layer (SQLite via PDO, zero-config).
 * The DB is a single file at data/truthlens.sqlite, created automatically.
 */
declare(strict_types=1);

function tl_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    $file = $dir . '/truthlens.sqlite';

    $pdo = new PDO('sqlite:' . $file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS searches (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            created_at TEXT    NOT NULL,
            snippet    TEXT    NOT NULL,
            full_text  TEXT    NOT NULL,
            score      INTEGER NOT NULL,
            band       TEXT    NOT NULL,
            verdict    TEXT    NOT NULL,
            signals    TEXT,
            source     TEXT,
            mode       TEXT
        )'
    );

    return $pdo;
}

/** Map a credibility band to a human label + colour key. */
function tl_band_meta(string $band): array
{
    switch ($band) {
        case 'good': return ['label' => 'Low manipulation',  'color' => 'good'];
        case 'warn': return ['label' => 'Mixed signals',     'color' => 'warn'];
        default:     return ['label' => 'High manipulation',  'color' => 'bad'];
    }
}

/** Short relative time, e.g. "3 min ago". */
function tl_time_ago(string $iso): string
{
    $then = strtotime($iso);
    $diff = max(0, time() - $then);
    if ($diff < 60)      return 'just now';
    if ($diff < 3600)    return floor($diff / 60) . ' min ago';
    if ($diff < 86400)   return floor($diff / 3600) . ' hr ago';
    if ($diff < 604800)  return floor($diff / 86400) . ' d ago';
    return date('M j, Y', $then);
}
