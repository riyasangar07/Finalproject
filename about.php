<?php
require __DIR__ . '/includes/db.php';
$page       = 'about';
$page_title = 'About — TruthLens';
require __DIR__ . '/includes/header.php';
?>

  <section class="page-head">
    <span class="badge"><span class="dot"></span> About</span>
    <h1>A shield, not an oracle</h1>
    <p class="lede">TruthLens is an educational tool for media literacy. It helps you notice the techniques of manipulation — so the next time a story tries to bypass your judgment, you catch it.</p>
  </section>

  <section class="prose">
    <h2>Why it exists</h2>
    <p>Misinformation rarely wins on facts — it wins on <em>feeling</em>. Urgency, outrage, fear and tribal identity push us to share before we think. TruthLens makes those tactics visible, turning a gut feeling of "this seems off" into a concrete, nameable list of red flags.</p>

    <h2>How it works, briefly</h2>
    <p>The analysis runs entirely in your browser using transparent rules across <a href="signals.php">12 signals</a>. There is no AI model guessing in the dark and no paid API — just inspectable heuristics you can read in the source. Optionally, pasting a URL pulls the live article text through a free reader service and checks the domain against a small reputation list.</p>

    <h2>Your data &amp; privacy</h2>
    <p>Text you analyze is processed locally and never sent to a third party for scoring. When you run a full analysis, a copy is saved to a small <strong>SQLite database on this site</strong> so you can revisit it on the <a href="history.php">History</a> page. You can delete any entry — or wipe the whole history — at any time.</p>

    <h2>Important limitations</h2>
    <ul class="about-list">
      <li>It measures <strong>writing style, not factual accuracy</strong>. A calm lie can score well; a clumsy truth can score poorly.</li>
      <li>The source-reputation list is small and illustrative — absence of a domain is <strong>not</strong> a judgment.</li>
      <li>Always confirm important claims with primary sources and dedicated fact-checkers.</li>
    </ul>

    <div class="prose-cta">
      <a class="btn btn-primary" href="index.php#analyze">Analyze a story</a>
      <a class="btn btn-ghost" href="how-it-works.php">Read the method</a>
    </div>
  </section>

<?php require __DIR__ . '/includes/footer.php'; ?>
