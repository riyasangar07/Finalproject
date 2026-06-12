<?php
require __DIR__ . '/includes/db.php';
$page       = 'history';
$page_title = 'Search history — TruthLens';

$rows  = [];
$stats = ['total' => 0, 'bad' => 0, 'warn' => 0, 'good' => 0, 'avg' => 0];
try {
    $db   = tl_db();
    $rows = $db->query('SELECT * FROM searches ORDER BY id DESC LIMIT 100')->fetchAll();
    $stats['total'] = (int) $db->query('SELECT COUNT(*) FROM searches')->fetchColumn();
    $stats['bad']   = (int) $db->query("SELECT COUNT(*) FROM searches WHERE band='bad'")->fetchColumn();
    $stats['warn']  = (int) $db->query("SELECT COUNT(*) FROM searches WHERE band='warn'")->fetchColumn();
    $stats['good']  = (int) $db->query("SELECT COUNT(*) FROM searches WHERE band='good'")->fetchColumn();
    if ($stats['total'] > 0) {
        $stats['avg'] = (int) round((float) $db->query('SELECT AVG(score) FROM searches')->fetchColumn());
    }
} catch (Throwable $e) {
    $rows = [];
}

require __DIR__ . '/includes/header.php';
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> Library</span>
    <h1>Search history</h1>
    <p class="lede">Every story you've analyzed, stored locally in a small database on this site. Re-scan one with a click, or clear the record.</p>
  </section>

  <section class="history">
    <?php if ($stats['total'] > 0): ?>
    <div class="hist-stats">
      <div class="hist-stat"><strong><?= $stats['total'] ?></strong><span>analyzed</span></div>
      <div class="hist-stat"><strong><?= $stats['avg'] ?></strong><span>avg score</span></div>
      <div class="hist-stat tone-bad"><strong><?= $stats['bad'] ?></strong><span>high risk</span></div>
      <div class="hist-stat tone-warn"><strong><?= $stats['warn'] ?></strong><span>mixed</span></div>
      <div class="hist-stat tone-good"><strong><?= $stats['good'] ?></strong><span>low risk</span></div>
      <button class="btn btn-soft hist-clear-all" id="clearAllBtn" type="button">Clear all</button>
    </div>
    <?php endif; ?>

    <?php if (empty($rows)): ?>
      <div class="hist-empty">
        <div class="empty-glyph">
          <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 3-3 3 3 5-6"/></svg>
        </div>
        <p>No stories analyzed yet.</p>
        <a class="btn btn-primary" href="index.php#analyze">Analyze your first story</a>
      </div>
    <?php else: ?>
      <ul class="hist-list" id="histList">
        <?php foreach ($rows as $r):
            $meta    = tl_band_meta($r['band']);
            $signals = json_decode($r['signals'] ?? '[]', true) ?: [];
        ?>
        <li class="hist-item" data-id="<?= (int) $r['id'] ?>">
          <div class="hist-score tone-<?= $meta['color'] ?>">
            <strong><?= (int) $r['score'] ?></strong><span>/100</span>
          </div>
          <div class="hist-main">
            <div class="hist-row1">
              <span class="hist-band tone-<?= $meta['color'] ?>"><?= htmlspecialchars($meta['label']) ?></span>
              <span class="hist-meta"><?= $r['mode'] === 'url' ? '🔗' : '📝' ?> <?= htmlspecialchars($r['source'] ?: 'Pasted text') ?> · <?= htmlspecialchars(tl_time_ago($r['created_at'])) ?></span>
            </div>
            <p class="hist-snippet"><?= htmlspecialchars($r['snippet']) ?><?= mb_strlen($r['full_text']) > mb_strlen($r['snippet']) ? '…' : '' ?></p>
            <?php if ($signals): ?>
            <div class="hist-tags">
              <?php foreach (array_slice($signals, 0, 4) as $sig): ?>
                <span class="hist-tag"><?= htmlspecialchars($sig) ?></span>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
          <div class="hist-actions">
            <a class="btn btn-soft hist-rescan" href="index.php?load=<?= (int) $r['id'] ?>#analyze">Re-scan</a>
            <button class="hist-del" type="button" title="Delete" aria-label="Delete">✕</button>
          </div>
        </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
