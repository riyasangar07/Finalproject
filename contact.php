<?php
require __DIR__ . '/includes/db.php';
$page       = 'legal';
$page_title = 'Contact — TruthLens';
require __DIR__ . '/includes/header.php';
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> Contact</span>
    <h1>Get in touch</h1>
    <p class="lede">Questions, corrections, or a manipulation tactic we should detect? We'd like to hear it.</p>
  </section>

  <section class="prose">
    <div class="contact-grid">
      <a class="contact-card" href="mailto:hello@truthlens.example">
        <span class="contact-ico">✉️</span>
        <h3>Email</h3>
        <p>hello@truthlens.example</p>
        <span class="teaser-link">Send a message →</span>
      </a>
      <a class="contact-card" href="signals.php">
        <span class="contact-ico">🔬</span>
        <h3>Suggest a signal</h3>
        <p>Spotted a tactic we miss? Tell us which pattern to add.</p>
        <span class="teaser-link">See current signals →</span>
      </a>
      <a class="contact-card" href="about.php">
        <span class="contact-ico">📘</span>
        <h3>How it works</h3>
        <p>Read the method and limitations before reaching out.</p>
        <span class="teaser-link">About &amp; method →</span>
      </a>
    </div>

    <h2>Frequently asked</h2>

    <h3 class="faq-q">Is a high score proof a story is true?</h3>
    <p>No. TruthLens measures writing style, not facts. Treat the score as a prompt to verify — see the <a href="disclaimer.php">Disclaimer</a>.</p>

    <h3 class="faq-q">Do you store what I analyze?</h3>
    <p>Stories you actively analyze are saved to this site's local history so you can revisit them. You can delete any entry at any time. Full details are in the <a href="privacy.php">Privacy Policy</a>.</p>

    <h3 class="faq-q">Why did a URL fail to load?</h3>
    <p>Some news sites block automated readers. When that happens, copy the article text into the "Paste text" tab instead.</p>

    <h3 class="faq-q">Can I report a wrong result?</h3>
    <p>Yes — email us the text and the score you'd expect. Real examples are how the detectors improve.</p>

    <div class="prose-cta">
      <a class="btn btn-primary" href="index.php#analyze">Analyze a story</a>
      <a class="btn btn-ghost" href="terms.php">Terms of Use</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
