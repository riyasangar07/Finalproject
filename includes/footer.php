<?php
/** Shared site footer. */
try {
    $tl_total = (int) tl_db()->query('SELECT COUNT(*) FROM searches')->fetchColumn();
} catch (Throwable $e) {
    $tl_total = 0;
}
?>
  <footer class="footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"></circle><path d="m21 21-4.3-4.3"></path></svg>
          </span>
          <span class="brand-text">Truth<strong>Lens</strong></span>
        </div>
        <p>An educational shield against cognitive manipulation. Analyze critically, verify independently.</p>
        <span class="footer-stat"><?= number_format($tl_total) ?> stories analyzed so far</span>
      </div>

      <div class="footer-col">
        <h4>Explore</h4>
        <a href="index.php">Home</a>
        <a href="how-it-works.php">How it works</a>
        <a href="signals.php">The 12 signals</a>
      </div>

      <div class="footer-col">
        <h4>Library</h4>
        <a href="history.php">Search history</a>
        <a href="index.php#analyze">Analyze a story</a>
        <a href="about.php">About &amp; method</a>
      </div>

      <div class="footer-col">
        <h4>Legal</h4>
        <a href="terms.php">Terms of Use</a>
        <a href="privacy.php">Privacy Policy</a>
        <a href="disclaimer.php">Disclaimer</a>
        <a href="contact.php">Contact</a>
      </div>

      <div class="footer-col">
        <h4>Verify elsewhere</h4>
        <a href="https://www.snopes.com/" target="_blank" rel="noopener">Snopes</a>
        <a href="https://www.politifact.com/" target="_blank" rel="noopener">PolitiFact</a>
        <a href="https://www.reuters.com/fact-check/" target="_blank" rel="noopener">Reuters Fact Check</a>
      </div>
    </div>

    <div class="footer-base">
      <span>© <?= date('Y') ?> TruthLens · Built for media literacy.</span>
      <nav class="footer-base-links">
        <a href="terms.php">Terms</a>
        <a href="privacy.php">Privacy</a>
        <a href="disclaimer.php">Disclaimer</a>
        <a href="contact.php">Contact</a>
      </nav>
    </div>
  </footer>

  <script src="assets/js/analyzer.js"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
