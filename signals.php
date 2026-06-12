<?php
require __DIR__ . '/includes/db.php';
require __DIR__ . '/includes/signals_data.php';
$page       = 'signals';
$page_title = 'The 12 signals — TruthLens';
require __DIR__ . '/includes/header.php';
$signals = tl_signals();
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> Detection</span>
    <h1>The 12 detection signals</h1>
    <p class="lede">These are the manipulation patterns TruthLens hunts for in every story. Knowing them by name is itself a defense — once you can spot the tactic, it loses its grip.</p>
  </section>

  <section class="signals-info">
    <div class="signal-grid">
      <?php foreach ($signals as $s): ?>
        <div class="signal-card">
          <div class="ico"><?= $s['ico'] ?></div>
          <h3><?= htmlspecialchars($s['title']) ?></h3>
          <p><?= htmlspecialchars($s['desc']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="prose">
      <h2>How signals change the score</h2>
      <p>The first ten signals are <strong>red flags</strong> — each match subtracts credibility, with stronger penalties for the most deceptive tactics (conspiracy framing, clickbait, divisive language). The last two work the other way: <strong>credibility markers</strong> (named institutions, data, on-record statements) and a <strong>trusted source domain</strong> add points back.</p>
      <p>Because the rules are additive and visible, two people analyzing the same text always get the same score — and can always trace exactly where it came from.</p>
      <div class="prose-cta">
        <a class="btn btn-primary" href="index.php#analyze">Try it on a story</a>
        <a class="btn btn-ghost" href="how-it-works.php">How scoring works</a>
      </div>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
