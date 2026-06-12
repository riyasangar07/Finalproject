<?php
require __DIR__ . '/includes/db.php';
$page       = 'how';
$page_title = 'How it works — TruthLens';
require __DIR__ . '/includes/header.php';
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> Method</span>
    <h1>How TruthLens reads a story</h1>
    <p class="lede">No black box. Every verdict is the sum of transparent, inspectable rules — so you can always see <em>why</em> a story scored the way it did.</p>
  </section>

  <section class="how">
    <div class="steps">
      <div class="step">
        <span class="step-num">01</span>
        <h3>Deconstruct</h3>
        <p>The text is broken into words, sentences and punctuation patterns. Even a single headline is enough to start — longer text gives a sharper read.</p>
      </div>
      <div class="step">
        <span class="step-num">02</span>
        <h3>Detect</h3>
        <p>Twelve independent detectors scan for clickbait, fear tactics, false urgency, fake sourcing, emotional loading, divisive framing and more.</p>
      </div>
      <div class="step">
        <span class="step-num">03</span>
        <h3>Score</h3>
        <p>Each signal nudges a transparent 0–100 credibility score. Manipulation tactics subtract points; named sources and data add them back.</p>
      </div>
      <div class="step">
        <span class="step-num">04</span>
        <h3>Decide</h3>
        <p>You stay in control. TruthLens hands you the evidence and a verdict band; the final judgment — and the fact-check — is yours.</p>
      </div>
    </div>
  </section>

  <section class="prose">
    <h2>The scoring bands</h2>
    <div class="band-cards">
      <div class="band-card band-good">
        <span class="band-range">70–100</span>
        <h3>Low manipulation</h3>
        <p>Measured language, largely free of manipulation tactics. Still verify the underlying facts.</p>
      </div>
      <div class="band-card band-warn">
        <span class="band-range">45–69</span>
        <h3>Mixed signals</h3>
        <p>A blend of credible and manipulative elements. Be skeptical and cross-check before sharing.</p>
      </div>
      <div class="band-card band-bad">
        <span class="band-range">0–44</span>
        <h3>High manipulation</h3>
        <p>Heavy use of tactics typical of hoaxes and misinformation. Don't trust or share without strong verification.</p>
      </div>
    </div>

    <h2>What it is — and isn't</h2>
    <p><strong>TruthLens detects manipulation in <em>how</em> something is written</strong>, the linguistic fingerprints that misinformation tends to share: manufactured urgency, unfalsifiable claims, anonymous "experts", emotional loading and tribal framing.</p>
    <p>It is <strong>not</strong> a fact-checker. It cannot know whether a specific claim is true. A calmly-worded lie will score well; a clumsily-worded truth may score poorly. Treat the score as a <em>prompt to think</em>, never as a final verdict. When it matters, confirm with primary sources and dedicated fact-checkers like <a href="https://www.snopes.com/" target="_blank" rel="noopener">Snopes</a> or <a href="https://www.politifact.com/" target="_blank" rel="noopener">PolitiFact</a>.</p>

    <div class="prose-cta">
      <a class="btn btn-primary" href="index.php#analyze">Analyze a story</a>
      <a class="btn btn-ghost" href="signals.php">See the 12 signals</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
