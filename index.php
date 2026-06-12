<?php
require __DIR__ . '/includes/db.php';

// Optional: re-load a stored story by id (from the History page).
$preload = '';
if (isset($_GET['load'])) {
    try {
        $stmt = tl_db()->prepare('SELECT full_text FROM searches WHERE id = :id');
        $stmt->execute([':id' => (int) $_GET['load']]);
        $preload = (string) ($stmt->fetchColumn() ?: '');
    } catch (Throwable $e) {
        $preload = '';
    }
}

$page       = 'home';
$page_title = 'TruthLens — Shield Against Cognitive Manipulation';
require __DIR__ . '/includes/header.php';
?>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-inner">
      <span class="badge"><span class="dot"></span> Cognitive defense engine · runs in your browser</span>
      <h1>The decisive shield against<br /><span class="grad">cognitive manipulation.</span></h1>
      <p class="lede">
        Paste any headline, article, or viral message. TruthLens dissects it for
        manipulation tactics, clickbait patterns, fake-source signals and emotional
        triggers — then shows you exactly <em>why</em> something feels off.
      </p>
      <div class="hero-cta">
        <a class="btn btn-primary" href="#analyze">Analyze a story</a>
        <a class="btn btn-ghost" href="how-it-works.php">See how it works</a>
      </div>
      <div class="trust-row">
        <div><strong>12</strong><span>signal detectors</span></div>
        <div><strong>0</strong><span>data leaves your device</span></div>
        <div><strong>100%</strong><span>transparent scoring</span></div>
      </div>
    </div>
  </section>

  <!-- ANALYZER -->
  <section id="analyze" class="analyzer">
    <div class="panel input-panel">
      <div class="panel-head">
        <div class="head-row">
          <h2>Drop in the story</h2>
          <label class="live-toggle">
            <input type="checkbox" id="liveToggle" checked />
            <span class="live-pill"><span class="live-dot"></span> Live</span>
          </label>
        </div>
        <p>Paste text or a news link. With <strong>Live</strong> on, the verdict updates as you type.</p>
      </div>

      <div class="tabs">
        <button class="tab active" data-tab="text" type="button">📝 Paste text</button>
        <button class="tab" data-tab="url" type="button">🔗 Analyze a URL</button>
      </div>

      <div class="tab-pane" id="pane-text">
        <textarea id="newsInput" placeholder="e.g. SHOCKING: Doctors HATE this one weird trick that cures everything overnight! Government doesn't want you to know the TRUTH they are hiding..." spellcheck="false"><?= htmlspecialchars($preload) ?></textarea>
      </div>

      <div class="tab-pane" id="pane-url" hidden>
        <div class="url-row">
          <input type="url" id="urlInput" placeholder="https://example.com/some-news-article" spellcheck="false" />
          <button id="fetchBtn" class="btn btn-primary" type="button">
            <span class="btn-label">Fetch &amp; scan</span>
            <svg class="btn-spin" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="42 56" stroke-linecap="round"/></svg>
          </button>
        </div>
        <p class="url-note" id="urlNote">Pulls the live article text through a free reader service — the page is fetched, not stored.</p>
        <textarea id="urlText" class="url-text" placeholder="Fetched article text will appear here…" spellcheck="false"></textarea>
      </div>

      <div class="input-foot">
        <span id="charCount" class="char-count">0 characters</span>
        <div class="input-actions">
          <button id="clearBtn" class="btn btn-soft" type="button">Clear</button>
          <button id="analyzeBtn" class="btn btn-primary" type="button">
            <span class="btn-label">Analyze</span>
            <svg class="btn-spin" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="42 56" stroke-linecap="round"/></svg>
          </button>
        </div>
      </div>

      <div class="examples">
        <span>Try an example:</span>
        <button class="chip" data-example="fake" type="button">🚩 Viral hoax</button>
        <button class="chip" data-example="real" type="button">📰 Sober report</button>
        <button class="chip" data-example="mixed" type="button">⚠️ Borderline</button>
      </div>
    </div>

    <!-- RESULTS -->
    <div id="results" class="panel result-panel" aria-live="polite">
      <div class="result-empty" id="resultEmpty">
        <div class="empty-glyph">
          <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="7"></circle><path d="m21 21-4.3-4.3"></path>
          </svg>
        </div>
        <p>Your manipulation report appears here.</p>
        <span>Analysis runs locally; saved searches are stored on this site.</span>
      </div>

      <div class="result-body" id="resultBody" hidden>
        <div class="verdict">
          <div class="gauge">
            <svg viewBox="0 0 120 120" width="150" height="150">
              <circle class="gauge-track" cx="60" cy="60" r="52" />
              <circle class="gauge-fill" id="gaugeFill" cx="60" cy="60" r="52" />
            </svg>
            <div class="gauge-center">
              <span class="gauge-score" id="gaugeScore">0</span>
              <span class="gauge-unit">/100</span>
              <span class="gauge-label">credibility</span>
            </div>
          </div>
          <div class="verdict-text">
            <span class="verdict-tag" id="verdictTag">Analyzing…</span>
            <h3 id="verdictTitle">—</h3>
            <p id="verdictDesc">—</p>
          </div>
        </div>

        <div class="source-badge" id="sourceBadge" hidden>
          <span class="source-ico" id="sourceIco">🌐</span>
          <span class="source-copy">
            <strong id="sourceName">—</strong>
            <span id="sourceDesc">—</span>
          </span>
        </div>

        <div class="meter-row">
          <span class="meter-label">Manipulation risk</span>
          <div class="meter"><div class="meter-bar" id="riskBar"></div></div>
          <span class="meter-val" id="riskVal">—</span>
        </div>

        <div class="signals-found">
          <h4>What we detected</h4>
          <ul id="signalList"></ul>
        </div>

        <div class="highlighted" id="highlightWrap" hidden>
          <h4>Flagged phrases</h4>
          <p class="highlight-text" id="highlightText"></p>
        </div>

        <p class="disclaimer">
          ⚖️ TruthLens analyzes <em>linguistic manipulation patterns</em>, not factual accuracy.
          A high score isn't proof of truth — always verify with primary sources.
        </p>
      </div>
    </div>
  </section>

  <!-- FEATURE TEASER -->
  <section class="teaser">
    <a class="teaser-card" href="how-it-works.php">
      <span class="teaser-ico">🧭</span>
      <h3>How it works</h3>
      <p>Four steps from raw text to a transparent verdict you can audit.</p>
      <span class="teaser-link">Learn more →</span>
    </a>
    <a class="teaser-card" href="signals.php">
      <span class="teaser-ico">🔬</span>
      <h3>The 12 signals</h3>
      <p>Every manipulation pattern TruthLens hunts for, explained plainly.</p>
      <span class="teaser-link">Explore signals →</span>
    </a>
    <a class="teaser-card" href="history.php">
      <span class="teaser-ico">🗂️</span>
      <h3>Search history</h3>
      <p>Revisit, re-scan or clear every story you've analyzed before.</p>
      <span class="teaser-link">Open history →</span>
    </a>
  </section>

  <?php if ($preload !== ''): ?>
  <script>window.__TL_PRELOAD = true;</script>
  <?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
