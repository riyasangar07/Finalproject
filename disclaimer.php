<?php
require __DIR__ . '/includes/db.php';
$page       = 'legal';
$page_title = 'Disclaimer — TruthLens';
require __DIR__ . '/includes/header.php';
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> Legal</span>
    <h1>Disclaimer</h1>
    <p class="lede">Please read this carefully — it explains what a TruthLens score does and does not mean.</p>
  </section>

  <section class="prose">
    <p class="legal-updated">Last updated: <?= date('F j, Y') ?></p>

    <h2>Not a fact-checker</h2>
    <p>TruthLens measures <strong>linguistic manipulation patterns</strong> — the <em>way</em> a story is written — not whether its claims are factually true. A high credibility score is <strong>not</strong> proof that a story is true, and a low score is not proof that it is false. It is a prompt to think more carefully, nothing more.</p>

    <h2>Heuristic, not certainty</h2>
    <p>Scores come from transparent rules and word lists, not human judgment or a fact database. They can be wrong:</p>
    <ul class="about-list">
      <li>A calm, well-formatted lie can score high.</li>
      <li>An honest report that happens to use urgent or emotional language can score low.</li>
      <li>Satire, opinion, and fiction may be misread as manipulation.</li>
    </ul>

    <h2>Source reputation list is limited</h2>
    <p>The built-in list of satire, low-credibility, and reliable domains is small and illustrative. The absence of a domain from the list is <strong>not</strong> a judgment about it, and inclusion reflects general reputation, not the accuracy of any specific article.</p>

    <h2>No professional advice</h2>
    <p>Nothing here is legal, medical, financial, journalistic, or other professional advice. Do not make important decisions based solely on a TruthLens score. Verify with primary sources and independent fact-checkers such as <a href="https://www.snopes.com/" target="_blank" rel="noopener">Snopes</a>, <a href="https://www.politifact.com/" target="_blank" rel="noopener">PolitiFact</a>, or <a href="https://www.reuters.com/fact-check/" target="_blank" rel="noopener">Reuters Fact Check</a>.</p>

    <h2>Use at your own risk</h2>
    <p>TruthLens is provided "as is" for educational purposes. By using it you accept the <a href="terms.php">Terms of Use</a> and acknowledge the limitations described above.</p>

    <div class="prose-cta">
      <a class="btn btn-primary" href="index.php#analyze">Analyze a story</a>
      <a class="btn btn-ghost" href="how-it-works.php">How scoring works</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
